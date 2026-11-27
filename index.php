<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/csrf.php';

if (isset($_SESSION['id_usuario'])){
    header('Location: panel.php');
    exit;
}

$tokenCsrf = obtenerTokenCsrf();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($tokenCsrf, ENT_QUOTES, 'UTF-8') ?>">
    <title>ERP9C Iniciar Sesión</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="pagina-acceso">
    <main class="contenedor-login">
        <section class="presentacion-login" aria-label="Presentación del sistema">
            <div class="marca-login">
                <span class="logotipo-login">E</span>
                <span>ERP Escolar</span>
            </div>
            <div class="contenido-presentacion">
                <span class="etiqueta-presentacion">Sistema Administración</span>
                <h1>La informacion de tu organizacion en un solo lugar.</h1>

                <p>
                    Consulta empleados, reportes de ventas y movimientos desde una interfaz clara, segura y adaptable.
                </p>
            </div>
            <p class="pie-presentacion">Proyecto academico de 9C para DWEBI</p>
        </section>

        <section class="tarjeta-login" aria-labelledby="titulologin">
            <div class="encabezado-login">
                <span class="etiqueta-acceso">Bienvenido</span>
                <h2 id="titulologin">Iniciar Sesión</h2>
                <p class="titulo-secundario">Ingrese sus credenciales para acceder al sistema</p>
            </div>

            <form id="formularioLogin">

                <div class="grupo-campo">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" autocomplete="username" placeholder="nombre@empresa.local" required>
                </div>

                <div class="grupo-campo">
                    <div class="linea-etiqueta">
                        <label for="contrasena">Contraseña</label>
                        <span>Acceso seguro</span>
                    </div>

                    <input type="password" name="contrasena" id="contrasena" autocomplete="current-password" placeholder="Escribe tu contraseña" required>
                </div>

                <button type="submit" id="botonIngresar" class="boton-ingresar">
                    <span>Ingresar al sistema</span>
                    <span aria-hidden="true">→</span>
                </button>
            </form>

            <p id="mensaje-login" class="mensaje-login" aria-live="polite"></p>

            <div class="datos-demostracion">
                <strong>Cuenta de demostración</strong>
                <strong>admin@uttn.local | Clave123</strong>
            </div>

        </section>
    </main>

    <script src="assets/lib/jquery-3.2.1.min.js"></script>
    <script src="assets/lib/js/login.js" type="module"></script>
</body>
</html>
