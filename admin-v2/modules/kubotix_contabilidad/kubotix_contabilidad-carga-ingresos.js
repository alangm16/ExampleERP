axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        total_de_resultados: 0,
        btn_cargar_visible: true,
        btn_guardar_visible: false,
        btn_guardar_enabled: false,
        lista_primaria: [],
        lista_secundaria: [],
        categorias_ingresos: []
    },
    updated() {
        this.$nextTick(() => {
            $('[data-toggle="tooltip"]').tooltip('dispose');
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    mounted: function () {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.get_all_categorias();
    },
    methods: {
        abrir_modal_wizard: function()
        {
            $("#modal-titulo").html('Carga de ingresos');
            $("#vue-modal-wizard").modal('show');
        },
        get_all_categorias: async function() 
        {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
                this.lista_primaria = response.data.data.filter(categoria => categoria.TIPO === 'INGRESO' && categoria.ORDEN === "1");
                this.lista_secundaria = response.data.data.filter(categoria => categoria.TIPO === 'INGRESO' && categoria.ORDEN === "2");     
            }
            catch (error) {
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al obtener datos:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        },
        guardar: async function() {
            let th = this;
            if (app.ingresos_cargar.length === 0)
                return toastr.error("No hay ingresos para guardar");
            bloquear_elemento('body', '#000000', 0.2, null, "Preparando datos para guardar, ");        
            let data = {
                INGRESOS_REGISTRO: app.ingresos_cargar,
            };

            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/carga_masiva/', data);

            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                onClose: function() {
                    window.location.href = "./?view=kubotix_contabilidad-ingresos";
                    window.history.pushState(null, null, "./"); // Evita que pueda regresar a esta página después de redirigir y obligar a que recargue
                }
            }); 
            desbloquear_elemento('body');
        },
        cancelar: function() {
            this.total_de_resultados = 0;
            this.btn_cargar_visible = true;
            this.btn_guardar_visible = false;
            this.btn_guardar_enabled = false;
            app.ingresos_x_procesar = [];
            app.ingresos_en_lista = [];
            app.ingresos_cargar = [];
            app.productos_registrar_categoria = [];
            // Reiniciar el dropzone
            appModalWizard.progreso = 0;
            appModalWizard.file_name = '';
            appModalWizard.num_steps = 1;
            appSearch.proveedor = '';
            appModalWizard.dropzone_excel.removeAllFiles();
            appModalWizard.dropzone_excel.enable();
            appModalWizard.resetWizard();
        },
    }
});

var app = new Vue({
    el: '#vue-content',
    data: 
    {
        ingresos_x_procesar:[],
        ingresos_en_lista: [],
        ingresos_cargar:[],
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        CNT_GRL_PERMISO_MOV_HISTORICOS: false,
    },
    watch:
    {
        ingresos_cargar: {
            handler: function(productos) {
                appSearch.total_de_resultados = productos.length;
            },
            deep: true
        },
    },
    mounted: function()
    {
        this.get_configuraciones_generales();
    },
    methods: {
        get_configuraciones_generales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/permisos_contabilidad/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = response.data.data.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR?? false;
                appModalWizard.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR;
            }
            else
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
                appModalWizard.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
            }

            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/cuentas/modificar_movimientos_historicos/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_MOV_HISTORICOS = response.data.data.CNT_GRL_PERMISO_MOV_HISTORICOS;
                appModalWizard.CNT_GRL_PERMISO_MOV_HISTORICOS = this.CNT_GRL_PERMISO_MOV_HISTORICOS;
            }
            else
            {
                this.CNT_GRL_PERMISO_MOV_HISTORICOS = false;
                appModalWizard.CNT_GRL_PERMISO_MOV_HISTORICOS = false;
            }
        },
        //Tratamiento de incidencias referentes a columnas requeridas 
        modal_capturar_codigo: async function(index_producto, index_incidencia, ingreso)
        {
            appModalCodigo.limpiar_modal();
            appModalCodigo.index_producto = index_producto;
            appModalCodigo.index_incidencia = index_incidencia;
            appModalCodigo.ingreso = ingreso;
            $("#vue-modal-capturar-codigo").modal('show');
        },
        fix_codigo: function(index_producto, index_incidencia, _sku) 
        {
            apms = appModalCodigo;
            this.ingresos_en_lista[apms.index_producto].INCIDENCIAS[apms.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apms.index_producto].INCIDENCIAS[apms.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apms.index_producto].REFERENCIA = _sku;
            this.redefinir_filas();
            $("#vue-modal-capturar-codigo").modal('hide');
        },
        modal_capturar_monto: async function(index_producto, index_incidencia, ingreso)
        {
            appModalMonto.limpiar_modal();
            appModalMonto.index_producto = index_producto;
            appModalMonto.index_incidencia = index_incidencia;
            appModalMonto.ingreso = ingreso;
            $("#vue-modal-capturar-monto").modal('show');
        },
        fix_monto: function(index_producto, index_incidencia, _monto) 
        {
            apmm = appModalMonto;
            this.ingresos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmm.index_producto].MONTO = _monto;
            this.redefinir_filas();
            $("#vue-modal-capturar-monto").modal('hide');
        },
        modal_capturar_forma: async function(index_producto, index_incidencia, ingreso)
        {
            appModalForma.limpiar_modal();
            appModalForma.index_producto = index_producto;
            appModalForma.index_incidencia = index_incidencia;
            appModalForma.ingreso = ingreso;
            $("#vue-modal-capturar-forma").modal('show');
        },
        fix_forma: function(index_producto, index_incidencia, _forma) 
        {
            apmm = appModalForma;
            this.ingresos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmm.index_producto].INCIDENCIAS[apmm.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmm.index_producto].FORMA = _forma;
            this.redefinir_filas();
            $("#vue-modal-capturar-forma").modal('hide');
        },
        modal_capturar_cantidad: async function(index_producto, index_incidencia, ingreso)
        {
            appModalCantidad.limpiar_modal();
            appModalCantidad.index_producto = index_producto;
            appModalCantidad.index_incidencia = index_incidencia;
            appModalCantidad.ingreso = ingreso;
            $("#vue-modal-capturar-descripcion").modal('show');
        },

        fix_cantidad: function(index_producto, index_incidencia, _cantidad) //Método para arreglar la incidencia de descripción
        {
            apmc = appModalCantidad;
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmc.index_producto].DESCRIPCION = _cantidad;
            this.redefinir_filas();
            $("#vue-modal-capturar-descripcion").modal('hide');
        },  
        modal_capturar_primera_cat: async function(index_producto, index_incidencia, ingreso)
        {
            appModalPrimeraCat.limpiar_modal();
            appModalPrimeraCat.index_producto = index_producto;
            appModalPrimeraCat.index_incidencia = index_incidencia;
            appModalPrimeraCat.ingreso = ingreso;
            $("#vue-modal-capturar-primera-categoria").modal('show');
        },
        fix_primera_cat: function(index_producto, index_incidencia, _primeraCat) 
        {
            apmc = appModalPrimeraCat;
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmc.index_producto].ID_CATEGORIA_PRIMARIA = _primeraCat.ID;
            this.ingresos_en_lista[apmc.index_producto].CATEGORIA_PRIMARIA = _primeraCat.NOMBRE_CATEGORIA;
            this.redefinir_filas();
            $("#vue-modal-capturar-primera-categoria").modal('hide');
        },
        modal_capturar_segunda_cat: async function(index_producto, index_incidencia, ingreso)
        {
            appModalSegundaCat.limpiar_modal();
            appModalSegundaCat.index_producto = index_producto;
            appModalSegundaCat.index_incidencia = index_incidencia;
            appModalSegundaCat.ingreso = ingreso;
            $("#vue-modal-capturar-segunda-categoria").modal('show');
        },
        fix_segunda_cat: function(index_producto, index_incidencia, _segundaCat) 
        {
            apmc = appModalSegundaCat;
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmc.index_producto].INCIDENCIAS[apmc.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmc.index_producto].ID_CATEGORIA_SECUNDARIA = _segundaCat.ID;
            this.ingresos_en_lista[apmc.index_producto].CATEGORIA_SECUNDARIA = _segundaCat.NOMBRE_CATEGORIA;
            this.redefinir_filas();
            $("#vue-modal-capturar-segunda-categoria").modal('hide');
        },
        modal_capturar_fecha: async function(index_producto, index_incidencia, ingreso)
        {
            appModalFecha.limpiar_modal();
            appModalFecha.index_producto = index_producto;
            appModalFecha.index_incidencia = index_incidencia;
            appModalFecha.ingreso = ingreso;
            appModalFecha.fecha = ingreso.FECHA;
            $("#vue-modal-capturar-fecha-movimiento").modal('show');
        },
        fix_fecha: function(index_producto, index_incidencia, _fecha)
        {
            apmf = appModalFecha;
            this.ingresos_en_lista[apmf.index_producto].INCIDENCIAS[apmf.index_incidencia].CLASS = "fixed-row";
            this.ingresos_en_lista[apmf.index_producto].INCIDENCIAS[apmf.index_incidencia].RESUELTO = true;
            this.ingresos_en_lista[apmf.index_producto].FECHA = _fecha;
            this.redefinir_filas();
            $("#vue-modal-capturar-fecha-movimiento").modal('hide');
        },
        descartar_registro: function(index_producto) 
        {
            this.ingresos_en_lista[index_producto].INCIDENCIAS = this.ingresos_en_lista[index_producto].INCIDENCIAS.map((incidencia) => {
                return {
                    ...incidencia,
                    CLASS: 'fixed-row',
                    RESUELTO: true,
                    CODIGO: 0,
                };
            });
            this.ingresos_en_lista[index_producto].RESUELTO = true;
            this.redefinir_filas();
        },
        redefinir_filas: function() {
            this.ingresos_cargar = [];
            let todo_ok = true;
        
            for (let producto of this.ingresos_en_lista) {
                let incidencia = producto.INCIDENCIAS.find((i) => i.CLASS === "danger-row");
                if (!incidencia) {
                    producto.RESUELTO = true;
                    incidencia = { CLASS: 'success-row' }; 
                }
                producto.INCIDENCIA_GENERAL = incidencia.CLASS;
                let resuelto = true;

                for (let i = 0; i < producto.INCIDENCIAS.length; i++) {
                    resuelto &= producto.INCIDENCIAS[i].RESUELTO;
                }
        
                if (resuelto) {
                    producto.RESUELTO = true;
                    let prod = producto.INCIDENCIAS.find((i) => i.CODIGO === 0);
                    if (!prod) {
                        this.ingresos_cargar.push(producto);
                    }
                    
                }
                todo_ok &= producto.RESUELTO;
            }
            appSearch.btn_guardar_enabled = todo_ok;
        },
        procesar_productos: async function() //Método inicial de procesamiento de los registros del EXCEL
        {
            const CODIGO_INCIDENCIA = {
                TODO_BIEN: 1,
                MONTO_NO_ENCONTRADO: 2,
                /* Nuevas incidencias */
                REFERENCIA_VACIA: 3,
                DESCRIPCION_VACIA: 4,
                // MONTO_NO_ENCONTRADO: 4,
                FORMA_NO_ENCONTRADA: 5,
                CATEGORIA_1_VACIA: 6,
                CATEGORIA_2_VACIA: 7,
                FECHA_VACIA: 8,
            };
            bloquear_elemento('body', '#000000', 0.2, null, "Espere por favor, estamos procesando el archivo.");

            const FORMA_INGRESOS = ["TRANSFERENCIA", "EFECTIVO", "DEPOSITO"];
            
            for (let producto of this.ingresos_x_procesar) {
                let producto_procesado = { ...producto };
                producto_procesado.RESUELTO = false;
                producto_procesado.INCIDENCIAS = [];
    
                if (!producto_procesado.REFERENCIA || producto_procesado.REFERENCIA.trim() === "" || producto_procesado.REFERENCIA === "undefined") 
                {
                    producto_procesado.INCIDENCIAS.push({ REFERENCIA: CODIGO_INCIDENCIA.REFERENCIA_VACIA, CLASS: "danger-row", MENSAJE: "Referencia no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_codigo, TEXTO_ITEM: "Capturar referencia" });
                }
                
                if (!producto_procesado.DESCRIPCION || producto_procesado.DESCRIPCION.trim() === "" || producto_procesado.DESCRIPCION === "undefined") 
                {
                    producto_procesado.INCIDENCIAS.push({ DESCRIPCION: CODIGO_INCIDENCIA.DESCRIPCION_VACIA, CLASS: "danger-row", MENSAJE: "Descripción vacía", RESUELTO: false, EVENTO: this.modal_capturar_cantidad, TEXTO_ITEM: "Capturar descripción" });
                }

                if (!producto_procesado.MONTO || producto_procesado.MONTO.trim() === "" || producto_procesado.MONTO === "undefined") 
                {
                    producto_procesado.INCIDENCIAS.push({ CODIGO: CODIGO_INCIDENCIA.MONTO_NO_ENCONTRADO, CLASS: "danger-row", MENSAJE: "Monto no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_monto, TEXTO_ITEM: "Capturar monto" });
                }

                if (!producto_procesado.FORMA || producto_procesado.FORMA.trim() === "" || producto_procesado.FORMA === "undefined" ) 
                {
                    producto_procesado.INCIDENCIAS.push({ FORMA: CODIGO_INCIDENCIA.FORMA_NO_ENCONTRADA, CLASS: "danger-row", MENSAJE: "Forma no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_forma, TEXTO_ITEM: "Capturar forma"});
                }
                else 
                {
                    let forma_encontrada = false;
                    FORMA_INGRESOS.forEach(forma_revisar => {
                        if(producto_procesado.FORMA === forma_revisar) 
                        {
                            forma_encontrada = true;
                        }
                    });
                    if (!forma_encontrada) 
                    {
                        producto_procesado.INCIDENCIAS.push({ FORMA: CODIGO_INCIDENCIA.FORMA_NO_ENCONTRADA, CLASS: "danger-row", MENSAJE: "Forma no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_forma, TEXTO_ITEM: "Capturar forma"});
                    }
                }
                if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
                {
                    if (!producto_procesado.CATEGORIA_PRIMARIA || producto_procesado.CATEGORIA_PRIMARIA.trim() === "" || producto_procesado.CATEGORIA_PRIMARIA === "undefined") 
                    {
                        producto_procesado.ID_CATEGORIA_PRIMARIA = null;
                        producto_procesado.INCIDENCIAS.push({ CATEGORIA_PRIMARIA: CODIGO_INCIDENCIA.CATEGORIA_1_VACIA, CLASS: "danger-row", MENSAJE: "Categoría primaria no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_primera_cat, TEXTO_ITEM: "Capturar categoría primaria"});
                    } 
                    else 
                    {
                        let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/categoria/nombre_categoria/?NOMBRE_CATEGORIA=' + producto_procesado.CATEGORIA_PRIMARIA + '&TIPO=INGRESO&ORDEN=1');
                        
                        if(response.data.response === 'success')
                        {
                            producto_procesado.ID_CATEGORIA_PRIMARIA = response.data.data.ID;
                            producto_procesado.CATEGORIA_PRIMARIA = response.data.data.NOMBRE_CATEGORIA;
                        }
                        else
                        {
                            producto_procesado.INCIDENCIAS.push({ CATEGORIA_PRIMARIA: CODIGO_INCIDENCIA.CATEGORIA_1_VACIA, CLASS: "danger-row", MENSAJE: "Nombre de categoría primaria no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_primera_cat, TEXTO_ITEM: "Capturar categoría primaria"});
                        }
                    }
    
                    if (!producto_procesado.CATEGORIA_SECUNDARIA || producto_procesado.CATEGORIA_SECUNDARIA.trim() === "" || producto_procesado.CATEGORIA_SECUNDARIA === "undefined") 
                    {
                        producto_procesado.ID_CATEGORIA_SECUNDARIA = null;
                        producto_procesado.INCIDENCIAS.push({ CATEGORIA_SECUNDARIA: CODIGO_INCIDENCIA.CATEGORIA_2_VACIA, CLASS: "danger-row", MENSAJE: "Categoría secundaria no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_segunda_cat, TEXTO_ITEM: "Capturar categoría secundaria"});
                    }
                    else 
                    {
                        let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/categoria/nombre_categoria/?NOMBRE_CATEGORIA=' + producto_procesado.CATEGORIA_SECUNDARIA + '&TIPO=INGRESO&ORDEN=2');
    
                        if(response.data.response === 'success')
                        {
                            producto_procesado.ID_CATEGORIA_SECUNDARIA = response.data.data.ID;
                            producto_procesado.CATEGORIA_SECUNDARIA = response.data.data.NOMBRE_CATEGORIA;
                        }
                        else
                        {
                            producto_procesado.INCIDENCIAS.push({ CATEGORIA_SECUNDARIA: CODIGO_INCIDENCIA.CATEGORIA_2_VACIA, CLASS: "danger-row", MENSAJE: "Nombre de categoría secundaria no encontrado", RESUELTO: false, EVENTO: this.modal_capturar_segunda_cat, TEXTO_ITEM: "Capturar categoría secundaria"});
                        }
                    }
                }

                if(this.CNT_GRL_PERMISO_MOV_HISTORICOS)
                {
                    if (!producto_procesado.FECHA || producto_procesado.FECHA === "undefined" || producto_procesado.FECHA.trim() === "")
                    {
                        
                        let fecha_obj = new Date();
                        let fecha_formateada = `${fecha_obj.getFullYear()}-${('0' + (fecha_obj.getMonth() + 1)).slice(-2)}-${('0' + fecha_obj.getDate()).slice(-2)}`;
                        let hora_formateada = `${('0' + fecha_obj.getHours()).slice(-2)}:${('0' + fecha_obj.getMinutes()).slice(-2)}:${('0' + fecha_obj.getSeconds()).slice(-2)}`;
                        producto_procesado.FECHA = fecha_formateada + ' ' + hora_formateada;
                        producto_procesado.INCIDENCIAS.push({ FECHA_MOVIMIENTO: CODIGO_INCIDENCIA.FECHA_VACIA, CLASS: "danger-row", MENSAJE: "Fecha de movimiento no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_fecha, TEXTO_ITEM: "Capturar fecha de movimiento"});
                    }
                    
                    else
                    {
                        let regex_yyyy_mm_dd = /^\d{4}-\d{2}-\d{2}$/;
                        if (!regex_yyyy_mm_dd.test(producto_procesado.FECHA))
                        {
                            let fecha_obj = new Date();
                            let fecha_formateada = `${fecha_obj.getFullYear()}-${('0' + (fecha_obj.getMonth() + 1)).slice(-2)}-${('0' + fecha_obj.getDate()).slice(-2)}`;
                            let hora_formateada = `${('0' + fecha_obj.getHours()).slice(-2)}:${('0' + fecha_obj.getMinutes()).slice(-2)}:${('0' + fecha_obj.getSeconds()).slice(-2)}`;
                            producto_procesado.FECHA = fecha_formateada + ' ' + hora_formateada;
                            producto_procesado.INCIDENCIAS.push({ FECHA_MOVIMIENTO: CODIGO_INCIDENCIA.FECHA_VACIA, CLASS: "danger-row", MENSAJE: "Fecha de movimiento no encontrada", RESUELTO: false, EVENTO: this.modal_capturar_fecha, TEXTO_ITEM: "Capturar fecha de movimiento"});
                        }
                        else
                        {
                            let fecha_obj = new Date(producto_procesado.FECHA);
                            let fecha_formateada = `${fecha_obj.getFullYear()}-${('0' + (fecha_obj.getMonth() + 1)).slice(-2)}-${('0' + fecha_obj.getDate()).slice(-2)}`;
                            let hora_formateada = '00:00:00';
                            producto_procesado.FECHA = fecha_formateada + ' ' + hora_formateada;
                        }
                    }
                }

                if (producto_procesado.INCIDENCIAS.length > 0 && producto_procesado.INCIDENCIAS[0]) 
                {
                    producto_procesado.INCIDENCIA_GENERAL = producto_procesado.INCIDENCIAS[0].CLASS;
                }
                this.ingresos_en_lista.push(producto_procesado);
            }
            this.redefinir_filas();
            desbloquear_elemento('body');
        },
    },
});

appModalWizard = new Vue({
    el: '#vue-modal-wizard',
    data: {
        //wizard
        wizard: null,
        validations: [],
        num_steps: 1,
        //Cargar archivo paso 1
        progreso: 0,
        dropzone_excel: null,
        colum_excel: [],
        file_name: '',
        //Configuración paso 2
        array_cells: [],
        cell:[],
        cell_referencia: '',
        cell_forma: '',
        cell_monto: '',
        cell_desc: '',
        cell_categoria1: '',
        cell_categoria2: '',
        cell_fecha_movimiento: '',
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        CNT_GRL_PERMISO_MOV_HISTORICOS: false,
        //Ajustes extra paso 3
        caracteristicas: [],
        lista_caracteristicas: [],
        colum_seleccionados: [],
        colum_no_seleccionados: [],
        checkbox_selected: [],
        caracteristicas_selected: [],
        select_caracteristicas: [],
    },
    watch: {
        num_steps:{
            handler: async function(val) {
                if (val == 3) 
                {
                    this.mantener_configuracion();
                }
            },
            deep: true
        },
    },
    mounted: function () {
        this.init();
        this.crear_dropzone();
    },
    methods: {
        
        init: async function () //Iniciar wizard
        {
            this._wizardEl = KTUtil.getById('kt_wizard'); 
            this._formEl = KTUtil.getById('kt_wizard_form'); 
            await this.initWizard(); 
            await this.initValidation(); 
        },
        resetWizard: function () // Reiniciar el wizard
        {
            let th = this;
            if (this.wizard) 
            {
                th.wizard.goTo(1); 
                for (let validator of th.validations) {
                    validator.resetForm(); 
                }
            }
            this.caracteristicas = [];
            this.colum_seleccionados = [];
            this.caracteristicas_selected = [];
            this.colum_no_seleccionados = [];
            this.checkbox_selected = [];
            this.cell = [];
            this.cell_referencia = '',
            this.cell_forma = '',
            this.cell_monto = '',
            this.cell_desc = '',
            this.cell_categoria1 = '',
            this.cell_categoria2 = '';
            this.cell_fecha_movimiento = '';
            this.array_cells = [];
            this.select_caracteristicas = [];
            this.colum_excel = [];
        },
        initWizard : async function () 
        {
            let th = this;
            th.wizard = new KTWizard(this._wizardEl, {
                startStep: 1, 
                clickableSteps: true 
            });
            th.wizard.on('beforeNext', function (wizard) { // Validación antes de pasar a la siguiente página
                th.wizard.stop();
                // Validar el formulario
                var validator = th.validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status) { 
                    if (status === 'Valid') {
                        th.wizard.goNext(); 
                        th.num_steps = wizard.getStep(); 
                    } 
                    else {
                        Swal.fire({
                            title: "Para continuar, completa los campos requeridos.",
                            text: "Por favor, inténtalo de nuevo.",
                            icon: "info",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, entendido",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light"
                            }
                        }).then(function () {
                            KTUtil.scrollTop();
                        });
                    }
                });
            });
            th.wizard.on('change', function (wizard) {
                th.num_steps = wizard.getStep(); 
            });
        },
        initValidation : async function () 
        {
            // Inicializar las reglas de validación del formulario. Para obtener más información, consulta la documentación oficial del plugin FormValidation: https://formvalidation.io/
            // Paso 1
            let validations=[];
            validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                        dropzone : {
                            validators: {
                                notEmpty: {
                                    message: 'Archivo requerido'
                                },
                            }
                        },
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 2
            validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 3
            validations.push(FormValidation.formValidation(
                this._formEl,
                {
                    fields: {
                        
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            this.validations = validations;
        },  
        crear_dropzone: async function()//Cargar archivo paso 1
        {
            let th = this;
            Dropzone.autoDiscover = false;
            this.dropzone_excel = new Dropzone("#dropzone-excel-ventas2",{
                url: "#",
                autoProcessQueue: true, 
                acceptedFiles: ".xlsx, .xls",
                maxFiles: 1,
                addRemoveLinks: true,
                dictRemoveFile: "Eliminar",
                dictInvalidFileType: "Tipo de archivo inválido",
                dictMaxFilesExceeded: "Solo se permite un archivo",
                dictCancelUpload: "Cancelar",
                dictCancelUploadConfirmation: "¿Estás seguro de que quieres cancelar esta carga?",
                dictFallbackMessage: "Tu navegador no soporta la carga de archivos mediante arrastrar y soltar.",
                dictFileTooBig: "El archivo es demasiado grande ({{filesize}}MiB). Tamaño máximo: {{maxFilesize}}MiB.",
            });
            this.dropzone_excel.on("error", function(file, errorMessage)
            {
                Vue.nextTick(() => {
                th.validations[th.num_steps -1].updateFieldStatus("dropzone", "NotValidated");  
                th.dropzone_excel.disable(); 
                toastr.error(errorMessage);
                th.dropzone_excel.element.classList.add('dropzone-danger');
                });
            });
            this.dropzone_excel.on("uploadprogress", function (file, progress, bytesSent) {
                th.progreso = progress; 
            });
            this.dropzone_excel.on("success", function(file)
            {
                Vue.nextTick(() => {
                    th.validations[th.num_steps -1].updateFieldStatus("dropzone", "Valid"); 
                    });
                    toastr.success("Archivo cargado correctamente");
                    th.file_name = {name: file.name, status: file.status}; 
                    th.dropzone_excel.disable(); 
                    th.dropzone_excel.element.classList.add('dropzone-success');
                    th.dropzone_excel.element.classList.remove('dropzone-danger');
                    var reader = new FileReader(); 
                    reader.onload = function(e) {
                    var data = e.target.result;
                    var workbook = XLSX.read(data, {
                        type: 'binary'
                    });
                    // Obtener el nombre de la primera hoja del archivo y reconocer columnas 
                    var firstSheetName = workbook.SheetNames[0]; 
                    var worksheet = workbook.Sheets[firstSheetName];
                    var firstRowData = [];
                    var range = XLSX.utils.decode_range(worksheet['!ref']); 

                    for (var col = range.s.c; col <= range.e.c; col++) {
                        var cellAddress = XLSX.utils.encode_cell({ r: range.s.r, c: col });
                        var cellValue = worksheet[cellAddress] ? worksheet[cellAddress].v : null;
                        if (cellValue !== null && cellValue !== "") {
                        firstRowData.push(cellValue);
                        }
                    }
                    th.colum_excel = firstRowData; 
                    th.auto_relacion(); 
                };
                reader.onerror = function(ex) { //Si surge algún error durante la lectura del reader
                    Swal.fire({
                        title: 'Error durante el proceso de carga/procesamiento del archivo',
                        html: 'Este proceso ha fallado por una causa desconocida, te sugerimos revisar que tu archivo no sea corrupto y tenga las columnas necesarias. <br> Envía tu archivo y una captura de pantalla al correo de soporte para abrir una investigación',
                        icon: 'error',
                        onClose: function() {
                            window.location.href = "./?view=kubotix_contabilidad-ingresos";
                            window.history.pushState(null, null, "./");
                        }
                    });
                };
                reader.readAsBinaryString(file); // Leer el archivo como binario
            });
            this.dropzone_excel.on("addedfile", function (file) { //Evento para eliminar el archivo
                let removeButton = Dropzone.createElement('<button class="btn btn-danger btn-sm btn-block">Eliminar archivo</button>');
                let _this = this;
                removeButton.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    _this.removeFile(file);
                    th.validations[th.num_steps -1].resetField("dropzone", true);
                    th.dropzone_excel.enable();
                    th.colum_excel = [];
                    th.progreso = 0;
                    th.dropzone_excel.element.classList.remove('dropzone-success');
                    th.dropzone_excel.element.classList.remove('dropzone-danger');
                    th.dropzone_excel.element.classList.add('dropzone-primary');
                    th.resetWizard();
                });
                file.previewElement.appendChild(removeButton);
            });
        },
        auto_relacion: async function() { // Relacionar nombres encontrados de columnas en archivo excel
            const relacionesVariables = {
                cell_referencia: ['referencia'],
                cell_forma: ['forma','forma_pago','forma_de_pago'],
                cell_desc: ['descripción', 'descrip'],
                cell_monto: ['monto', 'credito', 'debito', 'tarjeta', 'total_credito', 'total_debito'],
            };

            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                relacionesVariables.cell_categoria1 = ['categoría', 'categoria'];
                relacionesVariables.cell_categoria2 = ['tipo', 'nombre corto', 'secundaria', 'categoria_secundaria'];
            }

            if(this.CNT_GRL_PERMISO_MOV_HISTORICOS)
            {
                relacionesVariables.cell_fecha_movimiento = ['fecha', 'fecha movimiento', 'fecha de movimiento'];
            }
            const ordenRelaciones = Object.keys(relacionesVariables);
            const relacionesAsignadas = {}; 
            for (const variable of ordenRelaciones) {
                if (this[variable].trim() === '') {
                    const relaciones = relacionesVariables[variable];
                    for (const columna of this.colum_excel) {
                        if (!relacionesAsignadas[variable] && relaciones.some(relacion => columna.toUpperCase().includes(relacion.toUpperCase()))) {
                            this[variable] = columna;
                            this.agregar_select(ordenRelaciones.indexOf(variable), columna);
                            relacionesAsignadas[variable] = true;
                        }
                    }
                }
            }
        },
        agregar_select: function(name,select)
        {
            this.cell[name] = select;
            this.colum_seleccionados = [];
            this.cell.forEach(element => {
                if (element != '')
                    this.colum_seleccionados.push(element);
            });
            if(this.checkbox_selected.length > 0)
            this.checkbox_selected.forEach(element => { 
                if (!this.colum_seleccionados.includes(element)) 
                    this.colum_seleccionados.push(element);
            });
            //Acomodar caracteristicas_selected en orden de columnas_excel
            this.caracteristicas_selected = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x)); 
            this.caracteristicas_selected = this.caracteristicas_selected.concat(this.checkbox_selected);  
            this.caracteristicas_selected = this.colum_excel.filter(x => this.caracteristicas_selected.includes(x));
            this.colum_no_seleccionados = this.colum_excel.filter(x => !this.colum_seleccionados.includes(x));
        },
        //Configuración paso 2
        mantener_configuracion: function()//guardar en un array las columnas que se seleccionaron en el select (paso 2)
        {  
            this.array_cells = [];

            if(this.cell_referencia.trim() != '')
                this.array_cells.push({VALOR: this.cell_referencia, TEXTO: 'REFERENCIA'});

            if(this.cell_forma.trim() != '')
                this.array_cells.push({VALOR: this.cell_forma, TEXTO: 'FORMA'});

            if(this.cell_monto.trim() != '')
                this.array_cells.push({VALOR: this.cell_monto, TEXTO: 'MONTO'});

            if(this.cell_desc.trim() != '')
                this.array_cells.push({VALOR: this.cell_desc, TEXTO: 'DESCRIPCION'});
            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if(this.cell_categoria1.trim() != '')
                    this.array_cells.push({VALOR: this.cell_categoria1, TEXTO: 'CATEGORIA_PRIMARIA'});

                if(this.cell_categoria2.trim() != '')
                    this.array_cells.push({VALOR: this.cell_categoria2, TEXTO: 'CATEGORIA_SECUNDARIA'});
            }

            if(this.CNT_GRL_PERMISO_MOV_HISTORICOS)
            {
                if(this.cell_fecha_movimiento.trim() != '')
                    this.array_cells.push({VALOR: this.cell_fecha_movimiento, TEXTO: 'FECHA'});
            }
        },
        //Ajustes extra paso 3
        agregar_info: async function() //Agregar información de las columnas seleccionadas
        {
            let th = this;
            var reader = new FileReader();
            reader.onload = function(e) {
            var data = e.target.result;
            var workbook = XLSX.read(data, {
                type: 'binary'
            });
            workbook.SheetNames.forEach(function(sheetName) {
                var XL_row_object = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[sheetName]);

                var columnas_necesarias = th.array_cells.map(cell => cell.VALOR);
                var columnas_validadas = columnas_necesarias.every(function(columna) {
                    return th.colum_excel.includes(columna);
                });
                if(columnas_validadas)
                {
                    var json_object = JSON.stringify(XL_row_object);
                    app.ingresos_x_procesar = JSON.parse(json_object);
    
                    app.ingresos_x_procesar = app.ingresos_x_procesar.map(producto => {
                        let p = {};
                        th.array_cells.forEach(element => { // Obtener las propiedades del producto
                            if (element.VALOR.trim() !== '') {
                                if(producto[element.VALOR] == undefined)
                                    p[element.TEXTO] = null;
                                else
                                    p[element.TEXTO] = producto[element.VALOR].toString();
                            } else {
                                p[element.TEXTO] = null;
                            }
                        });

                        return p;
                    });
                    appSearch.btn_cargar_visible = false;
                    appSearch.btn_guardar_visible = true;
                    app.procesar_productos();
                    $('#vue-modal-wizard').modal('hide');
                }
                else
                {
                    Swal.fire({
                        title: 'Error en archivo',
                        html: 'El archivo de Excel no tiene las columnas necesarias, asegúrate de tener las columnas: <strong>REFERENCIA</strong>, <strong>DESCRIPCION</strong>, <strong>MONTO</strong>, <strong> FORMA </strong>',
                        icon: 'error',
                    });
                }                
            });
            };
            reader.onerror = function(ex) {
                
            };
            reader.readAsBinaryString(this.dropzone_excel.files[0]);
        },
    },
});

var appModalCodigo = new Vue({
    el: '#vue-modal-capturar-codigo',
    data: {
        sku:'',
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        seleccionado: false
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.sku = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_codigo: function()
        {
            this.seleccionado = false;
            app.fix_codigo(this.index_producto, this.index_incidencia, this.sku);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
        seleccionar_ref: function() {
            this.seleccionado = !!this.sku; 
        }
    }
});

var appModalMonto = new Vue({
    el: '#vue-modal-capturar-monto',
    data: {
        monto:'',
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        seleccionado: false
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.monto = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_monto: function()
        {
            this.seleccionado = false;
            app.fix_monto(this.index_producto, this.index_incidencia, this.monto);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
        seleccionar_monto: function() {
            this.seleccionado = !!this.monto; 
        }
    }
});

var appModalForma = new Vue({
    el: '#vue-modal-capturar-forma',
    data: {
        forma:'',
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        seleccionado: false
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.forma = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_forma: function()
        {
            this.seleccionado = false;
            app.fix_forma(this.index_producto, this.index_incidencia, this.forma);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
        seleccionar_forma: function() {
            this.seleccionado = !!this.forma; 
        }
    }
});

var appModalCantidad = new Vue({
    el: '#vue-modal-capturar-descripcion',
    data: {
        descripcion:'',
        index_producto:'',
        index_incidencia: '',
        ingreso: ''
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.descripcion = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_cantidad: function()
        {
            app.fix_cantidad(this.index_producto, this.index_incidencia, this.descripcion);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        }
    }
});

var appModalPrimeraCat = new Vue({
    el: '#vue-modal-capturar-primera-categoria',
    data: {
        primera_categoria:{},
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        lista_categorias: [],
        seleccionado: false
    },
    mounted: function () {
        this.get_all_categorias();
    },
    methods: {
        get_all_categorias: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            if(response.data.response === 'success')
            {
                this.lista_categorias = response.data.data.filter(categoria => categoria.TIPO === 'INGRESO' && categoria.ORDEN === "1");
            }
            else
            {
                this.lista_categorias = [];
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, 'error', 'Aceptar');
                
            }
        },
        limpiar_modal: function()
        {
            this.primera_categoria = {},
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_primera_cat: function()
        {
            this.seleccionado = false;
            app.fix_primera_cat(this.index_producto, this.index_incidencia, this.primera_categoria);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
    }
});

var appModalSegundaCat = new Vue({
    el: '#vue-modal-capturar-segunda-categoria',
    data: {
        segunda_categoria:{},
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        lista_categorias: [],
        seleccionado: false
    },
    mounted: function () {
        this.get_all_categorias();
    },
    methods: {
        get_all_categorias: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            if(response.data.response === 'success')
            {
                this.lista_categorias = response.data.data.filter(categoria => categoria.TIPO === 'INGRESO' && categoria.ORDEN === "2");
            }
            else
            {
                this.lista_categorias = [];
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, 'error', 'Aceptar');
                
            }
        },
        limpiar_modal: function()
        {
            this.segunda_categoria = {},
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_segunda_cat: function()
        {
            this.seleccionado = false;
            app.fix_segunda_cat(this.index_producto, this.index_incidencia, this.segunda_categoria);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
    }
});

var appModalFecha = new Vue({
    el: '#vue-modal-capturar-fecha-movimiento',
    data: {
        fecha:'',
        index_producto:'',
        index_incidencia: '',
        ingreso: '',
        seleccionado: false
    },
    mounted: function () {
    },
    methods: {
        limpiar_modal: function()
        {
            this.fecha = '',
            this.index_producto ='',
            this.index_incidencia = '',
            this.ingreso = ''
        },
        elegir_fecha: function()
        {
            this.seleccionado = false;
            app.fix_fecha(this.index_producto, this.index_incidencia, this.fecha);
        },
        cerrar_modal: function()
        {
            return toastr.warning("No se hizo ningún ajuste");
        },
    }
});
