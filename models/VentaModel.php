<?php
// models/VentaModel.php

class VentaModel {
    private $db;
    private $logFile;

    public function __construct() {
        if (!class_exists('Database')) {
            require_once 'config/database.php';
        }
        $this->db = Database::connect();
        $this->logFile = __DIR__ . '/../logs/sales_debug.log';

        // Cargar InventarioModel para la actualización de stock (RF-5)
        if (!class_exists('InventarioModel')) {
            require_once 'models/InventarioModel.php';
        }
    }

    private function log($msg) {
        $time = date('Y-m-d H:i:s');
        @file_put_contents($this->logFile, "[{$time}] " . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * RF-3 y RF-5: Genera la factura y actualiza el stock automáticamente.
     * Utiliza una transacción para asegurar la integridad de la base de datos.
     */
    public function generarFacturaYActualizarStock($productos_vendidos, $id_usuario_cajero) {
        // 1. Iniciar Transacción
        $this->log("Starting transaction for user={$id_usuario_cajero}");
        $this->db->begin_transaction();
        $inventarioModel = new InventarioModel();
        // Inyectar la conexión para que updateStock use la misma transacción
        if (method_exists($inventarioModel, 'setDb')) {
            $inventarioModel->setDb($this->db);
        }
        $this->log("InventarioModel loaded from: " . (new ReflectionClass($inventarioModel))->getFileName());
        $total_factura = 0;

        try {
            // 2. Calcular el total
            foreach ($productos_vendidos as $item) {
                $cantidad = (int)$item['cantidad'];
                $precio = (float)$item['precio'];

                if ($cantidad <= 0) continue;

                $subtotal = $cantidad * $precio;
                $total_factura += $subtotal;
            }

            // 3. Insertar Tbl_factura (Cabecera)
            $stmt_factura = $this->db->prepare("INSERT INTO tbl_factura (id_usuario, fecha, total) VALUES (?, NOW(), ?)");
            $stmt_factura->bind_param("id", $id_usuario_cajero, $total_factura);
            if (!$stmt_factura->execute()) {
                $this->log("Failed to insert factura header: " . $stmt_factura->error);
                throw new Exception("Error al insertar la cabecera de la factura.");
            }
            $id_factura = $this->db->insert_id;
            $this->log("Inserted factura id={$id_factura}, total={$total_factura}");
            $stmt_factura->close();

            // 4. Recorrer ítems, insertar detalles y actualizar stock
            foreach ($productos_vendidos as $item) {
                $id_producto = (int)$item['id'];
                $cantidad = (int)$item['cantidad'];
                $precio = (float)$item['precio'];

                if ($cantidad <= 0) continue;
                $subtotal = $cantidad * $precio;

                // 4a. Insertar Tbl_detalles_factura
                $stmt_detalle = $this->db->prepare("INSERT INTO tbl_detalles_factura (id_factura, id_producto, cantidad, subtotal) VALUES (?, ?, ?, ?)");
                $stmt_detalle->bind_param("iiid", $id_factura, $id_producto, $cantidad, $subtotal);
                if (!$stmt_detalle->execute()) {
                    $stmt_detalle->close();
                    throw new Exception("Error al insertar detalle de la factura para producto ID: $id_producto");
                }
                $stmt_detalle->close();

                // 4b. Actualización Automática de Stock (RF-5)
                $this->log("Updating stock for product={$id_producto}, qty={$cantidad}");
                if (!method_exists($inventarioModel, 'updateStock')) {
                    $this->log("updateStock method missing on InventarioModel");
                    throw new Exception("Método updateStock no disponible en InventarioModel. Verifica que el archivo models/InventarioModel.php está cargado y contiene updateStock().");
                }

                $ok = $inventarioModel->updateStock($id_producto, $cantidad);
                $this->log("updateStock returned " . ($ok ? 'TRUE' : 'FALSE') . " for product={$id_producto}");
                if (!$ok) {
                    throw new Exception("Error al actualizar el stock del producto ID: $id_producto. Stock insuficiente o producto no encontrado.");
                }
            }

            // 5. Commit si todo fue exitoso
            $this->db->commit();
            return "Factura {$id_factura} generada y stock actualizado correctamente.";

        } catch (Exception $e) {
            // 6. Rollback en caso de error (Fiabilidad RNF)
            $this->db->rollback();
            $this->log("Transaction failed: " . $e->getMessage());
            return "Error en la transacción de venta: " . $e->getMessage();
        }
    }

    /** RF-4: Generar reporte de ventas diarias. */
    public function getReporteVentasDiarias() {
        $query = "
            SELECT 
                f.id_factura, 
                f.fecha, 
                f.total, 
                u.nombre_usuario 
            FROM tbl_factura f
            JOIN tbl_usuarios u ON f.id_usuario = u.id_usuario
            WHERE DATE(f.fecha) = CURDATE()
            ORDER BY f.fecha DESC
        ";
        return $this->db->query($query);
    }

    /**
     * Devuelve el reporte de ventas para una fecha dada (YYYY-MM-DD)
     * @param string $fecha
     * @return mysqli_result|false
     */
    public function getReporteVentasPorFecha($fecha) {
        $query = "
            SELECT 
                f.id_factura, 
                f.fecha, 
                f.total, 
                u.nombre_usuario 
            FROM tbl_factura f
            JOIN tbl_usuarios u ON f.id_usuario = u.id_usuario
            WHERE DATE(f.fecha) = ?
            ORDER BY f.fecha DESC
        ";
        $stmt = $this->db->prepare($query);
        if (!$stmt) return false;
        $stmt->bind_param('s', $fecha);
        if (!$stmt->execute()) { $stmt->close(); return false; }
        $res = $stmt->get_result();
        $stmt->close();
        return $res;
    }

    /**
     * Devuelve la cabecera de una factura por ID (incluye nombre de usuario del cajero).
     * @param int $id_factura
     * @return array|false
     */
    public function getFacturaById($id_factura) {
        $stmt = $this->db->prepare(
            "SELECT f.id_factura, f.id_usuario, f.fecha, f.total, u.nombre_usuario 
             FROM tbl_factura f
             JOIN tbl_usuarios u ON f.id_usuario = u.id_usuario
             WHERE f.id_factura = ?"
        );
        if (!$stmt) return false;
        $stmt->bind_param('i', $id_factura);
        if (!$stmt->execute()) { $stmt->close(); return false; }
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        return $row ?: false;
    }

    /**
     * Devuelve los detalles (productos) de una factura.
     * @param int $id_factura
     * @return mysqli_result|false
     */
    public function getDetallesFactura($id_factura) {
        $stmt = $this->db->prepare(
            "SELECT d.id_detalles_factura, d.id_producto, d.cantidad, d.subtotal, p.nombre_producto, p.precio 
             FROM tbl_detalles_factura d
             JOIN tbl_productos p ON d.id_producto = p.id_producto
             WHERE d.id_factura = ?"
        );
        if (!$stmt) return false;
        $stmt->bind_param('i', $id_factura);
        if (!$stmt->execute()) { $stmt->close(); return false; }
        $res = $stmt->get_result();
        $stmt->close();
        return $res;
    }
}
?>