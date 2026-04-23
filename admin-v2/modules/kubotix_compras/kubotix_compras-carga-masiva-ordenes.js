axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados:0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
        id_proveedor: '',
        id_orden: "",
        codigo_orden: "",
        nombre_proveedor: "",
        nombre_almacen: "",
    },
    mounted: function () {
        this.get_detalle_orden_entrada();
    },    
    methods: {
        get_detalle_orden_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/?id_orden=' + global_id_orden_entrada);
            if(response.data.response == "success")
            {
                response = response.data.data;                

                if(response.DETALLE_CARGADO != 0)
                {
                    global_crear_swalfire_redireccion_general(
                                                                "¡Ya se ha cargado el detalle de esta orden!",
                                                                "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.",
                                                                "error",
                                                                "OK",
                                                                "./?view=kubotix_compras-ordenes-entrada-mercancia&menu=kubotix_compras-ordenes-entrada-mercancia"
                                                            );
                }
                else
                {                    
                    this.id_orden = response.ID;
                    this.codigo_orden = response.CODIGO;
                    this.nombre_proveedor = response.PROVEEDOR;
                    this.nombre_almacen = response.ALMACEN;
                    this.id_proveedor = response.ID_PROVEEDOR;
                }
                
            }
            else
            {
                global_crear_swalfire_redireccion_general(
                                                            "¡Prohibido el acceso!",
                                                            "El acceso a esta página está restringido, <strong style='font-size: 1.4em;'> estaremos monitoreando tu actividad </strong>. <br> Si se trata de un error propio, solo salga y si es un fallo del sistema, contacte al administrador y comente su caso.",
                                                            "error",
                                                            "OK",
                                                            "./?view=kubotix_compras-ordenes-entrada-mercancia&menu=kubotix_compras-ordenes-entrada-mercancia"
                                                        );
            }
        },
        abrir_modal_wizard: function()
        {
            global_mostrar_modal("vue-modal-wizard");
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
            appModalWizard.colum_excel = [];
            
        },

        guardar_detalle: async function() 
        {
            let th = this;
            let data = [];
            if(app.productos_cargar.length === 0) 
            {
                global_crear_swalfire_sin_accion(
                                                    "Error",
                                                    "No hay productos para procesar. faltan datos o no son validos",
                                                    "error",
                                                    "OK"
                                                );
                return;
            }

            for(let key in app.productos_cargar) 
            {
                let producto = app.productos_cargar[key];
                let send_data = {
                                    ID: null,
                                    SKU: producto["SKU"],
                                    NOMBRE_PRODUCTO: producto["NOMBRE PRODUCTO"],
                                    TIPO: null,
                                    EXISTENCIAS: "null",
                                    COSTO: producto["COSTO REFERENCIA"],
                                    PRECIO: producto["PRECIO REFERENCIA"],
                                    CANTIDAD: producto["CANTIDAD"]
                                };
                data.push(send_data);
            }
            try 
            {
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/detalle-excel/?ID_ORDEN_ENTRADA=' + appSearch.id_orden+ '&ID_PROVEEDOR=' + appSearch.id_proveedor, data);
                global_crear_swalfire_redireccion_general(
                                                            response.data.title,
                                                            response.data.message,
                                                            response.data.response,
                                                            "OK",
                                                            "./?view=kubotix_compras-ordenes-entrada-mercancia&menu=kubotix_compras-ordenes-entrada-mercancia"
                                                        );
            } 
            catch (error) 
            {
                global_crear_swalfire_sin_accion("Error", "Ocurrió un error al guardar los datos. Por favor, inténtalo de nuevo más tarde.", "error", "OK");
            }
            
        },
    }
});

var  app = new Vue({
    el: '#vue-content',
    data: {
        productos_x_procesar:[],
        productos_en_lista: [],
        productos_cargar:[],
        productos_registrar_categoria:[],
        // producto_procesado : []
    },
    watch:
    {
        productos_cargar: 
        {
            handler: function(productos) 
            {
                appSearch.total_de_resultados = productos.length + this.productos_registrar_categoria.length;
            },
            deep: true
        },
    },
    computed: {
        nombre_correcto: function() 
        {
            return function(producto) 
            {
                return producto["NOMBRE_CORRECTO"] != null && producto["NOMBRE_CORRECTO"] !== "";
            }
        }
    },

    mounted: function(){
    },
    methods: {
        abrir_modal_wizard_productos: function (_index_producto) 
        {
            global_mostrar_modal("vue-modal-wizard-productos");
            this.buscar_productos (_index_producto);
        },

        abrir_modal_wizard_registrar: function (_index_producto) 
        {
            global_mostrar_modal("vue-modal-wizard-registrar");
            this.registrar_sku (_index_producto);
        },

        buscar_productos: function (_index_producto) 
        {
            producto = this.productos_en_lista[_index_producto];
            appModalWizardProductos.buscar_productos(producto, _index_producto);

        },

        registrar_sku: function (_index_producto)
        {
            producto = this.productos_en_lista[_index_producto];
            appModalWizardRegistrar.recepcion_producto(producto);
            appModalWizardRegistrar.index_producto = _index_producto;
        },

        descartar_registro: function (_index_producto) 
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

        redefinir_filas: async function()
        {
            this.productos_cargar = [];
            let todo_ok = true;
            
            for(let producto of this.productos_en_lista) 
            {
                if(producto.INCIDENCIA_GENERAL !== "success-row" && producto.INCIDENCIA_GENERAL !== "discarded-row") 
                {
                    let incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "danger-row");
                    if (!incidencia) 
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
                for(let i = 0; i < producto.INCIDENCIAS.length; i++) 
                {
                    resuelto &= producto.INCIDENCIAS[i].RESUELTO;
                }
        
                if(resuelto) 
                {
                    producto.RESUELTO = true;
                    let prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 0);
                    if (!prod) this.productos_cargar.push(producto);
                }
                todo_ok &= producto.RESUELTO;
            }
        
            appSearch.btn_guardar_enabled = todo_ok;
        },

        recargar_datos_producto: async function (producto, _index_producto)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/validar/productos/orden/entrada/excel/', {
                params: {
                    SKU: producto.SKU.trim(),
                    ID_PROVEEDOR: appSearch.id_proveedor,
                    NOMBRE_PRODUCTO: producto["NOMBRE PRODUCTO"]
                }
            });
            let data = response.data;
            if(data.response === "success")
            {
                if(data.data.CODIGO === "A-000")
                {
                    index_incidencia = producto.INCIDENCIAS.findIndex((x) => x.CODIGO == 5);
                    incidencia_corregida = {
                        CLASS: "fixed-row",
                        CODIGO: 1, // CODIGO_INCIDENCIA.TODO_BIEN
                        MENSAJE: data.data.MENSAJE,
                        RESUELTO: true,
                        EVENTO: null,
                        TEXTO_ITEM: ""
                    };
                    incidencias = [...producto.INCIDENCIAS];
                    incidencias[index_incidencia] = {...incidencia_corregida};
                    producto.INCIDENCIAS = incidencias;

                    producto.NOMBRE_CORRECTO = null;
                    let indice_producto_recargar = _index_producto;
                    if(indice_producto_recargar >= 0)
                    { 
                        const nueva_lista = [...this.productos_en_lista];
                        // Actualiza el objeto
                        nueva_lista[indice_producto_recargar] = { ...producto };
                        this.productos_en_lista = nueva_lista;
                        //Actualizar la lista de productos x procesar
                        let lista_a_procesar = [...this.productos_x_procesar];
                        lista_a_procesar[indice_producto_recargar] = { ...producto };
                        this.productos_x_procesar = lista_a_procesar;
                    }
                }
                
                this.actualizar_incidencia(producto, _index_producto);
            }
            else if(response.response === "warning")
            {
                if(data.data.CODIGO === "A-003")
                {
                    producto.NOMBRE_CORRECTO = data.data.NOMBRE_PRODUCTO_CORRECTO ?? "";
                    producto.INCIDENCIAS = [{
                        CODIGO: 5, 
                        CLASS: "danger-row",
                        MENSAJE: data.data.MENSAJE,
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: null
                    }];
                    producto.RESUELTO = false;
                }
                else if(data.data.CODIGO === "A-002")
                {
                    producto.INCIDENCIAS = [{
                        CODIGO: 5, 
                        CLASS: "discarded-row",
                        MENSAJE: data.data.MENSAJE,
                        RESUELTO: true,
                        EVENTO: null,
                        TEXTO_ITEM: null
                    }];
                    producto.RESUELTO = true;
                    producto.INCIDENCIAS = producto.INCIDENCIAS.map((incidencia) => {
                        return {
                            ...incidencia,
                            CLASS: 'fixed-row',
                            RESUELTO: true,
                            CODIGO: 0,
                        };
                    });
                }
                else if(data.data.CODIGO === "A-001")
                {
                    producto.INCIDENCIAS = [{
                        CODIGO: 5, 
                        CLASS: "danger-row",
                        MENSAJE: data.data.MENSAJE,
                        RESUELTO: false,
                        EVENTO: this.abrir_modal_wizard_registrar,
                        TEXTO_ITEM: "Registrar producto"
                    }];
                    producto.RESUELTO = false;
                }
                else
                {
                    producto.INCIDENCIAS = [{
                        CODIGO: 5, 
                        CLASS: "discarded-row",
                        MENSAJE: "Error inesperado, contacte al administror",
                        RESUELTO: true,
                        EVENTO: null,
                        TEXTO_ITEM: null
                    }];
                    producto.RESUELTO = true;
                    producto.INCIDENCIAS = producto.INCIDENCIAS.map((incidencia) => {
                        return {
                            ...incidencia,
                            CLASS: 'fixed-row',
                            RESUELTO: true,
                            CODIGO: 0,
                        };
                    });
                }

                this.actualizar_incidencia(producto, _index_producto);
            }
            else 
            {
                global_crear_swalfire_redireccion_general(response.title, response.message, response.response, "OK", "./?view=kubotix_compras-ordenes-entrada-mercancia");
                desbloquear_elemento('body');
                return;
            }

            return true;
        },
        
        procesar_productos: async function () {
            const CODIGO_INCIDENCIA = {
                TODO_BIEN: 1,
                SKU_VACIO: 2,
                NOMBRE_PRODUCTO: 3,
                ERROR_MAYOR: 3,
                ERROR_MENOR: 4,
                PRODUCTO_NO_EXISTE: 5
            };
            bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");
            let index = 0;
            for(let producto of this.productos_x_procesar) 
            {
                index++;
                let producto_procesado = { ...producto };
                let response;
                producto_procesado.RESUELTO = false;
                producto_procesado.INCIDENCIAS = [];

                
                if((!producto_procesado.SKU || producto_procesado.SKU.trim() === "" || producto_procesado.SKU === "undefined") && (!producto_procesado["NOMBRE PRODUCTO"] || producto_procesado["NOMBRE PRODUCTO"].trim() === "" || producto_procesado["NOMBRE PRODUCTO"] === "undefined"))
                {
                    producto_procesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                        CLASS: "danger-row",
                        MENSAJE: "Falta SKU y nombre del producto",
                        RESUELTO: false,
                        EVENTO: this.abrir_modal_wizard_registrar,
                        TEXTO_ITEM: "Registrar producto"
                    });
                }
                else
                {
                    if(!producto_procesado.SKU || producto_procesado.SKU.trim() === "" || producto_procesado.SKU === "undefined") 
                        {
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "danger-row",
                                MENSAJE: "Falta SKU",
                                RESUELTO: false,
                                EVENTO: this.abrir_modal_wizard_registrar,
                                TEXTO_ITEM: "Registrar producto"
                            });
                        }
                }
                
        
                if(producto_procesado["COSTO REFERENCIA"] !== null && producto_procesado["COSTO REFERENCIA"] !== undefined) 
                {
                    const costo_referencia = parseInt(producto_procesado["COSTO REFERENCIA"]);
                    if(isNaN(costo_referencia) || costo_referencia < 0 || costo_referencia === 0)
                    {
                        producto_procesado.INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                            CLASS: "warning-row",
                            MENSAJE: "El costo no es un número válido o es un número negativo",
                            RESUELTO: false,
                            EVENTO: null,
                            TEXTO_ITEM: "Editar el costo"
                        });
                    } 
                    else 
                    {
                        const precio_referencia = parseInt(producto_procesado["PRECIO REFERENCIA"]);
                        if(!isNaN(precio_referencia) && costo_referencia > precio_referencia) 
                        {
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                                CLASS: "warning-row",
                                MENSAJE: "El costo no puede ser mayor que el precio",
                                RESUELTO: false,
                                EVENTO: null,
                                TEXTO_ITEM: "Editar el precio o el costo"
                            });
                        }
                    }
                } 
                else 
                {
                    producto_procesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "No se encuentra el costo",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: "Ingresar un costo"
                    });
                }
        
                if(producto_procesado["PRECIO REFERENCIA"] !== null && producto_procesado["PRECIO REFERENCIA"] !== undefined) 
                {
                    const precio_referencia = parseInt(producto_procesado["PRECIO REFERENCIA"]);
                    if(isNaN(precio_referencia) || precio_referencia < 0 || precio_referencia === 0)
                    {
                        producto_procesado.INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                            CLASS: "warning-row",
                            MENSAJE: "El precio no es un número válido o es un número negativo",
                            RESUELTO: false,
                            EVENTO: null,
                            TEXTO_ITEM: "Editar el precio"
                        });
                    }

                } 
                else 
                {
                    producto_procesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "No se encuentra el precio",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: "Ingresar el precio"
                    });
                }
        
                if(producto_procesado["CANTIDAD"] !== null && producto_procesado["CANTIDAD"] !== undefined)
                {
                    const cantidad = parseInt(producto_procesado["CANTIDAD"]);
                    if(isNaN(cantidad) || cantidad < 0 || cantidad === 0)
                    {
                        producto_procesado.INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                            CLASS: "warning-row",
                            MENSAJE: "La cantidad no es un número válido o es un número negativo",
                            RESUELTO: false,
                            EVENTO: null,
                            TEXTO_ITEM: null
                        });
                    }
                } 
                else 
                {
                    producto_procesado.INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "No se encuentra la cantidad",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: null
                    });
                }
        
                if(producto_procesado.SKU)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/validar/productos/orden/entrada/excel/', {
                        params: {
                            SKU: producto_procesado.SKU.trim(),
                            ID_PROVEEDOR: appSearch.id_proveedor,
                            NOMBRE_PRODUCTO: producto_procesado["NOMBRE PRODUCTO"]
                        }
                    });
        
                    response = response.data;
                    console.log(response);
        
                    if(response.response == "success") 
                    {
                        console.log("entro 1");
                        if(response.data.CODIGO === "A-000")
                        {
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.TODO_BIEN,
                                CLASS: "success-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: ""
                            });
                            // this.productos_cargar.push(producto_procesado);
                        } 
                    }
                    else if(response.response == "warning")
                    {
                        console.log("entro 2");
                        if(response.data.CODIGO === "A-003")
                        {
                            producto_procesado.NOMBRE_CORRECTO = response.data.NOMBRE_PRODUCTO_CORRECTO ?? "";
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "danger-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: false,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });
                        }
                        else if(response.data.CODIGO === "A-002")
                        {
                            // No tiene permiso para insertar se descarta el producto
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "discarded-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });

                            //cambiar todas las incidencias a fixed-row y resuelto a true con codigo 0
                            producto_procesado.INCIDENCIAS = producto_procesado.INCIDENCIAS.map((incidencia) => {
                                return {
                                    ...incidencia,
                                    CLASS: 'fixed-row',
                                    RESUELTO: true,
                                    CODIGO: 0,
                                };
                            });
                        }
                        else if(response.data.CODIGO == "A-001")
                        {
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "danger-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: false,
                                EVENTO: this.abrir_modal_wizard_registrar,
                                TEXTO_ITEM: "Registrar producto"
                            });
                        }
                        else
                        {
                            producto_procesado.INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "discarded-row",
                                MENSAJE: "Error inesperado, contacte al administrador",
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });

                            producto_procesado.INCIDENCIAS = producto_procesado.INCIDENCIAS.map((incidencia) => {
                                return {
                                    ...incidencia,
                                    CLASS: 'fixed-row',
                                    RESUELTO: true,
                                    CODIGO: 0,
                                };
                            });
                        }
                        
                    }
                    else 
                    {
                        console.log("entro 3");
                        global_crear_swalfire_redireccion_general(response.title, response.message, response.response, "OK", "./?view=kubotix_compras-ordenes-entrada-mercancia");
                        desbloquear_elemento('body');
                        return;
                    }
                }
        
                producto_procesado.INCIDENCIA_GENERAL = producto_procesado.INCIDENCIAS[0].CLASS;
                this.productos_en_lista.push(producto_procesado);
            }
        
            this.redefinir_filas();
            desbloquear_elemento('body');
        },
        
        eliminar_incidencias: function(producto, _index_producto) 
        {
            let index = _index_producto;
            if (index >= 0)
            {
                this.productos_x_procesar[index] = producto; 
                this.actualizar_incidencia(producto, index);
            }
        },
        actualizar_incidencia: async function (producto, index_producto_procesado)
        {
            const CODIGO_INCIDENCIA = {
                TODO_BIEN: 1,
                SKU_VACIO: 2,
                NOMBRE_PRODUCTO: 3,
                ERROR_MAYOR: 3,
                ERROR_MENOR: 4,
                PRODUCTO_NO_EXISTE: 5
            };
            const index = index_producto_procesado;
            if (index >= 0)
            {
                this.productos_x_procesar[index].INCIDENCIAS = [];

                if((!producto.SKU || producto.SKU.trim() === "" || producto.SKU === "undefined") && (!producto["NOMBRE PRODUCTO"] || producto["NOMBRE PRODUCTO"].trim() === "" || producto["NOMBRE PRODUCTO"] === "undefined"))
                {
                    this.productos_x_procesar[index].INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                        CLASS: "danger-row",
                        MENSAJE: "Falta SKU y nombre del producto",
                        RESUELTO: false,
                        EVENTO: this.abrir_modal_wizard_registrar,
                        TEXTO_ITEM: "Registrar producto"
                    });
                }
                else
                {
                    // Verificación de SKU
                    if(!producto.SKU || producto.SKU.trim() === "" || producto.SKU === "undefined") 
                    {
                        this.productos_x_procesar[index].INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                            CLASS: "danger-row",
                            MENSAJE: "Falta SKU",
                            RESUELTO: false,
                            EVENTO: this.abrir_modal_wizard_registrar,
                            TEXTO_ITEM: "Registrar producto"
                        });
                    }
            
                    // Verificación del Nombre del Producto
                    if(!producto["NOMBRE PRODUCTO"] || producto["NOMBRE PRODUCTO"].trim() === "" || producto["NOMBRE PRODUCTO"] === "undefined") 
                    {
                        this.productos_x_procesar[index].INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                            CLASS: "danger-row",
                            MENSAJE: "Falta nombre del producto",
                            RESUELTO: false,
                            EVENTO: this.abrir_modal_wizard_registrar,
                            TEXTO_ITEM: "Registrar producto"
                        });
                    }
                }
        
        
                // Validación de Costo y Precio
                const costo_referencia = parseInt(producto["COSTO REFERENCIA"]);
                if(!isNaN(costo_referencia) && costo_referencia >= 0) 
                {
                    const precio_referencia = parseInt(producto["PRECIO REFERENCIA"]);
                    if(!isNaN(precio_referencia) && costo_referencia > precio_referencia) 
                    {
                        this.productos_x_procesar[index].INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                            CLASS: "warning-row",
                            MENSAJE: "El costo no puede ser mayor que el precio",
                            RESUELTO: false,
                            EVENTO: null,
                            TEXTO_ITEM: "Editar el precio o el costo"
                        });
                        this.productos_x_procesar[index].RESUELTO = false;
                    }
                } 
                else 
                {
                    this.productos_x_procesar[index].INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "El costo no es un número válido o es un número negativo",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: "Editar el costo"
                    });
                    this.productos_x_procesar[index].RESUELTO = false;
                }
        
                // Verificación del Precio
                if(producto["PRECIO REFERENCIA"] !== null && producto["PRECIO REFERENCIA"] !== undefined) 
                {
                    const precio_referencia = parseInt(producto["PRECIO REFERENCIA"]);
                    if(isNaN(precio_referencia) || precio_referencia < 0) 
                    {
                        this.productos_x_procesar[index].INCIDENCIAS.push({
                            CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                            CLASS: "warning-row",
                            MENSAJE: "El precio no es un número válido o es un número negativo",
                            RESUELTO: false,
                            EVENTO: null,
                            TEXTO_ITEM: "Editar el precio"
                        });
                        this.productos_x_procesar[index].RESUELTO = false;

                    }
                } 
                else 
                {
                    this.productos_x_procesar[index].INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "No se encuentra el precio",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: "Ingresar el precio"
                    });
                    this.productos_x_procesar[index].RESUELTO = false;

                }
        
                // Verificación de la Cantidad
                const cantidad = parseInt(producto["CANTIDAD"]);
                if (isNaN(cantidad) || cantidad <= 0) 
                {
                    this.productos_x_procesar[index].INCIDENCIAS.push({
                        CODIGO: CODIGO_INCIDENCIA.ERROR_MENOR,
                        CLASS: "warning-row",
                        MENSAJE: "La cantidad no es un número válido o es un número negativo",
                        RESUELTO: false,
                        EVENTO: null,
                        TEXTO_ITEM: null
                    });
                    this.productos_x_procesar[index].RESUELTO = false;
                } 
                else 
                {
                    this.productos_x_procesar[index].CANTIDAD = cantidad;
                }
        
                // Validación de existencia del SKU y nombre del producto
                if (producto.SKU) 
                {
                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/validar/productos/orden/entrada/excel/', {
                        params: {
                            SKU: producto.SKU.trim(),
                            ID_PROVEEDOR: appSearch.id_proveedor,
                            NOMBRE_PRODUCTO: producto["NOMBRE PRODUCTO"]
                        }
                    });
                    response = response.data;
                    if (response.response === "success") 
                    {
                        if (response.data.CODIGO === "A-000")
                        {
                            this.productos_x_procesar[index].INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.TODO_BIEN,
                                CLASS: "fixed-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: ""
                            });
                        } 
                    }
                    else if(response.response === "warning")
                    {
                        if (response.data.CODIGO === "A-003") 
                        {
                            this.productos_x_procesar[index].NOMBRE_CORRECTO = response.data.NOMBRE_PRODUCTO_CORRECTO ?? "";
                            this.productos_x_procesar[index].INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "danger-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: false,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });
                        }
                        else if (response.data.CODIGO === "A-002")
                        {
                            // No tiene permiso para insertar se descarta el producto
                            this.productos_x_procesar[index].INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "fixed-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });
        
                            //cambiar todas las incidencias a fixed-row
                            this.productos_x_procesar[index].INCIDENCIAS = this.productos_x_procesar[index].INCIDENCIAS.map((incidencia) => {
                                return {
                                    ...incidencia,
                                    CLASS: 'fixed-row',
                                    RESUELTO: true,
                                    CODIGO: 0,
                                };
                            });
                        }
                        else if (response.data.CODIGO === "A-001")
                        {
                            this.productos_x_procesar[index].INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "danger-row",
                                MENSAJE: response.data.MENSAJE,
                                RESUELTO: false,
                                EVENTO: this.abrir_modal_wizard_registrar,
                                TEXTO_ITEM: "Registrar producto"
                            });
                        }
                        else
                        {
                            // No tiene permiso para insertar se descarta el producto
                            this.productos_x_procesar[index].INCIDENCIAS.push({
                                CODIGO: CODIGO_INCIDENCIA.PRODUCTO_NO_EXISTE,
                                CLASS: "fixed-row",
                                MENSAJE: "Error inesperado, contacte al administrador",
                                RESUELTO: true,
                                EVENTO: null,
                                TEXTO_ITEM: null
                            });
        
                            //cambiar todas las incidencias a fixed-row
                            this.productos_x_procesar[index].INCIDENCIAS = this.productos_x_procesar[index].INCIDENCIAS.map((incidencia) => {
                                return {
                                    ...incidencia,
                                    CLASS: 'fixed-row',
                                    RESUELTO: true,
                                    CODIGO: 0,
                                };
                            });
                        }
                    }
                    else 
                    {
                        global_crear_swalfire_redireccion_general(response.title, response.message, response.response, "OK", "./?view=kubotix_compras-ordenes-entrada-mercancia");
                        desbloquear_elemento('body');
                        return;
                    }

                }
        
                // Si solo hay una incidencia y es de tipo success-row o warning-row
                if (this.productos_x_procesar[index].INCIDENCIAS.length === 1 && (this.productos_x_procesar[index].INCIDENCIAS[0].CLASS === "success-row" || this.productos_x_procesar[index].INCIDENCIAS[0].CLASS === "warning-row")) 
                {

                    this.productos_x_procesar[index].RESUELTO = true;
        
                    if (this.productos_x_procesar[index].INCIDENCIAS[0].CLASS === "success-row" || this.productos_x_procesar[index].INCIDENCIAS[0].CLASS === "warning-row") 
                    {
                        this.productos_cargar.push(this.productos_x_procesar[index]);
                    }
                }
        
                this.productos_x_procesar[index].INCIDENCIA_GENERAL = this.productos_x_procesar[index].INCIDENCIAS[0].CLASS;                
                await this.redefinir_filas();
            }
        },

    },
});

appModalWizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        //wizard
        wizard: null,
        validations: [],
        num_steps: 1,
        progressWidth: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        //Configuración paso 2
        cell_producto: '',
        cell_sku: '',
        cell_cantidad: '',
        cell_precio_referencia: "",
        cell_costo_referencia: "",
        array_cells: [],
        cell:[],

        colum_seleccionados: [],
        colum_no_seleccionados: [],
        checkbox_selected: [],
        caracteristicas_selected: [],
        select_caracteristicas: [],
    },
    watch: {
        num_steps:{
            handler: async function(val) {
                if (val == 3) 
                    this.mantener_configuracion();
            },
            deep: true
        },
    },
    mounted: function () {
        this.init();
        this.crear_dropzone();
    },
    methods: {
        init: async function() //wizard
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form');
            await this.initWizard();
            await this.initValidation(); 
        },
        resetWizard: function() // Reiniciar el wizard
        {
            let th = this;
            if (this.wizard) 
            {
                th.wizard.goTo(1);
                
                for (let validator of th.validations) 
                {
                    validator.resetForm(); // Reiniciar la validación para todos los pasos
                }
            }

            this.colum_seleccionados = [];
            this.caracteristicas_selected = [];
            this.colum_no_seleccionados = [];
            this.checkbox_selected = [];
            this.cell = [];
            this.cell_producto = '';
            this.cell_sku = '';
            this.cell_cantidad = '';
            this.cell_precio_referencia = '';
            this.cell_costo_referencia = '';
            this.array_cells = [];
            this.select_caracteristicas = [];
        },
        initWizard: async function()// Inicializar el wizard
        {
            let th = this;
            th.wizard = new KTWizard(this._wizardEl, {
                startStep: 1, 
                clickableSteps: true 
            });
            th.wizard.on('beforeNext', function (wizard) {
                th.wizard.stop();
    
                // Validar el formulario
                var validator = th.validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status) 
                {
                    if (status === 'Valid'){
                        th.wizard.goNext(); 
                        th.num_steps = wizard.getStep();
                    }
                    else{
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
            th.wizard.on('change', function (wizard) {
                th.num_steps = wizard.getStep();
            });
        },
        initValidation: async function() 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            // Paso 1
            let validations=[];
            validations.push(FormValidation.formValidation(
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
            validations.push(FormValidation.formValidation(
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
                        SKU: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el SKU del producto'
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
            validations.push(FormValidation.formValidation(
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
            
            this.validations = validations;
            
        },
        crear_dropzone: async function() //Cargar archivo paso 1
        {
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
            
            this.dropzone_excel.on("error", function(file, errorMessage)//Evento para validar cuando el tipo de archivo no es el correcto
            {
                Vue.nextTick(() => {
                    th.validations[th.num_steps -1].updateFieldStatus("dropzone", "NotValidated");
                    th.dropzone_excel.disable();
                    toastr.error(errorMessage);
                    th.dropzone_excel.element.classList.add('dropzone-danger');
                });
            });

            
            this.dropzone_excel.on("uploadprogress", function (file, progress, bytesSent) //Evento para validar cuando el tipo de archivo esta cargando
            {
                th.progressWidth = progress;
            });

            
            this.dropzone_excel.on("success", function(file)// Evento validación de archivo correcto
            {
                Vue.nextTick(() => {
                    th.validations[th.num_steps -1].updateFieldStatus("dropzone", "Valid");
                });
                toastr.success("Archivo cargado correctamente");
                th.file_name = {name: file.name, status: file.status}; 
                
                th.dropzone_excel.disable();
                th.dropzone_excel.element.classList.add('dropzone-success');
                th.dropzone_excel.element.classList.remove('dropzone-danger');

                var reader = new FileReader();
                reader.onload = function(e) 
                {
                    var data = e.target.result;
                    var workbook = XLSX.read(data, {
                        type: 'binary'
                    });

                    var firstSheetName = workbook.SheetNames[0]; 
                    var worksheet = workbook.Sheets[firstSheetName];

                    var firstRowData = [];

                    var range = XLSX.utils.decode_range(worksheet['!ref']); 

                    for(var col = range.s.c; col <= range.e.c; col++) 
                    {
                        var cellAddress = XLSX.utils.encode_cell({ r: range.s.r, c: col });
                        var cellValue = worksheet[cellAddress] ? worksheet[cellAddress].v : null;

                        if (cellValue !== null && cellValue !== "") 
                        {
                            firstRowData.push(cellValue);
                        }
                    }
                    th.colum_excel = firstRowData;
                    th.auto_relacion();
                };
            
                reader.onerror = function(ex) { //Si surge algún error durante la lectura del reader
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
            
                reader.readAsBinaryString(file); // Leer el archivo como binario
            });
            
            this.dropzone_excel.on("addedfile", function (file)//Evento para eliminar el archivo
            {
                let removeButton = Dropzone.createElement('<button class="btn btn-danger btn-sm btn-block">Eliminar archivo</button>');
                let _this = this;
                removeButton.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    _this.removeFile(file);
                    th.validations[th.num_steps -1].resetField("dropzone", true);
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
                cell_producto: ['libro','libros', 'producto' ,'productos', 'nombre del producto','nombre', 'nombres', 'titulo', 'titulos'],
                cell_sku: ['sku', 'código de producto', 'código'],
                cell_costo_referencia: ['costo', 'cost'],
                cell_precio_referencia: ['precio', 'prec'],
                cell_cantidad: ['cantidad', 'cant'],
            };

            const ordenRelaciones =  Object.keys(relacionesVariables);
            const relacionesAsignadas = {};
            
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
        agregar_select: function(name,select) //Método para agregar las columnas seleccionadas en el select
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
        mantener_configuracion: function()//guardar en un array las columnas que se seleccionaron en el select (paso 2)
        {
            
            this.array_cells = [];

            if(this.cell_producto.trim() != '')
                this.array_cells.push({VALOR: this.cell_producto, TEXTO: 'NOMBRE PRODUCTO'});
            
            if(this.cell_sku.trim() != '')
                this.array_cells.push({VALOR: this.cell_sku, TEXTO: 'SKU'});

            if(this.cell_costo_referencia.trim() != '')
                this.array_cells.push({ VALOR: (this.cell_costo_referencia), TEXTO: 'COSTO REFERENCIA'});

            if(this.cell_precio_referencia.trim() != '')
                this.array_cells.push({ VALOR: (this.cell_precio_referencia), TEXTO: 'PRECIO REFERENCIA'});
        
            if(this.cell_cantidad.trim() != '')
                this.array_cells.push({ VALOR: (this.cell_cantidad), TEXTO: 'CANTIDAD'});
        },
        //Ajustes extra paso 3
        agregar_info: async function()//Método para obtener las características del producto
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
                                    if (element.VALOR.trim() !== '') 
                                    {
                                        if (producto[element.VALOR] === undefined) 
                                            p[element.TEXTO] = null;
                                        else
                                            p[element.TEXTO] = producto[element.VALOR].toString();
                                        
                                    } 
                                    else
                                        p[element.TEXTO] = null;
                                    
                                });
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
                                html: 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong> NOMBRE PRODUCTO</strong>, <strong>SKU</strong>, <strong>CATEGORIA</strong>, <strong> CLAVE CATEGORIA </strong>, <strong>	DESCRIPCION </strong>',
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
appModalWizardProductos = new Vue({
    el: '#vue-modal-wizard-productos',
    data: {
        showModal: true, // Inicialmente el modal está oculto
        opcion_seleccionada: '',
        productos_registrados: [],
        productos_procesados : '',
        producto_correcto: '',
        index_producto: null,
    },
    mounted: function () {},
    watch: {
        productos_registrados: function (_nuevos_productos)
        {
            if(_nuevos_productos.length > 0) 
            {
                this.opcion_seleccionada = _nuevos_productos[0]; // Seleccionar el primer producto por defecto
            }
        }
    },
    methods: {
        buscar_productos: async function (producto, _index_producto)
        {
            this.index_producto = null;
            const response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/busqueda/productos/sku/', {
                params: 
                { 
                    SKU: producto.SKU,
                    ID_PROVEEDOR: appSearch.id_proveedor,
                }
            });
            if(response.data && response.data.response === "success") 
            {
                this.index_producto = _index_producto;
                this.productos_registrados = response.data.data;
                this.producto_correcto = producto;
            }
            else 
            {
                global_crear_swalfire_sin_accion(response.data.title,response.data.message,'error',"Ok");
                global_esconder_modal("vue-modal-wizard-productos");
            }
        },
        guardar_nombre_actualizado: function ()
        {
            const producto_nombre_corregido = {
                                                ...this.producto_correcto,
                                                "NOMBRE PRODUCTO": this.opcion_seleccionada,
                                            };
            app.recargar_datos_producto(producto_nombre_corregido, this.index_producto);

            this.opcion_seleccionada = '';
            global_esconder_modal("vue-modal-wizard-productos");
        },
    },
});

appModalWizardRegistrar = new Vue({
    el: '#vue-modal-wizard-registrar',
    data: {
        showModal: true,
        SKU: '',
        producto_nombre: '',
        nombre_producto: '',
        _index_producto: null,
        sku: '',
        producto : [],
        categorias: [],
        categoria_selet: '',
    },
    mounted: function () {
        this.get_categoria();

        $('#vue-modal-wizard-registrar').on('hidden.bs.modal', function () {
            appModalWizardRegistrar.SKU = '';
            appModalWizardRegistrar.producto_nombre = '';
            appModalWizardRegistrar.nombre_producto = '';
            appModalWizardRegistrar.sku = '';
            appModalWizardRegistrar.producto = [];
            appModalWizardRegistrar.categoria_selet = '';
            appModalWizardRegistrar._index_producto = null;
        });
    },
    methods: {
        get_categoria: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_categorias/');
            if(response.data.response === "success")
            {
                this.categorias = response.data.data;
            }
        },
        recepcion_producto: function (producto)
        {
            if (producto)
            {
                this.producto = producto;
                if(producto['SKU'] === null || producto['SKU'] === undefined || producto['SKU'] === "undefined")
                {
                    this.SKU = null;
                }
                else
                {
                    this.SKU = producto['SKU'];
                    this.sku = producto['SKU'];
                }

                if ( producto['NOMBRE PRODUCTO'] === null || producto['NOMBRE PRODUCTO'] === undefined || producto['NOMBRE PRODUCTO'] === "undefined")
                {
                    
                    this.producto_nombre = null;
                }
                else
                {
                    this.producto_nombre = producto['NOMBRE PRODUCTO'];
                    this.nombre_producto = producto['NOMBRE PRODUCTO'];
                }
                
            }
        },
        validarCampo: function(campo, mensajeError) {
            if (campo === '' || campo === null) {
                toastr.error(mensajeError);
                return false;
            }
            return true;
        },
        alta_sku: async function () 
        {
            if (!this.validarCampo(this.nombre_producto, "Ingresa un nombre de producto")) return;
            if (!this.validarCampo(this.sku, "Ingresa un SKU")) return;
            if (!this.validarCampo(this.categoria_selet, "Selecciona una categoría")) return;

            data = {
                SKU: this.sku,
                NOMBRE_PRODUCTO: this.nombre_producto,
                ID_CATEGORIA: this.categoria_selet,
                ID_PROVEEDOR: appSearch.id_proveedor,
            }

            const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/compras/registrar/producto/sku/',data);
            if (response.data.response === "success" )
            {
                this.guardar_producto_actualizado(this.index_producto)
                global_crear_swalfire_sin_accion(response.data.title,response.data.message,'success',"Ok");
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title,response.data.message,'error',"Ok");
                global_esconder_modal("vue-modal-wizard-registrar");
            }
        },
        guardar_producto_actualizado: async function (_index_producto) 
        {
            let producto_corregido = 
            {
                ...this.producto,
                "SKU": this.sku,
                "NOMBRE PRODUCTO": this.nombre_producto,
                "NOMBRE_CORRECTO": this.nombre_producto,
            };
            
            await app.recargar_datos_producto(producto_corregido, _index_producto);
            global_esconder_modal ("vue-modal-wizard-registrar");
            this.SKU = "";
        }
    }
});