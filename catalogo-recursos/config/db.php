<?php
$host = getenv('DB_HOST') ?: 'localhost';
$base = getenv('DB_NAME') ?: 'catalogo_recursos';
$usuarioBd = getenv('DB_USER') ?: 'root';
$claveBd = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuarioBd,
        $claveBd,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Revisa config/db.php');
}
