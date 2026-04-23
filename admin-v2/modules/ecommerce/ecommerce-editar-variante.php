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


<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak> 
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevaVariante" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nueva Variante
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar Variante
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevaVariante" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevaVariante" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_variante(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nueva</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_variante(3)" class="navi-link">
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
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_variante(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_variante(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nueva</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_variante(3)" class="navi-link">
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
								<a class="nav-link" href="./?view=ecommerce-editar-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=ecommerce-datos-adicionales&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Adicionales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=ecommerce-fotos-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de fotos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-tablets"></i>
									</span>
									<span class="nav-text font-size-lg">Variantes</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								 <a class="nav-link" href="<?php echo $WEBSITE->LINK_PRODUCTO . $PRODUCTO->PERMALINK; ?>" class="btn btn-primary" >
									<span class="nav-icon">
										<i class="fas fa-tablets"></i>
									</span>
									<span class="nav-text font-size-lg">Ver en sitio</span>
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
							<div class="tab-pane show active px-7" id="variante_datos_generales" role="tabpanel">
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
											<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-3">
												<span class="switch switch-primary">
													<label>
														<input v-model="activo" type="checkbox" checked="checked" name="select" />
														<span></span>
													</label>
												</span>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre de la variante</label>
											<div class="col-9">
												<input id="textNombre" v-on:blur="crear_permalink()" v-model="nombre" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Existencias</label>
											<div class="col-9">
												<input type="text" id="textExistencias" v-model="existencias" class="form-control" placeholder="" data-mask="00000" data-mask-reverse="false">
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
											<label class="col-form-label col-3 text-lg-right text-left">Precio de la variante</label>
											<div class="col-9">
												<input type="text" id="textPrecio" v-model="precio" class="form-control" placeholder="" data-mask="000,000,000.00" data-mask-reverse="true">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Código</label>
											<div class="col-9">
												<input type="text" id="textCodigo" v-model="codigo" class="form-control" placeholder="">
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
