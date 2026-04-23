axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        errors_inputs: [],
        costo_a_agregar: {TIPO_ENVIO:""},
        op_nuevo_costo: 'nuevo',
    },
    mounted: function () {
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
        
        window.onload = (event) => {
            
            $('[data-toggle="tooltip"]').tooltip();
        }
        let th = this;
        this.cargar_costos();
        
        $("#kt_subheader").on("click", ".agregar-costos", function() {
            th.show_modal_nuevo_costo(0);
        });
        $("#datatable-costos").on("click", ".editar-costos", function() {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_costo(id); 
        });
        $("#datatable-costos").on("click", ".eliminar-costo", function() {
            let costo = $(this)[0];
            let id = $(costo).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El costo de envio ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_costo(id);
                }
            });
        });
    },
    methods: {
        cargar_costos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/ecommerce/costos_envio/')
                .then(response => {
                    let costos = response.data.data;
                    th.costos = costos;

                    this.table = $('#datatable-costos').DataTable({
                        responsive: true,
                        data: costos,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'TIPO_ENVIO'
                            },
                            {
                                data: 'ESTADO'
                            },
                            {
                                data: 'MIN'
                            },
                            {
                                data: 'MAX'
                            },
                            {
                                data: 'COSTO_ENVIO'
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
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron costos",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-costos" key="${data}" data-toggle="tooltip" data-placement="top" trigger="hover focus" data-original-title="Editar costo">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-costo" key="${data}" data-toggle="tooltip" data-placement="top" trigger="hover focus" data-original-title="Eliminar costo">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `
                            },
                        }],
                        footerCallback: function (row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(),
                                data;
                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            
                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de costos)',
                            );
                        },
                    });

                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.cargar_costos();
        },
        show_modal_nuevo_costo: function(id_costos) {
            if (id_costos != 0) {
                $("#modal-nuevo-costo-label").html("Editar costos de envio");
                $("#modal-nuevo-costo").modal("show");
                this.op_nuevo_costo = "existente";
                this.obtener_costos(id_costos);
            } else {
                $("#modal-nuevo-costo-label").html("Agregar costos de envio");
                $("#modal-nuevo-costo").modal("show");
                this.op_nuevo_costo = "nuevo";
                $("#txtTipoEnvio").val("");
                $("#txtEstado").val("");
                $("#txtCantidadMin").val("");
                $("#txtCantidadMax").val("");
                $("#txtCostoEnvio").val("");
                
                this.costo_a_agregar = {TIPO_ENVIO:""};
            }
            KTApp.unblockPage();
        },
        obtener_costos: function(id_costos) {
            axios
                .get( GLOBAL_APISERVER + "/private/ecommerce/costo_envio/?id="+id_costos)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, MIN, MAX, COSTO_ENVIO, TIPO_ENVIO } = response.data.data[0];
                    $("#txtTipoEnvio").val(TIPO_ENVIO);
                    $("#txtCantidadMin").val(MIN);
                    $("#txtCantidadMax").val(MAX);
                    $("#txtCostoEnvio").val(COSTO_ENVIO);
                    $("#txtCostoEnvio").val(COSTO_ENVIO);
                    this.costo_a_agregar.ID = ID;
                    this.costo_a_agregar.MIN = MIN;
                    this.costo_a_agregar.MAX = MAX;
                    this.costo_a_agregar.COSTO_ENVIO = COSTO_ENVIO;
                     this.costo_a_agregar.TIPO_ENVIO = TIPO_ENVIO;

                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_costo: function() {
            let th = this;
            axios
            .get(GLOBAL_APISERVER + '/private/ecommerce/costos_envio/')
            .then(response => {
                let costos = response.data.data;
                let vacio = 0;
                    costos.forEach(ESTADO => {
                        if (ESTADO["ESTADO"]==this.costo_a_agregar.ESTADO){
                            if(ESTADO["ESTADO"]!=null){
                            vacio = vacio+1;}
                            else{vascio = vacio+0;}
                            //return toastr.error("EL costo para ese estado ya existe1"+vacio);
                        }else{
                            vacio = vacio+0;
                            //return toastr.error("Ok"+vacio);
                        }
                    });
                    if (vacio > 0){
                        return toastr.error("EL costo para ese estado ya existe");
                    }else{

                        if(!this.costo_a_agregar.TIPO_ENVIO) return toastr.error("Escribe tipo en envio");
                        //if(!this.costo_a_agregar.MIN) return toastr.error("Escribe la cantidad minima");
                        //if(!this.costo_a_agregar.MAX) return toastr.error("Escribe la cantidad maxima");
                        if(!this.costo_a_agregar.COSTO_ENVIO) return toastr.error("Escribe el costo de envio");
                        //if(!this.costo_a_agregar.ESTADO) return toastr.error("Escribe el estado");

                        if(this.op_nuevo_costo === "existente") {
                            let post_data = {
                                ID: this.costo_a_agregar.ID,
                                MIN: this.costo_a_agregar.MIN,
                                MAX: this.costo_a_agregar.MAX,
                                COSTO_ENVIO: this.costo_a_agregar.COSTO_ENVIO,
                                TIPO_ENVIO: this.costo_a_agregar.TIPO_ENVIO,
                                ESTADO: this.costo_a_agregar.ESTADO
                            }
                            axios
                                .put(GLOBAL_APISERVER + "/private/ecommerce/costo_envio/", post_data)
                                .then(response => {
                                    if(response.data.response === "error"){
                                        return toastr.error(response.data.message);  
                                    } 
                                    Swal.fire("Excelente!","Costo de envio actualizado", "success");
                                    location.reload();
                                })
                                .catch(error => {
                                    console.log(error);
                                })
                        }
                        else if(this.op_nuevo_costo === "nuevo") {
                            let post_data = {
                                MIN: this.costo_a_agregar.MIN,
                                MAX: this.costo_a_agregar.MAX,
                                COSTO_ENVIO: this.costo_a_agregar.COSTO_ENVIO,
                                TIPO_ENVIO: this.costo_a_agregar.TIPO_ENVIO,
                                ESTADO: this.costo_a_agregar.ESTADO
                            }
                            axios
                                .post(GLOBAL_APISERVER + "/private/ecommerce/costo_envio/", post_data)
                                .then(response => {
                                    if(response.data.response === "error"){
                                        return toastr.error(response.data.message);  
                                    } 
                                    Swal.fire("Excelente!","Costo de envio agregado correctamente", "success");
                                    location.reload();
                                })
                                .catch(error => {
                                    console.log(error);
                                })
                        }
                    }
            })
        },
        eliminar_costo: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/ecommerce/eliminar_costo/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Costo de envio eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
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
        }
    },
});
