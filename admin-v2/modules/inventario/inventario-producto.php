<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones = json_decode($reponse)->data;
?>

<?= $_REQUEST['id_producto'] ? '<script>var id_producto = '.$_REQUEST['id_producto'].'</script>' : '<script>var id_producto = null </script>'?>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
				<h5 v-if="vistaNuevoProducto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo producto
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar producto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProducto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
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
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProducto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_producto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_producto(3)" class="navi-link">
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
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_producto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_producto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_producto(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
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
								<a class="nav-link active" id="datosGenerales" data-toggle="tab" href="#producto_datos_generales">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3"/>
													<path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000"/>
													<rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1"/>
													<rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" id="datosEntrada" data-toggle="tab" href="#producto_datos_entradas">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Price2.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<g transform="translate(12.500000, 12.000000) rotate(-315.000000) translate(-12.500000, -12.000000) translate(6.000000, 1.000000)" fill="#000000" opacity="0.3">
														<path d="M0.353553391,7.14644661 L3.35355339,7.14644661 C3.4100716,7.14644661 3.46549471,7.14175791 3.51945496,7.13274826 C3.92739876,8.3050906 5.04222146,9.14644661 6.35355339,9.14644661 C8.01040764,9.14644661 9.35355339,7.80330086 9.35355339,6.14644661 C9.35355339,4.48959236 8.01040764,3.14644661 6.35355339,3.14644661 C5.04222146,3.14644661 3.92739876,3.98780262 3.51945496,5.16014496 C3.46549471,5.15113531 3.4100716,5.14644661 3.35355339,5.14644661 L0.436511831,5.14644661 C0.912589923,2.30873327 3.3805571,0.146446609 6.35355339,0.146446609 C9.66726189,0.146446609 12.3535534,2.83273811 12.3535534,6.14644661 L12.3535534,19.1464466 C12.3535534,20.2510161 11.4581229,21.1464466 10.3535534,21.1464466 L2.35355339,21.1464466 C1.24898389,21.1464466 0.353553391,20.2510161 0.353553391,19.1464466 L0.353553391,7.14644661 Z" transform="translate(6.353553, 10.646447) rotate(-360.000000) translate(-6.353553, -10.646447) "/>
														<rect x="2.35355339" y="13.1464466" width="8" height="2" rx="1"/>
														<rect x="3.35355339" y="17.1464466" width="6" height="2" rx="1"/>
													</g>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Precio y Existencias</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link"  id="datosAdquisicion" data-toggle="tab" href="#producto_datos_adquisicion">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Box3.svg-->
											<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M20.4061385,6.73606154 C20.7672665,6.89656288 21,7.25468437 21,7.64987309 L21,16.4115967 C21,16.7747638 20.8031081,17.1093844 20.4856429,17.2857539 L12.4856429,21.7301984 C12.1836204,21.8979887 11.8163796,21.8979887 11.5143571,21.7301984 L3.51435707,17.2857539 C3.19689188,17.1093844 3,16.7747638 3,16.4115967 L3,7.64987309 C3,7.25468437 3.23273352,6.89656288 3.59386153,6.73606154 L11.5938615,3.18050598 C11.8524269,3.06558805 12.1475731,3.06558805 12.4061385,3.18050598 L20.4061385,6.73606154 Z" fill="#000000" opacity="0.3"/>
													<polygon fill="#000000" points="14.9671522 4.22441676 7.5999999 8.31727912 7.5999999 12.9056825 9.5999999 13.9056825 9.5999999 9.49408582 17.25507 5.24126912"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Datos de Adquisición</span>
								</a>
							</li>
							<!--begin::Item-->
							<li v-if="vistaNuevoProducto===false" class="nav-item mr-3">
								<a class="nav-link" href="./?view=inventario-datos-adicionales&menu=inventario-datos-adicionales&id_producto=<?php echo $_REQUEST['id_producto']; ?>">
									<span class="nav-icon">
										<span class="svg-icon">
											<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Text\Bullet-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
												<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
													<rect x="0" y="0" width="24" height="24"/>
													<path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z" fill="#000000"/>
													<path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z" fill="#000000" opacity="0.3"/>
												</g>
											</svg><!--end::Svg Icon-->
										</span>
									</span>
									<span class="nav-text font-size-lg">Datos adicionales</span>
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
											<label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
											<div class="col-9">
												<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoProducto || !imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
													<div class="image-input-wrapper" id="image-wrapper"></div>
													<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
														<i class="fa fa-pen icon-sm text-muted"></i>
														<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
														<input type="hidden" name="imagen_remove">
													</label>
													<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
														<i class="ki ki-bold-close icon-xs text-muted"></i>
													</span>
													<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
														<i class="ki ki-bold-close icon-xs text-muted"></i>
													</span>
												</div>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Sku</label>
											<div class="col-9">
												<input v-model="sku" v-on:blur="generar_barras(sku)"class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Código de barras
											</label>
											<div class="col-9">
												<div id="qr-buzz-user"></div>
												<img id="codigo"/>
											</div>
										</div>
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre</label>
											<div class="col-9">
												<input v-model="nombre" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>

										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Descripción</label>
											<div class="col-9">
												<textarea v-model="descripcion" class="form-control" id="textarea_descripcion" rows="2"></textarea>
											</div>
										</div>

										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Categoria</label>
												<div class="col-9">
													<select v-model="categoria" class="form-control form-control-lg">
														<option v-for="categoria in categorias" :value="{selected: categoria.CATEGORIA}">{{categoria.CATEGORIA}}</option>
													</select>
												
													<div class="row" v-if="categoria.selected === 'Cafetería' && false">
														<label class="col-form-label col-12 col-md-3 text-lg-right text-left mt-md-6">Tipo</label>
															<div class="col-12 col-md-9 mt-md-6">
																<input type="text" name="tipo" class="form-control form-control-lg form-control-solid" >
															</div>
													</div>
												</div>
										</div>
										<!-- select cafetería -->
										<div class="mt-md-6" v-show="categoria.selected == 'Cafetería'">
											<div class="form-group row">


												<label class="col-form-label col-3 text-lg-right text-left">Proveedor</label>
												<div class="col-9">
													<div v-show="nuevoProveedor == false">
														<select class="form-control datatable-input" v-model="op_proveedor" id="op_proveedor">
															<option v-for="pro in proveedores" :value="{selected: pro.NOMBRE}" v-bind:value="pro.NOMBRE" v-bind:key="pro.NOMBRE">{{pro.NOMBRE}}</option>
														</select>
													</div>
														<div v-show="nuevoProveedor == true">
															<input v-model="proveedor" class="form-control form-control-lg form-control-solid" type="text" placeholder="Nombre">
														</div>
														<div class="d-flex justify-content-end align-items-center">
															<label class="col-form-label col-12 text-lg-right text-left">Nuevo proveedor</label>	
															<input type="checkbox" v-model="nuevoProveedor">
														</div>
												</div>
											</div>
										</div>
										<!-- select librería -->
										<div class="mt-md-6" v-show="categoria.selected == 'Librería'">
											<div class="form-group row">

												<label class="col-form-label col-3 text-lg-right text-left">Autor</label>
													<div class="col-9">
														<input v-model="autor" class="form-control form-control-lg form-control-solid" type="text">
													</div>
													<br><br><br><br>
														<label class="col-form-label col-3 text-lg-right text-left">Proveedor</label>
												<div class="col-9">
													<div v-show="nuevoProveedor == false">
														<select class="form-control datatable-input" v-model="op_proveedor" id="op_proveedor">
															<option v-for="pro in proveedores" :value="{selected: pro.NOMBRE}" v-bind:value="pro.NOMBRE" v-bind:key="pro.NOMBRE">{{pro.NOMBRE}}</option>
														</select>
													</div>
														<div v-show="nuevoProveedor == true">
															<input v-model="proveedor" class="form-control form-control-lg form-control-solid" type="text" placeholder="Nombre">
														</div>
														<div class="d-flex justify-content-end align-items-center">
															<label class="col-form-label col-12 text-lg-right text-left">Nuevo proveedor</label>	
															<input type="checkbox" v-model="nuevoProveedor">
														</div>
												</div>
											</div>
										</div>
										<div class="mt-md-6" v-show="categoria.selected == 'Librería'">
												<div class="form-group row">
													<label class="col-form-label col-3 text-lg-right text-left">Editorial</label>
												<div class="col-9">
													<div v-show="nuevoEditorial == false">
														<select class="form-control datatable-input" v-model="op_editorial" id="op_editorial">
															<option v-for="edi in editoriales" :value="{selected: edi.NOMBRE}" v-bind:value="edi.NOMBRE" v-bind:key="edi.NOMBRE">{{edi.NOMBRE}}</option>
														</select>
													</div>

													<div v-show="nuevoEditorial == true">
														<input v-model="editorial" class="form-control form-control-lg form-control-solid" type="text" placeholder="Nombre">
													</div>
													
													<div class="d-flex justify-content-end align-items-center">
														<label class="col-form-label col-12 text-lg-right text-left">Nueva editorial</label>	
														<input type="checkbox" v-model="nuevoEditorial">
													</div>
												</div>
										</div>

									</div>

											</div>
										</div>
								<!--end::Row-->
									</div>

							<!--end::Tab-->
							<!--begin::Tab-->
							<div class="tab-pane px-7" id="producto_datos_entradas" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7">
										<div class="my-2">
											<!--begin::Row-->
											<div class="row">
												<label class="col-form-label col-3 text-lg-right text-left"></label>
												<div class="col-9">
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Precio</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-dollar-sign"></i>
															</span>
														</div>
														<input v-model="precio" @keyup="precio = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-moneda" >
													</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-3"></div>
												<div class="col-1">
													<input v-model="cantidad_no_contable" type="checkbox" class="form-control form-control-sm form-control-solid" v-on:change='on_change_cantidad_no_contable'>
												</div>
												<label class="col-form-label col-8 text-left">¿Este producto se maneja con existencias físicas?</label>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row" id="txt-cantidad">
												<label class="col-form-label col-3 text-lg-right text-left">Cantidad</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-boxes"></i>
															</span>
														</div>
														<input v-model="cantidad" type="number" min="1" pattern="^[0-9]+" class="form-control form-control-lg form-control-solid" value="1">
													</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Accesos directos</label>
												<div class="col-9">
													<select class="form-control form-control-lg" v-model="acceso_directo_select">
														<option :value="{selected: null}">Ninguno</option>
														<option v-for="ad in accesos_directos" :value="{selected: ad.ID}">
															{{ad.NOMBRE}}
														</option>
													</select>
												</div>
											</div>
											<!--begin::Group-->
											
											<!-- codigo de categoria hurtado de aqui -->

											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Limite</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-warning"></i>
															</span>
														</div>
														<input v-model="limite" type="number" min="1" pattern="^[0-9]+" class="form-control form-control-lg form-control-solid" value="5">
														
													</div>
													<span>Notificación para avisar cuando esté por agotarse un producto</span>
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
							<!--begin::Tab-->
							<div class="tab-pane px-7" id="producto_datos_adquisicion" role="tabpanel">
								<!--begin::Body-->
								<div class="card-body">
									<!--begin::Row-->
									<div class="row">
										<div class="col-xl-2"></div>
										<div class="col-xl-7">
											<!--begin::Row-->
											<div class="row">
												<label class="col-3"></label>
												<div class="col-9">
												</div>
											</div>
											<!--end::Row-->
											<!--begin::Group-->
											<div class="form-group row" style="display: none;">
												<label class="col-form-label col-3 text-lg-right text-left">Adquisición</label>
												<div class="col-9">
													<select v-model="adquisicion" class="form-control form-control-lg form-control-solid">
														<option :value="{selected: null}">Ninguno</option>
														<option :value="{selected: 'compra'}">Compra</option>
														<option :value="{selected: 'consigna'}">Consigna</option>
													</select>
												</div>
											</div>

											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-3 text-lg-right text-left">Tipo de Costo</label>
												<div class="col-9">
													<select v-model="tipo_costo" class="form-control form-control-lg form-control-solid" @change="on_change_tipo_costo">
														<option :value="{selected: null}" >Ninguno</option>
														<option :value="{selected: 'valor'}" >Valor</option>
														<option :value="{selected: 'porcentaje'}" >Porcentaje</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row" :style="[tipo_costo.selected!=='valor' ? {display: 'none'} :{ display: 'flex'}]">
												<label class="col-form-label col-3 text-lg-right text-left">Valor de Costo</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-dollar-sign" v-if ></i>
															</span>
														</div>
														<input v-model="valor_costo" @keyup="valor_costo = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-moneda">
													</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row" :style="[tipo_costo.selected!=='porcentaje' ? {display: 'none'} :{ display: 'flex'}]">
												<label class="col-form-label col-3 text-lg-right text-left">Valor de Costo</label>
												<div class="col-9">
													<div class="input-group input-group-lg input-group-solid">
														<div class="input-group-prepend">
															<span class="input-group-text">
																<i class="la la-percent"></i>
															</span>
														</div>
														<input v-model="valor_costo" @keyup="valor_costo = this.event.target.value;" type="text" class="form-control form-control-lg form-control-solid txt-porcentaje">
													</div>
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
									<!--end::Row-->
								</div>
								<!--end::Body-->
								<!--begin::Footer
								<div class="card-footer pb-0">
									<div class="row">
										<div class="col-xl-2"></div>
										<div class="col-xl-7">
											<div class="row">
												<div class="col-3"></div>
												<div class="col-9">
													<a v-if="!id_producto" @click="guardar_producto" class="btn btn-primary font-weight-bold">Guardar</a>
													<a v-else @click="editar_producto" class="btn btn-primary font-weight-bold">Actualizar</a>
													<a @click="limpiar_campos" class="btn btn-light-danger font-weight-bold">Resetear</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								end::Footer-->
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

