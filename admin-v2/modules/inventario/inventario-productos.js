axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let selected_items = []

function handleSelectedItems (id) {
    if(!selected_items.includes(id))
        selected_items.push(id)
    else
        selected_items = selected_items.filter(function(value){
            return value != id;
        })

    if(selected_items.length == 0)
        document.getElementById('acciones-en-lote').style.display = 'none'
    else
        document.getElementById('acciones-en-lote').style.display = 'inline-block'
}

document.getElementById('acciones-en-lote').style.display = 'none'

var app = new Vue({
	el: '#vue-content',
    data: {
        ubicacion : $("#dropdownSucursal").attr("ubicacion"),
        table:"",
        id_instancia,
        categorias: [],
        proveedores: [],
        editoriales: [],
        id_tab: null,
       // op_categoria: {selected: ''},
        op_categoria: '',
        op_proveedor: '',
        op_editorial: '',
        productos:[],
        filtros:{
            CATEGORIA:'',
            PROVEEDOR:'',
            EDITORIAL:''
        },
        orden_fecha:'',
        orden_nombre:'',
        orden_existencias:'',
        op_ordenar:{selected: ''},
        buscar:'',
        filtrado: false,
        status:'',
        seleccionar_todo: false,
        //op_proveedor: {selected: ''},
       // op_editorial: {selected: ''},
    },
     watch: {
        filtros: {  
            handler: function(value, old) {
            this.actualizar_tabla(this.op_categoria,this.op_proveedor,this.op_editorial,
            this.orden_fecha,this.orden_nombre,this.orden_existencias);
            this.categorias=[];
            this.proveedores=[];
            this.editoriales=[];
            this.obtener_proveedores();
            this.obtener_editoriales();
            this.obtener_categorias();
            },
            deep: true
        },
        buscar: {  
            handler: function(value, old) {
               /*  this.actualizar_tabla(); */
               /* console.log("OK1"); */
            },
            deep: true
        }
    },
    mounted: async function() {
        
        if(this.id_instancia != 15) {
            this.obtener_productos_filtrado();
        } else {
            this.obtener_productos_filtrado();
            //this.obtener_info_eldesastre();
        }

        this.id_tab=id_tab;
        let th = this;
        this.obtener_categorias();
        this.obtener_proveedores();
        this.obtener_editoriales();
        await this.eventos();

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
         $('#op_proveedor').select2({
         placeholder: "Proveedores",
        language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });
          $('#op_editorial').select2({
         placeholder: "Editoriales",
         language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });
          $("#datatable-productos").on("click", ".eliminar-producto", function() {
            
            let self_input = $(this);
            let producto = $(this)[0];
            let id = $(producto).attr("key");
            
           Swal.fire({
                title: "¿Estás seguro de eliminar el producto?",
                text: "El producto ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) =>{
                if(result.isConfirmed){
                    th.eliminar_producto(id);
                }
            })

        });
        // 
        document.getElementById('kt_aside_toggle').onclick = () => {
                this.table.fixedHeader.disable();
                this.table.fixedHeader.enable();
        }
    },


    methods: {
        actualizar_inventario_metabooks: async function (){
            await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/update/productos/inventario/metabooks')
                .then(response => {
                   console.log("Actualizados"); 
                   Swal.fire(
                      'Listo!',
                      'Actualización completa',
                      'success'
                    ); 
                })
                .catch(function (error) {
                    console.log(error);
                    // KTApp.unblockPage();
                })
        },
        obtener_info_eldesastre: async function(categoria = "", proveedor = "", editorial = "",
         orden_fecha= "",orden_nombre= "", orden_existencias= "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            orden_fecha= orden_fecha == '' && orden_nombre =='' && orden_existencias == ""
             ? 'DESC' : orden_fecha;
           // console.log(this.ubicacion);
           // console.log(orden_existencias);
           let status = "";
            switch(id_tab) {
                case 1:
                    status = "todos";
                break;
                case 2:
                    status = "activos";
                break;
                case 3:
                    status = "borradores";
                break;
                case 4:
                    status = "archivados";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            this.status=status;
           await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/productos/filtrado/'
                    +'?ubi=' + this.ubicacion
                    +'&categoria=' + categoria
                    +'&proveedor=' + proveedor
                    +'&editorial=' + editorial
                    +'&orden_fecha=' + orden_fecha
                    +'&orden_nombre=' + orden_nombre
                    +'&orden_existencias=' + orden_existencias
                    +'&status=' + status
                    +'&buscar=' + this.buscar
                    )
                .then(response => {
                    console.log(response);
                   // console.log(response.data.where);
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.productos=productos;
                    console.log(this.productos);
                    this.crear_tabla_eldesastre(productos);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },crear_tabla_eldesastre: function(productos)
        {
             this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        dom: 'tip',
                        "pageLength": 100,
                        data: productos,
                        fixedHeader: true,
                        columns: [
                            {data: 'ID', width: "0.1%",
                            render: function(data, type, full, meta) {
                                return `<label style="color: #fff;font-size: 1px;">${data}</label>`;
                            }},
                            {data: 'ID',
                            render: function(data, type, full, meta) { 
                                return `
                                    <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input type="checkbox" value="1" class="seleccion">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }},
                            {data: 'IMAGEN', width: "5%", render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'NOMBRE', width: "25%", render : function(data, type, row, meta) {
                                if(row['EXISTENCIA_METABOOKS'] == 1) {
                                return `<span style="width: 110px;">
                                        <div class="font-weight-bolder font-size-lg mb-0">${row['TITULO']}</div>
                                        <p class="text-muted font-weight-bold">Metabooks</p> `;    
                                } else {
                                    return `<span style="width: 110px;">
                                        <div class="font-weight-bolder font-size-lg mb-0">${data}</div>
                                        <p class="text-muted font-weight-bold">Inventario</p> `;
                                }
                            }},
                            {data: 'SKU', width: "15%"},
                            {data: 'PRECIO_SUGERIDO', width: "8%", className:"dt-center"},
                            {data: 'EXISTENCIAS',  width: "8%", className:"dt-center", render: function(data, type, row, meta) {
                                var existencias = "disponible"
                                if (row['CONTABLE'] == 'T') { existencias = data; }
                                return existencias;
                            }},
                            {data: 'CATEGORIA', width: "13%"},  

                            {data: 'ID', width: "25%", render : function(data, type, full, meta) {
                                return `<a  class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-producto" key="${data}" 
                                            data-toggle="tooltip" data-placement="top" data-original-title="eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>`;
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
                            processing:     "Procesando...",
                            search: "",
                            searchPlaceholder: "Buscar productos",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                /* render: function(data, type, full, meta) { 
                                    return `
                                    <a href="./?view=inventario-producto&menu=inventario-producto&id_producto=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar producto">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-producto" productoId="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar producto">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    `;
                                }, */
                            }
                        ],
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-productos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();

                    let registros = document
                        .getElementById('datatable-productos')
                        .getElementsByTagName('tr')
                    for (let registro of registros) {
                        let celdas = registro.getElementsByTagName('td')
                        if(celdas[0] != undefined){
                            let id = celdas[0].innerText;
                            for (let i = 2 ; i <= celdas.length - 1; i++) {
                                if( i === 8) continue;
                                celdas[i].onclick = () => {
                                    window.location.href = "./?view=inventario-productoo&menu=inventario-producto&id_producto="+id;
                                
                                }
                            }
                        }
                    }
        },    
        buscar_filtro: function(event) {
           // console.log(event);
            this.buscar=this.buscar;
            this.actualizar_tabla(this.op_categoria,this.op_proveedor,this.op_editorial,
            this.orden_fecha,this.orden_nombre,this.orden_existencias);
            this.categorias=[];
            this.proveedores=[];
            this.editoriales=[];
            this.obtener_proveedores();
            this.obtener_editoriales();
            this.obtener_categorias();
        },
        valida_instancia: function() {
            return GLOBAL_TOKEN === "c8d5dd6467049ebb4c8d6e66826b992d" ? true : false;
        },
        obtener_productos_filtrado: async function(categoria = "", proveedor = "", editorial = "",
         orden_fecha= "",orden_nombre= "", orden_existencias= "" ) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            orden_fecha= orden_fecha == '' && orden_nombre =='' && orden_existencias == ""
             ? 'DESC' : orden_fecha;
           // console.log(this.ubicacion);
           // console.log(orden_existencias);
           let status = "";
            switch(id_tab) {
                case 1:
                    status = "todos";
                break;
                case 2:
                    status = "activos";
                break;
                case 3:
                    status = "borradores";
                break;
                case 4:
                    status = "archivados";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            this.status=status;
           await axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/filtrado/'
                    +'?ubi=' + this.ubicacion
                    +'&categoria=' + categoria
                    +'&proveedor=' + proveedor
                    +'&editorial=' + editorial
                    +'&orden_fecha=' + orden_fecha
                    +'&orden_nombre=' + orden_nombre
                    +'&orden_existencias=' + orden_existencias
                     +'&status=' + status
                     +'&buscar=' + this.buscar
                    )
                .then(response => {
                    console.log(response);
                    let productos = response.data.response === "success" ? response.data.data : [];
                    this.productos=productos;
                    // console.log(this.productos);
                    this.crear_tabla(productos);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        }, 
        crear_tabla: function(productos)
        {
            let th = this;
             this.table = $('#datatable-productos').DataTable({
                        responsive: true,
                        dom: 'tip',
                        "pageLength": 100,
                        data: productos,
                        fixedHeader: true,
                        columns: [
                            {data: 'ID_PRODUCTO', width: "0.1%",
                            render: function(data, type, full, meta) {
                                return `<label style="color: #fff;font-size: 1px;">${data}</label>`;
                            }},
                            {data: 'ID_PRODUCTO',
                            render: function(data, type, full, meta) { 
                                return `
                                    <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input type="checkbox" value="1" class="seleccion">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }},
                            {data: 'IMAGEN', width: "5%", render : function(data) {
                                if(data === null){
                                    return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'NOMBRE', width: "25%", render : function(data, type, row, meta) {
                                return `<span style="width: 110px;">
                                        <div class="font-weight-bolder font-size-lg mb-0">${data}</div>`;
                            }},
                            {data: 'SKU', width: "15%"},
                            {data: 'PRECIO', width: "8%", className:"dt-center"},
                            {data: 'EXISTENCIAS',  width: "8%", className:"dt-center", render: function(data, type, row, meta) {
                                var existencias = "disponible"
                                if (row['CONTABLE'] == 'T') { existencias = data; }
                                return existencias;
                            }},
                            {data: 'CATEGORIA', width: "13%"},
                            {
                                data: 'CARACTERISTICAS',
                                width: "13%",
                                visible: false,
                                render : function(data){
                                    if (data && data.SUBCATEGORIA) {
                                        return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span>${data.SUBCATEGORIA}</span></div>`;
                                    } else {
                                        return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span></span></div>';
                                    }
                                }
                            },
                            {
                                data: 'CARACTERISTICAS',
                                width: "13%",
                                visible: false,
                                render : function(data){
                                    if (data && data.SEGMENTO) {
                                        return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span>${data.SEGMENTO}</span></div>`;
                                    } else {
                                        return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span></span></div>';
                                    }
                                }
                            },
                            {
                                data: 'CARACTERISTICAS',
                                width: "13%",
                                visible: false,
                                render : function(data){
                                    if (data && data.SUBSEGMENTO) {
                                        return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span>${data.SUBSEGMENTO}</span></div>`;
                                    } else {
                                        return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><span></span></div>';
                                    }
                                }
                            },
                            {data: 'ID_PRODUCTO', width: "25%", render : function(data, type, full, meta) {
                                return `<a  class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-producto" key="${data}" 
                                data-toggle="tooltip" data-placement="top" data-original-title="eliminar">
                                <i class="fas fa-trash"></i>
                                </a>`;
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
                            processing:     "Procesando...",
                            search: "",
                            searchPlaceholder: "Buscar productos",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                /* render: function(data, type, full, meta) { 
                                    return `
                                    <a href="./?view=inventario-producto&menu=inventario-producto&id_producto=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar producto">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-producto" productoId="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar producto">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    `;
                                }, */
                            }
                        ],
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-productos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();

                    let registros = document
                        .getElementById('datatable-productos')
                        .getElementsByTagName('tr')
                    for (let registro of registros) {
                        let celdas = registro.getElementsByTagName('td')
                        if(celdas[0] != undefined){
                            let id = celdas[0].innerText
                            for (let i = 2 ; i <= celdas.length - 1; i++) {
                                if( i === 8) continue;
                                celdas[i].onclick = () => {
                                    window.location.href = "./?view=inventario-productoo&menu=inventario-producto&id_producto="+id;
                                
                                }
                            }
                        }
                    }
                    $(document).ready(function() {

                        $('#datatable-productos')
                            .on('page.dt', function(){
                                $(document).ready(function(){
                                    if(th.seleccionar_todo){
                                document.querySelectorAll('.seleccion').forEach(function(checkElement){
                                    checkElement.checked = true;
                                });
                            }
                                });
                           })
                           .dataTable();

                    });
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
        obtener_categorias:function() {
            axios
                .get( GLOBAL_APISERVER + '/private/inventario/productos/categorias/filtrado/?proveedor='+this.op_proveedor+'&edit='+this.op_editorial
                    +'&status=' + this.status)
                .then(response => {
                   // console.log(response);
                    this.categorias = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_editoriales: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/inventario/productos/editoriales/filtrado/?proveedor="+this.op_proveedor+"&cat="+this.op_categoria
                     +'&status=' + this.status)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.editoriales =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_proveedores: function() {
            axios
                .get( GLOBAL_APISERVER + "/private/inventario/productos/proveedores/filtrado/?cat="+this.op_categoria+"&edit="+this.op_editorial
                 +'&status=' + this.status )
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.proveedores =  response.data.data;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        resetear_filtros: function() {
            this.op_ordenar= {selected: ''};
            this.orden_fecha="";
            this.orden_existencias="";
            this.orden_nombre="";
            this.filtrado= false;
            if($('#op_editorial').val() == null &&  $('#op_categoria').val() == null && $('#op_proveedor').val()== null)
            {
             this.actualizar_tabla(this.op_categoria,this.op_proveedor,this.op_editorial,
             this.orden_fecha,this.orden_nombre,this.orden_existencias);
            }
            $('#op_editorial').val('').trigger('change');
            $('#op_categoria').val('').trigger('change');
            $('#op_proveedor').val('').trigger('change');

        },
        actualizar_tabla: function(categoria = "", proveedor = "", editorial = "",
            orden_fecha="",orden_nombre="", orden_existencias="") {
            if(this.id_instancia != 15) {
                this.table.destroy();
                this.obtener_productos_filtrado(this.op_categoria,this.op_proveedor, this.op_editorial, 
                orden_fecha, orden_nombre, orden_existencias);
            } else {
                this.table.destroy();
                //this.obtener_info_eldesastre(this.op_categoria,this.op_proveedor, this.op_editorial, 
                //orden_fecha, orden_nombre, orden_existencias);
                this.obtener_productos_filtrado(this.op_categoria,this.op_proveedor, this.op_editorial, 
                orden_fecha, orden_nombre, orden_existencias);
            }
        },
        eventos: async function()
        {
            $('#op_categoria').change((e) => {
                if($('#op_categoria').val()!= "" && $('#op_categoria').val()!= null)
                {
                    this.filtrado=true;
                }
                this.op_categoria = e.target.value;
                console.log($('#op_categoria').val());
                this.filtros.CATEGORIA = this.op_categoria;
            });
            $('#op_editorial').change((e) => {
                if($('#op_editorial').val()!="" && $('#op_editorial').val()!= null)
                {
                    this.filtrado=true;
                }
                this.op_editorial = e.target.value;
                this.filtros.EDITORIAL = this.op_editorial;
            });
             $('#op_proveedor').change((e) => {
               if($('#op_proveedor').val()!="" && $('#op_proveedor').val()!= null)
                {
                    this.filtrado=true;
                }
                this.op_proveedor = e.target.value;
                this.filtros.PROVEEDOR = this.op_proveedor;
            });
        },
        ordenar: function()
        {
            this.orden_fecha="";
            this.orden_existencias="";
            this.orden_nombre="";
            if(this.op_ordenar.includes('inventario'))
            {
                 this.orden_existencias=  this.op_ordenar.includes('bajo') ? "ASC" : "DESC";
            }else if(this.op_ordenar.includes('creacion'))
            {
                 this.orden_fecha= this.op_ordenar.includes('antiguo') ? "ASC" : "DESC";
            }else if(this.op_ordenar.includes('orden'))
            {
                 this.orden_nombre=  this.op_ordenar.includes('asc') ? "ASC" : "DESC";
            }
            this.actualizar_tabla(this.op_categoria,this.op_proveedor,this.op_editorial,
             this.orden_fecha,this.orden_nombre,this.orden_existencias);
        },
        seleccionar_en_lote: function (){
            let th = this;
            this.seleccionar_todo = true;
            for (var i = 0; i < this.productos.length; i++) {
                let id = this.productos[i].ID;
                //int
                id = parseInt(id);
                    if(!selected_items.includes(id))
                        selected_items.push(id)
            }
            document.querySelectorAll('input[type=checkbox]').forEach(function(checkElement){
                checkElement.checked = true;
                });
        },
        quitar_seleccion_en_lote: function (){
            let th = this;
            console.log(th.productos[0].ID);
            for(let i = 0; i < th.productos.length; i++)
            {
                let id = th.productos[i].ID_PRODUCTO;
                //int
                id = parseInt(id);
                if(!selected_items.includes(id))
                selected_items.push(id)
                else
                selected_items = selected_items.filter(function(value){
                        return value != id;
                    })
            }
            seleccionar_todo = false;
            document.querySelectorAll('.seleccion').forEach(function(checkElement){
                checkElement.checked = false;
            });
        },
        borrar_en_lote: function() {
            Swal.fire({
                title: '¿Estás seguro de que deseas eliminar?',
                text: 'Todos los productos seleccionados van a ser eliminados permanentemente.',
                icon: 'warning',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar',
                showCancelButton: true,
            }).then(res => {
                if(res.isConfirmed) {
                    let request = {
                        productos: selected_items
                    }
                    axios({
                        url: GLOBAL_APISERVER + "/private/inventario/productos/",
                        method: 'DELETE',
                        data: request
                    }).then(response => {
                            Swal.fire({
                                title: 'Éxito',
                                text: 'Se han eliminado los productos correctamente.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(res => {
                                if(res.isConfirmed) {
                                    location.reload();
                                }
                            });
                    })
                }
            })
        },
 
        quitar_busqueda: function()
        {
            this.buscar= "";
            this.actualizar_tabla();
        }
    },


});