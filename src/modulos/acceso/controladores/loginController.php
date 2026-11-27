<?php
session_start();

require_once __DIR__ . '/../../../../config/respuestajson.php';
require_once __DIR__ . '/../../../../config/conexion.php';
require_once __DIR__ . '/../../../../config/csrf.php';
require_once __DIR__ . '/../consultas/usuariosConsultas.php';

$accion = $_POST['accion'] ?? '';

switch($accion){
    case'iniciarSesion':
        $tokenRecibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if(!validarTokenCsrf($tokenRecibido)){
            $nuevoToken = renovarTokenCsrf();
            
            responderJson(1, 'La solicitud no es válida, Actualice los datos e intente nuevamente', ['csrf_token' => $nuevoToken], 403);
        }


    $nuevoToken = renovarTokenCsrf();

    $correo = trim($_POST['correo'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if($correo === '' || $contrasena === ''){
        responderJson(1, 'Completa el correo y la contraseña', ['csrf_token' => $nuevoToken], 422);
    }

    $usuario = buscarUsuariosPorCorreo($link, $correo);

    if($usuario === false){
        responderJson(1, 'No fue posible preparar la consulta', ['csrf_token' => $nuevoToken], 500);
    }

    if(!$usuario || !password_verify ($contrasena, $usuario['contrasena_hash'])){
        responderJson(1, 'Correo o contraseña incorrectos', ['csrf_token' => $nuevoToken], 401);
    }

    session_regenerate_id(true);

    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['correo'] = $usuario['correo'];

    $nuevoToken = renovarTokenCsrf();

    responderJson(0, 'Acceso permitido.', ['redirigir' => 'panel.php', 'csrf_token' => $nuevoToken], 200);

    break;

    case 'cerrarSesion':
        $tokenRecibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if(!validarTokenCsrf($tokenRecibido)){
            responderJson(1, 'No fue posible validar la solicitud para cerrar la sesion', ['csrf_token' => renovarTokenCsrf()], 403);
        }

        session_unset();
        session_destroy();

        responderJson(0, 'La sesion termino correctamente', ['redirigir' => 'index.php']);
    break;

    default: 
        responderJson(1, 'La accion solicitada no existe', null, 400);
    
}