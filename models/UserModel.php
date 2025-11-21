<?php

class UserModel {
    
    // Propiedad para almacenar la conexión a la BD
    private $db;
    // Ruta del archivo de log para depuración temporal
    private $logFile;

    public function __construct() {
        // Asegura que la clase Database está disponible
        if (!class_exists('Database')) {
            require_once 'config/database.php';
        }
        $this->db = Database::connect();
        $this->logFile = __DIR__ . '/../logs/auth_debug.log';
    }

    private function logDebug($msg) {
        $time = date('Y-m-d H:i:s');
        $entry = "[{$time}] " . $msg . PHP_EOL;
        @file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * 
     * @param string $username El nombre de usuario (ej. 'admin')
     * @param string $password La contraseña en texto plano (ej. '123456')
     * @return array|false Devuelve el array del usuario si es exitoso, o 'false' si falla.
     */
    public function findUserByCredentials($username, $password) {
        $username = trim((string)$username);
        $password = trim((string)$password);

        $this->logDebug("Login attempt for username='{$username}'");

        // 1. Preparar la consulta SQL para evitar Inyección SQL.
        $stmt = $this->db->prepare("SELECT id_usuario, password, id_tipo_usuario FROM tbl_usuarios WHERE username = ?");
        if (!$stmt) {
            $this->logDebug("prepare() failed: " . $this->db->error);
            return false;
        }
        $stmt->bind_param("s", $username);
        if (!$stmt->execute()) {
            $this->logDebug("execute() failed: " . $stmt->error);
            $stmt->close();
            return false;
        }
        $resultado = $stmt->get_result();

        // 2. Verificar si la consulta devolvió al usuario.
        if ($resultado->num_rows === 0) {
            // Si num_rows es 0, el 'username' no existe o la conexión falló.
            $this->logDebug("No user found for username='{$username}'");
            $stmt->close();
            return false; 
        }

        // 3. Obtener los datos y el valor almacenado en la columna `password`.
        $usuario = $resultado->fetch_assoc();
        $hashAlmacenado = $usuario['password'];
        $this->logDebug("Found user id={$usuario['id_usuario']}, stored password length=" . strlen($hashAlmacenado));

        // 4. Detectar si el valor almacenado es un hash reconocido por password_*.
        $info = password_get_info($hashAlmacenado);

        // Si no es un hash reconocido (algo === 0), asumimos que está en texto plano.
        if ($info['algo'] === 0) {
            // Comparación directa (temporal) para compatibilidad con datos antiguos.
            $this->logDebug("Stored password does not look like a hash for user id={$usuario['id_usuario']}");
            if ($password === $hashAlmacenado) {
                // Migramos el registro a un hash seguro para futuras autenticaciones.
                $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $this->db->prepare("UPDATE tbl_usuarios SET password = ? WHERE id_usuario = ?");
                if ($upd) {
                    $upd->bind_param("si", $nuevoHash, $usuario['id_usuario']);
                    if (!$upd->execute()) {
                        $this->logDebug("Failed to update migrated hash for user id={$usuario['id_usuario']}: " . $upd->error);
                    } else {
                        $this->logDebug("Successfully migrated plaintext password to hash for user id={$usuario['id_usuario']}");
                    }
                    $upd->close();
                } else {
                    $this->logDebug("prepare() for update failed: " . $this->db->error);
                }
                $stmt->close();
                return $usuario;
            }
            $stmt->close();
            return false;
        }

        // Si es un hash válido, verificamos con password_verify.
        if (password_verify($password, $hashAlmacenado)) {
            $this->logDebug("Password verified for user id={$usuario['id_usuario']}");
            // Rehash si el algoritmo/config cambió.
            if (password_needs_rehash($hashAlmacenado, PASSWORD_DEFAULT)) {
                $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $this->db->prepare("UPDATE tbl_usuarios SET password = ? WHERE id_usuario = ?");
                if ($upd) {
                    $upd->bind_param("si", $nuevoHash, $usuario['id_usuario']);
                    if (!$upd->execute()) {
                        $this->logDebug("Failed to rehash password for user id={$usuario['id_usuario']}: " . $upd->error);
                    } else {
                        $this->logDebug("Rehashed password for user id={$usuario['id_usuario']}");
                    }
                    $upd->close();
                } else {
                    $this->logDebug("prepare() for rehash failed: " . $this->db->error);
                }
            }
            $stmt->close();
            return $usuario;
        }

        $this->logDebug("Password verification failed for user id={$usuario['id_usuario']}");
        $stmt->close();
        return false;
    }

    /**
     * Método auxiliar para obtener todos los productos.
     * Se usará en la vista de Inventario (Admin) y en la vista de Venta (Cajero).
     * Cumple con RF-2 (Mostrar).
     *
     * @return mysqli_result|false El resultado de la consulta.
     */
    public function getProductos() {
        $query = "SELECT * FROM tbl_productos ORDER BY nombre_producto";
        return $this->db->query($query);
    }
}
?>