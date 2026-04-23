<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <!--begin::Info-->
    <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Log Errores</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar errores" data-toggle="tooltip" data-placement="top" data-original-title="Buscar errores por su tipo de error, servicio, ubicación o ID " class="form-control">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"></rect>
                                            <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                            <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
                                        </g>
                                    </svg>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
                    Buscar
                </a>
            </div>
            <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                {{total_de_resultados}} resultados
            </span>
            <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                Sin resultados
            </span>
        </div>
        <!--end::Info-->
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <!--begin::Card-->
            <div class="card card-custom" style="height: 100%;">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-errores">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>INSTANCIA</th>
                                    <th>TIPO</th>
                                    <th width="20%">DESCRIPCION</th>
                                    <th>STATUS</th>
                                    <th width="10%">SERVICIO</th>
                                    <th>UBICACION</th>
                                    <th>PRIORIDAD</th>
                                    <th>CONTROL</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="errores.length > 0">
                                    <tr v-for="e in errores" role="row" class="odd" :key="e.id">
                                        <td>{{e.ID}}</td>
                                        <td>
                                            {{e.NOMBRE_INSTANCIA}}<br>
                                            <span class="text-muted">(ID: {{e.ID_INSTANCIA}})</span>
                                        </td>
                                        <td>{{e.TIPO}}</td>
                                        <td width="20%" style="max-width: 90px; word-wrap: break-word;">{{e.DESCRIPCION}}</td>
                                        <td>
                                            <span class="label label-inline label-light-default font-weight-bold" :class="e.STATUS=='RESUELTO'? 'label-success' : e.STATUS=='CREADO'? 'label-primary' : 'label-secundary'">
												{{e.STATUS}}
											</span>
                                        </td>
                                        <td width="10%" style="max-width: 45px; word-wrap: break-word;">{{e.RUTA_SERVICIO}}</td>
                                        <td>{{e.UBICACION_ARCHIVO}}</td>
                                        <td>
                                            <span v-if="e.PRIORITARIO == 1" class="label label-inline label-light-default font-weight-bold label-danger">ALTA</span>
                                            <span v-else-if="e.PRIORITARIO == 0" class="label label-inline label-light-default font-weight-bold label-success">NORMAL</span>
                                            <span v-else>OTRO</span>
                                        </td>
                                        <td>
                                            Creado: <span class="text-muted">{{e.NOMBRE_USUARIO_CREACION??'Sistema'}} ({{e.ID_USUARIO_CREACION??'-'}}) el {{e.FECHA_CREACION}}</span> <br>
                                            Actualizado: <span class="text-muted">{{e.NOMBRE_USUARIO_ACTUALIZACION??'Sistema'}} ({{e.ID_USUARIO_ACTUALIZACION??'-'}}) el {{e.FECHA_ACTUALIZACION}}</span> <br>
                                        </td>
                                        <td>
                                            <div class="btn-group dropdown" v-if="e.STATUS != 'RESUELTO'">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" v-if="e.PRIORITARIO == '0'" @click="modificar_prioridad(e.ID)">Convertir a prioritario</a>
                                                    
                                                    <div class="dropdown-divider">Cambiar estado</div>

                                                    <a class="dropdown-item" v-if="e.STATUS != 'ATENDIDO' && (e.STATUS == 'CREADO' || e.STATUS == 'APLAZADO')" @click="set_status(e.ID, 'ATENDIDO')">Atendido</a>
                                                    <a class="dropdown-item" v-if="e.STATUS != 'APLAZADO' && e.PRIORITARIO == '0'" @click="set_status(e.ID, 'APLAZADO')">Aplazado</a>
                                                    <a class="dropdown-item" v-if="e.STATUS != 'RESUELTO' && e.STATUS == 'ATENDIDO'" @click="set_status(e.ID, 'RESUELTO')">Resuelto</a>
                                                </div>
                                            </div>
                                            <span v-else>-</span>
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        <div v-if="errores.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-3">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                            <!--end:: Pagination-->
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
</div>