axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
        infoUsuario: [],
        cambioFoto: false,
        foto: ""
    },
    async mounted () {
        //console.log(correo);
        await this.obtenerNombreUsuario();
        $('.dropify').dropify({
            messages: {
                'default': 'Arrastra y suelta tu archivo o haz click aquí',
                'replace': 'Arrastra y suelta tu archivo o haz click aquí para reemplazar',
                'remove': 'Quitar',
                'error': 'Ooops, algo salio mal.'
            },
            tpl: {
                wrap: '<div class="dropify-wrapper"></div>',
                loader: '<div class="dropify-loader"></div>',
                message: '<div class="dropify-message"><span class="file-icon" /> <p>{{ default }}</p></div>',
                preview: '<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',
                filename: '',
                clearButton: '',
                errorLine: '<p class="dropify-error">{{ error }}</p>',
                errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'
            }
        });
    },
    methods: {
        obtenerNombreUsuario: async function(){
            await axios.get(global_apiserver + "/public/vindgroup/get_nombre/usuario/sitio_bienvenida/?email="+correo)
            .then(response => {
                this.infoUsuario = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        actualizarUsuario: function(){
            if(this.cambioFoto){
                console.log("Si cambia foto");
                put_data = {
                    NOMBRE: this.infoUsuario.NOMBRE,
                    TELEFONO: this.infoUsuario.TELEFONO,
                    USUARIO: this.infoUsuario.USUARIO,
                    CORREO: this.infoUsuario.EMAIL,
                    IMAGEN: this.foto,
                    FOTO_CAMBIO: true
                };
            }else{
                console.log("No cambia foto");
                put_data = {
                    NOMBRE: this.infoUsuario.NOMBRE,
                    TELEFONO: this.infoUsuario.TELEFONO,
                    USUARIO: this.infoUsuario.USUARIO,
                    CORREO: this.infoUsuario.EMAIL,
                    FOTO_CAMBIO: false
                };
            }
            axios.put(global_apiserver + "/public/vindgroup/update/informacion_usuario/sitio/", put_data)
            .then(response => {
                console.log(response);
                if (response.data.error) {
                    Swal.fire({
                        title: "Algo salió mal",
                        text: response.data.mensaje,
                        icon: "error",
                        comfirmButtonText: "Ok"
                    })
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Datos actualizados con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }else{
                            location.reload();   
                        }
                    });
                }
            }).catch(error => {
                console.log(error);
            });
        },
        subirImagen: function(){
            let formData = new FormData();
            let th = this;
            let foto = document.querySelector('#filePhoto').files;
            if(foto.length > 0){
                formData.append('myFile', foto[0]);
            }
            this.cambioFoto = true;
            return axios.post(global_apiserver + '/public/repository/upload/', formData, {
        		headers: {
        			'Content-Type': 'multipart/form-data'
        		}
        	}).then(function(response) {
        		if(response.data.response === "ok") {
        			th.foto = response.data.filename;
        		}
        	}).catch(function(error) {
        		console.log(error);
        	});
        }
    }
});