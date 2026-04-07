<?php
// Configuración de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_api');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');

// Crear la conexión PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanzar excepciones si hay error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devolver arrays asociativos
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Usar prepared statements reales
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

     echo "Conexión exitosa";
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>