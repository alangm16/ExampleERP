axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {        
        proyectos: [],
        tecnico:{},
        table: "",
        errors_inputs: [],                
    },
    mounted: function () {
        let th = this;
        this.carga_proyectos();
        console.log(id);
        // boton_editar_producto
    },
    methods: {
        carga_proyectos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/tecnico/proyectos_by_tecnico/?id=' + id)
                .then(response => {
                    //console.log(response);   
                    let proyectos = response.data.data.data;                 
                    th.tecnico = response.data.tecnico;
                    th.proyectos = proyectos;                                        
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: th.proyectos,                        
                        //50 columnas por defecto
                        pageLength: 50,
                        columns: [
                            { 
                                data: 'NOMBRE',
                                render: function(data,type,full,row,meta){                                                                
                                    className: "dt-center"                                                                     
                                    return `<div><a href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=${full.ID_PROY}">                                    
                                    ${full.NOMBRE}
                                    </a></div>`;
                                }, 
                            },
                            {                                
                                data: "SERVICIO"
                            },
                            { 
                                data: 'PARQUE' 
                            },
                            {
                                data: 'FECHA_INICIO',
                            },
                            {
                                data: 'FECHA_FIN',
                            },
                                           ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ],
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
                    });                   

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.carga_proyectos();
        }                
    },
});