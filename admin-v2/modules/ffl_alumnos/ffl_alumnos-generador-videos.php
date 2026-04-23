<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Open+Sans:wght@400;700&family=Montserrat:wght@400;700&family=Poppins:wght@400;700&family=Lato:wght@400;700&family=Nunito:wght@400;700&family=Dancing+Script:wght@400;700&family=Pacifico&family=Fredoka+One&family=Righteous&family=Luckiest+Guy&family=Bungee&display=swap" rel="stylesheet">

<div class="subheader py-2 py-lg-4 subheader-solid">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();"
				class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
				data-placement="top" data-original-title="Regresar"><i class="far fa-caret-square-left"></i></a>
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Generador de videos e imágenes</h6>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
	style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid" v-cloak>
			<div class="card card-custom">
				<div class="card-body">
						<div class="wizard wizard-3 d-flex justify-content-center mb-10" data-wizard-state="step-first">
							<div class="wizard-nav">
								<div class="wizard-steps d-flex flex-column flex-sm-row">
									<div class="wizard-step flex-grow-1" :class="{'current': current_step === 1, 'completed': current_step > 1}" data-wizard-type="step">
										<div class="wizard-wrapper pr-lg-7 pr-5">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">1</span>
											</div>
											<div class="wizard-label mr-3">
												<h3 class="wizard-title">Plantilla</h3>
											</div>
											<span class="svg-icon">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24"></polygon>
														<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1"></rect>
														<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
													</g>
												</svg>
											</span>
										</div>
									</div>
									<div class="wizard-step flex-grow-1" :class="{'current': current_step === 2, 'completed': current_step > 2}" data-wizard-type="step">
										<div class="wizard-wrapper pr-lg-7 pr-5">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">2</span>
											</div>
											<div class="wizard-label mr-3">
												<h3 class="wizard-title">Configuración</h3>
											</div>
											<span class="svg-icon">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24"></polygon>
														<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1"></rect>
														<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
													</g>
												</svg>
											</span>
										</div>
									</div>
									<div class="wizard-step flex-grow-1" :class="{'current': current_step === 3, 'completed': current_step > 3}" data-wizard-type="step">
										<div class="wizard-wrapper pr-lg-7 pr-5">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">3</span>
											</div>
											<div class="wizard-label mr-3">
												<h3 class="wizard-title">Personalización</h3>
											</div>
											<span class="svg-icon">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24"></polygon>
														<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1"></rect>
														<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
													</g>
												</svg>
											</span>
										</div>
									</div>
									<div class="wizard-step flex-grow-1" :class="{'current': current_step === 4, 'completed': current_step > 4}" data-wizard-type="step">
										<div class="wizard-wrapper pr-lg-7 pr-5">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">4</span>
											</div>
											<div class="wizard-label mr-3">
												<h3 class="wizard-title">Generación</h3>
											</div>
											<span class="svg-icon">
												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
														<polygon points="0 0 24 0 24 24 0 24"></polygon>
														<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1"></rect>
														<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)"></path>
													</g>
												</svg>
											</span>
										</div>
									</div>
									<div class="wizard-step flex-grow-1" :class="{'current': current_step === 5, 'completed': current_step > 5}" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">5</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Descargar</h3>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- PASO 1: Plantilla-->
						<div v-show="current_step === 1" class="wizard-step-content">
							<div class="row">
								<div class="col-12 text-center mb-5">
									<h3 class="mb-3">Elige el tipo de medio que vas a crear</h3>
									<p class="text-muted">Selecciona una imagen o video para empezar</p>
								</div>
							</div>

							<!-- Advertencia para Firefox solo en videos -->
							<div v-if="tipo_medio_seleccionado === 'VIDEO'" class="alert alert-info mb-4 d-none" id="firefox-warning">
								<div class="d-flex align-items-center">
									<i class="fas fa-info-circle text-primary mr-3"></i>
									<div>
										<strong>Tip:</strong> Para una mejor experiencia con videos, te recomendamos usar <strong>Chrome</strong>.
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-body p-5">
											<div class="d-flex justify-content-between align-items-center mb-4">
												<div>
													<h5 class="mb-3 font-weight-bold">Tus medios</h5>
													<div class="btn-group" role="group">
														<button type="button" class="btn" :class="tipo_medio_seleccionado === 'IMAGEN' ? 'btn-primary' : 'btn-light-primary'" @click="cambiar_tipo_medio('IMAGEN')">
															<i class="far fa-image mr-2"></i>Imágenes
														</button>
														<button type="button" class="btn" :class="tipo_medio_seleccionado === 'VIDEO' ? 'btn-primary' : 'btn-light-primary'" @click="cambiar_tipo_medio('VIDEO')">
															<i class="fas fa-video mr-2"></i>Videos
														</button>
													</div>
												</div>
												<button class="btn btn-primary" @click="iniciar_subida_plantilla">
													<i class="fas fa-plus mr-2"></i>Agregar {{tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imágenes'}}
												</button>
											</div>

											<div v-if="cargando_plantillas" class="text-center py-5">
												<div class="spinner-border text-primary mb-3"></div>
												<p class="text-muted">Cargando plantillas...</p>
											</div>

											<div v-else-if="plantillas_disponibles.length === 0" class="text-center py-5">
												<i class="fas fa-3x text-muted mb-3" :class="tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image'"></i>
												<h5 class="text-muted">No hay {{tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes'}} disponibles</h5>
												<p class="text-muted">Haz clic en "Agregar" para subir tu primera plantilla</p>
											</div>

											<div v-else class="row">
												<div class="col-lg-3 col-md-4 col-sm-6 mb-4" v-for="plantilla in plantillas_disponibles"
													:key="plantilla.ID">
													<div class="card h-100 template-card"
														:class="{'selected': plantilla_seleccionada.ID === plantilla.ID}">
														<div class="card-body d-flex flex-column p-3">
															<div class="template-video-container mb-3">
																<video v-if="tipo_medio_seleccionado === 'VIDEO' && plantilla.ARCHIVO" :src="get_video_url(plantilla.ARCHIVO)" controls
																	class="template-video" @click.stop></video>
																<img v-else-if="tipo_medio_seleccionado === 'IMAGEN' && plantilla.ARCHIVO" :src="get_video_url(plantilla.ARCHIVO)"
																	class="template-video" style="object-fit: contain; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.15));" />
																<div v-else class="template-placeholder d-flex align-items-center justify-content-center">
																	<i class="fas fa-2x text-muted" :class="tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image'"></i>
																</div>
															</div>

														<div class="template-info flex-grow-1 d-flex flex-column">
															<h6 class="template-title card-title mb-2">{{plantilla.NOMBRE_ARCHIVO}}</h6>
															<div class="template-meta mb-3 d-flex flex-column">
																<div class="meta-item d-flex align-items-center">
																	<i class="fas fa-layer-group text-muted"></i>
																	<span class="text-capitalize">{{plantilla.CATEGORIA}}</span>
																</div>
																<div class="meta-item d-flex align-items-center">
																	<i class="fas fa-save text-muted"></i>
																	<span>{{plantilla.PESO_ARCHIVO}}</span>
																</div>
															</div>

													<div class="mt-auto">
														<div class="d-flex" style="gap: 0.5rem;">
															<button class="btn btn-sm flex-grow-1"
																:class="plantilla_seleccionada.ID === plantilla.ID ? 'btn-primary' : 'btn-outline-primary'"
																@click="seleccionar_plantilla(plantilla)">
																<i class="fas mr-1"
																	:class="plantilla_seleccionada.ID === plantilla.ID ? 'fa-check' : 'fa-plus'"></i>
																{{plantilla_seleccionada.ID === plantilla.ID ? 'Seleccionada' : 'Seleccionar'}}
															</button>
															<button class="btn btn-sm btn-outline-danger" 
																@click="eliminar_plantilla_confirmacion(plantilla)"
																title="Eliminar plantilla">
																<i class="fas fa-trash"></i>
															</button>
														</div>
													</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="text-center mt-5">
								<button class="btn btn-primary btn-lg px-5" @click="next_step" :disabled="!plantilla_seleccionada.ID">
									Continuar <i class="fas fa-arrow-right ml-2"></i>
								</button>
							</div>
						</div>
						<!-- PASO 2: Configuracion -->
						<div v-show="current_step === 2" class="wizard-step-content">
							<div class="text-center mb-5">
								<h3 class="mb-3 font-weight-bold" style="color: #181C32;">¿Cuántos {{tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes'}} vas a generar?</h3>
								<p class="text-muted" style="font-size: 15px;">Elige si necesitas {{tipo_medio_seleccionado === 'VIDEO' ? 'un video' : 'una imagen'}} o varios</p>
							</div>

							<div class="row justify-content-center">
								<div class="col-md-5 mb-4">
									<div class="option-card" :class="{ 'option-card-active': single_name_box_active }" @click="activate_single_name_box">
										<div class="option-card-body">
											<div class="option-icon mb-3">
												<i class="fas fa-3x text-primary" :class="tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image'"></i>
											</div>
											<h5 class="option-title mb-2">Un solo nombre</h5>
											<p class="option-description">Genera {{tipo_medio_seleccionado === 'VIDEO' ? 'un video' : 'una imagen'}} personalizado para un alumno específico</p>
										</div>

										<div v-if="single_name_box_active" class="option-form-expanded">
											<div class="mb-3">
												<label class="form-label font-weight-bold text-dark mb-2">
													<i class="fas fa-pencil-alt text-primary mr-2"></i>Escribe el texto
												</label>
												<input type="text" v-model="text_template" @input="handle_single_name_input" class="form-control form-control-lg" placeholder="escribe aquí el nombre" maxlength="50" @click.stop>
												<small class="form-text text-muted">{{text_template.length}}/50 caracteres</small>
											</div>
											<div class="alert d-flex align-items-center mb-0" style="background-color: #E3F2FD; border: 1px solid #90CAF9; color: #1565C0;">
												<i class="fas fa-info-circle mr-2" style="color: #1565C0;"></i>
												<small class="mb-0"><strong>Tip:</strong> Escribe el texto que aparecerá en {{tipo_medio_seleccionado === 'VIDEO' ? 'el video' : 'la imagen'}} (máximo 50 caracteres)</small>
											</div>
										</div>
									</div>
								</div>

							<div class="col-md-5 mb-4">
								<div class="option-card" :class="{ 'option-card-active': csv_upload_box_active }" @click="activate_csv_box">
									<div class="option-card-body">
										<div class="option-icon mb-3">
											<i class="fas fa-upload fa-3x text-primary"></i>
										</div>
											<h5 class="option-title mb-2">Varios nombres (CSV)</h5>
											<p class="option-description">Genera {{tipo_medio_seleccionado === 'VIDEO' ? 'múltiples videos' : 'múltiples imágenes'}} usando un archivo con lista de nombres</p>
									</div>

									<div v-if="csv_upload_box_active" class="option-form-expanded">
										<div class="mb-3">
											<label class="form-label font-weight-bold text-dark mb-3">
												<i class="fas fa-cloud-upload-alt text-primary mr-2"></i>Sube tu archivo CSV
											</label>
											<div id="dropzone-csv-alumnos" class="dropzone dropzone-default dropzone-primary" @click.stop>
												<div class="dropzone-msg dz-message needsclick">
													<h3 class="dropzone-msg-title">
														<i class="fas fa-file-csv fa-3x text-primary mb-3"></i><br>
														Arrastra tu CSV aquí
													</h3>
													<span class="dropzone-msg-desc">o haz clic para seleccionar (Máx. 10MB)</span>
												</div>
											</div>
											<div v-if="csv_file_info.nombre" class="mt-3 p-3 bg-light-success rounded">
												<div class="d-flex align-items-center justify-content-between">
													<div class="d-flex align-items-center">
														<i class="fas fa-check-circle fa-2x text-success mr-3"></i>
														<div>
															<p class="mb-0 font-weight-bold">{{csv_file_info.nombre}}</p>
															<small class="text-muted">{{csv_file_info.peso}} • {{csv_file_info.total_registros}} registro(s)</small>
														</div>
													</div>
													<button class="btn btn-sm btn-light-danger" @click.stop="limpiar_csv">
														<i class="fas fa-trash"></i>
													</button>
												</div>
											</div>
										</div>
										<div class="alert d-flex align-items-center mb-0" style="background-color: #E3F2FD; border: 1px solid #90CAF9; color: #1565C0;">
											<i class="fas fa-lightbulb mr-2" style="color: #1565C0;"></i>
											<small class="mb-0">
												<strong>Formato CSV:</strong> Debe contener una columna con el encabezado "Nombre" o simplemente la lista de nombres (un nombre por línea)
											</small>
										</div>
									</div>
								</div>
							</div>
							</div>

							<div class="text-center mt-4">
								<button class="btn btn-light-primary btn-lg px-4 mr-3" @click="prev_step">
									<i class="fas fa-arrow-left mr-2"></i>Anterior
								</button>
								<button class="btn btn-primary btn-lg px-5" @click="next_step" :disabled="!people_data || people_data.length === 0">
									Continuar <i class="fas fa-arrow-right ml-2"></i>
								</button>
							</div>
						</div>
						<!-- PASO 4: Personalizacion Videos -->
						<div v-show="current_step === 3" class="wizard-step-content">
							<div class="row">
								<div class="col-12">
									<h3 class="mb-4 text-center">Personaliza el texto de tu {{tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen'}}</h3>
									<p class="text-center text-muted mb-5">Ajusta el texto que aparecerá en {{tipo_medio_seleccionado === 'VIDEO' ? 'el video' : 'la imagen'}} y ve cómo se verá</p>
								</div>
							</div>

							<div class="row">
								<div class="col-md-8">
									<div class="card h-100">
										<div class="card-header text-center">
											<h5 class="mb-0">
												<i class="fas fa-eye text-primary mr-2"></i>
												Vista previa {{tipo_medio_seleccionado === 'VIDEO' ? 'del video' : 'de la imagen'}}
											</h5>
										</div>
										<div class="card-body d-flex flex-column">
											<div class="alert alert-primary mb-3" id="video_status">
												<div id="video_status_text">Selecciona una plantilla de {{tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen'}} para comenzar</div>
											</div>
											<div class="video-container position-relative bg-dark rounded mb-3" style="aspect-ratio: 16/9;">
												<video v-if="tipo_medio_seleccionado === 'VIDEO'" id="preview_video" controls class="w-100 h-100 rounded" style="object-fit: contain;"></video>
												<img v-else id="preview_image" class="w-100 h-100 rounded" style="object-fit: contain;" />
												<div class="name-overlay position-absolute text-white text-center" id="name_overlay"
													style="top: 48%; left: 50%; transform: translate(-50%, -50%); font-weight: bold; pointer-events: none; z-index: 10; white-space: nowrap;">
													Feliz cumpleaños, Juan!
												</div>
												<div class="texto-breve-overlay position-absolute text-white text-center" id="texto_breve_overlay"
													style="top: 20%; left: 50%; transform: translate(-50%, -50%); font-weight: bold; pointer-events: none; z-index: 10; white-space: nowrap; display: none;">
													Texto breve independiente
												</div>
												<div id="video_loading_spinner" class="position-absolute"
													style="top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 15; display: none;">
													<div class="spinner-border text-primary" role="status">
														<span class="sr-only">Cargando...</span>
													</div>
													<div class="text-white mt-2">Cargando video...</div>
												</div>
											</div>
											<div class="text-center mb-auto">
												<small class="text-muted">Vista previa del texto en {{tipo_medio_seleccionado === 'VIDEO' ? 'el video' : 'la imagen'}}</small>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card h-100">
										<div class="card-header text-center">
											<h5 class="mb-0">
												<i class="fas fa-cog text-primary mr-2"></i>
												Configuración del texto
											</h5>
										</div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-6 mb-3">
													<label class="font-weight-bold">Tamaño de letra</label>
													<div class="d-flex align-items-center">
														<input type="range" v-model="font_size" min="20" max="200" 
															@input="forzar_actualizacion_overlay()" class="form-control-range flex-grow-1 mr-3">
														<span class="badge badge-primary">{{font_size}}px</span>
													</div>
												</div>
												<div class="col-md-6 mb-3">
													<label class="font-weight-bold">Tipo de letra</label>
													<select v-model="font_family" @change="forzar_actualizacion_overlay()" class="form-control" style="background-color: #F5F8FA;">
														<optgroup label="Fuentes simples">
															<option value="Arial">Arial</option>
															<option value="Verdana">Verdana</option>
															<option value="Georgia">Georgia</option>
															<option value="Impact">Impact</option>
															<option value="'Times New Roman'">Times New Roman</option>
															<option value="'Comic Sans MS'">Comic Sans MS</option>
														</optgroup>
														<optgroup label="Fuentes modernas">
															<option value="'Roboto'">Roboto</option>
															<option value="'Open Sans'">Open Sans</option>
															<option value="'Montserrat'">Montserrat</option>
															<option value="'Poppins'">Poppins</option>
															<option value="'Lato'">Lato</option>
															<option value="'Nunito'">Nunito</option>
														</optgroup>
														<optgroup label="Fuentes decorativas">
															<option value="'Dancing Script'">Dancing Script</option>
															<option value="'Pacifico'">Pacifico</option>
															<option value="'Fredoka One'">Fredoka One</option>
															<option value="'Righteous'">Righteous</option>
															<option value="'Luckiest Guy'">Luckiest Guy</option>
															<option value="'Bungee'">Bungee</option>
														</optgroup>
													</select>
												</div>
												<div class="advanced-config-container mt-4">
													<div class="advanced-config-button" :class="{ 'expanded': show_advanced_options }">
														<div class="button-content" @click="toggle_advanced_options">
															<i class="fas fa-sliders-h"></i>
															<span>Configuración avanzada</span>
															<i class="fas" :class="show_advanced_options ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
														</div>
														<div v-show="show_advanced_options" class="advanced-options-content">
															<div class="row">
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Color de letra</label>
																	<div class="d-flex align-items-center">
																		<input type="color" v-model="font_color" 
																			@input="forzar_actualizacion_overlay()" class="form-control color-input mr-3" style="width: 60px;">
																		<input type="text" v-model="font_color" class="form-control" placeholder="#FFFFFF">
																	</div>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Posición vertical</label>
																	<div class="d-flex align-items-center">
																		<input type="range" v-model="text_position" min="0" max="100" 
																			@input="forzar_actualizacion_overlay()" class="form-control-range flex-grow-1 mr-3">
																		<span class="badge badge-primary">{{text_position}}%</span>
																	</div>
																</div>
																<div v-if="tipo_medio_seleccionado === 'VIDEO'" class="col-md-6 mb-3">
																	<label class="font-weight-bold">Duración de visualización del nombre (segundos)</label>
																	<input type="number" v-model="duration" min="0" step="0.1"
																		placeholder="0 = video completo" class="form-control">
																	<small class="text-muted">0 = se muestra durante todo el video</small>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Posición horizontal</label>
																	<div class="d-flex align-items-center">
																		<input type="range" v-model="text_position_horizontal" min="0" max="100" 
																			@input="forzar_actualizacion_overlay()" class="form-control-range flex-grow-1 mr-3">
																		<span class="badge badge-primary">{{text_position_horizontal}}%</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="advanced-config-container mt-3">
													<div class="advanced-config-button" :class="{ 'expanded': show_texto_breve_config }">
														<div class="button-content" @click="toggle_texto_breve_config">
															<i class="fas fa-font"></i>
															<span>Configuración del texto adicional</span>
															<i class="fas" :class="show_texto_breve_config ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
														</div>
														<div v-show="show_texto_breve_config" class="advanced-options-content">
															<div class="row">
																<div class="col-12 mb-3">
																	<label class="font-weight-bold">Texto adicional</label>
																	<textarea v-model="texto_breve" class="form-control form-control-lg" placeholder="Escribe aquí tu texto adicional" maxlength="100" rows="3" style="resize: vertical; min-height: 80px;"></textarea>
																	<small class="form-text text-muted">{{texto_breve.length}}/100 caracteres</small>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Tamaño del letra</label>
																	<div class="d-flex align-items-center">
																		<input type="range" v-model="texto_breve_font_size" min="10" max="150"
																			class="form-control-range flex-grow-1 mr-3">
																		<span class="badge badge-primary">{{texto_breve_font_size}}px</span>
																	</div>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Tipo de letra</label>
																	<select v-model="texto_breve_font_family" class="form-control" style="background-color: #F5F8FA;">
																		<optgroup label="Fuentes simples">
																			<option value="Arial">Arial</option>
																			<option value="Verdana">Verdana</option>
																			<option value="Georgia">Georgia</option>
																			<option value="Impact">Impact</option>
																			<option value="'Times New Roman'">Times New Roman</option>
																			<option value="'Comic Sans MS'">Comic Sans MS</option>
																		</optgroup>
																		<optgroup label="Fuentes modernas">
																			<option value="'Roboto'">Roboto</option>
																			<option value="'Open Sans'">Open Sans</option>
																			<option value="'Montserrat'">Montserrat</option>
																			<option value="'Poppins'">Poppins</option>
																			<option value="'Lato'">Lato</option>
																			<option value="'Nunito'">Nunito</option>
																		</optgroup>
																		<optgroup label="Fuentes decorativas">
																			<option value="'Dancing Script'">Dancing Script</option>
																			<option value="'Pacifico'">Pacifico</option>
																			<option value="'Fredoka One'">Fredoka One</option>
																			<option value="'Righteous'">Righteous</option>
																			<option value="'Luckiest Guy'">Luckiest Guy</option>
																			<option value="'Bungee'">Bungee</option>
																		</optgroup>
																	</select>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Color de letra</label>
																	<div class="d-flex align-items-center">
																		<input type="color" v-model="texto_breve_font_color"
																			class="form-control color-input mr-3" style="width: 60px;">
																		<input type="text" v-model="texto_breve_font_color" class="form-control" placeholder="#FFFFFF">
																	</div>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Posición vertical</label>
																	<div class="d-flex align-items-center">
																		<input type="range" v-model="texto_breve_position" min="0" max="100"
																			class="form-control-range flex-grow-1 mr-3">
																		<span class="badge badge-primary">{{texto_breve_position}}%</span>
																	</div>
																</div>
																<div class="col-md-6 mb-3">
																	<label class="font-weight-bold">Posición horizontal</label>
																	<div class="d-flex align-items-center">
																		<input type="range" v-model="texto_breve_position_horizontal" min="0" max="100"
																			class="form-control-range flex-grow-1 mr-3">
																		<span class="badge badge-primary">{{texto_breve_position_horizontal}}%</span>
																	</div>
																</div>
																<div v-if="tipo_medio_seleccionado === 'VIDEO'" class="col-md-6 mb-3">
																	<label class="font-weight-bold">Duración de visualización del texto (segundos)</label>
																	<input type="number" v-model="texto_breve_duration" min="0" step="0.1"
																		placeholder="0 = video completo" class="form-control">
																	<small class="text-muted">0 = se muestra durante todo el video</small>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="text-center mt-4">
								<button class="btn btn-light-primary btn-lg px-4 mr-3" @click="prev_step">
									<i class="fas fa-arrow-left mr-2"></i>Anterior
								</button>
								<button class="btn btn-primary btn-lg px-5" @click="next_step">
									Continuar <i class="fas fa-arrow-right ml-2"></i>
								</button>
							</div>
						</div>
						<!-- PASO 4: Generacion Videos -->
						<div v-show="current_step === 4" class="wizard-step-content">
							<div class="row">
								<div class="col-12">
									<h3 class="mb-4 text-center">Genera tus {{tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes'}} personalizadas</h3>
									<p class="text-center text-muted mb-5">Revisa la configuración y genera {{tipo_medio_seleccionado === 'VIDEO' ? 'los videos' : 'las imágenes'}} para tus alumnos</p>
								</div>
							</div>

							<div class="row mb-4">
								<div class="col-12">
									<div class="card border-primary">
										<div class="card-header text-white text-center" style="background-color: #0048bc;">
											<h5 class="mb-0">
												<i class="fas fa-check-circle mr-2"></i>
												Resumen de configuración
											</h5>
										</div>
										<div class="card-body">
											<div class="row">
												<div :class="texto_breve && texto_breve.trim() !== '' ? 'col-lg-3' : 'col-lg-4'" class="col-md-6 mb-4">
													<div class="card h-100">
														<div class="card-header text-center">
															<h6 class="mb-0">
																<i class="fas text-primary mr-2" :class="tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image'"></i>
																Plantilla de {{tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen'}}
															</h6>
														</div>
														<div class="card-body">
															<div class="text-center">
																<h6 class="font-weight-bold mb-3">{{plantilla_seleccionada.NOMBRE_ARCHIVO || 'Ninguna'}}</h6>
																<div class="d-flex justify-content-center" style="gap: 1rem;">
																	<div class="meta-item d-flex align-items-center">
																		<i class="fas fa-layer-group text-muted"></i>
																		<span class="text-capitalize">{{plantilla_seleccionada.CATEGORIA}}</span>
																	</div>
																	<div class="meta-item d-flex align-items-center">
																		<i class="fas fa-save text-muted"></i>
																		<span>{{plantilla_seleccionada.PESO_ARCHIVO}}</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div :class="texto_breve && texto_breve.trim() !== '' ? 'col-lg-3' : 'col-lg-4'" class="col-md-6 mb-4">
													<div class="card h-100">
														<div class="card-header text-center">
															<h6 class="mb-0">
																<i class="fas fa-users text-primary mr-2"></i>
																Personas a procesar
															</h6>
														</div>
														<div class="card-body">
															<div class="text-center">
																<h6 class="font-weight-bold mb-3">{{people_data.length}} persona(s)</h6>
																<div v-if="people_data.length <= 5" class="people-list">
																	<span v-for="person in people_data" :key="person.name" class="badge badge-light-primary mr-1 mb-1">
																		{{person.name}}
																	</span>
																</div>
																<div v-else class="people-list">
																	<span v-for="person in people_data.slice(0, 3)" :key="person.name" class="badge badge-light-primary mr-1 mb-1">
																		{{person.name}}
																	</span>
																	<span class="badge badge-light mr-1 mb-1">+{{people_data.length - 3}} más...</span>
																</div>
															</div>
														</div>
													</div>
											</div>

											<div :class="texto_breve && texto_breve.trim() !== '' ? 'col-lg-3' : 'col-lg-4'" class="col-md-6 mb-4">
													<div class="card h-100">
														<div class="card-header text-center">
															<h6 class="mb-0">
																<i class="fas fa-cog text-primary mr-2"></i>
																Configuración de texto
															</h6>
														</div>
														<div class="card-body">
															<div class="text-center">
																<div class="config-list">
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Tamaño:</span>
																		<span class="font-weight-bold text-dark">{{font_size}}px</span>
																	</div>
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Color:</span>
																		<div class="d-flex align-items-center">
																			<span class="font-weight-bold text-dark mr-2">{{font_color}}</span>
																			<div class="color-preview" :style="'background-color: ' + font_color + '; width: 20px; height: 20px; border-radius: 50%; border: 1px solid #ddd;'"></div>
																		</div>
																	</div>
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Fuente:</span>
																		<span class="font-weight-bold text-dark">{{font_family}}</span>
																	</div>
																	<div class="config-item d-flex justify-content-between" :class="tipo_medio_seleccionado === 'VIDEO' ? 'mb-2' : ''">
																		<span class="text-dark">Posición:</span>
																		<span class="font-weight-bold text-dark">{{text_position}}% v, {{text_position_horizontal}}% h</span>
																	</div>
																	<div v-if="tipo_medio_seleccionado === 'VIDEO'" class="config-item d-flex justify-content-between">
																		<span class="text-dark">Duración:</span>
																		<span class="font-weight-bold text-dark">{{duration > 0 ? duration + 's' : 'Todo el video'}}</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

											<div class="col-lg-3 col-md-6 mb-4" v-if="texto_breve && texto_breve.trim() !== ''">
													<div class="card h-100">
														<div class="card-header text-center">
															<h6 class="mb-0">
																<i class="fas fa-font text-primary mr-2"></i>
																Configuración de texto adicional
															</h6>
														</div>
														<div class="card-body">
															<div class="text-center">
																<div class="config-list">
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Tamaño:</span>
																		<span class="font-weight-bold text-dark">{{texto_breve_font_size}}px</span>
																	</div>
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Color:</span>
																		<div class="d-flex align-items-center">
																			<span class="font-weight-bold text-dark mr-2">{{texto_breve_font_color}}</span>
																			<div class="color-preview" :style="'background-color: ' + texto_breve_font_color + '; width: 20px; height: 20px; border-radius: 50%; border: 1px solid #ddd;'"></div>
																		</div>
																	</div>
																	<div class="config-item d-flex justify-content-between mb-2">
																		<span class="text-dark">Fuente:</span>
																		<span class="font-weight-bold text-dark">{{texto_breve_font_family}}</span>
																	</div>
																	<div class="config-item d-flex justify-content-between" :class="tipo_medio_seleccionado === 'VIDEO' ? 'mb-2' : ''">
																		<span class="text-dark">Posición:</span>
																		<span class="font-weight-bold text-dark">{{texto_breve_position}}% v, {{texto_breve_position_horizontal}}% h</span>
																	</div>
																	<div v-if="tipo_medio_seleccionado === 'VIDEO'" class="config-item d-flex justify-content-between">
																		<span class="text-dark">Duración:</span>
																		<span class="font-weight-bold text-dark">{{texto_breve_duration > 0 ? texto_breve_duration + 's' : 'Todo el video'}}</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>

										<div class="text-center mt-4">
											<div class="alert d-flex align-items-center justify-content-center" style="background-color: #E3F2FD; border: 1px solid #90CAF9; color: #1565C0;">
												<i class="fas fa-info-circle mr-2" style="color: #1565C0;"></i>
												<span><strong>¿Todo se ve correcto?</strong> Si necesitas hacer cambios, puedes regresar a los pasos anteriores.</span>
											</div>
										</div>
										</div>
									</div>
								</div>
							</div>

							<div class="progress mb-3" id="progress_bar" style="display: none;">
								<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
									id="progress_fill" style="width: 0%; background-color: #0048bc;">0%</div>
							</div>

							<div class="text-center mt-4">
								<button class="btn btn-light-primary btn-lg px-4 mr-3" @click="prev_step">
									<i class="fas fa-arrow-left mr-2"></i>Anterior
								</button>
								<button class="btn btn-primary btn-lg px-5" @click="generar_y_continuar" :disabled="!ready_to_generate">
									<i class="fas mr-2" :class="tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image'"></i>Generar {{tipo_medio_seleccionado === 'VIDEO' ? 'video(s)' : 'imagen(es)'}}
								</button>
							</div>
						</div>

						<!-- PASO 5: Descarga de videos -->
						<div v-show="current_step === 5" class="wizard-step-content">
							<div class="row">
								<div class="col-12">
									<h3 class="mb-4 text-center">Descarga tus {{tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes'}}</h3>
									<p class="text-center text-muted mb-5">Tus {{tipo_medio_seleccionado === 'VIDEO' ? 'videos están listos' : 'imágenes están listas'}} para descargar</p>
								</div>
							</div>

							<!-- Sección de videos generados -->
							<div class="row">
									<div class="col-12">
										<div class="text-center mb-4">
											<div class="success-icon mb-4">
												<div class="success-circle-blue">
													<i class="fas fa-check"></i>
												</div>
											</div>
											<h2 class="text-primary font-weight-bold">¡{{tipo_medio_seleccionado === 'VIDEO' ? 'Videos generados' : 'Imágenes generadas'}}!</h2>
										</div>
									</div>
								</div>

								<!-- Botón descargar todos -->
								<div class="text-center mb-5 mt-4">
									<button class="btn btn-primary btn-lg px-5" @click="descargar_todos_zip">
										<i class="fas fa-download mr-2"></i>
										Descargar todos (ZIP)
									</button>
								</div>

								<!-- Botón generar más videos -->
								<div class="text-center mt-5">
									<button class="btn btn-outline-primary btn-lg px-5" @click="generar_mas_videos">
										<i class="fas fa-plus mr-2"></i>
										Generar más {{tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes'}}
									</button>
								</div>

							<!-- Videos individuales -->
							<div class="mt-5">
								<div id="download_links_container" class="download-list"></div>
							</div>
						</div>
					</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
	/* Estilos específicos para el ícono del dropzone */
	.dropzone-msg-title {
		font-size: 1rem;
		font-weight: 600;
		color: #181C32;
	}

	.dropzone-msg-desc {
		font-size: 0.875rem;
		color: #7E8299;
	}

	@keyframes fadeIn {
		from {
			opacity: 0;
			transform: translateY(10px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	@keyframes pulse {
		0% {
			background-color: rgba(54, 153, 255, 0.1);
		}

		50% {
			background-color: rgba(54, 153, 255, 0.2);
		}

		100% {
			background-color: rgba(54, 153, 255, 0.1);
		}
	}

	/* Mejoras visuales generales */
	.card {
		transition: box-shadow 0.3s ease;
	}

	.card:hover {
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
	}

	.btn {
		transition: all 0.3s ease;
	}

	.btn:hover {
		transform: translateY(-1px);
	}

	/* Estilos para el modal de plantillas */
	.template-card {
		border: 2px solid #e4e6ea !important;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08) !important;
		border-radius: 8px;
		background-color: #fff;
	}

	.template-card.selected {
		border: 2px solid #3699ff !important;
		box-shadow: 0 3px 8px rgba(54, 153, 255, 0.25) !important;
	}

	.template-video-container {
		position: relative;
		background-color: #f8f9fa;
		border-radius: 6px;
		overflow: hidden;
		aspect-ratio: 16/9;
	}

	.template-video {
        width: 100%;
		height: 100%;
		object-fit: cover;
	}

	.template-placeholder {
		width: 100%;
        height: 100%;
		background-color: #f8f9fa;
		border-radius: 6px;
	}

	.template-title {
		font-size: 0.9rem;
		font-weight: 600;
		line-height: 1.3;
		height: 2.6rem;
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}

	.template-meta {
		gap: 0.5rem;
	}

	.meta-item {
		gap: 0.5rem;
		font-size: 0.75rem;
		color: #6c757d;
	}

	.meta-item i {
		font-size: 0.7rem;
		width: 12px;
		text-align: center;
	}

	.meta-item span {
		font-weight: 400;
		color: #6c757d;
	}

	/* Responsive para el grid de plantillas */
	@media (max-width: 768px) {

		.template-card {
			margin-bottom: 1rem;
		}

		.template-title {
			height: auto;
			-webkit-line-clamp: 3;
		}
	}

	/* Animaciones para las plantillas */
	@keyframes templateSelect {
		0% {
			transform: scale(1);
		}

		50% {
			transform: scale(1.05);
		}

		100% {
			transform: scale(1);
		}
	}

	.template-card.border-primary {
		animation: templateSelect 0.3s ease;
	}

	/* Mejoras para el botón de refrescar */
	.btn:disabled {
		opacity: 0.6;
        cursor: not-allowed;
    }

	.video-container {
		border-radius: 8px;
		overflow: hidden;
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
	}

	/* Estilos para la sección de descarga simplificada */
	.download-list {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 1rem;
	}

	.download-item {
		background: #f8f9fa;
		border: 1px solid #e4e6ea;
		border-radius: 6px;
		transition: all 0.2s ease;
	}

	.download-item:hover {
		border-color: #0048bc;
		background: #f8f9ff;
	}

	.download-item-info {
		flex: 1;
	}

	.download-item-icon {
		width: 40px;
		height: 40px;
		background: #0048bc;
		margin-right: 1rem;
	}

	.download-item-icon i {
		font-size: 1.2rem;
		color: white;
	}

	.download-item-details {
		flex: 1;
	}

	.download-item-title {
		font-weight: 600;
		font-size: 0.9rem;
		color: #2c3e50;
		margin-bottom: 0.25rem;
	}

	.download-item-format {
		background: #e8f4fd;
		color: #0048bc;
		padding: 0.2rem 0.5rem;
		border-radius: 4px;
		font-size: 0.75rem;
		font-weight: 600;
		display: inline-block;
	}

	.download-item-btn {
		background: #0048bc;
		border: none;
		color: white;
		padding: 0.5rem 1rem;
		border-radius: 4px;
		font-weight: 600;
		text-decoration: none;
		display: inline-block;
		transition: all 0.2s ease;
		font-size: 0.85rem;
	}

	.download-item-btn:hover {
		background: #003d9b;
		color: white;
		text-decoration: none;
	}

	.progress-text {
		color: white;
		font-weight: 600;
		font-size: 0.85rem;
	}

	/* Personalización de alert-success para color azul */
	.alert.alert-success {
		color: #ffffff !important;
		background-color: #0048bc !important;
		border-color: #0048bc !important;
	}

	/* Personalización de alert-info para color azul */
	.alert.alert-info {
		color: #0048bc !important;
		background-color: #ffffff !important;
		border-color: #0048bc !important;
	}

	.template-placeholder {
		width: 100%;
		height: 120px;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		background-color: #f8f9fa;
		border-radius: 8px;
		border: 2px dashed #dee2e6;
	}

	.badge-light-primary {
		background-color: #e3f2fd;
		color: #0048bc !important;
		border: 1px solid #0048bc;
	}


	.wizard.wizard-3 .wizard-nav .wizard-steps {
		display: flex;
		align-items: flex-start;
		justify-content: center;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step {
		position: relative;
		padding: 0.5rem 0;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-wrapper {
		display: flex;
		align-items: center;
		position: relative;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-icon {
		width: 4rem;
		height: 4rem;
		border-radius: 0.85rem;
		background-color: #F3F6F9;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		transition: all 0.3s ease;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-icon .wizard-check {
		display: none;
		font-size: 1.5rem;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-icon .wizard-number {
		font-size: 1.35rem;
		font-weight: 600;
		color: #B5B5C3;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-label {
		display: flex;
		flex-direction: column;
		justify-content: center;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .wizard-label .wizard-title {
		color: #B5B5C3;
		font-weight: 600;
		font-size: 1.1rem;
		margin: 0;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .svg-icon {
		margin-left: auto;
		flex-shrink: 0;
		width: 24px;
		height: 24px;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step .svg-icon svg g [fill] {
		fill: #B5B5C3;
		transition: fill 0.3s ease;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step[data-wizard-state="current"] .wizard-icon {
		background-color: #E1F0FF;
		transition: all 0.3s ease;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step[data-wizard-state="current"] .wizard-icon .wizard-number {
		color: #3699FF;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step[data-wizard-state="current"] .wizard-label .wizard-title {
		color: #181C32;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.current .wizard-icon {
		background-color: #E1F0FF;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.current .wizard-icon .wizard-number {
		color: #3699FF;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.current .wizard-label .wizard-title {
		color: #181C32;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.completed .wizard-icon {
		background-color: #E1F0FF;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.completed .wizard-icon .wizard-number {
		color: #3699FF;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.completed .wizard-icon .wizard-check {
		display: none;
	}

	.wizard.wizard-3 .wizard-nav .wizard-steps .wizard-step.completed .wizard-label .wizard-title {
		color: #181C32;
	}

	/* Estilos para la sección de videos generados */
	.success-icon {
		display: flex;
		justify-content: center;
		align-items: center;
	}

	.success-circle {
		width: 80px;
		height: 80px;
		border-radius: 50%;
		background: linear-gradient(135deg, #28a745, #20c997);
		display: flex;
		align-items: center;
		justify-content: center;
		box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
	}

	.success-circle i {
		font-size: 2rem;
		color: #ffffff;
	}

	.success-circle-blue {
		width: 80px;
		height: 80px;
		border-radius: 50%;
		background: #3699FF;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.success-circle-blue i {
		font-size: 2rem;
		color: #ffffff;
	}

	.wizard-step-content {
		min-height: 400px;
		animation: fadeIn 0.3s ease;
	}

	@keyframes fadeIn {
		from {
			opacity: 0;
			transform: translateY(20px);
		}
		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	/* Estilos para botón expandible de configuración avanzada */
	.advanced-config-container {
		width: 100%;
	}

	.advanced-config-button {
		background-color: #ffffff;
		border: 1px solid #E4E6EF;
		border-radius: 50px;
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
		cursor: pointer;
		transition: all 0.3s ease;
		overflow: hidden;
		width: 100%;
	}

	.advanced-config-button:hover {
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
		border-color: #B5B5C3;
	}

	.advanced-config-button.expanded {
		border-radius: 16px;
    	border-color: #b5b5c37d;
    	box-shadow: 0 4px 12px rgb(0 0 0 / 5%);
	}

	.button-content {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 1rem 1.5rem;
		background-color: #ffffff;
		transition: all 0.3s ease;
	}

	.button-content i:first-child {
		color: #0048bc;
		margin-right: 0.75rem;
		font-size: 1.1rem;
	}

	.button-content span {
		flex: 1;
		font-weight: 500;
		color: #181C32;
		font-size: 0.95rem;
		text-align: left;
	}

	.button-content i:last-child {
		color: #181C32;
		font-size: 0.875rem;
		transition: transform 0.3s ease;
	}

	.advanced-options-content {
		padding: 1.5rem;
		border-top: 1px solid #E4E6EF;
		background-color: #fafbfc87;
		animation: slideDown 0.3s ease;
	}

	@keyframes slideDown {
		from {
			opacity: 0;
			max-height: 0;
		}
		to {
			opacity: 1;
			max-height: 500px;
		}
	}

	.advanced-options-content .form-group {
		margin-bottom: 1rem;
	}

	.advanced-options-content label {
		font-weight: 600;
		color: #181C32;
		margin-bottom: 0.5rem;
		font-size: 0.875rem;
	}

	.advanced-options-content .form-control {
		border: 1px solid #E4E6EF;
		border-radius: 6px;
		padding: 0.75rem 1rem;
		font-size: 0.875rem;
		background-color: #F5F8FA;
		color: #181C32;
		transition: all 0.3s ease;
	}

	.advanced-options-content .form-control:focus {
		border-color: #B5B5C3;
		box-shadow: 0 0 0 0.2rem rgba(181, 181, 195, 0.25);
	}

	.advanced-options-content .form-control-range {
		background-color: #E4E6EF;
		height: 6px;
		border-radius: 3px;
		outline: none;
		-webkit-appearance: none;
	}

	.advanced-options-content .form-control-range::-webkit-slider-thumb {
		-webkit-appearance: none;
		appearance: none;
		width: 18px;
		height: 18px;
		border-radius: 50%;
		background-color: #0048bc;
		cursor: pointer;
		border: 2px solid #ffffff;
		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
	}

	.advanced-options-content .form-control-range::-moz-range-thumb {
		width: 18px;
		height: 18px;
		border-radius: 50%;
		background-color: #0048bc;
		cursor: pointer;
		border: 2px solid #ffffff;
		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
	}

	.advanced-options-content .badge {
		background-color: #0048bc;
		color: #ffffff;
		font-size: 0.75rem;
		padding: 0.25rem 0.5rem;
		border-radius: 4px;
	}

	/* Mejoras para los sliders */
	.form-control-range {
		background-color: #E4E6EF;
		height: 6px;
		border-radius: 3px;
		outline: none;
		-webkit-appearance: none;
	}

	.form-control-range::-webkit-slider-thumb {
		-webkit-appearance: none;
		appearance: none;
		width: 18px;
		height: 18px;
		border-radius: 50%;
		background-color: #0048bc;
		cursor: pointer;
		border: 2px solid #ffffff;
		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
	}

	.form-control-range::-moz-range-thumb {
		width: 18px;
		height: 18px;
		border-radius: 50%;
		background-color: #0048bc;
		cursor: pointer;
		border: 2px solid #ffffff;
		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
	}

	/* Mejoras para el color picker */
	.color-input {
		height: 40px;
		padding: 0.25rem;
		border: 2px solid #e9ecef;
		border-radius: 6px;
		cursor: pointer;
	}

	.color-input:hover {
		border-color: #3699ff;
	}

	/* Estilos para el paso 4 - Resumen de configuración */
	.people-list {
		display: flex;
		flex-wrap: wrap;
		gap: 0.25rem;
	}

	.config-item {
		padding: 0.25rem 0;
		border-bottom: 1px solid #e9ecef;
	}

	.config-item:last-child {
		border-bottom: none;
	}

	.config-item .font-weight-bold {
		color: #3699ff;
	}

	.swal2-icon.swal2-success .swal2-success-ring{
		border-color: #3699ff!important;
	}

	.swal2-success-fix{
		border-color: #3699ff!important;
		opacity: 0.3;
	}

	/* Líneas del check específicas */
	.swal2-success .swal2-success-line-tip {
		background-color: #3699ff!important;
	}

	.swal2-success .swal2-success-line-long {
		background-color: #3699ff!important;
	}

	/* Líneas circulares específicas con menor opacidad */
	.swal2-success .swal2-success-circular-line-left {
		opacity: 0 !important;
	}

	.swal2-success .swal2-success-circular-line-right {
		opacity: 0 !important;
	}

	.swal2-icon.swal2-info {
    border-color: #3699ff!important;
    color: #3699ff!important;
	}

	/* Mejoras para el nuevo wizard */
	.wizard-step-content {
		animation: slideIn 0.3s ease-in-out;
	}

	@keyframes slideIn {
		from {
			opacity: 0;
			transform: translateX(20px);
		}
		to {
			opacity: 1;
			transform: translateX(0);
		}
	}

	/* Mejoras para las cards de plantillas en el paso 1 */
	.template-card {
		border: 2px solid transparent;
	}

	.template-card.border-primary {
		border-color: #3699ff !important;
		box-shadow: 0 0 0 3px rgba(54, 153, 255, 0.1);
	}

	/* Estilos para las tarjetas de opciones en el paso 2 */
	.option-card {
		border: 2px solid #E4E6EF;
		border-radius: 12px;
		cursor: pointer;
		transition: all 0.3s ease;
		background-color: #fff;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
	}

	.option-card:hover {
		border-color: #3699FF;
		box-shadow: 0 4px 12px rgba(54, 153, 255, 0.15);
	}

	.option-card-active {
		border-color: #3699FF !important;
		background-color: #F8FBFF;
		box-shadow: 0 4px 12px rgba(54, 153, 255, 0.25) !important;
	}

	.option-card-body {
		padding: 2.5rem 2rem;
		text-align: center;
	}

	.option-icon {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 64px;
		height: 64px;
		background-color: #E1F0FF;
		border-radius: 12px;
		margin: 0 auto;
	}

	.option-title {
		font-size: 18px;
		font-weight: 600;
		color: #181C32;
		margin-bottom: 0.5rem;
	}

	.option-description {
		font-size: 14px;
		color: #7E8299;
		margin-bottom: 0;
		line-height: 1.6;
	}

	.option-form-expanded {
		padding: 1.5rem 2rem 2rem 2rem;
		border-top: 1px solid #E4E6EF;
		animation: slideDown 0.3s ease;
	}

	@keyframes slideDown {
		from {
			opacity: 0;
			transform: translateY(-10px);
		}
		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	/* Mejoras para el paso 4 - resumen */

	/* Mejoras para los botones del wizard */
	.btn-lg {
		padding: 0.75rem 2rem;
		font-size: 1.1rem;
		font-weight: 600;
		border-radius: 8px;
		transition: all 0.3s ease;
	}

	.btn-lg:hover {
		transform: translateY(-2px);
		box-shadow: 0 6px 20px rgba(54, 153, 255, 0.3);
	}

	/* Mejoras para las alertas */
	.alert {
		border-radius: 8px;
		border: none;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
	}

	.alert-primary {
		background: linear-gradient(135deg, #3699ff 0%, #0048bc 100%);
		color: white;
	}

	.alert-info {
		background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
		color: #0048bc;
		border: 1px solid #3699ff;
	}

	/* Estilos para el nuevo panel de texto breve */
	.texto-breve-overlay {
		transition: opacity 0.3s ease;
		font-weight: bold;
		z-index: 11;
	}

	.advanced-config-button .fas.fa-font {
		color: #0048bc;
	}

	/* Animación para el nuevo panel */
	@keyframes slideDownTextoBreve {
		from {
			opacity: 0;
			transform: translateY(-10px);
		}
		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	.show_texto_breve_config .advanced-options-content {
		animation: slideDownTextoBreve 0.3s ease;
	}

	/* Responsive para móviles */
    @media (max-width: 768px) {
	
		.wizard-step {
		display: none !important;
		}

		.wizard-step.current,
		.wizard-step.current + .wizard-step {
			display: flex !important;
			flex-direction: row;
			justify-content: center;
			align-items: center;
			text-align: center;
			min-width: 100px; /* evita que se aplasten demasiado */
			max-width: 150px; /* evita que se expandan demasiado */
		}
		/* Asegura que los pasos visibles se muestren en una línea */
		.wizard-steps {
			display: flex;
			flex-direction: row !important;
			justify-content: center;
			gap: 0.5rem;
			overflow-x: auto;
			overflow-y: hidden;
			-webkit-overflow-scrolling: touch;
		}

		.step-number {
			width: 40px;
			height: 40px;
			font-size: 1rem;
		}

		.step-title {
			font-size: 0.8rem;
		}

		.wizard-step-content {
			min-height: 300px;
		}

		.download-list {
			grid-template-columns: 1fr;
		}

		.download-item {
			flex-direction: column;
			text-align: center;
		}

		.download-item-info {
			margin-bottom: 0.75rem;
		}

		.download-item-btn {
			width: 100%;
		}

		/* Mejoras para móviles en el nuevo wizard */
		.template-card {
			margin-bottom: 1rem;
		}

		.btn-lg {
			padding: 0.6rem 1.5rem;
			font-size: 1rem;
		}
    }
</style>

