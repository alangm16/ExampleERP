axios.defaults.headers.common['token'] = global_token; // for all requests


let app = new Vue({
  el: '#vue-content',
  data: {
    categorias: [],
    proveedores: [],
    categoria_actual: '',
    proveedor: '',
    busqueda: '',
    tipo_orden: 'nuevos',
    productos: [],
    sugerencias: [],
    pagina: 1,
    total_registros: 0,
    total_de_paginas: 0,
    GLOBAL_ID: null,
    cantidades_registros: [10, 25, 50, 100],
    cantidad_registros_elegida: 10,
    uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    global_reposerver: typeof global_reposerver !== 'undefined' ? global_reposerver : '',
    cargando: false
  },
  mounted: async function() {
    this.busqueda = search_text
    this.get_categorias();
    this.get_proveedores();
    this.filtrar_productos();
    this.GLOBAL_ID = GLOBAL_ID;
    this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    if(typeof global_reposerver !== 'undefined')
    {
        this.global_reposerver = global_reposerver;
    }
  },
  methods: {
    get_categorias: async function() {
        try
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/categorias/`)
            if(response.data.response == "success")
            {
                this.categorias = response.data.data;  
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

    get_proveedores: async function() {
        try
        {
          const response = await axios.get(`${global_apiserver}/public/nodum/proveedores/`)
            if(response.data.response == "success")
            {
                this.proveedores = response.data.data;  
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

    get_total_productos: async function()
    {
            let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}&proveedor=${this.proveedor}`);
            if(response.data.response === "success")
            {
                this.total_registros = response.data.data.total;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message
                });
            }
    },

    filtrar_productos: async function ()
    {
        this.cargando = true;
        const response = await axios.get(
            `${global_apiserver}/public/nodum/productos/busqueda/?id_usuario=${GLOBAL_ID}&busqueda=${this.busqueda}&categoria=${this.categoria_actual}&proveedor=${this.proveedor}&orden=${this.tipo_orden}&pagina=${this.pagina}&registros_pagina=${this.cantidad_registros_elegida}`
        );
        this.cargando = false;

        if(response.data.response === "success")
        {
            this.productos = response.data.data.result;
            this.total_registros = response.data.data.total;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_registros / this.cantidad_registros_elegida) : 1;
            this.productos.forEach((producto, index) => {
                this.$set(producto, 'EXISTE_IMAGEN', false);
                if(producto.IMAGEN) {
                    this.verificar_imagen(producto.IMAGEN, index);
                }
            });
        }
        else
        {
            Swal.fire({
                icon: "error",
                title: "¡Algo salió mal!",
                html: response.data.message,
            });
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
    },

    mover_pagina: async function(pagina) {
        this.pagina = pagina
        await this.filtrar_productos();
    },

    asignar_filtro: async function (nombre, tipo) {
        if (tipo === "CATEGORIA") {
            this.categoria_actual = (this.categoria_actual === nombre) ? "" : nombre;
        } else if (tipo === "PROVEEDOR") {
            this.proveedor = (this.proveedor === nombre) ? "" : nombre;
        }

        this.busqueda = "";
        this.ir_inicio_productos();
        await this.filtrar_productos();
    },

    verificar_imagen: async function(nombre_imagen, _index_producto) {
        if(!nombre_imagen || _index_producto === undefined) {
            if(_index_producto !== undefined) {
                this.productos[_index_producto].EXISTE_IMAGEN = false;
            }
            return;
        }
        let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        try {
          const response = await fetch(url, { method: "HEAD" });
          if(_index_producto < this.productos.length) {
              this.productos[_index_producto].EXISTE_IMAGEN = response.ok;
          }
        } catch (error) {
            if(_index_producto < this.productos.length) {
                this.productos[_index_producto].EXISTE_IMAGEN = false;
            }
        }
    },

    ruta_a_imagen(nombre_imagen, _index_producto)
    {
        if(nombre_imagen) {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        }
        return "";
    },
    agregar_carrito: async function(producto)
    {
        if(!GLOBAL_ID) {
            window.location = "./login"
        }

        bloquear_pagina('#000', 0.2, 'Agregando producto al carrito. Por favor, espere...');

    try {
        
        const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`,{ ...producto, id_usuario: this.GLOBAL_ID, uuid: this.uuid });
        if(response.data.response == "success") 
        {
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
        }} catch (error) {
        } finally {
            // Desbloquear la página
            desbloquear_pagina();
        }      
    },
    ir_login()
    {
        window.location.href = 'login';
    },
    refreshUUID: function()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },
  }
})