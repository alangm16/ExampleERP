<!-- INICIA: Subheader de la vista -->
<div id="vue-app" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Almacenes</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" @keyup.enter="buscar_almacenes" type="text" placeholder="Buscar almacenes" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_almacenes" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
                    Buscar 
                </a>
				<a @click="limpiar_busqueda" v-if="busqueda" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" contenteditable="false" style="cursor: pointer;"> 
                    Limpiar 
                </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_de_resultados}} resultados
            </span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo almacén" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nuevo almacén
            </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-almacenes" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
									<th>Código</th>
									<th>Nombre</th>
									<th>Descripción</th>
									<th>Ubicación</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="almacenes.length > 0">
									<template v-for="a in almacenes">
										<tr role="row" class="odd">
											<td>
												{{a.ID_ALMACEN}}
											</td>
											<td>
												<span class="badge badge-primary">{{a.CODIGO_ALMACEN}}</span>
											</td>
											<td>
												{{a.NOMBRE}}
											</td>
											<td>
												{{a.DESCRIPCION || '--'}}
											</td>
											<td>
												{{a.UBICACION || '--'}}
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
													<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
														<a class="dropdown-item" @click="show_modal_editar(a.ID_ALMACEN);">Editar</a>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="eliminar_registro(a.ID_ALMACEN)">Eliminar</a>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="6" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-warehouse fa-3x mb-3"></i>
												<h5 class="text-muted">No hay almacenes registrados</h5>
												<p class="text-muted">Haz clic en "Nuevo almacén" para crear tu primer almacén</p>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div class="d-flex align-items-center">
									<span class="text-muted mr-3">Mostrar:</span>
									<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" style="width: 80px;">
										<option v-for="(cantidad, index) in cantidades_registros" :value="cantidad">{{ cantidad }}</option>
									</select>
									<span class="text-muted ml-2">registros</span>
								</div>
								<div class="d-flex flex-wrap py-2 mr-3">
									<a @click="ir_primera_pagina" :class="{'disabled': pagina_actual == 1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="ir_pagina_anterior" :class="{'disabled': pagina_actual == 1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior 
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>
									<a @click="ir_pagina_siguiente" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;"> 
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="ir_ultima_pagina" :class="{'disabled': pagina_actual == total_de_paginas}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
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
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para editar e insertar almacenes -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo almacén</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label> Código del almacén <span class="text-danger">*</span>
					</label>
					<input v-model="CODIGO_ALMACEN" type="text" placeholder="Escribe el código del almacén (ej: ALM001)" class="form-control">
					<span class="form-text text-muted"> Máximo 20 caracteres. Debe ser único. </span>
				</div>
				<div class="form-group">
					<label> Nombre del almacén <span class="text-danger">*</span>
					</label>
					<input v-model="NOMBRE" type="text" placeholder="Escribe el nombre del almacén" class="form-control">
					<span class="form-text text-muted"> Máximo 100 caracteres. </span>
				</div>
				<div class="form-group">
					<label> Descripción
					</label>
					<textarea v-model="DESCRIPCION" placeholder="Descripción del almacén" class="form-control" rows="3"></textarea>
					<span class="form-text text-muted"> Máximo 255 caracteres. </span>
				</div>
				<div class="form-group">
					<label> Ubicación
					</label>
					<textarea v-model="UBICACION" placeholder="Ubicación física del almacén" class="form-control" rows="2"></textarea>
					<span class="form-text text-muted"> Dirección o ubicación del almacén. </span>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar almacenes -->
