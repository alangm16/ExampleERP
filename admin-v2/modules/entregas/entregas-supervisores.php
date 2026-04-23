<style>
#datatable-supervisores td.col-acciones { overflow: visible !important; position: relative; }
#datatable-supervisores thead th, #datatable-supervisores tbody td { vertical-align: middle; }

.col-id { width: 7%; }
.col-nombre { width: 20%; }
.col-email { width: 25%; }
.col-instituto { width: 18%; }
.col-telefono { width: 14%; }
.col-estatus { width: 10%; }
.col-acciones { width: 15%; }

#datatable-supervisores td { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
#datatable-supervisores td.col-email { white-space: normal; }

#datatable-supervisores th.col-id, #datatable-supervisores td.col-id { width: 7% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-nombre, #datatable-supervisores td.col-nombre { width: 20% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-email, #datatable-supervisores td.col-email { width: 25% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-instituto, #datatable-supervisores td.col-instituto { width: 18% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-telefono, #datatable-supervisores td.col-telefono { width: 14% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-estatus, #datatable-supervisores td.col-estatus { width: 10% !important; min-width: auto !important; max-width: none !important; }
#datatable-supervisores th.col-acciones, #datatable-supervisores td.col-acciones { width: 15% !important; min-width: auto !important; max-width: none !important; }

.card-body.table-responsive { overflow: visible !important; position: relative; }
.dropdown-menu.show { z-index: 9999 !important; }

.center-tbl { text-align: center; }
#datatable-alumnos-edit thead th {
    position: sticky;
    top: 0;
    background: white;
    z-index: 1050;
}

</style>

<div id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="d-flex align-items-center justify-content-between w-100" style="gap: 1rem;">
            <div class="d-flex align-items-center" style="gap:1rem; flex-wrap: nowrap;">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Supervisores</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div style="width: 275px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input
                            type="text"
                            v-model="filtro"
                            v-on:keyup.enter="ejecutar_busqueda_alumnos"
                            placeholder="Buscar supervisor (min. 2 caracteres)..."
                            class="form-control"
                            :disabled="isLoading"
                        />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <div v-if="isLoading" class="spinner spinner-sm spinner-primary"></div>
                                <span v-else class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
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
            </div>
            <div class="d-flex align-items-center ml-3">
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
                                    <option :value="1">Activos</option>
                                    <option :value="0">Inactivos</option>
                                    <option :value="null">Todos los estatus</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Instituto</label>
                                <select v-model="filtro_instituto" class="form-control form-control-sm">
                                    <option :value="null">Todos los institutos</option>
                                    <option v-for="instituto in institutos_disponibles" :key="instituto" :value="instituto">{{ instituto }}</option>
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
            <span class="text-dark-50 font-weight-bold mr-5" id="kt_subheader_total">{{ total_de_resultados }} resultados</span>
            <div class="d-flex align-items-center" style="margin-left:auto;">
                <a class="btn btn-primary font-weight-bold btn-sm mr-2" data-toggle="modal" data-target="#modalNuevoSupervisor">
                    Nuevo supervisor
                </a>
            </div>
        </div>
    </div>
    <div class="content d-flex flex-column flex-column-fluid" style="padding:0; position:relative; top:5px;">
        <div class="d-flex flex-column-fluid">
            <div class="container-fluid" v-cloak>
                <div class="card card-custom">
                    <div class="card-body table-responsive">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-supervisores">
                            <thead>
                                <tr>
                                    <th class="col-id">ID</th>
                                    <th class="text-center col-nombre">Nombre</th>
                                    <th class="text-center col-email">Email</th>
                                    <th class="text-center col-instituto">Instituto</th>
                                    <th class="text-center col-telefono">Teléfono</th>
                                    <th class="text-center col-estatus">Estatus</th>
                                    <th class="text-center col-acciones">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="isLoading">
                                    <td colspan="7" class="text-center py-10">
                                        <div class="spinner spinner-primary spinner-lg"></div>
                                        <p class="mt-3 text-muted">Cargando supervisores...</p>
                                    </td>
                                </tr>
                                <tr v-else-if="!isLoading && (!supervisores || supervisores.length === 0)">
                                    <td colspan="7" class="text-center py-10">
                                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No se encontraron supervisores con los criterios seleccionados.</p>
                                        <button @click="limpiar_filtros()" class="btn btn-light-primary btn-sm">Limpiar filtros</button>
                                    </td>
                                </tr>
                                <template v-else v-for="s in supervisores" :key="s.ID">
                                    <tr role="row" class="odd">
                                        <td class="dtr-control col-id" tabindex="0">{{ s.ID }}</td>
                                        <td class="col-nombre" style="min-width:230px;max-width:230px;">{{ s.NOMBRE }} {{ s.APELLIDOS || "" }}</td>
                                        <td class="col-email" style="min-width:230px;max-width:230px;">{{ s.CORREO }}</td>
                                        <td class="col-instituto" style="min-width:230px;max-width:230px;">{{ s.INSTITUTO }}</td>
                                        <td class="col-telefono" style="min-width:230px;max-width:230px;">{{ s.TELEFONO }}</td>
                                        <td class="col-estatus" style="min-width:230px;max-width:230px;">
                                            <span :class="(s.ACTIVO == 1 || s.ESTATUS == 1)
                                            ? 'label label-light-success label-inline'
                                            : 'label label-light-danger label-inline'">
                                                {{ (s.ACTIVO == 1 || s.ESTATUS == 1) ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td class="col-acciones">
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" @click="editar_supervisor(s.ID)">Editar</a>
                                                    <a class="dropdown-item" @click="baja_supervisor(s.ID)"> Eliminar Supervisor</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalNuevoSupervisor" tabindex="-1" aria-labelledby="modalNuevoSupervisorLabel"
        data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalNuevoSupervisorLabel">Nuevo Supervisor</h1>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-row mb-3 align-items-center justify-content-evenly">
                        <div class="col-3">
                            <label class="form-label"><abbr style="color: #e02b27" title="Obligatorio">*</abbr> Nombre completo:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" v-model="supervisor_datos.NOMBRE" required class="form-control" :class="{'is-invalid': usuario_existe}" placeholder="Ejemplo: Juan Carlos">
                            <div v-if="validando_usuario" class="text-muted small mt-1">
                                <i class="fas fa-spinner fa-spin"></i> Verificando disponibilidad...
                            </div>
                            <div v-if="usuario_existe && !validando_usuario" class="text-danger small mt-1">
                                <i class="fas fa-exclamation-triangle"></i> Este nombre de usuario ya existe en el panel
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-3 align-items-center">
                        <div class="col-3">
                            <label class="form-label"><abbr style="color: #e02b27" title="Obligatorio">*</abbr> Apellidos completos:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" v-model="supervisor_datos.APELLIDOS" required class="form-control" :class="{'is-invalid': usuario_existe}" placeholder="Ejemplo: Pérez García">
                        </div>
                    </div>
                    <div v-if="usuario_existe && sugerencias_usuario.length > 0" class="mb-3">
                        <div class="alert alert-primary d-flex align-items-center p-3 mb-2">
                            <i class="fas fa-lightbulb text-primary mr-3"></i>
                            <div class="flex-grow-1">
                                <strong class="d-block mb-1">Sugerencias de usuario disponibles:</strong>
                                <small class="text-muted">Estas sugerencias incluyen el <strong>nombre completo</strong> y <strong>apellidos completos</strong>. Haz clic en una sugerencia para aplicarla automáticamente.</small>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                            <button
                                v-for="(sugerencia, index) in sugerencias_usuario"
                                :key="index"
                                @click="usar_sugerencia(sugerencia)"
                                class="btn btn-light-primary btn-sm font-weight-bold"
                                type="button">
                                <i class="fas fa-check-circle mr-1"></i>
                                <span class="text-uppercase">{{ sugerencia }}</span>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-3 align-items-center">
                        <div class="col-3">
                            <label class="form-label"><abbr style="color: #e02b27" title="Obligatorio">*</abbr> Correo:</label>
                        </div>
                        <div class="col-9">
                            <input type="email" v-model="supervisor_datos.CORREO" required class="form-control" placeholder="Ejemplo: juan.perez@ejemplo.com">
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-3 align-items-center">
                        <div class="col-3">
                            <label class="form-label"><abbr style="color: #e02b27" title="Obligatorio">*</abbr> Telefono:</label>
                        </div>
                        <div class="col-9">
                            <input type="tel" v-model="supervisor_datos.TELEFONO" required class="form-control" placeholder="Ejemplo: 5512345678" maxlength="10" @input="validar_telefono">
                            <div v-if="supervisor_datos.TELEFONO && supervisor_datos.TELEFONO.replace(/\D/g, '').length !== 10" class="text-danger small mt-1">
                                <i class="fas fa-exclamation-triangle"></i> El teléfono debe tener exactamente 10 números
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-3 align-items-center">
                        <div class="col-3">
                            <label class="form-label"><abbr title="Obligatorio" style="color: #e02b27">*</abbr> Instituto:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" v-model="supervisor_datos.INSTITUTO" required class="form-control" placeholder="Ejemplo: Universidad Nacional">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="validar_datos_supervisor()">Continuar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalAgregarAlumnosASupervisor" tabindex="-1"
        aria-labelledby="modalAgregarAlumnosASupervisorLabel" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalAgregarAlumnosASupervisorLabel">Asignar alumnos</h1>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-separate table-hover table-head-custom table-checkable"
                        id="datatable-alumnos">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Telefóno</th>
                                <th>Estado</th>
                                <th>Fecha de nacimiento</th>
                                <th>Sexo</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        data-target="#modalNuevoSupervisor" data-toggle="modal">Regresar</button>
                    <button type="button" class="btn btn-primary" @click="submitSupervisor()">Continuar</button>
                </div>
            </div>
        </div>
    </div>
    
	<div class="modal fade" id="modalEditarAlumnosASupervisor" tabindex="-1"
	    aria-labelledby="modalEditarAlumnosASupervisorLabel" data-backdrop="static" aria-hidden="true">
	    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered" style="max-width: 75vw; width: 75vw; max-height: 65vh;">
	        <div class="modal-content h-100">
	            <div class="modal-header sticky-top bg-white" style="z-index: 1050;">
	                <div class="d-flex align-items-center flex-wrap w-100" style="gap:0.5rem;">
	                    <h1 class="modal-title fs-5" id="modalEditarAlumnosASupervisorLabel">Asignar alumnos</h1>
	                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
	                    <div style="flex: 0 0 300px;">
	                        <div class="input-group input-group-sm input-group-solid">
	                            <input
	                                type="text"
	                                v-model="filtro_alumnos"
	                                v-on:keyup.enter="ejecutar_busqueda_alumnos()"
	                                placeholder="Buscar alumno (min. 2 caracteres)..."
	                                class="form-control"
	                                :disabled="isLoadingAlumnos"
	                            />
	                            <div class="input-group-append">
	                                <span class="input-group-text">
	                                    <div v-if="isLoadingAlumnos" class="spinner spinner-sm spinner-primary"></div>
	                                    <span v-else class="svg-icon">
	                                    </span>
	                                </span>
	                            </div>
	                        </div>
	                    </div>
                         <div class="d-flex align-items-center" style="gap:0.75rem; flex: 0 0 auto;">
	                        <div class="btn-group">
	                            <button class="btn btn-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
	                                <i class="fas fa-filter icon-sm"></i> Filtros
	                            </button>
	                            <div class="dropdown-menu p-4" @click.stop="" style="width:200px;">
	                                <div class="form-group">
                                        <label>Cupon</label>
                                        <select v-model="filtro_cupon" class="form-control form-control-sm">
                                            <option :value="null">Todos los cupones</option>
                                            <option v-for="cupon in cupon" :key="cupon" :value="cupon">{{ cupon }}</option>
                                        </select>
                                    </div>
                                <div class="form-group" @click.stop="">
                                        <label>Estado</label>
                                        <select v-model="filtro_estado_publico" class="form-control form-control-sm">
                                            <option :value="null">Todos los estados</option>
                                            <option v-for="estado in estadosMexico" :key="estado" :value="estado">{{ estado }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group" @click.stop="">
                                        <label>Genero</label>
                                        <select v-model="filtro_sexo" class="form-control form-control-sm">
                                            <option :value="null">Genero</option>
                                            <option v-for="sexo in sexo" :key="sexo" :value="sexo">{{ sexo }}</option>
                                        </select>
                                    </div>
	                                <div class="d-flex justify-content-end pt-4">
	                                    <button type="button" @click="limpiar_filtros_alumnos()" class="btn btn-light btn-sm mr-2">Limpiar</button>
	                                    <button type="button" @click="get_all_editarsupervisor()" class="btn btn-primary btn-sm">Aplicar</button>
	                                </div>
	                            </div>
	                        </div>
                             <div>
	                        <span class="text-dark-50 font-weight-bold">{{ total_de_resultados_alumnos }} resultados</span>
	                    </div>
	                </div>

                        <div class="d-flex align-items-center ml-auto" style="gap:0.5rem;">
                            <button type="button" class="btn btn-primary" @click="asignar_alumno()">Marcar todos</button>
                            <button type="button" class="btn btn-secondary" @click="eliminar_alumno()">Quitar todos</button>
                        </div>
	                </div>
	            </div>
	            <div class="modal-body p-0" style="overflow: hidden;">
	                <div class="h-100 d-flex flex-column">
	                    <div class="flex-grow-1" style="overflow: auto; position: relative;">
	                        <div class="container-fluid h-100">
	                            <div class="card card-custom h-100">
	                                <div class="card-body table-responsive p-0">
	                                    <table class="table table-separate table-head-custom table-checkable" id="datatable-alumnos-edit">
	                                        <thead class="sticky-top" style="z-index: 1040;">
	                                            <tr>
	                                                <th class="col-id text-center"></th>
	                                                <th class="col-id text-center">ID</th>
	                                                <th class="col-nombre text-center">Nombre</th>
	                                                <th class="col-email text-center">Email</th>
	                                                <th class="col-telefono text-center">Teléfono</th>
                                                    <th class="col-cupon text-center">Cupon</th>
	                                                <th class="col-estado text-center">Estado</th>
	                                                <th class="col-fecha text-center">Fecha Nac.</th>
	                                                <th class="col-sexo text-center">Sexo</th>
	                                            </tr>
	                                        </thead>
	                                        <tbody>
	                                            <tr v-if="isLoadingAlumnos">
	                                                <td colspan="11" class="text-center py-10">
	                                                    <div class="spinner spinner-primary spinner-lg"></div>
	                                                    <p class="mt-3 text-muted">Cargando alumnos...</p>
	                                                </td>
	                                            </tr>
	                                            <tr v-else-if="!alumnosEdit || alumnosEdit.length === 0">
	                                                <td colspan="11" class="text-center py-10">
	                                                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
	                                                    <p class="text-muted">No se encontraron alumnos.</p>
	                                                    <button @click="limpiar_filtros_alumnos()" class="btn btn-light-primary btn-sm">Limpiar filtros</button>
	                                                </td>
	                                            </tr>
	                                            <tr v-else v-for="al in alumnosEdit" :key="al.ID">
	                                                <td class="text-center">
	                                                    <input type="checkbox"
	                                                        class="form-check-input m-0"
	                                                        v-model="alumnosAEditar"
                                                            :value="al.ID">
	                                                </td>
	                                                <td class="text-center">{{ al.ID }}</td>
	                                                <td>{{ al.NOMBRE }} {{ al.APELLIDOS }}</td>
	                                                <td>{{ al.EMAIL }}</td>
	                                                <td>{{ al.TELEFONO }}</td>
                                                    <td>{{ limpiarCupon(al.CUPON) }}</td>
	                                                <td>{{ al.ESTADO }}</td>
	                                                <td>{{ al.FECHA_NACIMIENTO }}</td>
	                                                <td>{{ al.SEXO }}</td>
	                                            </tr>
	                                        </tbody>
	                                    </table>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="border-top bg-white p-3 sticky-bottom">
	                        <div class="d-flex justify-content-between align-items-center flex-wrap">
	                            <div class="d-flex align-items-center" style="gap:0.5rem;">
	                                <div class="ml-2 my-auto">Ver</div>
                                        <select @change="cambiar_cantidad_registros_alumnos"
                                            class="form-control form-control-sm form-control-solid mr-3"
                                            v-model="cantidad_registros_elegida_alumnos"
                                            style="min-width: 120px;">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">
                                                {{ item }} registros
                                            </option>
                                        </select>
	                            </div>
	                            <div class="d-flex align-items-center" style="gap:0.25rem;">
	                                <a @click="mover_pagina_alumnos(1)" :class="(pagina_actual_alumnos==1)?'disabled':''" class="btn btn-icon btn-sm btn-light">
	                                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
	                                </a>
	                                <a @click="mover_pagina_alumnos(pagina_actual_alumnos-1)" :class="(pagina_actual_alumnos==1)?'disabled':''" class="btn btn-sm btn-light">
	                                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
	                                </a>
	                                <span class="mx-2">Página {{ pagina_actual_alumnos }} de {{ total_de_paginas_alumnos }}</span>
	                                <a @click="mover_pagina_alumnos(pagina_actual_alumnos+1)" :class="(pagina_actual_alumnos==total_de_paginas_alumnos)?'disabled':''" class="btn btn-sm btn-light">
	                                    Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
	                                </a>
	                                <a @click="mover_pagina_alumnos(total_de_paginas_alumnos)" :class="(pagina_actual_alumnos==total_de_paginas_alumnos)?'disabled':''" class="btn btn-icon btn-sm btn-light">
	                                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
	                                </a>
	                            </div>
                            <div class="d-flex align-items-center" style="gap:0.5rem;">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary submitEdit" @click="modo_supervisor === 'nuevo' ? submit_supervisor() : edit_supervisor()" :disabled="modo_supervisor === 'nuevo' && (!alumnosAEditar || alumnosAEditar.length === 0)">
                                    Guardar
                                </button>
                            </div>
                            <div v-if="modo_supervisor === 'nuevo' && (!alumnosAEditar || alumnosAEditar.length === 0)" class="alert alert-warning mt-2 mb-0">
                                <small><i class="fas fa-exclamation-triangle mr-1"></i> Debes seleccionar al menos un alumno antes de guardar</small>
                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
</div>