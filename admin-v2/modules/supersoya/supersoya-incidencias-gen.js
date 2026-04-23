axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        select_tienda: null,
        select_proveedor: null,
        flag_busqueda: false,
        showFilterProv: false,
        pdfBlob: null,
        incidencias: [],
        incidencias_uni:[],
        orden: {col: null, asc: true},
        tiendas: [],
        proveedores: [],
        fechainicio: 0,
        fechafin: 0,
        nombretienda: "",
        nombreproveedor: "",
        incEditar: {},
        valores: [{"DESC":'Revisada', "VALOR": '0'}, {"DESC":'Se realizó la entrada en tienda', "VALOR": 1}, {"DESC":'Pagada', "VALOR": 2}, {"DESC":'Con incidencia', "VALOR": 3}, {"DESC":'Programada para pago', "VALOR": 4}, {"DESC":'Se solicitó Nota de Crédito', "VALOR": 5}]
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        await this.init_daterange();
        await this.obtenerIncidencias();
        this.cambiarNombreTitulo();
        KTApp.unblock('#card_body');
    },
    methods: {
        init_daterange: async function () {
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
        obtenerIncidencias: async function(){
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
            let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
            console.log(`Fecha inicial ${fecha_ini} fecha final ${fecha_fin}`);
            this.fechainicio = fecha_ini;
            this.fechafin = fecha_fin;
            console.log(this.select_proveedor);
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_one_incidencias_by/rango_fechas/?fi="+fecha_ini+"&ff="+fecha_fin+"&tienda="+this.select_tienda)
            .then(response => {
                console.log(response);
                this.nombretienda = response.data.nombretienda.TNOMBRE;
                console.log("nombre tienda",this.nombretienda);
                //this.nombreproveedor = response.data.nombreproveedor.PRAZON;
                //console.log("nombre proveedor",this.nombreproveedor);
                this.incidencias = response.data.data;
                console.log("incidencias",this.incidencias);
                this.tiendas = response.data.TIENDAS;
                this.proveedores = response.data.PROVEEDORES;
                if(this.incidencias.length > 0){
                    this.showFilterProv = true;
                }
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
            await this.buildSelect();
            await this.buildSelect2();
        },
        cerrarModalPDF: function() {
            $("#modalpdf").hide();
        },
        cerrarModalEditarValor: function() {
            $("#modalEditarValor").hide();
        },
        buildSelect: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_tiendas').select2({
                    placeholder: 'Filtrar por tienda',
                    allowClear: true
                });
                $('#select_tiendas').on("change", function (e) { 
                    th.select_tienda = $(this).val();
                    console.log(th.select_tienda);
                    if(!$(this).val()) {
                        th.flag_busqueda = false;
                    }
                });
            });
        },
        buildSelect2: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_proveedores').select2({
                    placeholder: 'Filtrar por proveedor',
                    allowClear: true
                });
                $('#select_proveedores').on("change", function (e) { 
                    th.select_proveedor = $(this).val();
                    console.log(th.select_proveedor);
                    if(!$(this).val()) {
                        th.flag_busqueda = false;
                    }
                });
            });
        },
        editarValor: function(folio, tclave, pclave){                        
            this.incEditar.FOLIO = folio;
            this.incEditar.TCLAVE = tclave;
            this.incEditar.PCLAVE = pclave;
            //console.log(this.incEditar);
            $("#modalEditarValor").show();
        },
        imprimir: function(){
            moment.locale('es');
            let today = moment().format('DD-MMMM-YYYY HH:mm:ss');
            const doc = new jsPDF({orientation: 'l'});
            doc.setFontSize(15);
            doc.text('Reporte de incidencias', 130, 10);
            doc.setFontSize(10);
            doc.text('Fecha: ' + today, 10, 10);
            doc.setFontSize(15);
            this.incidencias.forEach(incidencia => {
                doc.autoTable({
                    styles: {fontSize: 18, fontStyle: 'bold'},
                    body: [[incidencia.NOMBRE]]
                });
                let head = [['Folio','Factura','Fecha','Fecha pago','TM','R','XML TOTAL','XML SUBOTAL','XML IVA']];
                let body = [];
                incidencia.INCIDENCIAS.forEach(data => {
                    body.push([data.FOLIO, data.FACTURA_DOCUMENTO_INSTANCIA, data.FECHA_INSIDENCIA, data.FECHA_PAGO_INSIDENCIA, data.TM_INSIDENCIA, data.R, data.XML_TOTAL, data.XML_SUBTOTAL, data.XML_IVA]);
                });

                doc.autoTable({
                    head: head,
                    body: body
                });
            });

            document.getElementById('objpdf').data = doc.output("datauristring");
            this.pdfBlob = doc.output("blob");
            $("#modalpdf").show();
        },
        guardar_valor: async function(){
            if(!this.incEditar.VALOR)
                return toastr.error("Selecciona un valor para la incidencia");
            if (this.incEditar.VALOR == '0')
                this.incEditar.VALOR = 0;
            console.log(this.incEditar.VALOR);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/actualizar_valor_incidencia/', this.incEditar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Valor de incidencia actualizado", "success");
                        location.reload();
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
        exportarExcel: async function(){
            moment.locale('es');
            let today = moment().format('DD-MMMM-YYYY HH:mm:ss');
            await (this.today = today);
            let table = document.getElementById("second_table_excel");
            TableToExcel.convert(table, {
                name: 'Reporte incidencias '+today+'.xlsx',
                sheet: {
                    name: 'Incidencias'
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
                case 'fecha':
                    this.incidencias.forEach((incidencia, index) => {
                        this.incidencias[index].INCIDENCIAS.sort( (a,b) => this.ordenadoFechas(a.FECHA,b.FECHA,direccion) );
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
        show_modal_ver_visitas: function(folio,tienda) {
        $("#modal-ver-visitas-label").html("Ver incidencias");
        $("#modal-ver-visitas").modal("show");
        console.log(`Folio: ${folio} tienda: ${tienda}`)
        axios.get(GLOBAL_APISERVER + "/private/supersoya/get_all_incidencias_by_store/?folio="+folio+"&tienda="+tienda)
            .then(response => {
                console.log(response);
                // this.nombretienda = response.data.nombretienda.TNOMBRE;
                // console.log("nombre tienda",this.nombretienda);
                //this.nombreproveedor = response.data.nombreproveedor.PRAZON;
                //console.log("nombre proveedor",this.nombreproveedor);
                this.incidencias_uni = response.data.INSIDENCIAS;
                console.log("incidencias",this.incidencias_uni);
                console.log("incidencias ejemplo",this.incidencias_uni[0]['Clave']);
                // if(this.incidencias.length > 0){
                //     this.showFilterProv = true;
                // }
                //KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });
            
            
        },
    },
});
