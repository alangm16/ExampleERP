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
            $("#modal-titulo").html('Nuevo proveedor');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_proveedores: function () {
            app.pagina_actual = 1;
            app.get_all_proveedores();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_proveedores();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID_PROVEEDOR: null,
        NOMBRE_COMERCIAL: '',
        RAZON_SOCIAL: '',
        RFC: '',
        TELEFONO: '',
        EMAIL: '',
        DIRECCION: '',
        CONTACTO_PRINCIPAL: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID_PROVEEDOR = null;
            this.NOMBRE_COMERCIAL = '';
            this.RAZON_SOCIAL = '';
            this.RFC = '';
            this.TELEFONO = '';
            this.EMAIL = '';
            this.DIRECCION = '';
            this.CONTACTO_PRINCIPAL = '';
        },

        guardar: async function(){
            if(!this.NOMBRE_COMERCIAL)
            {
                toastr.error('Por favor completa el nombre comercial del proveedor');
                return;
            }

            let send_data = {
                ID_PROVEEDOR: this.ID_PROVEEDOR,
                NOMBRE_COMERCIAL: this.NOMBRE_COMERCIAL,
                RAZON_SOCIAL: this.RAZON_SOCIAL || null,
                RFC: this.RFC || null,
                TELEFONO: this.TELEFONO || null,
                EMAIL: this.EMAIL || null,
                DIRECCION: this.DIRECCION || null,
                CONTACTO_PRINCIPAL: this.CONTACTO_PRINCIPAL || null
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando proveedor...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/compras/proveedores/insert_proveedor/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/compras/proveedores/update_proveedor/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_proveedores();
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
        proveedores: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_proveedores();
    },

    methods:
    {
        get_all_proveedores: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando proveedores...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/compras/proveedores/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.proveedores = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.proveedores.length;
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
            this.get_all_proveedores();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_proveedores();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_proveedores();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_proveedores();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_proveedores();
            }
        },

        show_modal_editar: async function(id_proveedor)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando proveedor...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/compras/proveedores/get_proveedor/?id=${id_proveedor}`);
            
            if(response.data.response == "success")
            {
                let proveedor = response.data.data;
                appModal.ID_PROVEEDOR = proveedor.ID_PROVEEDOR;
                appModal.NOMBRE_COMERCIAL = proveedor.NOMBRE_COMERCIAL;
                appModal.RAZON_SOCIAL = proveedor.RAZON_SOCIAL || '';
                appModal.RFC = proveedor.RFC || '';
                appModal.TELEFONO = proveedor.TELEFONO || '';
                appModal.EMAIL = proveedor.EMAIL || '';
                appModal.DIRECCION = proveedor.DIRECCION || '';
                appModal.CONTACTO_PRINCIPAL = proveedor.CONTACTO_PRINCIPAL || '';
                $("#modal-titulo").html('Editar proveedor');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_proveedor)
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
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando proveedor...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/compras/proveedores/delete_proveedor/?id=' + id_proveedor);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_proveedores();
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
