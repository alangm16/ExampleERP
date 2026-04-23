<style>
	#modal-galeria-fotos .modal-body {
		max-height: 400px;
		/* Ajusta la altura máxima según tus necesidades */
		overflow-y: auto;
	}

	.select2-container {
		width: 100% !important;
		/* Ajusta el ancho del contenedor del select2 */
	}

	.img-container {
      width: 350px;
      height: 250px;
      overflow: hidden; /* Para asegurar de que la imagen no se salga del contenedor */
	  justify-content: center; /* Centra la imagen horizontalmente */
	  align-items: center; /* Centra la imagen verticalmente */
    }

    .img-container img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ajusta la imagen para que cubra todo el contenedor sin distorsión */
    }

</style>



<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 v-if="vistaIsNuevo" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Agregar equipo nuevo
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar equipo
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaIsNuevo" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{textNombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="guardar(1)" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos">
					Guardar datos
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -15px;">
				<!-- <div class="card-header">
					<h6 class="card-title">
						Datos generales
					</h6>
				</div> -->
				<div class="card-header card-header-tabs-line" style="min-height: fit-content;">
					<div class="card-toolbar" style="height: fit-content;">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" v-if="!consumible">
							<li class="nav-item mr-3">
								<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="mostrar_formulario(0)">
									<span class="nav-text font-size-lg">Equipo</span>
								</button>
							</li>
							<li class="nav-item mr-3">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="mostrar_formulario(1)">
									<span class="nav-text font-size-lg">Consumibles</span>
								</button>
							</li>
						</ul>
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" v-else>
							<li class="nav-item mr-3">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="" @click="mostrar_formulario(0)">
									<span class="nav-text font-size-lg">Equipo</span>
								</button>
							</li>
							<li class="nav-item mr-3">
								<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="" @click="mostrar_formulario(1)">
									<span class="nav-text font-size-lg">Consumibles</span>
								</button>
							</li>
						</ul>
					</div>
				</div>
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form">
						<div class="card-body" v-if="mostrarFormulario == 0">
							<div class="form-group row">
								<div class="col-12">
									<label>Imagen</label>
								</div>
								<div v-if="foto_selected.length == 0" class="col-12 d-flex justify-content-md-center mb-3">
									<div class="image-input image-input-outline" v-bind:class="[ vistaIsNuevo ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
										<div class="image-input-wrapper" id="image-wrapper"></div>
										<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
											<i class="fa fa-pen icon-sm text-muted"></i>
											<input ref="fileInput" type="file" name="imagen" accept=".png, .jpg, .jpeg">
											<input type="hidden" name="imagen_remove">
										</label>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
									</div>
								</div>
								<div v-else class="col-12 d-flex justify-content-md-center mb-3">
									<div class="row justify-content-md-center">
										<div class="col-md-5 col-xxl-5 col-lg-5  justify-content-md-center mb-5">
											<div class="card card-custom card-shadowless">
												<div class="card-body p-0">
													<div class="overlay">
														<div class="overlay-wrapper rounded bg-light text-center">
															<img :src="base + foto_selected.IMAGEN" alt="" class="mw-100" style="width: 800px; height:300px;">
														</div>
														<div class="overlay-layer">
															<a v-on:click="borrar_foto()" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-12 d-flex justify-content-md-center">
									<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="open_galeria()">
										Elegir de Galería
									</a>
								</div>
							</div>

							<div class="form-group row">
								<div class="col-lg-4">
									<label>Equipo</label>
									<!-- Renderizado condicional del input de texto o el select -->
									<div v-if="!showBuscarButton">
										<!-- Si la casilla "Otros Equipos" no está marcada, mostrar el select -->
										<!-- <select name="equipos" id="select_equipo" data-show-subtext="false" v-model="selectEquipoSeleccionado" data-live-search="true" class="selectpicker form-control select2" @change="actualizarMarcaModelo()">										
										</select> -->
										<select @input="actualizarMarcaModelo()" class="form-control form-control-sm form-control-solid ml-3 px-3" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un equipo" data-var-name="selectEquipoSeleccionado" v-select2-app-productos-cliente >
														<option :value="null">Todos los equipo</option>
														<option v-for="equipo in equipos" :value="equipo.ID"> {{ equipo.DESCRIPCION_GENERAL }} </option>
													</select>
										<!-- <select ref="mySelect2"></select> -->
									</div>
									<div v-else >
										<!-- Si la casilla "Otros Equipos" está marcada, mostrar un input de texto -->
										<input type="text" class="form-control" placeholder="Nombre del equipo" v-model="selectEquipoSeleccionado">
									</div>

									<!-- Casilla de verificación para seleccionar si mostrar el input de texto -->
									<div class="input-group mt-3">
										<div class="checkbox-container">
											<input type="checkbox" id="showBuscarButton" v-model="showBuscarButton" @change="resetEquipoSeleccionado">
											<label for="showBuscarButton">Otros Equipos</label>
										</div>
									</div>
								</div>
							
								
									<div class="col-lg-4">
										<label>Marca</label>
										<!-- Renderizado condicional del input de texto -->
										<input v-if="showBuscarButton" type="text" class="form-control" placeholder="Marca del equipo" id="textMarca" v-model="textMarca">

										<select v-else-if="!showBuscarButton && textMarcaOpciones.length > 0" v-model="textMarca" class="form-control datatable-input" id="textMarca" @change="actualizarModelo()">
											<option value="" disabled selected>Selecciona una marca</option>
											<template v-for="marca in textMarcaOpciones">
												<option :value="marca.MARCA_REFERENCIA">{{marca.MARCA_REFERENCIA}}</option>
											</template>
										</select>

										<input v-else-if="!showBuscarButton && textMarcaOpciones.length == 0" type="text" class="form-control" placeholder="Marca del equipo" id="textMarca" v-model="textMarca" disabled />
										<span class="form-text text-danger" v-show="errors_inputs.includes('MARCA')">La marca es obligatoria</span>
									</div>
									<div class="col-lg-4">
										<label>Modelo</label>
										<!-- Renderizado condicional del input de texto -->
										<input v-if="showBuscarButton" type="text" class="form-control" placeholder="Modelo del equipo" id="textModelo" v-model="textModelo">
										<!-- Si la casilla "Otros Equipos" no está marcada, mostrar el input deshabilitado -->
										<input v-else type="text" class="form-control" placeholder="Modelo del equipo" id="textModelo" v-model="textModelo" disabled />
										<span class="form-text text-danger" v-show="errors_inputs.includes('MODELO')">El modelo es obligatorio</span>
									</div>	
							</div>							
							
							<div class="form-group row">
								<div class="col-lg-4">
									<label>Proveedor</label>
									<input id="textProveedor" type="text" class="form-control" placeholder="Escribe el nombre del proveedor" v-model="textProveedor"/> 
									<span class="form-text text-danger" ></span>
								</div>

								<div class="col-lg-4">
									<label>Número de serie</label>
									<input type="text" class="form-control" placeholder="Escribe el número de serie" id="textNumSerie" v-model="textNumSerie" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('NUMERO_SERIE')">El número de serie es obligatorio</span>
								</div>
								
								<div class="col-lg-4">
									<label>Tipo de Normativa</label>
									<input id="textNormativa" type="text" class="form-control" placeholder="Escribe la normativa" v-model="textNormativa"/>
								</div>
							</div>
							
							<div class="form-group row">
								<div class="col-lg-4">
									<label>Categoría</label>
									<div class="input-group mb-6">
										<select v-model="eppepc" class="form-control datatable-input" id="selectCategoria" @change="filtroFamilias()">
											<option value="" disabled selected>Selecciona la categoría del equipo</option>
											<template v-for="c in categorias">
												<option :value="c.ID">{{c.NOMBRE}}</option>
											</template>
										</select>
									</div>									
								</div>
								<div class="col-lg-4" v-if="familiasCheck.length > 0">
									<label>Familia</label>
									<div class="input-group mb-6">
										<select v-model="familia" class="form-control datatable-input" id="selectCategoria">
											<option value="" disabled selected>Selecciona la familia del equipo</option>
											<template v-for="f in familias">
												<option :value="f.ID">{{f.NOMBRE}}</option>
											</template>
										</select>
									</div>									
								</div>
								<div class="col-lg-4">
									<label>Revisión</label>
									<div class="input-group mb-6">
										<select v-model="revision" class="form-control datatable-input" id="selectRevision">
											<option value="" disabled selected>Selecciona tipo de revisión requerida</option>
											<option value="Inspección anual">Inspección anual</option>
											<option value="Calibración">Calibración</option>
											<option value="Verificación">Verificación</option>
											<option value="Prueba de ensayo">Prueba de ensayo</option>
										</select>
									</div>									
								</div>
								<div class="col-lg-4">
									<label>Parque</label>
									<div class="input-group mb-3">
										<select v-model="parque" class="form-control datatable-input" id="selectParque">
											<option value="" disabled selected>Selecciona un parque</option>
											<template v-for="p in parques">
												<option :value="p.ID">{{p.NOMBRE}}</option>
											</template>
										</select>
									</div>														
								</div>
							</div>									
							
							<div class="form-group row">
								<div class="col-lg-4">
									<label>Fecha de fabricación</label>
									<div class="input-group date">
										<input id="datepicker" name="fecha" type="text" class="form-control" placeholder="Seleccione una fecha" />
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>									
								</div>

								<!--Inicia campo de duracion--> 
								<div class="col-lg-4">
									<label>Duracion del Equipo</label>
									<div class="input-group mb-3">
										<select @change="calcular()" id="selectDuracion" class="form-control datatable-input" > 
											<option value="" disabled selected>Selecciona el año correspondiente</option>
											<option value="1">1 año</option>
											<option value="5">5 años</option>
											<option value="10">10 años</option>
											<option value="15">15 años</option>
										</select>
									</div> 
								</div>
						
								<div class="col-lg-4">
									<label>Fecha de caducidad</label>
									<div class="input-group date">
										<input id="datepicker3" name="fecha3" type="text" class="form-control" placeholder="Seleccione una fecha" disabled/>
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>									
								</div>
							</div>

							<div class="form-group row">
								<div class="col-lg-4">
									<label>Periocidad de inspección</label>
									<div class="input-group mb-3">
										<div class="input-group-prepend">
											<label class="input-group-text" for="selectPeriodo">1</label>
										</div>
										<select @change="calcular()" class="form-control datatable-input" id="selectPeriodo">
											<option disabled selected>Selecciona una periocidad de inspección</option>
											<option value="dia">Día</option>
											<option value="semana">Semana</option>
											<option value="mes">Mes</option>
											<option value="año">Año</option>
										</select>
									</div>									
								</div>
								<div class="col-lg-4">
									<label>Próxima inspección</label>
									<div class="input-group date">
										<input id="datepicker4" name="fecha4" type="text" class="form-control" placeholder="Seleccione una fecha" />
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>									
								</div>	

								<div class="col-lg-4">
									<label>Puesta en Servicio</label>
									<div class="input-group date">
										<input id="datepicker5" name="fecha5" type="text" class="form-control" placeholder="Seleccione una fecha"/>
										<div class="input-group-append">
											<span class="input-group-text">
												<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>									
								</div>	
							</div>					
							<div class="justify-content-md-center">
								<label>Caracteristicas</label>
									<textarea id="caracteristicasEpp" class="form-control" style="width: 100%; height: 100px; margin-bottom: 20px" placeholder="Escribe las caracteristicas del producto" v-model="caracteristicasEpp">
								</textarea>
							</div>
							<div class="form-group row">
								<div class="col-lg-12">	
									<label>Manual</label>
									<div v-bind:class="[ manual_pdf ? 'd-none':'' ]" class="col-12">
										<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="manual">
											<div class="dropzone-msg dz-message needsclick">
												<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
												<span class="dropzone-msg-desc">Solo archivos pdf</span>
											</div>
										</div>
									</div>
									<div v-bind:class="[ !manual_pdf ? 'd-none':'' ]" class="col-12">
										<div class="d-flex flex-column align-items-center">
											<!--begin: botton change file-->
											<div class="dropdown dropdown-inline align-self-end">
												<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													<i class="ki ki-bold-more-hor"></i>
												</a>
												<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
													<!--begin::Navigation-->
													<ul class="navi navi-hover py-5">
														<li class="navi-item">
															<a href="" class="navi-link">
																<span class="navi-icon">
																	<i class="flaticon2-delete"></i>
																</span>
																<span class="navi-text" @click="vaciar_dropzone()">Reemplazar</span>
															</a>
														</li>
													</ul>
													<!--end::Navigation-->
												</div>
											</div>
											<!--end: Tite-->
											<!--begin: Icon-->
											<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
											<!--end: Icon-->
											<!--begin: Tite-->
											<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + manual_pdf"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver manual.pdf</a>
											<!--end: Tite-->
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card-body" v-if="mostrarFormulario == 1">
							<div class="form-group row">
								<div class="col-12">
									<label>Imagen</label>
								</div>
								<div v-if="foto_selected.length == 0" class="col-12 d-flex justify-content-md-center mb-3">
									<div class="image-input image-input-outline" v-bind:class="[ vistaIsNuevo ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
										<div class="image-input-wrapper" id="image-wrapper"></div>
										<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
											<i class="fa fa-pen icon-sm text-muted"></i>
											<input ref="fileInput" type="file" name="imagen" accept=".png, .jpg, .jpeg">
											<input type="hidden" name="imagen_remove">
										</label>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
									</div>
								</div>
								<div v-else class="col-12 d-flex justify-content-md-center mb-3">
									<div class="row justify-content-md-center">
										<div class="col-md-5 col-xxl-5 col-lg-5  justify-content-md-center mb-5">
											<div class="card card-custom card-shadowless">
												<div class="card-body p-0">
													<div class="overlay">
														<div class="overlay-wrapper rounded bg-light text-center">
															<img :src="base + foto_selected.IMAGEN" alt="" class="mw-100" style="width: 800px; height:300px;">
														</div>
														<div class="overlay-layer">
															<a v-on:click="borrar_foto()" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-trash"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-12 d-flex justify-content-md-center">
									<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="open_galeria()">
										Elegir de Galería
									</a>
								</div>
							</div>

							<div class="form-group row">
								<div class="col-lg-4">
									<label>Equipo</label>
									<input type="text" class="form-control" id="textNombre" v-model="textNombre" placeholder="Escribe el nombre del equipo" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('NOMBRE')">El nombre del equipo es obligatorio</span>
								</div>
								<div class="col-lg-4">
									<label>Marca</label>
									<input type="text" class="form-control" placeholder="Escribe la marca del equipo" id="textMarca" v-model="textMarca" />
								</div>
								<div class="col-lg-4">
									<label>Modelo</label>
									<input type="text" class="form-control" placeholder="Escribe el modelo del equipo" id="textModelo" v-model="textModelo" />
								</div>
							</div>
							<div class="form-group row">
								<div class="col-lg-4">
									<label>Cantidad</label>
									<input type="number" class="form-control" placeholder="Escribe la cantidad existente del equipo" id="Cantidad" v-model="cantidad" @input="updateCantidad" min="0" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('CANTIDAD')">La cantidad es obligatoria</span>
								</div>
								<div class="col-lg-4">
									<label>Parque</label>
									<div class="input-group mb-3">
										<select v-model="parque" class="form-control datatable-input" id="selectParque">
											<option value="" disabled selected>Selecciona un parque</option>
											<template v-for="p in parques">
												<option :value="p.ID">{{p.NOMBRE}}</option>
											</template>
										</select>
									</div>									
								</div>
							</div>
							<div class="form-group row" v-if="cantidad > 0 && !consumible">							
								<label>Números de Serie</label>								
							</div>
							<div class="form-group row" v-if="cantidad > 0 && !consumible">
								<div class="col-lg-2 mb-5" v-for="(can, index) in cantidad" >									
									<div>
										<input type="number" class="form-control" placeholder="Escribe el número de serie del equipo." v-model="numero_serie[index]" />								
									</div>
								</div>
							</div>
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" class="btn btn-secondary" @click="cancel()">Cancel</button>
									<button type="button" class="btn btn-primary mr-2" @click="guardar(1)">Guardar datos</button>
								</div>
							</div>
						</div>
					</form>
				</div><!--begin::Card body-->
				
			</div><!--end::Card-->
			
		</div><!--end::Container-->
		

	<div class="modal fade text-left" id="modal-galeria-fotos" tabindex="-1" role="dialog" aria-modal="false">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header justify-content-start">
					<h4 class="modal-title">Galería de fotos</h4>
					<div class="ml-5" style="width: 245px;">
						<div class="input-group input-group-sm input-group-solid">
							<input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Palabras de búsqueda..." class="form-control">
							<div class="input-group-append">
								<span class="input-group-text">
									<span class="svg-icon">
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24"></rect>
												<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
												<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
											</g>
										</svg>
									</span>
								</span>
							</div>
						</div>
					</div>
					<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="limpiar_busqueda()">
						Limpiar Busqueda
					</a>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<div class="row">
								<div class="col-md-4 col-xxl-4 col-lg-4 mb-5" v-for="(foto, index) in ArraydataImage">
									<div class="card card-custom card-shadowless">
										<div class="card-body p-0">
											<div class="overlay">
												<div class="overlay-wrapper rounded bg-light text-center">
													<img :src="base + foto.IMAGEN" srcset="base + foto.IMAGEN 2x, base + foto.IMAGEN 4x" alt="" class="mw-100 img-container">
												</div>	
												<div class="overlay-layer">
													<a v-on:click="asignar_foto(foto)" href="#" class="btn font-weight-bolder btn-sm btn-light-primary" style="margin: 10px;"><i class="fas fa-check"></i></a>
												</div>
											</div>
										</div>
									</div>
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


</div>



<?= $_REQUEST['id'] ? '
	<script>var id = ' . $_REQUEST['id'] . '</script>' : '
	<script>var id = null; </script>'
?>
<?= $_REQUEST['consumible'] ? '
	<script>var consumible = ' . $_REQUEST['consumible'] . '</script>' : '
	<script>var consumible = null; </script>'
?>