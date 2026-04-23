axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoCurso: true,
    	id_curso: null,
    	curso: {nombre: ""},
        temario: [],
        tema_a_editar: {},
        opcion_guardado: "",
        fechas:[]
    },
    mounted: function() { // init

        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);

        // Valida si hay un Id
        if(id_curso) {
        	this.id_curso = id_curso;
            this.vistaNuevoCurso = false;
            this.obtener_curso();
            this.obtener_temario();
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
        },
        obtener_fechas:function() {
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
        btn_eliminar:async function(id) {

            let th = this;
            let put_data = {
              ID:id,
              ACTIVO: 0         
          }
          
          await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/tema_eliminar/', put_data
              ).then(function(response) {
                  console.log(response);
                  if(response.data.response === "success"){
                      $("#imagen").css({ 'background-image' : '' });
                      Swal.fire({
                          title: "¡Excelente!",
                          text: "Tema eliminado",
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
             BalloonEditor
             .create( document.querySelector( '#textarea_descripcion' ) )
             .then( editor => {
                // console.log( editor );
                this.editor_descripcion = editor;
            } )
             .catch( error => {
                console.error( error );
            } );
         },
         obtener_temario: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/temario/?curso='+this.id_curso
                )
            .then(response => {
                console.log(response);
                this.temario = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_un_tema: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/tema/?id='+_id
                )
            .then(response => {
                this.tema_a_editar = response.data.data;
                this.editor_descripcion.setData(this.tema_a_editar.DESCRIPCION);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_tema:function(_op, _id){
            if (_op == "insertar") {
                $("#modal-nuevo-tema-label").html("Agregar tema");
                this.tema_a_editar = {ID_CURSO:this.id_curso};
            }
            else if (_op == "editar") {
                $("#modal-nuevo-tema-label").html("Editar tema");
                this.obtener_un_tema(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-tema").modal("show");
        },
        gestion_de_guardado:async function(){
            this.temario.forEach( async(tema, idx) => {
                tema.ORDEN = idx + 1;
                  await this.guardar_orden(tema)
            });
        },
        guardar_orden:async function(tema){
            let put_data={
                ID: tema.ID,
                ORDEN: tema.ORDEN
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/orden_temario/',
                put_data) .then(function(response) {
                    Swal.fire("¡Excelente!", "Orden guardado", "success");
            		location.reload();
                 })
                 .catch(function(error){
                     console.log(error);
                 });
        },
        guardar_tema: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_tema();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_tema();
            }
        },
        insertar_tema:async function(opcion) {
             this.tema_a_editar.DESCRIPCION=this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null;
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/tema/', this.tema_a_editar
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Curso agregado", "success");
            			location.reload();
            		}
            		else{
            			toastr.error(response.data.message);
            		}
                    this.tema_a_editar.ORDEN = this.temario.length+1;
            	})
            	.catch(function(error){
            		console.log(error);
            	});
            },
            editar_tema: async function(opcion){
                this.tema_a_editar.DESCRIPCION=this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null;
                await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/tema/', this.tema_a_editar
                    ).then(function(response) {
                        if(response.data.response === "success"){
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Tema actualizado",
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
            up:function(idx){
                this.temario.splice(idx, 0, this.temario.splice(idx-1, 1)[0]); 
            },
            down:function(idx){
                this.temario.splice(idx, 0, this.temario.splice(idx+1, 1)[0]); 
            },
            }
        });