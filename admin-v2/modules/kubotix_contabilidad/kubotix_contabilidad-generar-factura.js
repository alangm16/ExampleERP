axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        razon_social_emisor:"",
        info_fiscal:{},
        info_factura:{},
        id_factura: "",
        documento: {},
    },
    mounted: async function () {
        await this.get_info_documento();
    },
    methods: {
        get_info_documento: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/documentos/all_variables/');
            if(response.data.response === 'success')
            {
                this.documento = response.data.data;
                this.documento.GRL_NOMBRE_EMPRESA = this.documento.GRL_NOMBRE_EMPRESA == "false" ? null : this.documento.GRL_NOMBRE_EMPRESA;
                this.documento.GRL_LOGO_DOCUMENTOS = this.documento.GRL_LOGO_DOCUMENTOS == "false" ? null : this.documento.GRL_LOGO_DOCUMENTOS;
                try{
                    if(this.documento.GRL_LOGO_DOCUMENTOS)
                    {
                        const image = GLOBAL_REPOSERVER + "/kubotix/logos_documentos/"+ this.documento.GRL_LOGO_DOCUMENTOS;
                        //Verificar si la imagen existe
                        const response = await fetch(image);
                        if(!response.ok)
                        {
                            this.documento.GRL_LOGO_DOCUMENTOS = null;
                        }

                        //Convertir la imagen a base64
                        this.documento.GRL_LOGO_DOCUMENTOS = await this.covertidor_base64(image);
                    }
                }
                catch
                {
                    this.documento.GRL_LOGO_DOCUMENTOS = null;
                }
            }
            
        },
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
        validar_form: function ()
        {
            appDatoGenerales.validar_form();
        },
        show_modal_ver_previa: async function (_name_frame)
        {
            if(!await appDatoGenerales.validar_form())
                return;

            if(appProductoServicio.validar_productos())
            {
                bloquear_elemento('body', '#000000', 0.2, 'primary', "Generando vista previa...");
                await this.info_factura_general();
                await appModaVerPdf.renderPdf(_name_frame);
                global_mostrar_modal('modal-ver-pdf');
                desbloquear_elemento('body');
            }
            else
            {
                global_crear_swalfire_sin_accion('Error', 'No se pueden guardar facturas sin productos.', 'error', 'Ok, entendido');
            }

        },
        info_factura_general: async function ()
        {
            let cliente = {};
            if(appDatosCliente.cliente_frecuente === 'otro')
            {
                cliente = {
                    RFC: appDatosCliente.rfc_cliente,
                    RAZON_SOCIAL: appDatosCliente.razon_social,
                    CLAVE_CODIGO_POSTAL: appDatosCliente.codigo_postal_cliente,
                    CLAVE_REGIMEN_FISCAL: appDatosCliente.regimen_fiscal_cliente,
                };
            }
            else
            {
                cliente = appDatosCliente.list_clientes.find(cliente => cliente.ID_CLIENTE_REGIMEN_FISCAL === appDatosCliente.cliente_frecuente);
            }
            this.info_factura = {
                INFORMACION_FISCAL: {
                    //DATOS GENERALES
                    "FOLIO_FISCAL": "",
                    "NO_SERIE_CSD": "",
                    "CLAVE_METODO_PAGO": appDatoGenerales.metodo_pago,
                    "CLAVE_FORMA_PAGO": appDatoGenerales.forma_pago,
                    "CLAVE_MONEDA": appDatoGenerales.moneda,
                    "TIPO_CAMBIO": appDatoGenerales.tipo_cambio,
                    "CLAVE_TIPO_COMPROBANTE": appDatoGenerales.tipo_factura,
                    "EFECTO_COMPROBANTE": appDatoGenerales.list_tipos_comprobante.find(comprobante => comprobante.CLAVE === appDatoGenerales.tipo_factura).DESCRIPCION,
                    "FECHA_HORA_EMISION": appDatoGenerales.fecha_emision,
                    "CODIGO_POSTAL_FECHA_HORA_EMISION": appDatoGenerales.emiso_codigo_postal + " " + appDatoGenerales.fecha_emision,
                    "EXPORTACION": "No aplica",

                    //EMISOR
                    "RFC_EMISOR": appDatoGenerales.rfc_emisor,
                    "NOMBRE_EMISOR": this.razon_social_emisor,
                    "ID_REGIMEN_FISCAL_EMISOR": appDatoGenerales.regimen_fiscal,
                    "CODIGO_POSTAL_EMISOR": appDatoGenerales.emiso_codigo_postal,
                    "CLAVE_REGIMEN_FISCAL": appDatoGenerales.regimen_fiscal,
                    "REGIMEN_FISCAL": appDatoGenerales.list_regimen_fiscal.find(regimen => regimen.CLAVE === appDatoGenerales.regimen_fiscal).DESCRIPCION,

                    //RECEPTOR
                    "ID_CLIENTE": cliente.ID_CLIENTE,
                    "RFC_RECEPTOR": cliente.RFC,
                    "NOMBRE_RECEPTOR": appDatosCliente.razon_social,
                    "RAZON_SOCIAL_CLIENTE": appDatosCliente.razon_social,
                    "USO_CFDI_RECEPTOR REGIMEN_FISCAL_RECEPTOR": appDatosCliente.list_usos_cfdi.find(uso => uso.CLAVE === appDatosCliente.uso_factura).DESCRIPCION,
                    "REGIMEN_FISCAL_RECEPTOR": appDatosCliente.list_regimen_fiscal.find(regimen => regimen.CLAVE === appDatosCliente.regimen_fiscal_cliente).DESCRIPCION,
                    "CLAVE_REGIMEN_FISCAL_RECEPTOR": appDatosCliente.regimen_fiscal_cliente,
                    "CLAVE_USO_CFDI": appDatosCliente.uso_factura,
                    "CODIGO_POSTAL_RECEPTOR": appDatosCliente.codigo_postal_cliente,

                },
                CONCEPTOS:{
                    "CONCEPTOS": appProductoServicio.list_productos,
                    "MONEDA": appDatoGenerales.moneda,
                    "SUBTOTAL": appProductoServicio.subtotal_general,
                    "IMPUESTOS_TRASLADADOS": appProductoServicio.impuestos_trasladados,
                    "TOTAL": appProductoServicio.total_general,
                    "METODO_PAGO": appDatoGenerales.list_metodos_pago.find(metodo => metodo.CLAVE === appDatoGenerales.metodo_pago).DESCRIPCION,
                    "FORMA_PAGO": appDatoGenerales.list_formas_pago.find(forma => forma.CLAVE === appDatoGenerales.forma_pago).DESCRIPCION,
                    "DESCUENTO_TICKET": "0.00",
                },
                IMPUESTOS_LOCALES: {
                    "IMPUESTOS_LOCALES_RETENIDOS": appModalImpuestos.list_impuestos_retenidos,
                    "TOTAL_IMPUESTOS_LOCALES_RETENIDOS": appModalImpuestos.monto_total_retenido,
                    "IMPUESTOS_LOCALES_TRASLADADOS": appModalImpuestos.list_impuestos_trasladados,
                    "TOTAL_IMPUESTOS_LOCALES_TRASLADADOS": appModalImpuestos.monto_total_trasladado,
                },
            };
        },
        sella_factura: async function (_name_frame)
        {
            if(!await appDatoGenerales.validar_form())
                return;

            if(appProductoServicio.validar_productos())
            {
                await this.info_factura_general();
                await appModaVerPdf.renderPdf(_name_frame);
                global_mostrar_modal('modal-sellar-factura');
            }
            else
            {
                global_crear_swalfire_sin_accion('Error', 'No se pueden guardar facturas sin productos.', 'error', 'Ok, entendido');
            }
        },
        guardar_actualizar_factura: async function ()
        {
            // if(!await this.info_factura_general())
            //     return;
            if(!await appDatoGenerales.validar_form())
                return;
            if(appProductoServicio.validar_productos())
            {
                await this.info_factura_general();
                if(this.id_factura === "" || this.id_factura === null)
                {
                    bloquear_elemento('body', '#000000', 0.2, 'primary', "Guardando factura...");
                    let response = await this.guardar_factura();
                    if(response)
                    {
                        if(response.data.response === 'success')
                        {
                            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok, entendido');
                            this.id_factura = response.data.data;
                            await this.get_obtener_factura();
                            setTimeout(() =>{
                                Swal.close();
                            }, 1500);
                        }
                        else
                        {
                            global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, 'Ok, entendido', './?view=kubotix_contabilidad-facturas');
                        }
                    }
                    desbloquear_elemento('body');

                }
                else
                {
                    bloquear_elemento('body', '#000000', 0.2, 'primary', "Actualizando factura...");
                    let response = await this.actualizar_factura();
                    if(response)
                    {
                        if(response.data.response === 'success')
                        {
                            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok, entendido');
                            await this.get_obtener_factura();
                            setTimeout(() =>{
                                Swal.close();
                            }, 1500);
                        }
                        else
                        {
                            global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, 'Ok, entendido', './?view=kubotix_contabilidad-facturas');
                        }
                    }
                    desbloquear_elemento('body');

                }
            }
            else
            {
                global_crear_swalfire_sin_accion('Error', 'No se pueden guardar facturas sin productos.', 'error', 'Ok, entendido');
            }
        },
        guardar_factura: async function ()
        {
            try 
            {
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/datos_factura/', this.info_factura);
                if(response.data.response === 'success')
                {
                    this.id_factura = response.data.data;
                }
                return response;

            }
            catch
            {
                return false;
            }
        },
        actualizar_factura: async function ()
        {
            try
            {
                if(this.id_factura !== "" && this.id_factura !== null)
                {
                    let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/datos_factura/?id_factura=' + this.id_factura, this.info_factura);
                    return response;
                }
            }
            catch
            {
                return false;
            }
        },
        get_obtener_factura: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/obtener_factura/?id_factura=' + this.id_factura);
            if(response.data.response === 'success')
            {
                //DATOS GENERALES
                this.razon_social_emisor = response.data.data.DETALLE_FACTURA.RAZON_SOCIAL_EMISOR;
                appDatoGenerales.rfc_emisor = response.data.data.DETALLE_FACTURA.RFC_EMISOR;
                appDatoGenerales.regimen_fiscal = response.data.data.DETALLE_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR;
                appDatoGenerales.emiso_codigo_postal = response.data.data.DETALLE_FACTURA.CODIGO_POSTAL_EMISOR;
                appDatoGenerales.fecha_emision = response.data.data.DETALLE_FACTURA.FECHA_EXPEDICION_FACTURA;
                appDatoGenerales.tipo_factura = response.data.data.DETALLE_FACTURA.CLAVE_TIPO_DE_COMPROBANTE;
                appDatoGenerales.forma_pago = response.data.data.DETALLE_FACTURA.CLAVE_FORMA_PAGO;
                appDatoGenerales.metodo_pago = response.data.data.DETALLE_FACTURA.CLAVE_METODO_PAGO;
                appDatoGenerales.moneda = response.data.data.DETALLE_FACTURA.CLAVE_MONEDA;
                appDatoGenerales.tipo_cambio = response.data.data.DETALLE_FACTURA.TIPO_CAMBIO;

                //CLIENTE
                Vue.nextTick(() => {
                    appDatosCliente.cliente_frecuente = response.data.data.DETALLE_FACTURA.ID_CLIENTE_REGIMEN_FISCAL;
                    appDatosCliente.id_cliente_regimen_fiscal = response.data.data.DETALLE_FACTURA.ID_CLIENTE_REGIMEN_FISCAL;
                    //modificar el cliente con el id_cliente_regimen_fiscal
                    appDatosCliente.razon_social = response.data.data.DETALLE_FACTURA.RAZON_SOCIAL_CLIENTE;
                    appDatosCliente.codigo_postal_cliente = response.data.data.DETALLE_FACTURA.CODIGO_POSTAL_RECEPTOR;
                    appDatosCliente.regimen_fiscal_cliente = response.data.data.DETALLE_FACTURA.CLAVE_REGIMEN_FISCAL;
                    appDatosCliente.uso_factura = response.data.data.DETALLE_FACTURA.CLAVE_USO_CFDI;

                });

                //PRODUCTOS Y/O SERVICIOS
                appProductoServicio.list_productos = response.data.data.PRODUCTOS_SERVICIOS;
                //IMPUESTOS LOCALES
                appModalImpuestos.list_impuestos_retenidos = response.data.data.IMPUESTOS_LOCALES.RETENIDOS;
                appModalImpuestos.list_impuestos_trasladados = response.data.data.IMPUESTOS_LOCALES.TRASLADADOS;
            }
            else
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, 'Ok, entendido', './?view=kubotix_contabilidad-facturas');
            }
        }
    }
});

var appDatosCliente = new Vue({
    el: '#vue-datos-cliente',
    vuetify: new Vuetify(),
    data: {
        list_clientes: [],
        cliente_frecuente: null,
        rfc_cliente: null,
        razon_social: null,
        codigo_postal_cliente: null,
        list_regimen_fiscal: [],
        regimen_fiscal_cliente: null,
        list_usos_cfdi: [],
        uso_factura: null,
        id_cliente_regimen_fiscal: null,
    },
    watch:
    {
        regimen_fiscal_cliente:
        {
            handler: function(_val)
            {
                if(_val !== null && _val !== undefined && _val !== '')
                {
                    this.get_uso_cfdi();
                }
                else
                {
                    this.uso_factura = null;
                }
            },
            deep: true
        },
        cliente_frecuente:
        {
            handler: function(_val)
            {
                let th = this;
                if(_val !== null && _val !== undefined && _val !== '')
                {
                    Vue.nextTick(() => {
                        if(_val === 'otro')
                        {
                            th.limpiar_datos_cliente();
                            appDatoGenerales.form_validacion.addField('rfc_cliente', {
                                validators: {
                                    notEmpty: {
                                        message: 'El campo es requerido'
                                    },
                                    regexp: {
                                        regexp: /^[A-ZÑ&]{3,4}\d{6}(?:[A-Z\d]{3})?$/,
                                        message: 'El RFC no es válido'
                                    }
                                }
                            });
                            th.reset_datos_cliente();
                        }
                        else if(appSearch.id_factura == "" || appSearch.id_factura == null || th.id_cliente_regimen_fiscal !== _val || th.id_cliente_regimen_fiscal === null)
                        {
                            const rfc_valid = appDatoGenerales.form_validacion.getElements('rfc_cliente');
                            if(rfc_valid !== null && rfc_valid !== undefined && rfc_valid !== '')
                            {
                                appDatoGenerales.form_validacion.removeField('rfc_cliente');
                            }

                            th.id_cliente_regimen_fiscal = null;
                            appDatoGenerales.form_validacion.validate();
                            let cliente = th.list_clientes.find(cliente => cliente.ID_CLIENTE_REGIMEN_FISCAL === _val);
                            th.regimen_fiscal_cliente = cliente.CLAVE_REGIMEN_FISCAL? cliente.CLAVE_REGIMEN_FISCAL : null;
                            th.uso_factura = cliente.CLAVE_REGIMEN_FISCAL ? cliente.CLAVE_USO_CFDI ? cliente.CLAVE_USO_CFDI : null : null;
                            th.razon_social = cliente.RAZON_SOCIAL ? cliente.RAZON_SOCIAL : null;
                            th.codigo_postal_cliente = cliente.CLAVE_CODIGO_POSTAL ? cliente.CLAVE_CODIGO_POSTAL : null;

                        }
                    });
                }
                else
                {
                    this.limpiar_datos_cliente();
                    this.reset_datos_cliente();
                }
            },
            deep: true
        }
    },
    mounted: async function () {
        await this.get_clientes();
        await this.get_uso_cfdi();
        
        Vue.nextTick(async () => {
            appSearch.id_factura = global_id_factura;
            if(appSearch.id_factura !== "" && appSearch.id_factura !== null)
            {
                bloquear_elemento('body', '#000000', 0.2, 'primary', "Cargando datos del la factura...");
                await appSearch.get_obtener_factura();
                desbloquear_elemento('body');
            }
        });
        
    },
    methods: {
        limpiar_datos_cliente: function ()
        {
            this.regimen_fiscal_cliente = null;
            this.uso_factura = null;
            this.razon_social = null;
            this.codigo_postal_cliente = null;
            this.rfc_cliente = null;
            this.id_cliente_regimen_fiscal = null;
        },
        reset_datos_cliente: function ()
        {
                appDatoGenerales.form_validacion.resetField('razon_social');
                appDatoGenerales.form_validacion.resetField('codigo_posta_cliente');
                this.$refs.regimen_fiscal_cliente.resetValidation();
                this.$refs.uso_factura.resetValidation();
        },
        get_clientes: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/clientes/');
            this.list_clientes = response.data.data || [];
            // this.list_clientes.push({
            //                             ID_CLIENTE_REGIMEN_FISCAL: "otro",
            //                             RAZON_SOCIAL: '',
            //                             CLAVE_REGIMEN_FISCAL: null,
            //                             CLAVE_USO_CFDI: null,
            //                             CLAVE_CODIGO_POSTAL: null,
            //                             NOMBRE: 'Otro'
            //                         });
        },
        get_uso_cfdi: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/uso_cfdi/?regimen_fiscal=' + this.regimen_fiscal_cliente);
            this.list_usos_cfdi = response.data.data;
        },

    }
});

var appDatoGenerales = new Vue({
    el: '#vue-datos-generales',
    vuetify: new Vuetify(),
    data: {
        form_validacion: null,
        regimen_fiscal: null,
        list_regimen_fiscal: [],
        list_tipos_comprobante: [],
        tipo_factura: "I",
        list_formas_pago: [],
        forma_pago: null,
        list_metodos_pago: [],
        metodo_pago: null,
        list_modena: [],
        info_emisor: null,
        moneda: null,
        tipo_cambio: null,
        emiso_codigo_postal: null,
        fecha_emision: null,
        list_colonias: [],
        rfc_emisor: null,
        razon_social_emisor: null,
    },
    watch: {
        moneda: {
            handler: function (_val) {
                if(_val === 'MXN')
                {
                    const tipo_cambio_valid = this.form_validacion.getElements('tipo_cambio');
                    if(tipo_cambio_valid !== null && tipo_cambio_valid !== undefined && tipo_cambio_valid !== '')
                    {
                        this.form_validacion.resetField('tipo_cambio');
                        this.form_validacion.removeField('tipo_cambio');
                        this.tipo_cambio = null;
                    }
                }
                else
                {
                    this.form_validacion.addField('tipo_cambio', {
                        validators: {
                            notEmpty: {
                                message: 'Agregar el tipo de cambio'
                            },
                            numeric: {
                                message: 'El tipo de cambio debe ser un número'
                            },
                            greaterThan: {
                                message: 'El tipo de cambio debe ser mayor a 1',
                                min: 1
                            }
                        }
                    });
                }

            },
            deep: true
        },
    },
    mounted: async function () {
        await this.iniciar_validacion();
        await this.get_regimen_fiscal();
        await this.get_tipos_comprobante();
        await this.get_forma_pago();
        await this.get_metodos_pago();
        await this.get_moneda();
        if(appSearch.id_factura == "")
        {
            await this.get_info_emisor();
        }
    },
    methods: {
        iniciar_validacion: function ()
        {
            Vue.nextTick(() => {
                this.form_validacion = FormValidation.formValidation(
                    document.getElementById('kt_form_1'),
                    {
                        fields: {
                            codigo_postal: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el código postal'
                                    },
                                    regexp: {
                                        regexp: /^\d{5}$/,
                                        message: 'El código postal debe tener 5 dígitos'
                                    },
                                }
                            },
                            fecha_emision: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar la fecha de emisión'
                                    },
                                }
                            },
                            razon_social: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar nombre o razón social'
                                    },
                                }
                            },
                            codigo_posta_cliente: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el código postal del cliente'
                                    },
                                    regexp: {
                                        regexp: /^\d{5}$/,
                                        message: 'El código postal debe tener 5 dígitos'
                                    },
                                }
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        }
                    }
                );
            });
        },
        validar_vuetify: function ()
        {
            const datos_generales = ['regimen_fiscal', 'tipo_factura', 'forma_pago', 'metodo_pago', 'moneda'];
            let valido = true;
            datos_generales.forEach(campo => {
                if(!this.$refs[campo].validate(true))
                {
                    valido = false;
                }
            });

            const datos_cliente = ['cliente_frecuente', 'regimen_fiscal_cliente', 'uso_factura'];
            datos_cliente.forEach(campo => {
                if(!appDatosCliente.$refs[campo].validate(true))
                {
                    valido = false;
                }
            });
            return valido;
        },
        validar_form: async function ()
        {
            let resultado = await this.form_validacion.validate().then((status) => {
                if(!this.validar_vuetify() || status !== 'Valid')
                {
                    global_crear_swalfire_sin_accion('Asegúrate de llenar todos los campos requeridos antes de sellar tu factura.', 'Revisa cada campo y la vista previa para que validez tu factura antes de sellarla.', 'info', 'Ok, entendido');
                    return false;
                }
                else
                {
                    return true;
                }
            });
            return resultado;
        },
        get_info_emisor: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/emisor/generar_factura/');
            this.info_emisor = response.data.data;
            if(!this.info_emisor.ARCHIVO_CER || !this.info_emisor.ARCHIVO_KEY || !this.info_emisor.PASSWORD_CER)
            {
                global_crear_swalfire_redireccion_general("Error al cargar archivos CSD", "Primero debes subir tus archivos CSD", "warning", "Subir mis archivos", "./?view=kubotix_contabilidad-carga-efirma");
                return;
            }
            else if(!this.info_emisor.USUARIO_EXTERNO_TIMBRADO || !this.info_emisor.PASSWORD_EXTERNA_TIMBRADO)
            {
                global_crear_swalfire_redireccion_general("Accesos necesarios", "Contacta a tu agente de soporte para generar un usuario de timbrado con el que podrás acceder a esta funcionalidad", "warning", "¡Entendido!", "./?");
                return;
            }
            
            
            this.rfc_emisor = this.info_emisor.RFC;
            this.regimen_fiscal = this.info_emisor.CLAVE_REGIMEN_FISCAL;
            this.emiso_codigo_postal = this.info_emisor.CLAVE_CODIGO_POSTAL;
            this.fecha_emision = new Date().toISOString().substr(0, 10);
            appSearch.razon_social_emisor = this.info_emisor.RAZON_SOCIAL;
        },
        get_moneda: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/moneda/');
            this.list_modena = response.data.data;
        },
        get_regimen_fiscal: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/regimen_fiscal/');
            this.list_regimen_fiscal = response.data.data;
            appDatosCliente.list_regimen_fiscal = response.data.data;
        },
        get_tipos_comprobante: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/tipos_comprobante/');
            this.list_tipos_comprobante = response.data.data;
        },
        get_forma_pago: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/forma_pago/');
            this.list_formas_pago = response.data.data;
        },
        get_metodos_pago: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/metodo_pago/');
            this.list_metodos_pago = response.data.data;
        },
    }
});

var appProductoServicio = new Vue({
    el: '#vue-producto_servicio',
    data: {
        list_productos: [],
        total_general: 0.00,
        descuento_general: 0.00,
        impuestos_trasladados: 0.00,
        impuestos_retenidos: 0.00,
        subtotal_general: 0.00,
        existen_productos: false,
    },
    watch: {
        list_productos: {
            handler: function (_val) {
                this.calcular_totales();
                //existen productos que su valor archivado sea 0
                this.existen_productos = this.list_productos.some(producto => producto.ARCHIVADO === '0');
            },
            deep: true
        }
    },
    mounted: function () {
    },
    methods: {
        global_numero_a_moneda_mxn: function (_numero)
        {
            return global_numero_a_moneda_mxn(_numero);
        },
        show_modal_producto: function ()
        {
            global_mostrar_modal('vue-modal-producto');
            $("#modal-titulo-productos").html('Agregar producto y servicio');
            appModal.operacion = 'INSERTAR';
        },
        eliminar_producto: function (_index)
        {
            let th = this;
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar este producto de la lista?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed)
                {
                    this.list_productos[_index]["ARCHIVADO"] = "1";
                    this.list_productos[_index]["OPERACION"] = "ELIMINAR";
                    global_crear_swalfire_sin_accion('Producto eliminado', 'El producto ha sido eliminado correctamente.', 'success', 'Ok, entendido');
                }
            });
        },
        editar_producto: function (_index)
        {
            appModal.editar_producto(_index);
        },
        show_modal_impuestos: function ()
        {
            global_mostrar_modal('vue-modal-impuestos');
        },
        calcular_totales: function ()
        {
            this.subtotal_general = this.list_productos.reduce((total, producto) => {
                if(producto.ARCHIVADO === '0')
                {
                    return total + parseFloat(producto.CANTIDAD) * parseFloat(producto.VALOR_UNITARIO);
                }
                else
                {
                    return total + 0.00;
                }
            }, 0).toFixed(2);
            this.descuento_general = this.list_productos.reduce((total, producto) => {
                if(producto.ARCHIVADO === '0')
                {
                    return total + parseFloat(producto.DESCUENTO);
                }
                else
                {
                    return total + 0.00;
                }
            }, 0).toFixed(2);
            this.impuestos_trasladados = this.list_productos.reduce((total, producto) => {
                if(Array.isArray(producto.IMPUESTOS)) 
                {
                    if(producto.CODIGO_OBJETO_IMPUESTO === '02' && producto.IMPUESTOS.length > 0 && producto.ARCHIVADO === '0') {
                        let impuesto = producto.IMPUESTOS.find(impuesto => impuesto.TIPO_IMPUESTO === 'TRASLADADO' && impuesto.IMPUESTO === 'IVA' && impuesto.ARCHIVADO === '0');
                        if (impuesto) 
                        {
                            return total + parseFloat(impuesto.IMPORTE);
                        } 
                        else 
                        {
                            return total + 0.00; 
                        }
                    } 
                    else 
                    {
                        return total + 0.00; 
                    }
                } 
                else 
                {
                    return total + 0.00;
                }
            }, 0).toFixed(2);
            this.impuestos_retenidos = 0.00;
            let impuestos_locales_retenidos = parseFloat(appModalImpuestos.monto_total_retenido);
            let impuestos_locales_trasladados = parseFloat(appModalImpuestos.monto_total_trasladado);
            this.total_general = (parseFloat(this.subtotal_general) - parseFloat(this.descuento_general) + parseFloat(this.impuestos_trasladados) - parseFloat(this.impuestos_retenidos) + parseFloat(impuestos_locales_trasladados) - parseFloat(impuestos_locales_retenidos)).toFixed(2);
        },
        validar_productos: function() {
            return this.list_productos.length > 0;
        }
    },
});

var appModal = new Vue({
    el: '#vue-modal-producto',
    vuetify: new Vuetify(),
    data: {
        form_validacion: null,
        descripcion_detallada: "",
        list_claves_producto_servicio: [],
        clave_producto_servicio: "",
        search_producto_servicio: "",
        list_unidades_medida: [],
        unidad_medida: "",
        cantidad: 0,
        valor_unitario: 0.00,
        importe: 0.00,
        descuento: 0,
        numero_identificacion: "",
        list_objeto_impuesto: [],
        objeto_impuesto: "",
        operacion: 'INSERTAR',
        index_producto: null,
        list_impuestos: [],
        list_impuestos_tasa_cuota: [],
        tipo_iva: null,
        impuesto_select: [],
        valor_iva: 0,
        importe_iva: 0.00,
        importe_base_iva: 0.00,

        id_impuesto: null,
    },
    watch: {
        valor_unitario: 'calcular_importe',
        cantidad: 'calcular_importe',
        descuento: 'calcular_importe',
        objeto_impuesto:{
            handler: function(_val) {
                Vue.nextTick(() => {
                    if(_val == '02')
                    {
                        this.form_validacion.addField('impuestos', {
                            validators: {
                                notEmpty: {
                                    message: 'Debe agregar un impuesto'
                                }
                            }
                        });
                    }
                    else
                    {
                        const impuestos_valid = this.form_validacion.getElements('impuestos');
                        if(impuestos_valid !== null && impuestos_valid !== undefined && impuestos_valid !== '')
                        {
                            this.form_validacion.resetField('impuestos');
                            this.form_validacion.removeField('impuestos');
                        }
                    }
                });
            },
            deep: true
        },
        impuesto_select: {
            handler: function(_val) {
                Vue.nextTick(() => {
                    if(_val !== null && _val !== undefined && _val !== '')
                    {
                        let impuesto = _val.find(impuesto => impuesto.CLAVE === '002' && impuesto.DESCRIPCION === 'IVA');
                        if(impuesto !== null && impuesto !== undefined && impuesto !== '')
                        {
                            this.form_validacion.addField('tipo_iva', {
                                validators: {
                                    notEmpty: {
                                        message: 'Debe el valor del IVA'
                                    }
                                }
                            });
                        }
                        else
                        {
                            const impuestos_valid = this.form_validacion.getElements('tipo_iva');
                            if(impuestos_valid !== null && impuestos_valid !== undefined && impuestos_valid !== '')
                            {
                                this.form_validacion.resetField('tipo_iva');
                                this.form_validacion.removeField('tipo_iva');
                            }

                        }
                    }
                    else if(_val.length === 0)
                    {
                        const impuestos_valid = this.form_validacion.getElements('tipo_iva');
                        if(impuestos_valid !== null && impuestos_valid !== undefined && impuestos_valid !== '')
                        {
                            this.form_validacion.resetField('tipo_iva');
                            this.form_validacion.removeField('tipo_iva');
                        }

                    }
                });
            },
            deep: true
        },
        importe: 'calcular_impuetos',
        valor_iva:{
            handler: function(_val) {
                this.importe_iva = (parseFloat(this.importe_base_iva) * (parseFloat(_val) / 100)).toFixed(2);
            },
            deep: true
        },
        importe_base_iva: {
            handler: function(_val) {
                this.importe_iva = (parseFloat(_val) * (parseFloat(this.valor_iva) / 100)).toFixed(2);
            },
            deep: true
        },
        tipo_iva: {
            handler: function(_val) {
                this.importe_base_iva = parseFloat(this.importe);
                Vue.nextTick(() => {
                    if(_val !== "" && _val !== null && _val !== undefined)
                    {
                        this.form_validacion.addField('importe_base_iva', {
                            validators: {
                                notEmpty: {
                                    message: 'Agregar la base'
                                },
                                numeric: {
                                    message: 'La base debe ser un número'
                                },
                                greaterThan: {
                                    message: 'La base debe ser mayor a 1',
                                    min: 1
                                },
                            }
                        });
                    }
                    else
                    {
                        const importe_iva_valid = this.form_validacion.getElements('importe_base_iva');
                        if(importe_iva_valid !== null && importe_iva_valid !== undefined && importe_iva_valid !== '')
                        {
                            this.form_validacion.resetField('importe_base_iva');
                            this.form_validacion.removeField('importe_base_iva');
                        }
                    }
                    if(_val == 'Tasa')
                    {
                        this.form_validacion.addField('valor_iva', {
                            validators: {
                                notEmpty: {
                                    message: 'Agregar el valor del IVA'
                                }
                            }
                        });
                        if(this.operacion === 'INSERTAR')
                        {
                            this.valor_iva = Math.max.apply(Math, this.list_impuestos_tasa_cuota.map(function(o) { return o.VALOR_MAXIMO; })).toFixed(2);
                        }
                    }
                    else
                    {
                        const valor_iva_valid = this.form_validacion.getElements('valor_iva');
                        if(valor_iva_valid !== null && valor_iva_valid !== undefined && valor_iva_valid !== '')
                        {
                            this.form_validacion.resetField('valor_iva');
                            this.form_validacion.removeField('valor_iva');
                        }
                        this.valor_iva = "0.00"
                    }
                    this.importe_iva = (parseFloat(this.importe_base_iva) * (parseFloat(this.valor_iva) / 100));
                    if(_val !== 'Tasa')
                    {
                        this.importe_iva = "0.00";
                    }
                });
            },
            deep: true
        },
    },
    mounted: async function () {
        let th = this;
        await this.iniciar_validacion();
        await this.get_unidades_medida();
        await this.get_objeto_impuesto();
        await this.get_impuestos();
        await this.get_tasa_o_cuota();

        $("#vue-modal-producto").on('hidden.bs.modal', function () {
            th.limpiar_form();
            th.reset_form();
        });
    },
    methods: {
        busqueda_producto_servicio: function (search_producto_servicio)
        {
            Vue.nextTick(() => {
                this.search_producto_servicio = search_producto_servicio;
                if(this.search_producto_servicio && this.search_producto_servicio.length >= 3)
                {
                    this.obtener_producto_servicio();
                }
            });
        },
        actualizar_tipo_iva(tipo)
        {
            if(this.tipo_iva === tipo)
            {
                this.tipo_iva = null;
            }
            else
            {
                this.tipo_iva = tipo;
            }
        },
        iniciar_validacion: function ()
        {
            Vue.nextTick(() => {
                this.form_validacion = FormValidation.formValidation(
                    document.getElementById('form_modal'),
                    {
                        fields: {
                            decripcion_detallada: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar una descripción detallada'
                                    },
                                }
                            },
                            cantidad_producto: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar la cantidad'
                                    },
                                    numeric: {
                                        message: 'La cantidad debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'La cantidad debe ser mayor a 1',
                                        min: 1
                                    }
                                }
                            },
                            valor_unitario: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el valor unitario'
                                    },
                                    numeric: {
                                        message: 'El valor unitario debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El valor unitario debe ser mayor a 1',
                                        min: 1
                                    }
                                }
                            },
                            importe: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el importe'
                                    },
                                    numeric: {
                                        message: 'La cantidad debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El importe debe ser mayor a 1',
                                        min: 1
                                    }
                                }
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        }
                    }
                );
            });
        },
        validar_vuetify: function ()
        {
            const datos_generales = ['clave_producto_servicio', 'unidad_medida', 'objeto_impuesto'];
            let valido = true;
            datos_generales.forEach(campo => {
                if(!this.$refs[campo].validate(true))
                {
                    valido = false;
                }
            });
            return valido;
        },
        validar_form: async function ()
        {
            const status = await this.form_validacion.validate();
            if(!this.validar_vuetify() || status !== 'Valid')
            {
                global_crear_swalfire_sin_accion('Para continuar, completa los campos requeridos.', 'Por favor, inténtalo de nuevo.', 'info', 'Ok, entendido');
                return false;
            }
            else
            {
                return true;
            }
        },
        get_claves_producto_servicio: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/claves_producto_servicio/?busqueda=' + this.search_producto_servicio);
            this.list_claves_producto_servicio = response.data.data;
        },
        get_unidades_medida: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/clave_unidad_producto/');
            this.list_unidades_medida = response.data.data;
        },
        get_objeto_impuesto: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/objeto_impuesto/');
            this.list_objeto_impuesto = response.data.data;
        },
        get_impuestos: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/impuestos/');
            this.list_impuestos = response.data.data;
        },
        get_tasa_o_cuota: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/tasa_o_cuota/');
            this.list_impuestos_tasa_cuota = response.data.data;
        },
        calcular_importe()
        {
            this.importe = (this.cantidad * this.valor_unitario - this.descuento).toFixed(2);
        },
        calcular_impuetos: function ()
        {
            this.importe_base_iva = this.importe;
            this.importe_iva = (this.importe_base_iva * (this.valor_iva / 100)).toFixed(2);
        },
        guardar_producto: async function ()
        {
            if(!await this.validar_form())
                return;

            if(this.operacion === 'INSERTAR')
            {
                let clave_producto = this.list_claves_producto_servicio.find(clave => clave.CLAVE === this.clave_producto_servicio);
                let unidad_medida = this.list_unidades_medida.find(unidad => unidad.CLAVE === this.unidad_medida);
                let objeto_impuesto = this.list_objeto_impuesto.find(objeto => objeto.CLAVE === this.objeto_impuesto);
                let data = {
                    ID: null,
                    CLAVE_PRODUCTO: this.clave_producto_servicio,
                    NOMBRE_PRODUCTO_SERVICIO: clave_producto.DESCRIPCION,
                    CODIGO_OBJETO_IMPUESTO: this.objeto_impuesto,
                    OBJETO_IMPUESTO: objeto_impuesto.DESCRIPCION,
                    NO_IDENTIFICACION: this.numero_identificacion,
                    CANTIDAD: this.cantidad,
                    CLAVE_UNIDAD: this.unidad_medida,
                    UNIDAD: unidad_medida.NOMBRE,
                    VALOR_UNITARIO: this.valor_unitario,
                    DESCUENTO: this.descuento,
                    DESCRIPCION: this.descripcion_detallada,
                    IMPORTE: this.importe,
                    NUMERO_PEDIMENTO: "",
                    NUMERO_CUENTA_PREDIAL: "",
                    ARCHIVADO: "0",
                    OPERACION: "INSERTAR",
                };
                data.IVA_TRASLADADO = this.tipo_iva;
                if(this.objeto_impuesto === '02' && this.tipo_iva !== null && this.tipo_iva !== '')
                {
                    data.IMPUESTOS= []
                    for (let i = 0; i < this.impuesto_select.length; i++) {
                        let impuesto = this.impuesto_select[i];
                        data.IMPUESTOS.push({
                            ID: null,
                            CLAVE_IMPUESTO: impuesto.CLAVE,
                            FACTOR: this.tipo_iva,
                            IMPUESTO: impuesto.DESCRIPCION,
                            TASA_CUOTA: parseFloat(this.valor_iva).toFixed(2),
                            IMPORTE: this.importe_iva,
                            TIPO_IMPUESTO: "TRASLADADO",
                            RETENCIONES: "NO",
                            ARCHIVADO: "0",
                            OPERACION: "INSERTAR",
                        });
                    }
                }
                //No borrar este codigo
                // else if(this.tipo_iva === 'EXENTO' && this.objeto_impuesto === '02')
                // {
                //     data.IMPUESTOS= []
                //     this.impuesto_select.forEach(impuesto => {

                //         data.IMPUESTOS.push({
                //                                 ID: null,
                //                                 CLAVE_IMPUESTO: impuesto.CLAVE,
                //                                 FACTOR: this.tipo_iva,
                //                                 IMPUESTO: impuesto.DESCRIPCION,
                //                                 TASA_CUOTA: 0,
                //                                 IMPORTE: 0,
                //                                 TIPO_IMPUESTO: "TRASLADADO",
                //                                 RETENCIONES: "NO",
                //                                 ARCHIVADO: "0",
                //                                 OPERACION: "INSERTAR",
                //                             });
                //     });
                // }
                appProductoServicio.list_productos.push(data);
                global_crear_swalfire_sin_accion('Producto agregado', 'El producto ha sido agregado correctamente.', 'success', 'Ok, entendido');

                global_esconder_modal('vue-modal-producto');
            }
            else if(this.operacion === 'editar')
            {
                let clave_producto = this.list_claves_producto_servicio.find(clave => clave.CLAVE === this.clave_producto_servicio);
                let unidad_medida = this.list_unidades_medida.find(unidad => unidad.CLAVE === this.unidad_medida);
                let objeto_impuesto = this.list_objeto_impuesto.find(objeto => objeto.CLAVE === this.objeto_impuesto);
                appProductoServicio.list_productos[this.index_producto].CLAVE_PRODUCTO = this.clave_producto_servicio;
                appProductoServicio.list_productos[this.index_producto].NOMBRE_PRODUCTO_SERVICIO = clave_producto.DESCRIPCION;
                appProductoServicio.list_productos[this.index_producto].CODIGO_OBJETO_IMPUESTO = this.objeto_impuesto;
                appProductoServicio.list_productos[this.index_producto].OBJETO_IMPUESTO = objeto_impuesto.DESCRIPCION;
                appProductoServicio.list_productos[this.index_producto].NO_IDENTIFICACION = this.numero_identificacion;
                appProductoServicio.list_productos[this.index_producto].CANTIDAD = this.cantidad;
                appProductoServicio.list_productos[this.index_producto].CLAVE_UNIDAD = this.unidad_medida;
                appProductoServicio.list_productos[this.index_producto].UNIDAD = unidad_medida.NOMBRE;
                appProductoServicio.list_productos[this.index_producto].VALOR_UNITARIO = this.valor_unitario;
                appProductoServicio.list_productos[this.index_producto].DESCUENTO = this.descuento;
                appProductoServicio.list_productos[this.index_producto].DESCRIPCION = this.descripcion_detallada;
                appProductoServicio.list_productos[this.index_producto].IMPORTE = this.importe;
                appProductoServicio.list_productos[this.index_producto].OPERACION = "ACTUALIZAR";
                if(this.objeto_impuesto !== '02')
                {
                    if(Array.isArray(appProductoServicio.list_productos[this.index_producto].IMPUESTOS) && appProductoServicio.list_productos[this.index_producto].IMPUESTOS.length > 0)
                    {
                        for (let i = 0; i < appProductoServicio.list_productos[this.index_producto].IMPUESTOS.length; i++)
                        {
                            let impuesto = appProductoServicio.list_productos[this.index_producto].IMPUESTOS[i];
                            impuesto.ARCHIVADO = '1';
                            impuesto.OPERACION = 'ELIMINAR';
                        }
                    }
                        
                }
                else if(this.objeto_impuesto === '02' && this.tipo_iva !== null && this.tipo_iva !== '')
                {
                    let impuesto = (appProductoServicio.list_productos[this.index_producto].IMPUESTOS || []).filter(impuesto => impuesto.TIPO_IMPUESTO === 'TRASLADADO' && impuesto.ARCHIVADO === '0');
                    if(impuesto.length > 1)
                    {
                        impuesto.forEach(impuesto => {
                            impuesto.ARCHIVADO = '1';
                            impuesto.OPERACION = 'ELIMINAR';
                        });

                        for (let i = 0; i < this.impuesto_select.length; i++) {
                            let impuesto = this.impuesto_select[i];
                            appProductoServicio.list_productos[this.index_producto].IMPUESTOS.push({
                                ID: null,
                                CLAVE_IMPUESTO: impuesto.CLAVE,
                                FACTOR: this.tipo_iva,
                                IMPUESTO: impuesto.DESCRIPCION,
                                TASA_CUOTA: parseFloat(this.valor_iva).toFixed(2),
                                IMPORTE: parseFloat(this.importe_iva),
                                TIPO_IMPUESTO: "TRASLADADO",
                                RETENCIONES: "NO",
                                ARCHIVADO: "0",
                                OPERACION: "INSERTAR",
                            });
                        }
                    }
                    else if(impuesto.length === 1)
                    {
                        let impuesto = appProductoServicio.list_productos[this.index_producto].IMPUESTOS.find(impuesto => impuesto.TIPO_IMPUESTO === 'TRASLADADO' && impuesto.ARCHIVADO === '0');
                        if(impuesto.ID !== null)
                        {
                            impuesto.FACTOR = this.tipo_iva;
                            impuesto.TASA_CUOTA =  parseFloat(this.valor_iva).toFixed(2),
                            impuesto.IMPORTE = parseFloat(this.importe_iva);
                            impuesto.TIPO_IMPUESTO = "TRASLADADO";
                            impuesto.OPERACION = "ACTUALIZAR";
                        }
                        else
                        {
                            impuesto.FACTOR = this.tipo_iva;
                            impuesto.TASA_CUOTA =  parseFloat(this.valor_iva).toFixed(2),
                            impuesto.IMPORTE = parseFloat(this.importe_iva);
                            impuesto.TIPO_IMPUESTO = "TRASLADADO";
                            impuesto.OPERACION = "INSERTAR";
                        }
                    }
                    else
                    {
                        if(!appProductoServicio.list_productos[this.index_producto].IMPUESTOS)
                            appProductoServicio.list_productos[this.index_producto].IMPUESTOS = [];

                        for (let i = 0; i < this.impuesto_select.length; i++) {
                            let impuesto = this.impuesto_select[i];
                            
                            appProductoServicio.list_productos[this.index_producto].IMPUESTOS.push({
                                ID: null,
                                CLAVE_IMPUESTO: impuesto.CLAVE,
                                FACTOR: this.tipo_iva,
                                IMPUESTO: impuesto.DESCRIPCION,
                                TASA_CUOTA: parseFloat(this.valor_iva).toFixed(2),
                                IMPORTE: parseFloat(this.importe_iva),
                                TIPO_IMPUESTO: "TRASLADADO",
                                RETENCIONES: "NO",
                                ARCHIVADO: "0",
                                OPERACION: "INSERTAR",
                            });
                        }
                    }
                }
                global_crear_swalfire_sin_accion('Producto actualizado', 'El producto ha sido actualizado correctamente.', 'success', 'Ok, entendido');
                global_esconder_modal('vue-modal-producto');
            }
        },
        editar_producto: function (_index)
        {
            this.operacion = 'editar';
            let producto = appProductoServicio.list_productos[_index];
            this.index_producto = _index;
            this.descripcion_detallada = producto.DESCRIPCION;
            this.clave_producto_servicio = producto.CLAVE_PRODUCTO;
            this.busqueda_producto_servicio(producto.NOMBRE_PRODUCTO_SERVICIO);
            this.unidad_medida = producto.CLAVE_UNIDAD;
            this.cantidad = producto.CANTIDAD;
            this.valor_unitario = producto.VALOR_UNITARIO;
            this.descuento = producto.DESCUENTO;
            this.objeto_impuesto = producto.CODIGO_OBJETO_IMPUESTO;
            this.numero_identificacion = producto.NO_IDENTIFICACION;
            let impuestos = (producto.IMPUESTOS || []).filter(impuesto => impuesto.TIPO_IMPUESTO === 'TRASLADADO' && impuesto.ARCHIVADO === '0');
            if(producto.CODIGO_OBJETO_IMPUESTO == '02' || impuestos.length > 0)
            {
                let impuesto = producto.IMPUESTOS.find(impuesto => impuesto.TIPO_IMPUESTO === 'TRASLADADO' && impuesto.IMPUESTO === 'IVA' && impuesto.ARCHIVADO === '0');
                // this.id_impuesto = impuesto.ID !== null ? impuesto.ID : null;
                this.tipo_iva = impuesto.FACTOR ? impuesto.FACTOR : null;
                this.valor_iva = parseFloat(impuesto.TASA_CUOTA).toFixed(2);
                this.importe_iva = impuesto.IMPORTE;
                this.importe_base_iva = producto.IMPORTE;
                this.impuesto_select.push({
                    CLAVE: impuesto.CLAVE_IMPUESTO,
                    DESCRIPCION: impuesto.IMPUESTO,
                    ARCHIVADO: '0'
                });

            }
            else
            {
                this.tipo_iva = null;
                this.valor_iva = 0;
                this.importe_iva = 0;
                this.importe_base_iva = 0;
                this.impuesto_select = [];
                this.id_impuesto = null;
            }
            $("#modal-titulo-productos").html('Editar producto y servicio');
            global_mostrar_modal('vue-modal-producto');
        },
        limpiar_form: function ()
        {
            this.descripcion_detallada = "";
            this.clave_producto_servicio = "";
            this.unidad_medida = "";
            this.cantidad = 0;
            this.valor_unitario = 0.00;
            this.importe = 0.00;
            this.iva = 0.00;
            this.descuento = 0;
            this.objeto_impuesto = "";
            this.numero_identificacion = "";
            this.tipo_iva = null;
            this.valor_iva = 0;
            this.importe_iva = 0.00;
            this.importe_base_iva = 0.00;
            this.list_claves_producto_servicio = [];
            this.impuesto_select = [];
        },
        reset_form: async function ()
        {
            Vue.nextTick(() => {
                this.form_validacion.resetForm();
                this.$refs.clave_producto_servicio.resetValidation();
                this.$refs.unidad_medida.resetValidation();
                this.$refs.objeto_impuesto.resetValidation();
            });
        },
        seleccionar_contenido(_elemento) {
            _elemento.target.select(); // Selecciona todo el contenido del input
        },
        revisar_formato_entrada: function(clave)
        {
            let _valor = this[clave];
            if(!_valor || isNaN(_valor) || _valor == "" || _valor == null || _valor < 0)
                this[clave] = 0;
        },
    },
    created()
    {
        this.obtener_producto_servicio = debounce(this.get_claves_producto_servicio.bind(this), 300);
    },
});

var appModalImpuestos = new Vue({
    el: '#vue-modal-impuestos',
    vuetify: new Vuetify(),
    data: {
        impuestos_locales: [],
        // Variables para Retenciones Locales
        impuesto_retenido: "",
        porcentaje_retencion: "",
        monto_local_retenido: "",
        monto_retenido: [],
        list_impuestos_retenidos: [],
        list_impuestos_trasladados: [],
        impuesto_derecho_retenido: [],
        porcentaje_retencion_local: [],
        monto_total_retenido: 0.00,
        agregar_retencion_local: false,
        // Variables para Traslados Locales
        impuesto_trasladado: "",
        porcentaje_traslado: "",
        monto_local_trasladado: "",
        monto_trasladado: [],
        impuesto_derecho_trasladado: [],
        porcentaje_traslado_local: [],
        monto_total_trasladado: 0.00,
        agregar_traslado_local: false,
        form_validacion_retencion: null,
        form_validacion_traslado: null,
    },
    watch: {
        porcentaje_retencion: 'calcular_monto_retenido',
        porcentaje_traslado: 'calcular_monto_traslado',
        monto_total_retenido:{
            handler: function (_val)
            {
                appProductoServicio.calcular_totales();
            }
        },
        monto_total_trasladado:{
            handler: function (_val)
            {
                appProductoServicio.calcular_totales();
            }
        },
        list_impuestos_retenidos: {
            handler: function (_val)
            {
                this.actualizar_monto_total();
            },
            deep: true
        },
        list_impuestos_trasladados: {
            handler: function (_val)
            {
                this.actualizar_monto_total_traslado();
            },
            deep: true
        }
    },
    mounted: async function () {
        await this.iniciar_validacion_retencion();
        await this.iniciar_validacion_traslado();
    },
    methods: {
        iniciar_validacion_retencion: function ()
        {
            Vue.nextTick(() => {
                this.form_validacion_retencion = FormValidation.formValidation(
                    document.getElementById('form_modal_impuestos'),
                    {
                        fields: {
                            impuesto_retenido: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar un impuesto local retenido'
                                    },
                                }
                            },
                            porcentaje_retencion: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el porcentaje de retención'
                                    },
                                    numeric: {
                                        message: 'El porcentaje de retención debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El porcentaje de retención debe ser mayor a 1',
                                        min: 0
                                    }
                                }
                            },
                            monto_local_retenido: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el monto retenido'
                                    },
                                    numeric: {
                                        message: 'El monto retenido debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El monto retenido debe ser mayor a 1',
                                        min: 0
                                    }
                                }
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        }
                    }
                );
            });
        },
        validar_form_retencion: async function ()
        {
            const status = await this.form_validacion_retencion.validate();
            if(status !== 'Valid')
            {
                toastr.error('Para continuar, completa los campos requeridos.');
                return false;
            }
            else
            {
                return true;
            }
        },
        limpiar_form: function ()
        {
            this.form_validacion_retencion.resetForm();
            this.impuesto_retenido = "";
            this.porcentaje_retencion = "";
            this.monto_local_retenido = "";
        },
        calcular_monto_retenido: function ()
        {
            let importe = appProductoServicio.subtotal_general - appProductoServicio.descuento_general;
            this.monto_local_retenido = (importe * (this.porcentaje_retencion / 100)).toFixed(2);
        },
        actualizar_monto_total: function ()
        {
            this.monto_total_retenido = parseFloat(this.list_impuestos_retenidos.reduce((total, impuesto) => {
                if(impuesto.ARCHIVADO === '0')
                {
                    return total + parseFloat(impuesto.MONTO);
                }
                else
                {
                    return total + 0.00;
                }
            }, 0)).toFixed(2);
        },
        editar_retencion: function(index)
        {
            this.indice_editar = index;
            this.agregar_retencion_local = true;
            this.impuesto_retenido = this.list_impuestos_retenidos[index].IMPUESTO;
            this.porcentaje_retencion = this.list_impuestos_retenidos[index].PORCENTAJE;
            this.monto_local_retenido = this.list_impuestos_retenidos[index].MONTO;
        },
        guardar_retencion_local: async function()
        {
            if(!await this.validar_form_retencion())
            {
                return;
            }
            if(typeof this.indice_editar !== 'undefined' && this.indice_editar !== null)
            {
                this.list_impuestos_retenidos[this.indice_editar].IMPUESTO = this.impuesto_retenido;
                this.list_impuestos_retenidos[this.indice_editar].PORCENTAJE = parseFloat(this.porcentaje_retencion);
                this.list_impuestos_retenidos[this.indice_editar].MONTO = parseFloat(this.monto_local_retenido);
                this.list_impuestos_retenidos[this.indice_editar].OPERACION = 'ACTUALIZAR';

                this.limpiar_form();
                this.agregar_retencion_local = false;
                this.indice_editar = null;
            }
            else
            {
                let data = {
                                IMPUESTO: this.impuesto_retenido,
                                PORCENTAJE: parseFloat(this.porcentaje_retencion),
                                MONTO: parseFloat(this.monto_local_retenido),
                                ARCHIVADO: '0',
                                OPERACION: 'INSERTAR'
                            };
                this.list_impuestos_retenidos.push(data);
                this.limpiar_form();
                this.agregar_retencion_local = false;
            }            
        },
        cancelar_edicion_retencion: function()
        {
            this.limpiar_form();            
            this.agregar_retencion_local = false;
            this.indice_editar = null;
        },
        eliminar_retencion: function (index)
        {
            let th = this;
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar esta retención de la lista?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed)
                {
                    th.list_impuestos_retenidos[index].ARCHIVADO = '1';
                    th.list_impuestos_retenidos[index].OPERACION = 'ELIMINAR';
                    Swal.fire('Eliminado', 'La retención ha sido eliminada correctamente.', 'success');
                }
            });
        },
        iniciar_validacion_traslado: function ()
        {
            Vue.nextTick(() => {
                this.form_validacion_traslado = FormValidation.formValidation(
                    document.getElementById('form_modal_impuestos'),
                    {
                        fields: {
                            impuesto_trasladado: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar un impuesto local trasladado'
                                    },
                                }
                            },
                            porcentaje_trasladado: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el porcentaje de trasladado'
                                    },
                                    numeric: {
                                        message: 'El porcentaje de trasladado debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El porcentaje de trasladado debe ser mayor a 1',
                                        min: 0
                                    }
                                }
                            },
                            monto_local_trasladado: {
                                validators: {
                                    notEmpty: {
                                        message: 'Agregar el monto trasladado'
                                    },
                                    numeric: {
                                        message: 'El monto trasladado debe ser un número'
                                    },
                                    greaterThan: {
                                        message: 'El monto trasladado debe ser mayor a 1',
                                        min: 0
                                    }
                                }
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                            defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                        }
                    }
                );
            });
        },
        validar_form_traslado: async function ()
        {
            const status = await this.form_validacion_traslado.validate();
            if(status !== 'Valid')
            {
                toastr.error('Para continuar, completa los campos requeridos.');
                return false;
            }
            else
            {
                return true;
            }
        },
        limpiar_form_traslado: function ()
        {
            this.form_validacion_traslado.resetForm();
            this.impuesto_trasladado = "";
            this.porcentaje_traslado = "";
            this.monto_local_trasladado = "";
        },
        calcular_monto_traslado: function ()
        {
            let importe = appProductoServicio.subtotal_general - appProductoServicio.descuento_general;
            this.monto_local_trasladado = (importe * (this.porcentaje_traslado / 100)).toFixed(2);
        },
        actualizar_monto_total_traslado: function ()
        {
            this.monto_total_trasladado = parseFloat(this.list_impuestos_trasladados.reduce((total, impuesto) => {
                if(impuesto.ARCHIVADO === '0')
                {
                    return total + parseFloat(impuesto.MONTO);
                }
                else
                {
                    return total + 0.00;
                }
            }, 0)).toFixed(2);
        },
        editar_traslado: function(index)
        {
            this.indice_editar = index;
            this.agregar_traslado_local = true;
            this.impuesto_trasladado = this.list_impuestos_trasladados[index].IMPUESTO;
            this.porcentaje_traslado = this.list_impuestos_trasladados[index].PORCENTAJE;
            this.monto_local_trasladado = this.list_impuestos_trasladados[index].MONTO;
        },
        guardar_traslado_local: async function()
        {
            if(!await this.validar_form_traslado())
            {
                return;
            }

            if(typeof this.indice_editar !== 'undefined' && this.indice_editar !== null)
            {
                if(this.list_impuestos_trasladados[this.indice_editar].ID !== null)
                {
                    this.list_impuestos_trasladados[this.indice_editar].IMPUESTO = this.impuesto_trasladado;
                    this.list_impuestos_trasladados[this.indice_editar].PORCENTAJE = parseFloat(this.porcentaje_traslado);
                    this.list_impuestos_trasladados[this.indice_editar].MONTO = parseFloat(this.monto_local_trasladado);
                    this.list_impuestos_trasladados[this.indice_editar].OPERACION = 'ACTUALIZAR';
                }
                else
                {
                    this.list_impuestos_trasladados[this.indice_editar].IMPUESTO = this.impuesto_trasladado;
                    this.list_impuestos_trasladados[this.indice_editar].PORCENTAJE = parseFloat(this.porcentaje_traslado);
                    this.list_impuestos_trasladados[this.indice_editar].MONTO = parseFloat(this.monto_local_trasladado);
                    this.list_impuestos_trasladados[this.indice_editar].OPERACION = 'INSERTAR';
                }
                this.limpiar_form_traslado();
                this.agregar_traslado_local = false;
                this.indice_editar = null;
            }
            else
            {
                let data = {
                                ID: null,
                                IMPUESTO: this.impuesto_trasladado,
                                PORCENTAJE: parseFloat(this.porcentaje_traslado),
                                MONTO: parseFloat(this.monto_local_trasladado),
                                ARCHIVADO: '0',
                                OPERACION: 'INSERTAR'
                            };
                this.list_impuestos_trasladados.push(data);
                this.limpiar_form_traslado();
                this.agregar_traslado_local = false;
            }
        },
        cancelar_edicion_traslado: function() {
            this.limpiar_form_traslado();
            this.agregar_traslado_local = false;
            this.indice_editar = null;
        },
        eliminar_traslado: function (index)
        {
            let th = this;
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar este traslado de la lista?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed)
                {
                    th.list_impuestos_trasladados[index].ARCHIVADO = '1';
                    th.list_impuestos_trasladados[index].OPERACION = 'ELIMINAR';
                    Swal.fire('Eliminado', 'El traslado ha sido eliminado correctamente.', 'success');
                }
            });
        },
        global_numero_a_moneda_mxn: function (_numero)
        {
            return global_numero_a_moneda_mxn(_numero);
        },
    }
});

var appModaVerPdf = new Vue({
    el: '#modal-ver-pdf',
    data: {},
    methods: {
        renderPdf: async function (_name_frame)
        {
            let sellos_certificacion = {
                    "SELLO_CFDI": "-",
                    "SELLO_SAT": "-",
                    "CADENA_ORIGINAL_SAT": "-",
                    "RFC_PROVEEDOR": "-",
                    "NO_SERIE_CERTIFICADO_SAT": "-",
                    "FECHA_HORA_CERTIFICACION": "-",
                }

            let conceptos = {};
            conceptos = {...appSearch.info_factura.CONCEPTOS};
            if(conceptos.CONCEPTOS && conceptos.CONCEPTOS.length >= 0)
            {
                conceptos.CONCEPTOS = conceptos.CONCEPTOS.filter(concepto => concepto.ARCHIVADO === '0');
                conceptos.CONCEPTOS.forEach(concepto => {
                    if(concepto.IMPUESTOS && concepto.IMPUESTOS.length >= 0)
                        concepto.IMPUESTOS = concepto.IMPUESTOS.filter(impuesto => impuesto.ARCHIVADO === '0');
                });
                
            }

            let impuestos_locales = {};
            impuestos_locales = {...appSearch.info_factura.IMPUESTOS_LOCALES};
            impuestos_locales.IMPUESTOS_LOCALES_RETENIDOS = impuestos_locales.IMPUESTOS_LOCALES_RETENIDOS.filter(impuesto => impuesto.ARCHIVADO === '0');
            impuestos_locales.IMPUESTOS_LOCALES_TRASLADADOS = impuestos_locales.IMPUESTOS_LOCALES_TRASLADADOS.filter(impuesto => impuesto.ARCHIVADO === '0');
            
            
            let docDefinition = (global_crear_factura_electronica(appSearch.documento.GRL_LOGO_DOCUMENTOS, appSearch.documento.GRL_NOMBRE_EMPRESA, appSearch.info_factura.INFORMACION_FISCAL, conceptos, sellos_certificacion,"https://verificacfdi.facturaelectronica.sat.gob.mx/",impuestos_locales));
            
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {
                Vue.nextTick(() => {
                    document.querySelector("#" + _name_frame).src = blob;
                });
            });
        },
    }
});

var appModalSellarFactura = new Vue({
    el: '#modal-sellar-factura',
    data: {

        //wizard
        wizard: null,
        validations: [],
        num_steps: 1,
        wizardEl: null,
        formEl: null,
        //wizard

        password: "",
        timbrados: {},
        info_factura_general: {},
    },

    mounted: async function()
    {
        await this.init();
    },
    watch: {
        num_steps: function (val)
        {
            if(val === 2)
                this.info_factura_general = appSearch.info_factura.INFORMACION_FISCAL;
            else
                this.info_factura_general = {};
        }

    },
    methods:
    {
        init: async function ()
        {
            this.wizardEl = KTUtil.getById('kt_wizard');
            this.formEl = KTUtil.getById('kt_wizard_form');

            await this.initWizard();
            await this.initValidation();
        },
        resetWizard: function ()
        {
            let th = this;
            if (this.wizard) {
                th.wizard.goTo(1);

                for (let validator of th.validations) {
                    validator.resetForm();
                }
            }
        },
        initWizard : async function ()
        {
            let th = this;
            th.wizard = new KTWizard(this.wizardEl, {
                startStep: 1,
                clickableSteps: true
            });

            th.wizard.on('beforeNext', function (wizard){
                th.wizard.stop();

                var validator = th.validations[wizard.getStep() - 1];
                validator.validate().then(function (status) {
                    if (status === 'Valid')
                    {
                        th.wizard.goNext();
                        th.num_steps = wizard.getStep();
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion('Para continuar, completa los campos requeridos.', 'Por favor, inténtalo de nuevo.', 'info', 'Ok, entendido');
                    }
                });
            });
            th.wizard.on('change', function (wizard) {
                th.num_steps = wizard.getStep();
            });
        },
        initValidation : async function ()
        {
            // Paso 1
            let validations=[];
            validations.push(FormValidation.formValidation(
                this.formEl,
                {
                    fields: {
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));

            // Paso 2
            validations.push(FormValidation.formValidation(
                this.formEl,
                {
                    fields: {                    
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));

            this.validations = validations;

        },
        sella_factura: async function ()
        {
            let validator = this.validations[1];
            let status = await validator.validate();
            if(status !== 'Valid')
            {
                global_crear_swalfire_sin_accion('Para continuar, completa los campos requeridos.', 'Por favor, inténtalo de nuevo.', 'info', 'Ok, entendido');
                return;
            }
            // if(!await this.info_factura_general())
            //     return;

            if(!await appDatoGenerales.validar_form())
                return;
            if(appProductoServicio.validar_productos())
            {
                await appSearch.info_factura_general();
                if(appSearch.id_factura === "" || appSearch.id_factura === null)
                {
                    bloquear_elemento('body', '#000000', 0.2, 'primary', "Guardando factura...");
                    let response = await appSearch.guardar_factura();
                    if(response)
                    {
                        if(response.data.response === 'success')
                        {
                            toastr.success(response.data.message, response.data.title);
                            appSearch.id_factura = response.data.data;
                            await appSearch.get_obtener_factura();
                            desbloquear_elemento('body');
                        }
                        else
                        {
                            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok, entendido');
                            desbloquear_elemento('body');
                            return;
                        }
                    }
                }
                else
                {
                    bloquear_elemento('body', '#000000', 0.2, 'primary', "Actualizando factura...");
                    let response = await appSearch.actualizar_factura();
                    if(response)
                    {
                        if(response.data.response === 'success')
                        {
                            toastr.success(response.data.title, response.data.message);
                            await appSearch.get_obtener_factura();
                            desbloquear_elemento('body');
                        }
                        else
                        {
                            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Ok, entendido');
                            desbloquear_elemento('body');
                            return;
                        }
                    }

                }
            }
            else
            {

                global_crear_swalfire_sin_accion('Error', 'No se pueden guardar facturas sin productos.', 'error', 'Ok, entendido');
                return;
            }
            
            bloquear_elemento($("#modal-sellar-factura"), '#000000', 0.1, 'primary', 'Sellando factura...');
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/generar/?id_factura=' + appSearch.id_factura);
            if(response.data.response === 'error')
            {
                // desbloquear_elemento('body');
                setTimeout(() => {
                    global_crear_swalfire_sin_accion(response.data.title, '<br> Su factura fue guardada correctamente con el folio: ' + appSearch.id_factura + '. <br>'+ response.data.message, response.data.response, 'Ok, entendido');
                    global_esconder_modal('modal-sellar-factura');
                    this.resetWizard();
                    desbloquear_elemento($("#modal-sellar-factura")); 
                    }, 1000);
                }
            else if(response.data.data.response === 'success')
            {
                global_crear_swalfire_sin_accion(response.data.data.title, response.data.data.data.message, response.data.data.response, 'Ok, entendido');
                appModalDescargarArchivo.timbrados = response.data.data.data;
                setTimeout(() => {
                    Swal.close();
                    // appSearch.id_factura = null;
                    // $("#busqueda").val(response.data.data.data.uuid);
                    // $('#form-factura_emitida').attr("action", "./?view=kubotix_contabilidad-facturas");
                    // document.querySelector('#form-factura_emitida').submit();
                }, 1000);
                global_esconder_modal('modal-sellar-factura');
                this.resetWizard();
                global_mostrar_modal('vue-descargar-archivos');
                desbloquear_elemento($("#modal-sellar-factura")); 
            }
        }
    }
});


var appModalDescargarArchivo = new Vue({
    el: '#vue-descargar-archivos',
    vuetify: new Vuetify(),
    data: {
        xml: "",
        uuid: "",
        timbrados: {},
        sello_CFDI: "",
        version: "3.3",
    },
    watch: {
    },
    mounted: async function()
    {
        //al cerrar el modal
        $('#vue-descargar-archivos').on('hidden.bs.modal', function (e) {
            //redirijir a la visTA DE FACTURAS
            window.location.href = "./?view=kubotix_contabilidad-facturas"
            window.history.pushState(null, null, "./");
        });
    },
    methods: {
        descargar_xml: async function()
        {
            this.xml = this.timbrados.xml;
            this.uuid = this.timbrados.uuid;

            const blob = new Blob([this.xml], { type: 'application/xml' });
            // Crear un enlace de descarga
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.uuid + '.xml';

            document.body.appendChild(enlace);
            enlace.click();

            document.body.removeChild(enlace);
        },
        descargar_pdf: async function()
        {
            let sellos_certificacion = {};
            this.sello_CFDI = this.timbrados.sello_digital_cfdi;

            // Construcción de codigo qr para sat
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbrados.uuid + "&re=" + this.timbrados.rfc_emisor + "&rr=" + this.timbrados.rfc_receptor + "&tt=" + this.timbrados.total + "&fe=" + this.timbrados.sello.slice(-8);

            sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbrados.version_timbrado + "|" + this.timbrados.uuid + "|" + this.timbrados.fecha_timbrado + "|" + this.timbrados.rfc_prov_certif + "|" + this.timbrados.leyenda + "|" + this.timbrados.sello_digital_cfdi + "|" + this.timbrados.certificado_sat + "||";
            appSearch.info_factura.INFORMACION_FISCAL["NO_SERIE_CSD"] = this.timbrados.certificado_sat;            
            appSearch.info_factura.INFORMACION_FISCAL["FOLIO_FISCAL"] = this.timbrados.uuid;
            appSearch.info_factura.INFORMACION_FISCAL["CODIGO_POSTAL_FECHA_HORA_EMISION"] = appSearch.info_factura.INFORMACION_FISCAL["CODIGO_POSTAL_EMISOR"] + " " + this.timbrados.fecha_timbrado;

            sellos_certificacion["SELLO_CFDI"] = this.timbrados.sello_digital_cfdi;
            sellos_certificacion["SELLO_SAT"] = this.timbrados.sello_digital_sat;
            sellos_certificacion["RFC_PROVEEDOR"] = this.timbrados.rfc_prov_certif;
            sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = this.timbrados.certificado_sat;
            sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.timbrados.fecha_timbrado;


            let docDefinition = global_crear_factura_electronica(appSearch.documento.GRL_LOGO_DOCUMENTOS, appSearch.documento.GRL_NOMBRE_EMPRESA,  appSearch.info_factura.INFORMACION_FISCAL, appSearch.info_factura.CONCEPTOS, sellos_certificacion, codigo_qr_data, appSearch.info_factura.IMPUESTOS_LOCALES);            

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(this.timbrados.uuid + '.pdf');

        },
        formatearTextoYLimitarCaracteres: function(texto, numeroCaracteres) 
        {
            texto = String(texto);
            if (texto.length > numeroCaracteres && texto.length > 0)
                {
                return texto.substring(0, numeroCaracteres) + '...';
            } else {
                return texto;
            }
        }

    }
});