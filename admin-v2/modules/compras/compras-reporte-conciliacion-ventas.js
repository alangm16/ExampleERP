axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let selected_items = []

function handleSelectedItems (id) {
    if(!selected_items.includes(id))
        selected_items.push(id)
    else
        selected_items = selected_items.filter(function(value){
            return value != id;
        })
    let total = 0;
    let productos_seleccionados = app.ordenes.filter((orden) => {
        return selected_items.find(item => item == orden.ID);
    });
    productos_seleccionados.forEach(producto => {
        let subtotal = 0;
        switch(producto.TIPO_COSTO) {
            case "valor": 
                subtotal = Number(producto.VAL_COSTO) * Number(producto.CANTIDAD);
            break;
            case "porcentaje": 
                subtotal = Number(producto.VAL_COSTO) * Number(producto.CANTIDAD) * Number(producto.PRECIO);
            break;
            default:
                subtotal = 0;
            break;
        }
        total += subtotal;
    });
    document.getElementById('total').innerText = `$ ${KTUtil.numberString(total.toFixed(2))}`;
    if(selected_items.length == 0)
        document.getElementById('acciones-en-lote').style.display = 'none';
    else
        document.getElementById('acciones-en-lote').style.display = 'flex';
}

var app = new Vue({
	el: '#vue-content',
    data: {
        table: "",
        table_ventas: "",
        orden: {},
        producto: {},
        ordenes: [],
        cifras: {PRODUCTOS_SIN_ESTATUS: "", PRODUCTOS_VENDIDOS: "", TOTAL_PRODUCTOS_VENTIDOS: ""}
    },
    computed: {
        formatear_fecha() {
            if(this.producto.FECHA_ACTUALIZACION) return moment(this.producto.FECHA_ACTUALIZACION).format('DD/MM/YYYY HH:mm:ss');
        }
    },
    mounted: async function() {
        let th = this;
        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });

        $('#datatable-productos-by-orden').on("click", ".ver-ventas", function() {
            let producto = $(this)[0];
            let id = $(producto).attr("key");
            th.show_modal_ventas_by_producto(id);
        });

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-productos-by-orden').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        if(id_orden) {
            this.orden.ID = id_orden;
            await this.obtener_orden();
            await this.obtener_productos_by_orden();
            await this.calculo_cifras();
            await this.crear_tabla_productos_by_orden();
        }
    },
    methods: {
        obtener_orden: async function() {
            await axios
                .get( GLOBAL_APISERVER + '/private/compras/orden/?orden=' + this.orden.ID )
                .then(response => {
                    let { data: orden = {} } = response.data;
                    if(!orden.ID) return toastr.error(response.data.message);
                    let { ID, ID_PROVEEDOR, NOMBRE, FACTURA, STATUS, FECHA_ACTUALIZACION } = orden;
                    this.orden = { ID, ID_PROVEEDOR, NOMBRE, FACTURA, STATUS, FECHA_ACTUALIZACION };
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_productos_by_orden: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
        	let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/compras/productos_by_orden/?orden=' + this.orden.ID )
                .then(response => {
                    let { data: ordenes = [] } = response.data;
                    this.ordenes = ordenes;
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla_productos_by_orden: function() {
            this.table = $('#datatable-productos-by-orden').DataTable({
                responsive: true,
                data: this.ordenes,
                columns: [
                    {data: 'ID', width: "1%", render: function(data, type, row, meta) { 
                        let disabled = '';
                        if(row["ESTAUS_PRODUCTO_ORDEN"] === 'vendido y pagado') disabled = 'disabled';
                        if(!disabled) {
                            return `
                                <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0">
                                    <input type="checkbox" value="1">
                                    <span onclick="handleSelectedItems(${data})"></span>
                                </label>
                                `;
                        }else{
                            return '';
                        }
                    }},
                    {data: 'NOMBRE', render: function(data, type, row) {
                        let inv = row["ID_PRODUCTO"] ? 'Sí' : 'No';
                        let status = {
                            "vendido y pagado": {title: 'vendido y pagado', class: 'label-light-success'},
                            "devuelto": {title: 'devuelto', class: 'label-light-info'},
                            "null": {title: 'sin estatus', class: ''},
                        };
                        return `${data} <br> <span class='text-muted'>${row['SKU']} <br> ¿En inventario? ${inv}</span> <br> <span class="label label-lg font-weight-bold ${status[row["ESTAUS_PRODUCTO_ORDEN"]].class} label-inline"> ${status[row["ESTAUS_PRODUCTO_ORDEN"]].title} </span>`;
                    }},
                    {data: 'CANTIDAD', className:'dt-center'},
                    {data: 'ID_UBICACION', className:'dt-center', render: function(data, type, row) {
                        return row["UBICACION"] ? row["UBICACION"] : "Sin ubicación";
                    }},
                    {data: 'ADQUISICION', render: function(data) {
                        return data ? data : "Sin adquisición";
                    }},
                    {data: 'TIPO_COSTO', render: function(data, type, row) {
                        let tipo_costo = data ? data : "Sin tipo de costo" ;
                        let val_costo = row["VAL_COSTO"] ? row["VAL_COSTO"] : "Sin valor de costo" ;
                        let precio = row["TIPO_COSTO"] === 'porcentaje' ? '<br>precio: $' + row["PRECIO"] : '';
                        return tipo_costo + '/' + val_costo + precio;
                    }},
                    {data: 'ENTREGADO', className:'dt-center', render: function(data, type, row) {
                        if(data === 'T') {
                            return moment(row["FECHA_ENTREGADO"]).format('DD/MM/YYYY HH:mm:ss');
                        }else {
                            return 'Sin fecha de recibido';
                        }
                    }},
                    {data: 'ID', width:'10%', render: function(data, type, row) {
                        let tooltip = '';
                        let disabled = '';
                        if(row["ENTREGADO"] === 'T') {
                            tooltip = 'Ver ventas';
                        }else {
                            tooltip = 'No se podrán mostrar las ventas de un producto que no se ha marcado como recibido';
                            disabled = 'disabled';
                        }
                        return `<span data-toggle="tooltip" data-placement="top" data-original-title="${tooltip}">
                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon ${disabled} ver-ventas" key=${data}>
                                    <i class="flaticon-notepad icon-xl"></i>
                                </a>
                                </span>
                        `;
                    }}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ordenes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            });                                   
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_productos_by_orden();
        },
        show_modal_ventas_by_producto: function(_id) {
            if(this.table_ventas) this.table_ventas.destroy();
            this.obtener_datos_producto(_id);
            this.obtener_reporte_ventas_de_producto(_id);
            $("#modal-ventas-by-proyecto").modal("show");
        },
        obtener_datos_producto: async function(_id) {
            await axios
                .get( GLOBAL_APISERVER + '/private/compras/orden_producto/?orden_producto=' + _id )
                .then(response => {
                    let { data: producto = {} } = response.data;
                    if(!producto.ID) return toastr.error(response.data.message);
                    let { SKU, NOMBRE, ID_PRODUCTO, CANTIDAD, ADQUISICION, TIPO_COSTO, VAL_COSTO, FECHA_ACTUALIZACION } = producto;
                    this.producto = { SKU, NOMBRE, ID_PRODUCTO, CANTIDAD, ADQUISICION, TIPO_COSTO, VAL_COSTO, FECHA_ACTUALIZACION };
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_reporte_ventas_de_producto: function(_id) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/compras/reporte_ventas_from_producto/?orden_producto=' + _id )
                .then(response => {
                    let { data: ventas = [] } = response.data;
                    let { vendidos: vendidos = 0, por_vender: por_vender = 0 } = response.data;
                    this.crear_tabla_ventas_de_producto(ventas, vendidos, por_vender);
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla_ventas_de_producto: function(ventas, vendidos, por_vender) {
            this.table_ventas = $('#datatable-ventas-de-producto').DataTable({
                responsive: true,
                data: ventas,
                dom:`<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#vendidos'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    {data: 'ID_VENTA'},
                    {data: 'CANTIDAD', className:'dt-center'},
                    {data: 'FECHA_VENTA', className:'dt-center', render: function(data, type, row) {
                        return moment(data).format('DD/MM/YYYY HH:mm:ss');
                    }},
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas para este producto",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando registros",
                    zeroRecords:    "No se encontraron ventas para este producto",
                    emptyTable:     "No se encontraron ventas para este producto",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            }).columns.adjust().responsive.recalc();
            $("#vendidos").html('<p><span class="font-weight-bolder">Vendidos:</span> ' + vendidos + '<br> <span class="font-weight-bolder">Por vender:</span> ' + por_vender + ' </p>');
        },
        marcar_pagados_en_lote: function() {
            Swal.fire({
                title: '¿Estás seguro de continuar?',
                text: 'Todos los productos seleccionados van a ser marcados como pagados.',
                icon: 'warning',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar',
                showCancelButton: true,
            }).then(async res => {
                if(res.isConfirmed) {
                    let request = {
                        PRODUCTOS: selected_items
                    }
                    axios({
                        url: GLOBAL_APISERVER + "/private/compras/orden/productos/estatus/vendido-pagado/",
                        method: 'PUT',
                        data: request
                    }).then(async response => {
                        if (response.data.response === "success") {
                            Swal.fire("¡Excelente!", "Los productos han sido marcados como pagados", "success");   
                            this.actualizar_tabla_productos_by_orden();
                            document.getElementById('acciones-en-lote').style.display = 'none';
                        } else {
                            await Swal.fire("¡Algo salio mal!", "Intentalo más tarde", "warning");
                        }
                    })
                }
            })
        },
        actualizar_tabla_productos_by_orden: async function () {
            await this.table.clear();
            await this.obtener_productos_by_orden();
            await this.calculo_cifras();
            await this.table.rows.add(this.ordenes);
            await this.table.draw();
        },
        calculo_cifras: function () {
            let total = 0;
            let prod_vendidos = 0;
            let sin_estatus = 0;
            console.log(this.ordenes);
            this.ordenes.forEach(producto => {
                if (producto.ESTAUS_PRODUCTO_ORDEN === 'vendido y pagado') {
                    let subtotal = 0;
                    switch(producto.TIPO_COSTO) {
                        case "valor": 
                            subtotal = Number(producto.VAL_COSTO) * Number(producto.CANTIDAD);
                        break;
                        case "porcentaje": 
                            subtotal = Number(producto.VAL_COSTO) * Number(producto.CANTIDAD) * Number(producto.PRECIO);
                        break;
                        default:
                            subtotal = 0;
                        break;
                    }
                    total += subtotal;
                    prod_vendidos++
                } else {
                    sin_estatus++;
                }
            });
            this.cifras.PRODUCTOS_SIN_ESTATUS = sin_estatus;
            this.cifras.PRODUCTOS_VENDIDOS = prod_vendidos;
            this.cifras.TOTAL_PRODUCTOS_VENTIDOS = `$ ${KTUtil.numberString(total.toFixed(2))}`;
        }
    },
});