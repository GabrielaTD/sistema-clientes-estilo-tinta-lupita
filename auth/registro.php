<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Registro de clientes de Estilo y Tinta Lupita">

    <title>Registro de Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body class="fondo-gradiente d-flex align-items-center">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card card-personalizada p-4">

                <div class="text-center">

                    <img src="../assets/img/logo-principal.png"
                         alt="Logo Estilo y Tinta Lupita"
                         class="logo-principal mx-auto">

                    <h2 class="titulo-principal">
                        Registro de Cliente
                    </h2>

                    <p class="texto-secundario">
                        Complete sus datos para crear una cuenta segura.
                    </p>

                </div>

                <form action="guardar_usuario.php" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Cédula / Documento de identificación
                        </label>

                        <input type="text"
                               name="cedula"
                               class="form-control"
                               maxlength="10"
                               pattern="[0-9]{10}"
                               title="Ingrese un documento de 10 dígitos"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre completo
                        </label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               autocomplete="name"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Correo electrónico
                        </label>

                        <input type="email"
                               name="correo"
                               class="form-control"
                               autocomplete="email"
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
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Fecha de nacimiento
                        </label>

                        <input type="date"
                               name="fecha_nacimiento"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Servicio frecuente
                        </label>

                        <select name="servicio_favorito"
                                class="form-control"
                                required>

                            <option value="">
                                Seleccione una opción
                            </option>

                            <option value="Uñas">
                                Uñas
                            </option>

                            <option value="Tatuajes">
                                Tatuajes
                            </option>

                            <option value="Maquillaje">
                                Maquillaje
                            </option>

                            <option value="Cejas y pestañas">
                                Cejas y pestañas
                            </option>

                            <option value="Perfumería">
                                Perfumería
                            </option>

                            <option value="Skincare">
                                Skincare
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Contraseña
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               autocomplete="new-password"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Confirmar contraseña
                        </label>

                        <input type="password"
                               name="confirmar_password"
                               class="form-control"
                               autocomplete="new-password"
                               required>

                    </div>

                    <div class="form-check mb-3">

                        <input class="form-check-input"
                               type="checkbox"
                               required>

                        <label class="form-check-label">
                            No soy un robot
                        </label>

                    </div>

                    <button type="submit"
                            class="btn btn-personalizado w-100">

                        Registrar Cliente

                    </button>

                </form>

                <div class="text-center mt-3">

                    <a href="login.php"
                       class="text-dark">

                        Ya tengo una cuenta

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>