<style>
	@font-face {
	font-family: 'ArialNarrow';
	src: url('./assets/fonts/ArialNarrow.ttf');
	}
	.title{
		font-size: 11px;
	}
	.reporte{
		align-items: center;
		display: flex;
		flex-direction: column;
		background-color: none;
		margin-top: 40px;
	}
	.red{
		background-color: #ff0000;
	}
	#reporte{
		background-color: none;
	}
	.reporte table, .reporte  th, .reporte td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
		font-family: 'Arial_Narrow';
	}
			
	.espacio  {
		height:26px;

	   
	}
	.campo {
		width: 120px;
	}
	.left {
		text-align: left !important;
		height: 30px;
		background-color: #b6b5b5;
		width: 100px;
	}
	table {
		 width: 95%; 
		 background-color: none;
	}
	.restrictions{
		font-size: 9px;
	}
	.background{
		background-color: #b6b5b5; 
	}
	.actividades{
		 min-width: 250px;
		 text-align: left;
	}
	.horas{
		min-width: 50px;
	}
	.wtg{
		min-width: 70px;
	}
	
	table {
	overflow-x:auto;
	}
	table td {
	word-wrap: break-word;
	max-width: 200px;
	}
	#datatable-actividades td {
	white-space:inherit;
	}
	.dz-remove {
		font-size: 1em !important;
	}

</style>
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
			<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">Mis documentos&nbsp;&nbsp;&nbsp;&nbsp;</span>
			<!--end::Title-->
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
			<!--begin::Search Form-->
			<div class="d-flex align-items-center" id="kt_subheader_search">
				<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Documentos</span>
			</div>
			<!--end::Search Form-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
				<a type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" href="?view=website-cargar-recurso&menu=website-cargar-recurso&id=<?php echo $_REQUEST['id']; ?>"><i class="fas flaticon2-sheet text-dark-50"></i> Nuevo documento</a>
			</div>	
		
		<!--end::Toolbar-->

	</div>
</div>

<div class="d-flex flex-column-fluid">
	<!--begin::Container-->
	<div class="container-fluid" v-cloak>
		<!--begin::Profile Personal Information-->
		<div class="d-flex flex-row"style=" height: 100%;">
			
			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8">
			<!--begin::Card-->
			<div class="card card-custom" style=" height: 100%;">
				 <div class="card-header py-3">
					  <div>
						<div class="card-title align-items-start flex-column">
							<h3 class="card-label font-weight-bolder text-dark">Documentos</h3>
						</div>
						<div>
						   
					  </div>
					</div>
					  
				 </div>
				 <div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
				<!--begin::Entry-->
					<div class="d-flex flex-column-fluid">
					<!--begin::Container-->
						<div class="container" v-cloak> 
							<div class="card-body pt-md-10 px-md-15">
							<!--begin: Datatable-->
								<table class="table display" id="datatable-recursos" width="100%">
									<thead class="text-center">
										<tr>
											<th>Nombre del documento</th>
											<th>Archivo</th>
											<th>Comentarios</th>
                                            <th>Fecha</th>
											<th>Ajustes</th>																	
										</tr>
									</thead>
								</table>
							<!--end: Datatable-->
							</div>	
							<!--end::Card-->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Entry-->
				</div>
				<!--end::Card-->
			</div>
			 </div>
		</div>
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="modal-nuevo-recurso" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-recurso-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-recurso-label">Editar recurso</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="closeModal">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre del documento: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="recursoEditar.NOMBRE_DOCUMENTO" class="form-control" type="text" placeholder="Ingresa el nombre para el archivo" maxlength=150>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Comentarios: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="recursoEditar.COMENTARIOS" class="form-control" type="text" placeholder="Ingresa el título para el dominio" maxlength=150>
							</div>							
						</div>
					</div>
					<div class="form-group row ">
						<label class="col-4 col-form-label align-middle">Archivo actual: </label>
						<div class="col-4 btn btn-primary" id="buttonVerAhora">
							<i class="fas fa-eye text-light text-left"></i> &nbsp;&nbsp;&nbsp;
							<a href="#" class="text-light text-left" >Ver Ahora</a>
						</div>
					</div>
					<div class="form-group justify-content-center d-flex">
						<label class="col-12 col-form-label text-center align-text-bottom">¿Desea actualizar también el archivo?</label>
					</div>
					<div class="form-group">
						<div class="col-12 d-flex justify-content-center d-flex " >
							<a href="#" class="btn btn-danger" id="botonCambiarArchivo">Quiero cargar un nuevo archivo</a>
						</div>
					</div>
					<div class="d-flex flex-column-fluid fade" style="height: 0px !important;" id="dropzone-area">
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
												<a class="nav-link active" href="#">
													<span class="nav-icon">
														<i class="fas fa-clipboard-list"></i>
													</span>
													<span class="nav-text font-size-lg">Adjuntar documento</span>
												</a>
											</li>
												<!--end::Item-->
											</ul>
									</div>
									<!--end::Toolbar-->
								</div>
								<!--end::Card header-->
								<!--begin::Card body-->
								<form class="form" id="kt_form">
									<div class="tab-content">
										<!--begin::Tab-->
										<div class="tab-pane show active px-7" id="" role="tabpanel">
											<!--begin::Row-->
											<div class="card-body">
												<!--begin: Form-->
													<form class="form" id="kt_form">
														<div class="tab-content">
															<!--begin::Tab-->
															<div class="tab-pane show active px-7" id="" role="tabpanel">
																<!--begin::Row-->
																<div class="row" style="justify-content: center;">													
																	<div class="col-xl-12">														
																		<div class="form-group row">
																			<div class="col-xl-12">
																				<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
																				<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
																				<div class="dropzone-msg dz-message needsclick">
																					<h3 class="dropzone-msg-title">Suelta tu documento aquí o haz clic para cargar.</h3>
																				</div>
																				</div>
																			</div>											
																		</div>					
																	</div>
																</div>
																<!--end::Row-->
															</div>
															<!--end::Tab-->
														</div>
													</form>
												<!--end: Form-->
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

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardarCambios()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>



</div>

<?= $_REQUEST['id_instancia'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script> var id = null </script>'?>
