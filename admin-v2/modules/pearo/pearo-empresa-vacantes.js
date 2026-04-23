axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vacante_a_editar: {},
        table:"",
        nombre:"",
        id_empresa:null,
        link:"",
        stepsContratacion: [],
        vistaNoSteps: false,
        op_empresa: {selected: " "},
        empresas:{},
        prueba: null
    },
    mounted:function(){
        let th = this;
        this.obtener_vacantes();
        $("#datatable-vacantes").on("click", ".eliminar-vacante", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "La vacante ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_vacante(id);
                }
            });
        });
        $("#datatable-vacantes").on("click", ".editar-fases", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            th.showModalPasos(id);
        });
        $('#op_empresa').select2({
            placeholder: "Selecciona Empresa",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });
        $('#op_empresa').on("change", function (e) { 
            th.op_empresa.selected = $(this).val();
            th.id_empresa=th.op_empresa.selected;
            th.obtener_link_sitio();
            th.actualizar_tabla();
        });
        this.cambiarNombreTitulo();
        this.obtener_empresas();
    },
    methods: {
        obtener_link_sitio:function(){
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/pearo/link/instancia/').then(function(response){
                th.link = response.data.data;
            });
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_vacantes();
        },            
        obtener_vacantes:function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/vacantes_by_empresa/?id='+this.op_empresa.selected)
                .then(response => { 
                    let vistas = response.data.data;
                    this.table = $('#datatable-vacantes').DataTable({
                        responsive: true,
                        data: vistas,
                        fixedHeader: true,
                        columns: [
                            {
                                data: 'TITULO' ,
                                render: function(data, type, full, meta) {  
                                    if(data.TITULO != "" && data.TITULO != null){
                                    return `<div><a href="./?view=pearo-vacante-solicitudes&pearo-vacantes&id=${data.ID}&id_empresa=${full.ID_EMPRESA}">
                                    ${data.TITULO}
                                    </a></div>`; 
                                    } else return "";
                                },
                            },
                            {data: 'JOB_DETAILS'},
                            {data: 'NUMERO_POSICIONES'},
                            {
                                data: 'NUM_CANDIDATOS' ,
                                render: function(data, type, full, meta) {  
                                    if(data.NUM_CANDIDATOS > 0 && data.NUM_CANDIDATOS != null){
                                    return `<div><a href="./?view=pearo-vacante-solicitudes&pearo-vacantes&id=${data.ID}&id_empresa=${full.ID_EMPRESA}">
                                    ${data.NUM_CANDIDATOS}
                                    </a></div>`; 
                                    } else return 0;
                                },
                            },
                            {data: 'PERMALINK', render: function(data) { 
                            if(data != "" && data != null){
                            return `<div><a href="${th.link}solicitud-vacante&vacante=${data}" target="_blank" rel="noopener noreferrer">
                                    Solicitud
                                    </a></div>`; 
                            }else return "";                       
                            },},                            
                            {data: 'FECHA_CREACION', width: '10%'},
                            {data: 'BACKGROUND', render: function(data) {
                                if(data == 0){
                                    return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">No requerido</span>`;     
                                 }else{
                                    return `<span class="badge rounded-pill bg-light-primary text-primary font-size-sm">Sí requerido</span>`;
                                 }
                            }},
                            {data: 'ID'},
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
                                    return `<a href="?view=pearo-vacante&menu=pearo-empresas&id=${data}&id_empresa=${full.ID_EMPRESA}"  class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 editar-vacante" 
                                             data-toggle="tooltip" data-placement="top" data-original-title="Editar vacante">
                                            <i class="icon text-dark-50 fas fa-edit"></i>Editar vacante
                                            </a>
                                            </a>
                                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-vacante" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar vacante">
                                            <i class="icon text-dark-50 fas fa-trash"></i>Eliminar vacante
                                            </a>
                                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 editar-fases" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar fases">
                                            <i class="icon text-dark-50 far fa-list-alt"></i>Editar fases
                                            </a>
                                            `;
                                },
                            }
                        ],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
                    });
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
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        eliminar_vacante: async function(id) {
            //let th = this;
            let put_data = {
                "ID": id,
                "ARCHIVADO": 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/pearo/vacante_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Vacante eliminada",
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
        showModalPasos: async function(id){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.get(GLOBAL_APISERVER + "/private/pearo/obtener/pasos_contratacion/vacante/?id="+id)
            .then(response => {
                this.stepsContratacion = response.data.data;
                this.stepsContratacion.forEach(paso => {
                    if(paso.ACTIVO == "1"){
                        paso.ACTIVO = 1;
                    }else if(paso.ACTIVO == "0"){
                        paso.ACTIVO = 0;
                    }
                });
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
            if(this.stepsContratacion.length == 0){
                this.vistaNoSteps = true;
            }else{
                this.vistaNoSteps = false;
            }
            $("#modal-steps").modal("show");
            KTApp.unblockPage();
        },
        guardarPasos: async function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let pasosArr = [];
            //Darle formato a los pasos antes de enviarlos al servicio
            this.stepsContratacion.forEach(step => {
                    if(step.ACTIVO == true){
                        step.ACTIVO = 1;
                    }else if(step.ACTIVO == false){
                        step.ACTIVO = 0;
                    }
                    //Creacion de array para tabla vacantes
                    if(step.ACTIVO == 1){
                        pasosArr.push(step.NOMBRE);
                    }
            });
            //Conversión de array a string para tabla vacantes
            let pasosString = pasosArr.toString();
            console.log("string:" + pasosString);
            let put_data = {
                "ID_VACANTE": this.stepsContratacion[0].ID_VACANTE,
                "STEPS": this.stepsContratacion,
                "PASOS_CADENA": pasosString
            }
            await axios.put(GLOBAL_APISERVER + "/private/pearo/update/pasos_constratacion/vacante_modal/", put_data)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Pasos de contratación actualizados",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then((result) => {
                        if (result.isConfirmed) 
                            location.reload();
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Ha ocurrido un error al actualizar'
                      });
                }
                KTApp.unblockPage();
            }).catch(error => {
                console.log(error);
                KTApp.unblockPage();
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtener_empresas: function() {
            axios
               .get(GLOBAL_APISERVER + '/private/pearo/empresas/')
               .then(response => {
                   //console.log(response.data.data);
                   let activos = response.data.response === "success" ? response.data.data : {};
                   this.empresas = activos;
                   //console.log(this.empresas);
               })
               .catch(function (error) {
                   console.log(error);
               })
       },     
    },
    
});