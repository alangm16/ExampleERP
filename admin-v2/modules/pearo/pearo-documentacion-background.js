axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,          
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_archivos();                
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
                    this.table = $('#datatable-background-archivos').DataTable({
                        responsive: true,
                        pageLength: 50,                        
                        data: background_checks,
                        columns: [{
                                data: 'NOMBRE_DOCUMENTO',                                                                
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
                                    return `<a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank">Ir al archivo</a>`;                                
                                }
                            },
                            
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
                        
                    });
                
                })
                .catch(function (error) {
                    console.log(error);
                })
        },                                         
    }
});