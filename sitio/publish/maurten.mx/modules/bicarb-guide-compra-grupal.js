axios.defaults.headers.common['token'] = global_token; // for all requests

let app = new Vue({
    el: '#bicarb-guide-compra-grupal',
    data: {
        ruta_global: "",
        mayor_de_edad: true,
        cantidad_bicarb_12: 0,
        cantidad_bicarb_15: 0,
        cantidad_bicarb_19: 0,
        cantidad_bicarb_22: 0,
        cantidad_bicarb_25: 0,
        GLOBAL_ID: GLOBAL_ID || 0,
        ids_productos: [],
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        categoria_actual: null,
        existencias_bicarb: {},
        productos_agotados: {},
        precios_bicarb: {}, 
        pickup_info:{}
    },
    mounted() {
        const dominio = window.location.hostname;
        if(dominio != "dev.clevertechnology.com.mx") {
            this.categoria_actual = 19;
            this.ids_productos = [13942, 13943, 13944, 13945, 13946];
        }else
        {
            this.categoria_actual = 937;
            this.ids_productos = [38282, 38283, 38302, 38303, 38304];
        }
        this.get_total_productos(); 
        this.ruta_global = global_reposerver;
        
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        
    },
    computed: {
        total_global: function(){
          
            const precio_12 = this.precios_bicarb[this.ids_productos[0]] || 1800;
            const precio_15 = this.precios_bicarb[this.ids_productos[1]] || 1800;
            const precio_19 = this.precios_bicarb[this.ids_productos[2]] || 1800;
            const precio_22 = this.precios_bicarb[this.ids_productos[3]] || 1800;
            const precio_25 = this.precios_bicarb[this.ids_productos[4]] || 1800;
            
            const total = (this.cantidad_bicarb_12 * precio_12) + 
                          (this.cantidad_bicarb_15 * precio_15) + 
                          (this.cantidad_bicarb_19 * precio_19) + 
                          (this.cantidad_bicarb_22 * precio_22) + 
                          (this.cantidad_bicarb_25 * precio_25);
            return total.toFixed(2);      
        }
    },
    methods: {
        
        get_total_productos: async function() {
            
            let response = await axios.get(`${global_apiserver}/public/nodum/existencias_bicarb/?categoria=${this.categoria_actual}`)
            if(response.data.response !== 'success') {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Ok");
                return;
            }
            
            
            this.mapearProductos(response.data.data);
        },

        mapearProductos(productos)
        {
            const dominio = window.location.hostname;
            const mapeo_ids = dominio !== "dev.clevertechnology.com.mx" ? {
                '38282': '13942',
                '38283': '13943', 
                '38302': '13944',
                '38303': '13945',
                '38304': '13946'
            } : {};
            
        
            this.existencias_bicarb = {};
            this.precios_bicarb = {};
            this.productos_sin_existencias = [];
            this.productos_agotados = {};
            
            productos.forEach(producto => {
              
                const id_original = producto.ID_PRODUCTO;
                const id_mapeado = mapeo_ids[id_original] || id_original;

              
                this.existencias_bicarb[id_mapeado] = parseInt(producto.TOTAL_EXISTENCIAS);
                
             
            
                this.productos_agotados[id_mapeado] = producto.PRODUCTO_AGOTADO === "1";
                
               
                if (parseInt(producto.TOTAL_EXISTENCIAS) === 0 || producto.PRODUCTO_AGOTADO === "1")
                {
                    this.productos_sin_existencias.push(id_mapeado);
                }
            });
            
            
            this.obtenerPreciosProductos();
        },

       
        async obtenerPreciosProductos() {
            
                const idsString = this.ids_productos.join(',');
                const response = await axios.get(`${global_apiserver}/public/nodum/inicio/multiples_productos/?ids=${idsString}`);
                
                if (response.data.response === "success" && response.data.data)
                {
                    response.data.data.forEach(producto => {
                        this.precios_bicarb[producto.ID] = parseFloat(producto.PRECIO_FINAL);
                        this.pickup_info[producto.ID] = Number(producto.PERMITE_PICKUP || 0);                       
                    });
                }
                else
                {
                    swal.fire({
                        icon: 'error',
                        title: 'Error al obtener precios',
                        text: response.data.message,
                        confirmButtonText: 'Aceptar'
                    });
                }
            
        },

        obtenerPrecio(idProducto) {
            return this.precios_bicarb[idProducto] || 0;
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

        
        puedeIncrementar(idProducto, cantidadActual) {
            if (!this.tieneExistencias(idProducto)) return false;
            return cantidadActual < this.obtenerExistencias(idProducto);
        },

        crear_productos: function()
        {
            if (!this.mayor_de_edad)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Debes ser mayor de edad para realizar esta compra.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            const productos = [];
            if (this.cantidad_bicarb_12 > 0)
            {
                productos.push({ id: this.ids_productos[0], cantidad: this.cantidad_bicarb_12 });
            }
            if (this.cantidad_bicarb_15 > 0)
            {
                productos.push({ id: this.ids_productos[1], cantidad: this.cantidad_bicarb_15 });
            }
            if (this.cantidad_bicarb_19 > 0)
            {
                productos.push({ id: this.ids_productos[2], cantidad: this.cantidad_bicarb_19 });
            }
            if (this.cantidad_bicarb_22 > 0)
            {
                productos.push({ id: this.ids_productos[3], cantidad: this.cantidad_bicarb_22 });
            }
            if (this.cantidad_bicarb_25 > 0)
            {
                productos.push({ id: this.ids_productos[4], cantidad: this.cantidad_bicarb_25 });
            }

            return productos;
        },

        validar_pickup_carrito: function(productos_carrito, nuevos_productos) {
            if (!productos_carrito || !Array.isArray(productos_carrito) || productos_carrito.length === 0)
            {
                return { valido: true, mensaje: '' };
            }

          
            const ids_nuevos = nuevos_productos.map(p => p.id);
            
            
            const productos_diferentes = productos_carrito.filter(p => {
                const id_carrito = parseInt(p.ID_PRODUCTO, 10);
                return !ids_nuevos.includes(id_carrito);
            });
            
            if (productos_diferentes.length === 0)
            {
                return { valido: true, mensaje: '' };
            }

          
            const productos_con_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 1);
            const productos_sin_pickup = productos_diferentes.filter(p => parseInt(p.PERMITE_PICKUP, 10) === 0);
            
            for (const nuevo_producto of nuevos_productos) {
                const nuevo_permite_pickup = this.pickup_info[nuevo_producto.id] || 0;
                
                if (productos_con_pickup.length > 0 && nuevo_permite_pickup === 0)
                {
                    return { 
                        valido: false, 
                        mensaje: 'No puedes agregar estos productos porque ya tienes productos que solo permiten pickup en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.' 
                    };
                }
                
                if (productos_sin_pickup.length > 0 && nuevo_permite_pickup === 1)
                {
                    return { 
                        valido: false, 
                        mensaje: 'No puedes agregar estos productos porque ya tienes productos de envío a domicilio en tu carrito.<br><br>Los productos con pickup no se pueden mezclar con productos de envío a domicilio.' 
                    };
                }
            }

            return { valido: true, mensaje: '' };
        },

        agregar_productos_al_carrito: async function() {
            if (!this.mayor_de_edad)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Confirmación requerida',
                    text: 'Debes confirmar que eres mayor de 18 años para continuar',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            const productos = this.crear_productos();
            if (productos.length === 0)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'No has seleccionado ningún producto.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            
            for (const producto of productos)
            {
                if (this.estaAgotado(producto.id))
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Producto agotado',
                        text: 'Uno o más productos seleccionados están marcados como agotados y no se pueden agregar al carrito.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }

           
            for (const producto of productos)
            {
                if (!this.tieneExistencias(producto.id))
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Producto sin existencias',
                        text: 'Uno o más productos seleccionados no tienen existencias disponibles.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                const existencias_disponibles = this.obtenerExistencias(producto.id);
                if (producto.cantidad > existencias_disponibles)
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cantidad no disponible',
                        text: `La cantidad solicitada excede las existencias disponibles para uno de los productos.`,
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }

            const carrito = (appCarritoHeader && appCarritoHeader.productos) ? appCarritoHeader.productos : [];
                const validacion_pickup = this.validar_pickup_carrito(carrito, productos);
                
                if (!validacion_pickup.valido)
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No se pueden agregar los productos',
                        html: validacion_pickup.mensaje,
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            
            
            for (const producto of productos) {
                const response = await axios.post(`${global_apiserver}/public/nodum/carrito/nuevo_producto_sin_validar/`, {
                    ID_PRODUCTO: producto.id,
                    CANTIDAD: producto.cantidad,
                    id_usuario: this.GLOBAL_ID,
                    uuid: this.uuid
                });

                if (response.data.response === "success")
                {
                    if (response.data.UUID_USER_NOT_LOGGED_IN)
                    {
                        localStorage.setItem("UUID_USER_NOT_LOGGED_IN", response.data.UUID_USER_NOT_LOGGED_IN);
                        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
                    }

                    
                    if (this.existencias_bicarb[producto.id] && !this.estaAgotado(producto.id))
                    {
                        this.existencias_bicarb[producto.id] -= producto.cantidad;
                        if (this.existencias_bicarb[producto.id] <= 0)
                        {
                            this.productos_sin_existencias.push(producto.id);
                        }
                    }
                } else
                {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message || 'No se pudo agregar el producto al carrito'
                    });
                    return; 
                }
            }
            

          
            window.EventBus.$emit('carrito_actualizado');
            
           
            Swal.fire(
            {
                title: "Producto agregado",
                text: "Su producto se agrego a su carrito",
                icon: "success",
                timer: 1500
            });

            this.cantidad_bicarb_12 = 0;
            this.cantidad_bicarb_15 = 0;
            this.cantidad_bicarb_19 = 0;
            this.cantidad_bicarb_22 = 0;
            this.cantidad_bicarb_25 = 0;
        },
        formatear_total(total)
        {
            if(!total && total !== 0) return '';
            return total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },


    }
});