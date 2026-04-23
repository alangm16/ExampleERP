axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted: function() {
        this.obtenerUsuarios();
        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });
    },
    methods: {
        obtenerUsuarios: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
            .get(GLOBAL_APISERVER + '/private/ecommerce/usuarios/')
            .then(response => {
                let usuarios = response.data.response === "success" ? response.data.data : [];
                console.log("usuarios", response);
                this.table = $('#datatable-usuarios').DataTable({
                    responsive: true,
                    data: usuarios,

                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                    ],
                    columns: [
                        {data: 'ID'},
                        {
                          data: 'NOMBRE',
                          render: function(data, type, full, meta){
                            return`
                              <a href="./?view=ecommerce-usuarios-detalles&menu=ecommerce-usuarios-detalles&id=${full.ID}">
                                ${data}
                              </a>
                              `;
                          }
                        },
                        {data: 'APELLIDO'},
                        {data: 'EMAIL'},
                        {data: 'TELEFONO'}
                     
                    ],
                    order: [],
                    
                    language: {
                        processing:     "Procesando...",
                        search:         "Buscar",
                        lengthMenu:     "Mostrar _MENU_ registros",
                        info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                        infoEmpty:      "No se encontraron subscriptores",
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
                KTApp.unblockPage();
            })
            .catch(function (error) {
                console.log(error);
                KTApp.unblockPage();
            })
        },    
        
    },
});