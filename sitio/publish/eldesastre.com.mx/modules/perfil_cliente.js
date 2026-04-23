axios.defaults.headers.common['token'] = global_token; // for all requests

var appSearch = new Vue({
    el: '#vue-navbar',
    data: {
        nombre_usuario: "",
    },
    mounted: function ()
    {
        this.get_detalles_usuario();
    },
    methods: {
        get_detalles_usuario: async function()
        {
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data.response == "success")
            {
                this.nombre_usuario = response.data.data.NOMBRE;
            }
        }
    }
});


var appPedidos = new Vue({
    el: '#vue-content',
    data: {
        //Control de paginación
        cantidades_registros: [1, 5, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
        cantidad_registros: 0,
        pedidos: []
    },
    mounted: async function ()
    {
        await this.get_pedidos();
        await this.filtrar_pedidos();
    },
    methods: {
        get_pedidos: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/pedidos?id_usuario='+GLOBAL_ID +'&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = response.data.NUM_PEDIDOS
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_pedidos: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/pedidos?id_usuario='+GLOBAL_ID +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            if(response.data.response == "success")
            {
                this.pedidos = response.data.data;
                this.cantidad_registros = this.pedidos.length;
            }
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_pedidos();
        },
        cambiar_cantidad_registros: async function()
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_pedidos();
            //desbloquear_elemento('body');
        },
        mover_pagina: async function(_p)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_pedidos();
            //desbloquear_elemento('body');
        },
        show_modal_pedido: async function (_id)
        {
            appModalVerPedido.id_pedido = _id;
            await appModalVerPedido.get_info_pedido();
        },
    }
});

var appModalVerPedido = new Vue({
    el: '#modalverpedido',
    data: {
        id_pedido: "",
        pedido_productos: [],
        pedido_detalle: []
        
    },
    mounted: function ()
    {
        
    },
    methods: {
        global_numero_a_moneda_mxn: function(_valor_numerico)
        {
            return global_numero_a_moneda_mxn(_valor_numerico);
        },
        get_info_pedido: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/ventas/info/pedidos/?id_pedido=' + this.id_pedido);
            if(response.data.response == "success")
            {
                this.pedido_productos = response.data.data.PRODUCTOS;
                this.pedido_detalle = response.data.data.DETALLE;
                global_mostrar_modal('modalverpedido');
            }
            else if(response.data.response == "error") {
                Swal.fire({
                    title: "Advertencia",
                    html: "No se encontraron detalles del pedido. Por favor, verifique los filtros.",
                    icon: 'warning',
                    timer: 3000, 
                    showConfirmButton: false, 
                    timerProgressBar: true 
                });
            }
        }
    }
});