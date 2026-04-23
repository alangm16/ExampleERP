// ✅ Headers de autenticación para APIs públicas
axios.defaults.headers.common['token'] = global_token;

// =========================================
// === APLICACIÓN PRINCIPAL (FORMULARIO) ===
// =========================================
let app = new Vue({
    el: '#vue-container',
    data: {
        // === CONTROL DE PASOS ===
        pasoActual: 1,
        
        // === ESTADOS DE CONFIRMACIÓN POR PASO ===
        estadosPasos: {
            paso1: {
                estado: 'no_iniciado', // 'no_iniciado', 'en_progreso', 'confirmado'
                datos: {},
                confirmado: false,
                timestamp: null
            },
            paso2: {
                estado: 'no_iniciado',
                datos: {},
                confirmado: false,
                timestamp: null
            },
            paso3: {
                estado: 'no_iniciado',
                datos: {},
                confirmado: false,
                timestamp: null
            }
        },
        
        // === ESTADO DE LA APLICACIÓN ===
        loading: false,
        loadingTicket: false,
        procesandoFactura: false,
        formaPagoBloqueada: false,
        exportacionBloqueada: false,
        efectoComprobanteBloqueado: true,
        monedaBloqueada: true,
        metodoPagoBloqueado: true,
        ticketCargado: false,
        status_cliente: false,
        clienteEncontrado: false,
        idClienteExistente: null,
        buscandoCliente: false,
        datosClienteOriginal: null,
        validacionRfcEnProgreso: false,
        ultimoBusquedaRfc: '',
        tiempoEsperaBusqueda: null,
        nombreClienteBloqueado: false,
        rfcClienteBloqueado: false,
        ticketTieneClienteAsociado: false,
        clienteValidado: false,
        validandoCliente: false,
        rfcVerificado: false,
        clienteExisteEnBD: false,
        mostrarFormularioCompleto: false,
        rfcBloqueadoPorVerificacion: false,
        clientesMultiples: [],
        mostrarSelectorClientes: false,
        clienteSeleccionado: null,
       
        formData: {
            ticket: '',
            fecha: '',
            uso_cfdi: '',
            regimen_fiscal: '',
            exportacion: '01',
            efecto_comprobante: 'I',
            moneda: 'MXN',
            forma_pago: '01',
            metodo_pago: 'PUE'
        },
        
        // === DATOS DEL TICKET Y CLIENTE ===
        datosTicket: null,
        datosCliente: {
            nombre: '',
            rfc: '',
            codigo_postal: '',
            correo: '',
            telefono: ''
        },
        
        // === LISTAS DE CATÁLOGOS SAT ===
        lista_uso_cfdi: [],
        lista_regimen_fiscal: [],
        lista_exportacion: [],
        lista_comprobante: [],
        lista_monedas: [],
        lista_forma_pago: [],
        lista_metodo_pago: [],
        lista_tipo_pago: [],
        info_emisor: {}
    },

    mounted: async function() {
        this.formData.efecto_comprobante = 'I';
        this.formData.moneda = 'MXN';
        this.formData.metodo_pago = 'PUE';
        this.formData.forma_pago = '01';
        this.formData.exportacion = '01';
        await this.cargarCatalogos();
    },

    methods: {
        // === SCROLL AUTOMÁTICO ===
        scrollToTop: function() {
            this.$nextTick(() => {
                // Buscar el elemento del título
                const element = document.getElementById('titulo-facturar');
                if (element) {
                    // Obtener la posición del elemento
                    const rect = element.getBoundingClientRect();
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    const elementPosition = rect.top + scrollTop;
                    
                    // Calcular posición final (200px por encima del título)
                    const offsetPosition = elementPosition - 100;
                    
                    window.scrollTo({
                        top: Math.max(0, offsetPosition), // Asegurar que no sea negativo
                        behavior: 'smooth'
                    });
                } else {
                    // Fallback: scroll a una posición fija si no encuentra el elemento
                    window.scrollTo({
                        top: 300, // Posición fija por debajo de la imagen
                        behavior: 'smooth'
                    });
                }
            });
        },

        // === NAVEGACIÓN ENTRE PASOS ===
        avanzarPaso2: function() {
            if (!this.estadosPasos.paso1.confirmado) {
                Swal.fire({
                    title: "Paso no confirmado",
                    html: "Debe confirmar la validación del ticket antes de continuar.",
                    icon: 'warning',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            this.pasoActual = 2;
            this.resetearPaso2Completo();
            this.precargarDatosCompletos();
            this.scrollToTop();
        },

        avanzarPaso3: function() {
            if (!this.estadosPasos.paso2.confirmado) {
                Swal.fire({
                    title: "Paso no confirmado",
                    html: "Debe confirmar los datos del cliente antes de continuar.",
                    icon: 'warning',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            this.pasoActual = 3;
            this.scrollToTop();
        },

        retrocederPaso1: function() {
            this.pasoActual = 1;
            this.scrollToTop();
        },

        retrocederPaso2: function() {
            this.pasoActual = 2;
            // Restaurar datos del cliente si ya estaban confirmados
            if (this.estadosPasos.paso2.confirmado && this.estadosPasos.paso2.datos.datosCliente) {
                this.datosCliente = {...this.estadosPasos.paso2.datos.datosCliente};
                this.formData.regimen_fiscal = this.estadosPasos.paso2.datos.formData.regimen_fiscal;
                this.formData.uso_cfdi = this.estadosPasos.paso2.datos.formData.uso_cfdi;
                this.idClienteExistente = this.estadosPasos.paso2.datos.idClienteExistente;
            }
            this.scrollToTop();
        },

        // === MÉTODOS DE CONFIRMACIÓN POR PASO ===

        modificarPaso1: function() {
            Swal.fire({
                title: "Modificar",
                html: "¿Está seguro que desea modificar la validación del ticket? Esto invalidará la confirmación actual.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Sí, modificar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.estadosPasos.paso1.estado = 'en_progreso';
                    this.estadosPasos.paso1.confirmado = false;
                    this.estadosPasos.paso1.datos = {};
                    this.estadosPasos.paso1.timestamp = null;
                    
                    // Resetear datos del ticket (NO tocar datos del cliente)
                    this.ticketCargado = false;
                    this.datosTicket = null;
                    
                    Swal.fire({
                        title: "Editar ticket",
                        html: "Puede modificar los datos del ticket. Recuerde validar nuevamente.",
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                }
            });
        },


        modificarPaso2: function() {
            Swal.fire({
                title: "Editar cliente",
                html: "¿Está seguro que desea modificar los datos del cliente? Esto invalidará la confirmación actual.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Sí, editar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.estadosPasos.paso2.estado = 'en_progreso';
                    this.estadosPasos.paso2.confirmado = false;
                    this.estadosPasos.paso2.datos = {};
                    this.estadosPasos.paso2.timestamp = null;
                    
                    // Resetear validación del cliente
                    this.clienteValidado = false;
                    this.idClienteExistente = null;
                    this.clienteExisteEnBD = false;
                    this.clientesMultiples = [];
                    this.mostrarSelectorClientes = false;
                    this.clienteSeleccionado = null;
                    this.clienteEncontrado = false;
                    
                    // Si hay cliente asociado al ticket, mantener el formulario visible
                    if (this.ticketTieneClienteAsociado) {
                        this.mostrarFormularioCompleto = true;
                        this.rfcBloqueadoPorVerificacion = true;
                        this.rfcVerificado = true;
                    } else {
                        this.mostrarFormularioCompleto = false;
                        this.rfcBloqueadoPorVerificacion = false;
                        this.rfcVerificado = false;
                    }
                    
                    Swal.fire({
                        title: "Modo edición activado",
                        html: "Puede modificar los datos del cliente. Recuerde validar nuevamente.",
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                }
            });
        },

        // === MÉTODOS DE RESETEO ===
        resetearPaso1: function() {
            this.ticketCargado = false;
            this.datosTicket = null;
            this.clienteValidado = false;
            this.loadingTicket = false;
            this.validandoCliente = false;
        },

        resetearPaso2: function() {
            this.clienteValidado = false;
            this.validandoCliente = false;
            // Mantener los datos del cliente pero marcar como no validado
        },

        resetearPaso2Completo: function() {
            this.rfcVerificado = false;
            this.clienteExisteEnBD = false;
            this.mostrarFormularioCompleto = false;
            this.rfcBloqueadoPorVerificacion = false;
            this.clientesMultiples = [];
            this.mostrarSelectorClientes = false;
            this.clienteSeleccionado = null;
            this.clienteValidado = false;
            this.validandoCliente = false;
            this.clienteEncontrado = false;
            this.idClienteExistente = null;
            this.buscandoCliente = false;
            this.ultimoBusquedaRfc = '';
            
            if (!this.estadosPasos.paso2.confirmado) {
                this.datosCliente = {
                    nombre: '',
                    rfc: '',
                    codigo_postal: '',
                    correo: '',
                    telefono: ''
                };
                this.formData.uso_cfdi = '';
                this.formData.regimen_fiscal = '';
            }
        },

        regresarAlSelectorClientes: function() {
            if (this.clientesMultiples.length > 1) {
                this.mostrarSelectorClientes = true;
                this.mostrarFormularioCompleto = false;
                this.clienteExisteEnBD = false;
                this.rfcVerificado = true;
                this.rfcBloqueadoPorVerificacion = false;
                this.clienteSeleccionado = null;
                this.clienteValidado = false;
                this.idClienteExistente = null;
                this.clienteEncontrado = false;
                
                this.datosCliente.nombre = '';
                this.datosCliente.correo = '';
                this.datosCliente.codigo_postal = '';
                this.datosCliente.telefono = '';
                this.formData.regimen_fiscal = '';
                this.formData.uso_cfdi = '';
            }
        },

        reiniciarPaso2: function() {
            Swal.fire({
                title: "Nuevo cliente",
                html: "¿Está seguro que desea limpiar los datos del cliente? Se perderán todos los datos ingresados.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Sí, limpiar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.resetearPaso2Completo();
                    this.estadosPasos.paso2.estado = 'no_iniciado';
                    this.estadosPasos.paso2.confirmado = false;
                    this.estadosPasos.paso2.datos = {};
                    this.estadosPasos.paso2.timestamp = null;
                    
                    if (this.datosTicket && this.datosTicket.CLIENTE) {
                        this.prellenarDatosCliente();
                    }
                    
                    Swal.fire({
                        title: "Datos limpiados",
                        html: "Los datos del cliente han sido limpiados. Puede comenzar de nuevo.",
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                }
            });
        },


        // === CARGA INICIAL DE CATÁLOGOS ===
        cargarCatalogos: async function() {
            await this.get_datos_emisor();
            await this.get_all_uso_cfdi();
            await this.get_all_regimen_fiscal();
            await this.get_all_exportacion();
            await this.get_all_comprobante();
            await this.get_all_monedas();
            await this.get_all_forma_pago();
            await this.get_all_metodo_pago();
        },

        // === FUNCIONES DE CATÁLOGOS SAT ===
        get_datos_emisor: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/fiscal/emisor/`);
            this.info_emisor = (response.data.response === "success") ? response.data.data || {} : {};
        },

        get_all_uso_cfdi: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/factura/catalogo/uso_cfdi/`);
            this.lista_uso_cfdi = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_all_regimen_fiscal: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/factura/catalogo/regimen_fiscal/`);
            this.lista_regimen_fiscal = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_all_exportacion: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/get_catalogo_exportacion/`);
            this.lista_exportacion = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_all_comprobante: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/get_tipos_comprobante/`);
            this.lista_comprobante = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_all_monedas: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/factura/catalogo/moneda/`);
            this.lista_monedas = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_all_forma_pago: async function() 
        {
            const response = await axios.get(`${global_apiserver}/public/facturacion/get_forma_pago/`);
            
            if(response.data.response == "success") {
                this.lista_forma_pago = response.data.data || [];
            }
        },

        get_all_metodo_pago: async function() {
            const response = await axios.get(`${global_apiserver}/public/facturacion/get_catalogo_metodo_pago/`);
            this.lista_metodo_pago = (response.data.response === "success") ? response.data.data || [] : [];
        },

        get_cfdi_by_regimen: async function(regimen_fiscal) {
            if (!regimen_fiscal) {
                await this.get_all_uso_cfdi();
                return;
            }
            const response = await axios.get(`${global_apiserver}/public/facturacion/get_cfdi_by_regimen/?regimen_fiscal=${regimen_fiscal}`);
            this.lista_uso_cfdi = (response.data.response === "success") ? response.data.data || [] : [];
        },

        
        // === MÉTODOS DEL PASO 2: GESTIÓN DE CLIENTE ===
        verificarRfcCliente: async function() {
            if (!this.datosCliente.rfc || this.datosCliente.rfc.trim() === '') {
                Swal.fire({
                    title: "RFC requerido",
                    html: "Por favor ingrese un RFC para verificar",
                    icon: 'warning',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            const rfc = this.datosCliente.rfc.trim().toUpperCase();
            this.buscandoCliente = true;
            this.rfcVerificado = false;
            this.clienteExisteEnBD = false;
            this.mostrarFormularioCompleto = false;

            try {
                const response = await axios.get(`${global_apiserver}/public/facturacion/buscar_cliente_por_rfc/?rfc=${rfc}`);
                
                if (response.data.response === "success") {
                    if (response.data.multiple && Array.isArray(response.data.data) && response.data.data.length > 1) {
                        this.clientesMultiples = response.data.data;
                        this.mostrarSelectorClientes = true;
                        this.buscandoCliente = false;
                        
                        Swal.fire({
                            title: "Múltiples clientes encontrados",
                            html: `
                                <div class="text-center">
                                    <i class="fas fa-users text-warning" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <br><strong>Se encontraron ${response.data.data.length} clientes con el mismo RFC</strong>
                                    <br><small class="text-muted">Seleccione el cliente correcto en el selector que aparecerá a continuación</small>
                                </div>
                            `,
                            icon: 'warning',
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                        return;
                    }
                    
                    if (response.data.data && response.data.data.ID_CLIENTE) {
                        const cliente = response.data.data;
                        
                        this.datosCliente.nombre = cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || '';
                        this.datosCliente.correo = cliente.CORREO || cliente.EMAIL || '';
                        this.datosCliente.codigo_postal = cliente.CODIGO_POSTAL_RECEPTOR || cliente.CODIGO_POSTAL || '';
                        this.datosCliente.telefono = cliente.TELEFONO || cliente.TELEFONO_1 || '';
                        
                        if (cliente.CLAVE_REGIMEN_FISCAL) {
                            this.formData.regimen_fiscal = cliente.CLAVE_REGIMEN_FISCAL;
                            await this.get_cfdi_by_regimen(cliente.CLAVE_REGIMEN_FISCAL);
                        }
                        if (cliente.CLAVE_USO_CFDI) {
                            this.formData.uso_cfdi = cliente.CLAVE_USO_CFDI;
                        }

                        this.idClienteExistente = cliente.ID_CLIENTE;
                        this.clienteEncontrado = true;
                        this.clienteExisteEnBD = true;
                        this.rfcVerificado = true;
                        this.mostrarFormularioCompleto = true;
                        this.rfcBloqueadoPorVerificacion = true;

                        Swal.fire({
                            title: "Cliente encontrado",
                            html: `
                                <div class="text-center">
                                    <i class="fas fa-user-check text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <br><strong>${cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || ''}</strong>
                                    <br><small class="text-muted">Los datos se han precargado automáticamente. Puede editarlos si es necesario.</small>
                                </div>
                            `,
                            icon: 'success',
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    } else {
                        this.clienteExisteEnBD = false;
                        this.rfcVerificado = true;
                        this.mostrarFormularioCompleto = true;
                        this.rfcBloqueadoPorVerificacion = false;
                        this.idClienteExistente = null;
                        this.clienteEncontrado = false;

                        Swal.fire({
                            title: "Cliente no encontrado",
                            html: `
                                <div class="text-center">
                                    <i class="fas fa-info-circle text-info" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <br><strong>El cliente será registrado para posteriores facturas</strong>
                                    <br><small class="text-muted">Complete los datos fiscales a continuación</small>
                                </div>
                            `,
                            icon: 'info',
                            timer: 4000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    }
                } else {
                    this.clienteExisteEnBD = false;
                    this.rfcVerificado = false;
                    this.mostrarFormularioCompleto = false;
                    this.idClienteExistente = null;
                    this.clienteEncontrado = false;
                    
                    Swal.fire({
                        title: "Error",
                        html: response.data.message || "Error al buscar el cliente",
                        icon: 'error',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                }
            } catch (error) {
                this.clienteEncontrado = false;
                this.idClienteExistente = null;
                this.rfcVerificado = false;
                this.clienteExisteEnBD = false;
                this.mostrarFormularioCompleto = false;
                
                Swal.fire({
                    title: "Error",
                    html: "No se pudo verificar el RFC. Intente nuevamente.",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            } finally {
                this.buscandoCliente = false;
            }
        },

        seleccionarClienteMultiple: async function(cliente) {
            if (!cliente) {
                Swal.fire({
                    title: "Error",
                    html: "Debe seleccionar un cliente de la lista",
                    icon: 'warning',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            this.datosCliente.nombre = cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || '';
            this.datosCliente.correo = cliente.CORREO || cliente.EMAIL || '';
            this.datosCliente.codigo_postal = cliente.CODIGO_POSTAL_RECEPTOR || cliente.CODIGO_POSTAL || '';
            this.datosCliente.telefono = cliente.TELEFONO || cliente.TELEFONO_1 || '';
            
            if (cliente.CLAVE_REGIMEN_FISCAL) {
                this.formData.regimen_fiscal = cliente.CLAVE_REGIMEN_FISCAL;
                await this.get_cfdi_by_regimen(cliente.CLAVE_REGIMEN_FISCAL);
            }
            if (cliente.CLAVE_USO_CFDI) {
                this.formData.uso_cfdi = cliente.CLAVE_USO_CFDI;
            }

            this.idClienteExistente = cliente.ID_CLIENTE;
            this.clienteEncontrado = true;
            this.clienteExisteEnBD = true;
            this.rfcVerificado = true;
            this.mostrarFormularioCompleto = true;
            this.rfcBloqueadoPorVerificacion = true;
            this.mostrarSelectorClientes = false;
            this.clientesMultiples = [];
            this.clienteSeleccionado = null;

            Swal.fire({
                title: "Cliente seleccionado",
                html: `
                    <div class="text-center">
                        <i class="fas fa-user-check text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <br><strong>${cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || ''}</strong>
                        <br><small class="text-muted">Los datos se han precargado automáticamente. Puede editarlos si es necesario.</small>
                    </div>
                `,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },

        buscarClientePorRfc: async function() {
            if (!this.datosCliente.rfc || this.datosCliente.rfc.trim() === '') {
                return;
            }

            const rfc = this.datosCliente.rfc.trim().toUpperCase();
            
            if (rfc === this.ultimoBusquedaRfc) {
                return;
            }

            this.ultimoBusquedaRfc = rfc;
            this.buscandoCliente = true;

            try {
                const response = await axios.get(`${global_apiserver}/public/facturacion/buscar_cliente_por_rfc/?rfc=${rfc}`);
                
                if (response.data.response === "success" && response.data.data) {
                    const cliente = response.data.data;
                    
                    this.datosCliente.nombre = cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || this.datosCliente.nombre;
                    this.datosCliente.correo = cliente.CORREO || cliente.EMAIL || this.datosCliente.correo;
                    this.datosCliente.codigo_postal = cliente.CODIGO_POSTAL_RECEPTOR || cliente.CODIGO_POSTAL || this.datosCliente.codigo_postal;
                    this.datosCliente.telefono = cliente.TELEFONO || cliente.TELEFONO_1 || this.datosCliente.telefono;
                    
                    if (cliente.CLAVE_REGIMEN_FISCAL) {
                        this.formData.regimen_fiscal = cliente.CLAVE_REGIMEN_FISCAL;
                        await this.get_cfdi_by_regimen(cliente.CLAVE_REGIMEN_FISCAL);
                    }
                    if (cliente.CLAVE_USO_CFDI) {
                        this.formData.uso_cfdi = cliente.CLAVE_USO_CFDI;
                    }

                    this.idClienteExistente = cliente.ID_CLIENTE;
                    this.clienteEncontrado = true;

                    Swal.fire({
                        title: "Cliente encontrado",
                        html: `
                            <div class="text-center">
                                <i class="fas fa-user-check text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <br><strong>${cliente.NOMBRE_RECEPTOR || cliente.NOMBRE || ''}</strong>
                                <br><small class="text-muted">Los datos se han precargado automáticamente</small>
                            </div>
                        `,
                        icon: 'success',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        toast: true,
                        position: 'top-end'
                    });
                }
            } catch (error) {
                this.clienteEncontrado = false;
                this.idClienteExistente = null;
            } finally {
                this.buscandoCliente = false;
            }
        },

        validarClienteExistente: async function() {
            if (!this.ticketTieneClienteAsociado) {
                return;
            }

            this.validandoCliente = true;

            try {
                const resultado = await this.buscarYValidarCliente();
                this.clienteValidado = true;
                this.idClienteExistente = resultado.id;
            } catch (error) {
                Swal.fire({
                    title: "Error",
                    html: "No se pudo validar el cliente: " + error.message,
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
            } finally {
                this.validandoCliente = false;
            }
        },

        validarYRegistrarCliente: async function() {
            if (!this.rfcVerificado && !this.ticketTieneClienteAsociado) {
                Swal.fire({
                    title: "RFC no verificado",
                    html: "Debe verificar el RFC antes de validar el cliente",
                    icon: 'warning',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            if (!this.datosCliente.rfc || this.datosCliente.rfc.trim() === '') {
                Swal.fire({
                    title: "RFC requerido",
                    html: "Debe ingresar un RFC para continuar",
                    icon: 'warning',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            this.validandoCliente = true;

            try {
                const resultado = await this.buscarYValidarCliente();
                this.clienteValidado = true;
                this.idClienteExistente = resultado.id;
                
                let mensajeAccion = '';
                if (this.clienteExisteEnBD && resultado.accion === 'CLIENTE_ENCONTRADO') {
                    mensajeAccion = 'Cliente actualizado correctamente';
                } else if (resultado.accion === 'CLIENTE_CREADO') {
                    mensajeAccion = 'Cliente registrado correctamente';
                } else {
                    mensajeAccion = 'Cliente validado correctamente';
                }
                
                // Confirmar automáticamente el paso 2
                this.estadosPasos.paso2.estado = 'confirmado';
                this.estadosPasos.paso2.confirmado = true;
                this.estadosPasos.paso2.datos = {
                    datosCliente: {...this.datosCliente},
                    formData: {...this.formData},
                    idClienteExistente: this.idClienteExistente
                };
                this.estadosPasos.paso2.timestamp = new Date();
                
                Swal.fire({
                    title: "Cliente validado y confirmado",
                    html: mensajeAccion + ". Los datos han sido guardados correctamente.",
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                
            } catch (error) {
                Swal.fire({
                    title: "Error",
                    html: "No se pudo validar o registrar el cliente: " + error.message,
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
            } finally {
                this.validandoCliente = false;
            }
        },

        // === FUNCIONES AUXILIARES ===
        obtenerDescripcionRegimen: function(clave) {
            const regimen = this.lista_regimen_fiscal.find(r => r.CLAVE === clave);
            return regimen ? regimen.DESCRIPCION : 'No seleccionado';
        },

        obtenerDescripcionUsoCfdi: function(clave) {
            const cfdi = this.lista_uso_cfdi.find(c => c.CLAVE === clave);
            return cfdi ? cfdi.DESCRIPCION : 'No seleccionado';
        },

        obtenerDescripcionFormaPago: function(clave) {
            const formaPago = this.lista_forma_pago.find(f => f.CLAVE === clave);
            return formaPago ? formaPago.DESCRIPCION : 'Efectivo';
        },

        // === NUEVA FUNCIÓN: VALIDAR O CREAR CLIENTE ===
        buscarYValidarCliente: async function() {
            if (!this.ticketCargado) {
                throw new Error('Primero debe cargar los datos del ticket');
            }

            const datosParaAPI = {
                ID_TICKET: this.formData.ticket,
                ID_CLIENTE: this.idClienteExistente || null,
                DATOS_CLIENTE: {
                    rfc: this.datosCliente.rfc.toUpperCase(),
                    nombre: this.datosCliente.nombre,
                    razon_social: this.datosCliente.nombre,
                    email: this.datosCliente.correo,
                    telefono: this.datosCliente.telefono,
                    codigo_postal: this.datosCliente.codigo_postal,
                    regimen_fiscal: this.formData.regimen_fiscal,
                    uso_cfdi: this.formData.uso_cfdi
                }
            };

            const response = await axios.post(`${global_apiserver}/public/facturacion/validar_o_crear_cliente_facturacion/`, datosParaAPI);

            if (response.data.response === "success") {
                const clienteData = response.data.data;
                
                if (clienteData.ID_CLIENTE) {
                    this.idClienteExistente = clienteData.ID_CLIENTE;
                }
                
                if (clienteData.DATOS_FISCALES) {
                    this.datosCliente.nombre = clienteData.DATOS_FISCALES.NOMBRE_RECEPTOR || this.datosCliente.nombre;
                    this.datosCliente.rfc = clienteData.DATOS_FISCALES.RFC_RECEPTOR || this.datosCliente.rfc;
                    this.datosCliente.codigo_postal = clienteData.DATOS_FISCALES.CODIGO_POSTAL_RECEPTOR || this.datosCliente.codigo_postal;
                    this.datosCliente.correo = clienteData.DATOS_FISCALES.EMAIL || this.datosCliente.correo;
                    this.datosCliente.telefono = clienteData.DATOS_FISCALES.TELEFONO_1 || this.datosCliente.telefono;
                    
                    if (clienteData.DATOS_FISCALES.CLAVE_REGIMEN_FISCAL) {
                        this.formData.regimen_fiscal = clienteData.DATOS_FISCALES.CLAVE_REGIMEN_FISCAL;
                        await this.get_cfdi_by_regimen(clienteData.DATOS_FISCALES.CLAVE_REGIMEN_FISCAL);
                    }
                    if (clienteData.DATOS_FISCALES.CLAVE_USO_CFDI) {
                        this.formData.uso_cfdi = clienteData.DATOS_FISCALES.CLAVE_USO_CFDI;
                    }
                }

                let mensajeAccion = '';
                let tipoIcono = 'success';
                
                switch (clienteData.ACCION_REALIZADA) {
                    case 'CLIENTE_DEL_TICKET':
                        mensajeAccion = 'Cliente del ticket validado';
                        break;
                    case 'CLIENTE_ENCONTRADO':
                        mensajeAccion = 'Cliente encontrado - datos actualizados con la información real de la BD';
                        tipoIcono = 'info';
                        break;
                    case 'CLIENTE_CREADO':
                        mensajeAccion = 'Cliente registrado exitosamente';
                        break;
                    default:
                        mensajeAccion = 'Cliente validado correctamente';
                }

                Swal.fire({
                    title: "Cliente validado",
                    html: `
                        <div class="text-center">
                            <i class="fas fa-user-check text-success" style="font-size: 2rem; margin-bottom: 10px;"></i>
                            <br><strong>${clienteData.DATOS_FISCALES.NOMBRE_RECEPTOR || clienteData.DATOS_FISCALES.NOMBRE || ''}</strong>
                            <br><small class="text-muted">${mensajeAccion}</small>
                        </div>
                    `,
                    icon: tipoIcono,
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end'
                });

                return {
                    existe: clienteData.ACCION_REALIZADA !== 'CLIENTE_CREADO',
                    id: clienteData.ID_CLIENTE,
                    datos: clienteData.DATOS_FISCALES,
                    accion: clienteData.ACCION_REALIZADA
                };

            } else {
                throw new Error(response.data.message || "Error al validar cliente");
            }
        },
        


        // === MANEJO DE TICKETS ===
        cargarDatosTicket: async function() {            
            this.loadingTicket = true;
            this.limpiarDatos();
            
            try {
                const response = await axios.get(`${global_apiserver}/public/facturacion/datos_ticket/?id=${this.formData.ticket}&fecha=${this.formData.fecha}`);
                this.loadingTicket = false;
                
                if (response.data.response === "success" && response.data.data) 
                {
                    this.datosTicket = response.data.data;
                    
                    // Verificar si el ticket ya fue facturado
                    if (this.datosTicket.TICKET_FACTURADO) {
                        this.ticketCargado = true;
                        
                        // Confirmar automáticamente el paso 1
                        this.estadosPasos.paso1.estado = 'confirmado';
                        this.estadosPasos.paso1.confirmado = true;
                        this.estadosPasos.paso1.datos = {
                            ticket: this.formData.ticket,
                            fecha: this.formData.fecha,
                            datosTicket: this.datosTicket,
                            facturado: true,
                            datosFactura: this.datosTicket.FACTURA
                        };
                        this.estadosPasos.paso1.timestamp = new Date();
                        
                        Swal.fire({
                            title: "Ticket ya facturado",
                            html: `
                                <div class="text-center">
                                    <i class="fas fa-file-invoice text-warning" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <br><strong>Este ticket ya fue facturado</strong>
                                    <br><small class="text-muted">Puede descargar los archivos de la factura</small>
                                </div>
                            `,
                            icon: 'info',
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            zIndex: 99999
                        });
                    } 
                    else 
                    {
                        // Ticket normal, procesar como antes
                        this.procesarDatosTicket();
                        this.ticketCargado = true;
                        
                        // Confirmar automáticamente el paso 1
                        this.estadosPasos.paso1.estado = 'confirmado';
                        this.estadosPasos.paso1.confirmado = true;
                        this.estadosPasos.paso1.datos = {
                            ticket: this.formData.ticket,
                            fecha: this.formData.fecha,
                            datosTicket: this.datosTicket
                        };
                        this.estadosPasos.paso1.timestamp = new Date();
                        
                        await this.precargarDatosCompletos();
                        Swal.fire({
                            title: "Ticket validado y confirmado",
                            html: "El ticket ha sido validado y confirmado automáticamente. Puede continuar al siguiente paso.",
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            zIndex: 99999
                        });
                    }
                } else {
                    Swal.fire({
                        title: "Advertencia",
                        html: response.data.message || "No se encontró el ticket.",
                        icon: 'error',
                        confirmButtonText: "Entendido",
                        zIndex: 99999
                    });
                }
            } catch (error) {
                this.loadingTicket = false;
                Swal.fire({
                    title: "Error",
                    html: "No se pudo conectar con el servidor. Verifica tu conexión.",
                    icon: 'error',
                    confirmButtonText: "Entendido",
                    zIndex: 99999
                });
            }
        },

        procesarDatosTicket: function() {
            if (!this.datosTicket) return;
            
            if (!this.datosTicket.PRODUCTOS || !Array.isArray(this.datosTicket.PRODUCTOS)) {
                this.datosTicket.PRODUCTOS = [];
            }
            if (!this.datosTicket.CLIENTE) {
                this.datosTicket.CLIENTE = {
                    NOMBRE: '',
                    RFC_RECEPTOR: '',
                    CORREO: '',
                    CODIGO_POSTAL_RECEPTOR: '',
                    TELEFONO: ''
                };
            }
            
            if (this.datosTicket.TICKET && this.datosTicket.TICKET.tipo_pago && !this.datosTicket.TIPO_PAGO) {
                this.datosTicket.TIPO_PAGO = this.datosTicket.TICKET.tipo_pago;
            }
            
            this.evaluarBloqueoClienteTicket();
        },

        // FUNCIÓN: EVALUAR SI DEBE BLOQUEAR CAMPOS DE CLIENTE
        evaluarBloqueoClienteTicket: function() {
            this.ticketTieneClienteAsociado = false;
            this.nombreClienteBloqueado = false;
            this.rfcClienteBloqueado = false;
            
            if (!this.datosTicket) {
                return;
            }
            
            if (!this.datosTicket.CLIENTE) {
                return;
            }
            
            const cliente = this.datosTicket.CLIENTE;
            const idCliente = cliente.ID_CLIENTE;
            
            const tieneIdClienteValido = idCliente && 
                                        idCliente !== null && 
                                        idCliente !== undefined &&
                                        idCliente !== '' &&
                                        idCliente !== 0 &&
                                        idCliente !== "0";
            
            if (tieneIdClienteValido) {
                this.ticketTieneClienteAsociado = true;
                this.nombreClienteBloqueado = true;
                this.rfcClienteBloqueado = true;
            } else {
                this.$forceUpdate();
            }
        },

        precargarDatosCompletos: async function() {
            // Solo prellenar datos del cliente si no hay datos confirmados del paso 2
            if (!this.estadosPasos.paso2.confirmado) {
                if (this.ticketTieneClienteAsociado) {
                    this.prellenarDatosCliente();
                } else {
                    this.mostrarFormularioCompleto = false;
                    this.rfcVerificado = false;
                    this.clienteExisteEnBD = false;
                    this.rfcBloqueadoPorVerificacion = false;
                }
            }
            
            this.formData.exportacion = '01';
            this.formData.efecto_comprobante = 'I';
            this.formData.moneda = 'MXN';
            this.formData.metodo_pago = 'PUE';
            
            this.exportacionBloqueada = true;
            this.efectoComprobanteBloqueado = true;
            this.monedaBloqueada = true;
            this.metodoPagoBloqueado = true;
            
            if (this.datosTicket && this.datosTicket.CLIENTE && this.datosTicket.CLIENTE.CLAVE_REGIMEN_FISCAL) {
                this.formData.regimen_fiscal = this.datosTicket.CLIENTE.CLAVE_REGIMEN_FISCAL;
                await this.get_cfdi_by_regimen(this.datosTicket.CLIENTE.CLAVE_REGIMEN_FISCAL);
            }
            if (this.datosTicket && this.datosTicket.CLIENTE && this.datosTicket.CLIENTE.CLAVE_USO_CFDI) {
                this.formData.uso_cfdi = this.datosTicket.CLIENTE.CLAVE_USO_CFDI;
            }
            
            let tipoPagoDelTicket = null;
            
            if (this.datosTicket && this.datosTicket.TIPO_PAGO) {
                tipoPagoDelTicket = this.datosTicket.TIPO_PAGO;
            } else if (this.datosTicket && this.datosTicket.TICKET && this.datosTicket.TICKET.tipo_pago) {
                tipoPagoDelTicket = this.datosTicket.TICKET.tipo_pago;
            }
            
            if (tipoPagoDelTicket) {
                const mapaConversion = {
                    "EFECTIVO": "01",
                    "TARJETA": "04", 
                    "TRANSFERENCIA": "03"
                };
                
                const claveFormaPago = mapaConversion[tipoPagoDelTicket.toUpperCase()];
                
                if (claveFormaPago) {
                    this.formData.forma_pago = claveFormaPago;
                    this.formaPagoBloqueada = true;
                } else {
                    this.formData.forma_pago = "01";
                    this.formaPagoBloqueada = false;
                }
            } else {
                this.formData.forma_pago = "01";
                this.formaPagoBloqueada = false;
            }
        },

        prellenarDatosCliente: function() {
            if (this.datosTicket && this.datosTicket.CLIENTE) {
                this.datosCliente.nombre = this.datosTicket.CLIENTE.NOMBRE_RECEPTOR || this.datosTicket.CLIENTE.NOMBRE || '';
                this.datosCliente.rfc = this.datosTicket.CLIENTE.RFC_RECEPTOR || '';
                this.datosCliente.correo = this.datosTicket.CLIENTE.CORREO || '';
                this.datosCliente.codigo_postal = this.datosTicket.CLIENTE.CODIGO_POSTAL_RECEPTOR || '';
                this.datosCliente.telefono = this.datosTicket.CLIENTE.TELEFONO || '';
                
                if (this.ticketTieneClienteAsociado) {
                    this.mostrarFormularioCompleto = true;
                    this.rfcVerificado = true;
                    this.rfcBloqueadoPorVerificacion = true;
                }
            }
        },

        limpiarDatos: function() {
            this.pasoActual = 1;
            this.datosTicket = null;
            this.ticketCargado = false;
            this.status_cliente = false;
            this.clienteValidado = false;
            this.validandoCliente = false;
            this.clienteEncontrado = false;
            this.idClienteExistente = null;
            this.buscandoCliente = false;
            this.ultimoBusquedaRfc = '';
            this.rfcVerificado = false;
            this.clienteExisteEnBD = false;
            this.mostrarFormularioCompleto = false;
            this.rfcBloqueadoPorVerificacion = false;
            this.clientesMultiples = [];
            this.mostrarSelectorClientes = false;
            this.clienteSeleccionado = null;
            
            // Resetear estados de confirmación
            this.estadosPasos.paso1.estado = 'no_iniciado';
            this.estadosPasos.paso1.confirmado = false;
            this.estadosPasos.paso1.datos = {};
            this.estadosPasos.paso1.timestamp = null;
            
            this.estadosPasos.paso2.estado = 'no_iniciado';
            this.estadosPasos.paso2.confirmado = false;
            this.estadosPasos.paso2.datos = {};
            this.estadosPasos.paso2.timestamp = null;
            
            this.estadosPasos.paso3.estado = 'no_iniciado';
            this.estadosPasos.paso3.confirmado = false;
            this.estadosPasos.paso3.datos = {};
            this.estadosPasos.paso3.timestamp = null;
            
            this.datosCliente = {
                nombre: '',
                rfc: '',
                codigo_postal: '',
                correo: '',
                telefono: ''
            };
            this.formData.uso_cfdi = '';
            this.formData.regimen_fiscal = '';
            
            this.formData.exportacion = '01';
            this.formData.efecto_comprobante = 'I';
            this.formData.moneda = 'MXN';
            this.formData.metodo_pago = 'PUE';
            this.formData.forma_pago = '01';
            
            this.formaPagoBloqueada = false;
            this.exportacionBloqueada = false;
            this.efectoComprobanteBloqueado = true;
            this.monedaBloqueada = true;
            this.metodoPagoBloqueado = true;
            
            this.nombreClienteBloqueado = false;
            this.rfcClienteBloqueado = false;
            this.ticketTieneClienteAsociado = false;
        },
        
        // === FUNCIONES DE INTERFAZ ===
        verTicket: function() {
            if (!this.datosTicket) {
                Swal.fire({
                    title: "Advertencia",
                    html: "No hay datos del ticket cargados.",
                    icon: 'warning',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }
            
            if (typeof appModalTicket !== 'undefined') {
                appModalTicket.configurarDatos(this.datosTicket, this.estadosPasos.paso2);
                appModalTicket.mostrarModal();
            }
        },
        
        previsualizarFactura: async function() {
            // Verificar que estamos en el paso 3
            if (this.pasoActual !== 3) {
                Swal.fire({
                    title: "Advertencia",
                    html: "Complete los pasos anteriores antes de generar la factura.",
                    icon: 'warning',
                    confirmButtonText: "Entendido",
                    zIndex: 99999
                });
                return;
            }

            // Verificar que el cliente esté validado
            if (!this.clienteValidado) {
                Swal.fire({
                    title: "Advertencia",
                    html: "Debe validar el cliente antes de generar la factura.",
                    icon: 'warning',
                    confirmButtonText: "Entendido",
                    zIndex: 99999
                });
                return;
            }

            this.loading = true;
            
            try {
                const facturaExistenteResponse = await axios.get(`${global_apiserver}/public/facturacion/obtener_factura_ticket/?id_ticket=${this.formData.ticket}`);
                
                if (facturaExistenteResponse.data.response === "success" && facturaExistenteResponse.data.data) {
                    this.loading = false;
                    
                    if (typeof appModalDescarga !== 'undefined') {
                        appModalDescarga.configurarTimbres(facturaExistenteResponse.data.data);
                        appModalDescarga.configurarMensajeFacturado();
                        appModalDescarga.mostrarModal();
                    }
                    
                    Swal.fire({
                        title: "Factura existente",
                        html: "Este ticket ya fue facturado anteriormente. Se abrió el modal de descarga.",
                        icon: 'info',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        toast: true,
                        position: 'top-end'
                    });
                    
                    return;
                }
            } catch (error) {
                // Si no existe factura o hay error, continuar con el proceso normal
            }
            
            try {
                // El cliente ya está validado, proceder directamente con la facturación
                this.loading = false;
                
                if (typeof appModalWizard !== 'undefined') {
                    appModalWizard.configurarDatosTicket({
                        formData: this.formData,
                        datosTicket: this.datosTicket,
                        datosCliente: this.datosCliente,
                        idClienteExistente: this.idClienteExistente,
                        catalogos: {
                            lista_uso_cfdi: this.lista_uso_cfdi,
                            lista_regimen_fiscal: this.lista_regimen_fiscal,
                            lista_exportacion: this.lista_exportacion,
                            lista_comprobante: this.lista_comprobante,
                            lista_monedas: this.lista_monedas,
                            lista_forma_pago: this.lista_forma_pago,
                            lista_metodo_pago: this.lista_metodo_pago
                        }
                    });
                    appModalWizard.mostrarModal();
                }
                
            } catch (error) {
                this.loading = false;
                Swal.fire({
                    title: "Error",
                    html: "Error al generar la factura: " + error.message,
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                return;
            }
        },

        descargarPDF: async function() 
        {

            if (!this.datosTicket || !this.datosTicket.FACTURA || !this.datosTicket.FACTURA.ID) {
                Swal.fire({
                    title: "Error",
                    html: "No se encontró información de la factura para descargar.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            
            let informacion_fiscal =null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;
            let response = await axios.get(global_apiserver + '/public/facturacion/factura/obtener_factura/ticket/?id_factura=' + this.datosTicket.FACTURA.ID);
            
            informacion_fiscal =response.data.data.DETALLE_FACTURA;
            producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
            nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
            logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await appModalWizard.imagen_base_64( global_reposerver + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
            sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
            qr = response.data.data.QR_CODE;
            impuesto_local = response.data.data.IMPUESTOS_LOCALES;
            // Generar PDF usando la función global con los datos de la factura
            if (typeof global_crear_factura_electronica === 'function') {
                
                
                let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion , qr, impuesto_local);
                
                const pdfDocument = pdfMake.createPdf(docDefinition);
                pdfDocument.download(informacion_fiscal.UUID + '.pdf');
                
                Swal.fire({
                    title: "Descarga iniciada",
                    html: "El archivo PDF se está descargando...",
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    title: "Error",
                    html: "No se pudo generar el PDF. Función no disponible.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
            }
        },

        descargarXML: function() 
        {
            
            if (!this.datosTicket || !this.datosTicket.FACTURA || !this.datosTicket.FACTURA.ARCHIVO_XML_TIMBRADO) {
                Swal.fire({
                    title: "Error",
                    html: "No se encontró el archivo XML para descargar.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            
            const factura = this.datosTicket.FACTURA;
            const xmlContent = factura.ARCHIVO_XML_TIMBRADO;
            
            
            if (!xmlContent || xmlContent.trim() === '') {
                Swal.fire({
                    title: "Error",
                    html: "El contenido del XML está vacío.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            
            // Crear blob con el contenido XML
            const blob = new Blob([xmlContent], { type: 'application/xml; charset=utf-8' });
            const url = window.URL.createObjectURL(blob);
            
            // Crear enlace de descarga
            const a = document.createElement('a');
            a.href = url;
            a.download = `Factura_${factura.UUID}.xml`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
            
            Swal.fire({
                title: "Descarga iniciada",
                html: "El archivo XML se está descargando...",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        },

        descargarZIP: async function() 
        {   
            if (!this.datosTicket || !this.datosTicket.FACTURA || !this.datosTicket.FACTURA.ID) {
                Swal.fire({
                    title: "Error",
                    html: "No se encontró información de la factura para descargar.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                return;
            }
            
            let informacion_fiscal = null;
            let producto_servicio = null;
            let nombre_empresa = null;
            let logo_empresa = null;
            let sellos_certificacion = null;
            let qr = null;
            let impuesto_local = null;
            
            try {
                // Obtener datos completos de la factura
                let response = await axios.get(global_apiserver + '/public/facturacion/factura/obtener_factura/ticket/?id_factura=' + this.datosTicket.FACTURA.ID);
                
                informacion_fiscal = response.data.data.DETALLE_FACTURA;
                producto_servicio = response.data.data.PRODUCTOS_SERVICIOS;
                nombre_empresa = response.data.data.CONFIGURACION.NOMBRE_EMPRESA;
                logo_empresa = response.data.data.CONFIGURACION.LOGO == "false" || !response.data.data.CONFIGURACION.LOGO ? null : await appModalWizard.imagen_base_64( global_reposerver + "/kubotix/logos_documentos/"+response.data.data.CONFIGURACION.LOGO);
                sellos_certificacion = response.data.data.SELLOS_CERTIFICACION;
                qr = response.data.data.QR_CODE;
                impuesto_local = response.data.data.IMPUESTOS_LOCALES;
                
                // Crear ZIP con PDF y XML
                const zipFile = new JSZip();
                
                // Agregar XML
                if (this.datosTicket.FACTURA.ARCHIVO_XML_TIMBRADO) {
                    zipFile.file(`${informacion_fiscal.UUID}.xml`, this.datosTicket.FACTURA.ARCHIVO_XML_TIMBRADO);
                }
                
                // Generar y agregar PDF
                if (typeof global_crear_factura_electronica === 'function') {
                    let docDefinition = global_crear_factura_electronica(logo_empresa, nombre_empresa, informacion_fiscal, producto_servicio, sellos_certificacion, qr, impuesto_local);
                    
                    const pdfDocument = pdfMake.createPdf(docDefinition);
                    pdfDocument.getBlob((blob) => {
                        zipFile.file(`${informacion_fiscal.UUID}.pdf`, blob);
                        
                        // Generar y descargar ZIP
                        zipFile.generateAsync({ type: "blob" }).then((zipBlob) => {
                            const url = window.URL.createObjectURL(zipBlob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = `${informacion_fiscal.UUID}.zip`;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            window.URL.revokeObjectURL(url);
                            
                            Swal.fire({
                                title: "Descarga completada",
                                html: "El archivo ZIP se ha descargado correctamente.",
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        });
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        html: "No se pudo generar el ZIP. Función no disponible.",
                        icon: 'error',
                        confirmButtonText: "Entendido"
                    });
                }
                
            } catch (error) {
                Swal.fire({
                    title: "Error",
                    html: "Ocurrió un error al generar el archivo ZIP.",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
            }
        }
    },

    computed: {
        subtotalCalculado: function() {
            if (this.datosTicket && this.datosTicket.TOTALES_CALCULADOS) {
                return parseFloat(this.datosTicket.TOTALES_CALCULADOS.subtotal || 0);
            }
            return 0;
        },
        totalCalculado: function() {
            if (this.datosTicket && this.datosTicket.TOTALES_CALCULADOS) {
                return parseFloat(this.datosTicket.TOTALES_CALCULADOS.total || 0);
            }
            return 0;
        },
        impuestosCalculados: function() {
            if (this.datosTicket && this.datosTicket.TOTALES_CALCULADOS) {
                return parseFloat(this.datosTicket.TOTALES_CALCULADOS.impuestos_trasladados || 0);
            }
            return 0;
        },
        cantidadProductos: function() {
            if (this.datosTicket && this.datosTicket.PRODUCTOS && Array.isArray(this.datosTicket.PRODUCTOS)) {
                return this.datosTicket.PRODUCTOS.length;
            }
            return 0;
        },
    },

});

// =========================================
// === MODAL DE VISUALIZACIÓN DEL TICKET ===
// =========================================
let appModalTicket = new Vue({
    el: '#modalTicket',
    data: {
        datosTicket: null,
        datosClienteValidado: null,
        mostrar: false
    },
    methods: {
        configurarDatos: function(datos, paso2Data) {
            this.datosTicket = datos;
            this.datosClienteValidado = paso2Data || null;
        },

        mostrarModal: function() {
            this.mostrar = true;
            this.$nextTick(() => {
                const modalElement = document.getElementById('modalTicket');
                if (modalElement) {
                    modalElement.style.display = 'block';
                }
            });
        },

        cerrarModal: function() {
            this.mostrar = false;
            this.$nextTick(() => {
                const modalElement = document.getElementById('modalTicket');
                if (modalElement) {
                    modalElement.style.display = 'none';
                }
            });
        },

        formatearPrecio: function(precio) {
            return parseFloat(precio || 0).toFixed(2);
        }
    },

    computed: {
        subtotalTicket: function() {
            if (this.datosTicket && this.datosTicket.TOTALES_CALCULADOS) {
                return parseFloat(this.datosTicket.TOTALES_CALCULADOS.subtotal || 0);
            }
            return 0;
        },
        totalTicket: function() {
            if (this.datosTicket && this.datosTicket.TOTALES_CALCULADOS) {
                return parseFloat(this.datosTicket.TOTALES_CALCULADOS.total || 0);
            }
            return 0;
        }
    }
});

// =========================================
// === MODAL WIZARD (PDF Y FACTURACIÓN) ===
// =========================================
let appModalWizard = new Vue({
    el: '#modalWizard',
    data: {
        mostrar: false,
        loading: false,
        
        // === DATOS DEL TICKET ===
        id_ticket: '',
        formData: {},
        datosTicket: null,
        datosCliente: {},
        
        // === CATÁLOGOS ===
        lista_uso_cfdi: [],
        lista_regimen_fiscal: [],
        lista_exportacion: [],
        lista_comprobante: [],
        lista_monedas: [],
        lista_forma_pago: [],
        lista_metodo_pago: [],
        
        // === DATOS PARA FACTURACIÓN ===
        info_emisor: {},
        info_cliente: {},
        informacion_concepto: {},
        
        // === VALORES SELECCIONADOS ===
        metodo_pago_elegido: 'PUE',
        tipo_pago_elegido: '01',
        cfdi_elegido: '',
        regimen_fiscal_elegido: '',
        moneda_elegida: 'MXN',
        exportacion_elegido: '01',
        comprobante_elegido: 'I',
        cliente_seleccionado: null,
        idClienteExistenteRecibido: null,
        
        // === NOMBRES DESCRIPTIVOS ===
        nombre_metodo_pago: '',
        nombre_tipo_pago: '',
        nombre_uso_cfdi: '',
        nombre_regimen_fiscal: '',
        nombre_moneda: '',
        nombre_exportacion: '',
        nombre_comprobante: '',
        
        // === DATOS PARA PDF ===
        nombre_empresa: null,
        logo_empresa: null,
        informacion_fiscal_emisor_receptor_pdf: {},
        sellos_certificacion: {},
        data_facturacion: {}
    },

    methods: {
        imagen_base_64: async function(url) {
            const response = await fetch(url);
            const blob = await response.blob();
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result);
                reader.readAsDataURL(blob);
            });
        },

        formato_fecha: function(codigoPostal = '') {
            // ✅ NUEVO: Crear fecha en zona horaria de México
            const fecha = new Date();
            
            // Convertir a zona horaria de México (GMT-6)
            const fechaMexico = new Date(fecha.toLocaleString("en-US", {timeZone: "America/Mexico_City"}));
            
            // Obtener componentes en formato correcto
            const year = fechaMexico.getFullYear();
            const month = String(fechaMexico.getMonth() + 1).padStart(2, '0');
            const day = String(fechaMexico.getDate()).padStart(2, '0');
            const hours = String(fechaMexico.getHours()).padStart(2, '0');
            const minutes = String(fechaMexico.getMinutes()).padStart(2, '0');
            const seconds = String(fechaMexico.getSeconds()).padStart(2, '0');
            
            const fechaFormateada = `${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
            
            if (codigoPostal && codigoPostal !== '') {
                return `${codigoPostal} ${fechaFormateada}`;
            }
            return fechaFormateada;
        },

        configurarDatosTicket: function(datos) {
            if (!datos || !datos.formData || !datos.datosTicket) {
                return;
            }

            this.formData = datos.formData;
            this.datosTicket = datos.datosTicket;
            this.datosCliente = datos.datosCliente;
            this.idClienteExistenteRecibido = datos.idClienteExistente || null;
            
            const catalogos = datos.catalogos || {};
            this.lista_uso_cfdi = catalogos.lista_uso_cfdi || [];
            this.lista_regimen_fiscal = catalogos.lista_regimen_fiscal || [];
            this.lista_exportacion = catalogos.lista_exportacion || [];
            this.lista_comprobante = catalogos.lista_comprobante || [];
            this.lista_monedas = catalogos.lista_monedas || [];
            this.lista_forma_pago = catalogos.lista_forma_pago || [];
            this.lista_metodo_pago = catalogos.lista_metodo_pago || [];
            
            this.id_ticket = this.formData.ticket;
        },

        mostrarModal: async function() {
            this.mostrar = true;
            document.getElementById('modalWizard').style.display = 'block';
            
            await this.factura_productos_tickets();
            await this.renderizar_pdf();
        },

        cerrarModal: function() {
            this.mostrar = false;
            document.getElementById('modalWizard').style.display = 'none';
        },

        factura_productos_tickets: async function() {
            if (!this.datosTicket) {
                return false;
            }

            const productos = this.datosTicket.PRODUCTOS || [];
            const totales = this.datosTicket.TOTALES_CALCULADOS || {};
            
            this.informacion_concepto = {
                PRODUCTOS: productos,
                CONCEPTOS: productos,
                SUBTOTAL: parseFloat(totales.subtotal || 0),
                TOTAL: parseFloat(totales.total || 0),
                IMPUESTOS_TRASLADADOS: parseFloat(totales.impuestos_trasladados || 0),
                FORMA_PAGO: this.datosTicket.TIPO_PAGO || 'EFECTIVO',
                MONEDA: 'MXN',
                METODO_PAGO: '',
                TICKET_ID: this.id_ticket
            };

            const tipoPagoDelTicket = this.datosTicket.TIPO_PAGO || this.datosTicket.TICKET?.tipo_pago || 'EFECTIVO';
            
            if (tipoPagoDelTicket === "EFECTIVO") {
                this.tipo_pago_elegido = "01";
            } else {
                const formaPagoEncontrada = this.lista_forma_pago.find(item => {
                    const descripcion = item.DESCRIPCION ? item.DESCRIPCION.toString().toUpperCase().trim() : '';
                    return descripcion === tipoPagoDelTicket.toString().toUpperCase().trim();
                });
                
                if (formaPagoEncontrada && formaPagoEncontrada.CLAVE) {
                    this.tipo_pago_elegido = formaPagoEncontrada.CLAVE;
                } else {
                    this.tipo_pago_elegido = "01";
                }
            }

            if (this.datosTicket.CLIENTE && this.datosTicket.CLIENTE.ID_CLIENTE) {
                this.info_cliente = this.datosTicket.CLIENTE;
                this.regimen_fiscal_elegido = this.info_cliente.CLAVE_REGIMEN_FISCAL || '';
                this.cfdi_elegido = this.info_cliente.CLAVE_USO_CFDI || '';
                this.cliente_seleccionado = this.datosTicket.CLIENTE.ID_CLIENTE;
            } else {
                this.info_cliente = {
                    NOMBRE_RECEPTOR: this.datosCliente.nombre || '',
                    RFC_RECEPTOR: this.datosCliente.rfc || '',
                    CORREO: this.datosCliente.correo || '',
                    CODIGO_POSTAL_RECEPTOR: this.datosCliente.codigo_postal || '',
                    TELEFONO: this.datosCliente.telefono || '',
                    CLAVE_REGIMEN_FISCAL: this.formData.regimen_fiscal || '',
                    CLAVE_USO_CFDI: this.formData.uso_cfdi || ''
                };
                this.regimen_fiscal_elegido = this.formData.regimen_fiscal || '';
                this.cfdi_elegido = this.formData.uso_cfdi || '';
                
                if (this.idClienteExistenteRecibido) {
                    this.cliente_seleccionado = this.idClienteExistenteRecibido;
                } else {
                    this.cliente_seleccionado = null;
                }
            }

            const response = await axios.get(`${global_apiserver}/public/facturacion/fiscal/emisor/`);
            this.info_emisor = (response.data.response === "success") ? response.data.data || {} : {};
            
            return true;
        },

        renderizar_pdf: async function() {
            this.loading = true;

            //  SINCRONIZAR DATOS DEL FORMULARIO
            if (this.formData.regimen_fiscal) this.regimen_fiscal_elegido = this.formData.regimen_fiscal;
            if (this.formData.uso_cfdi) this.cfdi_elegido = this.formData.uso_cfdi;
            if (this.formData.forma_pago) this.tipo_pago_elegido = this.formData.forma_pago;
            if (this.formData.metodo_pago) this.metodo_pago_elegido = this.formData.metodo_pago;
            if (this.formData.moneda) this.moneda_elegida = this.formData.moneda;
            if (this.formData.exportacion) this.exportacion_elegido = this.formData.exportacion;
            if (this.formData.efecto_comprobante) this.comprobante_elegido = this.formData.efecto_comprobante;

            // OBTENER DATOS DE EMPRESA (API PÚBLICA)
            const response = await axios.get(`${global_apiserver}/public/facturacion/general/documentos/all_variables/`);
            if (response.data.response === "success") {
                this.nombre_empresa = response.data.data.GRL_NOMBRE_EMPRESA || "";
                
                if (response.data.data.GRL_LOGO_DOCUMENTOS && 
                    response.data.data.GRL_LOGO_DOCUMENTOS !== 'false') {
                    const logoUrl = `${global_reposerver}/kubotix/logos_documentos/${response.data.data.GRL_LOGO_DOCUMENTOS}`;
                    this.logo_empresa = await this.imagen_base_64(logoUrl);
                } else {
                    this.logo_empresa = null;
                }
            } else {
                this.logo_empresa = null;
                this.nombre_empresa = "";
            }

            // PREPARAR DATOS FISCALES (combinando emisor y receptor)
            this.informacion_fiscal_emisor_receptor_pdf = {
                ...this.info_emisor, 
                ...this.info_cliente
            };
            
            // OBTENER NOMBRES DESCRIPTIVOS
            const metodo = this.lista_metodo_pago.find(m => m.CLAVE === this.metodo_pago_elegido);
            this.nombre_metodo_pago = metodo ? metodo.DESCRIPCION : 'PUE - Pago en una sola exhibición';
            
            const forma = this.lista_forma_pago.find(m => m.CLAVE === this.tipo_pago_elegido);
            this.nombre_tipo_pago = forma ? forma.DESCRIPCION : 'Efectivo';
            
            const cfdi = this.lista_uso_cfdi.find(m => m.CLAVE === this.cfdi_elegido);
            this.nombre_uso_cfdi = cfdi ? cfdi.DESCRIPCION : 'Gastos en general';
            
            const regimen = this.lista_regimen_fiscal.find(m => m.CLAVE === this.regimen_fiscal_elegido);
            this.nombre_regimen_fiscal = regimen ? regimen.DESCRIPCION : 'Régimen Simplificado de Confianza';

            // OBTENER NOMBRES FALTANTES PARA PDF
            const moneda = this.lista_monedas.find(m => m.CLAVE === this.moneda_elegida);
            this.nombre_moneda = moneda ? moneda.DESCRIPCION : 'Peso Mexicano';
            
            const exportacion = this.lista_exportacion.find(m => m.CLAVE === this.exportacion_elegido);
            this.nombre_exportacion = exportacion ? exportacion.DESCRIPCION : 'No aplica';
            
            const comprobante = this.lista_comprobante.find(m => m.CLAVE === this.comprobante_elegido);
            this.nombre_comprobante = comprobante ? comprobante.DESCRIPCION : 'Ingreso';

            // ACTUALIZAR INFORMACIÓN DE CONCEPTO CON DATOS CORRECTOS
            this.informacion_concepto["MONEDA"] = this.moneda_elegida;
            this.informacion_concepto["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_concepto["FORMA_PAGO"] = this.nombre_tipo_pago;

            // LLENAR ARREGLO PARA PREVISUALIZACIÓN DE PDF (TODOS LOS CAMPOS)
            this.informacion_fiscal_emisor_receptor_pdf["REGIMEN_FISCAL_RECEPTOR"] = this.nombre_regimen_fiscal;
            this.informacion_fiscal_emisor_receptor_pdf["USO_CFDI_RECEPTOR"] = this.nombre_uso_cfdi;
            this.informacion_fiscal_emisor_receptor_pdf["EXPORTACION"] = this.nombre_exportacion;
            this.informacion_fiscal_emisor_receptor_pdf["EFECTO_COMPROBANTE"] = this.nombre_comprobante;
            this.informacion_fiscal_emisor_receptor_pdf["METODO_PAGO"] = this.nombre_metodo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["TIPO_PAGO"] = this.nombre_tipo_pago;
            this.informacion_fiscal_emisor_receptor_pdf["CLAVE_MONEDA"] = this.moneda_elegida;
            this.informacion_fiscal_emisor_receptor_pdf["DESCRIPCION_MONEDA"] = this.nombre_moneda;

            // AGREGAR CÓDIGO POSTAL Y FECHA FORMATEADA (ESTO FALTABA!)
            const codigoPostalEmisor = this.info_emisor.CLAVE_CODIGO_POSTAL || this.info_emisor.CODIGO_POSTAL || '';
            this.informacion_fiscal_emisor_receptor_pdf["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.formato_fecha(codigoPostalEmisor);
            this.informacion_fiscal_emisor_receptor_pdf["FOLIO_FISCAL"] = "-";
            this.informacion_fiscal_emisor_receptor_pdf["NO_SERIE_CSD"] = "-";

            // CONFIGURAR SELLOS DE CERTIFICACIÓN (para preview)
            this.sellos_certificacion = {
                SELLO_CFDI: "-",
                SELLO_SAT: "-",
                CADENA_ORIGINAL_SAT: "-",
                RFC_PROVEEDOR: "-",
                NO_SERIE_CERTIFICADO_SAT: "-",
                FECHA_HORA_CERTIFICACION: this.formato_fecha('')
            };

            // GENERAR PDF (si existe la función global)
            if (typeof global_crear_factura_electronica === 'function') {
                const docDefinition = global_crear_factura_electronica(
                    this.logo_empresa, 
                    this.nombre_empresa, 
                    this.informacion_fiscal_emisor_receptor_pdf, 
                    this.informacion_concepto, 
                    this.sellos_certificacion, 
                    "https://verificacfdi.facturaelectronica.sat.gob.mx/"
                );

                const pdfDocument = pdfMake.createPdf(docDefinition);
                pdfDocument.getDataUrl((blob) => {                
                    Vue.nextTick(() => {                         
                        const iframe = document.querySelector("#iframePreviewPDF");
                        if (iframe) {
                            iframe.src = blob;
                        }
                    });
                });
            }

            this.loading = false;
        },
        generar_factura: async function() {
            this.loading = true;

            if (!this.id_ticket) {
                Swal.fire({
                    title: "Error",
                    html: "No hay ID de ticket para facturar",
                    icon: 'error',
                    confirmButtonText: "Entendido"
                });
                this.loading = false;
                this.cerrarModal();
                return;
            }

            let idClienteParaFacturar = this.cliente_seleccionado;
            
            if (!idClienteParaFacturar) {
                if (app && app.idClienteExistente) {
                    idClienteParaFacturar = app.idClienteExistente;
                } else {
                    try {
                        const resultadoCliente = await app.buscarYValidarCliente();
                        idClienteParaFacturar = resultadoCliente.id;
                    } catch (error) {
                        this.loading = false;
                        Swal.fire({
                            title: "Error de validación",
                            html: "No se pudo validar el cliente: " + error.message,
                            icon: 'error',
                            confirmButtonText: "Entendido"
                        });
                        return;
                    }
                }
            }

            this.data_facturacion = {
                FISCALES: {
                    FECHA: this.formato_fecha(""),
                    EXPORTACION: this.exportacion_elegido,
                    EFECTO_COMPROBANTE: this.comprobante_elegido,
                    METODO_PAGO: this.metodo_pago_elegido,
                    DESCRIPCION_METODO_PAGO: this.nombre_metodo_pago,
                    REGIMEN_FISCAL_RECEPTOR: this.regimen_fiscal_elegido,
                    USO_CFDI_RECEPTOR: this.cfdi_elegido,
                    CLAVE_MONEDA: this.moneda_elegida,
                    COMPROBANTE: this.comprobante_elegido,
                    TIPO_PAGO: this.tipo_pago_elegido
                },
                ID_TICKET: this.id_ticket,
                ID_CLIENTE: idClienteParaFacturar
            };

            try {
                const response = await axios.post(`${global_apiserver}/public/facturacion/crear_factura/`, this.data_facturacion);

                let responseData;
                if (typeof response.data === 'string') {
                    const jsonMatch = response.data.match(/\{.*\}/);
                    if (jsonMatch) {
                        responseData = JSON.parse(jsonMatch[0]);
                    } else {
                        responseData = { response: "error", message: "Respuesta inválida del servidor" };
                    }
                } else {
                    responseData = response.data;
                }

                if (responseData.response === "error" && 
                    ((responseData.message && (responseData.message.includes("ya ha sido facturado") || responseData.message.includes("ya fue facturado"))) ||
                    (responseData.codigo && responseData.codigo === "KBF-000002"))) {
                    
                    try {
                        const facturaResponse = await axios.get(`${global_apiserver}/public/facturacion/obtener_factura_ticket/?id_ticket=${this.id_ticket}`);
                        
                        if (facturaResponse.data.response === "success" && facturaResponse.data.data) {
                            this.cerrarModal();
                            Swal.close();
                            await new Promise(resolve => setTimeout(resolve, 300));
                            
                            if (typeof appModalDescarga !== 'undefined') {
                                appModalDescarga.configurarTimbres(facturaResponse.data.data);
                                appModalDescarga.configurarMensajeFacturado();
                                appModalDescarga.mostrarModal();
                            }
                        } else {
                            this.cerrarModal();
                            Swal.fire({
                                title: "Advertencia",
                                html: "El ticket ya fue facturado pero no se pudieron obtener los datos de descarga.",
                                icon: 'warning',
                                confirmButtonText: "Entendido"
                            });
                        }
                    } catch (facturaError) {
                        this.cerrarModal();
                        Swal.fire({
                            title: "Error",
                            html: "Error al obtener los datos de la factura existente.",
                            icon: 'error',
                            confirmButtonText: "Entendido"
                        });
                    }
                }
                else if (responseData.response === "success") {
                    this.cerrarModal();
                    Swal.close();
                    await new Promise(resolve => setTimeout(resolve, 300));
                    
                    if (typeof appModalDescarga !== 'undefined') {
                        appModalDescarga.configurarTimbres(responseData.data.data);
                        appModalDescarga.configurarMensajeNuevo();
                        appModalDescarga.mostrarModal();
                    }
                    
                    await new Promise(resolve => setTimeout(resolve, 500));
                    
                    Swal.fire({
                        title: responseData.title || "✅ Factura generada",
                        html: responseData.message || "Factura generada correctamente",
                        icon: 'success',
                        confirmButtonText: "Confirmar",
                        didClose: () => {
                        }
                    });
                }
                else {
                    this.cerrarModal();
                    
                    Swal.fire({
                        title: responseData.title || "Info",
                        html: "Error al generar la factura. <br> Contactactanos para resolver el problema",
                        icon: 'info',
                        confirmButtonText: "Entendido"
                    });
                }

            } catch (error) {
                this.loading = false;
                this.cerrarModal();
                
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

// =========================================
// === MODAL DE DESCARGA OPTIMIZADO ===
// =========================================
let appModalDescarga = new Vue({
    el: '#modalDescarga',
    data: {
         timbres: {},
        mostrar: false,
        esFacturaExistente: false, 
        mensajeEstado: '', 
        tipoAlerta: 'success' 
    },
    methods: {
        configurarTimbres: function(datosTimbre) {
            this.timbres = datosTimbre;
        },

        configurarMensajeFacturado: function() {
            this.esFacturaExistente = true;
            this.mensajeEstado = ' Este ticket ya fue facturado anteriormente';
            this.tipoAlerta = 'warning';
        },

        configurarMensajeNuevo: function() {
            this.esFacturaExistente = false;
            this.mensajeEstado = ' Factura generada exitosamente';
            this.tipoAlerta = 'success';
        },

        mostrarModal: function() {
            this.mostrar = true;
            document.getElementById('modalDescarga').style.display = 'block';
        },

        cerrarModal: function() {
            this.mostrar = false;
            this.esFacturaExistente = false; 
            this.mensajeEstado = '';
            this.tipoAlerta = 'success';
            document.getElementById('modalDescarga').style.display = 'none';
        },

        descargar_xml: async function() {
            if (!this.timbres.xml) {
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

            const blob = new Blob([this.timbres.xml], { type: 'application/xml' });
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

        descargar_pdf: async function() {
            if (!this.timbres.uuid) {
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

            if (typeof appModalWizard === 'undefined' || !appModalWizard.informacion_concepto) {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos de la factura disponibles",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...appModalWizard.informacion_fiscal_emisor_receptor_pdf};
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            informacion_fiscal_temp["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres.uuid;
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            sellos_certificacion_temp["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_SAT"] = this.timbres.sello_digital_sat;                
            sellos_certificacion_temp["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;
            
            let docDefinition = global_crear_factura_electronica(
                appModalWizard.logo_empresa, 
                appModalWizard.nombre_empresa, 
                informacion_fiscal_temp, 
                appModalWizard.informacion_concepto, 
                sellos_certificacion_temp, 
                codigo_qr_data
            );
            
            const pdfDocument = pdfMake.createPdf(docDefinition);
            pdfDocument.download(this.timbres.uuid + '.pdf');
            
           
            
            Swal.fire({
                title: "Descarga completada",
                html: "El archivo PDF se descargó correctamente",
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        },

       descargar_zip: async function() {
            if (!this.timbres.uuid || !this.timbres.xml) {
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

            if (typeof appModalWizard === 'undefined' || !appModalWizard.informacion_concepto) {
                Swal.fire({
                    title: "Error",
                    html: "No hay datos de la factura disponibles para generar PDF",
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
                return;
            }

            //  USAR DATOS DEL XML YA TIMBRADO (no timbrar PDF)
            let sellos_certificacion_temp = {};
            let informacion_fiscal_temp = {...appModalWizard.informacion_fiscal_emisor_receptor_pdf};
            
            const codigo_qr_data = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" + this.timbres.uuid + "&re=" + this.timbres.rfc_emisor + "&rr=" + this.timbres.rfc_receptor + "&tt=" + this.timbres.total + "&fe=" + this.timbres.sello.slice(-8);

            //  RECONSTRUIR PDF CON DATOS REALES DEL TIMBRADO
            sellos_certificacion_temp["CADENA_ORIGINAL_SAT"] = "||" + this.timbres.version_timbrado + "|" + this.timbres.uuid + "|" + this.timbres.fecha_timbrado + "|" + this.timbres.rfc_prov_certif + "|" + this.timbres.leyenda + "|" + this.timbres.sello_digital_cfdi + "|" + this.timbres.certificado_sat + "||";
            informacion_fiscal_temp["NO_SERIE_CSD"] = this.timbres.certificado_sat;
            informacion_fiscal_temp["FOLIO_FISCAL"] = this.timbres.uuid;
            informacion_fiscal_temp["CODIGO_POSTAL_FECHA_HORA_EMISION"] = this.timbres.lugarexpedicion + " " + this.timbres.fecha_timbrado;
            
            sellos_certificacion_temp["SELLO_CFDI"] = this.timbres.sello_digital_cfdi;
            sellos_certificacion_temp["SELLO_SAT"] = this.timbres.sello_digital_sat;                
            sellos_certificacion_temp["RFC_PROVEEDOR"] = this.timbres.rfc_prov_certif;
            sellos_certificacion_temp["NO_SERIE_CERTIFICADO_SAT"] = this.timbres.certificado_sat;
            sellos_certificacion_temp["FECHA_HORA_CERTIFICACION"] = this.timbres.fecha_timbrado;

            //  CREAR ZIP
            const zipFile = new JSZip();

            //  GENERAR PDF CON DATOS TIMBRADOS REALES
            let docDefinition = global_crear_factura_electronica(
                appModalWizard.logo_empresa, 
                appModalWizard.nombre_empresa, 
                informacion_fiscal_temp, 
                appModalWizard.informacion_concepto, 
                sellos_certificacion_temp, 
                codigo_qr_data
            );
            
            const pdfDocument = pdfMake.createPdf(docDefinition);
            const pdfBlob = await new Promise((resolve) => {
                pdfDocument.getBlob((blob) => resolve(blob));
            });

            //  AGREGAR ARCHIVOS AL ZIP
            zipFile.file(this.timbres.uuid + '.pdf', pdfBlob);
            zipFile.file(this.timbres.uuid + '.xml', this.timbres.xml);

            //  DESCARGAR ZIP
            const zipBlob = await zipFile.generateAsync({ type: "blob" });
            let url = window.URL.createObjectURL(zipBlob);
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