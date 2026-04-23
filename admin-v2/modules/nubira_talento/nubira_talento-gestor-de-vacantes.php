<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Vacantes</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- BEGIN: Filtros de búsqueda -->
            <div class="d-flex align-items-center">
				<div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Buscar por departamento" class="form-control">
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
				<div class="ml-2" style="width: 175px;">
					<select @click="" class="form-control form-control-sm form-control-solid" data-var-name="status_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un status de las vacantes" v-select2-appsearch>
						<option :value="null">Todos los status</option>
						<option v-for="status in lista_status" :value="status.ID">{{ status.NOMBRE }}</option>
					</select>
				</div>				
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<!-- END: Filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="abrir_modal()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar nueva vacante"> Agregar vacante </a>
		</div>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-salida">
							<thead>
								<tr>
									<th>VACANTE</th>
									<th>MODALIDAD</th>
									<th>TIPO DE CONTRATO</th>
									<th>DEPARTAMENTO</th>
									<th>TIPO DE PERSONAL</th>
									<th>NO. SOLICITUDES</th>
                                    <th>ESPACIOS</th>
									<th>
										STATUS
										<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Campo: STATUS" data-content="
												ACTIVA: Vacante abierta<br><br>
												EN SELECCIÓN: En revisión y selección de candidatos<br><br>
												CERRADA: Proceso finalizado<br>												
											">
											<sup>?</sup>
										</span>
									</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
                                    <template v-if="lista_vacantes.length > 0">
									<tr v-for="vacante in lista_vacantes" role="row" class="odd">
										<td>{{vacante.NOMBRE}}</td>
										<td>{{vacante.MODALIDAD}}</td>
										<td>{{vacante.TIPO_CONTRATO}}</td>
										<td>{{vacante.DEPARTAMENTO}}</td>
                                        <td>{{vacante.PERSONAL_LABORAL}}</td>
                                        <td>{{vacante.NO_SOLICITUDES}}</td>
                                        <td>{{vacante.ESPACIOS_DISPONIBLES}}</td>
                                        <td v-if="vacante.NOMBRE">
                                            <span class="label label-inline label-light-primary font-weight-bold" v-if="vacante.NOMBRE_STATUS === 'ACTIVA'">
                                                {{ vacante.NOMBRE_STATUS }}
                                            </span>
                                            <span class="label label-inline label-light-danger font-weight-bold" v-else-if="vacante.NOMBRE_STATUS === 'CERRADA'">
                                                {{ vacante.NOMBRE_STATUS }}
                                            </span>
                                            <span class="label label-inline font-weight-bold" v-else="vacante.NOMBRE_STATUS === 'EN SELECCIÓN'">
                                                {{ vacante.NOMBRE_STATUS }}
                                            </span>
                                        </td>
                                        <td v-if="vacante.NOMBRE">
                                            <div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="revisar_detalle_vacante(vacante.ID)">Proceso</a>
													<a class="dropdown-item" @click="abrir_modal_editar(vacante.ID)">Editar</a>	
                                                    <a class="dropdown-item" @click="eliminar_vacante(vacante.ID, vacante.NOMBRE)">Eliminar</a>																									
												</div>
											</div>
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
						<div v-if="lista_vacantes.length > 0" class="col-12">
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
	<!-- Formulario para enviar por método más seguro que permalink el id de la vacante a cargar -->
	<form id="form-cargar-detalle-vacante" method="POST" action="" style="display:none;" @submit.prevent>
		<input type="hidden" id="id_vacante_detalle" name="id_vacante_detalle" value="">
	</form>
	<!-- Fin form -->
</div>

<div class="modal fade" id="vue-modal-agregar-editar-vacante" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar Vacante</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="nav nav-tabs px-2 mt-4">
                <li class="nav-item">
                    <a @click="cambiar_tab('tab_descripcion')" class="nav-link" :class="{active: tab_activa === 'tab_descripcion'}" style="cursor: pointer;">Añadir descripción</a>
                </li>
                <li class="nav-item">
                    <a @click="cambiar_tab('tab_requisitos')" class="nav-link" :class="{active: tab_activa === 'tab_requisitos'}" style="cursor: pointer;">Añadir requisitos</a>
                </li>
            </div>

            <form @submit.prevent="submit_vacante">
                <div class="modal-body">
                    <div v-show="tab_activa === 'tab_descripcion'" id="tab_descripcion" class="row">
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Nombre del puesto<span class="text-danger">*</span>
                            </label>
                            <input v-model="NOMBRE_PUESTO" type="text" required class="form-control" placeholder="ej. Desarrollador Fullstack">
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Seleccionar modalidad<span class="text-danger">*</span>
                            </label>
                            <select v-model="MODALIDAD" class="custom-select" required>
                                <option disabled selected>Escoge una opción...</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Remoto">Virtual</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Descripción del puesto <span class="text-danger">*</span>
                            </label>
                            <textarea v-model="DESCRIPCION_DEL_PUESTO" required class="form-control" rows="5"></textarea>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="row">
                                <div class="form-group col-sm-12 col-md-12">
                                    <label>
                                        Seleccionar el tipo de empleo<span class="text-danger">*</span>
                                    </label>
                                    <select v-model="TIPO_DE_EMPLEO" required class="custom-select">
                                        <option disabled selected>Escoge una opción...</option>
                                        <option value="Tiempo completo">Tiempo Completo</option>
                                        <option value="Medio tiempo">Medio Tiempo</option>
                                        <option value="Programa de internship">Programa de internship</option>
                                    </select>
                                </div>
                                <div class="form-group col-sm-12 col-md-12">
                                    <label>
                                        Seleccionar el tipo de experiencia requerida<span class="text-danger">*</span>
                                    </label>
                                    <select v-model="EXPERIENCIA" required class="custom-select">
                                        <option disabled selected>Escoge una opción...</option>
                                        <option value="Senior">Senior</option>
                                        <option value="Mid-Senior">Mid-Senior</option>
                                        <option value="Junior">Junior</option>
                                        <option value="Trainee">Trainee</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Seleccionar departamento<span class="text-danger">*</span>
                            </label>
                            <select v-model="DEPARTAMENTO" required class="custom-select"> 
                                <option disabled selected>Escoge una opción...</option>
                                <option v-for="dep in departamentos" :value="dep.ID" :key="dep.ID">{{ dep.NOMBRE }}</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Define un salario aproximado para esta vacante.<span class="text-danger">*</span>
                            </label>
                            <input v-model="SALARIO_PUESTO" type="number" required class="form-control" placeholder="ej. Desarrollador Fullstack">
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <div class="form-check">
                                <input v-model="PROGRAMA_DE_BECARIOS" @change="cambiar_estado" type="checkbox" class="form-check-input" id="switch_PROGRAMA_DE_BECARIOS">
                                <label class="form-check-label" for="switch_PROGRAMA_DE_BECARIOS">Programa de becarios/internship</label>
                            </div>
                        </div>
                        <div id="inputs_programa_becarios" class="col-md-12" v-if="switch_PROGRAMA_DE_BECARIOS">
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group col-sm-12 col-md-6">
                                        <label>
                                            Fecha de inicio:<span class="text-danger">*</span>
                                        </label>
                                        <input v-model="FECHA_INICIO_INTERNSHIP" type="date" :required="PROGRAMA_DE_BECARIOS" :min="fecha_minima" class="form-control">
                                    </div>
                                    <div class="form-group col-sm-12 col-md-6">
                                        <label>
                                            Fecha de fin:<span class="text-danger">*</span>
                                        </label>
                                        <input v-model="FECHA_FIN_INTERNSHIP" type="date" :required="PROGRAMA_DE_BECARIOS" :min="fecha_minima" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group col-sm-12 col-md-6">
                                    <label>
                                        Beneficios y oportunidades
                                    </label>
                                    <textarea v-model="BENEFICIOS_OPORTUNIDADES_INTERNSHIP" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="tab_activa === 'tab_requisitos'" id="tab_requisitos" class="row">
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Escolaridad
                            </label>
                            <textarea v-model="ESCOLARIDAD" class="form-control" rows="5" placeholder="ej. Ing. en Tecnologías de la Información y Comunicaciones o afín."></textarea>
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label>
                                Delimitar número de solicitudes
                            </label>
                            <input type="number" v-model="NUMERO_DE_SOLICITUDES" class="form-control">
                            <span class="text-muted">El número de personas que pueden aplicar a la vacante.</span>
                        </div>
                        <div class="form-group col-sm-12 col-md-12">
                            <label>
                                Selecciona los requisitos mínimos para esta vacante.
                            </label>
                            <br>
                            <span class="text-muted">Conocimientos o manejo de herramientas necesarias para desempeñar el puesto.</span>
                            <div class="row mt-2">
                                <div v-for="(requisito, i) in requisitos" :key="requisito.ID" class="form-group col-md-6">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            :id="requisito.ID"
                                            @change="agregar_requisito(requisito.ID)"
                                            :checked="REQUISITOS_VACANTE.includes(requisito.ID)"
                                        >
                                        <label class="form-check-label" :for="requisito.ID">
                                            {{ requisito.NOMBRE_HABILIDAD }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="form-group col-md-5">
                                    <input type="text" v-model="NUEVO_REQUISITO" class="form-control" placeholder="ej. SQL">
                                </div>
                                <div class="form-group col-md-6">
                                    <button type="button" class="btn btn-light-primary btn-sm" @click="agregar_nuevo_requisito">
                                        Agregar requisito
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>