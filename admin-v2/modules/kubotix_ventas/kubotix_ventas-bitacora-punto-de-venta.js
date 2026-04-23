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

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}
var appSearch = new Vue({
    el: '#vue-search',
    data: {
        num_ventas: 0,
        lista_clientes: {},
        cliente_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_proveedores: {},
        proveedor_elegido: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[],

        CNT_GRL_PERMISO_FACTURACION: false,
        STATUS_EMISOR: false,

    },
    mounted: function () {
        this.get_lista_clientes();
        this.get_lista_almacenes();
        this.get_lista_proveedores();
    },
    methods: {
        get_lista_clientes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/all_clientes/');
            this.lista_clientes = response.data.data;            
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        descargar_archivo_detalle_categoria: async function()
        {
            appContent.exportar_excel_detalle_categoria();
        },

        descargar_archivo_detalle: async function()
        {
            appContent.exportar_excel_detalle();
        },

        descargar_archivo_reporte: async function()
        {
            appContent.exportar_excel_reporte();
        },

        decargar_archivos: async function()
        {
            appContent.exportar_excel_detalle();
            appContent.exportar_excel_reporte();
            appContent.exportar_excel_detalle_categoria();
        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_tickets();

            desbloquear_elemento('body');
        },
    }
});


var appContent= new Vue({
    el: '#vue-content',
    vuetify: new Vuetify(),
    data: {
        lista_ordenes: [],
        detalles: [],
        orden_elegida: null,

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,

        pagina_actual: 1,
        cantidad_registros_elegida: 25,
        cantidad_total_registros: 0,

        //Exportar a excel
        colum_excel: [10, 40, 20, 40, 20, 15, 15, 20, 40, 25, 20, 15, 25,25,20],
        colum_excel_reporte: [10, 40, 20, 30, 20, 20, 20, 20],
        colum_excel_categoria: [],
        ventas_excel: [],
        reporte_ventas_excel: [],
        ocultar_cliente: false,
        ocultar_almacen: false,
        ocultar_proveedor: false,
        ocultar_fecha: false,

        reporte_ventas_categoria_excel: [],
        categorias: [],

        // Permiso facturacion
        CNT_GRL_PERMISO_FACTURACION: false,
        STATUS_EMISOR: false,

        ticket: "",
        info_ticket: [],
        VNT_POS_LEYENDA_PIE_TICKET: null,
        GRL_LOGO_DOCUMENTOS: null,
        GRL_NOMBRE_EMPRESA: null,
    },        
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        
        bloquear_elemento('body', '#000000', 0.2, "primary", "Cargando...");
        await this.get_total_resultados();
        await this.filtrar_tickets(); 
        await this.get_permiso_facturacion();
        await appModalGenerarFactura.get_emisor();
        this.get_configuracion_general();
        desbloquear_elemento('body');
    },
    methods: {
        global_numero_a_moneda_mxn: function(_numero)
        {
            return global_numero_a_moneda_mxn(_numero);
        },
        get_permiso_facturacion: async function()
        {            
            let response_facturacion = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/facturacion/permisos_facturacion/');            

            if(response_facturacion.data.response == "success")
            {
                this.CNT_GRL_PERMISO_FACTURACION = response_facturacion.data.data.CNT_GRL_PERMISO_FACTURACION?? false;
                appSearch.CNT_GRL_PERMISO_FACTURACION = this.CNT_GRL_PERMISO_FACTURACION;                                
            }
            else
            {
                this.CNT_GRL_PERMISO_FACTURACION = false;
                appSearch.CNT_GRL_PERMISO_FACTURACION = this.CNT_GRL_PERMISO_FACTURACION;               
                global_crear_swalfire_sin_accion(response_facturacion.data.title, response_facturacion.data.message, response_facturacion.data.response, "Confirmar");
            }                     
        },
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/bitacora/punto_venta/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&solo_contar=true');
            this.cantidad_total_registros = parseInt(response.data.NUM_ORDENES);
            appSearch.num_ventas = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;            
        },

        filtrar_tickets: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/punto_venta/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&proveedor=${appSearch.proveedor_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ordenes = response.data.data;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        
        get_detalles: async function (id){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/bitacora/detalles_punto_venta/?id='+id);
            this.detalles = response.data.data;      
            $("#modal-detalles").modal("show");
        },

        cancelar: async function (_id)
        {
            let th = this;

            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas cancelar este ticket?", "Esta acción no se puede deshacer", "warning", "Si, deseo cancelarlo",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Procesando');
                    try 
                    {
                        let response =  await axios.put(GLOBAL_APISERVER + '/private/kubotix/ventas/bitacora/cancelar_ticket/?id='+_id);
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
                        
                    } 
                    finally
                    {
                        await th.filtrar_tickets();
                        desbloquear_elemento('body');  
                    }
                }
            );
            
        },
        
        cerrarModal: async function (){
            $("#modal-detalles").modal('hide');
        },
        ocultar_columnas_excel: async function()
        {
            this.ocultar_cliente = appSearch.cliente_elegido ? true : false;
            this.ocultar_almacen = appSearch.almacen_elegido ? true : false;
            this.ocultar_proveedor = appSearch.proveedor_elegido ? true : false;
            this.ocultar_fecha = appSearch.fecha_inicial || appSearch.fecha_final ? true : false;
        },
        exportar_excel_reporte: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.ocultar_columnas_excel();
            //establecer el nombre del archivo
            let nombre_archivo_2 = "";

            if(this.ocultar_cliente || this.ocultar_almacen || this.ocultar_proveedor || this.ocultar_fecha)
            {
                nombre_archivo_2 = "Ventas generales [";

                if(this.ocultar_cliente)
                {
                    const cliente = document.getElementById("selectCliente");
                    let cliente_elegido = cliente.options[cliente.selectedIndex].text;
                    nombre_archivo_2 += cliente_elegido;
                }
                if(this.ocultar_almacen)
                {
                    const almacen = document.getElementById("selectAlmacen");
                    let almacen_elegido = almacen.options[almacen.selectedIndex].text;
                    nombre_archivo_2 += (this.ocultar_cliente ? ", " + almacen_elegido : almacen_elegido);
                }
                if(this.ocultar_proveedor)
                {
                    const proveedor = document.getElementById("selectProveedor");
                    let proveedor_elegido = proveedor.options[proveedor.selectedIndex].text;
                    nombre_archivo_2 += (this.ocultar_cliente || this.ocultar_almacen ? ", " + proveedor_elegido : proveedor_elegido);
                }
                if(this.ocultar_fecha)
                {
                    nombre_archivo_2 += (this.ocultar_cliente || this.ocultar_almacen || this.ocultar_proveedor) ? (", "+appSearch.fecha_inicial+" al "+appSearch.fecha_final) : (appSearch.fecha_inicial+" al "+appSearch.fecha_final);
                }
                nombre_archivo_2 += "]";
            }
            else
            {
                nombre_archivo_2 = "Ventas generales";
            }
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_2 += `_${dia}-${mes}-${anio}`;


            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/punto_venta/?cliente=${appSearch.cliente_elegido}&almacen=${appSearch.almacen_elegido}&proveedor=${appSearch.proveedor_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${null}&registros_pagina=${null}`);
            this.reporte_ventas_excel = response.data.data;
            if(this.reporte_ventas_excel.length == 0)
            {
                Swal.fire({
                    title: "¡No se encontraron datos!",
                    html: "No hay datos para exportar <br> <strong>Contacte a su administrador o soporte</strong>",
                    icon: "warning",
                    comfirmButtonText: "OK"
                })
                return;
            }
            else{
                toastr.success("En breve se descargará el excel del reporte de ventas generales");
                this.$nextTick(() => {
                let tabla_reporte = document.getElementById("tabla-reporte-punto-venta");
                // Exportar la segunda tabla en la segunda hoja
                TableToExcel.convert(tabla_reporte, {
                    name: nombre_archivo_2 + ".xlsx",
                    sheet: {
                        name: 'Ventas generales',
                    },
                });
                })
            }
            desbloquear_elemento('body');
        },
        exportar_excel_detalle: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.ocultar_columnas_excel();
            //establecer el nombre del archivo
            let nombre_archivo_1 = "";
            
            if(this.ocultar_cliente || this.ocultar_almacen || this.ocultar_proveedor || this.ocultar_fecha)
            {
                nombre_archivo_1 = "Ventas detalladas [";

                if(this.ocultar_cliente)
                {
                    const cliente = document.getElementById("selectCliente");
                    let cliente_elegido = cliente.options[cliente.selectedIndex].text;
                    nombre_archivo_1 += cliente_elegido;
                }
                if(this.ocultar_almacen)
                {
                    const almacen = document.getElementById("selectAlmacen");
                    let almacen_elegido = almacen.options[almacen.selectedIndex].text;
                    nombre_archivo_1 += (this.ocultar_cliente ? ", " + almacen_elegido : almacen_elegido);
                }
                if(this.ocultar_proveedor)
                {
                    const proveedor = document.getElementById("selectProveedor");
                    let proveedor_elegido = proveedor.options[proveedor.selectedIndex].text;
                    nombre_archivo_1 += (this.ocultar_cliente || this.ocultar_almacen ? ", " + proveedor_elegido : proveedor_elegido);
                }
                if(this.ocultar_fecha)
                {
                    nombre_archivo_1 += (this.ocultar_cliente || this.ocultar_almacen || this.ocultar_proveedor) ? (", "+appSearch.fecha_inicial+" al "+appSearch.fecha_final) : (appSearch.fecha_inicial+" al "+appSearch.fecha_final);
                }
                nombre_archivo_1 += "]";
            }
            else
            {
                nombre_archivo_1 = "Ventas detalladas";
            }
            
            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo_1 += `_${dia}-${mes}-${anio}`;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/excel/punto_venta/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            if(response.data.response == "success")
            {
                toastr.success("En breve se descargará el excel del reporte de ventas detalladas");
                this.ventas_excel = response.data.data;
                this.$nextTick(() => {
                    // Obtener las tablas HTML
                    let tabla_detalle = document.getElementById("tabla-punto-venta");
        
                    // Exportar la primera tabla en la primera hoja
                    TableToExcel.convert(tabla_detalle, {
                        name: nombre_archivo_1 + ".xlsx",
                        sheet: {
                            name: 'Ventas detalladas',
                        },
                    });
                    
                })
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    comfirmButtonText: "OK"
                });
            }
            desbloquear_elemento('body');
        },        
        exportar_excel_detalle_categoria:async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            await this.ocultar_columnas_excel();
            let nombre_archivo_3 = "";
            if(appSearch.cliente_elegido || appSearch.almacen_elegido || appSearch.proveedor_elegido || this.ocultar_fecha)
            {
                nombre_archivo_3 = "Ventas categorias [";
                if(this.ocultar_cliente)
                {
                    const cliente = document.getElementById("selectCliente");
                    let cliente_elegido = cliente.options[cliente.selectedIndex].text;
                    nombre_archivo_3 += cliente_elegido;
                }
                if(this.ocultar_almacen)
                {
                    const almacen = document.getElementById("selectAlmacen");
                    let almacen_elegido = almacen.options[almacen.selectedIndex].text;
                    nombre_archivo_3 += (this.ocultar_cliente ? ", " + almacen_elegido : almacen_elegido);
                }
                if(this.ocultar_proveedor)
                {
                    const proveedor = document.getElementById("selectProveedor");
                    let proveedor_elegido = proveedor.options[proveedor.selectedIndex].text;
                    nombre_archivo_3 += (this.ocultar_cliente || this.ocultar_almacen ? ", " + proveedor_elegido : proveedor_elegido);
                }
                if(this.ocultar_fecha)
                {
                    nombre_archivo_3 += (this.ocultar_cliente || this.ocultar_almacen || this.ocultar_proveedor) ? (", "+appSearch.fecha_inicial+" al "+appSearch.fecha_final) : (appSearch.fecha_inicial+" al "+appSearch.fecha_final);
                }
                nombre_archivo_3 += "]";
            }
            else
            {
                nombre_archivo_3 = "Ventas categorias";
            }

            const fecha_actual = new Date();
            const dia = fecha_actual.getDate().toString().padStart(2, '0');
            const mes = (fecha_actual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fecha_actual.getFullYear().toString().slice(-2);
            nombre_archivo_3 += `_${dia}-${mes}-${anio}`;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/excel/reporte_categoria/?cliente=' + appSearch.cliente_elegido + '&almacen=' + appSearch.almacen_elegido + '&proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            if(response.data.response == "success")
            {
                toastr.success("En breve se descargará el excel del reporte de ventas por categoria");
                this.reporte_ventas_categoria_excel = response.data.data;
                if (typeof this.reporte_ventas_categoria_excel === 'object' && this.reporte_ventas_categoria_excel !== null) {
                    this.reporte_ventas_categoria_excel = Object.values(this.reporte_ventas_categoria_excel);
                }
                let todas_las_categorias = this.reporte_ventas_categoria_excel.map(objeto => objeto.CATEGORIAS).flat();
                this.categorias = Array.from(new Set(todas_las_categorias));
                //por cada categoria, agregar el tamaño de la columna
                this.colum_excel_categoria = [];
                for (let i = 0; i < 2; i++) {
                    this.colum_excel_categoria.push(...this.categorias.map(categoria => 25));
                }
                this.colum_excel_categoria.unshift(10, 20, 20);
                this.colum_excel_categoria.push(20);
                this.$nextTick(() => {
                    let tabla_detalle_categoria = document.getElementById("tabla-reporte-categoria-punto-venta");
                    TableToExcel.convert(tabla_detalle_categoria, 
                        {
                            name: nombre_archivo_3 + ".xlsx",
                            sheet: 
                                {
                                    name: 'Ventas categorias',
                                },
                        }
                    );
                })
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
            desbloquear_elemento('body');
        },
        productos_por_categoria(_info, _categoria)
        {
            const productos = _info.PRODUCTOS.filter(producto => producto.CATEGORIA  === _categoria);
            return productos.map(producto => producto.PRODUCTO).join(', ');
        },
        total_por_categoria(_info, _categoria) 
        {
            return _info.TOTAL_POR_CATEGORIA && _info.TOTAL_POR_CATEGORIA[_categoria] ? _info.TOTAL_POR_CATEGORIA[_categoria].toFixed(2) : '0.00';
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_tickets();
            desbloquear_elemento(document.body);
        },

        mover_pagina: async function(_p){
            bloquear_elemento(document.body, '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_tickets();
            desbloquear_elemento(document.body);
        },

        get_configuracion_general: async function() //Para modificar cualquier cosa mínima relacionada a este método o las variables de vue, consulta su funcionamiento con tu líder
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/ventas/punto_de_venta/all_variables/`);
            if(response.data.response == "success")
            {
                let CONFIGURACION = response.data.data;
                this.VNT_POS_LEYENDA_PIE_TICKET = CONFIGURACION.VNT_POS_LEYENDA_PIE_TICKET??null;
            }
            else
            {
                return toastr.error("Error inesperado");
            }

            response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/general/documentos/all_variables/`);
            
            if(!response.data.data || !response.data.data.GRL_NOMBRE_EMPRESA || !response.data.data.GRL_LOGO_DOCUMENTOS)
            {
                return toastr.error("Error inesperado");
            }
            else
            {
                this.GRL_NOMBRE_EMPRESA =  response.data.data.GRL_NOMBRE_EMPRESA?? null;
                this.GRL_LOGO_DOCUMENTOS =  response.data.data.GRL_LOGO_DOCUMENTOS?? null;
            }
        },

        show_ticket: async function (id){
            let response_ticket = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/descarga_ticket/?id=${id}`);
            if (response_ticket.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                this.info_ticket = response_ticket.data.data;

                let th = this;
            let ticket_general = this.info_ticket.datos_generales;
            let productos_ticket = this.info_ticket.lista_productos;
            let impuestos_ticket = this.info_ticket.IMPUESTOS;
        
            let ticket = `
                    <div class="reporte" id="ticket">
                        <div class="" style="max-width: 400px;">
                            <center>
                                <div class="" style="text-align: -webkit-center; margin-top:0;">
                                    ${
                                        this.GRL_LOGO_DOCUMENTOS != null && this.GRL_LOGO_DOCUMENTOS != 'false'? 
                                            `
                                                <center>
                                                    <img src="` + GLOBAL_REPOSERVER +`/kubotix/logos_documentos/` + this.GRL_LOGO_DOCUMENTOS + `" style="max-height: 180px; max-width:300px;  width: auto; ">
                                                </center>`
                                        : ''
                                    }
                                    <p style="margin: 1px 0;"><h2 style="font-size: 22px;">${this.GRL_NOMBRE_EMPRESA}</h2></p>
                                    <p style="margin: 1px 0; font-size: 16px;">Sucursal ${ticket_general.SUCURSAL}</p>
                                    <p style="margin: 1px 0; font-size: 16px;">${ticket_general.DIRECCION_SUCURSAL}</p>
                                    <p style="margin: 2px 0;">
                                        <span style="float: left; font-size: 15px;">No. Ticket: ${ticket_general.NO_RECIBO}</span>
                                        <span style="float: center; font-size: 15px;">${ticket_general.HORA}</span>
                                        <span style="float: right; font-size: 15px; padding-right:3px;">${ticket_general.FECHA}</span>
                                    </p>
                                    ${ticket_general.UUID_SYNC ? `<p style="margin: 0; font-size: 15px; text-align: left; clear: both;">${ticket_general.UUID_SYNC}</p>` : ''}
                                </div>
                            </center>
                            `;
                            ticket += `
                                <table class="" style="border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; max-width: 400px;font-size: 14px">
                                    <tr style="text-align:center; vertical-align:top;">
                                        <th width="5%"> # </th>
                                        <th width="45%">Producto</th>
                                        <th width="10%" >Cant.</th>
                                        <th width="20%">C/U</th>
                                        <th width="20%" style="text-align:right; padding-right:3px;">Importe</th>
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
                                        <td style="text-align:center;">${producto.CANTIDAD}</td>
                                        <td style="text-align:center;">$ ${producto.PRECIO_UNITARIO}</td>
                                        <td style="text-align:right; padding-right: 3px;"> 
                                            $ ${(producto.CANTIDAD * producto.PRECIO_UNITARIO).toFixed(2)}<br>
                                            <span> ${producto.MONTO_DESCUENTO !== '0.00' ? `- $ ${producto.MONTO_DESCUENTO}` : ''}</span>
                                        </td>
                                    </tr>
                                `;
                            });
                            ticket += `
                                </table>   
            
                                <div class="info_subtotal" style="max-width: 400px; font-size: 15px; text-align: right; ">
                                    <div class="col-12" style="margin-right: 1px; ">
                                        <b>Subtotal:</b> ${(ticket_general.SUBTOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}`;

                            if(impuestos_ticket.length > 0)
                            {
                                ticket += `
                                            <div class="info_subtotal" style="max-width: 400px; font-size: 15px; text-align: right; 1px; border-top: solid 1.5px #ABABAB;">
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
                                        <div class="info_subtotal" style="max-width: 400px; font-size: 15px; text-align: right; border-top: solid 1.5px #ABABAB;">
                                            ${ticket_general.MONTO_DESCUENTO !== '0.00' ? `- Descuento: ${ticket_general.MONTO_DESCUENTO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                            ${ticket_general.MONTO_PROPINA !== '0.00' ? `+ Propina: ${ticket_general.MONTO_PROPINA.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                            ${ticket_general.TOTAL_IMPUESTOS !== '0.00' ? `+ Total impuestos: ${ticket_general.TOTAL_IMPUESTOS.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                            <b>Total:</b> ${(parseFloat(ticket_general.TOTAL) + parseFloat(ticket_general.MONTO_PROPINA)).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                                        </div> 
                                    </div>
                                    <div class="col-12" style="margin-right: 1px; border-top: solid 1.5px #ABABAB;">
                                        ${
                                            ticket_general.TIPO_PAGO === 'EFECTIVO' ? 
                                                    `${ticket_general.TIPO_PAGO}: ${(parseFloat(ticket_general.TOTAL) + parseFloat(ticket_general.MONTO_PROPINA)).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                                                    <br>` 
                                                :
                                                        `Método de pago:  ${ticket_general.TIPO_PAGO}<br>`
                                        }
                                    </div>
                                </div>
                            <div style="text-align:center;">
                                <br>
                                <svg id="barcode"></svg>
                                <p style="font-size:15px">
                                    TSK: ${ticket_general.NO_RECIBO}
                                    ${ticket_general.UUID_SYNC ? `<span style="display:block;">${ticket_general.UUID_SYNC}</span>` : ''}
                                </p>
                                ${app.VNT_POS_LEYENDA_PIE_TICKET??''}
                                <br>
                                <h3>¡GRACIAS POR SU COMPRA!</h3>
                            </div>
                        </div>
                    </div>
                `;
                this.ticket = ticket;
    
                $("#modal-ticket").modal("show");

                this.$nextTick(() => {
                    JsBarcode(`#barcode`, ticket_general.NO_RECIBO, {
                        format: "CODE128",
                        displayValue: false,
                        height: 70,
                        width: 3,
                    });
                });

            }
            else {
                //mostrar el sweet alert del error 
                Swal.fire({
                    title: response_ticket.data.title,
                    html: response_ticket.data.message,
                    icon: response_ticket.data.response,
                    buttonsStyling: false,
                    confirmButtonText: "Ok",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-light-primary"
                    }
                });
                return;
            }   

            
        },

        imprimir_ticket: async function () {
            await $('#ticket').printThis({
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                printDelay: 1000,
            });
        },

        generar_factura: async function(_id_venta,_id_cliente)
        {
            await appModalGenerarFactura.resetWizard();
            await appModalGenerarFactura.get_datos_factura(_id_venta,_id_cliente);            
            
        },

        datos_fiscales: async function(_id_venta, _index)
        {
            appModalDatosFiscalesFaltantes.limpiar();
            appModalDatosFiscalesFaltantes.id_ticket = _id_venta;
            appModalDatosFiscalesFaltantes.index = _index;
            await appModalDatosFiscalesFaltantes.get_productos();
            global_mostrar_modal('vue-modal-datos-fiscales-faltantes');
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
            let id_ticket = appContent.info_ticket.datos_generales.NO_RECIBO;
            try 
            {
                let response_ticket = await axios.post(GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/envio_ticket/?id=${id_ticket}&email=${this.email}`);
                if(response_ticket.data.response == 'success')
                {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Envío de Ticket exitoso.",
                        icon: "success",
                        confirmButtonText: "Aceptar"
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
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form');
            await this.initWizard(); 
            await this.initValidation();
        },

        resetWizard: function () 
        {
            let th = this;
            if(this._wizard)
            {
                th._wizard.goTo(1);
                
                for(let validator of th._validations)
                {
                    validator.resetForm();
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
                appContent.STATUS_EMISOR = true;
                appSearch.STATUS_EMISOR = true;
            }
            else
            {
                this.info_emisor = {};
                appContent.STATUS_EMISOR = false;
                appSearch.STATUS_EMISOR = false;
                if(appContent.CNT_GRL_PERMISO_FACTURACION)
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
                // Primero cargamos la lista de formas de pago (esperamos que termine)
                await this.get_tipo_pago(response.data.data.PRODUCTOS.FORMA_PAGO);
                // Ahora buscamos en la lista_tipo_pago la clave que corresponde a la forma de pago del ticket
                const forma_pago_texto = response.data.data.PRODUCTOS.FORMA_PAGO.toUpperCase();

                let clave_encontrada = null;
                for (const item of this.lista_tipo_pago) 
                {
                    if (item.DESCRIPCION.toUpperCase() === forma_pago_texto) 
                    {
                        clave_encontrada = item.CLAVE;
                        break;
                    }
                }
                // Si es efectivo, puedes forzar a 01 (o ya debería estar en la lista)
                if (forma_pago_texto === "EFECTIVO") {
                    clave_encontrada = "01";
                }
                this.tipo_pago_elegido = clave_encontrada;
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
                global_mostrar_modal('descargar_archivo_factura');
                appContent.filtrar_tickets();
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

            
            appModalGenerarFactura.sellos_certificacion["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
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

var appModalDatosFiscalesFaltantes = new Vue({
    el: "#vue-modal-datos-fiscales-faltantes",
    vuetify: new Vuetify(),
    data: 
    {
        // Configuración de pasos del wizard //
        step_actual: 1,

        // Header wizard //
        index: null,
        id_ticket: null,

        // WIZARD #1 //
        productos_sin_fiscales: [],

        //WIZARD #2 //
        productos_sin_impuestos: [],

        //Catálogos y configuraciones sistema
        settings: {},
        todos_objeto_impuesto: [],
        todos_unidad_producto: [],
        todos_tipo_factor: [],
        todos_impuestos: [],
        todos_valores_tasas: [],

        todos_producto_servicio: [],
        // busqueda_producto_servicio: "",
        menu_abierto: false,
        id_producto_servicio: "",

        // Variables para producto servicio
        clave_producto_servicio: "",
        list_claves_producto_servicio: [],
        form_fiscales: true,
        form_impuestos: true,

        clave_producto_servicio_general: "",
        clave_unidad_producto_general: "",
        clave_objeto_impuesto_general: "",

        clave_impuesto_general: "",
        clave_tipo_factor_general: "",
        clave_valor_impuesto_general: "",
    },
    mounted: async function () 
    {
        this.get_all_objeto_impuesto();
        this.get_all_unidad_producto();
        this.get_default_settings();
        this.get_all_tipo_factor();
        this.get_all_valores_tasas();
        await this.get_producto_servicio();
        await this.show_impuestos();
    },
    methods: 
    {
        get_all_objeto_impuesto: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/objeto_impuesto/`);
            this.todos_objeto_impuesto = response.data.data;
        },

        get_all_unidad_producto: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/inventario/fiscal/unidad_producto/`);
            this.todos_unidad_producto = response.data.data;
        },

        get_all_tipo_factor: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_tipo_factor/');
            this.todos_tipo_factor = response.data.data;
        },

        get_all_valores_tasas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/fiscal/get_catalogo_tasa_cuota/?filtro_impuesto=IVA');
            this.todos_valores_tasas = response.data.data;
        },

        get_default_settings: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/configuracion/all_variables/');
            this.settings = response.data.data;
        },

        set_step_wizard: function(_number_step)
        {
            if(_number_step == 2)
            {
                if(this.productos_sin_fiscales.length > 0)
                {
                    let es_valido_fiscales = this.$refs.formfiscales.validate();
                    if(!es_valido_fiscales)
                    {
                        global_crear_swalfire_sin_accion("Validación de datos fiscales", "Por favor, completa los datos fiscales antes de continuar.", "warning", "Confirmar");
                        this.step_actual = 1;
                        return;
                    }
                }
            }
            this.step_actual = _number_step;
        },

        /////////////////////////
        // Métodos - WIZARD #1 //
        /////////////////////////
        

        get_productos: async function (_id_cotizacion){
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/pos/ticket/productos/datos_facturacion_faltantes/?id_ticket=${this.id_ticket}/`);

            if(response.data.response == "success")
            {
                this.productos_sin_fiscales = response.data.data?response.data.data.PRODUCTOS_SIN_DATOS_FISCALES??[] : [];
                this.productos_sin_impuestos = response.data.data?response.data.data.PRODUCTOS_SIN_IMPUESTOS??[] : [];
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },

        llenar_todos_fiscales: function ()
        {
            if(this.productos_sin_fiscales.length > 0)
            {
                this.productos_sin_fiscales.forEach((producto) => {
                    if(producto.FISCALES == "EMPTY")
                    {
                        producto.ID_PRODUCTO_SERVICIO = this.clave_producto_servicio_general ? this.clave_producto_servicio_general : producto.ID_PRODUCTO_SERVICIO;
                        producto.ID_UNIDAD_MEDIDA = this.clave_unidad_producto_general ? this.clave_unidad_producto_general : producto.ID_UNIDAD_MEDIDA;
                        producto.ID_OBJETO_IMPUESTO = this.clave_objeto_impuesto_general ? this.clave_objeto_impuesto_general : producto.ID_OBJETO_IMPUESTO;
                    }
                });
            }
        },

        llenar_todos_impuestos: function ()
        {
            if(this.productos_sin_impuestos.length > 0)
            {
                this.productos_sin_impuestos.forEach((producto) => {
                    if(producto.FISCALES == "EMPTY")
                    {
                        producto.CLAVE_IMPUESTO = this.clave_impuesto_general ? this.clave_impuesto_general : producto.CLAVE_IMPUESTO;
                        producto.TIPO_FACTOR = this.clave_tipo_factor_general ? this.clave_tipo_factor_general : producto.TIPO_FACTOR;

                        if(producto.TIPO_FACTOR === 'Exento')
                            producto.VALOR_ASIGNADO_IMPUESTO = this.todos_valores_tasas.find(tasa => tasa.VALOR_MAXIMO == "0.000000");
                        else
                            producto.VALOR_ASIGNADO_IMPUESTO = this.clave_valor_impuesto_general ? this.clave_valor_impuesto_general : producto.VALOR_ASIGNADO_IMPUESTO;
                    }
                });
            }
        },        /////////////////////////
        // Métodos - WIZARD #2 //
        /////////////////////////
        
        selectAllText(event) {
            event.target.select();
        },

        get_producto_servicio: async function ()
        {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/fiscal/producto_servicio/');
                this.list_claves_producto_servicio = response.data.data;
        },

        show_impuestos: async function()
        {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/kubotix/ventas/fiscal/get_impuestos/`);
            if(response.data.response == "success")
            {
                this.todos_impuestos = response.data.data;
            }
            else
            {
                this.todos_impuestos = [];
            }
        },
        
        actualizar_tipo_factor(index) 
        {
            let producto = this.productos_sin_impuestos[index];

            if (producto.TIPO_FACTOR === 'Exento') 
                producto.VALOR_ASIGNADO_IMPUESTO = this.todos_valores_tasas.find(tasa => tasa.VALOR_MAXIMO == "0.000000");
            else
                producto.VALOR_ASIGNADO_IMPUESTO = null;
        },


        ///////////////////////////////////////
        // Método para guardar la cotización //
        ///////////////////////////////////////

        guardar: async function ()
        {
            bloquear_elemento("#vue-modal-datos-fiscales-faltantes", '#000000', 0.1, 'primary', 'Guardando datos fiscales faltantes');

            if(this.productos_sin_impuestos || this.productos_sin_impuestos.length > 0)
            {
                const es_valido_impuesto = this.$refs.formimpuesto.validate();
    
                if (!es_valido_impuesto)
                {
                    global_crear_swalfire_sin_accion("Validación de impuestos", "Por favor, completa los datos de impuestos antes de continuar en el paso 2.", "warning", "Confirmar");
                    return;
                }
            }

            let data = {
                ID_TICKET: this.id_ticket,
                PRODUCTOS_SIN_FISCALES: this.productos_sin_fiscales,
                PRODUCTOS_SIN_IMPUESTOS: this.productos_sin_impuestos,
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/fiscal/guardar_productos_fiscales/', data);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            desbloquear_elemento("#vue-modal-datos-fiscales-faltantes");
            if(response.data.response == "success")
            {
                setTimeout(() => {
                    Swal.close();
                }, 1000);

                await appContent.filtrar_tickets();
                this.limpiar();
                global_esconder_modal('vue-modal-datos-fiscales-faltantes');

            }
        },

        limpiar: function()
        {

            this.productos_sin_fiscales = [];
            this.productos_sin_impuestos = [];
            this.step_actual = 1;
            this.index = null;
            this.id_ticket = null;
            this.clave_producto_servicio = "";
            this.form_fiscales = true;
            this.form_impuestos = true;
            this.$refs.formfiscales.resetValidation();
            this.$refs.formimpuesto.resetValidation();

            this.clave_producto_servicio_general = "";
            this.clave_unidad_producto_general = "";
            this.clave_objeto_impuesto_general = "";
            this.clave_impuesto_general = "";
            this.clave_tipo_factor_general = "";
            this.clave_valor_impuesto_general = "";
        }
    },
});