axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app_calendario_subheader = new Vue({
    el: '#caler-calendario-subheader',
    data: {
        selected_view: 'monthly',
        month_year: '',
        week_range: '',
        year: new Date().getFullYear()
    },
    methods: {
        change_view: function (v) {
            app_calendario.selected_view = v;
            app_calendario.update_view();
        },
        change_month: function (n) {
            app_calendario.current_date.setMonth(app_calendario.current_date.getMonth() + n);
            app_calendario.update_view();
        },
        change_week: function (n) {
            app_calendario.current_date.setDate(app_calendario.current_date.getDate() + n * 7);
            app_calendario.update_view();
        },
        change_year: function (n) {
            app_calendario.current_date.setFullYear(app_calendario.current_date.getFullYear() + n);

            this.year = app_calendario.current_date.getFullYear();

            if (app_calendario.selected_view === 'yearly') {
                app_calendario.load_events();
            } else {
                app_calendario.update_view();
            }
        }
    }
});

var app_calendario = new Vue({
    el: '#caler-calendario-app',
    data: {
        selected_view: 'monthly',
        days_of_week: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
        month_year: '',
        week_range: '',
        calendar_days: [],
        all_events: [],
        raw_events: [],
        events: [],
        selected_horarios: [],
        selected_asistencias: [],
        modal_event: null,
        current_date: new Date(),
        year: new Date().getFullYear(),
        monthly_weeks: []
    },
    computed: {
        total_regular: function () {
            return this.all_events.filter(function (e) { return e.modalidad === 'Regular'; }).length;
        },
        total_sabatino: function () {
            return this.all_events.filter(function (e) { return e.modalidad === 'Sabatino'; }).length;
        },
        total_corto: function () {
            return this.all_events.filter(function (e) { return !e.modalidad || e.modalidad === 'Corto'; }).length;
        },
        total_presencial: function () {
            return this.all_events.filter(function (e) { return e.asistencia === 'PRESENCIAL'; }).length;
        },
        total_sincrono: function () {
            return this.all_events.filter(function (e) { return e.asistencia === 'SINCRONO'; }).length;
        },
        upcoming_events: function () {
            var today = new Date();
            today.setHours(0, 0, 0, 0);

            // Agrupar eventos por curso (usando el ID del curso)
            var courses_map = {};

            this.raw_events.forEach(function (ev) {
                if (!ev.start) return;
                var ev_date = new Date(ev.start);
                ev_date.setHours(0, 0, 0, 0);

                // Solo considerar fechas >= hoy
                if (ev_date >= today) {
                    // Si el curso no existe en el map, o si esta fecha es más temprana
                    if (!courses_map[ev.id] || new Date(ev.start) < new Date(courses_map[ev.id].start)) {
                        courses_map[ev.id] = ev;
                    }
                }
            });

            // Convertir a array, ordenar por fecha y tomar los primeros 6
            return Object.values(courses_map)
                .sort(function (a, b) { return new Date(a.start) - new Date(b.start); })
                .slice(0, 6);
        }
    },
    watch: {
        selected_horarios: function () {
            this.apply_filters();
        },
        selected_asistencias: function () {
            this.apply_filters();
        }
    },
    mounted: function () {
        this.load_events();
    },
    methods: {
        load_events: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/caler/obtener_calendario');
            if (response.data.response === 'success') {
                this.raw_events = response.data.data || [];
                this.all_events = this.expand_events(this.raw_events);
                // Aplicar filtros si hay alguno activo, sino mostrar todos
                if (this.selected_horarios.length > 0 || this.selected_asistencias.length > 0) {
                    this.apply_filters();
                } else {
                    this.events = [...this.all_events];
                    this.update_view();
                }
            }
        },
        parse_date_local: function (str) {
            var parts = str.split('-').map(Number);
            return new Date(parts[0], parts[1] - 1, parts[2]);
        },
        expand_events: function (raw_events) {
            var expanded = [];
            var self = this;

            raw_events.forEach(function (event) {
                if (!event.start) return;

                var start = self.parse_date_local(event.start);
                var end = event.end ? self.parse_date_local(event.end) : new Date(start);

                var color = event.modalidad === 'Regular' ? '#f19858' :
                    (event.modalidad === 'Sabatino' ? '#9dd5f1' : '#a9d18d');

                if (!event.modalidad || event.modalidad === 'Corto' || start.getTime() === end.getTime()) {
                    expanded.push({
                        ...event,
                        displayDate: start,
                        color: color,
                        uniqueKey: event.id + '-' + start.getTime()
                    });
                } else if (event.modalidad === 'Regular') {
                    var current = new Date(start);
                    while (current <= end) {
                        expanded.push({
                            ...event,
                            displayDate: new Date(current),
                            color: color,
                            uniqueKey: event.id + '-' + current.getTime()
                        });
                        current.setDate(current.getDate() + 1);
                    }
                } else if (event.modalidad === 'Sabatino') {
                    var current = new Date(start);
                    while (current <= end) {
                        expanded.push({
                            ...event,
                            displayDate: new Date(current),
                            color: color,
                            uniqueKey: event.id + '-' + current.getTime()
                        });
                        current.setDate(current.getDate() + 7);
                    }
                }
            });

            return expanded;
        },
        apply_filters: function () {
            var filtered = [...this.all_events];

            if (this.selected_horarios.length > 0) {
                filtered = filtered.filter((e) => this.selected_horarios.includes(e.modalidad));
            }

            if (this.selected_asistencias.length > 0) {
                filtered = filtered.filter((e) => this.selected_asistencias.includes(e.asistencia));
            }

            this.events = filtered;
            this.update_view();
        },
        show_event_modal: function (ev) {
            var normalized = {
                nombre: ev.title || 'Sin nombre',
                start: ev.displayDate || ev.start,
                horario: ev.descripcion_horario || ev.horario || 'No especificado',
                modalidad_horario: ev.modalidad || 'No especificado',
                modalidad_asistencia: (ev.asistencia && ev.asistencia !== null) ? ev.asistencia : 'No especificado'
            };

            if (normalized.start instanceof Date) {
                normalized.fecha = normalized.start.toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            } else if (typeof normalized.start === 'string') {
                normalized.fecha = this.format_event_date(normalized.start);
            } else {
                normalized.fecha = 'No especificado';
            }

            if (normalized.modalidad_asistencia && normalized.modalidad_asistencia !== 'No especificado') {
                normalized.modalidad_asistencia = normalized.modalidad_asistencia.charAt(0).toUpperCase() +
                    normalized.modalidad_asistencia.slice(1).toLowerCase();
            }

            this.modal_event = normalized;
            this.$nextTick(function() {
                $('#eventDetailModal').modal('show');
            });
        },
        clear_all_filters: function () {
            this.selected_horarios = [];
            this.selected_asistencias = [];
            this.apply_filters();
        },
        update_view: function () {
            if (this.selected_view === 'monthly') this.build_monthly();
            else if (this.selected_view === 'weekly') this.build_weekly();
            else if (this.selected_view === 'yearly') this.build_yearly();

            app_calendario_subheader.selected_view = this.selected_view;
            app_calendario_subheader.month_year = this.month_year;
            app_calendario_subheader.week_range = this.week_range;
            app_calendario_subheader.year = this.year;
        },
        build_monthly: function () {
            var year = this.current_date.getFullYear();
            var month = this.current_date.getMonth();
            this.month_year = this.get_month_name(month) + ' ' + year;

            var first_day = new Date(year, month, 1);
            var last_day = new Date(year, month + 1, 0);
            var start_day = new Date(first_day);
            start_day.setDate(first_day.getDate() - first_day.getDay());

            var weeks = [];
            var date = new Date(start_day);

            while (date <= last_day || date.getDay() !== 0) {
                var week = [];
                for (var i = 0; i < 7; i++) {
                    var is_out = date.getMonth() !== month;
                    var day_events = this.events.filter((ev) =>
                        ev.displayDate.getFullYear() === date.getFullYear() &&
                        ev.displayDate.getMonth() === date.getMonth() &&
                        ev.displayDate.getDate() === date.getDate()
                    );

                    week.push({
                        day: date.getDate(),
                        date: new Date(date),
                        events: day_events,
                        key: date.toISOString(),
                        isOut: is_out
                    });
                    date.setDate(date.getDate() + 1);
                }
                weeks.push(week);
                if (date > last_day && date.getDay() === 0) break;
            }

            this.monthly_weeks = weeks;
        },
        get_calendar_rows: function () {
            return this.monthly_weeks || [];
        },
        build_weekly: function () {
            var start = new Date(this.current_date);
            start.setDate(start.getDate() - start.getDay());
            var week = [];

            for (var i = 0; i < 7; i++) {
                var day_events = this.events.filter((ev) => {
                    var ev_date = new Date(ev.displayDate || ev.start);
                    return ev_date.getFullYear() === start.getFullYear() &&
                        ev_date.getMonth() === start.getMonth() &&
                        ev_date.getDate() === start.getDate();
                });

                week.push({
                    day: start.getDate(),
                    date: new Date(start),
                    events: day_events,
                    key: start.toISOString()
                });
                start.setDate(start.getDate() + 1);
            }

            this.calendar_days = week;
            this.week_range = week[0].day + '/' + (week[0].date.getMonth() + 1) + ' - ' +
                week[6].day + '/' + (week[6].date.getMonth() + 1);
        },
        build_yearly: function () {
            var self = this;
            this.year = this.current_date.getFullYear();

            this.get_year_calendar_rows = function (month) {
                var first_day = new Date(self.current_date.getFullYear(), month, 1);
                var last_day = new Date(self.current_date.getFullYear(), month + 1, 0);
                var start_day = new Date(first_day);
                start_day.setDate(first_day.getDate() - first_day.getDay());

                var weeks = [];
                var date = new Date(start_day);

                while (date <= last_day || date.getDay() !== 0) {
                    var week = [];
                    for (var i = 0; i < 7; i++) {
                        var day_events = self.events.filter((ev) => {
                            var ev_date = new Date(ev.displayDate || ev.start);
                            return ev_date.getFullYear() === date.getFullYear() &&
                                ev_date.getMonth() === date.getMonth() &&
                                ev_date.getDate() === date.getDate();
                        });

                        week.push({
                            day: date.getDate(),
                            date: new Date(date),
                            events: day_events,
                            key: date.toISOString()
                        });
                        date.setDate(date.getDate() + 1);
                    }
                    weeks.push(week);
                    if (date > last_day && date.getDay() === 0) break;
                }
                return weeks;
            };
        },
        get_month_name: function (m) {
            return ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][m];
        },
        format_event_date: function (d) {
            if (!d) return '';
            // Agregar T00:00:00 para evitar problema de zona horaria
            var dateStr = d.includes('T') ? d : d + 'T00:00:00';
            return new Date(dateStr).toLocaleDateString('es-ES');
        },
        toggle_horario: function (tipo) {
            var idx = this.selected_horarios.indexOf(tipo);
            if (idx === -1) this.selected_horarios.push(tipo);
            else this.selected_horarios.splice(idx, 1);
            this.apply_filters();
        },
        toggle_asistencia: function (tipo) {
            var idx = this.selected_asistencias.indexOf(tipo);
            if (idx === -1) this.selected_asistencias.push(tipo);
            else this.selected_asistencias.splice(idx, 1);
            this.apply_filters();
        },
        get_total_by_horario: function (tipo) {
            return this.all_events.filter((e) => (e.modalidad || 'Corto') === tipo).length;
        },
        get_total_by_asistencia: function (tipo) {
            return this.all_events.filter((e) => e.asistencia === tipo).length;
        },
        get_events_by_month: function (month) {
            return this.events.filter((ev) => {
                var d = new Date(ev.displayDate || ev.start);
                return d.getMonth() === month && d.getFullYear() === this.current_date.getFullYear();
            });
        }
    }
});