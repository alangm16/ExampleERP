axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
        cliente: "",
        todos_clientes: [],
        clientes: []

    },
    mounted: function () {
    },
    methods: {
        ejecutar_busqueda: async function () {
            appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
            app.ir_inicio();
            app.get_total_resultados();
            app.filtrar_clientes();
            appModal.desbloquear_elemento('body');
        },

        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.cargar_caracteristicas();
            appModal.opcion = "insertar";
            appModal.ID_STATUS_CLIENTE = "";
            appModal.cargar_status_clientes();
            // cargar catálogos fiscales
            appModal.get_all_regimen_fiscal();
            $("#modal-titulo").html('Agregar cliente');
            $("#vue-modal-insertar-editar").modal('show');
            $('a[href="#view_tab_modal_empresa"]').tab('show');
        },
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    vuetify: new Vuetify(),
    data: {
        opcion: "",
        ID: "",
        caracteristicas: [], // características del cliente
        // Empresa/Contacto/Banco
        NOMBRE_CLIENTE: "",
        CLAVE: "",
        RFC_CLIENTE: "",
        DIRECCION_CLIENTE: "",
        TELEFONO_1_CLIENTE: "",
        TELEFONO_2_CLIENTE: "",
        EMAIL_CLIENTE: "",
        RAZON_SOCIAL_CLIENTE: "",
        BANCO_CLIENTE: "",
        NO_CUENTA_CLIENTE: "",
        CLABE_INTERBANCARIA_CLIENTE: "",
        TITULAR_CLIENTE: "",
        BUSQUEDA: "",
        ESTADOS: [],
        ID_STATUS_CLIENTE: "",
        // Fiscales
        codigo_postal: '',
        lista_direccion: [],
        lista_colonia: [],
        nombre_colonia: '',
        CLAVE_COLONIA: null,
        lista_regimen_fiscal: [],
        regimen_fiscal_elegido: null,
        lista_uso_cfdi: [],
        cfdi_elegido: null,
        VIALIDAD: '',
        NO_EXTERIOR: '',
        NO_INTERIOR: '',
        TIPO_VIALIDAD: '',
        ENTRE_CALLES: '',
        ETIQUETAS: [],
        etiquetas_seleccionadas: [],
        etiquetas_busqueda: "",

        //PERMISOS
        FEATURE_NUBEESTANCIA: false,
    },
    mounted: async function () {
        await this.get_configuraciones_generales();
    },
    computed: {
        etiquetas_filtradas_con_seleccionadas() {
            // IDs de las seleccionadas
            const seleccionadas = this.ETIQUETAS.filter(e =>
                this.etiquetas_seleccionadas.includes(e.ID)
            );
            // IDs de las filtradas
            const filtradas = this.ETIQUETAS.filter(e =>
                !this.etiquetas_seleccionadas.includes(e.ID) &&
                (!this.etiquetas_busqueda ||
                    e.NOMBRE_ETIQUETA.toLowerCase().includes(this.etiquetas_busqueda.toLowerCase()))
            );
            // Unir ambos arrays
            return [...seleccionadas, ...filtradas];
        }
    },

    methods: {

        cargar_caracteristicas: async function () {
            let response = await axios.get(
                GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_caracteristicas/obtener_caracteristicas/'
            );

            if (response.data.response === "success") {
                this.caracteristicas = response.data.data.map(c => ({
                    id: c.ID,
                    nombre: c.NOMBRE,
                    valor: "" // siempre inicia vacío
                }));
            } else {
                this.caracteristicas = [];
            }
        },

        comprobar_datos: function (data) {
            const chars_permitidos = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '+', '-', '(', ')', ' ', 'Backspace'];
            const email_permitido = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Expresión regular de un email

            let errores = [];

            if (data.NOMBRE.trim() === "") {
                errores.push('El nombre del cliente es obligatorio');
            }

            if (data.CLAVE.trim() === "") {
                errores.push('La clave del cliente es obligatoria');
            }

            if (data.BANCO.trim() === "" && data.NO_CUENTA.trim() != "") {
                errores.push('Llene el campo BANCO asignado al NUMERO_CUENTA')
            }

            if (data.TITULAR.trim() === "") {
                errores.push('Campo de Titular vacio o con caracteres incorrectos')
            }
            if (this.FEATURE_NUBEESTANCIA && !data.ID_STATUS_CLIENTE) {
                errores.push("Seleccione un estado para el cliente."); 
            }



            // Evalua que TELEFONO_1 solo pueda contener numeros y caracteres especiales
            if (data.TELEFONO_1.trim() != "") {
                let chars_telefono_1 = data.TELEFONO_1.split('');

                if (chars_telefono_1.some(char => !chars_permitidos.includes(char))) {
                    errores.push("TELEFONO_1 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                }
            }

            // Evalua que TELEFONO_2 solo pueda contener numeros y caracteres especiales
            if (data.TELEFONO_2.trim() != "") {
                let chars_telefono_2 = data.TELEFONO_2.split('');

                if (chars_telefono_2.some(char => !chars_permitidos.includes(char))) {
                    errores.push("TELEFONO_2 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                }
            }

            // Evalua que EMAIL respete la expresión regular
            if (data.EMAIL.trim() != "" && !email_permitido.test(data.EMAIL)) {
                errores.push("El EMAIL ingresado no es valido.");
            }

            if (errores.length > 0) {
                let errorString = "<strong>Por favor, corrija los siguientes campos:</strong><br>" + errores.map(error => ` - ${error}<br>`).join("");
                toastr.warning(errorString);
                return false;
            }

            return true;
        },
        formato_clave: function () {
            this.CLAVE = this.CLAVE.toUpperCase();
            this.CLAVE = this.CLAVE.replace(/[^A-Z0-9]/g, '');
            this.CLAVE = this.CLAVE.slice(0, 3);
        },
        formato_telefono: function (event) {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },
        formato_cuenta: function (event) {
            const permitidos = [' ', ':', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },
        limpiar_campos: function () {
            this.ID = "";
            this.NOMBRE_CLIENTE = "";
            this.CLAVE = "";
            this.RFC_CLIENTE = "";
            this.DIRECCION_CLIENTE = "";
            this.TELEFONO_1_CLIENTE = "";
            this.TELEFONO_2_CLIENTE = "";
            this.EMAIL_CLIENTE = "";
            this.RAZON_SOCIAL_CLIENTE = "";
            this.BANCO_CLIENTE = "";
            this.NO_CUENTA_CLIENTE = "";
            this.CLABE_INTERBANCARIA_CLIENTE = "";
            this.TITULAR_CLIENTE = "";
            this.BUSQUEDA = "";
            this.ID_STATUS_CLIENTE = "";
            // fiscales
            this.codigo_postal = '';
            this.lista_direccion = [];
            this.lista_colonia = [];
            this.nombre_colonia = '';
            this.CLAVE_COLONIA = null;
            this.regimen_fiscal_elegido = null;
            this.lista_regimen_fiscal = [];
            this.lista_uso_cfdi = [];
            this.cfdi_elegido = null;
            this.VIALIDAD = '';
            this.NO_EXTERIOR = '';
            this.NO_INTERIOR = '';
            this.TIPO_VIALIDAD = '';
            this.ENTRE_CALLES = '';
            this.ETIQUETAS = [];
            this.etiquetas_seleccionadas = [];
            this.etiquetas_busqueda = "";
            this.caracteristicas = [];
        },
        get_catalogo_status: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/catalogo_status_cliente/');
            this.ESTADOS = response.data.data;
        },
        //Cargar catalogo etiquetas
        get_catalogo_etiquetas: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/etiquetas/');
            this.ETIQUETAS = response.data.data;
            //console.log(response.data.data);
        },
        cargar_status_clientes: async function () {
            await this.get_catalogo_status();
            await this.get_catalogo_etiquetas();
        },
        // Fiscales: catálogos y domicilio
        get_all_regimen_fiscal: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_regimen_fiscal/');
            if (response.data.response === "success") {
                this.lista_regimen_fiscal = response.data.data;
            } else {
                this.lista_regimen_fiscal = [];
                this.regimen_fiscal_elegido = null;
            }
        },
        get_all_CFDI_by_regimen: async function () {
            if (!this.regimen_fiscal_elegido) {
                this.lista_uso_cfdi = [];
                this.cfdi_elegido = null;
                return;
            }
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/get_cfdi_by_regimen/?regimen_fiscal=' + this.regimen_fiscal_elegido);
            if (response.data.response === "success") {
                this.lista_uso_cfdi = response.data.data;
            } else {
                this.lista_uso_cfdi = [];
                this.cfdi_elegido = null;
            }
        },
        get_domicilio_by_codigo_postal: async function () {
            try {
                this.reinciar_variables_fiscales_parciales();
                //console.log("COLONIA:"+this.CLAVE_COLONIA);
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/domicilio_by_codigo_postal/?codigo_postal=' + this.codigo_postal);
                if (response.data.response === "success") {
                    // colonias
                    if (response.data.colonia && response.data.colonia.length > 1) {
                        this.lista_colonia = response.data.colonia;
                    } else if (response.data.colonia && response.data.colonia.length === 1) {
                        this.nombre_colonia = response.data.colonia[0].NOMBRE_ASENTAMIENTO;
                        this.CLAVE_COLONIA = response.data.colonia[0].CLAVE;
                    }
                    // dirección
                    this.lista_direccion = response.data.direccion ?? [];
                } else {
                    this.reinciar_variables_fiscales_parciales();
                }
            } catch (e) {
                this.reinciar_variables_fiscales_parciales();
            }
        },
        reinciar_variables_fiscales_parciales: function () {
            this.lista_direccion = [];
            this.lista_colonia = [];
            this.nombre_colonia = '';
            this.CLAVE_COLONIA = null;
        },

        guardar: function () {
            let th = this;
            //console.log("Etiquetas seleccionadas:", this.etiquetas_seleccionadas);
            let send_data =
            {
                NOMBRE: this.NOMBRE_CLIENTE,
                CLAVE: this.CLAVE,
                CARACTERISTICAS: this.caracteristicas.filter(c => c.valor && c.valor.trim() !== "").map(c => ({ id: c.id, valor: c.valor })),
                RFC: this.RFC_CLIENTE,
                DIRECCION: this.DIRECCION_CLIENTE,
                TELEFONO_1: this.TELEFONO_1_CLIENTE,
                TELEFONO_2: this.TELEFONO_2_CLIENTE,
                EMAIL: this.EMAIL_CLIENTE,
                RAZON_SOCIAL: this.RAZON_SOCIAL_CLIENTE,
                BANCO: this.BANCO_CLIENTE,
                NO_CUENTA: this.NO_CUENTA_CLIENTE,
                CLABE_INTERBANCARIA: this.CLABE_INTERBANCARIA_CLIENTE,
                TITULAR: this.TITULAR_CLIENTE,
                ID_STATUS_CLIENTE: this.ID_STATUS_CLIENTE,
                // fiscales
                REGIMEN_FISCAL: this.regimen_fiscal_elegido,
                CFDI: this.cfdi_elegido,
                CODIGO_POSTAL: this.codigo_postal,
                CLAVE_COLONIA: this.CLAVE_COLONIA,
                VIALIDAD: this.VIALIDAD,
                NO_EXTERIOR: this.NO_EXTERIOR,
                NO_INTERIOR: this.NO_INTERIOR,
                TIPO_VIALIDAD: this.TIPO_VIALIDAD,
                ENTRE_CALLES: this.ENTRE_CALLES,
                ETIQUETAS: this.etiquetas_seleccionadas,
            };

            for (let [key, value] of Object.entries(send_data)) {
                if (value === null) {
                    send_data[key] = "";
                }
            }

            if (!this.comprobar_datos(send_data))
                return;

            // backend trata nulls mejor que cadenas vacías
            for (let [key, value] of Object.entries(send_data)) {
                if (value === "" && key !== "ID_STATUS_CLIENTE") {
                    send_data[key] = null;
                }
            }

            if (th.opcion == "insertar") {
                appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                axios.post(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente/', send_data)
                    .then(function (response) {
                        appModal.desbloquear_elemento('body');
                        let respuesta = response.data;
                        if (respuesta.response != "success") {
                            Swal.fire({ icon: 'error', title: 'Error ' + (respuesta.data?.CODIGO || ''), text: (respuesta.data?.MENSAJE || 'Error') })
                                .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                        }
                        else {
                            Swal.fire({ title: "¡Excelente!", text: "Registro insertado", icon: "success" })
                                .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                        }
                    })
                    .catch(function (error) {
                        Swal.fire({ icon: 'error', title: 'Error en el servicio', html: error + '<br> Contacte a soporte' })
                            .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                    });
            }
            else if (th.opcion == "editar") {
                send_data.ID = th.ID;

                appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                axios.put(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente/', send_data)
                    .then(function (response) {
                        appModal.desbloquear_elemento('body');
                        let respuesta = response.data;
                        if (respuesta.response != "success") {
                            Swal.fire({ icon: 'error', title: 'Error ' + (respuesta.data?.CODIGO || ''), text: (respuesta.data?.MENSAJE || 'Error') })
                                .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                        }
                        else {
                            Swal.fire({ title: "¡Excelente!", text: "Registro actualizado", icon: "success" })
                                .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                        }
                    })
                    .catch(function (error) {
                        Swal.fire({ icon: 'error', title: 'Error en el servicio', html: error + '<br> Contacte a soporte' })
                            .then(() => { $("#vue-modal-insertar-editar").modal('hide'); app.cambiar_cantidad_registros(); });
                    });
            }
        },
        bloquear_elemento: function (body, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
        {
            let block_options = {};
            if (_overlayColor)
                block_options.overlayColor = _overlayColor;
            if (_opacity)
                block_options.opacity = _opacity;
            if (_state)
                block_options.state = _state;
            if (_message)
                block_options.message = _message;

            KTApp.block(body, block_options);
        },
        desbloquear_elemento: function (body) {
            KTApp.unblock(body);
        }
    },
    watch: {
        codigo_postal: function (newVal) {
            if (newVal && newVal.length === 5) {
                this.get_domicilio_by_codigo_postal();
            }
        }
    },
});

var app = new Vue(
    {
        el: '#vue-content',
        data: {
            clientes: [],
            total_de_registros: 0,
            total_de_paginas: null,
            cantidades_registros: [10, 25, 50, 100],
            cantidad_registros_elegida: 50,
            pagina_actual: 1,

            FEATURE_NUBEESTANCIA: false,
        },
        watch: {
            FEATURE_NUBEESTANCIA(valor_nuevo, valor_anterior) {
                appModal.FEATURE_NUBEESTANCIA = valor_nuevo;
            },
        },
        mounted: function () {
            $("#kt_body").addClass("kt-primary--minimize aside-minimize");

            this.get_total_resultados();
            this.filtrar_clientes();
            this.get_configuraciones_generales();
        },
        methods: {
            get_configuraciones_generales: async function () {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/permiso/permiso_instancia/');
                if (response.data.response == "success") {
                    this.FEATURE_NUBEESTANCIA = response.data.data.FEATURE_NUBEESTANCIA;
                }
            },
            show_modal_editar: async function (_id) {
                appModal.bloquear_elemento('#vue-modal-insertar-editar', '#000000', 0.2, null, null);
                appModal.limpiar_campos();
                appModal.opcion = "editar";
                $("#modal-titulo").html('Editar cliente');
                $("#vue-modal-insertar-editar").modal('show');
                $('a[href="#view_tab_modal_empresa"]').tab('show');
                await appModal.cargar_status_clientes();
                await appModal.get_all_regimen_fiscal();
                await appModal.cargar_caracteristicas();
                // Carga catálogos en paralelo
                const catProm = appModal.cargar_status_clientes();
                const regProm = appModal.get_all_regimen_fiscal();

                // Carga datos del cliente
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente_by_id/?id=' + _id);
                const d = response.data.data;

                // Asignar valores de características del cliente
                appModal.caracteristicas.forEach(c => {
                    let encontrada = d.caracteristicas.find(
                        v => v.ID_CARACTERISTICA == c.id
                    );
                    c.valor = encontrada ? encontrada.VALOR : "";
                });


                // Espera catálogos solo si los necesitas para los selects
                await Promise.all([catProm, regProm]);

                // Asigna datos
                appModal.ID = _id;
                appModal.NOMBRE_CLIENTE = d.NOMBRE;
                appModal.CLAVE = d.CLAVE;
                appModal.RFC_CLIENTE = d.RFC;
                appModal.DIRECCION_CLIENTE = d.DIRECCION;
                appModal.TELEFONO_1_CLIENTE = d.TELEFONO_1;
                appModal.TELEFONO_2_CLIENTE = d.TELEFONO_2;
                appModal.EMAIL_CLIENTE = d.EMAIL;
                appModal.RAZON_SOCIAL_CLIENTE = d.RAZON_SOCIAL;
                appModal.BANCO_CLIENTE = d.BANCO;
                appModal.NO_CUENTA_CLIENTE = d.NO_CUENTA;
                appModal.CLABE_INTERBANCARIA_CLIENTE = d.CLABE_INTERBANCARIA;
                appModal.TITULAR_CLIENTE = d.TITULAR;
                appModal.ID_STATUS_CLIENTE = d.ID_STATUS_CLIENTE;
                appModal.etiquetas_seleccionadas = Array.isArray(d.ETIQUETAS) ? d.ETIQUETAS.map(e => e.ID) : [];

                // Asigna fiscales
                appModal.regimen_fiscal_elegido = d.CLAVE_REGIMEN_FISCAL ?? null;

                // Carga CFDI y domicilio en paralelo si ambos son necesarios
                await Promise.all([
                    appModal.regimen_fiscal_elegido ? appModal.get_all_CFDI_by_regimen() : Promise.resolve(),
                    (d.CLAVE_CODIGO_POSTAL && d.CLAVE_CODIGO_POSTAL.length === 5) ? appModal.get_domicilio_by_codigo_postal() : Promise.resolve()
                ]);

                appModal.cfdi_elegido = d.CLAVE_USO_CFDI ?? null;
                appModal.codigo_postal = d.CLAVE_CODIGO_POSTAL ?? '';
                appModal.CLAVE_COLONIA = d.CLAVE_COLONIA ?? null;
                appModal.VIALIDAD = d.VIALIDAD ?? '';
                appModal.NO_EXTERIOR = d.NO_EXTERIOR ?? '';
                appModal.NO_INTERIOR = d.NO_INTERIOR ?? '';
                appModal.TIPO_VIALIDAD = d.TIPO_VIALIDAD ?? '';
                appModal.ENTRE_CALLES = d.ENTRE_CALLES ?? '';
                appModal.desbloquear_elemento('#vue-modal-insertar-editar');
            },
            get_all_clientes: async function () {

                if (global_busqueda == null) {

                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/');
                    this.clientes = response.data.data;
                    appSearch.total_de_resultados = response.data.total;

                }
                else {
                    let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/?p=' + global_pagina + '&b=' + global_busqueda);
                    this.clientes = response.data.data;
                    appSearch.total_de_resultados = response.data.total;
                }

            },
            get_total_resultados: async function () {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/all_clientes/?busqueda=' + appSearch.busqueda);
                this.total_de_registros = parseInt(response.data.total);
                appSearch.total_de_resultados = this.total_de_registros;
                this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
            },

            filtrar_clientes: async function () {
                appModal.bloquear_elemento('body', '#000000', 0.2, null, "Cargando clientes...");

                let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/comercio/all_clientes/?pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&busqueda=${appSearch.busqueda}`);
                this.clientes = response.data.data;

                appModal.desbloquear_elemento('body');
            },

            ir_inicio: async function () {
                this.pagina_actual = 1;
                await this.get_total_resultados();
            },

            cambiar_cantidad_registros: async function () {
                appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                this.ir_inicio();
                await this.filtrar_clientes();
                appModal.desbloquear_elemento('body');
            },

            mover_pagina: async function (_p) {
                appModal.bloquear_elemento(document.body, '#000000', 0.2, null, null);
                this.pagina_actual = _p;
                await this.filtrar_clientes();
                appModal.desbloquear_elemento(document.body);
            },

            ver_detalles_cliente: function (_id_cliente, _operation) {
                // Crear una URL con los parámetros
                let url = `./?view=kubotix_comercio-cliente-perfil&operation=${_operation}&id_cliente=${_id_cliente}`;

                // Abrir una nueva ventana
                let newWindow = window.open(url, '_blank');

                // Esperar a que la nueva ventana se cargue y luego manipular su URL
                newWindow.addEventListener('load', () => {
                    // Crear un objeto URL para la nueva ventana
                    let newWindowUrl = new URL(newWindow.location);

                    // Eliminar los parámetros no deseados de la URL en la nueva ventana
                    newWindowUrl.searchParams.delete('operation');
                    newWindowUrl.searchParams.delete('id_cliente');

                    // Reemplazar la URL de la nueva ventana con la URL modificada
                    newWindow.history.replaceState(null, '', newWindowUrl.toString());
                });
            },

            eliminar_registro: function (_id) {
                let th = this;
                //Sweetalert2
                Swal.fire({
                    title: "¿Estás seguro qué deseas eliminar este registro?",
                    text: "Esta acción no se puede deshacer",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Si, deseo borrarlo"
                }).then(function (result) {
                    if (result.value) {
                        let send_data =
                        {
                            ID: _id
                        };
                        appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                        axios.put(GLOBAL_APISERVER + '/private/kubotix/comercio/eliminar/cliente/', send_data
                        ).then(function (response) {
                            appModal.desbloquear_elemento('body');
                            let respuesta = response.data;
                            if (response.data.response != "success") {
                                Swal.fire(
                                    {
                                        icon: 'error',
                                        title: 'Error ' + respuesta.data.CODIGO,
                                        text: respuesta.data.MENSAJE,
                                    }).then(result => {
                                        if (result.isConfirmed) {
                                            $("#vue-modal-insertar-editar").modal('hide');

                                            app.cambiar_cantidad_registros();
                                        }
                                    })
                            }
                            else {
                                Swal.fire({
                                    title: "¡Excelente!",
                                    text: "Registro eliminado",
                                    icon: "success",
                                    confirmButtonText: "aceptar"
                                }).then(result => {
                                    if (result.isConfirmed) {
                                        $("#vue-modal-insertar-editar").modal('hide');

                                        app.cambiar_cantidad_registros();
                                    }
                                })

                            }

                        })
                            .catch(function (error) {
                                Swal.fire(
                                    {
                                        icon: 'error',
                                        title: 'Error en el servicio',
                                        html: error + '<br> Contacte a soporte',
                                    }).then(result => {
                                        if (result.isConfirmed) {
                                            $("#vue-modal-insertar-editar").modal('hide');

                                            app.cambiar_cantidad_registros();
                                        }
                                    })
                            });
                    }
                });
            },
            format_date(_f) {
                if (_f) {
                    return moment(String(_f)).format('DD/MM/YYYY')
                }
            },
        },
    });
