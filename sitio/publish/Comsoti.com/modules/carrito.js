axios.defaults.headers.common['token'] = global_token; // for all requests

let app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_carrito: null,
        limite_pagina: 10,
        pagina: 1,
        total_registros: 0,
        total_de_paginas: 0,
        productos: [],
        subtotal: 0.0,
        cargando: false,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function()
    {
        this.get_carrito();
        this.GLOBAL_ID = GLOBAL_ID;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        const primeraCarga = sessionStorage.getItem('primeraCarga');
        if(primeraCarga)
        {
            sessionStorage.removeItem('primeraCarga'); //lo borro para que se muestre el popup nuevamente en la vista de inicio
        }
    },
    methods:
    {
        get_carrito: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`)
            if(response.data.response == "success")
            {
                this.productos = response.data.data.INFO_CARRITO;
                this.subtotal = parseFloat(parseFloat(response.data.data.SUBTOTAL).toFixed(2)); // Convierte y redondea a 2 decimales
                if(this.productos && this.productos.length > 0)
                    this.id_carrito = this.productos[0].ID_CARRITO;
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        },

        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        check_carrito: async function()
        {
            for(let producto of this.productos)
            {
                if(producto.CANTIDAD > 10)
                {
                    await Swal.fire(
                    {
                        title: "Límite excedido.",
                        text: "Para adquirir más de 10 artículos del mismo producto, debe de solicitar una cotización.",
                        icon: "warning",
                        allowOutsideClick: false,
                        confirmButtonText: "Aceptar",
                    });
                    window.location.href = 'inicio';
                    return;
                }

                if(producto.RESTRINGIDO == "SI")
                {
                    const result = await Swal.fire(
                    {
                        icon: 'info',
                        title: 'Producto restringido',
                        html: `Algunos productos tienen acceso limitado.<br>Para adquirirlo, necesitas contar con un usuario autorizado.<br>También puedes solicitar una cotización sin registrarte.`,
                        confirmButtonText: 'Solicitar acceso',
                        showCancelButton: true,
                        cancelButtonText: 'OK',
                        allowOutsideClick: false,
                    });
                    if(result.isConfirmed)
                    {
                        window.location.href = './login?solicitar_usuario=1';
                        return;
                    }
                    else
                    {
                        return;
                    }
                }
            }
            try
            {
                let response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_sin_validar/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
                if(response.data.response !== "success")
                {
                    await Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                    return;
                }
                window.location.href = 'pago';
            }
            catch (error)
            {
                console.error("Error en la actualización del carrito:", error);
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Error de conexión!',
                    text: 'No se pudo actualizar el carrito. Inténtelo de nuevo más tarde.'
                });
            }
        },

        generar_cotizacion: async function()
        {
            if(GLOBAL_ID == '')
            {
                appModalCotizacion.modal_cotizacion_externa();
            }
            else
            {
                Swal.fire(
                {
                    title: "Generar cotización",
                    text: "¿Desea generar una cotización propia o externa?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Propia",
                    cancelButtonText: "Externa",
                    reverseButtons: true,
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        this.cotizar();
                    }
                    else if(result.dismiss === Swal.DismissReason.cancel)
                    {
                        appModalCotizacion.modal_cotizacion_externa();
                    }
                });
            }
        },

        cotizar: async function()
        {
            let response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${this.GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
            if(response.data.response !== "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                return;
            }
            response = await axios.post(`${global_apiserver}/public/nodum/carrito/cotizar/?id_carrito=${this.id_carrito}&id_usuario=${this.GLOBAL_ID}`);
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./perfil_cliente", 2500)
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        },

        eliminar_producto: async function(_id_carrito, _id_producto)
        {
            const response = await axios.delete(`${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&id_usuario=${GLOBAL_ID}&id_carrito=${_id_carrito}&uuid=${this.uuid}`);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    title: "Producto eliminado",
                    text: "El producto Se ha eliminado del carrito.",
                    icon: "success",
                    timer: 1500
                });
                await this.get_carrito();
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        },

        actualizar_cantidad: async function(index, operation)
        {
            let producto = this.productos[index];
            let cantidad = parseInt(producto.CANTIDAD);
            if(operation === 'dec' && cantidad > 1)
            {
                cantidad--;
            }
            else if(operation === 'inc')
            {
                cantidad++;
            }
            producto.CANTIDAD = cantidad;
            producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
            this.recalcular_subtotal()
        },

        actualizar_cantidad_manualmente: async function(event, index)
        {
            let producto = this.productos[index];
            let cantidad = parseInt(event.target.value)
            if(cantidad < 1 || isNaN(cantidad))
            {
                cantidad = 1;
            }
            producto.CANTIDAD = cantidad;
            producto.TOTAL = parseFloat((cantidad * parseFloat(producto.PRECIO_REFERENCIA)).toFixed(2));
            this.recalcular_subtotal()
        },

        actualizar_carrito: async function()
        {
            const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${this.GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    title: "Carrito actualizado",
                    text: "El carrito se ha actualizado correctamente.",
                    icon: "success",
                    timer: 1500
                }).then((result) =>
                {
                    window.location = "./perfil_cliente";
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        },

        ruta_a_imagen(nombre_imagen)
        {
            if(!nombre_imagen)
            {
                return global_reposerver + "/nodum/inventario-productos/no-image.png";
            }

            if(nombre_imagen.startsWith("http://") || nombre_imagen.startsWith("https://"))
            {
                return nombre_imagen;
            }

            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },

        recalcular_subtotal: function()
        {
            let subtotal_nuevo = 0
            for(producto of this.productos)
            {
                subtotal_nuevo += parseFloat(producto.TOTAL)
            }
            this.subtotal = Number(subtotal_nuevo.toFixed(2));
        },

        comprar: async function()
        {
            appModalOrdenVenta.get_compra(this.id_carrito);
        },

        eliminar_carrito: async function()
        {
            global_crear_swalfire_funcion_confirmado("Eliminaras el carrito ", "¿Estas seguro de elimnar el carrito?", "question", "Sí, eliminar", this.confirmar_eliminacion_carrito, null)
        },

        confirmar_eliminacion_carrito: async function()
        {
            let response = await axios.post(global_apiserver + `/public/nodum/carrito/eliminar_carrito/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}`);
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./tienda", 3000)
                await this.get_carrito();
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
        }
    }
})

var appModalOrdenVenta = new Vue(
{
    el: "#nodum-preparar-odv",
    data:
    {
        productos: [],
        lista_tipos_cuentas: [],
        almacen: null,
        cuenta_elegida: null,
        id_cliente: 0,
        id_carrito: 0
    },
    mounted: async function ()
    {
        this.get_lista_tipos_cuentas();
    },
    methods:
    {
        get_compra: async function (_id_carrito)
        {
            let response =  await axios.get(global_apiserver + '/public/nodum/carrito/compra/?id_usuario=' + GLOBAL_ID + '&id_carrito=' + _id_carrito);
            if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            else if(response.data.data.ALMACEN == null || response.data.data.ALMACEN == '')
            {
                global_crear_swalfire_funcion_confirmado("No tiene almacén definido", "Debes de solicitar un almacén para realizar la compra. <br> ¿Quieres cotizar tu carrito?", "warning", "Sí, cotizar", app.cotizar, null);
                return
            }
            else if(response.data.response == "success")
            {
                global_mostrar_modal('nodum-preparar-odv');
                this.productos = response.data.data.PRODUCTOS;
                this.almacen = response.data.data.ALMACEN;
                this.id_cliente = response.data.data.CLIENTE;
                this.id_carrito = _id_carrito;
                global_mostrar_modal('nodum-imprimir-odv');
            }

        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/catalogo/tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },

        validacion_compra: async function ()
        {
            if(this.cuenta_elegida == null)
            {
                global_crear_swalfire_sin_accion("Selecciona tipo de pago", "Debes de elegir un tipo de pago para realizar tu compra", "warning", 'Ok');
                return
            }
            let faltantes = this.productos.some(producto => (producto.CANTIDAD - producto.EXISTENCIAS) > 0);
            if(faltantes > 0)
            {
                global_crear_swalfire_funcion_confirmado("¿Deseas realizar la compra?", "Tienes productos faltantes. ¿Quieres continuar con faltantes?", "question", "Sí, comprar",this.confirmar_compra, null)
                return
            }

            this.confirmar_compra();
        },

        confirmar_compra: async function ()
        {
            let data =
            {
                ID_CLIENTE: this.id_cliente,
                ID_ALMACEN_SALIDA: this.almacen,
                STATUS: 'CREADA',
                TIPO_INTENCION_PAGO: this.cuenta_elegida,
                ID_USUARIO: GLOBAL_ID,
                PRODUCTOS: this.productos,
                ID_CARRITO: this.id_carrito,
            };

            let response =  await axios.post(global_apiserver + '/public/nodum/compra/confirmar_compra/', data);
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./perfil_cliente", 2500)
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
        },

        preunta_cotizacion: async function ()
        {
            global_crear_swalfire_funcion_confirmado("¿Deseas realizar una cotización? ", "Tienes productos en el carrito. ¿Quieres cotizarlos?", "question", "Sí, cotizar", app.cotizar, null)
        }
    }
})

var appModalCotizacion = new Vue({
    el: '#nodum-datos-cotizacion',
    data: {
        orden_venta: "",
        cliente: "",
        productos: [],
        cotizacion: {
            NOMBRE: "",
            DIRECCION: "",
            EMAIL: "",
            TELEFONO: "",
            RFC: ""
        },
        orden: ''
    },
    mounted: function ()
    {

    },
    methods: {
        modal_cotizacion_externa: async function (){
            global_mostrar_modal('nodum-datos-cotizacion');
            const modal = document.getElementById('nodum-datos-cotizacion');
            modal.style.top = `${window.innerHeight / 8 - modal.offsetHeight / 8}px`; // Centrar dinámicamente
        },

        generar_cotizacion_externa: async function (){

            if(this.cotizacion.NOMBRE == "" || this.cotizacion.EMAIL == "" || this.cotizacion.TELEFONO == "" || this.cotizacion.RFC == "" || this.cotizacion.DIRECCION == "")  {
                toastr.error("Debes de llenar todos los campos");
                return;
            }

            const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${app.GLOBAL_ID}&uuid=${app.uuid}`, app.productos);

            if(response.data.response !== "success")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                return;
            }

            let send_data = {
                ID_CARRITO: app.id_carrito,
                ID_USUARIO: GLOBAL_ID,
                CLIENTE: appModalCotizacion.cotizacion
            };

            let response1 = await axios.post(global_apiserver + `/public/nodum/ventas/carrito/cotizar_externo/`, send_data);

            if(response1.data.response == "success")
            {
                this.ver_detalle_cotizacion(response1.data.ID_COTIZACION);
            }

        },

        ver_detalle_cotizacion: async function (_id)
        {
            let response =  await axios.get(global_apiserver + `/public/nodum/ventas/cotizaciones/${_id}/`);
            if(response.data.response == "success")
            {
                this.orden_venta = response.data.orden[0];
                this.cliente = response.data.cliente[0];
                this.productos = response.data.producto;
                Swal.fire({
                    title: "Cotización generada",
                    text: "La cotización ha sido generada con éxito.",
                    icon: "success",
                    allowOutsideClick: false,
                    confirmButtonText: 'Ver Cotización',
                  }).then((result) => {
                    $("#nodum-datos-cotizacion").modal("hide");
                    this.mostrar_cotizacion();
                  });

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

        convertirNumeroALetras: function (n)
        {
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

        mostrar_cotizacion: async function ()
        {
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
                                    <h2 class="encab_orden_titulo">COTIZACIÓN<span>${this.orden_venta.FOLIO_COTIZACION}</span></h2>
                                </div>
                            </div>
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido2">
                                    <h2 class="encab_orden_empresa">Science Group S.A. de C.V.</h2>
                                </div>
                            </div>
                        </div>
                        <table class="tbl_info">
                            <tr>
                                <td>Fecha:</td>
                                <td>${this.orden_venta.FECHA_CREACION}</td>
                                <td>Status:</td>
                                <td>${this.orden_venta.STATUS}</td>
                            </tr>
                            </tr>
                        </table>
                        <h3 class="title_proverdor">PROVEEDOR</h3>
                        <table class="tbl_info">
                            <tr>
                                <td>RFC:</td>
                                <td>SGR241211CGA</td>
                                <td>Regímen:</td>
                                <td>Regímen General de Ley Personas Morales</td>
                            </tr>
                            <tr>
                                <td>Código Postal:</td>
                                <td>05600</td>
                                <td>Razón Social:</td>
                                <td>SCIENCE GROUP</td>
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
                                <tr>
                                    <td>RFC:</td>
                                    <td>${this.cliente.RFC}</td>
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
                            let subtotal=0, total=0, precio_descuento=0;
                            precio_descuento = producto.PRECIO_VENTA - producto.DESCUENTO_EFECTIVO;
                            subtotal = precio_descuento * producto.CANTIDAD;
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
                                    <td>${precio_descuento .toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}</td>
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
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta cotización, contactar a: <span>Science Group S.A. de C.V.</span></p>
                    </div>
                </div>
            </div>`;
           this.orden = orden;
            appModalCotizacionDocumento.formato_cotizacion(this.orden);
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

var appModalCotizacionDocumento = new Vue(
{
    el: '#nodum-imprimir-cotizacion',
    data:
    {
        orden: ''
    },
    mounted: function() {},
    methods:
    {

        formato_cotizacion: async function(_orden)
        {
            this.orden = _orden;
            $("#nodum-imprimir-cotizacion").modal("show");
        },

        imprimir: async function()
        {
            await $('#orden').printThis(
            {
                importCSS: true,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                printDelay: 1000,
            });
        },

        recargar_pagina: async function()
        {
            location.reload();
        },
    }
});