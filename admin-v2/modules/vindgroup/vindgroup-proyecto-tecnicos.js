axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

function handleSelectedSupervisor(item) {
    if(app.supervisor_selected.indexOf(item) == -1)
        app.supervisor_selected.push(item);
    else
        app.supervisor_selected.splice(app.supervisor_selected.indexOf(item), 1);
}

function handleSelectedLider(item) {
    if(app.lider_selected.indexOf(item) == -1)
        app.lider_selected.push(item);
    else
        app.lider_selected.splice(app.lider_selected.indexOf(item), 1);
}

function handleSelectedAcreditado(item) {
    if(app.acreditado_selected.indexOf(item) == -1)
        app.acreditado_selected.push(item);
    else
        app.acreditado_selected.splice(app.acreditado_selected.indexOf(item), 1);
}

var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto: {},
        vistaNuevoProyecto: true,
        nombre: "",
        id: "",
        tecnicos: [],
        supervisor_selected: [],
        lider_selected: [],
        acreditado_selected: [],
        tecnicos_not_in_project: [],
        op_tecnico: {selected: ''}, // agregar técnico de los que ya existen
        table: "",
        tecnico_elegido: { NOMBRE: '' },
        preguntas: []
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            this.carga_tecnicos();
            this.obtener_tecnicos_not_in_project();
        }
        this.obtener_proyecto_f();
       /* $("#datatable-tecnicos").on("click", ".remover-tecnico", function() {
            let self_input = $(this);
            let tecnico = $(this)[0];
            let id_tec = $(tecnico).attr("key");
            Swal.fire({
                title: "¿Estás seguro de removerlo?",
                text: "El técnico ya no estará en este proyecto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo removerlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.remover_tecnico(id_tec);
                }
            });
        }); */
        $("#datatable-tecnicos").on("click", ".ver-cuestionario", function() {
            let tecnico = $(this)[0];
            let id_tec = $(tecnico).attr("key");
            let index = th.tecnicos.findIndex((a) => a.ID == id_tec);
            if(index >= 0) th.tecnico_elegido.NOMBRE = th.tecnicos[index].NOMBRE;
            $("#modal-ver-cuestionario").modal("show");
            th.obtener_cuestionario(id_tec);
        });

        $('#datatable-tecnicos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $('#datatable-tecnicos').on("click", ".CheckboxLider", function () {
            checked = $(".CheckedLider:checked").length;
            if(checked >1){               
            }
            if(checked =1){
            console.log("");
                Swal.fire({
                title: "Atención",
                text: "¿Esta seguro de asignar Técnico Líder?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "SI",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "NO",
                cancelButtonColor: "#C82333",
            }).then(function(res) {
                if (res.value) {
                th.actualizar_lider();
                checked = 0;
                location.reload();
                }else{
                location.reload();    
                }
            });  
            }        
        });

        $('#datatable-tecnicos').on("click", ".CheckboxAcreditado", function () {
            var checked = $(".CheckedAcreditado:checked").length;
            if(checked >1){                
            }
            if(checked =1){
                console.log("");
                Swal.fire({
                title: "Atención",
                text: "¿Esta seguro de asignar Técnico Acreditado?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "SI",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "NO",
                cancelButtonColor: "#C82333",
            }).then(function(res) {
                if (res.value) {
                    th.actualizar_acreditado();
                    checked = 0;
                    location.reload();
                }else{
                location.reload();    
                }
            });
            }
        });

        $('#datatable-tecnicos').on("click", ".CheckboxSupervisor", function () {
            var checked = $(".CheckedSupervisor:checked").length;
            if(checked >1){               
            }
            if(checked =1){
                console.log("");
                Swal.fire({
                title: "Atención",
                text: "¿Esta seguro de asignar Supervisor?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "SI",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "NO",
                cancelButtonColor: "#C82333",
            }).then(function(res) {
                if (res.value) {
                    th.actualizar_supervisor();
                    checked = 0;
                    location.reload();
                }else{
                location.reload();    
                }
            }); 
            }
        });

    },
    methods: {
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.nombre = proyecto.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_proyecto_f:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                this.tecnicos_f = response.data.TECNICOS;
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
        carga_tecnicos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/tecnicos_in_project/?proyecto=' + id)
                .then(response => {
                    let { data: info= [] }  = response.data;
                    this.info = info;
                    this.table = $('#datatable-tecnicos').DataTable({
                        responsive: true,
                        data: this.info,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'ESPECIALIDAD'
                            },
                            {
                                data: 'TELEFONO'
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'TLIDER',
                                render: function(data,type,full,meta){                                    
                                return `<div class="form-group CheckboxLider d-flex flex-row justify-content-center alig-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedLider" `+ ((data.TLIDER == 1) ? 'checked' : '') + ` name="CheckboxLider"/><span onclick="handleSelectedLider(${data.ID_TECNICO})"></span></label></div></div>`;                                    
                                },
                            },
                            {
                                data: 'TACREDITADO',
                                render: function(data,type,full,meta){                                    
                                return `<div class="form-group CheckboxAcreditado d-flex flex-row justify-content-center alig-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedAcreditado" ` + ((data.TACREDITADO == 1) ? 'checked' : '') + ` name="CheckboxAcreditado"/><span onclick="handleSelectedAcreditado(${data.ID_TECNICO})"></span></label></div></div>`;                                                            
                                },
                            },                            
                            {
                                data: 'ID'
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
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron técnicos",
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
                        columnDefs: [{
                            targets: -1,
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `<div class="row">

                                            <div class="col">
                                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 ver-cuestionario" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver cuestionario">
                                                    <i class="fas fa-clipboard"></i>
                                                </a>
                                            </div>
                                        
                                        </div>
                                            `;
                            },
                        }],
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
        obtener_tecnicos_not_in_project: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/tecnicos_not_in_project/?proyecto=" + id)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.tecnicos_not_in_project = response.data.data;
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
        agregar_tecnico: function() {
            if(!this.op_tecnico.selected) return toastr.error("Elige un técnico");
            let post_data = {
                ID_PROYECTO: this.id,
                ID_TECNICO: this.op_tecnico.selected
            }
            this.guardar_tecnico_proyecto(post_data);
            
        },
        guardar_tecnico_proyecto: function(post_data) {
            axios
                .post( GLOBAL_APISERVER + "/private/vindgroup/tec_in_project/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        Swal.fire({
                            title: response.data.message,
                            text: response.data.error,
                            icon: "error",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        }).then(function(result) {
                        }
                        );
                    }else{
                    Swal.fire("Excelente!","Técnico agregado al proyecto", "success")
                    .then( () => {
                        location.reload();
                    } );
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        remover_tecnico: function(id_tec) {
            axios
                .put(GLOBAL_APISERVER + '/private/vindgroup/tecnico_in_project/?proyecto=' + id + "&tecnico=" + id_tec)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Removido!", "El técnico fue removido", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_cuestionario: function(tecnico) {
            KTApp.block('#modal-ver-cuestionario-body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            if(this.table_preguntas && this.preguntas.length > 0) {
                this.table_preguntas.destroy();
            }
            let params = {
                tecnico,
                proyecto: id
            }
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/preguntas_by_proyecto_tecnico/",  { params })
                .then(response => {
                    let { data: preguntas = [] } = response.data;
                    this.preguntas = preguntas;
                    KTApp.unblock('#modal-ver-cuestionario-body');
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblock('#modal-ver-cuestionario-body');
                })
        },
        actualizar_supervisor: function() {
            this.supervisor_selected.forEach(function(data){                        
            axios
            .put(GLOBAL_APISERVER + '/private/vindgroup/update_tecnico_supervisor/?id=' + id + "&id_tec=" + data + "&opcion=SUPERVISOR")
            .then(response => {
            if(response.data.response === "error") return toastr.error(response.data.message);
            Swal.fire("Éxito", "Los datos se han actualizado", "success");
            location.reload();
            })
            .catch(error => {
            console.log(error);     
            });
            });
        },
        actualizar_lider: function() {
            this.lider_selected.forEach(function(data){
            axios
            .put(GLOBAL_APISERVER + '/private/vindgroup/update_tecnico_supervisor/?id=' + id + "&id_tec=" + data + "&opcion=TLIDER")
            .then(response => {
            if(response.data.response === "error") return toastr.error(response.data.message);
            Swal.fire("Éxito", "Los datos se han actualizado", "success");
            location.reload();
            })
            .catch(error => {
            console.log(error);  
            });
            });
        },
        actualizar_acreditado: function() {
            this.acreditado_selected.forEach(function(data){
            axios
            .put(GLOBAL_APISERVER + '/private/vindgroup/update_tecnico_supervisor/?id=' + id + "&id_tec=" + data + "&opcion=TACREDITADO")
            .then(response => {
            if(response.data.response === "error") return toastr.error(response.data.message);
            Swal.fire("Éxito", "Los datos se han actualizado", "success");
            location.reload();
            })
            .catch(error => {
            console.log(error);  
            });
            });
        },
    },
});