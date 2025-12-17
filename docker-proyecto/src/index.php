<?php
$host = 'db';
$db   = 'miapp';
$user = 'usuario';
$pass = 'UsuarioPass123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    echo "<h1>Conexión OK!</h1>";
    $result = $pdo->query("SELECT NOW() as fecha")->fetch();
    echo "<p>Fecha MySQL: " . $result['fecha'] . "</p>";
} catch (PDOException $e) {
    echo "<h1>Error de conexión:</h1>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
