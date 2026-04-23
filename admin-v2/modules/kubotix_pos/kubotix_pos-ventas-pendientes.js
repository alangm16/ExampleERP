axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

function inicializar_dexie()
{
    if(typeof Dexie === 'undefined')
    {
        setTimeout(inicializar_dexie, 100);
        return;
    }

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

    window.posDexie = posDexie;
    inicializar_vue();
}

function inicializar_vue()
{
    var posDexie = window.posDexie;
    var appSearch;
    var app;
    var appModal;

    appSearch = new Vue({
        el: '#vue-search',
        data: {
            total_ventas_pendientes: 0,
            total_ventas_filtradas: 0,
            sincronizando: false,
            fecha_inicial: null,
            fecha_final: null,
            tipo_pago: '',
        },
        mounted: function () {
        },
        watch: {
            'app.total_ventas_pendientes': function(newVal){
                if(app)
                {
                    this.total_ventas_pendientes = app.total_ventas_pendientes;
                }
            },
            'app.total_ventas_filtradas': function(newVal){
                if(app)
                {
                    this.total_ventas_filtradas = app.total_ventas_filtradas;
                }
            },
            'app.fecha_inicial': function(newVal){
                if(app)
                {
                    this.fecha_inicial = app.fecha_inicial;
                }
            },
            'app.fecha_final': function(newVal){
                if(app)
                {
                    this.fecha_final = app.fecha_final;
                }
            },
            'app.tipo_pago': function(newVal){
                if(app)
                {
                    this.tipo_pago = app.tipo_pago;
                }
            },
        },
        methods: {
            actualizar_ventas: function(){
                if(app)
                {
                    app.cargar_ventas_pendientes();
                }
            },
            sincronizar_todas: function(){
                if(app)
                {
                    app.sincronizar_manual();
                }
            },
            aplicar_filtros: function(){
                if(app)
                {
                    app.fecha_inicial = this.fecha_inicial;
                    app.fecha_final = this.fecha_final;
                    app.tipo_pago = this.tipo_pago;
                    app.aplicar_filtros();
                }
            },
            limpiar_filtros: function(){
                this.fecha_inicial = null;
                this.fecha_final = null;
                this.tipo_pago = '';
                if(app)
                {
                    app.fecha_inicial = null;
                    app.fecha_final = null;
                    app.tipo_pago = '';
                    app.limpiar_filtros();
                }
            },
            exportar_excel: function(){
                if(app)
                {
                    app.exportar_excel();
                }
            },
        },
        watch: {
            'app.sincronizando': function(newVal){
                if(app)
                {
                    this.sincronizando = app.sincronizando;
                }
            },
            'app.total_ventas_pendientes': function(newVal){
                if(app)
                {
                    this.total_ventas_pendientes = app.total_ventas_pendientes;
                }
            }
        }
    });

    app = new Vue({
    el: '#vue-content',
    data: {
        ventas_pendientes: [],
        ventas_pendientes_todas: [],
        total_ventas_pendientes: 0,
        total_ventas_filtradas: 0,
        sincronizando: false,
        estado_conexion: navigator.onLine,
        fecha_inicial: null,
        fecha_final: null,
        tipo_pago: '',
        venta_seleccionada: {
            id: null,
            ID_ALMACEN: null,
            FECHA: null,
            ENDPOINT: null,
            UUID_SYNC: null,
            PAYLOAD: {
                PRODUCTOS: []
            }
        },
        db: null,
    },
    mounted: async function(){
        try
        {
            var db = window.posDexie;
            if(!db)
            {
                toastr.error('Base de datos no inicializada. Recarga la página.');
                return;
            }
            await db.open();
            this.db = db;
            this.verificar_conexion();
            await this.cargar_ventas_pendientes();
            window.addEventListener('online', this.verificar_conexion);
            window.addEventListener('offline', this.verificar_conexion);
        }
        catch(error)
        {
            toastr.error('Error al inicializar base de datos: ' + error.message);
        }
    },
    beforeDestroy: function(){
        window.removeEventListener('online', this.verificar_conexion);
        window.removeEventListener('offline', this.verificar_conexion);
    },
    methods: {
        verificar_conexion: function(){
            this.estado_conexion = navigator.onLine;
        },

        cargar_ventas_pendientes: async function(){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            try
            {
                if(!this.db)
                {
                    var db = window.posDexie;
                    if(!db)
                    {
                        toastr.error('Base de datos no inicializada. Recarga la página.');
                        return;
                    }
                    await db.open();
                    this.db = db;
                }
                let ventas = await this.db.ventas_pendientes.orderBy('FECHA').reverse().toArray();
                this.ventas_pendientes_todas = ventas;
                this.total_ventas_pendientes = ventas.length;
                this.aplicar_filtros();
                if(appSearch)
                {
                    appSearch.total_ventas_pendientes = ventas.length;
                    appSearch.total_ventas_filtradas = this.total_ventas_filtradas;
                }
            }
            catch(error)
            {
                toastr.error('Error al cargar ventas pendientes: ' + error.message);
            }
            finally
            {
                desbloquear_elemento('body');
            }
        },

        aplicar_filtros: function(){
            let ventas = this.ventas_pendientes_todas;
            if(this.fecha_inicial || this.fecha_final || this.tipo_pago)
            {
                ventas = ventas.filter(venta => {
                    if(this.fecha_inicial || this.fecha_final)
                    {
                        if(!venta.FECHA)
                            return false;
                        let fecha_venta = new Date(venta.FECHA);
                        let fecha_venta_dia = fecha_venta.getDate();
                        let fecha_venta_mes = fecha_venta.getMonth();
                        let fecha_venta_anio = fecha_venta.getFullYear();
                        if(this.fecha_inicial)
                        {
                            let fecha_inicial_parts = this.fecha_inicial.split('-');
                            let fecha_inicial_anio = parseInt(fecha_inicial_parts[0]);
                            let fecha_inicial_mes = parseInt(fecha_inicial_parts[1]) - 1;
                            let fecha_inicial_dia = parseInt(fecha_inicial_parts[2]);
                            let fecha_venta_timestamp = new Date(fecha_venta_anio, fecha_venta_mes, fecha_venta_dia).getTime();
                            let fecha_inicial_timestamp = new Date(fecha_inicial_anio, fecha_inicial_mes, fecha_inicial_dia).getTime();
                            if(fecha_venta_timestamp < fecha_inicial_timestamp)
                                return false;
                        }
                        if(this.fecha_final)
                        {
                            let fecha_final_parts = this.fecha_final.split('-');
                            let fecha_final_anio = parseInt(fecha_final_parts[0]);
                            let fecha_final_mes = parseInt(fecha_final_parts[1]) - 1;
                            let fecha_final_dia = parseInt(fecha_final_parts[2]);
                            let fecha_venta_timestamp = new Date(fecha_venta_anio, fecha_venta_mes, fecha_venta_dia).getTime();
                            let fecha_final_timestamp = new Date(fecha_final_anio, fecha_final_mes, fecha_final_dia).getTime();
                            if(fecha_venta_timestamp > fecha_final_timestamp)
                                return false;
                        }
                    }
                    if(this.tipo_pago)
                    {
                        if(!venta.PAYLOAD)
                            return false;
                        let payload = venta.PAYLOAD;
                        if(typeof payload === 'string')
                        {
                            try
                            {
                                payload = JSON.parse(payload);
                            }
                            catch(e)
                            {
                                return false;
                            }
                        }
                        if(!payload.TIPO_PAGO || payload.TIPO_PAGO !== this.tipo_pago)
                            return false;
                    }
                    return true;
                });
            }
            this.ventas_pendientes = ventas;
            this.total_ventas_filtradas = ventas.length;
            if(appSearch)
            {
                appSearch.total_ventas_filtradas = ventas.length;
            }
        },

        limpiar_filtros: function(){
            this.fecha_inicial = null;
            this.fecha_final = null;
            this.tipo_pago = '';
            this.aplicar_filtros();
        },

        obtener_productos_venta: function(venta){
            if(!venta || !venta.PAYLOAD)
                return [];
            let payload = venta.PAYLOAD;
            if(typeof payload === 'string')
            {
                try
                {
                    payload = JSON.parse(payload);
                }
                catch(e)
                {
                    return [];
                }
            }
            return payload.PRODUCTOS || [];
        },

        obtener_tipo_pago: function(payload){
            if(!payload)
                return 'N/A';
            if(typeof payload === 'string')
            {
                try
                {
                    payload = JSON.parse(payload);
                }
                catch(e)
                {
                    return 'N/A';
                }
            }
            return payload.TIPO_PAGO || 'N/A';
        },

        obtener_recibido: function(payload){
            if(!payload)
                return 0;
            if(typeof payload === 'string')
            {
                try
                {
                    payload = JSON.parse(payload);
                }
                catch(e)
                {
                    return 0;
                }
            }
            return payload.RECIBIDO || 0;
        },

        exportar_excel: function(){
            if(this.ventas_pendientes.length === 0)
            {
                toastr.warning('No hay ventas para exportar');
                return;
            }
            toastr.success('En breve se descargará el Excel de ventas pendientes');
            this.$nextTick(() => {
                let tabla = document.getElementById('tabla-exportar-excel');
                if(!tabla)
                {
                    toastr.error('Error al generar el Excel');
                    return;
                }
                const fecha_actual = new Date();
                const dia = fecha_actual.getDate().toString().padStart(2, '0');
                const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
                const anio = fecha_actual.getFullYear().toString().slice(-2);
                let nombre_archivo = 'Ventas_pendientes';
                if(this.fecha_inicial || this.fecha_final)
                {
                    nombre_archivo += '_';
                    if(this.fecha_inicial)
                        nombre_archivo += this.fecha_inicial;
                    if(this.fecha_final)
                        nombre_archivo += '_' + this.fecha_final;
                }
                nombre_archivo += `_${dia}-${mes}-${anio}`;
                TableToExcel.convert(tabla, {
                    name: nombre_archivo + '.xlsx',
                    sheet: {
                        name: 'Ventas pendientes'
                    }
                });
            });
        },

        obtener_cantidad_productos: function(payload){
            if(!payload || !payload.PRODUCTOS || !Array.isArray(payload.PRODUCTOS))
                return 0;
            return payload.PRODUCTOS.length;
        },

        obtener_subtotal: function(payload){
            if(!payload || !payload.PRODUCTOS || !Array.isArray(payload.PRODUCTOS))
                return '0.00';
            let subtotal = 0;
            for(let producto of payload.PRODUCTOS)
            {
                let precio = parseFloat(producto.PRECIO_VENTA || producto.PRECIO_DESCUENTO || 0);
                let cantidad = parseFloat(producto.CANTIDAD || 0);
                subtotal += precio * cantidad;
            }
            return subtotal.toFixed(2);
        },

        obtener_descuento: function(payload){
            if(!payload || !payload.PRODUCTOS || !Array.isArray(payload.PRODUCTOS))
                return '0.00';
            let subtotal = 0;
            for(let producto of payload.PRODUCTOS)
            {
                let precio = parseFloat(producto.PRECIO_VENTA || 0);
                let cantidad = parseFloat(producto.CANTIDAD || 0);
                subtotal += precio * cantidad;
            }
            let descuento = 0;
            if(payload.PORCENTAJE_DESCUENTO && parseFloat(payload.PORCENTAJE_DESCUENTO) > 0)
            {
                descuento = subtotal * (parseFloat(payload.PORCENTAJE_DESCUENTO) / 100);
            }
            if(payload.MONTO_DESCUENTO_MANUAL && parseFloat(payload.MONTO_DESCUENTO_MANUAL) > 0)
            {
                descuento += parseFloat(payload.MONTO_DESCUENTO_MANUAL);
            }
            if(payload.DESCUENTO && payload.DESCUENTO.APLICADO)
            {
                if(payload.DESCUENTO.TIPO === 'porcentaje')
                {
                    descuento = subtotal * (parseFloat(payload.DESCUENTO.PORCENTAJE) / 100);
                }
                else if(payload.DESCUENTO.TIPO === 'cantidad')
                {
                    descuento = parseFloat(payload.DESCUENTO.CANTIDAD);
                }
            }
            return descuento.toFixed(2);
        },

        obtener_total_venta: function(payload){
            if(!payload || !payload.PRODUCTOS || !Array.isArray(payload.PRODUCTOS))
                return '0.00';
            let subtotal = 0;
            for(let producto of payload.PRODUCTOS)
            {
                let precio = parseFloat(producto.PRECIO_VENTA || 0);
                let cantidad = parseFloat(producto.CANTIDAD || 0);
                subtotal += precio * cantidad;
            }
            let descuento = 0;
            if(payload.PORCENTAJE_DESCUENTO && parseFloat(payload.PORCENTAJE_DESCUENTO) > 0)
            {
                descuento = subtotal * (parseFloat(payload.PORCENTAJE_DESCUENTO) / 100);
            }
            if(payload.MONTO_DESCUENTO_MANUAL && parseFloat(payload.MONTO_DESCUENTO_MANUAL) > 0)
            {
                descuento += parseFloat(payload.MONTO_DESCUENTO_MANUAL);
            }
            if(payload.DESCUENTO && payload.DESCUENTO.APLICADO)
            {
                if(payload.DESCUENTO.TIPO === 'porcentaje')
                {
                    descuento = subtotal * (parseFloat(payload.DESCUENTO.PORCENTAJE) / 100);
                }
                else if(payload.DESCUENTO.TIPO === 'cantidad')
                {
                    descuento = parseFloat(payload.DESCUENTO.CANTIDAD);
                }
            }
            let total = Math.max(subtotal - descuento, 0);
            return total.toFixed(2);
        },

        formatear_fecha: function(fecha){
            if(!fecha)
                return 'N/A';
            const fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleString('es-MX', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        },

        ver_detalles: function(venta){
            let venta_copia = JSON.parse(JSON.stringify(venta));
            if(venta_copia.PAYLOAD && typeof venta_copia.PAYLOAD === 'string')
            {
                try
                {
                    venta_copia.PAYLOAD = JSON.parse(venta_copia.PAYLOAD);
                }
                catch(e)
                {
                }
            }
            this.venta_seleccionada = {
                id: venta_copia.id,
                ID_ALMACEN: venta_copia.ID_ALMACEN,
                FECHA: venta_copia.FECHA,
                ENDPOINT: venta_copia.ENDPOINT,
                UUID_SYNC: venta_copia.UUID_SYNC,
                PAYLOAD: venta_copia.PAYLOAD || { PRODUCTOS: [] }
            };
            this.$nextTick(() => {
                setTimeout(() => {
                    $('#vue-modal-detalles').modal('show');
                }, 100);
            });
        },

        sincronizar_venta: async function(venta){
            if(!navigator.onLine)
            {
                toastr.warning('No hay conexión a internet. No se puede sincronizar.');
                return;
            }
            bloquear_elemento('body', '#000000', 0.2, null, null);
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
                    
                    toastr.success('Venta sincronizada correctamente');
                    await this.cargar_ventas_pendientes();
                }
                else
                {
                    toastr.error('Error al sincronizar: ' + (response.data.message || 'Error desconocido'));
                }
            }
            catch(error)
            {
                if(error.response && error.response.data)
                    toastr.error('Error al sincronizar venta: ' + (error.response.data.message || 'Error desconocido'));
                else
                    toastr.error('Error al sincronizar venta: ' + (error.message || 'Error de conexión'));
            }
            finally
            {
                desbloquear_elemento('body');
            }
        },

        sincronizar_manual: async function(){
            if(!navigator.onLine)
            {
                toastr.warning('No hay conexión a internet. No se puede sincronizar.');
                return;
            }
            if(this.ventas_pendientes.length === 0)
            {
                toastr.info('No hay ventas pendientes para sincronizar');
                return;
            }
            this.sincronizando = true;
            bloquear_elemento('body', '#000000', 0.2, null, null);
            let sincronizadas = 0;
            let errores = 0;
            for(let venta of this.ventas_pendientes)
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
                        
                        sincronizadas++;
                    }
                    else
                    {
                        errores++;
                    }
                }
                catch(error)
                {
                    errores++;
                }
            }
            this.sincronizando = false;
            desbloquear_elemento('body');
            if(sincronizadas > 0)
                toastr.success(`${sincronizadas} venta(s) sincronizada(s) correctamente`);
            if(errores > 0)
                toastr.warning(`${errores} venta(s) no se pudieron sincronizar`);
            await this.cargar_ventas_pendientes();
        },

        eliminar_venta: async function(venta){
            Swal.fire({
                title: '¿Estás seguro?',
                html: 'Esta acción eliminará permanentemente la venta pendiente. Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed)
                {
                    try
                    {
                        await this.db.ventas_pendientes.delete(venta.id);
                        toastr.success('Venta eliminada correctamente');
                        await this.cargar_ventas_pendientes();
                    }
                    catch(error)
                    {
                        toastr.error('Error al eliminar venta: ' + error.message);
                    }
                }
            });
        },

        generar_uuid_sync: function(){
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                var r = Math.random() * 16 | 0;
                var v = c == 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        },
    }
});

    window.app = app;
    window.appSearch = appSearch;
}

if(document.readyState === 'loading')
{
    document.addEventListener('DOMContentLoaded', inicializar_dexie);
}
else
{
    inicializar_dexie();
}

