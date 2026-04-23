axios.defaults.headers.common['token'] = global_token; // for all requests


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

var app = new Vue({
    el: '#bicarb-guide-recomendacion',
    data: {
        peso_kg: null,
        recomendaciones: [],
        tipo_atleta: null,
        bicarb_seleccionado: null,
        producto: {},
        cantidad: 1,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        GLOBAL_ID: GLOBAL_ID || 0,
        mayor_de_edad: true,
        mostrar_notificacion: false,
        texto_notificacion: '',
        etiquetas: {
            'MEDIUM': 'Dosis media',
            'MAX': 'Dosis máxima',
        },
        categoria_actual: null,
        existencias_bicarb: {},
        productos_agotados: {} 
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
        this.obtenerParametrosURL();
        this.recomendacion_bicarb();
        
    },
    methods: {
        obtenerParametrosURL() {
            const urlParams = new URLSearchParams(window.location.search);
            this.peso_kg = urlParams.get('peso');
            this.tipo_atleta = urlParams.get('tipo_atleta');
        },
        
        incrementarCantidad() {
            this.cantidad++;
        },
        
        decrementarCantidad() {
            if (this.cantidad > 1)
            {
                this.cantidad--;
            }
        },

        async recomendacion_bicarb() {
            let response = await axios.get(global_apiserver + '/public/nodum/bicarb_options/', {
                params: { peso: this.peso_kg, tipo_atleta: this.tipo_atleta }
            });
            
            if (response.data.response === 'success')
            {
                const mapeoIds = obtenerMapeoProductos();
                
               
                this.recomendaciones = response.data.data.map(item => ({
                    ...item,
                    id: mapeoIds[item.id] || item.id
                }));
                
                if (this.recomendaciones.length > 0)
                {
                    this.bicarb_seleccionado = this.recomendaciones[0].id;
                    this.obtenerProductoPorID(this.recomendaciones[0].id);

                    setTimeout(() => {
                        this.activar_notificacion(this.recomendaciones[0].id);
                    }, 500);
                }
            }else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message || 'No se pudieron obtener las recomendaciones'
                });
            }
        },
        
        seleccionarBicarb(id) {
            this.bicarb_seleccionado = id;
            this.obtenerProductoPorID(id);
            this.activar_notificacion(id);
        },
    
        activar_notificacion(id) {
            const recomendacion = this.recomendaciones.find(r => r.id === id);
            if (recomendacion)
            {
                const bicarb_numero = this.obtener_bicarb_numero(recomendacion.nombre);
                const ratio = (bicarb_numero && this.peso_kg) ? (bicarb_numero / this.peso_kg).toFixed(2) : '';

                let mensaje = '';
                if (recomendacion.dosis === 'MEDIUM')
                {
                    mensaje = `Recomendamos el <b>${recomendacion.nombre}</b> para atletas que pesan ${this.peso_kg}kg (${ratio} mg/kg)`;
                }
                else if (recomendacion.dosis === 'MAX')
                {
                     mensaje = `Para maximizar la capacidad de amortiguación y extender la ventana de efecto del bicarbonato, recomendamos el <b>${recomendacion.nombre}</b> para atletas experimentados que pesan ${this.peso_kg}kg (${ratio} g/kg)`;
                }

                this.texto_notificacion = mensaje;
                this.mostrar_notificacion = true;
            }
        },
        
        obtener_bicarb_numero(nombre) {
            const match = nombre.match(/(\d+)/);
            return match ? match[0] : '';
        },
        
        obtener_etiqueta_dosis(dosis) {
            return this.etiquetas[dosis] || dosis;
        },
        
        async obtenerProductoPorID(id) {
            const response = await axios.get(`${global_apiserver}/public/nodum/inicio/multiples_productos/?ids=${id}`);
            if (response.data.response === "success" && response.data.data.length > 0)
            {
                this.producto = response.data.data[0];
            }else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message || 'No se pudo obtener la información del producto'
                });
            }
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
            const mapeo_ids = obtenerMapeoProductos();
            
            this.existencias_bicarb = {};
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
        },

        formatear_precio(precio)
        {
            if(!precio && precio !== 0) return '';
            return precio.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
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
            if (!this.bicarb_seleccionado) return false;
            
            return this.tieneExistencias(this.bicarb_seleccionado);
        },
        
        async agregar_productos_carrito() {
           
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

           
            if (this.estaAgotado(this.bicarb_seleccionado))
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

           
            const existencias_disponibles = this.obtenerExistencias(this.bicarb_seleccionado);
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

            if (this.producto.RESTRINGIDO === "SI" && (typeof usuario === 'undefined' || usuario === ""))
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Producto restringido',
                    html: `"${this.producto.NOMBRE_PRODUCTO}" es un producto restringido.<br>Para adquirir este producto necesitas contar con un usuario autorizado.`,
                    confirmButtonText: 'Solicitar usuario',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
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
                ID_PRODUCTO: this.bicarb_seleccionado,
                CANTIDAD: this.cantidad,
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

               

               
                Swal.fire(
                {
                    title: "Producto agregado",
                    text: "Su producto se agrego a su carrito",
                    icon: "success",
                    timer: 1500
                });

                
                if (this.existencias_bicarb[this.bicarb_seleccionado] && !this.estaAgotado(this.bicarb_seleccionado))
                {
                    this.existencias_bicarb[this.bicarb_seleccionado] -= this.cantidad;
                    if (this.existencias_bicarb[this.bicarb_seleccionado] <= 0)
                    {
                        this.productos_sin_existencias.push(this.bicarb_seleccionado);
                    }
                }
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message || 'No se pudo agregar el producto al carrito'
                });
            }
            window.EventBus.$emit('carrito_actualizado');
        }
    }
});