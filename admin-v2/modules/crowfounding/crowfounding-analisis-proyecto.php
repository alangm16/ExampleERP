<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>

<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Análisis
				</h5>
                <!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" v-cloak id="kt_subheader_total">{{nombre_proyecto}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
                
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
								<a class="nav-link" href="./?view=crowfounding-editar-proyecto&menu=crowfounding-editar-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="flaticon-edit-1"></i>
									</span>
									<span class="nav-text font-size-lg">Datos generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-fotos-proyecto&menu=crowfounding-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-images"></i>
									</span>
									<span class="nav-text font-size-lg">Galería de Fotos</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=crowfounding-inversionistas-proyecto&menu=crowfounding-categorias-proyecto&id=<?= $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-tags"></i>
									</span>
									<span class="nav-text font-size-lg">Inversionistas</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-archivos-proyecto&menu=crowfounding-archivos-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-file-alt"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Archivos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-noticias-proyecto&menu=crowfounding-noticias-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-newspaper"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Noticias</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link active" href="#analisis-proyecto">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Análisis</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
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
					<div class="tab-pane show active px-7" id="analisis-proyecto" role="tabpanel">
						<div class="card-body">
                            <div class="accordion accordion-toggle-arrow" id="accordion_indicadores_principales">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title" data-toggle="collapse" data-target='#id_indicadores_principales' >
                                            Indicadores principales
                                        </div>
                                    </div>
                                    <div id='id_indicadores_principales'  class="collapse" data-parent='#accordion_indicadores_principales'>
                                        <div class="card-body">
											<div class="d-flex justify-content-end" style="border-bottom: 1px solid #eaeaea; border-top: 1px solid #eaeaea; padding-top: 5px; padding-bottom: 6px;">
												<button class="btn btn-primary" @click="add('indicadores_principales', '-1')">
													Añadir sección
												</button>
											</div>
											<section v-for="seccion in secciones.indicadores_principales" style="border-bottom: 1px solid #eaeaea; margin-bottom: 30px" class="d-flex flex-row pt-3 pb-5 align-items-center">
												<div class="col-11">
													<div v-if="seccion.TIPO == 'imagen'">
														<div class="d-flex justify-content-center">
															<label style="margin-bottom: 0px;">Imagen</label>
														</div>
														<div class="d-flex justify-content-center mb-5">
															<img src='assets/media/clever/no-image.png' style="width: 40%; aspect-ratio: 16/12; object-fit: contain;" class="img-thumbnail mt-5" v-bind:id="`img-${seccion.ID}`">
														</div>
														<div class="d-flex justify-content-center mb-5">
															<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
																<i class="fas fa-upload" style="color: blue;"></i>
																<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimg-${seccion.ID}`" accept=".png, .jpg, .jpeg">
															</label>
														</div>
													</div>

													<textarea v-if="seccion.TIPO == 'texto'" class="editor" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE"></textarea>

													<div v-if="seccion.TIPO == 'mapa'">
                                                        <div class="d-flex justify-content-center">
                                                            <label>Mapa de Ubicación</label>
                                                        </div>
														<div class="d-flex justify-content-center mb-5">
                                                            <textarea v-bind:id="`txt-${seccion.ID}`" :rows="parseInt((seccion.VALUE.length/65) + 1)" class="form-control" v-model="seccion.VALUE"></textarea>
                                                        </div>
                                                    </div>
												</div>
												<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="add('indicadores_principales', seccion.ID)">
														<i class="fas fa-plus"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('arriba', seccion.ID)">
														<i class="fas fa-chevron-up"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('abajo', seccion.ID)">
														<i class="fas fa-chevron-down"></i>
													</a>
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="save(seccion.ID, 'indicadores_principales')">
														<i class="far fa-save"></i>
													</a>
													<a class="btn btn-transparent-danger btn-hover-danger btn-icon mb-1" @click="remove(seccion.ID)">
														<i class="far fa-trash-alt"></i>
													</a>
												</div>
											</section>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion accordion-toggle-arrow" id="accordion_puntos_atractivos">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title" data-toggle="collapse" data-target='#id_puntos_atractivos' >
                                            Puntos atractivos
                                        </div>
                                    </div>
                                    <div id='id_puntos_atractivos'  class="collapse" data-parent='#accordion_puntos_atractivos'>
                                        <div class="card-body">
											<div class="d-flex justify-content-end" style="border-bottom: 1px solid #eaeaea; border-top: 1px solid #eaeaea; padding-top: 5px; padding-bottom: 6px;">
												<button class="btn btn-primary" @click="add('puntos_atractivos', '-1')">
													Añadir sección
												</button>
											</div>
											<section v-for="seccion in secciones.puntos_atractivos" style="border-bottom: 1px solid #eaeaea; margin-bottom: 30px" class="d-flex flex-row pt-3 pb-5 align-items-center">
												<div class="col-11">
													<div v-if="seccion.TIPO == 'imagen'">
														<div class="d-flex justify-content-center">
															<label style="margin-bottom: 0px;">Imagen</label>
														</div>
														<div class="d-flex justify-content-center mb-5">
															<img src='assets/media/clever/no-image.png' style="width: 40%; aspect-ratio: 16/12; object-fit: contain;" class="img-thumbnail mt-5" v-bind:id="`img-${seccion.ID}`">
														</div>
														<div class="d-flex justify-content-center mb-5">
															<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
																<i class="fas fa-upload" style="color: blue;"></i>
																<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimg-${seccion.ID}`" accept=".png, .jpg, .jpeg">
															</label>
														</div>
													</div>

													<textarea v-if="seccion.TIPO == 'texto'" class="editor" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE"></textarea>

													<div v-if="seccion.TIPO == 'mapa'">
                                                        <div class="d-flex justify-content-center">
                                                            <label>Mapa de Ubicación</label>
                                                        </div>
														<div class="d-flex justify-content-center mb-5">
                                                            <textarea v-bind:id="`txt-${seccion.ID}`" :rows="parseInt((seccion.VALUE.length/65) + 1)" class="form-control" v-model="seccion.VALUE"></textarea>
                                                        </div>
                                                    </div>
												</div>
												<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="add('puntos_atractivos', seccion.ID)">
														<i class="fas fa-plus"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('arriba', seccion.ID)">
														<i class="fas fa-chevron-up"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('abajo', seccion.ID)">
														<i class="fas fa-chevron-down"></i>
													</a>
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="save(seccion.ID, 'puntos_atractivos')">
														<i class="far fa-save"></i>
													</a>
													<a class="btn btn-transparent-danger btn-hover-danger btn-icon mb-1" @click="remove(seccion.ID)">
														<i class="far fa-trash-alt"></i>
													</a>
												</div>
											</section>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion accordion-toggle-arrow" id="accordion_resumen">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title" data-toggle="collapse" data-target='#id_resumen' >
                                            Resumen
                                        </div>
                                    </div>
                                    <div id='id_resumen'  class="collapse" data-parent='#accordion_resumen'>
                                        <div class="card-body">
											<div class="d-flex justify-content-end" style="border-bottom: 1px solid #eaeaea; border-top: 1px solid #eaeaea; padding-top: 5px; padding-bottom: 6px;">
												<button class="btn btn-primary" @click="add('resumen', '-1')">
													Añadir sección
												</button>
											</div>
											<section v-for="seccion in secciones.resumen" style="border-bottom: 1px solid #eaeaea; margin-bottom: 30px" class="d-flex flex-row pt-3 pb-5 align-items-center">
												<div class="col-11">
													<div v-if="seccion.TIPO == 'imagen'">
														<div class="d-flex justify-content-center">
															<label style="margin-bottom: 0px;">Imagen</label>
														</div>
														<div class="d-flex justify-content-center mb-5">
															<img src='assets/media/clever/no-image.png' style="width: 40%; aspect-ratio: 16/12; object-fit: contain;" class="img-thumbnail mt-5" v-bind:id="`img-${seccion.ID}`">
														</div>
														<div class="d-flex justify-content-center mb-5">
															<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
																<i class="fas fa-upload" style="color: blue;"></i>
																<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimg-${seccion.ID}`" accept=".png, .jpg, .jpeg">
															</label>
														</div>
													</div>

													<textarea v-if="seccion.TIPO == 'texto'" class="editor" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE"></textarea>

													<div v-if="seccion.TIPO == 'mapa'">
                                                        <div class="d-flex justify-content-center">
                                                            <label>Mapa de Ubicación</label>
                                                        </div>
														<div class="d-flex justify-content-center mb-5">
                                                            <textarea v-bind:id="`txt-${seccion.ID}`" :rows="parseInt((seccion.VALUE.length/65) + 1)" class="form-control" v-model="seccion.VALUE"></textarea>
                                                        </div>
                                                    </div>
												</div>
												<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="add('resumen', seccion.ID)">
														<i class="fas fa-plus"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('arriba', seccion.ID)">
														<i class="fas fa-chevron-up"></i>
													</a>
													<a class="btn btn-transparent-info btn-hover-secondary btn-icon mb-1" @click="move('abajo', seccion.ID)">
														<i class="fas fa-chevron-down"></i>
													</a>
													<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="save(seccion.ID, 'resumen')">
														<i class="far fa-save"></i>
													</a>
													<a class="btn btn-transparent-danger btn-hover-danger btn-icon mb-1" @click="remove(seccion.ID)">
														<i class="far fa-trash-alt"></i>
													</a>
												</div>
											</section>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    <!--begin::Modal Add Section-->
	<div class="modal fade" id="modal-add-section">
		<div class="modal-dialog modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					Agregar sección
				</h5>
			</div>

			<div class="modal-body">
				<label>Tipo </label>
				<select class="form-control" v-model='add_type'>
					<option value="texto">Texto</option>
					<option value="imagen">Imagen</option>
					<option value="mapa">Mapa de Ubicación</option>
				</select>
			</div>

			<div class="modal-footer">
				<button class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					Cancelar
				</button>

				<button class="btn btn-primary" @click="insert()">
					Agregar sección
				</button>
			</div>
		</div>
	</div>
	<!--end::Modal Add Section-->
</div>