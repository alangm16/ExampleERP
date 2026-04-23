axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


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

        propina: 0,
        cantidad_porcentaje: 0,
        propina_es_porcentaje: false,
        propina_agregada: false,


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
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,
        
    },
    watch:
    {
        subtotal: function(_val)
        {
            if(this.carrito.length == 0)
                this.subtotal = 0;
            this.total_general = _val;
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
        th= this;
        window.addEventListener('beforeunload', this.confirmar_salida);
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
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/agregar_a_carrito_retomado/');
            request_url.searchParams.append("id_producto", _id_producto);
            request_url.searchParams.append("id_almacen", _id_almacen);
            request_url.searchParams.append("cantidad", cantidad);
            if(this.id_carrito){
                request_url.searchParams.append("id_carrito", this.id_carrito);
            }

            let response = await axios.get(request_url);
            let respuesta = response.data;

            bloquear_elemento('body', '#000000', 0.2, null, null);
            desbloquear_elemento('body');
            if (respuesta.response == "success") 
            {
                this.producto_existencia = true;

                if (producto) 
                {
                    producto.CANTIDAD++;
                    respuesta.data.CANTIDAD = producto.CANTIDAD;
                    this.cantidad_productos++;
                    this.subtotal += parseFloat(producto.PRECIO_VENTA);
                } 
                else 
                {
                    respuesta.data.CANTIDAD = 1;
                    this.cantidad_productos++;
                    this.subtotal += parseFloat(respuesta.data.PRECIO_VENTA);
                    this.carrito.push(respuesta.data);
                }
            }    
            else if (respuesta.response == "warning") 
            {
                this.producto_existencia = false;
                Swal.fire({
                    title: "¡Atención!",
                    text: respuesta.message,
                    icon: respuesta.response,
                    confirmButtonText: "Aceptar"
                });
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
                this.operacion_modal = this.global_permitir_descuentos? "descuento" : "propina";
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
            this.get_all_productos(this.sucursal_sesion);
            this.get_all_categorias();
            this.get_all_cuentas_transferencia();

            let re2 = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/almacenbyid/?a='+this.sucursal_sesion);
            this.sucursal_sesion_label = re2.data.almacen.NOMBRE_ALMACEN;

            this.obtener_carritos();

            await this.get_estado_caja_abierta();
            await appModalGenerarFactura.get_emisor();

        },

        continuar_sesion_pv: async function ()
        {
            if (this.sucursal_sesion == "") {
                return;
            }
            
            this.get_all_productos(this.sucursal_sesion);
            this.get_all_categorias();
            this.get_all_cuentas_transferencia();
            let re3 = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/almacenbyid/?a='+this.sucursal_sesion);
            this.sucursal_sesion_label = re3.data.almacen.NOMBRE_ALMACEN;
            this.obtener_carritos();

            await this.get_estado_caja_abierta();
            await appModalGenerarFactura.get_emisor();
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
            let th = this;

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/productos/?p='+th.pagina_actual+"&a="+_id_almacen)
            th.productos = response.data.data;
            th.total_registros = response.data.total;
            const productos_por_pagina = 18;
            th.total_de_paginas = Math.ceil(th.total_registros / productos_por_pagina);
            
        },
        buscar_productos: async function(resetPage = true){
            if (resetPage) this.pagina_actual = 1
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/productos/?p='+this.pagina_actual+"&a="+this.sucursal_sesion+"&c="+this.filtro_categoria+"&busqueda="+this.busqueda.trim());
            this.productos = response.data.data;
            const productos_por_pagina = 18; 
            this.total_registros = response.data.total || 0;
            this.total_de_paginas = Math.ceil(this.total_registros / productos_por_pagina);

            if (response.data.sku === 1){
                let producto = response.data.data[0];

                await this.agregar_a_carrito(producto.ID_PRODUCTO, this.sucursal_sesion)

                if (this.producto_existencia && this.producto_existencia == true){
                    toastr.success("SKU encontrado, ¡Producto agregado al carrito!");
                }

                this.limpiar_filtros();
            }
            document.getElementById("input-busqueda")?.focus();

        },
        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.buscar_productos(false);
            desbloquear_elemento('body');
        },
        limpiar_filtros: function(){
            this.pagina_actual = 1;
            this.filtro_categoria = "";
            this.busqueda = "";
            this.buscar_productos();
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
            
            if(this.CNT_GRL_PERMISO_FACTURACION && this.STATUS_EMISOR && this.CNT_GRL_PERMISO_FACTURACION)
            {
                global_mostrar_modal('modal-solicitar-factura')
            }
            else
            {
                if(this.VNT_POS_FLUJO_COBRO == 'SLIM')
                {
                    this.seleccionar_operacion_modal('metodo_pago');
                    global_mostrar_modal('modal-cobro2');
                }
                else
                {
                    global_mostrar_modal('modal-cobro');
                }
                
            }
            
        },
        
        verificar_descuentos: function() {
            if (this.global_permitir_descuentos && this.permiso_vendedor_descuentos) {
                for (const producto of this.carrito) {
                    if (producto.DESCUENTO === "agregar" || producto.DESCUENTO === "editar") {
                        toastr.error("Aún hay descuentos pendientes por aplicar " + producto.NOMBRE_PRODUCTO);
                        return true; // Indica que hay descuentos pendientes
                    }
                    if (producto.DESCUENTO == "descuento_aplicado")
                        this.operacion_modal = "propina";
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
            if(this.id_carrito){
                this.agregar_a_carrito_retomado(_id_producto, _id_almacen);
                return true;
            }

            let cantidad = 0;
            let producto = this.carrito.find(c => c.ID_PRODUCTO === _id_producto);

            if (producto) 
            {
                cantidad = producto.CANTIDAD + 1;
                document.getElementById("input-busqueda")?.focus();
            } 
            else 
            {
                cantidad = 1;                 
            }

            // Consulta servicio para saber si podemos agregar al carrito
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/agregar_a_carrito/');
            request_url.searchParams.append("id_producto", _id_producto);
            request_url.searchParams.append("id_almacen", _id_almacen);
            request_url.searchParams.append("cantidad", cantidad);
            if(producto && producto.DESCUENTO == "descuento_aplicado")
            {
                if(producto.TIPO_DESCUENTO == "cantidad")
                {
                    request_url.searchParams.append("descuento", producto.CANTIDAD_DESCUENTO);
                    request_url.searchParams.append("tipo_descuento", producto.TIPO_DESCUENTO);
                }
                else if(producto.TIPO_DESCUENTO == "porcentaje")
                {
                    request_url.searchParams.append("descuento", producto.PORCENTAJE_DESCUENTO);
                    request_url.searchParams.append("tipo_descuento", producto.TIPO_DESCUENTO);
                }

            }

            let response = await axios.get(request_url);
            let respuesta = response.data;

            bloquear_elemento('body', '#000000', 0.2, null, null);
            desbloquear_elemento('body');
            if (respuesta.response == "success") 
            {
                this.producto_existencia = true;

                if (producto) 
                {
                    producto.CANTIDAD++;
                    respuesta.data.CANTIDAD = producto.CANTIDAD;
                    this.cantidad_productos++;
                    //redondear hacia arriba a dos decimales el producto
                    let subtotal_producto = parseFloat(respuesta.data.PRECIO_VENTA);
                    // subtotal_producto = Math.ceil(subtotal_producto * 100) / 100;
                    this.subtotal = parseFloat(subtotal_producto) + parseFloat(this.subtotal);
                    //console.log(parseFloat(subtotal_producto));
                } 
                else 
                {
                    //si el usuario tiene permisos de descuento y la sucursal tiene permisos de descuento se agrega el producto con la propiedad de descuento
                    if(this.global_permitir_descuentos && this.permiso_vendedor_descuentos)
                    {
                        respuesta.data.DESCUENTO = null;
                        respuesta.data.PORCENTAJE_DESCUENTO = 0;
                        respuesta.data.CANTIDAD_DESCUENTO = 0;
                        respuesta.data.PRECIO_DESCUENTO = 0;
                        respuesta.data.TIPO_DESCUENTO = "cantidad";
                    }
                    
                    respuesta.data.CANTIDAD = 1;
                    this.cantidad_productos++;
                    this.subtotal = parseFloat(respuesta.data.PRECIO_VENTA) + parseFloat(this.subtotal);
                    //console.log(parseFloat(respuesta.data.PRECIO_VENTA));
                    //redondear hacia arriba a dos decimales el subtotal
                    // this.subtotal = Math.ceil(this.subtotal * 100) / 100;
                    this.carrito.push(respuesta.data);
                    document.getElementById("input-busqueda")?.focus();
                }
            } 
            else if (respuesta.response == "warning") 
            {
                this.producto_existencia = false;
                Swal.fire({
                    title: "¡Atención!",
                    text: respuesta.message,
                    icon: respuesta.response,
                    confirmButtonText: "Aceptar"
                });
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
            await this.realizar_pago();
            desbloquear_elemento('body');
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
                            RECIBIDO: this.recibido_efectivo > 0? this.recibido_efectivo : this.subtotal,
                            ALMACEN: this.sucursal_sesion,
                            ID: this.id_usuario == '' ? undefined : this.id_usuario,
                            FOLIO_VOUCHER: this.recibido_efectivo > 0 ? undefined : this.recibido_tarjeta,
                            ID_CARRITO: this.id_carrito,
                            MONTO_PROPINA: this.propina,
            };

            if (this.porcentaje_descuento) 
            {
                data.PORCENTAJE_DESCUENTO = this.porcentaje_descuento;
            } 
            else if (this.cantidad_descuento) 
            {
                data.PORCENTAJE_DESCUENTO = this.cantidad_descuento;
            }

            // ↓↓↓ Agrega esto ↓↓↓
            if (this.operacion_modal === 'tarjeta') {
                data.DESCRIPCION_TIPO_PAGO = this.tipo_tarjeta === 'credito' ? 'CREDITO' : 'DEBITO'; // Mapea el valor al formato esperado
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

            if(this.id_carrito)
            { // Si es un carrito retomado se ejecuta acción correspondiente
                let response = await axios.post(request_url_1, data)

                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            }
            else
            { // Si es un carrito nuevo se ejecuta todo el proceso
                let response = await axios.post(request_url, data)
                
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

                    
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                }
                //Despliegue de información del procesamiento de venta (error, de cuidado o exitosa)

                // Swal.fire({
                //     title: response.data.title,
                //     html: response.data.message,
                //     icon: response.data.response,
                //     showCancelButton: false,
                //     confirmButtonColor: '#3085d6',
                //     confirmButtonText: 'OK'
                // });

                /* ****************************************************************
                NO BORRAR ESTE CÓDIGO COMENTADO
                ==== SE DESCOMENTARÁ AL ARRANCAR LAS PRIMERAS ENTREGAS DEL DESASTRE EN KUBOTIX ===
                if (response.data.response == "success") 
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
                **************************************************************** */
            }            
            
            


            //Limpieza para otra venta nueva
            this.nombre_carrito = "";
            this.id_carrito = null;
            this.cantidad_productos = 0;
            this.subtotal = 0;
            this.carrito= [];
            this.limpiarmodals();
            $('#modal-cobro').modal('hide')
            $('#modal-cobro2').modal('hide')
            await this.obtener_carritos();
            await this.get_all_productos(this.sucursal_sesion);
            await this.get_all_cuentas_transferencia();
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
            this.solicitud_factura = _necesita_factura;            
            global_esconder_modal('modal-solicitar-factura');
            if(!_necesita_factura && this.VNT_POS_FLUJO_COBRO == "SLIM")  
            {
                this.seleccionar_operacion_modal("metodo_pago");
                global_mostrar_modal('modal-cobro2');
            }
            else
            {
                global_mostrar_modal('modal-cobro');
            }
        },
        showModalmodal_cobro2: async function()
        {
            if(this. global_permitir_descuentos && this.permiso_vendedor_descuentos)
            {
                this.verificar_descuentos();
            }
            else
            {
                if(this.VNT_POS_FLUJO_COBRO == "SLIM")
                    this.operacion_modal = "metodo_pago";
                else
                    this.operacion_modal = "propina";
            }
            
            if(this.opcion_cliente =="Buscar")
            {
                if(this.id_usuario == '')
                    return toastr.warning("Debes seleccionar un cliente");

                // Revisar por que se quito
                // if(this.operacion_modal == "descuento")
                //     $("#modal-titulo").html('Aplicar descuento');
                // else if(this.operacion_modal == "propina")
                //     $("#modal-titulo").html('Agregar propina');

                if(this.solicitud_factura)
                {                    
                    if(this.info_usuario_resultados.RFC == null || this.info_usuario_resultados.RFC == '')
                        return toastr.warning("Debes agregar un RFC");
                    if(this.info_usuario_resultados.RAZON_SOCIAL == '')
                        return toastr.warning("Debes agregar una razón social");
                    if(this.info_usuario_resultados.CLAVE_CODIGO_POSTAL == '')
                        return toastr.warning("Debes agregar un código postal");
                    if(this.info_usuario_resultados.CLAVE_REGIMEN_FISCAL == null)
                        return toastr.warning("Debes agregar un régimen fiscal");
                    if(this.info_usuario_resultados.CLAVE_USO_CFDI == null)
                        return toastr.warning("Debes agregar un uso de CFDI");
                    
                    let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/pos/actualizar/usuario/', this.info_usuario_resultados);                
                    if(response.data.response == "success")
                    {                        
                        toastr.success(response.data.message);
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'Confirmar')
                    }
                }

                $('#modal-cobro').modal('hide');
                if(this.VNT_POS_FLUJO_COBRO == "SLIM")
                    this.operacion_modal = "metodo_pago";
                $('#modal-cobro2').modal('show');
            }
            else if(this.opcion_cliente =="Registrar")
            {
                if(this.usuario.nombre == '')
                    return toastr.warning("Debes agregar un nombre");
                if(this.usuario.email == '')
                    return toastr.warning("Debes agregar un correo");

                // Si solicito la factura validará los datos
                if(this.solicitud_factura)
                {
                    this.usuario.factura = true;
                    if(this.usuario.RFC == '')
                        return toastr.warning("Debes agregar un RFC");
                    if(this.usuario.razon_social == '')
                        return toastr.warning("Debes agregar una razón social");
                    if(this.usuario.codigo_postal == '')
                        return toastr.warning("Debes agregar un código postal");
                    if(this.usuario.regimen_fiscal == '')
                        return toastr.warning("Debes agregar un régimen fiscal");
                    if(this.usuario.uso_cfdi == '')
                        return toastr.warning("Debes agregar un uso de CFDI");
                }

                let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/pos/registrar/usuario/', this.usuario);
                response = response.data
                if(response.response == "success")
                {
                    this.id_usuario = response.data.ID;
                    this.info_usuario_resultados = response.data;
                    toastr.success(response.message);
                    
                    $('#modal-cobro').modal('hide');
                    if(this.VNT_POS_FLUJO_COBRO == "SLIM")
                        this.operacion_modal = "metodo_pago";
                    $('#modal-cobro2').modal('show');
                }
                else
                {
                    toastr.error(response.message);
                }
            }

            appModalTicket.solicitud_factura = this.solicitud_factura;
            appModalTicket.id_cliente = this.id_usuario;
        },
        limpiarmodals: function(){
            this.cantidad_descuento = 0;
            this.porcentaje_descuento = 0;
            this.total_general = this.subtotal;
            this.operacion_modal = this.global_permitir_descuentos? "descuento" : 'propina';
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
        },

        omitir_propina()
        {
            this.propina = 0;
            this.cantidad_porcentaje = 0;
            this.propina_agregada = false;
        },

        agregar_propina()
        {
            if(this.propina_es_porcentaje)
            {
                if(parseFloat(this.cantidad_porcentaje) > 0 && parseFloat(this.cantidad_porcentaje) <= 100) 
                {
                    this.propina = parseFloat(this.total_general) * (this.cantidad_porcentaje / 100);
                    this.total_general += parseFloat(this.propina);
                } 
            }
            else if(this.propina && !isNaN(parseFloat(this.propina)))
            {
                this.total_general += parseFloat(this.propina);
            }
            this.propina_agregada = true;
        },

        aplicar_descuento: function() {
            if (this.tipo_descuento === 'porcentaje' && parseFloat(this.porcentaje_descuento) > 0) 
            {
                const descuentoPorcentaje = parseFloat(this.porcentaje_descuento);
                const descuento = (parseFloat(this.total_general) * descuentoPorcentaje) / 100;
                this.total_general -= descuento;
            } 
            else if (this.tipo_descuento === 'cantidad' && parseFloat(this.cantidad_descuento) > 0)
            {
                const descuentoCantidad = parseFloat(this.cantidad_descuento);
                this.total_general -= descuentoCantidad;
            }
        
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
            else if(this.operacion_modal == 'propina')
            {
                $("#modal-titulo").html('Agregar propina');
                if(this.tipo_descuento === 'porcentaje' && parseFloat(this.porcentaje_descuento) > 0)
                {
                    if(this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
                    {
                        if(parseFloat(this.porcentaje_descuento) <= parseFloat(this.maximo_descuento_vendedor))
                        {
                            this.total_general = (parseFloat(this.subtotal) * ( 1 - parseFloat(this.porcentaje_descuento) / 100));                            
                        }
                    }
                    else
                    {
                        this.operacion_modal = 'descuento';
                        toastr.error("No tienes permisos para asignar ningún tipo de descuento");
                    }
                }
                

                /*
                if(parseFloat(this.porcentaje_descuento) > 0)
                {
                    if(this.permiso_vendedor_descuentos && this.global_permitir_descuentos)
                        if(parseFloat(this.porcentaje_descuento) <= parseFloat(this.maximo_descuento_vendedor))
                            this.total_general = (parseFloat(this.subtotal) * ( 1 - parseFloat(this.porcentaje_descuento) / 100));
                    else
                    {
                        this.operacion_modal = 'descuento';
                        toastr.error("No tienes permisos para asignar ningún tipo de descuento");
                    }
                }*/
                
                if (this.tipo_descuento === 'cantidad' && parseFloat(this.cantidad_descuento) > 0) 
                {
                    let maximo_descuento_vendedor = parseFloat(this.total_general) * (parseFloat(this.maximo_descuento_vendedor) / 100);
                
                    if (this.permiso_vendedor_descuentos && this.global_permitir_descuentos) 
                    {
                        if (parseFloat(this.cantidad_descuento) <= parseFloat(maximo_descuento_vendedor)) 
                        {
                            let cantidad_descuento = parseFloat(this.cantidad_descuento);
                
                            this.total_general = parseFloat(this.subtotal) - cantidad_descuento;
                
                            let porcentaje_descuento = (cantidad_descuento / parseFloat(this.subtotal)) * 100;
                
                            porcentaje_descuento = parseFloat(porcentaje_descuento.toFixed(4));
                
                            this.cantidad_descuento = porcentaje_descuento;
                        } 
                        else 
                        {
                            this.operacion_modal = 'descuento';
                            toastr.error("No tienes permisos para asignar ningún tipo de descuento");
                        }
                    } 
                }
            }
            else if(this.operacion_modal == 'metodo_pago')
            {  
                $("#modal-titulo").html('Método de pago');               
                this.agregar_propina();                    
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
                                        $ ${(producto.CANTIDAD * producto.PRECIO_UNITARIO).toFixed(2)}<br>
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
                                        ${ticket_general.MONTO_PROPINA !== '0.00' ? `+ Propina: ${ticket_general.MONTO_PROPINA.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                        ${ticket_general.TOTAL_IMPUESTOS !== '0.00' ? `+ Total impuestos: ${ticket_general.TOTAL_IMPUESTOS.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}<br>` : ''}
                                        <b>Total:</b> ${(parseFloat(ticket_general.TOTAL) + parseFloat(ticket_general.MONTO_PROPINA)).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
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
                JsBarcode(`#barcode`, ticket_general.NO_RECIBO, {
                    format: "CODE128",
                    displayValue: false,
                    height: parseInt(factor_tamanio*70),
                    width: parseInt(factor_tamanio*3),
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
            try
            {
                let response_ticket = await axios.post(GLOBAL_APISERVER + `/private/kubotix/ventas/bitacora/envio_ticket/?id=${id_ticket}&email=${this.email}`);

                if(response_ticket.data.response == 'success')
                {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "Envío de ticket exitoso.",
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
