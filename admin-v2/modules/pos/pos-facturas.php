<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
	$currentDay = date("d/m/Y");
    $fiveDaysBefore = date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
?>
<style>
	@media screen and (max-width: 1366px) {
		.btn-secondary{
			margin-left: 10px;
    		position: absolute;
			width: 111px;

		}
	}
</style>

<style>
	@media screen and (max-width: 1370px) {
		.btn-primary{
			margin-right:5px;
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
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mis facturas</h5>
		</div>
		<!--end::Info-->
		<div class="d-flex align-items-center">
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
				<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-download"></i>
				</button>
				<div class="dropdown-menu dropdown-menu-sm">
					<ul class="navi">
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
		</div>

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

					<div class="row mb-8 align-middle">
						<div class="col-lg-4 mb-lg-0 mb-6">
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
						<div class="col-lg-3 mb-lg-0 mb-3">
							<label>Status:</label>
							<select class="form-control datatable-input" v-model="filtros.status">
								<option value="" disabled>Seleccione un status</option>
								<option value="Pendiente de facturar">Pendiente de facturar</option>
								<option value="Factura emitida">Factura emitida</option>
								<option value="Factura cancelada">Factura cancelada</option>
							</select>
						</div>
						<div class="col-lg-3 mb-lg-0 mb-3">
							<label>Categorías:</label>
							<select  v-on:change="obtener_categorias" class="form-control" v-model="opcategoria" id="op_categoria">
								<!-- <option value=" ">Todos</option> -->
								<option v-for="categoria in categorias" :value="categoria.CATEGORIA">
									{{categoria.CATEGORIA}}
								</option>
							</select>
						</div>
						<div class="col-lg-4 mb-lg-0 mt-3">
							<button class="btn btn-primary btn-primary--icon" @click="filtrar">
								<span>
									<i class="la la-search"></i>
									<span>Buscar</span>
								</span>
							</button>
							<button style="width: 135px !important;" class="btn btn-secondary btn-secondary--icon" @click="resetear_filtrado">
								<span>
									<i class="la la-close"></i>
									<span>Quitar filtros</span>
								</span>
							</button>
						</div>
					</div>

					<!--begin: Datatable-->
					<table class="table table-separate table-head-custom table-checkable display nowrap" id="datatable-facturas" width="100%" >
						<thead>
							<tr>
								<th>ID</th>
								<th>Total</th>
								<th>RFC</th>
								<th>Nombre</th>
								<th>Status</th>
								<th>Editar</th>
								<th>Tipo de factura</th>
								<th>Forma de pago</th>
								<th>Fecha de venta</th>
								<th>Producto</th>
							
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

	<div class="modal" tabindex="-1" role="dialog" id="modal_factura">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Actualiza el status de la factura</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Status</label>
					<select class="form-control" v-model="factura_selected.STATUS">
						<option disabled selected>Selecciona un status</option>
						<option value="Pendiente de facturar">Pendiente de facturar</option>
						<option value="Factura emitida">Factura emitida</option>
						<option value="Factura cancelada">Factura cancelada</option>
					</select>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" @click="update_factura()">Guardar cambios</button>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
			</div>
			</div>
		</div>
	</div>
</div>