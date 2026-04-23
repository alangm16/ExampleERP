axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        monto_ingreso: 0,
        monto_acumulado: 0,
        monto_faltante: 0,
        cantidad_productos: 0,
        entrada_general: "0",
        umbral_monto_subtotal: 0.1,
        id_cuenta: 0,
    },
    mounted: function () {
        this.id_cuenta = parseInt(global_id_cuenta);
        this.validar_entrada_vista();
    },
    methods: {
        validar_entrada_vista: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/permiso_agregar_cobro_ingreso_a_cuenta_detallado/?id_cuenta=' + global_id_cuenta);
            response = response.data;
            if(response.response != "success")
            {
                Swal.fire({
                    title: response.title,
                    html: response.message,
                    icon: response.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-cobrar";
                    window.history.pushState(null, null, "./");
                });
            }
            else
            {
                appContent.codigo_orden = response.data.CODIGO_ORDEN;
                appContent.status_cuenta = response.data.STATUS;
                appContent.monto = response.data.SALDO;
                this.monto_ingreso = response.data.SALDO;
                await appContent.get_detalle_productos();
            }
        },

        llenar_entrada_general: function()
        {
            
            if(this.entrada_general == "" || this.entrada_general === null)
            {
                this.entrada_general = 0;
                return toastr.error("El campo no puede estar vacío, colocaremos la entrada en 0, pero  no se hará ningún cálculo.");
            }
            else
            {
                this.entrada_general = parseInt((this.entrada_general+"").replace(/[\+\-\.\,]/g, ''));
            }
            
            if(isNaN(this.entrada_general))
            {
                this.entrada_general = 0;
                return toastr.error("Entrada inválida, colocaremos la entrada en 0, pero  no se hará ningún cálculo.");
            }

            let inputs_ajustados_maximo = 0;
            for (let i = 0; i < appContent.detalle_productos.length; i++)
            {
                if (appContent.detalle_productos[i].PIEZAS_COBRABLES >= this.entrada_general)
                {
                    appContent.detalle_productos[i].COBRADOS = parseInt(this.entrada_general); 
                }
                else
                {
                    inputs_ajustados_maximo ++;
                    appContent.detalle_productos[i].COBRADOS = appContent.detalle_productos[i].PIEZAS_COBRABLES;
                }
                appContent.actualizar_subtotal(i);
            }
            if(inputs_ajustados_maximo > 0)
                toastr.warning("La entrada general supera el máximo por cobrar de " + inputs_ajustados_maximo + " campos y se han ajustado al máximo por cobrar.");
            
            appContent.actualizar_montos();
        },

        guardar: async function()
        {
            appContent.guardar();
        }
    }
});

var appContent = new Vue({
    el: "#vue-content",
    data: {
        id_cuenta: 1,
        codigo_orden: '',
        status_cuenta: '',
        detalle_productos: [],

        monto: 0,
        referencia: '',
        descripcion: '',
        identificador_archivo: '',

        dropzone_archivo:null,
        archivo_subido: false,

        lista_formas_pago: [],
        forma_pago_elegida: null,
        
        //categorización de ingreso
        lista_categorias:[],
        categoria_primaria: null,
        categoria_secundaria: null,

        //Permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        CONFIG: {},
        
        // Historial de movimientos
        historial_producto: {},        
    },
    watch:
    {
        detalle_productos: 
        {
            handler: function(valor)
            {
                appSearch.cantidad_productos = valor.reduce(function(acumulador, producto) {
                    return acumulador +  parseInt(producto.COBRADOS);
                }, 0);
            },
            deep: true
        },

        monto: 
        {
            handler: function(valor)
            {
                appSearch.monto_ingreso = valor;
            }
        }
    },
    mounted: async function () {
        let th = this;
        this.id_cuenta = parseInt(global_id_cuenta);
        this.dropzone_archivo = new Dropzone (  "#dropzone-archivo-ingreso",
                                                    {
                                                        url: GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuentas/upload_archivos/?folder=i",
                                                        paramName: "myFile",
                                                        autoProcessQueue: false, 
                                                        acceptedFiles: ".xlsx, .xls, .pdf, .txt, .xml, .jpg, .png, .gif, .jpeg",
                                                        maxFiles: 1,
                                                        addRemoveLinks: true,
                                                        dictRemoveFile: "Quitar archivo",
                                                        headers: {
                                                            'token': GLOBAL_TOKEN,
                                                            'sesion': GLOBAL_SESION
                                                        },
                                                        maxfilesexceeded: function(file) {
                                                            this.removeFile(file);
                                                            return toastr.error("Ya no se pueden agregar más archivos");
                                                        },
                                                        success: function(file, response)
                                                        {
                                                            th.nombre_archivo_repo = response.filename;
                                                            th.archivo_subido = true;
                                                        },

                                                        removedfile: function(file)
                                                        {
                                                            th.archivo_subido = false;
                                                            let _ref;
                                                            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
                                                            
                                                        }
                                                    }
        );

        await this.get_all_config();        
        await this.get_configuraciones_generales();
        await this.get_lista_categorias_ingresos_egresos();
        await this.get_lista_formas_pago();
    },
    methods: {
        get_lista_formas_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/formas_pago/');
            this.lista_formas_pago = response.data.data;
        },
        get_configuraciones_generales: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/permisos_contabilidad/');
            if(response.data.response == "success")
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = response.data.data.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR?? false;
            }
            else
            {
                this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = false;
            }
        },
        get_lista_categorias_ingresos_egresos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            this.lista_categorias = response.data.data;
        },
        get_detalle_productos: async function()
        {    
            Swal.fire({
                title: 'Procesando',
                html: 'Cargando productos...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/detalle_productos_para_ingreso/?id_cuenta=' + global_id_cuenta);
            Swal.close();
            response = response.data;
                        
            if(response.response != "success")
            {
                Swal.fire({
                    title: response.title,
                    html: response.message,
                    icon: response.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then( ()=>{
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-cobrar";
                    window.history.pushState(null, null, "./");
                });
            }
            else
            {
                this.detalle_productos = response.data;
                this.actualizar_montos();
            }
        },
        actualizar_montos: function(){
            appSearch.monto_acumulado = this.detalle_productos.reduce(function(acumulador, producto) {
                return acumulador + (producto.COSTO_INDIVIDUAL * producto.COBRADOS);
            }, 0);

            this.monto = appSearch.monto_acumulado;
            appSearch.monto_faltante = appSearch.monto_ingreso - appSearch.monto_acumulado;
        },

        actualizar_cobrados: function(_index, _cantidad)
        {
            this.detalle_productos[_index].COBRADOS = parseInt(_cantidad.replace(/[\+\-\.\,]/g, ''));
            if(this.detalle_productos[_index].COBRADOS < 0 || this.detalle_productos[_index].COBRADOS > this.detalle_productos[_index].PIEZAS_COBRABLES)
            {
                toastr.error("No puedes ingresar cantidades negativas ni superiores a " + this.detalle_productos[_index].PIEZAS_COBRABLES+ ". Se colocará el máximo posible por cobrar");
                this.detalle_productos[_index].COBRADOS = this.detalle_productos[_index].PIEZAS_COBRABLES;
            }
            this.actualizar_subtotal(_index);
            this.actualizar_montos();
        },
        
        actualizar_subtotal: function(_index)
        {
            this.detalle_productos[_index].SUBTOTAL = parseFloat(this.detalle_productos[_index].COBRADOS * this.detalle_productos[_index].COSTO_INDIVIDUAL).toFixed(2);
        },

        revisar_campo_vacio: function(_index)
        {
            if((this.detalle_productos[_index].COBRADOS + "") == "" || (this.detalle_productos[_index].COBRADOS + "") === null)
            {
                toastr.error("El campo no puede estar vacío, colocaremos la entrada en 0");
                this.detalle_productos[_index].COBRADOS = 0;
            }
            else
            {
                this.detalle_productos[_index].COBRADOS = parseInt((this.detalle_productos[_index].COBRADOS+"").replace(/[\+\-\.\,]/g, ''));
            }
            
            if(isNaN(this.detalle_productos[_index].COBRADOS))
            {
                toastr.error("Entrada inválida, colocaremos la entrada en 0");
                this.detalle_productos[_index].COBRADOS = 0;
            }
            else if(this.detalle_productos[_index].COBRADOS < 0 || this.detalle_productos[_index].COBRADOS > this.detalle_productos[_index].PIEZAS_COBRABLES)
            {
                toastr.error("No puedes ingresar cantidades negativas ni superiores a " + this.detalle_productos[_index].PIEZAS_COBRABLES+ ". Se colocará el máximo posible por cobrar");
                this.detalle_productos[_index].COBRADOS = this.detalle_productos[_index].PIEZAS_COBRABLES;
            }
            this.actualizar_subtotal(_index);
            this.actualizar_montos();
        },

        cambiar_monto_ingreso: function()
        {
            this.monto = parseFloat(this.monto.replace(/[\+\-\,]/g, ''));
            appSearch.monto_ingreso = this.monto;
            appSearch.monto_faltante = appSearch.monto_ingreso - appSearch.monto_acumulado;
        },

        guardar: async function()
        {
            if(this.forma_pago_elegida == null)
                return toastr.error("Elige un método o forma de pago");
            if(this.monto == null || this.monto =='' || isNaN(parseFloat(this.monto)) || parseFloat(this.monto) <= 0)
                return toastr.error("Ingresa una cantidad válida");
            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '')
            {
                if(this.dropzone_archivo.files.length == 0)
                    return toastr.error("Olvidaste agregar un archivo");
            }
            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if(this.categoria_primaria == null || this.categoria_secundaria == null || this.categoria_primaria == '' || this.categoria_secundaria == '')
                    return toastr.error("Debes elegir una categoría primaria y secundaria para tus movimientos");
            }

            bloquear_elemento('body', '#000000', 0.7, null, null);

            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '' && !this.archivo_subido)
            {
                const uploadPromise = new Promise((resolve, reject) => {
                    this.dropzone_archivo.options.autoProcessQueue = false; // Desactiva la subida automática
          
                    this.dropzone_archivo.options.maxfilesexceeded = function (file) {
                        this.removeFile(file);
                        reject(new Error("Ya no se pueden agregar más archivos"));
                    };
          
                    this.dropzone_archivo.on("success", function (file, response) {
                        resolve(response.filename);
                    });
          
                    this.dropzone_archivo.on("error", function (file, errorMessage) {
                        reject(new Error(errorMessage));
                    });
          
                    this.dropzone_archivo.processQueue(); // Inicia la subida del archivo en el Dropzone actual
                });

                await uploadPromise;
                if( this.nombre_archivo_repo == null || this.nombre_archivo_repo =='')
                {
                    toastr.error("Error inesperado al intentar subir el archivo");
                }
            }

            let data =  {
                            ID_CUENTA_POR_COBRAR: this.id_cuenta,
                            MONTO: this.monto,
                            DESCRIPCION: this.descripcion,
                            FORMA: this.forma_pago_elegida,
                            REFERENCIA: this.referencia,
                            DETALLE_PRODUCTOS: this.detalle_productos,
                            ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                            ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria,
            };

            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '' && this.archivo_subido)
            {
                data.ARCHIVO = {
                    IDENTIFICADOR: this.identificador_archivo,
                    NOMBRE_REPOSITORIO: this.nombre_archivo_repo
                }
            }


            let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/agregar/cobro_a_cuenta_detallado/', data);
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then(() =>{
                desbloquear_elemento('body');
            });
            
            if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                global_esconder_modal('vue-modal-agregar-pago');
                setTimeout(() => {
                    Swal.close();
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-cobrar";
                    window.history.pushState(null, null, "./");
                }, 1500);
            }
            
            desbloquear_elemento('body');
        },
         //Función para obtener la configuración de la instancia
        get_all_config: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/general/all_variables/');
            this.CONFIG = response.data.data;
        },
        
        mostrar_modal_historial: function(producto) {
            if (!producto.MOVIMIENTOS_INGRESOS || producto.MOVIMIENTOS_INGRESOS.length === 0) {
                Swal.fire({
                    title: "Sin movimientos",
                    text: "Este producto no tiene movimientos en la bitácora",
                    icon: "info"
                });
                return;
            }

            appModal.historial_producto = producto;
            $('#vue-modal-historial-movimientos').modal('show');
        },

        formatDate: function(fecha) {
            if (!fecha) return 'N/A';
            const date = new Date(fecha);
            return date.toLocaleDateString('es-MX', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        },

        formatTime: function(fecha) {
            if (!fecha) return 'N/A';
            const date = new Date(fecha);
            return date.toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        formatCurrency: function(monto) {
            if (!monto || isNaN(parseFloat(monto))) return '$0.00';
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(parseFloat(monto));
        },
    }
});

var appModal = new Vue({
    el: '#vue-modal-historial-movimientos',
    data: {
        historial_producto: {},
    },
    mounted: function() {
        // Inicialización del modal si es necesaria
    },
    methods: {
        formatDate: function(fecha) {
            if (!fecha) return 'N/A';
            const date = new Date(fecha);
            return date.toLocaleDateString('es-MX', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        },

        formatTime: function(fecha) {
            if (!fecha) return 'N/A';
            const date = new Date(fecha);
            return date.toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        formatCurrency: function(monto) {
            if (!monto || isNaN(parseFloat(monto))) return '$0.00';
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(parseFloat(monto));
        },

        cerrar_modal: function() {
            $('#vue-modal-historial-movimientos').modal('hide');
        }
    }
});

