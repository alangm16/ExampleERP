axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        // ubicacion : 1,
        background: {},            
        notaArchivo: null,        
        id:null
    },
    mounted:async function(){
        let th = this;
        console.log(id);
        this.id=id;        

        this.obtener_background();        
    },
    methods: {
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;                                  
            }).catch(error => {
                 console.log(error);
            });
        },  
        insertar_nota: async function (){
            let th = this;            
            if(!this.notaArchivo) {return Swal.fire({title: "Error",text: "Escribe una nota para el Background Check",icon: "error",comfirmButtonText: "Ok"});};            
            let post_data = {
                ID_BACKGROUND_CHECK: this.id,
                NOTA: this.notaArchivo                
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_nota_background/', post_data
            ).then(function(response) {
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Nota creada correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.href = "./?view=pearo-notas-background&menu=pearo-notas-background&id="+this.id;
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