axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let id_venta_factura = null;

function handleFactura(id) {
    id_venta_factura = id;
    $('#modal-factura').modal('show');
}



var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        ventas: [],
        categorias: [],
        op_categoria: '',
        table: '',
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
        //this.obtener_usuarios();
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


        $("#clevercoud-loanding").hide();

        //this.obtener_categorias(); 
    },
    methods: {
        init: function() {
            $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
        },

        obtener_ventas: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get(GLOBAL_APISERVER + '/private/ecommerce/ecommerce_reporte/')
                .then(response => {
                    console.log("ventas", response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let ventas = response.data.data;
                    this.ventas = ventas;
                    let total_ventas = response.data.total_ventas;
                    this.crear_tabla(ventas, total_ventas);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla: function(ventas, total_ventas) {
            let th = this;
            // for (var i = 0; i< ventas.length; i++) {
            //     ventas[i].HORA=ventas[i].FECHA_CREACION.substr(11,18);
            //     ventas[i].FECHA_CREACION = ventas[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/'); 
            // }
            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                pageLength: 50,
                columnDefs: [
                    { responsivePriority: 10001, targets: 5 },
                    /* { responsivePriority: 10002, targets: 7 } */
                ],
                data: ventas,
                dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#total_ventas'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    { 
                      data: 'ID', 
                      width: "10%",
                      render: function(data, type, full, meta){
                        return /* html */`
                            <a href="./?view=ecommerce-orden-detalles&menu=ecommerce-ordenes&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Ver Detalles">
                                ${data}
                            </a>
                            `;
                    } 
                    },
                    {
                        data: 'PAGO_CON',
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
                    { data: 'PRODUCTOS',
                        render: function(data, type, row) {
                            let precio = 0.0;
                            let prods = JSON.parse(data);
                            for(prod of prods){
                                precio += parseFloat(prod.PRECIO) * parseInt(prod.CANTIDAD);
                            }
                            return th.$options.filters.divisa(precio);
                        } 
                    },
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
                            if (this.id_instancia == 23) {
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
                                productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold"> Cantidad  ${productos[j].CANTIDAD} - $${productos[j].PRECIO}</span></span><br>`;
                            }
                            data = productos_template;
                            return data;
                        }
                    },
                    {
                        data: 'NOMBRE',
                        render: function(data, type, row) {
                            return `${data}`;
                            /* if (row['TOTAL_COMISION'] == null) {
                                return `${data}`;
                            } else {
                                return `${data}
                                <br>
                             <span class="font-weight-bolder text-dark-75 font-size-sm">Comisión:</span>$${row['TOTAL_COMISION']}
                            `;
                            } */
                        }
                    }

                ],

                buttons: [
                    'print',
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            format: {
                                body: function(data, type, row, meta) {
                                    if (row === 1) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n ');
                                        return valor;
                                    }
                                    /* if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    } */
                                    if (row === 5) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        //            console.log(valor);
                                        return valor;
                                    }
                                    /* if (row === 10) {
                                        return '';
                                    } */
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
                                    /* if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    } */
                                    if (row === 5) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll("<br>", "\n")
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    /* if (row === 10) {
                                        return '';
                                    } */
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
                    emptyTable: "No se encontraron registros de ventas",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },

             });  
            if (!total_ventas) total_ventas = 0;
            $("#total_ventas").html('<p style="margin-top:16px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(total_ventas) + '</p>');
        },
        ventas_hoy: function () {
          let date = new Date().toLocaleDateString();
          $("input[name='fecha_inicial']").val(date);
          $("input[name='fecha_final']").val(date);
          console.log(date);
          this.obtener_ventas_filtros();
          // let fecha_final = $("input[name='fecha_final']").val().split("/");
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
                    GLOBAL_APISERVER + '/private/ecommerce/ecommerce_reporte/filtros/?fecha_inicial=' + fecha_inicial + '&fecha_final=' + fecha_final
                    //+'&tipo_pago=' + this.op_tipo_pago.selected
                    //+'&usuario=' + this.vendedor
                    //+'&cat=' + this.op_categoria
                )
                .then(response => {
                    console.log("ventas filtradas", response);
                    if (response.response === "error") toastr.error("Algo salio mal!");
                    this.busqueda_av_alert = true;
                    /* console.log(response); */
                    this.ventas = response.data.data;;
                    let total_ventas = response.data.total_ventas;

                    console.log(this.ventas); 
                    this.table.clear();
                    this.table.destroy();
                    this.crear_tabla(this.ventas, total_ventas);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        /*eliminar_venta: async function(id) {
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
        },*/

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
            ///other components reset
            this.table.clear();
            this.table.destroy();
            this.obtener_ventas();
        }
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        }
    }
})