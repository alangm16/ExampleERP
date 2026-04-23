axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        table:"",
        categorias: [],
        id_tab: null,
        op_categoria: {selected: ''},
        op_empresa: {selected: ''},
        activos:[],
        filtros:{
            CATEGORIA:''
        },       
        buscar:'',
        filtrado: false,
        status:'',
        id_empresa: '',
        activo_a_editar: {},
        activo_a_agregar: {},
        categoria:["Tecnología","Automoviles","Oficina"],
        activo_a_devolver: {},
        activo_a_asignar: {},
        empleados: {},
        //empresas:[], // Esta variable no se usa (Verificar) 
        op_empresa: {selected: " "},
        empresas:{},
        prueba: null
    },
     watch: {
        filtros: {  
            handler: function(value, old) {            
            this.actualizar_tabla(this.op_categoria);
            this.categorias=[];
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


        this.id_empresa = "";
        this.obtener_activos_filtrado();
        this.id_tab=id_tab;
        let th = this;        
        this.obtener_categorias();        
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
            placeholder: "Categoría",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });
        $('#op_empresa').select2({
            placeholder: "Selecciona Empresa",
            language: {
                "noResults": function(){
                    return "Sin resultados";
                }
            }
        });
        $('#op_empresa').on("change", function (e) { 
            th.op_empresa.selected = $(this).val();
            if (th.op_empresa.selected == " ") {
                th.id_empresa = "";
            } else {
            th.id_empresa = th.op_empresa.selected;
            }
            th.table.destroy();            
            th.obtener_activos_filtrado();
            th.obtener_empleados();
        });

        $("#datatable-activos").on("click", ".eliminar-activo", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El activo ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_activo(id);
                }
            });
        });
        $("#datatable-activos").on("click", ".asignar-activo", function() {
            //let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            //return console.log(id);
            th.activo_a_asignar.ID = id;
            $("#modal-asignar-activo").modal("show");
        });
        $("#datatable-activos").on("click", ".editar-activo", function() {
            //let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            console.log(lote);
            th.show_modal_nuevo_activo("editar", id);
        });
        $("#datatable-activos").on("click", ".devolver-activo", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key1");
            let id_emp = $(vacante).attr("key2");            
            Swal.fire({
                title: "¿Está seguro de devolver el activo?",
                icon: "warning",
                text: "Si acepta procederá a definir la fecha y observaciones.",
                showCancelButton: true,
                confirmButtonText: "Sí, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.devolver_activo(id, id_emp);
                }
            });
        });

        this.obtener_empresas();
        console.log(this.activo_a_editar)
        this.cambiarNombreTitulo();
    },
    methods: {    
        buscar_filtro: function(event) {
           // console.log(event);
            this.buscar=this.buscar;
            this.actualizar_tabla(this.op_categoria);
            this.obtener_proveedores();
        },
        obtener_empresas: function() {
             axios
                .get(GLOBAL_APISERVER + '/private/pearo/empresas/')
                .then(response => {
                    
                    // console.log(response.data.data);
                    let activos = response.data.response === "success" ? response.data.data : {};
                    // console.log(activos);
                    this.empresas = activos;
                    // console.log(this.empresas);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },        
        obtener_activos_filtrado: async function(categoria = "", empresa = "") {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
           let status = "";
            switch(id_tab) {
                case 1:
                    status = "";
                break;
                case 2:
                    status = "1";
                break;
                case 3:
                    status = "0";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
            }
            this.status=status;
            await axios
                .get(GLOBAL_APISERVER + '/private/pearo/activos_asignados/empresa/'
                    +'?empresa=' + this.id_empresa
                    +'&categoria=' + categoria
                    +'&buscar=' + this.buscar
                    +'&status=' + this.status
                    )
                .then(response => {
                    
                    let activos = response.data.response === "success" ? response.data.data : [];
                    this.activos = activos;                    
                    //this.emp_dummy = response.data.dummy;
                    console.log(activos);
                    if(this.status == "1")
                        this.crear_tabla_asignados(activos);
                    else if(this.status == "0")
                        this.crear_tabla_no_asignados(activos);
                    else this.crear_tabla_todos(activos);
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        }, 
        crear_tabla_todos: function(activos) {
            
            this.table = $('#datatable-activos').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 100,
                data: activos,

                fixedHeader: true,
                columns: [
                    {data: 'NOMBRE',
                    render: function(data, type, full, meta){
                        if (full.ID.ID_EMP != full.ID.ID_DUMMY){
                        return `<div class="text-left"><a class="text-primary editar-activo" key="${full.ID.ID}">${data}</a></div>`;
                        }else{
                        return `<div class="text-left"><p class="text-dark-50 text-primary">${data}</p></div>`;
                        }
                    }
                },
                    {data: 'FECHA_ADQUISICION'},
                    {data: 'CATEGORIA'},
                    {data: 'NUMERO_SERIE'},                    
                    {data: 'ID', width:"10%"},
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
                    //searchPlaceholder: "Buscar activos",
                    lengthMenu:     "Mostar _MENU_ activos",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ activos en total  ",
                    infoEmpty:      "No se encontraron activos",
                    infoFiltered:   "(Se encontraron _TOTAL_ activos)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando activos",
                    zeroRecords:    "No se encontraron activos",
                    emptyTable:     "No se encontraron activos",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,                        
                        render: function(data, type, full, meta) {                                                                                                                
                            //console.log(data)
                            if (data.ID_EMP != data.ID_DUMMY){
                                return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 devolver-activo"  
                                key1="${data.ID}" key2="${data.ID_EMP}" 
                                data-toggle="tooltip" data-placement="top" data-original-title="Devolver activo">
                                <i class="icon text-dark-50 fas fa-undo"></i>Devolver activo
                            </a>                                                       
                            `;                                
                            }else {
                                return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 asignar-activo"  
                                key="${data.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Asignar activo">
                                <i class="icon text-dark-50 fas fa-user-plus"></i>Asignar activo
                            </a>                          
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-activo" 
                                key="${data.ID}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar activo">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar activo
                            </a>
                            `;
                            }
                            
                        },
                    }
                ],pageLength: 100,
                "lengthChange": false,
                dom: 'lrtip'
            });
            $('#searchOuter').keyup(function(){
                th.table.search($(this).val()).draw();
            });
            KTApp.unblockPage();
        },
        crear_tabla_no_asignados: function(activos) {
            this.table = $('#datatable-activos').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 100,
                data: activos,
                fixedHeader: true,
                columns: [
                    {data: 'NOMBRE',
                    render: function(data, type, full, meta){
                        return `<div class="text-left"><a class="text-primary editar-activo" key="${full.ID} ">${data}</a></div>`;
                    }
                },
                    {data: 'CATEGORIA'},
                    {data: 'NUMERO_SERIE'},
                    {data: 'ID', width:"18%"},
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
                    searchPlaceholder: "Buscar activos",
                    lengthMenu:     "Mostar _MENU_ activos",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ activos en total  ",
                    infoEmpty:      "No se encontraron activos",
                    infoFiltered:   "(Se encontraron _TOTAL_ activos)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando activos",
                    zeroRecords:    "No se encontraron activos",
                    emptyTable:     "No se encontraron activos",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                        render: function(data, type, full, meta) { 
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 asignar-activo"  
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Asignar activo">
                                <i class="icon text-dark-50 fas fa-user-plus"></i>Asignar activo
                            </a>
                            </a>
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-activo" 
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar activo">
                                <i class="icon text-dark-50 fas fa-trash"></i>Eliminar activo
                            </a>
                            `;
                        },
                    }
                ],
            });
            KTApp.unblockPage();
        },
        crear_tabla_asignados: function(activos)
        {
            this.table = $('#datatable-activos').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 100,
                data: activos,
                fixedHeader: true,
                columns: [
                    {data: 'NOMBRE',
                    render: function(data, type, full, meta){
                        return `<div class="text-left"><a class="text-primary editar-activo" key="${full.ID.ID} ">${data}</a></div>`;
                    }
                },
                    {data: 'CATEGORIA'},
                    {data: 'NUMERO_SERIE'},
                    {data: 'EMPLEADO'},
                    {data: 'FECHA_ASIGNACION'},
                    {data: 'ID', width:"10%", render: function(data, type, full, meta) { 
                            return `
                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 devolver-activo"  
                                key1="${data.ID}" key2="${data.ID_EMP}" 
                                data-toggle="tooltip" data-placement="top" data-original-title="Devolver activo">
                                <i class="icon text-dark-50 fas fa-undo"></i>Devolver activo
                            </a>
                            `;
                        },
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
                    processing:     "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar activos",
                    lengthMenu:     "Mostar _MENU_ activos",
                    info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ activos en total  ",
                    infoEmpty:      "No se encontraron activos",
                    infoFiltered:   "(Se encontraron _TOTAL_ activos)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando activos",
                    zeroRecords:    "No se encontraron activos",
                    emptyTable:     "No se encontraron activos",
                    aria: {
                        sortAscending:  ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
                columnDefs: [
                    {
                        targets: -1,
                        orderable: false,
                        render: function(data, type, full, meta) { 
                            return `
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 devolver-activo"  
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Devolver activo">
                                <i class="fas fa-undo"></i>
                                </a>
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-activo"  
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar activo">
                                <i class="fas fa-edit"></i>
                            </a>
                            </a>
                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-activo" 
                                key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar activo">
                                <i class="fas fa-trash"></i>
                            </a>
                            `;
                        },
                    }
                ],
            });
            KTApp.unblockPage();
        },
        eliminar_activo: async function(id) {
            //let th = this;
            let put_data = {
                "ID": id,
                "ARCHIVADO": 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/pearo/activo_asignado_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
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
        obtener_categorias:function() {
            console.log("obtener categorias");
            axios
                .get( GLOBAL_APISERVER + '/private/pearo/activos_categorias/')
                .then(response => {
                    this.categorias = response.data.data;
                    //console.log
                }).catch(error => {
                    console.log(error);
                });
        },        
        resetear_filtros: function() {
            this.filtrado= false;
            if( $('#op_categoria').val() == null )
            {
                this.actualizar_tabla(this.op_categoria);
            }
            $('#op_categoria').val('').trigger('change');
            this.buscar = '';
        },
        actualizar_tabla: function(categoria = "") {
            let th = this;
            th.table.destroy();
            th.obtener_activos_filtrado(this.op_categoria);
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
        },
        show_modal_nuevo_activo:function(_op, _id){
            if (_op == "insertar") {
                this.activo_a_editar = {};
                this.activo_a_editar.ID_EMPRESA = this.id_empresa;
                this.activo_a_editar.ID_EMPLEADO = _id;//_id = 0
                $("#modal-nuevo-activo-label").html("Agregar Activo");
            }
            else if (_op == "editar") {
                this.obtener_un_activo(_id);//id_activo
                $("#modal-nuevo-activo-label").html("Editar Activo");
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-activo").modal("show");
        },
        obtener_un_activo: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/pearo/activo_asignado/?id='+_id
                )
            .then(response => {
                let {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ADQUISICION} = response.data.data; 
                this.activo_a_editar = {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ADQUISICION};
                let info_activo = response.data.data[0];
                let fecha_adquisicion = "";
                if (!!info_activo.FECHA_ADQUISICION){                    
                    fecha_adquisicion = info_activo.FECHA_ADQUISICION.split(" ");
                    this.activo_a_editar.FECHA_ADQUISICION = fecha_adquisicion[0];
                }                
                this.activo_a_editar.NOMBRE = info_activo.NOMBRE;
                this.activo_a_editar.CATEGORIA = info_activo.CATEGORIA;
                this.activo_a_editar.NUMERO_SERIE = info_activo.NUMERO_SERIE;                
                this.activo_a_editar.ID = _id;
                this.activo_a_editar.ID_EMPRESA = this.id_empresa;
                console.log(response);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_activo: function(){
            if (this.opcion_guardado == "insertar"){
                this.insertar_activo();
            }
            else if (this.opcion_guardado == "editar"){
                this.editar_activo();
            }
        },

        insertar_activo:async function() {
            if(!this.activo_a_editar.NUMERO_SERIE) return toastr.error("Coloca un número de serie");            
            if(!this.activo_a_editar.NOMBRE) return toastr.error("Coloca un nombre");
            if(!this.activo_a_editar.CATEGORIA) return toastr.error("Coloca una categoria");
            if(!this.activo_a_editar.FECHA_ADQUISICION) return toastr.error("Selecciona una fecha");
            if(!this.activo_a_editar.ID_EMPRESA) return toastr.error("Selecciona una empresa");        
            // console.log(this.activo_a_editar);
            await axios.post(GLOBAL_APISERVER + '/private/pearo/activo/', this.activo_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo guardado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else{
                        toastr.error(response.data.message);
                        console.log(response.data.error);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_activo: async function() {
            if(!this.activo_a_editar.NUMERO_SERIE) return toastr.error("Coloca un número de serie");
            if(!this.activo_a_editar.NOMBRE) return toastr.error("Coloca un nombre");
            if(!this.activo_a_editar.CATEGORIA) return toastr.error("Coloca una categoria");
            if(!this.activo_a_editar.FECHA_ADQUISICION) return toastr.error("Selecciona una fecha");
            //console.log(this.activo_a_editar);
            await axios.put(GLOBAL_APISERVER + '/private/pearo/actualizar_activo/', this.activo_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo editado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else{
                        toastr.error(response.data.message);
                        console.log(response.data.error);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        devolver_activo: function(id, ide) {
            //let th = this;
            this.activo_a_devolver.ID_ACTIVO = id;
            this.activo_a_devolver.ID_EMPLEADO = ide;            
            //console.log(this.activo_a_devolver);
            $("#modal-devolver-activo").modal("show");
        },
        aceptar_devolver_activo: async function() {
            //let th = this;
            if(!this.activo_a_devolver.FECHA_DEVOLUCION)
                return toastr.error("Defina una fecha de devolución");
            if(!this.activo_a_devolver.OBSERVACIONES)
                return toastr.error("Coloque observaciones del activo.");
            this.activo_a_devolver.FECHA_DEVOLUCION = this.activo_a_devolver.FECHA_DEVOLUCION.replace(/T/g, " ");
            this.activo_a_devolver.FECHA_DEVOLUCION = this.activo_a_devolver.FECHA_DEVOLUCION + ":00";
            let put_data = {
                "ID_EMPLEADO":this.activo_a_devolver.ID_EMPLEADO,
                "ID_ACTIVO": this.activo_a_devolver.ID_ACTIVO,                                        
                "FECHA_DEVOLUCION" : this.activo_a_devolver.FECHA_DEVOLUCION,
                "OBSERVACIONES" : this.activo_a_devolver.OBSERVACIONES
            }
            //console.log(put_data);
            await axios.post(GLOBAL_APISERVER + '/private/pearo/activo_asignado_devolver/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo devuelto",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                        console.log(response.data);
                    }
            }) 
            .catch(function(error){
                console.log(error);
            });
        },
        obtener_empleados: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/empleados/empresa/?id_empresa='+this.id_empresa)
                .then(response => {
                    let empleados = response.data.data;
                    console.log(response);
                    th.empleados = empleados;
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        aceptar_asignar_activo: async function() {
            //let th = this;
            if(!this.activo_a_asignar.FECHA_ASIGNACION)
                return toastr.error("Defina una fecha de asignación");            
            if(!this.activo_a_asignar.EMPLEADO)
                return toastr.error("Seleccione un empleado");
            if(!this.activo_a_asignar.FECHA_DEVOLUCION){
                
            } else {
                this.activo_a_asignar.FECHA_DEVOLUCION = this.activo_a_asignar.FECHA_DEVOLUCION.replace(/T/g, " ");
                this.activo_a_asignar.FECHA_DEVOLUCION = this.activo_a_asignar.FECHA_DEVOLUCION + ":00";
            }
            this.activo_a_asignar.FECHA_ASIGNACION = this.activo_a_asignar.FECHA_ASIGNACION.replace(/T/g, " ");
            this.activo_a_asignar.FECHA_ASIGNACION = this.activo_a_asignar.FECHA_ASIGNACION + ":00";
            
            let post_data = {
                "ID": this.activo_a_asignar.ID,
                "ID_EMPLEADO": this.activo_a_asignar.EMPLEADO,
                "FECHA_ASIGNACION" : this.activo_a_asignar.FECHA_ASIGNACION,
            }
            //console.log(post_data);
            await axios.put(GLOBAL_APISERVER + '/private/pearo/asignar_activo_asignado/', post_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Activo asignado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
                        })
                    }
                    else {
                        toastr.error(response.data.message);
                        console.log(response.data);
                    }
            }) 
            .catch(function(error){
                console.log(error);
            });
        },cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
    },
});