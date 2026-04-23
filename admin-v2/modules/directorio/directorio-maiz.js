axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted:function() {
        this.obtener_proyectos();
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
        $('#datatable-proyectos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        let th= this;
        $("#datatable-proyectos").on("click", ".eliminar-archivo", function() {
            //let self_input = $(this);
            let archivo = $(this)[0];
            let id_archivo = $(archivo).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El archivo ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_archivo(id_archivo);
                }
            });
        });
    },
    methods: {
        obtener_proyectos: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/directorio-maiz/proyectos/')
                .then(response => {
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: productos,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 6 },
                        ],
                        columns: [
                            {data: 'IMAGEN_PRINCIPAL', width:"50%", render: function(data) {
                                if(!data){
                                    return '<div class="symbol symbol-150 flex-shrink-0"><img src="./assets/media/clever/no-image.png" alt="Sin imágen" style="max-width: 250px"></div>';
                                }
                                else{
                                    return `<div class="symbol"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen" style="max-width: 250px"></div>`;
                                }
                            }},
                            {data: 'NOMBRE_PROYECTO',  width:"50%", className:"dt-left", render: function(data) {
                                if(data.length > 35){
                                    return data.substring(0,35);
                                }
                                else{
                                    return data;
                                }
                            }},
                            {data: 'PERMALINK',  width:"30%", className:"dt-left"},
                            {data: 'FECHA_CREACION', render: function(data) {
                                return moment(data, "YYYY-MM-DD HH:mm:ss").format("DD-MM-YYYY HH:mm:ss");
                            }},
                             {data: 'ACTIVO', className: "dt-left"},
                            {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return `
                                <a href="./?view=directorio-maiz-editar-proyecto&menu=directorio-maiz-proyectos&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar proyecto">
                                    <i class="flaticon2-pen text-primary"></i>
                                </a>
                                <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-archivo" 
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar archivo">
                                <i class="fas fa-trash"></i>
                                </a>
                                `;
                            }},
                            {data: 'ID'},
                            {data: 'DESCRIPCION_PROYECTO'},
                            {data: 'PRODUCTOS_SERVICIOS'},
                            {data: 'DIRECCION_COMPLETA'},
                            {data: 'TELEFONO'},
                            {data: 'EMAIL'},
                            {data: 'FACEBOOK'},
                            {data: 'INSTAGRAM'},
                            {data: 'HORARIOS'},
                            {data: 'TIPO_MAIZ', render: function(data) {
                                return Number(data) ? 'Activo' : 'Inactivo';
                            }},
                            {data: 'ENTREGAS_DOMICILIO', render: function(data) {
                                return Number(data) ? 'Activo' : 'Inactivo';
                            }},
                            {data: 'ENVIOS', render: function(data) {
                               return Number(data) ? 'Activo' : 'Inactivo';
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
                            infoEmpty:      "No se encontraron productos",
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
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_productos();
        },
        eliminar_archivo: async function(id) {
            
            let th = this;
            let put_data = {
                ID: id,
                ARCHIVADO: 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/directorio-maiz/proyecto/eliminar/', put_data
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Archivo eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                    }
            }) 
            .catch(function(error){
                console.log(error);
            });
        }, 


        cambiar_tab_paginacion: function () {
            $("#datatable-proyectos_previous").trigger( "click" );
        }
    },
});