<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <!-- IMPORTANTE: subir un nivel para llegar a estilo.css -->
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>

<div style="background:#4a90e2; padding:12px; color:white; text-align:center; font-size:22px; font-weight:bold;">
    Agregar Producto ➕
</div>

<!-- IMPORTANTE: regresar a la lista correctamente -->
<a href="lista.php">⬅️ Regresar</a>
<br><br>

<form action="guardar.php" method="POST">
    Nombre:
    <input type="text" name="nombre" required> <br><br>

    Descripción:
    <input type="text" name="descripcion" required> <br><br>

    Precio:
    <input type="number" step="0.01" name="precio" required> <br><br>

    Cantidad:
    <input type="number" name="cantidad" required> <br><br>

    <input type="submit" value="Guardar Producto">
</form>

</body>
</html>
