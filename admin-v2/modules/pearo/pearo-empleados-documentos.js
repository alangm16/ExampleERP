axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_empleado:null,
        empresa: "",
        id_empresa: "",
        dropzone_archivo: "",
        archivo_a_editar: {},
        opcion_guardado: "",
        documento: "",
        documentos: [],
    },
    mounted: async function(){
       th=this;
       if(id_empleado){
        this.id_empleado=id_empleado;
        this.obtenerEmpresa();
        this.obtener_documentos();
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

       $("#datatable-documentos").on("click", ".editar-documento", async function() {
            let documento = $(this)[0];
            let id = $(documento).attr("key");
            th.show_modal_nuevo_archivo("editar",id);
        });
       $("#datatable-documentos").on("click", ".remover-documento", async function() {
            let documento = $(this)[0];
            let id = $(documento).attr("key");
            th.eliminar_documento(id);
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        obtenerEmpresa: function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_documentos: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get(GLOBAL_APISERVER + "/private/pearo/empleados/documentos/?id_empleado=" + id_empleado)
                .then(response => {
                    if(response.data.response === "error") { 
                        KTApp.unblockPage();
                        return toastr.error(response.data.message);
                    } 
                    let documentos = response.data.data;
                    console.log(documentos);
                    this.documentos = documentos;
                    this.crear_tabla(documentos);
                    KTApp.unblockPage();
                }).catch (error => {
                    console.log(error);
                    KTApp.unblockPage();
                }) 
        },
        crear_tabla: function (documentos) {
            this.table = $('#datatable-documentos').DataTable({
                responsive: true,
                data: documentos,
                columns: 
                [
                    {data: 'ID'},
                    {data: 'NOMBRE',
                    render: function(data, type, full, meta){
                        return `<div><a key="${full.ID}" class="text-primary editar-documento" data-toggle="tooltip" data-placement="top">${data}</a></div>`;
                    }
                    },
                    {data: 'ARCHIVO', render: function (data, type, row) {
                        if(data) return `
                            <a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank"> Ver/descargar archivo </a>
                        `;
                        return 'No hay archivo';
                    }},
                    {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                        return `<a  key="${data}" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 remover-documento" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar documento">
                            <i class="fas fa-trash text-dark-50"></i> Eliminar documento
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
                pageLength: 100,
                "lengthChange": false,
                dom: 'lrtip'
            });
            $('#datatable-documentos').on( 'draw.dt', function () {
                    });
            $('#searchOuter').keyup(function(){
                th.table.search($(this).val()).draw();
            });
                    KTApp.unblockPage();
        },
        obtener_documento: async function(_id) {
            try {
                let response = await axios.get(GLOBAL_APISERVER + "/private/pearo/empleado/documento_de_empleado/?id_documento=" + _id)
                let documento = response.data.data[0];
                this.archivo_a_editar = documento;
                this.documento = this.archivo_a_editar.NOMBRE;
            } catch (error) {
                console.log(error);
            }
        },
        show_modal_nuevo_archivo:function(_op, _id) {
            if (_op == "insertar") {
                this.archivo_a_editar = {};
                $("#modal-nuevo-archivo-label").text("Agregar documento");
                $("#modal-nuevo-archivo-boton").text("Guardar");
                this.archivo_a_editar.ID_EMPLEADO = this.id_empleado;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-archivo-label").text("Editar documento");
                $("#modal-nuevo-archivo-boton").text("Actualizar");
                this.obtener_documento(_id);
            }
            this.dropzone_archivo.removeAllFiles(true);
            this.opcion_guardado = _op;
            $("#modal-nuevo-archivo").modal("show");
        },
        guardar_archivo: function() {
            let th = this;
            this.archivo_a_editar.NOMBRE = this.documento;
            if (th.dropzone_archivo.files && th.dropzone_archivo.files.length > 0 && !this.archivo_a_editar.ARCHIVO) {
                console.log('hay archivo');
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
                let response = await axios.post(`${GLOBAL_APISERVER}/private/pearo/empleado/documento/`, this.archivo_a_editar);
                if (response.data.response == "success") {
                    $("#modal-nuevo-archivo").modal("hide");
                    Swal.fire("¡Excelente!", "Documento agregado", "success");
                }
                else{
                    toastr.error(response.data.message);
                }
                location.reload();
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
                let response = await axios.put(`${GLOBAL_APISERVER}/private/pearo/empleado/update_documento/`, this.archivo_a_editar)
                if(response.data.response === "success"){
                    $("#modal-nuevo-archivo").modal("hide");
                    Swal.fire("¡Excelente!", "Documento actualizado", "success");
                }
                else {
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
                location.reload();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);
            }
        },
        eliminar_documento: async function(id) {
            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar este documento?',
                    text: "El documento ya no se verá en el sitio",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                });
                if (result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + "/private/pearo/documento/empleado/?id_documento=" + id);
                    if(response.data.response === "success"){
                        Swal.fire("¡Excelente!", "Archivo eliminado", "success");
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                    location.reload();
                }
            } catch (error) {
                console.log(error);
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }

    },
});