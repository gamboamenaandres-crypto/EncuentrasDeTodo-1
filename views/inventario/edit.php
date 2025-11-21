<?php 
// Esta vista requiere la variable $producto (array asociativo) del controlador
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Producto - SGCI Urabá</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 400px; margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>✍️ Modificar Producto: <?php echo htmlspecialchars($producto['nombre_producto']); ?></h1>
    <p><a href="index.php?action=inventario_list">Volver al Listado</a></p>

    <form action="index.php?action=inventario_edit&id=<?php echo htmlspecialchars($producto['id_producto']); ?>" method="POST">
        
        <label for="nombre">Nombre del Producto:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" required>

        <label for="precio">Precio:</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>

        <label for="stock">Stock Actual:</label>
        <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($producto['stock']); ?>" required>

        <button type="submit">Actualizar Producto</button>
    </form>
</body>
</html>