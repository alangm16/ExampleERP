axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '.vue-content',
    data: {
        // ubicacion : 1,
        cotizacion:[],
        total_ventas : 0.00,
        table:"",
    },
    mounted:function(){
        let th = this;
        this.init();
        this.init_daterange();
        this.get_cotizacion();
        $('#datatable-cotizacion').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $("#datatable-proyectos").on("click", ".eliminar-proyecto", function() {
            let self_input = $(this);
            let proyecto = $(this)[0];
            let id = $(proyecto).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El proyecto ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    console.log(id);
                    th.eliminar_proyecto(id);
                }
            });
        });
    },
    methods: {
        init:function(){
            console.log("ok VUE");
            // $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        },
        eliminar_proyecto: function(id) {
            console.log("ok");
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/cotizador-activo/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        },
        get_cotizacion:function() {
        	let th = this;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            $('#datatable-cotizacion').hide();
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/proyectos-cotizador/',
                    { params: 
                        { fecha_ini:_fecha_ini,
                            fecha_fin:_fecha_fin },
                    })
                .then(response => { 
                    console.log(response);
                    let cotizacion = response.data.data;
                    console.log(cotizacion);
                    th.cotizacion = cotizacion;
                    // for (var i = 0; i< cotizacion.length; i++) {
                    //     cotizacion[i].FECHA_CREACION = cotizacion[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/');
                    // }
                    
                    this.table = $('#datatable-cotizacion').DataTable({
                        responsive: true,
                        data: cotizacion,
                        //sDom: "t<'row'<'col-sm-7'i><'col-sm-5'p>>r",
                        pageLength: 50,
                        order: [[ 2, "desc" ]],
                        fixedColumns: true,
                        autoWidth: false,
                        columns: [
                            { data: 'NOMBRE'},
                            { data: 'SERVICIO', className:"dt-left" , render: function(data) {
                                if(data == null) {
                                    return "Sin servicio";
                                }
                                if(data.length > 40){
                                    return data.substring(0,40) + "...";
                                }
                                else{
                                    return data;
                                }
                            }},
                            // { data: 'COSTO_WTGS' },
                            { data: 'STATUS' ,
                                render: function (data, type, row) {
                                    let status;
                            if (data == "Pendiente"){
                                
                                status = `<span class="label label-lg label-light-warning label-inline">${data}</span>`;
                            }

                            else if (data == "Aprobada"){
                                
                                status = `<span class="label label-lg label-light-success label-inline">${data}</span>`;
                            }

                            else if (data == "Rechazada"){
                                
                                status = `<span class="label label-lg label-light-danger label-inline">${data}</span>`;
                            }
                            else{
                                status = data.substring(0,100) + "";
                                    }
                                    return status;
                                
                        }
                        },
                            // { data: 'PORCENTAJE_AVANCE',
                            //     render: function (data, type, row) {
                               
                            //         return `<label> ${row.PORCENTAJE_AVANCE}%</label> <br>
                            //         <progress id="file" max="${row.COSTOS_EXTRAS_TOTAL}" value="${row.COSTOS_EXTRAS_COT}"> ${row.PORCENTAJE_AVANCE}% </progress>
                            //         `;
                            //     },
                            // },
                            { data: 'PARQUE', className:"dt-left" },
                            { data: 'CLIENTE' },
                            // { data: 'WTGS' },
                            { data: 'ENCARGADO' },
                            // { data: 'ENCARGADO_CORREO' },
                            { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `
                                    <div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion&id=${data}">editar</a>
                                                <a class="dropdown-item" href="./?view=vindgroup-proyecto-cotizacion-reporte&menu=vindgroup-proyecto-cotizacion-reporte&id=${data}" >Secciones</a>
                                                <a class="dropdown-item" href="./?view=vindgroup-proyecto-cotizacion-comentarios&menu=vindgroup-proyecto-cotizacion-comentarios&id=${data}">Comentarios</a>
											    </div>
											</div>
                                    `;
                                }
                            },
                        ],
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de venta",
                            emptyTable:     "No hay registros disponibles",
                            aria: {
                                sortAscending:  ":Orden ascendente",
                                sortDescending: ":Orden descendente"
                            }
                        },
                        
                    });
                    if (!th.total_ventas) th.total_ventas = 0;
                    $("#total_ventas").html('<p style="margin-top:16px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(th.total_ventas.toFixed(2)) + '</p>');
                    $('#datatable-cotizacion').show();
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.total_ventas = 0;
            this.get_cotizacion();
        },
        ver_productos:function () {
            alert("ok");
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
        modal_nuevocotizacion: function () {
            $('#modal-nueva-cotizacion').modal('show');
        },

    },

});
