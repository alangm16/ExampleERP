axios.defaults.headers.common['token'] = global_token; // for all requests

let app = new Vue({
  el: '#vue-content',
  data: {
    id_carrito: null,
    limite_pagina: 10,
    pagina: 1,
    total_registros: 0,
    total_de_paginas: 0,
    productos: [],
    subtotal: 0,
    cargando: false,
    tipo_cliente: null,
    guardado: false,
    descuentos: {},
    descuento: 0,
    tipo_pago: "CONTADO",
    porcentaje_fijo_descuento: 0,
    uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
  },
  mounted: async function() {
    this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    await this.get_carrito();
    // await this.get_tipo_cliente();
    await this.get_descuento();
    this.aplicar_descuento();
  },
  computed: {
        porcentaje_descuento()
        {
            return (this.porcentaje_fijo_descuento * 100).toFixed(2);
        },
    },

  methods: {
    get_carrito: async function() {
        try
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`);

            if(response.data.response == "success")
            {
                this.productos = response.data.data.INFO_CARRITO;
                this.subtotal = response.data.data.SUBTOTAL;  
                if(this.productos && this.productos.length > 0 )
                {
                    this.id_carrito = this.productos[0].ID_CARRITO;
                }
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
        }
        catch (error) {
            console.log(error);
        }
    },

    get_tipo_cliente: async function() 
    {
        const response = await axios.get(`${global_apiserver}/public/nodum/cliente/tipo_cliente/?id_usuario=${GLOBAL_ID}`);

        if(response.data.response === "success")
        {
            this.tipo_cliente = response.data.data[0].TIPO_CLIENTE;
        }
        else
        {
            this.tipo_cliente = null;
            global_crear_swalfire_sin_accion("Error", "No se pudo obtener el tipo de cliente", "error", "Ok");
            window.location = "./inicio";
        }
    },

    get_descuento: async function()
    {
        const response = await axios.get(`${global_apiserver}/public/nodum/cliente/tipo_descuento/?id_usuario=${GLOBAL_ID}`);

        if(response.data.response === "success")
        {
            this.descuentos = response.data.data[0];
        }
        else
        {
            global_crear_swalfire_sin_accion("Error", "No se pudo obtener el descuento", "error", "Ok");
            // window.location = "./inicio";
        }
    },

    aplicar_descuento: function()
    {
        const tipo_descuento = this.tipo_pago === "CONTADO" ? this.descuentos.DESCUENTO_CONTADO : this.descuentos.DESCUENTO_CREDITO;

        this.porcentaje_fijo_descuento = parseFloat(tipo_descuento) / 100 || 0;
        this.descuento = 0;

        if(this.productos && this.productos.length > 0)
        {
            this.productos.forEach(producto =>
            {
                const descuento_unitario = producto.PRECIO_REFERENCIA * this.porcentaje_fijo_descuento;
                producto.DESCUENTO_TOTAL = (producto.CANTIDAD * descuento_unitario).toFixed(2);
                this.descuento += parseFloat(producto.DESCUENTO_TOTAL);
            });
        }
    },

    cotizar: async function()
    {
        this.guardado = true;
        bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Guardando cotización...");
        document.body.style.overflow = 'hidden';
        document.querySelector('html').style.overflow = 'hidden';

        let response = await axios.put(`${global_apiserver}/public/nodum/carrito/validar_y_actualizar/?id_usuario=${GLOBAL_ID}`, this.productos);

        console.log(this.productos);

        if(response.data.response !== "success")
        {
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", "Ok");
            desbloquear_pagina();
            this.guardado = false;
        }
        else
        {
            response = await axios.post(`${global_apiserver}/public/nodum/carrito/cotizar/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}&tipo_pago=${this.tipo_pago}`);

            if(response.data.response == "success")
            {
                desbloquear_pagina();
                Swal.fire(
                {
                    icon: 'success',
                    title: response.data.title,
                    text: response.data.response,
                    html: response.data.message,
                    confirmButtonText: 'Ok',
                    timer: 3000,
                }).then((_result) =>
                {
                    bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Redirigiendo...");
                    window.location.replace(`${ref_rel}perfil_cliente`);
                });
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
                desbloquear_pagina();
                this.guardado = false;
            }
        }
    },

    eliminar_producto: async function(_id_carrito, _id_producto)
    {
        try
        {
            let response;
            if(GLOBAL_ID)
            {
                response = await axios.delete( `${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&id_usuario=${GLOBAL_ID}`, { withCredentials: true } );
            }
            else
            {
                const value = `; ${document.cookie}`;
                const cookies = {};
                const cookieArray = value.split("; ");
                for(let i = 0; i < cookieArray.length; i++)
                {
                    const [key, value] = cookieArray[i].split("=");
                    if(key && value)
                    {
                        cookies[decodeURIComponent(key.trim())] = decodeURIComponent(
                            value.trim()
                        );
                    }
                }
                const cookie = cookies["UUID_USER_NOT_LOGGED_IN"];
                response = await axios.delete( `${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&cookie=${cookie}`, { withCredentials: true } );
            }
            if(response.data.response === "success")
            {
                Swal.fire(
                {
                    title: "Producto eliminado",
                    text: "El producto se ha eliminado del carrito.",
                    icon: "success",
                    timer: 1500,
                });
                await this.get_carrito();
                this.aplicar_descuento();
            }
            else
            {
                Swal.fire(
                {
                    icon: "error",
                    title: "¡Algo salió mal!",
                    html: response.data.message,
                });
            }
        }
        catch (error)
        {
            console.error("Error eliminando producto:", error);
            Swal.fire(
            {
                icon: "error",
                title: "Error",
                text: "No se pudo eliminar el producto. Por favor, intenta nuevamente.",
            });
        }
    },

    actualizar_cantidad: async function(index, operation){
        let producto = this.productos[index];
        let cantidad = parseInt(producto.CANTIDAD);
    
        if(operation === 'dec' && cantidad > 1)
        {
            cantidad--;
        }
        else if (operation === 'inc') {
            cantidad++;
        }
    
        producto.CANTIDAD = cantidad;
        producto.TOTAL = cantidad * parseInt(producto.PRECIO_REFERENCIA);
        this.recalcular_subtotal();
        this.aplicar_descuento();
        await this.actualizar_carrito_automaticamente();
    },
    actualizar_cantidad_manualmente: async function(event, index) {
        let producto = this.productos[index];
        let cantidad = parseInt(event.target.value);
   
        if (cantidad < 1 || isNaN(cantidad)) {
            cantidad = 1;
        }
   
        producto.CANTIDAD = cantidad;
        producto.TOTAL = cantidad * parseInt(producto.PRECIO_REFERENCIA);
        this.recalcular_subtotal();
        this.aplicar_descuento();
        await this.actualizar_carrito_automaticamente();
      
     
    },
    actualizar_carrito_automaticamente: async function () {
        const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${GLOBAL_ID}`, this.productos)
        if(response.data.response != "success")
         {
            Swal.fire({
                icon: 'error',
                title: '¡Algo salió mal!',
                html: response.data.message
            });
        } 
    },
    actualizar_carrito: async function(){
    
        const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${GLOBAL_ID}`, this.productos)
        if(response.data.response == "success")
          {
          Swal.fire({
            title: "Carrito actualizado",
            text: "El carrito se ha actualizado correctamente.",
            icon: "success",
            timer: 1500
          }).then((result) => {
            window.location = "./inicio";
          });
        }
        else {
            Swal.fire({
                icon: 'error',
                title: '¡Algo salió mal!',
                html: response.data.message
            });
        }  
    },
    ruta_a_imagen(nombre_imagen) {
        return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
    },
    recalcular_subtotal: function() {
      let subtotal_nuevo = 0
      for(producto of this.productos) {
        subtotal_nuevo += producto.TOTAL
      }
  
      this.subtotal = subtotal_nuevo
      this.aplicar_descuento();
    },

    comprar: async function()
    {
        appModalOrdenVenta.get_compra(this.id_carrito);
    },

    eliminar_carrito: async function()
    {
        global_crear_swalfire_funcion_confirmado("Eliminaras el carrito ", "¿Estas seguro de elimnar el carrito?", "question", "Sí, eliminar",this.confirmar_eliminacion_carrito, null)
    },

    confirmar_eliminacion_carrito: async function () 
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
    },
    // hacer_pedido: async function()
    // {
    //     let response = await axios.put(`${global_apiserver}/public/nodum/carrito/validar_y_actualizar/?id_usuario=${GLOBAL_ID}`, this.productos);

    //     if(response.data.response !== "success")
    //     {
    //         Swal.fire({
    //             icon: 'error',
    //             title: '¡Algo salió mal!',
    //             html: response.data.message
    //         });
    //         return;
    //     }

    //     global_mostrar_modal('modal-preparar-pedido');
    //     document.getElementById("modal-preparar-pedido").style.display = "block";;
    //     $("#modal-preparar-pedido").show();
    // }
    }
})

var appModalPedido = new Vue({
    el: "#modal-preparar-pedido",
    data: {
        direccion: {},
        datos_contacto: {TIPO: "ENVÍO"},
        tipos_recepcion: [
            {
                ID: "ENVÍO",
                TEXTO: "Recibir en mi casa"
            },
            {
                ID: "PICKUP",
                TEXTO: "Recoger en sucursal"
            },
        ],
        lista_almacenes:[],
        sucursal_elegida: null,
        modal_pedidos_abierto: true,
        guardado:false
    },
    mounted: async function () {
        await this.get_all_almacenes();
    },
    methods: {
        get_all_almacenes: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/inventario/all_almacenes/`);
            if (response.data.response !== "success") {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo falló al cargar la página!',
                    html: response.data.message
                }).then((result) => {
                    window.location = "/";
                });;
            }
            this.lista_almacenes = response.data.data;
        },
        cerrar_modal: function()
        {

            $("#modal-preparar-pedido").hide();
            Vue.nextTick(() => {
                th.validations[th.num_steps -1].updateFieldStatus("dropzone", "NotValidated");
                th.dropzone_excel.disable();
                toastr.error(errorMessage);
                th.dropzone_excel.element.classList.add('dropzone-danger');
            });
            
        },
        // guardar_pedido: async function()
        // {
        //     if(!this.datos_contacto.NOMBRE_CLIENTE || !this.datos_contacto.TELEFONO || !this.datos_contacto.EMAIL)
        //     {
        //         Swal.fire({
        //             icon: 'warning',
        //             title: 'Datos incompletos',
        //             text: 'Por favor, completa los datos de contacto.'
        //         });
        //         return;
        //     }

        //     if(this.datos_contacto.TIPO === "ENVÍO" && (!this.direccion.CALLE || !this.direccion.CALLE_1 || !this.direccion.CALLE_2 || !this.direccion.CODIGO_POSTAL || !this.direccion.COLONIA || !this.direccion.ESTADO || !this.direccion.MUNICIPIO || !this.direccion.NUMERO_EXTERNO || !this.direccion.INDICACIONES || !this.direccion.REFERENCIAS))
        //     {
        //         Swal.fire({
        //             icon: 'warning',
        //             title: 'Datos incompletos',
        //             text: 'Por favor, completa la dirección de envío.'
        //         });
        //         return;
        //     }

        //     if(this.datos_contacto.TIPO === "PICKUP" && !this.sucursal_elegida)
        //     {
        //         Swal.fire({
        //             icon: 'warning',
        //             title: 'Datos incompletos',
        //             text: 'Por favor, selecciona un almacén para recoger el pedido.'
        //         });
        //         return;
        //     }

        //     let data = {
        //         DIRECCION: this.direccion,
        //         DATOS_CONTACTO: this.datos_contacto,
        //         ID_CARRITO: app.id_carrito,
        //         ID_ALMACEN: this.sucursal_elegida
        //     };

        //     this.guardado = true;
        //     bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Guardando pedido...");
        //     document.body.style.overflow = 'hidden';
        //     document.querySelector('html').style.overflow = 'hidden';

        //     let response = await axios.post(`${global_apiserver}/public/nodum/carrito/pedido/`, data, {withCredentials: true,});

        //     if(response.data.response === "success")
        //     {
        //         desbloquear_pagina();
        //         Swal.fire(
        //         {
        //             icon: 'success',
        //             title: '¡Pedido registrado!',
        //             text: 'Tu pedido se ha registrado exitosamente con el número de orden: ' + response.data.data,
        //             timer: 3000,
        //         }).then((_result) =>
        //         {
        //             const id_orden = response.data.data;
        //             bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Redirigiendo...");
        //             window.location.replace(`${ref_rel}pago?orden=${id_orden}`);
        //         });
        //     }
        //     else
        //     {
        //         Swal.fire(
        //         {
        //             icon: 'error',
        //             title: '¡Algo salió mal!',
        //             html: response.data.message,
        //             timer: 6000,
        //         }).then((_result) =>
        //         {
        //             window.location.reload();
        //         });
        //     }
        // },
    }
})

var appModalOrdenVenta = new Vue({
    el: "#nodum-preparar-odv",
    data: {
        productos: [],
        lista_tipos_cuentas: [],
        almacen_elegido: null,
        cuenta_elegida: null,
        id_cliente: 0,
        id_carrito: 0,
        bloqueado:false
    },
    mounted: async function () {
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_compra: async function (_id_carrito)
        {

            global_mostrar_modal('nodum-preparar-odv');
            let response =  await axios.get(global_apiserver + '/public/nodum/carrito/compra/?id_usuario=' + GLOBAL_ID + '&id_carrito=' + _id_carrito);
            if(response.data.response == "success")
            {   
                this.productos = response.data.data.PRODUCTOS;
                this.almacen_elegido = response.data.data.ALMACEN;
                this.id_cliente = response.data.data.CLIENTE;
                this.id_carrito = _id_carrito;

                global_mostrar_modal('nodum-imprimir-odv');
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
            if(this.cuenta_elegida == null)
            {
                global_crear_swalfire_sin_accion("Selecciona tipo de pago", "Debes de elegir un tipo de pago para realizar tu compra", "warning", 'Ok');
                return
            }
            let faltantes = this.productos.some(producto => (producto.CANTIDAD - producto.EXISTENCIAS) > 0);
            if(faltantes > 0)
            {
                global_crear_swalfire_funcion_confirmado("¿Deseas realizar el pedido?", "Tienes productos faltantes. ¿Aún así deseas continuar?", "question", "Sí, comprar",this.confirmar_compra, null)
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
                ID_CARRITO: this.id_carrito,
            };

            this.guardado = true;
            bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Guardando pedido...");
            document.body.style.overflow = 'hidden';
            document.querySelector('html').style.overflow = 'hidden';

            let response =  await axios.post(global_apiserver + '/public/nodum/compra/confirmar_compra/', data);
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./inicio", 2500)
            }
            else if(response.data.response == "error")
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
        },
        pregunta_cotizacion: async function () 
        {
            global_crear_swalfire_funcion_confirmado("¿Deseas realizar una cotización? ", "Tienes productos en el carrito. ¿Quieres cotizarlos?", "question", "Sí, cotizar", app.cotizar, null)
        }
    }
})
