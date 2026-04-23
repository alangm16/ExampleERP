//ESTE ARCHIVO SOLO PUEDE SER MODIFICADO CON PREVIO VISTO BUENO DEL LIDER DE EQUIPO O EL ING. HIPÓLITO
function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
{
    let block_options = {};
    if (_overlayColor)
        block_options.overlayColor = _overlayColor;
    if (_opacity)
        block_options.opacity = _opacity;
    if (_state)
        block_options.state = _state;
    if (_message)
        block_options.message = _message;
    KTApp.block(_obj, block_options);
};

function desbloquear_elemento(_obj) // Método para desbloquar cualquier elemento html
{
    KTApp.unblock(_obj);
};

$(document).ready(function(){
    $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
});

$("#kt_body").addClass("kt-primary--minimize aside-minimize");

/* ********************* FUNCIONES DE PROPÓSITO GENERAL **************** */
// FORMATOS DE NUMEROS Y FECHAS
function global_formato_fecha_dd_mes_anio(_fecha)
{
    let fecha = new Date(_fecha);
    let options = { year: 'numeric', month: 'long', day: 'numeric' };
    return fecha.toLocaleDateString("es-ES", options);
}

function global_numero_a_moneda_mxn(_valor_numerico)
{
    if( _valor_numerico !== 0 && (isNaN(_valor_numerico) || _valor_numerico === null || _valor_numerico === ""))
    {
        return _valor_numerico;
    }
    const valor_redondeado = parseFloat(_valor_numerico).toFixed(2);
    const partes_numero = valor_redondeado.split('.');
    return "$ " + (partes_numero[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',')) + "." + partes_numero[1];
}

function global_esconder_modal(_id_modal)
{
    $( ("#"+_id_modal) ).modal('hide');
}

function global_mostrar_modal(_id_modal)
{
    $( ("#"+_id_modal) ).modal('show');
}

//ALERTAS CON SWEET ALERT 2
function global_crear_swalfire_redireccion_general(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _link_redireccion)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
    }).then( () => {
        window.location.href = _link_redireccion;
        window.history.pushState(null, null, "./");
    });
}

function global_crear_swalfire_sin_accion(_titulo, _html_mensaje, _icono, _html_texto_boton_accion)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
    });
}

function global_crear_swalfire_funcion_confirmado(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: true,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion(..._params);
        }
    });
}

function global_crear_swalfire_funcion_confirmado_sin_btn_cancelar(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: false,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion(..._params);
        }
    });
}

function global_crear_swalfire_funcion_confirmado_y_accion_cancelar(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _html_texto_boton_cancelar,_funcion_confirmado, _params_confirmado = [], _funcion_cancelar, _params_cancelar = [])
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,   
        showCancelButton: true,     
        confirmButtonText: _html_texto_boton_accion,
        cancelButtonText:_html_texto_boton_cancelar,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
        
    }).then( (result) => {
        if(result.isConfirmed)
        {
            _funcion_confirmado(..._params_confirmado);
        }
        else if(result.dismiss === Swal.DismissReason.cancel)
        {
            _funcion_cancelar(..._params_cancelar);
        }
    });
}

function global_crear_swalfire_ejecutar_funcion_final(_titulo, _html_mensaje, _icono, _html_texto_boton_accion, _funcion, ..._params)
{
    Swal.fire({
        title: _titulo,
        html: _html_mensaje,
        icon: _icono,
        showCancelButton: true,
        confirmButtonText: _html_texto_boton_accion,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false
    }).then( (result) => {
        _funcion(..._params);
    });
}