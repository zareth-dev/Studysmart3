<?php
session_start();
include("includes/conexion.php");

if (!isset($_SESSION["nombre"]) || !isset($_SESSION["apellido"])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['id'];
$sql_tareas = "SELECT tareas.*, materias.nombre AS materia_nombre, materias.color 
FROM tareas
JOIN materias ON tareas.materia_id = materias.id
WHERE tareas.usuario_id = $usuario_id
ORDER BY tareas.fecha_entrega ASC";

$result_tareas = $conexion->query($sql_tareas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySmart – Dashboard</title>
<link rel="stylesheet" href="css/dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="#" class="logo">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3Z" fill="currentColor"/>
                    <path d="M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z" fill="currentColor"/>
                </svg>
                <span class="logo-text">StudySmart</span>
            </a>
            <nav class="nav">
                <a href="#" class="nav-link active">Dashboard</a>
                <a href="#" class="nav-link">Materias</a>
                <a href="#" class="nav-link">Tareas</a>
                <a href="#" class="nav-link">Calendario</a>               
                <a href="logout.php" class="btn-login">Cerrar sesión</a>
            </nav>
            <div class="header-actions">
                <button class="btn-icon" aria-label="Notificaciones">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z" fill="currentColor"/>
                    </svg>
                    <span class="notification-dot"></span>
                </button>
                <div class="user-avatar">
                    <span><?php 
    $nombre = $_SESSION["nombre"] ?? "";
    $apellido = $_SESSION["apellido"] ?? "";

    echo strtoupper(substr($nombre, 0, 1)) . strtoupper(substr($apellido, 0, 1));
?>
</span>
                </div>
            </div>
            <button class="menu-toggle" aria-label="Menú">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <!-- Bienvenida -->
            <section class="welcome-section">
                <div class="welcome-content">
                    <div class="welcome-text">
                    <p id="saludo"></p>
            <h1 class="welcome-title">
                Bienvenido, 
            <span>
                <?php 
        echo ucfirst(strtolower($_SESSION["nombre"])) . " " . 
            ucfirst(strtolower($_SESSION["apellido"])); 
            ?>
        </span>
    </h1>
                <p class="welcome-subtitle">Tienes <strong>5 tareas pendientes</strong> para esta semana. ¡Sigue adelante!</p>
                    </div>
                    <div class="welcome-stats">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">12</span>
                                <span class="stat-label">Tareas Totales</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">7</span>
                                <span class="stat-label">Completadas</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">5</span>
                                <span class="stat-label">Pendientes</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">2</span>
                                <span class="stat-label">Urgentes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="dashboard-grid">
                <!-- Sidebar: Materias y Agregar Tarea -->
                <aside class="sidebar">
                    <!-- Agregar Nueva Tarea -->
                    <div class="card add-task-card">
                        <div class="card-header">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" fill="currentColor"/>
                                </svg>
                                Nueva Tarea
                            </h2>
                        </div>
                        <div class="card-body">
                <form class="task-form" action="tareas.php" method="POST">                                
                    <div class="form-group">
<label for="taskTitle">Título de la tarea</label>

<div class="input-with-mic">
<input type="text" id="taskTitle" name="titulo">

<button 
type="button" 
class="btn-mic" 
id="btnMic" 
title='Di: "Título estudiar química descripción capítulo 4"'>
<svg viewBox="0 0 24 24" fill="none">
<path d="M12 14c1.66 0 2.99-1.34 2.99-3L15 5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm5.3-3c0 3-2.54 5.1-5.3 5.1S6.7 14 6.7 11H5c0 3.41 2.72 6.23 6 6.72V21h2v-3.28c3.28-.48 6-3.3 6-6.72h-1.7z" fill="currentColor"/>
</svg>
</button>


</div>
</div>

<div class="form-group">
<label for="taskDescription">Descripción</label>
<textarea id="taskDescription" name="descripcion" rows="3"></textarea>
</div>

                                <div class="form-group">
                                    <label for="taskSubject">Materia</label>
                                    <select id="taskSubject" name="materia_id">

<option value="">Seleccionar materia</option>

<?php
$sql = "SELECT * FROM materias WHERE usuario_id = $usuario_id";
$resultado = $conexion->query($sql);

while($materia = $resultado->fetch_assoc()){
?>

<option value="<?php echo $materia['id']; ?>">
<?php echo $materia['nombre']; ?>
</option>

<?php } ?>

</select>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="taskDate">Fecha de entrega</label>
                                        <input type="date" id="taskDate" name="fecha_entrega">                                    </div>
                                    <div class="form-group">
                                        <label for="taskPriority">Prioridad</label>
                                        <select id="taskPriority" name="prioridad">                                                <option value="baja">Baja</option>
                                            <option value="media">Media</option>
                                            <option value="alta">Alta</option>
                                            
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn-primary">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" fill="currentColor"/>
                                    </svg>
                                    Agregar Tarea
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Materias -->
                    <div class="card subjects-card">
                        <div class="card-header">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L1 9l11 6 9-4.91V17h2V9L12 2z" fill="currentColor"/>
                                    <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" fill="currentColor"/>
                                </svg>
                                Mis Materias
                            </h2>
                            <button class="btn-add-small" aria-label="Agregar materia">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" fill="currentColor"/>
                                </svg>
                            </button>
                        </div>
                        <div class="card-body">
                            <ul class="subjects-list">

<?php
$sql = "SELECT 
            materias.id,
            materias.nombre,
            materias.color,
            COUNT(tareas.id) AS total_tareas
        FROM materias
        LEFT JOIN tareas 
        ON tareas.materia_id = materias.id
        WHERE materias.usuario_id = $usuario_id
        GROUP BY materias.id";

$result = $conexion->query($sql);
if($result && $result->num_rows > 0){

    while($materia = $result->fetch_assoc()){
?>

<li class="subject-item">

    <span class="subject-color"
    style="background-color: <?php echo $materia['color']; ?>;">
    </span>

    <span class="subject-name">
        <?php echo $materia['nombre']; ?>
    </span>

    <span class="subject-count">
<?php echo $materia['total_tareas']; ?> tareas
</span>

    <a href="eliminar_materia.php?id=<?php echo $materia['id']; ?>"
    onclick="return confirm('¿Eliminar materia?')">
    ❌
    </a>

</li>

<?php
    }

}else{
?>

<li class="subject-item">
    No tienes materias aún
</li>

<?php } ?>

</ul>
                            
                </aside>

                <!-- Contenido Principal: Tareas -->
                <section class="tasks-section">
                    <div class="tasks-header">
                        <h2 class="section-title">Mis Tareas</h2>
                        <div class="tasks-filters">
                            <button class="filter-btn active">Todas</button>
                            <button class="filter-btn">Pendientes</button>
                            <button class="filter-btn">Completadas</button>
                        </div>
                    </div>

                    <div class="tasks-grid">
                        <?php if($result_tareas && $result_tareas->num_rows > 0){ ?>

<?php while($tarea = $result_tareas->fetch_assoc()){ ?>

<article class="task-card priority-<?php echo strtolower($tarea['prioridad']); ?>">
<div class="task-header">

<span class="task-subject" style="--subject-color: <?php echo $tarea['color']; ?>;">
<?php echo $tarea['materia_nombre']; ?>
</span>

<span class="task-priority <?php echo strtolower($tarea['prioridad']); ?>">
<?php echo $tarea['prioridad']; ?>
</span>

</div>

<h3 class="task-title">
<?php echo $tarea['titulo']; ?>
</h3>

<p class="task-description">
<?php echo $tarea['descripcion']; ?>
</p>

<div class="task-meta">

<div class="task-date">
<span>
<?php echo date("d M Y", strtotime($tarea['fecha_entrega'])); ?>
</span></div>

</div>

<div class="task-actions">

<a href="completar_tarea.php?id=<?php echo $tarea['id']; ?>">
<button class="btn-complete" aria-label="Marcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </a>

<a href="editar_tarea.php?id=<?php echo $tarea['id']; ?>">
<button class="btn-edit" aria-label="Editar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </a>

<a href="eliminar_tarea.php?id=<?php echo $tarea['id']; ?>" onclick="return confirm('Eliminar tarea?')">
<button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </a>

</div>

</article>

<?php } ?>

<?php } else { ?>

<p>No tienes tareas aún</p>

<?php } ?>
                        </article>

                        <!-- Tarea 2: Alta -->
                        <article class="task-card priority-alta">
                            <div class="task-header">
                                <span class="task-subject" style="--subject-color: #10b981;">Física</span>
                                <span class="task-priority alta">Alta</span>
                            </div>
                            <h3 class="task-title">Informe de laboratorio</h3>
                            <p class="task-description">Redactar el informe del experimento de caída libre realizado en clase.</p>
                            <div class="task-meta">
                                <div class="task-date">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" fill="currentColor"/>
                                    </svg>
                                    <span>15 Ene 2024</span>
                                </div>
                                <div class="task-time">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" fill="currentColor"/>
                                    </svg>
                                    <span class="warning">Vence en 3 días</span>
                                </div>
                            </div>
                            <div class="task-actions">
                                <button class="btn-complete" aria-label="Marcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-edit" aria-label="Editar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Tarea 3: Media -->
                        <article class="task-card priority-media">
                            <div class="task-header">
                                <span class="task-subject" style="--subject-color: #ec4899;">Literatura</span>
                                <span class="task-priority media">Media</span>
                            </div>
                            <h3 class="task-title">Ensayo sobre Don Quijote</h3>
                            <p class="task-description">Analizar los primeros 10 capítulos y entregar ensayo de 3 páginas.</p>
                            <div class="task-meta">
                                <div class="task-date">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" fill="currentColor"/>
                                    </svg>
                                    <span>20 Ene 2024</span>
                                </div>
                                <div class="task-time">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" fill="currentColor"/>
                                    </svg>
                                    <span>Vence en 8 días</span>
                                </div>
                            </div>
                            <div class="task-actions">
                                <button class="btn-complete" aria-label="Marcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-edit" aria-label="Editar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Tarea 4: Media -->
                        <article class="task-card priority-media">
                            <div class="task-header">
                                <span class="task-subject" style="--subject-color: #8b5cf6;">Historia</span>
                                <span class="task-priority media">Media</span>
                            </div>
                            <h3 class="task-title">Presentación Revolución Francesa</h3>
                            <p class="task-description">Preparar presentación de 15 diapositivas sobre causas y consecuencias.</p>
                            <div class="task-meta">
                                <div class="task-date">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" fill="currentColor"/>
                                    </svg>
                                    <span>22 Ene 2024</span>
                                </div>
                                <div class="task-time">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" fill="currentColor"/>
                                    </svg>
                                    <span>Vence en 10 días</span>
                                </div>
                            </div>
                            <div class="task-actions">
                                <button class="btn-complete" aria-label="Marcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-edit" aria-label="Editar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Tarea 5: Baja -->
                        <article class="task-card priority-baja">
                            <div class="task-header">
                                <span class="task-subject" style="--subject-color: #f59e0b;">Química</span>
                                <span class="task-priority baja">Baja</span>
                            </div>
                            <h3 class="task-title">Cuestionario tabla periódica</h3>
                            <p class="task-description">Responder cuestionario online sobre elementos y sus propiedades.</p>
                            <div class="task-meta">
                                <div class="task-date">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" fill="currentColor"/>
                                    </svg>
                                    <span>30 Ene 2024</span>
                                </div>
                                <div class="task-time">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z" fill="currentColor"/>
                                    </svg>
                                    <span>Vence en 18 días</span>
                                </div>
                            </div>
                            <div class="task-actions">
                                <button class="btn-complete" aria-label="Marcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-edit" aria-label="Editar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Tarea 6: Completada -->
                        <article class="task-card completed">
                            <div class="task-header">
                                <span class="task-subject" style="--subject-color: #3b82f6;">Matemáticas</span>
                                <span class="task-priority completed-badge">Completada</span>
                            </div>
                            <h3 class="task-title">Quiz de álgebra lineal</h3>
                            <p class="task-description">Completar quiz online sobre matrices y determinantes.</p>
                            <div class="task-meta">
                                <div class="task-date">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z" fill="currentColor"/>
                                    </svg>
                                    <span>10 Ene 2024</span>
                                </div>
                                <div class="task-time">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="currentColor"/>
                                    </svg>
                                    <span class="completed-text">Entregada</span>
                                </div>
                            </div>
                            <div class="task-actions">
                                <button class="btn-undo" aria-label="Desmarcar como completada">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12.5 8c-2.65 0-5.05.99-6.9 2.6L2 7v9h9l-3.62-3.62c1.39-1.16 3.16-1.88 5.12-1.88 3.54 0 6.55 2.31 7.6 5.5l2.37-.78C21.08 11.03 17.15 8 12.5 8z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <button class="btn-delete" aria-label="Eliminar tarea">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 StudySmart. Todos los derechos reservados.</p>
        </div>
    </footer>
    <script src="js/main.js"></script>
    <script src="js/voz.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
</body>
</html>
