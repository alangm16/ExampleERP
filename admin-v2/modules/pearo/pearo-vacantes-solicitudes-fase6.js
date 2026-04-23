axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let selected_items = []

function handleSelectedItems (id) {
    if(!selected_items.includes(id))
        selected_items.push(id)
    else
        selected_items = selected_items.filter(function(value){
            return value != id;
        })

    if(selected_items.length == 0)
        document.getElementById('acciones-en-lote').style.display = 'none'
    else
        document.getElementById('acciones-en-lote').style.display = 'inline-block'
    console.log(selected_items);
}

document.getElementById('acciones-en-lote').style.display = 'none'

var app = new Vue({
    el: '#vue-content',
    data: {        
        table: "",
        solicitudes: [],
        vacante: {},
        solicitud: {},
        op_nuevo_empleado: 'registrados',
        empleados: [],
        solicitud: { ID_STATUS: 1 },
        status: [],
        empleado : "",
        fasesVacante: [],
        vistaAct: "",
        faseSolicitudSingle: "",
        faseSolicitudLote: "",
        info_empleado_oferta: {},
        tipo_oferta: '',
        ofertaRedact: "",
        editor: "",
        dropzone_archivo: "",
        button_quitar_archivo: "",
        archivo_oferta: {},
        solicitud_oferta: "",
        id_solicitud_oferta: null,
        fileOferta: null,
        pubic_repo: ""
    },
    mounted: async function() {
        
        let th = this;
        
        if(id) {
            this.vacante.ID = id;
            this.getParamsUrl();
            await this.obtener_vacante();
            await this.obtener_solicitudes_by_vacante();
            await this.obtenerPasosVacante();
            await this.crear_tabla();
            await this.obtener_status();
            await this.obtener_empleados();
            this.$nextTick(() => {
                $('#select_empleados').select2({
                    placeholder: "Elige un usuario"
                });
                $('#select_empleados').on("change", function (e) { 
                    th.solicitud.ID_EMPLEADO = $(this).val();
                });
            });
        }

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
        $('#searchOuter').keyup(function(){
            th.table.search($(this).val()).draw();
        });

        $("#datatable-vacante-solicitudes").on("click", ".eliminar-solicitud", function() {
            let id = $(this).attr("key");
            Swal.fire({
                title: '¿Está seguro de eliminar esta solicitud?',
                text: "La solicitud de este empleado ya no podrá ser tomada en cuenta para este proceso",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_solicitud(id);
                }
              });
        });

        $("#datatable-vacante-solicitudes").on("click", ".editar-solicitud", function() {
            let id = $(this).attr("key");
            th.obtener_solicitud(id);
        });

        $('#datatable-vacante-solicitudes').on( 'draw.dt', function () {
            $('#datatable-vacante-solicitudes [data-toggle="tooltip"]').tooltip();
        });
        
        $("#datatable-vacante-solicitudes").on("click", ".ver-archivos", function() {
            let id = $(this).attr("key");
            th.modal_archivos(id);
        });

        $("#datatable-vacante-solicitudes").on("click", ".cambiar-fase", function() {
            let id = $(this).attr("key");
            th.modalEditarFase(id);
        });

        $("#datatable-vacante-solicitudes").on("click", ".cambiar-fase", function() {
            let id = $(this).attr("key");
            th.modalEditarFase(id);
        });

        $("#datatable-vacante-solicitudes").on("click", ".ver-oferta", function() {
            let id = $(this).attr("key");
            th.modalOferta(id);
        });
        this.pubic_repo = GLOBAL_PUBLIC_REPO;

        $("#datatable-vacante-solicitudes").on("click", ".req-background", function(){
            let id = $(this).attr("key");
            let id_emp = $(this).attr("key1");
            th.addBackgroundCheck(id, id_emp);
        });
        this.cambiarNombreTitulo();
    },
    updated: function(){
        let th = this;
        if(this.tipo_oferta == "redactar"){
            let txt = document.getElementById(`txtarea`);
            ClassicEditor.create(txt).then(editor => {this.ofertaRedact.editor = editor; this.editor = editor;}).catch(error => {console.log(error);});
        }else if(this.tipo_oferta == "pdf"){
            this.dropzone_archivo = new Dropzone('#dropzone_archivo',{
                url: GLOBAL_APISERVER + '/public/repository/upload/',
                paramName: "myFile",
                maxFiles: 1,
                addRemoveLinks: true,
                autoQueue: false,
                acceptedFiles: ".pdf",
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                success : function(file, response) { 
                    //console.log(response);
                    if(response.response === "ok") {
                        KTApp.blockPage({
                          overlayColor: '#000000',
                          state: 'danger',
                          message: 'Por favor Espera...'
                        });
                        th.archivo_oferta.ARCHIVO = response.filename;
                        th.insertarOferta();
                    }else{
                        toastr.error('No se pudo subir el archivo');
                        th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));
                    }
                }
            });
            this.button_quitar_archivo = $('#remove_file_dropzone');
            this.dropzone_archivo.on("addedfile", function(file) {
                th.button_quitar_archivo.removeClass("d-none");
            });
            if(this.editor != "") this.editor.destroy();
        }
    },
    methods: {
        obtener_vacante: async function() {
            try {
                //let params = { id: this.vacante.ID };
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/vacante/todos_datos/?id='+this.vacante.ID)
                let {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA, ID_EMPRESA, BACKGROUND_CH_REQ, FASE_BACKGROUND_CH} = response.data.data; 
                this.vacante = {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA, ID_EMPRESA, BACKGROUND_CH_REQ, FASE_BACKGROUND_CH };
                $('#select_empresa').val(this.vacante.ID_EMPRESA);
            } catch (error) {
                console.log(error);
            }
        },
        obtener_solicitudes_by_vacante: async function() {
            try {
                let params = { vacante: this.vacante.ID, fase: 6 };
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/solicitudes_by_vacante_fase/', { params });
                let { data: solicitudes = [] } = response.data;
                this.solicitudes = solicitudes;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: async function() {
            let th = this;
            this.table = $('#datatable-vacante-solicitudes').DataTable({
                responsive: true,
                data: this.solicitudes,
                // columnDefs: [
                //     { responsivePriority: 1, targets: 0 },
                //     { responsivePriority: 2, targets: 9 },
                //     { responsivePriority: 3, targets: 1 },
                //     { responsivePriority: 4, targets: 2 },
                //     { responsivePriority: 5, targets: 3 },
                //     { responsivePriority: 6, targets: 4 },
                //     { responsivePriority: 7, targets: 5 },
                //     { responsivePriority: 8, targets: 6 },
                //     { responsivePriority: 9, targets: 7 },
                //     { responsivePriority: 10, targets: 8 }
                // ],
                columns: [
                    {data: 'ID_SOLICITUD', width: "0.1%",
                    render: function(data, type, full, meta) {
                        return `<label style="color: #fff;font-size: 1px;">${data}</label>`;
                    }},
                    {data: 'ID_SOLICITUD',
                    render: function(data, type, full, meta) { 
                        return `
                            <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                <input type="checkbox" value="1">
                                <span onclick="handleSelectedItems(${data})"></span>
                            </label>
                            `;
                    }},                      
                    {data: 'EMPLEADO',
                    render: function (data, type, full, meta){
                        return `<div><a class="text-primary editar-solicitud" key="${full.ID_SOLICITUD}">${data}</a></div>`;
                    }
                },
                    {data: 'STATUS_SOLICITUD'},
                    {data: 'FECHA_CREACION'},
                    {data: 'ULTIMO_CONTACTO'},
                    {data: 'COMENTARIOS'},
                    {data: 'DIRECCION'},
                    {data: 'PAIS'},
                    {data: 'ID_SOLICITUD', width: '10%', render: function(data, type, row, meta) { 
                        if(th.vacante.BACKGROUND_CH_REQ == "0"){
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-solicitud" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar solicitud">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar-solicitud
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 cambiar-fase" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Cambiar fase">
                                <i class="icon text-dark-50 fas fa-exchange-alt"></i>Cambiar-fase
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 req-background" key="${data}" key1="${row.ID_EMPLEADO}" data-toggle="tooltip" data-placement="top" data-original-title="Background check">
                                <i class="icon text-dark-50 far fa-file-alt"></i> Requerir background check
                            </a>`; 
                        }else{
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-solicitud" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar solicitud">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar-solicitud
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 cambiar-fase" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Cambiar fase">
                                <i class="icon text-dark-50 fas fa-exchange-alt"></i>Cambiar-fase
                            </a>
                            `;
                        }
                    }},
                    {data: 'ID_EMPLEADO', width: '10%', render:  function(data, type, row, meta) { 
                        return `
                        <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 ver-archivos" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver archivos">
                            <i class="icon text-dark-50 fas fa-file-download">&nbsp;</i>Ver archivos
                        </a>`;
                    }},
                    {data: 'ID_EMPLEADO', width: '10%', render:  function(data, type, row, meta) { 
                        return `
                        <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 ver-oferta" key="${data},${row.ID_SOLICITUD}" data-toggle="tooltip" data-placement="top" data-original-title="Ver oferta">
                            <i class="icon text-dark-50 fas fa-file-signature">&nbsp;</i>Ver oferta
                        </a>`;
                    }}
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
                    infoEmpty:      "No se encontraron solicitudes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando solicitudes",
                    zeroRecords:    "No hay solicitudes en esta fase.",
                    emptyTable:     "No hay solicitudes en esta fase.",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 100,
                "lengthChange": false,
                dom: 'lrtip'
            });
        },
        obtener_empleados: async function (params) {
            try {
                let params = { vacante: this.vacante.ID };
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/empleados/no_registrados_vacante/', { params });
                let { data: empleados = [] } = response.data;
                this.empleados = empleados;
            } catch (error) {
                console.log(error);
            }
        },
        obtener_status: async function (params) {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/solicitudes/status/');
                let { data: status = [] } = response.data;
                this.status = status;
            } catch (error) {
                console.log(error);
            }
        },
        obtener_solicitud: async function (id) {
            try {
                let params = { solicitud: id };
                $("#modal-editar-solicitud").modal("show");
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/solicitud/', { params })
                let { data: solicitud = {} } = response.data;
                this.solicitud = solicitud;
                if(!response.data.response === "success") {
                    toastr.error(response.data.message);   
                }
            } catch (error) {
                console.log(error);
            }  
        },
        guardar_solicitud: async function (params) {
            try {
                let post_data = {};
                if(this.op_nuevo_empleado === 'registrados') {
                    if(!this.solicitud.ID_EMPLEADO) return toastr.warning('Debes elegir un empleado');
                    if(!this.solicitud.ID_STATUS) return toastr.warning('Debes elegir un empleado');
                    post_data = {
                        ID_VACANTE: this.vacante.ID,
                        ID_STATUS: this.solicitud.ID_STATUS,
                        COMENTARIOS: this.solicitud.COMENTARIOS ? this.solicitud.COMENTARIOS : null,
                        ID_EMPLEADO: this.solicitud.ID_EMPLEADO,
                    };
                }else if(this.op_nuevo_empleado === 'nuevo') {
                    if(!this.solicitud.ID_STATUS) return toastr.warning('Debes elegir un status para la solicitud');
                    if(!this.solicitud.NOMBRE) return toastr.warning('Debes agregar el nombre de un empleado');
                    if(!this.solicitud.EMAIL) return toastr.warning('Debes agregar el email de un empleado');
                    if(!this.solicitud.TELEFONO) return toastr.warning('Debes agregar el telefono de un empleado');
                    post_data = {
                        ID_VACANTE: this.vacante.ID,
                        ID_STATUS: this.solicitud.ID_STATUS,
                        COMENTARIOS: this.solicitud.COMENTARIOS ? this.solicitud.COMENTARIOS : null,
                        NOMBRE_E: this.solicitud.NOMBRE,
                        EMAIL_E: this.solicitud.EMAIL,
                        TELEFONO_E: this.solicitud.TELEFONO,
                        FECHA_NACIMIEMTO_E: this.solicitud.FECHA_NACIMIEMTO
                    };
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/pearo/solicitud/`, post_data);
                if(response.data.response === "success") {
                    $("#modal-nueva-solicitud").modal("hide");
                    await Swal.fire("¡Excelente!", "Solicitud agregada", "success");
                    location.reload();
                }
                else {
                    toastr.error(response.data.message);
                }
            } catch (error) {
                console.log(error);
            }
        },
        editar_solicitud: async function() {
            try {
                let put_data = {
                    ID: this.solicitud.ID,
                    ID_STATUS: this.solicitud.ID_STATUS,
                    COMENTARIOS: this.solicitud.COMENTARIOS ? this.solicitud.COMENTARIOS : null,
                    ULTIMO_CONTACTO: this.solicitud.ULTIMO_CONTACTO
                }
                let response = await axios.put(GLOBAL_APISERVER + '/private/pearo/solicitud/', put_data)
                if(response.data.response === "success") {
                    $("#modal-editar-solicitud").modal("hide");
                    Swal.fire("¡Excelente!", "Solicitud actualizada", "success");
                    this.actualizar_tabla();
                }
                else {
                    toastr.error(response.data.message);
                }
            } catch (error) {
                console.log(error);
            }
        },
        eliminar_solicitud: async function(id) {
            try {
                let params = { solicitud: id };
                let response = await axios.delete(GLOBAL_APISERVER + '/private/pearo/solicitud/', { params })
                if(response.data.response === "success") {
                    Swal.fire("¡Excelente!", "Solicitud eliminada", "success");
                    this.actualizar_tabla();
                }
                else {
                    toastr.error(response.data.message);
                }
            } catch (error) {
                console.log(error);
            }   
        },
        actualizar_tabla: async function () {
            await this.table.clear();
            await this.obtener_solicitudes_by_vacante();
            await this.table.rows.add(this.solicitudes);
            await this.table.draw();
        },
        modal_archivos: async function(_id){
            this.empleado = _id;
            let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/documentos/aplicante/?id_empleado='+this.empleado);
            console.log(response);
            var doc = response.data.data[0].ARCHIVO;
            var nombre = response.data.data[0].NOMBRE;
            $("#botonCP").modal("hide");
            $("#botonCV").modal("hide");
            if(nombre == "Carta de presentación"){
                if(doc != "" && doc != null){
                    $("#botonCP").modal("show");
                } else {
                    $("#botonCP").modal("hide");
                    var doc2 = response.data.data[1].ARCHIVO;
                    if(doc2 != "" && doc2 != null){
                        $("#botonCV").modal("show");
                    } else {
                        $("#botonCV").modal("hide");
                    }
                }
            } else if (nombre == "CV"){
                if(doc != "" && doc != null){
                    $("#botonCV").modal("show");
                }else {
                    $("#botonCV").modal("hide");
                }
            } else {
                $("#botonCP").modal("hide");
                $("#botonCV").modal("hide");
            }
            $("#modal-documentos").modal("show");
        },
        obtenerCP: async function(){
            try{
                var link = document.createElement('a');
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/documentos/aplicante/?id_empleado='+this.empleado);
                var doc = response.data.data[0].ARCHIVO;
                if(doc != "" && doc != null){
                    console.log(doc);
                    window.open(link.href = `${GLOBAL_PUBLIC_REPO}/`+doc, "_blank");
                    $("#botonCP").modal("show");
                    $("#modal-documentos").modal("show");
                } else return toastr.error("No cuenta con este archivo");
            }catch{
                return toastr.error("No cuenta con este archivo");
            };
        },
        obtenerCV: async function(){
            try{
                var link = document.createElement('a');
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/documentos/aplicante/?id_empleado='+this.empleado);
                var doc = response.data.data[1].ARCHIVO;
                if(doc != "" && doc != null){
                    console.log(doc);
                    window.open(link.href = `${GLOBAL_PUBLIC_REPO}/`+doc, "_blank");
                    $("#botonCV").modal("show");
                    $("#modal-documentos").modal("show");
                }else return toastr.error("No cuenta con este archivo");
            }catch{
                return toastr.error("No cuenta con este archivo");
            };
        },
        cerrar: function(){
            $("#botonCP").modal("hide");
            $("#botonCV").modal("hide");
            $("#modal-documentos").modal("hide");
            $("#modal-fase").modal("hide");
            $("#modal-fase-lote").modal("hide");
            $("#modal-oferta").modal("hide");
            this.tipo_oferta = "";
            this.solicitud_oferta = "";
            this.ofertaRedact = "";
            this.fileOferta = null;
            this.id_solicitud_oferta = null;
            if(this.editor != "") {this.editor.destroy(); this.editor = "";}
        },
        obtenerPasosVacante: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/pearo/get_pasos/contratacion_seleccionados/vacante/?id="+this.vacante.ID)
            .then(response => {
                //console.log(response);
                this.fasesVacante = response.data.data;
            }).catch(error => {
                console.log(error);
            });
        },
        getParamsUrl: function(){
            const url = window.location.search;
            const urlParams = new URLSearchParams(url);
            let vista = urlParams.get('view');
            this.vistaAct = vista.charAt(vista.length - 1);
        },
        modalEditarFase: async function(id){
            await axios.get(GLOBAL_APISERVER + "/private/pearo/get_fase_single/solicitud/?id="+id)
            .then(response => {
                //console.log(response);
                this.faseSolicitudSingle = response.data.data[0].ID_FASE;
                this.solicitud = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
            $("#modal-fase").modal("show");
        },
        actualizarFaseSolicitud: async function(){
            if(this.faseSolicitudSingle == "null") return toastr.error('Selecciona una fase de contratación válida');
            if(isNaN(this.faseSolicitudSingle)){
                this.faseSolicitudSingle = this.faseSolicitudSingle.replace(/_/g, " ");
            }
            await axios.put(GLOBAL_APISERVER + "/private/pearo/update/fase_solicitud/vacante/?step="+this.faseSolicitudSingle+"&id=+"+this.solicitud.ID)
            .then(response => {
                //console.log(response);
                if(response.data.response === "success") {
                    axios.get(GLOBAL_APISERVER + "/public/usuarios/notificacion/fase/movida/aplicante/pearo/?id_empleado="+this.solicitud.ID_EMPLEADO+"&vacante="+this.solicitud.TITULO+"&fase_mov="+this.faseSolicitudSingle+"&template=4188790&lote=false&ids=null")
                    .then(response => {
                        //console.log(response);
                    }).catch(error => {
                        console.log(error);
                    });
                    $("#modal-fase").modal("hide");
                    Swal.fire("¡Excelente!", "Fase actualizada", "success").then((value) => {
                        if(value.isConfirmed){
                            if(response.data.statusBC === "errorB"){
                                Swal.fire("", response.data.message, "warning");
                            }else if(response.data.statusBC === "none"){

                            }else{
                                Swal.fire("¡Excelente!", "Aplicante dado de alta para background check", "success");
                            }
                            this.actualizar_tabla();
                        }
                    });
                }
                else {
                    toastr.error(response.data.message);
                }
            }).catch(error => {
                console.log(error);
            });
        },
        
        mover_en_lote: async function() {
            this.faseSolicitudLote="null";
            $("#modal-fase-lote").modal("show");

        },

        actualizarFaseLote: async function(){
            Swal.fire({
                title: '¿Estás seguro de que deseas modificar fase?',
                text: 'Todos los empleados seleccionados modificaran su fase.',
                icon: 'warning',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar',
                showCancelButton: true,
            }).then(res => {
                if(res.isConfirmed) {
                    let request = {
                        empleados: selected_items
                        
                    }
                    if (this.faseSolicitudLote=="null") return toastr.error("Selecciona una fase valida");
                    if(isNaN(this.faseSolicitudLote)){
                        this.faseSolicitudLote = this.faseSolicitudLote.replace(/_/g, " ");
                    }
                    axios.put(GLOBAL_APISERVER + "/private/pearo/update/fase_solicitud/vacante/empleados/?step="+this.faseSolicitudLote,request)
                    .then(response => {
                        if(response.data.response === "success") {
                            axios.get(GLOBAL_APISERVER + "/public/usuarios/notificacion/fase/movida/aplicante/pearo/?id_empleado="+this.solicitud.ID_EMPLEADO+"&vacante="+this.solicitud.TITULO+"&fase_mov="+this.faseSolicitudLote+"&template=4188790&lote=true&ids="+request.empleados)
                            .then(response => {
                                //console.log(response);
                            }).catch(error => {
                                console.log(error);
                            });
                            $("#modal-fase-lote").modal("hide");
                            Swal.fire("¡Excelente!", "Fase actualizada", "success");
                            this.actualizar_tabla();
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                }
            })
        },
        modalOferta: async function(id){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let params = id.split(',');
            let id_empleado = params[0];
            let id_solicitud = params[1];
            this.solicitud_oferta = id_solicitud;
            //Obtener empleado
            await axios.get(GLOBAL_APISERVER + "/private/pearo/empleados_oferta/?id="+id_empleado+"&id_soli="+id_solicitud)
            .then(response => {
                //console.log(response)
                this.info_empleado_oferta = response.data.data[0];
                if(response.data.data.OFERTA.length > 0){
                    this.id_solicitud_oferta = response.data.data.OFERTA[0].ID;
                    if(response.data.data.OFERTA[0].TIPO_OFERTA == "0"){
                        this.ofertaRedact = response.data.data.OFERTA[0].OFERTA;
                    }else if(response.data.data.OFERTA[0].TIPO_OFERTA == "1"){
                        this.fileOferta = response.data.data.OFERTA[0].OFERTA;
                    }
                }
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error)
                KTApp.unblockPage();
            });
            $("#modal-oferta").modal("show");
        },
        eliminar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_archivo.removeAllFiles(true);
        },
        guardarArchivo: function(){
            let th = this;
            if(this.tipo_oferta == "pdf"){
                if (th.dropzone_archivo.files && th.dropzone_archivo.files.length > 0) {
                    console.log('hay archivo');
                    th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));    
                }
            }else if(this.tipo_oferta == "redactar"){
                this.insertarOferta();
            }
        },
        insertarOferta: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'warning',
                size: 'lg',
                message: 'Procesando...'
            });
            let post_data = {}
            if(this.tipo_oferta == "redactar"){
                post_data = {
                    ID_VACANTE_SOLICITUD: this.solicitud_oferta,
                    TIPO_OFERTA: 0,
                    OFERTA: this.editor.getData()
                }
            }else if(this.tipo_oferta == "pdf"){
                post_data = {
                    ID_VACANTE_SOLICITUD: this.solicitud_oferta,
                    TIPO_OFERTA: 1,
                    OFERTA: this.archivo_oferta.ARCHIVO
                }
            }
            $("#modal-oferta").modal("hide");
            await axios.post(GLOBAL_APISERVER + "/private/pearo/insertar_oferta_laboral/solicitud/?id_oferta="+this.id_solicitud_oferta, post_data)
            .then(response => {
                //console.log(response);
                KTApp.unblockPage();
                if(response.data.response == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        icon: 'success',
                        text: 'Oferta insertada correctamente',
                        confirmButtonText: 'Aceptar'
                    }).then(result => {
                        if(result.isConfirmed){
                            this.tipo_oferta = "";
                            this.solicitud_oferta = "";
                            this.ofertaRedact = "";
                            this.fileOferta = null;
                            this.id_solicitud_oferta = null;
                            if(this.editor != "") {this.editor.destroy(); this.editor = "";}
                            location.reload();
                        }
                    });
                }else{
                    Swal.fire({
                        title: 'Error',
                        icon: 'error',
                        text: 'Ha ocurrido un error al guardar la oferta',
                        confirmButtonText: 'Aceptar'
                    }).then(result => {
                        if(result.isConfirmed){
                            this.tipo_oferta = "";
                            this.solicitud_oferta = "";
                            this.ofertaRedact = "";
                            this.fileOferta = null;
                            this.id_solicitud_oferta = null;
                            if(this.editor != "") {this.editor.destroy(); this.editor = "";}
                            location.reload();
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        addBackgroundCheck: async function(id_solicitud, id_empleado){
            let th = this;
            Swal.fire({
                title: '¿Está seguro de pedir background check para este aplicante?',
                text: "Se agregara este usuario al módulo de background check para iniciar el proceso",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, solicitar'
              }).then((result) => {
                if (result.isConfirmed) {
                    let params = {
                        ID_EMPLEADO: id_empleado,
                        PUESTO_VACANTE: th.vacante.TITULO,
                        ID_PUESTO_VACANTE: th.vacante.ID,
                        STATUS: 'Pendiente por comenzar',
                        TIPO_EMPLEADO: 'A'
                    }
                    axios.post(GLOBAL_APISERVER + "/private/pearo/insertar/aplicante/background_check/single/", params)
                    .then(response => {
                        //console.log(response)
                        if(response.data.response == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'Aplicante dado de alta a background check',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if(result.isConfirmed){
                                    location.reload();
                                }
                            })
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: response.data.error,
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            })
                        }
                    })
                }
              });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});