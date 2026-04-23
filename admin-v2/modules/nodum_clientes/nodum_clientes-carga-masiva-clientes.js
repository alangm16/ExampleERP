axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados:0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
    },
    mounted: function () {
        // this.get_all_proveedores();
    },
    methods: {

        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },

        guardar: async function() {
            let th = this;
            //TBL_NODUM_COMERCIAL_CLIENTES
            let clientes_registrar = [];
            let keys_clientes = [
                { NAME: 'NOMBRE', DEFAULT: null },
                { NAME: 'CLAVE', DEFAULT: null },
                { NAME: 'TITULAR', DEFAULT: null },
                { NAME: 'RFC', DEFAULT: null },
                { NAME: 'ID_EXTERNO', DEFAULT: null },
                { NAME: 'DIRECCION', DEFAULT: null },
                { NAME: 'TELEFONO_1', DEFAULT: null },
                { NAME: 'TELEFONO_2', DEFAULT: null },
                { NAME: 'EMAIL', DEFAULT: null },
                { NAME: 'RAZON_SOCIAL', DEFAULT: null },
                { NAME: 'BANCO', DEFAULT: null },
                { NAME: 'NO_CUENTA', DEFAULT: null },
                { NAME: 'CLABE_INTERBANCARIA', DEFAULT: null },
                { NAME: 'LIMITE_CREDITO', DEFAULT: 0 },
                { NAME: 'CREDITO_DISPONIBLE', DEFAULT: 0 },
                { NAME: 'CREDITO_UTILIZADO', DEFAULT: 0 },
                { NAME: 'AGENTE_VENTAS', DEFAULT: null},
                { NAME: 'ID_VENDEDOR_ASIGNADO', DEFAULT: null }

            ]
        
            // Se limpia y prepara toda la data para enviar al servicio de guardado
            bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");            
        
            clientes_registrar = app.clientes_cargar.map(cliente => {
                let nuevo_cliente = {};
            
                keys_clientes.forEach(key => {  
                    nuevo_cliente[key.NAME] = cliente[key.NAME] ?? key.DEFAULT;
                });
            
                return nuevo_cliente;
            });
        
            let data = clientes_registrar;

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/clientes/carga_masiva/', data);
            console.log({data, response})
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "OK");
            this.cancelar();

            desbloquear_elemento('body');
        },

        cancelar: function() //Limpia todo para reempezar el proceso sin recargar la página
        {
            this.total_de_resultados = 0;
            this.btn_cargar_visible = true;
            this.btn_guardar_visible = false;
            this.btn_guardar_enabled = false;
            app.clientes_x_procesar = [];
            app.clientes_en_lista = [];
            app.clientes_cargar = [];
            
            appModalWizard.reset_wizard();
            //Reiniciar el dropzone
            appModalWizard.dropzone_excel.removeAllFiles();
            appModalWizard.dropzone_excel.enable();
            appModalWizard.progressWidth = 0;
            appModalWizard.file_name = '';
            appModalWizard.num_steps = 1;
            
        },
    }
});
var app = new Vue({
    el: '#vue-content',
    data: {
        clientes_x_procesar:[], //Registros que se obtienen del excel
        clientes_en_lista: [], //Registros que se muestran en la tabla con incidencias
        clientes_cargar:[], //Registros que no tienen incidencias y están listos para cargar
    },
    watch:
    {
        clientes_cargar: {
            handler: function(clientes) {
                appSearch.total_de_resultados = clientes.length
            },
            deep: true
        }
    },
    mounted: function(){

    },

    methods: {
        modal_capturar_titular: async function(_index_cliente, _index_incidencia, _cliente)
        {
            appModalTitular.limpiar_modal();
            appModalTitular.index_cliente = _index_cliente;
            appModalTitular.index_incidencia = _index_incidencia;
            appModalTitular.cliente = _cliente;
            $("#vue-modal-capturar-titular").modal('show');
        },

        fix_titular: function(_index_cliente, _index_incidencia, _cliente) //Método para arreglar la incidencia del titular
        {
            apmt = appModalTitular;
            this.clientes_en_lista[apmt.index_cliente].INCIDENCIAS[apmt.index_incidencia].CLASS = "fixed-row";
            this.clientes_en_lista[apmt.index_cliente].INCIDENCIAS[apmt.index_incidencia].RESUELTO = true;
            this.clientes_en_lista[apmt.index_cliente].TITULAR = apmt.titular;
            this.redefinir_filas();
            $("#vue-modal-capturar-titular").modal('hide');
        },

        modal_capturar_clave: async function(_index_cliente, _index_incidencia, _cliente)
        {
            appModalClave.limpiar_modal();
            appModalClave.index_cliente = _index_cliente;
            appModalClave.index_incidencia = _index_incidencia;
            appModalClave.cliente = _cliente;
            $("#vue-modal-capturar-clave").modal('show');
        },

        fix_clave: function(_index_cliente, _index_incidencia, _cliente) //Método para arreglar la incidencia de la clave
        {
            apmc = appModalClave;
            this.clientes_en_lista[apmc.index_cliente].INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            this.clientes_en_lista[apmc.index_cliente].INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            this.clientes_en_lista[apmc.index_cliente].CLAVE = apmc.clave;
            this.redefinir_filas();
            $("#vue-modal-capturar-clave").modal('hide');
        },

        modal_capturar_nombre: async function(_index_cliente, _index_incidencia, _cliente)
        {
            appModalNombre.limpiar_modal();
            appModalNombre.index_cliente = _index_cliente;
            appModalNombre.index_incidencia = _index_incidencia;
            appModalNombre.cliente = _cliente;
            $("#vue-modal-capturar-nombre").modal('show');
        },

        fix_nombre: function(_index_cliente, _index_incidencia, _cliente) //Método para arreglar la incidencia de nombre
        {
            apmn = appModalNombre;
            this.clientes_en_lista[apmn.index_cliente].INCIDENCIAS[apmn.index_incidencia].CLASS = "fixed-row";
            this.clientes_en_lista[apmn.index_cliente].INCIDENCIAS[apmn.index_incidencia].RESUELTO = true;
            this.clientes_en_lista[apmn.index_cliente].NOMBRE = apmn.nombre;
            this.redefinir_filas();
            $("#vue-modal-capturar-nombre").modal('hide');
        },
        
        modal_capturar_agente: async function(_index_cliente, _index_incidencia, _cliente)
        {
            appModalAgente.limpiar_modal();
            appModalAgente.index_cliente = _index_cliente;
            appModalAgente.index_incidencia = _index_incidencia;
            appModalAgente.cliente = _cliente;
            $("#vue-modal-capturar-agente").modal('show');
        },
        
        fix_agente: function(_index_cliente, _index_incidencia, _agente_encontrado)
        {
            apma = appModalAgente;
            this.clientes_en_lista[apma.index_cliente].INCIDENCIAS[apma.index_incidencia].CLASS = "fixed-row";
            this.clientes_en_lista[apma.index_cliente].INCIDENCIAS[apma.index_incidencia].RESUELTO = true;
            this.clientes_en_lista[apma.index_cliente].AGENTE_VENTAS = _agente_encontrado.NOMBRE;
            this.clientes_en_lista[apma.index_cliente].ID_VENDEDOR_ASIGNADO = _agente_encontrado.ID_USUARIO;
            this.redefinir_filas();
            $("#vue-modal-capturar-agente").modal('hide');
        },

        descartar_registro: function(_index_cliente) //Método para arreglar problemas de registro por omisión
        {
            this.clientes_en_lista[_index_cliente].INCIDENCIAS = this.clientes_en_lista[_index_cliente].INCIDENCIAS.map((incidencia) => {
                return {
                  ...incidencia,
                  CLASS: 'fixed-row',
                  RESUELTO: true,
                  CODIGO: 0,
                };
            });
            this.clientes_en_lista[_index_cliente].RESUELTO = true;
            this.redefinir_filas();
        },

        redefinir_filas: function() //Método que nos permite redefinir el status de todos las incidencias y registros de todo el archivo.
        {
            this.clientes_cargar = [];
            let todo_ok = true;
        
            for (let cliente of this.clientes_en_lista)
            {
                if(cliente.INCIDENCIA_GENERAL !== "success-row" && cliente.INCIDENCIA_GENERAL !== "discarded-row")
                {
                    let incidencia = cliente.INCIDENCIAS.find((i) => i.CLASS === "danger-row");
                    
                    if(!incidencia)
                    {
                        incidencia = cliente.INCIDENCIAS.find((i) => i.CLASS === "warning-row");
                        
                        if (!incidencia)
                        {
                            cliente.RESUELTO = true;
                            incidencia = cliente.INCIDENCIAS.find((i) => i.CLASS === "fixed-row");
                        }
                        else{
                            incidencia = { CLASS: 'danger-row' };
                        }
                    }
                    
                    cliente.INCIDENCIA_GENERAL = incidencia.CLASS;
                }
        
                let resuelto = true;
                
                for(let i = 0; i < cliente.INCIDENCIAS.length; i++)
                {
                    resuelto &= cliente.INCIDENCIAS[i].RESUELTO;
                }
        
                if(resuelto)
                {
                    cliente.RESUELTO = true;
                    prod = cliente.INCIDENCIAS.find((i) => i.CODIGO === 5 || i.CODIGO === 0);
                    if(!prod)
                    {
                        this.clientes_cargar.push(cliente);
                    }
                }
                todo_ok &= cliente.RESUELTO;
            }
            appSearch.btn_guardar_enabled = todo_ok;
        },

        procesar_clientes: async function() 
        {
            const CODIGO_INCIDENCIA = {
                TODO_BIEN: 1,
                NOMBRE_VACIO: 2,
                TITULAR_VACIO: 3,
                CLAVE_VACIO: 4,
                CLIENTE_EXISTE: 5,
                CLIENTE_ACTUALIZAR: 6,
                AGENTE_INVALIDO: 7,
            };
        
            bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");
        
            for(let cliente of this.clientes_x_procesar)
            {
                let cliente_rocesado = { ...cliente };
                let response;
        
                cliente_rocesado.RESUELTO = false;
                cliente_rocesado.INCIDENCIAS = [];
                
                // Validar agente de ventas si está presente
                if(cliente_rocesado.AGENTE_VENTAS && cliente_rocesado.AGENTE_VENTAS.toString().trim() !== "")
                    {
                        try {
                            let agente_response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/clientes/vendedores/`);
                            
                            if(agente_response.data.response === "success")
                                {
                                    let agentes = agente_response.data.data["Agentes de Venta"];
                                    let agente_encontrado = agentes.find(agente => agente.EMAIL === cliente_rocesado.AGENTE_VENTAS.trim());
                                    
                                    if(agente_encontrado)
                                        {
                                            cliente_rocesado.ID_VENDEDOR_ASIGNADO = agente_encontrado.ID_USUARIO;
                                            cliente_rocesado.AGENTE_VENTAS = agente_encontrado.NOMBRE;
                                        }
                                        else
                                        {
                                            cliente_rocesado.ID_VENDEDOR_ASIGNADO = null;
                                            cliente_rocesado.INCIDENCIAS.push({
                                                CODIGO: CODIGO_INCIDENCIA.AGENTE_INVALIDO,
                                                CLASS: "danger-row",
                                                MENSAJE: "Email del agente no válido: " + cliente_rocesado.AGENTE_VENTAS,
                                                RESUELTO: false,
                                                EVENTO: this.modal_capturar_agente,
                                                TEXTO_ITEM: "Corregir email del agente"
                                            });
                                        }
                                    }
                                } catch (error) {
                                    cliente_rocesado.ID_VENDEDOR_ASIGNADO = null;
                                    cliente_rocesado.AGENTE_VENTAS = "Error validando agente";
                                }
                            }
                            else
                            {
                                cliente_rocesado.ID_VENDEDOR_ASIGNADO = null;
                            }
        
                if(!cliente_rocesado.NOMBRE || cliente_rocesado.NOMBRE.trim() === "" || cliente_rocesado.NOMBRE === "undefined"){
                    cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.NOMBRE_VACIO, CLASS: "danger-row", MENSAJE: "Falta Nombre del cliente", RESUELTO: false, EVENTO: this.modal_capturar_nombre, TEXTO_ITEM: "Agregar NOMBRE manualmente" });
                }

                if (!cliente_rocesado.TITULAR || cliente_rocesado.TITULAR.trim() === "" || cliente_rocesado.TITULAR === "undefined"){
                    cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TITULAR_VACIO, CLASS: "danger-row", MENSAJE: "Falta titular", RESUELTO: false, EVENTO: this.modal_capturar_titular, TEXTO_ITEM: "Agregar TITULAR manualmente" });
                }

                if (!cliente_rocesado.CLAVE || cliente_rocesado.CLAVE.trim() === "" || cliente_rocesado.CLAVE === "undefined") {
                    cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLAVE_VACIO, CLASS: "danger-row", MENSAJE: "Falta clave", RESUELTO: false, EVENTO: this.modal_capturar_clave, TEXTO_ITEM: "Agregar CLAVE manualmente" });
                }
        
                if (cliente_rocesado.RFC || cliente_rocesado.TELEFONO_1 || cliente_rocesado.EMAIL)
                {
                    response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/validar-cliente-unico/?email=${cliente_rocesado.EMAIL}&telefono=${cliente_rocesado.TELEFONO_1}&rfc=${cliente_rocesado.RFC}`);
                    response = response.data;
        
                    if(response.response === "success"){
                        cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "success-row", MENSAJE: "Se procesó correctamente y podrá ser guardado", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                    }
                    else if(response.response === "update"){
                        cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_ACTUALIZAR, CLASS: "success-row", MENSAJE: "Cliente existente - se actualizaran los datos", RESUELTO: true, EVENTO: null, TEXTO_ITEM: ""});
                    }
                    else{
                        cliente_rocesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_EXISTE, CLASS: "discarded-row", MENSAJE: "El " + response.data + " ya está registrado", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                    }
                }
                if(cliente_rocesado.INCIDENCIAS.length === 1 && cliente_rocesado.INCIDENCIAS[0].RESUELTO === true)
                {
                    cliente_rocesado.RESUELTO = true;
                    this.clientes_cargar.push(cliente_rocesado);
                }
        
                cliente_rocesado.INCIDENCIA_GENERAL = cliente_rocesado.INCIDENCIAS[0]?.CLASS || "success-row";
        
                this.clientes_en_lista.push(cliente_rocesado);
            }
            this.redefinir_filas();
            desbloquear_elemento('body');
        },
    },
});

var appModalTitular = new Vue({
    el: '#vue-modal-capturar-titular',
    data: {
        titular:'',
        index_cliente:'',
        index_incidencia: '',
        cliente: ''
    },
    mounted: function () {
    },
    methods: {

        limpiar_modal: function()
        {
            this.titular = '',
            this.index_cliente ='',
            this.index_incidencia = '',
            this.cliente = ''
        },

        elegir_titular: function()
        {
            app.fix_titular();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }

    }
});

var appModalNombre = new Vue({
    el: '#vue-modal-capturar-nombre',
    data: {
        nombre: '',
        index_cliente:'',
        index_incidencia: '',
        cliente: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.nombre = '',
            this.index_cliente ='',
            this.index_incidencia = '',
            this.cliente = ''
        },

        elegir_nombre: function()
        {
            app.fix_nombre();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalClave = new Vue({
    el: '#vue-modal-capturar-clave',
    data: {
        clave:'',
        index_cliente:'',
        index_incidencia: '',
        cliente: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.clave = '',
            this.index_cliente ='',
            this.index_incidencia = '',
            this.cliente = ''
        },
        
        elegir_clave: function()
        {
            app.fix_clave();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalAgente = new Vue({
    el: '#vue-modal-capturar-agente',
    data: {
        agente_email: '',
        index_cliente:'',
        index_incidencia: '',
        cliente: ''
    },
    mounted: function () {

    },
    methods: {
        limpiar_modal: function()
        {
            this.agente_email = '',
            this.index_cliente ='',
            this.index_incidencia = '',
            this.cliente = ''
        },
        cerrar_modal: function() {
            return toastr.warning("No se hizo ningún ajuste");
        },
        
        elegir_agente: async function() {

        if(!this.agente_email || !this.agente_email.trim()) {
            return toastr.error('Por favor ingrese un email válido');
        }

        try {
            let agente_response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/clientes/vendedores/`);
            
            if(agente_response.data.response === "success") {
                let agentes = agente_response.data.data["Agentes de Venta"];
                let agente_encontrado = agentes.find(agente => agente.EMAIL === this.agente_email.trim());
                
                if(agente_encontrado) {
                    app.fix_agente(this.index_cliente, this.index_incidencia, agente_encontrado);
                
                } else {
                    return toastr.error('El email ingresado no corresponde a un agente de ventas válido');
                }
            }
        } catch (error) {
            return toastr.error('Error al validar el agente. Intente nuevamente.');
        }
    }
    }
});

var appModalWizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        //wizard
        _wizard: null,
        _validations: [],
        num_steps: 1,
        //Cargar archivo paso 1
        lista_categorias: [],
        categoria_elegida: "",
        progressWidth: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        check_categoria: false,
        //Configuración paso 2
        cell_cliente: '',
        cell_clave: '',
        cell_titular: '',
        cell_rfc: '',
        cell_id_externo: '',
        cell_direccion: '',
        cell_telefono1: '',
        cell_telefono2: '',
        cell_email: '',
        cell_razon_social: '',
        cell_banco: '',
        cell_cuenta: '',
        cell_clabe: '',
        cell_limite_credito: '',
        cell_credito_disponible: '',
        cell_credito_utilizado: '',
        cell_agente_ventas: '',
        array_cells: [],
        cell:[],
        //Ajustes extra paso 3
        extra: null,
        caracteristicas: [],
        lista_caracteristicas: [],
        colum_seleccionados: [],
        colum_no_seleccionados: [],
        checkbox_selected: [],
        caracteristicas_selected: [],
        select_caracteristicas: [],
    },
    watch: {
        num_steps:{
            handler: async function(val) {
                if (val == 4) {
                    this.mantener_configuracion();
                }
            },
            deep: true
        },
    },
    mounted: function () {

        let th = this;
        this.init();
        this.crear_dropzone();
    },
    methods: {
        //wizard
        init: async function () 
        {
            this._wizardEl = KTUtil.getById('kt_wizard');
            this._formEl = KTUtil.getById('kt_wizard_form');

            await this.init_wizard();
            await this.initValidation();
        },

        reset_wizard: function () 
        {
            // Reiniciar el wizard
            let th = this;
            if (this._wizard) {
                th._wizard.goTo(1); // Ir al paso 1 del wizard
                
                for (let validator of th._validations) {
                    validator.resetForm(); // Reiniciar la validación para todos los pasos
                }
            }
           
            // Reiniciar variables del wizard
            this.caracteristicas = [];
            this.colum_seleccionados = [];
            this.caracteristicas_selected = [];
            this.colum_no_seleccionados = [];
            this.checkbox_selected = [];
            this.cell = [];
            this.cell_cliente =  '';
            this.cell_clave =  '';
            this.cell_titular =  '';
            this.cell_rfc =  '';
            this.cell_id_externo =  '';
            this.cell_direccion =  '';
            this.cell_telefono1 =  '';
            this.cell_telefono2 =  '';
            this.cell_email =  '';
            this.cell_razon_social =  '';
            this.cell_banco =  '';
            this.cell_cuenta =  '';
            this.cell_clabe =  '';
            this.cell_limite_credito =  '';
            this.cell_credito_disponible =  '';
            this.cell_credito_utilizado =  '';
            this.cell_agente_ventas = '';
            this.array_cells = [];
            this.select_caracteristicas = [];
            this.check_categoria = false;
            this.categoria_elegida = '';
        },

        init_wizard : async function () 
        {
            let th = this;
            th._wizard = new KTWizard(this._wizardEl, {
                startStep: 1,
                clickableSteps: true
            });
    
            // Validación antes de pasar a la siguiente página
            th._wizard.on('beforeNext', function (wizard)
            {
                th._wizard.stop();
    
                var validator = th._validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status)
                { // validar el paso actual
                    if (status === 'Valid') {
                        th._wizard.goNext();
                        th.num_steps = wizard.getStep();
                    }
                    else
                        global_crear_swalfire_ejecutar_funcion_final("Para continuar, completa los campos requeridos.", "Por favor, inténtalo de nuevo.", "info", "Ok, entendido", KTUtil.scrollTop, null);
                });
            });
            // Evento de cambio de paso
            th._wizard.on('change', function (wizard) {
                th.num_steps = wizard.getStep(); // actualizar el número de paso
            });
        },

        initValidation : async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
    
            // Paso 1
            let _validations=[];
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                        dropzone : {
                            validators: {
                                notEmpty: {
                                    message: 'Archivo requerido'
                                },
                            }
                        },
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
    
            // Paso 2
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                        NOMBRE_CLIENTE: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el nombre del cliente'
                                }
                            }
                        },
                        CLAVE: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el clave del cliente'
                                }
                            }
                        },
                        TITULAR: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el titular de contacto'
                                }
                            }
                        },

                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            this._validations = _validations;
            
        },

        //Cargar archivo paso 1
        crear_dropzone: async function()
        {
            let th = this;
            Dropzone.autoDiscover = false;
            this.dropzone_excel = new Dropzone("#dropzone-excel-clientes",{
                url: "#",
                autoProcessQueue: true, 
                acceptedFiles: ".xlsx, .xls",
                maxFiles: 1,
                addRemoveLinks: true,
                dictRemoveFile: "Eliminar",
                dictInvalidFileType: "Tipo de archivo inválido",
                dictMaxFilesExceeded: "Solo se permite un archivo",
                dictCancelUpload: "Cancelar",
                dictCancelUploadConfirmation: "¿Estás seguro de que quieres cancelar esta carga?",
                dictFallbackMessage: "Tu navegador no soporta la carga de archivos mediante arrastrar y soltar.",
                dictFileTooBig: "El archivo es demasiado grande ({{filesize}}MiB). Tamaño máximo: {{maxFilesize}}MiB.",
            });

            //Evento para validar cuando el tipo de archivo no es el correcto
            this.dropzone_excel.on("error", function(file, errorMessage)
            {
                Vue.nextTick(() => {
                    th._validations[th.num_steps -1].updateFieldStatus("dropzone", "NotValidated"); // Actualizar el estado del campo para que se muestre el mensaje de error
                    th.dropzone_excel.disable(); // Deshabilitar el dropzone
                    toastr.error(errorMessage);
                    th.dropzone_excel.element.classList.add('dropzone-danger');
                });
            });

            //Evento para validar cuando el tipo de archivo esta cargando
            this.dropzone_excel.on("uploadprogress", function (file, progress, bytesSent) {
                th.progressWidth = progress; // Actualizar la propiedad progressWidth con el valor de progreso
            });

            // Evento validación de archivo correcto
            this.dropzone_excel.on("success", function(file)
            {
                Vue.nextTick(() => {
                    th._validations[th.num_steps -1].updateFieldStatus("dropzone", "Valid"); // Actualizar el estado del campo para que se muestre el mensaje de éxito
                });
                toastr.success("Archivo cargado correctamente");
                th.file_name = {name: file.name, status: file.status}; // Obtener el nombre del archivo cargado
                
                th.dropzone_excel.disable(); // Deshabilitar el dropzone
                th.dropzone_excel.element.classList.add('dropzone-success');
                th.dropzone_excel.element.classList.remove('dropzone-danger');

                var reader = new FileReader(); // Crear un objeto FileReader para leer el archivo
                reader.onload = function(e) {
                    var data = e.target.result;
                    var workbook = XLSX.read(data, {
                        type: 'binary'
                    });

                    
                    var firstSheetName = workbook.SheetNames[0]; // Obtener el nombre de la primera hoja del archivo
                    var worksheet = workbook.Sheets[firstSheetName];

                    var firstRowData = [];

                    var range = XLSX.utils.decode_range(worksheet['!ref']); // Obtener el rango de celdas del archivo

                    for (var col = range.s.c; col <= range.e.c; col++)
                    {// Recorrer las columnas del archivo
                        var cellAddress = XLSX.utils.encode_cell({ r: range.s.r, c: col });
                        var cellValue = worksheet[cellAddress] ? worksheet[cellAddress].v : null;

                        if(cellValue !== null && cellValue !== "")
                        {
                            firstRowData.push(cellValue);
                        }
                    }
                    th.colum_excel = firstRowData; // Guardar las columnas del archivo en la variable colum_excel
                    th.auto_relacion(); // Llamar al método para relacionar las columnas del archivo con las variables del sistema
                };
              
                reader.onerror = function(ex)
                {
                    global_crear_swalfire_redireccion_general(  'Error durante el proceso de carga/procesamiento del archivo',
                                                                'Este proceso ha fallado por una causa desconocida, te sugerimos revisar que tu archivo no sea corrupto y tenga las columnas necesarias. <br> Envía tu archivo y una captura de pantalla al correo de soporte para abrir una investigación',
                                                                'error', "OK", "./?view=kubotix_inventario-tabla-clientes"
                    );
                };
            
                reader.readAsBinaryString(file); // Leer el archivo como binario
            });
            //Evento para eliminar el archivo
            this.dropzone_excel.on("addedfile", function (file)
            {
                let removeButton = Dropzone.createElement('<button class="btn btn-danger btn-sm btn-block">Eliminar archivo</button>');
                let _this = this;
                removeButton.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    _this.removeFile(file);
                    th._validations[th.num_steps -1].resetField("dropzone", true);
                    th.dropzone_excel.enable();
                    th.colum_excel = [];
                    
                    // Actualizar la propiedad progressWidth con el valor de progreso
                    th.progressWidth = 0;
                      
                    // Remover la clase de error si existe
                    th.dropzone_excel.element.classList.remove('dropzone-success');
                    th.dropzone_excel.element.classList.remove('dropzone-danger');
                    th.dropzone_excel.element.classList.add('dropzone-primary');

                    th.reset_wizard();
                });
                file.previewElement.appendChild(removeButton);
            });
        },

        auto_relacion: async function() //Método para relacionar las columnas del archivo con las variables del sistema
        {
            // Definir las relaciones para cada variable
            const posibles_relaciones_variables = {
                cell_cliente: ['cliente' ,'clientes', 'nombre del cliente','nombre', 'nombres'],
                cell_clave: ['clave', 'clave de cliente'],
                cell_titular: ['titular', 'titular de contacto'],
                cell_rfc: ['rfc'],
                cell_id_externo: ['id_externo', 'id externo'],
                cell_direccion: ['direccion', 'dirección'],
                cell_telefono1: ['telefono_1', 'teléfono 1', 'télefono_1'],
                cell_telefono2: ['telefono_2','teléfono 2', 'télefono_2'],
                cell_email: ['email', 'correo'],
                cell_razon_social: ['razón social', 'razon_social'],
                cell_banco: ['banco'],
                cell_cuenta: ['no_cuenta', 'cuenta', 'numero de cuenta', 'número de cuenta'],
                cell_clabe: ['clabe_interbancaria', 'clabe interbancaria', 'clave_interbancaria', 'clave interbancaria' ],
                cell_limite_credito: ['limite_credito', 'limite del credito', 'límite del crédito'],
                cell_credito_disponible: ['credito_disponible', 'crédito disponible'],
                cell_credito_utilizado: ['credito_utilizado', 'crédito utilizado'],
                cell_agente_ventas: ['agente', 'vendedor', 'agente de ventas', 'agente de venta', 'email agente', 'email del agente'],
            };
              
            // Array con el orden personalizado de las relaciones
            const orden_relaciones =  Object.keys(posibles_relaciones_variables);
            
            // Objeto para almacenar las relaciones asignadas
            const relaciones_asignadas = {};
            
            // Bucle para buscar la relación más cercana para cada columna en el orden personalizado
            orden_relaciones.forEach((variable, index) => {
            
            this.colum_excel.forEach((columna) => {
                if (this[variable].trim() === '' && !relaciones_asignadas[variable]) {
                const relaciones = posibles_relaciones_variables[variable];
                if (relaciones.some((relacion) => columna.toUpperCase().includes(relacion.toUpperCase()))) {
                    this[variable] = columna;
                    this.agregar_select(index, columna);
                    relaciones_asignadas[variable] = true;
                }
                }
            });
              });
        },

        agregar_select: function(name, select)
        {
            this.cell[name] = select;
            //agregar al array de columnas seleccionadas la columna que se selecciono en el select 
            this.colum_seleccionados = [];
            this.cell.forEach(element => {
                if (element != '')
                    this.colum_seleccionados.push(element);
            });
            
            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => { 
                if (!this.colum_seleccionados.includes(element)) //si no se encuentra en el array de columnas seleccionadas agregarlo
                    this.colum_seleccionados.push(element);
            });

            this.caracteristicas_selected = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x)); //agregamos las columnas que no se han seleccionado en el checkbox
            this.caracteristicas_selected = this.caracteristicas_selected.concat(this.checkbox_selected);  //agregamos las columnas que se han seleccionado en el checkbox

            //Acomodar caracteristicas_selected en orden de columnas_excel
            this.caracteristicas_selected = this.colum_excel.filter(x => this.caracteristicas_selected.includes(x));

            //comparar cuales son las columnas que se no se han seleccionado y las agregamos al array de columnas no seleccionadas
            this.colum_no_seleccionados = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x));
        },

        //Configuración paso 2
        mantener_configuracion: function()
        {
            //guardar en un array las columnas que se seleccionaron en el select (paso 2)
            this.array_cells = [];

            if(this.cell_cliente.trim() != '')
                this.array_cells.push({VALOR: this.cell_cliente, TEXTO: 'NOMBRE'});
            
            if(this.cell_clave.trim() != '')
                this.array_cells.push({VALOR: this.cell_clave, TEXTO: 'CLAVE'});

            if(this.cell_titular.trim() != '')
                this.array_cells.push({VALOR: this.cell_titular, TEXTO: 'TITULAR'});

            if(this.cell_rfc.trim() != '')
                this.array_cells.push({VALOR: this.cell_rfc, TEXTO: 'RFC'});

            if(this.cell_id_externo.trim() != '')
                this.array_cells.push({VALOR: this.cell_id_externo, TEXTO: 'ID_EXTERNO'});

            if(this.cell_direccion.trim() != '')
                this.array_cells.push({VALOR: this.cell_direccion, TEXTO: 'DIRECCION'});

            if(this.cell_telefono1.trim() != '')
                this.array_cells.push({VALOR: this.cell_telefono1, TEXTO: 'TELEFONO_1'});

            if(this.cell_telefono2.trim() != '')
                this.array_cells.push({VALOR: this.cell_telefono2, TEXTO: 'TELEFONO_2'});

            if(this.cell_email.trim() != '')
                this.array_cells.push({VALOR: this.cell_email, TEXTO: 'EMAIL'});

            if(this.cell_razon_social.trim() != '')
                this.array_cells.push({VALOR: this.cell_razon_social, TEXTO: 'RAZON_SOCIAL'});

            if(this.cell_banco.trim() != '')
                this.array_cells.push({VALOR: this.cell_banco, TEXTO: 'BANCO'});

            if(this.cell_cuenta.trim() != '')
                this.array_cells.push({VALOR: this.cell_cuenta, TEXTO: 'NO_CUENTA'});

            if(this.cell_clabe.trim() != '')
                this.array_cells.push({VALOR: this.cell_clabe, TEXTO: 'CLABE_INTERBANCARIA'});

            if(this.cell_limite_credito.trim() != '')
                this.array_cells.push({VALOR: this.cell_limite_credito, TEXTO: 'LIMITE_CREDITO'});

            if(this.cell_credito_disponible.trim() != '')
                this.array_cells.push({VALOR: this.cell_credito_disponible, TEXTO: 'CREDITO_DISPONIBLE'});

            if(this.cell_credito_utilizado.trim() != '')
                this.array_cells.push({VALOR: this.cell_credito_utilizado, TEXTO: 'CREDITO_UTILIZADO'});

            if(this.cell_agente_ventas.trim() != '')
                this.array_cells.push({VALOR: this.cell_agente_ventas, TEXTO: 'AGENTE_VENTAS'});

        },

        agregar_info: async function()
        {
            let th = this;
            var reader = new FileReader();
            reader.onload = function(e) {
                var data = e.target.result;
                var workbook = XLSX.read(data, {
                    type: 'binary'
                });
                
                workbook.SheetNames.forEach(function(sheetName) {
                    var XL_row_object = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[sheetName]);
                    var columnas_necesarias = th.array_cells.map(cell => cell.VALOR);
                    var columnas_validadas = columnas_necesarias.every(function(columna) { //Validar si el excel tiene TODAS las columnas necesarias
                        return th.colum_excel.includes(columna);
                    });
                    if(columnas_validadas) //Se realiza el procesamiento de datos
                    {
                        var json_object = JSON.stringify(XL_row_object);
                        app.clientes_x_procesar = JSON.parse(json_object);
                        app.clientes_x_procesar = app.clientes_x_procesar.map(cliente => {
                            let p = {};
                            // Obtener las propiedades del cliente
                            th.array_cells.forEach(element => {
                                if(element.VALOR.trim() !== '')
                                {
                                    if(element.ID !== undefined)
                                    {
                                        if (!p.extra) {
                                            p.extra = {};
                                        }
                                        p.extra[element.TEXTO] = { ID: element.ID, VALOR: cliente[element.VALOR] };
                                    }
                                    else if(element.TEXTO == "NOMBRE CLIENTE")
                                    {
                                        if(cliente[element.VALOR] == undefined)
                                            p[element.TEXTO] = null;
                                        else
                                            p[element.TEXTO] = cliente[element.VALOR].toString();
                                    }
                                    else if(element.TEXTO == "CLAVE")
                                    {
                                        if(cliente[element.VALOR] == undefined)
                                            p[element.TEXTO] = null;
                                        else
                                            p[element.TEXTO] = cliente[element.VALOR].toString();

                                    }
                                    else if(element.TEXTO == "TITULAR"){
                                        if(cliente[element.VALOR] == undefined)
                                            p[element.TEXTO] = null;
                                        else
                                            p[element.TEXTO] = cliente[element.VALOR].toString();
                                    }
                                    else{
                                        p[element.TEXTO] = cliente[element.VALOR];
                                    }
                                }
                                else
                                {
                                    p[element.TEXTO] = null;
                                }
                            });
                            return p;
                        });


                        appSearch.btn_cargar_visible = false;
                        appSearch.btn_guardar_visible = true;
                        app.procesar_clientes();
                        $('#vue-modal-wizard').modal('hide');
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion('Error en archivo', 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong> NOMBRE CLIENTE</strong>, <strong>CLAVE</strong>, <strong>TITULAR</strong>', "error", "¡Entendido!")
                    }                
                });
            };
            reader.onerror = function(ex) {
                
            };
            reader.readAsBinaryString(this.dropzone_excel.files[0]);
        },
        
    },
});