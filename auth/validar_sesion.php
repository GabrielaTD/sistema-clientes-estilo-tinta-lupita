<?php

session_start();

// Tiempo máximo de inactividad: 10 minutos
$tiempo_maximo = 600;

// Verificar si existe sesión activa
if (!isset($_SESSION['usuario'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Verificar inactividad
if (
    isset($_SESSION['ultimo_acceso']) &&
    (time() - $_SESSION['ultimo_acceso']) > $tiempo_maximo
) {

    session_unset();
    session_destroy();

    header("Location: ../auth/login.php");
    exit();
}

// Actualizar tiempo de actividad
$_SESSION['ultimo_acceso'] = time();

?>