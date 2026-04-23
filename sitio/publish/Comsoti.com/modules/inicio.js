axios.defaults.headers.common['token'] = global_token; // for all requests

var appPopup = new Vue(
{
    el: '#app-popup',
    data:
    {
        mostrarPopup: false
    },

    mounted()
    {
        const primeraCarga = sessionStorage.getItem('primeraCarga');
        if(primeraCarga === null)
        {
            this.mostrarPopup = true;
            sessionStorage.setItem('primeraCarga', 'false');
        }
    },

    methods:
    {
        cerrarPopup()
        {
            this.mostrarPopup = false;
        }
    }
});

var appProductosMasVendidos = new Vue(
{
    el: '#vue-productosmasvendidos',
    data:
    {
        list_productos: [],
        usuario_iniciado: true,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: function()
    {
        this.get_productos();
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },
    methods:
    {
        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        get_productos: async function()
        {
            let response = await axios.get(global_apiserver + `/public/nodum/cliente/inicio/productosmasvendidos/?email=${usuario}&cantidad=6`);
            if(response.data.response == "success")
            {
                this.list_productos = response.data.data;
                if(usuario == "")
                {
                    this.usuario_iniciado = false;
                }
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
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

        agregar_carrito: async function(producto)
        {
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                Swal.fire(
                {
                    title: "Producto agreado",
                    text: "Su producto se agrego a su carrito",
                    icon: "success",
                    timer: 1500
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
    }
});

var appProductosNuevos = new Vue(
{
    el: '#vue-productosnuevos',
    data:
    {
        list_productos: [],
        usuario_iniciado: true,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: function()
    {
        this.get_productos();
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },
    methods:
    {
        get_productos: async function()
        {
            let response = await axios.get(global_apiserver + `/public/nodum/cliente/inicio/productosnuevos/?email=${usuario}&cantidad=6`);
            if(response.data.response == "success")
            {
                this.list_productos = response.data.data;
                if(usuario == "")
                {
                    this.usuario_iniciado = false;
                }
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ruta_a_imagen(nombre_imagen)
        {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },

        agregar_carrito: async function(producto)
        {
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    appProductosMasVendidos.refreshUUID();
                }
                Swal.fire(
                {
                    title: "Producto agreado",
                    text: "Su producto se agrego a su carrito",
                    icon: "success",
                    timer: 1500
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
    }
});

var appProductos = new Vue(
{
    el: '#vue-productos',
    data:
    {
        list_productos: [],
        usuario_iniciado: true,
        producto_carrito: '',
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: function()
    {
        this.get_productos();
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },
    methods:
    {

        ir_login()
        {
            window.location.href = 'login';
        },

        get_productos: async function()
        {
            let response = await axios.get(global_apiserver + `/public/nodum/cliente/inicio/productos/?email=${usuario}&cantidad=8`);
            if(response.data.response == "success")
            {
                this.list_productos = response.data.data;
                if(usuario == "")
                {
                    this.usuario_iniciado = false;
                }
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
            }
            /*
            if(this.list_productos.length !== 0 && usuario === "")
            {
                this.list_productos = this.list_productos.filter(producto => producto.RESTRINGIDO !== 'SI');
            }*/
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

        agregar_carrito: async function(producto)
        {
            this.producto_carrito = this.list_productos.find(prod => prod.ID === producto.ID_PRODUCTO)

            if(this.producto_carrito.RESTRINGIDO === "SI" && usuario === "")
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Producto restringido!',
                    html: 'Este producto no está disponible para el público general, por favor inicie sesión para poder adquirirlo.',
                    allowOutsideClick: false
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.href = './login';
                    }
                });
            }
            else
            {
                const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
                if(response.data.response == "success")
                {
                    if(response.data.UUID_USER_NOT_LOGGED_IN)
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                        appProductosMasVendidos.refreshUUID();
                    }
                    Swal.fire(
                    {
                        title: "Producto agreado",
                        text: "Su producto se agrego a su carrito",
                        icon: "success",
                        timer: 1500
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
            }
        },
    }
});
