<?php
// Configuración de la conexión
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "mylittepony"; // Nombre exacto de tu captura

try {
    // Creamos la variable $pdo que tus tarjetas están buscando
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // Configurar para que nos avise si hay errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die("Error de conexión a XAMPP: " . $e->getMessage());
}
?>