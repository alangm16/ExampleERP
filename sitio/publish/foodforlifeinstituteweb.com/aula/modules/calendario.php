<?php
require "../../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
?>
<link rel="stylesheet" type="text/css" href="./assets/fullCalendar/main.min.css">
<script src="./assets/fullCalendar/main.min.js"></script>
<script src="./assets/fullCalendar/locales-all.min.js"></script>



<style>
#calendarioEl {
  background-color: #ffffff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
  font-family: 'Georgia', serif;
}

/* TÍTULO centrado y serif */
.fc-toolbar-title {
  font-size: 1.5rem !important;
  font-weight: 600;
  color:black !important;
  text-align: center;
  width: 100%;
  font-family: 'GFS Didot', serif;
}

/* BOTONES (Hoy, Mes, Semana, Día, Flechas) */
.fc .fc-button-primary {
  background-color: white;
  color: black;
  border: none;
  border-radius: 8px;
  padding: 0.4rem 1rem;
  margin-right: 0.5rem;
  font-weight: normal;
  font-size: 0.9rem;
  text-transform: capitalize;
  box-shadow: none;
}

.fc .fc-button-primary:active{
background-color: #6f7e6a !important;
}

.fc .fc-button.fc-today-button {
  background-color: #6f7e6a !important;
  color:  white!important;
  opacity: 0.65 !important;
}

.fc .fc-button.fc-today-button:disabled{
  opacity: 1 !important;
}


.fc .fc-button-primary:hover {
  background-color: #b6c1ae;
  color: #fff;
}

.fc .fc-button-primary.fc-button-active,
.fc .fc-button-primary:not(:disabled).fc-button-active {
  background-color: #6f7e6a !important;
  color: #ffffff !important;
}

/* Evitar sombra al hacer focus */
.fc .fc-button-primary:focus,
.fc .fc-button-primary:not(:disabled).fc-button-active:focus {
  box-shadow: none !important;
  
}

/* CUADRÍCULA de días */
.fc-daygrid-day-frame {
  /*padding: 1.2em 0.4em;*/
}

.fc-daygrid-day-number {
  font-size: 0.9rem;
  font-weight: normal;
  color: #666;
  padding: 4px;
}

/* Día actual */
.fc-day-today {
 
}

.fc .fc-daygrid-day.fc-day-today{
    background-color: transparent !important;
    border-radius: 10px !important;
}
/* Hover en celdas */


/* Eventos (como Sesión Pilates) */
.fc-event {
  background-color: #6f7e6a !important;
  color: white !important;
  border-radius: 8px !important;
  padding: 10px 4px !important;
  font-size: 0.85rem !important;
  font-weight: 500;
   border: none !important;
}



/* Eliminar bordes de la tabla */
.fc-scrollgrid,
.fc-scrollgrid td,
.fc-scrollgrid th {
  border: none !important;
}



.fc-col-header-cell-cushion,
.fc-daygrid-day-top {
  padding: 0.5em 0;
  font-weight: 400;
}

/* Ajustes de scroll innecesarios */
.fc .fc-scroller-liquid-absolute {
  height: fit-content !important;
}

.fc .fc-daygrid-body tr {
  background-color: transparent !important;
  
}
.fc .fc-daygrid-day-top {
  text-align: center !important;
  display: inherit !important;
}

.fc .fc-daygrid-day-top:hover{
  text-align: center !important;
  display: inherit !important;
  background-color: #6f7e6a ;
  color: white !important;
  border-radius: 8px;
}

.fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-top {
    background-color: #6f7e6a !important;
    color: white;
    border-radius: 10px !important;

}

.fc .fc-daygrid-all-day {
  display: none;
}

/* Ajuste extra para eliminar espacio vertical innecesario */
.fc .fc-scroller-liquid-absolute {
  height: fit-content !important;
}

/* Fondo general blanco */
.fc-theme-standard td,
.fc-theme-standard th {
  border: none !important;
  background-color: white !important;
  height: 2.5em !important;
}

/* Elimina líneas horizontales en la vista diaria/semanal */
.fc-timegrid-slot {
  border: none !important;
  background-color: white !important;
}

/* Elimina líneas entre días en vista mensual */
.fc-daygrid-day-frame {
  border: none !important;
}



/* Quitar fondo gris del "Todo el día" */
.fc-timegrid-all-day {
  background-color: white !important;
  border-bottom: none !important;
}

/* Elimina líneas de encabezados */
.fc-scrollgrid,
.fc-scrollgrid-section,
.fc-col-header-cell,
.fc-scrollgrid-sync-table {
  /*border: none !important;*/
}     

.fc-timegrid-all-day {
  display: none !important;
}

a .fc-col-header-cell-cushion {
    background-color: lightgray;
    border-radius: 10px;
    padding: 24px 10px !important;
}

td.fc-timegrid-slot.fc-timegrid-slot-lane.fc-timegrid-slot-minor {
    border-bottom: 1px solid lightgray !important;
}

.off-canvas-content {
    padding: 21vh 0vh;
}

.fc-daygrid-event-dot {
    border: 4px solid blanchedalmond;
}

.fc .fc-toolbar {
    flex-direction: row;
}

@media (max-width: 730px) {
  .off-canvas-content {
    padding: 10vh 0vh;
  }
  .fc .fc-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-direction: column;
    gap: 10px;
  }

  #calendarioEl {
   padding: 0rem;
  }

  .fc-event-time{
   font-size: small;
  }
  .fc-event-title{
   font-size: small;
  }

  .fc-daygrid-day-frame {
    padding: 0px;
  }
  /* CSS más agresivo para cambiar el color */
.fc-now-indicator-line,
.fc .fc-now-indicator-line,
.fc-timegrid .fc-now-indicator-line,
.fc-timeGridDay .fc-now-indicator-line,
.fc-timeGridWeek .fc-now-indicator-line,
.fc-dayGridMonth .fc-now-indicator-line {
    border-color: #6f7e6a !important;
    border-top-color: #6f7e6a !important;
    border-bottom-color: #6f7e6a !important;
}
}

</style>

<div class="container" id="vue-app" >
  <h2 style="text-align: center; color: #758475 !important; font-family: 'GFS Didot', serif !important; font-size: 32px; font-weight: 600; margin-bottom:40px;">
    Calendario de eventos
  </h2>
  <div id="calendarioEl" style="text-transform: capitalize;"></div>
</div>

<script>
  // Esto ya lo manejas en calendario.js (solo asegúrate de usar themeSystem: 'standard')
</script>
