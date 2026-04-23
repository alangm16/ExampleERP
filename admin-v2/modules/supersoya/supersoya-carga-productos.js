axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        dropdown_carga_opciones: 1,
        dropzone_productos_excel: "",
        file_excel_name: "",
        file_excel_load: false,
        button_quitar_archivo: "",
        textarea_errores_carga_prod: "",
        vistas: []
    },
    mounted: function(){
        let th = this;
        // DROPZONE EXCEL FILE
        this.dropzone_productos_excel = new Dropzone('#dropzone_productos_excel',{
            url: GLOBAL_APISERVER + '/private/supersoya/upload/bulk/productos/', // Set the url for your upload script location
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
                    console.log(response.filename);
                    th.carga_productos();
                }else{
                    th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        this.busca_proveedores();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Elige un proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                if(!$(this).val()) {
                    th.productos = [];
                    th.tiendas = [];
                    th.flag_busqueda = false;
                }
            });
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_productos_excel.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.textarea_errores_carga_prod = $("#textarea_errores_carga_prod");
        this.cambiarNombreTitulo();
    },
    methods: {
        busca_proveedores: async function() {
            let th = this;
            await axios.get(GLOBAL_APISERVER + '/private/supersoya/proveedores/')
                .then(response => {
                    let proveedores = response.data.data;
                    th.proveedores = proveedores;
                    $('#kt_select2_1').select2({
                        placeholder: "Select a state"
                    });
                })
                .catch(function (error) {
                    console.log(error);
                    console.log("a");
                    console.log(response);
                })
        },
        subir_archivo_excel: async function(opciones) {
            //Validar que metodo de carga este seleccionado
            if(!this.file_excel_load) return toastr.error("No has seleccionado un archivo");
            if(this.select_proveedor == null) return toastr.error("No has seleccionado un proveedor");
            this.dropdown_carga_opciones = opciones;
            this.validar_carga_sweetalert();
        },
        carga_productos:function() {
            let th = this;
            let post_data = {
                FILE: this.file_excel_name,
                PROVEEDOR: this.select_proveedor,
            }
            axios.post(GLOBAL_APISERVER + '/private/supersoya/bulk_productos/', post_data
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
            this.file_excel_name = "";
        },
        elimiar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_productos_excel.removeAllFiles(true);
            this.file_excel_load = false;
        },
        validar_carga_sweetalert: function() {
            let th = this;
            let title = "Los productos que no estén registrados se agregarán y los que ya existan se actualizarán";
            let text = "¿Estás seguro que deseas continuar?";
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
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});