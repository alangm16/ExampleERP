<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Configuracion control de caja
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
				
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div  class=" ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon"  @click="abrir_modal()" aria-haspopup="true" aria-expanded="false">
						<i class="far fa-plus-square"></i>
					</button>
					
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
							<li>
							<a class="nav-link" href="./?view=caja-configuracion&menu=caja-configuracion" >
									<span class="nav-icon">
										<i class="flaticon2-gear icon-lg"></i>
									</span>
									<span class="nav-text font-size-lg">Configuración</span>
								</a>
							<!--end::Item-->
							<li>
							<!--end::Item-->
							<!--begin::Item-->
                            <li>
							<a class="nav-link active" href="#" data-toggle="tab">
									<span class="nav-icon">
										<i class="flaticon-list-2 icon-lg"></i>
									</span>
									<span class="nav-text font-size-lg">Etiquetas</span>
								</a>
							<!--end::Item-->
							<li>
							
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
							
							<!--end::Tab-->
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="producto_datos_entradas" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7">
										<div class="my-2">
											<!--begin::Row-->
											<div class="row">
												<label class="col-form-label col-3 text-lg-right text-left"></label>
												<div class="col-9">
												</div>
											</div>
											<!--end::Row-->
											<div class="form-group row" v-if="vistaNuevaetiqueta" >
												<label class="col-3"></label>
												<div class="col-9">
													<label class="text-dark font-weight-light mb-10  text-lg-center text-center ">Agrega una etiqueta para empezar</label>
												</div>
											</div>
											<div v-else  v-for="( key, index) in etiquetas">
												<div  class="form-group row" >
												<label class="col-xl-3 col-lg-3 text-right col-form-label">Etiqueta {{index+1}} </label>
												<div class="col-lg-8 col-xl-6">
													<input class="form-control form-control-lg form-control-solid" v-model="key.NOMBRE"  type="text">
												</div>
												<div class="col-md-1 pl-lg-0 align-self-end">
													<button type="button" class="btn btn-icon btn-outline-primary btn-sm mt-2 mt-lg-0 mb-lg-1 my- btn-save-txt" @click="actualizar_etiqueta({index})">
														<i class="fas fa-save"></i>
													</button>
												</div>
												<div class="col-md-1 pl-lg-0 align-self-end">
													<button type="button" class="btn btn-icon btn-outline-danger btn-sm mt-2 mt-lg-0 mb-lg-1 my- btn-save-txt"  v-on:click="confirmacion({index})">
														<i class="fas fa-trash-alt"></i>
													</button>
												</div>
											</div>

												<!--end::Group-->
											 </div> 
											
										
											<!--end::Group-->
										</div>
									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
							<!--begin::Tab-->
							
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
	<div class="modal fade" id="modal-nueva-etiqueta" tabindex="-1" role="dialog" aria-labelledby="modal-tipo-pago-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-tipo-pago-label">Etiqueta Nueva</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
				<div class="form-group row" style=" margin-left:20px;">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-7">
							<div class="input-group">
								<input v-model="nueva_etiqueta" class="form-control" type="text">
							</div>
						</div>
					</div>
				</div>
				
				<div class="modal-footer">
				
					<button type="button" class="btn btn-light-primary font-weight-bold" style="position: absolute; margin-right:67%"  data-dismiss="modal" >
						Cancelar
					</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="insertar_etiqueta" >
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>