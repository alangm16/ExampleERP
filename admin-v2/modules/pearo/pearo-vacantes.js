axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaVacante: true,
        curso: {nombre: ""},
        vacante_a_agregar: {},
        vacante_a_editar: {},
        op_empresa: {selected: ''},
        empresas : [],
        opcion_guardado: "",
        table:"",
        id_vacante: null,
        nombre_titulo: null
    },
    mounted:function(){
        let th = this;
        this.obtener_vacantes();
        this.obtener_empresas();
        $("#datatable-vacantes").on("click", ".editar-vacante", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            th.show_modal_nueva_vacante("editar",id);
        });
        $("#datatable-vacantes").on("click", ".eliminar-vacante", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "La vacante ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_vacante(id);
                }
            });
        });
    },
    methods: {
        obtener_vacantes:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/vacantes/')
                .then(response => { 
                    let vistas = response.data.data;
                    this.table = $('#datatable-vacantes').DataTable({
                        responsive: true,
                        data: vistas,
                        columns: [
                            {data: 'NOMBRE_EMPRESA'},
                            {data: 'TITULO'},
                            {data: 'DESCRIPCION'},
                            {data: 'REQUISITOS'},
                            {data: 'ID'},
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
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" 
                                            href="./?view=pearo-vacante&menu=pearo-empresas&id=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar vacante">
                                            <i class="fas fa-edit"></i>
                                            </a>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-vacante" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar vacante">
                                            <i class="fas fa-trash"></i>
                                            </a>
                                            `;
                                },
                            }
                        ],
                    });

 
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        obtener_vacante: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/pearo/vacante/?id='+_id
                )
            .then(response => {
                let {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA} = response.data.data; 
                this.vacante_a_editar = {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA};
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_vacante:function(_op, _id){
            if (_op == "insertar") {
                this.vacante_a_agregar = {};
                //$("#modal-nueva-vacante-label").html("Agregar vacante");
                this.opcion_guardado = _op;
                $("#modal-nueva-vacante").modal("show");
            }
            else if (_op == "editar") {
                //$("#modal-nueva-vacante-label").html("Editar vacante");
                this.obtener_vacante(_id);
                this.vacante_a_editar.ID = this._id;
                this.opcion_guardado = _op;
                $("#modal-editar-vacante").modal("show");
            }
        },
        guardar_vacante: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_vacante();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_vacante();
            }
        },
        insertar_vacante:async function() {
            if(!this.vacante_a_agregar.TITULO) return toastr.error("El título está vacío");
            if(!this.op_empresa.selected) return toastr.error("Elige una empresa");
            let post_data = {
                "ID_EMPRESA" : this.op_empresa.selected,
                "TITULO" : this.vacante_a_agregar.TITULO.trim(),
                "DESCRIPCION" : this.vacante_a_agregar.DESCRIPCION.trim(),
                "REQUISITOS" : this.vacante_a_agregar.REQUISITOS.trim(),
                "PERMALINK" : this.vacante_a_agregar.TITULO.trim().replace(/ /g, "_").toLowerCase()
            }
            await axios.post(GLOBAL_APISERVER + '/private/pearo/vacante/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Vacante insertada", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_vacante: async function() {
            if(!this.vacante_a_editar.TITULO) return toastr.error("El título está vacío");
            let put_data = {
                "ID" : this.vacante_a_editar.ID,
                "TITULO" : this.vacante_a_editar.TITULO.trim(),
                "DESCRIPCION" : this.vacante_a_editar.DESCRIPCION.trim(),
                "REQUISITOS" : this.vacante_a_editar.REQUISITOS.trim(),
                "PERMALINK" : this.vacante_a_editar.TITULO.trim().replace(/ /g, "_").toLowerCase()
            }
            
            await axios.put(GLOBAL_APISERVER + '/private/pearo/vacante/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Vacante actualizada",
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
                   else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function(error){
                    console.log(error);
                });
        },
        obtener_empresas: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresas/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.empresas = response.data.data;
                    this.$nextTick(() => {
                        $('#select_empresa').select2({
                            placeholder: "Elige una empresa"
                        });
                        $('#select_empresa').on("change", function (e) { 
                            th.op_empresa.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        eliminar_vacante: async function(id) {
            //let th = this;
            let put_data = {
                "ID": id,
                "ARCHIVADO": 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/pearo/vacante_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Vacante eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                    }
            }) 
            .catch(function(error){
                console.log(error);
            });
        },
    },
});