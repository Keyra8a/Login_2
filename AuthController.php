<?php
include "conexion.php";
include "models/User.php";

$userModel = new User($conexion);

if (isset($_POST["registrar"])) {

    $nombre   = $_POST["nombre"];
    $email    = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if ($userModel->create($nombre, $email, $password)) {
        header("Location: index.php?msg=registrado");
    } else {
        echo "Error al registrar.";
    }
}

if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $usuario = $userModel->login($email);

    if ($usuario && password_verify($password, $usuario["password"])) {
        header("Location: usuarios.php");
    } else {
        echo "Datos incorrectos.";
    }
}
?>
