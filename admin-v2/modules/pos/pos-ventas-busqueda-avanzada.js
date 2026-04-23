axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        ventas: [],
        busqueda_av_alert: false,
        table: '',
        proveedores: [],
        editoriales: [],
        op_editorial: '',
        op_proveedor: '',
    },
    mounted: function() {
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });
        this.obtener_ventas_default();
        this.obtener_proveedores();
        this.obtener_editoriales();

        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#op_proveedor').select2({
            placeholder: "Selecciona un provedor",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });

        $('#op_proveedor').on("change", function (e) {
            this.op_proveedor = $(this).val();
        });

        $('#op_editorial').select2({
        placeholder: "Selecciona una editorial",
        language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });

        $('#op_editorial').on("change", function (e) {
            this.op_editorial = $(this).val();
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
        obtener_ventas_default: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            const now = new Date(Date.now());
            const thirtydays = new Date(now - 1000 * 60 * 60 * 24 * 182);
            debugger; 
            var nowdate = now.toISOString().substring(0,10);
            var thirtydate = thirtydays.toISOString().substring(0,10);
            var nowstring = ('0' + now.getDate()).slice(-2) + '/' + ('0' + (now.getMonth() + 1)).slice(-2) + '/' + now.getFullYear();
            var thirtystring = ('0' + thirtydays.getDate()).slice(-2) + '/' + ('0' + (thirtydays.getMonth() + 1)).slice(-2) + '/' + thirtydays.getFullYear();
            $("input[name='fecha_inicial']").val(thirtystring);
            $("input[name='fecha_final']").val(nowstring);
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
            axios
                .get(GLOBAL_APISERVER + "/private/pos/ventas/filtros/?editorial=&proveedor=" +
                    "&fecha_inicial=" + thirtydate + "&fecha_final=" + nowdate +
                    "&ubi=" + $("#dropdownSucursal").attr("ubicacion"))
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let ventas = response.data.data;
                    console.log(ventas);
                    let total_ventas = response.data.total_ventas;
                    this.crear_tabla(ventas, total_ventas);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
            
        },
        crear_tabla: function(ventas, total_ventas) {
            let th = this;
            for (var i = 0; i < ventas.length; i++) {
                ventas[i].FECHA_CREACION = ventas[i].FECHA_CREACION.substr(0, 10).split('-').reverse().join('/');
            }

            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                pageLength: 50,
                data: ventas,
                dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#total_ventas'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    { data: 'ID_VENTA' },
                    {
                        data: 'TIPO_DE_PAGO',
                        render: function(data) {
                            return data.replace(/\b\w/g, l => l.toUpperCase())
                        }
                    },
                    {
                        data: 'NOMBRE',
                        width: "40%",
                        render: function(data, type, row, meta) {
                            return `
                            <span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">
                            ${data.replace(/\b\w/g, l => l.toUpperCase())}</span>
                        `;
                        }
                    },
                    { data: 'SKU' },
                    { data: 'PRECIO', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'CANTIDAD' },
                    { data: 'FECHA' },
                    { data: 'USUARIO' },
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
            if (!total_ventas) total_ventas = 0;
            $("#total_ventas").html('<p style="margin-top:16px"><span class="font-weight-bolder">Total de Ventas:</span> $' + KTUtil.numberString(total_ventas) + '</p>');
        },
        obtener_proveedores: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/proveedores/')
                .then(response => {
                    if (response.response === "error") return;
                    this.proveedores = response.data.data;
                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        obtener_editoriales: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/editoriales/')
                .then(response => {
                    if (response.response === "error") return;
                    this.editoriales = response.data.data;
                })
                .catch(function(error) {
                    console.log(error);
                })
        },


        hacer_busqueda_filtros: function() {
            this.table.destroy();
            this.obtener_ventas_filtros();
        },

        obtener_ventas_filtros: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
            let fecha_final = $("input[name='fecha_final']").val().split("/");

            if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';;
            } else {
                fecha_inicial = "";
                fecha_final = "";
            }

            let sel_edi = $('#op_editorial').val();
            let sel_pro = $('#op_proveedor').val();

            console.log(sel_edi);
            console.log(sel_pro);
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/ventas/filtros/?editorial=' + sel_edi +
                    '&proveedor=' + sel_pro +
                    '&fecha_inicial=' + fecha_inicial +
                    '&fecha_final=' + fecha_final +
                    '&ubi=' + $("#dropdownSucursal").attr("ubicacion")
                )
                .then(response => {
                    //console.log(response)
                    if (response.response === "error") toastr.error("Algo salio mal!");
                    this.busqueda_av_alert = true;
                    let ventas = response.data.data;
                    let total_ventas = response.data.total_ventas;
                    console.log(ventas);
                    this.crear_tabla(ventas, total_ventas);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        resetear_filtros: function() {
            $('#op_proveedor').val(null).trigger('change');
            $('#op_editorial').val(null).trigger('change');
            ///calendar text fields reset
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
            this.table.destroy();
            this.obtener_ventas_default();
        }
    },
})