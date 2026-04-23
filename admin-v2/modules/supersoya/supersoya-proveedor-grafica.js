axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProveedor: true,
        clave: "",
        productos: [],
        tiendasVentas: [],
        totales: [],
        existenVentas: false,
        checkFiltro: 'unidad',
        nombreProv: '',
        vistas: [],
        tiendas: [],
        chart
    },
    async mounted () {
        // Valida si hay un Id
        let th = this;
        var options = {
            chart: {
              type: "line",
              stacked: false
            },
            dataLabels: {
              enabled: false
            },
            //random colors
            colors: ['#007bff', '#28a745', '#333333', '#c3e6cb', '#dc3545', '#6c757d','#17a2b8', '#343a40', '#007bff', '#28a745', '#333333', '#c3e6cb', '#dc3545', '#6c757d','#17a2b8', '#343a40', '#007bff', '#28a745', '#333333', '#c3e6cb', '#dc3545', '#6c757d','#17a2b8', '#343a40'],
            series: [
            ],
            xaxis: {
              categories: this.tiendas
            },
           
          };
          
          this.chart = new ApexCharts(document.querySelector("#chart"), options);
          
          this.chart.render();
        if(id_proveedor) {
            this.id_proveedor = id_proveedor;
            this.vistaNuevoProveedor = false;
            this.clave = this.id_proveedor;
            console.log(this.id_proveedor);
        }
        
        await this.getNombreProveedor();
        await this.init_daterange();
        this.cambiarNombreTitulo();
        await this.getProductos();
        //this.getModulos();
    },
    methods: {
        init_daterange:function () {
            if ($('#date_range_picker').length == 0) {
                return;
            }

            var picker = $('#date_range_picker');
            var start = moment().subtract(29, 'days');
            var end = moment();

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Hoy:';
                    range = start.format('MMM D');
                } else if (label == 'Yesterday') {
                    title = 'Ayer:';
                    range = start.format('MMM D');
                } else {
                    title = 'De';
                    range = start.format('MMM D') + ' a ' + end.format('MMM D');
                }

                $('#date_range_picker_date').html(range);
                $('#date_range_picker_title').html(title);
            }

            picker.daterangepicker({
                direction: KTUtil.isRTL(),
                startDate: start,
                endDate: end,
                opens: 'left',
                applyClass: 'btn-primary',
                cancelClass: 'btn-light-primary',
                ranges: {
                    'Hoy': [moment(), moment()],
                    'Último día': [moment().add(-1, 'days'), moment().add(-1,'days')],
                    'Esta semana': [moment().startOf('week'), moment().endOf('week')],
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    'Este año': [moment().startOf('year'), moment().endOf('year')],
                },
                locale: {
                    "customRangeLabel": "Definir rango",
                }
            }, cb);

            cb(start, end, '');
        },
        getProductos: async function(){
            this.chart.destroy();
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/productos/tiendas/historial/ventas/?fi="+_fecha_ini+"&ff="+_fecha_fin+"&p_id="+this.clave)
            .then(response => {
                console.log(response);
                if(Object.keys(response.data.data.PRODUCTOS).length > 0){
                    this.existenVentas = true;
                }else{
                    this.existenVentas = false;
                }
                let {
                    PRODUCTOS: productos = [],
                    TIENDAS: tiendas = [],
                    TOTALES: totales = [],
                } = response.data.data;
                for(let i = 0; i < tiendas.length; i++){
                    if(tiendas[i].TOTALES_TIENDAS[0].TOTAL_CANTIDAD == null){
                        tiendas[i].TOTALES_TIENDAS[0].TOTAL_CANTIDAD = 0;
                    }
                    if(tiendas[i].TOTALES_TIENDAS[0].TOTAL_VENTA == null){
                        tiendas[i].TOTALES_TIENDAS[0].TOTAL_VENTA = 0;
                    }
                }
                this.productos = productos;
                let series = [];
                Object.keys(productos).forEach(key => {
                    let articulos = productos[key].CANTIDAD_ARTICULOS;
                    let cantidad = [];
                    articulos.forEach(element => {
                        //push
                        Object.keys(element).forEach(key2 => {
                            if(th.checkFiltro == 'unidad'){
                                    if(element[key2].CANTIDAD_ARTICULOS != "" && element[key2].CANTIDAD_ARTICULOS != null){
                                       // console.log(element[key2].CANTIDAD_ARTICULOS);
                                    cantidad.push(element[key2].CANTIDAD_ARTICULOS);
                                    }
                                    else
                                    {
                                        cantidad.push(0);
                                    }
                                }else{
                                    if(element[key2].VALOR_TIENDA != "" && element[key2].VALOR_TIENDA != null){
                                    cantidad.push(element[key2].VALOR_TIENDA);
                                    }
                                    else
                                    {
                                        cantidad.push(0);
                                    }
                                }
                        }
                            );
                    });
                     let serie = {
                        name: productos[key].IDESC,
                        type : 'column',
                        data: cantidad,

                    } 
                    series.push(serie);
                });
                this.tiendasVentas = tiendas;
                this.tiendas = tiendas.map(function(tienda){
                    return tienda.NOMBRE_TIENDA;
                });
                console.log(series);
                this.totales = totales;
                if (screen.width>1650) {
                    var options = {
                    chart: {
                      type: "line",
                      stacked: false,                                         
                    },
                    dataLabels: {
                      enabled: false
                    },
                    series: series,
                    //20 colors diferntes
                    colors: ["#00bcd4", "#ff9800", "#9c27b0", "#3f51b5", "#2196f3", "#009688", "#ffeb3b", "#795548", "#607d8b", "#e91e63", "#673ab7"],
                    xaxis: {
                      categories: this.tiendas
                    },
                    //tamaño de columnas
                    plotOptions: {
                        bar: {
                            columnWidth: "90%"
                        }
                    },
                    legend: {
                        show: true,
                        position: 'bottom',   
                        fontSize: '12px',                                                     
                    },                    
                    //zoom por defecto
                    zoom: {
                        enabled: true,
                        type: 'xy'
                    },
                   
                  };                    
                } else {
                    var options = {
                    chart: {
                      type: "line",
                      stacked: false, 
                      height: '1040px'                     
                    },
                    dataLabels: {
                      enabled: false
                    },
                    series: series,
                    //20 colors diferntes
                    colors: ["#00bcd4", "#ff9800", "#9c27b0", "#3f51b5", "#2196f3", "#009688", "#ffeb3b", "#795548", "#607d8b", "#e91e63", "#673ab7"],
                    xaxis: {
                      categories: this.tiendas
                    },
                    //tamaño de columnas
                    plotOptions: {
                        bar: {
                            columnWidth: "90%"
                        }
                    },
                    legend: {
                        show: true,
                        position: 'bottom',   
                        fontSize: '12px',                                                     
                    },
                    responsive: [
                        {                          
                          breakpoint: 600,
                          options: {                                                                                    
                            legend: {
                                 fontSize: '10px',
                            },
                          },
                          breakpoint: 530,
                          options: {   
                            chart: {
                              type: "line",
                              stacked: false, 
                              height: '1240px'                     
                            },                                                                                 
                            legend: {
                                 fontSize: '8px',
                            },
                          },
                        }
                      ],
                    //zoom por defecto
                    zoom: {
                        enabled: true,
                        type: 'xy'
                    },
                   
                  };                    
                }
                
                  
                  this.chart = new ApexCharts(document.querySelector("#chart"), options);
                 // console.log
                  this.chart.render();
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        obtener_cantidad_ordenada: function (indexp, id_tienda) {
            try {
                return this.productos[indexp].CANTIDAD_ARTICULOS[id_tienda][indexp].CANTIDAD_ARTICULOS;
            } catch (error) {
                return 0;
            }  
        },
        obtener_valor_ordenado: function (indexp, id_tienda) {
            try {
                return this.productos[indexp].CANTIDAD_ARTICULOS[id_tienda][indexp].VALOR_TIENDA;
            } catch (error) {
                return 0;
            }  
          },
          obtener_total_tienda_cantidad: function (index) {
            try {
                return this.tiendasVentas[index].TOTALES_TIENDAS[0].TOTAL_CANTIDAD;
            } catch (error) {
                return 0;
            }  
          },
          obtener_total_tienda_valor: function (index) {
            try {
                return this.tiendasVentas[index].TOTALES_TIENDAS[0].TOTAL_VENTA;
            } catch (error) {
                return 0;
            }  
          },
          getNombreProveedor: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get/name/proveedor/id/?id="+this.clave)
            .then(response => {
                this.nombreProv = response.data[0].PNOMBRE;
            }).catch(error => {
                console.log(error);
            });
          },
          obtener_total_sumatorias: function (type){
              try{
                if(type == "valor"){
                    return this.totales[0].TOTAL_VALOR;
                }else if(type == "cantidad"){
                    return this.totales[0].TOTAL_PRODUCTOS;
                }
              } catch (error){
                  return 0;
              }
          },
          descargaExcel: async function(){
            let table = document.getElementById("second_table");
            TableToExcel.convert(table, {
                name: 'proveedor '+this.nombreProv+'.xlsx',
                sheet: {
                    name: 'Ventas por proveedor'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});