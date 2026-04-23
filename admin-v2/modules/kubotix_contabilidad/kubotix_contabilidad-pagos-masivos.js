axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-appsearch',
{
    inserted: function(el, binding, vnode)
    {
        $(el).select2();
        $(el).on('change', function(_elemento)
        {
            appSearch.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appSearch.$forceUpdate();
        });
    },
    unbind: function(el)
    {
        $(el).select2('destroy');
    }
});

Vue.directive('select2-appmodalcorte',
{
    inserted: function(el, binding, vnode)
    {
        $(el).select2();
        $(el).on('change', function(_elemento)
        {
            appModalCorte.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
            appModalCorte.$forceUpdate();
        });
    },
    unbind: function(el)
    {
        $(el).select2('destroy');
    }
});

var appSearch = new Vue(
{
    el: '#vue-search',
    data:
    {
        lista_proveedores: [],
        nombre_proveedor: null,
        proveedor_elegido: null,
        fecha_inicial: null,
        fecha_final: null,
        total_de_resultados: "",
    },
    mounted: function()
    {
        this.get_lista_proveedores();
    },
    methods:
    {
        get_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.lista_proveedores = response.data.data;
        },

        aplicar_filtros: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, null);
            appContent.inicio();
            appContent.get_all_cortes();
            desbloquear_elemento('body');
        },

        resetear_filtros: async function()
        {
            this.fecha_inicial = null;
            this.fecha_final = null;
            await appContent.get_all_cortes();
            await appContent.get_total_resultados();
        },

        abrir_modal_corte: async function()
        {
            appModalCorte.mostrar_modal();
        },
    }
});

var appContent = new Vue(
{
    el: '#vue-content',
    data:
    {
        lista_cortes: [],
        cantidades_registros: [10, 25, 50, 100],
        total_de_paginas: null,
        pagina_actual: 1,
        cantidad_registros_elegida: 50,
        total_de_resultados: 0,
        filtros_aplicados: false
    },
    mounted: async function()
    {
        this.get_total_resultados();
        this.get_all_cortes();
    },
    methods:
    {
        get_total_resultados: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/pagos_masivos/?proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + null + '&registros_pagina=' + null);
            this.total_de_resultados = parseInt(response.data.total);
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil( this.total_de_resultados / this.cantidad_registros_elegida) : 1;
        },

        get_all_cortes: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/contabilidad/pagos_masivos/?proveedor=' + appSearch.proveedor_elegido + '&fecha_inicial=' + appSearch.fecha_inicial + '&fecha_final=' + appSearch.fecha_final + '&pagina=' + this.pagina_actual + '&registros_pagina=' + this.cantidad_registros_elegida);
            this.lista_cortes = response.data.data;
        },

        inicio: async function()
        {
            this.pagina_actual = 1;
            await this.get_total_resultados();
        },

        cambiar_cantidad_registros: async function()
        {
            this.inicio();
            await this.get_all_cortes();
        },

        mover_pagina: async function(_pagina)
        {
            this.pagina_actual = _pagina;
            await this.get_all_cortes();
        },

        ver_detalles_corte_masivo: function(_id_corte_masivo)
        {
            $("#id_corte_masivo").val(_id_corte_masivo);
            $('#form_ver_detalle_corte_masivo').attr("action", "./?view=kubotix_contabilidad-detalle-pago-masivo");
            document.querySelector('#form_ver_detalle_corte_masivo').submit();
        },
    }
});

var appModalCorte = new Vue(
{
    el: '#modal_ir_corte',
    data:
    {
        proveedores: [],
        proveedor_elegido: null,
    },
    mounted: async function()
    {
        this.all_lista_proveedores();
    },
    methods:
    {
        mostrar_modal: async function()
        {
            $("#modal_ir_corte").modal("show");
        },

        all_lista_proveedores: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/all_proveedores/');
            this.proveedores = response.data.data;
        },

        ir_a_pago_masivo:function(_id_proveedor)
        {
            if(_id_proveedor != null && _id_proveedor != undefined && _id_proveedor != '')
            {
                $("#id_proveedor_salida").val(_id_proveedor);
                $('#form-ir-pago-masivo').attr("action", "./?view=kubotix_contabilidad-agregar-pago-masivo");
                document.querySelector('#form-ir-pago-masivo').submit();
            }
            else
            {
                return toastr.warning("Debe escoger un proveedor");
            }
        },
    }
});