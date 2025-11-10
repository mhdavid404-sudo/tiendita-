<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}

include("../conexion.php");

$id = $_GET["id"];

$sql = "DELETE FROM productos WHERE id = $id";
mysqli_query($conexion, $sql);

header("Location: lista.php");
?>
