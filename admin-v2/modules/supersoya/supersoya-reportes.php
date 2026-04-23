<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content">
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<!--<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a> -->
			<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
			<i class="far fa-question-circle mr-2" data-toggle="tooltip" data-placement="top" title="Todos los productos cuya existencia excede el máximo definido para la tienda"></i>
			<!--end::Title-->
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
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
            <!--end::Title-->
            <div class="max-w-200px mt-0 mb-2 mr-4 ml-1">
				<select v-model="select_tienda" class="form-control select2" id="select_tiendas">
					<option v-for="tienda in tiendas" :value="tienda.TCLAVE">
						{{tienda.TNOMBRE}}
					</option>
				</select>
			</div>
			<div class="max-w-200px mt-0 mb-2 mr-4">
				<select v-model="select_producto" class="form-control select2" id="select_productos">
					<option v-for="producto in productos" :value="producto.ICLAVE">
						{{producto.ICLAVE}} {{producto.IDESC}}
					</option>
				</select>
			</div>
			<div class="max-w-200px mt-0 mb-2">
				<select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
					<option v-for="proveedor in proveedores" :value="proveedor.PCLAVE">
						{{proveedor.PCLAVE}} {{proveedor.PNOMBRE}}
					</option>
				</select>
			</div>
			<a @click="obtenerReporteFiltro" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
				<i class="icon text-dark-50 flaticon-search"></i> Filtrar
			</a>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline ml-2">
				<a id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
				</a>
				<!--end::Dropdown-->
			<!--end::Actions-->
			</div>
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card body-->
				<div class="card-body" v-show="productos.length > 0 && flagBusqueda">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-reporte" width="100%">
						<thead>
							<tr>
								<!-- <th>Clave Tda</th> -->
								<th class="text-center">Nombre Tienda</th>
								<th class="text-center">Proveedor</th>
								<th class="text-center">Clave Art</th>
								<th class="text-center">Descripción Artículo</th>
								<th class="text-center">Existencias</th>
								<th class="text-center">Exist Mínimas</th>
								<th class="text-center">Exist Máximas</th>
								<th class="text-center">Excedente</th>
								<th class="text-center">Porcentaje</th>
								<th class="text-center">Última Compra</th>
								<th class="text-center">Última Venta</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->	
				</div>
				<div v-if="!flagBusqueda" class="alert alert-light" role="alert">
					Por favor, selecciona los filtros para tu búsqueda
				</div>
				<!--end::Card body-->
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>
</div>