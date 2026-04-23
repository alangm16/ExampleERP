<?php
	$selected_tab = $_REQUEST['operation'];
	if (!$selected_tab) {
		$selected_tab = "view_tab_analisis";
	}
?>
<script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>

<style>
	.apexcharts-title-text {
		font-weight: 600 !important;
	}
</style>

<div class="d-flex flex-column-fluid py-0"  style="margin-top: -4vh;" >
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Profile 2-->
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" style="max-height: 80vh!important;" id="vue-left-column"  id="kt_profile_aside" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom" style="max-height: 35 vh!important;">
                    <!--begin::Body-->
                    <div class="card-body mt-2">
                        <div class="text-center" v-cloak>
                            <div class="symbol symbol-60 symbol-circle symbol-xl-90">
                                <div class="symbol-label" style="background-image:url('assets/media/clever/no-image.png'); background-position-y: -1px; border: 1px solid #EEF1F3;"></div>
                                <i class="symbol-badge symbol-badge-bottom bg-success"></i>
								<i class="symbol-badge symbol-badge-bottom bg-danger"></i>
                            </div>
                            <h4 class="font-weight-bold my-2">{{candidato[0].NOMBRE}}</h4>
							<div class="text-muted mb-2">
                            	<i class="la la-map-marker mr-2 font-size-lg"></i> 
                            	{{candidato[0].ESTADO}}
                        	</div>
                            <div class="text-muted mb-2">
                            	<i class="flaticon2-new-email mr-2 font-size-lg"></i> 
                            	{{candidato[0].EMAIL}}
                        	</div>
                        	<div class="text-muted mb-2">
                            	<i class="flaticon2-phone mr-2 font-size-lg"></i> 
                            	{{candidato[0].CELULAR}}
                        	</div>
                            
							<span class="label label-inline label-light-success font-weight-bold" v-if="candidato[0].NOMBRE_STATUS === 'ACEPTADO'">
                                {{ candidato[0].NOMBRE_STATUS }}
                            </span>
                            <span class="label label-inline label-light-danger font-weight-bold" v-else-if="candidato[0].NOMBRE_STATUS === 'RECHAZADO'">
                                {{ candidato[0].NOMBRE_STATUS }}
                            </span>
                            <span class="label label-inline label-light-primary font-weight-bold" v-else="candidato[0].NOMBRE_STATUS === 'EN SELECCIÓN'">
                                {{ candidato[0].NOMBRE_STATUS }}
                            </span>
                        </div>
                        <!--end::User-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Card-->
                <div class="card card-custom mt-5" style="max-height: 45vh!important;">
				    <!--begin::Header-->
				    <div class="card-header h-auto py-4">
				        <div class="card-title">
				            <h3 class="card-label">
				            	Datos generales
				            </h3>
				        </div>
				        
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body py-4" v-cloak style="">
						<div  data-scroll="true"  style="max-height: 32vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4" >
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Carrera:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-mb mb-1">
										{{candidato[0].CARRERA}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Universidad:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{candidato[0].UNIVERSIDAD}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Rol:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{candidato[0].ROL}}
									</a>
									<!--end::Title-->								
								</div>
							</div>																				
						</div>
				    </div>
				    <!--end::Body-->
				</div>
            </div>
            <!--end::Aside-->
            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-8">
            	<div class="card card-custom gutter-b" >
				    <!--begin::Header-->
				    <div class="card-header card-header-tabs-line" id="vue-tabs">
				        <div class="card-toolbar">
				            <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
				            	<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" data-toggle="tab" href="#view_tab_analisis">
				                        <span class="nav-text">Análisis</span>
				                    </a>
				                </li>
				            	<li class="nav-item mr-3">
				                    <a class="nav-link <?php if($selected_tab=='view_tab_notas'){echo'active';} ?>"  data-toggle="tab" href="#view_tab_notas">
				                        <span class="nav-text">Notas</span>
				                    </a>
				                </li>				                
				            </ul>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body px-0" >
				        <div class="tab-content" style="max-height: 70vh!important;">							

				        	<div class="tab-pane <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" id="view_tab_analisis" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									
									<div class="row" v-cloak>
										<div class="col-12 px-10">
												<div class="text-right mb-3">
													<div class="mr-3">											
														<a @click="" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="modal" data-target="#vue-modal-agregar-documentos-candidato">Subir documentos</a>
														<a @click="" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Descarga el CV del candidato"> Descargar CV</a>
														<a @click="" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Enviar correo al candidato"> Enviar correo</a>
														
														<a v-if="candidato[0].NOMBRE_STATUS !== 'ACEPTADO' && candidato[0].NOMBRE_STATUS !== 'RECHAZADO' && candidato[0].NOMBRE_STATUS !== 'DE BAJA'" @click="rechazar_candidato(candidato[0].ID, candidato[0].NOMBRE)" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Rechaza la solicitud del candidato"> Rechazar</a>
														<a v-if="candidato[0].NOMBRE_STATUS !== 'ACEPTADO' && candidato[0].NOMBRE_STATUS !== 'RECHAZADO' && candidato[0].NOMBRE_STATUS !== 'DE BAJA'" @click="aceptar_candidato(candidato[0].ID, candidato[0].NOMBRE)" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Acepta la solicitud del candidato"> Aceptar</a>
														<a v-if="candidato[0].NOMBRE_STATUS == 'ACEPTADO'" @click="baja_candidato(candidato[0].ID, candidato[0].NOMBRE)" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Acepta la solicitud del candidato"> Dar de baja</a>
													</div>
												</div>
										</div>
									</div>									

									<div class="row" v-cloak>
										<div class="col-12 px-10">				                   
											<div id="grafica_niveles_interes"></div>
										</div>										
									</div>
								</div>
								
							</div>
							<div class="tab-pane <?php if($selected_tab=='view_tab_notas'){echo'active';} ?>" id="view_tab_notas" role="tabpanel" >								
								
				        	</div>				        								
				        </div>
				    </div>
				    <!--end::Body-->
				</div>

            </div>
            <!--end::Content-->
        </div>
        <!--end::Profile 2-->
    </div>
    <!--end::Container-->
</div>

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar contacto</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row pb-5">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Nombre<span class="text-danger">*</span></label>
							<input type="text" v-model="nombre_contacto" maxlength="100" class="form-control" placeholder="ej. Daniel Pérez H." >
							<small class="form-text text-muted">Nombre del contacto.</small>
						</div>
					</div>
					
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Email<span class="text-danger">*</span></label>
							<input type="email" v-model="email_contacto" maxlength="100" class="form-control" placeholder="ej. daniel@gmail.com.com">
							<small class="form-text text-muted">Correo electrónico del contacto.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Puesto<span class="text-danger">*</span></label>
							<input type="text" v-model="puesto_contacto" maxlength="100" class="form-control" placeholder="ej. Gerente de ventas">
							<small class="form-text text-muted">Puesto del contacto</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Teléfono<span class="text-danger">*</span></label>
							<input type="text" v-model="telefono_contacto" maxlength="100" class="form-control" placeholder="ej. 55 1234 5678">
							<small class="form-text text-muted">Teléfono del contacto</small>
						</div>
					</div>
                </div>
				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button @click="guardar_contacto()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal AÑADIR DOCUMENTOS CANDIDATO -->
<div class="modal fade" id="vue-modal-agregar-documentos-candidato" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-5">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar archivos del candidato</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <form @submit.prevent="subir_documentos">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group modal-body pb-0 col-6 m-auto">
                            <div class="row">
                                <div class="col text-center">
                                    <p>Sube diferentes archivos relacionados al candidato</p>
                                    <button type="button" class="btn btn-light-primary" @click="agregar_archivo">
                                        + Añadir
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="form-group modal-body pb-0 col-6" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
                        <div class="row">
                            <div class="col-8">
                                <input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Identificador/Nombre del archivo" />
                            </div>
                            <div class="col-2 px-2" v-if="archivo.ID == ''">
                                <a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
                                    <i class="fa fa-eraser icon-nm"></i>
                                </a>
                            </div>
                            <div class="col-2 px-2" v-if="archivo.ID == ''">
                                <a class="btn btn-danger ml-4" @click="quitar_archivo(index)">
                                    <i class="far fa-trash-alt icon-nm"></i>
                                </a>
                            </div>
                        </div>
                        <div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
                            <div class="dropzone-msg dz-message needsclick">
                                <h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
                                    1 Solo archivo: xml, txt, xlsx o PDF.
                                </h3>
                                <div v-else>
                                    <i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br />
                                    <span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
                                </div>
                                <span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var global_id_candidato = '<?= $_POST['id_vacante_candidato'] ?? '' ?>';
</script>