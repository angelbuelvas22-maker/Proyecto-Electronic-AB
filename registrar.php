<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$peticion = $_POST['peticion'];
$fecha = $_POST['fecha'];

$sql = "INSERT INTO contactos (nombre, correo, telefono, peticion, fecha_solicitud) 
        VALUES ('$nombre', '$correo', '$telefono', '$peticion', '$fecha')";

if (mysqli_query($conexion, $sql)) {
    echo "Guardado";
} else {
    echo "Error: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>