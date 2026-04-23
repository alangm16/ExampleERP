axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.ocultarTablas();
            appSearch.$forceUpdate();
        });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_clientes: [],
        cliente_elegido: null,

        lista_tipo: [],
        tipo_elegido: null,

        busqueda:"",
        total_de_resultados:"",

        timbres_restantes: 0,

        deshabilitar_botones_descarga: false,
        tipo_descarga: 'ambos',
        isDescargando: false
    },
    mounted: async function () 
    {
        this.get_lista_clientes();
        this.get_lista_tipo();
        this.get_timbres_restantes();
        this.$nextTick(function () {
            this.ocultarTablas();
        });
        if(global_busqueda != null || global_busqueda != undefined || global_busqueda != "")
        {
            this.busqueda = global_busqueda;
        }
    },
    computed: {
        downloadLabel() {
            return this.tipo_descarga === 'ambos'
            ? 'PDF y XML'
            : (this.tipo_descarga === 'pdf' ? 'PDF' : 'XML');
        },
        numero_facturas_seleccionadas() {
            return app.facturas_seleccionadas.size;
        },
    },
    methods: {
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/facturacion/cliente_y_tipo/');
            this.lista_clientes = response.data.data.clientes;
        },

        get_lista_tipo: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/facturacion/cliente_y_tipo/');
            this.lista_tipo = response.data.data.tipos;
        },

        get_timbres_restantes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/timbres/timbres_by_instancia/');
            this.timbres_restantes = response.data.data??0;
        },

        ejecutar_busqueda:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_facturas();
            app.filtrar_facturas();
            desbloquear_elemento('body');
        },

        ocultarTablas: function() 
        {
            app.ocultarCliente = this.cliente_elegido ? true : false;
            app.ocultarTipo = this.tipo_elegido ? true : false;
        },

        decargar_archivos: async function()
        {
            app.exportar_excel_facturas();
        },

        set_tipo_descarga: function(tipo) {
            this.tipo_descarga = tipo;
            toastr.info(`Tipo de descarga: ${this.downloadLabel}`);
        },
        handle_tipo_descarga:async function() {
            this.isDescargando = true;
            try {
            if (this.tipo_descarga === 'ambos') {
                await app.descargar_varias_facturas_pdf_xml();
            } else if (this.tipo_descarga === 'pdf') {
                await app.descargar_varias_facturas_pdf();
            } else {
                await app.descargar_varias_facturas_xml();
            }
            } catch (e) {
                global_crear_swalfire_sin_accion('Descarga', e?.message || 'Error inesperado', 'error', 'OK');
            } finally {
                this.isDescargando = false;
            }
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        facturas: [],
        exportar_facturas: [],

        total_de_registros:0,
        total_de_paginas:null,
        cantidades_registros:[10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        
        lista_datos_cancelacion: [],

        facturas_seleccionadas: new Set(),
        seleccionar_todo: false,
    },

    mounted: function()
    {
        this.get_total_facturas();
        this.filtrar_facturas();
    },

    computed: 
    {
        anchoColumnas(){
            const ancho = [];
            ancho.push(5,40,20,20,20,30,20,20,20,15,15,50,50,20);
            return ancho.join(',');
        }
    },

    methods: {
        get_total_facturas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_facturas/?busqueda='+appSearch.busqueda+'&cliente='+appSearch.cliente_elegido+'&tipo='+appSearch.tipo_elegido);
            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_facturas: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando facturas...");

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/facturacion/all_facturas/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}&cliente=${appSearch.cliente_elegido}&tipo=${appSearch.tipo_elegido}`);
            const facturas = response.data.data;

            this.facturas = facturas.map(factura => ({
                ...factura,
                CHECKED: this.facturas_seleccionadas.has(factura.ID_FACTURA)
            }));
            this.seleccionar_todo = this.todas_las_facturas_estan_seleccionadas();

            desbloquear_elemento('body');
        },

        ir_inicio: async function()
        { 
            this.pagina_actual = 1;
            await this.get_total_facturas();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_facturas();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_facturas();
            desbloquear_elemento(document.body);
        },

        exportar_excel_facturas: async function()
        {   
            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_facturas/?busqueda='+appSearch.busqueda+'&cliente='+appSearch.cliente_elegido+'&tipo='+appSearch.tipo_elegido);
            
            if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
            else
            {
                this.exportar_facturas = response.data.data;
                this.$nextTick(() => {
                    this.exportar_excel();
                })
            }
        },

        exportar_excel: async function()
        {
            toastr.success("En breve se descargará el excel de las facturas");
            let table = document.getElementById("tabla-facturas");
        
            let nombreArchivo = "Facturas";

            if (appSearch.cliente_elegido && appSearch.tipo_elegido) 
            {
                nombreArchivo += ` de ${appSearch.cliente_elegido} del tipo ${appSearch.tipo_elegido}`;
            } 
            else if (appSearch.cliente_elegido) 
            {
                nombreArchivo += ` de ${appSearch.cliente_elegido}`;
            } 
            else if (appSearch.tipo_elegido) 
            {
                nombreArchivo += ` del tipo ${appSearch.tipo_elegido}`;
            } 
            else 
            {
                nombreArchivo += " generales";
            }

            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombreArchivo += `_${dia}-${mes}-${anio}`;

            await TableToExcel.convert(table, {
                name: nombreArchivo + ".xlsx",
                sheet: {
                    name: 'Facturas'
                },
            });
        },

        visualizar_opciones_factura: async function(_tipo_factura, _id_factura)
        {
            bloquear_elemento('body', '#000000', 0.2, "primary", "Cargando la vista previa de la factura");
            if(_tipo_factura == "GENERAL")
            {
                await this.visualizar_pdf_general(_id_factura);
            }
            else if(_tipo_factura == "TICKET")
            {
                await this.visualizar_pdf_ticket(_id_factura);
            }
            else if(_tipo_factura == "ORDEN") 
            {
                await this.visualizar_pdf_orden(_id_factura);
            }
            else if(_tipo_factura == "COBRO_MASIVO")
            {
                await this.visualizar_pdf_cobro_masivo(_id_factura);
            }
            else if(_tipo_factura == "ABIERTO")
            {
                await this.visualizar_pdf(_id_factura);
            }
            desbloquear_elemento('body');
        },

        descargar_opciones_factura: async function(_tipo_factura, _id_factura)
        {
            bloquear_elemento('body', '#000000', 0.2, "primary", "Descargando la factura");
            if(_tipo_factura == "GENERAL")
            {
                await this.descargar_pdf_general(_id_factura);
            }
            else if(_tipo_factura == "TICKET")
            {
                await this.descargar_pdf_ticket(_id_factura);
            }
            else if(_tipo_factura == "ORDEN")
                {
                await this.descargar_pdf_orden(_id_factura);
            }
            else if(_tipo_factura == "COBRO_MASIVO")
            {
                await this.descargar_pdf_cobro_masivo(_id_factura);
            }
            else if(_tipo_factura == "ABIERTO")
            {
                await this.descargar_pdf(_id_factura);
            }
            desbloquear_elemento('body');
        },

        //Factura General
        visualizar_pdf_general: async function( _id_factura)
        {
            // toastr.success("En breve se visualizara el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let impuesto_local = null;
            let qr = null;

            if(_id_factura)
            {
                //OBTENER DATOS DE LA FACTURA POR TICKET DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/general/?id_factura=' + _id_factura);
                if(response.data.response === "error")
                {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    return;
                }
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            }
            else
            {
                global_crear_swalfire_sin_accion("Error", "No se encontro la factura", "error", 'OK');
            }

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);                        
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob + "#page=1&zoom=95";
                })
            });

            $("#modal-titulo").html("Vista previa: " + informacion_fiscal.UUID);
            global_mostrar_modal("visor_factura");
            desbloquear_elemento($("#contenido-wizard"));
        },

        descargar_pdf_general: async function(_id_factura)
        {
            // toastr.success("En breve se descargará el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el pdf');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;

                //OBTENER DATOS DE LA FACTURA POR TICKET DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/general/?id_factura=' + _id_factura);
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(informacion_fiscal.UUID + '.pdf');
            desbloquear_elemento($("#contenido-wizard"));
        },

        //Factura Ticket
        visualizar_pdf_ticket: async function(_id_factura)
        {
            // toastr.success("En breve se visualizara el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let impuesto_local = null;
            let qr = null;

            if(_id_factura)
            {
                //OBTENER DATOS DE LA FACTURA POR TICKET DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/ticket/?id_factura=' + _id_factura);
                if(response.data.response === "error")
                {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    return;
                }
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            }
            else
            {
                global_crear_swalfire_sin_accion("Error", "No se encontro la factura", "error", 'OK');
            }

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);                        
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob + "#page=1&zoom=95";
                })
            });

            $("#modal-titulo").html("Vista previa: " + informacion_fiscal.UUID);
            global_mostrar_modal("visor_factura");
            desbloquear_elemento($("#contenido-wizard"));
        },
        visualizar_pdf_orden: async function(_id_factura)
        {
            // toastr.success("En breve se visualizara el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let impuesto_local = null;
            let qr = null;

            if(_id_factura)
            {
                //OBTENER DATOS DE LA FACTURA POR ORDEN DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/orden/?id_factura=' + _id_factura);
                if(response.data.response === "error")
                {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    return;
                }
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            }
            else
            {
                global_crear_swalfire_sin_accion("Error", "No se encontro la factura", "error", 'OK');
            }

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);                        
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob + "#page=1&zoom=95";
                })
            });

            $("#modal-titulo").html("Vista previa: " + informacion_fiscal.UUID);
            global_mostrar_modal("visor_factura");
            desbloquear_elemento($("#contenido-wizard"));
        },

        descargar_pdf_ticket: async function(_id_factura)
        {
            // toastr.success("En breve se descargará el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el pdf');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;

                //OBTENER DATOS DE LA FACTURA POR TICKET DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/ticket/?id_factura=' + _id_factura);
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(informacion_fiscal.UUID + '.pdf');
            desbloquear_elemento($("#contenido-wizard"));
        },
        descargar_pdf_orden: async function(_id_factura)
        {
            // toastr.success("En breve se descargará el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el pdf');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;

                //OBTENER DATOS DE LA FACTURA POR ORDEN DE VENTA
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/orden/?id_factura=' + _id_factura);
                informacion_fiscal =response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(informacion_fiscal.UUID + '.pdf');
            desbloquear_elemento($("#contenido-wizard"));
        },

        visualizar_pdf_cobro_masivo: async function(_id_factura)
        {
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');
            let informacion_fiscal = null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let impuesto_local = null;
            let qr = null;

            if(_id_factura)
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/cobro_masivo/?id_factura=' + _id_factura);
                if(response.data.response === "error")
                {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    return;
                }
                informacion_fiscal = response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/" + response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            }
            else
            {
                global_crear_swalfire_sin_accion("Error", "No se encontró la factura", "error", 'OK');
            }

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local);
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {
                Vue.nextTick(() => {
                    document.querySelector("#iframePreviewPDF").src = blob + "#page=1&zoom=95";
                })
            });

            $("#modal-titulo").html("Vista previa: " + informacion_fiscal.UUID);
            global_mostrar_modal("visor_factura");
            desbloquear_elemento($("#contenido-wizard"));
        },

        descargar_pdf_cobro_masivo: async function(_id_factura)
        {
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el pdf');
            let informacion_fiscal = null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/cobro_masivo/?id_factura=' + _id_factura);
            informacion_fiscal = response.data.data.DETALLE_FACTURA;
            producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
            nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
            logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/" + response.data.data.CONFIGURACION.LOGO);
            sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
            qr = response.data.data.QR_CODE;
            impuesto_local = response.data.data.IMPUESTOS_LOCALES;

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local);

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(informacion_fiscal.UUID + '.pdf');
            desbloquear_elemento($("#contenido-wizard"));
        },

        //Factura abierto
        visualizar_pdf: async function(_id_factura)
        {
            // toastr.success("En breve se visualizara el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');
            let informacion_fiscal = null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let impuesto_local = null;
            let qr = null;
            
            
            if(_id_factura)
            {
                //OBTENER DATOS DE LA FACTURA DE MANERA MANUAL
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/manual/?id_factura=' + _id_factura);
                if(response.data.response === "error")
                {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    return;
                }
                informacion_fiscal = response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                
                
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            }
            else
            {
               
                global_crear_swalfire_sin_accion("Error", "No se encontro la factura", "error", 'OK');
            }

            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local);
            
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {
                Vue.nextTick(() => {
                    document.querySelector("#iframePreviewPDF").src = blob + "#page=1&zoom=95";
                })
            });

            $("#modal-titulo").html("Vista previa: " + informacion_fiscal.UUID);
            global_mostrar_modal("visor_factura");
            desbloquear_elemento($("#contenido-wizard"));
        },
        //Factura abierta
        descargar_pdf: async function(_id_factura)
        {
            // toastr.success("En breve se descargará el pdf de la factura");
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el pdf');
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;

            //OBTENER DATOS DE LA FACTURA DE MANERA MANUAL
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/manual/?id_factura=' + _id_factura);
            informacion_fiscal =response.data.data.DETALLE_FACTURA;
            producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
            nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
            logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
            sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
            qr = response.data.data.QR_CODE;
            impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            
            let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(informacion_fiscal.UUID + '.pdf');
            desbloquear_elemento($("#contenido-wizard"));
        },

        //Descargar XML aplica para todas las facturas
        descargar_xml: async function(_id)
        {
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el xml');

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_xml/facturas/?id=' + _id); 
            if (response.data.response === "success") {
                
                response = response.data.data; 
                let xmlContent = response.TIMBRADO; 

                let blob = new Blob([xmlContent], { type: 'text/xml' });

                let url = window.URL.createObjectURL(blob);
                let a = document.createElement('a');
                a.href = url;
                a.download = response.UUID + '.xml'; 
                document.body.appendChild(a);
                toastr.success("Descargando el archivo XML");
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                desbloquear_elemento($("#contenido-wizard"));
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                desbloquear_elemento($("#contenido-wizard"));
            }

        },

        descargar_archivos_zip: async function(_tipo_factura, _id_factura) {
            bloquear_elemento('body', '#000000', 0.2, 'primary', 'Preparando archivos para descargar...');
            
            try {
                
                let response = null;

                if(_tipo_factura == "ORDEN")
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/orden/?id_factura=' + _id_factura);
                else if(_tipo_factura == "TICKET")
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/ticket/?id_factura=' + _id_factura);
                else if(_tipo_factura == "GENERAL")
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/general/?id_factura=' + _id_factura);
                else if(_tipo_factura == "COBRO_MASIVO")
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/cobro_masivo/?id_factura=' + _id_factura);
                else if(_tipo_factura == "ABIERTO")
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/manual/?id_factura=' + _id_factura);
                else
                {
                    global_crear_swalfire_sin_accion("Tipo de factura", "Tipo de factura no encontrada", "error", 'OK');
                    return;
                }

                if(response.data.response === "error") {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    desbloquear_elemento('body');
                    return;
                }

                
                let informacion_fiscal = response.data.data.DETALLE_FACTURA;
                let producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                let nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                let logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await this.covertidor_base64(GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                let sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                let qr = response.data.data.QR_CODE;
                let impuesto_local = response.data.data.IMPUESTOS_LOCALES;

                
                let responseXML = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_xml/facturas/?id=' + _id_factura);
                
                if(responseXML.data.response !== "success") {
                    global_crear_swalfire_sin_accion(responseXML.data.title, responseXML.data.message, responseXML.data.response, 'OK');
                    desbloquear_elemento('body');
                    return;
                }

                let xmlContent = responseXML.data.data.TIMBRADO;
                let uuid = responseXML.data.data.UUID;

                const zipFile = new JSZip();

                
                let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local);
                
                // Generar PDF como blob
                const pdfDocument = pdfMake.createPdf(docDefinition);
                
                // Promesa para obtener el PDF como blob
                const pdfBlob = await new Promise((resolve) => {
                    pdfDocument.getBlob((blob) => {
                        resolve(blob);
                    });
                });

                
                zipFile.file(uuid + '.pdf', pdfBlob);
                zipFile.file(uuid + '.xml', xmlContent);

                
                const zipBlob = await zipFile.generateAsync({ type: "blob" });

                
                let url = window.URL.createObjectURL(zipBlob);
                let a = document.createElement('a');
                a.href = url;
                a.download = uuid + '_UUID.zip';
                document.body.appendChild(a);
                
                toastr.success("Descargando archivo ZIP con PDF y XML");
                a.click();
                
                
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                
            } catch (error) {
                console.error("Error al generar ZIP:", error);
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: 'Ocurrió un error al generar el archivo ZIP. Por favor intenta nuevamente.'
                });
            } finally {
                desbloquear_elemento('body');
            }
        },

        //Cancelar factura
        cancelar_factura: function (id)
        {
            this.filtrar_datos_cancelacion_factura(id);
        },

        filtrar_datos_cancelacion_factura: async function(id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/datos_cancelacion_factura/?id=' + id);
            this.lista_datos_cancelacion = response.data.data;
            this.show_modal_cancelar_factura(id, this.lista_datos_cancelacion);
        },

        show_modal_cancelar_factura: async function(id, datos)
        {
            await appModalCancelarFactura.set_datos_insertar(id, datos);
            $("#modal-titulo-cancelar-factura").html('Cancelar factura - '+ datos.FOLIO_FACTURA);
            global_mostrar_modal('vue-modal-cancelar-factura');
        },

        descargar_xml_cancelado: async function(_id)
        {
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando el xml de cancelación');

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura_cancelada/?id=' + _id); 
            if (response.data.response === "success")
            {
                response = response.data.data;
                let xmlContent = response.ACUSE_CANCELACION;

                let blob = new Blob([xmlContent], { type: 'text/xml' });

                let url = window.URL.createObjectURL(blob);
                let a = document.createElement('a');
                a.href = url;
                a.download = response.UUID + '_cancelacion.xml';
                document.body.appendChild(a);
                toastr.success("Descargando el archivo XML de cancelación");
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                desbloquear_elemento($("#contenido-wizard"));
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                desbloquear_elemento($("#contenido-wizard"));
            }
        },

        //PROPONER COMO FUNCION GLOBAL
        covertidor_base64: function (url) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'Anonymous';
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                
                    const context = canvas.getContext('2d');
                    context.drawImage(img, 0, 0, img.width, img.height);
                
                    const base64 = canvas.toDataURL('image/png');
                    resolve(base64);
                };
            
                img.onerror = (error) => {
                    reject(error);
                };

                img.src = url;
            });
        },

        editar_factura: async function(_id_factura)
        {
            $("#id_factura").val(_id_factura);
            $('#form-cargar-id-factura').attr("action", "./?view=kubotix_contabilidad-generar-factura");
            document.querySelector('#form-cargar-id-factura').submit();

        },

        // DESCARGA MASIVA DE FACTURAS
        agregar_factura_a_seleccion: function (factura) {
            if (factura.STATUS !== 'Creado') return;
            const id = factura.ID_FACTURA;

            if (this.facturas_seleccionadas.has(id)) {
                this.facturas_seleccionadas.delete(id);
                factura.CHECKED = false;
                this.seleccionar_todo = false;
            } else {
                this.facturas_seleccionadas.add(id);
                factura.CHECKED = true;
                this.seleccionar_todo = this.todas_las_facturas_estan_seleccionadas();
            }
            this.facturas_seleccionadas = new Set(this.facturas_seleccionadas);
            appSearch.deshabilitar_botones_descarga = this.hay_facturas_seleccionadas();
        },

        agregar_todas_las_facturas_a_seleccion: function () {
            if (this.seleccionar_todo) {
                this.facturas_seleccionadas.forEach(id => {
                    this.facturas.forEach(factura => {
                        if (factura.ID_FACTURA === id) {
                            this.facturas_seleccionadas.delete(factura.ID_FACTURA);
                            factura.CHECKED = false;
                        }
                    })
                })
                this.facturas.forEach(factura => {
                    if (factura.STATUS !== 'Creado') return;
                    this.facturas_seleccionadas.add(factura.ID_FACTURA);
                    factura.CHECKED = true;
                });
            } else {
                this.facturas_seleccionadas.forEach(id => {
                    this.facturas.forEach(factura => {
                        if (factura.ID_FACTURA === id) {
                            this.facturas_seleccionadas.delete(factura.ID_FACTURA);
                            factura.CHECKED = false;
                        }
                    })
                })
            }
            this.facturas_seleccionadas = new Set(this.facturas_seleccionadas);
            appSearch.deshabilitar_botones_descarga = this.hay_facturas_seleccionadas();
        },

        hay_facturas_seleccionadas: function () {

            if (this.facturas_seleccionadas.size > 0) {
                return true;
            }
            return false;
        },

        todas_las_facturas_estan_seleccionadas: function () {
            return this.facturas.every(factura => this.facturas_seleccionadas.has(factura.ID_FACTURA));
        },

        descargar_varias_facturas_xml: async function () {
            const ids = Array.from(this.facturas_seleccionadas || []);

            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Descargando los XML...');

            try {
                const resp = await axios.post(
                    GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_varios_xml/',
                    { id_facturas: ids },
                    { headers: { 'Content-Type': 'application/json' } }
                );

                if (resp.data?.response !== 'success' || !Array.isArray(resp.data?.data)) {
                    global_crear_swalfire_sin_accion(
                        resp.data?.title || 'Error en descarga masiva',
                        resp.data?.message || 'Respuesta inválida del servidor',
                        'error', 'OK'
                    );
                    return;
                }

                const filas = resp.data.data;
                const zip = new JSZip();
                let okCount = 0;
                let errorCount = 0;

                for (const row of filas) {
                    const id = row.ID;
                    const xml = row.TIMBRADO || row.NO_TIMBRADO;
                    
                    if (!xml) {
                        errorCount++; continue; 
                    }
                    
                    const base = (row.UUID && String(row.UUID).trim()) ? String(row.UUID).trim() : `factura_${id}`;
                    const nombreArchivo = `${base}.xml`;
                    
                    zip.file(nombreArchivo, xml);
                    okCount++;
                }

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Compilando ZIP');
                const blob = await zip.generateAsync({ type: 'blob', compression: 'DEFLATE', compressionOptions: { level: 9 } });

                const nombreZip = `facturas_xml_${new Date().toISOString().replace(/[-:T]/g,'').slice(0, 14)}.zip`;
                const urlBlob = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = urlBlob;
                a.download = nombreZip;
                document.body.appendChild(a);
                toastr.success(`Descargando ZIP: ${okCount} XML${errorCount ? `, ${errorCount} con error` : ''}`);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(urlBlob);

            } catch (e) {
                global_crear_swalfire_sin_accion('Error en descarga masiva', e?.message || 'Ocurrió un error inesperado', 'error', 'OK');
            } finally {
                desbloquear_elemento($("#contenido-wizard"));
            }
        },

        descargar_varias_facturas_pdf: async function () {
            const ids = Array.from(this.facturas_seleccionadas || []);

            try {
                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Preparando facturas');

                const resp = await axios.post(
                    GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_varias_facturas/',
                    { id_facturas: ids },
                    { headers: { 'Content-Type': 'application/json' } }
                );

                if (resp.data?.response !== 'success' || !Array.isArray(resp.data?.data)) {
                    global_crear_swalfire_sin_accion(
                        resp.data?.title || 'Error en descarga masiva',
                        resp.data?.message || 'Respuesta inválida del servidor',
                        'error', 'OK'
                    );
                    return;
                }

                const filas = resp.data.data;
                const zip = new JSZip();
                let okCount = 0;
                let errorCount = 0;

                const prepararLogo = async (logoVal) => {
                    if (logoVal == null || logoVal === false || logoVal === 'false' || String(logoVal).trim() === ''){
                        return null;
                    }
                    return await this.covertidor_base64(GLOBAL_REPOSERVER + '/kubotix/logos_documentos/' + logoVal);
                };

                const crearBlobPdf = (docDefinition) => new Promise((resolve) => pdfMake.createPdf(docDefinition).getBlob(resolve));

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando PDFs');

                for (const row of filas) {
                    try {
                        const informacion_fiscal   = row?.DETALLE_FACTURA || {};
                        const producto_servicio    = row?.PRODUCTOS_SERVICIOS || {};
                        const nombre_empresa       = row?.CONFIGURACION?.NOMBRE_EMPRESA || null;
                        const logo_val             = row?.CONFIGURACION?.LOGO ?? null;
                        const sellos_certificacion = row?.SELLOS_CERTIFICACION || null;
                        const qr                   = row?.QR_CODE || null;
                        const impuesto_local       = row?.IMPUESTOS_LOCALES || null;

                        const logo_empresa = await prepararLogo(logo_val);

                        const docDefinition = global_crear_factura_electronica(
                            logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local
                        );

                        const pdfBlob = await crearBlobPdf(docDefinition);

                        const id   = informacion_fiscal?.ID ?? null;
                        const uuid = (informacion_fiscal?.UUID || '').trim() || null;
                        const base = uuid ? uuid : `factura_${id || 'sin_id'}`;
                        const nombreArchivo = `${base}.pdf`;

                        zip.file(nombreArchivo, pdfBlob);
                        okCount++;

                    } catch (e) {
                        errorCount++;
                    }
                }

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Compilando ZIP');
                const blob = await zip.generateAsync({ type: 'blob', compression: 'DEFLATE', compressionOptions: { level: 9 } });

                const nombreZip = `facturas_pdf_${new Date().toISOString().replace(/[-:T]/g,'').slice(0, 14)}.zip`;
                const urlBlob = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = urlBlob;
                a.download = nombreZip;
                document.body.appendChild(a);
                toastr.success(`Descargando ZIP: ${okCount} PDF${okCount !== 1 ? 's' : ''}${errorCount ? `, ${errorCount} con error` : ''}`);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(urlBlob);

            } catch (e) {
                global_crear_swalfire_sin_accion('Error en descarga masiva', e?.message || 'Ocurrió un error inesperado', 'error', 'OK');
            } finally {
                desbloquear_elemento($("#contenido-wizard"));
            }
        },

        descargar_varias_facturas_pdf_xml: async function () {
            const ids = Array.from(this.facturas_seleccionadas || []);
            if (!ids.length) { 
                toastr.warning('Selecciona al menos una factura.'); 
                return; 
            }

            try {
                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Preparando facturas');

                const [respPDF, respXML] = await Promise.all([
                    axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_varias_facturas/', { id_facturas: ids }, { headers: { 'Content-Type': 'application/json' } }),
                    axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/descargar_varios_xml/', { id_facturas: ids }, { headers: { 'Content-Type': 'application/json' } })
                ]);

                if (respPDF.data?.response !== 'success' || !Array.isArray(respPDF.data?.data)) {
                    global_crear_swalfire_sin_accion(respPDF.data?.title || 'Error en descarga masiva (PDF)', respPDF.data?.message || 'Respuesta inválida del servidor (PDF)', 'error', 'OK');
                    return;
                }

                if (respXML.data?.response !== 'success' || !Array.isArray(respXML.data?.data)) {
                    global_crear_swalfire_sin_accion(respXML.data?.title || 'Error en descarga masiva (XML)', respXML.data?.message || 'Respuesta inválida del servidor (XML)', 'error', 'OK');
                    return;
                }

                const filasPDF = respPDF.data.data;
                const filasXML = respXML.data.data;

                const zip = new JSZip();
                const folderPDF = zip.folder('PDF');
                const folderXML = zip.folder('XML');

                let pdfOk = 0, xmlOk = 0, pdfErr = 0, xmlErr = 0;

                const prepararLogo = async (logoVal) => {
                    if (logoVal == null || logoVal === false || logoVal === 'false' || String(logoVal).trim() === '') {
                        return null;
                    }

                    return await this.covertidor_base64(GLOBAL_REPOSERVER + '/kubotix/logos_documentos/' + logoVal);
                };
                const crearBlobPdf = (docDefinition) => new Promise((resolve) => pdfMake.createPdf(docDefinition).getBlob(resolve));

                const baseNameById = {};
                for (const row of filasPDF) {
                    const id = row?.DETALLE_FACTURA?.ID ?? null;
                    const uuid = (row?.DETALLE_FACTURA?.UUID || '').trim() || null;
                    if (id != null) {
                        baseNameById[id] = uuid ? uuid : `factura_${id}`;
                    }
                }
                for (const row of filasXML) {
                    const id = row?.ID ?? null;
                    const uuid = (row?.UUID || '').trim() || null;
                    if (id != null && !baseNameById[id]) {
                        baseNameById[id] = uuid ? uuid : `factura_${id}`;
                    }
                }

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando PDFs');
                for (const row of filasPDF) {
                    try {
                        const inf = row?.DETALLE_FACTURA || {};
                        const docDefinition = global_crear_factura_electronica(
                            await prepararLogo(row?.CONFIGURACION?.LOGO ?? null),
                            row?.CONFIGURACION?.NOMBRE_EMPRESA || null,
                            inf,
                            row?.PRODUCTOS_SERVICIOS || {},
                            row?.SELLOS_CERTIFICACION || null,
                            row?.QR_CODE || null,
                            row?.IMPUESTOS_LOCALES || null
                        );
                        const pdfBlob = await crearBlobPdf(docDefinition);
                        const id = inf?.ID ?? null;
                        const base = baseNameById[id] || (inf?.UUID?.trim() || `factura_${id || 'sin_id'}`);
                        folderPDF.file(`${base}.pdf`, pdfBlob);
                        pdfOk++;
                    } catch (e) {
                        pdfErr++; 
                    }
                }

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Agregando XML');
                for (const row of filasXML) {
                    try {
                        const id = row?.ID ?? null;
                        const xml = row?.TIMBRADO || row?.NO_TIMBRADO;
                        if (!xml) {
                            xmlErr++; continue;
                        }

                        const base = baseNameById[id] || (row?.UUID?.trim() || `factura_${id || 'sin_id'}`);
                        folderXML.file(`${base}.xml`, xml);
                        xmlOk++;
                    } catch (e) {
                        xmlErr++;
                    }
                }

                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Compilando ZIP final');
                const blob = await zip.generateAsync({ type: 'blob', compression: 'DEFLATE', compressionOptions: { level: 9 } });

                const nombreZip = `facturas_pdf_xml_${new Date().toISOString().replace(/[-:T]/g,'').slice(0, 14)}.zip`;
                const urlBlob = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = urlBlob;
                a.download = nombreZip;
                document.body.appendChild(a);

                const msgOk = `ZIP listo: ${pdfOk} PDF(s), ${xmlOk} XML(s)`;
                const msgErr = (pdfErr || xmlErr) ? `, ${pdfErr + xmlErr} con error` : '';
                toastr.success(msgOk + msgErr);

                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(urlBlob);

            } catch (e) {
                global_crear_swalfire_sin_accion('Error en descarga masiva', e?.message || 'Ocurrió un error inesperado', 'error', 'OK');
            } finally {
                desbloquear_elemento($("#contenido-wizard"));
            }
        },
    }
});


var appModalCancelarFactura = new Vue({
    el: '#vue-modal-cancelar-factura',
    data: {
        id: '',
        lista_formas_cancelacion: [
            { ID: '01', DESCRIPCION: '01 - Comprobantes emitidos con errores con relación' },
            { ID: '02', DESCRIPCION: '02 - Comprobantes emitidos con errores sin relación' },
            { ID: '03', DESCRIPCION: '03 - No se llevó a cabo la operación' },
            { ID: '04', DESCRIPCION: '04 - Operación nominativa relacionada en una factura global' }
        ],
        motivo_cancelacion: null,
        lista_datos_cancelacion: {},
        uuid_relacionado: '',
    },
    methods: {
        set_datos_insertar: function(_id, datos)
        {
            this.id = _id;
            this.motivo_cancelacion = null;
            this.uuid_relacionado = '';
            this.lista_datos_cancelacion = datos;
        },
        limpiar: function()
        {
            this.id = '';
            this.motivo_cancelacion = null;
            this.uuid_relacionado = '';
            this.lista_datos_cancelacion = {};
        },

        validar: function()
        {
            if(this.motivo_cancelacion == null)
            {
                toastr.error("Elige un motivo de cancelación");
                return false;
            }
            if(this.motivo_cancelacion === '01')
            {
                if(this.uuid_relacionado.trim() === '')
                {
                    toastr.error("El folio relacionado es obligatorio para el motivo seleccionado");
                    return false;
                }
            }
            return true;
        },

        cancelar_factura: async function()
        {
            if(!this.validar())
            {
                return;
            }

            this.lista_datos_cancelacion.ID_FACTURA = this.id;
            this.lista_datos_cancelacion.MOTIVO = this.motivo_cancelacion;

            if(this.motivo_cancelacion === '01')
            {
                this.lista_datos_cancelacion.UUID_RELACIONADO = this.uuid_relacionado;
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/cancelar_factura/', this.lista_datos_cancelacion);

            if(response.data.response === "success")
            {
                Swal.fire({
                    title: response.data.title,
                    html: `
                        <p><strong>Mensaje:</strong> ${response.data.data.mensaje}</p>
                        <p><strong>RID:</strong> ${response.data.data.rid}</p>
                    `,
                    icon: response.data.response,
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if(result.isConfirmed)
                    {
                        global_esconder_modal('vue-modal-cancelar-factura');
                        app.filtrar_facturas();
                        this.limpiar();
                    }
                });
                desbloquear_elemento('body');
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.mensaje_error, response.data.response, confirmButtonText = 'OK');
                global_esconder_modal('vue-modal-cancelar-factura');
                this.limpiar();
                desbloquear_elemento('body');
                return;
            }
        },
    }
});