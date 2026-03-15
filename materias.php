<?php
session_start();
include "includes/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$nombre = $_POST["nombre"];
$color = $_POST["color"];
$usuario_id = $_SESSION["id"];

$sql = "INSERT INTO materias (nombre,color,usuario_id) 
VALUES ('$nombre','$color','$usuario_id')";

$conexion->query($sql);

header("Location: dashboard.php");
exit();

}
?>