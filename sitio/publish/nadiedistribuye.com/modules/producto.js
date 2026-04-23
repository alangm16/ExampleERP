axios.defaults.headers.common['token'] = global_token; // for all requests


let app = new Vue({
    el: '#app-producto',
    data: {
        detalles_producto: {},
        caracteristicas_producto: [],
        categorias_producto: [],
        id_producto: null,
        cantidad: 1
    },
    mounted: async function () {
        console.log("mounted producto");
        this.get_producto();
    },
    methods: {
        get_producto: async function () {
            let url = window.location.href;
            let wawa = url.split("/");
            this.id_producto = wawa.slice(-1)[0];

            if (this.id_producto.includes("?")) 
            {
                let urlParams = new URLSearchParams(this.id_producto.split("?")[1]);
                console.log("Parámetros de búsqueda detectados:", Object.fromEntries(urlParams.entries()));

                let busqueda = urlParams.get("buscar");
                window.location.href = `../libros?buscar=${busqueda}`;
                return;
            }

            if (isNaN(this.id_producto)) 
            {
                global_crear_swalfire_redireccion_general("Error", "No se encontró el producto", "error", "Ok", "../inicio");
            } else {
                try {
                    let response = await axios.get(`${global_apiserver}/public/nodum/producto/?id=${this.id_producto}`);

                    if (response.data.response === "success") {
                        this.detalles_producto = response.data.data.GENERAL;
                        this.caracteristicas_producto = response.data.data.CARACTERISTICAS;
                        this.categorias_producto = response.data.data.CATEGORIAS;
                        if (this.detalles_producto === false) {
                            global_crear_swalfire_redireccion_general("Error", "No se encontró el producto", "error", "Ok", "../inicio");
                        }
                    } else {
                        global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
                    }
                } catch (error) {
                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Ok");
                }
            }
        },
        agregar_carrito: async function(producto)
        {
            let response;
        
            if(GLOBAL_ID == '') 
            {
                window.location = "../login"
                // response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${null}`, producto);
            }
            else
            {
                response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}`, producto)
            }
        
            if(response.data.response == "success") 
            {
                Swal.fire({
                title: "Producto agreado",
                text: "Su producto se agrego a su carrito",
                icon: "success",
                timer: 1500
                });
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
        ruta_a_imagen(nombre_imagen) {
            return global_reposerver + "/nodum/inventario-productos/" + nombre_imagen;
        },
        cambiar_cantidad: async function (valor) {
            console.log(valor);
            let nuevo_valor = this.cantidad + parseInt(valor)
            if(nuevo_valor < 1) {
                nuevo_valor = 1   
            }
            this.cantidad = nuevo_valor
        }
    }
});
