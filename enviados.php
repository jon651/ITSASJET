<?php
session_start();
include("conexion.php");

$usuario_id = $_SESSION["usuario_id"];
?>

<h2>Mensajes Enviados</h2>

<a href="bandeja.php">Bandeja</a> |
<a href="enviar.php">Redactar</a> |
<a href="logout.php">Cerrar sesión</a>

<hr>

<?php
$sql = "SELECT mensajes.*, usuarios.usuario AS destinatario
        FROM mensajes
        JOIN usuarios ON mensajes.destinatario_id = usuarios.id
        WHERE remitente_id = $usuario_id
        ORDER BY fecha DESC";

$resultado = $conn->query($sql);

while ($fila = $resultado->fetch_assoc()) {
    echo "<div class='correo'>";
    echo "<strong>Para:</strong> " . $fila["destinatario"] . "<br>";
    echo "<strong>Asunto:</strong> " . $fila["asunto"] . "<br>";
    echo "<p>" . $fila["mensaje"] . "</p>";
    echo "<small>" . $fila["fecha"] . "</small>";
    echo "</div><hr>";
}
?>
