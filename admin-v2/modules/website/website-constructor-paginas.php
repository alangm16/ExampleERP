<?php
?>

<style>
.smooth-colors {
  transition:
    background-color 500ms ease,
    color 500ms ease,
    border-color 500ms ease,
    box-shadow 500ms ease;
}

@media (prefers-reduced-motion: reduce) {
  .smooth-colors { transition: none; }
}

.accordion-modern .card {
  border: 1px solid #E4E6EF;
  border-radius: 0.42rem;
  margin-bottom: 1.25rem;
  overflow: hidden;
  transition: all 0.2s ease;
}

.accordion-modern .card:hover {
  box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.08);
}

.accordion-modern .card-header {
  background-color: #F3F6F9;
  border-bottom: 1px solid #E4E6EF;
  padding: 1.25rem 1.5rem;
  cursor: pointer;
  transition: all 0.2s ease;
}

.accordion-modern .card-header:hover {
  background-color: #EBEDF3;
}

.accordion-modern .card-title {
  color: #181C32;
  font-size: 1.15rem;
  font-weight: 600;
  margin: 0;
  display: flex;
  align-items: center;
  flex: 1;
}

.accordion-modern .card-title small {
  color: #B5B5C3;
  font-weight: 500;
  font-size: 0.9rem;
  margin-left: 0.5rem;
}

.accordion-modern .card-title i.toggle-icon {
  margin-right: 0.75rem;
  font-size: 0.9rem;
  color: #3699FF;
  transition: transform 0.3s ease;
}

.accordion-modern .card-title[aria-expanded="true"] i.toggle-icon {
  transform: rotate(90deg);
}

.accordion-modern .card-body {
  background-color: #FFFFFF;
  padding: 2.5rem;
}

.accordion-modern .btn-group-controls {
  background-color: #FFFFFF;
  border-radius: 0.42rem;
  padding: 0.25rem;
  border: 1px solid #E4E6EF;
}

.accordion-modern .btn-group-controls .btn {
  color: #0048bc;
  border: none;
  padding: 0.5rem 0.85rem;
  margin: 0 0.15rem;
  border-radius: 0.42rem;
  transition: all 0.2s ease;
}

.btn-subir i, .btn-bajar i{
    color: #0048bc;
}

.accordion-modern .btn-group-controls .btn:hover:not(:disabled) {
  background-color: #F3F6F9;
  color: #3699FF;
}

.btn-subir:hover:not(:disabled) i, .btn-bajar:hover:not(:disabled) i{
    color: #3699FF;
}

.accordion-modern .btn-group-controls .btn:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.accordion-modern .btn-group-controls .btn-danger {
  color: #F64E60;
}

.accordion-modern .btn-group-controls .btn-danger:hover:not(:disabled) {
  background-color: #FFE2E5;
  color: #F64E60;
}

.block-container {
  background-color: #F9FAFB;
  border-radius: 0.42rem;
  padding: 2.5rem;
  margin-bottom: 2rem;
  border: 1px solid #E4E6EF;
  position: relative;
  transition: all 0.2s ease;
}

.block-container:hover {
  border-color: #B5B5C3;
  box-shadow: 0 0 15px 0 rgba(0, 0, 0, 0.05);
}

.block-container.archivado {
  opacity: 0.6;
  background-color: #F3F6F9;
  border-color: #B5B5C3;
  position: relative;
}

.block-container.archivado::before {
  content: "Archivado";
  position: absolute;
  top: 1rem;
  right: 1rem;
  background-color: #F64E60;
  color: #FFFFFF;
  padding: 0.35rem 0.85rem;
  border-radius: 0.42rem;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  z-index: 5;
}

.accordion-modern .card.archivado {
  opacity: 0.6;
  background-color: #F3F6F9;
  border-color: #B5B5C3;
}

.accordion-modern .card.archivado .card-header {
  background-color: #EBEDF3;
}

.block-container:last-child {
  margin-bottom: 0;
}

.block-label {
  font-size: 1.1rem;
  font-weight: 600;
  color: #181C32;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  padding-bottom: 1rem;
  border-bottom: 2px solid #E4E6EF;
}

.block-label i {
  margin-right: 0.75rem;
  color: #3699FF;
  font-size: 1.2rem;
}

.block-type-badge {
  display: inline-block;
  padding: 0.35rem 0.85rem;
  background-color: #3699FF;
  color: #FFFFFF;
  border-radius: 0.42rem;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-left: 0.75rem;
}

.btn-delete-block {
  position: absolute;
  top: 1.25rem;
  right: 1.25rem;
  z-index: 10;
  border-radius: 0.42rem;
  padding: 0.6rem 0.85rem;
  transition: all 0.2s ease;
  background-color: #F64E60;
  border: none;
}

.btn-delete-block:hover {
  background-color: #EE2D41;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(246, 78, 96, 0.3);
}

.btn-edit-block {
  position: absolute;
  top: 1.25rem;
  right: 4.5rem;
  z-index: 10;
  border-radius: 0.42rem;
  padding: 0.6rem 0.85rem;
  transition: all 0.2s ease;
  background-color: #3699FF;
  border: none;
}

.btn-edit-block:hover {
  background-color: #2E7BD6;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(54, 153, 255, 0.3);
}

.block-preview {
  background-color: #FFFFFF;
  border: 2px dashed #E4E6EF;
  border-radius: 0.42rem;
  padding: 2rem;
  margin-top: 1.5rem;
  min-height: 200px;
}

.block-preview-title {
  font-size: 0.9rem;
  font-weight: 600;
  color: #7E8299;
  margin-bottom: 1rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.color-controls-row {
  display: flex;
  gap: 1.5rem;
  justify-content: center;
  align-items: flex-end;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}

.color-control-group {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}

.color-control-group label {
  font-size: 0.9rem;
  font-weight: 600;
  color: #3F4254;
  margin-bottom: 0.65rem;
}

.color-picker-wrapper {
  display: flex;
  gap: 0.75rem;
  align-items: center;
}

.color-picker-input {
  width: 50px;
  height: 50px;
  padding: 0;
  border-radius: 0.42rem;
  border: 1px solid #E4E6EF;
  cursor: pointer;
  transition: all 0.2s ease;
}

.color-picker-input:hover {
  border-color: #3699FF;
  box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.1);
}

.img-preview-website {
  max-width: 100%;
  height: auto;
  max-height: 400px;
  border-radius: 0.42rem;
  border: 1px solid #E4E6EF;
  box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.05);
  transition: all 0.2s ease;
}

.img-preview-website:hover {
  box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
}

.btn-upload-modal {
  border-radius: 0.42rem;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  transition: all 0.2s ease;
}

.btn-upload-modal:hover {
  transform: translateY(-2px);
}

.block-container .form-control,
.block-container .custom-select {
  border: 1px solid #E4E6EF;
  border-radius: 0.42rem;
  padding: 0.85rem 1.15rem;
  font-size: 0.95rem;
  transition: all 0.2s ease;
  background-color: #FFFFFF;
}

.block-container .form-control:focus,
.block-container .custom-select:focus {
  border-color: #3699FF;
  box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.1);
  background-color: #FFFFFF;
}

.block-container textarea.form-control {
  min-height: 120px;
  resize: vertical;
}

.accordion-modern .collapse.show {
  animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.plantilla-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-top: 1rem;
}

.plantilla-card {
  border: 2px solid #E4E6EF;
  border-radius: 0.42rem;
  padding: 1.5rem;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s ease;
  background-color: #FFFFFF;
}

.plantilla-card:hover {
  border-color: #3699FF;
  box-shadow: 0 0 20px 0 rgba(54, 153, 255, 0.15);
  transform: translateY(-2px);
}

.plantilla-card.selected {
  border-color: #3699FF;
  background-color: #F3F6F9;
}

.plantilla-card i {
  font-size: 3rem;
  color: #3699FF;
  margin-bottom: 1rem;
}

.plantilla-card h6 {
  font-weight: 600;
  color: #181C32;
  margin: 0;
}

@media (max-width: 768px) {
  .accordion-modern .card-header {
    flex-direction: column;
    gap: 1rem;
  }
  
  .accordion-modern .btn-group-controls {
    width: 100%;
    justify-content: center;
  }
  
  .color-controls-row {
    flex-direction: column;
    align-items: center;
  }
  
  .color-control-group {
    width: 100%;
    align-items: center;
  }
  
  .block-container {
    padding: 1.75rem;
  }
  
  .block-label {
    font-size: 1rem;
  }
  
  .plantilla-grid {
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  }
}

#dropzone-upload-imagen {
  transition: all 0.3s ease;
}

#dropzone-upload-imagen:hover {
  border-color: #3699FF !important;
  background-color: #F3F6F9 !important;
  box-shadow: 0 0 15px rgba(54, 153, 255, 0.1);
}

#dropzone-upload-imagen.dragover {
  border-color: #3699FF !important;
  background-color: #E1F0FF !important;
  box-shadow: 0 0 20px rgba(54, 153, 255, 0.2);
  transform: scale(1.02);
}

.constructor-image-container {
  height: 150px;
  width: 100%;
  max-width: 150px;
  margin: 0 auto 10px auto;
  overflow: hidden;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f5f5;
}

.constructor-image-container-large {
  height: 200px;
  width: 100%;
  max-width: 200px;
  margin: 0 auto 10px auto;
  overflow: hidden;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f5f5;
}

.constructor-image-cover {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 8px;
}

.constructor-image-contain {
  width: 100%;
  height: 100%;
  object-fit: contain;
  border-radius: 8px;
}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Constructor de páginas</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
        <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
          {{ Object.keys(paginasValidas).length }} páginas
        </span>
      </div>
      <div class="d-flex align-items-center">
        <button
          type="button"
          class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2"
          @click="abrir_modal_nuevo_bloque()"
        >
          Nuevo bloque
        </button>
        <button
          type="button"
          class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2"
          @click="guardar_todo()"
        >
          Guardar
        </button>
      </div>
    </div>
  </div>

  <div class="d-flex flex-column-fluid">
    <div class="container-fluid">
      <div class="card card-custom mb-5">
        <div class="card-header">
          <div class="card-title">
            <h6 class="text-dark font-weight-bold mb-0">Seleccionar página a personalizar</h6>
          </div>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label class="font-weight-bold">Página</label>
            <select v-model="pagina_seleccionada" @change="cargar_pagina(pagina_seleccionada)" class="form-control form-control-lg">
              <option :value="null">-- Selecciona una página --</option>
              <option v-for="pagina in paginas_disponibles" :key="pagina" :value="pagina">
                {{ pagina.charAt(0).toUpperCase() + pagina.slice(1).replace(/-/g, ' ') }}
              </option>
            </select>
          </div>
          <div v-if="pagina_actual" class="alert alert-primary">
            <strong>Página seleccionada:</strong> {{ pagina_actual.NOMBRE }} ({{ pagina_actual.PERMALINK }})
            <span v-if="pagina_actual.ESTADO" class="ml-2">
              <span class="badge badge-primary">{{ pagina_actual.ESTADO }}</span>
            </span>
          </div>
        </div>
      </div>

      <div v-if="id_pagina" class="card card-custom">
        <div v-if="Object.keys(paginasValidas).length > 0" class="card-header card-header-tabs-line nav-tabs-line-3x">
          <div class="card-toolbar">
            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
              <li
                class="nav-item mr-3"
                v-for="(bloques, paginaNombre, i) in paginasValidas"
                :key="'tab-' + paginaNombre"
              >
                <a
                  class="nav-link pagina"
                  :class="{ 'active': i === 0 }"
                  data-toggle="tab"
                  :href="'#tab_' + sanitizar_id_pagina(paginaNombre)"
                >
                  <span class="nav-text font-size-lg font-weight-bold">{{ paginaNombre }}</span>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div class="card-body">
          <div v-if="!id_pagina" class="text-center py-5">
            <div class="mb-5">
              <i class="fas fa-file-alt text-primary" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-dark font-weight-bold mb-3">Selecciona una página</h4>
            <p class="text-muted mb-4">Selecciona una página del menú superior para comenzar a personalizarla.</p>
          </div>
          <div v-else-if="Object.keys(paginas).length === 0" class="text-center py-5">
            <div class="mb-5">
              <i class="fas fa-file-alt text-primary" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-dark font-weight-bold mb-3">No hay bloques configurados</h4>
            <p class="text-muted mb-4">Comienza creando tu primer bloque para construir tu landing page.</p>
            <button
              type="button"
              class="btn btn-primary font-weight-bold px-4"
              @click="abrir_modal_nuevo_bloque()"
            >
              Crear primer bloque
            </button>
          </div>

          <form v-if="Object.keys(paginasValidas).length > 0" class="form" id="kt_form">
            <div class="tab-content">
              <div
                class="tab-pane fade show px-md-7"
                :class="{ 'active': i === 0 }"
                :id="'tab_' + sanitizar_id_pagina(paginaNombre)"
                role="tabpanel"
                v-for="(bloques, paginaNombre, i) in paginasValidas"
                :key="'pane-' + paginaNombre"
              >
                <div class="accordion accordion-modern" :id="'accordion_' + sanitizar_id_pagina(paginaNombre)">
                  <div
                    class="card"
                    :class="{ 'archivado': bloque && bloque.ARCHIVADO == 1 }"
                    v-for="(bloque, index) in bloques"
                    :key="'bloque-' + paginaNombre + '-' + index"
                    v-if="bloque && bloque.ID"
                  >
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <div
                        class="card-title mb-0"
                        data-toggle="collapse"
                        :data-target="'#collapse_' + sanitizar_id_pagina(paginaNombre) + index"
                        :aria-expanded="index === 0 ? 'true' : 'false'"
                      >
                        <i class="fas fa-chevron-right toggle-icon"></i>
                        <span>
                          {{ bloque.PLANTILLA_NOMBRE || 'Sin nombre' }}
                          <small class="ml-2">#{{ bloque.ORDEN || '0' }}</small>
                        </span>
                      </div>
                      <div class="btn-group btn-group-sm btn-group-controls" role="group" aria-label="Controles de bloque">
                        <button
                          type="button"
                          class="btn btn-subir"
                          :disabled="index === 0"
                          data-toggle="tooltip"
                          title="Subir bloque"
                          @click.stop="mover_bloque_up(paginaNombre, index)"
                        >
                          <i class="fas fa-arrow-up"></i>
                        </button>
                        <button
                          type="button"
                          class="btn btn-bajar"
                          :disabled="index === bloques.length - 1"
                          data-toggle="tooltip"
                          title="Bajar bloque"
                          @click.stop="mover_bloque_down(paginaNombre, index)"
                        >
                          <i class="fas fa-arrow-down"></i>
                        </button>
                        <button
                          v-if="bloque.ARCHIVADO != 1"
                          type="button"
                          class="btn btn-danger"
                          data-toggle="tooltip"
                          title="Archivar bloque"
                          @click.stop="archivar_bloque(bloque.ID)"
                        >
                          <i class="fas fa-trash"></i>
                        </button>
                        <button
                          v-else
                          type="button"
                          class="btn btn-success"
                          data-toggle="tooltip"
                          title="Desarchivar bloque"
                          @click.stop="desarchivar_bloque(bloque.ID)"
                        >
                          <i class="fas fa-undo"></i>
                        </button>
                      </div>
                    </div>

                    <div
                      :id="'collapse_' + sanitizar_id_pagina(paginaNombre) + index"
                      class="collapse"
                      :class="{ 'show': index === 0 }"
                      :data-parent="'#accordion_' + sanitizar_id_pagina(paginaNombre)"
                    >
                      <div class="card-body">
                        <div class="block-container" :class="{ 'archivado': bloque.ARCHIVADO == 1 }">
                          <button
                            type="button"
                            class="btn btn-sm btn-edit-block"
                            title="Configurar bloque"
                            @click="abrir_modal_configurar(bloque)"
                          >
                            <i class="fas fa-cog"></i>
                          </button>
                          <button
                            v-if="bloque.ARCHIVADO != 1"
                            type="button"
                            class="btn btn-sm btn-delete-block"
                            title="Archivar bloque"
                            @click="archivar_bloque(bloque.ID)"
                          >
                            <i class="fas fa-trash"></i>
                          </button>
                          <button
                            v-else
                            type="button"
                            class="btn btn-sm btn-success btn-delete-block"
                            title="Desarchivar bloque"
                            @click="desarchivar_bloque(bloque.ID)"
                          >
                            <i class="fas fa-undo"></i>
                          </button>
                          <div class="block-label">
                            <i :class="obtener_icono_plantilla(bloque.KEY_TIPO)"></i>
                            <span>{{ bloque.PLANTILLA_NOMBRE }}</span>
                            <span class="block-type-badge">{{ bloque.KEY_TIPO }}</span>
                          </div>
                          <div class="block-preview">
                            <div class="block-preview-title">
                              <i class="fas fa-eye mr-2"></i>Vista previa
                            </div>
                            <div v-html="renderizar_vista_previa(bloque)"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal NUEVO BLOQUE -->
  <div
    class="modal fade"
    id="modal-nuevo-bloque"
    tabindex="-1"
    role="dialog"
    aria-labelledby="modalNuevoBloqueLabel"
    aria-modal="false"
  >
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-light-primary">
          <h4 class="modal-title text-primary font-weight-bold" id="modalNuevoBloqueLabel">
            <i class="fas fa-plus-circle text-primary mr-2"></i>Nuevo bloque
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <div class="modal-body" style="background-color: #f8f9fa;">
          <div class="card card-custom mb-4">
            <div class="card-body">
              <h6 class="text-dark font-weight-bold mb-4">
                <i class="fas fa-layer-group text-primary mr-2"></i>Selecciona una plantilla
              </h6>
              <div class="plantilla-grid">
                <div
                  v-for="plantilla in plantillasDisponibles"
                  :key="'plantilla-' + plantilla.ID"
                  class="plantilla-card"
                  :class="{ 'selected': nuevo.ID_TIPO_BLOQUE === plantilla.ID }"
                  @click="nuevo.ID_TIPO_BLOQUE = plantilla.ID"
                >
                  <i :class="obtener_icono_plantilla(plantilla.KEY_TIPO)"></i>
                  <h6>{{ plantilla.NOMBRE }}</h6>
                </div>
              </div>
            </div>
          </div>
          <div v-if="erroresNuevo.length" class="alert alert-custom alert-light-danger fade show mb-0" role="alert">
            <div class="alert-icon">
              <i class="flaticon-warning"></i>
            </div>
            <div class="alert-text">
              <ul class="mb-0 pl-3">
                <li v-for="(err, i) in erroresNuevo" :key="'err-' + i">{{ err }}</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary font-weight-bold" @click="submitNuevoBloque()">
            <i class="fas fa-save mr-2"></i>Agregar bloque
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal CONFIGURAR BLOQUE -->
  <div
    class="modal fade"
    id="modal-configurar-bloque"
    tabindex="-1"
    role="dialog"
    aria-labelledby="modalConfigurarBloqueLabel"
    aria-modal="false"
  >
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header bg-light-primary">
          <h4 class="modal-title text-primary font-weight-bold" id="modalConfigurarBloqueLabel">
            <i class="fas fa-cog text-primary mr-2"></i>Configurar bloque: {{ bloqueActual.PLANTILLA_NOMBRE }}
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <div class="modal-body" style="background-color: #f8f9fa;">
          <div v-if="bloqueActual.KEY_TIPO">
            <div class="card card-custom mb-4">
              <div class="card-body">
                <h6 class="text-dark font-weight-bold mb-4">
                  <i class="fas fa-file-alt text-primary mr-2"></i>Contenido
                </h6>
                <div v-if="obtener_variantes_disponibles(bloqueActual.KEY_TIPO).length > 0" class="form-group mb-4">
                  <label class="font-weight-bold text-dark">Variante de la plantilla</label>
                  <select class="form-control" v-model="configuracion.variante">
                    <option v-for="variante in obtener_variantes_disponibles(bloqueActual.KEY_TIPO)" :key="variante.value" :value="variante.value">
                      {{ variante.label }}
                    </option>
                  </select>
                  <span class="form-text text-muted">Selecciona la variante que deseas usar para esta plantilla.</span>
                </div>
                <div v-if="bloqueActual.KEY_TIPO === 'columns_3'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. DOS MODALIDADES">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Descubre nuestras opciones">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_1_titulo" placeholder="Ej. Presencial">
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_2_titulo" placeholder="Ej. En línea">
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_3_titulo" placeholder="Ej. Híbrido">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Columna 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_3_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div v-if="configuracion.variante === 'imagenes'">
                    <div class="form-row">
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 1 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 2 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 3 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_3_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_3_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_3_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-else-if="configuracion.variante === 'iconos'">
                    <div class="form-row">
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 1 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 2 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-4">
                        <label class="font-weight-bold text-dark">Columna 3 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_3_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_3_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_3_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto adicional (opcional)</label>
                    <textarea class="form-control" v-model="configuracion.texto_adicional" rows="4" placeholder="Texto que aparecerá centrado al final"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'columns_2'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros servicios">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Descubre nuestras opciones">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label class="font-weight-bold text-dark">Columna 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_1_titulo" placeholder="Ej. Servicio 1">
                    </div>
                    <div class="form-group col-md-6">
                      <label class="font-weight-bold text-dark">Columna 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_2_titulo" placeholder="Ej. Servicio 2">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label class="font-weight-bold text-dark">Columna 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_1_texto" rows="4"></textarea>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="font-weight-bold text-dark">Columna 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_2_texto" rows="4"></textarea>
                    </div>
                  </div>
                  <div v-if="configuracion.variante === 'imagenes'">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Columna 1 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Columna 2 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-else-if="configuracion.variante === 'iconos'">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Columna 1 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Columna 2 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto adicional (opcional)</label>
                    <textarea class="form-control" v-model="configuracion.texto_adicional" rows="4" placeholder="Texto que aparecerá centrado al final"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'columns_4'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros valores">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo (opcional)</label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Descubre nuestras opciones">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_1_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_2_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_3_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 4 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.columna_4_titulo">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_3_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Columna 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.columna_4_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div v-if="configuracion.variante === 'imagenes'">
                    <div class="form-row">
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 1 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 2 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 3 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_3_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_3_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_3_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 4 - Imagen</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_4_imagen" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_4_imagen"
                              class="constructor-image-cover"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_4_imagen')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-else-if="configuracion.variante === 'iconos'">
                    <div class="form-row">
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 1 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_1_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_1_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_1_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 2 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_2_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_2_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_2_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 3 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_3_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_3_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_3_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Columna 4 - Icono</label>
                        <div class="text-center">
                          <div v-if="configuracion.columna_4_icono" class="constructor-image-container">
                            <img
                              :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.columna_4_icono"
                              class="constructor-image-contain"
                            >
                          </div>
                          <button
                            type="button"
                            class="btn btn-light-primary btn-sm"
                            @click="abrir_modal_upload('columna_4_icono')"
                          >
                            <i class="fas fa-upload mr-1"></i>Subir
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto adicional (opcional)</label>
                    <textarea class="form-control" v-model="configuracion.texto_adicional" rows="4" placeholder="Texto que aparecerá centrado al final"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'text_image_right'">
                  <div v-if="configuracion.variante === 'variante_1'">
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Subtítulo</label>
                      <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Madre y mujer de negocios">
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Título</label>
                      <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Conoce a nuestra fundadora">
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Texto</label>
                      <textarea class="form-control" v-model="configuracion.texto" rows="8"></textarea>
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Imagen</label>
                      <div class="text-center">
                        <img
                          :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                          class="img-preview-website mb-3"
                          style="max-width: 300px; border-radius: 8px;"
                        >
                        <button
                          type="button"
                          class="btn btn-light-primary"
                          @click="abrir_modal_upload('imagen_archivo')"
                        >
                          <i class="fas fa-upload mr-2"></i>Subir imagen
                        </button>
                      </div>
                    </div>
                  </div>
                  <div v-else-if="configuracion.variante === 'variante_2'">
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Título</label>
                      <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Consultas de Food Coaching para tu equipo">
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Texto</label>
                      <textarea class="form-control" v-model="configuracion.texto" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Imagen</label>
                      <div class="text-center">
                        <img
                          :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                          class="img-preview-website mb-3"
                          style="max-width: 300px; border-radius: 8px;"
                        >
                        <button
                          type="button"
                          class="btn btn-light-primary"
                          @click="abrir_modal_upload('imagen_archivo')"
                        >
                          <i class="fas fa-upload mr-2"></i>Subir imagen
                        </button>
                      </div>
                    </div>
                  </div>
                  <div v-else>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Título</label>
                      <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestra misión">
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Texto</label>
                      <textarea class="form-control" v-model="configuracion.texto" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Imagen</label>
                      <div class="text-center">
                        <img
                          :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                          class="img-preview-website mb-3"
                          style="max-width: 300px; border-radius: 8px;"
                        >
                        <button
                          type="button"
                          class="btn btn-light-primary"
                          @click="abrir_modal_upload('imagen_archivo')"
                        >
                          <i class="fas fa-upload mr-2"></i>Subir imagen
                        </button>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="font-weight-bold text-dark">Botón (opcional)</label>
                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label class="font-weight-bold text-dark">Texto del botón</label>
                          <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                        </div>
                        <div class="form-group col-md-6">
                          <label class="font-weight-bold text-dark">Enlace del botón</label>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o url">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'text_image_left'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestra visión">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto</label>
                    <textarea class="form-control" v-model="configuracion.texto" rows="5"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Imagen</label>
                    <div class="text-center">
                      <img
                        :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                        class="img-preview-website mb-3"
                        style="max-width: 300px; border-radius: 8px;"
                      >
                      <button
                        type="button"
                        class="btn btn-light-primary"
                        @click="abrir_modal_upload('imagen_archivo')"
                      >
                        <i class="fas fa-upload mr-2"></i>Subir imagen
                      </button>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Enlace del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o url">
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'hero'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Bienvenido a Food For Life">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo</label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Transforma tu vida con una alimentación saludable">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto del botón</label>
                    <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Comenzar ahora">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Enlace del botón</label>
                    <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="Ej. /contacto">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Imagen de fondo</label>
                    <div class="text-center">
                      <img
                        :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                        class="img-preview-website mb-3"
                        style="max-width: 100%; max-height: 200px; border-radius: 8px;"
                      >
                      <button
                        type="button"
                        class="btn btn-light-primary"
                        @click="abrir_modal_upload('imagen_archivo')"
                      >
                        <i class="fas fa-upload mr-2"></i>Subir imagen
                      </button>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'text_image'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. ¿Quiénes somos?">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto</label>
                    <textarea class="form-control" v-model="configuracion.texto" rows="5" placeholder="Ej. Food for Life Institute es un centro de formación especializado..."></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Imagen de fondo</label>
                    <div class="text-center">
                      <img
                        :src="configuracion.imagen_archivo ? (global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo) : 'assets/images/sin-imagen.jpg'"
                        class="img-preview-website mb-3"
                        style="max-width: 100%; max-height: 200px; border-radius: 8px;"
                      >
                      <button
                        type="button"
                        class="btn btn-light-primary"
                        @click="abrir_modal_upload('imagen_archivo')"
                      >
                        <i class="fas fa-upload mr-2"></i>Subir imagen
                      </button>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'carousel'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Imágenes del carrusel</label>
                    <div v-for="(imagen, index) in obtener_imagenes_carousel()" :key="'carousel-img-' + index" class="mb-3 p-3 border rounded">
                      <div class="d-flex align-items-center mb-2">
                        <span class="font-weight-bold mr-3">Imagen {{ index + 1 }}</span>
                      </div>
                      <div class="text-center mb-2">
                        <img
                          v-if="imagen"
                          :src="global_repo.replace(/\/+$/,'') + '/' + imagen"
                          class="img-preview-website"
                          style="max-width: 100%; max-height: 200px; border-radius: 8px; object-fit: contain;"
                        >
                        <div v-else class="border rounded p-4" style="min-height: 150px; display: flex; align-items: center; justify-content: center; background: #f5f5f5;">
                          <p class="text-muted mb-0">Sin imagen</p>
                        </div>
                      </div>
                      <button
                        type="button"
                        class="btn btn-light-primary btn-sm w-100"
                        @click="abrir_modal_upload('carousel_imagen_' + index)"
                      >
                        <i class="fas fa-upload mr-2"></i>{{ imagen ? 'Cambiar imagen' : 'Subir imagen' }}
                      </button>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" @click="agregar_imagen_carousel()">
                      <i class="fas fa-plus mr-2"></i>Agregar imagen
                    </button>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'imagenes'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros programas">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto del título</label>
                    <textarea class="form-control" v-model="configuracion.texto_titulo" rows="2"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_1_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_2_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_3_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_4_titulo">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_3_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_4_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_1_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_1_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_2_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_2_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_3_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_3_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_4_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_4_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_4_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'imagenes_texto_superpuesto'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros programas">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto del título</label>
                    <textarea class="form-control" v-model="configuracion.texto_titulo" rows="2"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_1_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_2_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_3_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_4_titulo">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_3_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_4_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Texto superpuesto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_1_texto_superpuesto" rows="2"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Texto superpuesto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_2_texto_superpuesto" rows="2"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Texto superpuesto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_3_texto_superpuesto" rows="2"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Texto superpuesto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_4_texto_superpuesto" rows="2"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_1_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_1_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_2_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_2_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_3_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_3_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.tarjeta_4_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.tarjeta_4_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('tarjeta_4_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'iconos'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros servicios">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto del título</label>
                    <textarea class="form-control" v-model="configuracion.texto_titulo" rows="2"></textarea>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_1_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_2_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_3_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.tarjeta_4_titulo">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_3_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.tarjeta_4_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 1 - Icono</label>
                      <div class="text-center">
                        <div v-if="configuracion.icono_1_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.icono_1_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('icono_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 2 - Icono</label>
                      <div class="text-center">
                        <div v-if="configuracion.icono_2_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.icono_2_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('icono_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 3 - Icono</label>
                      <div class="text-center">
                        <div v-if="configuracion.icono_3_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.icono_3_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('icono_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Tarjeta 4 - Icono</label>
                      <div class="text-center">
                        <div v-if="configuracion.icono_4_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.icono_4_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('icono_4_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'testimonios'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Lo que dicen nuestros clientes">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.testimonio_1_texto" rows="4"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.testimonio_2_texto" rows="4"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.testimonio_3_texto" rows="4"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.testimonio_4_texto" rows="4"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 1 - Nombre</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_1_nombre">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 2 - Nombre</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_2_nombre">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 3 - Nombre</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_3_nombre">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 4 - Nombre</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_4_nombre">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 1 - Link de Instagram</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_1_instagram" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 2 - Link de Instagram</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_2_instagram" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 3 - Link de Instagram</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_3_instagram" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Testimonio 4 - Link de Instagram</label>
                      <input type="text" class="form-control" v-model="configuracion.testimonio_4_instagram" placeholder="https://instagram.com/...">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Botón general (opcional)</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Ver más testimonios">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'patrocinadores'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestros patrocinadores">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Imagen 1 <span class="text-danger">*</span></label>
                      <div class="text-center">
                        <div v-if="configuracion.patrocinador_1_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.patrocinador_1_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('patrocinador_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Imagen 2 <span class="text-danger">*</span></label>
                      <div class="text-center">
                        <div v-if="configuracion.patrocinador_2_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.patrocinador_2_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('patrocinador_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Imagen 3 <span class="text-muted">(opcional)</span></label>
                      <div class="text-center">
                        <div v-if="configuracion.patrocinador_3_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.patrocinador_3_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('patrocinador_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Imagen 4 <span class="text-muted">(opcional)</span></label>
                      <div class="text-center">
                        <div v-if="configuracion.patrocinador_4_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.patrocinador_4_imagen"
                            class="constructor-image-contain"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('patrocinador_4_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_cards' && configuracion.variante === 'proceso'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título general</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestro proceso">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Texto del título general</label>
                    <textarea class="form-control" v-model="configuracion.texto_titulo" rows="2"></textarea>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 1 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.proceso_1_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 2 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.proceso_2_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 3 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.proceso_3_titulo">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 4 - Título</label>
                      <input type="text" class="form-control" v-model="configuracion.proceso_4_titulo">
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 1 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.proceso_1_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 2 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.proceso_2_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 3 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.proceso_3_texto" rows="3"></textarea>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 4 - Texto</label>
                      <textarea class="form-control" v-model="configuracion.proceso_4_texto" rows="3"></textarea>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 1 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.proceso_1_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.proceso_1_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('proceso_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 2 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.proceso_2_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.proceso_2_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('proceso_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 3 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.proceso_3_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.proceso_3_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('proceso_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="font-weight-bold text-dark">Paso 4 - Imagen</label>
                      <div class="text-center">
                        <div v-if="configuracion.proceso_4_imagen" class="constructor-image-container">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.proceso_4_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('proceso_4_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'grid_imagen_overlay'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título principal</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Nuestra galería">
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Imagen 1</label>
                      <div class="text-center">
                        <div v-if="configuracion.overlay_1_imagen" class="constructor-image-container-large">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.overlay_1_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('overlay_1_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                      <label class="font-weight-bold text-dark mt-2">Texto overlay 1</label>
                      <textarea class="form-control" v-model="configuracion.overlay_1_texto" rows="2"></textarea>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Imagen 2</label>
                      <div class="text-center">
                        <div v-if="configuracion.overlay_2_imagen" class="constructor-image-container-large">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.overlay_2_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('overlay_2_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                      <label class="font-weight-bold text-dark mt-2">Texto overlay 2</label>
                      <textarea class="form-control" v-model="configuracion.overlay_2_texto" rows="2"></textarea>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="font-weight-bold text-dark">Imagen 3</label>
                      <div class="text-center">
                        <div v-if="configuracion.overlay_3_imagen" class="constructor-image-container-large">
                          <img
                            :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.overlay_3_imagen"
                            class="constructor-image-cover"
                          >
                        </div>
                        <button
                          type="button"
                          class="btn btn-light-primary btn-sm"
                          @click="abrir_modal_upload('overlay_3_imagen')"
                        >
                          <i class="fas fa-upload mr-1"></i>Subir
                        </button>
                      </div>
                      <label class="font-weight-bold text-dark mt-2">Texto overlay 3</label>
                      <textarea class="form-control" v-model="configuracion.overlay_3_texto" rows="2"></textarea>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'video_youtube'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">URL de YouTube</label>
                    <input type="text" class="form-control" v-model="configuracion.video_url" placeholder="Ej. https://www.youtube.com/watch?v=... o https://youtu.be/...">
                    <span class="form-text text-muted">Pega la URL completa del video de YouTube.</span>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'texto_centrado'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. Conoce más">
                  </div>
                  <div v-if="configuracion.variante === 'tarjeta'" class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Subtítulo descriptivo">
                  </div>
                  <div v-if="configuracion.variante === 'tarjeta'" class="form-group">
                    <label class="font-weight-bold text-dark">Texto <span class="text-danger">*</span></label>
                    <textarea class="form-control" v-model="configuracion.texto" rows="5"></textarea>
                  </div>
                  <div v-if="configuracion.variante === 'imagen'" class="form-group">
                    <label class="font-weight-bold text-dark">Imagen <span class="text-danger">*</span></label>
                    <div class="text-center">
                      <div v-if="configuracion.imagen_archivo" class="constructor-image-container-large">
                        <img
                          :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.imagen_archivo"
                          class="constructor-image-cover"
                        >
                      </div>
                      <button
                        type="button"
                        class="btn btn-light-primary btn-sm w-100"
                        @click="abrir_modal_upload('imagen_archivo')"
                      >
                        <i class="fas fa-upload mr-2"></i>{{ configuracion.imagen_archivo ? 'Cambiar imagen' : 'Subir imagen' }}
                      </button>
                    </div>
                    <div class="form-group mt-3">
                      <label class="font-weight-bold text-dark">URL del elemento (opcional)</label>
                      <input type="url" class="form-control" v-model="configuracion.url_elemento" placeholder="Ej. https://ejemplo.com">
                      <span class="form-text text-muted">Si se especifica, la imagen será clickeable y abrirá este enlace.</span>
                    </div>
                  </div>
                  <div v-if="configuracion.variante === 'icono'" class="form-group">
                    <label class="font-weight-bold text-dark">Icono <span class="text-danger">*</span></label>
                    <div class="text-center">
                      <div v-if="configuracion.icono_archivo" class="constructor-image-container-large">
                        <img
                          :src="global_repo.replace(/\/+$/,'') + '/' + configuracion.icono_archivo"
                          class="constructor-image-contain"
                        >
                      </div>
                      <button
                        type="button"
                        class="btn btn-light-primary btn-sm w-100"
                        @click="abrir_modal_upload('icono_archivo')"
                      >
                        <i class="fas fa-upload mr-2"></i>{{ configuracion.icono_archivo ? 'Cambiar icono' : 'Subir icono' }}
                      </button>
                    </div>
                    <div class="form-group mt-3">
                      <label class="font-weight-bold text-dark">URL del elemento (opcional)</label>
                      <input type="url" class="form-control" v-model="configuracion.url_elemento" placeholder="Ej. https://ejemplo.com">
                      <span class="form-text text-muted">Si se especifica, el icono será clickeable y abrirá este enlace.</span>
                    </div>
                  </div>
                  <div v-if="configuracion.variante === 'boton'" class="form-group">
                    <label class="font-weight-bold text-dark">Botón</label>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label class="font-weight-bold text-dark">Texto del botón</label>
                        <input type="text" class="form-control" v-model="configuracion.boton_texto" placeholder="Ej. Pide informes">
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion.boton_tipo">
                          <option value="enlace">Enlace</option>
                          <option value="pdf">PDF</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3">
                        <label class="font-weight-bold text-dark">URL/Archivo</label>
                        <template v-if="configuracion.boton_tipo === 'pdf'">
                          <div class="text-center">
                            <div v-if="configuracion.boton_link" class="mb-2">
                              <i class="fas fa-file-pdf text-danger" style="font-size: 2rem;"></i>
                              <p class="text-muted small mb-0 mt-1">{{ configuracion.boton_link.split('/').pop() }}</p>
                            </div>
                            <button
                              type="button"
                              class="btn btn-light-primary btn-sm"
                              @click="abrir_modal_upload('boton_link')"
                            >
                              <i class="fas fa-upload mr-1"></i>{{ configuracion.boton_link ? 'Cambiar PDF' : 'Subir PDF' }}
                            </button>
                          </div>
                        </template>
                        <template v-else>
                          <input type="text" class="form-control" v-model="configuracion.boton_link" placeholder="/ruta o archivo.pdf">
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else-if="bloqueActual.KEY_TIPO === 'selector_modalidad'">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Título</label>
                    <input type="text" class="form-control" v-model="configuracion.titulo" placeholder="Ej. ¿EN QUÉ FECHA TE INTERESA ENTRAR?">
                  </div>
                  <div class="form-group">
                    <label class="font-weight-bold text-dark">Subtítulo</label>
                    <input type="text" class="form-control" v-model="configuracion.subtitulo" placeholder="Ej. Selecciona una fecha para conocer los detalles correspondientes">
                  </div>
                  <div class="form-row">
                    <div v-for="opcionNum in 4" :key="'fecha-' + opcionNum" class="col-md-3">
                      <h6 class="text-dark font-weight-bold mt-4 mb-3">Opción {{ opcionNum }}</h6>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Tipo</label>
                        <select class="form-control" v-model="configuracion['fecha_' + opcionNum + '_tipo']">
                          <option value="presencial">Presencial</option>
                          <option value="en_linea">En línea</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Fecha de inicio</label>
                        <input type="date" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_fecha_inicio']">
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Fecha final</label>
                        <input type="date" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_fecha_final']">
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Hora inicio</label>
                        <input type="time" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_hora_inicio']">
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Hora final</label>
                        <input type="time" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_hora_final']">
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Respuesta - Lugar</label>
                        <input type="text" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_respuesta_lugar']" placeholder="Ej. WeWork Santa Fe, CDMX.">
                      </div>
                      <div class="form-group">
                        <label class="font-weight-bold text-dark">Respuesta - Número de clases</label>
                        <input type="text" class="form-control" v-model="configuracion['fecha_' + opcionNum + '_respuesta_numero_clases']" placeholder="Ej. 23 clases.">
                      </div>
                    </div>
                  </div>
                </div>
                
                <div v-else>
                  <p class="text-muted">Configuración para esta plantilla aún no disponible.</p>
                </div>
              </div>
            </div>

            <div class="card card-custom mb-4">
              <div class="card-body">
                <h6 class="text-dark font-weight-bold mb-4">
                  <i class="fas fa-palette text-primary mr-2"></i>Estilos
                </h6>
                <template v-if="obtener_estilos_configurables().length > 0">
                  <div v-for="estilo_tipo in obtener_estilos_configurables()" :key="'estilo-seccion-' + estilo_tipo.tipo" class="mb-4">
                    <h6 class="text-dark-50 font-weight-bold mb-3">{{ obtener_etiqueta_estilo(estilo_tipo.tipo) }}</h6>
                    <div class="form-row">
                      <template v-for="propiedad in estilo_tipo.propiedades">
                        <div :class="'form-group ' + obtener_clase_columna_estilo(estilo_tipo.tipo)" v-if="tiene_estilo(estilo_tipo.tipo, propiedad)">
                          <label class="font-weight-bold text-dark">{{ propiedad === 'color' ? 'Color' : (propiedad === 'tamano' ? 'Tamaño' : (propiedad === 'fuente' ? 'Fuente' : 'Alineación')) }}</label>
                          <template v-if="propiedad === 'color'">
                            <div class="d-flex">
                              <input type="color" class="form-control" style="width: 60px; height: 38px;" v-model="configuracion[obtener_nombre_campo(estilo_tipo.tipo, propiedad)]">
                              <input type="text" class="form-control ml-2" v-model="configuracion[obtener_nombre_campo(estilo_tipo.tipo, propiedad)]" :placeholder="estilo_tipo.tipo === 'fondo' ? '#f5f5f5' : (estilo_tipo.tipo === 'overlay_fondo' ? '#6a7867' : '#333333')">
                            </div>
                            <span v-if="estilo_tipo.tipo === 'overlay_fondo'" class="form-text text-muted">La transparencia (0.85) se aplica automáticamente.</span>
                          </template>
                          <template v-else-if="propiedad === 'tamano'">
                            <select class="form-control" v-model="configuracion[obtener_nombre_campo(estilo_tipo.tipo, propiedad)]" style="max-height: 200px; overflow-y: auto;">
                              <option v-for="tamano in estilos_tamanos_opciones" :key="tamano" :value="tamano">{{ tamano }}</option>
                            </select>
                          </template>
                          <template v-else-if="propiedad === 'fuente'">
                            <select class="form-control" v-model="configuracion[obtener_nombre_campo(estilo_tipo.tipo, propiedad)]" style="max-height: 200px; overflow-y: auto;">
                              <option v-for="fuente in estilos_fuentes_opciones" :key="fuente" :value="fuente">{{ fuente }}</option>
                            </select>
                          </template>
                          <template v-else-if="propiedad === 'alineacion'">
                            <select class="form-control" v-model="configuracion[obtener_nombre_campo(estilo_tipo.tipo, propiedad)]">
                              <option value="">Por defecto</option>
                              <option value="left">Izquierda</option>
                              <option value="center">Centro</option>
                              <option value="right">Derecha</option>
                            </select>
                          </template>
                        </div>
                      </template>
                    </div>
                  </div>
                  <div v-if="bloqueActual.KEY_TIPO === 'grid_cards' || bloqueActual.KEY_TIPO.startsWith('columns_') || (bloqueActual.KEY_TIPO === 'texto_centrado' && configuracion.variante === 'tarjeta')" class="form-group">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" v-model="configuracion.bordes_redondeados" :id="'bordes_redondeados_' + (configuracion.variante || 'default')">
                      <label class="form-check-label" :for="'bordes_redondeados_' + (configuracion.variante || 'default')">
                        Bordes redondeados
                      </label>
                    </div>
                  </div>
                  <div class="mt-4 pt-3 border-top">
                    <button type="button" class="btn btn-light-primary font-weight-bold" @click="restablecer_estilos_por_defecto()">
                      <i class="fas fa-undo mr-2"></i>Restablecer estilos por defecto
                    </button>
                  </div>
                </template>
                <template v-else>
                  <p class="text-muted">No hay estilos configurables para esta plantilla/variante.</p>
                </template>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_configuracion()">
            <i class="fas fa-save mr-2"></i>Guardar configuración
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal subir imagen -->
  <div
    class="modal fade text-left"
    id="modal-upload"
    tabindex="-1"
    role="dialog"
    aria-labelledby="myModalLabel17"
    aria-modal="false"
  >
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel17">{{ campo_imagen_actual === 'boton_link' ? 'Subir PDF' : 'Subir imagen' }}</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <div
                  id="dropzone-upload-imagen"
                  class="row justify-content-md-center"
                  style="margin-bottom: 20px; border: 2px dashed #E4E6EF; border-radius: 0.42rem; padding: 30px; background-color: #F9FAFB; transition: all 0.2s ease; cursor: pointer;"
                  @dragover.prevent="on_drag_over"
                  @dragleave.prevent="on_drag_leave"
                  @drop.prevent="on_drop_file"
                  @click.self="abrir_selector_archivo"
                >
                  <div class="text-center w-100" @click="abrir_selector_archivo">
                    <img
                      id="uploaderImagenImg"
                      src="assets/images/sin-imagen.jpg"
                      alt="image"
                      class="img-responsive img-thumbnail"
                      :class="{'mb-3': imagen_modal_cargada, 'mb-0': !imagen_modal_cargada}"
                      :style="imagen_modal_cargada ? 'max-width: 100%; max-height: 400px; object-fit: contain; background-color: #f3f3f3; display: block; margin: 0 auto;' : 'max-width: 150px; max-height: 150px; object-fit: contain; background-color: #f3f3f3; display: block; margin: 0 auto; opacity: 0.6;'"
                      @click.stop
                    >
                    <div v-show="!imagen_modal_cargada" class="mt-4" @click.stop="abrir_selector_archivo">
                      <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 3rem;"></i>
                      <p class="text-dark font-weight-bold mt-4 mb-2" style="font-size: 1.1rem;">Arrastra y suelta tu {{ campo_imagen_actual === 'boton_link' ? 'PDF' : 'imagen' }} aquí</p>
                      <p class="text-muted mb-2">o haz clic en cualquier parte para seleccionar un archivo</p>
                      <small class="text-muted">Formatos permitidos: {{ campo_imagen_actual === 'boton_link' ? 'PDF' : 'JPG, PNG, GIF, WEBP' }}</small>
                    </div>
                    <div v-show="imagen_modal_cargada" class="mt-3" @click.stop="abrir_selector_archivo">
                      <p class="text-success font-weight-bold">
                        <i class="fas fa-check-circle mr-2"></i>{{ campo_imagen_actual === 'boton_link' ? 'PDF' : 'Imagen' }} cargado correctamente
                      </p>
                      <small class="text-muted">Haz clic en "Aceptar" para confirmar o selecciona otro {{ campo_imagen_actual === 'boton_link' ? 'PDF' : 'archivo' }}</small>
                      <p v-if="campo_imagen_actual === 'boton_link' && nombre_archivo_modal" class="text-muted small mt-2 mb-0">
                        <i class="fas fa-file-pdf text-danger mr-1"></i>{{ nombre_archivo_modal }}
                      </p>
                    </div>
                  </div>
                </div>
                <div class="text-center mt-3">
                  <label class="btn btn-light-primary font-weight-bold">
                    <i class="fas fa-upload mr-2"></i>Seleccionar {{ campo_imagen_actual === 'boton_link' ? 'PDF' : 'imagen' }}
                    <input type="file" id="fileInputModal" :accept="campo_imagen_actual === 'boton_link' ? 'application/pdf' : 'image/*'" style="display:none;" @change="manejar_subida_archivo_modal">
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
          <button
            type="button"
            class="btn btn-primary"
            id="btn-modal-upload-aceptar"
            @click="listener_btn_upload_aceptar"
          >
            Aceptar
          </button>
        </div>
      </div>
    </div>
  </div>
</div>