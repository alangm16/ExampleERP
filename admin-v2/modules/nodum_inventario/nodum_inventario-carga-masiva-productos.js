axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados:0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
        // lista_proveedores: [],
        // proveedor: '',
    },
    mounted: function () {
        // this.get_all_proveedores();
    },
    methods: {
        // get_all_proveedores: async function(){
        //     let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
        //     this.lista_proveedores = response.data.data;
        // },

        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },

        guardar: async function() {
            let th = this;
            let productos_registrar = [];
            let categorias = [];
            let keys_productos = [
                { ORIGINAL: 'ID', NUEVO: 'ID_EXTERNO', DEFAULT: null},
                { ORIGINAL: 'SKU', NUEVO: 'SKU', DEFAULT: null },
                { ORIGINAL: 'NOMBRE', NUEVO: 'NOMBRE_PRODUCTO', DEFAULT: null },
                { ORIGINAL: 'PROVEEDOR', NUEVO: 'ID_PROVEEDOR', DEFAULT: null },
                { ORIGINAL: 'MEDIDA', NUEVO: 'UNIDAD_MEDIDA', DEFAULT: null },
                { ORIGINAL: 'DESCRIPCION', NUEVO: 'DESCRIPCION', DEFAULT: '' },
                { ORIGINAL: 'COSTO REFERENCIA', NUEVO: 'COSTO_REFERENCIA', DEFAULT: 0 },
                { ORIGINAL: 'PRECIO REFERENCIA', NUEVO: 'PRECIO_REFERENCIA', DEFAULT: 0 },
                { ORIGINAL: 'TIPO', NUEVO: 'TIPO', DEFAULT: null },
                { ORIGINAL: 'ID_CATEGORIA', NUEVO: 'ID_CATEGORIA', DEFAULT: null },
                { ORIGINAL: 'CLAVE CATEGORIA', NUEVO: 'CLAVE_INTERNA_CATEGORIA', DEFAULT: 'CTG-ERR' },
                { ORIGINAL: 'CATEGORIA', NUEVO: 'NOMBRE_CORTO_CATEGORIA', DEFAULT: null },
                { ORIGINAL: 'PESO', NUEVO: 'PESO_KG', DEFAULT: null },
                { ORIGINAL: 'ALTO', NUEVO: 'ALTO_CM', DEFAULT: null },
                { ORIGINAL: 'ANCHO', NUEVO: 'ANCHO_CM', DEFAULT: null },
                { ORIGINAL: 'LARGO', NUEVO: 'LARGO_CM', DEFAULT: null },
            ];
        
            let productos_registrar_categoria = [];
            let keys_productos_categoria = [
                { ORIGINAL: 'ID', NUEVO: 'ID_EXTERNO', DEFAULT: null},
                { ORIGINAL: 'SKU', NUEVO: 'SKU', DEFAULT: null },
                { ORIGINAL: 'NOMBRE', NUEVO: 'NOMBRE_PRODUCTO', DEFAULT: null },
                { ORIGINAL: 'PROVEEDOR', NUEVO: 'ID_PROVEEDOR', DEFAULT: null },
                { ORIGINAL: 'MEDIDA', NUEVO: 'UNIDAD_MEDIDA', DEFAULT: null },
                { ORIGINAL: 'DESCRIPCION', NUEVO: 'DESCRIPCION', DEFAULT: '' },
                { ORIGINAL: 'COSTO REFERENCIA', NUEVO: 'COSTO_REFERENCIA', DEFAULT: 0 },
                { ORIGINAL: 'PRECIO REFERENCIA', NUEVO: 'PRECIO_REFERENCIA', DEFAULT: 0 },
                { ORIGINAL: 'TIPO', NUEVO: 'TIPO', DEFAULT: null },
                { ORIGINAL: 'CATEGORIA', NUEVO: 'NOMBRE_CORTO_CATEGORIA', DEFAULT: 'NO CLASIFICADO' },
                { ORIGINAL: 'CATEGORIA_LARGO', NUEVO: 'NOMBRE_LARGO_CATEGORIA', DEFAULT: 'PRODUCTO DESCATEGORIZADO' },
                { ORIGINAL: 'CLAVE CATEGORIA', NUEVO: 'CLAVE_INTERNA_CATEGORIA', DEFAULT: 'CTG-ERR' },
                { ORIGINAL: 'PESO', NUEVO: 'PESO_KG', DEFAULT: null },
                { ORIGINAL: 'ALTO', NUEVO: 'ALTO_CM', DEFAULT: null },
                { ORIGINAL: 'ANCHO', NUEVO: 'ANCHO_CM', DEFAULT: null },
                { ORIGINAL: 'LARGO', NUEVO: 'LARGO_CM', DEFAULT: null },
            ];
        
            // Se limpia y prepara toda la data para enviar al servicio de guardado
            this.bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");
            productos_registrar = app.productos_cargar.map(producto => {
                let nuevo_producto = {};
            
                keys_productos.forEach(key => {
                    nuevo_producto[key.NUEVO] = producto[key.ORIGINAL] ?? key.DEFAULT;
                });
            
                // Agregar propiedades del objeto extra al campo extras
                nuevo_producto.extras = [];
                if (producto.extra) {
                    for (let prop in producto.extra) {
                        //Mientras tenga VALOR Y ID definido, se agrega al objeto
                        if(producto.extra[prop].VALOR && producto.extra[prop].ID) {
                            nuevo_producto.extras.push(producto.extra[prop]);
                        }
                    }
                }
            
                return nuevo_producto;
            });
            
            productos_registrar_categoria = app.productos_registrar_categoria.map(producto => {
                let nuevo_producto = {};
            
                keys_productos_categoria.forEach(key => {
                    nuevo_producto[key.NUEVO] = producto[key.ORIGINAL] ?? key.DEFAULT;
                });
            
                // Agregar propiedades del objeto extra al campo extras
                nuevo_producto.extras = [];
                if (producto.extra) {
                    for (let prop in producto.extra) {
                        //Mientras tenga VALOR Y ID definido, se agrega al objeto
                        if(producto.extra[prop].VALOR && producto.extra[prop].ID) {
                            nuevo_producto.extras.push(producto.extra[prop]);
                        }
                    }
                }
            
                return nuevo_producto;
            });
        
            let data = {
                PRODUCTOS_REGISTRO: productos_registrar,
                PRODUCTOS_REGISTRO_CATEGORIA: productos_registrar_categoria
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/carga_masiva/', data);
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                onClose: function() {
                    th.cancelar();
                    appmodalwizard
                    window.location.href = "./?view=nodum_inventario-tabla-productos";
                    window.history.pushState(null, null, "./");
                }
            });
            this.desbloquear_elemento('body');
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
            
            appmodalwizard.resetWizard();
            //Reiniciar el dropzone
            appmodalwizard.dropzone_excel.removeAllFiles();
            appmodalwizard.dropzone_excel.enable();
            appmodalwizard.progressWidth = 0;
            appmodalwizard.file_name = '';
            appmodalwizard.num_steps = 1;
            appSearch.proveedor = '';
            
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
        {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj) // //Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        productos_x_procesar:[],
        productos_en_lista: [],
        productos_cargar:[],
        productos_registrar_categoria:[],
    },
    watch:
    {
        productos_cargar: {
            handler: function(productos) {
                appSearch.total_de_resultados = productos.length + this.productos_registrar_categoria.length;
            },
            deep: true
        },
        productos_registrar_categoria: {
            handler: function(productos) {
                appSearch.total_de_resultados = productos.length + this.productos_cargar.length;
            },
            deep: true
        },
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },

    methods: {
        modal_capturar_nombre: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalNombre.limpiar_modal();
            appModalNombre._index_producto = _index_producto;
            appModalNombre._index_incidencia = _index_incidencia;
            appModalNombre._producto = _producto;
            $("#vue-modal-capturar-nombre").modal('show');
        },

        fix_nombre: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            apmn = appModalNombre;
            this.productos_en_lista[apmn._index_producto].INCIDENCIAS[apmn._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apmn._index_producto].INCIDENCIAS[apmn._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apmn._index_producto].NOMBRE = apmn.nombre_producto;
            this.redefinir_filas();
            $("#vue-modal-capturar-nombre").modal('hide');
        },

        modal_capturar_sku: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalSku.limpiar_modal();
            appModalSku._index_producto = _index_producto;
            appModalSku._index_incidencia = _index_incidencia;
            appModalSku._producto = _producto;
            $("#vue-modal-capturar-sku").modal('show');
        },

        fix_sku: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            apms = appModalSku;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].SKU = apms.sku;
            this.redefinir_filas();
            $("#vue-modal-capturar-sku").modal('hide');
        },

        // modal_capturar_proveedor: async function(_index_producto, _index_incidencia, _producto)
        // {
        //     appModalProv.limpiar_modal();
        //     appModalProv._index_producto = _index_producto;
        //     appModalProv._index_incidencia = _index_incidencia;
        //     appModalProv._producto = _producto;
        //     $("#vue-modal-capturar-proveedor").modal('show');
        // },

        // fix_proveedor: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        // {
        //     apmp = appModalProv;
        //     this.productos_en_lista[apmp._index_producto].INCIDENCIAS[apmp._index_incidencia].CLASS = "fixed-row";
        //     this.productos_en_lista[apmp._index_producto].INCIDENCIAS[apmp._index_incidencia].RESUELTO = true;
        //     this.productos_en_lista[apmp._index_producto].PROVEEDOR = apmp.proveedor;
        //     this.redefinir_filas();
        //     $("#vue-modal-capturar-proveedor").modal('hide');
        // },

        modal_elegir_categoria: async function(_index_producto, _index_incidencia, _producto) 
        {
            appModalElegirCategoria.limpiar_modal();
            appModalElegirCategoria._index_producto = _index_producto;
            appModalElegirCategoria._index_incidencia = _index_incidencia;
            appModalElegirCategoria._producto = _producto;
            $("#vue-modal-elegir-categoria").modal('show');
        },

        fix_elegir_categoria: function() //Método para arreglar incidencia de falta de categoría
        {
            apme = appModalElegirCategoria;
            if(apme.ok_pressed)
            {
                if(apme.categoria_elegida == '') //Si se desea registrar una nueva categoría
                {
                    this.productos_en_lista[apme._index_producto]["CLAVE CATEGORIA"]= apme.clave_categoria;
                    this.productos_en_lista[apme._index_producto].CATEGORIA = apme.nombre_corto_categoria;
                    this.productos_en_lista[apme._index_producto].CATEGORIA_LARGO = apme.nombre_largo_categoria;
                    this.productos_en_lista[apme._index_producto].INCIDENCIAS[apme._index_incidencia].CLASS = "fixed-row";
                    this.productos_en_lista[apme._index_producto].INCIDENCIAS[apme._index_incidencia].RESUELTO = true;
                    this.productos_en_lista[apme._index_producto].INCIDENCIAS[apme._index_incidencia].CODIGO = 4;
                }
                else //Si se eligió una categoría existente
                {
                    this.productos_en_lista[apme._index_producto].ID_CATEGORIA = apme.categoria_elegida.ID;
                    this.productos_en_lista[apme._index_producto]["CLAVE CATEGORIA"] = apme.categoria_elegida.CLAVE_INTERNA_CATEGORIA;
                    this.productos_en_lista[apme._index_producto].CATEGORIA = apme.categoria_elegida.NOMBRE_CORTO_CATEGORIA;
                    this.productos_en_lista[apme._index_producto].INCIDENCIAS[apme._index_incidencia].CLASS = "fixed-row";
                    this.productos_en_lista[apme._index_producto].INCIDENCIAS[apme._index_incidencia].RESUELTO = true;
                }
                this.redefinir_filas();
            }
            $("#vue-modal-elegir-categoria").modal('hide');
        },

        fix_registrar_categoria: function(_index_producto, _index_incidencia, _producto) //Método para arreglar problema de categoría inexistente
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].RESUELTO = true;
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[_index_producto].CATEGORIA_LARGO = this.productos_en_lista[_index_producto].CATEGORIA;
            this.redefinir_filas();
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

        redefinir_filas: function() //Método que nos permite redefinir el status de todos las incidencias y registros de todo el archivo.
        {
            this.productos_cargar = [];
            this.productos_registrar_categoria = [];
            let todo_ok = true;
        
            for (let producto of this.productos_en_lista) {
                if (producto.INCIDENCIA_GENERAL !== "success-row" && producto.INCIDENCIA_GENERAL !== "discarded-row") {
                    let incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "danger-row");
                    
                    if (!incidencia) {
                        incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "warning-row");
                        
                        if (!incidencia) {
                            producto.RESUELTO = true;
                            incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "fixed-row");
                        } else {
                            incidencia = { CLASS: 'danger-row' };
                        }
                    }
                    
                    producto.INCIDENCIA_GENERAL = incidencia.CLASS;
                }
        
                let resuelto = true;
                
                for (let i = 0; i < producto.INCIDENCIAS.length; i++) {
                    resuelto &= producto.INCIDENCIAS[i].RESUELTO;
                }
        
                if (resuelto) {
                    producto.RESUELTO = true;
                    let prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 4);
                    
                    if (prod) {
                        this.productos_registrar_categoria.push(producto);
                    } else {
                        prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 0);
                        
                        if (!prod) {
                            this.productos_cargar.push(producto);
                        }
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
                    SKU_VACIO: 2,
                    CATEGORIA_VACIA: 3,
                    CATEGORIA_NO_EXISTE: 4,
                    PRODUCTO_EXISTE: 5,
                    PROVEEDOR_VACIO: 6,
                    NOMBRE_VACIO: 7
                };
            
                appSearch.bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");
            
                for (let producto of this.productos_x_procesar) {
                    let productoProcesado = { ...producto };
                    let response;
            
                    productoProcesado.RESUELTO = false;
                    productoProcesado.INCIDENCIAS = [];
            
                    if (!productoProcesado.NOMBRE || String(productoProcesado.NOMBRE).trim() === "" || productoProcesado.NOMBRE === "undefined") {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.NOMBRE_VACIO, CLASS: "danger-row", MENSAJE: "Falta Nombre", RESUELTO: false, EVENTO: this.modal_capturar_nombre, TEXTO_ITEM: "Agregar Nombre manualmente" });
                    }
                    if (!productoProcesado.SKU || productoProcesado.SKU.trim() === "" || productoProcesado.SKU === "undefined") {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.SKU_VACIO, CLASS: "danger-row", MENSAJE: "Falta SKU", RESUELTO: false, EVENTO: this.modal_capturar_sku, TEXTO_ITEM: "Agregar SKU manualmente" });
                    }
                    // if (!productoProcesado.PROVEEDOR || productoProcesado.PROVEEDOR.trim() === "" || productoProcesado.PROVEEDOR === "undefined") {
                    //     productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PROVEEDOR_VACIO, CLASS: "danger-row", MENSAJE: "Falta PROVEEDOR", RESUELTO: false, EVENTO: this.modal_capturar_proveedor, TEXTO_ITEM: "Agregar Proveedor manualmente" });
                    // }
                    if(appmodalwizard.categoria_elegida === ""){
                        if (!productoProcesado["CLAVE CATEGORIA"] || productoProcesado["CLAVE CATEGORIA"].trim() === "") {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CATEGORIA_VACIA, CLASS: "warning-row", MENSAJE: "Falta una clave de categoría válida", RESUELTO: false, EVENTO: this.modal_elegir_categoria, TEXTO_ITEM: "Elegir categoría" });
                        } else {
                            response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/categoria_by_cve/?cve=' + productoProcesado["CLAVE CATEGORIA"].trim());
                            response = response.data;
                            if (response.data) {
                                productoProcesado.ID_CATEGORIA = response.data.ID;
                            } else {
                                productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.CATEGORIA_NO_EXISTE, CLASS: "warning-row", MENSAJE: "La categoría no existe", RESUELTO: false, EVENTO: this.fix_registrar_categoria, TEXTO_ITEM: "Registrar categoría" });
                            }
                        }
                    }else{
                        productoProcesado.ID_CATEGORIA = appmodalwizard.categoria_elegida.ID;
                        productoProcesado.CATEGORIA = appmodalwizard.categoria_elegida.NOMBRE_CORTO_CATEGORIA;
                        productoProcesado.CATEGORIA_LARGO = appmodalwizard.categoria_elegida.NOMBRE_LARGO_CATEGORIA;
                        productoProcesado["CLAVE CATEGORIA"] = appmodalwizard.categoria_elegida.CLAVE_INTERNA_CATEGORIA;

                    }

                    if (productoProcesado.SKU) {
                        response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_sku/?sku=' + productoProcesado.SKU.trim());
                        response = response.data;
            
                        if (response.data) {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_EXISTE, CLASS: "discarded-row", MENSAJE: "Este producto ya existe", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                        } else {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "success-row", MENSAJE: "Se procesó correctamente y podrá ser guardado", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                        }
                    }
            
                    // Validación dinámica de las propiedades en el objeto 'extra'
                    if (productoProcesado.extra) {
                        for (let prop in productoProcesado.extra) {
                            if (!productoProcesado.extra[prop].VALOR) {
                                productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "discarded-row", MENSAJE: `No existe el campo '${prop}', pero podrá ser guardado como característica`, RESUELTO: true, EVENTO: null, TEXTO_ITEM: "" });
                            }
                        }
                    }
                    
            
                    if (productoProcesado.INCIDENCIAS.length === 1 && (productoProcesado.INCIDENCIAS[0].CLASS === "success-row" || productoProcesado.INCIDENCIAS[0].CLASS === "discarded-row")) {
                        productoProcesado.RESUELTO = true;
            
                        if (productoProcesado.INCIDENCIAS[0].CLASS === "success-row") {
                            this.productos_cargar.push(productoProcesado);
                        }
                    }
            
                    productoProcesado.INCIDENCIA_GENERAL = productoProcesado.INCIDENCIAS[0].CLASS;
            
                    this.productos_en_lista.push(productoProcesado);
                }
                this.redefinir_filas();
                appSearch.desbloquear_elemento('body');
        },
    },
});

var appModalNombre = new Vue({
    el: '#vue-modal-capturar-nombre',
    data: {
        nombre_producto:'',
        _index_producto:'',
        _index_incidencia: '',
        _producto: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.nombre_producto = '',
            this._index_producto ='',
            this._index_incidencia = '',
            this._producto = ''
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

var appModalSku = new Vue({
    el: '#vue-modal-capturar-sku',
    data: {
        sku:'',
        _index_producto:'',
        _index_incidencia: '',
        _producto: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.sku = '',
            this._index_producto ='',
            this._index_incidencia = '',
            this._producto = ''
        },
        elegir_sku: function()
        {
            app.fix_sku();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

// var appModalProv = new Vue({
//     el: '#vue-modal-capturar-proveedor',
//     data: {
//         proveedor:'',
//         _index_producto:'',
//         _index_incidencia: '',
//         _producto: ''
//     },
//     mounted: function () {
//     },
//     methods: {
//         limpiar_modal: function()
//         {
//             this.proveedor = '',
//             this._index_producto ='',
//             this._index_incidencia = '',
//             this._producto = ''
//         },
//         elegir_prov: function()
//         {
//             app.fix_proveedor();
//         },

//         cerrar_modal: function()
//         {
//             return toastr.warning("No se hizo ningún ajuste");
//         }
//     }
// });

var appModalElegirCategoria = new Vue({
    el: '#vue-modal-elegir-categoria',
    data: {
        lista_categorias: [],
        categoria_elegida: "",

        ok_pressed: false,
        clave_categoria: '',
        nombre_corto_categoria: '',
        nombre_largo_categoria: '',

        _index_producto:'',
        _index_incidencia: '',
        _producto: ''
    },
    mounted: function () {
        this.get_all_categorias();
    },
    methods: {
        limpiar_modal: function()
        {
            if(this.lista_categorias.length > 0)
                this.categoria_elegida =  this.lista_categorias[0];

            this.ok_pressed =  false,
            this.clave_categoria = '',
            this.nombre_corto_categoria = '',
            this.nombre_largo_categoria = '',

            this._index_producto ='',
            this. _index_incidencia = '',
            this._producto = ''
        },

        get_all_categorias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_categorias/');
            this.lista_categorias = response.data.data;
            if(this.lista_categorias.length > 0)
                this.categoria_elegida =  this.lista_categorias[0];
        },

        elegir_categoria: function()
        {
            this.ok_pressed = true;
            app.fix_elegir_categoria();
        },

        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

appmodalwizard = new Vue({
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
        cell_id: '',
        cell_sku: '',
        cell_producto: '',
        cell_prov: '',
        cell_medida: '',
        cell_desc: '',
        cell_costo_referencia: '',
        cell_precio_referencia: '',
        cell_tipo: '',
        cell_imagen: '',
        cell_cve_categoria: '',
        cell_peso: '',
        cell_alto: '',
        cell_ancho: '',
        cell_largo: '',
        cell_categoria: '',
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
                if (val == 3) {
                    this.mantener_configuracion();
                }else if(val == 4){
                    this.caracteristicas.forEach(element => {
                        this.array_cells.push({ID: element.rec.CLAVE, TEXTO: element.rec.CARACTERISTICA , VALOR: element.name });
                    });
                }
            },
            deep: true
        },
    },
    mounted: function () {

        let th = this;
        this.init();
        this.get_all_categorias();
        this.get_all_caracteristicas();
        this.crear_dropzone();
    },
    methods: {
        get_all_categorias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_categorias/');
            this.lista_categorias = response.data.data;
        },
        get_all_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_caracteristicas/');
            this.lista_caracteristicas = response.data.data;
        },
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
            this.caracteristicas = [];
            this.colum_seleccionados = [];
            this.caracteristicas_selected = [];
            this.colum_no_seleccionados = [];
            this.checkbox_selected = [];
            this.cell = [];
            this.cell_id = '';
            this.cell_sku = '';
            this.cell_producto = '';
            this.cell_prov = '';
            this.cell_medida = '';
            this.cell_desc = '';
            this.cell_costo_referencia = '';
            this.cell_precio_referencia = '';
            this.cell_tipo = '';
            this.cell_imagen = '';
            this.cell_cve_categoria = '';
            this.cell_peso = '';
            this.cell_alto = '';
            this.cell_ancho = '';
            this.cell_largo = '';
            this.cell_categoria = '';
            this.array_cells = [];
            this.select_caracteristicas = [];
            this.check_categoria = false;
            this.categoria_elegida = '';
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
                        SKU: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el SKU del producto'
                                }
                            }
                        },
                        NOMBRE_PRODUCTO: {
                            validators: {
                                notEmpty: {
                                    message: 'Es importante relacionar el nombre del producto'
                                },
                                empty: {
                                    message: 'La columna de Nombre tiene un registro en blanco'
                                }
                            }
                        },
                        // PROVEEDOR: {
                        //     validators: {
                        //         notEmpty: {
                        //             message: 'Es importante relacionar el proveedor'
                        //         }
                        //     }
                        // },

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
                            window.location.href = "./?view=nodum_inventario-tabla-productos";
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
                cell_id: ['id', 'ID'],
                cell_sku: ['sku', 'código de producto', 'código', 'codigo'],
                cell_producto: ['producto' ,'productos', 'nombre del producto','nombre', 'nombre producto', 'nombres'],
                cell_prov: ['proveedor', 'laboratorio'],
                cell_medida: ['medida', 'tamaño'],
                cell_desc: ['descripción', 'descrip', 'descripcion'],
                cell_costo_referencia: ['costo', 'costo referencia', 'costo ref'],
                cell_precio_referencia: ['precio', 'precio referencia', 'precio ref'],
                cell_tipo: ['tipo'],
                cell_imagen: ['imagen'],
                cell_cve_categoria: ['clave categoria', 'clave', 'cve'],
                cell_peso: ['peso'],
                cell_alto: ['alto'],
                cell_ancho: ['ancho'],
                cell_largo: ['largo'],
                cell_categoria: ['categoría (nombre corto)', 'nombre corto'],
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

            this.caracteristicas_selected = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x)); //agregarmos las columnas que no se han seleccionado en el checkbox
            this.caracteristicas_selected = this.caracteristicas_selected.concat(this.checkbox_selected);  //agregarmos las columnas que se han seleccionado en el checkbox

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

            if(this.cell_id.trim() != '')
                this.array_cells.push({VALOR: this.cell_id, TEXTO: 'ID EXTERNO'});

            if(this.cell_sku.trim() != '')
                this.array_cells.push({VALOR: this.cell_sku, TEXTO: 'SKU'});

            if(this.cell_producto.trim() != '')
                this.array_cells.push({VALOR: this.cell_producto, TEXTO: 'NOMBRE'});

            if(this.cell_prov.trim() != '')
                this.array_cells.push({VALOR: this.cell_prov, TEXTO: 'PROVEEDOR'});

            if(this.cell_medida.trim() != '')
                this.array_cells.push({VALOR: this.cell_medida, TEXTO: 'MEDIDA'});

            
            if(this.cell_desc.trim() != '')
                this.array_cells.push({VALOR: this.cell_desc, TEXTO: 'DESCRIPCION'});
            
            if(this.cell_precio_referencia.trim() != '')
                this.array_cells.push({VALOR: this.cell_precio_referencia, TEXTO: 'PRECIO REFERENCIA'});
            
            if(this.cell_costo_referencia.trim() != '')
                this.array_cells.push({VALOR: this.cell_costo_referencia, TEXTO: 'COSTO REFERENCIA'});

            if(this.cell_peso.trim() != '')
                this.array_cells.push({VALOR: this.cell_peso, TEXTO: 'PESO'});

            if(this.cell_alto.trim() != '')
                this.array_cells.push({VALOR: this.cell_alto, TEXTO: 'ALTO'});

            if(this.cell_ancho.trim() != '')
                this.array_cells.push({VALOR: this.cell_ancho, TEXTO: 'ANCHO'});

            if(this.cell_largo.trim() != '')
                this.array_cells.push({VALOR: this.cell_largo, TEXTO: 'LARGO'});
            
            if(this.cell_tipo.trim() != '')
                this.array_cells.push({VALOR: this.cell_tipo, TEXTO: 'TIPO'});

            if(this.cell_imagen.trim() != '')
                this.array_cells.push({VALOR: this.cell_imagen, TEXTO: 'IMAGEN'});
            
            if(this.cell_cve_categoria.trim() != '')
            {
                this.array_cells.push({VALOR: this.cell_cve_categoria, TEXTO: 'CLAVE CATEGORIA'});

                if(this.cell_categoria.trim() != '')
                    this.array_cells.push({VALOR: this.cell_categoria, TEXTO: 'CATEGORIA'});
            }
            // if(this.cell_categoria.trim() != '')
            //     this.array_cells.push({VALOR: this.cell_categoria, TEXTO: 'CATEGORIA'});
        },
        select_categoria: async function(check) 
        {
            //Método para seleccionar la categoría
            this.check_categoria = check;
            Vue.nextTick(() => {
                let validation = this._validations[1].getFields();
                let keys = Object.keys(validation);
                if(this.check_categoria == true)
                {
                    // verificar si existe la categoria en el validador
                    keys.forEach(element => {
                        if(element == 'cate_excel_cv'){
                            this._validations[1].resetField('cate_excel_cv');
                            this._validations[1].removeField('cate_excel_cv');
                            
                        }else if(element == 'cate_excel_nom'){
                            this._validations[1].resetField('cate_excel_nom');
                            this._validations[1].removeField('cate_excel_nom');
                        }
                        //si no existe cate_registro agregarlo
                        if(element != 'cate_registro'){
                            this._validations[1].addField('cate_registro', {
                                validators: {
                                    notEmpty: {
                                        message: 'El campo categoria es requerido'
                                        }
                                    }
                            });
                        }
                    });
                    this.agregar_select(9,'');
                    this.agregar_select(10,'');
                    this.cell_categoria = '';
                    this.cell_cve_categoria = '';
                }
                else if(this.check_categoria == false)
                {
                    // verificar si existe la categoria en el validador
                    keys.forEach(element => {
                        if(element == 'cate_registro'){
                            this._validations[1].resetField('cate_registro');
                            this._validations[1].removeField('cate_registro');
                        }else{
                            this._validations[1].addField('cate_excel_cv',{
                                validators: {
                                    notEmpty: {
                                        message: 'El campo clave categoria es requerido'
                                        }
                                    }
                            });
                            this._validations[1].addField('cate_excel_nom',{
                                validators: {
                                    notEmpty: {
                                        message: 'El campo categoria es requerido'
                                        }
                                    }
                            });
                        }
                    });
                    this.categoria_elegida = '';
                }
            });
        },
        //Ajustes extra paso 3
        Agregar_caracteristica: async function(colum) {
            let th = this;
            
            const index = this.caracteristicas.findIndex(carac => carac.name === colum);
            
            if (index === -1) {
              this.caracteristicas.push({ name: colum, rec: '' });
              Vue.nextTick(() => {

                // Obtén la instancia de validación existente
                const stepValidation = th._validations[this.num_steps - 1];

                // Agrega el nuevo campo al objeto de validación
                stepValidation.addField(colum.replace(' ','_'), {
                validators: {
                    notEmpty: {
                    message: 'El campo ' + colum + ' es requerido'
                    }
                }
                });
              });
            } else {
              this.caracteristicas.splice(index, 1);
                //eliminar del validation el campo de caracteristica
                this._validations[this.num_steps -1].removeField(colum.replace(' ','_'));
                //eliminar del array de select_caracteristicas la caracteristica que se elimino
                this.select_caracteristicas.splice(index, 1);
            }

            //agregar al array de columnas seleccionadas
            const index2 = this.colum_seleccionados.findIndex(carac => carac === colum);
            
            if (index2 === -1) {
              this.colum_seleccionados.push(colum);
            } else {
              this.colum_seleccionados.splice(index2, 1);
            }
            

        },
        select_carac: function() 
        {
            //Método para agregar las caracteristicas al array de caracteristicas seleccionadas
            this.select_caracteristicas = this.caracteristicas.map(c => c.rec.CARACTERISTICA);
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
                                        if (element.ID !== undefined) {
                                            if (!p.extra) {
                                                p.extra = {};
                                            }
                                            p.extra[element.TEXTO] = { ID: element.ID, VALOR: producto[element.VALOR] };
                                        }else if(element.TEXTO == "SKU"){
                                            if(producto[element.VALOR] == undefined)
                                                p[element.TEXTO] = null;
                                            else
                                                p[element.TEXTO] = producto[element.VALOR].toString();
                                        } else if(element.TEXTO == "CLAVE CATEGORIA"){
                                            if(producto[element.VALOR] == undefined)
                                                p[element.TEXTO] = null;
                                            else
                                                p[element.TEXTO] = producto[element.VALOR].toString();

                                        }else if(element.TEXTO == "CATEGORIA"){
                                            if(producto[element.VALOR] == undefined)
                                                p[element.TEXTO] = null;
                                            else
                                                p[element.TEXTO] = producto[element.VALOR].toString();
                                        }
                                        else {
                                            p[element.TEXTO] = producto[element.VALOR];
                                        }
                                    } else {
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
                                html: 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong> NOMBRE PRODUCTO</strong>, <strong>SKU</strong>',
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


