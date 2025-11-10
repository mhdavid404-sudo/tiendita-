<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}

include("../conexion.php");

$sql = "SELECT * FROM productos";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
    <link rel="stylesheet" href="../estilo.css">
</head>

<body>

<div style="background:#4a90e2; padding:12px; color:white; text-align:center; font-size:22px; font-weight:bold;">
    Catálogo de Productos 🛍️
</div>

<a href="../menu.php">⬅️ Regresar al menú</a>
<br><br>

<a href="agregar.php">➕ Agregar Producto</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Acciones</th>
    </tr>

    <?php while($fila = mysqli_fetch_assoc($resultado)){ ?>
        <tr>
            <td><?= $fila["id"] ?></td>
            <td><?= $fila["nombre"] ?></td>
            <td><?= $fila["descripcion"] ?></td>
            <td>$ <?= number_format($fila["precio"], 2) ?></td>
            <td><?= $fila["cantidad"] ?></td>

            <td>
                <a href="editar.php?id=<?= $fila["id"] ?>">✏️ Editar</a> | 
                <a href="eliminar.php?id=<?= $fila["id"] ?>" onclick="return confirm('¿Seguro que quieres eliminar este producto?');">🗑️ Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
