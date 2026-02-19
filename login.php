<?php
$user = $_POST["User"];
$contraseña = $_POST["contraseña"];
$correcto = false;


$lineas_archivo = file("inicio.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lineas_archivo as $linea) {
   
    $datos_usuario = explode(",", $linea);
    
  
    $nombre_en_archivo = trim($datos_usuario[0]);
    $password_en_archivo = trim($datos_usuario[2]); 
    
    if ($user == $nombre_en_archivo || $password_en_archivo == $contraseña) {
        $correcto = true;
        $user = $nombre_en_archivo;
        break;
    }
}
if ($correcto) {
    $mensaje = "Login aceptado: Bienvenido $user.   
";
} else {
    $mensaje = "El usuario o contraseña no son correctos   
";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1><?php echo $mensaje; ?></h1>
</body>
</html>

</html>