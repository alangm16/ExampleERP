axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

const appEstadisticas = new Vue({
    el: '#vue-app-kubotix-estadisticas',
    data() {
        return {
            fecha_reporte_uso: '',
            estadisticas: null,
        };
    },

    computed: {
        PORCENTAJE_RETENCION_CLIENTES:function(){
            return this.estadisticas.PORCENTAJE_RETENCION_DE_CLIENTES
                ? `${this.estadisticas.PORCENTAJE_RETENCION_DE_CLIENTES}%`
                : 'Sin datos por el momento';
        },
    },

    async mounted() {
        this.selector_fecha();
    },

    methods: {
        selector_fecha: function() {
            let fecha_actual = new Date();
            let fecha_mes_anterior = new Date();
            fecha_mes_anterior.setMonth(fecha_actual.getMonth() - 1);

            $('#datepicker-input').datepicker({
                format: 'mm-yyyy',
                minViewMode: 'months',
                startView: 'months',
                autoclose: true,
                endDate: fecha_mes_anterior, 
                defaultViewDate: { month: fecha_mes_anterior.getMonth(), year: fecha_mes_anterior.getFullYear() }, 
                defaultDate: fecha_mes_anterior, 
                language: 'es-GB',
                orientation: 'bottom auto',
                beforeShowMonth: function(date) {
                    if (date > fecha_mes_anterior) 
                    {
                        return {
                            enabled: false,
                            classes: 'unavailable-month'
                        };
                    }
                }
            }).on('changeDate', this.manejar_cambio_fecha); 
            this.manejar_cambio_fecha({ date: fecha_mes_anterior });
        },

        formatear_fecha:function(_fecha){
            let month = _fecha.getMonth() + 1;
            let year = _fecha.getFullYear();

            month = month < 10 ? '0' + month : month;
            return `${month}-${year}`;
        },

        obtener_analiticas_reporte: async function(_filtro_fecha){
            
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando reporte...");
            
            try
            {
                const response = await axios.get(GLOBAL_APISERVER + "/private/kubotix/soporte/estadisticas_globales/uso_x_mes/", { params: { filtro_fecha: _filtro_fecha } });

                if (response.data.response === 'success') {
                    this.estadisticas = response.data.data;
                }
                else
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
                }
            }
            catch (error) 
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }

            desbloquear_elemento('body');
        },

        manejar_cambio_fecha:function(_evento){
            this.fecha_reporte_uso = this.formatear_fecha(_evento.date);
            this.obtener_analiticas_reporte(this.fecha_reporte_uso);
        },
    },
});
