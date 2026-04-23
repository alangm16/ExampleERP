axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proyecto_inversionista: { NOMBRE_PROYECTO: '', NOMBRE_INVERSIONISTA: '' },
        archivos: [],
        table: "",
        archivo_a_editar: {},
        opcion_guardado: "",
        dropzone_archivo: "",
        file_name: ""
    },
    mounted: async function() {
        let th = this;

        if(id) {
            this.proyecto_inversionista.ID = id;
            await this.obtener_proyecto_inversionista();
            await this.obtener_archivos();
            await this.crear_tabla();
        }

        this.dropzone_archivo = new Dropzone('#dropzone_archivo',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            success : function(file, response) { 
                if(response.response === "ok") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                    th.archivo_a_editar.ARCHIVO = response.filename;
                    if (th.opcion_guardado == "insertar") {
                        th.insertar_archivo();
                    }
                    else if (th.opcion_guardado == "editar") {
                        th.editar_archivo();
                    }
                }else{
                    toastr.error('No se pudo subir el archivo');
                    th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));
                }
            }
        });

        $("#datatable-archivos").on("click", ".editar-archivo", async function() {
            let archivo = $(this)[0];
            let id = $(archivo).attr("key");
            th.show_modal_nuevo_archivo("editar",id);
        });

        $("#datatable-archivos").on("click", ".remover-archivo", async function() {
            let archivo = $(this)[0];
            let id = $(archivo).attr("key");
            th.eliminar_archivo(id);
        });

        $('#export_print').on('click', function (e) {
            e.preventDefault();
            th.table.button(0).trigger();
        });

        $('#export_copy').on('click', function (e) {
            e.preventDefault();
            th.table.button(1).trigger();
        });

        $('#export_excel').on('click', function (e) {
            e.preventDefault();
            th.table.button(2).trigger();
        });

        $('#export_csv').on('click', function (e) {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', function (e) {
            e.preventDefault();
            th.table.button(4).trigger();
        });

        $('#datatable-archivos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        obtener_proyecto_inversionista: async function() {
            try {
                let params = {
                    proyecto_inversionista: this.proyecto_inversionista.ID
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto_inversionista/`, { params });
                if(response.data.response === "success") {
                    let proyecto_inversionista = {};
                    ['ID', 'NOMBRE_PROYECTO', 'NOMBRE_INVERSIONISTA'].forEach(prop => proyecto_inversionista[prop] = response.data.data[prop]);
                    this.proyecto_inversionista = {...proyecto_inversionista};
                };
            } catch (error) {
                console.log(error);
            }
        },
        obtener_archivos: async function() {
            try {
                let params = {
                    proyecto_inversionista: this.proyecto_inversionista.ID
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/archivos/`, { params });
                let { data: archivos = [] } = response.data;
                this.archivos =  archivos;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-archivos').DataTable({
                responsive: true,
                data: this.archivos,
                columns: 
                [
                    {data: 'FECHA_CREACION', render: function (data, type, row) {
                        return moment(data, "YYYY-MM-DD HH:mm:ss").format("DD-MM-YYYY HH:mm:ss");
                    }},
                    {data: 'TITULO'},
                    {data: 'DESCRIPCION'},
                    {data: 'ARCHIVO', render: function (data, type, row) {
                        if(data) return `
                            <a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank"> Ver/descargar archivo </a>
                        `;
                        return 'No hay archivo';
                    }},
                    {data: 'ID'}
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
                    infoEmpty: "No se encontraron archivos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [{
                    targets: -1,
                    orderable: false,
                    render: function (data, type, full, meta) {
                        return `
                                <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-archivo" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar archivo">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon remover-archivo" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Remover archivo">
                                    <i class="fas fa-trash"></i>
                                </a>
                                    `;
                    },
                }],
            });
        },
        actualizar_tabla: async function () {
            await this.obtener_archivos();
            await this.table.clear();
            await this.table.rows.add(this.archivos);
            await this.table.draw();
        },
        obtener_archivo: async function(_id) {
            try {
                let params = {
                    proyecto_inversionista: this.proyecto_inversionista.ID,
                    archivo: _id
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/archivo/`, { params })
                let { ID, TITULO, DESCRIPCION, ARCHIVO } = response.data.data;
                this.archivo_a_editar = { ID, TITULO, DESCRIPCION, ARCHIVO };
            } catch (error) {
                console.log(error);
            }
        },
        show_modal_nuevo_archivo:function(_op, _id) {
            if (_op == "insertar") {
                this.archivo_a_editar = {};
                $("#modal-nuevo-archivo-label").text("Agregar archivo");
                $("#modal-nuevo-archivo-boton").text("Guardar");
                this.archivo_a_editar.ID_PROYECTO_INVERSIONISTA = this.proyecto_inversionista.ID;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-archivo-label").text("Editar archivo");
                $("#modal-nuevo-archivo-boton").text("Actualizar");
                this.obtener_archivo(_id);
            }
            this.dropzone_archivo.removeAllFiles(true);
            this.opcion_guardado = _op;
            $("#modal-nuevo-archivo").modal("show");
        },
        guardar_archivo: function() {
            let th = this;
            if (th.dropzone_archivo.files && th.dropzone_archivo.files.length > 0 && !this.archivo_a_editar.ARCHIVO) {
                console.log('hay archuvo');
                th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));    
            }
            else if(this.opcion_guardado === 'insertar') this.insertar_archivo();
            else if(this.opcion_guardado === 'editar') this.editar_archivo();
        },
        insertar_archivo: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let response = await axios.post(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/archivo/`, this.archivo_a_editar);
                if (response.data.response == "success") {
                    $("#modal-nuevo-archivo").modal("hide");
                    Swal.fire("¡Excelente!", "Archivo agregado", "success");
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
        editar_archivo: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/archivo/`, this.archivo_a_editar)
                if(response.data.response === "success"){
                    $("#modal-nuevo-archivo").modal("hide");
                    Swal.fire("¡Excelente!", "Archivo actualizado", "success");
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
        eliminar_archivo: async function(id) {
            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar este archivo?',
                    text: "El archivo ya no se verá en el sitio",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                });
                if (result.isConfirmed) {
                    let params = {
                        proyecto_inversionista: this.proyecto_inversionista.ID,
                        archivo: id
                    }
                    let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/archivar/archivo/`, null, { params });
                    if(response.data.response === "success"){
                        Swal.fire("¡Excelente!", "Archivo eliminado", "success");
                        this.actualizar_tabla();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }
            } catch (error) {
                console.log(error);
            }
        }
    },
});