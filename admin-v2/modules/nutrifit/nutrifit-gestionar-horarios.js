axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let vue_app = new Vue({
  el: '#vue-content',
  data: {
    id_instructor: null,
    diasSemana: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
    tiemposEntreCitas: [
      { TEXTO: "15 min", TIEMPO: "15" },
      { TEXTO: "30 min", TIEMPO: "30" },
      { TEXTO: "45 min", TIEMPO: "45" },
      { TEXTO: "1 horas", TIEMPO: "60" },
      { TEXTO: "1.5 horas", TIEMPO: "90" },
      { TEXTO: "2 horas", TIEMPO: "120" }
    ],
    id: null,
    horarios: [{ DIA: "Lunes", INICIO: "00:00", FIN: "12:00" }],
    fechasDeshabilitadas: [],
    duracionEntreCitas: {TEXTO: "15 min", TIEMPO: "15"},
    instructor: { NOMBRE: "", PROFESION: "", EDAD: "", FOTO: "assets/media/clever/no-image.png" },
    camposIncorrectos: false,
  },
  watch: {
    horarios: {
      handler(val){
        this.validarHorarios(val);
      },
      deep: true
    },
    duracionEntreCitas: {
      handler(val){
        this.validarDuracionEntreCitas(val);
      },
      deep: true
    },
    fechasDeshabilitadas: {
      handler(val) {
        if (val.length > 1) {
          // VALIDAR FECHAS DESHABILITADAS REPETIDOS
          const fechas = val.map(el => el.FECHA);
          const setFechas = new Set(fechas);
          if (fechas.length !== setFechas.size) {
            this.camposIncorrectos = true;
            return toastr.warning(`Parece que hay fechas deshabilitadas repetidos.`); 
          } 
          this.camposIncorrectos = false;
        }
        
      },
      deep: true
    }
  },
  mounted: async function() {
    if(!id_instructor) {
      window.location.href = "?view=nutrifit-instructores&menu=nutrifit-instructores";
    }
    this.id_instructor = id_instructor;
    this.obtenerInstructor();
  },
  methods: {
    addHorario () {
      this.horarios.push({ DIA: "Lunes", INICIO: "00:00", FIN: "12:00" });
      console.log(this.horarios);
    },
    quitarHorario(indexHorario){
      this.horarios.splice(indexHorario, 1);
    },
    agregarFechaDeshabilitada(){
      this.fechasDeshabilitadas.push({FECHA: "2023-01-01"});
    },
    quitarFechaDeshabilitada(indexFechaFeriada){
      this.fechasDeshabilitadas.splice(indexFechaFeriada, 1);
    },
    obtenerInstructor() {
      axios
      .get( GLOBAL_APISERVER + "/private/nutrifit/instructor/?id="+this.id_instructor)
      .then(response => {
        if (response.data.response === "error") return;
        // console.log(response.data.data[0]);
        let { NOMBRE, EMAIL, FOTO, INFORMACION, HORARIOS_DISPONIBLES, FECHAS_DESHABILITADAS, DURACION_CITAS } = response.data.data[0];
        this.instructor.NOMBRE = NOMBRE;
        this.instructor.EMAIL = EMAIL;
        this.instructor.INFORMACION = INFORMACION;
        this.instructor.FOTO = `${GLOBAL_PUBLIC_REPO}/${FOTO}`;
        this.duracionEntreCitas = DURACION_CITAS >= 60 ?
          {TEXTO: (Number.isInteger(parseFloat(DURACION_CITAS / 60)) ?
            parseInt(DURACION_CITAS / 60) :
            parseFloat(DURACION_CITAS / 60).toFixed(1)) + " horas", TIEMPO: DURACION_CITAS
          } :
          {TEXTO: DURACION_CITAS + " min",TIEMPO: DURACION_CITAS};
        if (HORARIOS_DISPONIBLES !== "[]") {
          this.horarios = JSON.parse(HORARIOS_DISPONIBLES);
        }
        if (FECHAS_DESHABILITADAS !== "[]") {
          this.fechasDeshabilitadas = JSON.parse(FECHAS_DESHABILITADAS);
        }
      })
      .catch(error => {
        console.log(error);
      });
    },
    guardar_horarios: async function () {
      let post_data = {
        HORARIOS_DISPONIBLES: JSON.stringify(this.horarios),
        FECHAS_DESHABILITADAS: JSON.stringify(this.fechasDeshabilitadas),
        DURACION_CITAS: parseInt(this.duracionEntreCitas.TIEMPO),
        ID: this.id_instructor,
      };
      axios
      .put(GLOBAL_APISERVER + "/private/nutrifit/horarios_instructor/", post_data)
      .then(response => {
        // console.log(response);
        if(response.data.response === "error"){
          // return toastr.error(response.data.message);  
          Swal.fire("¡Error inesperado!","Hubo un problema al realizar la actualización, contacta con el administrador del sistema.", "success");
        } else if(response.data.response === "warning") {
          Swal.fire("¡Error inesperado!","Hubo un problema al realizar la actualización, contacta con el administrador del sistema.", "success");
          // return toastr.warning(response.data.message);  
        }  
        Swal.fire("¡Actualización correcta!","Todos los horarios y fechas deshabilitadas fueron guardadas exitosamente", "success");
        location.reload();
      })
      .catch(error => {
        console.log(error);
      })
    },
    calcularHoraRecomendable(inicio, fin, tiempo) {
      // CALCULAR LA HORA RECOMENDABLE FINAL Y PRÓXIMA PARA UNA CITA
      const inicioEnMinutos = parseInt(inicio.split(":")[0]) * 60 + parseInt(inicio.split(":")[1]);
      const finEnMinutos = parseInt(fin.split(":")[0]) * 60 + parseInt(fin.split(":")[1]);
      const tiempoEnMinutos = finEnMinutos - inicioEnMinutos;
      const citasPosibles = Math.floor(tiempoEnMinutos / tiempo);
      const horaFinal = inicioEnMinutos + citasPosibles * tiempo;
      const horaFin = `${Math.floor(horaFinal / 60).toString().padStart(2, "0")}:${(horaFinal % 60).toString().padStart(2, "0")}`;
      const horaFinProximo = inicioEnMinutos + tiempo;
      const finProximo = `${Math.floor(horaFinProximo / 60).toString().padStart(2, "0")}:${(horaFinProximo % 60).toString().padStart(2, "0")}`;
      return [horaFin, finProximo]
    },
    validarDuracionEntreCitas(val) {
      // CUANDO SE CAMBIA LA DURACIÓN ACTUALIZAR LAS HORAS FINALES DE LOS HORARIOS
      this.horarios.forEach(horario => {
        const dia = horario.DIA, inicio = horario.INICIO, fin = horario.FIN;
        const tiempo = parseInt(val.TIEMPO);
        const horaFin = this.calcularHoraRecomendable(inicio, fin, tiempo);
        if (fin !== horaFin[0]) {
          horario.FIN = horaFin[0];
          return toastr.warning(`La hora final recomendable para el ${dia} es ${horaFin[0]}`);  
        }
      });
    },
    validarHorarios(val) {
      val.forEach(horario => {
        const dia = horario.DIA, inicio = horario.INICIO, fin = horario.FIN;
        const tiempo = parseInt(this.duracionEntreCitas.TIEMPO);
        const horaFin = this.calcularHoraRecomendable(inicio, fin, tiempo);
        // DETECTAR CUANDO LA HORA FINAL ES ANTES DE LA HORA DE INICIO
        if (inicio >= fin) {
          horario.FIN = horaFin[1];
          return toastr.warning(`La hora fin no puede ser menor o igual a la hora de inicio`);
          // continue;
        } 
        // DETECTAR CUANDO LA HORA FINAL NO COINCIDA CON LA DURACIÓN DE CITAS
        if (fin !== horaFin[0]) {
          horario.FIN = horaFin[0];
          return toastr.warning(`La hora final recomendada para el dia ${dia} es ${horaFin[0]}`);
        }
      });
    },
  },
  beforeDestroy() {
    this.id_instructor = null;
    delete this.id_instructor;
  },
})

