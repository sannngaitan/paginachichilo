<?php
$conexion = new mysqli("localhost", "root", "", "chichilo");

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$personas = $_POST['personas'];
$mensaje = $_POST['mensaje'];


$sql = "INSERT INTO reservas (nombre, telefono, email, fecha, hora, mensaje)
        VALUES ('$nombre', '$telefono', '$email', '$fecha', '$hora', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>Reserva guardada correctamente</h2>";
    echo "<a href='index.php'>Volver al inicio</a>";
} else {
    echo "❌ Error al guardar: " . $conexion->error;
}

$conexion->close();
?>