axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_cliente: 0,
        nombre_cliente: '',

        //totales
        faltante:null,
        monto_total:null,
        num_a_cobrar: 0,

        //valor filtros
        busqueda: null,
        fecha_inicial: null,
        fecha_final: null,

        total_resultados: null,
    },
    mounted: function () {
        this.id_cliente = parseInt(global_id_cliente);
        this.get_totales();
        this.obtener_informacion_cliente();
    },
    methods: {
        obtener_informacion_cliente:async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/comercio/cliente_by_id/?id=' + this.id_cliente);
            this.nombre_cliente = response.data.data.NOMBRE;
        },
        aplicar_filtros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.filtrar_lista_items_por_pagar();
            desbloquear_elemento('body');
        },
        resetear_filtros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.fecha_inicial = null;
            this.fecha_final = null;

            await appContent.all_lista_items_por_pagar();
            desbloquear_elemento('body');
        },
        get_totales:async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuentas_x_cobrar_cliente/?cliente=' + this.id_cliente);
            this.faltante = global_numero_a_moneda_mxn(response.data.data.totales.SALDO_TOTAL);
            this.monto_total = global_numero_a_moneda_mxn(response.data.data.totales.MONTO_TOTAL);
        },
        abrir_modal_corte: async function()
        {
            appModalCorte.mostrar_modal();
        },
    }
});

var appContent= new Vue({
    el: '#vue-content',
    data: {
        //datos iniciales
        lista_items_por_cobrar:[],

        ///nuevos valores de lista_items_por_cobrar 
        numero_de_items_a_pagar: 0,
        nuevo_total_por_producto:null,

        //datos que agregaran a la transaccion final
        items_agregados_para_cobrar: [],

        //banderas
        status_cuenta_valido: null,
    },
    watch:
    {
        lista_items_por_cobrar: {
            handler: function(_val){
                appSearch.total_resultados = _val.length;
            }
        },
        items_agregados_para_cobrar: {
            handler: function(_a_cobrar) {
                appSearch.num_a_cobrar = _a_cobrar.length;
            },
            deep: true
        },
    },
    mounted: async function(){
        this.all_lista_items_por_pagar();
    },
    methods: {
        all_lista_items_por_pagar:async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuentas_x_cobrar_cliente/?cliente=' + appSearch.id_cliente + '&fecha_inicial=' + null + '&fecha_final=' + null);
            this.lista_items_por_cobrar = response.data.data.items_por_cobrar;
        },
        filtrar_lista_items_por_pagar:async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuentas_x_cobrar_cliente/?cliente=' + appSearch.id_cliente + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&busqueda=' + appSearch.busqueda);
            this.lista_items_por_cobrar = response.data.data.items_por_cobrar;
            appSearch.monto_total = response.data.data.totales.MONTO_TOTAL;
            appSearch.faltante = response.data.data.totales.SALDO_TOTAL;
            // if( this.lista_items_por_cobrar == '' || this.lista_items_por_cobrar == undefined || this.lista_items_por_cobrar == null)
            // {
            //     await appSearch.resetear_filtros();
            // }
        },
        calcular_nuevo_total_por_producto(_info)
        {
            if(_info.CANTIDAD_PRODUCTOS_A_PAGAR === null || _info.CANTIDAD_PRODUCTOS_A_PAGAR === undefined)
            {
                return 0;
            }
            return _info.CANTIDAD_PRODUCTOS_A_PAGAR * _info.COSTO_INDIVIDUAL
        },
        limitar_maximo_entrada_teclado: async function(_info) 
        {
            if(parseInt(_info.CANTIDAD_PRODUCTOS_A_PAGAR) > parseInt(_info.POR_COBRAR) || _info.CANTIDAD_PRODUCTOS_A_PAGAR.toString().length > _info.POR_COBRAR.toString().length) 
            {
                _info.CANTIDAD_PRODUCTOS_A_PAGAR = _info.POR_COBRAR;
            }
        },
        verificar_status_cuenta: async function(_status_cuenta, _id_cuenta)
        {
            if(!(_status_cuenta != "BORRADOR"  && _status_cuenta != "CREADO"))
            {
                const result = await Swal.fire({
                        title: "¿Desea cambiar el estaus de cuenta a Confirmado?",
                        html: "Si deseas agregar el producto, debes actualizar el status, de lo contrario no se agregará hasta actualizar",
                        icon: "question",
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK',
                        showCloseButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText:'Sí',
                        cancelButtonText:'No',
                        confirmButtonClass: 'btn btn-primary',
                        cancelButtonClass: 'btn btn-danger',
                });
                if (result.isConfirmed) 
                {
                    let data = {
                        ID_CUENTA_POR_COBRAR: _id_cuenta,
                        STATUS: "CONFIRMADO"
                    };
                    let response = await axios.put(GLOBAL_APISERVER + '/private/kubotix/contabilidad/status_cuenta/', data);

                    if (response.data.response == "success") 
                    {
                        this.status_cuenta_valido = true;
                        this.all_lista_items_por_pagar();
                    }
                }
                else 
                {
                    result.dismiss === Swal.DismissReason.cancel
                    this.status_cuenta_valido = false;
                }
            }
            else
            {
                this.status_cuenta_valido = true;
            }
        },

        agregar_item_a_lista: async function(_info) 
        {
            if (_info.CANTIDAD_PRODUCTOS_A_PAGAR > 0 && _info.POR_COBRAR > 0) 
            {
                this.status_cuenta_valido = true;
                await this.verificar_status_cuenta(_info.STATUS, _info.ID_CUENTA_POR_COBRAR);

                if (this.status_cuenta_valido == true) 
                {
                    _info.nuevo_total_por_producto = _info.CANTIDAD_PRODUCTOS_A_PAGAR * _info.COSTO_INDIVIDUAL;
                    const index = this.items_agregados_para_cobrar.findIndex(item => item.ID_ORDEN_SALIDA === _info.ID_ORDEN_SALIDA && item.PRODUCTO === _info.PRODUCTO);

                    if (index !== -1) 
                    {
                        this.items_agregados_para_cobrar[index].CANTIDAD_POR_PAGAR = _info.CANTIDAD_PRODUCTOS_A_PAGAR;
                        this.items_agregados_para_cobrar[index].TOTAL_X_PRODUCTO = _info.nuevo_total_por_producto;
                    }
                    else
                    {
                        this.items_agregados_para_cobrar.push({
                            ID_ORDEN_SALIDA_DETALLE: _info.ID_ORDEN_SALIDA_DETALLE,
                            ID_ORDEN_SALIDA: _info.ID_ORDEN_SALIDA,
                            PRODUCTO: _info.PRODUCTO,
                            REMISION: _info.REMISION,
                            CANTIDAD_POR_PAGAR: _info.CANTIDAD_PRODUCTOS_A_PAGAR,
                            COSTO_INDIVIDUAL: _info.COSTO_INDIVIDUAL,
                            TOTAL_X_PRODUCTO: _info.nuevo_total_por_producto,
                            PAGO: _info.PAGO,
                            ID_CUENTA_POR_COBRAR: _info.ID_CUENTA_POR_COBRAR
                        });
                    }
                    appModalCorte.datos_transaccion = this.items_agregados_para_cobrar;
                    appModalCorte.total_global = this.items_agregados_para_cobrar.reduce((total, item) => total + item.TOTAL_X_PRODUCTO, 0);
                }
            }
            else 
            {
                return toastr.warning("No puede agregar un item sin seleccionar la cantidad a pagar");
            }
        },
    }
});

var appModalCorte = new Vue({
    el: '#modal_corte',
    data: {
        datos_transaccion:[],

        //banderas
        pedido_confirmado:false,
        validacion_exitosa: null,

        ///datos generales del corte masivo
        forma_de_pago: "",
        descripcion: null,
        cliente: null,
        total_global: null,

        //categorias
        lista_categoria: [],
        categoria_primaria: "",
        categoria_secundaria: "",

        //datos transaccion cliente
        referencia_elegida: null,

        //verificar fecha historica
        check_fecha_historica: false,
        fecha_hoy: new Date().toISOString().split('Z')[0],
        fecha_historica: null,

        //permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        CNT_GRL_PERMISO_MOV_HISTORICOS: false,

        //archivos
        lista_archivos: [],
        control_numero_archivo: 0,
    },
    mounted: async function(){
        this.get_permiso_agregar_movimiento_historico();
        this.get_permiso_categorizar();
        this.get_lista_categorias();
    },

    methods: {
        mostrar_modal: async function ()
        {
            this.pedido_confirmado = false;
            $("#modal_corte").modal("show");
        },

        get_permiso_agregar_movimiento_historico: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/cuentas/modificar_movimientos_historicos/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_MOV_HISTORICOS = response.data.data.CNT_GRL_PERMISO_MOV_HISTORICOS;
            }
            else
            {
                this.CNT_GRL_PERMISO_MOV_HISTORICOS = false;
            }
        },

        get_permiso_categorizar: async function()
        {
            response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/permisos_contabilidad/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = response.data.data.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
            }
        },

        get_lista_categorias: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            if(response.data.response == "success")
            {
                this.lista_categoria = response.data.data;
            }
            else
            {
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./");
            }
        },
        
        recalcular_total_global: function() 
        {
            this.total_global = this.datos_transaccion.reduce((total, item) => total + item.TOTAL_X_PRODUCTO, 0);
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

        quitar_item_de_lista: async function(_index) 
        {
            if (_index >= 0 && _index < this.datos_transaccion.length) 
            {
                this.datos_transaccion.splice(_index, 1);
            }
            this.recalcular_total_global();
        },

        regresar_a_vista_anterior: async function()
        {
            this.pedido_confirmado = false;
        },

        avanzar_a_vista_siguiente: async function()
        {
            if(!this.datos_transaccion.length > 0)
            {
                return toastr.warning("No puede confirmar un pedido vacio");
            }
            else
            {
                this.pedido_confirmado = true;
            }
        },

        validaciones: function()
        {
            if (this.forma_de_pago == "" || this.forma_de_pago == null || this.forma_de_pago == undefined) 
            {
                this.validacion_exitosa = false;
                return toastr.warning("Por favor elija un tipo de pago");
            }
            if (this.CNT_GRL_PERMISO_MOV_HISTORICOS && this.check_fecha_historica == true && (this.fecha_historica == null || this.fecha_historica.trim() === ''))
            {
                this.validacion_exitosa = false;
                return toastr.warning("Debe seleccionar una fecha histórica completa");
            }
            if(new Date(this.fecha_historica + 'Z') > new Date(this.fecha_hoy + 'Z')) 
            {
                this.validacion_exitosa = false;
                return toastr.warning("Debe seleccionar una fecha pasada");
            }
            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if (this.categoria_primaria == null || this.categoria_primaria.trim() === '')
                {
                    this.validacion_exitosa = false;
                    return toastr.warning("Debe elegir una categoría primaria");
                }
                if (this.categoria_secundaria == null || this.categoria_secundaria.trim() === '')
                {
                    this.validacion_exitosa = false;
                    return toastr.warning("Debe elegir una categoría secundaria");
                }
            }
            let mensaje = null;
            this.lista_archivos.forEach((archivo, index) => {
                if(archivo.DROPZONE)
                {
                    if(archivo.DROPZONE.files.length == 0)
                    {
                        this.validacion_exitosa = false;
                        mensaje = '¡Olvidaste cargar el archivo ' + (index + 1) + '!';
                    }
                    if(archivo.IDENTIFICADOR.trim() === '')
                    {
                        this.validacion_exitosa = false;
                        mensaje = 'El campo de identificación del archivo ' + (index + 1) + " no puede estar vacío";
                    }
                }
            });
            if (mensaje)
            {
                toastr.warning(mensaje);
            }
            else
            {
                this.validacion_exitosa = true;
            }
        },

        enviar_datos: async function()
        {
            await this.validaciones();
            if(this.validacion_exitosa === true)
            {
                bloquear_elemento('body', '#000000', 0.7, null, null);
                bloquear_elemento($("#modal_corte"), '#000000', 0.5, 'primary', 'Procesando cobro masivo');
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

                    let archivos_registro = this.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));
                    const datos_corte = {
                        ID_CLIENTE:global_id_cliente,
                        DESCRIPCION: this.descripcion,
                        FORMA_DE_PAGO: this.forma_de_pago,
                        REFERENCIA: this.referencia_elegida,
                        FECHA: this.fecha_historica,
                        FECHA_HISTORICA: this.check_fecha_historica,
                        ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                        ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria,
                        ARCHIVOS: archivos_registro,
                        ITEMS: [...this.datos_transaccion]  // Copia de datos_transaccion
                    };

                    let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cobros_masivos/', datos_corte);
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then( () => {
                        if (response.data.response == "success")
                        {
                            window.location.href = "./?view=kubotix_contabilidad-cobros-masivos";
                            window.history.pushState(null, null, "./");
                        }
                    });
                }
                catch (error)
                {
                    global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al obtener datos de apertura de caja:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
                }
                desbloquear_elemento($("#modal_corte"));
                desbloquear_elemento('body');

                $("#modal_corte").modal("hide");
                this.pedido_confirmado = false;
            }
        },
    }
});

