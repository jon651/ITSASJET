<?php
session_start();
include("conexion.php");

$usuario_id = $_SESSION["usuario_id"];

$conn->query("DELETE FROM mensajes 
              WHERE destinatario_id = $usuario_id 
              OR remitente_id = $usuario_id");

header("Location: bandeja.php");
exit();
?>
