axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",

        id_orden: 0,
        detalle_carga: 0,
    },
    mounted: function () {
        this.id_orden = parseInt(global_id_orden);
    },
    methods: {
        modal_orden_compra: async function () {
            await appModalOrdenCompra.get_productos(this.id_orden);
            
        },
        descargar_excel: async function () {
            app.exportar_orden_compras();
        },
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        id_orden: 6,
        orden: [],
        detalles: [],

        filtro: null,

        total_de_registros: 0,
        total_de_paginas: 1,

        cantidad_registros_elegida: 10,

        pagina_actual: 1,

        //Exportar a excel
        colum_excel: [10, 40, 20, 20, 20, 50, 50],
        compras_excel: [],
    },
    mounted: function () {
        this.$nextTick(function () {
            this.id_orden = parseInt(global_id_orden);
            this.get_orden();
            this.get_all_detalles(1);
            this.get_total_resultados();
        });

        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_orden: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/orden_by_id/?id=' + this.id_orden);

            this.desbloquear_elemento('body');

            if (response.data.response == "success") {
                this.orden = response.data.data;
                appSearch.detalle_carga = this.orden.DETALLE_CARGADO;
            } 
            else {
                Swal.fire({
                    title: "¡No se ha podido obtener la orden!",
                    html: response.data.data.MENSAJE,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        history.back();
                    }
                });
            }
        },

        get_total_resultados: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}&filtro=${this.filtro}`);

            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;

            this.desbloquear_elemento('body');
        },

        get_all_detalles: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.detalles = response.data.data;

            this.desbloquear_elemento('body');
        },

        filtrar_detalles: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);

            let response;

            if (this.filtro != null && this.filtro != 0) {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&filtro=${this.filtro}`);
            }
            else {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            }

            this.detalles = response.data.data;

            this.desbloquear_elemento('body');
        },

        establecer_filtro: async function (filtro) {
            this.filtro = filtro;
            this.get_total_resultados();
            await this.filtrar_detalles();
            this.ir_inicio();
        },

        mover_pagina: async function (pagina) {
            this.pagina_actual = pagina;
            await this.filtrar_detalles();
        },

        ir_inicio: async function () {
            this.pagina_actual = 1;
        },

        exportar_orden_compras: async function () {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            nombre_archivo = "Orden de Compra-" + this.orden.CODIGO_INTERNO;

            const fechaActual = new Date();
            const dia = fechaActual.getDate().toString().padStart(2, '0');
            const mes = (fechaActual.getMonth() + 1).toString().padStart(2, '0');
            const anio = fechaActual.getFullYear().toString().slice(-2);
            nombre_archivo += `_${dia}-${mes}-${anio}`;

            let response;
            if (this.filtro != null && this.filtro != 0) {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}&filtro=${this.filtro}`);
            } else {
                response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalles_by_id/?id=${this.id_orden}`);
            }

            if(response.data.response == "success")
            {
                toastr.success("En breve se descargará el excel de la orden de compra");
                this.compras_excel = response.data.data;
                this.$nextTick(() => {
                    // Obtener las tablas HTML
                    let tabla_detalle = document.getElementById("tabla-orden-compra");
        
                    // Exportar la primera tabla en la primera hoja
                    TableToExcel.convert(tabla_detalle, {
                        name: nombre_archivo + ".xlsx",
                        sheet: {
                            name: "Orden de Compra"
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
                })
            }
            desbloquear_elemento('body');
        },
        
        bloquear_elemento: function (_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
        {
            let block_options = {};

            if (_overlayColor)
                block_options.overlayColor = _overlayColor;
            if (_opacity)
                block_options.opacity = _opacity;
            if (_state)
                block_options.state = _state;
            if (_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function (_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },

        modal_orden_devolucion_individual: async function (item) {
            appModalOrdenDevolucionIndividual.productos = item;
            await appModalOrdenDevolucionIndividual.get_orden_detallada();
        }
    }
});

var appModalOrdenCompra = new Vue({
    el: "#vue-modal-imprimir-orden-compra",
    data: {
        reporte: "",
        orden_compra: [],
        proveedor: [],
        productos: [],
        autoriza: [],

        CONFIGURACION: {}
    },
    mounted: async function () {
        await this.get_configuracion();
    },

    methods: {
        get_configuracion: async function()
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/compras/documento_orden_compra/all_variables/`);
            if(response.data.response == "success")
            {
                this.CONFIGURACION = response.data.data
            }
            else if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "./?view=kubotix_compras-ordenes-entrada-mercancia";
                        window.history.pushState(null, null, "./");
                    }
                });
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },
        get_productos: async function (id) {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalle_orden_compra/?id=${id}`);
            if(response.data.response == "success"){
                this.orden_compra = response.data.orden[0];
            this.proveedor = response.data.proveedor[0];
            this.productos = response.data.producto;
            await this.mostrar_orden_compra();
            } else if(response.data.response == "error"){
                let problemas ="";
                if (response.data.data.CODIGO == "INT-001") problemas = "!Problemas al realizar la consulta!";
                else if (response.data.data.CODIGO == "INT-002") problemas = "!No existe la orden de compra!";
                else if (response.data.data.CODIGO == "INT-003") problemas = "!Problemas al consultar al proveedor!";
                else if (response.data.data.CODIGO == "INT-004") problemas = "!Problema al consultar los productos!";
                Swal.fire({
                    title: "!Salir de la pagina!",
                    html: problemas+ "<br> <strong>CODIGO:</strong> "+response.data.data.CODIGO+"<br> <strong>MENSAJE:</strong> "+response.data.data.MENSAJE,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
        },
        convertirNumeroALetras: function (n) {
            //***** CONFIGURACIÓN ****
            // UDS - Pesos MX - Pesos colombianos etc. determina la etiqueta de la moneda
            const moneda = "Pesos"; 
            // puedes usar "con" o "y" Chiquipesos - centavos etc.
            const cents  = ["con", "Centavos"]; 
            // 1 = Todo minúsculas, 2 = Todo Mayúsculas, 3 = Title case moneda Mayúscula, 
            // 4 = Todo minúculas y moneda Mayúscula, 0 = Camel Case 
            const format = 2
            
            // Variables
            const temp = [moneda , 'Mil', 'Millones', 'Mil'];		
            const tem = Number.parseFloat(n).toFixed(2).split('.');
            const x = Number.parseInt(tem[0]);
            const y = Number.parseInt(tem[1]);
            let salidaEntero = [];
            let salidaCentavos = ''
            
            const centenas = (num) =>{
                const centena = Math.floor(num / 100);
                const decena = num - (Math.floor(centena * 100));				
                // console.log("centena:",centena,"decena", decena);
                switch(centena){
                    case 0: return '' + decenas(decena);
                    case 1: 
                        if (decena === 0){
                            return 'Cien';					
                        } else{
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
        
            const decenas = (num) =>{
                let decena = Math.floor(num /10);
                let unidad = num - (decena * 10);
                // console.log("decenas:",decena,"unidades:", unidad);
                switch(decena) {
                    case 0: return '' + unidades(unidad);
                    case 1: 
                        switch(unidad){
                            case 0: return 'Diez' 
                            case 1: return 'Once' 
                            case 2: return 'Doce' 
                            case 3: return 'Trece' 
                            case 4: return 'Catorce' 
                            case 5: return 'Quince'
                            default: return "Dieci" + unidades(unidad);
                        }
                    case 2: 
                        switch(unidad){
                            case 0: return 'Veinte';
                            default: return 'Veinti' + unidades(unidad);
                        }
                    case 3: return (unidad>0) ? `Treinta y ${unidades(unidad)}`:'Treinta';
                    case 4: return (unidad>0) ? `Cuarenta y ${unidades(unidad)}`:'Cuarenta';
                    case 5: return (unidad>0) ? `Cincuenta y ${unidades(unidad)}`:'Cincuenta';
                    case 6: return (unidad>0) ? `Sesenta y ${unidades(unidad)}`:'Sesenta';
                    case 7: return (unidad>0) ? `Setenta y ${unidades(unidad)}`:'Setenta';
                    case 8: return (unidad>0) ? `Ochenta y ${unidades(unidad)}`:'Ochenta';
                    case 9: return (unidad>0) ? `Noventa y ${unidades(unidad)}`:'Noventa';
                }
        
            }
        
            const unidades = (num) =>{
                // console.log("unidades:",num);
                switch(num) {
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
        
            const separadorMiles = (num) =>{
                const exp = /(\d)(?=(\d{3})+(?!\d))/g;
                const rep = '$1,';
                let arr = num.toString().split('.');
                arr[0] = arr[0].replace(exp,rep);
                // return arr[1] ? arr.join('.'): arr[0];			
                return arr[0];			
            }
            
            const procesadorEnteros = (num) =>{
                let separado = separadorMiles(num).split(',')				
                // console.log(separadorMiles(num));
                separado.reverse().forEach((el, index) =>{
                    // console.log(el);
                    // console.log(centenas(Number.parseInt(el)));
                    // console.log(temp[index])
                    if (el == 1 && temp[index] === "Millones"){
                        salidaEntero.push("Millón")
                    } else if (el == '000' && temp[index] === "Mil"){
                        // no hace nada
                    } else {
                        salidaEntero.push(temp[index])
                    } 				
                    salidaEntero.push(centenas(Number.parseInt(el)))
                })
                // console.log(salidaEntero);
            }
        
            const procesadorDecimales = (num) =>{	
                const centavos = centenas(Number.parseInt(num));
                if (centavos.length > 0 ){
                    // console.log("centavos:",centavos);
                    salidaCentavos = ` ${cents[0]} ${centavos} ${cents[1]}`;
                }				
            }
        
            const salida = () =>{
                const stringSalida = (salidaEntero.reverse().join(' ') + salidaCentavos).replace(/\s+/g, ' ');
                switch(format){					
                    case 1: return stringSalida.toLowerCase();
                    case 2: return stringSalida.toUpperCase();
                    case 3: return stringSalida.charAt(0).toUpperCase() + stringSalida.substring(1).toLowerCase().replace(moneda.toLocaleLowerCase(),moneda.toUpperCase());;
                    case 4: return stringSalida.toLowerCase().replace(moneda.toLocaleLowerCase(),moneda.toUpperCase());
                    // case 4: return stringSalida.toLowerCase().replace(/\b(\w)/g, s => s.toUpperCase());
                    default: return stringSalida;
                }
            }
            
            procesadorEnteros(x)
            procesadorDecimales(y)
            return salida()
        },
        mostrar_orden_compra: async function () {
            let th = this;
            let reporte =  `
            <style>
                ${this.get_estilo_remision()}
            </style>
            <div class="reporte">
                <div class="contenedor">
                    <div class="encab_orden">
                        <div class="encab_orden_colum">
                            <div class="encab_orden_contenido1">
                                <h2 class="encab_orden_titulo">ORDEN DE COMPRA <span>${this.orden_compra.CODIGO_INTERNO}</span></h2>
                            </div>
                        </div>
                        <div class="encab_orden_colum">
                            <div class="encab_orden_contenido2">
                                <h2 class="encab_orden_empresa">
                                    ${this.orden_compra.NEGOCIO}
                                </h2>
                            </div>
                        </div>
                    </div>

                    <table class="tbl_info">
                        <tr>
                            <td>Autorizó:</td>
                            <td>${this.orden_compra.AUTORIZO}</td>
                            <td>Recibió:</td>
                            <td>${this.orden_compra.RECIBIO}</td>
                        </tr>
                        <tr>
                            <td>Solicitud:</td>
                            <td>${this.orden_compra.FECHA_SOLICITUD == null ? 'Sin programar' : this.orden_compra.FECHA_SOLICITUD}</td>
                            <td>Recepción:</td>
                            <td>${this.orden_compra.FECHA_RECIBIDO == null ? 'Sin programar' : this.orden_compra.FECHA_RECIBIDO}</td>
                        </tr>
                    </table>
                    <h3 class="title_proverdor">PROVEEDOR</h3>
                    <table class="tbl_proveedor">
                        <tr>
                            <td >Editorial:</td>
                            <td >${this.proveedor.NOMBRE}</td>
                            <td >Dirección:</td>
                            <td >${this.proveedor.DIRECCION}</td>
                        </tr>
                        <tr>
                            <td >Contacto:</td>
                            <td >${this.proveedor.TITULAR}</td>
                            <td >Telefono:</td>
                            <td>${this.proveedor.TELEFONO_1 == null ? this.proveedor.TELEFONO_2 : this.proveedor.TELEFONO_1}</td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td >${this.proveedor.EMAIL}</td>
                        </tr>
                    </table>`;

                    let num_libros = 0, num_ejemplares = 0, subtotal_general = 0, descuento_general = 0, total_general = 0;
                    num_libros = this.productos.length;

                    this.productos.forEach(producto => {
                        if(app.orden.ESTADO == "RECIBIDA" || app.orden.ESTADO == "COMPLETADA")
                            num_ejemplares += parseFloat(producto.CANTIDAD_RECIBIDA);
                        else
                            num_ejemplares += parseFloat(producto.CANTIDAD_SOLICITADA);
                    });

                    reporte += `
                        <table class="tbl_info_productos">
                                <tr>
                                    <th>${this.CONFIGURACION.CMP_ODC_TITULO_TOTAL_PRODUCTOS}</th>
                                    <th>${this.CONFIGURACION.CMP_ODC_TITULO_TOTAL_UNIDADES}</th>
                                </tr>
                                <tr>
                                    <td>${num_libros}</td>
                                    <td>${num_ejemplares}</td>
                                </tr>
                        </table>
                        <table class="tbl_productos">
                            <tr>
                                <th colspan="2">${this.CONFIGURACION.CMP_ODC_TITULO_COL_PRODUCTOS}</th>
                                <th>${this.CONFIGURACION.CMP_ODC_TITULO_COL_CANTIDAD}</th>
                                <th>${this.CONFIGURACION.CMP_ODC_TITULO_COL_PRECIO}</th>
                                <th>${this.CONFIGURACION.CMP_ODC_TITULO_COL_SUBTOTAL}</th>
                                <th>${this.CONFIGURACION.CMP_ODC_TITULO_COL_DESCUENTO}</th>
                                <th>${this.CONFIGURACION.CMP_ODC_TITULO_COL_TOTAL}</th>
                            </tr>`;

                        this.productos
                            .filter(producto => {
                                const estadosValidos = ["CONFIRMADA", "RECIBIDA", "COMPLETADA"];
                                return !estadosValidos.includes(app.orden.ESTADO) || producto.CANTIDAD_RECIBIDA > 0;
                            })
                            .forEach((producto, index) => {
                                index++;
                                let descuento = 0, subtotal = 0, total = 0;

                                if (parseFloat(producto.COSTO_INDIVIDUAL) < parseFloat(producto.PRECIO_VENTA_PUBLICO)) {
                                    descuento = (1 - parseFloat(producto.COSTO_INDIVIDUAL) / parseFloat(producto.PRECIO_VENTA_PUBLICO)) * 100;
                                } else {
                                    descuento = 0;
                                }

                                if (app.orden.ESTADO === "RECIBIDA" || app.orden.ESTADO === "COMPLETADA") {
                                    subtotal = producto.CANTIDAD_RECIBIDA * producto.PRECIO_VENTA_PUBLICO;
                                } else {
                                    subtotal = producto.CANTIDAD_SOLICITADA * producto.PRECIO_VENTA_PUBLICO;
                                }

                                total = subtotal - (subtotal * (descuento / 100));
                                descuento_general += subtotal * (descuento / 100);
                                subtotal_general += subtotal;
                                total_general += total;

                                let cantidad_producto = (app.orden.ESTADO === "RECIBIDA" || app.orden.ESTADO === "COMPLETADA") 
                                    ? producto.CANTIDAD_RECIBIDA 
                                    : producto.CANTIDAD_SOLICITADA;

                                reporte += `
                                    <tr>
                                        <td>${index}</td>
                                        <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                        <td>${cantidad_producto}</td>
                                        <td>${producto.PRECIO_VENTA_PUBLICO.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                        <td>${subtotal.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                        <td>${descuento.toFixed(2)}%</td>
                                        <td>${total.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                    </tr>`;
                            });

                    reporte += `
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
                                                    ${this.convertirNumeroALetras(total_general.toFixed(2))}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Comentarios</th>
                                            </tr>
                                            <tr>
                                                <td>
                                                    ${this.orden_compra.COMENTARIOS}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="info_subtotal_colum">
                                        <Table class="tbl_subtotal">
                                            <tr>
                                                <td>Subtotal:</td>
                                                <td>${subtotal_general.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                            </tr>
                                            <tr>
                                                <td>- Descuento:</td>
                                                <td>${descuento_general.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                            </tr>
                                            <tr>
                                                <td>Total:</td>
                                                <td>${total_general.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
                                            </tr>
                                        </Table>
                                    </div>
                            
                                </div> <br><br>
                                <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta orden de compra, contactar a: <span>${this.CONFIGURACION.CMP_CORREO_CONTACTO?? this.orden_compra.NEGOCIO}</span></p>
                            </div>
            </div>`;

            this.reporte = reporte;
        
            $("#vue-modal-imprimir-orden-compra").modal("show");
        },

        imprimir: async function () {
            await  $('#reporte').printThis({
                        importCSS: true,
                        importStyle: false,
                        style: '@page { size: Letter  portrait; }',
                        printDelay: 1000, 
                    });
        },

        get_estilo_remision: function() 
        {
            return `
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
                width: 21.59cm;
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
                margin-bottom: 5px;
            }
            .encab_orden_empresa_direccion{
                font-size: 13px;
                margin-right: 5%;
                width: 80%;
                margin-bottom: 10%;
                text-align: end;
                color: #7e7e7e;
                opacity: 0;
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
        }
    }
});

var appModalOrdenDevolucionIndividual = new Vue({
    el: "#vue-modal-imprimir-devolucion-individual",
    data: {
        orden: "",
        orden_devolucion:[],
        cliente: [],
        proveedor: [],
        productos: [],

        CONFIGURACION: {}
    },
    mounted: async function () {
       await this.get_configuracion();
    },
    methods: {
        get_configuracion: async function()
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/ventas/documento_orden_venta/all_variables/`);
            if(response.data.response == "success")
            {
                this.CONFIGURACION = response.data.data
            }
            else if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "./?view=kubotix_ventas-ordenes-salida-mercancia";
                        window.history.pushState(null, null, "./");
                    }
                });
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },

        get_orden_detallada: async function ()
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/detalle_orden_compra/?id=${appSearch.id_orden}`);
            if(response.data.response == "success")
            {
                this.orden_devolucion = response.data.orden[0];
                this.proveedor = response.data.proveedor[0];

                await this.mostrar_orden_devolucion();
            }
            else if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
            else
            {
                return toastr.error("Error inesperado");
            }
        },
        
        mostrar_orden_devolucion: async function () {
            let th = this;
            let orden =  `
            <style>
                ${this.get_estilo_remision()}
            </style>
                <div class="reporte">
                    <div class="contenedor">
                        <div class="encab_orden">
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido1">
                                    <h2 class="encab_orden_titulo">
                                        DEVOLUCIÓN DE VENTA <span>${this.productos[0].FOLIO_DEVOLUCION}</span>
                                        <span style="font-size: 16px; color: #000;">DE LA ORDÉN: ${this.orden_devolucion.CODIGO_INTERNO}</span>
                                    </h2>
                                </div>
                            </div>
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido2">
                                    <!-- <h2 class="encab_orden_empresa">
                                        ${this.orden_devolucion.NEGOCIO}
                                    </h2>
                                    <p>${this.orden_devolucion.DIRECCION_ALMACEN}</p> -->
                                </div>
                            </div>
                        </div>

                        <h3 class="title_proverdor">PROVEEDOR</h3>
                        <table class="tbl_proveedor">
                            <tr>
                                <td>Cliente:</td>
                                <td>${this.proveedor.NOMBRE}</td>
                                <td>Dirección:</td>
                                <td>${this.proveedor.DIRECCION}</td>
                            </tr>
                            <tr>
                                <td>Email:</td>
                                <td>${this.proveedor.EMAIL}</td>
                                <td>Teléfono:</td>
                                <td>${this.proveedor.TELEFONO_1 == null ? this.proveedor.TELEFONO_2 : this.proveedor.TELEFONO_1}</td>
                            </tr>
                        </table>
                        
                        <h3 class="title_proverdor">PRODUCTOS</h3>`;
                        let num_productos = 0, cantidad_devuelta_total = 0, cantidad_por_devolver_total = 0;
                        num_productos = this.productos.length;

                        this.productos.forEach(producto =>{
                            cantidad_devuelta_total += parseInt(producto.CANTIDAD_DEVUELTA === null ? 0 : producto.CANTIDAD_DEVUELTA);
                            cantidad_por_devolver_total += parseInt(producto.CANTIDAD_POR_DEVOLVER === null ? 0 : producto.CANTIDAD_POR_DEVOLVER);
                        });

            orden += `
                        <table class="tbl_info_productos">
                            <tr>
                                <th>No. de productos:  <span>${num_productos}</span></th>
                                <th>Unidades por devolver: <span>${cantidad_por_devolver_total}</span></th>
                                <th>Unidades devueltas: <span>${cantidad_devuelta_total}</span></th>
                            </tr>
                        </table>
                        <table class="tbl_productos">
                            <tr>
                                <th>#</th>
                                <th>Producto</th>
                                <th>Status</th>
                                <th>Devolución</th>
                                <th>Comentarios</th>
                                <th>Incidencias</th>
                                <th>Motivo</th>
                            </tr>
                        `;
                        
                        this.productos.forEach((p, i) => {
                            orden += 
                            `<tr>
                                <td>${i + 1}</td>
                                <td><p>${p.NOMBRE_PRODUCTO} <span>ISBN: ${p.SKU}</span></p></td>
                                <td>${p.STATUS}</td>
                                <td><p>Planificados: ${p.CANTIDAD_POR_DEVOLVER} <span> Devueltos: ${p.CANTIDAD_DEVUELTA == null ? '-' : p.CANTIDAD_DEVUELTA}</span></p></td>
                                <td>${p.COMENTARIOS_DEVOLUCION == null ? "-" : p.COMENTARIOS_DEVOLUCION}</td>
                                <td>${p.COMENTARIOS == null ? "-" : p.COMENTARIOS}</td>
                                <td>${p.MOTIVO}</td>
                            </tr>`;
                        })
                orden += `
                    </table>
                    <div class="contenido_pie">
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta devolución, contactar a: <span>${this.CONFIGURACION.CORREO_CONTACTO?? this.orden_devolucion.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`        

           this.orden = orden;
        
            $("#vue-modal-imprimir-devolucion-individual").modal("show");
        },

        imprimir: async function () {
            await   $('#orden_devolucion').printThis({
                        importCSS: true,
                        importStyle: true,
                        style: '@page { size: Letter  portrait; }',
                        printDelay: 1000, 
                    });
        },

        get_estilo_remision: function()
        {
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
                    margin-top: 30px;
                    padding-bottom: 5px;
                    border-bottom: #adadad 1px solid;
                }
                
                /* -----------Tabla de productos---------- */
                .tbl_productos{
                    border-collapse: collapse;
                    width: 100%;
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
                    font-size: 12px;
                    text-align: center;
                }
                .tbl_productos td:nth-child(1) {
                    width: 5%;
                    text-align: center;
                    font-size: 12px;
                    font-weight: 600;
                    color: #3699FF;
                }
                .tbl_productos td:nth-child(2), .tbl_productos p{
                    font-weight: bold;
                    width: 25%;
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
                    padding: 5px 0px;
                    text-align: center;
                }
                .tbl_productos p{
                    width: 100%;
                    margin: 0;
                    padding: 0;
                }
                .tbl_productos p span{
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
                    margin-bottom: 30px;
                }
                .tbl_info_productos th{
                    font-size: 14px;
                    width:  16.66%;
                    text-align: center;
                    font-weight: 600;
                    opacity: .6;
                }
                .tbl_info_productos span{
                    font-size: 13px;
                    color: #000;
                    width: 20%;
                    height: 10px;
                    text-align: center;
                    font-weight: bold;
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