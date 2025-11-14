<?php
include "conexion.php";
include "models/User.php";

$userModel = new User($conexion);

$id = $_GET["id"];
$usuario = $userModel->getUserById($id);
?>

<h2>Editar Usuario</h2>

<form action="UserController.php" method="POST">

    <input type="hidden" name="id" value="<?= $usuario["id"] ?>">

    <input type="text" name="nombre"
        value="<?= $usuario["nombre"] ?>" required>

    <input type="email" name="email"
        value="<?= $usuario["email"] ?>" required>

    <button type="submit" name="actualizar">Actualizar</button>

</form>
