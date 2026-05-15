<?php

require_once("../auth/validar_sesion.php");
require_once("../config/conexion.php");

$cedula = $_SESSION['usuario'];

$sql = $conexion->prepare(
    "SELECT * FROM usuarios WHERE cedula = ?"
);

$sql->bind_param("s", $cedula);
$sql->execute();

$resultado = $sql->get_result();
$usuario = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Perfil privado de clientes de Estilo y Tinta Lupita">

    <title>Perfil de Cliente</title>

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

        <div class="col-md-8">

            <div class="card card-personalizada p-5">

                <h2 class="titulo-principal text-center mb-2">
                    Perfil de Cliente
                </h2>

                <p class="text-center texto-secundario mb-4">
                    Bienvenido/a, <?php echo htmlspecialchars($usuario['nombre']); ?>
                </p>

                <form action="actualizar_perfil.php" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Cédula / Documento de identificación
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?php echo htmlspecialchars($usuario['cedula']); ?>"
                               readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre completo
                        </label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Correo electrónico
                        </label>

                        <input type="email"
                               name="correo"
                               class="form-control"
                               value="<?php echo htmlspecialchars($usuario['correo']); ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Teléfono
                        </label>

                        <input type="text"
                               name="telefono"
                               class="form-control"
                               maxlength="15"
                               value="<?php echo htmlspecialchars($usuario['telefono']); ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Fecha de nacimiento
                        </label>

                        <input type="date"
                               name="fecha_nacimiento"
                               class="form-control"
                               value="<?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Servicio frecuente
                        </label>

                        <select name="servicio_favorito"
                                class="form-control"
                                required>

                            <option value="Uñas"
                                <?php if($usuario['servicio_favorito'] == "Uñas") echo "selected"; ?>>
                                Uñas
                            </option>

                            <option value="Tatuajes"
                                <?php if($usuario['servicio_favorito'] == "Tatuajes") echo "selected"; ?>>
                                Tatuajes
                            </option>

                            <option value="Maquillaje"
                                <?php if($usuario['servicio_favorito'] == "Maquillaje") echo "selected"; ?>>
                                Maquillaje
                            </option>

                            <option value="Cejas y pestañas"
                                <?php if($usuario['servicio_favorito'] == "Cejas y pestañas") echo "selected"; ?>>
                                Cejas y pestañas
                            </option>

                            <option value="Perfumería"
                                <?php if($usuario['servicio_favorito'] == "Perfumería") echo "selected"; ?>>
                                Perfumería
                            </option>

                            <option value="Skincare"
                                <?php if($usuario['servicio_favorito'] == "Skincare") echo "selected"; ?>>
                                Skincare
                            </option>

                        </select>

                    </div>

                    <button type="submit"
                            class="btn btn-personalizado w-100">

                        Actualizar Perfil

                    </button>

                </form>

                <hr class="my-4">

                <div class="d-grid gap-3">

                    <a href="cambiar_password.php"
                       class="btn btn-outline-dark">

                        Cambiar Contraseña

                    </a>

                    <a href="../index.php"
                       class="btn btn-outline-secondary">

                        Volver al Inicio

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>