axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        variante_a_editar: {},
        opcion_guardado: "",
        table:"",
        id_producto: null,
        nombre_producto: null
    },
    mounted:function(){
        // Valida si hay un Id
        if(id_producto) {
            let th = this;
            this.id_producto = id_producto;
            this.obtener_variantes();
            this.obtener_producto();
            this.verificar_datos_adicionales();
            $("#datatable-variantes").on("click", ".editar-variante", function() {
                let self_input = $(this);
                let lote = $(this)[0];
                let id = $(lote).attr("key");
                th.show_modal_nueva_variante("editar",id);
            });
        }

    },
    methods: {
        obtener_variantes:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/ecommerce/variantes_producto/?id=' + id_producto)
                .then(response => { 
                    let instancias = response.data.data;
                    this.table = $('#datatable-variantes').DataTable({
                        responsive: true,
                        data: instancias,
                        columns: [
                            {data: 'NOMBRE_VARIANTE'},
                            {data: 'PRECIO'},
                            {data: 'EXISTENCIAS'},
                            {data: 'SKU'},
                            {data: 'CODIGO'},
                            {data: 'ID'}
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
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-variante" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar variante">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            `;
                                    // return `./?view=superadmin-cliente&menu=superadmin-cliente&id_producto=${data}
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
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
        obtener_producto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/ecommerce/producto/?id=' + this.id_producto)
            .then(response => {
                let { response: res } = response.data;
                if(res === "error") return toastr.error("Algo salio mal");
                let cliente = response.data.data;
                this.nombre_producto = cliente.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        verificar_datos_adicionales: async function() {
            var datos = document.getElementById("datos");
            let th = this;
            axios
            .get(GLOBAL_APISERVER + "/private/ecommerce/caracteristicas/")
            .then(response =>{
                if(response.data.response == "error"){
        datos.style.display = "none";
                }else{
        datos.style.display = "block";
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_una_variante: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/ecommerce/producto/variante/?id='+_id
                )
            .then(response => {
                let { ID, ID_PRODUCTO, PRECIO, EXISTENCIAS, NOMBRE_VARIANTE, SKU, CODIGO } = response.data.data;
                this.variante_a_editar = { ID, ID_PRODUCTO, PRECIO, EXISTENCIAS, NOMBRE_VARIANTE, SKU, CODIGO };
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_variante:function(_op, _id){
            if (_op == "insertar") {
                this.variante_a_editar = {};
                $("#modal-nueva-variante-label").html("Agregar variante");
                this.variante_a_editar.ID_PRODUCTO = this.id_producto;
            }
            else if (_op == "editar") {
                $("#modal-nueva-variante-label").html("Editar variante");
                this.obtener_una_variante(_id);
                this.variante_a_editar.ID = this._id;
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-variante").modal("show");
        },
        guardar_variante: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_variante();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_instancia();
            }
        },
        insertar_variante:async function(opcion) {
            if(!this.variante_a_editar.NOMBRE_VARIANTE) return toastr.error("El nombre está vacío");
            await axios.post(GLOBAL_APISERVER + '/private/ecommerce/variante/', this.variante_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Variante agregada", "success");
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
        editar_instancia: async function(opcion) {
            if(!this.variante_a_editar.NOMBRE_VARIANTE) return toastr.error("El nombre está vacío");
            await axios.put(GLOBAL_APISERVER + '/private/ecommerce/variante/', this.variante_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Variante actualizada",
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
        actualiza_tabla:function() {
            this.table.destroy();
            this.obtener_variantes();
        },
    },
});
