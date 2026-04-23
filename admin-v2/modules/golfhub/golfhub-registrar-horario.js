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
