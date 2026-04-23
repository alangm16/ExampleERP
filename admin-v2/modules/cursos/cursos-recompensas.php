<div id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Recompensas</h6>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<div class="d-flex align-items-center">
					<div class="ml-5" style="width: 245px;">
						<div class="input-group input-group-sm">
							<input type="text" placeholder="Buscar recompensas" class="form-control" v-model="string_de_busqueda" @keyup.enter="buscar()">
							<div class="input-group-append">
								<span class="input-group-text">
									<i class="la la-search"></i>
								</span>
							</div>
						</div>
					</div>
					<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;" @click="buscar()"> Buscar </a>
					<a class="btn btn-danger btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;" v-if="string_de_busqueda != ''" @click="string_de_busqueda = ''; buscar()"> Borrar filtros </a>
				</div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">{{cantidad_total_registros}} resultados</span>
			</div>
			<div class="d-flex align-items-center">
				<a @click="descargar_recompensas()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" style="cursor: pointer;"> <i class="fas fa-download"></i> Descargar </a>
				<a @click="abrir_modal('guardar')" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" style="cursor: pointer;"> Nueva recompensa </a>
			</div>
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
		<div class="d-flex flex-column-fluid">
			<div class="container-fluid">
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
						<div class="card-body table-responsive">
							<div v-if="recompensas.length === 0 && !cargando" class="text-center py-5">
								<div v-if="string_de_busqueda_cache">
									<i class="fas fa-search fa-3x text-muted mb-3"></i>
									<h5 class="text-dark font-weight-bold mb-2">No se encontraron resultados</h5>
									<p class="text-muted mb-4">No hay recompensas que coincidan con "{{string_de_busqueda_cache}}"</p>
									<a @click="string_de_busqueda = ''; buscar()" class="btn btn-primary font-weight-bold">Limpiar búsqueda</a>
								</div>
								<div v-else>
									<i class="fas fa-gift fa-3x text-muted mb-3"></i>
									<h5 class="text-dark font-weight-bold mb-2">Aún no hay recompensas</h5>
									<p class="text-muted mb-4">Comienza agregando tu primera recompensa</p>
									<a @click="abrir_modal('guardar')" class="btn btn-primary font-weight-bold">Nueva recompensa</a>
								</div>
							</div>
							<table v-else ref="tableContainer" id="datatable-productos" class="table table-separate table-head-custom table-checkable">
								<thead>
									<tr>
										<th style="width: 50px;"></th>
										<th style="width: 120px;">IMAGEN</th>
										<th style="width: 200px;">NOMBRE</th>
										<th style="width: 300px;">DESCRIPCIÓN</th>
										<th style="width: 100px; text-align: center;">ADQUIRIDOS</th>
										<th style="width: 100px; text-align: center;">VISUALIZACIONES</th>
										<th style="width: 100px; text-align: center;">ACTIVO</th>
										<th style="width: 120px; text-align: center;">ACCIONES</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(recompensa, index) in recompensas">
										<tr role="row" class="odd proyecto-row" :key="'recompensa-' + recompensa.ID">
											<td style="width: 50px; text-align: center;">
												<button @click="toggle_expandir(recompensa.ID)" class="btn btn-sm btn-clean p-0" :class="{'rotate-90': recompensas_expandidas[recompensa.ID]}">
													<i class="ki ki-arrow-next text-primary"></i>
												</button>
											</td>
											<td style="width: 120px;">
												<img v-if="recompensa.IMAGEN" :src="ruta_a_imagen(recompensa.IMAGEN)" alt="photo_recompensa" class="imagen-recompensa">
												<img v-else src="assets/media/clever/no-image.png" alt="photo_recompensa" class="imagen-recompensa">
											</td>
											<td style="width: 200px;">
												<div class="text-dark-75 font-size-lg mb-0">{{recompensa.NOMBRE}}</div>
											</td>
											<td style="width: 300px;">
												<div class="font-weight-bold text-muted" style="word-wrap: break-word; max-width: 300px;"> {{recompensa.DESCRIPCION}} </div>
											</td>
											<td style="width: 100px; text-align: center;">
												<div class="font-weight-bolder font-size-lg mb-0"> {{recompensa.ADQUIRIDOS}} </div>
											</td>
											<td style="width: 100px; text-align: center;">
												<div class="font-weight-bolder font-size-lg mb-0"> {{recompensa.VISTAS_TOTAL || 0}} </div>
											</td>
											<td style="width: 100px; text-align: center;">
												<span :class="['label label-inline font-weight-bold', recompensa.ACTIVO == 1 ? 'label-light-success' : 'label-light-warning']"> {{recompensa.ACTIVO == 1 ? 'ACTIVO' : 'INACTIVO'}} </span>
											</td>
											<td style="width: 120px; text-align: center;">
												<div class="btn-group dropdown">
													<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
													<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
														<a class="dropdown-item" @click="abrir_modal('actualizar', recompensa)">Editar</a>
														<a class="dropdown-item" @click="ir_a_opciones(recompensa.ID)">Agregar opción</a>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="eliminar_recompensa(recompensa)">Eliminar</a>
													</div>
												</div>
											</td>
										</tr>
										<template v-if="recompensas_expandidas[recompensa.ID]">
											<tr class="secciones-header" :key="'header-opciones-' + recompensa.ID">
												<td class="text-center">
													<i class="fas fa-layer-group text-primary" style="font-size: 14px;"></i>
												</td>
												<td>
													<span class="text-primary font-size-sm font-weight-bold">Nombre</span>
												</td>
												<td>
													<span class="text-primary font-size-sm font-weight-bold">Descripción</span>
												</td>
												<td class="text-center">
													<span class="text-primary font-size-sm font-weight-bold">Costo</span>
												</td>
												<td class="text-center">
													<span class="text-primary font-size-sm font-weight-bold">Categoría</span>
												</td>
												<td class="text-center">
													<span class="text-primary font-size-sm font-weight-bold">Existencias</span>
												</td>
												<td class="text-center">
													<span class="text-primary font-size-sm font-weight-bold">Adquiridos</span>
												</td>
												<td class="text-center">
													<span class="text-primary font-size-sm font-weight-bold">Activo</span>
												</td>
											</tr>
											<template v-if="recompensa.OPCIONES && recompensa.OPCIONES.length > 0">
												<tr v-for="opcion in recompensa.OPCIONES" :key="'opcion-' + opcion.ID" class="seccion-row">
													<td></td>
													<td>
														<span class="text-dark-75 font-weight-600 font-size-base">{{opcion.NOMBRE}}</span>
													</td>
													<td>
														<div class="text-dark-50 font-weight-normal" style="line-height: 1.5;">
															{{opcion.DESCRIPCION || '-'}}
														</div>
													</td>
													<td class="text-center">
														<span class="text-dark-75 font-weight-600 font-size-base">{{opcion.COSTO}} puntos</span>
													</td>
													<td class="text-center">
														<span v-if="opcion.CATEGORIA" class="badge badge-primary">{{opcion.CATEGORIA}}</span>
														<span v-else class="text-muted">-</span>
													</td>
													<td class="text-center">
														<span class="text-dark-75 font-weight-600 font-size-base">{{opcion.EXISTENCIAS}}</span>
													</td>
													<td class="text-center">
														<span class="text-dark-75 font-weight-600 font-size-base">{{opcion.ADQUIRIDOS}}</span>
													</td>
													<td class="text-center">
														<div class="d-flex align-items-center justify-content-center">
															<span class="w-8px h-8px rounded-circle mr-2" :class="opcion.ACTIVO == 1 ? 'bg-success' : 'bg-danger'"></span>
															<span class="text-muted font-size-sm font-weight-500">
																{{opcion.ACTIVO == 1 ? 'Activo' : 'Inactivo'}}
															</span>
														</div>
													</td>
												</tr>
											</template>
											<tr v-else class="seccion-row">
												<td colspan="8" class="text-center py-4">
													<p class="text-muted mb-3">Esta recompensa aún no tiene opciones de compra</p>
													<a @click="ir_a_opciones(recompensa.ID)" class="btn btn-primary btn-sm font-weight-bold">Agregar primera opción</a>
												</td>
											</tr>
										</template>
									</template>
								</tbody>
							</table>
							<div v-if="recompensas.length > 0" class="col-12">
								<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
									<div class="d-flex flex-wrap py-2 mr-3">
										<div class="ml-2 my-auto">
											Ver 
										</div>
										<div class="mr-6 my-auto ml-3" style="width: 110px;">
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
											Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
										</a>
										<a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
	<div class="modal fade" id="modal-recompensa" data-backdrop="static" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-recompensa-label">Agregar / Editar recompensa</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Activo</label>
						<div class="col-9">
							<span class="switch switch-primary">
								<label>
									<input v-model="objeto_recompensa.ACTIVO" type="checkbox" name="select" />
									<span></span>
								</label>
							</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="objeto_recompensa.NOMBRE" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<textarea v-model="objeto_recompensa.DESCRIPCION" class="form-control" type="text"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Imagen: </label>
						<div class="col-9">
							<div class="dropzone dropzone-default dropzone-success dz-clickable p-4" id="dropzone-imagen" style="border: 2px dashed #c1c1c1; border-radius: 8px; min-height: 150px; position: relative;">
								<div class="dropzone-msg dz-message needsclick" v-if="!preview_imagen">
									<h3 class="dropzone-msg-title">
										Arrastra tu imagen aquí o haz clic para seleccionar
									</h3>
									<span class="dropzone-msg-desc">
										Formatos soportados: JPG, PNG, GIF (máximo 5MB)
									</span>
									<input type="file" id="input-imagen" @change="guardar_imagen" accept="image/*" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
								</div>
								<div v-else class="text-center">
									<img :src="preview_imagen" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
									<div class="mt-3">
										<button type="button" @click="eliminar_imagen" class="btn btn-sm btn-danger">
											<i class="fas fa-trash"></i> Eliminar imagen
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Documento: </label>
						<div class="col-9">
							<div class="dropzone dropzone-default dropzone-success dz-clickable p-4" id="dropzone-documento" style="border: 2px dashed #c1c1c1; border-radius: 8px; min-height: 150px; position: relative;">
								<div class="dropzone-msg dz-message needsclick" v-if="!preview_documento">
									<h3 class="dropzone-msg-title">
										Arrastra tu archivo aquí o haz clic para seleccionar
									</h3>
									<span class="dropzone-msg-desc">
										Formatos soportados: JPG, PNG, GIF, PDF (máximo 10MB)
									</span>
									<input type="file" id="input-documento" @change="guardar_documento" accept="image/*,.pdf" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
								</div>
								<div v-else class="text-center">
									<div v-if="es_imagen_documento(preview_documento)">
										<img :src="preview_documento" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
									</div>
									<div v-else class="p-3">
										<i class="fas fa-file-pdf fa-4x text-danger mb-2"></i>
										<p class="text-muted">{{nombre_documento}}</p>
									</div>
									<div class="mt-3">
										<button type="button" @click="eliminar_documento" class="btn btn-sm btn-danger">
											<i class="fas fa-trash"></i> Eliminar archivo
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary font-weight-bold" @click="guardar_objeto()">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
.imagen-recompensa {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.table th, .table td {
    vertical-align: middle;
    padding: 12px 8px;
}

.table th {
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    border-bottom: 1px solid #dee2e6;
}

.table-responsive {
    overflow-x: auto;
}

.seccion-row {
    background-color: #FAFBFC !important;
    border-left: 2px solid #E4E6EF !important;
    transition: all 0.15s ease;
}

.seccion-row:hover {
    background-color: #F5F8FA !important;
    border-left-color: #3699FF !important;
}

.rotate-90 {
    transform: rotate(90deg) !important;
}

.btn-clean {
    background: transparent !important;
    border: 1px solid transparent !important;
}

.btn-clean:hover {
    background-color: #F3F6F9 !important;
    border-color: #E4E6EF !important;
}

.secciones-header {
    background-color: #F3F6F9 !important;
    border-left: 3px solid #3699FF !important;
}

.secciones-header td {
    padding: 0.75rem 1rem !important;
    border-top: 1px solid #E4E6EF !important;
}

.w-8px {
    width: 8px !important;
}

.h-8px {
    height: 8px !important;
}

.rounded-circle {
    border-radius: 50% !important;
}

.proyecto-row td {
    vertical-align: middle !important;
}

.seccion-row td {
    vertical-align: middle !important;
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}

[v-cloak] {
    display: none !important;
}
</style>
