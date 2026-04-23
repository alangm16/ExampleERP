axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appLeftColumn = new Vue({
    el: '#vue-left-column',
    data: {
        id_cliente: 0,
        cliente: [],
    },

    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);
        await this.get_data_cliente();
    },
    methods: {
        get_data_cliente: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/cliente_by_id/?id=' + this.id_cliente);
            this.cliente = response.data.data;
        },
    },
});

var appUsuarios = new Vue({
    el: '#view_tab_usuarios',
    data: {
        id_cliente: 0,

        usuarios: [],
        busqueda: "",

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [1,  2, 3, 5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },
    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);

        await this.get_total_usuarios();
        await this.filtrar_usuarios();
    },
    methods: {
        buscar_usuarios: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_usuarios();
            this.get_total_usuarios();
            this.filtrar_usuarios();

            desbloquear_elemento('body');
        },

        ir_inicio_usuarios: async function () 
        {
            this.pagina_actual = 1;
            this.get_total_usuarios(this.busqueda);
        },

        get_total_usuarios: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/usuarios/?busqueda=' + this.busqueda + '&id_cliente=' + this.id_cliente);
            this.total_de_registros = parseInt(response.data.NUM_USUARIOS);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_usuarios: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/usuarios/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.usuarios = response.data.data;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        show_modal_insertar_usuarios: function () 
        {
            appModalUsuarios.limpiar_campos();
            appModalUsuarios.operacion = "insertar";
            appModalUsuarios.id_usuario = 0;

            $("#modal-titulo").html('Agregar usuario');            
            global_mostrar_modal('vue-modal-insertar-editar-usuarios');
        },

        cambiar_cantidad_registros: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_usuarios();
            await this.filtrar_usuarios();
            
            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_usuarios();

            desbloquear_elemento('body');
        },

        eliminar_usuario: async function(_id, _nombre_usuario)
        {
            let th = this;
            global_crear_swalfire_funcion_confirmado("¿Estás seguro qué deseas eliminar este registro?", "Esta acción no se puede deshacer y el usuario: <strong>" + _nombre_usuario +"</strong> no podrá ser recuperado", "warning", "Si, deseo borrarlo",
                async function() {
                    bloquear_elemento('body', '#000000', 0.5, 'primary', 'Procesando');
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/nodum/clientes/usuario/?ID='+_id);
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.busqueda = "";
                    th.ir_inicio_usuarios();
                    th.filtrar_usuarios();
                    desbloquear_elemento('body');  
                }
            );
        },
        restablecer_contraseña_usuario :  async function name(_email) {
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/clientes/delete/usuario/password/');
                let data =  {
                                EMAIL: _email,
                };
                
                let response = null;
                response = await axios.put(request_url, data);

                if (response.data.response == "success")
                {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        },
        show_modal_editar: function(_id, _nombre_usuario, _puesto_usuario, _email_usuario, _telefono_usuario_1, _telefono_usuario_2)
        {
            appModalUsuarios.set_datos_actualizar(_id, _nombre_usuario, _puesto_usuario, _email_usuario, _telefono_usuario_1, _telefono_usuario_2);
            appModalUsuarios.operacion = "editar";
            $("#modal-titulo").html('Actualizar usuario');
            global_mostrar_modal('vue-modal-insertar-editar-usuarios');
        },
        
    },
});

var appModalUsuarios = new Vue({
    el: '#vue-modal-insertar-editar-usuarios',
    data: {
        nombre_usuario: "",
        telefono_usuario_1: "",
        telefono_usuario_2: "",
        email_usuario: "",
        puesto_usuario: "",
        operacion: "",
        id_usuario: 0,
    },
    methods: {
        limpiar_campos: function () 
        {
            this.nombre_usuario = "";
            this.telefono_usuario_1 = "";
            this.telefono_usuario_2 = "";
            this.email_usuario = "";
            this.puesto_usuario = "";
        },

        validar: function()
        {
            let mensaje = null;
            if(this.nombre_usuario == null || this.nombre_usuario.trim() === '')
                return toastr.warning("Debe capturar el nombre del usuario");
            if(this.email_usuario == null || this.email_usuario.trim() === '')
                return toastr.warning("Debe capturar el email del usuario");
            if(this.puesto_usuario == null || this.puesto_usuario.trim() === '')
                return toastr.warning("Debe capturar el puesto del usuario");
            if(this.telefono_usuario_1 == null || this.telefono_usuario_1.trim() === '')
                return toastr.warning("Debe capturar el teléfono del usuario");
            if(mensaje)
                return toastr.warning(mensaje);
        },

        set_datos_actualizar : async function(_id, _nombre_usuario, _puesto_usuario, _email_usuario, _telefono_usuario_1, _telefono_usuario_2)
        {
            this.id_usuario = _id;
            this.nombre_usuario = _nombre_usuario;
            this.telefono_usuario_1 = _telefono_usuario_1;
            this.telefono_usuario_2 = _telefono_usuario_2;
            this.email_usuario = _email_usuario;
            this.puesto_usuario = _puesto_usuario;
            this.operacion = 'editar';
        },
       
        guardar_usuario: async function()
        {
            var th = this;
            if(this.validar())
                return;

            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento("#vue-modal-insertar-editar-usuarios", '#000000', 0.5, 'primary', 'Procesando');
            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/nodum/clientes/usuario/');
                let data =  {
                                ID: this.id_usuario,
                                ID_CLIENTE: appUsuarios.id_cliente,
                                NOMBRE: this.nombre_usuario,
                                TELEFONO_1: this.telefono_usuario_1,
                                TELEFONO_2: this.telefono_usuario_2,
                                EMAIL: this.email_usuario,
                                PUESTO: this.puesto_usuario,
                };
                
                let response = null;
                if(this.operacion == 'insertar')
                    response = await axios.post(request_url, data);
                else
                    if(this.operacion == 'editar')
                        response = await axios.put(request_url, data);
                    else
                        return toastr.error("Operación desconocida");

                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                if (response.data.response == "success")
                {
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
            global_esconder_modal('vue-modal-insertar-editar-usuarios');
            await appUsuarios.filtrar_usuarios();
            desbloquear_elemento("#vue-modal-insertar-editar-usuarios");
            desbloquear_elemento('body');
        },
    }
});

var appPermisosproductos = new Vue({
    el: '#view_tab_permiso_productos',
    data: {
        id_cliente: 0,

        productos: [],
        busqueda: "",

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },
    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);

        await this.get_total_productos(null);
        await this.filtrar_productos();
    },
    methods: {
        buscar_productos: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            this.get_total_productos(this.busqueda);
            this.filtrar_productos();

            desbloquear_elemento('body');
        },

        ir_inicio_productos: async function () {
            this.pagina_actual = 1;
            this.get_total_productos(this.busqueda);
        },

        get_total_productos: async function (_busqueda) {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/all_productos/?busqueda=' + _busqueda + '&id_cliente=' + this.id_cliente);
            this.total_de_registros = parseInt(response.data.data.num_productos);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_productos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/all_productos/?busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}&id_cliente=${this.id_cliente}`);
            this.productos = response.data.data.productos || [];
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        /*get_all_productos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/all_productos/');
            this.productos = response.data.data.productos;
        },*/

        cambiar_cantidad_registros: async function () {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_productos();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_productos();

            desbloquear_elemento('body');
        },

        show_modal_permisos: function () {
            $("#modal-titulo").html('Permisos Generales');
            global_mostrar_modal("vue-modal-permisos-generales");
        },

        show_modal_editar_precio: function (_id, _precio_referencia) {
            appModalPersonalizarPrecio.datos_producto(_id, _precio_referencia);
            appModalPersonalizarPrecio.get_precio_especial(_id);

            $("#modal-titulo").html('Personalizar Precio');
            global_mostrar_modal("modal-personalizar-precio");
        },
    },
});

var appModalPermisosGenerales = new Vue({
    el: '#vue-modal-permisos-generales',
    data: {        
        permisos: [],  
        permiso_cliente: [],
        permisos_values: {},
    },
    mounted: async function () {
        this.id_cliente = parseInt(global_id_cliente);

        await this.permisos_productos();
    },
    methods: {
        limpiar_campos: async function (){
            this.permisos = [];
            this.permiso_cliente = [];
            this.permisos_values = {};
            this.permisos_productos();
        },

        permisos_productos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/permisos/?cliente=${this.id_cliente}`);
            this.permisos = response.data.data;

            this.permisos.forEach(permiso => {
                this.$set(this.permisos_values, permiso.ID, permiso.TIENE_PERMISO);
            });
        },

        guardar_permisos: async function () {
            let datos = [];

            for (const permiso of this.permisos) 
            {
                const id = permiso.ID;
                const valor_seleccionado = parseInt(this.permisos_values[id]);

                if (valor_seleccionado == 0 || valor_seleccionado == 1)
                {
                    datos.push({
                        ID_CLIENTE: this.id_cliente,
                        ID_PERMISO: id,
                        TIENE_PERMISO: valor_seleccionado
                    });
                }
            }

            try
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
        
                let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/clientes/permisos_cliente/', datos);
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                global_esconder_modal("vue-modal-permisos-generales");

                desbloquear_elemento('body');
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al actualizar permisos de usuario:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        }
    }
});

var appModalPersonalizarPrecio = new Vue({
    el: '#modal-personalizar-precio',
    data: {        
        id_producto: 0,
        precio_referencia: 0,
        precio_especial: "",
        precio_anterior: 0,
    },
    mounted: async function () {
        this.id_cliente = parseInt(global_id_cliente);
    },
    methods: {
        limpiar_campos : async function(){
            this.id_producto = 0;
            this.precio_referencia = 0;
            this.precio_especial = "";
            this.precio_anterior = 0;   
        },

        datos_producto : async function(_id, _precio_referencia){
            this.id_producto = _id;
            this.precio_referencia = _precio_referencia;
        },

        get_precio_especial: async function (_id){
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/precios_por_cliente/?cliente=${this.id_cliente}&producto=${_id}`);
            if (response.data.data.length > 0) 
            {
                this.precio_anterior = response.data.data[0].PRECIO_PERSONALIZADO;
            } 
            else 
            {
                this.precio_anterior = 0;
            }
        },

        validar_precio: async function (){
            if (this.precio_especial == "" || this.precio_especial == null || this.precio_especial == undefined) 
            {
                return toastr.warning("No puede estar vacio el campo precio");
            }
            if (isNaN(this.precio_especial))
            {
                return toastr.warning("Debe de ser un numero decimal");
            }
            if (this.precio_especial <= 0)
            {
                return toastr.warning("Debe de ser un numero mayor a cero");
            }
            if(this.precio_referencia != 0 && this.precio_referencia != null && this.precio_referencia != "" && this.precio_referencia != undefined)
            {
                let diferencia = ((this.precio_especial - this.precio_referencia) / this.precio_referencia) * 100;
                    
                if(Math.abs(diferencia) > 20) {                       
                    Swal.fire({
                        title: 'Confirmación',
                        text: `El precio personalizado ${diferencia > 0 ? 'supera el 20%' : 'esta debajo del 20%'} del precio normal. ¿Está seguro de continuar?`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: 'Sí, continuar',
                        cancelButtonText: 'No, cancelar'
                    }).then(result => {
                        if(result.isConfirmed)
                        {
                            this.guardar_precio_especial();
                        }
                        else
                        {
                            this.limpiar_campos();
                            global_esconder_modal("modal-personalizar-precio");
                            return;
                        }
                    });
                    return; 
                }
                this.guardar_precio_especial();
            }
            this.guardar_precio_especial();
        },

        guardar_precio_especial: async function (){
            try
            {
                bloquear_elemento('body', '#000000', 0.2, null, null);
                
                let datos = {
                    ID_CLIENTE: this.id_cliente,
                    ID_PRODUCTO: this.id_producto,
                    PRECIO_PERSONALIZADO: this.precio_especial
                };
                let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/clientes/precio_personalizado_producto/', datos);
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
                global_esconder_modal("modal-personalizar-precio");
                this.limpiar_campos();
                await appPermisosproductos.get_total_productos(null);
                await appPermisosproductos.filtrar_productos();
                desbloquear_elemento('body');
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al asignar el precio especial al cliente:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
                this.limpiar_campos();
            }
        }
    }
});

var appCotizaciones = new Vue({
    el: '#view_tab_cotizaciones',
    data: {
        id_cliente: 0,

        cotizaciones: [],
        busqueda: "",

        total_de_registros: 0,
        total_de_paginas: null,
        cantidad_de_registros: [5, 10, 25, 50, 100],
        registros_elegidos: 10,
        pagina_actual: 1,
    },
    mounted: async function(){
        this.id_cliente = parseInt(global_id_cliente);

        await this.get_total_cotizaciones(null);
        await this.filtrar_cotizaciones();
    },
    methods: {
        buscar_cotizaciones: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_cotizaciones();
            this.get_total_cotizaciones(this.busqueda);
            this.filtrar_cotizaciones();

            desbloquear_elemento('body');
        },

        ir_inicio_cotizaciones: async function () 
        {
            this.pagina_actual = 1;
            this.get_total_cotizaciones(this.busqueda);
        },

        get_total_cotizaciones: async function (_busqueda) 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/cotizaciones/cotizacion_cliente/?id_cliente=' + this.id_cliente + '&busqueda=' + _busqueda);
            this.total_de_registros = parseInt(response.data.data.num_cotizaciones);
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
        },

        filtrar_cotizaciones: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/nodum/clientes/cotizaciones/cotizacion_cliente/?id_cliente=${this.id_cliente}&busqueda=${this.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.registros_elegidos}`);
            this.cotizaciones = response.data.data.cotizaciones;
            this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;

            $(".scrollable-card-perfil-view").scrollTop(0);
        },

        cambiar_cantidad_registros: async function () 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_cotizaciones();
            await this.filtrar_cotizaciones();

            desbloquear_elemento('body');
        },

        mover_pagina: async function (_p) 
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_cotizaciones();

            desbloquear_elemento('body');
        },

        agregar_cotizacion: function () 
        {
            $("#id_cliente").val(this.id_cliente);
            $('#form-cargar-id-cliente').attr("action", "./?view=nodum_clientes-agregar-cotizacion");
            document.querySelector('#form-cargar-id-cliente').submit();
        },

        show_modal_ver_pdf: function (_id) 
        {
            appModalCotizacion.ver_detalle_cotizacion(_id);
        },
    },
});

var appModalCotizacion = new Vue({
    el: '#imprimir-cotizacion',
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
            let response =  await axios.get(GLOBAL_APISERVER + '/private/nodum/clientes/cotizaciones/cotizacion_detalle/?id_cotizacion=' + _id);
            
            if(response.data.response == "success")
            {
                this.orden_venta = response.data.data.cotizacion[0];
                this.cliente = response.data.data.cliente[0];
                this.productos = response.data.data.producto;
                await this.mostrar_cotizacion();
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');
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
                        <p class="text-center aclaracion_pedido">Para cualquier duda sobre esta cotización, contactar a: <span>${this.orden_venta.NEGOCIO}</span></p>
                    </div>
                </div>
            </div>`;
           this.orden = orden;
        
            $("#imprimir-cotizacion").modal("show");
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