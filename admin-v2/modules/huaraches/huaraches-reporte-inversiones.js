axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        inversiones: [],
        table: '',
        ubicacion: 0,
        all_sucursales: false,
        tienda_id: "",
    },
    mounted: async function () {

        this.ubicacion = $("#dropdownSucursal").attr("ubicacion");
        if (this.ubicacion == undefined) {
            this.all_sucursales = true;
            this.tienda_id = id;
        } else {
            this.tienda_id = this.ubicacion;
        }

        $('#datatable-inversiones').on('draw.dt', function () {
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

        await this.obtener_inversiones();
        await this.crear_tabla();

        $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');

        $("#clevercoud-loanding").hide();
    },
    methods: {
        obtener_inversiones: async function () {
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

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/inversiones/', { params });
                let { data: inversiones = [] } = response.data;
                this.inversiones = inversiones;
                this.totalInversion = response.data.totalInversion;
                KTApp.unblockPage();

            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-inversiones').DataTable({
                responsive: true,
                pageLength: 50,
                dom: `<'row justify-content-between'<'col-sm-12 col-md-6 d-flex align-items-center' <'#total_inversion'>> <'col-12 col-md-4 d-flex justify-content-end'f>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 1 },
                    { responsivePriority: 3, targets: 2 },
                    { responsivePriority: 4, targets: 3 },
                    { responsivePriority: 5, targets: 4 },
                    { responsivePriority: 6, targets: 5 },
                    { responsivePriority: 7, targets: 6 }
                ],
                data: this.inversiones,
                columns: [
                    {
                        data: 'PRODUCTO', render: function (data, type, row) {
                            return data;
                        }
                    },
                    { data: 'CANTIDAD', className: "dt-center" },
                    { data: 'PRECIO', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'ADQUISICION' },
                    { data: 'TIPO_COSTO' },
                    { data: 'VAL_COSTO' },
                    { data: 'INVERSION', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'FECHA_CREACION', width: "15%", render: function (data, type, row, meta) {
                            return moment(data).format('DD/MM/YYYY HH:mm:ss');
                        }
                    },
                ],
                buttons:
                    [
                        'print',
                        'copyHtml5',
                        {
                            extend: 'excelHtml5',
                            exportOptions: {
                                format: {
                                    body: function (data, type, row, meta) {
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
                    infoEmpty: "No se encontraron resgitros",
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


            });

        },
        resetear_filtros: function () {
            $('#rango_fechas').datepicker('setDate', null);
            $("input[name='fecha_inicial']").val("");
            $("input[name='fecha_final']").val("");
            this.actualizar_tabla();
        },
        actualizar_tabla: async function () {
            await this.table.clear();
            await this.obtener_inversiones();
            this.table.rows.add(this.inversiones);
            this.table.draw();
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

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/inversiones/', { params });
                let { data: inversiones = [] } = response.data;
                this.inversiones = inversiones;
                this.totalInversion = response.data.totalInversion;

                await this.table.clear();
                this.table.rows.add(this.inversiones);
                this.table.draw();
                $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');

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
                    ubi: this.ubicacion
                }

                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/inversiones/', { params });
                let { data: inversiones = [] } = response.data;
                this.inversiones = inversiones;
                this.totalInversion = response.data.totalInversion;

                await this.table.clear();
                this.table.rows.add(this.inversiones);
                this.table.draw();
                $("#total_inversion").html('<p class="mb-0"><span class="font-weight-bolder">Total de inversión:</span> $' + KTUtil.numberString(this.totalInversion) + '</p>');

                KTApp.unblockPage();

            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
    },
})

