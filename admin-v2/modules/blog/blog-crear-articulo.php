<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak> 
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details--> 
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoArticulo" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo artículo
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar artículo
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoArticulo" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{form.TITULO_ARTICULO}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button v-if="!vistaNuevoArticulo" onclick="window.history.back();" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Redactar artículo">
                <i class="fas fa-pen-alt"></i>
            </button>
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoArticulo" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item"> 
								<a href="#" @click="guardar_articulo(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar</span>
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
								<a href="#" @click="editar_articulo(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_articulo(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_articulo(3)" class="navi-link">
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
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="articulo_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-8 my-2">
										<div class="mb-3">
											<label class="form-label">Titulo del artículo</label>
											<input class="form-control" v-on:blur="crear_permalink()" v-model="form.TITULO_ARTICULO">
										</div>
										<div class="mb-3">
											<label class="form-label">Categoría del artículo</label>
											<select class="form-control" v-model="form.CATEGORIA">
												<option v-for="categoria in categorias" :value="categoria.CATEGORIA">{{categoria.CATEGORIA}}</option>
											</select>
										</div>
										<div class="mb-3">
											<label class="form-label">Autor del artículo</label>
											<input class="form-control" v-model="form.AUTOR_ARTICULO">
										</div>
										<div class="mb-3">
											<label class="form-label">Permalink</label>
											<input class="form-control" v-model="form.PERMALINK" placeholder="Generado automaticamente" disabled>
										</div>
										<div class="form-group row mb-3">
											<div class="col-6">
												<label class="form-label">Estatus del artículo</label>
												<select class="form-control" v-model="form.STATUS">
													<option selected value="borrador">borrador</option>
													<option value="terminado">terminado</option>
													<option value="revisado">revisado</option>
													<option value="publicado">publicado</option>
												</select>
											</div>
											<div class="col-6">
												<label class="form-label">Fecha de publicación</label>
												<input type="date" class="form-control" v-model="form.FECHA_PUBLICACION" id="datepicker"  placeholder="Selecciona una fecha">
											</div>
										</div>
										<div class="mb-3">
											<label class="form-label">Etiquetas</label>
											<input v-model="etiquetas" placeholder="Colocar , para separar etiqueta" id="etiquetas" class="form-control form-control-lg form-control-solid" type="text">
										</div>
										<div class="mb-3">
											<label class="form-label">Resumen</label>
											<textarea rows="10" class="form-control" v-model="form.RESUMEN"></textarea>
										</div><br>

										<div class="form-group row">
											<div class="col-4">
												<center>Imagen larga<br><br>
													<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoArticulo || !imagen ? 'image-input-empty':'' ]" id="imagenL" style="background-image: url(assets/media/clever/no-image.png)">
														<div class="image-input-wrapper" id="image-wrapperL"></div>
														<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
															<i class="fa fa-pen icon-sm text-muted"></i>
															<input type="file" name="imagenL" accept=".png, .jpg, .jpeg">
															<input type="hidden" name="imagen_remove">
														</label>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
													</div>
												</center>
											</div>

											<div class="col-4">
												<center>Imagen mediana<br><br>
													<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoArticulo || !imagen ? 'image-input-empty':'' ]" id="imagenM" style="background-image: url(assets/media/clever/no-image.png)">
														<div class="image-input-wrapper" id="image-wrapperM"></div>
														<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
															<i class="fa fa-pen icon-sm text-muted"></i>
															<input type="file" name="imagenM" accept=".png, .jpg, .jpeg">
															<input type="hidden" name="imagen_remove">
														</label>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
													</div>
												</center>
											</div>

											<div class="col-4">
												<center>Imagen pequeña<br><br>
													<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoArticulo || !imagen ? 'image-input-empty':'' ]" id="imagenP" style="background-image: url(assets/media/clever/no-image.png)">
														<div class="image-input-wrapper" id="image-wrapperP"></div>
														<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
															<i class="fa fa-pen icon-sm text-muted"></i>
															<input type="file" name="imagenP" accept=".png, .jpg, .jpeg">
															<input type="hidden" name="imagen_remove">
														</label>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
													</div>
												</center>
											</div>
										</div>
										<div class="mb-3">
											<label class="form-label">Caption</label>
											<input class="form-control" v-model="form.CAPTION_IMAGEN">
										</div>
										<div class="mb-3">
											<label class="form-label">Alt text</label>
											<input class="form-control" v-model="form.ALT_IMAGEN">
										</div>
										<div class="mb-3">
											<label class="form-label">Link de la imagen</label>
											<input class="form-control" v-model="form.LINK_IMAGEN">
										</div>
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

<?= $_REQUEST['id_articulo'] ? '<script>var id = '.$_REQUEST['id_articulo'].'</script>' : '<script>var id = null </script>'?>; 
