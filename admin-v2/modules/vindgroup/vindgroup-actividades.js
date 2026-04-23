axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        count_wtgs_trabajados: "0",
        count_wtgs_totales: "",
        vistaNuevoProyecto: true,
        errors_inputs: [],
        nombre: "",
        id_serv: "",
        id: "",
        table: "",
        tecnicos: [],
        op_tecnico: {selected: ''},
        wtgs: [],
        op_wtg: {selected: ''},
        actividad_a_agregar: {}, // agregar nuevo material
        op_nuevo_tecnico: 'nuevo',
        evidencias: [],
        actividad_elegida: { ACTIVIDAD:'' },
        op_nueva_actividad: 'nuevo',
        NOMBRE: '',
        NUMERO_SERIE: '',
        wtg: {},
        id_wtgs: null,
        informacion: true,
    },
    mounted: async function() {
        // const respuesta_info_tec  =  await this.get_user_information() || 'No tienes checklist asignados';
        // console.log('La respuesta es: ', respuesta_info_tec);
        let th = this;
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            this.carga_aerogeneradores();
            //this.obtener_tecnicos();
            //this.obtener_wtgs();
        }
        this.obtener_proyecto_aero();
        $("#datatable-aerogeneradores").on("click", ".remover-actividad", function() {
            let self_input = $(this);
            let actividad = $(this)[0];
            let id_act = $(actividad).attr("key");
            Swal.fire({
                title: "¿Estás seguro de removerlo?",
                text: "El actividad ya no estará en este proyecto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo removerlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.remover_actividad(id_act);
                }
            });
        });
        $("#kt_subheader").on("click", ".agregar-actividad", function() {
            th.show_modal_nueva_actividad(0);
        });

        $("#datatable-aerogeneradores").on("click", ".eliminar-wtg", function() {
            let self_input = $(this);
            let actividad = $(this)[0];
            let id_act = $(actividad).attr("key");
            Swal.fire({
                title: "¿Estás seguro de removerlo?",
                text: "El aerogenerador ya no estará en este proyecto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo removerlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.remover_wtg(id_act);
                }
            });
        });
        let arrows;
            if (KTUtil.isRTL()) {
                arrows = {
                 leftArrow: '<i class="la la-angle-right"></i>',
                 rightArrow: '<i class="la la-angle-left"></i>'
                }
            } else {
                arrows = {
                 leftArrow: '<i class="la la-angle-left"></i>',
                 rightArrow: '<i class="la la-angle-right"></i>'
                }
            }
        $('#txtFecha').datepicker({
            rtl: KTUtil.isRTL(),
            todayHighlight: true,
            orientation: "bottom left",
            templates: arrows,
            format: 'yyyy-mm-dd',
            minDate: new Date()
        }).on("changeDate", () => {
            let fecha = $('#txtFecha').val().split("-");
            this.actividad_a_agregar.FECHA = `${fecha[0]}-${fecha[1]}-${fecha[2]}`; 
        }).datepicker("setDate",'now');
        
        
    },
    methods: {
        show_modal_editar_wtg: function(id_act) {
            this.id_wtgs = id_act;
            this.obtener_wtg(id_act);
            $("#modal-editar-wtg").modal("show");
            
        },
        obtener_wtg: function(id_act) {
        let th = this;
        axios
        .get( GLOBAL_APISERVER + '/private/vindgroup/wtg/?id=' + id_act
        )
        .then(function(response) {
            console.log(response);
            th.NOMBRE = response.data.data[0].NOMBRE;
            th.NUMERO_SERIE = response.data.data[0].NUMERO_SERIE;
        })
        .catch(function(error) {
            console.log(error);
        });
        },
        editar_wtg: function() {
            let th = this;
            let data = {
                NOMBRE: th.NOMBRE,
                NUMERO_SERIE: th.NUMERO_SERIE,
                ID: th.id_wtgs
            };
            axios
            .put( GLOBAL_APISERVER + '/private/vindgroup/wtg_nombre/', data
            )
            .then(function(response) {
                console.log(response);
                $("#modal-editar-wtg").modal("hide");
                Swal.fire({
                    title: "¡Exelente!",
                    text: "El aerogenerador ha sido actualizado",
                    icon: "success",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "2B78C0"
                }).then(function(result) {
                    if (result.value) {
                       //recargar pagina
                       location.reload();
                    }
                });

            })
            .catch(function(error) {
                console.log(error);
            });
        },
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.nombre = proyecto.NOMBRE;
                this.id_serv = proyecto.ID_SERVICIO;
                this.count_wtgs_totales = proyecto.WTGS;
            })
            .catch(function (error) {
                console.log(error);
            });
        }, 
        obtener_proyecto_aero: function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                this.tecnicos = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        }, 
        obtener_checklist: function (id_act) {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/checklist/?servicio=' + th.id_serv)
                .then(response => {
                    let checklist = response.data.data;

                    this.table = $('#datatable-checklist').DataTable({
                        responsive: true,
                        data: checklist,
                        columns: [
                            {
                                data: 'PREGUNTA'
                            },
                            {
                                data: 'EVIDENCIA'
                            }
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ]
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        carga_aerogeneradores: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/wtgs_in_project/?proyecto=' + id)
                .then(response => {
                    console.log(response);

                    if(response.data.response  == "error"){
                        response.data.data = {};
                        this.informacion = false;
                    }
                    let aerogeneradores = response.data.data;
                    th.aerogeneradores = aerogeneradores;
                    th.count_wtgs_trabajados = aerogeneradores.length;

                    this.table = $('#datatable-aerogeneradores').DataTable({
                        responsive: true,
                        pageLength: 50,
                        data: aerogeneradores,
                        columns: [
                            { data: 'NOMBRE' },
                            { data: 'FABRICANTE' },
                            { data: 'CONTRATISTA' },
                            { data: 'progreso',
                            
                            render: function (data, type, row) {
                               
                                    return `<label> ${row.progreso}%</label> <br>
                                    <progress id="file" max="100" value="${data}"> ${data}% </progress>
                                    `;
                                
                            },
                            },
                            { data: 'progreso_a',
                            
                            render: function (data, type, row) {
                               
                                    return `<label> ${row.progreso_a}%</label> </br>
                                    <progress id="file" max="100" value="${data}"> ${data}% </progress>
                                    `;
                                
                            },
                            },
                            {data: 'revisionCoordinacion', className:"dt-center", render: function(data, type, row) {
                                if(row.progreso_a !== 100){
                                    return `<span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Checklist incompleto</span>`;
                                }else{
                                    if(data == 0){
                                        return `<span class="badge rounded-pill bg-light-warning text-warning font-size-sm">Revisión coordinación</span>`;
                                    }else if(data == 1 && row.revisionCalidad == 0){
                                        return `<span class="badge rounded-pill bg-light-primary text-primary font-size-sm">Revisión calidad</span>`;
                                    } else if(data == 1 && row.revisionCalidad == 1){
                                        return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">Checklist aprobado</span>`;
                                    } 
                                }
                            }
                            },
                            { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `
                                        <a href="./?view=vindgroup-aerogenerador-actividades&menu=vindgroup-aerogenerador&id=${data}&proyecto=${this.id}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ir">
                                            <i class="fas fa-list"></i>
                                        </a>

                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon eliminar-wtg" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar Aerogenerador">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    
                                        `; }
                            },
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron aerogeneradores",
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
                        footerCallback: function (row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(),
                                data;

                            // Remove the formatting to get integer data for summation
                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            // Total over all pages
                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Total over this page
                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                            );
                        },
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        show_modal_nueva_actividad: function(id_actividad) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if (id_actividad != 0) {
                $("#modal-nuevo-actividad-label").html("Editar actividad");
                $("#modal-nuevo-actividad").modal("show");
                this.op_nueva_actividad = "existente";
                this.obtener_actividad(id_actividad);
            } else {
                $("#modal-nuevo-actividad-label").html("Agregar actividad");
                $("#modal-nuevo-actividad").modal("show");
                this.op_nueva_actividad = "nuevo";
                $("#form-tecnico").show();
                this.actividad_a_agregar = {}; 
            }
            KTApp.unblockPage();
        },
        obtener_actividad: function(id_actividad) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/actividad/?id="+id_actividad)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, ACTIVIDAD, ID_TECNICO, FECHA, HORA_INICIO, HORA_FIN } = response.data.data[0];
                    $("#txtActividad").val(ACTIVIDAD);
                    $("#txtHoraInicio").val(HORA_INICIO);
                    $("#txtHoraFin").val(HORA_FIN);
                    $("#txtFecha").val(FECHA);
                    $("#form-tecnico").hide();
                    this.actividad_a_agregar.ID = ID;
                    this.actividad_a_agregar.ACTIVIDAD = ACTIVIDAD;
                    this.actividad_a_agregar.FECHA = FECHA;
                    this.actividad_a_agregar.HORA_INICIO = HORA_INICIO;
                    this.actividad_a_agregar.HORA_FIN = HORA_FIN;
                    this.op_tecnico.selected = ID_TECNICO;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        agregar_actividad: function() {
            if(this.op_nueva_actividad === "existente") {
                let put_data = {
                    ID: this.actividad_a_agregar.ID,
                    ID_PROYECTO: this.id,
                    ID_TECNICO: this.op_tecnico.selected,
                    ID_AEROGENERADOR: this.op_wtg.selected,
                    ACTIVIDAD: this.actividad_a_agregar.ACTIVIDAD,
                    FECHA: this.actividad_a_agregar.FECHA,
                    HORA_INICIO: this.actividad_a_agregar.HORA_INICIO,
                    HORA_FIN: this.actividad_a_agregar.HORA_FIN
                }
                this.editar_actividad_proyecto(put_data);
            } else if(this.op_nueva_actividad === "nuevo") {
                if(!this.op_tecnico.selected) return toastr.error("Elige un técnico para la actividad");
                let post_data = {
                    ID_PROYECTO: this.id,
                    ID_TECNICO: this.op_tecnico.selected,
                    ID_AEROGENERADOR: this.op_wtg.selected,
                    ACTIVIDAD: this.actividad_a_agregar.ACTIVIDAD,
                    FECHA: this.actividad_a_agregar.FECHA,
                    HORA_INICIO: this.actividad_a_agregar.HORA_INICIO,
                    HORA_FIN: this.actividad_a_agregar.HORA_FIN
                }
                this.guardar_actividad_proyecto(post_data);
            }
        },
        guardar_actividad_proyecto: function(post_data) {
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/actividad_in_project/", post_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Actividad agregada al proyecto", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        editar_actividad_proyecto: function(put_data) {
            axios
                .put( GLOBAL_APISERVER + "/private/vindgroup/actividad_in_project/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Actividad editada", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        remover_actividad: function(id_act) {
            axios
                .delete(GLOBAL_APISERVER + '/private/vindgroup/actividad_in_project/?actividad=' + id + "&actividad=" + id_act)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Removida!", "La actividad fue removida", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        remover_wtg: async function(wtg) {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'danger',
                    message: 'Por favor espere...'
                });
                let params = {
                    aerogenerador: wtg,
                    proyecto: this.id
                }
                let response = await axios.delete(GLOBAL_APISERVER + '/private/vindgroup/aerogenerador/', { params });
                KTApp.unblockPage();
                if(response.data.response === "success") {
                    await Swal.fire("Removido!", "El aerogenerador fue removido", "success");
                    location.reload();
                } else {
                    toastr.error(response.data.message);
                }
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        obtener_tecnicos: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/tecnicos_in_project/?proyecto=' + id)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.tecnicos = response.data.data;
                    this.$nextTick(() => {
                        $('#select_tecnicos').select2({
                            placeholder: "Elige un técnico"
                        });
                        $('#select_tecnicos').on("change", function (e) { 
                            th.op_tecnico.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_wtgs: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/aerogeneradores/' )
                .then(response => {
                    if(response.data.response === "error") return;
                    this.wtgs = response.data.data;
                    this.$nextTick(() => {
                        $('#select_wtg').select2({
                            placeholder: "Elige un aerognerador"
                        });
                        $('#select_wtg').on("change", function (e) { 
                            th.op_wtg.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        validar_archivo_extension: function (file) {
            let extension = file.split('.').pop();
            switch (extension) {
                case "jpg":
                case "jpeg":
                case "png":
                    return 'img';
                break;
                case "pdf":
                    return 'pdf';
                break;
                case "doc":
                case "docx":
                    return 'doc';    
                default:
                    return '';
                    break;
            }
        },
        async get_user_information() {   
            return await axios.get(`${GLOBAL_APISERVER}/private/vindgroup/obtener_info/colaborador_especifco/?correo=${correo_user_log}`)
            .then( response => {
                const { PUESTO, TIPO_CARGO, DEPARTAMENTO, EMPRESA } = response.data.data[0];
                return {
                    PUESTO, 
                    TIPO_CARGO, 
                    DEPARTAMENTO, 
                    EMPRESA
                };
            }).catch( console.log );
        }
    },
});