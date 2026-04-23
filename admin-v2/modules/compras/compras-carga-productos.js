axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue ({
	el: "#vue-content",
	data: {
		dropdown_carga_opciones: 1,
        dropzone_productos_excel: "",
        file_excel_name: "",
        file_excel_load: false,
        button_quitar_archivo: "",
        orden: {},
        productos_a_inventario: true,
        ubicacion:  $("#dropdownSucursal").attr("ubicacion"),
        textarea_errores_carga_prod: "",
	},
	mounted: async function() {
		// DROPZONE EXCEL FILE
		let th = this;
        this.dropzone_productos_excel = new Dropzone('#dropzone_productos_excel',{
            url: GLOBAL_APISERVER + '/private/compras/upload/bulk/productos/en/orden-compra/', // Set the url for your upload script location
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
                    th.carga_productos_a_orden();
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
        if(id_orden) {
            this.orden.ID = id_orden;
        }
        await this.obtener_orden_compra();
	},
	methods: {
        obtener_orden_compra: async function () {
            try {
              let params = {
                orden: this.orden.ID
              }
              let resOrdenCompra = await axios.get(`${GLOBAL_APISERVER}/private/compras/orden/`, { params });
              let { data: orden = {} } = resOrdenCompra.data
              this.orden = orden;
            } catch (error) {
              console.log(error);
            }  
          },
		subir_archivo_excel: async function(opciones) {
            //Validar que metodo de carga este seleccionado
            if(!this.file_excel_load) return toastr.error("No has seleccionado un archivo");
            if(!this.ubicacion) return toastr.error("No has seleccionado una ubicaión");
            this.dropdown_carga_opciones = opciones;
            this.validar_carga_sweetalert();
        },
        carga_productos_a_orden: async function() {
            try {
                KTApp.unblockPage();
                let th = this;
                let post_data = {
                    PARA_INVENTARIO: this.productos_a_inventario,
                    ID_ORDEN: this.orden.ID,
                    ID_UBICACION: this.ubicacion,
                    FILE: this.file_excel_name
                }
                let response = await axios.post(GLOBAL_APISERVER + '/private/compras/bulk/productos/en/orden-compra/', post_data);
                if (response.data.response === "success") {
                    let result = await Swal.fire({
                        title: "¡Excelente!",
                        html: `<p>${response.data.message}.<br>Registros Insertados: ${response.data.insertados}.<br>Registros Actualizados: ${response.data.actualizados}</p>`,
                        icon: "success",
                        confirmButtonText: "Ok",
                    });
                    if (this.dropdown_carga_opciones === 2) {
                        location.href = `./?view=compras-orden&menu=compras-orden&id_orden=${this.orden.ID}`;
                    }
                    th.resetear_carga_productos_a_orden();
                }
                else {
                    toastr.error("Ocurrieron errores al procesar los datos del archivo");    
                    // Errores en varias Líneas
                    if(response.data.count) {
                        let messages_object = response.data.message;
                        let template = `El proceso se detuvo, se encontraron (${response.data.count}) errores en: \n`;
                        let aux = false;
                        for(const message in messages_object) {
                            template += `Linea: ${messages_object[message].linea}, ${ messages_object[message].message ? messages_object[message].message : '' } \n`;
                            if(messages_object[message].message) aux = true;
                        }
                        if(!aux) template += "Verifica que los campos cumplan con el formato";
                        this.textarea_errores_carga_prod.val(template);
                    }
                    // Error de columnas
                    else {
                        this.textarea_errores_carga_prod.val(response.data.message);
                    }
                    this.elimiar_archivo();
                    KTApp.unblockPage();
                }
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        resetear_carga_productos_a_orden:function(){
            this.elimiar_archivo();
            this.textarea_errores_carga_prod.val("");
            this.file_excel_name = "";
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
            title = this.productos_a_inventario 
                    ? "Los productos serán actualizados/insertados en el inventario"
                    : "Los productos no serán actualizados/insertados en el inventario";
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