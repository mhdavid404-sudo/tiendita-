<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}

include("../conexion.php");

$id = $_GET["id"];

// Obtener los datos del producto
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
<div style="background:#4a90e2; padding:12px; color:white; text-align:center; font-size:22px; font-weight:bold;">
    Editar Producto ✏️
</div>

<a href="lista.php">⬅️ Regresar</a>
<br><br>

<form action="actualizar.php" method="POST">
    <input type="hidden" name="id" value="<?= $fila["id"] ?>">

    Nombre:
    <input type="text" name="nombre" value="<?= $fila["nombre"] ?>" required><br><br>

    Descripción:
    <input type="text" name="descripcion" value="<?= $fila["descripcion"] ?>" required><br><br>

    Precio:
    <input type="number" step="0.01" name="precio" value="<?= $fila["precio"] ?>" required><br><br>

    Cantidad:
    <input type="number" name="cantidad" value="<?= $fila["cantidad"] ?>" required><br><br>

    <input type="submit" value="Actualizar Producto">
</form>

</body>
</html>
