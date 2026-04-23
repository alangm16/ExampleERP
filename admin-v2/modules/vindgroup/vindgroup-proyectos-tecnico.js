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
                    console.log(id);
                    th.eliminar_proyecto(id);
                }
            });
        });
    },
    methods: {
        carga_proyectos: function (categoria = "", status = "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/proyectos_by_tecnico/?cat=' + categoria + '&status=' + status) 
                .then(response => {
                    console.log(response);
                    let proyectos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-proyectos').DataTable({
                        responsive: true,
                        data: proyectos,
                        columns: [
                            { data: 'NOMBRE',
                                render: function (data, type, full, meta) {
                                    return `<a  href="./?view=vindgroup-detalle-proyecto-palas&id=${full.ID}&nombre_proyecto=${full.NOMBRE}">                                    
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
        resetear_filtros: function() {
            this.op_categoria.selected = '';
            this.op_status.selected = '';
            this.actualizar_tabla();
        },
        actualizar_tabla: function(categoria = "", status = "") {
            this.table.destroy();
            this.carga_proyectos(categoria, status);
        },
        eliminar_proyecto: function(id) {
            console.log("ok");
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/proyecto/', put_data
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