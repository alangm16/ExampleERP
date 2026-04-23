axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: '',
        busquedaQR: '',
        qr_encontrados: [],
        imagenes: [],
        qrURL: [],
        numQR: '',
        Folio: '',
        folioInicio: '',
        folioFinal: '',
    },
    computed: {
        puedeGenerarQR: function () {
            if (this.numQR === '1') {
                // En el caso de numQR igual a '1', el botón debe estar habilitado si hay un valor en Folio
                return !!this.Folio;
            } else if (this.numQR === 'mas') {
                // En el caso de numQR igual a 'mas', el botón debe estar habilitado si todos los campos están llenos
                return !!this.folioInicio && !!this.folioFinal;
            } else {
                // Otros casos, el botón estará deshabilitado
                return false;
            }
        },
    },
    mounted: function () {
        this.obtenerURL();
        this.initTable();
        $('#datatable-qr').on('click', '.descargarQr', (event) => {
            const qrValue = $(event.currentTarget).data('value');
            const qrFolio = $(event.currentTarget).data('id');
            this.descargarQR(qrValue, qrFolio);
        });
    },
    methods: {
        initTable: async function () {
            this.busquedaQR = '';
            this.qr_encontrados = [];

            KTApp.blockPage({ overlayColor: '#000000', state: 'primary', message: 'Buscando...' });
            const qrResponse = await axios.get(`${GLOBAL_APISERVER}/private/domtech/get_all_qr/`);
            KTApp.unblockPage();
            if (qrResponse.data.response === 'success') {
                this.qr_encontrados = qrResponse.data.data;
            } else {
                this.qr_encontrados = [];
            }
            this.crear_tabla(this.qr_encontrados);
        },
        crear_tabla: function (qr) {
            this.table = $('#datatable-qr').DataTable({
                responsive: true,
                data: qr,
                columns: [
                    {
                        data: 'QR',
                        render: function (data) {
                            const imgURLA = GLOBAL_REPOSERVER + "/public/qr_visita/" + data;
                            return `<img src="${imgURLA}" alt="qr" data-url="${imgURLA}" class="imagen-qr" width="50" height="50">`;
                        }
                    },
                    { data: 'HASH' },
                    { data: 'STATUS' },
                    { data: 'ID' },
                    { data: 'QR' },
                ],
                order: [
                    [3, 'desc']
                ],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
                    infoFiltered: "(_TOTAL_ registros con estos filtros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                },
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function (data, type, row, meta) {
                            return `
                                <button class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 descargarQr" 
                                data-toggle="tooltip" data-placement="top" data-original-title="Descargar" 
                                data-value="${data}"
                                data-id="${row.HASH}">
                                    <i class="fas fa-download fa-2x"></i>
                                </button>                                                               
                            `;
                        },
                    }
                ],
            });
        },
        actualizarTabla: function () {
            this.table.destroy();
            for (i = 0; i < this.qr_encontrados.length; i++) {
                document.getElementById("datatable-qr").deleteRow(-1);
            }
            this.initTable();
        },
        async obtenerURL() {
            const response = await axios.get(GLOBAL_APISERVER + '/private/domtech/obtener/url/');
            this.qrURL = response.data.data;
        },
        descargarQR: function (qrValue, folio) {
            const qrUrl = GLOBAL_REPOSERVER + "/public/qr_visita/" + qrValue;

            const nombreArchivo = folio + "_image.png";

            const enlaceTemporal = document.createElement('a');
            enlaceTemporal.href = qrUrl;
            enlaceTemporal.target = '_blank';
            enlaceTemporal.download = nombreArchivo;

            //console.log("IMAGEN:" + qrValue + " FOLIO: " + folio);

            document.body.appendChild(enlaceTemporal);
            enlaceTemporal.click();
            document.body.removeChild(enlaceTemporal);
        },
        descargarTodosQR: async function () {
            Swal.fire({
                title: 'Cargando...',
                allowOutsideClick: false,
                onBeforeOpen: () => {
                    Swal.showLoading();
                }
            });

            this.imagenes = this.qr_encontrados.map(function (item) {
                return {
                    qr: item.QR,
                    hash: item.HASH,
                };
            });

            const zip = new JSZip();

            // Función de descarga asincrónica
            const descargarImagen = async (imagenObj) => {
                const qrUrl = GLOBAL_REPOSERVER + "/public/qr_visita/" + imagenObj.qr;
                const nombreArchivo = `${imagenObj.hash}_qr_image.png`;

                // Realizar la descarga
                const response = await fetch(qrUrl);
                const blob = await response.blob();
                zip.file(nombreArchivo, blob);
            };

            // Limitar el número de descargas activas
            const limiteDescargasSimultaneas = 5;
            let descargasPendientes = [];

            // Realizar descargas con un pequeño retraso entre ellas
            for (const imagenObj of this.imagenes) {
                const descarga = descargarImagen(imagenObj);
                descargasPendientes.push(descarga);

                // Si se alcanza el límite, esperar a que se completen antes de continuar
                if (descargasPendientes.length === limiteDescargasSimultaneas) {
                    await Promise.all(descargasPendientes);
                    descargasPendientes = [];

                    // Pequeño retraso antes de iniciar nuevas descargas
                    await new Promise(resolve => setTimeout(resolve, 500));
                }
            }

            // Asegurarse de que todas las descargas estén completas
            await Promise.all(descargasPendientes);

            Swal.close();

            // Generar archivo ZIP después de completar todas las descargas
            zip.generateAsync({ type: "blob" })
                .then(function (content) {
                    const zipURL = window.URL.createObjectURL(content);
                    const enlaceTemporal = document.createElement('a');
                    enlaceTemporal.href = zipURL;
                    enlaceTemporal.target = '_blank';
                    enlaceTemporal.download = "Domtech_QR´s.zip";

                    document.body.appendChild(enlaceTemporal);
                    enlaceTemporal.click();
                    document.body.removeChild(enlaceTemporal);
                });
        },
        mostrarModalQR() {
            $('#ModalQR').modal('show');
        },
        ocultarModalQR() {
            $('#ModalQR').modal('hide');
        },
        generarQR: async function () {
            if (this.numQR === '1') {
                var options = {
                    text: this.qrURL[0].VALUE + "/" + this.Folio,
                    width: 200,
                    height: 200
                }

                new QRCode(document.getElementById("qr"), options);

                this.guardarQR();
            } else if (this.numQR === 'mas') {
                if (!this.folioInicio || !this.folioFinal) {
                    alert('Por favor, complete los campos requeridos.');
                } else {
                    Swal.fire({
                        title: 'Cargando...',
                        allowOutsideClick: false,
                        onBeforeOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    for (let folio = parseInt(this.folioInicio); folio <= parseInt(this.folioFinal); folio++) {
                        this.Folio = folio;
                        console.log(folio, "Hola");

                        const qrElementId = `qr_${folio}`;
                        var qrDiv = document.createElement('div');
                        qrDiv.id = qrElementId;
                        qrDiv.style.display = 'none';
                        document.body.appendChild(qrDiv);

                        var options = {
                            text: this.qrURL[0].VALUE + "/" + folio,
                            width: 200,
                            height: 200
                        }

                        new QRCode(document.getElementById(qrElementId), options);

                        await this.guardarVariosQR(folio, qrElementId);

                        document.body.removeChild(qrDiv);
                    }
                    Swal.close();
                    Swal.fire("QR´s creado", "Los QR´s se han guardado correctamente", "success");
                    this.limpiarCampos();
                    this.ocultarModalQR();
                }
            }
        },
        b64toBlob(base64, type = 'application/octet-binary', sliceSize = 512) {
            const byteCharacters = atob(base64);
            const byteArrays = [];

            for (let offset = 0; offset < byteCharacters.length; offset += sliceSize) {
                const slice = byteCharacters.slice(offset, offset + sliceSize);

                const byteNumbers = new Array(slice.length);
                for (let i = 0; i < slice.length; i++) {
                    byteNumbers[i] = slice.charCodeAt(i);
                }

                const byteArray = new Uint8Array(byteNumbers);
                byteArrays.push(byteArray);
            }

            return new Blob(byteArrays, { type });
        },
        guardarQR() {
            var canvasElement = document.querySelector("#qr canvas");

            var dataURL = canvasElement.toDataURL("image/png");

            var dataURLParts = dataURL.split(",");
            var imageData = dataURLParts[1];

            var formData = new FormData();
            formData.append("file", this.b64toBlob(imageData, 'image/png')); // Convierte la imagen base64 en un Blob y agrega al FormData

            // Agrega el valor del FOLIO al FormData
            var hash = this.Folio;
            formData.append("hash", hash);

            axios.post(GLOBAL_APISERVER + '/private/domtech/insert_qr/', formData)
                .then(response => {
                    // Maneja la respuesta del servidor aquí
                    this.limpiarCampos()
                    this.ocultarModalQR();
                    Swal.fire("QR creado", "El QR se ha guardado correctamente", "success");
                    console.log("Respuesta del servidor:", response.data);
                })
                .catch(error => {
                    // Maneja los errores aquí
                    this.limpiarCampos();
                    this.ocultarModalQR();
                    console.error('Error en la solicitud:', error);
                });
        },
        guardarVariosQR: function (folio, qrDivId) {
            return new Promise((resolve, reject) => {
                var canvasElement = document.querySelector(`#${qrDivId} canvas`);

                var dataURL = canvasElement.toDataURL("image/png");

                var dataURLParts = dataURL.split(",");
                var imageData = dataURLParts[1];

                var formData = new FormData();
                formData.append("file", this.b64toBlob(imageData, 'image/png'));
                formData.append("hash", folio);

                axios.post(GLOBAL_APISERVER + '/private/domtech/insert_qr/', formData)
                    .then(response => {
                        console.log("Respuesta del servidor:", response.data);
                        resolve();
                    })
                    .catch(error => {
                        console.error('Error en la solicitud:', error);
                        reject(error);
                    });
            });
        },
        limpiarCampos: function () {
            this.numQR = '';
            this.Folio = '';
            this.folioInicio = '';
            this.folioFinal = '';
        },
    },
});