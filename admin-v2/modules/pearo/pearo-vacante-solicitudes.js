axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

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
        faseSolicitudSingle: ""
    },
    mounted: async function() {
        
        let th = this;
        
        if(id) {
            this.vacante.ID = id;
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
            console.log(id);
        });

        $("#datatable-vacante-solicitudes").on("click", ".cambiar-fase", function() {
            let id = $(this).attr("key");
            th.modalEditarFase(id);
        });

        $("#datatable-vacante-solicitudes").on("click", ".req-background", function(){
            let id = $(this).attr("key");
            let id_emp = $(this).attr("key1");
            th.addBackgroundCheck(id, id_emp);
        });
        th.cambiarNombreTitulo();
    },
    methods: {
        obtener_vacante: async function() {
            try {
                //let params = { id: this.vacante.ID };
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/vacante/todos_datos/?id='+this.vacante.ID)
                console.log(response);
                let {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA, ID_EMPRESA, BACKGROUND_CH_REQ, FASE_BACKGROUND_CH} = response.data.data; 
                this.vacante = {ID, TITULO, DESCRIPCION, REQUISITOS, NOMBRE_EMPRESA, ID_EMPRESA, BACKGROUND_CH_REQ, FASE_BACKGROUND_CH };
                $('#select_empresa').val(this.vacante.ID_EMPRESA);
            } catch (error) {
                console.log(error);
            }
        },
        obtener_solicitudes_by_vacante: async function() {
            try {
                let params = { vacante: this.vacante.ID };                
                let response = await axios.get(GLOBAL_APISERVER + '/private/pearo/solicitudes_by_vacante/', { params });
                //console.log("sols by vacante", response.data);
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
                    {data: 'EMPLEADO',
                    render: function(data, type, full, meta){
                        return `<div class="text-left"><a class="text-primary editar-solicitud" key="${full.ID_SOLICITUD}">${data}</a></div>`;
                    }
                },
                    {data: 'STATUS_SOLICITUD'},
                    {data: 'FASE'},
                    {data: 'PROGRESO', render: function(data, type, row, meta) {                         
                        let faseNombre = row.FASE;
                        let id_fase = data;                        
                        if(id_fase == '8') id_fase = 0;
                        if(id_fase == null) id_fase = -1;
                        let progreso = th.fasesVacante.find(fase =>
                            {
                                return (fase.NOMBRE) == (faseNombre);
                            } );                        
                        if(progreso) progreso = progreso.progreso;
                        else progreso = 0;                        
                        return `<label> ${progreso.toFixed(2)}%</label> <br>
                        <progress id="file" max="100" value="${progreso}"> ${progreso}% </progress>`;
                    }}, //
                    {data: 'FECHA_CREACION'},
                    {data: 'ULTIMO_CONTACTO'},
                    {data: 'COMENTARIOS'},
                    {data: 'DIRECCION'},
                    {data: 'TELEFONO'},
                    {data: 'FECHA_INGRESO'},
                    {data: 'PAIS'},
                    {data: 'ID_SOLICITUD', width: '10%', render: function(data, type, row, meta) { 
                        if(th.vacante.BACKGROUND_CH_REQ == "0"){
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-solicitud" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar solicitud">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar solicitud
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 cambiar-fase" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Cambiar fase">
                                <i class="icon text-dark-50 fas fa-exchange-alt"></i>Cambiar fase
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 req-background" key="${data}" key1="${row.ID_EMPLEADO}" data-toggle="tooltip" data-placement="top" data-original-title="Background check">
                                <i class="icon text-dark-50 far fa-file-alt"></i>Requerir background check
                            </a>`;   
                        }else{
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-solicitud" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar solicitud">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar solicitud
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 cambiar-fase" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Cambiar fase">
                                <i class="icon text-dark-50 fas fa-exchange-alt"></i>Cambiar fase
                            </a>
                            `;
                        }
                    }},
                    {data: 'ID_EMPLEADO', width: '10%', render:  function(data, type, row, meta) { 
                        return `
                        <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 ver-archivos" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver archivo">
                        <i class="icon text-dark-50 fa fa-file-download"></i>Ver archivo
                        </a>`;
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
                    infoEmpty:      "No se encontraron solicitudes",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando solicitudes",
                    zeroRecords:    "No hay solicitudes para esta vacante.",
                    emptyTable:     "No hay solicitudes para esta vacante.",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
            });
            $('#searchOuter').keyup(function(){
                th.table.search($(this).val()).draw();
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
                let enlace = "";
                if(this.op_nuevo_empleado === 'registrados') {
                    if(!this.solicitud.ID_EMPLEADO) return toastr.warning('Debes elegir un empleado');
                    if(!this.solicitud.ID_STATUS) return toastr.warning('Debes elegir un empleado');
                    post_data = {
                        ID_VACANTE: this.vacante.ID,
                        ID_STATUS: this.solicitud.ID_STATUS,
                        COMENTARIOS: this.solicitud.COMENTARIOS ? this.solicitud.COMENTARIOS : null,
                        ID_EMPLEADO: this.solicitud.ID_EMPLEADO,
                    };
                    enlace = "/public/usuarios/notificacion_alta/solicitud/empleado/?vacante="+post_data.ID_VACANTE+"&empleado="+post_data.ID_EMPLEADO+"&template=4188764";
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
                    enlace = "/public/usuarios/notificacion_alta/solicitud/empleado/?vacante="+post_data.ID_VACANTE+"&nombre_aplicante="+post_data.NOMBRE_E+"&correo_aplicante="+post_data.EMAIL_E+"&template=4188764";
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/pearo/solicitud/`, post_data);
                if(response.data.response === "success") {
                    axios.get(GLOBAL_APISERVER + enlace)
                    .then(response => {
                        console.log(response);
                    }).catch(error => {
                        console.log(error);
                    });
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
        },
        obtenerPasosVacante: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/pearo/get_pasos/contratacion_seleccionados/vacante/?id="+this.vacante.ID)
            .then(response => {    
                //console.log(response);
                this.fasesVacante = response.data.data;
                let avance = 1;
                let pasos = 0;
                this.fasesVacante.forEach(fase => {
                    if(fase.ID_FASE != "0") pasos++;
                });
                //pasos = this.fasesVacante.length;
                //console.log("pasos", pasos);
                this.fasesVacante.forEach((fase, idx) => {
                    if (this.fasesVacante[idx].ID_FASE != 0) {
                        this.fasesVacante[idx].progreso = avance*100/pasos;
                        avance++;    
                    }else{
                        this.fasesVacante[idx].progreso = 0;
                    }                    
                });
                //console.log("fases", this.fasesVacante);
            }).catch(error => {
                console.log(error);
            });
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
            console.log(this.faseSolicitudSingle);
            await axios.put(GLOBAL_APISERVER + "/private/pearo/update/fase_solicitud/vacante/?step="+this.faseSolicitudSingle+"&id=+"+this.solicitud.ID)
            .then(response => {
                //console.log(response);
                if(response.data.response === "success") {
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
        },cambiarNombreTitulo: async function () {
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() + ' - ' + vista.trim();
        },   
    },
    
});