axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        carrito: [],
        subtotal: 0,
        total: 0,
        costoenvio: 0,
        id_carrito: 0,
        datos_contacto: {
            TIPO: "ENVÍO",
        },
        direccion: {},
        sucursal_elegida: null,
        lista_almacenes: [],
        tipos_recepcion: [
        {
            ID: "ENVÍO",
            TEXTO: "Recibir en mi casa"
        },
        {
            ID: "PICKUP",
            TEXTO: "Recoger en sucursal"
        }, ],
        cantidad: 0,
        costosEnvio: [],
        costosEnvioFiltrados: [],
        tipo: "",
        estado: "",
        tipoEnvio: {},
        envioEstado: {},
        municipioLabel: "Ciudad / Municipio",
        recogerTienda: false,
        cupon:
        {
            TIPO: "cantidad",
            VALOR: 0
        },
        cuponValidar: false,
        guardado: false,

        estados_costos_envio: [],

        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
    },
    mounted: async function()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        await this.get_productos();
        // await this.obtenerCostosEnvio();
        await this.get_all_almacenes();
        await this.get_estado_costo_envio();
        bus.$emit('pedir-carrito');
        bus.$on('total-actualizado', elemento =>
        {
            this.subtotal = elemento.subtotal;
            this.cantidad = elemento.cantidad;
        });
        bus.$on('enviar-carrito', async datos =>
        {
            this.carrito = datos.carrito;
            this.cuponValidar = datos.cuponValidar;
            if(this.cuponValidar) this.cupon = datos.cupon;
            this.subtotal = this.carritoTotal();
            this.cantidad = datos.cantidad;
        });
    },
    watch:
    {
        subtotal:
        {
            handler(newValue, _oldValue)
            {
                let costoEnvio = this.costosEnvioFiltrados.find(elem =>
                {
                    if(elem.ESTADO == this.estado)
                    {
                        return elem.COSTO_ENVIO;
                    }
                });
                if(costoEnvio)
                {
                    this.total = newValue + parseFloat(costoEnvio.COSTO_ENVIO);
                    localStorage.setItem("tipo-envio-marinos", JSON.stringify(costoEnvio));
                }
                else
                {
                    this.total = newValue;
                }
            },
        },

        estado:
        {
            handler(_newValue, _oldValue)
            {
                let costoEnvio = this.costosEnvioFiltrados.find(elem =>
                {
                    if(elem.ESTADO == this.estado)
                    {
                        return elem.COSTO_ENVIO;
                    }
                });
                if(costoEnvio)
                {
                    this.total = this.subtotal + parseFloat(costoEnvio.COSTO_ENVIO);
                    this.costoenvio = costoEnvio.COSTO_ENVIO;
                    localStorage.setItem("tipo-envio-marinos", JSON.stringify(costoEnvio));
                }
            }
        },

        cantidad:
        {
            handler(newValue, _oldValue)
            {
                this.costosEnvioFiltrados = this.costosEnvio.filter(elem =>
                {
                    return elem.MIN <= newValue && (elem.MAX >= newValue || elem.MAX == null);
                });
                let costoEnvio = this.costosEnvioFiltrados.find(elem =>
                {
                    if(elem.ESTADO == this.estado)
                    {
                        return elem.COSTO_ENVIO;
                    }
                });
                if(costoEnvio)
                {
                    this.total = this.subtotal + parseFloat(costoEnvio.COSTO_ENVIO);
                    localStorage.setItem("tipo-envio-marinos", JSON.stringify(costoEnvio));
                }
            }
        },

        'datos_contacto.TIPO': function (newVal, oldVal)
        {
            if(newVal === 'ENVÍO')
            {
                this.sucursal_elegida = null;
                TIPO = "ENVÍO";
            }
            else if(newVal === 'PICKUP')
            {
                this.direccion = {
                    ESTADO_COSTO_ENVIO: null,
                    MUNICIPIO: null,
                    COLONIA: null,
                    CALLE: null,
                    NUMERO_INTERNO: null,
                    NUMERO_EXTERNO: null,
                    CODIGO_POSTAL: null,
                    REFERENCIAS: null,
                    CALLE_1: null,
                    CALLE_2: null,
                    INDICACIONES: null
                };

                TIPO = "PICKUP";
                this.total = this.subtotal;
                this.costoenvio = 0;
            }
        },

        'direccion.ESTADO_COSTO_ENVIO': function(newVal, oldVal)
        {
            if(newVal)
            {
                let costoEnvio = newVal.COSTO_ENVIO;
                this.costoenvio = costoEnvio;
                this.total = this.subtotal + parseFloat(costoEnvio);
            }
        }

    },
    methods:
    {
        get_productos: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`);
            this.carrito = response.data.data.INFO_CARRITO;
            this.subtotal = response.data.data.SUBTOTAL;
            this.id_carrito = response.data.data.INFO_CARRITO[0].ID_CARRITO;
        },

        get_all_almacenes: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/inventario/all_almacenes/`);
            if(response.data.response !== "success")
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo falló al cargar la página!',
                    html: response.data.message
                }).then((result) =>
                {
                    window.location = "/";
                });;
            }
            this.lista_almacenes = response.data.data;
        },

        guardar_pedido: async function()
        {
            if(!this.datos_contacto.NOMBRE_CLIENTE || !this.datos_contacto.TELEFONO || !this.datos_contacto.EMAIL)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor, completa los datos de contacto.'
                });
                return;
            }

            if(this.datos_contacto.TIPO === "ENVÍO" && (!this.direccion.CALLE || !this.direccion.CALLE_1 || !this.direccion.CALLE_2 || !this.direccion.CODIGO_POSTAL || !this.direccion.COLONIA || !this.direccion.ESTADO_COSTO_ENVIO || !this.direccion.MUNICIPIO || !this.direccion.NUMERO_EXTERNO || !this.direccion.INDICACIONES || !this.direccion.REFERENCIAS))
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor, completa la dirección de envío.'
                });
                return;
            }

            if(this.datos_contacto.TIPO === "PICKUP" && !this.sucursal_elegida)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Por favor, selecciona un almacén para recoger el pedido.'
                });
                return;
            }

            let data = {
                DIRECCION: this.direccion,
                DATOS_CONTACTO: this.datos_contacto,
                ID_CARRITO: this.id_carrito,
                ID_ALMACEN: 7,
                NOMBRE_ALMACEN_PICKUP: this.sucursal_elegida,
                ID_USUARIO: GLOBAL_ID ? GLOBAL_ID : null
            };

            this.guardado = true;
            bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Guardando pedido...");
            document.body.style.overflow = 'hidden';
            document.querySelector('html').style.overflow = 'hidden';

            let response = await axios.post(`${global_apiserver}/public/nodum/carrito/pedido/`, data);

            if(response.data.response === "success")
            {
                const id_orden = response.data.data;
                desbloquear_pagina();
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Pedido registrado!',
                    text: 'Tu pedido se ha registrado exitosamente con el número de orden: ' + response.data.data,
                    timer: 3000,
                }).then((_result) =>
                {
                    bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Redirigiendo...");
                    const id_orden = response.data.data;
                    window.location.replace(`${ref_rel}pago?orden=${id_orden}&uuid=${this.uuid}`);
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: '¡Algo salió mal!',
                    html: response.data.message,
                    timer: 6000,
                }).then((_result) =>
                {
                    window.location.reload();
                });
            }
        },

        establecerCostos: function()
        {
            if(step == "carrito")
            {
                this.estado = "Mexico";
            }
            else if(step == "checkout")
            {
                let estado = JSON.parse(localStorage.getItem("tipo-envio-marinos"));
                if(!tipo && !estado)
                {
                    this.estado = "Mexico";
                    this.costosEnvioFiltrados = this.costosEnvio.filter(elem =>
                    {
                        return elem.MIN <= this.cantidad && (elem.MAX >= this.cantidad || elem.MAX == null);
                    });
                    estado = this.costosEnvioFiltrados.find(elem =>
                    {
                        if(elem.ESTADO == this.estado)
                        {
                            return elem.COSTO_ENVIO;
                        }
                    });
                }
                this.envioEstado = estado;
                this.estado = estado.ESTADO;
            }
        },

        realizarOrden: async function()
        {
            let carritoString = {};
            this.carrito.forEach(element =>
            {
                carritoString['' + element.ID] = element.CANTIDAD;
            });
            this.datosOrden.PRODUCTOS = JSON.stringify(carritoString);
            this.datosOrden.COSTOS_ENVIO = JSON.stringify(this.envioEstado);
            if(this.cuponValidar) this.datosOrden.CUPON = this.cupon;
            if(this.cuponValidar && this.total == 0) this.datosOrden.PAGO_CON = "Cupon";
            if(this.recogerTienda)
            {
                this.datosOrden.RECOGER_TIENDA = 1;
                this.datosOrden.COSTOS_ENVIO = JSON.stringify({"COSTO_ENVIO": "0.00","TIPO_ENVIO": "Recoger"});
                this.datosOrden.PAIS = "No aplica";
                this.datosOrden.ESTADO = "No aplica";
                this.datosOrden.MUNICIPIO = "No aplica";
                this.datosOrden.CALLE = "No aplica";
                this.datosOrden.NUM_EXTERIOR = "No aplica";
                this.datosOrden.NUM_INTERIOR = "";
                this.datosOrden.CODIGO_POSTAL = "No aplica";
            }

            await axios.post(`${global_apiserver}/public/ecommerce/ordenar/`, this.datosOrden)
                .then(response =>
                {
                    console.log("respuesta:", response);
                    if(response.data.response == "success")
                    {
                        localStorage.removeItem("carrito-marinos-mx");
                        localStorage.removeItem("cupon-marinos-mx");
                        localStorage.removeItem("tipo-envio-marinos");
                        Swal.fire(
                            {
                                icon: 'success',
                                title: '¡Excelente!',
                                text: 'Pedido registrado'
                            })
                            .then(_result =>
                            {
                                window.location.replace(`${ref_rel}pago?orden=${response.data.id}`);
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
                })
                .catch(error =>
                {
                    console.log(error);
                });
        },

        obtenerCostosEnvio: async function()
        {
            await axios.get(`${global_apiserver}/public/ecommerce/costos-envio/`)
                .then(response =>
                {
                    if(response.data.response == "success")
                    {
                        this.costosEnvio = response.data.data;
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
                })
                .catch(error =>
                {
                    console.log(error);
                });
        },

        selectEstado: function()
        {
            this.estado = document.getElementById('state').value;
            if(this.estado == "Ciudad de México")
            {
                this.municipioLabel = "Alcaldía / Delegación";
            }
            else
            {
                this.municipioLabel = "Ciudad / Municipio";
            }
            estado = this.costosEnvioFiltrados.find(elem =>
            {
                if(elem.ESTADO == this.estado)
                {
                    return elem.COSTO_ENVIO;
                }
            });
            this.envioEstado = estado;
        },

        checkRecoger: function()
        {
            if(this.recogerTienda)
            {
                this.costoenvio = 0;
                this.total = this.subtotal + this.costoenvio;
            }
            else
            {
                costoEnvio = this.costosEnvioFiltrados.find(elem => elem.ESTADO === this.estado);
                if(costoEnvio)
                {
                    this.costoenvio = parseFloat(costoEnvio.COSTO_ENVIO);
                    this.total = this.subtotal + this.costoenvio;
                }
            }
        },

        carritoProductoTotal: function(producto)
        {
            let precio = parseFloat(producto.PRECIO.replaceAll(',', '')) * 100;
            let total = precio * producto.CANTIDAD;
            return total / 100;
        },

        carritoTotal: function(descuento = true)
        {
            let total = 0;
            this.carrito.forEach(producto =>
            {
                let precio = parseFloat(producto.PRECIO.replaceAll(',', '')) * 100;
                total += precio * producto.CANTIDAD;
            });

            if(descuento)
            {
                if(this.cupon.TIPO == 'cantidad')
                {
                    total -= parseFloat(this.cupon.VALOR) * 100;
                }
                else
                {
                    let porcentaje = parseFloat(this.cupon.VALOR) / 100 * total;
                    total -= porcentaje;
                }
                if(total < 0) total = 0;
            }
            return total / 100;
        },

        guardarYRedireccionar: function(destino)
        {
            bus.$emit('guardar-y-redireccionar', destino);
        },
        get_estado_costo_envio: async function()
        {
            let response = await axios.get(global_apiserver+"/public/nodum/ventas/estados/costos_envio/");
            this.estados_costos_envio = response.data.data;
            console.log(this.estados_costos_envio);
        }
    },
    filters:
    {
        divisa: function(value)
        {
            if(isNaN(parseFloat(value)))
            {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX',
            {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        }
    }
})