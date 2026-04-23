axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-app',
    data:
    {
        calendario: null,
    },
    async mounted()
    {
        jQuery(document).ready(function()
        {
            app.calendarioInit();
        });
    },
    methods:
    {
         calendarioInit: function()
        {
            var calendar_el = document.getElementById('calendarioEl');
            app.calendario = new FullCalendar.Calendar(calendar_el,
            {
                themeSystem: 'standard',
                headerToolbar:
                {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,timeGridDay'
                },

                locale: 'es',
                fixedWeekCount: false,
                nowIndicator: true,
                initialView: 'dayGridMonth',
                contentHeight:'auto',
                now: new Date(Date.now()),
                editable: false,
                dayMaxEventRows: 3,
                navLinks: true,
                eventClick: function(info)
                {
                    $("#myModal").modal("show");
                    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                    const numeroDia = dias[new Date(info.event.start).getDay()];
                    const formatoFecha = (current_datetime) =>
                    {
                        let formatted_date = dias[new Date(info.event.start).getDay()] + " " + ('0' + current_datetime.getDate()).slice(-2).toString() + " de " + (meses[current_datetime.getMonth()]) + " del " + current_datetime.getFullYear();
                        return formatted_date;
                    }
                    const formatoHora = (current_datetime) =>
                    {
                        let formatted_date = ('0' + current_datetime.getHours()).slice(-2).toString() + ":" + ('0' + current_datetime.getMinutes()).slice(-2).toString() + ":" + ('0' + current_datetime.getSeconds()).slice(-2).toString();
                        return formatted_date;
                    }
                    const formatoFechaGoogle = (current_datetime) =>
                    {
                        let formatted_date = current_datetime.getFullYear() + "" +
                            ('0' + current_datetime.getMonth()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getDate()).slice(-2).toString() + "T" +
                            ('0' + current_datetime.getHours()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getMinutes()).slice(-2).toString() + "" +
                            ('0' + current_datetime.getSeconds()).slice(-2).toString();
                        return formatted_date;
                    }
    
                    document.getElementById('evento').innerHTML = info.event.title;
                    document.getElementById('fecha').innerHTML = formatoFecha(info.event.start);
                    document.getElementById('hora').innerHTML = formatoHora(info.event.start) + " - " + formatoHora(info.event.end);
                    document.getElementById("google").href = "https://calendar.google.com/calendar/u/0/r/eventedit?text=" +
                        encodeURIComponent(info.event.title) + "&dates=" +
                        formatoFechaGoogle(info.event.start) + "/" +
                        formatoFechaGoogle(info.event.end) + "&details=&location=Plataforma%20Food%20For%20Life&trp=false&sprop=&sprop=name:";
                },

                eventDidMount: async function(info)
                {
                    tippy(info.el,
                    {
                        content: info.event.title
                    });
                },

                events: async function(info, successCallback, failureCallback)
                {
                    let start = info.start.toISOString().slice(0, 19).replace('T', ' ');
                    let end = info.end.toISOString().slice(0, 19).replace('T', ' ');
                    eventosDB = await app.getEventosRango(start, end);
        
                    if(eventosDB)
                    {
                        let eventosAll = eventosDB.map(element =>
                        {
                            let inicio = app.convierteZonaHoraria(`${element.FECHA_INICIO}Z`);
                            //si fin es nulo, la duración por defecto es una hora
                            let fin = element.FECHA_FIN ? app.convierteZonaHoraria(`${element.FECHA_FIN}Z`) : moment(inicio).add(1, 'h').toDate();
                            let todoElDia = fin - inicio >= 24 * 3600 * 1000 ? true : false;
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

        getEventosRango: async function(start, end)
        {
            const response = await axios.get(global_apiserver + `/public/webinars/eventos/no_borrados/rango/?start=${start}&end=${end}`);
            if(response.data.response === "success")
                return response.data.data;
            else return [];
        },

        convierteZonaHoraria(fechaStr)
        {
            const zona = Intl.DateTimeFormat().resolvedOptions().timeZone;
            return new Date(new Date(fechaStr).toLocaleString("en-US",
            {
                timeZone: zona
            }));
        },
    }
});