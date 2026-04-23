axios.defaults.headers.common['token'] = global_token; // for all requests


let appCarrito = new Vue({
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
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function () {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        await this.get_carrito();

    },
    methods: {
        get_carrito: async function()
        {
            try
            {
                let response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`);

                if(response.data.response === "success")
                {
                    this.productos = response.data.data.INFO_CARRITO;
                    this.subtotal = response.data.data.SUBTOTAL;
                    if(this.productos && this.productos.length > 0)
                    {
                        this.id_carrito = this.productos[0].ID_CARRITO;
                    }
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
            }
            catch (error)
            {
                console.error("Error fetching carrito:", error);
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
            producto.TOTAL = cantidad * parseInt(producto.PRECIO_REFERENCIA);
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
            producto.TOTAL = cantidad * parseInt(producto.PRECIO_REFERENCIA);
            this.recalcular_subtotal()
        },

        actualizar_carrito: async function()
        {
            try
            {
                let response;
                if(GLOBAL_ID)
                {
                    response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${GLOBAL_ID}`, this.productos); }
                else
                {
                    const value = `; ${document.cookie}`;
                    const cookies = {};
                    const cookieArray = value.split('; ');

                    for(let i = 0; i < cookieArray.length; i++)
                    {
                        const [key, value] = cookieArray[i].split('=');
                        if(key && value)
                        {
                            cookies[decodeURIComponent(key.trim())] = decodeURIComponent(value.trim());
                        }
                    }

                    const cookie = cookies["UUID_USER_NOT_LOGGED_IN"];

                    response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?cookie=${cookie}`, this.productos);
                }
                if(response.data.response === "success")
                {
                    Swal.fire(
                    {
                        title: "Carrito actualizado",
                        text: "El carrito se ha actualizado correctamente.",
                        icon: "success",
                        timer: 1500
                    }).then(() => { window.location = "./perfil_cliente"; });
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
            }
            catch (error)
            {
                console.error("Error actualizando carrito:", error);
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo actualizar el carrito. Por favor, intenta nuevamente.'
                });
            }
        },

        ruta_a_imagen(nombre_imagen)
        {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },

        recalcular_subtotal: function()
        {
            let subtotal_nuevo = 0
            for(producto of this.productos)
            {
                subtotal_nuevo += producto.TOTAL
            }
            this.subtotal = subtotal_nuevo
        },

        comprar: async function()
        {
            appModalPedido.get_compra(this.id_carrito);
        },

        eliminar_carrito: async function()
        {
            global_crear_swalfire_funcion_confirmado("Eliminaras el carrito ", "¿Estas seguro de elimnar el carrito?", "question", "Sí, eliminar", this.confirmar_eliminacion_carrito, null)
        },

        confirmar_eliminacion_carrito: async function()
        {
            try
            {
                let response;
                if(GLOBAL_ID)
                {
                    response = await axios.post(`${global_apiserver}/public/nodum/carrito/eliminar_carrito/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}`);
                }
                else
                {
                    const value = `; ${document.cookie}`;
                    const cookies = {};
                    const cookieArray = value.split('; ');

                    for(let i = 0; i < cookieArray.length; i++)
                    {
                        const [key, value] = cookieArray[i].split('=');
                        if(key && value)
                        {
                            cookies[decodeURIComponent(key.trim())] = decodeURIComponent(value.trim());
                        }
                    }

                    const cookie = cookies["UUID_USER_NOT_LOGGED_IN"];

                    response = await axios.post(`${global_apiserver}/public/nodum/carrito/eliminar_carrito/?id_carrito=${this.id_carrito}&cookie=${cookie}`);
                }

                if(response.data.response === "success")
                {
                    global_crear_swalfire_redireccion_general(
                        response.data.title,
                        response.data.message,
                        response.data.response,
                        "OK",
                        "./tienda",
                        3000
                    );
                    await this.get_carrito();
                }
                else
                {
                    global_crear_swalfire_sin_accion(
                        response.data.title,
                        response.data.message,
                        "error",
                        'Ok'
                    );
                }
            }
            catch (error)
            {
                console.error("Error eliminando carrito:", error);
                global_crear_swalfire_sin_accion(
                    "Error",
                    "No se pudo eliminar el carrito. Por favor, intenta nuevamente.",
                    "error",
                    'Ok'
                );
            }
        },

        hacer_pedido: async function()
        {
            let response = await axios.put(`${global_apiserver}/public/nodum/carrito/validar_y_actualizar/?id_usuario=${GLOBAL_ID}`, this.productos);

            if(response.data.response !== "success")
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
                return;
            }

            window.location.href = './checkout';
        }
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
        sucursal_elegida: null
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
        },

        // guardar_pedido: async function()
        // {
        //     let data = {
        //         DIRECCION: this.direccion,
        //         DATOS_CONTACTO: this.datos_contacto,
        //         ID_CARRITO: appCarrito.id_carrito,
        //         ID_ALMACEN: this.sucursal_elegida
        //     };

        //     let response = await axios.post(`${global_apiserver}/public/nodum/carrito/pedido/`, data,{
        //         withCredentials: true
        //     });
            
        //     global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./inicio", 2500)
        // }
    }
})