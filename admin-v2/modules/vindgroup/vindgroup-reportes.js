axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table_reportes_diarios:"",
        table_reportes_diarios_by_date:"",
        table_detalle_reporte_semanal:"",
        id: "",
        filtros_fechas: {fi:"", ff:""},
        filtro_fechas_rs: {fi:"", ff:""},
    },
    mounted: async function() {
        let th = this;
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            weekStart: 1,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            language: "es",
            format: 'dd/mm/yyyy',
            daysOfWeekDisabled: "2,3,4,5,6"
        }).on("changeDate", () => {
            let fecha_inicial = $('#fecha_inicial').val().split("/");
            let fecha_final = $('#fecha_final').val().split("/");
            this.filtro_fechas_rs.fi = `${fecha_inicial[2]}-${fecha_inicial[1]}-${fecha_inicial[0]}`; 
            this.filtro_fechas_rs.ff = `${fecha_final[2]}-${fecha_final[1]}-${fecha_final[0]}`;
        });

        await this.obtener_inicio_fin_de_semana();

        $('#datatable-reportes-semanales').on("click", ".reportes-diarios", function() {
            let registro = $(this)[0];
            let fi = $(registro).attr("fi");
            let ff = $(registro).attr("ff");
            th.filtros_fechas.fi = fi;
            th.filtros_fechas.ff = ff;
            $("#modal-reportes-diarios").modal("show");
        });

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-reportes-semanales').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $('#modal-reportes-diarios').on('shown.bs.modal', function (e) {
            th.obtener_reportes_diarios_by_date();
        });

        $('#datatable-reportes-diarios').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        this.obtener_reportes_semanales();
        this.obtener_reportes_diarios();
    },
    methods: {
        obtener_inicio_fin_de_semana: function() {
            let hoy = moment();
            let fi = hoy.startOf('isoWeek').format('DD/MM/YYYY');
            let ff = hoy.endOf('isoWeek').format('DD/MM/YYYY');
            this.filtro_fechas_rs.fi = hoy.startOf('isoWeek').format('YYYY/MM/DD');
            this.filtro_fechas_rs.ff = hoy.endOf('isoWeek').format('YYYY/MM/DD');
        },
        obtener_reportes_semanales: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/reportes_semanales_by_date_range/?'
                    + 'fi=' + this.filtro_fechas_rs.fi
                    + '&ff=' + this.filtro_fechas_rs.ff)
                .then(response => {
                    let { data: reportes_semanales = [] } = response.data;
                    this.table_reportes_semanales = $('#datatable-reportes-semanales').DataTable({
                        responsive: true,
                        data: reportes_semanales,
                        columns: [
                            {data: 'CODIGO',  className: "dt-left"},
                            {data: 'FECHA_INICIO', className: "dt-center", render: function(data, type, row) {
                                let order_date = data.split("-");
                                let fecha = new Date(order_date[0], order_date[1] - 1 , order_date[2]);
                                let options = { weekday: 'long' };
                                fecha_text = fecha.toLocaleDateString("es-ES", options);
                                let aux_data = "<strong style='text-transform: capitalize'>" + fecha_text + " </strong>" + data.split('-').reverse().join('-');

                                order_date = row["FECHA_FINAL"].split("-");
                                fecha = new Date(order_date[0], order_date[1] - 1 , order_date[2]);
                                options = { weekday: 'long' };
                                fecha_text = fecha.toLocaleDateString("es-ES", options);
                                let aux_data2  = "<strong style='text-transform: capitalize'>" + fecha_text + " </strong>" + row["FECHA_FINAL"].split('-').reverse().join('-');

                                return aux_data + " a " + aux_data2;
                            }},
                            {data: 'FECHA_FINAL',  className: "dt-center", render(data, type, row) {
                                if(row["REPORTES_DIARIOS"]) {
                                    return `
                                    <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon reportes-diarios" fi="${row["FECHA_INICIO"]}" ff="${row["FECHA_FINAL"]}" data-toggle="tooltip" data-placement="top" data-original-title="Ver reportes diarios en esta semana">
                                        <i class="flaticon2-calendar-9"></i>
                                    </a>
                                    `;
                                }else {
                                    return `
                                    <span data-toggle="tooltip" data-placement="top" data-original-title="No se encontraron reportes en esta semana">
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon disabled">
                                            <i class="flaticon2-calendar-9"></i>
                                        </a>
                                    </span>
                                    `;
                                }
                            }},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    });                    
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        actualizar_tabla_reportes_semanales: function() {
            this.table_reportes_semanales.destroy();
            this.obtener_reportes_semanales();
        },
        resetear_filtros: async function() {
            await this.obtener_inicio_fin_de_semana();
            this.actualizar_tabla_reportes_semanales();
        },
        obtener_reportes_diarios_by_date: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if(this.table_reportes_diarios_by_date) {
                this.table_reportes_diarios_by_date.destroy();
            }
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/reportes_diarios_by_week/?fi=' + this.filtros_fechas.fi + '&ff=' + this.filtros_fechas.ff)
                .then(response => {
                    let registro_diarios = response.data.response === "success" ? response.data.data : [];
                    setTimeout(() => {

                    },300)
                    this.table_reportes_diarios_by_date = $('#datatable-reportes-diarios').DataTable({
                        responsive: true,
                        data: registro_diarios,
                        colReorder: true,
                        columnDefs: [
                            { responsivePriority: 10004, targets: 4 },
                            // { responsivePriority: 10003, targets: 9 },
                            // { responsivePriority: 10002, targets: 3 },
                            // { responsivePriority: 10001, targets: 8 },
                        ],
                        columns: [
                            {data: 'FECHA_ACTIVIDADES', render: function(data) {
                                let order_date = data.split("-");
                                let fecha = new Date(order_date[0], order_date[1] - 1 , order_date[2]);
                                let options = { weekday: 'long' };
                                fecha_text = fecha.toLocaleDateString("es-ES", options);
                                data = data.split('-').reverse().join('-'); 
                                return "<strong style='text-transform: capitalize'>" + fecha_text + " <strong> <br>" + data;
                            }},
                            {data: 'EQUIPO_DE_TRABAJO', width:"5%", render: function(data) {
                                try {
                                    if(data === null || data === "null") return '';
                                    let equipo = JSON.parse(data);
                                    let equipo_template = "<div class='row'>";
                                    let total_horas = 0;
                                    equipo.forEach((ac) => {
                                        equipo_template += `<div class='col-12'>${ac.NOMBRE}</div>`;
                                    });
                                    return equipo_template;
                                }
                                catch(e){
                                    return "Error al procesar las actividades";
                                }
                            }},
                            {data: 'TIPO_AEROGENERADOR', className:'dt-center'},
                            {data: 'CANTIDAD_TECNICOS', className:'dt-center'},
                            {data: 'ACTIVIDADES', render: function(data, type, row) {
                                try {
                                    if(data === null || data === "null") return 'No Aplica';
                                    let actividades = JSON.parse(data);
                                    let actividades_template = "<div class='row'><div class='col-4 font-weight-bold'>Hora</div> <div class='col-8 font-weight-bold'>Descripción</div>";
                                    let total_horas = 0;
                                    let total_horas_trabajadas = 0;
                                    let total_horas_stand_by = 0;
                                    actividades.forEach((ac) => {
                                        var startTime = moment(ac.HORA_INICIO, "HH:mm");
                                        var endTime = moment(ac.HORA_FIN, "HH:mm");
                                        var duration = moment.duration(endTime.diff(startTime));
                                        var hours = duration.asHours();
                                        var status_horas;
                                        if(!ac.HORAS_STAND_BY) {
                                            status_horas = "Trabajadas";
                                            total_horas_trabajadas += hours;
                                        }else {
                                            status_horas = "En stand by";
                                            total_horas_stand_by += hours;
                                        }
                                        total_horas += hours;
                                        actividades_template += `<div class='col-4'>${ac.HORA_INICIO} a ${ac.HORA_FIN} (${hours} hrs) ${status_horas}</div> <div class='col-8'> ${ac.DESCRIPCION}</div>`;
                                    });
                                    actividades_template += `<div class='col-3'><strong>Total:</strong> ${total_horas} hrs </div>`;
                                    row["HORAS_EN_EL_DIA"] = total_horas;
                                    row["HORAS_TRABAJADAS"] = total_horas_trabajadas;
                                    row["HORAS_STAND_BY"] = total_horas_stand_by;
                                    row["TOTAL_HORAS_TRABAJADAS"] = total_horas_trabajadas * row["CANTIDAD_TECNICOS"];
                                    row["TOTAL_HORAS_STAND_BY"] = total_horas_stand_by * row["CANTIDAD_TECNICOS"];
                                    return actividades_template;
                                }
                                catch(e){
                                    return "Error al procesar las actividades";
                                }
                            }},
                            {data: 'HORAS_EN_EL_DIA', className:'dt-center'},
                            {data: 'HORAS_TRABAJADAS', className:'dt-center'},
                            {data: 'HORAS_STAND_BY', className:'dt-center'},
                            {data: 'TOTAL_HORAS_TRABAJADAS', className:'dt-center'},
                            {data: 'TOTAL_HORAS_STAND_BY', className:'dt-center'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    }).columns.adjust().responsive.recalc();
                    //this.table_reportes_diarios_by_date.colReorder.move( 0, 1, 2, 3, 5, 6, 7, 8, 9, 4 );
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        obtener_reportes_diarios: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if(this.table_reportes_diarios) {
                this.table_reportes_diarios.destroy();
            }
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/reportes_diarios/')
                .then(response => {
                    //let registro_diarios = response.data.response === "success" ? response.data.data : [];
                    let { data: info = [] }  = response.data;

                    this.table_reportes_diarios = $('#datatable-reportes-diarios-completos').DataTable({
                        responsive: true,
                        data: info,
                        columns: [
                            {
                                data: 'NOMBRE_PROYECTO', 
                                render: function(data) {
                                return `<a href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=${data.ID}">
                                ${data.NOMBRE_PROYECTO}</a>` ;
                            }},
                            {data: 'FECHA_ACTIVIDADES', render: function(data) {
                                let order_date = data.split("-");
                                let fecha = new Date(order_date[0], order_date[1] - 1 , order_date[2]);
                                let options = { weekday: 'long' };
                                fecha_text = fecha.toLocaleDateString("es-ES", options);
                                data = data.split('-').reverse().join('-'); 
                                return "<strong style='text-transform: capitalize'>" + fecha_text + " <strong> <br>" + data;
                            }},
                            {data: 'FECHA_INICIO_PROYECTO', className: "dt-center", render: function(data, type, row) {
                                if(data === null || data === "") return '';
                                let fecha_inicio = moment(data).format("DD-MM-YYYY"); 
                                let fecha_fin = moment(row["FECHA_FIN_PROYECTO"]).format("DD-MM-YYYY");
                                return fecha_inicio + " a " + fecha_fin;
                            }},
                            {data: 'NOMBRE_PARQUE'},
                            {data: 'TIPO_SERVICIO'},
                            {data: 'EQUIPO_DE_TRABAJO', width:"5%", render: function(data) {
                                try {
                                    if(data === null || data === "null") return '';
                                    let equipo = JSON.parse(data);
                                    let equipo_template = "<div class='row'>";
                                    let total_horas = 0;
                                    equipo.forEach((ac) => {
                                        equipo_template += `<div class='col-12'>${ac.NOMBRE}</div>`;
                                    });
                                    return equipo_template;
                                }
                                catch(e){
                                    return "Error al procesar las actividades";
                                }
                            }},
                            {data: 'TIPO_AEROGENERADOR'},
                            {data: 'CANTIDAD_TECNICOS'},
                            {data: 'ACTIVIDADES', render: function(data) {
                                try {
                                    if(data === null || data === "null") return 'No Aplica';
                                    let actividades = JSON.parse(data);
                                    let actividades_template = "<div class='row'> <div class='col-4 font-weight-bold'>Hora </div><div class='col-8 font-weight-bold'>Descripción</div>";
                                    let total_horas = 0;
                                    actividades.forEach((ac) => {
                                        var startTime = moment(ac.HORA_INICIO, "HH:mm");
                                        var endTime = moment(ac.HORA_FIN, "HH:mm");
                                        var duration = moment.duration(endTime.diff(startTime));
                                        var hours = duration.asHours();
                                        total_horas += hours;
                                        var status_horas;
                                        if(!ac.HORAS_STAND_BY) {
                                            status_horas = "Trabajadas";
                                        }else {
                                            status_horas = "En stand by";
                                        }
                                        actividades_template += `<div class='col-4'>${ac.HORA_INICIO} a ${ac.HORA_FIN} (${hours} hrs) ${status_horas}</div> <div class='col-8'> ${ac.DESCRIPCION} </div>`;
                                    });
                                    actividades_template += `<div class='col-3'><strong>Total:</strong> ${total_horas} hrs </div>`;
                                    return actividades_template;
                                }
                                catch(e){
                                    return "Error al procesar las actividades";
                                }
                            }}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    }).columns.adjust().responsive.recalc();                    
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        formatear_fecha: function(fecha){
            return moment(fecha).format("DD-MM-YYYY"); 
        }
    },
});