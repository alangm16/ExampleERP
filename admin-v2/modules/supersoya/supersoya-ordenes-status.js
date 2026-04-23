axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        flag_busqueda: false,
        productos: [],
        ordenes: [],
        folioSelected: "",
        sucursalesODC: [],
        porcentajeCumplimiento: 0,
        fecha_ini: '',
        fecha_fin: '',
        totales_productos: {},
        flagBusquedaSucursales: false,
        tiendas: [],
        infoPedido: '',
        infoRecibido: '',
        infoFaltante: '',
        infoImporteODC: ''
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        await this.init_daterange();
        let th = this;
        await this.obtener_proveedores();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Elige un proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    th.ordenes = [];
                    th.flag_busqueda = false;
                }
            });
            KTApp.unblock('#card_body');
        });

        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_proveedores: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/proveedores/`);
                let { data: proveedores = [] } = response.data;
                this.proveedores = proveedores
                $('#kt_select2_1').select2({
                    placeholder: "Elije un proveedor"
                });
            } catch (error) {
                console.log(error);
            }
        },
        getDatosDetallados: async function(tiendaSel, proveedorSel, fechaSel){
            var partes = fechaSel.split('/');
            //Dar formato correcto a la fecha
            if (partes.length === 3) {
                var dia = partes[0];
                var mes = partes[1];
                var año = partes[2];
                dia = dia.padStart(2, '0');
                mes = mes.padStart(2, '0');
                var fechaFormateada = año + '-' + mes + '-' + dia;
            }
            
            try {
                const response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/compras_entregadas/detalles_tienda/?tienda=${tiendaSel}&proveedor=${proveedorSel}&fecha=${fechaFormateada}`);
                const data = response.data.data;
                this.infoPedido = parseInt(data.PEDIDO, 10);
                this.infoRecibido = parseInt(data.RECIBIDO, 10);
                this.infoFaltante = parseInt(data.FALTANTE, 10);
                this.infoImporteODC = data.IMPORTEODC;
                if(isNaN(this.infoRecibido))
                    this.infoRecibido = 0;
                document.getElementById('infoPedido').textContent = this.infoPedido;
                document.getElementById('infoRecibido').textContent = this.infoRecibido;
                document.getElementById('infoFaltante').textContent = this.infoFaltante;
                document.getElementById('infoImporteODC').textContent = "$" + this.infoImporteODC;
                
                KTApp.unblock('#card_body');
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
        obtener_ordenes_de_compras_by_proveedor: async function() {
            this.sucursalesODC = [];
            this.folioSelected = "";
            try {
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
                let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
                this.fecha_ini = fecha_ini;
                this.fecha_fin = fecha_fin;
                let params = {
                    id_prov: this.select_proveedor,
                    fecha_ini,
                    fecha_fin
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_ordenes_compra/entregadas/`, { params });
                console.log(response);
                let { ORDENES: ordenes = [], TIENDAS: tiendas = [] } = response.data.data;
                this.ordenes = ordenes;
                this.tiendas = tiendas;
                $('#kt_select2_1').select2({
                    placeholder: "Elije un proveedor"
                });
                this.$nextTick(async () => {
                    KTApp.unblock('#card_body');
                })
                this.flag_busqueda = true;
                await this.getDataFillRate(this.select_proveedor);
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
        obtener_orden_compra: async function(folio, index) {
            try {
                this.productos = [];
                this.totales_productos = {};
                this.flag_busqueda = false;
                this.ordenes = this.ordenes.map((e) => e.SELECTED ? {...e, SELECTED: false} : e);
                this.ordenes[index].SELECTED = true;
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let params = {
                    id_prov: this.select_proveedor,
                    fecha_ini: this.fecha_ini,
                    fecha_fin: this.fecha_fin,
                    odc: folio
                }
                this.folioSelected = folio;
                let sucursales = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_desglose_tiendas/entrada_mercancia_odc/`, { params });
                //console.log(sucursales);
                this.sucursalesODC = sucursales.data.data;
                KTApp.unblock('#card_body');
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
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
                    'Últimos 30 dias': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end, '');
        },
        getDataFillRate: async function(id){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_total_productos/fill_rate_proveedor/?proveedor="+id)
            .then(response => {
                //console.log(response);
                let porcentaje = Number((Number(response.data.data.ENTREGADO[0].PRODUCTOS_ENT) * 100) / Number(response.data.data.TOTAL[0].TOTAL_PRODUCTOS)).toFixed(2);
                this.porcentajeCumplimiento = porcentaje;
            }).catch(error => {
                console.log(error);
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtenerProductosTienda: async function(tclave, odc, index){
            this.flagBusquedaSucursales = false;
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            this.sucursalesODC = this.sucursalesODC.map((e) => e.SELECTED ? {...e, SELECTED: false} : e);
            this.sucursalesODC[index].SELECTED = true;
            let params = {
                odc,
                tienda: tclave
            };
            let productos = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/obtener/productos_entregados_tienda_odc/`, { params });
            //console.log(productos)
            this.productos = productos.data.data;
            if(productos.data.data.length > 0) this.flagBusquedaSucursales = true;
            this.totales_productos = productos.data.TOTAL[0];
            KTApp.unblock('#card_body');
        },
        getFechaEntrada: function(index, tienda){
            try{
                return this.ordenes[index].FECHAS_ENTRADAS[tienda];
            }catch(error){
                return "";
            }
        },
        getStatusPedido: function(index, tienda){
            try{
                if(this.ordenes[index].ODC_ENTR[tienda]){
                    return "background-color: #8ff2cd";
                }else if(!this.ordenes[index].ODC_ENTR[tienda] && typeof(this.ordenes[index].ODC_ENTR[tienda]) == "boolean"){
                    return "background-color: #f97785";
                }else{
                    return "bacgkround-color: rgb(255,255,255)";
                }
            }catch(error){
                return "bacgkround-color: rgb(255,255,255)";
            }
        }
    },

});
