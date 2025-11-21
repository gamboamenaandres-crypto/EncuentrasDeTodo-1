<?php
// controllers/VentaController.php

class VentaController {

    // Función que muestra el formulario de venta
    public static function generarFactura() {
        
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?action=login');
            exit();
        }
        
        // --- Solución al error: Garantizar que el modelo esté disponible ---
        // Aunque index.php debería incluirlo, esta línea previene errores si la carga falla.
        if (!class_exists('InventarioModel')) {
            require_once 'models/InventarioModel.php';
        }
        // -----------------------------------------------------------------

        // Se necesita el modelo de Inventario para obtener la lista de productos disponibles (RF-2)
        $inventarioModel = new InventarioModel();
        $productos = $inventarioModel->getAllProductos(); 
        
        // Muestra la vista del formulario de venta
        require 'views/venta/generar.php';
    }
    public static function mostrarReporteDiario() {
        // R2: Jerarquía - Verificar que el usuario sea Administrador (Rol 1)
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
            header('Location: index.php?action=home&error=' . urlencode('Acceso denegado. Función solo para Administradores.'));
            exit();
        }

        // Garantizar la carga del modelo
        if (!class_exists('VentaModel')) {
            require_once 'models/VentaModel.php';
        }
        
        $ventaModel = new VentaModel();

        // Permitir filtrar por fecha mediante GET ?fecha=YYYY-MM-DD
        $fecha = isset($_GET['fecha']) && $_GET['fecha'] !== '' ? $_GET['fecha'] : date('Y-m-d');
        $reporte = $ventaModel->getReporteVentasPorFecha($fecha);

        // Pasar la fecha seleccionada a la vista
        $fecha_seleccionada = $fecha;
        require 'views/reporte/ventas_diarias.php';
    }

    // Acción para mostrar una factura y sus detalles
    public static function verFactura() {
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: index.php?action=login');
            exit();
        }

        if (!isset($_GET['id'])) {
            header('Location: index.php?action=home&error=' . urlencode('ID de factura faltante.'));
            exit();
        }

        $id_factura = (int)$_GET['id'];

        if (!class_exists('VentaModel')) {
            require_once 'models/VentaModel.php';
        }
        $ventaModel = new VentaModel();

        $factura = $ventaModel->getFacturaById($id_factura);
        if (!$factura) {
            header('Location: index.php?action=home&error=' . urlencode('Factura no encontrada.'));
            exit();
        }

        $detalles = $ventaModel->getDetallesFactura($id_factura);

        require 'views/reporte/detalle_factura.php';
    }


    // Función que procesa los datos del formulario de venta
    public static function procesarVenta() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['id_usuario'])) {
            header('Location: index.php?action=home');
            exit();
        }

        $id_usuario_cajero = $_SESSION['id_usuario'];
        $productos_vendidos = $_POST['items'] ?? []; 
        
        // --- Solución al error: Garantizar que el modelo esté disponible ---
        if (!class_exists('VentaModel')) {
            require_once 'models/VentaModel.php';
        }
        // -----------------------------------------------------------------

        $ventaModel = new VentaModel();
        
        // Llama a la lógica crítica de Transacción (Generación de Factura + Actualización de Stock: RF-3 y RF-5)
        $resultado = $ventaModel->generarFacturaYActualizarStock($productos_vendidos, $id_usuario_cajero);

        $param = strpos($resultado, 'Error') === false ? 'success' : 'error';
        
        header("Location: index.php?action=home&$param=" . urlencode($resultado));
        exit();
    }
}
?>