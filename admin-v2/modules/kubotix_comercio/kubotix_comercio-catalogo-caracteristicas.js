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
            $("#modal-titulo").html('Nueva característica');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_caracteristicas: function () {
            app.pagina_actual = 1;
            app.get_all_caracteristicas();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_caracteristicas();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID: null,
        TIPO_MODULO: '',
        NOMBRE: '',
        DESCRIPCION: '',
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID = null;
            this.TIPO_MODULO = 'Clientes';
            this.NOMBRE = '';
            this.DESCRIPCION = '';
        },

        guardar: async function(){
            if(!this.NOMBRE || !this.TIPO_MODULO)
            {
                toastr.error('Por favor completa todos los campos obligatorios');
                return;
            }

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando característica...");

            let response;
            if(this.opcion == "insertar")
            {
                let send_data = {
                    NOMBRE: this.NOMBRE,
                    DESCRIPCION: this.DESCRIPCION,
                    TIPO_MODULO: this.TIPO_MODULO
                };
                response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_caracteristicas/insert_caracteristica/', send_data);
            }
            else if(this.opcion == "editar")
            {
                let send_data = {
                    ID: this.ID,
                    NOMBRE: this.NOMBRE,
                    DESCRIPCION: this.DESCRIPCION,
                    TIPO_MODULO: this.TIPO_MODULO
                };
                response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_caracteristicas/update_caracteristica/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_caracteristicas();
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
        caracteristicas: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_caracteristicas();
    },

    methods:
    {
        get_all_caracteristicas: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando características...");
            
            let url = GLOBAL_APISERVER + `/private/kubotix/comercio/catalogo_caracteristicas/obtener_caracteristicas/?pagina=${pagina}&registros_pagina=${cantidad}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.caracteristicas = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.caracteristicas.length;
                this.total_de_paginas = response.data.total_paginas || 1;
                appSearch.total_de_resultados = this.total_de_resultados;
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        cambiar_cantidad_registros: function () {
            this.pagina_actual = 1;
            this.get_all_caracteristicas();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_caracteristicas();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_caracteristicas();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_caracteristicas();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_caracteristicas();
            }
        },

        show_modal_editar: async function(id)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando característica...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/catalogo_caracteristicas/get_caracteristica/?id=${id}`);
            
            if(response.data.response == "success")
            {
                let caracteristica = response.data.data;
                appModal.ID = caracteristica.ID;
                appModal.TIPO_MODULO = 'Clientes';
                appModal.NOMBRE = caracteristica.NOMBRE;
                appModal.DESCRIPCION = caracteristica.DESCRIPCION;
                $("#modal-titulo").html('Editar característica');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id)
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
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando característica...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_caracteristicas/delete_caracteristica/?id=' + id);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_caracteristicas();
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
