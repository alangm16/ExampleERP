axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        monto_egreso: 0,
        cantidad_productos: 0,
        entrada_general: "0",
        id_cuenta: 0,
    },
    mounted: function () {
        this.id_cuenta = parseInt(global_id_cuenta);
        this.validar_entrada_vista();
    },
    methods: {
        validar_entrada_vista: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/permiso_agregar_pago_egreso_a_cuenta_detallado/?id_cuenta=' + global_id_cuenta);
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
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-pagar";
                    window.history.pushState(null, null, "./");
                });
            }
            else
            {
                appContent.codigo_orden = response.data.CODIGO_ORDEN;
                appContent.status_cuenta = response.data.STATUS;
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
                if (appContent.detalle_productos[i].POR_PAGAR >= this.entrada_general)
                {
                    appContent.detalle_productos[i].PIEZAS_PAGABLES = parseInt(this.entrada_general); 
                }
                else
                {
                    inputs_ajustados_maximo ++;
                    appContent.detalle_productos[i].PIEZAS_PAGABLES = appContent.detalle_productos[i].POR_PAGAR;
                }
                appContent.actualizar_subtotal(i);
            }
            if(inputs_ajustados_maximo > 0)
                toastr.warning("La entrada general supera el máximo por pagar de " + inputs_ajustados_maximo + " campos y se han ajustado al máximo permitido.");
            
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

        lista_formas_pago: [],
        forma_pago_elegida: null,
        monto: 0,
        referencia: '',
        descripcion: '',
        identificador_archivo: '',
    
        dropzone_archivo:null,
        archivo_subido: false,
        nombre_archivo_repo: '',
        
        lista_archivos: [],
        control_numero_archivo: 0,
        
        //categorización de egreso
        lista_categorias:[],
        categoria_primaria: null,
        categoria_secundaria: null,

        //Permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        permiso_mov_historico: false,
        check_fecha_historica: false,
        fecha_historica: null,
        fecha_hoy: new Date().toISOString().split('Z')[0],

    },
    watch:
    {
        detalle_productos: 
        {
            handler: function(valor)
            {
                appSearch.cantidad_productos = valor.reduce(function(acumulador, producto) {
                    return acumulador + parseInt(producto.PIEZAS_PAGABLES);
                }, 0);
            },
            deep: true
        },

        monto: 
        {
            handler: function(valor)
            {
                appSearch.monto_egreso = !isNaN(parseFloat(valor)) ? parseFloat(valor) : 0;
            }
        }
    },
    mounted: async function () {
        let th = this;
        this.id_cuenta = parseInt(global_id_cuenta);

        this.dropzone_archivo = new Dropzone (  "#dropzone-archivo-egreso",
                                                    {
                                                        url: GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuentas/upload_archivos/?folder=e",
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
        await this.get_configuraciones_generales();
        await this.get_lista_categorias_ingresos_egresos();
        await this.get_lista_formas_pago();
        this.get_permiso_agregar_movimiento_histotico();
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
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/detalle_productos_para_egreso/?id_cuenta=' + global_id_cuenta);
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
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-pagar";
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
            this.detalle_productos = Object.values(this.detalle_productos);
            appSearch.monto_acumulado = this.detalle_productos.reduce(function(acumulador, producto) {
                return parseFloat(acumulador) + (parseFloat(producto.COSTO_INDIVIDUAL) * parseInt(producto.PIEZAS_PAGABLES));
            }, 0);

            this.monto = appSearch.monto_acumulado;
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

        identificador_extension(_identificador, _nombre_en_repo) {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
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

        validar: async function()
        {
            if(this.forma_pago_elegida == null)
            {
                toastr.warning("Elige un método o forma de pago");
                return false;
            }

            if(this.monto == null || this.monto =='' || isNaN(parseFloat(this.monto)) || parseFloat(this.monto) <= 0)
            {
                toastr.warning("Ingresa una cantidad válida");
                return false;
            }

            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if(this.categoria_primaria == null || this.categoria_secundaria == null || this.categoria_primaria == '' || this.categoria_secundaria == '')
                {
                    toastr.error("Debes elegir una categoría primaria y secundaria para tus movimientos");
                    return false;
                }
            }
            this.lista_archivos.forEach((archivo, index) => {
                if(archivo.DROPZONE)
                {
                    if(archivo.DROPZONE.files.length == 0)
                    {
                        mensaje = '¡Olvidaste cargar el archivo ' + (index + 1) + '!';
                        return false;
                    }
                    if(archivo.IDENTIFICADOR.trim() === '') {
                        mensaje = 'El campo de identificación del archivo ' + (index + 1) + " no puede estar vacío";
                        return false;
                    }
                }
                
            });
            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '')
            {
                if(this.dropzone_archivo.files.length == 0)
                {
                    toastr.error("Olvidaste agregar un archivo");
                    return false;
                }
            }            

            if(this.check_fecha_historica)
            {
                let fecha = new Date();
                fecha.setTime(fecha.getTime() - (fecha.getTimezoneOffset() * 60 * 1000));
                this.fecha_hoy = (fecha.toISOString().split('Z')[0]);

                if(this.fecha_historica == null || this.fecha_historica.trim() === '')
                {
                    toastr.warning("fecha incompleta, por favor seleccione una fecha");
                    return false; 
                }
                if(new Date(this.fecha_historica + 'Z') > new Date(this.fecha_hoy + 'Z'))
                {
                    toastr.warning("Debe seleccionar una fecha actual o pasada");
                    return false;
                }
            }
            return true;
        },

        actualizar_unidades_a_pagar: function(_index, _cantidad)
        {
            this.detalle_productos[_index].PIEZAS_PAGABLES = parseInt(_cantidad.replace(/[\+\-\.\,]/g, ''));
            if(this.detalle_productos[_index].PIEZAS_PAGABLES < 0 || this.detalle_productos[_index].PIEZAS_PAGABLES > this.detalle_productos[_index].POR_PAGAR)
            {
                toastr.error("No puedes ingresar cantidades negativas ni superiores a " + this.detalle_productos[_index].POR_PAGAR+ ". Se colocará el máximo posible por pagar");
                this.detalle_productos[_index].PIEZAS_PAGABLES = this.detalle_productos[_index].POR_PAGAR;
            }
            this.actualizar_subtotal(_index);
            this.actualizar_montos();
        },
        
        actualizar_subtotal: function(_index)
        {
            this.detalle_productos[_index].SUBTOTAL = parseFloat(this.detalle_productos[_index].PIEZAS_PAGABLES * this.detalle_productos[_index].COSTO_INDIVIDUAL);
        },

        revisar_campo_vacio: function(_index)
        {
            if((this.detalle_productos[_index].PIEZAS_PAGABLES + "") == "" || (this.detalle_productos[_index].PIEZAS_PAGABLES + "") === null)
            {
                toastr.error("El campo no puede estar vacío, colocaremos la entrada en 0");
                this.detalle_productos[_index].PIEZAS_PAGABLES = 0;
            }
            else
            {
                this.detalle_productos[_index].PIEZAS_PAGABLES = parseInt((this.detalle_productos[_index].PIEZAS_PAGABLES+"").replace(/[\+\-\.\,]/g, ''));
            }
            
            if(isNaN(this.detalle_productos[_index].PIEZAS_PAGABLES))
            {
                toastr.error("Entrada inválida, colocaremos la entrada en 0");
                this.detalle_productos[_index].PIEZAS_PAGABLES = 0;
            }
            else if(this.detalle_productos[_index].PIEZAS_PAGABLES < 0 || this.detalle_productos[_index].PIEZAS_PAGABLES > this.detalle_productos[_index].POR_PAGAR)
            {
                toastr.error("No puedes ingresar cantidades negativas ni superiores a " + this.detalle_productos[_index].POR_PAGAR+ ". Se colocará el máximo posible por cobrar");
                this.detalle_productos[_index].PIEZAS_PAGABLES = this.detalle_productos[_index].POR_PAGAR;
            }
            this.actualizar_subtotal(_index);
            this.actualizar_montos();
        },

        get_generic_dropzone: function(_id_control, _index)
        {
            let th = this;
            Dropzone.autoDiscover = false;
            return new Dropzone (   "#dropzone-archivo-"+_id_control,
                                    {
                                        url: GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuentas/upload_archivos/?folder=e",
                                        paramName: "myFile",
                                        autoProcessQueue: false, 
                                        acceptedFiles: ".xlsx, .xls, .pdf, .txt, .xml, .jpg, .png, .gif, .jpeg",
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

        guardar: async function()
        {
            var th = this;
            if(!await this.validar())
                return;

            let archivo = null;
                
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-agregar-pago"), '#000000', 0.5, 'primary', 'Procesando orden de compra');

            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '' && !this.archivo_subido)
            {
                const uploadPromise_archivo = new Promise((resolve, reject) => {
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

                await uploadPromise_archivo;
                if( this.nombre_archivo_repo == null || this.nombre_archivo_repo =='')
                {
                    toastr.error("Error inesperado al intentar subir el archivo");
                }
                else
                {
                    archivo = {
                                ID: "",
                                IDENTIFICADOR: this.identificador_archivo,
                                NOMBRE_REPOSITORIO: this.nombre_archivo_repo
                                
                            }
                }
            }

            const uploadPromises = [];

            if(this.lista_archivos.length >= 0)
            {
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
                    let archivos_registro = th.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));
                    if(archivo)
                        archivos_registro.push(archivo);

                    let data =  {
                                        
                        ID_CUENTA_POR_PAGAR: this.id_cuenta,
                        MONTO: this.monto,
                        DESCRIPCION: this.descripcion,
                        FORMA: this.forma_pago_elegida,
                        REFERENCIA: this.referencia,
                        DETALLE_PRODUCTOS: this.detalle_productos,
                        ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                        ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria,
                        FECHA_HISTORICA: this.check_fecha_historica ? this.fecha_historica : null,
                        ARCHIVOS: archivos_registro
                    };

                    let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/agregar/pago_a_cuenta_detallado/', data);

                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() =>{
                        appSearch.desbloquear_elemento('body');
                    });

                    
                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                        setTimeout(() => {
                            Swal.close();
                            window.location.href = "./?view=kubotix_contabilidad-cuentas-por-pagar";
                            window.history.pushState(null, null, "./");
                        }, 1500);
                    }
                }
            }
            catch (error)
            {
                Swal.fire({
                    title: "¡Error inesperado!",
                    html: error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() =>{
                    window.location.href = "./?view=kubotix_contabilidad-cuentas-por-pagar";
                    window.history.pushState(null, null, "./");
                });
            }

            desbloquear_elemento('body');
        }
    }
});

