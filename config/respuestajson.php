<?php
function responderJson($msg, $respuesta, $datos=null, $codigo=200) {
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');

    $salida = [
        'msg' => $msg,
        'respuesta' => $respuesta,
    ];

    if($datos !== null) {
        $salida['datos'] = $datos;
    }

    echo json_encode($salida, JSON_UNESCAPED_UNICODE);

    exit;
}

?>