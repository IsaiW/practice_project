const URL_ASISTENCIA = "controladores/asistenciaController.php";

function registrar(tipo) {
    $.ajax({
        url: URL_ASISTENCIA,
        method: "POST",
        dataType: "json",
        data: { accion: "registrar", tipo: tipo, id_usuario: $('#idUsuario').val() },
        success: function (response) {
            $('#mensaje').text(response.respuesta);
        },
        error: function (xhr) {
            $('#mensaje').text(xhr.responseJSON?.respuesta || 'No fue posible comunicarse con el servidor.');
        }
    });
}

$('#botonEntrada').on('click', function () { registrar('ENTRADA'); });
$('#botonSalida').on('click', function () { registrar('SALIDA'); });
