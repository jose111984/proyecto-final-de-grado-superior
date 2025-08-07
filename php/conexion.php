<?php
ini_set('display_errors', 1); 
error_reporting(E_ALL);  

$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$base_de_datos = "hotelluna";

$conn = new mysqli($servidor, $usuario, $contraseña, $base_de_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión exitosa con la base de datos 'hotelluna'!";
?>