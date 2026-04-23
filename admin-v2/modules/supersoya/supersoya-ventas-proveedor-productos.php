<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style type="text/css">
	tr, th{
		cursor: auto !important;
	}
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

<script type="text/javascript">
	<?php
		echo "var global_id_proveedor = '" . $_REQUEST['id_proveedor']. "';";
		echo "var global_fecha_ini = '" . $_REQUEST['fecha_ini']. "';";
		echo "var global_fecha_fin = '" . $_REQUEST['fecha_fin']. "';";
	?>
</script>

<div class="subheader py-2 py-lg-4 subheader-solid vue-content" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Page Title-->
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos de proveedor: <span class="text-muted" data-toggle="tooltip" data-placement="bottom" :data-original-title="proveedor">{{proveedor.length > 15 ? proveedor.slice(0,15) + '...' : proveedor}}</span></h5>
			<!--end::Page Title-->
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
            <!--end::Title-->
            <div class="d-flex align-items-center mr-2" v-for="vista in vistas">
                <a :href='"./?view="+vista.VISTA_SCRIPT+"&view="+vista.VISTA_SCRIPT' class="btn btn-primary btn-sm">{{vista.VISTA_NOMBRE}}</a>
            </div>
			<!--begin::subheader separation-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
			<!--end::subheader separation-->
			<span class="text-muted font-weight-bold mr-4">Filtros</span>
			<!--begin::Search-->
			<div class="input-group input-group-sm input-group-solid max-w-175px">				
				<div class="input-group-append">
					<span class="input-group-text">
						<span class="svg-icon svg-icon-md">
							<!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="0" y="0" width="24" height="24"></rect>
									<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
									<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
								</g>
							</svg>
							<!--end::Svg Icon-->
						</span>
					</span>
				</div>
				<input type="text" class="form-control pl-4" placeholder="Buscar...">
			</div>
			<!--end::Search-->
			<!--begin::Data range-->
			<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
				<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
				<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
			</a>
			<!--end::Data range-->
			<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="actualiza_tabla">
			    <i class="icon text-dark-50 flaticon-refresh"></i> Filtrar
			</a>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Buttons-->
			<a href="#" class="btn btn-light btn-hover-primary btn-sm btn-icon mr-2">
				<i class="flaticon-download-1 text-muted"></i>
			</a>
			<!--end::Buttons-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid vue-content"  style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid" v-cloak>
		<!--begin::Container-->
		<div class="container-fluid"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="flex-wrap border-0 pt-0 pb-0">
					<div class="card-body p-7">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-proveedores" style="margin: 0rem 0 !important; display:none;">
							<thead>
								<tr>
									<th>Clave</th>
									<th>Nombre</th>
									<th>Unidad</th>
									<th>Ventas</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>			
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>
