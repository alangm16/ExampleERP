axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 
// document.getElementById('checkbox1').checked=true
var app = new Vue({
    el: '#vue-content',
    data: {
        cotizaciones: [],
        cotizacionesEval: [],
        id: null,
        table: '',
        cotizacion_a_agregar: {},
        requi: {},
        itemsReq: [],
        op_nueva_cotizacion: 'nueva',
        select_proveedor: null,
        proveedoresFind: [],
        proveedor_selected: {},
        cotizacion_elegida: null,
        critico: false,
        areCotizaciones: false,        
        ordenCompra: {},
        repo: null,
        itemsSelected: [],
        mostrarPrecio: [],
        dropzone_fotos: "",
        archivosUp: [],
        button_quitar_archivo: "",
        estatus_subida: { archivosNoSubidos: 0, archivosSubidos: 0, archivosCargados: 0},
        filenames: [],
        id_cotizacion: "",
        archivos: [],
        select_logistica: null,
    },
    mounted: function () {
        this.repo= GLOBAL_PUBLIC_REPO;
        let th = this;
        this.dropzone_fotos= new Dropzone('#dropzone_fotos_wtgs',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/',
            paramName: "myfile",
            maxFiles: 10,
            // maxFilesize:100,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: ".pdf",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name, ITEM: 0});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        this.button_quitar_archivo = $('#remove_file_dropzone');
        this.dropzone_fotos.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
        });
        this.id = id;              
        this.obtenerFiltroVendedores();
        this.obtener_datos_requisicion(this.id);
        this.obtenerCotizaciones();    
        $('#datepicker').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        }); 
        $('#datepicker2').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        }); 
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-cotizaciones').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#kt_subheader").on("click", ".agregar-cotizacion", function() {  
            th.vaciarModal();                 
            th.show_modal_nueva_cotizacion(0);
        });
        $("#datatable-cotizaciones").on("click", ".editar-cotizacion", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nueva_cotizacion(id);
        });
        $("#datatable-cotizaciones").on("click", ".orden-compra", function() {            
            let lote = $(this)[0];
            let idProv = $(lote).attr("key");
            let id = $(lote).attr("key2");  
            let idReq = $(lote).attr("key3");  
            console.log(id);
            console.log(idProv);
            console.log(idReq);
            th.nuevaOrdenCompra(id,idProv, idReq);
        });
        $("#datatable-cotizaciones").on("click", ".eliminar-cotizacion", function() {
            let self_input = $(this);
            let cotizacion = $(this)[0];
            let id = $(cotizacion).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminar la cotización?",
                text: "La cotización ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_cotizacion(id);
                }
            });
        });
    },
    methods: {
        ver_item: function(itemReq){
            console.log(itemReq.ID);
            this.id = itemReq.ID;
            $("#modal-ver-item").modal("show");    
        },
        guardar_item: async function(){
            var esNuevo = "";
            if (this.$el.querySelector("#checkNuevo").checked) {
                esNuevo = 1;
            } else {
                esNuevo = 0;
            };
            if (this.$el.querySelector("#rubro").value == "#"){
                return toastr.error("Indique un rubro de gasto");
            }
            else{
                let th = this;
                let data_item = {
                    NUEVO: esNuevo,
                    RUBRO: this.$el.querySelector("#rubro").value,
                    ID: this.id                
                }
                await axios.post(GLOBAL_APISERVER + "/private/vindgroup/compras/update_item/", data_item)
                .then(response => {
                    //console.log(response);
                    if(response.data.response == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: "ITEM Editado correctamente",
                                icon: 'success',
                                textButton: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            });                
                    }else{
                        Swal.fire({
                            title: 'Error',
                            text: 'No se han podido editar el ITEM, intentalo de nuevo',
                            icon: 'error',
                            textButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){
                                location.reload();
                            }
                        })
                    }
                }).catch(error => {
                    console.log(error);
                });
            }

        },
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    // console.log(response);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', 'archivo_cotizacion.pdf');
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_fotos.removeAllFiles(true);
            this.archivosUp = [];
        },
        guardarImagenes: async function(){
            let th = this;
            let post_data = {
                FILES: this.filenames                
            }
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/insert_imagen_aero/subida_ia/", post_data)
            .then(response => {
                //console.log(response);
                if(response.data.response == "success"){
                    if(th.filenames.length == response.data.subidas){
                        return toastr.success("Archivo cargado correctamente");
                    }else{
                        Swal.fire({
                            title: 'Advertencia',
                            text: response.data.subidas+' fotos cargadas de '+th.filenames.length,
                            icon: 'warning',
                            textButton: 'Aceptar'
                        }).then(value => {
                            if(value.isConfirmed){
                                location.reload();
                            }
                        });
                    }
                }else{
                    Swal.fire({
                        title: 'Error',
                        text: 'No se han podido cargar las fotos, intentalo de nuevo',
                        icon: 'error',
                        textButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        vaciarModal: function(){
            this.itemsSelected.forEach((item, index) =>{
                // console.log("hola"+index);
                document.getElementById('precioU'+index).value = 0;
            });
        },
        obtenerFiltroVendedores: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_proveedores_requisiciones/")
            .then(response => {    
                //console.log(response);
                this.proveedoresFind = response.data.PROVEEDORES;  
                KTApp.unblock('#card_body');
            }).catch(error => {
                console.log(error);
                KTApp.unblock('#card_body');
            });            
            await this.buildSelect();
            await this.buildSelectLogistica();
           // console.log("proveedores",this.proveedoresFind);
        }, 
        buildSelect: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_proveedores').select2({
                    placeholder: 'Elige un proveedor',
                    allowClear: true
                });
                $('#select_proveedores').on("change", function (e) {                       
                    th.select_proveedor = $(this).val();  
                    th.proveedor_selected = th.proveedoresFind.find((e) => e.ID === $(this).val());
                    if(!$(this).val()){
                        th.select_proveedor = null;
                        th.proveedor_selected = {};
                    }
                });
            });
        },  

        buildSelectLogistica: async function(){
            let th = this;
            this.$nextTick(() => {
                $('#select_logisticas').select2({
                    placeholder: 'Elige una tipo de logistica',
                    allowClear: true
                })
                $('#select_logisticas').on("change", function(e){
                    th.select_logistica = $(this).val();
                    console.log(th.select_logistica);
                    if(!$(this).val()){
                        th.select_logistica = null;
                    }
                });
            }); 
        },

        obtener_datos_requisicion: async function(id_requisicion) {    
            let th = this;          
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/obtener_datos_requision_pendiente/?id="+id_requisicion)
                .then(response => {     
                    // console.log(response);
                    if(response.data.response === "error") return;                    
                    this.requi = response.data.data[0];
                    this.itemsReq = response.data.data.ITEMS;
                    console.log(this.itemsReq);
                    this.itemsReq.forEach(item => {
                        th.itemsSelected.push({'ID_ITEM':item.ID,'ESTADO':1, "CANTIDAD":item.CANTIDAD});
                    });
                    if (this.requi.CRITICO ==1) {
                        this.critico = true;
                    }
                    //console.log(this.requi);
                })
                .catch(error => {
                    console.log(error);
                });
        },    
        obtenerCotizaciones: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_cotizaciones_requisiones/?idReq="+this.id)
            .then(response => {
                //console.log(response);
                this.cotizaciones = response.data.data;
                console.log("lista cotizaciones",this.cotizaciones);
                if (this.cotizaciones.length > 0) { 
                    this.areCotizaciones = true;                   
                    this.cotizacionesEval=this.cotizaciones.slice(0,3);
                    this.cotizacionesEval.forEach(cotizacion => {
                        cotizacion.CALIFP = 0;
                        cotizacion.CALIFTE = 0;
                        cotizacion.CALIFG = 0;
                        cotizacion.CALIFTP = 0;
                        cotizacion.CALIFSGI = 0;
                        cotizacion.CALIFICACION = 0;
                    });                    
                    this.cotizacion_elegida = this.cotizacionesEval[0].ID;                                    
                    //console.log("Cotización Eval",this.cotizacionesEval);
                }          
                this.crearTabla();
            }).catch(error => {
                console.log(error);
            });
        },        
        crearTabla: function(){
            //Limpiar la tabla si ya tiene datos
            if(this.table != ""){
                this.table.destroy();
            }
            this.table = $("#datatable-cotizaciones").DataTable({
                responsive: true,
                data: this.cotizaciones,
                columns: [
                    {data: 'ID',  className: "dt-center"},
                    {data: 'PROVEEDOR',  className: "dt-center"},
                    {data: 'PRECIO',  className: "dt-center"},    
                    {data: 'MONEDA',  className: "dt-center"},                    
                    {data: 'FECHA_ESTIMADA_ENTREGA',  className: "dt-center"},
                    {data: 'LOGISTICA', className: "dt-center"} ,                  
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
                    infoEmpty: "No se encontraron cotizaciones para esta requisición",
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
                columnDefs: [{
                            targets: 6,
                            orderable: false,
                            render: function (data, type, full, meta) {                                                                
                                // if (Number(full.PRECIO)>=2000) {
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 orden-compra" key="${full.ID_PROVEEDOR}" key2="${full.ID}"  key3="${full.ID_REQUISICIONES}" data-toggle="tooltip" data-placement="top" data-original-title="Crear Orden de compra">
                                                <i class="fas fa-store"></i>
                                            </a>
                                            <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-cotizacion" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cotización">
                                                <i class="fas fa-edit"></i>
                                                
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-cotizacion" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cotización">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            `;
                                // } else {
                                //     return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-cotizacion" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cotización">
                                //     <i class="fas fa-edit"></i>
                                //         </a>
                                //         <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-cotizacion" key="${full.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cotización">
                                //             <i class="fas fa-trash"></i>
                                //         </a>
                                //         `;   
                                // }                                                            
                            },
                        }],
                pageLength: 100,
            })
        },
        show_modal_nueva_cotizacion: async function(id_cotizacion) {
            console.log(id_cotizacion);
            this.id_cotizacion = id_cotizacion;
            this.archivosUp = [];
            this.elimiar_archivo();
            this.select_proveedor = null; 
            this.select_logistica = null;
            this.archivos = [];           
            axios
                .get(GLOBAL_APISERVER + "/private/vindgroup/archivos_cotizaciones/?idcot="+this.id_cotizacion) 
                .then(response =>{
                    console.log(response.data);
                    response.data.forEach((archivo, index) =>{
                        this.archivos.push({'NOMBRE':archivo.NOMBRE_ARCHIVO,"ARCHIVO":archivo.ARCHIVO});
                    })
                    console.log(this.archivos);
                })                       
                .catch(error => {
                    console.log(error);
                })
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });            
            if (id_cotizacion != 0) {
                this.op_nueva_cotizacion = "existente";
                await this.obtener_cotizacion(id_cotizacion);
                await this.buildSelect();
                await this.buildSelectLogistica();
                $("#modal-nueva-cotizacion-label").html("Editar cotización");
                $("#modal-nueva-cotizacion").modal("show");                
            } else {                
                this.op_nueva_cotizacion = "nueva";
                $("#select_proveedores").val(null);
                $("#select_logisticas").val(null);
                $("#txtPrecio").val("");                              
                $("input[name='fecha']").val('');
                this.cotizacion_a_agregar = {};
                this.proveedor_selected = {};
                this.select_proveedor = null;
                this.select_logistica = null;
                this.itemsSelected.forEach((item, index) => {
                    item.ESTADO = 1;
                    document.getElementById('checkbox'+index).checked=false;
                });
                await this.buildSelect();
                await this.buildSelectLogistica();
                $("#modal-nueva-cotizacion-label").html("Agregar cotización");
                $("#modal-nueva-cotizacion").modal("show");
            }
            KTApp.unblockPage();
        },
        obtener_cotizacion: async function(id_cotizacion) { 
            let th = this;           
            await axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/obtener_cotizacion_requisiones/?id="+id_cotizacion)
                .then(response => {
                    console.log("respueta_get_",response);
                    if(response.data.response === "error") return;                    
                    let { ID, PROVEEDOR, PRECIO, FECHA_ESTIMADA_ENTREGA, LOGISTICA, ID_REQUISICIONES, MONEDA} = response.data.data[0];
                    let items = response.data.ITEMS;
                    console.log(items);
                    items.forEach(item => {
                        th.itemsSelected.forEach((element, index) => {                            
                            if (item.ID_ITEM==element.ID_ITEM) {
                                if (item.ARCHIVADO==0) {
                                    element.ESTADO=0;
                                    document.getElementById('checkbox'+index).checked=true;
                                    document.getElementById('precioU'+index).value = item.PRECIO_UNITARIO;
                                } else {
                                    element.ESTADO=1;
                                    document.getElementById('checkbox'+index).checked=false;
                                    document.getElementById('precioU'+index).value = item.PRECIO_UNITARIO;
                                }
                            }
                        });
                    });   
                    items.forEach((item, index) => {
                        console.log(item);
                        th.itemsSelected[index].PRECIO =item.PRECIO_UNITARIO;
                    });                           
                    this.proveedor_selected = {ID: PROVEEDOR};
                    this.select_proveedor=PROVEEDOR;      
                    this.select_logistica=LOGISTICA;                          
                    this.cotizacion_a_agregar.ID = ID;                    
                    this.cotizacion_a_agregar.PRECIO = PRECIO;
                    $("#select_proveedores").val(PROVEEDOR);
                    $("#select_logisticas").val(LOGISTICA);
                    $("#txtPrecio").val(PRECIO);   
                    $("input[name='fecha']").val(FECHA_ESTIMADA_ENTREGA);   
                    $("#moneda").val(MONEDA);                    
                })
                .catch(error => {
                    console.log(error);
                });
        },
        nuevaOrdenCompra: async function(id,idProv,idReq) {   
            this.ordenCompra = {};
            $("input[name='fecha2']").val('');
            this.ordenCompra.IDPROV = idProv;
            this.ordenCompra.IDCOTI = id;
            this.ordenCompra.IDREQ = idReq;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });            
            $("#modal-orden-compra").modal("show");   
            KTApp.unblockPage();              
            
        },
        agregarPrecioItems: function(id, index){
            var valor =document.getElementById('precioU'+index).value;            
            this.itemsSelected[index].PRECIO = valor;
            console.log(id, index, valor, this.itemsSelected); 
            this.cotizacion_a_agregar.PRECIO = 0;
            this.itemsSelected.forEach((item, index) => {                
                this.cotizacion_a_agregar.PRECIO = parseFloat(this.cotizacion_a_agregar.PRECIO) + (parseFloat(document.getElementById('precioU'+index).value)*parseFloat(item.CANTIDAD)); 
                console.log(this.cotizacion_a_agregar.PRECIO);               
            });
            this.$forceUpdate();               
        },
        vincularItems: function(idItem, indice){
            let th = this;
            console.log(idItem);
            console.log(indice);            
            setTimeout(() => {
                if(document.getElementById('checkbox'+indice).checked==true){
                    this.itemsSelected.forEach(item => {
                        if(item.ID_ITEM==idItem){
                            item.ESTADO=0;
                        }
                    });
                } else {
                    this.itemsSelected.forEach(item => {
                        if(item.ID_ITEM==idItem){
                            item.ESTADO=1;
                        }
                    });
                }
            }, 1000);            
            console.log(this.itemsSelected);
        },
        guardar_orden_compra: function() {            
            if(!$("input[name='fecha2']").val()) return toastr.error("Selecciona una fecha");                
            // console.log(this.ordenCompra);
            let post_data = {
                FOLIO: 1,
                ID_PROVEEDOR: this.ordenCompra.IDPROV,                
                ID_COTIZACION: this.ordenCompra.IDCOTI, 
                ID_REQUISICION: this.ordenCompra.IDREQ,    
                FECHA:  $("input[name='fecha2']").val()
            }       
            // console.log(post_data);           
            axios
                .post(GLOBAL_APISERVER + "/private/vindgroup/insert_orden_compra/", post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        return toastr.error(response.data.message);  
                    }                         
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Orden de compra agregada",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.href ="./?view=vindgroup-ordenes-compra&menu=vindgroup-ordenes-compra";
                        }
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_cotizacion: function() {   
            this.$forceUpdate();         
            if(!this.select_proveedor) return toastr.error("Selecciona un proveedor");
            if(!this.cotizacion_a_agregar.PRECIO) return toastr.error("Escribe un precio");
            if(!$("input[name='fecha']").val()) return toastr.error("Selecciona una fecha estimada");
            if(!this.select_logistica) return toastr.error("Selecciona un tipo de logística");
            if(this.$el.querySelector("#moneda").value == "#") return toastr.error("Selecciona un tipo de moneda");
                                                     
            
            if(this.op_nueva_cotizacion === "existente") {
                let post_data = {
                    ID: this.cotizacion_a_agregar.ID,
                    ID_PROVEEDOR: this.select_proveedor,
                    PRECIO: this.cotizacion_a_agregar.PRECIO,
                    FECHA_ESTIMADA_ENTREGA:  $("input[name='fecha']").val(),
                    LOGISTICA: this.select_logistica,
                    ITEMS: this.itemsSelected,
                    MONEDA: this.$el.querySelector("#moneda").value
                }       
                console.log(post_data);
                if(this.archivosUp.length > 0){
                    console.log(this.archivosUp.length);
                    this.archivosUp.forEach((archivo, index) =>{
                        console.log(archivo);
                        axios
                        .post(GLOBAL_APISERVER + "/private/vindgroup/insert_archivos_cotizacion/?archivo="+archivo.FILENAME+"&id="+this.id_cotizacion+"&nombre="+archivo.NAME) 
                        .then(response =>{
                            console.log(response);
                        })                       
                        .catch(error => {
                            console.log(error);
                        })
                    })                                            
                }                
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/update_cotizacion_requisicion/", post_data)
                    .then(response => {
                        console.log(response);
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        }                         
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cotización editada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
            else if(this.op_nueva_cotizacion === "nueva") {
                let post_data = {
                    ID_PROVEEDOR: this.select_proveedor,
                    PRECIO: this.cotizacion_a_agregar.PRECIO,
                    FECHA_ESTIMADA_ENTREGA:  $("input[name='fecha']").val(),
                    LOGISTICA: this.select_logistica,
                    ID_REQUISICION: this.id,
                    ITEMS: this.itemsSelected,
                    MONEDA: this.$el.querySelector("#moneda").value
                }  
                console.log(post_data);  
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/insert_cotizacion_requisicion/", post_data)
                    .then(response => {
                        console.log(response.data.id_coti);
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        if(this.archivosUp.length > 0){
                            console.log(this.archivosUp.length);
                            this.archivosUp.forEach((archivo, index) =>{
                                console.log(archivo);
                                axios
                                .post(GLOBAL_APISERVER + "/private/vindgroup/insert_archivos_cotizacion/?archivo="+archivo.FILENAME+"&id="+response.data.id_coti+"&nombre="+archivo.NAME) 
                                .then(response =>{
                                    console.log(response);
                                })                       
                                .catch(error => {
                                    console.log(error);
                                })
                            })                                            
                        }                          
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cotización agregada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    })
                    .catch(error => {
                        console.log(error);
                    })
            }
        },
        eliminar_cotizacion: function(id) {            
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/delete_cotizacion_requisicion/?id='+id
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){                        
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cotización eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        },
        calificar: async function(){
            let element = null;
            let th = this;
            let coti_elegida = this.cotizacionesEval.find(element => element.ID == this.cotizacion_elegida);            
            this.cotizacionesEval.forEach((cotizacion, index) => {                             
                cotizacion.CALIFICACION = Number(cotizacion.CALIFP) + Number(cotizacion.CALIFTE) + Number(cotizacion.CALIFG) + Number(cotizacion.CALIFTP) + Number(cotizacion.CALIFSGI);
                element = document.getElementById('CALIFICACION'+index);
                if (cotizacion.CALIFICACION >= 85) {
                    element.className = "badge rounded-pill bg-light-success text-success font-size-sm";                    
                } else if (cotizacion.CALIFICACION >= 70 && cotizacion.CALIFICACION < 85) {
                    element.className = "badge rounded-pill bg-light-yellow text-yellow font-size-sm";
                } else if (cotizacion.CALIFICACION >= 59 && cotizacion.CALIFICACION <= 69) {
                    element.className = "badge rounded-pill bg-light-orange text-orange font-size-sm";
                } else if (cotizacion.CALIFICACION < 59) {
                    element.className = "badge rounded-pill bg-light-danger text-danger font-size-sm";
                }
                element.innerText = cotizacion.CALIFICACION;
                if (cotizacion.CALIFICACION > coti_elegida.CALIFICACION) {                    
                    th.cotizacion_elegida = cotizacion.ID;                    
                }
                //console.log(element);
            });
            //console.log(this.cotizacionesEval);
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContext;
            let vista = document.getElementById('vistaNombre').textContext;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});