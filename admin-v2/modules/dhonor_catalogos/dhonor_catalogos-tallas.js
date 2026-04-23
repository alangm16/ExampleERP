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
            $("#modal-titulo").html('Nueva talla');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_tallas: function () {
            app.pagina_actual = 1;
            app.get_all_tallas();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_tallas();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID_TALLA: null,
        NOMBRE_TALLA: '',
        DESCRIPCION: '',
        TIPO_TALLA: '',
        ORDEN_MOSTRAR: null
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID_TALLA = null;
            this.NOMBRE_TALLA = '';
            this.DESCRIPCION = '';
            this.TIPO_TALLA = '';
            this.ORDEN_MOSTRAR = null;
        },

        guardar: async function(){
            if(!this.NOMBRE_TALLA)
            {
                toastr.error('Por favor completa el nombre de la talla');
                return;
            }

            let send_data = {
                ID_TALLA: this.ID_TALLA,
                NOMBRE_TALLA: this.NOMBRE_TALLA,
                DESCRIPCION: this.DESCRIPCION || null,
                TIPO_TALLA: this.TIPO_TALLA || null,
                ORDEN_MOSTRAR: this.ORDEN_MOSTRAR || null
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando talla...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/catalogos/tallas/insert_talla/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/catalogos/tallas/update_talla/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_tallas();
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
        tallas: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_tallas();
    },

    methods:
    {
        get_all_tallas: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando tallas...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/catalogos/tallas/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.tallas = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.tallas.length;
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
            this.get_all_tallas();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_tallas();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_tallas();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_tallas();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_tallas();
            }
        },

        show_modal_editar: async function(id_talla)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando talla...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/catalogos/tallas/get_talla/?id=${id_talla}`);
            
            if(response.data.response == "success")
            {
                let talla = response.data.data;
                appModal.ID_TALLA = talla.ID_TALLA;
                appModal.NOMBRE_TALLA = talla.NOMBRE_TALLA;
                appModal.DESCRIPCION = talla.DESCRIPCION || '';
                appModal.TIPO_TALLA = talla.TIPO_TALLA || '';
                appModal.ORDEN_MOSTRAR = talla.ORDEN_MOSTRAR;
                $("#modal-titulo").html('Editar talla');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_talla)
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
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando talla...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/catalogos/tallas/delete_talla/?id=' + id_talla);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_tallas();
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
