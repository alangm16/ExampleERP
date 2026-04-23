axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.filter('formatCurrency', function (value, currencyCode = 'USD', locale = 'en-US') {
    if(value === null)
    {
        value = 0; // Si el valor es nulo, establecerlo en 0
    }
    else if(typeof value !== 'number')
    {
        return value; // Si el valor no es numérico, retornarlo tal cual
    }

    const formattedValue = value.toLocaleString(locale, {
        style: 'currency',
        currency: currencyCode,
    });

    return formattedValue;
});
    

var appContent = new Vue({
    el: "#vue-left-column",
    data:
    {
        id_cuenta: global_id_cuenta,
        cuenta_por_cobrar: [],
    },
    mounted: function()
    {
        this.gell_cuenta_por_cobrar();
    },
    methods:
    {
        gell_cuenta_por_cobrar: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/?id_cuenta=' + this.id_cuenta);
            
            if(response.data.response == "success")
            {                                
                this.cuenta_por_cobrar = response.data.data;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
        
    }
});

var appIngresos = new Vue({
    el: "#view_tab_detalles",
    data:
    {
        ingresos:[],
        total_detalles: 0,

        pagina_actual: 1,
        total_de_paginas: null,
        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [10, 25, 50, 100],
    },
    mounted: async function()
    {
        await this.get_total_ingresos();
        await this.filtrar_ingresos();
    },
    methods: {
        get_total_ingresos: async function() 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/ingresos/?id_cuenta=' + appContent.id_cuenta);

            if(response.data.response == "success")
            {                                
                this.total_de_registros = response.data.data.length;
                this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }            
        },
        filtrar_ingresos: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/ingresos/?id_cuenta=' + appContent.id_cuenta + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.registros_elegidos);

            if(response.data.response == "success")
            {                                
                this.ingresos = response.data.data;
                this.total_detalles = response.data.monto_total;
                this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
                $(".scrollable-card-perfil-view").scrollTop(0);
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }            
        },
        ir_inicio_productos: async function ()
        {
            this.pagina_actual = 1;
            this.get_total_ingresos();
        },
        cambiar_cantidad_registros: async function ()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_ingresos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function (_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_ingresos();

            desbloquear_elemento('body');
        },
        ver_detalles: async function (_id)
        {
            await appDetallesIngresos.get_detalles_ingresos(_id);
        }
    }
});

var appMovimientos = new Vue({
    el: "#view_tab_movimientos",
    data:
    {
        movimientos:[],

        pagina_actual: 1,
        total_de_paginas: null,
        total_de_registros: 0,
        registros_elegidos: 10,
        cantidad_de_registros: [10, 25, 50, 100],
    },
    updated() 
    {
        this.$nextTick(() => 
        {
            $('[data-toggle="popover"]').popover('dispose');
            $('[data-toggle="popover"]').popover();
        });
    },
    mounted: async function ()
    {
        await this.get_total_movimientos();
        await this.filtrar_movimientos();
    },
    methods: {
        get_total_movimientos: async function () 
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/movimientos/?id_cuenta=' + appContent.id_cuenta);
            
            if(response.data.response == "success")
            {                                
                this.total_de_registros = response.data.data.length;
                this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            } 
        },
        filtrar_movimientos: async function ()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/movimientos/?id_cuenta=' + appContent.id_cuenta + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.registros_elegidos);
            
            if(response.data.response == "success")
            {                                
                this.movimientos = response.data.data;
                this.total_de_paginas = this.registros_elegidos ? Math.ceil(this.total_de_registros / this.registros_elegidos) : 1;
                $(".scrollable-card-perfil-view").scrollTop(0);
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }
        },
        ir_inicio_productos: async function()
        {
            this.pagina_actual = 1;
            this.get_total_movimientos();
        },
        cambiar_cantidad_registros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.ir_inicio_productos();
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },
        mover_pagina: async function(_p)
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);

            this.pagina_actual = _p;
            await this.filtrar_movimientos();

            desbloquear_elemento('body');
        },
    }
});

var appDetallesIngresos = new Vue({
    el: "#vue-modal-detalles-ingresos",
    data:
    {
        detalles_ingresos:[],
        hay_detalles: false,
        ingreso_detallado: [],
        ingreso_archivos: [],
    },
    mounted: async function()
    {        
        $('#vue-modal-detalles-ingresos').on('hidden.bs.modal', function () {
            appDetallesIngresos.detalles_ingresos = [];
            appDetallesIngresos.hay_detalles = false;
            appDetallesIngresos.ingreso_detallado = [];
            appDetallesIngresos.ingreso_archivos = [];
        });
    },
    methods:
    {

        get_detalles_ingresos: async function (_id)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/nodum/ventas/cuenta_por_cobrar/ingreso_by_id/?id_ingreso=' + _id);

            if(response.data.response == "success")
            {              
                
                this.detalles_ingresos = response.data.data.data;                

                if(!this.detalles_ingresos.DESCRIPCION)
                {
                    this.detalles_ingresos.DESCRIPCION = "- Sin descripción -";
                }
                if(!this.detalles_ingresos.REFERENCIA)
                {
                    this.detalles_ingresos.REFERENCIA = "- Sin referencia -";
                }
                
                //validar si el ingreso tiene detalles
                if(response.data.data.detalles.length > 0)
                {
                    this.hay_detalles = true;
                    this.ingreso_detallado = response.data.data.detalles;
                }                

                $('#vue-modal-detalles-ingresos').modal('show');
            }
            else
            {                
                global_crear_swalfire_sin_accion(response.data.title, response.data.message, response.data.response, "Confirmar");
            }            
        },       
    }
});