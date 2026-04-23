axios.defaults.headers.common['token'] = global_token; // for all requests

//===Instancia para proceso de facturacion===
var appFactura = new Vue(
{
    el: '#vue-factura',
    data:
    {
        // Datos del pedido (paso 1)
        rfc: "",
        pedido: "",
        email: "",
        fecha: "",
        nombre_almacen: "",
        pedido_facturado: false,
        pedido_asociado_a_cliente: false,
        datos_factura: {
            razon_social_emisor: '',
            razon_social_cliente: '',
            uuid: '',
            total: '',
            id_factura: ''
        },
        timbres_descarga: {},
        logo_empresa: null,
        nombre_empresa: null,
        informacion_fiscal: {},
        informacion_concepto: {},
        
        // Datos del cliente para edición (paso 2)
        razon_social: "",
        codigo_postal: "",
        telefono: "",
        regimen_fiscal: [],
        regimen_fiscal_elegido: "",
        uso_cfdi: [],
        uso_cfdi_elegido: "",
        direccion_calle: "",
        direccion_numero_exterior: "",
        direccion_numero_interior: "",
        direccion_colonia: "",
        direccion_municipio: "",
        direccion_estado: "",
        
        // Estados de validación
        cliente_valido: false,
        pedido_valido: false,
        paso_actual: 1,
        preview: false,
        cliente_actualizado: false,
        cargando_desde_bd: false,
        
        // Datos de factura
        total_factura: "",
        cantidad_productos: 0,
        
        // Código postal
        codigos_cp: [],
        codigos_cp_all: [],
        cp_loading: false,
        
        // Estados, municipios y colonias para dropdowns
        estados: [],
        municipios: [],
        colonias: [],
        clave_estado: '',
        clave_municipio: '',
        clave_colonia: '',
        
        // Intervalo para verificar expiración
        verificar_expiracion_interval: null,

        //Datos de la compra para facturacion
        exportacion: "01",
        efecto_comprobante: "I",
        moneda: "MXN",
        descripcion_moneda: "",
        descripcion_exportacion: "",
        descripcion_efecto_comprobante: "",
        descripcion_metodo_pago: "",
        descripcion_forma_pago: "",
        metodo_pago: "PUE",
        forma_pago: "",
        lista_formas_pago: [],
        forma_pago_descripcion: "",
        total_compra: 0,
        total_productos: 0,
        email_contacto: "",
    },
    mounted: async function()
    {
        await this.get_all_regimen_fiscal();
        await this.get_all_formas_pago();
        await this.get_estados();
        await this.recuperar_estado_pedido();
        await this.recuperar_estado_cliente();
    },
    
    watch: {
        //Obtencion de regimen fiscal elegido
        regimen_fiscal_elegido: function(reg_elegido) 
        {
            this.get_all_CFDI_by_regimen();
        },

        //Busqueda de codigo postal
        'codigo_postal': function(nuevo)
        {
            const prefijo = (nuevo || '').replace(/\D/g, '');
            
            if(prefijo.length === 5)
            {
                this.get_colonias_por_cp();
            }
            else if(prefijo.length < 3 || prefijo.length > 5)
            {
                this.codigos_cp = [];
                return;
            }
            this.buscarCP(prefijo);
        },

        clave_estado: function(nueva_clave)
        {
            if(nueva_clave)
            {
                this.clave_municipio = '';
                this.clave_colonia = '';
                this.colonias = [];
                this.municipios = [];
                if(!this.cargando_desde_bd)
                {
                    this.codigo_postal = '';
                    this.codigos_cp = [];
                    this.codigos_cp_all = [];
                }
                this.get_municipios();
            }
            else
            {
                this.clave_municipio = '';
                this.clave_colonia = '';
                this.municipios = [];
                this.colonias = [];
            }
            
            if(!this.cargando_desde_bd)
            {
                const prefijo = (this.codigo_postal || '').replace(/\D/g, '').slice(0, 5);
                if(prefijo.length >= 3)
                {
                    this.buscarCP(prefijo);
                }
            }
        }
    },
    computed: {
        //Validacion de codigo postal con estado
        cp_valido_estado()
        {
            const cp = (this.codigo_postal || '').trim();
            if(cp.length !== 5) return false;
            if(!this.clave_estado) return true;
            const ok = this.codigos_cp.some(item =>
                String(item.CLAVE).padStart(5, '0') === cp &&
                item.ESTADO === this.clave_estado
            );
            return ok;
        },

        //Mensaje de error para codigo postal
        mensaje_cp_estado()
        {
            const cp = (this.codigo_postal || '').trim();
            if(cp.length !== 5 || this.cp_loading) return '';
            if(this.cp_valido_estado) return '';
            const hit = this.codigos_cp_all.find(x => String(x.CLAVE).padStart(5, '0') === cp);
            if(!hit)
            {
                return 'Código postal no reconocido';
            }
            const estado_real = this.estados.find(e => e.clave === hit.ESTADO);
            const nombre_real = estado_real ? estado_real.nombre : hit.ESTADO;
            if(this.clave_estado)
            {
                return `El código postal no pertenece al estado seleccionado; pertenece a ${nombre_real}.`;
            }
            return '';
        },

        //Validacion completa de datos para continuar al paso 3
        datos_completos_para_paso_3()
        {
            if(!this.cliente_valido) return false;
            
            const razon_social_valida = (this.razon_social || '').trim().length >= 5;
            const rfc_valido = (this.rfc || '').trim().length >= 12;
            const regimen_fiscal_valido = !!this.regimen_fiscal_elegido;
            const uso_cfdi_valido = !!this.uso_cfdi_elegido;
            const forma_pago_valida = !!this.forma_pago;
            const email_valido = (this.email || '').trim().length > 0 && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email);
            
            const estado_valido = !!this.clave_estado;
            const municipio_valido = !!this.clave_municipio;
            const codigo_postal_valido = (this.codigo_postal || '').trim().length === 5;
            const colonia_valida = !!this.clave_colonia;
            const calle_valida = (this.direccion_calle || '').trim().length > 0;
            const numero_exterior_valido = (this.direccion_numero_exterior || '').trim().length > 0;
            
            const datos_basicos_completos = razon_social_valida && 
                   rfc_valido && 
                   regimen_fiscal_valido && 
                   uso_cfdi_valido && 
                   forma_pago_valida && 
                   email_valido && 
                   estado_valido && 
                   municipio_valido && 
                   codigo_postal_valido && 
                   colonia_valida && 
                   calle_valida && 
                   numero_exterior_valido;
            
            if(!datos_basicos_completos) return false;
            
            if(this.pedido_asociado_a_cliente)
            {
                return this.cliente_actualizado;
            }
            
            return true;
        },

        //Validar si el botón "Actualizar cliente" debe estar habilitado
        puede_actualizar_cliente()
        {
            if(!this.cliente_valido) return false;
            return !!this.forma_pago;
        },
    
        //Mostrar regimen fiscal elegido
        regimen_fiscal_mostrar()
        {
            if(!this.regimen_fiscal_elegido) return '';
            const regimen = this.regimen_fiscal.find(r => r.CLAVE === this.regimen_fiscal_elegido);
            return regimen ? `${regimen.CLAVE} - ${regimen.DESCRIPCION}` : this.regimen_fiscal_elegido;
        },

        //Mostrar uso cfdi elegido
        uso_cfdi_mostrar()
        {
            if(!this.uso_cfdi_elegido) return '';
            const uso = this.uso_cfdi.find(u => u.CLAVE === this.uso_cfdi_elegido);
            return uso ? `${uso.CLAVE} - ${uso.DESCRIPCION}` : this.uso_cfdi_elegido;
        },

        //Mostrar forma de pago elegida
        mostrar_formas_pago()
        {
            if(!this.forma_pago) return '';
            const forma = this.lista_formas_pago.find(f => f.CLAVE === this.forma_pago);
            return forma ? `${forma.CLAVE} - ${forma.DESCRIPCION}` : this.forma_pago;
        },

        //Mostrar clave de la moneda
        moneda_clave()
        {
            return this.moneda ? this.moneda.split(' - ')[0] : '';
        }
    },
    methods:
    {
        // ========================================
        // UTILIDADES
        // ========================================
        
        // Ajustar altura del textarea automáticamente
        auto_resize_textarea: function(textarea) 
        {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 200) + 'px';
        },

        scroll_to_top: function()
        {
            this.$nextTick(() =>
            {
                window.scrollTo({ top: 0, behavior: 'auto' });
            });
        },

        // ========================================
        // PASO 1: VALIDACIÓN DE PEDIDO
        // ========================================
        
        // Validar pedido con confirmación del usuario
        validar_pedido: async function(event)
        {
            const form = event.target;
            if (!form.checkValidity()) 
            {
                form.reportValidity();
                return;
            }

            const validacion = await Swal.fire({
                title: "Validación de pedido",
                html: "¿Estás seguro de que los datos ingresados son correctos?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí",
                cancelButtonText: "No",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33"
            });

            if (validacion.isConfirmed) 
            {
                let response = await axios.get(`${global_apiserver}/public/facturacion/validar_pedido/facturacion/?numero_pedido=${this.pedido}&fecha_pedido=${this.fecha}&correo=${this.email}`);
                if(response.data.response == "success")
                {
                    if(response.data.data.PEDIDO_FACTURADO === true)
                    {
                        this.pedido_facturado = true;
                        this.pedido_valido = true;
                        
                        this.datos_factura.id_factura = response.data.data.ID_FACTURA || '';
                        this.datos_factura.uuid = response.data.data.UUID || '';
                        this.datos_factura.razon_social_emisor = response.data.data.RAZON_SOCIAL_EMISOR || '';
                        this.datos_factura.razon_social_cliente = response.data.data.RAZON_SOCIAL_CLIENTE || '';
                        this.datos_factura.total = response.data.data.TOTAL || '0.00';

                        const factura_response = await axios.get(`${global_apiserver}/public/facturacion/obtener_factura_pedido/?id_pedido=${this.pedido}`);
                        
                        if(factura_response.data.response === "success" && factura_response.data.data)
                        {
                            this.timbres_descarga = factura_response.data.data;
                            
                            const timestamp_expira = Date.now() + (3600 * 1000);
                            sessionStorage.setItem('pedido_timestamp', timestamp_expira.toString());
                            sessionStorage.setItem('pedido_valido', 'true');
                            sessionStorage.setItem('pedido_facturado', 'true');
                            sessionStorage.setItem('pedido', this.pedido);
                            sessionStorage.setItem('fecha', this.fecha);
                            sessionStorage.setItem('email', this.email);
                            sessionStorage.setItem('id_factura', this.datos_factura.id_factura);
                            sessionStorage.setItem('uuid', this.datos_factura.uuid);
                            sessionStorage.setItem('razon_social_emisor', this.datos_factura.razon_social_emisor);
                            sessionStorage.setItem('razon_social_cliente', this.datos_factura.razon_social_cliente);
                            sessionStorage.setItem('total_factura', this.datos_factura.total);
                            
                            if(this.verificar_expiracion_interval)
                            {
                                clearInterval(this.verificar_expiracion_interval);
                            }

                            this.verificar_expiracion_interval = setInterval(() => {
                                this.verificar_tiempo_expiracion();
                            }, 5000);
                            
                            global_crear_swalfire_sin_accion("¡Pedido ya facturado!", 
                            `<div class="text-center">
                                        <i class="fas fa-file-invoice text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                        <br><strong>Este pedido ya fue facturado</strong>
                                        <br><small class="text-muted">Usa los botones de descarga para obtener tus archivos</small>
                            </div>`, 
                            "success", 
                            "Entendido" );
                        }
                        else
                        {
                            global_crear_swalfire_sin_accion("¡Pedido ya facturado!", 
                            `<div class="text-center">
                                        <i class="fas fa-file-invoice text-warning" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                        <br><strong>Este pedido ya fue facturado</strong>
                                        <br><small class="text-muted">No se pudieron obtener los detalles de descarga</small>
                            </div>`, 
                            "warning", 
                            "Entendido" );
                        }
                    }
                    else
                    {
                        this.pedido_facturado = false;
                    this.pedido_valido = true;

                    if(response.data.data && response.data.data.NOMBRE_ALMACEN)
                    {
                        this.nombre_almacen = response.data.data.NOMBRE_ALMACEN;
                    }

                    if(response.data.data && response.data.data.TELEFONO)
                    {
                        this.telefono = response.data.data.TELEFONO;
                    }

                    if(response.data.data_cliente_asociado)
                    {
                        this.pedido_asociado_a_cliente = true;
                        this.cliente_valido = true;
                        
                        const cliente = response.data.data_cliente_asociado;
                        
                        this.razon_social = cliente.RAZON_SOCIAL || "";
                        this.rfc = cliente.RFC || "";
                        this.regimen_fiscal_elegido = cliente.CLAVE_REGIMEN_FISCAL || "";
                        this.uso_cfdi_elegido = cliente.CLAVE_USO_CFDI || "";
                        this.codigo_postal = cliente.CODIGO_POSTAL || this.codigo_postal;
                        this.telefono = cliente.TELEFONO_1 || this.telefono;
                        
                        this.direccion_calle = cliente.CALLE || "";
                        this.direccion_numero_exterior = cliente.NUMERO_EXTERNO || "";
                        this.direccion_numero_interior = cliente.NUMERO_INTERNO || "";
                        this.direccion_colonia = cliente.COLONIA || "";
                        this.direccion_municipio = cliente.MUNICIPIO || "";
                        this.direccion_estado = cliente.ESTADO || "";
                        
                        if(cliente.CLAVE_ESTADO)
                        {
                            this.clave_estado = cliente.CLAVE_ESTADO;
                            await this.get_municipios();
                            await this.$nextTick();
                            if(cliente.CLAVE_MUNICIPIO)
                            {
                                this.clave_municipio = cliente.CLAVE_MUNICIPIO;
                            }
                            else if(cliente.MUNICIPIO && this.municipios.length > 0)
                            {
                                const municipio_encontrado = this.municipios.find(m => 
                                    m.nombre.toLowerCase().trim() === cliente.MUNICIPIO.toLowerCase().trim() ||
                                    m.clave === cliente.CLAVE_MUNICIPIO
                                );
                                if(municipio_encontrado)
                                {
                                    this.clave_municipio = municipio_encontrado.clave;
                                }
                            }
                        }
                        else if(cliente.ESTADO)
                        {
                            const estado_encontrado = this.estados.find(e => 
                                e.nombre.toLowerCase().trim() === cliente.ESTADO.toLowerCase().trim()
                            );
                            if(estado_encontrado)
                            {
                                this.clave_estado = estado_encontrado.clave;
                                await this.get_municipios();
                                await this.$nextTick();
                                if(cliente.MUNICIPIO && this.municipios.length > 0)
                                {
                                    const municipio_encontrado = this.municipios.find(m => 
                                        m.nombre.toLowerCase().trim() === cliente.MUNICIPIO.toLowerCase().trim()
                                    );
                                    if(municipio_encontrado)
                                    {
                                        this.clave_municipio = municipio_encontrado.clave;
                                    }
                                }
                            }
                        }
                        
                        if(this.codigo_postal && this.codigo_postal.length === 5)
                        {
                            await this.get_colonias_por_cp();
                            if(cliente.CLAVE_COLONIA)
                            {
                                this.clave_colonia = cliente.CLAVE_COLONIA;
                            }
                            else if(cliente.COLONIA && this.colonias.length > 0)
                            {
                                const colonia_encontrada = this.colonias.find(c => c.NOMBRE_ASENTAMIENTO === cliente.COLONIA);
                                if(colonia_encontrada)
                                {
                                    this.clave_colonia = colonia_encontrada.CLAVE;
                                }
                            }
                        }
                        
                        sessionStorage.setItem('pedido_asociado_a_cliente', 'true');
                        sessionStorage.setItem('razon_social', this.razon_social);
                        sessionStorage.setItem('rfc', this.rfc);
                        sessionStorage.setItem('regimen_fiscal_elegido', this.regimen_fiscal_elegido);
                        sessionStorage.setItem('uso_cfdi_elegido', this.uso_cfdi_elegido);
                        sessionStorage.setItem('cliente_valido', 'true');
                        sessionStorage.setItem('cliente_actualizado', 'false');
                        this.cliente_actualizado = false;
                        sessionStorage.setItem('direccion_calle', this.direccion_calle);
                        sessionStorage.setItem('direccion_numero_exterior', this.direccion_numero_exterior);
                        sessionStorage.setItem('direccion_numero_interior', this.direccion_numero_interior);
                        sessionStorage.setItem('direccion_colonia', this.direccion_colonia);
                        sessionStorage.setItem('direccion_municipio', this.direccion_municipio);
                        sessionStorage.setItem('direccion_estado', this.direccion_estado);
                        sessionStorage.setItem('clave_estado', this.clave_estado);
                        sessionStorage.setItem('clave_municipio', this.clave_municipio);
                        sessionStorage.setItem('clave_colonia', this.clave_colonia);
                        
                        global_crear_swalfire_sin_accion("¡Cliente asociado encontrado!", 
                        `<div class="text-center">
                                    <i class="fas fa-user-check text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <br><strong>Este pedido está asociado a un cliente registrado</strong>
                                    <br><small class="text-muted">Los datos del cliente se han precargado automáticamente en el Paso 2</small>
                        </div>`, 
                        "success", 
                        "Entendido");
                    }

                        const timestamp_expira = Date.now() + (3600 * 1000);

                    sessionStorage.setItem('pedido_timestamp', timestamp_expira.toString());
                    sessionStorage.setItem('pedido_valido', 'true');
                    sessionStorage.setItem('nombre_almacen', this.nombre_almacen);
                    sessionStorage.setItem('pedido', this.pedido);
                    sessionStorage.setItem('fecha', this.fecha);
                    sessionStorage.setItem('email', this.email);
                    sessionStorage.setItem('telefono', this.telefono);
                    if(this.pedido_asociado_a_cliente)
                    {
                    sessionStorage.setItem('codigo_postal', this.codigo_postal);
                    }
                    else
                    {
                        sessionStorage.removeItem('codigo_postal');
                    }

                    if(this.verificar_expiracion_interval)
                    {
                        clearInterval(this.verificar_expiracion_interval);
                    }

                    this.verificar_expiracion_interval = setInterval(() => {
                        this.verificar_tiempo_expiracion();
                    }, 5000);
                    }
                }
                else
                {
                    this.pedido_valido = false;
                    global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Entendido" );
                }
            }
        },

        // Recuperar estado del pedido al cargar la página
        recuperar_estado_pedido: async function()
        {	
            const timestamp_guardado = sessionStorage.getItem('pedido_timestamp');
            const pedido_valido_guardado = sessionStorage.getItem('pedido_valido');
            const paso_guardado = sessionStorage.getItem('paso_actual');

            if(pedido_valido_guardado === 'true' || paso_guardado)
            {
                if(timestamp_guardado)
                {
                    const timestamp_actual = Date.now();
                    const timestamp_expira = parseInt(timestamp_guardado);

                    // Solo limpiar si realmente ha expirado
                    if(timestamp_actual >= timestamp_expira)
                    {
                        this.limpiar_estado_pedido();
                        return;
                    }
                }

                // Recuperar todos los datos guardados
                this.pedido_valido = sessionStorage.getItem('pedido_valido') === 'true';
                this.pedido_facturado = sessionStorage.getItem('pedido_facturado') === 'true';
                this.pedido = sessionStorage.getItem('pedido') || '';
                this.nombre_almacen = sessionStorage.getItem('nombre_almacen') || '';
                this.fecha = sessionStorage.getItem('fecha') || '';
                this.email = sessionStorage.getItem('email') || '';
                this.telefono = sessionStorage.getItem('telefono') || '';                 
                
                if(sessionStorage.getItem('pedido_asociado_a_cliente') === 'true')
                {
                    this.pedido_asociado_a_cliente = true;
                    this.cliente_valido = true;
                    const cliente_actualizado_guardado = sessionStorage.getItem('cliente_actualizado');
                    this.cliente_actualizado = cliente_actualizado_guardado === 'true';
                    this.codigo_postal = sessionStorage.getItem('codigo_postal') || '';
                }
                else
                {
                    this.codigo_postal = '';
                }
                
                if(this.pedido_facturado)
                {
                    this.datos_factura.id_factura = sessionStorage.getItem('id_factura') || '';
                    this.datos_factura.uuid = sessionStorage.getItem('uuid') || '';
                    this.datos_factura.razon_social_emisor = sessionStorage.getItem('razon_social_emisor') || '';
                    this.datos_factura.razon_social_cliente = sessionStorage.getItem('razon_social_cliente') || '';
                    this.datos_factura.total = sessionStorage.getItem('total_factura') || '0.00';
                }

                if(this.nombre_almacen === 'GENERAL' && this.pedido_asociado_a_cliente)
                {
                    this.direccion_calle = sessionStorage.getItem('direccion_calle') || '';
                    this.direccion_numero_exterior = sessionStorage.getItem('direccion_numero_exterior') || '';
                    this.direccion_numero_interior = sessionStorage.getItem('direccion_numero_interior') || '';
                    this.direccion_colonia = sessionStorage.getItem('direccion_colonia') || '';
                    this.direccion_municipio = sessionStorage.getItem('direccion_municipio') || '';
                    this.direccion_estado = sessionStorage.getItem('direccion_estado') || '';
                    
                    const clave_estado_guardada = sessionStorage.getItem('clave_estado');
                    const clave_municipio_guardada = sessionStorage.getItem('clave_municipio');
                    const clave_colonia_guardada = sessionStorage.getItem('clave_colonia');
                    
                    if(clave_estado_guardada)
                    {
                        this.clave_estado = clave_estado_guardada;
                        await this.get_municipios();
                        await this.$nextTick();
                        if(clave_municipio_guardada)
                        {
                            this.clave_municipio = clave_municipio_guardada;
                        }
                        else if(this.direccion_municipio && this.municipios.length > 0)
                        {
                            const municipio_encontrado = this.municipios.find(m => 
                                m.nombre.toLowerCase().trim() === this.direccion_municipio.toLowerCase().trim()
                            );
                            if(municipio_encontrado)
                            {
                                this.clave_municipio = municipio_encontrado.clave;
                            }
                        }
                    }
                    
                    if(this.codigo_postal && this.codigo_postal.length === 5)
                    {
                        await this.get_colonias_por_cp();
                        if(clave_colonia_guardada)
                        {
                            this.clave_colonia = clave_colonia_guardada;
                        }
                        else if(this.direccion_colonia && this.colonias.length > 0)
                        {
                            const colonia_encontrada = this.colonias.find(c => 
                                c.NOMBRE_ASENTAMIENTO.toLowerCase().trim() === this.direccion_colonia.toLowerCase().trim()
                            );
                            if(colonia_encontrada)
                            {
                                this.clave_colonia = colonia_encontrada.CLAVE;
                            }
                        }
                    }
                }

                if(sessionStorage.getItem('exportacion'))
                {
                    this.exportacion = sessionStorage.getItem('exportacion');
                }
                if(sessionStorage.getItem('efecto_comprobante'))
                {
                    this.efecto_comprobante = sessionStorage.getItem('efecto_comprobante');
                }
                if(sessionStorage.getItem('moneda'))
                {
                    this.moneda = sessionStorage.getItem('moneda');
                }
                if(sessionStorage.getItem('descripcion_moneda'))
                {
                    this.descripcion_moneda = sessionStorage.getItem('descripcion_moneda');
                }
                if(sessionStorage.getItem('metodo_pago'))
                {
                    this.metodo_pago = sessionStorage.getItem('metodo_pago');
                }
                if(sessionStorage.getItem('forma_pago'))
                {
                    this.forma_pago = sessionStorage.getItem('forma_pago');
                }
                if(sessionStorage.getItem('total_compra'))
                {
                    this.total_compra = sessionStorage.getItem('total_compra');
                }
                if(sessionStorage.getItem('total_productos'))
                {
                    this.total_productos = sessionStorage.getItem('total_productos');
                }
                if(sessionStorage.getItem('email_contacto'))
                {
                    this.email_contacto = sessionStorage.getItem('email_contacto');
                }
                if(sessionStorage.getItem('descripcion_exportacion'))
                {
                    this.descripcion_exportacion = sessionStorage.getItem('descripcion_exportacion');
                }
                if(sessionStorage.getItem('descripcion_efecto_comprobante'))
                {
                    this.descripcion_efecto_comprobante = sessionStorage.getItem('descripcion_efecto_comprobante');
                }
                if(sessionStorage.getItem('descripcion_metodo_pago'))
                {
                    this.descripcion_metodo_pago = sessionStorage.getItem('descripcion_metodo_pago');
                }
                if(sessionStorage.getItem('descripcion_forma_pago'))
                {
                    this.descripcion_forma_pago = sessionStorage.getItem('descripcion_forma_pago');
                }

                // Recuperar el paso actual
                if(paso_guardado) 
                {
                    this.paso_actual = parseInt(paso_guardado);
                    
                    // Si el paso es 2, asegurar que las formas de pago estén cargadas
                    if(this.paso_actual === 2 && this.lista_formas_pago.length === 0)
                    {
                        await this.get_all_formas_pago();
                    }
                    
                    // Si el paso es 2 y hay un cliente asociado, actualizar datos desde BD
                    if(this.paso_actual === 2 && this.pedido_asociado_a_cliente && this.pedido && this.email)
                    {
                        await this.actualizar_datos_cliente_desde_bd();
                    }
                    
                    // Si el paso es 3, asegurar que los datos de configuración estén cargados
                    if(this.paso_actual === 3)
                    {
                        await this.get_datos_configuracion();
                    }
                }

                // Iniciar verificación de expiración solo si hay timestamp
                if(timestamp_guardado)
                {
                    this.iniciar_verificacion_expiracion();
                }
            }
        },

        // Limpiar todos los datos del pedido y cliente
        limpiar_estado_pedido: async function()
        {
            if(this.verificar_expiracion_interval)
            {
                clearInterval(this.verificar_expiracion_interval);
                this.verificar_expiracion_interval = null;
            }

            sessionStorage.removeItem('pedido_valido');
            sessionStorage.removeItem('pedido_facturado');
            sessionStorage.removeItem('pedido');
            sessionStorage.removeItem('nombre_almacen');
            sessionStorage.removeItem('fecha');
            sessionStorage.removeItem('email');
            sessionStorage.removeItem('codigo_postal');
            sessionStorage.removeItem('telefono');
            sessionStorage.removeItem('paso_actual');
            sessionStorage.removeItem('direccion_calle');
            sessionStorage.removeItem('direccion_numero_exterior');
            sessionStorage.removeItem('direccion_numero_interior');
            sessionStorage.removeItem('direccion_colonia');
            sessionStorage.removeItem('direccion_municipio');
            sessionStorage.removeItem('direccion_estado');
            sessionStorage.removeItem('exportacion');
            sessionStorage.removeItem('efecto_comprobante');
            sessionStorage.removeItem('moneda');
            sessionStorage.removeItem('descripcion_moneda');
            sessionStorage.removeItem('metodo_pago');
            sessionStorage.removeItem('forma_pago');
            sessionStorage.removeItem('total_compra');
            sessionStorage.removeItem('total_productos');
            sessionStorage.removeItem('email_contacto');
            sessionStorage.removeItem('id_factura');
            sessionStorage.removeItem('uuid');
            sessionStorage.removeItem('razon_social_emisor');
            sessionStorage.removeItem('razon_social_cliente');
            sessionStorage.removeItem('total_factura');
            sessionStorage.removeItem('pedido_asociado_a_cliente');
            sessionStorage.removeItem('forma_pago');
            this.paso_actual = 1;
            this.pedido_valido = false;
            this.pedido_facturado = false;
            this.pedido = "";
            this.fecha = "";
            this.email = "";
            this.nombre_almacen = "";
            this.codigo_postal = "";
            this.telefono = "";
            this.direccion_calle = "";
            this.direccion_numero_exterior = "";
            this.direccion_numero_interior = "";
            this.direccion_colonia = "";
            this.direccion_municipio = "";
            this.direccion_estado = "";
            this.exportacion = "01";
            this.efecto_comprobante = "I";
            this.moneda = "MXN";
            this.descripcion_moneda = "";
            this.metodo_pago = "PUE";
            this.forma_pago = "28";
            this.total_compra = 0;
            this.total_productos = 0;
            this.email_contacto = "";
            this.datos_factura = {
                razon_social_emisor: '',
                razon_social_cliente: '',
                uuid: '',
                total: '',
                id_factura: ''
            };
            this.lista_formas_pago = [];
            this.forma_pago_descripcion = "";
            this.forma_pago = "";
            this.timbres_descarga = {};
            this.limpiar_estado_cliente();
        },

        // Modificar pedido con confirmación del usuario
        modificar_pedido: async function()
        {
            const result = await Swal.fire({
                title: "¿Modificar pedido?",
                html: "¿Estás seguro de que quieres modificar el pedido? Se perderán todos los datos ingresados.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí",
                cancelButtonText: "No",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33"
            });
            
            if (result.isConfirmed) 
            {
                this.limpiar_estado_pedido();
            }
        },

        // ========================================
        // PASO 2: VALIDACIÓN DE CLIENTE
        // ========================================

        // Obtener las formas de pago
        get_all_formas_pago: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/facturacion/obtener/formas/pago/`);
            if(response.data.response == "success")
            {
                this.lista_formas_pago = response.data.data.filter(forma => 
                {
                    const clave = forma.CLAVE;
                    return clave === '01' || clave === '04' || clave === '28';
                });
            }
            else
            {
                this.lista_formas_pago = [];
            }
        },
        
        // Actualizar datos del cliente desde la base de datos
        actualizar_datos_cliente_desde_bd: async function()
        {
            if(!this.pedido || !this.email || !this.fecha)
            {
                return;
            }
            
            this.cargando_desde_bd = true;
            
            let response = await axios.get(`${global_apiserver}/public/facturacion/validar_pedido/facturacion/?numero_pedido=${this.pedido}&fecha_pedido=${this.fecha}&correo=${this.email}`);
            
            if(response.data.response == "success" && response.data.data_cliente_asociado)
            {
                const cliente = response.data.data_cliente_asociado;
                
                const cliente_ya_actualizado = sessionStorage.getItem('cliente_actualizado') === 'true';
                if(!cliente_ya_actualizado)
                {
                    this.cliente_actualizado = false;
                    sessionStorage.setItem('cliente_actualizado', 'false');
                }
                else
                {
                    this.cliente_actualizado = true;
                }
                
                this.razon_social = cliente.RAZON_SOCIAL || this.razon_social;
                this.rfc = cliente.RFC || this.rfc;
                this.regimen_fiscal_elegido = cliente.CLAVE_REGIMEN_FISCAL || this.regimen_fiscal_elegido;
                this.uso_cfdi_elegido = cliente.CLAVE_USO_CFDI || this.uso_cfdi_elegido;
                this.telefono = cliente.TELEFONO_1 || this.telefono;
                
                if(cliente.CALLE)
                {
                    this.direccion_calle = cliente.CALLE;
                }
                if(cliente.NUMERO_EXTERNO)
                {
                    this.direccion_numero_exterior = cliente.NUMERO_EXTERNO;
                }
                if(cliente.NUMERO_INTERNO !== undefined && cliente.NUMERO_INTERNO !== null)
                {
                    this.direccion_numero_interior = cliente.NUMERO_INTERNO;
                }
                if(cliente.COLONIA)
                {
                    this.direccion_colonia = cliente.COLONIA;
                }
                if(cliente.MUNICIPIO)
                {
                    this.direccion_municipio = cliente.MUNICIPIO;
                }
                if(cliente.ESTADO)
                {
                    this.direccion_estado = cliente.ESTADO;
                }
                
                if(cliente.CLAVE_ESTADO)
                {
                    this.clave_estado = cliente.CLAVE_ESTADO;
                    await this.get_municipios();
                    await this.$nextTick();
                    if(cliente.CLAVE_MUNICIPIO)
                    {
                        this.clave_municipio = cliente.CLAVE_MUNICIPIO;
                    }
                    else if(cliente.MUNICIPIO && this.municipios.length > 0)
                    {
                        const municipio_encontrado = this.municipios.find(m => 
                            m.nombre.toLowerCase().trim() === cliente.MUNICIPIO.toLowerCase().trim() ||
                            m.clave === cliente.CLAVE_MUNICIPIO
                        );
                        if(municipio_encontrado)
                        {
                            this.clave_municipio = municipio_encontrado.clave;
                        }
                    }
                }
                else if(cliente.ESTADO)
                {
                    const estado_encontrado = this.estados.find(e => 
                        e.nombre.toLowerCase().trim() === cliente.ESTADO.toLowerCase().trim()
                    );
                    if(estado_encontrado)
                    {
                        this.clave_estado = estado_encontrado.clave;
                        await this.get_municipios();
                        await this.$nextTick();
                        if(cliente.MUNICIPIO && this.municipios.length > 0)
                        {
                            const municipio_encontrado = this.municipios.find(m => 
                                m.nombre.toLowerCase().trim() === cliente.MUNICIPIO.toLowerCase().trim()
                            );
                            if(municipio_encontrado)
                            {
                                this.clave_municipio = municipio_encontrado.clave;
                            }
                        }
                    }
                }
                
                if(cliente.CODIGO_POSTAL)
                {
                    this.codigo_postal = cliente.CODIGO_POSTAL;
                }
                
                if(this.codigo_postal && this.codigo_postal.length === 5)
                {
                    await this.get_colonias_por_cp();
                    await this.buscarCP(this.codigo_postal);
                    await this.$nextTick();
                    if(cliente.CLAVE_COLONIA)
                    {
                        this.clave_colonia = cliente.CLAVE_COLONIA;
                    }
                    else if(cliente.COLONIA && this.colonias.length > 0)
                    {
                        const colonia_encontrada = this.colonias.find(c => 
                            c.NOMBRE_ASENTAMIENTO.toLowerCase().trim() === cliente.COLONIA.toLowerCase().trim()
                        );
                        if(colonia_encontrada)
                        {
                            this.clave_colonia = colonia_encontrada.CLAVE;
                        }
                    }
                }
                
                this.cargando_desde_bd = false;
                
                sessionStorage.setItem('razon_social', this.razon_social);
                sessionStorage.setItem('rfc', this.rfc);
                sessionStorage.setItem('regimen_fiscal_elegido', this.regimen_fiscal_elegido);
                sessionStorage.setItem('uso_cfdi_elegido', this.uso_cfdi_elegido);
                sessionStorage.setItem('codigo_postal', this.codigo_postal);
                sessionStorage.setItem('telefono', this.telefono);
                sessionStorage.setItem('direccion_calle', this.direccion_calle);
                sessionStorage.setItem('direccion_numero_exterior', this.direccion_numero_exterior);
                sessionStorage.setItem('direccion_numero_interior', this.direccion_numero_interior);
                sessionStorage.setItem('direccion_colonia', this.direccion_colonia);
                sessionStorage.setItem('direccion_municipio', this.direccion_municipio);
                sessionStorage.setItem('direccion_estado', this.direccion_estado);
                sessionStorage.setItem('clave_estado', this.clave_estado);
                sessionStorage.setItem('clave_municipio', this.clave_municipio);
                sessionStorage.setItem('clave_colonia', this.clave_colonia);
            }
        },
        
        // Validar cliente y guardar datos en sessionStorage
        validar_cliente: async function()
        {
            // Validar que se haya seleccionado una forma de pago
            if(!this.forma_pago || this.forma_pago === '')
            {
                global_crear_swalfire_sin_accion("Forma de pago requerida", "Debes seleccionar una forma de pago antes de validar el cliente", "warning", "Entendido");
                return;
            }
            
            /*if(this.cliente_valido == true)
            {
                global_crear_swalfire_sin_accion("¡Cliente ya ha sido validado!", 
                    "Los datos del cliente ya han sido registrados y validados correctamente", 
                    "info", 
                "Entendido");
                return;
            }*/
        
            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado);
            const municipio_elegido = this.municipios.find(municipio => municipio.clave === this.clave_municipio);
            const colonia_elegida = this.colonias.find(colonia => colonia.CLAVE === this.clave_colonia);
        
            // Preparar datos para enviar
            let data = {
                razon_social: this.razon_social,
                rfc: this.rfc,
                codigo_postal: this.codigo_postal,
                telefono: this.telefono,
                correo: this.email,
                pedido: this.pedido,
                regimen_fiscal_elegido: this.regimen_fiscal_elegido,
                uso_cfdi_elegido: this.uso_cfdi_elegido,
                forma_pago: this.forma_pago,
                direccion_calle: this.direccion_calle,
                direccion_numero_exterior: this.direccion_numero_exterior,
                direccion_numero_interior: this.direccion_numero_interior,
                direccion_colonia: colonia_elegida ? colonia_elegida.NOMBRE_ASENTAMIENTO : '',
                direccion_municipio: municipio_elegido ? municipio_elegido.nombre : '',
                direccion_estado: estado_elegido ? estado_elegido.nombre : '',
                clave_estado: this.clave_estado,
                clave_municipio: this.clave_municipio,
                clave_colonia: this.clave_colonia,
                nombre_almacen: this.nombre_almacen,
                preview: true
            };
        
            // Primera petición: obtener preview de actualizaciones
            let response_preview = await axios.post(`${global_apiserver}/public/facturacion/validar_cliente/facturacion/`, data);
            
            let mensaje = "¿Estás seguro de que quieres validar el cliente?<br>";
            if(response_preview.data.response == "success" && response_preview.data.mensaje_actualizacion)
            {
                mensaje += "<br><br><b>Actualizaciones que se realizarán:</b><br>" + response_preview.data.mensaje_actualizacion;
            }
        
            const resultado = await Swal.fire({
                title: "¿Validar cliente?",
                html: mensaje,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí",
                cancelButtonText: "No",
            });
        
            if (resultado.isConfirmed) 
            {
                // Segunda petición: validar cliente (sin preview)
                data.preview = false;
                let response = await axios.post(`${global_apiserver}/public/facturacion/validar_cliente/facturacion/`, data);
                
                if(response.data.response == "success")
                {
                    this.razon_social = data.razon_social;
                    this.rfc = data.rfc;
                    this.codigo_postal = data.codigo_postal;
                    this.telefono = data.telefono;
                    this.email = data.correo;
                    this.regimen_fiscal_elegido = data.regimen_fiscal_elegido;
                    this.uso_cfdi_elegido = data.uso_cfdi_elegido;
                    this.direccion_calle = data.direccion_calle;
                    this.direccion_numero_exterior = data.direccion_numero_exterior;
                    this.direccion_numero_interior = data.direccion_numero_interior;
                    this.direccion_colonia = data.direccion_colonia;
                    this.direccion_municipio = data.direccion_municipio;
                    this.direccion_estado = data.direccion_estado;
                    this.forma_pago = data.forma_pago;
        
                    global_crear_swalfire_sin_accion("¡Cliente validado!", "Los datos del cliente han sido registrados y validados correctamente", "success", "Entendido");
                    this.cliente_valido = true;
        
                    // Guardar datos del cliente en sessionStorage
                    sessionStorage.setItem('razon_social', this.razon_social);
                    sessionStorage.setItem('rfc', this.rfc);
                    sessionStorage.setItem('codigo_postal', this.codigo_postal);
                    sessionStorage.setItem('telefono', this.telefono);
                    sessionStorage.setItem('regimen_fiscal_elegido', this.regimen_fiscal_elegido);
                    sessionStorage.setItem('uso_cfdi_elegido', this.uso_cfdi_elegido);
                    sessionStorage.setItem('direccion_calle', this.direccion_calle);
                    sessionStorage.setItem('direccion_numero_exterior', this.direccion_numero_exterior);
                    sessionStorage.setItem('direccion_numero_interior', this.direccion_numero_interior);
                    sessionStorage.setItem('direccion_colonia', this.direccion_colonia);
                    sessionStorage.setItem('direccion_municipio', this.direccion_municipio);
                    sessionStorage.setItem('direccion_estado', this.direccion_estado);
                    sessionStorage.setItem('cliente_valido', 'true');
                    sessionStorage.setItem('forma_pago', this.forma_pago);
                    sessionStorage.setItem('clave_estado', this.clave_estado);
                    sessionStorage.setItem('clave_municipio', this.clave_municipio);
                    sessionStorage.setItem('clave_colonia', this.clave_colonia);
                }
                else
                {
                    global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Entendido");
                }
            }
        },

        // Recuperar estado del cliente al cargar la página
        recuperar_estado_cliente: async function()
        {
            const cliente_guardado = sessionStorage.getItem('cliente_valido');
            const timestamp_guardado = sessionStorage.getItem('pedido_timestamp');
            
            // Si hay cliente guardado, intentar recuperarlo
            if(cliente_guardado === 'true') 
            {
                // Verificar expiración solo si hay timestamp
                if(timestamp_guardado)
                {
                    const timestamp_actual = Date.now();
                    const timestamp_expira = parseInt(timestamp_guardado);

                    // Solo limpiar si realmente ha expirado
                    if(timestamp_actual >= timestamp_expira)
                    {
                        this.limpiar_estado_pedido();
                        return;
                    }
                }

                // Recuperar datos del cliente
                this.forma_pago = sessionStorage.getItem('forma_pago') || '';
                this.razon_social = sessionStorage.getItem('razon_social') || '';
                this.rfc = sessionStorage.getItem('rfc') || '';
                this.codigo_postal = sessionStorage.getItem('codigo_postal') || '';
                this.telefono = sessionStorage.getItem('telefono') || '';
                this.regimen_fiscal_elegido = sessionStorage.getItem('regimen_fiscal_elegido') || '';
                this.uso_cfdi_elegido = sessionStorage.getItem('uso_cfdi_elegido') || '';
                
                // Recuperar dirección
                this.direccion_calle = sessionStorage.getItem('direccion_calle') || '';
                this.direccion_numero_exterior = sessionStorage.getItem('direccion_numero_exterior') || '';
                this.direccion_numero_interior = sessionStorage.getItem('direccion_numero_interior') || '';
                this.direccion_colonia = sessionStorage.getItem('direccion_colonia') || '';
                this.direccion_municipio = sessionStorage.getItem('direccion_municipio') || '';
                this.direccion_estado = sessionStorage.getItem('direccion_estado') || '';
                
                // Recuperar claves si existen
                const clave_estado_guardada = sessionStorage.getItem('clave_estado');
                const clave_municipio_guardada = sessionStorage.getItem('clave_municipio');
                const clave_colonia_guardada = sessionStorage.getItem('clave_colonia');
                
                if(clave_estado_guardada)
                {
                    this.clave_estado = clave_estado_guardada;
                    await this.get_municipios();
                    await this.$nextTick();
                    if(clave_municipio_guardada)
                    {
                        this.clave_municipio = clave_municipio_guardada;
                    }
                    else if(this.direccion_municipio && this.municipios.length > 0)
                    {
                        const municipio_encontrado = this.municipios.find(m => 
                            m.nombre.toLowerCase().trim() === this.direccion_municipio.toLowerCase().trim()
                        );
                        if(municipio_encontrado)
                        {
                            this.clave_municipio = municipio_encontrado.clave;
                        }
                    }
                }
                else if(this.direccion_estado)
                {
                    const estado_encontrado = this.estados.find(e => 
                        e.nombre.toLowerCase().trim() === this.direccion_estado.toLowerCase().trim()
                    );
                    if(estado_encontrado)
                    {
                        this.clave_estado = estado_encontrado.clave;
                        await this.get_municipios();
                        await this.$nextTick();
                        if(this.direccion_municipio && this.municipios.length > 0)
                        {
                            const municipio_encontrado = this.municipios.find(m => 
                                m.nombre.toLowerCase().trim() === this.direccion_municipio.toLowerCase().trim()
                            );
                            if(municipio_encontrado)
                            {
                                this.clave_municipio = municipio_encontrado.clave;
                            }
                        }
                    }
                }
                
                if(this.codigo_postal && this.codigo_postal.length === 5)
                {
                    await this.get_colonias_por_cp();
                    if(clave_colonia_guardada)
                    {
                        this.clave_colonia = clave_colonia_guardada;
                    }
                    else if(this.direccion_colonia && this.colonias.length > 0)
                    {
                        const colonia_encontrada = this.colonias.find(c => c.NOMBRE_ASENTAMIENTO === this.direccion_colonia);
                        if(colonia_encontrada)
                        {
                            this.clave_colonia = colonia_encontrada.CLAVE;
                        }
                    }
                }
                
                this.cliente_valido = true;
            }
        },

        // Limpiar todos los datos del cliente
        limpiar_estado_cliente: function()
        {
            sessionStorage.removeItem('cliente_valido');
            sessionStorage.removeItem('razon_social');
            sessionStorage.removeItem('rfc');
            sessionStorage.removeItem('codigo_postal');
            sessionStorage.removeItem('telefono');
            sessionStorage.removeItem('regimen_fiscal_elegido');
            sessionStorage.removeItem('uso_cfdi_elegido');
            sessionStorage.removeItem('direccion_calle');
            sessionStorage.removeItem('direccion_numero_exterior');
            sessionStorage.removeItem('direccion_numero_interior');
            sessionStorage.removeItem('direccion_colonia');
            sessionStorage.removeItem('direccion_municipio');
            sessionStorage.removeItem('direccion_estado');
            sessionStorage.removeItem('forma_pago');
            this.paso_actual = 1;
            this.cliente_valido = false;
            this.razon_social = "";
            this.rfc = "";
            this.codigo_postal = "";   
            this.telefono = "";
            this.regimen_fiscal_elegido = "";
            this.uso_cfdi_elegido = "";
            this.direccion_calle = "";
            this.direccion_numero_exterior = "";
            this.direccion_numero_interior = "";
            this.direccion_colonia = "";
            this.direccion_municipio = "";
            this.direccion_estado = "";
            this.forma_pago = "";
            this.cliente_actualizado = false;
        },

        actualizar_cliente: async function()
        {
            if(!this.forma_pago || this.forma_pago === '')
            {
                global_crear_swalfire_sin_accion("Forma de pago requerida", "Debes seleccionar una forma de pago antes de actualizar el cliente", "warning", "Entendido");
                return;
            }
            
            const forma_pago_guardada = sessionStorage.getItem('forma_pago') || '';
            const hay_cambio_forma_pago = forma_pago_guardada !== this.forma_pago;
            
            const estado_elegido = this.estados.find(estado => estado.clave === this.clave_estado);
            const municipio_elegido = this.municipios.find(municipio => municipio.clave === this.clave_municipio);
            const colonia_elegida = this.colonias.find(colonia => colonia.CLAVE === this.clave_colonia);
            
            let data = {
                razon_social: this.razon_social,
                rfc: this.rfc,
                codigo_postal: this.codigo_postal,
                telefono: this.telefono,
                correo: this.email,
                pedido: this.pedido,
                regimen_fiscal_elegido: this.regimen_fiscal_elegido,
                uso_cfdi_elegido: this.uso_cfdi_elegido,
                forma_pago: this.forma_pago,
                direccion_calle: this.direccion_calle,
                direccion_numero_exterior: this.direccion_numero_exterior,
                direccion_numero_interior: this.direccion_numero_interior,
                direccion_colonia: colonia_elegida ? colonia_elegida.NOMBRE_ASENTAMIENTO : '',
                direccion_municipio: municipio_elegido ? municipio_elegido.nombre : '',
                direccion_estado: estado_elegido ? estado_elegido.nombre : '',
                clave_estado: this.clave_estado,
                clave_municipio: this.clave_municipio,
                clave_colonia: this.clave_colonia,
                preview: true
            }
        
            let response_preview = await axios.put(`${global_apiserver}/public/facturacion/actualizar_cliente/facturacion/`, data);
            
            if(response_preview.data.response == "success")
            {
                let mensaje = "¿Estás seguro de que quieres actualizar el cliente?<br>";
                
                // Si el backend dice que no hay cambios PERO sí cambió la forma de pago
                if(response_preview.data.message && response_preview.data.message.includes("No hay cambios"))
                {
                    if(hay_cambio_forma_pago)
                    {
                        mensaje = "¿Estás seguro de que quieres actualizar?<br>";
                        const forma_anterior = this.lista_formas_pago.find(f => f.CLAVE === sessionStorage.getItem('forma_pago'));
                        const forma_nueva = this.lista_formas_pago.find(f => f.CLAVE === this.forma_pago);
                        mensaje += "<br><div style='text-align:left; padding:10px; background:#f8f9fa; border-radius:5px;'>";
                        mensaje += "<b>Forma de pago:</b> " + (forma_anterior ? forma_anterior.DESCRIPCION : "No definido") + " → " + (forma_nueva ? forma_nueva.DESCRIPCION : "No definido");
                        mensaje += "</div>";
                    }
                    else
                    {
                        // No hay cambios en nada
                        global_crear_swalfire_sin_accion("Sin cambios", "No hay cambios para actualizar", "info", "Entendido");
                        return;
                    }
                }
                else
                {
                    if(response_preview.data.message)
                    {
                        let mensaje_backend = response_preview.data.message;
                        
                        // Eliminar la pregunta redundante "¿Está seguro de que desea continuar?"
                        mensaje_backend = mensaje_backend.replace("¿Está seguro de que desea continuar?", "");
                        
                        // Si hay cambio en forma de pago, agregarlo al final
                        if(hay_cambio_forma_pago)
                        {
                            // Eliminar <br> finales del mensaje del backend para que quede pegado
                            mensaje_backend = mensaje_backend.replace(/(<br\s*\/?>)+$/gi, '');
                            
                            const forma_anterior = this.lista_formas_pago.find(f => f.CLAVE === sessionStorage.getItem('forma_pago'));
                            const forma_nueva = this.lista_formas_pago.find(f => f.CLAVE === this.forma_pago);
                            mensaje_backend += "<br><b>Forma de pago:</b> " + (forma_anterior ? forma_anterior.DESCRIPCION : "No definido") + " → " + (forma_nueva ? forma_nueva.DESCRIPCION : "No definido");
                        }
                        
                        mensaje += "<br><div style='text-align:left; max-height:300px; overflow-y:auto; padding:10px; background:#f8f9fa; border-radius:5px;'>" + mensaje_backend + "</div>";
                    }
                    else if(hay_cambio_forma_pago)
                    {
                        // Si solo cambió la forma de pago, mostrarla en su propio contenedor
                        const forma_anterior = this.lista_formas_pago.find(f => f.CLAVE === sessionStorage.getItem('forma_pago'));
                        const forma_nueva = this.lista_formas_pago.find(f => f.CLAVE === this.forma_pago);
                        mensaje += "<br><div style='text-align:left; padding:10px; background:#f8f9fa; border-radius:5px;'>";
                        mensaje += "<b>Forma de pago:</b> " + (forma_anterior ? forma_anterior.DESCRIPCION : "No definido") + " → " + (forma_nueva ? forma_nueva.DESCRIPCION : "No definido");
                        mensaje += "</div>";
                    }
                }
        
                const resultado = await Swal.fire({
                    title: "¿Actualizar cliente?",
                    html: mensaje,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí",
                    cancelButtonText: "No",
                    width: '600px'
                });
        
                if(resultado.isConfirmed)
                {
                    data.preview = false;
        
                    let response = await axios.put(`${global_apiserver}/public/facturacion/actualizar_cliente/facturacion/`, data);
                    
                    // Actualizar siempre la forma de pago en sessionStorage aunque el backend diga que no hay cambios
                    if(response.data.response == "success" || hay_cambio_forma_pago)
                    {
                        this.razon_social = data.razon_social;
                        this.rfc = data.rfc;
                        this.codigo_postal = data.codigo_postal;
                        this.telefono = data.telefono;
                        this.email = data.correo;
                        this.regimen_fiscal_elegido = data.regimen_fiscal_elegido;
                        this.uso_cfdi_elegido = data.uso_cfdi_elegido;
                        this.direccion_calle = data.direccion_calle;
                        this.direccion_numero_exterior = data.direccion_numero_exterior;
                        this.direccion_numero_interior = data.direccion_numero_interior;
                        this.direccion_colonia = data.direccion_colonia;
                        this.direccion_municipio = data.direccion_municipio;
                        this.direccion_estado = data.direccion_estado;
                        this.forma_pago = data.forma_pago;
        
                        global_crear_swalfire_sin_accion("¡Cliente actualizado!", response.data.message || "Los cambios se han guardado correctamente", "success", "Entendido");
                        
                        this.cliente_actualizado = true;
                        sessionStorage.setItem('cliente_actualizado', 'true');
        
                        sessionStorage.setItem('razon_social', this.razon_social);
                        sessionStorage.setItem('rfc', this.rfc);
                        sessionStorage.setItem('codigo_postal', this.codigo_postal);
                        sessionStorage.setItem('telefono', this.telefono);
                        sessionStorage.setItem('email', this.email);
                        sessionStorage.setItem('regimen_fiscal_elegido', this.regimen_fiscal_elegido);
                        sessionStorage.setItem('uso_cfdi_elegido', this.uso_cfdi_elegido);
                        sessionStorage.setItem('direccion_calle', this.direccion_calle);
                        sessionStorage.setItem('direccion_numero_exterior', this.direccion_numero_exterior);
                        sessionStorage.setItem('direccion_numero_interior', this.direccion_numero_interior);
                        sessionStorage.setItem('direccion_colonia', this.direccion_colonia);
                        sessionStorage.setItem('direccion_municipio', this.direccion_municipio);
                        sessionStorage.setItem('direccion_estado', this.direccion_estado);
                        sessionStorage.setItem('forma_pago', this.forma_pago);
                        sessionStorage.setItem('clave_estado', this.clave_estado);
                        sessionStorage.setItem('clave_municipio', this.clave_municipio);
                        sessionStorage.setItem('clave_colonia', this.clave_colonia);
                    }
                    else
                    {
                        global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Entendido");
                    }
                }
            }
            else
            {
                // El backend devolvió error - verificar si es porque no hay cambios
                if(response_preview.data.message && response_preview.data.message.includes("No hay cambios") && hay_cambio_forma_pago)
                {
                    // Hay cambio en forma de pago aunque el backend diga que no hay cambios
                    const forma_anterior = this.lista_formas_pago.find(f => f.CLAVE === sessionStorage.getItem('forma_pago'));
                    const forma_nueva = this.lista_formas_pago.find(f => f.CLAVE === this.forma_pago);
                    
                    const resultado = await Swal.fire({
                        title: "¿Actualizar forma de pago?",
                        html: "<div style='text-align:left; padding:10px; background:#f8f9fa; border-radius:5px;'>" +
                              "<b>Forma de pago:</b> " + (forma_anterior ? forma_anterior.DESCRIPCION : "No definido") + " → " + (forma_nueva ? forma_nueva.DESCRIPCION : "No definido") +
                              "</div>",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Sí",
                        cancelButtonText: "No",
                        width: '600px'
                    });
                    
                    if(resultado.isConfirmed)
                    {
                        // Guardar solo la forma de pago en sessionStorage
                        sessionStorage.setItem('forma_pago', this.forma_pago);
                        this.cliente_actualizado = true;
                        sessionStorage.setItem('cliente_actualizado', 'true');
                        global_crear_swalfire_sin_accion("¡Actualizado!", "La forma de pago se ha actualizado correctamente", "success", "Entendido");
                    }
                }
                else
                {
                    global_crear_swalfire_sin_accion("¡Error!", response_preview.data.message, "error", "Entendido");
                }
            }
        },

        // ========================================
        // PASO 3: GENERACIÓN DE FACTURA
        // ========================================
        //Obtener datos para facturacion
        get_datos_configuracion: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/facturacion/datos_configuracion/facturacion/`, {
                params: {
                    pedido: this.pedido,
                    exportacion: this.exportacion,
                    efecto_comprobante: this.efecto_comprobante,
                    moneda: this.moneda,
                    metodo_pago: this.metodo_pago,
                    forma_pago: this.forma_pago
                }
            });
            if(response.data.response == "success")
            {
                this.exportacion = response.data.data.exportacion;
                this.efecto_comprobante = response.data.data.efecto_comprobante;
                this.moneda = response.data.data.moneda;
                this.metodo_pago = response.data.data.metodo_pago;
                this.forma_pago = response.data.data.forma_pago;
                this.descripcion_exportacion = response.data.data.descripcion_exportacion;
                this.descripcion_efecto_comprobante = response.data.data.descripcion_efecto_comprobante;
                this.descripcion_moneda = response.data.data.descripcion_moneda;
                this.descripcion_metodo_pago = response.data.data.descripcion_metodo_pago;
                this.descripcion_forma_pago = response.data.data.descripcion_forma_pago;
                this.total_compra = response.data.data.total_compra;
                this.total_productos = response.data.data.total_productos;
                this.email_contacto = response.data.data.email_contacto;

                sessionStorage.setItem('exportacion', this.exportacion);
                sessionStorage.setItem('efecto_comprobante', this.efecto_comprobante);
                sessionStorage.setItem('moneda', this.moneda);
                sessionStorage.setItem('metodo_pago', this.metodo_pago);
                sessionStorage.setItem('forma_pago', this.forma_pago);
                sessionStorage.setItem('descripcion_exportacion', this.descripcion_exportacion);
                sessionStorage.setItem('descripcion_efecto_comprobante', this.descripcion_efecto_comprobante);
                sessionStorage.setItem('descripcion_moneda', this.descripcion_moneda);
                sessionStorage.setItem('descripcion_metodo_pago', this.descripcion_metodo_pago);
                sessionStorage.setItem('descripcion_forma_pago', this.descripcion_forma_pago);
                sessionStorage.setItem('total_compra', this.total_compra);
                sessionStorage.setItem('total_productos', this.total_productos);
                sessionStorage.setItem('email_contacto', this.email_contacto);
            }
        },


        // ========================================
        // NAVEGACIÓN ENTRE PASOS
        // ========================================
        
        // Continuar al paso 3
        continuar_paso_3: async function()
        {
            this.paso_actual = 3;
            sessionStorage.setItem('paso_actual', '3');
            await this.get_datos_configuracion();
            this.scroll_to_top();
        },
        
        // Regresar al paso 2
        regresar_paso_2: async function()
        {
            this.paso_actual = 2;
            sessionStorage.setItem('paso_actual', '2');
            this.scroll_to_top();
        },

        // Continuar al paso 2
        continuar_paso_2: async function()
        {	
            if(this.lista_formas_pago.length === 0)
            {
                await this.get_all_formas_pago();
            }
            
            if(this.pedido_asociado_a_cliente && this.pedido && this.email)
            {
                await this.actualizar_datos_cliente_desde_bd();
            }
            
            this.paso_actual = 2;
            sessionStorage.setItem('paso_actual', '2');
            this.scroll_to_top();
        },

        // Regresar al paso 1
        regresar_paso_1: async function()
        {	
            this.paso_actual = 1;
            sessionStorage.setItem('paso_actual', '1');
        },

        // ========================================
        // APIS EXTERNAS
        // ========================================
        
        // Obtener todos los regímenes fiscales
        get_all_regimen_fiscal: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/nodum/all_regimen_fiscal/`);
            if(response.data.response == "success")
            {
                this.regimen_fiscal = response.data.data;
            }            
            else
            {
                this.regimen_fiscal = [];
                this.regimen_fiscal_elegido = null;
            }
        },

        // Obtener estados para dropdown
        get_estados: async function()
        {
            let response = await axios.get(global_apiserver + '/public/nodum/obtener/estados/');
            if(response.data && response.data.response === "success")
            {
                this.estados = (response.data.data || []).map(estado =>
                {
                    return {
                        clave: estado.CLAVE,
                        nombre: estado.NOMBRE_ESTADO
                    };
                });
            }
        },

        // Obtener municipios por estado
        get_municipios: async function()
        {
            if(!this.clave_estado) return;
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/municipios_por_estado/?estado_seleccionado=${encodeURIComponent(this.clave_estado)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.municipios = (response.data.data || []).map(municipio =>
                {
                    return {
                        clave: municipio.CLAVE,
                        nombre: municipio.DESCRIPCION
                    };
                });
            }
        },

        // Obtener colonias por código postal
        get_colonias_por_cp: async function()
        {
            if(!this.codigo_postal || this.codigo_postal.length !== 5) 
            {
                this.colonias = [];
                this.clave_colonia = '';
                return;
            }
        
            let response = await axios.get(
                `${global_apiserver}/public/nodum/obtener/colonias_por_codigo_postal/?codigo_postal=${encodeURIComponent(this.codigo_postal)}`
            );
        
            if(response.data && response.data.response === "success")
            {
                this.colonias = response.data.data || [];
                if(this.colonias.length === 0)
                {
                    this.clave_colonia = '';
                }
            }
            else
            {
                this.colonias = [];
                this.clave_colonia = '';
            }
        },

        // Obtener CFDI por régimen fiscal seleccionado
        get_all_CFDI_by_regimen: async function()
        {
            if (!this.regimen_fiscal_elegido) 
            {
                this.uso_cfdi = [];
                this.uso_cfdi_elegido = null;
                return;
            }

            let response = await axios.get(`${global_apiserver}/public/nodum/get_cfdi_by_regimen/?regimen_fiscal=${this.regimen_fiscal_elegido}`);
            if(response.data.response == "success")
            {
                this.uso_cfdi = response.data.data;
            }
            else
            {
                this.uso_cfdi = [];
                this.uso_cfdi_elegido = null;
            }    
        },

        // Buscar códigos postales por prefijo
        async buscarCP(prefijo)
        {
            this.cp_loading = true;
            const estado_clave = this.clave_estado || '';
            const cp_5 = (this.codigo_postal || '').slice(0, 5);
            
            const resp = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, { 
                params: { q: prefijo, estado: estado_clave } 
            });
            
            if(resp.data && resp.data.response === 'success')
            {
                this.codigos_cp = (resp.data.data || []).slice(0, 10);
            }
            else
            {
                this.codigos_cp = [];
            }
            
            if(cp_5.length === 5)
            {
                const coincide_con_estado = this.codigos_cp.some(x =>
                    String(x.CLAVE).padStart(5, '0') === cp_5 && (!estado_clave || x.ESTADO === estado_clave)
                );
                
                const resp_todo = await axios.get(`${global_apiserver}/public/nodum/filtro_codigo_postal/`, { 
                    params: { q: cp_5, estado: '' } 
                });
                const lista_todo = (resp_todo.data && resp_todo.data.response === 'success') ? (resp_todo.data.data || []) : [];
                this.codigos_cp_all = lista_todo;
                
                if(!coincide_con_estado && estado_clave && lista_todo.length > 0)
                {
                    const cp_encontrado = lista_todo.find(x => String(x.CLAVE).padStart(5, '0') === cp_5);
                    if(cp_encontrado && cp_encontrado.ESTADO === estado_clave)
                    {
                        this.codigos_cp.push(cp_encontrado);
                    }
                }
            }
            
            this.cp_loading = false;
        },
        
        // ========================================
        // VALIDACIÓN DE FORMULARIOS
        // ========================================
        
        // Validar formulario del paso 2
        validar_formulario(event)
        { 
            const form = this.$refs.formulario_factura;
            const required_fields = form.querySelectorAll('input[required], select[required], textarea[required]');
            
            // Validar campos requeridos en orden
            for (let field of required_fields) {
                if (field.offsetParent !== null) 
                { 
                    if (!field.checkValidity()) 
                    {
                        field.focus();
                        field.reportValidity();
                        event.preventDefault();
                        return;
                    }
                }
            }
            this.validar_cliente();
            //this.post_correo_factura();
        },

        // ========================================
        // GENERACIÓN DE FACTURA
        // ========================================
        
        // Enviar correo con datos de factura
        post_correo_factura: async function()
        {
            let descripcion_regimen = "";
            if(this.regimen_fiscal_elegido)
            {
                let reg = this.regimen_fiscal.find(r => r.CLAVE === this.regimen_fiscal_elegido);
                descripcion_regimen = reg ? reg.DESCRIPCION : "";
            }

            let descripcion_cfdi = "";
            if(this.uso_cfdi_elegido) {
                let cfdi = this.uso_cfdi.find(c => c.CLAVE === this.uso_cfdi_elegido);
                descripcion_cfdi = cfdi ? cfdi.DESCRIPCION : "";
            }

            let data =
            {
                ID_PEDIDO: this.pedido,
                EMAIL: this.email,
                RFC: this.rfc,
                REGIMEN_FISCAL: this.regimen_fiscal_elegido,
                USO_CFDI: this.uso_cfdi_elegido
            }

            let response = await axios.post(`${global_apiserver}/public/nodum/correo/factura/`, data);
            if(response.data.response == "success")
            {
                global_crear_swalfire_sin_accion( response.data.title, response.data.message, "success", "Entendido");

                this.limpiar_estado_pedido();

                this.rfc = "";
                this.pedido = "";
                this.nombre_almacen = "";
                this.email = "";
                this.regimen_fiscal_elegido = null;
                this.uso_cfdi = [];
                this.uso_cfdi_elegido = null;
                this.telefono = "";
                this.codigo_postal = "";
            }
            else
            {
                global_crear_swalfire_sin_accion("¡Error!", response.data.message, "error", "Entendido" );
            }
        },

        
        //========================================
        // VERIFICACIÓN DE TIEMPO DE EXPIRACIÓN
        //========================================
        
        // Verificar si la sesión ha expirado
        verificar_tiempo_expiracion: function()
        {
            const timestamp_guardado = sessionStorage.getItem('pedido_timestamp');
            
            if(timestamp_guardado)
            {
                const timestamp_actual = Date.now();
                const timestamp_expira = parseInt(timestamp_guardado);
                
                if(timestamp_actual >= timestamp_expira)
                {
                    clearInterval(this.verificar_expiracion_interval);
                    this.limpiar_estado_pedido();
                    this.limpiar_estado_cliente();

                    if(typeof appModalWizard !== 'undefined')
                    {
                        appModalWizard.cerrar_modal();
                    }

                    if(typeof appModalDescarga !== 'undefined')
                    {
                        appModalDescarga.cerrar_modal();
                    }

                    global_crear_swalfire_sin_accion("Tiempo expirado", 
                        "El tiempo ha expirado. Por favor, ingresa nuevamente los datos para realizar la facturación.", 
                        "warning", 
                        "Entendido",
                    );
                }
            }
        },

        //Verificar tiempo de expiración
        iniciar_verificacion_expiracion: function()
        {
            // Limpiar intervalo anterior si existe
            if(this.verificar_expiracion_interval)
            {
                clearInterval(this.verificar_expiracion_interval);
            }

            // Iniciar nueva verificación cada 5 segundos
            this.verificar_expiracion_interval = setInterval(() => {
                this.verificar_tiempo_expiracion();
            }, 5000);
        },

        //Limpiar intervalo de verificación de tiempo de expiración
        beforeDestroy: function()
        {
            if(this.verificar_expiracion_interval)
            {
                clearInterval(this.verificar_expiracion_interval);
            }
        },

        //===================
        //Previsualizacion de factura
        //===================
        previsualizar_factura: function()
        {
            // Validar que cliente esté validado
            if(!this.cliente_valido)
            {
                Swal.fire({
                    title: "Cliente no validado",
                    html: "Debe validar el cliente antes de generar la vista previa",
                    icon: 'warning'
                });
                return;
            }
            
            // Abrir modal
            if(typeof appModalWizard !== 'undefined')
            {
                appModalWizard.mostrar_modal();
            }
        },

        //===================
        //Funciones auxiliares para cargar datos
        //===================
        cargar_datos_completos_factura: async function()
        {
            try
            {
                if(!this.timbres_descarga || !this.timbres_descarga.uuid)
                {
                    const factura_response = await axios.get(`${global_apiserver}/public/facturacion/obtener_factura_pedido/?id_pedido=${this.pedido}`);
                    
                    if(factura_response.data.response === "success" && factura_response.data.data)
                    {
                        this.timbres_descarga = factura_response.data.data;
                    }
                    else
                    {
                        return false;
                    }
                }
                
                const response_empresa = await axios.get(`${global_apiserver}/public/facturacion/obtener_datos_empresa_facturacion/`);
                if(response_empresa.data.response === "success")
                {
                    this.nombre_empresa = response_empresa.data.data.GRL_NOMBRE_EMPRESA || "";
                    this.logo_empresa = response_empresa.data.data.GRL_LOGO_DOCUMENTOS || null;
                }
                
                const response_emisor = await axios.get(`${global_apiserver}/public/facturacion/emisor_nodum/`);
                const info_emisor = (response_emisor.data.response === "success") ? response_emisor.data.data || {} : {};
                
                const response_pedido = await axios.get(`${global_apiserver}/public/facturacion/datos_previsualizacion/facturacion/?id_pedido=${this.pedido}`);
                if(response_pedido.data.response === "success")
                {
                    const totales = response_pedido.data.data.TOTALES_CALCULADOS || {};
                    const subtotal_preview = parseFloat(totales.subtotal || 0);
                    const impuestos_preview = parseFloat(totales.impuestos_trasladados || 0);
                    const total_preview = parseFloat(totales.total || subtotal_preview + impuestos_preview);

                    this.informacion_concepto = {
                        PRODUCTOS: response_pedido.data.data.PRODUCTOS || [],
                        CONCEPTOS: response_pedido.data.data.PRODUCTOS || [],
                        SUBTOTAL: subtotal_preview,
                        TOTAL: total_preview,
                        IMPUESTOS_TRASLADADOS: impuestos_preview,
                        FORMA_PAGO: this.timbres_descarga.forma_pago || '',
                        MONEDA: this.timbres_descarga.moneda || 'MXN',
                        METODO_PAGO: this.timbres_descarga.metodo_pago || ''
                    };

                    this.timbres_descarga = {
                        ...this.timbres_descarga,
                        subtotal: subtotal_preview.toFixed(2),
                        total: total_preview.toFixed(2)
                    };
                }
                
                this.informacion_fiscal = {
                    ...info_emisor,
                    NOMBRE_RECEPTOR: this.timbres_descarga.razon_social_cliente || "",
                    RFC_RECEPTOR: this.timbres_descarga.rfc_receptor || "",
                    CODIGO_POSTAL_RECEPTOR: this.timbres_descarga.codigo_postal_receptor || "",
                    REGIMEN_FISCAL_RECEPTOR: this.timbres_descarga.regimen_fiscal_receptor || "",
                    USO_CFDI_RECEPTOR: this.timbres_descarga.uso_cfdi_receptor || "",
                    EXPORTACION: "01 - No aplica",
                    EFECTO_COMPROBANTE: "Ingreso",
                    METODO_PAGO: this.timbres_descarga.metodo_pago || "",
                    TIPO_PAGO: this.timbres_descarga.forma_pago || "",
                    CLAVE_MONEDA: this.timbres_descarga.clave_moneda || "MXN",
                    DESCRIPCION_MONEDA: this.timbres_descarga.moneda || "Peso Mexicano",
                    FOLIO_FISCAL: this.timbres_descarga.uuid,
                    NO_SERIE_CSD: this.timbres_descarga.certificado_csd_emisor || this.timbres_descarga.certificado_sat,
                    CODIGO_POSTAL_FECHA_HORA_EMISION: this.timbres_descarga.lugarexpedicion + " " + this.timbres_descarga.fecha_expedicion
                };
                
                return true;
            }
            catch(error)
            {
                return false;
            }
        },

        //=== Método para extraer RFC del proveedor certificador del XML ===
        extraer_rfc_proveedor_del_xml: function(xml_string)
        {
            try
            {
                let xml_content = xml_string;
                
                if(!xml_content.startsWith('<?xml'))
                {
                    xml_content = atob(xml_content);
                }
                
                const parser = new DOMParser();
                const xml_doc = parser.parseFromString(xml_content, 'text/xml');
                
                const timbre_fiscal = xml_doc.getElementsByTagNameNS('http://www.sat.gob.mx/TimbreFiscalDigital', 'TimbreFiscalDigital')[0];
                
                if(timbre_fiscal)
                {
                    const rfc_proveedor = timbre_fiscal.getAttribute('RfcProvCertif');
                    return rfc_proveedor || null;
                }
                
                return null;
            }
            catch(error)
            {
                return null;
            }
        },

        //===================
        //Descargas para pedidos ya facturados
        //===================
        descargar_xml_facturado: async function()
        {
            if(!this.timbres_descarga.xml)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos XML para descargar",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            let xml_contenido = this.timbres_descarga.xml;
            
            if(!xml_contenido.startsWith('<?xml'))
            {
                try
                {
                    xml_contenido = atob(xml_contenido);
                }
                catch(e)
                {
                    Swal.fire({
                        title: "Error",
                        html: "El XML no está en el formato correcto",
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    return;
                }
            }
            
            const blob = new Blob([xml_contenido], {type: 'application/xml'});
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.timbres_descarga.uuid + '.xml';
            
            document.body.appendChild(enlace);
            enlace.click();
            document.body.removeChild(enlace);
            
            Swal.fire({
                title: "Descarga completada",
                html: "El archivo XML se descargó correctamente",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },

        descargar_pdf_facturado: async function()
        {
            if(!this.timbres_descarga.uuid)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos de factura para descargar PDF",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            if(!this.logo_empresa || !this.nombre_empresa || !this.informacion_concepto.PRODUCTOS || this.informacion_concepto.PRODUCTOS.length === 0)
            {
                const cargado = await this.cargar_datos_completos_factura();
                
                if(!cargado)
                {
                    Swal.fire({
                        title: "Error",
                        html: "No se pudieron cargar los datos necesarios para generar el PDF",
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    return;
                }
            }
            
            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...this.informacion_fiscal};
            
            let rfc_proveedor = null;
            if(this.timbres_descarga.xml)
            {
                rfc_proveedor = this.extraer_rfc_proveedor_del_xml(this.timbres_descarga.xml);
            }
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres_descarga.uuid + "&re=" + this.timbres_descarga.rfc_emisor + "&rr=" + this.timbres_descarga.rfc_receptor + "&tt=" + this.timbres_descarga.total + "&fe=" + this.timbres_descarga.sello_digital_cfdi.slice(-8);
            
            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||1.1|" + this.timbres_descarga.uuid + "|" + this.timbres_descarga.fecha_expedicion + "|" + this.timbres_descarga.rfc_emisor + "||" + this.timbres_descarga.sello_digital_cfdi + "|" + this.timbres_descarga.certificado_sat + "||";
            
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres_descarga.uuid;
            informacion_fiscal_temp["FECHA_EXPEDICION"] = this.timbres_descarga.fecha_expedicion || "";
            informacion_fiscal_temp["LUGAR_EXPEDICION"] = this.timbres_descarga.lugarexpedicion || "";
            informacion_fiscal_temp["FOLIO_FACTURA"] = this.timbres_descarga.folio_factura || (this.pedido ? "FP-" + this.pedido : "");
            informacion_fiscal_temp["ID_PEDIDO"] = this.pedido || "";
            informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] = this.timbres_descarga.razon_social_emisor || informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] || "";
            informacion_fiscal_temp["RFC_EMISOR"] = this.timbres_descarga.rfc_emisor || informacion_fiscal_temp["RFC_EMISOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] = this.timbres_descarga.regimen_fiscal_emisor || informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] || "";
            informacion_fiscal_temp["VIALIDAD_EMISOR"] = this.timbres_descarga.vialidad_emisor || informacion_fiscal_temp["VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] = this.timbres_descarga.tipo_vialidad_emisor || informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] = this.timbres_descarga.no_exterior_emisor || informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["NO_INTERIOR_EMISOR"] = this.timbres_descarga.no_interior_emisor || informacion_fiscal_temp["NO_INTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] = this.timbres_descarga.entre_calles_emisor || informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] = this.timbres_descarga.codigo_postal_emisor || informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] || informacion_fiscal_temp["CLAVE_CODIGO_POSTAL"] || "";
            informacion_fiscal_temp["RAZON_SOCIAL_RECEPTOR"] = this.timbres_descarga.razon_social_cliente || informacion_fiscal_temp["NOMBRE_RECEPTOR"] || "";
            informacion_fiscal_temp["RFC_RECEPTOR"] = this.timbres_descarga.rfc_receptor || informacion_fiscal_temp["RFC_RECEPTOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] = this.timbres_descarga.codigo_postal_receptor || informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] = this.timbres_descarga.regimen_fiscal_receptor || informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] = this.timbres_descarga.clave_regimen_fiscal_receptor || informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] || "";
            informacion_fiscal_temp["USO_CFDI_RECEPTOR"] = this.timbres_descarga.uso_cfdi_receptor || informacion_fiscal_temp["USO_CFDI_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] = this.timbres_descarga.clave_uso_cfdi || informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] || "";
            informacion_fiscal_temp["DIRECCION_RECEPTOR"] = this.timbres_descarga.direccion_receptor || informacion_fiscal_temp["DIRECCION_RECEPTOR"] || "";
            informacion_fiscal_temp["TIPO_COMPROBANTE_RECEPTOR"] = (this.timbres_descarga.clave_tipo_comprobante || "I") + " - " + (this.timbres_descarga.tipo_comprobante || "Ingreso");
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres_descarga.lugarexpedicion + " " + this.timbres_descarga.fecha_expedicion;
            
            sellos_certificacion_temp["UUID"] = this.timbres_descarga.uuid;
            sellos_certificacion_temp["SELLO_DIGITAL_CFDI"] = this.timbres_descarga.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_DIGITAL_SAT"] = this.timbres_descarga.sello_digital_sat;
            sellos_certificacion_temp["CERTIFICADO_CSD_EMISOR"] = this.timbres_descarga.certificado_csd_emisor || this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["CERTIFICADO_SAT"] = this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["RFC_PROVEEDOR"] = rfc_proveedor || this.timbres_descarga.rfc_proveedor || this.timbres_descarga.rfc_emisor;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres_descarga.fecha_expedicion;
            
            let doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal_temp,
                this.informacion_concepto,
                sellos_certificacion_temp,
                codigo_qr_data
            );
            
            const pdf_document = pdfMake.createPdf(doc_definition);
            pdf_document.download(this.timbres_descarga.uuid + '.pdf');
            
            Swal.fire({
                title: "Descarga completada",
                html: "El archivo PDF se descargó correctamente",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },

        descargar_zip_facturado: async function()
        {
            if(!this.timbres_descarga.uuid || !this.timbres_descarga.xml)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos completos para descargar el archivo ZIP",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            if(!this.logo_empresa || !this.nombre_empresa || !this.informacion_concepto.PRODUCTOS || this.informacion_concepto.PRODUCTOS.length === 0)
            {
                const cargado = await this.cargar_datos_completos_factura();
                
                if(!cargado)
                {
                    Swal.fire({
                        title: "Error",
                        html: "No se pudieron cargar los datos necesarios para generar el ZIP",
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    return;
                }
            }
            
            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...this.informacion_fiscal};
            
            let rfc_proveedor = null;
            if(this.timbres_descarga.xml)
            {
                rfc_proveedor = this.extraer_rfc_proveedor_del_xml(this.timbres_descarga.xml);
            }
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres_descarga.uuid + "&re=" + this.timbres_descarga.rfc_emisor + "&rr=" + this.timbres_descarga.rfc_receptor + "&tt=" + this.timbres_descarga.total + "&fe=" + this.timbres_descarga.sello_digital_cfdi.slice(-8);
            
            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||1.1|" + this.timbres_descarga.uuid + "|" + this.timbres_descarga.fecha_expedicion + "|" + this.timbres_descarga.rfc_emisor + "||" + this.timbres_descarga.sello_digital_cfdi + "|" + this.timbres_descarga.certificado_sat + "||";
            
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres_descarga.uuid;
            informacion_fiscal_temp["FECHA_EXPEDICION"] = this.timbres_descarga.fecha_expedicion || "";
            informacion_fiscal_temp["LUGAR_EXPEDICION"] = this.timbres_descarga.lugarexpedicion || "";
            informacion_fiscal_temp["FOLIO_FACTURA"] = this.timbres_descarga.folio_factura || (this.pedido ? "FP-" + this.pedido : "");
            informacion_fiscal_temp["ID_PEDIDO"] = this.pedido || "";
            informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] = this.timbres_descarga.razon_social_emisor || informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] || "";
            informacion_fiscal_temp["RFC_EMISOR"] = this.timbres_descarga.rfc_emisor || informacion_fiscal_temp["RFC_EMISOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] = this.timbres_descarga.regimen_fiscal_emisor || informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] || "";
            informacion_fiscal_temp["VIALIDAD_EMISOR"] = this.timbres_descarga.vialidad_emisor || informacion_fiscal_temp["VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] = this.timbres_descarga.tipo_vialidad_emisor || informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] = this.timbres_descarga.no_exterior_emisor || informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["NO_INTERIOR_EMISOR"] = this.timbres_descarga.no_interior_emisor || informacion_fiscal_temp["NO_INTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] = this.timbres_descarga.entre_calles_emisor || informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] = this.timbres_descarga.codigo_postal_emisor || informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] || informacion_fiscal_temp["CLAVE_CODIGO_POSTAL"] || "";
            informacion_fiscal_temp["RAZON_SOCIAL_RECEPTOR"] = this.timbres_descarga.razon_social_cliente || informacion_fiscal_temp["NOMBRE_RECEPTOR"] || "";
            informacion_fiscal_temp["RFC_RECEPTOR"] = this.timbres_descarga.rfc_receptor || informacion_fiscal_temp["RFC_RECEPTOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] = this.timbres_descarga.codigo_postal_receptor || informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] = this.timbres_descarga.regimen_fiscal_receptor || informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] = this.timbres_descarga.clave_regimen_fiscal_receptor || informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] || "";
            informacion_fiscal_temp["USO_CFDI_RECEPTOR"] = this.timbres_descarga.uso_cfdi_receptor || informacion_fiscal_temp["USO_CFDI_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] = this.timbres_descarga.clave_uso_cfdi || informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] || "";
            informacion_fiscal_temp["DIRECCION_RECEPTOR"] = this.timbres_descarga.direccion_receptor || informacion_fiscal_temp["DIRECCION_RECEPTOR"] || "";
            informacion_fiscal_temp["TIPO_COMPROBANTE_RECEPTOR"] = (this.timbres_descarga.clave_tipo_comprobante || "I") + " - " + (this.timbres_descarga.tipo_comprobante || "Ingreso");
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres_descarga.lugarexpedicion + " " + this.timbres_descarga.fecha_expedicion;
            
            sellos_certificacion_temp["UUID"] = this.timbres_descarga.uuid;
            sellos_certificacion_temp["SELLO_DIGITAL_CFDI"] = this.timbres_descarga.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_DIGITAL_SAT"] = this.timbres_descarga.sello_digital_sat;
            sellos_certificacion_temp["CERTIFICADO_CSD_EMISOR"] = this.timbres_descarga.certificado_csd_emisor || this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["CERTIFICADO_SAT"] = this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres_descarga.certificado_sat;
            sellos_certificacion_temp["RFC_PROVEEDOR"] = rfc_proveedor || this.timbres_descarga.rfc_proveedor || this.timbres_descarga.rfc_emisor;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres_descarga.fecha_expedicion;
            
            const zip_file = new JSZip();
            
            let doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal_temp,
                this.informacion_concepto,
                sellos_certificacion_temp,
                codigo_qr_data
            );
            
            const pdf_document = pdfMake.createPdf(doc_definition);
            const pdf_blob = await new Promise((resolve) => {
                pdf_document.getBlob((blob) => resolve(blob));
            });
            
            let xml_contenido = this.timbres_descarga.xml;
            
            if(!xml_contenido.startsWith('<?xml'))
            {
                try
                {
                    xml_contenido = atob(xml_contenido);
                }
                catch(e)
                {
                    Swal.fire({
                        title: "Error",
                        html: "El XML no está en el formato correcto para crear el ZIP",
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    return;
                }
            }
            
            zip_file.file(this.timbres_descarga.uuid + '.pdf', pdf_blob);
            zip_file.file(this.timbres_descarga.uuid + '.xml', xml_contenido);
            
            const zip_blob = await zip_file.generateAsync({type: "blob"});
            let url = window.URL.createObjectURL(zip_blob);
            let a = document.createElement('a');
            a.href = url;
            a.download = this.timbres_descarga.uuid + '_UUID.zip';
            document.body.appendChild(a);
            
            Swal.fire({
                title: "Descarga completada",
                html: "Descargando archivo ZIP con PDF y XML",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
            
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
    }
});


// =========================================
// === MODAL WIZARD (VISTA PREVIA PDF) ===
// =========================================
var appModalWizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        mostrar: false,
        loading: false,
        
        // Datos del pedido
        id_pedido: '',
        datosCliente: {},
        
        // Datos para PDF
        nombre_empresa: null,
        logo_empresa: null,
        informacion_fiscal_emisor_receptor_pdf: {},
        informacion_concepto: {},
        sellos_certificacion: {},
        codigo_qr_data: "",
        
        // Valores por defecto
        metodo_pago_elegido: 'PUE',
        tipo_pago_elegido: '28',
        cfdi_elegido: '',
        regimen_fiscal_elegido: '',
        moneda_elegida: 'MXN',
        exportacion_elegido: '01',
        comprobante_elegido: 'I',
    },
    
    methods: {
        imagen_base_64: async function(url) 
        {
            const response = await fetch(url);
            const blob = await response.blob();
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result);
                reader.readAsDataURL(blob);
            });
        },
        
        formato_fecha: function(codigo_postal = '') 
        {
            const fecha = new Date();
            const fecha_mexico = new Date(fecha.toLocaleString("en-US", {timeZone: "America/Mexico_City"}));
            
            const year = fecha_mexico.getFullYear();
            const month = String(fecha_mexico.getMonth() + 1).padStart(2, '0');
            const day = String(fecha_mexico.getDate()).padStart(2, '0');
            const hours = String(fecha_mexico.getHours()).padStart(2, '0');
            const minutes = String(fecha_mexico.getMinutes()).padStart(2, '0');
            const seconds = String(fecha_mexico.getSeconds()).padStart(2, '0');
            
            const fecha_formateada = `${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
            
            if(codigo_postal && codigo_postal !== '')
            {
                return `${codigo_postal} ${fecha_formateada}`;
            }
            return fecha_formateada;
        },
        
        configurar_datos_factura: async function() 
        {
            this.id_pedido = appFactura.pedido;
            
            this.datosCliente = {
                nombre: appFactura.razon_social,
                rfc: appFactura.rfc,
                codigo_postal: appFactura.codigo_postal,
                regimen_fiscal: appFactura.regimen_fiscal_elegido,
                uso_cfdi: appFactura.uso_cfdi_elegido
            };
            
            this.regimen_fiscal_elegido = appFactura.regimen_fiscal_elegido;
            this.cfdi_elegido = appFactura.uso_cfdi_elegido;
            
            // Obtener datos de empresa
            const response = await axios.get(`${global_apiserver}/public/facturacion/obtener_datos_empresa_facturacion/`);
            if(response.data.response === "success")
            {
                this.nombre_empresa = response.data.data.GRL_NOMBRE_EMPRESA || "";
                this.logo_empresa = response.data.data.GRL_LOGO_DOCUMENTOS || null;
            }
            else
            {
                this.nombre_empresa = "";
                this.logo_empresa = null;
            }
            
            // Obtener datos del emisor
            const response_emisor = await axios.get(`${global_apiserver}/public/facturacion/emisor_nodum/`);
            const info_emisor = (response_emisor.data.response === "success") ? response_emisor.data.data || {} : {};
            
            // Preparar información fiscal para el PDF (con todos los campos como en descargar_pdf_facturado)
            this.informacion_fiscal_emisor_receptor_pdf = {
                ...info_emisor,
                
                FOLIO_FISCAL: "-",
                FECHA_EXPEDICION: this.formato_fecha(''),
                LUGAR_EXPEDICION: info_emisor.CLAVE_CODIGO_POSTAL || "",
                ID_PEDIDO: this.id_pedido || "",
                FOLIO_FACTURA: "",
                RAZON_SOCIAL_EMISOR: info_emisor.RAZON_SOCIAL_EMISOR || info_emisor.NOMBRE_EMISOR || "",
                RFC_EMISOR: info_emisor.RFC_EMISOR || "",
                REGIMEN_FISCAL_EMISOR: info_emisor.REGIMEN_FISCAL_EMISOR || "",
                VIALIDAD_EMISOR: info_emisor.VIALIDAD_EMISOR || "",
                TIPO_VIALIDAD_EMISOR: info_emisor.TIPO_VIALIDAD_EMISOR || "",
                NO_EXTERIOR_EMISOR: info_emisor.NO_EXTERIOR_EMISOR || "",
                NO_INTERIOR_EMISOR: info_emisor.NO_INTERIOR_EMISOR || "",
                ENTRE_CALLES_EMISOR: info_emisor.ENTRE_CALLES_EMISOR || "",
                CODIGO_POSTAL_EMISOR: info_emisor.CODIGO_POSTAL_EMISOR || info_emisor.CLAVE_CODIGO_POSTAL || "",
                
                RAZON_SOCIAL_RECEPTOR: this.datosCliente.nombre || "",
                RFC_RECEPTOR: this.datosCliente.rfc || "",
                CODIGO_POSTAL_RECEPTOR: this.datosCliente.codigo_postal || "",
                REGIMEN_FISCAL_RECEPTOR: appFactura.regimen_fiscal.find(r => r.CLAVE === this.regimen_fiscal_elegido)?.DESCRIPCION || '',
                CLAVE_REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido || "",
                USO_CFDI_RECEPTOR: appFactura.uso_cfdi.find(u => u.CLAVE === this.cfdi_elegido)?.DESCRIPCION || '',
                CLAVE_USO_CFDI_RECEPTOR: this.cfdi_elegido || "",
                DIRECCION_RECEPTOR: (appFactura.direccion_calle || "") + " " + (appFactura.direccion_numero_exterior || "") + " " + (appFactura.direccion_colonia || "") + " " + (appFactura.direccion_municipio || "") + " " + (appFactura.direccion_estado || ""),
                TIPO_COMPROBANTE_RECEPTOR: (this.comprobante_elegido || "I") + " - " + (appFactura.descripcion_efecto_comprobante || "Ingreso"),
                
                EXPORTACION: appFactura.descripcion_exportacion,
                EFECTO_COMPROBANTE: appFactura.descripcion_efecto_comprobante,
                METODO_PAGO: appFactura.descripcion_metodo_pago,
                TIPO_PAGO: appFactura.descripcion_forma_pago,
                CLAVE_MONEDA: appFactura.moneda,
                DESCRIPCION_MONEDA: appFactura.descripcion_moneda,
                NO_SERIE_CSD: "-"
            };
            
            const codigo_postal_emisor = info_emisor.CLAVE_CODIGO_POSTAL || '';
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(codigo_postal_emisor);
            
            // Preparar información de conceptos (productos del pedido)
            const response_pedido = await axios.get(`${global_apiserver}/public/facturacion/datos_previsualizacion/facturacion/?id_pedido=${this.id_pedido}`);
            if(response_pedido.data.response === "success")
            {
                this.informacion_concepto = {
                    PRODUCTOS: response_pedido.data.data.PRODUCTOS || [],
                    CONCEPTOS: response_pedido.data.data.PRODUCTOS || [],
                    SUBTOTAL: parseFloat(response_pedido.data.data.TOTALES_CALCULADOS.subtotal || 0),
                    TOTAL: parseFloat(response_pedido.data.data.TOTALES_CALCULADOS.total || 0),
                    IMPUESTOS_TRASLADADOS: parseFloat(response_pedido.data.data.TOTALES_CALCULADOS.impuestos_trasladados || 0),
                    FORMA_PAGO: (appFactura.descripcion_forma_pago || sessionStorage.getItem('descripcion_forma_pago') || ''),
                    MONEDA: appFactura.moneda,
                    METODO_PAGO: (appFactura.descripcion_metodo_pago || sessionStorage.getItem('descripcion_metodo_pago') || '')
                };

                if(response_pedido.data.data.FOLIO_FACTURA)
                {
                    this.informacion_fiscal_emisor_receptor_pdf.FOLIO_FACTURA = response_pedido.data.data.FOLIO_FACTURA;
                }

                if(response_pedido.data.data.CLIENTE && response_pedido.data.data.CLIENTE.DIRECCION_RECEPTOR)
                {
                    this.informacion_fiscal_emisor_receptor_pdf.DIRECCION_RECEPTOR = response_pedido.data.data.CLIENTE.DIRECCION_RECEPTOR;
                }
            }
            
            // Construir código QR con la misma estructura que descargar_pdf_facturado (valores de preview)
            const uuid_preview = "-";
            const rfc_emisor_preview = info_emisor.RFC_EMISOR || "";
            const rfc_receptor_preview = this.datosCliente.rfc || "";
            const total_preview = (this.informacion_concepto.TOTAL || 0).toString();
            const sello_preview = "00000000";
            
            this.codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + uuid_preview + "&re=" + rfc_emisor_preview + "&rr=" + rfc_receptor_preview + "&tt=" + total_preview + "&fe=" + sello_preview;
            
            // Configurar sellos de certificación (para preview) con la misma estructura que descargar_pdf_facturado
            const fecha_expedicion_preview = this.formato_fecha('');
            const certificado_sat_preview = "-";
            const sello_digital_cfdi_preview = "-";
            
            this.sellos_certificacion = {
                UUID: uuid_preview,
                SELLO_DIGITAL_CFDI: sello_digital_cfdi_preview,
                SELLO_DIGITAL_SAT: "-",
                CERTIFICADO_CSD_EMISOR: certificado_sat_preview,
                CERTIFICADO_SAT: certificado_sat_preview,
                NO_SERIE_CERTIFICADO_SAT: certificado_sat_preview,
                CADENA_ORIGINAL_SAT: "||1.1|" + uuid_preview + "|" + fecha_expedicion_preview + "|" + rfc_emisor_preview + "||" + sello_digital_cfdi_preview + "|" + certificado_sat_preview + "||",
                RFC_PROVEEDOR: rfc_emisor_preview,
                FECHA_HORA_CERTIFICACION: fecha_expedicion_preview
            };
        },
        
        mostrar_modal: async function() {
            this.mostrar = true;
            this.loading = true;
            
            // Mostrar modal directamente
            const modal = document.getElementById('vue-modal-wizard');
            modal.style.display = 'block';
            modal.style.zIndex = 2000;
            
            // Verificar que el iframe existe inmediatamente
            const iframe = document.querySelector("#iframePreviewPDF");
            
            if(!iframe) 
            {
                this.loading = false;
                Swal.fire({
                    title: "Error",
                    html: "El iframe no existe en el modal. Verifique la estructura HTML.",
                    icon: 'error'
                });
                return;
            }
            
            // Esperar un poco más para asegurar que el DOM se actualice
            await new Promise(resolve => setTimeout(resolve, 500));
            
            await this.configurar_datos_factura();
            await this.renderizar_pdf();
        },
        
        cerrar_modal: function() {
            this.mostrar = false;
            const modal = document.getElementById('vue-modal-wizard');
            if(modal)
            {
                modal.style.display = 'none';
            }
        },
        
        renderizar_pdf: async function() {            
            if(typeof global_crear_factura_electronica_maurten === 'function')
            {
                try {
                    const doc_definition = global_crear_factura_electronica_maurten(
                        this.logo_empresa,
                        this.nombre_empresa,
                        this.informacion_fiscal_emisor_receptor_pdf,
                        this.informacion_concepto,
                        this.sellos_certificacion,
                        this.codigo_qr_data
                    );
                    
                    if(!doc_definition) 
                    {
                        throw new Error('La función global_crear_factura_electronica_maurten devolvió null o undefined');
                    }
                    
                    const pdf_document = pdfMake.createPdf(doc_definition);
                    
                    // Agregar timeout de respaldo
                    const timeout_respaldo = setTimeout(() => {
                        if(this.loading) 
                        {
                            this.loading = false;
                            Swal.fire({
                                title: "Error",
                                html: "Timeout generando PDF. Intente nuevamente.",
                                icon: 'error'
                            });
                        }
                    }, 10000);
                    
                    pdf_document.getDataUrl((blob) => {
                        clearTimeout(timeout_respaldo);
                        
                        // Verificar si el blob es válido
                        if(blob.length < 1000) 
                        {
                            this.loading = false;
                            Swal.fire({
                                title: "Error",
                                html: "El PDF generado está incompleto. Verifique los datos de la factura.",
                                icon: 'error'
                            });
                            return;
                        }
                                                
                        // Verificar que el iframe SIGUE existiendo después de generar el PDF
                        const iframe_despues = document.querySelector("#iframePreviewPDF");
                        
                        if(!iframe_despues) 
                        {
                            this.loading = false;
                            Swal.fire({
                                title: "Error",
                                html: "El iframe desapareció del DOM durante la generación del PDF.",
                                icon: 'error'
                            });
                            return;
                        }
                                                
                        // Intentar cargar el PDF con múltiples intentos
                        let intentos = 0;
                        const max_intentos = 5;
                        
                        const intentar_cargar_pdf = () => {
                            intentos++;

                            const iframe = document.querySelector("#iframePreviewPDF");
                            
                            if(iframe) 
                            {
                                try {
                                    iframe.src = blob;
                                    this.loading = false;
                                } catch (error) {
                                    this.loading = false;
                                    Swal.fire({
                                        title: "Error",
                                        html: "Error cargando PDF en iframe: " + error.message,
                                        icon: 'error'
                                    });
                                }
                            } 
                            else if(intentos < max_intentos) 
                            {
                                setTimeout(intentar_cargar_pdf, 100);
                            } 
                            else 
                            {
                                this.loading = false;
                                Swal.fire({
                                    title: "Error",
                                    html: "No se pudo cargar el PDF en el visor después de múltiples intentos",
                                    icon: 'error'
                                });
                            }
                        };
                        
                        // Iniciar el primer intento
                        intentar_cargar_pdf();
                    });
                    
                    // Agregar catch para errores en getDataUrl
                    try {
                        // El getDataUrl ya está dentro del try principal
                    } catch (getDataUrlError) {
                        clearTimeout(timeout_respaldo);
                        this.loading = false;
                        Swal.fire({
                            title: "Error",
                            html: "Error en getDataUrl: " + getDataUrlError.message,
                            icon: 'error'
                        });
                    }
                } catch (error) {
                    this.loading = false;
                    Swal.fire({
                        title: "Error",
                        html: "Error generando PDF: " + error.message,
                        icon: 'error'
                    });
                }
            }
            else
            {
                this.loading = false;
                Swal.fire({
                    title: "Error",
                    html: "Función de generación de PDF no disponible",
                    icon: 'error'
                });
            }
        },
        
        generar_factura: async function()
        {
            this.loading = true;
            
            if(!this.id_pedido)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay ID de pedido para facturar",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                this.loading = false;
                this.cerrar_modal();
                return;
            }
            
            const data_facturacion = {
                FISCALES: {
                    FECHA: this.formato_fecha(""),
                    EXPORTACION: this.exportacion_elegido,
                    EFECTO_COMPROBANTE: this.comprobante_elegido,
                    METODO_PAGO: this.metodo_pago_elegido,
                    REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido,
                    USO_CFDI_RECEPTOR: this.cfdi_elegido,
                    CLAVE_MONEDA: this.moneda_elegida,
                    COMPROBANTE: this.comprobante_elegido,
                    TIPO_PAGO: appFactura.forma_pago
                },
                ID_PEDIDO: this.id_pedido
            };
            
            try
            {
                const response = await axios.post(`${global_apiserver}/public/facturacion/crear_factura/pedido/`, data_facturacion);
                
                let response_data;
                if(typeof response.data === 'string')
                {
                    const json_match = response.data.match(/\{.*\}/);
                    if(json_match)
                    {
                        response_data = JSON.parse(json_match[0]);
                    }
                    else
                    {
                        response_data = {response: "error", message: "Respuesta inválida del servidor"};
                    }
                }
                else
                {
                    response_data = response.data;
                }
                
                if(response_data.response === "error" && 
                    ((response_data.message && (response_data.message.includes("ya ha sido facturado") || response_data.message.includes("ya fue facturado"))) ||
                    (response_data.codigo && response_data.codigo === "KBF-000002")))
                {
                    try
                    {
                        const factura_response = await axios.get(`${global_apiserver}/public/facturacion/obtener_factura_pedido/?id_pedido=${this.id_pedido}`);
                        
                        if(factura_response.data.response === "success" && factura_response.data.data)
                        {
                            this.cerrar_modal();
                            Swal.close();
                            await new Promise(resolve => setTimeout(resolve, 300));
                            
                            if(typeof appModalDescarga !== 'undefined')
                            {
                                appModalDescarga.id_pedido = this.id_pedido;
                                appModalDescarga.configurar_timbres(factura_response.data.data);
                                appModalDescarga.configurar_mensaje_facturado();
                                appModalDescarga.mostrar_modal();
                            }
                        }
                        else
                        {
                            this.cerrar_modal();
                            Swal.fire({
                                title: "Advertencia",
                                html: "El pedido ya fue facturado pero no se pudieron obtener los datos de descarga.",
                                icon: 'warning',
                                confirmButtonText: "Entendido"
                            });
                        }
                    }
                    catch(factura_error)
                    {
                        this.cerrar_modal();
                        Swal.fire({
                            title: "Error",
                            html: "Error al obtener los datos de la factura existente.",
                            icon: 'error',
                            confirmButtonText: "Entendido"
                        });
                    }
                }
                else if(response_data.response === "success")
                {
                    this.cerrar_modal();
                    Swal.close();
                    await new Promise(resolve => setTimeout(resolve, 300));
                    
                    if(typeof appModalDescarga !== 'undefined')
                    {
                        appModalDescarga.id_pedido = this.id_pedido;
                        appModalDescarga.configurar_timbres(response_data.data.data);
                        appModalDescarga.configurar_mensaje_nuevo();
                        appModalDescarga.mostrar_modal();
                    }
                    
                    await new Promise(resolve => setTimeout(resolve, 500));
                    
                    Swal.fire({
                        title: response_data.title || "✅ Factura generada",
                        html: response_data.message || "Factura generada correctamente",
                        icon: 'success',
                        confirmButtonText: "Confirmar"
                    });
                }
                else
                {
                    this.cerrar_modal();
                    
                    Swal.fire({
                        title: response_data.title || "Error",
                        html: response_data.message || "Error al generar la factura",
                        icon: 'error',
                        confirmButtonText: "Entendido"
                    });
                }
            }
            catch(error)
            {
                this.loading = false;
                this.cerrar_modal();
                
                Swal.fire({
                    title: "Error de conexión",
                    html: "No se pudo conectar con el servidor. Verifica tu conexión.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
            }
            
            this.loading = false;
        }
    }
});

var appModalDescarga = new Vue({
    el: '#vue-modal-descarga',
    data: {
        timbres: {},
        mostrar: false,
        es_factura_existente: false,
        mensaje_estado: '',
        tipo_alerta: 'success',
        logo_empresa: null,
        nombre_empresa: null,
        informacion_fiscal: {},
        informacion_concepto: {},
        id_pedido: null
    },
    methods: {
        //Configurar timbres
        configurar_timbres: function(datos_timbre)
        {
            this.timbres = datos_timbre;
        },
        
        //Configurar mensaje de factura existente
        configurar_mensaje_facturado: function()
        {
            this.es_factura_existente = true;
            this.mensaje_estado = 'Este pedido ya fue facturado anteriormente';
            this.tipo_alerta = 'warning';
        },

        //Configurar mensaje de factura nueva
        configurar_mensaje_nuevo: function()
        {
            this.es_factura_existente = false;
            this.mensaje_estado = 'Factura generada exitosamente';
            this.tipo_alerta = 'success';
        },
        
        //Mostrar modal
        mostrar_modal: function()
        {
            this.mostrar = true;
            const modal = document.getElementById('vue-modal-descarga');
            modal.style.display = 'block';
            modal.style.zIndex = 2000;
        },
        
        //Cerrar modal
        cerrar_modal: function()
        {
            this.mostrar = false;
            this.es_factura_existente = false;
            this.mensaje_estado = '';
            this.tipo_alerta = 'success';
            this.id_pedido = null;
            const modal = document.getElementById('vue-modal-descarga');
            modal.style.display = 'none';
            
            if(typeof appFactura !== 'undefined')
            {
                appFactura.limpiar_estado_pedido();
            }
        },
        
        //Cargar datos completos de la factura para generar el PDF
        cargar_datos_completos_factura: async function(id_pedido)
        {
            try
            {
                this.id_pedido = id_pedido;
                
                const response_empresa = await axios.get(`${global_apiserver}/public/facturacion/obtener_datos_empresa_facturacion/`);
                if(response_empresa.data.response === "success")
                {
                    this.nombre_empresa = response_empresa.data.data.GRL_NOMBRE_EMPRESA || "";
                    this.logo_empresa = response_empresa.data.data.GRL_LOGO_DOCUMENTOS || null;
                }
                
                const response_emisor = await axios.get(`${global_apiserver}/public/facturacion/emisor_nodum/`);
                const info_emisor = (response_emisor.data.response === "success") ? response_emisor.data.data || {} : {};
                
                const response_pedido = await axios.get(`${global_apiserver}/public/facturacion/datos_previsualizacion/facturacion/?id_pedido=${id_pedido}`);
                const datos_cliente = response_pedido.data.response === "success" ? (response_pedido.data.data.CLIENTE || {}) : {};
                const datos_emisor_api = response_pedido.data.response === "success" ? (response_pedido.data.data.EMISOR || {}) : {};
                
                if(response_pedido.data.response === "success")
                {
                    const totales = response_pedido.data.data.TOTALES_CALCULADOS || {};
                    const subtotal_preview = parseFloat(totales.subtotal || 0);
                    const impuestos_preview = parseFloat(totales.impuestos_trasladados || 0);
                    const total_preview = parseFloat(totales.total || subtotal_preview + impuestos_preview);

                    this.informacion_concepto = {
                        PRODUCTOS: response_pedido.data.data.PRODUCTOS || [],
                        CONCEPTOS: response_pedido.data.data.PRODUCTOS || [],
                        SUBTOTAL: subtotal_preview,
                        TOTAL: total_preview,
                        IMPUESTOS_TRASLADADOS: impuestos_preview,
                        FORMA_PAGO: appFactura.descripcion_forma_pago || '',
                        MONEDA: appFactura.descripcion_moneda || 'Peso Mexicano',
                        METODO_PAGO: appFactura.descripcion_metodo_pago || ''
                    };

                    this.timbres = {
                        ...this.timbres,
                        subtotal: subtotal_preview.toFixed(2),
                        total: total_preview.toFixed(2)
                    };
                }
                
                this.informacion_fiscal = {
                    ...info_emisor,
                    RAZON_SOCIAL_EMISOR: datos_emisor_api.RAZON_SOCIAL_EMISOR || info_emisor.RAZON_SOCIAL_EMISOR || info_emisor.NOMBRE_EMISOR || "",
                    RFC_EMISOR: datos_emisor_api.RFC_EMISOR || info_emisor.RFC_EMISOR || "",
                    REGIMEN_FISCAL_EMISOR: datos_emisor_api.REGIMEN_FISCAL_EMISOR || info_emisor.REGIMEN_FISCAL_EMISOR || "",
                    CLAVE_REGIMEN_FISCAL_EMISOR: datos_emisor_api.CLAVE_REGIMEN_FISCAL_EMISOR || info_emisor.CLAVE_REGIMEN_FISCAL_EMISOR || "",
                    CODIGO_POSTAL_EMISOR: datos_emisor_api.CODIGO_POSTAL_EMISOR || info_emisor.CODIGO_POSTAL_EMISOR || info_emisor.CLAVE_CODIGO_POSTAL || "",
                    VIALIDAD_EMISOR: datos_emisor_api.VIALIDAD_EMISOR || info_emisor.VIALIDAD_EMISOR || "",
                    TIPO_VIALIDAD_EMISOR: datos_emisor_api.TIPO_VIALIDAD_EMISOR || info_emisor.TIPO_VIALIDAD_EMISOR || "",
                    NO_EXTERIOR_EMISOR: datos_emisor_api.NO_EXTERIOR_EMISOR || info_emisor.NO_EXTERIOR_EMISOR || "",
                    NO_INTERIOR_EMISOR: datos_emisor_api.NO_INTERIOR_EMISOR || info_emisor.NO_INTERIOR_EMISOR || "",
                    ENTRE_CALLES_EMISOR: datos_emisor_api.ENTRE_CALLES_EMISOR || info_emisor.ENTRE_CALLES_EMISOR || "",
                    NOMBRE_RECEPTOR: datos_cliente.RAZON_SOCIAL_CLIENTE || appFactura.razon_social || "",
                    RAZON_SOCIAL_RECEPTOR: datos_cliente.RAZON_SOCIAL_CLIENTE || appFactura.razon_social || "",
                    RFC_RECEPTOR: datos_cliente.RFC_RECEPTOR || appFactura.rfc || "",
                    CODIGO_POSTAL_RECEPTOR: appFactura.codigo_postal || "",
                    REGIMEN_FISCAL_RECEPTOR: appFactura.regimen_fiscal.find(r => r.CLAVE === appFactura.regimen_fiscal_elegido)?.DESCRIPCION || "",
                    CLAVE_REGIMEN_FISCAL_RECEPTOR: appFactura.regimen_fiscal_elegido || "",
                    USO_CFDI_RECEPTOR: appFactura.uso_cfdi.find(u => u.CLAVE === appFactura.uso_cfdi_elegido)?.DESCRIPCION || "",
                    CLAVE_USO_CFDI_RECEPTOR: appFactura.uso_cfdi_elegido || "",
                    DIRECCION_RECEPTOR: datos_cliente.DIRECCION_RECEPTOR || (appFactura.direccion_calle || "") + " " + (appFactura.direccion_numero_exterior || "") + " " + (appFactura.direccion_colonia || "") + " " + (appFactura.direccion_municipio || "") + " " + (appFactura.direccion_estado || ""),
                    VIALIDAD_RECEPTOR: appFactura.direccion_calle || "",
                    TIPO_VIALIDAD_RECEPTOR: "",
                    NO_EXTERIOR_RECEPTOR: appFactura.direccion_numero_exterior || "",
                    NO_INTERIOR_RECEPTOR: appFactura.direccion_numero_interior || "",
                    COLONIA_RECEPTOR: appFactura.direccion_colonia || "",
                    MUNICIPIO_RECEPTOR: appFactura.direccion_municipio || "",
                    ESTADO_RECEPTOR: appFactura.direccion_estado || "",
                    EXPORTACION: "No aplica",
                    EFECTO_COMPROBANTE: "Ingreso",
                    METODO_PAGO: appFactura.descripcion_metodo_pago || "",
                    TIPO_PAGO: appFactura.descripcion_forma_pago || "",
                    CLAVE_MONEDA: appFactura.moneda || "MXN",
                    DESCRIPCION_MONEDA: appFactura.descripcion_moneda || "Peso Mexicano",
                    FOLIO_FISCAL: this.timbres.uuid,
                    NO_SERIE_CSD: this.timbres.certificado_csd_emisor || this.timbres.certificado_sat,
                    CODIGO_POSTAL_FECHA_HORA_EMISION: this.timbres.lugarexpedicion + " " + this.timbres.fecha_expedicion
                };
                
                return true;
            }
            catch(error)
            {
                return false;
            }
        },
        
        //=== Método para extraer RFC del proveedor certificador del XML ===
        extraer_rfc_proveedor_del_xml: function(xml_string)
        {
            try
            {
                let xml_content = xml_string;
                
                if(!xml_content.startsWith('<?xml'))
                {
                    xml_content = atob(xml_content);
                }
                
                const parser = new DOMParser();
                const xml_doc = parser.parseFromString(xml_content, 'text/xml');
                
                const timbre_fiscal = xml_doc.getElementsByTagNameNS('http://www.sat.gob.mx/TimbreFiscalDigital', 'TimbreFiscalDigital')[0];
                
                if(timbre_fiscal)
                {
                    const rfc_proveedor = timbre_fiscal.getAttribute('RfcProvCertif');
                    return rfc_proveedor || null;
                }
                
                return null;
            }
            catch(error)
            {
                return null;
            }
        },
        
        //Descargar XML de la factura
        descargar_xml: async function()
        {
            if(!this.timbres.xml)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos XML para descargar",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            const xml_decodificado = atob(this.timbres.xml);
            const blob = new Blob([xml_decodificado], {type: 'application/xml'});
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(blob);
            enlace.download = this.timbres.uuid + '.xml';
            
            document.body.appendChild(enlace);
            enlace.click();
            document.body.removeChild(enlace);
            
            Swal.fire({
                title: "Descarga completada",
                html: "El archivo XML se descargó correctamente",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },
        
        //Descargar PDF de la factura con los datos completos
        descargar_pdf: async function()
        {
            if(!this.timbres.uuid)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos de factura para descargar PDF",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            const cargado = await this.cargar_datos_completos_factura(this.id_pedido || appFactura.pedido);
            
            if(!cargado)
            {
                Swal.fire({
                    title: "Error",
                    html: "No se pudieron cargar los datos necesarios para generar el PDF",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...this.informacion_fiscal};
            
            let rfc_proveedor = null;
            if(this.timbres.xml)
            {
                rfc_proveedor = this.extraer_rfc_proveedor_del_xml(this.timbres.xml);
            }
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello_digital_cfdi.slice(-8);
            
            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||1.1|" + this.timbres.uuid + "|" + this.timbres.fecha_expedicion + "|" + this.timbres.rfc_emisor + "||" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres.uuid;
            informacion_fiscal_temp["FECHA_EXPEDICION"] = this.timbres.fecha_expedicion || "";
            informacion_fiscal_temp["LUGAR_EXPEDICION"] = this.timbres.lugarexpedicion || "";
            informacion_fiscal_temp["ID_PEDIDO"] = this.id_pedido || appFactura.pedido || "";
            const pedido_para_folio = this.id_pedido || appFactura.pedido || "";
            informacion_fiscal_temp["FOLIO_FACTURA"] = this.timbres.folio_factura || (pedido_para_folio ? "FP-" + pedido_para_folio : "");
            informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] = this.timbres.razon_social_emisor || informacion_fiscal_temp["RAZON_SOCIAL_EMISOR"] || "";
            informacion_fiscal_temp["RFC_EMISOR"] = this.timbres.rfc_emisor || informacion_fiscal_temp["RFC_EMISOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] = this.timbres.regimen_fiscal_emisor || informacion_fiscal_temp["REGIMEN_FISCAL_EMISOR"] || "";
            informacion_fiscal_temp["VIALIDAD_EMISOR"] = this.timbres.vialidad_emisor || informacion_fiscal_temp["VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] = this.timbres.tipo_vialidad_emisor || informacion_fiscal_temp["TIPO_VIALIDAD_EMISOR"] || "";
            informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] = this.timbres.no_exterior_emisor || informacion_fiscal_temp["NO_EXTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["NO_INTERIOR_EMISOR"] = this.timbres.no_interior_emisor || informacion_fiscal_temp["NO_INTERIOR_EMISOR"] || "";
            informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] = this.timbres.entre_calles_emisor || informacion_fiscal_temp["ENTRE_CALLES_EMISOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] = this.timbres.codigo_postal_emisor || informacion_fiscal_temp["CODIGO_POSTAL_EMISOR"] || informacion_fiscal_temp["CLAVE_CODIGO_POSTAL"] || "";
            informacion_fiscal_temp["RAZON_SOCIAL_RECEPTOR"] = this.timbres.razon_social_cliente || informacion_fiscal_temp["RAZON_SOCIAL_RECEPTOR"] || informacion_fiscal_temp["NOMBRE_RECEPTOR"] || "";
            informacion_fiscal_temp["RFC_RECEPTOR"] = this.timbres.rfc_receptor || informacion_fiscal_temp["RFC_RECEPTOR"] || "";
            informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] = this.timbres.codigo_postal_receptor || informacion_fiscal_temp["CODIGO_POSTAL_RECEPTOR"] || "";
            informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] = this.timbres.regimen_fiscal_receptor || informacion_fiscal_temp["REGIMEN_FISCAL_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] = this.timbres.clave_regimen_fiscal_receptor || informacion_fiscal_temp["CLAVE_REGIMEN_FISCAL_RECEPTOR"] || appFactura.regimen_fiscal_elegido || "";
            informacion_fiscal_temp["USO_CFDI_RECEPTOR"] = this.timbres.uso_cfdi_receptor || informacion_fiscal_temp["USO_CFDI_RECEPTOR"] || "";
            informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] = this.timbres.clave_uso_cfdi || informacion_fiscal_temp["CLAVE_USO_CFDI_RECEPTOR"] || appFactura.uso_cfdi_elegido || "";
            informacion_fiscal_temp["DIRECCION_RECEPTOR"] = this.timbres.direccion_receptor || informacion_fiscal_temp["DIRECCION_RECEPTOR"] || "";
            informacion_fiscal_temp["VIALIDAD_RECEPTOR"] = this.timbres.vialidad_receptor || informacion_fiscal_temp["VIALIDAD_RECEPTOR"] || appFactura.direccion_calle || "";
            informacion_fiscal_temp["TIPO_VIALIDAD_RECEPTOR"] = this.timbres.tipo_vialidad_receptor || informacion_fiscal_temp["TIPO_VIALIDAD_RECEPTOR"] || "";
            informacion_fiscal_temp["NO_EXTERIOR_RECEPTOR"] = this.timbres.no_exterior_receptor || informacion_fiscal_temp["NO_EXTERIOR_RECEPTOR"] || appFactura.direccion_numero_exterior || "";
            informacion_fiscal_temp["NO_INTERIOR_RECEPTOR"] = this.timbres.no_interior_receptor || informacion_fiscal_temp["NO_INTERIOR_RECEPTOR"] || appFactura.direccion_numero_interior || "";
            informacion_fiscal_temp["COLONIA_RECEPTOR"] = this.timbres.colonia_receptor || informacion_fiscal_temp["COLONIA_RECEPTOR"] || appFactura.direccion_colonia || "";
            informacion_fiscal_temp["MUNICIPIO_RECEPTOR"] = this.timbres.municipio_receptor || informacion_fiscal_temp["MUNICIPIO_RECEPTOR"] || appFactura.direccion_municipio || "";
            informacion_fiscal_temp["ESTADO_RECEPTOR"] = this.timbres.estado_receptor || informacion_fiscal_temp["ESTADO_RECEPTOR"] || appFactura.direccion_estado || "";
            informacion_fiscal_temp["TIPO_COMPROBANTE_RECEPTOR"] = (this.timbres.clave_tipo_comprobante || "I") + " - " + (this.timbres.tipo_comprobante || "Ingreso");
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_expedicion;
            informacion_fiscal_temp["NO_SERIE_CSD"] = this.timbres.certificado_csd_emisor || this.timbres.certificado_sat;
            
            sellos_certificacion_temp["UUID"] = this.timbres.uuid;
            sellos_certificacion_temp["SELLO_DIGITAL_CFDI"] = this.timbres.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_DIGITAL_SAT"] = this.timbres.sello_digital_sat;
            sellos_certificacion_temp["CERTIFICADO_CSD_EMISOR"] = this.timbres.certificado_csd_emisor || this.timbres.certificado_sat;
            sellos_certificacion_temp["CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            sellos_certificacion_temp["RFC_PROVEEDOR"] = rfc_proveedor || this.timbres.rfc_proveedor || this.timbres.rfc_emisor;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_expedicion;
            
            let doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal_temp,
                this.informacion_concepto,
                sellos_certificacion_temp,
                codigo_qr_data
            );
            
            const pdf_document = pdfMake.createPdf(doc_definition);
            pdf_document.download(this.timbres.uuid + '.pdf');
            
            Swal.fire({
                title: "Descarga completada",
                html: "El archivo PDF se descargó correctamente",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },
        
        //Descargar ZIP con PDF y XML de la factura con los datos completos
        descargar_zip: async function()
        {
            if(!this.timbres.uuid || !this.timbres.xml)
            {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos completos para descargar el archivo ZIP",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            const cargado = await this.cargar_datos_completos_factura(this.id_pedido || appFactura.pedido);
            
            if(!cargado)
            {
                Swal.fire({
                    title: "Error",
                    html: "No se pudieron cargar los datos necesarios para generar el ZIP",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...this.informacion_fiscal};
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello_digital_cfdi.slice(-8);
            
            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||1.1|" + this.timbres.uuid + "|" + this.timbres.fecha_expedicion + "|" + this.timbres.rfc_emisor + "||" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            informacion_fiscal_temp["NO_SERIE_CSD"] = this.timbres.certificado_csd_emisor || this.timbres.certificado_sat;
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres.uuid;
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_expedicion;
            
            sellos_certificacion_temp["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_SAT"] = this.timbres.sello_digital_sat;
            sellos_certificacion_temp["RFC_PROVEEDOR"] = this.timbres.rfc_emisor;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_expedicion;
            
            const zip_file = new JSZip();
            
            let doc_definition = global_crear_factura_electronica_maurten(
                this.logo_empresa,
                this.nombre_empresa,
                informacion_fiscal_temp,
                this.informacion_concepto,
                sellos_certificacion_temp,
                codigo_qr_data
            );
            
            const pdf_document = pdfMake.createPdf(doc_definition);
            const pdf_blob = await new Promise((resolve) => {
                pdf_document.getBlob((blob) => resolve(blob));
            });
            
            const xml_decodificado = atob(this.timbres.xml);
            
            zip_file.file(this.timbres.uuid + '.pdf', pdf_blob);
            zip_file.file(this.timbres.uuid + '.xml', xml_decodificado);
            
            const zip_blob = await zip_file.generateAsync({type: "blob"});
            let url = window.URL.createObjectURL(zip_blob);
            let a = document.createElement('a');
            a.href = url;
            a.download = this.timbres.uuid + '_UUID.zip';
            document.body.appendChild(a);
            
            Swal.fire({
                title: "Descarga completada",
                html: "Descargando archivo ZIP con PDF y XML",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
            
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
    }
});