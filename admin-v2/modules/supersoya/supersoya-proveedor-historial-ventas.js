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
        fechainicio: 0,
        fechafin: 0,

        orden: {col: null, asc: true},
    },
    async mounted () {
        // Valida si hay un Id
        let th = this;
        if(id_proveedor) {
            this.id_proveedor = id_proveedor;
            this.vistaNuevoProveedor = false;
            this.clave = this.id_proveedor;
            console.log(this.id_proveedor);
        }
        await this.getNombreProveedor();
        await this.init_daterange();
        this.cambiarNombreTitulo();
        //await this.getProductos();
        this.getModulos();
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
                //cambio de arreglo disperso a arreglo común para el ordenamiento
                for(prop in productos) {
                    let cantidad = [];
                    productos[prop].CANTIDAD_ARTICULOS.forEach(tienda => {
                        if(tienda[productos[prop].ID_PRODUCTO]) {
                            cantidad.push(tienda[productos[prop].ID_PRODUCTO])
                        }
                        else {
                            cantidad.push({CANTIDAD_ARTICULOS: 0, VALOR_TIENDA: 0});
                        }
                    });
                    productos[prop].CANTIDAD_ARTICULOS = cantidad;
                    this.productos.push(productos[prop]);
                }
                //this.productos = productos;
                this.tiendasVentas = tiendas;
                this.totales = totales;
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        obtener_cantidad_ordenada: function (indexp, id_tienda) {
            try {
                Td= this.productos[indexp].CANTIDAD_ARTICULOS[id_tienda].CANTIDAD_ARTICULOS;
                if (Td==0){
                    return null;
                }else{
                    return Td;
                }
            } catch (error) {
                return null;
            }  
        },
        obtener_valor_ordenado: function (indexp, id_tienda) {
            try {
                Td=this.productos[indexp].CANTIDAD_ARTICULOS[id_tienda].VALOR_TIENDA;
                if(Td==0){
                    return null;
                }
                else{
                    return "$"+Td;
                }
            } catch (error) {
                return null;
            }  
          },
          obtener_total_tienda_cantidad: function (index) {
            try {
                Td= this.tiendasVentas[index].TOTALES_TIENDAS[0].TOTAL_CANTIDAD;
                if (Td==0){
                    return null;
                }else{
                    return Td;
                }
                
            } catch (error) {
                return 0;
            }  
          },
          obtener_total_tienda_valor: function (index) {
            try {
                Td=this.tiendasVentas[index].TOTALES_TIENDAS[0].TOTAL_VENTA;
                if (Td==0){
                    return null;
                }else{
                    return "$"+Td;
                }               
                 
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
            let table = document.getElementById("second_table_excel");
            TableToExcel.convert(table, {
                name: 'proveedor '+this.nombreProv+'.xlsx',
                sheet: {
                    name: 'Ventas por proveedor'
                }
            });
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});