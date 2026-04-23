axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-horarios-especiales',
    data: {
        esDiaLaboral: false,
        masDeUnDia: false,
        fechaApertura: '',
        fechaCierre: '',
        horaApertura: '',
        horaCierre: '',
        mensaje: '',
        mensajeEditable: '', // Nueva propiedad para almacenar el mensaje en edición
        editingMessage: false,
        customPreview: '',
        fechaAperturaInvalida: false,
        fechaCierreInvalida: false,
        resumenHorario: [],
        horarios_especiales: [],
        fechas_DB: [],
        horasApertura: [
            '06:00:00',
            '07:00:00',
            '08:00:00',
            '09:00:00',
            '10:00:00',
            '11:00:00',
            '12:00:00',
            '13:00:00',
            '14:00:00'
        ],
        horasCierre: [
            '15:00:00',
            '16:00:00',
            '17:00:00',
            '18:00:00',
            '19:00:00',
            '20:00:00',
            '21:00:00'
        ],
        dias: {
            0: 'Lunes',
            1: 'Martes',
            2: 'Miércoles',
            3: 'Jueves',
            4: 'Viernes',
            5: 'Sábado',
            6: 'Domingo'
        }
    },
    computed: {
        mensajePreview() {
            // Si hay un preview personalizado, lo usamos
            if (this.customPreview) {
                return this.customPreview;
            }

            // Si no hay resumen de horario, retornamos vacío
            if (this.resumenHorario.length === 0) return '';
    
            const primerRegistro = this.resumenHorario[0];
            const ultimoRegistro = this.resumenHorario[this.resumenHorario.length - 1];
            
            let mensaje_final = '';
            if (this.masDeUnDia) {
                mensaje_final = `Del ${primerRegistro.dia.toLowerCase()} ${primerRegistro.fecha.split('/')[0]} `;
                mensaje_final += `al ${ultimoRegistro.fecha.split('/')[0]} `;
            } else {
                mensaje_final = `El próximo ${primerRegistro.dia.toLowerCase()} ${primerRegistro.fecha.split('/')[0]} `;
            }
    
            const mes = new Date(
                primerRegistro.fecha.split('/')[2], 
                parseInt(primerRegistro.fecha.split('/')[1]) - 1, 
                primerRegistro.fecha.split('/')[0]
            ).toLocaleString('es-ES', { month: 'long' });
    
            mensaje_final += `de ${mes} `;
    
            if (this.mensaje) {
                mensaje_final += `\n${this.mensaje}`;
            }
            
            if (this.esDiaLaboral) {
                mensaje_final += ` permaneceremos cerrados.`;
            } else {
                mensaje_final += ` tendremos un horario de ${this.formatearHora(primerRegistro.horaInicio)} a ${this.formatearHora(primerRegistro.horaFin)}`;
            }
    
            return mensaje_final;
        }
    },
    mounted: function () {
        console.log("Vue se ha montado correctamente");
        this.get_horarios();
    },
    methods: {
        formatearHora(hora) {
            // Si la hora viene en formato HH:MM:SS, la convierte a HH:MM para visualización
            if (hora && hora.length === 8) {
                return hora.substring(0, 5);
            }
            return hora;
        },
        editMessage() {
            this.editingMessage = true;
            this.mensajeEditable = this.mensajePreview; // Copiamos el mensaje actual al editable
        },

        saveMessagePreview() {
            this.editingMessage = false;
            this.customPreview = this.mensajeEditable; // Guardamos el mensaje editado en el preview personalizado
        },

        cancelMessageEdit() {
            this.editingMessage = false;
            this.mensajeEditable = ''; // Limpiamos el mensaje editable
        },
        validaciones: async function () {
            // Esto elimina los registros del arreglo, si el usuario hace un "un-check" a "Más de un día"
            if (!this.masDeUnDia) {
                this.fechaCierre = '';
            }

            // Limpiar horas tras hacer un "un-check" en "Día laboral"
            if (this.esDiaLaboral) {
                this.horaApertura = '';
                this.horaCierre = '';
            }

            if (this.fechaApertura) {
                if (this.validacionFechaOcupada(this.fechaApertura)) {
                    this.fechaApertura = '';
                    await this.showAlert({
                        icon: 'info',
                        title: 'Fecha Ocupada',
                        text: 'Esta fecha ya ha sido modificada, asegúrate de seleccionar una que no lo esté.'
                    });
                }
            } else if (this.fechaCierre) {
                if (this.validacionFechaOcupada(this.fechaCierre)) {
                    this.fechaCierre = '';
                    await this.showAlert({
                        icon: 'info',
                        title: 'Fecha Ocupada',
                        text: 'Esta fecha ya ha sido modificada, asegúrate de seleccionar una que no lo esté.'
                    });
                }
            }

            this.validacionFechas();
            this.resumen();
            // this.post_data();
            
        },
        restarUnaHora(hora) {
            if (!hora) return '00:00:00';
        
            let partes = hora.split(':').map(Number);
        
            let h = partes[0] || 0;
            let m = partes[1] || 0;
            let s = partes[2] !== undefined ? partes[2] : 0;
        
            h = h - 1;
            if (h < 0) h = 0;
        
            return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        },
        async get_horarios() {
            let respuesta = await axios.get(
                GLOBAL_APISERVER + '/private/golfhub/horarios-especiales/obtener/'
            );
            this.horarios_especiales = respuesta.data.data;
            // console.log("Horarios Especiales de la DB:", this.horarios_especiales);

            let fechas = [];
            for (const i in this.horarios_especiales) {
                const fechaApertura = moment(this.horarios_especiales[i].FECHA_INICIO).format('YYYY-MM-DD');
                const fechaCierre = moment(this.horarios_especiales[i].FECHA_FIN).format('YYYY-MM-DD');
                fechas.push(
                    [fechaApertura, fechaCierre]
                )
            }
            this.fechas_DB = fechas;
        },
        post_horarios: async function() {
            let POSThorariosEspeciales = {
                DIA_HABIL: this.esDiaLaboral ? 0 : 1,
                HORA_INICIAL: this.esDiaLaboral ? '00:00:00' : this.horaApertura.trim(),
                HORA_FINAL: this.esDiaLaboral ? '00:00:00' : this.restarUnaHora(this.horaCierre.trim()),
                ULTIMA_HORA: this.horaCierre.trim(),
                FECHA_INICIO: moment(this.fechaApertura).format('YYYY-MM-DD'),
                FECHA_FIN: this.fechaCierre !== '' ? moment(this.fechaCierre).format('YYYY-MM-DD') : moment(this.fechaApertura).format('YYYY-MM-DD'),
                DESCRIPCION: this.mensaje,
                MENSAJE: this.customPreview || this.mensajePreview // Usamos el preview personalizado si existe
            };

            if (!POSThorariosEspeciales["HORA_INICIAL"] ||
                !POSThorariosEspeciales["HORA_FINAL"] ||
                !POSThorariosEspeciales["FECHA_INICIO"] ||
                !POSThorariosEspeciales["FECHA_FIN"] ||
                !POSThorariosEspeciales["DESCRIPCION"]){
                // Limpiado de variables
                this.limpiarVariables();
                await this.showAlert({
                    icon: 'error',
                    title: 'Error',
                    text: 'Asegúrate de rellenar todos los campos necesarios.'
                });

            } else {

                const post = await axios.post(
                    GLOBAL_APISERVER + '/private/golfhub/horarios-especiales/', POSThorariosEspeciales
                );
                if (post.data.response === 'success') {
                    console.log('EXITO');
                    await this.showAlert({
                        icon: 'success',
                        title: "¡Excelente!" , 
                        text:'Horario Especial registrado correctamente.'
                    });

                    await this.get_horarios();

                } else {
                    await this.showAlert({
                        icon: 'info',
                        title: 'Error en el Servicio',
                        text: 'Este error se debe a algún fallo en el servicio de registro.'
                    });
                }
                // Limpiado de variables
                this.limpiarVariables();
            }
        },
        // post_data() {

        //     let data = [];
        //     // let fechas = [];

        //     let horaCierre = this.horaCierre ? this.horaCierre.trim() : '';
        //     let horaApertura = this.horaApertura ? this.horaApertura.trim() : '';

        //     let fechaApertura = moment(this.fechaApertura).format('YYYY-MM-DD');
        //     let fechaCierre = moment(this.fechaCierre).format('YYYY-MM-DD');

        //     // for (const i in this.resumenHorario) {
        //     //     fechas.push(this.resumenHorario[i].fecha);
        //     // }

        //     if (fechaApertura === fechaCierre) {
        //         if (!this.esDiaLaboral) {
        //             data.push({
        //                 DIA_HABIL: 1,
        //                 HORA_INICIAL: horaApertura,
        //                 HORA_FINAL: horaCierre,
        //                 FECHA_INICIO: fechaApertura,
        //                 FECHA_FIN: fechaApertura,
        //                 DESCRIPCION: this.mensaje
        //             });
        //         } else {
        //             data.push({
        //                 DIA_HABIL: 0,
        //                 HORA_INICIAL: '00:00:00',
        //                 HORA_FINAL: '00:00:00',
        //                 FECHA_INICIO: fechaApertura,
        //                 FECHA_FIN: fechaApertura,
        //                 DESCRIPCION: this.mensaje
        //             });
        //         }
        //     } 
        //     else {
        //         if (!this.esDiaLaboral) {
        //             data.push({
        //                 DIA_HABIL: 1,
        //                 HORA_INICIAL: horaApertura,
        //                 HORA_FINAL: horaCierre,
        //                 FECHA_INICIO: fechaApertura,
        //                 FECHA_FIN: fechaCierre,
        //                 DESCRIPCION: this.mensaje
        //             });
        //         } else {
        //             data.push({
        //                 DIA_HABIL: 0,
        //                 HORA_INICIAL: '00:00:00',
        //                 HORA_FINAL: '00:00:00',
        //                 FECHA_INICIO: fechaApertura,
        //                 FECHA_FIN: fechaCierre,
        //                 DESCRIPCION: this.mensaje
        //             });
        //         }
        //     }
        //     console.log("POST data:", data);
        //     return data;
        // },
        obtenerFecha() {
            const now = new Date();
            const dateString = moment(now).format('YYYY-MM-DD')
            return dateString;
        },
        /*incrementarHora(hora) {
            if (hora !== '00:00:00') {
                let ultimaHoraObj = (hora).split(':');
                ultimaHoraObj[0] = (parseInt(ultimaHoraObj) + 1).toString();
                const ultimaHora =  ultimaHoraObj.join(':');
                return ultimaHora;
            } else {
                console.log('La hora es 00:00:00');
                return '00:00:00';
            }
        },*/
        validacionFechaOcupada(fecha) {
            const fechaIngresada = moment(fecha, 'YYYY-MM-DD');
            for (const i in this.fechas_DB) {
                const min = moment(this.fechas_DB[i][0], 'YYYY-MM-DD');
                const max = moment(this.fechas_DB[i][1], 'YYYY-MM-DD');
                if (fechaIngresada.isBetween(min, max, undefined, '[]')) {
                    console.log('Fecha OCUPADA');
                    return true;
                }
            }
            console.log('Fecha DESOCUPADA');
            return false;
        },
        async validacionFechas() {
            const hoyStr = this.obtenerFecha();
            const hoy = new Date(hoyStr);

            const fechaAperturaSeleccionada = new Date(this.fechaApertura);
            const fechaCierreSeleccionada = new Date(this.fechaCierre);

            // Valida que la fecha seleccionada sea mayo o igual a la acual
            this.fechaAperturaInvalida = (fechaAperturaSeleccionada < hoy);
            // Valida que la fecha de cierre no sea igual o menor a la fecha de apertura
            this.fechaCierreInvalida = (fechaCierreSeleccionada <= fechaAperturaSeleccionada);

            if (fechaAperturaSeleccionada.getTime() === fechaCierreSeleccionada.getTime()) {
                console.log('Fechas iguales');
                await this.showAlert({
                    icon: 'info',
                    title: 'Fecha Igual',
                    text: 'La fecha de Cierre es iguala a la de Apertura ¿Estás seguro?.'
                });
            } else if (fechaAperturaSeleccionada < hoy) {
                this.fechaApertura = '';
                await this.showAlert({
                    icon: 'error',
                    title: 'Fecha Anterior',
                    text: 'La fecha de Apertura no puede ser una pasada.'
                });
            } else if (fechaCierreSeleccionada < fechaAperturaSeleccionada) {
                this.fechaCierre = '';
                await this.showAlert({
                    icon: 'error',
                    title: 'Fecha Anterior',
                    text: 'La fecha de Cierre es anterior a la de Apertura.'
                });
            }
        },
        resumen() {
            this.resumenHorario = [];

            let aperturaID, cierreID, minDiaDate, maxDiaDate;

            if (this.fechaApertura) {
                const fechaSeleccionada = new Date(this.fechaApertura);
                aperturaID = fechaSeleccionada.getDay();
                minDiaDate = fechaSeleccionada;
            }
            if (this.fechaCierre) {
                const fechaSeleccionada = new Date(this.fechaCierre);
                cierreID = fechaSeleccionada.getDay();
                maxDiaDate = fechaSeleccionada.getUTCDate();
            }

            let horaApertura = this.horaApertura ? this.formatearHora(this.horaApertura.trim()) : '';
            let horaCierre = this.horaCierre ? this.formatearHora(this.horaCierre.trim()) : '';
            let diaDate = minDiaDate;

            // Función para formatear la fecha a DD/MM/YYYY
            const formatearFecha = (fecha) => {
                let dia = fecha.getUTCDate();
                let mes = fecha.getMonth() + 1;
                let año = fecha.getFullYear();

                return `${dia.toString().padStart(2, '0')}/${mes.toString().padStart(2, '0')}/${año}`;
            };

            // Función para incrementar un día
            const incrementarDia = (fecha) => {
                const nuevaFecha = new Date(fecha);
                nuevaFecha.setDate(fecha.getDate() + 1);
                return nuevaFecha;
            };

            if (this.esDiaLaboral) {
                for (const diasKey in this.dias) {
                    const diaNumero = parseInt(diasKey);

                    if (diaNumero === aperturaID || (diaNumero >= aperturaID && diaNumero <= cierreID)) {
                        this.resumenHorario.push({
                            'dia': this.dias[diasKey],
                            'fecha': formatearFecha(diaDate),
                            'fechaInicio': formatearFecha(diaDate),
                            'horaInicio': horaApertura,
                            'horaFin': horaCierre,
                            'laboral': 'Día no laboral'
                        });
                        diaDate = incrementarDia(diaDate);  // Incrementar la fecha en un día
                    }
                }
            } else {
                for (const diasKey in this.dias) {
                    const diaNumero = parseInt(diasKey);

                    if (diaNumero === aperturaID || (diaNumero >= aperturaID && diaNumero <= cierreID)) {
                        this.resumenHorario.push({
                            'dia': this.dias[diasKey],
                            'fecha': formatearFecha(diaDate),
                            'horaInicio': horaApertura,
                            'horaFin': horaCierre,
                            'laboral': 'Día laboral'
                        });
                        diaDate = incrementarDia(diaDate);  // Incrementar la fecha en un día
                    }
                }
            }
            // console.log(this.resumenHorario);
        },
        limpiarVariables() {
            this.fechaApertura = '';
            this.fechaCierre = '';
            this.horaApertura = '';
            this.horaCierre = '';
            this.resumenHorario = [];
            this.horarios_especiales = [];
            this.esDiaLaboral = false;
            this.masDeUnDia = false;
            this.mensaje= "";
        },
        async showAlert(opts){
            await Swal.fire(opts);
        },
    }
});