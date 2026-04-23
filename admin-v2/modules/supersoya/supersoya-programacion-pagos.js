axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

document.getElementById('acciones-lote').style.display = 'none'

var app = new Vue({
    el: '#vue-content',
    data: {
        select_tienda: null,
        select_proveedor: null,
        select_estado: null,
        flag_busqueda: false,
        showFilterProv: false,
        showFilterProv2: false,
        proveedoresFind: [],
        tiendasFind: [],
        reporteProv: [],
        facturas: [],        
        fecha: null,
        today: "",    
        total: 0,
        selected_items: [],
        interfaces_selected: [],
        folioDB: '',
        folio2DB: '',
        fechaModal: moment().format('YYYY-MM-DD'),            
        fechaModal2: moment().format('YYYY-MM-DD'),     
        importeAcomulado: 0,
        ImporteCadena: "",
        totalReporte: "$0.00",
        facturasIntegracion:[],
        fecha_reporte: '',
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        this.crearFechaReporte();
        //await this.init_daterange();
        this.obtenerFiltroProveedores();
        this.obtenerFiltroTiendas();        
        this.cambiarNombreTitulo();
        KTApp.unblock('#card_body');
        await this.reporteProveedores();
        await this.reporteDetalleIntegracion();
    },
    methods: {    
        operacionTodasLasFacturas: async function(opcion)
        {
            let th = this;
            this.selected_items = [];
            this.interfaces_selected = [];
            this.importeAcomulado = 0;   
            internationalNumberFormat = new Intl.NumberFormat('en-US')
            this.ImporteCadena = internationalNumberFormat.format(this.importeAcomulado);
            $(".checkFactura").each(function(){
                $(this).prop("checked", opcion);
            });
            this.facturas.forEach(factura=>{
                th.seleccionarTodasLasFacturas(factura.Factura,factura.Folio,factura.Prov_Clave,factura.Importe,factura.Num_Cuenta,factura.Tienda_Clave,factura.Proveedor_Banco);
            })
            this.cambiarEstadoMultiple(opcion?"4":"0");
        },
        cambiarEstadoMultiple: async function(step){
            let th = this;
            let request = {
                facturas: this.selected_items                     
            }
            
            await axios.put(GLOBAL_APISERVER + "/private/supersoya/cambiar_estado_facturas/?step=" + step, request)
            .then(response => {
                if(response.data.response === "success") 
                {
                    toastr.success(step == "4"?"Todas las facturas fueron programadas correctamente" : "Todas las facturas fueron pasadas a estado \"REVISADA\" correctamente");
                    th.actualizarTotalAcumulado();
                }
                else {                            
                    toastr.error(response.data.message);
                }
            }).catch(error => {
                console.log(error);
            });

            await this.obtenerFacturasProveedor();
        },
        seleccionarTodasLasFacturas: function(factura,folio,pclave,importe,numCuenta,tclave,banco)
        {
            let id = {'factura':factura,'folio':folio, 'importe' : importe}             
            let idProv={'factura':factura,'folio':folio,'pclave': pclave, 'importe': importe, 'numCuenta': numCuenta, 'tclave': tclave, 'banco': banco}                      
            this.selected_items.push(id);
            this.interfaces_selected.push(idProv); 
        },
        obtenerFiltroProveedores: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_proveedores_programacion_pagos_fechas/")
            .then(response => {                
                this.proveedoresFind = response.data.PROVEEDORES;                              
                this.showFilterProv = true;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
            await this.buildSelect();            
        },
        obtenerFiltroTiendas: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_tiendas_programacion_pagos_fechas/")
            .then(response => {                            
                this.tiendasFind = response.data.TIENDAS;                
                this.showFilterProv = true;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });            
            await this.buildSelect2();
        },
        reporteProveedores: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_reporte_proveedores_programacion_pagos/")
            .then(response => {
                console.log(response);                       
                this.reporteProv = response.data.PROVEEDORES;
                this.totalReporte = response.data.TOTAL;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });            
            await this.buildSelect2();
        },
        reporteDetalleIntegracion: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_reporte_detalles_integracion/")
            .then(response => {
                console.log(response);                       
                this.facturasIntegracion = response.data.FACTURAS;
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });   
        },
        obtenerFacturasProveedor: async function(){
            document.getElementById('acciones-lote').style.display = 'inline-block';
            this.selected_items = [];
            this.interfaces_selected = [];
            this.importeAcomulado = 0;
            this.facturas = [];
            internationalNumberFormat = new Intl.NumberFormat('en-US')
            this.ImporteCadena = internationalNumberFormat.format(this.importeAcomulado);
            if (this.fecha == null) {
                var today = new Date();
                var dd = String(today.getDate()).padStart(2, '0');
                var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
                var yyyy = today.getFullYear();
                this.fecha=yyyy+'-'+mm+'-'+dd;                
            }
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            let th = this;                 
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_facturas_programacion_pagos_fechas2/?fecha="+this.fecha+"&idProv="+this.select_proveedor+"&idTien="+this.select_tienda)//+"&estado="+this.select_estado)
            .then(response => {                
                console.log(response);
                let data = response.data;
                this.importeAcomulado = data.TOTAL.replace(',', '');;      
                internationalNumberFormat = new Intl.NumberFormat('en-US')
                this.ImporteCadena = internationalNumberFormat.format(this.importeAcomulado);
                this.facturas = response.data.FACTURAS;                  
                if (this.facturas.length > 0) {
                    this.showFilterProv2 = true;                    
                }              
                this.showFilterProv = true;                
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
            /*await this.buildSelect();
            await this.buildSelect2();
            this.$forceUpdate();*/
            await this.reporteProveedores();
            await this.reporteDetalleIntegracion();
            
        },
        buildSelect: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_proveedores').select2({
                    placeholder: 'Elige un proveedor',
                    allowClear: true
                });
                $('#select_proveedores').on("change", function (e) { 
                    th.select_proveedor = $(this).val();
                    if(!$(this).val()) {
                        th.flag_busqueda = false;
                    }
                });
            });
        },
        buildSelect2: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_tiendas').select2({
                    placeholder: 'Elige una tienda',
                    allowClear: true
                });
                $('#select_tiendas').on("change", function (e) { 
                    th.select_tienda = $(this).val();
                    if(!$(this).val()) {
                        th.flag_busqueda = false;
                    }
                });
            });
        },                                
        cambiarEstado: async function(opcion, facturaElegida, folioFacturaElegida, importeFacturaElegida)
        {
            let th = this;
            let request = {
                facturas: this.selected_items                     
            }
            let estado = opcion == 0? "4" : "0";
            var indexFacturaElegida = this.facturas.findIndex(function(factura) {
                return factura.Factura ===  facturaElegida && factura.Folio === folioFacturaElegida && factura.Importe.replace(/,/g,"") === importeFacturaElegida;
              });
            await axios.put(GLOBAL_APISERVER + "/private/supersoya/cambiar_estado_facturas/?step="+estado,request)
            .then(response => {
                if(response.data.response === "success") 
                {
                    if(opcion == 0)
                    {
                        toastr.success("Factura programada correctamente");
                        th.facturas[indexFacturaElegida].Estado = "Programada para pago";
                    }  
                    else
                    {
                        toastr.success("Factura pasada a \"REVISADA\" correctamente");
                        th.facturas[indexFacturaElegida].Estado = "Revisada";
                    }
                    th.actualizarTotalAcumulado();
                }
                else {                            
                    toastr.error(response.data.message);
                }
            }).catch(error => {
                console.log(error);
            });
            $("#modal-datos-banco").modal("hide");
            await this.reporteProveedores();
            await this.reporteDetalleIntegracion();
        },
        generarExcel: async function(){
            let table = document.getElementById("table-facturas-fake");
            await TableToExcel.convert(table, {
                name: 'Programacion_de_pagos_Detalle_'+this.fecha+".xlsx",
                sheet: {
                    name: 'Programacion de pagos',
                }
            })
        },
        generarExcel2: async function(){
            let th = this;
            await this.reporteProveedores() .then(async function(){
            let table = document.getElementById("table-facturas2");
            await TableToExcel.convert(table, {
                name: 'Programacion_de_pagos_Totales_'+th.fecha+".xlsx",
                sheet: {
                    name: 'Programacion de pagos'
                }
            })
             });
        },
        generarExcelIntegracion: async function(){
            let th = this;
            await this.reporteProveedores() .then(async function(){
                let table = document.getElementById("tabla-detalles-integracion");
                await TableToExcel.convert(table, {
                    name: 'Programacion_de_pagos_Integracion_'+th.fecha+".xlsx",
                    sheet: {
                        name: 'Programacion de pagos'
                    }
                })
            });
        },          
        reportes: async function () {
            let th = this;
            let tempt = this.select_tienda;
            let tempp = this.select_proveedor;
            let tempe = this.select_estado;
            await this.cambiarEstado();
            //if(this.select_estado==0) this.select_estado=4; else this.select_estado=0;
            this.select_tienda=null;
            this.select_proveedor=null;                            
            await this.obtenerFacturasProveedor();  
            await this.generarExcel2();
                        
            $(document).ready(function(){
                th.generarExcel(); 
            })
            
            this.select_tienda=tempt;
            this.select_proveedor=tempp;  
            //this.select_estado=tempe;
            await this.obtenerFacturasProveedor();
        },
        registrarDatosBancarios: async function(){
            let data = {};
            this.interfaces_selected.forEach(interfaz => {
                let importe = interfaz.importe.replace(/,/g,"");
                if(data.hasOwnProperty(interfaz.pclave)){
                    data[interfaz.pclave]=[data[interfaz.pclave][0]+Number(importe), interfaz.numCuenta, interfaz.pclave];
                } else {
                    data[interfaz.pclave]=[Number(importe), interfaz.numCuenta, interfaz.pclave];
                }
            });            
            let interfacesProgramadas = [];
            Object.keys(data).forEach(item => {
                //console.log(data[item][0]);
                interfacesProgramadas.push({'pclave': data[item][2], 'importe': data[item][0], 'numCuenta': data[item][1]});
            });
            //console.log(interfacesProgramadas);
            let th = this;
            if(this.folioDB == "") return toastr.error("Ingresa un folio")            
            if(this.folio2DB == "") return toastr.error("Ingresa un folio")
            if(this.fechaModal == "") return toastr.error("Selecciona una fecha")
            if(this.fechaModal2 == "") return toastr.error("Selecciona una fecha")
            
            
            let post_data = {                
                FOLIO: this.folioDB,                                
                MOTIVO: 'PAGO A PROVEEDORES',
                FOLIO2: this.folio2DB,
                FECHA1: this.fechaModal,
                FECHA2: this.fechaModal2,
                ARREGLO: interfacesProgramadas
            }
            Swal.fire({
                text: '¿Estás seguro de cambiar de estado las facturas?',
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Sí, continuar'
            }).then(value => {
                if(value.isConfirmed){
                    axios.post(GLOBAL_APISERVER + "/private/supersoya/insertar/pago_bancario/proveedores/",post_data)
                    .then(response => {
                        //console.log(response)
                        if(response.data.response === "success"){
                            th.generacionInterfacesPago(response.data.IDs);
                            th.reportes();
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'Ha sucedido un error, intente más tarde',
                                icon: 'error',
                                showConfirmButton: true,
                                confirmButtonText: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }
                    }).catch(error => {
                        console.log(error)
                    })
                }
            })
        },        
        modalInsertDataBanco: function(){
            let th = this;
            $("#modal-datos-banco").modal("show");

        },
        generacionInterfacesPago: async function(ids){
            let directos = [], interbancarios = [];
            this.folioDB = '';
            this.folio2DB = '';
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/obtener/interfaz/pago_bancario/proveedores/?ids="+ids)
            .then(response => {
                //console.log(response);
                directos = response.data.data.DIRECTOS;
                interbancarios = response.data.data.INTERBANCARIOS;
            }).catch(error => {
                console.log(error)
            });
            if(directos.length == 0 && interbancarios.length == 0) {KTApp.unblock('#card_body'); return toastr.error("No se encontraron datos");}            
            if(directos.length > 0){
                //Creación de TXT para pagos directos
                let a = document.createElement('a');
                let text = "";
                let descargarDirect = false;
                directos.forEach(directo => {                    
                    if (directo.length > 0) { 
                        descargarDirect = true;                       
                        let fechaSeparada = directo[0].FECHA.split('-');
                        let anioDosDecimales = fechaSeparada[0].slice(2);
                        text += "02\t" + "P" + directo[0].PCLAVE + "\t" + directo[0].FOLIO + "\t" + directo[0].NO_CUENTA + "\t" + directo[0].IMPORTE + "\t" + fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\t" + directo[0].CONCEPTO + "\t" + directo[0].FOLIO_ALT + "\t\tx\n";    
                    }                    
                })  
                if (descargarDirect) {
                    a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                    a.setAttribute('download', `PROVEEDORES ${moment().format("DDMMYY")}.txt`);
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }              
            }
            if(interbancarios.length > 0){
                //Creación de TXT para pagos interbancarios
                let a = document.createElement('a');
                let text = "";
                let descargarInter = false;
                interbancarios.forEach(inter => {                    
                    if (inter.length > 0) {
                        descargarInter = true;
                        let fechaSeparada = inter[0].FECHA.split('-');
                        let anioDosDecimales = fechaSeparada[0].slice(2);
                        text += "05\t" + "P" + inter[0].PCLAVE + "\t" + inter[0].FOLIO + "\t" + inter[0].NO_CUENTA + "\t" + inter[0].IMPORTE + "\t" + fechaSeparada[2]+""+fechaSeparada[1]+""+anioDosDecimales + "\t" + inter[0].CONCEPTO + "\t" + inter[0].FOLIO_ALT + "\t\t" + moment(inter[0].FECHA_2).format('DDMMYYYY')
 + "\t\tx\n";    
                    }                    
                })
                if (descargarInter) {
                    a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                    a.setAttribute('download', `INTERBANCARIAS ${moment().format("DDMMYY")}.txt`);
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }
            }
            KTApp.unblock('#card_body');            
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        insertarPagosProgramados: async function(){
            this.interfaces_selected.forEach(interfaz => {
                let importe = interfaz.importe.replace(/,/g,"");
                interfaz.importe = importe;
            });
            let estado = 0;
            if(this.select_estado == false || this.select_estado == 0){
                estado = 0;
            }else{
                estado = 1;
            }
            let th = this;
            let post_data = {
                ESTADO: estado,
                FACTURAS: this.interfaces_selected
            };
            Swal.fire({
                text: '¿Estás seguro de cambiar de estado las facturas?',
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Sí, continuar'
            }).then(value => {
                if(value.isConfirmed){
                    axios.post(GLOBAL_APISERVER + "/private/supersoya/insert_facturas_programados/historico/", post_data)
                    .then(response => {
                        if(response.data.response === "success"){
                            th.reportes();
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'Ha sucedido un error, intente más tarde',
                                icon: 'error',
                                showConfirmButton: true,
                                confirmButtonText: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                }
            })
        },

        handleSelectedItems: async function(factura, folio, pclave, importe, numCuenta, tclave, banco){
            let th = this;
            this.interfaces_selected = [];
            this.selected_items = [];
            var checkboxFacturaElegida = $(document.getElementById(("F-"+factura+"-"+folio+"-"+importe)));
            //var estadoFacturaElegida = $(document.getElementById(("Estado-"+factura+"-"+folio+"-"+importe)));
            let id = {'factura':factura,'folio':folio, 'importe' : importe}
            importe = importe.replace(/,/g,"");
            let idProv={'factura':factura,'folio':folio,'pclave': pclave, 'importe': importe, 'numCuenta': numCuenta, 'tclave': tclave, 'banco': banco}                      
            
            this.interfaces_selected.push(idProv);
            this.selected_items.push(id);

            if(checkboxFacturaElegida.prop("checked") == true)
            {
                checkboxFacturaElegida.prop("checked", true);
                this.cambiarEstado(0, factura, folio, importe);
                
            }
            else
            {
                checkboxFacturaElegida.prop("checked", false);
                
                this.cambiarEstado(1, factura, folio, importe);
            }
        },

        actualizarTotalAcumulado: async function(){
            if (this.fecha == null) {
                var today = new Date();
                var dd = String(today.getDate()).padStart(2, '0');
                var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
                var yyyy = today.getFullYear();
                this.fecha=yyyy+'-'+mm+'-'+dd;                
            } 
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_facturas_programacion_pagos_fechas2/?fecha="+this.fecha+"&idProv="+this.select_proveedor+"&idTien="+this.select_tienda)//+"&estado="+this.select_estado)
            .then(response => {                
                console.log(response);
                let data = response.data;
                this.importeAcomulado = data.TOTAL.replace(',', '');;      
                internationalNumberFormat = new Intl.NumberFormat('en-US')
                this.ImporteCadena = internationalNumberFormat.format(this.importeAcomulado);
            }).catch(error => {
                console.log(error);
            });
        },
        descargarReporte: async function(){
            toastr.success("Descargando reporte");;
            await this.generarExcel2();
            //await this.generarExcel();
            await this.generarExcelIntegracion();
        },

        crearFechaReporte: function(){
            const fecha = new Date()
            const nombresMeses = [
                'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
              ];
            const dia = fecha.getDate();
            const mes = nombresMeses[fecha.getMonth()];
            const anio = fecha.getFullYear();

            this.fecha_reporte = `${dia} de ${mes} de ${anio}`;
        }
    },
});

