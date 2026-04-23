<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Estadísticas
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				
			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<div class="row">
				<div class="col-12">
					<!--begin::Card-->
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">Lotes</h3>
							</div>
						</div>
						<div class="card-body">
							<!--begin::Chart-->
							<div id="chart_lotes" class="d-flex justify-content-center"></div>
							<!--end::Chart-->
						</div>
					</div>
					<!--end::Card-->
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!--begin::Card-->
					<div class="card card-custom gutter-b">
						<div class="card-header">
							<div class="card-title">
								<h3 class="card-label">Ingresos</h3>
							</div>
						</div>
						<div class="card-body">
							<!--begin::Chart-->
							<div id="chart_pagos"></div>
							<!--end::Chart-->
						</div>
					</div>
					<!--end::Card-->
				</div>
				
			</div>
		</div>
		<!--end::Container-->
	</div>
</div>