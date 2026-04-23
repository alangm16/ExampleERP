axios.defaults.headers.common['token'] = global_token; // for all requests
var window_location = (this.window.location.href);


var appProducto = new Vue({
    el: '#vue-producto',
    data: {
        
        id_producto: "",
        ruta_global: "",
        detalles_producto: [],
        caracteristicas: [],
        cantidad: 1,
        nav_details: ["active", ""],
        nav_descripcion: ["unactive", "d-none"],
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function ()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        var global_id_producto = window_location.lastIndexOf('/') !== -1 ? window_location.substring(window_location.lastIndexOf('/') + 1) : window_location;
        this.id_producto = global_id_producto;
        this.ruta_global = global_reposerver;
        await this.get_detalles_producto();
    },
    methods: {
        get_detalles_producto: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/producto/?id=${this.id_producto}&id_usuario=${GLOBAL_ID}`);

            if(response.data.data.GENERAL != false)
            {
                this.detalles_producto = response.data.data.GENERAL;
                this.caracteristicas = response.data.data.CARACTERISTICAS;
                this.detalles_producto.CATEGORIA = response.data.data.CATEGORIAS[0].NOMBRE_CORTO_CATEGORIA ?? [];
                for (let i = 0; i < this.caracteristicas.length; i++) {
                    switch (this.caracteristicas[i].CARACTERISTICA){
                        case "Autor":
                            this.caracteristicas[i].ICON = "bi bi-person-circle";
                        break

                        case "Editorial":
                            this.caracteristicas[i].ICON = "bi bi-building";
                        break

                        case "Idioma":
                            this.caracteristicas[i].ICON = "bi bi-globe";
                        break

                        case "Paginas":
                            this.caracteristicas[i].ICON = "bi bi-file-earmark";
                        break
                        
                        case "Publicacion":
                            this.caracteristicas[i].ICON = "bi bi-calendar3";
                        break

                        case "Dimensiones":
                            this.caracteristicas[i].ICON = "bi bi-aspect-ratio";
                        break

                        default:
                            this.caracteristicas[i].ICON = "bi bi-info-circle";
                            break
                    }
                    
                }
            }else{  
                window.location.replace(window_location.slice(0, window_location.lastIndexOf('/')).replace("producto", "libreria/"));
            }
        },
        cambiar_cantidad: async function (valor) {
            let nuevo_valor = this.cantidad + parseInt(valor)
            if(nuevo_valor < 1) {
                nuevo_valor = 1   
            }
            this.cantidad = nuevo_valor
        },
        agregar_productos_carrito: async function(producto)
        {
            this.cantidad = 1;

            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, producto);
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                this.refreshUUID();
                Swal.fire({
                    title: this.detalles_producto.NOMBRE_PRODUCTO,
                    text: '¡Producto agregado correctamente!',
                    imageUrl: this.detalles_producto.IMAGEN ? global_public_repo.replace('/public', '/nodum/inventario-productos/') + this.detalles_producto.IMAGEN : '../assets/images/no-image-available.png',
                    imageWidth: 100,
                    showConfirmButton: false,
                    position: 'bottom-end',
                    timer: 1000,
                    animation: true,
                    customClass: 'swal-small',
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

        cambiar_nav: async function (nav) {
            if (nav == "nav-details"){
                this.nav_details = ["active", ""];
                this.nav_descripcion = ["unactive", "d-none"];
            }else{
                this.nav_details = ["unactive", "d-none"];
                this.nav_descripcion = ["active", ""];
            }

        },

        refreshUUID: function()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        },
    },
});
