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
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Catálogo&nbsp;&nbsp;&nbsp;&nbsp;
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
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
								<a class="nav-link" href="?view=vindgroup-servicios-actividades&menu=vindgroup-aerogenerador&id=<?php echo($_REQUEST["id"])?>">
									<span class="nav-icon">
										<i class="fas fa-calendar-day"></i>
									</span>
									<span class="nav-text font-size-lg">Actividades&nbsp;&nbsp;&nbsp;&nbsp;</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Checklist</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Content acordeon -->
				<div v-if="!vistaNoPreguntas" class="flex-row-fluid ml-lg-8">
					<!--begin::Card-->
					<div class="card card-custom card-stretch">
						<!--begin::Form-->
						<form class="form">
							<!--begin::Body-->
							<div class="card-body">
								<div class="accordion accordion-toggle-arrow" :id='"accordion_"'>
									<div class="card" v-for="(p, index) in preguntas">
										<div class="card-header card-stretch">
											<div style="width: 88%; float: left;" v-on:click="cambiar_pregunta(p.ORDEN)" class="card-title" id="title_pregunta" data-toggle="collapse" :data-target='"#collapse_" + index'>
												Pregunta {{p.ORDEN}} - {{ p.PREGUNTA }}
											</div>
											<div style="width: 12%; float: right;" class="card-stretch buttons_n d-flex align-items-center flex-wrap">
												<a v-if="p.ORDEN > 1" data-toggle="tooltip" data-placement="top" title="Mover arriba" class="ml-5 btn btn btn-hover-primary btn-sm btn-icon" v-on:click="mover_pregunta('arriba', p.ID)"><i class="fas fa-angle-up text-primary"></i></a>
												<a v-if="p.ORDEN != num_preguntas" data-toggle="tooltip" data-placement="top" title="Mover abajo" class="ml-5 btn btn-hover-primary btn-sm btn-icon" v-on:click="mover_pregunta('abajo', p.ID)"><i class="fas fa-angle-down text-primary"></i></a>
											</div>
											<div style="clear: both"></div>
										</div>
										<div :id='"collapse_" + index'  class="collapse" :data-parent='"#accordion_"'>
											<div class="card-body">
												<!-- begin::Pregunta -->
												<div class="d-flex py-5" style="border-bottom: 1px solid #ececec; margin: 3px;">
													<div class="d-flex flex-column flex-row-fluid">
														<!--begin::info-->
														<div class="form-group">
															<div class="align-items-center">
															<div style="float: left;" class="align-items-center">
																<label class="text-muted">Editar reactivo</label>
															</div>
															<div style="width: 7%; float: right;" class="align-items-center">
																<a data-toggle="tooltip" data-placement="top" data-original-title="Eliminar" class="btn-sm btn btn-danger" v-on:click="validar_eliminar_pregunta(p.ID)">Eliminar</a>
															</div>
															<div style="clear: both"></div>
															<br/>
															</div>
															<div>
															<div contenteditable class="fake-textarea" name="reactivo" :id='"txtPreguntaA_"+index'>{{pregunta_activa.PREGUNTA}}</div>
															</div>
														</div>
														<!--end::Input-->
														<!--begin::Input-->
														<div>
														<div style="float: left;" class="form-group">
															<label id="label_checkbox_evidencia" v-if="evi == 1" class="checkbox checkbox-success">Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" checked type="checkbox" name="checkboxes3_1"><span></span></label>
															<label id="label_checkbox_evidencia" v-if="evi == 0" class="checkbox checkbox-success">Requiere evidencia &nbsp;<input id="checkbox_evidencia" class="evidencia" type="checkbox" name="checkboxes3_1"><span></span></label>
															<div class="form-check row d-flex" v-if="selectorEvidencia" :id='"checksEvidencias" + index'>
																<div class="col-3">
																	<input class="form-check-input" v-model="evidenciaFoto" type="checkbox" name="checkEvidenceFoto" id="radioFotoEvidence">
																	<label class="form-check-label" for="flexRadioDefault1">
																		Foto
																	</label>
																</div>
																<div class="col-3">
																	<input class="form-check-input" v-model="evidenciaVideo" type="checkbox" name="checkEvidenceVideo" id="radioVideoEvidence">
																	<label class="form-check-label" for="flexRadioDefault1">
																		Video
																	</label>
																</div>
															</div>
															<span class="form-text text-muted">Marca las casillas para solicitar evidencias</span>
														</div>
														<!--end::Input-->
														<div style="width: 7%; float: right;" class="align-items-right">
															<button v-on:click="guardar_pregunta(p.ORDEN)" type="button" data-toggle="tooltip" class="btn-sm btn btn-success" data-placement="top" data-original-title="Guardar Pregunta">Guardar</button>
														</div>
														<div style="clear: both"></div>
														</div>
													</div>
												</div>
												<!-- end::Pregunta -->
											</div>
										</div>
									</div>
								</div>
							</div>
							<!--end::Body-->
						</form>
						<!--end::Form-->
					</div>
				</div>
				<!--end::Content acordeon-->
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
						<div class="col-12" v-show="selectEvidencia">
							<div class="form-check row d-flex">
								<div class="col-3">
									<input class="form-check-input" v-model="tipo_evidenciaFoto" type="checkbox" name="checkEvidenciaFoto" id="radioFotoEvidencia">
									<label class="form-check-label" for="flexRadioDefault1">
										Foto
									</label>
								</div>
								<div class="col-3">
									<input class="form-check-input" v-model="tipo_evidenciaVideo" type="checkbox" name="checkEvidenciaVideo" id="radioVideoEvidencia">
									<label class="form-check-label" for="flexRadioDefault1">
										Video
									</label>
								</div>
							</div>
						</div>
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




