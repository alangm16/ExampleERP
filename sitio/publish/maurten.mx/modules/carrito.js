axios.defaults.headers.common['token'] = global_token; // for all requests

Vue.component('v-select', VueSelect.VueSelect);

let app = new Vue(
{
    el: '#vue-carrito',
    data:
    {
        id_carrito: null,
        limite_pagina: 10,
        pagina: 1,
        total_registros: 0,
        total_de_paginas: 0,
        productos: [],
        subtotal: 0.0,
        cargando: false,
        GLOBAL_ID: GLOBAL_ID || 0,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        estado_seleccionado: null,
        estados_envio: [],
        codigoCupon: '',
        cuponAplicado: null,
        descuento: 0.0,
        datos_envio:
        {
            estado: null,
            costo: 0.0,
        },
        total_carrito: 0.0,
        CARRITO_ENVIO_GRATIS: null,
        monto_minimo_envio_gratis: null,
    },

    mounted: async function()
    {
        this.GLOBAL_ID = GLOBAL_ID;
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        this.get_costos_envio();
        this.get_monto_minimo_envio_gratis();
        this.get_carrito();
    },

    methods:
    {
        formatoMoneda(valor)
        {
            if(isNaN(valor)) return '$0.00';
            return '$' + Number(valor).toLocaleString('es-MX',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        actualiza_envio: async function()
        {
            if(!this.estado_seleccionado || !this.estado_seleccionado.ESTADO)
            {
                return Swal.fire(
                {
                    icon: 'warning',
                    title: 'Campo requerido',
                    text: 'Debes seleccionar un estado.'
                });
            }
            const respuesta = await axios.get(`${global_apiserver}/public/nodum/carrito/calcular_envio_dhl/`, { params: { id_carrito: this.id_carrito, estado_costo: this.estado_seleccionado.ESTADO } });
            if(respuesta.data.response === 'success')
            {
                let costo_envio = 0;
                if(!(this.CARRITO_ENVIO_GRATIS === 1 || this.CARRITO_ENVIO_GRATIS === true))
                {
                    costo_envio = parseFloat(respuesta.data.data.costo_base);
                }
                else
                {
                    costo_envio = 0;
                }
                this.datos_envio = {
                    estado: this.estado_seleccionado.ESTADO,
                    costo: costo_envio
                };
                this.actualiza_total();
                if(costo_envio == 0)
                {
                    Swal.fire(
                    {
                        icon: 'info',
                        title: '¡Envío gratis!',
                        text: 'Tu pedido califica para envío gratuito.'
                    });
                }
                else
                {
                    Swal.fire(
                    {
                        icon: 'success',
                        title: 'Envío actualizado',
                        text: `El costo de envío es ${costo_envio.toFixed(2)} MXN`
                    });
                }
                $('#envioCollapse').collapse('hide');
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error al calcular el envío',
                    html: respuesta.data.message
                });
            }
        },

        actualiza_total: function()
        {
            this.total_carrito = (parseFloat(this.subtotal) + parseFloat(this.datos_envio.costo || 0)).toFixed(2);
        },

        get_costos_envio: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/ventas/estados/costos_envio/`)
            if(response.data.response == "success")
            {
                this.estados_envio = response.data.data;
            }
        },

        get_monto_minimo_envio_gratis: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/configuraciones/monto_minimo_envio_gratis/`)
            if(response.data.response == "success")
            {
                this.monto_minimo_envio_gratis = response.data.data.monto_minimo;
            }
        },

        get_carrito: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`)
            if(response.data.response == "success")
            {
                this.productos = response.data.data.INFO_CARRITO;
                this.subtotal = parseFloat(parseFloat(response.data.data.SUBTOTAL).toFixed(2)); // Convierte y redondea a 2 decimales
                if(this.productos && this.productos.length > 0)
                    this.id_carrito = this.productos[0].ID_CARRITO;
                this.actualiza_total();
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
        },

        check_carrito: async function()
        {
            try
            {
                let response = await axios.put(`${global_apiserver}/public/nodum/carrito/validar_y_actualizar/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
                if(response.data.response !== "success")
                {
                    await Swal.fire(
                    {
                        icon: 'error',
                        title: '¡Algo salió mal!',
                        html: response.data.message
                    });
                    return;
                }
                window.location.href = ref_rel + 'checkout';
            }
            catch (error)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Error de conexión!',
                    text: 'No se pudo actualizar el carrito. Inténtelo de nuevo más tarde.'
                });
            }
        },

        eliminar_producto: async function(_id_carrito, _id_producto)
        {
            const response = await axios.delete(`${global_apiserver}/public/nodum/carrito/delete_producto/?id_producto=${_id_producto}&id_usuario=${GLOBAL_ID}&id_carrito=${_id_carrito}&uuid=${this.uuid}`);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    title: "Producto eliminado",
                    text: "El producto Se ha eliminado del carrito.",
                    icon: "success",
                    timer: 1500
                });
                await this.get_carrito();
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

        async actualizar_cantidad(index, operation)
        {
            const p = this.productos[index];
            let c = parseInt(p.CANTIDAD);
            if(operation === 'dec' && c > 1) c--;
            else if(operation === 'inc') c++;
            p.CANTIDAD = c;
            p.TOTAL = +(c * parseFloat(p.PRECIO_REFERENCIA)).toFixed(2);
            this.recalcular_subtotal();
            this.recalcular_descuento();
            this.actualiza_total();
            const
            {
                data
            } = await axios.patch(`${global_apiserver}/public/nodum/carrito/actualizar_cantidad/`,
            {
                id_carrito: this.id_carrito,
                id_producto: p.ID_PRODUCTO,
                cantidad: p.CANTIDAD
            });
            if(data.response === 'success')
            {
                await this.get_carrito();
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: data.message || 'No se pudo actualizar la cantidad'
                });
            }
        },

        async actualizar_cantidad_manualmente(event, index)
        {
            const p = this.productos[index];
            let c = parseInt(event.target.value, 10);
            if(isNaN(c) || c < 1) c = 1;
            p.CANTIDAD = c;
            p.TOTAL = +(c * parseFloat(p.PRECIO_REFERENCIA)).toFixed(2);
            this.recalcular_subtotal();
            this.recalcular_descuento();
            this.actualiza_total();
            const
            {
                data
            } = await axios.patch(`${global_apiserver}/public/nodum/carrito/actualizar_cantidad/`,
            {
                id_carrito: this.id_carrito,
                id_producto: p.ID_PRODUCTO,
                cantidad: p.CANTIDAD
            });
            if(data.response === 'success')
            {
                await this.get_carrito();
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: data.message || 'No se pudo actualizar la cantidad'
                });
            }
        },

        actualizar_carrito: async function()
        {
            const response = await axios.put(`${global_apiserver}/public/nodum/carrito/actualizar_carrito/?id_usuario=${this.GLOBAL_ID}&uuid=${this.uuid}`, this.productos);
            if(response.data.response == "success")
            {
                Swal.fire(
                {
                    title: "Carrito actualizado",
                    text: "El carrito se ha actualizado correctamente.",
                    icon: "success",
                    timer: 1500
                }).then((result) =>
                {
                    //window.location = "./perfil_cliente";
                });
                await this.get_carrito();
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

        recalcular_subtotal: function()
        {
            let subtotal_nuevo = 0
            for(producto of this.productos)
            {
                subtotal_nuevo += parseFloat(producto.TOTAL)
            }
            this.subtotal = Number(subtotal_nuevo.toFixed(2));
        },
        /*comprar: async function()
        {
            appModalOrdenVenta.get_compra(this.id_carrito);
        },*/
        eliminar_carrito: async function()
        {
            global_crear_swalfire_funcion_confirmado("Eliminaras el carrito ", "¿Estas seguro de elimnar el carrito?", "question", "Sí, eliminar", this.confirmar_eliminacion_carrito, null)
        },

        confirmar_eliminacion_carrito: async function()
        {
            let response = await axios.post(global_apiserver + `/public/nodum/carrito/eliminar_carrito/?id_carrito=${this.id_carrito}&id_usuario=${GLOBAL_ID}`);
            if(response.data.response == "success")
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./tienda", 3000)
                await this.get_carrito();
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, "error", 'Ok');
            }
        },

        aplicar_cupon: async function()
        {
            if(!this.codigoCupon)
            {
                return Swal.fire('Escribe un cupón');
            }
            function limpiarMensaje(mensaje)
            {
                if(!mensaje) return '';
                const idx = mensaje.indexOf('Mensaje:');
                if(idx !== -1)
                {
                    return mensaje.substring(idx + 8).trim();
                }
                return mensaje;
            }
            const payload = {
                id_carrito: this.id_carrito,
                codigo_cupon: this.codigoCupon.toUpperCase(),
                productos: this.productos.map(p => p.ID_PRODUCTO)
            };
            let respuesta = await axios.post(`${global_apiserver}/public/nodum/carrito/aplicar_cupon/`, payload);
            if(respuesta.data.response === 'success')
            {
                let mensaje_exito = respuesta.data.message || 'El cupón se ha aplicado correctamente.';
                Swal.fire(
                {
                    title: '¡Cupón aplicado!',
                    html: mensaje_exito,
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
                this.codigoCupon = '';
            }
            else
            {
                Swal.fire(
                {
                    title: 'Cupón inválido',
                    html: limpiarMensaje(respuesta.data.message) || 'Error al aplicar el cupón.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
            await this.get_carrito();
        },

        quitar_cupon: async function()
        {
            this.cuponAplicado = null;
            this.descuento = 0;
            this.codigoCupon = '';
            let respuesta = await axios.delete(`${global_apiserver}/public/nodum/carrito/eliminar_cupon_carrito/`, { params: { id_carrito: this.id_carrito } });
            if(respuesta.data.response == 'success')
            {
                Swal.fire('Cupón eliminado', 'El cupón ha sido eliminado del carrito', 'success');
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: respuesta.data.message || 'No se pudo quitar el cupón'
                });
            }
            await this.get_carrito();
        },

        recalcular_descuento: function()
        {
            if(!this.cuponAplicado)
            {
                this.descuento = 0;
                return;
            }

            
            const val = parseFloat(this.cuponAplicado.VALOR);
            let d = 0;
            const costo_envio = parseFloat(this.datos_envio.costo || 0);
            const base_calculo = this.subtotal + costo_envio;
            
            // Si el cupón es para productos específicos, calcular descuento solo sobre esos productos
            if(this.cuponAplicado.VENTAS_PRODUCTOS === 'Productos' && this.cuponAplicado.PRODUCTOS_APLICABLES)
            {
                let subtotal_productos_elegibles = 0;
                let productos_elegibles = [];
                // Calcular subtotal solo de los productos elegibles para el cupón
                this.productos.forEach(producto =>
                {
                    if(this.cuponAplicado.PRODUCTOS_APLICABLES.includes(producto.ID_PRODUCTO.toString()))
                    {
                        subtotal_productos_elegibles += parseFloat(producto.TOTAL);
                        productos_elegibles.push(producto.NOMBRE_PRODUCTO);
                    }
                });
                const base_calculo_productos = subtotal_productos_elegibles + costo_envio;
                if(this.cuponAplicado.TIPO === 'Porcentaje')
                {
                    d = base_calculo_productos * (val / 100);
                }
                else
                {
                    // Para descuento fijo, limitar al subtotal de productos elegibles + envío
                    d = Math.min(val, base_calculo_productos);
                }
            }
            else
            {
                // Cupón para todo el carrito: aplicar sobre subtotal + costo de envío
                if(this.cuponAplicado.TIPO === 'Porcentaje')
                {
                    d = base_calculo * (val / 100);
                }
                else
                {
                    d = Math.min(val, base_calculo);
                }
            }

            
            // Aplicar validación de MAXIMO_DESCUENTO si existe
            if(this.cuponAplicado.MAXIMO_DESCUENTO && parseFloat(this.cuponAplicado.MAXIMO_DESCUENTO) > 0)
            {
                const maximo = parseFloat(this.cuponAplicado.MAXIMO_DESCUENTO);
                d = Math.min(d, maximo);
            }
            
            this.descuento = parseFloat(d.toFixed(2));
        },

        actualiza_total: function()
        {
            this.recalcular_descuento();
            const envio = parseFloat(this.datos_envio.costo || 0);
            this.total_carrito = (this.subtotal - this.descuento + envio).toFixed(2);
        },

        get_carrito: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`)
            if(response.data.response == "success")
            {
                this.CARRITO_ENVIO_GRATIS = response.data.data.ENVIO_GRATIS;
                this.productos = response.data.data.INFO_CARRITO;
                this.subtotal = parseFloat(parseFloat(response.data.data.SUBTOTAL).toFixed(2));
                const raw_subtotal = response.data.data.SUBTOTAL;
                this.subtotal = parseFloat(raw_subtotal) || 0;
                if(this.productos && this.productos.length > 0)
                {
                    this.id_carrito = this.productos[0].ID_CARRITO;
                }
                if(response.data.data.CUPON_INFO !== undefined && response.data.data.CUPON_INFO !== null)
                {
                    this.cuponAplicado = response.data.data.CUPON_INFO;
                }
                else
                {
                    this.cuponAplicado = null;
                    this.descuento = 0;
                }
                if(this.cuponAplicado)
                {
                    this.recalcular_descuento();
                }
                this.actualiza_total();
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
    }
})
