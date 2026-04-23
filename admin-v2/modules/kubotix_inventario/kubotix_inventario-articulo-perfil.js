axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    if (!value) {
        return "-";
    }
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    if (!value) {
        return "-";
    }
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-app-productos-almacen', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
        appAlmacenes.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appAlmacenes.$forceUpdate();
    });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

Vue.directive('select2-app-productos-ordenes', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
        appOrdenes.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appOrdenes.$forceUpdate();
    });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_producto: 0,
        producto: [],

        id_categoria: 0,
        categoria: [],

        id_proveedor: 0,
        proveedor: [],

    },

    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);
        await this.get_todos_los_datos_producto();
    },
    methods: {
        get_data_producto: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto_by_id/?id=${this.id_producto}`);
            this.producto = response.data.data;
            this.id_categoria = this.producto.ID_CATEGORIA;
            this.id_proveedor = this.producto.ID_PROVEEDOR;
        },

        get_categoria: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/categoria_by_id/?id=${this.id_categoria}`);
            this.categoria = response.data.data;
        },

        get_data_proveedor: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/proveedor_by_id/?id=${this.id_proveedor}`);
            this.proveedor = response.data.data;
        },

        get_todos_los_datos_producto: async function(){
            bloquear_elemento($("body"), '#000000', 0.1, 'primary', 'Cargando datos del producto');
            await this.get_data_producto();
            await this.get_categoria();
            await this.get_data_proveedor();
            desbloquear_elemento($("body"));
        },

        show_modal_editar: async function () {
            document.querySelector('#vue-modal-editar-producto').removeAttribute('aria-hidden');
            document.querySelector('body').removeAttribute('aria-hidden');
            await appModalProducto.obtener_almacenes();
            // // Carga los datos del producto
            await this.get_data_producto();
            appModalProducto.nombre_producto = this.producto.NOMBRE_PRODUCTO;
            appModalProducto.costo_referencia = this.producto.COSTO_REFERENCIA;
            appModalProducto.sku = this.producto.SKU;
            appModalProducto.descripcion = this.producto.DESCRIPCION;
            appModalProducto.proveedor = this.producto.ID_PROVEEDOR;
            appModalProducto.categoria = this.producto.ID_CATEGORIA;
            appModalProducto.imagen = this.producto.IMAGEN;

            $("#vue-modal-editar-producto").modal('show');
        },

        ruta_a_imagen(nombre_imagen) {
            return `${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${nombre_imagen}`;
        },
    },
});

var appAlmacenes = new Vue({
    el: '#view_tab_almacenes',
    data: {
        almacenes_producto: [],

        total_de_registros: 0,
        almacen_elegido: null,
        lista_almacenes: [],
        registros_elegidos: 10,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.get_all_almacenes();
        await this.get_almacenes_producto();
        await this.filtrar_productos();

    },
    methods: {
        get_almacenes_producto: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/producto/almacen/?id_producto=${this.id_producto}`);
            this.almacenes_producto = response.data.data;
            this.total_de_registros = parseInt(response.data.num_registros);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        get_all_almacenes: async function() {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/inventario/all_almacenes/`);
            this.lista_almacenes = response.data.data;
        },

        buscar: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },

        calcular_margen(costo, precio) {
            return ((precio - costo) / precio) * 100;
        },

        filtrar_productos: async function () {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/producto/almacen/?id_producto=${this.id_producto}&id_almacen=${this.almacen_elegido}&registros_pagina=${this.registros_elegidos}&pagina=${this.pagina_actual}`);
            this.almacenes_producto = response.data.data;
        },
        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            await this.filtrar_productos();
            await this.get_almacenes_producto();
            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },
    },
});

var appModalProducto = new Vue({
    el: '#vue-modal-editar-producto',
    vuetify: new Vuetify(),
    data: {
        todas_categorias: [],
        todos_proveedores: [],
        todos_objeto_impuesto: [],
        todos_almacenes: [],

        proveedor: "",
        nombre_producto: "",
        costo_referencia: "",
        sku: "",
        descripcion: "",
        categoria: "",

        imagen: "",
        kt_img_producto:null,

        menu_abierto: false,


        // Impuestos
        select_todos_almacenes: false,
    },
    watch:
    {
        busqueda_producto_servicio: {
            handler: function(_valor)
            {
                if(!_valor ||_valor.trim() == "")
                {
                    this.id_producto_servicio = null;
                }
            },
            deep: true
        },
        
    },
    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');

        await Promise.all([
            this.get_all_proveedores(),
            this.get_all_categorias(),
            this.obtener_almacenes(),
        ]);
        $("#detalle_general-tab").click();
    },
    methods: {
        

        activar_todos_almacenes: async function()
        {
            if(this.select_todos_almacenes)
            {
                // Borra cualquier selección previa de almacenes y usa "Todos" como genérico
                this.impuestos_aplicados = [];
                this.almacenes_impuestos_select = ['TODOS'];
                this.inicializar_impuestos('TODOS', 'TODOS');
            }
            else
            {
                // Si desactiva "Todos los almacenes", limpia la selección
                await this.get_impuestos_aplicados();
            }
        },

        actualizar_almacenes_seleccionados: function(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex === -1)
            {
                this.inicializar_impuestos(_nombre_almacen, id_almacen);
            }
            else
            {
                const almacen = this.impuestos_aplicados[almacenIndex];
                if (almacen.ARCHIVADO === '1')
                {
                    this.reactivar_almacen(_nombre_almacen, id_almacen);
                }
                else
                {
                    this.archivar_almacen(_nombre_almacen, id_almacen);
                }
            }
        },

        

        archivar_almacen(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                // Actualizar los impuestos del almacén como archivados
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION = 'ELIMINAR';
                almacenSeleccionado.ARCHIVADO = '1';

                // Actualizar los impuestos dentro del almacén como archivados
                almacenSeleccionado.IMPUESTOS.forEach(impuesto => {
                impuesto.OPERACION = 'ELIMINAR';
                impuesto.ARCHIVADO = '1';
                impuesto.TASA_CUOTA_SELECTED = null;
                impuesto.SELECTED = false;
                impuesto.ID  = 1;
                });
            }
        },

        reactivar_almacen(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION =  almacenSeleccionado.ID_IMPUESTO ? 'ACTUALIZAR' : 'INSERTAR';
                almacenSeleccionado.ARCHIVADO = '0';

                if(!this.almacenes_impuestos_select.includes(_nombre_almacen))
                {
                    this.almacenes_impuestos_select.push(_nombre_almacen);
                }
            }
        },

        get_all_categorias: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/all_categorias/`);
            th.todas_categorias = response.data.data;
        },

        get_all_proveedores: async function()
        {
            let th = this;
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/compras/all_proveedores/`);
            th.todos_proveedores = response.data.data;
        },


        producto_fue_seleccionado: function()
        {
            if(!this.id_producto_servicio)
            {
                this.busqueda_producto_servicio = null;
            }
        },

        obtener_almacenes: async function ()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/all_almacenes/`);
            this.todos_almacenes = response.data.data;
        },

        seleccionar_producto_servicio: function (producto)
        {
            this.id_producto_servicio = producto.CLAVE;
            this.busqueda_producto_servicio = producto.DESCRIPCION;
            this.menu_abierto = false;
        },

        reiniciar_datos: async function ()
        {
            await appLeftColumn.get_data_producto();
            await this.obtener_almacenes();
            //await appModalProducto.show_impuestos();
            this.select_todos_almacenes = false;
            appModalProducto.nombre_producto = appLeftColumn.producto.NOMBRE_PRODUCTO;
            appModalProducto.costo_referencia = appLeftColumn.producto.COSTO_REFERENCIA;
            appModalProducto.sku = appLeftColumn.producto.SKU;
            appModalProducto.descripcion = appLeftColumn.producto.DESCRIPCION;
            appModalProducto.proveedor = appLeftColumn.producto.ID_PROVEEDOR;
            appModalProducto.categoria = appLeftColumn.producto.ID_CATEGORIA;
            appModalProducto.imagen = appLeftColumn.producto.IMAGEN;
            $("#general_inicio").click();
        
        },

        

        ruta_a_imagen(nombre_imagen)
        {
            return `${GLOBAL_REPOSERVER}/kubotix/inventario-productos/${nombre_imagen}`;
        },

        subir_imagen: function(imagen_)
        {
            let formData = new FormData();
            if(document.querySelector(`[name="${imagen_}"]`).files.length === 0)
            {
                return;
            }

            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${imagen_}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let newName = arrname.join('.');
            imagen[0].name == newName;

            var newFile = new File([imagen[0]], newName, {type: "image/webp", lastModified: imagen[0].lastModified});
            if(imagen.length > 0)
            {
                formData.append('myFile', newFile);
            }

            return axios.post(GLOBAL_APISERVER + `/private/kubotix/inventario/upload_by_name/`, formData,{
                headers:
                {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response)
            {
                if(response.data.response === "ok")
                {
                    return response.data.filename;
                }
                else
                {
                    return response.data;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },

        editar: async function()
        {
            if(document.querySelector(`[name="input_imagen_producto"]`).files.length !== 0)
            {
                // Subimos una imagen solamente si el usuario seleccionó una nueva imagen
                this.imagen = await this.subir_imagen("input_imagen_producto");
            }

            let send_data = {
                ID: appLeftColumn.id_producto,
                SKU: this.sku,
                ID_CATEGORIA: this.categoria,
                ID_PROVEEDOR: this.proveedor,
                NOMBRE_PRODUCTO: this.nombre_producto,
                DESCRIPCION: this.descripcion,
                COSTO_REFERENCIA: this.costo_referencia
                
            };
            if(this.imagen)
            {
                send_data.IMAGEN = this.imagen;
            }

            //const resultado = await this.validar_datos_impuestos();            
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/inventario/producto/actualizar/', send_data);
            
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            
            if(response.data.response === "success")
            {
                $("#vue-modal-editar-producto").modal('hide');
                this.select_todos_almacenes = false;
                await appLeftColumn.get_todos_los_datos_producto();
                $("#detalle_general-tab").click();
            }
        },
    },
});