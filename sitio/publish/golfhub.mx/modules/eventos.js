axios.defaults.headers.common['token'] = global_token;
var app = new Vue({
    el: '#vue-content',
    data: {
    calendario: null
    },
    async mounted () {
        let date = new Date();
        this.fecha_text = this.date = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " ";
       jQuery(document).ready(function() {
            app.calendarioInit();
            
        });
    },
        methods: {
        calendarioInit: function() {
    
            var calendarEl = document.getElementById('calendarioEl');
            app.calendario = new FullCalendar.Calendar(calendarEl, {
                themeSystem: 'bootstrap',

                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
            buttonText: {
                prev: '<',
                next: '>'
            },
                locale: 'es',
                nowIndicator: true,
                initialView: 'dayGridMonth',
                now: new Date(Date.now()),
                editable: false,
                dayMaxEventRows: 3,
                navLinks: true,

                eventContent: function(arg) {
                    return {
                        html: `
                            <div class="fc-event-title" style="
                                white-space: normal;
                                word-wrap: break-word;
                                line-height: 1.2;
                                padding: 2px;
                            ">
                                ${arg.event.title}
                            </div>
                        `
                    };
                },
                dayMaxEventRows: false, // Desactiva el límite de eventos por día
                height: 'auto',

                eventDidMount: async function(info) {
                    console.log(info);
                    tippy(info.el, {
                        content: info.event.title
                      });
                },

                //recupera los eventos desde la BD
                events: async function(info, successCallback, failureCallback) {

                    let start = info.start.toISOString().slice(0, 19).replace('T', ' ');
                    let end = info.end.toISOString().slice(0, 19).replace('T', ' ');
                    //console.log(`${start}-${end}`);
                    eventosDB = await app.getEventosRango(start, end);
                    //console.log(eventosDB);
                    if(eventosDB) {
                        let eventosAll = eventosDB.map(element => {

                            let inicio = app.convierteZonaHoraria(`${element.FECHA_INICIO}Z`);
                            //si fin es nulo, la duración por defecto es una hora
                            let fin = element.FECHA_FIN ? app.convierteZonaHoraria(`${element.FECHA_FIN}Z`) : moment(inicio).add(1, 'h').toDate();
                            let todoElDia = fin-inicio >= 24 * 3600 * 1000 ? true : false;

                            return {
                                id: element.ID,
                                title: element.TITULO,
                                start: inicio,
                                end: fin,
                                className: "fc-event-light fc-event-solid-primary",
                                allDay: todoElDia
                            }
                        });
                        successCallback(eventosAll);
                    }
                    else failureCallback();
                },

            });
    
            app.calendario.render();
        },
        getEventosRango: async function(start,end) {

            const response = await axios.get(global_apiserver + `/public/golfhub/eventos/no_borrados/rango/?start=${start}&end=${end}`);
            console.log(global_apiserver + `/public/calendario/eventos/no_borrados/rango/?start=${start}&end=${end}`);
            console.log(response.data.response );
            if(response.data.response === "success")
                return response.data.data;
            else return [];
        },
        //recibe string en UTC, devuelve la fecha en la zona horaria actual
        convierteZonaHoraria(fechaStr) {
            const zona = Intl.DateTimeFormat().resolvedOptions().timeZone;
            return new Date(new Date(fechaStr).toLocaleString("en-US", {timeZone: zona}));
        },
        
        formatear_fecha: function(fecha) {
            return moment(fecha).format('DD-MM-YYYY');
        },

},
});