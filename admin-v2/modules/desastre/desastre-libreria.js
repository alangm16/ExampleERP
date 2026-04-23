axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table_inventario: '',
        table_metabooks: '',
        op_proveedor: '',
        op_editorial: '',
        proveedores: [],
        editoriales: [],
        editoriales_M: [],
        op_proveedor_M: '',
        op_editorial_M: '',
        productos_inventario: [],
        productos_metabooks: [],
    },
    mounted: async function() {
        let th = this;

        this.obtener_editoriales();
        this.obtener_editoriales_metabooks();
        this.obtener_proveedores();
        this.obtener_productos_inventario();
        this.obtener_productos_metabooks();

        $('#op_proveedor').select2({
            placeholder: "Proveedores",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });

        $('#op_proveedor').on("change", function (e) {
            th.op_proveedor = $(this).val();
        });


        $('#op_editorial').select2({
            placeholder: "Editoriales",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });

        $('#op_editorial').on("change", function (e) {
            th.op_editorial = $(this).val();
        });

        $('#op_proveedor_M').select2({
            placeholder: "Proveedores",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });

        $('#op_proveedor_M').on("change", function (e) {
            th.op_proveedor_M = $(this).val();
        });

        $('#op_editorial_M').select2({
            placeholder: "Editoriales",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });

        $('#op_editorial_M').on("change", function (e) {
            th.op_editorial_M = $(this).val();
        });


        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table_inventario.button(2).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table_inventario.button(4).trigger();
        });


        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table_metabooks.button(2).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table_metabooks.button(4).trigger();
        });


    },
    methods: {
        obtener_productos_inventario: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get( GLOBAL_APISERVER + "/private/eldesastre/all/productos/metabooks/")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.productos_inventario = response.data.data; 
                    this.crear_tabla_inventario(this.productos_inventario);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        obtener_productos_inventario_filtrado: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            ($('#op_editorial').val() != "" && $('#op_editorial').val() != null) ? this.op_editorial = $('#op_editorial').val() : this.op_editorial = ""; 
            ($('#op_proveedor').val() != "" && $('#op_proveedor').val() != null) ? this.op_proveedor = $('#op_proveedor').val() : this.op_proveedor = ""; 
            console.log("Editorial: " + this.op_editorial);
            console.log("Proveedor: " + this.op_proveedor);

            axios
                .get( GLOBAL_APISERVER + "/private/eldesastre/filtrado/productos/no_metabooks/?editorial="
                    +this.op_editorial
                    +"&proveedor="+this.op_proveedor)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.productos_inventario = response.data.data; 
                    console.log(this.productos_inventario);
                    this.table_inventario.clear();
                    this.table_inventario.destroy();
                    this.crear_tabla_inventario(this.productos_inventario);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        crear_tabla_inventario:function(datos) {
            this.table_inventario = $('#datatable-inventario').DataTable({
                "dom": "<'row'<'col-sm-6'f><'col-sm-6 text-right'B>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-4'i><'col-sm-4 text-center'><'col-sm-4'p>><br>" + 
                "<'row'<'col-sm-4'><'col-sm-4 text-center'l><'col-sm-4'>>",
                responsive: true,
                pageLength: 50,
                data: datos,
                columns: [
                    {data: 'NOMBRE', render: function (data, type, row) {
                    return `<span><div class="font-weight-bolder">${data}</div>`;
                    }},
                    {data: 'SKU'},
                    {data: 'CARACTERISTICAS', render: function (data, type, row) {
                        if(row['CARACTERISTICAS']) {
                            let info = JSON.parse(data); 
                            if(info.AUTOR) {
                                return info.AUTOR;
                            } else {
                                return "Autor desconocido";
                            }
                        } else {
                            return "Autor desconocido";
                        }
                    }},
                    {data: 'CARACTERISTICAS', render: function (data, type, row) {
                        if(row['CARACTERISTICAS']) {
                            let info = JSON.parse(data); 
                            if(info.EDITORIAL) {
                                return info.EDITORIAL;
                            } else {
                                return "Editorial desconocida";
                            }
                        } else {
                            return "Editorial desconocida";
                        }
                    }},
                    {data: 'CARACTERISTICAS', render: function (data, type, row) {
                        if(row['CARACTERISTICAS']) {
                            let info = JSON.parse(data); 
                            if(info.PROVEEDOR) {
                                return info.PROVEEDOR;
                            } else {
                                return "Proveedor desconocido";
                            }
                        } else {
                            return "Proveedor desconocido";
                        }
                    }},
                ],
                buttons: [
                    { 
                        extend: 'excelHtml5', className: 'btn btn-success', text: '<i class="fa-solid fa-file-excel"></i>Excel',
                    },
                    { 
                        extend: 'pdfHtml5', className: 'btn btn-warning', orientation: 'landscape', text: '<i class="fa-solid fa-file-pdf"></i>PDF'
                    },
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron categorías",
                    emptyTable:     "No se encontraron categorías",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
            });
        },
        obtener_productos_metabooks: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            axios
                .get( GLOBAL_APISERVER + "/private/eldesastre/all/productos/metabooks/caracteristicas/")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.productos_metabooks = response.data.data; 
                    console.log(this.productos_metabooks);
                    this.crear_tabla_metabooks(this.productos_metabooks);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        obtener_productos_metabooks_filtrado: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });

            ($('#op_editorial_M').val() != "" && $('#op_editorial_M').val() != null) ? this.op_editorial_M = $('#op_editorial_M').val() : this.op_editorial_M = ""; 
            console.log("Editorial: " + this.op_editorial_M);

            axios
                .get( GLOBAL_APISERVER + "/private/eldesastre/filtrado/productos/metabooks/?editorial="
                    +this.op_editorial_M)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.productos_metabooks = response.data.data; 
                    console.log(this.productos_metabooks);
                    this.table_metabooks.clear();
                    this.table_metabooks.destroy();
                    this.crear_tabla_metabooks(this.productos_metabooks);
                    KTApp.unblockPage();
                })
                .catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        crear_tabla_metabooks:function(datos) {
            this.table_metabooks = $('#datatable-metabooks').DataTable({
                "dom": "<'row'<'col-sm-6'f><'col-sm-6 text-right'B>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-4'i><'col-sm-4 text-center'><'col-sm-4'p>><br>" + 
                "<'row'<'col-sm-4'><'col-sm-4 text-center'l><'col-sm-4'>>",
                responsive: true,
                pageLength: 50,
                data: datos,
                columns: [
                    {data: 'TITULO', render: function (data, type, row) {
                    return `<span><div class="font-weight-bolder">
                            <a href="./?view=desastre-libro&menu=desastre-libreria&id=${row['ID']}">${data}</a>
                    </div>`;
                    }},
                    {data: 'GTIN'},
                    {data: 'AUTOR', render: function (data, type, row) {
                        let buscar_autores = JSON.parse(data);
                        let autores = []; 

                        if (buscar_autores.filter(e => e.firstName != '').length > 0) {
                            buscar_autores.forEach( function(nombre) {
                                    if(nombre.firstName != undefined || nombre.lastName != undefined) {
                                        autores.push(` ${nombre.firstName} ${nombre.lastName}`);
                                    }
                                }
                            );
                        }
                            if(autores.length > 0) return `${autores}`;
                                else return `Autor desconocido`;
                        }
                    },
                    {data: 'EDITORIAL'},
                    {data: 'FECHA_DE_PUBLICACION', width: '10%', className: 'hover', render: function (data, type, row) {
                            let fecha = new Date(data); 

                            //Valida que la fecha recibida sea correcta
                            let validar_fecha = Date.parse(data); 
                            if(isNaN(validar_fecha)) {
                                return `<div>        
                                    <p class="font-weight-bolder text-primary mb-0 ml-3">Fecha desconocida</p>
                                </div>`;
                            } else {
                                return `<div>        
                                    <p class="font-weight-bolder text-primary mb-0 ml-3">${fecha.toLocaleDateString()}<br>${fecha.toLocaleTimeString()}</p>
                                </div>`;
                            }
                        }
                    },
                ],
                buttons: [
                    { 
                        extend: 'excelHtml5', 
                        className: 'btn btn-success', 
                        text: '<i class="fa-solid fa-file-excel"></i>Excel',
                    },
                    { 
                        extend: 'pdfHtml5', 
                        className: 'btn btn-warning', 
                        orientation: 'landscape', 
                        text: '<i class="fa-solid fa-file-pdf"></i>PDF'
                    },
                ],
                order: [],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron categorías",
                    emptyTable:     "No se encontraron categorías",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
            });
        },
        obtener_editoriales: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/inventario/productos/editoriales/filtrado/?proveedor="+this.op_proveedor+"&cat="+this.op_categoria)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.editoriales =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_editoriales_metabooks: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/eldesastre/editoriales/metabooks")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.editoriales_M =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_proveedores: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/inventario/productos/proveedores/filtrado/?proveedor="+this.op_proveedor+"&edit="+this.op_editorial)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.proveedores =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        quitar_filtros_inventario: function() {
            $('#op_proveedor').val(null).trigger('change');
            $('#op_editorial').val(null).trigger('change');
            this.op_editorial = "";
            this.op_proveedor = "";
            this.table_inventario.clear();
            this.table_inventario.destroy();
            this.obtener_productos_inventario();
        },
        quitar_filtros_metabooks: function() {
            $('#op_editorial_M').val(null).trigger('change');
            this.op_editorial_M = "";
            this.table_metabooks.clear();
            this.table_metabooks.destroy();
            this.obtener_productos_metabooks();
        },
        actualizar_inventario_completo: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/update/productos/inventario/metabooks')
                .then(response => {
                   console.log("Actualizados"); 
                   KTApp.unblockPage();
                   Swal.fire(
                      'Listo!',
                      'Actualización completa',
                      'success'
                    );
                    window.location.reload();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
            });
        },
        actualizar_recien_agregados: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/update/productos/recienAgregados/metabooks')
                .then(response => {
                   console.log("Actualizados"); 
                   KTApp.unblockPage();
                   Swal.fire(
                      'Listo!',
                      'Actualización completa',
                      'success'
                    );
                    window.location.reload();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
            });
        }
    }
});
