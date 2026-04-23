<?php 

require "../common/apiserver.php";


session_start();

$opts = [
	"http" => [
		"method" => "GET",
		"header" => 
			"token: 7da9ce0ae714de9dc96b0a740aee1cef \r\n"
	]
];
$context = stream_context_create($opts);
$response = file_get_contents(GLOBAL_APISERVER.'/public/usuarios/login/dominios/', false, $context);
$dominios = json_decode($response, true)["data"];
$domain = $_SERVER['HTTP_HOST'];

for ($i=0; $i < count($dominios) ; $i++) { 
	$searchString = $dominios[$i]["DOMINIO"];
	if (strpos($domain, $searchString) !== false) {
		$logo_img = $dominios[$i]["LOGO_IMG"];
		$primary_color = $dominios[$i]["PRIMARY_COLOR"];
		$filter_line1 = $dominios[$i]["FILTER_LINE_1"];
		$filter_line2 = $dominios[$i]["FILTER_LINE_2"];
		$filter_line3 = $dominios[$i]["FILTER_LINE_3"];
	} 
}

if (strpos($domain, "kubotix") !== false) {
  $recupera_pass = "kubotix";
} 
else if (strpos($domain, "clever") !== false) {
  $recupera_pass = "clever";
} 


?>
<!DOCTYPE html>
<!--
Template Name: Metronic - Bootstrap 4 HTML, React, Angular 10 & VueJS Admin Dashboard Theme
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase: https://1.envato.market/EA4JP
Renew Support: https://1.envato.market/EA4JP
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<html lang="en">
  <!--begin::Head-->
  <head><base href="">
    <meta charset="utf-8" />
    <title>Recupera tu contraseña</title>
    <meta name="description" content="Login page example" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="canonical" href="https://keenthemes.com/metronic" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Page Custom Styles(used by this page)-->
    <link href="../assets/css/pages/login/login-1.css" rel="stylesheet" type="text/css" />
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

    <style>
			.btn.btn-primary {
				color: #fff;
				background-color: <?php echo $primary_color; ?>;
				border-color: <?php echo $primary_color; ?>;
			}

      .btn.btn-light-primary {
          color: <?php echo $primary_color; ?>;
          background-color: <?php echo $primary_color; ?>41;
				  border-color: trasnsparent;
      }
		</style>

  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
      <!--begin::Login-->
      <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white" id="kt_login" style="background-color: #f3f5f9 !important">
        <!--begin::Aside-->
        <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: white;">
          <!--begin::Aside Top-->
          <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
            <!--begin::Aside header-->
            <a href="#" class="text-center mb-10" style="margin-bottom:2.3rem !important">
              <img src="<?php echo $logo_img; ?>" class="max-h-70px" style="max-height: 90px !important" alt="" />
            </a>
            <!--end::Aside header-->
            <!--begin::Aside title-->
            <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="padding-left: 20%;padding-right:20%; color: black;">Obtén valor para tu negocio y para tus clientes aprovechando la tecnología
            </h3>
            <!--end::Aside title-->
          </div>
          <!--end::Aside Top-->
          <!--begin::Aside Bottom-->
          <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url(../assets/media/svg/illustrations/login-visual-5.svg)"></div>
          <!--end::Aside Bottom-->
        </div>
        <!--begin::Aside-->
        <!--begin::Content-->
        <div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
          <!--begin::Content body-->
          <div class="d-flex flex-column-fluid flex-center">
            
            <!--begin::Forgot-->
            <div class="login-form">
              <!--begin::Form-->
              <form class="form" novalidate="novalidate" id="kt_login_forgot_form" action="javascript:void(0);">
                <!--begin::Title-->
                <div class="pb-13 pt-lg-0 pt-5">
                  <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">¿Olvidaste tu contraseña?</h3>
                  <p class="text-muted font-weight-bold font-size-h4">Ingresa tu correo para recuperar tu contraseña</p>
                </div>
                <!--end::Title-->
                <!--begin::Form group-->
                <div class="form-group">
                  <input id="input-email" class="form-control form-control-solid h-auto py-6 px-6 rounded-lg font-size-h6" type="email" placeholder="Correo electrónico" name="email" autocomplete="off" style="background-color: white" />
                </div>
                <!--end::Form group-->
                <!--begin::Form group-->
                <div class="form-group d-flex flex-wrap pb-lg-0">
                  <button type="button" id="btn-recuperar" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4" >Enviar</button>
                  <button onclick="location.href='./'" type="button" id="kt_login_forgot_cancel" class="btn btn-light-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">Cancelar</button>
                </div>
                <!--end::Form group-->
              </form>
              <!--end::Form-->
            </div>
            <!--end::Forgot-->
          </div>
          <!--end::Content body-->
          <!--begin::Content footer-->
          <div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
            <div class="text-dark-50 font-size-lg font-weight-bolder mr-10">
              
           <!-- </div>
            <a href="#" class="text-primary font-weight-bolder font-size-lg">Terms</a>
            <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Plans</a>
            <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Contact Us</a>
          </div>-->
          <!--end::Content footer-->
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
    <script src="../assets/js/pages/custom/login/login-general.js"></script>
    <!--end::Page Scripts-->


    <script type="text/javascript">
      $( "#btn-recuperar" ).click(function() {
          $.ajax({
              type: "GET",
              url: GLOBAL_APISERVER + "/public/usuarios/recuperapass/?email="+$("#input-email").val()+"&tipo=<?php echo $recupera_pass; ?>",
              dataType: 'json',
              beforeSend: function (xhr) {
                  xhr.setRequestHeader ("token", "3bc12641be13c769f9098f6951a8aaec");
              },
              success: function (data){
                console.log(data);
                if (data.response == "success") {
                Swal.fire({
                            title: "¡Excelente!",
                            text: "Se te ha enviado un correo para recuperar tu contraseña",
                            icon: "success",
                            comfirmButtonText: "Ok"
                })}else if (data.response == "error"){
                    Swal.fire({
                            title: "¡Error!",
                            text: "Usuario no encontrado",
                            icon: "error",
                            comfirmButtonText: "Ok"
                })
                }
                  console.log(data);
              }
          });
      });
    </script>

  </body>
  <!--end::Body-->
</html>