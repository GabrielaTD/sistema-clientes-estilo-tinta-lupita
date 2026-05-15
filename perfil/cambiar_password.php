<?php

require_once("../auth/validar_sesion.php");
require_once("../config/conexion.php");

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = $_SESSION['usuario'];

    $actual = $_POST['actual'];
    $nueva = $_POST['nueva'];
    $confirmar = $_POST['confirmar'];

    if (
        empty($actual) ||
        empty($nueva) ||
        empty($confirmar)
    ) {

        $mensaje = "Todos los campos son obligatorios.";
        $tipo = "danger";

    } else {

        $sql = $conexion->prepare(
            "SELECT password FROM usuarios
             WHERE cedula = ?"
        );

        $sql->bind_param("s", $cedula);
        $sql->execute();

        $resultado = $sql->get_result();
        $usuario = $resultado->fetch_assoc();

        if (!password_verify($actual, $usuario['password'])) {

            $mensaje = "La contraseña actual es incorrecta.";
            $tipo = "danger";

        } elseif (password_verify($nueva, $usuario['password'])) {

            $mensaje = "La nueva contraseña no puede ser igual a la anterior.";
            $tipo = "warning";

        } elseif ($nueva != $confirmar) {

            $mensaje = "Las nuevas contraseñas no coinciden.";
            $tipo = "warning";

        } elseif (strlen($nueva) < 6) {

            $mensaje = "La nueva contraseña debe tener mínimo 6 caracteres.";
            $tipo = "warning";

        } else {

            $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);

            $update = $conexion->prepare(
                "UPDATE usuarios
                 SET password = ?
                 WHERE cedula = ?"
            );

            $update->bind_param("ss", $nuevo_hash, $cedula);

            if ($update->execute()) {

                $mensaje = "Contraseña actualizada correctamente.";
                $tipo = "success";

            } else {

                $mensaje = "Error al actualizar la contraseña.";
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

    <meta name="description"
          content="Cambio seguro de contraseña de Estilo y Tinta Lupita">

    <title>Cambiar Contraseña</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark navbar-personalizada">

    <div class="container">

        <div class="d-flex align-items-center">

            <img src="../assets/img/logo-navbar.png"
                 alt="Logo Estilo y Tinta Lupita"
                 class="logo-navbar me-2">

            <span class="navbar-brand fw-bold mb-0">
                Estilo y Tinta Lupita
            </span>

        </div>

        <a href="../auth/logout.php"
           class="btn btn-personalizado">

            Cerrar Sesión

        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card card-personalizada p-5">

                <h2 class="titulo-principal text-center mb-4">
                    Cambiar Contraseña
                </h2>

                <?php if (!empty($mensaje)) { ?>

                    <div class="alert alert-<?php echo $tipo; ?> text-center">

                        <?php echo $mensaje; ?>

                    </div>

                <?php } ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Contraseña actual
                        </label>

                        <input type="password"
                               name="actual"
                               class="form-control"
                               autocomplete="current-password"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nueva contraseña
                        </label>

                        <input type="password"
                               name="nueva"
                               class="form-control"
                               autocomplete="new-password"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Confirmar nueva contraseña
                        </label>

                        <input type="password"
                               name="confirmar"
                               class="form-control"
                               autocomplete="new-password"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-personalizado w-100">

                        Actualizar Contraseña

                    </button>

                </form>

                <div class="text-center mt-4">

                    <a href="perfil.php"
                       class="btn btn-outline-dark">

                        Volver al Perfil

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>