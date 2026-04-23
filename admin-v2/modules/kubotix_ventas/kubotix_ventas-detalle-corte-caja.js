axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_corte: 0,
        detalle_cargado: 0,
        numero_ventas: 0
    },
    mounted: function () {
        this.id_corte = parseInt(global_id_corte);
    },
    methods: {

    }
});

var app = new Vue({
    el: "#vue-content",
    data:{

        id_corte: null,
        corte: [],
        tickets: [],
        active_tab: 'detalles',

        total_de_registros: 0,
        total_de_paginas: 1,

        pagina_actual: 1,
    },
    mounted:function(){
        this.$nextTick(function () {
            this.id_corte = parseInt(global_id_corte);
            this.get_corte();
        });
    },
    methods: 
    {
        formatear_a_moneda: function(_valor_numerico){
            return global_numero_a_moneda_mxn(_valor_numerico)
        },

        mostrar: function(tab_id) {
            this.active_tab = tab_id;
        },

        get_corte: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/corte_caja/?id=' + this.id_corte);

            if (response.data.response == "success") 
            {
                this.corte = response.data.data.DETALLES_CORTE[0];
                this.tickets = response.data.data.TICKETS;
                this.total_de_registros = parseInt(response.data.total);
                appSearch.numero_ventas = this.total_de_registros;
            } 
            else 
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-corte-caja");
            }
        },

        ver_detalle_ticket: function(_productos)
        {
            appModalDetalleTicket.productos = _productos;
            appModalDetalleTicket.$nextTick(function () {
                $("#vue-modal_detalle_ticket").modal('show');
            });
        }
    }
});


var appModalDetalleTicket = new Vue({
    el: '#vue-modal_detalle_ticket',
    data: {
        productos: []
    },
    mounted: function () {
    },
    methods: {
        ruta_a_imagen(_nombre_imagen) {
            return `${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${_nombre_imagen}`;
        },

        formatear_a_moneda: function(_valor_numerico){
            return global_numero_a_moneda_mxn(_valor_numerico)
        },
    }
});