axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

new Vue({
  el: '#app-general',
  data: {
    horarios: [],
    dia: "",
    inicio: "",
    cierre: "",
    dia_laboral: "",
    currentDay: { DIA_SEMANA: '', HORA_INICIAL: '', HORA_FINAL: '', DIA_HABIL: 0 },
    currentIndex: null,
    inicio: '',
    cierre: '',
    errorDescripcion: false,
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
  },
  watch: {
    // Observar cambios en currentDay.DIA_HABIL
    'currentDay.DIA_HABIL': function(newVal) {
      if (newVal === 0) {
        this.inicio = '00:00:00';
        this.cierre = '00:00:00';
      }
    }
  },
  mounted() {
    // Cargar los horarios desde la API al montar el componente
    this.fetchHorarios();
    console.log("Cargado Exitosamente!");
  },
  methods: {
    async fetchHorarios() {
      try {
        const response = await axios.get(GLOBAL_APISERVER + '/private/golfhub/horarios_generales/');
        this.horarios = response.data.data; // Asignamos los datos de la API a 'horarios'
        //console.log('Horarios cargados:', this.horarios);
      } catch (error) {
        //console.error('Error al cargar los horarios:', error);
      }
    },
    openModal(index) {
      this.currentIndex = index;
      this.currentDay = { ...this.horarios[index] };

      this.dia_laboral = this.currentDay.DIA_HABIL;
      this.dia = this.currentDay.DIA_SEMANA;
      this.inicio = this.formatTime(this.currentDay.HORA_INICIAL);
      this.cierre = this.formatTime(this.currentDay.HORA_FINAL);

      //('Día seleccionado:', this.currentDay);
      const modalElement = this.$refs.modal;
      this.modalInstance = new bootstrap.Modal(modalElement);  // Asegúrate de que esta línea se ejecute correctamente
      this.modalInstance.show();
    },
    async closeModal() {
      try {
        if (this.modalInstance) {
          await this.modalInstance.hide();
          ////('Modal cerrado desde closeModal');
        }
      } catch (error) {
        //console.error('Error al intentar cerrar el modal:', error);
      }
    },
    addOneHour(time) {
      // Aseguramos que la hora esté en el formato HH:MM:SS
      let [hours, minutes, seconds] = this.formatTime(time).split(':').map(Number);

      // Sumar una hora
      hours += 1;

      // Ajuste si la hora supera 23 (volver a 00)
      if (hours === 24) {
        hours = 0;
      }

      // Retornar en formato HH:MM:SS usando formatTime para asegurar el formato
      return this.formatTime(`${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`);
    },
    async saveChanges() {

      // Convierte las horas a formato HH:MM:SS
      const horaInicialFormateada = this.formatTime(this.inicio);
      const horaFinalFormateada = this.formatTime(this.cierre);

      // Verifica si la hora de cierre es menor que la hora de apertura
      if (this.isTimeBefore(horaFinalFormateada, horaInicialFormateada) && this.currentDay.DIA_HABIL==1) {
        await this.showAlert({ icon: 'warning', title: "¡Error!", text: `La hora de cierre no puede ser menor o igual que la hora de apertura.` });
        return; // Salir del método para no guardar los cambios
      }
      // Actualiza el objeto currentDay con los nuevos valores
      this.currentDay.DIA_SEMANA = this.dia;
      this.currentDay.HORA_INICIAL = this.inicio;
      this.currentDay.HORA_FINAL = this.cierre;
      this.currentDay.DIA_HABIL = Number(this.currentDay.DIA_HABIL); // Aseguramos que sea numérico

      if (this.currentDay.DIA_HABIL==1) {
        horaAdicional = this.addOneHour(this.currentDay.HORA_FINAL);
      }
      else{
        horaAdicional = this.formatTime(this.cierre);
      }
      

      // Guardar los cambios en el arreglo original
      this.$set(this.horarios, this.currentIndex, this.currentDay);

      // Llamar a la API para actualizar los horarios en la base de datos
      try {
        await axios.put(GLOBAL_APISERVER + '/private/golfhub/horario_general/', {
          ID: this.currentDay.ID,
          DIA_SEMANA: this.dia,
          HORA_INICIAL: this.inicio,
          HORA_FINAL: this.cierre,
          DIA_HABIL: this.currentDay.DIA_HABIL,
          ULTIMA_HORA: horaAdicional // Enviando la hora adicional calculada
        });
        await this.showAlert({ icon: 'success', title: "¡Excelente!" , text: `Horario actualizado exitosamente` });
        //('Horario actualizado exitosamente');
      } catch (error) {
        //error('Error al actualizar el horario:', error);
        await this.showAlert({ icon: 'warning', title: "¡Error!", text: `Error al actualizar el horario:`, error });
      }

      await this.closeModal();
    },
    markAsNonWorkingDay() {
      // Alterna el valor de DIA_HABIL entre 0 (no hábil) y 1 (hábil)
      this.currentDay.DIA_HABIL = this.currentDay.DIA_HABIL === 1 ? 0 : 1;
      this.dia_laboral = this.currentDay.DIA_HABIL;

      if (this.currentIndex !== null) {
        this.$set(this.horarios, this.currentIndex, this.currentDay);
      }
    },
    formatTime(time) {
      // Asegura que el formato siempre sea HH:MM:SS
      if (time && time.includes(':')) {
        const parts = time.split(':');
        if (parts.length === 2) {
          // Si solo hay horas y minutos, añade segundos
          return `${parts[0]}:${parts[1]}:00`;
        } else if (parts.length === 3) {
          // Devuelve tal cual si ya tiene horas, minutos y segundos
          return `${parts[0]}:${parts[1]}:${parts[2]}`;
        }
      }
      return time; // Devuelve el tiempo tal cual si ya está correcto o no contiene ':'
    },
    displayTime(time) {
      // Muestra el tiempo en formato HH:MM
      if (time && time.includes(':')) {
        const parts = time.split(':');
        if (parts.length >= 2) {
          return `${parts[0]}:${parts[1]}`; // Retorna solo horas y minutos
        }
      }
      return time; // Devuelve el tiempo tal cual si ya está en HH:MM o en un formato no esperado
    },
    isTimeBefore(time1, time2) {
      const t1 = new Date(`1970-01-01T${time1}Z`);
      const t2 = new Date(`1970-01-01T${time2}Z`);
      return t1 <= t2;
    },
    async showAlert(opts) {
      await Swal.fire(opts);
    }
  },
  
});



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
        incrementarHora(hora) {
            if (hora !== '00:00:00') {
                let ultimaHoraObj = (hora).split(':');
                ultimaHoraObj[0] = (parseInt(ultimaHoraObj) + 1).toString();
                const ultimaHora =  ultimaHoraObj.join(':');
                return ultimaHora;
            } else {
                console.log('La hora es 00:00:00');
                return '00:00:00';
            }
        },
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

var appSearch = new Vue({
    el: '#vue-search',
    data: {
        fecha_inicial: null,
        fecha_final: null
    },
    mounted: function () {
             },
    methods: {
        buscar: async function () {
            if (this.validarFechas()) {
                app.getHorarios();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Fechas erroneas",
                    text: "Ha ingresado fechas erroneas",
                });
            }
        },
        validarFechas: function () {

            if ((this.fecha_inicial < this.fecha_final) || this.fecha_inicial === null || this.fecha_final === null || this.fecha_inicial === "" || this.fecha_final === "")
                return true;

            return false;
        }
    },
});

var app = new Vue({
    el: '#vue-content',
    data: {
        horarios_especiales: [],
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
        horario_editar: {},
        hoy: '',
        fechas_bloqueadas: [],
        rango: []
    },
    mounted: function () {

        this.getHorarios();

    },
    methods: {
        formatearHora: function(horaString) {
            let [horas, minutos] = horaString.split(':');
            return `${horas}:${minutos}`;
        },
        getHorarios: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?fecha_inicial=${appSearch.fecha_inicial}&fecha_final=${appSearch.fecha_final}`);
        
                console.log("Datos recibidos del servidor:", response.data);
        
                this.horarios_especiales = response.data;
        
                this.horarios_especiales = this.horarios_especiales.map((horario) => {
                    return {
                        ...horario,
                        DIA_HABIL_BLN: horario.DIA_HABIL == "1" ? true : false,
                        DIAS_SEMANA: this.obtenerRangoDiasSemana(horario.FECHA_INICIO, horario.FECHA_FIN),
                        MENSAJE: horario.MENSAJE || '' // Aseguramos que MENSAJE siempre tenga un valor
                    }
                });
        
                console.log("Horarios especiales procesados:", this.horarios_especiales);
            } catch (error) {
                console.error("Error al obtener horarios:", error);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudieron cargar los horarios especiales"
                });
            }
        },
        showModal: function (id) {
            this.horario_editar = {};
        
            this.horarios_especiales.map((horario) => {
                if (horario.ID == id) {
                    // Asegúrate de incluir todos los campos necesarios
                    this.horario_editar = {
                        ID: horario.ID,
                        DESCRIPCION: horario.DESCRIPCION || '',
                        MENSAJE: horario.MENSAJE || '',
                        FECHA_INICIO: horario.FECHA_INICIO,
                        FECHA_FIN: horario.FECHA_FIN,
                        HORA_INICIAL: horario.HORA_INICIAL,
                        HORA_FINAL: horario.HORA_FINAL,
                        DIA_HABIL: horario.DIA_HABIL,
                        DIA_HABIL_BLN: horario.DIA_HABIL == "1" ? true : false,
                        ULTIMA_HORA: horario.ULTIMA_HORA
                    };
                    console.log("Horario cargado para editar:", this.horario_editar);
                }
            });
        
            this.bloquearFechas();
            this.obtenerRango();
            this.limpiarBloqueadas();
        
            $('#modal-editar-horario-especial').modal('show');
        },
        deleteHorario: async function (id) {


            const response = await axios.delete(GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?id=${id}`);

            if (!(response.data[0])) {
                Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Los cambios no fueron guardados",
                });
            }

            Swal.fire("¡Completado!", response.data.message , "success");

             
            this.getHorarios();
            this.fechas_bloqueadas = [];

        },
        updateHorario: async function (id) {
            // Comprobar si la descripción está vacía
            if (!this.horario_editar.DESCRIPCION || !this.horario_editar.DESCRIPCION.trim()) {
              Swal.fire({
                icon: "warning",
                title: "Descripción requerida",
                text: "Por favor, ingresa una descripción antes de guardar.",
              });
              return;
            }
          
            // Generar mensaje sugerido con los datos actuales
            const mensajeSugerido = this.formatearMensaje(
                this.horario_editar.FECHA_INICIO,
                this.horario_editar.HORA_INICIAL,
                this.horario_editar.HORA_FINAL
            );

            // Comparar mensaje actual con el generado
            const mensajeActual = this.horario_editar.MENSAJE?.trim() || "";
            const mensajeGenerado = mensajeSugerido.trim();

            // Actualizar el mensaje con la nueva descripción y el horario
            if (mensajeActual === mensajeGenerado || mensajeActual === "") {
                this.horario_editar.MENSAJE = mensajeSugerido;
              } else {
            }
          
            if (!this.horario_editar.MENSAJE || !this.horario_editar.MENSAJE.trim()) {
              Swal.fire({
                icon: "warning",
                title: "Mensaje requerido",
                text: "Por favor, ingresa un mensaje antes de guardar.",
              });
              return;
            }
          
            $('#modal-editar-horario-especial').modal('hide');
            this.parsearEntradas();
            this.obtenerRango();
          
            // Agregamos un log para ver qué datos se están enviando
            console.log("Datos a enviar:", {
              id: id,
              horario: this.horario_editar
            });
          
            if (this.validarEntradas()) {
              if (!this.validarFechas()) {
                try {
                  // Asegúrate de que todos los campos necesarios estén incluidos
                  const datosAEnviar = {
                    ID: id,
                    DESCRIPCION: this.horario_editar.DESCRIPCION,
                    MENSAJE: this.horario_editar.MENSAJE,
                    FECHA_INICIO: this.horario_editar.FECHA_INICIO,
                    FECHA_FIN: this.horario_editar.FECHA_FIN,
                    HORA_INICIAL: this.horario_editar.HORA_INICIAL,
                    HORA_FINAL: this.horario_editar.HORA_FINAL,
                    DIA_HABIL: this.horario_editar.DIA_HABIL,
                    ULTIMA_HORA: this.horario_editar.ULTIMA_HORA
                  };
          
                  console.log("Datos formateados para enviar:", datosAEnviar);
          
                  let response = await axios.put(
                    GLOBAL_APISERVER + `/private/golfhub/horarios/especiales/?id=${id}`, 
                    datosAEnviar
                  );
          
                  console.log("Respuesta del servidor:", response.data);
          
                  if (response.data.response == "success") {
                    if(this.validarEntradas().band){
                      Swal.fire(this.validarEntradas().message);
                    } else {
                      Swal.fire("¡Completado!", "", "success");
                    }
                    $("#modal-editar-horario-especial").modal("hide");
          
                    await this.getHorarios(); // Agregamos await aquí
          
                    this.horario_editar = {};
          
                    return;
                  } else {
                    throw new Error("La respuesta no fue exitosa");
                  }
                } catch (error) {
                  console.error("Error al actualizar:", error);
                  Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Los cambios no fueron guardados. Detalles: " + error.message,
                  });
                }
              }
            }
        },
        formatearMensaje(fechaInicio, horaInicial, horaFinal) {
            const diaDelaSemana = this.obtenerDiaSemana(fechaInicio);
            const dia = this.obtenerDia(fechaInicio);
            const mes = this.obtenerMes(fechaInicio);
            const descripcion = this.horario_editar.DESCRIPCION.trim();
            return `El próximo ${diaDelaSemana} ${dia} de ${mes} ${descripcion} tendremos un horario de ${horaInicial} a ${horaFinal}`;
        },
        obtenerDia(fechaString) {
            const fecha = moment(fechaString);
            console.log(fecha);
            return fecha.date();
        },
        obtenerMes(fechaString) {
            moment.locale("es");
            const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            const fecha = moment(fechaString);
            return fecha.format("MMMM");
        },  
        obtenerDiaSemana(fechaString) {
            moment.locale("es");
            const diasSemana = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
            const fecha = moment(fechaString);
            return fecha.format("dddd");
        },
        showWarning: function (id) {
            Swal.fire({
                title: "¿Esta seguro de eliminar este elemento?",
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                denyButtonText: `Cancelar`
            }).then((result) => {
                if (result.isConfirmed) {
                    this.deleteHorario(id);
                } else if (result.isDenied) {
                    Swal.fire("Los cambios no fueron guardados", "", "info");
                }
            });
        },
        bloquearFechas: function () {

            this.horarios_especiales.forEach((horario) => {

                let fecha_inicio = horario.FECHA_INICIO;
                let fecha_fin = horario.FECHA_FIN;

                if (fecha_inicio != fecha_fin) {

                    let fecha = new Date(fecha_inicio);

                    var fecha1 = moment(fecha_inicio);
                    var fecha2 = moment(fecha_fin);

                    var diasDif = fecha2.diff(fecha1, 'days');


                    for (let i = 0; i < diasDif; i++) {

                        fecha.setDate(fecha.getDate() + 1);
                        let dia = String(fecha.getDate()).padStart(2, '0');
                        let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                        let anio = fecha.getFullYear();

                        this.fechas_bloqueadas.push(`${anio}-${mes}-${dia}`);
                    }

                    this.fechas_bloqueadas.push(fecha_fin);


                } else {

                    this.fechas_bloqueadas.push(fecha_inicio);
                }


            })

             
        },
        parsearEntradas: function () {
            // Mantener los datos existentes
            this.horario_editar = {
                ...this.horario_editar,
                ULTIMA_HORA: this.agregarUnaHora(this.horario_editar.HORA_FINAL),
                // Asegúrate de que el MENSAJE se mantenga
                MENSAJE: this.horario_editar.MENSAJE || ''
            };
        
            // parseos según el dia laboral 
            this.horario_editar.DIA_HABIL = this.horario_editar.DIA_HABIL_BLN == true ? "1" : "0";
            this.horario_editar.DIA_HABIL_STR = this.horario_editar.DIA_HABIL_BLN == true ? "Si" : "No";
        
            console.log("Datos después de parsear:", this.horario_editar);
        
            if (!this.horario_editar.DIA_HABIL_BLN) {
                this.horario_editar.HORA_INICIAL = "00:00:00";
                this.horario_editar.HORA_FINAL = "00:00:00";
                this.horario_editar.ULTIMA_HORA = "00:00:00";
            }
        },
        validarEntradas: function () {
            // Validar que el mensaje no esté vacío
            if (!this.horario_editar.MENSAJE || !this.horario_editar.MENSAJE.trim()) {
                Swal.fire({
                    icon: "error",
                    title: "Datos incorrectos",
                    text: "El mensaje no puede estar vacío",
                });
                return false;
            }
        
            if((this.horario_editar.HORA_INICIAL != "00:00:00" && this.horario_editar.HORA_FINAL != "00:00:00") || this.horario_editar.DIA_HABIL_BLN == false){
                if (this.horario_editar.FECHA_INICIO != "" && this.horario_editar.FECHA_FIN != "") {
                    if (this.horario_editar.FECHA_INICIO <= this.horario_editar.FECHA_FIN) {
                        if(this.horario_editar.DIA_HABIL_BLN == false){
                            return {
                                message: {
                                    icon: "warning",
                                    title: "Se ha seleccionado día inhabil",
                                    text: "Las horas no se guardan cuando es día inhabil, por default ambas son 00:00:00",
                                },
                                band: true
                            }
                        }
                        return true;
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Datos incorrectos",
                            text: "Las fechas son incorrectos",
                        });
                    }
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Datos incorrectos",
                        text: "Fechas no ingresadas",
                    });
                }
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Datos incorrectos",
                    text: "Las horas no coinciden con el dia laboral",
                });
            }
        },
        obtenerRango: function () {

            let rang = [];
            let fecha_inicio = this.horario_editar.FECHA_INICIO;
            let fecha_fin = this.horario_editar.FECHA_FIN;

             
            if (fecha_inicio != fecha_fin) {

                let fecha = new Date(fecha_inicio);

                var fecha1 = moment(fecha_inicio);
                var fecha2 = moment(fecha_fin);

                var diasDif = fecha2.diff(fecha1, 'days');


                for (let i = 0; i < diasDif; i++) {

                    fecha.setDate(fecha.getDate() + 1);
                    let dia = String(fecha.getDate()).padStart(2, '0');
                    let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                    let anio = fecha.getFullYear();

                     
                    rang.push(`${anio}-${mes}-${dia}`);
                }

                                 rang.push(fecha_fin);


            } else {
                rang.push(fecha_inicio);
            }

            this.rango = rang;
        },
        validarFechas: function () {

            const bandera = this.rango.some((fecha_nueva) =>
                this.fechas_bloqueadas.includes(fecha_nueva)
            );

                          
             

             
            if (bandera) {
                Swal.fire({
                    icon: "error",
                    title: "Ha ocurrido un error",
                    text: "Las fechas seleccionadas ya estan registradas",
                });
            }

            return bandera;
        },
        limpiarBloqueadas: function () {

            this.rango.forEach((fecha_editar) => {
                this.fechas_bloqueadas = this.fechas_bloqueadas.filter((fecha_bloqueada) => fecha_bloqueada !== fecha_editar);
            });

        },
        agregarUnaHora: function (horaString) {

            let [horas, minutos, segundos] = horaString.split(':').map(Number);
            

            let fecha = new Date();
            fecha.setHours(horas, minutos, segundos);
            
  
            fecha.setHours(fecha.getHours() + 1);
            
            let horasNuevas = String(fecha.getHours()).padStart(2, '0');
            let minutosNuevos = String(fecha.getMinutes()).padStart(2, '0');
            let segundosNuevos = String(fecha.getSeconds()).padStart(2, '0');
            
            return `${horasNuevas}:${minutosNuevos}:${segundosNuevos}`;
        },
        obtenerRangoDiasSemana: function (fecha_inicio, fecha_fin){

            let rango_dias = [];

            if (fecha_inicio != fecha_fin) {

                let fecha = new Date(fecha_inicio);

                var fecha1 = moment(fecha_inicio);
                var fecha2 = moment(fecha_fin);

                var diasDif = fecha2.diff(fecha1, 'days');


                for (let i = 0; i < diasDif; i++) {

                    fecha.setDate(fecha.getDate() + 1);
                    let dia = String(fecha.getDate()).padStart(2, '0');
                    let mes = String(fecha.getMonth() + 1).padStart(2, '0');
                    let anio = fecha.getFullYear();

                     
                    rango_dias.push(`${anio}-${mes}-${dia}`);
                }

                                 rango_dias.push(fecha_fin);


            } else {
                rango_dias.push(fecha_inicio);
            }

            diasSemana =["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];

            let diasSemanaHorario = []

            

            rango_dias.forEach((dia) => {
                date = new Date(dia)
                diaSemana = date.getUTCDay()
                console.log(diaSemana)
                diasSemanaHorario.push(diasSemana[diaSemana]);
            })

            return diasSemanaHorario;


        }
    }
})