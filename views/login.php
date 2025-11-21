<?php
    $page_title = 'SGCI Urabá - Iniciar Sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <style>
        /* Variables Globales (Asegurar consistencia) */
        :root {
            --primary: #4A90E2; /* Azul para énfasis */
            --text-color: #333;
            --bg-light: #f4f7f6;
            --white: #fff;
            --border-color: #ddd;
            --shadow-light: 0 4px 12px rgba(0,0,0,0.1);
            --danger: #E24A4A;
        }

        /* Estilos específicos para la pantalla de Login */
        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--primary); /* Fondo azul para la pantalla de login */
            color: var(--text-color);
            margin: 0;
            display: flex; /* Centrar el panel */
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .card {
            background: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow-light);
            padding: 30px;
            margin: 20px;
        }

        .login-panel {
            width: 100%;
            max-width: 400px; /* Tamaño fijo para el formulario */
            text-align: center;
        }

        .login-panel h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: var(--primary);
            font-size: 1.8rem;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
        }

        /* Formulario */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        label {
            text-align: left;
            font-weight: bold;
            color: var(--text-color);
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus, 
        input[type="password"]:focus {
            border-color: var(--primary);
            outline: none;
        }

        button[type="submit"] {
            background: var(--primary);
            color: var(--white);
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: bold;
            transition: background 0.3s;
            margin-top: 10px;
        }
        
        button[type="submit"]:hover {
            background: #3A7AD2;
        }
        
        /* Mensaje de error */
        .error {
            background-color: #fdd;
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: left;
            font-weight: bold;
        }
        /* Texto de credenciales de prueba */
        .credentials-hint {
            margin-top: 20px;
            text-align: center;
            font-size: 0.85em;
            color: #777;
        }
    </style>
</head>
<body class="login-center">
    <div class="card login-panel">
        <h2>Acceso al Sistema</h2>
        
        <?php 
        // Mostrar mensaje de error si existe (viene del AuthController)
        if (isset($error)): ?>
            <p class="error">⚠️ <?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <form action="index.php?action=login" method="POST">
            
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">Iniciar Sesión</button>
        </form>
        
        <p style="margin-top: 20px; text-align: center; font-size: 0.8em;">
            Credenciales de prueba: Admin: **admin / 123456** | Cajero: **cajero1 / 123456**
        </p>
    </div>
</body>
</html>