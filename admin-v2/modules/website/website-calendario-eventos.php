<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Calendario de eventos
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--<a :href="url" target="_blank" data-toggle="tooltip" data-original-title="Ver calendario en sitio web" class="btn btn-light-primary btn-sm">
					<i class="flaticon2-website"></i>
					Ver en sitio
				</a>-->
				<button type="button" @click="guardarCambios()" class="btn btn-primary font-weight-bold btn-sm" >
					<i class="fas fa-save"></i>
					Guardar
				</button>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header">
					<div class="card-title">
						<!--<h3 class="card-label">Calendar</h3>-->
					</div>
					<div class="card-toolbar">
						<a @click="showModalEvento('insertar')" class="btn btn-light-primary font-weight-bold"> <!--addEvento -->
						<i class="ki ki-plus icon-md mr-2"></i>Agregar Evento</a>
					</div>
				</div>
				<div class="card-body">
					<div id="kt_calendar"></div>
				</div>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-evento" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-evento-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-evento-label">Agregar/Editar evento</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Título: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="eventoModal.TITULO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha inicio: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="eventoModal.FECHA_INICIO" class="form-control" type="datetime-local">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Fecha fin: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="eventoModal.FECHA_FIN" class="form-control" type="datetime-local">
							</div>							
						</div>
					</div>
					
				</div>
				<div class="modal-footer">
					<button v-if="guardarOp == 'editar'" type="button" class="btn btn-danger" v-on:click="borrarEvento()">
						Borrar
					</button>
					<button type="button" class="btn btn-primary" v-on:click="guardarEvento()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>

