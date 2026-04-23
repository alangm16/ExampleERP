axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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

Vue.filter('checkEmpty', function (_value) {
    if (!_value) {
        return "-";
    }
    return _value;
});

Vue.filter('formatCurrency', function (value, currencyCode = 'USD', locale = 'en-US') {
    if (value === null) 
    {
        value = 0; // Si el valor es nulo, establecerlo en 0
    }
    else if (typeof value !== 'number') 
        {
        return value; // Si el valor no es numérico, retornarlo tal cual
    }

    const formattedValue = value.toLocaleString(locale, {
        style: 'currency',
        currency: currencyCode,
    });

    return formattedValue;
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_formas_pago: [],
        forma_pago_elegida: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        monto_total: 0.00,
    },
    mounted: function () {
        this.get_lista_formas_pago();
    },
    methods: {
        get_lista_formas_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/formas_pago/');
            this.lista_formas_pago = response.data.data;
        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_ingresos();

            desbloquear_elemento('body');
        },
        
        show_modal_insertar: function () {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";

            $("#modal-titulo").html('Agregar ingreso');
            global_mostrar_modal('vue-modal-insertar-editar');
        },

    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        //Control de ordenamiento
        lista_ingresos: [],

        //Permisos
        permiso_detalle: false,
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        GRL_LOGO_DOCUMENTOS: null,
        GRL_NOMBRE_EMPRESA: null,
        PERMISO_ELIMINACION: false,
        PERMISO_ACTUALIZACION: false,
        FEATURE_NUBEESTANCIA: false,


        //Configuraciones
        CONFIG: {},
    },
    watch:
    {
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR(valor_nuevo, valor_anterior)
        {
            appModal.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = valor_nuevo;
            appDetallesIngresos.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = valor_nuevo;
        },
        FEATURE_NUBEESTANCIA(valor_nuevo, valor_anterior)
        {
            appModal.FEATURE_NUBEESTANCIA = valor_nuevo;
            appDetallesIngresos.FEATURE_NUBEESTANCIA = valor_nuevo;
        }
    },
    mounted: async function(){
        await this.get_configuraciones_generales();
        await this.get_total_resultados();
        await this.filtrar_ingresos();
        await this.get_all_config();
        await this.get_privilegios();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/?tipo=' + appSearch.forma_pago_elegida + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.cantidad_total_registros = parseInt(response.data.NUM_INGRESOS);
            appSearch.monto_total = response.data.MONTO_TOTAL;
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },
        
        filtrar_ingresos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/ingresos/?tipo=${appSearch.forma_pago_elegida}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_ingresos = response.data.data;
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        get_privilegios: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/privilegios_usuario/');
            if(response.data.response == "success")
            {
                this.PERMISO_ACTUALIZACION = response.data.data.ACTUALIZACION==1?true:false;
                 this.PERMISO_ELIMINACION = response.data.data.ELIMINACION ==1? true: false;
            }
            else
            {
                global_crear_swalfire_sin_accion(
                    response.data.title,
                    response.data.message, 
                    response.data.response,
                    'OK'
                );
            }
        },
        get_configuraciones_generales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/cuentas/revisar/');
            if(response.data.response == "success")
            {
                this.permiso_detalle = response.data.data.CNT_GRL_PERMISO_REVISAR;
            }
            else
            {
                this.permiso_detalle = false;
            }

            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/permisos_contabilidad/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = response.data.data.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
            }

            response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/configuracion/general/documentos/all_variables/`);
            
            if(!response.data.data || !response.data.data.GRL_NOMBRE_EMPRESA || !response.data.data.GRL_LOGO_DOCUMENTOS)
            {
                this.desplegar_contenido = false;
                global_crear_swalfire_redireccion_general(
                    "Error al cargar datos para el ticket", 
                    "No pudieron encontrarse los datos para generar tickets. <br>Intenta recargar la página con <b> Ctrl + f5 </b> y si el error persiste, contacta con soporte.",
                    "error",
                    'OK',
                    "./"
                );
            }
            else
            {
                this.GRL_NOMBRE_EMPRESA =  response.data.data.GRL_NOMBRE_EMPRESA?? null;
                this.GRL_LOGO_DOCUMENTOS =  response.data.data.GRL_LOGO_DOCUMENTOS?? null;
            }

            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/permiso/permiso_instancia/');
            if(response.data.response == "success")
            {
                this.FEATURE_NUBEESTANCIA = response.data.data.FEATURE_NUBEESTANCIA?? false;
            }
            else
            {
                this.FEATURE_NUBEESTANCIA = false;
            }
        },
        get_all_config: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/all_variables/');
            this.CONFIG = response.data.data;
            appDetallesIngresos.CONFIG = response.data.data;
        },
        puedeModificar: function(_fecha){
            //const fechaMov = new Date(_fecha);
            const fechaMov = new Date(_fecha.replace(" ", "T"));
            const hoy = new Date();

            let mesMov = fechaMov.getMonth() + 1;  // 1–12
            let mesActual = hoy.getMonth() + 1;    // 1–12
            const diaActual = hoy.getDate();
            const anioMov = fechaMov.getFullYear();
            const anioActual = hoy.getFullYear();

            //console.log(_fecha, fechaMov);
            //console.log("Mes mov:", mesMov, "Mes actual:", mesActual, "Día actual:", diaActual);
            
            // Caso de año pasado (solo permitir Dic - Ene primeros 15 días)
            if (anioMov < anioActual) {
                if (anioMov === anioActual - 1 && mesMov === 12 && mesActual === 1 && diaActual <= 15) {
                    return true;
                }
                return false;
            }
            // Mismo mes
            if (mesMov === mesActual) {
                return true;
            }
            // Mes anterior (solo si día <= 15)
            let mesAnterior = mesActual - 1;
            if (mesAnterior === 0) mesAnterior = 12;

            if (mesMov === mesAnterior && diaActual <= 15) {
                return true;
            }
            return false;
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);  
            this.ir_inicio();
            await this.filtrar_ingresos();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_ingresos();
            desbloquear_elemento('body');
        },

        show_modal_editar: function (_id, _descripcion, _tipo, _referencia, _monto, _fecha, _primera, _segunda, _id_cuenta_x_cobrar, _id_documento)
        {
            appModal.set_datos_actualizar(_id, _descripcion, _tipo, _referencia, _monto, _fecha, _primera, _segunda, _id_cuenta_x_cobrar, _id_documento);
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar ingreso ID: ' + _id);
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        eliminar_ingreso: async function(_id, _status)
        {
            let th = this;

            // Construir el texto
            let textBase = "¿Seguro qué deseas eliminar este ingreso?";
            let extra = (_status == "PAGADO" || _status == "PAGADA") ? `El estado de la cuenta cambiará a "PROCESO"` : null;
            let finalText = extra ? `${textBase}\n\n${extra}` : textBase;
            let cambio = (_status && ['PAGADO', 'PAGADA'].includes(_status.toUpperCase())) ? 1 : 0;


            Swal.fire({
                title: finalText,
                text: "Todos los registro se actualizarán y no podrás recuperarlo",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async (result) =>
            {
                if (result.isConfirmed)
                {
                    try {
                        // Mostrar pantalla de carga
                        Swal.fire({
                            title: "Eliminando ingreso",
                            text: "Por favor espera un momento.",
                            icon: "warning",
                            allowOutsideClick: false, // Evita que el usuario cierre el modal
                            allowEscapeKey: false, // Evita cerrar con ESC
                            allowEnterKey: false, // Evita cerrar con Enter
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading(); // Muestra el spinner de carga
                            }
                        });

                        let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/?ID=' + _id + '&cambio=' + cambio);

                        //Cerrar pantalla de carga
                        Swal.close();

                        if (response.data.response == "success") {
                            Swal.fire({
                                title: "Eliminado correctamente",
                                text: "Has eliminado este egreso.",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                            th.cambiar_cantidad_registros();
                        }else{
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "error"
                            });
                        }
                        
                    } catch (error) {
                        Swal.fire({
                            icon: "error",
                            title: "Error de comunicación",
                            text: "No se pudo conectar con el servidor. Intenta nuevamente.",
                            footer: error.message
                        });
                    }
                }
            });
        },
        
        ver_detalles: async function (_id)
        {
            await appDetallesIngresos.get_detalles_ingresos(_id);
        },
    
    }
        
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    vuetify: new Vuetify(),
    data: {

        id: "",
        id_cuenta_x_cobrar: "",
        lista_archivos: [],
        permiso_mov_historico: false,
        fecha_hoy: new Date().toISOString().split('Z')[0],
        lista_categoria: [],
        categoria_primaria: "",
        categoria_secundaria: "",

        check_fecha_historica: false,
        control_numero_archivo: 0,

        fecha_historica: null,
        descripcion_elegida: null,
        lista_formas_pago: [],
        forma_pago_elegida: "",
        referencia_elegida: null,
        monto_elegido: null,
        lista_documentos: [],
        documento_elegido: null,
        operacion: 'insertar',

        //Permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        FEATURE_NUBEESTANCIA: false,
    },
    mounted: async function () {
        this.get_permiso_agregar_movimiento_histotico();
        this.get_lista_categoria();
        this.get_lista_formas_pago();
        this.get_lista_documentos();
    },
    methods: {
        get_lista_formas_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/formas_pago/');
            this.lista_formas_pago = response.data.data;
        },

        get_permiso_agregar_movimiento_histotico: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/cuentas/modificar_movimientos_historicos/');
            if(response.data.response == "success")
            {
                this.permiso_mov_historico = response.data.data.CNT_GRL_PERMISO_MOV_HISTORICOS;
            }
            else
            {
                this.permiso_mov_historico = false;
            }
        },

        get_lista_categoria: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            this.lista_categoria = response.data.data;
        },
        get_lista_documentos: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/documentos/');
            this.lista_documentos = response.data.data;
        },
        filtar_categorias: function(orden)
        {
            let lista_filtrado = null;
            if(orden == 1)
            {
                lista_filtrado = this.lista_categoria.filter(categoria => categoria.TIPO == 'INGRESO' && categoria.ORDEN == orden);
            }
            else if(orden==2)
            {
                lista_filtrado = this.lista_categoria.filter(categoria => categoria.TIPO == 'INGRESO' && categoria.ORDEN == orden);
            }
            return lista_filtrado;
        },
        validar_vuetify: function ()
        {
            const datos_categoria_primaria = ['categoria_primaria'];
            console.log(datos_categoria_primaria);
            let valido = true;
            datos_categoria_primaria.forEach(campo => {
                if(!this.$refs[campo].validate(true))
                {
                    valido = false;
                }
            });
            return valido;
        },
        validar_form: async function ()
        {
            let resultado = await this.form_validacion.validate().then((status) => {
                if(!this.validar_vuetify() || status !== 'Valid')
                {
                    global_crear_swalfire_sin_accion('Asegúrate de llenar todos los campos requeridos antes de agregar egreso.', 'Revisa cada campo y la vista previa para que valídez tu egreso.', 'info', 'Ok, entendido');
                    return false;
                }
                else
                {
                    return true;
                }
            });
            return resultado;
        },
        agregar_archivo: function()
        {
            let index = this.lista_archivos.length;
            this.lista_archivos.push({IDENTIFICADOR: '', NOMBRE_REPOSITORIO: '', ID: '', CONTROL: this.control_numero_archivo++});
            bloquear_elemento('body', '#000000', 0.5, 'primary', 'Preparando');
            this.$nextTick(() => {
                this.lista_archivos[index].DROPZONE = this.get_generic_dropzone(this.lista_archivos[index].CONTROL, index);
            });
            desbloquear_elemento('body');
        },

        quitar_archivo: function(_index)
        {
            this.$nextTick(() => {
                    delete this.lista_archivos[_index].DROPZONE; 
                    this.$forceUpdate();
                    this.lista_archivos.splice(_index, 1);
            });
            
        },

        limpiar_dropzone: function(_index)
        {
            this.lista_archivos[_index].DROPZONE.removeAllFiles();
        },

        get_generic_dropzone: function(_id_control, _index)
        {
            let th = this;
            Dropzone.autoDiscover = false;
            return new Dropzone (   "#dropzone-archivo-"+_id_control,
                                    {
                                        url: GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuentas/upload_archivos/?folder=i",
                                        paramName: "myFile",
                                        autoProcessQueue: false, 
                                        acceptedFiles: ".xlsx, .xls, .pdf, .txt, .xml, .jpg, .jpeg, .png, .gif",
                                        maxFiles: 1,
                                        headers: {
                                            'token': GLOBAL_TOKEN,
                                            'sesion': GLOBAL_SESION
                                        },
                                        maxfilesexceeded: function(file) {
                                            this.removeFile(file);
                                            return toastr.error("Ya no se pueden agregar más archivos, para agregar otro archivo da clic en el botón [+ Añadir]");
                                        },
                                        success: function(file, response)
                                        {
                                            const index = th.lista_archivos.findIndex(archivo => archivo.CONTROL === _id_control);
                                            th.lista_archivos[index].NOMBRE_REPOSITORIO = response.filename;
                                        }
                                    }
                                );
        },
        validar: async function()
        {
            let mensaje = null;
            if((this.descripcion_elegida == null || this.descripcion_elegida.trim() === '') && !this.id_cuenta_x_cobrar)
            {
                toastr.warning("Debe capturar una descripción para el egreso");
                return false; 
            }    
            if(this.forma_pago_elegida == null || this.forma_pago_elegida.trim() === '')
            {
                toastr.warning("Debe elegir una forma de pago para la cuenta");
                return false; 
            }
            if(this.monto_elegido == null || this.monto_total == "" || (String(this.monto_elegido).trim() === '') || isNaN(parseFloat(this.monto_elegido)) || parseFloat(this.monto_elegido) <= 0) 
            {
                toastr.warning("Debe capturar un monto válido");
                return false; 
            }    
            if(this.check_fecha_historica)
            {
                let fecha = new Date();
                fecha.setTime(fecha.getTime() - (fecha.getTimezoneOffset() * 60 * 1000));
                this.fecha_hoy = (fecha.toISOString().split('Z')[0]);
                
                if(this.fecha_historica == null || this.fecha_historica.trim() === '')
                {
                    toastr.warning("Debe seleccionar una fecha histórica completa");
                    return false; 
                }
                if(new Date(this.fecha_historica + 'Z') > new Date(this.fecha_hoy + 'Z'))
                {
                    toastr.warning("Debe seleccionar una fecha pasada");
                    return false;
                }
            }

            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if (this.categoria_primaria == null || this.categoria_primaria.trim() === '')
                {
                    toastr.warning("Debe elegir una categoría primaria");
                    return false; 
                }
                if (this.categoria_secundaria == null || this.categoria_secundaria.trim() === '')
                {
                    toastr.warning("Debe elegir una categoría secundaria");
                    return false;
                }
            }

            this.lista_archivos.forEach((archivo, index) => {
                if(archivo.DROPZONE)
                {
                    if(archivo.DROPZONE.files.length == 0)
                    {
                        mensaje = '¡Olvidaste cargar el archivo ' + (index + 1) + '!';
                        return;
                    }
                    if(archivo.IDENTIFICADOR.trim() === '')
                    {
                        mensaje = 'El campo de identificación del archivo ' + (index + 1) + " no puede estar vacío";
                        return;
                    }
                }
                
            });
            if(mensaje)
            {
                toastr.warning(mensaje);
                return false;
            }

            return true;

            // if(this.operacion == 'editar')
            // {
            //     if(this.monto_pagable == null || this.monto_pagable =='' || isNaN(parseFloat(this.monto_pagable))  || parseFloat(this.monto_pagable) <= 0)
            //         return toastr.warning("Capture un valor adecuado para el monto pagable");
            // }
        },
        limpiar_campos: function(){
            this.id = "";
            this.id_cuenta_x_cobrar = "";
            this.descripcion_elegida = null;
            this.forma_pago_elegida = "";
            this.referencia_elegida = null;
            this.monto_elegido = null;
            this.lista_archivos = [];
            this.control_numero_archivo = 0;
            this.check_fecha_historica = false;
            this.fecha_historica = null;
            this.categoria_primaria = "";
            this.categoria_secundaria = "";
            this.id_cuenta_x_cobrar = "";
            this.documento_elegido = null;
        },
        set_datos_actualizar: async function (_id, _descripcion, _tipo, _referencia, _monto, _fecha, _primera, _segunda, _id_cuenta_x_cobrar, _id_documento)
        {
            this.limpiar_campos();
            this.id = _id;
            this.descripcion_elegida = _descripcion;
            this.forma_pago_elegida = _tipo;
            this.referencia_elegida = _referencia;
            this.monto_elegido = _monto;
            this.fecha_historica = this.permiso_mov_historico && _fecha ? _fecha : null;
            this.check_fecha_historica = this.permiso_mov_historico && _fecha ? true : false;
            this.categoria_primaria = _primera;
            this.categoria_secundaria = _segunda;
            this.documento_elegido = _id_documento || null;
            this.operacion = 'editar';
            if(_id_cuenta_x_cobrar)
            {
                this.id_cuenta_x_cobrar = _id_cuenta_x_cobrar;
                //return;
            }
            else
            {
                this.id_cuenta_x_cobrar = '';
            }    
                
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/archivos/ingresos/?id_ingreso='+_id);
            this.lista_archivos = response.data.data;
            if(this.lista_archivos.length > 0)
            {
                for(let i = 0; i <= this.lista_archivos.length; i++)
                {
                    this.lista_archivos[i].CONTROL = this.control_numero_archivo++;
                    if(this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("pdf"))
                        this.lista_archivos[i].FILETYPE_ICON = "far fa-file-pdf";
                    else
                        if(this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("xlsx") || this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("xls"))
                            this.lista_archivos[i].FILETYPE_ICON = "far fa-file-excel";
                        else
                            this.lista_archivos[i].FILETYPE_ICON = "far fa-file-alt";
                }
            }
            
        },

        identificador_extension(_identificador, _nombre_en_repo) {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
        },

        guardar_ingreso: async function()
        {
            var th = this;
            if(!await this.validar())
                return;

            if(this.id_cuenta_x_cobrar)
            {
                //await this.actualizar_ingreso_cuenta_x_cobrar();
                //return;
            }

            if (this.monto_elegido <= 0) 
            {
                return toastr.error("Ingrese un monto mayor a 0");
            }
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando orden de compra');
            
            const uploadPromises = [];

            // Recorre los Dropzones existentes y crea una promesa para cada subida de archivo
            for(var index = 0; index < this.lista_archivos.length; index ++)
            {
                if(this.lista_archivos[index].DROPZONE)
                {
                    const uploadPromise = new Promise((resolve, reject) => {
                        this.lista_archivos[index].DROPZONE.options.autoProcessQueue = false; // Desactiva la subida automática
                
                        this.lista_archivos[index].DROPZONE.options.maxfilesexceeded = function (file) {
                            this.removeFile(file);
                            reject(new Error("Ya no se pueden agregar más archivos"));
                        };
                
                        this.lista_archivos[index].DROPZONE.on("success", function (file, response) {
                            resolve(response.filename);
                        });
                
                        this.lista_archivos[index].DROPZONE.on("error", function (file, errorMessage) {
                            reject(new Error(errorMessage));
                        });
                
                        this.lista_archivos[index].DROPZONE.processQueue(); // Inicia la subida del archivo en el Dropzone actual
                    });
                
                    uploadPromises.push(uploadPromise);
                }
            }
            
            try
            {
                let mensaje = null;
                const filenames = await Promise.all(uploadPromises);
                this.lista_archivos.forEach((archivo, index) => {
                    if(archivo.NOMBRE_REPOSITORIO === '') {
                        mensaje = 'El archivo ' + (index + 1) + " no se pudo subir correctamente";
                        return;
                    }
                });
                if(mensaje != null)
                {
                    toastr.error(mensaje);
                }
                else
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos/');

                    let archivos_registro = this.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));
                    let data =  {
                                    ID: this.id,
                                    DESCRIPCION: this.descripcion_elegida,
                                    FORMA: this.forma_pago_elegida,
                                    REFERENCIA: this.referencia_elegida,
                                    MONTO: this.monto_elegido,
                                    FECHA: this.fecha_historica,
                                    ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                                    ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria,
                                    ARCHIVOS: archivos_registro,
                                    ID_DOCUMENTO: this.documento_elegido,
                                    ID_CUENTA_POR_COBRAR: this.id_cuenta_x_cobrar ?? null
                    };
                    let response = null;

                    if(this.operacion == 'insertar')
                        response = await axios.post(request_url, data);
                    else
                        if(this.operacion.trim() == 'editar')
                            response = await axios.put(request_url, data);
                        else
                            return toastr.error("Operación desconocida" + this.operacion);
                    
                    global_crear_swalfire_sin_accion(
                                                        response.data.title,
                                                        response.data.message, 
                                                        response.data.response, 
                                                        'OK'
                                                    );

                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                }
            
            }
            catch (error)
            {                
                global_crear_swalfire_sin_accion(
                                                    "¡Error inesperado!",
                                                    error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                                                    "error", 
                                                    'OK'
                                                );
            }
            
            global_esconder_modal('vue-modal-insertar-editar');
            await appContent.cambiar_cantidad_registros();
            
            desbloquear_elemento($("#vue-modal-insertar-editar"));
            desbloquear_elemento('body');
        },

        actualizar_ingreso_cuenta_x_cobrar: async function()
        {
            let data = {
                ID: this.id,
                ID_CUENTA_X_COBRAR: this.id_cuenta_x_cobrar,
                ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria
            };
            
            let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingresos_cuenta_x_cobrar/update/', data);            

            global_crear_swalfire_sin_accion(
                                                response.data.title,
                                                response.data.message, 
                                                response.data.response, 
                                                'OK'
                                            );

            if (response.data.response == "success") 
            {
                setTimeout(() => {
                    Swal.close();
                }, 1500);
            }
            global_esconder_modal('vue-modal-insertar-editar');
            await appContent.cambiar_cantidad_registros();
            desbloquear_elemento($("#vue-modal-insertar-editar"));
            desbloquear_elemento('body');
        }
    }
});

var appDetallesIngresos = new Vue({
    el: "#vue-modal-detalles-ingresos",
    data: {
        detalles_ingresos:[],
        hay_detalles: false,
        ingreso_detallado: [],
        ingreso_archivos: [],
        ingreso_id: "",

        //Permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        FEATURE_NUBEESTANCIA: false,

        //Configuraciones
        CONFIG: {},
    },
    mounted: async function () {
        //al cerrar el modal limpiar los datos
        $('#vue-modal-detalles-ingresos').on('hidden.bs.modal', function () {
            appDetallesIngresos.detalles_ingresos = [];
            appDetallesIngresos.hay_detalles = false;
            appDetallesIngresos.ingreso_detallado = [];
            appDetallesIngresos.ingreso_archivos = [];
            appDetallesIngresos.ingreso_id = "";
        });
    },
    methods: {

        get_detalles_ingresos: async function (_id)
        {
            this.ingreso_id = _id;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/ingreso/?id_ingreso=' + _id);
            this.detalles_ingresos = response.data.data;

            if(this.detalles_ingresos.DETALLES.length > 0)
            {
                this.hay_detalles = true;
                this.ingreso_detallado = this.detalles_ingresos.DETALLES;
                
            }

            if(this.hay_detalles)
            {
                Vue.nextTick(() => {
                const primera_tab = document.getElementById('tab1-tab');
                primera_tab.click();
                });
            }
            else
            {
                Vue.nextTick(() => {
                const segunda_tab = document.getElementById('tab2-tab');
                segunda_tab.click();
                });
            }
            this.ingreso_archivos = this.detalles_ingresos.ARCHIVOS;

            global_mostrar_modal('vue-modal-detalles-ingresos');
        },

        ver_archivo: function (_nombre, _archivo) 
        {
            //validar que el _archivo sea un pdf
            if(_archivo.endsWith('.pdf'))
            {
                if(_nombre && _archivo)
                {
                    let url = this.ruta_archivo( _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <object id="pdfViewer" data="${url}" type="application/pdf" width="100%" height="100%" style="min-height: 500px;">
                            <p><a href="${url}">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa</a></p>
                        </object>
                    `);
                    function resetPDFScroll() {
                        const pdfViewer = document.getElementById("pdfViewer");
                        if (pdfViewer) {
                            pdfViewer.scrollTop = 0;
                        }
                    }
                  
                    $('#visor_archivos').on('shown.bs.modal', resetPDFScroll);
                    $('#visor_archivos').modal('show');
                }
            }
            //validar que el _archivo sea una imagen
            if(_archivo.endsWith('.jpg') || _archivo.endsWith('.jpeg') || _archivo.endsWith('.png') || _archivo.endsWith('.gif'))
            {
                if(_nombre && _archivo)
                {
                    let url = this.ruta_archivo( _nombre, _archivo);
                    $('#archivo-title').html("Archivo " + _nombre);
                    $('#bodyModal').html(`
                        <img src="${url}" style="width: 100%; height: 100%; object-fit: contain;" />
                    `);

                    global_mostrar_modal('visor_archivos');
                }
            }
        },

        descargar_archivo: function ( _nombre, _archivo) 
        {
            if(_nombre && _archivo)
            {
                let url =  this.ruta_archivo(_nombre, _archivo);
                const fileToDownload = document.createElement("a");
                fileToDownload.href = url;
                fileToDownload.download = `Archivo - ${_nombre}`;
                document.body.appendChild(fileToDownload);
                fileToDownload.click();
                document.body.removeChild(fileToDownload);
            }
        },

        ruta_archivo: function (_nombre, _archivo) 
        {
            if(_nombre && _archivo)
            {
                let url =  GLOBAL_REPOSERVER + "/kubotix/archivos_ingresos/" + _archivo;
                return url;
            }
        },
        abrirModalTicket() {
            appTicketIngresos.detalles_ingresos = this.detalles_ingresos;
            appTicketIngresos.hay_detalles = this.hay_detalles;
            appTicketIngresos.ingreso_detallado = this.ingreso_detallado;
            appTicketIngresos.ingreso_archivos = this.ingreso_archivos;
            appTicketIngresos.ingreso_id = this.ingreso_id;
            $('#vue-modal-detalles-ingresos').modal('hide');
            setTimeout(()=> {
                appTicketIngresos.mostrar_ticket_venta();
            }, 300);
        }
    }
});

var appTicketIngresos = new Vue({
    el: "#vue-modal-ticket-ingresos",
    data: {
        ticket: "",
        detalles_ingresos:[],
        hay_detalles: false,
        ingreso_detallado: [],
        ingreso_archivos: [],
        ingreso_id: "",

        //Permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
    },
    mounted: async function () {
        //al cerrar el modal limpiar los datos
        $('#vue-modal-ticket-ingresos').on('hidden.bs.modal', function () {
            appTicketIngresos.detalles_ingresos = [];
            appTicketIngresos.hay_detalles = false;
            appTicketIngresos.ingreso_detallado = [];
            appTicketIngresos.ingreso_archivos = [];
            appTicketIngresos.ticket = "";
        });
    },
    methods: {
        formatDate: function(fecha) {
            if (!fecha || fecha === null || fecha === undefined || fecha === '' || fecha === 'null' || fecha === 'undefined') {
                return '-';
            }
            
            try {
                const date = new Date(fecha);
                
                // Verificar si la fecha es válida
                if (isNaN(date.getTime())) {
                    return '-';
                }
                
                return date.toLocaleDateString('es-MX', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            } catch (error) {
                return '-';
            }
        },

        mostrar_ticket_venta: async function (_id) {
            let format = (this.$options.filters && this.$options.filters.formatCurrency) || ((v) => v);
            let detalles_ticket = this.ingreso_detallado;
            let factor_tamanio = parseFloat( (app.VNT_POS_SIZE_TICKET && app.VNT_POS_SIZE_TICKET.PAPER_SIZE)??80)/80;
            let factor_tamanio_div = parseFloat( (app.VNT_POS_SIZE_TICKET && app.VNT_POS_SIZE_TICKET.PAPER_SIZE)?(parseInt(app.VNT_POS_SIZE_TICKET.PAPER_SIZE)-parseInt(app.VNT_POS_SIZE_TICKET.REDUCCION_ANCHO??0)):80)/80;
            let ticket = `
                <div class="reporte" id="ticket" style="color: black!important; font-weight: 600!important;">
                    <div class="" style="max-width: ${Math.ceil(factor_tamanio_div*400)}px;">
                        <center>
                            <div class="" style="text-align: -webkit-center; margin-top:0;">
                                <p style="margin: 1px 0;"><h2 style="font-size: ${Math.ceil(factor_tamanio*22)}px; font-weight: 600">${appContent.GRL_NOMBRE_EMPRESA}</h2></p>
                            </div>
                        </center>
                        `;
                        ticket += `
                            <table class="" style="border-collapse: collapse; width: 100%; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; max-width: ${Math.ceil(factor_tamanio_div*400)}px;font-size: ${Math.ceil(factor_tamanio*14)}px; color: #3F4254;">
                                <tr style="vertical-align:top;">
                                    <td width="40%">Referencia:</td>
                                    <td>${this.detalles_ingresos.REFERENCIA ? this.detalles_ingresos.REFERENCIA : "-"}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Tipo de pago:</td>
                                    <td>${this.detalles_ingresos.FORMA ? this.detalles_ingresos.FORMA : "-"}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Fecha creación:</td>
                                    <td>${this.formatDate(this.detalles_ingresos.FECHA_CREACION)}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Usuario:</td>
                                    <td>${this.detalles_ingresos.USUARIO_CREACION ? this.detalles_ingresos.USUARIO_CREACION : "-"}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Monto:</td>
                                    <td>${this.detalles_ingresos.MONTO ? format(parseFloat(this.detalles_ingresos.MONTO)) : "-"}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Fecha movimiento:</td>
                                    <td>${this.formatDate(this.detalles_ingresos.FECHA_MOVIMIENTO)}</td>
                                </tr>
                                <tr style="vertical-align:top;">
                                    <td width="40%">Descripción:</td>
                                    <td>${this.detalles_ingresos.DESCRIPCION ? this.detalles_ingresos.DESCRIPCION : "-"}</td>
                                </tr>
                            </table>`;
                        if(detalles_ticket.length > 0) {
                            ticket += `
                                <table class="" style="border-collapse: collapse; border-bottom: solid 1.5px #ABABAB; max-width: ${Math.ceil(factor_tamanio_div*400)}px;font-size: ${Math.ceil(factor_tamanio*14)}px">
                                        <tr style="text-align:left; border-collapse: collapse; border-bottom: solid 1.5px #ABABAB; vertical-align:top;">
                                            <th width="50%" style="font-weight: 600"> PRODUCTO </th>
                                            <th width="35%" style="font-weight: 600"> UNIDADES COBRADAS </th>
                                            <th width="15%" style="font-weight: 600"> TOTAL </th>
                                        </tr>
                            `
                            detalles_ticket.forEach((ingreso, index) => 
                            {
                                index++;
                                ticket += `
                                <tr style="vertical-align:top; border-collapse: collapse; border-bottom: solid 1.5px #ABABAB; color: #3F4254;">
                                    <td style="text-align:left;">${ingreso.SKU ? ingreso.SKU + ": " : ""}${ingreso.NOMBRE_PRODUCTO}</td>
                                    <td style="text-align:left;">${ingreso.PIEZAS_COBRADAS} x ${format(parseFloat(ingreso.COSTO_PIEZA))}</td>
                                    <td style="text-align:left;">${format(parseFloat(ingreso.SUBTOTAL))}</td>
                                </tr>
                                `;
                            });
                        }
                        ticket += `
                            </table>
                            <div style="text-align:center;">
                                <br>
                                <svg id="barcode"></svg>
                                <p style="font-size:${Math.ceil(factor_tamanio*15)}px"> ID: ${this.ingreso_id}</p>
                                <br>
                            </div>
                        </div>
                </div>
                `;
            this.ticket = ticket;
            $("#vue-modal-ticket-ingresos").modal("show");
            // Generar el código de barras
            this.$nextTick(() => {
                JsBarcode(`#barcode`, this.ingreso_id, {
                    format: "CODE128",
                    displayValue: false,
                    height: parseInt(factor_tamanio*70),
                    width: parseInt(factor_tamanio*3),
                });
            });
        },
        imprimir: async function () {
            await $('#ticket').printThis({
                importCSS: true,
                importStyle: true,
                style: `
                    @page {
                        size: ${app.VNT_POS_SIZE_TICKET}mm auto;
                        margin: 0;
                    }
                    body, #ticket {
                        width: ${app.VNT_POS_SIZE_TICKET}mm !important; 
                    }
                `,
                printDelay: 1000,
            });
        },
    }
})


