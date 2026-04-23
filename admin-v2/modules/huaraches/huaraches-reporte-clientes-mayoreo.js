axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        total_mayoreo: "",
        usuario: "",
        clientes_ventas: [],
        clientes: [],
        all_sucursales: false,
        tienda_id: "",
        ubicacion: 0,
    },
    mounted: async function () {
        this.ubicacion = $("#dropdownSucursal").attr("ubicacion");
        if (this.ubicacion == undefined) {
            this.all_sucursales = true;
            //this.tienda_id = id;
        } else {
            this.tienda_id = this.ubicacion;
        }
        // this.ubicacion = $("#dropdownSucursal").attr("ubicacion")
        $("#clevercloud-loanding").hide();

        $('#export_excel').on('click', (e) => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_pdf').on('click', (e) => {
            e.preventDefault();
            this.table.button(4).trigger();
        });

        $('[data-toggle="tooltip"]').tooltip();

        $('#datatable-clientes').on('draw.dt', function () {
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
        await this.obtener_ventas_clientes();
        await this.obtener_clientes();
        await this.crear_tabla();
        $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');
    },
    methods: {
        obtener_ventas_clientes: async function () {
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
                    ubi: this.tienda_id,
                    usuario: this.usuario,
                };

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes-mayoreo/', { params });
                let { data: clientes = [] } = response.data;
                this.clientes = clientes;
                console.log(this.clientes);
                this.total_mayoreo = KTUtil.numberString((response.data.total > 0) ? response.data.total : 0);
                $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },

        crear_tabla: function () {
            this.table = $('#datatable-clientes').DataTable({
                responsive: true,
                data: this.clientes,
                dom: `<'row justify-content-start'<'col-sm-12 col-md-7 d-flex flex-column align-items-start justify-content-center' <'#total_mayoreo'>> <'col-12 col-md-3 d-flex justify-content-end'f>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 1 },
                    { responsivePriority: 3, targets: 2 },
                    { responsivePriority: 4, targets: 3 },
                    { responsivePriority: 5, targets: 4 }
                ],
                columns: [
                    { data: 'ID' },
                    { data: 'NOMBRE' },
                    { data: 'TELEFONO' },
                    { data: 'TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'PRODUCTOS', render: function (data, type, full, meta) {
                            let productos = JSON.parse(data);
                            let size = productos.length;
                            let productos_template = "";
                            for (let j = 0; j < size; j++) {
                                productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold">${productos[j].CATEGORIA} (${productos[j].SKU}) Pares vendidos:  ${productos[j].CANTIDAD_EN_CARRITO} - $${productos[j].PRECIO}</span></span>`;
                                productos_template += "<br>";
                            }
                            data = productos_template;
                            return data;
                        }
                    }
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
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                }
            });
        },
        // obtener_ventas_filtros: function () {
        //     KTApp.blockPage({
        //         overlayColor: '#000000',
        //         state: 'primary',
        //         message: 'Buscando...'
        //     });
        //     let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
        //     let fecha_final = $("input[name='fecha_final']").val().split("/");

        //     if (fecha_inicial.length > 1 && fecha_final.length > 1) {
        //         fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
        //         fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';
        //     } else {
        //         fecha_inicial = "";
        //         fecha_final = "";
        //     }
        //     axios
        //         .get(
        //             GLOBAL_APISERVER + '/private/huaraches/ventas/filtros/?fecha_inicial=' + fecha_inicial
        //             + "&ubi=" + $("#dropdownSucursal").attr("ubicacion")
        //             + '&fecha_final=' + fecha_final
        //             + '&usuario=' + this.usuario
        //         )
        //         .then(response => {
        //             if (response.response === "error") toastr.error("Algo salio mal!");
        //             this.busqueda_av_alert = true;
        //             /* console.log(response); */
        //             this.table.destroy();
        //             let ventas = response.data.data;
        //             this.ventas = ventas;
        //             this.crear_tabla(ventas);
        //             this.total_mayoreo = KTUtil.numberString((response.data.total > 0) ? response.data.total : 0);
        //             $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');
        //             KTApp.unblockPage();
        //         })
        //         .catch(function (error) {
        //             console.log(error);
        //             KTApp.unblockPage();
        //         })
        // },
        resetear_filtros: function () {
            this.usuario = '';
            $('#rango_fechas').datepicker('setDate', null);
            $("input[name='fecha_inicial']").val("");
            $("input[name='fecha_final']").val("");
            this.actualizar_tabla();
        },
        actualizar_tabla: async function () {
            await this.table.clear();
            await this.obtener_ventas_clientes();
            this.table.rows.add(this.clientes);
            this.table.draw();
            $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');

        },
        all_info_sucursales: async function () {
            this.all_sucursales = true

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
                    usuario: this.usuario,
                };

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes-mayoreo/', { params });
                let { data: clientes = [] } = response.data;
                this.clientes = clientes;
                console.log(this.clientes);
                this.total_mayoreo = KTUtil.numberString((response.data.total > 0) ? response.data.total : 0);
                await this.table.clear();
                this.table.rows.add(this.clientes);
                this.table.draw();
                $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        una_sucursal: async function () {
            this.all_sucursales = false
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
                    ubi: this.tienda_id,
                    usuario: this.usuario,
                };

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes-mayoreo/', { params });
                let { data: clientes = [] } = response.data;
                this.clientes = clientes;
                console.log(this.clientes);
                this.total_mayoreo = KTUtil.numberString((response.data.total > 0) ? response.data.total : 0);
                await this.table.clear();
                this.table.rows.add(this.clientes);
                this.table.draw();
                $('#total_mayoreo').html('<p class="mb-0"><span class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_mayoreo) + '</p>');
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        obtener_clientes: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes/');
                let { data: clientes = [] } = response.data;
                this.clientes_ventas = clientes;
            } catch (error) {
                console.log(error);
            }
        },
    },
});