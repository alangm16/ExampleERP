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
    console.log(selected_items);
}

document.getElementById('acciones-en-lote').style.display = 'none'

var app = new Vue({
    el: '#vue-content',
    data: {
        empleado_a_editar: {},
        table:"",
        nombre:"",
        id_empresa:null,
        empleado:{},   
        guardado:"" ,
        id_tab:null,
        status: "",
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
    mounted:function(){
        this.id_tab = id_tab;
        let th = this;
        //this. cargar_hire();
        if(id_empresa){
            this.id_empresa=id_empresa;
            this.obtener_nombre_empresa();
        }
        this.obtener_empleados();
        $("#datatable-empleados").on("click", ".eliminar-empleado", function() {
            //let self_input = $(this);
            let empleado = $(this)[0];
            let id = $(empleado).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El empleado ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_empleado(id);
                }
            });
        });
        this.cambiarNombreTitulo();
        $("#datatable-empleados").on("click", ".new-hire", function() {
            let empleado = $(this)[0];
            let id = $(empleado).attr("key");
            th.show_modal_new_hire(id);
            console.log(id);
        });
        // let txt = document.getElementById(`txtarea`);
        //     //console.log(txt);
        //     ClassicEditor.create(txt).then(editor => this.msnjeBnven.editor = editor).catch(error => {console.log(error);});
        // let txt2 = document.getElementById(`txtarea2`);
        //     ClassicEditor.create(txt2).then(editor2 => this.actividades.editor2 = editor2).catch(error => {console.log(error);});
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
        obtener_nombre_empresa:function(){
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/pearo/nombre_empresa/?id='+this.id_empresa).then(function(response){
                //console.log(response);
                th.nombre = response.data.data.NOMBRE_EMPRESA;
            });
        },
        obtener_empleados:function() {
            
            let th = this;
            switch(id_tab) {
                case 1:
                    this.status = "todos";
                break;
                case 2:
                    this.status = "activos";
                break;
                case 3:
                    this.status = "inactivos";
                break;
                default:
                    return toastr.error("Error");
                break;
            } 
            axios
                .get(GLOBAL_APISERVER +  '/private/pearo/empleados/filtrado/'
                    +'?empresa=' + this.id_empresa
                    +'&status=' + this.status)
                .then(response => { 
                    //console.log(response);
                    let vistas = response.data.data;
                    //console.log(vistas);
                    vistas = vistas.map(item=>{
                        return {
                        ... item, 
                        STATUS:item.STATUS != 1 ? 'Inactivo' : 'Activo' 
                            } 
                        })
                    this.table = $('#datatable-empleados').DataTable({
                        responsive: true,
                        data: vistas,
                        columns: [
                           // {data: 'NOMBRE_EMPRESA'},
                           {data: 'ID_EMPLEADO',
                           render: function(data, type, full, meta) { 
                               return `
                                   <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                       <input type="checkbox" value="1">
                                       <span onclick="handleSelectedItems(${data})"></span>
                                   </label>
                                   `;
                           }},
                           {data: 'NOMBRE',
                           render: function(data, type, full, meta){
                            return `<div class="text-left"><a href="./?view=pearo-crear-empleado&menu=pearo-crear-empleado&id_empleado=${full.ID_EMPLEADO}">${data}</a></div>`;
                        }
                        },
                           {data: 'STATUS'},
                            {data: 'EMAIL'},
                            {data: 'TELEFONO'},
                            {data: 'PERMISOS'},
                            {data: 'ID_EMPLEADO',
                           render: function(data, type, full, meta) { 
                            //console.log(data);
                               return `
                               <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 new-hire" style="font-size: 10px; line-height: 1; width:68px; height:20px; padding: 3px; font-weight: bold;" key="${data}">
                                    Hire Packet
                               </a>
                                   `;
                           }},
                            {data: 'ID_EMPLEADO'},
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
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `
                                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-empleado" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar empleado">
                                            <i class="icon text-dark-50 fas fa-trash"></i>Eliminar empleado
                                            </a>
                                            `;
                                },
                            }
                        ],
                        pageLength: 100,
                        "lengthChange": false,
                        dom: 'lrtip'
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
                        th.table.button(2).trigger();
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

        mover_en_lote: async function() {
            this.faseSolicitudLote="null";
            for(item of selected_items){
                axios
                .post(GLOBAL_APISERVER + `/private/pearo/empleado_background/?ID_EMPLEADO=${item}`)
                .then(response => {
                    if(response.data.response === "error"){
                        return toastr.error(response.data.message);  
                    }
                    else if(response.data.response === "warning") {
                        return toastr.warning(response.data.message);  
                    }  
                    Swal.fire("Excelente!","Background checks agregado", "success");
                    location.reload();
                })
                //console.log(item);
            }
            selected_items = [];
            document.querySelectorAll("input[type=checkbox]").forEach(function(element){
                element.checked=false;
            })
            //$("#modal-fase-lote").modal("show");

        },
    
        eliminar_empleado: async function(id) {
            //let th = this;
            let put_data = {
                "ID": id,
                "ARCHIVADO": 1,
            }
            await axios.put(GLOBAL_APISERVER + '/private/pearo/empleado_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Empleado eliminado correctamente",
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
        }, cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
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