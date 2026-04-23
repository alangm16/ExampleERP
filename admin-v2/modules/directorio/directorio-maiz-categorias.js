axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        categorias: [],
        categoria: { NOMBRE_CATEGORIA_N1: "" },
        categoria_opcion_guardado: "",
        subcategoria: { NOMBRE_CATEGORIA_N2: "" },
        subcategoria_opcion_guardado: "",
    },
    mounted:function() {
        this.obtener_categorias_subcategorias();
    },
    methods: {
        obtener_categorias_subcategorias: function () {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/categorias/subcategorias/" )
                .then(response => {
                    if(response.data.response === "error") return;
                    this.categorias = response.data.data;
                    this.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        // CATEGORIAS
        show_modal_categoria: function (_op, _id) {
            if (_op == "insertar") {
                this.categoria = {};
                $("#modal-nueva-categoria-label").html("Agregar categoria");
                this.categoria_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
                $("#modal-nueva-categoria-label").html("Editar categoria");
                this.obtener_categoria(_id);
                this.categoria_opcion_guardado = "editar";
            }
            $("#modal-nueva-categoria").modal("show");
        },
        obtener_categoria: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/categoria/?categoria="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.categoria.ID = _id;
                    this.categoria.NOMBRE_CATEGORIA_N1 = response.data.data.NOMBRE_CATEGORIA_N1;    
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_categoria: function() {
            if (this.categoria_opcion_guardado == "insertar") {
                this.insertar_categoria();
            }
            else if (this.categoria_opcion_guardado == "editar") {
                this.editar_categoria();
            }
        },
        insertar_categoria: function () {
            if(!this.categoria.NOMBRE_CATEGORIA_N1) return toastr.error("Escribe un nombre");
            axios
                .post(GLOBAL_APISERVER + "/private/directorio-maiz/categoria/", this.categoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-categoria").modal("hide");
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_categoria: function () {
            if(!this.categoria.NOMBRE_CATEGORIA_N1) return toastr.error("Escribe un nombre");
            axios
                .put(GLOBAL_APISERVER + "/private/directorio-maiz/categoria/", this.categoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-categoria").modal("hide");
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        eliminar_categoria: function (_id) {
            $('[data-toggle="tooltip"]').tooltip('hide');
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "¡Una vez eliminado ya no aparecerá en el directorio!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then((result) => {
                    if (result.value) {
                        axios
                            .delete(GLOBAL_APISERVER + "/private/directorio-maiz/categoria/?categoria=" + _id)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success(response.data.message);
                                this.obtener_categorias_subcategorias();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },
        mover_categoria: function (_pos, _id_categoria) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/categoria/mover/?pos="+_pos+"&categoria="+_id_categoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    $('[data-toggle="tooltip"]').tooltip('hide');
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        // SUBCATEGORIAS
        show_modal_subcategoria: function (_op, _id, _id_categoria) {
            if (_op == "insertar") {
                this.subcategoria = {};
                this.subcategoria.ID_CATEGORIA_N1 = _id_categoria;
                $("#modal-nueva-subcategoria-label").html("Agregar subcategoria");
                this.subcategoria_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
                $("#modal-nueva-subcategoria-label").html("Editar subcategoria");
                this.obtener_subcategoria(_id);
                this.subcategoria_opcion_guardado = "editar";
            }
            $("#modal-nueva-subcategoria").modal("show");
        },
        obtener_subcategoria: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/subcategoria/?subcategoria="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.subcategoria.ID = _id;
                    this.subcategoria.NOMBRE_CATEGORIA_N2 = response.data.data.NOMBRE_CATEGORIA_N2;
                    this.subcategoria.ID_CATEGORIA_N1 = response.data.data.ID_CATEGORIA_N1;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_subcategoria: function () {
            if (this.subcategoria_opcion_guardado == "insertar") {
                this.insertar_subcategoria();
            }
            else if (this.subcategoria_opcion_guardado == "editar") {
                this.editar_subcategoria();
            }
        },
        insertar_subcategoria: function () {
            if(!this.subcategoria.NOMBRE_CATEGORIA_N2) return toastr.error("Escribe un nombre");
            axios
                .post(GLOBAL_APISERVER + "/private/directorio-maiz/subcategoria/", this.subcategoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-subcategoria").modal("hide");
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_subcategoria: function () {
            if(!this.subcategoria.NOMBRE_CATEGORIA_N2) return toastr.error("Escribe un nombre");
            axios
                .put(GLOBAL_APISERVER + "/private/directorio-maiz/subcategoria/", this.subcategoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-subcategoria").modal("hide");
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
            ;
        },
        eliminar_subcategoria: function (_id) {
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "¡Una vez eliminado ya no aparecerá en el directorio!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333"
                }).then((result) => {
                    if (result.value) {
                        axios
                            .delete(GLOBAL_APISERVER + "/private/directorio-maiz/subcategoria/?subcategoria=" + _id)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success(response.data.message);
                                this.obtener_categorias_subcategorias();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },
        mover_subcategoria: function (_pos, _id_subcategoria) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/subcategoria/mover/?pos="+_pos+"&subcategoria="+_id_subcategoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    $('[data-toggle="tooltip"]').tooltip('hide');
                    this.obtener_categorias_subcategorias();
                })
                .catch(error => {
                    console.log(error);
                });
        }
    },
});