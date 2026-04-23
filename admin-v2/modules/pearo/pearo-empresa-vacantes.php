<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid align-items-center d-flex bd-highlight flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!-- <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a> -->
				<!--begin::Title-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
                </h5>
				<!--end::Title-->
				<!--end::Search Form-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--begin::Search-->
				<div class="input-group input-group-sm  bd-highlight input-group-solid mt-2 mb-2 mr-5 max-w-175px">
				<input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar vacante" />
				<div class="input-group-append">
					<span class="input-group-text">
						<span class="svg-icon svg-icon-md">
							<!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="0" y="0" width="24" height="24" />
									<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
									<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
								</g>
							</svg>
							<!--end::Svg Icon-->
						</span>
					</span>
				</div>
			</div>
			<!--end::Search-->
			<div class="input-group input-group-sm  input-group-solid max-w-175px">
				<select class="form-control"  v-model="prueba" id="op_empresa">
						<option value=" ">-- Mostrar todo --</option>
							<option v-for="emp in empresas" v-bind:value="emp.ID">
							{{emp.NOMBRE}}
						</option>
					</select>		
				</div>
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="ml-auto bd-highlight">
				<a href="#" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar excel">
					<i class="icon text-dark-50 fas fa-download"></i>Descargar excel
				</a>
				<a v-if="op_empresa.selected !=' '" :href="'./?view=pearo-vacante&menu=pearo-vacante&id_empresa='+op_empresa.selected" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva vacante">
					<i class="icon text-dark-50 far fa-plus-square"></i>Nueva vacante
				</a>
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
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales123312423523" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-vacantes">
									<thead>
										<tr>
											<th>Título</th>
											<th>Detalles</th>
											<th>Candidatos</th>
											<th>Vacantes</th>
											<th>Link</th>
											<th>Fecha creación</th>
											<th>Background</th>
											<th>Ajustes</th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>		
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal pasos vacante Start -->
	<div class="modal fade" id="modal-steps" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-steps-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-servicio-label">Pasos de contratación</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<ul class="list-group list-group-flush">
							<li v-for="pasos in stepsContratacion" class="list-group-item">
								<div class="form-check">
									<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" v-model="pasos.ACTIVO">
									<label class="form-check-label ml-3" for="flexCheckDefault">
										{{pasos.NOMBRE}}
									</label>
								</div>
							</li>
						</ul>
					</div>
					<div v-if="vistaNoSteps">
						<label>Actualiza la vacante para poder ver los pasos de contratación</label>
					</div>
				</div>
				<div class="modal-footer">
					<div v-if="vistaNoSteps">
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
						<i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
						</button>
					</div>
					<div v-else>
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                    	<i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
                    	</button>
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="guardarPasos()">
						<i class="icon text-dark-50 fas fa-save"></i> Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal pasos vacante End -->
</div>

<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>