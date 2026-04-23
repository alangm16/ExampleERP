axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: "",
        id_orden: 0,
        detalle_cargado: 0,
    },
    mounted: function () {
        this.id_orden = parseInt(global_id_orden);
    },
    methods: {
        modal_orden_venta: async function () {
            await appModalOrdenVenta.get_orden_detallada(this.id_orden);
        },

         exportar_excel: async function(){      
            let response =  await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/detalle_orden_venta/?id=${this.id_orden}`);
            app.productos = response.data.data.producto;

            this.$nextTick(function(){
                const tabla = document.getElementById('tabla-productos');
                const nombre_archivo = `Orden_${app.orden.CODIGO_INTERNO}`;
    
                TableToExcel.convert(tabla, {
                    name: nombre_archivo + ".xlsx",
                    sheet: {
                        name: 'Detalle de Pedido'
                    }
                });
            });  
        }
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        id_orden: 0,
        orden: [],
        detalles: [],
        productos: [],

        filtro: null,

        total_excel: 0,
        descuento_excel: 0,
        
        total_de_registros: 0,
        total_de_paginas: 1,
        cantidad_registros_elegida: 10,
        pagina_actual: 1
    },
    mounted: function () {
        this.$nextTick( async function  () {
            this.id_orden = parseInt(global_id_orden);
            await this.get_orden();
            await this.get_all_detalles(1);
            await this.get_total_resultados();
        });
        
        
    },
    methods: {
        get_orden: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/orden_by_id/?id=' + this.id_orden);

            desbloquear_elemento('body');

            if (response.data.response == "success") {
                this.orden = response.data.data;
                appSearch.detalle_cargado= this.orden.DETALLE_CARGADO;
            } 
            else {
                let error = response.data;
                Swal.fire({
                    title: error.title,
                    html: error.message,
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
            bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/detalles_by_id/?id=${this.id_orden}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.total_de_registros = parseInt(response.data.data.total);
            appSearch.total_de_resultados = this.total_de_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;

            desbloquear_elemento('body');
        },

        get_all_detalles: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/detalles_by_id/?id=${this.id_orden}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            console.log(response);
            this.detalles = response.data.data.data;
            this.total_excel = response.data.data.total_obtenido;
            this.descuento_excel = response.data.data.total_descuento;
            desbloquear_elemento('body');
        },

        establecer_filtro: async function (_filtro) {
            this.filtro = _filtro;
            this.get_total_resultados();
            this.ir_inicio();
        },

        mover_pagina: async function (_pagina) {
            this.pagina_actual = _pagina;
        },

        ir_inicio: async function () {
            this.pagina_actual = 1;
        }
    }
});

var appModalOrdenVenta = new Vue({
    el: "#vue-modal-imprimir-orden-venta",
    data: {
        orden: "",
        orden_venta:[],
        cliente: [],
        productos: []
    },
    mounted: async function () {
    
    },
    methods: {
        get_orden_detallada: async function (_id)
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/detalle_orden_venta/?id=${_id}`);
            if(response.data.response == "success")
            {
                this.orden_venta = response.data.data.orden[0];
                this.cliente = response.data.data.cliente[0];
                this.productos = response.data.data.producto;
                await this.mostrar_orden_ventas();
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            else
            {
                return toastr.error("Error inesperado");
            }
            
        },

        convertirNumeroALetras: function (_n) {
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
            const tem = Number.parseFloat(_n).toFixed(2).split('.');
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

                separado.reverse().forEach((el, index) =>{
                    
                    if (el == 1 && temp[index] === "Millones"){
                        salidaEntero.push("Millón")
                    } else if (el == '000' && temp[index] === "Mil"){
                        // no hace nada
                    } else {
                        salidaEntero.push(temp[index])
                    } 				
                    salidaEntero.push(centenas(Number.parseInt(el)))
                })
            }
        
            const procesadorDecimales = (num) =>{	
                const centavos = centenas(Number.parseInt(num));
                if (centavos.length > 0 )
                {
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
                    default: return stringSalida;
                }
            }
            
            procesadorEnteros(x)
            procesadorDecimales(y)
            return salida()
        },
        
        mostrar_orden_ventas: async function () {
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
                                    <h2 class="encab_orden_titulo">ORDEN DE VENTA <span>${this.orden_venta.CODIGO_INTERNO}</span></h2>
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
                                <td>Autorizó:</td>
                                <td >${this.orden_venta.AUTORIZO ? this.orden_venta.AUTORIZO : 'Sin asignar'}</td>
                                <td >Almacén:</td>
                                <td >${this.orden_venta.ALMACEN}</td>
                            </tr>
                            <tr>    
                                <td>Envío:</td>
                                <td>${this.orden_venta.FECHA_PROGRAMADA_ENVIO == null ? 'Sin programar' : this.orden_venta.FECHA_PROGRAMADA_ENVIO}</td>
                                <td>Llegada:</td>
                                <td>${this.orden_venta.FECHA_ESTIMADA_LLEGADA == null ? 'Sin programar' : this.orden_venta.FECHA_ESTIMADA_LLEGADA}</td>
                            </tr> 
                            </tr>
                            <tr>    
                                <td>Recepción:</td>
                                <td>${this.orden_venta.FECHA_RECEPCION == null ? 'Sin programar' : this.orden_venta.FECHA_RECEPCION}</td>
                                <td>Status:</td>
                                <td>${this.orden_venta.STATUS}</td>
                            </tr>
                        </table>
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
                        let num_productos = 0, num_unidades = 0, subtotal_general = 0, descuento_general= 0, total_general = 0;
                        
                        num_productos = this.productos.length;
                        this.productos.forEach(producto =>{
                            if(this.orden_venta.STATUS == "ENVIADA" || this.orden_venta.STATUS == "COMPLETADA")
                                num_unidades += parseFloat(producto.CANTIDAD_ENVIADA);
                            else
                                num_unidades += parseFloat(producto.CANTIDAD_SOLICITADA);
                        });
            orden += `
                    <table class="tbl_info_productos">
                        <tr>
                            <th>Total de productos</th>
                            <th>Total de unidades</th>
                        </tr>
                        <tr>
                            <td>${num_productos}</td>
                            <td>${num_unidades}</td>
                        </tr>
                    </table>
                    <table class="tbl_productos">
                        <tr>
                            <th colspan="2">Producto</th>
                    `;
            
            orden += `
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                            <th>Descuento</th>
                            <th>Total</th>
                        </tr>`;
                        this.productos.forEach((producto, index) => {
                            index++;
                            let descuento=0, subtotal=0, total=0;
                            descuento = parseFloat(producto.PRECIO_VENTA_PUBLICO) * parseFloat(producto.DESCUENTO_PORCENTUAL)/100;
                            if (this.orden_venta.STATUS == "ENVIADA" || this.orden_venta.STATUS == "COMPLETADA")
                                subtotal = parseFloat(producto.PRECIO_VENTA_PUBLICO) * parseFloat(producto.CANTIDAD_ENVIADA);
                            else
                                subtotal = parseFloat(producto.PRECIO_VENTA_PUBLICO) * parseFloat(producto.CANTIDAD_SOLICITADA);

                            total = subtotal - descuento * parseFloat(producto.CANTIDAD_ENVIADA??producto.CANTIDAD_SOLICITADA);

                            descuento_general += parseFloat(descuento) * parseFloat(producto.CANTIDAD_ENVIADA??producto.CANTIDAD_SOLICITADA);
                            subtotal_general += parseFloat(subtotal);

                            total_general += parseFloat(total);

                            let cantidad_producto = 0;
                            if(this.orden_venta.STATUS == "ENVIADA" || this.orden_venta.STATUS == "COMPLETADA")
                                cantidad_producto = producto.CANTIDAD_ENVIADA;
                            else
                                cantidad_producto = producto.CANTIDAD_SOLICITADA;
                            orden += `
                                <tr>
                                    <td>${index}</td>
                                    <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                    `;

                            orden += `
                                    <td>${cantidad_producto}</td>
                                    <td>${ global_numero_a_moneda_mxn(producto.PRECIO_VENTA_PUBLICO) }</td>
                                    <td>${ global_numero_a_moneda_mxn(subtotal) }</td>
                                    <td>${ global_numero_a_moneda_mxn(descuento)} <br> (${producto.DESCUENTO_PORCENTUAL} %)</td>
                                    <td>${ global_numero_a_moneda_mxn(total) }</td>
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
                                    <tr>
                                        <td>
                                            ${this.orden_venta.COMENTARIOS ? this.orden_venta.COMENTARIOS : 'Sin comentarios'}
                                        </td>
                                </table>
                            </div>
                            <div class="info_subtotal_colum">
                                <Table class="tbl_subtotal">
                                    <tr>
                                        <td>Subtotal:</td>
                                        <td>${ global_numero_a_moneda_mxn(subtotal_general) }</td>
                                    </tr>
                                    <tr>
                                        <td>- Descuento:</td>
                                        <td>${ global_numero_a_moneda_mxn(descuento_general) }</td>
                                    </tr>
                                    <tr>
                                        <td>Total:</td>
                                        <td>${ global_numero_a_moneda_mxn(total_general) }</td>
                                    </tr>
                                </Table>
                            </div>
                        </div> <br><br>
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta orden de venta, contactar a: <span>${this.orden_venta.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`;
            this.orden = orden;
        
            global_mostrar_modal('vue-modal-imprimir-orden-venta');
        },

        imprimir: async function () {
            await   $('#orden').printThis({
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
        },
    }
});