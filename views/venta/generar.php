<?php
// views/venta/generar.php
// $productos se recibe desde VentaController::generarFactura()

// Asegurar que la sesión está activa y el rol es correcto (ya verificado en el controlador)
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php?action=login');
    exit();
}
?>
<?php
    $page_title = 'Generar Factura de Venta';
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
            --danger: #E24A4A;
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
            max-width: 1000px;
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
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: bold;
            width: 100%; /* Estilo para el botón de finalizar venta */
            font-size: 1.1rem;
        }
        .btn:hover {
            background: #3A7AD2; 
        }

        /* Encabezado de la App */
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
            font-weight: 500;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Venta/POS Styles */
        #venta-form {
            display: flex;
            flex-direction: column;
        }
        
        .product-search-section {
            padding: 10px 0 20px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
        }
        #product-search {
            width: 100%;
            padding: 12px;
            font-size: 1.1em;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        #product-search:focus {
            border-color: var(--primary);
            outline: none;
        }
        #search-hint {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 0.9em;
        }
        
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px dashed #eee;
            margin-top: 5px;
            background-color: #fcfcfc;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        .product-item:hover {
            background-color: #f0f0f0;
        }
        .product-info strong {
            color: var(--primary);
            font-weight: 600;
        }
        .product-info {
            flex-grow: 1;
        }
        .product-controls input[type="number"] {
            width: 60px;
            padding: 6px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            text-align: center;
        }

        /* Resumen de Venta */
        #items-list {
            padding: 10px 0;
            min-height: 50px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
        }
        #items-list p {
            margin: 5px 0;
            padding: 2px 0;
            border-bottom: 1px dotted #eee;
            display: flex;
            justify-content: space-between;
        }
        #items-list p:last-child {
            border-bottom: none;
        }

        #total-area {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--text-color);
            padding: 15px;
            background-color: var(--secondary);
            border-radius: 4px;
            text-align: right;
            border: 2px solid var(--primary);
        }
        #total-display {
            color: var(--danger);
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title">Generar Nueva Factura</div>
            <div class="nav-links"><a href="index.php?action=home">Volver al Dashboard</a></div>
        </div>
        <header class="card" style="margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="font-weight:700;font-size:1.1rem;color:var(--primary)">ENCUENTRADETODO</div>
                <nav style="display:flex;gap:10px;align-items:center;">
                    <a href="index.php?action=home" class="text-muted">Dashboard</a>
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

    <form id="venta-form" action="index.php?action=procesar_venta" method="POST">
        
        <h2>Productos Disponibles</h2>
            <div style="margin-bottom:10px;">
                <input type="search" id="product-search" placeholder="Buscar producto por nombre..." style="width:100%; padding:10px; font-size:1em;" autocomplete="off">
                <p id="search-hint" style="margin:6px 0 0; color:#666; font-size:0.9em">Escribe al menos 2 caracteres para buscar.</p>
            </div>
            <?php 
            // Mostrar listado de productos disponibles (ocultos inicialmente; se muestran tras búsqueda)
            if ($productos && $productos->num_rows > 0): 
                while($producto = $productos->fetch_assoc()):
                    // Mostrar solo productos con stock > 0
                    if ($producto['stock'] > 0):
            ?>
                <div class="product-item" style="display:none;" data-name="<?php echo htmlspecialchars(strtolower($producto['nombre_producto'])); ?>">
                <div class="product-info">
                    <strong><?php echo htmlspecialchars($producto['nombre_producto']); ?></strong> 
                    ($<?php echo number_format($producto['precio'], 2); ?>) 
                    - Stock: <?php echo $producto['stock']; ?>
                </div>
                <div class="product-controls">
                    <input type="number" 
                           id="qty_<?php echo $producto['id_producto']; ?>" 
                           name="qty[<?php echo $producto['id_producto']; ?>]" 
                           value="0" 
                           min="0" 
                           max="<?php echo $producto['stock']; ?>" 
                           style="width: 60px;" 
                           data-id="<?php echo $producto['id_producto']; ?>" 
                           data-price="<?php echo $producto['precio']; ?>" 
                              data-name="<?php echo htmlspecialchars($producto['nombre_producto']); ?>">
                </div>
            </div>
        <?php 
                endif;
            endwhile; 
        else: ?>
            <p>No hay productos disponibles en inventario.</p>
        <?php endif; ?>

        <hr>

        <h2>Resumen de la Venta</h2>
        <div id="items-list">
            <p>Seleccione cantidades arriba.</p>
        </div>

        <div id="total-area">
            Total a Pagar: $<span id="total-display">0.00</span>
        </div>
        
        <button type="submit" style="margin-top: 20px; padding: 15px;">
            Finalizar Venta y Generar Factura
        </button>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const form = document.getElementById('venta-form');
                const totalDisplay = document.getElementById('total-display');
                const itemsList = document.getElementById('items-list');

                // Función para recalcular el total y actualizar el resumen
                function updateSummary() {
                    let total = 0;
                    let summaryHTML = '';
                    
                    document.querySelectorAll('.product-controls input[type="number"]').forEach(input => {
                        const qty = parseInt(input.value) || 0;
                        const price = parseFloat(input.dataset.price);
                        const name = input.dataset.name;
                        const id = input.dataset.id;
                        
                        if (qty > 0) {
                            const subtotal = qty * price;
                            total += subtotal;
                            
                            summaryHTML += `<p>${qty} x ${name} = $${subtotal.toFixed(2)}</p>`;
                            
                            // Agrega campos ocultos para enviar al controlador (como array 'items')
                            summaryHTML += `<input type="hidden" name="items[${id}][id]" value="${id}">`;
                            summaryHTML += `<input type="hidden" name="items[${id}][cantidad]" value="${qty}">`;
                            summaryHTML += `<input type="hidden" name="items[${id}][precio]" value="${price.toFixed(2)}">`;
                        }
                    });
                    
                    itemsList.innerHTML = summaryHTML || '<p>Seleccione cantidades arriba.</p>';
                    totalDisplay.textContent = total.toFixed(2);
                }

                // Escuchar cambios en cualquier campo de cantidad
                document.querySelectorAll('.product-controls input[type="number"]').forEach(input => {
                    input.addEventListener('change', updateSummary);
                    input.addEventListener('keyup', updateSummary);
                });

                // --- BÚSQUEDA DE PRODUCTOS ---
                const searchInput = document.getElementById('product-search');
                const searchHint = document.getElementById('search-hint');
                const productItems = Array.from(document.querySelectorAll('.product-item'));

                function debounce(fn, delay){
                    let t;
                    return function(...args){
                        clearTimeout(t);
                        t = setTimeout(()=>fn.apply(this,args), delay);
                    }
                }

                function performSearch() {
                    const q = (searchInput.value || '').trim().toLowerCase();
                    if (q.length < 2) {
                        // ocultar todos para no listar todo en pantalla
                        productItems.forEach(el => el.style.display = 'none');
                        searchHint.textContent = 'Escribe al menos 2 caracteres para buscar.';
                        return;
                    }

                    let shown = 0;
                    productItems.forEach(el => {
                        const name = el.dataset.name || '';
                        if (name.indexOf(q) !== -1) {
                            el.style.display = '';
                            shown++;
                        } else {
                            el.style.display = 'none';
                        }
                    });

                    if (shown === 0) {
                        searchHint.textContent = 'No se encontraron productos.';
                    } else {
                        searchHint.textContent = shown + ' producto(s) encontrado(s).';
                    }
                }

                const debouncedSearch = debounce(performSearch, 250);
                searchInput.addEventListener('input', debouncedSearch);
                // Mostrar primeros resultados si el usuario pega texto y luego presiona Enter
                searchInput.addEventListener('keydown', (e)=>{
                    if (e.key === 'Enter') { e.preventDefault(); performSearch(); }
                });

                // Ocultar todos inicialmente (por si no se aplicó inline)
                productItems.forEach(el => el.style.display = 'none');

                // Evitar que el formulario se envíe si el total es cero
                form.addEventListener('submit', function(e) {
                    if (parseFloat(totalDisplay.textContent) <= 0) {
                        e.preventDefault();
                        alert("Debe seleccionar al menos un producto para generar la factura.");
                    }
                });

                updateSummary(); // Inicializar el resumen al cargar
            });
        </script>

        </div>
    </div>
    </form>
</body>
</html>