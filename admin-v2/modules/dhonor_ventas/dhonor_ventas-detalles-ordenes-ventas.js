axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var appSearch = new Vue(
{
    el: '#vue-search',
    data: 
    {
        total_de_resultados: 0
    },
    mounted: function()
    {
    },
    methods: 
    {
    }
});

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_orden: global_id_orden || null,
        orden: {},
        detalles: [],
        filas_expandidas: []
    },
    mounted: async function()
    {
        if(this.id_orden)
        {
            await this.get_orden_completa();
        }
    },
    methods:
    {
        get_orden_completa: async function()
        {
            bloquear_elemento('body', '#000000', 0.2, null, "Cargando detalles de la orden...");
            
            let response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/get_orden_completa/?id=${this.id_orden}`);
            
            if(response.data.response == "success")
            {
                this.orden = response.data.data.orden;
                this.detalles = response.data.data.detalles;
                
                // Agregar información de entregas a cada detalle
                this.detalles.forEach(detalle => {
                    detalle.cantidad_entregada = parseFloat(detalle.CANTIDAD_ENTREGADA || 0);
                    detalle.cantidad_fabricada = parseFloat(detalle.CANTIDAD_FABRICADA || 0);
                    detalle.cantidad_pendiente_entregar = detalle.cantidad_fabricada - detalle.cantidad_entregada;
                });
                
                appSearch.total_de_resultados = this.detalles.length;
            }
            else
            {
                toastr.error(response.data.title);
            }
            
            desbloquear_elemento();
        },

        toggle_fila: function(id_detalle)
        {
            const index = this.filas_expandidas.indexOf(id_detalle);
            if(index > -1)
            {
                this.filas_expandidas.splice(index, 1);
            }
            else
            {
                this.filas_expandidas.push(id_detalle);
            }
        },

        esta_expandida: function(id_detalle)
        {
            return this.filas_expandidas.includes(id_detalle);
        },

        formatear_fecha_segura: function(fecha)
        {
            if(!fecha) return '';
            const partes = fecha.split('-');
            return `${partes[2]}/${partes[1]}/${partes[0]}`;
        },

        obtener_clase_estado: function(estado)
        {
            if(!estado) return 'label-light-secondary';
            
            switch(estado)
            {
                case 'PLANIFICADO':
                    return 'label-light-warning';
                case 'CONFIRMADO':
                    return 'label-light-primary';
                case 'FABRICADA':
                    return 'label-light-info';
                case 'ENTREGADO':
                    return 'label-light-success';
                case 'CANCELADO':
                    return 'label-light-danger';
                default:
                    return 'label-light-secondary';
            }
        },

        obtener_estado_entrega: function(detalle)
        {
            if(detalle.cantidad_fabricada === 0)
            {
                return {
                    texto: 'Sin fabricar',
                    clase: 'badge-light-secondary'
                };
            }
            else if(detalle.cantidad_pendiente_entregar === 0)
            {
                return {
                    texto: 'Completamente entregado',
                    clase: 'badge-light-success'
                };
            }
            else if(detalle.cantidad_entregada > 0)
            {
                return {
                    texto: 'Entregado parcialmente',
                    clase: 'badge-light-warning'
                };
            }
            else
            {
                return {
                    texto: 'Pendiente de entregar',
                    clase: 'badge-light-danger'
                };
            }
        },

        formatear_cantidad: function(cantidad)
        {
            return parseFloat(cantidad || 0).toFixed(2);
        }
    }
});
