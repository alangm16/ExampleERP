axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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

Vue.directive('select2-appmodalcorte', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appModalCorte.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appModalCorte.$forceUpdate();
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
        nombre_cliente: null,

        //valor filtros
        cliente_elegido: null,
        fecha_inicial: null,
        fecha_final: null,

        total_de_resultados:"",
    },
    mounted: function () {
        this.get_lista_clientes();
    },
    methods: {

        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/?pagina=null&registros_pagina=null');
            this.lista_clientes = response.data.data;
        },
        aplicar_filtros: async function()
        {
            appContent.inicio();
            appContent.filtrar_cortes();
        },

        resetear_filtros: async function()
        {
            this.fecha_inicial = null;
            this.fecha_final = null;
            this.actualizar_cliente_elegido();
            await appContent.get_all_cortes();
            await appContent.get_total_resultados();
        },

        abrir_modal_corte: async function()
        {
            appModalCorte.mostrar_modal();
        },

    }
});

var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_cortes:[],

        //control de paginacion
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        total_de_resultados: 0,

        //bandera
        filtros_aplicados: false,

        // Permisos/estatus para facturación
        CNT_GRL_PERMISO_FACTURACION: false,
        STATUS_EMISOR: false,
    },
    mounted: async function(){
        await this.get_total_resultados();
        await this.get_all_cortes();
        await this.get_permiso_facturacion();
        await appModalGenerarFactura.get_emisor();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cobros_masivos/?cliente=' + appSearch.cliente_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.total_de_resultados = parseInt(response.data.total);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.total_de_resultados / this.cantidad_registros_elegida) : 1;
        },
        get_all_cortes: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cobros_masivos/?cliente=' + appSearch.cliente_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            this.lista_cortes = response.data.data;
        },
        filtrar_cortes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cobros_masivos/?cliente=' + appSearch.cliente_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            this.lista_cortes = response.data.data;
            this.filtros_aplicados =  true;

            if( this.lista_cortes == '' || this.lista_cortes == undefined || this.lista_cortes == null)
            {
                appSearch.resetear_filtros();
            }
        },
        inicio: async function ()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function ()
        {
            this.inicio();
            if(this.filtros_aplicados == false)
            {
                await this.get_all_cortes();
            }
            else
            {
                await this.filtrar_cortes();
            }
        },
        mover_pagina: async function (_pagina)
        {
            this.pagina_actual = _pagina;
            if(this.filtros_aplicados == false)
            {
                await this.get_all_cortes();
            }
            else
            {
                await this.filtrar_cortes();
            }
        },
        ver_detalles_corte_masivo:function(_id_corte_masivo)
        {
            $("#id_corte_masivo").val(_id_corte_masivo);
            $('#form_ver_detalle_corte_masivo').attr("action", "./?view=kubotix_contabilidad-detalle-cobro-masivo");
            document.querySelector('#form_ver_detalle_corte_masivo').submit();
        },
        
        get_permiso_facturacion: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');            
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response.data.data.CNT_GRL_PERMISO_FACTURACION ?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
            }                   
        },

        abrir_modal_facturacion_cobro_masivo: async function(corte_masivo) {
            try {

                // 1) Verificar permisos
                if (!this.CNT_GRL_PERMISO_FACTURACION) {
                    return toastr.error('No tiene permisos para facturar');
                }

                // 2) Verificar emisor
                if (!this.STATUS_EMISOR) {
                    return toastr.error('No se encontraron datos del emisor. Configure los datos fiscales.');
                }

                // 3) Loading
                bloquear_elemento($("body"), '#000000', 0.5, 'primary', 'Preparando facturación...');

                // 4) Asegurar wizard inicializado
                await new Promise(resolve => {
                    if (appModalGenerarFactura._wizard) {
                        resolve();
                    } else {
                        const checkWizard = setInterval(() => {
                            if (appModalGenerarFactura._wizard) {
                                clearInterval(checkWizard);
                                resolve();
                            }
                        }, 100);
                        setTimeout(() => {
                            clearInterval(checkWizard);
                            resolve();
                        }, 5000);
                    }
                });

                // 5) Resetear wizard si existe
                if (appModalGenerarFactura._wizard) {
                    appModalGenerarFactura.resetWizard();
                }

                // 6) Validar cliente si viene en el corte
                if (corte_masivo.ID_CLIENTE) {
                    await appModalGenerarFactura.get_cliente_de_orden(corte_masivo.ID_CLIENTE);

                    if (!appModalGenerarFactura.status_cliente) {
                        desbloquear_elemento($("body"));
                        return toastr.error('El cliente no tiene datos fiscales completos');
                    }
                }

                // 7) Obtener datos del cobro masivo
                const success = await appModalGenerarFactura.get_datos_factura_cobro_masivo(corte_masivo.ID, corte_masivo.ID_CLIENTE);

                // 8) Mostrar modal solo si todo ok
                if (success) {
                    desbloquear_elemento($("body"));
                    global_mostrar_modal('vue-modal-wizard');
                } else {
                    desbloquear_elemento($("body"));
                    toastr.error('No se pudieron obtener los datos del cobro masivo');
                }
            } catch (error) {
                desbloquear_elemento($("body"));
                toastr.error('Error al preparar la facturación: ' + (error.message || 'desconocido'));
            }
        },


    }
});

var appModalCorte = new Vue({
    el: '#modal_ir_corte',
    data: {
        clientes: [],
        cliente_elegido: null,
    },
    mounted: async function(){
        this.all_lista_clientes();
    },
    methods: {
        mostrar_modal: async function ()
        {
            $("#modal_ir_corte").modal("show");
        },
        all_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/?pagina=null&registros_pagina=null');
            this.clientes = response.data.data;
        },
        ir_a_pago_masivo:function(_id_cliente)
        {
            if(_id_cliente != null && _id_cliente != undefined && _id_cliente != '')
            {
                $("#id_cliente_salida").val(_id_cliente);
                $('#form-ir-pago-masivo').attr("action", "./?view=kubotix_contabilidad-agregar-cobro-masivo");
                document.querySelector('#form-ir-pago-masivo').submit();
            }
            else
            {
                return toastr.warning("Debe escoger un cliente");
            }
        },
    }
});


// -------- Modal Generar Factura (Wizard) --------
var appModalGenerarFactura = new Vue({
    el: '#vue-modal-wizard',
    vuetify: new Vuetify(),
    data: {
        clientes: [],
        cliente_seleccionado: '', 
        nombre_cliente: '',
        status_cliente: false,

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

        // wizard
        _wizard: null,
        _wizardEl: null,
        _formEl: null,
        _validations: [],
        num_steps: 1,

        // datos de la factura
        id_orden: '',
        informacion_concepto: {},
        info_emisor: {},
        informacion_fiscal_emisor_receptor_pdf: {},
        sellos_certificacion: {},
        data_facturacion: {},
        info_cliente: {},
        timbres: {},

        logo_empresa: null,
        nombre_empresa: null,
        
    },
    watch: {
        num_steps:
        {
            handler: async function(val)
            {
                if (val == 3)
                {
                    this.renderizar_pdf();
                }
            },
            deep: true
        },
    },
    mounted: async function()
    {        
        await this.init();
        await this.get_all_regimen_fiscal();
        await this.get_all_CFDI_by_regimen();
        await this.get_catalogo_exportacion();   
        await this.get_catalogo_monedas();
        await this.get_catalogo_metodos_pago();
        await this.get_tipos_comprobante();
        await this.get_clientes_fiscales();
        await this.get_tipo_pago();
        // await this.get_emisor();
    },
    methods:
    {
        // ====== Inicialización Wizard ======
        init: async function () 
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form');
            await this.initWizard(); 
            await this.initValidation();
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
            let _validations = [];
            // Paso 1               
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields:
                    {                              
                        NOMBRE_CLIENTE: {  
                            selector: "#NOMBRE_CLIENTE",                          
                            validators:
                            {
                                notEmpty: 
                                {
                                    message: 'Por favor ingresa el nombre del cliente'
                                },                                
                            }
                        },                                                                                                                   
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap(),                        
                    }
                }
            ));
    
            // Paso 2
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: 
                    {                      
                        REGIMEN_FISCAL:
                        {
                            selector: "#REGIMEN_FISCAL",
                            validators: 
                            {
                                notEmpty: 
                                {
                                    message: 'Es importante seleccionar un régimen fiscal.'
                                }
                            }
                        },
                        CFDI:
                        {
                            selector: "#CFDI",                          
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un CFDI.'
                                }
                            }
                        },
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
            // Paso 4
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

       
        resetWizard: function () {
            try {
                if (this._wizard && typeof this._wizard.goTo === 'function') {
                    this._wizard.goTo(1);

                    if (this._validations && Array.isArray(this._validations)) {
                        this._validations.forEach((validator, index) => {
                            try {
                                if (validator && typeof validator.resetForm === 'function') {
                                    validator.resetForm();
                                }
                            } catch (validatorError) {
                                console.warn(`Error resetting validator ${index}:`, validatorError);
                            }
                        });
                    }
                }

                // Limpiar variables
                this.limpieza_variables();

            } catch (error) {
                console.error('Error al resetear wizard:', error);
                // Continuar con la limpieza básica aunque falle el reset del wizard
                this.limpieza_variables();
            }
        },

        // ====== Limpieza de variables ======
        limpieza_variables: async function()
        {
            this.cliente_seleccionado = '';
            this.nombre_cliente = '';
            this.status_cliente = false;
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
            this.id_orden = '';
            this.informacion_fiscal_emisor_receptor_pdf = {};
            this.sellos_certificacion = {};
            this.data_facturacion = {};
            
            var iframe = document.querySelector("#iframePreviewPDF");
            if (iframe) iframe.src = "";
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
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            const hours = String(fecha.getHours()).padStart(2, '0');
            const minutes = String(fecha.getMinutes()).padStart(2, '0');
            const seconds = String(fecha.getSeconds()).padStart(2, '0');
            return _codigo_postal_emisor + ` ${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
        },

        // ====== Catálogos / Emisor ======
        get_emisor: async function()
        {
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/fiscal/emisor/');
            if(response.data.response == "success")
            {
                this.info_emisor = response.data.data;
                appContent.STATUS_EMISOR = true;
                appSearch.STATUS_EMISOR = true;
            }
            else
            {
                return toastr.warning("No se encontraron datos del emisor, por lo que no se podrá facturar. Contacte a su administrador o soporte.");
                this.info_emisor = {};
                appContent.STATUS_EMISOR = false;
                appSearch.STATUS_EMISOR = false;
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

        get_all_CFDI_by_regimen: async function()
        {               
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_cfdi_by_regimen/?regimen_fiscal=' + this.regimen_fiscal_elegido);
            if(response.data.response == "success")               
                this.lista_uso_cfdi = response.data.data;
            else
                this.lista_uso_cfdi = [];                               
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

        get_clientes_fiscales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_clientes/');
            if(response.data.response === "success")
                this.clientes = response.data.data;
            else
                this.clientes = [];
        },

        get_cliente_de_orden: async function(_id_cliente)
        {
            this.cliente_seleccionado = _id_cliente;
            if(_id_cliente != null || _id_cliente != undefined || _id_cliente != '')
            {
                this.status_cliente = true;
                await this.validar_datos_cliente();
            }
        },

        validar_datos_cliente: async function ()
        {    
            if(this.cliente_seleccionado != "" && this.cliente_seleccionado != null)
            {
                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Validando datos fiscales del cliente');
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/verificar_fiscales_cliente/?id_cliente=' + this.cliente_seleccionado);
                if(response.data.response === "success")
                {                
                    this.info_cliente = response.data.data; 
                    this.regimen_fiscal_elegido = response.data.data.CLAVE_REGIMEN_FISCAL; 
                    this.get_all_CFDI_by_regimen();               
                    this.cfdi_elegido =  response.data.data.CLAVE_USO_CFDI;    
                    
                    this.nombre_regimen_fiscal = response.data.data.REGIMEN_FISCAL_RECEPTOR;
                    this.nombre_uso_cfdi = response.data.data.USO_CFDI_RECEPTOR;                         
                    this.nombre_cliente = response.data.data.NOMBRE_RECEPTOR + " - " + response.data.data.RFC_RECEPTOR;
                    
                    if (!this.info_cliente.RFC_RECEPTOR || 
                        !this.info_cliente.CLAVE_REGIMEN_FISCAL || 
                        !this.info_cliente.CLAVE_USO_CFDI) {
                        this.status_cliente = false;
                        global_crear_swalfire_sin_accion("Datos fiscales incompletos", "El cliente no tiene todos los datos fiscales requeridos para facturar.", "error", "Confirmar");
                        Vue.nextTick(() => {
                            this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Invalid');
                        });
                        desbloquear_elemento($("#contenido-wizard"));
                        return false;
                    }
                    
                    this.status_cliente = true;
                    Vue.nextTick(() => {
                        this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Valid');
                    });

                    desbloquear_elemento($("#contenido-wizard"));
                    return true;
                }
                else
                {
                    this.status_cliente = false;
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                    // Vue.nextTick(() => {
                    //     this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Invalid');
                    // });
                    desbloquear_elemento($("#contenido-wizard"));
                    return false;
                }                            
            } 
            return false;
        },

        get_tipo_pago: async function(_tipo_pago)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/factura/catalogo/forma_pago/');
            if(response.data.response == "success")
                this.lista_tipo_pago = response.data.data;                                
            else
                this.lista_tipo_pago = [];
        },

        get_datos_factura_cobro_masivo: async function(_id_cobro_masivo, _id_cliente) {
            this.id_orden = _id_cobro_masivo;
            try {
                const success = await this.factura_productos_cobro_masivo(_id_cobro_masivo);
                return success;
            } catch (error) {
                return false;
            }
        },

        // ====== CORRECCIÓN: Productos de cobro masivo con params y manejo de validaciones ======
        factura_productos_cobro_masivo: async function(_id_cobro_masivo) {   
            try {
                this.id_orden = _id_cobro_masivo;
            
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/productos_ordenes_cobros_masivos/?id_cobro_masivo=' + this.id_orden);

                if (response.data.response == "success") 
                {
                    this.informacion_concepto = response.data.data.PRODUCTOS;

                    if (response.data.data.CLIENTE && response.data.data.CLIENTE.ID_CLIENTE) {
                        this.info_cliente = response.data.data.CLIENTE;
                        this.cliente_seleccionado = response.data.data.CLIENTE.ID_CLIENTE;
                        this.regimen_fiscal_elegido = this.info_cliente.CLAVE_REGIMEN_FISCAL;
                        
                        await this.get_all_CFDI_by_regimen();
                        
                        this.cfdi_elegido = this.info_cliente.CLAVE_USO_CFDI;
                        this.nombre_regimen_fiscal = this.info_cliente.REGIMEN_FISCAL_RECEPTOR;
                        this.nombre_uso_cfdi = this.info_cliente.USO_CFDI_RECEPTOR;
                        this.nombre_cliente = this.info_cliente.NOMBRE_RECEPTOR + " - " + this.info_cliente.RFC_RECEPTOR;

                        this.status_cliente = true;

                        // Actualizar validación del wizard
                        Vue.nextTick(() => {
                            if (this._validations && this._validations[0]) {
                                const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                                if (validator !== null && validator !== undefined && validator !== '') {
                                    this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Valid');
                                    this._validations[0].removeField('NOMBRE_CLIENTE');
                                }
                            }
                        });
                    } 
                    else 
                    {
                        this.status_cliente = false;
                        
                        // Agregar validación para cliente si no existe
                        Vue.nextTick(() => {
                            if (this._validations && this._validations[0]) {
                                const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                                if (validator == null || validator == undefined || validator == '') {
                                    this._validations[0].addField('NOMBRE_CLIENTE', {
                                        selector: "#NOMBRE_CLIENTE",
                                        validators: {
                                            notEmpty: {
                                                message: 'Por favor selecciona un cliente'
                                            }
                                        }
                                    });
                                }
                            }
                        });
                    }
                    return true;
                } else {
                    global_crear_swalfire_sin_accion(
                        response.data.title || 'Error', 
                        response.data.message || 'No se pudieron obtener los datos', 
                        'error', 
                        "Confirmar"
                    );
                    return false;
                } 
            } catch (error) {
                if (error.response && error.response.data) {
                    global_crear_swalfire_sin_accion(
                        error.response.data.title || 'Error del servidor',
                        error.response.data.message || 'Error al obtener datos del cobro masivo',
                        'error',
                        'Confirmar'
                    );
                } else {
                    global_crear_swalfire_sin_accion(
                        'Error de conexión',
                        'No se pudo conectar con el servidor. Verifique su conexión.',
                        'error',
                        'Confirmar'
                    );
                }
                return false;
            }
        },

        // ====== Render de vista previa ======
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

            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_emisor};
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_cliente};
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(this.informacion_fiscal_emisor_receptor_pdf["CLAVE_CODIGO_POSTAL"]);
            this.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = "-";
            this.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = "-";

            this.nombre_metodo_pago = this.lista_metodos_pago.find(m => m.CLAVE === this.metodo_pago_elegido)?.DESCRIPCION || 'Método de pago no encontrado';            
            this.nombre_tipo_pago = this.lista_tipo_pago.find(m => m.CLAVE === this.tipo_pago_elegido)?.DESCRIPCION || 'Tipo de pago no encontrado';            
            this.nombre_uso_cfdi = this.lista_uso_cfdi.find(m => m.CLAVE === this.cfdi_elegido)?.DESCRIPCION || 'CFDI no encontrado';
            this.nombre_regimen_fiscal = this.lista_regimen_fiscal.find(m => m.CLAVE === this.regimen_fiscal_elegido)?.DESCRIPCION || 'Regimen fiscal no encontrado';
            this.nombre_moneda = this.lista_monedas.find(m => m.CLAVE === this.moneda_elegida)?.DESCRIPCION || 'Moneda no encontrada';            
            this.nombre_exportacion = this.lista_exportacion.find(m => m.CLAVE === this.exportacion_elegido)?.DESCRIPCION || 'Exportación no encontrada';
            this.nombre_comprobante = this.lista_comprobante.find(m => m.CLAVE === this.comprobante_elegido)?.DESCRIPCION || 'Exportación no encontrada';

            this.informacion_concepto["MONEDA"] = this.moneda_elegida;
            this.informacion_concepto["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_concepto["FORMA_PAGO"] = this.nombre_tipo_pago;     

            this.informacion_fiscal_emisor_receptor_pdf["REGIMEN_FISCAL_RECEPTOR"] = this.nombre_regimen_fiscal;
            this.informacion_fiscal_emisor_receptor_pdf["USO_CFDI_RECEPTOR"] = this.nombre_uso_cfdi;
            this.informacion_fiscal_emisor_receptor_pdf["EXPORTACION"] = this.nombre_exportacion;
            this.informacion_fiscal_emisor_receptor_pdf["EFECTO_COMPROBANTE"] = this.nombre_comprobante;
            this.informacion_fiscal_emisor_receptor_pdf["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["TIPO_PAGO"] = this.nombre_tipo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["CLAVE_MONEDA"] = this.moneda_elegida;

            this.sellos_certificacion["SELLO_CFDI"] = "-";
            this.sellos_certificacion["SELLO_SAT"] = "-";
            this.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "-";
            this.sellos_certificacion["RFC_PROVEEDOR"] = "-";
            this.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = "-";
            this.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.formato_fecha('');                            
            
            let docDefinition = global_crear_factura_electronica(this.logo_empresa, this.nombre_empresa, this.informacion_fiscal_emisor_receptor_pdf, this.informacion_concepto, this.sellos_certificacion, "https://verificacfdi.facturaelectronica.sat.gob.mx/");
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    const iframe = document.querySelector("#iframePreviewPDF");
                    if (iframe) iframe.src = blob;
                });
            });                            
            desbloquear_elemento($("#contenido-wizard"));             
        },
        
        generar_factura: async function ()
        {         
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando factura');

            if (!this.id_orden || !this.informacion_concepto || !this.informacion_concepto.hasOwnProperty('FORMA_PAGO'))
            {
                desbloquear_elemento($("#contenido-wizard"));
                toastr.error('Faltan datos necesarios para generar la factura del cobro masivo');
                return;
            }

            const data_facturacion = {
                "ID_COBRO_MASIVO": this.id_orden,
                "ID_CLIENTE": this.cliente_seleccionado,
                "FISCALES": {
                    FECHA: this.formato_fecha(""),
                    EXPORTACION: this.exportacion_elegido,
                    EFECTO_COMPROBANTE: this.comprobante_elegido,
                    METODO_PAGO: this.metodo_pago_elegido,
                    DESCRIPCION_METODO_PAGO: this.nombre_metodo_pago,
                    REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido,
                    USO_CFDI_RECEPTOR: this.cfdi_elegido,
                    CLAVE_MONEDA: this.moneda_elegida,
                    COMPROBANTE: this.comprobante_elegido,
                    TIPO_PAGO: this.tipo_pago_elegido
                }
            };

            try {
                const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/crear_factura_cobro_masivo/', data_facturacion);

                if (response.data.response === "success") {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                    setTimeout(() => { Swal.close(); }, 1000);
                    appModalDescargarArchivo.timbres = response.data.data.data;

                    desbloquear_elemento($("#contenido-wizard"));
                    global_esconder_modal('vue-modal-wizard');
                    global_mostrar_modal('descargar_archivo_factura');

                    this.$emit('factura-completada');

                    await appContent.filtrar_cortes();
                } else {
                    desbloquear_elemento($("#contenido-wizard"));
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                }
            } catch (error) {
                desbloquear_elemento($("#contenido-wizard"));
                global_crear_swalfire_sin_accion("Error", "Error al comunicarse con el servidor", "error", "Confirmar");
            }
        },       
    },
});

// -------- Modal Descargar Archivos Timbrados --------
var appModalDescargarArchivo = new Vue({
    el: '#descargar_archivo_factura',
    vuetify: new Vuetify(),
    data: {
        timbres: {},
        
    },
    methods: {
        descargar_xml: async function()
        {            
            const blob = new Blob([this.timbres.xml], { type: 'application/xml' });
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
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            appModalGenerarFactura.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = this.timbres.uuid;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            appModalGenerarFactura.sellos_certificacion["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            appModalGenerarFactura.sellos_certificacion["SELLO_SAT"] = this.timbres.sello_digital_sat;                
            appModalGenerarFactura.sellos_certificacion["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            appModalGenerarFactura.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            appModalGenerarFactura.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;

            let docDefinition = global_crear_factura_electronica(
                appModalGenerarFactura.logo_empresa,
                appModalGenerarFactura.nombre_empresa,
                appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf,
                appModalGenerarFactura.informacion_concepto,
                appModalGenerarFactura.sellos_certificacion,
                codigo_qr_data
            );                                    
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(this.timbres.uuid + '.pdf');            
        },
        
    }
});