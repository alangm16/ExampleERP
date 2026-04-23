axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-app',
    data: {
        busqueda: "",
        total_de_resultados: 0
    },
    mounted: function () {
    },
    methods: {
        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Nueva categoría');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_categorias: function () {
            app.pagina_actual = 1;
            app.get_all_categorias();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_categorias();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID_CATEGORIA: null,
        NOMBRE_CATEGORIA: '',
        DESCRIPCION_CATEGORIA: '',
        ORDEN_CATEGORIA: null
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID_CATEGORIA = null;
            this.NOMBRE_CATEGORIA = '';
            this.DESCRIPCION_CATEGORIA = '';
            this.ORDEN_CATEGORIA = null;
        },

        guardar: async function(){
            if(!this.NOMBRE_CATEGORIA || !this.ORDEN_CATEGORIA)
            {
                toastr.error('Por favor completa todos los campos obligatorios');
                return;
            }

            let send_data = {
                ID_CATEGORIA: this.ID_CATEGORIA,
                NOMBRE_CATEGORIA: this.NOMBRE_CATEGORIA,
                DESCRIPCION_CATEGORIA: this.DESCRIPCION_CATEGORIA,
                ORDEN_CATEGORIA: this.ORDEN_CATEGORIA
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando categoría...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/catalogos/categorias/insert_categoria/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/catalogos/categorias/update_categoria/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_categorias();
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        }
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categorias: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_categorias();
    },

    methods:
    {
        get_all_categorias: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando categorías...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/catalogos/categorias/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.categorias = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.categorias.length;
                this.total_de_paginas = response.data.total_paginas || 1;
                appSearch.total_de_resultados = this.total_de_resultados;
            }
            else
            {
                console.error('Error en la respuesta:', response.data);
            }
            desbloquear_elemento();
        },

        cambiar_cantidad_registros: function () {
            this.pagina_actual = 1;
            this.get_all_categorias();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_categorias();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_categorias();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_categorias();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_categorias();
            }
        },

        show_modal_editar: async function(id_categoria)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando categoría...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/catalogos/categorias/get_categoria/?id=${id_categoria}`);
            
            if(response.data.response == "success")
            {
                let categoria = response.data.data;
                appModal.ID_CATEGORIA = categoria.ID_CATEGORIA;
                appModal.NOMBRE_CATEGORIA = categoria.NOMBRE_CATEGORIA;
                appModal.DESCRIPCION_CATEGORIA = categoria.DESCRIPCION_CATEGORIA;
                appModal.ORDEN_CATEGORIA = categoria.ORDEN_CATEGORIA;
                $("#modal-titulo").html('Editar categoría');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_categoria)
        {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando categoría...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/catalogos/categorias/delete_categoria/?id=' + id_categoria);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_categorias();
                    }
                    else
                    {
                        toastr.error(response.data.title);
                    }
                    desbloquear_elemento();
                }
            });
        }
    }
});
