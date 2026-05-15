<?php

    // Configuración de la base de datos
    $servidor = "localhost";
    $usuario = "root";
    $contrasena = "";
    $basedatos = "sistema_usuarios";

    // Crear conexión
    $conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

    // Verificar conexión
    if ($conexion->connect_error) {
        die("Error de conexión a la base de datos.");
    }

?>