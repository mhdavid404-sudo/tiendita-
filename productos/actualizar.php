<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}

include("../conexion.php");

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];

$sql = "UPDATE productos SET 
        nombre='$nombre', 
        descripcion='$descripcion', 
        precio='$precio', 
        cantidad='$cantidad' 
        WHERE id=$id";

mysqli_query($conexion, $sql);

header("Location: lista.php");
?>
