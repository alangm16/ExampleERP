/* **************************************************************************************************************
 * El uso de este archivo queda RESTRINGIDO, pues impacta a todo el panel de Clever Cloud y la plataforma de 
 * Kubotix, por lo que debe autorizarse la escritura de este archivo para realizar cualquier inserción de código,
 * CAMBIOS de código (principalmente) o eliminación de alguna parte. Pregunte con su líder de equipo.
 ************************************************************************************************************** */

$(document).ready(function(){
    $("#kt_body").addClass("kt-primary--minimize aside-minimize");
});

$("#kt_body").addClass("kt-primary--minimize aside-minimize");

var appTopNav = new Vue({
    el: '#kt_header',
    data: {
    },
    mounted: function(){
        
    },
    methods: {
        show_modal_tutorial: function (_titulo, _url) {
            $('#modal-video-tutorial-iframe').attr('src', _url);
            $('#modal-video-tutorial-titulo').text(_titulo);
            $("#modal-video-tutorial").modal('show');
        }
    },
});