<?php
$usuarioCookie = "";
if(isset($_COOKIE["usuario"])){
    $usuarioCookie = $_COOKIE["usuario"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tiendita DAM BOY</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

<div style="background:#4a90e2; padding:12px; color:white; text-align:center; font-size:22px; font-weight:bold;">
    Tiendita DAM BOY 🛒
</div>

<h2>Iniciar sesión</h2>

<form action="login.php" method="POST">
    Usuario:
    <input type="text" name="usuario" value="<?php echo $usuarioCookie; ?>" required>

    Contraseña:
    <input type="password" name="password" required>

    <input type="checkbox" name="recordar"> Recordarme

    <input type="submit" value="Entrar">
</form>

</body>
</html>
