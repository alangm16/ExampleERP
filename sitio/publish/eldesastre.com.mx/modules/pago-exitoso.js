axios.defaults.headers.common['token'] = global_token; // for all requests

let appPagoExitoso = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_orden: null,
        id_user: GLOBAL_ID,
        uuid: null,
        productos_carrito: [],
        info_comprador: [],
        direccion_comprador: [],
        subtotal: 0,
        costo_envio: 0,
        total: 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        await this.obtener_id_orden();
        //await this.get_carrito_completo();
    },
    methods:
    {
        global_numero_a_moneda_mxn: function(_valor_numerico)
        {
            return global_numero_a_moneda_mxn(_valor_numerico);
        },
        get_carrito_completo: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/pedido/carrito_completo/?id_usuario=${this.id_user}&id_orden=${this.id_orden}&uuid=${this.uuid}`);
			if(response.data.response === 'success')
            {
                this.productos_carrito = response.data.data.INFO_CARRITO;
                this.info_comprador = response.data.data.INFO_COMPRADOR;
                this.direccion_comprador = response.data.data.INFO_DIRECCION;
                this.subtotal = response.data.data.SUBTOTAL;
                this.costo_envio = parseFloat(response.data.data.COSTO_ENVIO);
                this.total = parseFloat(this.subtotal) + parseFloat(this.costo_envio);
            }
            else
            {
                global_crear_swalfire_sin_accion('Error', 'No se pudo obtener el carrito.', 'error', 'Aceptar');
            }
        },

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

        formatear_fecha: function(fecha)
        {
            const date = new Date(fecha);
            const options = {
                year: 'numeric',
                month: 'numeric',
                day: 'numeric',
            };
            const fecha_Formateada = date.toLocaleDateString('es-MX', options);
            return fecha_Formateada;
        }
    }
})