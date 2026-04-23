axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoCurso: true,
        id_curso: null,
        curso: {nombre: ""},
        preguntas: [],
        pregunta_a_editar: {},
        opcion_guardado: "",
        fechas:''
    },
    mounted: function() { // init
        // Valida si hay un Id
        if(id_curso) {
            this.id_curso = id_curso;
            this.vistaNuevoCurso = false;
            this.obtener_curso();
            this.obtener_preguntas();
            this.obtener_fechas();
        }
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
                      Swal.fire({
                          title: "¡Excelente!",
                          text: "Pregunta eliminada",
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
        obtener_preguntas: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/preguntas/?id_curso='+this.id_curso
                )
            .then(response => {
                this.preguntas = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_una_pregunta: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/pregunta/?id='+_id
                )
            .then(response => {
                let { ID, PREGUNTA, RESPUESTA } = response.data.data;
                this.pregunta_a_editar = { ID, PREGUNTA, RESPUESTA };
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_pregunta:function(_op, _id){
            if (_op == "insertar") {
                this.pregunta_a_editar = {};
                $("#modal-nuevo-pregunta-label").html("Agregar pregunta");
                this.pregunta_a_editar.ID_CURSO = this.id_curso;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-pregunta-label").html("Editar pregunta");
                this.obtener_una_pregunta(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-pregunta").modal("show");
        },
        guardar_pregunta: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_pregunta();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_pregunta();
            }
        },
        insertar_pregunta:async function(opcion) {
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/pregunta/', this.pregunta_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Pregunta agregada", "success");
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
        editar_pregunta: async function(opcion) {
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/pregunta/', this.pregunta_a_editar
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Datos de pregunta actualizada",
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
    }
});