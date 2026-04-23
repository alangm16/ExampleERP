function downloadURI(uri, name) {
    var link = document.createElement("a");
    link.download = name;
    link.href = uri;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    delete link;
}

function listener_sticky_card(){
    $(window).scroll(function() {    // this will work when your window scrolled.
        var height = $(window).scrollTop();  //getting the scrolling height of window
        if(height  > 100) {
            $(".sticky-card").css({"position": "fixed", "width": "24%", "top":"90px"});
        } else{
            $(".sticky-card").css({"position": "relative", "width": "100%", "top":"0px"});
        }
    });

    $(window).scroll(function() {    // this will work when your window scrolled.
        var height = $(window).scrollTop();  //getting the scrolling height of window
        if(height  > 100) {
            $(".sticky-card-col-3").css({"position": "fixed", "width": "18%", "top":"90px"});
        } else{
            $(".sticky-card-col-3").css({"position": "relative", "width": "100%", "top":"0px"});
        }
    });
}

app.factory('cleverApiAjaxCall', function($http) {
    return {
        api_call: function(metodo_http, obj_request, path, enable_notify, callback) {
            var http_request = {
                method: metodo_http,
                headers: {
                    'token': global_token,
                    'sesion': global_sesion
                },
                url: global_apiserver + path,
                data: obj_request,
            };
            $http(http_request).then(function(r) {
                // console.log(r.data);
                if (enable_notify) {
                    if (r.data.response == "success") {
                        toastr.success( r.data.message, 'CORRECTO');
                        callback(r.data);
                    } else if (r.data.response == "warning"){
                        toastr.warning( r.data.message, 'ADVERTENCIA');
                    } else if (r.data.response == "error"){
                        toastr.error( r.data.message, 'ERROR');
                    }
                }
                else{
                    callback(r.data);
                }
            },function(response) {
                console.log(response);
            });
        }
    };
});

function clever_api_ajax_call(metodo_http, obj_request, path, enable_notify, callback){

    $.ajax({
        type: metodo_http,
        url: path,
        dataType: 'json',
        data: obj_request,
        beforeSend: function (xhr) {
            xhr.setRequestHeader ("token", global_token);
            xhr.setRequestHeader ("sesion", global_sesion);
        },
        success: function (data){
            // console.log(data);
            if (enable_notify) {
                if (data.response == "success") {
                    toastr.success( data.message, 'CORRECTO');
                    callback(data);
                } else if (data.response == "warning"){
                    toastr.warning( data.message, 'ADVERTENCIA');
                } else if (data.response == "error"){
                    toastr.error( data.message, 'ERROR');
                }
            }
            else{
                callback(data);
            }
        }
    });
}

async function clever_api_ajax_call_pass_swal(metodo_http, obj_request, path, enable_notify, callback){

    let response = await fetch(path, {
        method: metodo_http,
        headers: {
            'token': global_token,
            'session': global_sesion
        },
        body: obj_request
    })

    response = await response.json();

    if (enable_notify) {
        if (response.response == "success")
            await Swal.fire({
                title: "¡Excelente!",
                text: "Se ha cambiado tu contraseña",
                icon: "success",
                confirmButtonText: "OK"
            })
        else if (response.response == "warning")
            await toastr.warning( response.message, 'ADVERTENCIA');
        else if (response.response == "error")
            await toastr.error( response.message, 'ERROR');

        return response.response;
    }
    else{
        callback(response.data);

        return response.response;
    }
}


var dates_desc = {
    days: ["Domingo", "Lunes", "Martes", "Miércoles", "Thursday", "Friday", "Saturday"],
    daysShort: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
    daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
    months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
    monthsShort: ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"],
    today: "Hoy",
    clear: "Limpiar",
    format: "dd - M - yyyy",
    titleFormat: "MM yyyy", /* Leverages same syntax as 'format' */
    weekStart: 0
};

var datepicker_init = {
    labelMonthNext: 'Ir al siguiente mes',
    labelMonthPrev: 'Ir al mes anterior',
    labelMonthSelect: 'Selecciona un mes',
    labelYearSelect: 'Selecciona un año',
    selectMonths: true,
    selectYears: 100, // Creates a dropdown of 11 years to control year
    max: new Date(((new Date()).getFullYear())-2, 12, 31), // Set it max to next year last day    monthsFull: dates_desc.months,
    monthsFull: dates_desc.months,
    weekdaysShort: dates_desc.daysMin,
    today: 'hoy',
    clear: 'limpiar',
    close: 'cerrar',
    formatSubmit: 'yyyy-mm-dd',
    format: 'yyyy-mm-dd',
}

var datepicker_init_future = {
    labelMonthNext: 'Ir al siguiente mes',
    labelMonthPrev: 'Ir al mes anterior',
    labelMonthSelect: 'Selecciona un mes',
    labelYearSelect: 'Selecciona un año',
    selectMonths: true,
    selectYears: 20, // Creates a dropdown of 11 years to control year
    max: new Date(((new Date()).getFullYear())+22, 12, 31), // Set it max to next year last day    monthsFull: dates_desc.months,
    monthsFull: dates_desc.months,
    weekdaysShort: dates_desc.daysMin,
    today: 'hoy',
    clear: 'limpiar',
    close: 'cerrar',
    formatSubmit: 'yyyy-mm-dd',
    format: 'dd/mm/yyyy',
}

// function lanza_busqueda(e, id_busqueda){

//    if ((e.type == 'keypress' && e.keyCode == 13) || e.type == 'click') {

//        var busqueda = $("#"+id_busqueda).val();

//        if (busqueda != '') {
//             window.location = "./?view=resultados&b=" + busqueda;
//        }

//     }

// }

function datetime_to_yyyymmdd(datetime){
    var dia = datetime.getDate().toString().length == 1 ? '0' + datetime.getDate().toString() : datetime.getDate().toString();
    var mes = datetime.getMonth() + 1;
    mes = mes.toString().length == 1 ? '0' + mes.toString() : mes.toString();
    var anhio = datetime.getFullYear()

    return anhio + mes + dia;
}

function yyyymmdd_to_ddMyyyy(yyyymmdd){
    var dia = yyyymmdd.substring(6, 8);
    var mes = yyyymmdd.substring(4, 6);
    var anhio = yyyymmdd.substring(0, 4);

    var mes_short = dates_desc.monthsShort[parseInt(mes)-1];

    return dia + " - " + mes_short + " - " + anhio;
}

function yyyymmdd_to_datetime(yyyymmdd){
    var dia = parseInt(yyyymmdd.substring(6, 8));
    var mes = parseInt(yyyymmdd.substring(4, 6)) - 1;
    var anhio = parseInt(yyyymmdd.substring(0, 4));


    return new Date(anhio, mes, dia);
}


// function custom_notify(tipo, titulo, mensaje) {
// 	$.Notification.autoHideNotify(
// 		tipo,
// 		'top right', 
// 		titulo, 
// 		mensaje
// 	);
// }

function custom_alert(titulo, texto, tipo, callback) {
    swal({
        title: titulo,
        text: texto,
        type: tipo,
        showCancelButton: true,
        confirmButtonColor: '#4fa7f3',
        cancelButtonColor: '#d57171',
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
        timer: 10000
    }).then(
    function (aceptar) {
    	callback();
        if (aceptar) {
            console.log("Sweet Alert Aceptar" + aceptar);
        }
    },
    function (dismiss) {
        if (dismiss === 'timer') {
          console.log('I was closed by the timer')
        }
  })
}

function modal_prevent_closing() {
    $('.modal-prevent-close').on('hide.bs.modal', function (e) {
        console.log("Modal cerrandose");
        console.log(e);

        if ($(e.target).attr('id') != $(e.currentTarget).attr('id')) { //para el caso del datepicker que disparaba este evento
            return;
        }

        var this_modal = $(this);
        if (this_modal.attr("closing") == "force_closing") {
            this_modal.attr("closing", "");
            return;
        }
        e.preventDefault();
        e.stopImmediatePropagation();
        var close_modal = function(){
            this_modal.attr("closing", "force_closing");
            this_modal.modal('hide');
        }
        custom_alert("Atención", "Si cierra la ventana perderá todos los cambios <br> ¿Seguro que desea continuar?", "question", close_modal);

        return false;
    });
}

