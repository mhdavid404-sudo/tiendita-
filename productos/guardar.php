<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}

include("../conexion.php"); // Ruta corregida ✅

$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];

$sql = "INSERT INTO productos (nombre, descripcion, precio, cantidad)
        VALUES ('$nombre', '$descripcion', '$precio', '$cantidad')";

mysqli_query($conexion, $sql);


header("Location: lista.php");
exit;
?>