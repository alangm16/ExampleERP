<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-search">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Horarios Especiales </h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+
						<i class="fas fa-filter icon-sm"></i>
						Fechas
					</button>
					<div class="dropdown-menu dropdown-menu-lg" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>A partir de la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_inicial">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_final">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
		</div>
		<!--end::Info-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="table-responsive">
						<!--begin: Datatable-->
						<table id="datatable-horarios-especiales" class="table table-separate table-hover table-head-custom table-checkable display nowrap dataTable no-footer dtr-inline" role="grid" aria-describedby="datatable-horarios-especiales_info">
							<thead>
								<tr role="row">
									<th style="width: 12.5%;">Dia de la semana</th>
									<th style="width: 12.5%;">Hora inicial</th>
									<th style="width: 12.5%;">Hora final</th>
									<th style="width: 12.5%;">Fecha de inicio</th>
									<th style="width: 12.5%;">Fecha de final</th>
									<th style="width: 12.5%;">Día habil</th>
									<th style="width: 12.5%;">Descripción</th>
									<th style="width: 12.5%;">Editar</th>
									<th style="width: 12.5%;">Eliminar</th>
								</tr>
							</thead>
							<tbody>
								<!-- Si hay registros, muestra las filas de la tabla -->
								<tr role="row" class="odd" v-for="horario in horarios_especiales" v-if="horarios_especiales.length >= 1">
									<td style="vertical-align: middle;">
										<ul style="list-style: none;">
											<li v-for="dia in horario.DIAS_SEMANA">{{ dia }}</li>
										</ul>
									</td>
									<td style="vertical-align: middle;">{{ formatearHora(horario.HORA_INICIAL) == "00:00:00" ? "Día no laboral" : formatearHora(horario.HORA_INICIAL) }} </td>
									<td style="vertical-align: middle;">{{ formatearHora(horario.HORA_FINAL) == "00:00:00" ? "Día no laboral" : formatearHora(horario.HORA_FINAL) }}</td>
									<td style="vertical-align: middle;">{{ horario.FECHA_INICIO }}</td>
									<td style="vertical-align: middle;">{{ horario.FECHA_FIN == horario.FECHA_INICIO ? "--" : horario.FECHA_FIN }}</td>
									<td style="vertical-align: middle;">{{ horario.DIA_HABIL == "1" ? "Sí" : "No" }}</td>
									<td style="vertical-align: middle; white-space: normal; max-width: 150px;">{{ horario.DESCRIPCION == null || horario.DESCRIPCION == "" ? "--" : horario.DESCRIPCION }}</td>
									<td style="vertical-align: middle;">
										<a @click="showModal(horario.ID)" class="btn btn-sm btn-default btn-text-primary btn-hover-primary btn-icon mr-2">
											<i class="fas fa-edit text-muted"></i>
										</a>
									</td>
									<td style="vertical-align: middle;">
										<a @click="showWarning(horario.ID)" class="btn btn-sm btn-default btn-text-primary btn-hover-primary btn-icon mr-2">
											<i class="fas fa-trash text-muted"></i>
										</a>
									</td>
								</tr>

								<!-- Si no hay registros, muestra el mensaje -->
								<tr v-if="horarios_especiales.length < 1">
									<td colspan="9" style="text-align: center; vertical-align: middle;">
										No hay datos disponibles
									</td>
								</tr>
							</tbody>
						</table>
						<!--end: Datatable-->
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Modal -->
	<div class="modal faded" id="modal-editar-horario-especial" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-horario-especial-label">Editar horario especial</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="() => modalVisible = false">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora inicial</label>
							<div class="col-9">
								<div class="input-group">
									<select id="hora-apertura" name="hora-apertura" required class="form-control" v-model="horario_editar.HORA_INICIAL" :disabled="!horario_editar.DIA_HABIL_BLN" v-if="horario_editar.DIA_HABIL_BLN">
										<option v-for="horario in horasApertura" :value="horario" :selected="horario === horario_editar.HORA_INICIAL">{{ formatearHora(horario) }}</option>
									</select>
									<input class="form-control" type="text" placeholder="00:00:00" v-else disabled>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Hora final</label>
							<div class="col-9">
								<div class="input-group">
									<select id="hora-cierre" name="hora-apertura" required class="form-control" v-model="horario_editar.HORA_FINAL" :disabled="!horario_editar.DIA_HABIL_BLN" v-if="horario_editar.DIA_HABIL_BLN">
										<option v-for="horario in horasCierre" :value="horario" :selected="horario === horario_editar.HORA_FINAL" >{{formatearHora(horario)}}</option>
									</select>
									<input class="form-control" type="text" placeholder="00:00:00" v-else disabled>
								</div>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de inicio</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txt_fecha_inicio" class="form-control" type="date" v-model="horario_editar.FECHA_INICIO" :min="hoy">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Fecha de fin</label>
							<div class="col-9">
								<div class="input-group">
									<input id="txt_fecha_fin" class="form-control" type="date" v-model="horario_editar.FECHA_FIN" :min="hoy">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Día habil</label>
							<div class="col-9">
								<span class="switch switch-primary">
									<label>
										<input id="txt_dia_habil" type="checkbox" v-model="horario_editar.DIA_HABIL_BLN" />
										<span></span>
									</label>
								</span>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Descripción</label>
							<div class="col-9">
								<span class="switch switch-primary">
									<textarea v-model="horario_editar.DESCRIPCION" cols="60" rows="8" class="form-control" placeholder="Añadir descripción"></textarea>
									<span v-if="errorDescripcion" class="text-danger">La descripción es obligatoria.</span>
								</span>
							</div>
						</div>
						<div class="form-group">
							<label for="mensaje">Mensaje</label>
							<textarea 
								class="form-control" 
								id="mensaje" 
								v-model="horario_editar.MENSAJE" 
								rows="3"
								placeholder="Ingrese el mensaje para mostrar">
							</textarea>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" @click="updateHorario(horario_editar.ID)">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>