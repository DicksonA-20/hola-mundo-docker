<?php
$host = "db";
$user = "root";
$password = "root123";
$database = "hola_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>¡Hola Mundo con Docker y MySQL!</h1>";
echo "<p>Conexión a MySQL exitosa.</p>";
?>