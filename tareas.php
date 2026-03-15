<?php
session_start();
include "includes/conexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$titulo = $_POST["titulo"];
$descripcion = $_POST["descripcion"];
$fecha_entrega = $_POST["fecha_entrega"];
$prioridad = $_POST["prioridad"];
$materia_id = $_POST["materia_id"];
$usuario_id = $_SESSION["id"];

$sql = "INSERT INTO tareas (titulo, descripcion, fecha_entrega, prioridad, materia_id, usuario_id)
VALUES ('$titulo','$descripcion','$fecha_entrega','$prioridad','$materia_id','$usuario_id')";

$conexion->query($sql);

header("Location: dashboard.php");
exit();

}
?>