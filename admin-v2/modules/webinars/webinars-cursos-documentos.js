axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoCurso: true,
        button_quitar_imagen: false,
        imagen: null,
        id_fecha: null,
        numero_iconos: 3,
        curso: { nombre: "" },
        iconos: [],
        icono_a_editar: {},
        opcion_guardado: "",
        dropzone_archivo: "",
        documento: null,
        nombre: "",
        id: "",
        fechas: "",
        hora: "",
        table: '',
        brochure_pdf: null,
        descripcion: "",
        link: "",
        id_recurso: "",
        archivo: null,
        subjectEmail: "",
    },
    mounted: function() { // init
        let th = this;
        // Valida si hay un Id
        if (id_fecha) {
            this.id_fecha = id_fecha;
            this.vistaNuevoCurso = false;
            this.obtener_recursos();
            this.obtener_nombre();
            $("#datatable-recursos").on("click", ".nuevo-documento", function() {
                let self_input = $(this);
                let lote = $(this)[0];
                let id_recurso = $(lote).attr("key");
                th.id_recurso = id_recurso;
                //console.log(id_recurso);
                th.show_modal_nuevo_documento('editar', id_recurso);
            });
            $("#datatable-recursos").on("click", ".eliminar-documento", function(){
                let lote = $(this)[0];
                let id_recurso = $(lote).attr("key");
                Swal.fire({
                    title: "¿Estás seguro de eliminar el recurso?",
                    text: "El recurso ya no estará disponible",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sí, deseo eliminarlo",
                    confirmButtonColor: "2B78C0",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.eliminar_recurso(id_recurso);
                        //console.log(id_recurso);
                    }
                });
            });
        }
        // Validar archivo y subirlo a repositorio
        this.dropzone_archivo = new Dropzone('#archivo', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            success: function(file, response) {
                if (response.response === "ok") {
                    th.archivo = response.filename;
                } else {
                    toastr.error(response.message);
                }
            }
        });
    },
    methods: {
        obtener_nombre: function() {
            axios.get(GLOBAL_APISERVER + '/private/webinars/nombre/?id=' + this.id_fecha).then(response => {
                    val_nombre = response.data.data.NOMBRE;
                    val_hora = response.data.data.HORA_INICIO;
                    this.hora = val_hora.substr(0, 5);
                    this.curso.nombre = val_nombre;
                    this.fechas = response.data.data.FECHA_INICIO;
                    this.fechas = this.fechas.substr(0, 10).split('-').reverse().join('/');
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        obtener_recursos: function() {
            axios.get(GLOBAL_APISERVER + '/private/webinars/curso/recursos/?id=' + this.id_fecha).then(response => {
                    console.log(response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let recursos = response.data.data;
                    this.recursos = recursos;
                    this.crear_tabla(recursos);
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        obtener_recurso: function() {
            axios.get(GLOBAL_APISERVER + '/private/webinars/curso/recurso/?id=' + this.id_recurso).then(response => {
                    //console.log(response);
                    this.nombre = response.data.data.NOMBRE;
                    this.descripcion = response.data.data.DESCRIPCION;
                    this.archivo = response.data.data.ARCHIVO;
                    this.link = response.data.data.LINK;
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        crear_tabla: function(recursos) {
            let th = this;
            this.table = $('#datatable-recursos').DataTable({
                dom: ' <"d-flex justify-content-between"fl>rt<"d-flex justify-content-between"ip>',
                responsive: true,
                data: recursos,
                columns: [
                    { data: 'NOMBRE' },
                    { data: 'DESCRIPCION' },
                    { data: 'LINK' },
                    { data: 'ID' }
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [
                    [3, "DESC"]
                ],
                language: {

                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron recursos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron recursos",
                    emptyTable: "No se encontraron recursos",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [{
                    targets: 3,
                    orderable: false,
                    render: function(data, type, full, meta) {
                        return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 nuevo-documento" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar recurso">
                        <i class="fas fa-edit"></i>
                        </a>
                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-documento" 
                        key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar recurso">
                        <i class="fas fa-trash"></i>
                        </a>`;
                    },
                }]
            });
        },
        show_modal_nuevo_documento: function(_op, _id) {
            if (_op == "insertar") {
                this.icono_a_editar = {};
                $("#modal-nuevo-documento-label").html("Agregar recurso");
            } else if (_op == "editar") {
                $("#modal-nuevo-documento-label").html("Editar recurso");
                this.obtener_recurso();
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-documento").modal("show");
        },
        guardar_recurso: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_recurso();
            } else if (this.opcion_guardado == "editar") {
                this.editar_recurso();
            }
            this.notificacionDocumento();
            this.sendEmailToUsers();
        },
        limpiar_campos: function() {
            this.nombre = "";
            this.descripcion = "";
            this.link = "";
            this.archivo = null;
        },
        editar_recurso: function() {
            let put_data = {
                    ID: this.id_recurso,
                    NOMBRE: this.nombre,
                    DESCRIPCION: this.descripcion,
                    ARCHIVO: this.archivo,
                    LINK: this.link
                }
                //console.log(put_data);
            axios.put(GLOBAL_APISERVER + '/private/webinars/recurso/', put_data).then(function(response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Recurso actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            } else {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        insertar_recurso: function() {
            let post_data = {
                    ID_FECHA: this.id_fecha,
                    NOMBRE: this.nombre,
                    DESCRIPCION: this.descripcion,
                    ARCHIVO: this.archivo,
                    LINK: this.link
                }
                //console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/webinars/recurso/', post_data).then(function(response) {
                    console.log(response)
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Recurso insertado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            } else {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        async notificacionDocumento() {
            let operacion;
            if (this.opcion_guardado == "insertar") {
                operacion = "subido";
            } else if (this.opcion_guardado == "editar") {
                operacion = "modificado";
            }
            const post_data = {
                webinar: this.id_fecha,
                texto: `Se ha ${operacion} el documento "${this.nombre}" dentro del webinar.`
            };
            const respnotif = await axios.post(
                `${GLOBAL_APISERVER}/private/webinars/notificaciones`,
                post_data);
        },
        async sendEmailToUsers() {
            let id = this.id_fecha;
            let arrayEmail = [];
            //obtiene los emails de todos los usarios dentro del webinar
            await axios.get(GLOBAL_APISERVER + '/private/webinars/notificaciones/emails_usuarios/?id=' + id)
                .then(response => {
                    for (var i = 0; i < response.data.data.length; i++) {
                        arrayEmail.push(response.data.data[i].EMAIL);
                    }
                    this.emailsUsuarios = arrayEmail;
                })
                .catch(function(error) {
                    console.log(error);
                });
            //obtiene el nombre del webinar
            await axios
                .get(
                    GLOBAL_APISERVER + '/private/webinars/nombre/?id=' + this.id_fecha
                )
                .then(response => {
                    this.nameWebinar = response.data.data.NOMBRE;
                })
                .catch(function(error) {
                    console.log(error);
                });
            //decidir si el contexto del mensaje
            let operacion;
            if (this.opcion_guardado == "insertar") {
                operacion = "subido";
            } else if (this.opcion_guardado == "editar") {
                operacion = "modificado";
            }
            //decidir el encabezado
            /* let encabezado;
            if (this.opcion_guardado == "insertar") {
                encabezado = "subido";
            } else if (this.opcion_guardado == "editar") {
                encabezado = "modificado";
            } */
            this.subjectEmail = `Se ha ${operacion} un archivo de un webinar que cursas`
            this.mensaje = `Se ha ${operacion} el documento "${this.nombre}".`
            await axios.post(GLOBAL_APISERVER + '/public/website/email_notificacion/ffl/?webinar=' + this.nameWebinar + '&notificacion=' + this.mensaje + '&correos=' + this.emailsUsuarios + '&asuntoEmail=' + this.subjectEmail)
                .then(function(response) {
                    console.log(response);
                })
                .catch(function(error) {
                    console.log(error);
                });
        },
        //Eliminar recurso de webinar
        eliminar_recurso: function(id_recurso){
            let th = this;
            axios.put(GLOBAL_APISERVER + '/private/webinars/eliminar/recurso/webinar/?id_recurso=' + id_recurso)
            .then(function(response){
                if(response.data.response === "success"){
                    th.error_inputs = [];
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Recurso eliminado",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }else{
                            //th.opciones(opcion);
                        }
                    })
                }else if(response.data.response === "warning"){
                    let{message, errors} = response.data;
                    th.error_inputs = errors;
                    toastr.warning(`${message}`);
                }else{
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        }
    }
});