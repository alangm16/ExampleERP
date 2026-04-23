axios.defaults.headers.common['token'] = global_token; // for all requests
var app = new Vue({
	el: '#vue-content',
	data: {
		imagen:null,
		nombre:'',
		email:'',
		telefono:'',
		fecha_nac:'',
		carta_prec:null,
		cv:null,
		pais:'',
		direccion:'',
        op_paises:'',
        pais_select:'',
        //password:'',
        latam_paises: ["Argentina","Bolivia","Brasil","Chile","Colombia","Costa Rica","Cuba","Ecuador","El Salvador","Guayana Francesa","Granada","Guatemala","Guayana","Haití","Honduras","Jamaica","México","Nicaragua","Paraguay","Panamá","Perú","Puerto Rico","República Dominicana","Surinam","Uruguay","Venezuela"]
	},
    mounted: async function () {
        $('#op_paises').select2({
            placeholder: "Selecciona una opción",
            width: "100%",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });

        await this.eventos();

    },
	methods:{
		guardar_vacante:async function(){
			await this.subir_imagen();
			await this.subir_carta_presentacion();
			await this.subir_cv();
            if(!this.nombre){return Swal.fire({title: "Error",text: "Escribe tu nombre completo",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.email){return Swal.fire({title: "Error",text: "Escribe tu e-mail",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.telefono){return Swal.fire({title: "Error",text: "Escribe tu telefono",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.imagen){return Swal.fire({title: "Error",text: "Selecciona una imagen",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.fecha_nac){return Swal.fire({title: "Error",text: "Selecciona una fecha de nacimiento",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.cv){return Swal.fire({title: "Error",text: "Selecciona un archivo de CV",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.direccion){return Swal.fire({title: "Error",text: "Escribe tu dirección",icon: "error",comfirmButtonText: "Ok"});};
            //if(!this.password){return Swal.fire({title: "Error",text: "Escribe tu contraseña",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.pais_select){return Swal.fire({title: "Error",text: "Asinga un país",icon: "error",comfirmButtonText: "Ok"});};
			let post_data = {
	                NOMBRE: this.nombre,
	                EMAIL: this.email,
	                TELEFONO: this.telefono,
	                FECHA_NACIMIENTO: this.fecha_nac,
	                PAIS:this.pais_select,
	                DIRECCION: this.direccion,
                    //PASSWORD: this.password,
	                FOTO: this.imagen,
	                CARTA_PRESENTACION: this.carta_prec,
	                CV:this.cv,
	                ID_VACANTE:id_vacante            
	            }
			await axios
            .post(global_apiserver + "/public/pearo/insertar_vacante/", post_data)
            .then(response => {  
                console.log(response);              
                if (response.data.response=="error") {
                    if (response.data.op=="1") {
                        Swal.fire({
                        title: "¡Error!",
                        text: "Este correo ya está registrado",
                        icon: "error",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            th.opciones(opcion);
                        }else{
                            th.opciones(opcion);
                        }
                    })
                    }
                    toastr.error(response.data.message);
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Solicitud de vacante guardada",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            window.location.href = "./solicitud-vacante&vacante=" + permalink_vacante;
                        } else {
                            window.location.href = "./solicitud-vacante&vacante=" + permalink_vacante;
                        }
                    })
                }
            }). catch(error => {
                console.log(error);
            }
            );
		},
		subir_imagen:function(){
			let formData = new FormData();
            let th = this;
			//alert('test');
			let imagen_producto = document.querySelector('[name="imagen"]').files;
			if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
            }
            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.imagen = response.data.filename;
                        console.log(th.imagen);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
		},
		subir_carta_presentacion:function(){
			let formData = new FormData();
            let th = this;
			//alert('test');
			let archivo_carta = document.querySelector('[name="carta"]').files;
			if (archivo_carta.length > 0) {
                formData.append('myFile', archivo_carta[0]);
            }
            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.carta_prec = response.data.filename;
                        console.log(th.carta_prec);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
		},
		subir_cv:function(){
			let formData = new FormData();
            let th = this;
			//alert('test');
			let archivo_cv = document.querySelector('[name="cv"]').files;
			if (archivo_cv.length > 0) {
                formData.append('myFile', archivo_cv[0]);
            }
            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function(response) {
                    if (response.data.response === "ok") {
                        th.cv = response.data.filename;
                        console.log(th.cv);
                    }
                })
                .catch(function(error) {
                    console.log(error);
                });
		},
        eventos: async function()
        {
            th=this;
            $("#input-foto").on("change",function(){
              let filearray = $(this).val().split('\\');
              let filename = filearray[filearray.length-1];
              console.log(filename);
              $("label[for='input-foto']").text("Archivo seleccionado: "+filename);
            });
            $("#input-carta-prec").on("change",function(){
              let filearray = $(this).val().split('\\');
              let filename = filearray[filearray.length-1];
              console.log(filename);
              $("label[for='input-carta-prec']").text("Archivo seleccionado: "+filename);
            });
            $("#input-cv").on("change",function(){
              let filearray = $(this).val().split('\\');
              let filename = filearray[filearray.length-1];
              console.log(filename);
              $("label[for='input-cv']").text("Archivo seleccionado: "+filename);
            });
            $("#op_paises").on("change",function(){
                th.pais_select = $('#op_paises').val();
            });
        }
	}
});