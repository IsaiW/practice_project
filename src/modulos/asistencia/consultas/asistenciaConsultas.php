<?php

function buscarUsuarioActivo($link, $idUsuario) {
    $sql = "SELECT 1 FROM usuarios WHERE id_usuario = ? AND activo = 1";

    $sentencia = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($sentencia, 'i', $idUsuario);
    mysqli_stmt_execute($sentencia);

    return mysqli_fetch_row(mysqli_stmt_get_result($sentencia)) !== null;
}

function obtenerUltimoTipo($link, $idUsuario) {
    $sql = "SELECT tipo FROM asistencia WHERE id_usuario = ? AND DATE(fecha_hora) = CURDATE() ORDER BY id_asistencia DESC LIMIT 1";

    $sentencia = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($sentencia, 'i', $idUsuario);
    mysqli_stmt_execute($sentencia);

    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($sentencia));

    return $fila['tipo'] ?? null;
}

function guardarRegistro($link, $idUsuario, $tipo) {
    $sql = "INSERT INTO asistencia (id_usuario, tipo, fecha_hora) VALUES (?, ?, NOW())";

    $sentencia = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($sentencia, 'is', $idUsuario, $tipo);

    return mysqli_stmt_execute($sentencia);
}
?>
