axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.directive('select2-appsearch', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appSearch.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

Vue.directive('select2-appmodal', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        appModal.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        appModal.$forceUpdate();
      });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    }
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        busqueda: "",
        total_de_resultados: "",
        filtroBanco: "",
        bancos: [],
        filtroEstado: "",
        estados: [],

        FEATURE_LIBROTFS: false,
    },
    mounted: function () {
        this.get_all_bancos();
        this.get_all_estados();
        $('#vue-modal-insertar-editar').on('hidden.bs.modal', function () {
            appModal.limpiar_campos();
        });
    },
    methods: {
        buscar: async function () {
            appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
 
            app.ir_inicio();
            app.get_total_resultados(appSearch.filtroBanco, appSearch.filtroEstado, appSearch.busqueda);
            app.filtrar_proveedores();

            appModal.desbloquear_elemento('body');
        },

        get_all_bancos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_bancos/');
            this.bancos = response.data.data;

            for (i in this.bancos) {
                this.bancos[i].BANCO = this.bancos[i].BANCO.toUpperCase();
            }

            this.filtroBanco = "";
        },

        get_all_estados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_estados_mexico/');
            this.estados = response.data.data;
            this.filtroEstado = "";

            Vue.set(appModal, 'ESTADOS', response.data.data);
        },

        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.opcion = "insertar";

            $("#modal-titulo").html('Agregar proveedor');
            $("#vue-modal-insertar-editar").modal('show');

            $('#vue-modal-insertar-editar').on('shown.bs.modal', function () {
                $('#ESTADO').val('').trigger('change');
                $('#vue-modal-insertar-editar').off('shown.bs.modal');
            });
            $('#vue-modal-insertar-editar .nav-tabs .nav-link').removeClass('active');
            $('#vue-modal-insertar-editar .tab-content .tab-pane').removeClass('show active');
            $('#vue-modal-insertar-editar .nav-tabs .nav-link:first').addClass('active');
            $('#vue-modal-insertar-editar .tab-content .tab-pane:first').addClass('show active');
        },

        limpiar_filtros: function() {
            this.busqueda = "";
            this.filtroBanco = "";
            this.filtroEstado = "";
            $('#filtroBanco').val('').trigger('change');
            $('#filtroEstado').val('').trigger('change');
            this.buscar();
        }
    }
});

var app = new Vue({
    el: "#vue-content",
    data: {
        proveedores: [],
        total_de_registros: 0,
        total_de_paginas: null,

        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 50,

        pagina_actual: 1,

        FEATURE_LIBROTFS: false,
    },
    watch: {
            FEATURE_LIBROTFS(valor_nuevo, valor_anterior) {
                appSearch.FEATURE_LIBROTFS = valor_nuevo;
                appModal.FEATURE_LIBROTFS = valor_nuevo;
            },
        },
    mounted: function () {

        // Espera a que se actualize el DOM para realizar la carga inicial de los datos
        this.$nextTick(function () {
            this.get_total_resultados();
            this.filtrar_proveedores();
            this.get_configuraciones_generales();
        });

        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        $('[data-toggle="tooltip"]').tooltip();
        $('[data-toggle="popover"]').popover();

    },
    methods: {

        get_configuraciones_generales: async function () {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/permiso/permiso_instancia/');
                if (response.data.response == "success") {
                    this.FEATURE_LIBROTFS = response.data.data.FEATURE_LIBROTFS;
                }
            },
        get_total_resultados: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/?banco=' + appSearch.filtroBanco + '&estado=' + appSearch.filtroEstado + '&busqueda=' + appSearch.busqueda);

            this.total_de_registros = parseInt(response.data.total);
            appSearch.total_de_resultados = this.total_de_registros;

            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        shouldShowPopover: function(direccion) {
            return direccion.length > 30;
        },
        
        formatDireccion: function(direccion) {
            if (direccion.length > 30) {
                return direccion.substring(0, 30) + '...';
            } else {
                return direccion;
            }
        },

        // Consulta con parametros de busqueda y páginación
        filtrar_proveedores: async function () {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/all_proveedores/?banco=${appSearch.filtroBanco}&estado=${appSearch.filtroEstado}&busqueda=${appSearch.busqueda}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);

            this.proveedores = response.data.data;

            for (i in this.proveedores) {
                // convertir a mayusculas el banco excepto los campos null
                this.proveedores[i].BANCO = this.proveedores[i].BANCO ? this.proveedores[i].BANCO.toUpperCase() : null;
            }

            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_registros / this.cantidad_registros_elegida) : 1;
        },

        // Regresar a la primera página de la tabla, llamar al método al finalizar cada consulta
        ir_inicio: async function () {
            this.pagina_actual = 1;
            app.get_total_resultados();
        },

        // Filtra los registros mediante paginación al modificar el select de registros
        cambiar_cantidad_registros: async function () {
            appModal.bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio();
            appSearch.get_all_bancos();
            await this.filtrar_proveedores();

            appModal.desbloquear_elemento('body');
        },

        // Filtra los registros con los botones de paginación
        mover_pagina: async function (_p) {
            appModal.bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_proveedores();

            appModal.desbloquear_elemento('body');
        },

        show_modal_editar: async function (id) {
            appModal.limpiar_campos();

            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor_by_id/?id=' + id);

            appModal.ID = response.data.data.ID;
            appModal.NOMBRE = response.data.data.NOMBRE;
            appModal.CLAVE = response.data.data.CLAVE;
            appModal.RFC = response.data.data.RFC;
            appModal.DIRECCION = response.data.data.DIRECCION;
            appModal.TELEFONO_1 = response.data.data.TELEFONO_1;
            appModal.TELEFONO_2 = response.data.data.TELEFONO_2;
            appModal.EMAIL = response.data.data.EMAIL;
            appModal.RAZON_SOCIAL = response.data.data.RAZON_SOCIAL;
            appModal.BANCO = response.data.data.BANCO;
            appModal.NO_CUENTA = response.data.data.NO_CUENTA;
            appModal.CLABE_INTERBANCARIA = response.data.data.CLABE_INTERBANCARIA;
            appModal.TITULAR = response.data.data.TITULAR;
            appModal.ESTADO = response.data.data.ENTIDAD_FEDERATIVA;
            appModal.DESCUENTO_BASE = response.data.data.DESCUENTO_BASE;
            appModal.DIAS_CONSIGNACION = response.data.data.DIAS_CONSIGNACION;
            appModal.opcion = "editar";

            await appModal.get_all_editoriales_disponibles();
            await appModal.get_editoriales_vinculadas(id);

            $("#modal-titulo").html('Editar proveedor');
            $("#vue-modal-insertar-editar").modal('show');

            $('#vue-modal-insertar-editar').on('shown.bs.modal', function () {
                $('#ESTADO').val(appModal.ESTADO).trigger('change');
                $('#vue-modal-insertar-editar').off('shown.bs.modal');
            });
            $('#vue-modal-insertar-editar .nav-tabs .nav-link').removeClass('active');
            $('#vue-modal-insertar-editar .tab-content .tab-pane').removeClass('show active');
            $('#vue-modal-insertar-editar .nav-tabs .nav-link:first').addClass('active');
            $('#vue-modal-insertar-editar .tab-content .tab-pane:first').addClass('show active');
        },

        ver_detalles_proveedor: function(_id_proveedor, _operation)
        {
             // Crear una URL con los parámetros
             let url = `./?view=kubotix_compras-proveedor-perfil&operation=${_operation}&id_proveedor=${_id_proveedor}`;
            
             // Abrir una nueva ventana
             let newWindow = window.open(url, '_blank');
             
             // Esperar a que la nueva ventana se cargue y luego manipular su URL
             newWindow.addEventListener('load', () => 
             {
                 // Crear un objeto URL para la nueva ventana
                 let newWindowUrl = new URL(newWindow.location);
                 
                 // Eliminar los parámetros no deseados de la URL en la nueva ventana
                 newWindowUrl.searchParams.delete('operation');
                 newWindowUrl.searchParams.delete('id_proveedor');
                 
                 // Reemplazar la URL de la nueva ventana con la URL modificada
                 newWindow.history.replaceState(null, '', newWindowUrl.toString());
             });
        },

        eliminar_registro: function (id) {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar este registro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then(function (result) {
                if (result.value) {
                    let data = {
                        ID: id
                    };
                    appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                    axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/eliminar/', data).then(function (response) {
                        appModal.desbloquear_elemento('body');
                        let respuesta = response.data;

                        if (respuesta.response === "success") {
                            Swal.fire({
                                title: "¡Eliminado!",
                                text: "El registro se ha eliminado",
                                icon: "success",
                                confirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    app.cambiar_cantidad_registros();
                                }
                            })
                        }
                        else {
                            Swal.fire({
                                title: "Error " + respuesta.data.CODIGO,
                                text: respuesta.data.MENSAJE,
                                icon: "error",
                                confirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    app.cambiar_cantidad_registros();
                                }
                            })
                        }

                    }).catch(function (error) {
                        Swal.fire({
                            title: "Error",
                            text: error,
                            icon: "error",
                            confirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                app.cambiar_cantidad_registros();
                            }
                        })
                    });
                }
            });

        },
    }
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    vuetify: new Vuetify(),
    data: {
        opcion: "",
        ID: "",
        NOMBRE: "",
        CLAVE:"",
        RFC: "",
        DIRECCION: "",
        TELEFONO_1: "",
        TELEFONO_2: "",
        EMAIL: "",
        RAZON_SOCIAL: "",
        BANCO: "",
        NO_CUENTA: "",
        CLABE_INTERBANCARIA: "",
        TITULAR: "",
        ESTADO: "",
        ESTADOS: [],
        DESCUENTO_BASE: "",
        DIAS_CONSIGNACION: "",
        editoriales_vinculadas: [],
        editoriales_disponibles: [],
        nueva_editorial: "",

        FEATURE_LIBROTFS: false,
    },
    mounted: function () {
    },
    methods: {
        limpiar_campos: function () {
            this.ID = "";
            this.NOMBRE = "";
            this.CLAVE = "";
            this.RFC = null;
            this.DIRECCION = null;
            this.TELEFONO_1 = null;
            this.TELEFONO_2 = null;
            this.EMAIL = null;
            this.RAZON_SOCIAL = null;
            this.BANCO = null;
            this.NO_CUENTA = null;
            this.CLABE_INTERBANCARIA = null;
            this.TITULAR = "";
            this.ESTADO = "";
            this.DESCUENTO_BASE = "";
            this.DIAS_CONSIGNACION = "";
            this.editoriales_vinculadas = [];
            this.editoriales_disponibles = [];
            this.nueva_editorial = "";

            $('#ESTADO').val('').trigger('change');
        },

        // Comprueba que no existan campos vacios o con información erronea
        comprobar_form: function () {
            const chars_permitidos = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '+', '-', '(', ')', ' ', 'Backspace'];
            const email_permitido = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Expresión regular de un email

            let errors = [];

            let data = {
                NOMBRE: this.NOMBRE,
                CLAVE: this.CLAVE,
                RFC: this.RFC,
                DIRECCION: this.DIRECCION,
                TELEFONO_1: this.TELEFONO_1,
                TELEFONO_2: this.TELEFONO_2,
                EMAIL: this.EMAIL,
                RAZON_SOCIAL: this.RAZON_SOCIAL,
                BANCO: this.BANCO,
                NO_CUENTA: this.NO_CUENTA,
                CLABE_INTERBANCARIA: this.CLABE_INTERBANCARIA,
                TITULAR: this.TITULAR,
                ESTADO: this.ESTADO
            };

            if(this.FEATURE_LIBROTFS)
            {
                data.DESCUENTO_BASE = this.DESCUENTO_BASE;
                data.DIAS_CONSIGNACION = this.DIAS_CONSIGNACION;
            }
            
            // Comprueba que ningún campo sea nulo o este vacio a excepción del TELEFONO_2
            // Si TELEFONO_2 no es nulo entonces evalua que los caracteres ingresados sean correctos
            // Tambien se omiten algunos campos para evaluarlos de forma independiente más adelante
            for (let [key, value] of Object.entries(data)) {
                if ((value === null || !value.trim()) && !['RAZON_SOCIAL','DIRECCION','BANCO','RFC', 'EMAIL', 'TELEFONO_1', 'TELEFONO_2', 'NO_CUENTA', 'CLABE_INTERBANCARIA', 'ESTADO', 'DIAS_CONSIGNACION','DESCUENTO_BASE'].includes(key)) {
                    errors.push(key + " es obligatorio.");
                }

                if (key === 'TELEFONO_2' && value) {
                    if (!value.trim()) {
                        this.TELEFONO_2 = "";
                        data[key] = "";
                    }
                    else {
                        let chars_telefono_2 = value.split('');

                        if (chars_telefono_2.some(char => !chars_permitidos.includes(char))) {
                            errors.push("TELEFONO_2 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                        }
                    }
                }
                // evaluamos data para que los campos vacios sean null pero el campo banco no
                if (value === "") {
                    data[key] = null;
                }
            }
            // Evalua que RFC solo pueda contener numeros y letras, siempre y cuando no sea nulo o vacio
            if ((data.RFC && data.RFC.trim() !== '' && !(/^[a-zA-Z0-9]+$/.test(data.RFC)))) {
                errors.push("El RFC no es valido, asegurese de solo ingresar números y letras.");
            }
            
                // Evalua que TELEFONO_1 solo pueda contener numeros simpre y cuando no sea nulo o vacio
                if (data.TELEFONO_1 && data.TELEFONO_1.trim() !== '') {
                    let chars_telefono_1 = data.TELEFONO_1.split('');
                    
                    if (chars_telefono_1.some(char => !chars_permitidos.includes(char))) {
                        errors.push("TELEFONO_1 no es valido, asegurese de solo ingresar números o los caracteres permitidos.");
                    }
                }
                // Evalua que EMAIL respete la expresión regular, siempre y cuando no sea nulo o vacio
                if ((data.EMAIL && data.EMAIL.trim() !== '' && !email_permitido.test(data.EMAIL))) {
                    errors.push("El EMAIL ingresado no es valido.");
                } 
            

            // Evalua que NO_CUENTA solo pueda contener numeros simpre y cuando no sea nulo o vacio
            //Si NO_CUENTA es diferente de nulo o vacio el campo BANCO es obligatorio
            if ((data.NO_CUENTA && data.NO_CUENTA.trim() !== '' && !(/^[0-9]+$/.test(data.NO_CUENTA)))) {
                errors.push("El NUMERO_CUENTA ingresado no es valido.");
            }
            if (data.NO_CUENTA && data.NO_CUENTA.trim() !== '' && (data.BANCO === null || !data.BANCO.trim())) {
                errors.push("Llene el campo BANCO asignado al NUMERO_CUENTA.");
            }

            // Evalua que CLABE_INTERBANCARIA solo pueda contener numeros simpre y cuando no sea nulo o vacio, Y si NO_CUENTA es nulo o vacio
            // Si NO_CUENTA es nulo o vacio el campo CLABE_INTERBANCARIA es obligatorio
            if ((data.CLABE_INTERBANCARIA && data.CLABE_INTERBANCARIA.trim() !== '' && !(/^[0-9]+$/.test(data.CLABE_INTERBANCARIA)))) {
                errors.push("La CLABE_INTERBANCARIA ingresada no es valida.");
            }

            // Si se encuentran errores se construye un string con cada error y detiene el proceso.
            if (errors.length > 0) {
                let errorString = "<strong>Por favor, corrija los siguientes campos:</strong><br>" + errors.map(error => ` - ${error}<br>`).join("");
                toastr.warning(errorString);
                return false;
            }

            this.guardar(data);
        },

        // se maneja con @input desde la vista
        comprobar_clave: function (event) {
            // Convierte el valor a mayúsculas
            this.CLAVE = this.CLAVE.toUpperCase();
            // Elimina caracteres no permitidos
            this.CLAVE = this.CLAVE.replace(/[^A-Z0-9]/g, '');
            // Limita la longitud máxima a 3 caracteres
            this.CLAVE = this.CLAVE.slice(0, 20);
        },

        comprobar_rfc: function (event) {
            const permitidos = ['ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^[a-zA-Z0-9]$/.test(event.key)) {
                event.preventDefault();
            }
        },

        comprobar_numero: function (event) {
            const permitidos = ['ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },

        comprobar_telefono: function (event) {
            const permitidos = ['+', '-', '(', ')', ' ', 'ArrowLeft', 'ArrowRight', 'Backspace', 'Tab'];
            const presionado = event.key;

            if (!permitidos.includes(presionado) && !event.ctrlKey && !/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        },

        comprobar_descuento_keydown(event) {
            const permitidos = ['ArrowLeft','ArrowRight','Backspace','Tab','Delete','Home','End'];
            const key = event.key;

            // permitir navegación / borrar
            if (permitidos.includes(key)) return;

            // permitir combinaciones Ctrl/Meta comunes (Ctrl+A, C, V, X)
            if (event.ctrlKey || event.metaKey) {
            if (!['a','c','v','x'].includes(key.toLowerCase())) {
                event.preventDefault();
            }
            return;
            }

            // permitir dígitos y punto
            if (/^\d$/.test(key) || key === '.') return;

            event.preventDefault();
        },

        // normaliza en cada input: limpia caracteres, limita decimales, y clampa a [0,100]
        normalizar_descuento(event) {
            let raw = event.target.value || '';

            // normalizar coma a punto y eliminar chars no numéricos salvo el punto
            raw = raw.replace(',', '.').replace(/[^0-9.]/g, '');

            // conservar sólo el primer punto si el usuario escribió varios
            const firstDot = raw.indexOf('.');
            if (firstDot !== -1) {
            raw = raw.slice(0, firstDot + 1) + raw.slice(firstDot + 1).replace(/\./g, '');
            }

            // limitar decimales a 2 si hay punto
            if (raw.includes('.')) {
            const partes = raw.split('.');
            partes[1] = partes[1].slice(0, 2);
            raw = partes[0] + '.' + partes[1];
            }

            // evitar valores vacíos extraños
            if (raw === '' || raw === '.') {
            this.DESCUENTO_BASE = raw;
            return;
            }

            // parsear y clamar
            let num = parseFloat(raw);
            if (isNaN(num)) {
            this.DESCUENTO_BASE = '';
            return;
            }
            if (num < 0) num = 0;
            if (num > 100) {
            // forzamos 100 si el usuario entra >100
            this.DESCUENTO_BASE = '100';
            return;
            }

            // mantener la forma que el usuario está escribiendo (p. ej "12." o "12.3")
            // si raw termina con punto lo dejamos así; si tiene decimales los dejamos hasta 2
            if (raw.endsWith('.')) {
            this.DESCUENTO_BASE = String(Math.trunc(num)) + '.';
            } else {
            // evita "001" -> dejamos sin ceros a la izquierda
            // si hay parte decimal mostramos tal cual (ya limitada a 2)
            if (raw.includes('.')) {
                const partes = raw.split('.');
                // eliminar ceros a la izquierda del entero (pero dejar "0" si es 0)
                partes[0] = String(parseInt(partes[0], 10));
                if (partes[0] === 'NaN') partes[0] = '0';
                this.DESCUENTO_BASE = partes[0] + '.' + partes[1];
            } else {
                this.DESCUENTO_BASE = String(Math.trunc(num));
            }
            }
        },

        // manejar pegado: simulamos el resultado y validamos
        handlePasteDescuento(event) {
            event.preventDefault();
            const paste = (event.clipboardData || window.clipboardData).getData('text') || '';
            const pasteClean = paste.replace(',', '.').replace(/[^0-9.]/g, '');
            const el = event.target;
            const value = el.value || '';
            const start = el.selectionStart || 0;
            const end = el.selectionEnd || 0;

            let result = value.substring(0, start) + pasteClean + value.substring(end);

            // normalizar resultado (igual que arriba)
            result = result.replace(',', '.').replace(/[^0-9.]/g, '');
            const firstDot = result.indexOf('.');
            if (firstDot !== -1) {
            result = result.slice(0, firstDot + 1) + result.slice(firstDot + 1).replace(/\./g, '');
            }
            if (result.includes('.')) {
            const partes = result.split('.');
            partes[1] = partes[1].slice(0, 2);
            result = partes[0] + '.' + partes[1];
            }
            if (result === '' || result === '.') {
            this.DESCUENTO_BASE = result;
            return;
            }
            let num = parseFloat(result);
            if (isNaN(num)) {
            this.DESCUENTO_BASE = '';
            return;
            }
            if (num > 100) num = 100;
            if (num < 0) num = 0;

            // si el resultado tiene decimales, respetarlos hasta 2
            if (result.includes('.')) {
            const p = result.split('.');
            this.DESCUENTO_BASE = String(parseInt(p[0], 10) || 0) + '.' + p[1];
            } else {
            this.DESCUENTO_BASE = String(Math.trunc(num));
            }
        },

        // en blur formateamos y dejamos máximo 2 decimales (sin ceros sobrantes)
        validar_descuento_blur(event) {
            let val = String(this.DESCUENTO_BASE || '').replace(',', '.');

            if (val === '' || val === '.') {
            this.DESCUENTO_BASE = '';
            return;
            }

            // parsear
            let n = parseFloat(val);
            if (isNaN(n) || n < 0) {
            this.DESCUENTO_BASE = '';
            return;
            }
            if (n > 100) n = 100;

            // quitar ceros innecesarios, pero mantener hasta 2 decimales si existen
            if (Number.isInteger(n)) {
            this.DESCUENTO_BASE = String(Math.trunc(n));
            } else {
            // toFixed(2) y luego parseFloat para quitar ceros sobrantes
            this.DESCUENTO_BASE = String(parseFloat(n.toFixed(2)));
            }
        },

        comprobar_dias: function (event) {
            const permitidos = ['ArrowLeft', 'ArrowRight', 'Backspace', 'Tab', 'Delete', 'Home', 'End'];
            const key = event.key;
            const valor = event.target.value;
            const selectionStart = event.target.selectionStart;

            // Permitir teclas especiales
            if (permitidos.includes(key)) return;

            // Permitir Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            if (event.ctrlKey || event.metaKey) return;

            // Permitir solo dígitos 0-9
            if (!/^\d$/.test(key)) {
                event.preventDefault();
                return;
            }

            // Permitir 0 si el campo está vacío
            if (valor === '' && key === '0') {
                return;
            }

            // No permitir 0 al inicio si ya hay texto y el primer carácter no es 0
            if (selectionStart === 0 && valor.length > 0 && key === '0' && valor[0] !== '0') {
                event.preventDefault();
                return;
            }
        },

        validar_dias_blur: function(event) {
            let valor = parseInt(event.target.value);
            if (isNaN(valor) || valor < 0) {
                this.DIAS_CONSIGNACION = '';
            }
        },

        guardar: function (data) {
            if (this.opcion == "insertar") {
                appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                axios.post(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/', data).then(function (response) {
                    appModal.desbloquear_elemento('body');
                    let respuesta = response.data;

                    if (respuesta.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Registro insertado",
                            icon: "success",
                            confirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#vue-modal-insertar-editar").modal('hide');
                                app.cambiar_cantidad_registros();
                            }
                        });
                    }
                    else {
                        Swal.fire({
                            title: "Error " + respuesta.data.CODIGO,
                            text: respuesta.data.MENSAJE,
                            icon: "error",
                            confirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#vue-modal-insertar-editar").modal('hide');
                                app.cambiar_cantidad_registros();
                            }
                        });
                    }
                }).catch(function (error) {
                    Swal.fire({
                        title: "Error",
                        text: error,
                        icon: "error",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            app.cambiar_cantidad_registros();
                        }
                    })
                });
            }
            else if (this.opcion == "editar") {
                data.ID = this.ID;
                appModal.bloquear_elemento('body', '#000000', 0.2, null, null);
                axios.put(GLOBAL_APISERVER + '/private/kubotix/compras/proveedor/', data).then(function (response) {
                    appModal.desbloquear_elemento('body');
                    let respuesta = response.data;

                    if (respuesta.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Registro actualizado",
                            icon: "success",
                            confirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#vue-modal-insertar-editar").modal('hide');
                                app.cambiar_cantidad_registros();
                            }
                        })
                    }
                    else {
                        Swal.fire({
                            title: "Error " + respuesta.data.CODIGO,
                            text: respuesta.data.MENSAJE,
                            icon: "error",
                            confirmButtonText: "aceptar"
                        }).then(result => {
                            if (result.isConfirmed) {
                                $("#vue-modal-insertar-editar").modal('hide');
                                app.cambiar_cantidad_registros();
                            }
                        });
                    }
                }).catch(function (error) {
                    Swal.fire({
                        title: "Error",
                        text: error,
                        icon: "error",
                        confirmButtonText: "aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            app.cambiar_cantidad_registros();
                        }
                    })
                });
            }

            app.ir_inicio();
        },

        bloquear_elemento: function (_obj, _overlayColor, _opacity, _state, _message) //Método para bloquear cualquier elemento html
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

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function (_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },

        get_all_editoriales_disponibles: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_editoriales/');
            if(response.data.response == "success" || response.data.response == "ok")
            {
                let editoriales_vinculadas_ids = this.editoriales_vinculadas.map(e => e.ID_EDITORIAL);
                this.editoriales_disponibles = response.data.data.filter(e => {
                    let id_editorial = e.ID_EDITORIAL || e.ID;
                    return !editoriales_vinculadas_ids.includes(id_editorial);
                });
            }
        },

        get_editoriales_vinculadas: async function(id_proveedor)
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/compras/editoriales_proveedor/obtener_editoriales/?id_proveedor=${id_proveedor}`);
            if(response.data.response == "success")
            {
                this.editoriales_vinculadas = response.data.data;
                await this.get_all_editoriales_disponibles();
            }
        },

        vincular_editorial: async function()
        {
            if(!this.nueva_editorial)
            {
                toastr.error('Debes seleccionar una editorial');
                return;
            }

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/compras/editoriales_proveedor/vincular_editorial/', {
                ID_PROVEEDOR: this.ID,
                ID_EDITORIAL: this.nueva_editorial
            });

            if(response.data.response == "success")
            {
                toastr.success(response.data.title || "Editorial vinculada correctamente");
                this.nueva_editorial = "";
                await this.get_editoriales_vinculadas(this.ID);
            }
            else
            {
                toastr.error(response.data.message || "Error al vincular editorial");
            }
        },

        desvincular_editorial: function(id_editorial)
        {
            let self = this;
            Swal.fire(
            {
                title: "¿Estás seguro?",
                text: "Se desvinculará esta editorial",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, desvincular",
                cancelButtonText: "Cancelar"
            }).then(async (result) =>
            {
                if(result.isConfirmed)
                {
                    let response = await axios.delete(GLOBAL_APISERVER + `/private/kubotix/compras/editoriales_proveedor/desvincular_editorial/?id_proveedor=${self.ID}&id_editorial=${id_editorial}`);
                    
                    if(response.data.response == "success")
                    {
                        toastr.success(response.data.title || "Editorial desvinculada correctamente");
                        await self.get_editoriales_vinculadas(self.ID);
                    }
                    else
                    {
                        toastr.error(response.data.message || "Error al desvincular editorial");
                    }
                }
            });
        },

    }
});
