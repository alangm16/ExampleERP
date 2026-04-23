axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        tipo_filtro: 'prov',
        tiendas: [],
        select_tienda: null,
        pagos: [],
        hasData: false,
        flag_busqueda: false,
        fechaPago: '',
        total: 0,
        pdfBlob: null,
        noCuentaDB: '',
        folioDB: '',
        importeDB: '',
        folio2DB: '',
        fechaStart: '',
        fechaEnd: '',
        emailProveedor: '',
        referenciaB: '',
        importeCadena: '0.00',
        importeDecimal: 0
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        let th = this;
        await this.obtener_proveedores();
        await this.obtener_tiendas();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Filtrar por proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    th.select_proveedor = null;
                }
            });
        });
        this.$nextTick(() => {
            $('#select_tiendas').select2({
                placeholder: 'Filtrar por tienda',
                allowClear: true
            });
            $("#select_tiendas").on("change", function (e){
                th.select_tienda = $(this).val();
                if(!$(this).val()){
                    th.select_tienda = null;
                }
            })
        });
        KTApp.unblock('#card_body');
        this.cambiarNombreTitulo();

        /* $(document).ready(function(){
            th.actualizarImporteTotal();
        }); */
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
        obtener_tiendas: async function(){
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/reporte/tiendas/filtro/')
            .then(response => {
                //console.log(response)
                this.tiendas = response.data;
            }).catch(error => {
                console.log(error)
            })
        },
        obtenerPagosProveedores: async function(){
            this.pagos = [];
            this.hasData = false;
            this.flag_busqueda = true;
            await this.obtenerEmailProveedor();
            if(this.select_proveedor == null) return toastr.error("Elije un proveedor");
            //if(this.fechaPago == "") return toastr.error("Selecciona una fecha de pago");
            if(this.tipo_filtro == 'prov_tienda' && this.select_tienda == null) return toastr.error("Elije una tienda");
            if(this.tipo_filtro == 'prov') this.select_tienda = null;
            KTApp.block('#card_body', {
                overlayColor: '#000000',
                state: 'primary',
                message: 'Cargando...'
            });
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/obtener/pagos/proveedores/filtros/?proveedor='+this.select_proveedor+"&tienda="+this.select_tienda+"&fecha="+this.fechaPago)
            .then(response => {
                //console.log(response)
                if(response.data.response === "success"){
                    this.pagos = response.data.data.PAGOS;
                    //this.total = response.data.data.TOTAL[0].TOTAL;
                    this.total = response.data.data.TOTAL;
                    this.pagos.forEach(pago => {
                        let fechaIFormat = pago.FECHA_INGRESO.split("-");
                        pago.FECHA_INGRESO = fechaIFormat[2]+"/"+fechaIFormat[1]+"/"+fechaIFormat[0];
                        let fechaPFormat = pago.FECHA_PAGO.split("-");
                        pago.FECHA_PAGO = fechaPFormat[2]+"/"+fechaPFormat[1]+"/"+fechaPFormat[0];
                    })
                    if(this.pagos.length > 0){
                        this.hasData = true;
                        this.noCuentaDB = this.pagos[0].NO_CUENTA;
                        this.importeDB = this.total;
                        this.importeCadena = this.total;
                    }
                    //this.actualizarImporteTotal();
                }else{
                    Swal.fire({
                        title: 'Error',
                        icon: 'error',
                        text: response.data.error
                    })
                }
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error)
                KTApp.unblock('#card_body');
            })
        },
        descargarExcel: async function(){
            //Creación de nombre para archivo
            let nombre = "proveedor "+this.select_proveedor;
            if(this.select_tienda != null){
                nombre += " tienda "+this.select_tienda
            }
            if(this.fechaPago != ""){
                nombre += " fecha "+this.fechaPago
            }
            let table = document.getElementById("table_pagos");
            TableToExcel.convert(table, {
                name: 'Pago de proveedores '+nombre+".xlsx",
                sheet: {
                    name: 'Pago de proveedores'
                }
            })
        },
        pagarCompras: async function(){
            if(this.referenciaB == "") return toastr.error("Ingresa la referencia bancaria");
            let th = this;
            Swal.fire({
                text: '¿Estás seguro de marcar como pagadas las facturas?',
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Sí, continuar'
            }).then(value => {
                if(value.isConfirmed){
                    this.generarPDF();
                    //this.generarTXT();
                    this.modificarStatus();
                }
            })
        },
        generarPDF: function(){
            moment.locale('es');
            let today = moment().format('DD/MMMM/YYYY');
            let today2 = moment().format('DD-MM-YY');
            const doc = new jsPDF({orientation: 'l'});
            doc.setTextColor(105,105,105);
            doc.setFontSize(18);
            doc.setFont('Helvetica','bold');
            doc.text('Operadora Super Soya S.A. de C.V.', 100, 10);
            doc.setFontSize(15);
            doc.setFont('Helvetica','normal');
            doc.text("Relación de Pagos", 125, 20);
            doc.setFontSize(16);
            doc.setFont('Helvetica','bold');
            doc.text("Proveedor: "+this.pagos[0].PROV_RAZON_SOCIAL, 75, 30);
            doc.setFontSize(14);
            doc.setFont('Helvetica','normal');
            doc.text("Fecha de aplicación: "+today, 150, 35);
            doc.setFontSize(13);
            doc.text("Referencia: "+this.referenciaB, 160, 45);
            doc.setTextColor(0,0,0);
            let body = [];
            let head = [['Sucursal', 'Importe', 'Factura/NC']];
            this.pagos.forEach(pago => {
                body.push([pago.TIENDA_NOMBRE, pago.IMPORTE, pago.FACTURA]);
            });
            doc.autoTable({
                startY: 55,
                head: head,
                body: body
            });
            doc.setFontSize(13);
            doc.text("Total ",100, doc.lastAutoTable.finalY + 5);
            doc.text(this.total,138, doc.lastAutoTable.finalY + 5);
            doc.setDrawColor(0, 0, 0);
            doc.line(135, doc.lastAutoTable.finalY + 7, 170, doc.lastAutoTable.finalY + 7);
            this.pdfBlob = doc.output("blob");
            doc.save(this.pagos[0].PROV_RAZON_SOCIAL+"-TE-"+today2+".pdf");
        },
        generarTXT: function(){
            let today = moment().format('YYYY-MM-DD');
            let fechaSeparada = today.split("-");
            var a = document.createElement('a');
            let text = "";
            //Generación de formato en TXT
            text += "P  " + fechaSeparada[0]+""+fechaSeparada[1]+""+fechaSeparada[2]+ "    7        10 1 0          " + this.pagos[0].PROV_RAZON_SOCIAL; for(let i = this.pagos[0].PROV_RAZON_SOCIAL.length; i < 101; i++){text += " ";} text += "11 0 0                                      \n";
            this.pagos.forEach(pago => {
                if(pago.TM == "NC"){
                    text += "M1 200001001                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "   2 " + pago.UUID + "\n";
                    text += "AM " + pago.UUID + "\n";
                    if(pago.IVA_SF != "0.00"){
                        text += "M1 109001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text  += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                        text += "M1 110001000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.IVA_SF.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                    }
                    if(pago.IEPS != "0.00"){
                        text += "M1 109002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "0 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                        text += "M1 110002000                      " + "NC-"+pago.FACTURA + ",F-" + pago.COMENTARIO; for(let j = (6 + (Number(pago.FACTURA.length) + Number(pago.COMENTARIO.length))); j < 31; j++){text += " ";} text += "1 " + pago.IEPS; for(let k = (2 + Number(pago.IEPS.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                    }
                }else{
                    text += "M1 200001001                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.TOTAL; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "   2 " + pago.UUID + "\n";
                    text += "AM " + pago.UUID + "\n";
                    if(pago.IVA_SF != "0.00"){
                        text += "M1 109001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.IVA_SF; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                        text += "M1 110001000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "1 " + pago.IVA_SF; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                    }
                    if(pago.IEPS != "0.00"){
                        text += "M1 109002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "0 " + pago.IEPS; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                        text += "M1 110002000                      " + "F-"+pago.FACTURA; for(let j = (2 + Number(pago.FACTURA.length)); j < 31; j++){text += " ";} text += "1 " + pago.IEPS; for(let k = (2 + Number(pago.TOTAL.length)); k < 21; k++){text += " ";} text += "0          0.0                  " + pago.PROV_RAZON_SOCIAL; for(let l = (pago.PROV_RAZON_SOCIAL.length); l < 101; l++){text += " ";} text += "9999 " + pago.UUID + "\n";
                        text += "AM " + pago.UUID + "\n";
                    }
                }
            });
            this.pagos.forEach(pago => {
                text += "AM "+ pago.UUID+"\n";
            });
            this.pagos.forEach(pago => {
                text += "AD "+ pago.UUID+"\n";
            });
            a.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
            a.setAttribute('download', `polizaRef${fechaSeparada[2]}${fechaSeparada[1]}${fechaSeparada[0]}proveedor${this.select_proveedor}.txt`);
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();
            a.remove();
        },
        modificarStatus: async function(){
            let th = this;
            await axios.put(GLOBAL_APISERVER + "/private/supersoya/update/status/pago/proveedores/pagado/", this.pagos)
            .then(response => {
                //console.log(response)
                if(response.data.response === "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Facturas marcadas como pagadas correctamente',
                        icon: 'success',
                        showConfirmButton: true,
                        confirmButtonText: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            th.envioPDFToProveedor();
                        }
                    })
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
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        envioPDFToProveedor: async function(){
            let th = this;
            let reader = new FileReader();
            reader.readAsDataURL(this.pdfBlob);
            reader.onloadend = function(){
                let base64data = reader.result;
                let dataBaseArr = base64data.split(',');
                let post_data = {};
                if(th.emailProveedor == ""){
                    Swal.fire({
                        title: 'El proveedor no tiene correo almacenado, ingresa uno',
                        html: `<input id="emailProveedor" type="email" class="form-control" placeholder="Ingresa el correo del proveedor">`,
                        icon: 'warning',
                        showConfirmButton: true,
                        confirmButtonText: 'Continuar'
                    }).then(value => {
                        if(value.isConfirmed){
                            post_data = {
                                EMAIL: document.getElementById('emailProveedor').value,
                                BASE: dataBaseArr[1],
                                TIPO_ARCHIVO: th.pdfBlob.type,
                            };
                            //Envio de email
                            axios.post(GLOBAL_APISERVER + "/public/usuarios/facturas_pagadas/notificacion/proveedor/supersoya/", post_data)
                            .then(response => {
                                if(response.data.status.Messages[0].Status == "success"){
                                    Swal.fire({
                                        title: '¡Excelente!',
                                        text: 'Correo enviado al proveedor',
                                        icon: 'success',
                                        confirmButtonText: 'Aceptar'
                                    }).then(value => {
                                        if(value.isConfirmed){
                                            location.reload();
                                        }
                                    })
                                }else{
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'No se ha podido enviar el correo al proveedor',
                                        icon: 'error',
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
                }else{
                    post_data = {
                        EMAIL: 'Tesoreria@supersoya.mx,Cuentasporpagar@supersoya.mx,Compras1@supersoya.mx,Compras2@supersoya.mx',
                        BASE: dataBaseArr[1],
                        TIPO_ARCHIVO: th.pdfBlob.type,
                        EMAIL_PROV: th.emailProveedor
                    };
                    //Envio de email
                    axios.post(GLOBAL_APISERVER + "/public/usuarios/facturas_pagadas/notificacion/proveedor/supersoya/", post_data)
                    .then(response => {
                        if(response.data.status.Messages[0].Status == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'Correo enviado al proveedor',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se ha podido enviar el correo al proveedor',
                                icon: 'error',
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
            }
        },
        obtenerEmailProveedor: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_email_proveedor/send_notificacion/?id="+this.select_proveedor)
            .then(response => {
                //console.log(response)
                this.emailProveedor = response.data.data[0].PEMAIL;
            }).catch(error => {
                console.log(error);
            })
        },
        ingresarReferencia: function(){
            $("#modal-referencia-bancaria").modal("show");
        },

        actualizarImporteTotal: function(){
            this.importeDecimal = 0;
            for(var index in this.pagos)
                this.importeDecimal += parseFloat(this.pagos[index].IMPORTE.replace(',', ''));
            let internationalNumberFormat = new Intl.NumberFormat('en-US')
            this.importeCadena = internationalNumberFormat.format(this.importeDecimal);
        }
    },

});
