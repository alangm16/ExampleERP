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
	<input type="hidden" name="id_producto" ref="id_producto" value="<?php if(isset($_GET['id'])) echo $_GET['id'];?>" >
	
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Fotos de la propiedad</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"><?php echo $PRODUCTO->NOMBRE ?></span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Button-->
				<a href="./?view=bienes-raices-propiedades&menu=bienes-raices-propiedades" class="btn btn-secondary btn-sm btn-icon font-weight-bold" data-toggle="tooltip" title="Regresar"><i class="flaticon2-back icon-nm"></i></a>
				<!--end::Button-->
				<!--begin::Dropdown-->
				<a class="btn btn-primary btn-hover-primary btn-sm btn-icon ml-2" data-toggle="tooltip" title="Agregar fotos" @click="btn_agregar_fotos()">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--Begin::Header-->
				<div class="card-header card-header-tabs-line">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=bienes-raices-editar-propiedad&menu=bienes-raices-propiedades&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3" id="datos">
								<a class="nav-link" href="./?view=bienes-raices-datos-adicionales&menu=bienes-raices-propiedades&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Adicionales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de fotos</span>
								</a>
							</li>
							<!--<li class="nav-item mr-3" id="variantes">
								<a class="nav-link" href="./?view=ecommerce-variantes		-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tablets"></i>
									</span>
									<span class="nav-text font-size-lg">Variantes</span>
								</a>
							</li>-->

							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Header-->
				<!--Begin::Body-->
				<div class="card-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<div class="row">

								<div class="col-md-4 col-xxl-4 col-lg-4"  v-for="(product, index) in ArraydataImage">
									<!--begin::Card-->
									<div class="card card-custom card-shadowless">
										<div class="card-body p-0">
											<!--begin::Image-->
											<div class="overlay">
												<div class="overlay-wrapper rounded bg-light text-center">
													<img :src="base + product.IMAGEN" alt="" class="mw-100">
												</div>
												<div class="overlay-layer">
													<a v-if="index>0" v-on:click="MoveLeft(product.ID)"class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-left"></i></a>
													<a v-on:click="listener_btn_remove(product.ID)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
													<a v-if="(index+1)<ArraydataImage.length"  href="#" v-on:click="MoveRigth(product.ID)" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-right"></i></a>
												</div>
											</div>
											<!--end::Image-->
											<!--begin::Details-->
											<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
												<a href="#" class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1"></a>
												<span class="font-size-lg"></span>
											</div>
											<!--end::Details-->
										</div>
									</div>
									<!--end::Card-->
								</div>

								
							</div>
						</div>
						<!--end::Tab Content-->
					</div>
				</div>
				<!--end::Body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->

	<div class="modal fade text-left" id="modal-subir-fotos" tabindex="-1" role="dialog"  aria-modal="false">
        <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                   <h4 class="modal-title" >Agregar fotos</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
				<div class="row">
					<div class="col-md-12">
					<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
						<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
							<div class="dropzone-msg dz-message needsclick">
								<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
								<span class="dropzone-msg-desc">Sube hasta 10 archivos</span>
							</div>
						</div>
					</div>
				</div>
                            
                </div>
                <div class="modal-footer">
                    <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
</div>