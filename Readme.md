# Sistema Web de Clientes - Estilo y Tinta Lupita

## Descripción del proyecto

Este proyecto consiste en el desarrollo de un sistema web seguro para el registro y gestión de clientes del local **Estilo y Tinta Lupita**, cuyo lema es:

**"Donde la belleza y el arte se unen."**

Elegí este tema porque me parece interesante poder aplicar los conocimientos de desarrollo web en una idea que, a futuro, podría ponerse en práctica en un negocio real. El sistema permite registrar clientes, iniciar sesión, visualizar y actualizar datos del perfil, cambiar la contraseña de forma segura y cerrar sesión correctamente.

El proyecto fue desarrollado como parte de la asignatura de Desarrollo Web, aplicando conceptos de PHP, MySQL, formularios HTML, sesiones, validaciones, seguridad básica y diseño visual con Bootstrap y CSS.


## Objetivo del sistema

Desarrollar una aplicación web funcional que permita gestionar clientes mediante autenticación segura, manejo de sesiones y actualización de información personal, aplicando buenas prácticas de desarrollo web.

## Funcionalidades principales

- Registro de clientes.
- Inicio de sesión con correo y contraseña.
- Acceso a perfil privado solo para usuarios autenticados.
- Actualización de datos personales:
  - nombre,
  - correo,
  - teléfono,
  - fecha de nacimiento,
  - servicio frecuente.
- Cambio seguro de contraseña.
- Validación de contraseña actual antes de actualizarla.
- Restricción para no reutilizar la misma contraseña anterior.
- Cierre de sesión.
- Control de sesión activa.
- Cierre automático por inactividad.
- Diseño personalizado con identidad visual del local.


## Tecnologías utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap
- XAMPP
- phpMyAdmin
- Visual Studio Code

## Estructura del proyecto

sistema-usuarios/
   assets/
        css/
            estilos.css
        img/
            logo-principal.png
            logo-navbar.png
   auth/
        registro.php
        guardar_usuario.php
        login.php
        validar_sesion.php
        logout.php

   config/
     conexion.php
   database/
     usuarios.sql
      
   perfil/
     perfil.php
     actualizar_perfil.php
     cambiar_password.php

  index.php
  README.md

---

## Base de datos

La base de datos utilizada se llama:

sql
sistema_usuarios

La tabla principal es:

```sql
usuarios
```

Campos principales:

- cedula
- nombre
- correo
- telefono
- fecha_nacimiento
- servicio_favorito
- password
- fecha_registro

El archivo SQL se encuentra en:

```text
database/usuarios.sql
```

---

## Instalación y ejecución local

1. Instalar XAMPP.
2. Iniciar los servicios de Apache y MySQL.
3. Copiar la carpeta del proyecto dentro de:

```text
C:\xampp\htdocs
```

4. Abrir phpMyAdmin desde:

```text
http://localhost/phpmyadmin
```

5. Crear o importar la base de datos usando el archivo:

```text
database/usuarios.sql
```

6. Verificar que el archivo de conexión tenga los datos correctos:

```php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "sistema_usuarios";
```

7. Abrir el sistema en el navegador:

```text
http://localhost/sistema-usuarios
```

---

## Seguridad implementada

El sistema aplica varias medidas básicas de seguridad:

- Uso de `password_hash()` para guardar contraseñas protegidas.
- Uso de `password_verify()` para validar la contraseña en el login.
- Consultas preparadas con `prepare()` y `bind_param()`.
- Validación de campos obligatorios.
- Validación de formato de correo electrónico.
- Verificación de correo repetido.
- Verificación de cédula repetida.
- Protección de páginas privadas mediante sesiones.
- Cierre de sesión con `session_destroy()`.
- Cierre automático por inactividad.
- Sanitización básica de datos con `htmlspecialchars()` y `trim()`.

---

## Manejo de sesiones

Cuando el usuario inicia sesión correctamente, se guardan datos importantes en `$_SESSION`, como:

```php
$_SESSION['usuario'];
$_SESSION['nombre'];
$_SESSION['correo'];
$_SESSION['ultimo_acceso'];
```

Estos datos permiten controlar el acceso al perfil privado y verificar si el usuario continúa autenticado.

---

## Diseño visual

El sistema fue personalizado con los colores principales del local:

- negro,
- gris,
- dorado,
- blanco.

También se incorporó el logo de **Estilo y Tinta Lupita** para dar identidad visual al sistema y mejorar la experiencia del usuario.

---

## Pruebas realizadas

Se realizaron pruebas para verificar:

- Registro correcto de clientes.
- Validación de campos vacíos.
- Validación de correo.
- Control de cédula repetida.
- Control de correo repetido.
- Inicio de sesión correcto.
- Inicio de sesión con contraseña incorrecta.
- Acceso al perfil solo con sesión activa.
- Actualización de datos del perfil.
- Cambio de contraseña.
- Restricción para no usar la misma contraseña anterior.
- Cierre de sesión.
- Bloqueo de acceso directo al perfil después de cerrar sesión.

---

## Conclusión

Este proyecto permitió aplicar los conocimientos revisados en la asignatura de Desarrollo Web, especialmente en el uso de PHP, MySQL, formularios, sesiones, validaciones y seguridad básica.

Además, se adaptó el sistema a un caso real relacionado con un local de belleza y arte, lo que permite comprender mejor cómo una aplicación web puede ayudar a organizar información de clientes y mejorar la atención en un negocio.