axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue({
    el: "#vue-content",
    data: {
        id_corte_masivo: 8,
        //relacionados al corte masivo
        detalles_corte:[],
        detalles_items_corte:[],
        detalles_ingresos_corte:[],

        //relacionados a cada ingreso
        detalles_items_ingreso:[],

        active_tab: 'detalles',
    },
    mounted: function () {
        this.$nextTick(function () {
            this.id_corte_masivo = parseInt(global_id_corte_masivo);
            this.get_all_detalles_corte();
        });
    },
    methods: {
        get_all_detalles_corte:async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cobro_masivo/detalle/?cobro=' + this.id_corte_masivo);
            this.detalles_corte = response.data.data.detalles_cobro_masivo[0];
            this.detalles_items_corte = response.data.data.detalles_items;
            this.detalles_ingresos_corte = response.data.data.detalles_ingresos;
        },
        mostrar_modulo: function(_modulo_id) 
        {
            this.active_tab = _modulo_id;
        },
        mostrar_modal_detalles_item:function(_ingreso)
        {
            const items_filtrados = this.detalles_items_corte.filter(item => item.ID_INGRESO === _ingreso.ID_INGRESO);
            this.detalles_items_ingreso = items_filtrados;
            $("#modal-informacion-item ").modal("show");
        }
    }
});
