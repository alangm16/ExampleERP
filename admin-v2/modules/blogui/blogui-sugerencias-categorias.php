<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content" class="content d-flex flex-column flex-column-fluid"
    style="padding: 0px; position: relative; top: 15px;">

    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();"
                    class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                    data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de Categorías</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>

                <div class="ml-5" v-if="tabActivo === 'sugerencias'">
                    <div class="d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="filtroDropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Filtrar por
                            </button>
                            <div class="dropdown-menu" aria-labelledby="filtroDropdown">
                                <a class="dropdown-item" href="#" onclick="app.cambiarFiltro('PENDIENTE')">
                                    Pendientes
                                </a>
                                <a class="dropdown-item" href="#" onclick="app.cambiarFiltro('APROBADO')">
                                    Aprobadas
                                </a>
                                <a class="dropdown-item" href="#" onclick="app.cambiarFiltro('RECHAZADO')">
                                    Rechazadas
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center" v-if="tabActivo === 'gestionar'">
                <button class="btn btn-primary font-weight-bold" @click="abrirModalCrear()">
                    <i class="fa fa-plus"></i>
                    Crear
                </button>
            </div>

        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-tabs-lg nav-bold nav-tabs-line" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab_sugerencias" @click="tabActivo = 'sugerencias'">
                                    <span class="nav-text">Sugerencias de Usuarios</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab_gestionar" @click="activarTabGestionar">
                                    <span class="nav-text">Gestionar Categorías</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div class="tab-content mt-5">
                        
                        <div class="tab-pane active" id="tab_sugerencias" role="tabpanel">
                            <table class="table table-separate table-hover table-head-custom table-checkable"
                                id="datatable-sugerencias">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre Categoria</th>
                                        <th>Motivo</th>
                                        <th>ID Usuario</th>
                                        <th>Usuario</th>
                                        <th>Nombre Usuario</th>
                                        <th>Estatus</th>
                                        <th>Fecha de creación</th>
                                        <th>Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    </tbody>
                            </table>
                        </div>
                        
                        <div class="tab-pane" id="tab_gestionar" role="tabpanel">
                            
                            <table class="table table-separate table-hover table-head-custom table-checkable"
                                id="datatable-categorias">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Icono</th>
                                        <th>Nombre</th>
                                        <th>Fecha de Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    </tbody>
                            </table>
                        </div>

                    </div>
                </div> </div> </div> </div> <div class="modal fade" :class="{ 'show': modalVisible }" id="modalCategoria" tabindex="-1" role="dialog"
        aria-modal="true" aria-hidden="true" :style="{ 'display': modalVisible ? 'block' : 'none', 'z-index': 1051 }" @click.self="cerrarModal">
      
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" v-if="modalModoEdicion">Editar Categoría</h5>
            <h5 class="modal-title" v-else>Crear Categoría</h5>

            <button type="button" class="close" @click="cerrarModal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body">
            <form @submit.prevent="guardarCategoria">
              <div class="form-group">
                <label>Nombre de la Categoría *</label>
                <input type="text" class="form-control"
                      v-model="categoriaActual.NOMBRE"
                      placeholder="Ej: Tecnología" required>
              </div>

              <div class="form-group">
                <label>Icono de la Categoría</label>
                <p class="text-muted small">Sube una imagen (se recortará a formato 1:1, cuadrado)</p>

                <input type="file" id="fileInputCategoria" @change="onFileChange" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-light-primary btn-sm"
                        onclick="document.getElementById('fileInputCategoria').click()">
                          <i class="fa fa-upload"></i> Seleccionar Imagen
                    </button>

                <div v-if="croppedPreviewSrc" class="mt-4 text-center">
                  <label>Vista Previa:</label><br>
                  <img :src="croppedPreviewSrc" class="img-fluid rounded"
                      style="max-height: 150px; border: 1px solid #eee;">
                </div>
              </div>
            </form>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="cerrarModal">Cancelar</button>
            <button type="button" class="btn btn-primary" @click="guardarCategoria" :disabled="guardando">
              <span v-if="guardando" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              {{ guardando ? 'Guardando...' : 'Guardar' }}
            </button>
          </div>
        </div>
      </div>
    </div>
    
    <div v-show="modalVisible" class="modal-backdrop fade" :class="{ 'show': modalVisible }"></div>


    <div class="modal fade" id="modalCropperCategorias" tabindex="-1" role="dialog" style="z-index: 1051;" aria-labelledby="modalCropperLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCropperLabel">Recortar Icono</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="max-height: 500px;">
                        <img id="cropperImageCategoria" style="max-width: 100%;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Confirmar Recorte</button> 
                </div>
            </div>
        </div>
    </div>
    </div>  