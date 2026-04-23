axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        flag_busqueda: false,
        productos: [],
        tiendas: [],
        ordenes: [],
        td_selected: "",
        folioSelected: "",
        inicio: "",
        folio: "",
        total_compras: {},
        sum_compras: {},
        sum_total_compras: {},
        facturas: [],
        flagSelectOrden: false,
        odcEditar: {},
        facturaAnterior: []
    },
    watch: {
        select_proveedor: {
            handler(newValue) {
                this.folioSelected = "";
            }
        }
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        let th = this;
        await this.obtener_proveedores();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Filtrar por proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    th.productos = [];
                    th.tiendas = [];
                    th.flag_busqueda = false;
                }
            });
            KTApp.unblock('#card_body');
        });
        let isSyncingLeftScroll = false;
        let isSyncingRightScroll = false;
        let leftDiv = document.getElementById('first_table');
        let rightDiv = document.getElementById('second_table');

        leftDiv.onscroll = function() {
            if (!isSyncingLeftScroll) {
                isSyncingRightScroll = true;
                rightDiv.scrollTop = this.scrollTop;
            }
            isSyncingLeftScroll = false;
        }

        rightDiv.onscroll = function() {
            if (!isSyncingRightScroll) {
                isSyncingLeftScroll = true;
                leftDiv.scrollTop = this.scrollTop;
            }
            isSyncingRightScroll = false;
        }
        this.cambiarNombreTitulo();
    },
    methods: {
        distribuidores() {
            return this.select_proveedor == 1 || this.select_proveedor == 2;
        },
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
        obtenerOrdenesCompra: async function(){
            if(this.select_proveedor == null && this.inicio == "" && this.folio == "") return toastr.error("Parametros de búsqueda inválidos, seleccione de nuevo");
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_ordenes_compra/provision_entradas/?proveedor="+this.select_proveedor+"&fecha_ini="+this.inicio+"&folio="+this.folio)
            .then(response => {
                //console.log(response);
                this.ordenes = response.data.data;
                this.productos = [];
                this.tiendas = [];
                this.total_compras = {};
                this.sum_compras = {};
                this.sum_total_compras = {};
                this.facturas = [];
                this.flagSelectOrden = false;
                KTApp.unblock('#card_body');
                this.flag_busqueda = true;
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        obtener_orden_compra: async function(folio, index, prov) {
            try {
                this.flagSelectOrden = true;
                this.flag_busqueda = false;
                this.ordenes = this.ordenes.map((e) => e.SELECTED ? {...e, SELECTED: false} : e);
                this.ordenes[index].SELECTED = true;
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                await this.obtenerFacturas(folio);
                let params = {
                    id_proveedor: prov,
                    folio
                }
                this.folioSelected = folio;
                let provEspecial = "";
                if(this.select_proveedor == 1) provEspecial = "cedis/";
                if(this.select_proveedor == 2) provEspecial = "smn/";
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/${provEspecial}`, { params });
                this.dataExport = response.data.data;
                console.log(response.data);
                let { 
                    PRODUCTOS: productos = [], 
                    TIENDAS: tiendas = [], 
                    TOTAL_COMPRAS: total_compras = {},
                    SUM_COMPRAS: sum_compras = {},
                    SUM_TOTAL: sum_total_compras = {}
                } = response.data.data;
                console.log(response);
                this.productos = productos;
                this.tiendas = tiendas;
                this.total_compras = total_compras;
                this.sum_compras = sum_compras;
                this.sum_total_compras = sum_total_compras;
                this.$nextTick(async () => {
                    await $('#card_body [data-toggle="tooltip"]').tooltip('dispose');
                    await $('#card_body [data-toggle="tooltip"]').tooltip();
                    KTApp.unblock('#card_body');
                });
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
        obtener_cantidad_ordenada: function (indexp, id_tienda) {
            try {
                return this.productos[indexp].ORDENADO[id_tienda].ORDENADO;
            } catch (error) {
                return 0;
            }  
        },
        obtener_compra: function (id_tienda) {
            try {
                return this.total_compras[id_tienda].ORDENADO;
            } catch (error) {
                return 0;
            }
        },
        obtener_sum_compra: function (id_tienda) {
            try {
                return this.sum_compras[id_tienda].PAGADO;
            } catch (error) {
                return 0;
            }
        },
        number_to_currency: function (number) {
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
              });
            return formatter.format(number);
        },
        obtenerFacturas: async function(folio){
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_facturas/orden_compra/provision_entradas/?folio="+folio)
            .then(response => {
                //console.log(response);
                this.facturas = response.data.data;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        facturaEditar: async function(factura, tienda, orden){//GET INFO DE FACTURA A EDITAR
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_data_factura/provision_entradas/antes_actualizar/?orden="+orden+"&factura="+factura+"&tienda="+tienda)
            .then(response => {
                //console.log(response);
                this.odcEditar = response.data.data.INFORMACION[0];
                this.facturaAnterior = response.data.data.FACTURA_BEFORE;
                $("#modalEditar").show();
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        editarFactura: async function(){
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Se cambiará la factura para esta orden de compra",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, cambiar factura',
                cancelButtonText: 'Salir'
            }).then(result => {
                if(result.isConfirmed){
                    KTApp.block('#card_body', {
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Cargando...'
                    });
                    axios.put(GLOBAL_APISERVER + "/private/supersoya/update_factura/provision_entradas/?facturaN="+this.odcEditar.DPFOLIO+"&odc="+this.odcEditar.ATMREF+"&facturaV="+this.odcEditar.FACT_ANT+"&tienda="+this.odcEditar.TCLAVE)
                    .then(response => {
                        console.log(response);
                        if(response.data.response == "success"){
                            let facturaNueva = response.data.data;
                            //Generación de archivo TXT
                            var a = document.createElement('a');
                            let text = "";
                            //Anterior
                            text += "P" + "\t" + this.facturaAnterior[0].xmlFecha + "\t" + "3" + "\t" + "10 1 0" + "\t" + "Entradas de mercancías " + this.facturaAnterior[0].xmlFecha + "\t" + "anterior" + "\t\t\t" + "\n";
                            this.facturaAnterior.forEach(elem => {
                                text += "M1 500001000" + "\t" + "F-"+elem.xmlfolio + "\t" + "0 " + elem.xmlsubtotal + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elem.xmlnombre + "\t" + "1 " + elem.xmluuid + "\n";
                                text += "AM " + elem.xmluuid + "\n";
                                if(elem.xmliva != "0.00"){
                                    text += "M1 110001000" + "\t" + "F-"+elem.xmlfolio + "\t" + "0 " + elem.xmliva + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elem.xmlnombre + "\t" + "1 " + elem.xmluuid + "\n";
                                    text += "AM " + elem.xmluuid + "\n";
                                }
                                if(elem.xmlieps != "0.00"){
                                    text += "M1 110001000" + "\t" + "F-"+elem.xmlfolio + "\t" + "0 " + elem.xmlieps + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elem.xmlnombre + "\t" + "1 " + elem.xmluuid + "\n";
                                    text += "AM " + elem.xmluuid + "\n";
                                }
                                text += "M1 110001000" + "\t" + "F-"+elem.xmlfolio + "\t" + "1 " + elem.xmltotal + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elem.xmlnombre + "\t" + "1 " + elem.xmluuid + "\n";
                                text += "AM " + elem.xmluuid + "\n";
                            });
                            //Actual
                            text += "P" + "\t" + facturaNueva[0].xmlFecha + "\t" + "3" + "\t" + "10 1 0" + "\t" + "Entradas de mercancías " + facturaNueva[0].xmlFecha + "\t" + "actual" + "\t\t\t" + "\n";
                            facturaNueva.forEach(elemN => {
                                text += "M1 500001000" + "\t" + "F-"+elemN.xmlfolio + "\t" + "0 " + elemN.xmlsubtotal + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elemN.xmlnombre + "\t" + "1 " + elemN.xmluuid + "\n";
                                text += "AM " + elemN.xmluuid + "\n";
                                if(elemN.xmliva != "0.00"){
                                    text += "M1 110001000" + "\t" + "F-"+elemN.xmlfolio + "\t" + "0 " + elemN.xmliva + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elemN.xmlnombre + "\t" + "1 " + elemN.xmluuid + "\n";
                                    text += "AM " + elemN.xmluuid + "\n";
                                }
                                if(elemN.xmlieps != "0.00"){
                                    text += "M1 110001000" + "\t" + "F-"+elemN.xmlfolio + "\t" + "0 " + elemN.xmlieps + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elemN.xmlnombre + "\t" + "1 " + elemN.xmluuid + "\n";
                                    text += "AM " + elemN.xmluuid + "\n";
                                }
                                text += "M1 110001000" + "\t" + "F-"+elemN.xmlfolio + "\t" + "1 " + elemN.xmltotal + "\t" + "0" + "\t" + "0" + "\t" + "0.0" + "\t" + elemN.xmlnombre + "\t" + "1 " + elemN.xmluuid + "\n";
                                text += "AM " + elemN.xmluuid + "\n";
                            });
                            a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                            a.setAttribute('download', `provision${facturaNueva[0].xmlFecha}-${facturaNueva[0].xmlfolio}.txt`);
                            a.style.display = 'none';
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Factura actualizada correctamente, en breve se descargará el archivo de texto",
                                icon: "success",
                                confirmButtonText: "Aceptar",
                            }).then(result => {
                                if(result.isConfirmed){
                                    location.reload();
                                }
                            });
                        }
                        KTApp.unblock('#card_body');
                    }).catch(error => {
                        console.log(error);
                        KTApp.unblock('#card_body');
                    });
                }
            });
        },
        cerrarModalPDF: function() {
            $("#modalEditar").hide();
            this.odcEditar = {};
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },

});
