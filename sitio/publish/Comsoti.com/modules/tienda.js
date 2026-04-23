axios.defaults.headers.common['token'] = global_token; // for all requests

let app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categorias: [],
        categoria_actual: '',
        busqueda: '',
        tipo_orden: 'nuevos',
        producto_carrito: '',
        productos: [],
        productos_total: [],
        pagina: 1,
        total_registros: 0,
        total_de_paginas: 0,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10
    },
    mounted: async function()
    {
        this.busqueda = search_text
        this.get_categorias();
        this.get_total_productos();
        this.filtrar_productos();
        this.GLOBAL_ID = GLOBAL_ID || 0;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        const primeraCarga = sessionStorage.getItem('primeraCarga');
        if(primeraCarga)
        {
            sessionStorage.removeItem('primeraCarga');
        }
    },
    methods:
    {
        get_categorias: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/categorias/`)
            if(response.data.response == "success")
            {
                this.categorias = response.data.data;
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

        get_total_productos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}`)
            if(response.data.response !== 'success')
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
            }

            this.total_registros = response.data.data.total;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_productos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}&orden=${this.tipo_orden}&pagina=${this.pagina}&registros_pagina=${this.cantidad_registros_elegida}`)
            if(response.data.response !== 'success')
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
            }
            else
            {
                this.productos = response.data.data.result;
            }
        },

        cambiar_cantidad_registros: async function()
        {
            this.ir_inicio_productos();
            await this.filtrar_productos();
        },

        ir_inicio_productos: async function()
        {
            this.pagina = 1;
            await this.get_total_productos();
        },

        mover_pagina: async function(pagina)
        {
            this.pagina = pagina
            await this.filtrar_productos();
        },

        asignar_categoria: async function(nombreCategoria)
        {
            if(this.categoria_actual === nombreCategoria)
            {
                this.categoria_actual = ''
            }
            else
            {
                this.categoria_actual = nombreCategoria
            }
            this.ir_inicio_productos();
            await this.filtrar_productos();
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
            this.producto_carrito = this.productos.find(prod => prod.ID === producto.ID_PRODUCTO)

            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                Swal.fire(
                {
                    title: "Producto agregado",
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
        ir_login()
        {
            window.location.href = 'login';
        },
    }
});