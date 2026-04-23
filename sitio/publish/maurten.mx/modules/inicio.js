axios.defaults.headers.common['token'] = global_token; // for all requests

var appInicio = new Vue(
{
    el: '#vue-inicioproductos',
    data:
    {
        list_productos: [],
        usuario_iniciado: true,
        producto_carrito: '',
        es_produccion: window.location.hostname.includes("dev.clevertechnology.com.mx"),
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },

    mounted: function()
    {
        this.get_productos();
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
    },

    watch:
    {
        list_productos:
        {
            handler()
            {
                this.$nextTick(() =>
                {
                    $('.owl-carousel').owlCarousel('destroy');
                    $('.owl-carousel').owlCarousel(
                    {
                        nav: false,
                        dots: true,
                        margin: 20,
                        loop: false,
                        responsive:
                        {
                            0:
                            {
                                items: 2
                            },

                            480:
                            {
                                items: 2
                            },
                            768:
                            {
                                items: 3
                            },
                            992:
                            {
                                items: 4
                            },
                            1200:
                            {
                                items: 4,
                                nav: true
                            }
                        }
                    });
                });
            },
            deep: true,
            immediate: true
        }
    },
    methods:
    {
        formatear_precio: function(valor)
        {
            if(typeof valor !== 'number')
            {
                valor = Number(valor);
            }
            if (isNaN(valor)) return '';
            return valor.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },

        get_productos: async function()
        {
            const esProduccion = window.location.hostname.includes("dev.clevertechnology.com.mx");

            const products_ids = esProduccion ?  [38270, 38273, 38253, 38275] : [13925, 13926,  13923, 13928]; 
            

            const response = await axios.get(`${global_apiserver}/public/nodum/inicio/multiples_productos/?ids=${products_ids.join(',')}`);
            if(response.data.response === "success")
            {
                this.list_productos = products_ids.map(id => response.data.data.find(p => p.ID == id)).filter(p => p).map(p => ({
                ...p,
                PRODUCTO_AGOTADO: Number(p.PRODUCTO_AGOTADO || 0)
                }));
                if(usuario === "")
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

        validar_pickup_carrito: function(productos_carrito, nuevo_producto)
        {
            if(!productos_carrito || !Array.isArray(productos_carrito) || productos_carrito.length === 0)
            {
                return true;
            }

            const nuevo_id = nuevo_producto.ID || nuevo_producto.id_producto;

            const productos_diferentes = productos_carrito.filter(p => parseInt(p.ID_PRODUCTO, 10) !== parseInt(nuevo_producto.ID, 10));
            
            if(productos_diferentes.length === 0)
            {
                return true;
            }

            const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
            const productos_sin_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 0);
            const nuevo_permite_pickup = parseInt(nuevo_producto.PERMITE_PICKUP, 10) === 1;

            if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
            {
                return false;
            }

            if(productos_sin_pickup.length > 0 && nuevo_permite_pickup)
            {
                return false;
            }

            return true;
        },

        agregar_carrito: async function(producto)
        {
            // Obtener el producto completo de la lista para tener todos los datos
            const producto_completo = this.list_productos.find(p => p.ID == producto.ID_PRODUCTO);
            
            if (!producto_completo) {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo encontrar la información del producto.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Validar si el producto está agotado
            if(this.esta_agotado(producto_completo))
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Producto agotado',
                    text: 'Este producto está agotado y no se puede agregar al carrito.',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false
                });
                return;
            }

            const carrito = (appCarritoHeader && appCarritoHeader.productos) ? appCarritoHeader.productos : [];
            
            const producto_para_validar = {
                ID: producto_completo.ID,
                id_producto: producto_completo.ID,
                PERMITE_PICKUP: producto_completo.PERMITE_PICKUP,
                NOMBRE_PRODUCTO: producto_completo.NOMBRE_PRODUCTO
            };

            if(!this.validar_pickup_carrito(carrito, producto_para_validar))
            {
                const productos_diferentes = carrito.filter(p => {
                    const id_carrito = parseInt(p.ID_PRODUCTO, 10);
                    const id_nuevo = parseInt(producto_completo.ID, 10);
                    return id_carrito !== id_nuevo;
                });
                
                const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
                const nuevo_permite_pickup = parseInt(producto_completo.PERMITE_PICKUP, 10) === 1;
                
                let mensaje = '';
                if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
                {
                    mensaje = `No puedes agregar "${producto_completo.NOMBRE_PRODUCTO}" porque ya tienes productos que solo permiten pickup en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                }
                else
                {
                    mensaje = `No puedes agregar "${producto_completo.NOMBRE_PRODUCTO}" porque ya tienes productos de envío a domicilio en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                }
                
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'No se puede agregar el producto',
                    html: mensaje,
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { ...producto, id_usuario: GLOBAL_ID, uuid: this.uuid });
            if(response.data.response == "success")
            {
                if(response.data.UUID_USER_NOT_LOGGED_IN)
                {
                    localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                    this.refreshUUID();
                }
                window.EventBus.$emit('carrito_actualizado');
                Swal.fire(
                {
                    title: "Producto agregado",
                    text: "Su producto se agregó a su carrito",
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

        esta_agotado: function(p) 
        {
            if (!p) return false;
            const flag_agotado = Number(p.PRODUCTO_AGOTADO) === 1;
            return flag_agotado;
        },

        refreshUUID()
        {
            this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        }
    },
});
