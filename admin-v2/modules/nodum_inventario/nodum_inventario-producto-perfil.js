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

var appLeftColumn = new Vue({
    el: '#vue-left-column',
     
    data: {
        producto: {},
    },

    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);
        await this.get_data_producto();
    },
    methods: {
        get_data_producto: async function(){
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/producto_by_id/?id=${this.id_producto}`);
            this.producto = response.data.data.producto_datos_generales;
            this.producto.CATEGORIAS = response.data.data.producto_categorias;
            this.producto.CARACTERISTICAS = response.data.data.producto_caracteristicas;
            this.producto.SERVICIOS = response.data.data.producto_servicio;
        },

        ruta_a_imagen(nombre_imagen) {
            return `${GLOBAL_REPOSERVER}/nodum/inventario-productos/${nombre_imagen}`;
        },

        show_modal_editar: async function (_id)
        {
            appModalInsertEdit.limpiar_campos();
            appModalInsertEdit.get_all_categorias();
            
            
            appModalInsertEdit.get_info_producto_by_id(_id);
            appModalInsertEdit.opcion = 'editar';
            $("#modal-titulo").html('Editar producto');
            global_mostrar_modal("vue-modal-insertar-editar");
        },
    },
});

var appModalInsertEdit = new Vue({
    el: "#vue-modal-insertar-editar",
    vuetify: new Vuetify({
        theme: {
            themes: {
                light: {
                    primary: '#3699FF',
                }
            }
        }
    }),
    data: {
        catalogo_categorias: [],

        producto_categorias: [],
        producto_datos_generales: {},
        producto_caracteristicas: [],
        producto_servicio: [],

        kt_img_producto: null,

        opcion: "",
        
        todos_objeto_impuesto: [],
        todos_unidad_producto: [],
        todos_producto_servicio: [],
        todos_almacenes: [],
        todos_tipo_factor: [],
        tipos_impuestos: [],


        busqueda_producto_servicio: "",
        unidad_medida: "",
        objeto_impuesto: "",
        id_producto_servicio: "",
        menu_abierto: false,

        CNT_GRL_PERMISO_FACTURACION: false,

       
        select_todos_almacenes: false,
        almacenes_impuestos_select: [],
        impuestos_aplicados: [],
    },

    watch: {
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
        objeto_impuesto:{
            handler: function(_valor)
            {
                if(_valor == '02')
                {
                    this.get_impuestos_aplicados();
                }
                else
                {
                    this.impuestos_aplicados = [];
                    this.almacenes_impuestos_select = [];
                    this.select_todos_almacenes = false;
                }
            },
            deep: true
        },
    },

    mounted: async function(){
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
        await Promise.all([
            this.get_all_categorias(),
            this.get_permiso_facturacion(),
            this.get_all_objeto_impuesto(),
            this.get_all_unidad_producto(),
            this.obtener_almacenes(),
            this.show_impuestos(),
            this.get_all_tipo_factor(),
        ]);
      
    },

    methods: {
        get_info_producto_by_id: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_id/?id=' + _id);
            this.producto_datos_generales = response.data.data.producto_datos_generales;
            this.producto_categorias = response.data.data.producto_categorias;
            this.producto_caracteristicas = response.data.data.producto_caracteristicas;

            this.producto_servicio = response.data.data.producto_servicio;

           
            if(this.producto_datos_generales.ID_PRODUCTO_SERVICIO) 
            {
                this.id_producto_servicio = this.producto_datos_generales.ID_PRODUCTO_SERVICIO;
                this.busqueda_producto_servicio = this.producto_servicio.DESCRIPCION_PRODUCTO_SERVICIO;
            }
            
            if(this.producto_datos_generales.ID_UNIDAD_MEDIDA) {
                this.unidad_medida = this.producto_datos_generales.ID_UNIDAD_MEDIDA;
            }

            if(this.producto_datos_generales.ID_OBJETO_IMPUESTO) {
                this.objeto_impuesto = this.producto_datos_generales.ID_OBJETO_IMPUESTO;
            }

            if(this.producto_datos_generales.IMAGEN)
            {
                $("#image-wrapper-producto").css("background-image",`url('${GLOBAL_REPOSERVER}/nodum/inventario-productos/${this.producto_datos_generales.IMAGEN}')`);
            }

            // Cargar impuestos si el objeto de impuesto es '02'
            if(this.objeto_impuesto == '02') {
                await this.get_impuestos_aplicados();
            }
        },

        valida_sku: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_sku/?sku='+this.producto_datos_generales.SKU);
            if (response.data.data && response.data.data.ID != this.producto_datos_generales.ID)
            {
                global_crear_swalfire_ejecutar_funcion_final("¡El producto ya existe!", "No puedes registrar un producto con este SKU, ya que existe otro registro igual.", "warning", "OK", function(){th.producto_datos_generales.SKU = "";}, null);
            }
        },

        get_all_categorias: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_categorias/');
            this.catalogo_categorias = response.data.data;
        },

        get_all_caracteristicas: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_caracteristicas/');
            let caracteristicas = response.data.data;

            this.producto_caracteristicas = caracteristicas.map(caracteristica => {
                return {
                    CLAVE: null,
                    ID_CARACTERISTICA: caracteristica.CLAVE,
                    CARACTERISTICA: caracteristica.CARACTERISTICA,
                    DESCRIPCION_CARACTERISTICA: caracteristica.DESCRIPCION,
                    VALOR_CARACTERISTICA: null
                };
            });
        },

    
        get_permiso_facturacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/facturacion/permisos_facturacion/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response.data.data.CNT_GRL_PERMISO_FACTURACION ?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
            }
        },

        get_all_objeto_impuesto: async function()
        
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/objeto_impuesto/`);
            this.todos_objeto_impuesto = JSON.parse(JSON.stringify(response.data.data));
        },

        get_all_unidad_producto: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/unidad_producto/`);
            this.todos_unidad_producto = JSON.parse(JSON.stringify(response.data.data));
        },

        get_all_producto_servicio: async function()
        {
            if(this.busqueda_producto_servicio.trim().length >= 4)
            {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/producto_servicio/?busqueda=${this.busqueda_producto_servicio}`);
                this.todos_producto_servicio = response.data.data;
                this.menu_abierto = true;
            }
            else
            {
                this.todos_producto_servicio = [];
                this.menu_abierto = false;
            }
        },

        get_all_tipo_factor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/fiscal/get_tipo_factor/');
            this.todos_tipo_factor = response.data.data;
        },

        obtener_almacenes: async function ()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/all_almacenes/`);
            this.todos_almacenes = response.data.data;
        },

        show_impuestos: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/get_impuestos/`);
            if(response.data.response == "success")
            {
                this.tipos_impuestos = response.data.data;
            }
            else
            {
                this.tipos_impuestos = [];
            }
        },

        seleccionar_producto_servicio: function (producto)
        {
            this.id_producto_servicio = producto.CLAVE;
            this.busqueda_producto_servicio = producto.DESCRIPCION;
            this.menu_abierto = false;
        },

        producto_fue_seleccionado: function()
        {
            if(!this.id_producto_servicio)
            {
                this.busqueda_producto_servicio = null;
            }
        },

        get_impuestos_aplicados: async function()
        {
            if(this.opcion === 'editar' && this.producto_datos_generales.ID) {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/nodum/inventario/fiscal/get_impuestos_aplicados/?id_producto=${this.producto_datos_generales.ID}`);

                if(response.data.response == "success")
                {
                    this.almacenes_impuestos_select = [];
                    this.impuestos_aplicados = [];
                    
                    this.impuestos_aplicados = response.data.data;
                    this.almacenes_impuestos_select = this.impuestos_aplicados.map(item => item.ALMACEN);
                    this.almacenes_impuestos_select = [...new Set(this.almacenes_impuestos_select)];
                }
                else
                {
                    this.impuestos_aplicados = [];
                    this.almacenes_impuestos_select = [];
                }
            } else {
                // Para insertar, inicializar vacío
                this.impuestos_aplicados = [];
                this.almacenes_impuestos_select = [];
            }
        },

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

        inicializar_impuestos: function(_nombre_almacen, id_almacen)
        {
            if (!this.impuestos_aplicados.find(i => i.ALMACEN === _nombre_almacen))
            {
                this.impuestos_aplicados.push({
                    ID_IMPUESTO: null,
                    ID_ALMACEN: id_almacen,
                    ALMACEN: _nombre_almacen,
                    OPERACION: 'INSERTAR',
                    ARCHIVADO: '0',
                    IMPUESTOS: [...this.tipos_impuestos]
                });
            }

            this.impuestos_aplicados.sort((a, b) => a.ALMACEN.localeCompare(b.ALMACEN));
        },

        archivar_almacen: function(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION = 'ELIMINAR';
                almacenSeleccionado.ARCHIVADO = '1';

                almacenSeleccionado.IMPUESTOS.forEach(impuesto => {
                    impuesto.OPERACION = 'ELIMINAR';
                    impuesto.ARCHIVADO = '1';
                    impuesto.TASA_CUOTA_SELECTED = null;
                    impuesto.SELECTED = false;
                    impuesto.ID = 1;
                });
            }
        },

        reactivar_almacen: function(_nombre_almacen, id_almacen)
        {
            const almacenIndex = this.impuestos_aplicados.findIndex(i => i.ALMACEN === _nombre_almacen && i.ID_ALMACEN === id_almacen);
            if(almacenIndex !== -1)
            {
                const almacenSeleccionado = this.impuestos_aplicados[almacenIndex];
                almacenSeleccionado.OPERACION = almacenSeleccionado.ID_IMPUESTO ? 'ACTUALIZAR' : 'INSERTAR';
                almacenSeleccionado.ARCHIVADO = '0';

                if(!this.almacenes_impuestos_select.includes(_nombre_almacen))
                {
                    this.almacenes_impuestos_select.push(_nombre_almacen);
                }
            }
        },

        actualizar_impuesto: function(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, {
                ...impuesto,
                SELECTED: !impuesto.SELECTED,
                TASA_CUOTA_SELECTED: impuesto.SELECTED ? null : impuesto.TASA_CUOTA_SELECTED,
                TIPO_FACTOR: impuesto.SELECTED ? null : impuesto.TIPO_FACTOR,
                ARCHIVADO: impuesto.SELECTED ? '1' : '0',
                OPERACION: impuesto.ID_IMPUESTO && !impuesto.SELECTED ? 'ACTUALIZAR' : !impuesto.ID_IMPUESTO && !impuesto.SELECTED ? 'INSERTAR' : 'ELIMINAR'
            });
            this.actualizar_id_por_tasa(_almacen_index, _impuesto_index);
        },

        obtener_id_por_tasa: function(_tasa_seleccionada, _tasas_cuotas)
        {
            const tasa_encontrada = _tasas_cuotas.find(tasa => tasa.VALOR_MAXIMO === _tasa_seleccionada);
            return tasa_encontrada ? tasa_encontrada.CLAVE : null;
        },

        actualizar_tipo_factor: function(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];
            if(impuesto.TIPO_FACTOR == 'Exento')
            {
                impuesto.TASA_CUOTA_SELECTED = "0.000000";
            }
            else if(impuesto.TIPO_FACTOR == 'Tasa')
            {
                impuesto.TASA_CUOTA_SELECTED = null;
            }
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, impuesto);

            this.actualizar_id_por_tasa(_almacen_index, _impuesto_index);
        },

        actualizar_id_por_tasa: function(_almacen_index, _impuesto_index)
        {
            const impuesto = this.impuestos_aplicados[_almacen_index].IMPUESTOS[_impuesto_index];

            if(impuesto.TASA_CUOTA_SELECTED)
            {
                impuesto.ID = this.obtener_id_por_tasa(impuesto.TASA_CUOTA_SELECTED, impuesto.TASAS_CUOTAS);
                impuesto.OPERACION = impuesto.ID_IMPUESTO ? 'ACTUALIZAR' : 'INSERTAR';
            }
            else if(impuesto.TASA_CUOTA_SELECTED === null)
            {
                impuesto.ID = null;
                impuesto.OPERACION = 'ELIMINAR';
            }
            Vue.set(this.impuestos_aplicados[_almacen_index].IMPUESTOS, _impuesto_index, impuesto);
        },

        validar_datos_impuestos: async function() {
            let almacenes_seleccionados = this.impuestos_aplicados.filter(almacen => almacen.ARCHIVADO === "0");
            if(almacenes_seleccionados.length === 0) 
            {
                return { impuestos_seleccionados: false, message: 'Debes seleccionar un almacén para poder actualizar.' };
            } 
            else 
            {
                let impuestos_seleccionados = true;
                let mensaje = '';
        
                for(let almacen of almacenes_seleccionados) 
                {
                    for(let impuesto of almacen.IMPUESTOS) 
                    {
                        if (!impuesto.SELECTED)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar al menos un impuesto en el almacén " + almacen.ALMACEN + " para poder actualizar.";
                            break;
                        }
                        else if (impuesto.TIPO_FACTOR === null)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar en el almacén " + almacen.ALMACEN + " un tipo de factor en el impuesto " + impuesto.IMPUESTO;
                            break;
                        }
                        else if (impuesto.TASA_CUOTA_SELECTED === null)
                        {
                            impuestos_seleccionados = false;
                            mensaje = "Debes seleccionar en el almacén " + almacen.ALMACEN + " una tasa o cuota en el impuesto " + impuesto.IMPUESTO;
                            break;
                        }
                    }
                    if(!impuestos_seleccionados) 
                    {
                        break;
                    }
                }
                return { impuestos_seleccionados, message: mensaje };
            }
        },

        limpiar_campos: function () {
            this.producto_categorias = [];
            this.producto_datos_generales = {};
            this.producto_caracteristicas = [];
            
            // Limpiar campos fiscales
            this.busqueda_producto_servicio = "";
            this.unidad_medida = "";
            this.objeto_impuesto = "";
            this.id_producto_servicio = "";
            this.impuestos_aplicados = [];
            this.almacenes_impuestos_select = [];
            this.select_todos_almacenes = false;
            this.producto_servicio = [];
            
            this.kt_img_producto.cancel.click();

            if(this.opcion == "insertar")
                this.get_all_caracteristicas();
        },

        agregar_categoria: function()
        {
            if(this.producto_categorias)
                this.producto_categorias.push({ID: null, ID_CATEGORIA: "", OPERACION: 'INSERTAR' });
        },

        quitar_categoria: function(_index)
        {
            this.producto_categorias[_index].OPERACION = 'ELIMINAR';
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
        },

        subir_imagen: async function(_imagen)
        {
            let th = this;
            let formulario_imagen = new FormData();
            if(document.querySelector(`[name="${_imagen}"]`).files.length === 0)
            {
                return;
            }
            //Conversión tipo imagenes a webp
            let imagen = document.querySelector(`[name="${_imagen}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let nuevo_nombre = arrname.join('.');
            imagen[0].name == nuevo_nombre;
            var nuevo_archivo = new File([imagen[0]], nuevo_nombre, {type: "image/webp", lastModified: imagen[0].lastModified});
            if (imagen.length > 0)
            {
                formulario_imagen.append('myFile', nuevo_archivo);
            }

            //Subimos la imagen al repositorio y nos regresa el nombre de la imagen
            await axios.post(GLOBAL_APISERVER + `/private/nodum/inventario/upload_by_name/`, formulario_imagen, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response){
                if(response.data.response === "success")
                {
                    th.producto_datos_generales.IMAGEN = response.data.data;
                }
                else
                {
                    th.producto_datos_generales.IMAGEN = null;
                }
            }).catch(function(error){
                th.producto_datos_generales.IMAGEN = null;
                toastr.error("Error al intentar subir la imagen: " + error.message);
            });
        },

        guardar: async function(){
            bloquear_elemento('body', '#ffffffff', 0.7, null, null);
            bloquear_elemento($("#vue-modal-insertar-editar"), '#ffffffff', 0.5, 'primary', 'validado datos...');




            let response = null;
            await this.subir_imagen("input_imagen_producto");
            
            const todas_categorias_tienen_id = (this.producto_categorias.filter(producto => producto.OPERACION !== 'ELIMINAR')).every(producto => producto.ID_CATEGORIA !== null && producto.ID_CATEGORIA !== "");
            
            if(!todas_categorias_tienen_id)
            {
                return toastr.error("Algunas categorías no tienen seleccionada una opción, elige una o elimina los items");
            }

            
            if(this.objeto_impuesto == "02")
            {
                const resultado = await this.validar_datos_impuestos();
                if(!resultado.impuestos_seleccionados) 
                {
                    return toastr.error(resultado.message);
                }
            }

            const data_producto = {
                PRODUCTO_DATOS_GENERALES: {
                    ...this.producto_datos_generales,
                    ID_OBJETO_IMPUESTO:this.objeto_impuesto,
                    ID_PRODUCTO_SERVICIO : this.id_producto_servicio,
                    ID_UNIDAD_MEDIDA: this.unidad_medida,

                },
                PRODUCTO_CATEGORIAS: this.producto_categorias,
                PRODUCTO_CARACTERISTICAS: this.producto_caracteristicas,
                IMPUESTOS_APLICADOS: this.impuestos_aplicados, // Agregar impuestos
            };


            if(this.opcion != "insertar" && this.opcion != "editar")
            {
                return toastr.error("Operación desconocida");
            }
            
            if (this.opcion == "insertar")
                response = await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/producto/', data_producto);
            else // opción = editar
                response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/producto/', data_producto);

            desbloquear_elemento('body');
            desbloquear_elemento($("#vue-modal-insertar-editar"));
            
            global_esconder_modal('vue-modal-insertar-editar');
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar"); 
            await appLeftColumn.get_data_producto();

        }
    }
});

var appPreciosClientes = new Vue({
    el: '#view_tab_precios_clientes',
    data: {
        precios_cliente: [],
        precios_clientes_filtrados: [],

        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: null,
    },
    mounted: async function(){
        this.id_producto = parseInt(global_id_producto);

        await this.get_precios_cliente();
        await this.filtrar_precios_cliente();
    },
    methods: {
        get_precios_cliente: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/producto/precios_por_cliente/?id_producto=${this.id_producto}`);
            this.precios_cliente = response.data.data;
            this.total_de_registros = parseInt(this.precios_cliente?.length ?? 0);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_precios_cliente: async function () {
            const num_registros_elegidos = this.registros_elegidos ? this.registros_elegidos : this.total_de_registros
            this.total_de_paginas = Math.ceil(this.total_de_registros / num_registros_elegidos);
            if(this.pagina_actual > this.total_de_paginas) {
                this.pagina_actual = this.total_de_paginas
            }
            this.precios_clientes_filtrados = this.precios_cliente.slice((this.pagina_actual - 1) * num_registros_elegidos, this.pagina_actual * num_registros_elegidos)
        },

        cambiar_cantidad_registros: async function () {
            $(".scrollable-card-perfil-view").scrollTop(0);
            await this.filtrar_precios_cliente();
        },
        
        mover_pagina: async function (_p) {
            this.pagina_actual = _p;
            await this.filtrar_precios_cliente();
        },
    },
});

$(document).ready(function(){
    $('#vue-modal-insertar-editar').on('shown.bs.modal', function (e) {
        $('#vue-modal-insertar-editar .nav-link').removeClass('active');
        $('#vue-modal-insertar-editar .tab-pane').removeClass('active');
        
        $('#tab-generales').addClass('active');
        $('#view_tab_modal_generales').addClass('active');
    });
});