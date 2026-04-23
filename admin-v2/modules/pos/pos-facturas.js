axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let id_factura_selected = 0;

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        facturas: [],
        table: '',
        categorias: [],
        opcategoria: '',
        factura_selected: {},
        filtros: {
            dates: {
                start: '',
                end: ''
            },
            status: '',
        }
    },
    mounted:  function(){
        this.init(); //init will execute at pageload
        this.obtener_facturas();
        this.obtener_categorias();

        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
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
        $('#modal_factura').on('show.bs.modal', () => {
            for (let i = 0; i < this.facturas.length; i++) {
                if (this.facturas[i].ID == id_factura_selected) {
                    this.factura_selected = this.facturas[i];
                    break;
                }
            }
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
            this.opcategoria = $(this).val();
        });
    },
    methods:{
        init:function(){
        },
        obtener_facturas:function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            axios
                .get(GLOBAL_APISERVER + '/private/pos/factura/?ubi=' + $("#dropdownSucursal").attr("ubicacion"))
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    this.facturas = response.data.data;
                    console.log(this.facturas);
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla: function(data) {
            this.table = $('#datatable-facturas').DataTable({
                responsive: true,
                pageLength: 50,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 4 },
                    { responsivePriority: 3, targets: 2 },
                    { responsivePriority: 4, targets: 3 },
                    { responsivePriority: 5, targets: 1 },
                    { responsivePriority: 6, targets: 5 },
                    { responsivePriority: 7, targets: 6 },
                    { responsivePriority: 8, targets: 7 },
                    { responsivePriority: 9, targets: 8 }
                ],
                data: data,
                dom: `<'row'tr>`,
                columns: [
                    { data: 'ID', width: "10%" },
                    { data: 'TOTAL' },
                    { data: 'RFC' },
                    {
                        data: 'NOMBRE',
                        "width": "10%",
                        render: function(data, type, row) {
                            return `${data}
                               <br>
                               Correo: ${row['EMAIL']}
                               `;
                        }
                    },
                    { data: 'STATUS', "width": "10%" },
                    {
                        data: 'ID',
                        width: "10%",
                        render: function(data, type, row) {
                            return `
                            <a class="btn btn-sm btn-clean btn-icon btn-icon-md" onclick="update_factura(${data})">
                                <i class="la la-edit"></i>
                            </a>
                        `;
                        }
                    },
                    { data: 'TIPO_FACTURA' },
                    { data: 'TIPO_DE_PAGO' },
                    { data: 'FECHA_CREACION' },
                    {
                        data: 'PRODUCTOS',
                        render: function(data, type, full, meta) {
                            let productos = JSON.parse(data);
                            let size = productos.length;
                            let productos_template = "";
                            let productos_multiplicacion = "";
                            for (let j = 0; j < size; j++) {
                                productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold"> - (${productos[j].CATEGORIA}) - Precio: ${productos[j].PRECIO}  Cantidad  ${productos[j].CANTIDAD_EN_CARRITO} </span></span>`;
                                if (productos[j].PRECIO) {
                                    productos_template += `<span class="text-dark-75 font-size-sm">Total de producto: $${productos[j].PRECIO * productos[j].CANTIDAD_EN_CARRITO} </span>`;
                                    if (j !== size - 1) productos_template += "<br>";
                                }
                            }
                            data = productos_template;
                            return data;
                        }
                    },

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
                    infoEmpty: "No se encontraron facturas",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de factura",
                    emptyTable: "No se encontraron registros de factura",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                }
            });
        },
        update_factura: function() {
            axios.put(GLOBAL_APISERVER + '/private/pos/factura/', this.factura_selected)
                .then(response => {
                    if (response.response === "error") throw Error(response.message);
                    toastr.success("Factura actualizada");
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                })
                .catch(function(error) {
                    console.error(error);
                    toastr.error("Algo salio mal");
                });
        },
        filtrar: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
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

            $('#op_categoria').val() != null ? this.opcategoria = $('#op_categoria').val() : this.opcategoria = "";

            axios
                .get(GLOBAL_APISERVER + '/private/pos/filter/facturas?fecha_inicial=' + fecha_inicial
                    + '&fecha_final=' + fecha_final
                    + '&status=' + this.filtros.status
                    + '&categoria=' + this.opcategoria
                    + '&ubi=' + $("#dropdownSucursal").attr("ubicacion"))
                .then(response => {
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    console.log(response.data);
                    this.facturas = response.data;
                    this.table.clear();
                    this.table.destroy();
                    this.crear_tabla(response.data.data);
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
            
        },
        obtener_categorias:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/productos/categorias/filtrado/')
                .then(response => {
                    this.categorias = response.data.data.filter(function (el) {
                        if(el.CATEGORIA != '') return el.CATEGORIA; 
                    });
                }).catch(error => {
                    console.log(error);
                });
        },
        datetime_to_date: function(datetime) {
            let a = datetime.split(" ");
            let d = a[0].split("-");
            let t = a[1].split(":");
            return new Date(d[0], (d[1] - 1), d[2], t[0], t[1], t[2]);
        },
        date_to_date: function(date) {
            let a = date.split("/");
            return new Date(a[2], (a[1] - 1), a[0]);
        },
        resetear_filtrado: function() {

            /* this.filtros.dates.start = '';
            this.filtros.dates.end = ''; */
            this.filtros.status = '';
            $('#op_categoria').val(null).trigger('change');
            this.opcategoria = ""; 
            this.table.clear();
            this.table.destroy();
            this.obtener_facturas();
            const ahora = new Date(Date.now());
            var ahoradatestring = ('0' + ahora.getDate()).slice(-2) + '/' + ('0' + (ahora.getMonth() + 1)).slice(-2) + '/' + ahora.getFullYear();
            $("input[name='fecha_inicial']").val(ahoradatestring);
            $("input[name='fecha_final']").val(ahoradatestring);
            $('#rango_fechas').datepicker("destroy");
            $('#rango_fechas').datepicker({
                todayHighlight: true,
                templates: {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                },
                format: 'dd/mm/yyyy',
            });
        }

    }
})

let update_factura = function(id) {
    id_factura_selected = id;
    $("#modal_factura").modal("show");
};