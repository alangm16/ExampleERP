axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#app-search',
    data: {
        fecha_inicial: "2024-01-01",
        fecha_final: "2024-12-31",
    },
    mounted: async function(){
        
    },
    methods: {
        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando filtro...");
            
            appAnalisis.grafica_vistas_mas_visitadas(this.fecha_inicial, this.fecha_final);
            appAnalisis.grafica_visitas_panel(this.fecha_inicial, this.fecha_final);
            appDatos.grafica_archivos_subidos(this.fecha_inicial, this.fecha_final);
            appDatos.tabla_volumenes(this.fecha_inicial, this.fecha_final);

            desbloquear_elemento('body');
        }
    },
});

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_instancia: 0,
        instancia: [],
    },

    mounted: async function(){
        this.id_instancia = parseInt(global_id_instancia);
        await this.get_data_instancia();
    },
    methods: {
        get_data_instancia: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/soporte/instancia/?id=' + this.id_instancia);
            this.instancia = response.data.data;
        },

    },
});

var appAnalisis = new Vue({
    el: '#view_tab_analisis',
    data: {
        id_instancia: '', 

        fecha_inicial: "2024-01-01", 
        fecha_final: "2024-12-31",
    },
    mounted: async function(){
        bloquear_elemento('body', '#000000', 0.2, null, "Cargando datos...");
        
        this.id_instancia = parseInt(global_id_instancia);
        let fecha_inicial = this.fecha_inicial;
        let fecha_final = this.fecha_final;

        await this.grafica_visitas_panel(fecha_inicial, fecha_final);
        await this.grafica_vistas_mas_visitadas(fecha_inicial, fecha_final);

        desbloquear_elemento('body');
    },
    methods: {
        grafica_visitas_panel: async function (fecha_inicial, fecha_final) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/analisis/instancia/conteo_de_vistas/?id=${this.id_instancia}&fecha_inicial=${fecha_inicial}&fecha_final=${fecha_final}`);
            let visitas_panel = response.data.data;

            const apexChart = "#grafica_visitas_panel";
            var options = {
                series: [{
                    data: visitas_panel.VISITAS_PANEL_MES,
                    name: ""
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: true
                },
                stroke: {
                    curve: 'straight'
                },
                title: {
                    text: "Conteo de visitas al panel"
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], 
                        opacity: 0.5
                    },
                },
                xaxis: {
                    categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                },
                colors: ["#1BC5BD"],
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Vistas: ' + _value;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };
    
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },

        grafica_vistas_mas_visitadas: async function (fecha_inicial, fecha_final)
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/analisis/instancia/vistas_mas_visitadas/?id=${this.id_instancia}&fecha_inicial=${fecha_inicial}&fecha_final=${fecha_final}`);
            let vistas_mas_visitadas = response.data.data;

            const apexChart = "#grafica_vistas_mas_visitadas";
            var options = {
                series: [{
                    data: vistas_mas_visitadas.TOTALES_VISTAS
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: true,
                    }
                },
                dataLabels: {
                    enabled: true
                },
                title: {
                    text: 'Vistas mas visitadas'
                },
                xaxis: {
                    categories: vistas_mas_visitadas.VISTAS,
                },
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'No. Vistas: ' + _value ;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },
    },
});

var appDatos = new Vue({
    el: '#view_tab_dat',
    data: {
        id_instancia: 0,
        volumen: [],

        fecha_inicial: "2024-01-01", 
        fecha_final: "2024-12-31",
    },

    mounted: async function(){
        this.id_instancia = parseInt(global_id_instancia);

        let fecha_inicial = this.fecha_inicial;
        let fecha_final = this.fecha_final;

        await this.grafica_archivos_subidos(fecha_inicial, fecha_final);
        await this.tabla_volumenes(fecha_inicial, fecha_final);
    },
    methods: {
        grafica_archivos_subidos: async function (fecha_inicial, fecha_final) {

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/analisis/instancia/archivos_subidos/?id=${this.id_instancia}&fecha_inicial=${fecha_inicial}&fecha_final=${fecha_final}`);
            let archivos_subidos = response.data.data;

            const apexChart = "#grafica_archivos_subidos";
            var options = {
                series: [{
                    data: archivos_subidos.CANTIDAD_ARCHIVOS
                }],
                chart: {
                    type: 'bar',
                    height: 350
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: true,
                    }
                },
                dataLabels: {
                    enabled: true
                },
                title: {
                    text: 'Conteo de archivos subidos'
                },
                xaxis: {
                    categories: archivos_subidos.ARCHIVOS,
                },
                tooltip: {
                    enabled: true,
                    y: {
                        title: {
                            formatter: (seriesName) => "",
                        },
                        formatter: function(_value, { seriesIndex, dataPointIndex, w }) {
                            return 'Cantidad: ' + _value ;
                        }
                    }
                },
                legend: {
                    show: false
                }
            };
    
            var chart = new ApexCharts(document.querySelector(apexChart), options);
            chart.render();
        },

        tabla_volumenes: async function (fecha_inicial, fecha_final){
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/soporte/analisis/instancia/volumen_de_datos/?id=${this.id_instancia}&fecha_inicial=${fecha_inicial}&fecha_final=${fecha_final}`);
            this.volumen = response.data.data;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },
    },
});