axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        servicio:{},
        vistaNuevoServicio: true,
        activo: true,
        id_servicio:null,
    },
    mounted:function(){
       th=this;
       if(id_servicio){
        this.id_servicio=id_servicio;
        this.vistaNuevoServicio=false;
        this.obtenerServicio();
       }    
       this.cambiarNombreTitulo();  
    },
    methods: {
        guardar_servicio: async function (opcion) {
            if(!this.servicio.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.servicio.DESCRIPCION) return toastr.error("Escribe una descripción");

            post_data = this.servicio;
           await axios
            .post(GLOBAL_APISERVER + "/private/pearo/servicio/", post_data)
            .then(response => {  
                console.log(response);              
                if (response.data.error) {
                    toastr.error(response.data.message);
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Servicio creado con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.opciones(opcion);
                        }else{
                            th.opciones(opcion);
                        }
                    })
                }
            }). catch(error => {
                console.log(error);
            }
            );
        },
        obtenerServicio:function(){
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/servicio/?id="+id_servicio)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.servicio = response.data.data[0];
                }).catch(error => {
                    console.log(error);
                });
        },
        editar_servicio: async function (opcion) {
            if(!this.servicio.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.servicio.DESCRIPCION) return toastr.error("Escribe una descripción");

            put_data = this.servicio;
            await  axios
                    .put(GLOBAL_APISERVER + "/private/pearo/servicio/", put_data)
                    .then(response => {
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Servicio actulizado con éxito",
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
        opciones(opcion){
          //Actualizar y Seguir
          if(opcion === 1) {  //recargar pagina
            return location.reload(); 
            }
          //Guardar/Actualizar y Agregar Nuevo
          if(opcion === 2) { return location.href ="./?view=pearo-crear-servicio&menu=pearo-crear-servicio"; }
          //Guardar/Actualizar y Salir
          if(opcion === 3) { location.href ="./?view=pearo-servicios&menu=pearo-servicios"; }    
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});