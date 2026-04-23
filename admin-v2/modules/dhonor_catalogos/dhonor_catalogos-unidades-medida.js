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
            $("#modal-titulo").html('Nueva unidad de medida');
            $("#vue-modal-insertar-editar").modal('show');
        },

        buscar_unidades_medida: function () {
            app.pagina_actual = 1;
            app.get_all_unidades_medida();
        },

        limpiar_busqueda: function () {
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_unidades_medida();
        }
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        opcion: "",
        ID_UNIDAD_MEDIDA: null,
        NOMBRE: '',
        ABREVIATURA: '',
        PERMITE_DECIMALES: 1
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID_UNIDAD_MEDIDA = null;
            this.NOMBRE = '';
            this.ABREVIATURA = '';
            this.PERMITE_DECIMALES = 1;
        },

        guardar: async function(){
            if(!this.NOMBRE || !this.ABREVIATURA)
            {
                toastr.error('Por favor completa todos los campos obligatorios');
                return;
            }

            let send_data = {
                ID_UNIDAD_MEDIDA: this.ID_UNIDAD_MEDIDA,
                NOMBRE: this.NOMBRE,
                ABREVIATURA: this.ABREVIATURA,
                PERMITE_DECIMALES: parseInt(this.PERMITE_DECIMALES)
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando unidad de medida...");

            let response;
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/catalogos/unidades_medida/insert_unidad_medida/', send_data);
            }
            else if(this.opcion == "editar")
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/catalogos/unidades_medida/update_unidad_medida/', send_data);
            }

            if(response.data.response == "success")
            {
                toastr.success(response.data.title);
                $("#vue-modal-insertar-editar").modal('hide');
                app.get_all_unidades_medida();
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
        unidades_medida: [],
        total_de_resultados: 0,
        cantidades_registros: [5, 10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1,
        total_de_paginas: 1
    },

    mounted: async function()
    {
        await this.get_all_unidades_medida();
    },

    methods:
    {
        get_all_unidades_medida: async function()
        {
            let cantidad = this.cantidad_registros_elegida;
            let busqueda = appSearch.busqueda;
            let pagina = this.pagina_actual;
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando unidades de medida...");
            
            let url = GLOBAL_APISERVER + `/private/dhonor/catalogos/unidades_medida/?cantidad=${cantidad}&pagina=${pagina}`;
            if(busqueda && busqueda.trim() !== '') {
                url += `&busqueda=${encodeURIComponent(busqueda.trim())}`;
            }
            
            let response = await axios.get(url);
            
            if(response.data.response == "success")
            {
                this.unidades_medida = response.data.data;
                this.total_de_resultados = response.data.total_registros || this.unidades_medida.length;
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
            this.get_all_unidades_medida();
        },

        ir_pagina_anterior: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual--;
                this.get_all_unidades_medida();
            }
        },

        ir_pagina_siguiente: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual++;
                this.get_all_unidades_medida();
            }
        },

        ir_primera_pagina: function () {
            if (this.pagina_actual > 1) {
                this.pagina_actual = 1;
                this.get_all_unidades_medida();
            }
        },

        ir_ultima_pagina: function () {
            if (this.pagina_actual < this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas;
                this.get_all_unidades_medida();
            }
        },

        show_modal_editar: async function(id_unidad_medida)
        {
            appModal.opcion = "editar";
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando unidad de medida...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/catalogos/unidades_medida/get_unidad_medida/?id=${id_unidad_medida}`);
            
            if(response.data.response == "success")
            {
                let unidad_medida = response.data.data;
                appModal.ID_UNIDAD_MEDIDA = unidad_medida.ID_UNIDAD_MEDIDA;
                appModal.NOMBRE = unidad_medida.NOMBRE;
                appModal.ABREVIATURA = unidad_medida.ABREVIATURA;
                appModal.PERMITE_DECIMALES = unidad_medida.PERMITE_DECIMALES;
                $("#modal-titulo").html('Editar unidad de medida');
                $("#vue-modal-insertar-editar").modal('show');
            }
            else
            {
                toastr.error(response.data.title);
            }
            desbloquear_elemento();
        },

        eliminar_registro: function(id_unidad_medida)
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
                    bloquear_elemento('body', '#000000', 0.2, null, "Eliminando unidad de medida...");
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/dhonor/catalogos/unidades_medida/delete_unidad_medida/?id=' + id_unidad_medida);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title);
                        await this.get_all_unidades_medida();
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
