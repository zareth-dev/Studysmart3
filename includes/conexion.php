<?php

if ($_SERVER['SERVER_NAME'] == 'localhost') {

    // CONEXIÓN LOCAL (XAMPP)
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $base_datos = "studysmart";

} else {

    // CONEXIÓN HOSTING
    $host = "sql311.infinityfree.com";
    $usuario = "if0_41357747";
    $password = "Studysmart123";
    $base_datos = "if0_41357747_studysmart";

}

$conexion = new mysqli($host, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

?>