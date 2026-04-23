<?php
  $id = 0;
  if (isset($_REQUEST["id"])) {
    $id = $_REQUEST["id"];
  }
  echo '<script type="text/javascript"> var id_producto = '.$id.' ; </script>';

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n" .
            "sesion: ".$_SESSION["sesion"]."\r\n"
    ]

];
$context = stream_context_create($opts);
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/ecommerce/producto/?id='.$id, false, $context);

$PRODUCTO = json_decode($reponse)->data;
//var_dump($PRODUCTO);
$reponse = file_get_contents(GLOBAL_APISERVER.'/private/website/sitio/', false, $context);
$WEBSITE = json_decode($reponse)->data;
?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content"> 
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2"> 
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 v-if="vistaNuevoProducto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Tienda en línea > Productos > Nuevo producto
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Tienda en línea > Productos > Actualizar producto
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProducto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<span class="switch switch-primary switch-sm ml-5"><label><input @change=" producto_activo()" v-model="activo" type="checkbox" dname="select"> <span></span></label></span>
				
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a :href="url" class="btn btn-icon btn-light-primary btn-sm mr-2" disabled data-toggle="tooltip" title="Ver producto en sitio web">
					<i class="flaticon2-website"></i>
				</a>
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProducto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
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
							<li class="navi-item">
								<a href="#" @click="guardar_y_continuar" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Guardar y añadir datos</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> Guardar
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
		<div id="clevercloud-loading">
			<img src="assets/images/clevercloud-loader.gif">
		</div>
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!-- Datos Adicionales -->
							<li class="nav-item mr-3" v-if="id">
								<a class="nav-link" href="./?view=ecommerce-datos-adicionales&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Adicionales</span>
								</a>
							</li>
							<!-- Galería de fotos -->
							<li class="nav-item mr-3" v-if="id">
								<a class="nav-link" href="./?view=ecommerce-fotos-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de fotos</span>
								</a>
							</li>

							<!-- Variantes -->
							<li class="nav-item mr-3" v-if="id">
								<a class="nav-link" href="./?view=ecommerce-variantes-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tablets"></i>
									</span>
									<span class="nav-text font-size-lg">Variantes</span>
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
									<div class="col-xl-1"></div>
									<div class="col-xl-8 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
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
											<span class="form-text text-danger" v-show="errors_inputs.includes('IMAGEN')">Debe seleccionar una imágen</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Caption</label>
											<div class="col-9">
												<input type="text" id="textCaption" v-model="caption" class="form-control" placeholder="Caption">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Alt text</label>
											<div class="col-9">
												<input type="text" id="textAlt" v-model="alternativo" class="form-control" placeholder="Alt text">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre del producto</label>
											<div class="col-9">
												<input id="textNombre" v-on:blur="crear_permalink()" v-model="nombre" class="form-control form-control-lg form-control-solid" type="text">
												<span class="form-text text-danger" v-show="errors_inputs.includes('NOMBRE')">El Nombre del producto es obligatorio</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Permalink</label>
											<div class="col-9">
												<input id="textPermalink" v-model="permalink" disabled class="form-control form-control-lg form-control-solid" type="text">
												<span class="form-text text-danger" v-show="errors_inputs.includes('PERMALINK')">El permalink es obligatorio</span>
											</div>
										</div>
										<!--end::Group-->
										<!-- begin:: Group -->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Categoria</label>
											<div class="col-9">
												<select class="form-control" v-model="op_categoria_selected">
													<option v-for="categoria in categorias" v-bind:value="{selected: categoria.CATEGORIA}">{{categoria.CATEGORIA}}</option>
												</select>
												<span class="form-text text-danger" v-show="errors_inputs.includes('CATEGORIA')">Debe seleccionar una categoría</span>
											</div>
										</div>
                                        <!-- end:: Group -->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Elige el tipo de moneda</label>
											<div class="col-9">
											<select class="form-control" v-model="moneda">
												<option value="USD">USD</option>
												<option value="MXN">MXN</option>
											</select>
											</div>
										</div>
										<!-- end:: Group -->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Existencias</label>
											<div class="col-9">
												<input type="text" id="textExistencias" v-model="existencias" class="form-control" placeholder="" data-mask="00000" data-mask-reverse="false">
												<span class="form-text text-danger" v-show="errors_inputs.includes('EXISTENCIAS')">Las existencias deben ser númericas mayor o igual a 0</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">SKU</label>
											<div class="col-9">
												<input type="text" id="textSKU" v-model="sku" class="form-control" placeholder="">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Precio original</label>
											<div class="col-9">
												<input v-if="precio_original == null" type="text" id="textPrecioOriginal" v-model="precio_original" @keyup="precio_original = this.event.target.value;" class="form-control" placeholder="Precio anterior a una oferta o descuento">
												<input v-else type="text" id="textPrecioOriginal" v-model="precio_original" @keyup="precio_original = this.event.target.value;" class="form-control txt-moneda" placeholder="Precio anterior a una oferta o descuento">
												<span class="form-text text-danger" v-show="errors_inputs.includes('PRECIO_ORIGINAL')">El precio original debe ser númerico</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Precio del producto</label>
											<div class="col-9">
												<input type="text" id="textPrecio" v-model="precio" @keyup="precio = this.event.target.value;" class="form-control txt-moneda" placeholder="">
												<span class="form-text text-danger" v-show="errors_inputs.includes('PRECIO')">El precio debe ser númerico y mayor que 0</span>
											</div>
										</div>

										
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Etiquetas</label>
											<div class="col-9">
												<input v-model="etiquetas" id="input_etiquetas" class="form-control form-control-lg form-control-solid" type="text">
												<span class="form-text text-danger" v-show="errors_inputs.includes('ETIQUETAS')">Debe agregar una etiqueta por lo menos</span>
											</div>
										</div>
										<!--end::Group-->										
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Descripción</label>
											<div class="col-9">
												<div class="form-control" id="textarea_descripcion"></div>
												<span class="form-text text-danger" v-show="errors_inputs.includes('DESCRIPCION')">La descripción es obligatoria</span>
											</div>
										</div>
										<!--end::Group-->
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

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>; 
