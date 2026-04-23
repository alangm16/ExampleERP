axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        imagen: null,
    	vistaNuevoCliente: true,
    	id_cliente: null,
        nombre: null,
        anuncio:{
            ACTIVO: 1,
            TIPO_LIMITE: 'fecha',
            TIPO: 'box',
        }
        
    },
    mounted: function() {
        // Valida si hay un Id
        if(id) {
        	this.id_cliente = id;
            this.vistaNuevoCliente = false;
        	
            this.obtener_anuncio(id); 
        }
    },
    methods: {
      
        
        
    	opciones: function (opcion){
    		//Actualizar y Seguir
            if(opcion == 1) { return location.reload(); }
    		
    		//Guardar/Actualizar y Agregar Nuevo
            if(opcion == 2) { return location.href ="./?view=publicidad-crear-anuncio&menu=publicidad-crear-anuncio"; }
    	
    		//Guardar/Actualizar y Salir
            if(opcion == 3) { location.href ="./?view=publicidad-anuncios&menu=publicidad-anuncios"; }
    	},
        
        obtener_anuncio: function(id){

            axios
            .get(GLOBAL_APISERVER + '/private/publicidad/anuncio/?id='+id)
            .then(response => {
                if(response.data.response === "success"){
                this.anuncio=response.data.data;
                this.anuncio.IMAGEN_M=GLOBAL_PUBLIC_REPO+"/"+this.anuncio.IMAGEN;
                this.imagen = this.anuncio.IMAGEN;
            }
            })
            .catch(function (error) {
                console.log(error);
                
            })
        },
        cambiarimagen: function(e){
            const file = e.target.files[0];
            
            if(file != undefined){
            this.anuncio.IMAGEN_M = URL.createObjectURL(file);
            app.$set(this.anuncio,this.anuncio)
            }
        },

        guardar_anuncio: async function(opcion){

            let th = this;
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.anuncio.IMAGEN = null;
            }else{
                await this.subir_imagen();
                this.anuncio.IMAGEN=this.imagen;
            }
    		let post_data = {
                NOMBRE: this.anuncio.NOMBRE,
                TIPO: this.anuncio.TIPO,
                LINK: this.anuncio.LINK,
                IMAGEN: this.anuncio.IMAGEN,
                PROPIETARIO: this.anuncio.PROPIETARIO,
                ACTIVO: this.anuncio.ACTIVO,
                TIPO_LIMITE: this.anuncio.TIPO_LIMITE,
                FECHA_LIMITE: this.anuncio.FECHA_LIMITE,
                CANTIDAD_LIMITE: this.anuncio.CANTIDAD_LIMITE,
            }
            if(post_data.TIPO_LIMITE == "cantidad")
            {
                post_data.FECHA_LIMITE = null;  
            }else
            {
                post_data.CANTIDAD_LIMITE = null;
            }
          
            
            await axios.post(`${GLOBAL_APISERVER}/private/publicidad/anuncio/`,
            post_data) .then(function(response) {

                Swal.fire({
                    title: '¡Excelente!',
                    text: "Anuncio Insertado",
                    icon: 'success',
                    
                    confirmButtonColor: '#3085d6',
                   
                    confirmButtonText: 'Ok'
                  }).then((result) => {
                    if (result.isConfirmed) {
                        th.opciones(opcion);
                    }
                  })
            
               
             })
             .catch(function(error){
                 console.log(error);
             });


        },
        editar_anuncio: async function(opcion){

            let th = this;
        
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
            
            }else{
                await this.subir_imagen();
                this.imagen =this.imagen;
            }
    		let put_data = {
                NOMBRE: this.anuncio.NOMBRE,
                TIPO: this.anuncio.TIPO,
                LINK: this.anuncio.LINK,
                IMAGEN: this.imagen,
                PROPIETARIO: this.anuncio.PROPIETARIO,
                ACTIVO: this.anuncio.ACTIVO,
                TIPO_LIMITE: this.anuncio.TIPO_LIMITE,
                FECHA_LIMITE: this.anuncio.FECHA_LIMITE,
                CANTIDAD_LIMITE: this.anuncio.CANTIDAD_LIMITE,
                ID:  id
            }
            if(put_data.TIPO_LIMITE == "cantidad")
            {
                put_data.FECHA_LIMITE = null;  
            }else
            {
                put_data.CANTIDAD_LIMITE = null;
            }
            await axios.put(`${GLOBAL_APISERVER}/private/publicidad/anuncio/`,
            put_data) .then(function(response) {
                  
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Anuncio actualizado",
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                  }).then((result) => {
                    if (result.isConfirmed) {
                        th.opciones(opcion);
                       
                      
                    }
                  })
            
               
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
        	let imagen_anuncio = document.querySelector('[name="imagen"]').files;
        	if (imagen_anuncio.length > 0) {
        		formData.append('myFile', imagen_anuncio[0]);
        	}

        	return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
        		headers: {
        			'Content-Type': 'multipart/form-data'
        		}
        	}).then(function(response) {
        		if(response.data.response === "ok") {
        			th.imagen = response.data.filename;
        		}
        	})
        	.catch(function(error) {
        		console.log(error);
        	});
        },
    }
});