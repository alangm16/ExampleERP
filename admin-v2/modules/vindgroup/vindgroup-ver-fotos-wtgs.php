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
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Vindgroup: Visualización fotos WTGS</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::Title-->
                <div class="d-flex mr-3">
					<div class="max-w-300px mr-2">
						<select v-model="select_tipo" class="form-control select2" id="select_tipoo">
                        <option v-for="tipo in tipos" :value="tipo.TIPO_COMPONENTE">{{tipo.TIPO_COMPONENTE}}</option>
						</select>
					</div>
					<div class="max-w-300px mr-2">
						<select v-model="situacion_seleccionada" class="form-control select2" id="situacion">
                        <option v-for="situacion in situacions" :value="situacion.SITUACION" >{{situacion.SITUACION}}</option>
						</select>
					</div>
				</div>
			    <div>
				<a v-on:click="filtrar_imagenes()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
				</div>
            </div>
            <!--end::Details-->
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
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de fotos clasificadas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-fotos-wtgs-sin-clasificar&menu=vindgroup-fotos-wtgs-sin-clasificar">
									<span class="nav-icon">
										<i class="fas fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de fotos s/ clasificar</span>
								</a>
							</li>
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
													<img :src="base + product.ARCHIVO" alt="" class="mw-100">
												</div>
												<div class="overlay-layer">
													<!-- <a v-if="index>0" v-on:click="MoveLeft(product.ID)"class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-left"></i></a> -->
													<a v-on:click="listener_btn_remove(product.ID)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
                                                    <a v-on:click="btn_editar_fotos(product.ID)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-edit"></i></a>
													<!-- <a v-if="(index+1)<ArraydataImage.length"  href="#" v-on:click="MoveRigth(product.ID)" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-chevron-right"></i></a> -->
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
    <div class="modal fade text-left" id="modal-editar-fotos" tabindex="-1" role="dialog"  aria-modal="false">
        <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                   <h4 class="modal-title" >Editar Foto</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">Tipo de Componente</label>
                        <div class="col-9">
                            <input type="text" id="textComponente" v-model.trim="componente" class="form-control">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">Detalle</label>
                        <div class="col-9">
                            <input type="text" id="textDetalle" v-model.trim="detalle" class="form-control">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">Situación</label>
                        <div class="col-9">
                            <select id="select_situacion" class="form-control" v-model.trim="op_situacion_selected" >
                                <option v-for="pru in prueba">{{pru}}</option>
                            </select>
                        </div>
                    </div>
					<div class="form-group row" >
                        <label class="col-form-label col-3 text-lg-right text-left">¿Situación nueva?</label>
                        <div class="col-1">
                            <input type="checkbox" id="situacion_adicional"  class="form-control" v-model="newSituacion">
                        </div>
                    </div>
					<div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">Agregar Situacion</label>
                        <div class="col-9">
                            <input type="text" id="situacion_adicional"  class="form-control" v-model="situacionNew">
                        </div>
                    </div>
                           
                </div>
                <div class="modal-footer">
                    <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" id="refresh" class="btn grey btn-primary" v-on:click="request_editar_archivo" data-dismiss="modal">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>