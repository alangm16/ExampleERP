axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var posDexie = new Dexie('kubotix_pos_offline');
posDexie.version(1).stores(
{
    productos: '[ID_PRODUCTO+ID_ALMACEN],ID_PRODUCTO,ID_ALMACEN,SKU,NOMBRE_PRODUCTO,ID_CATEGORIA',
    ventas_pendientes: '++id,ID_ALMACEN,FECHA'
});
posDexie.version(2).stores(
{
    productos: '[ID_PRODUCTO+ID_ALMACEN],ID_PRODUCTO,ID_ALMACEN,SKU,NOMBRE_PRODUCTO,ID_CATEGORIA',
    ventas_pendientes: '++id,ID_ALMACEN,FECHA,UUID_SYNC'
}).upgrade(async function(tx)
{
    const tabla = tx.table('ventas_pendientes');
    await tabla.toCollection().modify(venta =>
    {
        if(venta && !venta.UUID_SYNC && venta.PAYLOAD && venta.PAYLOAD.UUID_SYNC)
            venta.UUID_SYNC = venta.PAYLOAD.UUID_SYNC;
    });
});

var app = new Vue({
    el: '#vue-pos',
    vuetify: new Vuetify(),
    data: {

        // ////////////////////////////////////////////////////////////
        // variables de configuración global NO MOVER ni alterar orden
        global_permitir_descuentos: false,
        global_permisos_vendedor: {
                                    ID_ALMACEN: null, 
                                    PERMITIR_DESCUENTOS: false,
                                    DESCUENTO_MAXIMO: 0
                                },
                                
        permiso_vendedor_descuentos: false,
        maximo_descuento_vendedor: 0,

        desplegar_contenido: false,

        global_permitir_ticket: false,
        VNT_POS_LEYENDA_PIE_TICKET: null,
        GRL_LOGO_DOCUMENTOS: null,
        GRL_NOMBRE_EMPRESA: null,
        VNT_POS_FLUJO_COBRO: "FULL",
        VNT_POS_SIZE_TICKET: 80,
        
        // ////////////////////////////////////////////////////////////
        productos: [],
        caja_abierta: null,
        categorias: [],
        carrito: [],
        total_de_paginas:null,
        usuario_vendedor: "na",
        sucursales_vendedor: [],
        sucursal_sesion: "",
        sucursal_sesion_label: "",
        cantidad_productos: 0,
        subtotal: 0.00,
        total_general: 0.00,
        cambio: 0,
        recibido_efectivo: 0,
        recibido_tarjeta: '',
        tipo_tarjeta: '',
        info_usuario: '',
        id_usuario: '',
        info_usuario_resultados: null,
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
            codigo_postal: '',
            regimen_fiscal: '',
            uso_cfdi: '',
        },

        operacion_modal: '',
        metodo_pago: '',

        hash: "",
        datos_sesion: "",
        busqueda: "",
        filtro_categoria: "",
        producto_existencia: null,
        opcion_cliente:"Buscar",
        nombre_carrito: "",
        retomar_carritos: 0,
        carritos_disponibles: [],
        id_carrito: null,
        nombres_utilizados: [],
        repetido: false,

        lista_cuentas: [],
        cuenta_destino_transfer: null,
        nombre_emisor_transfer: '',
        clabe_interbancaria_transfer: '',
        clave_rastreo_transfer: '',
        concepto_transfer: '',
        referencia_numerica_transfer: '',

        porcentaje_descuento: 0,

        //Variables para la apertura de caja
        mostrar_modal_apertura_caja: false,

        //varibles de propina y descuento
        cantidad_descuento: 0, 
        descuento_aplicado : false,
        tipo_descuento: "porcentaje",
        monto_descuento_aplicado: 0,
        porcentaje_descuento_aplicado: 0,

        propina: 0,
        cantidad_porcentaje: 0,
        propina_es_porcentaje: false,
        propina_agregada: false,
        propina_monto_aplicada: 0,
        total_sin_propina: 0,


        //FACTURACION
        // Permiso facturacion
        CNT_GRL_PERMISO_FACTURACION: false,
        STATUS_EMISOR: false,
        solicitud_factura: false,

        // Variable facturacion                        
        lista_regimen_fiscal: [],
        lista_uso_cfdi: [],

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 10,
        cantidad_total_registros: 0,
        
        // Offline / Dexie
        db: null,
        db_inicializada: false,
        sincronizando: false,
        sync_interval: null,
        fecha_ultima_sync: null,
        handler_online: null,
        handler_offline: null,
        pendientes_sincronizar: 0,
        estado_conexion: navigator.onLine,
        intervalo_conexion: null,
    },
    watch:
    {
        subtotal: function(_val)
        {
            if(this.carrito.length == 0)
            {
                this.subtotal = 0;
                this.monto_descuento_aplicado = 0;
                this.porcentaje_descuento_aplicado = 0;
                this.propina_monto_aplicada = 0;
                this.propina_agregada = false;
                this.propina = 0;
                this.cantidad_porcentaje = 0;
            }
            this.actualizar_total_general();
        },
        global_permisos_vendedor: function(_val)
        {
            if(_val.ID_ALMACEN)
                this.sucursal_sesion = _val.ID_ALMACEN;
            this.permiso_vendedor_descuentos = _val.PERMITIR_DESCUENTOS == 1;
            this.maximo_descuento_vendedor = _val.DESCUENTO_MAXIMO;
        },
        //Prevenimos un solo método de pago automáticamente determinado por el sistema (efectivo o tarjeta)
        subtotal1: function(_sub) 
        {
            this.recibido_tarjeta = _sub;
        },
        recibido_tarjeta: function(_monto)
        {
            if(_monto > 0)
                this.recibido_efectivo = 0;
        },
        recibido_efectivo: function(_monto)
        {
            if(_monto > 0)
                this.recibido_tarjeta = '';

            this.cambio = (_monto >= this.total_general) ? _monto - (Math.ceil(this.total_general * 100) / 100) : 0;

        },
        info_usuario( actually ){
            actually.length >= 10 
            ? this.buscar_usuarios()
            : this.info_usuario_resultados = '', this.id_usuario = '';
        },
        estado_conexion: function(nuevo_valor)
        {
            this.$nextTick(() => {
                const elemento_tooltip = document.getElementById('indicador-conexion');
                if(elemento_tooltip)
                {
                    const nuevo_titulo = nuevo_valor ? 'Con conexión a internet' : 'Sin conexión a internet';
                    $(elemento_tooltip).attr('data-original-title', nuevo_titulo);
                    const tooltip_instancia = $(elemento_tooltip).data('bs.tooltip');
                    if(tooltip_instancia)
                    {
                        tooltip_instancia._config.title = nuevo_titulo;
                        if(tooltip_instancia._tooltipNode)
                        {
                            $(tooltip_instancia._tooltipNode).find('.tooltip-inner').text(nuevo_titulo);
                        }
                    }
                }
            });
        },
    },
    computed: {
        nombreLargoCategoria() {
            const categoria_seleccionada = this.categorias.find(c => c.ID === this.filtro_categoria);
            return categoria_seleccionada ? categoria_seleccionada.NOMBRE_LARGO_CATEGORIA : '';
        },
    },
    mounted: async function() {
        await this.get_permiso_facturacion(); 
        await this.get_all_regimen_fiscal();
        await this.init_local_db();
        await this.actualizar_contador_ventas_pendientes();
        window.addEventListener('beforeunload', this.confirmar_salida);
        this.estado_conexion = navigator.onLine;
        this.verificar_conexion_real();
        this.handler_online = () => { 
            this.verificar_conexion_real();
        };
        this.handler_offline = () => { 
            this.estado_conexion = false; 
        };
        window.addEventListener('online', this.handler_online);
        window.addEventListener('offline', this.handler_offline);
        this.intervalo_conexion = setInterval(() => {
            this.verificar_conexion_real();
        }, 2000);
        th= this;
        $("#kt_footer").css('margin-top', '-65px'); // se recorre el footer más abajo
        //$("#kt_body").addClass("kt-primary--minimize aside-minimize"); la leftnav se minimiza
        $("#div-carrito").height($(window).height() - 120); //ajusta el carrito a lo alto de la pantalla
        $("#div-items-list").height($(window).height() - 280); //ajusta la lista de items a lo alto de la pantalla
        this.login();        
    },
    methods: {
        confirmar_salida(event) {
            if (this.carrito.length > 0){
                event.preventDefault()
                event.returnValue = ''
            }            
        },
        verificar_conexion_real: async function()
        {
            if(!navigator.onLine)
            {
                if(this.estado_conexion !== false)
                {
                    this.estado_conexion = false;
                }
                return;
            }
            try
            {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 2000);
                const response = await fetch(GLOBAL_APISERVER + '/private/kubotix/pos/sucursales-permitidas/', {
                    method: 'HEAD',
                    signal: controller.signal,
                    headers: {
                        'token': GLOBAL_TOKEN,
                        'sesion': GLOBAL_SESION
                    }
                });
                clearTimeout(timeoutId);
                if(response.ok || response.status < 500)
                {
                    if(this.estado_conexion !== true)
                    {
                        this.estado_conexion = true;
                        this.sincronizar_manual();
                    }
                }
                else
                {
                    if(this.estado_conexion !== false)
                    {
                        this.estado_conexion = false;
                    }
                }
            }
            catch(error)
            {
                if(this.estado_conexion !== false)
                {
                    this.estado_conexion = false;
                }
            }
        },

        actualizar_total_general()
        {
            const subtotal_valor = parseFloat(this.subtotal) || 0;
            const descuento_valor = Math.min(parseFloat(this.monto_descuento_aplicado) || 0, subtotal_valor);
            this.total_sin_propina = parseFloat((subtotal_valor - descuento_valor).toFixed(2));
            if(this.total_sin_propina < 0)
                this.total_sin_propina = 0;
            this.total_general = parseFloat(this.total_sin_propina.toFixed(2));
            if(this.recibido_efectivo > 0)
                this.cambio = (this.recibido_efectivo >= this.total_general) ? this.recibido_efectivo - (Math.ceil(this.total_general * 100) / 100) : 0;
        },

        init_local_db: function()
        {
            if(this.db_inicializada)
                return;
            this.db = posDexie;
            this.db_inicializada = true;
        },
        actualizar_contador_ventas_pendientes: async function()
        {
            this.init_local_db();
            if(this.db && this.db.ventas_pendientes)
                this.pendientes_sincronizar = await this.db.ventas_pendientes.count();
            else
                this.pendientes_sincronizar = 0;
        },
        generar_uuid_sync: function()
        {
            const fecha = new Date();
            const pad = (valor) => String(valor).padStart(2, '0');
            const fecha_txt = `${String(fecha.getFullYear()).slice(-2)}${pad(fecha.getMonth() + 1)}${pad(fecha.getDate())}`;
            const hora_txt = `${pad(fecha.getHours())}${pad(fecha.getMinutes())}${pad(fecha.getSeconds())}`;
            return `${this.sucursal_sesion}-${fecha_txt}-${hora_txt}`;
        },

        preparar_ticket_offline: function(payload)
        {
            if(!payload || this.carrito.length === 0)
                return null;

            const pad = (valor) => String(valor).padStart(2, '0');
            const ahora = new Date();
            const fecha_txt = `${pad(ahora.getDate())}/${pad(ahora.getMonth() + 1)}/${ahora.getFullYear()}`;
            const hora_txt = `${pad(ahora.getHours())}:${pad(ahora.getMinutes())}:${pad(ahora.getSeconds())}`;
            const productos_ticket = [];
            let subtotal_neto = 0;
            let subtotal_bruto = 0;

            this.carrito.forEach(item =>
            {
                const cantidad = parseFloat(item.CANTIDAD) || 0;
                const precio_base = parseFloat(item.PRECIO_VENTA) || 0;
                let precio_final = precio_base;

                if(item.DESCUENTO === "descuento_aplicado")
                {
                    const precio_descuento = parseFloat(item.PRECIO_DESCUENTO) || 0;
                    if(precio_descuento > 0)
                        precio_final = precio_descuento;
                }

                subtotal_bruto += precio_base * cantidad;
                subtotal_neto += precio_final * cantidad;

                const monto_descuento_item = (precio_base - precio_final) * cantidad;

                productos_ticket.push(
                {
                    SKU: item.SKU || '',
                    NOMBRE_PRODUCTO: item.NOMBRE_PRODUCTO || '',
                    PRECIO_UNITARIO: precio_base.toFixed(2),
                    PRECIO_FINAL: precio_final.toFixed(2),
                    CANTIDAD: cantidad,
                    MONTO_DESCUENTO: monto_descuento_item > 0 ? monto_descuento_item.toFixed(2) : '0.00'
                });
            });

            const subtotal_ticket = parseFloat(subtotal_bruto.toFixed(2));
            const descuento_productos = parseFloat((subtotal_bruto - subtotal_neto).toFixed(2));
            let descuento_general = 0;
            if(payload.MONTO_DESCUENTO_MANUAL && !isNaN(parseFloat(payload.MONTO_DESCUENTO_MANUAL)))
            {
                descuento_general = parseFloat(parseFloat(payload.MONTO_DESCUENTO_MANUAL).toFixed(2));
            }
            else if(payload.PORCENTAJE_DESCUENTO && !isNaN(parseFloat(payload.PORCENTAJE_DESCUENTO)))
            {
                descuento_general = parseFloat(((subtotal_ticket) * (parseFloat(payload.PORCENTAJE_DESCUENTO) / 100)).toFixed(2));
            }
            const monto_descuento_ticket = parseFloat((descuento_productos + descuento_general).toFixed(2));
            const total_base = Math.max(subtotal_ticket - monto_descuento_ticket, 0);
            const total_ticket = total_base;
            const direccion = this.datos_sesion && (this.datos_sesion.DIRECCION_ALMACEN || this.datos_sesion.DIRECCION || this.datos_sesion.DIRECCION_SUCURSAL) ? (this.datos_sesion.DIRECCION_ALMACEN || this.datos_sesion.DIRECCION || this.datos_sesion.DIRECCION_SUCURSAL) : '';

            return {
                datos_generales:
                {
                    SUCURSAL: this.sucursal_sesion_label || '',
                    DIRECCION_SUCURSAL: direccion,
                    NO_RECIBO: payload.UUID_SYNC,
                    HORA: hora_txt,
                    FECHA: fecha_txt,
                    SUBTOTAL: subtotal_ticket,
                    MONTO_DESCUENTO: monto_descuento_ticket === 0 ? '0.00' : monto_descuento_ticket,
                    MONTO_PROPINA: '0.00',
                    TOTAL_IMPUESTOS: '0.00',
                    TOTAL: parseFloat(total_ticket.toFixed(2)),
                    TIPO_PAGO: payload.TIPO_PAGO || ''
                },
                lista_productos: productos_ticket,
                IMPUESTOS: []
            };
        },

        mostrar_ticket_offline: async function(payload)
        {
            const info_ticket = this.preparar_ticket_offline(payload);
            if(!info_ticket)
                return;
            await appModalTicket.mostrar_ticket_offline(info_ticket);
        },

        sincronizar_productos: async function(id_almacen, mostrar_mensaje = false)
        {
            if(!id_almacen)
                return;
            this.init_local_db();
            if(this.sincronizando)
                return;
            this.sincronizando = true;
            try
            {
                const registros_pagina = 500;
                let offset = 0;
                let primera_descarga = true;
                while(true)
                {
                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/productos_offline/?a='+id_almacen+'&registros_pagina='+registros_pagina+'&desde='+offset);
                    let lista = response.data.data || [];
                    if(lista.length == 0)
                        break;
                    if(primera_descarga)
                    {
                        await this.db.productos.where('ID_ALMACEN').equals(id_almacen).delete();
                        primera_descarga = false;
                    }
                    await this.db.productos.bulkPut(lista);
                    if(lista.length < registros_pagina)
                        break;
                    offset += registros_pagina;
                }
                if(!primera_descarga)
                    this.fecha_ultima_sync = new Date();
                if(mostrar_mensaje)
                    toastr.success('Catálogo sincronizado correctamente');
            }
            catch(error)
            {
                console.error('Error al sincronizar productos offline', error);
                if(mostrar_mensaje)
                    toastr.error('No fue posible sincronizar el catálogo');
            }
            finally
            {
                this.sincronizando = false;
            }
        },

        cargar_productos_local: async function(reset = true)
        {
            if(!this.sucursal_sesion)
                return;
            this.init_local_db();
            if(reset)
                this.pagina_actual = 1;
            let coleccion = this.db.productos.where('ID_ALMACEN').equals(this.sucursal_sesion);
            if(this.filtro_categoria)
            {
                const categoria_filtrada = this.filtro_categoria;
                coleccion = coleccion.filter(p => String(p.ID_CATEGORIA) === String(categoria_filtrada));
            }
            if(this.busqueda && this.busqueda.trim() !== '')
            {
                const termino = this.busqueda.trim().toLowerCase();
                coleccion = coleccion.filter(p =>
                {
                    const nombre = (p.NOMBRE_PRODUCTO || '').toLowerCase();
                    const sku = (p.SKU || '').toLowerCase();
                    return nombre.includes(termino) || sku.includes(termino);
                });
            }
            let productos_locales = await coleccion.toArray();
            productos_locales.sort((a, b) => (a.NOMBRE_PRODUCTO || '').localeCompare(b.NOMBRE_PRODUCTO || ''));
            this.total_registros = productos_locales.length;
            this.total_de_paginas = this.total_registros ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
            if(this.pagina_actual > this.total_de_paginas)
                this.pagina_actual = this.total_de_paginas;
            const inicio = (this.pagina_actual - 1) * this.cantidad_registros_elegida;
            this.productos = productos_locales.slice(inicio, inicio + this.cantidad_registros_elegida);
        },

        iniciar_sync_interval: function()
        {
            if(this.sync_interval)
                clearInterval(this.sync_interval);
            this.sync_interval = setInterval(async () => {
                await this.sincronizar_en_background();
            }, 5 * 60 * 1000);
        },

        detener_sync_interval: function()
        {
            if(this.sync_interval)
            {
                clearInterval(this.sync_interval);
                this.sync_interval = null;
            }
        },

        sincronizar_en_background: async function(){
            await this.procesar_ventas_pendientes();
            if(navigator.onLine)
            {
                await this.sincronizar_productos(this.sucursal_sesion);
                await this.cargar_productos_local(false);
            }
            await this.actualizar_contador_ventas_pendientes();
        },

        sincronizar_manual: async function()
        {
            await this.sincronizar_en_background();
            if(navigator.onLine)
                toastr.info('Sincronización manual ejecutada');
            await this.actualizar_contador_ventas_pendientes();
        },

        obtener_producto_local: async function(id_producto, id_almacen)
        {
            this.init_local_db();
            return await this.db.productos.where('[ID_PRODUCTO+ID_ALMACEN]').equals([id_producto, id_almacen]).first();
        },
        buscar_producto_por_sku_exacto: async function(sku)
        {
            if(!sku || !this.sucursal_sesion)
                return null;
            this.init_local_db();
            const productos = await this.db.productos.where('ID_ALMACEN').equals(this.sucursal_sesion).toArray();
            const producto_encontrado = productos.find(p => String(p.SKU || '').toLowerCase() === String(sku).toLowerCase().trim());
            return producto_encontrado || null;
        },

        actualizar_existencias_locales: async function(items)
        {
            if(!items || items.length === 0)
                return;
            this.init_local_db();
            for(const item of items)
            {
                await this.db.productos.where('[ID_PRODUCTO+ID_ALMACEN]').equals([item.ID_PRODUCTO, item.ID_ALMACEN]).modify(producto =>
                {
                    const existencias_actuales = parseFloat(producto.EXISTENCIAS) || 0;
                    producto.EXISTENCIAS = Math.max(0, existencias_actuales - item.CANTIDAD);
                });
            }
        },

        guardar_venta_local: async function(payload, endpoint)
        {
            this.init_local_db();
            if(!payload.UUID_SYNC)
                payload.UUID_SYNC = this.generar_uuid_sync();
            await this.db.ventas_pendientes.add(
            {
                ID_ALMACEN: this.sucursal_sesion,
                FECHA: new Date().toISOString(),
                ENDPOINT: endpoint,
                PAYLOAD: payload,
                UUID_SYNC: payload.UUID_SYNC
            });
            await this.actualizar_contador_ventas_pendientes();
        },

        procesar_ventas_pendientes: async function()
        {
            if(!navigator.onLine)
                return;
            this.init_local_db();
            let pendientes = await this.db.ventas_pendientes.toArray();
            if(pendientes.length === 0)
            {
                await this.actualizar_contador_ventas_pendientes();
                return;
            }
            for(const venta of pendientes)
            {
                try
                {
                    if(!venta.PAYLOAD.UUID_SYNC)
                    {
                        if(venta.UUID_SYNC)
                            venta.PAYLOAD.UUID_SYNC = venta.UUID_SYNC;
                        else
                        {
                            venta.PAYLOAD.UUID_SYNC = this.generar_uuid_sync();
                            venta.UUID_SYNC = venta.PAYLOAD.UUID_SYNC;
                            await this.db.ventas_pendientes.update(venta.id, {UUID_SYNC: venta.UUID_SYNC, PAYLOAD: venta.PAYLOAD});
                        }
                    }

                    let url = venta.ENDPOINT === 'carrito_retomado'
                        ? GLOBAL_APISERVER + '/private/kubotix/pos/procesamiento/venta/carrito_retomado/'
                        : GLOBAL_APISERVER + '/private/kubotix/pos/procesamiento/venta/';

                    let response = await axios.post(url, venta.PAYLOAD);
                    if(response.data && response.data.response === "success")
                    {
                        let id_ticket_real = response.data.id_ticket;
                        let uuid_local = venta.PAYLOAD.UUID_SYNC;

                        let emails = JSON.parse(localStorage.getItem("emails_pendientes")) || [];
                        let nuevos_emails = [];

                        for(let e of emails)
                        {
                            if(e.uuid_sync === uuid_local)
                            {
                                await axios.post(
                                    GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/envio_ticket/?id=${id_ticket_real}&email=${e.email}`
                                );
                            }
                            else
                                nuevos_emails.push(e);
                        }

                        localStorage.setItem("emails_pendientes", JSON.stringify(nuevos_emails));

                        if(venta.id !== undefined)
                            await this.db.ventas_pendientes.delete(venta.id);
                        toastr.success('Venta pendiente sincronizada correctamente');
                    }
                }
                catch(error)
                {
                    if(error.response && error.response.data)
                        toastr.error(`Error al sincronizar venta: ${error.response.data.message || 'Error desconocido'}`);
                    else
                        toastr.error(`Error al sincronizar venta: ${error.message || 'Error de conexión'}`);
                }
            }
            await this.actualizar_contador_ventas_pendientes();
        },

        retomar_carrito: async function (carrito) {
            //console.log(carrito);
            this.nombre_carrito = "";
            this.cantidad_productos = 0;
            this.subtotal = 0;
            this.recibido_efectivo = 0;
            this.recibido_tarjeta = '';
            this.carrito = [];
            $("#modal-carritos-disponibles").modal("hide");
            this.id_carrito = carrito.ID;  
            this.nombre_carrito = carrito.NOMBRE;   
            const agregarAlCarritoConPromesa = async (ID_PRODUCTO, ID_ALMACEN) => {
                return new Promise((resolve, reject) => {                
                this.agregar_a_carrito_retomado(ID_PRODUCTO, ID_ALMACEN)
                    .then(resultado => {                    
                    resolve(resultado); 
                    })
                    .catch(error => {
                    reject(error); 
                    });
                });
            }
                        
            for (const element of carrito.ARTICULOS) {
                for (let i = 0; i < element.CANTIDAD; i++) {
                await agregarAlCarritoConPromesa(element.ID_PRODUCTO, carrito.ID_ALMACEN);
                }
            }
        },

        agregar_a_carrito_retomado: async function(_id_producto, _id_almacen) 
        {
            let producto = this.carrito.find(c => c.ID_PRODUCTO === _id_producto);
            let producto_local = await this.obtener_producto_local(_id_producto, _id_almacen);
            if(!producto_local)
            {
                toastr.error('No se encontró información local del producto');
                return;
            }
            let existencias_disponibles = parseFloat(producto_local.EXISTENCIAS) || 0;
            let cantidad_actual = producto ? producto.CANTIDAD + 1 : 1;
            if(cantidad_actual > existencias_disponibles)
            {
                Swal.fire({
                    title: "¡Atención!",
                    text: "No hay existencias suficientes para retomar este carrito",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return;
            }

            if (producto) 
            {
                producto.CANTIDAD++;
                producto_local.CANTIDAD = producto.CANTIDAD;
                this.cantidad_productos++;
                this.subtotal += parseFloat(producto.PRECIO_VENTA);
            } 
            else 
            {
                producto_local.CANTIDAD = 1;
                if(this.global_permitir_descuentos && this.permiso_vendedor_descuentos)
                {
                    producto_local.DESCUENTO = null;
                    producto_local.PORCENTAJE_DESCUENTO = 0;
                    producto_local.CANTIDAD_DESCUENTO = 0;
                    producto_local.PRECIO_DESCUENTO = 0;
                    producto_local.TIPO_DESCUENTO = "cantidad";
                }
                this.cantidad_productos++;
                this.subtotal += parseFloat(producto_local.PRECIO_VENTA);
                this.carrito.push(producto_local);
            }
        },

        obtener_carritos: async function (){
            this.nombres_utilizados = [];
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/obtener_carritos_disponibles/?id_almacen='+this.sucursal_sesion);            
            if (response.data.data > 0)
            {
                this.retomar_carritos = response.data.data;
            }
            else
            {
                this.retomar_carritos = 0;
            }
            this.carritos_disponibles = response.data.carritos;
            this.carritos_disponibles.forEach((nombre, index) => {                    
                this.nombres_utilizados.push(nombre.NOMBRE);
            });
        },

        limpiar_carrito: async function()
        {
            $("#modal-guardar-carrito").modal("hide");
            this.nombre_carrito = "";
            this.cantidad_productos = 0;
            this.subtotal = 0;
            this.recibido_efectivo = 0;
            this.recibido_tarjeta = '';
            this.tipo_tarjeta = '';
            this.carrito = [];
            this.repetido = false;
            this.obtener_carritos(); 
        },

        guardar_carrito: async function (){     
            if (this.nombre_carrito === "")
            {
                return toastr.error("Debe de ingresar un nombre para el carrito");
            }       
            let data = {                
                ID_ALMACEN: this.carrito[0].ID_ALMACEN,
                NOMBRE: this.nombre_carrito,
                ITEMS: this.carrito,
                SUBTOTAL: this.subtotal,
            }
            let send_data = {
                SUBTOTAL: this.subtotal,
                ID_CARRITO: this.id_carrito,
                ID_ALMACEN: this.carrito[0].ID_ALMACEN,
                NOMBRE: this.nombre_carrito,
                ITEMS: this.carrito,
            }
            if(this.id_carrito)
            {
                let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/pos/update_carrito_abierto/', send_data);
                if (response.data.response == "success")
                {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "El carrito se ha editado exitosamente",
                        icon: "success",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {                        
                            $("#modal-guardar-carrito").modal("hide");
                            this.nombre_carrito = "";
                            this.cantidad_productos = 0;
                            this.subtotal = 0;
                            this.recibido_efectivo = 0;
                            this.recibido_tarjeta = '';
                            this.carrito= [];
                            this.repetido = false;
                            this.obtener_carritos();
                        }
                    });
                }
                else if (response.data.response == "error")
                {
                    this.repetido = true;
                    this.$refs.nombreInput.select();                                   
                }
            }
            else
            {
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/pos/guardar_carrito_abierto/', data);
                if (response.data.response == "success")
                {
                    global_crear_swalfire_funcion_confirmado("¡Excelente!", "El carrito se ha guardado exitosamente", "success", "aceptar", limpiar_carrito);
                }
                else if (response.data.response == "error")
                {
                    this.repetido = true;
                    this.$refs.nombreInput.select();                    
                }
            }                        
        },

        alert_eliminar_carrito: async function (_carrito){         
            global_crear_swalfire_funcion_confirmado("¡Advertencia!", "¿Está seguro de eliminar el carrito?", "warning", "Aceptar", this.eliminar_carrito, _carrito);            
        },

        eliminar_carrito: async function (_carrito){
            let data =  {
                ID_ALMACEN: _carrito.ID_ALMACEN,                
                ID_CARRITO: _carrito.ID
            };   
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/pos/eliminar_carrito/', data);
            //console.log(response.data);
            if (response.data.response == "success") 
            {
                global_crear_swalfire_sin_accion("¡Excelente!", "El carrito ha sido eliminado", "success", "aceptar").then(result => {
                    if (result.isConfirmed) 
                    {                        
                        $("#modal-carritos-disponibles").modal("hide");
                        this.nombre_carrito = "";
                        this.cantidad_productos = 0;
                        this.subtotal = 0;
                        this.recibido_efectivo = 0;
                        this.recibido_tarjeta = '';
                        this.carrito= [];
                        this.obtener_carritos();
                    }
                });
            }
        },

        login: async function (argument) {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/sucursales-permitidas/')
            if(response.data.response != "error")
            {
                this.usuario_vendedor = response.data.usuario.NOMBRE;
                this.sucursales_vendedor = response.data.sucursales;
            }
            else
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, "error", 'OK', "."); 
                return;
            }
            if (this.sucursales_vendedor.length == 0) 
            {
                global_crear_swalfire_redireccion_general('Aviso', 'No tienes permiso a ninguna sucursal.\nContacta a tu administrador del sistema.', 'warning', 'Salir', '.');        
            }
            this.get_configuracion_general();
            this.validar_sesion();
        },

        get_configuracion_general: async function() //Para modificar cualquier cosa mínima relacionada a este método o las variables de vue, consulta su funcionamiento con tu líder
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/ventas/punto_de_venta/all_variables/`);
            if(response.data.response == "success")
            {
                this.desplegar_contenido = true;
                let CONFIGURACION = response.data.data;
                this.global_permitir_descuentos = CONFIGURACION.VNT_POS_PERMITIR_DESCUENTOS;
                this.operacion_modal = this.global_permitir_descuentos? "descuento" : "metodo_pago";
                this.global_permitir_ticket = CONFIGURACION.VNT_GRL_PERMITIR_TICKET;

                this.VNT_POS_LEYENDA_PIE_TICKET = CONFIGURACION.VNT_POS_LEYENDA_PIE_TICKET??null;
                this.VNT_POS_FLUJO_COBRO = CONFIGURACION.VNT_POS_FLUJO_COBRO??'FULL';
                this.VNT_POS_SIZE_TICKET = CONFIGURACION.VNT_POS_SIZE_TICKET??80;

            }
            else if(response.data.response == "error")
            {
                this.desplegar_contenido = false;
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, "error", 'OK', "./")
            }
            else
            {
                return toastr.error("Error inesperado");
            }

            response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/general/documentos/all_variables/`);
            
            if(!response.data.data || !response.data.data.GRL_NOMBRE_EMPRESA || !response.data.data.GRL_LOGO_DOCUMENTOS)
            {
                this.desplegar_contenido = false;
                global_crear_swalfire_redireccion_general(
                    "Error al cargar datos para el ticket", 
                    "No pudieron encontrarse los datos para generar tickets. <br>Intenta recargar la página con <b> Ctrl + f5 </b> y si el error persiste, contacta con soporte.",
                    "error",
                    'OK',
                    "./"
                );
            }
            else
            {
                this.GRL_NOMBRE_EMPRESA =  response.data.data.GRL_NOMBRE_EMPRESA?? null;
                this.GRL_LOGO_DOCUMENTOS =  response.data.data.GRL_LOGO_DOCUMENTOS?? null;
            }
        },

        validar_sesion: async function() {
            await this.get_active_sessions();
            if(this.datos_sesion !== false)
            {
                $("#modal-continuar-sesion").modal("show");
            }
            else{
                $("#modal-inicio-sesion").modal("show");
            }

        },
        get_active_sessions: async function() {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/session/')
                this.datos_sesion = response.data.sesion;
                this.sucursal_sesion_label = this.datos_sesion.NOMBRE_ALMACEN;
                this.sucursal_sesion = this.datos_sesion.ID_ALMACEN;
                this.hash = this.datos_sesion.HASH;                

                this.global_permisos_vendedor = this.datos_sesion.PERMISOS_VENDEDOR;
        },
        
        inicia_sesion_pv: async function () {
            if (this.sucursal_sesion == "" || this.sucursal_sesion == null || this.sucursal_sesion === undefined) {
                return;
            }
            this.registrar_sesion(this.sucursal_sesion);
            await this.sincronizar_productos(this.sucursal_sesion, true);
            await this.cargar_productos_local();
            this.get_all_categorias();
            this.get_all_cuentas_transferencia();

            let re2 = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/almacenbyid/?a='+this.sucursal_sesion);
            this.sucursal_sesion_label = re2.data.almacen.NOMBRE_ALMACEN;

            this.obtener_carritos();

            await this.get_estado_caja_abierta();
            await appModalGenerarFactura.get_emisor();
            this.iniciar_sync_interval();

        },

        continuar_sesion_pv: async function ()
        {
            if (this.sucursal_sesion == "") {
                return;
            }
            
            await this.sincronizar_productos(this.sucursal_sesion);
            await this.cargar_productos_local();
            this.get_all_categorias();
            this.get_all_cuentas_transferencia();
            let re3 = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/almacenbyid/?a='+this.sucursal_sesion);
            this.sucursal_sesion_label = re3.data.almacen.NOMBRE_ALMACEN;
            this.obtener_carritos();

            await this.get_estado_caja_abierta();
            await appModalGenerarFactura.get_emisor();
            this.iniciar_sync_interval();
        },

        get_estado_caja_abierta: async function(){
            $("#modal-inicio-sesion").modal("hide");
            $("#modal-continuar-sesion").modal("hide");
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/sin_cortes_pendientes/');
            if(response.data.response == "success")
            {
                response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/caja_abierta/?id_sucursal='+this.sucursal_sesion);
                this.caja_abierta = response.data.data;
                
                if (!this.caja_abierta)
                {
                    toastr.warning("Necesitas abrir una caja primero");
                    $("#vue-modal-apertura").modal("show");
                }
                else
                {
                    toastr.success("Ya existe una caja abierta");
                }
                
            }
            else
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
                
            }
            desbloquear_elemento('body');
            document.getElementById("input-busqueda")?.focus();
            
        },

        get_all_categorias: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/categorias/');
            this.categorias = response.data.data;
        },
        get_all_cuentas_transferencia: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuentas/empresariales/visibles_pos/');
            this.lista_cuentas = response.data.data;
        },
        get_all_productos: async function(_id_almacen="") {
            let almacen = _id_almacen || this.sucursal_sesion;
            await this.sincronizar_productos(almacen);
            await this.cargar_productos_local(false);
        },
        buscar_productos: async function(resetPage = true){
            if (resetPage) this.pagina_actual = 1;
            if(this.busqueda)
                this.busqueda = this.busqueda.trim();
            
            if(this.busqueda && this.busqueda.trim() !== '')
            {
                const producto_sku_exacto = await this.buscar_producto_por_sku_exacto(this.busqueda);
                if(producto_sku_exacto)
                {
                    await this.agregar_a_carrito(producto_sku_exacto.ID_PRODUCTO, producto_sku_exacto.ID_ALMACEN);
                    this.busqueda = '';
                    toastr.success('Producto agregado al carrito');
                    document.getElementById("input-busqueda")?.focus();
                    return;
                }
            }
            
            await this.cargar_productos_local(false);
            document.getElementById("input-busqueda")?.focus();

        },
        mover_pagina: async function(_p){
            if(_p < 1 || _p > this.total_de_paginas)
                return;
            this.pagina_actual = _p;
            await this.cargar_productos_local(false);
        },
        limpiar_filtros: async function(){
            this.pagina_actual = 1;
            this.filtro_categoria = "";
            this.busqueda = "";
            await this.cargar_productos_local(false);
            document.getElementById("input-busqueda")?.focus();
        },
        agregar_descuento_producto: async function(_index)
        {
            //verificamos si el descuento ya fue aplicado al producto si es asi para editar el descuento
            if(this.carrito[_index].DESCUENTO == null)
            {
                this.carrito[_index].DESCUENTO = "agregar";
            }
            else if (this.carrito[_index].DESCUENTO == "descuento_aplicado")
            {
                this.carrito[_index].DESCUENTO = "editar";
            }

        },
        quitar_descuento_producto: async function(_index)
        {
            //verificamos si el descuento ya fue aplicado al producto si es asi para editar el descuento
            if (this.carrito[_index].DESCUENTO == "editar")
            {
            // cambiamos el subtotal pero solo para mostrarlo en pantalla
            this.subtotal -= parseFloat((parseFloat(this.carrito[_index].PRECIO_DESCUENTO) * this.carrito[_index].CANTIDAD));
            this.subtotal += parseFloat((parseFloat(this.carrito[_index].PRECIO_VENTA) * this.carrito[_index].CANTIDAD));
            }

            this.carrito[_index].DESCUENTO = null;
            this.carrito[_index].PORCENTAJE_DESCUENTO = 0;
            this.carrito[_index].PRECIO_DESCUENTO = 0;
            this.carrito[_index].CANTIDAD_DESCUENTO = 0;

            document.getElementById("input-busqueda")?.focus();
        },
        aplicar_descuento_producto: async function(_index)
        {
            if(this.carrito[_index].TIPO_DESCUENTO == "cantidad")
            {
                if(parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) > parseFloat(this.carrito[_index].PRECIO_VENTA))
                {
                    return toastr.error("la cantidad no puede ser mayor al precio de venta");
                }

                if(parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) < 0)
                {
                    return toastr.error("la cantidad no puede ser menor a 0 ");
                }

                if(this.carrito[_index].CANTIDAD_DESCUENTO == "" || parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) == null || parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) == undefined)
                {
                    return toastr.error("la cantidad no puede ser vacia");
                }

                let cantidad_max_descuento = parseFloat(this.carrito[_index].PRECIO_VENTA) * (parseFloat(this.maximo_descuento_vendedor) / 100);

                if(parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) > parseFloat(cantidad_max_descuento))
                {
                    return toastr.error("la cantidad no puede ser mayor a $"+cantidad_max_descuento);
                }

                if(parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) == 0)
                {
                    return toastr.error("la cantidad no puede ser 0");
                }


                //verificamos si antes ya se habia aplicado un descuento al producto para quitarlo del subtotal
                if(this.carrito[_index].DESCUENTO == "editar")
                {
                    this.subtotal -= (parseFloat(this.carrito[_index].PRECIO_DESCUENTO) * this.carrito[_index].CANTIDAD);
                }
                else if(this.carrito[_index].DESCUENTO == "agregar")
                {
                    this.subtotal -= (parseFloat(this.carrito[_index].PRECIO_VENTA) * this.carrito[_index].CANTIDAD);
                }

                this.carrito[_index].PRECIO_DESCUENTO = parseFloat(this.carrito[_index].PRECIO_VENTA) - parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO);

                this.carrito[_index].PORCENTAJE_DESCUENTO = (parseFloat(this.carrito[_index].CANTIDAD_DESCUENTO) / parseFloat(this.carrito[_index].PRECIO_VENTA) * 100);

                this.subtotal += parseFloat((parseFloat(this.carrito[_index].PRECIO_DESCUENTO) * this.carrito[_index].CANTIDAD));

                this.carrito[_index].DESCUENTO = "descuento_aplicado";
            }
            else if(this.carrito[_index].TIPO_DESCUENTO == "porcentaje")
            {
                if(parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) > parseFloat(this.maximo_descuento_vendedor))
                    return toastr.error("El descuento no puede ser mayor a "+this.maximo_descuento_vendedor+"%");

                if(parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) < 0)
                    return toastr.error("El descuento no puede ser menor a 0%");

                if(this.carrito[_index].PORCENTAJE_DESCUENTO == "" || parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) == null || parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) == undefined)
                    return toastr.error("El descuento no puede ser vacio");

                if(parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) == 0)
                    return toastr.error("El descuento no puede ser 0%");

                let precio_descuento = 0.00;
                 //agregar el descuento al precio de venta por unidad con un for 
                 for (let index = 0; index < this.carrito[_index].CANTIDAD; index++) 
                 {
                    //sumamos el descuento al precio de venta y lo redondeamos hacia arriba
                    let precio_descuento_unidad = parseFloat(this.carrito[_index].PRECIO_VENTA) - (parseFloat(this.carrito[_index].PRECIO_VENTA) * (parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) / 100));
                    // precio_descuento_unidad = Math.ceil(precio_descuento_unidad * 100) / 100;
                    precio_descuento += precio_descuento_unidad;
                 }

                //verificamos si antes ya se habia aplicado un descuento al producto para quitarlo del subtotal
                if(this.carrito[_index].DESCUENTO == "editar")
                {
                    this.subtotal -= (parseFloat(this.carrito[_index].PRECIO_DESCUENTO) * this.carrito[_index].CANTIDAD);
                }
                else if(this.carrito[_index].DESCUENTO == "agregar")
                {
                    this.subtotal -= (parseFloat(this.carrito[_index].PRECIO_VENTA) * this.carrito[_index].CANTIDAD);
                }

                this.carrito[_index].PRECIO_DESCUENTO = parseFloat(this.carrito[_index].PRECIO_VENTA) - (parseFloat(this.carrito[_index].PRECIO_VENTA) * (parseFloat(this.carrito[_index].PORCENTAJE_DESCUENTO) / 100));
                this.carrito[_index].CANTIDAD_DESCUENTO = parseFloat(this.carrito[_index].PRECIO_VENTA) - parseFloat(this.carrito[_index].PRECIO_DESCUENTO);

                this.subtotal += parseFloat((parseFloat(this.carrito[_index].PRECIO_DESCUENTO) * this.carrito[_index].CANTIDAD));

                this.carrito[_index].DESCUENTO = "descuento_aplicado";
            }

            document.getElementById("input-busqueda")?.focus();
        },
        cambiar_tipo_descuento_producto: async function(_index)
        {
            if(this.carrito[_index].TIPO_DESCUENTO == "cantidad")
            {
                this.carrito[_index].TIPO_DESCUENTO = "porcentaje";
                // this.carrito[_index].CANTIDAD_DESCUENTO = 0;
                
            }
            else if(this.carrito[_index].TIPO_DESCUENTO == "porcentaje")
            {
                this.carrito[_index].TIPO_DESCUENTO = "cantidad";
                // this.carrito[_index].PORCENTAJE_DESCUENTO = 0;
                
            }
        },
        cambiar_tipo_descuento: function() {
            this.tipo_descuento = this.tipo_descuento === 'porcentaje' ? 'cantidad' : 'porcentaje';
        },
        abrir_modal_cobrar: async function() 
        {
            const hay_descuento = this.verificar_descuentos();
            if (hay_descuento)
                return;
            
            this.solicitud_factura = false;
            const hay_descuentos_individuales_aplicados = this.carrito.some(producto => producto.DESCUENTO === "descuento_aplicado");
            if(this.global_permitir_descuentos && this.permiso_vendedor_descuentos && !hay_descuentos_individuales_aplicados)
            {
                this.seleccionar_operacion_modal('descuento');
            }
            else
            {
                this.seleccionar_operacion_modal('metodo_pago');
            }
            $('#modal-cobro2').modal('show');
        },
        
        verificar_descuentos: function() {
            if (this.global_permitir_descuentos && this.permiso_vendedor_descuentos) {
                for (const producto of this.carrito) {
                    if (producto.DESCUENTO === "agregar" || producto.DESCUENTO === "editar") {
                        toastr.error("Aún hay descuentos pendientes por aplicar " + producto.NOMBRE_PRODUCTO);
                        return true; // Indica que hay descuentos pendientes
                    }
                }
            }
            return false; // No hay descuentos pendientes
        },
        validar_descuento_porcentaje: function(_index)
        {
            if(isNaN(this.carrito[_index].PORCENTAJE_DESCUENTO ))
            {
                this.carrito[_index].PORCENTAJE_DESCUENTO = 0;
                return toastr.error("El descuento debe ser un número");
            }
            else if (this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
            {
                if(this.carrito[_index].PORCENTAJE_DESCUENTO <= parseFloat(this.maximo_descuento_vendedor))
                {
                    let numero = this.carrito[_index].PORCENTAJE_DESCUENTO;
                    numero = numero.replace(/[^0-9.]/g, '');
                    // Limitar a la cantidad de decimales especificada
                    let partes = numero.split('.');
                    if (partes.length > 1) {
                        partes[1] = partes[1].slice(0, 2);
                        numero = partes.join('.');
                    }
                    this.carrito[_index].PORCENTAJE_DESCUENTO = numero;
                }
                else
                {
                    this.carrito[_index].PORCENTAJE_DESCUENTO = parseFloat(this.maximo_descuento_vendedor);
                }
            }
            else
            {
                this.carrito[_index].PORCENTAJE_DESCUENTO = 0;
                return toastr.error("No tienes permisos para aplicar descuentos");
            }

        },
        validar_descuento_cantidad: function(_index)
        {
            let cantidad_max_descuento = parseFloat(this.carrito[_index].PRECIO_VENTA) * (parseFloat(this.maximo_descuento_vendedor) / 100);
            if(isNaN(this.carrito[_index].CANTIDAD_DESCUENTO ))
            {
                this.carrito[_index].CANTIDAD_DESCUENTO = 0;
                return toastr.error("El descuento debe ser un número");
            }
            else if (this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
            {
                if(this.carrito[_index].CANTIDAD_DESCUENTO <= parseFloat(cantidad_max_descuento))
                {
                    let numero = this.carrito[_index].CANTIDAD_DESCUENTO;
                    numero = numero.replace(/[^0-9.]/g, '');

                    // Limitar a la cantidad de decimales especificada
                    let partes = numero.split('.');
                    if (partes.length > 1) {
                        partes[1] = partes[1].slice(0, 2);
                        numero = partes.join('.');
                    }
                    this.carrito[_index].CANTIDAD_DESCUENTO = numero;
                }
                else
                {
                    this.carrito[_index].CANTIDAD_DESCUENTO = parseFloat(cantidad_max_descuento);
                }
            }
            else
            {
                this.carrito[_index].CANTIDAD_DESCUENTO = 0;
                return toastr.error("No tienes permisos para aplicar descuentos");
            }

        },
        agregar_a_carrito: async function(_id_producto, _id_almacen) 
        {
            let producto = this.carrito.find(c => c.ID_PRODUCTO === _id_producto);
            let cantidad = producto ? producto.CANTIDAD + 1 : 1;

            let producto_local = await this.obtener_producto_local(_id_producto, _id_almacen);
            if(!producto_local)
            {
                toastr.error('No se encontró información local del producto');
                return;
            }

            let existencias_disponibles = parseFloat(producto_local.EXISTENCIAS) || 0;
            let cantidad_actual_carrito = producto ? producto.CANTIDAD : 0;
            if(cantidad_actual_carrito + 1 > existencias_disponibles)
            {
                Swal.fire({
                    title: "¡Atención!",
                    text: "No hay existencias suficientes de este producto",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return;
            }

            this.producto_existencia = true;

            if (producto) 
            {
                producto.CANTIDAD++;
                this.cantidad_productos++;
                const precio_a_sumar = producto.DESCUENTO == "descuento_aplicado" ? parseFloat(producto.PRECIO_DESCUENTO) : parseFloat(producto.PRECIO_VENTA);
                this.subtotal = precio_a_sumar + parseFloat(this.subtotal);
            } 
            else 
            {
                let nuevo = Object.assign({}, producto_local);
                if(this.global_permitir_descuentos && this.permiso_vendedor_descuentos)
                {
                    nuevo.DESCUENTO = null;
                    nuevo.PORCENTAJE_DESCUENTO = 0;
                    nuevo.CANTIDAD_DESCUENTO = 0;
                    nuevo.PRECIO_DESCUENTO = 0;
                    nuevo.TIPO_DESCUENTO = "cantidad";
                }
                nuevo.CANTIDAD = 1;
                nuevo.ID_PRODUCTO = producto_local.ID_PRODUCTO;
                nuevo.ID_ALMACEN = producto_local.ID_ALMACEN;
                this.cantidad_productos++;
                this.subtotal = parseFloat(producto_local.PRECIO_VENTA) + parseFloat(this.subtotal);
                this.carrito.push(nuevo);
                document.getElementById("input-busqueda")?.focus();
            }
        },
        quitar_de_carrito: async function(_id_producto, _id_almacen, _index)
        {
            let producto = this.carrito[_index];

            if (producto) 
            {
                this.cantidad_productos--;
                if (producto.CANTIDAD > 1) 
                {
                    producto.CANTIDAD--;
                    document.getElementById("input-busqueda")?.focus();
                } 
                else 
                {
                    this.carrito.splice(_index, 1);
                }
                // verificamos si el producto tiene un descuento aplicado para quitarlo del subtotal
                if(producto.DESCUENTO == "descuento_aplicado")
                {
                    this.subtotal -= parseFloat(producto.PRECIO_DESCUENTO);
                    //redondear hacia arriba a dos decimales el subtotal
                    // this.subtotal = Math.round(this.subtotal * 100) / 100;
                    //console.log(this.subtotal);
                    //console.log("tiene descuento");
                    //console.log("producto quitado: "+parseFloat(producto.PRECIO_DESCUENTO));
                }
                else
                {
                    this.subtotal -= parseFloat(producto.PRECIO_VENTA);
                    //redondear hacia arriba a dos decimales el subtotal
                    // this.subtotal = Math.round(this.subtotal * 100) / 100;
                    //console.log(this.subtotal);
                    //console.log("no tiene descuento");
                    //console.log("producto quitado: "+parseFloat(producto.PRECIO_VENTA));
                }

                // //verificar si el carrito esta vacio poner el subtotal en 0
                // if(this.carrito.length == 0)
                // {
                //     this.subtotal = 0;
                // }
            }

            document.getElementById("input-busqueda")?.focus();
        },
        ruta_a_imagen(_nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + _nombre_imagen;
        },
        limit_text(_text, _len) {
            let r = _text;
            if (_text.length > _len) {
                r = _text.substring(0,_len)+"...";
            }
            return r;
        },
        /*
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
        },*/
        comprobar_numero: function(event) {
            const keyCode = event.keyCode || event.which;
            const tecla = String.fromCharCode(keyCode);
            const campo = event.target;
            const nuevoPago = campo.value.substring(0, campo.selectionStart) + tecla + campo.value.substring(campo.selectionEnd);
            const permitidos = [37, 39, 190, 8, 46, 110];
          
            if (!/^\d*\.?\d{0,2}$/.test(nuevoPago) && !permitidos.includes(keyCode) && !(keyCode >= 96 && keyCode <= 105)) 
            {
              event.preventDefault();
            } 
            else if (keyCode === 190 && nuevoPago.split('.').length > 1 && nuevoPago.split('.')[1].length === 2 && campo.selectionStart > campo.value.indexOf('.')) 
            {
              event.preventDefault();
            }
        },
        comprobar_telefono: function (event) {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },
        comprobar_correo: function (event) {
            const permitidos = ['@', '.', '_', '-', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;
        
            if (!permitidos.includes(presionado) && !event.ctrlKey && !/[a-zA-Z0-9@._-]/.test(event.key)) {
                event.preventDefault();
            }
        },
        async realizar_pago_block_page() // Fix temporal para evitar ventas duplicadas en el punto de venta, se bloqueará la página en cuanto se desee cerrar la venta al primer click
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appModalEnvioCorreo.email = this.info_usuario_resultados && this.info_usuario_resultados.EMAIL? this.info_usuario_resultados.EMAIL : "";
            try
            {
                await this.realizar_pago();
            }
            catch(error)
            {
                toastr.error("Ocurrió un inconveniente al procesar la venta. Intente nuevamente.");
            }
            finally
            {
                desbloquear_elemento('body');
            }
        },

        async realizar_pago()
        {
            if(this.carrito.length == 0 || this.subtotal <= 0 || this.cantidad_productos <= 0) //Esto evitará vulnerabilidad del cliente en el botón de pago
                return toastr.error("No se puede pagar aun, existió una infracción de seguridad");

            if(this.operacion_modal == "efectivo"){
                if(isNaN(this.recibido_efectivo) || this.recibido_efectivo == null || this.recibido_efectivo == "" || parseFloat(this.recibido_efectivo) < parseFloat(this.total_general)){
                    return toastr.error("Monto insuficiente");
                }
            }
            else if(this.operacion_modal == "tarjeta")
            {
                if(this.recibido_tarjeta == "" || this.recibido_tarjeta == " ")
                    return toastr.error("Ingrese el folio del voucher");
                if(this.tipo_tarjeta == "" || this.tipo_tarjeta == " ")
                    return toastr.error("Ingrese el tipo de tarjeta");
            }
            else if(this.operacion_modal == "transferencia")
            {
                if(this.cuenta_destino_transfer == null || this.cuenta_destino_transfer == "")
                    return toastr.error("Debe elegir una cuenta de destino a la que se está transfiriendo");
                if(this.nombre_emisor_transfer == null || this.nombre_emisor_transfer == "")
                    return toastr.error("Capture el nombre del emisor de la transferencia");
                if(this.clabe_interbancaria_transfer == null || this.clabe_interbancaria_transfer == "" || this.clabe_interbancaria_transfer.length != 18)
                    return toastr.error("La CLABE interbancaria del emisor no puede estar vacía y debe tener 18 dígitos");
                if(this.clave_rastreo_transfer == null || this.clave_rastreo_transfer == "")
                    return toastr.error("La clave de rastreo de la transferencia no puede estar vacía");
                if(this.concepto_transfer == null || this.concepto_transfer == "")
                    return toastr.error("Esriba el concepto con el que se recibe la transferencia");
                if(this.referencia_numerica_transfer == null || this.referencia_numerica_transfer == "")
                    return toastr.error("Inidique la referencia numérica de la transferencia");
            }
            else
            {
                return toastr.error("Proceso desconocido");
            }

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/procesamiento/venta/');
            const request_url_1 = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/procesamiento/venta/carrito_retomado/');
            let data =  {
                            PRODUCTOS : this.carrito,
                            TIPO_PAGO: this.operacion_modal.toUpperCase(),
                            RECIBIDO: this.recibido_efectivo > 0? this.recibido_efectivo : this.total_general,
                            ALMACEN: this.sucursal_sesion,
                            ID: this.id_usuario == '' ? undefined : this.id_usuario,
                            FOLIO_VOUCHER: this.recibido_efectivo > 0 ? undefined : this.recibido_tarjeta,
                            ID_CARRITO: this.id_carrito,
            };

            if(this.porcentaje_descuento_aplicado > 0)
                data.PORCENTAJE_DESCUENTO = this.porcentaje_descuento_aplicado;
            if(this.monto_descuento_aplicado > 0)
                data.MONTO_DESCUENTO_MANUAL = this.monto_descuento_aplicado;
            if(this.tipo_descuento)
                data.TIPO_DESCUENTO_GENERAL = this.tipo_descuento;

            data.MONTO_PROPINA = 0;

            if(this.operacion_modal === 'tarjeta') {
                data.DESCRIPCION_TIPO_PAGO = this.tipo_tarjeta === 'credito' ? 'CREDITO' : 'DEBITO';
            }

            if(this.operacion_modal == "transferencia")
            {
                data.TRANSFERENCIA = {
                                        ID_CUENTA_DESTINO: this.cuenta_destino_transfer,
                                        NOMBRE_EMISOR: this.nombre_emisor_transfer,
                                        CLABE_EMISOR: this.clabe_interbancaria_transfer,
                                        CLAVE_RASTREO: this.clave_rastreo_transfer,
                                        CONCEPTO: this.concepto_transfer,
                                        REFERENCIA_NUMERICA: this.referencia_numerica_transfer,
                };
            }

            const endpoint = this.id_carrito ? 'carrito_retomado' : 'venta';
            const url_envio = this.id_carrito ? request_url_1 : request_url;
            let venta_guardada_local = false;

            try
            {
                if(navigator.onLine)
                {
                    let response = await axios.post(url_envio, data)
                    
                    if (response.data.response == "success" && this.global_permitir_ticket)
                    {
                        await appModalTicket.get_info_reporte(response.data.id_ticket)
                    }
                    else 
                    {
                        Swal.fire({
                            title: response.data.title,
                            html: response.data.message,
                            icon: response.data.response,
                            showCancelButton: false,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });
                    }
                }
                else
                {
                    if(!data.UUID_SYNC)
                        data.UUID_SYNC = this.generar_uuid_sync();
                    await this.guardar_venta_local(data, endpoint);
                    venta_guardada_local = true;
                    if(this.global_permitir_ticket)
                        await this.mostrar_ticket_offline(data);
                    Swal.fire({
                        title: "Venta guardada sin conexión",
                        html: "Cuando se recupere la conexión se sincronizará automáticamente.",
                        icon: "info",
                        confirmButtonText: "Aceptar"
                    });
                }
            }
            catch(error)
            {
                if(!data.UUID_SYNC)
                    data.UUID_SYNC = this.generar_uuid_sync();
                await this.guardar_venta_local(data, endpoint);
                venta_guardada_local = true;
                if(this.global_permitir_ticket)
                    await this.mostrar_ticket_offline(data);
                Swal.fire({
                    title: "Venta guardada localmente",
                    html: "No fue posible contactar al servidor. La venta se sincronizará automáticamente.",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
            }

            await this.actualizar_existencias_locales(this.carrito);
            await this.cargar_productos_local(false);
            if(!venta_guardada_local && navigator.onLine)
                await this.procesar_ventas_pendientes();

            //Limpieza para otra venta nueva
            this.nombre_carrito = "";
            this.id_carrito = null;
            this.cantidad_productos = 0;
            this.subtotal = 0;
            this.carrito= [];
            this.limpiarmodals();
            $('#modal-cobro').modal('hide')
            $('#modal-cobro2').modal('hide')
            if(navigator.onLine)
            {
                await this.obtener_carritos();
                await this.get_all_cuentas_transferencia();
            }
            await this.actualizar_contador_ventas_pendientes();
        },
        buscar_usuarios: async function() {
            if(!this.info_usuario)
                return toastr.warning("Ingrese un cliente a buscar");

            const response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/buscar/usuarios/?b='+this.info_usuario);
            if(response.data.response == 'success')
            {
                this.info_usuario_resultados = response.data.data;
                await this.get_all_CFDI_by_regimen(this.info_usuario_resultados.CLAVE_REGIMEN_FISCAL);
                this.id_usuario = this.info_usuario_resultados.ID;
            }
            else
            {
                this.info_usuario_resultados = null;
                toastr.error(response.data.message);
            }   
            
        },
        opcionClientes: function(_opcion){
            this.opcion_cliente = _opcion;
            this.limpiarBusqueda();
            this.limpiarRegistro();

            if(_opcion == 'Registrar')
                this.lista_uso_cfdi = [];
        },
        show_modal_cobro_1: async function(_necesita_factura)
        {
            this.solicitud_factura = false;
            this.operacion_modal = this.global_permitir_descuentos && this.permiso_vendedor_descuentos ? "descuento" : "metodo_pago";
            global_esconder_modal('modal-solicitar-factura');
            global_mostrar_modal('modal-cobro2');
        },
        showModalmodal_cobro2: async function()
        {
            if(this. global_permitir_descuentos && this.permiso_vendedor_descuentos)
            {
                this.verificar_descuentos();
            }
            else
            {
                this.operacion_modal = "metodo_pago";
            }
            $('#modal-cobro').modal('hide');
            $('#modal-cobro2').modal('show');

            appModalTicket.solicitud_factura = false;
            appModalTicket.id_cliente = this.id_usuario;
        },
        limpiarmodals: function(){
            this.cantidad_descuento = 0;
            this.porcentaje_descuento = 0;
            this.monto_descuento_aplicado = 0;
            this.porcentaje_descuento_aplicado = 0;
            this.propina_monto_aplicada = 0;
            this.propina_agregada = false;
            this.total_sin_propina = 0;
            this.actualizar_total_general();
            this.operacion_modal = this.global_permitir_descuentos? "descuento" : 'metodo_pago';
            this.limpiarBusqueda();
            this.limpiarRegistro();
            this.limpiarModal();
            this.limpiar_transferencia();
        },
        limpiarBusqueda: function(){
            this.info_usuario = '';
            this.info_usuario_resultados = null;
            this.id_usuario = '';
        },
        registrarUsuario: async function(){
            const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/pos/registrar/usuario/', this.usuario);
            try{
                if(response){
                    toastr.success("El usuario se ha registrado con exito");
                    //this.limpiarRegistro();
                    $("#nombre").setAttr("disabled");
                    $("#telefono1").setAttr("disabled");
                    $("#email").setAttr("disabled");
                    $("#btnRegistrarCliente").setAttr("disabled");
                    $('#modal-cobro').modal('hide');
                    $('#modal-cobro2').modal('show');
                    
                }else{
                    Swal.fire({
                        title: "Error al registrar usuario",
                        text:  "El usuario no se ha registrado con exito",
                        icon: "error",
                        comfirmButtonText: "aceptar"
                    })
                }
            }catch(error){
                //console.log(error);
            }
        },
        limpiarRegistro: function(){
            this.usuario = {
                nombre: '',
                telefono1: '',
                email: '',
                razon_social: '',
                codigo_postal: '',
                regimen_fiscal: '',
                uso_cfdi: '', 
            }
        },

        limpiar_propina()
        {
            this.propina = '';
            this.cantidad_porcentaje = 0;
            this.propina_monto_aplicada = 0;
            this.propina_agregada = false;
            this.actualizar_total_general();
        },

        omitir_propina()
        {
            this.propina = 0;
            this.cantidad_porcentaje = 0;
            this.propina_monto_aplicada = 0;
            this.propina_agregada = false;
            this.actualizar_total_general();
        },

        agregar_propina()
        {
            const base_para_propina = this.total_sin_propina >= 0 ? this.total_sin_propina : (parseFloat(this.subtotal) || 0);
            let propina_calculada = 0;

            if(this.propina_es_porcentaje)
            {
                const porcentaje = parseFloat(this.cantidad_porcentaje) || 0;
                if(porcentaje < 0 || porcentaje > 100)
                    return toastr.error("La propina en porcentaje debe estar entre 0 y 100");
                propina_calculada = base_para_propina * (porcentaje / 100);
            }
            else
            {
                propina_calculada = parseFloat(this.propina) || 0;
                if(propina_calculada < 0)
                    return toastr.error("La propina no puede ser negativa");
            }

            this.propina_monto_aplicada = parseFloat(propina_calculada.toFixed(2));
            this.propina_agregada = this.propina_monto_aplicada > 0;
            this.actualizar_total_general();
            this.seleccionar_operacion_modal('metodo_pago');
        },

        aplicar_descuento: function() {
            const subtotal_valor = parseFloat(this.subtotal) || 0;
            if(subtotal_valor <= 0)
            {
                this.monto_descuento_aplicado = 0;
                this.porcentaje_descuento_aplicado = 0;
                this.actualizar_total_general();
                this.seleccionar_operacion_modal('metodo_pago');
                return;
            }

            let monto_descuento = 0;
            let porcentaje_equivalente = 0;

            if (this.tipo_descuento === 'porcentaje' && parseFloat(this.porcentaje_descuento) > 0) 
            {
                const descuentoPorcentaje = Math.min(parseFloat(this.porcentaje_descuento), 100);
                porcentaje_equivalente = descuentoPorcentaje;
                monto_descuento = subtotal_valor * (descuentoPorcentaje / 100);
            } 
            else if (this.tipo_descuento === 'cantidad' && parseFloat(this.cantidad_descuento) > 0)
            {
                const descuentoCantidad = Math.min(parseFloat(this.cantidad_descuento), subtotal_valor);
                monto_descuento = descuentoCantidad;
                porcentaje_equivalente = subtotal_valor > 0 ? (descuentoCantidad / subtotal_valor) * 100 : 0;
            }
            else
            {
                this.monto_descuento_aplicado = 0;
                this.porcentaje_descuento_aplicado = 0;
                this.actualizar_total_general();
                this.seleccionar_operacion_modal('metodo_pago');
                return;
            }

            this.monto_descuento_aplicado = parseFloat(monto_descuento.toFixed(2));
            this.porcentaje_descuento_aplicado = parseFloat(porcentaje_equivalente.toFixed(4));
            this.actualizar_total_general();
            this.seleccionar_operacion_modal('metodo_pago');
        },

        seleccionar_operacion_modal: function(_operacion){
            this.operacion_modal = _operacion ? _operacion : this.operacion_modal;
            this.descuento_aplicado = true;
            if(["efectivo", "tarjeta", "transferencia"].includes(_operacion))
            {
                this.metodo_pago = _operacion;
                this.descuento_aplicado = true;
                $("#modal-titulo").html("Metodo de pago: " + _operacion);
                if(_operacion == 'efectivo')
                {
                    this.recibido_efectivo = (Math.ceil(this.total_general * 100) / 100);
                }
            }
            else if(this.operacion_modal == 'descuento')
            {
                $("#modal-titulo").html('Aplicar descuento');
            }
            else if(this.operacion_modal == 'metodo_pago')
            {  
                $("#modal-titulo").html('Método de pago');               
            }
        },
        
        regresarSeleccionMetodoPago: function() {
            this.operacion_modal = 'metodo_pago';
            this.limpiarModal();
        },

        limpiarModal: function(){
            this.recibido_efectivo = 0;
            this.recibido_tarjeta = '';
            this.tipo_tarjeta = '';
            this.propina = '';
            this.cantidad_porcentaje = 0;
            $("#modal-titulo").html('Metodo de pago');
        },

        limpiar_transferencia: function()
        {
            this.cuenta_destino_transfer = null;
            this.nombre_emisor_transfer = '';
            this.clabe_interbancaria_transfer = '';
            this.clave_rastreo_transfer = '';
            this.concepto_transfer = '';
            this.referencia_numerica_transfer = '';
        },

        async registrar_sesion(){
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/session/');
            let data =  {
                            ID_ALMACEN: this.sucursal_sesion,
                        };
            let response = await axios.post(request_url, data)
        },
        async cerrar_sesion(){
            await this.get_active_sessions();
            this.detener_sync_interval();
            
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/session/');
            let data =  {
                            HASH: this.hash,
                        };
            let response = await axios.put(request_url, data);
            
            Swal.fire({
                icon: 'success',
                title: 'Se ha cerrado tu sesión correctamente.',
              }).then(() => {
                window.location.href = '.';
            });
        },
        async cambiar_sucursal(){
            // Obtener el estado de la caja abierta
            await this.get_estado_caja_abierta();

            // Verificar si la caja está abierta
            if (this.caja_abierta) {
                // Si la caja está abierta, mostrar un mensaje de error o tomar la acción necesaria
                toastr.error("No puedes cambiar de sucursal mientras la caja está abierta.");
                return;
            }

            // Si la caja no está abierta, proceder con la acción de cambiar la sucursal
            await this.get_active_sessions();
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/session/');
            let data =  {
                            HASH: this.hash,
                        };
            this.detener_sync_interval();
            let response = await axios.put(request_url, data).then(() => {
                window.location.reload()
            });
        },

        validar_descuento: function()
        {
            if(isNaN(this.porcentaje_descuento))
            {
                this.porcentaje_descuento = 0;
                return toastr.error("Captura solo dígitos numéricos");
            }
            else if (this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
            {
                if(parseFloat(this.porcentaje_descuento) <= parseFloat(this.maximo_descuento_vendedor))
                {
                    let numero = this.porcentaje_descuento;
                    numero = numero.replace(/[^0-9.]/g, '');
                    // Limitar a la cantidad de decimales especificada
                    let partes = numero.split('.');
                    if (partes.length > 1) {
                        partes[1] = partes[1].slice(0, 2);
                        numero = partes.join('.');
                    }
                    this.porcentaje_descuento = numero;
                }
                else
                    this.porcentaje_descuento = this.maximo_descuento_vendedor;
            } 
            else
            {
                this.porcentaje_descuento = 0;
                toastr.error("No tienes permisos para agregar descuentos en la venta");
            }
        },

        validar_cantidad_descuento: function()
        {   
            if(isNaN(this.cantidad_descuento))
            {
                this.cantidad_descuento = 0;
                return toastr.error("Captura solo dígitos numéricos");
            }
            else if (this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
            {   let cantidad_max_descuento = parseFloat(this.total_general) * (parseFloat(this.maximo_descuento_vendedor)/100);                     
                if(parseFloat(this.cantidad_descuento) <= parseFloat(cantidad_max_descuento))
                {
                    let numero = this.cantidad_descuento;
                    numero = numero.replace(/[^0-9.]/g, '');
                    let partes = numero.split('.');
                    if (partes.length > 1) {
                        partes[1] = partes[1].slice(0, 2);
                        numero = partes.join('.');
                    }
                    this.cantidad_descuento = numero;
                }
                else
                    this.cantidad_descuento =  parseFloat(this.total_general) * (parseFloat(this.maximo_descuento_vendedor)/100);
            } 
            else
            {
                this.cantidad_descuento = 0;
                toastr.error("No tienes permisos para agregar descuentos en la venta");
            }
        },
        seleccionar_contenido: function(event)
        {
            event.target.select();
        },
        limitar_digitos: function(_data_var_name, _max_length) {
            //console.log(_max_length);
            if (this[_data_var_name].length > _max_length) {
                this[_data_var_name] = this[_data_var_name].slice(0, _max_length);
            }
        },
        alternar_tipo_valor_propina() {
            this.propina = ''; 
            this.propina_es_porcentaje = !this.propina_es_porcentaje;
        },
        // Facturación                
        get_permiso_facturacion: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');            
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response.data.data.CNT_GRL_PERMISO_FACTURACION?? false;                                                                
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
                // global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }                   
        },
        get_all_regimen_fiscal: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_regimen_fiscal/');
            if(response.data.response == "success")
            {
                this.lista_regimen_fiscal = response.data.data;                                
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
            }                    
        },
        get_all_CFDI_by_regimen: async function(_regimen_fiscal)
        {                 
            if(_regimen_fiscal == null)
                this.info_usuario_resultados.CLAVE_USO_CFDI = null;
            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_cfdi_by_regimen/?regimen_fiscal=' + _regimen_fiscal);
            if(response.data.response == "success")
            {                                
                this.lista_uso_cfdi = response.data.data;                
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar")
                this.lista_uso_cfdi = [];                
            }           
        },
    },
    beforeDestroy: function()
    {
        this.detener_sync_interval();
        if(this.intervalo_conexion)
            clearInterval(this.intervalo_conexion);
        window.removeEventListener('beforeunload', this.confirmar_salida);
        if(this.handler_online)
            window.removeEventListener('online', this.handler_online);
        if(this.handler_offline)
            window.removeEventListener('offline', this.handler_offline);
    }
});

var appModalAperturaCaja = new Vue({
    el: '#vue-modal-apertura',
    data: {

        mostrar_modal_apertura_caja: true,
        usuario_vendedor: "na",
        monto_inicial: null,
        fecha_apertura: null,
        sucursal: "",
        comentarios: null,
        operacion: 'insertar',

        status: false,
        fecha_hora_apertura: null,

    },

    mounted: async function()
    {
        await this.get_almacen_usuario();
        await this.obtener_fecha_actual();
    },

    methods: {

        get_almacen_usuario: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/sucursales-permitidas/')
            this.usuario_vendedor = response.data.usuario.NOMBRE;
            this.sucursal = response.data.sucursales[0].NOMBRE_ALMACEN;     
        },

        obtener_fecha_actual: async function()
        {
            this.fecha_apertura = new Date().toLocaleDateString();
        },

        validar_apertura: function()
        {
            let mensaje = null;
            if (this.monto_inicial == null || this.monto_inicial == "" || parseFloat(this.monto_inicial) < 0 || this.monto_inicial == ' ') 
                return toastr.warning("Debe capturar un monto válido");
            
            return false;
        },

        guardar_apertura: async function()
        {
            var th = this;
            if (this.validar_apertura())
                return;

            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-apertura"), '#000000', 0.5, 'primary', 'Procesando apertura de caja'); 
            
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/aperturar_caja/');
                let data = {
                                ID: this.id,
                                MONTO_APERTURA: this.monto_inicial,
                                COMENTARIOS: this.comentarios
                };

                let response = null;
                response = await axios.post(request_url, data);

                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() =>{
                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                            Swal.close();
                    }
                    else
                    {
                        window.location.href = ".";
                        window.history.pushState(null, null, "./");
                    }
                });
               
            }
            catch (error)
            {
                Swal.fire({
                    title: "¡Error inesperado!",
                    html: error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() =>{
                    window.location.href = ".";
                    window.history.pushState(null, null, "./");
                });
            }

            $('#vue-modal-apertura').modal('hide')
                
            desbloquear_elemento($("#vue-modal-apertura"));
            desbloquear_elemento('body');
        },
    }
});

var appModalTicket = new Vue({
    el: "#vue-modal-imprimir-ticket",
    data: {
        ticket: "",
        info_ticket: [],

        // FACTURACIÓN
        solicitud_factura: false,
        id_cliente: '',
        id_venta: '',
        STATUS_EMISOR: false,
    },
    mounted: async function () {
    },
    methods: {
        get_info_reporte: async function (_id_ticket) {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/descarga_ticket/?id=${_id_ticket}`);
            if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                this.info_ticket = response.data.data;                
                this.id_venta = response.data.data.datos_generales.NO_RECIBO;
                await this.mostrar_ticket_venta();
            }
            else {
                //mostrar el sweet alert del error 
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    buttonsStyling: false,
                    confirmButtonText: "Ok",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-light-primary"
                    }
                });
                return;
            }
        },
        mostrar_ticket_offline: async function(info_ticket)
        {
            if(!info_ticket)
                return;
            this.info_ticket = info_ticket;
            this.id_venta = '';
            this.id_cliente = '';
            this.solicitud_factura = false;
            await this.mostrar_ticket_venta();
        },
        mostrar_ticket_venta: async function () {
            let th = this;
            let ticket_general = this.info_ticket.datos_generales;
            let productos_ticket = this.info_ticket.lista_productos;
            let impuestos_ticket = this.info_ticket.IMPUESTOS;
            let factor_tamanio = parseFloat( (app.VNT_POS_SIZE_TICKET && app.VNT_POS_SIZE_TICKET.PAPER_SIZE)??80)/80;
            let factor_tamanio_div = parseFloat( (app.VNT_POS_SIZE_TICKET && app.VNT_POS_SIZE_TICKET.PAPER_SIZE)?(parseInt(app.VNT_POS_SIZE_TICKET.PAPER_SIZE)-parseInt(app.VNT_POS_SIZE_TICKET.REDUCCION_ANCHO??0)):80)/80;
            let ticket = `
                <div class="reporte" id="ticket" style="color: black!important; font-weight: 600!important;">
                    <div class="" style="max-width: ${Math.ceil(factor_tamanio_div*400)}px;">
                        <center>
                            <div class="" style="text-align: -webkit-center; margin-top:0;">
                                ${
                                    app.GRL_LOGO_DOCUMENTOS != null && app.GRL_LOGO_DOCUMENTOS != 'false'? 
                                        `
                                            <center>
                                                <img src="` + GLOBAL_REPOSERVER +`/kubotix/logos_documentos/` + app.GRL_LOGO_DOCUMENTOS + `" style="max-height: ${Math.ceil(factor_tamanio*180)}px; max-width:${Math.ceil(factor_tamanio)*300}px;  width: auto; ">
                                            </center>`
                                    : ''
                                }
                                <p style="margin: 1px 0;"><h2 style="font-size: ${Math.ceil(factor_tamanio*22)}px;">${app.GRL_NOMBRE_EMPRESA}</h2></p>
                                <p style="margin: 1px 0; font-size: ${Math.ceil(factor_tamanio*16)}px;">Sucursal ${ticket_general.SUCURSAL}</p>
                                <p style="margin: 1px 0; font-size: ${Math.ceil(factor_tamanio*16)}px;">${ticket_general.DIRECCION_SUCURSAL}</p>
                                <p style="margin: 2px 0;">
                                    <span style="float: left; font-size: ${Math.ceil(factor_tamanio*15)}px;">No. Ticket: ${ticket_general.NO_RECIBO}</span>
                                    <span style="float: center; font-size: ${Math.ceil(factor_tamanio*15)}px;">${ticket_general.HORA}</span>
                                    <span style="float: right; font-size: ${Math.ceil(factor_tamanio*15)}px; padding-right:3px;">${ticket_general.FECHA}</span>
                                </p>
                            </div>
                        </center>
                        `;
                        ticket += `
                            <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; max-width: ${Math.ceil(factor_tamanio_div*400)}px;font-size: ${Math.ceil(factor_tamanio*14)}px">
                                <tr style="text-align:center; vertical-align:top;">
                                    <th width="5%"> # </th>
                                    <th width="45%">Producto</th>
                                    <th width="20%">Precio</th>
                                    <th width="10%" >Cant.</th>
                                    <th width="20%" style="text-align:right; padding-right:3px;">Total</th>
                                </tr> 
                        `;
                        productos_ticket.forEach((producto, index) => 
                        {
                            index++;
                            ticket += `
                                <tr style="vertical-align:top;">
                                    <td style="text-align:left;">${index}</td>
                                    <td style="text-align:left;">
                                        ${producto.SKU}<br>
                                        <span>${producto.NOMBRE_PRODUCTO}</span>
                                    </td>
                                    <td style="text-align:center;">$ ${producto.PRECIO_UNITARIO}</td>
                                    <td style="text-align:center;">${producto.CANTIDAD}</td>
                                    <td style="text-align:right; padding-right: 3px;"> 
                                        $ ${(parseFloat(producto.CANTIDAD) * parseFloat(producto.PRECIO_FINAL || producto.PRECIO_UNITARIO)).toFixed(2)}<br>
                                        <span> ${producto.MONTO_DESCUENTO !== '0.00' ? `- $ ${producto.MONTO_DESCUENTO}` : ''}</span>
                                    </td>
                                </tr>
                            `;
                        });
                        ticket += `
                            </table>   
        
                            <div class="info_subtotal" style="max-width: ${Math.ceil(factor_tamanio_div*400)}px; font-size: ${Math.ceil(factor_tamanio*15)}px; text-align: right; ">
                                <div class="col-12" style="margin-right: 1px; ">
                                    <b>Subtotal:</b> ${(ticket_general.SUBTOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}`;

                        if(impuestos_ticket.length > 0)
                        {
                            ticket += `
                                        <div class="info_subtotal" style="max-width: ${Math.ceil(factor_tamanio_div*400)}px; font-size: ${Math.ceil(factor_tamanio*15)}px; text-align: right; 1px; border-top: solid 1.5px #ABABAB;">
                                            <strong>Desglose de impuestos:</strong><br>
                                            ${
                                                impuestos_ticket.map(impuesto => {
                                                    return `${impuesto.NOMBRE}: ${impuesto.IMPORTE_IMPUESTO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>`;
                                                }).join('')
                                            }
                                        </div>
                                        `;
                        }
                        ticket += `
                                    <div class="info_subtotal" style="max-width: ${Math.ceil(factor_tamanio_div*400)}px; font-size: ${Math.ceil(factor_tamanio*15)}px; text-align: right; border-top: solid 1.5px #ABABAB;">
                                        ${ticket_general.MONTO_DESCUENTO !== '0.00' ? `- Descuento: ${ticket_general.MONTO_DESCUENTO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                        ${ticket_general.TOTAL_IMPUESTOS !== '0.00' ? `+ Total impuestos: ${ticket_general.TOTAL_IMPUESTOS.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                        <b>Total:</b> ${parseFloat(ticket_general.TOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                                    </div> 
                                </div>
                                <div class="col-12" style="margin-right: 1px; border-top: solid 1.5px #ABABAB;">
                                    ${
                                        ticket_general.TIPO_PAGO === 'EFECTIVO' ? 
                                                `${ticket_general.TIPO_PAGO}: ${app.recibido_efectivo.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                                                    <br>
                                                    Cambio: ${app.cambio.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}` 
                                            :
                                                    `Método de pago:  ${ticket_general.TIPO_PAGO}<br>`
                                    }
                                </div>
                            </div>
                        <div style="text-align:center;">
                            <br>
                            <svg id="barcode"></svg>
                            <p style="font-size:${Math.ceil(factor_tamanio*15)}px"> TSK: ${ticket_general.NO_RECIBO}</p>
                            ${app.VNT_POS_LEYENDA_PIE_TICKET?('<p style="font-size:'+Math.ceil(factor_tamanio*15)+'px">'+app.VNT_POS_LEYENDA_PIE_TICKET+"</p>"):''}
                            <br>
                            <h3 style="font-size:${Math.ceil(factor_tamanio*15)}px">¡GRACIAS POR SU COMPRA!</h3>
                        </div>
                    </div>
                </div>
            `;
            this.ticket = ticket;
            $("#vue-modal-imprimir-ticket").modal("show");
            // Generar el código de barras
            this.$nextTick(() => {
                const no_recibo_codigo = String(ticket_general.NO_RECIBO);
                const max_width_container = Math.ceil(factor_tamanio_div * 400);
                const default_width = parseInt(factor_tamanio * 3);
                const characters_count = no_recibo_codigo.length;
                const max_characters_reference = 8;
                const width_adjustment = characters_count > max_characters_reference ? (max_characters_reference / characters_count) : 1;
                let barcode_width = Math.max(1, Math.floor(default_width * width_adjustment));
                JsBarcode(`#barcode`, no_recibo_codigo, {
                    format: "CODE128",
                    displayValue: false,
                    height: parseInt(factor_tamanio*70),
                    width: barcode_width,
                });
            });
        },
        cerrarModal: function () {
            //console.log("Cerrando el modal...");
            $("#vue-modal-imprimir-ticket").modal('hide');
            const input_busqueda = document.getElementById("input-busqueda");
            if (input_busqueda)
                input_busqueda.focus();
        },
        imprimir: async function () {
            await $('#ticket').printThis({
                importCSS: true,
                importStyle: true,
                style: `
                    @page {
                        size: ${app.VNT_POS_SIZE_TICKET}mm auto;
                        margin: 0;
                    }
                    body, #ticket {
                        width: ${app.VNT_POS_SIZE_TICKET}mm !important; 
                    }
                `,
                printDelay: 1000,
            });
        },
        convertirNumeroALetras: function (n) {
            //***** CONFIGURACIÓN ****
            // UDS - Pesos MX - Pesos colombianos etc. determina la etiqueta de la moneda
            const moneda = "Pesos";
            // puedes usar "con" o "y" Chiquipesos - centavos etc.
            const cents = ["con", "Centavos"];
            // 1 = Todo minúsculas, 2 = Todo Mayúsculas, 3 = Title case moneda Mayúscula, 
            // 4 = Todo minúculas y moneda Mayúscula, 0 = Camel Case 
            const format = 2
            // Variables
            const temp = [moneda, 'Mil', 'Millones', 'Mil'];
            const tem = Number.parseFloat(n).toFixed(2).split('.');
            const x = Number.parseInt(tem[0]);
            const y = Number.parseInt(tem[1]);
            let salidaEntero = [];
            let salidaCentavos = ''
            const centenas = (num) => {
                const centena = Math.floor(num / 100);
                const decena = num - (Math.floor(centena * 100));
                // console.log("centena:",centena,"decena", decena);
                switch (centena) {
                    case 0: return '' + decenas(decena);
                    case 1:
                        if (decena === 0) {
                            return 'Cien';
                        } else {
                            return 'Ciento ' + decenas(decena);
                        }
                    case 2: return 'Doscientos ' + decenas(decena);
                    case 3: return 'Trecientos ' + decenas(decena);
                    case 4: return 'Cuatrocientos ' + decenas(decena);
                    case 5: return 'Quinientos ' + decenas(decena);
                    case 6: return 'Seiscientos ' + decenas(decena);
                    case 7: return 'Setecientos ' + decenas(decena);
                    case 8: return 'Ochocientos ' + decenas(decena);
                    case 9: return 'Novecientos ' + decenas(decena);
                }
            }
            const decenas = (num) => {
                let decena = Math.floor(num / 10);
                let unidad = num - (decena * 10);
                // console.log("decenas:",decena,"unidades:", unidad);
                switch (decena) {
                    case 0: return '' + unidades(unidad);
                    case 1:
                        switch (unidad) {
                            case 0: return 'Diez'
                            case 1: return 'Once'
                            case 2: return 'Doce'
                            case 3: return 'Trece'
                            case 4: return 'Catorce'
                            case 5: return 'Quince'
                            default: return "Dieci" + unidades(unidad);
                        }
                    case 2:
                        switch (unidad) {
                            case 0: return 'Veinte';
                            default: return 'Veinti' + unidades(unidad);
                        }
                    case 3: return (unidad > 0) ? `Treinta y ${unidades(unidad)}` : 'Treinta';
                    case 4: return (unidad > 0) ? `Cuarenta y ${unidades(unidad)}` : 'Cuarenta';
                    case 5: return (unidad > 0) ? `Cincuenta y ${unidades(unidad)}` : 'Cincuenta';
                    case 6: return (unidad > 0) ? `Sesenta y ${unidades(unidad)}` : 'Sesenta';
                    case 7: return (unidad > 0) ? `Setenta y ${unidades(unidad)}` : 'Setenta';
                    case 8: return (unidad > 0) ? `Ochenta y ${unidades(unidad)}` : 'Ochenta';
                    case 9: return (unidad > 0) ? `Noventa y ${unidades(unidad)}` : 'Noventa';
                }
            }
            const unidades = (num) => {
                // console.log("unidades:",num);
                switch (num) {
                    case 0: return '';
                    case 1: return 'Un';
                    case 2: return 'Dos';
                    case 3: return 'Tres';
                    case 4: return 'Cuatro';
                    case 5: return 'Cinco';
                    case 6: return 'Seis';
                    case 7: return 'Siete';
                    case 8: return 'Ocho';
                    case 9: return 'Nueve';
                }
            }
            const separadorMiles = (num) => {
                const exp = /(\d)(?=(\d{3})+(?!\d))/g;
                const rep = '$1,';
                let arr = num.toString().split('.');
                arr[0] = arr[0].replace(exp, rep);
                // return arr[1] ? arr.join('.'): arr[0];			
                return arr[0];
            }
            const procesadorEnteros = (num) => {
                let separado = separadorMiles(num).split(',')
                // console.log(separadorMiles(num));
                separado.reverse().forEach((el, index) => {
                    // console.log(el);
                    // console.log(centenas(Number.parseInt(el)));
                    // console.log(temp[index])
                    if (el == 1 && temp[index] === "Millones") {
                        salidaEntero.push("Millón")
                    } else if (el == '000' && temp[index] === "Mil") {
                        // no hace nada
                    } else {
                        salidaEntero.push(temp[index])
                    }
                    salidaEntero.push(centenas(Number.parseInt(el)))
                })
                // console.log(salidaEntero);
            }
            const procesadorDecimales = (num) => {
                const centavos = centenas(Number.parseInt(num));
                if (centavos.length > 0) {
                    // console.log("centavos:",centavos);
                    salidaCentavos = ` ${cents[0]} ${centavos} ${cents[1]}`;
                }
            }
            const salida = () => {
                const stringSalida = (salidaEntero.reverse().join(' ') + salidaCentavos).replace(/\s+/g, ' ');
                switch (format) {
                    case 1: return stringSalida.toLowerCase();
                    case 2: return stringSalida.toUpperCase();
                    case 3: return stringSalida.charAt(0).toUpperCase() + stringSalida.substring(1).toLowerCase().replace(moneda.toLocaleLowerCase(), moneda.toUpperCase());;
                    case 4: return stringSalida.toLowerCase().replace(moneda.toLocaleLowerCase(), moneda.toUpperCase());
                    // case 4: return stringSalida.toLowerCase().replace(/\b(\w)/g, s => s.toUpperCase());
                    default: return stringSalida;
                }
            }
            procesadorEnteros(x)
            procesadorDecimales(y)
            return salida()
        },
        generar_factura: async  function()
        {            
            await appModalGenerarFactura.resetWizard();            
            
            await appModalGenerarFactura.get_datos_factura(this.id_venta,this.id_cliente);            
        },

        show_modal_email: function () 
        {
            $("#modal-email").modal("show");
            
        }
    }
});

var appModalEnvioCorreo = new Vue({
    el: '#modal-email',
    data: 
    {
        email: null
    },
    mounted: function () 
    {

    },
    methods: 
    {
    enviar_email: async function () 
    {
        let id_ticket = appModalTicket.info_ticket.datos_generales.NO_RECIBO;

        if (!navigator.onLine)
        {
            // Guardar pendiente
            let pendientes = JSON.parse(localStorage.getItem("emails_pendientes")) || [];

            pendientes.push({
                uuid_sync: appModalTicket.info_ticket.datos_generales.NO_RECIBO,
                email: this.email
            });



            localStorage.setItem("emails_pendientes", JSON.stringify(pendientes));

            Swal.fire({
                title: "Guardado offline",
                text: "El correo se enviará automáticamente cuando regrese la conexión.",
                icon: "success",
                showConfirmButton: false,
                timer: 2000 
            });

            $("#modal-email").modal("hide");
            this.email = "";
            return;
        }

        try
        {
            let response_ticket = await axios.post(
                GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/envio_ticket/?id=${id_ticket}&email=${this.email}`
            );

            if(response_ticket.data.response == 'success')
            {
                Swal.fire({
                    title: "¡Éxito!",
                    text: "Envío de ticket exitoso.",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 2000 
                });
            }
            else
            {
                Swal.fire({
                    title: "¡Error!",
                    text: "Ocurrió un problema. Por favor, inténtalo de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            }
            
        } 
        catch (error) 
        {
            Swal.fire({
                title: "¡Error!",
                text: "Ocurrió un problema. Por favor, inténtalo de nuevo.",
                icon: "error",
                confirmButtonText: "Aceptar"
            });
        }

        $("#modal-email").modal("hide");
        this.email = "";
    }


    }
});
async function enviarPendientes()
{
    let pendientes = JSON.parse(localStorage.getItem("emails_pendientes")) || [];

    if (pendientes.length === 0) return;

    let restantes = [];

    for (let item of pendientes)
    {
        try
        {
            let resp = await axios.post(
                GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/envio_ticket/?id=${item.id_ticket}&email=${item.email}`
            );

            if (resp.data.response !== 'success')
            {
                // Si falla → se queda en la cola
                restantes.push(item);
            }
        }
        catch(e)
        {
            // Si hay error → se mantiene en la cola
            restantes.push(item);
        }
    }

    // Actualizar cola
    localStorage.setItem("emails_pendientes", JSON.stringify(restantes));

    // Si TODOS se enviaron
    if (restantes.length === 0)
    {
        Swal.fire({
            title: "Correos enviados",
            text: "Todos los correos pendientes fueron enviados correctamente.",
            icon: "success"
        });
    }
}
window.addEventListener("online", function() {
    enviarPendientes();
});


appModalGenerarFactura = new Vue({
    el: '#vue-modal-wizard',
    vuetify: new Vuetify(),
    data: {        
        clientes:[], 
        cliente_seleccionado: '', 
        nombre_cliente: '',
        status_cliente: false,

        lista_regimen_fiscal: [],
        regimen_fiscal_elegido: null,
        nombre_regimen_fiscal: '',        
    
        lista_uso_cfdi: [],
        cfdi_elegido: null,
        nombre_uso_cfdi: '',

        lista_exportacion: [],
        exportacion_elegido: '01',
        nombre_exportacion: '',

        lista_comprobante: [],
        comprobante_elegido: 'I',
        nombre_comprobante: '',
        ticket: '',

        lista_metodos_pago: [],
        metodo_pago_elegido: 'PUE',
        nombre_metodo_pago: '',

        lista_monedas: [],
        moneda_elegida: 'MXN',
        nombre_moneda: '',
                
        lista_tipo_pago: [],
        tipo_pago_elegido: '',
        nombre_tipo_pago: '',

        //wizard
        _wizard: null,
        _validations: [],
        num_steps: 1,

        //datos de la factura
        id_ticket: '',
        informacion_concepto: {},
        info_emisor: {},
        informacion_fiscal_emisor_receptor_pdf: {},
        sellos_certificacion: {},
        data_facturacion: {},
        info_cliente: {},
        timbres: {},

        logo_empresa: null,
        nombre_empresa: null,
        
    },
    watch: {
        num_steps:
        {
            handler: async function(val)
            {
                if (val == 3)
                {
                    this.renderizar_pdf();
                }
            },
            deep: true
        },
    },
    mounted: async function()
    {        
        await this.init();
        await this.get_all_regimen_fiscal();
        await this.get_all_CFDI_by_regimen();
        await this.get_catalogo_exportacion();   
        await this.get_catalogo_monedas();
        await this.get_catalogo_metodos_pago();
        await this.get_tipos_comprobante();
        await this.get_clientes_fiscales();               
    },
    methods:
    {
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
            if(this._wizard)
            {
                th._wizard.goTo(1); // Ir al paso 1 del wizard
                
                for(let validator of th._validations)
                {
                    validator.resetForm(); // Reiniciar la validación para todos los pasos
                }
            }
            this.limpieza_variables();            
        },

        initWizard: async function () 
        {
            let th = this;
            th._wizard = new KTWizard(this._wizardEl, {
                startStep: 1,
                clickableSteps: true 
            });
    
            th._wizard.on('beforeNext', function (wizard) 
            {
                th._wizard.stop();
    
                // Validar el formulario
                var validator = th._validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status)
                {
                    if(status === 'Valid')
                    {
                        th._wizard.goNext(); 
                        th.num_steps = wizard.getStep();
                    }
                    else
                    {
                        Swal.fire({
                            title: "Para continuar, completa los campos requeridos.",
                            text: "Por favor, inténtalo de nuevo.",
                            icon: "info",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, entendido",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light"
                            }
                        });
                    }
                });
            });
            // Evento de cambio de paso
            th._wizard.on('change', function(wizard){
                th.num_steps = wizard.getStep();
            });
        },

        initValidation: async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            let _validations = [];
            // Paso 1               
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields:
                    {                              
                        NOMBRE_CLIENTE: {  
                            selector: "#NOMBRE_CLIENTE",                          
                            validators:
                            {
                                notEmpty: 
                                {
                                    message: 'Por favor ingresa el nombre del cliente'
                                },                                
                            }
                        },                                                                                                                   
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap(),                        
                    }
                }
            ));
    
            // Paso 2
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: 
                    {                      
                        REGIMEN_FISCAL:
                        {
                            selector: "#REGIMEN_FISCAL",
                            validators: 
                            {
                                notEmpty: 
                                {
                                    message: 'Es importante seleccionar un régimen fiscal.'
                                }
                            }
                        },
                        CFDI:
                        {
                            selector: "#CFDI",                          
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un CFDI.'
                                }
                            }
                        },
                        EXPORTACION:
                        {
                            selector: "#EXPORTACION",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de exportación.'
                                }
                            }
                        },
                        EFECTO_COMPROBANTE:
                        {
                            selector: "#EFECTO_COMPROBANTE",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un efecto de comprobante.'
                                }
                            }
                        },
                        MONEDA:
                        {
                            selector: "#MONEDA",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de moneda.'
                                }
                            }
                        },
                        TIPO_PAGO:
                        {
                            selector: "#TIPO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un tipo de pago.'
                                }
                            }
                        },
                        METODO_PAGO:
                        {
                            selector: "#METODO_PAGO",
                            validators:
                            {
                                notEmpty:
                                {
                                    message: 'Es importante seleccionar un método de pago.'
                                }
                            }
                        },
                    },
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 3
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins: 
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 4
            _validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {},
                    plugins:
                    {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            this._validations = _validations;            
        },


        limpieza_variables: async function()
        {
            this.cliente_seleccionado = '';
            this.nombre_cliente = '';
            this.status_cliente = false;
            this.regimen_fiscal_elegido = null;
            this.nombre_regimen_fiscal = '';
            this.cfdi_elegido = null;
            this.nombre_uso_cfdi = '';
            this.exportacion_elegido = '01';
            this.nombre_exportacion = '';
            this.comprobante_elegido = 'I';
            this.nombre_comprobante = '';
            this.metodo_pago_elegido = 'PUE';
            this.nombre_metodo_pago = '';
            this.moneda_elegida = 'MXN';
            this.nombre_moneda = '';

            this.tipo_pago_elegido = '';
            this.nombre_tipo_pago = '';

            this.info_cliente = {};
            this.informacion_concepto = {};
            this.id_ticket = '';
            this.informacion_fiscal_emisor_receptor_pdf = {};
            this.sellos_certificacion = {};
            this.data_facturacion = {};
            
            document.querySelector("#iframePreviewPDF").src = "";
        },

        imagen_base_64: function(url)
        {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open("GET", url, true);
                xhr.responseType = "blob";
        
                xhr.onload = () => {
                    if (xhr.status === 200) {
                        const reader = new FileReader();
                        reader.onloadend = () => {
                            resolve(reader.result);
                        };
                        reader.readAsDataURL(xhr.response);
                    } else {
                        reject(new Error('Error al cargar la imagen: ' + xhr.statusText));
                    }
                };
        
                xhr.onerror = () => {
                    reject(new Error('Error de red al cargar la imagen.'));
                };
        
                xhr.send();
            });
        },

        formato_fecha: function(_codigo_postal_emisor)
        {
            const fecha = new Date();
            
            // Obtener los componentes de la fecha
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            const hours = String(fecha.getHours()).padStart(2, '0');
            const minutes = String(fecha.getMinutes()).padStart(2, '0');
            const seconds = String(fecha.getSeconds()).padStart(2, '0');
                        
            return _codigo_postal_emisor + ` ${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
        },

        get_emisor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/fiscal/emisor/');

            if(response.data.response == "success")
            {
                this.info_emisor = response.data.data;
                appModalTicket.STATUS_EMISOR = true;
                app.STATUS_EMISOR = true;
            }
            else
            {
                this.info_emisor = {};
                appModalTicket.STATUS_EMISOR = false;
                app.STATUS_EMISOR = false;
                if(app.CNT_GRL_PERMISO_FACTURACION)
                    toastr.error("No se encontraron datos del emisor, por lo que no se podrá facturar. Contacte a su administrador o soporte.");
            }
        },

        get_all_regimen_fiscal: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_regimen_fiscal/');

            if(response.data.response == "success")                           
                this.lista_regimen_fiscal = response.data.data;                
            else
                this.lista_regimen_fiscal = [];                           
        },

        get_all_CFDI_by_regimen: async function()
        {               
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_cfdi_by_regimen/?regimen_fiscal=' + this.regimen_fiscal_elegido);

            if(response.data.response == "success")               
                this.lista_uso_cfdi = response.data.data;
            else
                this.lista_uso_cfdi = [];                               
        },

        get_catalogo_exportacion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_exportacion/');

            if(response.data.response == "success")                              
                this.lista_exportacion = response.data.data;                
            else
                this.lista_exportacion = [];         
        },

        get_catalogo_monedas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_monedas/');            
            if(response.data.response == "success")                              
                this.lista_monedas = response.data.data;            
            else                
                this.lista_monedas = [];
        },

        get_catalogo_metodos_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_catalogo_metodo_pago/');

            if(response.data.response == "success")                          
                this.lista_metodos_pago = response.data.data;                                
            else               
                this.lista_metodos_pago = [];     
        },

        get_tipos_comprobante: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_tipos_comprobante/');

            if(response.data.response == "success")
                this.lista_comprobante = response.data.data;                                
            else
                this.lista_comprobante = [];
        },

        get_clientes_fiscales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/all_clientes/');
            
            if(response.data.response === "success")
                this.clientes = response.data.data;
            else
                this.clientes = [];
            
        },
        // Funciones para facturar
        validar_datos_cliente: async function ()
        {    
            // Funcionalidad a verificar
            if(this.cliente_seleccionado != "" && this.cliente_seleccionado != null)
            {
                bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Validando datos fiscales del cliente');
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/verificar_fiscales_cliente/?id_cliente=' + this.cliente_seleccionado);
                if(response.data.response === "success")
                {                
                    this.info_cliente = response.data.data; 
                    this.regimen_fiscal_elegido = response.data.data.CLAVE_REGIMEN_FISCAL; 
                    this.get_all_CFDI_by_regimen();               
                    this.cfdi_elegido =  response.data.data.CLAVE_USO_CFDI;    
                    
                    this.nombre_regimen_fiscal = response.data.data.REGIMEN_FISCAL_RECEPTOR;
                    this.nombre_uso_cfdi = response.data.data.USO_CFDI_RECEPTOR;                         
                    this.nombre_cliente = response.data.data.NOMBRE_RECEPTOR + " - " + response.data.data.RFC_RECEPTOR;
                    
                    //Validar NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {
                        this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Valid');
                    });

                    desbloquear_elemento($("#contenido-wizard"));
                }
                else
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                    Vue.nextTick(() => {
                        this._validations[0].updateFieldStatus('NOMBRE_CLIENTE', 'Invalid');
                    });
                    desbloquear_elemento($("#contenido-wizard"));
                    return;
                }                            
            }                       
            
        },

        get_tipo_pago: async function(_tipo_pago)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/get_tipo_pago/?tipo_pago=' + _tipo_pago);
            if(response.data.response == "success")
                this.lista_tipo_pago = response.data.data;                                
            else
                this.lista_tipo_pago = [];
        },

        factura_productos_tickets: async function(_id_ticket)
        {   
            this.id_ticket = _id_ticket;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/facturacion/productos_ticket_factura/?id=' + this.id_ticket);
            if(response.data.response == "success")
            {                                                   
                if(response.data.data.PRODUCTOS.FORMA_PAGO == "EFECTIVO")
                {                                        
                    this.tipo_pago_elegido = "01";    
                }                       
                await this.get_tipo_pago(response.data.data.PRODUCTOS.FORMA_PAGO);                    
                this.informacion_concepto = response.data.data.PRODUCTOS;

                if(response.data.data.CLIENTE.ID_CLIENTE)
                {
                    this.info_cliente = response.data.data.CLIENTE;
                    this.cliente_seleccionado = response.data.data.CLIENTE.ID_CLIENTE;
                    this.regimen_fiscal_elegido = this.info_cliente.CLAVE_REGIMEN_FISCAL;
                    this.get_all_CFDI_by_regimen();
                    this.cfdi_elegido = this.info_cliente.CLAVE_USO_CFDI;
                    this.nombre_regimen_fiscal = this.info_cliente.REGIMEN_FISCAL_RECEPTOR;
                    this.nombre_uso_cfdi = this.info_cliente.USO_CFDI_RECEPTOR;
                    this.nombre_cliente = this.info_cliente.NOMBRE_RECEPTOR + " - " + this.info_cliente.RFC_RECEPTOR;

                    this.status_cliente = true;

                    //quitar la validación de la NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {
                        const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                        if(validator !== null && validator !== undefined && validator !== '')
                        {
                            this._validations[0].updateFieldStatus('NOMBRE_CLIENTE');
                            this._validations[0].removeField('NOMBRE_CLIENTE');
                        }
                    });

                }
                else
                {
                    this.status_cliente = false;
                    //agregar la validación de la NOMBRE_CLIENTE _validations
                    Vue.nextTick(() => {

                        const validator = this._validations[0].getElements('NOMBRE_CLIENTE');
                        
                        if(validator == null || validator == undefined || validator == '')
                        {
                            this._validations[0].addField('NOMBRE_CLIENTE', {
                                selector: "#NOMBRE_CLIENTE",
                                validators: {
                                    notEmpty: {
                                        message: 'Por favor ingresa el nombre del cliente'
                                    }
                                }
                            });
                        }
                    });
                }

                // await this.initValidation();
                return true;
            }
            else
            {                                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                // await this.initValidation();
                return false;

            } 
            
        },

        get_datos_factura: async function (_id_ticket,_id_cliente)
        {

            if(!await this.factura_productos_tickets(_id_ticket))
                return;

            global_esconder_modal('vue-modal-imprimir-ticket');
            global_mostrar_modal('vue-modal-wizard');
        }, 

        // Se verifica la función
        renderizar_pdf: async function ()
        {                                  
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Creando la vista previa');                                    
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/documentos/all_variables/');
            if(response.data.response == "success")
            {
                this.nombre_empresa = response.data.data.GRL_NOMBRE_EMPRESA ?? "";
                if(response.data.data.GRL_LOGO_DOCUMENTOS != null && response.data.data.GRL_LOGO_DOCUMENTOS != 'false')
                {
                    this.logo_empresa = GLOBAL_REPOSERVER + '/kubotix/logos_documentos/' + response.data.data.GRL_LOGO_DOCUMENTOS;
                    this.logo_empresa = await this.imagen_base_64(this.logo_empresa);
                }
                else
                    this.logo_empresa = null;
            
            }
            else
            {
                this.logo_empresa = null;
                this.nombre_empresa = null;
            } 

            //Agregar datos del emisor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_emisor};
                        
            //Agregar datos del receptor
            this.informacion_fiscal_emisor_receptor_pdf = {...this.informacion_fiscal_emisor_receptor_pdf, ...this.info_cliente};
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(this.informacion_fiscal_emisor_receptor_pdf["CLAVE_CODIGO_POSTAL"]);
            this.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = "-";
            this.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = "-";


            // Obtener nombres de datos fiscales del front         
            this.nombre_metodo_pago = this.lista_metodos_pago.find(metodo => metodo.CLAVE === this.metodo_pago_elegido)?.DESCRIPCION || 'Método de pago no encontrado';            
            this.nombre_tipo_pago = this.lista_tipo_pago.find(metodo => metodo.CLAVE === this.tipo_pago_elegido)?.DESCRIPCION || 'Tipo de pago no encontrado';            
            this.nombre_uso_cfdi = this.lista_uso_cfdi.find(metodo => metodo.CLAVE === this.cfdi_elegido)?.DESCRIPCION || 'CFDI no encontrado';
            this.nombre_regimen_fiscal = this.lista_regimen_fiscal.find(metodo => metodo.CLAVE === this.regimen_fiscal_elegido)?.DESCRIPCION || 'Regimen fiscal no encontrado';
            this.nombre_moneda = this.lista_monedas.find(metodo => metodo.CLAVE === this.moneda_elegida)?.DESCRIPCION || 'Moneda no encontrada';            
            this.nombre_exportacion = this.lista_exportacion.find(metodo => metodo.CLAVE === this.exportacion_elegido)?.DESCRIPCION || 'Exportación no encontrada';
            this.nombre_comprobante = this.lista_comprobante.find(metodo => metodo.CLAVE === this.comprobante_elegido)?.DESCRIPCION || 'Exportación no encontrada';

            this.informacion_concepto["MONEDA"] = this.moneda_elegida;
            this.informacion_concepto["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_concepto["FORMA_PAGO"] = this.nombre_tipo_pago;                                

            // Llenar arreglo para previsualizacion de pdf
            this.informacion_fiscal_emisor_receptor_pdf["REGIMEN_FISCAL_RECEPTOR"] = this.nombre_regimen_fiscal;
            this.informacion_fiscal_emisor_receptor_pdf["USO_CFDI_RECEPTOR"] = this.nombre_uso_cfdi;
            this.informacion_fiscal_emisor_receptor_pdf["EXPORTACION"] = this.nombre_exportacion;
            this.informacion_fiscal_emisor_receptor_pdf["EFECTO_COMPROBANTE"] = this.nombre_comprobante;
            this.informacion_fiscal_emisor_receptor_pdf["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["TIPO_PAGO"] = this.nombre_tipo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["CLAVE_MONEDA"] = this.moneda_elegida;

            //Datos para sellos de certificación
            this.sellos_certificacion["SELLO_CFDI"] = "-";
            this.sellos_certificacion["SELLO_SAT"] = "-";
            this.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "-";
            this.sellos_certificacion["RFC_PROVEEDOR"] = "-";
            this.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = "-";
            this.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.formato_fecha('');                            
            
            // Generar el pdf
            let docDefinition = global_crear_factura_electronica(this.logo_empresa, this.nombre_empresa, this.informacion_fiscal_emisor_receptor_pdf, this.informacion_concepto, this.sellos_certificacion, "https://verificacfdi.facturaelectronica.sat.gob.mx/");

            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.getDataUrl((blob) => {                
                Vue.nextTick(() => {                         
                    document.querySelector("#iframePreviewPDF").src = blob;
                })
                
            });                            
            
            desbloquear_elemento($("#contenido-wizard"));             
        },
        
        generar_factura: async function ()
        {         
            bloquear_elemento($("#contenido-wizard"), '#000000', 0.1, 'primary', 'Generando factura');                                                        
            const fecha_actual= new Date().toISOString();                  

            // Generar arreglo para generar factura
            this.data_facturacion["FISCALES"] = {
                FECHA: this.formato_fecha(""),                           
                EXPORTACION: this.exportacion_elegido,
                EFECTO_COMPROBANTE: this.comprobante_elegido,            
                METODO_PAGO: this.metodo_pago_elegido,
                DESCRIPCION_METODO_PAGO: this.nombre_metodo_pago,
                REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido,
                USO_CFDI_RECEPTOR: this.cfdi_elegido,
                CLAVE_MONEDA: this.moneda_elegida,
                COMPROBANTE: this.comprobante_elegido,
                TIPO_PAGO: this.tipo_pago_elegido
            };
            this.data_facturacion["ID_TICKET"] = this.id_ticket;
            this.data_facturacion["ID_CLIENTE"] = this.cliente_seleccionado;
            
            const response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/facturacion/crear_factura/', this.data_facturacion);                
            
            if(response.data.response === "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                setTimeout(() => {
                    Swal.close();
                }, 1000);
                appModalDescargarArchivo.timbres = response.data.data.data;
                
                desbloquear_elemento($("#contenido-wizard"));
                
                global_esconder_modal('vue-modal-wizard');
                appModalTicket.solicitud_factura = false;
                global_mostrar_modal('descargar_archivo_factura');
            }
            else
            {
                desbloquear_elemento($("#contenido-wizard"));
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }

        },
                    
    },
});

appModalDescargarArchivo = new Vue({
    el: '#descargar_archivo_factura',
    vuetify: new Vuetify(),
    data: {
        timbres: {},
        
    },
    mounted: async function(){
        //accion cuando se minimiza el modal
        $('#descargar_archivo_factura').on('hidden.bs.modal', function (e) {
            global_mostrar_modal('vue-modal-imprimir-ticket');
        });
    },
    methods: {
        descargar_xml: async function()
        {            
            const blob = new Blob([this.timbres.xml], { type: 'application/xml' });

            // Crear un enlace de descarga
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.timbres.uuid + '.xml';
            
            document.body.appendChild(enlace);
            enlace.click();
            
            document.body.removeChild(enlace);
        },

        descargar_pdf: async function()
        {
            appModalGenerarFactura.sellos_certificacion = {};
            
            // Construcción de codigo qr para sat
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            
            appModalGenerarFactura.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.certificado_sat + "||";
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = this.timbres.uuid;
            appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            appModalGenerarFactura.sellos_certificacion["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            appModalGenerarFactura.sellos_certificacion["SELLO_SAT"] = this.sello_digital_sat;                
            appModalGenerarFactura.sellos_certificacion["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            appModalGenerarFactura.sellos_certificacion["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            appModalGenerarFactura.sellos_certificacion["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;

            
            let docDefinition = global_crear_factura_electronica(appModalGenerarFactura.logo_empresa, appModalGenerarFactura.nombre_empresa, appModalGenerarFactura.informacion_fiscal_emisor_receptor_pdf, appModalGenerarFactura.informacion_concepto, appModalGenerarFactura.sellos_certificacion, codigo_qr_data);                                    
            const pdfDocument = pdfMake.createPdf(docDefinition);
    
            pdfDocument.download(this.timbres.uuid + '.pdf');            
                
        },
        
    }
});
