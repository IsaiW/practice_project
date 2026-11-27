<?php

class EstadoFuera {
    public function permite($tipo) {
        return $tipo === 'ENTRADA';
    }
}

class EstadoDentro {
    public function permite($tipo) {
        return $tipo === 'SALIDA';
    }
}

function obtenerEstado($ultimoTipo) {
    return $ultimoTipo === 'ENTRADA' ? new EstadoDentro() : new EstadoFuera();
}
?>
