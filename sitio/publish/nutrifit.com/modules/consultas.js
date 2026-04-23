axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
  el: '#vue-content',
  data: {
    entrenadores: [],
    entrenadorSeleccionado: null,
    fechaSeleccionado: null,
    datosEntrenador: [],
    horarios: [
      { DIA: 0, HORARIOS: [] },
      { DIA: 1, HORARIOS: [] },
      { DIA: 2, HORARIOS: [] },
      { DIA: 3, HORARIOS: [] },
      { DIA: 4, HORARIOS: [] },
      { DIA: 5, HORARIOS: [] },
      { DIA: 6, HORARIOS: [] },
    ],
    fechaElegida: "",
    horariosSeleccionables: [],
    horarioElegido: "0",
    // Actualizar resumen
    numero_consultas: 1,
    definir_consultas: [1],
    consulta_actual: 1,
    resumen: [],
    usuario_correo: "",
    usuario_nombre: "",
    usuario: {},
    api: undefined,
    selecciona_paquete: "0",
    isPaquete: false,
  },
  watch: {
    numero_consultas: {
      handler(val) {
        this.numero_consultas = val;
        if (this.isPaquete) {
          this.resumen = [];
          for (let i = 0; i < this.numero_consultas; i++){
            this.generar_consulta();
          }
          return;
        }
        this.definir_consultas = Array.from({ length: this.numero_consultas }, (_, i) => i + 1);
        if (val > this.resumen.length) {
          const diff = val - this.resumen.length;
          for (let i = 0; i < diff; i++){
            this.generar_consulta();
          }
        } else if (val < this.resumen.length) {
          const diff = this.resumen.length - val;
          this.resumen.splice(val, diff);
          this.consulta_actual = 1;
        }
        
      },
      deep: true
    },
    consulta_actual: {
      handler(val) {
        let resumenFecha = this.resumen[val - 1].FECHA;
        let resumenHorario = this.resumen[val - 1].HORARIO;
        this.entrenadorSeleccionado = this.resumen[val - 1].ID;
        // console.log(resumenHorario);
        if (resumenFecha !== "dd-mm-aaaa") this.fechaElegida = resumenFecha;
        this.horarioElegido = (resumenHorario === "00:00 - 00:00") ? "0" : resumenHorario;
      },
      deep: true
    },
    fechaElegida: {
      handler(val) {
        // console.log(val);
        if (val != null) {
          this.fechaElegida = val;
          this.resumen[this.consulta_actual - 1].FECHA = val;
          this.resumen[this.consulta_actual - 1].FECHA_FORMATEADA = (val !== "aaaa-mm-dd") ?
            this.formatearFecha(val) : val;
        }
      },
      deep: true
    },
    horarioElegido: {
      handler(val) {
        // console.log(val);
        if (val != null) {
          this.resumen[this.consulta_actual - 1].HORARIO = (val !== "0") ? val : "00:00 - 00:00";
        }
      },
      deep: true
    },
    usuario_correo: {
      handler(val) {
        let timer;
        clearTimeout(timer);
        timer = setTimeout(() => {
          this.usuario.CORREO = val;
          // this.usuario_correo = val;
          // console.log(val);
          this.buscar_cliente();
        }, 500);
      },
      deep: true,
    },
    selecciona_paquete: {
      handler(val) {
        console.log(val);
        if (val == 0) {
          this.numero_consultas = 1;
          this.isPaquete = false;
          setTimeout(() => {
            this.inicializar_carrusel();
          }, 300);
        }
        if (val == 1) {
          this.numero_consultas = 3;
          this.isPaquete = true;
        }
        // console.log(this.resumen);
      },
      deep: true,
    }
  },
  created() {
    this.api = gapi;
    // this.handleClientLoad();
  },
  mounted: async function () {
    await this.obtener_entrenadores();
    await this.generar_consulta();
    this.usuario_correo = this.$el.getAttribute('data-email');
    // Se inicializa el carrusel de entrenadores desde el mounted para que los estilos se carguen correctamente
    setTimeout(async () => {
      
      await this.inicializar_carrusel();
    }, 300);
  },
  methods: {
    async inicializar_carrusel() {
      await $('.coachs-slides').owlCarousel({
        loop: true,
        nav: true,
        dots: false,
        smartSpeed: 500,
        margin: 30,
        autoplayHoverPause: true,
        autoplay: false,
        navText: [
          "<i class='flaticon-left-arrow'></i>",
          "<i class='flaticon-right-arrow'></i>"
        ],
        responsive: {
          0: {
            items: 1
          },
          576: {
            items: 1
          },
          768: {
            items: 2
          },
          1200: {
            items: 3
          }
        }
      });
    },
    formatearFecha(fecha) {
      const opciones = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
      const fechaObj = new Date(`${fecha}T00:00:00.000-05:00`);
      fechaObj.setDate(fechaObj.getDate() + 1);
      const fechaFormateada = fechaObj.toLocaleDateString('es-ES', opciones);
      return fechaFormateada;
    },
    generar_consulta() {
      const cita = {
        "ID": (this.isPaquete) ? null :this.datosEntrenador.ID,
        "NOMBRE": (this.isPaquete) ? "Sin especificar" : this.datosEntrenador.NOMBRE,
        "FECHA": "aaaa-mm-dd",
        "FECHA_FORMATEADA": "aaaa-mm-dd",
        "HORARIO": "00:00 - 00:00",
        "COSTO": (this.isPaquete) ? 0 : this.datosEntrenador.COSTO_CITA,
        "EMAIL_ENTRENADOR": (this.isPaquete) ? "" : this.datosEntrenador.EMAIL
      }
      this.resumen.push(cita);
    },
    changeTab(id) {
      const agendar = document.getElementById("agendar-consulta-tab");
      const misdatos = document.getElementById("mis-datos-tab");
      const pago = document.getElementById("pago-tab");
      // SIGUIENTE
      if (id == 1) {
        const index = this.resumen.findIndex(res => res.FECHA === "aaaa-mm-dd" || res.HORARIO === "00:00 - 00:00");
        if (index !== -1 && !this.isPaquete) {
          toastr.warning(`Por favor selecciona una fecha y un horario para la consulta ${index + 1}`);
          return;
        }
        this.buscar_cliente();
        misdatos.click();
      }
      if (id == 2) {

        const isLoging = this.$el.getAttribute('user-loging');

        console.log(isLoging);

        if (!this.usuario.CORREO || !this.usuario_nombre || !this.usuario.TELEFONO) {
          toastr.warning(`Proporciona un nombre, correo y telefono`);
          return;
        }

        if(this.isPaquete && isLoging !== "true"){
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Para continuar con el pago es necesario tener una cuenta y haber iniciado session',
          });
          return
        }
        this.guardar_consultas();
        // pago.click();
      }
      if (id == 3) {
        // this.guardar_consultas();
      };
      // ANTERIOR
      if (id == -1) agendar.click();
      if (id == -2) misdatos.click();
    },
    async obtener_entrenadores() {
      await axios
        .get(`${global_apiserver}/public/nutrifit/all_entrenadores/`)
        .then(async response => {
          // console.log(response.data.data);
          this.entrenadores = response.data.data;
          this.entrenadorSeleccionado = response.data.data[0].ID;
          // console.log(this.entrenadorSeleccionado);
          this.datosEntrenador = this.entrenadores.find(
            instructor => instructor.ID === this.entrenadorSeleccionado);
          await this.crearDatePicker();
        });
    },
    async seleccionar_entrenador(id) {
      this.entrenadorSeleccionado = id;
      this.datosEntrenador = this.entrenadores.find(instructor => instructor.ID === id);
      // --------- Actualizar resumen -----------
      const resumenActual = this.resumen[this.consulta_actual - 1];
      resumenActual.NOMBRE = this.datosEntrenador.NOMBRE;
      resumenActual.ID = this.datosEntrenador.ID;
      resumenActual.EMAIL_ENTRENADOR = this.datosEntrenador.EMAIL;
      resumenActual.COSTO = this.datosEntrenador.COSTO_CITA;
      this.horarioElegido = "0";
      this.fechaElegida = null;
      this.horariosSeleccionables = [];
      // console.log(this.datosEntrenador.ACCESS_TOKEN);
      await this.crearDatePicker();
    },
    obtenerIndiceDia(dia) {
      const diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
      return diasSemana.indexOf(dia);
    },
    crearDatePicker: async function () {
      let th = this;
      let horariosDisponibles = JSON.parse(th.datosEntrenador.HORARIOS_DISPONIBLES),
        duracion_citas = parseInt(th.datosEntrenador.DURACION_CITAS);
      let dias_disponibles = horariosDisponibles.map(function (horario) {
        return th.obtenerIndiceDia(horario.DIA);
      });
      th.generar_horarios(horariosDisponibles, duracion_citas);

      var fechasRestringidas = JSON.parse(th.datosEntrenador.FECHAS_DESHABILITADAS);
      $(document).ready(function () {
        $("#fecha").datepicker("destroy");
        $("#fecha").datepicker({
          minDate: 0,
          beforeShowDay: function (date) {
            var dia = date.getDay();
            var fecha = $.datepicker.formatDate("yy/mm/dd", date);
            // Restringir fines de semana
            if (dias_disponibles.indexOf(dia) === -1) {
              return [false];
            }
            // Restringir fechas específicas
            for (var i = 0; i < fechasRestringidas.length; i++) {
              if (fecha === fechasRestringidas[i].FECHA.replace(/-/g, "/")) {
                return [false];
              }
            }
            // Permitir todas las demás fechas
            return [true];
          },
          onSelect: function (dateText, inst) {
            var date = new Date(dateText);
            var dia = date.getDay();
            th.fechaElegida = (date.toISOString().slice(0, 10));
            // console.log(th.fechaElegida);
            const fecha = new Date(th.fechaElegida);
            const hoy = new Date(Date.now());
            const anioHoy = hoy.getUTCFullYear();
            const mesHoy = hoy.getUTCMonth() + 1;
            const diaHoy = hoy.getUTCDate();
            const anioFecha = fecha.getUTCFullYear();
            const mesFecha = fecha.getUTCMonth() + 1;
            const diaFecha = fecha.getUTCDate();

            // Comparar las fechas
            if (anioHoy === anioFecha && mesHoy === mesFecha && diaHoy === diaFecha) {
              th.generar_horarios(horariosDisponibles, duracion_citas, hoy.getHours() + 1);
            } else {
              th.generar_horarios(horariosDisponibles, duracion_citas);
            }
            const horariosEncontrados = th.horarios.find((horario) => horario.DIA == dia);
            // console.log(horariosEncontrados);
            th.horariosSeleccionables = horariosEncontrados ? horariosEncontrados.HORARIOS : [];
            th.horarioElegido = th.horariosSeleccionables[0];
          },
          // maxDate: ("+"+th.datosEntrenador.DIAS_ADELANTE+"d")
        });
  
        $('head').append(`<style>
          .ui-datepicker-header{ 
            background-color: #2CC3B1 !important;
            color: white !important;
          }
  
          .ui-state-default.ui-state-highlight{
            background-color: #2CC3B1 !important;
            color: white !important;
          }
        
          .ui-datepicker-unselectable{
            background-color: #212529 !important;
          }
  
          .ui-state-default{
            background-color: #2CC3B1 !important;
            color:#000!important;
            font-weight: 600!important;
            border: 1px solid #2CC3B1 !important;
            text-align: center!important;
          }
  
          .ui-state-hover{
            background-color: #fe5642 !important;
          }
        </style>`);
        $("#fecha").on("click", function (event) {
          event.preventDefault();
        });
  
        $("#fecha").attr("readonly", true);
      });
    },
    agregar_horarios(index, horario, th, intervaloTiempo, h_inicio) {
      var horaInicial;
      if (h_inicio != 0) {
        horaInicial = new Date(`2000-01-01T${h_inicio}:00`);
      } else {
        horaInicial = new Date(`2000-01-01T${horario.INICIO}:00`);
      }
      const horaMaxima = new Date(`2000-01-01T${horario.FIN}:00`);
      while (horaInicial.getTime() + intervaloTiempo * 60 * 1000 <= horaMaxima.getTime()) {
        let horaPrevia = horaInicial.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        horaInicial.setMinutes(horaInicial.getMinutes() + intervaloTiempo);
        th.horarios[index].HORARIOS.push(horaPrevia + " - " + horaInicial.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));
      }
    },
    generar_horarios(horariosPorDia, intervaloTiempo, h_inicio = 0) {
      let th = this;
      let indexDia = -1;
      horariosPorDia.map(horario => {
        th.horarios.map((dia, index) => {
          let dat = th.obtenerIndiceDia(horario.DIA);
          if (dat == dia.DIA) {
            if (indexDia === index) {
              // si el índice del día coincide, entonces solo agrega los nuevos horarios
              this.agregar_horarios(index, horario, th, intervaloTiempo, h_inicio);
            } else {
              // si no, entonces vacía el arreglo y agrega los nuevos horarios
              th.horarios[index].HORARIOS = [];
              this.agregar_horarios(index, horario, th, intervaloTiempo, h_inicio);
              indexDia = index;
            }
            return true;
          }
        });
      });
      // console.log(this.horarios);
    },
    buscar_cliente() {
      // console.log(this.usuario_correo);
      axios
        .get(`${global_apiserver}/public/nutrifit/cliente_by_email/?email=` + this.usuario_correo)
        .then(response => {
          console.log(response.data.data);
          let res = response.data.data
          if (res === undefined) {
            this.usuario_nombre = null;
            this.usuario.ID = null;
            this.usuario.TELEFONO = null;
            return;
          }
          this.usuario_nombre = res[0].NOMBRE;
          this.usuario.TELEFONO = res[0].TELEFONO;
          this.usuario.ID = res[0].ID;
          // toastr.success(`Datos de usuario recuperados.`);
        });
    },
    guardar_consultas() {
      let post_data = {
          NOMBRE: this.usuario_nombre,
          EMAIL_CLIENTE: this.usuario.CORREO,
          TELEFONO_CLIENTE: this.usuario.TELEFONO,
          ID_CLIENTE: this.usuario.ID,
          CONSULTAS: this.resumen,
          PAQUETE: (this.isPaquete) ? true : false
        }
        // console.log(post_data);
        axios
          .post(`${global_apiserver}/public/nutrifit/consultas/`, post_data)
          .then(response => {
            console.log(response);
            console.log(response.data);
            const arrId = response.data.IDS;
            const ids = JSON.stringify(arrId);
            if(response.data.response === "error"){
              return toastr.error(response.data.message);  
            } else if(response.data.response === "warning") {
              return toastr.warning(response.data.message);  
            }  
            // this.calendar_entrenador();
            // Encriptamos los parámetros para no mandar todos por la URL en caso de que el usuario reserve más de dos consultas
            const datos = arrId?.length > 1 ? arrId.join("_") : arrId[0].toString();
            const llave = 42;
            const datosEncriptados = this.encryptData(datos, llave);
            console.log(datosEncriptados);
            this.handleClientLoad();
            Swal.fire({
                    title: "¡Excelente!",
                    text: "Redireccionando al pago.",
                    icon: "success",
                    showCancelButton: false,
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "2B78C0",
                }).then(function(result) {
                  if (result.value) {
                      // const parameters
                      localStorage.setItem("NUTRIFIT_IDS", ids);
                      window.location.href = `./pago?orden=${datosEncriptados}`;
                    }
                });
          })
          .catch(error => {
            console.log(error);
          })
    },
    handleClientLoad() {
      this.api.load('client', this.calendar_entrenador);
    },
    formatear_hora_calendario(data) {
      if (data.includes("AM")) {
        data = data.replace(" AM", "");
      } else if (data.includes("PM")) {
        data = data.replace(" PM", "");
        const [hora, minutos] = data.split(":");
        let hora24 = parseInt(hora) + (hora === "12" ? 0 : 12);
        data = `${hora24}:${minutos}`;
      }
      return data;
    },
    calendar_entrenador() {
      axios
          .get(`${global_apiserver}/public/nutrifit/access_token_expired/?access_token=${this.datosEntrenador.ACCESS_TOKEN}&id_entrenador=${this.datosEntrenador.ID}`)
          .then(response => {
            console.log(response);
            console.log(response.data);
            this.datosEntrenador.ACCESS_TOKEN = response.data.new_token.access_token;
          })
          .catch(error => {
            console.log(error);
          })
      this.api.client
        .init({
          apiKey: "AIzaSyCJRdu4hU8U4EsuvcA1X1kQ6UgOADQdVag",
          discoveryDocs: DISCOVERY_DOC,
        })
        .then(() => {
          console.log("------------ Establecer token: " + this.datosEntrenador.ACCESS_TOKEN);
          this.api.client.setToken({ access_token: this.datosEntrenador.ACCESS_TOKEN });
          this.resumen.forEach(async item => {
            let horario;
            // item.HORARIO = "11:00 AM - 01:00 PM";
            horario = item.HORARIO.split(" - ");
            if (item.HORARIO.includes("AM") || item.HORARIO.includes("PM")) {
              horario[0] = this.formatear_hora_calendario(horario[0]);
              horario[1] = this.formatear_hora_calendario(horario[1]);
            }
            // console.log(horario[0]);
            // console.log(horario[1]);
            const event = {
              summary: "Evento Nutrifit",
              description: `Consulta con ${item.NOMBRE}`,
              start: {
                dateTime: `${item.FECHA}T${horario[0]}:00-06:00`,
                // dateTime: new Date(Date.UTC(2023, 4, 20, 14, 0, 0)).toISOString(),
                timeZone: "UTC",
              },
              end: {
                dateTime: `${item.FECHA}T${horario[1]}:00-06:00`,
                // dateTime: new Date(Date.UTC(2023, 4, 20, 15, 0, 0)).toISOString(),
                timeZone: "UTC",
              },
              colorId: '9',
              reminders: {
                useDefault: false,
                overrides: [
                  { method: 'email', 'minutes': 40},
                  { method: 'popup', minutes: 30 } // Recordatorio de 30 minutos antes del evento
                ]
              },
              attendees: [
                { email: this.usuario_correo },
              ],
            };
            try {
              await this.api.client.calendar.events.insert({
                calendarId: "primary", // ID del calendario donde se creará el evento
                resource: event,
              });
              console.log("Create Event");
            } catch (err) {
              console.log(err);
              // console.error("Error creating event: " + err);
            }
          });
        });
    },
    encryptData(data) {
      let encryptedData = btoa(data);
      return encryptedData;
    }
  }
});