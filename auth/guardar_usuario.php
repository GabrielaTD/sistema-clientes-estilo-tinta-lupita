<?php

require_once("../config/conexion.php");

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = htmlspecialchars(trim($_POST['cedula']));
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $servicio_favorito = htmlspecialchars(trim($_POST['servicio_favorito']));

    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];

    if (
        empty($cedula) ||
        empty($nombre) ||
        empty($correo) ||
        empty($telefono) ||
        empty($fecha_nacimiento) ||
        empty($servicio_favorito) ||
        empty($password)
    ) {

        $mensaje = "Todos los campos son obligatorios.";
        $tipo = "danger";

    } elseif (!is_numeric($cedula) || strlen($cedula) != 10) {

        $mensaje = "La cédula o documento debe contener 10 dígitos.";
        $tipo = "warning";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Correo electrónico inválido.";
        $tipo = "danger";

    } elseif ($password != $confirmar_password) {

        $mensaje = "Las contraseñas no coinciden.";
        $tipo = "danger";

    } elseif (strlen($password) < 6) {

        $mensaje = "La contraseña debe tener mínimo 6 caracteres.";
        $tipo = "danger";

    } else {

        $verificar_cedula = $conexion->prepare(
            "SELECT cedula FROM usuarios WHERE cedula = ?"
        );

        $verificar_cedula->bind_param("s", $cedula);
        $verificar_cedula->execute();
        $resultado_cedula = $verificar_cedula->get_result();

        $verificar_correo = $conexion->prepare(
            "SELECT correo FROM usuarios WHERE correo = ?"
        );

        $verificar_correo->bind_param("s", $correo);
        $verificar_correo->execute();
        $resultado_correo = $verificar_correo->get_result();

        if ($resultado_cedula->num_rows > 0) {

            $mensaje = "La cédula o documento ya está registrado.";
            $tipo = "warning";

        } elseif ($resultado_correo->num_rows > 0) {

            $mensaje = "El correo ya está registrado.";
            $tipo = "warning";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = $conexion->prepare(
                "INSERT INTO usuarios
                (cedula, nombre, correo, telefono, fecha_nacimiento, servicio_favorito, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $sql->bind_param(
                "sssssss",
                $cedula,
                $nombre,
                $correo,
                $telefono,
                $fecha_nacimiento,
                $servicio_favorito,
                $password_hash
            );

            if ($sql->execute()) {

                $mensaje = "Cliente registrado correctamente.";
                $tipo = "success";

            } else {

                $mensaje = "Error al registrar el cliente.";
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

    <title>Registro de Cliente</title>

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
                    Registro de Cliente
                </h2>

                <div class="alert alert-<?php echo $tipo; ?>">

                    <?php echo $mensaje; ?>

                </div>

                <div class="d-grid gap-3 mt-4">

                    <a href="login.php"
                       class="btn btn-personalizado">

                        Ir al Login

                    </a>

                    <a href="registro.php"
                       class="btn btn-outline-dark">

                        Volver al Registro

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>