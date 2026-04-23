<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de preguntas</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<h6 class="text-muted font-weight-bold mt-2 mb-2 mr-5 ml-4" v-if="quizInfo"> {{quizInfo.NOMBRE}} </h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200" v-if="quizInfo"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" placeholder="Buscar preguntas" class="form-control" v-model="filtro" />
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
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva pregunta" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
				Nueva pregunta
			</a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->
<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-preguntas" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>ID</th>
									<th>Pregunta</th>
									<th>Tipo</th>
									<th>Respuestas</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="preguntas && preguntas.length > 0" v-for="p in preguntas">
									<tr role="row" class="odd">
										<td>
											{{p.ID}}
										</td>
										<td>
											{{p.PREGUNTA}}
										</td>
										<td>
											<span v-if="p.ES_ABIERTA == 1 || p.ES_ABIERTA === '1'" class="badge badge-info">Pregunta abierta</span>
											<span v-else class="badge badge-primary">Opción múltiple</span>
										</td>
										<td>
											<span v-if="p.respuestas && p.respuestas.length > 0">
												{{p.respuestas.length}} respuestas
											</span>
											<span v-else class="text-muted">Sin respuestas</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="show_modal_editar(p.ID);">Editar pregunta</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_pregunta(p.ID);">Archivar pregunta</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<tr v-if="!preguntas || preguntas.length === 0">
									<td colspan="5" class="text-center py-5">
										<div class="d-flex flex-column align-items-center">
											<i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
											<h5 class="text-muted mb-2">No hay preguntas disponibles</h5>
											<p class="text-muted mb-3">Aún no se han creado preguntas para este quiz</p>
											<a @click="show_modal_insertar()" class="btn btn-primary font-weight-bold btn-sm" style="cursor: pointer;">
												Crear primera pregunta
											</a>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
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
<!-- INICIA: Modal para editar e insertar preguntas -->
<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true">
	<div role="document" class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 id="modal-titulo" class="modal-title">{{ modalTitulo }}</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Tipo de pregunta <span class="text-danger">*</span></label>
					<select v-model="nuevaPregunta.tipo" class="form-control" :disabled="tipoPreguntaDeshabilitado">
                        <option value="" disabled>Selecciona un tipo de pregunta</option>
						<option value="abierta">Pregunta abierta</option>
						<option value="multiple">Opción múltiple</option>
					</select>
				</div>
				<div class="form-group">
					<label>Pregunta <span class="text-danger">*</span></label>
					<input v-model="nuevaPregunta.pregunta" type="text" placeholder="Escribe la pregunta" class="form-control" required>
				</div>
				<div v-if="nuevaPregunta.tipo === 'abierta'" class="form-group">
					<label>Respuesta <span class="text-danger">*</span></label>
					<input v-model="nuevaPregunta.respuestaAbierta" type="text" placeholder="Escribe la respuesta" class="form-control" required>
				</div>
				<div v-else-if="nuevaPregunta.tipo === 'multiple'">
					<div class="form-group" v-for="(respuesta, index) in nuevaPregunta.respuestas" :key="index">
						<label>Respuesta {{ index + 1 }} <span v-if="index === 0" class="text-danger">*</span></label>
						<div class="input-group">
							<input v-model="respuesta.texto" type="text" :placeholder="'Respuesta ' + (index + 1)" class="form-control" :required="index === 0">
							<div class="input-group-append">
								<div class="input-group-text">
									<input type="checkbox" v-model="respuesta.correcta" :disabled="!respuesta.texto" :title="'Selecciona si esta respuesta es correcta'">
								</div>
							</div>
						</div>
					</div>
					<p v-if="mostrarError" class="text-danger">Debe seleccionar al menos una respuesta correcta.</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="guardarPregunta" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para editar e insertar preguntas -->