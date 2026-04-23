axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
       iclave : null,
       kardex: [],
       table: '',
       tableprueba: '',
       tipoMovimiento : {selected: ''},
       select_sucursal: {selected: ''},
       clave: "",
       nombre: "",
       sucursales: [],
       ICB: "",
       fechainicial: 0,
       fechafinial: 0,
       vistas: []
       
    },
    mounted: function() {
        $('#elegirSucursal').select2({
            placeholder: "Filtrar por Sucursal"
        });
        let th = this;
        if(iclave){
            this.iclave = iclave;
            this.obtener_info_producto();
            this.mostrarSucursales(iclave);
        }
        //this.obtener_kardex();       
        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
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
        this.cambiarNombreTitulo();
        document.getElementById('botonBuscar').disabled = true;
        document.getElementById('botonQuitar').disabled = true;
    },
    methods: {
        obtener_kardex: function() {
            let th = this;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
            .get(GLOBAL_APISERVER + '/private/supersoya/kardex/?ICLAVE='+th.iclave)
            .then(response => {
                    if (response.response === "error") return toastr.error("Algo salió mal");
                    let kardex = response.data.data;                    
                    this.kardex = kardex;
                    this.crear_tabla(kardex, true);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        crear_tabla: function (kardex, info) {
            let th = this;
            this.table = $('#datatable-kardex').DataTable({
                responsive: true,
                data: kardex,                
                // dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center'><'col-sm-12 col-md-4 d-flex justify-content-center'><'col-sm-12 col-md-4 d-flex justify-content-left'>>
                // <'row'<'col-sm-12'tr>>
                // <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                dom: 'lrtip',
                columns: [                    
                    {data: 'ATMSEQ',className: "dt-center"},
                    {data:'ATMREF',className:"dt-center"},

                    {data: 'ATMFECHA',className: "dt-center", render: function(data, type, row, meta) {
                        if (type === 'display' || type === 'filter') {
                            // Parsear la fecha en el formato deseado
                            var date = new Date(data);
                            var day = date.getDate();
                            var month = date.getMonth() + 1;
                            console.log("el mes es: "+date.getMonth());

                            var year = date.getFullYear();
                            return (day < 10 ? '0' : '') + day + '-' + (month < 10 ? '0' : '') + month + '-' + year;
                        }
                        return data;}},
                        {
                            data: 'ATMDESC',
                            className: "dt-center pl-0 pr-0",
                            render: function(data, type, row, meta) {
                                if (data  === "VT")
                                    return `Venta`;
                                else if (data  === "AI")
                                    return `Ajuste Inventario`;
                                else if (data  === "TB")
                                    return `Traspaso a Barra`;
                                else if (data  === "EM")
                                    return `Entrada de Mercancía`;
                                else if (data  === "AM")
                                    return `Ajuste Inventario Manual`;
                                else if (data  === "ET")
                                    return `Traspaso de Tienda`;
                                else if (data  === "TA")
                                    return `Traspaso a Almacén`;
                                else 
                                    return ``;
                            }
                        },
                    {data: 'ATMCANT',className: "dt-center"},  
                    {data: 'ATMDOC',className: "dt-center p-0"}, 
                    {data: function(data,type,full,meta){return `$${data.ATMCOSTO}`}, className: "dt-center p-0"},    
                    {data: function(data,type,full,meta){return `$${data.ATMVENTA}`}, className: "dt-center p-0"},                                        
                    {data: 'ACUMULADO',className: "dt-center"},                 
                    
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [ 2, "asc"
                ],
                pageLength: 100,
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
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
            });
            $('#searchOuter').keyup(function(){
                th.table.search($(this).val()).draw();
            });
        },
        obtener_kardex_filtros: function() {
            let th = this;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            let fecha_inicial = $("input[name='fecha_inicial']").val().split("/");
            let fecha_final = $("input[name='fecha_final']").val().split("/");
            console.log(fecha_final,fecha_inicial);
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim()+' - '+ "Fechas utilizadas " + "de " + fecha_inicial.join('/') + " a " + fecha_final.join('/') + ' - ' + "Sucursal: " + th.select_sucursal.selected + ' - ' + "Tipo de Movimiento:" + '-' + th.tipoMovimiento.selected;

            if (fecha_inicial.length > 1 && fecha_final.length > 1) {
                fecha_inicial = fecha_inicial[2] + '-' + fecha_inicial[1] + '-' + fecha_inicial[0] + ' 00:00:00';
                fecha_final = fecha_final[2] + '-' + fecha_final[1] + '-' + fecha_final[0] + ' 23:59:59';
            } else {
                fecha_inicial = "";
                fecha_final = "";
            }
            axios
                .get(
                    GLOBAL_APISERVER + '/private/supersoya/kardex/filtros/'+
                    '?fecha_inicial=' + fecha_inicial +
                    '&fecha_final=' + fecha_final +
                    '&tipo_mov=' + th.tipoMovimiento.selected +
                    '&ICLAVE=' + th.iclave +
                    '&sucursal=' + th.select_sucursal.selected 
                )
                .then(response => {
                    if (response.response === "error") toastr.error("Algo salió mal");
                    if(this.table != "") this.table.destroy();                                  
                    let kardex = response.data.data;
                    this.kardex = kardex;
                    this.crear_tabla(kardex, false);
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        resetear_filtros: function() {
            this.vendedor = '';
            this.tipoMovimiento.selected = '';
            this.select_sucursal.selected = '';
            $('#elegirSucursal').val(null).trigger('change');
            ///calendar text fields reset
            // const ahora = new Date(Date.now());
            // const hacecincodias = new Date(ahora - 1000 * 60 * 60 * 24 * 5);
            // var ahoradatestring = ('0' + ahora.getDate()).slice(-2) + '/' + ('0' + (ahora.getMonth() + 1)).slice(-2) + '/' + ahora.getFullYear();
            // var hacecincodiasdatestring = ('0' + hacecincodias.getDate()).slice(-2) + '/' + ('0' + (hacecincodias.getMonth() + 1)).slice(-2) + '/' + hacecincodias.getFullYear();
            // $("input[name='fecha_inicial']").val(hacecincodiasdatestring);
            // $("input[name='fecha_final']").val(ahoradatestring);
            // ///calendar table reset
            // $('#rango_fechas').datepicker("destroy");
            // $('#rango_fechas').datepicker({
            //     todayHighlight: true,
            //     templates: {
            //         leftArrow: '<i class="la la-angle-left"></i>',
            //         rightArrow: '<i class="la la-angle-right"></i>',
            //     },
            //     format: 'dd/mm/yyyy',
            // });
            ///other components reset
            //this.table.destroy();
            //this.obtener_kardex();
            
        },
        obtener_info_producto: function(){
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/supersoya/producto/simple/?id=' + this.iclave)
            .then(response => {
                if (response.response === "error") toastr.error("Algo salió mal");
                let info = response.data.data;
                this.clave = info.ICLAVE;
                this.nombre = info.IDESC;
            })
            .catch(function(error) {
                console.log(error);
            })
        },
        mostrarSucursales: async function(id){
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/supersoya/tiendas/kardex/?id=' + id)
            .then(response => {
                if (response.response === "error") return toastr.error("Algo salió mal");
                this.sucursales = response.data.data;
                this.$nextTick(() => {
                    $('#elegirSucursal').select2({
                        placeholder: "Filtrar por Sucursal"
                    });
                    $('#elegirSucursal').on("change", function (e){
                        th.select_sucursal.selected = $(this).val();
                        document.getElementById('botonBuscar').disabled = false;
                        document.getElementById('botonQuitar').disabled = false;
                    })
                })
            })
            .catch(function(error) {
                console.log(error);
            })
            console.log(this.fechafinial, this.fechainicial);
        },
        cambiarNombreTitulo: function(){
            // let modulo = document.getElementById('moduloName').textContent;
            // let vista = document.getElementById('vistaNombre').textContent;
            // document.title = modulo.trim() +' - '+vista.trim()+' - '+ "Fechas utilizadas " + "de " + fecha_inicial + " a " + fecha_final;
        }
    },
})