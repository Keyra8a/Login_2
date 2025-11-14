<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login_db";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_errno) {
    die("Error al conectar: " . $conexion->connect_error);
}
?>
