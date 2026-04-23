axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

const appCotizaciones = new Vue({
    el: '#vue-app-nodum-cotizaciones',
    data: {
        busqueda: '',
        lista_cotizaciones: [],
        pagina_actual: null,
        total_de_paginas: null,
        total_de_resultados: null,

        // Detalle cotización
        orden: "",
        orden_venta:[],
        cliente: [],
        productos: [],

        // Retardo para busqueda
        temporizador_de_espera: null,
    },
    async mounted() {
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);
        this.pagina_actual = params.get('p') ?? 1;
        await this.obtener_cotizaciones();
    },
    methods: {
        async obtener_cotizaciones() {
            const params = { page: this.pagina_actual, busqueda: this.busqueda };
            const response = await axios.get(GLOBAL_APISERVER + "/private/nodum/ventas/cotizaciones/", { params });
            if (response.data.response === 'success') {
                this.lista_cotizaciones = response.data.data;
                this.pagina_actual = response.data.paginacion.pagina;
                this.total_de_paginas = response.data.paginacion.total_paginas;
                this.total_de_resultados = response.data.paginacion.total_registros;
            }
            else {
                global_crear_swalfire_sin_accion(
                    '¡Error inesperado!',
                    `${response.data.message}<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>`,
                    'error',
                    'OK'
                );
            }
        },
        mover_pagina(_p){
            const url = new URL(window.location.href);
            url.searchParams.set('p', _p);
            window.location.href = url;
        },

        buscar_cotizaciones() {
            const th = this;
            this.retardar(function() {
                th.obtener_cotizaciones();
            });
        },

        retardar(_func){
            if(this.temporizador_de_espera)
                clearTimeout(this.temporizador_de_espera);

            this.temporizador_de_espera = setTimeout(() => {
                _func();
            }, 800);
        },

        cotizar_modal: function(_id_cotizacion) {
            appModalCotizar.set_datos_insertar();
            appModalCotizar.get_detalles_cotizacion(_id_cotizacion);
            appModalCotizar.status_elegido = "CREADA";
            appModalCotizar.id_cotizacion = _id_cotizacion;
            global_mostrar_modal('vue-modal-cotizar');
            appModalCotizar.step_actual = 1;
            appModalCotizar.$forceUpdate();
        },

        //**********************************  Detalle de cotización
        ver_detalles_cotizacion: function(_id_cotizacion)
        {
            $("#id_cotizacion").val(_id_cotizacion);
            $('#form-cargar-id-cotizacion').attr("action", "./?view=nodum_ventas-cotizaciones-detalles");
            document.querySelector('#form-cargar-id-cotizacion').submit();
        },

        ver_detalle_cotizacion: async function (_id)
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cotizaciones/${_id}/`);
            if(response.data.response == "success")
            {
                this.orden_venta = response.data.orden[0];
                this.cliente = response.data.cliente[0];
                this.productos = response.data.producto;
                await this.mostrar_cotizacion();
            }
            else if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.data.TITLE,
                    html: "<br> <strong>CODIGO:</strong> " + response.data.data.CODIGO + "<br> <strong>MENSAJE:</strong> " + response.data.data.MENSAJE,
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
        
        mostrar_cotizacion: async function () {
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
                        if(this.cliente){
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
                        let num_productos = 0, num_unidades = 0, subtotal_general = 0, descuento_general= 0, total_general = 0;
                        
                        num_productos = this.productos.length;                        
                        this.productos.forEach(producto =>{                            
                            num_unidades += parseFloat(producto.CANTIDAD);                                                            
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
                            <th colspan="2">Productos</th>
                    
                            <th>Proveedor</th>
                        `;

            orden += `
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>                            
                            <th>Total</th>
                        </tr>`;
                        this.productos.forEach((producto, index) => {
                            index++;
                            let subtotal=0, total=0;                            
                            subtotal = producto.PRECIO_VENTA * producto.CANTIDAD;
                            total = subtotal;                            
                            subtotal_general += subtotal;
                            total_general += total;
                            orden += `
                                <tr>
                                    <td>${index}</td>
                                    <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                    <td>${producto.PROVEEDOR}</td>
                                `;
                            orden += `
                                    <td>${producto.CANTIDAD}</td>
                                    <td>${producto.PRECIO_VENTA .toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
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
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta cotización, contactar a: <span>${this.orden_venta.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`;
           this.orden = orden;
        
            $("#nodum-imprimir-orden-venta").modal("show");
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

        marcar_cotizada: function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas terminar esta cotización?", "Esta acción no se puede deshacer y el cliente tendrá acceso a la cotización final", "warning", "Si, deseo terminar",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Rechazando cotización');

                    let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/terminar_cotizacion/?id='+_id);
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.obtener_cotizaciones();
                    
                    desbloquear_elemento('body');    
                }
            );
        },
        
        rechazar_cotizacion: function(_id)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas rechazar esta cotización?", "Esta acción no se puede deshacer", "warning", "Si, deseo desactivarlo",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Rechazando cotización');

                    let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/rechazar_cotizacion/?id='+_id);
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.obtener_cotizaciones();
                    
                    desbloquear_elemento('body');    
                }
            );
        },

    },
});

var appModalCotizar = new Vue({
    el: "#vue-modal-cotizar",
    data: 
    {
        // Configuración de pasos del wizard //
        step_actual: 1,

        // Header del wizard //
        codigo_orden: null,
        cliente_elegido: null,
        fecha_lectura: "",

        //////////////////////////////////////////////////
        // Datos para aprobar la cotización - WIZARD #1 //
        //////////////////////////////////////////////////
        orden_venta: [],
        almacen_elegido: null,
        lista_almacenes: [],
        agente_elegido: null,
        lista_agentes: [],

        cliente: [],
        cliente_id: null,

        lista_status: [],
        status_selected: "",
        status_elegido: null,

        lista_tipos_cuentas: [],
        cuenta_elegida: null,
        
        fecha_programada_envio: null,
        fecha_estimada_llegada: null,
        fecha_recepcion: null,
        comentarios: null,
        id_orden: null,

        id_cotizacion:null,

        ////////////////////////////////////////////////
        // Datos para editar los productos- WIZARD #2 //
        ////////////////////////////////////////////////
        lista_productos: [],
        forma_descuento: false,
        descuento_general: 0.00,

        busqueda: '',
        todos_productos: [],
        producto: [],
        id_almacen: "",
        settings: {}
    },
    watch: 
    {
        forma_descuento: function (value) {
            this.forma_descuento = value;
        }
    },
    computed:
    {
        total_monto() {
            return this.lista_productos.reduce((total, producto) => {
                return total + parseFloat(producto.MONTO_TOTAL);
            }, 0).toFixed(2);
        },
        total_productos() {
            return this.lista_productos.reduce((total, producto) => {
                return total + parseInt(producto.CANTIDAD);
            }, 0);
        }
    },
    mounted: async function () 
    {
        // Cargar los datos de las listas - WIZARD #2 //
        this.get_lista_tipos_cuentas();
        this.get_lista_almacenes();
        this.get_lista_agentes();
        this.get_default_settings();
    },
    methods: 
    {
        get_default_settings: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/configuracion/all_variables/');
            this.settings = response.data.data;
        },

        set_step_wizard: function(_number_step)
        {
            this.step_actual = _number_step;
        },

        /////////////////////////
        // Métodos - WIZARD #1 //
        /////////////////////////
        get_lista_tipos_cuentas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        
        get_lista_almacenes: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        get_lista_agentes: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/all_agentes_ventas/');
            this.lista_agentes = response.data.data;
        },
        
        set_datos_insertar: function()
        {
            this.cliente_elegido = null;
            this.cliente_id = null;
            this.almacen_elegido = null;
            this.status_elegido = null;
            this.cuenta_elegida = null;
            this.status_selected = "";

            this.fecha_programada_envio = null;
            this.fecha_estimada_llegada = null;
            this.comentarios = '';
        },

        get_detalles_cotizacion: async function (_id_cotizacion){
            let response =  await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cotizaciones/${_id_cotizacion}/`);

            if(response.data.response == "success")
            {
                let orden = response.data.orden[0];
                let cliente = response.data.cliente[0];

                this.id_cotizacion = orden.ID;
                console.log("ID COTIZACION: ", this.id_cotizacion);
                this.codigo_orden = orden.FOLIO_COTIZACION;
                this.cliente_elegido = cliente.NOMBRE;
                this.cliente_id = orden.ID_CLIENTE;
                this.almacen_elegido = orden.ID_ALMACEN ?? this.settings.PEDIDO_ALMACEN_DEFAULT_SITIO ?? null;
                this.cuenta_elegida = orden.ID_TIPO_PAGO;
                this.agente_elegido = orden.ID_AGENTE ? orden.ID_AGENTE : '';

                const fecha = new Date(orden.FECHA_CREACION.split(" ")[0]);

                const dia = fecha.getDate();
                const mes = fecha.getMonth() + 1;
                const anio = fecha.getFullYear();
                this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;

                this.mostrar_productos();
            }
            else if(response.data.response == "error")
            {
                Swal.fire({
                    title: response.data.data.TITLE,
                    html: "<br> <strong>CODIGO:</strong> " + response.data.data.CODIGO + "<br> <strong>MENSAJE:</strong> " + response.data.data.MENSAJE,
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

        change_status: async function () {
            this.status_selected = this.lista_status.find(element => element.NOMBRE == this.status_elegido);
        },

        reinicio_var_carga_cliente: async function (){
            this.cliente_val = null;
            this.cliente_elegido = null;
            this.lista_clientes = [];
        },        
        
        validar_parametros: function () {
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

        /////////////////////////
        // Métodos - WIZARD #2 //
        /////////////////////////
        abrir_configuracion_descuentos: function () 
        {
            $("#vue-modal-configurar-descuentos").modal('show');
        },

        abrir_modal_agregar_productos: function()
        {
            this.traer_productos();
            global_mostrar_modal('vue-modal-agregar-productos');
        },

        mostrar_productos: async function () {
            bloquear_elemento('body', '#000000', 0.7, null, "Cargando información, espere un momento por favor.");

            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/cotizaciones/productos/?id_cotizacion=${this.id_cotizacion}`);

            if (response.data.response === 'success') {
                this.lista_productos = response.data.data;

                if (this.lista_productos.length > 0) {
                    for (let index = 0; index < this.lista_productos.length; index++) {
                        this.actualizar_costo_cobrable(index);
                    }
                }
            }
            else {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
            }

            desbloquear_elemento('body');
        },

        set_precio_venta: function (_index, _valor) {
            if (_valor <= 0) {
                toastr.error("El precio de venta debe ser mayor que cero.");
                return;
            }

            this.lista_productos[_index].PRECIO_VENTA = _valor;

            this.actualizar_costo_cobrable(_index);
        },

        set_cantidad_salida: function (_index, _valor, _max) {
            this.lista_productos[_index].CANTIDAD = _valor.replace(/[\+\-\.\,]/g, '');
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].CANTIDAD = 0;
            }
            else {
                if (parseInt(_valor) > parseInt(_max)) {
                    this.lista_productos[_index].CANTIDAD = _max;
                    toastr.error("No puedes enviar más de " + _max + " productos");
                }
            }

            Vue.set(this.lista_productos, _index,
                {
                    ...this.lista_productos[_index],
                    CANTIDAD: _valor
                });

            this.actualizar_costo_cobrable(_index);

        },

        set_descuento_porcentual: function (_index, _valor) {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_PORCENTUAL = _valor;
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, this.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("Captura un porcentaje válido");
            }

            if (parseFloat(_valor) <= 100) {
                this.lista_productos[_index].DESCUENTO_EFECTIVO = parseFloat(_valor / 100 * this.lista_productos[_index].PRECIO_VENTA).toFixed(2);
            }
            else {
                this.lista_productos[_index].DESCUENTO_PORCENTUAL = 0.00;
                this.set_descuento_porcentual(_index, this.lista_productos[_index].DESCUENTO_PORCENTUAL + "");
                return toastr.error("El porcentaje de descuento no puede ser mayor al 100%");
            }

            this.actualizar_costo_cobrable(_index);
        },

        set_descuento_efectivo: function (_index, _valor) {
            _valor = _valor.replace(/[\+\-\,]/g, '');
            this.lista_productos[_index].DESCUENTO_EFECTIVO = _valor;
            if (_valor == "" || _valor == null) {
                this.lista_productos[_index].DESCUENTO_EFECTIVO = 0;
                this.set_descuento_efectivo(_index, this.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("Captura un monto válido");
            }

            if (parseFloat(_valor) <= this.lista_productos[_index].PRECIO_VENTA) {
                this.lista_productos[_index].DESCUENTO_PORCENTUAL = parseFloat(100 - (this.lista_productos[_index].PRECIO_VENTA - _valor) / this.lista_productos[_index].PRECIO_VENTA * 100).toFixed(2);
            }
            else {
                this.lista_productos[_index].DESCUENTO_EFECTIVO = 0.00;
                this.set_descuento_efectivo(_index, this.lista_productos[_index].DESCUENTO_EFECTIVO + "");
                return toastr.error("El monto de descuento no puede superar el precio de venta ($ " + this.lista_productos[_index].PRECIO_VENTA + ")");
            }
            this.actualizar_costo_cobrable(_index);

        },

        selectAllText(event) {
            event.target.select();
        },

        actualizar_costo_cobrable: function (_index) {
            let producto = this.lista_productos[_index];
            let precio_descuento = parseFloat(producto.PRECIO_VENTA) * (100-parseFloat(producto.DESCUENTO_PORCENTUAL)) / 100;
            Vue.set(this.lista_productos, _index,
                {
                    ...producto,
                    MONTO_TOTAL: (precio_descuento * producto.CANTIDAD).toFixed(2)
                });
        },

        guardar_productos: async function () {
            bloquear_elemento('body', '#000000', 0.7, null, "Procesando la salida, espere un momento por favor");
            let data = {
                PRODUCTOS: this.lista_productos,
                SUBTOTAL: this.total_monto
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/actualizar_cotizacion/', data);

            if (response.data.response == "success") {
                //global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }
            desbloquear_elemento('body');
        },

        eliminar_producto: async function (_id, _id_producto) {
            bloquear_elemento('body', '#000000', 0.7, null, "Elimando producto, espere un momento por favor.");

            let data = {
                ID_COTIZACION: this.id_cotizacion,
                ID_PRODUCTO: _id_producto,
                ID: _id
            };

            let response = await axios.put(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/eliminar_producto/', data);

            if (response.data.response == "success") {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                this.mostrar_productos();
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
            }

            desbloquear_elemento('body');
        },

        // Validación y aplicación de descuento general //
        validar_descuento_general: function () {
            this.descuento_general = this.descuento_general.replace(/[\+\-\,]/g, '');
            if (this.descuento_general == "" || this.descuento_general == null) {
                this.descuento_general = 0;
                return toastr.error("Captura un descuento válido");
            }
        },

        aplicar_descuento_general: function () {
            if (!isNaN(this.descuento_general) && this.descuento_general >= 0) {
                if (!this.forma_descuento && this.descuento_general > 100) {
                    return toastr.error("No se puede descontar más del 100%");
                }
                else {
                    var precios = this.lista_productos.map(function (producto) {
                        return producto.PRECIO_VENTA;
                    });

                    var precio_minimo = Math.min(...precios);
                    if (this.forma_descuento && this.descuento_general > precio_minimo) {
                        return toastr.error("No se puede aplicar este descuento general, algunos productos quedarían con un costo negativo. \nDescuento máximo de $" + precio_minimo);
                    }
                }

                for (let index = 0; index < this.lista_productos.length; index++) {
                    if (this.forma_descuento) {
                        this.lista_productos[index].DESCUENTO_EFECTIVO = this.descuento_general;
                        this.lista_productos[index].DESCUENTO_PORCENTUAL = parseFloat(100 - (this.lista_productos[index].PRECIO_VENTA - this.descuento_general) / this.lista_productos[index].PRECIO_VENTA * 100).toFixed(2);
                    }
                    else {
                        this.lista_productos[index].DESCUENTO_PORCENTUAL = this.descuento_general;
                        this.lista_productos[index].DESCUENTO_EFECTIVO = parseFloat(this.descuento_general / 100 * this.lista_productos[index].PRECIO_VENTA).toFixed(2);
                    }
                    this.lista_productos[index].PRECIO_VENTA = parseFloat(this.lista_productos[index].PRECIO_VENTA - this.lista_productos[index].DESCUENTO_EFECTIVO).toFixed(2);
                }
            }
            else {
                return toastr.error("Entrada inválida");
            }

            this.cerrar_modal_descuentos();
        },

        // Agregar productos al listado de productos //
        buscar_productos: function () {
            this.traer_productos();
        },

        traer_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/ventas/almacen/productos/?busqueda=${this.busqueda}`);
           
            if (response.data.response === 'success') {
                
                this.todos_productos = response.data.data.map(producto => (
                    {
                        ...producto,
                        cantidad_solicitada: 1
                    }));
            }
            else {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
            }
        },

        cerrar_modal_productos: function () {
            this.todos_productos = [];
            busqueda = "";
            $("#vue-modal-agregar-productos").modal('hide');
        },

        cerrar_modal_descuentos: function () {
            $("#vue-modal-configurar-descuentos").modal('hide');
        },

        agregar_productos: async function (producto) {
            let data = {
                ID_COTIZACION: this.id_cotizacion,
                ID_PRODUCTO: producto.ID,
                CANTIDAD: producto.cantidad_solicitada,
                PRECIO_VENTA: producto.PRECIO_REFERENCIA,
                MONTO_TOTAL: producto.PRECIO_REFERENCIA
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/cotizaciones/agregar_productos/', data);

            if (response.data.response == "success") {
                toastr.success(response.data.message);
                await this.mostrar_productos();
            }
            else if (response.data.response == "warning") {
                toastr.warning("El producto ya existe en la cotización");
            }
            else {
                toastr.error(response.data.message);
                this.cerrar_modal_productos();
            }
        },

        ///////////////////////////////////////
        // Método para guardar la cotización //
        ///////////////////////////////////////

        guardar: async function ()
        {
            await this.guardar_productos();
            if (this.validar_parametros())
                return;

            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-cotizar"), '#000000', 0.5, 'primary', 'Procesando orden de venta');

            const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/ventas/orden/salida_cotizacion/');
            let data = {
                ID_COTIZACION:this.id_cotizacion,
                ID_CLIENTE: this.cliente_id,
                ID_ALMACEN_SALIDA: this.almacen_elegido,
                ID_AGENTE: this.agente_elegido,
                FECHA_PROGRAMADA_ENVIO: this.fecha_programada_envio == null || this.fecha_programada_envio == '' ? null : this.fecha_programada_envio,
                FECHA_ESTIMADA_LLEGADA: this.fecha_estimada_llegada == null || this.fecha_estimada_llegada == '' ? null : this.fecha_estimada_llegada,
                FECHA_RECEPCION: this.fecha_recepcion == null || this.fecha_recepcion == '' ? null : this.fecha_recepcion,
                STATUS: this.status_elegido, //status_selected,
                TIPO_INTENCION_PAGO: this.cuenta_elegida,
                COMENTARIOS: this.comentarios
            };

            let response_orden = null;
            
            response_orden = await axios.post(request_url, data);
                            

            if (response_orden.data.response == "success") 
            {
                global_esconder_modal('vue-modal-cotizar');

                global_crear_swalfire_sin_accion(
                    response_orden.data.title,
                    response_orden.data.message,
                    response_orden.data.response,
                    'OK'
                );
                await appCotizaciones.obtener_cotizaciones();             
                setTimeout(() => {
                    Swal.close();
                }, 2500);
            }
            else
            {
                global_crear_swalfire_sin_accion(response_orden.data.title, response_orden.data.message, response_orden.data.response, 'OK');
                global_esconder_modal("vue-modal-cotizar");
            }

            desbloquear_elemento($("#vue-modal-cotizar"));
            desbloquear_elemento('body');

        },
    }
});

