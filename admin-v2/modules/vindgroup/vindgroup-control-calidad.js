axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        proyectos: [],
        table: "",
        errors_inputs: [],
        categorias: [],
        op_categoria: {selected: ''},
        op_status: {selected: ''},
    },
    mounted: function () {
        let th = this;
        this.carga_proyectos();
        this.obtener_categorias();        
    },
    methods: {
        obtener_categorias:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/vindgroup/categorias/' )
                .then(response => {
                    console.log(response.data.data);
                    this.categorias = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        carga_proyectos: function (categoria = "", status = "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/control_calidad/proyectos/?cat=' + categoria + '&status=' + status) 
                .then(response => {
                    console.log(response);
                    let proyectos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: proyectos,
                        columns: [
                            { data: 'NOMBRE',
                                render: function (data, type, full, meta) {
                                    return `<a  href="./?view=vindgroup-calidad-procesos&id=${full.ID}&nombre_proyecto=${full.NOMBRE}">                                    
                                        ${data}</a>`;
                                }
                            },
                            { data: 'CLIENTE' },
                            { data: 'PARQUE' },
                            { data: 'SERVICIO', className:"dt-left" , render: function(data) {
                                if(data == null) {
                                    return "Sin servicio";
                                }
                                let espacios = (data.match(/ /g) || []).length;
                                if(espacios > 3){
                                    var t = 0
                                    var result = data.replace(/ /g, match => ++t === 3 ? '<br>' : match);
                                    if(data.length > 50){
                                        return result.substring(0,50) + "...";
                                    } else return result;
                                }
                                else{
                                    return data;
                                }
                            }},
                            { data: 'ENCARGADO_NOMBRE' },
                            { data: 'FECHA_INICIO' },
                            { data: 'FECHA_FIN' },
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
                            infoEmpty: "No se encontraron proyectos",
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
                        pageLength: 50,
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-proyectos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        resetear_filtros: function() {
            this.op_categoria.selected = '';
            this.op_status.selected = '';
            this.actualizar_tabla();
        },
        actualizar_tabla: function(categoria = "", status = "") {
            this.table.destroy();
            this.carga_proyectos(categoria, status);
        }
    },
});