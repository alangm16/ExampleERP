axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        proyectos: [],
        table: "",
        errors_inputs: [],
        categorias: [],
        op_categoria: {selected: ''},
        op_status: {selected: ''},
    },
    mounted: function () {
        let th = this;
        this.carga_proyectos();
        this.obtener_categorias();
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
        carga_proyectos: function (categoria = "", status = "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/proyectos/?cat=' + categoria + '&status='+status) 
                .then(response => {
                    console.log(response);
                    let proyectos = response.data.response === "success" ? response.data.data : [];
                    //console.log(proyectos);
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: proyectos,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 9 },
                            { responsivePriority: 10002, targets: 10 },
                            { responsivePriority: 10003, targets: 11 },
                        ],
                        columns: [
                            { data: 'NOMBRE',
                                render: function (data, type, full, meta) {
                                    return `<a  href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=${full.ID}">
                                        ${data}</a>`;

                                    let espacios = (data.match(/ /g) || []).length;
                                    if(espacios > 3){
                                        var t = 0
                                        var result = data.replace(/ /g, match => ++t === 3 ? '<br>' : match);
                                        if(espacios > 6){
                                            t = 0;
                                            result = result.replace(/ /g, match => ++t === 5 ? '<br>' : match);//6
                                            if(espacios > 9){
                                                t = 0;
                                                result = result.replace(/ /g, match => ++t === 7 ? '<br>' : match);//9
                                                if(espacios > 12){
                                                    t = 0;
                                                    result = result.replace(/ /g, match => ++t === 9 ? '<br>' : match);//12
                                                    if(espacios > 15){
                                                        t = 0;
                                                        result = result.replace(/ /g, match => ++t === 11 ? '<br>' : match);//15
                                                        return result;

                                                    } else return result;
                                                } else return result;
                                            } else return result;
                                        } else return result;
                                    } else return data;
                                }
                            },
                            { data: 'WTGSS',
                                render: function (data) {
                                    if(data.TOTALES > 0){
                                        var progreso = data.ACTUALES * 100 / data.TOTALES;
                                        if(progreso != 0 && progreso != 100 && (progreso % 10 != 0))
                                            progreso = progreso.toFixed(2);
                                        return `<label> ${progreso}%</label> <br>
                                        <progress id="file" max="100" value="${progreso}"> ${progreso}% </progress>`;
                                    } else {
                                        var progreso = 0;
                                        return `<label> ${progreso}%</label> <br>
                                        <progress id="file" max="100" value="${progreso}"> ${progreso}% </progress>`;
                                    }
                                },
                            },
                            { data: 'CHECKLIST',
                                render: function (data) {
                                    if(data.COMP > 0){
                                        var progreso = data.HECHOS * 100 / data.COMP;
                                        if(progreso != 0 && progreso != 100 && (progreso % 1 != 0))
                                            progreso = progreso.toFixed(2);
                                        return `<label> ${progreso}%</label> <br>
                                        <progress id="file" max="100" value="${progreso}"> ${progreso}% </progress>`;
                                    } else {
                                        var progreso = 0;
                                        return `<label> ${progreso}%</label> <br>
                                        <progress id="file" max="100" value="${progreso}"> ${progreso}% </progress>`;
                                    }
                                },
                            },
                            { data: 'HORAS',
                                render: function (data) {
                                    var horasBitacora = data.ACTIVIDADES_BITACORA_HORAS;
                                    var horasDiariasD = data.ACTIVIDADES_HORAS;
                                    var horasNoTrab = data.HORAS_NO_TRABAJADAS;
                                    //horas efectivas horas totales
                                    var horasNoTrTotalM1 = 0, horasNoTrTotalM2 = 0, horasDiariasTotalEfectivas = 0, horasBitacoraTotal = 0, horasTotalesProyecto = 0;
                                    //Cálculo de tiempo entre hora inicio y hora fin y guardado de valor en cada actividad
                                    horasBitacora.forEach((item) => {
                                        let hora_i = moment(item.HORA_INICIO, 'HH:mm:ss');
                                        let hora_f = moment(item.HORA_FIN, 'HH:mm:ss');
                                        let duration = moment.duration(hora_f.diff(hora_i));
                                        let durationHours = moment.duration(hora_f.diff(hora_i)).asHours();
                                        let diferencia = moment.utc(duration.as('milliseconds')).format("HH:mm:ss");
                                        item.DIFERENCIA = diferencia;
                                        horasBitacoraTotal += durationHours;
                                    });
                                    horasDiariasD.forEach((hora) => {
                                        let hora_i = moment(hora.HORA_INICIO, 'HH:mm:ss');
                                        let hora_f = moment(hora.HORA_FIN, 'HH:mm:ss');
                                        let duration = moment.duration(hora_f.diff(hora_i));
                                        let durationHours = moment.duration(hora_f.diff(hora_i)).asHours();
                                        let diferencia = moment.utc(duration.as('milliseconds')).format("HH:mm:ss");
                                        hora.DIFERENCIA = diferencia;
                                        horasDiariasTotalEfectivas += durationHours;
                                    });
                                    horasNoTrab.forEach((horaN) => {
                                        let hora_i = moment(horaN.HORA_INICIO, 'HH:mm:ss');
                                        let hora_f = moment(horaN.HORA_FIN, 'HH:mm:ss');
                                        let duration = moment.duration(hora_f.diff(hora_i));
                                        let durationHours = moment.duration(hora_f.diff(hora_i)).asHours();
                                        let diferencia = moment.utc(duration.as('milliseconds')).format("HH:mm:ss");
                                        horaN.DIFERENCIA = diferencia;
                                        if(horaN.MOTIVO == "1"){
                                            horasNoTrTotalM1 += durationHours;
                                        }else{
                                            horasNoTrTotalM2 += durationHours;
                                        }
                                    });
                                    horasDiariasTotalEfectivas += horasBitacoraTotal;
                                    horasTotalesProyecto = horasDiariasTotalEfectivas + horasNoTrTotalM1 + horasNoTrTotalM2;
                                    if(horasTotalesProyecto != 0 && (horasTotalesProyecto %1 != 0) )
                                        return `Horas <u>Totales</u>: <b>${horasTotalesProyecto.toFixed(2)}</b><br>Horas <u>efectivas</u>: <b>${horasDiariasTotalEfectivas.toFixed(2)}</b>`;
                                    else if( horasDiariasTotalEfectivas != 0 && (horasDiariasTotalEfectivas %1 != 0) )
                                        return `Horas <u>Totales</u>: <b>${horasTotalesProyecto}</b><br>Horas <u>efectivas</u>: <b>${horasDiariasTotalEfectivas.toFixed(2)}</b>`;
                                    else
                                        return `Horas <u>Totales</u>: <b>${horasTotalesProyecto}</b><br>Horas <u>efectivas</u>: <b>${horasDiariasTotalEfectivas}</b>`;
                                },
                            },
                            { data: 'SERVICIO', className:"dt-left" , render: function(data) {
                                if(data == null) {
                                    return "Sin servicio";
                                }
                                let espacios = (data.match(/ /g) || []).length;
                                if(espacios > 3){
                                    var t = 0
                                    var result = data.replace(/ /g, match => ++t === 3 ? '<br>' : match);
                                    if(data.length > 50){
                                        return result.substring(0,50) + "...";
                                    } else return result;
                                }
                                else{
                                    return data;
                                }
                            }},
                            { data: 'PARQUE', className:"dt-left" },
                             { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-proyecto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar proyecto">
                                            <i class="fas fa-trash"></i>
                                        </a>`

                                        ;}

                                        

                            },
                           
                            { data: 'CATEGORIA' },
                            { data: 'STATUS' },
                            { data: 'CODIGO' },
                            { data: 'FECHA_INICIO' },
                            { data: 'CLIENTE' },
                            { data: 'WTGS' },
                            { data: 'ENCARGADO_NOMBRE' },
                            { data: 'ENCARGADO_PUESTO' },
                            { data: 'ENCARGADO_TELEFONO' },
                            { data: 'ENCARGADO_CORREO' },
                            { data: 'ETAPA' },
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
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron proyectos",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No hay datos disponibles",
                            aria: {
                                sortAscending: ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        pageLength: 50,
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-proyectos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        obtener_categorias:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/categorias/' )
                .then(response => {
                    console.log(response.data.data);
                    this.categorias = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        resetear_filtros: function() {
            this.op_categoria.selected = '';
            this.op_status.selected = '';
            this.actualizar_tabla();
        },
        actualizar_tabla: function(categoria = "", status = "") {
            this.table.destroy();
            this.carga_proyectos(categoria, status);
        },
        eliminar_proyecto: function(id) {
            console.log("ok");
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/proyecto/', put_data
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
        }
    },
});