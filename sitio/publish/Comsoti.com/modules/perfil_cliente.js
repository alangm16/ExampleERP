axios.defaults.headers.common['token'] = global_token; // for all requests

var appSearch = new Vue({
    el: '#vue-navbar',
    data: {
        nombre_usuario: "",
    },
    mounted: function ()
    {

        this.get_detalles_usuario();
        
    },
    methods: {
        get_detalles_usuario: async function()
        {
            let response = await axios.get(global_apiserver + '/public/usuarios/get/usuario/?email=' + usuario);
            if(response.data.response == "success")
            {
                this.nombre_usuario = response.data.data.NOMBRE;

            }
        }
    }
});

var appContent = new Vue({
    el: '#vue-content',
    data: {
        seccion_actual: " ",
    },
    mounted: function ()
    {
       
    },
    methods: {
        seccion_content: function(_nombre_seccion)
        {
            this.seccion_actual = _nombre_seccion;
        },
    }
});

var appSeccion = new Vue({
    el: '#seccion',
    data: {
        
    },
    mounted: function ()
    {
       this.seccion("Cotizaciones");
    },
    methods: {
        seccion: function(_nombre_seccion)
        {
            appContent.seccion_content(_nombre_seccion);
        }
    }
});

var appProductos = new Vue({
    el: '#vue-productos',
    data: {
        //Control de paginación
        cantidades_registros: [6, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 6,
        cantidad_total_registros: 0,
        cantidad_registros: 0,
        busqueda: "",
        seccion_actual: "Cotizaciones",

        list_productos: [],
    },
    mounted: function ()
    {
        this.get_total_resultados();
        this.filtrar_productos();
        this.busqueda = search_text;
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/productos/frecuentes/?pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.data.length);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_productos: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/productos/frecuentes/?id_usuario='+ GLOBAL_ID +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.list_productos = response.data.data;
                this.cantidad_registros = this.list_productos.length;
            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function()
        {
            // this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_productos();
            // this.desbloquear_elemento('body');
        },
        mover_pagina: async function(_p){
            // this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_productos();
            // this.desbloquear_elemento('body');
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
    }
});

var appCotizaciones = new Vue({
    el: '#vue-cotizaciones',
    data: {
        //Control de paginación
        cantidades_registros: [5, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
        cantidad_registros: 0,
        cotizaciones: []
    },
    mounted: function ()
    {
        this.get_cotizaciones();
        this.filtrar_cotizaciones();
    },
    methods: {
        get_cotizaciones: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/cotizaciones/?email='+usuario +'&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = response.data.NUM_COTIZACIONES
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_cotizaciones: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/cotizaciones/?email='+usuario +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.cotizaciones = response.data.data;
                this.cantidad_registros = this.cotizaciones.length;
            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_cotizaciones();
        },

        cambiar_cantidad_registros: async function()
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_cotizaciones();
            //desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cotizaciones();
            //desbloquear_elemento('body');
        },

        show_modal_cotizacion: async function (_id)
        {          
            appModalCotizacion.ver_detalle_cotizacion(_id);
            appOrdenes.toggle_menu();   
        },

        eliminar_cotizacion: function (_id) 
        {   
            appOrdenes.toggle_menu();

            let th = this;
            
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar esta cotización?", "Esta acción no se puede deshacer", "warning", "Si, deseo eliminarla",
            async function() 
            {

            let response = await axios.post(global_apiserver + '/public/nodum/cliente/cotizacion/eliminar/?id_cotizacion='+_id);

                if(response.data.response == "success")
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
                           await th.get_cotizaciones();
                           await th.filtrar_cotizaciones();     
                    } 
            }
            );
        },

        cambiar_status: async function (_id)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            let response = await axios.post(global_apiserver + '/public/nodum/cliente/cotizacion/status/?id_cotizacion='+_id);
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Aceptar");
            await this.get_cotizaciones();
            await this.filtrar_cotizaciones();
            //desbloquear_elemento('body');
        }
    }
});

var appVentas = new Vue({
    el: '#vue-ventas',
    data: {
        //Control de paginación
        cantidades_registros: [5, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
        cantidad_registros: 0,

        ordenes_venta: [],
    },
    mounted: function ()
    {
        this.get_ventas();
        this.filtrar_ventas();
    },
    methods: {
        get_ventas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/ventas/?email='+usuario +'&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = response.data.NUM_VENTAS
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_ventas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/ventas/?email='+usuario +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.ordenes_venta = response.data.data;
                this.cantidad_registros = this.ordenes_venta.length;
            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_ventas();
        },

        cambiar_cantidad_registros: async function()
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ventas();
            //desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ventas();
            //desbloquear_elemento('body');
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
    }
});


var appOrdenes = new Vue({
    el: '#vue-ordenes-ventas',
    data: {
        //Control de paginación
        cantidades_registros: [5, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
        cantidad_registros: 0,

        ordenes: []
    },
    mounted: function ()
    {
        this.get_ordenes();
        this.filtrar_ordenes();
    },
    methods: {
        get_ordenes: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/ordenes_venta/?email='+usuario +'&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = response.data.NUM_VENTAS
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_ordenes: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/usuario/ordenes_venta/?email='+usuario +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.ordenes = response.data.data;
                this.cantidad_registros = this.ordenes.length;
            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_ordenes();
        },

        cambiar_cantidad_registros: async function()
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_ordenes();
            //desbloquear_elemento('body');
        },

        mover_pagina: async function(_p)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ordenes();
            //desbloquear_elemento('body');
        },
        
        toggle_class: function (elementId, classToRemove, classToAdd = null) 
        {
            const element = document.getElementById(elementId);
            if (element) 
            {
                element.classList.remove(classToRemove);              
                if (classToAdd) 
                {
                    element.classList.add(classToAdd);
                }
            }
          },

        toggle_menu: function()
          {
            this.toggle_class('extra-left', 'info-open');
            this.toggle_class('left-bar', 'd-none');
            this.toggle_class('shop-area-start', 'justify-content-end', 'justify-content-center');
          },
          
        show_modal_odv: async function (_id)
        {
            appModalOrdenVenta.get_orden_detallada(_id);
            this.toggle_menu();
        },

        comprar: async function(_id_orden)
        {
            appModalPrepararOrdenVenta.get_compra(_id_orden);
            this.toggle_menu();
        },
        
    }
});


var appModalCotizacion = new Vue({
    el: '#nodum-imprimir-cotizacion',
    data: {
        orden_venta: "",
        cliente: "",
        productos: [],
        orden: ''
    },
    mounted: function ()
    {
       
    },
    methods: {
        ver_detalle_cotizacion: async function (_id)
        {
            let response =  await axios.get(global_apiserver + `/public/nodum/ventas/cotizaciones/${_id}/`);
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
                                    <h2 class="encab_orden_titulo">COTIZACIÓN <span>${this.orden_venta.FOLIO_COTIZACION}</span></h2>
                                </div>
                            </div>
                            <div class="encab_orden_colum">
                                <div class="encab_orden_contenido2">
                                    <h2 class="encab_orden_empresa">Science Group S.A. de C.V.</h2>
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
        
            $("#nodum-imprimir-cotizacion").modal("show");
        },

        imprimir: async function () 
        {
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


var appModalOrdenVenta = new Vue({
    el: "#nodum-imprimir-odv",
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
            let response =  await axios.get(global_apiserver + '/public/nodum/cliente/ordenes_venta_id/?id_odv=' + _id);
            if(response.data.response == "success")
            {
                this.orden_venta = response.data.data.orden[0];
                this.cliente = response.data.data.cliente[0];
                this.productos = response.data.data.producto;

                console.log(response.data.data.orden[0]);
                console.log(response.data.data.cliente[0]);
                console.log(response.data.data.producto);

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
                if (centavos.length >= 0 )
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
                                    <h2 class="encab_orden_empresa">Science Group S.A. de C.V.</h2>
                                    <P>${this.orden_venta.DIRECCION_ALMACEN}</P>
                                </div>
                            </div>
                        </div>
                        <table class="tbl_info">
                            <tr>
                                <td>Autorizó:</td>
                                <td >${this.orden_venta.AUTORIZO}</td>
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
                            <tr>
                                <td>RFC:</td>
                                <td>${this.cliente.RFC}</td>
                            </tr>
                        </table>`;
                        let num_productos = 0, num_unidades = 0, subtotal_general = 0, descuento_general= 0, total_general = 0;
                        num_productos = this.productos.length;
                        this.productos.forEach(producto =>{
                            if(this.orden_venta.STATUS === "ENVIADA" || this.orden_venta.STATUS === "COMPLETADA")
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
                            descuento = parseFloat(producto.DESCUENTO_EFECTIVO ?? 0);
                            if (this.orden_venta.STATUS == "ENVIADA" || this.orden_venta.STATUS == "COMPLETADA")
                                subtotal = parseFloat(producto.PRECIO_VENTA_PUBLICO) * parseFloat(producto.CANTIDAD_ENVIADA);
                            else
                                subtotal = parseFloat(producto.PRECIO_VENTA_PUBLICO) * parseFloat(producto.CANTIDAD_SOLICITADA);

                            console.log(descuento);

                            total = subtotal - (parseFloat(producto.CANTIDAD_ENVIADA ?? producto.CANTIDAD_SOLICITADA) * descuento);
                            // console.log("total",total);

                            descuento_general += producto.CANTIDAD_SOLICITADA * descuento;
                            console.log("descuento_general",descuento_general);

                            subtotal_general += parseFloat(subtotal);
                            // console.log("subtotal_general",subtotal_general);

                            total_general += parseFloat(total);
                            // console.log("total_general",total_general);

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
                                    <td>${ global_numero_a_moneda_mxn(descuento) }</td>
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
                                            ${this.orden_venta.COMENTARIOS}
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
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta orden de venta, contactar a: <span>Science Group S.A. de C.V.</span></p>
                    </div>
                </div>
            </div>`;
            this.orden = orden;
                        
            global_mostrar_modal('nodum-imprimir-odv');
        },

        imprimir: async function () {
            await   $('#orden_venta').printThis({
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


var appModalPrepararOrdenVenta = new Vue({
    el: "#nodum-preparar-odv",
    data: {
        productos: [],
        lista_tipos_cuentas: [],
        almacen_elegido: null,
        cuenta_elegida: null,
        id_orden: 0,
        id_cliente: 0
    },
    mounted: async function () {
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_compra: async function (_id_orden)
        {

            global_mostrar_modal('nodum-preparar-odv');
            let response =  await axios.get(global_apiserver + '/public/nodum/cliente/compra_odv/?id_usuario=' + GLOBAL_ID + '&id_orden=' + _id_orden);
            if(response.data.response == "success")
            {
                this.productos = response.data.data.PRODUCTOS;
                this.almacen_elegido = response.data.data.ALMACEN;
                this.id_cliente = response.data.data.CLIENTE;
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/catalogo/tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },

        validacion_compra: async function () 
        {
            if(this.cuenta_elegida == null){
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
                ID_ALMACEN_SALIDA: this.almacen_elegido,
                STATUS: 'CREADA',
                TIPO_INTENCION_PAGO: this.cuenta_elegida,
                ID_USUARIO: GLOBAL_ID,
                PRODUCTOS: this.productos,
                ID_CARRITO: null,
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
    }
})

var appCuentasCobrar = new Vue({
    el: '#vue-cuentas-cobrar',
    data: {
        //Control de paginación
        cantidades_registros: [5, 10, 15, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 5,
        cantidad_total_registros: 0,
        cantidad_registros: 0,
        busqueda_cuentas: "",
        cuentas: []
    },
    mounted: function ()
    {
        this.get_cuentas();
        this.filtrar_cuentas();
    },
    methods: {
        buscar: async function () {
            this.pagina_actual = 1;
            // this.get_cuentas();
            this.filtrar_cuentas_x_cobrar();
        },
        limpiar_filtro: async function () {
            this.pagina_actual = 1;
            this.get_cuentas();
            this.filtrar_cuentas();
            this.busqueda_cuentas = "";
            $("#filtro-cuentras-x-cobrar").val("")
        },
        formateo_fecha: function(fecha) {
            return global_formato_fecha_dd_mes_anio(fecha);
        },
        formateo_moneda: function(monto) {
            return global_numero_a_moneda_mxn(monto);
        },
        get_cuentas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuentas_x_cobrar/?email='+usuario +'&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = response.data.NUM_CUENTAS
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            this.cuentas = response.data.data;
        },
        filtrar_cuentas: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuentas_x_cobrar/?email='+usuario +'&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);

            if(response.data.response == "success")
            {
                this.cuentas = response.data.data;
                this.cantidad_registros = this.cuentas.length;
            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },
        filtrar_cuentas_x_cobrar: async function () {
            let response = await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuentas_x_cobrar/?email=' + usuario + '&pagina=' + this.pagina_actual + "&busqueda=" + this.busqueda_cuentas);

            if (response.data.response == "success") {
                this.cuentas = response.data.data;
                this.cantidad_registros = this.cuentas.length;
                this.cantidad_total_registros = response.data.NUM_CUENTAS;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
            }
            else {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
            }
        },
        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_cuentas();
        },
        cambiar_cantidad_registros: async function()
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_cuentas();
            //desbloquear_elemento('body');
        },
        mover_pagina: async function(_p)
        {
            //bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cuentas();
            //desbloquear_elemento('body');
        },
        toggle_class: function (elementId, classToRemove, classToAdd = null) 
        {
            const element = document.getElementById(elementId);
            if (element) 
            {
                element.classList.remove(classToRemove);              
                if (classToAdd) 
                {
                    element.classList.add(classToAdd);
                }
            }
        },
        toggle_menu: function()
          {
            this.toggle_class('extra-left', 'info-open');
            this.toggle_class('left-bar', 'd-none');
            this.toggle_class('shop-area-start', 'justify-content-end', 'justify-content-center');
        },
        show_modal_cpc: async function (_id)
        {   
            appModalCuentasCobrar.get_cuenta_cobrar_detallada(_id);
            this.toggle_menu();
        }
    }
});

var appModalCuentasCobrar = new Vue({
    el: "#nodum-imprimir-cpc",
    data: {
        info_cuenta: [],
        ingresos: [],
        monto_total: 0,
        movimientos :[],
    },
    mounted: async function () {
        
    },
    methods: {
        formateo_fecha: function(fecha) {
            return global_formato_fecha_dd_mes_anio(fecha);
        },
        formateo_moneda: function(monto) {
            return global_numero_a_moneda_mxn(monto);
        },
        get_cuenta_cobrar_detallada: async function (_id)
        {
            let response =  await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuenta_x_cobrar/informacion/?id_cuenta=' +_id+'&email='+usuario);
            if(response.data.response == "success")
            {   
                this.info_cuenta = response.data.data;
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            else
            {
                return toastr.error("Error inesperado");
            }

            response =  await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuenta_x_cobrar/ingresos/?id_cuenta=' +_id+'&email='+usuario);
            if(response.data.response == "success")
            {   
                this.ingresos = response.data.data;
                this.monto_total = response.data.monto_total;
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            else
            {
                return toastr.error("Error inesperado");
            }

            response =  await axios.get(global_apiserver + '/public/nodum/cliente/inicio/cuenta_x_cobrar/movimientos/?id_cuenta=' +_id+'&email='+usuario);
            if(response.data.response == "success")
            {   
                this.movimientos = response.data.data;
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
            else
            {
                return toastr.error("Error inesperado");
            }

            await this.mostrar_cuenta_cobrar();
        },
        mostrar_cuenta_cobrar: async function () {
            global_mostrar_modal('nodum-imprimir-cpc');
        },
    },
});