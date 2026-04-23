axios.defaults.headers.common['token'] = global_token; // for all requests
const CLAVE_POR_NOMBRE = {
    'AGUASCALIENTES': 'AGU',
    'BAJA CALIFORNIA': 'BCN',
    'BAJA CALIFORNIA SUR': 'BCS',
    'CAMPECHE': 'CAM',
    'CHIAPAS': 'CHP',
    'CHIHUAHUA': 'CHH',
    'CIUDAD DE MEXICO': 'CMX',
    'COAHUILA': 'COA',
    'COLIMA': 'COL',
    'DURANGO': 'DUR',
    'ESTADO DE MEXICO': 'MEX',
    'GUANAJUATO': 'GUA',
    'HIDALGO': 'HID',
    'JALISCO': 'JAL',
    'MICHOACAN': 'MIC',
    'MORELOS': 'MOR',
    'NAYARIT': 'NAY',
    'NUEVO LEON': 'NLE',
    'OAXACA': 'OAX',
    'PUEBLA': 'PUE',
    'QUERETARO': 'QUE',
    'QUINTANA ROO': 'ROO',
    'SINALOA': 'SIN',
    'SAN LUIS POTOSI': 'SLP',
    'SONORA': 'SON',
    'TABASCO': 'TAB',
    'TAMAULIPAS': 'TAM',
    'TLAXCALA': 'TLA',
    'VERACRUZ': 'VER',
    'YUCATAN': 'YUC',
    'ZACATECAS': 'ZAC'
};

function normalizaNombreEstado(txt = '')
{
    return txt.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase().trim();
}

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        carrito: [],
        subtotal: 0,
        total: 0,
        id_carrito: 0,
        datos_contacto:
        {
            TIPO: "ENVÍO"
        },
        direccion:
        {
            CODIGO_POSTAL: "",
            ESTADO_COSTO_ENVIO: null,
        },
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
        PICKUP_AVAILABLE: null,
        CARRITO_ENVIO_GRATIS: false,
        monto_minimo_envio_gratis: null,
        cantidad: 0,
        costosEnvio: [],
        costosEnvioFiltrados: [],
        tipo: "",
        tipoEnvio: {},
        envioEstado: {},
        municipioLabel: "Ciudad / Municipio",
        recogerTienda: false,
        cuponValidar: false,
        guardado: false,
        uuid: localStorage.getItem("UUID_USER_NOT_LOGGED_IN"),
        estados_costos_envio: [],
        terminos_y_condiciones: false,
        cuponAplicado: null,
        descuento: 0,
        costoenvio: null,
        codigos_cp: [],
        codigos_cp_all: [],
        cp_loading: false,
        mostrarCuadroCupon: false,
        cuponCodigo: '',
        aplicandoCupon: false,
        procesando_pedido: false,
        email_valido: false,
        telefono_valido: false,
        metodo_pago: 'card',
        metodos_pago: [
        {
            ID: 'card',
            NOMBRE: 'Tarjeta de crédito/débito',
            ICONO: 'fas fa-credit-card',
            DESCRIPCION: 'Pago inmediato con tarjeta'
        },
        {
            ID: 'store',
            NOMBRE: 'Pago en efectivo',
            ICONO: 'fas fa-store',
            DESCRIPCION: 'Paga en efectivo en tiendas afiliadas'
        }
        ],
        direcciones_envio: [],
        direccion_envio_seleccionada_id: '',
        tarjetas_regalo_destinatarios: [],
        email_destinatarios_validos: {}
    },
    computed:
    {
        mostrarOpcionPickup()
        {
            return this.PICKUP_AVAILABLE === 1 || this.PICKUP_AVAILABLE === true;
        },

        productosConPickup()
        {
            return this.carrito.filter(item => parseInt(item.PERMITE_PICKUP, 10) === 1);
        },

        productosSinPickup()
        {
            return this.carrito.filter(item => parseInt(item.PERMITE_PICKUP, 10) === 0);
        },

        productosAgotados()
        {
            return this.carrito.filter(item => Number(item.PRODUCTO_AGOTADO) === 1);
        },

        nombresAgotados()
        {
            return this.productosAgotados.map(p => `${p.SKU} - ${p.NOMBRE_PRODUCTO}`).join(', ');
        },

        todosPermitPickup()
        {
            return this.carrito.length > 0 && this.productosSinPickup.length === 0;
        },

        mostrarOpcionPickup()
        {
            return (this.PICKUP_AVAILABLE === 1 || this.PICKUP_AVAILABLE === true) && this.todosPermitPickup;
        },

        puede_pickup()
        {
            return this.mostrarOpcionPickup;
        },

        itemsPickup()
        {
            return this.productosConPickup;
        },

        itemsNoPickup()
        {
            return this.productosSinPickup;
        },

        hayMezclaEnvioPickup()
        {
            return false;
        },

        solo_pickup()
        {
            return false;
        },

        solo_envio()
        {
            return !this.mostrarOpcionPickup;
        },

        tipoEntregaOpciones()
        {
            if(this.hayMezclaEnvioPickup)
            {
                return [
                {
                    ID: 'PICKUP',
                    TEXTO: 'Recoger en sucursal'
                }];
            }
            else if(this.solo_pickup)
            {
                return [
                {
                    ID: 'PICKUP',
                    TEXTO: 'Recoger en sucursal'
                }];
            }
            else if(this.solo_envio)
            {
                return [
                {
                    ID: 'ENVÍO',
                    TEXTO: 'Envío a domicilio'
                }];
            }
            else
            {
                return [
                {
                    ID: 'ENVÍO',
                    TEXTO: 'Envío a domicilio'
                },
                {
                    ID: 'PICKUP',
                    TEXTO: 'Recoger en sucursal'
                }];
            }
        },

        tipoEntregaDeshabilitado()
        {
            return this.hayMezclaEnvioPickup || this.solo_pickup || this.solo_envio;
        },

        cp_valido()
        {
            const cp = (this.direccion.CODIGO_POSTAL || '').trim();
            if(cp.length !== 5) return false;
            const clave_estado = this.direccion.ESTADO_COSTO_ENVIO?.CLAVE || null;
            // El CP es válido solo si existe en la lista y (si hay estado elegido) pertenece a ese estado
            const ok = this.codigos_cp.some(item =>
                String(item.CLAVE).padStart(5, '0') === cp &&
                (!clave_estado || item.ESTADO === clave_estado)
            );
            return ok;
        },

        mensajeCP()
        {
            const cp = (this.direccion.CODIGO_POSTAL || '').trim();
            if(cp.length !== 5 || this.cp_loading) return '';
            if(this.cp_valido) return '';
            // Buscar el CP en los resultados SIN FILTRO para saber a qué estado pertenece
            const hit = this.codigos_cp_all.find(x => String(x.CLAVE).padStart(5, '0') === cp);
            if(!hit)
            {
                return 'Código postal no reconocido';
            }
            // Convertir la CLAVE (p.ej. 'BCS') a nombre completo (p.ej. 'Baja California Sur')
            const estado_real = this.estados_costos_envio.find(e => e.CLAVE === hit.ESTADO);
            const nombre_real = estado_real ? estado_real.ESTADO : hit.ESTADO;
            if(this.direccion.ESTADO_COSTO_ENVIO)
            {
                return `El CP no pertenece al estado seleccionado; pertenece a ${nombre_real}.`;
            }
            else
            {
                return `Código postal válido en ${nombre_real}. Selecciona ese estado.`;
            }
        },

        hayTarjetaRegalo()
        {
            return this.carrito.some(producto => producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO === "1" || parseInt(producto.ES_TARJETA_REGALO) === 1);
        },

        soloTarjetasRegalo()
        {
            if(this.carrito.length === 0) return false;
            return this.carrito.every(producto => producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO === "1" || parseInt(producto.ES_TARJETA_REGALO) === 1);
        },

        tarjetasRegaloEnCarrito()
        {
            const tarjetas = [];
            if(!this.carrito || this.carrito.length === 0) return tarjetas;
            this.carrito.forEach(producto =>
            {
                const es_tarjeta = producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO === "1" || parseInt(producto.ES_TARJETA_REGALO) === 1;
                if(es_tarjeta)
                {
                    const cantidad = parseInt(producto.CANTIDAD) || 1;
                    const precio_unitario = parseFloat(producto.PRECIO_UNITARIO) || parseFloat(producto.PRECIO_REFERENCIA) || 0;
                    for(let i = 0; i < cantidad; i++)
                    {
                        tarjetas.push({
                            ID_PRODUCTO: producto.ID_PRODUCTO,
                            NOMBRE_PRODUCTO: producto.NOMBRE_PRODUCTO,
                            MONTO: precio_unitario,
                            INDEX: tarjetas.length
                        });
                    }
                }
            });
            return tarjetas;
        },
    },

    mounted: async function()
    {
        this.uuid = localStorage.getItem("UUID_USER_NOT_LOGGED_IN");
        await this.get_productos();
        await this.obtenerCostosEnvio();
        await this.get_all_almacenes();
        await this.get_estado_costo_envio();
        await this.get_monto_minimo_envio_gratis();
        this.enviar_recordatorio_carritos();

        if(GLOBAL_ID && GLOBAL_ID !== '0')
        {
            await this.cargar_datos_usuario_logueado();
        }

        this.$nextTick(() =>
        {
            if(this.soloTarjetasRegalo)
            {
                this.datos_contacto.TIPO = "ENVÍO";
            }
            else if(this.hayMezclaEnvioPickup)
            {
                this.datos_contacto.TIPO = "PICKUP";
            }
            else if(this.solo_pickup)
            {
                this.datos_contacto.TIPO = "PICKUP";
            }
            else if(this.solo_envio)
            {
                this.datos_contacto.TIPO = "ENVÍO";
            }
        });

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
            if(this.cuponValidar) this.cuponAplicado = datos.cupon;
            this.subtotal = this.carritoTotal();
            this.cantidad = datos.cantidad;
        });
    },

    watch:
    {
        'direccion.CODIGO_POSTAL': function(nuevo)
        {
            // sólo inicia búsqueda con 3-5 dígitos numéricos
            const prefijo = (nuevo || '').replace(/\D/g, '');
            if(prefijo.length < 3 || prefijo.length > 5)
            {
                this.codigos_cp = [];
                return;
            }
            this.buscarCP(prefijo);
        },
        soloTarjetasRegalo: function(newVal)
        {
            if(newVal && this.datos_contacto.TIPO !== "ENVÍO")
            {
                this.datos_contacto.TIPO = "ENVÍO";
            }
        },
        'datos_contacto.TIPO': function(newVal, oldVal)
        {
            if(newVal === 'ENVÍO')
            {
                this.sucursal_elegida = null;
                TIPO = "ENVÍO";
                if(!this.soloTarjetasRegalo)
                {
                    this.direccion = {
                        ESTADO_COSTO_ENVIO: null,
                        MUNICIPIO: null,
                        COLONIA: null,
                        CALLE: null,
                        NUMERO_INTERNO: null,
                        NUMERO_EXTERNO: null,
                        CODIGO_POSTAL: '',
                        REFERENCIAS: null,
                        CALLE_1: null,
                        CALLE_2: null,
                        INDICACIONES: null
                    };
                    this.costoenvio = 0;
                    this.calcular_total();
                }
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
                    CODIGO_POSTAL: '',
                    REFERENCIAS: null,
                    CALLE_1: null,
                    CALLE_2: null,
                    INDICACIONES: null
                };
                TIPO = "PICKUP";
                this.costoenvio = 0;
                this.calcular_total();
            }
        },
        'direccion.ESTADO_COSTO_ENVIO'(nuevo)
        {
            // vuelve a consultar con el estado recién elegido y lo que ya haya tecleado el usuario
            const prefijo = (this.direccion.CODIGO_POSTAL || '').replace(/\D/g, '').slice(0, 5);
            if(prefijo.length >= 3)
            {
                this.buscarCP(prefijo); // repuebla codigos_cp para ese estado
            }
            else
            {
                this.codigos_cp = []; // sin prefijo suficiente no mostramos sugerencias
            }
        },

        'datos_contacto.EMAIL': function(nuevo)
        {
            if(nuevo)
            {
                this.email_valido = this.validar_email(nuevo);
            }
            else
            {
                this.email_valido = false;
            }
        },

        'datos_contacto.TELEFONO': function(nuevo)
        {
            this.telefono_valido = this.validar_telefono(nuevo);
        },

        carrito: function(nuevo)
        {
            this.inicializar_destinatarios_tarjetas();
        },

        metodo_pago: function(nuevo)
        {
            if(nuevo === 'card' && this.datos_contacto.TELEFONO)
            {
                this.telefono_valido = this.validar_telefono(this.datos_contacto.TELEFONO);
            }
        }
    },

    methods:
    {
        inicializar_destinatarios_tarjetas: function()
        {
            const tarjetas = this.tarjetasRegaloEnCarrito;
            this.tarjetas_regalo_destinatarios = tarjetas.map((tarjeta, index) =>
            {
                const existente = this.tarjetas_regalo_destinatarios && this.tarjetas_regalo_destinatarios.find(t => t.INDEX === tarjeta.INDEX);
                return existente || {
                    INDEX: tarjeta.INDEX,
                    ID_PRODUCTO: tarjeta.ID_PRODUCTO,
                    NOMBRE_PRODUCTO: tarjeta.NOMBRE_PRODUCTO,
                    MONTO: tarjeta.MONTO,
                    NOMBRE: '',
                    EMAIL: '',
                    MENSAJE: ''
                };
            });
            this.$nextTick(() =>
            {
                this.tarjetas_regalo_destinatarios.forEach((destinatario, index) =>
                {
                    this.$set(this.email_destinatarios_validos, index, false);
                });
            });
        },

        validar_email_destinatario: function(index)
        {
            if(this.tarjetas_regalo_destinatarios[index] && this.tarjetas_regalo_destinatarios[index].EMAIL)
            {
                this.$set(this.email_destinatarios_validos, index, this.validar_email(this.tarjetas_regalo_destinatarios[index].EMAIL));
            }
            else
            {
                this.$set(this.email_destinatarios_validos, index, false);
            }
        },

        limpiar_email_destinatario: function(index)
        {
            if(!this.tarjetas_regalo_destinatarios[index]) return;
            let valor = this.tarjetas_regalo_destinatarios[index].EMAIL || '';
            const valorLimpio = valor.replace(/[,;:<>[\]{}|\\\/\s]/g, '');
            if(valorLimpio !== valor)
            {
                this.tarjetas_regalo_destinatarios[index].EMAIL = valorLimpio;
            }
        },

        formatoMoneda(valor)
        {
            if(isNaN(valor)) return '$0.00';
            return '$' + Number(valor).toLocaleString('es-MX',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        get_productos: async function()
        {
            const envioGratisAnterior = this.CARRITO_ENVIO_GRATIS;
            const response = await axios.get(`${global_apiserver}/public/nodum/carrito/?id_usuario=${GLOBAL_ID}&uuid=${this.uuid}`);
            this.carrito = response.data.data.INFO_CARRITO;
            if(this.carrito.length === 0)
            {
                window.location.href = ref_rel + 'tienda';
            }
            this.subtotal = response.data.data.SUBTOTAL;
            this.id_carrito = response.data.data.INFO_CARRITO[0].ID_CARRITO;
            this.PICKUP_AVAILABLE = response.data.data.PICKUP_AVAILABLE;
            const nuevoEnvioGratis = response.data.data.ENVIO_GRATIS;
            if(envioGratisAnterior && this.subtotal == 0 && this.cuponAplicado)
            {
                this.CARRITO_ENVIO_GRATIS = true;
            }
            else
            {
                this.CARRITO_ENVIO_GRATIS = nuevoEnvioGratis;
            }
            this.cuponAplicado = response.data.data.CUPON_INFO || null;
            this.$nextTick(() =>
            {
                this.recalcular_descuento();
                this.calcular_total();
                this.inicializar_destinatarios_tarjetas();
            });
        },

        cargar_datos_usuario_logueado: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0' || !usuario) return;
            
            const response_usuario = await axios.get(`${global_apiserver}/public/usuarios/get/usuario/?email=${encodeURIComponent(usuario)}`);
            
            if(response_usuario.data.response === 'success' && response_usuario.data.data)
            {
                const usuario_data = response_usuario.data.data;
                const nombre_completo = usuario_data.NOMBRE && usuario_data.APELLIDOS ? `${usuario_data.NOMBRE} ${usuario_data.APELLIDOS}`.trim() : null;
                
                if(nombre_completo && !this.datos_contacto.NOMBRE_CLIENTE) this.datos_contacto.NOMBRE_CLIENTE = nombre_completo;
                if(usuario_data.EMAIL && !this.datos_contacto.EMAIL)
                {
                    this.datos_contacto.EMAIL = usuario_data.EMAIL;
                    this.email_valido = this.validar_email(usuario_data.EMAIL);
                }
                if(usuario_data.TELEFONO && !this.datos_contacto.TELEFONO) this.datos_contacto.TELEFONO = usuario_data.TELEFONO;
            }

            await this.get_direcciones_envio();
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
            if(this.procesando_pedido)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ya se está procesando tu pedido',
                    text: 'Por favor espera a que se complete la operación.',
                    timer: 3000
                });
                return;
            }

            // Validación prioritaria para productos mixtos
            if(this.hayMezclaEnvioPickup)
            {
                const productos_pickup = this.itemsPickup.map(p => p.NOMBRE_PRODUCTO).join(', ');
                const productos_envio = this.itemsNoPickup.map(p => p.NOMBRE_PRODUCTO).join(', ');
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'No puedes mezclar productos de entrega',
                    html: `
                        <div class="text-left">
                            <p><strong>Tu carrito contiene productos con diferentes métodos de entrega:</strong></p>
                            <div class="mt-3">
                                <h6><i class="fas fa-store text-primary"></i> Solo recoger en sucursal:</h6>
                                <p class="ml-3">${productos_pickup}</p>
                            </div>
                            <div class="mt-3">
                                <h6><i class="fas fa-truck text-success"></i> Solo envío a domicilio:</h6>
                                <p class="ml-3">${productos_envio}</p>
                            </div>
                            <p class="mt-3"><strong>Por favor, haz pedidos separados para cada tipo de entrega.</strong></p>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            // Limpiar errores visuales previos
            const campos = [
            {
                key: 'NOMBRE_CLIENTE',
                selector: 'input[name="firstname"]',
                label: 'Nombre completo'
            },
            {
                key: 'TELEFONO',
                selector: 'input[name="phone"]',
                label: 'Teléfono'
            },
            {
                key: 'EMAIL',
                selector: 'input[name="email"]',
                label: 'Correo electrónico'
            },
            {
                key: 'CALLE',
                selector: 'input[name="streetaddress"]',
                label: 'Calle y número'
            },
            {
                key: 'NUMERO_EXTERNO',
                selector: 'input[name="externalnumber"]',
                label: 'Número exterior'
            },
            {
                key: 'CALLE_1',
                selector: 'input[name="street1"]',
                label: 'Entre calle 1'
            },
            {
                key: 'CALLE_2',
                selector: 'input[name="street2"]',
                label: 'Entre calle 2'
            },
            {
                key: 'COLONIA',
                selector: 'input[name="neighborhood"]',
                label: 'Colonia'
            },
            {
                key: 'MUNICIPIO',
                selector: 'input[name="city"]',
                label: 'Localidad / Ciudad'
            },
            {
                key: 'ESTADO_COSTO_ENVIO',
                selector: 'select[name="state"]',
                label: 'Estado'
            },
            {
                key: 'CODIGO_POSTAL',
                selector: 'input[name="zip"]',
                label: 'Código postal'
            },
            {
                key: 'REFERENCIAS',
                selector: 'textarea[name="references"]',
                label: 'Referencias'
            }, ];
            campos.forEach(c =>
            {
                const el = document.querySelector(c.selector);
                if(el) el.classList.remove('input-error');
            });
            let errores = [];
            let nombre = this.datos_contacto.NOMBRE_CLIENTE ? this.datos_contacto.NOMBRE_CLIENTE.trim() : '';
            let nombreValido = false;
            if(nombre !== '')
            {
                let partes = nombre.split(/\s+/).filter(p => p.trim().length >= 2);
                nombreValido = partes.length >= 3;
            }
            if(!nombreValido)
            {
                errores.push('- Nombre completo (mínimo 3 palabras: nombre, apellido paterno y materno)');
                const el = document.querySelector('input[name="firstname"]');
                if(el) el.classList.add('input-error');
            }
            if(!this.datos_contacto.TELEFONO || this.datos_contacto.TELEFONO.trim() === '')
            {
                errores.push('- Teléfono');
                const el = document.querySelector('input[name="phone"]');
                if(el) el.classList.add('input-error');
            }
            else if(this.metodo_pago === 'card' && !this.validar_telefono(this.datos_contacto.TELEFONO))
            {
                errores.push('- Teléfono debe tener exactamente 10 dígitos para pagos con tarjeta');
                const el = document.querySelector('input[name="phone"]');
                if(el) el.classList.add('input-error');
            }
            const email = this.datos_contacto.EMAIL ? this.datos_contacto.EMAIL.trim() : '';
            if(!email || !this.validar_email(email))
            {
                errores.push('- Correo electrónico no válido. Verifica que sea un correo electrónico válido.');
                const el = document.querySelector('input[name="email"]');
                if(el) el.classList.add('input-error');
            }
            if(this.datos_contacto.TIPO === "ENVÍO" && !this.soloTarjetasRegalo)
            {
                if(!this.direccion.CALLE || this.direccion.CALLE.trim() === '')
                {
                    errores.push('- Calle y número');
                    const el = document.querySelector('input[name="streetaddress"]');
                    if(el) el.classList.add('input-error');
                }
                const cp = this.direccion.CODIGO_POSTAL ? this.direccion.CODIGO_POSTAL.trim() : '';
                if(!this.cp_valido)
                {
                    errores.push('- Código postal válido');
                    const el = document.querySelector('input[name="zip"]');
                    if(el) el.classList.add('input-error');
                }

            if(!this.direccion.NUMERO_EXTERNO || this.direccion.NUMERO_EXTERNO.trim() === '')
            {
                errores.push('- Número exterior');
                const el = document.querySelector('input[name="externalnumber"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.CALLE_1 || this.direccion.CALLE_1.trim() === '')
            {
                errores.push('- Entre calle 1');
                const el = document.querySelector('input[name="street1"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.CALLE_2 || this.direccion.CALLE_2.trim() === '')
            {
                errores.push('- Entre calle 2');
                const el = document.querySelector('input[name="street2"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.COLONIA || this.direccion.COLONIA.trim() === '')
            {
                errores.push('- Colonia');
                const el = document.querySelector('input[name="neighborhood"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.MUNICIPIO || this.direccion.MUNICIPIO.trim() === '')
            {
                errores.push('- Localidad / Ciudad');
                const el = document.querySelector('input[name="city"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.ESTADO_COSTO_ENVIO || !this.direccion.ESTADO_COSTO_ENVIO.ESTADO)
            {
                errores.push('- Estado');
                const el = document.querySelector('select[name="state"]');
                if(el) el.classList.add('input-error');
            }

            if(!this.direccion.REFERENCIAS || this.direccion.REFERENCIAS.trim() === '')
            {
                errores.push('- Referencias');
                const el = document.querySelector('textarea[name="references"]');
                if(el) el.classList.add('input-error');
            }

            }
            if(this.datos_contacto.TIPO === "PICKUP" && !this.sucursal_elegida && !this.soloTarjetasRegalo)
            {
                errores.push('- Sucursal para recoger el pedido');
            }
            if(!this.terminos_y_condiciones)
            {
                errores.push('- Aceptar términos y condiciones');
            }
            if(this.hayTarjetaRegalo)
            {
                this.tarjetas_regalo_destinatarios.forEach((destinatario, index) =>
                {
                    if(!destinatario.NOMBRE || destinatario.NOMBRE.trim() === '')
                    {
                        errores.push(`- Nombre del destinatario de la tarjeta de regalo #${index + 1}`);
                    }
                    const email_destinatario = destinatario.EMAIL ? destinatario.EMAIL.trim() : '';
                    if(!email_destinatario || !this.validar_email(email_destinatario))
                    {
                        errores.push(`- Correo del destinatario de la tarjeta de regalo #${index + 1} (debe ser un correo válido)`);
                    }
                });
            }
            if(errores.length > 0)
            {
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Faltan campos obligatorios',
                    html: 'Por favor, completa o corrige los siguientes campos: <br> <br><ul style="text-align:left;">' + errores.map(e => `<li>${e}</li>`).join('') + '</ul>'
                });
                return;
            }
            this.guardado = true;
            this.procesando_pedido = true;
            bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Guardando pedido...");
            document.body.style.overflow = 'hidden';
            document.querySelector('html').style.overflow = 'hidden';
            let data = {
                DIRECCION: this.direccion,
                DATOS_CONTACTO: this.datos_contacto,
                ID_CARRITO: this.id_carrito,
                ID_ALMACEN: this.sucursal_elegida,
                ID_USUARIO: GLOBAL_ID ? GLOBAL_ID : null,
                TIPO_PAGO: this.metodo_pago
            };

            if(this.cuponAplicado && this.cuponAplicado.ID)
            {
                data.ID_CUPON = this.cuponAplicado.ID;
            }

            if(this.hayTarjetaRegalo)
            {
                data.TARJETAS_REGALO = this.tarjetas_regalo_destinatarios.map(destinatario => ({
                    NOMBRE_DESTINATARIO: destinatario.NOMBRE.trim(),
                    EMAIL_DESTINATARIO: destinatario.EMAIL.trim(),
                    MENSAJE: destinatario.MENSAJE ? destinatario.MENSAJE.trim() : ''
                }));
            }

            let pedido_ya_creado = false;
            let id_pedido_cupon100 = null;

            if(this.cuponAplicado && this.cuponAplicado.ES_TARJETA_REGALO == 1)
            {
                let response_ajustar = await axios.post(`${global_apiserver}/public/nodum/carrito/ajustar_cupon/`, data);
                if(response_ajustar.data.response === "success")
                {
                    let response_cupon100 = await axios.post(`${global_apiserver}/public/nodum/carrito/cupon100descuento/`, data);
                    if(response_cupon100.data.response === "success" && response_cupon100.data.data && response_cupon100.data.data.pedido_creado === true)
                    {
                        pedido_ya_creado = true;
                        id_pedido_cupon100 = response_cupon100.data.data.id_pedido;
                    }
                }
            }

            if(!pedido_ya_creado)
            {
                let response = await axios.post(`${global_apiserver}/public/nodum/carrito/pedido_pickup/`, data,);
                if(response.data.response === "success")
                {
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
                        let url_payment = `${ref_rel}payment?orden=${id_orden}`;
                        if(this.metodo_pago)
                        {
                            url_payment += `&metodo=${this.metodo_pago}`;
                        }
                        if(GLOBAL_ID && GLOBAL_ID !== '0')
                        {
                            url_payment += `&id_usuario=${GLOBAL_ID}`;
                        }
                        if(this.uuid)
                        {
                            url_payment += `&uuid=${this.uuid}`;
                        }
                        window.location.replace(url_payment);
                    });
                }
                else
                {
                    desbloquear_pagina();
                    if(response.data.message && response.data.message.includes("SOP-000173"))
                    {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Orden ya procesada',
                            text: 'Ya has completado tu compra anteriormente. Si tienes dudas sobre tu pedido, contacta a nuestro equipo de soporte.',
                            timer: 3000
                        }).then(() => {
                            window.location.href = './inicio';
                        });
                    }
                    else
                    {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Algo salió mal!',
                            html: response.data.message,
                            timer: 15000,
                        }).then((_result) => {
                            window.location.reload();
                        });
                    }
                }
            }
            else
            {
                desbloquear_pagina();
                Swal.fire(
                {
                    icon: 'success',
                    title: '¡Pedido registrado!',
                    text: 'Tu pedido se ha registrado exitosamente con el número de orden: ' + id_pedido_cupon100,
                    timer: 3000,
                }).then((_result) =>
                {
                    bloquear_pagina("rgba(0, 0, 0, 0.8)", 0.2, "Redirigiendo...");
                    const id_orden = id_pedido_cupon100;
                    let url_payment = `${ref_rel}payment?orden=${id_orden}`;
                    if(this.metodo_pago)
                    {
                        url_payment += `&metodo=${this.metodo_pago}`;
                    }
                    if(GLOBAL_ID && GLOBAL_ID !== '0')
                    {
                        url_payment += `&id_usuario=${GLOBAL_ID}`;
                    }
                    if(this.uuid)
                    {
                        url_payment += `&uuid=${this.uuid}`;
                    }
                    window.location.replace(url_payment);
                });
            }
            this.procesando_pedido = false;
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
            if(this.cuponValidar) this.datosOrden.CUPON = this.cuponAplicado;
            if(this.cuponValidar && this.total == 0) this.datosOrden.PAGO_CON = "Cupon";
            if(this.recogerTienda)
            {
                this.datosOrden.RECOGER_TIENDA = 1;
                this.datosOrden.COSTOS_ENVIO = JSON.stringify(
                {
                    "COSTO_ENVIO": "0.00",
                    "TIPO_ENVIO": "Recoger"
                });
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
                                // window.location.replace(`${ref_rel}pago?orden=${response.data.id}`);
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
            if(descuento && this.cuponAplicado)
            {
                let descuento_valor = 0;
                // Si el cupón es para productos específicos, calcular descuento solo sobre esos productos
                if(this.cuponAplicado.VENTAS_PRODUCTOS === 'Productos' && this.cuponAplicado.PRODUCTOS_APLICABLES)
                {
                    let subtotal_productos_elegibles = 0;
                    this.carrito.forEach(producto =>
                    {
                        if(this.cuponAplicado.PRODUCTOS_APLICABLES.includes(producto.ID_PRODUCTO.toString()))
                        {
                            let precio = parseFloat(producto.PRECIO.replaceAll(',', '')) * 100;
                            subtotal_productos_elegibles += precio * producto.CANTIDAD;
                        }
                    });
                    if(this.cuponAplicado.TIPO === 'Porcentaje')
                    {
                        descuento_valor = subtotal_productos_elegibles * (parseFloat(this.cuponAplicado.VALOR) / 100);
                    }
                    else
                    {
                        descuento_valor = Math.min(parseFloat(this.cuponAplicado.VALOR) * 100, subtotal_productos_elegibles);
                    }
                }
                else
                {
                    // Cupón para todo el carrito (comportamiento original)
                    if(this.cuponAplicado.TIPO === 'Porcentaje')
                    {
                        descuento_valor = total * (parseFloat(this.cuponAplicado.VALOR) / 100);
                    }
                    else
                    {
                        descuento_valor = parseFloat(this.cuponAplicado.VALOR) * 100;
                    }
                }
                total -= descuento_valor;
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
            let response = await axios.get(global_apiserver + "/public/nodum/ventas/estados/costos_envio/");
            this.estados_costos_envio = response.data.data;
        },

        get_monto_minimo_envio_gratis: async function()
        {
            const response = await axios.get(`${global_apiserver}/public/nodum/configuraciones/monto_minimo_envio_gratis/`)
            if(response.data.response == "success")
            {
                this.monto_minimo_envio_gratis = response.data.data.monto_minimo;
            }
        },

        async calcular_envio()
        {
            if(this.datos_contacto.TIPO === 'PICKUP')
            {
                this.costoenvio = 0;
                this.calcular_total();
                return;
            }
            // Si el carrito solo contiene tarjetas de regalo, el envío es gratis
            if(this.soloTarjetasRegalo)
            {
                this.costoenvio = 0;
                this.calcular_total();
                return;
            }
            // Si hay un cupón del 100%, el envío también es gratis
            if(this.cuponAplicado && this.cuponAplicado.TIPO === 'Porcentaje' && parseFloat(this.cuponAplicado.VALOR) === 100)
            {
                this.costoenvio = 0;
                this.calcular_total();
                return;
            }
            const estado = this.direccion.ESTADO_COSTO_ENVIO;
            if(!estado || !estado.ESTADO)
            {
                this.costoenvio = 0;
                this.calcular_total();
                Swal.fire(
                {
                    icon: 'warning',
                    title: 'Selecciona un estado'
                });
                return;
            }
            const respuesta = await axios.get(`${global_apiserver}/public/nodum/carrito/calcular_envio_dhl/`, { params: { id_carrito: this.id_carrito, estado_costo: estado.ESTADO, } });
            if(respuesta.data.response === 'success')
            {
                // Siempre verificar primero si el carrito tiene envío gratis
                if(this.CARRITO_ENVIO_GRATIS === 1 || this.CARRITO_ENVIO_GRATIS === true)
                {
                    this.costoenvio = 0;
                    this.calcular_total();
                    Swal.fire(
                    {
                        icon: 'success',
                        title: 'Envío gratis',
                        text: '¡Felicidades! Tu compra califica para envío gratis.'
                    });
                }
                else
                {
                    this.costoenvio = parseFloat(respuesta.data.data.costo_base).toFixed(2);
                    if(this.direccion.ESTADO_COSTO_ENVIO)
                    {
                        this.direccion.ESTADO_COSTO_ENVIO.COSTO_ENVIO = parseFloat(this.costoenvio);
                    }
                    this.calcular_total();
                    if(this.costoenvio <= 0)
                    {
                        Swal.fire(
                        {
                            icon: 'success',
                            title: 'Envío gratis',
                            text: '¡Felicidades! Tu compra califica para envío gratis.'
                        });
                    }
                    else
                    {
                        Swal.fire(
                        {
                            icon: 'success',
                            title: 'Costo de envío actualizado',
                            text: `Se calcularon $${this.costoenvio} MXN`
                        });
                    }
                }
            }
            else
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: respuesta.data.message
                });
            }
        },

        recalcular_descuento: function()
        {
            if(!this.cuponAplicado)
            {
                this.descuento = 0;
                return;
            }

            
            // Validar que VALOR sea un número válido
            let val = 0;
            if(this.cuponAplicado.VALOR !== null && this.cuponAplicado.VALOR !== undefined && this.cuponAplicado.VALOR !== '')
            {
                val = parseFloat(this.cuponAplicado.VALOR);
                if(isNaN(val))
                {
                    val = 0;
                }
            }
            else
            {
                val = 0;
            }
            let d = 0;
            const costo_envio = parseFloat(this.costoenvio || 0);
            const base_calculo = this.subtotal + costo_envio;
            // Si el cupón es para productos específicos, calcular descuento solo sobre esos productos
            if(this.cuponAplicado.VENTAS_PRODUCTOS === 'Productos' && this.cuponAplicado.PRODUCTOS_APLICABLES && this.cuponAplicado.TIPO)
            {
                let subtotal_productos_elegibles = 0;
                // Calcular subtotal solo de los productos elegibles para el cupón
                if(this.carrito && this.carrito.length > 0)
                {
                    this.carrito.forEach(producto =>
                    {
                        if(this.cuponAplicado.PRODUCTOS_APLICABLES.includes(producto.ID_PRODUCTO.toString()))
                        {
                            let precio = parseFloat(producto.PRECIO_REFERENCIA.replaceAll(',', ''));
                            subtotal_productos_elegibles += precio * producto.CANTIDAD;
                        }
                    });
                }
                else
                {
                    // Si no hay carrito, usar el subtotal general
                    subtotal_productos_elegibles = this.subtotal;
                }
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
                else if(this.cuponAplicado.TIPO === 'Cantidad')
                {
                    d = Math.min(val, base_calculo);
                }
                else
                {
                    d = 0;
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

        calcular_total()
        {
            // Recalcular descuento primero
            this.recalcular_descuento();
            // Si es PICKUP, siempre envío gratis
            if(this.datos_contacto.TIPO === 'PICKUP')
            {
                this.costoenvio = 0;
            }
            // Si el carrito solo contiene tarjetas de regalo, el envío es gratis
            else if(this.soloTarjetasRegalo)
            {
                this.costoenvio = 0;
            }
            else if(this.CARRITO_ENVIO_GRATIS)
            {
                this.costoenvio = 0;
            }
            else if(this.cuponAplicado &&
                this.cuponAplicado.TIPO === 'Porcentaje' &&
                parseFloat(this.cuponAplicado.VALOR) === 100)
            {
                this.costoenvio = 0;
            }
            const total_calculado = (this.subtotal - this.descuento + Number(this.costoenvio));
            this.total = total_calculado.toFixed(2);
        },

        aplicar_cupon: async function()
        {
            if(!this.cuponCodigo)
            {
                return Swal.fire('Escribe un cupón');
            }
            const envio_gratis_original = this.CARRITO_ENVIO_GRATIS;
            const payload = {
                id_carrito: this.id_carrito,
                codigo_cupon: this.cuponCodigo.toUpperCase(),
                productos: this.carrito.map(p => p.ID_PRODUCTO)
            };
            let respuesta = await axios.post(`${global_apiserver}/public/nodum/carrito/aplicar_cupon/`, payload);
            if(respuesta.data.response === 'success')
            {
                await this.get_productos();
                const es_cupon_100 = this.cuponAplicado &&
                    this.cuponAplicado.TIPO === 'Porcentaje' &&
                    parseFloat(this.cuponAplicado.VALOR) === 100;
                let mensaje_cupon = 'El cupón se ha aplicado correctamente.';
                if(es_cupon_100)
                {
                    mensaje_cupon = '¡Cupón del 100% aplicado! Productos y envío gratuitos.';
                }
                Swal.fire(
                {
                    title: '¡Cupón aplicado!',
                    text: mensaje_cupon,
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
                this.mostrarCuadroCupon = false;
                this.cuponCodigo = '';
                this.calcular_total();
            }
            else
            {
                Swal.fire(
                {
                    title: 'Cupón inválido',
                    text: respuesta.data.message || 'Error al aplicar el cupón.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }
        },

        quitar_cupon: async function()
        {
            this.cuponAplicado = null;
            this.descuento = 0;
            this.cuponValidar = false;
            const respuesta = await axios.delete(`${global_apiserver}/public/nodum/carrito/eliminar_cupon_carrito/`, { params: { id_carrito: this.id_carrito } });
            if(respuesta.data.response !== 'success')
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error al eliminar el cupón',
                    html: respuesta.data.message
                });
            }
            else
            {
                Swal.fire(
                {
                    icon: 'success',
                    title: 'Cupón eliminado',
                    text: 'El cupón se ha eliminado correctamente.'
                });
                await this.get_productos();
                if(this.datos_contacto.TIPO === 'ENVÍO' && this.direccion.ESTADO_COSTO_ENVIO)
                {
                    await this.calcular_envio();
                }
                else
                {
                    this.calcular_total();
                }
            }
        },

        validarNombreCompleto: function()
        {
            let nombre = this.datos_contacto.NOMBRE_CLIENTE ? this.datos_contacto.NOMBRE_CLIENTE.trim() : '';
            if(nombre === '') return false;
            let partes = nombre.split(/\s+/).filter(p => p.trim().length >= 2);
            return partes.length >= 3;
        },

        capitalizarNombre: function()
        {
            if(!this.datos_contacto.NOMBRE_CLIENTE) return;

            let nombre = this.datos_contacto.NOMBRE_CLIENTE.trim();
            if(nombre === '') return;

            let partes = nombre.split(/\s+/).filter(p => p.trim().length >= 1);
            let nombreCapitalizado = partes.map(palabra => 
                palabra.trim().charAt(0).toUpperCase() + palabra.trim().slice(1).toLowerCase()
            ).join(' ');

            this.datos_contacto.NOMBRE_CLIENTE = nombreCapitalizado;
        },

        async buscarCP(prefijo)
        {
            this.cp_loading = true;
            // Asegura que tomamos la CLAVE ('BCN', 'CMX', etc.). Si no existe, cae al nombre.
            const estado_clave = this.direccion.ESTADO_COSTO_ENVIO ? (this.direccion.ESTADO_COSTO_ENVIO.CLAVE || this.direccion.ESTADO_COSTO_ENVIO.ESTADO || '') : '';
            const resp = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, { params: { q: prefijo, estado: estado_clave } });
            if(resp.data && resp.data.response === 'success')
            {
                this.codigos_cp = resp.data.data || [];
                // Si ya hay 5 dígitos, intenta autocompletar el estado desde esta lista filtrada
                const cp_5 = (this.direccion.CODIGO_POSTAL || '').slice(0, 5);
                if(cp_5.length === 5)
                {
                    const hit = this.codigos_cp.find(x => String(x.CLAVE).padStart(5, '0') === cp_5);
                    if(hit)
                    {
                        const cpestado_obj = this.estados_costos_envio.find(e => e.CLAVE === hit.ESTADO);
                        if(cpestado_obj && (!this.direccion.ESTADO_COSTO_ENVIO || this.direccion.ESTADO_COSTO_ENVIO.CLAVE !== cpestado_obj.CLAVE))
                        {
                            this.direccion.ESTADO_COSTO_ENVIO = cpestado_obj; // autoselecciona en el <select>
                        }
                    }
                }
            }
            else
            {
                this.codigos_cp = [];
            }
            //  Si el usuario ya escribió 5 dígitos y NO coincide con el estado elegido,
            const cp_5 = (this.direccion.CODIGO_POSTAL || '').slice(0, 5);
            if(cp_5.length === 5)
            {
                const coincide_con_estado = this.codigos_cp.some(x =>
                    String(x.CLAVE).padStart(5, '0') === cp_5 && (!estado_clave || x.ESTADO === estado_clave)
                );
                if(!coincide_con_estado)
                {
                    if(this.codigos_cp_all === undefined) this.$set(this, 'codigos_cp_all', []);
                    const resp_todo = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, { params: { q: prefijo, estado: '' } });
                    const lista_todo = (resp_todo.data && resp_todo.data.response === 'success') ? (resp_todo.data.data || []) : [];
                    this.codigos_cp_all = lista_todo;
                    // Si aún no hay estado elegido, autocompleta según el CP real
                    if(!this.direccion.ESTADO_COSTO_ENVIO)
                    {
                        const hit_todo = lista_todo.find(x => String(x.CLAVE).padStart(5, '0') === cp_5);
                        if(hit_todo)
                        {
                            const cpestado_obj = this.estados_costos_envio.find(e => e.CLAVE === hit_todo.ESTADO);
                            if(cpestado_obj) this.direccion.ESTADO_COSTO_ENVIO = cpestado_obj;
                        }
                    }
                }
            }
            this.cp_loading = false;
        },

        validar_email: function(email)
        {
            if(!email || typeof email !== 'string') return false;
            email = email.trim();
            if(email.length === 0) return false;
            if(email.length > 254) return false;
            if(email.startsWith(',') || email.startsWith('@') || email.startsWith(' ') || email.startsWith('.')) return false;
            if(email.endsWith(',') || email.endsWith(' ') || email.endsWith('.')) return false;
            const partes = email.split('@');
            if(partes.length !== 2) return false;
            const [local, dominio] = partes;
            if(!local || local.length === 0 || local.length > 64) return false;
            if(!dominio || dominio.length === 0 || dominio.length > 253) return false;
            if(local.startsWith('.') || local.endsWith('.')) return false;
            if(local.includes('..')) return false;
            if(dominio.startsWith('.') || dominio.endsWith('.') || dominio.startsWith('-') || dominio.endsWith('-')) return false;
            if(dominio.includes('..') || dominio.includes('--')) return false;
            const caracteresInvalidosLocal = /[^a-zA-Z0-9._+-]/;
            if(caracteresInvalidosLocal.test(local)) return false;
            const caracteresInvalidosDominio = /[^a-zA-Z0-9.-]/;
            if(caracteresInvalidosDominio.test(dominio)) return false;
            if(!dominio.includes('.')) return false;
            const partesDominio = dominio.split('.');
            if(partesDominio.length < 2) return false;
            const extension = partesDominio[partesDominio.length - 1];
            if(extension.length < 2 || extension.length > 10) return false;
            if(!/^[a-zA-Z0-9]/.test(local)) return false;
            if(!/^[a-zA-Z0-9]/.test(dominio)) return false;
            if(local.length === 1 && !/^[a-zA-Z0-9]$/.test(local)) return false;
            const regexEmail = /^[a-zA-Z0-9][a-zA-Z0-9._+-]*@[a-zA-Z0-9][a-zA-Z0-9.-]*[a-zA-Z0-9]\.[a-zA-Z]{2,}$/;
            return regexEmail.test(email);
        },

        validar_telefono: function(telefono)
        {
            if(!telefono) return false;
            const telefono_limpio = telefono.replace(/[^0-9]/g, '');
            return telefono_limpio.length === 10;
        },

        limpiar_email: function(event)
        {
            let valor = this.datos_contacto.EMAIL || '';
            const valorLimpio = valor.replace(/[,;:<>[\]{}|\\\/\s]/g, '');
            if(valorLimpio !== valor)
            {
                this.datos_contacto.EMAIL = valorLimpio;
            }
        },

        validar_email_tiempo_real: function()
        {
            if(this.datos_contacto.EMAIL)
            {
                this.email_valido = this.validar_email(this.datos_contacto.EMAIL);
            }
            else
            {
                this.email_valido = false;
            }
        },


        get_direcciones_envio: async function()
        {
            if(!GLOBAL_ID || GLOBAL_ID === '0') return;

            const response = await axios.get(`${global_apiserver}/public/nodum/direcciones_envio/obtener/checkout/?id_usuario=${GLOBAL_ID}`);

            if(response.data && response.data.response === 'success' && response.data.data)
            {
                this.direcciones_envio = response.data.data || [];
                
                if(this.direcciones_envio.length > 0)
                {
                    const direccion_principal = this.direcciones_envio.find(d => d.ES_PRINCIPAL == 1 || d.PREDETERMINADA == 1);
                    
                    if(direccion_principal)
                    {
                        this.direccion_envio_seleccionada_id = direccion_principal.ID;
                    }
                    else
                    {
                        this.direccion_envio_seleccionada_id = this.direcciones_envio[0].ID;
                    }
                    
                    await this.cargar_direccion_envio_seleccionada();
                }
            }
        },

        cargar_direccion_envio_seleccionada: async function()
        {
            if(!this.direccion_envio_seleccionada_id || this.direccion_envio_seleccionada_id === '') return;
            
            const direccion = this.direcciones_envio.find(d => d.ID == this.direccion_envio_seleccionada_id);
            
            if(!direccion) return;
            
            this.direccion.CALLE = direccion.CALLE || '';
            this.direccion.NUMERO_EXTERNO = direccion.NUMERO_EXTERNO || '';
            this.direccion.NUMERO_INTERNO = direccion.NUMERO_INTERNO || '';
            this.direccion.COLONIA = direccion.COLONIA || '';
            this.direccion.MUNICIPIO = direccion.MUNICIPIO || '';
            this.direccion.CODIGO_POSTAL = direccion.CODIGO_POSTAL || '';
            this.direccion.REFERENCIAS = direccion.REFERENCIAS || '';
            this.direccion.INDICACIONES = direccion.INDICACIONES || '';
            this.direccion.CALLE_1 = direccion.CALLE_1 || '';
            this.direccion.CALLE_2 = direccion.CALLE_2 || '';
            
            if(direccion.ESTADO && this.estados_costos_envio && this.estados_costos_envio.length > 0)
            {
                const estado_costo = this.estados_costos_envio.find(ec => 
                    normalizaNombreEstado(ec.ESTADO) === normalizaNombreEstado(direccion.ESTADO)
                );
                
                if(estado_costo)
                {
                    this.direccion.ESTADO_COSTO_ENVIO = estado_costo;
                }
            }
            
            this.$nextTick(() => {
                if(this.direccion.CODIGO_POSTAL && this.datos_contacto.TIPO === 'ENVÍO')
                {
                    setTimeout(() => this.calcular_envio(), 500);
                }
            });
        },

        obtener_nombre_direccion_envio: function(direccion)
        {
            if(!direccion) return '';
            
            if(direccion.ES_PRINCIPAL == 1 || direccion.PREDETERMINADA == 1)
            {
                return 'Dirección principal';
            }
            
            const index = this.direcciones_envio.findIndex(d => d.ID === direccion.ID);
            
            if(index === 0)
            {
                return 'Dirección principal';
            }
            else if(index > 0)
            {
                return `Dirección ${index + 1}`;
            }
            
            return 'Dirección sin nombre';
        },

        enviar_recordatorio_carritos: async function()
        {
            const { origin, pathname } = window.location;
            const segmentos = pathname.split('/').filter(Boolean);
            if(segmentos.length === 0)
            {
                segmentos.push('carrito');
            }
            else
            {
                segmentos[segmentos.length - 1] = 'carrito';
            }
            const url_carrito = origin + '/' + segmentos.join('/');
            await axios.post(`${global_apiserver}/public/nodum/carrito/enviar_recordatorio/`, {
                url_carrito: url_carrito
            });
        },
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
