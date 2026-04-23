axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        curso: {nombre: ""},
        precio_a_editar: {},
        opcion_guardado: "",
        table:"",
        tablexcel:"",
        iclave: null,
        nombre_modulo: null,
        IDESC: "",
        producto: {},
        margen:"",
        vistas: []
    },
    mounted:function(){
        // Valida si hay un Id
        let th = this;


       if(id){
           this.iclave = id;
           this.obtener_precios();
           console.log("1");
           this.obtener_producto();
           console.log("2");
           this.cambiarNombreTitulo();
           console.log("3");
          /*  this.nombre_modulo = nombre;
           this.carga_modulo(); */
       }
       $("#datatable-precios").on("click", ".editar-precio", function() {
        let self_input = $(this);
        let lote = $(this)[0];
        let id = $(lote).attr("key");
        th.show_modal_nuevo_precio("editar",id);
    });


    },
    methods: {
        obtener_producto: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/producto/simple/?id=' + this.iclave)
                .then(response => {
                    th.producto = response.data.data;
                    this.IDESC = th.producto.IDESC;
                }).
                catch(error => {
                    console.log(error);
                });
        },
        obtener_precios:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/info/precios/?ICLAVE=' + this.iclave)
                .then(response => { 
                    let precios = response.data;
                    console.log(precios);
                    this.table = $('#datatable-precios').DataTable({
                        responsive: true,
                        data: precios.data,
                        columns: [
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                                    },},
                            {data: function(data,type,full,meta){return `$${data.ATVENTAREG}`}, className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.ATVENTAREG1}`}, className: "dt-center"},
                            {data: function(data,type,full,meta){return `$${data.ATCOSTO}`}, className: "dt-center"},
                            {data: 'MARGEN'},
                            {data: 'TCLAVE'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'>'`,
                        order: [],
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        }, pageLength : 100,
                        order: [
                            [ 0, "asc" ]
                        ],
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a  class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 editar-precio" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar precio">
                                                <i class="fas text-dark-50 fa-edit"></i> Editar precio
                                            </a>
                                            `;
                                },
                            }
                        ],
                    });
                    this.tablexcel = $('#datatable-precios-excel').DataTable({
                        responsive: true,
                        data: precios.data,
                        columns: [
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                                    },},
                            {data: function(data,type,full,meta){return `$ ${data.ATVENTAREG}`}, className: "dt-center"},
                            {data: function(data,type,full,meta){return `$ ${data.ATVENTAREG1}`}, className: "dt-center"},
                            {data: function(data,type,full,meta){return `$ ${data.ATCOSTO}`}, className: "dt-center"},
                            {data: 'MARGEN'},

                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'>'`,
                        order: [],
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        }, pageLength : 100,
                        order: [
                            [ 0, "asc" ]
                        ],

                    });

 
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
                        th.tablexcel.button(2).trigger();                        
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
       
        show_modal_nuevo_precio:function(_op, _id){
            if (_op == "insertar") {
                this.precio_a_editar = {};
                $("#modal-nuevo-precio-label").html("Agregar precio");
                this.precio_a_editar.ICLAVE = this.iclave;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-precio-label").html("Editar precio");
                this.obtener_un_precio(_id);
                this.precio_a_editar.TCLAVE = this._id;
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-precio").modal("show");
        },
        guardar_precio: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_producto();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_precios();
            }
        },
        obtener_un_precio: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/supersoya/info/precios/unico/?ICLAVE=' + this.iclave+'&TCLAVE='+_id
                )
            .then(response => {
                this.precio_a_editar = response.data.data[0];
                this.obtener_margen();
                //console.log(this.precio_a_editar);
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_margen: async function(){
            let venta = parseFloat(this.precio_a_editar.ATVENTAREG).toFixed('4');
            let costo = parseFloat(this.precio_a_editar.ATCOSTO).toFixed('4');
            //this.margen = parseFloat(venta * 100 / costo - 100).toFixed('2');
            let margen = parseFloat((venta-costo)/venta*100).toFixed('2');
            let porc = "%"
            this.margen = margen.valueOf().concat(porc);
        },
        /*
        insertar_producto:async function(opcion) {
            if(!this.precio_a_editar.NOMBRE) return toastr.error("El nombre está vacío");
            await axios.post(GLOBAL_APISERVER + '/private/superadmin/producto/', this.precio_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Precio insertado", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },*/
        editar_precios: async function() {
            this.precio_a_editar.ICLAVE = this.iclave;
            //console.log(this.precio_a_editar);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/precios_articulo/', this.precio_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Datos actualizados",
                           icon: "success",
                           comfirmButtonText: "Ok"
                       }).then(result => {
                           location.reload();
                       })
                   }
                   else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function(error){
                    console.log(error);
                });
        },
        guardar_precio_todos: function() {
            this.editar_todos_los_precios();
        },
        editar_todos_los_precios: async function() {
            this.precio_a_editar.ICLAVE = this.iclave;
            //console.log(this.precio_a_editar);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/precios_articulo/todas/', this.precio_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Datos actualizados",
                           icon: "success",
                           comfirmButtonText: "Ok"
                       }).then(result => {
                           location.reload();
                       })
                   }
                   else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function(error){
                    console.log(error);
                });
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.obtener_precios();
        },
        cambiarNombreTitulo: async function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            console.log("modulo",modulo);
            console.log("vista",vista);
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});
