axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: 0,
    },
    methods: {
        ejecutar_busqueda: function () {
            app.pagina_actual = 1;
            app.get_etiquetas();
        },
        show_modal_insertar: function () {
            appModal.limpiar_modal();
            appModal.modal_titulo = "Agregar etiqueta";
            appModal.opcion = "insertar";
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        etiquetas: [],
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 25,
        pagina_actual: 1
    },
    mounted: function () {
        this.get_etiquetas();
    },
    methods: {
        get_etiquetas: async function () {
            let params = {
                pagina: this.pagina_actual,
                registros_pagina: this.cantidad_registros_elegida,
                busqueda: appSearch.busqueda
            };
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/etiquetas/', { params });
            this.etiquetas = response.data.data || [];
            this.total_de_registros = parseInt(response.data.total) || 0;
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },
        show_modal_editar: function (etiqueta) {
            appModal.ID = etiqueta.ID;
            appModal.NOMBRE_ETIQUETA = etiqueta.NOMBRE_ETIQUETA;
            appModal.DESCRIPCION = etiqueta.DESCRIPCION;
            appModal.modal_titulo = "Editar etiqueta";
            appModal.opcion = "editar";
            $("#vue-modal-insertar-editar").modal('show');
        },
        eliminar_etiqueta: function (id) {
            let th = this;
            Swal.fire({
                title: "¿Seguro que deseas eliminar esta etiqueta?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                cancelButtonColor: "#3085d6",
                confirmButtonColor: "#d33",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Eliminar"
            }).then(async function (result) {
                if (result.value) {
                    try {
                        let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/comercio/etiquetas/', { params: { id } });
                        if (response.data.response === "success") {
                            toastr.success("Etiqueta eliminada correctamente");
                            th.get_etiquetas();
                        } else {
                            toastr.error(response.data.data?.MENSAJE || "Error al eliminar");
                        }
                    } catch (e) {
                        toastr.error("Error en el servicio");
                    }
                }
            });
        },
        cambiar_cantidad_registros: function () {
            this.pagina_actual = 1;
            this.get_etiquetas();
        },
        mover_pagina: function (_p) {
            if (_p < 1 || _p > this.total_de_paginas) return;
            this.pagina_actual = _p;
            this.get_etiquetas();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        modal_titulo: "",
        opcion: "insertar",
        ID: "",
        NOMBRE_ETIQUETA: "",
        DESCRIPCION: ""
    },
    methods: {
        limpiar_modal: function () {
            this.ID = "";
            this.NOMBRE_ETIQUETA = "";
            this.DESCRIPCION = "";
        },
        guardar_etiqueta: async function () {
            if (!this.NOMBRE_ETIQUETA.trim()) {
                toastr.warning("El nombre de la etiqueta es obligatorio");
                return;
            }
            let data = {
                NOMBRE_ETIQUETA: this.NOMBRE_ETIQUETA,
                DESCRIPCION: this.DESCRIPCION
            };
            let url = GLOBAL_APISERVER + '/private/kubotix/comercio/etiquetas';
            let method = this.opcion === "editar" ? "put" : "post";
            if (this.opcion === "editar") data.ID = this.ID;

            try {
                let response = await axios[method](url, data);
                if (response.data.response === "success") {
                    toastr.success("Etiqueta guardada correctamente");
                    $("#vue-modal-insertar-editar").modal('hide');
                    app.get_etiquetas();
                } else {
                    toastr.error(response.data.data?.MENSAJE || "Error al guardar");
                }
            } catch (e) {
                toastr.error("Error en el servicio");
            }
        }
    }
});