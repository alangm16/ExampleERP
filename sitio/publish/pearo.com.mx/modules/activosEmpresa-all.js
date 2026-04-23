axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_empleado:'',
        id_empleado2: '',
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        activos: [],
        categorias:["Tecnología", "Automoviles", "Oficina"],
    },
    mounted: async function(){
        let th=this;
        this.id_empresa = this.id_empresa;
        if(id_empleado != ''){
            this.id_empleado=id_empleado;
            if(id_empleado2 != ''){
                this.id_empleado2=id_empleado2;
            }
        }
        th.global_reposerver= global_reposerver + '/public';
        this.obtenerEmpresa();
        await this.obtenerActivos(id_empresa);
    },
    methods: {
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerActivos: async function(empresa){
            await axios.get(global_apiserver + "/public/pearo/get_all_activos/empresa/?empresa="+empresa)
            .then(response => {
                //console.log(response);
                this.activos = response.data.data;
            }).catch(error => {
                console.log(error);
            });
        },
        borrar: async function(id_activo){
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
                    this.eliminar_activo(id_activo);
                }
            });
        },
        eliminar_activo: async function(idd){
            let put_data = {
                "ID": idd,
                "ARCHIVADO": 1
            }
            await axios.put(global_apiserver + '/public/pearo/activo_asignado_eliminar/', put_data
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
        modificarActivo: async function(id){
            let activo;
            await axios.get(global_apiserver + "/public/pearo/activo_asignado/?id="+id)
            .then(response => {
                //console.log(response);
                activo = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
            let categoriasHTML = "";
            this.categorias.forEach(categoria => {
                if(activo.CATEGORIA == categoria){
                    categoriasHTML += `<option value="${categoria}" selected>${categoria}</option>`;
                }else{
                    categoriasHTML += `<option value="${categoria}">${categoria}</option>`;
                }
            });
            Swal.fire({
                title: "Editar activo",
                html: `
                <div class="form-group focused">
                    <label class="form-control-label" for="input-no-serie">Numero de serie del activo</label>
                    <input type="text" id="input-no-serie" class="form-control form-control-alternative" value="${activo.NUMERO_SERIE}"/>
                    <label class="form-control-label" for="input-descripcion">Descripción del activo</label>
                    <input type="text" id="input-descripcion" class="form-control form-control-alternative" value="${activo.NOMBRE}"/>
                    <label class="form-control-label" for="input-categoria">Categoria del activo</label>
                    <div>
                        <select class="form-control datatable-input" id="op_categorias">
                            ${categoriasHTML}
                        </select>
                    </div>
                    <label class="form-control-label" for="input-categoria">Fecha de asignación</label>
                    <input type="datetime-local" class="form-control datatable-input" id="calendario_1" name="fecha_inicial" placeholder="Asignación" autocomplete="off" value="${activo.FECHA_ASIGNACION}"/>
                </div>
                `,
                confirmButtonText: "Guardar",
                cancelButtonText: "Cancelar",
                showCancelButton: true
            }).then(result => {
                if(result.isConfirmed){
                    let no_serie = document.getElementById("input-no-serie").value;
                    let descripcion = document.getElementById("input-descripcion").value;
                    let categoria = $("#op_categorias :selected").text();
                    //Formatear fecha correctamente
                    let fecha_asig = document.getElementById("calendario_1").value; let fechaArr = fecha_asig.split('T');
                    let fechaFormato = fechaArr[0] + " " + fechaArr[1]+":00";
                    //Validaciones
                    if(no_serie == ""){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'El número de serie del activo no puede estar vacio',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else if(descripcion == ""){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'El nombre no puede estar vacío',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else if(fecha_asig == ''){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Introduce una fecha correcta',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else{ 
                        let put_data = {
                            NOMBRE: descripcion,
                            NUMERO_SERIE: no_serie,
                            CATEGORIA: categoria,
                            FECHA_ASIGNACION: fechaFormato,
                            ID_ACTIVO: id
                        };
                        axios.put(global_apiserver + "/public/pearo/actualizar_activo/", put_data)
                        .then(response => {
                            if (response.data.response == "error") {
                                return Swal.fire({title: "Error",text: response.data.message,icon: "error",comfirmButtonText: "Ok"});
                            } else {
                                //console.log(response);
                                Swal.fire({
                                    title: "¡Excelente!",
                                    text: "Activo editado con éxito",
                                    icon: "success",
                                    comfirmButtonText: "Ok"
                                }).then(result => {
                                    if(result.isConfirmed){
                                        location.reload();
                                    }
                                }); 
                            }
                        }).catch(error => {
                            console.log(error);
                        });
                    }
                }
            })
        },
        crearActivo: function(){
            let categoriasHTML = `<option value="#" selected>Selecciona una categoria</option>`;
            this.categorias.forEach(categoria => {
                categoriasHTML += `<option value="${categoria}">${categoria}</option>`;
            });
            Swal.fire({
                title: "Insertar activo",
                html: `
                <div class="form-group focused">
                    <label class="form-control-label" for="input-no-serie">Número de serie</label>
                    <input type="text" id="input-no-serie" class="form-control form-control-alternative"/>
                    <label class="form-control-label" for="input-descripcion">Nombre del activo</label>
                    <input type="text" id="input-descripcion" class="form-control form-control-alternative"/>
                    <label class="form-control-label" for="input-categoria">Categoria del activo</label>
                    <div>
                        <select class="form-control datatable-input" id="op_categorias">
                            ${categoriasHTML}
                        </select>
                    </div>
                    <label class="form-control-label" for="input-categoria">Fecha de asignación</label>
                    <input type="datetime-local" class="form-control datatable-input" id="calendario_1" name="fecha_inicial" placeholder="Asignación" autocomplete="off"/>
                </div>
                `,
                confirmButtonText: "Guardar",
                cancelButtonText: "Cancelar",
                showCancelButton: true
            }).then(result => {
                if(result.isConfirmed){
                    let no_serie = document.getElementById("input-no-serie").value;
                    let descripcion = document.getElementById("input-descripcion").value;
                    let categoria = $("#op_categorias :selected").text();
                    //Formatear fecha correctamente
                    let fecha_asig = document.getElementById("calendario_1").value; let fechaArr = fecha_asig.split('T');
                    let fechaFormato = fechaArr[0] + " " + fechaArr[1]+":00";
                    //Validaciones
                    if(no_serie == ""){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'El número de serie del activo no puede estar vacio',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else if(descripcion == ""){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'El nombre no puede estar vacío',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else if(categoria == "Selecciona una categoria"){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Selecciona una categoria válida',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else if(fecha_asig == ''){
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Introduce una fecha y hora correcta',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }else{
                        let post_data = {
                            EMPRESA: this.id_empresa,
                            NOMBRE: descripcion,
                            CATEGORIA: categoria,
                            NUMERO_SERIE: no_serie,
                            FECHA_ASIGNACION: fechaFormato
                        };
                        axios.post(global_apiserver + "/public/pearo/insert_activo/empresa_sin_asignar/", post_data)
                        .then(response => {
                            //console.log(response);
                            if(response.data.response){
                                Swal.fire({
                                    title: "¡Excelente!",
                                    text: "Activo creado correctamente",
                                    icon: "success",
                                    comfirmButtonText: "Ok"
                                }).then(result => {
                                    if(result.isConfirmed){
                                        location.reload();
                                    }
                                }); 
                            }
                        }).catch(error => {
                            console.log(error);
                        });
                    }
                }
            });
        }
    },
});
