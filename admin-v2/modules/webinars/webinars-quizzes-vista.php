<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Quizzes</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" placeholder="Buscar quizzes" class="form-control" v-model="filtro" />
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;" @click="aplicar_filtro"> Buscar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top"
				data-original-title="Clic para crear nuevo Quizz"
				class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false"
				style="cursor: pointer;">
				Nuevo Quizz
			</a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->
<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid"
	style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>NOMBRE</th>
									<th>DESCRIPCION</th>
									<th>Webinar al que pertenece</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="p in productos">
									<tr role="row" class="odd">
										<td>
											{{p.ID}}
										</td>
										<td>
											{{p.NOMBRE_QUIZ}}
										</td>
										<td>
											{{p.DESCRIPCION_QUIZ}}
										</td>
										<td>
											{{p.NOMBRE_CURSO}}
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="show_modal_editar(p.ID);">Editar quizz</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="modificar_contenido(p.ID);">Agregar o editar preguntas</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_registro(p.ID)">Archivar quizz</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap"
								style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<a class="btn btn-icon btn-sm btn-light mr-2 my-1 disabled">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a class="btn btn-sm btn-light mr-2 my-1 disabled">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior </a>
									<span class="text-muted ml-20 mr-20 mt-5">Página 1 de 1</span>
									<a class="btn btn-sm btn-light mr-2 my-1"> Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
<!-- INICIA: Modal para editar e insertar productos -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
	class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">Nuevo Quizz</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label> Nombre <span class="text-danger">*</span>
					</label>
					<input v-model="obj_producto.NOMBRE" type="text" placeholder="Escribe el nombre del quizz" class="form-control">
				</div>
				<div class="form-group">
					<label> Descripcion <span class="text-danger">*</span>
					</label>
					<input v-model="obj_producto.DESCRIPCION" type="text" placeholder="Breve Descripcion del quizz" class="form-control">
				</div>
				<div class="form-group">
					<label> Webinar al que pertenece <span class="text-danger">*</span></label>
					<select id="webinar-select" class="form-control" v-model="obj_producto.ID_WEBINAR">
						<option value="" disabled>Selecciona un webinar</option>
						<option v-for="webinar in webinars" :key="webinar.ID" :value="webinar.ID">
							{{ webinar.NOMBRE }} ({{ webinar.FECHA_INICIO }} - {{ webinar.FECHA_FIN }})
						</option>
					</select>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal"
					class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar productos -->