axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        orden_info: {},
        detalles_orden: [],
        id_orden_venta: null
    },

    mounted: async function()
    {
        this.id_orden_venta = this.obtener_id_orden_url();
        if(this.id_orden_venta)
        {
            await this.cargar_detalles_orden();
        }
    },

    methods:
    {
        obtener_id_orden_url: function()
        {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id_orden_venta');
        },

        cargar_detalles_orden: async function()
        {
            try
            {
                const response = await axios.get(GLOBAL_APISERVER + `/private/dhonor/ventas/ordenes_venta/detalle_entregas/?id_orden_venta=${this.id_orden_venta}`);
                
                if(response.data.response === "success")
                {
                    this.orden_info = response.data.data.orden_info;
                    this.detalles_orden = response.data.data.detalles_orden;
                    
                    // Inicializar cantidad_entregar para cada detalle
                    this.detalles_orden.forEach(detalle => {
                        this.$set(detalle, 'cantidad_entregar', 0);
                    });
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error("Error al cargar los detalles de la orden");
            }
        },

        calcular_pendiente: function(detalle)
        {
            const fabricada = parseFloat(detalle.CANTIDAD_FABRICADA || 0);
            const entregada = parseFloat(detalle.CANTIDAD_ENTREGADA || 0);
            return (fabricada - entregada).toFixed(2);
        },

        calcular_total_fabricado: function()
        {
            return this.detalles_orden.reduce((total, detalle) => {
                return total + parseFloat(detalle.CANTIDAD_FABRICADA || 0);
            }, 0).toFixed(2);
        },

        calcular_total_entregado: function()
        {
            return this.detalles_orden.reduce((total, detalle) => {
                return total + parseFloat(detalle.CANTIDAD_ENTREGADA || 0);
            }, 0).toFixed(2);
        },

        calcular_total_pendiente: function()
        {
            return this.detalles_orden.reduce((total, detalle) => {
                const fabricada = parseFloat(detalle.CANTIDAD_FABRICADA || 0);
                const entregada = parseFloat(detalle.CANTIDAD_ENTREGADA || 0);
                return total + (fabricada - entregada);
            }, 0).toFixed(2);
        },

        entregar_producto: async function(detalle, index)
        {
            if(!detalle.cantidad_entregar || detalle.cantidad_entregar <= 0)
            {
                toastr.warning("Debe especificar una cantidad válida para entregar");
                return;
            }

            const pendiente = parseFloat(this.calcular_pendiente(detalle));
            if(detalle.cantidad_entregar > pendiente)
            {
                toastr.warning("No puede entregar más de lo pendiente");
                return;
            }

            try
            {
                const entrega_data = {
                    id_orden_venta: this.id_orden_venta,
                    entregas: [
                        {
                            id_detalle_orden: detalle.ID_DETALLE_ORDEN,
                            cantidad_entregar: parseFloat(detalle.cantidad_entregar)
                        }
                    ]
                };

                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/registrar_entrega/', entrega_data);
                
                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    
                    // Actualizar la cantidad entregada en el detalle
                    detalle.CANTIDAD_ENTREGADA = parseFloat(detalle.CANTIDAD_ENTREGADA || 0) + parseFloat(detalle.cantidad_entregar);
                    detalle.cantidad_entregar = 0;
                    
                    // Si la orden se completó, mostrar mensaje y redirigir
                    if(response.data.data.orden_completa)
                    {
                        Swal.fire({
                            title: "¡Orden completada!",
                            text: "Todos los productos han sido entregados. La orden ha cambiado a estado ENTREGADO.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            this.regresar_listado();
                        });
                    }
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error("Error al registrar la entrega");
            }
        },

        entregar_todos: async function()
        {
            const entregas = [];
            
            this.detalles_orden.forEach(detalle => {
                if(detalle.cantidad_entregar && detalle.cantidad_entregar > 0)
                {
                    const pendiente = parseFloat(this.calcular_pendiente(detalle));
                    if(detalle.cantidad_entregar <= pendiente)
                    {
                        entregas.push({
                            id_detalle_orden: detalle.ID_DETALLE_ORDEN,
                            cantidad_entregar: parseFloat(detalle.cantidad_entregar)
                        });
                    }
                }
            });

            if(entregas.length === 0)
            {
                toastr.warning("No hay productos para entregar");
                return;
            }

            try
            {
                const entrega_data = {
                    id_orden_venta: this.id_orden_venta,
                    entregas: entregas
                };

                const response = await axios.post(GLOBAL_APISERVER + '/private/dhonor/ventas/ordenes_venta/registrar_entrega/', entrega_data);
                
                if(response.data.response === "success")
                {
                    toastr.success(response.data.message);
                    
                    // Actualizar todos los detalles
                    this.detalles_orden.forEach(detalle => {
                        if(detalle.cantidad_entregar && detalle.cantidad_entregar > 0)
                        {
                            detalle.CANTIDAD_ENTREGADA = parseFloat(detalle.CANTIDAD_ENTREGADA || 0) + parseFloat(detalle.cantidad_entregar);
                            detalle.cantidad_entregar = 0;
                        }
                    });
                    
                    // Si la orden se completó, mostrar mensaje y redirigir
                    if(response.data.data.orden_completa)
                    {
                        Swal.fire({
                            title: "¡Orden completada!",
                            text: "Todos los productos han sido entregados. La orden ha cambiado a estado ENTREGADO.",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            this.regresar_listado();
                        });
                    }
                }
                else
                {
                    toastr.error(response.data.message);
                }
            }
            catch(error)
            {
                toastr.error("Error al registrar las entregas");
            }
        },

        regresar_listado: function()
        {
            window.location.href = './?view=dhonor_ventas-ordenes-ventas';
        }
    }
});
