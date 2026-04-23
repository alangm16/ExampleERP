<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div v-cloak> 
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 v-if="vistaNuevoCliente" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Nuevo cliente
					</h5>
					<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Actualizar cliente
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<span v-if="!vistaNuevoCliente" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{cliente_a_agregar.NOMBRE}}</span>
					</div>
					<!--end::Search Form-->
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
					<!--begin::Dropdown-->
					<div v-if="vistaNuevoCliente" class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Guardar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item"> 
									<a href="" @click="guardar_cliente(1)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Guardar y salir</span>
									</a>
								</li>
                                <li class="navi-item"> 
									<a href="" @click="guardar_cliente(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Guardar y agregar nuevo</span>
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
									<a href="" @click="guardar_cliente(1)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-writing"></i>
										</span>
										<span class="navi-text">Actualizar y salir</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="" @click="guardar_cliente(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Actualizar y agregar nuevo</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="" @click="guardar_cliente(3)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-hourglass-1"></i>
										</span>
										<span class="navi-text">Actualizar y seguir aquí</span>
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
								<li class="nav-item mr-3">
									<a class="nav-link" href="?view=vindgroup-clientes-usuarios&menu=vindgroup-clientes-usuarios&id=<?php echo $_REQUEST['id'] ?>">
										<span class="nav-icon">
											<i class="fas fa-clipboard-list"></i>
										</span>
										<span class="nav-text font-size-lg">Usuarios</span>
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
								<div class="tab-pane show active px-7" id="parque_datos_generales" role="tabpanel">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-1"></div>
										<div class="col-xl-8 my-2">
											<!--begin::Row-->
											<div class="row">
												<label class="col-3"></label>
												<div class="col-9">
													<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
												</div>
											</div>
											<!--end::Row-->
                                            <!--begin::Group-->
											<div class="form-group row">
                                                <label class="col-3 col-form-label">Nombre Comercial</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtNombre" v-model="cliente_a_agregar.NOMBRE" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Teléfono</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtTel" v-model="cliente_a_agregar.TELEFONO" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Email</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtEmail" v-model="cliente_a_agregar.EMAIL" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">RFC</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtRFC" v-model="cliente_a_agregar.RFC" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>                                            
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Empresa</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtEmpresa" v-model="cliente_a_agregar.EMPRESA" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Razón social</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtRazon" v-model="cliente_a_agregar.RAZON_SOCIAL" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Dirección</label>
                                                <div class="col-9">
                                                    <div class="input-group">
                                                        <input id="txtDir" v-model="cliente_a_agregar.DIRECCION" class="form-control" type="text">
                                                    </div>		
                                                </div>
                                            </div>
                                            <!--begin::Group-->
                                            <!--end::Group-->
                                            <div class="form-group row">
                                                <label class="col-3 col-form-label">Parques</label>
                                                    <div class="col-9" style="margin-top:15px">
                                                        <!--begin: Wizard Nav-->
                                                            <div >
                                                            <!--begin::Wizard Step 1 Nav-->
                                                            <div class="checkbox-list" v-for="parque in parques">     
                                                            <label class="checkbox checkbox-lg" style="margin-bottom:15px;">
                                                            <input  v-model="op_parque" type="checkbox" :value="parque.ID"/>
                                                            <span></span>
                                                            {{ parque.PARQUE+ " - " + parque.ACRONIMO}}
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
