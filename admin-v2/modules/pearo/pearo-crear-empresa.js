axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        empresa:{},
        vistaNuevaEmpresa: true,
        activo: true,
        id_empresa:null,
        servicios:[],
        nombre:"",
    },
    mounted:function(){
       th=this;
       if(id_empresa){
        this.id_empresa=id_empresa;
        this.vistaNuevaEmpresa=false;
        this.obtenerEmpresa();
        this.obtenerServicios();
        this.obtener_nombre_empresa();
       }  
       this.cambiarNombreTitulo();    
    },
    methods: {
        obtener_nombre_empresa:function(){
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/pearo/nombre_empresa/?id='+this.id_empresa).then(function(response){
                console.log(response);
                th.nombre = response.data.data.NOMBRE_EMPRESA;
            });
        },
        obtenerServicios:function(){
            let th=this;
            axios.get(GLOBAL_APISERVER + "/private/pearo/obtener_servicios/?id_empresa="+this.id_empresa)
            .then(function (response) {
                th.servicios=response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_empresa: async function (opcion) {
            if(!this.empresa.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.empresa.RAZON_SOCIAL) return toastr.error("Escribe una razón social");
            if(!this.empresa.NOMBRE_EMPRESA) return toastr.error("Escribe un nombre de la empresa");
            if(!this.empresa.GIRO_EMPRESA) return toastr.error("Escribe un giro de la empresa");
            if(!this.empresa.TAMANO_EMPRESA) return toastr.error("Escribe el tamaño de la empresa"); 
            if(!this.empresa.DIRECCION_EMPRESA) return toastr.error("Escribe la dirección de la empresa");
            if(!this.empresa.NOMBRE_CONTACTO) return toastr.error("Escribe el contacto de la empresa");
            if(!this.empresa.PUESTO_CONTACTO) return toastr.error("Escribe el puesto de contacto de la empresa");
            if(!this.empresa.TELEFONO_CONTACTO) return toastr.error("Escribe el teléfono del contacto de la empresa");
            if(!this.empresa.EMAIL_CONTACTO) return toastr.error("Escribe el correo del contacto de la empresa");

            post_data = this.empresa;
           await axios
            .post(GLOBAL_APISERVER + "/private/pearo/cliente/", post_data)
            .then(response => {
                console.log(response);
                if (response.data.error) {
                    toastr.error(response.data.mensaje);
                } else {
                    let id = response.data.ID;
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Empresa creada con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.href ="./?view=pearo-crear-empresa&menu=pearo-crear-empresa&id_empresa="+id;
                        }else{
                            location.href ="./?view=pearo-crear-empresa&menu=pearo-crear-empresa&id_empresa="+id;
                        }
                    })
                }
            }). catch(error => {
                console.log(error);
            }
            );
        },
        obtenerEmpresa:function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/cliente/?id="+id_empresa)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.empresa = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
        },
        editar_empresa: async function (opcion) {
            if(!this.empresa.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.empresa.RAZON_SOCIAL) return toastr.error("Escribe una razón social");
            if(!this.empresa.NOMBRE_EMPRESA) return toastr.error("Escribe un nombre de la empresa");
            if(!this.empresa.GIRO_EMPRESA) return toastr.error("Escribe un giro de la empresa");
            if(!this.empresa.TAMANO_EMPRESA) return toastr.error("Escribe el tamaño de la empresa"); 
            if(!this.empresa.DIRECCION_EMPRESA) return toastr.error("Escribe la dirección de la empresa");
            if(!this.empresa.NOMBRE_CONTACTO) return toastr.error("Escribe el contacto de la empresa");
            if(!this.empresa.PUESTO_CONTACTO) return toastr.error("Escribe el puesto de contacto de la empresa");
            if(!this.empresa.TELEFONO_CONTACTO) return toastr.error("Escribe el teléfono del contacto de la empresa");
            if(!this.empresa.EMAIL_CONTACTO) return toastr.error("Escribe el correo del contacto de la empresa");
            put_data = this.empresa;
            await  axios
                    .put(GLOBAL_APISERVER + "/private/pearo/cliente/", put_data)
                    .then(response => {
                        th.guardar_servicios();
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Empresa actulizada con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    th.opciones(opcion);
                                }else{
                                    th.opciones(opcion);
                                }
                            });
                        }
                    }). catch(error => {
                        console.log(error);
                    });
        },
        guardar_servicios:function(){
            let th=this;
            let post_data = this.servicios;
            axios
                .post(GLOBAL_APISERVER + "/private/pearo/cliente_servicios/?id_empresa="+this.id_empresa, post_data)
                .then(response => {
                   console.log(response);
                }).catch(error => {
                    console.log(error);
                });
        },
           
        opciones(opcion){
          //Actualizar y Seguir
          if(opcion === 1) {  //recargar pagina
            return location.reload(); 
            }
          //Guardar/Actualizar y Agregar Nuevo
          if(opcion === 2) { return location.href ="./?view=pearo-crear-empresa&menu=pearo-crear-empresa"; }
          //Guardar/Actualizar y Salir
          if(opcion === 3) { location.href ="./?view=pearo-empresas&menu=pearo-empresas"; }    
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});