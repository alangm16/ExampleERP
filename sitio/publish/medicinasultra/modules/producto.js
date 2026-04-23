axios.defaults.headers.common['token'] = "36ccb15e53dab717908508d5a727371805e"; // for all requests
// axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-content',
    data: {
        id_producto: "",
        ruta_global: "",
        detalles_producto: [],
        cantidad: 1,
        GLOBAL_ID: null,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        imagen_existe: false,
    },
    mounted: async function ()
    {
        this.id_producto = global_id_producto;
        this.ruta_global = global_reposerver;
        await this.get_detalles_producto();
        this.GLOBAL_ID = GLOBAL_ID || 0;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        this.ruta_a_imagen();
        //this.corregir_redireccion();
    },
    methods: {
        verificar_imagen: async function(nombre_imagen) {
            let url = global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
            console.log(url);
            try
            {
                const response = await fetch(url, { method: "HEAD" });
                this.imagen_existe = response.ok;
            }
            catch (error) {
                this.imagen_existe = false;
            }
          },
    
        ruta_a_imagen()
        {
            if(this.detalles_producto.GENERAL.IMAGEN)
            {
                this.verificar_imagen(this.detalles_producto.GENERAL.IMAGEN);
                return global_reposerver + "/nodum/inventario-productos/" + this.detalles_producto.GENERAL.IMAGEN;
            }
            else
                return "";
            
        },
        get_detalles_producto: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/producto/?id_usuario=${GLOBAL_ID}&id=${this.id_producto}`);
            if(response.data.response == "success")
            {
                this.detalles_producto = response.data.data;
                localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                this.refreshUUID();
            }

            let url = window.location.href;
            let partes_url = url.split("/");
            this.id_producto = partes_url.slice(-1)[0];

            if(this.id_producto.includes("?"))
            {
                let urlParams = new URLSearchParams(this.id_producto.split("?")[1]);
                let busqueda = urlParams.get("buscar");
                if(busqueda)
                {
                    window.location.href = `../tienda?buscar=${busqueda}`;
                    return;
                }
            }

            if(isNaN(this.id_producto))
            {
                global_crear_swalfire_redireccion_general("Error", "No se encontró el producto", "error", "Ok", "../inicio");
            }

            if(response.data.response !== 'success' || !this.detalles_producto.GENERAL)
            {
                window.location.href = "../tienda";
            }
        },
        /*corregir_url: function(url)
        {
            return url.replaceAll('/producto/', '/');
        },*/
        /*corregir_redireccion: function()
        {
            document.body.addEventListener('click', (event) =>
            {
                const target = event.target;
                if(target.tagName === 'A' && target.href.includes('/producto/'))
                {
                    event.preventDefault();
                    const nuevaUrl = this.corregir_url(target.href);
                    window.location.href = nuevaUrl;
                }
            });
        },*/
        cambiar_cantidad: async function (valor) {
            let nuevo_valor = this.cantidad + parseInt(valor)
            if(nuevo_valor < 1) {
                nuevo_valor = 1   
            }
            this.cantidad = nuevo_valor
        },
        agregar_productos_carrito: async function() {
            if(!GLOBAL_ID) {
                window.location = "../login"
            }

            console.log(this.cantidad)
            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ID_PRODUCTO: this.id_producto, CANTIDAD: this.cantidad, id_usuario: this.GLOBAL_ID, uuid: this.uuid });

            if(response.data.response == "success") {
                this.cantidad = 1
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
        reescribir_a_uno: function () {
            if(this.cantidad < 1) {
                this.cantidad = 1
            }
        },
        refreshUUID: function()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },
        formatear_fecha: function(fecha) 
        {  
            if (!fecha) 
            {
                return ''
            }
            const [year, month, day] = fecha.split('-')
            return `${day}/${month}/${year}`
        },
    }
});