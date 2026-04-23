axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Instancia para el subheader
var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        busqueda: '',
        total_de_resultados: 0
    },
    methods: {
        buscar_caracteristicas: function() {
            app.pagina_actual = 1;
            app.get_all_caracteristicas();
        },
        show_modal_insertar: function() {
            appModalCaracteristica.limpiar_campos();
            appModalCaracteristica.modo_edicion = false;
            $("#modal-titulo").text('Nueva característica');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

// Instancia para la tabla/listado
var app = new Vue({
    el: '#vue-app',
    data: {
        caracteristicas: [],
        pagina_actual: 1,
        registros_pagina: 50,
        total_registros: 0,
        total_paginas: 0
    },
    mounted: async function() {
        await this.get_all_caracteristicas();
        this.initialize_tooltips();
    },
    methods: {
        get_all_caracteristicas: async function() {
            const params = new URLSearchParams({
                pagina: this.pagina_actual,
                registros_pagina: this.registros_pagina,
                busqueda: appSubheader.busqueda
            });
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/caracteristicas_productos/obtener_caracteristicas_productos/?' + params.toString());
            if(response.data.response == "success") {
                this.caracteristicas = response.data.data;
                this.total_registros = response.data.total_registros;
                this.total_paginas = response.data.total_paginas;
                appSubheader.total_de_resultados = this.total_registros;
            }
        },
        initialize_tooltips: function() {
            $('[data-toggle="tooltip"]').tooltip();
        },
        cambiar_pagina: async function(pagina) {
            if(pagina < 1 || pagina > this.total_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.get_all_caracteristicas();
        },
        show_modal_editar: function(id_caracteristica) {
            const caracteristica = this.caracteristicas.find(c => c.ID == id_caracteristica);
            if(caracteristica) {
                appModalCaracteristica.set_caracteristica(caracteristica);
                appModalCaracteristica.modo_edicion = true;
                $("#modal-titulo").text('Editar característica');
                $("#vue-modal-insertar-editar").modal('show');
            }
        },
        eliminar_registro: function(id_caracteristica) {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async (result) => {
                if(result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/caracteristicas_productos/delete_caracteristica_producto/?id=${id_caracteristica}`);
                    if(response.data.response == "success") {
                        toastr.success(response.data.message);
                        await this.get_all_caracteristicas();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    }
});

// Instancia para el modal
var appModalCaracteristica = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_caracteristica: {
            ID: null,
            CARACTERISTICA: '',
            DESCRIPCION: '',
            ARCHIVADO: 0 // Keep ARCHIVADO for backend
        },
        modo_edicion: false
    },
    methods: {
        limpiar_campos: function() {
            this.obj_caracteristica = {
                ID: null,
                CARACTERISTICA: '',
                DESCRIPCION: '',
                ARCHIVADO: 0
            };
        },
        set_caracteristica: function(caracteristica) {
            this.obj_caracteristica = {
                ID: caracteristica.ID,
                CARACTERISTICA: caracteristica.CARACTERISTICA,
                DESCRIPCION: caracteristica.DESCRIPCION,
                ARCHIVADO: caracteristica.ARCHIVADO
            };
        },
        validar_formulario: function() {
            if(!this.obj_caracteristica.CARACTERISTICA.trim()) {
                toastr.error('La característica es obligatoria');
                return false;
            }
            return true;
        },
        guardar: async function() {
            if(!this.validar_formulario()) {
                return;
            }
            try {
                let response;
                if(this.modo_edicion) {
                    response = await axios.put(GLOBAL_APISERVER + '/private/labsin/caracteristicas_productos/update_caracteristica_producto/', this.obj_caracteristica);
                } else {
                    response = await axios.post(GLOBAL_APISERVER + '/private/labsin/caracteristicas_productos/insert_caracteristica_producto/', this.obj_caracteristica);
                }
                if(response.data.response == "success") {
                    toastr.success(response.data.message);
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_all_caracteristicas();
                } else {
                    toastr.error(response.data.message);
                }
            } catch(error) {
                toastr.error('Error al guardar la característica');
            }
        }
    }
});
