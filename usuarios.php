<?php
include "conexion.php";
include "models/User.php";

$userModel = new User($conexion);
$usuarios = $userModel->all();
?>

<h2>Usuarios Registrados</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Email</th>
    <th>Acciones</th>
</tr>

<?php foreach ($usuarios as $u): ?>
<tr>
    <td><?= $u["id"] ?></td>
    <td><?= $u["nombre"] ?></td>
    <td><?= $u["email"] ?></td>
    <td>
        <a href="editar.php?id=<?= $u["id"] ?>">Editar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
