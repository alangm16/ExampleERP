
const appVue = new Vue({
    el: '#vue-content',
    data: {
      infoReservacion: {NOMBRE:'', CORREO: '', TELEFONO: '', DIA: '', HORA: ''}
    },
    watch: {
    },
    async mounted() {
        this.crearCalendario();
    },
    methods: {
        crearCalendario: function()
        {
          let th = this;
          $('#calendario').fullCalendar({
            header: {
              left: 'prev,next today',
              center: 'title',
              right: 'month, agendaWeek, agendaDay'
            },
            defaultDate: moment.utc().format('YYYY-MM-DD'),
            editable: true,
            eventLimit: true,
            events: [
              /*{
                title: 'Llorar',
                start: '2023-03-06T07:00:00',
                end: '2023-03-06T08:00:00',
                descripcion: 'Se planea llorar hasta el cansancio'
              },
              {
                title: 'Revivir',
                start: '2023-03-06T08:00:00',
                end: '2023-03-06T09:30:00'
              },*/
              {
                title: 'Prueba datos al modal',
                start: '2023-03-09T12:30:00',
                allDay: false,
                dataReservacion : {NOMBRE:'Abraham A L', CORREO: 'abraham@ac.lo', TELEFONO: '7711068655', DIA: '2023-03-09', HORA: '10:00'}
              },

              {
                title: 'Prueba datos al modal 2',
                start: '2023-03-10T18:30:00',
                allDay: false,
                dataReservacion : {NOMBRE:'Otro gato jaja', CORREO: 'correo@domin.ext', TELEFONO: '0000000000', DIA: '2023-03-10', HORA: '18:00'}
              }
            ],
            eventClick: function(calEvent, jsEvent, view) {
              $('#reservationModal').modal('show');
              th.infoReservacion = calEvent.dataReservacion;
            }
          });
        },

    },
});