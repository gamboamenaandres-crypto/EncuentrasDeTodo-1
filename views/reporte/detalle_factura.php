<?php
// views/reporte/detalle_factura.php
// $factura y $detalles vienen de VentaController::verFactura()

if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php?action=login');
    exit();
}
?>
<?php
    $page_title = 'Detalle Factura #' . $factura['id_factura'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <style>
        /* Variables y Reset Básico (pueden ir en style.css) */
        :root {
            --primary: #4A90E2; /* Azul para énfasis */
            --secondary: #50E3C2; /* Color de acento */
            --text-color: #333;
            --text-muted: #666;
            --bg-light: #f4f7f6;
            --white: #fff;
            --border-color: #ddd;
            --shadow-light: 0 2px 4px rgba(0,0,0,0.05);
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 900px; /* Un poco más angosto para detalles de factura */
            margin: 0 auto;
            padding: 20px;
        }

        /* Componentes Comunes */
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow-light);
            padding: 20px;
            margin-bottom: 20px;
        }
        .text-muted {
            color: var(--text-muted);
            text-decoration: none;
        }
        .text-muted:hover {
            color: var(--primary);
        }
        .button-ghost {
            background: none;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .button-ghost:hover {
            background: var(--primary);
            color: var(--white);
        }
        
        /* Encabezado */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .app-logo {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }
        .app-nav a {
            padding: 0 10px;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Contenido de Factura */
        .factura-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .factura-header h2 {
            margin: 0;
            color: var(--primary);
        }
        .factura-links a {
            margin-left: 15px;
            color: var(--primary);
            text-decoration: none;
        }
        .factura-links a:hover {
            text-decoration: underline;
        }

        .info-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        .info-section p {
            margin: 0;
            padding: 5px 0;
        }
        .info-section strong {
            color: var(--primary);
        }
        .info-section .total-display {
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Tabla de Productos */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        thead th {
            background-color: var(--primary);
            color: var(--white);
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid var(--primary);
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody td {
            padding: 10px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        .text-right {
            text-align: right;
        }
        .table-title {
            color: var(--text-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title">Detalle de Factura #<?php echo $factura['id_factura']; ?></div>
            <div class="nav-links"><a href="index.php?action=reporte_ventas">Volver al reporte</a> | <a href="index.php?action=home">Dashboard</a></div>
        </div>

        <header class="card" style="margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="font-weight:700;font-size:1.1rem;color:var(--primary)">ENCUENTRADETODO</div>
                <nav style="display:flex;gap:10px;align-items:center;">
                    <a href="index.php?action=home" class="text-muted">Dashboard</a>
                    <a href="index.php?action=reporte_ventas" class="text-muted">Reportes</a>
                    <a href="index.php?action=generar_factura" class="text-muted">Ventas</a>
                    <a href="index.php?action=inventario_list" class="text-muted">Inventario</a>
                </nav>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <?php if (isset($_SESSION['username'])): ?><div class="text-muted">Hola, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></div><?php endif; ?>
                <a href="index.php?action=logout" class="button-ghost">Cerrar sesión</a>
            </div>
        </header>
        <div class="card">
            <h3>Información</h3>
            <p><strong>Cajero:</strong> <?php echo htmlspecialchars($factura['nombre_usuario']); ?></p>
            <p><strong>Fecha:</strong> <?php echo $factura['fecha']; ?></p>
            <p><strong>Total:</strong> $<?php echo number_format($factura['total'], 2); ?></p>

    <h3>Productos</h3>
    <?php if ($detalles && $detalles->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($d = $detalles->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($d['nombre_producto']); ?></td>
                    <td><?php echo (int)$d['cantidad']; ?></td>
                    <td>$<?php echo number_format($d['precio'], 2); ?></td>
                    <td>$<?php echo number_format($d['subtotal'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No se encontraron detalles para esta factura.</p>
    <?php endif; ?>
        </div>
    </div>

</body>
</html>