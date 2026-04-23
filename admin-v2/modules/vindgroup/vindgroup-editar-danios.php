<style>
	.radio-container {
		display: inline-block;
		padding: 5px; 
		border-radius: 5px; 
	}
	.radio {
		margin-right: 10px; 
	}
	/* .fixed-size-image {
        width: 200px; 
        height: 200px; 
    } */

	/* #galery .col-lg-4 {
		margin: 0px !important;
		padding: 15px !important;
	}
	#galery img {
		width: 100% !important;
		height: 250px !important;
		object-fit: cover !important;
	} */

	.image-container {
		max-width: 400px; /* Define el ancho máximo deseado */
		max-height: 300px; /* Define la altura máxima deseada */
		overflow: hidden; 
		background-color: white; /* Agrega un fondo blanco alrededor de la imagen */
		display: flex; /* Utiliza flexbox para centrar verticalmente la imagen */
		justify-content: center; /* Centra horizontalmente la imagen */
		align-items: center; /* Centra verticalmente la imagen */
		margin: 0 auto; /* Centra el contenedor */
		border: 1px solid #ccc; /* Agrega un borde gris alrededor del contenedor */
		border-radius: 5px; /* Agrega esquinas redondeadas al contenedor */
		box-shadow: 0 0 5px 0 rgba(0, 0, 0, 0.1); /* Agrega una sombra suave al contenedor */
		margin-bottom: 20px; /* Agrega un margen inferior al contenedor */
		position: relative; /* Permite que el contenedor sea un punto de referencia para los elementos secundarios */
		padding: auto;
	}
	.image-container:before {
		content: ""; /* Crea un elemento de contenido vacío */
		display: block; /* Convierte el elemento en un bloque */
		padding-top: 100%; /* Establece el alto del elemento en función del ancho del contenedor */
	}

	.image-container img {
		width: auto; /* Permite que la imagen se ajuste proporcionalmente */
		max-width: 100%; /* Evita que la imagen sobrepase el ancho máximo del contenedor */
		max-height: 100%; /* Evita que la imagen sobrepase la altura máxima del contenedor */
		position: absolute; /* Permite que la imagen se superponga al elemento de contenido */
		top: 0; /* Coloca la imagen en la parte superior del contenedor */
		bottom: 0; /* Coloca la imagen en la parte inferior del contenedor */
		left: 0; /* Coloca la imagen en la parte izquierda del contenedor */
		right: 0; /* Coloca la imagen en la parte derecha del contenedor */
		margin: auto; /* Centra la imagen horizontalmente */
	}
	.dropzone .dz-preview .dz-error-message {
    position: absolute;
    top: -5px;
	left: -10px
	}

	.dz-filename{
		display: flex;
		justify-content: center;
		padding-top: 20%;
	}
	.dz-filename:hover{
		overflow: visible; /* Hace que el texto completo sea visible cuando se pasa el puntero del mouse */
		text-overflow: initial;
	}

	.dropzone .dz-preview .dz-progress {
		top: 40% !important;
	}
	/* draggables */
	.list-item {
		transition: transform 0.5s ease;
	}
	.flip-list-move {
		transition: transform 0.5s;
	}
	.draggable-item {
		cursor: grab;
	}
	.draggable-item:active {
		cursor: grabbing;
	}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<!-- <h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo proyecto
				</h5> -->
				<span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">{{id? "Daño en aerogenerador ''" + proyect.NOMBRE_AERO + "'' en el proyecto ''" + proyect.NOMBRE_PROYECTO + "''": "Nuevo daño"}}&nbsp;&nbsp;&nbsp;&nbsp;</span>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			</div>

			<button @click="guardar_danio()" :disabled="btn_guardar_disabled" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2 justify-content-right" data-toggle="tooltip" data-placement="top" data-original-title="Guardar daño a aerogenerador"> Guardar </button>

		</div>
	</div>

	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Profile Personal Information-->
			<div class="d-flex flex-row" style=" height: 100%;">
				<!--begin::Aside-->
				<div class="flex-row-auto offcanvas-mobile w-300px w-xxl-350px" id="kt_profile_aside">
					<!--begin::Profile Card-->
					<div class="card card-custom" style=" height: 100%;">
						<!--begin::Body-->
						<div class="card-body pt-4">
							<!--begin::Toolbar-->
							<div class="d-flex justify-content-end">
								<div class="dropdown dropdown-inline">
									<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
									</div>
								</div>
							</div>
							<!--end::Toolbar-->
							<!--begin::User-->
							<div class="d-flex align-items-center text-center">
								<div>
									<span class="font-weight-bolder font-size-h5 text-dark-75">Datos generales</span>
									<!-- <div class="text-muted">Código: {{proyect.CODIGO}}</div> -->
									<div class="mt-2">
									</div>
								</div>
							</div>
							<!--end::User-->
							<!--begin::Contact-->
							<div class="py-9">
								<div class="cliente-info mb-4">
									<h6 class="mb-4">Datos del cliente</h6>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Cliente:</span>
											<a class="text-muted text-hover-primary">{{proyect.CLIENTE}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Empresa:</span>
											<a class="text-muted text-hover-primary">{{proyect.EMPRESA}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Proyecto:</span>
											<a class="text-muted text-hover-primary">{{proyect.NOMBRE_PROYECTO}}</a>
										</div>
										<hr>
								</div>
								<div class="aerogenerador-info mb-4">
									<h6 class="mb-4">Datos del aerogenerador</h6>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2"># Aerogenerador:</span>
											<a class="text-muted text-hover-primary">{{proyect.NOMBRE_AERO}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Altura del Aerogenerador:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.ALTURA_AERO == '' || datos_agravio.ALTURA_AERO == null ? '-Por definir-' : datos_agravio.ALTURA_AERO}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Número de Serie:</span>
											<a class="text-muted text-hover-primary">{{proyect.NUMERO_SERIE}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Fabricante:</span>
											<a class="text-muted text-hover-primary">{{proyect.FABRICANTE_1}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Modelo del Aerogenerador:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.MODELO_AEROGENERADOR == '' || datos_agravio.MODELO_AEROGENERADOR == null ? '-Por definir-' : datos_agravio.MODELO_AEROGENERADOR}}</a>
										</div>
										<hr>
								</div>
								<div class="reparacion-info">
									<h6 class="mb-4">Datos de reparación</h6>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Pala:</span>
											<span class="text-muted text-hover-primary">{{datos_agravio.PALA == '' || datos_agravio.PALA == null ? '-Por definir-' : datos_agravio.PALA}}</span>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Servicio:</span>
											<a class="text-muted text-hover-primary">{{proyect.TIPO_SERVICIO_1}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Modelo pala:</span>
											<span class="text-muted text-hover-primary">{{datos_agravio.MODELO_PALA == '' || datos_agravio.MODELO_PALA == null ? '-Por definir-' : datos_agravio.MODELO_PALA}}</span>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Longitud de pala:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.LONGITUD_AERO == '' || datos_agravio.LONGITUD_AERO == null ? '-Por definir-' : datos_agravio.LONGITUD_AERO}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Fabricante de pala:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.FABRICANTE_AERO == '' || datos_agravio.FABRICANTE_AERO == null ? '-Por definir-' : datos_agravio.FABRICANTE_AERO}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Componente:</span>
											<span class="text-muted text-hover-primary">{{datos_agravio.COMPONENTE_AERO == '' || datos_agravio.COMPONENTE_AERO == null ? '-Por definir-' : datos_agravio.COMPONENTE_AERO}}</span>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Responsable del informe:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.USUARIO}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Fecha de reparación:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.FECHA_INSPECCION == '' || datos_agravio.FECHA_INSPECCION == null ? '-Por definir-' : datos_agravio.FECHA_INSPECCION}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Firmado por:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.FIRMA_CALIDAD == '' || datos_agravio.FIRMA_CALIDAD == null ? '-Por firma-' : datos_agravio.FIRMA_CALIDAD}}</a>
										</div>
										<div class="d-flex align-items-center mb-2">
											<span class="font-weight-bold mr-2">Firma:</span>
											<a class="text-muted text-hover-primary">{{datos_agravio.FIRMA_CALIDAD == '' || datos_agravio.FIRMA_CALIDAD == null ? '-Por firmar-' : 'Electrónica'}}</a>
										</div>
								</div>
							</div>
							<!--end::Contact-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::Profile Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="flex-row-fluid ml-lg-8">
					<!--begin::Card-->
					<div class="card card-custom" style=" height: 100%;">
						<div class="py-3 ml-5 mr-5">
							<div>
								<div>
									<ul class="nav nav-tabs nav-tabs-line">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#Daño">Daño</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#Herraminetas">Herramientas</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#Insumos">Insumos</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#Materia">Material</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#Reporte">Reporte</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div id="myTabContent" class="tab-content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
							<div class="tab-pane fade show active" id="Daño" role="tabpanel" aria-labelledby="Daño" style="max-height: 80vh; overflow-y: auto; overflow-x: hidden;">
								<div class="container ml-3 mt-3">
									<div class="row mb-5 d-flex justify-content-between align-items-center">
										<div class="d-flex align-items-center">
											<h5 class="text-dark-100 font-weight-bold mr-2">Información general del daño</h5>
											<div v-if="datos_agravio.DANIO_COMPLETADO == 2">
												<span class="label label-lg label-light-danger label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_DANIO"
												style="cursor: pointer;"
												>
													Rechazada
												</span>
											</div>
											<div v-if="datos_agravio.DANIO_COMPLETADO == 3">
												<span class="label label-lg label-light-success label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_DANIO"
												style="cursor: pointer;"
												>
													Aprobado
												</span>
											</div>
											<div>
												<span class="label label-lg label-light-warning label-inline mr-3" v-if="datos_agravio.DANIO_COMPLETADO == 1">
													En revisión
												</span>
												<!-- <span class="label label-lg label-light-success label-inline mr-3" v-if="datos_agravio.DANIO_COMPLETADO == 3">
													Aprobado
												</span> -->
											
											</div>
										</div>
										<div class="d-flex align-items-center">
											<button type="button" class="btn grey btn-primary mr-5" v-if="datos_agravio.DANIO_COMPLETADO == 0 || datos_agravio.DANIO_COMPLETADO == '2'" @click="acompletar_danio('DANIO_COMPLETADO','falso')">Completar</button>
										</div>
									</div>
									<div class="row">
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Núm. reparación</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.ID" disabled class="form-control" placeholder="-POR DEFINIR-" aria-describedby="basic-addon2"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Serie</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.SERIE" class="form-control" placeholder="Serie" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="fas fa-barcode icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Tipo de reparación</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.TIPO_REPARACION" class="form-control" placeholder="Tipo de daño" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-list icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Humedad relativa (%)</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.HUMEDAD_RELATIVA" class="form-control" placeholder="Humedad relativa (%)" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-thermometer-half icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Temp. Ambiente</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.TEMPERATURA_AMBIENTE" class="form-control" placeholder="Temp. Ambiente" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-temperature-low icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Categorización</label>
											<div class="radio-inline">
												<label v-for="cat in categorias_daños" :key="cat.VALOR">
													<div class="radio-container mr-3" :style="{ backgroundColor: cat.COLOR, width: '45px' }">
														<input type="radio" v-model="datos_agravio.CATEGORIZACION_DANIOS" :value="cat.VALOR" name="radios2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
														<span></span>
														{{cat.DESCRIPCION}}
													</div>
												</label>
											</div>
											<span class="form-text text-muted">Selecciona la categorización del daño</span>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Fecha de reparación</label>
											<div class="input-group">
												<input type="date" v-model="datos_agravio.FECHA_INSPECCION" class="form-control" placeholder="Fecha de reparación:" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-calendar-day icon-lg"></i></span></div>
											</div>
										</div>
										<!-- <div class="form-group col-xl-4">
											<label for="customRange2">Categorización</label>
											<input type="range" class="custom-range" min="0" max="5" id="customRange2">
										</div> -->
									</div>
									<div class="row mb-5">
										<h5 class="text-dark-100 font-weight-bold">Posición del daño</h5>
									</div>
									<div class="row">
										<div class="form-group col-xl-4 col-lg-12 col-md-12 col-sm-12">
											<label>Profundidad</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.PROFUNDIDAD" class="form-control" placeholder="Ejem. 1" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="row col-xl-8 align-items-center py-5">
											<div class="form-group col d-flex justify-content-center ">
												<div class="checkbox-inline">
													<label class="checkbox checkbox-lg">
														<input type="radio" v-model="datos_agravio.POSICION" value="Concha succión" name="Checkboxes2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
														<span></span>
														Concha succión
													</label>
												</div>
											</div>
											<div class="form-group col d-flex justify-content-center"> 
												<div class="checkbox-inline">
													<label class="checkbox checkbox-lg">
														<input type="radio" v-model="datos_agravio.POSICION" value="Concha presión" name="Checkboxes2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
														<span></span>
														Concha presión
													</label>
												</div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Radio de inicio (mm)</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.RADIO_INICIO" class="form-control" placeholder="Ejem. 1" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Radio de fin (mm)</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.RADIO_FIN" class="form-control" placeholder="Ejem. 1" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-12 col-md-12 col-sm-12">
											<label>Dimensiones del daño en mm (SW-largo x CW-ancho)</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.DIMENSIONES" class="form-control" placeholder="Ejem. 1" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="row col-xl-12 align-items-center py-10">
											<div class="form-group col d-flex justify-content-center ">
												<div class="checkbox-inline">
													<label class="checkbox checkbox-lg">
														<input type="radio" v-model="datos_agravio.BORDE" value="Borde de ataque" name="bordes" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
														<span></span>
														Borde de ataque
													</label>
												</div>
											</div>
											<div class="form-group col d-flex justify-content-center">
												<div class="checkbox-inline">
													<label class="checkbox checkbox-lg">
														<input type="radio" v-model="datos_agravio.BORDE" value="Borde de salida" name="bordes" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
														<span></span>
														Borde de salida
													</label>
												</div>
											</div>
										</div>
									</div>
									<div class="row mb-5">
										<h5 class="text-dark-100 font-weight-bold">Información del aerogenerador</h5>
									</div>
									<div class="row mb-6">
										<div class="form-group col-xl-4 col-lg-12 col-md-12 col-sm-12">
											<label>Modelo del Aerogenerador</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.MODELO_AEROGENERADOR" class="form-control" placeholder="Modelo de la pala" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-12 col-md-12 col-sm-12">
											<label>Modelo pala</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.MODELO_PALA" class="form-control" placeholder="Modelo de la pala" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-12 col-md-12 col-sm-12">
											<label>Altura del Aerogenerador</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.ALTURA_AERO" class="form-control" placeholder="Modelo del Aerogenerador" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Longitud de pala</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.LONGITUD_AERO" class="form-control" placeholder="Longitud de pala" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Fabricante de pala</label>
											<div class="input-group">
												<input type="text" v-model="datos_agravio.FABRICANTE_AERO" class="form-control" placeholder="Fabricante de pala" aria-describedby="basic-addon2" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1"/>
												<div class="input-group-append"><span class="input-group-text"><i class="la la-tools icon-lg"></i></span></div>
											</div>
										</div>
										<div class="form-group col-xl-4 col-lg-6 col-md-6 col-sm-12">
											<label>Componente</label>
											<select class="form-control" id="SelectCat" v-model="datos_agravio.COMPONENTE_AERO" :disabled="datos_agravio.DANIO_COMPLETADO == 3 || datos_agravio.DANIO_COMPLETADO == 1">
												<option value="">Seleccione el tipo de componente.</option>
												<option>Pala</option>
												<option>Rotor</option>												
											</select>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane fade" id="Herraminetas" role="tabpanel" aria-labelledby="Herraminetas" style="max-height: 100vh; overflow-y: auto;">
								<div class="container ml-3 mt-3">
									<div class="row mb-5 d-flex justify-content-between align-items-center">
										<div class="d-flex align-items-center">
											<h5 class="text-dark-100 font-weight-bold mr-3">Herramientas y útiles implementados</h5>
											<div v-if="datos_agravio.HERRAMIENTAS_COMPLETADO == 2">
												<span class="label label-lg label-light-danger label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_HERRAMIENTAS"
												style="cursor: pointer;"
												 >
													Rechazada
												</span>
											</div>
											<div>
												<span class="label label-lg label-light-warning label-inline mr-3" v-if="datos_agravio.HERRAMIENTAS_COMPLETADO == 1">
													En revisión
												</span>
											<div v-if="datos_agravio.HERRAMIENTAS_COMPLETADO == 3">
												<span class="label label-lg label-light-success label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_HERRAMIENTAS"
												style="cursor: pointer;"
												 >
												 Aprobado
												</span>
											</div>
												<!-- <span class="label label-lg label-light-success label-inline mr-3" v-if="datos_agravio.HERRAMIENTAS_COMPLETADO == 3">
													Aprobado
												</span> -->
											</div>
										</div>
										<div class="d-flex align-items-center">
											<button type="button" class="btn grey btn-primary mr-5" v-if="datos_agravio.HERRAMIENTAS_COMPLETADO == 0 || datos_agravio.HERRAMIENTAS_COMPLETADO == '2'" @click="acompletar_danio('HERRAMIENTAS_COMPLETADO','falso')">Completar</button>
										</div>
										
									</div>
									<div class="form-group d-flex align-items-center justify-content-center text-center">
										<div class="row">
											<div class="col-md-4" v-for="(herramienta, index) in herramientas">
												<label class="checkbox checkbox-lg mb-3">
													<input type="checkbox" v-model="herramienta.SELECTED" name="Checkboxes2" :disabled="datos_agravio.HERRAMIENTAS_COMPLETADO == 3 || datos_agravio.HERRAMIENTAS_COMPLETADO == 1"/>
													<span style="margin-right: 5px;"></span>
													{{herramienta.NOMBRE}}
												</label>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane fade" id="Insumos" role="tabpanel" aria-labelledby="Insumos" style="max-height: 100vh; overflow-y: auto;">
								<div class="container ml-3 mt-3">
									<div class="row mb-5 d-flex justify-content-between align-items-center">
										<div class="d-flex align-items-center">
											<h6 class="text-dark-100 font-weight-bold mr-3">Sustancias químicas</h6>
											<div v-if="datos_agravio.INSUMOS_COMPLETADO == 2">
												<span class="label label-lg label-light-danger label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_INSUMOS"
												style="cursor: pointer;"
												 >
													Rechazada
												</span>
											</div>
											<div v-if="datos_agravio.INSUMOS_COMPLETADO == 3">
												<span class="label label-lg label-light-success label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_INSUMOS"
												style="cursor: pointer;"
												 >
												 	Aprobado
												</span>
											</div>
											<div>
												<span class="label label-lg label-light-warning label-inline mr-3" v-if="datos_agravio.INSUMOS_COMPLETADO == 1" >
													En revisión
												</span>
												<!-- <span class="label label-lg label-light-success label-inline mr-3" v-if="datos_agravio.INSUMOS_COMPLETADO == 3">
													Aprobado
												</span> -->
											</div>
										</div>
										<div class="d-flex align-items-center">
											<button type="button" class="btn grey btn-primary mr-5" v-if="datos_agravio.INSUMOS_COMPLETADO == 0 || datos_agravio.INSUMOS_COMPLETADO == '2'" @click="acompletar_danio('INSUMOS_COMPLETADO','falso')">Completar</button>
										</div>
									</div>
								</div>
								<div class="container"> 
									<table class="table table-bordered mx-auto" id="datatable-sustancias"> 
										<thead>
											<tr class="text-center">
												<th>Nombre</th>
												<th>Detalles</th>
												<th>Marcas</th>												
												<th>Usado</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="sustancia in sustancias" role="row" class="odd">
												<td>
													{{sustancia.NOMBRE_SUSTANCIA}}
												</td>
												<td>
													{{sustancia.DESCRIPCION}}
												</td>
                                                <td>
													<div class="form-group mb-0">
														<input type="text" class="form-control"  placeholder="Marca" v-model="sustancia.MARCAS_SELECTED" :disabled="!sustancia.SELECTED || datos_agravio.INSUMOS_COMPLETADO == 3 || datos_agravio.INSUMOS_COMPLETADO == 1" />
														<span class="form-text text-muted">Agrega una marca</span>
													</div>
                                                </td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<label class="checkbox checkbox-lg">
															<input type="checkbox" v-model="sustancia.SELECTED" name="Checkboxes2" :disabled="datos_agravio.INSUMOS_COMPLETADO == 3 || datos_agravio.INSUMOS_COMPLETADO == 1"/>
															<span></span>
														</label>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="container ml-3 mt-3">
									<div class="row mb-5">
										<h6 class="text-dark-100 font-weight-bold">Telas</h6>
									</div>
								</div>
								<div class="container"> 
									<table class="table table-bordered mx-auto" id="datatable-telas"> 
										<thead>
											<tr class="text-center">
												<th>Tipo de tela</th>
												<th>Detalles</th>
												<th>Medida</th>
												<th>Unidad de medida</th>												
												<th>Usado</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="tela in telas" role="row" class="odd">
												<td>
													{{tela.NOMBRE}}
												</td>
												<td>
													{{tela.DESCRIPCION}}
												</td>
												<td>
													<div class="form-group mb-0">
														<input type="text" class="form-control"  placeholder="Medida" v-model="tela.MEDIDA_SELECTED" :disabled="!tela.SELECTED || datos_agravio.INSUMOS_COMPLETADO == 3 || datos_agravio.INSUMOS_COMPLETADO == 1"/>
														<span class="form-text text-muted">Agrega una medida</span>
													</div>
                                                </td>
												<td>
													<div class="form-group mb-0">
														<input type="text" class="form-control"  placeholder="Unidad de medida" v-model="tela.UNIDAD_MEDIDA_SELECTED" :disabled="!tela.SELECTED || datos_agravio.INSUMOS_COMPLETADO == 3 || datos_agravio.INSUMOS_COMPLETADO == 1"/>
														<span class="form-text text-muted">Agrega una unidad de medida</span>
													</div>
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<label class="checkbox checkbox-lg">
															<input type="checkbox" v-model="tela.SELECTED" name="Checkboxes2" :disabled="datos_agravio.INSUMOS_COMPLETADO == 3 || datos_agravio.INSUMOS_COMPLETADO == 1"/>
															<span></span>
														</label>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
							<div class="tab-pane fade" id="Materia" role="tabpanel" aria-labelledby="Materia" style="max-height: 100vh; overflow-y: auto;">
								<div class="container ml-3 mt-3">
									<div class="row mb-5 d-flex justify-content-between align-items-center">
										<div class="d-flex align-items-center">
											<h5 class="text-dark-100 font-weight-bold mr-3">Consumibles utilizados en la reparación</h5>
											<div v-if="datos_agravio.MATERIA_COMPLETADO == 2">
												<span class="label label-lg label-light-danger label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_MATERIA"
												style="cursor: pointer;"
												 >
													Rechazada
												</span>
											</div>
											<div v-if="datos_agravio.MATERIA_COMPLETADO == 3">
												<span class="label label-lg label-light-success label-inline mr-3" data-toggle="popover" data-trigger="hover" 
												data-html="true"
												title="Comentarios por: Control de calidad" 
												:data-content="datos_agravio.COMENTARIOS_MATERIA"
												style="cursor: pointer;"
												 >
												 	Aprobado
												</span>
											</div>
											<div>
												<span class="label label-lg label-light-warning label-inline mr-3" v-if="datos_agravio.MATERIA_COMPLETADO == 1">
													En revisión
												</span>
												<!-- <span class="label label-lg label-light-success label-inline mr-3" v-if="datos_agravio.MATERIA_COMPLETADO == 3">
													Aprobado
												</span> -->
											</div>
											
										</div>
										<div class="d-flex align-items-center">
											<button type="button" class="btn grey btn-primary mr-5" v-if="datos_agravio.MATERIA_COMPLETADO == 0 || datos_agravio.MATERIA_COMPLETADO == '2'" @click="acompletar_danio('MATERIA_COMPLETADO','falso')">Completar</button>
										</div>
									</div>
								</div>
								<div class="container"> 
									<table class="table table-bordered mx-auto" id="datatable-consumibles"> 
										<thead>
											<tr class="text-center">
												<th>Consumible</th>
												<th>No. Serie</th>
												<th>No. Lote</th>
												<th>Caducidad</th>
												<th>Cantidad utilizada</th>
												<th>Usado</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="consumible in consumibles" role="row" class="odd">
												<td>
													{{consumible.NOMBRE_CONSUMIBLE}}
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<input type="text" class="form-control col-12" v-model="consumible.NUMERO_SERIE" :disabled="!consumible.SELECTED || datos_agravio.MATERIA_COMPLETADO == 3 || datos_agravio.MATERIA_COMPLETADO == 1">
													</div>
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<input type="text" class="form-control col-12" v-model="consumible.NUMERO_LOTE" :disabled="!consumible.SELECTED || datos_agravio.MATERIA_COMPLETADO == 3 || datos_agravio.MATERIA_COMPLETADO == 1">
													</div>
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<input type="date" class="form-control col-9" v-model="consumible.FECHA_CADUCIDAD" :disabled="!consumible.SELECTED || datos_agravio.MATERIA_COMPLETADO == 3 || datos_agravio.MATERIA_COMPLETADO == 1">
														<label class="radio radio-outline radio-primary col-3">
															<input type="radio" :id="'Checkboxes'+ consumible.ID" v-model="consumible.FECHA_CADUCIDAD" :value="null" :disabled="!consumible.SELECTED || datos_agravio.MATERIA_COMPLETADO == 3 || datos_agravio.MATERIA_COMPLETADO == 1"/>
															<span></span>
															NA
														</label>
													</div>
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<input type="text" class="form-control col-12" v-model="consumible.CANTIDAD_UTILIZADA" :disabled="!consumible.SELECTED || datos_agravio.MATERIA_COMPLETADO == 3 || datos_agravio.MATERIA_COMPLETADO == 1">
													</div>
												</td>
												<td>
													<div class="checkbox-inline align-items-center justify-content-center">
														<label class="checkbox checkbox-lg">
															<input type="checkbox" name="Checkboxes2" v-model="consumible.SELECTED" :disabled="datos_agravio.MATERIA_COMPLETADO == 3"/>
															<span></span>
														</label>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
							<div class="tab-pane fade" id="Reporte" role="tabpanel" aria-labelledby="Reporte" style="max-height: 70vh; overflow-y: auto;">		
								<div class="container">
									<draggable v-model="procesos" @start="inicio_drag" @end="final_drag">
										<transition-group type="transition" name="flip-list" tag="div">	
											<div class="accordion accordion-light accordion-light-borderless accordion-svg-toggle" v-for="(pro, index) in procesos" :key="pro.ID_PROCESO">
												<div class="card">
													<div class="card-header">
														<div class="card-title collapsed" data-toggle="collapse" :data-target="'#collapse' + index">
															<span class="svg-icon svg-icon-primary">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24"></polygon>
																		<path d="M12.2928955,6.70710318 C11.9023712,6.31657888 11.9023712,5.68341391 12.2928955,5.29288961 C12.6834198,4.90236532 13.3165848,4.90236532 13.7071091,5.29288961 L19.7071091,11.2928896 C20.085688,11.6714686 20.0989336,12.281055 19.7371564,12.675721 L14.2371564,18.675721 C13.863964,19.08284 13.2313966,19.1103429 12.8242777,18.7371505 C12.4171587,18.3639581 12.3896557,17.7313908 12.7628481,17.3242718 L17.6158645,12.0300721 L12.2928955,6.70710318 Z" fill="#000000" fill-rule="nonzero"></path>
																		<path d="M3.70710678,15.7071068 C3.31658249,16.0976311 2.68341751,16.0976311 2.29289322,15.7071068 C1.90236893,15.3165825 1.90236893,14.6834175 2.29289322,14.2928932 L8.29289322,8.29289322 C8.67147216,7.91431428 9.28105859,7.90106866 9.67572463,8.26284586 L15.6757246,13.7628459 C16.0828436,14.1360383 16.1103465,14.7686056 15.7371541,15.1757246 C15.3639617,15.5828436 14.7313944,15.6103465 14.3242754,15.2371541 L9.03007575,10.3841378 L3.70710678,15.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(9.000003, 11.999999) rotate(-270.000000) translate(-9.000003, -11.999999) "></path>
																	</g>
																</svg>
															</span>
															<div class="card-label pl-4 d-flex justify-content-between align-items-center">
																<div class="d-flex align-items-center">
																	<div class="text-dark-100 font-weight-bold mr-3">
																		{{pro.NOMBRE_INRTERFAZ}}
																	</div>
																	<div>
																		<span class="label label-lg label-light-warning label-inline mr-3" v-if="pro.COMPLETADO == 1">
																			En revisión
																		</span>
																		<!-- <span class="label label-lg label-light-success label-inline mr-3" v-if="pro.COMPLETADO == 3">
																			Aprobado
																		</span> -->
																		<div v-if="pro.COMPLETADO == 2">
																			<span class="label label-lg label-light-danger label-inline mr-3" data-toggle="popover" data-trigger="hover" 
																			data-html="true"
																			title="Comentarios por: Control de calidad" 
																			:data-content="pro.COMENTARIOS_CALIDAD"
																			style="cursor: pointer;"
																			>
																				Rechazada
																			</span>
																		</div>
																		<div v-if="pro.COMPLETADO == 3">
																			<span class="label label-lg label-light-success label-inline mr-3" data-toggle="popover" data-trigger="hover" 
																			data-html="true"
																			title="Comentarios por: Control de calidad" 
																			:data-content="pro.COMENTARIOS_CALIDAD"
																			style="cursor: pointer;"
																			>
																				Aprobado
																			</span>
																		</div>

																	</div>
																</div>
															</div>
															<div class="checkbox-inline">
																<label class="checkbox checkbox-lg"  @click.stop>
																	<input type="checkbox" v-model="pro.SELECTED" name="Checkboxes2" :disabled="pro.COMPLETADO == 3">
																	<span></span>															
																</label>
															</div>
														</div>
													</div>
													<div :id="'collapse' + index" class="collapse" >
														<div class="container ml-3 mt-3">
															<div class="row">
																<div class="col-md-6 border-right" style="max-height: 50vh; overflow-y: auto;">
																	<div class="overlay">
																		<a class="text-dark-100 font-weight-bold">Evidencia fotográfica</a>
																		<!-- <div class="row">
																			<div class="container d-flex justify-content-center">
																				<div class="col-xl-12">
																					<div class="form-group row">
																						<label class="col-3 col-form-label">Procesos</label>
																						<div class="col-9">
																							<div class="input-group">
																							<div class="input-group-prepend"><span class="input-group-text"><i class="la la-list icon-lg icon-lg"></i></span></div>
																								<select class="form-control" id="exampleSelect1" v-model="pro.ID_PREGUNTA" :disabled="pro.COMPLETADO == 3">
																									<option value="null">Selecciona un proceso</option>
																									<option v-for="pregunta in preguntas_checklist" :value="pregunta.ID">{{pregunta.PREGUNTA}}</option>
																								</select>
																							</div>
																						</div>
																						<div class="text-center col-12">
																							<span class="form-text text-muted">Selecciona el proceso para agregar la evidencia</span>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div> -->
																		<div class="overlay-wrapper text-center mt-5" v-for="(evidencia, index_evi) in pro.EVIDENCIA_FOTOGRAFICA" v-if="pro.NOMBRE === 'EVALUACIÓN PREVIA DE LA REPARACIÓN' && evidencia.EVALUACION_PREVIA == 1">
																			<!-- <img v-if="evidencia.IMAGENES.find(imagen => imagen.PRINCIPAL == 1 && imagen.ARCHIVADO == 0)" 
																				:src="REPO + evidencia.IMAGENES.find(imagen => imagen.PRINCIPAL == 1 && imagen.ARCHIVADO == 0).EVIDENCIA"
																				class="mw-40 w-200px h-200px"> -->
																			<!-- Si no hay imagen principal, mostrar la imagen "no-image" -->
																			<!-- <img v-else src="assets/media/clever/no-image.png" class="mw-40 w-200px h-200px"> 																	 -->
																			<div class="symbol-group symbol-hover d-flex justify-content-center mt-5">
																				<!-- <div class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm mr-3" @click="btn_fotos_evidencia(evidencia.ID, pro.ID_PROCESO, index, index_evi)">
																					<span class="symbol-label font-weight-bold">{{evidencia.IMAGENES.length - evidencia.IMAGENES.filter(imagen => imagen.ARCHIVADO == 1).length}}</span>
																				</div> -->
																				<a @click="btn_fotos_evidencia(evidencia.ID, pro.ID_PROCESO, index, index_evi)" class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm mr-3">
																					<i class="la la-file-image-o "></i>
																					<span class="pulse-ring"></span>
																					<span class="symbol-label font-weight-bold">{{evidencia.IMAGENES.length - evidencia.IMAGENES.filter(imagen => imagen.ARCHIVADO == 1).length}}</span>
																				</a>
																				<a class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm" @click="btn_agregar_fotos(evidencia.ID, pro.ID_PROCESO, index, index_evi, pro.ID_PREGUNTA)" data-toggle="tooltip" title="Agregar imagen" v-if="pro.COMPLETADO != 3">
																					<i class="ki ki-solid-plus"></i>
																					<span class="pulse-ring"></span>
																				</a>	
																			</div>																	
																			<p class="mt-2">
																				{{ evidencia.NOMBRE_EVIDENCIA }}
																			</p>														
																		</div>
																		<div class="overlay-wrapper text-center mt-5" v-for="(evidencia, index_evi) in pro.EVIDENCIA_FOTOGRAFICA" v-if="pro.NOMBRE != 'EVALUACIÓN PREVIA DE LA REPARACIÓN' && evidencia.EVALUACION_PREVIA == 0">
																			<!-- <img v-if="evidencia.IMAGENES.find(imagen => imagen.PRINCIPAL == 1 && imagen.ARCHIVADO == 0)" 
																				:src="REPO + evidencia.IMAGENES.find(imagen => imagen.PRINCIPAL == 1 && imagen.ARCHIVADO == 0).EVIDENCIA"
																				class="mw-40 w-200px h-200px"> -->
																			<!-- Si no hay imagen principal, mostrar la imagen "no-image" -->
																			<!-- <img v-else src="assets/media/clever/no-image.png" class="mw-40 w-200px h-200px"> 																	 -->
																			<div class="symbol-group symbol-hover d-flex justify-content-center mt-5">
																				<!-- <div class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm mr-3" @click="btn_fotos_evidencia(evidencia.ID, pro.ID_PROCESO, index, index_evi)">
																					<span class="symbol-label font-weight-bold">{{evidencia.IMAGENES.length - evidencia.IMAGENES.filter(imagen => imagen.ARCHIVADO == 1).length}}</span>
																				</div> -->
																				<a @click="btn_fotos_evidencia(evidencia.ID, pro.ID_PROCESO, index, index_evi)" class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm mr-3">
																					<i class="la la-file-image-o "></i>
																					<span class="pulse-ring"></span>
																					<span class="symbol-label font-weight-bold">{{evidencia.IMAGENES.length - evidencia.IMAGENES.filter(imagen => imagen.ARCHIVADO == 1).length}}</span>
																				</a>
																				<a class="btn btn-icon btn-light-primary pulse pulse-primary btn-sm" @click="btn_agregar_fotos(evidencia.ID, pro.ID_PROCESO, index, index_evi, pro.ID_PREGUNTA)" data-toggle="tooltip" title="Agregar imagen" v-if="pro.COMPLETADO != 3">
																					<i class="ki ki-solid-plus"></i>
																					<span class="pulse-ring"></span>
																				</a>	
																			</div>																	
																			<p class="mt-2">
																				{{ evidencia.NOMBRE_EVIDENCIA }}
																			</p>														
																		</div>
																	</div>															
																</div>
																
																<div class="col-md-6" style="max-height: 50vh; overflow-y: auto;">
																	<div style="display: flex; justify-content: space-between;">
																		<a class="text-dark-100 font-weight-bold">Tabla de información</a>
																		<button type="button" class="btn grey btn-primary" v-if="pro.COMPLETADO == 0 || pro.COMPLETADO == '2'" @click="acompletar_danio('COMPLETADO',index)">Completar</button>
																		<!-- <button v-if="pro.COMPLETADO == 1 || pro.COMPLETADO == '1'" @click="pro.COMPLETADO = 0" class="btn">
																			<span class="svg-icon svg-icon-primary svg-icon-2x" ><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																				<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																					<polygon points="0 0 24 0 24 24 0 24"/>
																					<path d="M6.26193932,17.6476484 C5.90425297,18.0684559 5.27315905,18.1196257 4.85235158,17.7619393 C4.43154411,17.404253 4.38037434,16.773159 4.73806068,16.3523516 L13.2380607,6.35235158 C13.6013618,5.92493855 14.2451015,5.87991302 14.6643638,6.25259068 L19.1643638,10.2525907 C19.5771466,10.6195087 19.6143273,11.2515811 19.2474093,11.6643638 C18.8804913,12.0771466 18.2484189,12.1143273 17.8356362,11.7474093 L14.0997854,8.42665306 L6.26193932,17.6476484 Z" fill="#000000" fill-rule="nonzero" transform="translate(11.999995, 12.000002) rotate(-180.000000) translate(-11.999995, -12.000002) "/>
																				</g>
																			</svg></span>
																		</button> -->
																	</div>
																	<div class="overlay-wrapper text-center mt-5 mb-5 form-inline">
																		
																		<div class="form-group mr-3 mb-4">
																			<label for="fecha" class="mr-4 col-3">Fecha:</label>
																			<input type="date" class="form-control col-8" id="fecha" v-model="pro.FECHA" :disabled="pro.COMPLETADO == 3">
																		</div>

																		<div class="form-group mr-3 mb-4">
																			<label for="extraccionMaxima" class="mr-2 col-3">Extracción máxima CW:</label>
																			<input type="text" class="form-control col-6" id="extraccionMaxima" placeholder="mm" v-model="pro.EXTRACCION_MAXIMA_CW":disabled="pro.COMPLETADO == 3">
																		</div>
																		
																		<div class="form-group mr-3 mb-4">
																			<label for="extraccionMinima" class="mr-2 col-3">Extracción mínima SW:</label>
																			<input type="text" class="form-control col-6" id="extraccionMinima" placeholder="mm" v-model="pro.EXTRACCION_MINIMA_SW":disabled="pro.COMPLETADO == 3">
																		</div>

																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO'">
																			<label for="espesorNucleo" class="mr-2 col-3">Espesor del Núcleo:</label>
																			<input type="text" class="form-control col-6" id="espesorNucleo" placeholder="Espesor" v-model="pro.ESPESOR_NUCLEO":disabled="pro.COMPLETADO == 3">
																		</div>

																	</div>
																	
																	<div class="text-center mt-5">
																		<p class="mt-4">Comentarios</p>
																		<textarea type="text" class="form-control" v-model="pro.COMENTARIOS" :disabled="pro.COMPLETADO == 3"></textarea>
																	</div>

																	<div class="overlay-wrapper text-center mt-5 mb-5 form-inline">
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO' || pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA' || pro.NOMBRE == 'EVALUACIÓN PREVIA DE LA REPARACIÓN'">
																			<label for="temperaturaAmbiente" class="mr-2 col-3">Temperatura ambiente al inicio (°C):</label>
																			<input type="text" class="form-control col-6" id="temperatauraAmbiente" placeholder="(°C)" v-model="pro.TEMPERATURA_AMBIENTE_INICIO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO' || pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA' || pro.NOMBRE == 'EVALUACIÓN PREVIA DE LA REPARACIÓN'">
																			<label for="humedadRelativa" class="mr-2 col-3">Humedad relativa (%):</label>
																			<input type="text" class="form-control col-6" id="humedadRelativa" placeholder="(%)" v-model="pro.HUMEDAD_RELATIVA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'EVALUACIÓN PREVIA DE LA REPARACIÓN'">
																			<label for="lugarReparacion" class="mr-2 col-3">Lugar de la reparación:</label>
																			<input type="text" class="form-control col-6" id="lugarReparacion" placeholder="Lugar de la reparación" v-model="pro.POSICION" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'EVALUACIÓN PREVIA DE LA REPARACIÓN'">
																			<label for="profundidad" class="mr-2 col-3">Profundidad:</label>
																			<input type="text" class="form-control col-6" id="profundidad" placeholder="Profundidad" v-model="pro.PROFUNDIDAD" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO' || pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="temperaturaSuperficie" class="mr-2 col-3">Temperatura de la superficie (°C):</label>
																			<input type="text" class="form-control col-6" id="temperatauraSuperficie" placeholder="(°C)" v-model="pro.TEMPERATURA_SUPERFICIE" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="cwMax" class="mr-2 col-3">CW max (mm):</label>
																			<input type="text" class="form-control col-6" id="cwMax" placeholder="(mm)" v-model="pro.CW_MAX" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="swMax" class="mr-2 col-3">SW max (mm):</label>
																			<input type="text" class="form-control col-6" id="swMax" placeholder="(mm)" v-model="pro.SW_MAX" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="proveedorFibra" class="mr-2 col-3">Proveedor de fibra:</label>
																			<input type="text" class="form-control col-6" id="proveedorFibra" placeholder="Proveedor fibra" v-model="pro.PROVEEDOR_FIBRA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="loteFibra" class="mr-2 col-3">Número de lote de fibras:</label>
																			<input type="text" class="form-control col-6" id="loteFibra" placeholder="Lote fibras" v-model="pro.NUMERO_LOTE_FIBRAS" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="numeroCapas" class="mr-2 col-3">Número de capas:</label>
																			<input type="text" class="form-control col-6" id="numeroCapas" placeholder="Número de capas" v-model="pro.NUMERO_CAPAS" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="descripcionCapas" class="mr-2 col-3">Descripción de capas:</label>
																			<input type="text" class="form-control col-6" id="descripcionCapas" placeholder="Descripción de capas" v-model="pro.DESCRIPCION_CAPAS" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="nuclreoCW" class="mr-2 col-3">Núcleo CW (mm):</label>
																			<input type="text" class="form-control col-6" id="nuclreoCW" placeholder="Núcleo CW (mm)" v-model="pro.NUCLEO_CW" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="nuclreoSW" class="mr-2 col-3">Núcleo SW (mm):</label>
																			<input type="text" class="form-control col-6" id="nuclreoSW" placeholder="Núcleo SW (mm)" v-model="pro.NUCLEO_SW" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="tipoNucleo" class="mr-2 col-3">Tipo de núcleo:</label>
																			<input type="text" class="form-control col-6" id="tipoNucleo" placeholder="Tipo" v-model="pro.TIPO_NUCLEO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="loteNucleo" class="mr-2 col-3">Número de lote del núcleo:</label>
																			<input type="text" class="form-control col-6" id="loteNucleo" placeholder="Lote nucleo" v-model="pro.NUMERO_LOTE_NUCLEO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="tipoResina" class="mr-2 col-3">Tipo de resina:</label>
																			<input type="text" class="form-control col-6" id="tipoResina" placeholder="Tipo resina" v-model="pro.TIPO_RESINA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="loteResina" class="mr-2 col-3">Número de lote de la resina:</label>
																			<input type="text" class="form-control col-6" id="loteResina" placeholder="Lote resina" v-model="pro.NUMERO_LOTE_RESINA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="caducidadResina" class="mr-2 col-3">Caducidad de la resinas:</label>
																			<input type="date" class="form-control col-6" id="caducidadResina" v-model="pro.CADUCIDAD_RESINA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="tipoEndurecedor" class="mr-2 col-3">Tipo de endurecedor:</label>
																			<input type="text" class="form-control col-6" id="tipoEndurecedor" placeholder="Tipo endurecedor" v-model="pro.TIPO_ENDURECEDOR" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="loteEndurecedor" class="mr-2 col-3">Número de lote endurecedor:</label>
																			<input type="text" class="form-control col-6" id="loteEndurecedor" placeholder="Lote endurecedor" v-model="pro.NUMERO_LOTE_ENDURECEDOR" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="caducidadEndurecedor" class="mr-2 col-3">Caducidad del endurecedor:</label>
																			<input type="date" class="form-control col-6" id="caducidadEndurecedor" v-model="pro.CADUCIDAD_ENDURECEDOR" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO DE LAMINACIÓN'">
																			<label for="laminadoUtilizado" class="mr-2 col-3">Sistema de laminación utilizado:</label>
																			<input type="text" class="form-control col-6" id="laminadoUtilizado" placeholder="Sistema de laminación utilizado" v-model="pro.LAMINADO_UTILIZADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO DE LAMINACIÓN'">
																			<label for="resinaUtilizada" class="mr-2 col-3">Resina utilizada:</label>
																			<input type="text" class="form-control col-6" id="resinaUtilizada" placeholder="Resina utilizada" v-model="pro.RESINA_UTILIZADA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'APLICACIÓN DE RELLENO'">
																			<label for="pinturaUtilizada" class="mr-2 col-3">Relleno utilizado:</label>
																			<input type="text" class="form-control col-6" id="pinturaUtilizada" placeholder="Pintura utilizada" v-model="pro.SISTEMA_PINTURA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE'">
																			<label for="selladorBorde" class="mr-2 col-3">Sellador de borde utilizado:</label>
																			<input type="text" class="form-control col-6" id="selladorBorde" placeholder="Sellador de borde" v-model="pro.SELLADOR_BORDE" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE PINTURA' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="tipoPintado" class="mr-2 col-3">Tipo de pintado:</label>
																			<input type="text" class="form-control col-6" id="tipoPintado" placeholder="Tipo de pintado" v-model="pro.TIPO_PINTADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="cantidadUtilizada" class="mr-2 col-3">Cantidad utilizada:</label>
																			<input type="text" class="form-control col-6" id="cantidadUtilizada" placeholder="Cantidad utilizada" v-model="pro.CANTIDAD_UTILIZADA" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="numeroLote" class="mr-2 col-3">Número de lote:</label>
																			<input type="text" class="form-control col-6" id="numeroLote" placeholder="Número de lote" v-model="pro.NUMERO_LOTE" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="fechaCaducidad" class="mr-2 col-3">Fecha de caducidad:</label>
																			<input type="date" class="form-control col-6" id="fechaCaducidad" v-model="pro.FECHA_CADUCIDAD" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO DE LAMINACIÓN'">
																			<label for="resinaUtilizada" class="mr-2 col-3">Vacío (bar):</label>
																			<input type="text" class="form-control col-6" id="resinaUtilizada" placeholder="Vacío (bar)" v-model="pro.VACIO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO ADHESIVO'">
																			<label for="adhesivoUtilizado" class="mr-2 col-3">Adhesivo utilizado:</label>
																			<input type="text" class="form-control col-6" id="adhesivoUtilizado" placeholder="Adhesivo utilizado" v-model="pro.ADHESIVO_UTILIZADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO ADHESIVO'">
																			<label for="loteAdhesivo" class="mr-2 col-3">Número de lote de adhesivo:</label>
																			<input type="text" class="form-control col-6" id="loteAdhesivo" placeholder="Lote adhesivo" v-model="pro.NUMERO_LOTE_ADHESIVO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO ADHESIVO'">
																			<label for="caducidadAdhesivo" class="mr-2 col-3">Caducidad del adhesivo:</label>
																			<input type="date" class="form-control col-6" id="caducidadAdhesivo" v-model="pro.CADUCIDAD_ADHESIVO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="temperaturaCurado" class="mr-2 col-3">Temperatura de curado:</label>
																			<input type="text" class="form-control col-6" id="temperaturaCurado" placeholder="Temperatura de curado" v-model="pro.TEMPERATURA_CURADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'REMPLAZO DE NUCLEO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO' || pro.NOMBRE == 'CURADO DE LAMINACIÓN' || pro.NOMBRE == 'CURADO ADHESIVO' || pro.NOMBRE == 'APLICACIÓN DE RELLENO' || pro.NOMBRE == 'APLICACIÓN DE SELLADOR DE BORDE' || pro.NOMBRE == 'APLICACIÓN DE PINTURA'">
																			<label for="tiempoCurado" class="mr-2 col-3">Tiempo de curado:</label>
																			<input type="text" class="form-control col-6" id="tiempoCurado" placeholder="Tiempo curado" v-model="pro.TIEMPO_CURADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="inicioTemperaturaCurado" class="mr-2 col-3">Inicio de temperatura de curado:</label>
																			<input type="text" class="form-control col-6" id="inicioTemperaturaCurado" placeholder="(°C)" v-model="pro.INICIO_TEMPERATURA_CURADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="temperaturaMediaCurado" class="mr-2 col-3">Temperatura media de curado:</label>
																			<input type="text" class="form-control col-6" id="temperaturaMediaCurado" placeholder="(°C)" v-model="pro.TEMPERATURA_MEDIA_CURADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																		<div class="form-group mr-3 mb-4" v-if="pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO' || pro.NOMBRE == 'LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO'">
																			<label for="temperaturaFinCurado" class="mr-2 col-3">Temperatura fin de curado:</label>
																			<input type="text" class="form-control col-6" id="temperaturaFinCurado" placeholder="(°C)" v-model="pro.TEMPERATURA_FIN_CURADO" :disabled="pro.COMPLETADO == 3">
																		</div>
																	</div>
																</div>
															</div>
														</div>												
													</div>
												</div>
											</div>			
										</transition-group>						
									</draggable>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade text-left" id="modal-subir-fotos" tabindex="-1" role="dialog"  aria-modal="false">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" >Agregar fotos</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body" >
					<div class="container">
						<div class="d-flex align-items-center justify-content-end mb-5">
							<button @click="agregar_evidencia()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2 justify-content-right" data-toggle="tooltip" data-placement="top" data-original-title="Agrega un nuevo daño a un aerogenerador"> Agregar Evidencia</button>
						</div>
						
						<div class="tab-content pt-5" id="scrollableDiv" style="max-height: 70vh; overflow-y: auto; overflow-x: hidden;">
							<!--begin::Tab Content-->
							<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
								<section id="galery" class="container">
									<div class="row d-flex justify-content-center" v-if="imagenes_evidencias.length > 0">
										<div class="col-lg-4"  v-for="(foto, index) in imagenes_evidencias" >
											<div class="card card-custom overlay">
												<div class="card-body p-0">
													<div class="overlay-wrapper image-container">
														<img :src="REPO + foto.EVIDENCIA" alt="" class="" loading="lazy" data-toggle="lightbox">
													</div>
													<div class="overlay-layer">
														<a v-on:click="asignar_foto(foto)" href="#" class="btn btn-clean btn-icon mr-2" style="margin: 10px;"><i class="fas fa-plus text-primary"></i></a>
													</div>
												</div>
											</div>
										</div>									
									</div>
									<template v-else>
										<tr class="d-flex justify-content-center align-items-center" style="height: 52vh;">
											<td colspan="14" class="text-center">
												<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
												<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado evidencias.</h5>
										</tr>
									</template>
								</section>						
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
	<div class="modal fade text-left" id="modal-fotos-evidencia" tabindex="-1" role="dialog"  aria-modal="false">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" >Evidencia fotográfica</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body" style="max-height: 80vh; overflow-y: auto; overflow-x: hidden;">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<section class="container">
								<div class="row d-flex justify-content-center">
									<div class="col-lg-4" v-for="(foto, index) in procesos[index_proceso].EVIDENCIA_FOTOGRAFICA[index_evidencia].IMAGENES" v-if="foto.ARCHIVADO == 0" >
										<div class="card card-custom overlay">
											<div class="card-body p-0">
												<div class="overlay-wrapper image-container">
													<img :src="REPO + foto.EVIDENCIA" loading="lazy" alt="">
												</div>
												<div class="overlay-layer">
													<!-- <a v-on:click="asignar_foto_principal(foto)" href="#" class="btn btn-clean btn-icon mr-2" style="margin: 10px;"><i class="fas fa-check text-primary"></i></a> -->
													<a :href="REPO + foto.EVIDENCIA" class="btn btn-clean btn-icon mr-2" target="_blank" style="margin: 10px;"><i class="la la-eye text-primary"></i></a>
													<a v-on:click="eliminar_foto(foto)" href="#" class="btn btn-clean btn-icon mr-2" style="margin: 10px;" v-if="procesos[index_proceso].COMPLETADO != 3" ><i class="fas fa-trash text-danger"></i></a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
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

<div class="modal fade text-left" id="modalDropzone" tabindex="-1" role="dialog"  aria-modal="false">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Evidencia fotográfica</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-12">
						<!-- <div id="dropzone_imagenes" class="dropzone dropzone-default dropzone-success dz-clickable p-25">
							<div class="dropzone-msg dz-message needsclick">
								<h3 class="dropzone-msg-title">
									Agrega tu evidencia fotográfica
								</h3> 
								<span class="dropzone-msg-desc">Arrastralos o da click aqui</span>
							</div>
						</div> -->
						<div id="dropzone_imagenes" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
							<div class="dropzone-msg dz-message needsclick" >
								<h3 class="dropzone-msg-title">
									Solo archivos: jpg, jpeg, png
								</h3> 
								<span class="dropzone-msg-desc">Arrastra tus archívos y suéltalos aqui o haz clic aquí.</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Cerrar</button>
				<!-- <button type="button" id="refresh" class="btn grey btn-secondary" @click="subir_evidencias()">Agregar Evidencia</button> -->

			</div>
		</div>
	</div>
</div>

<?= $_REQUEST['ID_PROYECTO'] ? '<script>var ID_PROYECTO = ' . $_REQUEST['ID_PROYECTO'] . '</script>' : '<script>var ID_PROYECTO = null </script>' ?>
<?= $_REQUEST['ID_COMPONENTE_AEROGENERADOR'] ? '<script>var ID_COMPONENTE_AEROGENERADOR = ' . $_REQUEST['ID_COMPONENTE_AEROGENERADOR'] . '</script>' : '<script>var ID_COMPONENTE_AEROGENERADOR = null </script>' ?>
<?= $_REQUEST['ID_DANIO'] ? '<script>var ID_DANIO = ' . $_REQUEST['ID_DANIO'] . '</script>' : '<script>var ID_DANIO = null </script>' ?>
<?= $_REQUEST['ID_AEROGENERADOR'] ? '<script>var ID_AEROGENERADOR = ' . $_REQUEST['ID_AEROGENERADOR'] . '</script>' : '<script>var ID_AEROGENERADOR = null </script>' ?>