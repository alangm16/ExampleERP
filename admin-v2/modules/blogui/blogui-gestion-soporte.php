<style>
    /* =================== RESET =================== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
/* ====== CONTENEDOR GENERAL ====== */
.main-articulos {
  padding: 30px 40px; /* margen interior */
}

/* ====== SUBTÍTULO (REPORTES DE USUARIOS) ====== */
.configPerfil-header-padre {
  margin-bottom: 20px;
}

.configPerfil-header-padre h2 {
  display: inline-block;
  padding: 10px 18px;
  background: #f3f4f6;
  border-radius: 12px 12px 0 0;
  font-size: 1.1rem;
  font-weight: 600;
  color: #374151;
  box-shadow: inset 0 -2px 0 rgb(241,146,141); /* efecto pestaña */
}

/* =================== HEADER =================== */
header {
    background: linear-gradient(135deg, #f9fafb, #eef2f7);
    padding: 20px 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin: 20px; /* le da aire respecto al borde */
}

.titulo-inicio {
  display: flex;
  align-items: center;
  padding: 30px 40px; /* margen interior */
}

.titulo-inicio svg {
  width: 36px;
  height: 36px;
  color: #0048bc;
  flex-shrink: 0;
}

.titulo-inicio h1 {
  font-size: 2.2rem;  /* más grande */
  font-weight: 800;
  color: #111;
}

.titulo-inicio span {
  color: #0048bc;
}

/* =================== TABLA =================== */

.tabla-reportes {
  margin-top: 0;
  border-radius: 0 12px 12px 12px;
  overflow: hidden;
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

[v-cloak] {
  display: none;
}

body {
  font-family: 'Inter', 'Segoe UI', Roboto, sans-serif;
  background: #f7f9fc;
  color: #1a1a1a;
  line-height: 1.6;
}

.tabla-reportes table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 20px rgba(0,0,0,0.06);
}

.tabla-reportes th {
  background: rgb(230,120,122);
  color: #fff;
  font-weight: 600;
  text-align: left;
  padding: 14px 16px;
  font-size: 0.9rem;
}

.tabla-reportes td {
  background: #fff;
  padding: 14px 16px;
  border-bottom: 1px solid #f0f0f0;
  font-size: 0.9rem;
  transition: background 0.2s ease;
}

.tabla-reportes tr:hover td {
  background: #f9f9ff;
}

.acciones {
  display: flex;
  gap: 10px;
}

.acciones .acc {
  cursor: pointer;
  display: inline-flex;
  padding: 6px;
  border-radius: 50%;
  transition: background 0.2s ease, transform 0.15s ease;
  color: #0048BC;
}

.acciones .acc:hover {
  background: rgba(79, 70, 229, 0.1);
  transform: scale(1.1);
}

/* =================== MODAL =================== */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.3s ease forwards;
  z-index: 50;
  padding: 40px;
  gap: 20px;
}

.modal-card {
  background: #fff;
  width: 95%;
  max-width: 520px;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.15);
  animation: slideUp 0.3s ease forwards;
}

.modal-card.left {
  align-self: center;
}

.modal-card.right {
  align-self: center;
}

.img-adjunto-grande {
  max-width: 100%;
  max-height: 80vh;
  border-radius: 4px;
}

.zoom-container {
  position: relative;
  display: inline-block;
}

.img-adjunto {
  max-width: 100%;
  border-radius: 2px;
  height: auto;
  cursor: pointer;
}

.img-adjunto.zoom-active {
  cursor: crosshair;
}

.zoom-lens {
  position: absolute;
  border: 1px solid #000;
  width: 140px;
  height: 80px;
  opacity: 0.3;
  background: #fff;
  pointer-events: none;
  visibility: hidden;
}

.zoom-result {
  position: relative;
  top: 0;
  width: 450px;
  height: 265px;
  border: 1px solid #000;
}

.zoom-full {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.zoom-result {
  width: auto max-content;
  height: auto max-content;
  background-repeat: no-repeat;
  background-size: 300% auto; /* nivel de zoom */
  border: 1px solid #ccc;
}



.bloq-header h3 {
  font-size: 1.3rem;
  font-weight: 600;
  margin-bottom: 14px;
  color: #111;
}

.bloq-input {
  width: 100%;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 10px 12px;
  margin-bottom: 12px;
  font-size: 0.95rem;
  background: #f9fafb;
  resize: none;
}

.bloq-input:focus {
  outline: none;
  border-color: linear-gradient(135deg, #1562dfc4, #0048bc);
  background: #fff;
  box-shadow: 0 0 0 2px rgba(79,70,229,0.2);
}

.img-adjunto {
  max-width: 100%;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.1);
  transition: transform 0.2s ease;
}

.img-adjunto:hover {
  transform: scale(1.02);
}

.bloq-actions {
  text-align: right;
}
/* ====== PESTAÑAS ====== */
.tabs-container {
  display: flex;
  gap: 8px;
  margin-bottom: 16px;
}

.tab-btn {
  padding: 8px 14px;
  border-radius: 8px 8px 0 0;
  font-weight: 600;
  font-size: 0.9rem;
  cursor: pointer;
  background: #f3f4f6;
  color: #374151;
  transition: all 0.2s ease;
}

.tab-btn:hover {
  background: #e5e7eb;
}

.tab-btn.active {
  background: /*rgb(241,146,141)*/ #0048bc; 
  color: #fff;
  box-shadow: 0 -2px 0 rgba(255, 192, 193, 1) inset;
}
/* Colores según estado activo */
.tab-btn.abierto.active {box-shadow: 0 -2px 0 #b7d2ffff inset;}
.tab-btn.enprogreso.active {box-shadow: 0 -2px 0 #ffe0aeff inset;}
.tab-btn.resuelto.active {box-shadow: 0 -2px 0 #82dfc0ff inset;}

/* Tabla dinámica según la pestaña */
.tabla-reportes.abierto th,
.tabla-reportes.enprogreso th,
.tabla-reportes.resuelto th { background: #0048bc; }
.tabla-reportes.todos th { background: #fff; color: #0048bc; }

.tabla-reportes td select.label option {background-color:#fff; color:#000;}

select {
  cursor: pointer;
}
/* Estilo base tipo "botón" */
.tabla-reportes select.estado-btn {
    border-radius: 6px;
    padding: 4px 8px;
    font-weight: 600;
    text-align: center;
    width: auto min-content;
    max-width: 200px;
    display: inline-block;
    vertical-align: middle;
    height: auto;
    
    /* Contorno y flecha personalizada */
    border: 2px solid #f3f3f3ff;
    color: #000000ff;
    background-color: #fafafaff; /* el color lo heredamos de la clase de estado */
    -webkit-appearance: none; /* quita la apariencia por defecto de Safari/Chrome */
    -moz-appearance: none; /* quita la apariencia por defecto de Firefox */
    appearance: none; /* estándar */
    position: relative;
}

/* Flecha hacia abajo personalizada */
.tabla-reportes select.estado-btn::after {
    content: '';
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 6px solid #fff; /* color de la flecha */
    pointer-events: none;
}
/* Opciones del dropdown - color por defecto */
.tabla-reportes select.estado-btn option {
    color: initial;           /* color del texto por defecto */
    background-color: #fff;/* fondo por defecto */
}
/* Colores de estados */
.tabla-reportes.todos select.estado-abierto { /*background-color: #0048bc;*/ border: 2px solid #0040a5c4; /*color: #fff;*/}
.tabla-reportes.todos select.estado-enprogreso { /*background-color: #f59e0b;*/ border: 2px solid #e49103ff; /*color: #fff;*/}
.tabla-reportes.todos select.estado-resuelto { /*background-color: #10b981;*/ border: 2px solid #0b8d62ff; /*color: #fff;*/}
.tabla-reportes.todos select.estado-esperando { /*background-color: #6366f1;*/ border: 2px solid #4d4fdaff; /*color: #fff;*/}
.tabla-reportes.todos select.estado-cerrado { /*background-color: #ef4444;*/ border: 2px solid #be2d2dff; /*color: #fff;*/}


/* =================== ANIMATIONS =================== */
@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<main>
  <div id="vue-admin-soporte" v-cloak>

    <!-- ========== HEADER ========== -->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
      <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        
        <!-- Título + regresar -->
        <div class="d-flex align-items-center flex-wrap mr-2">
          <a onclick="window.history.back();" 
             class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" 
             data-toggle="tooltip" data-placement="top" title="Regresar">
            <i class="far fa-caret-square-left"></i>
          </a>
          <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Panel de Soporte</h5>
          <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
          
          <!-- Filtros principales -->
          <div class="d-flex align-items-center flex-nowrap">

            <!-- Buscar -->
            <div class="input-group input-group-sm mr-3" style="max-width:250px;">
              <input type="text" class="form-control" placeholder="Buscar por..." v-model="filtroTexto" @input="aplicarFiltros">
              <div class="input-group-append">
                <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown">
                  {{ filtroCampo || "Campo" }}
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="#" @click.prevent="filtroCampo='Ticket'; filtroTexto=''">Ticket</a>
                  <a class="dropdown-item" href="#" @click.prevent="filtroCampo='Usuario'; filtroTexto=''">Nombre o ID de usuario</a>
                  <a class="dropdown-item" href="#" @click.prevent="filtroCampo='Asunto'; filtroTexto=''">Nombre de asunto</a>
                </div>
              </div>
            </div>

            <!-- Tipo -->
            <div class="mr-3" style="width: 130px;">
              <select class="form-control form-control-sm" v-model="filtroTipo" @change="aplicarFiltros">
                <option value="">Todos los tipos</option>
                <option v-for="tipo in tipos" :key="tipo" :value="tipo">{{ tipo }}</option>
              </select>
            </div>

            <!-- Fechas -->
            <div class="mr-3">
              <div class="input-daterange input-group input-group-sm">
                <input type="date" class="form-control" v-model="filtroFechaDesde" @change="aplicarFiltros">
                <div class="input-group-append"><span class="input-group-text"><i class="la la-ellipsis-h"></i></span></div>
                <input type="date" class="form-control" v-model="filtroFechaHasta" @change="aplicarFiltros">
              </div>
            </div>

            <!-- Botones -->
            <button class="btn btn-sm btn-light-primary mr-2" @click.prevent="limpiarFiltros">Limpiar</button>

            <!-- Ayuda -->
            <i class="icon-xl icon-help text-primary far fa-question-circle ml-auto"
               data-container="body" data-toggle="tooltip" data-placement="top" data-html="true"
               title="
                <ul style='padding-left:10px; margin:0;'>
                  <li>Busca por número de ticket, ID, nombre de usuario o asunto.</li>
                  <li>Selecciona el tipo de reporte en el menú desplegable.</li>
                  <li>Usa los campos de fecha para filtrar por rango de creación.</li>
                  <li>Usa el menú <b>'Con imágenes'</b> para filtrar reportes con o sin archivos adjuntos.</li>
                  <li>Haz click en las opciones para interactuar con el reporte.</li>
                  <li>Haz click en <b>'Limpiar'</b> para resetear filtros.</li>
                </ul>
               ">
            </i>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== CONTENIDO ========== -->
    <div class="content d-flex flex-column flex-column-fluid" style="padding:0; position:relative; top:15px;">
      <div class="d-flex flex-column-fluid">
        <div class="container-fluid">

          <!-- Card principal -->
          <div class="card card-custom">
            <div class="card-header card-header-tabs-line">
              <div class="card-toolbar">
                <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x">
                  <li class="nav-item" v-for="tab in tabs" :key="tab.id">
                    <a href="#" class="nav-link" @click.prevent="cambiarTab(tab.id)" :class="{ active: tabActiva === tab.id }">
                      <span class="nav-text">{{ tab.nombre }}</span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="card-body">

              <!-- Loader -->
              <div v-if="cargando">Cargando reportes...</div>

              <!-- Tabla -->
              <div v-if="reportesFiltrados.length">
                <div class="mb-3 d-flex" style="gap:8px; width: fit-content; margin-left:auto;">
                  <select class="form-control form-control-sm" style="width:125px;" 
                          v-model="filtroConImagen" @change="aplicarFiltros">
                    <option value="">Con imágenes</option>
                    <option v-for="filtro in filtrosImagen" :key="filtro" :value="filtro">{{ filtro }}</option>
                  </select>
                  <select v-show = "!filtroTicket" class="form-control form-control-sm" style="width:170px;"
                          v-model="filtroOrden" @change="aplicarFiltros">
                    <option disabled value="">Ordenar por fecha</option>
                    <option value="desc">Más recientes primero</option>
                    <option value="asc">Más antiguos primero</option>
                  </select>  
                </div>

                <table class="table table-separate table-hover table-head-custom table-checkable">
                  <thead>
                    <tr>
                      <th>Ticket</th>
                      <th>ID Usuario</th>
                      <th>Nombre usuario</th>
                      <th>Asunto</th>
                      <th>Adjunto</th>
                      <th>Tipo</th>
                      <th>Estado</th>
                      <th>Creado</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="rep in reportesFiltrados" :key="rep.id" @click.prevent="handleRowClick($event, rep)">
                      <td>{{ rep.id }}</td>
                      <td><div class="font-weight-bold text-muted">{{ rep.id_usuario }}</div></td>
                      <td>
                      <div class="font-weight-bold text-muted">@{{ rep.usuario }}</div></td>
                      <td><div class="font-weight-bolder font-size-lg mb-0">{{ rep.asunto }}</div></td>
                      <td>{{ rep.tiene_adjunto ? 'Sí' : 'No' }}</td>
                      <td>{{ rep.tipo }}</td>
                      <td>
                        <label :class="{
                            'label label-light-danger label-inline': rep.estado === 'Abierto',
                            'label label-light-warning label-inline': rep.estado === 'En progreso',
                            'label label-light-success label-inline': rep.estado === 'Resuelto',
                            'label label-warning label-inline': rep.estado === 'Esperando respuesta',
                            'label label-danger label-inline': rep.estado === 'Cerrado'
                          }">
                            {{ rep.estado }}
                          </label>
                      </td>
                      <td>{{ rep.creadoRelativo }}</td>
                      <td>
                        <div class="btn-group dropdown">
                          <button 
                            type="button" 
                            data-toggle="dropdown" 
                            aria-haspopup="true" 
                            aria-expanded="false" 
                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                            >
                            Opciones
                          </button>
                          <div class="dropdown-menu">
                            <a class="dropdown-item" @click="verDetalles(rep)">
                              <i class="lucide lucide-eye mr-2"></i> Ver detalles
                            </a>
                            <a class="dropdown-item" @click="moveToNextStep(rep)">
                              <i class="lucide lucide-arrow-right mr-2"></i> Mover a siguiente
                            </a>
                            <a class="dropdown-item" @click="abrirModalEstado(rep)">
                              <i class="lucide lucide-arrow-right mr-2"></i> Mover manualmente
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" @click="descartarReporte(rep)">
                              <i class="lucide lucide-trash-2 mr-2"></i> Descartar
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Placeholder -->
              <div v-else>
                <p>{{ placeholder }}</p>
                <button v-show="noHayReportesConFiltro" 
                    class="btn btn-sm btn-primary" 
                    @click.prevent="limpiarFiltros(soloImagenes)">
                  Borrar filtro
              </button>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== MODAL DETALLES ========== -->
    <div v-if="showModal" class="modal-overlay" v-cloak>
      <!-- Modal auxiliar (izquierda, solo si aplica) -->
      <div v-if="reporteSeleccionado.archivo && showAdjuntoSeparate" class="modal-card left">
        <div class="bloq-header">
            <h3>Archivo adjunto:</h3>
        </div>

        <div class="zoom-container"
            @mousemove="moveZoom($event)"
            @click.prevent="zoomActive = !zoomActive">
            
            <!-- Imagen normal -->
            <img :src="reporteSeleccionado.archivo" :class="['img-adjunto', { 'zoom-active': zoomActive }]"/>

            <!-- Lupa -->
            <div v-if="zoomActive" class="zoom-lens"
                :style="{ top: lensY+'px', left: lensX+'px' }">
            </div>
      </div>
    </div>

      <!-- Modal principal (derecha) -->
      <div class="modal-card right">
          <!-- Vista ampliada (cuando hay zoom) -->
          <div v-if="zoomActive" class="zoom-full">
              <div class="bloq-header">
                  <h3>Vista ampliada:</h3>
              </div>
              <div class="zoom-result"
                  :style="{ backgroundImage: 'url(' + reporteSeleccionado.archivo + ')',
                          backgroundPosition: bgX + '% ' + bgY + '%' }"></div>
          </div>

          <!-- Detalles (cuando NO hay zoom) -->
          <div v-else>
              <div class="bloq-header">
                  <h3>Detalles del reporte:</h3>
              </div>
              <div class="gestion-usuarios">
                  <input v-if="reporteSeleccionado.asunto" 
                      type="text" 
                      :value="reporteSeleccionado.asunto" 
                      class="bloq-input" readonly/>
                  <textarea :value="reporteSeleccionado.detalles" 
                          class="bloq-input" rows="5" readonly></textarea>
              </div>
              <div v-if="reporteSeleccionado.archivo && !showAdjuntoSeparate" style="margin-top:10px;">
                  <img :src="reporteSeleccionado.archivo" 
                      alt="Adjunto" 
                      ref="adjuntoImg"
                      class="img-adjunto"/>
              </div>
              <div class="bloq-actions" style="margin-top:10px;">
                  <button type="button" class="btn btn-sm btn-primary mr-2" @click="closeModal">Cerrar</button>
              </div>
          </div>
      </div>
        </div>
        
      <!-- ========== MODAL CAMBIAR ESTADO ========== -->
    <div v-if="showEstadoModal" class="modal-overlay" v-cloak>
      <div class="modal-card right">
        <div class="bloq-header">
          <h3>Cambiar estado del reporte</h3>
        </div>

        <div class="gestion-usuarios">
          <label for="estadoSelect">Selecciona el nuevo estado:</label>
          <select id="estadoSelect"
                  v-model="reporteSeleccionado.estado"
                  class="bloq-input"
                  style="cursor:pointer; margin-top:10px;">
            <option value="Abierto">Abierto</option>
            <option value="En progreso">En progreso</option>
            <option value="Esperando respuesta">Esperando respuesta</option>
            <option value="Resuelto">Resuelto</option>
            <option value="Cerrado">Cerrado</option>
          </select>
        </div>

        <div class="bloq-actions" style="margin-top:15px;">
          <button type="button" class="btn btn-sm btn-secondary mr-2" @click="closeEstadoModal">Cancelar</button>
          <button type="button" class="btn btn-sm btn-primary" @click="guardarCambioEstado">Guardar</button>
        </div>
      </div>
    </div>

  </div>
</main>
