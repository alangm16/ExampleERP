<style>
    /* draggables */
	.list-item {
		transition: transform 0.5s ease;
	}
	.flip-list-move {
		transition: transform 0.5s;
	}
	.draggable-item {
		cursor: grab;
	}
	.draggable-item:active {
		cursor: grabbing;
	}
	.drag-dots {
		width: 10px;
		height: 20px;
		display: inline-block;
		background-image: 
			radial-gradient(circle, #6c757d 1.8px, transparent 1.8px),
			radial-gradient(circle, #6c757d 1.8px, transparent 1.8px);
		background-size: 3px 6px;
		background-repeat: repeat-y;
		background-position: left center, right center;
		cursor: grab;
	}
</style>

<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" data-app v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark mt-2 mb-2 mr-5">Órdenes de Fabricación</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-5" style="width: 211px;">
                <div class="input-group input-group-sm input-group-solid">
                    <input id="busqueda" v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
                        placeholder="Buscar por código" class="form-control" data-toggle="tooltip"
                        data-placement="top">
                </div>
            </div>

			<div class="ml-2" style="width: 150px;">
                <v-autocomplete
                    id="status"
                    v-model="status"
                    :items="status_ordenes"
                    item-text="NOMBRE"
                    item-value="ID"
                    outlined
                    dense
                    clearable
                    placeholder="Filtro por status"
                    hide-details
                    class="mt-0 pt-0"
                ></v-autocomplete>
            </div>

			<div class="ml-3 btn-group">
                <button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    + 
                    <i class="fas fa-filter icon-sm"></i>
                        Filtros
                </button>
                <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
                    <form class="px-8 py-8">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Cliente</label> <br>
                                    <v-autocomplete
                                        v-model="cliente"
                                        :items="clientes"
                                        item-text="NOMBRE"
                                        item-value="ID"
                                        outlined
                                        dense
                                        clearable
                                        placeholder="Todos los clientes"
                                        hide-details
                                    ></v-autocomplete>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Almacén</label> <br>
                                    <v-autocomplete
                                        v-model="almacen"
                                        :items="almacenes"
                                        item-text="NOMBRE_ALMACEN"
                                        item-value="ID"
                                        outlined
                                        dense
                                        clearable
                                        placeholder="Todos los almacenes"
                                        hide-details
                                    ></v-autocomplete>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>A partir de fecha ...</label> <br>
                                    <input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Hasta la fecha ...</label> <br>
                                    <input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_final">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="ml-2 d-flex">
				<a @click="buscar()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default mr-2" data-toggle="tooltip" data-placement="top"> 
					<i class="fas fa-search"></i> Buscar
				</a>
				<a @click="limpiar_filtros()" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default" data-toggle="tooltip" data-placement="top" title="Limpiar todos los filtros"> 
					<i class="fas fa-times"></i> Limpiar
				</a>
			</div>

			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!-- Boton dropdown de opciones -->
            <button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Opciones
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" @click="show_modal_workflow()">Flujo de trabajo</a>
            </div>
			<!-- Boton nueva orden -->
			<a @click="mostrar_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva orden de fabricación" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nueva orden 
            </a>
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ordenes-fabricacion">
							<thead>
								<tr>
									<th class="text-center">Código</th>
									<th style="width: 15%;" class="text-center">Cliente</th>
									<th style="width: 15%;" class="text-center">Almacén</th>
									<th class="text-center">Status</th>
									<th class="text-center">Progreso</th>
									<th style="width: 15%;">Fechas</th>
									<th style="width: 8%;" class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if = "ordenes_fabricacion.length > 0">
									<tr v-for="orden in ordenes_fabricacion" role="row" class="odd">
										<td class="text-center">
											<span class="font-weight-bold text-primary">{{orden.CODIGO}}</span>
										</td>
										<td class="text-center">
											{{orden.CLIENTE}}
										</td>
										<td class="text-center">
											{{orden.ALMACEN}}
										</td>
										<td class="text-center">
											<span class="label label-inline" :class="obtener_clase_estado(orden.STATUS)">
												{{orden.STATUS}}
											</span>
										</td>

										<td class="text-center">
											<div class="d-flex align-items-center">
												<div class="progress progress-sm w-100 mr-2">
													<div class="progress-bar" :class="obtener_clase_progreso(orden)" :style="{width: obtener_ancho_progreso(orden) + '%'}"></div>
												</div>
												<span class="font-weight-bold">{{obtener_ancho_progreso(orden)}}%</span>
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												Inicio: {{orden.FECHA_INICIO_PLANEADA}}
											</div>
											<div class="font-weight-bold text-muted">
												Fin: {{orden.FECHA_FIN_PLANEADA}}
											</div>
										</td>
										<td class="text-center">
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="mostrar_modal_editar(orden.ID);">Editar</a>
													<a class="dropdown-item" @click="ver_detalle(orden.ID);">Ver detalle</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_registro(orden.ID)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<!--Mensaje de advertencia-->
								<template v-else>
                                    <tr>
                                    <td colspan="7" class="text-center">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros</h5>
                                    </td>
                                    </tr>
                                </template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div  class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                <div class="ml-2 my-auto">
                                Ver
                                </div>
                                <!--Select de registro visibles por página en la tabla-->
                                <div class="mr-6 my-auto ml-3" style="width: 110px;">
                                    <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top">
                                                                         <option v-for="(cantidad, index) in  cantidades_registros" :value="cantidad">{{ cantidad }} registros</option>
                                    </select>
                                </div>

                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>

                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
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

<!-- INICIA: Modal para editar e insertar órdenes de fabricación -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true" v-cloak>
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nueva orden de fabricación</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!-- Todos los campos en una sola fila responsiva -->
				<div class="row">
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label class="font-weight-bold text-dark"> 
								Código orden de fabricación 
							</label>
							<input v-if="opcion === 'editar'" v-model="obj_orden.CODIGO" type="text" class="form-control form-control-solid bg-light-primary font-weight-bold text-primary" readonly>
							<input v-else type="text" class="form-control form-control-solid bg-light-primary font-weight-bold text-primary" value="Se generará automáticamente" readonly>
							<small class="form-text text-muted">
								<span v-if="opcion === 'editar'">Código generado automáticamente</span>
								<span v-else>Se generará automáticamente</span>
							</small>
						</div>
					</div>
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label> Status <span class="text-danger">*</span>
							</label>
							<select v-model="obj_orden.ID_STATUS" class="form-control">
								<option value="">Seleccione un status</option>
								<option v-for="status in status_ordenes" :value="status.ID">{{ status.NOMBRE }}</option>
							</select>
						</div>
					</div>
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label> Cliente <span class="text-danger">*</span> <span v-if="camposDeshabilitados" class="text-muted">(No editable)</span>
							</label>
							<select v-model="obj_orden.ID_CLIENTE" class="form-control" :class="{'form-control-disabled': camposDeshabilitados}" :disabled="camposDeshabilitados">
								<option value="">Seleccione un cliente</option>
								<option v-for="cliente in clientes" :value="cliente.ID">{{ cliente.NOMBRE }}</option>
							</select>
						</div>
					</div>
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label> Almacén <span class="text-danger">*</span> <span v-if="camposDeshabilitados" class="text-muted">(No editable)</span>
							</label>
							<select v-model="obj_orden.ID_ALMACEN" class="form-control" :class="{'form-control-disabled': camposDeshabilitados}" :disabled="camposDeshabilitados">
								<option value="">Seleccione un almacén</option>
								<option v-for="almacen in almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}</option>
							</select>
						</div>
					</div>
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label> Fecha inicio planeada
							</label>
							<input v-model="obj_orden.FECHA_INICIO_PLANEADA" type="date" class="form-control">
						</div>
					</div>
					<div class="col-12 col-sm-6">
						<div class="form-group">
							<label> Fecha fin planeada
							</label>
							<input v-model="obj_orden.FECHA_FIN_PLANEADA" type="date" class="form-control">
						</div>
					</div>
				</div>

				<div class="form-group">
					<label> Comentarios
					</label>
					<textarea v-model="obj_orden.COMENTARIOS" class="form-control" rows="3" placeholder="Comentarios adicionales"></textarea>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar órdenes de fabricación -->


<!-- Modal para crear/editar workflow -->
<div class="modal fade" id="modal-workflow" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Modifica tu flujo de trabajo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <!-- Aqui se inserta el nuevo paso para el workflow -->
            <div class="modal-body">
                <div class="form-group">
                    <label>Nuevo paso</label>
                    <div class="d-flex">
                        <input v-model="obj_workflow.NOMBRE" class="form-control mr-2" placeholder="Agrega un nuevo paso para tu workflow" />
                        <button type="button" class="btn btn-primary" @click="agregar_workflow">Agregar</button>
                    </div>
                </div>
                <!-- Aquí se lista los pasos agregados al workflow -->
                <div class="mt-4">
                    <h6 class="font-weight-bold">Editar orden del flujo de trabajo</h6>
					<small class="text-muted">Puedes arrastrar los pasos para cambiar el orden.</small>
                    <draggable v-model="lista_workflow" group="workflow" handle=".draggable-item" @start="inicio_drag" @end="final_drag" class="list-group" :animation="200" ghost-class="bg-light" tag="ul">
                        <transition-group type="transition" name="flip-list-move">
                            <li class="list-group-item draggable-item list-item d-flex justify-content-between align-items-center" v-for="(item, index) in lista_workflow" :key="item.ID ?? 'nuevo_' + index">
								<div class="d-flex align-items-center">
                                    <span class="drag-dots mr-3"></span>
                                    <div>
                                        <template v-if="workflow_seleccionado === item.ID">
                                            <input v-model="item.NOMBRE" class="form-control form-control-sm" />
                                        </template>
                                        <template v-else>
                                            {{ item.NOMBRE }}
                                        </template>
                                        <span class="badge badge-secondary ml-2">Orden {{ index + 1 }}</span>
                                    </div>
                                </div>
                                <!-- Botones para la edicion in line de los pasos en el workflow (nombre del paso)-->
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 ml-2 dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <template v-if="workflow_seleccionado === item.ID">
											<a class="dropdown-item" @click="actualizar_nombre_paso(item)">Guardar</a>
                                            <a class="dropdown-item" @click="cancelar_edicion()">Cancelar</a>
                                        </template>
                                        <template v-else>
                                            <a class="dropdown-item" @click="workflow_seleccionado = item.ID">Editar</a>
                                            <a class="dropdown-item" @click="eliminar_paso(item)">Eliminar</a>
                                        </template>
                                    </div>
                                </div>
                            </li>
                        </transition-group>
                    </draggable>
                </div>
            </div>
            <!-- Botones para el modal de los pasos en el workflow -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>



<style>
.form-control-disabled {
    background-color: #f3f6f9 !important;
    color: #6c7293 !important;
    cursor: not-allowed !important;
    opacity: 0.7;
}

.form-control-disabled:focus {
    box-shadow: none !important;
    border-color: #e1e5ea !important;
}
</style>
