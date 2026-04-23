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
            $("#modal-titulo").html('Nuevo almacén');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_almacenes: function () {
            app.pagina_actual = 1;
            app.get_all_almacenes();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_almacenes();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID_ALMACEN: null,
        CODIGO_ALMACEN: '',
        NOMBRE: '',
        DESCRIPCION: '',
        UBICACION: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID_ALMACEN = null;
            this.CODIGO_ALMACEN = '';
            this.NOMBRE = '';
            this.DESCRIPCION = '';
            this.UBICACION = '';
        },

        guardar: async function(){
            if(!this.CODIGO_ALMACEN || !this.NOMBRE)
            {
                toastr.error('Por favor completa el código y nombre del almacén');
                return;
            }

            let send_data = {
                ID_ALMACEN: this.ID_ALMACEN,
                CODIGO_ALMACEN: this.CODIGO_ALMACEN,
                NOMBRE: this.NOMBRE,
                DESCRIPCION: this.DESCRIPCION || null,
                UBICACION: this.UBICACION || null
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando almacén...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/insert_almacen/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/update_almacen/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_almacenes();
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
        almacenes: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_almacenes();
    },

    methods:
    {
        get_all_almacenes: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando almacenes...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/inventario/almacenes/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.almacenes = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.almacenes.length;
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
            this.get_all_almacenes();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_almacenes();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_almacenes();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_almacenes();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_almacenes();
            }
        },

        show_modal_editar: async function(id_almacen)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando almacén...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/inventario/almacenes/get_almacen/?id=${id_almacen}`);
            
            if(response.data.response == "success")
            {
                let almacen = response.data.data;
                appModal.ID_ALMACEN = almacen.ID_ALMACEN;
                appModal.CODIGO_ALMACEN = almacen.CODIGO_ALMACEN;
                appModal.NOMBRE = almacen.NOMBRE;
                appModal.DESCRIPCION = almacen.DESCRIPCION || '';
                appModal.UBICACION = almacen.UBICACION || '';
                $("#modal-titulo").html('Editar almacén');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_almacen)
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
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando almacén...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/delete_almacen/?id=' + id_almacen);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_almacenes();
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
