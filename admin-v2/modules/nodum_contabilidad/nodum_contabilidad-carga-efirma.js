axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

async function subir_archivos()
{
    let dropzone_cer = Dropzone.forElement("#dropzone-archivo-cer");
    let dropzone_key = Dropzone.forElement("#dropzone-archivo-key");
    let cer_files_present = dropzone_cer.getQueuedFiles().length > 0;
    let key_files_present = dropzone_key.getQueuedFiles().length > 0;

    // Verificar que el campo de contraseña no esté vacío
    if (appContent.password.trim() === '') 
    {
        toastr.error("Por favor, ingrese la contraseña.");
        return;
    }

    if (cer_files_present && key_files_present) 
    {
        bloquear_elemento('body', '#000000', 0.2, null, "Subiendo y registrando archivos, espere un momento por favor...");
            await Promise.all([
                new Promise((resolve, reject) => {
                    dropzone_cer.on("success", function (file, response) {
                        appContent.nombre_archivo_cer = response.nombre_archivo;
                        resolve(response.nombre_archivo);
                    });
            
                    dropzone_cer.on("error", function (file, errorMessage) {
                        reject(new Error(response.message));
                    });
            
                    dropzone_cer.processQueue();
                }),
                new Promise((resolve, reject) => {
                    dropzone_key.on("success", function (file, response) {
                        appContent.nombre_archivo_key = response.nombre_archivo;
                        resolve(response.nombre_archivo);
                    });
            
                    dropzone_key.on("error", function (file, errorMessage) {
                        reject(new Error(response.message));
                    });
            
                    dropzone_key.processQueue();
                })
            ]);
            await appContent.actualizar_datos_csd();
            dropzone_cer.removeAllFiles();
            dropzone_key.removeAllFiles();
        desbloquear_elemento('body');

    } 
    else 
    {
        if (!cer_files_present) 
        {
            toastr.error("No hay archivos .cer para subir.");
        }
        if (!key_files_present) 
        {
            toastr.error("No hay archivos .key para subir.");
        }
    }
}

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        password: ''
    },
    mounted: function () {
    },
    methods: {
        subir_archivos: subir_archivos,
    }
});


var appContent = new Vue({
    el: '#vue-content',
    data: {
        password: '',
        nombre_archivo_cer: null,
        nombre_archivo_key: null
    },
    mounted: function ()
    {
        let th = this;
        let dropzone_cer_configuracion = {
            url: GLOBAL_APISERVER + "/private/nodum-facturacion/upload_archivos_nodum_cer_key/?tipo=cer",
            paramName: "myFile",
            autoProcessQueue: false,
            acceptedFiles: ".cer",
            maxFiles: 1,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            maxfilesexceeded: function (file) {
                this.removeFile(file);
                return toastr.error("Ya no se pueden agregar más archivos .cer.");
            },
            success: function (file, response) {
                //th.nombre_archivo_cer = response.data.nombre_archivo;
            },
            addedfile: function (file) {
                Dropzone.prototype.defaultOptions.addedfile.call(this, file);
                if (!file.name.endsWith('.cer')) 
                {
                    this.removeFile(file);
                    return toastr.error("Tipo de archivo incorrecto");
                }
            }
        };
    
        let dropzone_key_configuracion = {
            url: GLOBAL_APISERVER + "/private/nodum-facturacion/upload_archivos_nodum_cer_key/?tipo=key",
            paramName: "myFile",
            autoProcessQueue: false,
            acceptedFiles: ".key",
            maxFiles: 1,
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            maxfilesexceeded: function (file) {
                this.removeFile(file);
                return toastr.error("Ya no se pueden agregar más archivos .key.");
            },
            success: function (file, response){
                //th.nombre_archivo_cer = response.data.nombre_archivo;
            },
            addedfile: function (file) {
                Dropzone.prototype.defaultOptions.addedfile.call(this, file);
                if (!file.name.endsWith('.key')) 
                {
                    this.removeFile(file);
                    return toastr.error("Tipo de archivo incorrecto");
                }
            }
        };
    
        let dropzone_element_cer = document.getElementById("dropzone-archivo-cer");
        if (dropzone_element_cer) 
        {
            let dropzone_cer = new Dropzone(dropzone_element_cer, dropzone_cer_configuracion);
        }
    
        let dropzone_element_key = document.getElementById("dropzone-archivo-key");
        if (dropzone_element_key) 
        {
            let dropzone_key = new Dropzone(dropzone_element_key, dropzone_key_configuracion);
        }
    },
    methods: {
        limpiar_dropzone: function(_archivo){
            if (_archivo == "cer") 
            {
                let dropzone_cer = Dropzone.forElement("#dropzone-archivo-cer");
                if (dropzone_cer) 
                {
                    dropzone_cer.removeAllFiles();
                }
            }
            else if(_archivo == "key")
            {
                let dropzone_key = Dropzone.forElement("#dropzone-archivo-key");
                if (dropzone_key) 
                {
                    dropzone_key.removeAllFiles();
                }
            }
            else
                toastr.error("Error de operación");
        },
        actualizar_datos_csd: async function()
        {
            if(!this.nombre_archivo_cer || !this.nombre_archivo_key)
                return toastr.error("error");
            let data = {
                CONTRASENIA: this.password,
                ARCHIVO_CER: this.nombre_archivo_cer,
                ARCHIVO_KEY: this.nombre_archivo_key,
            };
            let response = await axios.post(GLOBAL_APISERVER + '/private/nodum-facturacion/actualizar_datos_nodum_csd/', data);
            global_crear_swalfire_redireccion_general(response.data.title, response.data.message, response.data.response, "OK", "./?view=nodum_contabilidad-carga-efirma");
        },
        subir_archivos: subir_archivos  
    }
});

document.addEventListener("DOMContentLoaded", function () {
    
}
);