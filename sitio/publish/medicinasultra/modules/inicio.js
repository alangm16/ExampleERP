axios.defaults.headers.common['token'] = "36ccb15e53dab717908508d5a727371805e"; // for all requests
// axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSeccion = new Vue({
    el: '#seccion',
    data: {
        
    },
    mounted: function ()
    {
       this.seccion("Productos frecuentes");
    },
    methods: {
        seccion: function(_nombre_seccion)
        {
            appContent.seccion_content(_nombre_seccion);
        },
    }
});

var appProductosMasVendidos = new Vue({
    el: '#vue-productosmasvendidos',
    data: {
        list_productos: [],
        usuario_iniciado: true,
    },
    mounted: function ()
    {
        this.get_productos();
    },
    methods: {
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
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ruta_a_imagen(nombre_imagen) 
        {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
        agregar_carrito: async function(producto)
        {
            if(!GLOBAL_ID) {
                window.location = "./login"
            }
        
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}`, producto)
            if(response.data.response == "success") {
                Swal.fire({
                title: "Producto agreado",
                text: "Su producto se agrego a su carrito",
                icon: "success",
                timer: 1500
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
    }
});

var appProductosNuevos = new Vue({
    el: '#vue-productosnuevos',
    data: {
        list_productos: [],
        usuario_iniciado: true,
    },
    mounted: function ()
    {
        this.get_productos();
    },
    methods: {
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
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },

        ruta_a_imagen(nombre_imagen) 
        {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
        agregar_carrito: async function(producto)
        {
            if(!GLOBAL_ID) {
                window.location = "./login"
            }
        
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}`, producto)
            if(response.data.response == "success") {
                Swal.fire({
                title: "Producto agreado",
                text: "Su producto se agrego a su carrito",
                icon: "success",
                timer: 1500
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
    }
});

var appProductos = new Vue({
    el: '#vue-productos',
    data: {
        list_productos: [],
        usuario_iniciado: true,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: function ()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        this.get_productos();
    },
    methods: {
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
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },
        verificar_imagen: async function(nombre_imagen, _index_producto) {
            let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            
            try {
              const response = await fetch(url, { method: "HEAD" });
              this.list_productos[_index_producto].EXISTE_IMAGEN = response.ok; // Si el código de respuesta es 200, la imagen existe
            } catch (error) {
                this.list_productos[_index_producto].EXISTE_IMAGEN = false; // Si hay un error, asumimos que no existe
            }
          },
    
        ruta_a_imagen(nombre_imagen, _index_producto)
        {
            this.verificar_imagen(nombre_imagen, _index_producto);
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
        agregar_carrito: async function(producto)
        {
            if(!GLOBAL_ID) {
                window.location = "./login"
            }
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`,{ ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success") {
                localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                this.refreshUUID();
                Swal.fire({
                title: "Producto agregado",
                text: "Su producto se agrego a su carrito",
                icon: "success",
                timer: 1500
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
        refreshUUID: function()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },
    }
});

/*var appCarrusel = new Vue({
    el: '#vue-carrusel-productosnuevos',
    data: {
        lista_productos: [],
        usuario_iniciado: true,
        Indx: 0,
    },
    
    mounted: function ()
    {
        this.get_productos();
    },
    methods: {
        get_productos: async function()
        {   
            let response = await axios.get(global_apiserver + `/public/nodum/cliente/inicio/productosnuevos/?email=${usuario}&cantidad=10`);
            if(response.data.response == "success")
            {

                this.lista_productos = response.data.data.filter(p =>
                    p.IMAGEN
                );
                //this.lista_productos = response.data.data

                /*this.lista_productos.forEach(product => {
                    this.verificar_imagen(product.IMAGEN, product.ID)
                });

                if(usuario == "")
                {
                    this.usuario_iniciado = false;
                }

            }
            else
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, response.data.response, "Ok");
            }
        },
        
        verificar_imagen: async function(nombre_imagen, _index_producto) {
            let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            
            try {
              const response = await fetch(url, { method: "HEAD" });
              this.lista_productos[_index_producto].EXISTE_IMAGEN = response.ok; // Si el código de respuesta es 200, la imagen existe
            } catch (error) {
                this.lista_productos[_index_producto].EXISTE_IMAGEN = false; // Si hay un error, asumimos que no existe
            }
        },
    
        ruta_a_imagen(nombre_imagen, _index_producto)
        {   
            this.verificar_imagen(nombre_imagen, _index_producto);
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
    }
});*/