axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue ({
	el: "#vue-content",
	data: {
        dropzone_empleados_excel: "",
        file_excel_name: "",
        file_excel_load: false,
        button_quitar_archivo: "",
        textarea_errores_carga_empleados: "",
        empresa: {selected: ''},
        empresas: []
	},
	mounted: function(){
        this.mostrar_empresas();
		// DROPZONE EXCEL FILE
		let th = this;
        this.dropzone_empleados_excel = new Dropzone('#dropzone_empleados_excel',{
            url: GLOBAL_APISERVER + '/private/pearo/upload/bulk/empleados/', // Set the url for your upload script location
            //url: GLOBAL_APISERVER + '/private/inventario/upload/bulk/productos/'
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
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                    th.file_excel_name = response.filename;
                    th.carga_empleados();
                }else{
                    th.textarea_errores_carga_empleados.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_empleados_excel.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.textarea_errores_carga_empleados = $("#textarea_errores_carga_empleados");
        this.cambiarNombreTitulo();
	},
	methods: {
		subir_archivo_excel: async function(opciones) {
            //Validar que una empresa esté seleccionada
            if(!this.empresa.selected) return toastr.error("Selecciona una empresa");
            if(!this.file_excel_load) return toastr.error("No has seleccionado un archivo");
            this.dropdown_carga_opciones = opciones;
            this.validar_carga_sweetalert();
        },
        carga_empleados:function() {
            let th = this;
            let post_data = {
                EMPRESA: this.empresa.selected,
                FILE: this.file_excel_name,
            }
            axios.post(GLOBAL_APISERVER + '/private/pearo/bulk/empleados/', post_data
            ).then(function(response) {
                if (response.data.response === "success") {
                    KTApp.unblockPage();
                    Swal.fire({
                        title: "¡Bien!",
                        html: `<p>${response.data.message}.<br>Empleados Insertados: ${response.data.insertados}.`,
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        if (th.dropdown_carga_opciones === 1) {
                            //location.href = "./?view=pearo-carga-empleados&menu=pearo-carga-empleados";
                        } else if (th.dropdown_carga_opciones === 2) {
                            location.href = "./?view=pearo-empleados&menu=pearo-empleados";
                        }    
                    });
                    let template = "";
                    if (response.data.info_faltante !== 0 && response.data.repetidos !== 0){
                        template += `Empleados con correo existente no se insertaron y no se modificaron.\nExistieron ${response.data.repetidos} correos repetidos: \n${response.data.correos}\n \n`;
                        template += `Se requiere colocar un nombre y un correo para el empleado.\nSe ignoraron ${response.data.info_faltante} línea(s).`;
                    } else  if (response.data.repetidos !== 0){
                        template += `Empleados con correo existente no se insertaron y no se modificaron.\n
                        Existieron ${response.data.repetidos} correos repetidos: \n${response.data.correos}`;
                    } else {//info_faltante !== 0
                        template += `Se requiere colocar un nombre y un correo para el empleado.\n
                        Se ignoraron ${response.data.info_faltante} línea(s).`;
                    }
                    th.textarea_errores_carga_empleados.val(template);
                    th.resetear_carga_empleados();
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
                        th.textarea_errores_carga_empleados.val(template);
                    }
                    // Error de columnas
                    else {
                        th.textarea_errores_carga_empleados.val(response.data.message);
                    }
                    th.elimiar_archivo();
                    KTApp.unblockPage();
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        resetear_carga_empleados:function(){
            this.elimiar_archivo();
            //this.textarea_errores_carga_empleados.val("");        
            this.file_excel_name = "";
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_empleados_excel.removeAllFiles(true);
            this.file_excel_load = false;
        },
        validar_carga_sweetalert: function() {
            let th = this;
            Swal.fire({
                    title: "A continuación se darán de alta los empleados",
                    text: "¿Estás seguro que deseas continuar?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Si, continuar",
                    confirmButtonColor: "2B78C0",
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.dropzone_empleados_excel.enqueueFiles(th.dropzone_empleados_excel.getFilesWithStatus(Dropzone.ADDED));    
                    }
                });
        },
        mostrar_empresas: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/pearo/empresas/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.empresas = response.data.data;
                    this.$nextTick(() => {
                        $('#select_empresa').select2({
                            placeholder: "Elige una empresa"
                        });
                        $('#select_empresa').on("change", function (e) { 
                            th.empresa.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
	}
});