<style>
    .table-container {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestionar predios</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div v-if="vista_actual === 'domicilios'" class="d-flex align-items-center ml-2">
                    <div class="input-group input-group-sm d-flex align-items-center" style="width: 475px;">
                        <input type="text" v-model="busqueda" @keyup.enter="buscar()" placeholder="Buscar por paseo, tipo de predio, número de predio o sección" class="form-control">
                        <a @click="buscar()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" style="cursor: pointer;">Buscar</a>
                    </div>
                    <button type="button" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i> Filtros
                    </button>
                    <div class="dropdown-menu dropdown-menu-md" @click.stop="" style="width: 450px;">
                        <form class="px-8 py-8" @click.stop="">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="form-group mb-0">
                                        <label for="filtro_paseo">Paseo</label>
                                        <select id="filtro_paseo" v-model="filtro_paseo" class="form-control form-control-sm" @click.stop @mousedown.stop>
                                            <option value="">Todos los paseos</option>
                                            <option v-for="(paseo, index) in paseos" :key="index" :value="paseo">{{paseo}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-0">
                                        <label for="filtro_tipo_predio">Tipo de predio</label>
                                        <select id="filtro_tipo_predio" v-model="filtro_tipo_predio" class="form-control form-control-sm" @click.stop @mousedown.stop>
                                            <option value="">Todos los tipos de predio</option>
                                            <option v-for="tipo in tipos_predio" :key="tipo.ID" :value="tipo.ID">{{tipo.NOMBRE}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" @click.stop="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
                                <button type="button" @click.stop="aplicar_filtros()" class="btn btn-primary btn-sm">Aplicar</button>
                            </div>
                        </form>
                    </div>
                    <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{total_registros}} resultados</span>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <a v-if="vista_actual === 'domicilios'" @click="show_modal_asignar_tipo_predio()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para asignar tipo de predio a domicilios" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">Asignar tipo de predio</a>
                <a v-if="vista_actual === 'tipos_predio'" @click="show_modal_insertar_predio()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo predio" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">Nuevo predio</a>
            </div>
        </div>
    </div>
    <main class="d-flex flex-column-fluid" v-cloak>
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{'active': vista_actual === 'domicilios'}" @click="cambiar_vista('domicilios')" style="cursor: pointer;">
                                    <span class="nav-icon">
                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Home\Home.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24" />
                                                    <path d="M3.95709826,8.41510662 L11.47855,3.81866389 C11.7986624,3.62303967 12.2013376,3.62303967 12.52145,3.81866389 L20.0429,8.41510557 C20.6374094,8.77841684 21,9.42493654 21,10.1216692 L21,19.0000642 C21,20.1046337 20.1045695,21.0000642 19,21.0000642 L4.99998155,21.0000673 C3.89541205,21.0000673 2.99998155,20.1046368 2.99998155,19.0000673 L2.99999828,10.1216672 C2.99999935,9.42493561 3.36258984,8.77841732 3.95709826,8.41510662 Z M10,13 C9.44771525,13 9,13.4477153 9,14 L9,17 C9,17.5522847 9.44771525,18 10,18 L14,18 C14.5522847,18 15,17.5522847 15,17 L15,14 C15,13.4477153 14.5522847,13 14,13 L10,13 Z" fill="#000000" />
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                    </span>
                                    <span class="nav-text font-size-lg">Domicilios</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{'active': vista_actual === 'tipos_predio'}" @click="cambiar_vista('tipos_predio')" style="cursor: pointer;">
                                    <span class="nav-icon">
                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24" />
                                                    <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                                    <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                                    <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1" />
                                                    <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1" />
                                                    <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1" />
                                                    <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1" />
                                                    <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1" />
                                                    <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1" />
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                    </span>
                                    <span class="nav-text font-size-lg">Tipos de predio</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body table-responsive" v-if="vista_actual === 'domicilios'">
                    <div class="table-container">
                        <table id="datatable-predios" class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Paseo</th>
                                    <th scope="col">Tipo de predio</th>
                                    <th scope="col">Número del predio</th>
                                    <th scope="col">Sección</th>
                                    <th scope="col">Observaciones</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="p in predios_asignados">
                                    <tr role="row" class="odd">
                                        <td>{{p.ID}}</td>
                                        <td :id="'paseo-' + p.ID">{{p.PASEO}}</td>
                                        <td>{{p.TIPO_PREDIO_NOMBRE || '--'}}</td>
                                        <td :id="'numero_predio-' + p.ID">{{p.NUMERO_DE_PREDIO || p.NUMERO_PREDIO}}</td>
                                        <td>{{p.SECCION || '--'}}</td>
                                        <td>{{p.OBSERVACIONES || '--'}}</td>
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" :id="'dropdown-button-' + p.ID" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones</button>
                                                <div :aria-labelledby="'dropdown-button-' + p.ID + ' paseo-' + p.ID + ' numero_predio-' + p.ID" class="dropdown-menu">
                                                    <a class="dropdown-item" @click="show_modal_editar_domicilio(p.ID)">Editar</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" @click="eliminar_domicilio(p.ID)">Eliminar</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div v-if="predios_asignados.length > 0" class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="d-flex flex-wrap py-2">
                                <label for="cantidad_registros" class="ml-2 my-auto">Ver</label>
                                <div class="mr-6 my-auto ml-3" style="width: 110px;">
                                    <select id="cantidad_registros" @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida">
                                        <option v-for="(item, index) in cantidades_registros" :value="item" v-cloak>{{ item }} registros</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap py-2 mr-3">
                                <a @click="mover_pagina(1)" :disabled="pagina_actual==1" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(pagina_actual-1)" :disabled="pagina_actual==1" class="btn btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                </a>
                                <span class="text-muted ml-20 mr-20 mt-1 d-flex align-items-center" v-cloak>Página {{pagina_actual}} de {{paginas_totales}}</span>
                                <a @click="mover_pagina(pagina_actual+1)" :disabled="pagina_actual==paginas_totales" class="btn btn-sm btn-light mr-2 my-1">
                                    Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(paginas_totales)" :disabled="pagina_actual==paginas_totales" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive" v-if="vista_actual === 'tipos_predio'">
                    <table id="datatable-predios" class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Clave</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Activo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="p in tipos_predio">
                                <tr role="row" class="odd">
                                    <td>{{p.ID}}</td>
                                    <td>{{p.CLAVE || ''}}</td>
                                    <td>{{p.NOMBRE}}</td>
                                    <td>{{p.DESCRIPCION || ''}}</td>
                                    <td>
                                        <span v-if="p.ES_ACTIVO == 1" class="label label-light-success label-inline">Activo</span>
                                        <span v-if="p.ES_ACTIVO == 0" class="label label-light-danger label-inline">Inactivo</span>
                                    </td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones</button>
                                            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                <a class="dropdown-item" @click="show_modal_editar(p.ID)">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="eliminar_registro(p.ID)">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modal-insertar-domicilio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-insertar-domicilio-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-insertar-domicilio-label">Asignar tipo de predio a domicilios</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="paseo">Paseo <span class="text-danger">*</span></label>
                        <select id="paseo" v-model="obj_domicilio.PASEO" @change="cargar_domicilios_paseo()" class="form-control w-100" required>
                            <option value="" disabled selected>Selecciona un paseo</option>
                            <option v-for="(paseo, index) in paseos_sin_asignar" :key="index" :value="paseo">
                                {{ paseo }}
                            </option>
                        </select>
                    </div>
                    <div v-if="obj_domicilio.PASEO && domicilios_paseo.length > 0" class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label>Domicilios sin asignar <span class="text-danger">*</span></label>
                            <label class="checkbox checkbox-primary">
                                <input type="checkbox" @change="seleccionar_todos_domicilios()" v-model="todos_seleccionados">
                                <span></span>
                                Seleccionar todos
                            </label>
                        </div>
                        <div style="max-height: 300px; overflow-y: auto; border: 1px solid #e4e6ef; border-radius: 4px; padding: 10px;">
                            <div v-for="domicilio in domicilios_paseo" :key="domicilio.ID" class="d-flex align-items-center mb-2 p-2" style="border-bottom: 1px solid #f1f1f2; cursor: pointer;">
                                <label class="checkbox checkbox-primary mb-0 mr-3">
                                    <input type="checkbox" :value="domicilio.ID" v-model="obj_domicilio.IDS_DOMICILIOS">
                                    <span></span>
                                </label>
                                <div class="flex-grow-1" @click="toggle_domicilio(domicilio.ID)">
                                    <strong>Predio #{{domicilio.NUMERO_DE_PREDIO}}</strong>
                                    <div v-if="domicilio.SECCION" class="text-muted small">Sección: {{domicilio.SECCION}}</div>
                                </div>
                            </div>
                        </div>
                        <small class="form-text text-muted">Selecciona uno o más domicilios haciendo clic en ellos</small>
                    </div>
                    <div v-if="obj_domicilio.PASEO && domicilios_paseo.length === 0" class="alert alert-warning">
                        No hay domicilios sin asignar en este paseo
                    </div>
                    <div v-if="obj_domicilio.IDS_DOMICILIOS && obj_domicilio.IDS_DOMICILIOS.length > 0" class="form-group">
                        <label for="tipo_predio">Tipo de predio <span class="text-danger">*</span></label>
                        <select id="tipo_predio" v-model="obj_domicilio.TIPO_PREDIO" class="form-control">
                            <option value="" disabled>Selecciona un tipo de predio</option>
                            <option v-for="tipo in tipos_predio_activos" :key="tipo.ID" :value="tipo.ID">{{tipo.NOMBRE}}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="guardar_domicilio()" :disabled="!obj_domicilio.PASEO || !obj_domicilio.IDS_DOMICILIOS || obj_domicilio.IDS_DOMICILIOS.length === 0 || !obj_domicilio.TIPO_PREDIO" type="button" class="btn btn-primary font-weight-bold">Asignar tipo de predio</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-editar-domicilio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-domicilio-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-editar-domicilio-label">Editar domicilio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editar_paseo">Paseo <span class="text-danger">*</span></label>
                        <select id="editar_paseo" v-model="obj_domicilio_editar.PASEO" class="form-control" required>
                            <option value="" disabled>Selecciona un paseo</option>
                            <option v-for="paseo in paseos" :key="paseo" :value="paseo">{{paseo}}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editar_numero_predio">Número de predio <span class="text-danger">*</span></label>
                        <input id="editar_numero_predio" v-model="obj_domicilio_editar.NUMERO_PREDIO" type="text" placeholder="Ejemplo: 101-A" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="editar_tipo_predio">Tipo de predio <span class="text-danger">*</span></label>
                        <select id="editar_tipo_predio" v-model="obj_domicilio_editar.TIPO_PREDIO" class="form-control" required>
                            <option value="" disabled>Selecciona un tipo de predio</option>
                            <option v-for="tipo in tipos_predio_activos" :key="tipo.ID" :value="tipo.ID">{{tipo.NOMBRE}}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editar_seccion">Sección <span class="text-danger">*</span></label>
                        <input id="editar_seccion" v-model="obj_domicilio_editar.SECCION" type="text" placeholder="Escribe la sección" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="editar_observaciones">Observaciones <span class="text-danger">*</span></label>
                        <textarea id="editar_observaciones" v-model="obj_domicilio_editar.OBSERVACIONES" placeholder="Define si es una casa, terreno, oficina, etc." class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="actualizar_domicilio()" type="button" class="btn btn-primary font-weight-bold">Actualizar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-insertar-predio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-insertar-predio-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-insertar-predio-label">Nuevo predio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="insertar_clave">Clave</label>
                        <input id="insertar_clave" v-model="obj_predio.CLAVE" type="text" placeholder="Escribe la clave del predio" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="insertar_nombre">Nombre <span class="text-danger">*</span></label>
                        <input id="insertar_nombre" v-model="obj_predio.NOMBRE" type="text" placeholder="Escribe el nombre del predio" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="insertar_descripcion">Descripción</label>
                        <textarea id="insertar_descripcion" v-model="obj_predio.DESCRIPCION" placeholder="Escribe la descripción del predio" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>¿Es activo?</label>
                        <div>
                            <span class="switch switch-primary">
                                <label>
                                    <input id="insertar_activo" type="checkbox" v-model="obj_predio.ACTIVO">
                                    <span></span>
                                </label>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="guardar_predio()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-editar-predio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-predio-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-editar-predio-label">Editar predio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editar_clave">Clave</label>
                        <input id="editar_clave" v-model="obj_predio_editar.CLAVE" type="text" placeholder="Escribe la clave del predio" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editar_nombre_predio">Nombre <span class="text-danger">*</span></label>
                        <input id="editar_nombre_predio" v-model="obj_predio_editar.NOMBRE" type="text" placeholder="Escribe el nombre del predio" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editar_descripcion_predio">Descripción</label>
                        <textarea id="editar_descripcion_predio" v-model="obj_predio_editar.DESCRIPCION" placeholder="Escribe la descripción del predio" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>¿Es activo?</label>
                        <div>
                            <span class="switch switch-primary">
                                <label>
                                    <input id="editar_activo_predio" type="checkbox" v-model="obj_predio_editar.ES_ACTIVO">
                                    <span></span>
                                </label>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="actualizar_predio(obj_predio_editar.ID)" type="button" class="btn btn-primary font-weight-bold">Actualizar</button>
                </div>
            </div>
        </div>
    </div>
</div>