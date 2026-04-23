<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
?>
<?= $_REQUEST['id_orden'] ? '<script>var id_orden = '.$_REQUEST['id_orden'].'</script>' : '<script>var id_orden = null </script>'?>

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
                    Carga de productos por orden de compra
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span> 
                    {{orden.NOMBRE}}
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light-primary dropdown-toggle mr-2" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
				<div class="dropdown dropdown-inline">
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
                                <a class="nav-link active" data-toggle="tab" href="#productos_canal_venta">
                                    <span class="nav-icon">
                                        <i class="flaticon-bag"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Carga productos por orden de compra</span>
                                </a>
                            </li>
                            <!--end::Item-->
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
							<div class="tab-pane show active px-7" id="productos_canal_venta" role="tabpanel">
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
										<div class="row">
											<div class="col-12">
												<div id="dropzone_productos_excel" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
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
											<div class="checkbox-inline">
												<label class="checkbox">
													<input type="checkbox" v-model="productos_a_inventario"/>
													<span></span>
													¿Agregar estos productos a inventario?
												</label>
												<i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="Si marcas esta opción los productos que se insertaran o actualizaran se haran directamente al inventario."></i>
											</div>
                                            <p v-if="orden.NOMBRE" class="mt-3">
                                                <span>
													Los productos se registraran a la orden: <strong> {{orden.NOMBRE}} </strong>
												</span>
												<a v-if="orden.NOMBRE" :href="'./?view=compras-orden&menu=compras-orden&id_orden=' + orden.ID" target="_blank" class="btn btn-light-primary btn-sm ml-2"
													data-toggle="tooltip" data-placement="top" title="Ver productos en compra">
													ver productos en compra
												</a>
                                            </p>
                                            <p v-else class="mt-3">
                                                No se ha alegido una orden
                                            </p>
										</div>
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