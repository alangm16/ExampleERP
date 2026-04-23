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
        banco_elegido: null,
        bancos: null,

        fecha_inicial: null,
        fecha_final: null,
        busqueda:"",
        total_de_resultados:"",
    },
    mounted: function () {
        this.get_all_bancos();
    },
    methods: {
        buscar: async function()
        {
            appContent.bloquear_elemento('body', '#000000', 0.2, null, null);

            appContent.ir_inicio();
            appContent.filtrar_cuentas();

            appContent.desbloquear_elemento('body');
        },
        
        show_modal_insertar: function() {
            appModal.limpiar_campos();
            appModal.operacion = "insertar";

            $("#modal-titulo").html('Agregar cuenta');
            $("#vue-modal-insertar-editar").modal('show');
        },

        get_all_bancos: async function() {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_empresarial/all_bancos/');
            this.bancos = response.data.data;
        }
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
        lista_cuentas: [],
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.get_total_resultados();
        this.filtrar_cuentas();
    },
    methods: {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/cuenta_empresarial/?banco=`+appSearch.banco_elegido+`&pagina=`+null+`&registros_pagina=`+null);
            this.cantidad_total_registros = parseInt(response.data.NUM_INGRESOS);
            appSearch.total_de_resultados = this.cantidad_total_registros;
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.cantidad_total_registros / this.cantidad_registros_elegida) : 1;
        },

        filtrar_cuentas: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + `/private/kubotix/contabilidad/cuenta_empresarial/?banco=`+appSearch.banco_elegido+`&pagina=`+this.pagina_actual+`&registros_pagina=`+this.cantidad_registros_elegida);
            this.lista_cuentas = response.data.data;
        },

        formatNumeroTarjeta: function(tarjeta){
            if(tarjeta)
            {
                // const formattedNumeroTarjeta = tarjeta.replace(/(.{4})/g, '$1 ');
                return tarjeta;
            }
            else
            {
                return "Sin captura";
            }
        },

        ir_inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.ir_inicio();
            await this.filtrar_cuentas();
            this.desbloquear_elemento('body');
        },

        mover_pagina: async function(_p){
            this.bloquear_elemento('body', '#000000', 0.2, null, null);
            this.pagina_actual = _p;
            await this.filtrar_cuentas();
            this.desbloquear_elemento('body');
        },

        show_modal_editar: function(_id, _titular, _tarjeta, _no_cuenta, _clabe, _punto_venta, _banco)
        {
            appModal.set_datos_actualizar(_id, _titular, _tarjeta, _no_cuenta, _clabe, _punto_venta, _banco)
            appModal.operacion = "editar";

            $("#modal-titulo").html('Actualizar cuenta ID: ' + _id);
            $("#vue-modal-insertar-editar").modal('show');
        },

        eliminar_ingreso: async function(_id)
        {
            let th = this;

            Swal.fire({
                title: "¿Estás seguro qué deseas eliminar la cuenta?",
                html: "Esta acción no se puede deshacer y la cuenta con ID: <strong>" + _id +" no podrá ser recuperado",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo borrarlo"
            }).then(async function(result)
            {
                if (result.value)
                {
                    KTApp.block(document.body, {
                        overlayColor: '#000000',
                        opacity: 0.5,
                        state: 'primary',
                        message: 'Procesando...',
                    });

                    let response = await axios.delete(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_empresarial/?ID='+_id);
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
        
                    if (response.data.response == "success") {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
                    }
                    th.cambiar_cantidad_registros();
                    KTApp.unblock(document.body);          
                }
            });
        },

        bloquear_elemento: function(_obj, _overlayColor, _opacity, _state, _message)
        {
            let block_options = {};
            if(_overlayColor)
                block_options.overlayColor = _overlayColor;
            if(_opacity)
                block_options.opacity = _opacity;
            if(_state)
                block_options.state = _state;
            if(_message)
                block_options.message = _message;

            KTApp.block(_obj, block_options);
        },

        desbloquear_elemento: function(_obj) // Método para desbloquar cualquier elemento html
        {
            KTApp.unblock(_obj);
        },
    
    }
        
});

var appModal = new Vue({
    el: '#vue-modal-insertar-editar',
    data: {
        titular_cuenta: "",
        banco: "",
        no_cuenta: "",
        numero_tarjeta: "",
        clabe: "",
        visible_pos: "0",
        id: "",

        operacion: 'insertar',
    },
    methods: {
        validar: function()
        {
            let mensaje = null;
            if(this.titular_cuenta == null || this.titular_cuenta.trim() === '')
                return toastr.warning("Debe capturar el titular de la cuenta");
            if(this.banco == null || this.banco.trim() === '')
                return toastr.warning("Debe capturar el banco de la cuenta");
            if(this.no_cuenta == null || this.no_cuenta == "")
                return toastr.warning("Debe capturar el número de cuenta");
            if(this.clabe == null || this.clabe == "")
                return toastr.warning("Debe capturar el número de cuenta");
            if(this.clabe.length !== 18)
                return toastr.warning("La clabe interbancaria debe de tener 18 digitos");
            if(/[^0-9]/.test(this.clabe))
                return toastr.warning("La clabe interbancaria debe de tener solamente digitos");
            if(/[^0-9]/.test(this.no_cuenta))
                return toastr.warning("El número de cuenta debe de tener solamente digitos");
            if(/[^0-9]/.test(this.numero_tarjeta))
                return toastr.warning("El número de tarjeta debe de tener solamemte digitos");

            if(mensaje)
                return toastr.warning(mensaje);

        },

        limpiar_campos: function(){
            this.titular_cuenta = "";
            this.banco = "";
            this.no_cuenta = "";
            this.numero_tarjeta = "";
            this.clabe = "";
            this.visible_pos = "0";
            this.id = "";
        },

        guardar_cuenta: async function(){
            if(this.validar())
                return;
                appContent.bloquear_elemento('body', '#000000', 0.7, null, null);
                appContent.bloquear_elemento($("#vue-modal-insertar-editar"), '#000000', 0.5, 'primary', 'Procesando');
                
                try
                {
                    const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/contabilidad/cuenta_empresarial/');
    
                    let data =  {
                                    BANCO: this.banco.toUpperCase(),
                                    NO_CUENTA: this.no_cuenta,
                                    CLABE_INTERBANCARIA: this.clabe,
                                    NO_TARJETA: this.numero_tarjeta,
                                    VISIBLE_POS: this.visible_pos,
                                    TITULAR_CUENTA: this.titular_cuenta,
                    };
                    let response = null;
    
                    if(this.operacion == 'insertar')
                        response = await axios.post(request_url, data);
                    else
                        if(this.operacion == 'editar')
                        {
                            data.ID = this.id;
                            response = await axios.put(request_url, data);
                        }
                        else
                            return toastr.error("Operación desconocida");
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });

                    if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
                    {
                        setTimeout(() => {
                            Swal.close();
                        }, 1500);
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
                    });
                }
    
            $('#vue-modal-insertar-editar').modal('hide')
            await appContent.cambiar_cantidad_registros();
                
            appContent.desbloquear_elemento($("#vue-modal-insertar-editar"));
            appContent.desbloquear_elemento('body');

        },

        set_datos_actualizar : async function(_id, _titular, _tarjeta, _no_cuenta, _clabe, _punto_venta, _banco)
        {
            this.id = _id;
            this.titular_cuenta = _titular;
            this.banco = _banco;
            this.no_cuenta = _no_cuenta;
            this.numero_tarjeta= _tarjeta;
            this.clabe = _clabe;
            this.visible_pos = _punto_venta;
            this.operacion = 'editar';
        },
    }
});