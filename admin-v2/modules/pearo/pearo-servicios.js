axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        servicios: [],
        table: "",
        errors_inputs: [],
        servicio_a_agregar: {}, 
        title: '',
        servicio:{},
        id:0,
    },
    mounted: function () {
        let th = this;
        this.carga_servicios();
        $("#datatable-servicios").on("click", ".eliminar-servicio", function() {
            let self_input = $(this);
            let servicio = $(this)[0];
            let id = $(servicio).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El servicio ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_servicio(id);
                }
            });
        });
        $("#datatable-servicios").on("click", ".modifcar-remision", function() {
            let servicio = $(this)[0];
            th.id = $(servicio).attr("key");
            th.obtenerServicio(th.id);
            th.title = 'Modificar servicio';
         });  
        this.cambiarNombreTitulo();
    },
    methods: {
        abrir_modal: function() {
            $('#nuevo-servicio').modal('show');
            console.log("abrir modal");
            this.title = 'Nuevo servicio';
            this.servicio = {};
        },
        obtenerServicio:function(id){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/servicio/?id="+id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.servicio = response.data.data[0];
                    $('#nuevo-servicio').modal('show');
                }).catch(error => {
                    console.log(error);
                });
        },
        verifica_servicio: function() {
            if(this.id != 0) {
                this.editar_servicio(this.id);
            } else {
                this.guardar_servicio();
            }
        },
        editar_servicio: function (opcion) {
            if(!this.servicio.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.servicio.DESCRIPCION) return toastr.error("Escribe una descripción");

            let put_data = this.servicio;
              axios
                    .put(GLOBAL_APISERVER + "/private/pearo/servicio/", put_data)
                    .then(response => {
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Servicio actulizado con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.value) {
                                    //recargar pagina
                                    location.reload();
                                 }
                            });
                        }
                    }). catch(error => {
                        console.log(error);
                    });
        },
        guardar_servicio:  function() {
                if(!this.servicio.NOMBRE) return toastr.error("Escribe un nombre");
                if(!this.servicio.DESCRIPCION) return toastr.error("Escribe una descripción");
    
                let post_data = this.servicio;
                axios
                .post(GLOBAL_APISERVER + "/private/pearo/servicio/", post_data)
                .then(response => {  
                    console.log(response);              
                    if (response.data.error) {
                        toastr.error(response.data.message);
                    } else {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Servicio creado con éxito",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.value) {
                                //recargar pagina
                                location.reload();
                             }
                        })
                    }
                }). catch(error => {
                    console.log(error);
                }
                );
        },
        carga_servicios: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/servicios/')
                .then(response => {
                    console.log(response.data.data)
                    let servicios = response.data.data;
                    th.servicios = servicios;
                    this.table = $('#datatable-servicios').DataTable({
                        responsive: true,
                        data: servicios,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE',
                                render: function (data, type, full, meta){
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 modifcar-remision" key="${full.ID}" data-toogle="tooltip" data-placement="top" data-original-title="Modificar servicio">${data}</a>`;
                                }
                            },
                            {
                                data: 'DESCRIPCION'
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
                            infoEmpty: "No se encontraron servicios",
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
                                return `<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-servicio" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar servicio">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar servicio
                                </a>`;
                            },
                        }],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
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
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        eliminar_servicio: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/pearo/servicio_borrado/', put_data
                ).then(function(response) {                    
                    console.log(response)
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Servicio eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});