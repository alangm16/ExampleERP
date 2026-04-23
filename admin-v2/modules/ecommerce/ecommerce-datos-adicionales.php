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
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">E-commerce: datos adicionales</h5>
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
				<a href="./?view=ecommerce-productos&menu=ecommerce-productos" class="btn btn-secondary btn-sm btn-icon font-weight-bold" data-toggle="tooltip" title="Regresar"><i class="flaticon2-back icon-nm"></i></a>
				<!--end::Button-->
				<!--begin::Dropdown-->
				<!-- <a class="btn btn-primary btn-hover-primary btn-sm btn-icon ml-2" data-toggle="tooltip" title="Agregar característica" @click="btn_agregar_caracteristica()">
					<i class="far fa-plus-square"></i>
				</a> -->
				<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-save"></i> Guardar
				</button>
				<div class="dropdown-menu dropdown-menu-sm">
					<ul class="navi">
						<li class="navi-item">
							<a href="#" @click="guardar_caracteristicas(1)" class="navi-link">
								<span class="navi-icon">
									<i class="flaticon2-medical-records"></i>
								</span>
								<span class="navi-text">Guardar y seguir</span>
							</a>
						</li>
						<li class="navi-item">
							<a href="#" @click="guardar_caracteristicas(2)" class="navi-link">
								<span class="navi-icon">
									<i class="flaticon2-hourglass-1"></i>
								</span>
								<span class="navi-text">Guardar y salir</span>
							</a>
						</li>
					</ul>
				</div>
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
								<a class="nav-link" href="./?view=ecommerce-editar-producto&menu=ecommerce-productos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#" >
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
				<!--end::Header-->
				<!--Begin::Body-->
				<div class="card-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<!-- <form class="form" id="form-caracteristicas">
							</form> -->
							<div v-cloak class="container">	
								<div class="row justify-content-md-center">
								    <div :id="'columnas-'+car.ID_CARACTERISTICA" class="col-sm-4" v-for="(car,indice) in car_val" style="width: 207px; margin-bottom: 20px;">
								        	<div v-if="car.TIPO ==='TXT'">
									        	<label>{{car.CARACTERISTICA}}</label>						            
									            <!-- <input type="text" class="form-control" :value="car.VALOR" :id="car.ID_CARACTERISTICA" @change="actualizar_valor(indice,car.ID_CARACTERISTICA)"> -->
												<textarea :value="car.VALOR" :id="car.ID_CARACTERISTICA" rows="6" class="form-control" @change="actualizar_valor(indice,car.ID_CARACTERISTICA)">{{car.VALOR}}</textarea>
								        	</div>
								      		<div v-if="car.TIPO ==='NUM'">
									        	<label>{{car.CARACTERISTICA}}</label>						            
									            <input type="number" class="form-control" :value="car.VALOR" :id="car.ID_CARACTERISTICA" @change="actualizar_valor(indice,car.ID_CARACTERISTICA)">
								        	</div>
								        	<div v-if="car.TIPO ==='MULTI'">
								        		<label class="text-lg-right text-left">{{car.CARACTERISTICA}}</label>
													<select :id="car.ID_CARACTERISTICA" class="form-control" @change="actualizar_valor(indice,car.ID_CARACTERISTICA)">
													<option value="none" selected="" disabled="">{{car.PLACEHOLDER}}</option>
													<option v-for="opc in car.OPCIONES" :value="opc":selected="car.VALOR == opc">{{opc}}</option>					
													</select>
											</div>
											<div v-if="car.TIPO ==='MULTI_SELECT'" class="col-12">
								        		<label class="text-lg-right text-left" data-original-title="car.TOOLTIP">{{car.CARACTERISTICA}}</label>
													<select :id="'seccion-'+car.ID_CARACTERISTICA" :class="'form-control custom-select multiple-select-'+car.ID_CARACTERISTICA" :name="car.ID_CARACTERISTICA" multiple="multiple" :on-change="actualizar_valor_multi_select(indice,car.ID_CARACTERISTICA)">
													<option v-for="opc in car.OPCIONES" :value="opc" :selected="incluye_dato(opc,indice)">{{opc}}</option>				
													</select>
											</div>
											<div v-if="car.TIPO ==='IMG'">
												<div v-if="car.VALOR == null || car.VALOR == ''" class="form-group row align-items-start">
													<label class="text-lg-right text-left" data-toggle="tooltip" data-placement="top">
														{{car.CARACTERISTICA}}
													</label>
													<div class="col">				
														<div class="col-md-12" >
															<button id="clear-dropzone" class="btn btn-danger mb-1 d-none" ><i class="ft-trash"></i>Clear Dropzone</button>
																<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="kt_dropzone_2">
																	<div class="dropzone-msg dz-message needsclick">
																		<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
																	</div>
																</div>
														</div>
											    	</div>
													<!-- <div class="col-md-1 pl-lg-0 align-self-end">
														<button id="clear-dropzone" type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-clear-dropzone">
															<i class="fas fa-trash"></i>
														</button>
													</div> -->
												</div>
												<div v-else-if="car.VALOR != null && car.VALOR != ''" class="form-group row align-items-start">
													<label class="text-lg-right text-left" data-toggle="tooltip" data-placement="top">
														{{car.CARACTERISTICA}}
													</label>
													<div class="col-lg-12 col-xl-12">				
													<div ><img v-bind:src="repo + '/'+car.VALOR" alt="Sin imágen" style="max-width: 300px;max-height: 300px;margin-left: 25%;"></div>
											       </div>
													<div class="align-self-end" style="margin-left: 75%;">
														<button id="clear-dropzone" @click="elimiar_archivo" type="button" class="btn btn-icon btn-outline-primary btn-sm my-2 my-lg-0 btn-save-img">
															<i class="fas fa-trash"></i>
														</button>
													</div>
												</div>
											</div>
								    </div>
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
	<div class="modal fade text-left" id="modal-agregar-caracteristica" tabindex="-1" role="dialog"  aria-modal="false">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title" >Selecciona la característica</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                </div>
                <div class="modal-body">
                    <div class="row"> 
                        <div class="col-md-12"> 
                            <fieldset class="form-group">
                                <select class="custom-select" v-model="car_to_insert.ID_CARACTERISTICA">
                                  <option v-for="car in caracteristicas" :value="car.ID">{{car.CARACTERISTICA}}</option>
                                </select>
                            </fieldset>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" @click="btn_insertar_producto_car();">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
