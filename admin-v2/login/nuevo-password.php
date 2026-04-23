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

$token_password = $_REQUEST["t"];
$mensaje_error = "";

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: 3bc12641be13c769f9098f6951a8aaec \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents(GLOBAL_APISERVER . '/public/usuarios/getbytoken/?token='.$token_password, false, $context);
$usuario = json_decode($response);

if($usuario->response != "success")
{
    header("Location: .");
    die();

}

$id = "";
if (isset($_REQUEST["t"])) {
    $id = $_REQUEST["t"];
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
    
    
    <script type="text/javascript">
        var global_token = '3bc12641be13c769f9098f6951a8aaec';
        var global_sesion = '<?php echo($_SESSION["sesion"])?>';
    </script>

    <?php
        echo '<script type="text/javascript"> var str_token = "'.$id.'"; </script>';
    ?>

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
              <form class="form" novalidate="novalidate" id="kt_login_forgot_form">
                <!--begin::Title-->
                <div class="pb-13 pt-lg-0 pt-5">
<h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Ingresa una nueva contraseña</h3>
                  
                </div>
                <!--end::Title-->
                <!--begin::Form group-->
                <div class="form-group">
                  <input type="password" class="form-control is-invalid" id="user-password" placeholder="Contraseña nueva" autocomplete="off">
                  <div class="invalid-feedback" id="valida-mayuscula">Al menos una letra mayúscula</div>
                  <div class="invalid-feedback" id="valida-numero">Al menos un número</div>
                  <div class="invalid-feedback" id="valida-longitud">Al menos 8 letras de longitud</div>
                </div>
                <div class="pb-13 pt-lg-0 pt-5">
                  <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">Repite tu contraseña</h3>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control is-invalid" id="confirma-password" placeholder="Repite tu contraseña" autocomplete="off">
                  <div class="invalid-feedback" id="valida-pass">Las contraseñas deben coincidir</div>
                </div>
                <!--end::Form group-->
                <!--begin::Form group-->
                <div class="form-group d-flex flex-wrap pb-lg-0">
                  <button type="button" id="btn-cambiar" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4" >Cambiar</button>
                  <button onclick="location.href='./index'" type="button" id="kt_login_forgot_cancel" class="btn btn-light-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">Cancelar</button>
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
<script src="../common/functions.js"></script>

    <script type="text/javascript">
        var pass_cumple_condiciones = true;

        $(document).ready(function() {
            
            $('#confirma-password:input[type=password]').keyup(function() {
                var pswd = $(this).val();
                var first_pswd = $("#user-password").val();
                if ( pswd != first_pswd) {
                    $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                    match=false;
                } else {
                    $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                    match=true;
                }

                //valida passwords
                if(match){
                  $('#confirma-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else{
                  $('#confirma-password').removeClass('is-valid').addClass('is-invalid');
                }
                
             });

            $('#user-password:input[type=password]').keyup(function() {
                var pswd = $(this).val();
                var first_pswd = $("#confirma-password").val();
                pass_cumple_condiciones = true;
                

                if ( pswd != first_pswd) {
                    $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                    match=false;
                } else {
                    $('#valida-pass').removeClass('invalid-feedback').addClass('valid-feedback');
                    match=true;
                }

                //valida passwords
                if(match){
                  $('#confirma-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-pass').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else{
                  $('#confirma-password').removeClass('is-valid').addClass('is-invalid');
                }

                
                // valida longitud
                if ( pswd.length < 8 ) {
                    $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                    num=false;
                } else {
                    $('#valida-longitud').removeClass('invalid-feedback').addClass('valid-feedback');
                    num=true;
                }

                // valida mayúscula
                if ( pswd.match(/[A-Z]/) == null) {
                    $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                    mayus=false;

                } else {
                    $('#valida-mayuscula').removeClass('invalid-feedback').addClass('valid-feedback');
                    mayus=true;
                }

                //valida numero
                if ( pswd.match(/\d/) == null) {
                    $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                    letras=false;
                } else {
                    $('#valida-numero').removeClass('invalid-feedback').addClass('valid-feedback');
                    letras=true;
                }

                //valida passwords
                
                if(letras&&mayus&&num){
                  $('#user-password').removeClass('is-invalid').addClass('is-valid');
                  $('#valida-numero').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-mayuscula').removeClass('valid-feedback').addClass('invalid-feedback');
                  $('#valida-longitud').removeClass('valid-feedback').addClass('invalid-feedback');
                }
                else{
                  $('#user-password').removeClass('is-valid').addClass('is-invalid');
                }

                
            });

            $('#btn-cambiar').click(async function() {
              if(document.getElementById("confirma-password").classList.contains("is-valid")){
                var obj_request = JSON.stringify({TOKEN:str_token, PASSWORD:$("#confirma-password").val()});
                let response = await clever_api_ajax_call_pass_swal("PUT", obj_request, GLOBAL_APISERVER + "/public/usuarios/password/", 1, function(data){
                    window.location.href = "../";
                });

                if (response == "success") {
                  window.location.href = "../";
                }
              }
                //alert("hola");
            });
            
        });
    </script>

  </body>
  <!--end::Body-->
</html>