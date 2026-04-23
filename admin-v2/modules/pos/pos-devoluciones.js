axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion : $("#dropdownSucursal").attr("ubicacion"),
        table:"",
        id_tab: null,
        tipo_devolucion:'',
        ver_garantias: true
    },
    mounted: async function() {
        this.id_tab=id_tab;
        let th = this;
        this.obtener_devoluciones();
        $("#datatable-devoluciones").on("click", ".actualiza-garantia", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.actualizaGarantia(id);
        });

        //eliminar cambio
        $("#datatable-devoluciones").on("click", ".borrar-cambio", function() {
            let self_input = $(this);
            let devolucion = $(this)[0];
            let id = $(devolucion).attr("key");
            Swal.fire({
                title: '¿Está seguro de eliminar esta devolución?',
                text: "La devolución ya no estará disponible",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_cambio(id);
                }
              });
        });
        //
        //eliminar garantía
        $("#datatable-devoluciones").on("click", ".borrar-garantia", function() {
            let self_input = $(this);
            let devolucion = $(this)[0];
            let id = $(devolucion).attr("key");
            Swal.fire({
                title: '¿Está seguro de eliminar esta devolución?',
                text: "La devolución ya no estará disponible",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_garantia(id);
                }
              });
        });
        //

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

        document.getElementById('kt_aside_toggle').onclick = () => {
                this.table.fixedHeader.disable();
                this.table.fixedHeader.enable();
        }
    },
    methods: {
        obtener_devoluciones: async function() {
            let th = this;
            let tipo_devolucion = "";
            let txt_colum = "";
            switch(id_tab) {
                case 1:
                    tipo_devolucion = "garantias";
                    txt_colum = "STATUS";
                break;
                case 2:
                    tipo_devolucion = "cambios";
                    txt_colum = "PRODUCTO_NUEVO";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            this.tipo_devolucion=tipo_devolucion;
            //Esta sentencia se utiliza para obtener la url de prueba de la API, siguiendo los parámetros
           //console.log(GLOBAL_APISERVER + '/private/pos/'+tipo_devolucion+'/');
           await axios
                .get(GLOBAL_APISERVER + '/private/pos/'+tipo_devolucion+'/'
                    )
                .then(response => {
                    let devoluciones = response.data.response === "success" ? response.data.data : [];
                    this.devoluciones = devoluciones;
                    this.crear_tabla(devoluciones, txt_colum);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        }, 
        crear_tabla: function(devoluciones, txt_colum) {   
            let ultima_columna = txt_colum;
             this.table = $('#datatable-devoluciones').DataTable({
                        responsive: true,
                        data: devoluciones,
                        columns: [
                            {data: 'IMAGEN', className:"dt-center", render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'NOMBRE', render : function(data, type, row, meta) {
                                return `<span>
                                        <div class="font-weight-bolder font-size-lg mb-0">${data}</div>`;
                            }},
                            {data: 'MOTIVO'},
                            {data: 'CANTIDAD', className:"dt-center"},
                            {data: ultima_columna, className:"dt-center"},
                            {data: 'FECHA_CREACION', className:"dt-center"},
                            {data: 'FECHA_VIEJA', className:"dt-center"},
                            {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                if (ultima_columna == "STATUS") {
                                    return `
                                    <a  key="${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mx-1 actualiza-garantia" data-toggle="tooltip" data-placement="top" data-original-title="Actualizar garantía">
                                        <i class="fas fa-share-square"></i>
                                    </a>
                                    <a  key="${data}" class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1 borrar-garantia" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar garantía">
                                    <i class="fa fa-trash text-danger"></i>
                                     </a>
                                     `; 
                                } else if (ultima_columna == "PRODUCTO_NUEVO") {
                                    return `
                                    <a  key="${data}" class="btn btns-icon btn-light btn-hover-danger btn-sm mx-1 borrar-cambio"  data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cambio">
                                    <i class="fa fa-trash text-danger"></i>
                                    </a>
                                    `;
                                }
                            }},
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
                            infoEmpty: "No se encontraron devoluciones",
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
                            {
                                targets: -1,
                                orderable: false
                            }
                        ],
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-devoluciones').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
        },
        //eliminar cambio
            eliminar_cambio: async function(id) {
            let th = this;
            await axios.delete(`${GLOBAL_APISERVER}/private/pos/devoluciones-cambio/?devolucion=`+id) 
             .then(function(response) {
                if(response.data.response === "success") {
                    Swal.fire('¡Excelente!',"Devolución eliminada",'success').then(function(response){
                            location.reload();
                            });     
                        }
                else {
                    Swal.fire('¡Algo salio mal!',"Por favor intentalo más tarde",'error');
                }
             })
             .catch(function(error){
                 console.log(error);
             });
        },
        //
         //eliminar garantía
            eliminar_garantia: async function(id) {
            let th = this;
            await axios.delete(`${GLOBAL_APISERVER}/private/pos/devoluciones-garantia/?devolucion=`+id) 
             .then(function(response) {
                if(response.data.response === "success") {
                    Swal.fire('¡Excelente!',"Devolución eliminada",'success').then(function(response){
                            location.reload();
                            });     
                        }
                else {
                    Swal.fire('¡Algo salio mal!',"Por favor intentalo más tarde",'error');
                }
             })
             .catch(function(error){
                 console.log(error);
             });
        },
        //
        actualizaGarantia: async function(id_garantia) {
            axios.put(GLOBAL_APISERVER + '/private/pos/status_garantia/?id=' + id_garantia).then(function(response){
                 location.reload();           
            })
        }
    },
});