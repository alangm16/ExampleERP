axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_caja_sin_corte: null,
        caja_sin_corte: null,
        fecha_inicial: null,
        fecha_final: null,
        
        busqueda: "",
        total_de_resultados: "",

        permiso_anadir_corte: false,
        ventas_cerradas: false,

        permiso_cierre_caja: false,

        permiso_cerrar_otras_cajas: false,
    },
    watch: {
        caja_sin_corte: {
            handler: async function(nuevo_objeto)
            {
                appModalCerrarVentas.id_caja_abierta = nuevo_objeto.ID;
                appModalCerrarVentas.usuario_vendedor = nuevo_objeto.NOMBRE_VENDEDOR_APERTURA;
                appModalCerrarVentas.sucursal = nuevo_objeto.NOMBRE_SUCURSAL;

                appModalCorteCaja.id_caja_abierta = nuevo_objeto.ID;
                appModalCorteCaja.usuario_vendedor = nuevo_objeto.NOMBRE_VENDEDOR_APERTURA;
                appModalCorteCaja.sucursal = nuevo_objeto.NOMBRE_SUCURSAL;
            },
            deep: true
        },
        ventas_cerradas:
        {
            handler: function(_val)
            {
                appModalCorteCaja.ventas_cerradas = _val;
            },
            deep: true
        }
    },
    mounted: async function () {
        this.reiniciar_app();
    },
    methods: {
        reiniciar_app: async function()
        {
            await this.get_caja_sin_corte();
        },
        get_caja_sin_corte: async function() 
        {
            try 
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/caja_sin_corte/');
                
                if(response.data.response == "success")
                {
                    this.caja_sin_corte = response.data.data;
                    

                    if( (this.caja_sin_corte.FECHA_HORA_CIERRE == null || this.caja_sin_corte.FECHA_HORA_CIERRE == "") && (this.caja_sin_corte.CAJA_ABIERTA == 1))
                    {
                        this.ventas_cerradas = false;
                    }
                    else
                    {
                        this.ventas_cerradas = true;
                    }

                    if(this.ventas_cerradas && this.caja_sin_corte && this.caja_sin_corte.ID_CORTE_CAJA == null)
                        this.permiso_anadir_corte = true;
                }
                else
                {
                    this.permiso_anadir_corte = false;
                    this.ventas_cerradas = false;
                }
            }
            catch (error) 
            {
                this.permiso_anadir_corte = false;
                this.ventas_cerradas = false;
                global_crear_swalfire_sin_accion("¡Error inesperado!", 'Error al obtener datos de apertura de caja:' + error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        },
        buscar: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.ir_inicio();
            appContent.filtrar_cortes();
            desbloquear_elemento('body');
        },

        show_modal_insertar: async function () 
        {  
            if(!appModalCorteCaja.ventas_cerradas)
            { 
                toastr.error('Debe de cerrar ventas antes de realizar un corte.');
            }
            else if(appModalCorteCaja.id_caja_abierta == 0)
            {
                toastr.error('No puede hacer un corte si no existe una caja en punto de venta.');
            }
            else
            {
                appModalCorteCaja.reiniciar_app(this.caja_sin_corte.ID, this.caja_sin_corte.NOMBRE_VENDEDOR_APERTURA, this.caja_sin_corte.NOMBRE_SUCURSAL);
                $("#modal-titulo").html('Agregar corte');
                $("#vue-modal-corte-caja").modal('show');
            }
        },

        show_modal_cerrar_ventas: function () 
        {
            appModalCerrarVentas.reiniciar_app(this.caja_sin_corte.ID, this.caja_sin_corte.NOMBRE_VENDEDOR_APERTURA, this.caja_sin_corte.NOMBRE_SUCURSAL);
            $("#modal-titulo").html('Cerrar ventas');
            $("#vue-modal-cerrar-ventas").modal('show');
        },
        show_modal_cajas_abiertas: async function()
        {
            await appModalCajasPendientes.reiniciar_app();
            $("#vue-modal-cajas-pedientes").modal('show');
        }
    }
});

var appContent = new Vue(
{
    el: '#vue-content',
    data: {
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        cantidad_total_de_registros: 0,

        lista_corte_caja: [],
        lista_sucursales_usuario: [],
    },
    mounted: function ()
    {
        this.reiniciar_app();
    },
    methods: {
        reiniciar_app: async function()
        {
            await this.get_total_resultados();
            await this.filtrar_cortes();
        },
        revisar_detalles_corte: function(_id_corte)
        {
            $("#id_corte_caja").val(_id_corte);
            $('#form-cargar-detalle-corte').attr("action", "./?view=kubotix_ventas-detalle-corte-caja");
            document.querySelector('#form-cargar-detalle-corte').submit();
        },

        get_total_resultados: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/all_cortes_caja/?&busqueda=` + appSearch.busqueda + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final);
            this.cantidad_total_de_registros = parseInt(response.data.total_cortes);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.cantidad_total_de_registros / this.cantidad_registros_elegida) : 1;
        },
        filtrar_cortes: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/pos/all_cortes_caja/?&busqueda=${appSearch.busqueda}&fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}&pagina=${this.pagina_actual}&registros_pagina=${this.cantidad_registros_elegida}`);
            this.lista_corte_caja = response.data.data;
        },
        ir_inicio: async function ()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },
        cambiar_cantidad_registros: async function ()
        {
            this.ir_inicio();
            await this.filtrar_cortes();
        },
        mover_pagina: async function (_p)
        {
            this.pagina_actual = _p;
            await this.filtrar_cortes();
        },
    },
});

var appModalCorteCaja = new Vue({
    el: '#vue-modal-corte-caja',
    data: {

        //wizard
        wizard: null,
        validations: [],
        num_steps: 1,
        wizardEl: null,
        formEl: null,
        //wizard

        id: "",
        titulo_modal: 'Agregar corte',

        ventas_cerradas: false,
        sucursal: "",
        usuario_vendedor: "na",
        id_caja_abierta: null,
        fecha_apertura_ventas: '',
        fecha_cierre_ventas: '',

        total_ventas_general: 0,
        total_ventas_transferencia: 0,
        total_ventas_tarjeta: 0,
        total_ventas_efectivo: 0,
        monto_inicial: 0,

        transferencia_en_caja: 0,
        tarjeta_en_caja: 0,
        efectivo_en_caja: 0,

        monto_gastos: 0,
        monto_retiros: 0,

        fecha_corte: null,
        comentarios: "",

        mensaje_ventas_cerradas: "Las ventas están cerradas, las ventas después de la hora de cierre se contemplan en otro corte",

        tipo_error: "NINGUNO",
        sobrante: 0.00,
        discrepancia: null,
        total_propina: 0.00,
        propina_efectivo: 0.00,
        propina_tarjeta: 0.00,
        propina_transferencia: 0.00,

        fondo_final: 0.00,
        fondo_final_sistema: 0.00,
    },

    mounted: async function()
    {
        await this.init();
    },

    watch: {
        /*fondo_final: function(fondo_final)
        {
            this.discrepancia = fondo_final - this.total_ventas_general - this.monto_inicial
        }*/
    },

    methods:
    {
        init: async function () 
        {
            this.wizardEl = KTUtil.getById('kt_wizard'); 
            this.formEl = KTUtil.getById('kt_wizard_form'); 

            await this.initWizard(); 
            await this.initValidation();
        },
        resetWizard: function () 
        {
            let th = this;
            if (this.wizard) {
                th.wizard.goTo(1); 
                
                for (let validator of th.validations) {
                    validator.resetForm();
                }
            }
        },
        initWizard : async function () 
        {
            let th = this;
            th.wizard = new KTWizard(this.wizardEl, {
                startStep: 1, 
                clickableSteps: true
            });
    
            th.wizard.on('beforeNext', function (wizard){
                th.wizard.stop();
    
                var validator = th.validations[wizard.getStep() - 1]; 
                validator.validate().then(function (status) {
                    if (status === 'Valid') 
                    {
                        th.wizard.goNext();
                        th.num_steps = wizard.getStep(); 
                    } 
                    else 
                    {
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
            // Paso 1
            let validations=[];
            validations.push(FormValidation.formValidation(
                this.formEl,
                {
                    fields: {
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
    
            // Paso 2
            validations.push(FormValidation.formValidation(
                this.formEl,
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
                this.formEl,
                {
                    fields: {
                        
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            // Paso 4
            validations.push(FormValidation.formValidation(
                this.formEl,
                {
                    fields: {
                        fecha_corte: {
                            validators: {
                                notEmpty: {
                                    message: 'Por favor, seleccione una fecha'
                                }
                            }
                        },
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap()
                    }
                }
            ));
            
            this.validations = validations;
            
        },
        reiniciar_app: async function(_id_caja_abierta, _usuario_vendedor, _sucursal)
        {
            this.id_caja_abierta = _id_caja_abierta;
            this.usuario_vendedor = _usuario_vendedor;
            this.sucursal = _sucursal;
            await this.get_datos_corte();
        },
        seleccionar_contenido(_elemento) {
            _elemento.target.select(); // Selecciona todo el contenido del input
        },

        formatear_a_moneda: function(_valor_numerico){
            return global_numero_a_moneda_mxn(_valor_numerico)
        },
        
        revisar_formato_entrada: function(clave)
        {
            let _valor = this[clave];
            if(!_valor || isNaN(_valor) || _valor == "" || _valor == null || _valor < 0)
                this[clave] = 0;
            this.recalcular_fondos_y_sobrantes();
        },

        recalcular_fondos_y_sobrantes: function()
        {
            this.discrepancia = 0;
            this.sobrante = 0;
            this.fondo_final_sistema = parseFloat(this.total_propina) + parseFloat(this.total_ventas_general) + parseFloat(this.monto_inicial) - parseFloat(this.monto_gastos) - parseFloat(this.monto_retiros);
            this.fondo_final = parseFloat(this.efectivo_en_caja) + parseFloat(this.tarjeta_en_caja) + parseFloat(this.transferencia_en_caja);
            this.discrepancia = parseFloat(this.fondo_final) - parseFloat(this.fondo_final_sistema);
            if(this.discrepancia > 0)
            {
                this.tipo_error = "SOBRANTE";
                this.sobrante = this.discrepancia;
                
            }
            else if(this.discrepancia < 0)
            {
                this.tipo_error = "FALTANTE";
            }
            else
            {
                this.tipo_error = "NINGUNO";
            }
        },

        get_totales_ventas: async function()
        {
            try
            {
                let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/corte_caja/totales_caja_abierta/?id_caja_abierta='+this.id_caja_abierta);
                if (response.data.response === 'success') 
                {
                    let datos_caja = response.data.data.CAJA_ABIERTA;
                    let totales_caja = response.data.data.TOTALES_VENTAS;
                    this.total_ventas_general = parseFloat(totales_caja.TOTAL_VENTAS_GENERAL);
                    this.total_ventas_transferencia = parseFloat(totales_caja.TOTAL_VENTAS_TRANSFERENCIA);
                    this.total_ventas_tarjeta = parseFloat(totales_caja.TOTAL_VENTAS_TARJETA);
                    this.total_ventas_efectivo = parseFloat(totales_caja.TOTAL_VENTAS_EFECTIVO);
                    this.total_propina = parseFloat(totales_caja.MONTO_TOTAL_PROPINA);
                    this.propina_efectivo = parseFloat(totales_caja.PROPINA_EN_EFECTIVO);
                    this.propina_tarjeta = parseFloat(totales_caja.PROPINA_EN_TARJETA);
                    this.propina_transferencia = parseFloat(totales_caja.PROPINA_EN_TRANSFERENCIA);
                    this.fecha_apertura_ventas = datos_caja.FECHA_APERTURA + " " + datos_caja.HORA_APERTURA;
                    this.fecha_cierre_ventas = datos_caja.FECHA_CIERRE + " " + datos_caja.HORA_CIERRE;

                    this.monto_inicial = parseFloat(datos_caja.MONTO_APERTURA);
                }
                else 
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-corte-caja");
                }
            }
            catch (error) 
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }
        
            this.recalcular_fondos_y_sobrantes();
        },

        validar_monto: function(monto) {
            return monto !== null && monto !== "" && !isNaN(parseFloat(monto)) && parseFloat(monto) >= 0;
        },

        validar: function()
        {
            let mensaje = null;
            if (!this.validar_monto(this.efectivo_en_caja))
                mensaje = "Debe capturar un monto válido para el efectivo en caja";
            
            if (!this.validar_monto(this.tarjeta_en_caja))
                mensaje = "Debe capturar un monto válido para la terminal en caja";

            if (!this.validar_monto(this.transferencia_en_caja))
                mensaje = "Debe capturar un monto válido para la transferencia en caja";
            

            if (this.monto_gastos !== null && this.monto_gastos !== undefined && this.monto_gastos !== "" && (isNaN(parseFloat(this.monto_gastos)) || parseFloat(this.monto_gastos) < 0 || !isFinite(this.monto_gastos)))
                mensaje = "Debe capturar un monto válido en gastos";

            if (this.monto_retiros !== null && this.monto_retiros !== undefined && this.monto_retiros !== "" && (isNaN(parseFloat(this.monto_retiros)) || parseFloat(this.monto_retiros) < 0 || !isFinite(this.monto_retiros)))
                mensaje = "Debe capturar un monto válido en retiro";

            if (this.fecha_corte == null || this.fecha_corte.trim() === '')
                mensaje = "Debe seleccionar una fecha completa";       
            
            if (this.efectivo_en_caja < 0 || this.tarjeta_en_caja < 0 || this.transferencia_en_caja < 0 || this.monto_gastos < 0 || 
                this.monto_retiros < 0)
            {
                mensaje = "Ingrese montos mayores o iguales a 0";
            }
            if(mensaje)
                return toastr.warning(mensaje);
        },

        get_datos_corte : async function()
        {
            this.transferencia_en_caja = 0;
            this.tarjeta_en_caja = 0;
            this.efectivo_en_caja = 0;
            this.monto_gastos = 0;
            this.monto_retiros = 0;
            this.monto_inicial = 0;
            this.tipo_error = "NINGUNO",
            this.sobrante = 0;
            this.discrepancia = 0;
            this.total_propina = 0;
            this.propina_efectivo = 0;
            this.propina_tarjeta = 0;
            this.propina_transferencia = 0;
            this.fondo_final = 0;
            this.fecha_corte = null;
            this.comentarios = "";
            this.resetWizard();
            await this.get_totales_ventas();
        },

        guardar_corte: async function()
        {
            var th = this;
            if (this.validar())
                return;
            
            bloquear_elemento('body', '#000000', 0.7, null, null);
            bloquear_elemento($("#vue-modal-corte-caja"), '#000000', 0.5, 'primary', 'Procesando corte de caja'); 

            try
            {
                const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/pos/corte_caja/?ID_CAJA_ABIERTA='+this.id_caja_abierta);
                let data = {
                                ID_CAJA_ABIERTA: this.id_caja_abierta,
                                TIPO_DISCREPANCIA: this.tipo_error,
                                MONTO_VENTAS_EFECTIVO: this.efectivo_en_caja,
                                MONTO_VENTAS_TARJETA: this.tarjeta_en_caja,
                                MONTO_VENTAS_TRANSFERENCIA: this.transferencia_en_caja,
                                MONTO_TOTAL_VENTAS: this.total_ventas_general,
                                MONTO_GASTOS: this.monto_gastos,
                                MONTO_RETIROS: this.monto_retiros,
                                MONTO_INICIAL: this.monto_inicial,
                                FONDO_FINAL: this.fondo_final,
                                FECHA_CORTE: this.fecha_corte,
                                COMENTARIOS: this.comentarios,
                                PROPINA_EN_EFECTIVO: this.propina_efectivo,
                                PROPINA_EN_TRANSFERENCIA: this.propina_transferencia,
                                PROPINA_EN_TARJETA: this.propina_tarjeta,
                                SOBRANTE: this.sobrante,
                                DISCREPANCIA: this.discrepancia
                };

                let response = await axios.post(request_url, data);

                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });

                if(response.data.response == "success")
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, "success", 'OK', "./?view=kubotix_ventas-corte-caja");
                    setTimeout(() => {
                        Swal.close();
                    }, 1500);
                }
                else
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-corte-caja");

                }
                refrescar_segundo_plano();
            }
            catch (error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error", 'OK');
            }

            $('#vue-modal-corte-caja').modal('hide')
            await appContent.cambiar_cantidad_registros();
            this.opcion_radio = "";
                
            desbloquear_elemento($("#vue-modal-corte-caja"));
            desbloquear_elemento('body');
        },
    }
});

var appModalCerrarVentas = new Vue({
    el: '#vue-modal-cerrar-ventas',
    data: {
        id_caja_abierta: null,
        usuario_vendedor: "na",
        sucursal: "",
    },

    mounted: function()
    {
    },

    methods: {
        reiniciar_app: function(_id_caja_abierta, _usuario_vendedor, _sucursal)
        {
            this.id_caja_abierta = _id_caja_abierta,
            this.usuario_vendedor =  _usuario_vendedor;
            this.sucursal = _sucursal;
        },
        cancelar: async function()
        {
            $('#vue-modal-cerrar-ventas').modal('hide')
                
            desbloquear_elemento($("#vue-modal-cerrar-ventas"));
            desbloquear_elemento('body');
        },

        cerrar_ventas: async function()
        {
            try
            {
                let response = await axios.put(GLOBAL_APISERVER + `/private/kubotix/pos/cerrar_ventas/`, {ID_CAJA_ABIERTA: this.id_caja_abierta});
                if(response.data.response == "success")
                {
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            desbloquear_elemento($("#vue-modal-cerrar-ventas"));
                            desbloquear_elemento('body');
                            $('#vue-modal-cerrar-ventas').modal('hide')
                            
                        }
                    });
                    refrescar_segundo_plano();
                }
                else
                {
                    global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=kubotix_ventas-corte-caja");
                }
                
            }
            catch(error)
            {
                global_crear_swalfire_sin_accion("¡Error inesperado!", error.message + "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>", "error",'OK');
            }

            
        },
    }
});


var appModalCajasPendientes = new Vue({
    el: '#vue-modal-cajas-pedientes',
    data: {
        id_caja_apertura: null,
        
        cajas_pendientes: [],
    },
    mounted: async function()
    {
        await this.get_cajas_por_cerrar();
    },
    methods: {
        reiniciar_app: async function()
        {
            await this.get_cajas_por_cerrar();
        },
        get_cajas_por_cerrar: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/pos/cajas_sin_corte/');
            this.cajas_pendientes = response.data.data;
            appSearch.permiso_cerrar_otras_cajas = response.data.PERMISO_CERRAR_CAJAS;
        },

        realizar_cierre_ventas: async function(_caja)
        {
            let th = this;
            if(_caja.CAJA_ABIERTA == 1 || _caja.FECHA_HORA_CIERRE == "" || _caja.FECHA_HORA_CIERRE == null)
            {
                appModalCerrarVentas.reiniciar_app(_caja.ID, _caja.VENDEDOR, _caja.SUCURSAL);
                $("#vue-modal-cajas-pedientes").modal('hide');
                $("#vue-modal-cerrar-ventas").modal('show');
            }
            else
            {
                toastr.error("No puedes ejecutar esta función");
            }
            
        },
        realizar_corte_caja: async function(_caja)
        {
            let th = this;
            if(_caja.ID_CORTE_CAJA == null && _caja.CAJA_ABIERTA == 0 && _caja.FECHA_HORA_CIERRE != "" && _caja.FECHA_HORA_CIERRE != null)
            {
                appModalCorteCaja.reiniciar_app(_caja.ID, _caja.VENDEDOR, _caja.SUCURSAL);
                $("#vue-modal-cajas-pedientes").modal('hide');
                $("#vue-modal-corte-caja").modal('show');
            }
            else
            {
                toastr.error("No puedes ejecutar esta función");
            }
            
        },
    }
});

async function refrescar_segundo_plano()
{
    await appSearch.reiniciar_app();
    await appContent.reiniciar_app();
    await appModalCajasPendientes.reiniciar_app();
}