axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        estilosNumCasa: {
            border: '2px solid #e4e6ef',
            width: "70%", 
            fontsize: "1.4rem",
        },
        estilosFolio: {
            border: '2px solid #e4e6ef',
            width: "70%", 
            fontsize: "1.4rem",
        },
        visita: {
            numero_Casa: '',
            amberso: '',
            reverso: '',
            paseo: '',
            FECHA_ENTRADA: '',
            FECHA_SALIDA: '',
            folio: '',
            STATUS: '',
        },
        paseo: {
            numeroCasa: '',
            paseo: '',
        },
        FolioQR: '',
        qrURL: [],
        qrCode: [],
        paseosData: [],
        idVisita: "",
        cameraVisible: false,
        fotoTomadaAmberso: false,
        fotoTomadaReverso: false,
        errorRegistro: "",
        tipoDeFoto: "Amberso",
        isMobile: /iPhone|iPad|iPod|Android/i.test(navigator.userAgent),
        postRegistroVisitaData: {},
        ticketFechaSalida: '',
        horasVisita: [30, 1, 2, 4, 8, 12, 24],
        horaVisitaSel: '',
        ticketHoraSalida: '',
    },
    mounted: async function () {
        console.log("Ok Vue");
        moment.locale('es-MX');
        this.visita.FECHA_ENTRADA = moment().format('yyyy-MM-DD HH:mm:ss');
        this.visita.FECHA_SALIDA = null
        //console.log('La fecha: ' + this.visita.FECHA_SALIDA);
        this.init();
        this.enviar_recordatorios_pago();
    },
    filters: {
        ultimoNombre(paseo) {
            // Divide el nombre del paseo en palabras
            const palabras = paseo.split(' ');

            // Retorna el último elemento del array de palabras
            return palabras[palabras.length - 1];
        }
    },
    watch: {
        'FolioQR': {
            async handler() {
                let arrSplit = this.FolioQR.split("/");
                this.FolioQR = arrSplit[arrSplit.length - 1];
            }
        },
        'paseo.paseo': function (newPaseo, oldPaseo) {
            this.validarNumCasa();
        },
        'paseo.numeroCasa': function (newNumeroCasa, oldNumeroCasa) {
            this.validarNumCasa();
        },
        'FolioQR': function (newfolio, oldFolio) {
            this.validarFolio();
        }
    },
    methods: {
        // obtener_link_qr: async function() {
        //     await axios
        //         .get(GLOBAL_APISERVER + '/public/domtech/visitas_link/?link_qr=' + this.visita.LINK_QR)
        //         .then(response => {
        //             if(response.data.response === "error") return;
        //             this.visita = response.data.data[0];
        //             this.nombre_proyecto = this.proyecto.NOMBRE;
        //             this.proyecto.ACTIVO = Number(this.proyecto.ACTIVO);
        //             $('#kt_daterangepicker_2 .form-control').val(this.proyecto.PLAZO_ESTIMADO + ' / ' + this.proyecto.PLAZO_ESTIMADO_FIN);
        //             this.obtener_website();
        //         })
        //         .catch(error => {
        //             console.log(error);
        //         });
        // },

        async init() {
            try {
                const response = await axios.get(GLOBAL_APISERVER + `/private/domtech/buscar/paseos/`);
                //console.log(response.data.data);
                this.paseosData = response.data.data;
                //console.log(this.paseosData);
            } catch (error) {
                //console.log(error);
            }
        },

        asignarPaseo(paseoSeleccionado) {
            this.paseo.paseo = paseoSeleccionado.PASEO;
            app.resaltarBoton(""+this.paseo.paseo);
        },
        resaltarBoton(actual){
            for (const paseo of this.paseosData) {
                const botonSelected = document.getElementById('select-'+paseo.PASEO);
                const botonSelectedT = botonSelected?.querySelector('p');
                if(paseo.PASEO !== actual){
                    botonSelected.style.background = '#fff';
                    botonSelectedT.style.color = '#0048bc';
                }else{
                    botonSelected.style.background = '#3699ff';
                    botonSelectedT.style.color = '#fff';}
            }
        },
        esTabletaIpad() {
            const userAgent = window.navigator.userAgent;            
            const esIOS = /iPad|iPhone|iPod|Macintosh/.test(userAgent);
            const esPantallaTactil = 'ontouchstart' in window || navigator.maxTouchPoints > 0;            
            return esIOS && esPantallaTactil;
        }
        ,

        async openCamera() {
            try {
                // Oculta el elemento de la cámara
                this.cameraVisible = true;

                // Obtén acceso a la cámara
                //const facingMode = this.isMobile ? { exact: "user" } : "environment";                
                const facingMode = (this.isMobile || this.esTabletaIpad()) ? { exact: "environment" } : "user";
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode } });

                // Muestra la vista de la cámara en el elemento <video>
                this.$refs.camera.srcObject = stream;

            } catch (error) {
                console.error('Error al acceder a la cámara:', error);
            }
        },
        async cerrarCamera() {
            try {
                const videoElement = this.$refs.camera;
                const stream = videoElement.srcObject;
                this.cerrarModal();
                const tracks = stream.getTracks();
                tracks.forEach(track => track.stop());
                videoElement.srcObject = null;
                this.cameraVisible = false;
            } catch (error) {
                console.error('Error al cerrar la cámara:', error);
            }
        },

        capturePhoto() {
            if (this.cameraVisible === false) {
                this.openCamera();
                const photoElement = document.getElementById('photo');                
                photoElement.style.display = 'none';    
            } else {
                // Crea un lienzo en el que se copiará la imagen de la cámara
                const canvas = document.createElement('canvas');
                canvas.width = this.$refs.camera.videoWidth;
                canvas.height = this.$refs.camera.videoHeight;
        
                // Dibuja la imagen de la cámara en el lienzo
                const context = canvas.getContext('2d');
                context.drawImage(this.$refs.camera, 0, 0, canvas.width, canvas.height);
        
                // Crea un elemento <img> para mostrar la imagen capturada
                const capturedImage = new Image();
                capturedImage.src = canvas.toDataURL('image/png');
        
                // Agrega la imagen capturada al elemento de previsualización
                const photoElement = document.getElementById('photo');
                photoElement.src = capturedImage.src;
                photoElement.style.display = 'block';                
        
                // Detén el acceso a la cámara
                const tracks = this.$refs.camera.srcObject.getTracks();
                tracks.forEach(track => track.stop());
        
                // Oculta el elemento de la cámara
                this.cameraVisible = false;
        
                // Cambiamos el estado de fotoTomada
                if (this.tipoDeFoto == "Amberso") {
                    this.fotoTomadaAmberso = true;
                } else {
                    this.fotoTomadaReverso = true;
                }
        
                // Convierte el lienzo a un objeto Blob de imagen
                return new Promise((resolve) => {
                    canvas.toBlob((blob) => {
                        const imgName = `${Date.now()}.png`;
        
                        const file = new File([blob], imgName, { type: 'image/png' });
                        // Asigna el objeto Blob a this.visita.imagen
                        if (this.tipoDeFoto == "Reverso") {
                            this.visita.reverso = file;
                            this.segundaFoto()
                        } else {
                            this.visita.amberso = file;
                        }
                        resolve(file);
                    }, 'image/png');
                });
            }
        },

        /*         generarCadenaAleatoria() {
                    const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                    let cadenaAleatoria = '';
                
                    for (let i = 0; i < 10; i++) {
                        const indiceAleatorio = Math.floor(Math.random() * caracteres.length);
                        cadenaAleatoria += caracteres.charAt(indiceAleatorio);
                    }
                
                    return cadenaAleatoria;
                }, */

        async obtenerQR() {
            if (this.qrCode.length > 0) {
                //console.log("Ya hay un qr Asignado");
            } else {
                try {
                    // Realizar una solicitud para obtener un QR disponible
                    const response = await axios.get(GLOBAL_APISERVER + '/private/domtech/buscar/qr/');

                    // Verificar si la solicitud fue exitosa y si hay un QR disponible
                    if (response.status === 200 && response.data.data) {
                        this.qrCode = response.data.data;
                        this.visita.HASH = this.qrCode.HASH;

                        this.cerrarModal();
                    } else {
                        console.error('No se encontraron QRs disponibles');
                        this.mostrarModalNoQR();
                        return null; // Indicar que no se encontraron QRs disponibles
                    }
                } catch (error) {
                    console.error('Error en la solicitud:', error);
                    return null; // Indicar que hubo un error en la solicitud
                }
            }
        },

        limpiarCampos() {
            this.visita.numero_Casa = '';
            this.visita.amberso = '';
            this.visita.reverso = '';
            this.visita.paseo = '';
            this.visita.FECHA_ENTRADA = '';
            this.visita.FECHA_SALIDA = '';
            this.visita.folio = '';
            this.visita.STATUS = '';

            this.paseo.numeroCasa = '';
            this.paseo.paseo = '';
            this.FolioQR = '';

            this.qrCode = [];
            this.qrURL = [];
            this.idVisita = '';
            this.tipoDeFoto = "amberso";

            this.cameraVisible = false;
            this.fotoTomadaAmberso = false;
            this.fotoTomadaReverso = false;

            // Vacía la etiqueta img
            const photoElement = document.getElementById('photo');
            photoElement.src = ''; // Esto establece el src en un valor vacío

            //this.$refs.qrCodeContainer.innerHTML = '';

            $('#ExitoModal').modal('hide');
            location.reload(true);
        },

        validarCampos() {
            const numeroCasa = this.paseo.numeroCasa;
            const paseo = this.paseo.paseo;
            const folio = this.FolioQR;

            axios.get(`${GLOBAL_APISERVER}/private/domtech/verificar/paseo_folio/?numeroCasa=${numeroCasa}&paseo=${paseo}&folio=${folio}`)
                .then(response => {
                    if (response.data.response === 'success') {
                        this.mostrarModalFoto();
                        this.openCamera();
                    } else {
                        console.error('Error, hay campos incorrectos:', response.data.message, "variables:", this.paseo.numeroCasa, this.paseo.paseo, "variables del sericio:", response.data.variableA, response.data.variableB);
                        if (response.data.message == "El paseo no existe") {
                            this.errorRegistro = "Revise que la dirección sea correcta";
                            this.RegistrarVisitaInvalida();
                        } else if (response.data.message == "El QR no existe") {
                            this.errorRegistro = "El folio ingresado esta en uso o no existe.";
                            this.RegistrarVisitaInvalida();
                        }
                    }
                })
        },

        validarNumCasa() {
            const numeroCasa = this.paseo.numeroCasa;
            const paseo = this.paseo.paseo;
            if(numeroCasa==="0" ||numeroCasa===""){
                this.estilosNumCasa.border = '2px solid #e4e6ef';
            }else{
                axios.get(`${GLOBAL_APISERVER}/private/domtech/validar_datos/validar_casa/?numeroCasa=${numeroCasa}&paseo=${paseo}`)
                .then(response => {
                    if(paseo!="Club" && paseo!="Ramblas" && paseo!="Iglesia" && paseo!="Varios"){
                        if (response.data.response === 'success') {
                            this.estilosNumCasa.border = '2px solid #00ff00';
                        } else {
                            this.estilosNumCasa.border = '2px solid #ff0000';
                        }
                    }else{
                        this.estilosNumCasa.border = '2px solid #e4e6ef';
                    }
                })
            }
        },

        validarFolio() {
            const folio = this.FolioQR;
            if(folio==="0" ||folio===""){
                this.estilosFolio.border = '2px solid #e4e6ef';
            }else{
                axios.get(`${GLOBAL_APISERVER}/private/domtech/validar_datos/validar_folio/?folio=${folio}`)
                .then(response => {
                    if (response.data.response === 'success') {
                        this.estilosFolio.border = '2px solid #00ff00';
                    } else {
                        this.estilosFolio.border = '2px solid #ff0000';
                    }
                })
            }
        },

        RegistrarVisitaInvalida() {
            const formData = new FormData();
            formData.append('numero_Casa', this.paseo.numeroCasa);
            formData.append('paseo', this.paseo.paseo);
            formData.append('fechaEntrada', this.visita.FECHA_ENTRADA);
            formData.append('fechaSalida', null);
            if (this.FolioQR == "") {
                formData.append('folio', "No utilizo Folio");
            } else {
                formData.append('folio', this.FolioQR);
            }

            axios.post(`${GLOBAL_APISERVER}/private/domtech/registrar_visita/invalida/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(response => {
                    if (response.data.response === 'ok') {
                        // Si la respuesta es exitosa, mostrar el modal
                        //console.log("Visita invalida Registrada: SERVER RESPONSE ", response.data.response);
                        this.mostrarModalNoPaseo();
                    } else {
                        // Si la respuesta indica un error, manejarlo apropiadamente
                        console.error('Error al registrar la visita invalida: SERVER RESPONSE ', response.data.message);
                    }
                })
                .catch(error => {
                    console.error('No se pudo registrar la visita invalida:', error);
                });
        },

        async Registrar() {
            if (!this.visita.amberso || !this.visita.reverso) {
                console.error('Falta una o más fotos.');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Falta una o más fotos.',
                });
                return;
            }
    
            this.visita.numero_Casa = this.paseo.numeroCasa;
            this.visita.paseo = this.paseo.paseo;
            this.visita.folio = this.FolioQR;
    
            this.visita.FECHA_ENTRADA = moment().format('yyyy-MM-DD HH:mm:ss');
            this.visita.FECHA_SALIDA = null;


            const formData = new FormData(); 
            formData.append('amberso', this.visita.amberso);
            formData.append('reverso', this.visita.reverso);
            formData.append('numero_Casa', this.visita.numero_Casa);
            formData.append('paseo', this.visita.paseo);
            formData.append('fechaEntrada', this.visita.FECHA_ENTRADA);
            formData.append('fechaSalida', null);
            formData.append('folio', this.visita.folio);
            
            Swal.fire({
                title: 'Cargando...',
                allowOutsideClick: false,
                onBeforeOpen: () => {
                    Swal.showLoading();
                }
            });
    
            await axios.post(`${GLOBAL_APISERVER}/private/domtech/registrar_visita/`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(response => {
                    Swal.close(); // Ocultar el mensaje de carga
                    if (response.data.response === 'ok') {
                        // Si la respuesta es exitosa, mostrar el modal
                        this.cerrarModal(); // Cerrar el modalFoto
                        this.idVisita = response.data.id;
                        this.updateQRStatus();
                    } else {
                        // Si la respuesta indica un error, manejarlo apropiadamente
                        console.error('Error al registrar la visita:', response.data.message);
                        Swal.close();
                    }
                })
                .catch(error => {
                    console.error('Error al registrar la visita:', error);
                });
            
        },

        async updateQRStatus() {
            const formData = new FormData();
            formData.append('ID', this.idVisita);

            await axios.post(`${GLOBAL_APISERVER}/private/domtech/asignar/qr_status/`, formData)
                .then(response => {
                    //console.log(response.data);
                    this.mostrarModalExito();
                })
                .catch(error => {
                    console.error('Error al registrar la visita:', error);
                });
        },

        // Modales
        mostrarModalExito() {
            $('#ExitoModal').modal('show');
        },
        /* ModalFoto */
        cerrarModal() {
            $('#FotoModal').modal('hide');
        },

        mostrarModalNoQR() {
            $('#FotoModal').modal('hide');
            $('#ModalNoQR').modal('show');
        },

        cerrarModalError() {
            $('#ModalNoQR').modal('hide')
        },

        mostrarModalNoPaseo() {
            $('#ModalNoExistePaseo').modal('show');
        },

        mostrarModalFoto() {
            $('#FotoModal').modal('show');
        },

        segundaFoto() {
            if (this.fotoTomadaReverso == false) {
                this.tipoDeFoto = "Reverso";
                const photoElement = document.getElementById('photo');
                photoElement.src = "";                
                photoElement.style.display = 'none';
                this.openCamera();
            } else {
                this.cerrarModal();
                this.Registrar();
            }
        },
        
        async enviar_recordatorios_pago() { 
            await axios.post(`${GLOBAL_APISERVER}/private/domtech/enviar_recordatorios_pagos/`, {
                headers: {
                    'Content-Type': 'application/json'
                }
            });
        }
    }
});