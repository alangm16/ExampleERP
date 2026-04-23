<?php
$reponse=file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
$ubicaciones=json_decode($reponse)->data;
?>

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Details-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<!--begin::Title-->
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Nueva devolución
			</h5>
			<!--begin::Separator-->
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<!--end::Separator-->
			<!--end::Title-->
		</div>
		<!--end::Details-->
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
						$params=http_build_query(array_merge($_GET,array('new_sucursal'=>$value->ID)));
						echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
					}
					?>
				</div>
			</div>
			&nbsp;
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<br>
<br>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: -25px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Page Layout-->
			<div class="d-flex flex-row">
				<!--begin::Aside-->
				<div class="flex-column offcanvas-mobile w-300px w-xl-325px align-self-start" id="kt_profile_aside">
					<!--begin::Forms Widget 13-->
					<div class="card card-custom gutter-b">
						<div class="card-header border-0 pt-5 d-flex">
							<h6 class="card-title align-items-start flex-column mb-3">
								<span class="card-label font-size-h6 font-weight-bolder text-dark">Venta #<?php echo $_REQUEST["id"];?></span>
								<span class="text-muted mt-1 font-weight-bolder font-size-sm">{{	}}</span>
							</h6>
						</div>
						<!--begin::Body-->
						<div class="card-body pt-4 scroll-pull">
							<div class="d-flex align-items-center mb-8" v-for="c in carrito">
								<!--begin::Symbol-->
								<div class="symbol mr-5 pt-1">
									<div class="symbol-label min-w-65px min-h-100px" :style="[c.IMAGEN ? { backgroundImage: 'url(' + image + '/' + c.IMAGEN + ')' } : { backgroundImage: 'url(assets/media/clever/no-image.png)'}]"></div>
								</div>
								<!--end::Symbol-->
								<!--begin::Info-->
								<div class="d-flex flex-column">
									<!--begin::Title-->
									<a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
										{{c.NOMBRE}}
									</a>
									<span class="text-muted">{{c.CATEGORIA}} ( {{c.SKU}} )
										&nbsp;&nbsp;&nbsp;
										<button v-on:click="producto_devolucion(c.ID_PRODUCTO, c.NOMBRE, c.PRECIO, c.NOMBRE_CANAL_VENTA, c.CANTIDAD)" class="btn btn-xs btn-light-primary btn-icon">
											<i class="fas fa-exchange-alt"></i>
										</button>
									</span>
									<span class="text-muted">
										Cantidad: {{c.CANTIDAD}}
									</span>
									<!--end::Title-->
								</div>
								<!--end::Info-->
							</div>
						</div>
					</div>
					<!--end::Forms Widget 13-->
				</div>
				<!--end::Aside-->
				<!--begin::Layout-->
				<div class="flex-row-fluid mt-12 mt-lg-0 ml-lg-8" style="padding-right: 20px;">
					<!--begin::Card-->
					<div class="card card-custom card-stretch gutter-b">
						<div class="card card-custom">
							<div class="card-body">
								<div class="tab-content">
									<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
										<!--begin::Row-->
										<div class="row">
											<div class="col-xl-2"></div>
											<div class="col-xl-7 my-2">
												<!--begin::Row-->
												<div class="row">
													<label class="col-3"></label>
													<div class="col-9">
													</div>
												</div>
												<!--end::Row-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Producto</label>
													<div class="col-9">
														<input v-model="producto" disabled class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Devolución</label>
													<div class="col-9">
														<select v-model="devolucion" v-on:click="tipo_devolucion()" class="form-control form-control-lg">
															<option>Garantía</option>
															<option>Cambio</option>
														</select>
													</div>
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Motivo</label>
													<div class="col-9">
														<textarea v-model="motivo" class="form-control" id="textarea_descripcion" rows="3"></textarea>
													</div>
												</div>
												<!--end::Group-->
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Cantidad</label>
													<div class="col-9">
														<input v-model="cantidad_agregar" v-on:blur="ajustar_precios()" class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<!--end::Group-->
												<div v-show="!devolucionGarantia">
												<!--begin::Group-->
												<div  class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Precio del primer producto</label>
													<div class="col-9">
														<input v-model="pago_anterior" disabled class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div  class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Producto a cambiar</label>
													<div class="col-9">
														
														<select v-model="producto_nuevo"  class="form-control datatable-input" id="select_producto" style="width: 100%">
															<option v-for="p in productos" v-if="p.CANTIDAD > 0" :value="p.ID">
															{{p.NOMBRE}}
														</option>
														</select>
													</div>
													
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div  class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Precio del producto a cambio</label>
													<div class="col-9">
														<input v-model="pago_nuevo" disabled  class="form-control form-control-lg form-control-solid" type="text">
													</div>
												</div>
												<!--end::Group-->
												<!--begin::Group-->
												<div class="form-group text-center">
													<span  class="badge rounded-pill bg-light-primary text-dark font-weight-bold" >{{mensaje}}</span>
												</div>
												<!--end::Group-->
												</div>
												<button type="button" v-on:click="agregar_devolucion()" class="btn btn-block btn-primary text-weight-bold">Confirmar devolución</button>
											</div>
										</div>
										<!--end::Row-->
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Layout-->
				
			</div>
			<!--end::Page Layout-->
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
<script src="assets/js/vue-pagination-2.min.js"></script>

<?= $_REQUEST['id'] ? '<script>var id_venta = '.$_REQUEST['id'].'</script>' : '<script>var id_venta = null </script>'?>;
<?= '<script>var id_instancia = '.$_SESSION["usuario"]->ID_INSTANCIA.'</script>'?>;