axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 


var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        table: "",
        errors_inputs: [],
        razonsocial: "",
        rfc: "",
        origen: "",
        tipo: "",
        telefono: "",
        email: "",
        contacto: "",
        credito: "",
        diascredito: "",
        categoria: "",
        descripcion: "",
        marcas: ""
    },
    mounted: function () {
        let th = this;
        this.carga_proveedores();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-proveedores').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        // boton_editar_producto
    },
    methods: {
        agregarProveedor: function(){
            console.log("hola alberto");
            $("#modal-agregar-proveedor").modal("show");
        },
        guardarProveedor: async function (){
            let proveedor = {
                RAZON_SOCIAL: this.razonsocial,
                RFC: this.rfc,
                ORIGEN: this.origen,
                TIPO: this.tipo,
                TELEFONO: this.telefono,
                EMAIL: this.email,
                CONTACTO: this.contacto,
                CREDITO: this.credito,
                DIAS_CREDITO: this.diascredito,
                CATEGORIA: this.categoria,
                DESCRIPCIÓN: this.descripcion,
                MARCAS: this.marcas
            }
            console.log("proveedor", proveedor);
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/insert_nuevo_proveedor/",proveedor)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'El Proveedor se ha agregado con exito',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){                            
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido insertar el proveedor, intenta más tarde',
                        icon: 'error',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    });
                }
            }).catch(error => {
                console.log(error);
            });
        },
        carga_proveedores: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/proveedores/')
                .then(response => {
                    let proveedores = response.data.data;
                    th.proveedores = proveedores;


                    this.table = $('#datatable-proveedores').DataTable({
                        responsive: true,
                        data: proveedores,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'RAZON_SOCIAL'
                            },
                            {
                                data: 'RFC'
                            },
                            {
                                data: 'TELEFONO'
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'CONTACTO'
                            },
                            {
                                data: 'ESTADO_DESEMPENO'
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
                            infoEmpty: "No se encontraron proveedores",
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
                        
                        footerCallback: function (row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(),
                                data;

                            // Remove the formatting to get integer data for summation
                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            // Total over all pages
                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Total over this page
                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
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
            this.carga_proveedores();
        },
    },
});