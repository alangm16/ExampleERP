axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        estadisticas: {
            totalUsuarios: 0,
            vistasTotales: 0,
            // usuariosNuevos: {
            //     series: [0,0],
            //     labels: ["nuevos","anteriores"],
            //     chartID: "chart_usuarios_nuevos",
            //     chartEl: null
            // },
            usuariosActivos: {
                series: [0,0],
                labels: ["activos","inactivos"],
                chartID: "chart_usuarios_activos",
                chartEl: null
            },
            // usuariosPlan: {
            //     series: [0,0],
            //     labels: ["Freemium","Premium"],
            //     chartID: "chart_usuarios_plan",
            //     chartEl: null
            // },
            entraronPerfil: {
                series: [0,0],
                labels: ["ya han entrado a su perfil","aún no entran a su perfil"],
                chartID: "chart_usuarios_perfil",
                chartEl: null
            }
        }
    },
    mounted: async function(){
        let stats = [
            // this.estadisticas.usuariosNuevos, 
            this.estadisticas.usuariosActivos,
            // this.estadisticas.usuariosPlan, 
            this.estadisticas.entraronPerfil];
        await this.getEstadisticas();

        for(elemento of stats) {
            //console.log(elemento);
            let options = {
                series: elemento.series,
                labels: elemento.labels,
                chart: {type: 'donut'},
                legend: {
                    position: 'bottom'
                }
            };

            elemento.chartEl = new ApexCharts(document.querySelector(`#${elemento.chartID}`), options);
            elemento.chartEl.render();
        }

    },
    methods: {
        async getEstadisticas(){
            await axios.get(GLOBAL_APISERVER + '/private/buzzmexico/usuarios/estadisticas/')
            .then(response => {
                let stats = response.data;
                
                this.estadisticas.totalUsuarios = stats.TOTAL_USUARIOS;
                this.estadisticas.vistasTotales = stats.VISTAS_TOTALES;

                // this.estadisticas.usuariosNuevos.series = [stats.USUARIOS_NUEVOS, stats.TOTAL_USUARIOS - stats.USUARIOS_NUEVOS];
                this.estadisticas.usuariosActivos.series = [stats.USUARIOS_ACTIVOS, stats.TOTAL_USUARIOS - stats.USUARIOS_ACTIVOS];
                // this.estadisticas.usuariosPlan.series = [stats.TOTAL_USUARIOS - stats.USUARIOS_PREMIUM, stats.USUARIOS_PREMIUM];
                this.estadisticas.entraronPerfil.series = [stats.TOTAL_USUARIOS - stats.NO_HAN_ENTRADO_A_PERFIL, stats.NO_HAN_ENTRADO_A_PERFIL];
            })
            .catch(err => {
                console.log(err);
            })
        }
    },

});
