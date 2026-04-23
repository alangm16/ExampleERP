axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        dropzone_archivo: "",
        archivo: null,        
        button_quitar_archivo: "",
        textarea_errores_carga_archivos: "",
        table:"",
        nombre: "",
        nombreArchivo: "",
        notaArchivo: null,
        infoCotizacionProyecto: {},
        costo_total: 0,
    },
    mounted:async function(){
        let th = this;  
        this.dropzone_archivo = new Dropzone('#kt_dropzone_2', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN
                  },
         acceptedFiles: "application/pdf,.txt",
            success: function(file, response) {
                if (response.response === "ok") {
                    th.archivo = response.filename;  
                    console.log(th.archivo);
                } else {
                    toastr.error(response.message);
                }
            }
        });
    },
    methods: {
        
        insertar_archivo: async function (){
            let th = this;
            if(!this.archivo) {return toastr.error("No se ha seleccionado ningún archivo");};
            if(!this.nombreArchivo) {return toastr.error("Debes escribir un nombre para tu archivo");};            
            let post_data = {
                ARCHIVO: this.archivo, 
                NOMBRE_DOCUMENTO: this.nombreArchivo, 
                COMENTARIOS:this.notaArchivo
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/website/recurso/', post_data
            ).then(function(response) {
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Archivos cargados correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.reload();
                    });                    
                } else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
                  
    },

});