axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoCurso: true,
        button_quitar_imagen: false,
        imagen: null,
    	id_curso: null,
    	curso: {nombre: ""},
        profesores: [],
        profesor_a_editar: {},
        opcion_guardado: "",
        editor_descripcion:"",
        fechas:[]
    },
    mounted:  function() { // init
        let text_area_desc = $('#textarea_descripcion');
        autosize(text_area_desc);
        // Valida si hay un Id
        if(id_curso) {
        	this.id_curso = id_curso;
            this.vistaNuevoCurso = false;
        	this.obtener_curso();
            this.obtener_profesores();
            this.obtener_fechas();
        }
        let foto_profesor = new KTImageInput('imagen');
        foto_profesor.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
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
    methods: {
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
        obtener_fechas: function() {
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
        obtener_profesores: function() {
            axios
            .get(
                //GLOBAL_APISERVER + '/private/webinars/curso/profesores/?id_curso='+this.id_curso
                GLOBAL_APISERVER + '/private/webinars/curso/profesores/no_borrados/?id_curso='+this.id_curso
                )
            .then(response => {
                //console.log(response);
                this.profesores = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_un_profesor: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/profesor/?id='+_id
                )
            .then(response => {
                let { ID, FOTO, NOMBRE, TITULO_PROFESIONAL, DESCRIPCION } = response.data.data;
                //console.log(response.data.data);
                this.profesor_a_editar = { ID, FOTO, NOMBRE, TITULO_PROFESIONAL, DESCRIPCION };
                this.editor_descripcion.setData(this.profesor_a_editar.DESCRIPCION ? this.profesor_a_editar.DESCRIPCION : "");
                this.imagen = FOTO;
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
        show_modal_nuevo_profesor:function(_op, _id){
            if (_op == "insertar") {
                this.profesor_a_editar = {};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-profesor-label").html("Agregar profesor");
                this.profesor_a_editar.ID_CURSO = this.id_curso;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-profesor-label").html("Editar profesor");
                this.obtener_un_profesor(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-profesor").modal("show");
        },
        gestion_de_guardado:async function(){
            this.profesores.forEach( async(profesor, idx) => {
                profesor.ORDEN = idx + 1;
                  await this.guardar_orden(profesor)
            });
        },
        guardar_orden:async function(profesor){
            let put_data={
                ID: profesor.ID,
                ORDEN: profesor.ORDEN
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/orden_profesores/',
                put_data) .then(function(response) {
                    Swal.fire("¡Excelente!", "Orden guardado", "success");
            		location.reload();
                 })
                 .catch(function(error){
                     console.log(error);
                 });
        },
        guardar_profesor: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_profesor();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_profesor();
            }
        },
        insertar_profesor:async function(opcion) {
            //console.log(this.profesor_a_editar)
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.profesor_a_editar.FOTO = null;
            }else{
                await this.subir_imagen();
            }
            this.profesor_a_editar.ORDEN = this.profesores=== undefined ?   this.profesor_a_editar.ORDEN= 1 :   this.profesor_a_editar.ORDEN=this.profesores.length+1;
            this.profesor_a_editar.DESCRIPCION= this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null;
            await axios.post(GLOBAL_APISERVER + '/private/webinars/curso/profesor/', this.profesor_a_editar
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Profesor agregado", "success");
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
        editar_profesor: async function(opcion) {
            //console.log("editar"+this.profesor_a_editar);
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.profesor_a_editar.FOTO = null;
            }else{
                await this.subir_imagen();
            }
            this.profesor_a_editar.DESCRIPCION=this.editor_descripcion.getData() !== "" ? this.editor_descripcion.getData() : null;
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/profesor/', this.profesor_a_editar
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Datos de profesor actualizado",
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
            this.profesores.splice(idx, 0, this.profesores.splice(idx-1, 1)[0]); 
        },
        down:function(idx){
            this.profesores.splice(idx, 0, this.profesores.splice(idx+1, 1)[0]); 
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
                    th.profesor_a_editar.FOTO = response.data.filename;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        eliminar_profesor: function(id){
            //let self_input = $(this);
            //let prof = $(this)[0];
            let id_prof = id;
            Swal.fire({
                title: "¿Estás seguro?",
                text: "El profesor se eliminará de este curso",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.eliminar_profesor_2(id_prof);
                }
            });
        },

        eliminar_profesor_2: async function(id){
            let th = this;
            let put_data = {
                ID : id,
                ARCHIVADO: 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/profesores/eliminar/', put_data
                ).then(function(response) {
                if(response.data.response === "success"){
                    //th.errors_inputs = [];
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Profesor eliminado",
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
    }
});
