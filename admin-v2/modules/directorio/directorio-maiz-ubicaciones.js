axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicaciones: [],
        ubicacion_n1: { NOMBRE_UBICACION_N1: "" },
        ubicacion_n1_opcion_guardado: "",
        ubicacion_n2: { NOMBRE_UBICACION_N2: "" },
        ubicacion_n2_opcion_guardado: "",
    },
    mounted:function() {
        this.obtener_ubicaciones_n1_ubicaciones_n2();
    },
    methods: {
        obtener_ubicaciones_n1_ubicaciones_n2: function () {
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'warning', // a bootstrap color
              size: 'lg' //available custom sizes: sm|lg
            });
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/ubicaciones_n1/ubicaciones_n2/" )
                .then(response => {
                    if(response.data.response === "error") return;
                    this.ubicaciones = response.data.data;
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
        // UBICACIONES_N1
        show_modal_ubicacion_n1: function (_op, _id) {
            if (_op == "insertar") {
                this.ubicacion_n1 = {};
                $("#modal-nueva-ubicacion-n1-label").html("Agregar país");
                this.ubicacion_n1_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
                $("#modal-nueva-ubicacion-n1-label").html("Editar país");
                this.obtener_ubicacion_n1(_id);
                this.ubicacion_n1_opcion_guardado = "editar";
            }
            $("#modal-nueva-ubicacion-n1").modal("show");
        },
        obtener_ubicacion_n1: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion__n1/?ubicacion_n1="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.ubicacion_n1.ID = _id;
                    this.ubicacion_n1.NOMBRE_UBICACION_N1 = response.data.data.NOMBRE_UBICACION_N1;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_ubicacion_n1: function() {
            if (this.ubicacion_n1_opcion_guardado == "insertar") {
                this.insertar_ubicacion_n1();
            }
            else if (this.ubicacion_n1_opcion_guardado == "editar") {
                this.editar_ubicacion_n1();
            }
        },
        insertar_ubicacion_n1: function () {
            if(!this.ubicacion_n1.NOMBRE_UBICACION_N1) return toastr.error("Escribe un nombre");
            axios
                .post(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n1/", this.ubicacion_n1)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion-n1").modal("hide");
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_ubicacion_n1: function () {
            if(!this.ubicacion_n1.NOMBRE_UBICACION_N1) return toastr.error("Escribe un nombre");
            axios
                .put(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n1/", this.ubicacion_n1)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion-n1").modal("hide");
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        eliminar_ubicacion_n1: function (_id) {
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
                            .delete(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n1/?ubicacion_n1=" + _id)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success(response.data.message);
                                this.obtener_ubicaciones_n1_ubicaciones_n2();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },
        mover_ubicacion_n1: function (_pos, _id_ubicacion_n1) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n1/mover/?pos="+_pos+"&ubicacion_n1="+_id_ubicacion_n1)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        // UBICACIONES_N2
        show_modal_ubicacion_n2: function (_op, _id, _id_ubicacion_n1) {
           if (_op == "insertar") {
            this.ubicacion_n2 = {};
            this.ubicacion_n2.ID_UBICACION_N1 = _id_ubicacion_n1;
            $("#modal-nueva-ubicacion-n2-label").html("Agregar estado");
            this.ubicacion_n2_opcion_guardado = "insertar";
            }
            else if (_op == "editar") {
            $("#modal-nueva-ubicacion-n2-label").html("Editar estado");
            this.obtener_ubicacion_n2(_id);
            this.ubicacion_n2_opcion_guardado = "editar";
            }
            $("#modal-nueva-ubicacion-n2").modal("show");
        },
        obtener_ubicacion_n2: function (_id) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion__n2/?ubicacion_n2="+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.ubicacion_n2.ID = _id;
                    this.ubicacion_n2.NOMBRE_UBICACION_N2 = response.data.data.NOMBRE_UBICACION_N2;
                    this.ubicacion_n2.ID_UBICACION_N1  = response.data.data.ID_UBICACION_N1 ;;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_ubicacion_n2: function () {
            if (this.ubicacion_n2_opcion_guardado == "insertar") {
                this.insertar_ubicacion_n2();
            }
            else if (this.ubicacion_n2_opcion_guardado == "editar") {
                this.editar_ubicacion_n2();
            }
        },
        insertar_ubicacion_n2: function () {
            if(!this.ubicacion_n2.NOMBRE_UBICACION_N2) return toastr.error("Escribe un nombre");
            axios
                .post(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n2/", this.ubicacion_n2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion-n2").modal("hide");
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        editar_ubicacion_n2: function () {
            if(!this.ubicacion_n2.NOMBRE_UBICACION_N2) return toastr.error("Escribe un nombre");
            axios
                .put(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n2/", this.ubicacion_n2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    toastr.success(response.data.message);
                    $("#modal-nueva-ubicacion-n2").modal("hide");
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
            ;
        },
        eliminar_ubicacion_n2: function (_id) {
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
                            .delete(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n2/?ubicacion_n2=" + _id)
                            .then(response => {
                                if(response.data.response === "error") return toastr.error(response.data.message);
                                toastr.success(response.data.message);
                                this.obtener_ubicaciones_n1_ubicaciones_n2();
                            })
                            .catch(error => {
                                console.log(error);
                            });
                    }
                });
        },
        mover_ubicacion_n2: function (_pos, _id_ubicacion_n2) {
            axios
                .get(GLOBAL_APISERVER + "/private/directorio-maiz/ubicacion_n2/mover/?pos="+_pos+"&ubicacion_n2="+_id_ubicacion_n2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.obtener_ubicaciones_n1_ubicaciones_n2();
                })
                .catch(error => {
                    console.log(error);
                });
        }
    },
});