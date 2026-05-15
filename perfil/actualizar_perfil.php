<?php

require_once("../auth/validar_sesion.php");
require_once("../config/conexion.php");

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = $_SESSION['usuario'];

    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $servicio_favorito = htmlspecialchars(trim($_POST['servicio_favorito']));

    if (
        empty($nombre) ||
        empty($correo) ||
        empty($telefono) ||
        empty($fecha_nacimiento) ||
        empty($servicio_favorito)
    ) {

        $mensaje = "Todos los campos son obligatorios.";
        $tipo = "danger";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Correo electrónico inválido.";
        $tipo = "danger";

    } else {

        // Verificar si el correo ya pertenece a otro cliente
        $verificar_correo = $conexion->prepare(
            "SELECT correo FROM usuarios
             WHERE correo = ? AND cedula != ?"
        );

        $verificar_correo->bind_param("ss", $correo, $cedula);
        $verificar_correo->execute();

        $resultado_correo = $verificar_correo->get_result();

        if ($resultado_correo->num_rows > 0) {

            $mensaje = "El correo ya está registrado por otro cliente.";
            $tipo = "warning";

        } else {

            $sql = $conexion->prepare(
                "UPDATE usuarios
                 SET nombre = ?,
                     correo = ?,
                     telefono = ?,
                     fecha_nacimiento = ?,
                     servicio_favorito = ?
                 WHERE cedula = ?"
            );

            $sql->bind_param(
                "ssssss",
                $nombre,
                $correo,
                $telefono,
                $fecha_nacimiento,
                $servicio_favorito,
                $cedula
            );

            if ($sql->execute()) {

                $_SESSION['nombre'] = $nombre;
                $_SESSION['correo'] = $correo;

                $mensaje = "Perfil actualizado correctamente.";
                $tipo = "success";

            } else {

                $mensaje = "Error al actualizar el perfil.";
                $tipo = "danger";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Actualizar Perfil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body class="fondo-gradiente d-flex align-items-center">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card card-personalizada p-5 text-center">

                <img src="../assets/img/logo-principal.png"
                     alt="Logo Estilo y Tinta Lupita"
                     class="logo-principal mx-auto">

                <h2 class="titulo-principal mb-4">
                    Actualización de Perfil
                </h2>

                <div class="alert alert-<?php echo $tipo; ?>">
                    <?php echo $mensaje; ?>
                </div>

                <a href="perfil.php"
                   class="btn btn-personalizado mt-3">

                    Volver al Perfil

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>