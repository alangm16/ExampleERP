axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",  
        fotoD: '20220927144938f8225918e3c933f29cf16cbc19d156e9.png',
        foto1: '',
        foto2: '',
        foto3: '',
        foto4: '',
        foto5: '',
        foto6: '',
        foto7: '',
        id: null,     
        idEmpleado: null,
        cambioFoto: false,
        updateFoto1: false,
        updateFoto2: false,
        updateFoto3: false,
        updateFoto4: false,
        updateFoto5: false,
        updateFoto6: false,
        updateFoto7: false,
        selectedFotos: [],           
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;         
        this.obtener_background();                
        this.initSelectores();
        this.cambiarNombreTitulo();        
    },
    methods: {                
        obtener_background: async function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;   
                this.idEmpleado = this.background.ID_EMPLEADO;
                this.obtener_fotos();
            }).catch(error => {
                 console.log(error);
            });
        },  
        initSelectores: function(){
            let th = this;   
            this.dropzone_archivo1 = new Dropzone('#kt_dropzone_1', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.cambioFoto = true;
                        th.updateFoto1 = true;
                        th.foto1 = response.filename;  
                        
                        //console.log(th.cambioFoto);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo2 = new Dropzone('#kt_dropzone_2', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto2 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto2 = true;
                        console.log(th.foto2);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo3 = new Dropzone('#kt_dropzone_3', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto3 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto3 = true;
                        console.log(th.foto3);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo4 = new Dropzone('#kt_dropzone_4', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto4 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto4 = true;
                        console.log(th.foto4);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo5 = new Dropzone('#kt_dropzone_5', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto5 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto5 = true;
                        console.log(th.foto5);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo6 = new Dropzone('#kt_dropzone_6', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto6 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto6 = true;
                        console.log(th.foto6);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
            this.dropzone_archivo7 = new Dropzone('#kt_dropzone_7', {
                url: GLOBAL_APISERVER + '/public/repository/upload/', 
                paramName: "myFile", 
                maxFiles: 1,
                addRemoveLinks: true,
                headers: {
                    'token': GLOBAL_TOKEN
                      },
                acceptedFiles: "image/*",
                success: function(file, response) {
                    if (response.response === "ok") {
                        th.foto7 = response.filename;  
                        th.cambioFoto = true;
                        th.updateFoto7 = true;
                        console.log(th.foto7);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        },
        obtener_fotos: async function(){
            let th = this;
            this.foto1 = this.fotoD;
            this.foto2 = this.fotoD;
            this.foto3 = this.fotoD;
            this.foto4 = this.fotoD;
            this.foto5 = this.fotoD;
            this.foto6 = this.fotoD;
            this.foto7 = this.fotoD;            
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_fotos/?id=' + this.id+'&idEmp='+this.idEmpleado )
                .then(response => {    
                    let fotos = response.data.data;                                                        
                    fotos.forEach(function(foto){                        
                        if (foto.TITULO == "Foto del rostro") {
                            th.foto1 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Foto casa exterior") {
                            th.foto2 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Foto casa interior 1") {
                            th.foto3 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Foto casa interior 2") {
                            th.foto4 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Google Maps") {
                            th.foto5 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Foto colonia 1") {
                            th.foto6 = foto.ARCHIVO;
                        } else if (foto.TITULO == "Foto colonia 2") {
                            th.foto7 = foto.ARCHIVO;
                        }
                    });
                    
                })
                .catch(function (error) {                    
                    console.log(error);
                })
        },
        guardarFotos: function(){
            let th = this;            
            if(this.foto1 != this.fotoD && this.updateFoto1 == true){
                let obj = {'Titulo': "Foto del rostro", 'Archivo': this.foto1, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};
                this.selectedFotos.push(obj);
            }             
            if(this.foto2 != this.fotoD && this.updateFoto2 == true){
                let obj = {'Titulo': "Foto casa exterior", 'Archivo': this.foto2, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            if(this.foto3 != this.fotoD && this.updateFoto3 == true){
                let obj = {'Titulo': "Foto casa interior 1", 'Archivo': this.foto3, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            if(this.foto4 != this.fotoD && this.updateFoto4 == true){
                let obj = {'Titulo': "Foto casa interior 2", 'Archivo': this.foto4, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            if(this.foto5 != this.fotoD && this.updateFoto5 == true){
                let obj = {'Titulo': "Google Maps", 'Archivo': this.foto5, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            if(this.foto6 != this.fotoD && this.updateFoto6 == true){
                let obj = {'Titulo': "Foto colonia 1", 'Archivo': this.foto6, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            if(this.foto7 != this.fotoD && this.updateFoto7 == true){
                let obj = {'Titulo': "Foto colonia 2", 'Archivo': this.foto7, 'ID_BACK': this.background.ID_BACK, 'ID_EMP': this.background.ID_EMPLEADO};                
                this.selectedFotos.push(obj);
            }
            let post_data = {
                fotos: this.selectedFotos
            }     
            //console.log(post_data)                   ;
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_fotos_background/?pics=',post_data
            ).then(function(response) {
                //console.log(response);
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Fotos agregadas correctamente",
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
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }                                    
    }
});