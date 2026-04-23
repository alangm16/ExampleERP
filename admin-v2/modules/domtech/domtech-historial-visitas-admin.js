axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        ubicacion: 1,
        casas: [],
        visitas: [],
        usuario_a_agregar:
        {},
        table: "",
        imagenAmpliada: '',
        tableV: "",
        tipoFoto: '',
        registros: [],
        cantidades_registros: [10, 25, 50, 100],
        cantidad_registros_elegida: 10,
        pagina_actual: 1,
        paginas_totales: null,
        total_registros: '',
        buscar: '',
        filtro_actual: '',
    },
    mounted: function()
    {
        let th = this;
        th.get_all_registros();
        $("#datatable-casas").on("click", ".editar-registros", function()
        {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_ver_visitas(id);
        });
    },
    methods:
    {
        async buscarRegistros()
        {
            this.filtro_actual = this.buscar.trim();
            this.pagina_actual = 1;
            await this.get_all_registros();
        },

        async restablecerBusqueda()
        {
            this.buscar = "";
            this.buscarRegistros();
        },

        async get_all_registros()
        {
            let response = await axios.get(GLOBAL_APISERVER + '/private/domtech/get_registro_all/?pagina=' + this.pagina_actual + '&limite=' + this.cantidad_registros_elegida + '&filtro=' + this.buscar);
            if(response.data.response === "success")
            {
                this.registros = response.data.data || [];
                this.paginas_totales = response.data.paginas || 1;
                this.total_registros = response.data.total;
            }
        },

        cambiar_cantidad_registros()
        {
            this.pagina_actual = 1;
            this.get_all_registros();
        },

        mover_pagina(pagina)
        {
            if(pagina >= 1 && pagina <= this.paginas_totales)
            {
                this.pagina_actual = pagina;
                this.get_all_registros();
            }
        },

        generarImagen(nombre_Imagen)
        {
            if(!nombre_Imagen) return "";
            const img_URL = GLOBAL_REPOSERVER + "/public/foto_id/" + nombre_Imagen;
            return img_URL;
        },

        mostrarImagenAmpliada(nombreImagen, tipo)
        {
            if(!nombreImagen) return;
            this.imagenAmpliada = this.generarImagen(nombreImagen);
            this.tipoFoto = tipo;
            $('#imagenModal').modal('show');
        },

        actualiza_tabla: function()
        {
            this.table.destroy();
            this.busca_casas();
            this.get_all_registros();
        },

        show_modal_ver_visitas: function(id_usuarios)
        {
            let th = this;
            if(id_usuarios != 0)
            {
                axios
                    .get(GLOBAL_APISERVER + '/private/domtech/visitas_all/?id=' + id_usuarios)
                    .then(response =>
                    {
                        if(response.data.response === "error") return;
                        let visitas = response.data.data;
                        th.visitas = visitas;
                        this.tableV = $('#datatable-visitas').DataTable(
                        {
                            responsive: true,
                            data: visitas,
                            columns: [
                            {
                                data: 'NUMERO_DE_PREDIO'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'FECHA_ENTRADA'
                            },
                            {
                                data: 'FECHA_SALIDA'
                            },
                            {
                                data: 'STATUS'
                            }, ],
                            buttons: [
                                'print',
                                'copyHtml5',
                                'excelHtml5',
                                'csvHtml5',
                                'pdfHtml5',
                            ],
                            order: [
                                [0, 'asc']
                            ],
                            language:
                            {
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
                                aria:
                                {
                                    sortAscending: ": activer pour trier la colonne par ordre croissant",
                                    sortDescending: ": activer pour trier la colonne par ordre décroissant"
                                }
                            },
                            footerCallback: function(row, data, start, end, display)
                            {
                                var column = 0;
                                var api = this.api(),
                                    data;
                                // Remove the formatting to get integer data for summation
                                var intVal = function(i)
                                {
                                    return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                                };
                                // Total over all pages
                                var total = api.column(column).data().reduce(function(a, b)
                                {
                                    return intVal(a) + intVal(b);
                                }, 0);
                                // Total over this page
                                var pageTotal = api.column(column,
                                {
                                    page: 'current'
                                }).data().reduce(function(a, b)
                                {
                                    return intVal(a) + intVal(b);
                                }, 0);
                                // Update footer
                                $(api.column(column).footer()).html(
                                    '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de registros)',
                                );
                            },
                        });
                        $('#export_print').on('click', function(e)
                        {
                            e.preventDefault();
                            th.table.button(0).trigger();
                        });
                        $('#export_copy').on('click', function(e)
                        {
                            e.preventDefault();
                            th.table.button(1).trigger();
                        });
                        $('#export_excel2').on('click', function(e)
                        {
                            e.preventDefault();
                            th.tableV.button(2).trigger();
                        });
                        $('#export_csv').on('click', function(e)
                        {
                            e.preventDefault();
                            this.table.button(3).trigger();
                        });
                        $('#export_pdf').on('click', function(e)
                        {
                            e.preventDefault();
                            th.table.button(4).trigger();
                        });
                    })
                    .catch(function(error)
                    {
                        console.log(error);
                    })
                $('[data-toggle="tooltip"]').tooltip();
                this.tableV.destroy();
                $("#modal-ver-visitas-label").html("Ver visitas");
                $("#modal-ver-visitas").modal("show");
            }
            KTApp.unblockPage();
        },
    },
});