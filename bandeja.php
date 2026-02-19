<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilo.css">
<title>Bandeja de entrada</title>
</head>
<body>

<h2>Bandeja de entrada</h2>

<a href="enviar.php">Redactar</a> |
<a href="enviados.php">Enviados</a> |
<a href="eliminar_todo.php">Eliminar todo</a> |
<a href="logout.php">Cerrar sesión</a>

<hr>

<?php
$sql = "SELECT mensajes.*, usuarios.usuario AS remitente 
        FROM mensajes
        JOIN usuarios ON mensajes.remitente_id = usuarios.id
        WHERE destinatario_id = $usuario_id
        ORDER BY fecha DESC";

$resultado = $conn->query($sql);

while ($fila = $resultado->fetch_assoc()) {
    echo "<div class='correo'>";
    echo "<strong>De:</strong> " . $fila["remitente"] . "<br>";
    echo "<strong>Asunto:</strong> " . $fila["asunto"] . "<br>";
    echo "<p>" . $fila["mensaje"] . "</p>";
    echo "<small>" . $fila["fecha"] . "</small>";
    echo "</div><hr>";
}
?>

</body>
</html>
