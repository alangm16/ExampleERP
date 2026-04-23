<style>
	.dz-remove
	{
		font-size: 1em !important;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar Inversionista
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
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" id="btnGuardar" class="btn btn-success font-weight-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i> <span class="navi-text">Guardar</span>
					</button>
				</div>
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
								<a class="nav-link active" data-toggle="tab" href="#datos_del_inversionista">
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
									<span class="nav-text font-size-lg">Datos del inversionista</span>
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
							<div class="tab-pane show active px-7" id="datos_del_inversionista" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-10 my-2">
										
										<!--begin::Row-->
										<div class="row">
											<div class="col-12">
												<h6 class="text-dark text-center font-weight-bold mb-10">Generales:</h6>
											</div>
										</div>
										<!--end::Row-->
										
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-3 col-form-label text-lg-right text-center">Nombre</label>
													<div class="col-9">
														<input id="txtNombre" v-model="nombre" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-3 col-form-label text-lg-right text-center">Apellidos</label>
													<div class="col-9">
														<input id="txtApellidos" v-model="apellidos" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
													</div>
												</div>
											</div>											
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Email</label>
													<div class="col-9">
														<input id="txtEmail" v-model="email" class="form-control form-control-lg form-control-solid" type="text" maxlength="100" readonly="readonly" disabled>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
													<div class="col-9">
														<input id="txtTelefono" v-model="telefono" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
													</div>
												</div>
											</div>
											
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-center">Género</label>
													<div class="col-9">
														<input id="txtGenero" v-model="genero" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Fecha de Nacimiento</label>
													<div class="col-9">
														<input id="txtFechaNacimiento" v-model="fecha" class="form-control form-control-lg form-control-solid" type="date">
													</div> 
												</div>
											</div>
											
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Estado de Nacimiento</label>
													<div class="col-9">
														<input id="txtEstadoNacimiento" v-model="estado" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Nacionalidad</label>
													<div class="col-9">
														<input id="txtNacionalidad" v-model="nacionalidad" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">CURP</label>
													<div class="col-9">
														<input id="txtCURP" v-model="CURP" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Pasaporte</label>
													<div class="col-9">
														<input id="txtPasaporte" v-model="pasaporte" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
													</div>
													<div class="col-12">
														<center>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="modal" data-target="#modalCambiarPasaporte" data-original-title="Editar archivo" id="btnEditarPasaporte">
																<i class="fas fa-edit"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="Ver archivo" id="btnVerPasaporte">
																<i class="fa fa-eye"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="Descargar archivo" id="btnDescargarPasaporte">
																<i class="fa fa-download"></i>
															</a>
														</center>
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">RFC</label>
													<div class="col-9">
														<input id="txtRFC" v-model="RFC" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Inversión</label>
													<div class="col-9">
														<input id="txtInversion" v-model="inversion" class="form-control form-control-lg form-control-solid" type="number" maxlength="50">
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left pl-0">Representante legal</label>
													<div class="col-9">
														<input id="txtRepresentante" v-model="representante" class="form-control form-control-lg form-control-solid" type="text" maxlength="10">
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Propietario</label>
													<div class="col-9">
														<input id="txtPropietario" v-model="propietario" class="form-control form-control-lg form-control-solid" type="text" maxlength="10">
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->

										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">INE</label>
													<center>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="modal" data-target="#modalCambiarINE" data-original-title="Editar archivo INE" title="Editar archivo INE" id="btnEditarINE">
																<i class="fas fa-edit"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 id-card"  data-original-title="Ver INE" title="Ver INE" id="btnVerINE">
																<i class="fas fa-id-card"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 download-id-card" data-original-title="Descargar INE" download title="Descargar INE" id="btnDescargarINE">
																<i class="fa fa-download"></i>
															</a>
													</center>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Etapa</label>
													<div class="col-9">
														<input id="txtEtapa" v-model="etapa" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->
										
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<div class="row">
													<label class="col-form-label col-3 text-lg-right text-left">Domicilio</label>
													<div class="col-9">
														<textarea id="txtDomicilio" v-model="domicilio" class="form-control form-control-lg form-control-solid" type="text" rows=4 style="resize: none;" readonly="readonly"></textarea>
													</div>
												</div>
											</div>
											<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
												<label class="col-form-label col-12 text-lg-center text-left">Constancia de Situación Fiscal</label>
													<center>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="modal" data-target="#modalCambiarConstanciaSituacionFiscal" data-original-title="Editar archivo Constancia Situación Fiscal" title="Editar archivo Constancia Situación Fiscal" id="btnEditarConstanciaSAT">
																<i class="fas fa-edit"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 id-card"  data-original-title="Ver Constancia Situación Fiscal" title="Ver Constancia Situación Fiscal" id="btnVerConstanciaSAT">
																<i class="fas fa-id-badge"></i>
															</a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 download-id-card" data-original-title="Descargar Constancia Situación Fiscal" download title="Descargar Constancia Situación Fiscal" id="btnDescargarConstanciaSAT">
																<i class="fa fa-download"></i>
															</a>
													</center>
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

<div class="modal fade bd-example-modal-lg" id="modalDireccion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editando dirección</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
				<div class="tab-content">
					<!--begin::Tab-->
					<div class="tab-pane show active px-7" id="datos_del_inversionista" role="tabpanel">
						<!--begin::Row-->
						<div class="row">
							<div class="col-xl-12 my-2">
								
								<!--begin::Group-->
								<div class="form-group row">
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-3 col-form-label text-lg-right text-center">Vía</label>
											<div class="col-9">
												<input id="txtVia" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div>
										</div>
									</div>
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-3 col-form-label text-lg-right text-center">Calle</label>
											<div class="col-9">
												<input id="txtCalle" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div>
										</div>
									</div>											
								</div>
								<!--end::Group-->

								<!--begin::Group-->
								<div class="form-group row">
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">No. Exterior</label>
											<div class="col-9">
												<input id="txtNumExt" class="form-control form-control-lg form-control-solid" type="number" min="1" >
											</div>
										</div>
									</div>
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">No. Interior</label>
											<div class="col-9">
												<input id="txtNumInt" class="form-control form-control-lg form-control-solid" type="text" >
											</div>
										</div>
									</div>
									
								</div>
								<!--end::Group-->

								<!--begin::Group-->
								<div class="form-group row">
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-center">CP</label>
											<div class="col-9">
												<input id="txtCP" class="form-control form-control-lg form-control-solid" type="number" >
											</div>
										</div>
									</div>
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">Colonia</label>
											<div class="col-9">
												<input id="txtColonia" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div> 
										</div>
									</div>
									
								</div>
								<!--end::Group-->

								<!--begin::Group-->
								<div class="form-group row">
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">Ciudad</label>
											<div class="col-9">
												<input id="txtCiudad" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div>
										</div>
									</div>
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">Municipio</label>
											<div class="col-9">
												<input id="txtMunicipio" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div>
										</div>
									</div>
								</div>
								<!--end::Group-->

								<!--begin::Group-->
								<div class="form-group row">
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">Estado</label>
											<div class="col-9">
												<input id="txtEstado" class="form-control form-control-lg form-control-solid" type="text" maxlength="10">
											</div>
										</div>
									</div>
									<div class="col-sm-6 col-md-6 col-lg-6 pt-1">
										<div class="row">
											<label class="col-form-label col-3 text-lg-right text-left">País</label>
											<div class="col-9">
												<input id="txtPais" class="form-control form-control-lg form-control-solid" type="text" maxlength="75">
											</div>
										</div>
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
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Descartar</button>
        <button type="button" class="btn btn-primary" id="btnCambiarDireccion"> Mantener cambios</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade " id="visorArchivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
    <div class="modal-content"  style="min-height: 500px;">
      <div class="modal-header">
        <h5 class="modal-title" id="visorArchivosTitle" style="color:rgb(55,0,0)">Viendo pasaporte de: </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="bodyModal">
	 </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal-->
<div class="modal fade" id="modalCambiarPasaporte" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-archivo-label">Cambiar pasaporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Archivo:</label>
                        <div class="col-9">
                            <div id="dropzone_archivo_pasaporte" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
                                        Tu Archivo PDF
                                    </h3>
                                    <span class="dropzone-msg-desc">Arrástralo o da click aqui</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" id="modal-quitar-archivo-boton-pasaporte">
                        Quitar
					</button>
                    <button type="button" class="btn btn-primary"  id="modal-nuevo-archivo-boton-pasaporte">
                        Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>

<!-- Modal-->
	<div class="modal fade" id="modalCambiarINE" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-ine-label">Cambiar INE</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Archivo:</label>
                        <div class="col-9">
                            <div id="dropzone_archivo_ine" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
                                        INE en archivo PDF
                                    </h3>
                                    <span class="dropzone-msg-desc">Arrástralo o da click aqui</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" id="modal-quitar-archivo-boton-ine">
                        Quitar
					</button>
                    <button type="button" class="btn btn-primary"  id="modal-nuevo-archivo-boton-ine">
                        Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>

<!-- Modal-->
	<div class="modal fade" id="modalCambiarConstanciaSituacionFiscal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-ine-label">Cambiar Constancia Situación Fiscal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Archivo:</label>
                        <div class="col-9">
                            <div id="dropzone_archivo_constancia_sat" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
										Constancia Situación Fiscal en archivo PDF
                                    </h3>
                                    <span class="dropzone-msg-desc">Arrástralo o da click aqui</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" id="modal-quitar-archivo-boton-constancia-sat">
                        Quitar
					</button>
                    <button type="button" class="btn btn-primary"  id="modal-nuevo-archivo-boton-constancia-sat">
                        Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>
<?= $_REQUEST['id'] ? '<script>var ID = "'.$_REQUEST['id'].'"</script>' : '<script>var ID = null </script>'?>; 