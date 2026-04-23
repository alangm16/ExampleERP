<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo proyecto
				</h5>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar proyecto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProyecto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<span data-toggle="modal" data-target="#modal-nueva-pregunta">
						<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar pregunta" >
							<i class="far fa-plus-square"></i>
						</button>
					</span>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-editar-proyecto&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-tecnicos&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fab fa-phabricator"></i>
									</span>
									<span class="nav-text font-size-lg">Técnicos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-materiales&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-shapes"></i>
									</span>
									<span class="nav-text font-size-lg">Materiales</span>
								</a>
							</li>
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-actividades&menu=vindgroup-proyectos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-calendar-week"></i>
									</span>
									<span class="nav-text font-size-lg">Planificación</span>
								</a>
							</li>
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Resumen</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<!--begin::Entry-->
				<div v-if="!vistaNoPreguntas" class="d-flex flex-column-fluid">
					<!--begin::Container-->
					<div class="container">
						<div class="card card-custom">
							<div class="card-body p-0">
								<!--begin: Wizard-->
								<div class="wizard wizard-2" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="false">
									<!--begin: Wizard Nav-->
									<div class="wizard-nav border-right py-8 px-8 py-lg-20 px-lg-10">
										<!--begin::Wizard Step 1 Nav-->
										<div class="wizard-steps" v-for="p in preguntas">
											<div class="wizard-step" data-wizard-type="step"  style="width: 205px;">
												<div class="wizard-wrapper" style="width: 300px;">
													<div class="wizard-label">
														<a href="#" v-on:click="cambiar_pregunta(p.ORDEN)" class="wizard-title">Pregunta {{p.ORDEN}}</a>
													</div>
													<a v-if="p.ORDEN > 1" data-toggle="tooltip" data-placement="top" data-original-title="Mover arriba" class="ml-5 btn btn-primary btn-sm btn-icon"><i class="fas fa-arrow-up icon-nm"></i></a>
													<a v-if="p.ORDEN != num_preguntas" data-toggle="tooltip" data-placement="top" data-original-title="Mover abajo" class="ml-5 btn btn-primary btn-sm btn-icon"><i class="fas fa-arrow-down icon-nm"></i></a>
												</div>
											</div>
											<!--end::Wizard Step 1 Nav-->
										</div>
									</div>
									<!--end: Wizard Nav-->
									<!--begin: Wizard Body-->
									<div class="wizard-body py-8 px-8 py-lg-20 px-lg-10">
										<!--begin: Wizard Form-->
										<div class="row">
											<div class="offset-xxl-2 col-xxl-8">
												<form class="form" id="kt_form">
													<!--begin: Wizard Step 1-->
													<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
														<h4 class="mb-10 font-weight-bold text-dark">Pregunta {{pregunta_activa.ORDEN}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button v-on:click="guardar_pregunta()" type="button" data-toggle="tooltip" class="btn btn-success font-weight-bold btn-sm" data-placement="top" data-original-title="Guardar Pregunta"><i class="fas fa-save"></i></button></h4>
														<!--begin::Input-->
														<div class="form-group">
															<label>Reactivo</label>
															<textarea id="txtPreguntaA" class="form-control form-control-solid form-control-lg" name="reactivo">{{pregunta_activa.PREGUNTA}}</textarea>
															<span class="form-text text-muted">Escribe tu pregunta</span>
														</div>
														<!--end::Input-->
														<!--begin::Input-->
														<div class="form-group">
															<label id="label_checkbox_evidencia" v-if="pregunta_activa.EVIDENCIA" class="checkbox checkbox-success">Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" checked type="checkbox" name="checkboxes3_1"><span></span></label>
															<label id="label_checkbox_evidencia" v-else class="checkbox checkbox-success">Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" type="checkbox" name="checkboxes3_1"><span></span></label>
															<span class="form-text text-muted">Marca la casilla para solicitar evidencia</span>
														</div>
														<!--end::Input-->
													</div>
													<!--end: Wizard Step 1-->
												</form>
											</div>
											<!--end: Wizard-->
										</div>
										<!--end: Wizard Form-->
									</div>
									<!--end: Wizard Body-->
								</div>
								<!--end: Wizard-->
							</div>
						</div>
					</div>
					<!--end::Container-->
				</div>
				<div v-else style="text-align: center;padding-top: 70px;height: 200px;font-size: 20px;">
					No hay datos disponibles
				</div>
				<!--end::Entry-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
<!-- Modal-->
	<div class="modal fade" id="modal-nueva-pregunta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-pregunta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-pregunta-label">Agregar pregunta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Reactivo</label>
							<div class="col-9">
								<div class="input-group">
									<textarea id="txtPregunta" v-model="pregunta_a_agregar.PREGUNTA" class="form-control" type="text"></textarea> 
								</div>		
							</div>
						</div>
						<label class="checkbox checkbox-success">Requiere evidencia &nbsp;<input v-on:click="requiere_evidencia()" type="checkbox" name="checkboxes3_1"><span></span></label>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="agregar_pregunta()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>;




