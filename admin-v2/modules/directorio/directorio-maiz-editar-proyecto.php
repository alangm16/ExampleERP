<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?> 
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo proyecto
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar proyecto
				</h5>
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre_proyecto}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<span v-if="!vistaNuevoProyecto" class="switch switch-primary">
					<label>
						<input v-model="proyecto.ACTIVO" v-on:click="activar_desactivar_producto" type="checkbox"/>
						<span></span>
					</label>
				</span>
				<a v-if="!vistaNuevoProyecto" class="btn btn-primary btn-sm ml-2" v-bind:href="website_link_proyecto" target="_blank">
					<i class="flaticon2-website"></i>
					Ver en sitio
				</a>
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProyecto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_proyecto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_proyecto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_proyecto(3)" class="navi-link">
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
								<a href="#" @click="editar_proyecto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proyecto(3)" class="navi-link">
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
	<!--begin::Entry-->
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
								<a class="nav-link active" href="#datos-generales">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=directorio-maiz-fotos-proyecto&menu=directorio-maiz-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=directorio-maiz-categorias-proyecto&menu=directorio-maiz-categorias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Categorias</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=directorio-maiz-ubicaciones-proyecto&menu=directorio-maiz-ubicaciones-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-map-marked"></i>
									</span>
									<span class="nav-text font-size-lg">Ubicaciones</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<div class="tab-content">
					<!--begin::Tab-->
					<div class="tab-pane show active px-7" id="datos-generales" role="tabpanel">
						<div class="card-body">
							<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row-->
										<div class="row">
											<div class="col-12 mb-8">
												<h5 class="text-dark font-weight-bold">Datos generales del proyecto</h5>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-3">
												<label>Id</label>
												<input v-model="proyecto.ID" type="text" class="form-control" disabled>
											</div>
											<div class="col-lg-9">
												<label for="nombre">Nombre del proyecto</label>
												<input v-model.trim="proyecto.NOMBRE_PROYECTO" v-on:blur="generar_permalink" type="text" class="form-control" id="nombre">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Permailink</label>
												<input v-model="proyecto.PERMALINK" type="text" class="form-control" disabled>
											</div>
											<div class="col-lg-6">
												<label for="horarios">Horarios</label>
												<input v-model.trim="proyecto.HORARIOS" type="text" class="form-control" id="horarios">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row justify-content-center text-center">
											<label class="col-form-label col-12 text-center">Imagen principal</label>
											<div class="col-6">
												<img alt="proyecto" v-bind:src="proyecto.IMAGEN_PRINCIPAL ? repo + '/' + proyecto.IMAGEN_PRINCIPAL : 'assets/media/clever/no-image.png'" class="img-fluid img-thumbnail">
											</div>
											<div class="col-12">
												<a type="button" class="btn btn-primary btn-sm btn-icon mt-4" v-on:click="agregar_foto">
                                                	<i class="fas fa-upload"></i>
                                            	</a>
                                        	</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Descripción</label>
												<textarea v-model.trim="proyecto.DESCRIPCION_PROYECTO" class="form-control" id="textarea_descripcion" rows="6" placeholder="Escribe un resumen del artículo"></textarea>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Productos / Servicios</label>
												<textarea v-model.trim="proyecto.PRODUCTOS_SERVICIOS" class="form-control" id="textarea_productos_servicios" rows="6" placeholder="Describe los productos o servicios del proyecto"></textarea>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Dirección completa</label>
												<input v-model.trim="proyecto.DIRECCION_COMPLETA" class="form-control" id="textarea_direccion" placeholder="Describe los productos o servicios del proyecto">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Google Maps</label>
												<input v-model.trim="proyecto.MAPA_GOOGLE" type="text" class="form-control">
											</div>
											<div class="col-lg-6">
												<label>Sitio web</label>
												<input v-model.trim="proyecto.WEBSITE" type="text" class="form-control">
											</div>
										</div>
										<!--end::Group-->
										<div class="separator separator-solid my-10"></div>
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Teléfono</label>
												<input v-model.trim="proyecto.TELEFONO" type="text" class="form-control">
											</div>
											<div class="col-lg-6">
												<label>E-mail</label>
												<input v-model.trim="proyecto.EMAIL" type="text" class="form-control">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Facebook (texto)</label>
												<input v-model.trim="proyecto.FACEBOOK_TEXTO" type="text" class="form-control">
											</div>
											<div class="col-lg-6">
												<label>Facebook (link)</label>
												<input v-model.trim="proyecto.FACEBOOK" type="text" class="form-control">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Instagram (texto)</label>
												<input v-model.trim="proyecto.INSTAGRAM_TEXTO" type="text" class="form-control">
											</div>
											<div class="col-lg-6">
												<label>Instragram (link)</label>
												<input v-model.trim="proyecto.INSTAGRAM" type="text" class="form-control">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group">
											<div class="checkbox-inline">
												<label class="checkbox">
													<input v-model="proyecto.TIPO_MAIZ" type="checkbox" name="Checkboxes2"/>
													<span></span>
													Maíz nativo
												</label>
												<label class="checkbox">
													<input v-model="proyecto.ENTREGAS_DOMICILIO" type="checkbox" name="Checkboxes2"/>
													<span></span>
													Entregas a domiciclio
												</label>
												<label class="checkbox">
													<input v-model="proyecto.ENVIOS" type="checkbox" name="Checkboxes2"/>
													<span></span>
													Envíos
												</label>
											</div>
										</div>
										<!--end::Group-->
										<div class="separator separator-solid my-10"></div>
									</div>
								</div>
								<!--end::Row-->
						</div>
					</div>
					<!--end::Tab-->			
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!--end::Entry-->
	<!-- Modal-->
	<div class="modal fade" id="modal-foto-proyecto" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-foto-proyecto-label">Subir foto</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<!--begin::Group-->
					<div class="form-group row justify-content-center">
						<div class="col-6">
							<img v-bind:src="proyecto.IMAGEN_PRINCIPAL ? repo + '/' + proyecto.IMAGEN_PRINCIPAL : 'assets/media/clever/no-image.png'" class="img-fluid img-thumbnail mb-6 d-block mx-auto">
						</div>
						<div class="col-12">
							<div id="dropzone_foto_proyecto" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
								<div class="dropzone-msg dz-message needsclick">
									<h1 class="dropzone-msg-title">
										Tu foto aquí
									</h1> 
									<span class="dropzone-msg-desc">
										Arrastra aquí tu imagen o da click para buscarla <br>
											Solo una imágen
									</span>
								</div>
							</div>
						</div>
					</div>
					<!--end::Group-->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				</div>
			</div>
		</div>
	</div>
</div>