<style>
	/*Ajuste de filtros*/
	@media (max-width: 1366px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}
</style>
<?= $_REQUEST['tclave'] ? '<script>var tclave = ' . $_REQUEST['tclave'] . '</script>' : '<script>var tclave = null </script>' ?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
          <i class="far fa-caret-square-left"></i>
        </a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
          <?= $VISTA->VISTA; ?>
        </h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
        <!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold mr-5" id="kt_subheader_total">{{tnombre}}</span>
				</div>
				<!--end::Search Form-->
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid max-w-175px">
					<input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar" />
					<div class="input-group-append">
						<span class="input-group-text">
							<span class="svg-icon svg-icon-md">
								<!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
								<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
									<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
										<rect x="0" y="0" width="24" height="24" />
										<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
										<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
									</g>
								</svg>
								<!--end::Svg Icon-->
							</span>
						</span>
					</div>
				</div>
				<!--end::Search-->	
        <!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
				<!--begin:: Filter product-->
        <div class="p-2 max-w-500px shadow-sm">
					<div class="d-flex">
						<div class="form-check" style="margin-right: 10px;">
							<input class="form-check-input" type="radio" name="exampleRadios" id="exists-checkbox" value="exists-checkbox">
							<label class="form-check-label" for="exists-checkbox">Existencia</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" type="radio" name="exampleRadios" id="non-exists-checkbox" value="non-exists-checkbox">
							<label class="form-check-label" for="non-exists-checkbox">Sin existencia</label>
						</div>
					</div>
				</div>
				<a id="filtrarTiendaProductos" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
        <!--begin:: Filter product-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<a id="export_excel_tienda_existencias" @click="descargaExcelTiendaExistencias()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
						<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
					</a>
					<!--end::Dropdown-->
				<!--end::Actions-->
				</div>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
                <!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-store-alt"></i>
													</span>
													<span class="nav-text font-size-lg">Datos de la tienda</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-ventas&menu=supersoya-tienda-ventas&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-clipboard"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-grafico&menu=supersoya-tienda-grafico&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-chart-pie"></i>
													</span>
													<span class="nav-text font-size-lg">Graficos</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-ticket-promedio-vend&menu=supersoya-ticket-promedio-vend&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas por vendedor</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-ventas-detalladas&menu=supersoya-ventas-detalladas&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas detalladas</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-existencias&menu=supersoya-tienda-existencias&tclave='+tclave" class="nav-link active">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-boxes"></i>
													</span>
													<span class="nav-text font-size-lg">Existencias</span>
												</a>
											</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<form class="form" id="kt_form">
					<div class="tab-content" id="both_tables_excel_tienda_existencias">
					<!--begin::Tab-->
						<div class="tab-pane show active px-7">
						<!--begin::Row-->
							<div class="card-body">
							<!--<span class="text-muted font-weight-bold mr-4">Filtros</span>-->
							<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-existencias" width="100%">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>Mínimas</th>
											<th>Máximas</th>
											<th>Existencias</th>
											<th>Costo</th>
											<th>Venta</th>
											<th>Estatus</th>
										</tr>
									</thead>
								</table>
							<!--end: Datatable-->	
							</div>
						<!--end::Card body-->
						</div>
					</div>
				</form>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>
<?= $_REQUEST['iclave'] ? '<script>var id = '.$_REQUEST['iclave'].';</script>' : '<script>var id = null; </script>'?>