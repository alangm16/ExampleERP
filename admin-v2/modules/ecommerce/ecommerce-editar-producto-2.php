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
					Nuevo producto
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar producto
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
							<li class="nav-item mr-3" id="datos">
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
							<li class="nav-item mr-3" id="variantes">
								<a class="nav-link" href="./?view=ecommerce-variantes		-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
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


<form class="form">

 <div class="card-body">


  <div class="form-group row">

	<div class="col-4" style="display: flex; justify-content: center;">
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
		<span class="form-text text-danger" v-show="urlImagen != ''">Este producto ya tiene una URL de imagen</span>
		<span class="form-text text-danger" v-show="errors_inputs.includes('IMAGEN')">Debe seleccionar una imagen</span>
	</div>
	<div class="col-lg-4">
	<label>Nombre del producto</label>
	<input type="text" class="form-control" placeholder="" id="textNombre" v-on:blur="crear_permalink()" v-model="nombre" />
	<span class="form-text text-danger" v-show="errors_inputs.includes('NOMBRE')">El Nombre del producto es obligatorio</span>
	</div>
	<div class="col-lg-4">
	<label>Permalink</label>
	<input type="email" class="form-control" placeholder="" id="textPermalink" v-model="permalink" disabled/>
	<span class="form-text text-danger" v-show="errors_inputs.includes('PERMALINK')">El permalink es obligatorio</span>
	</div>

  </div>


  <div class="form-group row">
   <div class="col-lg-4">
    <label>Contact:</label>
    <input type="email" class="form-control" placeholder="Enter contact number"/>
    <span class="form-text text-muted">Please enter your contact</span>
   </div>
   <div class="col-lg-4">
    <label>Fax:</label>
    <div class="input-group">
     <div class="input-group-prepend"><span class="input-group-text"><i class="la la-info-circle"></i></span></div>
     <input type="text" class="form-control" placeholder="Fax number"/>
    </div>
    <span class="form-text text-muted">Please enter fax</span>
   </div>
   <div class="col-lg-4">
    <label>Address:</label>
    <div class="input-group">
     <input type="text" class="form-control" placeholder="Enter your address"/>
     <div class="input-group-append"><span class="input-group-text"><i class="la la-map-marker"></i></span></div>
    </div>
    <span class="form-text text-muted">Please enter your address</span>
   </div>
  </div>
  <div class="form-group row">
   <div class="col-lg-4">
    <label>Postcode:</label>
    <div class="input-group">
     <div class="input-group-append"><span class="input-group-text"><i class="la la-bookmark-o"></i></span></div>
     <input type="text" class="form-control" placeholder="Enter your postcode"/>
    </div>
    <span class="form-text text-muted">Please enter your postcode</span>
   </div>
   

   <div class="col-lg-8">
    <label>Etiquetas</label>
	<input v-model="etiquetas" id="input_etiquetas" class="form-control form-control-lg form-control-solid" type="text">
	<span class="form-text text-danger" v-show="errors_inputs.includes('ETIQUETAS')">Debe agregar una etiqueta por lo menos</span>
   </div>
   


   </div>
   <div clas="row">
	   <div	class="col-lg-12">
	   	<label>Descripción</label>
	   	<div class="form-control" col="3" id="textarea_descripcion"></div>
		<span class="form-text text-danger" v-show="errors_inputs.includes('DESCRIPCION')">La descripción es obligatoria</span>
	   </div>
   </div>
 </div>
 <div class="card-footer">
  <div class="row">
   <div class="col-lg-9"></div>
   <div class="col-lg-3">
   	<button type="reset" class="btn btn-secondary">Cancel</button>
    <button type="reset" class="btn btn-primary mr-2">Guardar</button>
   </div>
  </div>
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
