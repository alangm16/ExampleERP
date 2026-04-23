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
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div id="kt_subheader" class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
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
				<div id="kt_subheader_search" class="d-flex align-items-center ml-1">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">({{iclave}}) {{IDESC}}</span>
				</div>&nbsp;&nbsp;&nbsp;
				<!--end::Title-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center pl-0">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
				</a><!--
				<a @click="show_modal_nuevo_precio('insertar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo precio">
					<i class="far fa-plus-square"></i>
				</a>-->
				<!--end::Actions-->
				<div class="d-flex align-items-center align-items-center" >
							<button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light mb-0 " data-toggle="modal" data-target="#modal-nuevo-precio2">
							<i class="fas text-dark-50 fa-edit"></i>Editar precio tiendas</button>
			
				</div>
			</div>
			<!--end::Toolbar-->
		
			
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid"> 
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
							<!--end::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-truck"></i>
									</span>
									<span class="nav-text font-size-lg">Ventas</span>
								</a>
							</li>
							<!--end::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-kardex&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Kardex</span>
								</a>
							</li>
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link " href="./?view=supersoya-controles&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-keyboard"></i>
									</span>
									<span class="nav-text font-size-lg">Controles</span>
								</a>
							</li>
                            <li class="nav-item mr-3">
								<a class="nav-link active" >
									<span class="nav-icon">
										<i class="fas fa-money-check-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Precio</span>
								</a>
							</li>
							<!--end::Item-->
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
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<form class="form " id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body mt-0">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-precios">
									<thead>
										<tr>
											<th>TIENDA</th>
											<th>Precio normal</th>
											<th>Mayoreo</th>
											<th>Costo</th>
											<th>Margen</th>
											<th>Ajustes</th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>	
							<div class="card-body" style="display:none" >
							<table class="table table-separate table-hover table-head-custom table-checkable"  id="datatable-precios-excel">
									<thead >
									<tr>
											<th>TIENDA</th>
											<th>Precio normal</th>
											<th>Mayoreo</th>
											<th>Costo</th>
											<th>Margen</th>											
										</tr>
									</thead>
								</table>
							</div>	
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-precio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-precio-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-precio-label">Agregar / Editar producto</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                     <!-- activo -->
					<div class="form-group row">
						<label class="col-3 col-form-label">Tienda: </label>
						<div class="col-9">
							<div class="input-group">
								<input  v-model="precio_a_editar.TNOMBRE" class="form-control" type="text" disabled>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Costo: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-on:blur="obtener_margen()" v-model="precio_a_editar.ATCOSTO" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Precio de venta: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-on:blur="obtener_margen()" v-model="precio_a_editar.ATVENTAREG" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Margen: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="margen" class="form-control" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_precio()">
						Guardar para esta tienda
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-nuevo-precio2" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-precio-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-precio-label">Editar costo para todos los productos</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                     <!-- activo -->
					
					<div class="form-group row">
						<label class="col-3 col-form-label">Costo: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-on:blur="obtener_margen()" v-model="precio_a_editar.ATCOSTO" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Precio de venta: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-on:blur="obtener_margen()" v-model="precio_a_editar.ATVENTAREG" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Margen: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="margen" class="form-control" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_precio_todos()">
						Guardar para todas las tiendas
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['iclave'] ? '<script>var id = '.$_REQUEST['iclave'].'</script>' : '<script>var id = null </script>'?>