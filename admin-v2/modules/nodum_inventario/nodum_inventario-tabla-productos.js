axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.filter('checkEmpty', function(value)
{
    if(!value)
    {
        return "-";
    }
    return value;
});

Vue.filter('porcentaje', function(value)
{
    if(!value)
    {
        return "-";
    }
    return parseFloat(value).toFixed(2) + '%';
});

Vue.filter('global_numero_a_moneda_mxn', function(_value)
{
    if(!_value)
    {
        return "-";
    }
    return global_numero_a_moneda_mxn(_value);
});

Vue.directive('select2-appsearch',
{
    inserted: function(el, binding, vnode)
    {
        $(el).select2();
        $(el).on('change', function(_elemento)
        {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },

    unbind: function(el)
    {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        busqueda: "",
        total_de_resultados: "",
        mostrar_filtros: false,
        filtro_proveedor: "",
        filtro_almacen: "",
        filtro_estado: "",
        filtro_sin_precio: false,
        lista_proveedores: [],
        lista_almacenes: [],
    },

    mounted: function() {
        this.cargar_proveedores();
        this.cargar_almacenes();
    },

    methods:
    {
        ejecutar_busqueda: function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            app.filtros_aplicados = {
                proveedor: this.filtro_proveedor,
                almacen: this.filtro_almacen,
                estado: this.filtro_estado,
                sin_precio: this.filtro_sin_precio,
                busqueda: this.busqueda
            };

            app.cambiar_cantidad_registros();
            desbloquear_elemento('body');

            // Cerrar dropdown de filtros después de buscar
           $('.dropdown-menu').dropdown('hide');

            this.filtro_proveedor = "";
            this.filtro_almacen = "";
            this.filtro_estado = "";
            this.filtro_sin_precio = false;
        },
        
        show_modal_insertar: function()
        {
            appModalInsertEdit.opcion = "insertar";
            appModalInsertEdit.limpiar_campos();
            appModalInsertEdit.get_all_categorias();
            $("#modal-titulo").html('Agregar nuevo producto');
            global_mostrar_modal("vue-modal-insertar-editar");
        },
        
        // Mostrar/ocultar filtros
        toggle_filtros: function() {
            this.mostrar_filtros = !this.mostrar_filtros;
        },

        // Cargar lista de proveedores
        cargar_proveedores: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_proveedores/');
                this.lista_proveedores = response.data.data;
            } catch (error) {
                console.error('Error cargando proveedores:', error);
            }
        },

        // Cargar lista de almacenes  
        cargar_almacenes: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_almacenes_filtros/');
                this.lista_almacenes = response.data.data;
            } catch (error) {
                console.error('Error cargando almacenes:', error);
            }
        },

        descargar_inventario: async function()
        {
            app.generar_inventario();
        },
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        filtros_aplicados: {
            proveedor: "",
            almacen: "",
            estado: "",
            sin_precio: false,
            busqueda: ""
        },
        productos: [],
        productos_excel: [],
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,
        permisos_usuario_rol: null
    },

    mounted: function()
    {
        this.get_total_productos();
        this.filtrar_productos();
        this.get_permisos_roles();
    },

    computed:
    {
        anchoColumnas()
        {
            const ancho = [];
            ancho.push(30, 15, 25, 20, 15, 10);
            return ancho.join(',');
        }
    },

    methods:
    {
        generar_inventario: async function()
        {
            let th = this;
            const filtros = this.filtros_aplicados;
            this.bloquear_elemento(document.body, '#000000', 0.7, null, "Procesando");
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_productos/?busqueda=${appSearch.busqueda}&proveedor=${filtros.proveedor}&almacen=${filtros.almacen}&estado=${filtros.estado}&sin_precio=${filtros.sin_precio}`);
            if(response.data.response == "error")
            {
                Swal.fire(
                {
                    title: "¡Lo sentimos!",
                    html: "Lo sentimos, por el momento el servicio no se encuentra disponible.<br> Intente recargar la página y vuelva a intentarlo o contacte a su administrador. <br> Código: " + (response.data.data.CODIGO ?? "Desconocido") + "<br> Mensaje: " + (response.data.data.MENSAJE ?? "Problema con los servicios"),
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
            else
            {
                this.productos_excel = response.data.data;
                this.$nextTick(() =>
                {
                    th.exportar_excel();
                })
            }
            this.desbloquear_elemento(document.body);
        },

        exportar_excel: async function()
        {
            toastr.success("En breve se descargará el excel de tu inventario");
            const filtros = this.filtros_aplicados;
            let table = document.getElementById("tabla-productos");
            let nombreArchivo = "";
            if(filtros.busqueda.length == 0 && filtros.proveedor.length == 0 && filtros.almacen.length == 0 && filtros.estado.length == 0 && filtros.sin_precio == false)
                nombreArchivo = "Todos los productos"
            else
                nombreArchivo = this.construirNombreArchivo(filtros);
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombreArchivo += `_${dia}-${mes}-${anio}`;
            await TableToExcel.convert(table,
            {
                name: nombreArchivo + ".xlsx",
                sheet:
                {
                    name: 'Inventario'
                },

                fileFormat: 'xlsx'
            });
        },

        construirNombreArchivo: function(filtros) {
            let partes = ["Productos"];
            const almacenes = appSearch.lista_almacenes;

            if (filtros.busqueda && filtros.busqueda.length > 0) partes.push(filtros.busqueda);

            if (filtros.proveedor && filtros.proveedor.length > 0) partes.push(filtros.proveedor);

            if (filtros.almacen && filtros.almacen.length > 0) partes.push(almacenes.find(a => a.id == filtros.almacen).nombre);

            if (filtros.estado && filtros.estado.length > 0) {
                partes.push(
                    filtros.estado === "1" ? "Publicado" :
                    filtros.estado === "0" ? "Oculto" :
                    filtros.estado
                );
            }

            if (filtros.sin_precio === true) partes.push("SinPrecio");

            return partes.join("_");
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

        get_total_productos: async function()
        {
let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_productos/?busqueda=${appSearch.busqueda}&proveedor=${appSearch.filtro_proveedor}&almacen=${appSearch.filtro_almacen}&estado=${appSearch.filtro_estado}&sin_precio=${appSearch.filtro_sin_precio}`);
            this.cantidad_total_registros = parseInt(response.data.TOTAL_REGISTROS);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_productos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/inventario/all_productos/?busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&proveedor=${appSearch.filtro_proveedor}&almacen=${appSearch.filtro_almacen}&estado=${appSearch.filtro_estado}&sin_precio=${appSearch.filtro_sin_precio}`);
            this.productos = response.data.data;
        },

        ir_inicio_productos: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_productos();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio_productos();
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_productos();
            desbloquear_elemento('body');
        },

        ver_detalles_producto: function(_id_producto, _operation)
        {
            let url = `./?view=nodum_inventario-producto-perfil&operation=${_operation}&id_producto=${_id_producto}`;
            let pestania_nueva = window.open(url, '_blank');
            pestania_nueva.addEventListener('load', () =>
            {
                let url_nueva_pestania = new URL(pestania_nueva.location);
                url_nueva_pestania.searchParams.delete('operation');
                url_nueva_pestania.searchParams.delete('id_producto');
                pestania_nueva.history.replaceState(null, '', url_nueva_pestania.toString());
            });
        },

        show_modal_editar: async function(_id)
        {
            appModalInsertEdit.limpiar_campos();
            appModalInsertEdit.get_all_categorias();
            appModalInsertEdit.get_info_producto_by_id(_id);
            appModalInsertEdit.opcion = 'editar';
            $("#modal-titulo").html('Editar producto');
            global_mostrar_modal("vue-modal-insertar-editar");
        },

        show_modal_asignar: async function(_id, _id_almacen)
        {
            appModalAsignarPrecios.limpiar_campos();
            appModalAsignarPrecios.get_all_almacenes(_id, _id_almacen);
            appModalAsignarPrecios.get_info_producto_by_id(_id);
            appModalInsertEdit.opcion = 'editar';
            $("#modal-titulo").html('Asignar precio');
            global_mostrar_modal("vue-modal-asignar-precios");
        },

        show_modal_existencias: async function(_id, _id_almacen, _operacion)
        {
            appModalModificacionExistencias.limpiar_campos();
            appModalModificacionExistencias.operacion = _operacion;
            appModalModificacionExistencias.get_all_almacenes(_id, _id_almacen);
            appModalModificacionExistencias.get_info_producto_by_id(_id);
            $("#modal-titulo").html('Entrada de mercancía');
            global_mostrar_modal("vue-modal-modificacion-existencias");
        },

        desactivar_registro: function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas desactivar este registro?", "Esta acción no se puede deshacer", "warning", "Si, deseo desactivarlo",
                async function()
                {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Desactivando producto');
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nodum/inventario/delete_producto/?ID=' + _id);
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    if(response.data.response == "success")
                    {
                        setTimeout(() =>
                        {
                            Swal.close();
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros();
                    desbloquear_elemento('body');
                }
            );
        },

        format_date(_f)
        {
            if(_f)
            {
                return moment(String(_f)).format('DD/MM/YYYY')
            }
        },

        calcular_margen(costo, precio)
        {
            return ((precio - costo) / precio) * 100;
        },

        ruta_a_imagen(nombre_imagen)
        {
            return GLOBAL_REPOSERVER + "/nodum/inventario-productos/" + nombre_imagen;
        },

        get_permisos_roles: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/admin/usuario/permisos/roles_by_id/`);
            this.permisos_usuario_rol = response.data.data;
        }
    },
});

var appModalInsertEdit = new Vue(
{
    el: "#vue-modal-insertar-editar",
    data:
    {
        mostrarGaleria: true,
        mostrarSeccionesPersonalizadas: true,
        tokensPermisos: {
            // Permisos para tokens ( instancias )
            '8356ef18e071d8d1ab1eee83bfbb8f321d1': {galeria: false, secciones: false}, // Librería "El desastre" V2
            '288e39353d7539c42361f66d5154ad15e8d': {galeria: false, secciones: false}, // Nadie distribuye
        },

        catalogo_categorias: [],
        almacenes: [],
        producto_categorias: [],
        producto_datos_generales: {
            PRODUCTO_AGOTADO: 0,
            ES_TARJETA_REGALO: 0
        },

        producto_caracteristicas: [],
        producto_secciones: [],
        kt_img_producto: null,
        opcion: "",
        ES_RESTRINGIDO: "",
        caracteristicas_editors: {},
        generales_editors: {},
        galeria_imagenes: [],
        dragging_index: null,
        hovering_index: null,
        selectAll: false,
        imagenes_seleccionadas: [],
        imagenes_temporales: [],
        imagen_a_editar: null,
        urlEnlaceTemporal: 'https://',
        elementoEnlaceActual: null,
    },

    mounted: function()
    {
        this.kt_img_producto = new KTImageInput('kt_imagen_producto');
        this.get_all_categorias();
        this.get_all_almacenes();
        this.verificarPermisosPorToken();

        // Reintenta inicializar los editores cuando se muestra el modal o la pestaña de características.
        $('#view_tab_modal_generales').on('shown.bs.tab', () => {
            this.inicializarEditoresGenerales();
        });

        $('#vue-modal-insertar-editar').on('shown.bs.modal', () => {
            this.inicializarEditoresGenerales(); 
            this.inicializarEditoresCaracteristicas();
            
     
        });

        $('a[href="#view_tab_modal_caracteristicas"]').on('shown.bs.tab', () => {
            this.inicializarEditoresCaracteristicas();
        });

        // Event listener para el botón de guardar enlace
        const th = this;
        document.getElementById('btn-guardar-enlace').addEventListener('click', function()
        {
            th.guardarEnlace();
        });

        // Permitir Enter en el input del enlace
        document.getElementById('input-url-enlace').addEventListener('keypress', function(e)
        {
            if(e.key === 'Enter')
            {
                th.guardarEnlace();
            }
        });

    },

    watch:
    {
        imagenes_seleccionadas(val)
        {
            this.selectAll = (val.length === this.galeria_imagenes.length && val.length > 0);
        },

        "producto_datos_generales.ES_TARJETA_REGALO": function(newVal)
        {
            if(newVal == 1 || newVal === 1)
            {
                this.producto_datos_generales.PESO_KG = null;
                this.producto_datos_generales.ALTO_CM = null;
                this.producto_datos_generales.ANCHO_CM = null;
                this.producto_datos_generales.LARGO_CM = null;
                this.producto_datos_generales.PRECIO_REFERENCIA = null;
                this.producto_datos_generales.COSTO_REFERENCIA = null;
            }
        }
    },

    methods:
    {
        verificarPermisosPorToken: function() 
        {
            const tokenActual = GLOBAL_TOKEN;
            
            const permisos = this.tokensPermisos[tokenActual] || {
                galeria: true,
                secciones: true
            };
            
            this.mostrarGaleria = permisos.galeria;
            this.mostrarSeccionesPersonalizadas = permisos.secciones;
        },

        get_info_producto_by_id: async function(_id)
        {
            this.destruirEditoresGenerales();
            this.destruirEditoresCaracteristicas();
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_id/?id=' + _id);
            this.producto_datos_generales = response.data.data.producto_datos_generales;
            this.producto_categorias = response.data.data.producto_categorias;
            this.producto_caracteristicas = response.data.data.producto_caracteristicas;
            this.producto_secciones = (response.data.data.producto_secciones || []).map(seccion => {
                return {
                    ...seccion,
                    IMAGEN_URL: seccion.IMAGEN ? GLOBAL_REPOSERVER + "/nodum/inventario-productos/" + seccion.IMAGEN : null
                };
            });
            this.almacenes = this.almacenes.map(item =>
            {
                const almacen_encontrado = response.data.data.almacenes.find(almacen => item.ID === almacen.ID_ALMACEN)
                if(almacen_encontrado) item.AGREGADO = true
                else item.AGREGADO = false
                return item
            })
            if(this.producto_datos_generales.IMAGEN)
            {
                $("#image-wrapper-producto").css("background-image", `url('${GLOBAL_REPOSERVER}/nodum/inventario-productos/${this.producto_datos_generales.IMAGEN}')`);
            }
            if(this.opcion == "editar")
            {
                await this.obtener_imagenes_producto(this.producto_datos_generales.ID);
            }

            await this.inicializarEditoresGenerales();
            await this.inicializarEditoresCaracteristicas();

        },

        valida_sku: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_sku/?sku=' + this.producto_datos_generales.SKU);
            if(response.data.data && response.data.data.ID != this.producto_datos_generales.ID)
            {
                global_crear_swalfire_ejecutar_funcion_final("¡El producto ya existe!", "No puedes registrar un producto con este SKU, ya que existe otro registro igual.", "warning", "OK", function()
                {
                    th.producto_datos_generales.SKU = "";
                }, null);
            }
        },

        get_all_categorias: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_categorias/');
            this.catalogo_categorias = response.data.data;
        },

        get_all_almacenes: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/?id_producto=' + _id);
            if(response.data.response === 'error')
            {
                return Swal.fire(
                {
                    title: '¡Algo salió mal!',
                    text: response.data.message,
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                });
            }
            const almacenes = response.data.data.map(item =>
            {
                item["AGREGADO"] == true;
                return item
            })
            this.almacenes = almacenes
        },

        get_all_caracteristicas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/all_caracteristicas/');
            let caracteristicas = response.data.data;
            this.producto_caracteristicas = caracteristicas.map(caracteristica =>
            {
                return {
                    CLAVE: null,
                    ID_CARACTERISTICA: caracteristica.CLAVE,
                    CARACTERISTICA: caracteristica.CARACTERISTICA,
                    DESCRIPCION_CARACTERISTICA: caracteristica.DESCRIPCION,
                    VALOR_CARACTERISTICA: null
                };
            });

            await this.inicializarEditoresCaracteristicas();
        },

        limpiar_campos: async function()
        {
            this.destruirEditoresGenerales();
            this.destruirEditoresCaracteristicas();
            this.producto_categorias = [];
            this.producto_datos_generales = {
                PRODUCTO_AGOTADO: 0,
                ES_TARJETA_REGALO: 0
            };
            this.producto_caracteristicas = [];
            this.producto_secciones = [];
            this.galeria_imagenes.forEach(imagen =>
            {
                if(imagen.TEMPORAL && imagen.url_completa.startsWith("blob:"))
                {
                    URL.revokeObjectURL(imagen.url_completa);
                }
            });
            this.galeria_imagenes = [];
            this.imagenes_temporales = [];
            this.kt_img_producto.cancel.click();
            this.almacenes.map(item =>
            {
                item["AGREGADO"] = false
                return item
            })
            if(this.opcion == "insertar")
            
                await this.inicializarEditoresGenerales();
                await this.get_all_caracteristicas();
            

            this.selectAll = false;
            this.imagenes_seleccionadas = [];
        },

        inicializarEditoresCaracteristicas: async function()
        {
            const EditorCtor = window.ClassicEditor || window.InlineEditor || window.DecoupledEditor;

            await this.$nextTick();

            const activos = new Set();

            for(const caracteristica of this.producto_caracteristicas)
            {
                const editorId = `caracteristica-${caracteristica.ID_CARACTERISTICA}`;
                activos.add(editorId);

                const elemento = document.getElementById(editorId);
                const toolbar = document.querySelector(`.carac-toolbar[data-for="${editorId}"]`);
                if(!elemento)
                    continue;

                if(this.caracteristicas_editors[editorId])
                {
                    if(this.caracteristicas_editors[editorId].setData)
                    {
                        this.caracteristicas_editors[editorId].setData(caracteristica.VALOR_CARACTERISTICA || "");
                    }
                    else
                    {
                        elemento.innerHTML = caracteristica.VALOR_CARACTERISTICA || "";
                    }
                    continue;
                }

                // Semilla inicial en el contenedor antes de montar el editor
                elemento.innerHTML = caracteristica.VALOR_CARACTERISTICA || "";

                // Intentar crear CKEditor si está disponible
                if(EditorCtor)
                {
                    try
                    {
                        const editor = await EditorCtor.create(elemento,
                        {
                            toolbar: ['bold', 'italic','uppercase', 'link', 'bulletedList', 'numberedList', 'undo', 'redo']
                        });

                        editor.setData(caracteristica.VALOR_CARACTERISTICA || "");
                        editor.model.document.on('change:data', () =>
                        {
                            caracteristica.VALOR_CARACTERISTICA = editor.getData();
                        });

                        if(toolbar)
                        {
                            toolbar.querySelectorAll('button[data-cmd]').forEach(btn =>
                            {
                                btn.onclick = () =>
                                {
                                    const cmd = btn.getAttribute('data-cmd');
                                    if(editor.commands.get(cmd)?.isEnabled)
                                    {
                                        editor.execute(cmd);
                                        editor.editing.view.focus();
                                    }
                                };
                            });
                        }

                        this.caracteristicas_editors[editorId] = editor;
                    }
                    catch(error)
                    {
                        console.error('Error al iniciar CKEditor para característica', error);
                        // Si falla CKEditor, usar contenteditable normal
                        this.inicializarBotonesContenteditable(elemento, toolbar, caracteristica);
                    }
                }
                else
                {
                    // Si CKEditor no está disponible, usar contenteditable normal
                    this.inicializarBotonesContenteditable(elemento, toolbar, caracteristica);
                }
                
            }

            Object.keys(this.caracteristicas_editors).forEach(id =>
            {
                if(!activos.has(id))
                {
                    const editor = this.caracteristicas_editors[id];
                    if(editor && editor.destroy)
                    {
                        editor.destroy().catch(() => {});
                    }
                    delete this.caracteristicas_editors[id];
                }
            });

        },
    

        destruirEditoresCaracteristicas: function()
        {
            Object.keys(this.caracteristicas_editors).forEach(id =>
            {
                const editor = this.caracteristicas_editors[id];
                if(editor && editor.destroy)
                {
                    editor.destroy().catch(() => {});
                }
            });
            this.caracteristicas_editors = {};
        },

            inicializarEditoresGenerales: async function()
        {
            const EditorCtor = window.ClassicEditor  || window.InlineEditor || window.DecoupledEditor;

            await this.$nextTick();

            const activos = new Set();

             const editoresGenerales = [
            {
                id: 'identificador-externo',
                campo: 'ID_EXTERNO',
                valor: () => this.producto_datos_generales.ID_EXTERNO || ""
            },

            {
                id: 'nombre-producto-editor',
                campo: 'NOMBRE_PRODUCTO',
                valor: () => this.producto_datos_generales.NOMBRE_PRODUCTO || ""
            },

            {
                id: 'descripcion-editor',
                campo: 'DESCRIPCION',
                valor: () => this.producto_datos_generales.DESCRIPCION || ""
            }
            ];

            for(const config of editoresGenerales)
            {
                const editorId = config.id;
                activos.add(editorId);

                const elemento = document.getElementById(editorId);
                const toolbar = document.querySelector(`.carac-toolbar[data-for="${editorId}"]`);
                if(!elemento)
              
                    continue;
                

                if(this.generales_editors[editorId])
                {
                    if(this.generales_editors[editorId].setData)
                    {
                        this.generales_editors[editorId].setData(config.valor() || "");
                    }
                    else
                    {
                        elemento.innerHTML = config.valor() || "";
                    }
                    continue;
                }

                // Semilla inicial en el contenedor antes de montar el editor
                elemento.innerHTML = config.valor() || "";

                // Intentar crear CKEditor si está disponible
                if(EditorCtor)
                {
                    try
                    {
                        const editor = await EditorCtor.create(elemento,
                        {
                            toolbar: ['bold', 'italic','uppercase', 'link', 'bulletedList', 'numberedList', 'undo', 'redo']
                        });

                        editor.setData(config.valor()|| "");
                        editor.model.document.on('change:data', () =>
                        {
                            config.valor = editor.getData();
                            this.$set(this.producto_datos_generales, config.campo, config.valor);
                        });

                        if(toolbar)
                        {
                            toolbar.querySelectorAll('button[data-cmd]').forEach(btn =>
                            {
                                btn.onclick = () =>
                                {
                                    const cmd = btn.getAttribute('data-cmd');
                                    if(editor.commands.get(cmd)?.isEnabled)
                                    {
                                        editor.execute(cmd);
                                        editor.editing.view.focus();
                                    }
                                };
                            });
                        }

                        this.generales_editors[editorId] = editor;
                    }
                    catch(error)
                    {
                        console.error('Error al iniciar CKEditor para generales', error);
                        // Si falla CKEditor, usar contenteditable normal
                        this.inicializarBotonesContenteditable(elemento, toolbar, config);
                    }
                }
                else
                {
                    // Si CKEditor no está disponible, usar contenteditable normal
                    this.inicializarBotonesContenteditable(elemento, toolbar, config);
                }
                
            }

            Object.keys(this.generales_editors).forEach(id =>
            {
                if(!activos.has(id))
                {
                    const editor = this.generales_editors[id];
                    if(editor && editor.destroy)
                    {
                        editor.destroy().catch(() => {});
                    }
                    delete this.generales_editors[id];
                }
            });

        },

        inicializarBotonesContenteditable: function(elemento, toolbar, config)
        {
            if(!toolbar) return;
            
            // Agregar auto-resize al elemento y sincronizar contenido
            const actualizarContenido = () =>
            {
                if(config && config.campo)
                {
                    this.$set(this.producto_datos_generales, config.campo, elemento.innerHTML);
                    return;
                }

                if(config && Object.prototype.hasOwnProperty.call(config, 'VALOR_CARACTERISTICA'))
                {
                    config.VALOR_CARACTERISTICA = elemento.innerHTML;
                }
            };

            this.agregarAutoResize(elemento, actualizarContenido);
            
            toolbar.querySelectorAll('button[data-cmd]').forEach(btn =>
            {
                btn.onclick = (e) =>
                {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const cmd = btn.getAttribute('data-cmd');
                    elemento.focus();
                    
                    switch(cmd)
                    {
                        case 'bold':
                            document.execCommand('bold', false, null);
                            break;
                        case 'italic':
                            document.execCommand('italic', false, null);
                            break;
                        case 'uppercase':
                            this.ejecutarUppercase(elemento);
                            break;
                        case 'link':
                            this.mostrarModalEnlace(elemento);
                            break;
                        case 'bulletedList':
                            document.execCommand('insertUnorderedList', false, null);
                            break;
                        case 'numberedList':
                            document.execCommand('insertOrderedList', false, null);
                            break;
                        case 'undo':
                            document.execCommand('undo', false, null);
                            break;
                        case 'redo':
                            document.execCommand('redo', false, null);
                            break;
                    }
                    
                    elemento.focus();
                    this.ajustarAltura(elemento);
                    actualizarContenido();
                };
            });
        },

        agregarAutoResize: function(elemento, onChange)
        {
            if(!elemento) return;
            
            // Inicializar la altura
            this.$nextTick(() =>
            {
                this.ajustarAltura(elemento);
                if(typeof onChange === 'function')
                {
                    onChange();
                }
            });
            
            elemento.addEventListener('input', () =>
            {
                this.ajustarAltura(elemento);
                if(typeof onChange === 'function')
                {
                    onChange();
                }
            });
            
            elemento.addEventListener('paste', () =>
            {
                setTimeout(() =>
                {
                    this.ajustarAltura(elemento);
                    if(typeof onChange === 'function')
                    {
                        onChange();
                    }
                }, 10);
            });
            
            elemento.addEventListener('keyup', () =>
            {
                this.ajustarAltura(elemento);
                if(typeof onChange === 'function')
                {
                    onChange();
                }
            });
        },

        ajustarAltura: function(elemento)
        {
            if(!elemento) return;
            elemento.style.height = 'auto';
            const newHeight = Math.max(elemento.scrollHeight, 38);
            elemento.style.height = newHeight + 'px';
        },

        ejecutarUppercase: function(elemento)
        {
            const seleccion = window.getSelection();
            if(seleccion.toString())
            {
                const texto = seleccion.toString();
                const nuevoTexto = texto === texto.toUpperCase() ? texto.toLowerCase() : texto.toUpperCase();
                
                const rango = seleccion.getRangeAt(0);
                rango.deleteContents();
                rango.insertNode(document.createTextNode(nuevoTexto));
                
                elemento.innerHTML = elemento.innerHTML;
            }
        },

        destruirEditoresGenerales: function()
        {
            Object.keys(this.generales_editors).forEach(id =>
            {
                const editor = this.generales_editors[id];
                if(editor && editor.destroy)
                {
                    editor.destroy().catch(() => {});
                }
            });
            this.generales_editors = {};
        },

        mostrarModalEnlace: function(elemento)
        {
            this.elementoEnlaceActual = elemento;
            const inputUrl = document.getElementById('input-url-enlace');
            inputUrl.value = 'https://';
            $('#modal-agregar-enlace').modal('show');
            this.$nextTick(() =>
            {
                inputUrl.focus();
                inputUrl.select();
            });
        },

        guardarEnlace: function()
        {
            const inputUrl = document.getElementById('input-url-enlace');
            const url = inputUrl.value.trim();
            
            if(!url || url === 'https://')
            {
                toastr.warning('Por favor ingresa una URL válida');
                return;
            }
            
            if(!url.match(/^https?:\/\//))
            {
                toastr.warning('La URL debe comenzar con http:// o https://');
                return;
            }
            
            if(this.elementoEnlaceActual)
            {
                this.elementoEnlaceActual.focus();
                document.execCommand('createLink', false, url);
                this.ajustarAltura(this.elementoEnlaceActual);
                this.elementoEnlaceActual = null;
            }
            
            $('#modal-agregar-enlace').modal('hide');
            toastr.success('Enlace agregado correctamente');
        },

        agregar_categoria: function()
        {
            if(this.producto_categorias)
                this.producto_categorias.push(
                {
                    ID: null,
                    ID_CATEGORIA: "",
                    OPERACION: 'INSERTAR'
                });
        },

        quitar_categoria: function(_index)
        {
            this.producto_categorias[_index].OPERACION = 'ELIMINAR';
        },

        subir_imagen: async function(_imagen)
        {
            let th = this;
            let formulario_imagen = new FormData();
            if(document.querySelector(`[name="${_imagen}"]`).files.length === 0)
            {
                return;
            }
            let imagen = document.querySelector(`[name="${_imagen}"]`).files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let nuevo_nombre = arrname.join('.');
            imagen[0].name == nuevo_nombre;
            var nuevo_archivo = new File([imagen[0]], nuevo_nombre,
            {
                type: "image/webp",
                lastModified: imagen[0].lastModified
            });
            if(imagen.length > 0)
            {
                formulario_imagen.append('myFile', nuevo_archivo);
                this.imagenEliminada = false; //Añadir para refrescar al eliminar la imagen
            }
            await axios.post(GLOBAL_APISERVER + `/private/nodum/inventario/upload_by_name/`, formulario_imagen, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
            {
                if(response.data.response === "success")
                {
                    th.producto_datos_generales.IMAGEN = response.data.data;
                }
                else
                {
                    th.producto_datos_generales.IMAGEN = null;
                }
            }).catch(function(error)
            {
                th.producto_datos_generales.IMAGEN = null;
                toastr.error("Error al intentar subir la imagen: " + error.message);
            });
        },

        obtener_imagenes_producto: async function (id_producto)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/galeria/obtener_imagenes/',{
                params: {
                    id_producto: id_producto
                }
            });

            if(response.data.response === "success")
            {
                this.galeria_imagenes = response.data.imagenes.map(imagen => {
                    const urlCompleta = GLOBAL_REPOSERVER + imagen.url;
                    return {
                        ...imagen,
                        url_completa: urlCompleta
                    };
                });
            }
            else
            {
                toastr.error(response.data.message || "No se pudieron cargar las imágenes.");
            }
        },

        trigger_file_input() 
        {
            this.$refs.inputImagenes.click();
        },

        handle_files_change(event) 
        {
            const files = event.target.files;
            if (!files.length) return;

            for (let i = 0; i < files.length; i++) 
            {
                this.imagenes_temporales.push(files[i]);
            }
            event.target.value = null;
            this.galeria_previa();
        },

        subir_imagen_galeria(file, id_producto)
        {
            let formData = new FormData();
            formData.append('id', id_producto);
            formData.append('imagenes', file);
            return axios.post(GLOBAL_APISERVER + `/private/nodum/inventario/galeria/subir_imagenes/`, formData, { headers: { 'Content-Type': 'multipart/form-data' } }).then(function(response)
            {
                if(response.data.response === "success")
                {
                    toastr.success(response.data.message || "Imagen subida correctamente.");
                }
                else
                {
                    toastr.error("Error al subir imagen: " + (response.data.message || ''));
                }
            }).catch(function(error)
            {
                toastr.error("Error al subir imagen: " + error.message);
                throw error;
            });
        },

        guardar_orden_imagenes()
        {
            if(!this.producto_datos_generales.ID) return;
            const nuevo_orden = this.galeria_imagenes
                .filter(img => img.ID && !img.TEMPORAL)
                .map((img, index) => (
                {
                    id_imagen: img.ID,
                    orden: index + 1
                }));
            if(nuevo_orden.length === 0) return;
            axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/galeria/producto_imagenes/reordenar/', { id_producto: this.producto_datos_generales.ID, data: nuevo_orden })
                .then(response =>
                {
                    if(response.data.response === "success")
                    {
                        toastr.success(response.data.message || "Orden de imágenes guardado.");
                    }
                    else
                    {
                        toastr.error(response.data.message || "No se pudo guardar el orden.");
                    }
                })
                .catch(error =>
                {
                    toastr.error("Error al guardar el orden: " + error.message);
                });
        },

        galeria_previa() 
        { 
            this.galeria_imagenes = this.galeria_imagenes.filter(img => !img.TEMPORAL);

            const nuevas = this.imagenes_temporales.map((file, index) => {
                return {
                    ID: 'TEMP-' + index + '-' + Date.now(),
                    NOMBRE_IMAGEN: file.name,
                    url_completa: URL.createObjectURL(file),
                    TEMPORAL: true
                };
            });
            // Combina con las existentes
            this.galeria_imagenes = this.galeria_imagenes.concat(nuevas);
        },

        async subir_imagenes_temporales(id_producto_override = null) 
        {
            const id_producto = id_producto_override || this.producto_datos_generales.ID;
            for (let i = 0; i < this.imagenes_temporales.length; i++) 
            {
                const file = this.imagenes_temporales[i];
                await this.subir_imagen_galeria(file, id_producto);

            }
            this.imagenes_temporales = []; //Vaciar el arreglo de imagenes temporales para evitar conflictos
            await this.obtener_imagenes_producto(id_producto);
        },

        toggle_seleccionar_todas() 
        {
            if(this.selectAll) 
            {
                this.imagenes_seleccionadas = this.galeria_imagenes.slice();
            } 
            else 
            {
                this.imagenes_seleccionadas = [];
            }
        },

        toggle_seleccion_imagen(imagen) 
        {
            const index = this.imagenes_seleccionadas.findIndex(img => img.ID === imagen.ID || img.ID === imagen.ID);
            if(index > -1) 
            {
                // Ya estaba seleccionado, quitarlo
                this.imagenes_seleccionadas.splice(index, 1);
            } 
            else 
            {
                // No estaba seleccionado, agregarlo
                this.imagenes_seleccionadas.push(imagen);
            }
        },

        is_imagen_seleccionada(imagen) 
        {
            return this.imagenes_seleccionadas.some(img => img.ID === imagen.ID || img.ID === imagen.ID);
        },

        /*
         Metodo para resetear seleccion
        */
        resetSeleccion()
        {
            this.selectAll = false;
            this.imagenes_seleccionadas = [];
        },

        eliminar_seleccionadas() 
        {
            if(this.imagenes_seleccionadas.length === 0) return;

            if(this.opcion === "insertar") {
                // En insertar eliminar solo imágenes temporales
                const ids_temporales = this.imagenes_seleccionadas.filter(img => img.TEMPORAL).map(img => img.ID);
                if(ids_temporales.length === 0) return;

                global_crear_swalfire_funcion_confirmado(
                    "¿Eliminar imágenes seleccionadas?",
                    "Esta acción no se puede deshacer.",
                    "warning",
                    "Sí, eliminar",
                    () => {
                        // 1. Eliminar de galería
                        this.galeria_imagenes = this.galeria_imagenes.filter(img => !ids_temporales.includes(img.ID));

                        // 2. Eliminar de archivos temporales por nombre
                        const nombresAEliminar = this.imagenes_seleccionadas
                        .filter(img => img.TEMPORAL)
                        .map(img => img.NOMBRE_IMAGEN);

                        this.imagenes_temporales = this.imagenes_temporales.filter(file => {
                        return !nombresAEliminar.includes(file.name);
                        });

                        // 3. Limpiar selección y estado
                        this.imagenes_seleccionadas = [];
                        this.selectAll = false;

                        toastr.success("Imágenes temporales eliminadas.");
                    }
                );
            } else if(this.opcion === "editar") {
                // En editar, eliminar las imágenes con ID válido
                const ids_a_eliminar = this.imagenes_seleccionadas.filter(img => img.ID && !img.TEMPORAL).map(img => img.ID);
                if(ids_a_eliminar.length === 0) return;

                global_crear_swalfire_funcion_confirmado( //Modal para confirmacion de eliminacion
                    "¿Eliminar imágenes seleccionadas?",
                    "Esta acción no se puede deshacer.",
                    "warning",
                    "Sí, eliminar",
                    () => {
                        axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/galeria/producto_imagenes/eliminar/', {
                            id_producto: this.producto_datos_generales.ID,
                            ids_imagen: ids_a_eliminar
                        }).then(response => {
                            if (response.data.response === "success") {
                                toastr.success(response.data.message || "Imágenes eliminadas.");
                                this.obtener_imagenes_producto(this.producto_datos_generales.ID);
                                this.imagenes_seleccionadas = [];
                                this.selectAll = false;
                            } else {
                                toastr.error(response.data.message || "No se pudieron eliminar las imágenes.");
                            }
                        }).catch(error => {
                            toastr.error("Error al eliminar imágenes: " + error.message);
                        });
                    }
                );
            }
        },

        editar_imagen(imagen) {
            this.imagen_a_editar = imagen;
            this.$refs.inputEditarImagen.click();
        },

        handle_editar_imagen(event) {
            const file = event.target.files[0];
            if (!file) return;

            const imagen = this.imagen_a_editar;
            if (!imagen) return;

            if (this.opcion === "insertar") {
                // Para insertar, solo actualizar la vista previa local (ya está bien)
                const indexGaleria = this.galeria_imagenes.findIndex(img => img.ID === imagen.ID);
                if (indexGaleria !== -1) {
                this.galeria_imagenes[indexGaleria].NOMBRE_IMAGEN = file.name;
                this.galeria_imagenes[indexGaleria].url_completa = URL.createObjectURL(file);
                }
                // también actualizar imagenes_temporales
                toastr.success("Imagen reemplazada localmente.");
            } else if (this.opcion === "editar" && imagen.ID) {
                // Subir la imagen inmediatamente
                let formData = new FormData();
                formData.append("id_imagen", imagen.ID);
                formData.append("imagen", file);

                axios.post(GLOBAL_APISERVER + "/private/nodum/inventario/galeria/producto_imagenes/editar/", formData, {
                headers: { "Content-Type": "multipart/form-data" }
                }).then(response => {
                if (response.data.response === "success") {
                    toastr.success(response.data.message || "Imagen actualizada correctamente.");
                    // Recarga las imágenes para reflejar el cambio
                    this.obtener_imagenes_producto(this.producto_datos_generales.ID);
                } else {
                    toastr.error(response.data.message || "Error al reemplazar la imagen.");
                }
                }).catch(error => {
                toastr.error("Error en la solicitud: " + error.message);
                });
            }
            this.imagen_a_editar = null;
            event.target.value = null;
        },

        guardar: async function()
        {
            let response = null;
            await this.subir_imagen("input_imagen_producto");
            const todas_categorias_tienen_id = (this.producto_categorias.filter(producto => producto.OPERACION !== 'ELIMINAR')).every(producto => producto.ID_CATEGORIA !== null && producto.ID_CATEGORIA !== "");
            if(!todas_categorias_tienen_id)
            {
                return toastr.error("Algunas categorías no tienen seleccionada una opción, elige una o elimina los items");
            }
            const data_producto = {
                PRODUCTO_DATOS_GENERALES: this.producto_datos_generales,
                PRODUCTO_CATEGORIAS: this.producto_categorias,
                PRODUCTO_CARACTERISTICAS: this.producto_caracteristicas,
                ALMACENES: this.almacenes
            };
            if(this.opcion != "insertar" && this.opcion != "editar")
            {
                return toastr.error("Operación desconocida");
            }
            const camposObligatorios = [
            //Se quito el campo de id externo para que no sea obligatorio
            {
                campo: "PUBLICAR",
                nombre: "Estado"
            },
            {
                campo: "NOMBRE_PRODUCTO",
                nombre: "Nombre del producto"
            },
            {
                campo: "SKU",
                nombre: "SKU"
            }];
            for(const item of camposObligatorios)
            {
                const valorRaw = data_producto.PRODUCTO_DATOS_GENERALES?.[item.campo];
                if(valorRaw === undefined || valorRaw === null || valorRaw.toString().trim() === "")
                {
                    return toastr.error(`El campo "${item.nombre}" es requerido.`);
                }
            }
            const camposNumericos = [
            {
                campo: "PRECIO_REFERENCIA",
                nombre: "Precio de referencia"
            },
            {
                campo: "COSTO_REFERENCIA",
                nombre: "Costo de referencia"
            },
            {
                campo: "PESO_KG",
                nombre: "Peso (KG)"
            },
            {
                campo: "ALTO_CM",
                nombre: "Alto (CM)"
            },
            {
                campo: "ANCHO_CM",
                nombre: "Ancho (CM)"
            },
            {
                campo: "LARGO_CM",
                nombre: "Largo (CM)"
            }];
            for(const item of camposNumericos)
            {
                const valorRaw = data_producto.PRODUCTO_DATOS_GENERALES?.[item.campo];
                const valor = parseFloat(valorRaw);
                if(valor < 0)
                {
                    return toastr.error(`El campo "${item.nombre}" no puede ser negativo.`);
                }
            }
            if(this.opcion == "insertar")
            {
                response = await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/producto/', data_producto);
                if(response.data.response === "success" && response.data.id_producto)
                {
                    const nuevo_id = response.data.id_producto;
                    this.producto_datos_generales.ID = nuevo_id;
                    this.opcion = "editar";
                    if(this.imagenes_temporales?.length > 0)
                    {
                        await this.subir_imagenes_temporales(nuevo_id);
                    }
                    await this.guardar_orden_imagenes();
                    await this.get_info_producto_by_id(nuevo_id);
                }
                else
                {
                    return toastr.error(response.data.message || "No se pudo guardar el producto.");
                }
            }
            else
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/producto/', data_producto);
                if(this.imagenes_temporales?.length > 0)
                {
                    await this.subir_imagenes_temporales();
                }
                await this.guardar_orden_imagenes();
                await this.get_info_producto_by_id(this.producto_datos_generales.ID);
            }
            global_esconder_modal('vue-modal-insertar-editar');
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            appSearch.ejecutar_busqueda();
        },

        EliminarSeccion(id_seccion, nombre_seccion)
        {
            Swal.fire(
            {
                title: `¿Desea eliminar la sección "${nombre_seccion}"?`,
                text: "Esta acción no se puede deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) =>
            {
                if(result.isConfirmed)
                {
                    axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/secciones/eliminar/', { id_seccion: id_seccion }).then(response =>
                    {
                        if(response.data.response === "success")
                        {
                            toastr.success(response.data.message || "Sección eliminada correctamente.");
                            this.producto_secciones = this.producto_secciones.filter(seccion => seccion.ID !== id_seccion);
                        }
                        else
                        {
                            toastr.error("Error al eliminar: " + (response.data.message || ''));
                        }
                    }).catch(error =>
                    {
                        toastr.error("Error en la solicitud: " + error.message);
                    });
                }
            });
        },

        actualizarOrdenSecciones()
        {
            const nuevoOrden = this.producto_secciones.map((seccion, index) => (
            {
                id_seccion: seccion.ID,
                orden: index + 1
            }));
            axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/secciones/reordenar/', { id_producto: this.producto_datos_generales.ID, data: nuevoOrden }).then(response =>
            {
                if(response.data.response === "success")
                {
                    toastr.success(response.data.message || "Orden actualizado correctamente.");
                }
                else
                {
                    toastr.error("Error al reordenar: " + (response.data.message || ''));
                }
            }).catch(error =>
            {
                toastr.error("Error en la solicitud: " + error.message);
            });
        },

        PrepararModalSeccion: async function(_id)
        {
            appModalSecciones.limpiar_campos();
            if(_id)
            {
                $("#modal-titulo-seccion").html('Editar sección');
                appModalSecciones.opcion = 'editar';
                await appModalSecciones.get_info_seccion(_id);
            }
            else
            {
                $("#modal-titulo-seccion").html('Nueva sección');
                appModalSecciones.opcion = 'insertar';
            }
            global_mostrar_modal("vue-modal-administracion-secciones");
        }
    }
});

var appModalSecciones = new Vue(
{
    el: "#vue-modal-administracion-secciones",
    data:
    {
        seccion_info:
        {
            TITULO: '',
            DESCRIPCION: '',
            IMAGEN: '',
            NOMBRE_IMAGEN: '',
            IMAGEN_URL: null
        },

        opcion: "",
        archivoImagen: null,
        nombreArchivoSeleccionado: '',
        previsualizacionImagen: null,
        imagenEliminada: false,
        guardando: false,
        errors: {},
    },
    mounted() {
        const input_imagen = this.$refs.inputImagenSeccion;
        if(input_imagen) 
        {
            input_imagen.addEventListener('change', (e) => {
                e.stopImmediatePropagation(); // Evitar ctualizar label de input
            });
        }
    },
    methods:
    {
        get_info_seccion: async function(_id)
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/secciones/obtener/?id=' + _id);
                if(response.data.response === 'success')
                {
                    this.seccion_info = {
                        ...response.data.data,
                        IMAGEN_URL: response.data.data.IMAGEN ? GLOBAL_REPOSERVER + "/nodum/inventario-productos/" + response.data.data.IMAGEN : null
                    };
                }
            }
            catch (error)
            {
                console.error('Error al obtener información de la sección:', error);
            }
        },

        limpiar_campos: function()
        {
            this.seccion_info = {
                TITULO: '',
                DESCRIPCION: '',
                IMAGEN: '',
                NOMBRE_IMAGEN: '',
                IMAGEN_URL: null
            };
            this.producto_datos_generales = {
                PRODUCTO_AGOTADO: 0
            };
            this.nombreArchivoSeleccionado = '';
            this.previsualizacionImagen = null;
            this.imagenEliminada = false;
            this.errors = {};
            if (this.$refs.inputImagenSeccion) 
            {
                this.$refs.inputImagenSeccion.value = "";
            }
            // Limpia el label DOM
            let label = document.querySelector('label[for="imagen-seccion"]');
            if (label) 
            {
                label.textContent = 'Seleccionar imagen...';
            }
        },

        subir_imagen: async function(_nombre_input)
        {
            let th = this;
            let formulario_imagen = new FormData();

            let input = document.querySelector(`[name="${_nombre_input}"]`);
            if (!input || input.files.length === 0) return;

            let imagen = input.files;
            let arrname = imagen[0].name.split('.');
            arrname[arrname.length - 1] = "webp";
            let nuevo_nombre = arrname.join('.');
            imagen[0].name = nuevo_nombre;

            var nuevo_archivo = new File([imagen[0]], nuevo_nombre,
            {
                type: "image/webp",
                lastModified: imagen[0].lastModified
            });

            if(imagen.length > 0)
            {
                formulario_imagen.append('myFile', nuevo_archivo);
                this.imagenEliminada = false; //Añadir para refrescar al eliminar la imagen
            }

            await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/upload_by_name/', formulario_imagen, {
                headers: { 'Content-Type': 'multipart/form-data' }
            }).then(function(response)
            {
                if(response.data.response === "success")
                {
                    th.seccion_info.IMAGEN = response.data.data;
                    th.seccion_info.NOMBRE_IMAGEN = nuevo_nombre;
                    th.seccion_info.IMAGEN_URL = GLOBAL_REPOSERVER + "/nodum/inventario-productos/" + response.data.data;
                }
                else
                {
                    th.seccion_info.IMAGEN = null;
                    th.seccion_info.NOMBRE_IMAGEN = '';
                }
            }).catch(function(error)
            {
                th.seccion_info.IMAGEN = null;
                th.seccion_info.NOMBRE_IMAGEN = '';
                toastr.error("Error al intentar subir la imagen: " + error.message);
            });
        },

        manejarCambioImagen: function(event)
        {
            const archivo = event.target.files[0];
            if(!archivo)
            {
                this.nombreArchivoSeleccionado = '';
                this.previsualizacionImagen = null;
                return;
            }

            this.imagenEliminada = false; //Añadir para refrescar al eliminar la imagen

            const tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png'];
            if(!tiposPermitidos.includes(archivo.type))
            {
                this.errors.imagen = 'Formato de archivo no válido. Use JPG o PNG.';
                event.target.value = '';
                return;
            }
            const tamañoMaximo = 5 * 1024 * 1024;
            if(archivo.size > tamañoMaximo)
            {
                this.errors.imagen = 'El archivo es demasiado grande. Máximo 5MB.';
                event.target.value = '';
                return;
            }
            this.errors.imagen = '';
            this.$nextTick(() => {
                this.nombreArchivoSeleccionado = archivo.name;
            });
            const reader = new FileReader();
            reader.onload = (e) =>
            {
                this.previsualizacionImagen = e.target.result;
            };
            reader.readAsDataURL(archivo);
        },

        eliminarNuevaImagen: function()
        {
            this.nombreArchivoSeleccionado = '';
            this.previsualizacionImagen = null;
            this.seccion_info.NOMBRE_IMAGEN = '';
            this.seccion_info.IMAGEN = '';
            this.errors.imagen = '';
            if (this.$refs.inputImagenSeccion) {
                this.$refs.inputImagenSeccion.value = "";
            }
            // Limpia el label DOM
            let label = document.querySelector('label[for="imagen-seccion"]');
            if (label) 
            {
                label.textContent = 'Seleccionar imagen...';
            }
        },

        eliminarImagenActual: function()
        {
            this.imagenEliminada = true;
            this.seccion_info.IMAGEN_URL = null;
            this.seccion_info.IMAGEN = '';
            this.seccion_info.NOMBRE_IMAGEN = '';
            if (this.$refs.inputImagenSeccion) 
            {
                this.$refs.inputImagenSeccion.value = "";
            }
            this.nombreArchivoSeleccionado = '';
            this.previsualizacionImagen = null;
            // Limpia el label DOM
            let label = document.querySelector('label[for="imagen-seccion"]');
            if (label) 
            {
                label.textContent = 'Seleccionar imagen...';
            }
        },

        validarFormulario: function()
        {
            this.errors = {};
            let esValido = true;
            if(!this.seccion_info.TITULO || this.seccion_info.TITULO.trim() === '')
            {
                this.errors.titulo = 'El título es obligatorio.';
                esValido = false;
            }
            else if(this.seccion_info.TITULO.length > 200)
            {
                this.errors.titulo = 'El título no puede exceder 200 caracteres.';
                esValido = false;
            }
            if(!this.seccion_info.DESCRIPCION || this.seccion_info.DESCRIPCION.trim() === '')
            {
                this.errors.descripcion = 'La descripción es obligatoria.';
                esValido = false;
            }
            else if(this.seccion_info.DESCRIPCION.length > 1000)
            {
                this.errors.descripcion = 'La descripción no puede exceder 1000 caracteres.';
                esValido = false;
            }
            return esValido;
        },

        asignar: async function()
        {
            if(!this.validarFormulario())
            {
                return;
            }
            this.guardando = true;
            try
            {
                if(document.querySelector('[name="input_imagen_seccion"]').files.length > 0)
                {
                    await this.subir_imagen("input_imagen_seccion");
                }
                const data_seccion = {
                    TITULO: this.seccion_info.TITULO.trim(),
                    DESCRIPCION: this.seccion_info.DESCRIPCION.trim(),
                    IMAGEN: this.seccion_info.IMAGEN || '',
                    NOMBRE_IMAGEN: this.seccion_info.NOMBRE_IMAGEN || ''
                };
                if(this.imagenEliminada)
                {
                    data_seccion.IMAGEN = '';
                    data_seccion.NOMBRE_IMAGEN = '';
                }
                if(this.opcion === 'editar' && this.seccion_info.ID)
                {
                    data_seccion.ID = this.seccion_info.ID;
                }
                else
                {
                    data_seccion.ID_PRODUCTO = appModalInsertEdit.producto_datos_generales.ID;
                }
                let response;
                if(this.opcion === 'editar')
                {
                    response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/secciones/actualizar/', data_seccion);
                }
                else
                {
                    response = await axios.post(GLOBAL_APISERVER + '/private/nodum/inventario/secciones/insertar/', data_seccion);
                }
                if(response.data.response === 'success')
                {
                    if(appModalInsertEdit && appModalInsertEdit.producto_datos_generales.ID)
                    {
                        await appModalInsertEdit.get_info_producto_by_id(appModalInsertEdit.producto_datos_generales.ID);
                    }
                    global_esconder_modal('vue-modal-administracion-secciones');
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                }
                else
                {
                    toastr.error(response.data.message || 'Error al guardar la sección');
                }
            }
            catch (error)
            {
                console.error('Error al guardar la sección:', error);
                toastr.error('Error al guardar la sección: ' + error.message);
            }
            finally
            {
                this.guardando = false;
            }
        },

        formatearFecha: function(fecha)
        {
            if(!fecha) return '';
            try
            {
                const date = new Date(fecha);
                return date.toLocaleDateString('es-ES',
                {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
            catch (error)
            {
                return fecha;
            }
        }
    }
});

$('#vue-modal-administracion-secciones').on('hidden.bs.modal', function () {
    appModalSecciones.limpiar_campos();
});


var appModalAsignarPrecios = new Vue(
{
    el: "#vue-modal-asignar-precios",
    data:
    {
        almacenes: [],
        almacen_seleccionado: "",
        producto_datos_generales: {},

        precio_referencia: "0",
        costo_referencia: "0",
        opcion: "",
    },

    mounted: function() {},

    methods:
    {
        get_info_producto_by_id: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_id/?id=' + _id);
            this.producto_datos_generales = response.data.data.producto_datos_generales;
            if (this.producto_datos_generales.PRODUCTO_AGOTADO === undefined) 
            {
                this.$set(this.producto_datos_generales, 'PRODUCTO_AGOTADO', 0);
            }
        },

        get_all_almacenes: async function(_id, _id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/?id_producto=' + _id + '&precio=true');
            if(response.data.response === 'error')
            {
                return Swal.fire(
                {
                    title: '¡Algo salió mal!',
                    text: response.data.message,
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                });
            }
            this.almacenes = response.data.data
            this.almacen_seleccionado = _id_almacen
            this.cambiar_campos_precios()
        },

        limpiar_campos: function()
        {
            this.producto_datos_generales = {};
            this.almacenes = [];
        },

        cambiar_campos_precios: function()
        {
            const almacen = this.almacenes.find(almacen => almacen.ID === this.almacen_seleccionado)
            
            if(almacen)
            {
                this.precio_referencia = almacen.PRECIO_REFERENCIA
                this.costo_referencia = almacen.COSTO_REFERENCIA
            }
            else
            {
                this.precio_referencia = this.producto_datos_generales.PRECIO_REFERENCIA
                this.costo_referencia = this.producto_datos_generales.COSTO_REFERENCIA
            }
        },

        asignar: async function()
        {
            if(this.producto_datos_generales.COSTO_REFERENCIA.trim() === '' || this.producto_datos_generales.PRECIO_REFERENCIA.trim() === '')
            {
                global_crear_swalfire_sin_accion("Error de validación", "No está permitido dejar los campos vacíos", "error", "Aceptar");
                return;
            }
            if(this.almacen_seleccionado === "")
            {
                global_crear_swalfire_sin_accion("Ningún almacén seleccionado", "Se debe de seleccionar un almacen para actualizar los precios", "error", "Aceptar");
                return;
            }
            
            const data_almacen = {
                ID_PRODUCTO: this.producto_datos_generales.ID,
                ID_ALMACEN: this.almacen_seleccionado,
                PRECIO_REFERENCIA: this.precio_referencia,
                COSTO_REFERENCIA: this.costo_referencia
            };
            
            response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/asignar-precio/', data_almacen);
            
            const data_producto = {
                ID: this.producto_datos_generales.ID,
                PRECIO_REFERENCIA: this.precio_referencia
            };
            
            await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/producto/update_precio/', data_producto);
            
            global_esconder_modal('vue-modal-asignar-precios');
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            appSearch.ejecutar_busqueda();
        }
    }
});

var appModalModificacionExistencias = new Vue(
{
    el: "#vue-modal-modificacion-existencias",
    data:
    {
        almacenes: [],
        almacen_seleccionado: "",
        producto_datos_generales: {},

        cantidad: 0,
        comentario: "",
        operacion: "ENTRADA"
    },

    mounted: function() {},

    methods:
    {
        get_info_producto_by_id: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/producto_by_id/?id=' + _id);
            this.producto_datos_generales = response.data.data.producto_datos_generales;
        },

        get_all_almacenes: async function(_id, _id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/?id_producto=' + _id + '&precio=true');
            if(response.data.response === 'error')
            {
                return Swal.fire(
                {
                    title: '¡Algo salió mal!',
                    text: response.data.message,
                    icon: 'error',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                });
            }
            this.almacenes = response.data.data
            this.almacen_seleccionado = _id_almacen
        },

        limpiar_campos: function()
        {
            this.producto_datos_generales = {};
            this.almacenes = [];
        },

        asignar: async function()
        {
            if((typeof this.cantidad) !== 'number' || this.cantidad <= 0)
            {
                global_crear_swalfire_sin_accion("Ningúna mercancía para añadir", "Se debe ingresar una cantidad mayor a 0", "error", "Aceptar");
                return;
            }
            if(this.almacen_seleccionado === "")
            {
                global_crear_swalfire_sin_accion("Ningún almacén seleccionado", "Se debe de seleccionar un almacen para actualizar los precios", "error", "Aceptar");
                return;
            }
            const data_almacen = {
                ID_ALMACEN_PRODUCTO: this.almacen_seleccionado,
                ID_PRODUCTO: this.producto_datos_generales.ID,
                EXISTENCIAS: this.cantidad,
                COMENTARIO: this.comentario
            };
            if(this.operacion == 'SALIDA')
            {
                if(parseInt(this.cantidad) > parseInt(this.almacenes.find(item => item.ID_ALMACEN_PRODUCTO === this.almacen_seleccionado).EXISTENCIAS))
                {
                    global_crear_swalfire_sin_accion("Existencias insuficientes", "No se puede dar salida a cantidades mayores de las existencias", "error", "Aceptar");
                    return;
                }
                response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/restar-existencias/', data_almacen);
            }
            else
            {
                response = await axios.put(GLOBAL_APISERVER + '/private/nodum/inventario/almacen/producto/sumar-existencias/', data_almacen);
            }
            global_esconder_modal('vue-modal-modificacion-existencias');
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            this.cantidad = 0
            appSearch.ejecutar_busqueda();
        }
    }
});
$(document).ready(function()
{
    $('#vue-modal-insertar-editar').on('shown.bs.modal', function(e)
    {
        $('.nav-link').removeClass('active');
        $('.tab-pane').removeClass('active');
        $('#tab-generales').addClass('active');
        $('#view_tab_modal_generales').addClass('active');
    });
});
