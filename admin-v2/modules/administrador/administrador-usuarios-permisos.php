<style>
  .role-card {
    border: 1px solid #ebedf3;
    transition: all .2s ease-in-out;
    background: #fff;
  }

  /* Seleccionado */
  .role-card--active {
    background-color: #dee7f6 !important;
    border-color: #dee7f6 !important;
  }

  .role-card--active .role-head {
    background-color: #dee7f6 !important;
    color: #0048bc !important;
    font-weight: 600;
  }

  .role-card--active .h6,
  .role-card--active .text-dark {
    color: #0048bc !important;
  }

  .role-card--active .badge-light-primary {
    background-color: #dee7f6 !important;
    color: #0048bc !important;
    border: none;
  }

  .role-card--active i {
    color: #0048bc !important;
  }

  /* Bloques internos */
  .role-card--active .module-block {
    background-color: #f1f8ff !important;
    border-color: #d9eaff !important;
  }

  /* Overrides de color negro solicitados */
  .role-desc {
    color: #1b1b1b !important;
  }

  .summary-label {
    color: #1b1b1b !important;
  }

  .role-head.btn:focus {
    outline: 0;
    box-shadow: 0 0 0 .2rem rgba(0, 72, 188, .2);
  }

  .permisos-container .modulo-section {
    border: 1px solid #e4e6ea;
    border-radius: 8px;
    overflow: hidden;
  }

  .permisos-container .modulo-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e4e6ea;
  }

  .permisos-container .vistas-container {
    background-color: white;
  }

  .permisos-container .vista-item {
    transition: all 0.2s ease;
    background-color: white;
  }

  .permisos-container .vista-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
  }

  .checkbox input[type="checkbox"]:indeterminate+span::before {
    background-color: #007bff;
    border-color: #007bff;
  }

  .checkbox input[type="checkbox"]:indeterminate+span::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 8px;
    height: 2px;
    background-color: white;
  }

  .modal-xl {
    max-width: 1200px;
  }

  .permisos-container .modulo-header[aria-expanded="true"] .fas.fa-chevron-down {
    transform: rotate(180deg);
    transition: transform 0.3s ease;
  }

  .permisos-container .modulo-header .fas.fa-chevron-down {
    transition: transform 0.3s ease;
  }

  .permisos-container .modulo-header:hover {
    background-color: #e9ecef !important;
  }

  .modulo-header[style*="cursor: not-allowed"] {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6 !important;
  }

  .modulo-header[style*="cursor: not-allowed"]:hover {
    background-color: #f8f9fa !important;
  }

  .modulo-header[style*="cursor: not-allowed"] .text-dark {
    color: #6c757d !important;
  }

  .modulo-header[style*="cursor: not-allowed"] .text-muted {
    color: #adb5bd !important;
  }

  .modulo-header .fas.fa-cube {
    color: #007bff;
  }

  .modulo-header svg {
    width: 18px;
    height: 18px;
  }

  .modulo-header:not([style*="cursor: not-allowed"]):hover {
    background-color: #e9ecef !important;
    transition: background-color 0.2s ease;
  }

  .modulo-header .fas.fa-chevron-down {
    transition: transform 0.3s ease;
  }

  .modulo-header[aria-expanded="true"] .fas.fa-chevron-down {
    transform: rotate(180deg);
  }

  .modulo-header.modulo-deshabilitado {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6 !important;
  }

  .modulo-header.modulo-deshabilitado:hover {
    background-color: #f8f9fa !important;
  }

  .modulo-header.modulo-deshabilitado .text-dark {
    color: #6c757d !important;
  }

  .modulo-header.modulo-deshabilitado .text-muted {
    color: #adb5bd !important;
  }

  .modulo-header.modulo-deshabilitado .fas.fa-chevron-down {
    color: #adb5bd !important;
  }

  .modulo-icono-svg {
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .modulo-icono-svg svg {
    width: 18px;
    height: 18px;
    fill: #007bff;
  }

  .modulo-icono-svg .svg-icon {
    width: 18px;
    height: 18px;
  }

  .modulo-icono-svg .svg-icon-primary {
    fill: #007bff;
  }

  .modulo-header.modulo-deshabilitado .modulo-icono-svg svg,
  .modulo-header.modulo-deshabilitado .modulo-icono-svg .svg-icon,
  .modulo-header.modulo-deshabilitado .modulo-icono-svg .svg-icon-primary {
    fill: #adb5bd !important;
  }

  .modulo-header.modulo-deshabilitado .fas.fa-cube {
    color: #adb5bd !important;
  }

  .mod-icon {
    width: 24px;
    height: 24px;
  }

  .mod-icon svg {
    width: 24px;
    height: 24px;
  }

  .mod-icon .svg-icon {
    width: 24px;
    height: 24px;
  }
</style>

<!-- SUBHEADER-->
<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">

    <!-- Titulo y buscador -->
    <div class="d-flex align-items-center flex-wrap mr-2">
      <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Usuarios</h6>
      <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>

      <!-- Buscador -->
      <div class="d-flex align-items-center">
        <div class="ml-5" style="width:245px;">
          <div class="input-group input-group-sm">
          <input type="text" class="form-control" placeholder="Buscar usuarios" v-model="busqueda" readonly onfocus="this.removeAttribute('readonly');">
            <div class="input-group-append">
              <span class="input-group-text"><i class="la la-search"></i></span>
            </div>
          </div>
        </div>

        <!-- Filtros -->
        <div class="ml-2 btn-group">
          <button type="button" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle"
            data-toggle="dropdown">
            <i class="fas fa-filter icon-sm"></i> Filtros
          </button>

          <div class="dropdown-menu dropdown-menu-lg p-6" style="min-width:35vw;" @click.stop>
            <form>
              <div class="row">

                <!-- Filtro Rol -->
                <div class="col-12 mb-4">
                  <div class="form-group mb-0">
                    <label for="filtro_rol">Rol</label>
                    <select id="filtro_rol" class="form-control form-control-sm form-control-solid" v-model="id_rol"
                      @change="on_filtro_change('id_rol', $event)">
                      <option value="">Todos</option>
                      <option v-for="r in roles" :key="r.ID" :value="String(r.ID)">
                        {{ r.NOMBRE }}
                      </option>
                    </select>
                  </div>
                </div>

                <!-- Filtro Estado -->
                <div class="col-6">
                  <div class="form-group mb-0">
                    <label for="filtro_estado">Estado</label>
                    <select id="filtro_estado" class="form-control form-control-sm form-control-solid" v-model="estado"
                      @change="on_filtro_change('estado', $event)">
                      <option value="">Todos</option>
                      <option value="1">Activo</option>
                      <option value="0">Inactivo</option>
                    </select>
                  </div>
                </div>

                <!-- Botón limpiar -->
                <div class="dropdown-divider col-12 my-6"></div>
                <div class="col-12 d-flex justify-content-end">
                  <button type="button" class="btn btn-primary mr-2" @click.prevent="limpiar_filtros">
                    Consultar todos
                  </button>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>

      <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
        {{ total_de_resultados }} resultados
      </span>
    </div>

    <!-- Botón nuevo -->
    <div class="d-flex align-items-center">
      <a class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
        data-placement="top" data-original-title="Configurar vista de inicio de la instancia" style="cursor:pointer;"
        @click="abrir_modal_vista_inicio_instancia()">
        Vista de inicio de instancia
      </a>
      <a class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
        data-placement="top" data-original-title="Nuevo usuario" style="cursor:pointer;"
        onclick="abrir_modal_nuevo_usuario()">
        Nuevo usuario
      </a>
    </div>
  </div>
</div>

<!-- CONTENIDO -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid"
  style="padding:0; position:relative; top:5px;">
  <div class="d-flex flex-column-fluid">
    <div class="container-fluid">
      <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding:0.5em;">
          <div class="card-body table-responsive">

            <table id="datatable-usuarios" class="table table-separate table-head-custom table-checkable">
              <thead>
                <tr>
                  <th style="width:40px;"></th>
                  <th>Nombre</th>
                  <th>Usuario</th>
                  <th>Email</th>
                  <th>Rol</th>
                  <th style="width:120px;">Estado</th>
                  <th style="width:160px;">Acciones</th>
                </tr>
              </thead>

              <tbody v-cloak>
                <tr v-for="u in page_items" :key="u.ID_USUARIO">
                  <td></td>
                  <td class="text-dark-75 font-size-lg">{{ u.NOMBRE }}</td>
                  <td>{{ u.USUARIO }}</td>
                  <td>{{ u.EMAIL }}</td>
                  <td class="text-nowrap">{{ mostrar_rol(u) }}</td>
                  <td><span :class="estado_label_class(u)">{{ u.ACTIVO == 1 ? 'Activo' : 'Inactivo' }}</span></td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button"
                        class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle"
                        data-toggle="dropdown">Opciones</button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" @click="editar_rol_usuario(u.ID_USUARIO, u.NOMBRE)">{{ (u.ROL_NOMBRE &&
                          String(u.ROL_NOMBRE).trim()) ? 'Cambiar rol' : 'Asignar rol' }}</a>
                        <a class="dropdown-item" @click="editar_permisos_manuales(u.ID_USUARIO, u.NOMBRE)">Editar
                          permisos</a>
                        <a class="dropdown-item" @click="editar_usuario(u.ID_USUARIO)">Editar</a>
                        <a class="dropdown-item" @click="configurar_vista_inicio(u.ID_USUARIO, u.NOMBRE)">Vista de
                          inicio</a>
                        <a class="dropdown-item" @click="enviar_correo_recuperar_password(u.ID_USUARIO)">Restablecer
                          contraseña por correo</a>
                        <a class="dropdown-item"
                          @click="cambiar_password_usuario(u.ID_USUARIO, u.NOMBRE)">Contraseña</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item"
                          :class="parseInt(u.ACTIVO ?? 0,10) === 1 ? 'text-danger' : 'text-primary'"
                          @click="toggle_archivar_activar_usuario(u.ID_USUARIO)"> {{ accion_activar_label(u) }}</a>
                      </div>
                    </div>
                  </td>
                </tr>

                <tr v-if="!cargando && filtered.length === 0">
                  <td colspan="7" class="text-center text-muted py-10">No se encontraron usuarios.</td>
                </tr>
                <tr v-if="cargando && page_items.length === 0">
                  <td colspan="7" class="text-center py-10">Cargando usuarios…</td>
                </tr>
              </tbody>
            </table>

            <!-- PAGINACIÓN -->
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center flex-wrap" style="float:right;">
                <div class="d-flex flex-wrap py-2 mr-3 align-items-center">
                  <span class="ml-2 my-auto">Ver</span>
                  <div class="mr-6 my-auto ml-3">
                    <select id="usuarios-length" class="form-control form-control-sm form-control-solid px-6"
                      @change="on_change_per_page" data-toggle="tooltip" data-placement="top"
                      data-original-title="Selecciona una cantidad de registros para ver por página">
                      <option value="10" selected>10 registros</option>
                      <option value="25">25 registros</option>
                      <option value="50">50 registros</option>
                      <option value="100">100 registros</option>
                    </select>
                  </div>

                  <a id="pager-first" class="btn btn-icon btn-sm btn-light mr-2 my-1" :class="{disabled: page===1}"
                    @click.prevent="set_page(1)"><i class="ki ki-bold-double-arrow-back icon-xs"></i></a>
                  <a id="pager-prev" class="btn btn-sm btn-light mr-2 my-1" :class="{disabled: page===1}"
                    @click.prevent="prev_page"><i class="ki ki-bold-arrow-back icon-xs"></i> Anterior</a>
                  <span id="pager-info" class="text-muted ml-20 mr-20 mt-5">Página {{ page }} de {{ total_pages
                    }}</span>
                  <a id="pager-next" class="btn btn-sm btn-light mr-2 my-1" :class="{disabled: page===total_pages}"
                    @click.prevent="next_page">Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i></a>
                  <a id="pager-last" class="btn btn-icon btn-sm btn-light mr-2 my-1"
                    :class="{disabled: page===total_pages}" @click.prevent="set_page(total_pages)"><i
                      class="ki ki-bold-double-arrow-next icon-xs"></i></a>
                </div>
              </div>
            </div>
            <!-- FIN PAGINACIÓN -->

          </div><!-- card-body -->
        </div><!-- card-header -->
      </div><!-- card -->
    </div><!-- container-fluid -->
  </div><!-- d-flex -->
</div><!-- content -->

<!-- Modal: Asignar rol -->
<div class="modal fade" id="modal_asignar_rol" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content" id="modal_roles_app" v-cloak>

      <!-- Header -->
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title d-flex align-items-center">
          <i class="fas fa-user-shield text-primary mr-2"></i>
          <span>
            Asignar rol a
            <span class="text-dark">{{ usuario_nombre || ('ID ' + usuario_id) }}</span>
          </span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i class="ki ki-close" aria-hidden="true"></i>
        </button>
      </div>

      <!-- Subheader -->
      <div class="px-6 pt-2 medium">
        Selecciona un rol para el usuario y revisa sus permisos activos.
      </div>

      <!-- Body -->
      <div class="modal-body pt-3" style="max-height:60vh; overflow:auto;">

        <!-- Buscador -->
        <div class="input-group input-group-sm mb-4" style="max-width:340px;">
          <div class="input-group-prepend">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
          </div>
          <input type="text" class="form-control" placeholder="Buscar rol..." v-model="busqueda">
        </div>

        <!-- Loading -->
        <div v-if="cargando" class="text-center py-5">
          <div class="spinner-border text-primary" role="status"></div>
          <div class="mt-3 text-muted">Cargando roles y permisos…</div>
        </div>

        <!-- Lista de roles -->
        <template v-else>
          <div v-if="roles_filtrados.length === 0" class="alert alert-light text-center mb-0">
            No hay roles para mostrar.
          </div>

          <div v-for="(item, idx) in roles_filtrados" :key="item.ROL.ID"
            class="role-card shadow-sm rounded-xl border mb-4" :class="{ 'role-card--active': selected_idx === idx }">
            <!-- Encabezado del rol -->
            <button type="button" class="role-head btn btn-clean text-left w-100 d-flex align-items-start p-4"
              @click="seleccionar_rol(idx)">
              <div class="flex-grow-1 pr-4">
                <div class="d-flex align-items-center">
                  <div class="font-weight-bold h6 mb-0 mr-2 text-dark">
                    {{ item.ROL.NOMBRE }}
                  </div>
                  <span v-if="selected_idx === idx" class="badge badge-light-primary">Seleccionado</span>
                </div>
                <div class="mt-1 medium" v-if="item.ROL.DESCRIPCION">{{ item.ROL.DESCRIPCION }}</div>
              </div>
              <i :class="['fas', 'ml-auto', expanded_map[idx] ? 'fa-chevron-up' : 'fa-chevron-down']"></i>
            </button>

            <!-- Cuerpo: módulos y vistas -->
            <div v-show="expanded_map[idx]" class="px-4 pb-4 pt-0">

              <!-- Resumen -->
              <div class="d-flex align-items-center px-3 py-2 bg-light rounded mb-3">
                <i class="fas fa-lock text-primary mr-2"></i>
                <strong class="text-dark small">Resumen de los módulos a los que el rol tiene permiso</strong>
              </div>

              <!-- Módulos -->
              <div v-for="mod in item.MODULOS" :key="mod.ID_MODULO" class="module-block border rounded p-3 mb-3">
                <div class="row no-gutters align-items-center">
                  <!-- Izquierda: icono + nombre -->
                  <div class="col-12 col-md-4 pr-md-3 mb-3 mb-md-0">
                    <div class="d-flex align-items-center">
                      <div class="icon-chip mr-3" v-if="mod.ICONO_V2" v-html="mod.ICONO_V2"></div>
                      <div class="icon-chip mr-3 d-flex align-items-center justify-content-center" v-else>
                        <i class="fas fa-cube"></i>
                      </div>
                      <div>
                        <div class="font-weight-600 text-dark">{{ mod.NOMBRE_MODULO }}</div>
                        <small class="text-muted" v-if="mod.ETIQUETA_MODULO">{{ mod.ETIQUETA_MODULO }}</small>
                      </div>
                    </div>
                  </div>

                  <!-- Derecha: vistas -->
                  <div class="col-12 col-md-8">
                    <ul class="perm-list list-unstyled mb-0">
                      <li v-for="vista in mod.VISTAS" :key="vista.ID" class="d-flex align-items-center mb-2">
                        <i class="fas fa-check-circle text-primary mr-2"></i>
                        <span class="text-dark-75">{{ vista.NOMBRE }}</span>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <!-- /Módulos -->

            </div>
            <!-- /Cuerpo -->
          </div>
          <!-- /v-for roles -->
        </template>
      </div>
      <!-- /Body -->

      <!-- Footer -->
      <div class="modal-footer d-flex justify-content-between align-items-center">
        <p class="mb-0">Los permisos del rol se aplicarán automáticamente al usuario seleccionado.</p>
        <div>
          <button type="button" class="btn btn-light-primary mr-2" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary"
            :disabled="selected_idx === null || asignando_id === roles_filtrados[selected_idx]?.ROL?.ID"
            @click="asignar_rol(roles_filtrados[selected_idx]?.ROL?.ID)">
            <span v-if="asignando_id === roles_filtrados[selected_idx]?.ROL?.ID"
              class="spinner-border spinner-border-sm mr-2"></span>
            Asignar rol
          </button>
        </div>
      </div>
      <!-- /Footer -->

    </div>
  </div>
</div>

<!-- Modal: Nuevo usuario -->
<div id="modal-nuevo-usuario-app"> <!-- contenedor Vue -->
  <div class="modal fade" id="modal-nuevo-usuario" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="modal-nuevo-usuario-label">
            <i class="fas fa-user-plus text-success mr-2"></i>
            Nuevo usuario
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="reset_form">
            <i aria-hidden="true" class="ki ki-close"></i>
          </button>
        </div>

        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre completo <span class="text-danger">*</span></label>
                <input v-model="form.nombre" @blur="on_nombre_blur" type="text" class="form-control"
                  placeholder="Nombre completo del usuario" required>
                <small class="form-text text-muted">Nombre completo del usuario</small>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Email <span class="text-danger">*</span></label>
                <input v-model="form.email" @blur="on_email_blur" type="email" class="form-control"
                  placeholder="correo@ejemplo.com" required>
                <small class="form-text text-muted">Email único del usuario</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Usuario <span class="text-danger">*</span></label>
                <input v-model="form.usuario" @blur="on_usuario_blur" type="text" class="form-control"
                  placeholder="nombre_usuario" required>
                <small class="form-text text-muted">Nombre de usuario único para login</small>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Contraseña <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input v-model="form.password" :type="mostrar_password ? 'text' : 'password'" class="form-control"
                    placeholder="Contraseña" required>
                  <div class="input-group-append">
                    <button @click="mostrar_password = !mostrar_password" type="button"
                      class="btn btn-outline-secondary">
                      <i :class="mostrar_password ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                    </button>
                  </div>
                </div>
                <small class="form-text text-muted">Mínimo 6 caracteres</small>
              </div>
            </div>
          </div>

          <div class="alert alert-primary">
            <i class="fas fa-info-circle"></i>
            <strong>Nota:</strong> El usuario será creado y automáticamente conectado a esta instancia.
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="reset_form">
            <i class="fas fa-times mr-1"></i> Cancelar
          </button>
          <button @click="guardar_usuario" type="button" class="btn btn-primary font-weight-bold"
            :disabled="!_validar_form().ok"
            :title="_validar_form().ok ? 'Crear usuario' : 'Completa los campos requeridos'">
            <i class="fas fa-user-plus mr-1"></i> Crear usuario
          </button>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- Modal: Usuario editar -->
<div class="modal fade" id="modal-editar-usuario" data-backdrop="static" tabindex="-1" role="dialog"
  aria-labelledby="modal-editar-usuario-label" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" id="modal-editar-usuario-app" v-cloak>
      <div class="modal-header">
        <h5 class="modal-title" id="modal-editar-usuario-label">
          <i class="fas fa-user-edit text-primary mr-2"></i> Editar usuario
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" :disabled="cargando">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group row">
          <label class="col-3 col-form-label">Nombre*</label>
          <div class="col-9">
            <input v-model.trim="form.nombre" @blur="on_nombre_blur" :disabled="cargando" type="text"
              class="form-control" maxlength="120" placeholder="Nombre completo">
            <small class="form-text text-muted">Máx. 120 caracteres.</small>
          </div>
        </div>

        <div class="form-group row">
          <label class="col-3 col-form-label">Usuario</label>
          <div class="col-9">
            <input v-model.trim="form.usuario" @blur="on_usuario_blur" :disabled="cargando" type="text"
              class="form-control" maxlength="100" placeholder="usuario.sistema">
            <small class="form-text text-muted">Máx. 100 caracteres.</small>
          </div>
        </div>

        <div class="form-group row">
          <label class="col-3 col-form-label">Email*</label>
          <div class="col-9">
            <input v-model.trim="form.email" @blur="on_email_blur" :disabled="cargando" type="email"
              class="form-control" maxlength="150" placeholder="correo@dominio.com">
            <small class="form-text text-muted">Debe ser un correo válido.</small>
          </div>
        </div>

        <!-- Teléfono -->
        <div class="form-group row">
          <label class="col-3 col-form-label">Teléfono</label>
          <div class="col-9">
            <input v-model.trim="form.telefono" @input="form.telefono = form.telefono.replace(/[^0-9+\-\s()]/g, '')"
              @blur="on_telefono_blur" :disabled="cargando" type="text" class="form-control" maxlength="30"
              placeholder="Número de teléfono">
          </div>
        </div>

        <div class="form-group row mb-0">
          <label class="col-3 col-form-label">Notas</label>
          <div class="col-9">
            <textarea v-model.trim="form.notas" @blur="on_notas_blur" :disabled="cargando" class="form-control" rows="4"
              maxlength="255" placeholder="Nota interna (opcional)"></textarea>
            <small class="form-text text-muted">Máx. 255 caracteres.</small>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"
          :disabled="cargando">Cancelar</button>
        <button type="button" class="btn btn-primary" @click="guardar_cambios" :disabled="cargando">
          <span v-if="!cargando">Actualizar</span>
          <span v-else class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          <span v-if="cargando" class="ml-2">Guardando...</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!--begin::Modal Cambiar Contraseña-->
<div class="modal fade" id="modal_cambiar_password" data-backdrop="static" tabindex="-1" role="dialog"
  aria-labelledby="modal_cambiar_password_label" aria-hidden="true" v-cloak>
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" id="modal-cambiar-password-app"> <!-- <- Vue root -->
      <div class="modal-header">
        <h5 class="modal-title" id="modal_cambiar_password_label">
          <i class="fas fa-key text-primary mr-2"></i>
          Cambiar contraseña
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
          @click="limpiar_formulario_password">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>

      <div class="modal-body">
        <div class="alert alert-primary">
          <i class="fas fa-info-circle"></i>
          <strong>Cambiando contraseña para:</strong> {{ usuario_password.NOMBRE || ('ID ' +
          (usuario_password.ID_USUARIO || '')) }}
        </div>

        <div class="form-group">
          <label>Nueva contraseña <span class="text-danger">*</span></label>
          <div class="input-group">
            <input v-model="usuario_password.NUEVA_PASSWORD" :type="mostrar_password_cambiar ? 'text' : 'password'"
              class="form-control" placeholder="Nueva contraseña" required>
            <div class="input-group-append">
              <button @click="mostrar_password_cambiar = !mostrar_password_cambiar" type="button"
                class="btn btn-outline-secondary">
                <i :class="mostrar_password_cambiar ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>
          <small class="form-text text-muted">Mínimo 6 caracteres</small>
        </div>

        <div class="form-group">
          <label>Confirmar contraseña <span class="text-danger">*</span></label>
          <div class="input-group">
            <input v-model="usuario_password.CONFIRMAR_PASSWORD" :type="mostrar_password_cambiar ? 'text' : 'password'"
              class="form-control" placeholder="Confirmar nueva contraseña" required>
            <div class="input-group-append">
              <button @click="mostrar_password_cambiar = !mostrar_password_cambiar" type="button"
                class="btn btn-outline-secondary">
                <i :class="mostrar_password_cambiar ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>
          <small class="form-text text-muted">Repite la nueva contraseña</small>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"
          @click="limpiar_formulario_password">
          <i class="fas fa-times mr-1"></i> Cancelar
        </button>
        <button @click="guardar_nueva_password" type="button" class="btn btn-primary font-weight-bold"
          :disabled="cargando || !validar_formulario_password()"
          :title="validar_formulario_password() ? 'Cambiar contraseña' : 'Completa los campos requeridos'">
          <i class="fas fa-key mr-1"></i> {{ cargando ? 'Guardando...' : 'Cambiar contraseña' }}
        </button>
      </div>
    </div>
  </div>
</div>
<!--end::Modal Cambiar Contraseña-->

<!--begin::Modal Vista de Inicio-->
<div class="modal fade" id="modal_vista_inicio" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true"
  v-cloak>
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content" id="modal-vista-inicio-app">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-home text-primary mr-2"></i>
          Vista de inicio
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="alert alert-primary">
          <i class="fas fa-info-circle"></i>
          <strong>Configurando vista de inicio para:</strong> {{ usuario_vista_inicio.NOMBRE || ('ID ' +
          (usuario_vista_inicio.ID_USUARIO || '')) }}
        </div>
        <div class="form-group">
          <label>Vista de inicio</label>
          <select v-model="vista_inicio_seleccionada" class="form-control form-control-solid">
            <option value="">Sin vista de inicio</option>
            <option v-for="v in vistas_disponibles" :key="v.ID" :value="v.ID">{{ v.MODULO }} — {{ v.NOMBRE }}</option>
          </select>
          <small class="form-text text-muted">Página principal que se abrirá al iniciar sesión</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_vista_inicio"
          :disabled="cargando">
          <span v-if="!cargando">Guardar</span>
          <span v-else class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          <span v-if="cargando" class="ml-2">Guardando...</span>
        </button>
      </div>
    </div>
  </div>
</div>
<!--end::Modal Vista de Inicio-->

<!--begin::Modal Vista de Inicio Instancia-->
<div class="modal fade" id="modal_vista_inicio_instancia" data-backdrop="static" tabindex="-1" role="dialog"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content" id="modal-vista-inicio-instancia-app" v-cloak>
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-home text-primary mr-2"></i>
          Vista de inicio de la instancia
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="alert alert-primary">
          <i class="fas fa-info-circle"></i>
          <strong>Vista por defecto</strong> que se abrirá al entrar a la instancia para todos los usuarios que no
          tengan una vista personalizada.
        </div>
        <div class="form-group">
          <label>Vista de inicio</label>
          <select v-model="vista_inicio_instancia_seleccionada" class="form-control form-control-solid">
            <option value="">Sin vista de inicio</option>
            <option v-for="v in vistas_instancia_disponibles" :key="v.ID" :value="v.ID">{{ v.MODULO }} — {{ v.NOMBRE }}
            </option>
          </select>
          <small class="form-text text-muted">Página principal de la instancia</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_vista_inicio_instancia"
          :disabled="cargando">
          <span v-if="!cargando">Guardar</span>
          <span v-else class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          <span v-if="cargando" class="ml-2">Guardando...</span>
        </button>
      </div>
    </div>
  </div>
</div>
<!--end::Modal Vista de Inicio Instancia-->

<!--begin::Modal Editar Permisos Granulares-->
<div class="modal fade" id="modal_editar_permisos_manuales" data-backdrop="static" tabindex="-1" role="dialog"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
    <div class="modal-content" id="modal-editar-permisos-app" v-cloak>
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-shield-alt text-primary mr-2"></i>
          Editar permisos de {{ usuario_permisos.NOMBRE || ('ID ' + (usuario_permisos.ID_USUARIO || '')) }}
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <i aria-hidden="true" class="ki ki-close"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-5 mb-4">
            <div class="border rounded p-3 h-100">
              <h6 class="mb-3 d-flex align-items-center">
                <i class="fas fa-user text-primary mr-2"></i> Información del usuario
              </h6>
              <div class="form-group mb-3">
                <label>Usuario</label>
                <input type="text" class="form-control" :value="usuario_permisos.NOMBRE" disabled>
                <small class="form-text text-muted">Usuario al que se le editarán los permisos</small>
              </div>
              <div class="alert alert-primary">
                <i class="fas fa-info-circle"></i>
                <strong>Control granular de permisos</strong>
                <div class="text-muted small mt-1">Activa o desactiva módulos y vistas individualmente para personalizar
                  el acceso</div>
              </div>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="border rounded p-3 h-100 d-flex flex-column">
              <div class="d-flex align-items-center mb-3">
                <i class="fas fa-shield-alt text-primary mr-2"></i>
                <h6 class="mb-0">Permisos del usuario</h6>
              </div>
              <div v-if="cargando_permisos" class="text-center py-5 border rounded">
                <div class="spinner-border text-primary" role="status"><span class="sr-only">Cargando...</span></div>
                <p class="mt-3 text-muted">Cargando permisos...</p>
              </div>
              <div v-else-if="permisos_modulos_vistas.length === 0" class="text-center py-5 border rounded">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay módulos disponibles en esta instancia</p>
              </div>
              <div v-else style="max-height:400px; overflow-y:auto;">
                <div v-for="modulo in permisos_modulos_vistas" :key="modulo.ID_MODULO" class="mb-3">
                  <div class="d-flex align-items-center p-3 rounded"
                    style="background:#f7f9fc;border:1px solid #eef2f7;">
                    <div class="mr-3 d-flex align-items-center mod-icon" v-if="modulo.ICONO_V2"
                      v-html="modulo.ICONO_V2"></div>
                    <div class="mr-3 d-flex align-items-center" v-else><i class="fas fa-cube fa-lg text-primary"></i>
                    </div>
                    <div class="flex-grow-1">
                      <div class="d-flex align-items-center">
                        <strong class="mr-2">{{ modulo.NOMBRE_MODULO }}</strong>
                        <span class="badge badge-light-primary" v-if="modulo.ETIQUETA_MODULO">{{ modulo.ETIQUETA_MODULO
                          }}</span>
                      </div>
                      <small class="text-muted" v-if="modulo.DESCRIPCION_MODULO">{{ modulo.DESCRIPCION_MODULO }}</small>
                    </div>
                    <div class="d-flex align-items-center mr-3">
                      <small class="text-muted mr-3">{{ contar_vistas_check(modulo) }}/{{ (modulo.VISTAS || []).length
                        }}</small>
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" :id="'modulo_'+modulo.ID_MODULO"
                          v-model="modulo.CHECKED" @change="toggle_modulo_check(modulo)">
                        <label class="custom-control-label" :for="'modulo_'+modulo.ID_MODULO">Todas</label>
                      </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-light" @click="modulo.EXPANDIDO = !modulo.EXPANDIDO"
                      :aria-expanded="modulo.EXPANDIDO ? 'true' : 'false'">
                      <i :class="['fas', modulo.EXPANDIDO ? 'fa-chevron-up' : 'fa-chevron-down']"></i>
                    </button>
                  </div>
                  <div v-show="modulo.EXPANDIDO" class="px-4 pb-3 pt-2"
                    style="border:1px solid #eef2f7;border-top:0;border-radius:0 0 .42rem .42rem;">
                    <ul class="list-unstyled mb-0">
                      <li v-for="vista in modulo.VISTAS" :key="vista.ID" class="py-2 d-flex align-items-center">
                        <div class="custom-control custom-switch">
                          <input type="checkbox" class="custom-control-input"
                            :id="'vista_'+modulo.ID_MODULO+'_'+vista.ID" :checked="vista.CHECKED"
                            @click="toggle_vista_check(modulo, vista, $event)">
                          <label class="custom-control-label" :for="'vista_'+modulo.ID_MODULO+'_'+vista.ID">{{
                            vista.NOMBRE }}</label>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer flex-column flex-lg-row align-items-stretch align-items-lg-center">
          <div class="d-flex">
            <button type="button" class="btn btn-light-primary font-weight-bold mr-2" data-dismiss="modal"
              :disabled="guardando_permisos">
              <i class="fas fa-times mr-1"></i> Cerrar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--end::Modal Editar Permisos Granulares-->