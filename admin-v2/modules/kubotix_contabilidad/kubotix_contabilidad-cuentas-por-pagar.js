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

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        lista_status: [],
        status_elegido: null,

        lista_proveedores: [],
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_tipos_cuentas: [],
        tipo_cuenta_elegida: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
        almacen:"",
        todas_almacens:[]
    },
    mounted: function () {
        this.get_lista_proveedores();
        this.get_lista_almacenes();
        this.get_lista_status();
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        get_lista_status: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/status_cuentas/');
            this.lista_status = response.data.data;
        },

        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;

        },

        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_cuentas();

            desbloquear_elemento('body');
        },

        show_modal_insertar: function ()
        {
            appModalRegistro.set_datos_insertar();
            appModalRegistro.operacion = "insertar";

            $("#modal-titulo").html('Agregar nueva cuenta');
            global_mostrar_modal('vue-modal-insertar-editar');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_cuentas: [],
        cuenta_elegida: null,

        //Control de paginación
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas:null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_registros: 0,

        //Permisos
        permiso_detalle: false,
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
        PERMISO_ELIMINACION: false,
        FEATURE_NUBEESTANCIA: false,
    },
    watch:
    {
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR(valor_nuevo, valor_anterior)
        {
            appModalAgregarPago.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR = valor_nuevo;
        }
    },
    mounted: function(){
        this.get_configuraciones_generales();

        this.get_total_resultados();
        this.filtrar_cuentas();
        this.get_privilegios();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuentas_por_pagar/?proveedor=' + appSearch.proveedor_elegido + '&almacen=' + appSearch.almacen_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null + '&status=' + appSearch.status_elegido + '&tipo_cuenta=' + appSearch.tipo_cuenta_elegida);
            this.cantidad_total_registros = parseInt(response.data.NUM_CUENTAS);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/cuentas_por_pagar/?proveedor=${appSearch.proveedor_elegido}&almacen=${appSearch.almacen_elegido}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}&status=${appSearch.status_elegido}&tipo_cuenta=${appSearch.tipo_cuenta_elegida}`);
            this.lista_cuentas = response.data.data;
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

        get_privilegios: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/privilegios_usuario/');
            if(response.data.response == "success")
            {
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

        agregar_pago_cuenta: function (_id_cuenta, _detallable, _orden)
        {
            let th = this;
            if(_orden)
            {
                if(_detallable == null)
                {
                    Swal.fire({
                        title: '¿Quieres detallar el egreso?',
                        icon: 'question',
                        html:
                            '<b>ESTA ACCIÓN NO SE PODRÁ DESHACER</b> <br><br>' +
                            '<b>Detallar un egreso</b>  te permitirá determinar qué productos te están pagando respecto a la orden de compra, así como la cantidad de piezas de cada uno. <br>' +
                            'Si decides <b>no detallarlo</b>, el resto de egresos de la cuenta no se podrán detallar más adelante.',
                        showCloseButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText:'Sí, quiero detallarlo',
                        cancelButtonText:'No necesito detallarlo',
                        confirmButtonClass: 'btn btn-primary',
                        cancelButtonClass: 'btn btn-danger',
                    }).then((result) =>{
                        if(result.isConfirmed)
                        {
                            th.ir_agregar_egreso_detallado(_id_cuenta);
                        }
                        else if(result.dismiss === Swal.DismissReason.cancel)
                        {
                            th.show_modal_agregar_pago(_id_cuenta);
                        }
                    });
                }
                else if(_detallable == "1")
                {
                    this.ir_agregar_egreso_detallado(_id_cuenta);
                }
                else if(_detallable == "0")
                {
                    this.show_modal_agregar_pago(_id_cuenta);
                }
                else
                {
                    Swal.fire({
                        title: "¡Error inesperado!",
                        html: "Opción inválida en configuración de detallado de ingresos de la cuenta <br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() =>{
                        window.location.href = "./?view=kubotix_contabilidad-cuentas-por-cobrar";
                        window.history.pushState(null, null, "./");
                    });
                }
            }
            else
            {
                this.show_modal_agregar_pago(_id_cuenta);
            }
        },

        ir_agregar_egreso_detallado: function(_id_cuenta)
        {
            $("#id_cuenta").val(_id_cuenta);
            $('#form-operar-cuenta').attr("action", "./?view=kubotix_contabilidad-agregar-egreso-detallado");
            document.querySelector('#form-operar-cuenta').submit();
        },

        show_modal_agregar_pago: async function(_id)
        {
            await appModalAgregarPago.set_datos_insertar(_id);
            $("#modal-titulo-agregar-pago").html('Agregar pago a cuenta (ID: ' + _id +')');
            global_mostrar_modal('vue-modal-agregar-pago');
        },

        show_modal_editar: function(_id, _status, _proveedor, _almacen, _tipo_cuenta, _monto_estimado, _monto_total, _monto_pagable, _saldo)
        {
            appModalRegistro.set_datos_actualizar(_id, _status, _proveedor, _almacen, _tipo_cuenta, _monto_estimado, _monto_total, _monto_pagable, _saldo);
            appModalRegistro.operacion = "editar";

            $("#modal-titulo").html('Actualizar cuenta (ID: ' + _id +')');
            global_mostrar_modal('vue-modal-insertar-editar');
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_cuentas();
            desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cuentas();
            desbloquear_elemento('body');
        },

        revisar_detalle_orden(_id_orden) 
        {
            $("#id_cuenta").val(_id_orden);
            $('#form-operar-cuenta').attr("action", "./?view=kubotix_contabilidad-revisar-por-pagar");
            document.querySelector('#form-operar-cuenta').submit();
        },
        eliminar_cuenta_por_pagar: async function(_id){
            //Inicio alert
            Swal.fire({
                title: "¿Seguro que deseas eliminar esta cuenta por pagar?",
                text: "Todos los registros se actualizarán y no podrás recuperarla",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Eliminar"
            }).then(async (result) => {
                if (result.isConfirmed) {
                    //Pedir comentario para bitacora
                    Swal.fire({
                        title: "Motivo de eliminación",
                        input: "text",
                        inputPlaceholder: "¿Porque quieres eliminar esta cuenta?",
                        inputAttributes: {
                            maxlength: 200,
                            autocapitalize: "off",
                            autocorrect: "off"
                        },
                        showCancelButton: true,
                        confirmButtonText: "Continuar",
                        cancelButtonText: "Cancelar",
                        preConfirm: (comentario) => {
                            if (!comentario || comentario.trim().length === 0) {
                                Swal.showValidationMessage("Debes escribir un comentario.");
                            }
                            return comentario;
                        }
                    }).then(async (result2) => {

                        if (!result2.isConfirmed) return;

                        const comentarios = result2.value;


                        try {
                            // Mostrar pantalla de carga
                            Swal.fire({
                                title: "Eliminando cuenta por pagar",
                                text: "Por favor espera un momento.",
                                icon: "warning",
                                allowOutsideClick: false, // Evita que el usuario cierre el modal
                                allowEscapeKey: false,    // Evita cerrar con ESC
                                allowEnterKey: false,     // Evita cerrar con Enter
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading(); // Muestra el spinner de carga
                            }
                        });

                        let response = await axios.delete(GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuenta_por_pagar/?id=" + _id,
                            {
                                data: {comentarios}
                            }
                        );

                         // Cerrar pantalla de carga
                        Swal.close();
                        //console.log(response);
                        if (response.data.response === "success") {
                            Swal.fire({
                                title: "Eliminada correctamente",
                                text: "Has eliminado esta cuenta por pagar.",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                            this.filtrar_cuentas();    //Actualizar lista
                        } else {
                            Swal.fire({
                                title: response.data.title,
                                html: response.data.message,
                                icon: "error"
                            });
                        }
                    }catch (error) {
                        Swal.fire({
                            icon: "error",
                            title: "Error de comunicación",
                            text: "No se pudo conectar con el servidor. Intenta nuevamente.",
                            footer: error.message
                        });
                        }
                    });

                }
            });
            //Fin alert
        }
    }
        
});

var appModalRegistro = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        id:'',

        lista_proveedores: [],
        proveedor_elegido: null,

        lista_almacenes: [],
        almacen_elegido: null,

        lista_status: [],
        status_elegido: null,

        lista_tipos_cuentas: [],
        cuenta_elegida: null,

        lista_archivos: [],
        control_numero_archivo: 0,
        monto_estimado: null,
        monto_total: 0,
        monto_pagable: 0,
        saldo: 0,
        operacion: 'insertar',

    },
    mounted: function () {
        this.get_lista_proveedores();
        this.get_lista_almacenes();
        this.get_lista_status();
        this.get_lista_tipos_cuentas();
    },
    methods: {
        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        get_lista_almacenes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/all_almacenes/');
            this.lista_almacenes = response.data.data;
        },

        get_lista_status: async function()
        {
            let th = this;
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/status_cuentas/');
            if(this.operacion == 'editar')
            {
                this.lista_status = response.data.data.filter((status) => {
                    if(th.status_elegido == 'BORRADOR')
                        return status != "PAGADO";
                    else if(th.status_elegido == 'COMPLETADO')
                        return status == "COMPLETADO";
                    else if(th.status_elegido == 'CANCELADO')
                        return status == "CANCELADO";
                    else if(th.status_elegido == 'PAGADO')  // <-- Nueva condición para PAGADO
                        return status == "PAGADO";
                    else if(th.status_elegido == 'PROCESO')
                        return status == "PROCESO";
                    else
                        return status != "BORRADOR" && status != "CANCELADO" && status != "PAGADO";
                });
            }
            else
            {
                this.lista_status = response.data.data.filter((status) => {
                        return status != "PAGADO";
                });
            }
        },

        get_lista_tipos_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/catalogo_tipos_cuentas/');
            this.lista_tipos_cuentas = response.data.data;
        },
        
        set_datos_actualizar: async function(_id, _status, _proveedor, _almacen, _tipo_cuenta, _monto_estimado, _monto_total, _monto_pagable, _saldo)
        {
            this.id = _id;
            this.status_elegido = _status;
            this.proveedor_elegido = _proveedor;
            this.almacen_elegido = _almacen;
            this.cuenta_elegida = _tipo_cuenta;
            this.monto_estimado = _monto_estimado;
            this.monto_total = _monto_total;
            this.monto_pagable = _monto_pagable;
            this.saldo = _saldo;

            await this.get_lista_status();

            if(_status !== 'PAGADO' && _status !== 'CANCELADO')
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/archivos/cuenta_por_pagar_by_id/?id_cuenta='+_id);
                this.lista_archivos = response.data.data;
                for(let i = 0; i <= this.lista_archivos.length; i++)
                {
                    this.lista_archivos[i].CONTROL = this.control_numero_archivo ++;
                    if(this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("pdf"))
                    {
                        this.lista_archivos[i].FILETYPE_ICON = "far fa-file-pdf";
                    }
                    else
                    {
                        if(this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("xlsx") || this.lista_archivos[i].NOMBRE_REPOSITORIO.includes("xls"))
                        {
                            this.lista_archivos[i].FILETYPE_ICON = "far fa-file-excel";
                        }
                        else
                        {
                            this.lista_archivos[i].FILETYPE_ICON = "far fa-file-alt";
                        }
                    }
                }
            }
            else
            {
                this.lista_archivos = []; // Limpiar archivos para PAGADO/CANCELADO
            }
            
        },

        identificador_extension(_identificador, _nombre_en_repo) {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
        },

        set_datos_insertar: async function()
        {
            this.id = '';
            this.status_elegido = null;
            this.proveedor_elegido = null;
            this.almacen_elegido = null;
            this.cuenta_elegida = null;
            this.monto_estimado = null;
            this.monto_total = null;
            this.monto_pagable = null;
            this.saldo = null;
            this.lista_archivos = [];

            await this.get_lista_status();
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
                                        url: GLOBAL_APISERVER + "/private/kubotix/contabilidad/cuentas/upload_archivos/?folder=p",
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

        guardar: async function()
        {
            if(this.validar())
                return;
                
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
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_por_pagar/');

                    let archivos_registro = this.lista_archivos.map(obj => ({ ID: obj.ID, IDENTIFICADOR: obj.IDENTIFICADOR, NOMBRE_REPOSITORIO: obj.NOMBRE_REPOSITORIO }));
                    let data =  {
                                    ID: this.id,
                                    ID_PROVEEDOR: this.proveedor_elegido,
                                    ID_ALMACEN: this.almacen_elegido,
                                    ID_TIPO: this.cuenta_elegida,
                                    MONTO_TOTAL: this.monto_total,
                                    MONTO_PAGABLE: this.monto_pagable,
                                    STATUS: this.status_elegido,
                                    ARCHIVOS: archivos_registro
                    };

                    let response = null;

                    if(this.operacion == 'insertar')
                        response = await axios.post(request_url, data);
                    else
                        if(this.operacion == 'editar')
                            response = await axios.put(request_url, data);
                        else
                            return toastr.error("Operación desconocida");                                        

                    global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, 'OK');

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

        validar: function()
        {
            let mensaje = null;
            if(this.status_elegido == null)
                return toastr.warning("Debe elegir el status de su cuenta.");
            if(this.proveedor_elegido == null)
                return toastr.warning("Debe seleccionar un proveedor antes de guardar");
            if(this.cuenta_elegida == null)
                return toastr.warning("Debe elegir una forma de pago para la cuenta");
            if(this.monto_total == null || this.monto_total == '' || parseFloat(this.monto_total) <= 0)
                return toastr.warning("Debe capturar un monto válido");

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
                return toastr.warning(mensaje);

            if(this.operacion == 'editar')
            {
                if(this.monto_pagable == null || this.monto_pagable =='' || isNaN(parseFloat(this.monto_pagable))  || parseFloat(this.monto_pagable) <= 0)
                    return toastr.warning("Capture un valor adecuado para el monto pagable");
            }
        }
    }
});


var appModalAgregarPago = new Vue({
    el: '#vue-modal-agregar-pago',
    vuetify: new Vuetify(),
    data: {
        id_cuenta:'',

        monto: 0,
        descripcion: '',

        lista_formas_pago: [],
        forma_pago_elegida: null,

        referencia: '',
        dropzone_archivo: null,
        identificador_archivo: '',
        nombre_archivo_repo: '',
        archivo_subido: false,

        lista_archivos: [],
        control_numero_archivos: 0,
        permiso_archivos: false,

        lista_categorias:[],
        categoria_primaria: "",
        categoria_secundaria: "",

        permiso_mov_historico: false,
        check_fecha_historica: false,
        fecha_historica: null,
        fecha_hoy: new Date().toISOString().split('Z')[0],

        documento_elegido: null,
        lista_documentos: [],

        //permisos
        CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR: false,
    },
    mounted: async function () {
        let th = this;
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
        await this.get_permiso_agregar_mas_archivos();
        await this.get_lista_categorias_ingresos_egresos();
        await this.get_lista_formas_pago();
        await this.get_lista_documentos();
        this.get_permiso_agregar_movimiento_histotico();
    },
    methods: {
        get_lista_formas_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/formas_pago/');
            this.lista_formas_pago = response.data.data;
        },

        get_lista_categorias_ingresos_egresos: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/all_categorias_egresos_ingresos/');
            this.lista_categorias = response.data.data;
        },
        get_lista_documentos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/documentos/');
            this.lista_documentos = response.data.data;
        },
        filtar_categorias: function(orden)
        {
            let lista_filtrado = null;
            if(orden == 1)
            {
                lista_filtrado = this.lista_categorias.filter(categoria => categoria.TIPO == 'EGRESO' && categoria.ORDEN == orden);
            }
            else if(orden==2)
            {
                lista_filtrado = this.lista_categorias.filter(categoria => categoria.TIPO == 'EGRESO' && categoria.ORDEN == orden);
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

        get_permiso_agregar_mas_archivos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/configuracion/contabilidad/cuentas/archivos/');
            if(response.data.response == "success")
            {
                this.permiso_archivos = response.data.data.CNT_GRL_PERMISO_ARCHIVOS_CUENTAS;
            }
            else
            {
                this.permiso_archivos = false;
            }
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

        set_datos_insertar: function(_id)
        {
            this.id_cuenta = _id;
            this.monto = 0;
            this.descripcion = '';
            this.forma_pago_elegida = null,
            this.referencia = '';
            this.identificador_archivo = '';
            this.dropzone_archivo.removeAllFiles();
            this.archivo_subido = false;
            this.categoria_primaria = null;
            this.categoria_secundaria = null;
            this.documento_elegido = null;
        },

        agregar_archivos: function()
        {
            let index = this.lista_archivos.length;
            this.lista_archivos.push({IDENTIFICADOR: '', NOMBRE_REPOSITORIO: '', ID: '', CONTROL: this.control_numero_archivos++});
            bloquear_elemento('body', '#000000', 0.5, 'primary', 'Preparando');
            this.$nextTick(() => {
                this.lista_archivos[index].DROPZONE = this.get_generic_dropzones(this.lista_archivos[index].CONTROL, index);
            });
            desbloquear_elemento('body');
        },

        identificador_extension(_identificador, _nombre_en_repo) {
            return _identificador + '.' + _nombre_en_repo.substring(_nombre_en_repo.lastIndexOf('.') + 1);
        },

        quitar_archivos: function(_index)
        {
            this.$nextTick(() => {
                delete this.lista_archivos[_index].DROPZONE;
                this.$forceUpdate();
                this.lista_archivos.splice(_index, 1);
            });
        },

        limpiar_dropzones: function(_index)
        {
            this.lista_archivos[_index].DROPZONE.removeAllFiles();
        },

        validar: async function()
        {
            if(this.forma_pago_elegida == null)
            {
                toastr.error("Elige un método o forma de pago");
                return false;
            }

            if(this.monto == null || this.monto =='' || isNaN(parseFloat(this.monto)) || parseFloat(this.monto) <= 0)
            {
                toastr.error("Ingresa una cantidad válida");
                return false;
            }

            if(this.identificador_archivo != null  &&  this.identificador_archivo.trim() != '')
            {
                if(this.dropzone_archivo.files.length == 0)
                {
                    toastr.error("Olvidaste agregar un archivo");
                    return false; 
                }
            }
            if(this.CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)
            {
                if(this.categoria_primaria == null || this.categoria_secundaria == null || this.categoria_primaria == '' || this.categoria_secundaria == '')
                {
                    toastr.error("Debes elegir una categoría primaria y secundaria para tus movimientos");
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
            return true;
        },
        get_generic_dropzones: function(_id_control, _index)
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

        guardar: async function()
        {
            var th = this;
            if(!await this.validar())
                return;
            
            let archivo = null;
    
            bloquear_elemento('body', '#000000', 0.7, null, null);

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
                                    ARCHIVOS: archivos_registro,
                                    ID_CATEGORIA_PRIMARIA: this.categoria_primaria,
                                    ID_CATEGORIA_SECUNDARIA: this.categoria_secundaria,
                                    ID_DOCUMENTO: this.documento_elegido,
                                    FECHA_HISTORICA: this.check_fecha_historica ? this.fecha_historica : null
                    };
                    let response = await axios.post(GLOBAL_APISERVER + '/private/kubotix/contabilidad/agregar_pago_a_cuenta/', data); 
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
                        }, 1500);
                    }
                }
            }
            catch (error)
            {                
                global_crear_swalfire_sin_accion(
                                                    "¡Error inesperado!",
                                                    error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", 
                                                    "error", 'OK'
                                                );
            }
            
            await appContent.cambiar_cantidad_registros();
            desbloquear_elemento('body');
        }
    }
});