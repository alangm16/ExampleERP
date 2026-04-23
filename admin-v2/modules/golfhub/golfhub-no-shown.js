axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        show: [],
        table: "",
         filtros: {
            dates: {
                start: '',
                end: ''
            },
        }
        
    },
    mounted: function () {
        this.init(); 
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });
        this.busca_show();
    },
    methods: {
        init:function(){
        },
        busca_show:function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.filtros.dates.start = document.getElementById('filtros.start').value.split("/");
            this.filtros.dates.end = document.getElementById('filtros.end').value.split("/");
            //formato de la base de dats
            this.filtros.dates.start = this.filtros.dates.start[2] + "-" + this.filtros.dates.start[1] + "-" + this.filtros.dates.start[0];
            this.filtros.dates.end = this.filtros.dates.end[2] + "-" + this.filtros.dates.end[1] + "-" + this.filtros.dates.end[0];
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/show/?fecha_inicial=' + this.filtros.dates.start + '&fecha_final=' + this.filtros.dates.end)
                .then(response => {
                    console.log(response);
                    this.show = response.data.data;
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla: function(data) {
            this.table = $('#datatable-show').DataTable({
                responsive: true,
                pageLength: 25,
                data: data,
                dom:`<'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'ID_CLIENTE'
                            },
                            {
                                data: 'STATUS'
                            },
                            {
                                data: 'ZONA'
                            },
                            {
                                data: 'TOTAL'
                            },
                            
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'WHATSAPP'
                            },
                            
                            
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron no shown",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de no shown",
                    emptyTable:     "No se encontraron registros de no shown",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                }
            });
        },
          filtrar: function() {

            this.table.destroy();
            this.busca_show();
        },
        
        resetear_filtrado: function() {
            this.table.clear();
            this.table.destroy();
            const now = new Date();
           document.getElementById('filtros.start').value = moment(now).subtract(5, 'days').format('DD/MM/YYYY')
            document.getElementById('filtros.end').value = moment(now).format('DD/MM/YYYY'); 
            this.busca_show();
        },      
    },
});