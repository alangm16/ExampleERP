axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados:0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
        proveedor: '',
        impuestos_preparados: [],
        enviar: {}
    },
    mounted: function () {
    },
    methods: {
        abrir_modal_wizard: function()
        {
            $("#vue-modal-wizard").modal('show');
        },
        guardar: async function() {

            bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");
            this.impuestos_preparados = Array.from(app.productos_en_lista);
            this.impuestos_preparados = this.impuestos_preparados.filter(impuesto => !impuesto.DESCARTADO);
            for (const impuesto of this.impuestos_preparados) {
                if (impuesto.DESCARTADO) {
                    continue;
                }
                const sku = impuesto.SKU;
                const nombre_almacen = impuesto.NOMBRE_ALMACEN;
                const id_producto = await this.obtener_id_producto(sku);
                let id_almacen;

                if (nombre_almacen === 'TODOS LOS ALMACENES') {
                    id_almacen = 'TODOS_ALMACENES';
                } else {
                    id_almacen = await this.obtener_id_almacen(nombre_almacen);
                }

                impuesto.ID_PRODUCTO = id_producto;
                impuesto.ID_ALMACEN = id_almacen;
            }


            const originalArray = this.impuestos_preparados;
            const transformedData = originalArray.reduce((acc, curr) => {
                // Buscar el producto en el acumulador
                let product = acc.find(p => p.id_producto === curr.ID_PRODUCTO);

                // Si no existe, crear un nuevo objeto para el producto
                if(!product)
                {
                    product = {
                        sku: curr.SKU,
                        id_producto: curr.ID_PRODUCTO,
                        producto_servicio: curr.PRODUCTO_SERVICIO,
                        unidad_medida: curr.UNIDAD_MEDIDA,
                        objeto_impuesto: curr.OBJETO_IMPUESTO,
                        IMPUESTOS_ALMACENES: []
                    };
                    acc.push(product);
                }

                // Agregar la información del almacén e impuestos
                product.IMPUESTOS_ALMACENES.push({
                    ID_ALMACEN: curr.ID_ALMACEN,
                    IMPUESTOS: curr.IMPUESTOS.map(imp => ({
                        CLAVE: imp.CLAVE_IMPUESTO,
                        CLAVE_TC: imp.CLAVE_TC,
                        VALOR: imp.VALOR,
                        TIPO_FACTOR: imp.TIPO_FACTOR
                    }))
                });
                return acc;
            }, []);

            let data = {
                DATA: transformedData
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/inventario/productos/carga_masiva/impuestos/', data);

            if(response.data.response === "success")
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "Aceptar", './?view=kubotix_inventario-tabla-productos')
            else
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar")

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
            appSearch.proveedor = '';
            appmodalwizard.colum_excel =[];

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

        obtener_id_producto:  async function(_sku)
        {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku='+_sku);
                return response.data.data.ID;
            }
            catch (error) {
                console.error(`Error al obtener el producto para SKU: ${_sku}`, error);
                return null;
            }
        },
        obtener_id_almacen:  async function(_nombre)
        {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/almacen_by_nombre/?nombre='+_nombre);
                return response.data.data.ID;
            }
            catch (error) {
                console.error(`Error al obtener clave del almacén: ${_nombre}`, error);
                return null;
            }
        },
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
            handler: function(_productos) {
                appSearch.total_de_resultados = _productos.length;
            },
            deep: true
        },
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },

    methods: {
        modal_capturar_sku: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalSku.limpiar_modal();
            appModalSku._index_producto = _index_producto;
            appModalSku._index_incidencia = _index_incidencia;
            appModalSku._producto = _producto;
            $("#vue-modal-capturar-sku").modal('show');
        },
        fix_sku: async function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            apms = appModalSku;

            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].SKU = apms.sku;
            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + apms.sku);
            response = response.data;
            Vue.set(this.productos_en_lista[apms._index_producto], 'NOMBRE_PRODUCTO', response.data.NOMBRE_PRODUCTO);
            this.redefinir_filas();
            $("#vue-modal-capturar-sku").modal('hide');
        },
        modal_capturar_nombre_almacen: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalNombreAlmacen.limpiar_modal();
            appModalNombreAlmacen._index_producto = _index_producto;
            appModalNombreAlmacen._index_incidencia = _index_incidencia;
            appModalNombreAlmacen._producto = _producto;
            $("#vue-modal-capturar-nombre-almacen").modal('show');
        },
        fix_nombre_almacen: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            apms = appModalNombreAlmacen;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].NOMBRE_ALMACEN = apms.nombre_almacen;
            this.redefinir_filas();
            $("#vue-modal-capturar-nombre-almacen").modal('hide');
        },
        fix_producto_existente: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[_index_producto].INCIDENCIAS[_index_incidencia].RESUELTO = true;
            // this.productos_en_lista[_index_producto].NOMBRE_ALMACEN = apms.nombre_almacen;
            this.redefinir_filas();
        },
        // Valores para impuestos
        modal_capturar_iva: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalIVA.limpiar_modal();
            appModalIVA._index_producto = _index_producto;
            appModalIVA._index_incidencia = _index_incidencia;
            appModalIVA._producto = _producto;
            $("#vue-modal-capturar-iva").modal('show');
        },
        fix_iva: async function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de sku
        {
            apms = appModalIVA;
            if(apms.tipo_factor === "Exento" && (apms.iva && apms.tipo_factor))
            {
                let impuesto = {
                    VALOR: 0,
                    CLAVE_IMPUESTO: "002",
                    CLAVE_TC: 1,
                    TIPO_FACTOR: apms.tipo_factor
                };

                this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
                this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
                this.productos_en_lista[apms._index_producto].IVA = apms.iva;

                this.productos_en_lista[apms._index_producto].IMPUESTOS.push(impuesto);
            }
            else
            {
                if (apms.iva) {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=IVA&valor=' + apms.iva);
                    response = response.data;
                    if(response.response == "success"){
                        const tc = response.datum;
                        let impuesto = {
                            VALOR: apms.iva,
                            CLAVE_IMPUESTO: "002",
                            CLAVE_TC: tc,
                            TIPO_FACTOR: apms.tipo_factor
                        };

                        this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
                        this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
                        this.productos_en_lista[apms._index_producto].IVA = apms.iva;

                        this.productos_en_lista[apms._index_producto].IMPUESTOS.push(impuesto);
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion("Error", "El valor ingresado no coincide con el IVA", "error", "Aceptar");
                    }
                }
                
            }
            this.redefinir_filas();
            $("#vue-modal-capturar-iva").modal('hide');
            apms.limpiar_modal();
        },
        modal_capturar_isr: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalISR.limpiar_modal();
            appModalISR._index_producto = _index_producto;
            appModalISR._index_incidencia = _index_incidencia;
            appModalISR._producto = _producto;
            $("#vue-modal-capturar-isr").modal('show');
        },
        fix_isr: async function(_index_producto, _index_incidencia, _producto)
        {
            apms = appModalISR;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].ISR = apms.isr;

            if (apms.isr) {
                response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=ISR&valor=' + apms.isr);
                response = response.data;
                if(response.response == "success"){
                    const tc = response.datum;
                    let impuesto = {
                        VALOR: apms.isr,
                        CLAVE_IMPUESTO: "001",
                        CLAVE_TC: tc
                    };
                    this.productos_en_lista[apms._index_producto].IMPUESTOS.push(impuesto);
                }
            }
            this.redefinir_filas();
            $("#vue-modal-capturar-isr").modal('hide');
        },
        modal_capturar_ieps: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalIEPS.limpiar_modal();
            appModalIEPS._index_producto = _index_producto;
            appModalIEPS._index_incidencia = _index_incidencia;
            appModalIEPS._producto = _producto;
            $("#vue-modal-capturar-ieps").modal('show');
        },
        fix_ieps: async function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de IEPS
        {
            apms = appModalIEPS;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].IEPS = apms.ieps;

            if (apms.ieps) {
                response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=IEPS&valor=' + apms.ieps);
                response = response.data;
                if(response.response == "success"){
                    const tc = response.datum;
                    let impuesto = {
                        VALOR: apms.ieps,
                        CLAVE_IMPUESTO: "003",
                        CLAVE_TC: tc
                    };
                    this.productos_en_lista[apms._index_producto].IMPUESTOS.push(impuesto);
                }
            }
            this.redefinir_filas();
            $("#vue-modal-capturar-ieps").modal('hide');
        },

        modal_capturar_iva50: async function(_index_producto, _index_incidencia, _producto)
        {
            appModalIVA50.limpiar_modal();
            appModalIVA50._index_producto = _index_producto;
            appModalIVA50._index_incidencia = _index_incidencia;
            appModalIVA50._producto = _producto;
            $("#vue-modal-capturar-iva50").modal('show');
        },
        fix_iva50: function(_index_producto, _index_incidencia, _producto) //Método para arreglar la incidencia de iva 50%
        {
            apms = appModalIVA50;
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].IVA50 = apms.iva50;

            if (apms.iva50) {
                const tc = 4;
                let impuesto = {
                    VALOR: apms.iva50,
                    CLAVE_IMPUESTO: null,
                    CLAVE_TC: tc
                };
                this.productos_en_lista[apms._index_producto].IMPUESTOS.push(impuesto);
            }
            this.redefinir_filas();
            $("#vue-modal-capturar-iva50").modal('hide');
        },
        modal_capturar_producto_servicio: async function(_index_producto, _index_incidencia, _producto) {
            appModalProducto.limpiar_modal();
            appModalProducto._index_producto = _index_producto;
            appModalProducto._index_incidencia = _index_incidencia;
            appModalProducto._producto = _producto;
            $("#vue-modal-capturar-producto-servicio").modal('show');
        },
        fix_producto_servicio: function(_index_producto, _index_incidencia, _producto) {
            apms = appModalProducto;

            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].PRODUCTO_SERVICIO = apms.producto_servicio;
            this.redefinir_filas();
            $("#vue-modal-capturar-producto-servicio").modal('hide');
        },

        modal_capturar_unidad_medida: async function(_index_producto, _index_incidencia, _producto) {
            appModalUnidad.limpiar_modal();
            appModalUnidad._index_producto = _index_producto;
            appModalUnidad._index_incidencia = _index_incidencia;
            appModalUnidad._producto = _producto;
            $("#vue-modal-capturar-unidad-medida").modal('show');
        },
        fix_unidad_medida: function(_index_producto, _index_incidencia, _producto) {
            apms = appModalUnidad;

            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].UNIDAD_MEDIDA = apms.unidad_medida;
            this.redefinir_filas();
            $("#vue-modal-capturar-unidad-medida").modal('hide');
        },

        modal_capturar_objeto_impuesto: async function(_index_producto, _index_incidencia, _producto) {
            appModalObjeto.limpiar_modal();
            appModalObjeto._index_producto = _index_producto;
            appModalObjeto._index_incidencia = _index_incidencia;
            appModalObjeto._producto = _producto;
            $("#vue-modal-capturar-objeto-impuesto").modal('show');
        },
        fix_objeto_impuesto: function(_index_producto, _index_incidencia, _producto) {
            apms = appModalObjeto;

            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].CLASS = "fixed-row";
            this.productos_en_lista[apms._index_producto].INCIDENCIAS[apms._index_incidencia].RESUELTO = true;
            this.productos_en_lista[apms._index_producto].OBJETO_IMPUESTO = apms.objeto_impuesto;

            this.redefinir_filas();
            $("#vue-modal-capturar-objeto-impuesto").modal('hide');
        },
        descartar_registro: function(_index_producto)
        {
            this.productos_en_lista[_index_producto].INCIDENCIAS = this.productos_en_lista[_index_producto].INCIDENCIAS.map((incidencia) => {
                return {
                    ...incidencia,
                    CLASS: 'fixed-row',
                    RESUELTO: true,
                    CODIGO: 0,
                    DESCARTADO: true,
                };
            });
            this.productos_en_lista[_index_producto].RESUELTO = true;
            this.productos_en_lista[_index_producto].DESCARTADO = true;
            this.redefinir_filas();
        },

        redefinir_filas: function()
        {
            this.productos_cargar = [];
            this.productos_registrar_categoria = [];
            let todo_ok = true;

            for (let producto of this.productos_en_lista)
            {
                if (producto.INCIDENCIA_GENERAL !== "success-row" && producto.INCIDENCIA_GENERAL !== "discarded-row")
                {
                    let incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "danger-row");

                    if (!incidencia)
                    {
                        incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "warning-row");

                        if (!incidencia)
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
                    resuelto &= producto.INCIDENCIAS[i].RESUELTO;


                if (resuelto)
                {
                    producto.RESUELTO = true;
                    let prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 4);

                    if (prod)
                        this.productos_registrar_categoria.push(producto);
                    else
                    {
                        prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 0);

                        if (!prod)
                        {
                            this.productos_cargar.push(producto);
                        }
                    }
                }

                todo_ok &= producto.RESUELTO;
            }
            appSearch.btn_guardar_enabled = todo_ok;
        },

        procesar_productos: async function()
        {
            const CODIGO_INCIDENCIA = {
                                        TODO_BIEN: 1,
                                        SKU_VACIO: 2,
                                        PRODUCTO_EXISTE: 3,
                                        PRODUCTO_NO_EXISTE: 4,
                                        ALMACEN_EXISTE: 5,
                                        ALMACEN_NO_EXISTE: 6,
                                        IMPUESTO_EXISTE: 7,
                                        IMPUESTO_NO_EXISTE: 8,
                                        PRODUCTO_SERVICIO_EXISTE: 9,
                                        PRODUCTO_SERVICIO_NO_EXISTE: 10,
                                        UNIDAD_MEDIDA_EXISTE: 11,
                                        UNIDAD_MEDIDA_NO_EXISTE: 12,
                                        OBJETO_IMPUESTO_EXISTE: 13,
                                        OBJETO_IMPUESTO_NO_EXISTE: 14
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
                let validar_todos_impuestos_correcto = true;
                let productoProcesado = { ...producto };

                let response;
                productoProcesado.RESUELTO = false;
                productoProcesado.INCIDENCIAS = [];
                productoProcesado.IMPUESTOS = [];
                let id_producto;


                // Validar SKU
                if (!productoProcesado.SKU || productoProcesado.SKU.trim() === "" || productoProcesado.SKU === "undefined")
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.SKU_VACIO, CLASS: "danger-row", MENSAJE: "Falta SKU", RESUELTO: false, EVENTO: this.modal_capturar_sku, TEXTO_ITEM: "Capturar SKU"});

                // Validar Nombre de Almacén
                if (!productoProcesado.NOMBRE_ALMACEN || productoProcesado.NOMBRE_ALMACEN.trim() === "" || productoProcesado.NOMBRE_ALMACEN === "undefined")
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.ALMACEN_NO_EXISTE, CLASS: "danger-row", MENSAJE: "Falta almacen", RESUELTO: false, EVENTO: this.modal_capturar_nombre_almacen, TEXTO_ITEM: "Capturar almacen" });

                // Validar SKU en el sistema
                if (productoProcesado.SKU)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/producto_by_sku/?sku=' + productoProcesado.SKU.trim());
                    response = response.data;
                    if (response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_EXISTE, CLASS: "discarded-row", MENSAJE: "Producto cargado correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                        id_producto = response.data.ID;
                        productoProcesado.NOMBRE_PRODUCTO = response.data.NOMBRE_PRODUCTO;
                    }
                    else
                    {
                        // sku no existe, entonces false para descartar el registro
                        sku_existe = false;
                    }

                }

                // Validar Almacén en el sistema
                if (productoProcesado.NOMBRE_ALMACEN)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/almacen_by_nombre/?nombre=' + productoProcesado.NOMBRE_ALMACEN.trim());
                    response = response.data;
                    todos_alm=false;

                    if(productoProcesado.NOMBRE_ALMACEN.trim() === "TODOS LOS ALMACENES")
                        todos_alm=true;

                    if (response.response === "success" || todos_alm)
                    {

                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.ALMACEN_EXISTE, CLASS: "discarded-row", MENSAJE: "Almacen cargado correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                        if(!todos_alm)
                        {
                            response_existencia_imp = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto_producto/?ID_PRODUCTO=' + id_producto + '& ID_ALMACEN=' + response.data.ID);
                            response_existencia_imp = response_existencia_imp.data;
                            if(response_existencia_imp.response === "success")
                            {
                                productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_EXISTE, CLASS: "warning-row", MENSAJE: "Los impuestos para este producto en este almacén ya están registrados y se podrán actualizar", RESUELTO: false, EVENTO: this.fix_producto_existente, TEXTO_ITEM: "Permitir actualización de impuesto" });
                                validar_todos_impuestos_correcto = false;
                            }
                        }
                    }
                    else
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.ALMACEN_NO_EXISTE, CLASS: "warning-row", MENSAJE: "El almacen no existe", RESUELTO: false, EVENTO: this.modal_capturar_nombre_almacen, TEXTO_ITEM: "Capturar almacen" });
                }

                // Validar Impuestos
                if (productoProcesado.IVA)
                {
                    //Verificar si el iva es de tipo numerico o string
                    let valid_iva = Number(productoProcesado.IVA);
                    if(isNaN(valid_iva))
                    {
                        let iva = productoProcesado.IVA.trim().toLowerCase();
                        
                        if(iva === "exento")
                        {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.TODO_BIEN, CLASS: "discarded-row", MENSAJE: "Producto exento de IVA", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });

                            //Agregar impuesto exento
                            let impuesto = {};
                            impuesto.VALOR = 0;
                            impuesto.CLAVE_IMPUESTO = "002";
                            impuesto.CLAVE_TC = 1;
                            impuesto.TIPO_FACTOR = "Exento";

                            productoProcesado.IMPUESTOS.push(impuesto);
                        }
                        else
                        {
                            productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "El valor del iva ingresado está en formato incorrecto", RESUELTO: false, EVENTO: this.modal_capturar_iva, TEXTO_ITEM: "Capturar IVA" });
                            validar_todos_impuestos_correcto = false;
                        }
                    }
                    else
                    {
                            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=IVA&valor=' + productoProcesado.IVA);
                            response = response.data;
                            const tc = response.datum;
                            if (response.response !== "success")
                            {
                                productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Valor ingresado no coincide con IVA", RESUELTO: false, EVENTO: this.modal_capturar_iva, TEXTO_ITEM: "Capturar IVA" });
                                validar_todos_impuestos_correcto = false;
                            }
                            else
                            {   //  EN ESTA PARTE AGREGARMOS IMPUESTOS AL ARREGLO EN CADA PRODUCTO
                                let impuesto = {};
                                impuesto.VALOR = productoProcesado.IVA;
                                impuesto.CLAVE_IMPUESTO = "002";
                                impuesto.TIPO_FACTOR = "Tasa";
                                impuesto.CLAVE_TC = tc;
                                productoProcesado.IMPUESTOS.push(impuesto);
                            }
                    }
                }

                // if (productoProcesado.ISR)
                // {
                //     response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=ISR&valor=' + productoProcesado.ISR);
                //     response = response.data;
                //     const tc = response.datum;
                //     if (response.response !== "success")
                //     {
                //         productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Valor ingresado no coincide con ISR", RESUELTO: false, EVENTO: this.modal_capturar_isr, TEXTO_ITEM: "Capturar ISR" });
                //         validar_todos_impuestos_correcto = false;
                //     }
                //     else
                //     {
                //         let impuesto = {};
                //         impuesto.VALOR = productoProcesado.ISR;
                //         impuesto.CLAVE_IMPUESTO = "001";
                //         impuesto.CLAVE_TC = tc;

                //         productoProcesado.IMPUESTOS.push(impuesto);
                //     }
                // }
                // if (productoProcesado.IEPS)
                // {
                //     response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=IEPS&valor=' + productoProcesado.IEPS);
                //     response = response.data;
                //     const tc = response.datum;
                //     if (response.response !== "success")
                //     {
                //         productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Valor ingresado no coincide con IEPS", RESUELTO: false, EVENTO: this.modal_capturar_ieps, TEXTO_ITEM: "Capturar IEPS" });
                //         validar_todos_impuestos_correcto = false;
                //     }
                //     else
                //     {
                //         let impuesto = {};
                //         impuesto.VALOR = productoProcesado.IEPS;
                //         impuesto.CLAVE_IMPUESTO = "003";
                //         impuesto.CLAVE_TC = tc;
                //         productoProcesado.IMPUESTOS.push(impuesto);
                //     }
                // }
                // if (productoProcesado.IVA50)
                // {
                //     response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/verificar_impuesto/?impuesto=IVA Crédito aplicado del 50%&valor=' + productoProcesado.IVA50);
                //     response = response.data;
                //     const tc = response.datum;
                //     if (response.response !== "success")
                //     {
                //         productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Valor ingresado no coincide con IVA 50%", RESUELTO: false, EVENTO: this.modal_capturar_iva50, TEXTO_ITEM: "Capturar IVA 50%" });
                //         validar_todos_impuestos_correcto = false;
                //     }
                //     else{
                //         let impuesto = {};
                //         impuesto.VALOR = productoProcesado.IVA50;
                //         impuesto.CLAVE_IMPUESTO = null;
                //         impuesto.CLAVE_TC = tc;
                //         productoProcesado.IMPUESTOS.push(impuesto);
                //     }
                // }

                //validar producto o servicio
                if (!productoProcesado.PRODUCTO_SERVICIO || productoProcesado.PRODUCTO_SERVICIO === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_SERVICIO_NO_EXISTE, CLASS: "danger-row", MENSAJE: "Falta producto o servicio", RESUELTO: false, EVENTO: this.modal_capturar_producto_servicio, TEXTO_ITEM: "Capturar producto o servicio" });
                }

                // Validar producto o servicio en el sistema
                if (productoProcesado.PRODUCTO_SERVICIO)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/producto_servicio_filtrado/?busqueda=' + productoProcesado.PRODUCTO_SERVICIO);
                    response = response.data;

                    if (response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_SERVICIO_EXISTE, CLASS: "discarded-row", MENSAJE: "Producto Servicio cargada correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                    }
                    else
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.PRODUCTO_SERVICIO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Producto Servicio no existe", RESUELTO: false, EVENTO: this.modal_capturar_producto_servicio, TEXTO_ITEM: "Capturar producto o servicio" });
                }

                //validar unidad de medida
                if (!productoProcesado.UNIDAD_MEDIDA || productoProcesado.UNIDAD_MEDIDA === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.UNIDAD_MEDIDA_NO_EXISTE, CLASS: "danger-row", MENSAJE: "Falta unidad de medida", RESUELTO: false, EVENTO: this.modal_capturar_unidad_medida, TEXTO_ITEM: "Capturar unidad de medida" });
                }

                // Validar unidad de medida en el sistema
                if (productoProcesado.UNIDAD_MEDIDA)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/unidad_producto_filtrado/?busqueda=' + productoProcesado.UNIDAD_MEDIDA);
                    response = response.data;

                    if (response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.UNIDAD_MEDIDA_EXISTE, CLASS: "discarded-row", MENSAJE: "Unidad de medida cargada correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                    }
                    else
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.UNIDAD_MEDIDA_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Unidad de medida no existe", RESUELTO: false, EVENTO: this.modal_capturar_unidad_medida, TEXTO_ITEM: "Capturar unidad de medida" });
                    }
                }

                //validar objeto de impuesto

                if (!productoProcesado.OBJETO_IMPUESTO || productoProcesado.OBJETO_IMPUESTO === "undefined")
                {
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.OBJETO_IMPUESTO_NO_EXISTE, CLASS: "danger-row", MENSAJE: "Falta objeto de impuesto", RESUELTO: false, EVENTO: this.modal_capturar_objeto_impuesto, TEXTO_ITEM: "Capturar objeto de impuesto" });
                }

                // Validar objeto de impuesto en el sistema

                if (productoProcesado.OBJETO_IMPUESTO)
                {
                    response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/objeto_impuesto_filtrado/?busqueda=' + productoProcesado.OBJETO_IMPUESTO);
                    response = response.data;

                    if (response.response === "success")
                    {
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.OBJETO_IMPUESTO_EXISTE, CLASS: "discarded-row", MENSAJE: "Objeto de impuesto cargada correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });
                    }
                    else
                        productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.OBJETO_IMPUESTO_NO_EXISTE, CLASS: "warning-row", MENSAJE: "Objeto de impuesto no existe", RESUELTO: false, EVENTO: this.modal_capturar_objeto_impuesto, TEXTO_ITEM: "Capturar objeto de impuesto" });
                }


                // Si todos los impuestos son correctos
                if (validar_todos_impuestos_correcto)
                    productoProcesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.IMPUESTO_EXISTE, CLASS: "discarded-row", MENSAJE: "Todos los impuestos cargados correctamente", RESUELTO: true, EVENTO: null, TEXTO_ITEM: "No hay acciones para realizar" });

                // Determinar la incidencia general más crítica
                let incidenciaGeneral = "success-row";
                for (let incidencia of productoProcesado.INCIDENCIAS)
                {
                    if (CLASES_PRIORIDAD[incidencia.CLASS] > CLASES_PRIORIDAD[incidenciaGeneral])
                        incidenciaGeneral = incidencia.CLASS;
                }

                productoProcesado.INCIDENCIA_GENERAL = incidenciaGeneral;

                // Eliminar duplicados antes de agregar el producto
                if (productoProcesado.NOMBRE_ALMACEN === "TODOS LOS ALMACENES")
                {
                    // Eliminar todos los registros con el mismo SKU
                    this.productos_en_lista = this.productos_en_lista.filter(p => p.SKU !== productoProcesado.SKU);
                }
                else
                {
                    // Eliminar registros con el mismo SKU y NOMBRE_ALMACEN
                    this.productos_en_lista = this.productos_en_lista.filter(p =>
                        !(p.SKU === productoProcesado.SKU && p.NOMBRE_ALMACEN === productoProcesado.NOMBRE_ALMACEN)
                    );
                }

                // Agregar el producto procesado a la lista
                let producto_agregar = productoProcesado;
                this.productos_en_lista.push(producto_agregar);

                // SKU no existe? entonces hay que descartar el registro
                if (!sku_existe)
                {
                    toastr.warning("El SKU no existe, se descartará el registro");
                    this.descartar_registro(index_producto);
                }
            }
            this.redefinir_filas();
            desbloquear_elemento('body');
        }
    },
});

//Si se usa
var appModalSku = new Vue({
    el: '#vue-modal-capturar-sku',
    vuetify: new Vuetify(),
    data: {
        sku: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_productos: [],
    },
    mounted: function () {
        this.obtener_productos();
    },
    methods: {
        obtener_productos: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/catalogo_productos/`);
                this.todos_productos = response.data.data;
            } catch (error) {
                console.error("Error al obtener los productos:", error);
            }
        },
        limpiar_modal: function() {
            this.sku = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_sku: function() {
            app.fix_sku();
        },
        cerrar_modal: function() {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalNombreAlmacen = new Vue({
    el: '#vue-modal-capturar-nombre-almacen',
    vuetify: new Vuetify(),
    data: {
        nombre_almacen: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_almacenes: [],
    },
    mounted: function () {
        this.obtener_almacenes();
    },
    methods: {
        obtener_almacenes: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/all_almacenes/`);
                this.todos_almacenes = response.data.data;
            } catch (error) {
                console.error("Error al obtener los almacenes:", error);
            }
        },
        limpiar_modal: function() {
            this.nombre_almacen = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_nombre_almacen: function() {
            app.fix_nombre_almacen();
        },
        cerrar_modal: function() {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

// Impuestos
var appModalIVA = new Vue({
    el: '#vue-modal-capturar-iva',
    vuetify: new Vuetify(),
    data: {
        iva: null,
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_iva: [],
        list_tipo_factor: [],
        tipo_factor: null
    },
    watch:{
        tipo_factor: {
            handler: function (_val) {
                if(_val != null)
                {
                    if(_val.trim() == "Exento")
                    {
                        this.iva = "Exento";
                        this.tipo_factor = "Exento";
                    }
                    else
                    {
                        this.iva = null;
                    }
                }
            },
            deep: true
        }  
    },
    mounted: function () {
        this.obtener_iva();
        this.get_all_tipo_factor();
    },
    methods: {
        obtener_iva: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_tasa_cuota_by_impuesto/?objeto_impuesto=IVA`);
                this.todos_iva = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener IVA:", error);
            }
        },

        get_all_tipo_factor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_tipo_factor/');
            this.list_tipo_factor = response.data.data;
        },

        limpiar_modal: function()
        {
            this.iva = null;
            this.tipo_factor = null;
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_iva: function()
        {
            if (this.tipo_factor == "" || this.tipo_factor == null)
            {
                return toastr.warning("Seleccione un tipo de factor");
            }
            else if (this.iva == "" || this.iva == null)
            {
                return toastr.warning("Ingrese un valor de IVA");
            }
            
            app.fix_iva();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalISR = new Vue({
    el: '#vue-modal-capturar-isr',
    vuetify: new Vuetify(),
    data: {
        isr: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_isr: [],
    },
    mounted: function () {
        this.obtener_isr();
    },
    methods: {
        obtener_isr: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_tasa_cuota_by_impuesto/?objeto_impuesto=ISR`);
                this.todos_isr = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener ISR:", error);
            }
        },
        limpiar_modal: function()
        {
            this.iva = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_isr: function()
        {
            app.fix_isr();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalIEPS = new Vue({
    el: '#vue-modal-capturar-ieps',
    vuetify: new Vuetify(),
    data: {
        ieps: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_ieps: [],
    },
    mounted: function (){
        this.obtener_ieps();
    },
    methods: {
        obtener_ieps: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_tasa_cuota_by_impuesto/?objeto_impuesto=IEPS`);
                this.todos_ieps = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener IEPS:", error);
            }
        },
        limpiar_modal: function()
        {
            this.ieps = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_ieps: function()
        {
            app.fix_ieps();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalIVA50 = new Vue({
    el: '#vue-modal-capturar-iva50',
    vuetify: new Vuetify(),
    data: {
        iva50: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_iva50: [],
    },
    mounted: function (){
        this.obtener_iva50();
    },
    methods: {
        obtener_iva50: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/get_tasa_cuota_by_impuesto/?objeto_impuesto=IVA Crédito aplicado del 50%`);
                this.todos_iva50 = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener IVA 50%:", error);
            }
        },
        limpiar_modal: function()
        {
            this.iva50 = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_iva50: function()
        {
            app.fix_iva50();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalProducto = new Vue({
    el: '#vue-modal-capturar-producto-servicio',
    vuetify: new Vuetify(),
    data: {
        producto_servicio: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_productos_servicios: [],
    },
    mounted: function (){
        this.obtener_producto_servicio();
    },
    methods: {
        obtener_producto_servicio: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/producto_servicio/?busqueda=${this.producto_servicio}`);
                this.todos_productos_servicios = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener IVA 50%:", error);
            }
        },
        limpiar_modal: function()
        {
            this.producto_servicio = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_producto_servicio: function()
        {
            app.fix_producto_servicio();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalUnidad = new Vue({
    el: '#vue-modal-capturar-unidad-medida',
    vuetify: new Vuetify(),
    data: {
        unidad_medida: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todas_unidades_medida: [],
    },
    mounted: function (){
        this.obtener_unidad_medida();
    },
    methods: {
        obtener_unidad_medida: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/unidad_producto/`);
                this.todas_unidades_medida = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener UNIDAD DE MEDIDA:", error);
            }
        },
        limpiar_modal: function()
        {
            this.unidad_medida = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_unidad_medida: function()
        {
            app.fix_unidad_medida();
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalObjeto = new Vue({
    el: '#vue-modal-capturar-objeto-impuesto',
    vuetify: new Vuetify(),
    data: {
        objeto_impuesto: '',
        _index_producto: '',
        _index_incidencia: '',
        _producto: '',
        todos_objetos_impuesto: [],
    },
    mounted: function (){
        this.obtener_objeto_impuesto();
    },
    methods: {
        obtener_objeto_impuesto: async function()
        {
            try
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/objeto_impuesto/`);
                this.todos_objetos_impuesto = response.data.data;
            }
            catch (error)
            {
                console.error("Error al obtener UNIDAD DE MEDIDA:", error);
            }
        },
        limpiar_modal: function()
        {
            this.objeto_impuesto = '';
            this._index_producto = '';
            this._index_incidencia = '';
            this._producto = '';
        },
        elegir_objeto_impuesto: function()
        {
            app.fix_objeto_impuesto();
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
        progressWidth: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        check_categoria: false,
        //Configuración paso 2
        cell_producto: '',
        cell_sku: '',
        cell_iva: '',
        cell_isr: '',
        cell_ieps: '',
        cell_iva_50: '',
        cell_producto_servicio: '',
        cell_unidad_medida: '',
        cell_objeto_impuesto: '',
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
            this.cell_producto = '';
            this.cell_sku = '';
            this.cell_iva = '';
            this.cell_isr = '';
            this.cell_ieps = '';
            this.cell_iva_50 = '';
            this.cell_producto_servicio = '';
            this.cell_unidad_medida =  '';
            this.cell_objeto_impuesto = '';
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
                            window.location.href = "./?view=kubotix_inventario-tabla-productos";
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
                cell_producto: ['libro','libros', 'producto' ,'productos', 'nombre del producto','nombre', 'nombres', 'titulo', 'titulos'],
                cell_sku: ['sku', 'código de producto', 'código'],
                cell_iva: ['iva'],
                cell_isr: ['isr'],
                cell_ieps: ['ieps'],
                cell_iva_50: ['iva 50%'],
                cell_producto_servicio: ['producto', 'servicio'],
                cell_unidad_medida: ['unidad de medida'],
                cell_objeto_impuesto: ['objeto de impuesto'],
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

            if(this.cell_producto.trim() != '')
                this.array_cells.push({VALOR: this.cell_producto, TEXTO: 'NOMBRE_ALMACEN'});

            if(this.cell_sku.trim() != '')
                this.array_cells.push({VALOR: this.cell_sku, TEXTO: 'SKU'});

            if(this.cell_iva.trim() != '')
                this.array_cells.push({VALOR: this.cell_iva, TEXTO: 'IVA'});

            if(this.cell_isr.trim() != '')
                this.array_cells.push({VALOR: this.cell_isr, TEXTO: 'ISR'});

            if(this.cell_ieps.trim() != '')
                this.array_cells.push({VALOR: this.cell_ieps, TEXTO: 'IEPS'});

            if(this.cell_iva_50.trim() != '')
                this.array_cells.push({VALOR: this.cell_iva_50, TEXTO: 'IVA50'});

            if(this.cell_producto_servicio.trim() !== '')
                this.array_cells.push({VALOR: this.cell_producto_servicio, TEXTO: 'PRODUCTO_SERVICIO'});

            if(this.cell_unidad_medida.trim() !== '')
                this.array_cells.push({VALOR: this.cell_unidad_medida, TEXTO: 'UNIDAD_MEDIDA'});

            if(this.cell_objeto_impuesto.trim() !== '')
                this.array_cells.push({VALOR: this.cell_objeto_impuesto, TEXTO: 'OBJETO_IMPUESTO'});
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
