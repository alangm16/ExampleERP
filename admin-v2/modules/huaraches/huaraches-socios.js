axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        table: "",
        opcion_guardado: "", 
        socio_a_editar: {}
    },
    mounted: async function() {
        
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
        
        $('#datatable-socios').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 1, rightAlign: false });

        await this.obtener_socios();
        await this.crear_tabla();
    },
    methods: {
        obtener_socios: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/socios/');
                let { data: socios = [] }  = response.data;
                this.socios = socios;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-socios').DataTable({
                responsive: true,
                data: this.socios,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 4 },
                    { responsivePriority: 3, targets: 1 },
                    { responsivePriority: 4, targets: 2 },
                    { responsivePriority: 5, targets: 3 },
                ],
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'TELEFONO'},
                    {data: 'PORCENTAJE'},
                    {data: 'DIRECCION'},
                    {data: 'ID', width: '10%', render: function(data, type, row, meta) { 
                        return `
                        <a onClick="app.show_modal_nuevo_socio('editar', ${data})" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar socio">
                                    <i class="fas fa-edit"></i>
                        </a>
                        <a onClick="app.eliminar_socio(${data})" class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar doctor">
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
        show_modal_nuevo_socio: function(_op, _id){
            if (_op == "insertar") {
                this.socio_a_editar = {};
                $("#modal-nuevo-socio-label").html("Agregar socio");
                $("#btn-modal-nuevo-socio").text("Agregar");
            }
            else if (_op == "editar") {
                $("#modal-nuevo-socio-label").html("Editar socio");
                $("#btn-modal-nuevo-socio").text("Actualizar");
                this.obtener_socio(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-socio").modal("show");
        },
        obtener_socio: async function(_id) {
            try {
                let response = await axios.get( GLOBAL_APISERVER + '/private/huaraches/socio/?socio='+_id )
                if (response.data.response === "success") {
                    let { ID, NOMBRE, TELEFONO, DIRECCION, PORCENTAJE } = response.data.data;
                    this.socio_a_editar = { ID, NOMBRE, TELEFONO, DIRECCION, PORCENTAJE };
                }
            } catch (error) {
                console.log(error);
            }
        },
        guardar_socio: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_socio();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_socio();
            }
        },
        insertar_socio: async function(opcion) {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let post_data = {
                    NOMBRE: this.socio_a_editar.NOMBRE,
                    TELEFONO: this.socio_a_editar.TELEFONO,
                    DIRECCION: this.socio_a_editar.DIRECCION,
                    PORCENTAJE: this.socio_a_editar.PORCENTAJE,
                }
                let response = await axios.post(GLOBAL_APISERVER + '/private/huaraches/socio/', post_data);
                if (response.data.response == "success") {
                    $("#modal-nuevo-socio").modal("hide");
                    Swal.fire("¡Excelente!", "Datos de socio guardados", "success");
                    this.actualizar_tabla();
                }
                else{
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);
            }
        },
        editar_socio: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let post_data = {
                    ID: this.socio_a_editar.ID,
                    NOMBRE: this.socio_a_editar.NOMBRE,
                    TELEFONO: this.socio_a_editar.TELEFONO,
                    DIRECCION: this.socio_a_editar.DIRECCION,
                    PORCENTAJE: this.socio_a_editar.PORCENTAJE,
                }
                let response = await axios.put(GLOBAL_APISERVER + '/private/huaraches/socio/', post_data);
                if(response.data.response === "success"){
                    $("#modal-nuevo-socio").modal("hide");
                    Swal.fire("¡Excelente!", "Datos de socio actualizados", "success");
                    this.actualizar_tabla();
                }
                else {
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);   
            }
        },
        eliminar_socio: async function(id) {
            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar este socio?',
                    text: "Ya no podrás ver los datos de este socio",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                  });
                if (result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/huaraches/socio/?socio=' + id);
                    if(response.data.response === "success"){
                        Swal.fire("¡Excelente!", "Socio eliminado", "success");
                        this.actualizar_tabla();
                    }
                    else {
                        toastr.error(response.data.message);
                    }    
                } 
            } catch (error) {
                console.log(error);
            }
        },
        actualizar_tabla: async function() {
            await this.table.clear();
            await this.obtener_socios();
            this.table.rows.add(this.socios);
            this.table.draw();
        },
    },
});