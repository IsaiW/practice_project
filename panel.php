<?php
declare(strict_types=1);

require_once __DIR__ . '/config/csrf.php';

session_start();

if (!isset($_SESSION['id_usuario'])){
    header('Location: index.php');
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
    <title>ERP9A | Panel de administración</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/lib/js/menu.js"></script>
</head>
<body class="pagina-panel">
    <?php require_once __DIR__ . '/componentes/navbar.php'; ?>

    <main class="contenido-pagina" aria-label="Contenido principal">
        <div class="aviso-scroll">
            <strong>Prueba el navbar sticky: </strong>
            desplázate hacia abajo y observa que el encabezado se mantiene visible mientras navegas por la página.
            </div>
    </main>

    <script src="assets/lib/jquery-3.2.1.min.js"></script>
    <script src="assets/lib/js/sesion.js" type="module"></script>
</body>
</html>
