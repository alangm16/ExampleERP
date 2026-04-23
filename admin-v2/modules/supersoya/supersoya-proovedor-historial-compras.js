axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {

        id_proveedor: 0,
        nombreProv: '',
        vistaNuevoProveedor: true,
        clave: "",
        claves: [],

        productos: [],
        tiendas: [],
        totales: [],
        total_f: { TOTAL_CANT: 0, TOTAL_VALOR: 0  },

        checkFiltro: 'unidad',
        fechainicio: 0,
        fechafin: 0,
        existenCompras: false,

        orden: {col: null, asc: true},
    },
    async mounted() {
        let th = this;
        if(id_proveedor) {
            this.id_proveedor = id_proveedor;
            this.vistaNuevoProveedor = false;
            this.clave = this.id_proveedor;
        }
        await this.getNombreProveedor();
        await this.init_daterange();
        this.cambiarNombreTitulo();
    },
    methods: {
        getProductos: async function() {

            this.productos = [];
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            var _fecha_ini = $('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD");
            var _fecha_fin = $('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD");
            this.fechafin = _fecha_fin;
            this.fechainicio = _fecha_fin;

            console.log(_fecha_ini);
            console.log(_fecha_fin);
            
            await axios.get( GLOBAL_APISERVER + "/private/supersoya/productos/tiendas/historial/compras/?fi="+_fecha_ini+"&ff="+_fecha_fin+"&p_id="+this.clave)
            .then(response => {

                let PRODUCTOS_TIENDA = [];
                let TOTALES = [];
                let ALL_TOTALES = {};
                let ALL_TOTALES_CANT = 0;
                let ALL_TOTALES_VALOR = 0;
                let TOTAL_CANT = 0;
                let TOTAL_VALOR = 0;  
                let i = 0;
                let k = 0;
                let j = 0;  

                if (response.data.data.ARTICULOS.length > 0) {
                    this.existenCompras = true;
                } else {
                    this.existenCompras = false;
                }

                this.productos = response.data.data.ARTICULOS;
                this.tiendas = response.data.data.TIENDAS;
                this.claves = this.tiendas.map(tienda => tienda.TCLAVE);
                this.claves.forEach(clave => TOTALES.push({CLAVE: clave, TOTAL_UNIDAD: 0, TOTAL_VALOR: 0}));
                
                let aux_productos = [];

                j = 0;   
                this.productos.forEach(articulo => {
                    i = 0;
                    k = 0;       
                    TOTAL_CANT = 0;
                    TOTAL_VALOR = 0;               
                    PRODUCTOS_TIENDA = [];
                    const PRODUCTOS = articulo.ARTICULOS;
                    this.claves.forEach(clave => {
                        
                        if (PRODUCTOS[i] && PRODUCTOS[i].TCLAVE == clave) {
                            PRODUCTOS_TIENDA.push(
                                { 
                                    TCLAVE: PRODUCTOS[i].TCLAVE, 
                                    COST: Number(PRODUCTOS[i].COST), 
                                    CANT: Number(PRODUCTOS[i].CANT), 
                                    VT: Number(PRODUCTOS[i].VT) 
                                });

                            TOTALES[k].TOTAL_UNIDAD = TOTALES[k].TOTAL_UNIDAD + Number(PRODUCTOS[i].CANT);
                            TOTALES[k].TOTAL_VALOR = TOTALES[k].TOTAL_VALOR + Number(PRODUCTOS[i].COST);
                            TOTAL_CANT = TOTAL_CANT + Number(PRODUCTOS[i].CANT);
                            TOTAL_VALOR = TOTAL_VALOR + Number(PRODUCTOS[i].COST);
                            i++;

                        } else {
                            PRODUCTOS_TIENDA.push({TCLAVE: clave, COST: null, CANT: null, VT: null});
                        }
                        k++;
                    });                  
                    this.productos[j].ARTICULOS = PRODUCTOS_TIENDA;
                    this.productos[j].TOTAL = {TOTAL_CANT: TOTAL_CANT, TOTAL_VALOR: TOTAL_VALOR.toFixed(2)};

                    if (TOTAL_CANT != 0 && TOTAL_VALOR != 0) {
                        aux_productos.push(this.productos[j]);
                    }

                    ALL_TOTALES_CANT = ALL_TOTALES_CANT + TOTAL_CANT;
                    ALL_TOTALES_VALOR = ALL_TOTALES_VALOR + TOTAL_VALOR;
                    j++;
                });
                
                this.productos = aux_productos;

                for (let l = 0; l < TOTALES.length; l++) {
                    TOTALES[l].TOTAL_VALOR = TOTALES[l].TOTAL_VALOR.toFixed(2);
                }

                ALL_TOTALES = { TOTAL_CANT: ALL_TOTALES_CANT, TOTAL_VALOR: ALL_TOTALES_VALOR.toFixed(2) };

                this.total_f = ALL_TOTALES;
                this.totales = TOTALES;

                KTApp.unblockPage();
            })
            .catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
                
        },
        descargaExcel: async function(){
            let table = document.getElementById("second_table_excel");
            TableToExcel.convert(table, {
                name: 'PROVEEDOR '+this.nombreProv+'.xlsx',
                sheet: {
                    name: 'Compras por proveedor'
                }
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        getNombreProveedor: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get/name/proveedor/id/?id="+this.clave)
            .then(response => {
                this.nombreProv = response.data[0].PNOMBRE;
            }).catch(error => {
                console.log(error);
            });
        },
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
        ordenIcono: function(columna) {
            let clases = '';
            if(this.orden.col === columna) {
                clases += this.orden.asc ? 'fas fa-caret-down' : 'fas fa-caret-up';
            }
            else {
                clases += 'fas fa-sort';
            }
            clases += ' cursor-pointer';
            return clases;
        },
        ordenar: function(columna) {

            if(this.orden.col === columna) {
                this.orden.asc = !this.orden.asc;
            }
            else {
                this.orden.col = columna;
                this.orden.asc = true;
            }

            let direccion = this.orden.asc ? 'asc' : 'desc';

            switch(columna) {
                case 'producto':
                    this.productos.sort( (a,b) => this.ordenadoAlfanumerico(a.IDESC,b.IDESC,direccion) );
                    break;
                default:
                    break;
            }


        },
        ordenadoAlfanumerico: function(a,b, direccion){
            if(direccion === 'asc')
                return a.localeCompare(b);
            else
                return b.localeCompare(a);
        },
        nombre: function(nombre, id){
            return `<a href='./?view=supersoya-ventas-producto&menu=supersoya-productos&iclave=`+id+`' target="_blank" title="Ver reporte de ventas de este producto.">`+nombre+`</a>`;
        },
    }
});