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
        borradores: [],
        total_compras: {},
        sum_compras: {},
        sum_total_compras: {},
        td_selected: "",
        vistas: [],
        folioSelected: "",
        dataExport: {},
        pdfBlob: null,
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
        obtener_ordenes_de_compras_by_proveedor: async function() {
            this.folioSelected = "";
            this.pdfBlob = null;
            try {
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let fecha_ini = `${$('#date_range_picker').data('daterangepicker').startDate.format("YYYY-MM-DD")}`;
                let fecha_fin = `${$('#date_range_picker').data('daterangepicker').endDate.format("YYYY-MM-DD")}`;
                let params = {
                    proveedor: this.select_proveedor,
                    fecha_ini,
                    fecha_fin
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/ordenes_de_compras_by_proveedor/`, { params });
                console.log("response",response);
                let { data: ordenes = [] } = response.data;
                console.log("response borrador",response.data.borrador);             
                this.borradores = response.data.borrador;
                console.log("borradores",this.borradores);
                this.ordenes = ordenes;
                console.log("ordenes",this.ordenes);
                this.productos = [];
                this.tiendas = [];
                this.total_compras = {};
                this.sum_compras = {};
                this.sum_total_compras = {};
                $('#kt_select2_1').select2({
                    placeholder: "Elije un proveedor"
                });
                this.$nextTick(async () => {
                    KTApp.unblock('#card_body');
                })
                this.flag_busqueda = true;
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
        obtener_orden_compra: async function(folio, index) {
            try {
                this.flag_busqueda = false;
                this.ordenes = this.ordenes.map((e) => e.SELECTED ? {...e, SELECTED: false} : e);
                this.ordenes[index].SELECTED = true;
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let params = {
                    id_proveedor: this.select_proveedor,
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
              Td=this.productos[indexp].ORDENADO[id_tienda].ORDENADO;
              if (Td==0){
                return null;
              } else{
                return Td;
              }
          } catch (error) {
              return null;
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
        cancelarOrden: async function(folio){
            await Swal.fire({
                title: '¿Estás seguro?',
                text: "La orden con folio "+folio+" será cancelada",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, cancelar orden',
                cancelButtonText: 'Salir'
              }).then((result) => {
                if (result.isConfirmed) {
                    axios.put(GLOBAL_APISERVER + "/private/supersoya/cancelar_orden/change/status/?folio="+folio)
                    .then(response => {
                        if(response.data.response == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'Orden de compra cancelada correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(result => {
                                if(result.isConfirmed){
                                    location.reload();
                                }
                            });
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se pudo cancelar la orden de compra, intente de nuevo',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                }
              })
        },
        enviarCorreo() {
            let email = this.dataExport.PROVEEDOR[0].EMAIL.trim();
            if(email == ''){
                Swal.fire({
                    title: "¡Atención!",
                    text: 'Este proveedor no tiene un email registrado.',
                    icon: 'error'
                });
                return;
            }
            Swal.fire({
                title: "Enviar reporte",
                text: `¿Quieres enviar este reporte a ${email}?`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if(result.isConfirmed){

                    let formData = new FormData();
                    formData.append('email', email);
                    formData.append('file', this.pdfBlob, "Reporte.pdf");
                    axios.post(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/correo_proveedor/`, formData, { headers: { 'Content-Type': 'multipart/form-data' } }).
                    then( response => {
                        if(response.data.response == "success"){
                            Swal.fire({
                                title: "¡Excelente!",
                                text: 'El correo ha sido enviado',
                                icon: 'success',
                            });
                        }
                        else { 
                            Swal.fire({
                                title: "¡Atención!",
                                text: 'Ocurrió un error al enviar el correo. Inténtalo de nuevo más tarde o ponte en contacto con el administrador.',
                                icon: 'error',
                            });
                        }
                    })
                    console.log("enviando correo...");
                }
            });
        },
        cerrarModalPDF: function() {
            $("#modalpdf").hide();
        },
        imprimir: function() {
            $("#modalpdf").show();
            const doc = new jsPDF({orientation: 'l'});
            doc.autoTable( {
                head: [['Proveedor', 'Clave', 'ODC', 'Vigencia']],
                body: [
                  [this.dataExport.PROVEEDOR[0].NOMBRE, this.dataExport.PROVEEDOR[0].CLAVE, this.folioSelected, `${this.dataExport.PROVEEDOR[0].FECHA_INICIO.replace(/-/g, "/")} al ${this.dataExport.PROVEEDOR[0].FECHA_FIN.replace(/-/g, "/")}`],
                ],
            });


            this.dataExport.TIENDAS.forEach(tienda => {

                let head = [
                    ['Tienda:', tienda.NOMBRE_TIENDA,'','','','','',''],
                    ['Clave SuperSoya', 'Código de Barras', 'Descripción', 'Unidad', 'Empaque', 'Cantidad', 'Costo', 'Total']
                ];
                let body = [];
                let foot = [
                    [`Total ${tienda.NOMBRE_TIENDA}:`, '','','','',this.dataExport.TOTAL_COMPRAS[tienda.ID_TIENDA].ORDENADO,'',this.dataExport.SUM_COMPRAS[tienda.ID_TIENDA].PAGADO]
                ]

                this.dataExport.PRODUCTOS.forEach(producto => {
                    let cantidad = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].isaldo : 0;
                    let costo_total = producto.ORDENADO[tienda.ID_TIENDA] ? parseFloat(producto.ORDENADO[tienda.ID_TIENDA].msc).toFixed(2) : '0.00';

                    body.push( 
                        [producto.ID_PRODUCTO, String(producto.ID_PRODUCTO).padStart(13, '0'), producto.NOMBRE_PRODUCTO, producto.EMPAQUE_PRODUCTO, producto.UNIDAD_PRODUCTO, cantidad, `$${producto.COSTO_PRODUCTO}`, `$${costo_total}`] 
                    );
                    
                });

                doc.autoTable( {
                    head: head,
                    body: body,
                    foot: foot
                });

            });

            doc.autoTable( {
                head: [
                    ['Total del pedido', ''],
                    ['Cantidad', 'Costo']
                ],
                body: [
                    [this.dataExport.SUM_TOTAL.TOTAL_SUM_PRODUCTOS,`$${this.dataExport.SUM_TOTAL.TOTAL_SUMA_COMPRAS}`]
                ],
            });

            //abriría en una nueva pestaña, no funciona
            //doc.output('datauri');
            
            document.getElementById('objpdf').data = doc.output("datauristring");
            this.pdfBlob = doc.output("blob");
            //doc.save("a4.pdf");
        },
        abrirModalExportadoEspecial() {
            $("#modal_exportado_especial").show();
        },
        exportarExcel: async function() {

            const workbook = new ExcelJS.Workbook();
            workbook.creator = 'Clever';
            workbook.calcProperties.fullCalcOnLoad = true;
            workbook.addWorksheet('Hoja 1', {properties:{}});
            const worksheet = workbook.getWorksheet('Hoja 1');

            //tamaño de columnas
            worksheet.getColumn('A').width = 10;
            worksheet.getColumn('B').width = 18;
            worksheet.getColumn('C').width = 34;
            worksheet.getColumn('D').width = 9;

            //bordes
            const bordesEstilo = {top:{style: 'thin'},left:{style: 'thin'},bottom:{style: 'thin'},right:{style: 'thin'}};
            //alineaciones
            const alinearIzq = {vertical: 'middle', horizontal: 'left'};
            const alinearDer = {vertical: 'middle', horizontal: 'right'};
            const alinearCnt = {vertical: 'middle', horizontal: 'center'};

            const ajustarTxtAlinearCnt = {vertical: 'middle', horizontal: 'center', wrapText: 'true'};

            worksheet.getColumn('B').alignment = alinearDer;
            worksheet.getColumn('H').numFmt = '$#,##0.00';
            worksheet.getColumn('I').numFmt = '$#,##0.00';
            
            //espacio para el logo
            worksheet.mergeCells('A2:B3');
            //espacio para otros datos
            worksheet.mergeCells('D2:G2');
            worksheet.mergeCells('D3:G3');
            //datos header
            let odcHeader = {
                C2: "Proveedor",
                D2: this.dataExport.PROVEEDOR[0].NOMBRE,
                H2: this.dataExport.PROVEEDOR[0].CLAVE,
                C3: `ODC - ${this.folioSelected}`,
                D3: `Vigencia: ${this.dataExport.PROVEEDOR[0].FECHA_INICIO.replace(/-/g, "/")} al ${this.dataExport.PROVEEDOR[0].FECHA_FIN.replace(/-/g, "/")}`
            };
            let odcHeaderAlinear = {
                C2: alinearDer, D2: alinearIzq,
                C3: alinearDer, D3: alinearIzq
            }

            for(const property in odcHeader) {
                let cell = worksheet.getCell(property);
                cell.value = odcHeader[property];
                cell.border = bordesEstilo;
                cell.alignment = odcHeaderAlinear[property];
            }

            worksheet.getRow(2).font = {bold: true};
            worksheet.getRow(3).font = {bold: true};

            const productosBordes = [1,2,3,4,5,6,8,9];

            let fila = 6;
            this.dataExport.TIENDAS.forEach(tienda => {
                //fila, columna
                let row  = worksheet.getRow(fila);
                let values = ["Tienda:", tienda.NOMBRE_TIENDA];
                row.values = values;
                row.font = {bold: true};
                worksheet.getCell(fila,1).alignment = alinearDer;
                worksheet.getCell(fila,1).border = bordesEstilo;
                worksheet.getCell(fila,2).border = bordesEstilo;
                fila++;

                row  = worksheet.getRow(fila);
                row.values = ["Clave SuperSoya", "Código de Barras", "Descripción", "Unidad", "Empaque", "Cantidad", "", "Costo", "Total"];
                row.font = {bold: true};
                productosBordes.forEach(elem => {
                    worksheet.getCell(fila,elem).border = bordesEstilo;
                })
                row.alignment = ajustarTxtAlinearCnt;
                fila++;

                this.dataExport.PRODUCTOS.forEach(producto => {
                    let cantidad = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].isaldo : 0;
                    let costo_total = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].msc : '0';

                    let row  = worksheet.getRow(fila);
                    let values = [parseInt(producto.ID_PRODUCTO), String(producto.ID_PRODUCTO).padStart(13, '0'), producto.NOMBRE_PRODUCTO, producto.EMPAQUE_PRODUCTO, parseInt(producto.UNIDAD_PRODUCTO), parseInt(cantidad), '', parseFloat(producto.COSTO_PRODUCTO), parseFloat(costo_total)];

                    row.values = values;
                    worksheet.getCell(fila,1).alignment = alinearCnt;
                    worksheet.getCell(fila,2).alignment = alinearCnt;
                    productosBordes.forEach(elem => {
                        worksheet.getCell(fila,elem).border = bordesEstilo;
                    })
                    fila++;
                    
                });

                row  = worksheet.getRow(fila);
                worksheet.getCell(fila,3).border = bordesEstilo;
                worksheet.getCell(fila,6).border = bordesEstilo;
                values = [];
                values[3] = `Total ${tienda.NOMBRE_TIENDA}:`;
                values[6] = parseInt(this.dataExport.TOTAL_COMPRAS[tienda.ID_TIENDA].ORDENADO);
                row.values = values;
                row.font = {bold: true};
                worksheet.getCell(fila,3).alignment = alinearDer;
                worksheet.getCell(fila,3).border = bordesEstilo;
                worksheet.getCell(fila,6).border = bordesEstilo;
                fila += 2;

            });

            row  = worksheet.getRow(fila);
            worksheet.getCell(fila,3).border = bordesEstilo;
            worksheet.getCell(fila,6).border = bordesEstilo;
            worksheet.getCell(fila,9).border = bordesEstilo;
            values = [];
            values[3] = 'Total del pedido:';
            values[6] = parseInt(this.dataExport.SUM_TOTAL.TOTAL_SUM_PRODUCTOS);
            values[9] = parseFloat(this.dataExport.SUM_TOTAL.TOTAL_SUMA_COMPRAS);
            row.values = values;
            row.font = {bold: true};
            worksheet.getCell(fila,3).alignment = alinearDer;
            worksheet.getCell(fila,3).border = bordesEstilo;
            worksheet.getCell(fila,6).border = bordesEstilo;
            worksheet.getCell(fila,9).border = bordesEstilo;

            workbook.xlsx.writeBuffer().then(data => {
                const blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8' }); 
                let blobURL = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.download = "Supersoya ODC";
                a.href = blobURL;
                document.body.appendChild(a);
                a.click();
                a.remove();
            });
        },
        exportarEspecial: async function(id_tienda) {
            if(this.select_proveedor === "") return;
            var a = document.createElement('a');

            let tienda = this.dataExport.TIENDAS.find(elem => elem.ID_TIENDA == id_tienda);

            if(this.select_proveedor == 1) {

                let dataset = [];

                this.dataExport.PRODUCTOS.forEach(producto => {
                    let cantidad = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].isaldo : 0;
                    //let costo_total = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].msc : '0';
                    if(cantidad > 0){
                        dataset.push([producto.ID_PRODUCTO, parseInt(cantidad), parseFloat(producto.COSTO_PRODUCTO)]);
                    }
                    
                });


                let text = "";
                dataset.forEach(elem => {
                    let col = elem[0].toString();
                    text += col.padEnd(40);
                    text += 'PIEZA  0.0000000   0.00000000                                       1       ';
                    col = elem[1].toFixed(8);
                    text += col.padStart(13);
                    col = elem[2].toFixed(8);
                    text += col.padStart(20);
                    text += "\n";
                });
    
                
                a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
                a.setAttribute('download', `${this.folioSelected}-${tienda.NOMBRE_TIENDA}.txt`);
            }
            else {


                let dataset = [];

                this.dataExport.PRODUCTOS.forEach(producto => {
                    let cantidad = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].isaldo : 0;
                    //let costo_total = producto.ORDENADO[tienda.ID_TIENDA] ? producto.ORDENADO[tienda.ID_TIENDA].msc : '0';
                    if(cantidad > 0){
                        dataset.push([parseInt(producto.ID_CLAVE_PROV), parseInt(cantidad), producto.EMPAQUE_PRODUCTO, parseFloat(producto.COSTO_PRODUCTO)]);
                    }
                    
                });
                
                const workbook = new ExcelJS.Workbook();
                workbook.creator = 'Clever';
                workbook.addWorksheet(`${tienda.NOMBRE_SMN}`, {properties:{}});
                const worksheet = workbook.getWorksheet(`${tienda.NOMBRE_SMN}`);//nombre del libro, eg TI027-2
                //tamaño de columnas
                worksheet.getColumn('A').width = 14;
                worksheet.getColumn('B').width = 7;
                worksheet.getColumn('C').width = 14;
                worksheet.getColumn('D').width = 7;

                let fila = 1;
                dataset.forEach(elem => {
                    let row  = worksheet.getRow(fila);
                    let values = elem;
                    row.values = values;
                    fila++;
                });

                let data = await workbook.xlsx.writeBuffer();
                const blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8' }); 
                let blobURL = URL.createObjectURL(blob);
                //var a = document.createElement('a');
                a.download = `${tienda.NOMBRE_SMN}`;
                a.href = blobURL;
            }
            
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();
            a.remove();
            
        }, 
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        editarOrdenCompra: function(folio){
            Swal.fire({
                title: '¿Estas seguro?',
                text: "La orden con folio "+folio+" será editada",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Editar',
                cancelButtonText: 'Cancelar'
                }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "./?view=supersoya-solicitar-compras&menu=supersoya-solicitar-compras?&id_proveedor="+this.select_proveedor+"&folio="+folio+"&nueva=false";
                }
                });
        },
        editarBorrador: function(folio){
            window.location = "./?view=supersoya-solicitar-compras&menu=supersoya-solicitar-compras?&id_borrador="+folio+"&id_proveedor="+this.select_proveedor+"&nueva=false";                
        },
    },

});
