<?php 
include("conexion.php");

$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM usuarios WHERE id=$id");
$usuario = $resultado->fetch_assoc();

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $conexion->query("UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex justify-content-center align-items-center" style="height: 100vh;">

<div class="card p-4 shadow" style="width: 350px;">
    <h3 class="text-center mb-3">Editar Usuario</h3>

    <form method="POST">
        <input type="text" name="nombre" class="form-control mb-3" value="<?= $usuario['nombre'] ?>" required>
        <input type="email" name="email" class="form-control mb-3" value="<?= $usuario['email'] ?>" required>

        <button type="submit" class="btn btn-warning w-100">Actualizar</button>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver</a>
    </form>
</div>

</body>
</html>