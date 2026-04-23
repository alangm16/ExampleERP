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
        nombre_proveedor: "",
        nombre_almacen: "",
        fecha_lectura: "",
        value_general_inputs : null,
    },
    mounted: function () {
        this.get_detalle_orden_entrada();
    },
    methods: {
        get_detalle_orden_entrada: async function()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/?id_orden=' + global_id_orden_entrada);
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
                            appContent.ir_menu_entradas();
                        }
                    });
                }
                else
                {
                    this.id_orden = response.ID;
                    this.codigo_orden = response.CODIGO;
                    this.nombre_proveedor = response.PROVEEDOR;
                    this.nombre_almacen = response.ALMACEN;

                    const fecha = new Date(response.CREADO.split(" ")[0]);

                    const dia = fecha.getDate();
                    const mes = fecha.getMonth() + 1;
                    const anio = fecha.getFullYear();
                    this.fecha_lectura = `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${anio.toString()}`;
                    
                    appContent.get_all_productos_proveedor(response.ID_PROVEEDOR, response.ID_ALMACEN);
                }
                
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
                        appContent.ir_menu_entradas();
                    }
                });
            }
            
        },

        llenar_inputs_tabla: function()
        {
            let th = this;
            var tablaProductos = $('#tabla-productos-cargar').DataTable();
            var data = tablaProductos.data();

            data.each(function(d, i) {
                var rowIndex = tablaProductos.row(i).index();
                var input = $(tablaProductos.cell(rowIndex, 6).node()).find('input[type="number"]');
                input.val(parseInt(th.value_general_inputs));
                appContent.lista_productos[i].CANTIDAD = parseInt(th.value_general_inputs);
            });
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
                // this.productos_en_carga.sort((a, b) => a.ID - b.ID);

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
        get_all_productos_proveedor: async function(_id_proveedor, _id_almacen)
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/compras/productos/proveedor_almacen/?proveedor=' + _id_proveedor+ '&almacen=' + _id_almacen);
            this.lista_productos = response.data.data;
            this.crearDataTable();
        },

        input_event: function(event, rowIndex, rowData)
        {
            this.lista_productos[rowIndex].CANTIDAD = parseInt(event.target.value);
        },

        guardar_detalle: async function()
        {
            let th = this;
            const request_url = new URL(GLOBAL_APISERVER + '/private/kubotix/compras/orden/entrada/detalle/?id_orden_entrada=' + appSearch.id_orden);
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
                    th.ir_menu_entradas();
                }
            });

        },

        ir_menu_entradas: function() //Redirige a la vista principal y ya no permite regresar (redirige al inicio)
        {
            window.location.href = "./?view=kubotix_compras-ordenes-entrada-mercancia&menu=kubotix_compras-ordenes-entrada-mercancia";
            window.history.pushState(null, null, "./");
        },

        crearDataTable: function()
        {
            let th = this;
            $('#tabla-productos-cargar').DataTable({
                language: {
                    "decimal":        "",
                    "emptyTable":     "Registra productos de tu proveedor primero",
                    "info":           "Mostrando _START_ a _END_ de _TOTAL_ productos",
                    "infoEmpty":      "Mostrando 0 a 0 de 0 productos",
                    "infoFiltered":   "(Filtrados de un total de _MAX_ productos)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "Mostrar _MENU_ productos",
                    "loadingRecords": "Cargando...",
                    "processing":     "Procesando...",
                    "search":         "Buscar:",
                    "zeroRecords":    "No se encontraron productos que coincidan con la búsqueda, si no está en la lista necesitas registrarlo en la vista de productos",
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
                  { data: 'TIPO' },
                  { data: 'EXISTENCIAS' },
                  { data: 'COSTO' },
                  {
                    data: 'CANTIDAD',
                    render: function(data, type, row, meta) {
                      if (type === 'display') {
                        return '<input class="form-control" type="number" value="' + row.CANTIDAD + '" min="0"/>';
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
                    input.on('click', function(event){
                        th.general_click_inputs(event);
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
