<?php
include "conexion.php";
include "models/User.php";

$userModel = new User($conexion);

if (isset($_POST["actualizar"])) {

    $id     = $_POST["id"];
    $nombre = $_POST["nombre"];
    $email  = $_POST["email"];

    $userModel->updateUser($id, $nombre, $email);

    header("Location: usuarios.php");
}
?>
