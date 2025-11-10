<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: index.php");
    exit;
}

include("conexion.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = $_SESSION["usuario"];
    $pass_actual = md5($_POST["actual"]);
    $pass_nueva = md5($_POST["nueva"]);

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$pass_actual'";
    $resultado = mysqli_query($conexion, $sql);

    if(mysqli_num_rows($resultado) == 1){
        $sqlUpdate = "UPDATE usuarios SET password='$pass_nueva' WHERE usuario='$usuario'";
        mysqli_query($conexion, $sqlUpdate);
        echo "<script>alert('Contraseña actualizada correctamente'); window.location='menu.php';</script>";
    }else{
        echo "<script>alert('La contraseña actual es incorrecta'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cambiar Contraseña</title>
        <link rel="stylesheet" href="estilo.css">

</head>
<body>

<h2>Cambiar Contraseña 🔑</h2>

<form method="POST">
    Contraseña Actual:
    <input type="password" name="actual" required> <br><br>

    Nueva Contraseña:
    <input type="password" name="nueva" required> <br><br>

    <input type="submit" value="Actualizar Contraseña">
</form>

</body>
</html>
