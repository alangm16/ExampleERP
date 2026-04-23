axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

//=== Controlador del buscador ===
var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_registros: 0,
        total_de_paginas: 0,
        pagina_actual: 1
    },
    methods: {
        //=== Referencia al método para buscar las facturas ===
        buscar: function() 
        {
            appFacturacion.busqueda = this.busqueda;
            appFacturacion.pagina_actual = 1;
            appFacturacion.get_facturas();
        }
    }
});

//=== Controlador de la tabla de registros de facturas ===
var appFacturacion = new Vue({
    el: '#vue-facturacion',
    data: {
        facturas: [],
        total_registros: 0,
        total_de_paginas: 0,
        pagina_actual: 1,
        registros_por_pagina: 15,
        busqueda: "",
        factura_preview: null,
        cargando_factura: false,
        error_factura: false,
        mensaje_error_factura: '',
        id_pedido_preview: null,
        logo_empresa: null,
        nombre_empresa: null,
        productos_factura: []
    },
    mounted: function() {
        this.get_facturas();
    },
    methods: {
        //=== Método para obtener las facturas ===
        get_facturas: async function() 
        {
            let url = GLOBAL_APISERVER + '/private/nodum-facturacion/list_facturacion/';
            let params = [];
            
            if(this.busqueda) 
            {
                params.push('busqueda=' + encodeURIComponent(this.busqueda));
            }
            
            params.push('pagina=' + this.pagina_actual);
            params.push('registros_pagina=' + this.registros_por_pagina);
            
            if(params.length > 0) 
            {
                url += '?' + params.join('&');
            }

            let response = await axios.get(url);

            if(response.data.response == "success")
            {
                this.facturas = response.data.data;
                this.total_registros = response.data.total_registros;
                this.total_de_paginas = response.data.total_de_paginas;
                
                // Sincronizar con appSearch
                appSearch.total_registros = response.data.total_registros;
                appSearch.total_de_paginas = response.data.total_de_paginas;
                appSearch.pagina_actual = this.pagina_actual;
            }
            else
            {
                this.facturas = [];
                this.total_registros = 0;
                this.total_de_paginas = 0;
                
                // Sincronizar con appSearch
                appSearch.total_registros = 0;
                appSearch.total_de_paginas = 0;
                appSearch.pagina_actual = 1;
            }
        },
        
        //=== Método para buscar las facturas ===
        buscar: function() 
        {
            this.pagina_actual = 1;
            this.get_facturas();
        },

        //=== Método para cambiar de página ===
        mover_pagina: async function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
            await this.get_facturas();
        },

        //=== Método para ir a la primera página ===
        primera_pagina: async function()
        {
            if(this.pagina_actual > 1)
            {
                this.pagina_actual = 1;
                await this.get_facturas();
            }
        },

        //=== Método para ir a la última página ===
        ultima_pagina: async function()
        {
            if(this.pagina_actual < this.total_de_paginas)
            {
                this.pagina_actual = this.total_de_paginas;
                await this.get_facturas();
            }
        },

        //=== Método para abrir modal de vista previa ===
        ver_detalle_factura: async function(id_pedido)
        {
            this.id_pedido_preview = id_pedido;
            this.factura_preview = null;
            this.cargando_factura = true;
            this.error_factura = false;
            this.mensaje_error_factura = '';
            
            $('#modal-vista-previa-factura').modal('show');
            await this.cargar_datos_factura_completa(id_pedido);
        },

        //=== Método para cargar todos los datos de la factura ===
        cargar_datos_factura_completa: async function(id_pedido)
        {
            let response_factura = await axios.get(GLOBAL_APISERVER + '/public/facturacion/obtener_factura_pedido/?id_pedido=' + id_pedido);
            
            if(response_factura.data.response !== "success")
            {
                this.error_factura = true;
                this.mensaje_error_factura = response_factura.data.message || 'No se pudo cargar la factura';
                this.cargando_factura = false;
                return;
            }
            
            this.factura_preview = response_factura.data.data;
            
            let response_empresa = await axios.get(GLOBAL_APISERVER + '/private/nodum-facturacion/obtener_datos_empresa_facturacion/');
            
            if(response_empresa.data.response !== "success")
            {
                this.error_factura = true;
                this.mensaje_error_factura = 'Error al cargar datos de la empresa: ' + (response_empresa.data.message || 'Error desconocido');
                this.cargando_factura = false;
                return;
            }
            
            let response_productos = await axios.get(GLOBAL_APISERVER + '/private/nodum-facturacion/datos_previsualizacion/facturacion/?id_pedido=' + id_pedido);
            
            if(response_productos.data.response !== "success")
            {
                this.error_factura = true;
                this.mensaje_error_factura = 'Error al cargar productos: ' + (response_productos.data.message || 'Error desconocido');
                this.cargando_factura = false;
                return;
            }
            
            this.logo_empresa = response_empresa.data.data.GRL_LOGO_DOCUMENTOS || null;
            this.nombre_empresa = response_empresa.data.data.GRL_NOMBRE_EMPRESA || '';
            this.productos_factura = response_productos.data.data.PRODUCTOS || [];
            
            if(this.factura_preview.xml)
            {
                this.factura_preview.rfc_proveedor = this.extraer_rfc_proveedor_del_xml(this.factura_preview.xml);
            }
            
            this.generar_vista_previa_pdf();
        },

        //=== Método para generar vista previa del PDF ===
        generar_vista_previa_pdf: function()
        {
            if(typeof pdfMake === 'undefined')
            {
                this.error_factura = true;
                this.mensaje_error_factura = 'La librería pdfMake no está disponible. Recarga la página.';
                this.cargando_factura = false;
                return;
            }
            
            if(typeof QRCode === 'undefined')
            {
                this.error_factura = true;
                this.mensaje_error_factura = 'La librería QRCode no está disponible. Recarga la página.';
                this.cargando_factura = false;
                return;
            }

            const informacion_fiscal = {
                RFC_EMISOR: this.factura_preview.rfc_emisor,
                RAZON_SOCIAL_EMISOR: this.factura_preview.razon_social_emisor,
                LUGAR_EXPEDICION: this.factura_preview.lugarexpedicion,
                FECHA_EXPEDICION: this.factura_preview.fecha_expedicion,
                RFC_RECEPTOR: this.factura_preview.rfc_receptor,
                RAZON_SOCIAL_RECEPTOR: this.factura_preview.razon_social_cliente,
                CODIGO_POSTAL_RECEPTOR: this.factura_preview.codigo_postal_receptor,
                REGIMEN_FISCAL_RECEPTOR: this.factura_preview.regimen_fiscal_receptor,
                REGIMEN_FISCAL_EMISOR: this.factura_preview.regimen_fiscal_emisor,
                USO_CFDI_RECEPTOR: this.factura_preview.uso_cfdi_receptor,
                CLAVE_USO_CFDI_RECEPTOR: this.factura_preview.clave_uso_cfdi,
                CLAVE_REGIMEN_FISCAL_RECEPTOR: this.factura_preview.clave_regimen_fiscal_receptor,
                TIPO_COMPROBANTE_RECEPTOR: this.factura_preview.clave_tipo_comprobante + " - " + this.factura_preview.tipo_comprobante,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                MONEDA: this.factura_preview.moneda,
                CLAVE_MONEDA: this.factura_preview.clave_moneda,
                ID_PEDIDO: this.factura_preview.id_pedido,
                FOLIO_FACTURA: this.factura_preview.folio_factura,
                CODIGO_POSTAL_EMISOR: this.factura_preview.codigo_postal_emisor,
                CLAVE_MUNICIPIO_EMISOR: this.factura_preview.clave_municipio_emisor,
                CLAVE_COLONIA_EMISOR: this.factura_preview.clave_colonia_emisor,
                CLAVE_ESTADO_EMISOR: this.factura_preview.clave_estado_emisor,
                CLAVE_PAIS_EMISOR: this.factura_preview.clave_pais_emisor,
                VIALIDAD_EMISOR: this.factura_preview.vialidad_emisor,
                TIPO_VIALIDAD_EMISOR: this.factura_preview.tipo_vialidad_emisor,
                NO_EXTERIOR_EMISOR: this.factura_preview.no_exterior_emisor,
                NO_INTERIOR_EMISOR: this.factura_preview.no_interior_emisor,
                ENTRE_CALLES_EMISOR: this.factura_preview.entre_calles_emisor,
                RFC_RECEPTOR_CLIENTE: this.factura_preview.rfc_receptor_cliente,
                DIRECCION_RECEPTOR: this.factura_preview.direccion_receptor
            };
            
            const conceptos = {
                PRODUCTOS: this.productos_factura,
                MONEDA: this.factura_preview.moneda,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                SUBTOTAL: this.factura_preview.subtotal,
                TOTAL: this.factura_preview.total,
                IMPUESTOS_TRASLADADOS: this.calcular_impuestos_trasladados()
            };
            
            const sellos_certificacion = {
                UUID: this.factura_preview.uuid,
                SELLO_DIGITAL_CFDI: this.factura_preview.sello_digital_cfdi,
                SELLO_DIGITAL_SAT: this.factura_preview.sello_digital_sat,
                CERTIFICADO_SAT: this.factura_preview.certificado_sat,
                CERTIFICADO_CSD_EMISOR: this.factura_preview.certificado_csd_emisor,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor || null,
                FECHA_HORA_CERTIFICACION: this.factura_preview.fecha_expedicion || null,
                CADENA_ORIGINAL_SAT: "||1.1|" + this.factura_preview.uuid + "|" + this.factura_preview.fecha_expedicion + "|" + (this.factura_preview.rfc_proveedor || this.factura_preview.rfc_emisor) + "||" + this.factura_preview.sello_digital_cfdi + "|" + this.factura_preview.certificado_sat + "||"
            };
            
            const qr = '';
            const impuestos_locales = [];
            
            const doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal,
                conceptos,
                sellos_certificacion,
                qr,
                impuestos_locales
            );
            
            const iframe = document.getElementById('iframePreviewPDF');
            
            pdfMake.createPdf(doc_definition).getDataUrl((dataUrl) =>
            {
                iframe.src = dataUrl + '#toolbar=0&navpanes=0&scrollbar=1&zoom=page-fit';
                this.cargando_factura = false;
            });
        },

        //=== Método para descargar PDF ===
        descargar_pdf_factura: function()
        {
            if(!this.factura_preview)
            {
                toastr.error('No hay factura disponible para descargar');
                return;
            }
            
            if(typeof pdfMake === 'undefined')
            {
                toastr.error('La librería pdfMake no está disponible');
                return;
            }
            
            const informacion_fiscal = {
                RFC_EMISOR: this.factura_preview.rfc_emisor,
                RAZON_SOCIAL_EMISOR: this.factura_preview.razon_social_emisor,
                LUGAR_EXPEDICION: this.factura_preview.lugarexpedicion,
                FECHA_EXPEDICION: this.factura_preview.fecha_expedicion,
                RFC_RECEPTOR: this.factura_preview.rfc_receptor,
                RAZON_SOCIAL_RECEPTOR: this.factura_preview.razon_social_cliente,
                CODIGO_POSTAL_RECEPTOR: this.factura_preview.codigo_postal_receptor,
                REGIMEN_FISCAL_RECEPTOR: this.factura_preview.regimen_fiscal_receptor,
                REGIMEN_FISCAL_EMISOR: this.factura_preview.regimen_fiscal_emisor,
                USO_CFDI_RECEPTOR: this.factura_preview.uso_cfdi_receptor,
                CLAVE_USO_CFDI_RECEPTOR: this.factura_preview.clave_uso_cfdi,
                CLAVE_REGIMEN_FISCAL_RECEPTOR: this.factura_preview.clave_regimen_fiscal_receptor,
                TIPO_COMPROBANTE_RECEPTOR: this.factura_preview.clave_tipo_comprobante + " - " + this.factura_preview.tipo_comprobante,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor || null,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                MONEDA: this.factura_preview.moneda,
                CLAVE_MONEDA: this.factura_preview.clave_moneda,
                ID_PEDIDO: this.factura_preview.id_pedido,
                FOLIO_FACTURA: this.factura_preview.folio_factura,
                CODIGO_POSTAL_EMISOR: this.factura_preview.codigo_postal_emisor,
                CLAVE_MUNICIPIO_EMISOR: this.factura_preview.clave_municipio_emisor,
                CLAVE_COLONIA_EMISOR: this.factura_preview.clave_colonia_emisor,
                CLAVE_ESTADO_EMISOR: this.factura_preview.clave_estado_emisor,
                CLAVE_PAIS_EMISOR: this.factura_preview.clave_pais_emisor,
                VIALIDAD_EMISOR: this.factura_preview.vialidad_emisor,
                TIPO_VIALIDAD_EMISOR: this.factura_preview.tipo_vialidad_emisor,
                NO_EXTERIOR_EMISOR: this.factura_preview.no_exterior_emisor,
                NO_INTERIOR_EMISOR: this.factura_preview.no_interior_emisor,
                ENTRE_CALLES_EMISOR: this.factura_preview.entre_calles_emisor,
                RFC_RECEPTOR_CLIENTE: this.factura_preview.rfc_receptor_cliente,
                DIRECCION_RECEPTOR: this.factura_preview.direccion_receptor
            };

            const conceptos = {
                PRODUCTOS: this.productos_factura,
                MONEDA: this.factura_preview.moneda,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                SUBTOTAL: this.factura_preview.subtotal,
                TOTAL: this.factura_preview.total,
                IMPUESTOS_TRASLADADOS: this.calcular_impuestos_trasladados()
            };
            
            const sellos_certificacion = {
                UUID: this.factura_preview.uuid,
                SELLO_DIGITAL_CFDI: this.factura_preview.sello_digital_cfdi,
                SELLO_DIGITAL_SAT: this.factura_preview.sello_digital_sat,
                CERTIFICADO_SAT: this.factura_preview.certificado_sat,
                CERTIFICADO_CSD_EMISOR: this.factura_preview.certificado_csd_emisor,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor || null,
                FECHA_HORA_CERTIFICACION: this.factura_preview.fecha_expedicion || null,
                CADENA_ORIGINAL_SAT: "||1.1|" + this.factura_preview.uuid + "|" + this.factura_preview.fecha_expedicion + "|" + (this.factura_preview.rfc_proveedor || this.factura_preview.rfc_emisor) + "||" + this.factura_preview.sello_digital_cfdi + "|" + this.factura_preview.certificado_sat + "||"
            };
            
            const qr = '';
            const impuestos_locales = [];
            
            const doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal,
                conceptos,
                sellos_certificacion,
                qr,
                impuestos_locales
            );
            
            pdfMake.createPdf(doc_definition).download(`factura_${this.factura_preview.uuid}.pdf`);
            toastr.success('PDF descargado correctamente');
        },

        //=== Método para descargar XML ===
        descargar_xml_factura: function()
        {
            if(!this.factura_preview || !this.factura_preview.xml)
            {
                toastr.error('No hay XML disponible para descargar');
                return;
            }
            
            let xml_contenido = this.factura_preview.xml;
            
            if(!xml_contenido.startsWith('<?xml'))
            {
                xml_contenido = atob(xml_contenido);
            }
            
            const blob = new Blob([xml_contenido], { type: 'application/xml' });
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `factura_${this.factura_preview.uuid}.xml`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
            
            toastr.success('XML descargado correctamente');
        },

        //=== Método para descargar ZIP ===
        descargar_zip_factura: function()
        {
            if(!this.factura_preview)
            {
                toastr.error('No hay factura disponible para descargar');
                return;
            }
            
            if(typeof pdfMake === 'undefined' || typeof JSZip === 'undefined')
            {
                toastr.error('Las librerías necesarias no están disponibles');
                return;
            }
            
            const informacion_fiscal = {
                RFC_EMISOR: this.factura_preview.rfc_emisor,
                RAZON_SOCIAL_EMISOR: this.factura_preview.razon_social_emisor,
                LUGAR_EXPEDICION: this.factura_preview.lugarexpedicion,
                FECHA_EXPEDICION: this.factura_preview.fecha_expedicion,
                RFC_RECEPTOR: this.factura_preview.rfc_receptor,
                RAZON_SOCIAL_RECEPTOR: this.factura_preview.razon_social_cliente,
                CODIGO_POSTAL_RECEPTOR: this.factura_preview.codigo_postal_receptor,
                REGIMEN_FISCAL_RECEPTOR: this.factura_preview.regimen_fiscal_receptor,
                REGIMEN_FISCAL_EMISOR: this.factura_preview.regimen_fiscal_emisor,
                USO_CFDI_RECEPTOR: this.factura_preview.uso_cfdi_receptor,
                CLAVE_USO_CFDI_RECEPTOR: this.factura_preview.clave_uso_cfdi,
                CLAVE_REGIMEN_FISCAL_RECEPTOR: this.factura_preview.clave_regimen_fiscal_receptor,
                TIPO_COMPROBANTE_RECEPTOR: this.factura_preview.clave_tipo_comprobante + " - " + this.factura_preview.tipo_comprobante,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor || null,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                MONEDA: this.factura_preview.moneda,
                CLAVE_MONEDA: this.factura_preview.clave_moneda,
                ID_PEDIDO: this.factura_preview.id_pedido,
                FOLIO_FACTURA: this.factura_preview.folio_factura,
                CODIGO_POSTAL_EMISOR: this.factura_preview.codigo_postal_emisor,
                CLAVE_MUNICIPIO_EMISOR: this.factura_preview.clave_municipio_emisor,
                CLAVE_COLONIA_EMISOR: this.factura_preview.clave_colonia_emisor,
                CLAVE_ESTADO_EMISOR: this.factura_preview.clave_estado_emisor,
                CLAVE_PAIS_EMISOR: this.factura_preview.clave_pais_emisor,
                VIALIDAD_EMISOR: this.factura_preview.vialidad_emisor,
                TIPO_VIALIDAD_EMISOR: this.factura_preview.tipo_vialidad_emisor,
                NO_EXTERIOR_EMISOR: this.factura_preview.no_exterior_emisor,
                NO_INTERIOR_EMISOR: this.factura_preview.no_interior_emisor,
                ENTRE_CALLES_EMISOR: this.factura_preview.entre_calles_emisor,
                RFC_RECEPTOR_CLIENTE: this.factura_preview.rfc_receptor_cliente,
                DIRECCION_RECEPTOR: this.factura_preview.direccion_receptor
            };
            
            const conceptos = {
                PRODUCTOS: this.productos_factura,
                MONEDA: this.factura_preview.moneda,
                METODO_PAGO: this.factura_preview.metodo_pago,
                FORMA_PAGO: this.factura_preview.forma_pago,
                SUBTOTAL: this.factura_preview.subtotal,
                TOTAL: this.factura_preview.total,
                IMPUESTOS_TRASLADADOS: this.calcular_impuestos_trasladados()
            };
            
            const sellos_certificacion = {
                UUID: this.factura_preview.uuid,
                SELLO_DIGITAL_CFDI: this.factura_preview.sello_digital_cfdi,
                SELLO_DIGITAL_SAT: this.factura_preview.sello_digital_sat,
                CERTIFICADO_SAT: this.factura_preview.certificado_sat,
                CERTIFICADO_CSD_EMISOR: this.factura_preview.certificado_csd_emisor,
                RFC_PROVEEDOR: this.factura_preview.rfc_proveedor || null,
                FECHA_HORA_CERTIFICACION: this.factura_preview.fecha_expedicion || null,
                CADENA_ORIGINAL_SAT: "||1.1|" + this.factura_preview.uuid + "|" + this.factura_preview.fecha_expedicion + "|" + (this.factura_preview.rfc_proveedor || this.factura_preview.rfc_emisor) + "||" + this.factura_preview.sello_digital_cfdi + "|" + this.factura_preview.certificado_sat + "||"
            };
            
            const qr = '';
            const impuestos_locales = [];
            
            const doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal,
                conceptos,
                sellos_certificacion,
                qr,
                impuestos_locales
            );
            
            let xml_contenido = this.factura_preview.xml;
            if(!xml_contenido.startsWith('<?xml'))
            {
                xml_contenido = atob(xml_contenido);
            }
            
            const zip = new JSZip();
            
            pdfMake.createPdf(doc_definition).getBuffer((buffer) =>
            {
                zip.file(`factura_${this.factura_preview.uuid}.pdf`, buffer);
                zip.file(`factura_${this.factura_preview.uuid}.xml`, xml_contenido);
                
                zip.generateAsync({ type: 'blob' }).then((content) =>
                {
                    const url = window.URL.createObjectURL(content);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = `factura_${this.factura_preview.uuid}.zip`;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    window.URL.revokeObjectURL(url);
                    
                    toastr.success('ZIP descargado correctamente');
                });
            });
        },
        
        //=== Método para extraer RFC del proveedor certificador del XML ===
        extraer_rfc_proveedor_del_xml: function(xml_string)
        {
            try
            {
                let xml_content = xml_string;
                
                if(!xml_content.startsWith('<?xml'))
                {
                    xml_content = atob(xml_content);
                }
                
                const parser = new DOMParser();
                const xml_doc = parser.parseFromString(xml_content, 'text/xml');
                
                const timbre_fiscal = xml_doc.getElementsByTagNameNS('http://www.sat.gob.mx/TimbreFiscalDigital', 'TimbreFiscalDigital')[0];
                
                if(timbre_fiscal)
                {
                    const rfc_proveedor = timbre_fiscal.getAttribute('RfcProvCertif');
                    return rfc_proveedor || null;
                }
                
                return null;
            }
            catch(error)
            {
                return null;
            }
        },
        
        //=== Método para calcular impuestos trasladados ===
        calcular_impuestos_trasladados: function()
        {
            let total_impuestos_trasladados = 0;
            
            if(this.productos_factura && this.productos_factura.length > 0)
            {
                this.productos_factura.forEach(producto => {
                    if(producto.IMPUESTOS && producto.IMPUESTOS.length > 0)
                    {
                        producto.IMPUESTOS.forEach(impuesto => {
                            if(impuesto.TIPO_IMPUESTO === 'TRASLADADO')
                            {
                                total_impuestos_trasladados += parseFloat(impuesto.IMPORTE || 0);
                            }
                        });
                    }
                });
            }
            
            return total_impuestos_trasladados.toFixed(2);
        },
        
        cancelar_factura: async function(id_factura, id_pedido)
        {
            Swal.fire({
                title: "¿Cancelar factura?",
                html: "¿Estás seguro de que deseas cancelar esta factura?<br><br><strong>Esta acción no se puede deshacer.</strong>",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, cancelar",
                cancelButtonText: "No, mantener",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6"
            }).then(async (result) => {
                if(result.isConfirmed)
                {
                    let data = {
                        ID_FACTURA: id_factura
                    };
                    let response = await axios.put(GLOBAL_APISERVER + '/private/nodum-facturacion/cancelar_factura/', data);
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.message);
                        await this.get_facturas();
                    }
                    else
                    {
                        toastr.error(response.data.message || "Error al cancelar la factura");
                    }
                }
            });
        }
    }
});