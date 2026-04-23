

<!DOCTYPE html>
<html lang="es">
	<!--begin::Head-->
	<head>
		<meta charset="utf-8" />
		<title>Clever Cloud Password</title>
		<meta name="description" content="Login page example" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
		<link rel="canonical" href="https://clevercloudapp.com/" />
		<!--begin::Fonts-->
		<!--begin::Fonts-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Page Custom Styles(used by this page)-->
		<!-- PASSWORD -->
		<link href="../assets/css/pages/login/login-3.css" rel="stylesheet" type="text/css" />
		<!--end::Page Custom Styles-->
		<!--begin::Global Theme Styles(used by all pages)-->
		<link href="../assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="../assets/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
		<link href="../assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Global Theme Styles-->
		<!--begin::Layout Themes(used by all pages)-->
		<link href="../assets/css/themes/layout/header/base/light.css" rel="stylesheet" type="text/css" />
		<link href="../assets/css/themes/layout/header/menu/light.css" rel="stylesheet" type="text/css" />
		<link href="../assets/css/themes/layout/brand/dark.css" rel="stylesheet" type="text/css" />
		<link href="../assets/css/themes/layout/aside/dark.css" rel="stylesheet" type="text/css" />
		<!--end::Layout Themes-->
		<link rel="shortcut icon" href="../assets/media/clever/clever-logo.png" />
		<script  src="../common/apiserver.js" type="text/javascript"></script>
 		<!-- <script src="../assets/js/jquery.min.js"></script> -->
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Login-->
			<div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid wizard" id="kt_login">
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto">
					<!--begin::Aside Top-->
					<!-- INICIO TEXTO DE ASIDE -->
					<div class="d-flex flex-column-auto flex-column pt-15 px-30">
						<!--begin::Aside header-->
						<a href="#" class="login-logo py-4">
							<img src="../assets/media/logos/LogoC1.png" class="max-h-50px" alt="" />
						</a>
						<br>
						<p class="display8 font-weight-bolder my-4 text-dark" style="color: #986923;">Obtén valor para tu negocio y para tus clientes 
						<br />aprovechando la tecnología</p>
						<!--end::Aside header-->
					</div>
					<!-- FIN DE TEXTO ASIDE -->
					<!--end::Aside Top-->
					<!--begin::Aside Bottom-->
					<div class="aside-img-wizard d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center pt-2 pt-lg-5" style="background-position-y: calc(100% + 3rem); background-image: url(../assets/media/svg/illustrations/login-visual-5.svg)"></div>
					<!--end::Aside Bottom-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-column-fluid d-flex flex-column p-10">
					<!--begin::Wrapper-->
					<div class="d-flex flex-row-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form login-form-signup">
							<!--begin::Form-->
							<form class="form" novalidate="novalidate" id="kt_login_signup_form">
								<!--begin: Wizard Step 1-->
								<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
									<!--begin::Title-->
									<div class="pb-10 pb-lg-15">
										<h3 class="font-weight-bolder text-dark display5">Reestablecer la contraseña</h3>
									</div>
									<!--END::Title-->

									<div class="pb-10 pb-lg-15">
                                	<div class="panel panel-default panel-condiciones-password">
                                    <div class="panel-body">
                                    <P>Considera los siguientes requerimientos para tu nueva contraseña:</P>
                                    <span id="valida-mayuscula" class="missing"><i class="ft-circle"></i>* Al menos una letra mayúscula</span><br>
                                    <span id="valida-numero"class="missing"><i class="ft-circle"></i>* Al menos un número</span><br>
                                    <span id="valida-longitud" class="missing"><i class="ft-circle"></i>* Al menos 8 letras de longitud</span><br>
                                    <span id="valida-pass"class="missing"><i class="ft-circle"></i>* Las contraseñas deben coincidir</span>
                                    </div>
                               		</div>
                               		</div>
                           			<br>
                           			<!-- FIN DE REQUERIMIENTOS -->
                
								    <!-- alert equivocado PASSWORD-->
								    <br>
								    	<div class="alert alert-custom alert-light-danger fade show mb-5 formulario_input-error" role="alert"
								    	id="passwordWrong" style="display:none;">
									    <div class="alert-icon"><i class="flaticon-warning"></i></div>
									    <div class="alert-text"> La contraseña no contiene los parametros correctos</div>
									    <div class="alert-close">
									        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									            <span aria-hidden="true"><i class="ki ki-close"></i></span>
									        </button>
									    </div>
										</div>
									<!-- FIN alert equivocado -->
									<!-- alert correcto  PASSWORD-->
								    <br>
								    	<div class="alert alert-custom alert-light-success fade show mb-5  role="alert" id="passwordRight" style="display:none;">
									    <div class="alert-icon"><i class="flaticon-success"></i></div>
									    <div class="alert-text"> La contraseña cumple con los parametros</div>
									    <div class="alert-close">
									        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									            <span aria-hidden="true"><i class="ki ki-close"></i></span>
									        </button>
									    </div>
										</div>
									<!-- FIN alert correcto -->
									<!-- inicio equivocado CONFIRM -->
								    <br>
								    	<div class="alert alert-custom alert-light-danger fade show mb-5" role="alert" id="passwordNo" style="display:none;">
									    <div class="alert-icon"><i class="flaticon-warning"></i></div>
									    <div class="alert-text"> Las contraseñas no coinciden</div>
									    <div class="alert-close">
									        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									            <span aria-hidden="true"><i class="ki ki-close"></i></span>
									        </button>
									    </div>
										</div>
									<!-- FIN alert equivocado -->
									<!-- alert correcto CONFIRM -->
								    <br>
								    	<div class="alert alert-custom alert-light-success fade show mb-5  role="alert" id="passwordRightConfirm" style="display:none;">
									    <div class="alert-icon"><i class="flaticon-warning"></i></div>
									    <div class="alert-text"> Se ha realizado el  cambio de contraseña</div>
									    <div class="alert-close">
									        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									            <span aria-hidden="true"><i class="ki ki-close"></i></span>
									        </button>
									    </div>
										</div>
									<!-- FIN alert correcto -->

									<!--begin::NEW PASSWORD-->
									<div action="" id="formulario" name="formulario">
										<!-- Nuevo PASSWORD -->
									<div class="formulario-grupo" id="grupo-password">
								    <label for="password" class="font-size-h6 font-weight-bolder text-dark">Nueva Contraseña</label>
								    <div>
								    	<input type="password" class="form-control -auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="Escribe la nueva contraseña" id="password" name="password"  required/>
								    </div>
								   	</div>
									<!--end::NEW PASSWORD-->
									<br>
									<!--begin:: CONFIRM-->
									<div class="formulario-grupo" id="grupo-password2">
								    <label for="password2" class="font-size-h6 font-weight-bolder text-dark"> Reescribe tu contraseña</label>
								    <div>
								    	<input type="password" class="form-control -auto py-7 px-6 border-0 rounded-lg font-size-h6" placeholder="Escribe la nueva contraseña" id="password2" name="password2"  required/>
								    </div>
								   </div>
									<!--end::CONFIRM-->
									</div>
									<br>
									<!--begin::Form group-->
									<div class="form-group d-flex flex-wrap flex-center pb-lg-0 pb-3">
										<button type="submit" value="submit" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mx-4" onclick="validarPassword2()">Cambiar</button>
									</div>
									<!--end::Form group-->
									</div>
									<!--end: Wizard Step 1-->
										
									</div>
								</div>
								<!--end: Wizard Actions-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Signin-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
		<!--end::Main-->
		<script>var HOST_URL = "https://preview.keenthemes.com/metronic/theme/html/tools/preview";</script>
		<!--begin::Global Config(global config for global JS scripts)-->
		<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
		<!--end::Global Config-->
		<!--begin::Global Theme Bundle(used by all pages)-->
		<script src="../assets/plugins/global/plugins.bundle.js"></script>
		<script src="../assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
		<script src="../assets/js/scripts.bundle.js"></script>
		<!--end::Global Theme Bundle-->
		<!--begin::Page Scripts(used by this page)-->
		<script src="../assets/js/pages/custom/login/login-3.js"></script>
		<!--end::Page Scripts-->
		<script src="./new_password.js"></script>
		<script src="login.js"></script>

		<div id="msg">
		</div>
			<!-- AQUI VA EL REDIRECCIONAMIENTO  -->
	</body>
	<!--end::Body-->
</html>