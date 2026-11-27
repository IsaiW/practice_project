<?php
mysqli_report(MYSQLI_REPORT_OFF);

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'erp9a');

$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if($link === false) {
    responderJson(1, "No fue posible conectar con la base de datos. Error: " . mysqli_connect_error(), null, 500);
}

?>