<?php
session_start();
include("includes/conexion.php");

if(isset($_GET['id']) && isset($_SESSION['id'])){

    $id = intval($_GET['id']);
    $usuario = $_SESSION['id'];

    // eliminar solo si pertenece al usuario
    $sql = "DELETE FROM materias WHERE id=$id AND usuario_id=$usuario";

    $conexion->query($sql);
}

header("Location: dashboard.php");
exit();
?>