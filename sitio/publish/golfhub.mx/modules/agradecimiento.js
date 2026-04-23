axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: '#vue-content',
    data: {
        id: id,
        reservacion: {
            BAHIAS: [],
            FECHA: '',
            HORA_ENTRADA: '',
            HORA_SALIDA: '',
            TOTAL: '',
            ZONA: '',
            ID: '',
            ID_CLIENTE: '',
        },
        cliente: {
            ID:'',
            EMAIL: '',
            NOMBRE: ''
        },
        zonaPrecio: '',
        bahias:[],
        reservaTotal: '',
        emailSentStatus: '',
        recipientEmail: ''
    },
    async mounted() {
        await this.obtenerReservacion();
        await this.verificarYEnviarCorreo();
        this.setupSharingButtons();
        setTimeout(() => {
            window.location.href = './reservaciones';
        }, 10000);
    },
    methods: {

        async obtenerReservacion() {
            try {
                const respReserva = await axios.get(`${global_apiserver}/public/golfhub/reservacion/by_id/?id=${this.id}`);
                if (respReserva.data.response !== 'success') {
                    console.error('Error al obtener la reservación:', respReserva.data);
                    return;
                }
                
                const {EMAIL, NOMBRE, ...data} = respReserva.data.data[0];
                data.BAHIAS = JSON.parse(data.BAHIAS);
                data.HORA_ENTRADA = this.formatTime(data.HORA_ENTRADA);
                data.HORA_SALIDA = this.formatTime(data.HORA_SALIDA);
                data.FECHA = this.formatDateToSpanish(data.FECHA);
                this.bahias = data.BAHIAS; 
                if (data.BAHIAS.length > 0) {
                    const primeraBahia = data.BAHIAS[0];
        
                    // Verificar si hay servicios en la bahía antes de acceder
                    if (primeraBahia.SERVICIOS && primeraBahia.SERVICIOS.length > 0) {
                        this.servicioNombre = primeraBahia.SERVICIOS[0].NOMBRE;
                        this.servicioPrecio = primeraBahia.SERVICIOS[0].PRECIO;
                    } else {
                        this.servicioNombre = "NINGUNO";
                        this.servicioPrecio = "NINGUNO";
                    }
        
                    // Verificar si la bahía tiene un precio
                    this.zonaPrecio = primeraBahia.PRECIO ? parseFloat(primeraBahia.PRECIO).toFixed(2) : "0.00";
                } else {
                    this.servicioNombre = "NINGUNO";
                    this.servicioPrecio = "NINGUNO";
                    this.zonaPrecio = "0.00";
                }        

                this.reservaTotal = respReserva.data.data[0].TOTAL;
                this.reservacion = data;
                this.cliente = {EMAIL, NOMBRE};
                console.log("Respuesta" + data.BAHIAS);
            } catch (error) {
                console.error('Error en obtenerReservacion:', error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo obtener la información de la reservación',
                    confirmButtonText: 'Aceptar'
                });
            }
        },
        formatTime(time) {
            return time ? time.slice(0, 5) : '';
        },

        formatDateToSpanish(date) {
            if (!date) return '';
            try {
                const [year, month, day] = date.split('-');
                return `${day.padStart(2, '0')}/${month.padStart(2, '0')}/${year}`;
            } catch (error) {
                console.error('Error al formatear la fecha:', error);
                return date;
            }
        },

        formatDate() {
            try {
                if (!this.reservacion.FECHA) return '';
                
                const [day, month, year] = this.reservacion.FECHA.split('/');
                const date = new Date(year, month - 1, day);
                
                const format = date.toLocaleDateString('es-MX', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                
                return `De ${this.reservacion.HORA_ENTRADA} a ${this.reservacion.HORA_SALIDA} horas`;
            } catch (error) {
                console.error('Error en formatDate:', error);
                return `${this.reservacion.FECHA} de ${this.reservacion.HORA_ENTRADA} a ${this.reservacion.HORA_SALIDA} horas`;
            }
        },

        formatBahiasString(bahias) {
            // Si es simulador o minigolf (en cualquier variante), solo mostrar el nombre de la zona
            if (bahias.some(bahia => {
                const nombre = bahia.NOMBRE.toLowerCase();
                return nombre.includes('simulador') || 
                       nombre.includes('minigolf') || 
                       nombre.includes('mini-golf') || 
                       nombre.includes('mini golf');
            })) {
                // Extraer solo el nombre base de la zona (sin números ni espacios extra)
                const nombreBase = bahias[0].NOMBRE.toLowerCase();
                if (nombreBase.includes('simulador')) {
                    return 'Simulador';
                } else if (nombreBase.includes('minigolf') || 
                          nombreBase.includes('mini-golf') || 
                          nombreBase.includes('mini golf')) {
                    return 'Mini golf';
                }
            }

            // Para otros casos, mantener el comportamiento original
            return bahias.map(bahia => {
                const numero = bahia.NOMBRE.match(/\d+/); // Extraer el número
                return numero ? numero[0] : ''; // Devolver el número o una cadena vacía si no hay número
            }).filter(num => num !== '').join(", ");
        },
        formatJugadoresString(bahias) {
            return bahias.map(bahia => `${bahia.JUGADORES}`).join(', ');
        },
        zonaFormateada() {
            switch (this.reservacion.ZONA) {
              case 'driving zone':
                return 'Driving zone';
              case 'simulador':
                return 'Simulador';
              case 'mini-golf':
                return 'Mini golf';
              default:
                return this.reservacion.ZONA;
            }
        },
        async verificarYEnviarCorreo() {
            const respuesta = await axios.get(`${global_apiserver}/public/golfhub/reservacion/by_id/correo_enviado/?id=${this.id}`);
            if (respuesta.data.puedeEnviar) {
                await this.sendEmail();
                await this.marcarCorreoEnviado();
            }
        },
        async sendEmail() {
            try {
                const nombreBahias = this.formatBahiasString(this.reservacion.BAHIAS);
                const jugadoresBahias = this.formatJugadoresString(this.reservacion.BAHIAS);
                const formatMXN = value => `$${Math.round(value).toLocaleString("es-MX")} MXN`;

                let totalGeneral = 0;
                const mostrarZona = this.reservacion.BAHIAS.some(bahia => {
                    const nombre = bahia.NOMBRE || '';
                    return !/^Bahía\s+\d+$/i.test(nombre.trim());
                });
                const encabezadoZona = mostrarZona ? "Zona" : "Bahías";

                const filas = this.reservacion.BAHIAS.map(bahia => {
                    let nombre = this.reservacion.ZONA !== "driving zone" ? this.zonaFormateada() : (bahia.NOMBRE || '');
                    const jugadores = bahia.JUGADORES || 1;
                    const precioBahia = parseFloat(bahia.PRECIO) || 0;
                    let servicios = 'Sin servicio adicional';
                    let totalFila = precioBahia;

                    if (!mostrarZona) {
                        const match = nombre.match(/^Bahía\s+(\d+)$/i);
                        if (match) {
                            nombre = match[1];
                        }
                    }

                    if (bahia.SERVICIOS && Array.isArray(bahia.SERVICIOS) && bahia.SERVICIOS.length > 0) {
                        servicios = bahia.SERVICIOS.map(s => s.NOMBRE || 'Servicio').join(', ');
                        totalFila += bahia.SERVICIOS.reduce((acc, s) => acc + (parseFloat(s.PRECIO) || 0), 0);
                    }

                    totalGeneral += totalFila;

                    return `
                        <tr>
                            <td>${nombre}</td>
                            <td>${jugadores}</td>
                            <td>${servicios}</td>
                            <td>${formatMXN(totalFila)}</td>
                        </tr>
                    `;
                }).join('');

                const tablaHTML = `
                    <table border="1" cellpadding="6" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
                        <thead style="background-color: #f2f2f2;">
                            <tr>
                                <th>${encabezadoZona}</th>
                                <th>Jugadores</th>
                                <th>Servicio adicional</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${filas}
                            <tr style="font-weight: bold; background-color: #e6e6e6;">
                                <td colspan="3" style="text-align: right;">Total</td>
                                <td>${formatMXN(totalGeneral)}</td>
                            </tr>
                        </tbody>
                    </table>
                `;

                // Calcular subtotal sumando PRECIO de cada bahía
                const subtotalBahias = this.reservacion.BAHIAS.reduce((acc, bahia) => {
                    const precio = parseFloat(bahia.PRECIO) || 0;
                    return acc + precio;
                }, 0);

                // Construir string de precios por bahía
                const preciosPorBahia = this.reservacion.BAHIAS.map(bahia => {
                    if (bahia.SERVICIOS && Array.isArray(bahia.SERVICIOS) && bahia.SERVICIOS.length > 0) {
                        return bahia.SERVICIOS.map(servicio => {
                            const nombre = bahia.NOMBRE || '';
                            const precioServicio = formatMXN(servicio.PRECIO || 0);
                            return `${nombre}: ${precioServicio}`;
                        }).join(', ');
                    }
                    return null;
                }).filter(Boolean).join(', ');

                const templateId = 7084956;

                const formatHora12 = hora24 => {
                    const [hora, minutos] = hora24.split(':');
                    const h = parseInt(hora);
                    const sufijo = h >= 12 ? 'pm' : 'am';
                    const hora12 = h % 12 === 0 ? 12 : h % 12;
                    return `${hora12}:${minutos} ${sufijo}`;
                }

                const formatFechaDia = fechaStr => {
                    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sabado'];

                    const [dd, mm, yyyy] = fechaStr.split('/').map(Number);
                    const date = new Date(yyyy, mm - 1, dd); // Mes es 0-indexado

                    if (isNaN(date.getTime())) {
                        console.warn("Fecha inválida:", fechaStr);
                        return fechaStr;
                    }

                    const diaNombre = dias[date.getDay()];
                    const mesNombre = meses[date.getMonth()];

                    return `${diaNombre} ${String(dd).padStart(2, '0')} de ${mesNombre}, ${yyyy}`;
                };

                const post_data = {
                    "name": this.cliente.NOMBRE,
                    "id_reserva": this.reservacion.ID,
                    "fecha": formatFechaDia(this.reservacion.FECHA),
                    "hora_entrada": formatHora12(this.reservacion.HORA_ENTRADA),
                    "hora_salida": formatHora12(this.reservacion.HORA_SALIDA),
                    "zona": /Simulador|Mini golf/.test(nombreBahias) ? "Zona" : (this.reservacion.BAHIAS.length > 1 ? "Bahías" : "Bahía"),
                    "bahias": nombreBahias,
                    "jugadores": jugadoresBahias,
                    "zona2": this.reservacion.BAHIAS.length > 1 ? "bahías" : "bahía",
                    "subtotal": formatMXN(subtotalBahias),
                    "nombre_servicio": "Toptracer",
                    "precio": preciosPorBahia,
                    "total": formatMXN(totalGeneral),
                    "tabla": tablaHTML,
                    "templateId": templateId,
                    "link": window.location.href
                };
                const correosAdicionales = [
                    this.cliente.EMAIL,
                    'tanya.gonzalez@clevercloud.mx',
                    'its@jesssm.me',
                    'jhadrian86@gmail.com',
                    'hipolito.ruiz@clevercloud.mx'
                ];
        
                for (const correo of correosAdicionales) {
                    try {
                        const response = await axios.post(
                            `${global_apiserver}/public/golfhub/reservacion/email-qr/?correo=${correo}`,
                            post_data
                        );
        
                        if (response.data.response === 'success') {
                            console.log(`Correo enviado a ${correo}:`, response.data);
                        } else {
                            console.warn(`Advertencia al enviar correo a ${correo}:`, response.data);
                            await Swal.fire({
                                icon: 'warning',
                                title: 'Advertencia',
                                text: 'No se pudo enviar el correo',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    } catch (error) {
                        console.error(`Error al enviar correo a ${correo}:`, error);
                        await Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.response?.data?.message || 'Ocurrió un error al enviar el correo',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                }
                await this.insertarTyC();

            } catch (error) {
                console.error('Error general en sendEmail:', error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al enviar los correos',
                    confirmButtonText: 'Aceptar'
                });
            }
        },
        async marcarCorreoEnviado() {
            idReserva = this.reservacion.ID;
            await axios.put(`${global_apiserver}/public/golfhub/reservacion/correo_enviado/`, {
                ID: idReserva
            });
        },

        async insertarTyC (){
            const post_data = {
                id_cliente: this.reservacion.ID_CLIENTE,
                id_reserva: this.reservacion.ID,
                origen: "reservacion"
            };
            console.log(post_data);
            try {
                const response = await axios.post(`${global_apiserver}/public/golfhub/reserva/TyC/`,post_data);
                console.log('Datos enviados exitosamente:', response.data);
            } catch (error) {
                console.error('Error al enviar los datos:', error);
            }
    
        },

        setupSharingButtons() {
            const whatsappButton = document.getElementById('shareWhatsapp');
            const emailButton = document.getElementById('sendToEmail');
            
            if (whatsappButton) {
                whatsappButton.addEventListener('click', () => this.shareViaWhatsApp());
            }
            if (emailButton) {
                emailButton.addEventListener('click', () => this.openEmailDialog());
            }
        },

        getReservationDetails() {
            const nombreBahias = this.formatBahiasString(this.reservacion.BAHIAS);
            return {
                name: this.cliente.NOMBRE,
                id_reserva: this.reservacion.ID,
                fecha: this.reservacion.FECHA,
                hora_entrada: this.reservacion.HORA_ENTRADA,
                hora_salida: this.reservacion.HORA_SALIDA,
                cliente: this.cliente.NOMBRE,
                bahias: nombreBahias,
            };
        },

        formatReservationDetails(details) {
            return `
				Nombre: ${details.name}
				Clave de reserva: ${details.id_reserva}
				Fecha: ${details.fecha}
				Hora de entrada: ${details.hora_entrada}
				Hora de salida: ${details.hora_salida}
				Zona: ${details.bahias}`.trim();
        },

        shareViaWhatsApp() {
            const details = this.getReservationDetails();
            const text = 'Aquí tienes los detalles de mi reservación en Golfhub:\n\n' + 
                        this.formatReservationDetails(details);
            const whatsappLink = `https://wa.me/?text=${encodeURIComponent(text)}`;
            window.open(whatsappLink, '_blank');
        },

        async openEmailDialog() {
            const { value: email } = await Swal.fire({
                title: 'Compartir Reservación',
                input: 'email',
                inputLabel: 'Ingresa el correo electrónico del destinatario',
                inputPlaceholder: 'correo@ejemplo.com',
                showCancelButton: true,
                confirmButtonText: 'Enviar',
                cancelButtonText: 'Cancelar',
                validationMessage: 'Por favor ingresa un correo electrónico válido',
                customClass: {
                    container: 'my-swal'
                }
            });

            if (email) {
                this.recipientEmail = email;
                await this.shareViaEmail();
            }
        },

        async shareViaEmail() {
            try {
                Swal.fire({
                    title: 'Enviando...',
                    text: 'Por favor espera mientras enviamos el correo',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const nombreBahias = this.formatBahiasString(this.reservacion.BAHIAS);
                
                const payload = {
                    remitenteCorreo: this.cliente.EMAIL,
                    remitenteNombre: this.cliente.NOMBRE,
                    destinatarioCorreo: this.recipientEmail,
                    destinatarioNombre: 'Destinatario',
                    cliente: this.cliente.NOMBRE,
                    id_reserva: this.reservacion.ID,
                    fecha: this.reservacion.FECHA,
                    hora_entrada: this.reservacion.HORA_ENTRADA,
                    hora_salida: this.reservacion.HORA_SALIDA,
                    bahias: nombreBahias,
                    link: window.location.href,
                };

                const response = await axios.post(
                    `${global_apiserver}/public/golfhub/reservacion/compartir-email/`,
                    payload
                );
                
                if (response.data.response === 'success') {
                    await Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: 'El correo ha sido enviado correctamente',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    throw new Error(response.data.message || 'Error desconocido al enviar el correo.');
                }
            } catch (error) {
                console.error('Error al enviar el correo:', error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo enviar el correo. Por favor, intenta de nuevo más tarde.',
                    confirmButtonText: 'Aceptar'
                });
            }
        }
    }
});