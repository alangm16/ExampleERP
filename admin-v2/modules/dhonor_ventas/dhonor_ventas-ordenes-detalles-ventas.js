axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-app',
    data: 
    {
        // Datos para la orden de venta
        FOLIO_ORDEN: '',
        ID_ALMACEN: null,
        ID_CLIENTE: null,

        // Campos "resueltos" que `app` llenará (decláralos para que sean reactivos)
        FOLIO_CLIENTE: '',
        NOMBRE_ALMACEN: '',
        NOMBRE_CLIENTE: '',
    },
    mounted: function ()
    {
    },
    methods: 
    {
        obtener_folio_cliente()   { return this.FOLIO_CLIENTE || ''; },
        obtener_nombre_almacen()  { return this.NOMBRE_ALMACEN || ''; },
        obtener_nombre_cliente() { return this.NOMBRE_CLIENTE || ''; },
    }
});


var app = new Vue(
{
    el: '#vue-content',
    vuetify: new Vuetify(),
    data:
    {
        clientes: [],
        almacenes: [],
        estados_orden: [],
        productos: [],
        ordenes_venta: [],
        total_registros: 0,
        total_paginas: 0,
        busqueda_cliente: '',
        // Datos para la orden de venta
        FOLIO_ORDEN: '',
        ID_ALMACEN: null,
        ID_CLIENTE: null,
        FECHA_ORDEN: '',
        FECHA_EVENTO: '',
        FECHA_PROMESA: '',
        FECHA_BRINDIS: '',
        OBSERVACIONES: '',
        estado_orden_texto: 'PLANIFICADO',
        // Datos para el detalle de personas
        personas_detalle: [],
        total_orden: 0,
        // Variables para control de stock
        hay_problemas_stock: false,
        productos_con_problemas_stock: [],
        puede_fabricar_todo: true,
        total_extra: 0
    },

    mounted: async function()
    {
        await this.get_clientes();
        await this.get_almacenes();
        await this.get_estados_orden();
        await this.get_productos();
        this.inicializar_formulario();
        this.asegurar_ids_temporales();
    },

    // Este watcher se activa cuando cambia el FOLIO_ORDEN, ID_ALMACEN y ID_CLIENTE en `app`
    watch: 
    {
        FOLIO_ORDEN(newVal) 
        {
            if (window.appSearch) window.appSearch.FOLIO_ORDEN = newVal;
        },

        ID_ALMACEN(newVal) 
        {
            // Sincroniza el objeto completo en appSearch
            if (window.appSearch) 
            {
                window.appSearch.ID_ALMACEN = newVal;
                window.appSearch.NOMBRE_ALMACEN = newVal ? newVal.NOMBRE : '';
            }
            // Cuando cambia el ID_ALMACEN filtra los productos disponibles para ese almacén
            this.get_productos();
        },

        ID_CLIENTE(newVal) 
        {
            if (window.appSearch) 
            {
                window.appSearch.ID_CLIENTE = newVal;
                window.appSearch.NOMBRE_CLIENTE = newVal ? newVal.NOMBRE_CLIENTE : '';
                window.appSearch.FOLIO_CLIENTE  = newVal ? newVal.FOLIO_CLIENTE  : '';
            }
        }
    },

    computed:
    {
        hay_productos_seleccionados: function()
        {
            return this.personas_detalle.some(persona => persona.ID_PRODUCTO && persona.ID_PRODUCTO !== '');
        }
    },

    methods:
    {
        obtener_texto_cliente: function(item)
        {
            if(!item)
            {
                return '';
            }
            const folio = item.FOLIO_CLIENTA || '';
            const nombre = item.NOMBRE_CLIENTE || '';
            if(folio && nombre)
            {
                return `${folio} - ${nombre}`;
            }
            return nombre || folio;
        },

        filtrar_clientes_autocomplete: function(item, query_text, item_text)
        {
            if(!item || !query_text)
            {
                return true;
            }
            const texto_busqueda = query_text.toLowerCase();
            const nombre = (item.NOMBRE_CLIENTE || '').toLowerCase();
            const folio = (item.FOLIO_CLIENTA || '').toLowerCase();
            return nombre.includes(texto_busqueda) || folio.includes(texto_busqueda);
        },

        get_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/clientes/all/');
            
            if(response.data.response == "success")
            {
                this.clientes = response.data.data;
            }
        },
        get_estados_orden: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/estados_orden/');
            
            if(response.data.response == "success")
            {
                this.estados_orden = response.data.data;
            }
        },

        get_ordenes_venta: async function()
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/');
                if(response.data.response === "success")
                {
                    this.ordenes_venta = response.data.data;
                    this.total_registros = response.data.total_registros;
                    this.total_paginas = response.data.total_paginas;
                }
                else
                {
                    toastr.error('Error al obtener las órdenes: ' + response.data.message);
                }
            }
            catch(error)
            {
                toastr.error('Error al obtener las órdenes: ' + error.message);
            }
        },

        get_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/dhonor/ventas/almacenes/all/');
            
            if(response.data.response == "success")
            {
                this.almacenes = response.data.data;
            }
        },

        get_productos: async function()
        {
            // Si no hay almacén seleccionado, limpia la lista de productos
            if(!this.ID_ALMACEN) 
            {
                this.productos = [];
                return;
            }
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/productos/all/?id_almacen=${this.ID_ALMACEN.ID_ALMACEN}`);
                if(response.data.response === "success") 
                {
                    this.productos = response.data.data || [];
                }
                else 
                {
                    this.productos = [];
                }
            } 
            catch (error) 
            {
                this.productos = [];
            }
        },

        validar_stock_personas: async function()
        {
            if(!this.ID_ALMACEN || this.personas_detalle.length === 0)
            {
                this.hay_problemas_stock = false;
                this.productos_con_problemas_stock = [];
                this.total_extra = 0;
                return;
            }

            const personas_validas = this.personas_detalle.filter(persona => persona.ID_TEMPORAL && persona.ID_PRODUCTO && persona.CANTIDAD);

            if(personas_validas.length === 0)
            {
                this.hay_problemas_stock = false;
                this.productos_con_problemas_stock = [];
                this.total_extra = 0;
                return;
            }

            try
            {
                const data_validacion = {
                    id_almacen: this.ID_ALMACEN.ID_ALMACEN,
                    personas: personas_validas
                };

                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/validar_stock_recetas/', data_validacion);
                
                if(response.data.response === "success")
                {
                    this.productos_con_problemas_stock = response.data.personas_con_problemas || [];
                    this.hay_problemas_stock = response.data.hay_problemas;
                    this.puede_fabricar_todo = response.data.puede_fabricar_todo;
                    this.total_extra = response.data.total_extra || 0;
                }
                else
                {
                    this.hay_problemas_stock = false;
                    this.productos_con_problemas_stock = [];
                    this.total_extra = 0;
                }
            }
            catch(error)
            {
                this.hay_problemas_stock = false;
                this.productos_con_problemas_stock = [];
                this.total_extra = 0;
            }
        },

        inicializar_formulario: function()
        {
            this.FOLIO_ORDEN = '';
            this.ID_ALMACEN = null;
            this.ID_CLIENTE = null;
            this.FECHA_ORDEN = this.get_fecha_actual();
            this.FECHA_EVENTO = '';
            this.OBSERVACIONES = '';
            this.personas_detalle = [];
            this.total_orden = 0;
            this.hay_problemas_stock = false;
            this.productos_con_problemas_stock = [];
            this.puede_fabricar_todo = true;
            this.total_extra = 0;
        },

        asegurar_ids_temporales: function()
        {
            // Asegurar que todas las personas tengan ID_TEMPORAL
            this.personas_detalle.forEach(persona => {
                if(!persona.ID_TEMPORAL) {
                    persona.ID_TEMPORAL = Date.now() + Math.random();
                }
            });
        },

        redireccion_vista_ordenes_de_venta: function () 
        {
            window.location.href = '?view=dhonor_ventas-ordenes-ventas';
        },

        get_fecha_actual: function()
        {
            const hoy = new Date();
            const año = hoy.getFullYear();
            const mes = String(hoy.getMonth() + 1).padStart(2, '0');
            const dia = String(hoy.getDate()).padStart(2, '0');
            return `${año}-${mes}-${dia}`;
        },

        agregar_persona: function()
        {
            const nueva_persona = {
                ID_TEMPORAL: Date.now() + Math.random(), // ID único temporal
                ID_PRODUCTO: '',
                FOLIO_PERSONA: '',
                NOMBRE_COMPLETO: '',
                TELEFONO_PERSONA: '',
                RELACION_CLIENTE: '',
                CANTIDAD: 1,
                PRECIO_UNITARIO: 0,
                PRECIO_ADICIONAL: 0,
                SUBTOTAL: 0,
                TALLA: '',
                ID_TALLA: '',
                COLOR: '',
                MEDIDA_BUSTO: null,
                MEDIDA_CINTURA: null,
                MEDIDA_CADERA: null,
                MEDIDA_ALTURA: null,
                ESPECIFICACIONES: '',
                DETALLES_ESPECIALES: '',
                OBSERVACIONES: '',
                tallas_disponibles: [],
                precio_talla: 0,
                busqueda_producto: ''
            };
            this.personas_detalle.push(nueva_persona);
            this.asegurar_ids_temporales();
        },

        seleccionar_producto: async function(index)
        {
            const persona = this.personas_detalle[index];
            if(persona.ID_PRODUCTO)
            {
                const producto_seleccionado = this.productos.find(p => p.ID_PRODUCTO == persona.ID_PRODUCTO);
                if(producto_seleccionado)
                {
                    const precio = producto_seleccionado.PRECIO_VENTA_ALMACEN ? parseFloat(producto_seleccionado.PRECIO_VENTA_ALMACEN) : 0;
                    Vue.set(persona, 'PRECIO_UNITARIO', precio);
                    this.calcular_subtotal(index);
                }
                else
                {
                    Vue.set(persona, 'PRECIO_UNITARIO', 0);
                    this.calcular_subtotal(index);
                }
                
                await this.cargar_tallas_producto(index, persona.ID_PRODUCTO);
            }
            else
            {
                Vue.set(persona, 'PRECIO_UNITARIO', 0);
                persona.tallas_disponibles = [];
                persona.TALLA = '';
                persona.ID_TALLA = '';
                persona.precio_talla = 0;
                this.calcular_subtotal(index);
            }
        },

        filtrar_productos_autocomplete: function(item, query_text, item_text)
        {
            if(!item || !query_text)
            {
                return true;
            }
            const texto_query = query_text.toLowerCase();
            const texto_producto = (item.NOMBRE_PRODUCTO || '').toLowerCase();
            const texto_sku = (item.SKU || '').toLowerCase();
            return texto_producto.includes(texto_query) || texto_sku.includes(texto_query);
        },

        cargar_tallas_producto: async function(index, id_producto)
        {
            try
            {
                const response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/productos/get_tallas/?id_producto=${id_producto}`);
                if(response.data.response == "success")
                {
                    const persona = this.personas_detalle[index];
                    persona.tallas_disponibles = response.data.data;
                    persona.TALLA = '';
                    persona.ID_TALLA = '';
                    persona.precio_talla = 0;
                }
                else
                {
                    const persona = this.personas_detalle[index];
                    persona.tallas_disponibles = [];
                    persona.TALLA = '';
                    persona.ID_TALLA = '';
                    persona.precio_talla = 0;
                }
            }
            catch(error)
            {
                const persona = this.personas_detalle[index];
                persona.tallas_disponibles = [];
                persona.TALLA = '';
                persona.ID_TALLA = '';
                persona.precio_talla = 0;
            }
        },

        seleccionar_talla: function(index)
        {
            const persona = this.personas_detalle[index];
            if(persona.ID_TALLA)
            {
                const talla_seleccionada = persona.tallas_disponibles.find(t => t.ID_TALLA == persona.ID_TALLA);
                if(talla_seleccionada)
                {
                    persona.precio_talla = parseFloat(talla_seleccionada.PRECIO_ADICIONAL || 0);
                    persona.TALLA = talla_seleccionada.NOMBRE_TALLA;
                }
                else
                {
                    persona.precio_talla = 0;
                    persona.TALLA = '';
                }
            }
            else
            {
                persona.precio_talla = 0;
                persona.TALLA = '';
            }
            this.calcular_subtotal(index);
        },

        eliminar_persona: async function(index)
        {
            this.personas_detalle.splice(index, 1);
            this.calcular_total_orden();
        },

        calcular_subtotal: async function(index)
        {
            const persona = this.personas_detalle[index];
            const cantidad = parseFloat(persona.CANTIDAD) || 0;
            const precio_unitario = parseFloat(persona.PRECIO_UNITARIO) || 0;
            const precio_adicional = parseFloat(persona.PRECIO_ADICIONAL) || 0;
            const precio_talla = parseFloat(persona.precio_talla) || 0;
            
            persona.SUBTOTAL = (cantidad * precio_unitario) + precio_adicional + precio_talla;
            this.calcular_total_orden();
        },

        calcular_total_orden: function()
        {
            this.total_orden = this.personas_detalle.reduce((total, persona) => {
                return total + (parseFloat(persona.SUBTOTAL) || 0);
            }, 0);
        },

        validar_formulario_completo: function()
        {
            // Validar datos básicos de la orden
            if(!this.FOLIO_ORDEN || !this.ID_ALMACEN || !this.ID_CLIENTE || !this.FECHA_ORDEN)
            {
                return false;
            }
            
            // Validar que hay al menos una persona
            if(this.personas_detalle.length === 0)
            {
                return false;
            }
            
            // Validar cada persona
            for(let i = 0; i < this.personas_detalle.length; i++)
            {
                const persona = this.personas_detalle[i];
                if(!persona.ID_PRODUCTO || !persona.NOMBRE_COMPLETO || !persona.CANTIDAD || !persona.PRECIO_UNITARIO)
                {
                    return false;
                }
            }
            
            return true;
        },

        obtener_folio_cliente: function()
        {
            return this.ID_CLIENTE ? this.ID_CLIENTE.FOLIO_CLIENTE : '';
        },

        obtener_nombre_almacen: function()
        {
            return this.ID_ALMACEN ? this.ID_ALMACEN.NOMBRE : '';
        },

        obtener_nombre_cliente: function()
        {
            return this.ID_CLIENTE ? this.ID_CLIENTE.NOMBRE_CLIENTE : '';
        },

        validar_disponibilidad_insumos: async function()
        {
            const productos_orden = this.personas_detalle
                .filter(persona => persona.ID_PRODUCTO && persona.CANTIDAD)
                .map(persona => ({
                    id_producto: persona.ID_PRODUCTO,
                    cantidad: persona.CANTIDAD
                }));

            const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/validar_y_reservar_insumos/', {
                id_almacen: this.ID_ALMACEN.ID_ALMACEN,
                productos: productos_orden,
                modo: 'validar'
            });

            return response.data;
        },

        guardar_orden_completa: async function()
        {
            if(!this.FOLIO_ORDEN)
            {
                toastr.error('Debe ingresar un folio de orden');
                return;
            }

            if(!this.ID_ALMACEN)
            {
                toastr.error('Debe seleccionar un almacén');
                return;
            }
            
            if(!this.ID_CLIENTE)
            {
                toastr.error('Debe seleccionar un cliente');
                return;
            }
        
            if(!this.FECHA_ORDEN)
            {
                toastr.error('Debe seleccionar una fecha de orden');
                return;
            }
            
            if(this.personas_detalle.length === 0)
            {
                toastr.error('Debe agregar al menos una persona');
                return;
            }
            
            for(let i = 0; i < this.personas_detalle.length; i++)
            {
                const persona = this.personas_detalle[i];
                if(!persona.ID_PRODUCTO)
                {
                    toastr.error(`Debe seleccionar un producto en el item ${i + 1}`);
                    return;
                }
                if(!persona.NOMBRE_COMPLETO)
                {
                    toastr.error(`Debe ingresar el nombre completo en el item ${i + 1}`);
                    return;
                }
                if(!persona.CANTIDAD || persona.CANTIDAD <= 0)
                {
                    toastr.error(`Debe ingresar una cantidad válida en el item ${i + 1}`);
                    return;
                }
                if(!persona.PRECIO_UNITARIO || persona.PRECIO_UNITARIO <= 0)
                {
                    toastr.error(`Debe ingresar un precio unitario válido en el item ${i + 1}`);
                    return;
                }
            }

            bloquear_elemento('body', '#000000', 0.2, null, "Validando disponibilidad de insumos...");
            
            let validacion_insumos;
            try
            {
                validacion_insumos = await this.validar_disponibilidad_insumos();
            }
            catch(error)
            {
                desbloquear_elemento();
                toastr.error('Error al validar disponibilidad de insumos');
                return;
            }
            
            desbloquear_elemento();

            if(validacion_insumos.response !== "success")
            {
                toastr.error(validacion_insumos.message || 'Error al validar insumos');
                return;
            }

            const datos_insumos = validacion_insumos.data;
            let modo_reserva = null;


            if(datos_insumos.tiene_todos_insumos)
            {
                const confirmacion = await Swal.fire({
                    title: '✅ Todos los insumos disponibles',
                    html: `Se guardará la orden de venta: <strong>${this.FOLIO_ORDEN}</strong><br>
                           Cliente: <strong>${this.obtener_nombre_cliente()}</strong><br>
                           Total de personas: <strong>${this.personas_detalle.length}</strong><br>
                           Total: <strong>$${this.total_orden.toFixed(2)}</strong><br><br>
                           <div class="alert alert-success mb-0">
                               <strong>ℹ️ Los insumos se reservarán automáticamente</strong>
                           </div>`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar y reservar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33'
                });
                
                if(!confirmacion.isConfirmed)
                {
                    return;
                }
                
                modo_reserva = 'reservar_todo';
            }
            else
            {
                const total_faltantes = datos_insumos.total_insumos_faltantes || 0;
                const total_parciales = datos_insumos.total_insumos_parciales || 0;
                const productos_sin_recetas = datos_insumos.productos_sin_recetas || [];
                
                let mensaje_html = `<div class="mb-3">
                    <strong>Orden:</strong> ${this.FOLIO_ORDEN}<br>
                    <strong>Cliente:</strong> ${this.obtener_nombre_cliente()}<br>
                    <strong>Total:</strong> $${this.total_orden.toFixed(2)}
                </div>`;
                
                if(productos_sin_recetas.length > 0)
                {
                    mensaje_html += `<div class="alert alert-info">
                        ℹ️ <strong>${productos_sin_recetas.length} producto(s) sin recetas configuradas</strong><br>
                        <small>Estos productos no requieren insumos para fabricación</small>
                    </div>`;
                }
                
                if(total_faltantes > 0)
                {
                    mensaje_html += `<div class="alert alert-danger">
                        ⚠️ <strong>${total_faltantes} insumo(s) sin stock</strong>
                    </div>`;
                }
                
                if(total_parciales > 0)
                {
                    mensaje_html += `<div class="alert alert-warning">
                        ⚠️ <strong>${total_parciales} insumo(s) con stock parcial</strong>
                    </div>`;
                }
                
                const resultado = await Swal.fire({
                    title: '⚠️ Validación de insumos',
                    html: mensaje_html,
                    icon: 'warning',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Guardar y reservar disponibles',
                    denyButtonText: 'Ver detalle de insumos',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#3085d6',
                    denyButtonColor: '#FFA800',
                    cancelButtonColor: '#d33',
                    reverseButtons: false
                });
                
                if(resultado.isDenied)
                {
                    this.mostrar_detalle_insumos(datos_insumos);
                    return;
                }
                
                if(!resultado.isConfirmed)
                {
                    return;
                }
                
                modo_reserva = 'reservar_parcial';
            }

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando orden completa...");
            
            try
            {
                // 1. Primero insertar la orden de venta
                const orden_data = 
                {
                    FOLIO_ORDEN: this.FOLIO_ORDEN,
                    ID_ALMACEN: this.ID_ALMACEN.ID_ALMACEN,
                    ID_CLIENTE: this.ID_CLIENTE.ID_CLIENTE,
                    FECHA_ORDEN: this.FECHA_ORDEN,
                    FECHA_EVENTO: this.FECHA_EVENTO || null,
                    FECHA_PROMESA: this.FECHA_PROMESA || null,
                    FECHA_BRINDIS: this.FECHA_BRINDIS || null,
                    OBSERVACIONES: this.OBSERVACIONES || null
                };
                
                const orden_response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/insert_orden/', orden_data);
                
                if(orden_response.data.response !== "success")
                {
                    throw new Error(orden_response.data.title);
                }
                
                const id_orden_venta = orden_response.data.data.id_orden_venta;
                
                // 2. Luego insertar cada detalle de persona
                for(let i = 0; i < this.personas_detalle.length; i++)
                {
                    const persona = this.personas_detalle[i];
                    const detalle_data = {
                        ID_ORDEN_VENTA: id_orden_venta,
                        ID_PRODUCTO: persona.ID_PRODUCTO,
                        FOLIO_PERSONA: persona.FOLIO_PERSONA || null,
                        NOMBRE_COMPLETO: persona.NOMBRE_COMPLETO,
                        TELEFONO_PERSONA: persona.TELEFONO_PERSONA || null,
                        RELACION_CLIENTE: persona.RELACION_CLIENTE || null,
                        CANTIDAD: persona.CANTIDAD,
                        PRECIO_UNITARIO: persona.PRECIO_UNITARIO,
                        PRECIO_ADICIONAL: persona.PRECIO_ADICIONAL || 0,
                        TALLA: persona.TALLA || null,
                        COLOR: persona.COLOR || null,
                        MEDIDA_BUSTO: persona.MEDIDA_BUSTO || null,
                        MEDIDA_CINTURA: persona.MEDIDA_CINTURA || null,
                        MEDIDA_CADERA: persona.MEDIDA_CADERA || null,
                        MEDIDA_ALTURA: persona.MEDIDA_ALTURA || null,
                        ESPECIFICACIONES: persona.ESPECIFICACIONES || null,
                        DETALLES_ESPECIALES: persona.DETALLES_ESPECIALES || null,
                        OBSERVACIONES: persona.OBSERVACIONES || null
                    };
                    
                    const detalle_response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/detalle_ordenes/insert_detalle/', detalle_data);
                    
                    if(detalle_response.data.response !== "success")
                    {
                        throw new Error(`Error al guardar persona ${i + 1}: ${detalle_response.data.title}`);
                    }
                    
                    const id_detalle_orden = detalle_response.data.data.id_detalle_orden;
                    this.personas_detalle[i].ID_DETALLE_ORDEN = id_detalle_orden;
                }
                
                if(modo_reserva && (modo_reserva === 'reservar_todo' || modo_reserva === 'reservar_parcial'))
                {
                    
                    bloquear_elemento('body', '#000000', 0.2, null, "Reservando insumos...");
                    
                    const productos_orden = this.personas_detalle
                        .filter(persona => persona.ID_PRODUCTO && persona.CANTIDAD)
                        .map(persona => ({
                            id_producto: persona.ID_PRODUCTO,
                            cantidad: persona.CANTIDAD,
                            id_detalle_orden: persona.ID_DETALLE_ORDEN || null
                        }));


                    const reserva_response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/validar_y_reservar_insumos/', {
                        id_almacen: this.ID_ALMACEN.ID_ALMACEN,
                        productos: productos_orden,
                        modo: modo_reserva,
                        id_orden: id_orden_venta
                    });
                    
                    
                    if(reserva_response.data.response === "success")
                    {
                        const datos_reserva = reserva_response.data.data;
                        const total_reservados = datos_reserva.total_insumos_completos + datos_reserva.total_insumos_parciales;
                        const total_faltantes = datos_reserva.total_insumos_faltantes;
                        
                        if(total_faltantes > 0)
                        {
                            toastr.warning(`Reservados ${total_reservados} insumos. ${total_faltantes} insumos quedan pendientes`, 'Reserva parcial');
                        }
                        else
                        {
                            toastr.success(`Se reservaron ${total_reservados} insumos correctamente`, 'Reserva completa');
                        }
                    }
                    else
                    {
                        toastr.warning('Orden guardada pero no se pudieron reservar los insumos');
                    }
                }
                
                desbloquear_elemento();
                
                toastr.success('Orden guardada exitosamente');
                
                appModalPago.mostrar_modal(id_orden_venta, this.total_orden, this.personas_detalle);
            }
            catch(error)
            {
                toastr.error('Error al guardar la orden: ' + error.message);
            }
            finally
            {
                desbloquear_elemento();
            }
        },

        mostrar_detalle_insumos: async function(datos_insumos)
        {
            let html_tabla = '<div style="max-height: 400px; overflow-y: auto;">';
            html_tabla += '<table class="table table-bordered table-sm">';
            html_tabla += '<thead><tr><th>SKU</th><th>Insumo</th><th>Necesario</th><th>Disponible</th><th>Estado</th></tr></thead><tbody>';
            
            if(datos_insumos.insumos_completos && datos_insumos.insumos_completos.length > 0)
            {
                datos_insumos.insumos_completos.forEach(insumo => {
                    html_tabla += `<tr class="table-success">
                        <td>${insumo.SKU}</td>
                        <td>${insumo.NOMBRE_INSUMO}</td>
                        <td>${insumo.CANTIDAD_NECESARIA}</td>
                        <td>${insumo.STOCK_DISPONIBLE}</td>
                        <td><span class="badge badge-success">Completo</span></td>
                    </tr>`;
                });
            }
            
            if(datos_insumos.insumos_parciales && datos_insumos.insumos_parciales.length > 0)
            {
                datos_insumos.insumos_parciales.forEach(insumo => {
                    html_tabla += `<tr class="table-warning">
                        <td>${insumo.SKU}</td>
                        <td>${insumo.NOMBRE_INSUMO}</td>
                        <td>${insumo.CANTIDAD_NECESARIA}</td>
                        <td>${insumo.STOCK_DISPONIBLE}</td>
                        <td><span class="badge badge-warning">Parcial (falta ${insumo.CANTIDAD_FALTANTE})</span></td>
                    </tr>`;
                });
            }
            
            if(datos_insumos.insumos_faltantes && datos_insumos.insumos_faltantes.length > 0)
            {
                datos_insumos.insumos_faltantes.forEach(insumo => {
                    html_tabla += `<tr class="table-danger">
                        <td>${insumo.SKU}</td>
                        <td>${insumo.NOMBRE_INSUMO}</td>
                        <td>${insumo.CANTIDAD_NECESARIA}</td>
                        <td>0</td>
                        <td><span class="badge badge-danger">Sin stock</span></td>
                    </tr>`;
                });
            }
            
            html_tabla += '</tbody></table></div>';
            
            const resultado = await Swal.fire({
                title: 'Detalle de insumos',
                html: html_tabla,
                icon: 'info',
                width: '800px',
                showCancelButton: true,
                confirmButtonText: 'Guardar orden de todas formas',
                cancelButtonText: 'Volver',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d'
            });
            
            if(resultado.isConfirmed)
            {
                this.guardar_orden_completa();
            }
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha) return '';
            const date = new Date(fecha);
            return date.toLocaleDateString('es-MX');
        },

        formatear_fecha_segura(fecha) 
        {
            if (!fecha) return '';
            const partes = fecha.split('-'); // ["YYYY","MM","DD"]
            return `${partes[2]}/${partes[1]}/${partes[0]}`; // "DD/MM/YYYY"
        },
        obtener_clase_estado: function(estado)
        {
            switch(estado)
            {
                case 'PLANIFICADO':
                    return 'badge-warning';
                case 'CONFIRMADO':
                    return 'badge-primary';
                case 'ENTREGADO':
                    return 'badge-success';
                case 'CANCELADO':
                    return 'badge-danger';
                default:
                    return 'badge-secondary';
            }
        },
        mostrar_modal_insumos_faltantes: function()
        {
            if(typeof appModalInsumos !== 'undefined')
            {
                appModalInsumos.mostrar_modal();
            }
        },

        mostrar_modal_imprimir: function()
        {
            appModalImprimir.mostrar_modal();
        },

    }
});

var appModalImprimir = new Vue(
{
    el: '#vue-modal-imprimir-orden',
    data: 
    {
        orden_imprimir: ''
    },
    mounted: function() 
    {
    },
    methods: 
    {
        mostrar_modal: function() 
        {
            this.generar_html_orden();
            $("#vue-modal-imprimir-orden").modal('show');
        },

        generar_html_orden: function() 
        {
            // Obtener datos de la instancia principal
            const folio = app.FOLIO_ORDEN;
            const fecha_orden = app.FECHA_ORDEN;
            const fecha_evento = app.FECHA_EVENTO;
            const observaciones = app.OBSERVACIONES;
            const personas_detalle = app.personas_detalle;
            const total_orden = app.total_orden;
            const productos = app.productos;
            
            const cliente_nombre = app.obtener_nombre_cliente();
            const cliente_folio = app.obtener_folio_cliente();
            const almacen_nombre = app.obtener_nombre_almacen();
            
            // Formatear fecha para el ticket
            const formatear_fecha_ticket = function(fecha) {
                if (!fecha) return '';
                const partes = fecha.split('-'); // ["YYYY","MM","DD"]
                return `${partes[2]}/${partes[1]}/${partes[0]}`; // "DD/MM/YYYY"
            };

            const formatear_hora = function() 
            {
                const ahora = new Date();
                return ahora.toLocaleTimeString('es-MX', 
                {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };
            
            let html = `
                <div class="reporte" id="ticket" style="color: black!important; font-weight: 600!important;">
                    <div class="" style="max-width: 500px; margin: 0 auto;">
                        <center>
                            <div class="" style="text-align: -webkit-center; margin-top:0;">
                                <p style="margin: 1px 0;"><h2 style="font-size: 22px;">D'Honor</h2></p>
                                <p style="margin: 1px 0; font-size: 16px;">Vestidos de Novia</p>
                                <p style="margin: 1px 0; font-size: 16px;">${almacen_nombre || 'Sucursal Principal'}</p>
                                <p style="margin: 2px 0;">
                                    <span style="float: left; font-size: 15px;">Folio: ${folio || 'Sin folio'}</span>
                                    <span style="float: center; font-size: 15px;">${formatear_hora()}</span>
                                    <span style="float: right; font-size: 15px; padding-right:3px;">${formatear_fecha_ticket(fecha_orden)}</span>
                                </p>
                                <p style="margin: 1px 0; font-size: 14px; text-align: left;">
                                    <strong>Cliente:</strong> ${cliente_nombre || 'Sin cliente'}<br>
                                    ${cliente_folio ? `<strong>Folio:</strong> ${cliente_folio}<br>` : ''}
                                    <strong>Estado:</strong> PENDIENTE
                                </p>
                            </div>
                        </center>
                        `;
                        
            html += `
                <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; width: 100%; max-width: 500px; font-size: 14px">
                    <tr style="vertical-align:top;">
                        <th width="8%" style="text-align:left;"> # </th>
                        <th width="42%" style="text-align:left;">Persona/Producto</th>
                        <th width="18%" style="text-align:center;">Precio</th>
                        <th width="12%" style="text-align:center;">Cant.</th>
                        <th width="20%" style="text-align:right; padding-right:3px;">Total</th>
                    </tr> 
            `;
            
            if(personas_detalle.length > 0) {
                personas_detalle.forEach((persona, index) => 
                {
                    index++;
                    const producto_nombre = productos.find(p => p.ID_PRODUCTO == persona.ID_PRODUCTO)?.NOMBRE_PRODUCTO || 'Sin producto';
                    html += `
                        <tr style="vertical-align:top;">
                            <td style="text-align:left;">${index}</td>
                            <td style="text-align:left;">
                                <strong>${persona.NOMBRE_COMPLETO || 'Sin nombre'}</strong><br>
                                <span style="font-size: 12px;">${producto_nombre}`;
                    
                    // Agregar talla al lado del producto si existe
                    if(persona.TALLA) 
                    {
                        html += ` - Talla: ${persona.TALLA}`;
                    }
                    
                    html += `</span>`;
                    
                    html += `
                            </td>
                            <td style="text-align:center;">$ ${parseFloat(persona.PRECIO_UNITARIO || 0).toFixed(2)}</td>
                            <td style="text-align:center;">${persona.CANTIDAD || 0}</td>
                            <td style="text-align:right; padding-right: 3px;"> 
                                $ ${parseFloat(persona.SUBTOTAL || 0).toFixed(2)}`;
                    
                    if(persona.PRECIO_ADICIONAL && parseFloat(persona.PRECIO_ADICIONAL) > 0) 
                    {
                        html += `<br><span style="font-size: 11px; color: #666;">+ $${parseFloat(persona.PRECIO_ADICIONAL).toFixed(2)}</span>`;
                    }
                    
                    html += `
                            </td>
                        </tr>
                    `;
                });
            } 
            else 
            {
                html += `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #666;">No hay personas agregadas</td>
                    </tr>
                `;
            }
            
            html += `
                </table>   
    
                <div class="info_subtotal" style="max-width: 500px; font-size: 15px; text-align: right; ">
                    <div class="col-12" style="margin-right: 1px; ">
                        <b>Subtotal:</b> $${total_orden.toFixed(2)}
                    </div>
                </div>
                
                <div class="info_subtotal" style="max-width: 500px; font-size: 15px; text-align: right; border-top: solid 1.5px #ABABAB;">
                    <b>Total:</b> $${total_orden.toFixed(2)}
                </div> 
                
                <div class="col-12" style="margin-right: 1px; border-top: solid 1.5px #ABABAB; text-align: center !important;">
                    <strong>Método de pago:</strong> Por confirmar<br>
                </div>
            </div>
            
            ${fecha_evento ? `
            <div style="text-align: center; margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 3px;">
                <strong>Fecha Evento:</strong> ${formatear_fecha_ticket(fecha_evento)}
            </div>
            ` : ''}
            
            ${observaciones ? `
            <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 3px; font-size: 12px;">
                <strong>Observaciones:</strong><br>
                ${observaciones}
            </div>
            ` : ''}
            
            <div style="text-align:center;">
                <br>
                <p style="font-size:15px"> ORD: ${folio || 'Sin folio'}</p>
                <br>
                <h3 style="font-size:15px">¡GRACIAS POR SU PREFERENCIA!</h3>
                <p style="font-size:12px; color: #666;">D'Honor - Vestidos de Novia</p>
            </div>
        </div>
            `;
            
            this.orden_imprimir = html;
        },

        imprimir_orden: async function() 
        {
            await $('#orden_imprimir').printThis({
                importCSS: false,
                importStyle: true,
                printContainer: true,
                pageTitle: `Orden de Venta - ${app.FOLIO_ORDEN}`,
                header: null,
                footer: null,
                loadCSS:
                [
                    "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
                ],
                printDelay: 1000,
                base: false,
                removeInline: false,
                removeInlineSelector: "*",
                printDelay: 1000,
                header: null,
                formValues: true,
                canvas: false,
                doctypeString: '<!DOCTYPE html>',
                removeScripts: false,
                copyTagClasses: false,
                style: `
                    @media print 
                    {
                        body { margin: 0 !important; padding: 0 !important; }
                        .reporte { max-width: 500px !important; margin: 0 auto !important; }
                        #ticket { max-width: 500px !important; margin: 0 auto !important; }
                        table { max-width: 500px !important; }
                        .info_subtotal { max-width: 500px !important; }
                    }
                `
            });
            
            $("#vue-modal-imprimir-orden").modal('hide');
        }
    }
});

var appModalInsumos = new Vue(
{
    el: '#vue-modal-insumos-faltantes',
    data: 
    {
        productos_con_problemas: []
    },
    mounted: function() 
    {
    },
    methods: 
    {
        mostrar_modal: function() 
        {
            // Actualizar nombres de personas antes de mostrar el modal
            const productos_actualizados = (app.productos_con_problemas_stock || []).map(persona => {
                const persona_original = app.personas_detalle.find(p => p.ID_TEMPORAL === persona.ID_TEMPORAL);
                if(persona_original && persona_original.NOMBRE_COMPLETO) {
                    return {
                        ...persona,
                        NOMBRE_COMPLETO: persona_original.NOMBRE_COMPLETO
                    };
                }
                return persona;
            });
            
            this.productos_con_problemas = productos_actualizados;
            $("#vue-modal-insumos-faltantes").modal('show');
        }
    }
});

var appModalPago = new Vue(
{
    el: '#vue-modal-pago',
    data:
    {
        total_orden: 0,
        monto_pago_inicial: 0,
        metodo_pago: 'EFECTIVO',
        referencia_pago: '',
        observaciones_pago: '',
        id_orden_venta_guardada: null,
        fecha_primer_pago: '',
        folio_ingreso: '',
        tipo_pago_detallable: '0',
        personas_detalle: []
    },
    computed:
    {
        total_pagos_personas: function()
        {
            if(this.tipo_pago_detallable == '1')
            {
                return this.personas_detalle.reduce((total, persona) => {
                    return total + (parseFloat(persona.monto_pago) || 0);
                }, 0);
            }
            return 0;
        }
    },
    watch:
    {
        // Actualiza monto_pago_inicial cuando cambia el tipo de pago o los pagos individuales
        tipo_pago_detallable: function(nuevoValor)
        {
            if(nuevoValor == '1')
            {
                // Al cambiar a pago por persona, resetear los montos individuales
                this.personas_detalle.forEach(p => {
                    p.monto_pago = 0;
                });
            }
            else
            {
                // Al cambiar a pago general, resetear el monto
                this.monto_pago_inicial = 0;
            }
        },
        total_pagos_personas: function(nuevoTotal)
        {
            if(this.tipo_pago_detallable == '1')
            {
                this.monto_pago_inicial = nuevoTotal;
            }
        }
    },
    methods:
    {
        mostrar_modal: function(id_orden, total, personas_detalle)
        {
            this.id_orden_venta_guardada = id_orden;
            this.total_orden = total;
            this.monto_pago_inicial = 0;
            this.metodo_pago = 'EFECTIVO';
            this.referencia_pago = '';
            this.observaciones_pago = '';
            this.tipo_pago_detallable = '0';

            this.personas_detalle = personas_detalle.map(p => ({
                ...p,
                monto_pago: 0
            }));
            console.log(this.personas_detalle);
            // Inicializar fecha_primer_pago con la fecha actual (YYYY-MM-DD)
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0');
            const dd = String(hoy.getDate()).padStart(2, '0');
            this.fecha_primer_pago = `${yyyy}-${mm}-${dd}`;
            this.folio_ingreso = '';
            $('#vue-modal-pago').modal('show');
        },

        guardar_cuenta_cobrar: async function()
        {
            if(this.monto_pago_inicial < 0)
            {
                toastr.error('El monto del pago inicial no puede ser negativo');
                return;
            }

            if(this.monto_pago_inicial > this.total_orden)
            {
                toastr.error('El monto del pago inicial no puede ser mayor al total de la orden');
                return;
            }

            if(this.tipo_pago_detallable == '1')
            {
                for(let i = 0; i < this.personas_detalle.length; i++)
                {
                    const persona = this.personas_detalle[i];
                    const montoPago = parseFloat(persona.monto_pago) || 0;
                    const subtotal = parseFloat(persona.SUBTOTAL) || 0;
                    
                    if(montoPago > subtotal)
                    {
                        toastr.error(`El pago de ${persona.NOMBRE_COMPLETO} ($${montoPago.toFixed(2)}) no puede ser mayor a su subtotal ($${subtotal.toFixed(2)})`);
                        return;
                    }
                }
            }

            // Validación de FOLIO_INGRESO si se captura
            if(this.monto_pago_inicial > 0 && this.folio_ingreso)
            {
                const folioRegex = /^ING-\d{4}-\d{4}$/;
                if(!folioRegex.test(this.folio_ingreso))
                {
                    toastr.error('El folio de ingreso debe tener el formato ING-YYYY-NNNN (ej: ING-2025-0001)');
                    return;
                }
            }

            // Validación de REFERENCIA (opcional, pero si existe, sin espacios extremos y máx 50 caracteres)
            if(this.monto_pago_inicial > 0 && this.referencia_pago)
            {
                this.referencia_pago = this.referencia_pago.trim();
                if(this.referencia_pago.length > 50)
                {
                    toastr.error('La referencia no debe exceder 50 caracteres');
                    return;
                }
            }

            if(this.monto_pago_inicial > 0 && !this.metodo_pago)
            {
                toastr.error('Debe seleccionar un método de pago');
                return;
            }

            if(this.monto_pago_inicial > 0 && !this.fecha_primer_pago)
            {
                toastr.error('Debe seleccionar la fecha del primer pago');
                return;
            }

            bloquear_elemento('body', '#000000', 0.2, null, "Guardando cuenta por cobrar...");

            try
            {
                const detalle_personas = this.personas_detalle.map(persona => ({
                    ID_DETALLE_ORDEN: persona.ID_DETALLE_ORDEN || null,
                    SUBTOTAL: parseFloat(persona.SUBTOTAL || 0),
                    MONTO_PAGO: this.tipo_pago_detallable == '1' ? parseFloat(persona.monto_pago || 0) : null
                }));

                const falta_detalle = detalle_personas.some(p => !p.ID_DETALLE_ORDEN);
                if(falta_detalle)
                {
                    throw new Error('Algunas personas no tienen ID_DETALLE_ORDEN asignado');
                }

                const data_cuenta = {
                    ID_ORDEN_VENTA: this.id_orden_venta_guardada,
                    TOTAL_ORDEN: this.total_orden,
                    MONTO_PAGO_INICIAL: this.monto_pago_inicial || 0,
                    FECHA_PRIMER_PAGO: this.monto_pago_inicial > 0 ? this.fecha_primer_pago : null,
                    FECHA_ULTIMO_PAGO: this.monto_pago_inicial > 0 ? this.fecha_primer_pago : null,
                    FOLIO_INGRESO: this.monto_pago_inicial > 0 ? (this.folio_ingreso || null) : null,
                    REFERENCIA: this.monto_pago_inicial > 0 ? (this.referencia_pago || null) : null,
                    METODO_PAGO: this.monto_pago_inicial > 0 ? this.metodo_pago : null,
                    OBSERVACIONES_PAGO: this.monto_pago_inicial > 0 ? (this.observaciones_pago || null) : null,
                    FOLIO_INGRESO: this.monto_pago_inicial > 0 ? (this.folio_ingreso || null) : null,
                    DETALLE_PERSONAS: detalle_personas,
                    DETALLABLE: this.tipo_pago_detallable
                };

                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/crear_cuenta_cobrar/', data_cuenta);

                if(response.data.response !== "success")
                {
                    throw new Error(response.data.message || response.data.title);
                }

                $("#vue-modal-pago").modal('hide');
                
                const mensaje = this.monto_pago_inicial > 0 
                    ? 'Orden de venta y pago inicial registrados correctamente' 
                    : 'Orden de venta y cuenta por cobrar creadas correctamente';
                
                toastr.success(mensaje);

                app.inicializar_formulario();

                app.redireccion_vista_ordenes_de_venta();
            }
            catch(error)
            {
                toastr.error('Error al guardar la cuenta por cobrar: ' + error.message);
            }
            finally
            {
                desbloquear_elemento();
            }
        }
    },

    confirmar_orden: async function(id_orden_venta)
    {
        try
        {
            const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/confirmar_orden/', {
                ID_ORDEN_VENTA: id_orden_venta
            });

            if(response.data.response === "success")
            {
                toastr.success(response.data.message);
                this.get_ordenes_venta();
            }
            else
            {
                toastr.error(response.data.message);
            }
        }
        catch(error)
        {
            toastr.error('Error al confirmar la orden: ' + error.message);
        }
    },

    marcar_fabricada: async function(id_orden_venta)
    {
        try
        {
            const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/marcar_fabricada/', {
                ID_ORDEN_VENTA: id_orden_venta
            });

            if(response.data.response === "success")
            {
                toastr.success(response.data.message);
                this.get_ordenes_venta();
            }
            else
            {
                toastr.error(response.data.message);
            }
        }
        catch(error)
        {
            toastr.error('Error al marcar como fabricada: ' + error.message);
        }
    },

    marcar_entregada: async function(id_orden_venta)
    {
        try
        {
            const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/marcar_entregada/', {
                ID_ORDEN_VENTA: id_orden_venta
            });

            if(response.data.response === "success")
            {
                toastr.success(response.data.message);
                this.get_ordenes_venta();
            }
            else
            {
                toastr.error(response.data.message);
            }
        }
        catch(error)
        {
            toastr.error('Error al marcar como entregada: ' + error.message);
        }
    },

    cancelar_orden: async function(id_orden_venta, motivo = null)
    {
        try
        {
            const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/cancelar_orden/', {
                ID_ORDEN_VENTA: id_orden_venta,
                MOTIVO_CANCELACION: motivo
            });

            if(response.data.response === "success")
            {
                toastr.success(response.data.message);
                this.get_ordenes_venta();
            }
            else
            {
                toastr.error(response.data.message);
            }
        }
        catch(error)
        {
            toastr.error('Error al cancelar la orden: ' + error.message);
        }
    },

    mostrar_modal_confirmar_orden: function(id_orden_venta)
    {
        Swal.fire({
            title: '¿Confirmar orden?',
            text: 'Esta acción marcará la orden como confirmada y lista para fabricar',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, confirmar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#3699FF'
        }).then((result) => {
            if (result.isConfirmed) {
                this.confirmar_orden(id_orden_venta);
            }
        });
    },

    mostrar_modal_marcar_fabricada: function(id_orden_venta)
    {
        Swal.fire({
            title: '¿Marcar como fabricada?',
            text: 'Esta acción consumirá los insumos reservados y marcará la orden como fabricada',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, marcar como fabricada',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#1BC5BD'
        }).then((result) => {
            if (result.isConfirmed) {
                this.marcar_fabricada(id_orden_venta);
            }
        });
    },

    mostrar_modal_marcar_entregada: function(id_orden_venta)
    {
        Swal.fire({
            title: '¿Marcar como entregada?',
            text: 'Esta acción registrará la salida de inventario y marcará la orden como entregada',
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'Sí, marcar como entregada',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#1BC5BD'
        }).then((result) => {
            if (result.isConfirmed) {
                this.marcar_entregada(id_orden_venta);
            }
        });
    },

    mostrar_modal_cancelar_orden: function(id_orden_venta)
    {
        Swal.fire({
            title: '¿Cancelar orden?',
            text: 'Esta acción liberará los insumos reservados y cancelará la orden',
            icon: 'error',
            showCancelButton: true,
            confirmButtonText: 'Sí, cancelar',
            cancelButtonText: 'No cancelar',
            confirmButtonColor: '#F64E60',
            input: 'textarea',
            inputPlaceholder: 'Motivo de cancelación (opcional)',
            inputValidator: (value) => {
                return new Promise((resolve) => {
                    resolve();
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                this.cancelar_orden(id_orden_venta, result.value);
            }
        });
    },

    obtener_badge_estado: function(estado)
    {
        switch(estado)
        {
            case 'PLANIFICADO':
                return '<span class="badge badge-light-warning"><i class="fas fa-clock mr-1"></i> Planificado</span>';
            case 'CONFIRMADO':
                return '<span class="badge badge-light-info"><i class="fas fa-check-circle mr-1"></i> Confirmado</span>';
            case 'FABRICADA':
                return '<span class="badge badge-light-primary"><i class="fas fa-hammer mr-1"></i> Fabricada</span>';
            case 'ENTREGADO':
                return '<span class="badge badge-light-success"><i class="fas fa-box-open mr-1"></i> Entregado</span>';
            case 'CANCELADO':
                return '<span class="badge badge-light-danger"><i class="fas fa-times-circle mr-1"></i> Cancelado</span>';
            default:
                return '<span class="badge badge-light-secondary">' + estado + '</span>';
        }
    },

    obtener_botones_estado: function(estado, id_orden_venta)
    {
        let botones = '';
        
        switch(estado)
        {
            case 'PLANIFICADO':
                botones += '<button class="btn btn-sm btn-info mr-1" onclick="app.mostrar_modal_confirmar_orden(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-check mr-1"></i> Confirmar</button>';
                botones += '<button class="btn btn-sm btn-danger" onclick="app.mostrar_modal_cancelar_orden(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-times mr-1"></i> Cancelar</button>';
                break;
                
            case 'CONFIRMADO':
                botones += '<button class="btn btn-sm btn-primary mr-1" onclick="app.mostrar_modal_marcar_fabricada(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-hammer mr-1"></i> Marcar Fabricada</button>';
                botones += '<button class="btn btn-sm btn-danger" onclick="app.mostrar_modal_cancelar_orden(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-times mr-1"></i> Cancelar</button>';
                break;
                
            case 'FABRICADA':
                botones += '<button class="btn btn-sm btn-success mr-1" onclick="app.mostrar_modal_marcar_entregada(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-box-open mr-1"></i> Marcar Entregada</button>';
                botones += '<button class="btn btn-sm btn-danger" onclick="app.mostrar_modal_cancelar_orden(' + id_orden_venta + ')">';
                botones += '<i class="fas fa-times mr-1"></i> Cancelar</button>';
                break;
                
            case 'ENTREGADO':
                botones += '<span class="text-muted">Orden completada</span>';
                break;
                
            case 'CANCELADO':
                botones += '<span class="text-muted">Orden cancelada</span>';
                break;
                
            default:
                botones += '<span class="text-muted">Estado desconocido</span>';
        }
        
        return botones;
    }
});

// Inicializar Sticky Card
if (typeof KTLayoutStickyCard !== 'undefined') {
    KTLayoutStickyCard.init('kt_page_sticky_card');
}

