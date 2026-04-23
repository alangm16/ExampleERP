axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: 0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
    },
    mounted: function () {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        
    },
    methods: {

        abrir_modal_wizard: function()
        {
            $("#modal-titulo").html('Carga de productos');
            global_mostrar_modal("vue-modal-wizard");
        },
        
        guardar: async function() {
            let th = this;
            let productos_registrar = [];
            let keys_productos = [
                { ORIGINAL: 'CODIGO', NUEVO: 'CODIGO_VENTA', DEFAULT: null },
                { ORIGINAL: 'ID_CLIENTE', NUEVO: 'ID_CLIENTE'},
                { ORIGINAL: 'NOMBRE_PRODUCTO', NUEVO: 'PRODUCTO', DEFAULT: null },
                { ORIGINAL: 'DESCRIPCION', NUEVO: 'DESCRIPCION', DEFAULT: '' },
                { ORIGINAL: 'CANTIDAD', NUEVO: 'CANTIDAD', DEFAULT: 1 },
                { ORIGINAL: 'MONTO', NUEVO: 'MONTO'},
                { ORIGINAL: 'STATUS', NUEVO: 'STATUS'},
                { ORIGINAL: 'COMENTARIOS', NUEVO: 'COMENTARIOS'},
                { ORIGINAL: 'USUARIO_EXTERNA', NUEVO: 'USUARIO_MOVIMIENTO', DEFAULT: '' },
                { ORIGINAL: 'FECHA', NUEVO: 'FECHA_MOVIMIENTO'},
            ];
        
            // Se limpia y prepara toda la data para enviar al servicio de guardado
            bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");
        
            productos_registrar = app.productos_cargar.map(producto => {
                let nuevo_producto = {};
                
                keys_productos.forEach(key => {
                    if (key.ORIGINAL === 'ID_CLIENTE') 
                    {
                        if (producto[key.ORIGINAL]) 
                        {
                            nuevo_producto[key.NUEVO] = producto[key.ORIGINAL];
                        }
                        else if (appModalCliente.info_cliente_resultados) 
                        {
                            nuevo_producto[key.NUEVO] = appModalCliente.info_cliente_resultados.ID;
                        }
                        else
                        {
                            nuevo_producto[key.NUEVO] = key.DEFAULT;
                        }
                    }
                    else {
                        nuevo_producto[key.NUEVO] = producto[key.ORIGINAL] ?? key.DEFAULT;
                    }
                });
                nuevo_producto.EXTRAS = {};
                if (producto.extra) {
                    for (let prop in producto.extra) {
                        //Mientras tenga VALOR Y ID definido, se agrega al objeto
                        if(producto.extra[prop].VALOR && producto.extra[prop].ID)
                            nuevo_producto.EXTRAS[prop] = producto.extra[prop];
                        
                    }
                }

                nuevo_producto.USUARIO_MOVIMIENTO = producto.USUARIO;
                nuevo_producto.FECHA_MOVIMIENTO = producto.FECHA;

                return nuevo_producto;
            });
        
            let data = {
                VENTAS_REGISTRO: productos_registrar
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/carga_masiva/', data);
            global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-externas");
            desbloquear_elemento('body');
        },

        cancelar: function() //Limpia todo para reempezar el proceso sin recargar la página
        {
            this.total_de_resultados = 0;
            this.btn_cargar_visible = true;
            this.btn_guardar_visible = false;
            this.btn_guardar_enabled = false;
            app.productos_x_procesar = [];
            app.productos_en_lista = [];
            app.productos_cargar = [];
            app.productos_registrar_categoria = [];
            
            appModalWizard.resetWizard();
            //Reiniciar el dropzone
            appModalWizard.dropzone_excel.removeAllFiles();
            appModalWizard.dropzone_excel.enable();
            appModalWizard.progressWidth = 0;
            appModalWizard.file_name = '';
            appModalWizard.num_steps = 1;
            appSearch.proveedor = '';
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        productos_x_procesar:[],
        productos_en_lista: [],
        productos_cargar:[],

        TITULOS_ETIQUETAS_TEXTOS: {} //Variable para textos personalizados
    },

    watch:
    {
        productos_cargar: {
            handler: function(productos) {
                appSearch.total_de_resultados = productos.length;
            },
            deep: true
        },
    },

    mounted: async function(){
        await this.get_titulos_etiquetas_textos();
    },

    methods: {
        get_titulos_etiquetas_textos: async function()
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/ventas/etiquetas_ventas/');
                if (response.data.response === 'success') 
                {
                    if(response.data.data &&  Object.keys(response.data.data).length)
                    {
                        let var_general_etiquetas = response.data.data.VNT_GRL_TEXTOS_VENTAS_EXTERNAS;
                        var_general_etiquetas = (var_general_etiquetas.find(element => element.VISTA === "kubotix_ventas-carga-ventas-externas")).APPS_VUE;

                        this.TITULOS_ETIQUETAS_TEXTOS = ( var_general_etiquetas.find(element => element.NOMBRE_APP === "app") ).ETIQUETAS_TEXTOS;
                        appModalWizard.TITULOS_ETIQUETAS_TEXTOS = ( var_general_etiquetas.find(element => element.NOMBRE_APP === "appModalWizard") ).ETIQUETAS_TEXTOS;

                    }
                    
                    /*if(!this.TITULOS_ETIQUETAS_TEXTOS || !appModalWizard.TITULOS_ETIQUETAS_TEXTOS) //Descomentar bloque solo si se requiere validar la existencia de datos
                    {
                        global_crear_swalfire_redireccion_general("¡Error inesperado!", "No se pudieron obtener algunos datos de configuración de la página" + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK', "./?view=kubotix_ventas-reportes-ventas-externas");
                    }*/
                }
                else 
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-reportes-ventas-externas");
                }
            }
            catch (error) 
            {
                global_crear_swalfire_redireccion_general("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK', "./?view=kubotix_ventas-reportes-ventas-externas");
            }
        },
        modal_capturar_codigo: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalCodigo.limpiar_modal();
            appModalCodigo.index_producto = _index_producto;
            appModalCodigo.index_incidencia = _index_incidencia;
            appModalCodigo.producto = _producto;
            global_mostrar_modal("vue-modal-capturar-codigo");
        },

        fix_codigo: function(_index_producto, _index_incidencia, _sku) //Método para arreglar la incidencia del codigo
        {
            apms = appModalCodigo;
            this.productos_en_lista[apms.index_producto].INCIDENCIAS[apms.index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms.index_producto].INCIDENCIAS[apms.index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms.index_producto].CODIGO = _sku;
            this.redefinir_filas();
            global_esconder_modal("vue-modal-capturar-codigo");
        },

        modal_capturar_monto: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalMonto.limpiar_modal();
            appModalMonto.index_producto = _index_producto;
            appModalMonto.index_incidencia = _index_incidencia;
            appModalMonto.producto = _producto;
            global_mostrar_modal("vue-modal-capturar-monto");
        },

        fix_monto: function(_index_producto, _index_incidencia, _monto) //Método para arreglar la incidencia del monto
        {
            apmm = appModalMonto;
            this.productos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].RESUELTO = true;
            this.productos_en_lista[apmm.index_producto].MONTO = _monto;
            this.redefinir_filas();
            global_esconder_modal("vue-modal-capturar-monto");
        },

        modal_capturar_cantidad: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalCantidad.limpiar_modal();
            appModalCantidad.index_producto = _index_producto;
            appModalCantidad.index_incidencia = _index_incidencia;
            appModalCantidad.producto = _producto;
            global_mostrar_modal("vue-modal-capturar-cantidad");
        },

        fix_cantidad: function(_index_producto, _index_incidencia, _cantidad) //Método para arreglar la incidencia de cantidad
        {
            apmc = appModalCantidad;
            this.productos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            this.productos_en_lista[apmc.index_producto].CANTIDAD = _cantidad;
            this.redefinir_filas();
            global_esconder_modal("vue-modal-capturar-cantidad");
        },

        modal_capturar_cliente: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalCliente.limpiar_modal();
            appModalCliente.index_producto = _index_producto;
            appModalCliente.index_incidencia = _index_incidencia;
            appModalCliente.producto = _producto;
            global_mostrar_modal("vue-modal-capturar-cliente");
            Vue.nextTick(() => {
                if (appModalCliente.producto.INCIDENCIAS[appModalCliente.index_incidencia].CODIGO === 4)
                {
                    appModalCliente.opcionCliente = "Buscar";
                    $("#buscar_cliente").click();
                }
                else if (appModalCliente.producto.INCIDENCIAS[appModalCliente.index_incidencia].CODIGO === 5)
                {
                    appModalCliente.usuario.nombre = appModalCliente.producto.CLIENTE;
                    appModalCliente.usuario.telefono1 = appModalCliente.producto.TELEFONO_CLIENTE;
                    appModalCliente.usuario.email = appModalCliente.producto.CORREO_CLIENTE;
                    appModalCliente.opcionCliente = "Registrar";
                    $("#registrar_cliente").click();
                }
            });
        },

        fix_cliente: async function(_index_producto, _index_incidencia, _info_cliente, _id_cliente) //Método para arreglar la incidencia de cliente
        {
            apmc = appModalCliente;
            let producto = this.productos_en_lista[apmc.index_producto]; 
            producto.INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            producto.INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            producto.CLIENTE = _info_cliente.NOMBRE;
            producto.TELEFONO_CLIENTE = _info_cliente.TELEFONO_1;
            producto.CORREO_CLIENTE = _info_cliente.EMAIL;
            producto.ID_CLIENTE =_id_cliente;
            
            /*Esta condición se usa para cuando hay más de una venta con el mismo código y no se encontró un cliente, 
            para después de corregir la incidencia ese cliente se agrege a las demás ventas automáticamente
            */
            if(producto.CODIGO && producto.CODIGO.trim() !== "" && producto.CODIGO !== "undefined" && producto.CODIGO !== "null")
            {
                let ventas_mismo_codigo = this.productos_en_lista.filter(v => v.CODIGO === producto.CODIGO && v !== producto);
                ventas_mismo_codigo.forEach(venta => 
                {
                    venta.CLIENTE = apmc.usuario.nombre;
                    venta.TELEFONO_CLIENTE = _info_cliente.TELEFONO_1;
                    venta.CORREO_CLIENTE = _info_cliente.EMAIL;
    
                    venta.ID_CLIENTE = apmc.info_cliente_resultados.ID;
    
    
                    let incidencia_cliente_no_registrado = venta.INCIDENCIAS.find(incidencia => incidencia.CODIGO === 5);
                    if (incidencia_cliente_no_registrado)
                    {
                        incidencia_cliente_no_registrado.CLASS = "fixed-row";
                        incidencia_cliente_no_registrado.RESUELTO = true;
                        incidencia_cliente_no_registrado.CODIGO = 1;
                    }

                    let incidencia_cliente_no_encontrado = venta.INCIDENCIAS.find(incidencia => incidencia.CODIGO === 4);
                    if (incidencia_cliente_no_encontrado)
                    {
                        incidencia_cliente_no_encontrado.CLASS = "fixed-row";
                        incidencia_cliente_no_encontrado.RESUELTO = true;
                        incidencia_cliente_no_encontrado.CODIGO = 1;
                    }
                });
            }

            await this.redefinir_filas();
            global_esconder_modal("vue-modal-capturar-cliente");
        },

        descartar_registro: function(_index_producto) //Método para arreglar problemas de registro por omisión
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS = this.productos_en_lista[_index_producto].INCIDENCIAS.map((incidencia) => {
                return {
                    ...incidencia,
                    CLASS: 'fixed-row',
                    RESUELTO: true,
                    CODIGO: 0,
                };
            });
            this.productos_en_lista[_index_producto].RESUELTO = true;
            this.redefinir_filas();
        },

        redefinir_filas: async function() //Método que nos permite redefinir el status de todos las incidencias y registros de todo el archivo.
        {
            this.productos_cargar = [];
            let todo_ok = true;
        
            for(let producto of this.productos_en_lista) 
            {
                if(producto.INCIDENCIA_GENERAL !== "success-row" && producto.INCIDENCIA_GENERAL !== "discarded-row") 
                {
                    let incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "danger-row");
                    
                    if(!incidencia)
                    {
                        incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "warning-row");
                        
                        if(!incidencia)
                        {
                            producto.RESUELTO = true;
                            incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "fixed-row");
                        }
                        else
                        {
                            incidencia = { CLASS: 'danger-row' };
                        }
                    }
                    producto.INCIDENCIA_GENERAL = incidencia.CLASS;
                }
        
                let resuelto = true;
                for (let i = 0; i < producto.INCIDENCIAS.length; i++) 
                {
                    resuelto &= producto.INCIDENCIAS[i].RESUELTO;
                }
        
                if (resuelto) 
                {
                    producto.RESUELTO = true;
                    let prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 0);
                    if (!prod) 
                    {
                        this.productos_cargar.push(producto);
                    }
                }
        
                todo_ok &= producto.RESUELTO;
            }
            appSearch.btn_guardar_enabled = todo_ok;
        },

        procesar_productos: async function() //Método inicial de procesamiento de los registros del EXCEL
        {
                // Códigos de incidencia
                const CODIGO_INCIDENCIA = {
                    TODO_BIEN: 1,
                    CODIGO_VACIO: 2,
                    MONTO_NO_ENCONTRADO: 3,
                    CLIENTE_NO_ENCONTRADO: 4,
                    CLIENTE_NO_REGISTRADO: 5,
                    CANTIDAD_VACIA: 6,
                    VENTA_DUPLICADA: 7
                };
            
                bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");
            
                for(let producto of this.productos_x_procesar) 
                {
                    let productoProcesado = { ...producto };
                    let response;
            
                    productoProcesado.RESUELTO = false;
                    productoProcesado.INCIDENCIAS = [];
            
                    if(!productoProcesado.CODIGO || productoProcesado.CODIGO.trim() === "" || productoProcesado.CODIGO === "undefined") 
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CODIGO_VACIO, CLASS: "danger-row", MENSAJE: "Código no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_codigo, TEXTO_ITEM: "Ingresar codigo" });
                    }
                    
                    if(!productoProcesado.CANTIDAD || productoProcesado.CANTIDAD === "undefined" || productoProcesado.CANTIDAD <= 0)  
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CANTIDAD_VACIA, CLASS: "danger-row", MENSAJE: "Cantidad vacía o incorrecta", RESUELTO: false, EVENTO: this.modal_capturar_cantidad, TEXTO_ITEM: "Ingresar cantidad" });
                        productoProcesado.CANTIDAD = 0;
                    }

                    if(!productoProcesado.MONTO || productoProcesado.MONTO === "undefined" || productoProcesado.MONTO <= 0) 
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.MONTO_NO_ENCONTRADO, CLASS: "danger-row", MENSAJE: "Monto no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_monto, TEXTO_ITEM: "Ingresar monto" });
                        productoProcesado.MONTO = 0;
                    }

                    function campo_vacio(value) 
                    {
                        return !value || value.trim() === "" || value === "undefined";
                    }
                    
                    if(campo_vacio(productoProcesado.CLIENTE) || ( campo_vacio(productoProcesado.TELEFONO_CLIENTE) && campo_vacio(productoProcesado.CORREO_CLIENTE) ) ) 
                    {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_NO_ENCONTRADO, CLASS: "danger-row", MENSAJE: "Cliente no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_cliente, TEXTO_ITEM: "Ingresar cliente" });
                    }

                    else if(productoProcesado.CLIENTE && ( productoProcesado.TELEFONO_CLIENTE || productoProcesado.CORREO_CLIENTE )) 
                    {
                        const url = new URL(GLOBAL_APISERVER + "/private/kubotix/ventas/ventas_externas/cliente_by_nombre/");
                        url.searchParams.append("nombre_cliente", encodeURIComponent(productoProcesado.CLIENTE.trim()));
                        url.searchParams.append("telefono_cliente", encodeURIComponent(productoProcesado.TELEFONO_CLIENTE? productoProcesado.TELEFONO_CLIENTE.trim() :null));
                        url.searchParams.append("correo_cliente", encodeURIComponent(productoProcesado.CORREO_CLIENTE? productoProcesado.CORREO_CLIENTE.trim() : null));

                        response = await axios.get(url);
                        response = response.data;

                        if(response.response === "success" && response.data.ID)
                        {
                            productoProcesado.ID_CLIENTE = response.data.ID;
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "success-row", MENSAJE: "El cliente se procesó correctamente y podrá ser guardado", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                        }
                        else if(response.response === "success" && !response.data)
                        {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_NO_REGISTRADO, CLASS: "danger-row", MENSAJE: "Este cliente no esta registrado", RESUELTO: false, EVENTO: this.modal_capturar_cliente, TEXTO_ITEM: "Registrar cliente" });
                        }
                    }

                    // Validación dinámica de las propiedades en el objeto 'extra'
                    if(productoProcesado.extra) 
                    {
                        for(let prop in productoProcesado.extra) 
                        {                            
                            if(!productoProcesado.extra[prop].VALOR) 
                            {
                                productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "discarded-row", MENSAJE: `No existe el campo '${prop}', pero podrá ser guardado`, RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                            }
                        }
                    }
            
                    if (productoProcesado.CODIGO) 
                    {
                        response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/ventas_externas/get_venta_externa/?codigo_venta=' + productoProcesado.CODIGO.trim());
                        response = response.data;
            
                        if(response.response === "success")
                        {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.VENTA_DUPLICADA, CLASS: "discarded-row", MENSAJE: "Esta venta ya existe", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                        }
                        else
                        {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "success-row", MENSAJE: "Se procesó correctamente y podrá ser guardado", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                        }
                    }

                    
                    if (productoProcesado.INCIDENCIAS.length >= 1) // si existe alguna incidencias de ventas duplicadas se descartan
                    {
                        let incidencia_duplicada = productoProcesado.INCIDENCIAS.find(incidencia => incidencia.CODIGO === CODIGO_INCIDENCIA.VENTA_DUPLICADA);
                        if (incidencia_duplicada)
                        {
                            productoProcesado.RESUELTO = true;
                            productoProcesado.INCIDENCIAS = productoProcesado.INCIDENCIAS.map((incidencia) => {
                                return {
                                    ...incidencia,
                                    CLASS: 'fixed-row',
                                    RESUELTO: true,
                                    CODIGO: 0,
                                };
                            });
                            
                        }
                    }
                    else if(productoProcesado.INCIDENCIAS.length === 1 && (productoProcesado.INCIDENCIAS[0].CLASS === "success-row" || productoProcesado.INCIDENCIAS[0].CLASS === "discarded-row")) 
                    {
                        productoProcesado.RESUELTO = true;
                        if(productoProcesado.INCIDENCIAS[0].CLASS === "success-row") 
                        {
                            this.productos_cargar.push(productoProcesado);
                        }
                    }
            
                    productoProcesado.INCIDENCIA_GENERAL = productoProcesado.INCIDENCIAS[0].CLASS;
                    this.productos_en_lista.push(productoProcesado);
                }
                this.redefinir_filas();
                desbloquear_elemento('body');
        },
    },
});

var appModalWizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        TITULOS_ETIQUETAS_TEXTOS: {}, //Variable para textos personalizados

        //wizard
        wizard: null,
        validaciones: [],
        num_steps: 1,
        //Cargar archivo paso 1
        progressWidth: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        //Configuración paso 2
        cell_producto: '',
        cell_cantidad: '',
        cell_codigo: '',
        cell_desc: '',
        cell_monto: '',
        cell_usuario: '',
        cell_cliente: '',
        cell_telefono_cliente: '',
        cell_correo_cliente: '',
        cell_status: '',
        cell_fecha: '',
        cell_status: '',
        cell_comentarios: '',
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
                if (val == 3){
                    this.mantener_configuracion();
                }
                else if(val == 4){
                    this.caracteristicas.forEach(element => {
                        this.array_cells.push({ID: element.rec.ID, TEXTO: element.rec.CARACTERISTICA , VALOR: element.name });
                    });
                }
            },
            deep: true
        },
    },
    mounted: function () {
        let th = this;
        this.init();
        this.crear_dropzone();
        this.get_all_caracteristicas();
    },
    methods: {
        get_all_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_caracteristicas/vetnas_externas/');
            this.lista_caracteristicas = response.data.data;
        },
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
            // Reiniciar el wizard
            let th = this;
            if(this.wizard)
            {
                th.wizard.goTo(1); 
                
                for (let validator of th.validaciones) {
                    validator.resetForm(); 
                }
            }

            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => { 
                this.validaciones[2].removeField(element.replace(' ','_'));
            });

            // Reiniciar variables del wizard
            this.caracteristicas = [];
            this.colum_seleccionados = [];
            this.caracteristicas_selected = [];
            this.colum_no_seleccionados = [];
            this.checkbox_selected = [];
            this.cell = [];
            this.cell_producto = '';
            this.cell_codigo = '';
            this.cell_cantidad = '';
            this.cell_desc = '';
            this.cell_monto = '';
            this.cell_usuario = '';
            this.cell_cliente = '',
            this.cell_telefono_cliente = '',
            this.cell_correo_cliente = '',
            this.cell_telefono_cliente = '',
            this.cell_correo_cliente = '',
            this.cell_status = '',
            this.cell_fecha = '',
            this.cell_status = '',
            this.cell_comentarios = '',
            this.array_cells = [];
            this.select_caracteristicas = [];
            this.colum_excel = [];
        },

        initWizard : async function () 
        {
            let th = this;

            th.wizard = new KTWizard(this._wizardEl, {
                startStep: 1, 
                clickableSteps: true 
            });
    
            th.wizard.on('beforeNext', function (wizard) {
                // No avanzar al siguiente paso si el formulario actual contiene errores
                th.wizard.stop();
    
                // Validar el formulario
                var validator = th.validaciones[wizard.getStep() - 1]; 
                validator.validate().then(function (status) { 
                    if(status === 'Valid')
                    {
                        th.wizard.goNext();
                        th.num_steps = wizard.getStep(); 
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion("Para continuar, completa los campos requeridos.", "Por favor, inténtalo de nuevo.", "info", "Ok, entendido");
                    }
                });
            });

            th.wizard.on('change', function (wizard) {
                th.num_steps = wizard.getStep(); // actualizar el número de paso
            });
        },

        initValidation : async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            // Paso 1
            let validaciones = [];
            validaciones.push(FormValidation.formValidation(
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
            validaciones.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                        NOMBRE_PRODUCTO: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el nombre del producto'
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
            // Paso 3
            validaciones.push(FormValidation.formValidation(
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
            
            this.validaciones = validaciones;
            
        },

        //Cargar archivo paso 1
        crear_dropzone: async function()
        {
            //Crear dropzone
            let th = this;
            Dropzone.autoDiscover = false;
            this.dropzone_excel = new Dropzone("#dropzone-excel-ventas2",{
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

            this.dropzone_excel.on("error", function(file, errorMessage)
            {
                Vue.nextTick(() => {
                    th.validaciones[th.num_steps -1].updateFieldStatus("dropzone", "NotValidated");
                    th.dropzone_excel.disable();
                    toastr.error(errorMessage);
                    th.dropzone_excel.element.classList.add('dropzone-danger');
                });
            });

            this.dropzone_excel.on("uploadprogress", function (file, progress, bytesSent) {
                th.progressWidth = progress; 
            });

            this.dropzone_excel.on("success", function(file)
            {
                Vue.nextTick(() => {
                    th.validaciones[th.num_steps -1].updateFieldStatus("dropzone", "Valid"); 
                });
                toastr.success("Archivo cargado correctamente");
                th.file_name = {name: file.name, status: file.status}; 
                
                    th.dropzone_excel.disable(); 
                    th.dropzone_excel.element.classList.add('dropzone-success');
                    th.dropzone_excel.element.classList.remove('dropzone-danger');

                    var reader = new FileReader(); 
                    reader.onload = function(e) {
                    var data = e.target.result;
                    var workbook = XLSX.read(data, {
                        type: 'binary'
                    });

                    
                    var firstSheetName = workbook.SheetNames[0]; 
                    var worksheet = workbook.Sheets[firstSheetName];

                    var firstRowData = [];

                    var range = XLSX.utils.decode_range(worksheet['!ref']);

                    for (var col = range.s.c; col <= range.e.c; col++) {
                        var cellAddress = XLSX.utils.encode_cell({ r: range.s.r, c: col });
                        var cellValue = worksheet[cellAddress] ? worksheet[cellAddress].v : null;

                        if (cellValue !== null && cellValue !== "") {
                        firstRowData.push(cellValue);
                        }
                    }

                    th.colum_excel = firstRowData; 
                    th.auto_relacion(); 
                };
                reader.onerror = function(ex)
                {
                    Swal.fire({
                    title: 'Error durante el proceso de carga/procesamiento del archivo',
                    html: 'Este proceso ha fallado por una causa desconocida, te sugerimos revisar que tu archivo no sea corrupto y tenga las columnas necesarias. <br> Envía tu archivo y una captura de pantalla al correo de soporte para abrir una investigación',
                    icon: 'error',
                    onClose: function() {
                            window.location.href = "./?view=kubotix_inventario-tabla-productos";
                            window.history.pushState(null, null, "./");
                        }
                    });
                };
            
                reader.readAsBinaryString(file);
            });

            this.dropzone_excel.on("addedfile", function (file) {
                let removeButton = Dropzone.createElement('<button class="btn btn-danger btn-sm btn-block">Eliminar archivo</button>');
                let _this = this;
                removeButton.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    _this.removeFile(file);
                    th.validaciones[th.num_steps -1].resetField("dropzone", true);
                    th.dropzone_excel.enable();
                    th.colum_excel = [];
                    th.progressWidth = 0;
                    th.dropzone_excel.element.classList.remove('dropzone-success');
                    th.dropzone_excel.element.classList.remove('dropzone-danger');
                    th.dropzone_excel.element.classList.add('dropzone-primary');

                    th.resetWizard();
                });
                file.previewElement.appendChild(removeButton);
            });
        },

        auto_relacion: async function() //Método para relacionar las columnas del archivo con las variables del sistema
        {
            const relacionesVariables = {
                cell_codigo: ['Número de la reserva', 'codigo venta', 'codigo', 'codigo_venta'],
                cell_producto: ['Número de habitación', 'producto' ,'productos', 'nombre del producto', 'habitacion', 'titulos'],
                cell_cliente: ['Nombre', 'cliente', 'nombre_cliente', 'nombre del cliente'],
                cell_telefono_cliente: ['Teléfono', 'telefono', 'telefono_cliente', 'telefono del cliente'],
                cell_correo_cliente: ['correo', 'correo_cliente', 'correo del cliente'],
                cell_status: ['status', 'estado', 'estatus'],
                cell_cantidad: ['cantidad'],
                cell_desc: ['Fecha de la reserva', 'descripción', 'descrip'],
                cell_monto: ['monto', 'credito', 'debito', 'tarjeta', 'total_credito', 'total_debito'],
                cell_usuario: ['responsable', 'usuario'],
                cell_fecha: ['FECHA FORMATEADA', 'FECHA_FORMATEADA', 'fecha formateada', 'fecha',  'fecha de movimiento', 'fecha_movimiento'],
            };
                const ordenRelaciones =  Object.keys(relacionesVariables);
                const relacionesAsignadas = {};

                ordenRelaciones.forEach((variable, index) => {
                    this.colum_excel.forEach((columna) => {
                        if (this[variable].trim() === '' && !relacionesAsignadas[variable]) 
                        {
                            const relaciones = relacionesVariables[variable];
                            if (relaciones.some((relacion) => columna.toUpperCase().includes(relacion.toUpperCase())))
                            {
                                this[variable] = columna;
                                this.agregar_select(index, columna);
                                relacionesAsignadas[variable] = true;
                            }
                        }
                    });
                });

        },

        agregar_select: function(name,select)
        {
            this.cell[name] = select;
            this.colum_seleccionados = [];
            this.cell.forEach(element => {
                if (element != '')
                    this.colum_seleccionados.push(element);
            });
            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => { 
                if (!this.colum_seleccionados.includes(element)) 
                    this.colum_seleccionados.push(element);
            });

            this.caracteristicas_selected = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x)); 
            this.caracteristicas_selected = this.caracteristicas_selected.concat(this.checkbox_selected); 

            this.caracteristicas_selected = this.colum_excel.filter(x => this.caracteristicas_selected.includes(x));

            this.colum_no_seleccionados = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x));
        },

        //Configuración paso 2
        mantener_configuracion: function()
        {
            //guardar en un array las columnas que se seleccionaron en el select (paso 2)
            this.array_cells = [];
            if(this.cell_producto.trim() != '')
                this.array_cells.push({VALOR: this.cell_producto, TEXTO: 'NOMBRE_PRODUCTO', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_nombre_producto??'NOMBRE_PRODUCTO'});

            if(this.cell_cliente.trim() != '')
                this.array_cells.push({VALOR: this.cell_cliente, TEXTO: 'CLIENTE', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_cliente??'CLIENTE'});

            if(this.cell_telefono_cliente.trim() != '')
                this.array_cells.push({VALOR: this.cell_telefono_cliente, TEXTO: 'TELEFONO_CLIENTE', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_telefono_cliente??'TELEFONO_CLIENTE'});

            if(this.cell_correo_cliente.trim() != '')
                this.array_cells.push({VALOR: this.cell_correo_cliente, TEXTO: 'CORREO_CLIENTE', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_correo_cliente??'CORREO_CLIENTE'});

            if(this.cell_status.trim() != '')
                this.array_cells.push({VALOR: this.cell_status, TEXTO: 'STATUS', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_status??'STATUS'});
            
            if(this.cell_cantidad.trim() != '')
                this.array_cells.push({VALOR: this.cell_cantidad, TEXTO: 'CANTIDAD', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_cantidad??'CANTIDAD'});

            if(this.cell_codigo.trim() != '')
                this.array_cells.push({VALOR: this.cell_codigo, TEXTO: 'CODIGO', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_codigo??'CODIGO'});

            if(this.cell_desc.trim() != '')
                this.array_cells.push({VALOR: this.cell_desc, TEXTO: 'DESCRIPCION', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_descripcion??'DESCRIPCION'});

            if(this.cell_monto.trim() != '')
                this.array_cells.push({VALOR: this.cell_monto, TEXTO: 'MONTO', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_monto??'MONTO'});

            if(this.cell_usuario.trim() != '')
                this.array_cells.push({VALOR: this.cell_usuario, TEXTO: 'USUARIO', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_usuario??'USUARIO'});

            if(this.cell_fecha.trim() != '')
                this.array_cells.push({VALOR: this.cell_fecha, TEXTO: 'FECHA', ETIQUETA: this.TITULOS_ETIQUETAS_TEXTOS.etiqueta_resumen_fecha_movimiento??'FECHA'});
            
        },

        //Ajustes extra paso 3
        agregar_caracteristica: async function(colum) 
        {
            let th = this;
            
            const index = this.caracteristicas.findIndex(carac => carac.name === colum);
            
            if (index === -1) 
            {
                this.caracteristicas.push({ name: colum, rec: '' });
                Vue.nextTick(() => {

                    const stepValidation = th.validaciones[this.num_steps - 1];

                    stepValidation.addField(colum.replace(' ','_'), {
                        validators: {
                            notEmpty: {
                            message: 'El campo ' + colum + ' es requerido'
                            }
                        }
                    });
                });
            } 
            else 
            {
                this.caracteristicas.splice(index, 1);
                this.validaciones[this.num_steps -1].removeField(colum.replace(' ','_'));
                this.select_caracteristicas.splice(index, 1);
            }

            const index2 = this.colum_seleccionados.findIndex(carac => carac === colum);
            
            if(index2 === -1) 
            {
                this.colum_seleccionados.push(colum);
            } 
            else 
            {
                this.colum_seleccionados.splice(index2, 1);
            }
        },

        select_carac: function() 
        {
            this.select_caracteristicas = this.caracteristicas.map(c => c.rec.CARACTERISTICA);
        },

        convertir_fecha(_fecha_string)
        {
            let regex_yyyy_mm_dd = /^\d{4}-\d{2}-\d{2}$/;
            if(!regex_yyyy_mm_dd.test(_fecha_string))
            {
                let fecha_obj = new Date();
                return `${fecha_obj.getFullYear()}-${('0' + (fecha_obj.getMonth() + 1)).slice(-2)}-${('0' + fecha_obj.getDate()).slice(-2)}`;
            }
            else
            {
                return _fecha_string;
            }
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
                    var columnas_validadas = columnas_necesarias.every(function(columna){
                        return th.colum_excel.includes(columna);
                    });
                    if(columnas_validadas)
                    {
                        var json_object = JSON.stringify(XL_row_object);
                        app.productos_x_procesar = JSON.parse(json_object);
                        app.productos_x_procesar = app.productos_x_procesar.map(producto => {
                            let p = {};
                            // Obtener las propiedades del producto
                            th.array_cells.forEach(element => {
                                if (element.VALOR.trim() !== '')
                                {
                                    if (element.ID !== undefined) 
                                    {
                                        if (!p.extra) {
                                            p.extra = {};
                                        }
                                        p.extra[element.TEXTO] = { ID: element.ID, VALOR: producto[element.VALOR] };
                                    }
                                    else if(producto[element.VALOR] == undefined)
                                        p[element.TEXTO] = null;
                                    else if(element.TEXTO === 'FECHA')
                                        p[element.TEXTO] = th.convertir_fecha(producto[element.VALOR]);
                                    else
                                        p[element.TEXTO] = producto[element.VALOR].toString();
                                }
                                else
                                {
                                    p[element.TEXTO] = null;
                                }
                            });

                            p.COMENTARIOS = producto.COMENTARIOS;
                            return p;
                        });

                        appSearch.btn_cargar_visible = false;
                        appSearch.btn_guardar_visible = true;
                        app.procesar_productos();
                        global_esconder_modal("vue-modal-wizard");
                    }
                    else
                    {
                        Swal.fire({
                            title: 'Error en archivo',
                            html: 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong> NOMBRE PRODUCTO</strong>, <strong>CODIGO</strong>, <strong>CANTIDAD</strong>, <strong> MONTO </strong>',
                            icon: 'error',
                        });
                    }                
                });
                };
                reader.onerror = function(ex) {
                    
                };
                reader.readAsBinaryString(this.dropzone_excel.files[0]);
        },
    },
});

var appModalCodigo = new Vue({
    el: '#vue-modal-capturar-codigo',
    data: {
        sku:'',
        index_producto:'',
        index_incidencia: '',
        producto: ''
    },

    mounted: function () {
    },

    methods: {
        limpiar_modal: function()
        {
            this.sku = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.producto = ''
        },

        elegir_codigo: function()
        {
            if(this.sku == '' || this.sku == null)
                return toastr.warning("Debes ingresar un códigos de venta válido");
            app.fix_codigo(this.index_producto, this.index_incidencia, this.sku);
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalMonto = new Vue({
    el: '#vue-modal-capturar-monto',
    data: {
        monto:'',
        index_producto:'',
        index_incidencia: '',
        producto: ''
    },

    mounted: function () {
    },

    methods: {
        limpiar_modal: function()
        {
            this.monto = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.producto = ''
        },

        elegir_monto: function()
        {
            if(this.monto == '' || this.monto == null || parseFloat(this.monto) <= 0)
                return toastr.warning("Debes ingresar un monto válido");
            app.fix_monto(this.index_producto, this.index_incidencia, this.monto);
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalCantidad = new Vue({
    el: '#vue-modal-capturar-cantidad',
    data: {
        cantidad:'',
        index_producto:'',
        index_incidencia: '',
        producto: ''
    },

    mounted: function () {
    },

    methods: {
        limpiar_modal: function()
        {
            this.cantidad = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.producto = ''
        },

        elegir_cantidad: function()
        {
            if(this.cantidad == '' || this.cantidad == null || parseInt(this.cantidad) <= 0)
                return toastr.warning("Debes ingresar una cantidad válida");
            app.fix_cantidad(this.index_producto, this.index_incidencia, this.cantidad);
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalCliente = new Vue({
    el: '#vue-modal-capturar-cliente',
    data: {
        cliente:'',
        index_producto:'',
        index_incidencia: '',
        producto: '',
        info_cliente: '',
        id_usuario: '',
        info_cliente_resultados: null,
        usuario: {
            nombre: '',
            rfc: '',
            direccion: '',
            telefono1: '',
            telefono2: '',
            email: '',
            razon_social: '',
            banco: '',
            no_cuenta: '',
            clabe: '',
            titular: '',
        },
    },

    mounted: function () {
    },

    methods: {
        limpiar_modal: function()
        {
            this.cliente = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.producto = ''
            this.reinciar_app_cliente();
        },

        elegir_cliente: function() 
        {
            if(!this.info_cliente_resultados || this.id_usuario == '')
                return toastr.warning("Debes seleccionar un cliente");

            var cliente_seleccionado = this.info_cliente_resultados;
            this.usuario.nombre = cliente_seleccionado.NOMBRE;
            app.fix_cliente(this.index_producto, this.index_incidencia, cliente_seleccionado, this.id_usuario);
            this.reinciar_app_cliente();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
        seleccionar_cliente: async function(_id_cliente)
        {            
            this.id_usuario = _id_cliente;
            return toastr.success("Cliente seleccionado");
        },
        buscar_clientes: async function() 
        {
            if(!this.info_cliente)
                return toastr.warning("Ingrese un cliente a buscar");

            let coincidencia_cliente =  encodeURIComponent(this.info_cliente)
            const url = new URL(GLOBAL_APISERVER + "/private/kubotix/ventas/buscar/clientes/ventas_externas/");
            url.searchParams.append("b", coincidencia_cliente);
            let response = await axios.get(url);
            if(response.data.response == "success")
            {                                                
                this.info_cliente_resultados = response.data.data;                                                
            }    
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                this.info_cliente_resultados = null;
                this.id_usuario = '';
            }            
        },
        reinciar_app_cliente: function()
        {
            this.limpiar_busqueda();
            this.limpiar_registro();
        },
        limpiar_busqueda: function(){
            this.info_cliente = '';
            this.info_cliente_resultados = null;
            this.id_usuario = '';
        },

        opcionClientes: function(opcion){
            this.opcionCliente = opcion;
        },

        registrarUsuario: async function()
        {
            if(this.opcionCliente =="Buscar")
            {
                if(this.id_usuario == '')
                    return toastr.warning("Debes seleccionar un cliente");
            }
            else if(this.opcionCliente =="Registrar")
            {
                if(this.usuario.nombre == '')
                    return toastr.warning("Debes agregar un nombre");

                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/registrar/cliente/', this.usuario);
                response = response.data;
                if(response.response == "success")
                {
                    toastr.success(response.message);
                    this.id_usuario = response.data.ID;
                    this.info_cliente_resultados = response.data;
                    
                    let producto = app.productos_en_lista[this.index_producto];
                    producto.INCIDENCIAS[this.index_incidencia].CLASS = "fixed-row";
                    producto.INCIDENCIAS[this.index_incidencia].RESUELTO = true;
                    producto.INCIDENCIAS[this.index_incidencia].CODIGO = 1;
                    producto.CLIENTE = this.info_cliente_resultados.NOMBRE;
                    producto.TELEFONO_CLIENTE = this.info_cliente_resultados.TELEFONO_1;
                    producto.CORREO_CLIENTE = this.info_cliente_resultados.EMAIL;
                    producto.ID_CLIENTE = this.id_usuario;
                    if(producto.CODIGO != '' && producto.CODIGO != null)
                    {
                        app.productos_en_lista.forEach(v => { //asignar el cliente a los productos con el mismo codigo
                            if (v.CODIGO === producto.CODIGO) 
                            {
                                v.CLIENTE = this.info_cliente_resultados.NOMBRE;
                                v.TELEFONO_CLIENTE = this.info_cliente_resultados.TELEFONO_1;
                                v.CORREO_CLIENTE = this.info_cliente_resultados.EMAIL;
                                v.ID_CLIENTE = this.id_usuario;
                                
                                let incidencia_cliente_no_registrado = v.INCIDENCIAS.find(incidencia => incidencia.CODIGO === 5);
                                if (incidencia_cliente_no_registrado) 
                                {
                                    incidencia_cliente_no_registrado.CLASS = "fixed-row";
                                    incidencia_cliente_no_registrado.RESUELTO = true;
                                }
                            }

                            if(this.info_cliente_resultados.NOMBRE == v.CLIENTE)
                            {
                                v.CLIENTE = this.info_cliente_resultados.NOMBRE;
                                v.TELEFONO_CLIENTE = this.info_cliente_resultados.TELEFONO_1;
                                v.CORREO_CLIENTE = this.info_cliente_resultados.EMAIL;
                                v.ID_CLIENTE = this.id_usuario;
                                let incidencia_cliente_no_registrado = v.INCIDENCIAS.find(incidencia => incidencia.CODIGO === 5);
                                if (incidencia_cliente_no_registrado) 
                                {
                                    incidencia_cliente_no_registrado.CLASS = "fixed-row";
                                    incidencia_cliente_no_registrado.RESUELTO = true;
                                }
                            }
                        });
                    }
                    await app.redefinir_filas();
                    this.limpiar_registro();
                    this.limpiar_busqueda();
                    global_esconder_modal("vue-modal-capturar-cliente");
                }
                else
                {
                    toastr.error(response.message);
                }
            }
        },

        limpiar_registro: function()
        {
            this.usuario = {
                nombre: '',
                telefono1: '',
                email: '',
            }
        },

        comprobar_correo: function (event) 
        {
            const permitidos = ['@', '.', '_', '-', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;
        
            if (!permitidos.includes(presionado) && !event.ctrlKey && !/[a-zA-Z0-9@._-]/.test(event.key)) {
                event.preventDefault();
            }
        },

        comprobar_telefono: function (event) 
        {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },
    }
});