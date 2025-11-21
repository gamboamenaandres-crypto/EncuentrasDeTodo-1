<?php
// config/database.php
date_default_timezone_set('America/Bogota');
class Database {
    
    private static $host = 'localhost';
    private static $user = 'root'; 
    // ¡CRÍTICO! En la mayoría de XAMPP, la contraseña por defecto es vacía.
    private static $pass = '';    
    private static $db = 'sgci_uraba';

    public static function connect() {
        $mysqli = new mysqli(self::$host, self::$user, self::$pass, self::$db);
        
        // --- DEPURACIÓN CRÍTICA ---
        if ($mysqli->connect_errno) {
            // Si esto falla, el script se detiene y te dice la razón.
            die("🔴 FATAL ERROR: No se pudo conectar a MySQL. Razón: " . $mysqli->connect_error); 
        }
        // --------------------------
        
        $mysqli->set_charset("utf8");
        return $mysqli;
    }
}
?>