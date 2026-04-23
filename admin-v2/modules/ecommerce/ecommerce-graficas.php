<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Métrica de ventas</h5>
		</div>
		<!--end::Info-->
 
	</div>
</div>
<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom gutter-b">
				<div class="card-header flex-wrap border-0">
					
					<div class="card-body text-center">
						<div class="form-group">
							<label>Rango de fechas para productos más/menos vendidos:</label>
							<!--begin::Data range-->
							<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_productos" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
								<span class="text-muted font-size-base font-weight-bold mr-2" id="date_productos_title"></span>
								<span class="text-primary font-size-base font-weight-bolder" id="date_productos_date">Jan 1 - Dec 31</span>
							</a>
							<!--end::Data range-->
						</div>
						<div class="form-group">
							<label>Rango de fechas para ordenes por mes:</label>
							<!--begin::Data range-->
							<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_ordenes" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
								<span class="text-muted font-size-base font-weight-bold mr-2" id="date_ordenes_title"></span>
								<span class="text-primary font-size-base font-weight-bolder" id="date_ordenes_date">Jan 1 - Dec 31</span>
							</a>
							<!--end::Data range-->
						</div>
						<a @click="actualizarCharts" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
							<i class="icon text-dark-50 flaticon-refresh"></i> Filtrar
						</a>
					</div>			
				</div>
			</div>
			<!--end::Card-->
			<div class="row justify-content-center">
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">10 Productos más vendidos</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_mas_vendidos"></div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">No. de ordenes por mes</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_ordenes_mes"></div>
						</div>
					</div>
				</div>
			</div>

			<div class="row justify-content-center">
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">10 Productos menos vendidos</h3>
							</div>
						</div>
						<div class="card-body"> 
							<div id="chart_menos_vendidos"></div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card card-custom gutter-b">
						<div class="card-header h-auto">
							<div class="card-title">
								<h3 class="card-label">Ordenes pagadas</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart_ordenes_pagadas"></div>
						</div>
					</div>
				</div>
			</div>

			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>