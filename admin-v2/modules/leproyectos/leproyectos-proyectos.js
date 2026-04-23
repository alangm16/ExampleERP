axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        proyectos: [],
        table: "",
        errors_inputs: [],
        op_status: {selected: ''},
        res:[]
    },
    mounted: function () {
        let th = this;
        this.carga_proyectos();
        $("#datatable-proyectos").on("click", ".eliminar-proyecto", function() {
            let self_input = $(this);
            let proyecto = $(this)[0];
            let id = $(proyecto).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El proyecto ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    //console.log(id);
                    th.eliminar_proyecto(id);
                }
            });
        });
        $("#datatable-proyectos").on("click", ".editar-proyecto", function() {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            return location.href = `./?view=leproyectos-editar-proyecto&menu=leproyectos-proyectos&id=${id}`;
        });
    },
    methods: {
        carga_proyectos: function (status = "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            
            axios
                .get(GLOBAL_APISERVER + '/private/leconsultoria/proyectos/?status='+ status) 
                .then(response => {
                    //console.log(response);
                    let proyectos = response.data.response === "success" ? response.data.data : [];
                    
                    console.log(proyectos);
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: proyectos,
                        columns: [
                            {
                                data: 'NOMBRE',
                                render: function (data) {
                                    let espacios = (data.match(/ /g) || []).length;
                                    if(espacios > 3){
                                        var t = 0
                                        var result = data.replace(/ /g, match => ++t === 3 ? '<br>' : match);
                                        if(espacios > 6){
                                            t = 0;
                                            result = result.replace(/ /g, match => ++t === 5 ? '<br>' : match);//6
                                            if(espacios > 9){
                                                t = 0;
                                                result = result.replace(/ /g, match => ++t === 7 ? '<br>' : match);//9
                                                if(espacios > 12){
                                                    t = 0;
                                                    result = result.replace(/ /g, match => ++t === 9 ? '<br>' : match);//12
                                                    if(espacios > 15){
                                                        t = 0;
                                                        result = result.replace(/ /g, match => ++t === 11 ? '<br>' : match);//15
                                                        return result;
                                                    } else return result;
                                                } else return result;
                                            } else return result;
                                        } else return result;
                                    } else return data;
                                }
                            },
                            {
                                data: 'CLIENTE'
                            },
                            {
                                data: 'STATUS'
                            },
                            {
                                data: 'ID_TIPO_ACTA_CONSTITUTIVA'
                            },
                            {
                                data: 'SUJETOS_OBLIGADOS'
                            },
                            {
                                data: 'POBLACION_FIJA'
                            },
                            {
                                data: 'POBLACION_FLOTANTE'
                            },
                            {
                                data: 'NUM_EDIFICIOS'
                            },
                            {
                                data: 'NUM_EDIFICIOS_NIVELES'
                            },
                            {
                                data: 'CONSULTOR_NOMBRE'
                            },
                            {
                                data: 'CONSULTOR_CORREO'
                            },
                            {
                                data: 'NUM_REGISTRO'
                            },
                            {
                                data: 'FECHA_INICIO'
                            },
                            {
                                data: 'ID'
                            }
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
                        columnDefs: [
                            {targets: -1,
                                orderable: false,
                                render: function (data, type, full, meta) {
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-proyecto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Proyecto">
                                                <i class="fas fa-edit"></i>
                                            </a>                                       
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-proyecto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar Proyecto">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                                `;
                                    // return `
                                    // <form method='POST' action="./?view=golfhub-gestor-clientes&menu=golfhub-gestor-clientes">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
                                },},
                            { responsivePriority: 10001, targets: 9 },
                            { responsivePriority: 10002, targets: 10 },
                            { responsivePriority: 10003, targets: 11 },
                            
                        ],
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
            this.op_status.selected = '';
            this.actualizar_tabla();
        },
        actualizar_tabla: function(status = "") {
            this.table.destroy();
            this.carga_proyectos(status);
        },
        eliminar_proyecto: function(id) {
            console.log("ok");
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/leconsultoria/proyectos/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proyecto eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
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
        }
    },
});