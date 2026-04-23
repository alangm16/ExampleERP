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
        motivos_devolucion: [],
        motivo_general: null
    },
    mounted: async function () {
        await this.get_motivos_devolucion();
        this.get_detalle_orden_entrada();        
    },
    methods: {
        establecer_motivo_general: async function (){
            appContent.lista_productos.forEach(producto => {
                producto.ID_INCIDENCIA_MOTIVO = parseInt(this.motivo_general);
                if(parseInt(producto.CANTIDAD) > 0)
                    $('select[data-type="select-motivos-' + producto.ID+ '"]').val(this.motivo_general);
            });                        
        },
        
        get_detalle_orden_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/devolucion/orden/entrada/?id_orden=' + global_id_orden_entrada);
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
                    
                    appContent.get_all_productos_orden_entrada(response.ID_ALMACEN);
                
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed)
                    {
                        appContent.ir_menu_ordenes_compra();
                    }
                });
            }
            
        },

        get_motivos_devolucion: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/devolucion/lista_motivos/');

            if(response.data.response == "success")
                this.motivos_devolucion = response.data.data;
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_ordenes_compra();
                });
            }
        },

        llenar_inputs_tabla: function()
        {
            let th = this;
            var tablaProductos = $('#tabla-productos-cargar').DataTable();
            var productos_datatable = tablaProductos.data();

            let exceden_limite_devolucion = 0;
            productos_datatable.each(function(d, fila) {
                var rowIndex = tablaProductos.row(fila).index();
                var input = $(tablaProductos.cell(rowIndex, 4).node()).find('input[type="number"]');                 
                if(parseInt(appContent.lista_productos[fila].LIMITE_DEVOLUCION) >= parseInt(th.value_general_inputs))
                {
                    input.val(parseInt(th.value_general_inputs));
                    appContent.lista_productos[fila].CANTIDAD = parseInt(th.value_general_inputs);
                }
                else
                {
                    exceden_limite_devolucion++;
                    input.val(appContent.lista_productos[fila].LIMITE_DEVOLUCION);
                    appContent.lista_productos[fila].CANTIDAD = parseInt(appContent.lista_productos[fila].LIMITE_DEVOLUCION);
                }
                        
            });

            if(exceden_limite_devolucion > 0)
                toastr.warning(exceden_limite_devolucion + " productos exceden el límite de devolución y se ajustaron a este valor y no al capturado");
        },

        guardar_detalle: function()
        {
            bloquear_elemento(document.body, '#000000', 0.7, null, null);
            appContent.guardar_detalle();
            desbloquear_elemento(document.body);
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
        get_all_productos_orden_entrada: async function(_id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/devolucion/orden/entrada/productos/?id_orden=' + global_id_orden_entrada + '&id_almacen=' + _id_almacen);

            if(response.data.response == "success")
            {
                this.lista_productos = response.data.data;
                this.crearDataTable();
            }
            else
            {
                Swal.fire({
                    title: response.data.title,
                    html: response.data.message,
                    icon: response.data.response,
                    showCancelButton: false,
                    confirmButtonColor: '#550000',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                }).then((result) => {
                    appContent.ir_menu_ordenes_compra();
                });
            }
        },

        input_event: function(event, rowIndex, rowData)
        {

            if(parseInt(this.lista_productos[rowIndex].LIMITE_DEVOLUCION) >= parseInt(event.target.value))
            {
                this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
            }
            else
            {
                var tablaProductos = $('#tabla-productos-cargar').DataTable();
                var input = $(tablaProductos.cell(rowIndex, 4).node()).find('input[type="number"]');
                input.val(this.lista_productos[rowIndex].LIMITE_DEVOLUCION);
                this.lista_productos[rowIndex].CANTIDAD = this.lista_productos[rowIndex].LIMITE_DEVOLUCION;
            
                toastr.warning("Solo puede devolver " + this.lista_productos[rowIndex].LIMITE_DEVOLUCION + " piezas como máximo");
            }
            
        },

        guardar_detalle: async function()
        {
            const productos_tienen_motivo_devolucion = Object.values(this.productos_en_carga).every(item => 'ID_INCIDENCIA_MOTIVO' in item);
            if (!productos_tienen_motivo_devolucion)
            {
                return toastr.warning("A todos los productos devueltos se les debe de indicar un motivo de devolución.");
            }

            for(let producto of this.productos_en_carga)
            {
                if(producto.CANTIDAD > producto.EXISTENCIAS)
                {
                    return toastr.warning(`La cantidad que intentas devolver del producto ${producto.NOMBRE_PRODUCTO} supera las existencias disponibles (${producto.EXISTENCIAS}).`);
                }
            }

            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/compras/devolucion/?id_orden_entrada=' + appSearch.id_orden);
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
                    th.ir_menu_ordenes_compra();
                }
            });

        },

        ir_menu_ordenes_compra: function() //Redirige a la vista principal (al inicio)y ya no permite regresar 
        {
            window.location.href = "./?view=kubotix_compras-ordenes-entrada-mercancia";
            window.history.pushState(null, null, "./");
        },

        crearDataTable: function()
        {
            let th = this;

            $('#tabla-productos-cargar').DataTable({
                language: {
                    "decimal":        "",
                    "emptyTable":     "No se encontraron productos relacionados a la orden de entrada",
                    "info":           "Mostrando _START_ a _END_ de _TOTAL_ productos",
                    "infoEmpty":      "Mostrando 0 a 0 de 0 productos",
                    "infoFiltered":   "(Filtrados de un total de _MAX_ productos)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "Mostrar _MENU_ productos",
                    "loadingRecords": "Cargando...",
                    "processing":     "Procesando...",
                    "search":         "Buscar:",
                    "zeroRecords":    "No se encontraron productos que coincidan con la búsqueda, si no está en la lista es porque tu producto no forma parte de la orden",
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
                  { 
                    data: 'CANTIDAD_RECIBIDA',
                    render: function(data, type, row, meta)
                    {
                        if (type === 'display')             
                            return 'RECIBIDOS: <b>' + row.CANTIDAD_RECIBIDA + '</b> <br>' + 'DEVUELTOS: <b>' + row.DEVOLUCIONES + '</b><br>' + 'EXISTENCIAS: <b>' + row.EXISTENCIAS + '</b><br>' + 'PRECIO: <b> $' + row.COSTO + '</b>';
                        else
                            return data;
                    }
                  },
                  {
                    data: 'CANTIDAD',
                    render: function(data, type, row, meta) {
                      if (type === 'display') {                        
                        return '<input class="form-control" v-model="producto.CANTIDAD" type="number" value="' + row.CANTIDAD + '" min="0" max="' + row.LIMITE_DEVOLUCION + '"/>';                        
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
                            for (var i = 0; i < appSearch.motivos_devolucion.length; i++) {
                                var incidencia = appSearch.motivos_devolucion[i];
                                selectOptions += '<option value="' + incidencia.ID + '">' + incidencia.ID + ' - ' + incidencia.NOMBRE + '</option>';
                            }
                            return '<select v-model="producto.ID_INCIDENCIA_MOTIVO" class="form-control" data-type="select-motivos-'+ row.ID + '">' + selectOptions + '</select>';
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

                    //cuando se haga click en el input, se selecciona todo el texto
                    input.on('click', function(event){
                      th.general_click_inputs(event);
                    });

                    var select = $(row).find('select');
                    select.val(data.ID_INCIDENCIA_MOTIVO);
                    select.on('change', function() {
                        var selectedValue = select.val();
                        th.lista_productos[dataIndex].ID_INCIDENCIA_MOTIVO = selectedValue;
                    });

                    var input = $(row).find('textarea');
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
    }
        
});
