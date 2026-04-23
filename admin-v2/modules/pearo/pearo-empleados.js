axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        empleados: [],
        table: "",
        errors_inputs: [],
        empleado_a_agregar: {}, 
        op_nuevo_empleado: 'nuevo',
        op_empresa: {selected: ''},
        empresas:{},
        prueba: {},
        new_hire: {},
        op_new_hire: 'nuevo',
        editor: "",
        editor2: "",
        msnjeBnven:"",
        actividades:"",
        documentos:{vitae:false, ine:false, nss:false, infonavit:false, curp:false, rfc:false, anteced:false},
        reload:0,
        id_emp:"",
    },
    mounted: function () {
        let th = this;
        this.carga_empleados();
        this.obtener_empresas();
        $("#datatable-empleados").on("click", ".eliminar-empleado", function() {
            let self_input = $(this);
            let empleado = $(this)[0];
            let id = $(empleado).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El empleado ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_empleado(id);
                }
            });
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
            th.actualizar_tabla();
        });
        this.cambiarNombreTitulo();
        $("#datatable-empleados").on("click", ".new-hire", function() {
            let empleado = $(this)[0];
            let id = $(empleado).attr("key");
            th.show_modal_new_hire(id);
            console.log(id);
        });
    },
    updated: function(){
        this.reload += 1
        //console.log(this.reload);
        if(this.reload == 1){
            let txt = document.getElementById(`txtarea`);
            //console.log(txt);
            ClassicEditor.create(txt).then(editor => {this.msnjeBnven.editor = editor; this.editor = editor;}).catch(error => {console.log(error);});
             let txt2 = document.getElementById(`txtarea2`);
            ClassicEditor.create(txt2).then(editor2 => {this.actividades.editor2 = editor2; this.editor2 = editor2;}).catch(error => {console.log(error);});
        }
    },
    methods: {
        actualizar_tabla: function() {
            this.table.destroy();
            this.carga_empleados();
            
        },
        carga_empleados: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + "/private/pearo/empleados/?id="+this.op_empresa.selected)
                .then(response => {
                    let empleados = response.data.data;
                    console.log("ok");
                    th.empleados = empleados;
                    this.table = $('#datatable-empleados').DataTable({
                        responsive: true,
                        data: empleados,
                        fixedHeader: true,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE',
                                render: function(data, type, full, meta){
                                    return `<div class="text-left"><a href="./?view=pearo-crear-empleado&menu=pearo-crear-empleado&id_empleado=${full.ID}">${data}</a></div>`;
                                }
                            },
                            {
                                data: 'PERMISOS'
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'TELEFONO'
                            },
                            {
                                data: 'FECHA_NACIMIENTO'
                            },
                            {
                                data: 'PAIS'
                            },
                            {
                                data: 'DIRECCION'
                            },
                            {data: 'ID',
                           render: function(data, type, full, meta) { 
                            //console.log(data);
                               return `
                               <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 new-hire" style="font-size: 10px; line-height: 1; width:68px; height:20px; padding: 3px; font-weight: bold;" key="${data}">
                                    Hire Packet
                               </a>
                                   `;
                           }},
                            {
                                data: 'ID'
                            }                            
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron empleados",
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
                            
                            targets: -1,
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-empleado" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar empleado">
                                <i class="icon text-dark-50 fas fa-trash"></i> Eliminar empleado
                                </a>`;
                            },
                        }],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                   
                })
        },
        eliminar_empleado: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/pearo/empleado_borrado/', put_data
                ).then(function(response) {                    
                    console.log(response)
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Empleado eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                }) 
                .catch(function(error){
                    console.log(error);
                });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        obtener_empresas: function() {
            axios
               .get(GLOBAL_APISERVER + '/private/pearo/empresas/')
               .then(response => {
                   //console.log(response.data.data);
                   let activos = response.data.response === "success" ? response.data.data : {};
                   this.empresas = activos;
                   //console.log(this.empresas);
               })
               .catch(function (error) {
                   console.log(error);
               })
       },
        show_modal_new_hire: async function (id_emp) {
            this.id_emp = id_emp;
            this.documentos={};
            this.editor.setData("");
            this.editor2.setData("");
            $("#modal-new-hire").modal("show");
            this.cargar_hire(id_emp);
        },
        cargar_hire: function(id_emp){
            axios
            .get(GLOBAL_APISERVER + '/private/pearo/obtener_hire/?id_empleado='+id_emp)
            .then(response => {
                if(response.data.response === "error") return;
                this.editor.setData(response.data.MENSAJE_BIENVENIDA);
                this.editor2.setData(response.data.ACTIVIDADES_TODO);
                this.documentos = JSON.parse(response.data.DOCUMENTOS_REQUERIDOS);
            })
            .catch(function (error) {
                console.log(error);
            })
        },
        guardar_hire: async function(){
            let th = this;
            post_data = {
                msnjeBnven: this.editor.getData(),
                actividades: this.editor2.getData(),
                documentos: this.documentos,
                id_empleado: this.id_emp
            }
            //console.log(post_data);
            axios.post(GLOBAL_APISERVER + "/private/pearo/hire/", post_data)
            .then(response => {
                //console.log(response);
                if(response.data.response === "error"){
                    return toastr.error(response.data.message);  
                } 
                else if(response.data.response === "warning") {
                    return toastr.warning(response.data.message);  
                } 
                Swal.fire({
                    title: "Excelente!", 
                    text: "Hire packet agregado", 
                    icon: "success",
                    showConfirmButton:true,
                    confirmButtonText: "Aceptar"
                }).then(value=>{
                    if(value.isConfirmed){
                        location.reload();
                    }
                });
            })
            .catch(error => {
                console.log(error);
            });
        }
    },
});