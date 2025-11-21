<?php
// views/dashboard.php

// Asegurarse de que el usuario está autenticado, aunque el index.php ya lo hace.
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php?action=login');
    exit();
}
$rol = $_SESSION['rol'] ?? 0;
$rol_nombre = ($rol == 1) ? 'Administrador' : (($rol == 2) ? 'Cajero' : 'Invitado/Error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SGCI Urabá</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .alert-success { color: green; background: #e6ffe6; padding: 10px; border: 1px solid green; border-radius: 4px; margin-bottom: 20px; }
        .alert-error { color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; border-radius: 4px; margin-bottom: 20px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; border: 1px solid #ccc; padding: 10px; border-radius: 5px; }
        li a { text-decoration: none; color: #007bff; font-weight: bold; }
        li:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Bienvenido al SGCI Urabá</h1>
    <h2>Sesión de: <?php echo $rol_nombre; ?></h2>
    <p><a href="index.php?action=logout" style="color: red;">[Cerrar Sesión]</a></p>
    
    <?php 
    // Mostrar mensajes de éxito o error (ej. después de procesar una venta o un CRUD)
    if (isset($_GET['success'])): ?>
        <div class="alert-success">✅ Éxito: <?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert-error">❌ Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <h3>Módulos del Sistema (MVP)</h3>
    <ul>
        
        <?php if ($rol == 1 || $rol == 2): ?>
            <li>
                <a href="index.php?action=generar_factura">🛍️ Generar Nueva Factura de Venta</a>
            </li>
        <?php endif; ?>

        <?php if ($rol == 1): ?>
            <li>
                <a href="index.php?action=inventario_list">📦 Gestión y CRUD de Inventario</a>
                <p style="font-size: 0.9em; margin: 5px 0 0;">(Solo visible y accesible por Administradores)</p>
            </li>
            <li>
                <a href="index.php?action=reporte_ventas">📊 Reportes de Ventas Diarias</a>
                <p style="font-size: 0.9em; margin: 5px 0 0;"></p>
            </li>
        <?php endif; ?>
    </ul>
</body>
</html>