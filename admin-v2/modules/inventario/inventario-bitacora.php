<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;

	$currentDay = date("d/m/Y");
?>
<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 2; </script>'?>

<?= $_REQUEST['new_sucursal'] ? '<script>var id_ubicacion = ' . $_REQUEST['new_sucursal'] . '</script>' : '<script>var id_ubicacion = null </script>' ?>

<?= $_REQUEST['id_pro'] ? '<script>var id_producto = ' . $_REQUEST['id_pro'] . '</script>' : '<script>var id_producto = null </script>' ?>
<!--begin::Page Vendors Styles(used by this page)-->
<style>
		@media screen and (max-width: 1124px) {
		
		#op_ordenar{
			width: 100px !important;
		}
	}
	.dtr-control
	{
		margin-left: 10px;
	}
	/*.dataTables_wrapper table.dataTable.dtr-inline.collapsed > tbody > tr[role="row"] > td:first-child:before{
		margin-left: 30px;
	}*/
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Bitácora de existencias
			</h5>
			<!--end::Title-->
		</div>
		<!--end::Details-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<div class="dropdown">
				<button class="btn btn-light-primary btn-sm dropdown-toggle mr-2" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar bitácora">
				<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					Exportar a...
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
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" >
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-15 px-md-18">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-bitacora">

						<form class="">
						<div class="row mb-8 align-middle">
							<div class="col-xl-4 col-lg-6 mb-lg-0 mb-6">
								<label>Rango de fechas:</label>
								<div class="input-daterange input-group" id="rango_fechas">
									<input type="text" class="form-control datatable-input" name="fecha_inicial" placeholder="Desde" autocomplete="off" value="<?= $currentDay ?>" />
									<div class="input-group-append">
										<span class="input-group-text">
											<i class="la la-ellipsis-h"></i>
										</span>
									</div>
									<input type="text" class="form-control datatable-input" name="fecha_final" placeholder="Hasta" autocomplete="off" value="<?= $currentDay ?>"/>
								</div>
							</div>
							<div class="col-xl-4 col-lg-3 mb-lg-0 mb-3">
								<label>Tipo de movimiento:</label>
								<select class="form-control datatable-input" v-model="op_proveedor" id="op_proveedor">
									<option value=" ">Todos</option>
									<option v-for="pro in movimientos_bitacora" :value="{selected: pro.CONCEPTO}" v-bind:value="pro.CONCEPTO" v-bind:key="pro.CONCEPTO">{{pro.CONCEPTO}}</option>
								</select>
							</div>
							<div class="col-xl-4 col-lg-5 align-self-end  btn-filtos">
								<button class="btn btn-primary btn-primary--icon" @click="obtener_bitacora_filtros">
									<span>
										<i class="la la-search"></i>
										<span>Buscar</span>
									</span>
								</button>
								<button class="btn btn-secondary btn-secondary--icon" @click="recargar">
									<span>
										<i class="la la-close"></i>
										<span>Quitar filtros</span>
									</span>
								</button>
							</div>
						</div>
					</form>	
							<thead>
								<tr>
									<th>Tipo de movimiento</th>									
									<th>Producto</th>
									<th>Existencia</th>
									<th>Cantidad Existencias movidas</th>
									<th>Fecha de movimiento</th>
									<th>Usuario</th>
									<th>File</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->							
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->

		<!-- Modal elegir sucursal -->
	<div class="modal fade" id="modal-permisos-a-ubicacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-permisos-a-ubicacion-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-permisos-a-ubicacion-label">Elige sucursal
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row mb-5">
						<div class="col-12 row d-flex align-items-center mb-3">
							<?php
								foreach ($ubicaciones as $key => $value) {
									$params = http_build_query(array_merge($_GET, array('new_sucursal'=>$value->ID)));
									echo '<a class="btn btn-block btn-primary text-weight-bold" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
								} 
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</div>

