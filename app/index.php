<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">
    <h2 class="text-center mb-4">Gestión de Usuarios</h2>

    <div class="text-end mb-3">
        <a href="crear.php" class="btn btn-success">+ Agregar Usuario</a>
    </div>

    <div class="card p-3 shadow">
        <table class="table table-striped table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $resultado = $conexion->query("SELECT * FROM usuarios");

                while($fila = $resultado->fetch_assoc()) {
                    echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['nombre']}</td>
                        <td>{$fila['email']}</td>
                        <td>
                            <a href='editar.php?id={$fila['id']}' class='btn btn-warning btn-sm'>Editar</a>
                            <a href='eliminar.php?id={$fila['id']}' class='btn btn-danger btn-sm'>Eliminar</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>