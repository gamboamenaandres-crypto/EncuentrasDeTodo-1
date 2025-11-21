<?php
// views/reporte/ventas_diarias.php
// $reporte se recibe desde VentaController::mostrarReporteDiario()

// R2: Jerarquía - Doble verificación de acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    header('Location: index.php?action=home');
    exit();
}
$fecha_hoy = isset($fecha_seleccionada) ? $fecha_seleccionada : date('Y-m-d');
$total_dia = 0;
?>
<?php
    $page_title = 'Reporte de Ventas';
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
            max-width: 1200px;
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
        .btn {
            background: var(--primary);
            color: var(--white);
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #3A7AD2; /* Un poco más oscuro */
        }
        input[type="date"] {
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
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

        /* Contenido Principal */
        .report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .report-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .date-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        /* Tabla de Reporte */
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
        .action-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9em;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .total-row td {
            font-weight: bold;
            background-color: var(--secondary);
            color: var(--text-color);
            padding: 15px;
            border-top: 2px solid var(--primary);
        }
        .no-sales-message {
            padding: 20px 0;
            text-align: center;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title">📊 Reporte de Ventas Diarias</div>
            <div class="nav-links"><a href="index.php?action=home">Volver al Dashboard</a></div>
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
            <div style="display:flex;align-items:center;gap:12px;">
                <h3 style="margin:0;">Fecha: <?php echo $fecha_hoy; ?></h3>
                <form method="GET" action="index.php" style="margin-left:auto;display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="action" value="reporte_ventas">
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($fecha_hoy); ?>">
                    <button class="btn" type="submit">Buscar</button>
                </form>
            </div>

            <?php 
            if ($reporte && $reporte->num_rows > 0): 
            ?>
                <table>
            <thead>
                <tr>
                    <th>ID Factura</th>
                    <th>Fecha y Hora</th>
                    <th>Cajero</th>
                    <th>Total Factura</th>
                            <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while($factura = $reporte->fetch_assoc()): 
                    $total_dia += $factura['total'];
                ?>
                <tr>
                    <td><?php echo $factura['id_factura']; ?></td>
                    <td><?php echo $factura['fecha']; ?></td>
                    <td><?php echo htmlspecialchars($factura['nombre_usuario']); ?></td>
                    <td>$<?php echo number_format($factura['total'], 2); ?></td>
                    <td style="width:140px;">
                        <a class="action-link" href="index.php?action=ver_factura&id=<?php echo $factura['id_factura']; ?>">Ver detalles</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">TOTAL DE VENTAS DEL DÍA:</td>
                    <td>$<?php echo number_format($total_dia, 2); ?></td>
                </tr>
            </tbody>
        </table>
            <?php 
            else: 
            ?>
                <p>No se registraron ventas en la fecha de hoy (<?php echo $fecha_hoy; ?>).</p>
            <?php 
            endif; 
            ?>
        </div>
    </div>
</body>
</html>