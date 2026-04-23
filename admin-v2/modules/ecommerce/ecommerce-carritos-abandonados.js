axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        id_tab: null,
        table: '',
        productos:''
    },
    mounted: async function() {
        this.id_tab = id_tab;

        let th= this;
        this.obtener_carritos();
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
        $("#clevercloud-loading").hide();
         $('[data-toggle="tooltip"]').tooltip();
    },
    methods:{
        obtener_carritos: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios
            .get(GLOBAL_APISERVER + "/private/ecommerce/ordenes/creadas/")
            .then(response => { 
                    //console.log(response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    response.data.data.forEach( function(valor, indice, array) {
                        let productos= JSON.parse(valor.PRODUCTOS);
                        let total= 0;
                        let nombre= valor.NOMBRE +" "+ valor.APELLIDOS;
                        productos.forEach( function(valor, indice, array) {
                        total += parseFloat(valor.PRECIO * valor.CANTIDAD);
                         });
                         const totalProductos={ TOTAL : total };
                          const nombreCompleto={ NOMBRE : nombre };
                         response.data.data[indice]=Object.assign(response.data.data[indice],nombreCompleto,totalProductos);
                    });
                     let carritos = response.data.data; 
                    //console.log(carritos);
                    this.crear_tabla(carritos);
                    KTApp.unblockPage();
                })
            .catch(function (error) {
                console.log(error);
                KTApp.unblockPage();
            })
        },
        crear_tabla: function(carritos) {
            let th= this;
            this.table = $('#datatable-carritos').DataTable({
                responsive: true,
                data: carritos,
                columns: [
                {data: 'ID', width:"5%"},
                {data: 'NOMBRE'},
                {data: 'EMAIL'},
                {data: 'FECHA_CREACION'},
                {data: 'TOTAL',render: $.fn.dataTable.render.number( ',', '.', 2, '$' )
            },

                {data: 'ID'},
                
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
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron carritos abandonados",
                    emptyTable:     "No se encontraron carritos abandonados",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                  columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<a href="./?view=ecommerce-orden-detalles&menu=ecommerce-carritos-abandonados&id=${data}" 
                            class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" 
                            data-placement="top" data-original-title="Detalles">
                            <i class="far fa-list-alt"></i>
                            </a>
                            `;
                        },
                    }
                ],

            });
           
            $('[data-toggle="tooltip"]').tooltip();
        }
    }
})

