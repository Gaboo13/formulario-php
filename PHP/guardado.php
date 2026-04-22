<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("conexion.php");

$nombre = $_POST["nombre"];
if (empty($nombre)) {
    die("Agrega un nombre valido");
}
$correo = $_POST["correo"];
if (empty($correo)) {
    die("Agrega un correo valido");
}
$telefono = $_POST["telefono"];
if (empty($telefono)) {
    die("Agrega un telefono valido");
}
$peticion = $_POST["peticion"];
if (empty($peticion)) {
    die("Agrega una peticion valida");
}
$fecha = $_POST["fecha"];

$sql = "INSERT INTO formulario (nombre,correo,telefono,peticion,fecha) VALUES ('$nombre','$correo','$telefono','$peticion','$fecha')";
if ($conn->query($sql) === TRUE) {
    header("Location: ../index.html?status=ok");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>