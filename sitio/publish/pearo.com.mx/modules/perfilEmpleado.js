axios.defaults.headers.common['token'] = global_token; // for all requests
var id_jefe='';
var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        empleado2:{},
        imagen: null,
        activo: true,
        id_empleado:'',
        id_empleado2:'',
        empresa: "",
        id_empresa: "",
        global_reposerver: "",
        status: true,
        servicios: [],
        idServicios: [],
        serviciosContratar: [],
        serviciosSelect: [],
        link_jefe:'',
        nombre_jefe:'',
        op_empleados:'',
        empleados_jefes:[],
        op_paises:'',
        latam_paises: ["Argentina","Bolivia","Brasil","Chile","Colombia","Costa Rica","Cuba","Ecuador","El Salvador","Guayana Francesa","Granada","Guatemala","Guayana","Haití","Honduras","Jamaica","México","Nicaragua","Paraguay","Panamá","Perú","Puerto Rico","República Dominicana","Surinam","Uruguay","Venezuela"],
        cambioFoto: false,
        foto: "",
        nothire: false,
    },
    mounted: function(){
       th=this;
        if(id_empleado != ''){
            this.id_empleado=id_empleado;
            if(id_empleado2 != ''){
                this.id_empleado2=id_empleado2;
            }
            this.cargar_hire(id_empleado);
        }
        th.global_reposerver= global_reposerver + '/public';
        this.obtenerEmpresa();
        this.obtenerEmpleado();
        this.obtenerEmpleados();        
        $('#op_empleados').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            height: "100px",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });
        $('#op_paises').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });        
    },
    methods: {        
        obtenerEmpleados:function(){
            axios
                .get( global_apiserver + "/public/pearo/obtener_empleados/")
                .then(response => {
                    this.empleados_jefes = response.data;
                });
        },
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    
        this.obtenerServicios();
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerEmpleado:function(){
            if(this.id_empleado2 != ""){
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado2)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];                    
                    this.nombre_jefe=(!response.data.nombre_jefe) ? "Este empleado no tiene jefe directo": response.data.nombre_jefe;
                    this.link_jefe = (!response.data.nombre_jefe)?"#":"./perfilEmpleado&id_empleado="+this.empleado.JEFE_DIRECTO;       
                    //this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
                axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado2 = response.data.data[0];                    
                    this.imagen = this.empleado2.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado2.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            } else {
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];                                        
                    this.imagen = this.empleado.FOTO;
                    this.foto = this.imagen;  
                    //console.log(this.foto);                    
                    $('#op_paises').val(this.empleado.PAIS).trigger('change.select2');
                    this.nombre_jefe=(!response.data.nombre_jefe) ? "Este empleado no tiene jefe directo": response.data.nombre_jefe;
                    this.link_jefe = (!response.data.nombre_jefe)?"#":"./perfilEmpleado&id_empleado="+this.empleado.JEFE_DIRECTO;
                    id_jefe=this.empleado.JEFE_DIRECTO;
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
                    console.log(error);
                });
            }
        },
        editar_empleado: async function(){
            if(this.empleado.PERMISOS == "administrador" || this.empleado.PERMISOS == "cliente"){
                if(!$('#op_empleados').val()){return Swal.fire({title: "Error",text: "Asigna un jefe",icon: "error",comfirmButtonText: "Ok"});}; 
            }
            if(!this.empleado.NOMBRE){return Swal.fire({title: "Error",text: "Escribe un nombre",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.PERMISOS){return Swal.fire({title: "Error",text: "Escribe un permiso",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.EMAIL){return Swal.fire({title: "Error",text: "Escribe un e-mail",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.TELEFONO){return Swal.fire({title: "Error",text: "Escribe un telefono",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.FECHA_NACIMIENTO){return Swal.fire({title: "Error",text: "Escribe la fecha de nacimiento",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.STATUS){return Swal.fire({title: "Error",text: "Escribe el status",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.PUESTO){return Swal.fire({title: "Error",text: "Escribe un puesto",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.FECHA_INGRESO){return Swal.fire({title: "Error",text: "Escribe una fecha de ingreso",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.RESUMEN){return Swal.fire({title: "Error",text: "Escribe una descripcion del empleado",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.SUELDO){return Swal.fire({title: "Error",text: "Escribe el ingreso economico",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.BENEFICIOS){return Swal.fire({title: "Error",text: "Escribe sus beneficios",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.NSS){return Swal.fire({title: "Error",text: "Escribe el Numero de seguridad social",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.CURP){return Swal.fire({title: "Error",text: "Escribe el CURP",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.RFC){return Swal.fire({title: "Error",text: "Escribe el RFC",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.AREA){return Swal.fire({title: "Error",text: "Asinga un area",icon: "error",comfirmButtonText: "Ok"});};
            if(!$('#op_paises').val()){return Swal.fire({title: "Error",text: "Asinga un país",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.DIRECCION){return Swal.fire({title: "Error",text: "Asinga una dirección",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.CUENTA_BANCARIA){return Swal.fire({title: "Error",text: "Asinga una cuenta bancaria",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.CLAVE){return Swal.fire({title: "Error",text: "Asinga una clave",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empleado.BANCO){return Swal.fire({title: "Error",text: "Asinga un banco",icon: "error",comfirmButtonText: "Ok"});};
            this.empleado.ACTIVOS_ASIGNADOS = "";//para que no aparezca null
            this.empleado.STATUS = this.status;
            this.empleado.PAIS = $('#op_paises').val();
            this.empleado.JEFE_DIRECTO = ($("#op_empleados").val() == null) ? id_jefe : $("#op_empleados").val();
            if (this.cambioFoto) {
                this.empleado.FOTO = this.foto;                
            }            
            put_data = this.empleado;
            //console.log(put_data);
            await  axios
                    .put(global_apiserver + "/public/pearo/empleado/", put_data)
                    .then(response => {
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Información actualizada con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                    th.opciones(opcion);
                                }else{
                                    location.reload();
                                    th.opciones(opcion);
                                }
                            });
                        }
                    }). catch(error => {
                        console.log(error);
                    });
        },
        obtenerServicios: async function(){
            await axios.get( global_apiserver + "/public/pearo/obtener_servicios_empresa/?id_empresa="+this.id_empresa)
            .then(response => {
                this.servicios = response.data.data;
                let serviciosNoContratados = response.data.data;
                for(let i = 0; i < serviciosNoContratados.length; i++){
                    this.idServicios.push(serviciosNoContratados[i].ID);
                }
                this.obtenerServiciosNoContratados();
            }).catch(error => {
                console.log(error);
            })
        },
        obtenerServiciosNoContratados: async function(){
            await axios.get( global_apiserver + "/public/pearo/get_servicios_no_contratados_empresa/")
            .then(response => {
                this.serviciosContratar = response.data.data;
            })
        },
        enviarSolicitud: async function(){
            var params = "?";
            params = params + "nombre=" + this.empresaData.NOMBRE_CONTACTO + " de " + this.empresaData.NOMBRE;
            params = params + "&apellidos=" + this.empresaData.NOMBRE;
            params = params + "&celular=" + this.empresaData.TELEFONO_CONTACTO;
            params = params + "&correo=" + this.empresaData.EMAIL_CONTACTO;
            params = params + "&mensaje= Hola, quisiera contratar los siguientes servicios " + this.serviciosSelect;
            axios
                .get(
                    global_apiserver + "/public/website/sendmail/"+params
                )
                .then(response => {
                  console.log(response);
                  if (response.data.response == "ok"){
                    Swal.fire('¡Muy bien!', 'Se ha enviado tu solicitud', 'success');
                  }
                })
                .catch(function (error) {
                  console.log(error);
                })
        }, 
        show_modal_cambiar_imagen: function(){
            $("#modal-cambiar-imagen").modal("show");
        },        
        subirImagen: function(){
            let formData = new FormData();
            let th = this;
            let foto = document.querySelector('#filePhoto').files;
            console.log("let foto: "+foto);
            if(foto.length > 0){
                formData.append('myFile', foto[0]);
            }
            this.cambioFoto = true;
            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.foto = response.data.filename;
                    console.log("let foto: "+th.foto);
                }
            }).catch(function(error) {
                console.log(error);
            });
        },
        imagen_predefinida: function(nameImagen){            
            this.cambioFoto = true;
            this.foto = nameImagen;            
        },
        cargar_hire: function(id_empleado){
            axios
            .get( global_apiserver + "/public/pearo/obtener_hire/?id_empleado="+id_empleado)
            .then(response => {
                if(response.data.response === "error") return;
                    if(response.data.message != "Datos obtenidos"){
                        //console.log("reponse vacio");
                        this.nothire = true;
                        }
                //console.log(response); 
            })
            .catch(function (error) {
                console.log(error);
            })
        }, 
    },
});