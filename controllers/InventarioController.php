<?php
// controllers/InventarioController.php

class InventarioController {
    
    // Función de control de acceso: Solo Admin (Rol 1)
    private static function checkAdminAccess() {
        // Si no existe la sesión o el rol NO es 1 (Administrador)
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
            header('Location: index.php?action=home&error=' . urlencode('Acceso denegado. Función solo para Administradores.'));
            exit();
        }
    }

    // RF-2 (Mostrar): Listado de productos
    public static function listProductos() {
        self::checkAdminAccess();
        
        // Garantizar la carga del modelo
        if (!class_exists('InventarioModel')) {
            require_once 'models/InventarioModel.php';
        }

        $model = new InventarioModel();
        // $productos será un objeto mysqli_result
        $productos = $model->getAllProductos(); 
        
        require 'views/inventario/list.php';
    }

    // RF-2 (Agregar): Muestra formulario o procesa POST
    public static function addProduct() {
        self::checkAdminAccess();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $precio = (float)($_POST['precio'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);
            
            // Garantizar la carga del modelo
            if (!class_exists('InventarioModel')) {
                require_once 'models/InventarioModel.php';
            }
            
            $model = new InventarioModel();
            if ($model->insertProducto($nombre, $precio, $stock)) {
                $success = "Producto agregado correctamente.";
            } else {
                $success = "Error al agregar producto."; // Redirigimos como éxito para mostrar el mensaje
            }
            header('Location: index.php?action=inventario_list&msg=' . urlencode($success));
            exit();
        }
        
        // Muestra el formulario
        require 'views/inventario/add.php'; 
    }
    
    // RF-2 (Eliminar)
    public static function deleteProduct() {
        self::checkAdminAccess();
        
        if (!isset($_GET['id'])) {
            header('Location: index.php?action=inventario_list&msg=' . urlencode('ID de producto no especificado.'));
            exit();
        }
        
        $id = (int)$_GET['id'];
        
        // Garantizar la carga del modelo
        if (!class_exists('InventarioModel')) {
            require_once 'models/InventarioModel.php';
        }
        
        $model = new InventarioModel();
        if ($model->deleteProducto($id)) {
            $msg = "Producto eliminado correctamente.";
        } else {
            $msg = "Error al eliminar producto.";
        }
        header('Location: index.php?action=inventario_list&msg=' . urlencode($msg));
        exit();
    }
    
    // RF-2 (Modificar): Lógica de edición
    public static function editProduct() {
        self::checkAdminAccess();
        
        if (!class_exists('InventarioModel')) {
            require_once 'models/InventarioModel.php';
        }
        $model = new InventarioModel();
        $id = (int)$_GET['id'];
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $precio = (float)($_POST['precio'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);
            
            if ($model->updateProducto($id, $nombre, $precio, $stock)) {
                $msg = "Producto ID {$id} actualizado correctamente.";
            } else {
                $msg = "Error al actualizar producto.";
            }
            header('Location: index.php?action=inventario_list&msg=' . urlencode($msg));
            exit();
        }
        
        // Cargar datos del producto para el formulario GET
        $producto = $model->getProductoById($id);
        if (!$producto) {
            header('Location: index.php?action=inventario_list&msg=' . urlencode('Producto no encontrado.'));
            exit();
        }
        require 'views/inventario/edit.php';
    }
}
?>