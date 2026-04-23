axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.filter('moneda', function (value) {
    return '$' + parseFloat(value).toFixed(2);
});

Vue.filter('porcentaje', function (value) {
    return parseFloat(value).toFixed(2) + '%';
});

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        id_orden: "",
        codigo_orden: "",
        almacen_origen: "",
        almacen_destino: "",
        fecha_lectura: "",
        value_general_inputs : null,
    },
    mounted: function () {
        this.get_detalle_orden_traslado();
    },
    methods: {
        get_detalle_orden_traslado: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/detallada/?ID_ORDEN=' + global_id_orden_traslado + "&operacion=cargar_detalle");
           
            if(response.data.response == "success")
            {
                response = response.data.data;

                if(response.DETALLE_CARGADO != 0)
                {
                    Swal.fire({
                        title: "¡Ya se ha cargado el detalle de esa orden!",
                        html: "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.",
                        icon: "error",
                        showCancelButton: false,
                        confirmButtonColor: '#550000',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed)
                        {
                            appContent.ir_menu_traslados();
                        }
                    });
                }
                else
                {
                    this.id_orden = response.ID;
                    this.codigo_orden = response.CODIGO_INTERNO;
                    this.almacen_origen = response.NOMBRE_ALMACEN_ORIGEN;
                    this.almacen_destino = response.NOMBRE_ALMACEN_DESTINO;

                    const fecha = new Date(response.FECHA_CREACION.split(" ")[0]);

                    const dia = fecha.getDate();
                    const mes = fecha.getMonth() + 1;
                    const anio = fecha.getFullYear();
                    this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                    
                    appContent.get_all_productos_almacen(response.ID_ALMACEN_ORIGEN);
                }
                
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        appContent.ir_menu_traslados();
                    }
                });
            }
            
        },

        llenar_inputs_tabla: function()
        {
            let th = this;
            var tablaProductos = $('#tabla-productos-cargar').DataTable();
            var data = tablaProductos.data();

            let alcanzaron_existencias = 0;
            data.each(function(d, i) {
                var rowIndex = tablaProductos.row(i).index();
                var input = $(tablaProductos.cell(rowIndex, 5).node()).find('input[type="number"]');
                if(appContent.lista_productos[i].EXISTENCIAS >= parseInt(th.value_general_inputs))
                {
                    input.val(parseInt(th.value_general_inputs));
                    appContent.lista_productos[i].CANTIDAD = parseInt(th.value_general_inputs);
                }
                else
                {
                    alcanzaron_existencias++;
                    input.val(appContent.lista_productos[i].EXISTENCIAS);
                    appContent.lista_productos[i].CANTIDAD = parseInt(appContent.lista_productos[i].EXISTENCIAS);
                }
            });

            if(alcanzaron_existencias > 0)
                toastr.warning(alcanzaron_existencias + " productos no tienen las existencias suficientes y se ajustaron al máximo de existencias posibles del almacén");
        },

        guardar_detalle: function()
        {
            appContent.bloquear_elemento('body', '#000000', 0.7, null, null);
            appContent.guardar_detalle();
            appContent.desbloquear_elemento('body');
        }
    }
});


var appContent= new Vue({
    el: '#vue-content',
    data: {
        lista_productos: [],
        productos_en_carga: [],
        num_total_productos: 0
    },
    watch:
    {
        lista_productos: { //Filtra productos de la datatable con un input capturado mayor a 0 y los ordema por ID
            handler: function(nuevoValor) {
                this.productos_en_carga = nuevoValor.filter(function(producto) {
                    return producto.CANTIDAD > 0;
                });

                this.num_total_productos = this.productos_en_carga.reduce(function(acumulador, producto) {
                    return acumulador +  parseInt(producto.CANTIDAD);
                }, 0);
            },
            deep: true
        }
    },
    mounted: async function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
    },
    methods: {
        get_all_productos_almacen: async function(_id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/productos/almacen/?id_almacen=' + _id_almacen);
            this.lista_productos = response.data.data;
            this.crearDataTable();
        },

        input_event: function(event, rowIndex, rowData)
        {

            if( parseInt(this.lista_productos[rowIndex].EXISTENCIAS) >= parseInt(event.target.value))
                this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
            else if (parseInt(this.lista_productos[rowIndex].EXISTENCIAS) < parseInt(event.target.value))
            {
                var tablaProductos = $('#tabla-productos-cargar').DataTable();
                var input = $(tablaProductos.cell(rowIndex, 5).node()).find('input[type="number"]');
                input.val(appContent.lista_productos[rowIndex].EXISTENCIAS);

                this.lista_productos[rowIndex].CANTIDAD = parseInt(this.lista_productos[rowIndex].EXISTENCIAS);
                toastr.warning("Solo puede mandar " + parseInt(this.lista_productos[rowIndex].EXISTENCIAS) + " piezas como máximo ");
            }
        },

        guardar_detalle: async function()
        {
            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/inventario/orden_traslado/cargar_detalle/?id_orden_traslado=' + appSearch.id_orden);
            let response = await axios.post(request_url, this.productos_en_carga)
            
            //Despliegue de información de la respuesta del servicio al guardar
            Swal.fire({
                title: response.data.title,
                html: response.data.message,
                icon: response.data.response,
                showCancelButton: false,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed)
                {
                   th.ir_menu_traslados();
                }
            });

        },

        ir_menu_traslados: function() //Redirige a la vista principal (al inicio) y ya no permite regresar 
        {
            window.location.href = "./?view=kubotix_inventario-ordenes-de-traslado";
            window.history.pushState(null, null, "./");
        },

        crearDataTable: function()
        {
            let th = this;
            $('#tabla-productos-cargar').DataTable({
                language: {
                    "decimal":        "",
                    "emptyTable":     "Ingresa productos a tu almacén primero",
                    "info":           "Mostrando _START_ a _END_ de _TOTAL_ productos",
                    "infoEmpty":      "Mostrando 0 a 0 de 0 productos",
                    "infoFiltered":   "(Filtrados de un total de _MAX_ productos)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "Mostrar _MENU_ productos",
                    "loadingRecords": "Cargando...",
                    "processing":     "Procesando...",
                    "search":         "Buscar:",
                    "zeroRecords":    "No se encontraron productos que coincidan con la búsqueda, si no está en la lista es porque en tu almacén de origen no existe",
                    "paginate": {
                        "first":      "Primero",
                        "last":       "Último",
                        "next":       "Siguiente",
                        "previous":   "Anterior"
                    },
                    "aria": {
                        "sortAscending":  ": activar para ordenar de forma ascendente",
                        "sortDescending": ": activar para ordenar de forma descendente"
                    }
                },
                data: th.lista_productos,
                columns: [
                  { data: 'ID' },
                  { data: 'SKU' },
                  { data: 'NOMBRE_PRODUCTO' },
                  { data: 'EXISTENCIAS' },
                  { data: 'COSTO' },
                  {
                    data: 'CANTIDAD',
                    render: function(data, type, row, meta) {
                      if (type === 'display') {
                        return '<input class="form-control" type="number" value="' + row.CANTIDAD + '" min="0" max="' + row.EXISTENCIAS + '"/>';
                      } else {
                        return data;
                      }
                    }
                  }
                ],
                createdRow: function(row, data, dataIndex)
                {
                    var input = $(row).find('input[type="number"]');
                    input.attr('v-model', 'lista_productos[' + dataIndex + '].CANTIDAD');
                    input.on('keyup', function(event){
                      th.input_event(event, dataIndex, data);
                    });
                    input.on('change', function(event){
                      th.input_event(event, dataIndex, data);
                    });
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

        desbloquear_elemento: function(_obj)
        {
            KTApp.unblock(_obj);
        }
    }
        
});
