<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Recursos:</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">{{curso.nombre}} - {{fechas}} - {{hora}}</span>
				</div>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar recurso" v-on:click="show_modal_nuevo_documento('insertar');">
						<i class="far fa-plus-square"></i>
					</button>
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->

				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
								<table class="table table-separate table-head-custom table-checkable" id="datatable-recursos">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>Descripción</th>
											<th>Link</th>
											<th></th>
										</tr>
									</thead>
								</table>
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade" id="modal-nuevo-documento" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-documento-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-documento-label">Agregar / Editar documento</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
						<div class="col-9">
							<input  v-model="nombre" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Descripcion</label>
						<div class="col-9">
							<textarea v-model="descripcion" class="form-control form-control-lg form-control-solid"   rows="3" type="text"> 
							</textarea>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Link</label>
						<div class="col-9">
							<input v-model="link" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-lg-3 col-sm-12 text-lg-right">Archivo</label>
						<div v-bind:class="[ archivo ? 'd-none':'' ]" class="col-9">
							<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="archivo">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
								</div>
							</div>
						</div>
						<div v-bind:class="[ !archivo ? 'd-none':'' ]" class="col-9">
							<div class="d-flex flex-column align-items-center">
								<!--begin: botton change file-->
								<div class="dropdown dropdown-inline align-self-end">
									<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ki ki-bold-more-hor"></i>
									</a>
									<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
										<!--begin::Navigation-->
										<ul class="navi navi-hover py-5">
											<li class="navi-item">
												<a href="" class="navi-link">
													<span class="navi-icon">
														<i class="flaticon2-delete"></i>
													</span>
													<span class="navi-text" @click="archivo = null">Reemplazar</span>
												</a>
											</li>
										</ul>
										<!--end::Navigation-->
									</div>
								</div>
								<!--end: Tite-->
								<!--begin: Icon-->
								<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
								<!--end: Icon-->
								<!--begin: Tite-->
								<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + archivo"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar recurso</a>
								<!--end: Tite-->
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn grey btn-secondary" data-dismiss="modal" @click="limpiar_campos()">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_recurso()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>



<?= $_REQUEST['id_curso'] ? '<script>var id_fecha = '.$_REQUEST['id_curso'].'</script>' : '<script>var id_fecha = null </script>'?>; 
