axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue ({
	el: "#vue-content",
	data: {
        ubicacion : $("#dropdownSucursal").attr("ubicacion"),
		dropdown_carga_opciones: 1,
        opcion_actualizar_existencias: false,
        dropzone_productos_excel: "",
        file_excel_name: "",
        file_excel_load: false,
        button_quitar_archivo: "",
        metodo_existencias: "",
        textarea_errores_carga_prod: "",
        op_editorial: '',
        op_proveedor: '',
        id_instancia,
        editoriales: "",
        proveedores: "",
	},
	mounted: function(){

        this.init();
		// DROPZONE EXCEL FILE
		let th = this;
        this.dropzone_productos_excel = new Dropzone('#dropzone_productos_excel',{
            url: GLOBAL_APISERVER + '/private/inventario/upload/bulk/productos/', // Set the url for your upload script location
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
                    th.carga_productos();
                }else{
                    th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_productos_excel.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.textarea_errores_carga_prod = $("#textarea_errores_carga_prod");

        $('#op_proveedor').select2({
            placeholder: "Selecciona un provedor",
            language: {
             "noResults": function(){
                 return "Sin resultados";
             }
            }
        });

        $('#op_proveedor').on("change", function (e) {
            th.op_proveedor = $(this).val();
        });

        $('#op_editorial').select2({
        placeholder: "Selecciona una editorial",
        language: {
             "noResults": function(){
                 return "Sin resultados";
             }
         }
        });

        $('#op_editorial').on("change", function (e) {
            th.op_editorial = $(this).val();
        });


        if(this.id_instancia == '15') {
            this.obtener_editoriales();
            this.obtener_proveedores();
        }
	},
	methods: {

        init: function () {
            if (KTUtil.isRTL()) {
                arrows = {
                    leftArrow: '<i class="la la-angle-right"></i>',
                    rightArrow: '<i class="la la-angle-left"></i>',
                };
            } else {
                arrows = {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>',
                };
            }
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/ubicaciones_user/')
                .then((response) => {
                    if (typeof response.data.data === 'undefined') {
                        if (typeof this.ubicacion != 'undefined') {
                            location.replace(
                                './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=0'
                            );
                        }
                        Swal.fire(
                            '¡Atención!',
                            'Contacta a tu administrador para asignarte sucursales',
                            'warning'
                        );
                    } else {
                        if (!this.ubicacion) {
                            if (response.data.data.length > 1) {
                                $('#modal-permisos-a-ubicacion').modal('show');
                            } else {
                                location.replace(
                                    './?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=' +
                                        response.data.data[0]['ID']
                                );
                            }
                        }
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },


        obtener_editoriales: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/editoriales/')
                .then(response => {
                    this.editoriales = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_proveedores: function() {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/proveedores/')
                .then(response => {
                    this.proveedores = response.data.data;
                }).catch(error => {
                    console.log(error);
                });
        },
		subir_archivo_excel: async function(opciones) {
            //Validar que metodo de carga este seleccionado
            if(this.metodo_existencias === "" ) return toastr.error("No has seleccionado un método");
            if(!this.file_excel_load) return toastr.error("No has seleccionado un archivo");
            this.dropdown_carga_opciones = opciones;
            this.validar_carga_sweetalert();
        },
        carga_productos:function() {

            let th = this;
            let post_data = {
                METODO_EXISTENCIAS: this.metodo_existencias,
                ACUALIZALIZAR_SOLO_EXISTENCIAS: this.opcion_actualizar_existencias,
                FILE: this.file_excel_name,
                UBICACION: this.ubicacion
            }

            ruta = ""; 
            let default_rut = '/private/inventario/bulk/productos/'; 
            let rut_pro_edi = `/private/inventario/bulk/productos/?proveedor=${this.op_proveedor}&editorial=${this.op_editorial}`; 

            (!this.id_instancia==15) ? ruta = default_rut : ruta = rut_pro_edi; 
            console.log(ruta);

            axios.post(GLOBAL_APISERVER + ruta, post_data
            ).then(function(response) {
                if (response.data.response === "success") {
                    KTApp.unblockPage();
                    Swal.fire({
                        title: "¡Excelente!",
                        html: `<p>${response.data.message}.<br>Registros Insertados: ${response.data.insertados}.<br>Registros Actualizados: ${response.data.actualizados}.<br>SKU generados automáticamente: ${response.data.autoskus}</p>`,
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (th.dropdown_carga_opciones === 2) {
                                location.href = "./?view=inventario-productos&menu=inventario-productos";
                            }        
                        } else {
                            if(th.dropdown_carga_opciones === 2) {
                                location.href = "./?view=inventario-productos&menu=inventario-productos";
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
            this.metodo_existencias = "";            
            this.file_excel_name = "";
            this.opcion_actualizar_existencias =  false;
            $('#op_proveedor').val(null).trigger('change');
            $('#op_editorial').val(null).trigger('change');
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_productos_excel.removeAllFiles(true);
            this.file_excel_load = false;
        },
        validar_carga_sweetalert: function() {
            let th = this;
            let title = "";
            let text = "¿Estás seguro que deseas continuar?";
            if(this.metodo_existencias === 'remplazo') {
                title = "Las existencias de tu archivo de Excel sobreescribirán las existencias que tienes actualmente.";
                    
            }else if(this.metodo_existencias === 'suma') {
                title = "Las existencias de tu archivo de Excel se sumarán a las existencias que tienes actualmente.";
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
                        th.dropzone_productos_excel.enqueueFiles(th.dropzone_productos_excel.getFilesWithStatus(Dropzone.ADDED));    
                    }
                });
        }
	}
});
