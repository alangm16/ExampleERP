axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({

    el: '#vue-content',
    data: {
        table: "",
    },

    mounted: async function() {
        let th = this
            /*let imagen_noticia = new KTImageInput('imagen');
            imagen_noticia.on('change', function(imageInput) {
                $("#imagen").css({ 'background-image': '' });
                $("#image-wrapper").css("background-position", `center`);
            });*/
        this.obtener_noticias();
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
        $('#datatable-noticias').on('draw.dt', function() {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $("#datatable-noticias").on("click", ".eliminar", async function() {
            let noticia = $(this)[0];
            let id = $(noticia).attr("key");
            th.eliminarNoticia(id);
        });

    },
    methods: {


        obtener_noticias: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            //console.log(GLOBAL_APISERVER + '/private/crowfounding/noticias/');
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/noticias/')
                .then(response => {
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-noticias').DataTable({
                        responsive: true,
                        data: productos,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 4 },
                            { responsivePriority: 10002, targets: 4 },
                            { responsivePriority: 10003, targets: 4 },
                        ],
                        columns: [{
                                data: 'IMAGEN',
                                width: "50%",
                                render: function(data) {
                                    if (!data) {
                                        return '<div class="symbol symbol-150 flex-shrink-0"><img src="./assets/media/clever/no-image.png" alt="Sin imágen" style="max-width: 250px"></div>';
                                    } else {
                                        return `<div class="symbol"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen" style="max-width: 250px"></div>`;
                                    }
                                }
                            },
                            {
                                data: 'TITULO',
                                width: "50%",
                                className: "dt-left",
                                render: function(data) {
                                    if (data.length > 35) {
                                        return data.substring(0, 35);
                                    } else {
                                        return data;
                                    }
                                }
                            },
                            { data: 'DESCRIPCION', width: "30%", className: "dt-left" },
                            { data: 'FECHA_CREACION', width: "30%", className: "dt-left" },
                            {
                                data: 'ID',
                                className: "dt-center",
                                render: function(data, type, full, meta) {
                                    return `
                                <a href="./?view=crowfounding-editar-noticia&menu=crowfounding-editar-noticias&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar noticia">
                                    <i class="flaticon2-pen text-primary"></i>
                                </a>
                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 eliminar" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar noticia">
                                    <i class="flaticon-delete-1"></i>
                                </a>

                                `;
                                }
                            },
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
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty: "No se encontraron productos",
                            infoFiltered: "(Se encontraron _TOTAL_ registros)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria: {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    });
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        actualizar_tabla: async function() {
            this.table.destroy();
            this.obtener_noticias();
        },
        cambiar_tab_paginacion: async function() {
            $("#datatable-noticias_previous").trigger("click");
        },



        eliminarNoticia: async function(id) {

            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar esta noticia?',
                    text: "La noticia ya no se verá en el sitio",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                });
                if (result.isConfirmed) {
                    let params = {
                        noticia: id
                    }
                    let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/noticia/archivado/`, null, { params });
                    if (response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Noticia eliminada", "success");
                        this.actualizar_tabla();
                    } else {
                        toastr.error(response.data.message);
                    }
                }
            } catch (error) {
                console.log(error);
            }
        },

    },
});