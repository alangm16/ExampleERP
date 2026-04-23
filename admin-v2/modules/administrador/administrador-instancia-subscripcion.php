<?= $_SESSION["usuario"]->EMAIL ? '<script>var email_usuario = "'.$_SESSION["usuario"]->EMAIL.'"</script>' : '<script>var email_usuario = null </script>'?>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Subscripción
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            	<!--end::Dropdown-->
            	<!-- <span data-toggle="modal" data-target="#modal-nuevo-usuario">
            		<a href="#" class="btn btn-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Agregar usuario">
            			<i class="far fa-plus-square"></i>
            		</a>
            	</span> -->
            	<!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--Begin::Card-->
			<div class="card card-custom gutter-b">
				<!--End::Card-->
				<!--begin::Card-->
				<div class="card card-custom">
					<!--Begin::Header-->
					<div class="card-header card-header-tabs-line nav-tabs-line-3x">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-tabs-bold nav-tabs-line-3x" role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link active" data-toggle="tab" href="#tab_info_personal">
										<span class="nav-icon mr-2">
											<i class="fas fa-address-card mr-3"></i>
										</span>
										<span class="nav-text font-weight-bold">Información personal</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#tab_datos_bancarios">
										<span class="nav-icon mr-2">
											<i class="fas fa-credit-card mr-3"></i>
										</span>
										<span class="nav-text font-weight-bold">Método de pago</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Header-->
					<!--Begin::Body-->
					<div class="card-body">
						<div class="tab-content pt-5">
							<!--begin::Tab Content-->
							<div class="tab-pane active" id="tab_info_personal" role="tabpanel">
								<form class="form">
									<div class="form-group row">
										<label class="col-xl-3 col-lg-3 text-right col-form-label">Nombre completo</label>
										<div class="col-lg-9 col-xl-6">
											<input class="form-control form-control-lg form-control-solid" v-model="cliente.NOMBRE" :disabled="!vista_nuevo_usuario" type="text" value="" />
										</div>
									</div>
									<div class="form-group row">
										<label class="col-xl-3 col-lg-3 text-right col-form-label">Correo</label>
										<div class="col-lg-9 col-xl-6">
											<div class="input-group input-group-lg input-group-solid">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="la la-at"></i>
													</span>
												</div>
												<input v-model="cliente.EMAIL" disabled type="text" class="form-control form-control-lg form-control-solid" placeholder="Email" />
											</div>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-xl-3 col-lg-3 text-right col-form-label"></label>
										<div class="col-lg-9 col-xl-6">
											<a href="" v-if="vista_nuevo_usuario" @click="guardar_cliente()" class="btn btn-success font-weight-bolder">
											Guardar</a>
										</div>
									</div>
								</form>
							</div>
							<!--end::Tab Content-->
							<!--begin::Tab Content-->
							<div class="tab-pane" id="tab_datos_bancarios" role="tabpanel">
								<div v-show="!alert_paymenth_method" class="form-group row">
									<label class="col-xl-3 col-lg-3 text-right col-form-label">Datos bancarios</label>
									<div class="col-lg-9 col-xl-6">
										<form id="payment-form">
											<div id="card-element">
											<!-- Elements will create input elements here -->
											</div>
											<!-- We'll put the error messages in this element -->
											<div id="card-element-errors" role="alert"></div>
											<button class="btn btn-success mt-6" type="submit" id="submit-payment-btn">Subscribirse</button>
										</form>
									</div>
								</div>
								<div v-show="alert_paymenth_method" class="form-group row">
									<div class="col-12">
										<div class="alert alert-secondary" role="alert">
											Ya existe un método de pago para esta subscripción
										</div>
									</div>
								</div>
							</div>
							<!--end::Tab Content-->
						</div>
					</div>
					<!--end::Body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
	<!--end::Entry-->
	</div>
</div>
<!--end::Content-->