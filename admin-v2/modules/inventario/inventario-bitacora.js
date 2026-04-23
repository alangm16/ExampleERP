axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion : $("#dropdownSucursal").attr("ubicacion"),
        id_ubicacion,
        id_producto,
        table: '',
        registros_bitacora: [],
        op_tipo_movimiento: { selected: '' },
        movimientos_bitacora: [],
        op_proveedor: '',
    },
    mounted: async function() {
        this.init();
        this.obtener_movimientos();
        this.obtener_datos_bitacora();

        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });

        $('#op_proveedor').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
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

        
        obtener_datos_bitacora: function () {

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            let th = this;
            let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
            let fecha_final = $("input[name='fecha_final']").val().split("/");

            if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';
            } else {
                fecha_inicial = "";
                fecha_final = "";
            }

            let aux_ubi = this.id_ubicacion ? this.id_ubicacion : this.ubicacion;

            //Verifica si recibimos un producto
            if(this.id_producto) {
                fecha_inicial = "";
                fecha_final = "";
                aux_pro = '&id_pro=' + this.id_producto; 
                const ahora = new Date(Date.now());
                const hacecincodias = new Date(ahora - 1000 * 60 * 60 * 24 * 5);
                var ahoradatestring = ('0' + ahora.getDate()).slice(-2) + '/' + ('0' + (ahora.getMonth() + 1)).slice(-2) + '/' + ahora.getFullYear();
                var hacecincodiasdatestring = ('0' + hacecincodias.getDate()).slice(-2) + '/' + ('0' + (hacecincodias.getMonth() + 1)).slice(-2) + '/' + hacecincodias.getFullYear();
                $("input[name='fecha_inicial']").val(hacecincodiasdatestring);
                $("input[name='fecha_final']").val(ahoradatestring);
                ///calendar table reset
                $('#rango_fechas').datepicker("destroy");
                $('#rango_fechas').datepicker({
                    todayHighlight: true,
                    templates: {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>',
                    },
                    format: 'dd/mm/yyyy',
                });
            } else {
                aux_pro = ""; 
            } 
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/bitacora/'
                        +'?ubi=' 
                        + aux_ubi + aux_pro 
                        + '&fecha_inicial=' + fecha_inicial 
                        + '&fecha_final=' + fecha_final)
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let datos = response.data.data;
                    this.registros_bitacora = datos;
                    this.crear_tabla(datos);
                    KTApp.unblockPage();
                    //Funciones para exportar
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                }); 
        },
        crear_tabla:function(datos) {
            this.table = $('#datatable-bitacora').DataTable({
                responsive: true, 
                data: datos,
                order: [[1, "desc"]],
                columns: [
                    {data: 'CONCEPTO', width: "30%", render: function (data, type, row) {
                    return `<span><div class="font-weight-bolder">${data}</div>`;
                    }},
                    {data: 'IMAGEN',  width: "30%", render: function (data, type, row) {
                        if(data === null){
                            return `
                                <div class="d-flex align-items-center">                             
                                    <div class="symbol symbol-40 symbol-sm flex-shrink-0">                                  
                                        <img src="assets/media/clever/no-image.png" alt="Sin imágen">
                                    </div>                              
                                    <div class="ml-4">                                  
                                        <p class="text-dark-75 font-weight-bolder font-size-lg mb-0">${row['NOMBRE_PRODUCTO']}</p>   
                                        <p class="text-muted font-weight-bold">${row['SKU']}</p>                               
                                    </div>                          
                                </div>
                            `;
                        }
                        else{
                            return `
                                <div class="d-flex align-items-center">                             
                                    <div class="symbol symbol-40 symbol-sm flex-shrink-0">                                  
                                        <img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen">
                                    </div>                              
                                    <div class="ml-4">                                  
                                        <div class="text-dark-75 font-weight-bolder font-size-lg mb-0">${row['NOMBRE_PRODUCTO']}</div>                                    
                                        <p class="text-muted font-weight-bold">${row['SKU']}</p>
                                    </div>                          
                                </div>
                            `;
                        }
                    }},
                    {data: 'CANTIDAD_NUEVA',  width: "15%", render: function (data, type, row) {
                    return `<div class="ml-4">                                  
                                <div class="font-weight-bolder">Actual: ${data}</div>                                    
                                <p class="text-muted font-weight-bold ">Anterior: ${row['CANTIDAD_ANTERIOR']}</p>
                            </div>`;
                    }},
                    {data: 'CANTIDAD_NUEVA',  width: "15%", render: function (data, type, row) {
                        let cant_nueva = parseInt(data); 
                        let cant_ant = parseInt(row['CANTIDAD_ANTERIOR']); 

                        if(cant_ant > cant_nueva) {
                            return `<div class="font-weight-bolder">${cant_ant - cant_nueva}</div>`;
                        } else if (cant_ant < cant_nueva) {
                            return `<div class="font-weight-bolder">${cant_nueva - cant_ant}</div>`;
                        } else if (cant_ant == cant_nueva) {
                            return `<div class="font-weight-bolder">${cant_nueva}</div>`;
                        }
                    }},
                    {data: 'FECHA_CREACION', width: "10%", render: function (data, type, row) {
                        //Valida si la instancia es huaraches
                        if (row['ID_INSTANCIA'] == 45) {
                            let fecha = new Date(data); 
                            let numberOfMlSeconds = fecha.getTime();
                            let addMlSeconds = 120 * 60000;
                            let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                            
                            return `<div class="ml-4 text-center">        
                                    <p class="font-weight-bolder text-primary mb-0">${fecha.toLocaleDateString()}<br>${newDateObj.toLocaleTimeString()}</p>
                                </div>`;
                        } else {
                            let fecha = new Date(data); 
                            return `<div class="ml-4 text-center">        
                                    <p class="font-weight-bolder text-primary mb-0">${fecha.toLocaleDateString()}<br>${fecha.toLocaleTimeString()}</p>
                                </div>`;
                        }
                    }},
                    {data: 'NOMBRE'},
                    {data: 'NOMBRE_ARCHIVO', render: function (data, type, row) {
                    if(data) return `
                        <a class="btn btn-sm btn-default btn-text-primary btn-hover-primary btn-icon mr-2" href="${GLOBAL_REPOSERVER}/bulk_insert/inventario/productos/${data}" target="_blank">
                            <i class="fa fa-download text-primary"></i>
                        </a>
                    `;
                    return '';
                    }}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                pageLength: 50,
                order: [],
                language: {
                    processing: "Buscando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron ventas",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de venta",
                    emptyTable: "No se encontraron registros de venta",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                footerCallback: function(row, data, start, end, display) {
                    var column = 2;
                    var api = this.api(), data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                    };

                    // Total over all pages
                    var total = api.column(column).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Total over this page
                    var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Update footer
                    $(api.column(column).footer()).html(
                        '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                        );
                        },
                    });
        },
        obtener_bitacora_filtros: function() {

            let movimiento = $('#op_proveedor').val();

            if(movimiento==null) {
                Swal.fire({
                title: 'Selecciona un movimiento',
                icon: 'warning',
                confirmButtonText: 'Aceptar',
                }); 
            } else {
                KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

                let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
                let fecha_final = $("input[name='fecha_final']").val().split("/");

                if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                    fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                    fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';
                } else {
                    fecha_inicial = "";
                    fecha_final = "";
                }

                let aux_ubi = this.id_ubicacion ? this.id_ubicacion : this.ubicacion;

                //Verifica si recibimos un producto
                if(this.id_producto) {
                    fecha_inicial = "";
                    fecha_final = "";
                    aux_pro = '&id_pro=' + this.id_producto; 
                } else {
                    aux_pro = ""; 
                }

                axios
                    .get(GLOBAL_APISERVER + '/private/inventario/bitacora/'
                            +'?ubi=' 
                            + aux_ubi + aux_pro 
                            + '&fecha_inicial=' + fecha_inicial 
                            + '&fecha_final=' + fecha_final
                            +'&tipo_movimiento=' + movimiento)
                    .then(response => {
                        if (response.response === "error") toastr.error("Algo salio mal!");
                        let datos_filter = response.data.data;
                        // console.log(datos_filter); 
                        this.table.clear(); 
                        this.table.destroy();
                        this.registros_bitacora = datos_filter;
                        this.crear_tabla(datos_filter);
                        KTApp.unblockPage();
                    })
                    .catch(function(error) {
                        console.log(error);
                        KTApp.unblockPage();
                    })
                }
        },
        recargar: function() {
            location.reload();
        },
        obtener_movimientos: function() {
            axios
                axios
                .get(GLOBAL_APISERVER + '/private/inventario/bitacora/conceptos/')
                .then(response => {
                    this.movimientos_bitacora = response.data.data;
                    // console.log(this.movimientos_bitacora);
                }).catch(error => {
                    console.log(error);
                });

        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.obtener_datos_bitacora();
        },
    }
});