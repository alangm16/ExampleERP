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
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 v-if="vistaNuevoProveedor" id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<h5 v-else id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombreProv}}</span>
				</div>
				<!--end::Search Form-->
				<!--begin::Search-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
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
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12">
					<div class="tab-content">
						<!--begin::Card Datos del proveedor-->
						<div class="tab-pane fade show active" id="datos_del_proveedor" role="tabpanel" aria-labelledby="datos_del_proveedor">
							<div class="card card-custom" id="card_proveedor">
								<div class="card-header card-header-tabs-line nav-tabs-line-3x">
									<!--begin::Toolbar-->
									<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Datos Generales</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-historial-ventas&menu=supersoya-proveedor-historial-ventas&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard"></i>
												</span>
												<span class="nav-text font-size-lg">Historial de ventas</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proovedor-historial-compras&menu=supersoya-proovedor-historial-compras&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Historial Compras</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link active" :href="'./?view=supersoya-proveedor-productos&menu=supersoya-proveedor-productos&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-boxes"></i>
												</span>
												<span class="nav-text font-size-lg">Todos los productos</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-grafica&menu=supersoya-proveedor-grafica&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas la-chart-pie"></i>
												</span>
												<span class="nav-text font-size-lg">Graficos</span>
											</a>
										</li>
									</ul>
									<!--end::Toolbar-->
								</div>
								<!--begin::Body-->
								<div class="card-body">
                                    <!--begin: Datatable-->
                                    <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos">
                                        <thead>
                                            <tr>
                                                <th class="dt-center">Clave</th>
                                                <th class="dt-center">Nombre</th>
                                                <th class="dt-center">Código de barras</th>
                                                <th class="dt-center">Unidad</th>
                                                <th class="dt-center">Costo</th>
                                                <th class="dt-center">Venta</th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <!--end: Datatable-->
								</div>
								<!--end::Body-->
							</div>
						</div>
						<!--end::Card Datos del proveedor-->
					</div><!--Tab content-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
</div>

<?= $_REQUEST['id_proveedor'] ? '<script>var id_proveedor = '.$_REQUEST['id_proveedor'].'</script>' : '<script>var id_proveedor = null </script>'?>