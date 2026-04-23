<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;

	$currentDay = date("d/m/Y");
    $fiveDaysBefore =  date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
?>

<?= $_SESSION['usuario']->ID_INSTANCIA ? '<script>var id_instancia = ' . $_SESSION['usuario']->ID_INSTANCIA . '</script>' : '<script>var id_instancia = null </script>' ?>

<style>
	.dataTables_length{
		display: none;
	}
	@media screen and (max-width: 1400px) {
		.btn-filtos{
			margin-top:20px;
		}	
	}
</style>
<!--begin::Page Vendors Styles(used by this page)-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Mis ventas</h5>
				<div class="d-flex align-items-center" id="vue-search">
					<div class="ml-5">
						<div class="input-group input-group-sm input-group-solid" style="max-width: 175px">
							<input type="text" class="form-control" id="kt_subheader_search_form" placeholder="Buscar..." @keyup="filtrarVentas()" v-model="search">
							<div class="input-group-append">
								<span class="input-group-text">
									<span class="svg-icon">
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
									<!--<i class="flaticon2-search-1 icon-sm"></i>-->
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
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
				<a href="./?view=pos-nueva-venta&amp;menu=pos-nueva-venta" class="btn btn-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo venta">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="d-flex flex-column-fluid">
		<div id="clevercoud-loanding">
			<img src="assets/images/clevercloud-loader.gif">
		</div>
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">				
				<div class="card-body pt-md-15 px-md-18">
					<!--begin: Search Form-->
					<form class="">
						<div class="d-flex flex-wrap">
							<div style="width: 25vw;" class="mr-5">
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
							<div class="mr-5">
								<label>Tipo de pago:</label>
								<select class="form-control datatable-input" v-model="op_tipo_pago">
									<option :value = "{selected: ''}">Todos</option>
									<option :value = "{selected: 'efectivo'}">Efectivo</option>
									<option :value = "{selected: 'tarjeta'}">Tarjeta</option>
									<option :value = "{selected: 'transferencia'}">Transferencia</option>
									<option :value = "{selected: 'servicio de entrega'}">Servicio de Entregas</option>
									<option :value = "{selected: 'dividido'}">Dividido</option>
									<option :value = "{selected: 'clip'}">Clip</option>
								</select>
							</div>
							<div style="width: 12vw;" class="mr-5">
								<label>Usuario:</label>
								<select class="form-control custom-select" id="select_usuarios" v-model="vendedor" style="width:90%">
									<option value="" >Todos</option>
									<option v-for="usu in usuario" :value=usu.ID >{{usu.NOMBRE}}</option>
								</select>
							</div>
							<div style="width: 12vw;">
								<label>Categoría:</label>
								<select  v-on:change="obtener_categorias" class="form-control" v-model="op_categoria" id="op_categoria">
									<option value=" ">Todos</option>
									<option v-for="categoria in categorias" :value="categoria.CATEGORIA">
										{{categoria.CATEGORIA}}
									</option>
								</select>
							</div>
							<div style="width: 20vw !important;" class="mt-3">
								<span>
									<button class="btn btn-primary btn-primary--icon" @click="obtener_ventas_filtros">
										<span>
											<i class="la la-search"></i>
											<span>Buscar</span>
										</span>
									</button>
								</span>
								<span>
									<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
										<span>
											<i class="la la-close"></i>
											<span>Quitar filtros</span>
										</span>
									</button>
								</span>
							</div>
						</div>
					</form>
					<!--begin: Datatable-->
					<table class="table table-separate table-head-custom table-checkable  display nowrap" id="datatable-ventas">
						<thead>
							<tr>
								<th>ID</th>
								<th>Pago</th>
								<th>Total</th>
								<th>Recibido</th>
								<th>Cambio</th>
								<th>Fecha</th>
								<th>Hora</th>
								<th>Productos</th>
								<th>Usuario</th>
								<th>Pago Dividido</th>
								<th>Banco</th>
								<th>Cuenta</th>
								<th>Referencia</th>
								<th>Folio de Baucher</th>
								<th>Número de orden externo</th>
								<th>Acciones</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->
					<!--begin: Datatable Excel-->
					<table class="table table-separate table-head-custom table-checkable" id="datatable-ventas-excel">
						<thead>
							<tr>
								<th>ID</th>
								<th>Pago</th>
								<th>Categoria</th>
								<th>Subcategoria</th>
								<th>Segmento</th>
								<th>Subsegmento</th>
								<th>Total</th>
								<th>Recibido</th>
								<th>Cambio</th>
								<th>Fecha</th>
								<th>Hora</th>
								<th>Cantidad</th>
								<th>SKU</th>
								<th>Productos</th>
								<th>Usuario</th>
								<th>Pago Dividido</th>
								<th>Banco</th>
								<th>Cuenta</th>
								<th>Referencia</th>
								<th>Folio de Baucher</th>
								<th>Número de orden externo</th>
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

	<!--begin::Modal Factura-->
	<div class="modal fade" id="modal-factura" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-pago-tarjeta-label">{{factura.modal_title}}</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<form>
				<div class="modal-body">
					<div class="form-group row">
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">RFC*: </label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="factura.rfc" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Nombre*: </label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="factura.nombre" class="form-control" type="text">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Tipo factura*: </label>
						<div class="col-8">
							<div class="input-group">
							<select class="form-control form-control-sm" v-model="factura.tipo">
								<option value="">Seleciona tipo de Facturación</option>
								<option>G01 Adquisición de mercancías.</option>
								<option>G02 Devoluciones, descuentos o bonificaciones.</option>
								<option>G03 Gastos en general.</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-4 col-form-label">Email*: </label>
						<div class="col-8">
							<div class="input-group">
								<input v-model="factura.email" class="form-control" type="text">
							</div>
						</div>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button v-on:click="facturar()" type="button" class="btn btn-success" id="btn_factura">
						{{factura.btn_factura}}
					</button>
				</div>
				</form>
			</div>
		</div>
	</div>
	<!--end::Modal Factura-->
</div>