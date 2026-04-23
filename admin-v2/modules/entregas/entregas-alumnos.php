<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/vfs_fonts.min.js"></script>
<script src="assets/js/pages/features/miscellaneous/xlsx.js"></script>

<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />

<style>
.modal-dialog.modal-xl {
  max-width: 90vw;
  height: 90vh;
  margin: auto;
}
.modal-content { height: 100%; }
.modal-dialog {
  height: 100%;
  display: flex;
  align-items: center;
}


#datatable-equipos td.col-acciones { overflow: visible !important; position: relative; }
#datatable-equipos thead th, #datatable-equipos tbody td { vertical-align: middle; }

.col-id { width: 7%; }
.col-nombre { width: 17%; }
.col-email { width: 23%; }
.col-telefono { width: 14%; }
.col-estatus { width: 10%; }
.col-cupon { width: 14%; }
.col-acciones { width: 15%; }

#datatable-equipos td { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
#datatable-equipos td.col-email { white-space: normal; }

#datatable-equipos th.col-id, #datatable-equipos td.col-id { width: 7% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-nombre, #datatable-equipos td.col-nombre { width: 17% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-email, #datatable-equipos td.col-email { width: 23% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-telefono, #datatable-equipos td.col-telefono { width: 14% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-estatus, #datatable-equipos td.col-estatus { width: 10% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-cupon, #datatable-equipos td.col-cupon { width: 14% !important; min-width: auto !important; max-width: none !important; }
#datatable-equipos th.col-acciones, #datatable-equipos td.col-acciones { width: 15% !important; min-width: auto !important; max-width: none !important; }

.card-body.table-responsive { overflow: visible !important; position: relative; }
.dropdown-menu.show { z-index: 9999 !important; }

.center-tbl { text-align: center; }

.cursor-pointer { cursor: pointer; }
</style>

<!-- Parámetros desde PHP -->
<?= $_REQUEST['b'] ? '<script>var global_busqueda = "'.$_REQUEST['b'].'";</script>' : '<script>var global_busqueda = null;</script>' ?>
<?= $_REQUEST['p'] ? '<script>var global_pagina = '.$_REQUEST['p'].';</script>' : '<script>var global_pagina = 1;</script>' ?>

<div id="vue-content">
  <!-- Canvas oculto para renders de charts/pdf -->
  <canvas id="chart1" width="600" height="400" style="width:600px;height:400px;visibility:hidden;position:absolute;top:-9999px;"></canvas>

  <!-- Subheader -->
  <div class="subheader py-0 subheader-solid" style="min-height:32px; padding-top:2px; padding-bottom:2px;">
    <div class="d-flex align-items-center justify-content-between w-100" style="gap: 1rem;">
      <!-- Lado izquierdo -->
      <div class="d-flex align-items-center" style="gap:1rem; flex-wrap: nowrap;">
        <h5 class="text-dark font-weight-bold mr-2" style="font-size: 16px;">Alumnos</h5>
        <div class="subheader-separator subheader-separator-ver mr-2 bg-gray-200"></div>
        <!-- Búsqueda con spinner / enter -->
        <div style="width: 230px;">
          <div class="input-group input-group-sm input-group-solid">
            <input
              type="text"
              v-model="filtro"
              v-on:keyup.enter="ejecutar_busqueda"
              placeholder="Buscar alumno (min. 2 caracteres)..."
              class="form-control"
              :disabled="isLoading"
            />
            <div class="input-group-append">
              <span class="input-group-text">
                <div v-if="isLoading" class="spinner spinner-sm spinner-primary"></div>
                <span v-else class="svg-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24">
                    <g fill="none" fill-rule="evenodd">
                      <rect x="0" y="0" width="24" height="24"></rect>
                      <path d="M14.293,16.707c-.39-.39-.39-1.024 0-1.414.39-.39 1.024-.39 1.414,0l4,4c.39.39.39 1.024 0 1.414-.39.39-1.024.39-1.414,0l-4-4Z" fill="#000" opacity="0.3"/>
                      <path d="M11,16c2.761,0,5-2.239,5-5s-2.239-5-5-5S6,8.239,6,11s2.239,5,5,5Zm0,2C7.134,18,4,14.866,4,11S7.134,4,11,4s7,3.134,7,7-3.134,7-7,7Z" fill="#000"/>
                    </g>
                  </svg>
                </span>
              </span>
            </div>
          </div>
        </div>

        <!-- Filtros -->
        <div class="d-flex align-items-center">
          <div class="ml-2 btn-group">
            <button class="btn btn-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-filter icon-sm"></i>
              Filtros
            </button>
            <div class="dropdown-menu dropdown-menu-md" @click.stop="">
              <form class="px-8 py-8">
                <div class="form-group">
                  <label>Estatus</label>
                  <select v-model="filtro_estado" class="form-control form-control-sm">
                    <option :value="0">Activos</option>
                    <option :value="1">Inactivos</option>
                    <option :value="null">Todos los estatus</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Cupón</label>
                  <select v-model="filtro_cupon" class="form-control form-control-sm">
                    <option :value="null">Todos los cupones</option>
                    <option v-for="c in cupones" :key="c.ID" :value="c.CUPON">{{ c.CUPON }}</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Estado</label>
                  <select v-model="filtro_estado_publico" class="form-control form-control-sm">
                    <option :value="null">Todos los estados</option>
                    <option v-for="estado in estadosMexico" :key="estado" :value="estado">{{ estado }}</option>
                  </select>
                </div>

                <div class="form-group" v-if="CONFIG && CONFIG.CNT_GRL_PERMISO_FABRICACION">
                  <label>Convertible</label>
                  <select v-model="convertible" class="form-control form-control-sm">
                    <option :value="null">Sin filtro</option>
                    <option :value="1">Sí</option>
                    <option :value="0">No</option>
                  </select>
                </div>

                <div class="d-flex justify-content-end pt-4">
                  <button type="button" @click="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
                  <button type="button" @click="ejecutar_busqueda()" class="btn btn-primary btn-sm">Aplicar</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Conteo resultados -->
      <span class="text-dark-50 font-weight-bold mr-5" id="kt_subheader_total">{{ total_de_resultados }} resultados</span>

      <!-- Lado derecho -->
      <div class="d-flex align-items-center" style="margin-left:auto;">
        <button id="btn-reporte-grupal" @click="abrir_modal_wizard()" class="btn btn-primary font-weight-bold btn-sm mr-5">
          Generar Reporte/Zip
        </button>
      </div>
    </div>
  </div>

  <!-- Contenido principal -->
  <div class="content d-flex flex-column flex-column-fluid" style="padding:0; position:relative; top:5px;">
    <div class="d-flex flex-column-fluid">
      <div class="container-fluid" v-cloak>
        <div class="card card-custom">
          <div class="card-body table-responsive">
            <!-- Tabla -->
            <table class="table table-separate table-head-custom table-checkable" id="datatable-equipos">
              <thead>
                <tr>
                  <th class="col-id">ID</th>
                  <th class="text-center col-nombre">Nombre</th>
                  <th class="text-center col-email">Email</th>
                  <th class="text-center col-telefono">Telefono</th>
                  <th class="text-center col-estatus">Estatus</th>
                  <th class="text-center col-cupon">Cupon</th>
                  <th class="text-center col-acciones">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <!-- Cargando -->
                <tr v-if="isLoading">
                  <td colspan="7" class="text-center py-10">
                    <div class="spinner spinner-primary spinner-lg"></div>
                    <p class="mt-3 text-muted">Cargando alumnos...</p>
                  </td>
                </tr>

                <!-- Sin resultados -->
                <tr v-else-if="!isLoading && (!alumnos_filtrados || alumnos_filtrados.length === 0)">
                  <td colspan="7" class="text-center py-10">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No se encontraron alumnos con los criterios seleccionados.</p>
                    <button @click="limpiar_filtros()" class="btn btn-light-primary btn-sm">Limpiar filtros</button>
                  </td>
                </tr>

                <!-- Listado -->
                <template v-else>
                  <tr v-for="e in alumnos_filtrados" :key="e.ID" role="row" class="odd">
                    <td class="dtr-control col-id" tabindex="0">{{ e.ID }}</td>
                    <td class="col-nombre" style="min-width:230px;max-width:230px;">{{ e.NOMBRE }}</td>
                    <td class="col-email" style="min-width:230px;max-width:230px;">{{ e.EMAIL }}</td>
                    <td class="col-telefono" style="min-width:230px;max-width:230px;">{{ e.TELEFONO }}</td>
                    <td class="col-estatus">
                      <span v-if="e.ESTATUS !== undefined"
                            :class="e.ESTATUS == 0 ? 'label label-light-success label-inline' : 'label label-light-danger label-inline'">
                        {{ e.ESTATUS == 0 ? 'Activo' : 'Inactivo' }}
                      </span>
                    </td>
                    <td class="col-cupon">
                      {{ e.CUPON !== undefined && e.CUPON ? (JSON.parse(e.CUPON).CUPON || '') : '' }}
                    </td>
                    <td class="col-acciones">
                      <div class="btn-group dropdown">
                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Opciones
                        </button>
                        <div class="dropdown-menu">
                          <a class="dropdown-item" @click="entregas_alumno(e.ID)">Ver entregas</a>
                          <a class="dropdown-item"
                             @click="obtener_datos_alumno(e.ID).then(datosAlumno => obtener_modulos_y_clases(e.ID).then(data => reporte_progreso(e.ID, datosAlumno.nombre, datosAlumno.email, datosAlumno.telefono, datosAlumno.instituto, data.modulos, data.progreso)));">
                            Reporte de progreso
                          </a>
                          <a class="dropdown-item" @click="generar_archivo_zip(e.ID, e.NOMBRE)">Descargar entregas</a>
                          <a class="dropdown-item" @click="generar_encuesta_satisfaccion(e.ID, e.NOMBRE)">Descargar encuesta de satisfacción</a>
                          <a class="dropdown-item" @click="abrirModalCupones(e)">Gestionar cupones</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                </template>
              </tbody>
            </table>

            <!-- Paginación -->
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center flex-wrap" style="float:right;">
                <div class="d-flex flex-wrap py-2 mr-3">
                  <div class="ml-2 my-auto">Ver</div>
                  <div class="mr-6 my-auto ml-3">
                    <select @change="cambiar_cantidad_registros"
                            class="form-control form-control-sm form-control-solid mr-3"
                            v-model="cantidad_registros_elegida"
                            data-toggle="tooltip" data-placement="top"
                            data-original-title="Selecciona una cantidad de registros para ver por página">
                      <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                    </select>
                  </div>

                  <a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                  </a>
                  <a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                    <i class="ki ki-bold-arrow-back icon-xs"></i> anterior
                  </a>
                  <span class="text-muted ml-20 mr-20 mt-3">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
                  <a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                    siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                  </a>
                  <a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                  </a>
                </div>
              </div>
            </div>
            <!-- /Paginación -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Wizard -->
  <div class="modal fade" id="vue-modal-wizard" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-titulo">Generar Reporte/Zip</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        <div class="modal-body">
          <div class="d-flex flex-column-fluid" style="height:100%;">
            <div class="container" style="height:100%;">
              <div class="card card-custom" style="height:100%;">
                <div class="card-body p-0" style="height:100%;">
                  <div class="wizard wizard-6 d-flex flex-column flex-lg-row flex-column-fluid" id="kt_wizard" style="height:100%;">
                    <div class="wizard-content d-flex flex-column mx-auto w-100 w-md-900px" style="height:100%;">
                      <div class="d-flex flex-column-auto flex-column px-10">
                        <div class="wizard-nav d-flex flex-column align-items-center align-items-md-start">
                          <div class="wizard-steps d-flex flex-column flex-md-row justify-content-center w-100">
                            <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
                              <div class="wizard-wrapper d-flex flex-column align-items-center text-center">
                                <div class="wizard-icon">
                                  <i class="wizard-check ki ki-check"></i>
                                  <span class="wizard-number">1</span>
                                </div>
                                <div class="wizard-label mr-3 mt-2">
                                  <h3 class="wizard-title">Elegir cupón</h3>
                                </div>
                              </div>
                            </div>
                            <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                              <div class="wizard-wrapper d-flex flex-column align-items-center text-center">
                                <div class="wizard-icon">
                                  <i class="wizard-check ki ki-check"></i>
                                  <span class="wizard-number">2</span>
                                </div>
                                <div class="wizard-label mr-3 mt-2">
                                  <h3 class="wizard-title">Elegir acción</h3>
                                </div>
                              </div>
                            </div>
                            <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                              <div class="wizard-wrapper d-flex flex-column align-items-center text-center">
                                <div class="wizard-icon">
                                  <i class="wizard-check ki ki-check"></i>
                                  <span class="wizard-number">3</span>
                                </div>
                                <div class="wizard-label mr-3 mt-2">
                                  <h3 class="wizard-title">Resultado</h3>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Form Wizard -->
                      <form class="p-10 d-flex flex-column" novalidate="novalidate" id="kt_wizard_form" style="height:100%;">
                        <!-- Step 1 -->
                        <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                          <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                            <div class="text-muted font-weight-bold font-size-h6 text-center">
                              Elige el <strong>Cupón</strong> del que deseas extraer los datos
                            </div>
                          </div>
                          <div class="form-group text-center">
                            <div class="dropdown">
                              <button class="btn btn-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                Seleccionar cupón
                              </button>
                              <div class="dropdown-menu" aria-labelledby="dropdownCupones">
                                <button v-for="cupon in cupones" :key="cupon.ID" class="dropdown-item" @click="cupon_seleccionado = cupon; wizard.goNext()">
                                  {{ cupon.CUPON }}
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Step 2 (UI enriquecida) -->
                        <div class="pb-5" data-wizard-type="step-content">
                          <div class="pt-lg-0 pt-5 pb-5 mb-7">
                            <div class="text-muted font-weight-bold font-size-h6 text-center">
                              Elige el <strong>Contenido</strong> que deseas generar a partir del cupón {{ cupon_seleccionado.CUPON }}
                            </div>
                          </div>
                          <div class="row text-center">
                            <div class="col-12 col-md-3 mb-8">
                              <div class="d-flex flex-column align-items-center">
                                <p class="display-5 mb-5">Reporte grupal <strong>PDF</strong></p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width:112px;height:112px;color:#3c4257;margin:16px 0 12px 0;" fill="currentColor">
                                  <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                                </svg>
                                <div class="mt-7">
                                  <button class="btn btn-primary font-weight-bold btn-sm" type="button" @click="action = 'reporte';" data-wizard-type="action-next">
                                    Generar Reporte
                                  </button>
                                </div>
                              </div>
                            </div>

                            <div class="col-12 col-md-3 mb-8">
                              <div class="d-flex flex-column align-items-center">
                                <p class="display-5 mb-5">Descargar entregables como <strong>Zip</strong></p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width:112px;height:112px;color:#3c4257;margin:16px 0 12px 0;" fill="currentColor">
                                  <path d="M5 7.5a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v.938l.4 1.599a1 1 0 0 1-.416 1.074l-.93.62a1 1 0 0 1-1.11 0l-.929-.62a1 1 0 0 1-.415-1.074L5 8.438zm2 0H6v.938a1 1 0 0 1-.03.243l-.4 1.598.93.62.929-.62-.4-1.598A1 1 0 0 1 7 8.438z"/>
                                  <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1h-2v1h-1v1h1v1h-1v1h1v1H6V5H5V4h1V3H5V2h1V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z"/>
                                </svg>
                                <div class="mt-7">
                                  <button class="btn btn-primary font-weight-bold btn-sm" type="button" @click="action = 'zip'; wizard.goNext(); generar_zip_cupon_v3(cupon_seleccionado.CUPON);">
                                    Descargar Zip
                                  </button>
                                </div>
                              </div>
                            </div>

                            <div class="col-12 col-md-3 mb-8">
                              <div class="d-flex flex-column align-items-center">
                                <p class="display-5 mb-5">Descargar <strong>encuestas</strong></p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width:112px;height:112px;color:#3c4257;margin:16px 0 12px 0;" fill="currentColor">
                                  <path fill-rule="evenodd" d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                  <path d="M4 1.5A1.5 1.5 0 0 1 5.5 0h5A1.5 1.5 0 0 1 12 1.5V2h1a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h1v-.5zm1.5-.5a.5.5 0 0 0-.5.5V2h6v-.5a.5.5 0 0 0-.5-.5h-5zM3 4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H3z"/>
                                </svg>
                                <div class="mt-7">
                                  <button class="btn btn-primary font-weight-bold btn-sm" type="button" @click="action='encuestas'; wizard.goNext(); generar_encuestas_satisfaccion_cupon(cupon_seleccionado.CUPON);">
                                    Descargar encuestas
                                  </button>
                                </div>
                              </div>
                            </div>

                            <div class="col-12 col-md-3 mb-8">
                              <div class="d-flex flex-column align-items-center">
                                <p class="display-5 mb-5">Administrar estatus</p>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width:112px;height:112px;color:#3c4257;margin:16px 0 12px 0;" fill="currentColor">
                                  <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0m-9 8c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4m9.886-3.54c.18-.613 1.048-.613 1.229 0l.043.148a.64.64 0 0 0 .921.382l.136-.074c.561-.306 1.175.308.87.869l-.075.136a.64.64 0 0 0 .382.92l.149.045c.612.18.612 1.048 0 1.229l-.15.043a.64.64 0 0 0-.38.921l.074.136c.305.561-.309 1.175-.87.87l-.136-.075a.64.64 0 0 0-.92.382l-.045.149c-.18.612-1.048.612-1.229 0l-.043-.15a.64.64 0 0 0-.921-.38l-.136.074c-.561.305-1.175-.309-.87-.87l.075-.136a.64.64 0 0 0-.382-.92l-.148-.045c-.613-.18-.613-1.048 0-1.229l.148-.043a.64.64 0 0 0 .382-.921l-.074-.136c-.306-.561.308-1.175.869-.87l.136.075a.64.64 0 0 0 .92-.382zM14 12.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0"/>
                                </svg>
                                <div class="mt-7">
                                  <button class="btn btn-primary font-weight-bold btn-sm me-auto" type="button" @click="action='baja'; wizard.goNext(); dar_baja_alta(cupon_seleccionado.CUPON,1);">
                                    Dar de baja
                                  </button>
                                  <button class="btn btn-primary font-weight-bold btn-sm" type="button" @click="action='baja'; wizard.goNext(); dar_baja_alta(cupon_seleccionado.CUPON,0);">
                                    Dar de alta
                                  </button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Step 3 (resultado con spinner + iframe) -->
                        <div class="pb-5 h-100 text-center" data-wizard-type="step-content">
                          <div id="anim">
                            <div class="d-flex flex-column justify-content-center">
                              <div class="container">
                                <div class="my-5 py-5 spinner-border text-primary" id="spiner" style="width:5rem;height:5rem;"></div>
                              </div>
                              <div><h3 class="display-5">Cargando...</h3></div>
                              <div><h3 class="display-5">{{ feedback }}</h3></div>
                            </div>
                          </div>

                          <div class="h-100" id="paso-3-frame">
                            <iframe id="reporteGrupalIframe" style="width:100%;height:calc(100% - 60px);border:none;flex-grow:1;border-radius:4px;overflow:hidden;"></iframe>
                          </div>

                          <div id="zip_done" class="container text-center" style="display:none">Generado!</div>
                        </div>

                        <!-- Acciones del wizard -->
                        <div class="d-flex justify-content-between pt-7 mt-auto">
                          <div class="mr-2">
                            <button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 mb-3 mr-3 mt-auto"
                                    data-wizard-type="action-prev"
                                    @click="() => { if (!terminado) { cancelar = true } }">
                              <span class="svg-icon svg-icon-md mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                  <g fill="none" fill-rule="evenodd">
                                    <polygon points="0 0 24 0 24 24 0 24"/>
                                    <rect fill="#000" opacity="0.3" transform="translate(15,12) scale(-1,1) rotate(-90) translate(-15,-12)" x="14" y="7" width="2" height="10" rx="1"/>
                                    <path d="M3.707,15.707c-.39.391-1.024.391-1.414,0-.39-.39-.39-1.024,0-1.414l6-6c.379-.379.988-.392 1.382-.03l6,5.5c.407.373.434 1.006.061 1.413-.373.407-1.006.434-1.413.061L9.03,10.384l-5.323,5.323Z" fill="#000" transform="translate(9,12) scale(-1,-1) rotate(90) translate(-9,-12)"/>
                                  </g>
                                </svg>
                              </span>
                              Regresar
                            </button>
                          </div>
                          <div class="mr-2">
                            <button id="btn_descarga" type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 mb-3 mr-3 mt-auto"
                                    @click="descarga(doc_url, cupon_seleccionado.CUPON)" style="display:none;">
                              <span class="svg-icon svg-icon-md mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                  <g fill="none" fill-rule="evenodd">
                                    <rect fill="#000" opacity="0.3" transform="translate(15,12) scale(-1,1) rotate(-90) translate(-15,-12)" x="14" y="7" width="2" height="10" rx="1"/>
                                  </g>
                                </svg>
                              </span>
                              Descarga
                            </button>
                          </div>
                        </div>
                      </form>
                      <!-- /Form Wizard -->
                    </div>
                  </div>
                  <!-- /Wizard -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> <!-- modal-content -->
    </div>
  </div>
  <!-- MODAL GESTION DE CUPONES -->
  <div class="modal fade" id="vue-modal-cupones" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-titulo-cupones">Gestión de cupones</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="cerrarModalCupones">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>
        <div class="modal-body" v-if="alumnoModal">
          <div class="form-group">
            <label class="font-weight-bold">Información del usuario</label>
            <div class="separator separator-dashed my-3"></div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="text-muted font-size-sm">ID</label>
                  <div class="font-weight-bold">{{ alumnoModal.id }}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="text-muted font-size-sm">Nombre</label>
                  <div class="font-weight-bold text-primary">{{ alumnoModal.nombre }}</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="text-muted font-size-sm">Email</label>
                  <div class="font-weight-bold">{{ alumnoModal.email }}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="text-muted font-size-sm">Teléfono</label>
                  <div class="font-weight-bold">{{ alumnoModal.telefono }}</div>
                </div>
              </div>
            </div>
          </div>

          <div v-if="alumnoModal && alumnoModal.cuponActual" v-cloak>
            <div class="alert alert-warning d-flex align-items-center p-5">
              <i class="fas fa-info-circle text-warning font-size-h3 mr-4"></i>
              <div class="d-flex flex-column flex-grow-1">
                <span class="font-weight-bold font-size-sm mb-1">Cupón actual asignado</span>
                <span class="font-size-h5 font-weight-bold">{{ alumnoModal.cuponActual }}</span>
              </div>
              <button type="button" class="btn btn-danger btn-sm font-weight-bold ml-4" @click="quitarCupon()">
                Quitar cupón
              </button>
            </div>
            <div class="text-center py-10">
              <i class="fas fa-exclamation-circle text-muted font-size-h1 mb-4"></i>
              <p class="text-muted font-size-lg">
                Debes quitar el cupón actual antes de asignar uno nuevo
              </p>
            </div>
          </div>

          <div v-if="alumnoModal && !alumnoModal.cuponActual" v-cloak>
            <div class="form-group">
              <label class="font-weight-bold">Buscar cupón</label>
              <div class="input-group input-group-solid">
                <div class="input-group-prepend">
                  <span class="input-group-text">
                    <i class="la la-search"></i>
                  </span>
                </div>
                <input type="text" class="form-control form-control-solid" v-model="buscarcupon" placeholder="Buscar cupón...">
              </div>
            </div>

            <div class="form-group">
              <label class="font-weight-bold">Lista de cupones</label>
              <div class="separator separator-dashed my-3"></div>
              <div style="max-height: 340px; overflow-y: auto;">
                <div v-for="c in cuponesFiltrados" :key="c.ID" class="d-flex align-items-center justify-content-between p-4 border border-light rounded mb-3" :class="{'bg-light-primary cursor-pointer': cuponNuevo && cuponNuevo.ID === c.ID, 'cursor-pointer': true}" @click="seleccionarCupon(c)">
                  <div class="d-flex align-items-center flex-grow-1">
                    <div class="radio radio-primary mr-4">
                      <input type="radio" :value="c.ID" name="radio-cupon" :checked="cuponNuevo && cuponNuevo.ID === c.ID" @change="seleccionarCupon(c)">
                      <label></label>
                    </div>
                    <div class="flex-grow-1">
                      <div class="font-weight-bold font-size-lg">{{ c.CUPON }}</div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center">
                    <span class="badge badge-success mr-2">{{ etiquetaDescuento(c) }}</span>
                    <span class="badge" :class="c.ACTIVO == 0 ? 'badge-danger' : 'badge-primary'">
                      {{ c.ACTIVO == 0 ? 'Inactivo' : 'Activo' }}
                    </span>
                  </div>
                </div>
                <div v-if="!cuponesFiltrados.length" class="text-center py-10">
                  <p class="text-muted font-size-lg">No hay cupones que coincidan</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" v-if="alumnoModal">
          <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="cerrarModalCupones">Cancelar</button>
          <button v-if="!alumnoModal.cuponActual" type="button" class="btn btn-primary font-weight-bold" :disabled="!cuponNuevo" @click="guardarCupon">Guardar cambios</button>
        </div>
      </div>
    </div>
  </div>
</div>
