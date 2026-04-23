axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        select_proveedor: null,
        flag_busqueda: false,
        showFilterProv: false,
        proveedoresFind: [],
        facturas: [],
        articulosFact: [],
        filaSelect: '',
        pdfBlob: null,
        today: "",
        downloadExcel: false,
        orden: {col: null, asc: true},
        estados: [],
        selectEstado: null,
        tiendas: [],
        selectTienda: null,
        fechaini: 0,        
        facturaRevision: {},     
        factEditar: {},
        facturaEditar: {},
        facturaCargaXML: {},
        valores: [{"DESC":'Revisada', "VALOR": '0'}, {"DESC":'Se realizó la entrada en tienda', "VALOR": 1}, {"DESC":'Pagada', "VALOR": 2}, {"DESC":'Con incidencia', "VALOR": 3}, {"DESC":'Programada para pago', "VALOR": 4}, {"DESC":'Se solicitó Nota de Crédito', "VALOR": 5}],
        facturaXMLSelected: false,
        initDropzone: false
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        await this.init_daterange();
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
        this.$nextTick(() => {
            $('#select_estados').select2({
                placeholder: 'Selecciona un estado',
                allowClear: true
            });
            $('#select_estados').on("change", function (e) { 
                th.selectEstado = $(this).val();
                if(!$(this).val()) {
                    th.flag_busqueda = false;
                }
            });
        });
        this.$nextTick(() => {
            $('#select_tienda').select2({
                placeholder: 'Selecciona una tienda',
                allowClear: true
            });
            $('#select_tienda').on("change", function (e) { 
                th.selectTienda = $(this).val();
                if(!$(this).val()) {
                    th.flag_busqueda = false;
                }
            });
        });
        this.cargaEsatdos();
        await this.obtenerTiendas();
        await this.obtenerProveedores();
        //await this.obtenerFacturasProveedor();
        this.showFilterProv = true;
        KTApp.unblock('#card_body');
        this.cambiarNombreTitulo();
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
                    'Últimos 60 dias': [moment().subtract(59, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Mes pasado': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end, '');
        },
        obtenerFacturasProveedor: async function(){
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            this.flag_busqueda = true;
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            this.fechaini = fecha_ini;
            this.fechafin = fecha_fin;
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_facturas_proveedores_rango_fechas/?fi="+fecha_ini+"&ff="+fecha_fin+"&id="+this.select_proveedor+"&estado="+this.selectEstado+"&tienda="+this.selectTienda)
            .then(response => {
                console.log(response);
                this.facturas = response.data.data;
                this.showFilterProv = true;
                this.facturaCargaXML = {};
                this.facturaXMLSelected = false;
                let checkboxs = document.querySelectorAll('[class=checkfact]');
                checkboxs.forEach(check=>{
                    check.checked = false;
                });
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
        },
        editarEstado: function(folio, tclave, factura){      
            this.facturaEditar = {};                  
            this.facturaEditar.FOLIO = folio;
            this.facturaEditar.TCLAVE = tclave;
            this.facturaEditar.FACTURA = factura;
            //console.log(this.facturaEditar);
            $("#modalEditarEstado").show();
        },
        guardar_estado: async function(){
            let th = this;
            if(!this.facturaEditar.VALOR)
                return toastr.error("Selecciona un estado para la factura");
            if (this.facturaEditar.VALOR == '0')
                this.facturaEditar.VALOR = 0;
            //console.log(this.facturaEditar);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/actualizar_estado_factura/', this.facturaEditar
                ).then(function(response) {
                    //console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Estado de la factura actualizado", "success");
                        th.facturaEditar = {};
                        th.obtenerFacturasProveedor();
                        th.cerrarModalEditarEstado()
                        // location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                        console.log(response.data.error);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });               
        },
        seleccionarFactura: function(folio, tclave, factura, index, indice){
            let checkboxs = document.querySelectorAll('[class=checkfact]');
            checkboxs.forEach(check=>{                    
                    //console.log(check.id);
                    if (check.id != 'checkfact'+index+'-'+indice) {
                        check.checked = false;
                    }
            });
            if(this.facturaCargaXML.FOLIO == folio && this.facturaCargaXML.FACTURA == factura && this.facturaCargaXML.TCLAVE == tclave){
                this.facturaCargaXML = {};
                this.facturaXMLSelected = false;
            } else {
                this.facturaCargaXML = {};
                this.facturaCargaXML.FOLIO = folio;
                this.facturaCargaXML.TCLAVE = tclave;
                this.facturaCargaXML.FACTURA = factura;
                this.facturaXMLSelected = true;
            }            
            console.log(this.facturaCargaXML);
        },
        cargarXML: function(){           
            let th = this; 
            if (this.initDropzone == false)
            {
                this.dropzone_facturas= new Dropzone('#dropzone_facturas',{
                    url: GLOBAL_APISERVER + '/private/supersoya/update_facturas_xml/?tclave='+this.facturaCargaXML.TCLAVE+'&factura='+this.facturaCargaXML.FACTURA+'&folio='+this.facturaCargaXML.FOLIO, // Set the url for your upload script location
                    paramName: "myFile", // The name that will be used to transfer the file
                    maxFiles: 1,
                    // maxFilesize:100, 
                    addRemoveLinks: true,
                    //autoQueue: false, // Make sure the files aren't queued until manually added
                    headers: {
                        'token': GLOBAL_TOKEN,
                        'sesion': GLOBAL_SESION
                    },
                    acceptedFiles: ".xml",
                    success: function(file, response) {
                        console.log(response);                         
                    },
                    complete: function() {                    
                        KTApp.unblockPage();
                        Swal.fire({
                            title: "¡Excelente!",
                            html: `<p>La facturas se cargó correctamente.<br>Comenzará el proceso de provisión de factura.</p>`,
                            icon: "success",
                            confirmButtonText: "Ok",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                th.facturaCargaXML = {};
                                th.facturaXMLSelected = false;
                                th.obtenerFacturasProveedor();
                                th.elimiar_archivo();
                                th.cerrarModalCargarXML();
                                // location.reload();
                            }
                        });                                            
                    },
                    sending: function(file, xhr, formData) {
                        KTApp.blockPage({
                          overlayColor: 'red',
                          state: 'warning', // a bootstrap color
                          size: 'lg' //available custom sizes: sm|lg
                        });
                    },
                    error: function(file, message){
                        KTApp.blockPage({
                            overlayColor: 'red',
                            state: 'warning', // a bootstrap color
                            size: 'lg' //available custom sizes: sm|lg
                          });
                        if(th.dropzone_facturas.files.length > 1){
                            window.stop();
                            KTApp.unblockPage();
                            Swal.fire({
                                title: "Error",
                                html: `<p>Solo se permite la subida de una factura</p><p>Inténtalo de nuevo</p>`,
                                icon: "error",
                                confirmButtonText: "Aceptar"
                            }).then(result => {
                                if(result.isConfirmed){
                                    //th.elimiar_archivo();
                                    //window.stop();
                                    location.reload();
                                }
                            });
                        }
                    }
                });
                this.button_quitar_archivo = $('#remove_file_dropzone');
                this.dropzone_facturas.on("addedfile", function(file) {
                    th.button_quitar_archivo.removeClass("d-none");
                });         
                this.initDropzone = true; 
            }
            else
            {
                this.dropzone_facturas.options.url = GLOBAL_APISERVER + '/private/supersoya/update_facturas_xml/?tclave='+this.facturaCargaXML.TCLAVE+'&factura='+this.facturaCargaXML.FACTURA+'&folio='+this.facturaCargaXML.FOLIO;
            }
                 
            $("#modalCargarXML").show();
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_facturas.removeAllFiles(true);
        },
        revision: function(idTiend){    
            this.facturaRevision = {};
            this.facturaRevision.TIENDA = idTiend;            
            //console.log(this.incEditar);
            $("#modalRevision").show();
        },
        guardar_valor: async function(){
            let th = this;
            if(!this.facturaRevision.NOTACREDITO)
                return toastr.error("Ingresa una Nota de Crédito");
            if(!this.facturaRevision.FOLIOREF)
                return toastr.error("Ingresa un Folio de Referencia");
            if(!this.facturaRevision.IMPORTE)
                return toastr.error("Ingresa un Importe Total");
            console.log(this.facturaRevision);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/asociar_factura_nota_credito/', this.facturaRevision
                ).then(function(response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Nota de Crédito asociada correctamente", "success");
                        th.facturaRevision = {};
                        th.obtenerFacturasProveedor();
                        th.cerrarModalRevision();
                        // location.reload();
                    }
                    else{
                        toastr.error(response.data.message);                        
                    }
                })
                .catch(function(error){
                    console.log(error);
                });               
        },
        cerrarModalRevision: function() {
            $("#modalRevision").hide();
        },
        cerrarModalEditarEstado: function() {
            $("#modalEditarEstado").hide();
        },
        cerrarModalCargarXML: function() {
            $("#modalCargarXML").hide();
        },
        editarFactura: function(folio, factura){ 
            this.factEditar={};
            this.factEditar.FOLIO = folio;
            this.factEditar.FACTURA = factura;            
            //console.log(this.factEditar);
            $("#modalEditarFactura").show();
        },
        guardar_factura: async function(){
            let th = this;
            if(!this.factEditar.NVAFACTURA)
                return toastr.error("Ingresa una factura de referencia");            
            console.log(this.factEditar);
            Swal.fire({
                title: "¿Estás seguro de cambiar la factura?",
                text: "La factura de referencia cambiará",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirmar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    axios.put(GLOBAL_APISERVER + '/private/supersoya/actualizar_documento_factura/', th.factEditar
                    ).then(function(response) {
                        console.log(response);
                        if (response.data.response == "success") {
                            Swal.fire("¡Excelente!", "Factura actualizada", "success");
                            th.factEditar = {};
                            th.obtenerFacturasProveedor();
                            th.cerrarModalEditarFactura();
                            // location.reload();
                        }
                        else{
                            toastr.error(response.data.message);
                            console.log(response.data.error);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    }); 
                }
            });                          
        },
        imprimir: function(){
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            moment.locale('es');
            let today = moment().format('DD-MMMM-YYYY HH:mm:ss');
            $("#modalpdf").show();
            const doc = new jsPDF({orientation: 'l'});
            doc.setFontSize(15);
            doc.text('Periodo: ' + fecha_ini + " a " + fecha_fin, 100, 10);
            doc.setFontSize(10);
            doc.text('Fecha: ' + today, 10, 10);
            doc.setFontSize(15);            
            this.facturas.forEach(factura => {
                doc.autoTable({
                    styles: {fontSize: 18, fontStyle: 'bold'},
                    body: [[factura.NOMBRE]]
                });
                let head = [['Fecha','Fecha Timb.','Tienda','TM','Factura','Folio','Subtotal','I.V.A.', 'IEPS', 'Total','XML UUID', 'Estado']];
                let body = [];                
                if(factura.FACTURA[0]){
                    factura.FACTURA[0].forEach(data => {                        
                        data.Subtotal = data.Subtotal.toLocaleString('es-MX', {style: 'decimal', minimumFractionDigits: 2, useGrouping: true});              
                        data.IVA = data.IVA.toLocaleString('es-MX', {style: 'decimal', minimumFractionDigits: 2, useGrouping: true});              
                        data.IEPS = data.IEPS.toLocaleString('es-MX', {style: 'decimal', minimumFractionDigits: 2, useGrouping: true});                    
                        body.push([data.Fecha, data.Fecha_Timb, data.Tienda, data.TM, data.Factura, data.Folio, data.Subtotal, data.IVA, data.IEPS, data.Total, data.XML_UUID, data.Estado]);
                    });
                }               
                doc.autoTable({
                    head: head,
                    body: body,
                    styles: {
                        fontSize: 8
                    }
                });
            });

            document.getElementById('objpdf').data = doc.output("datauristring");
            this.pdfBlob = doc.output("blob");
        },
        exportarExcel: async function(){
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            moment.locale('es');
            let today = moment().format('DD-MMMM-YYYY HH:mm:ss');
            await (this.today = today);
            let table = document.getElementById("table-facturas-excel");
            TableToExcel.convert(table, {
                name: 'Facturas de '+fecha_ini+' a '+fecha_fin+'.xlsx',
                sheet: {
                    name: 'Facturas'
                }
            });
        },
        cerrarModalPDF: function() {
            $("#modalpdf").hide();
        },
        cerrarModalEditarFactura: function() {
            $("#modalEditarFactura").hide();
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
                case 'fecha':
                    this.facturas.forEach((factura, index) => {
                        this.facturas[index].FACTURA.sort( (a,b) => this.ordenadoFechas(a.Fecha,b.Fecha,direccion) );
                    });
                    break;
                default:
                    break;
            }


        },
        ordenadoFechas: function(a,b, direccion){
            if(direccion === 'asc')
                return a.localeCompare(b);
            else
                return b.localeCompare(a);
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        cargaEsatdos: function(){
            this.estados = [{key: 0, value: 'Revisada'},{key: 1, value: 'Se realizó la entrada en tienda'},{key: 2, value: 'Pagada'},{key: 3, value: 'Con incidencia'},{key: 4, value: 'Programada para pago'},{key: 5, value: 'Se solicitó Nota de Crédito'}];
        },
        obtenerTiendas: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/reporte/tiendas/filtro/")
            .then(response => {
                //console.log(response)
                this.tiendas = response.data;
            }).catch(error =>{
                console.log(error);
            });
        },
        obtenerProveedores: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_all_proveedores/lista_facturas/")
            .then(response => {
                this.proveedoresFind = response.data.data;
            }).catch(error => {
                console.log(error);
            });
        },
        getArticlesInvoice: async function ( TCLAVE, PCLAVE, DPFOLIO, FILA ) {
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_articulos_by_factura/?tclave="+TCLAVE+"&pclave="+PCLAVE+"&dpfolio="+DPFOLIO)
            .then(response => {
                this.articulosFact = response.data.data;
                //console.log(this.articulosFact);
                /* if( this.filaSelect != ''){
                    $("."+this.filaSelect).css("background-color", "inherit");
                } */
                if( this.articulosFact.length > 0 ){
                    this.filaSelect = FILA;
                    /* $("."+this.filaSelect).css("background-color", "#D9ECFF"); */
                }else{
                    toastr.error("No se encontraron artículos relacionados");
                    this.articulosFact = [];
                }
            }).catch(error => {
                console.log(error);
            });
        },
        cerrarCardArticulosFact:function () {
            this.articulosFact = [];
            /* $("."+this.filaSelect).css("background-color", "inherit"); */
        }
    },

});
