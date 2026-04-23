axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let id_venta_factura = null;

function handleFactura(id) {
    id_venta_factura = id;
    $('#modal-factura').modal('show');
}

function nuevaDevolucion(id) {
    id_venta_devolucion = id;
    location.href = "./?view=pos-nueva-devolucion&menu=pos-nueva-devolucion&id=" + id_venta_devolucion;
}

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        search: '',
    },
    
    methods: {
        filtrarVentas () {
            if (this.search.trim()) {
                app.ventas_filtradas = app.ventas.filter(venta => {
                    return venta.BANCO?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.NOMBRE.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.NUMERO_ORDEN?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.PAGA_CON?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.PRODUCTOS?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.REFERENCIA?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.TIPO_DE_PAGO?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.TIPO_SERVICIO_ENTREGA?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.FOLIO_BAUCHER?.toLowerCase().includes(this.search.toLowerCase()) ||
                    venta.ID.toLowerCase().includes(this.search.toLowerCase())
                });
            } else {
                app.ventas_filtradas = app.ventas;
            }
            app.table.destroy();
            app.crear_tabla();
            app.tableExcel.destroy();
            app.crear_tablaExcel();
        }
    }
});

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        ventas: [],
        ventas_filtradas: [],
        total_ventas: '',
        categorias: [],
        op_categoria: '',
        table: '',
        tableExcel: '',
        op_tipo_pago: { selected: '' },
        usuario: [],
        vendedor: '',
        factura: {
            id: 0,
            rfc: '',
            nombre: '',
            tipo: '',
            email: '',
            btn_factura: 'Actualizar',
            modal_title: 'Actualizar factura'
        },
        id_instancia
    },
    mounted: async function() {
        let th = this;
        $('#datatable-ventas-excel').hide();
        $("#datatable-ventas").on("click", ".borrar", function() {
            let self_input = $(this);
            let venta = $(this)[0];
            let id = $(venta).attr("key");
            Swal.fire({
                title: '¿Está seguro de eliminar esta venta?',
                text: "La venta ya no se mostrara en los diferentes reportes del punto de venta",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_venta(id);
                }
            });
        });
        $('#datatable-ventas').on('draw.dt', function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
          });
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });

        this.init(); //init will execute at pageload
        this.obtener_ventas();
        this.crear_tabla();
        this.crear_tablaExcel();
        this.obtener_usuarios();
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
            if(id_instancia==45){
                this.tableExcel.button(2).trigger();
            }else{
                this.table.button(2).trigger();
            }
            
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });

        $('#op_categoria').select2({
            placeholder: "Categorías",
            language: {
                "noResults": function(){
                     return "Sin resultados";
                }
            }
        });

        $('#op_categoria').on("change", function (e) {
            this.op_categoria = $(this).val();
        });

        $('#modal-factura').on('show.bs.modal', async function() {
            th.factura.btn_factura = 'Crear';
            th.factura.modal_title = 'Crear factura';
            th.factura.id = null;
            th.factura.rfc = '';
            th.factura.nombre = '';
            th.factura.tipo = '';
            th.factura.email = '';

            for (let i = 0; i < th.ventas.length; i++) {
                if (th.ventas[i].ID == id_venta_factura) {
                    th.factura.id = th.ventas[i].ID_FACTURA;
                    break;
                }
            }

            if (th.factura.id == null)
                return;

            let response = await axios.get(GLOBAL_APISERVER + `/private/pos/factura/${th.factura.id}/`);

            if (response.data.response != 'success') {
                toastr.error('Error al obtener la factura');
                return;
            }

            th.factura.btn_factura = 'Actualizar';
            th.factura.modal_title = 'Actualizar factura';
            th.factura.rfc = response.data.data.RFC;
            th.factura.nombre = response.data.data.NOMBRE;
            th.factura.tipo = response.data.data.TIPO_FACTURA;
            th.factura.email = response.data.data.EMAIL;
        });

        $("#clevercoud-loanding").hide();

        this.obtener_categorias(); 
    },
    methods: {
        init: function() {
            $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
        },
        facturar: async function() {
            let th = this;

            if (th.factura.id == null)
                axios.post(GLOBAL_APISERVER + `/private/pos/factura/`, {
                    RFC: th.factura.rfc,
                    NOMBRE: th.factura.nombre,
                    TIPO_FACTURA: th.factura.tipo,
                    EMAIL: th.factura.email,
                    ID_UBICACION: $("#dropdownSucursal").attr("ubicacion"),
                    ID_VENTA: id_venta_factura
                }).then(function(response) {
                    if (response.data.response == 'success') {
                        toastr.success('Factura creada');
                        $('#modal-factura').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else throw new Error(response.data.response);
                }).catch(() => toastr.error('Error al crear la factura'));

            else
                axios.put(GLOBAL_APISERVER + `/private/pos/factura/all/${th.factura.id}/`, th.factura)
                .then(function(response) {
                    if (response.data.response == 'success') {
                        toastr.success('Factura actualizada');
                        $('#modal-factura').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else throw new Error(response.data.response);
                }).catch(() => toastr.error('Error al actualizar la factura'));
        },
        obtener_ventas: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get(GLOBAL_APISERVER + '/private/pos/ventas_ubi/?ubi=' + $("#dropdownSucursal").attr("ubicacion"))
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let ventas = response.data.data;
                    this.ventas = ventas;
                    this.total_ventas = response.data.total_ventas;
                    this.ventas_filtradas = this.ventas;
                    appSearch.filtrarVentas();
                    //this.crear_tabla(ventas, total_ventas);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtener_usuarios: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/pos/usuarios/')
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");

                    this.usuario = response.data.data;

                })
                .catch(function(error) {
                    console.log(error);
                })

        },
        obtener_categorias:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/productos/categorias/filtrado/')
                .then(response => {
                    this.categorias = response.data.data.filter(function (el) {
                        if(el.CATEGORIA != '') return el.CATEGORIA; 
                    });
                    console.log(this.categorias);
                }).catch(error => {
                    console.log(error);
                });
        },
        crear_tabla: function() {
            let th = this;
            // for (var i = 0; i< ventas.length; i++) {
            //     ventas[i].HORA=ventas[i].FECHA_CREACION.substr(11,18);
            //     ventas[i].FECHA_CREACION = ventas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/'); 
            // }
            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                searching: false,
                pageLength: 50,
                columnDefs: [
                    { responsivePriority: 10001, targets: 7 },
                    { responsivePriority: 10002, targets: 9 },
                
                ],
                data: this.ventas_filtradas,
                dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#total_ventas'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    { data: 'ID', width: "10%" },
                    {
                        data: 'TIPO_DE_PAGO',
                        width: "10%",
                        render: function(data, type, row) {
                            let aux = '';
                            if (data === 'servicio de entrega') {
                                aux = row['TIPO_SERVICIO_ENTREGA'] ? `<br>(${row['TIPO_SERVICIO_ENTREGA']})` : '';
                            } else if (data === 'tarjeta') {
                                aux = row['TIPO_TARJETA'] ? `<br>(${row['TIPO_TARJETA']})` : '';
                            }
                            return data.replace(/\b\w/g, l => l.toUpperCase()) + aux
                        }
                    },
                    { data: 'TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'PAGA_CON', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'CAMBIO', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'FECHA_CREACION',
                        width: "15%",
                        render: function(data, type, row, meta) {
                            row["HORA"] = data.substr(11, 18);
                            data = data.substr(0, 10).split('-').reverse().join('/');
                            return data;
                        }
                    },
                    { data: 'FECHA_CREACION', 
                        render: function(data, type, row, meta) {
                            if (this.id_instancia == 45) {
                                let fecha = new Date(data); 
                                let numberOfMlSeconds = fecha.getTime();
                                let addMlSeconds = 120 * 60000;
                                let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                                
                                return `${newDateObj.toLocaleTimeString()}`;
                            } else {
                                let fecha = new Date(data); 
                                    return `${fecha.toLocaleTimeString()}`;
                            }
                        }
                    },
                    {
                        data: 'PRODUCTOS',
                        render: function(data, type, full, meta) {
                            let productos = JSON.parse(data);
                            let size = productos.length;
                            let productos_template = "";
                            for (let j = 0; j < size; j++) {
                                productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold">${productos[j].CATEGORIA} (${productos[j].SKU}) Cantidad  ${productos[j].CANTIDAD_EN_CARRITO} - $${productos[j].PRECIO_DESCUENTO ? productos[j].PRECIO_DESCUENTO : productos[j].PRECIO}</span></span>`;
                                if (productos[j].NOMBRE_CANAL_VENTA)
                                    productos_template += `<span class="font-weight-bold text-muted font-size-sm"> - Vendido a través del canal de ${productos[j].NOMBRE_CANAL_VENTA}</span>`;
                                productos_template += "<br>";
                                if (productos[j].PRECIO_DESCUENTO) {
                                    productos_template += `<span class="text-dark-75 font-size-sm">Precio: $${productos[j].PRECIO_DESCUENTO}, descuento aplicado: ${productos[j].DESCUENTO} </span>`;
                                    if (j !== size - 1) productos_template += "<br>";
                                }
                            }
                            data = productos_template;
                            return data;
                        }
                    },
                    {
                        data: 'NOMBRE',
                        render: function(data, type, row) {
                            if (row['TOTAL_COMISION'] == null) {
                                return `${data}`;
                            } else {
                                return `${data}
                                <br>
                             <span class="font-weight-bolder text-dark-75 font-size-sm">Comisión:</span>$${row['TOTAL_COMISION']}
                            `;
                            }
                        }
                    },
                    {
                        data: 'PAGO_DIVIDIDO',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let pago_dividido = JSON.parse(data);
                                if (pago_dividido.length === 0) return 'No Aplica';
                                let pago_div_template = "";
                                pago_dividido.forEach((pd) => {
                                    //console.log(pd + row["ID"]);
                                    let text_primary = "";
                                    let text_primary_end = ""
                                    if (th.op_tipo_pago.selected.toUpperCase() === pd.TIPO_DE_PAGO.toUpperCase()) {
                                        text_primary = '<span class="text-primary">';
                                        text_primary_end = "</span>"
                                    }
                                    pago_div_template += `${pd.TIPO_DE_PAGO}: ${text_primary} $${ KTUtil.numberString(Number(pd.PAGO).toFixed(2))} ${text_primary_end} <br>`;
                                });
                                return pago_div_template;
                            } catch (e) {
                                return "Error al procesar el pago dividido";
                            }
                        }
                    },
                    {
                        data: 'BANCO',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let BANCO = data;
                                if (BANCO.length === 0) return 'No Registrado';
                                return BANCO;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'CUENTA',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let CUENTA = data;
                                if (CUENTA.length === 0) return 'No Registrada';
                                return CUENTA;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'REFERENCIA',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let REFERENCIA = data;
                                if (REFERENCIA.length === 0) return 'No Registrada';
                                let referencia_template = REFERENCIA;
                                return referencia_template;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'FOLIO_BAUCHER',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let FOLIO_BAUCHER = data;
                                if (FOLIO_BAUCHER.length === 0) return 'No Registrado';
                                return FOLIO_BAUCHER;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'NUMERO_ORDEN',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let NUMERO_ORDEN = data;
                                if (NUMERO_ORDEN.length === 0) return 'No Registrado';
                                return NUMERO_ORDEN;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'ID',
                        render: function(data, type, row, meta) {
                            if (row.ID_FACTURA == null)
                                return `
                                <a  class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1 borrar" key="${data}" data-toggle="tooltip" data-toggle="tooltip" data-placement="top" trigger="hover focus" data-original-title="Eliminar venta">
                                    <i class="fa fa-trash text-danger"></i>
                                </a>
                                <a class="btn btn-light btn-hover-primary btn-sm mx-1" onclick="handleFactura(${data})">
                                    <i class="fa fa-file-invoice-dollar text-primary"></i>
                                    Crear factura
                                </a>
                                <a class="btn btn-light btn-hover-primary btn-sm mx-1" onclick="nuevaDevolucion(${data})">
                                    <i class="fas fa-exchange-alt text-primary"></i>
                                    Devolución
                                </a>
                            `;
                            else
                                return `
                                <a  class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1 borrar" key="${data}" data-toggle="tooltip" data-placement="top" trigger="hover focus" data-original-title="Eliminar venta">
                                    <i class="fa fa-trash text-danger"></i>
                                </a>
                                <a class="btn btn-light btn-hover-primary btn-sm mx-1" onclick="handleFactura(${data})">
                                    <i class="fa fa-file-invoice-dollar text-primary"></i>
                                    Editar factura
                                </a>
                                <a class="btn btn-light btn-hover-primary btn-sm mx-1" onclick="nuevaDevolucion(${data})">
                                    <i class="fas fa-exchange-alt text-primary"></i>
                                    Devolución
                                </a>
                            `;
                        }
                    }
                ],

                buttons: [
                    'print',
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            columns: ':not(:eq(15))',
                            format: {
                                body: function(data, type, row, meta) {
                                    if (row === 1) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n ');
                                        return valor;
                                    }
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 7) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        //            console.log(valor);
                                        return valor;
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        exportOptions: {
                            format: {
                                body: function(data, type, row, meta) {
                                    if (row === 1) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n ');
                                        return valor;
                                    }
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 7) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll("<br>", "\n")
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 10) {
                                        return '';
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                ],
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

                // footerCallback: function(row, data, start, end, display) {

                //             var column = 2;
                //             var api = this.api(), data;

                //             // Remove the formatting to get integer data for summation
                //             var intVal = function(i) {
                //                 return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                //             };

                //             // Total over all pages
                //             var total = api.column(column,{search: 'applied'}).data().reduce(function(a, b) {
                //                 return intVal(a) + intVal(b);
                //             }, 0);

                //             // Total over this page
                //             var pageTotal = api.column(column, {page: 'current'}).data().reduce(function(a, b) {
                //                 return intVal(a) + intVal(b);
                //             }, 0);

                //             // Update footer
                //             $(api.column(column).footer()).html(
                //                 '$' + KTUtil.numberString(total.toFixed(2)) + '<br/> (Total de Ventas)',
                //                 );
                //             $("#total_ventas").html('<p><span class="font-weight-bolder">Total de Ventas:</span> $' + KTUtil.numberString(total.toFixed(2)) + '</p>');
                // },

            });

            // Date range filter

            // $.fn.dataTableExt.afnFiltering.push(
            //     function( oSettings, aData, iDataIndex ) {
            //         // Obtener valores de Filtro Fecha
            //         let dateIni = $("input[name='start']").val().split("/");
            //         let dateFin = $("input[name='end']").val().split("/");

            //         // Obtener valor de tiipo_de pago_filtro
            //         let tipo_pago_filtro = $('select[name=tipo_pago_filtro] option').filter(':selected').val();

            //         if(dateIni.length > 1 && dateFin.length > 1){
            //             dateIni = new Date(dateIni[2], dateIni[1], dateIni[0]);
            //             dateFin = new Date(dateFin[2], dateFin[1], dateFin[0]);
            //         }else{
            //             dateIni = "";
            //             dateFin = "";
            //         }

            //         let indexColFecha = 5;
            //         let indexColTipoPago = 1;

            //         let dateCol = aData[indexColFecha];
            //         let from = dateCol.split("/");
            //         dateCol = new Date(from[2], from[1], from[0]);

            //         let dateColTipoPago = aData[indexColTipoPago];

            //         // Todos los filtros vacios
            //         if (dateIni === "" && dateFin === "" && tipo_pago_filtro === "") return true;

            //         // Solo filtro de Fechas
            //         if (dateIni !== "" && dateFin !== "" && tipo_pago_filtro === "") {
            //             return dateCol.getTime() >= dateIni.getTime() && dateCol.getTime() <= dateFin.getTime() ;
            //         }

            //         // Solo filtro de tipo de pago
            //         if (dateIni === "" && dateFin === "" && tipo_pago_filtro !== "") {
            //             return dateColTipoPago.trim() === tipo_pago_filtro ;
            //         }

            //         // Ambos filtros de Fecha y Tipo de Pago
            //         return dateCol.getTime() >= dateIni.getTime() && dateCol.getTime() <= dateFin.getTime() && dateColTipoPago.trim() === tipo_pago_filtro ;
            //     }
            // );
            if (!this.total_ventas) this.total_ventas = 0;
            $("#total_ventas").html('<p style="margin-top:16px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_ventas) + '</p>');
        },
        crear_tablaExcel: function() {
            let th = this;
            let ventasExcel = [];
            
            if(this.ventas_filtradas){
                this.ventas_filtradas.forEach(venta => {
                    let products = JSON.parse(venta.PRODUCTOS);
                    products.forEach(product => {
                      let newRow = { ...venta, PRODUCTOS: product };
                      ventasExcel.push(newRow);
                    });
                });
            }
            this.tableExcel = $('#datatable-ventas-excel').DataTable({
                searching: false,
                paging: false,
                info: false,
                columnDefs: [],
                data: ventasExcel,
                columns: [
                    { data: 'ID'},
                    {
                        data: 'TIPO_DE_PAGO',
                        render: function(data, type, row) {
                            let aux = '';
                            if (data === 'servicio de entrega') {
                                aux = row['TIPO_SERVICIO_ENTREGA'] ? ` (${row['TIPO_SERVICIO_ENTREGA']})` : '';
                            } else if (data === 'tarjeta') {
                                aux = row['TIPO_TARJETA'] ? ` (${row['TIPO_TARJETA']})` : '';
                            }
                            return data.replace(/\b\w/g, l => l.toUpperCase()) + aux
                        }
                    },
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        return data.CATEGORIA ? data.CATEGORIA : '';
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        if(data.CARACTERISTICAS!=[] && data.CARACTERISTICAS){
                            let caracteristicas = JSON.parse(data.CARACTERISTICAS);
                            subcategoria = caracteristicas.SUBCATEGORIA;
                            return subcategoria ? subcategoria : '';
                        }else{
                            return '';
                        }
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        if(data.CARACTERISTICAS!=[] && data.CARACTERISTICAS){
                            let caracteristicas = JSON.parse(data.CARACTERISTICAS);
                            segmento = caracteristicas.SEGMENTO;
                            return segmento ? segmento : '';
                            
                        }else{
                            return '';
                        }
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        if(data.CARACTERISTICAS!=[] && data.CARACTERISTICAS){
                            let caracteristicas = JSON.parse(data.CARACTERISTICAS);
                            subsegmento = caracteristicas.SUBSEGMENTO;
                            return subsegmento ? subsegmento : '';
                        }else{
                            return '';
                        }
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        let precioProd = data.PRECIO_DESCUENTO ? data.PRECIO_DESCUENTO : data.PRECIO;
                        let totalProd = precioProd * data.CANTIDAD_EN_CARRITO;
                        return '$' + totalProd;
                    }},
                    { data: 'PAGA_CON', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'CAMBIO', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'FECHA_CREACION',
                        width: "15%",
                        render: function(data, type, row, meta) {
                            row["HORA"] = data.substr(11, 18);
                            data = data.substr(0, 10).split('-').reverse().join('/');
                            return data;
                        }
                    },
                    { data: 'FECHA_CREACION', 
                        render: function(data, type, row, meta) {
                            if (this.id_instancia == 45) {
                                let fecha = new Date(data); 
                                let numberOfMlSeconds = fecha.getTime();
                                let addMlSeconds = 120 * 60000;
                                let newDateObj = new Date(numberOfMlSeconds - addMlSeconds);
                                
                                return `${newDateObj.toLocaleTimeString()}`;
                            } else {
                                let fecha = new Date(data); 
                                    return `${fecha.toLocaleTimeString()}`;
                            }
                        }
                    },
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        return data.CANTIDAD_EN_CARRITO;
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        return data.SKU ? data.SKU : '';
                    }},
                    { data: 'PRODUCTOS', render: function(data, type, row) {
                        return data.NOMBRE;
                    }},
                    {data: 'NOMBRE'},
                    {
                        data: 'PAGO_DIVIDIDO',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let pago_dividido = JSON.parse(data);
                                if (pago_dividido.length === 0) return 'No Aplica';
                                let pago_div_template = "";
                                pago_dividido.forEach((pd) => {
                                    pago_div_template += `${pd.TIPO_DE_PAGO}: $${ KTUtil.numberString(Number(pd.PAGO).toFixed(2))} `;
                                });
                                return pago_div_template;
                            } catch (e) {
                                return "Error al procesar el pago dividido";
                            }
                        }
                    },
                    {
                        data: 'BANCO',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let BANCO = data;
                                if (BANCO.length === 0) return 'No Registrado';
                                return BANCO;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'CUENTA',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let CUENTA = data;
                                if (CUENTA.length === 0) return 'No Registrada';
                                return CUENTA;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'REFERENCIA',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let REFERENCIA = data;
                                if (REFERENCIA.length === 0) return 'No Registrada';
                                let referencia_template = REFERENCIA;
                                return referencia_template;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'FOLIO_BAUCHER',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let FOLIO_BAUCHER = data;
                                if (FOLIO_BAUCHER.length === 0) return 'No Registrado';
                                return FOLIO_BAUCHER;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                    {
                        data: 'NUMERO_ORDEN',
                        render: function(data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let NUMERO_ORDEN = data;
                                if (NUMERO_ORDEN.length === 0) return 'No Registrado';
                                return NUMERO_ORDEN;
                            } catch (e) {
                                return "No se encontro";
                            }
                        }
                    },
                ],

                buttons: [
                    'print',
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            format: {
                                body: function(data, type, row, meta) {
                                    return data;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        exportOptions: {
                            format: {
                                body: function(data, type, row, meta) {
                                    return data;
                                }
                            }
                        }
                    },
                ],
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
            });

        },
        obtener_ventas_filtros: function() {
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

            $('#op_categoria').val() != null ? this.op_categoria = $('#op_categoria').val() : this.op_categoria = "";
            // console.log(this.op_categoria);

            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/ventas/filtros/?fecha_inicial=' + fecha_inicial + "&ubi=" + $("#dropdownSucursal").attr("ubicacion") +
                    '&fecha_final=' + fecha_final +
                    '&tipo_pago=' + this.op_tipo_pago.selected +
                    '&usuario=' + this.vendedor + 
                    '&cat=' + this.op_categoria
                )
                .then(response => {
                    /* console.log(response); */
                    if (response.response === "error") toastr.error("Algo salio mal!");
                    this.busqueda_av_alert = true;
                    /* console.log(response); */
                    this.ventas = response.data.data;;
                    this.total_ventas = response.data.total_ventas;

                    console.log(this.ventas); 
                    // this.table.clear();
                    // this.table.destroy();
                    // this.crear_tabla(this.ventas, total_ventas);
                    appSearch.filtrarVentas();
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        eliminar_venta: async function(id) {
            let th = this;
            await axios.delete(`${GLOBAL_APISERVER}/private/pos/venta/?venta=` + id)
                .then(function(response) {
                    if (response.data.response === "success") {
                        Swal.fire('¡Excelente!', "Venta Eliminada", 'success').then((result) => {
                            th.obtener_ventas_filtros();
                        });
                    } else {
                        Swal.fire('¡Algo salio mal!', "Por favor intentalo más tarde", 'error');
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
        },

        resetear_filtros: function() {
            $('#op_categoria').val(null).trigger('change');
            this.op_categoria = '';
            this.vendedor = '';
            this.op_tipo_pago.selected = '';
            ///calendar text fields reset
            const ahora = new Date(Date.now());
            var ahoradatestring = ('0' + ahora.getDate()).slice(-2) + '/' + ('0' + (ahora.getMonth() + 1)).slice(-2) + '/' + ahora.getFullYear();
            $("input[name='fecha_inicial']").val(ahoradatestring);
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
            appSearch.search = '';
            ///other components reset
            //this.table.clear();
            //this.table.destroy();
            this.obtener_ventas();
        },
    },
})
