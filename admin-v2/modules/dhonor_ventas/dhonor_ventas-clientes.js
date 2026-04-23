axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-app',
    data: 
    {
        busqueda: "",
        total_de_resultados: 0
    },
    mounted: function () 
    {
    },
    methods: 
    {
        show_modal_insertar: function () 
        {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";
            $("#modal-titulo").html('Nuevo cliente');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_clientes: function () 
        {
            app.pagina_actual = 1;
            app.get_all_clientes();
        },

        limpiar_busqueda: function () 
        {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_clientes();
        }
    }
});

var appModal = new Vue(
{
    el: '#vue-modal-insertar-editar',
    data: 
    {
        opcion: "",
        ID_CLIENTE: null,
        FOLIO_CLIENTE: '',
        NOMBRE_CLIENTE: '',
        NOMBRE_CONTACTO: '',
        TELEFONO_PRINCIPAL: '',
        TELEFONO_SECUNDARIO: '',
        EMAIL: '',
        DIRECCION: '',
        FECHA_EVENTO: '',
        TIPO_EVENTO: '',
        OBSERVACIONES: ''
    },
    mounted: function () 
    {
    },
    methods: 
    {
        limpiar_campos: function () 
        {
            this.ID_CLIENTE = null;
            this.FOLIO_CLIENTE = '';
            this.NOMBRE_CLIENTE = '';
            this.NOMBRE_CONTACTO = '';
            this.TELEFONO_PRINCIPAL = '';
            this.TELEFONO_SECUNDARIO = '';
            this.EMAIL = '';
            this.DIRECCION = '';
            this.FECHA_EVENTO = '';
            this.TIPO_EVENTO = '';
            this.OBSERVACIONES = '';
        },

        guardar: async function()
        {
            if(!this.FOLIO_CLIENTE)
            {
                toastr.error('Por favor completa el folio del cliente');
                return;
            }

            if(!this.NOMBRE_CLIENTE)
            {
                toastr.error('Por favor completa el nombre del cliente');
                return;
            }

            if(this.FOLIO_CLIENTE.length > 5)
            {
                toastr.error('El folio del cliente no puede tener más de 5 caracteres');
                return;
            }

            let send_data = 
            {
                ID_CLIENTE: this.ID_CLIENTE,
                FOLIO_CLIENTE: this.FOLIO_CLIENTE.toUpperCase(),
                NOMBRE_CLIENTE: this.NOMBRE_CLIENTE,
                NOMBRE_CONTACTO: this.NOMBRE_CONTACTO || null,
                TELEFONO_PRINCIPAL: this.TELEFONO_PRINCIPAL || null,
                TELEFONO_SECUNDARIO: this.TELEFONO_SECUNDARIO || null,
                EMAIL: this.EMAIL || null,
                DIRECCION: this.DIRECCION || null,
                FECHA_EVENTO: this.FECHA_EVENTO || null,
                TIPO_EVENTO: this.TIPO_EVENTO || null,
                OBSERVACIONES: this.OBSERVACIONES || null
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando cliente...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/insert_cliente/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/update_cliente/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_clientes();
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
        clientes: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_clientes();
    },

    methods:
    {
        get_all_clientes: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando clientes...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/ventas/clientes/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') 
            {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.clientes = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.clientes.length;
                this.total_de_paginas = response.data.total_paginas || 1;
                appSearch.total_de_resultados = this.total_de_resultados;
            }
            else
            {
                console.error('Error en la respuesta:', response.data);
            }
            desbloquear_elemento();
        },

        cambiar_cantidad_registros: function () 
        {
            this.pagina_actual = 1;
            this.get_all_clientes();
        },

        ir_pagina_anterior: function ()
        {
            if (this.pagina_actual > 1) 
            {
                this.pagina_actual--;
                this.get_all_clientes();
            }
        },

        ir_pagina_siguiente: function () 
        {
            if (this.pagina_actual < this.total_de_paginas) 
            {
                this.pagina_actual++;
                this.get_all_clientes();
            }
        },

        ir_primera_pagina: function () 
        {
            if (this.pagina_actual > 1) 
            {
                this.pagina_actual = 1;
                this.get_all_clientes();
            }
        },

        ir_ultima_pagina: function () 
        {
            if (this.pagina_actual < this.total_de_paginas) 
            {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_clientes();
            }
        },

        show_modal_editar: async function(id_cliente)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando cliente...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/clientes/get_cliente/?id=${id_cliente}`);
            
            if(response.data.response == "success")
            {
                let cliente = response.data.data;
                appModal.ID_CLIENTE = cliente.ID_CLIENTE;
                appModal.FOLIO_CLIENTE = cliente.FOLIO_CLIENTA;
                appModal.NOMBRE_CLIENTE = cliente.NOMBRE_CLIENTE;
                appModal.NOMBRE_CONTACTO = cliente.NOMBRE_CONTACTO || '';
                appModal.TELEFONO_PRINCIPAL = cliente.TELEFONO_PRINCIPAL || '';
                appModal.TELEFONO_SECUNDARIO = cliente.TELEFONO_SECUNDARIO || '';
                appModal.EMAIL = cliente.EMAIL || '';
                appModal.DIRECCION = cliente.DIRECCION || '';
                appModal.FECHA_EVENTO = cliente.FECHA_EVENTO || '';
                appModal.TIPO_EVENTO = cliente.TIPO_EVENTO || '';
                appModal.OBSERVACIONES = cliente.OBSERVACIONES || '';
                $("#modal-titulo").html('Editar cliente');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_cliente)
        {
            Swal.fire(
            {
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => 
            {
                if (result.isConfirmed) 
                {
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando cliente...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/delete_cliente/?id=' + id_cliente);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_clientes();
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
