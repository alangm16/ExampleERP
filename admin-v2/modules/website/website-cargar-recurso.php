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
		height: 30px;
		width: 100px;
	}
	table {
			width: 100%; 
			background-color: none;
	}
	.restrictions{
		font-size: 9px;
	}
	.background{
		background-color: #b6b5b5; 
	}
	.actividadesM{
			min-width: 350px;
			text-align: left;
	}
	.actividadesm{
			min-width: 150px;
			text-align: left;
	}
	table {
		overflow-x:auto;
	}
	table td {
		word-wrap: break-word;
		max-width: 500px;
	}
	#datatable-actividades td {
		white-space:inherit;
	}
	.total{
		border-top: 2px solid black !important;
	}
	.texto-f{
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
	}
	.titulo-cliente{
		width: 100%;
		font-size: 15px;
		margin-bottom: 20px;
		margin-top: 15px;
		text-align: left;
	}
	.header-logo{
		width: 100%;
	}
	.header-img{
		width: 30%;
		text-align: center;
	}
	.header-title{
		width: 60%;
		font-size: 20px;
		margin-left: 22px;
	}
	.header-empresa{
		width: 100%;
		text-align: center;
		font-size: 17px;
	}
	.tabla-estilo{
		margin-top: 5px;
		margin-bottom: 20px;
	}
	.dz-remove{
		font-size: 15px !important;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">Cargando recurso&nbsp;&nbsp;&nbsp;&nbsp;</span>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Nuevo documento</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" @click="insertar_archivo"><i class="fas fa-save text-dark-50"></i> Guardar</button>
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
													<div class="col-xl-7 my-2">														
														<div class="form-group row">
															<div class="col-md-12">
																<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
													            <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
													              <div class="dropzone-msg dz-message needsclick">
													                <h3 class="dropzone-msg-title">Suelta tu documento aquí o haz clic para cargar.</h3>
													              </div>
													            </div>
															</div>											
														</div>
														<!--end::Group-->
				                                        <div class="form-group row">
															<label class="col-form-label col-3 text-lg-right text-left">Nombre del documento</label>
																<div class="col-9">
																	<input type="text" id="textNombre" v-model="nombreArchivo" class="form-control" maxlength=150>
																</div>
														</div>
														<div class="form-group row">
															<label class="col-form-label col-3 text-lg-right text-left">Comentario del documento</label>
																<div class="col-9">
																	<input type="text" id="textNota" v-model="notaArchivo" class="form-control" maxlength=150>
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