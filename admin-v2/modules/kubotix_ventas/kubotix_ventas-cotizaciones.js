axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
        $(el).select2();

        $(el).on('change', function (_elemento) {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },
    unbind: function (el) {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_clientes: [],
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,

        busqueda: "",

        fecha_inicial: null,
        fecha_final: null,

        busqueda: "",
        total_de_resultados: "",
    },
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_lista_status();
    },
    methods: {
        get_lista_status: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/status_cotizaciones/');
            this.lista_status = response.data.data;
        },
        get_lista_clientes: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
        },

        get_lista_almacenes: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;

        },

        buscar: async function () {
            appContent.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_ordenes_salida();

            appContent.desbloquear_elemento('body');
        },

        ir_agregar_cotizacion: function () //Redirige a la vista principal y ya no permite regresar (redirige al inicio)
        {
            window.location.href = "./?view=kubotix_ventas-agregar-cotizacion";
        },
    }
});


var appContent = new Vue({
    el: '#vue-content',
    data: {
        lista_ordenes: [],
        orden_elegida: null,

        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,

        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0
    },
    mounted: function () {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        //Carga inicial de datos
        this.get_total_resultados();
        this.filtrar_ordenes_salida();
    },
    methods: {
        get_total_resultados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizaciones/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&status=' + appSearch.status_elegido + '&busqueda=' + appSearch.busqueda + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_COTIZACIONES);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_ordenes_salida: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/cotizaciones/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&status=${appSearch.status_elegido}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
        },

        rechazar_cotizacion: async function (id) {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas rechazar esta cotización?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo rechazarla"
            }).then(async function (result) {
                console.log(result);
                if (result.value)
                {
                    bloquear_elemento('body', '#000000', 0.2, 'primary', 'Rechazando cotización');

                    let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizacion/rechazar/?id_cotizacion=' + id);

                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros(); 
                    desbloquear_elemento('body');
                }
            });
        },
        ir_inicio: async function () {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function(){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ordenes_salida();
            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes_salida();
            desbloquear_elemento('body');
        },

        ver_detalle_cotizacion: function (id) {
            appModalOrdenVenta.get_cotizacion_detallada(id);
        },
        cotizacion_orden_venta: function (_id) {
            appModalCotizacionOrdenVenta.get_detalles_cotizacion_orden(_id);
            appModalCotizacionOrdenVenta.status_elegido = "CREADA"
            appModalCotizacionOrdenVenta.change_status();
        }

    }

});
var appModalCotizacionOrdenVenta = new Vue({
    el: "#vue-modal-cotizacion-orden-venta",
    data: {
        orden_venta: [],
        almacen_elegido: null,

        lista_clientes: [],        
        cliente_elegido: null,
        cliente_val: null,

        lista_status: [],
        status_selected: "",
        status_elegido: null,

        lista_tipos_cuentas: [],
        cuenta_elegida: null,

        id: '',
        codigo_interno: '',
        fecha_programada_envio: null,
        fecha_estimada_llegada: null,
        fecha_recepcion: null,
        comentarios: null,
        comentarios_rechazada: null,        
        id_orden: null,
        operacion:'insetar',
        productos: [],

        id_cotizacion:null,
        
    },
    mounted: async function () {
        this.get_lista_status();
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_lista_status: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/lista/status_ordenes/');
            this.lista_status = response.data.data;
            this.status_selected = "CREADA";
        },

        get_lista_tipos_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },

        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;
            
        },

        get_detalles_cotizacion_orden: async function (_id) { 
            this.reinicio_var_carga_cliente();                 
            this.id_cotizacion = _id;
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/detalle_cotizacion/?id=${_id}`);
            if (response.data.response == "success")
            {
                this.orden_venta = response.data.orden[0];
                this.almacen_elegido = this.orden_venta.ID_ALMACEN;

                this.lista_clientes = response.data.cliente[0];
                if(!this.lista_clientes)
                {                                       
                    await this.get_lista_clientes();                    
                }
                else
                {                    
                    this.cliente_elegido = this.lista_clientes.ID;                    
                    this.cliente_val=1;
                }
                this.productos = response.data.producto;
                this.mostrar_datos_orden();
            }
            else if (response.data.response == "error")
                {
                global_crear_swalfire_sin_accion(response.data.data.TITLE, "<br> <strong>CODIGO:</strong> " + response.data.data.CODIGO + "<br> <strong>MENSAJE:</strong> " + response.data.data.MENSAJE, 'error', 'Ok')
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },

        change_status: async function () {
            this.status_selected = this.lista_status.find(element => element.NOMBRE == this.status_elegido);
        },

        reinicio_var_carga_cliente: async function (){
            this.cliente_val = null;
            this.cliente_elegido = null;
            this.lista_clientes = [];
        },

        mostrar_datos_orden: async function () {
            $('#vue-modal-cotizacion-orden-venta').modal('show');
        },
        
        validar_parametros: function()
        {
            if (this.cliente_elegido == null)
                return toastr.warning("Debe elegir un cliente antes de guardar la orden.");
            if (this.almacen_elegido == null)
                return toastr.warning("Debe elegir un almacén antes de guardar la orden.");
            if (this.status_elegido == null)
                return toastr.warning("Debe elegir un status antes de guardar la orden, se sugiere el estatus de creada.");
            if (this.cuenta_elegida == null)
                return toastr.warning("Debe elegir una forma de pago de la cuenta antes de guardar la orden");
            if (this.fecha_programada_envio == null || this.fecha_programada_envio == '')
                return toastr.warning("Debe elegir una fecha donde se planea o se ha confirmado que se enviará antes de guardar la orden.");
        },

        guardar: async function()
        {
            if (this.validar_parametros())
                return;

            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-cotizacion-orden-venta"), '#000000', 0.5, 'primary', 'Procesando orden de venta');

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizacion/transformar_a_venta/');
            let data = {
                ID_COTIZACION:this.id_cotizacion,
                ID: this.id,
                ID_CLIENTE: this.cliente_elegido,
                ID_ALMACEN_SALIDA: this.almacen_elegido,
                CODIGO_INTERNO: this.codigo_interno,
                FECHA_PROGRAMADA_ENVIO: this.fecha_programada_envio == null || this.fecha_programada_envio == '' ? null : this.fecha_programada_envio,
                FECHA_ESTIMADA_LLEGADA: this.fecha_estimada_llegada == null || this.fecha_estimada_llegada == '' ? null : this.fecha_estimada_llegada,
                FECHA_RECEPCION: this.fecha_recepcion == null || this.fecha_recepcion == '' ? null : this.fecha_recepcion,
                STATUS: this.status_selected.ID,
                TIPO_INTENCION_PAGO: this.cuenta_elegida,
                COMENTARIOS: this.comentarios,
                COMENTARIOS_RECHAZADA: this.comentarios_rechazada,

            };

            let response = null;
            
            response = await axios.post(request_url, data);
                            

            if (response.data.response == "success")
            {
                $('#vue-modal-cotizacion-orden-venta').modal('hide');
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, 'Aceptar','?view=kubotix_ventas-ordenes-salida-mercancia');            
                appContent.cambiar_cantidad_registros(); 
                setTimeout(() => {
                    Swal.close();
                }, 2500);
            }

            desbloquear_elemento($("#vue-modal-cotizacion-orden-venta"));
            desbloquear_elemento('body');

        },               
    }
});
var appModalOrdenVenta = new Vue({
    el: "#vue-modal-imprimir-orden-venta",
    data: {
        orden: "",
        orden_venta: [],
        cliente: [],
        productos: [],

        CONFIGURACION: {}
    },
    mounted: async function () {
        await this.get_configuracion();
    },
    methods: {
        get_configuracion: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/ventas/documento_orden_venta/all_variables/`);
            if (response.data.response == "success") {
                this.CONFIGURACION = response.data.data
            }
            else if (response.data.response == "error")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-ordenes-salida-mercancia");
            }
            else {
                return toastr.error("Error inesperado");
            }
        },

        get_cotizacion_detallada: async function(_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/detalle_cotizacion/?id=${_id}`);
            if (response.data.response == "success") {
                this.orden_venta = response.data.orden[0];
                this.cliente = response.data.cliente[0];
                this.productos = response.data.producto;
                await this.mostrar_cotizacion();
            }
            else if (response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.data.TITLE, "<br> <strong>CODIGO:</strong> " + response.data.data.CODIGO + "<br> <strong>MENSAJE:</strong> " + response.data.data.MENSAJE, response.data.response, 'OK');
            }
            else {
                return toastr.error("Error inesperado");
            }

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

        mostrar_cotizacion: async function () {
            let th = this;
            let orden = `
            <style>
                ${this.get_estilo_remision()}
            </style>
                <div class="reporte">
                    <div class="contenedor">
                        <div class="encab_orden">
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido1">
                                    <h2 class="encab_orden_titulo">COTIZACIÓN <span>${this.orden_venta.FOLIO_COTIZACION}</span></h2>
                                </div>
                            </div>
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido2">
                                    <h2 class="encab_orden_empresa">
                                        ${this.orden_venta.NEGOCIO}
                                    </h2>
                                    <P>${this.orden_venta.DIRECCION_ALMACEN}</P>
                                </div>
                            </div>
                        </div>
                        <table class="tbl_info">
                            <tr>
                                <td>Usuario:</td>
                                <td >${this.orden_venta.AUTORIZO}</td>
                                <td >Almacén:</td>
                                <td >${this.orden_venta.ALMACEN}</td>
                            </tr>
                            <tr>    
                                <td>Fecha:</td>
                                <td>${this.orden_venta.FECHA_CREACION}</td>
                                <td>Status:</td>
                                <td>${this.orden_venta.STATUS}</td>
                            </tr> 
                            </tr>
                        </table>`;
            if (this.cliente)
            {
                orden += `
                            <h3 class="title_proverdor">CLIENTE</h3>
                            <table class="tbl_proveedor">
                                <tr>
                                    <td>Cliente:</td>
                                    <td>${this.cliente.NOMBRE}</td>
                                    <td>Dirección:</td>
                                    <td>${this.cliente.DIRECCION}</td>
                                </tr>
                                <tr>
                                    <td>Email:</td>
                                    <td>${this.cliente.EMAIL}</td>
                                    <td>Teléfono:</td>
                                    <td>${this.cliente.TELEFONO_1 == null ? this.cliente.TELEFONO_2 : this.cliente.TELEFONO_1}</td>
                                </tr>
                            </table>`;
            }
            let num_productos = 0, num_unidades = 0, subtotal_general = 0, descuento_general = 0, total_general = 0;

            num_productos = this.productos.length;
            this.productos.forEach(producto => {
                num_unidades += parseFloat(producto.CANTIDAD);
            });
            orden += `
                    <table class="tbl_info_productos">
                        <tr>
                            <th>${this.CONFIGURACION.TITULO_TOTAL_PRODUCTOS}</th>
                            <th>${this.CONFIGURACION.TITULO_TOTAL_UNIDADES}</th>
                        </tr>
                        <tr>
                            <td>${num_productos}</td>
                            <td>${num_unidades}</td>
                        </tr>
                    </table>
                    <table class="tbl_productos">
                        <tr>
                            <th colspan="2">${this.CONFIGURACION.TITULO_COL_PRODUCTOS}</th>
                    `;
            if(this.CONFIGURACION.VER_COL_PROVEEDOR){
                orden += `
                            <th>${this.CONFIGURACION.TITULO_COL_PROVEEDOR}</th>
                        `;
            }

            orden += `
                            <th>${this.CONFIGURACION.TITULO_COL_CANTIDAD}</th>
                            <th>${this.CONFIGURACION.TITULO_COL_PRECIO}</th>
                            <th>${this.CONFIGURACION.TITULO_COL_SUBTOTAL}</th>                            
                            <th>${this.CONFIGURACION.TITULO_COL_TOTAL}</th>
                        </tr>`;
            this.productos.forEach((producto, index) => {
                index++;
                let subtotal = 0, total = 0;
                subtotal = producto.COSTO_INDIVIDUAL * producto.CANTIDAD;
                total = subtotal;
                subtotal_general += subtotal;
                total_general += total;
                orden += `
                                <tr>
                                    <td>${index}</td>
                                    <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                    `;

                if(this.CONFIGURACION.VER_COL_PROVEEDOR){
                    orden += `
                                    <td>${producto.PROVEEDOR}</td>
                                `;
                }
                orden += `
                                    <td>${producto.CANTIDAD}</td>
                                    <td>${producto.COSTO_INDIVIDUAL.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                    <td>${subtotal.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>                                    
                                    <td>${total.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                </tr>`;
            });
            orden += `
        
                    </table>
                    <div class="contenido_pie">
                        <div class="info_subtotal">
                            <div class="info_subtotal_colum">
                            <table class="tbl_subinfo">
                            <tr>
                                <th>Importe con letra</th>
                            </tr>
                            <tr>
                                <td>
                                    ${this.convertirNumeroALetras(total_general.toFixed(2)).toUpperCase()}
                                </td>
                            </tr>
                            <tr>
                                <th>Comentarios</th>
                            </tr>
                            <tr>`;
            if(this.orden_venta.COMENTARIOS){
                orden += `
                                <td>
                                    ${this.orden_venta.COMENTARIOS}
                                </td>`;
            }
            else{
                orden += `
                                <td>
                                    - Sin Comentarios -
                                </td>`;
            }
            orden += `                                        
                        </table>
                            </div>
                            <div class="info_subtotal_colum">
                                <Table class="tbl_subtotal">
                                    <tr>
                                        <td>Subtotal:</td>
                                        <td>${subtotal_general.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                    </tr>
                                    <tr>
                                        <td>Total:</td>
                                        <td>${total_general.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                    </tr>
                                </Table>
                            </div>
                        </div> <br><br>
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta cotización, contactar a: <span>${this.CONFIGURACION.CORREO_CONTACTO ?? this.orden_venta.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`;
            this.orden = orden;

            $("#vue-modal-imprimir-orden-venta").modal("show");
        },

        imprimir: async function () {
            await $('#orden').printThis({
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                printDelay: 1000,
            });
        },

        get_estilo_remision: function () {
            return `
                /* Estilos css*/
                @page {
                    size: letter;
                }
                @media print and (color) {
                    * {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    }
                }
                
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;600;700&display=swap');
                
                body{
                    margin: 0;
                }
                
                .contenedor {
                    position: static;
                    
                        margin: auto;
                    page-break-before: always;
                    page-break-after: always;
                    page-break-inside: avoid;
                    font-family: 'Poppins', sans-serif;
                    
                }
                
                /* -----------Encabezado---------- */
                .encab_orden{
                    display: flex;
                    height: 15%;
                    width: 100%;
                }
                .encab_orden_colum{
                    display: flex;
                    flex-direction: column;
                    width: 50%;
                    height: 100%;
                }
                .encab_orden_titulo{
                    font-size: 20px;
                    font-weight: bold;
                    margin-left: 5%;
                }
                .encab_orden_titulo span{
                    display: flex;
                    flex-direction: row;
                    justify-content: space-between;
                    width: 100%;
                    margin-top: 5px;
                    font-size: 18px;
                    font-weight: bold;
                    opacity: .6;
                
                }
                .encab_orden_contenido1{
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    margin-top: 10%;
                }
                .encab_orden_contenido2{
                    display: inline-flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    align-items: end;
                    margin-top: 10%;
                }
                .encab_orden_empresa{
                    font-size: 22px;
                    margin-right: 5%;
                    font-weight: 600;
                    margin-bottom: 0;
                }
                .encab_orden_contenido2 p{
                    font-size: 13px;
                    margin-top: 5px;
                    margin-right: 5%;
                    width: 85%;
                    text-align: end;
                    color: #7e7e7e;
                    opacity: 0.7;
                }
                
                /* -----------Tabla de información---------- */
                .tbl_info,.tbl_proveedor{
                    border-collapse: collapse;
                    width: 95%;
                    margin: auto;
                    border-top: #adadad 1px solid;
                }
                .tbl_info td, .tbl_proveedor td{
                        padding: 10px;
                        font-size: 14px;
                        width:  16.66%;
                }
                .tbl_info td:nth-child(1), .tbl_proveedor td:nth-child(1){
                    width: 5%;
                    text-align: right;
                }
                .tbl_info td:nth-child(2), .tbl_proveedor td:nth-child(2){
                    width: 25%;
                    text-align: left;
                    font-weight: bold
                }
                .tbl_info td:nth-child(3), .tbl_proveedor td:nth-child(3){
                    width: 5%;
                    text-align: right;
                }
                .tbl_info td:nth-child(4), .tbl_proveedor td:nth-child(4){
                    width: 30%;
                    text-align: left;
                    font-weight: bold;
                }
                .tbl_info td:nth-child(5), .tbl_proveedor td:nth-child(5){
                    text-align: right;
                }
                .tbl_info td:nth-child(6), .tbl_proveedor td:nth-child(6){
                    text-align: left;
                    font-weight: bold;
                }
                .title_proverdor{
                    font-size: 15px;
                    font-weight: 600;
                    text-align: center;
                }
                
                /* -----------Tabla de productos---------- */
                .tbl_productos{
                    border-collapse: collapse;
                    width: 95%;
                    margin: auto;
                    margin-top: 2%;
                }
                .tbl_productos th{
                    font-size: 14px;
                    width:  16.66%;
                    text-align: left;
                    font-weight: 600;
                    border-bottom: #adadad 1px solid;
                    opacity: .6;
                    padding: 10px 0;
                }
                .tbl_productos th:nth-child(1){
                    width: 5%;
                    font-size: 15px;
                    text-align: center;
                }
                .tbl_productos td:nth-child(1) {
                    width: 5%;
                    text-align: center;
                    font-size: 12px;
                    font-weight: 600;
                    color: #3699FF;
                }
                .tbl_productos td:nth-child(2){
                    font-weight: bold;
                    width: 30%;
                }
                .tbl_productos th:nth-child(2),.tbl_productos td:nth-child(3){
                    text-align: center;
                }
                .tbl_productos th:nth-child(3),.tbl_productos td:nth-child(4){
                    width: 13%;
                    text-align: center;
                }
                .tbl_productos th:nth-child(4),.tbl_productos td:nth-child(5){
                    width: 13%;
                    text-align: center;
                }
                .tbl_productos th:nth-child(5),.tbl_productos td:nth-child(6){
                    width: 13%;
                    text-align: center;
                }
                .tbl_productos th:nth-child(6),.tbl_productos td:nth-child(6){
                    width: 13%;
                    text-align: center;
                }
                .tbl_productos th:nth-child(7),.tbl_productos td:nth-child(7){
                    width: 13%;
                    text-align: center;
                }
                .tbl_productos td:last-child{
                    text-align: center;
                    color: #3699FF;
                    font-weight: bold;
                }
                
                .tbl_productos td{
                    font-size: 13px;
                    height: 5%;
                    text-align: left;
                }
                .tbl_productos td:nth-child(2) p{
                    width: 100%;
                    margin: 0;
                    padding: 0;
                }
                .tbl_productos td:nth-child(2) p span{
                    font-size: 12px;
                    font-weight: 600;
                    opacity: .6;
                    display: block;
                    margin-bottom: 5px;
                }
                .contenido_pie{
                    page-break-inside: avoid;
                    margin-top: 5%;
                    
                }
                .tbl_info_productos{
                    border-collapse: collapse;
                    width: 95%;
                    margin: auto;
                    text-align: center;
                }
                .tbl_info_productos th{
                    font-size: 14px;
                    width:  16.66%;
                    text-align: center;
                    font-weight: 600;
                    opacity: .6;
                    border-bottom: #adadad 1px solid;
                }
                .tbl_info_productos td{
                    font-size: 13px;
                    width: 20%;
                    height: 10px;
                    text-align: center;
                    font-weight: bold;
                }
                .info_subtotal{
                    display: flex;
                    width: 95%;
                    margin: auto;
                    border-top: #adadad 1px solid;
                    margin-top: 2%;
                }
                .info_subtotal_colum{
                    display: flex;
                    flex-direction: column;
                    width: 50%;
                    height: 100%;
                    justify-content: center;
                
                }
                .tbl_subinfo{
                    border-collapse: collapse;
                    width: 100%;
                    margin: auto;
                }
                .tbl_subinfo th{
                    font-size: 14px;
                    width:  16.66%;
                    text-align: left;
                    font-weight: 600;
                    border-bottom: #adadad 1px solid;
                    opacity: .6;
                    padding: 10px 0;
                    padding-left: 5px;
                }
                .tbl_subinfo td{
                    font-size: 13px;
                    width: 20%;
                    text-align: left;
                    padding: 10px 0;
                    padding-left: 5px;
                    font-weight: bold;
                }
                .tbl_subtotal{
                    border-collapse: collapse;
                }
                .tbl_subtotal td{
                    font-size: 13px;
                    text-align: right;
                    font-weight: bold;
                    padding: 10px 0;
                }
                .tbl_subtotal td:nth-child(1){
                    text-align: right;
                    width: 50%;
                    font-weight: bold;
                    font-size: 14px;
                    opacity: .7;
                }
                .tbl_subtotal td:nth-child(2){
                    text-align: left;
                    width: 50%;
                    color: #3699FF;
                }
                /* aplicar al ultimo tr */
                .tbl_subtotal tr:last-child td{
                    padding-top: 10px;
                    font-weight: bold;
                    font-size: 18px;
                    border-top: #adadad 1px solid;
                }
                .aclaracion_pedido{
                    display: blocks;
                    width: 95%;
                    font-weight: bold;
                    font-size: 12px;
                }
                .aclaracion_pedido span{
                    color: #3699FF;
                    margin-left: 5px;
                }
                
            `;
        },
    }
});

