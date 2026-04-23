<style>
    [v-cloak] { display: none !important; }

    .calendar-header { background: #fff !important; color: #222 !important; padding: 20px; border-radius: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .calendar-title { font-size: 24px; font-weight: 600; color: #222 !important; }
    .view-button {
        background: #0048bc;
        color: #fff;
        border: none;
        padding: 12px 28px;
        border-radius: 6px;
        margin-right: 12px;
        font-weight: bold;
        font-size: 1.1em;
        box-shadow: none;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        outline: none;
    }
    .view-button.active, .view-button:hover {
        background: #0056e1 !important;
        color: #fff !important;
        box-shadow: 0 2px 8px rgba(0,72,188,0.08);
    }

    .legend-box, .filter-color-box, .filter-emoji-box {
        width: 28px !important;
        height: 28px !important;
        display: inline-block;
        border-radius: 6px;
        margin-right: 10px;
        border: 2px solid #fff;
        box-shadow: 0 0 2px #888;
        transition: box-shadow 0.2s, border 0.2s;
        cursor: pointer;
        vertical-align: middle;
    }

    .filter-color-box:hover, .filter-emoji-box:hover {
        box-shadow: 0 0 0 3px #0048BC;
        border: 2px solid #0048BC;
    }

    .event {
        margin-bottom: 6px;
        border-radius: 8px;
        color: #222;
        padding: 6px 6px;
        cursor: pointer;
        transition: opacity 0.2s, box-shadow 0.2s;
        max-width: 130px;
        margin-left: auto;
        margin-right: auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .event:hover { opacity: 0.8; }
    .event-title {
        max-width: 100px;
        margin: 0 auto;
        text-align: center;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.2;
    }

    .yearly-view .event {
        max-width: 180px !important;
        min-width: 140px;
        width: 90%;
        font-size: 1em;
    }

    .sidebar-right {
        background: #f7f7f7;
        padding: 20px;
        border-radius: 8px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .upcoming-events {
        margin-top: 25px;
        border-top: 2px solid #ddd;
        padding-top: 15px;
    }
    .upcoming-event-item {
        padding: 8px;
        margin-bottom: 8px;
        border-left: 4px solid #007acc;
        background: white;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .upcoming-event-item:hover { background: #e8f4f8; }

    .calendar-cell .day-out {
        color: #b0b0b0;
        font-weight: normal;
        opacity: 0.7;
    }
    .calendar-cell .day-in {
        color: #222;
        font-weight: bold;
        opacity: 1;
    }
</style>

<!-- INICIA: Subheader de la vista -->
<section class="subheader py-2 py-lg-4 subheader-solid" id="caler-calendario-subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Calendario de cursos</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
            <button class="btn btn-sm font-weight-bold ml-3" 
                    :class="selected_view === 'monthly' ? 'btn-primary' : 'btn-light-primary'" 
                    @click="change_view('monthly')">Mensual</button>
            <button class="btn btn-sm font-weight-bold ml-2" 
                    :class="selected_view === 'weekly' ? 'btn-primary' : 'btn-light-primary'" 
                    @click="change_view('weekly')">Semanal</button>
            <button class="btn btn-sm font-weight-bold ml-2" 
                    :class="selected_view === 'yearly' ? 'btn-primary' : 'btn-light-primary'" 
                    @click="change_view('yearly')">Anual</button>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <template v-if="selected_view === 'monthly'">
                <button class="btn btn-light-primary font-weight-bold btn-sm mr-2" @click="change_month(-1)">← Anterior</button>
                <span class="text-dark-50 font-weight-bold">{{ month_year }}</span>
                <button class="btn btn-light-primary font-weight-bold btn-sm ml-2" @click="change_month(1)">Siguiente →</button>
            </template>
            <template v-if="selected_view === 'weekly'">
                <button class="btn btn-light-primary font-weight-bold btn-sm mr-2" @click="change_week(-1)">← Anterior</button>
                <span class="text-dark-50 font-weight-bold">{{ week_range }}</span>
                <button class="btn btn-light-primary font-weight-bold btn-sm ml-2" @click="change_week(1)">Siguiente →</button>
            </template>
            <template v-if="selected_view === 'yearly'">
                <button class="btn btn-light-primary font-weight-bold btn-sm mr-2" @click="change_year(-1)">← Anterior</button>
                <span class="text-dark-50 font-weight-bold">{{ year }}</span>
                <button class="btn btn-light-primary font-weight-bold btn-sm ml-2" @click="change_year(1)">Siguiente →</button>
            </template>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<section class="content d-flex flex-column flex-column-fluid" id="caler-calendario-app" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="row">
                <div class="col-md-10 pr-2">
                    <div class="card card-custom">
                        <div class="card-body">
                            <!-- Calendario mensual -->
                            <div v-if="selected_view === 'monthly'">
                                <div class="row font-weight-bold mb-1">
                                    <div class="col p-0 text-center" style="width:14.28%" v-for="(day, d_idx) in days_of_week" :key="'dow-' + d_idx">{{ day }}</div>
                                </div>
                                <div>
                                    <div class="row" v-for="week in get_calendar_rows()" :key="'week-' + week[0].key">
                                        <div class="col p-1 calendar-cell text-center" style="width:14.28%" v-for="day in week" :key="day.key">
                                            <div :class="[day.isOut ? 'day-out' : 'day-in']" style="margin-bottom:6px;">{{ day.day }}</div>
                                            <div v-for="event in day.events" :key="event.uniqueKey" class="event" :style="{background:event.color}" @click="show_event_modal(event)">
                                                <span class="event-title" :title="event.title">{{ event.title }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Calendario semanal -->
                            <div v-if="selected_view === 'weekly'">
                                <div class="row font-weight-bold mb-1">
                                    <div class="col p-0 text-center" style="width:14.28%" v-for="(day, d_idx) in days_of_week" :key="'dow-' + d_idx">{{ day }}</div>
                                </div>
                                <div class="row flex-wrap">
                                    <div v-for="day in calendar_days" :key="day.key" class="col text-center border p-2" style="min-height:120px;">
                                        <div class="font-weight-bold mb-2">{{ day.day }}</div>
                                        <div v-for="event in day.events" :key="event.uniqueKey" class="event" :style="{background:event.color}" @click="show_event_modal(event)">
                                            <span class="event-title" :title="event.title">{{ event.title }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Calendario anual -->
                            <div v-if="selected_view === 'yearly'" class="yearly-view">
                                <div v-for="row in 3" :key="'month-row-' + row">
                                    <div class="row font-weight-bold mb-1">
                                        <div class="col text-center" v-for="col in 4" :key="'month-header-' + ((row-1)*4+col)">
                                            {{ get_month_name((row-1)*4+col-1) }}
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col" v-for="col in 4" :key="'month-col-' + ((row-1)*4+col)">
                                            <div v-if="get_events_by_month((row-1)*4+col-1).length === 0" class="text-muted small py-2">Sin eventos</div>
                                            <div v-for="event in get_events_by_month((row-1)*4+col-1)" :key="event.uniqueKey" class="event mb-2" :style="{background:event.color}" @click="show_event_modal(event)">
                                                <span class="event-title" :title="event.title">{{ event.title }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-md-2 sidebar-right pl-4">
                    <h4 style="font-weight:700; margin-bottom:18px;">Filtros</h4>
                    <div class="filter-section">
                        <h5>Modalidad de horario</h5>
                        <div v-for="(color, tipo) in {Regular:'#f19858', Sabatino:'#9dd5f1', Corto:'#a9d18d'}" :key="tipo" class="d-flex align-items-center mb-2">
                            <span class="legend-box filter-color-box" :title="tipo" :style="{ background: color, boxShadow: selected_horarios.includes(tipo) ? '0 0 0 3px #007acc' : '0 0 2px #888', border: selected_horarios.includes(tipo) ? '2px solid #007acc' : '2px solid #fff', cursor: 'pointer', marginRight: '10px' }" @click="toggle_horario(tipo)"></span>
                            <span style="font-size:15px;">{{ tipo }} <span class="filter-count">({{ get_total_by_horario(tipo) }})</span></span>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h5>Modalidad de asistencia</h5>
                        <div class="d-flex align-items-center mb-2">
                            <span class="legend-box filter-emoji-box" title="Presencial" :style="{ fontSize: '1.3em', display: 'flex', alignItems: 'center', justifyContent: 'center', background: selected_asistencias.includes('PRESENCIAL') ? '#e0f7fa' : '#fff', border: selected_asistencias.includes('PRESENCIAL') ? '2px solid #007acc' : '2px solid #ccc', cursor: 'pointer', marginRight: '10px' }" @click="toggle_asistencia('PRESENCIAL')"></span>
                            <span style="font-size:15px;">Presencial <span class="filter-count">({{ get_total_by_asistencia('PRESENCIAL') }})</span></span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="legend-box filter-emoji-box" title="Síncrono" :style="{ fontSize: '1.3em', display: 'flex', alignItems: 'center', justifyContent: 'center', background: selected_asistencias.includes('SINCRONO') ? '#e0f7fa' : '#fff', border: selected_asistencias.includes('SINCRONO') ? '2px solid #007acc' : '2px solid #ccc', cursor: 'pointer', marginRight: '10px' }" @click="toggle_asistencia('SINCRONO')"></span>
                            <span style="font-size:15px;">Síncrono <span class="filter-count">({{ get_total_by_asistencia('SINCRONO') }})</span></span>
                        </div>
                    </div>

                    <div class="upcoming-events">
                        <h5>Próximos eventos</h5>
                        <div v-if="upcoming_events.length === 0" class="text-muted small">
                            No hay eventos próximos
                        </div>
                        <div v-else>
                            <div v-for="event in upcoming_events" :key="event.uniqueKey" class="upcoming-event-item" @click="show_event_modal(event)">
                                <div class="upcoming-event-date">{{ format_event_date(event.start) }}</div>
                                <div class="upcoming-event-title">{{ event.title }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- INICIA: Modal Detalle -->
    <div id="eventDetailModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventDetailModalLabel">Detalles del curso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" v-if="modal_event">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <strong>Nombre del curso:</strong><br>
                            <span>{{ modal_event.nombre }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Fecha:</strong><br>
                            {{ modal_event.fecha }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Horario:</strong><br>
                            {{ modal_event.horario }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Modalidad de horario:</strong><br>
                            <span class="badge" style="background: #e3f2fd; color: #1976d2; padding:5px 10px; font-size:12px;">
                                {{ modal_event.modalidad_horario }}
                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Modalidad de asistencia:</strong><br>
                            {{ modal_event.modalidad_asistencia }}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN: Modal Detalle -->

</section>
<!-- FIN: Cuerpo de la vista -->