axios.defaults.headers.common['token'] = global_token; // for all requests

let appPagoExitoso = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_orden: null,
        id_user: GLOBAL_ID,
        productos_carrito: [],
        info_comprador: {},
        direccion_comprador: {},
        subtotal: 0,
        costoEnvio: 0,
    },
    mounted: async function()
    {
        this.obtener_id_orden();
        await this.get_carrito_completo();
    },
    methods:
    {
        get_carrito_completo: async function()
        {
            try
            {
                const response = await axios.get(`${global_apiserver}/public/nodum/pedido/carrito_completo/?id_usuario=${this.id_user}&id_orden=${this.id_orden}`, { withCredentials: true });

                if(response.data.response === 'success')
                {
                    this.productos_carrito = response.data.data.INFO_CARRITO;
                    this.info_comprador = response.data.data.INFO_COMPRADOR;
                    this.direccion_comprador = response.data.data.INFO_DIRECCION;
                    this.subtotal = response.data.data.SUBTOTAL;
                    this.costoEnvio = response.data.data.COSTO_ENVIO || 0;
                    // Limpiar carrito y cookies
                    document.cookie = `UUID_USER_NOT_LOGGED_IN=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                    document.cookie = `CARRITO_ID=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                }
                else
                {
                    global_crear_swalfire_sin_accion('Error', 'No se pudo obtener el carrito.', 'error', 'Aceptar');
                    window.location.replace('./inicio');
                }
            }
            catch (error)
            {
                console.error('Error al obtener el carrito completo:', error);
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
});