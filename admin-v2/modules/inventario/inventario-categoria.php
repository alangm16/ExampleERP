<?= $_REQUEST['id'] ? '<script>const id_categoria = ' . $_REQUEST['id'] . '</script>' : '<script>const id_categoria = null </script>' ?>
<?= '<script>const id_instancia =' . $_SESSION["usuario"]->ID_INSTANCIA . '</script>' ?>
<style>
	.nav .nav-link .nav-text {
		color: #3F4254;
	}
	.nav.nav-pills.nav-light-primary .show>.nav-link,
	.nav.nav-pills.nav-light-primary .nav-link:hover:not(.active) {
		background-color: #F3F6F9;
	}
	.nav.nav-pills.nav-light-primary .nav-link.active {
		background-color: #F3F6F9;
	}
	.nav-icon .svg-icon svg {
		height: 22px;
		width: 22px;
	}
	div.dataTables_wrapper div.dataTables_filter input {
		width: 100% !important;
	}
	@media screen and (max-width: 1024px) {
		div.dataTables_wrapper div.dataTables_filter input {
			width: 80% !important;
		}
	}
</style>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="!categoria.ID" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nueva categoria
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar categoria
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="categoria.ID" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{categoria.NOMBRE}}</span>
				</div>
				<!--end::Search Form-->

			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-primary font-weight-bold" @click="saveCategoria">
					<i class="fas fa-save"></i>
					Guardar
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Aside-->
				<div class="col-md-5 col-xl-4" id="">
					<!--begin::Card-->
					<div class="card card-customsticky" data-sticky="true" data-margin-top="134" data-sticky-class="stickyjs">
						<div class="card-body">
							<!--begin::User-->
							<div class="d-flex align-items-center pb-9">
								<div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
									<div class="symbol-label"></div>
								</div>
								<div>
									<p class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary" v-cloak>
										{{categoria.CATEGORIA}}
									</p>
									<div class="text-muted" v-cloak>
										ID: {{categoria.ID}}
									</div>
								</div>
							</div>
							<!--end::User-->
							<ul class="nav flex-column nav-light-primary nav-bold nav-pills">
								<li class="nav-item mb-2">
									<a class="nav-link py-4 active" data-toggle="tab" href="#datos_de_categoria">
										<span class="nav-icon mr-2">
											<i class="flaticon-clipboard icon-lg"></i>
										</span>
										<span class="nav-text font-size-lg">Datos de categoria</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="col-md-7 col-xl-8">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_de_categoria" role="tabpanel" aria-labelledby="datos_de_categoria">
							<!--begin::Card Datos de categoria-->
							<div class="card card-custom" id="card_categoria">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Datos de categoria</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-12">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Nombre</label>
													<input v-model="categoria.CATEGORIA" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
								</div>
								<!--end::Body-->
							</div>
							<!--end::Card Datos de categoria-->
						</div>
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>
<!--end::Content