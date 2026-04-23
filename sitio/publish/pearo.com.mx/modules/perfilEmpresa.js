axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empleado:{},
        imagen: null,
        id_empleado:null,
        global_reposerver: "",

        id_empresa: "",
        empresaData: {},
        servicios: [],
        idServicios: [],
        serviciosContratar: [],
        serviciosSelect: [],
    },
    mounted: function(){
        th=this;
        if(id_empleado){
            this.id_empleado=id_empleado;
            this.obtenerEmpleado();
        }
        th.global_reposerver= global_reposerver + '/public';
        if(id_empresa){
            this.id_empresa=id_empresa;
            this.obtenerDataEmpresa();
            this.obtenerServicios();
        } else {
            this.obtenerEmpresa();
        }
    },
    methods: {
        obtenerEmpresa: function(){
            axios
                .get( global_apiserver + "/public/pearo/empresa_empleado/?id="+id_empleado)
                .then(response => {
                    let nombre_empresa = response.data.data[0];
                    this.empresa = nombre_empresa.NOMBRE;
                    this.id_empresa = nombre_empresa.ID;
                    this.obtenerDataEmpresa();
                    this.obtenerServicios();
                }).catch(error => {
                    console.log(error);
                });
        },
        obtenerDataEmpresa: function(){
            axios.get( global_apiserver + "/public/pearo/empresa_data/?id="+this.id_empresa)
            .then(response => {
                this.empresaData = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerEmpleado:function(){
            axios
                .get( global_apiserver + "/public/pearo/empleado/id/?id="+id_empleado)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empleado = response.data.data[0];
                    this.imagen = this.empleado.FOTO;                    
                    if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${global_reposerver}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }
                    this.status = parseInt(this.empleado.STATUS);
                }).catch(error => {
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
            await axios.get( global_apiserver + "/public/pearo/get_servicios_no_contratados_empresa/?ids="+this.idServicios)
            .then(response => {
                this.serviciosContratar = response.data.data;
            })
        },
        actualizaDatos: async function(){
            //Validaciones formulario
            if(!this.empresaData.GIRO_EMPRESA){return Swal.fire({title: "Error",text: "El giro de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.TAMANO_EMPRESA){return Swal.fire({title: "Error",text: "El tamaño de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.DIRECCION_EMPRESA){return Swal.fire({title: "Error",text: "La dirección de la empresa no puede estar vacía",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.NOMBRE_CONTACTO){return Swal.fire({title: "Error",text: "El contacto de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.PUESTO_CONTACTO){return Swal.fire({title: "Error",text: "El puesto de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.TELEFONO_CONTACTO){return Swal.fire({title: "Error",text: "El telefono de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.empresaData.EMAIL_CONTACTO){return Swal.fire({title: "Error",text: "El correo electrónico de la empresa no puede estar vacío",icon: "error",comfirmButtonText: "Ok"});};
            put_data = this.empresaData;
            await axios.put( global_apiserver + "/public/pearo/update_empresa/", put_data)
            .then(response => {
                if(response.data.message !== "error"){
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Datos actualizados con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    })
                }
            }).catch(error => {
                console.log(error);
            });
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
        }
    },
});
