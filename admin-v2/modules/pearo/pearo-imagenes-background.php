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
		 width: 90%; 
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
		max-width: 500px;
		}
		#datatable-actividades td {
		white-space:inherit;
		}
</style>


<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak> 
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>			
			<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
            </h5>
			<!--end::Title-->
			<!--end::Search Form-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div v-if="cambioFoto" class="d-flex align-items-center">
			<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" @click="guardarFotos"><i class="fas fa-save text-dark-50"></i> Guardar</button>
		</div>
					
		<!--end::Toolbar-->

	</div>
</div>

<div class="d-flex flex-column-fluid">
	<!--begin::Container-->
	<div class="container-fluid" v-cloak>
		<!--begin::Profile Personal Information-->
		<div class="d-flex flex-row"style=" height: 100%;">
			<!--begin::Aside-->
			<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
				<!--begin::Profile Card-->
				<div class="card card-custom"style=" height: 100%;">
					<!--begin::Body-->
					<div class="card-body pt-4">
						<!--begin::Toolbar-->
						<div class="d-flex justify-content-end">
							<div class="dropdown dropdown-inline">
								<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
								</div>
							</div>
						</div>
						<!--end::Toolbar-->
						<!--begin::User-->
						<div class="d-flex align-items-center">
							<div>
								<span class="font-weight-bolder font-size-h5 text-dark-75">{{background.NOMBRE_EMPLEADO}}</span>
								
								<div class="mt-2">	
								</div>
							</div>
						</div>
						<!--end::User-->
						<!--begin::Contact-->
						<div class="py-9">
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Fecha de solicitud:</span>
								<a class="text-muted text-hover-primary">{{background.FECHA_SOLICITUD}}</a>
							</div>
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Fecha de conclución:</span>
								<a class="text-muted text-hover-primary">{{background.FECHA_TERMINACION}}</a>
							</div>
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Puesto / Vacante:</span>
								<a class="text-muted text-hover-primary">{{background.PUESTO_VACANTE}}</a>
							</div>
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Empresa:</span>
								<a class="text-muted text-hover-primary">{{background.NOMBRE_EMPRESA}}</a>
							</div>
							<div class="d-flex align-items-center mb-2">
								<span class="font-weight-bold mr-2">Estado:</span>
								<a class="text-muted text-hover-primary">{{background.STATUS}}</a>
							</div>							
						</div>
						<!--end::Contact-->
						<!--begin::Nav-->
						<div class="navi navi-bold navi-hover navi-active navi-link-rounded">
							<ul class="nav flex-column nav-light-primary nav-bold nav-pills">
							<li class="nav-item mb-2 ">
								<a class="nav-link py-4 active" data-toggle="tab" href="#imagenes">
									<span class="navi-icon mr-2">
									<i class="far flaticon2-sheet"></i>
									</span>
									<span class="nav-text font-size-lg">Imágenes</span>
								</a>
								</li>
								<li class="nav-item mb-2">
								<a href="?view=pearo-datos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
									<span class="navi-icon mr-2">
									<i class="far flaticon2-list-2"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales del aspirante</span>
								</a>
								</li>
								<li class="nav-item mb-2">
								<a href="?view=pearo-estructura-familiar-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
									<span class="navi-icon mr-2">
									<i class="far flaticon2-group"></i>
									</span>
									<span class="nav-text font-size-lg">Estructura familiar</span>
								</a>
								</li>
								<li class="nav-item mb-2">
								<a href="?view=pearo-aspectos-culturales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
									<span class="navi-icon mr-2">
									<i class="far flaticon2-open-text-book"></i>
									</span>
									<span class="nav-text font-size-lg">Aspectos culturales</span>
								</a>
								</li>
								<li class="nav-item mb-2">
									<a href="?view=pearo-aspectos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
										<span class="navi-icon mr-2">
										<i class="far flaticon2-copy"></i>
										</span>
										<span class="nav-text font-size-lg">Aspectos generales</span>
									</a>
									</li>
				                <!-- <li class="nav-item mb-2">
				                  <a class="nav-link py-4" data-toggle="tab" href="#documentacion">
				                  	<span class="navi-icon mr-2">
					                  <i class="far flaticon2-document"></i>
					                </span>
				                    <span class="nav-text font-size-lg">Documentacion</span>
				                  </a>
				                </li> -->
				                <li class="nav-item mb-2">
				                  <a href="?view=pearo-archivos-background&menu=pearo-archivos-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
				                    <span class="navi-icon mr-2">
				                      <i class="far flaticon2-sheet"></i>
				                    </span>
				                    <span class="nav-text font-size-lg">Documentos</span>
				                  </a>
				                </li>
				                <li class="nav-item mb-2">
				                  <a href="?view=pearo-notas-background&menu=pearo-notas-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">

				                    <span class="navi-icon mr-2">
				                      <i class="fas fa-clipboard-list"></i>
				                    </span>
				                    <span class="nav-text font-size-lg">Notas</span>

				                  </a>
				                </li>
			              </ul>																																		
						</div>
						<!--end::Nav-->
					</div>
					<!--end::Body-->
				</div>
				<!--end::Profile Card-->
			</div>
			<!--end::Aside-->
			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8">
			<!--begin::Card-->
			<div class="card card-custom" style=" height: 100%;">
				 <div class="card-header py-3">
					  <div>
						<div class="card-title align-items-start flex-column">
							<h3 class="card-label font-weight-bolder text-dark">Imágenes</h3>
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
								<form class="form" id="kt_form">
									<div class="tab-content">
										<div class="tab-pane show active px-7" id="img_background_check" role="tabpanel">
											<div class="row">
												<div class="col-xl-12 my-2">
													<div class="form-group row">
														<label class="col-form-label col-2 text-lg-right text-left">Foto del rostro</label>
														<div class="col-4">															
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_1">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto1" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
														<label class="col-form-label col-2 text-lg-right text-left">Foto casa exterior</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto2" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
													</div>	
													<br><br>												
													<div class="form-group row">
														<label class="col-form-label col-2 text-lg-right text-left">Foto casa interior 1</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_3">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto3" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
														<label class="col-form-label col-2 text-lg-right text-left">Foto casa interior 2</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_4">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto4" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
													</div>
													<br><br>
													<div class="form-group row">
														<label class="col-form-label col-2 text-lg-right text-left">Google Maps</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_5">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto5" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
														<label class="col-form-label col-2 text-lg-right text-left">Foto colonia 1</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_6">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto6" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
													</div>
													<br><br>
													<div class="form-group row">
														<label class="col-form-label col-2 text-lg-right text-left">Foto colonia 2</label>
														<div class="col-4">
															<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_7">
												              	<div class="dropzone-msg dz-message needsclick">
												                	<img style = "border-radius: 10px;" class="image-input" :src="'<?=GLOBAL_PUBLIC_REPO.'/'?>'+foto7" height="155" width="155"/>
												              	</div>
													        </div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</form>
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

</div>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>
