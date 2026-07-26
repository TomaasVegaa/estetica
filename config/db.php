<?php
// config/db.php
$host = '127.0.0.1';
$db   = 'bd_estetica';
$user = 'root'; // Usuario por defecto de XAMPP
$pass = '';     // Contraseña por defecto vacía en XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si la BD no existe, intentamos conectar sin seleccionar BD y la creamos
    if ($e->getCode() == 1049) {
        $dsn_no_db = "mysql:host=$host;charset=$charset";
        try {
            $pdo = new PDO($dsn_no_db, $user, $pass, $options);
            $pdo->exec("CREATE DATABASE `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$db`");
        } catch (\PDOException $e2) {
            die("Error de conexión y creación de BD: " . $e2->getMessage());
        }
    } else {
        die("Error de conexión: " . $e->getMessage());
    }
}
?>
