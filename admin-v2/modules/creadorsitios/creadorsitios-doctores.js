axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        table: "",
    },
    mounted:function() {
        let th = this;

        $("#clevercloud-loanding").hide();

        this.obtener_doctores();

        $('#export_print').on('click', function(e) {
            e.preventDefault();
            th.table.button(0).trigger();
        });

        $('#export_copy').on('click', function(e) {
            e.preventDefault();
            th.table.button(1).trigger();
        });

        $('#export_excel').on('click', function(e) {
            e.preventDefault();
            th.table.button(2).trigger();
        });

        $('#export_csv').on('click', function(e) {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', function(e) {
            e.preventDefault();
            th.table.button(4).trigger();
        });

        $("#datatable-doctores").on("click", ".eliminar-doctor", function() {
            let id = $(this).attr("key");
            Swal.fire({
                title: '¿Está seguro de eliminar este doctor?',
                text: "El sitio del doctor ya no será visible",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_doctor(id);
                }
              });
        });
        $('#datatable-doctores').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtener_doctores: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/creadorsitios/doctores/')
                .then(response => { 
                    let { data: doctores = [] }  = response.data;
                    this.crear_tabla(doctores);
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        crear_tabla: function (doctores = []) {
            this.table = $('#datatable-doctores').DataTable({
                responsive: true,
                data: doctores,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 9 },
                    { responsivePriority: 3, targets: 1 },
                    { responsivePriority: 4, targets: 2 },
                    { responsivePriority: 5, targets: 3 },
                    { responsivePriority: 6, targets: 4 },
                    { responsivePriority: 7, targets: 5 },
                    { responsivePriority: 8, targets: 6 },
                    { responsivePriority: 9, targets: 7 },
                    { responsivePriority: 10, targets: 8 }
                ],
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'EMAIL'},
                    {data: 'ESPECIALIDAD'},
                    {data: 'CEDULA_PROFESIONAL'},
                    {data: 'ENFERMEDADES_TRATADAS'},
                    {data: 'COSTO_CONSULTA', className:"dt-center", render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'UBICACION_CONSULTORIO'},
                    {data: 'NUMERO_CONSULTORIO'},
                    {data: 'TELEFONO'},
                    {data: 'ID', width: '10%', render: function(data, type, row, meta) { 
                        return `
                        <a href="./?view=creadorsitios-doctor&menu=creadorsitios-doctor&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar doctor">
                                    <i class="fas fa-edit"></i>
                        </a>
                        <a class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2 eliminar-doctor" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar doctor">
                            <i class="fas fa-trash"></i>
                        </a>
                        `;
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
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                }
            });
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_doctores();
        },
        eliminar_doctor: function(id) {
            axios
                .delete(GLOBAL_APISERVER + '/private/creadorsitios/doctor/?doctor=' + id)
                .then(response => { 
                    if(response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Doctor Eliminado", "success");
                        this.actualizar_tabla();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
    },
});