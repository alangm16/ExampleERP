axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {


        instancia: '',
        ubicacion_destino: 'default',
        ubicacion: $("#dropdownSucursal").attr("ubicacion"),
        table:"",
        proveedores: [],
        editoriales: [],
        op_categoria: {selected: ''},
        op_proveedor: {selected: ''},
        op_editorial: {selected: ''},



     
        
       
      
    },
    mounted:function() {
        
        let th = this;
        this.obtener_productos();
        this.init();
       
        $('#datatable-productos').on("click", ".eliminar-producto", function() {
            let self_input = $(this);
            let producto = $(this)[0];
            let id = $(producto).attr("productoId");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El producto ya no estará disponible para vender ni aparecerá en el catalogo de productos",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminarlo!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.eliminar_producto(id);
                    }
                });
        });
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

        init: function () {
            if (KTUtil.isRTL()) {
                arrows = {
                    leftArrow: '<i class="la la-angle-right"></i>',
                    rightArrow: '<i class="la la-angle-left"></i>',
                };
            } else {
                arrows = {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                };
            }
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/ubicaciones_user/')
                .then((response) => {
                    if (typeof response.data.data === 'undefined') {
                        if (typeof this.ubicacion != 'undefined') {
                            location.replace(
                                './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=0'
                            );
                        }
                        Swal.fire(
                            '¡Atención!',
                            'Contacta a tu administrador para asignarte sucursales',
                            'warning'
                        );
                    } else {
                        if (!this.ubicacion) {
                            if (response.data.data.length > 1) {
                                $('#modal-permisos-a-ubicacion').modal('show');
                            } else {
                                location.replace(
                                    './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=' +
                                        response.data.data[0]['ID']
                                );
                            }
                        }
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },


        obtener_productos: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/inventario_agotar/'
                    +'?ubi=' + this.ubicacion
                    )
                .then(response => { 
                    console.log(response);
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        data: productos,
                       
                        columns: [
                            {data: 'IMAGEN', width: "10%", render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'SKU', width: "10%", className: "dt-left"},
                            {data: 'NOMBRE', width: "15%"},
                            {data: 'CATEGORIA'},
                            {data: 'PRECIO', render : function(data){
                                return '$'+data
                            }},
                            {data: 'CANTIDAD', className: "dt-center" },
                            {data: 'ID_PRODUCTO'}, 
                        
                           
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
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de venta",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [
							{
								targets: -1,
								orderable: false,
								render: function(data, type, full, meta) { 
									return `
                                    <a href="./?view=inventario-producto&menu=inventario-producto&id_producto=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar producto">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-producto" productoId="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar producto">
                                        <i class="fas fa-trash"></i>
                                    </a>
									`;
								},
							}
						],
                        
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-productos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        eliminar_producto: function(id) {
            axios
                .delete(GLOBAL_APISERVER + '/private/inventario/producto/?id='+id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Eliminado!", "El producto fue eliminado", "success");
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        
    },
});