axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	button_quitar_imagen: false,
        imagen: null,
        vistaNuevoUsuario: true
    },
    mounted: function() {
        let th = this;
        
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function(imageInput) {
             $("#image-wrapper").css("background-position", `center`); 
        });
        this.obtener_datos();
       
    },
    methods: {
        obtener_datos: function() {
        	let th = this;
        	axios
        	.get(
        		GLOBAL_APISERVER +'/private/buzzmexico/gif/')
        	.then(response => {
               
                let { response: res } = response.data;
                if(res === "error") return "Algo salio mal";
                let usuario = response.data.data;
                 this.imagen = usuario.GIF;  
               
                 this.vistaNuevoUsuario=false;
                if(this.imagen != null) {
                      
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)
                                       .css("background-position", `center`); 
                                       $("#imagen").css("background-image", `none`);
                          
                                  
                   }
                   
        	})
        	.catch(function (error) {
        		console.log(error);
                
                  
        	});

           
        },
        quitar_gif:async function(){
             
            this.imagen= null;
         this.button_quitar_imagen = true;

         $("#imagen").css("background-image", 'url(assets/media/clever/no-image.png');


        },
        agregar_gif:async function(){
             

            this.button_quitar_imagen = false;
   
            $("#imagen").css("background-image", 'none');
   
   
           },
        guardar_producto:async function(opcion) {
            
            let th = this;
        	await this.subir_imagen();
         
            let post_data = {
                GIF:this.imagen,
            	
            }
            
            await axios.put(GLOBAL_APISERVER + '/private/buzzmexico/custom/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Datos actualizados", "success");
            			th.opciones(opcion);
            		}
            		else{
            			toastr.error(response.data.message);
            		}
            	})
            	.catch(function(error){
            		console.log(error);
            	});
        },
        insertar_configuracion: async function(opcion){
            if(this.imagen != null) return toastr.error("Revise los datos");
            let th = this;
            console.log(this.imagen);
        	await this.subir_imagen();
           
            let post_data = {
            	GIF: this.imagen,
            	
            }
            
            await axios.post(GLOBAL_APISERVER + '/private/buzzmexico/insert_custom/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Configuracion agregada", "success");
            			th.opciones(opcion);
            		}
            		else{
            			toastr.error(response.data.message);
            		}
                    console.log(response);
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
        	let imagen_producto = document.querySelector('[name="imagen"]').files;
        	if (imagen_producto.length > 0) {
        		formData.append('myFile', imagen_producto[0]);
        	}

        	return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
        		headers: {
        			'Content-Type': 'multipart/form-data'
        		}
        	}).then(function(response) {
        		if(response.data.response === "ok") {
        			th.imagen = response.data.filename;
                    //console.log(th.imagen);
        		}
        	})
        	.catch(function(error) {
        		console.log(error);
        	});
        },
    	opciones(opcion){
    		//Actualizar y Seguir
            if(opcion === 1) { location.reload(); }
    		
    		//Guardar/Actualizar y Agregar Nuevo
            
    	
    		//Guardar/Actualizar y Salir
            if(opcion === 3) { window.history.back() }
    	},
    }
});