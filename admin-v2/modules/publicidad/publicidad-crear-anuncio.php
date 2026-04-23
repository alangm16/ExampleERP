<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5 v-if="vistaNuevoCliente" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo anuncio
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar anuncio
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoCliente" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_anuncio(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_anuncio(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_anuncio(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_anuncio(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_anuncio(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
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
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#curso_datos_generales">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales del anuncio</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										
										<!--begin::Group-->
										<div class="form-group row" style="margin-bottom: 1px;">
											<span style="color:#979bb5;" class="col-form-label col-7 text-lg-right text-left">Imagen del anuncio</span>
										</div>
                                        <img v-if="anuncio.IMAGEN_M != null" class="image-input-wrapper" :src="anuncio.IMAGEN_M" width="100%" alt="">

                                        <div class="form-group row">
											<div style="text-align: center; margin: 0 auto;">
												<div class="image-input image-input-outline">
													<label class="btn btn-xs btn-icon btn-light-dark btn-hover-text-success" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                                    <i class="fa la-upload "></i>
														<input type="file" name="imagen" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event)">
														<input type="hidden" name="imagen_remove">
												</div>
											</div>
										</div>
                                        <div class="form-group row" style="margin-top: 10px;">
                                                <label class="col-form-label col-2 text-lg-right text-right">Link:</label>
												<input  class="form-control col-form-label col-10 "  v-model="anuncio.LINK" type="text" >
										</div>
                                        <div class="form-group row">
                                                <label class="col-form-label col-2 text-lg-right text-right">Nombre:</label>
												<input  class="form-control col-form-label col-10 " v-model="anuncio.NOMBRE" type="text" >
										</div>

                                        <div class="form-group row">
                                                <label class="col-form-label col-2 text-lg-right text-right">Tipo:</label>
                                                <select class="form-control col-4"  v-model="anuncio.TIPO">
                                                    <option>box</option>
                                                    <option>horizontal</option>
                                                    <option>vertical</option>
                                                    <option>mobile</option>
                                                </select><label class="col-form-label col-2 text-lg-right text-right">Límite</label>
                                                <select class="form-control col-4" v-model="anuncio.TIPO_LIMITE">
                                                    <option>fecha</option>
                                                    <option>cantidad</option>
                                                </select>
										</div>
                                       
                                        <div class="form-group row" >
                                                
                                                <label v-if="anuncio.TIPO_LIMITE == 'cantidad'"  class="col-form-label col-2 text-lg-right text-right">Cantidad:</label>
                                                <input v-if="anuncio.TIPO_LIMITE == 'cantidad'"  class="form-control col-form-label col-4 " v-model="anuncio.CANTIDAD_LIMITE" type="number" >
                                                
                                             <label v-if="anuncio.TIPO_LIMITE == 'fecha'" class="col-form-label col-2 text-lg-right text-right">Fecha:</label>
                                             <input v-if="anuncio.TIPO_LIMITE == 'fecha'" v-model="anuncio.FECHA_LIMITE" type="date" class="form-control col-4" />
                                             <label class="col-form-label col-2 text-lg-right text-right">Estatus</label>
                                                <select class="form-control col-4" v-model="anuncio.ACTIVO">
                                                    <option value=1>activo</option>
                                                    <option value=0>inactivo</option>
                                                </select>
                                                
                                               
										</div>
                                        <div class="form-group row">
                                                <label class="col-form-label col-2 text-lg-right text-right">Propietario:</label>
												<input  class="form-control col-form-label col-10 " v-model="anuncio.PROPIETARIO" type="text" >
										</div>
                                        

                                       
										 
																	
										<!--end::Group-->
									</div>
								</div>
								<!--end::Row-->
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
</div>


<?= $_REQUEST['id'] ? '<script>var id = "' . $_REQUEST['id'] . '"</script>' : '<script>var id = null </script>' ?>;