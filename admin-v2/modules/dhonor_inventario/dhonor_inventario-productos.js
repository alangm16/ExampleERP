axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

function bloquear_elemento(_obj, _overlayColor, _opacity, _state, _message)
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
}

function desbloquear_elemento(_obj)
{
    KTApp.unblock(_obj);
}

Vue.filter('checkEmpty', function (value) {
    if (!value) {
        return "-";
    }
    return value;
});

Vue.filter('moneda', function (value) {
    if (!value) {
        return "-";
    }
    return '$' + parseFloat(value).toFixed(2);
});


var appModalInsertEdit = new Vue({
    el: "#vue-modal-insertar-editar",
    vuetify: new Vuetify(),
    data: {
        todas_categorias: [],
        lista_proveedores: [],
        kt_img_producto:null,

        opcion:"",
        ID:"",
        SKU: "",
        IMAGEN: "",
        CATEGORIA: "",
        PROVEEDOR: "",
        NOMBRE: "",
        TIPO_PRODUCTO: "",
        PRECIO_VENTA: "",
        
        // Características del producto (dinámicas)
        caracteristicas: [],
        caracteristicas_eliminadas: [],
        
        // Tallas del producto
        tallas_seleccionadas: [],
        tallas_disponibles: [],

        // insumos del producto
        insumos: [],
        insumos_disponibles: [],

        // unidades de medida
        unidades_medida_disponibles: [],

        // Limitaciones de Stock del producto
        STOCK_MINIMO: "",
        STOCK_MAXIMO: "",
    },
    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
    },
    methods: {
        valida_sku: async function(){
            let th = this;
            if (th.opcion == "insertar"){
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/get_producto_by_sku/?sku='+th.SKU);
                if (response.data.response == "success" && response.data.data) {
                    th.limpiar_campos();
                    Swal.fire({
                        title: "¡Atención!",
                        text: "Ya existe un producto con este SKU",
                        icon: "warning",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.SKU = "";
                        }
                    });
                }
            }
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/catalogos/categorias/all/');
            th.todas_categorias = response.data.data;
        },
        get_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/compras/proveedores/all/');
            th.lista_proveedores = response.data.data; 
        },

        get_all_insumos: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/insumos/');
            th.insumos_disponibles = response.data.data;
        },

        get_all_unidades_medida: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/catalogos/unidades_medida/all/');
            th.unidades_medida_disponibles = response.data.data;
        },

        agregar_insumo: function() {
            this.insumos.push({
                id: null,
                sku: "",
                nombre: "",
                cantidad_necesaria: 0,
                id_unidad_medida: null,
                es_opcional: "0"
            });
        },

        eliminar_insumo: function(index) {
            this.insumos.splice(index, 1);
        },

        // Función para obtener insumos disponibles excluyendo los ya seleccionados
        obtener_insumos_disponibles_para: function(insumoActual) {
            return this.insumos_disponibles.filter(disponible => {
                // Incluir el insumo si no está seleccionado por otros O si es el mismo insumo actual
                const yaSeleccionado = this.insumos.find(insumo => 
                    insumo.id == disponible.id && insumo !== insumoActual
                );
                return !yaSeleccionado;
            });
        },

        seleccionar_insumo: function(insumo, id_seleccionado) {
            if (id_seleccionado) {
                // Buscar el insumo seleccionado en la lista de insumos disponibles
                const insumoSeleccionado = this.insumos_disponibles.find(item => item.id == id_seleccionado);
                if (insumoSeleccionado) {
                    insumo.nombre = insumoSeleccionado.nombre;
                    insumo.sku = insumoSeleccionado.sku;
                }
            } else {
                insumo.id = null;
                insumo.nombre = "";
                insumo.sku = "";
            }
        },

        limpiar_campos: function () {
            this.ID = "";
            this.SKU =  "";
            this.CATEGORIA =  "";
            this.PROVEEDOR =  "";
            this.NOMBRE =  "";
            this.TIPO_PRODUCTO = "";
            this.PRECIO_VENTA = "";
            this.IMAGEN = "";
            
            // Limpiar características
            this.caracteristicas = [];
            this.caracteristicas_eliminadas = [];
            
            // Limpiar tallas
            this.tallas_seleccionadas = [];

            // Limpiar insumos
            this.insumos = [];

            // Limpiar limitaciones de stock
            this.STOCK_MINIMO = "";
            this.STOCK_MAXIMO = "";

            this.kt_img_producto.cancel.click();
        },
        subir_imagen: function(imagen_){
            let formData = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0) {
                return;
            }

            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;   
            var newFile = new File([imagen[0]], newName, {type: "image/webp", lastModified: imagen[0].lastModified});
            if (imagen.length > 0) {
                formData.append('myFile', newFile);
            }

            return axios.post(GLOBAL_APISERVER + `/private/dhonor/inventario/upload_by_name/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    return response.data.filename
                } else {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        guardar: async function(){
            let th = this;

            if(document.querySelector(`[name="input_imagen_producto"]`).files.length !== 0) {
                th.IMAGEN = await th.subir_imagen("input_imagen_producto");
            }

            let send_data = {
                ID_PRODUCTO : this.ID,
                SKU : this.SKU,
                ID_CATEGORIA : this.CATEGORIA,
                ID_PROVEEDOR : this.PROVEEDOR,
                NOMBRE : this.NOMBRE,
                TIPO_PRODUCTO: this.TIPO_PRODUCTO,
                PRECIO_VENTA: this.PRECIO_VENTA,
                STOCK_MINIMO: this.STOCK_MINIMO,
                STOCK_MAXIMO: this.STOCK_MAXIMO,
                
                // Características del producto
                caracteristicas: this.caracteristicas,
                caracteristicas_eliminadas: this.caracteristicas_eliminadas,

                // Insumos del producto
                insumos: this.insumos,

                // Tallas del producto
                tallas: this.tallas_seleccionadas
            };
            
            
            if (th.IMAGEN) {
                send_data.IMAGEN = th.IMAGEN;
            }

            // console.log('=== ESTADO FINAL ANTES DE GUARDAR ===');
            // console.log('Datos completos a enviar:', send_data);
            if (th.opcion == "insertar"){
                delete send_data.caracteristicas_eliminadas;
                axios.post(GLOBAL_APISERVER +'/private/dhonor/inventario/productos_base/insert_producto/', send_data
                    ).then(async function(response) {
                        if(response.data.response === "success")
                        {                       
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "success",
                                confirmButtonText: "aceptar"
                            });

                            setTimeout(() => {
                                Swal.close();
                            }, 1500);

                            $("#vue-modal-insertar-editar").modal('hide');
                            await app.get_all_productos();
                        }
                        else{
                            Swal.fire({
                                title: response.data.title,
                                html:  response.data.message,
                                icon: response.data.response,
                                confirmButtonText: "aceptar"
                            });
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    }
                );
            }
            else if (th.opcion == "editar"){
                send_data.ID = th.ID;
                axios.put(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/update_producto/', send_data
                    ).then(async function(response) {
                        if(response.data.response === "success")
                        {                          
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "success",
                                confirmButtonText: "aceptar"
                            });

                            setTimeout(() => {
                                Swal.close();
                            }, 1500);

                            $("#vue-modal-insertar-editar").modal('hide');
                            await app.get_all_productos();
                        }
                        else{
                            Swal.fire({
                                title: response.data.title,
                                html:  response.data.message,
                                icon: response.data.response,
                                confirmButtonText: "aceptar"
                            });
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
        },
        ruta_a_imagen: function(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },
        
        // Métodos para manejar características dinámicas
        agregar_caracteristica: function() {
            this.caracteristicas.push({
                nombre: "",
                valor: ""
            });
        },
        
        eliminar_caracteristica: function(index) {
            this.caracteristicas_eliminadas.push(this.caracteristicas[index]);
            this.caracteristicas.splice(index, 1);
        },
        
        // Métodos para manejar tallas
        get_all_tallas: async function() {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/catalogos/tallas/all/');
            th.tallas_disponibles = response.data.data;
        },
        
        agregar_talla: function() {
            this.tallas_seleccionadas.push({
                id_talla: null,
                precio_adicional: 0
            });
        },
        
        eliminar_talla: function(index) {
            this.tallas_seleccionadas.splice(index, 1);
        }
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    vuetify: new Vuetify(),
    data: {
        busqueda:"",
        total_de_resultados:"",
        categoria: null,
        proveedor: null,
        tipo: null,
        todas_categorias:[],
        lista_proveedores:[]
    },
    mounted: async function () {
        this.get_all_categorias();
        this.get_all_proveedores();
    },
    watch: {
        categoria: function() {
            app.pagina_actual = 1;
            app.get_all_productos();
        },
        proveedor: function() {
            app.pagina_actual = 1;
            app.get_all_productos();
        },
        tipo: function() {
            app.pagina_actual = 1;
            app.get_all_productos();
        }
    },
    methods: {
        ejecutar_busqueda: async function(){
            app.pagina_actual = 1;
            await app.get_all_productos();
        },
        get_all_categorias: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/catalogos/categorias/all/');
            th.todas_categorias = response.data.data;
        },
        get_all_proveedores: async function(){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/compras/proveedores/all/');
            th.lista_proveedores = response.data.data;
        },
        show_modal_insertar: async function () {
            appModalInsertEdit.limpiar_campos();
            await appModalInsertEdit.get_all_categorias();
            await appModalInsertEdit.get_all_proveedores();
            await appModalInsertEdit.get_all_tallas();
            await appModalInsertEdit.get_all_insumos();
            await appModalInsertEdit.get_all_unidades_medida();
            appModalInsertEdit.opcion = "insertar";
            $("#modal-titulo").html('Nuevo producto');
            
            // Activar la tab de datos generales
            $('.nav-link[href="#tab_datos_generales"]').tab('show');
            
            $("#vue-modal-insertar-editar").modal("show");
        },
        limpiar_filtros: function() {
            this.categoria = null;
            this.proveedor = null;
            this.tipo = null;
            this.busqueda = "";
            app.pagina_actual = 1;
            app.get_all_productos();
        },

        // Función para abrir el modal de reportes con tipo predefinido
        abrir_modal_reportes: function(tipo) {
            appModalReportes.reporte_tipo = tipo;
            $("#vue-modal-reportes").modal("show");
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        productos: [],
        total_de_paginas:null,
        resultados_por_pagina:50,
        pagina_actual:1,
        cantidad_registros_elegida: 50,
        cantidades_registros: [1,10, 25, 50, 100]
    },
    mounted: function(){
        this.get_all_productos();
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_all_productos: async function() {
            let th = this;
            
            th.bloquear_elemento(document.body, '#000000', 0.2, null, "Cargando productos...");
            let url = GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/?p=' + th.pagina_actual + '&cantidad=' + th.cantidad_registros_elegida;
            
            // Agregar parámetros de filtro
            if(appSearch.categoria !== null && appSearch.categoria !== "") {
                url += '&c=' + appSearch.categoria;
            }
            if(appSearch.proveedor !== null && appSearch.proveedor !== "") {
                url += '&pr=' + appSearch.proveedor;
            }
            if(appSearch.tipo !== null && appSearch.tipo !== "") {
                url += '&t=' + appSearch.tipo;
            }
            if(appSearch.busqueda !== "" && appSearch.busqueda !== null) {
                url += '&busqueda=' + encodeURIComponent(appSearch.busqueda);
            }

            try {
                let response = await axios.get(url);

                if (response.data.response === "success") {
                    th.productos = response.data.data.map(producto => ({
                        ...producto,
                        mostrarCaracteristicas: false
                    }));
                    appSearch.total_de_resultados = response.data.total_registros;
                    th.total_de_paginas = response.data.total_paginas;
                    
                    th.$nextTick(() => {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                }
            } catch (error) {
                console.error('Error al cargar productos:', error);
                toastr.error('Error al cargar los productos');
            } finally {
                th.desbloquear_elemento(document.body);
            }
        },
        alternar_visibilidad: function (producto, event) 
        {
            if (producto.CARACTERISTICAS && producto.CARACTERISTICAS.length > 0)
            {
                this.$set(producto, 'mostrarCaracteristicas', event.target.checked);
            }
        },
        show_modal_editar: async function (_id) 
        {
            appModalInsertEdit.limpiar_campos();
            await appModalInsertEdit.get_all_categorias();
            await appModalInsertEdit.get_all_proveedores();
            await appModalInsertEdit.get_all_tallas();
            await appModalInsertEdit.get_all_insumos();
            await appModalInsertEdit.get_all_unidades_medida();
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/get_producto/?id='+_id);

            appModalInsertEdit.ID = response.data.data.ID_PRODUCTO;            
            appModalInsertEdit.SKU = response.data.data.SKU;
            appModalInsertEdit.CATEGORIA = response.data.data.ID_CATEGORIA;
            appModalInsertEdit.PROVEEDOR = response.data.data.ID_PROVEEDOR;
            appModalInsertEdit.NOMBRE = response.data.data.NOMBRE;
            appModalInsertEdit.TIPO_PRODUCTO = response.data.data.TIPO_PRODUCTO;
            appModalInsertEdit.PRECIO_VENTA = response.data.data.PRECIO_VENTA;
            appModalInsertEdit.STOCK_MINIMO = response.data.data.STOCK_MINIMO;
            appModalInsertEdit.STOCK_MAXIMO = response.data.data.STOCK_MAXIMO;
            appModalInsertEdit.IMAGEN = response.data.data.IMAGEN;
            
            // Cargar características
            appModalInsertEdit.caracteristicas = response.data.data.caracteristicas || [];
            
            // Cargar tallas
            appModalInsertEdit.tallas_seleccionadas = response.data.data.tallas || [];

            // Cargar insumos
            appModalInsertEdit.insumos = response.data.data.insumos || [];

            // Forzar actualización de la imagen si existe
            if (appModalInsertEdit.IMAGEN && appModalInsertEdit.kt_img_producto) {
                // Actualizar la imagen directamente en el DOM
                appModalInsertEdit.$nextTick(() => {
                    const ruta_imagen = appModalInsertEdit.ruta_a_imagen(appModalInsertEdit.IMAGEN);
                    
                    // Actualizar el background-image del wrapper
                    const imageWrapper = document.getElementById('image-wrapper-producto');
                    if (imageWrapper) {
                        imageWrapper.style.backgroundImage = `url(${ruta_imagen})`;
                    }
                });
            }


            appModalInsertEdit.opcion = "editar";
            $("#modal-titulo").html('Editar producto');
            
            // Activar la tab de datos generales
            $('.nav-link[href="#tab_datos_generales"]').tab('show');
            
            $("#vue-modal-insertar-editar").modal("show");
        },
        eliminar_registro: function(_id){
            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar este registro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(function(result) {
                if (result.value) {
                    axios.delete(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/delete_producto/?id='+_id
                        ).then(function(response) {
                            if(response.data.response == "success")
                            {
                                Swal.fire({ 
                                        title: response.data.title,
                                        html:  response.data.message,
                                        icon: response.data.response,
                                }).then(function(response){
                                    app.get_all_productos();
                                });
                            }
                            else
                            {
                                Swal.fire({
                                    title: response.data.title,
                                    html:  response.data.message,
                                    icon: response.data.response,
                                });
                            }
                        })
                        .catch(function(error){
                            Swal.fire({
                                title: "¡Error!",
                                html: "Mensaje: " + error,
                                icon: "error"
                            });
                        });                    
                }
            });
        },
        mover_pagina: async function(_p){
            this.bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.get_all_productos();
            this.desbloquear_elemento(document.body);
        },
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },
        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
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
        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        },
        
        show_modal_entrada_stock: async function(_id, _sku, _nombre) {
            appModalStock.ID_PRODUCTO_STOCK = _id;
            appModalStock.SKU_STOCK = _sku;
            appModalStock.NOMBRE_STOCK = _nombre;
            appModalStock.ALMACEN_STOCK = null;
            appModalStock.CANTIDAD_ENTRADA = null;
            appModalStock.EXISTENCIAS_ACTUALES = null;
            
            await appModalStock.get_all_almacenes();
            appModalStock.reset_validation();
            $("#vue-modal-entrada-stock").modal("show");
        },

        show_modal_cambiar_precio_almacen: async function(_id_producto, _sku, _nombre, _id_almacen, _nombre_almacen, _precio_actual)
        {
            appModalPrecio.ID_PRODUCTO_PRECIO = _id_producto;
            appModalPrecio.ID_ALMACEN_PRECIO = _id_almacen;
            appModalPrecio.SKU_PRECIO = _sku;
            appModalPrecio.NOMBRE_PRECIO = _nombre;
            appModalPrecio.NOMBRE_ALMACEN_PRECIO = _nombre_almacen;
            appModalPrecio.PRECIO_VENTA_ALMACEN_ACTUAL = _precio_actual || 0;
            appModalPrecio.PRECIO_VENTA_ALMACEN_NUEVO = _precio_actual || 0;
            $("#vue-modal-cambiar-precio-almacen").modal("show");
        },

        show_modal_merma: async function(_id_producto, _id_almacen, _sku, _nombre)
        {
            appModalMerma.abrir_modal(_id_producto, _id_almacen, _sku, _nombre);
            await appModalMerma.get_all_almacenes();
            $('#vue-modal-merma').modal('show');
        },
        
        cambiar_cantidad_registros: async function() {
            this.pagina_actual = 1;
            this.resultados_por_pagina = this.cantidad_registros_elegida;
            await this.get_all_productos();
        }
    },
});

var appModalStock = new Vue({
    el: '#vue-modal-entrada-stock',
    vuetify: new Vuetify(),
    data: {
        ID_PRODUCTO_STOCK: null,
        SKU_STOCK: "",
        NOMBRE_STOCK: "",
        ALMACEN_STOCK: null,
        CANTIDAD_ENTRADA: null,
        EXISTENCIAS_ACTUALES: null,
        todos_almacenes: []
    },
    methods: {
        get_all_almacenes: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/');
                if(response.data.response == "success" && response.data.data) {
                    this.todos_almacenes = response.data.data;
                } else {
                    this.todos_almacenes = [];
                }
            } catch(error) {
                console.error('Error al cargar almacenes:', error);
                this.todos_almacenes = [];
            }
        },
        
        get_existencias_actuales: async function() {
            if(this.ALMACEN_STOCK && this.ID_PRODUCTO_STOCK) {
                let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/inventario/productos_almacen/get_stock/?id_producto=${this.ID_PRODUCTO_STOCK}&id_almacen=${this.ALMACEN_STOCK}`);
                if(response.data.response == "success" && response.data.data) {
                    this.EXISTENCIAS_ACTUALES = response.data.data.STOCK_ACTUAL || 0;
                } else {
                    this.EXISTENCIAS_ACTUALES = 0;
                }
            }
            else
            {
                this.EXISTENCIAS_ACTUALES = null;
            }
        },
        
        reset_validation: function() {
            this.$nextTick(() => {
                // Resetear validación de Vuetify
                if(this.$refs && this.$refs.autocomplete) {
                    this.$refs.autocomplete.resetValidation();
                }
            });
        },
        
        entrada_stock: async function() {
            if(!this.ALMACEN_STOCK) {
                toastr.error("Por favor completa todos los campos obligatorios y asegúrate de que la cantidad sea mayor a 0");
                return;
            }
            let cantidad = parseFloat(this.CANTIDAD_ENTRADA);
            if (isNaN(cantidad)) {
                this.CANTIDAD_ENTRADA = 0;
            }

            let data = {
                ID_PRODUCTO: this.ID_PRODUCTO_STOCK,
                ID_ALMACEN: this.ALMACEN_STOCK,
                CANTIDAD: this.CANTIDAD_ENTRADA
            };
            
            let response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_almacen/entrada_stock/', data);
            
            if(response.data.response == "success") {
                toastr.success("Stock agregado correctamente");
                $("#vue-modal-entrada-stock").modal("hide");
                app.get_all_productos();
            } else {
                toastr.error(response.data.message);
            }
        }
    }
});

var appModalPrecio = new Vue({
    el: '#vue-modal-cambiar-precio-almacen',
    data: {
        ID_PRODUCTO_PRECIO: null,
        ID_ALMACEN_PRECIO: null,
        SKU_PRECIO: "",
        NOMBRE_PRECIO: "",
        NOMBRE_ALMACEN_PRECIO: "",
        PRECIO_VENTA_ALMACEN_ACTUAL: 0,
        PRECIO_VENTA_ALMACEN_NUEVO: null
    },
    methods: {
        cambiar_precio_almacen: async function()
        {
            if(!this.PRECIO_VENTA_ALMACEN_NUEVO || this.PRECIO_VENTA_ALMACEN_NUEVO < 0)
            {
                toastr.error("Por favor ingresa un precio válido");
                return;
            }

            let data = {
                ID_PRODUCTO: this.ID_PRODUCTO_PRECIO,
                ID_ALMACEN: this.ID_ALMACEN_PRECIO,
                PRECIO_VENTA_ALMACEN: this.PRECIO_VENTA_ALMACEN_NUEVO
            };

            bloquear_elemento('body', '#000000', 0.2, null, "Actualizando precio del almacén...");

            let response = await axios.put(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_almacen/update_precio_venta/', data);

            if(response.data.response == "success")
            {
                toastr.success("Precio del almacén actualizado correctamente");
                $("#vue-modal-cambiar-precio-almacen").modal("hide");
                app.get_all_productos();
            }
            else
            {
                toastr.error(response.data.message);
            }

            desbloquear_elemento();
        }
    }
});

var appModalReportes = new Vue({
    el: '#vue-modal-reportes',
    vuetify: new Vuetify(),
    data: {
        productos_excel : [],
        reporte_tipo: null,
        tipos_reporte: [
            { value: 'SOBRANTES', text: 'Productos Sobrantes' },
            { value: 'FALTANTES', text: 'Productos Faltantes' }
        ]
    },
    mounted: function() {
        // Agregar evento para limpiar el modal cuando se cierre
        $('#vue-modal-reportes').on('hidden.bs.modal', () => {
            this.resetear_modal();
        });
    },
    methods: {
        generar_reporte: async function() {
            if(!this.reporte_tipo) {
                toastr.error("Por favor selecciona un tipo de reporte");
                return;
            }
            
            let th = this;
            toastr.success("Generando reporte Excel...");
            
            // Bloquear la interfaz durante el proceso
            bloquear_elemento('body', '#000000', 0.2, null, null);
            
            try {
                // Configurar parámetros según el tipo de reporte
                let params;
                if (th.reporte_tipo === 'SOBRANTES') {
                    params = { fuera_maximo: 1 };  // Productos con stock por encima del máximo
                } else if (th.reporte_tipo === 'FALTANTES') {
                    params = { fuera_minimo: 1 };  // Productos con stock por debajo del mínimo
                }
                
                // Llamar al endpoint específico de stock fuera de rango
                await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/productos_base/stock_fuera_rango/', {
                    params: params 
                }).then(async function(response) {
                    if(response.data.response == "success" && response.data.data) {
                        if(response.data.data.length === 0) {
                            toastr.warning("No se encontraron productos para este tipo de reporte");
                            return;
                        }
                        
                        th.productos_excel = response.data.data;
                        
                        // Esperar a que Vue actualice el DOM
                        th.$nextTick(async function () {
                            let table = document.getElementById('tabla-reporte-productos');
                            
                            if (!table) {
                                console.error('No se encontró la tabla con ID: tabla-reporte-productos');
                                toastr.error('Error: No se pudo encontrar la tabla de reportes');
                                return;
                            }
                            
                            // Generar nombre del archivo con fecha y hora
                            const fechaActual = new Date();
                            const dia = fechaActual.getDate().toString().padStart(2, '0');
                            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
                            const anio = fechaActual.getFullYear();
                            const hora = fechaActual.getHours().toString().padStart(2, '0');
                            const minutos = fechaActual.getMinutes().toString().padStart(2, '0');
                            const nombreArchivo = `Reporte_Inventario_${th.reporte_tipo}_${dia}-${mes}-${anio}_${hora}h${minutos}m`;

                            // Convertir tabla a Excel
                            await TableToExcel.convert(table, {
                                name: nombreArchivo + ".xlsx",
                                sheet: {
                                    name: `Productos ${th.reporte_tipo}`
                                }
                            });
                            
                            toastr.success(`Reporte de productos ${th.reporte_tipo.toLowerCase()} descargado exitosamente`);
                        });
                    } else {
                        Swal.fire({
                            title: response.data.title || "Sin resultados",
                            html: response.data.message || "No se encontraron datos para el reporte seleccionado",
                            icon: response.data.response || "info",
                            confirmButtonText: "OK"
                        });
                    }
                });
                
            } catch(error) {
                console.error('Error al generar reporte:', error);
                Swal.fire({
                    title: "Error de proceso",
                    html: "No se pudo generar el reporte Excel. Error: <b>" + error.message + "</b>",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            } finally {
                // Desbloquear la interfaz
                desbloquear_elemento('body');
                $("#vue-modal-reportes").modal("hide");
            }
        },

        set_reporte_tipo: function(value) {
            this.reporte_tipo = value;
        },

        // Función para resetear el modal
        resetear_modal: function() {
            this.reporte_tipo = null;
            this.productos_excel = [];
        },

        // Función para limpiar datos al cerrar modal
        cerrar_modal: function() {
            this.resetear_modal();
            $("#vue-modal-reportes").modal("hide");
        },

        // Función para obtener fecha actual formateada
        obtener_fecha_actual: function() {
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear();
            const hora = fechaActual.getHours().toString().padStart(2, '0');
            const minutos = fechaActual.getMinutes().toString().padStart(2, '0');
            return `${dia}-${mes}-${anio}_${hora}h${minutos}m`;
        }
    
    }
});

var appModalMerma = new Vue(
{
    el: "#app-modal-merma",
    data: 
    {
        ID_PRODUCTO: null,
        ID_ALMACEN: null,
        SKU: "",
        NOMBRE: "",
        almacen: "",
        todos_almacenes: [],
        cantidad: 0,
        comentarios: "",
        loading: false,
        lista_archivos: [],
        control_numero_archivo: 0,
    },
    computed: 
    {
        formValido()
        {
            return this.ID_ALMACEN !== "" && this.ID_ALMACEN !== null && this.cantidad > 0 && this.comentarios && this.comentarios.trim() !== "";
        }
    },
    methods: 
    {
        get_all_almacenes: async function()
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/inventario/almacenes/?cantidad=1000');
                this.todos_almacenes = response.data.data;
            }
            catch (error)
            {
                Swal.fire(
                {
                    title: "Error",
                    text: "No se pudieron cargar los almacenes",
                    icon: "error"
                });
            }
        },

        abrir_modal: function(_id_producto, _id_almacen, _sku, _nombre_producto)
        {
            this.ID_PRODUCTO = _id_producto;
            this.ID_ALMACEN = _id_almacen;
            this.SKU = _sku;
            this.NOMBRE = _nombre_producto;
            this.cantidad = 0;
            this.comentarios = "";
            this.loading = false;
            this.lista_archivos = [];
            this.control_numero_archivo = 0;
        },

        registrar_merma: async function()
        {
            bloquear_elemento('body', '#000000', 0.7, null, null);

            if (!this.formValido)
            {
                Swal.fire("Error", "Por favor complete todos los campos requeridos", "error");
                desbloquear_elemento('body');
                return;
            }

            // Validar stock disponible antes de proceder con el insert de merma
            try 
            {
                let stockResponse = await axios.get(GLOBAL_APISERVER + `/private/dhonor/inventario/productos_almacen/get_stock/?id_producto=${this.ID_PRODUCTO}&id_almacen=${this.ID_ALMACEN}`);
                
                if(stockResponse.data.response === "success" && stockResponse.data.data) 
                {
                    let stockDisponible = parseFloat(stockResponse.data.data.STOCK_DISPONIBLE) || 0;
                    let cantidadMerma = parseFloat(this.cantidad) || 0;
                    
                    if(cantidadMerma > stockDisponible) 
                    {
                        toastr.error(`No puedes registrar más merma que el stock disponible. Stock disponible: ${stockDisponible}`);
                        desbloquear_elemento('body');
                        return;
                    }
                } 
                else 
                {
                    toastr.error("No se pudo verificar el stock disponible del producto");
                    desbloquear_elemento('body');
                    return;
                }
            } 
            catch (error) 
            {
                toastr.error("Error al verificar el stock disponible");
                desbloquear_elemento('body');
                return;
            }

            this.loading = true;

            try
            {
                const uploadPromises = [];

                for(var index = 0; index < this.lista_archivos.length; index++)
                {
                    if(this.lista_archivos[index].DROPZONE)
                    {
                        const uploadPromise = new Promise((resolve, reject) => 
                        {
                            this.lista_archivos[index].DROPZONE.options.autoProcessQueue = false;

                            this.lista_archivos[index].DROPZONE.options.maxfilesexceeded = function (file) 
                            {
                                this.removeFile(file);
                                reject(new Error("Ya no se pueden agregar más archivos"));
                            };

                            this.lista_archivos[index].DROPZONE.on("success", function (file, response) 
                            {
                                resolve(response.filename);
                            });

                            this.lista_archivos[index].DROPZONE.on("error", function (file, errorMessage) 
                            {
                                reject(new Error(errorMessage));
                            });

                            this.lista_archivos[index].DROPZONE.processQueue();
                        });

                        uploadPromises.push(uploadPromise);
                    }
                }

                let mensaje = null;
                const filenames = await Promise.all(uploadPromises);
                this.lista_archivos.forEach((archivo, index) => 
                {
                    if(archivo.NOMBRE_REPOSITORIO === '' || archivo.NOMBRE_REPOSITORIO == null)
                    {
                        mensaje = 'El archivo ' + (index + 1) + " no se pudo subir correctamente";
                        return;
                    }
                });

                if(mensaje != null)
                {
                    desbloquear_elemento('body');
                    return toastr.error(mensaje);
                }

                let archivos_registro = this.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));

                const payload = 
                {
                    SKU: this.SKU,
                    ID_PRODUCTO: this.ID_PRODUCTO,
                    ID_ALMACEN: this.ID_ALMACEN,
                    CANTIDAD: this.cantidad,
                    COMENTARIOS: this.comentarios,
                    ARCHIVOS: archivos_registro
                };

                const response = await axios.post(
                    GLOBAL_APISERVER + '/private/dhonor/inventario/productos/salida_mercancia_merma/',
                    payload
                );

                if (response.data.response === "success")
                {
                    Swal.fire(
                    {
                        title: response.data.title,
                        html: response.data.message,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    });
                }
                else
                {
                    throw new Error(response.data.message || "Error al registrar la merma");
                }
            }
            catch (error)
            {
                Swal.fire(
                {
                    title: "Error",
                    html: error.message || "Ocurrió un error al registrar la merma",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
            finally
            {
                this.loading = false;
                $('#vue-modal-merma').modal('hide');
                await app.get_all_productos();
                desbloquear_elemento('body');
            }
        },

        agregar_archivo: function()
        {
            let index = this.lista_archivos.length;
            let control = this.control_numero_archivo++;
            this.lista_archivos.push({IDENTIFICADOR: '', NOMBRE_REPOSITORIO: '', ID: '', CONTROL: control});
            
            this.$nextTick(() => 
            {
                setTimeout(() => 
                {
                    let dropzoneElement = document.getElementById('dropzone-archivo-' + control);
                    if(dropzoneElement)
                    {
                        this.lista_archivos[index].DROPZONE = this.get_generic_dropzone(control, index);
                    }
                    else
                    {
                        toastr.error('Error al crear el campo de archivo. Intenta nuevamente.');
                    }
                }, 100);
            });
        },

        quitar_archivo: function(_index)
        {
            this.$nextTick(() => 
            {
                delete this.lista_archivos[_index].DROPZONE;
                this.$forceUpdate();
                this.lista_archivos.splice(_index, 1);
            });
        },

        limpiar_dropzone: function(_index)
        {
            if(this.lista_archivos[_index] && this.lista_archivos[_index].DROPZONE)
            {
                this.lista_archivos[_index].DROPZONE.removeAllFiles();
            }
            else
            {
                toastr.error('No se pudo limpiar el archivo');
            }
        },

        get_generic_dropzone: function(_id_control, _index)
        {
            let th = this;
            Dropzone.autoDiscover = false;
            
            let dropzoneConfig = 
            {
                url: GLOBAL_APISERVER + "/private/dhonor/inventario/upload_archivos/?folder=g",
                paramName: "myFile",
                autoProcessQueue: false,
                clickable: true,
                acceptedFiles: ".jpg, .jpeg, .png, .gif, .pdf",
                maxFiles: 1,
                maxFilesize: 5,
                addRemoveLinks: true,
                dictDefaultMessage: "Arrastra tu archivo y suéltalo o haz clic aquí",
                dictRemoveFile: "Quitar",
                dictCancelUpload: "Cancelar",
                headers: 
                {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                init: function()
                {
                    this.on("addedfile", function(file) 
                    {
                        if (this.files.length > 1) 
                        {
                            this.removeFile(this.files[0]);
                        }
                    });
                },
                maxfilesexceeded: function(file) 
                {
                    this.removeFile(file);
                    toastr.error("Ya no se pueden agregar más archivos, para agregar otro archivo da clic en el botón [+ Añadir]");
                },
                success: function(file, response)
                {
                    const index = th.lista_archivos.findIndex(archivo => archivo.CONTROL === _id_control);
                    if(index >= 0)
                    {
                        th.lista_archivos[index].NOMBRE_REPOSITORIO = response.filename;
                    }
                },
                error: function(file, errorMessage)
                {
                    toastr.error("Error al subir archivo: " + (errorMessage.message || errorMessage));
                    this.removeFile(file);
                }
            };
            
            return new Dropzone("#dropzone-archivo-"+_id_control, dropzoneConfig);
        },

        identificador_extension(_identificador, _nombre_en_repo)
        {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
        },
    }
});