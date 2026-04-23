<div class="content d-flex flex-column flex-column-fluid" id="vue-content" >
	<div v-cloak> 
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 v-if="vistaNuevoparque" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Nuevo parque
					</h5>
					<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Actualizar parque
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<span v-if="!vistaNuevoparque" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
					</div>
					<!--end::Search Form-->
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
					<!--begin::Dropdown-->
					<div v-if="vistaNuevoparque" class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Guardar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item"> 
									<a href="" @click="guardar_parque(3)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Guardar</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Dropdown-->
					<!--begin::Dropdown-->
					<div v-else class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Guardar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item">
									<a href="" @click="editar_parque(1)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-writing"></i>
										</span>
										<span class="navi-text">Actualizar y seguir</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="" @click="editar_parque(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Actualizar y agregar nuevo</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="" @click="editar_parque(3)" class="navi-link">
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
											<i class="far fa-id-card"></i>
										</span>
										<span class="nav-text font-size-lg">Datos Generales</span>
									</a>
								</li>
								<li v-if="!vistaNuevoparque" class="nav-item mr-3">
									<a class="nav-link" href="?view=vindgroup-parques-numeracion&menu=vindgroup-parques&id=<?php echo $_REQUEST['id'] ?>">
										<span class="nav-icon">
											<i class="fas fa-list-ol"></i>
										</span>
										<span class="nav-text font-size-lg">Numeración</span>
									</a>
								</li>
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
								<div class="tab-pane show active px-2" id="parque_datos_generales" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-1"></div>
										<div class="col-xl-8">
											<!--begin::Row-->
											<div class="row">
												<label class="col-3"></label>
												<div class="col-9">
													<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<!--<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
												<div class="col-3">
													<span class="switch switch-primary">
														<label>
															<input v-model="activo" type="checkbox" checked="checked" name="select" />
															<span></span>
														</label>
													</span>
												</div>
											</div>-->
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Nombre del parque</label>
												<div class="col-9">
													<input type="text" id="textNombre" v-model="nombre" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Modalidad</label>
												<div class="col-9">
													<input type="text" id="textModalidad" v-model="modalidad" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Ubicación</label>
												<div class="col-9">
													<input type="text" id="textUbicacion" v-model="ubicacion" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Desarrollador / Inversionista</label>
												<div class="col-9">
													<input type="text" id="textDesarrollador" v-model="desarrollador" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Fabricante</label>
												<div class="col-9">
													<input type="text" id="textFabricante" v-model="fabricante" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Modelo de turbina</label>
												<div class="col-9">
													<input type="text" id="textturbina" v-model="turbina"    class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->	
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">
											    Fecha de construcción</label>
												<div class="col-9">
													<input type="text" id="textConstruccion" v-model="construcción" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Fecha de COD</label>
												<div class="col-9">
													<input type="text" id="textCod" v-model="cod" class="form-control">
												</div>
											</div>
											<!--end::Group-->
												<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Estado</label>
												<div class="col-9">
													<select id="select_etapa" class="form-control" v-model="estado">
														<option v-for="etapa in etapas_opciones" :value="etapa">{{etapa}}</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Capacidad de un aerogenerador (MW)</label>
												<div class="col-9">
													<input type="number" step="0.1" id="textCapacidad" v-model="capacidad" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Total de aerogeneradores</label>
												<div class="col-9">
													<input type="number" step="1" id="textAero" v-model="aerogeneradores" class="form-control">
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Capacidad total del parque (MW)</label>
												<div class="col-9">
													<input type="number" step="1" v-bind:value="capacidad_total_parque" class="form-control" disabled>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Acrónimo</label>
												<div class="col-9">
													<input type="text" id="textAcronimo" v-model="acronimo" class="form-control" disabled>
												</div>
											</div>
											<!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Clientes</label>
                                            <div class="col-9" style="margin-top:15px">
                                            <!--begin: Wizard Nav-->
                                                <div>
                                                    <!--begin::Wizard Step 1 Nav-->
                                                    <div class="checkbox-list" v-for="cliente in clientes">     
                                                    <label class="checkbox checkbox-lg" style="margin-bottom:15px;">
                                                    <input v-model="op_cliente" type="checkbox"  name="opt[]" :value="cliente.ID"/>
                                                    <span></span>
                                                       {{cliente.NOMBRE_CONTACTO+ " - " + cliente.NOMBRE_EMPRESA}}
                                                    </label>    
                                                    </div>
                                                    <!--end::Wizard Step 1 Nav-->
                                                </div>
                                            <!--end: Wizard Nav-->  
                                            </div>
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
</div>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>; 
