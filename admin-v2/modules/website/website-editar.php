<?php
if ($_REQUEST['idiomasec']) {
    $idioma = $_REQUEST['idiomasec'];
    echo '<script>var idiomasec ="' . $idioma . '";</script>';
} else {
    $idioma = 'ESP';
    echo '<script>var idiomasec ="' . $idioma . '";</script>';
}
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

.field-container {
  background-color: #F9FAFB;
  border-radius: 0.42rem;
  padding: 2.5rem;
  margin-bottom: 2rem;
  border: 1px solid #E4E6EF;
  position: relative;
  transition: all 0.2s ease;
}

.field-container:hover {
  border-color: #B5B5C3;
  box-shadow: 0 0 15px 0 rgba(0, 0, 0, 0.05);
}

.field-container.archivado {
  opacity: 0.6;
  background-color: #F3F6F9;
  border-color: #B5B5C3;
  position: relative;
}

.field-container.archivado::before {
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

.field-container:last-child {
  margin-bottom: 0;
}

.field-label {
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

.field-label i {
  margin-right: 0.75rem;
  color: #3699FF;
  font-size: 1.2rem;
}

.field-type-badge {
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

.btn-delete-field {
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

.btn-delete-field:hover {
  background-color: #EE2D41;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(246, 78, 96, 0.3);
}

.field-key-info {
  font-size: 0.8rem;
  color: #7E8299;
  font-family: 'Courier New', monospace;
  background-color: #F3F6F9;
  padding: 0.35rem 0.65rem;
  border-radius: 0.42rem;
  margin-left: 0.75rem;
  border: 1px solid #E4E6EF;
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

.field-container .form-control,
.field-container .custom-select {
  border: 1px solid #E4E6EF;
  border-radius: 0.42rem;
  padding: 0.85rem 1.15rem;
  font-size: 0.95rem;
  transition: all 0.2s ease;
  background-color: #FFFFFF;
}

.field-container .form-control:focus,
.field-container .custom-select:focus {
  border-color: #3699FF;
  box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.1);
  background-color: #FFFFFF;
}

.field-container textarea.form-control {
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

.field-container .select2-container {
  width: 100% !important;
}

.field-container .select2-selection {
  border: 1px solid #E4E6EF !important;
  border-radius: 0.42rem !important;
  padding: 0.6rem !important;
  min-height: 50px !important;
  background-color: #FFFFFF !important;
}

.field-container .select2-selection:focus,
.field-container .select2-container--open .select2-selection {
  border-color: #3699FF !important;
  box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.1) !important;
}

.card.shadow-hover {
  transition: all 0.2s ease;
}

.card.shadow-hover:hover {
  box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.08) !important;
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
  
  .field-container {
    padding: 1.75rem;
  }
  
  .field-label {
    font-size: 1rem;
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
</style>


<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <!--begin::Details-->
      <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Editar secciones</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>

        <!-- Selector de idioma -->
        <div class="d-flex align-items-center">
          <div class="ml-5">
            <select
              v-if="idiomas.length > 1"
              v-model="idioma"
              class="form-control"
              @change="cambiar_idioma()"
              style="width: 130px;"
              v-cloak
            >
              <option v-for="idiom in idiomas" :value="idiom.IDIOMA">{{ idiom.IDIOMA }}</option>
            </select>
          </div>
        </div>

        <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
          {{ Object.keys(seccionesValidas).length }} páginas
        </span>
      </div>
      <!--end::Details-->

      <!-- Acciones (derecha) -->
      <div class="d-flex align-items-center">
        <!-- Botón NUEVO -->
        <button
          type="button"
          class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2"
          @click="abrirModalNuevo()"
        >
          Nueva sección
        </button>

        <!-- Guardar -->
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
    <!--begin::Container (full width)-->
    <div class="container-fluid">
      <!--begin::Card-->
      <div class="card card-custom">
        <div class="card-header card-header-tabs-line nav-tabs-line-3x">
          <div class="card-toolbar">
            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
              <li
                class="nav-item mr-3"
                v-for="(seccion, key, i) in seccionesValidas"
                :key="'tab-' + key"
              >
                <a
                  class="nav-link pagina"
                  :class="{ 'active': i === 0 }"
                  data-toggle="tab"
                  :href="'#tab_' + key"
                >
                  <span class="nav-text font-size-lg font-weight-bold">{{ key }}</span>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!--begin::Card body-->
        <div class="card-body">
          <!-- Estado vacío cuando no hay secciones -->
          <div v-if="Object.keys(secciones).length === 0" class="text-center py-5">
            <div class="mb-5">
              <i class="fas fa-file-alt text-primary" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-dark font-weight-bold mb-3">No hay secciones configuradas</h4>
            <p class="text-muted mb-4">Comienza creando tu primera sección para personalizar tu sitio web.</p>
            <button
              type="button"
              class="btn btn-primary font-weight-bold px-4"
              @click="abrirModalNuevo()"
            >
              Crear primera sección
            </button>
          </div>

          <!-- Contenido normal cuando hay secciones -->
          <form v-else class="form" id="kt_form">
            <div class="tab-content">
              <div
                class="tab-pane fade show px-md-7"
                :class="{ 'active': i === 0 }"
                :id="'tab_' + key"
                role="tabpanel"
                v-for="(seccion, key, i) in seccionesValidas"
                :key="'pane-' + key"
              >
                <div class="accordion accordion-modern" :id="'accordion_' + key">
                  <div
                    class="card"
                    :class="{ 'archivado': agrupacion && agrupacion[0] && agrupacion[0].ARCHIVADO == 1 }"
                    v-for="(agrupacion, index) in seccion"
                    :key="'grp-' + key + '-' + index"
                    v-if="Array.isArray(agrupacion) && agrupacion.length > 0 && agrupacion[0]"
                  >
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <div
                        class="card-title mb-0"
                        data-toggle="collapse"
                        :data-target="'#collapse_' + key + index"
                        :aria-expanded="index === 0 ? 'true' : 'false'"
                      >
                        <i class="fas fa-chevron-right toggle-icon"></i>
                        <span>
                          {{ key }} - {{ agrupacion[0].TITULO_AGRUPACION || 'Sin título' }}
                          <small class="ml-2">#{{ agrupacion[0].AGRUPACION || '0' }}</small>
                        </span>
                      </div>
                      <div class="btn-group btn-group-sm btn-group-controls" role="group" aria-label="Controles de grupo">
                        <button
                          type="button"
                          class="btn btn-subir"
                          :disabled="index === 0"
                          data-toggle="tooltip"
                          title="Subir agrupación"
                          @click.stop="moverGrupoUp(key, index)"
                        >
                          <i class="fas fa-arrow-up"></i>
                        </button>
                        <button
                          type="button"
                          class="btn btn-bajar"
                          :disabled="index === seccion.length - 1"
                          data-toggle="tooltip"
                          title="Bajar agrupación"
                          @click.stop="moverGrupoDown(key, index)"
                        >
                          <i class="fas fa-arrow-down"></i>
                        </button>
                        <button
                          v-if="agrupacion[0].ARCHIVADO != 1"
                          type="button"
                          class="btn btn-danger"
                          data-toggle="tooltip"
                          title="Archivar grupo completo"
                          @click.stop="archivarGrupo(key, agrupacion[0].TITULO_AGRUPACION)"
                        >
                          <i class="fas fa-trash"></i>
                        </button>
                        <button
                          v-else
                          type="button"
                          class="btn btn-success"
                          data-toggle="tooltip"
                          title="Desarchivar grupo completo"
                          @click.stop="desarchivarGrupo(key, agrupacion[0].TITULO_AGRUPACION)"
                        >
                          <i class="fas fa-undo"></i>
                        </button>
                      </div>
                    </div>

                    <div
                      :id="'collapse_' + key + index"
                      class="collapse"
                      :class="{ 'show': index === 0 }"
                      :data-parent="'#accordion_' + key"
                    >
                      <div class="card-body">
                        <div
                          v-for="(registro, iReg) in agrupacion"
                          :key="'reg-' + (registro ? registro.ID : iReg)"
                          v-if="registro && registro.ID && registro.TIPO"
                        >
                        <div v-if="registro.TIPO === 'texto'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                              <button
                                type="button"
                                class="btn btn-sm btn-light-primary btn-delete-field"
                                title="Editar metadatos"
                                @click="abrirModalEditar(registro)"
                                style="right: 70px;"
                              >
                                <i class="fas fa-edit"></i>
                              </button>
                              <button
                                v-if="registro.ARCHIVADO != 1"
                                type="button"
                                class="btn btn-sm btn-danger btn-delete-field"
                                title="Archivar sección"
                                @click="archivarSeccion(registro.ID)"
                              >
                                <i class="fas fa-trash"></i>
                              </button>
                              <button
                                v-else
                                type="button"
                                class="btn btn-sm btn-success btn-delete-field"
                                title="Desarchivar sección"
                                @click="desarchivarSeccion(registro.ID)"
                              >
                                <i class="fas fa-undo"></i>
                              </button>
                              <div class="field-label">
                                <i class="fas fa-text-width"></i>
                                <span>{{ registro.NOMBRE }}</span>
                                <span class="field-type-badge">Texto</span>
                                <span class="field-key-info">{{ registro.KEY }}</span>
                              </div>
                              <div class="color-controls-row">
                                <div class="color-control-group">
                                  <label>Tamaño de fuente</label>
                                  <input
                                    type="number"
                                    min="8"
                                    max="72"
                                    step="1"
                                    class="form-control"
                                    style="width: 100px;"
                                    v-model.number="ensureTextStyle(registro.ID).size"
                                  >
                                </div>
                                <div class="color-control-group">
                                  <label>Color del texto</label>
                                  <div class="color-picker-wrapper">
                                    <input
                                      type="color"
                                      class="form-control color-picker-input"
                                      v-model="ensureTextStyle(registro.ID).color"
                                      @input="estilos_texto[registro.ID].color = toHex(estilos_texto[registro.ID].color)"
                                    >
                                    <input
                                      type="text"
                                      class="form-control"
                                      style="width: 120px;"
                                      placeholder="#RRGGBB"
                                      v-model.lazy="estilos_texto[registro.ID].color"
                                      @blur="estilos_texto[registro.ID].color = toHex(estilos_texto[registro.ID].color)"
                                    >
                                  </div>
                                </div>
                              </div>
                              <textarea
                                :id="'txt' + registro.ID"
                                class="form-control smooth-colors"
                                :name="'txt' + registro.ID"
                                v-model="textos_local[registro.ID]"
                                rows="3"
                                @input="autoResize($event.target)"
                                :style="(() => {
                                  const est = ensureTextStyle(registro.ID);
                                  const color = toHex(est.color || '#000000');
                                  const theme = getTextareaTheme(color);
                                  return {
                                    whiteSpace: 'pre-wrap',
                                    overflowWrap: 'anywhere',
                                    fontSize: (est.size || 14) + 'px',
                                    fontFamily: 'inherit',
                                    color: color,
                                    caretColor: color,
                                    backgroundColor: theme.bg,
                                    borderColor: theme.border
                                  };
                                })()"
                              ></textarea>
                            </div>


                          <div v-if="registro.TIPO === 'html'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-code"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">HTML</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <div :id="'textarea_baloon' + registro.ID">
                              {{ generar_ballon_editor('#textarea_baloon' + registro.ID, registro.VALOR) }}
                            </div>
                          </div>
                          <div v-if="registro.TIPO === 'imagen'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-image"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">Imagen</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <div class="text-center">
                              <img
                                style="background-color: #f3f3f3"
                                :id="'img-' + registro.ID"
                                :src="global_repo.replace(/\/+$/,'') + '/' + registro.VALOR"
                                :data-filename="registro.VALOR"
                                class="img-preview-website mb-3"
                              />
                              <div>
                                <button
                                  @click="listener_btn_upload_modal(registro.ID, '')"
                                  type="button"
                                  class="btn btn-light-primary btn-upload-modal"
                                  :key-b="registro.ID"
                                >
                                  <i class="fas fa-upload mr-2"></i>Cambiar imagen
                                </button>
                              </div>
                            </div>
                          </div>
                        <div v-if="registro.TIPO === 'link'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                          <button
                            type="button"
                            class="btn btn-sm btn-light-primary btn-delete-field"
                            title="Editar metadatos"
                            @click="abrirModalEditar(registro)"
                            style="right: 70px;"
                          >
                            <i class="fas fa-edit"></i>
                          </button>
                          <button
                            v-if="registro.ARCHIVADO != 1"
                            type="button"
                            class="btn btn-sm btn-danger btn-delete-field"
                            title="Archivar sección"
                            @click="archivarSeccion(registro.ID)"
                          >
                            <i class="fas fa-trash"></i>
                          </button>
                          <button
                            v-else
                            type="button"
                            class="btn btn-sm btn-success btn-delete-field"
                            title="Desarchivar sección"
                            @click="desarchivarSeccion(registro.ID)"
                          >
                            <i class="fas fa-undo"></i>
                          </button>
                          <div class="field-label">
                            <i class="fas fa-link"></i>
                            <span>{{ registro.NOMBRE }}</span>
                            <span class="field-type-badge">Link</span>
                            <span class="field-key-info">{{ registro.KEY }}</span>
                          </div>
                          <input
                            :id="'txt-link-' + registro.ID"
                            class="form-control"
                            :value="parseLinkValue(registro.VALOR).link"
                          />
                        </div>

                          <div v-if="registro.TIPO === 'blog'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-blog"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">Blog</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <select
                              class="form-control select-search-blog"
                              :id="'select-blog-' + registro.ID"
                            >
                              <option
                                v-for="blog in blogs"
                                :value="blog.ID"
                                :selected="registro.VALOR === blog.ID"
                              >
                                {{ blog.TITULO_ARTICULO }}
                              </option>
                            </select>
                          </div>
                          <div v-if="registro.TIPO === 'producto'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-box"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">Producto</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <select
                              class="form-control select-search-producto"
                              :id="'select-producto-' + registro.ID"
                            >
                              <option
                                v-for="producto in productos"
                                :value="producto.ID"
                                :selected="registro.VALOR === producto.ID"
                              >
                                {{ producto.NOMBRE }}
                              </option>
                            </select>
                          </div>
                          <div v-if="registro.TIPO === 'crowfounding'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-project-diagram"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">Proyecto</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <select
                              class="form-control select-search-proyecto"
                              :id="'select-proyecto-' + registro.ID"
                            >
                              <option
                                v-for="proyecto in proyectos"
                                :value="proyecto.ID"
                                :selected="registro.VALOR === proyecto.ID"
                              >
                                {{ proyecto.NOMBRE }}
                              </option>
                            </select>
                          </div>
                          <div v-if="registro.TIPO === 'color'" class="field-container" :class="{ 'archivado': registro.ARCHIVADO == 1 }">
                            <button
                              type="button"
                              class="btn btn-sm btn-light-primary btn-delete-field"
                              title="Editar metadatos"
                              @click="abrirModalEditar(registro)"
                              style="right: 70px;"
                            >
                              <i class="fas fa-edit"></i>
                            </button>
                            <button
                              v-if="registro.ARCHIVADO != 1"
                              type="button"
                              class="btn btn-sm btn-danger btn-delete-field"
                              title="Archivar sección"
                              @click="archivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-trash"></i>
                            </button>
                            <button
                              v-else
                              type="button"
                              class="btn btn-sm btn-success btn-delete-field"
                              title="Desarchivar sección"
                              @click="desarchivarSeccion(registro.ID)"
                            >
                              <i class="fas fa-undo"></i>
                            </button>
                            <div class="field-label">
                              <i class="fas fa-palette"></i>
                              <span>{{ registro.NOMBRE }}</span>
                              <span class="field-type-badge">Color</span>
                              <span class="field-key-info">{{ registro.KEY }}</span>
                            </div>
                            <div class="d-flex justify-content-center">
                              <input
                                :id="'color' + registro.ID"
                                :value="registro.VALOR"
                                class="form-control color-picker-input"
                                type="color"
                              >
                            </div>
                          </div>
                          <!-- FIN TIPOS -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--end::Accordion-->
              </div>
            </div>
          </form>
        </div>
        <!--end::Card body-->
      </div>
      <!--end::Card-->
    </div>
    <!--end::Container-->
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
          <h4 class="modal-title" id="myModalLabel17">Subir imagen</h4>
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
                  @dragover.prevent="onDragOver"
                  @dragleave.prevent="onDragLeave"
                  @drop.prevent="onDropFile"
                  @click.self="$('#fileInputModal').click()"
                >
                  <div class="text-center w-100" @click="$('#fileInputModal').click()">
                    <img
                      id="uploaderImagenImg"
                      src="assets/images/sin-imagen.jpg"
                      alt="image"
                      class="img-responsive img-thumbnail"
                      :class="{'mb-3': imagen_modal_cargada, 'mb-0': !imagen_modal_cargada}"
                      :style="imagen_modal_cargada ? 'max-width: 100%; max-height: 400px; object-fit: contain; background-color: #f3f3f3; display: block; margin: 0 auto;' : 'max-width: 150px; max-height: 150px; object-fit: contain; background-color: #f3f3f3; display: block; margin: 0 auto; opacity: 0.6;'"
                      @click.stop
                    >
                    <div v-show="!imagen_modal_cargada" class="mt-4" @click.stop="$('#fileInputModal').click()">
                      <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 3rem;"></i>
                      <p class="text-dark font-weight-bold mt-4 mb-2" style="font-size: 1.1rem;">Arrastra y suelta tu imagen aquí</p>
                      <p class="text-muted mb-2">o haz clic en cualquier parte para seleccionar un archivo</p>
                      <small class="text-muted">Formatos permitidos: JPG, PNG, GIF, WEBP</small>
                    </div>
                    <div v-show="imagen_modal_cargada" class="mt-3" @click.stop="$('#fileInputModal').click()">
                      <p class="text-success font-weight-bold">
                        <i class="fas fa-check-circle mr-2"></i>Imagen cargada correctamente
                      </p>
                      <small class="text-muted">Haz clic en "Aceptar" para confirmar o selecciona otra imagen</small>
                    </div>
                  </div>
                </div>
                <div class="text-center mt-3">
                  <label class="btn btn-light-primary font-weight-bold">
                    <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                    <input type="file" id="fileInputModal" accept="image/*" style="display:none;" @change="handleFileUploadModal">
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
  <!-- Modal NUEVA SECCIÓN -->
<div
  class="modal fade"
  id="modal-nueva-seccion"
  tabindex="-1"
  role="dialog"
  aria-labelledby="modalNuevaSeccionLabel"
  aria-modal="false"
>
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-light-primary">
        <h4 class="modal-title text-primary font-weight-bold" id="modalNuevaSeccionLabel">
          <i class="fas fa-plus-circle text-primary mr-2"></i>Nueva sección
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">×</span>
        </button>
      </div>

      <div class="modal-body" style="background-color: #f8f9fa;">
        <div class="card card-custom mb-4">
          <div class="card-body">
            <h6 class="text-dark font-weight-bold mb-4">
              <i class="fas fa-cog text-primary mr-2"></i>Configuración básica
            </h6>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label class="font-weight-bold text-dark">Tipo de contenido <span class="text-danger">*</span></label>
                <select class="form-control form-control-lg" v-model.number="nuevo.ID_TIPO">
                  <option :value="1">Texto</option>
                  <option :value="2">HTML</option>
                  <option :value="3">Imagen</option>
                  <option :value="4">Link</option>
                  <option :value="5">Blog</option>
                  <option :value="6">Producto</option>
                  <option :value="7">Proyecto</option>
                  <option :value="8">Color</option>
                </select>
              </div>
              <div class="form-group col-md-8">
                <label class="font-weight-bold text-dark">Página <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="nuevo.PAGINA" placeholder="Ej. Contacto, About">
                <small class="form-text text-muted">Debe coincidir con el nombre de la pestaña</small>
              </div>
            </div>
            <div class="separator separator-dashed my-5"></div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="font-weight-bold text-dark">Título <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="nuevo.NOMBRE" placeholder="Ej. Título principal">
                <small class="form-text text-muted">Etiqueta visible del campo</small>
              </div>
              <div class="form-group col-md-6">
                <label class="font-weight-bold text-dark">Clave <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="nuevo.KEY" placeholder="Ej. titulo_principal">
                <small class="form-text text-muted">Identificador único sin espacios</small>
              </div>
            </div>
          </div>
        </div>
        <div class="card card-custom mb-4">
          <div class="card-body">
            <h6 class="text-dark font-weight-bold mb-4">
              <i class="fas fa-file-alt text-primary mr-2"></i>Contenido
            </h6>
            <div v-if="nuevo.ID_TIPO === 3" class="text-center p-5" style="background-color: #fff; border-radius: 0.42rem; border: 1px dashed #d1d3e0;">
              <img
                id="img-nuevo"
                :src="nuevo.VALOR ? (global_repo.replace(/\/+$/,'') + '/' + nuevo.VALOR) : 'assets/images/sin-imagen.jpg'"
                alt="Vista previa"
                class="img-thumbnail mb-4"
                style="max-width: 300px; max-height: 300px; background-color:#f3f3f3;"
              >
              <input
                ref="fileNuevo"
                type="file"
                accept="image/*"
                style="display:none"
                @change="subir_imagen_nuevo"
              >
              <div>
                <button
                  type="button"
                  class="btn btn-light-primary font-weight-bold"
                  @click="$refs.fileNuevo && $refs.fileNuevo.click()"
                >
                  <i class="fas fa-upload mr-2"></i>Seleccionar imagen
                </button>
              </div>
              <small class="form-text text-muted mt-3">La ruta se guardará automáticamente</small>
            </div>
            <div v-else>
              <textarea
                class="form-control form-control-lg"
                rows="4"
                v-model="nuevo.VALOR"
                placeholder="Escribe el contenido aquí..."
                style="white-space: pre-wrap; overflow-wrap: anywhere; resize: vertical;"
                @input="autoResize($event.target)"
              ></textarea>
              <small class="form-text text-muted mt-2">El contenido se guardará respetando saltos de línea</small>
            </div>
          </div>
        </div>
        <div class="card card-custom mb-4">
          <div class="card-body">
            <h6 class="text-dark font-weight-bold mb-4">
              <i class="fas fa-layer-group text-primary mr-2"></i>Agrupación
            </h6>
            <div class="form-group mb-4">
              <div class="radio-inline">
                <label class="radio radio-primary mr-5">
                  <input
                    type="radio"
                    id="grp-existente"
                    value="existente"
                    v-model="nuevo.MODO_GRUPO"
                  >
                  <span></span>
                  Usar grupo existente
                </label>
                <label class="radio radio-primary">
                  <input
                    type="radio"
                    id="grp-nuevo"
                    value="nuevo"
                    v-model="nuevo.MODO_GRUPO"
                  >
                  <span></span>
                  Crear nuevo grupo
                </label>
              </div>
            </div>
            <div v-if="nuevo.MODO_GRUPO === 'existente'" class="form-group">
              <label class="font-weight-bold text-dark">Selecciona un grupo <span class="text-danger">*</span></label>
              <select class="form-control form-control-lg" v-model.number="nuevo.GRUPO_EXISTENTE">
                <option
                  v-for="g in gruposDisponibles"
                  :key="'g-' + g.agrupacion"
                  :value="g.agrupacion"
                >
                  {{ g.titulo }}
                </option>
              </select>
              <small class="form-text text-muted">Se añadirá al final del grupo seleccionado</small>
            </div>
            <div v-if="nuevo.MODO_GRUPO === 'nuevo'">
              <div class="form-row">
                <div class="form-group col-md-8">
                  <label class="font-weight-bold text-dark">Nombre del grupo <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    class="form-control form-control-lg"
                    v-model.trim="nuevo.TITULO_AGRUPACION"
                    placeholder="Ej. Equipo Creativo"
                  >
                  <small class="form-text text-muted">Nombre visible del nuevo grupo</small>
                </div>
                <div class="form-group col-md-4">
                  <label class="font-weight-bold text-dark">Índice</label>
                  <input type="number" class="form-control form-control-lg" :value="siguienteIndiceGrupo" disabled>
                  <small class="form-text text-muted">Automático</small>
                </div>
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
        <button type="button" class="btn btn-primary font-weight-bold" @click="submitNuevo()">
          <i class="fas fa-save mr-2"></i>Guardar sección
        </button>
      </div>
    </div>
  </div>
</div>

<div
  class="modal fade"
  id="modal-editar-seccion"
  tabindex="-1"
  role="dialog"
  aria-labelledby="modalEditarSeccionLabel"
  aria-modal="false"
>
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-light-primary">
        <h4 class="modal-title text-primary font-weight-bold" id="modalEditarSeccionLabel">
          <i class="fas fa-edit text-primary mr-2"></i>Editar metadatos de sección
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body" style="background-color: #f8f9fa;">
        <div class="alert alert-primary fade show" role="alert">
          <div class="alert-icon">
            <i class="flaticon-info"></i>
          </div>
          <div class="alert-text">
            Puedes editar el nombre, clave, tipo y título de agrupación de la sección. El contenido se edita directamente en los campos de la vista principal.
          </div>
        </div>
        <div class="card card-custom mb-4">
          <div class="card-body">
            <h6 class="text-dark font-weight-bold mb-4">
              <i class="fas fa-cog text-primary mr-2"></i>Metadatos de la sección
            </h6>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label class="font-weight-bold text-dark">Tipo de contenido <span class="text-danger">*</span></label>
                <select class="form-control form-control-lg" v-model.number="editar.ID_TIPO">
                  <option :value="1">Texto</option>
                  <option :value="2">HTML</option>
                  <option :value="3">Imagen</option>
                  <option :value="4">Link</option>
                  <option :value="5">Blog</option>
                  <option :value="6">Producto</option>
                  <option :value="7">Proyecto</option>
                  <option :value="8">Color</option>
                </select>
              </div>
              <div class="form-group col-md-8">
                <label class="font-weight-bold text-dark">Título <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="editar.NOMBRE" placeholder="Ej. Título principal">
                <small class="form-text text-muted">Etiqueta visible del campo</small>
              </div>
            </div>
            <div class="separator separator-dashed my-5"></div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="font-weight-bold text-dark">Clave <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="editar.KEY" placeholder="Ej. titulo_principal">
                <small class="form-text text-muted">Identificador único sin espacios</small>
              </div>
              <div class="form-group col-md-6">
                <label class="font-weight-bold text-dark">Título de agrupación <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" v-model.trim="editar.TITULO_AGRUPACION" placeholder="Ej. Equipo Creativo">
                <small class="form-text text-muted">Nombre del grupo al que pertenece</small>
              </div>
            </div>
          </div>
        </div>
        <div v-if="erroresEditar.length" class="alert alert-custom alert-light-danger fade show mb-0" role="alert">
          <div class="alert-icon">
            <i class="flaticon-warning"></i>
          </div>
          <div class="alert-text">
            <ul class="mb-0 pl-3">
              <li v-for="(err, i) in erroresEditar" :key="'err-edit-' + i">{{ err }}</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary font-weight-bold" @click="submitEditar()">
          <i class="fas fa-save mr-2"></i>Actualizar sección
        </button>
      </div>
    </div>
  </div>
</div>