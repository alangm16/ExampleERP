axios.defaults.headers.common['token'] = global_token; // for all requests


var payment_success = new Vue({
    el: '#vue-content',
    data:
    {
        orderId: null,
        userId: GLOBAL_ID,
        items_carrito: [],
        informacion_cliente: [],
        direccion_cliente: [],
        subtotal: 0,
        descuento: 0,
        cupon_info: null,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        costo_envio: 0,
        total: 0,
        tarjetas_regalo_info: null,
    },
    mounted: async function()
    {
        this.obtener_id_orden();
        await this.verificar_estatus_y_redirigir();
        await this.get_carrito_completo();
    },
    methods:
    {
        get_carrito_completo: async function()
        {
            let url_carrito = `${global_apiserver}/public/nodum/pedido/carrito_completo/?id_orden=${this.orderId}`;
            if(this.userId && this.userId !== '0' && this.userId !== 'null')
            {
                url_carrito += `&id_usuario=${this.userId}`;
            }
            if(this.uuid)
            {
                url_carrito += `&uuid=${this.uuid}`;
            }
            
            const response = await axios.get(url_carrito);

            if(response.data.response === 'success')
            {
                this.items_carrito = response.data.data.INFO_CARRITO;
                this.informacion_cliente = response.data.data.INFO_COMPRADOR;
                this.direccion_cliente = response.data.data.INFO_DIRECCION;
                this.costo_envio = parseFloat(response.data.data.COSTO_ENVIO_ORIGINAL || response.data.data.COSTO_ENVIO || 0);
                this.subtotal = parseFloat(response.data.data.SUBTOTAL);
                this.descuento = parseFloat(response.data.data.DESCUENTO || 0);
                this.cupon_info = response.data.data.CUPON_INFO;
                this.tarjetas_regalo_info = response.data.data.TARJETAS_REGALO_INFO;
                
                // Calcular total: subtotal - descuento + envío original
                this.total = this.subtotal - this.descuento + this.costo_envio;
                
                localStorage.removeItem("UUID_USER_NOT_LOGGED_IN");
                localStorage.removeItem('maurten-cupon-info');
            }
            else
            {
                window.location.replace('./inicio');
            }
        },

        obtener_id_orden: function()
        {
            const url_params = new URLSearchParams(window.location.search);
            let orden = url_params.get('orden');
            let id_usuario_url = url_params.get('id_usuario');
            let uuid_url = url_params.get('uuid');
            
            this.orderId = orden;
            
            if(id_usuario_url && id_usuario_url !== '0' && id_usuario_url !== 'null')
            {
                this.userId = id_usuario_url;
            }
            
            if(uuid_url)
            {
                this.uuid = uuid_url;
            }
            
            if(!orden || orden === 'null')
            {
                window.location.replace('./inicio');
            }
        },

        verificar_estatus_y_redirigir: async function()
        {
            if(!this.orderId)
            {
                return;
            }

            try
            {
                const response = await axios.get(`${global_apiserver}/public/nodum/pedido/get_estatus/?id_orden=${this.orderId}`);
                
                if(response.data.response === 'success' && response.data.data && response.data.data.ESTATUS)
                {
                    const estatus = response.data.data.ESTATUS;
                    const url_params = new URLSearchParams(window.location.search);
                    const uuid = url_params.get('uuid');
                    const id = url_params.get('id');
                    
                    if(estatus === 'PREPARANDO' || estatus === 'ENVIADO' || estatus === 'ENTREGADO')
                    {
                        return;
                    }
                    else if(estatus === 'CANCELADO')
                    {
                        window.location.href = `./payment-rejected?orden=${this.orderId}&uuid=${uuid || ''}&id=${id || ''}`;
                        return;
                    }
                    else if(estatus === 'BORRADOR' || estatus === 'PENDIENTE')
                    {
                        window.location.href = `./payment-pending?orden=${this.orderId}&uuid=${uuid || ''}&id=${id || ''}`;
                        return;
                    }
                    else
                    {
                        window.location.href = `./payment?orden=${this.orderId}&uuid=${uuid || ''}&metodo=card`;
                        return;
                    }
                }
            }
            catch(error)
            {
            }
        },

        formatear_fecha: function(fecha)
        {
            const date = new Date(fecha);
            const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
            return date.toLocaleDateString('es-MX', options);
        },
        formatear_total:
        function(total)
        {
            return new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
                }).format(total);
        }
    }
});