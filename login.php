<?php
session_start();
include("conexion.php"); // ✅ Ruta correcta a la conexión

$usuario = $_POST["usuario"];
$pass = md5($_POST["password"]); // ✅ Convertir a MD5

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$pass'";
$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) == 1){
    
    $_SESSION["usuario"] = $usuario;

    if(isset($_POST["recordar"])){
        setcookie("usuario", $usuario, time() + (60*60*24*30));
    }

    header("Location: menu.php");
}else{
    echo "Usuario o contraseña incorrectos";
}
?>
