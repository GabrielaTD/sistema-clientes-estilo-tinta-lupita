<?php
session_start();

require_once("../config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = filter_var($_POST['login_correo'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['login_password'];

    if (empty($correo) || empty($password)) {

        $mensaje = "Complete todos los campos.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Ingrese un correo electrónico válido.";

    } else {

        $sql = $conexion->prepare(
            "SELECT * FROM usuarios WHERE correo = ?"
        );

        $sql->bind_param("s", $correo);
        $sql->execute();

        $resultado = $sql->get_result();

        if ($resultado->num_rows > 0) {

            $usuario = $resultado->fetch_assoc();

            if (password_verify($password, $usuario['password'])) {

                $_SESSION['usuario'] = $usuario['cedula'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['correo'] = $usuario['correo'];
                $_SESSION['ultimo_acceso'] = time();

                header("Location: ../perfil/perfil.php");
                exit();

            } else {

                $mensaje = "Contraseña incorrecta.";
            }

        } else {

            $mensaje = "Usuario no encontrado.";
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
          content="Inicio de sesión de clientes de Estilo y Tinta Lupita">

    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body class="fondo-gradiente d-flex align-items-center">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card card-personalizada p-5">

                <div class="text-center">

                    <img src="../assets/img/logo-principal.png"
                         alt="Logo Estilo y Tinta Lupita"
                         class="logo-principal mx-auto">

                    <h2 class="titulo-principal">
                        Iniciar Sesión
                    </h2>

                    <p class="texto-secundario">
                        Acceda a su perfil de cliente.
                    </p>

                </div>

                <?php if (!empty($mensaje)) { ?>

                    <div class="alert alert-danger text-center">

                        <?php echo $mensaje; ?>

                    </div>

                <?php } ?>

                <form method="POST" autocomplete="off">

                    <div class="mb-3">

                        <label class="form-label">
                            Correo electrónico
                        </label>

                        <input type="email"
                               name="login_correo"
                               id="login_correo"
                               class="form-control"
                               autocomplete="new-password"
                               value=""
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Contraseña
                        </label>

                        <input type="password"
                               name="login_password"
                               id="login_password"
                               class="form-control"
                               autocomplete="new-password"
                               value=""
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-personalizado w-100">

                        Ingresar

                    </button>

                </form>

                <div class="text-center mt-3">

                    <a href="registro.php"
                       class="text-dark">

                        Crear una cuenta

                    </a>

                </div>

                <div class="text-center mt-2">

                    <a href="../index.php"
                       class="text-muted">

                        Volver al inicio

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>