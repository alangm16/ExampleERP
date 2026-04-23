axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,  
        id_documento: 0,
        notaArchivo: "",
        nombreArchivo: "",
        checkbox: false,
        documento_a_editar: {},
        nombre_documento: {selected: ''},
        documentos:["Acta de Nacimineto","Acta de Matrimonio","Acta de credencial INE","Comprobante de Domicilio","Número de Seguro Social","RFC","CURP","Certificado de Estudios","Licencia de Manejo","Carta de No Antecedentes Penales","Carta de Recomendación Laboral"],        
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_archivos();
        $("#datatable-background-archivos").on("click", ".eliminar-cliente", function() {
            let self_input = $(this);
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            console.log("id",id);
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El documento ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_cliente(id);
                }
            });
        });
        $("#datatable-background-archivos").on("click", ".editar-documentacion", function() {
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            th.id_documento = id;
            console.log("editar-documentacion",this.id_documento);
            th.obtener_un_documento(id);
            th.editar_documento(id);
        });
        this.dropzone_archivo = new Dropzone('#kt_dropzone_2', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN
                  },
         acceptedFiles: "application/pdf",
            success: function(file, response) {
                if (response.response === "ok") {
                    th.archivo = response.filename;  
                    console.log(th.archivo);
                } else {
                    toastr.error(response.message);
                }
            }
        });     
        this.dropzone_archivo = new Dropzone('#kt_dropzone_3', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN
                  },
         acceptedFiles: "application/pdf",
            success: function(file, response) {
                if (response.response === "ok") {
                    th.archivo = response.filename;  
                    console.log(th.archivo);
                } else {
                    toastr.error(response.message);
                }
            }
        }); 
        this.cambiarNombreTitulo();          
    },
    methods: {     
        addColumn :function(id){

            $(`#${id}`).repeater({
                initEmpty: false,

                defaultValues: {
                    'text-input': 'foo'
                },

                show: function () {
                    $(this).slideDown();
                },

                hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
                }
            });

        },           
        obtener_un_documento: function(id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/pearo/documento_asignado/?id='+id
                )
            .then(response => {
                let {NOMBRE_DOCUMENTO, COMENTARIOS} = response.data.data;
                this.documento_a_editar = {NOMBRE_DOCUMENTO, COMENTARIOS};
                let info_documento = response.data.data[0];
                let {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ADQUISICION} = response.data.data; 
                this.activo_a_editar = {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ADQUISICION};
                let info_activo = response.data.data[0];
                this.documento_a_editar.NOMBRE_DOCUMENTO = info_activo.NOMBRE_DOCUMENTO;
                this.documento_a_editar.COMENTARIOS = info_activo.COMENTARIOS;
                console.log("nombre",this.documento_a_editar.NOMBRE_DOCUMENTO,"comentarios",this.documento_a_editar.COMENTARIOS);
                console.log(response);
                let verificacion = this.documentos.includes(this.documento_a_editar.NOMBRE_DOCUMENTO);
                console.log(verificacion);
                console.log(info_activo.NOMBRE_DOCUMENTO);
                if (verificacion === false){
                    this.documentos.push(this.documento_a_editar.NOMBRE_DOCUMENTO);
                    console.log(this.documentos);
                }
            })
            .catch(function (error) {
                console.log(error);
            });

        },
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;                              
            }).catch(error => {
                 console.log(error);
            });
        },    
        carga_background_archivos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_archivos/?id=' + this.id )
                .then(response => {                    
                    let background_checks = response.data.data;
                    th.background_checks = background_checks; 
                    console.log(th.background_checks);                                
                    this.table = $('#datatable-background-archivos').DataTable({
                        responsive: true,
                        pageLength: 50,                        
                        data: background_checks,
                        columns: [{
                                data: 'NOMBRE_DOCUMENTO',
                                render: function (data, type, full, meta){
                                    return `<div><a class="text-primary editar-documentacion" key="${full.ID}">${data}</a></div>`;
                                }                                                                
                            },
                            {
                                data: 'FECHA',                                
                            },
                            {
                                data: 'NOMBRE_USUARIO',
                            },
                            {
                                data: 'COMENTARIOS',                                
                            },
                            {
                                data: 'ARCHIVO',
                                render: function (data, type, full, meta) {                                      
                                    return `<a href="${GLOBAL_PUBLIC_REPO}/${data}" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" target="_blank">
                                    <i class="icon text-dark-50 la la-file"></i>Ir al archivo
                                    </a>`;                                
                                }
                            },
                            {
                                data: 'ID',
                            }

                            
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',                            
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron archivos de Background Check",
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
                                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cliente">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar cliente
                                </a>`;
                            },
                        }],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
                        
                    });
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        nuevo_documento: function(){
            $("#modal-steps").modal("show");
            KTApp.unblockPage();
            console.log(this.nombreArchivo);
        },
        editar_documento: function(){
            $("#modal-steps-editar").modal("show");
            KTApp.unblockPage();
        },
        eliminar_cliente: function(id) {
            let th = this;    
            axios.post(GLOBAL_APISERVER + '/private/pearo/delete_documentacion/?id=' + id
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Documento eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        } ,
        insertar_archivo: async function (){
            let th = this;
            if(!this.archivo) {return Swal.fire({title: "Error",text: "No se ha seleccionado ningún archivo",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.nombreArchivo) {return Swal.fire({title: "Error",text: "Escribe un nombre para el archivo",icon: "error",comfirmButtonText: "Ok"});};            
            let post_data = {
                ID_BACKGROUND_CHECK: this.id,
                NOMBRE_DOCUMENTO: this.nombreArchivo,
                COMENTARIOS: this.notaArchivo,
                ARCHIVO: this.archivo
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_archivo_background/', post_data
            ).then(function(response) {
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Archivos adjuntados correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.href = "./?view=pearo-archivos-background&menu=pearo-archivos-background&id="+this.id;   
                    });                    
                } else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },     
        editar_archivo: async function (){
            let th = this;

            console.log("id",this.id_documento);
            if(!this.archivo) {return Swal.fire({title: "Error",text: "No se ha seleccionado ningún archivo",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.documento_a_editar.NOMBRE_DOCUMENTO) {return Swal.fire({title: "Error",text: "Escribe un nombre para el archivo",icon: "error",comfirmButtonText: "Ok"});};            

            axios.put(GLOBAL_APISERVER + '/private/pearo/actualizar_documento/'
                +'?id=' + this.id_documento
                +'&archivo=' + this.archivo
                +'&nombre=' + this.documento_a_editar.NOMBRE_DOCUMENTO
                +'&comentarios=' + this.documento_a_editar.COMENTARIOS
            ).then(function(response) {
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Archivos adjuntados correctamente",
                        icon: "success",
                        confirmButtonText: "Aceptar",
                    }).then((value) => {
                        if (value.isConfirmed){
                        location.reload(); 
                        }
                    });                    
                } else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },                                  
    }
});