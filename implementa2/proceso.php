<?php
require_once 'conexion.php';

$nombre = $_POST['nombre_clave'] ?? '';
$especie = $_POST['especie'] ?? '';
$elemento = $_POST['elemento_armonia'] ?? '';
$bio = $_POST['bio'] ?? '';

$imagenContenido = null;
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
    $imagenContenido = file_get_contents($_FILES['imagen']['tmp_name']);
}

$sql = "INSERT INTO ponies (nombre_clave, especie, elemento_armonia, bio, imagen) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$nombre, $especie, $elemento, $bio, $imagenContenido]);
    
    header("Location: tarjetas.php");
    exit();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>