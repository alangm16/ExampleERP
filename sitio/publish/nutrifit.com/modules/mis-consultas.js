axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
  el: '#vue-content',
  data: {
    usuario_id: null,
    consultas: [],
    paquete_consultas: [],
    usuario:{},
    entrenador:{},
    total_consultas: 0,
    consultas_id: null,
    isUser: true,
    ACTIVE_ACCESS_TOKEN: false,
    api: undefined,
    tokenClient: null,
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
    cupon: "",
    filtro: "canjear",
    table: "",
    cupones: new Map()
  },
  watch: {
    ACTIVE_ACCESS_TOKEN: {
      handler(val) {
        this.ACTIVE_ACCESS_TOKEN = val;
      },
      deep: true
    },
  },
  created() {
    this.api = gapi;
    if (!this.isUser) {
      this.handleClientLoad();
    }
  },
  mounted: async function () {
    let th = this;
    this.usuario_id = this.$el.getAttribute('data-id');
    await this.obtener_usuario();
    await this.obtener_entrenadores();
    if (!this.isUser) {
      this.obtener_entrenador();
    }
    setTimeout(() => {
      this.inicializar_carrusel();
    }, 300);

    $("#datatable-reservas").on("click", ".cupon_activo", function() {
      let lote = $(this)[0];
      th.cupon = $(lote).attr("key");
      console.log(th.cupones.has(th.cupon));
      if(th.cupones.has(th.cupon)) return;
      let modal = new bootstrap.Modal(document.getElementById('modalReservacion'), {
  keyboard: false
      })
      modal.show();
    });
    $("#datatable-reservas").on("click", ".btn_cupon", function() {
      let lote = $(this)[0];
      let cupon = $(lote).data("key2");
      let iElement = $(this).children("i")[0];
      let siblingElement = $(lote).next(".consulta_cupon");

      if (siblingElement.length === 0) {
        siblingElement = $(`<span class='consulta_cupon'>&nbsp;${cupon}</span>`);
        $(lote).after(siblingElement);
      } else {
        siblingElement.remove();
      }
      if (iElement.classList.contains("fa-eye")) {
        iElement.classList.remove("fa-eye")
        iElement.classList.add("fa-eye-slash");
      } else  {
        iElement.classList.remove("fa-eye-slash")
        iElement.classList.add("fa-eye");
      }
    });
  },
  methods: {  
    formatearFecha(fecha) {
      const opciones = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
      const fechaObj = new Date(`${fecha}T00:00:00.000-05:00`);
      fechaObj.setDate(fechaObj.getDate() + 1);
      const fechaFormateada = fechaObj.toLocaleDateString('es-ES', opciones);
      return fechaFormateada;
    },
    async obtener_usuario() {
      await axios
        .get(`${global_apiserver}/public/nutrifit/cliente_by_id_public/?id=` + this.usuario_id)
        .then(response => {
          if (response.data.message === "No se encuentran datos con estos parámetros") {
            this.isUser = false;
            return;
          }
          let res = response.data.data;
          this.isUser = true;
          this.usuario = res[0];
          this.consultas_id = res[0].ID; 
          this.obtener_consultas();
          this.obtener_consultas_paquete();
        });
    },
    obtener_consultas() {
      axios
        .get(`${global_apiserver}/public/nutrifit/consultas_by_id/?id=` + this.consultas_id)
        .then(response => {
          // console.log(response.data.data);
          let res = response.data.data;
          res.map((consulta) => {
          if (consulta.STATUS.split(' ').length > 1) {
            consulta.STATUS = consulta.STATUS.split(' ').join('-');
          }
          });
          this.consultas = res;
          this.total_consultas = this.consultas.length;
        });
    },
    obtener_consultas_paquete() {
      let th = this;
      axios
        .get(`${global_apiserver}/public/nutrifit/paquete/consultas_by_id/?id=` + this.consultas_id)
        .then(response => {
          let res = response.data.data;
          res.map((consulta) => {
            if (consulta.STATUS.split(' ').length > 1) consulta.STATUS = consulta.STATUS.split(' ').join('-');
            consulta.CANJEADO = (consulta.CUPON.toLowerCase() === "canjeado") ? true : false;
            consulta.showToken = false;
          });
          this.paquete_consultas = res;
          th.table = new DataTable('#datatable-reservas', {
            responsive: true,
            data: this.paquete_consultas,
            pageLength: 6,
            searching: true,
            columns: [
              { data: () => this.usuario.NOMBRE  },
              { data: (data, type, row, meta) => {
                let showToken = data.showToken;
                let cupon = data.CUPON;
                return `
                  <button type="button" class="btn_custom btn_cupon key="${meta.row}" data-key2="${cupon}">
                    <i class="fas fa-eye-slash"></i>
                  </button>`;
                }
              },
              { data: (data) => {
                  return `<p class="status-style2 ${data.STATUS}">${data.STATUS}</p>`;
                }
              },
              {
                data: 'CUPON', render: function (data, type, row) {
                  let status = row.STATUS;
                  if (status === "pagada") {
                    const cuponClass = row.CANJEADO ? 'cupon_canjeado' : 'cupon_activo';
                    return `<button type="button" class="btn_custom btn_canjear ${cuponClass}" key="${data}">${(row.CANJEADO ? 'Canjeado' : 'Canjear')}</button>`;
                  } else {
                    return `
                      <button type="button" class="btn_custom btn_sin-pagar">No disponible</button>`;
                  }
                }
              },
              {
                data: 'CUPON', render: function (data, type, row) {
                  if (row.STATUS === "pagada") {
                    return (row.CANJEADO) ? 'canjeado' : 'canjear';
                  } else {
                    return 'no disponible';            
                  }
                },
                visible: false
              }
            ],
            language: {
              processing:     "Procesando...",
              search:         "Buscar",
              lengthMenu:     "",
              // info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total",
              info:           "",
              infoEmpty:      "No se encontraron registros",
              infoFiltered:   "(Se encontraron _TOTAL_ registros)",
              infoPostFix:    "",
              loadingRecords: "Cargando Registros",
              zeroRecords:    "No se encontraron registros",
              emptyTable:     "No hay datos disponibles",
              aria: {
                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                sortDescending: ": Activar para ordenar la columna en orden descendente"
              },
              paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>'
              }
            },
          });
          $('#datatable-reservas').show();
          $(document).ready(function() {
            // Establecer el filtro por defecto
            let filtroPorDefecto = "canjear";
            th.table.search(filtroPorDefecto).draw();

            // Agregar el evento de cambio al elemento de filtrado
            $('#filtrar_reservaciones').on('change', function() {
              let filtro = $(this).val();
              th.table.search(filtro).draw();
            });
          });
        });
    },
    obtener_entrenador() {
      axios
        .get(`${global_apiserver}/public/nutrifit/entrenador_by_id_public/?id=` + this.usuario_id)
        .then(response => {
          let res = response.data.data;
          // console.log(res);
          this.entrenador = res[0];
          this.ACTIVE_ACCESS_TOKEN = (this.entrenador.ACTIVE_ACCESS_TOKEN == 1) ? true : false;
        });
    },
    actualizar_access_token(token, $refresh_token, active) {
        let post_data = {
          ACTIVE_ACCESS_TOKEN: active,
          ACCESS_TOKEN: token,
          REFRESH_TOKEN: $refresh_token,
          ID_USUARIO: this.usuario_id,
        }
        axios
          .post(`${global_apiserver}/public/nutrifit/update_access_token/`, post_data)
          .then(response => {
            // console.log(response);
            this.ACTIVE_ACCESS_TOKEN = (active == 1) ? true : false;
          })
          .catch(error => {
            console.log(error);
          })
    },
    handleClientLoad() {
      this.api.load('client:auth2', this.initializeGapiClient);
        this.tokenClient = google.accounts.oauth2.initTokenClient({
          client_id: CLIENT_ID,
          scope: SCOPES,
          callback: "",
        });
    },
    async initializeGapiClient() {
        await this.api.client.init({
          apiKey: API_KEY,
          discoveryDocs: DISCOVERY_DOC,
        });
    },
    authorizeAccess() {
      this.tokenClient.callback = async (resp) => {
          if (resp.error !== undefined) {
            throw resp;
        }
        const token = this.api.client.getToken();;
        console.log(token);
        this.actualizar_access_token(token.access_token, 1);
      };
      if (this.api.client.getToken() === null) {
          this.tokenClient.requestAccessToken({ prompt: "consent",access_type: "offline"  });
        } else {
          this.tokenClient.requestAccessToken({ prompt: "",access_type: "offline"  });
      }
    },
    revokeAccess() {
      let th = this;
      Swal.fire({
        title: "¿Está seguro de revocar los permisos?",
        html: `Con esta acción no se crearán eventos en su calendario. Asegúrese de quitar el acceso a su cuenta desde <a style="color: blue;" target="_blank" rel="noopener noreferrer" href="https://myaccount.google.com/permissions">Apps que pueden acceder a tu cuenta</a>`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Aceptar",
        confirmButtonColor: "2B78C0",
        cancelButtonText: "Cancelar",
        cancelButtonColor: "E74C3C"
      }).then(function (result) {
        th = th;
        if (result.value) {
          th.actualizar_access_token(null, null, 0);
        }
      });   
    },
    getAuthUrl() {
      axios
        .get(`${global_apiserver}/public/nutrifit/auth_url/`)
        .then(response => {
          // console.log(response);
          const auth_url = response.data.auth_url;
          window.location.href = auth_url;
        })
        .catch(error => {
          console.log(error);
        })
    },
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
    async obtener_entrenadores() {
      await axios
        .get(`${global_apiserver}/public/nutrifit/all_entrenadores/`)
        .then(async response => {
          // console.log("Desde entrenadores");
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
    async canjearReserva() {
      let post_data = {
        ID_ENTRENADOR: this.entrenadorSeleccionado,
        EMAIL_ENTRENADOR: this.datosEntrenador.EMAIL,
        COSTO_CITA: this.datosEntrenador.COSTO_CITA,
        FECHA: this.fechaElegida,
        HORARIO: this.horarioElegido,
        CUPON: this.cupon,
      }
      await axios
        .post(`${global_apiserver}/public/nutrifit/paquete/canjear_with_cupon/`, post_data)
        .then(async response => {
          let modalEl = document.getElementById('modalReservacion');
          let modal = bootstrap.Modal.getInstance(modalEl)
          modal.hide();
          if (response.data.response === "success") {
            let elemento = $('[key="' + this.cupon + '"]');
            this.cupones.set(this.cupon, 'cupon_canjeado');
            elemento.addClass('cupon_canjeado');
            elemento.removeClass('cupon_activo');
            elemento.text('Canjeado');
            this.handleClientLoad2();
            Swal.fire({
              title: "La reservación ha sido canjeada correctamente",
              icon: "success",
              showConfirmButton: false,
              position: "top-end",
              toast: true,
              timer: 2000, // Duración en milisegundos (3 segundos en este ejemplo)
              timerProgressBar: true,
            });
            return;
          } else {
            Swal.fire({
              title: "Ha ocurrido un error",
              icon: "error",
              showConfirmButton: false,
              position: "top-end",
              toast: true,
              timer: 2000, // Duración en milisegundos (3 segundos en este ejemplo)
              timerProgressBar: true,
            });
            return;
          }
        });
    },
    async handleClientLoad2() {
      await this.api.load('client', this.calendar_entrenador);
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
            // console.log(response);
            this.datosEntrenador.ACCESS_TOKEN = response.data.new_token.access_token;
          })
          .catch(error => {
            console.log(error);
          })
      this.api.client
        .init({
          apiKey: API_KEY,
          discoveryDocs: DISCOVERY_DOC,
        })
        .then(async () => {
          console.log("------------ Establecer token: " + this.datosEntrenador.ACCESS_TOKEN);
          this.api.client.setToken({ access_token: this.datosEntrenador.ACCESS_TOKEN });
          let horario;
          horario = this.horarioElegido.split(" - ");
          if (this.horarioElegido.includes("AM") || this.horarioElegido.includes("PM")) {
            horario[0] = this.formatear_hora_calendario(horario[0]);
            horario[1] = this.formatear_hora_calendario(horario[1]);
          }
          const event = {
            summary: "Evento Nutrifit",
            description: `Consulta con ${this.datosEntrenador.NOMBRE}`,
            start: {
              dateTime: `${this.fechaElegida}T${horario[0]}:00-06:00`,
              // dateTime: new Date(Date.UTC(2023, 4, 20, 14, 0, 0)).toISOString(),
              timeZone: "UTC",
            },
            end: {
              dateTime: `${this.fechaElegida}T${horario[1]}:00-06:00`,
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
              { email: this.usuario.EMAIL },
            ],
          };
          console.log(this.usuario.EMAIL);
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
    },
  }
});