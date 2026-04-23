axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        repo: GLOBAL_PUBLIC_REPO,
        dropzone_facturas: "",
        button_quitar_archivo: "",
        numXML:null,
        arrayExist: [],
        arrayNoExistEntregada: [],
        arrayNoExistNoEntregada: [],
        hasfact: false,
        info: [],
        id_tab: 2,
        estatus_subida: { archivosNoSubidos: 0, archivosSubidos: 0, archivosCargados: 0}
    },
    mounted:function() {
        let th = this;
        // this.id_tab=id_tab;  
            this.dropzone_facturas= new Dropzone('#dropzone_facturas',{
                url: GLOBAL_APISERVER + '/private/supersoya/upload/facturas/', // Set the url for your upload script location
                paramName: "myFile", // The name that will be used to transfer the file
               /*  maxFiles: 100,
                maxFilesize:100, */
                addRemoveLinks: true,
                //autoQueue: false, // Make sure the files aren't queued until manually added
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                acceptedFiles: ".zip",
                success: function(file, response) {                    
                    th.estatus_subida.archivosNoSubidos = 0; 
                    th.estatus_subida.archivosSubidos = 0;   
                    th.estatus_subida.archivosCargados = 0;    
                    console.log(response); 
                    th.numXML = response.numXML;
                    th.arrayExist = response.xmlExist;
                    th.arrayNoExistEntregada = response.xmlNoExistEntregada;
                    th.arrayNoExistNoEntregada = response.xmlNoExistNoEntregada;
                    if(response.response === "error") {
                        th.estatus_subida.archivosNoSubidos += 1; 
                    }else {
                        th.estatus_subida.archivosSubidos += 1;    
                    }
                    th.estatus_subida.archivosCargados += 1;    
                },
                complete: function() {
                    if(th.dropzone_facturas.files.length === th.estatus_subida.archivosCargados) {
                    KTApp.unblockPage();
                    if (th.numXML == 0) {
                        Swal.fire({
                            title: "¡Advertencia!",
                            html: `<p>No se cargaron las facturas.<br>Los archivos XML deben de estar en la raíz del archivo comprimido.</p>`,
                            icon: "warning",
                            confirmButtonText: "Ok",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        }); 
                    } else {
                        Swal.fire({
                            title: "¡Excelente!",
                            html: `<p>Las facturas se cargaron correctamente.<br>Comenzará el proceso de provisión de facturas.</p>`,
                            icon: "success",
                            confirmButtonText: "Ok",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // location.reload();
                                th.hasfact=true;                                
                                th.carga_facturas(2);
                                return toastr.success("Facturas subidas");
                            }
                        }); 
                    }                                           
                    }
                },
                sending: function(file, xhr, formData) {
                    KTApp.blockPage({
                      overlayColor: 'red',
                      state: 'warning', // a bootstrap color
                      size: 'lg' //available custom sizes: sm|lg
                    });
                },
                error: function(file, message){
                    KTApp.blockPage({
                        overlayColor: 'red',
                        state: 'warning', // a bootstrap color
                        size: 'lg' //available custom sizes: sm|lg
                      });
                    if(th.dropzone_facturas.files.length > 100){
                        window.stop();
                        KTApp.unblockPage();
                        Swal.fire({
                            title: "Error",
                            html: `<p>Has superado el número máximo de facturas, máximo 100 facturas por carga</p><p>Inténtalo de nuevo</p>`,
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        }).then(result => {
                            if(result.isConfirmed){
                                //th.elimiar_archivo();
                                //window.stop();
                                location.reload();
                            }
                        });
                    }
                }
            });
            this.button_quitar_archivo = $('#remove_file_dropzone');
            this.dropzone_facturas.on("addedfile", function(file) {
                th.button_quitar_archivo.removeClass("d-none");
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        carga_facturas: async function (tab) {              
            this.id_tab = tab;                   
            let th = this; 
            var info = [];
            switch(this.id_tab) {
                case 1:                
                    info = th.arrayExist;
                break;
                case 2:                
                    info = th.arrayNoExistEntregada;
                break;
                case 3:
                    info = th.arrayNoExistNoEntregada;
                break;
                default:
                    return toastr.error("No hay facturas en este estado");
            }                                  
            this.info = info;                     
            if (this.table!=null) {this.table.destroy();}                    
            this.table = $('#datatable-facturas').DataTable({
                responsive: true,
                data: this.info,                        
                columns: [
                    {
                        data: 'folio' ,  className: "dt-center"
                    },
                    {   
                        data: 'nombre_emisor' ,  className: "dt-center"                             
                    },
                    {
                        data: 'subtotal', className: "dt-center"
                    },
                    {
                        data: 'total' ,  className: "dt-center"                                
                    },
                    {
                        data: 'uuid' ,  className: "dt-center"   
                    },                    
                    
                    // {
                    //     data: 'ICLAVE', className: "dt-center"
                    // }
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                "lengthChange": false,
                order: [[ 0, "asc" ]],
                pageLength: 50,
                language: {

                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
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
                dom: 'lrtip'
            });                        
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_facturas.removeAllFiles(true);
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});
