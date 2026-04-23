axios.defaults.headers.common['token'] = global_token; // for all requests


let app = new Vue({
  el: '#vue-content',
  data: {
    categorias: [],
    proveedores: [],
    categoria_actual: '',
    proveedor_actual: '',
    busqueda: '',
    tipo_orden: '',
    productos: [],
    pagina: 1,
    total_registros: 0,
    total_de_paginas: 0,
    GLOBAL_ID: null,
    cantidades_registros: [10, 25, 50, 100],
    cantidad_registros_elegida: 10
  },
  mounted: async function() {
    this.busqueda = search_text
    this.get_filtros();
    this.get_total_productos();
    this.filtrar_productos();
    this.GLOBAL_ID = GLOBAL_ID;
  },
  methods: {
    buscar_productos: async function()
    {
        this.get_total_productos();
        this.filtrar_productos();
    },
    get_filtros: async function() 
    {
        const response = await axios.get(`${global_apiserver}/public/nodum/ecomm/filtros/`)
        this.categorias = response?.data?.data?.CATEGORIAS || [];
        this.proveedores = response?.data?.data?.PROVEEDORES || [];

        if(response.data.response !== "success")
        {
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
        }
    },

    get_total_productos: async function()
    {
        let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias/?busqueda=${this.busqueda}&categoria=${this.categoria_actual}&proveedor=${this.proveedor_actual}`)
        this.total_registros = response.data.data.total;
        this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.total_registros / this.cantidad_registros_elegida) : 1;

        if(response.data.response !== 'success') 
        {
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
        }
    },

    filtrar_productos: async function()
    {
        let response = await axios.get(`${global_apiserver}/public/nodum/productos/busqueda/existencias/?busqueda=${this.busqueda}&categoria=${this.categoria_actual}&proveedor=${this.proveedor_actual}&orden=${this.tipo_orden}&pagina=${this.pagina}&registros_pagina=${this.cantidad_registros_elegida}`)
        this.productos = response.data.data.result;

        if(response.data.response !== 'success') 
        {
            global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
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
        if(this.categoria_actual === nombreCategoria) {
            this.categoria_actual = ''
        }
        else {
            this.categoria_actual = nombreCategoria
        }
        
        this.ir_inicio_productos();
        await this.filtrar_productos();
    },
    agregar_carrito: async function(producto)
    {
        let response;
        if(GLOBAL_ID == '') 
        {
            window.location = "./login"
            // response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${null}`, producto);
        }
        else
        {
            response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}`, producto)
        }
        
        if(response.data.response == "success") {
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

    ruta_a_imagen(nombre_imagen) 
    {
        return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
    },
  }
})