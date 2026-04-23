axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        // ubicacion : 1,
        background: {},    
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
        id:null
    },
    mounted:async function(){
        let th = this;
        console.log(id);
        this.id=id;        

        this.obtener_background();        

        this.dropzone_archivo = new Dropzone('#kt_dropzone_2', {
            url: GLOBAL_APISERVER + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            addRemoveLinks: true,
            headers: {
                'token': GLOBAL_TOKEN
                  },
         acceptedFiles: "application/pdf",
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
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;  
                this.id_back = this.background.ID_BACK;
                
            }).catch(error => {
                 console.log(error);
            });
        },  
        insertar_archivo: async function (){
            let th = this;
            if(!this.archivo) {return Swal.fire({title: "Error",text: "No se ha seleccionado ningún archivo",icon: "error",comfirmButtonText: "Ok"});};
            if(!this.nombreArchivo) {return Swal.fire({title: "Error",text: "Escribe un nombre para el archivo",icon: "error",comfirmButtonText: "Ok"});};            
            let post_data = {
                ID_BACKGROUND_CHECK: this.id,
                NOMBRE_DOCUMENTO: this.nombreArchivo,
                COMENTARIOS: this.notaArchivo,
                ARCHIVO: this.archivo
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_archivo_background/', post_data
            ).then(function(response) {
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Archivos adjuntados correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.href = "./?view=pearo-archivos-background&menu=pearo-archivos-background&id="+this.id;   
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