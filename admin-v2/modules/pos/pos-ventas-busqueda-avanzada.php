<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
	$currentDay = date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
    $fiveDaysBefore = date("d/m/Y");
?>
<!--begin::Page Vendors Styles(used by this page)-->
<style>
	.dataTables_length{
		display: none;
	}
	@media screen and (max-width: 1300px) {
		.font-weight-bold{
			font-size: 10px;
		}

		
	}
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mis ventas</h5>
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
			<div class="d-flex align-items-center" id="kt_subheader_search">
				<span class="text-dark-50 font-weight-bold" id="kt_subheader">Ventas por proveedores y editoriales</span>
			</div>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<div class="dropdown">
				<button class="btn btn-light-primary dropdown-toggle" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
				</button>
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
				<?php
					foreach ($ubicaciones as $key => $value) {
						$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
						echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
					} 
				?>
				</div>
			</div>
			&nbsp;	
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
				<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-download"></i>
				</button>
				<div class="dropdown-menu dropdown-menu-sm">
					<ul class="navi">
						<li class="navi-item">
							<a href="#" id="export_pdf" class="navi-link">
								<span class="navi-icon">
									<i class="far fa-file-pdf"></i>
								</span>
								<span class="navi-text">PDF</span>
							</a>
						</li>
						<li class="navi-item">
							<a href="#" id="export_excel" class="navi-link">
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
			<a href="./?view=pos-nueva-venta&amp;menu=pos-nueva-venta" class="btn btn-primary font-weight-bold" data-toggle="tooltip" data-placement="top" data-original-title="Nueva venta">
				<i class="far fa-plus-square"></i>Nueva venta
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-15 px-md-18">
						<!--begin: Search Form-->
						<form class="">
							<div class="row mb-8 align-middle">
								<div class="col-xl-4  col-6 mb-lg-0 mb-6">
									<label>Rango de Fechas:</label>
									<div class="input-daterange input-group" id="rango_fechas">
										<input type="text" class="form-control datatable-input" name="fecha_inicial" placeholder="Desde" data-col-index="5" autocomplete="off" value="<?= $currentDay ?>" />
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-ellipsis-h"></i>
											</span>
										</div>
										<input type="text" class="form-control datatable-input" name="fecha_final" placeholder="Hasta" data-col-index="5" autocomplete="off" value="<?= $fiveDaysBefore ?>"/>
									</div>
								</div>
								<div class="col-xl-4 col-5  mb-lg-0 mb-6">
									<label>Proveedores: </label>
										<select id="op_proveedor" v-on:blur="" class="form-control datatable-input" v-model="op_proveedor">
											<option v-for="pro in proveedores" v-bind:value="pro.NOMBRE" v-bind:acrom="pro.ACRONIMO">{{pro.NOMBRE}}</option>
										</select>				
								</div>
								<div class="col-xl-4 col-5 mb-lg-0 mb-6">
									<label>Editorial: </label>
										<select id="op_editorial" v-on:blur="" class="form-control datatable-input"  v-model="op_editorial">
											<option v-for="edi in editoriales" v-bind:value="edi.NOMBRE" v-bind:acrom="edi.ACRONIMO">{{edi.NOMBRE}}</option>
										</select>				
								</div>
								<div class="col-xl-4 col-5 align-self-end mt-5">
									<button class="btn btn-primary btn-primary--icon" @click="hacer_busqueda_filtros">
										<span>
											<i class="la la-search"></i>
											<span>Buscar</span>
										</span>
									</button>&#160;&#160;
									<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
										<span>
											<i class="la la-close"></i>
											<span>Quitar filtros</span>
										</span>
									</button>
								</div>
							</div>
						</form>
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-ventas">
							<thead>
								<tr>
									<th>ID de Venta</th>
									<th>Tipo de Pago</th>
									<th>Nombre</th>
									<th>SKU</th>
									<th>Precio</th>
									<th>Cantidad</th>
									<th>Fecha</th>
									<th>Usuario</th>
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