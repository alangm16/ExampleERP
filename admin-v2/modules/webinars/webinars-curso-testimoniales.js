axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoCurso: true,
        button_quitar_imagen: false,
        imagen: null,
        id_curso: null,
        numero_testimonios: 4,
        curso: {nombre: ""},
        testimonios: [],
        testimonio_a_editar: {},
        opcion_guardado: "",
        fechas:''
    },
    mounted: function() { // init
        // Valida si hay un Id
        if(id_curso) {
            this.id_curso = id_curso;
            this.vistaNuevoCurso = false;
            this.obtener_curso();
            this.obtener_testimonios();
            this.obtener_fechas();
        }
        let foto_testimonio = new KTImageInput('imagen');
        foto_testimonio.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
    },
    methods: {
        validar: function(index){
            Swal.fire({
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText:'Cancelar',
                confirmButtonText: 'Si, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                  this.btn_eliminar(index);
                }
              })


        },obtener_fechas:async function() {
                axios
                .get(GLOBAL_APISERVER + '/private/webinars/fechas/?id='+this.id_curso)
                .then(response => { 
                    if (response.response === "error") return toastr.error("Algo salio mal");
                   // console.log(response.data.data);
                    let {data: fechas = [] } = response.data;
                    this.fechas=fechas;
                })
                .catch(function (error) {
                    console.log(error);
                })
            },
        btn_eliminar: async function(id)
        {
            let th = this;
            let put_data = {
              ID:id,
              ACTIVO: 0         
          }
          
          await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/icono_eliminar/', put_data
              ).then(function(response) {
                  if(response.data.response === "success"){
                      $("#imagen").css({ 'background-image' : '' });
                      Swal.fire({
                          title: "¡Excelente!",
                          text: "Testimonio eliminado",
                          icon: "success",
                          comfirmButtonText: "Ok"
                      }).then(result => {
                          if (result.isConfirmed) {
                             return location.reload();;
                         }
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
        obtener_curso: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/?ubi=' + this.ubicacion + '&id='+this.id_curso
                )
            .then(response => {
                let curso = response.data.data;
                this.curso.nombre = curso.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_testimonios: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/testimonios/?id_curso='+this.id_curso
                )
            .then(response => {
               /*  console.log(response); */
                this.testimonios = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_un_testimonio: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/icono/?id='+_id
                )
            .then(response => {
                let { ID, IMAGEN, DESCRIPCION } = response.data.data;
                this.testimonio_a_editar = { ID, IMAGEN, DESCRIPCION };
                this.imagen = IMAGEN;
                if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }else {
                    $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                    $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                       .css("background-position", `center`); 
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_testimonio:function(_op, _id){
            if (_op == "insertar") {
                this.testimonio_a_editar = {};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-testimonio-label").html("Agregar testimonio");
                this.testimonio_a_editar.ID_CURSO = this.id_curso;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-testimonio-label").html("Editar testimonio");
                this.obtener_un_testimonio(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-testimonio").modal("show");
        },
        guardar_testimonio: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_testimonio();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_testimonio();
            }
        },
        insertar_testimonio:async function(opcion) {
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.testimonio_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/testimonio/', this.testimonio_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Testimonio agregado", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_testimonio: async function(opcion) {
           /*  console.log(this.testimonio_a_editar) */
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.testimonio_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/testimonio/', this.testimonio_a_editar
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Datos de testimonio actualizado",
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
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        subir_imagen:function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_curso = document.querySelector('[name="imagen"]').files;
            if (imagen_curso.length > 0) {
                formData.append('myFile', imagen_curso[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.testimonio_a_editar.IMAGEN = response.data.filename;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
    }
});