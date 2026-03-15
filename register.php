<?php
session_start();
include("includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $verificar = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $verificar->bind_param("s", $email);
    $verificar->execute();
    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {

        echo "<script>alert('Este correo ya está registrado'); window.location='register.php';</script>";

    } else {

        // Insertar usuario
        $stmt = $conexion->prepare("INSERT INTO usuarios (Nombre, Apellido, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $apellido, $email, $password);

        if ($stmt->execute()) {

            echo "<script>alert('Usuario registrado correctamente'); window.location='login.php';</script>";

        } else {

            echo "<script>alert('Error al registrar usuario');</script>";

        }

    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>StudySmart — Crear cuenta</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/register.css">
</head>

<body>

<main class="auth">

  <div class="card">
  <div class="brand">
    <span class="brand__mark">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
        <path d="M12 3l10 6-10 6L2 9l10-6Z" fill="currentColor" opacity=".95"/>
        <path d="M6.5 11.2v6.2c0 1 2.6 2.6 5.5 2.6s5.5-1.6 5.5-2.6v-6.2l-5.5 3.3-5.5-3.3Z" fill="currentColor" opacity=".45"/>
      </svg>
    </span>
    <span class="brand__name">StudySmart</span>
  </div>
    <h1 class="title">Crear cuenta</h1>
    <p class="subtitle">Regístrate para comenzar a organizar tus materias y tareas.</p>

<form class="form" action="register.php" method="post">
      <div class="field">
  <label for="nombre">Nombre</label>
  <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
</div>

<div class="field">
  <label for="apellido">Apellido</label>
  <input type="text" id="apellido" name="apellido" placeholder="Tu apellido" required>
</div>

      <div class="field">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required>
      </div>

      <div class="field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="Crea una contraseña" required>
      </div>

      <div class="field">
        <label for="confirmPassword">Confirmar contraseña</label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Repite la contraseña" required>
      </div>

      <button type="submit" class="btn">Registrarse</button>

      <p class="foot">
        ¿Ya tienes cuenta?
        <a href="login.php">Inicia sesión</a>
      </p>

    </form>

  </div>

</main>

</body>
</html>

          
            