axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#subir-archivos',
    data: {        
        dropzone_ine: "",
        archivo: "INE",
        dropzone_pasaporte: "",
        dropzone_constancia_fiscal: "",
        inversionista: {},
        archivo_ine: "",
        archivo_pasaporte: "",
        archivo_constancia_fiscal: ""
    },
    mounted: function() {
        let th = this;
        if(id) {
            this.inversionista.ID = id;
        }
        Dropzone.autoDiscover = false;
        this.dropzone_ine = new Dropzone('#kt_dropzone_ine', {
            url: global_apiserver + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            autoProcessQueue: false,
            addRemoveLinks: true,
            headers: {
                'token': global_token
                  },
            acceptedFiles: "application/pdf",
            init: function() {
                var submitButton = document.querySelector("#subir_ine")
                myDropzone = this;
                submitButton.addEventListener("click", function() {
                    myDropzone.processQueue();
                });
            },
            success: function(file, response) {
                if (response.response === "ok") {
                    let archivo = response.filename;
                    th.archivo_ine = archivo;
                } else {
                    Swal.fire("Error!",response.message, "warning");
                }
            }
        });
        this.dropzone_pasaporte = new Dropzone('#kt_dropzone_pasaporte', {
            url: global_apiserver + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            autoProcessQueue: false,
            addRemoveLinks: true,
            headers: {
                'token': global_token
                  },
            acceptedFiles: "application/pdf",
            init: function() {
                var subButton = document.querySelector("#subir_pasaporte")
                myDrop = this;
                subButton.addEventListener("click", function() {
                    myDrop.processQueue(); 
                });
            },
            success: function(file, response) {
                if (response.response === "ok") {
                    let archivo = response.filename;
                    th.archivo_pasaporte = archivo;
                } else {
                    Swal.fire("Error!",response.message, "warning");
                }
            }
        });

        this.dropzone_constancia_fiscal = new Dropzone('#kt_dropzone_constancia_fiscal', {
            url: global_apiserver + '/public/repository/upload/', 
            paramName: "myFile", 
            maxFiles: 1,
            autoProcessQueue: false,
            addRemoveLinks: true,
            headers: {
                'token': global_token
                  },
            acceptedFiles: "application/pdf",
            init: function() {
                var submitButton = document.querySelector("#subir_constancia_fiscal")
                myDropz = this;
                submitButton.addEventListener("click", function() {
                    let numArchivos = th.dropzone_constancia_fiscal.files.length;
                    if(numArchivos != 1)
                        return Swal.fire({
                            icon: 'error',
                            title: numArchivos>1?"No puedes agregar más de 1 archivo":"Agrega al menos un archivo para subir",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    else
                        if(th.dropzone_constancia_fiscal.files[0].type != "application/pdf")
                            return Swal.fire({
                                icon: 'error',
                                title: "Tipo de archivo no compatible, solo PDF",
                                showConfirmButton: false,
                                timer: 2500
                            });
                        else
                            myDropz.processQueue(); 
                });
            },
            success: function(file, response) {
                if (response.response === "ok") {
                    let archivo = response.filename;
                    th.archivo_constancia_fiscal = archivo;
                } else {
                   Swal.fire("¡Error!",response.message, "warning");
                }
            },
        });
    },
    methods: {
        guardar_datos: function() {
            if(!this.archivo_constancia_fiscal) 
                return Swal.fire("¡Error!","Agregue el archivo de su Constancia de Situación Fiscal", "warning");
            else
            {
                var put_data_constancia = {
                    ID: this.inversionista.ID,
                    ARCHIVO_SITUACION_FISCAL : this.archivo_constancia_fiscal,
                    RFC: this.inversionista.RFC,
                    CURP: this.inversionista.CURP,
                    ACTUALIZAR: "archivos",
                    ARCHIVO: "CONSTANCIA"
                }
            }
            
            let put_data = "";
            if(this.archivo == "INE"){
                if(!this.archivo_ine) return Swal.fire("Error!","Agregue el archivo de su INE", "warning");
                if(!this.inversionista.RFC) return Swal.fire("Error!","Escribe el RFC", "warning");
                if(!this.inversionista.CURP) return Swal.fire("Error!","Escribe el CURP", "warning");
                    put_data = {
                        ID: this.inversionista.ID,
                        ARCHIVO_INE : this.archivo_ine,
                        RFC: this.inversionista.RFC,
                        CURP: this.inversionista.CURP,
                        ACTUALIZAR: "archivos",
                        ARCHIVO: this.archivo 
                    } 
            }else if(this.archivo == "PASAPORTE"){
                if(!this.inversionista.PASAPORTE) return Swal.fire("Error!","Escribe el número de pasaporte", "warning");
                if(!this.archivo_pasaporte) return Swal.fire("Error!","Agregue el archivo de su pasaporte", "warning");
                if(!this.inversionista.RFC) return Swal.fire("Error!","Escribe el RFC", "warning");
                if(!this.inversionista.CURP) return Swal.fire("Error!","Escribe el CURP", "warning");
                    put_data = {
                        ID: this.inversionista.ID,
                        PASAPORTE: this.inversionista.PASAPORTE,
                        ARCHIVO_PASAPORTE: this.archivo_pasaporte,
                        RFC: this.inversionista.RFC,
                        CURP: this.inversionista.CURP,
                        ACTUALIZAR: "archivos",
                        ARCHIVO: this.archivo  
                    } 
            }
            
            axios
            .put( global_apiserver + "/public/crowfounding/actualizar/datos/inversionista/",put_data_constancia)
            .then(response => {
                console.log(response);
                if(response.data.response == "error"){
                    Swal.fire('¡Error al guardar constancia fiscal!', response.data.message, 'warning');
                }      
                else if(response.data.response == "success"){                 
                    axios.put( global_apiserver + "/public/crowfounding/actualizar/datos/inversionista/",put_data)
                    .then(response => {
                        console.log(response);
                        if(response.data.response == "error"){
                            Swal.fire('Error', response.data.message, 'warning');
                        }      
                        else if(response.data.response == "success"){                 
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Datos guardados correctamente",
                                icon: "success",
                                timer: 3000,
                                buttons: false,
                                showConfirmButton: false
                            }).then(() => {
                                    window.location = "./formulario?id="+response.data.data; 
                            });                  
                        }
                    }).catch(error => {
                        console.log(error);
                    });                 
                }
            }).catch(error => {
                console.log(error);
            });
            
        },
    },
});