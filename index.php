<?php
// index.php
session_start();

// Carga de configuración y modelos
require_once 'config/database.php';
require_once 'models/UserModel.php';
require_once 'models/VentaModel.php';
require_once 'models/InventarioModel.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/VentaController.php';
require_once 'controllers/InventarioController.php';

// Definir la ruta solicitada
$action = $_GET['action'] ?? 'home';

// Enrutamiento simple
switch ($action) {
    case 'login':
        AuthController::login();
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'generar_factura':
        VentaController::generarFactura();
        break;
    case 'ver_factura':
        VentaController::verFactura();
        break;
    case 'procesar_venta':
        VentaController::procesarVenta();
        break;
    case 'reporte_ventas':
        VentaController::mostrarReporteDiario();
        break;
    // 📦📦📦 RF-2: GESTIÓN DE INVENTARIO (CRUD) 📦📦📦
    case 'inventario_list':
        InventarioController::listProductos();
        break;
    case 'inventario_add':
        InventarioController::addProduct();
        break;
    case 'inventario_edit':
        InventarioController::editProduct();
        break;
    case 'inventario_delete':
        InventarioController::deleteProduct();
        break;
    case 'home':
        // Cargar vista principal (Dashboard) si está autenticado
        if (isset($_SESSION['id_usuario'])) {
            require 'views/dashboard.php';
        } else {
            require 'views/login.php';
        }
        break;
    default:
        http_response_code(404);
        echo "404 - Página no encontrada.";
        break;
}
?>