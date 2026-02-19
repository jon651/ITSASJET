<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $remitente = $_SESSION["usuario_id"];
    $destinatario_nombre = $_POST["destinatario"];
    $asunto = $_POST["asunto"];
    $mensaje = $_POST["mensaje"];

    $buscar = $conn->query("SELECT id FROM usuarios WHERE usuario='$destinatario_nombre'");

    if ($buscar->num_rows > 0) {
        $fila = $buscar->fetch_assoc();
        $destinatario_id = $fila["id"];

        $conn->query("INSERT INTO mensajes (remitente_id, destinatario_id, asunto, mensaje)
                      VALUES ($remitente, $destinatario_id, '$asunto', '$mensaje')");

        echo "Mensaje enviado correctamente";
    } else {
        echo "Usuario no existe";
    }
}
?>

<h2>Redactar Mensaje</h2>

<a href="bandeja.php">Bandeja</a>

<form method="POST">
    Usuario destinatario:<br>
    <input type="text" name="destinatario" required><br><br>

    Asunto:<br>
    <input type="text" name="asunto" required><br><br>

    Mensaje:<br>
    <textarea name="mensaje" required></textarea><br><br>

    <button type="submit">Enviar</button>
</form>
