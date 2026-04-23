axios.defaults.headers.common['token'] = global_token; // for all requests

var appSearch = new Vue({
    el: '#vue-content',
    data: {
        id_producto: "",
        ruta_global: "",
        detalles_producto: [],
        cantidad: 1,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: function ()
    {
        this.id_producto = global_id_producto;
        this.ruta_global = global_reposerver;
        this.get_detalles_producto();
        this.GLOBAL_ID = GLOBAL_ID || 0;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },
    methods: {
        get_detalles_producto: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/producto/?id_usuario=${this.GLOBAL_ID}&id=${this.id_producto}`);
            if(response.data.response == "success")
            {
                this.detalles_producto = response.data.data
            /*
                if(this.detalles_producto.GENERAL.RESTRINGIDO === "SI" && usuario === "")
                {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Producto restringido!',
                        html: 'Este producto no está disponible para el público general, por favor inicie sesión para poder visualizarlo.',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed)
                        {
                            window.location.href = '../login';
                        }
                    });
                }*/
            }

            let url = window.location.href;
            let partes_url = url.split("/");
            this.id_producto = partes_url.slice(-1)[0];

            if(this.id_producto.includes("?"))
            {
                console.log("entro");
                let urlParams = new URLSearchParams(this.id_producto.split("?")[1]);
                let busqueda = urlParams.get("buscar");
                if(busqueda)
                {
                    window.location.href = `../tienda?buscar=${busqueda}`;
                    return;
                }
            }
        },

        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },

        cambiar_cantidad: async function (valor)
        {
            let nuevo_valor = this.cantidad + parseInt(valor)
            if(nuevo_valor < 1)
            {
                nuevo_valor = 1
            }
            this.cantidad = nuevo_valor
        },

        agregar_productos_carrito: async function()
        {
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ID_PRODUCTO: this.id_producto, CANTIDAD: this.cantidad, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                this.refreshUUID();
                this.cantidad = 1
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
        reescribir_a_uno: function()
        {
            if(this.cantidad < 1)
            {
                this.cantidad = 1
            }
        }
    }
});