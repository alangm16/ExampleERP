<!-- INICIA: Subheader de la vista -->
<div id="vue-app" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Categorías</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input v-model="busqueda" @keyup.enter="buscar_categorias" type="text" placeholder="Buscar categorías" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_categorias" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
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
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva categoría" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nueva categoría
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
							<table id="datatable-categorias" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
									<th>Nombre</th>
									<th>Descripción</th>
									<th>Orden</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="categorias.length > 0">
									<template v-for="c in categorias">
										<tr role="row" class="odd">
											<td>
												{{c.ID_CATEGORIA}}
											</td>
											<td>
												{{c.NOMBRE_CATEGORIA}}
											</td>
											<td>
												{{c.DESCRIPCION_CATEGORIA}}
											</td>
											<td>
												{{c.ORDEN_CATEGORIA}}
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
													<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
														<a class="dropdown-item" @click="show_modal_editar(c.ID_CATEGORIA);">Editar</a>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="eliminar_registro(c.ID_CATEGORIA)">Eliminar</a>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</template>
								<template v-else>
									<tr>
										<td colspan="5" class="text-center py-5">
											<div class="text-muted">
												<i class="fas fa-folder-open fa-3x mb-3"></i>
												<h5 class="text-muted">No hay categorías registradas</h5>
												<p class="text-muted">Haz clic en "Nueva categoría" para crear tu primera categoría</p>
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

<!-- INICIA: Modal para editar e insertar categorías -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nueva categoría</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label> Nombre <span class="text-danger">*</span>
					</label>
					<input v-model="NOMBRE_CATEGORIA" type="text" placeholder="Escribe el nombre de la categoría" class="form-control">
				</div>
				<div class="form-group">
					<label> Descripción
					</label>
					<textarea v-model="DESCRIPCION_CATEGORIA" placeholder="Escribe una descripción de la categoría" class="form-control" rows="3"></textarea>
				</div>
				<div class="form-group">
					<label> Orden <span class="text-danger">*</span>
					</label>
					<input v-model="ORDEN_CATEGORIA" type="number" placeholder="Orden de aparición" class="form-control">
					<span class="form-text text-muted"> Número para ordenar las categorías. </span>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar categorías -->

