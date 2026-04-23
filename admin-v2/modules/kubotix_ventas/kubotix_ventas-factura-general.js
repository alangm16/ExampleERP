axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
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
        lista_clientes: {},    //
        lista_forma_pago: {},
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,
        forma_pago_elegida: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[],

        tickets_guardar: [],
        total_seleccionados: 0,
    },
    mounted: function () {
        this.get_lista_almacenes();
        this.get_lista_forma_pago();
    },
    methods: {
        get_lista_clientes: async function()           //
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;            
        },

        get_lista_forma_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_forma_pago/');
            this.lista_forma_pago = response.data.data;   
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_tickets();

            desbloquear_elemento('body');
        },
        crear_factura_general: async function()
        {
            if(this.forma_pago_elegida == null || this.forma_pago_elegida == "" || !this.forma_pago_elegida)
            {
                toastr.error("Eliga un solo tipo de pago", "Validación");
                // global_crear_swalfire_sin_accion("Error", "Eliga un solo tipo de pago", "error", "Confirmar");
            }
            else if(this.almacen_elegido == null || this.almacen_elegido == "" || !this.almacen_elegido)
            {
                toastr.error("Eliga un solo almacén", "Validación");
                // global_crear_swalfire_sin_accion("Error", "Eliga un solo almacén", "error", "Confirmar");
            }
            else if(appModalGenerarFactura.ordenes_seleccionadas.length <= 0)
            {
                toastr.error("No hay ventas seleccionadas", "Validación");
                // global_crear_swalfire_sin_accion("Error", "No hay ventas seleccionadas", "error", "Confirmar");
            }
            else
            {
                await appModalGenerarFactura.resetWizard();
                // appModalGenerarFactura.forma_pago_elegida = this.forma_pago_elegida;
                // await appModalGenerarFactura.get_tipo_pago(this.forma_pago_elegida);
                // if(!await appModalGenerarFactura.get_permisos_productos())
                //     return;
                // $("#vue-modal-wizard").modal("show");
                await appModalGenerarFactura.get_tipo_pago(this.forma_pago_elegida);
                await appModalGenerarFactura.get_datos_factura();
            }
            
            
        }, 

        seleccionar_todos: function()
        {
            appModalGenerarFactura.ordenes_seleccionadas = appContent.lista_tickets.map(orden => orden.ID);
        },
        deseleccionar_todo: function()
        {
            appModalGenerarFactura.ordenes_seleccionadas = [];
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_tickets: [],
        detalles: [],

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,
    },    
    mounted: function(){
        this.get_total_resultados();
        this.filtrar_tickets();
    },
    methods: {
        
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/bitacora/ventas_sin_facturar/?forma_pago=' + appSearch.forma_pago_elegida + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;            
        },

        filtrar_tickets: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/facturacion/bitacora/ventas_sin_facturar/?forma_pago=${appSearch.forma_pago_elegida}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_tickets = response.data.data;
            appModalGenerarFactura.ordenes_seleccionadas = [];
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_tickets();
            desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_tickets();
            this.ordenes_seleccionadas = []; //---> Limpiar las ordenes seleccionadas
            desbloquear_elemento(document.body);
        },

        get_detalles: async function (id){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/bitacora/detalles_punto_venta/?id='+id);
            this.detalles = response.data.data;                   
            $("#modal-detalles").modal("show");     
        },     

        cerrarModal: async function (){
            $("#modal-detalles").modal('hide');
        },

        elegir: function(_id_orden) 
        {
            const index = appModalGenerarFactura.ordenes_seleccionadas.indexOf(_id_orden);
            if(index === -1) 
            {
                appModalGenerarFactura.ordenes_seleccionadas.push(_id_orden);
            } 
            else 
            {
                appModalGenerarFactura.ordenes_seleccionadas.splice(index, 1);
            }
        },

        marcada: function(_id_orden) 
        {
            return appModalGenerarFactura.ordenes_seleccionadas.includes(_id_orden);
        },

        global_numero_a_moneda_mxn: function(_numero)
        {
            return global_numero_a_moneda_mxn(_numero);
        },
    }            
});


appModalGenerarFactura = new Vue({
    el: '#vue-modal-wizard',
    vuetify: new Vuetify(),
    data: {        
        //Catalogos
        lista_regimen_fiscal: [],
        regimen_fiscal_elegido: null,
        nombre_regimen_fiscal: '',        
    
        lista_uso_cfdi: [],
        cfdi_elegido: null,
        nombre_uso_cfdi: '',

        lista_exportacion: [],
        exportacion_elegido: '01',
        nombre_exportacion: '',

        lista_comprobante: [],
        comprobante_elegido: 'I',
        nombre_comprobante: '',
        ticket: '',

        lista_metodos_pago: [],
        metodo_pago_elegido: 'PUE',
        nombre_metodo_pago: '',

        lista_monedas: [],
        moneda_elegida: 'MXN',
        nombre_moneda: '',
                
        lista_tipo_pago: [],
        tipo_pago_elegido: '',
        nombre_tipo_pago: '',

        //wizard
        _wizard: null,
        _validations: [],
        num_steps: 1,

        //datos de la factura
        informacion_concepto: {},
        info_emisor: {},
        informacion_fiscal_emisor_receptor_pdf: {},
        sellos_certificacion: {},
        data_facturacion: {},
        info_cliente: {},
        timbres: {},

        logo_empresa: null,
        nombre_empresa: null,

        //nuevo
        ordenes_seleccionadas: [],
        
    },
    watch: {
        num_steps:
        {
            handler: async function(val)
            {
                if (val == 2)
                {
                    this.renderizar_pdf();
                }
            },
            deep: true
        },
        ordenes_seleccionadas: {
            handler(val) {
                appSearch.total_seleccionados = this.ordenes_seleccionadas.length;
            },
            deep: true
        }
    },
    mounted: async function()
    {        
        await this.init();
        await this.get_all_regimen_fiscal();
        // await this.get_all_CFDI_by_regimen();
        await this.get_catalogo_exportacion();   
        await this.get_catalogo_monedas();
        await this.get_catalogo_metodos_pago();
        await this.get_tipos_comprobante()
        await this.get_emisor();         
    },
    methods:
    {
        //wizard
        init: async function () 
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form');
            await this.initWizard(); 
            await this.initValidation();
        },

        resetWizard: function () 
        {
            let th = this;
            if(this._wizard)
            {
                th._wizard.goTo(1);
                
                for(let validator of th._validations)
                {
                    validator.resetForm();
                }
            }
            this.limpieza_variables();            
        },

        initWizard: async function () 
        {
            let th = this;
            th._wizard = new KTWizard(this._wizardEl, {
                startStep: 1,
                clickableSteps: true 
            });
    
            th._wizard.on('beforeNext', function (wizard) 
            {
                th._wizard.stop();
    
                // Validar el formulario
                var validator = th._validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status)
                {
                    if(status === 'Valid')
                    {
                        th._wizard.goNext(); 
                        th.num_steps = wizard.getStep();
                    }
                    else
                    {
                        Swal.fire({
                            title: "Para continuar, completa los campos requeridos.",
                            text: "Por favor, inténtalo de nuevo.",
                            icon: "info",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, entendido",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light"
                            }
                        });
                    }
                });
            });
            // Evento de cambio de paso
            th._wizard.on('change', function(wizard){
                th.num_steps = wizard.getStep();
            });
        },

        initValidation: async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            let _validations = [];
            // Paso 1               
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: 
                    {                      
                        EXPORTACION:
                        {
                            selector: "#EXPORTACION",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de exportación.'
                                }
                            }
                        },
                        EFECTO_COMPROBANTE:
                        {
                            selector: "#EFECTO_COMPROBANTE",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un efecto de comprobante.'
                                }
                            }
                        },
                        MONEDA:
                        {
                            selector: "#MONEDA",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de moneda.'
                                }
                            }
                        },
                        TIPO_PAGO:
                        {
                            selector: "#TIPO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de pago.'
                                }
                            }
                        },
                        METODO_PAGO:
                        {
                            selector: "#METODO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un método de pago.'
                                }
                            }
                        },
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 2
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins: 
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 3
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));

            this._validations = _validations;            
        },

        limpieza_variables: async function()
        {
            this.regimen_fiscal_elegido = null;
            this.nombre_regimen_fiscal = '';
            this.cfdi_elegido = null;
            this.nombre_uso_cfdi = '';
            this.exportacion_elegido = '01';
            this.nombre_exportacion = '';
            this.comprobante_elegido = 'I';
            this.nombre_comprobante = '';
            this.metodo_pago_elegido = 'PUE';
            this.nombre_metodo_pago = '';
            this.moneda_elegida = 'MXN';
            this.nombre_moneda = '';

            this.tipo_pago_elegido = '';
            this.nombre_tipo_pago = '';

            this.info_cliente = {};
            this.informacion_concepto = {};
            this.informacion_fiscal_emisor_receptor_pdf = {};
            this.sellos_certificacion = {};
            this.data_facturacion = {};

            this.num_steps = 1;
            document.querySelector("#iframePreviewPDF").src = "";
        },

        imagen_base_64: function(url)
        {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", url, true);
                xhr.responseType = "blob";
        
                xhr.onload = () => {
                    if (xhr.status === 200) {
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            resolve(reader.result);
                        };
                        reader.readAsDataURL(xhr.response);
                    } else {
                        reject(new Error('Error al cargar la imagen: ' + xhr.statusText));
                    }
                };
        
                xhr.onerror = () => {
                    reject(new Error('Error de red al cargar la imagen.'));
                };
        
                xhr.send();
            });
        },

        formato_fecha: function(_codigo_postal_emisor)
        {
            const fecha = new Date();
            
            // Obtener los componentes de la fecha
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            const hours = String(fecha.getHours()).padStart(2, '0');
            const minutes = String(fecha.getMinutes()).padStart(2, '0');
            const seconds = String(fecha.getSeconds()).padStart(2, '0');
                        
            return _codigo_postal_emisor + ` ${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
        },

        get_emisor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/fiscal/emisor/');

            if(response.data.response == "success")
            {
                this.info_emisor = response.data.data;
                // appContent.STATUS_EMISOR = true;
            }
            else
            {
                this.info_emisor = {};
                appContent.STATUS_EMISOR = false;
                if(appContent.CNT_GRL_PERMISO_FACTURACION)
                    toastr.error("No se encontraron datos del emisor, por lo que no se podrá facturar. Contacte a su administrador o soporte.");
            }
        },

        get_all_regimen_fiscal: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_regimen_fiscal/');

            if(response.data.response == "success")                           
                this.lista_regimen_fiscal = response.data.data;                
            else
                this.lista_regimen_fiscal = [];                           
        },

        get_catalogo_exportacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_exportacion/');

            if(response.data.response == "success")                              
                this.lista_exportacion = response.data.data;                
            else
                this.lista_exportacion = [];         
        },

        get_catalogo_monedas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_monedas/');            
            if(response.data.response == "success")                              
                this.lista_monedas = response.data.data;            
            else                
                this.lista_monedas = [];
        },

        get_catalogo_metodos_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_metodo_pago/');

            if(response.data.response == "success")                          
                this.lista_metodos_pago = response.data.data;                                
            else               
                this.lista_metodos_pago = [];     
        },

        get_tipos_comprobante: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_tipos_comprobante/');

            if(response.data.response == "success")
                this.lista_comprobante = response.data.data;                                
            else
                this.lista_comprobante = [];
        },

        get_tipo_pago: async function(_tipo_pago)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_tipo_pago/?tipo_pago=' + _tipo_pago);

            if(response.data.response == "success")
                this.lista_tipo_pago = response.data.data;                                
            else
                this.lista_tipo_pago = [];
        },

        factura_productos_tickets: async function()
        {   
            let data = {
                "TICKETS": this.ordenes_seleccionadas,
                "FORMA_PAGO": appSearch.forma_pago_elegida,
                "ALMACEN": appSearch.almacen_elegido
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/productos_multiples_tickets/',  data);
            if(response.data.response == "success")
            {                                                   
                if(response.data.data.PRODUCTOS.FORMA_PAGO == "EFECTIVO")
                {                                        
                    this.tipo_pago_elegido = "01";    
                }                       
                this.get_tipo_pago(response.data.data.PRODUCTOS.FORMA_PAGO);                    
                this.informacion_concepto = response.data.data.PRODUCTOS;
                this.info_cliente = response.data.data.CLIENTE;
                return true;
            }
            else
            {                                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                // await this.initValidation();
                return false;

            } 
            
        },

        get_datos_factura: async function ()
        {

            if(!await this.factura_productos_tickets())
                return;

            global_mostrar_modal('vue-modal-wizard');
        }, 

        // Se verifica la función
        renderizar_pdf: async function ()
        {                                  
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');                                    

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/documentos/all_variables/');
            if(response.data.response == "success")
            {
                this.nombre_empresa = response.data.data.GRL_NOMBRE_EMPRESA ?? "";
                if(response.data.data.GRL_LOGO_DOCUMENTOS != null && response.data.data.GRL_LOGO_DOCUMENTOS != 'false')
                {
                    this.logo_empresa = GLOBAL_REPOSERVER + '/kubotix/logos_documentos/' + response.data.data.GRL_LOGO_DOCUMENTOS;
                    this.logo_empresa = await this.imagen_base_64(this.logo_empresa);
                }
                else
                    this.logo_empresa = null;
            
            }
            else
            {
                this.logo_empresa = null;
                this.nombre_empresa = null;
            } 

            //Agregar datos del emisor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_emisor};
                        
            //Agregar datos del receptor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_cliente};
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(this.informacion_fiscal_emisor_receptor_pdf["CLAVE_CODIGO_POSTAL"]);
            this.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = "-";
            this.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = "-";


            // Obtener nombres de datos fiscales del front         
            this.nombre_metodo_pago = this.lista_metodos_pago.find(metodo => metodo.CLAVE === this.metodo_pago_elegido)?.DESCRIPCION || 'Método de pago no encontrado';            
            this.nombre_tipo_pago = this.lista_tipo_pago.find(metodo => metodo.CLAVE === this.tipo_pago_elegido)?.DESCRIPCION || 'Tipo de pago no encontrado';            
            // this.nombre_uso_cfdi = this.lista_uso_cfdi.find(metodo => metodo.CLAVE === this.cfdi_elegido)?.DESCRIPCION || 'CFDI no encontrado';
            // this.nombre_regimen_fiscal = this.lista_regimen_fiscal.find(metodo => metodo.CLAVE === this.regimen_fiscal_elegido)?.DESCRIPCION || 'Regimen fiscal no encontrado';
            this.nombre_moneda = this.lista_monedas.find(metodo => metodo.CLAVE === this.moneda_elegida)?.DESCRIPCION || 'Moneda no encontrada';            
            this.nombre_exportacion = this.lista_exportacion.find(metodo => metodo.CLAVE === this.exportacion_elegido)?.DESCRIPCION || 'Exportación no encontrada';
            this.nombre_comprobante = this.lista_comprobante.find(metodo => metodo.CLAVE === this.comprobante_elegido)?.DESCRIPCION || 'Exportación no encontrada';

            this.informacion_concepto["MONEDA"] = this.moneda_elegida;
            this.informacion_concepto["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_concepto["FORMA_PAGO"] = this.nombre_tipo_pago;                                

            // Llenar arreglo para previsualizacion de pdf
            // this.informacion_fiscal_emisor_receptor_pdf["REGIMEN_FISCAL_RECEPTOR"] = this.nombre_regimen_fiscal;
            // this.informacion_fiscal_emisor_receptor_pdf["USO_CFDI_RECEPTOR"] = this.nombre_uso_cfdi;
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_RECEPTOR"] = this.info_emisor["CLAVE_CODIGO_POSTAL"];
            this.informacion_fiscal_emisor_receptor_pdf["EXPORTACION"] = this.nombre_exportacion;
            this.informacion_fiscal_emisor_receptor_pdf["EFECTO_COMPROBANTE"] = this.nombre_comprobante;
            this.informacion_fiscal_emisor_receptor_pdf["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["TIPO_PAGO"] = this.nombre_tipo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["CLAVE_MONEDA"] = this.moneda_elegida;
            console.log(this.informacion_fiscal_emisor_receptor_pdf);

            //Datos para sellos de certificación
            this.sellos_certificacion["SELLO_CFDI"] = "-";
            this.sellos_certificacion["SELLO_SAT"] = "-";
            this.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "-";
            this.sellos_certificacion["RFC_PROVEEDOR"] = "-";
            this.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = "-";
            this.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.formato_fecha('');                            
            
            // Generar el pdf
            let docDefinition = global_crear_factura_electronica(this.logo_empresa, this.nombre_empresa, this.informacion_fiscal_emisor_receptor_pdf, this.informacion_concepto, this.sellos_certificacion, "https://verificacfdi.facturaelectronica.sat.gob.mx/");

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob;
                })
                
            });                            
            
            desbloquear_elemento($("#contenido-wizard"));             
        },
        
        generar_factura: async function ()
        {         
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando factura');                                                        
            const fecha_actual= new Date().toISOString();                  

            // Generar arreglo para generar factura
            this.data_facturacion["FISCALES"] = {
                FECHA: this.formato_fecha(""),                           
                EXPORTACION: this.exportacion_elegido,
                EFECTO_COMPROBANTE: this.comprobante_elegido,            
                METODO_PAGO: this.metodo_pago_elegido,
                FORMA_PAGO: appSearch.forma_pago_elegida,
                ALMACEN: appSearch.almacen_elegido,
                DESCRIPCION_METODO_PAGO: this.nombre_metodo_pago,
                REGIMEN_FISCAL_RECEPTOR: 616,
                USO_CFDI_RECEPTOR: "S01",
                CLAVE_MONEDA: this.moneda_elegida,
                COMPROBANTE: this.comprobante_elegido,
                TIPO_PAGO: this.tipo_pago_elegido
            };
            this.data_facturacion["ID_TICKETS"] = this.ordenes_seleccionadas;
            
            const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/crear_factura_general/', this.data_facturacion);                
            
            if(response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                setTimeout(() => {
                    Swal.close();
                }, 1000);
                appModalDescargarArchivo.timbres = response.data.data.data;
                
                desbloquear_elemento($("#contenido-wizard"));
                global_esconder_modal('vue-modal-wizard');
                global_mostrar_modal('descargar_archivo_factura');
                this.ordenes_seleccionadas = [];
                appContent.filtrar_tickets();
            }
            else
            {
                desbloquear_elemento($("#contenido-wizard"));
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
                    
    },
});


appModalDescargarArchivo = new Vue({
    el: '#descargar_archivo_factura',
    vuetify: new Vuetify(),
    data: {
        timbres: {},
        
    },
    methods: {
        descargar_xml: async function()
        {            
            const blob = new Blob([this.timbres.xml], { type: 'application/xml' });

            // Crear un enlace de descarga
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.timbres.uuid + '.xml';
            
            document.body.appendChild(enlace);
            enlace.click();
            
            document.body.removeChild(enlace);
        },

        descargar_pdf: async function()
        {
            appModalGenerarFactura.sellos_certificacion = {};
            
            // Construcción de codigo qr para sat
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            
            appModalGenerarFactura.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.certificado_sat + "||";
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = this.timbres.uuid;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            appModalGenerarFactura.sellos_certificacion["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            appModalGenerarFactura.sellos_certificacion["SELLO_SAT"] = this.sello_digital_sat;                
            appModalGenerarFactura.sellos_certificacion["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            appModalGenerarFactura.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            appModalGenerarFactura.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;

            
            let docDefinition = global_crear_factura_electronica(appModalGenerarFactura.logo_empresa, appModalGenerarFactura.nombre_empresa, appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf, appModalGenerarFactura.informacion_concepto, appModalGenerarFactura.sellos_certificacion, codigo_qr_data);                                    
            const pdfDocument = pdfMake.createPdf(docDefinition);
    
            pdfDocument.download(this.timbres.uuid + '.pdf');            
                
        },
        
    }
});
