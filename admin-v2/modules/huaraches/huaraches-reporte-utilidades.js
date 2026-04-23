axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ventas: [],
        table: '',
        op_tipo_pago: { selected: '' },
        usuario: [],
        vendedor: '',
        ubicacion: 0,
        camb: 0,
        all_sucursales: false,
        tienda_id: ""
    },
    mounted: async function () {
        this.ubicacion = $("#dropdownSucursal").attr("ubicacion");
        if (this.ubicacion == undefined) {
            this.all_sucursales = true;
            this.tienda_id = id;
        } else {
            this.tienda_id = this.ubicacion;
        }

        $('#datatable-ventas').on('draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });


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

        await this.obtener_ventas();
        await this.crear_tabla();
        $("#total_ventas").html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.totalVentas) + '</p>');
        $("#total_utilidades").html('<p class="mb-0"><span class="font-weight-bolder">Total de utilidades:</span> $' + KTUtil.numberString(this.totalUtilidad) + '</p>');
        $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');

        $("#clevercoud-loanding").hide();
    },
    methods: {
        obtener_ventas: async function () {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Buscando...'
                });

                let fecha_inicial = $("input[name='fecha_inicial']").val() ? moment($("input[name='fecha_inicial']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 00:00:00' : '';
                let fecha_final = $("input[name='fecha_final']").val() ? moment($("input[name='fecha_final']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 23:59:59' : '';

                let params = {
                    fecha_inicial,
                    fecha_final,
                    ubi: this.ubicacion
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/ventas/inversion/utilidad/', { params });
                let { data: ventas = [] } = response.data;
                this.ventas = ventas;
                if (ventas.length > 0) {
                    this.totalVentas = response.data.totalVentas;
                    this.totalInversion = response.data.totalInversion;
                    this.totalUtilidad = response.data.totalUtilidad;
                } else {
                    this.totalVentas = 0;
                    this.totalInversion = 0;
                    this.totalUtilidad = 0;
                }
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                pageLength: 50,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 1 },
                    { responsivePriority: 3, targets: 2 },
                    { responsivePriority: 4, targets: 3 },
                    { responsivePriority: 5, targets: 4 },
                    { responsivePriority: 6, targets: 5 },
                    { responsivePriority: 7, targets: 6 },
                    { responsivePriority: 7, targets: 7 },
                    { responsivePriority: 7, targets: 8 },
                ],
                data: this.ventas,
                dom: `<'row justify-content-between'<'col-sm-12 col-md-6 d-flex flex-column align-items-start' <'#total_ventas'> <'#total_inversion'> <'#total_utilidades'>> <'col-12 col-md-4 d-flex justify-content-end'f>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    { data: 'ID', width: "10%" },
                    {
                        data: 'TIPO_DE_PAGO', width: "10%", render: function (data) {
                            this.camb = data == 'Cambio' ? 1 : 0
                            //console.log(this.camb)
                            return data.replace(/\b\w/g, l => l.toUpperCase())
                        }
                    },
                    { data: 'TOTAL_VENTAS', width: "10%", render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'TOTAL_INVERSION', width: "10%", render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'TOTAL_UTILIDAD', width: "10%", render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'FECHA_CREACION', width: "15%", render: function (data, type, row, meta) {
                            let fecha = new Date(data);
                            let numberOfMlSeconds = fecha.getTime();
                            let addMlSeconds = 120 * 60000;
                            let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                            row["HORA"] = newDateObj.toLocaleTimeString();
                            data = data.substr(0, 10).split('-').reverse().join('/');
                            return data;
                        }
                    },
                    { data: 'SUCURSAL' },
                    { data: 'HORA' },
                    { data: 'NOMBRE' },
                    {
                        data: 'PRODUCTOS', render: function (data, type, full, meta) {
                            try {
                                let productos = data;
                                let size = productos.length;
                                let productos_template = "";
                                for (let j = 0; j < size; j++) {
                                    productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())}</span><span class="text-muted font-weight-bold">(${productos[j].SKU})</span> <span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm"> Vendidos:  ${productos[j].CANTIDAD_EN_CARRITO}; Precio: $${productos[j].PRECIO_DESCUENTO ? productos[j].PRECIO_DESCUENTO : productos[j].PRECIO}; Costo: ${productos[j].VAL_COSTO == undefined ? 0 : productos[j].VAL_COSTO}; </span><br><span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">Venta: ${productos[j].SKU == undefined ? productos[j].PRECIO_DESCUENTO ? productos[j].PRECIO_DESCUENTO : productos[j].PRECIO : productos[j].VENDIDO};</span><span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">Inversión: ${productos[j].INVERSION};</span> <span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">Utilidad: ${productos[j].UTILIDAD};</span>`;
                                    if (productos[j].NOMBRE_CANAL_VENTA)
                                        productos_template += `<span class="font-weight-bold text-muted font-size-sm"> - Vendido a través del canal de ${productos[j].NOMBRE_CANAL_VENTA}</span>`;
                                    productos_template += "<br>";
                                    if (productos[j].PRECIO_DESCUENTO) {
                                        productos_template += `<span class="text-dark-75 font-size-sm">Precio: $${productos[j].PRECIO_DESCUENTO}, descuento aplicado: ${productos[j].DESCUENTO} </span>`;
                                        if (j !== size - 1) productos_template += "<br>";
                                    }
                                    productos_template += '<div class="separator separator-dashed separator-border-1 border-primary my-1"></div>';
                                    if (this.camb == 1) {
                                        productos_template = `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">Producto anterior: ${productos[0].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())}</span><span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm"> ->  Producto nuevo: ${productos[1].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())}</span>`;
                                        console.log(productos[j].NOMBRE)
                                    }
                                }
                                data = productos_template;
                                return data;
                            } catch (error) {
                                return '';
                            }
                        }
                    },
                    {
                        data: 'PAGO_DIVIDIDO', render: function (data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let pago_dividido = JSON.parse(data);
                                let pago_div_template = "";
                                pago_dividido.forEach((pd) => {
                                    //console.log(pd + row["ID"]);
                                    let text_primary = "";
                                    let text_primary_end = ""
                                    if (th.op_tipo_pago.selected.toUpperCase() === pd.TIPO_DE_PAGO.toUpperCase()) {
                                        text_primary = '<span class="text-primary">';
                                        text_primary_end = "</span>"
                                    }
                                    pago_div_template += `${pd.TIPO_DE_PAGO}: ${text_primary} $${KTUtil.numberString(Number(pd.PAGO).toFixed(2))} ${text_primary_end} <br>`;
                                });
                                return pago_div_template;
                            }
                            catch (e) {
                                return "Error al procesar el pago dividido";
                            }
                        }
                    },
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            format: {
                                body: function (data, type, row, meta) {
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 8) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('<span class="font-weight-bold text-muted font-size-sm">', '')
                                            .replaceAll('</span>', '')
                                            .replaceAll('<div class="separator separator-dashed separator-border-1 border-primary mt-1"></div>');
                                        return valor;
                                    }
                                    if (row === 10) {
                                        return '';
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            format: {
                                body: function (data, type, row, meta) {
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 7) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll("<br>", "\n")
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 10) {
                                        return '';
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                ],
                order: [],
                language: {
                    processing: "Buscando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron ventas",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de venta",
                    emptyTable: "No se encontraron registros de venta",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },

                // footerCallback: function(row, data, start, end, display) {

                //             var column = 2;
                //             var api = this.api(), data;

                //             // Remove the formatting to get integer data for summation
                //             var intVal = function(i) {
                //                 return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                //             };

                //             // Total over all pages
                //             var total = api.column(column,{search: 'applied'}).data().reduce(function(a, b) {
                //                 return intVal(a) + intVal(b);
                //             }, 0);

                //             // Total over this page
                //             var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                //                 return intVal(a) + intVal(b);
                //             }, 0);

                //             // Update footer
                //             $(api.column(column).footer()).html(
                //                 '$' + KTUtil.numberString(total.toFixed(2)) + '<br/> (Total de Ventas)',
                //                 );
                //             $("#total_ventas").html('<p><span class="font-weight-bolder">Total de Ventas:</span> $' + KTUtil.numberString(total.toFixed(2)) + '</p>');
                // },

            });

        },
        resetear_filtros: function () {
            this.vendedor = '';
            this.op_tipo_pago.selected = '';
            $('#rango_fechas').datepicker('setDate', null);
            $("input[name='fecha_inicial']").val("");
            $("input[name='fecha_final']").val("");
            this.actualizar_tabla();
        },
        actualizar_tabla: async function () {
            await this.table.clear();
            await this.obtener_ventas();
            this.table.rows.add(this.ventas);
            this.table.draw();
            $("#total_ventas").html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.totalVentas) + '</p>');
            $("#total_utilidades").html('<p class="mb-0"><span class="font-weight-bolder">Total de utilidades:</span> $' + KTUtil.numberString(this.totalUtilidad) + '</p>');
            $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');
        },
        all_info_sucursales: async function () {
            this.all_sucursales = true;
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Buscando...'
                });

                let fecha_inicial = $("input[name='fecha_inicial']").val() ? moment($("input[name='fecha_inicial']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 00:00:00' : '';
                let fecha_final = $("input[name='fecha_final']").val() ? moment($("input[name='fecha_final']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 23:59:59' : '';

                let params = {
                    fecha_inicial,
                    fecha_final,
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/ventas/inversion/utilidad/', { params });
                let { data: ventas = [] } = response.data;
                this.ventas = ventas;
                if (ventas.length > 0) {
                    this.totalVentas = response.data.totalVentas;
                    this.totalInversion = response.data.totalInversion;
                    this.totalUtilidad = response.data.totalUtilidad;

                    await this.table.clear();
                    this.table.rows.add(this.ventas);
                    this.table.draw();
                    this.totalVentas = this.totalVentas.toFixed(2);
                    this.totalInversion = this.totalInversion.toFixed(2);
                    this.totalUtilidad = this.totalUtilidad.toFixed(2);
                    $("#total_ventas").html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.totalVentas) + '</p>');
                    $("#total_utilidades").html('<p class="mb-0"><span class="font-weight-bolder">Total de utilidades:</span> $' + KTUtil.numberString(this.totalUtilidad) + '</p>');
                    $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');
                } else {
                    this.totalVentas = 0;
                    this.totalInversion = 0;
                    this.totalUtilidad = 0;
                }
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        una_sucursal: async function () {
            this.all_sucursales = false;
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Buscando...'
                });

                let fecha_inicial = $("input[name='fecha_inicial']").val() ? moment($("input[name='fecha_inicial']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 00:00:00' : '';
                let fecha_final = $("input[name='fecha_final']").val() ? moment($("input[name='fecha_final']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD') + ' 23:59:59' : '';

                let params = {
                    fecha_inicial,
                    fecha_final,
                    ubi: this.tienda_id
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/ventas/inversion/utilidad/', { params });
                let { data: ventas = [] } = response.data;
                this.ventas = ventas;
                if (ventas.length > 0) {
                    this.totalVentas = response.data.totalVentas;
                    this.totalInversion = response.data.totalInversion;
                    this.totalUtilidad = response.data.totalUtilidad;

                    await this.table.clear();
                    this.table.rows.add(this.ventas);
                    this.table.draw();
                    this.totalVentas = this.totalVentas.toFixed(2);
                    this.totalInversion = this.totalInversion.toFixed(2);
                    this.totalUtilidad = this.totalUtilidad.toFixed(2);
                    $("#total_ventas").html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.totalVentas) + '</p>');
                    $("#total_utilidades").html('<p class="mb-0"><span class="font-weight-bolder">Total de utilidades:</span> $' + KTUtil.numberString(this.totalUtilidad) + '</p>');
                    $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');
                } else {
                    this.totalVentas = 0;
                    this.totalInversion = 0;
                    this.totalUtilidad = 0;
                }
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
    },
})

