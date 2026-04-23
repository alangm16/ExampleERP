axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: "",
        clientes: []
    },
    methods:
    {
        ejecutar_busqueda: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_resultados();
            app.filtrar_clientes();
            desbloquear_elemento('body');
        },
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        clientes: [],
        total_de_registros: 0,
        total_de_paginas: null,
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,
        pagina_actual: 1
    },
    mounted: async function()
    {
        await this.get_total_resultados();
        await this.filtrar_clientes();
		// await this.get_all_clientes();
    },
    methods:
    {
        // get_all_clientes: async function()
        // {
        //     let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/clientes/prospectos/`);
        //     this.clientes = response.data.data;
        //     appSearch.total_de_resultados = response.data.total;
        // },

		get_total_resultados: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/clientes/prospectos/?busqueda=${appSearch.busqueda}`);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

		filtrar_clientes: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando clientes...");
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/clientes/prospectos/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
            this.clientes = response.data.data;
            desbloquear_elemento('body');
        },

        descargar_archivo: async function(id)
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Descargando archivo...");
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/clientes/permiso_cofepris/?id_usuario=` + id);

            if(response.data.response !== "success")
            {
                global_crear_swalfire_sin_accion('Error', response.data.message, response.data.response, "¡Entendido!");
                desbloquear_elemento('body');
            }
            else
            {
                let ruta_servidor = response.data.data;

                let url_descarga = GLOBAL_REPOSERVER+"/public/"+ruta_servidor;
                
                let nombre_archivo = response.data.data;
                let link = document.createElement('a');
                link.href = url_descarga;
                link.setAttribute('download', nombre_archivo);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                desbloquear_elemento('body');
            }
        },

        rechazar_registro: async function(id)
		{
            Swal.fire({
                title: '¿Estás seguro de que quieres rechazar a este cliente?',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Si, rechazar cliente',
                cancelButtonText: 'No, cancelar',
                icon: 'warning',
            }).then(async (result) => {
                if(result.isConfirmed)
				{
                    bloquear_elemento('body', '#000000', 0.2, null, "Rechazando cliente...");
                    try
					{
                        let response = await axios.put(`${GLOBAL_APISERVER}/private/nodum/clientes/rechazar_cliente/?id_usuario=` + id);
                        if(response.data.response === "success")
						{
                            global_crear_swalfire_sin_accion('Cliente rechazado', 'El cliente ha sido rechazado correctamente.', "success", "¡Entendido!");
                            await this.get_total_resultados();
                            await this.filtrar_clientes();
                        }
						else
						{
                            global_crear_swalfire_sin_accion('Error', response.data.message, response.data.response, "¡Entendido!");
                        }
                        setTimeout(() => {
                            Swal.close();
                        }, 1000);
                    }
					catch(error)
					{
                        global_crear_swalfire_sin_accion('Error', 'Hubo un problema en la solicitud.', "error", "¡Entendido!");
						window.location.reload();
                    }
                    desbloquear_elemento('body');
                }
            });
        },

		aprobar_registro: async function(id)
		{
			Swal.fire({
				title: '¿Estás seguro de que quieres aprobar a este cliente?',
				showDenyButton: true,
				showCancelButton: true,
				confirmButtonText: 'Si, aprobar cliente',
				cancelButtonText: 'No, cancelar',
				icon: 'warning',
			}).then(async (result) => {
				if(result.isConfirmed)
				{
					bloquear_elemento('body', '#000000', 0.2, null, "Aprobando cliente...");

                    let response = await axios.post(`${GLOBAL_APISERVER}/private/nodum/clientes/aprobar_cliente/?id_usuario=` + id);
                    if(response.data.response === "success")
                    {
                        global_crear_swalfire_sin_accion('Cliente aprobado', 'El cliente ha sido aprobado correctamente.', "success", "¡Entendido!");
                        desbloquear_elemento('body');
                        await this.get_total_resultados();
                        await this.filtrar_clientes();
                        setTimeout(() => {
                            Swal.close();
                        }, 1000);
                    }
                    else
                    {
                        desbloquear_elemento('body');
                        global_crear_swalfire_sin_accion('Error', response.data.message, response.data.response, "¡Entendido!").then(() => {
                            window.location.reload();
                        });
                    }
					desbloquear_elemento('body');
				}
			});
		},

		ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

		cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_clientes();
            desbloquear_elemento('body');
        },

		mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_clientes();
            desbloquear_elemento('body');
        }
    }
});