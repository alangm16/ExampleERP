axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


Vue.directive('select2', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        app.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        app.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var app = new Vue({
    el: '#vue-pos',
    data: {
        productos: [],
        categorias: [],
        carrito: [],
        almacenes: [],
        clientes: [],
        total_de_paginas:null,
        usuario_vendedor: "na",
        sucursales_vendedor: [],
        sucursal_sesion: "",        
        pagina_actual:global_pagina,
        cantidad_productos: 0,
        subtotal: 0.00,
        cambio: 0,
        recibido_efectivo: 0,
        recibido_tarjeta: '',
        info_usuario: '',
        id_usuario: null,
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
        },
        metodoPago: '',
        hash: "",
        datos_sesion: "",
        busqueda: "",
        filtroCategoria: "",
        productoExistencia: null,
        opcionCliente:"Buscar",
        nombre_carrito: "",
        retomar_carritos: 0,
        carritos_disponibles: [],
        id_carrito: null,
        nombres_utilizados: [],
        repetido: false,
        verificacion_recarga: false,
        comentariosCotizacion: ""
    },
    watch:
    {
        //Prevenimos un solo método de pago automáticamente determinado por el sistema (efectivo o tarjeta)
        subtotal1: function(sub) 
        {
            this.recibido_tarjeta = sub;
            console.log(this.recibido_tarjeta);
            // this.recibido_tarjeta = sub;
        },
        recibido_tarjeta: function(monto)
        {
            if(monto > 0)
                this.recibido_efectivo = 0;
        },
        recibido_efectivo: function(monto)
        {
            if(monto > 0)
                this.recibido_tarjeta = '';

            this.cambio = (monto >= this.subtotal) ? monto - this.subtotal : 0;

        },
        info_usuario( actually ){
             actually.length >= 10 
            ? this.buscarUsuarios()
            : this.info_usuario_resultados = '', this.id_usuario = '';

        }
    },
    computed: {
        nombreLargoCategoria() {
            const categoriaSeleccionada = this.categorias.find(c => c.ID === this.filtroCategoria);
            return categoriaSeleccionada ? categoriaSeleccionada.NOMBRE_LARGO_CATEGORIA : '';
        },
    },
    mounted: async function() {
        th= this;
        window.addEventListener('beforeunload', this.confirmExit);
        $("#kt_footer").css('margin-top', '-65px'); // se recorre el footer más abajo
        $("#kt_body").addClass("kt-primary--minimize aside-minimize"); //la leftnav se minimiza
        $("#div-carrito").height($(window).height() - 120); //ajusta el carrito a lo alto de la pantalla
        $("#div-items-list").height($(window).height() - 280); //ajusta la lista de items a lo alto de la pantalla
        this.obtener_almacenes();
        this.obtener_clientes();
        this.seleccion_almacen();
    },
    methods: {
        confirmExit(event) {
            if (this.carrito.length > 0){
                event.preventDefault()
                event.returnValue = ''
            }            
        },
        obtener_almacenes: async function (){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizacion/obtener_almacenes/')
            th.almacenes = response.data.data;
        },
        obtener_clientes: async function (){
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizacion/clientes/')
            th.clientes = response.data.data;
        },    
        seleccion_almacen: async function (){
            $("#modal-inicio-sesion").modal("show");             
        },
        cerrar_modal_almacen: async function (){
            if (this.verificacion_recarga){
                $("#modal-inicio-sesion").modal("hide");    
            }
            else{
                window.location.href = '.';
            }
        },
        vaciar_cotizacion: async function (){
            this.cantidad_productos = 0;
            this.subtotal = 0;
            this.carrito= [];
            this.id_usuario= null;
            this.comentariosCotizacion = "";
            $('#select-cliente').select2('destroy');            
            $('#select-cliente').select2();
        },
        get_producto_categorias: async function () {    
            if (this.sucursal_sesion == "") {
                return toastr.warning("Seleccione un almacen para obtener los productos.");                
            }            
            this.verificacion_recarga = true;
            this.get_all_productos(this.sucursal_sesion);
            this.get_all_categorias();        
            $("#modal-inicio-sesion").modal("hide");            
            this.vaciar_cotizacion();
        },
        get_all_categorias: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/categorias/');
            this.categorias = response.data.data;
        },
        get_all_productos: async function(_id_almacen) {
            let th = this;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/productos/cotizacion/?p='+th.pagina_actual+"&a="+_id_almacen)
            th.productos = response.data.data;
            
        },
        buscar_productos: async function(){

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/productos/cotizacion/?p='+this.pagina_actual+"&a="+this.sucursal_sesion+"&c="+this.filtroCategoria+"&busqueda="+this.busqueda.trim());
            this.productos = response.data.data;

            if (response.data.sku === 1){
                let producto = response.data.data[0];

                await this.agregar_a_carrito(producto.ID_PRODUCTO, this.sucursal_sesion)

                if (this.productoExistencia && this.productoExistencia == true){
                    toastr.success("SKU encontrado, ¡Producto agregado al carrito!");
                }

                this.limpiar_filtros();
            }

        },
        limpiar_filtros: function(){
            this.pagina_actual = 1;
            this.filtroCategoria = "";
            this.busqueda = "";
            this.buscar_productos();
        },
        agregar_a_carrito: async function(_id_producto, _id_almacen) 
        {

            let cantidad = 0;
            let producto = this.carrito.find(c => c.ID_PRODUCTO === _id_producto);

            if (producto) 
            {
                cantidad = producto.CANTIDAD + 1;
            } 
            else 
            {
                cantidad = 1;                 
            }

            // Consulta servicio para saber si podemos agregar al carrito
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/agregar_a_cotizacion/');
            request_url.searchParams.append("id_producto", _id_producto);
            request_url.searchParams.append("id_almacen", _id_almacen);
            request_url.searchParams.append("cantidad", cantidad);

            let response = await axios.get(request_url);
            let respuesta = response.data;

            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.desbloquear_elemento('body');
            if (respuesta.response == "success") 
            {
                this.productoExistencia = true;

                if (producto) 
                {
                    producto.CANTIDAD++;
                    respuesta.data.CANTIDAD = producto.CANTIDAD;
                    this.cantidad_productos++;
                    if (producto.PRECIO_VENTA > 0){
                        this.subtotal += parseFloat(producto.PRECIO_VENTA);
                    }                    
                    else{
                        this.subtotal += parseFloat(producto.PRECIO_REFERENCIA);
                    }
                } 
                else 
                {
                    respuesta.data.CANTIDAD = 1;
                    this.cantidad_productos++;
                    if (respuesta.data.PRECIO_VENTA > 0){
                        this.subtotal += parseFloat(respuesta.data.PRECIO_VENTA);
                    }                    
                    else{
                        this.subtotal += parseFloat(respuesta.data.PRECIO_REFERENCIA);
                    }
                    this.carrito.push(respuesta.data);
                }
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
                } 
                else 
                {
                    this.carrito.splice(_index, 1);
                }
                this.subtotal -= producto.PRECIO_VENTA;
            }
        },
        ruta_a_imagen(nombre_imagen) {
            return GLOBAL_REPOSERVER + "/kubotix/inventario-productos/" + nombre_imagen;
        },
        limit_text(text, len) {
            let r = text;
            if (text.length > len) {
                r = text.substring(0,len)+"...";
            }
            return r;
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
        comprobar_numero: function(event) {
            const keyCode = event.keyCode || event.which;
            const tecla = String.fromCharCode(keyCode);
            const campo = event.target;
            const nuevoPago = campo.value.substring(0, campo.selectionStart) + tecla + campo.value.substring(campo.selectionEnd);
            const permitidos = [37, 39, 190, 8];
          
            if (!/^\d*\.?\d{0,2}$/.test(nuevoPago) && !permitidos.includes(keyCode)) {
              event.preventDefault();
            } else if (keyCode === 190 && nuevoPago.split('.').length > 1 && nuevoPago.split('.')[1].length === 2 && campo.selectionStart > campo.value.indexOf('.')) {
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
        opcionClientes: function(opcion){
            this.opcionCliente = opcion;
            this.limpiarBusqueda();
            this.limpiarRegistro();
        },
        registro_cliente: async function(){
            if(this.opcionCliente =="Buscar"){
                if(this.id_usuario == null)
                    return toastr.warning("Debes seleccionar un cliente");
                $('#modal-cobro').modal('hide');                
            } else if(this.opcionCliente =="Registrar"){
                if(this.usuario.nombre == '')
                    return toastr.warning("Debes agregar un nombre");
                if(this.usuario.telefono1 == '')
                    return toastr.warning("Debes agregar un teléfono");
                if(this.usuario.email == '')
                    return toastr.warning("Debes agregar un correo");
                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/ventas/registrar/usuario/', this.usuario);
                response = response.data
                if(response.response == "success"){
                    toastr.success(response.message);
                    this.id_usuario = response.data.ID;
                    this.info_usuario_resultados = response.data;
                    $('#modal-cobro').modal('hide');                    
                }else{
                    toastr.error(response.message);
                }
            }
            this.generar_cotizacion();
        },
        generar_cotizacion: async function (){
            let th = this;

            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/cotizacion/nueva_cotizacion/?id_almacen=' + this.sucursal_sesion + '&id_cliente=' + this.id_usuario + '&subtotal=' + this.subtotal + '&comentarios=' + this.comentariosCotizacion);
            let response = await axios.post(request_url, this.carrito)
            
            //Despliegue de información de la respuesta del servicio al guardar
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            })
            if (response.data.response == "success") {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }
            await this.vaciar_cotizacion();
            appModalOrdenVenta.get_cotizacion_detallada(response.data.id_cotizacion);
        },
        limpiarmodals: function(){
            this.limpiarBusqueda();
            this.limpiarRegistro();
            this.limpiarModal();
        },
        limpiarBusqueda: function(){
            this.info_usuario = '';
            this.info_usuario_resultados = null;
            this.id_usuario = null;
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
                console.log(error);
            }
        },
        limpiarRegistro: function(){
            this.usuario = {
                nombre: '',
                telefono1: '',
                email: '',
            }
        },

    },
});

var appModalOrdenVenta = new Vue({
    el: "#vue-modal-imprimir-orden-venta",
    data: {
        orden: "",
        orden_venta:[],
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
        get_cotizacion_detallada: async function (_id)
        {
            let response =  await axios.get(GLOBAL_APISERVER + `/private/kubotix/ventas/detalle_cotizacion/?id=${_id}`);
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
            if(this.CONFIGURACION.VER_COL_PROVEEDOR)
            {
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
                            let subtotal=0, total=0;                            
                            subtotal = producto.COSTO_INDIVIDUAL * producto.CANTIDAD;
                            total = subtotal;                            
                            subtotal_general += subtotal;
                            total_general += total;
                            orden += `
                                <tr>
                                    <td>${index}</td>
                                    <td><p>${producto.NOMBRE_PRODUCTO}<span>ISBN: ${producto.SKU}</span></p></td>
                                    `;
                            
                            if(this.CONFIGURACION.VER_COL_PROVEEDOR)
                            {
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
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta cotización, contactar a: <span>${this.CONFIGURACION.CORREO_CONTACTO?? this.orden_venta.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`;
           this.orden = orden;
        
            $("#vue-modal-imprimir-orden-venta").modal("show");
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
    }
});