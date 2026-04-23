axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        // ubicacion : 1,
        id: null,
        comentarios: [],
        cotizacion: [],
        nombre: "",
        comentario: "",
        comentarios_nuevos: [],
         intervalId: null,
    },
    mounted:async function(){
        let th = this;
        console.log(id);
        await this.get_comentarios_cotizacion(id);
        th.nombre = th.cotizacion[0].NOMBRE;
        th.scroll();
        th.intervalId = setInterval(th.nuevos_comentarios, 5000);
    },
    methods: {
        get_comentarios_cotizacion: async function (id) {
            let th = this;
        await axios.get(GLOBAL_APISERVER + "/private/vindgroup/comentarios/cotizacion/?id=" + id)
                .then(function (response) {
                    if(response.data.response== "success"){
                        th.comentarios = response.data.COMENTARIOS;
                        th.cotizacion = response.data.COTIZACION;
                    }
                    
                });
        },
        enviarComentario: async function () {
            if (this.comentario == "") return toastr.error("El comentario no puede estar vacio");
            let th = this;
            let data = {
                ID_COTIZACION: id,
                COMENTARIO: th.comentario,
            };
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/cotizacion/comentario/", data)
                .then(function (response) {
                    if (response.data.response == "success") {
                        th.nuevos_comentarios();
                    }
                });
            th.scroll();
        },
        nuevos_comentarios: async function () {
            let th = this;
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/comentarios/cotizacion/?id=" + id)
                .then(function (response) {
                    if (response.data.response == "success") {
                        // comprobar si hay nuevos comentarios y agregarlos y si no hacer scroll
                        if (th.comentarios.length != response.data.COMENTARIOS.length) {
                            th.comentarios = response.data.COMENTARIOS;
                            th.comentario = "";
                            th.scroll();
                        } 

                        // th.comentarios_nuevos = response.data.COMENTARIOS;
                        // th.comentarios = th.comentarios_nuevos;

                        // th.comentario = "";
                    }
                    //ejecutar despues de cargar los comentarios
                });
            // th.scroll();
            

            
        },
        scroll: async function () {
            // scroll automatico al final de la pagina con un delay de 1 milisegundo
            setTimeout(function () {
                var objDiv = document.getElementById("comentarios");
                objDiv.scrollTop = objDiv.scrollHeight;
            }, 1);
            
        },
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(29, 'days');
            var end = moment();

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Hoy:';
                    range = start.format('MMM D');
                } else if (label == 'Yesterday') {
                    title = 'Ayer:';
                    range = start.format('MMM D');
                } else {
                    title = 'De';
                    range = start.format('MMM D') + ' a ' + end.format('MMM D');
                }

                $('#date_range_picker_date').html(range);
                $('#date_range_picker_title').html(title);
            }

            picker.daterangepicker({
                direction: KTUtil.isRTL(),
                startDate: start,
                endDate: end,
                opens: 'left',
                applyClass: 'btn-primary',
                cancelClass: 'btn-light-primary',
                ranges: {
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end, '');
        },

    },
  beforeDestroy() {
    clearInterval(this.intervalId);
  }

});