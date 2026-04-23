axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        background_checks: [],
        table: "",
        errors_inputs: [],        
    },
    mounted: function () {
        let th = this;
        this.carga_background();
        this.cambiarNombreTitulo();
        
    },
    methods: {
        carga_background: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_checks/')
                .then(response => {
                    let background_checks = response.data;
                    th.background_checks = background_checks;
                    this.table = $('#datatable-background-check').DataTable({
                        responsive: true,
                        pageLength: 50,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 6 }                            
                        ],
                        data: background_checks,
                        columns: [{
                                data: 'NOMBRE_EMPLEADO',
                                width: "20%",
                                render: function (data, type, full, meta) {                                    
                                    return `<a  href="./?view=pearo-datos-generales-background&id=${full.ID}">
                                        ${data}</a>`;                                
                                }
                            },
                            {
                                data: 'FECHA_SOLICITUD',
                                width: "15%",
                            },
                            {
                                data: 'FECHA_TERMINACION',
                                width: "15%",
                            },
                            {
                                data: 'PUESTO_VACANTE',
                                width: "20%",
                            },
                            {
                                data: 'NOMBRE_EMPRESA',
                                width: "10%",
                            },
                            {
                                data: 'STATUS',
                                width: "20%",
                            },
                            {
                                data: 'NOTAS',
                                render: function(data, type, full, meta){
                                    let notas = data;                                    
                                    let size = notas.length;
                                    let notas_template = "";                                    
                                    for(let j = 0; j<size; j++){
                                        notas_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${notas[j].NOTA.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold">  ${notas[j].FECHA}</span></span><br><span class="text-muted font-weight-bold">${notas[j].USUARIO}</span>`;
                                        if (j !== size - 1) notas_template += "<br>";
                                    }                                          
                                    data = notas_template;
                                    return data;
                                }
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
                            infoEmpty: "No se encontraron registros de Background Check",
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }       
    }
});