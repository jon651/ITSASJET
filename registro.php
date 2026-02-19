<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, password) VALUES ('$usuario', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Usuario registrado correctamente <a href='login.php'>Iniciar sesión</a>";
    } else {
        echo "Error: El usuario ya existe";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilo.css">
</head>
<body>

<h2>Registro</h2>

<form method="POST">
    Usuario: <input type="text" name="usuario" required><br>
    Contraseña: <input type="password" name="password" required><br>
    <button type="submit">Registrarse</button>
</form>

<a href="login.php">Ir a Login</a>

</body>
</html>
