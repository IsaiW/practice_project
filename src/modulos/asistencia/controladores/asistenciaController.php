<?php
require_once __DIR__ . '/../../../../config/respuestajson.php';
require_once __DIR__ . '/../../../../config/conexion.php';
require_once __DIR__ . '/../consultas/asistenciaConsultas.php';
require_once __DIR__ . '/../estados.php';

function comprobar($link, $idUsuario, $tipo) {
    if(!buscarUsuarioActivo($link, $idUsuario)) {
        responderJson(1, 'El usuario no existe o está inactivo', null, 404);
    }

    $estado = obtenerEstado(obtenerUltimoTipo($link, $idUsuario));

    if(!$estado->permite($tipo)) {
        responderJson(1, 'Ese registro no está permitido ahora', null, 409);
    }
}

function registrar($link) {
    $idUsuario = filter_var($_POST['id_usuario'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $tipo = $_POST['tipo'] ?? '';

    if($idUsuario === false || !in_array($tipo, ['ENTRADA', 'SALIDA'], true)) {
        responderJson(1, 'Datos no válidos', null, 422);
    }

    comprobar($link, $idUsuario, $tipo);

    if(!guardarRegistro($link, $idUsuario, $tipo)) {
        responderJson(1, 'No se pudo guardar', null, 500);
    }

    responderJson(0, 'Registro guardado', null, 200);
}

$accion = $_POST['accion'] ?? '';

switch($accion) {
    case 'registrar':
        registrar($link);
    break;

    default:
        responderJson(1, 'La accion solicitada no existe', null, 400);
}
