axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
        // Dirección Repo
        repo: GLOBAL_PUBLIC_REPO,
        cambios: false,
        // Datos para renderizar vista
        vista_expediente_reservado: false,
        vista_pagos_generados: false,
		// Datos de Lote
        id_lote: null,
        nombre: '',
        manzana: '',
        lote: '',
        area: '',
        seccion: '',
        estatus_lote: '',
        precio: '',
        // Datos de cliente
        id_cliente: null,
        nombre_cliente: '',
        telefono_cliente: '',
        email_cliente: '',
        ine_cliente: null,
        rfc_cliente: null,
        comprobante_cliente: null,
        acta_nacimiento: null,
        acta_matrimonio: null,
        solicitud_compra: null,
        referencia_a: {referencia: '', nombre: '', parentesco: ''},
        referencia_b: {referencia: '', nombre: '', parentesco: ''},
        // Datos de Expediente
        id_expediente: null,
        notas_expediente: null,
        estatus_expediente: null,
        // pagos
        table: null,
        pagos: [],
        apartado: '',
        enganche: '',
        anualidad1: '',
        anualidad2: '',
        meses_sin_intereses: 24,
        configuracion: false,
        promociones: [],
        op_promocion: {tipo:'',valor:'0'}
	},
    created: function () {
    },
    computed: {
        classEstatus () {
            let status = {
                "vendido": {'title': 'vendido', 'class': ' label-light-danger'},
                "disponible": {'title': 'disponible', 'class': ' label-light-success'},
                "reservado": {'title': 'reservado', 'class': ' label-light-warning'},
                "pagos": {'title': 'pagos', 'class': ' label-light-primary'},
            };
            if (typeof status[this.estatus_lote] === 'undefined') {
                return ;
            }
            return status[this.estatus_lote].class;
        }
    },
	mounted: function () {
        if(id_lote) {
            this.id_lote = id_lote;
            this.obtener_lote();
            this.obtener_expediente();
            this.obtener_configuracion();
            this.obtener_promociones();
            $(".txt-cantidad").inputmask({alias: 'decimal', rightAlign: false, groupSeparator: '.',autoGroup: true});
        }
        if(tab) {
            this.cambiarTab(tab);
        }
        let th = this;
        // DROPZONE INE
		let dropzone_ine = new Dropzone('#dropzone_ine', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.ine_cliente = response.filename;
                    toastr.success("Archivo cargado.");
                     dropzone_ine.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_ine.on("complete", function () {
            th.cambios = true;
        });
        // DROPZONE RFC
        let dropzone_rfc = new Dropzone('#dropzone_rfc', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.rfc_cliente = response.filename;
                    toastr.success("Archivo cargado.");
                    dropzone_rfc.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_rfc.on("complete", function () {
            th.cambios = true;
        });
        // DROPZONE COMPROBANTE
        let dropzone_comprobante = new Dropzone('#dropzone_comprobante', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.comprobante_cliente = response.filename;
                    toastr.success("Archivo cargado.");
                    dropzone_comprobante.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_comprobante.on("complete", function () {
            th.cambios = true;
        });
        // DROPZONE ACTA DE NACIMIENTO
        let dropzone_acta_nacimiento = new Dropzone('#dropzone_acta_nacimiento', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.acta_nacimiento = response.filename;
                    toastr.success("Archivo cargado.");
                    dropzone_acta_nacimiento.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_acta_nacimiento.on("complete", function () {
            th.cambios = true;
        });
        // DROPZONE ACTA DE MATRIMONIO
        let dropzone_acta_matrimonio = new Dropzone('#dropzone_acta_matrimonio', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.acta_matrimonio = response.filename;
                    toastr.success("Archivo cargado.");
                    dropzone_acta_matrimonio.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_acta_matrimonio.on("complete", function () {
            th.cambios = true;
        });
        // DROPZONE SOLICITUD DE COMPRA
        let dropzone_solicitud_compra = new Dropzone('#dropzone_solicitud_compra', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            method: "POST",
            //maxFilesize: 20, // MB
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "image/*,application/pdf",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "ok") {
                    th.solicitud_compra = response.filename;
                    toastr.success("Archivo cargado.");
                    dropzone_solicitud_compra.removeAllFiles(true);
                }else{
                    toastr.error("No se ha podido dubir el pdf de INE");
                }
            }
        });
        dropzone_solicitud_compra.on("complete", function () {
            th.cambios = true;
        });
        
        // CAMBIOS
        $(".input_cambios input, textarea").keypress(function () {   
            th.cambios = true;
        }); 
        // PAGAR ADEUDO
        $("#datatable-control-pagos").on("click", ".marcar-pagado", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("pagoId");
            Swal.fire({
                title: "¿Estás seguro de marcar el saldo como pagado?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, saldar deuda!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.pagar_adeudo(id);
                    }
                });
        });
	},
	methods: {
        obtener_lote: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/lote/?id_lote='+this.id_lote )
            .then(response => {
                if(!response.data) return toastr.error("Algo salio mal");
                let { NOMBRE, MANZANA, LOTE, AREA_M2, SECCION, ESTATUS } = response.data.data;
                this.nombre = NOMBRE;
                this.manzana = MANZANA;
                this.lote = LOTE;
                this.area = AREA_M2;
                this.seccion = SECCION;
                this.estatus_lote = ESTATUS;
            })
            .catch(e => {
                console.log(e);
            })
        },
        obtener_expediente: function() {
            axios
                .get(GLOBAL_APISERVER + "/private/ubari/expediente/?id_lote=" + this.id_lote)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return; 
                    let { NOMBRE, TELEFONO, EMAIL, INE, RFC, 
                        ACTA_NACIMIENTO, ACTA_MATRIMONIO, 
                        SOLICITUD_COMPRA, REFERENCIA_A, REFERENCIA_B,
                        COMPROBANTE_DOMICILIO, ID_CLIENTE, ID, NOTA, ESTATUS } = response.data.data;
                    
                    this.id_cliente = ID_CLIENTE;
                    this.nombre_cliente = NOMBRE;
                    this.telefono_cliente = TELEFONO;
                    this.email_cliente = EMAIL;
                    this.ine_cliente = INE;
                    this.rfc_cliente = RFC;
                    this.comprobante_cliente = COMPROBANTE_DOMICILIO;
                    this.acta_nacimiento = ACTA_NACIMIENTO;
                    this.acta_matrimonio = ACTA_MATRIMONIO;
                    this.solicitud_compra = SOLICITUD_COMPRA;
                    this.referencia_a = JSON.parse(REFERENCIA_A) || this.referencia_a;
                    this.referencia_b = JSON.parse(REFERENCIA_B) || this.referencia_b;

                    this.id_expediente = ID;
                    this.notas_expediente = NOTA;
                    this.estatus_expediente = ESTATUS;

                    this.obtener_pagos();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_configuracion: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/configuracion/')
            .then(response => {
                if(response.data.response === "error") return Swal.fire("Configuración no encontrada!", "No podrás generar los pagos ya que no se ha definido la configuración globlal" , "warning");
                let { PRECIO_M2, APARTADO, ENGANCHE, ANUALIDAD_1, ANUALIDAD_2} = response.data.data;
                this.configuracion = true;
                this.precio = PRECIO_M2;
                this.apartado = APARTADO;
                this.enganche = ENGANCHE;
                this.anualidad1 = ANUALIDAD_1;
                this.anualidad2 = ANUALIDAD_2;
            })
            .catch(e => {
                console.log(e);
            })
        },
        obtener_promociones: function (){
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/promociones/?activo=1')
            .then(response => {
                if(response.data.response === "error") return;
                this.promociones = response.data.data;
            })
            .catch(e => {
                console.log(e);
            })
        },
        obtener_pagos: function () {
            axios
                .get(GLOBAL_APISERVER + "/private/ubari/pagos/?id_expediente=" + this.id_expediente)
                .then(response => {
                    if(response.data.response === "error") return; 
                    this.vista_pagos_generados = true;
                    this.vista_expediente_reservado = true;
                    this.crear_tabla_pagos(response.data.data);
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_cambios: function() {
            if(!this.nombre_cliente) {
                toastr.error("Debes agregar el nombre del cliente");
                this.cambiarTab("datos_clientes");
                return
            }
            if(!this.email_cliente) {
                toastr.error("Debes agregar el email del cliente");
                this.cambiarTab("datos_clientes");
                return 
            }
            if(!this.telefono_cliente) {
                toastr.error("Debes agregar el telefono del cliente"); 
                this.cambiarTab("datos_clientes");
                return 
            }
            if(this.pagos.length === 0) {
                $("#pagos_modal").modal("show");
                this.cambiarTab("control_pagos");
                return toastr.error("Debes generar los pagos");
            };
            let post_data = {
                CLIENTE: {
                    ID: 1,
                    NOMBRE: this.nombre_cliente.trim(),
                    TELEFONO: this.telefono_cliente.trim(),
                    EMAIL: this.email_cliente.trim(),
                    INE: this.ine_cliente,
                    RFC: this.rfc_cliente,
                    COMPROBANTE_DOMICILIO: this.comprobante_cliente,
                    ACTA_NACIMIENTO: this.acta_nacimiento,
                    ACTA_MATRIMONIO: this.acta_matrimonio,
                    SOLICITUD_COMPRA: this.solicitud_compra,
                    REFERENCIA_A: JSON.stringify(this.referencia_a),
                    REFERENCIA_B: JSON.stringify(this.referencia_b),
                },
                EXPEDIENTE: {
                    ID_LOTE: this.id_lote,
                    NOTA: this.notas_expediente ? this.notas_expediente.trim() : null
                },
                PAGOS: this.pagos
            }
            console.log(post_data);
            axios
                .post(GLOBAL_APISERVER + "/private/ubari/expediente/", post_data)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error("Algo salio mal");
                    Swal.fire("Excelente!", "El lote ya se ha reservado" , "success");
                    this.table.destroy();
                    this.obtener_expediente();
                    this.obtener_lote();
                    this.cambios = false;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        actualizar_cambios: function() {

            if(!this.nombre_cliente) return toastr.error("El campo nombre es requerido");
            if(!this.email_cliente) return toastr.error("El campo email es requerido");
             
            let put_data = {
                CLIENTE: {
                    ID: this.id_cliente,
                    NOMBRE: this.nombre_cliente.trim(),
                    TELEFONO: this.telefono_cliente.trim(),
                    EMAIL: this.email_cliente.trim(),
                    INE: this.ine_cliente,
                    RFC: this.rfc_cliente,
                    COMPROBANTE_DOMICILIO: this.comprobante_cliente,
                    ACTA_NACIMIENTO: this.acta_nacimiento,
                    ACTA_MATRIMONIO: this.acta_matrimonio,
                    SOLICITUD_COMPRA: this.solicitud_compra,
                    REFERENCIA_A: JSON.stringify(this.referencia_a),
                    REFERENCIA_B: JSON.stringify(this.referencia_b),
                },
                EXPEDIENTE: {
                    ID: this.id_expediente,
                    NOTA: this.notas_expediente ? this.notas_expediente.trim() : null
                },
                PAGOS: this.pagos
            }
            axios
                .put(GLOBAL_APISERVER + "/private/ubari/expediente/", put_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error("Algo salio mal");
                    Swal.fire("Excelente!", "Cambios Guardados" , "success");
                    this.table.destroy();
                    this.obtener_expediente();
                    this.cambios = false;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        pagar_adeudo: function(id_pago) {
            let fecha_pago = new Date(); 
            let fecha_pago_concat = fecha_pago.getFullYear() + '-' + (fecha_pago.getMonth() + 1) + '-' + fecha_pago.getDate();
            let put_data = {
                ESTATUS: "pagado",
                ID: id_pago,
                FECHA_ACREDITADA: fecha_pago_concat
            }
            console.log(put_data);
            axios
            .put(GLOBAL_APISERVER + '/private/ubari/pago/estatus/', put_data)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return toastr.error(response.data.message);
                Swal.fire("Excelente!", "Adeudo pagado" , "success");
                this.table.destroy();
                this.obtener_expediente()
            })
            .catch(e => {
                console.log(e);
            })
        },
        expediente_completado: function() {
            let put_data = {
                ESTATUS: "completo",
                ID: this.id_expediente
            }
            axios
            .put(GLOBAL_APISERVER + '/private/ubari/expediente/estatus/', put_data)
            .then(response => {
                if(response.data.response === "error") return toastr.error("Algo salio mal");
                Swal.fire("Excelente!", "Expediente completado" , "success");
                this.table.destroy();
                this.obtener_expediente()
            })
            .catch(e => {
                console.log(e);
            })
        },
        generar_pagos: function() {

            if(!this.precio) return toastr.error("Debes agregar el precio");
            if(!this.apartado) return toastr.error("Debes agregar el apartado");
            if(!this.enganche) return toastr.error("Debes agregar el enganche");

            if(this.table) { this.table.destroy(); }

            $("#pagos_modal").modal("hide");

            let Pagos = function(id_expediente,orden,pago,cantidad,estatus,fecha_limite,id = 0) {
                this.ID_EXPEDIENTE = id_expediente;
                this.ORDEN = orden;                
                this.PAGO = pago;
                this.CANTIDAD = cantidad;
                this.ESTATUS = estatus;
                this.FECHA_LIMITE = fecha_limite;
                this.ID = id;
            }

            this.vista_pagos_generados = true;

            this.precio = typeof this.precio === "string" ? Number(this.precio.replace(",","")) : Number(this.precio);
            this.area = this.area;
            this.apartado = typeof this.apartado === "string" ? Number(this.apartado.replace(",","")) : Number(this.apartado);
            this.enganche = typeof this.enganche === "string" ? Number(this.enganche.replace(",","")) : Number(this.enganche);
            this.anualidad1 = typeof this.anualidad1 === "string" ? Number(this.anualidad1.replace(",","")) : Number(this.anualidad1);
            this.anualidad2 = typeof this.anualidad2 === "string" ? Number(this.anualidad2.replace(",","")) : Number(this.anualidad2);

            //-------------- Precio Total --------------
            let precio_total = this.precio * this.area;
            let aux_precio_total2 = precio_total;
            let total_pagos = 0;
            
            //-------------- Pagos --------------------
            let array_pagos = [];
            fecha_pago = new Date(); 
            fecha_pago.setMonth(fecha_pago.getMonth());

            let fecha_pago_concat = fecha_pago.getFullYear() + '-' + (fecha_pago.getMonth() + 1) + '-' + fecha_pago.getDate();
            
            // Promocion
            if(this.op_promocion.tipo === "valor"){
                precio_total -= this.op_promocion.valor;
                aux_precio_total2 = precio_total;
            }else if (this.op_promocion.tipo === "porcentaje"){
                let descuento = (precio_total * this.op_promocion.valor) / 100;
                precio_total -= descuento;
                aux_precio_total2 = precio_total;
            }

            // APARTADO
            array_pagos.push(new Pagos(this.id_expediente,1,"Apartado",this.apartado,"adeudo",fecha_pago_concat));
            precio_total -= this.apartado;
            total_pagos += this.apartado;
            
            // ENGANCHE
            fecha_pago.setMonth(fecha_pago.getMonth() + 1);
            fecha_pago_concat = fecha_pago.getFullYear() + '-' + (fecha_pago.getMonth() + 1) + '-' + fecha_pago.getDate();
            let descuento_enganche = (aux_precio_total2 * this.enganche) / 100;
            array_pagos.push(new Pagos(this.id_expediente,2,"Enganche",descuento_enganche.toFixed(2),"adeudo",fecha_pago_concat));
            precio_total -= descuento_enganche;
            total_pagos += descuento_enganche;
            
            // ANAULIDAD 1
            let descuento_anualidad1 = (aux_precio_total2 * this.anualidad1) / 100;
            precio_total -= descuento_anualidad1;
            total_pagos += descuento_anualidad1;
            
            // ANUALIDAD 2
            let descuento_anualidad2 = (aux_precio_total2 * this.anualidad2) / 100;
            precio_total -= descuento_anualidad2;
            total_pagos += descuento_anualidad2;

            fecha_pago.setMonth(fecha_pago.getMonth() + 1);
            fecha_pago.setDate(21);

            let pagos = (precio_total / this.meses_sin_intereses);
            let intereses = 0.00;
            let total_de_un_pago = (pagos + intereses);

            for (let i = 0; i < this.meses_sin_intereses ; i++) {
                
                // Fechas de pago
                fecha_pago.setMonth(fecha_pago.getMonth() + ( i !== 0 ? 1 : 0 ));
                fecha_pago_concat = fecha_pago.getFullYear() + '-' + (fecha_pago.getMonth() + 1) + '-' + fecha_pago.getDate();

                // Numero de pago
                let no_pago = i + 1;
                // Suma de los pagos
                total_pagos += pagos;
                // nueva instancia de pago
                let pagos_datatable = new Pagos(this.id_expediente,3+i,no_pago,total_de_un_pago.toFixed(2),"adeudo",fecha_pago_concat);
                array_pagos.push(pagos_datatable);

                if(no_pago === 12){
                    array_pagos.push(new Pagos(this.id_expediente,14,"Anualidad 1",descuento_anualidad1.toFixed(2),"adeudo",fecha_pago_concat));
                }
                if(no_pago === 24){
                    array_pagos.push(new Pagos(this.id_expediente,26,"Anualidad 2",descuento_anualidad2.toFixed(2),"adeudo",fecha_pago_concat));
                }
            }

            // Validar que se cubra la deuda total
            let suma = 0;
            array_pagos.forEach (function(pago){
                suma += Number(pago.CANTIDAD);
            });
            if(suma < total_pagos) {
                let diferencia = (total_pagos - suma).toFixed(2);
                array_pagos[2].CANTIDAD = (Number(array_pagos[2].CANTIDAD) + Number (diferencia)).toFixed(2);
            } else if(suma > total_pagos) {
                let diferencia = (suma - total_pagos).toFixed(2);
                array_pagos[2].CANTIDAD = (Number(array_pagos[2].CANTIDAD) - Number (diferencia)).toFixed(2);
            }
            
            this.pagos = array_pagos;
            this.crear_tabla_pagos(array_pagos);
            this.cambios = true;
            this.cambiarTab("control_pagos")
        },
        crear_tabla_pagos: function(pagos) {
            let th = this;
            this.table = $('#datatable-control-pagos').DataTable({
                responsive: true,
                data: pagos,
                dom:`<'row'<'col-sm-12 col-md-4 d-flex align-items-center'f><'col-sm-12 col-md-4 d-flex justify-content-center' <'.total_pagos align-self-center'>><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                             <'row'<'col-sm-12'tr>>
                             <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    {data: 'FECHA_LIMITE', width: "30%"},
                    {data: 'PAGO', className: "dt-center"},
                    {data: 'CANTIDAD', className: "dt-right"},
                    {data: 'ESTATUS', className: "dt-right"},
                    {data: 'ID'}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron pagos",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de pagos",
                    emptyTable:     "No se encontraron pagos",
                            /*aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }*/
                },
                columnDefs: [
                {
                    targets: -1,
                    orderable: false,
                    className: "dt-center",
                    render: function(data, type, row, meta) { 
                        return `
                            ${row["ESTATUS"] !== "pagado" && data !== 0 ? `
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon marcar-pagado" pagoId="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Marcar como pagado">
                                <i class="icon-xl la la-clipboard-check"></i>
                            </a>` : ''}
                        `;
                    },
                },
                {
                    targets: -2,
                    render: function(data, type, full, meta) {
                        var status = {
                            "adeudo": {'title': 'adeudo', 'class': ' label-light-danger'},
                            "pagado": {'title': 'pagado', 'class': ' label-light-success'},
                        };
                        if (typeof status[data] === 'undefined') {
                            return data;
                        }
                        return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                    },
                },
                {
                    targets: -3,
                    render: function(data, type, full, meta) {
                        return "$" + th.formatear_numero(data);
                    },
                },
                {
                    targets: -5,
                    render: function(data, type, full, meta) {
                        let date = data.split("-");
                        let fecha_pago = new Date(date[0], date[1]-1, date[2]);
                        let options = { year: 'numeric', month: 'long', day: 'numeric' };
                        fecha_pago_text = fecha_pago.toLocaleDateString("es-ES", options);
                        let aux_fecha = fecha_pago_text.split(" ");
                        fecha_pago_text = aux_fecha[0] + '-' + aux_fecha[2].toUpperCase().slice(0,3) + '-' + aux_fecha[4];
                        return fecha_pago_text;
                        //return data.substr(0,10).split('-').reverse().join('/');
                    },
                },
                ],
                footerCallback: function(row, data, start, end, display) {

                    var column = 2;
                    var api = this.api(), data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                    };

                    // Total over all pages
                    var total = api.column(column,{search: 'applied'}).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Total over this page
                    var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Update footer
                    $(api.column(column).footer()).html(
                        '$' + KTUtil.numberString(total.toFixed(2)) + '<br/> (Total de Ventas)',
                        );
                    $("#total_ventas").html('<p><span class="font-weight-bolder">Total de Ventas:</span> $' + KTUtil.numberString(total.toFixed(2)) + '</p>');
                    $(".total_pagos").html("Total: $" + KTUtil.numberString(total.toFixed(2)));
                },
            });
            $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-control-pagos').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
            });
        },
        formatear_numero: function (number) {
            const exp = /(\d)(?=(\d{3})+(?!\d))/g;
            const rep = '$1,';
            return number.toString().replace(exp,rep);
        },
        cambiarTab: function(tab) {
            $('.nav-tabs a[href="#' + tab + '"]').tab('show');
        }
    },
});