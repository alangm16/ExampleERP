<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
	$currentDay = date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
    $fiveDaysBefore = date("d/m/Y");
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
</style>
<!--begin::Page Vendors Styles(used by this page)-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Ventas de productos que no estan en inventario</h5>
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
	<div class="d-flex flex-column-fluid flex-column">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">				
				<div class="card-body pt-md-15 px-md-18">
					<!--begin: Search Form-->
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
									<input type="text" class="form-control datatable-input" name="fecha_final" placeholder="Hasta" autocomplete="off" value="<?= $fiveDaysBefore ?>"/>
								</div>
							</div>
							<div class="col-xl-2 col-lg-3 mb-lg-0 mb-3">
								<label>Tipo de pago:</label>
								<select class="form-control datatable-input" v-model="op_tipo_pago">
									<option :value = "{selected: ''}">Todos</option>
									<option :value = "{selected: 'efectivo'}">Efectivo</option>
									<option :value = "{selected: 'tarjeta'}">Tarjeta</option>
									<option :value = "{selected: 'transferencia'}">Transferencia</option>
									<option :value = "{selected: 'servicio de entrega'}">Servicio de Entregas</option>
									<option :value = "{selected: 'dividido'}">Dividido</option>
								</select>
							</div>
							<div class="col-xl-2 col-lg-3 mb-lg-0 mb-3">
								<label>Usuario:</label>
								<select class="form-control custom-select" id="select_usuarios" v-model="vendedor" style="width:90%">
									<option value="" >Todos</option>
									<option v-for="usu in usuario" :value=usu.ID >{{usu.NOMBRE}}</option>
								</select>
							</div>
							<div class="col-xl-4 col-lg-5 align-self-end  btn-filtos">
								<button class="btn btn-primary btn-primary--icon" @click="obtener_ventas_filtros">
									<span>
										<i class="la la-search"></i>
										<span>Buscar</span>
									</span>
								</button>
								<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
									<span>
										<i class="la la-close"></i>
										<span>Resetear</span>
									</span>
								</button>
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
								<th>Acciones</th>
								<th></th>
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
	<div class="modal fade" id="modal-productos-en-venta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-pago-tarjeta-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-productos-venta-label">Productos sin asociar a inventario</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div v-for="(producto, index) in venta.PRODUCTOS" v-if="!producto.ID_PRODUCTO" class="form-group row rounded mb-5 p-3" style="border: 1px solid rgb(235, 237, 243);">
                        <div class="col-md-3">
                            <label class="">
                                <strong>
                                    Nombre:
                                </strong>
                            </label>
                            <p class=""> {{producto.NOMBRE}} </p>
                        </div>
                        <div class="col-md-2">
                            <label class="">
                                <strong>
                                    Precio:
                                </strong>
                            </label>
                            <p class=""> ${{producto.PRECIO}} </p>
                        </div>
                        <div class="col-md-2">
                            <label class="">
                                <strong>
                                    Cantidad:
                                </strong>
                            </label>
                            <p class=""> {{producto.CANTIDAD_EN_CARRITO}} </p>
                        </div>
                        <div class="col-md-5">
                            <label class="">
                                <strong>
                                    Productos en inventario:
                                </strong>
                            </label>
                            <select v-model="producto.ID_PRODUCTO" class="form-control" style="width: 100%;" :id="'selectProd'+index+venta.ID" :index="index">
                                <option v-for="prod in productos" v-bind:value="prod.ID_PRODUCTO">
                                    {{ prod.NOMBRE }}
                                </option>
                                {{init_select2('selectProd'+index+venta.ID)}}
                            </select>
                            <span class="text-muted d-block">
                                Elije el producto al que asociaras esta venta
                            </span>
                        </div>
                    </div>                    
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button v-on:click="asociar_venta_a_inventario()" type="button" class="btn btn-success">
						Asociar productos a inventario
					</button>
				</div>
			</div>
		</div>
	</div>
	<!--end::Modal Factura-->
</div>