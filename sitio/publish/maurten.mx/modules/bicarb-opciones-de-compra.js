axios.defaults.headers.common['token'] = global_token;
if(!window.EventBus)
{
    window.EventBus = new Vue();
}

function obtenerMapeoProductos() {
    const dominio = window.location.hostname;
    
    if (dominio !== "dev.clevertechnology.com.mx")
    {
        return {
            '38282': '13942',
            '38283': '13943', 
            '38302': '13944',
            '38303': '13945',
            '38304': '13946'
        };
    }
    
    return {};
}

var bicarb_opciones = new Vue(
{
    el: '#vue-content',
    data:
    {
        ruta_global: "",
        producto: {},
        cantidad: 1,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        idSeleccionado: 38282,
        opcionesBicarb: [],
        existencias_bicarb: {},
        productos_agotados: {}, 
        categoria_actual: null,
    },

    mounted()
    {
        const dominio = window.location.hostname;
        if(dominio != "dev.clevertechnology.com.mx")
        {
            this.categoria_actual = 19
            this.opcionesBicarb = [
            {
                id_producto: 13942,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>12</span>"
            },
            {
                id_producto: 13943,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>15</span>"
            },
            {
                id_producto: 13944,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>19</span>"
            },
            {
                id_producto: 13945,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>22</span>"
            },
            {
                id_producto: 13946,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>25</span>"
            }];
            this.idSeleccionado = 13942;
        }
        else
        {
            this.categoria_actual = 937;
            this.opcionesBicarb = [
            {
                id_producto: 38282,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>12</span>"
            },
            {
                id_producto: 38283,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>15</span>"
            },
            {
                id_producto: 38302,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>19</span>"
            },
            {
                id_producto: 38303,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>22</span>"
            },
            {
                id_producto: 38304,
                nombreTab: "<span style='font-size: 11px;'>Bicarb System</span><br><span style='font-size: 28px;'>25</span>"
            }];
            this.idSeleccionado = 38282;
        }
        this.get_total_productos();
        this.ruta_global = global_reposerver;
        
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
       
        this.seleccionarID(this.idSeleccionado);
        this.getProductoPorID();
    },

    methods:
    {
        formatear_precio(precio)
        {
            if(!precio && precio !== 0) return '';
            return precio.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },

        seleccionarID(id)
        {
            this.idSeleccionado = id;
            this.getProductoPorID();
        },

        async getProductoPorID()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/inicio/multiples_productos/?ids=${this.idSeleccionado}`);
            if(response.data.response === "success")
            {
                this.producto = response.data.data[0];

                this.producto.PERMITE_PICKUP = Number(this.producto.PERMITE_PICKUP || 0);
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

        get_total_productos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/existencias_bicarb/?categoria=${this.categoria_actual}`)
            if(response.data.response !== 'success')
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
                return;
            }
            
            
            this.mapearExistenciasProductos(response.data.data);
        },

        mapearExistenciasProductos(productos) {
            const mapeoIds = obtenerMapeoProductos();
            
            this.existencias_bicarb = {};
            this.productos_sin_existencias = [];
            this.productos_agotados = {}; 
            
            productos.forEach(producto => {
               
                const id_original = producto.ID_PRODUCTO;
                const id_mapeado = mapeoIds[id_original] || id_original;

                
                this.existencias_bicarb[id_mapeado] = parseInt(producto.TOTAL_EXISTENCIAS);
                
           
                this.productos_agotados[id_mapeado] = producto.PRODUCTO_AGOTADO === "1";
                
               
                if (parseInt(producto.TOTAL_EXISTENCIAS) === 0 || producto.PRODUCTO_AGOTADO === "1")
                {
                    this.productos_sin_existencias.push(id_mapeado);
                }
            });
        },

       
        tieneExistencias(idProducto) {
            
            return this.existencias_bicarb[idProducto] > 0 && !this.productos_agotados[idProducto];
        },

        
        estaAgotado(idProducto) {
            return this.productos_agotados[idProducto] === true;
        },

        obtenerExistencias(idProducto) {
            return this.existencias_bicarb[idProducto] || 0;
        },

        puedeAgregarAlCarrito() {
            if (!this.idSeleccionado) return false;
            
            return this.tieneExistencias(this.idSeleccionado);
        },

        obtenerNombreTabConTachado(opcion) {
            
            if (!this.tieneExistencias(opcion.id_producto))
            {
                return opcion.nombreTab.replace(
                    /style='font-size: 11px;'/g, 
                    "style='font-size: 11px; text-decoration: line-through;'"
                ).replace(
                    /style='font-size: 28px;'/g, 
                    "style='font-size: 28px; text-decoration: line-through;'"
                );
            }
            return opcion.nombreTab;
        },

        validar_pickup_carrito: function(productos_carrito, nuevo_producto)
        {
            if(!productos_carrito || !Array.isArray(productos_carrito) || productos_carrito.length === 0)
            {
                return true;
            }

         
            const nuevo_id = nuevo_producto.ID || nuevo_producto.id_producto || this.idSeleccionado;
            
            const productos_diferentes = productos_carrito.filter(p => {
                const id_carrito = parseInt(p.ID_PRODUCTO, 10);
                const id_nuevo = parseInt(nuevo_id, 10);
                return id_carrito !== id_nuevo;
            });
            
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

        agregar_productos_carrito: async function()
        {
           
            if (this.estaAgotado(this.idSeleccionado))
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Producto agotado',
                    text: 'Este producto está marcado como agotado y no se puede agregar al carrito.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            
            if (!this.puedeAgregarAlCarrito())
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Producto sin existencias',
                    text: 'Este producto no tiene existencias disponibles en este momento.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            
            const existencias_disponibles = this.obtenerExistencias(this.idSeleccionado);
            if (this.cantidad > existencias_disponibles)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cantidad no disponible',
                    text: `Solo hay ${existencias_disponibles} unidades disponibles de este producto.`,
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            if(this.producto.RESTRINGIDO === "SI" && usuario === "")
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Producto restringido',
                    html: `"${this.producto.NOMBRE_PRODUCTO}" es un producto restringido.<br>Para adquirir este producto necesitas contar con un usuario autorizado.`,
                    confirmButtonText: 'Solicitar usuario',
                    allowOutsideClick: false
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        window.location.href = '../login?solicitar_usuario=1';
                    }
                });
                return;
            }

            const carrito = (appCarritoHeader && appCarritoHeader.productos) ? appCarritoHeader.productos : [];
            
          
            const producto_para_validar = {
                ID: this.producto.ID,
                id_producto: this.idSeleccionado,
                PERMITE_PICKUP: this.producto.PERMITE_PICKUP,
                NOMBRE_PRODUCTO: this.producto.NOMBRE_PRODUCTO
            };

            if(!this.validar_pickup_carrito(carrito, producto_para_validar))
            {
                const productos_diferentes = carrito.filter(p => {
                    const id_carrito = parseInt(p.ID_PRODUCTO, 10);
                    const id_nuevo = parseInt(this.producto.ID, 10);
                    return id_carrito !== id_nuevo;
                });
                
                const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
                const nuevo_permite_pickup = parseInt(this.producto.PERMITE_PICKUP, 10) === 1;
                
                let mensaje = '';
                if(productos_con_pickup.length > 0 && !nuevo_permite_pickup)
                {
                    mensaje = `No puedes agregar "${this.producto.NOMBRE_PRODUCTO}" porque ya tienes productos que solo permiten pickup en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
                }
                else
                {
                    mensaje = `No puedes agregar "${this.producto.NOMBRE_PRODUCTO}" porque ya tienes productos de envío a domicilio en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.`;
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

            const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, { 
                ID_PRODUCTO: this.idSeleccionado, 
                CANTIDAD: this.cantidad, 
                id_usuario: this.GLOBAL_ID, 
                uuid: this.uuid 
            });

            if(response.data.response === "success")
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

                this.cantidad = 1;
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
        }
    }
});