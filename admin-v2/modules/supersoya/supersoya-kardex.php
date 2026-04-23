<?php
	$currentDay = date("d/m/Y");
    $oneYearBefore =  date("d/m/Y", mktime(0, 0, 0, date("m"), date("d"), date("Y")-1));
	$oneMonthBefore =  date("d/m/Y", mktime(0, 0, 0, date("m")-1, date("d"), date("Y")));
?>
<style>
	.dataTables_length{
		display: none;
	}
	@media screen and (max-width: 1400px) {
		.btn-filtos{
			margin-top:20px;
		}	
	}
	/*Ajuste de filtros*/
	@media (max-width: 1722px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 50px;
		}
	}
	@media (min-width: 1723px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 0px;
		}
	}
</style>
<!--begin::Page Vendors Styles(used by this page)-->
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar a Página Anterior">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">({{clave}}) {{nombre}}</span>
				</div>
				<!--end::Search Form-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid max-w-175px mr-1">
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
				<div class="max-w-300px mt-0 mb-2 mr-1">
					<select class="form-control datatable-input" v-model="select_sucursal" id="elegirSucursal">
						<option v-for= "sucursal in sucursales" :value="sucursal.TCLAVE">{{sucursal.TNOMBRE}}</option>
					</select>
				</div>
				<div class="max-w-300px mt-0 mb-2 mr-1">
					<div class="input-daterange input-group" id="rango_fechas">
						<input type="text" class="form-control datatable-input" name="fecha_inicial" placeholder="Desde" autocomplete="off" value="<?= $oneMonthBefore ?>" />
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-ellipsis-h"></i>
							</span>
						</div>
						<input type="text" class="form-control datatable-input" name="fecha_final" placeholder="Hasta" autocomplete="off" value="<?= $currentDay ?>"/>
					</div>
				</div>
				<div class="max-w-200px mt-0 mb-2">
					<select class="form-control selectpicker" v-model="tipoMovimiento">
						<option :value = "{selected: ''}">Todos</option>
						<option :value = "{selected: 'VT'}">Venta</option>
						<option :value = "{selected: 'AI'}">Ajuste Inventario</option>	
						<option :value = "{selected: 'EM'}">Entrega de Mercancía</option>
						<option :value = "{selected: 'AM'}">Ajuste de Inventario Manual</option>
						<option :value = "{selected: 'ET'}">Traspaso de Tienda</option>
						<option :value = "{selected: 'TA'}">Traspaso al Almacén</option>
					</select>
				</div>
				<a href="#" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtener_kardex_filtros" id="botonBuscar">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
				<!--end::Title-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->	
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="icon text-dark-50 flaticon-download-1"></i> Descargar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a id="export_pdf" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-pdf"></i>
									</span>
									<span class="navi-text">PDF</span>
								</a>
							</li>
							<li class="navi-item">
								<a id="export_excel" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-excel"></i>
									</span>
									<span class="navi-text">Excel</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--end::Actions-->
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
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-truck"></i>
									</span>
									<span class="nav-text font-size-lg">Ventas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active">
									<span class="nav-icon">
										<i class="fas fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Kardex</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-controles&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-keyboard"></i>
									</span>
									<span class="nav-text font-size-lg">Controles</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-precio&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-money-check-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Precio</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-existencias-productos&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-boxes"></i>
									</span>
									<span class="nav-text font-size-lg">Existencias</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-grafico&menu=supersoya-ventas_&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas la-chart-pie"></i>
									</span>
									<span class="nav-text font-size-lg">Graficos</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin: Search Form-->
				<form class="form" id="kt_form">
					<div class="tab-content">
					<!--begin::Tab-->
						<div class="tab-pane show active px-7">
						<!--begin::Row-->
							<div class="card-body col-10">
								<!--begin: Datatable-->
								<table class="table table-separate table-head-custom table-checkable" id="datatable-kardex">
									<thead>
										<tr>
											<th class="col-1 p-0">Folio</th>
											<th class="col-1 p-0">Ref</th>
											<th class="col-1 p-0">Fecha</th>
											<th class="col-2 p-0">Tipo de Movimiento</th>
											<th class="col-1 p-0">Cantidad</th>
											<th class="col-1 p-0">Doc</th>
											<th class="col-1 p-0">Costo</th>
											<th class="col-1 p-0">Precio de Venta</th>
											<th class="col-1 p-0">Acumulado</th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>
							<!--end::Card body-->
						</div>
						<!--end::Row-->
					</div>
					<!--end::Tab-->
				</form>
				<!--end: Search Form-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>

<?= $_REQUEST['iclave'] ? '<script>var iclave = '.$_REQUEST['iclave'].'</script>' : '<script>var iclave = null </script>'?>