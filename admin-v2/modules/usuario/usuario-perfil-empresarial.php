<style>
	.switchs {
		position: relative;
		display: inline-block;
		width: 50px;
		height: 24px;
	}

	.switchs input {
		opacity: 0;
		width: 0;
		height: 0;
	}

	.sliders {
		position: absolute;
		cursor: pointer;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background-color: #959595;
		-webkit-transition: .4s;
		transition: .4s;
		border-radius: 24px;
	}

	.sliders:before {
		position: absolute;
		content: "";
		height: 16px;
		width: 16px;
		left: 4px;
		bottom: 4px;
		background-color: #dfdfdf;
		-webkit-transition: .4s;
		transition: .4s;
		border-radius: 50%;
	}

	input:checked+.sliders {
		background-color: #2196F3;
	}

	input:focus+.sliders {
		box-shadow: 0 0 1px #2196F3;
	}

	input:checked+.sliders:before {
		-webkit-transform: translateX(26px);
		-ms-transform: translateX(26px);
		transform: translateX(26px);
	}

	.hex-select {
		display: none;
	}

	.hex-select-active {
		display: inline-block;
	}
	.hex-select-secondary {
		display: none;
	}

	.hex-select-active-secondary {
		display: inline-block;
	}
</style>

<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevaEmpresa" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Crear Perfil Empresarial
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar Perfil Empresarial
				</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span v-if="permalink" id="kt_subheader_total" class="text-dark-50 font-weight-bold">{{nombre}}</span>
				</div>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevaEmpresa" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_empresa(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Guardar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_empresa(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_empresa(3)" class="navi-link">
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
				<div v-if="!vistaNuevaEmpresa" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_empresa(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_empresa(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_empresa(3)" class="navi-link">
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
					<!--begin::Toolbar || Tabs navs-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" role="tablist">
							<!--begin::Item-->
							<li class="nav-item mr-3" role="presentation">
								<a class="nav-link active" id="ex1-tab-1" data-toggle="tab" href="#ex1-tabs-1" role="tab" aria-controls="ex1-tabs-1" aria-selected="true">
									<span class="nav-icon">
										<i class="fas fa-clipboard"></i>
									</span>
									<span class="nav-text font-size-lg">Configuración General</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3" role="presentation">
								<a class="nav-link" id="ex1-tab-2" data-toggle="tab" href="#ex1-tabs-2" role="tab" aria-controls="ex1-tabs-2" aria-selected="false">
									<span class="nav-icon">
										<i class="fa fa-bolt"></i>
									</span>
									<span class="nav-text font-size-lg">Tarjeta de Presentación</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3" role="presentation">
								<a class="nav-link" id="ex1-tab-3" data-toggle="tab" href="#ex1-tabs-3" role="tab" aria-controls="ex1-tabs-3" aria-selected="false">
									<span class="nav-icon">
										<i class="fas fa-id-badge"></i>
									</span>
									<span class="nav-text font-size-lg">Sitio Web</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar || Tabs navs-->
				</div>
				<!--end::Card header-->
				<!-- Tabs content -->
				<div class="tab-content" id="ex1-content">
					<div class="tab-pane fade show active" id="ex1-tabs-1" role="tabpanel" aria-labelledby="ex1-tab-1">
						<div class="container mt-5">
							<!--begin::Form-->
							<form class="form">
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Nombre</span>
									<div class="col-9">
										<input :disabled="es_usuario_empresarial" id="textNombre" v-model.trim="nombre" class="form-control form-control-lg form-control-solid" type="text" required><!-- v-on:blur="crear_permalink()" -->
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Permalink de Login</span>
									<div class="col-9">
										<input :disabled="es_usuario_empresarial" id="textPermalink" v-model.trim="permalink" class="form-control form-control-lg form-control-solid" type="text"><!-- :disabled="!vistaNuevaEmpresa" -->
										<span class="form-text text-muted">El permalink solo puede tener letras, números y guiones bajos o medios, sin caracteres especiales ni espacios </span>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Hashtag dentro del Panel</span>
									<div class="col-9">
										<input :disabled="es_usuario_empresarial" v-model.trim="hashtag" class="form-control form-control-lg form-control-solid" type="text" name="hashtag" id="hashtag">
										<span class="form-text text-muted">El hashtag debe de comenzar con #, y posteriormente solo debe tener letras, números y guiones bajos o medios, sin caracteres especiales ni espacios.</span>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Terminación Permalink</span>
									<div class="col-9">
										<div class="row align-items-center">
											<span class="col-3 nav-text text-lg-right font-size-lg font-weight-bold">Nombre-usuario-</span>
											<div class="col-9">
												<input :disabled="es_usuario_empresarial" v-model.trim="terminacion_permalink" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="row align-items-center">
											<span class="col-3"></span>
											<span class="col-9 form-text text-muted">La terminación de permalink solo puede tener letras, números y guiones bajos o medios, sin caracteres especiales ni espacios</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Logo Formulario de Registro</span>
									<div class="col-3">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !logo_formulario ? 'image-input-empty' : '' ]" id="logo_formulario" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-logo-formulario"></div>
											<label @click="button_quitar_logo_formulario = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar logo">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="logo_formulario" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_logo_formulario = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar logo">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_logo_formulario = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar logo">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<!-- <div class="form-group row">
                  <span class="col-form-label col-3 text-lg-right font-size-lg">Tamaño logo</span>
                  <div class="col-6 mb-5"></div>
                </div> -->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Tamaño logo</span>
									<div class="col-9">
										<input v-model.trim="tamano_logo" class="form-control form-control-lg form-control-solid" type="text">
										<span class="form-text text-muted">Escribir los pixeles deseeados para el logo</span>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Color Predeterminado</span>
									<div class="col-6 mb-5">
										<span class="switch switch-primary">
										<select class="form-control" title="" v-model="color_selected" @change="showInputColor(color_selected)">
											<option :value="{selected:'Azul'}" :disabled="color_secundario.secundario === 'Azul'">Azul</option>
											<option :value="{selected:'Amarillo'}" :disabled="color_secundario.secundario === 'Amarillo'">Amarillo</option>
											<option :value="{selected:'Morado'}" :disabled="color_secundario.secundario === 'Morado'">Morado</option>
											<option :value="{selected:'Rojo'}" :disabled="color_secundario.secundario === 'Rojo'">Rojo</option>
											<option :value="{selected:'Rosa'}" :disabled="color_secundario.secundario === 'Rosa'">Rosa</option>
											<option :value="{selected:'Verde'}" :disabled="color_secundario.secundario === 'Verde'">Verde</option>
											<option :value="{selected:'Negro'}" :disabled="color_secundario.secundario === 'Negro'">Negro</option>
											<option v-if="color_selected.selected && color_selected.selected.startsWith('#')" :value="{selected: color_selected.selected}">Color personalizado</option>
											<option :value="{selected:'#FF8000'}">Agregar código HEX</option>
										</select>
										</span>
										<div class="row" v-if="color_selected.selected=='Rojo'" style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Amarillo'" style="background-color: #EDB44C;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Azul'" style="background-color: #75AAFF;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Morado'" style="background-color: #A65BEE;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Verde'" style="background-color: #57B770;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Rosa'" style="background-color: #EEA3C8;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected=='Negro'" style="background-color: #000000;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_selected.selected.startsWith('#')" :style="{ backgroundColor: color_selected.selected }" style="margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
									</div>
									<div class="col-3"></div>
									<label class="col-form-label col-3 text-lg-right text-left hex-select">Código HEX</label>
									<div class="col-6">
										<input type="text" id="HEX" name="HEX" :value="color_selected.selected" placeholder="Agregar código Hexadecimal" class="form-control form-control-lg form-control-solid hex-select">
									</div>
									<div class="col-3 hex-select">
										<button class="btn btn-primary btn-large" @click="saveHexColor()">Enviar</button>
									</div>
								</div>
								<!--end::Group-->

								<div class="form-group row">
								<span class="col-form-label col-3 text-lg-right font-size-lg">Color Secundario</span>
									<div class="col-6 mb-5">
										<span class="switch switch-primary">
										<select class="form-control" title="" v-model="color_secundario" @change="showInputColorSecondary(color_secundario)">
											<option :value="{secundario:'Azul'}" :disabled="color_selected.selected === 'Azul'">Azul</option>
											<option :value="{secundario:'Amarillo'}" :disabled="color_selected.selected === 'Amarillo'">Amarillo</option>
											<option :value="{secundario:'Morado'}" :disabled="color_selected.selected === 'Morado'">Morado</option>
											<option :value="{secundario:'Rojo'}" :disabled="color_selected.selected === 'Rojo'">Rojo</option>
											<option :value="{secundario:'Rosa'}" :disabled="color_selected.selected === 'Rosa'">Rosa</option>
											<option :value="{secundario:'Verde'}" :disabled="color_selected.selected === 'Verde'">Verde</option>
											<option :value="{secundario:'Negro'}" :disabled="color_selected.selected === 'Negro'">Negro</option>
											<option v-if="color_secundario.secundario && color_secundario.secundario.startsWith('#')" :value="{secundario: color_secundario.secundario}">Color personalizado</option>
											<option :value="{secundario:'#FF8000'}">Agregar código HEX</option>
										</select>
										</span>
										<div class="row" v-if="color_secundario.secundario=='Rojo'" style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Amarillo'" style="background-color: #EDB44C;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Azul'" style="background-color: #75AAFF;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Morado'" style="background-color: #A65BEE;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Verde'" style="background-color: #57B770;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Rosa'" style="background-color: #EEA3C8;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario=='Negro'" style="background-color: #000000;margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
										<div class="row" v-else-if="color_secundario.secundario.startsWith('#')" :style="{ backgroundColor: color_secundario.secundario }" style="margin: 0px 3px; border-radius: 2px;">
											<label></label>
										</div>
									</div>
									<div class="col-3"></div>
									<label class="col-form-label col-3 text-lg-right text-left hex-select-secondary">Código HEX</label>
									<div class="col-6">
										<input type="text" id="HEXA" name="HEXA" :value="color_secundario.secundario" placeholder="Agregar código Hexadecimal" class="form-control form-control-lg form-control-solid hex-select-secondary">
									</div>
									<div class="col-3 hex-select-secondary">
										<button class="btn btn-primary btn-large" @click="saveHexColorSecondary()">Enviar</button>
									</div>
								</div>

								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Tipo de fondo</span>
									<div class="col-6 mb-5">
										<select class="form-control" id="tipo-fondo" v-model="tipoFondo">
											<option value="degradado">Degradado</option>
											<option value="solido">Sólido</option>
										</select>
									</div>
								</div>

								<div v-if="tipoFondo === 'degradado'" class="form-group row">
									<span class="col-form-label col-12 text-lg-center font-size-lg"><strong>Elige 6 colores para el degradado de fondo en página de registro</strong></span>
									<div class="col-6">
										<div class="col-12" v-for="(color, index) in colores_degradado" :key="index">
											<label class="col-5 text-lg-right" :for="'color-picker-' + index">Color {{ index + 1 }}:</label>
											<input class="col-5 btn-white" type="color" :id="'color-picker-' + index" v-model="colores_degradado[index]">
										</div>
									</div>
									<div class="col-3 vista-previa-degradado">
										<span>Vista previa</span>
									</div>
								</div>

								<div v-else-if="tipoFondo === 'solido'" class="form-group row">
									<span class="col-form-label col-12 text-lg-center font-size-lg"><strong>Elige el color sólido de fondo en página de registro</strong></span>
									<div class="col-6">
										<label class="col-5 text-lg-right" for="color-solido">Color sólido:</label>
										<input class="col-5 btn-white" type="color" id="color-solido" v-model="colorSolido" @input="actualizar_solido">
									</div>

									<div class="col-3 vista-previa-color-solido" :style="{'background-color': colorSolido}">
										<span>Vista previa</span>
									</div>	
								</div>

								<!--end::Group-->

							</form>
							<!--end::Form-->
						</div>
					</div>
					<div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
						<div class="container mt-5">
							<!--begin::Form-->
							<form class="form">
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Foto de Perfil</span>
									<div class="col-9">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !foto_perfil ? 'image-input-empty' : '' ]" id="foto_perfil" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-foto-perfil"></div>
											<label @click="button_quitar_foto_perfil = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar foto">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="foto_perfil" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_foto_perfil = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_foto_perfil = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Foto de Portada</span>
									<div class="col-9">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !foto_portada ? 'image-input-empty' : '' ]" id="foto_portada" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-foto-portada"></div>
											<label @click="button_quitar_foto_portada = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar foto">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="foto_portada" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_foto_portada = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_foto_portada = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Perfil</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="foto_perfil_activa" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Portada</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="foto_portada_activa" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Edición de Redes</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="editar_redes_activa" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row" v-for="(red_usuario, idx) in redes_empresa" v-if="red_usuario.status !== 'deleted'">
									<div class="col-3 text-lg-right font-size-lg d-flex justify-content-end">
										<select @change="modificarRedSocial(red_usuario)" class="form-control" style="width: 80% !important;" v-model="red_usuario.ID_RED_SOCIAL">
											<option disabled :value="''">Red social</option>
											<option v-for="red in redes_sociales" :value="red.ID">{{red.NOMBRE}}</option>
										</select>
									</div>
									<div class="col-8">
										<input @keyup="modificarRedSocial(red_usuario)" @blur="validar_prefijo_url_redes_empresa(this.event.target.value, idx)" v-model="red_usuario.LINK" class="form-control form-control-lg form-control-solid" type="text" placeholder="Link de tu red social">
									</div>
									<div class="col-1 d-flex align-items-center">
										<button :disabled="redes_empresa.length <= 1" @click="eliminarRedSocial(red_usuario,idx)" class="btn btn-icon btn-icon-danger">
											<i class="fas fa-trash"></i>
										</button>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-3 text-lg-right font-size-lg d-flex justify-content-end">
										<button v-if="redes_empresa.length < 4" @click="agregarRedSocial()" class="btn btn-primary">
											<i class="fas fa-plus"></i>Agregar
										</button>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Texto de botón adicional</span>
									<div class="col-9">
										<input v-model.trim="button_custom_text" class="form-control form-control-lg form-control-solid" type="text" placeholder="Texto del botón">
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">URL del botón</span>
									<div class="col-9">
										<input v-model.trim="url_custom_button" class="form-control form-control-lg form-control-solid" type="text" placeholder="URL del botón">
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Logo Empresa</span>
									<div class="col-9">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !logo_empresa_perfil ? 'image-input-empty' : '' ]" id="logo_empresa_perfil" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-logo-empresa-perfil"></div>
											<label @click="button_quitar_logo_empresa_perfil = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar logo">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="logo_empresa_perfil" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_logo_empresa_perfil = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar logo">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_logo_empresa_perfil = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar logo">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row">
									<label class="col-form-label col-3 text-lg-right text-left">Tamaño logo Empresa</label>
									<div class="col-9">
										<input v-model.trim="tamano_logo_empresa" class="form-control form-control-lg form-control-solid" type="text">
										<span class="form-text text-muted">Escribir los pixeles deseeados para el logo</span>
									</div>
								</div>
								<!--end::Group-->
							</form>
							<!--end::Form-->
						</div>
					</div>
					<div class="tab-pane fade" id="ex1-tabs-3" role="tabpanel" aria-labelledby="ex1-tab-3">
						<div class="container mt-5">
							<!--begin::Form-->
							<form class="form">
								<!--begin::Group-->
								<div style="display: none" class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Foto de Sitio Web</span>
									<div class="col-9">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !foto_perfil_publico ? 'image-input-empty' : '' ]" id="foto_perfil_publico" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-foto-perfil-publico"></div>
											<label @click="button_quitar_foto_perfil_publico = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar foto">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="foto_perfil_publico" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_foto_perfil_publico = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_foto_perfil_publico = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div style="display: none" class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Foto de Portada Pública</span>
									<div class="col-9">
										<div class="image-input image-input-outline" v-bind:class="[ vistaNuevaEmpresa || !foto_portada_publica ? 'image-input-empty' : '' ]" id="foto_portada_publica" style="background-image: url(assets/media/clever/no-image.png)">
											<div class="image-input-wrapper" id="image-wrapper-foto-portada-publica"></div>
											<label @click="button_quitar_foto_portada_publica = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar foto">
												<i class="fa fa-pen icon-sm text-muted"></i>
												<input type="file" name="foto_portada_publica" accept=".png, .jpg, .jpeg .gif">
												<input type="hidden" name="imagen_remove">
											</label>
											<span @click="button_quitar_foto_portada_publica = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
											<span @click="button_quitar_foto_portada_publica = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar foto">
												<i class="ki ki-bold-close icon-xs text-muted"></i>
											</span>
										</div>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group -->
								<div style="display: none" class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Sitio Web</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="foto_perfil_publico_activa" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div style="display: none" class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Portada Pública</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="foto_portada_publica_activa" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->
								<!--begin::Group-->
								<div class="form-group row" v-show="!es_usuario_empresarial">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Perfiles Verificados</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="perfil_verificado" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->

								<!--begin::Group-->
								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Conectar Sitio Web</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="habilitar_perfil_publico" type="checkbox" checked="checked" name="select"  :disabled="habilitar_seccion_sitio_web ==0" >
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!--end::Group-->

								<!--begin::Group-->

								<div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Sitio Web</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="habilitar_seccion_sitio_web" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
								<!-- <div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Tipo de mosaico</span>
									<div class="col-9">
										<div class="row">
											<div class="col-6">
												<select name="" id="" class="form-control">
													<option value="">Selecciona el tipo</option>
												</select>
											</div>
											<div class="col-6 d-flex align-items-center">
												<span class="mr-3"><i class="fas fa-trash" style="color: #f8969b;"></i></span>
												<span><i class="fa fa-calendar" style="color: #65aefd;"></i></span>
											</div>
										</div>
									</div>
								</div> -->
								<!--end::Group-->
								<!--begin::Group-->
								<!-- <div class="form-group row">
									<div class="col-3 text-lg-right font-size-lg d-flex justify-content-end">
										<button class="btn btn-primary">
											<i class="fas fa-plus"></i>Agregar
										</button>
									</div>
								</div> -->
								<!--end::Group-->

								<div v-for="(mosaico,idx) in mosaicos">
									<div class="form-group row">
										<span class="col-form-label col-3 text-lg-right font-size-lg">Tipo de mosaico</span>
										<div class="col-6">
											<select class="form-control col-form-label text-left" v-model="mosaico.TIPO">
												<option value="">Selecciona el tipo</option>
												<option value="video">Video</option>
												<option value="titulo">Título</option>
												<option value="embeded">Embeded</option>
												<option value="texto">Texto</option>
												<option value="link">Link</option>
												<option value="imagen">Imagen</option>
												<option value="redes">Redes sociales</option>
												<option value="pdf">Archivo PDF</option>
												<option value="whats">Whatsapp</option>
											</select>
										</div>
										<div class="col-3 d-flex">
											<div class="col-1 d-flex align-items-center">
												<button :disabled="mosaicos.length === 1" class="btn btn-icon btn-icon-danger" @click="eliminarMosaico(mosaico,idx)">
													<i class="fas fa-trash"></i>
												</button>
											</div>
											<div v-if="mosaico.TIPO !== 'redes'" class="col-1 d-flex align-items-center">
												<button class="btn btn-icon btn-icon-primary" @click="agendarMosaico(mosaico,idx)">
													<i class="fa fa-calendar"></i>
												</button>
											</div>
											<div v-if="( 1 != mosaicos.length && mosaicos.length != idx+1 )" class="col-1 d-flex align-items-center">
												<button class="btn btn-icon btn-icon-primary" @click="down_array(idx)">
													<i class="fas fa-arrow-down"></i>
												</button>
											</div>
											<div v-if="( idx != 0 )" class="col-1 d-flex align-items-center">
												<button class="btn btn-icon btn-icon-primary" @click="up_array(idx)">
													<i class="fas fa-arrow-up"></i>
												</button>
											</div>
											<div v-if="mosaico.TIPO === 'titulo'" class="col-1 d-flex align-items-center">
												<button class="btn btn-icon btn-icon-primary" @click="colapsarGrupoTitulo(idx)">
													<i :class="['fas', mosaico.MOSTRAR === '1' ? 'fa-angle-up' : 'fa-angle-double-down']"></i>
												</button>
											</div>
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'video'">
										<label class="col-form-label col-3 text-lg-right text-left">Link</label>
										<div class="col-6">
											<input class="form-control" type="text" v-model="mosaico.LINK" @blur="validar_prefijo_url_mosaicos(this.event.target.value, idx, 'LINK')" placeholder="www.youtube.com/watch?v=">
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'titulo'">
										<label class="col-form-label col-3 text-lg-right text-left">Título</label>
										<div class="col-6">
											<input class="form-control" v-model="mosaico.TITULO" type="text" placeholder="Título">
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'embeded'">
										<label class="col-form-label col-3 text-lg-right text-left">Embeded</label>
										<div class="col-6">
											<textarea class="form-control" v-model="mosaico.TEXTO" rows="5"></textarea>
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'texto'">
										<label class="col-form-label col-3 text-lg-right text-left">Texto</label>
										<textarea class="form-control col-form-label col-6" v-model="mosaico.TEXTO" rows="3"></textarea>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Autor</label>
										<div class="col-6">
											<input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text" placeholder="Título">
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'link'">
										<label class="col-form-label col-3 text-lg-right text-left">Link</label>
										<div class="col-6">
											<input class="form-control " v-model="mosaico.LINK" type="text" @blur="validar_prefijo_url_mosaicos(this.event.target.value, idx, 'LINK')" placeholder="www.youtube.com/">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
										<div class="col-6">
											<input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
										<div class="col-6">
											<input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
										<div class="col-9">
											<div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(assets/media/clever/no-image.png)">
												<div class="image-input-wrapper">
													<img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : 'assets/media/clever/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
												</div>
												<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
													<i class="fa fa-pen icon-sm text-muted"></i>
													<input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
													<input type="hidden" name="imagen_remove">
												</label>
												<span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
													<i class="ki ki-bold-close icon-xs text-muted"></i>
												</span>
											</div>
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'imagen'">
										<label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
										<div class="col-9">
											<div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(assets/media/clever/no-image.png)">
												<div class="image-input-wrapper">
													<img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : 'assets/media/clever/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
												</div>
												<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
													<i class="fa fa-pen icon-sm text-muted"></i>
													<input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
													<input type="hidden" name="imagen_remove">
												</label>
												<span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
													<i class="ki ki-bold-close icon-xs text-muted"></i>
												</span>
											</div>
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'redes'">
										<select class="form-control col-form-label col-3 text-left" v-model="mosaico.redsocial1">
											<option value="">Red social</option>
											<option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
										</select>
										<div class="col-6">
											<input v-model="mosaico.link1" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial1')" class="form-control" type="text" placeholder="Link de tu red social">
										</div>
										<div class="col-3"></div>
										<select class="form-control col-form-label col-3 text-left" style="margin-top: 10px;" v-model="mosaico.redsocial2">
											<option value="">Red social</option>
											<option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
										</select>
										<div class="col-6">
											<input v-model="mosaico.link2" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial2')" class="form-control" type="text" placeholder="Link de tu red social" style="margin-top: 10px;">
										</div>
										<div class="col-3"></div>
										<select class="form-control col-form-label col-3 text-left" style="margin-top: 10px;" v-model="mosaico.redsocial3">
											<option value="">Red social</option>
											<option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
										</select>
										<div class="col-6">
											<input v-model="mosaico.link3" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial3')" class="form-control" type="text" placeholder="Link de tu red social" style="margin-top: 10px;">
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'pdf'">
										<label class="col-form-label col-3 text-lg-right text-left">Archivo PDF</label>
										<div class="col-6">
											<div class="custom-file">
												<input @change="mosaicoRutaActualizar($event, mosaico)" type="file" accept="application/pdf" class="custom-file-input custom-file-pdf" :id="'pdfFile' + idx" />
												<label class="custom-file-label">{{mosaicoRutaArchivo(mosaico)}}</label>
											</div>
											<span v-if="mosaico.LINK" class="text-muted"><a :href="getPdfEnlace(mosaico)" target="_blank">Ver archivo guardado</a></span>
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
										<div class="col-6">
											<input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
										<div class="col-6">
											<input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
										<div class="col-9">
											<div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(assets/media/clever/no-image.png)">
												<div class="image-input-wrapper">
													<img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : 'assets/media/clever/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
												</div>
												<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
													<i class="fa fa-pen icon-sm text-muted"></i>
													<input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
													<input type="hidden" name="imagen_remove">
												</label>
												<span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
													<i class="ki ki-bold-close icon-xs text-muted"></i>
												</span>
											</div>
										</div>
									</div>
									<div class="form-group row" v-if="mosaico.TIPO === 'whats'">
										<label class="col-form-label col-3 text-lg-right text-left">Número telefónico</label>
										<div class="col-6">
											<input class="form-control " v-model="mosaico.TELEFONO" type="text" @blur="validar_whats(mosaico.TELEFONO,idx)" placeholder="528963487563">
											<span class="text-muted"><a :href="mosaico.LINK" target="_blank"> LINK </a></span>
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
										<div class="col-6">
											<input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
										<div class="col-6">
											<input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Mensaje predetermindado</label>
										<div class="col-6">
											<input class="form-control" v-model="mosaico.MENSAJE" @blur="validar_mensaje(mosaico.MENSAJE,idx)" style="margin-top: 10px;" type="text">
										</div>
										<div class="col-3"></div>
										<label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
										<div class="col-9">
											<div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(assets/media/clever/no-image.png)">
												<div class="image-input-wrapper">
													<img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : 'assets/media/clever/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
												</div>
												<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
													<i class="fa fa-pen icon-sm text-muted"></i>
													<input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
													<input type="hidden" name="imagen_remove">
												</label>
												<span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
													<i class="ki ki-bold-close icon-xs text-muted"></i>
												</span>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-3 text-lg-right font-size-lg d-flex justify-content-end">
										<button @click="agregarMosaico()" class="btn btn-primary">
											<i class="fas fa-plus"></i>Agregar
										</button>
									</div>
								</div>

							</form>
							<!--end::Form-->
						</div>
					</div>
				</div>
				<!-- Tabs content -->
			</div>
			<!--end::Container-->
		</div>
	</div>
	<!--end::Entry-->
</div>
<?= $_REQUEST['permalink'] ? '<script>let permalink = "' . $_REQUEST['permalink'] . '"</script>' : '<script>let permalink = null </script>' ?>;