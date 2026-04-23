axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        total_de_resultados: 0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
        productos_preparados: [],
        enviar:
        {}
    },
    mounted: function() {},
    methods:
    {
        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },

        guardar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");
            // this.productos_preparados = Array.from(app.productos_en_lista).filter(producto => !producto.DESCARTADO);
            const productos_a_guardar = app.productos_registrar_categoria.map(producto =>
            {
                return {
                    ID_PRODUCTO: producto.ID_PRODUCTO,
                    ID_CLIENTE: producto.ID_CLIENTE,
                    PRECIO_NUEVO: producto.PRECIO_NUEVO,
                    
                };
            });
            try
            {
                // Llamada a la API de actualizar existencias (ya guarda en la bitácora)
                const response = await axios.post( `${GLOBAL_APISERVER}/private/nodum/inventario/productos/carga_masiva/precios_por_cliente/`, productos_a_guardar );

                if(response.data.response === "success")
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "Aceptar", './?view=nodum_clientes-clientes')
                }
                else
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar")
                }
            }
            catch(error)
            {
                console.error("Error al guardar existencias:", error);
                toastr.error("Ocurrió un error al actualizar las existencias.");
            }

            desbloquear_elemento('body');
        },

        cancelar: function() //Limpia todo para reempezar el proceso sin recargar la página
        {
            //Reiniciar el dropzone
            appmodalwizard.dropzone_excel.removeAllFiles();
            appmodalwizard.dropzone_excel.enable();
            appmodalwizard.progressWidth = 0;
            appmodalwizard.file_name = '';
            appmodalwizard.num_steps = 1;
            appmodalwizard.colum_excel = [];
            this.total_de_resultados = 0;
            this.btn_cargar_visible = true;
            this.btn_guardar_visible = false;
            this.btn_guardar_enabled = false;
            app.productos_x_procesar = [];
            app.productos_en_lista = [];
            app.productos_cargar = [];
            app.productos_registrar_categoria = [];
            appmodalwizard.resetWizard();
        },
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        productos_x_procesar: [],
        productos_en_lista: [],
        productos_cargar: [],
        productos_registrar_categoria: [],
    },
    watch:
    {
        productos_registrar_categoria:
        {
            handler: function(_productos)
            {
                appSearch.total_de_resultados = _productos.length;
            },
            deep: true
        },
    },
    mounted: function()
    {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods:
    {
        fix_producto_existente: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].RESUELTO = true;
            this.redefinir_filas();
        },

        modal_capturar_nombre_cliente: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalcliente.limpiar_modal();
            appModalcliente._index_producto = _index_producto;
            appModalcliente._index_incidencia = _index_incidencia;
            appModalcliente._producto = _producto;
            appModalcliente.nombre_cliente = _producto.NOMBRE_CLIENTE || '';
            appModalcliente.clave_cliente_select = _producto.CLAVE_CLIENTE || '';
            appModalcliente.id_cliente = _producto.ID_CLIENTE || '';
            this.redefinir_filas();
            $("#vue-modal-capturar-cliente").modal('show');
        },

        fix_modal_capturar_nombre_cliente: async function(_nombre_almacen, _clave_almacen, _id_cliente, _index_producto, _index_incidencia, _producto)
        {
            let apms = appModalcliente;

            if(!apms.nombre_cliente.trim())
            {
                toastr.error("El nombre cliente no puede estar vacío.");
                return;
            }

            if(apms._index_producto === undefined || apms._index_producto === null || apms._index_incidencia === undefined || apms._index_incidencia === null)
            {
                toastr.error("No se puede identificar el índice del producto.");
                return;
            }

            this.productos_en_lista[apms._index_producto].NOMBRE_CLIENTE = apms.nombre_cliente;
            this.productos_en_lista[apms._index_producto].CLIENTE = apms.clave_cliente_select;
            this.productos_en_lista[apms._index_producto].ID_CLIENTE = apms.id_cliente;
            this.productos_en_lista[apms._index_producto].EXISTENCIAS = null;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_x_procesar[apms._index_producto].CLIENTE = apms.clave_cliente_select;
            this.productos_x_procesar[apms._index_producto].ID_CLIENTE = apms.id_cliente;

            let id_producto = this.productos_en_lista[apms._index_producto].ID_PRODUCTO;
            let id_cliente = apms.id_cliente;

            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto/precio_por_cliente/?id_producto=' + id_producto + '&id_cliente=' + id_cliente);
            this.productos_en_lista[apms._index_producto].PRECIO_ACTUAL = response.data.data.PRECIO_PERSONALIZADO; 
            
            await this.procesar_producto(apms._index_producto);
            this.redefinir_filas();

            $("#ue-modal-capturar-cliente").modal('hide');
            toastr.success("Nombre del cliente y clave actualizados con éxito.");
        },

        modal_capturar_sku: async function (_index_producto, _index_incidencia, _producto)
        {
            appModalSku.limpiar_modal();
            appModalSku._index_producto = _index_producto;
            appModalSku._index_incidencia = _index_incidencia;
            appModalSku._producto = _producto;
            this.redefinir_filas();
            $("#vue-modal-capturar-sku").modal('show');
        },

        fix_sku: async function (_sku, _nombre_producto, _index_producto, _index_incidencia, _producto)
        {
            let ams = appModalSku;

            if(!ams.sku.trim())
            {
                toastr.error("Debes seleccionar un SKU válido.");
                return;
            }

            if(ams._index_producto === undefined || ams._index_producto === null || ams._index_incidencia === undefined || ams._index_incidencia === null)
            {
                toastr.error("No se puede identificar el índice del producto o incidencia.");
                return;
            }

            this.productos_en_lista[ams._index_producto].SKU = ams.sku;
            this.productos_en_lista[ams._index_producto].ID_PRODUCTO = ams.id_producto;
            this.productos_en_lista[ams._index_producto].NOMBRE_PRODUCTO = ams.nombre_producto;
            this.productos_en_lista[ams._index_producto].INCIDENCIAS[ams._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[ams._index_producto].INCIDENCIAS[ams._index_incidencia].RESUELTO = true;
            this.productos_x_procesar[ams._index_producto].SKU = ams.sku;
            this.productos_x_procesar[ams._index_producto].ID_PRODUCTO = ams.id_producto;

            this.procesar_producto(ams._index_producto);
            this.redefinir_filas();

            $("#vue-modal-capturar-sku").modal('hide');
            toastr.success("SKU capturado con éxito.");
        },

        descartar_registro: function (_index_producto)
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS = this.productos_en_lista[_index_producto].INCIDENCIAS.map((incidencia) => ({
                ...incidencia,
                CLASS: 'fixed-row',
                RESUELTO: true,
                CODIGO: 0,
                DESCARTADO: true,
            }));

            this.productos_en_lista[_index_producto].RESUELTO = true;
            this.productos_en_lista[_index_producto].DESCARTADO = true;
            toastr.warning("El registro ha sido descartado.");
            this.redefinir_filas();
        },

        calcularDiferencia: function (existencias_actuales, cambio_deseado) {
            if (cambio_deseado === null || cambio_deseado === undefined || cambio_deseado === '' || existencias_actuales === '' || existencias_actuales===undefined || existencias_actuales===null || cambio_deseado < 0) {
                return '-';
            }
            let resultado = cambio_deseado - existencias_actuales;

            if (resultado === 0)
            {
                return '-';
            }
            return resultado
        },

        redefinir_filas: function()
        {
            this.productos_cargar = [];
            this.productos_registrar_categoria = [];
            let todo_ok = true;

            for(let producto of this.productos_en_lista)
            {
                if(producto.INCIDENCIA_GENERAL !== "success-row" && producto.INCIDENCIA_GENERAL !== "discarded-row")
                {
                    let incidencia = producto.INCIDENCIAS.find(i => i.CLASS === "danger-row");

                    if(!incidencia)
                    {
                        incidencia = producto.INCIDENCIAS.find(i => i.CLASS === "warning-row");
                        if(!incidencia)
                        {
                            incidencia = producto.INCIDENCIAS.find(i => i.CLASS === "fixed-row");
                        }
                        else
                        {
                            incidencia = { CLASS: "danger-row" };
                        }
                    }
                    producto.INCIDENCIA_GENERAL = incidencia.CLASS;
                }

                let resuelto = producto.INCIDENCIAS.every(i => i.RESUELTO);

                producto.RESUELTO = resuelto;

                if(resuelto)
                {
                    let incidenciaCategoria = producto.INCIDENCIAS.find(i => i.CODIGO === 4 || i.CODIGO === 6);
                    if(incidenciaCategoria)
                    {
                        this.productos_registrar_categoria.push(producto);
                    }
                    else
                    {
                        let incidenciaCargar = producto.INCIDENCIAS.find(i => i.CODIGO === 0);
                        if(!incidenciaCargar)
                        {
                            this.productos_cargar.push(producto);
                        }
                    }
                }
                else
                {
                    todo_ok = false;
                }
            }

            appSearch.btn_guardar_enabled = todo_ok;
        },

        procesar_productos: async function()
        {
            const CODIGO_INCIDENCIA = {
                                        TODO_BIEN: 1,
                                        SKU_VACIO: 2,
                                        PRECIO_DESEADO_VACIO: 3,
                                        PRODUCTO_EXISTE: 4,
                                        PRODUCTO_NO_EXISTE: 5,
                                        CLIENTE_EXISTE: 6,
                                        CLIENTE_NO_EXISTE: 7,
            };

            const CLASES_PRIORIDAD = {
                                        "danger-row": 4,
                                        "warning-row": 3,
                                        "fixed-row": 2,
                                        "discarded-row": 1,
                                        "success-row": 0
                                    };

            bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");
            for (let producto of this.productos_x_procesar)
            {
                let index_producto = this.productos_x_procesar.indexOf(producto);
                let sku_existe = true;
                let cliente_existe = true;
                let productoProcesado = { ...producto };

                let response;
                productoProcesado.RESUELTO = false;
                productoProcesado.INCIDENCIAS = [];
                let id_producto, id_cliente;

                // Validar SKU
                if(!productoProcesado.SKU || productoProcesado.SKU === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.SKU_VACIO, CLASS: "danger-row", MENSAJE: "Falta SKU", RESUELTO: false, EVENTO: this.modal_capturar_sku, TEXTO_ITEM: "Capturar SKU"});
                }

                if(!productoProcesado.CLIENTE || productoProcesado.CLIENTE === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_NO_EXISTE, CLASS: "danger-row", MENSAJE: "Falta el cliente a agregar", RESUELTO: false, EVENTO: this.modal_capturar_nombre_cliente, TEXTO_ITEM: "Capturar cliente deseado" });
                    productoProcesado.NOMBRE_CLIENTE = null;
                    productoProcesado.ID_CLIENTE = null;
                    productoProcesado.PRECIO_ACTUAL = null;

                }
                
                if(!productoProcesado.PRECIO_NUEVO || productoProcesado.PRECIO_NUEVO === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRECIO_DESEADO_VACIO, CLASS: "danger-row", MENSAJE: "Falta el precio a agregar", RESUELTO: false, EVENTO: this.modal_capturar_cambio_deseado, TEXTO_ITEM: "Capturar precio deseado" });
                }

                // Validar SKU en el sistema
                if (productoProcesado.SKU)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_sku/?sku=' + productoProcesado.SKU.trim());
                    response = response.data;
                    if (response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_EXISTE, CLASS: "discarded-row", MENSAJE: "Producto cargado correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                        id_producto = response.data.ID;
                        productoProcesado.ID_PRODUCTO = response.data.ID;
                        productoProcesado.NOMBRE_PRODUCTO = response.data.NOMBRE_PRODUCTO;
                    }
                    else
                    {
                        // sku no existe, entonces false para descartar el registro
                        sku_existe = false;
                    }

                }

                // un if para validar si ya hay una incidencia de falta almacen para saltarnos el sigueinte if
                if(!productoProcesado.INCIDENCIAS.find(i => i.CODIGO === CODIGO_INCIDENCIA.CLIENTE_NO_EXISTE))
                {
                    if (productoProcesado.CLIENTE)
                    {
                        let cliente = typeof productoProcesado.CLIENTE === "string" ? productoProcesado.CLIENTE.trim() : String(productoProcesado.CLIENTE).trim();

                        response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/cliente_by_clave/?clave=' + cliente);

                        if(response.data.response === "success" && response.data.data)
                        {
                            id_cliente = response.data.data.ID;
                            productoProcesado.CLIENTE = response.data.data.CLAVE;
                            productoProcesado.NOMBRE_CLIENTE = response.data.data.NOMBRE;
                            productoProcesado.ID_CLIENTE = response.data.data.ID;

                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CLIENTE_EXISTE, CLASS: "discarded-row", MENSAJE: "cliente cargado correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });

                            response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto/precio_por_cliente/?id_producto=' + id_producto + '&id_cliente=' + id_cliente);
                            const producto_cliente = response.data;

                            if(producto_cliente.response && producto_cliente.data && producto_cliente.data.ID)
                                productoProcesado.PRECIO_ACTUAL = producto_cliente.data.PRECIO_PERSONALIZADO;
                            else
                                productoProcesado.PRECIO_ACTUAL = 0;
                        }
                        else
                        {
                            cliente_existe = false;
                        }
                    }
                }

                

                // Agregar el producto procesado a la lista
                let producto_agregar = productoProcesado;
                this.productos_en_lista.push(producto_agregar);

                if(!sku_existe)
                {
                    toastr.warning("El SKU no existe, se descartará el registro.");
                    productoProcesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                        CLASS: "danger-row",
                        MENSAJE: "El SKU no existe. Por favor, selecciona un SKU válido.",
                        RESUELTO: false,
                        EVENTO: this.modal_capturar_sku,
                        TEXTO_ITEM: "Seleccionar SKU"
                    });
                    this.redefinir_filas();
                }

                if(!cliente_existe)
                {
                    productoProcesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.CLIENTE_NO_EXISTE,
                        CLASS: "danger-row",
                        MENSAJE: "El cliente no existe. Por favor, selecciona un cliente válido.",
                        RESUELTO: false,
                        EVENTO: this.modal_capturar_nombre_cliente,
                        TEXTO_ITEM: "Seleccionar cliente"
                    });
                    this.redefinir_filas();
                }

                // Determinar la incidencia general más crítica
                let incidenciaGeneral = "success-row";
                for(let incidencia of productoProcesado.INCIDENCIAS)
                {
                    if(CLASES_PRIORIDAD[incidencia.CLASS] > CLASES_PRIORIDAD[incidenciaGeneral])
                    {
                        incidenciaGeneral = incidencia.CLASS;
                    }
                }
                

                productoProcesado.INCIDENCIA_GENERAL = incidenciaGeneral;
            }
            this.redefinir_filas();
            desbloquear_elemento('body');
        },

        procesar_producto: async function(index_producto)
        {
            const CODIGO_INCIDENCIA = {
                                        TODO_BIEN: 1,
                                        SKU_VACIO: 2,
                                        PRECIO_DESEADO_VACIO: 3,
                                        PRODUCTO_EXISTE: 4,
                                        PRODUCTO_NO_EXISTE: 5,
                                        CLIENTE_EXISTE: 6,
                                        CLIENTE_NO_EXISTE: 7,
                                        PRECIO_DESEADO_EXISTE: 8,
                                        PRECIO_DESEADO_NO_EXISTE: 9,
                                    };

            try
            {
                if(index_producto === undefined || index_producto === null)
                {
                    toastr.error("Índice de producto no proporcionado.");
                    return;
                }

                let productoProcesado = this.productos_x_procesar[index_producto];

                if(!productoProcesado)
                {
                    toastr.error("Producto no encontrado en la lista para procesar.");
                    return;
                }

                let response;
                let sku_existe = true;

                productoProcesado.RESUELTO = false;
                productoProcesado.INCIDENCIAS = [];

                // Validar SKU
                if(!productoProcesado.SKU || productoProcesado.SKU.trim() === "")
                {
                    productoProcesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.SKU_VACIO,
                        CLASS: "danger-row",
                        MENSAJE: "Falta SKU",
                        RESUELTO: false,
                        EVENTO: this.modal_capturar_sku,
                        TEXTO_ITEM: "Capturar SKU"
                    });
                }
                else
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_sku/?sku=' + productoProcesado.SKU.trim());
                    response = response.data;

                    if(response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.PRODUCTO_EXISTE,
                            CLASS: "discarded-row",
                            MENSAJE: "Producto cargado correctamente",
                            RESUELTO: true,
                            EVENTO: null,
                            TEXTO_ITEM: "No hay acciones para realizar"
                        });

                        id_producto = response.data.ID;
                        productoProcesado.NOMBRE_PRODUCTO = response.data.NOMBRE_PRODUCTO;
                    }
                    else
                    {
                        sku_existe = false;
                    }
                }

                this.productos_en_lista = this.productos_en_lista.filter((producto, index) =>
                {
                    if(index === index_producto)
                    {
                        this.redefinir_filas();
                    }
                    return true;
                });

                this.productos_x_procesar[index_producto] = { ...productoProcesado };
                this.redefinir_filas();
                toastr.success("Producto procesado con éxito.");
            }
            catch(error)
            {
                console.error("Error al procesar producto:", error);
                toastr.error("Ocurrió un error al procesar el producto.");
            }
        },
    },
});

//Si se usa
var appModalSku = new Vue(
{
    el: '#vue-modal-capturar-sku',
    vuetify: new Vuetify(),
    data:
    {
        sku: '',
        nombre_producto: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_productos: [],
        id_producto: '',
    },
    mounted: function()
    {
        this.obtener_productos();
    },
    methods:
    {
        obtener_productos: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/all_productos/`);
                this.todos_productos = response.data.data;
            }
            catch(error)
            {
                console.error("Error al obtener los productos:", error);
            }
        },

        obtener_nombre_producto: function()
        {
            if(this.sku.trim() === '')
            {
                this.nombre_producto = '';
                return;
            }

            let producto = this.todos_productos.find((p) => p.SKU === this.sku);

            if(producto)
            {
                this.nombre_producto = producto.NOMBRE_PRODUCTO;
                this.id_producto = producto.ID;
            }
            else
            {
                this.nombre_producto = '';
            }
        },

        limpiar_modal: function()
        {
            this.sku = '';
            this.nombre_producto = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },

        elegir_sku: function()
        {
            if(this.sku.trim() === '')
            {
                return toastr.error("Debes seleccionar un SKU válido.");
            }

            if(this._index_producto === '' || this._index_incidencia === '')
            {
                return toastr.error("No se pueden identificar los índices del producto o incidencia.");
            }

            if(typeof app !== 'undefined' && typeof app.fix_sku === 'function')
            {
                app.fix_sku(this.sku, this.nombre_producto, this._index_producto, this._index_incidencia, this._producto);
            }
            else
            {
                toastr.error("No se pudo procesar la actualización.");
            }

            this.limpiar_modal();
            $("#vue-modal-capturar-sku").modal('hide');
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
            this.limpiar_modal();
        }
    }
});

// Para capturar el cliente
var appModalcliente = new Vue({
    el: '#vue-modal-capturar-cliente',
    vuetify: new Vuetify(),
    data:
    {
        _index_producto: null,
        _index_incidencia: "",
        _producto: null,
        nombre_cliente: '',
        id_cliente: '',
        clave_cliente_select: '',
        todos_clientes: [],
    },
    mounted: async function()
    {
        await this.obtener_cliente();
    },
    methods:
    {
        obtener_cliente: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/clientes/all_clientes/`);
                this.todos_clientes = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener los clientes:", error);
                toastr.error("Hubo un problema al cargar los clientes.");
            }
        },

        limpiar_modal: function()
        {
            this._index_producto = null;
            this._index_incidencia = "";
            this._producto = null;
            this.nombre_cliente = '';
            this.clave_cliente_select = '';
            this.id_cliente = '';
        },

        capturar_nombre_cliente: function()
        {
            if(this.clave_cliente_select.trim() === '')
            {
                this.nombre_cliente = '';
                return;
            }

            const cliente = this.todos_clientes.find(cliente => cliente.CLAVE === this.clave_cliente_select);

            if(cliente)
            {
                this.nombre_cliente = cliente.NOMBRE;
                this.id_cliente = cliente.ID;
            }
            else
            {
                this.nombre_cliente = '';
            }
        },

        elegir_nombre_cliente: async function()
        {
            if(this.nombre_cliente.trim() === '')
            {
                toastr.error("Debes seleccionar un cliente válido.");
                return;
            }

            if(typeof app !== 'undefined' && typeof app.fix_modal_capturar_nombre_cliente === 'function')
            {
                await app.fix_modal_capturar_nombre_cliente(this.nombre_cliente, this.clave_cliente_select, this.id_cliente, this._index_producto, this._index_incidencia, this._producto);
            }
            else
            {
                toastr.error("No se pudo procesar la selección del almacén.");
            }

            this.limpiar_modal();
            $("#vue-modal-capturar-cliente").modal('hide');
        },

        cerrar_modal: function()
        {
            toastr.warning("No se realizó ninguna acción.");
            this.limpiar_modal();
        },
    },
});

appmodalwizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        //wizard
        _wizard: null,
        _validations: [],
        num_steps: 1,
        //Cargar archivo paso 1
        progressWidth: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        check_categoria: false,
        //Configuración paso 2
        cell_cliente: '',
        cell_sku: '',
        cell_precio_nuevo: '',
        array_cells: [],
        cell:[],
        //Ajustes extra paso 3
        extra: null,

        colum_seleccionados: [],
        colum_no_seleccionados: [],
        checkbox_selected: [],
    },
    watch: {
        num_steps:{
            handler: async function(val) {
                if (val == 3) {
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
        //$('#vue-modal-wizard').on('hidden.bs.modal', this.resetWizard);
    },
    methods: {
        //wizard
        init: async function ()
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); // elemento del wizard
            this._formEl = KTUtil.getById('kt_wizard_form'); // formulario del wizard

            await this.initWizard(); // Inicializar el wizard
            await this.initValidation(); // Inicializar las reglas de validación del formulario
        },
        resetWizard: function ()
        {
            // Reiniciar el wizard
            let th = this;
            if (this._wizard) {
                th._wizard.goTo(1); // Ir al paso 1 del wizard

                for (let validator of th._validations) {
                    validator.resetForm(); // Reiniciar la validación para todos los pasos
                }
            }
            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => { // Eliminar validaciones de campos dinámicos de caracteristicas checkbox (paso 3)
                this._validations[2].removeField(element.replace(' ','_'));
            });
            // Reiniciar variables del wizard
            this.colum_seleccionados = [];
            this.colum_no_seleccionados = [];
            this.cell = [];
            this.cell_cliente = '';
            this.cell_sku = '';
            this.cell_precio_nuevo = '';
            this.array_cells = [];
        },
        initWizard : async function ()
        {
            let th = this;
            // Inicializar el formulario del wizard
            th._wizard = new KTWizard(this._wizardEl, {
                startStep: 1, // número del paso activo inicial
                clickableSteps: true // permitir hacer clic en los pasos
            });

            // Validación antes de pasar a la siguiente página
            th._wizard.on('beforeNext', function (wizard) {
                // No avanzar al siguiente paso si el formulario actual contiene errores
                th._wizard.stop();

                // Validar el formulario
                var validator = th._validations[wizard.getStep() - 1]; // obtener el validador para el paso actual
                validator.validate().then(function (status) { // validar el paso actual
                    if (status === 'Valid') {
                        th._wizard.goNext(); // avanzar al siguiente paso
                        th.num_steps = wizard.getStep(); // actualizar el número de paso
                    } else {
                        Swal.fire({
                            title: "Para continuar, completa los campos requeridos.",
                            text: "Por favor, inténtalo de nuevo.",
                            icon: "info",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, entendido",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light"
                            }
                        }).then(function () {
                            KTUtil.scrollTop();
                        });
                    }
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
                        NOMBRE_PRODUCTO: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar la clave del almacen'
                                }
                            }
                        },
                        SKU: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el SKU del producto'
                                }
                            }
                        },
                        CAMBIO_DESEADO: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el CAMBIO DESEADO del producto'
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
            //Crear dropzone
            let th = this;
            Dropzone.autoDiscover = false;
            this.dropzone_excel = new Dropzone("#dropzone-excel-productos2",{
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

                    for (var col = range.s.c; col <= range.e.c; col++) {// Recorrer las columnas del archivo
                        var cellAddress = XLSX.utils.encode_cell({ r: range.s.r, c: col });
                        var cellValue = worksheet[cellAddress] ? worksheet[cellAddress].v : null;

                        if (cellValue !== null && cellValue !== "") {
                        firstRowData.push(cellValue);
                        }
                    }
                    th.colum_excel = firstRowData; // Guardar las columnas del archivo en la variable colum_excel
                    th.auto_relacion(); // Llamar al método para relacionar las columnas del archivo con las variables del sistema
                };

                reader.onerror = function(ex) { //Si surge algún error durante la lectura del reader
                    Swal.fire({
                        title: 'Error durante el proceso de carga/procesamiento del archivo',
                        html: 'Este proceso ha fallado por una causa desconocida, te sugerimos revisar que tu archivo no sea corrupto y tenga las columnas necesarias. <br> Envía tu archivo y una captura de pantalla al correo de soporte para abrir una investigación',
                        icon: 'error',
                        onClose: function() {
                            window.location.href = "./?view=nodum_inventario-movimientos&menu=nodum_inventario-movimientos";
                            window.history.pushState(null, null, "./");
                        }
                    });
                };

                reader.readAsBinaryString(file); // Leer el archivo como binario
            });
            //Evento para eliminar el archivo
            this.dropzone_excel.on("addedfile", function (file) {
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

                    th.resetWizard();
                });
                file.previewElement.appendChild(removeButton);
            });
        },
        auto_relacion: async function() //Método para relacionar las columnas del archivo con las variables del sistema
        {
            // Definir las relaciones para cada variable
            const relacionesVariables = {
                cell_sku: ['sku', 'código de producto', 'código'],
                cell_cliente: ['clave', 'cliente', 'nombre del cliente'],
                cell_precio_nuevo: ['precio de venta', 'precio nuevo', 'precio'],
            };

              // Array con el orden personalizado de las relaciones
            const ordenRelaciones =  Object.keys(relacionesVariables);

              // Objeto para almacenar las relaciones asignadas
            const relacionesAsignadas = {};

            // Bucle para buscar la relación más cercana para cada columna en el orden personalizado
            ordenRelaciones.forEach((variable, index) => {

                this.colum_excel.forEach((columna) => {
                    if (this[variable].trim() === '' && !relacionesAsignadas[variable]) {
                    const relaciones = relacionesVariables[variable];
                    if (relaciones.some((relacion) => columna.toUpperCase().includes(relacion.toUpperCase()))) {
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
            //agregar al array de columnas seleccionadas la columna que se selecciono en el select
            this.colum_seleccionados = [];
            this.cell.forEach(element => {
                if (element != '')
                    this.colum_seleccionados.push(element);
            });
            //  agregar al array de columnas seleccionadas las columnas que no se han seleccionado en el checkbox
            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => {
                if (!this.colum_seleccionados.includes(element)) //si no se encuentra en el array de columnas seleccionadas agregarlo
                    this.colum_seleccionados.push(element);
            });

            //comparar cuales son las columnas que se no se han seleccionado y las agregamos al array de columnas no seleccionadas
            this.colum_no_seleccionados = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x));
        },
        //Configuración paso 2
        mantener_configuracion: function()
        {
            //guardar en un array las columnas que se seleccionaron en el select (paso 2)
            this.array_cells = [];
            
            if(this.cell_sku.trim() != '')
                this.array_cells.push({VALOR: this.cell_sku, TEXTO: 'SKU'});

            if(this.cell_cliente.trim() != '')
                this.array_cells.push({VALOR: this.cell_cliente, TEXTO: 'CLIENTE'});

            if(this.cell_precio_nuevo.trim() != '')
                this.array_cells.push({VALOR: this.cell_precio_nuevo, TEXTO: 'PRECIO_NUEVO'});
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
                            app.productos_x_procesar = JSON.parse(json_object);
                            app.productos_x_procesar = app.productos_x_procesar.map(producto => {
                                let p = {};
                                // Obtener las propiedades del producto
                                th.array_cells.forEach(element => {
                                    if (element.VALOR.trim() !== '') {
                                        if (element.ID !== undefined)
                                        {
                                            if (!p.extra)
                                            {
                                                p.extra = {};
                                            }
                                            p.extra[element.TEXTO] = { ID: element.ID, VALOR: producto[element.VALOR] };
                                        }
                                        else if(element.TEXTO == "SKU")
                                        {
                                            if(producto[element.VALOR] == undefined)
                                                p[element.TEXTO] = null;
                                            else
                                                p[element.TEXTO] = producto[element.VALOR].toString();
                                        }
                                        else
                                        {
                                            p[element.TEXTO] = producto[element.VALOR];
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
                            app.procesar_productos();
                            $('#vue-modal-wizard').modal('hide');
                        }
                        else
                        {
                            Swal.fire({
                                title: 'Error en archivo',
                                html: 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong> CLAVE DEL ALMACEN</strong>, <strong>SKU</strong>, <strong>EXISTENCIAS</strong>',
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


