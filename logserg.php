<?php
$usuario = "";
$contrasena = "";

if (isset($_POST['logear'])) {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];


    if ($usuario == 'Eneko', 'Julian', 'Erlantz', ''&& $contrasena == 'Pescador') {
       session_start();
       $_SESSION['usuario'] = "Eneko";
       echo "<center><h1>Bienvenido, has iniciado sesión correctamente</h1></center>";
    } else {
       echo "<center><h1>Usuario o contraseña incorrectos</h1></center>";
    }
}
