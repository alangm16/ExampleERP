axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue ({
	el: "#vue-content",
	data: {
		dropdown_carga_opciones: 1,
        dropzone_wtgs_excel: "",
        file_excel_name: "",
        file_excel_load: false,
        button_quitar_archivo: "",
        textarea_errores_carga_prod: "",
        metodo_existencias: false,
	},
	mounted: function(){
		// DROPZONE EXCEL FILE
		let th = this;
        this.dropzone_wtgs_excel = new Dropzone('#dropzone_wtgs_excel',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload/bulk/aerogeneradores/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            success : function(file, response) { 
                console.log(response);
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                    th.file_excel_name = response.filename;
                    th.carga_productos();
                }else{
                    th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_wtgs_excel.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.textarea_errores_carga_prod = $("#textarea_errores_carga_prod");
	},
	methods: {
		subir_archivo_excel: async function(opciones) {
            //Validar que metodo de carga este seleccionado
            if(!this.file_excel_load) return toastr.error("No has seleccionado un archivo");
            this.dropdown_carga_opciones = opciones;
            this.validar_carga_sweetalert();
        },
        carga_productos:function() {
            let th = this;
            let post_data = {
                FILE: this.file_excel_name,
                METODO_EXISTENCIAS: this.metodo_existencias,
            }
            axios.post(GLOBAL_APISERVER + '/private/vindgroup/bulk/aerogeneradores/', post_data
            ).then(function(response) {
                console.log(response);
                if (response.data.response === "success") {
                    KTApp.unblockPage();
                    Swal.fire({
                        title: "¡Excelente!",
                        html: `<p>${response.data.message}.<br>Registros Insertados: ${response.data.insertados}.<br>Registros Actualizados: ${response.data.actualizados}</p>`,
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (th.dropdown_carga_opciones === 2) {
                                location.href = "./?view=vindgroup-wtg&menu=vindgroup-wtg";
                            }        
                        } else {
                            if(th.dropdown_carga_opciones === 2) {
                                location.href = "./?view=vindgroup-wtg&menu=vindgroup-wtg";
                            }
                        }
                    });
                    th.resetear_carga_productos();
                }
                else {
                    // Errores en varias Líneas
                    if(response.data.count) {
                        toastr.error("Ocurrieron errores al procesar los datos del archivo");
                        let messages_object = response.data.message;
                        let template = `El proceso se detuvo, se encontraron (${response.data.count}) errores en: \n`;
                        for(const message in messages_object){
                            template += `Linea: ${messages_object[message].linea} \n`;
                        }
                        template += "Verifica que los campos cumplan con el formato";
                        th.textarea_errores_carga_prod.val(template);
                    }
                    // Error de columnas
                    else {
                        th.textarea_errores_carga_prod.val(response.data.message);
                    }
                    th.elimiar_archivo();
                    KTApp.unblockPage();
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        resetear_carga_productos:function(){
            this.elimiar_archivo();
            this.textarea_errores_carga_prod.val("");
            this.metodo_existencias = false;            
            this.file_excel_name = "";
            this.opcion_actualizar_existencias =  false;
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_wtgs_excel.removeAllFiles(true);
            this.file_excel_load = false;
        },
        validar_carga_sweetalert: function() {
            let th = this;
            let title = "";
            let text = "¿Estás seguro que deseas continuar?";
            if(this.metodo_existencias ) {
                title = "Los wtgs se actualizarán con los datos del archivo";      
            }else{
                title = "Los wtgs se insertarán con los datos del archivo";
            }
            Swal.fire({
                    title: title,
                    text: text,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Si, continuar",
                    confirmButtonColor: "2B78C0",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.dropzone_wtgs_excel.enqueueFiles(th.dropzone_wtgs_excel.getFilesWithStatus(Dropzone.ADDED));    
                    }
                });
        }
	}
});