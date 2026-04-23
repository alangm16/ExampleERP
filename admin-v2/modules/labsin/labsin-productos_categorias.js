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
        buscar_categorias: function() {
            app.pagina_actual = 1;
            app.get_all_categorias();
        },
        show_modal_insertar: function() {
            appModalCategoria.limpiar_campos();
            appModalCategoria.modo_edicion = false;
            $("#modal-titulo").text('Nueva categoría');
            $("#vue-modal-insertar-editar").modal('show');
        }
    }
});

// Instancia para la tabla/listado
var app = new Vue({
    el: '#vue-app',
    data: {
        categorias: [],
        pagina_actual: 1,
        registros_pagina: 50,
        total_registros: 0,
        total_paginas: 0
    },
    mounted: async function() {
        await this.get_all_categorias();
        this.initialize_tooltips();
    },
    methods: {
        get_all_categorias: async function() {
            const params = new URLSearchParams({
                pagina: this.pagina_actual,
                registros_pagina: this.registros_pagina,
                busqueda: appSubheader.busqueda
            });
            let response = await axios.get(GLOBAL_APISERVER + '/private/labsin/categorias_productos/obtener_categorias_productos/?' + params.toString());
            if(response.data.response == "success") {
                this.categorias = response.data.data;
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
            await this.get_all_categorias();
        },
        show_modal_editar: function(id_categoria) {
            const categoria = this.categorias.find(c => c.ID == id_categoria);
            if(categoria) {
                appModalCategoria.set_categoria(categoria);
                appModalCategoria.modo_edicion = true;
                $("#modal-titulo").text('Editar categoría');
                $("#vue-modal-insertar-editar").modal('show');
            }
        },
        eliminar_registro: function(id_categoria) {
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
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/labsin/categorias_productos/delete_categoria_producto/?id=${id_categoria}`);
                    if(response.data.response == "success") {
                        toastr.success(response.data.message);
                        await this.get_all_categorias();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            });
        }
    }
});

// Instancia para el modal
var appModalCategoria = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        obj_categoria: {
            ID: null,
            NOMBRE: '',
            CLAVE_INTERNA: '',
        },
        modo_edicion: false
    },
    methods: {
        limpiar_campos: function() {
            this.obj_categoria = {
                ID: null,
                NOMBRE: '',
                CLAVE_INTERNA: '',
            };
        },
        set_categoria: function(categoria) {
            this.obj_categoria = {
                ID: categoria.ID,
                NOMBRE: categoria.NOMBRE,
                CLAVE_INTERNA: categoria.CLAVE_INTERNA,
            };
        },
        validar_formulario: function() {
            if(!this.obj_categoria.NOMBRE.trim()) {
                toastr.error('El nombre es obligatorio');
                return false;
            }
            if(!this.obj_categoria.CLAVE_INTERNA.trim()) {
                toastr.error('La clave interna es obligatoria');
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
                    response = await axios.put(GLOBAL_APISERVER + '/private/labsin/categorias_productos/update_categoria_producto/', this.obj_categoria);
                } else {
                    response = await axios.post(GLOBAL_APISERVER + '/private/labsin/categorias_productos/insert_categoria_producto/', this.obj_categoria);
                }
                if(response.data.response == "success") {
                    toastr.success(response.data.message);
                    $("#vue-modal-insertar-editar").modal('hide');
                    await app.get_all_categorias();
                } else {
                    toastr.error(response.data.message);
                }
            } catch(error) {
                toastr.error('Error al guardar la categoría');
            }
        }
    }
});
