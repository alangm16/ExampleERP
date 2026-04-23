axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        importar_disabled: true,
        select_proveedor: '',
        importar_por: 'clave_proveedor',
        odc: '',
        cantidad: 'empaque',
        mostrar: 'todos',
        proveedores: [],
        factura_detallada: [],
    },
    mounted: async function() {
        let th = this;
        this.$nextTick(() => {
            $('#select-proveedores').select2({
                placeholder: 'Elige un proveedor',
                allowClear: true
            });
            $('#select-proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
            });
        });
        await this.obtenerProveedores();
    },
    methods: {
        cargarArchivo: function() {
            const inputFile = document.getElementById('archivo_txt');
            inputFile.click();
        },
        cambioArchivo: async function() {
            /* const inputFile = document.getElementById('archivo_txt');
            const nombreArchivo = inputFile.files[0].name;
            console.log(nombreArchivo); */
            let th = this;

            const archivoSeleccionado = document.getElementById('archivo_txt').files[0];
            const lector = new FileReader();
            lector.readAsText(archivoSeleccionado);

            lector.onload = function(e) {
                const contenido = e.target.result;
                th.obtenerFacturasDetalle(contenido);
            };
        },
        obtenerFacturasDetalle: async function(contenido) {
            this.quitarArchivoInput();

            if(this.select_proveedor === '' || this.select_proveedor === null){
                toastr.warning("Selecciona un proveedor");
                return;
            }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            factura = {
                CONTENIDO: contenido,
                PROVEEDOR: this.select_proveedor,
                IMPORTAR: this.importar_por,
                ODC: this.odc,
                CANTIDAD: this.cantidad,
                MOSTRAR: this.mostrar,
            }

            //console.log(factura);
            const respFacturaDetalle = await axios.put(`${GLOBAL_APISERVER}/private/supersoya/facturas_detalle_smn/`, factura);
            //console.log(respFacturaDetalle.data.factura);

            KTApp.unblockPage();

            if (respFacturaDetalle.data.response === 'provInv') {
                Swal.fire({
                    icon: "warning",
                    title: "Proveedor no soportado",
                    text: "El proveedor que seleccionaste no tiene una configuración para cargar facturas, elije otro."
                });
            } else if (respFacturaDetalle.data.response === 'success') {
                this.factura_detallada = respFacturaDetalle.data.factura;
                if (respFacturaDetalle.data.bloq_import == 1) {
                    this.importar_disabled = true;
                    Swal.fire({
                        icon: "warning",
                        title: "Registros no coinciden",
                        text: "Verifique la factura se han encontrado registros que no coinciden en base de datos."
                    });
                } else {
                    this.importar_disabled = false;
                }
            }
        },
        importarArchivo: async function() {

            // if(this.odc === '' && this.select_proveedor === '1'){
            //     toastr.warning("Ingresa un valor en ODC");
            //     return;
            // }

            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });

            factura_final = {
                FACTURA_DETALLADA: this.factura_detallada,
                PCLAVE: this.select_proveedor,
                ODC: this.odc,
            }

            //console.log(factura_final);
            const respFacturaSubida = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/facturas_detalle_smn/importar/`, factura_final);
            //console.log(respFacturaSubida.data.response);

            KTApp.unblockPage();

            if (respFacturaSubida.data.response === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Factura importada",
                    text: "Se lograron insertar todos los registros exitosamente."
                });

                this.quitarArchivoInput();
                this.importar_disabled = true;
                this.select_proveedor = '';
                this.importar_por = 'clave_proveedor';
                this.odc = '';
                this.cantidad = 'empaque';
                this.mostrar = 'todos';
                this.proveedores = [];
                this.factura_detallada = [];
                
            } else if (respFacturaSubida.data.response === "error") {
                console.log(respFacturaSubida.data.error);
                Swal.fire({
                    icon: "error",
                    title: "No se insertaron registro(s)",
                    text: "Intenta volver a importar, no se lograron insertar todos los registros. Error: " + respFacturaSubida.data.error
                });
            }        
            

            await this.obtenerProveedores();
        },
        quitarArchivoInput: function() {
            const archivoInput = document.getElementById('archivo_txt');
            archivoInput.value = '';
        },
        obtenerProveedores: async function() {
            const respProveedores = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/proveedores_smn/`);
            //console.log(respProveedores.data);
            if (respProveedores.data.response === 'success') {
                this.proveedores = respProveedores.data.proveedores;
            }
        }
    },

});