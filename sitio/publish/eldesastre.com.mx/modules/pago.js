axios.defaults.headers.common['token'] = global_token; // for all requests

let appPago = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_user: GLOBAL_ID || 0,
        id_orden: null,
    },
    mounted: async function()
    {
        this.obtener_id_orden();
    },
    methods:
    {
        obtener_id_orden: function()
        {
            const urlParams = new URLSearchParams(window.location.search);
            let orden = urlParams.get('orden');
            this.id_orden = orden;
			if(!orden || orden === 'null')
			{
				window.location.replace('./inicio');
			}
        },

        recuperar_carrito: async function()
        {
            bloquear_pagina("rgba(0, 0, 0, 0.0)", 0.2, "Recuperando carrito...");
			const response = await axios.post(`${global_apiserver}/public/nodum/pedido/recuperar_carrito/?id_usuario=${this.id_user}&id_orden=${this.id_orden}`);

			if(response.data.response === 'success')
			{
				global_crear_swalfire_redireccion_general('Éxito', 'Se ha recuperado el carrito.', 'success', 'Aceptar', './carrito', 3000);
			}
			else
			{
				global_crear_swalfire_sin_accion('Error', 'No se pudo recuperar el carrito.', 'error', 'Aceptar');
			}
            desboquear_pagina();
        },
    }
})