<?php
// models/InventarioModel.php

class InventarioModel {
    private $db;
    private $logFile;

    public function __construct() {
        $this->db = Database::connect();
        $this->logFile = __DIR__ . '/../logs/sales_debug.log';
    }

    /**
     * Permite inyectar una conexión mysqli externa (para usar la misma transacción).
     */
    public function setDb($db) {
        $this->db = $db;
    }

    // RF-2 (Mostrar)
    public function getAllProductos() {
    $query = "SELECT * FROM tbl_productos WHERE activo = 1 ORDER BY nombre_producto";
    return $this->db->query($query);
}
    
    // Función auxiliar para Modificar/Eliminar
    public function getProductoById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_productos WHERE id_producto = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // RF-2 (Agregar)
    public function insertProducto($nombre, $precio, $stock) {
        $stmt = $this->db->prepare("INSERT INTO tbl_productos (nombre_producto, precio, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nombre, $precio, $stock); // s: string, d: double/decimal, i: integer
        return $stmt->execute();
    }

    // RF-2 (Modificar)
    public function updateProducto($id, $nombre, $precio, $stock) {
        $stmt = $this->db->prepare("UPDATE tbl_productos SET nombre_producto = ?, precio = ?, stock = ? WHERE id_producto = ?");
        $stmt->bind_param("sddi", $nombre, $precio, $stock, $id);
        return $stmt->execute();
    }
    
    // RF-2 (Eliminar)
    public function deleteProducto($id) {
    $stmt = $this->db->prepare("UPDATE tbl_productos SET activo = 0 WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
    // RF-5 (Actualización de Stock): Descuenta una cantidad vendida.
    public function updateStock($id, $cantidad) {
        // Asegura que el stock no baje de cero (la transacción fallará si el stock es insuficiente)
        $time = date('Y-m-d H:i:s');
        @file_put_contents($this->logFile, "[{$time}] InventarioModel:updateStock start id={$id}, qty={$cantidad}" . PHP_EOL, FILE_APPEND | LOCK_EX);

        $stmt = $this->db->prepare("UPDATE tbl_productos SET stock = stock - ? WHERE id_producto = ? AND stock >= ?");
        if (!$stmt) {
            @file_put_contents($this->logFile, "[{$time}] prepare failed: " . $this->db->error . PHP_EOL, FILE_APPEND | LOCK_EX);
            return false;
        }
        $stmt->bind_param("iii", $cantidad, $id, $cantidad);
        if (!$stmt->execute()) {
            @file_put_contents($this->logFile, "[{$time}] execute failed: " . $stmt->error . PHP_EOL, FILE_APPEND | LOCK_EX);
            $stmt->close();
            return false;
        }
        $affected = $stmt->affected_rows;
        $stmt->close();
        @file_put_contents($this->logFile, "[{$time}] updateStock affected_rows={$affected} for id={$id}" . PHP_EOL, FILE_APPEND | LOCK_EX);
        return $affected > 0;
    }
}
?>