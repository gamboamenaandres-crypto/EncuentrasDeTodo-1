<?php 
// Esta vista requiere la variable $productos (objeto mysqli_result)
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - SGCI Urabá</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success-msg { color: green; background: #e6ffe6; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .action-link { margin-right: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
        .delete-link { color: red; }
    </style>
</head>
<body>
    <h1>📦 Gestión y CRUD de Inventario</h1>
    <p><a href="index.php?action=home">Volver al Dashboard</a></p>

    <?php if ($msg): ?>
        <div class="success-msg">✅ <?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <p>
        <a href="index.php?action=inventario_add" class="action-link" style="color: green;">+ Agregar Nuevo Producto</a>
    </p>

    <?php if ($productos->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($producto = $productos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['id_producto']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre_producto']); ?></td>
                        <td>$ <?php echo number_format($producto['precio'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                        <td>
                            <a href="index.php?action=inventario_edit&id=<?php echo $producto['id_producto']; ?>" class="action-link">Modificar</a>
                            | 
                            <a href="index.php?action=inventario_delete&id=<?php echo $producto['id_producto']; ?>" class="delete-link" onclick="return confirm('¿Está seguro de eliminar este producto?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay productos registrados en el inventario.</p>
    <?php endif; ?>

</body>
</html>