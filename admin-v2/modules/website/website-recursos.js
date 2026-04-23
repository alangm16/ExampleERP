axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        recursoEditar: {},
        instancias: null,

        file:null,
        newFile:false,
        fileUpdate: "",
        dropzone_archivo: "",
        archivo: null,        
        button_quitar_archivo: "",
        textarea_errores_carga_archivos: "",
        table:"",
        nombre: "",
        nombreArchivo: "",
        notaArchivo: null,
        infoCotizacionProyecto: {},
        costo_total: 0,

    },
    mounted:function(){

        let th = this;
        this.getDocumentsList();
        this.obtenerDocumento();
        
        $("#datatable-recursos").on("click", ".editar-documento", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.opercionUDV("editar",id);
        });
        $("#datatable-recursos").on("click", ".eliminar-documento", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.opercionUDV("eliminar",id);
        });
        $("#datatable-recursos").on("click", ".ver-documento", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            let file = th.getFileNameByID(id)[0].ARCHIVO;
            let link = GLOBAL_PUBLIC_REPO+"/"+file;
            window.open(link, '_blank');
            th.opercionUDV("ver",id);
        });
        $("#buttonVerAhora").click( function() {
            window.open(fileUpdate, '_blank');
            th.opercionUDV("ver",id);
        });
        $("#botonCambiarArchivo").click( function() {
            th.newFile = true;
            $("#dropzone-area").css("height","100%");
            $("#dropzone-area").modal("show");
        });
        $("#closeModal").click( function() {
            location.reload();
        });

    },
    methods: {
        getDocumentsList:function() {
            
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/website/recursos/')
                .then(response => { 
                    this.instancias = response.data.data;
                    this.table = $('#datatable-recursos').DataTable({
                        responsive: true,
                        data: this.instancias,
                        columns: [
                            {data: 'NOMBRE_DOCUMENTO', width: "20%"},
                            {data: 'ARCHIVO', width: "10%" },
                            {data: 'COMENTARIOS', width: "20%"},
                            {data: 'FECHA', width: "25%"},
                            {data: 'ID', width: "25%"},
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
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) {
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-documento" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar documento">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-documento" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar documento">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <a class="btn btn-link-dark btn-hover-link-dark btn-sm btn-icon mr-2 ver-documento" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver documento">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            `;
                                },
                            }
                        ],
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        getFileNameByID: function (id) {
            return this.instancias.filter(
                function(data){ return data.ID == id }
            );
        },
        obtenerDocumento: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/website/recurso/?ID='+_id
                )
            .then(response => {
                let { ID, NOMBRE_DOCUMENTO, COMENTARIOS} = response.data.data;
                this.recursoEditar = { ID, NOMBRE_DOCUMENTO, COMENTARIOS};
                console.log(this.recursoEditar);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        opercionUDV:function(_op, _id){
            let cons = this;
            this.recursoEditar.ID = _id;
            if (_op == "editar") {
                $("#modal-nuevo-recurso-label").html("Editar recurso");
                this.obtenerDocumento(_id);
                fileUpdate = GLOBAL_PUBLIC_REPO +"/"+ this.getFileNameByID(_id)[0].ARCHIVO;
                this.dropzone_archivo = null;
                this.dropzone_archivo = new Dropzone('#kt_dropzone_2', {
                    url: GLOBAL_APISERVER + '/public/repository/upload/', 
                    paramName: "myFile", 
                    maxFiles: 1,
                    addRemoveLinks: true,
                    headers: {
                        'token': GLOBAL_TOKEN
                          },
                    acceptedFiles: "application/pdf,.txt",
                    success: function(file, response) {
                        if (response.response === "ok") {
                            cons.file=file;
                            cons.archivo = response.filename; 
                        } else {
                            cons.archivo = null;
                            toastr.error(response.message);
                        }
                    }
                });
                $("#modal-nuevo-recurso").modal("show");
            }
            if (_op == "eliminar") {

                Swal.fire({
                    title: '¿Seguro que deseas eliminar este archivo?',
                    text: '¡Esta acción no se puede deshacer!',
                    icon: 'warning',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: 'Sí',
                    cancelButtonText: 'Cancelar',
                    customClass: {
                      actions: 'my-actions',
                      cancelButton: 'order-2 right-gap',
                      confirmButton: 'order-1',
                    }
                  }).then((result) => {
                    if (result.isConfirmed) 
                    {
                        this.eliminarDocumento();
                    } 
                    else 
                    {
                        Swal.fire({
                            title: "¡Eliminación cancelada!",
                            text: "No se ha realizado ningún cambio.",
                            icon: "info",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        });
                    }
                  });
            }
        },
        eliminarDocumento: async function() {
            values  =   {  "ID" : this.recursoEditar.ID,
                            "ARCHIVADO":"1"
                        };
            await axios.put(GLOBAL_APISERVER + '/private/website/delete_recurso/', values
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Instancia eliminada", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        guardarCambios: async function()
        {
            if(!this.recursoEditar.NOMBRE_DOCUMENTO || this.recursoEditar.NOMBRE_DOCUMENTO=="") return toastr.error("Se debe ingresar un nombre para el documento");
            if(this.newFile) 
                if(!this.archivo || this.archivo=="") 
                    return toastr.error("No has cargado un documento");
            if(this.newFile)
            {
                values  =   {   
                                "ID" : this.recursoEditar.ID,
                                "ARCHIVO" : this.archivo, 
                                "NOMBRE_DOCUMENTO" : this.recursoEditar.NOMBRE_DOCUMENTO,
                                "COMENTARIOS" : this.recursoEditar.COMENTARIOS
                            };
                await axios.put(GLOBAL_APISERVER + '/private/website/recurso/', values
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "¡Este recurso se ha actualizado!", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
            }
            else
            {
                values  =   {   
                    "ID" : this.recursoEditar.ID,
                    "NOMBRE_DOCUMENTO" : this.recursoEditar.NOMBRE_DOCUMENTO,
                    "COMENTARIOS" : this.recursoEditar.COMENTARIOS
                };

                await axios.put(GLOBAL_APISERVER + '/private/website/recurso_sin_archivo/', values
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "¡Este recurso se ha actualizado!", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
            }
        }
    },
});
