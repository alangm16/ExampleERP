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
        nombre_cliente: "",
        nombre_almacen: "",
        fecha_lectura: "",
        value_general_inputs : null,
        incidencias_devolucion: [],
        motivo_general: null
    },
    mounted: async function () {
        await this.get_incidencias_devoluciones();
        this.get_detalle_orden_salida();        
    },
    methods: {
        change_motivos: async function (){
            appContent.lista_productos.forEach(element => {
                element.ID_INCIDENCIA = parseInt(this.motivo_general);
                $('select[data-type="select-motivos-' + element.ID+ '"]').val(this.motivo_general);
            });                        
        },
        get_detalle_orden_salida: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/devolucion/?id_orden=' + global_id_orden_salida);
            if(response.data.response == "success")
            {
                response = response.data.data;

                    this.id_orden = response.ID;
                    this.codigo_orden = response.CODIGO;
                    this.nombre_cliente = response.CLIENTE;
                    this.nombre_almacen = response.ALMACEN;

                    const fecha = new Date(response.CREADO.split(" ")[0]);

                    const dia = fecha.getDate();
                    const mes = fecha.getMonth() + 1;
                    const anio = fecha.getFullYear();
                    this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                    
                    appContent.get_all_productos_orden_salida(response.ID_ALMACEN);
                
            }
            else
            {
                Swal.fire({
                    title: "¡Prohibido el acceso!",
                    html: "El acceso a esta página está restringido, <strong style='font-size: 1.4em;'> estaremos monitoreando tu actividad </strong>. <br> Si se trata de un error propio, solo salga y si es un fallo del sistema, contacte al administrador y comente su caso.",
                    icon: "error",
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        appContent.ir_menu_salidas();
                    }
                });
            }
            
        },
        get_incidencias_devoluciones: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/incidencias/devolucion/');
            this.incidencias_devolucion = response.data.data;
        },

        llenar_inputs_tabla: function()
        {
            let th = this;
            var tablaProductos = $('#tabla-productos-cargar').DataTable();
            var data = tablaProductos.data();

            let alcanzaron_existencias = 0;
            data.each(function(d, i) {
                var rowIndex = tablaProductos.row(i).index();
                var input = $(tablaProductos.cell(rowIndex, 6).node()).find('input[type="number"]');                 
                if (appContent.lista_productos[i].POR_DEVOLVER >= parseInt(th.value_general_inputs)) {
                    input.val(parseInt(th.value_general_inputs));
                    appContent.lista_productos[i].CANTIDAD = parseInt(th.value_general_inputs);
                } else {
                    alcanzaron_existencias++;                    
                    var cantidadRestante = appContent.lista_productos[i].POR_DEVOLVER;
                    
                    input.val(cantidadRestante);
                    appContent.lista_productos[i].CANTIDAD = cantidadRestante;
                }
                        
            });

            if(alcanzaron_existencias > 0)
                toastr.warning(alcanzaron_existencias + " productos no tienen las existencias suficientes y se ajustaron al máximo de existencias posibles del almacén");
        },

        guardar_detalle: function()
        {
            appContent.bloquear_elemento(document.body, '#000000', 0.7, null, null);
            appContent.guardar_detalle();
            appContent.desbloquear_elemento(document.body);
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
                this.productos_en_carga.sort((a, b) => a.ID - b.ID);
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
        get_all_productos_orden_salida: async function(_id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/ventas/productos/almacen/devolucion/?id_almacen=' + _id_almacen + '&id_orden=' + global_id_orden_salida);
            this.lista_productos = response.data.data;
            this.crearDataTable();
        },

        input_event: function(event, rowIndex, rowData)
        {

            if (parseInt(this.lista_productos[rowIndex].POR_DEVOLVER) >= parseInt(event.target.value)) {
                this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
            } else {
                var tablaProductos = $('#tabla-productos-cargar').DataTable();
                var input = $(tablaProductos.cell(rowIndex, 6).node()).find('input[type="number"]');
                var cantidadMaxima = this.lista_productos[rowIndex].POR_DEVOLVER;
            
                input.val(cantidadMaxima);
                this.lista_productos[rowIndex].CANTIDAD = cantidadMaxima;
            
                toastr.warning("Solo puede devolver " + cantidadMaxima + " piezas como máximo");
            }
            
            
        },

        guardar_detalle: async function()
        {
            const todosTienenID = Object.values(this.productos_en_carga).every(item => 'ID_INCIDENCIA' in item);
            if (!todosTienenID){
                return toastr.warning("A todos los productos devueltos se les debe de indicar un motivo de devolución.");
            }
            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/ventas/orden/salida/detalle_devolucion/?id_orden_salida=' + appSearch.id_orden);
            console.log(this.productos_en_carga);
            console.log(appSearch.id_orden);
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
            });

            if(response.data.response == "success")
            {
                th.ir_menu_salidas();
            }

        },

        ir_menu_salidas: function() //Redirige a la vista principal (al inicio)y ya no permite regresar 
        {
            window.location.href = "./?view=kubotix_inventario-entrada-devolucion&menu=kubotix_inventario-entrada-devolucion";
            window.history.pushState(null, null, "./");
        },

        crearDataTable: function()
        {
            let th = this;

            $('#tabla-productos-cargar').DataTable({
                language: {
                    "decimal":        "",
                    "emptyTable":     "No se encontraron productos relacionados a la orden de salida",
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
                  { data: 'CANTIDAD_ENVIADA'
                  },
                  {data: 'DEVOLUCIONES'},
                  { data: 'COSTO' },
                  {
                    data: 'CANTIDAD',
                    render: function(data, type, row, meta) {
                      if (type === 'display') {                        
                        return '<input class="form-control" v-model="producto.CANTIDAD" type="number" value="' + row.CANTIDAD + '" min="0" max="' + row.POR_DEVOLVER + '"/>';                        
                      } else {
                        return data;
                      }
                    }
                  },
                  {
                    data: null,
                    render: function(data, type, row) {
                        if (type === 'display') {
                            var selectOptions = '<option value="">Seleccione un motivo</option>';
                            for (var i = 0; i < appSearch.incidencias_devolucion.length; i++) {
                                var incidencia = appSearch.incidencias_devolucion[i];
                                selectOptions += '<option value="' + incidencia.ID + '">' + incidencia.ID + ' - ' + incidencia.NOMBRE + '</option>';
                            }
                            return '<select v-model="producto.ID_INCIDENCIA" class="form-control" data-type="select-motivos-'+ row.ID + '">' + selectOptions + '</select>';
                        } else {
                            return '';
                        }
                    }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            if (type === 'display') {                                
                                return '<textarea v-model="producto.COMENTARIOS" class="form-control" style="height: 40px;"></textarea>';
                            } else {
                                return '';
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

                    input.on('click', function(event){
                        th.general_click_inputs(event);
                    });

                    var select = $(row).find('select');
                    select.val(data.ID_INCIDENCIA);
                    select.on('change', function() {
                        var selectedValue = select.val();
                        th.lista_productos[dataIndex].ID_INCIDENCIA = selectedValue;
                    });
                    var input = $(row).find('textarea'); // Cambio de selector
                    input.val(data.COMENTARIOS);
                    input.on('input', function() {
                        th.lista_productos[dataIndex].COMENTARIOS = input.val();
                    });

                }
                
            });
        },
        general_click_inputs: function(event)
        {
            $(event.target).select();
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
