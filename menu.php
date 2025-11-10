<?php
    session_start();
        if(!isset($_SESSION["usuario"])){
            header("location: index.php");
            exit;
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>menu</title>
    <link rel="stylesheet" href="estilo.css">

</head>
<body>
    <div style="background:#4a90e2; padding:12px; color:white; text-align:center; font-size:22px; font-weight:bold;">
    Tiendita DAM BOY 🛒
</div>

        <h2>Menu principal </h2>
        <div class="nav">
            <a href="productos/lista.php"> Ver Catálogo</a>
            <a href="cambiar_clave.php"> Cambiar Contraseña</a>
            <a href="logout.php"> Cerrar Sesión</a>
        </div>

</body>
</html>