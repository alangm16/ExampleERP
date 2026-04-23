axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        activo_a_editar: {},
        activo_a_devolver: {},
        table:"",
        empresa:"",
        id_empresa: "",
        categoria:["Tecnología","Automoviles","Oficina"],
        id_empleado: null,
        vistaNuevoActivo : false
    },
    mounted:function(){
        let th = this;
        if(id_empleado){
            this.id_empleado=id_empleado;
            this.vistaNuevoActivo=false;
            this.obtener_activos();
            this.obtenerEmpresa(id_empleado);
        }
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
        $("#datatable-activos").on("click", ".editar-activo", function() {
            //let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_activo("editar",id);
        });
        $("#datatable-activos").on("click", ".devolver-activo", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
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
                    th.devolver_activo(id);
                }
            });
        });
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_activos:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/activos_asignados/?id='+this.id_empleado)
                .then(response => { 
                    let vistas = response.data.data;
                    this.table = $('#datatable-activos').DataTable({
                        responsive: true,
                        data: vistas,
                        columns: [
                            {data: 'NUMERO_SERIE'},
                            {data: 'NOMBRE',
                            render: function(data, type, full, meta){
                                return `<div><a class="editar-activo"  
                                key="${full.ID}" href="#" data-toggle="tooltip" data-placement="top" data-original-title="Editar activo">
                                ${data}
                                </a></div>`;
                            }
                            },
                            {data: 'CATEGORIA'},
                            {data: 'FECHA_ASIGNACION'},
                            {data: 'ID'},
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
                                    return `<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 devolver-activo"  
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Devolver activo">
                                            <i class="fas fa-undo text-dark-50"></i> Devolver activo
                                            </a>
                                            </a>
                                            <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 eliminar-activo" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar activo">
                                            <i class="fas fa-trash text-dark-50"></i> Eliminar activo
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
        guardar_activo: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_activo();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_activo();
            }
        },
        insertar_activo:async function() {
            if(!this.activo_a_editar.NOMBRE) return toastr.error("Coloca una descripcion");
            if(!this.activo_a_editar.CATEGORIA) return toastr.error("Coloca una categoria");
            if(!this.activo_a_editar.NUMERO_SERIE) return toastr.error("Coloca un número de serie");
            if(!this.activo_a_editar.FECHA_ASIGNACION) return toastr.error("Selecciona una fecha");
            if(!this.activo_a_editar.ID_EMPLEADO) return toastr.error("Ingresa un empleado")
            if(!this.activo_a_editar.ID_EMPRESA) return toastr.error("No hay empresa asignada")
            await axios.post(GLOBAL_APISERVER + '/private/pearo/insertar_activo/', this.activo_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Activo insertado", "success");
                        location.reload();
                    }
                    else{
                        console.log(response)
                        toastr.error(response.data.message);
                        console.log(response.data.error);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_activo: async function() {
            if(!this.activo_a_editar.NOMBRE) return toastr.error("Coloca un nombre");
            if(!this.activo_a_editar.CATEGORIA) return toastr.error("Coloca una categoria");
            if(!this.activo_a_editar.NUMERO_SERIE) return toastr.error("Coloca un número de serie");
            if(!this.activo_a_editar.FECHA_ASIGNACION) return toastr.error("Selecciona una fecha");
            await axios.put(GLOBAL_APISERVER + '/private/pearo/actualizar_activo/', this.activo_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Activo actualizado", "success");
                        location.reload();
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
        devolver_activo: function(id) {
            //let th = this;
            this.activo_a_devolver.ID_ACTIVO = id;
            this.activo_a_devolver.ID_EMPLEADO = this.id_empleado;
            $("#modal-devolver-activo").modal("show");
        },
        aceptar_devolver_activo: async function(id) {
            //let th = this;
            if(!this.activo_a_devolver.FECHA_DEVOLUCION)
                return toastr.error("Defina una fecha de devolución");
            if(!this.activo_a_devolver.OBSERVACIONES)
                return toastr.error("Coloque observaciones del activo.");
            this.activo_a_devolver.FECHA_DEVOLUCION = this.activo_a_devolver.FECHA_DEVOLUCION.replace(/T/g, " ");
            this.activo_a_devolver.FECHA_DEVOLUCION = this.activo_a_devolver.FECHA_DEVOLUCION + ":00";
            let post_data = {
                "ID_ACTIVO": this.activo_a_devolver.ID_ACTIVO,
                "ID_EMPLEADO": this.activo_a_devolver.ID_EMPLEADO,
                "FECHA_DEVOLUCION" : this.activo_a_devolver.FECHA_DEVOLUCION,
                "OBSERVACIONES" : this.activo_a_devolver.OBSERVACIONES
            }
            //console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/pearo/activo_asignado_devolver/', post_data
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
        obtener_empresa_promesa: function(id_empl){
            return new Promise((resolve, reject) => {
                axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresa_empleado/?id="+id_empl )
                .then( response => {
                    if(response.data.response === "error") {
                        toastr.error(response.data.message);
                        reject(response.data.message);
                    } else {
                        let nombre_empresa = response.data.data[0];
                        this.empresa = nombre_empresa.NOMBRE;
                        this.id_empresa = nombre_empresa.ID;
                        resolve(nombre_empresa);
                    }
                })
                .catch( error => {
                    console.log(error);
                    reject(error);
                });
            });
        },
        obtenerEmpresa: function(id_empl){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresa_empleado/?id="+id_empl)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_un_activo: function(_id) {
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/activo_asignado/?id='+_id )
            .then(response => {
                let {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ASIGNACION} = response.data.data; 
                this.activo_a_editar = {NOMBRE, CATEGORIA, NUMERO_SERIE, FECHA_ASIGNACION};
                let info_activo = response.data.data[0];
                let fecha_asignacion = info_activo.FECHA_ASIGNACION.split(" ");
                this.activo_a_editar.NOMBRE = info_activo.NOMBRE;
                this.activo_a_editar.CATEGORIA = info_activo.CATEGORIA;
                this.activo_a_editar.NUMERO_SERIE = info_activo.NUMERO_SERIE;
                this.activo_a_editar.FECHA_ASIGNACION = fecha_asignacion[0];
                this.activo_a_editar.ID = _id;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_activo:function(_op, _id){
            
            this.obtener_empresa_promesa(_id)
            .then(datos_empresa => {
                this.activo_a_editar.ID_EMPRESA = datos_empresa.ID;
                this.activo_a_editar.ID_EMPLEADO = _id;
                // console.log(this.activo_a_editar.ID_EMPRESA);
            })
            .catch( error => {
                console.log(error);
            });
            
            if (_op == "insertar") {
                this.activo_a_editar.NOMBRE = "";
                this.activo_a_editar.CATEGORIA = "";
                this.activo_a_editar.NUMERO_SERIE = "";
                this.activo_a_editar.FECHA_ASIGNACION = "";
                
                
                $("#modal-nuevo-activo-label").html("Agregar Activo");
            }
            else if (_op == "editar") {
                this.obtener_un_activo(_id);//id_activo
                $("#modal-nuevo-activo-label").html("Editar Activo");
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-activo").modal("show");
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});