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
								<a class="nav-link" href="./?view=crowfounding-fotos-proyecto&menu=crowfounding-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-inversionistas-proyecto&menu=crowfounding-categorias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Inversionistas</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
                            <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-archivos-proyecto&menu=crowfounding-archivos-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-file-alt"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Archivos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-noticias-proyecto&menu=crowfounding-noticias-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-newspaper"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Noticias</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-analisis-proyecto&menu=crowfounding-analisis-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Análisis</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-detalles-proyecto&menu=crowfounding-detalles-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Detalles</span>
                                </a>
                            </li>
                            <!--end::Item-->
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
									<div class="col-xl-1"></div>
									<div class="col-xl-6 my-2">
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
												<input v-model.trim="proyecto.NOMBRE" v-on:blur="generar_permalink" type="text" class="form-control" id="nombre">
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
												<label for="inversion">Inversión total</label>
												<input v-model.trim="proyecto.INVERSION_TOTAL" type="text" class="form-control txt-moneda" @keyup="proyecto.INVERSION_TOTAL = this.event.target.value;" id="inversion">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-4">
												<label for="deuda">Deuda</label>
												<input v-model.trim="proyecto.DEUDA" type="text" class="form-control txt-porcentaje" @keyup="proyecto.DEUDA = this.event.target.value;" id="deuda">
											</div>
											<div class="col-lg-4">
												<label for="capital">Capital</label>
												<input v-model.trim="proyecto.CAPITAL" type="text" class="form-control txt-porcentaje" @keyup="proyecto.CAPITAL = this.event.target.value;" id="capital">
											</div>
											<div class="col-lg-4">
												<label for="meses">Meses</label>
												<input v-model="proyecto.MESES" type="text" class="form-control txt-numero" @keyup="proyecto.MESES = this.event.target.value;" id="meses" value="1">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label for="tickets_deuda">Tickets deuda</label>
												<input v-model.trim="proyecto.TICKETS_DEUDA" type="text" class="form-control" id="tickets_deuda">
											</div>
											<div class="col-lg-6">
												<label for="tickets_capital">Tickets capital</label>
												<input v-model.trim="proyecto.TICKETS_CAPITAL" type="text" class="form-control" id="tickets_capital">
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label for="">TIR aunual estimado</label>
											</div>
											<div class="col-lg-4">
												<label for="pesimista">Pesimista</label>
												<input v-model.trim="proyecto.PESIMISTA" type="text" class="form-control txt-porcentaje" @keyup="proyecto.PESIMISTA = this.event.target.value;" id="pesimista">
											</div>
											<div class="col-lg-4">
												<label for="base">Base</label>
												<input v-model.trim="proyecto.BASE" type="text" class="form-control txt-porcentaje" @keyup="proyecto.BASE = this.event.target.value;" id="base">
											</div>
											<div class="col-lg-4">
												<label for="optimista">Optimista</label>
												<input v-model="proyecto.OPTIMISTA" type="text" class="form-control txt-porcentaje" @keyup="proyecto.OPTIMISTA = this.event.target.value;" id="optimista" value="1">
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
                                        		<label for="colorHeader" class="">Color</label>
                                        		<input class="form-control" type="color" v-model.trim="proyecto.COLOR">
											</div>
                                    	</div>
                                    	<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Descripción</label>
												<textarea v-model.trim="proyecto.DESCRIPCION" class="form-control" id="textarea_descripcion" rows="6" placeholder="Escribe un resumen del proyecto"></textarea>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Características</label>
												<textarea v-model.trim="proyecto.CARACTERISTICAS" class="form-control" id="textarea_caracteristicas" rows="6" placeholder="Describe las características del proyecto"></textarea>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Plazo estimado</label>
												<div class='input-group' id='kt_daterangepicker_2'>
													<input type='text' class="form-control" readonly placeholder="Elije un rango de fecha"/>
													<div class="input-group-append">
														<span class="input-group-text"><i class="la la-calendar-check-o"></i></span>
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Campaña de Fondeo</label>
												<div class='input-group' id='kt_daterangepicker_3'>
													<input type='text' class="form-control" readonly placeholder="Elije un rango de fecha"/>
													<div class="input-group-append">
														<span class="input-group-text"><i class="la la-calendar-check-o"></i></span>
													</div>
												</div>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-lg-6">
												<label>Inversionistas enlistados</label>
												<input v-model.trim="proyecto.INVERSIONISTAS_ENLISTADOS" type="text" class="form-control">
											</div>
											<div class="col-lg-6">
												<label>Cápital recaudado</label>
												<input v-model.trim="proyecto.CAPITAL_RECAUDADO" type="text" class="form-control txt-moneda" @keyup="proyecto.CAPITAL_RECAUDADO = this.event.target.value;" id="recaudado">
											</div>
										</div>
										<!--end::Group-->
										<div class="separator separator-solid my-10"></div>
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Comentarios</label>
												<textarea v-model.trim="proyecto.COMENTARIOS" class="form-control" id="textarea_comentarios" rows="3" placeholder="Describe los comentarios del proyecto"></textarea>
											</div>
										</div>
										<!--end::Group-->
										<!--begin::Group-->
										<div class="form-group row">
											<div class="col-12">
												<label>Actualizaciones</label>
												<textarea v-model.trim="proyecto.ACTUALIZACIONES" class="form-control" id="textarea_actualizaciones" rows="3" placeholder="Describe las actualizaciones del proyecto"></textarea>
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