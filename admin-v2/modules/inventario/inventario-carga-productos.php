<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
    $cargaProductosCanalVenta = in_array('cargaProdCanalesVent', array_column($CONFIGS, 'KEY'));
?>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Carga de productos desde excel
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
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
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" v-on:click="subir_archivo_excel(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#producto_datos_generales">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Selected-file.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<polygon points="0 0 24 0 24 24 0 24"/>
													<path d="M4.85714286,1 L11.7364114,1 C12.0910962,1 12.4343066,1.12568431 12.7051108,1.35473959 L17.4686994,5.3839416 C17.8056532,5.66894833 18,6.08787823 18,6.52920201 L18,19.0833333 C18,20.8738751 17.9795521,21 16.1428571,21 L4.85714286,21 C3.02044787,21 3,20.8738751 3,19.0833333 L3,2.91666667 C3,1.12612489 3.02044787,1 4.85714286,1 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
													<path d="M6.85714286,3 L14.7364114,3 C15.0910962,3 15.4343066,3.12568431 15.7051108,3.35473959 L20.4686994,7.3839416 C20.8056532,7.66894833 21,8.08787823 21,8.52920201 L21,21.0833333 C21,22.8738751 20.9795521,23 19.1428571,23 L6.85714286,23 C5.02044787,23 5,22.8738751 5,21.0833333 L5,4.91666667 C5,3.12612489 5.02044787,3 6.85714286,3 Z M8,12 C7.44771525,12 7,12.4477153 7,13 C7,13.5522847 7.44771525,14 8,14 L15,14 C15.5522847,14 16,13.5522847 16,13 C16,12.4477153 15.5522847,12 15,12 L8,12 Z M8,16 C7.44771525,16 7,16.4477153 7,17 C7,17.5522847 7.44771525,18 8,18 L11,18 C11.5522847,18 12,17.5522847 12,17 C12,16.4477153 11.5522847,16 11,16 L8,16 Z" fill="#000000" fill-rule="nonzero"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Archivo y opciones</span>
								</a>
							</li>
							<!--end::Item-->
							<?php if($cargaProductosCanalVenta): ?>
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=inventario-carga-productos-canal-ventas&menu=inventario-carga-productos">
                                    <span class="nav-icon">
                                        <i class="fas fa-dollar-sign"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Carga precios por canal de venta</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<?php endif; ?>
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<!-- verifica si la instancia es el desastre para mostrar los modales de editorial y proveedor -->
										<script type="text/javascript">
											this.id_instancia = <?php echo $_SESSION['usuario']->ID_INSTANCIA?>;
										</script>

										<?php if($_SESSION['usuario']->ID_INSTANCIA == 15): ?>
										<div v-cloak>
											<div class="col-xl-11 d-flex mb-5 justify-content-center">
												<select id="op_proveedor" v-on:blur="" class="form-control datatable-input col-xl-4" v-model="op_proveedor">
													<option v-for="pro in proveedores" v-bind:value="pro.NOMBRE" v-bind:acrom="pro.ACRONIMO">{{pro.NOMBRE}}</option>
												</select>

												<select id="op_editorial" v-on:blur="" class="form-control datatable-input col-xl-4"  v-model="op_editorial">
													<option v-for="edi in editoriales" v-bind:value="edi.NOMBRE" v-bind:acrom="edi.ACRONIMO">{{edi.NOMBRE}}</option>
												</select>
											</div>
										</div>
										<?php endif; ?>

							<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Customer Info:</h6>
											</div>
										</div>
										end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<div id="dropzone_productos_excel" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
													<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">
															Tu Archivo Excel
														</h3> 
														<span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
													</div>
												</div>
											</div>
											<div class="col-12 text-center py-5">
												<a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group">
											<label>Selecciona el método para manejar Existencias</label> 
											<div class="radio-list ml-3">
												<div class="d-flex">
													<label class="radio">
														<input type="radio" v-model="metodo_existencias" value="remplazo">
														<span></span>
														Remplazo de Existencias
													</label>
													<i class="far fa-question-circle ml-3" data-toggle="tooltip" data-placement="top" title="Sobreescribe las existencias del producto a actualizar por las que reciba en el excel"></i>
												</div>
												<div class="d-flex">
													<label class="radio">
														<input type="radio" v-model="metodo_existencias" value="suma">
														<span></span>
														Suma de Existencias
													</label>
													<i class="far fa-question-circle ml-3" data-toggle="tooltip" data-placement="top" title="Sustituye las existencias del producto a actualizar por las que reciba en el excel mas las que ya tenian registradas previamente"></i>
												</div>
											</div>
										</div>
										<!--begin::Group-->
										<div class="form-group">
											<div class="checkbox-inline">
												<label class="checkbox">
													<input type="checkbox" v-model="opcion_actualizar_existencias"/>
													<span></span>
													¿Solo actualizar existencias?
												</label>
												<i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="Si marcas esta opción solo las existencias de tus productos serán actualizadas, el resto de sus campos (nombre, descripción, etc) permanecerán igual."></i>
											</div>
											<span class="form-text text-muted">
												Esta opción aplica a los productos que se han de actualizar.
											</span>
										</div>
										<!--end::Group-->
										<div class="form-group">
											<textarea disabled="disabled" id="textarea_errores_carga_prod" class="form-control" rows="5" style="overflow-y: scroll; overflow-x: hidden; overflow-wrap: break-word; resize: none;">
											</textarea>
										</div>
									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>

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