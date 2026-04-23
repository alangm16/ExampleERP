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
        validar_entrada_vista: async function()
        {            
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/permiso_agregar_cobro_ingreso_a_cuenta_detallado/?id_cuenta=' + global_id_cuenta);                        

            if(response.data.response == "success")
            {                                
                appContent.codigo_orden = response.data.data.CODIGO_ORDEN;
                appContent.status_cuenta = response.data.data.STATUS;
                appContent.monto = response.data.data.SALDO;
                this.monto_ingreso = response.data.data.SALDO;
                await appContent.get_detalle_productos();
            }
            else
            {              
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "Aceptar","./?view=nodum_ventas-cuentas-por-cobrar")  
                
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
                if (appContent.detalle_productos[i].CANTIDAD_SOLICITADA >= this.entrada_general)
                {
                    appContent.detalle_productos[i].COBRADOS = parseInt(this.entrada_general); 
                }
                else
                {
                    inputs_ajustados_maximo ++;
                    appContent.detalle_productos[i].COBRADOS = appContent.detalle_productos[i].CANTIDAD_SOLICITADA;
                }
                appContent.actualizar_subtotal(i);
            }
            if(inputs_ajustados_maximo > 0)
            {
                toastr.warning("La entrada general supera el máximo por cobrar de " + inputs_ajustados_maximo + " campos y se han ajustado al máximo por cobrar.");
            }
            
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

        lista_formas_pago: [],
        forma_pago_elegida: null,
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
    mounted: async function()
    {        
        this.id_cuenta = parseInt(global_id_cuenta);                
        await this.get_lista_formas_pago();
    },
    methods:
    {
        get_lista_formas_pago: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/get_tipo_cuentas/');
            this.lista_formas_pago = response.data.data;
        },       

        get_detalle_productos: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/detalle_productos_para_ingreso/?id_cuenta=' + global_id_cuenta);
            console.log(response);
            response = response.data;
            if(response.response == "success")
            {
                
                this.detalle_productos = response.data;
                this.actualizar_montos();
            }
            else
            {
                global_crear_swalfire_redireccion_general(response.title, response.message, response.response, "Confirmar", "./?view=nodum_ventas-cuentas-por-cobrar")                
            }
        },

        actualizar_montos: function()
        {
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
            {
                return toastr.error("Elige un método o forma de pago");
            }
            if(this.monto == null || this.monto =='' || isNaN(parseFloat(this.monto)) || parseFloat(this.monto) <= 0)
            {
                return toastr.error("Ingresa una cantidad válida");
            }

            bloquear_elemento('body', '#000000', 0.7, null, null);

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
            
            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum/ventas/agregar/cobro_a_cuenta_detallado/', data);
    
            if (response.data.response == "success") //Solo si el proceso es exitoso el sweet alert se cierra automáticamente
            {
                global_esconder_modal('vue-modal-agregar-pago');                
                global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "Confirmar", "./?view=nodum_ventas-cuentas-por-cobrar")                
            }
            else
            {
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");            
            }
            desbloquear_elemento('body');
        },
    }
});

