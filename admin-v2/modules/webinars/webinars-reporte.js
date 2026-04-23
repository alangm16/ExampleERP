axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        reporte: {}
    },
    mounted:function() {
        let th = this;
       
        this.obtener_reportes();
        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });
    },
    methods: {
        obtener_reportes: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/webinars/reportes/')
                .then(response => {
                   let reportes = response.data.response === "success" ? response.data.data : [];
                   let notRepeated = [];

                   reportes.forEach(function(item, index) {
                        let coincidencias = 0
                        for(let i = 0; i < notRepeated.length; i++){
                            if (notRepeated[i].EMAIL === item.EMAIL && notRepeated[i].NOMBRE_CURSO === item.NOMBRE_CURSO)
                                coincidencias++;
                        }
                        if (coincidencias === 0)
                            notRepeated.push(item);
                   });

                    th.reportes = notRepeated;

                    this.table = $('#datatable-reporte').DataTable({

                        data: th.reportes,
                        responsive: true,
                        columns: [
                            {data: 'ID', className: "dt-center"}, 
                            {data: 'ID_USUARIO',   className: "dt-center"},
                            {data: 'NOMBRE',   className: "dt-center"},
                            {data: 'EMAIL',   className: "dt-center"}, 
                            {data: 'STATUS',   className: "dt-center"},
                            {data: 'NOMBRE_CURSO',   className: "dt-center"},
                            {data: 'GRUPO_WHATSAPP',   className: "dt-center", render: function(data, type, row, meta){
                                if(data==="1"){
                                    return '<span class="label label-lg font-weight-bold label-success label-inline">Ingresó</span>'; 
                                }else{
                                    return '<span class="label label-lg font-weight-bold label-danger label-inline">No ingresó</span>'; 
                                }
                            }},
                            {data: 'FECHA_CREACION',   className: "dt-center", render: function(data, type, row, meta){
                                return moment(data).format('MM/DD/YYYY HH:mm:ss');
                            }},
                            {data: 'TELEFONO',   className: "dt-center"},
                            {data: 'FECHA_NACIMIENTO',   className: "dt-center"},
                            {data: 'MODALIDAD_ASISTENCIA',   className: "dt-center"}    
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        pageLength: 50,
                        language: {
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-reporte').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    

        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_reportes();
        },
        
        
 

        
    },
  
});