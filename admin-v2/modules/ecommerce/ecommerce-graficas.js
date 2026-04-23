axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
	data: {

		masVendidos: {
			series: [],
			labels: [],
            chart: { type: 'bar', height: 250 },
			chartID: "chart_mas_vendidos",
			chartEl: null
		},

		ordenesMes: {
			series: [],
			labels: [],
            chart: { type: 'bar', height: 250 },
			chartID: "chart_ordenes_mes",
			chartEl: null
		},

		menosVendidos: {
			series: [],
			labels: [],
            chart: { type: 'bar', height: 250 },
			chartID: "chart_menos_vendidos",
			chartEl: null
		},

		ordenesPagadas: {
			series: [],
			labels: ["Pagadas", "Pendientes"],
            chart: { type: 'pie', height: 250 },
			chartID: "chart_ordenes_pagadas",
			chartEl: null
		}

	},
	mounted: async function () {
        moment.locale("es-MX");

		await this.initDaterange();

		await this.getEstadisticas();

        //dibuja 
        let statsGraph = [this.masVendidos, this.ordenesMes, this.menosVendidos, this.ordenesPagadas];
        for (elemento of statsGraph) {
            let options = {
                series: elemento.series,
                labels: elemento.labels,
                chart: elemento.chart,
                legend: { position: 'bottom' },
            }

            elemento.chartEl = new ApexCharts(document.querySelector(`#${elemento.chartID}`), options);
            elemento.chartEl.render();
        };
	},
	methods: {
		async getEstadisticas() {
            let params = new URLSearchParams({
                fecha_ini_orden: `${$('#date_ordenes').data('daterangepicker').startDate.format("YYYY-MM-DD")}`,
                fecha_fin_orden: `${$('#date_ordenes').data('daterangepicker').endDate.format("YYYY-MM-DD")}`,
                fecha_ini_prod: `${$('#date_productos').data('daterangepicker').startDate.format("YYYY-MM-DD")}`,
                fecha_fin_prod: `${$('#date_productos').data('daterangepicker').endDate.format("YYYY-MM-DD")}`
            });
			await axios.get(GLOBAL_APISERVER + '/private/ecommerce/ordenesventas/?'+params.toString())
            .then(response => {
                let stats = response.data;
                let ordenesMes = stats.ORDENES_MESES;
                console.log(response);

                const filtroProductos = stats.PRODUCTOS;
                const filtroMasVendidos = [];
                const filtroMenosVendidos = [];
                const seriesMenosVendidos = []
                const seriesMasVendidos = [];
                const seriesOrdenesMeses = [];

                filtroProductos.sort((a,b) => a.CANTIDAD - b.CANTIDAD);
                
                const num_productos = filtroProductos.length < 10 ? filtroProductos.length : 10;
                for(i = 0; i < num_productos; i++){
                    filtroMenosVendidos[i] = filtroProductos[i];
                    let item = filtroMenosVendidos[i];
                    seriesMenosVendidos[i] = {x: item.NOMBRE, y:item.CANTIDAD};
                }
                
                filtroProductos.sort((a,b) => b.CANTIDAD - a.CANTIDAD);
                for(i = 0; i < num_productos; i++){
                    filtroMasVendidos[i] = filtroProductos[i];
                    let item = filtroMasVendidos[i]
                    seriesMasVendidos[i] = {x: item.NOMBRE, y:item.CANTIDAD}
                }

                for(mes of ordenesMes){
                    const fecha = moment(mes.FECHA).format("MMMM YYYY");
                    seriesOrdenesMeses.push({x: fecha, y: mes.ORDENES});
                }

                this.ordenesPagadas.series = [stats.TOTAL_PAGADAS, stats.TOTAL_ORDENES - stats.TOTAL_PAGADAS];
                console.log(this.ordenesPagadas.series);

                this.menosVendidos.series = [{data: seriesMenosVendidos}];
                this.masVendidos.series = [{data: seriesMasVendidos}];
                this.ordenesMes.series =[{data: seriesOrdenesMeses}];

            })
            .catch(err => {
                console.log(err);
            })
		},
		initDaterange:function () {
			if ($('#date_productos').length == 0) return;
            if ($('#date_ordenes').length == 0) return;

            // Productos
			var picker = $('#date_productos');
            var start= moment().subtract(1, 'month').startOf('month');
            var end = moment().subtract(1, 'month').endOf('month');

			function cb(start, end, label) {
                var title = '';
                var range = '';

                if (label == 'Today') {
                    title = 'Hoy:';
                    range = start.format('D MMM');
                } else if (label == 'Yesterday') {
                    title = 'Ayer:';
                    range = start.format('D MMM');
                } else if ((end.valueOf() - start.valueOf())/1000 <= 3600*24) { //Segundos en un día
                    title = 'El día:';
                    range = start.format('D MMM YYYY');
                } else if ((end.valueOf() - start.valueOf())/1000 <= 3600*24*365) { //Segundos en un año
                    title = 'De';
                    range = start.format('D MMM') + ' a ' + end.format('D MMM');
                }
                 else {
                    title = 'De';
                    range = start.format('D MMM YYYY') + ' a ' + end.format('D MMM YYYY');
                }

                $('#date_productos_date').html(range);
                $('#date_productos_title').html(title);
			}

			picker.daterangepicker({
                direction: KTUtil.isRTL(),
                startDate: start,
                endDate: end,
                opens: 'left',
                applyClass: 'btn-primary',
                cancelClass: 'btn-light-primary',
                ranges: {
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    'El inicio de los tiempos': [moment(0), moment()]
                }
            }, cb);
			cb(start, end, '');
            // Ordenes
            picker = $('#date_ordenes');
            start= moment().subtract(6, 'month').startOf('month');
            end = moment().startOf('month');
            function cb2(start, end, label) {
                var title = '';
                var range = '';

                if (label == 'Today') {
                    title = 'Hoy:';
                    range = start.format('D MMM');
                } else if (label == 'Yesterday') {
                    title = 'Ayer:';
                    range = start.format('D MMM');
                } else if ((end.valueOf() - start.valueOf())/1000 <= 3600*24) { //Segundos en un día
                    title = 'El día:';
                    range = start.format('D MMM YYYY');
                } else if ((end.valueOf() - start.valueOf())/1000 <= 3600*24*365) { //Segundos en un año
                    title = 'De';
                    range = start.format('D MMM') + ' a ' + end.format('D MMM');
                }
                 else {
                    title = 'De';
                    range = start.format('D MMM YYYY') + ' a ' + end.format('D MMM YYYY');
                }

                $('#date_ordenes_date').html(range);
                $('#date_ordenes_title').html(title);
			}

			picker.daterangepicker({
                direction: KTUtil.isRTL(),
                startDate: start,
                endDate: end,
                opens: 'left',
                applyClass: 'btn-primary',
                cancelClass: 'btn-light-primary',
                ranges: {
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    'El inicio de los tiempos': [moment(0), moment()]
                }
            }, cb2);
			cb2(start, end, '');
		},
        actualizarCharts: async function(){
            await this.getEstadisticas();
            let statsGraph = [this.masVendidos, this.ordenesMes, this.menosVendidos, this.ordenesPagadas];
            for (elemento of statsGraph) {
                elemento.chartEl.updateOptions({
                    series: elemento.series,
                    labels: elemento.labels,
                    chart: elemento.chart,
                    legend: { position: 'bottom' },
                });
            };
        }
	},

});
