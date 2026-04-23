<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">

    <div class="d-flex align-items-center flex-wrap mr-2">
      <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Administración de Épicas</h5>
      <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
      <div class="ml-5" style="width: 245px;">
        <div class="input-group input-group-sm">
          <input type="search" class="form-control" id="customSearch" placeholder="Buscar por título...">
          <div class="input-group-append">
            <span class="input-group-text"><i class="la la-search"></i></span>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex align-items-center">
      <!--- 
      <button id="btn-crear-epica" class="btn btn-primary font-weight-bolder btn-sm" data-toggle="modal" data-target="#modalEpicas">
        <i class="fas fa-plus"></i>
        Crear Nueva Épica
       -->
      </button>
      <button id="btn-crear-tipos" class="btn btn-primary font-weight-bolder btn-sm" data-toggle="modal" data-target="#modalTipos">
        <i class="fas fa-plus-square"></i>
        Crear Anuncio
      </button>
    </div>
  </div>
</div>


<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
  <div class="d-flex flex-column-fluid">
    <div class="container-fluid" v-cloak>
      <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
          <div class="card-body">

            <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-epicas">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Título</th>
                  <th>Versión</th>
                  <th>Fecha de Liberación</th>
                  <th>Estado</th>
                  <th>Opciones</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="modalEpicas" tabindex="-1" role="dialog" aria-labelledby="modalEpicasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEpicasLabel">{{ tituloModal }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <form id="form-epicas" @submit.prevent="guardarEpica">
            <input type="hidden" v-model="formEpica.ID">

            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label for="titulo">Título</label>
                  <input type="text" class="form-control" id="titulo" v-model="formEpica.TITULO" placeholder="Escribe el título de la épica" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="version">Versión</label>
                  <input type="text" class="form-control" id="version" v-model="formEpica.VERSION" placeholder="Ej: v1.0.0" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="descripcion">Descripción</label>
              <textarea class="form-control" id="descripcion" rows="5" v-model="formEpica.DESCRIPCION" placeholder="Escribe la descripción. Puedes usar HTML." required></textarea>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="fechaLiberacion">Fecha de Liberación</label>
                  <input type="date" class="form-control" id="fechaLiberacion" v-model="formEpica.FECHA_LIBERACION" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="videoUrl">URL del Video</label>
                  <input type="text" class="form-control" id="videoUrl" v-model="formEpica.VIDEO_URL" placeholder="https://www.youtube.com/..." required>
                </div>
              </div>
            </div>
          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" @click="guardarEpica">Guardar Cambios</button>
        </div>
      </div>
    </div>
  </div>

  <!-- NUEVO MODAL PARA CREAR Anuncios -->
  <div class="modal fade" id="modalTipos" tabindex="-1" role="dialog" aria-labelledby="modalTiposLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="modalTiposLabel">
                      <i class="fas fa-rocket text-primary mr-2"></i>
                      Crear Nuevo Anuncio
                  </h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>

              <div class="modal-body">

                  <form id="form-tipos" @submit.prevent="guardarTipos">
                    <!-- Título de la épica (solo se llena una vez) -->
                    <div class="form-group">
                        <label for="tituloEpica">Título del Anuncio <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tituloEpica" v-model="formTipos.titulo_epica" placeholder="Escribe el título del anuncio" required>
                    </div>

                    <!-- Mostrar en (solo se llena una vez) -->
                    <div class="form-group">
                        <label>Mostrar en <span class="text-danger">*</span></label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="mostrarModal" v-model="formTipos.mostrar_modal" value="1">
                                <label class="form-check-label" for="mostrarModal">
                                    Modal
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="mostrarCorreo" v-model="formTipos.mostrar_correo" value="1">
                                <label class="form-check-label" for="mostrarCorreo">
                                    Correo
                                </label>
                            </div>
                        </div>
                    </div>
                    <!-- Fecha de Publicación -->
                    <div class="form-group">
                        <label for="fechaPublicacion">Fecha de Publicación <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="fechaPublicacion" v-model="formTipos.fecha_publicacion" required>
                    </div>

                    <!-- NUEVO CAMPO: Versión -->
                    <div class="form-group">
                        <label for="versionAnuncio">Versión <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="versionAnuncio" v-model="formTipos.version" placeholder="Ej: v1.2.3.4" required>
                        <small class="form-text text-muted">Formato: v0.0.0.0</small>
                    </div>

                    <!-- URL del video (opcional) - Solo si se muestra en modal -->
                    <div class="form-group" v-show="formTipos.mostrar_modal">
                        <label for="urlVideo">URL del video (opcional)</label>
                        <input type="url" class="form-control" id="urlVideo" v-model="formTipos.url_video" placeholder="https://youtube.com/...">
                    </div>

                    <hr class="my-4">
                    <div class="form-group">
                        <label class="font-weight-bold text-primary">Cuerpo del anuncio</label>
                    </div>

                    <!-- Tipo -->
                    <div class="form-group">
                        <label for="tipoPersonalizado">Tipo <span class="text-danger">*</span></label>
                        <select class="form-control" id="tipoPersonalizado" v-model="formTipos.tipo_personalizado" required>
                            <option value="">Selecciona un tipo</option>
                            <option value="🚀 Novedades">🚀 Novedades</option>
                            <option value="⭐️ Comunidad">⭐️ Comunidad</option>
                            <option value="🎯 Reto">🎯 Reto</option>
                            <option value="💡 Textip">💡 Textip</option>
                            <option value="📅 Próximos pasos">📅 Próximos pasos</option>
                        </select>
                        <small class="form-text text-muted">Selecciona uno de los tipos predefinidos</small>
                    </div>

                    <!-- Descripción corta -->
                    <div class="form-group">
                        <label for="descripcionCorta">Descripción corta <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="descripcionCorta" rows="3" v-model="formTipos.descripcion_corta" placeholder="Escribe la descripción breve" required></textarea>
                    </div>

                    <!-- Botón simple para agregar tipo -->
                    <div class="form-group text-center">
                        <button type="button" class="btn btn-sm btn-primary rounded-circle" @click="agregarTipo" :disabled="!puedeAgregarTipo" style="width: 40px; height: 40px; padding-right: 0px; padding-left: 0px;">
                            <i class="fas fa-plus" style="padding-right: 0px;"></i>
                        </button>
                        <div class="mt-2">
                            <small class="text-muted">Agregar tipo</small>
                        </div>
                    </div>
                </form>

                <!-- Sección de tipos agregados -->
                <div v-if="tiposAgregados.length > 0" class="mt-4">
                    <div class="form-group">
                        <label class="font-weight-bold">Anuncios Preparados</label>
                    </div>
                    <div class="row">
                        <div v-for="(tipo, index) in tiposAgregados" :key="index" class="col-md-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title mb-1">
                                                <span class="mr-2">{{ tipo.emoji_tipo }}</span>
                                                {{ tipo.tipo_personalizado }}
                                            </h6>
                                            <p class="card-text small mb-0">
                                                {{ tipo.descripcion_corta.length > 80 ? tipo.descripcion_corta.substring(0, 80) + '...' : tipo.descripcion_corta }}
                                            </p>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="quitarTipo(index)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
              </div>

              <div class="modal-footer">
                  <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                  <button type="button" class="btn btn-primary font-weight-bold" @click="guardarTipos" :disabled="tiposAgregados.length === 0">
                      {{ anuncioEditandoId ? 'Actualizar Anuncio' : 'Guardar Anuncio' }}
                  </button>
              </div>
          </div>
      </div>
  </div>
</div>