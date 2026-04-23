<style type="text/css">
	#toast-container{
		/*display: none !important;*/
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div v-cloak>
		<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!-- <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a> -->
					<!--begin::Title-->
					<h5 id="vistaNombre" v-if="vistaNuevoEmpleado" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						<?= $VISTA->VISTA; ?>
					</h5>
					<h5 id="vistaNombre" v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Actualizar Empleado
					</h5>
					<!--end::Title-->
					<!--begin::Separator-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
					<!--end::Separator-->
					<!--begin::Search Form-->
					<div class="d-flex align-items-center" id="kt_subheader_search">
						<a v-bind:href="'./?view=pearo-crear-empresa&menu=pearo-crear-empleado&id_empresa='+
						id_empresa" class="text-dark-50 font-weight-bold"id="kt_subheader_total">{{ empresa }}</a>
					</div>
					<span class="switch switch-primary switch-sm ml-5"><label><input @change="empleado_activo()" v-model="status" type="checkbox" dname="select"> <span></span></label></span>
					<!-- <span class="switch switch-primary switch-sm ml-5"><label><input @change="empresa_activa()" v-model="activo" type="checkbox" dname="select"> <span></span></label></span> -->
					<!--end::Search Form-->
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
					<!--begin::Dropdown-->
					<div v-if="vistaNuevoEmpleado" class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<i class="icon text-dark-50 fas fa-save"></i> Guardar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item">
									<a href="#" @click="guardar_empleado(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Guardar y agregar nuevo</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="#" @click="guardar_empleado(3)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-hourglass-1"></i>
										</span>
										<span class="navi-text">Guardar y salir</span>
									</a>
								</li>
							</ul>
						</div>
						<!--end::Search Form-->
					</div>
					<!--begin::Dropdown-->
					<div v-else class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<i class="icon text-dark-50 fas fa-save"></i> Actualizar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item">
									<a href="#" @click="editar_empleado(1)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-writing"></i>
										</span>
										<span class="navi-text">Actualizar y seguir</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="#" @click="editar_empleado(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Actualizar y agregar nuevo</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="#" @click="editar_empleado(3)" class="navi-link">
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
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
		<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div v-if="'<?php echo($_REQUEST['id_empleado'])?>' != ''" class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-empleados-documentos&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Documentos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-empleados-activos-asignados&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Activos Asignados</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
					<!--begin::Toolbar-->
					<div v-else class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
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
							<div class="tab-pane show active px-7" id="empleado_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Empleado:</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input v-model="empleado.NOMBRE" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Empresa</label>
											<div class="col-9">
												<select class="" id="op_empresa">
													
                        						</select>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permisos:</label>
											<div class="col-9">
												<select class="form-control form-control-lg form-control-solid" id="select_permiso" v-model="empleado.PERMISOS">
													<option v-for="permiso in permisos" :value="permiso.TIPO" class="form-control form-control-lg form-control-solid">{{permiso.TIPO}}</option>
												</select>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Email</label>
											<div class="col-9">
												<input v-model.trim="empleado.EMAIL" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
											<div class="col-9">
												<input v-model="empleado.TELEFONO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Fecha de nacimiento</label>
											<div class="col-9">
												<input v-model="empleado.FECHA_NACIMIENTO" class="form-control form-control-lg form-control-solid" type="date" placeholder="aaaa-mm-dd">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Status</label>
											<div class="col-9">
												<input v-model="empleado.STATUS" class="form-control form-control-lg form-control-solid" type="text" >
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Puesto</label>
											<div class="col-9">
												<input v-model="empleado.PUESTO" class="form-control form-control-lg form-control-solid" type="text" >
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Fecha de ingreso</label>
											<div class="col-9">
												<input v-model="empleado.FECHA_INGRESO" class="form-control form-control-lg form-control-solid" type="date" placeholder="aaaa-mm-dd">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
											<div class="col-9">
												<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoEmpleado || !imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
													<div class="image-input-wrapper" id="image-wrapper"></div>
													<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
														<i class="fa fa-pen icon-sm text-muted"></i>
														<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
														<input type="hidden" name="imagen_remove">
													</label>
													<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
														<i class="ki ki-bold-close icon-xs text-muted"></i>
													</span>
													<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
														<i class="ki ki-bold-close icon-xs text-muted"></i>
													</span>
												</div>
											</div>
										</div> 
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Resumen</label>
											<div class="col-9">
												<input v-model="empleado.RESUMEN" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Sueldo</label>
											<div class="col-9">
												<input v-model.number="empleado.SUELDO" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Beneficios</label>
											<div class="col-9">
												<input v-model="empleado.BENEFICIOS" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">NSS</label>
											<div class="col-9">
												<input v-model="empleado.NSS" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">CURP</label>
											<div class="col-9">
												<input v-model="empleado.CURP" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->                                           
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">RFC</label>
											<div class="col-9">
												<input v-model="empleado.RFC" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Area</label>
											<div class="col-9">
												<input v-model="empleado.AREA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Jefe directo</label>
											<div class="col-9">
												<select class="form-control datatable-input" id="op_empleados">
												</select>
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">País</label>
											<div class="col-9">
												<select class="form-control datatable-input" id="op_paises">
												</select>
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Dirección</label>
											<div class="col-9">
												<input v-model="empleado.DIRECCION" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Cuenta bancaria</label>
											<div class="col-9">
												<input v-model="empleado.CUENTA_BANCARIA" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group--> 
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Clave</label>
											<div class="col-9">
												<input v-model="empleado.CLAVE" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Banco</label>
											<div class="col-9">
												<input v-model="empleado.BANCO" class="form-control form-control-lg form-control-solid" type="text">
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

<?= $_REQUEST['id_empleado'] ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = null </script>'?>; 
<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>; 