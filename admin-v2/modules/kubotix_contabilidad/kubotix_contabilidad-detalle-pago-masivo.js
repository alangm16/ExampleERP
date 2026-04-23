axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: "#vue-content",
    data:
    {
        id_corte_masivo: null,
        detalles_corte: [],
        detalles_items_corte: [],
        detalles_egresos_corte: [],
        detalles_items_egreso: [],
        active_tab: 'detalles',
    },
    mounted: function()
    {
        this.$nextTick(function()
        {
            this.id_corte_masivo = parseInt(global_id_corte_masivo);
            this.get_all_detalles_corte();
        });
    },
    methods:
    {
        get_all_detalles_corte: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/pago_masivo/detalle/?pago=' + this.id_corte_masivo);
            this.detalles_corte = response.data.data.detalles_pago_masivo[0];
            this.detalles_items_corte = response.data.data.detalles_items;
            this.detalles_egresos_corte = response.data.data.detalles_egresos;
        },

        mostrar_modulo: function(_modulo_id)
        {
            this.active_tab = _modulo_id;
        },

        mostrar_modal_detalles_item: function(_ingreso)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            const items_filtrados = this.detalles_items_corte.filter(item => item.ID_EGRESO === _ingreso.ID_EGRESO);
            this.detalles_items_egreso = items_filtrados;
            desbloquear_elemento('body');
            $("#modal-informacion-item ").modal("show");
        }
    }
});