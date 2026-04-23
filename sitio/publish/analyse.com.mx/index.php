<?php
// error_reporting(E_ALL);
// ini_set("display_errors",1);


function checkDevice() {
    // checkDevice() : checks if user device is phone, tablet, or desktop
    // RETURNS 0 for desktop, 1 for mobile, 2 for tablets
  if (is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "mobile"))) {
    return is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "tablet")) ? 2 : 1 ;
  } else {
    return 0;
  }
}

function getClientType(){
    $deviceType = checkDevice();
    if ($deviceType==0) {
      return "DESKTOP";
    } else if ($deviceType==1) {
      return "MOBILE";
    } else {
      return "TABLET";
    }
}

function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function getUrl(){
    // return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return $_SERVER[REQUEST_URI];
}


require "../../functions/apiserver.php";


$token = '7da9ce0ae714de9dc96b0a740aee1cef';

$data = array(
    "URL" => getUrl(),
    "MOVIL_PC" => getClientType(),
    "IP" => getRealIpAddr()
);
$opts = [
    "http" => [
        "method" => "POST",
        "header" => 
            "token: ".$token." \r\n",
        'content' => json_encode($data) 
    ]
];
$context = stream_context_create($opts);
file_get_contents($global_apiserver.'/public/website/visita/', false, $context);


$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/website/', false, $context);
$data = json_decode($response)->data;
 //var_dump($global_apiserver.'/public/website/');


$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/website/popup/', false, $context);
$ANUNCIO = json_decode($reponse)->data;



?>
<!DOCTYPE html>
<html lang="en">    
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content=">Analyse - Servicios Profesionales">
        <meta name="keywords" content="consulting, accountant, advisor, audit, beaver builder, broker, business, clean, company, consulting, corporate, finance, financial, insurance, trader">

        <title>Analyse - Servicios Profesionales</title>
        <!-- fav icon -->
        <link href="assets/images/analyse-ico.png" rel="shortcut icon" type="image/png">
        <!-- Bootstrap -->
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <!-- animated-css -->
        <link href="assets/css/animate.min.css" rel="stylesheet" type="text/css">
        <!-- font-awesome-css -->
        <link href="assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- owl-carrosel-css -->
        <link href="assets/owl-carrosel/owl.carousel.min.css" rel="stylesheet" type="text/css">
        <link href="assets/owl-carrosel/owl.theme.default.min.css" rel="stylesheet" type="text/css">
        <!-- Revolution Slider -->
        <link rel="stylesheet" href="assets/css/revolution/layers.css">
        <link rel="stylesheet" href="assets/css/revolution/navigation.css">
        <link rel="stylesheet" href="assets/css/revolution/settings.css">
        <!-- offcanvas-menu-css -->
        <link href="assets/css/offcanvas-menu.css" rel="stylesheet" type="text/css">
        <!-- style-css -->
        <link href="assets/css/style.css" rel="stylesheet" type="text/css">
        <link href="analyse.css" rel="stylesheet" type="text/css">

        <script type="text/javascript" src="../../functions/apiserver.js"></script>
        <script src="assets/js/jquery.js"></script>
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
         <script>
          <?php echo 'var global_token = "'.$token.'";'; ?>
        </script>
        <?php include "../../functions/clever-analytics-tags.php"; ?>
    </head>
    <body class="homePageFour" ng-app="angular-app">
        <!-- start preloader -->
        <div id="preloader">
            <div class="preloader">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <!-- end preloader -->
        <div class="modal " id="exampleModal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body" style="padding: 0px;">
                <div class="row">
                    <div class="col-md-6" style="padding: 0px;">
                        <img id="img-popup" src="<?php echo $global_public_repo.'/'.$ANUNCIO->IMAGEN?>" style="max-height: 500px; width: 100%; display: block;">
                    </div>
                    <div class="col-md-6" style="padding: 0px; padding-right: 30px; padding-left: 30px;">
                        <button type="button" class="close" data-dismiss="modal" style="font-size: 30px; opacity: .5;">&times;</button>
                        <h2 style="text-align: center; font-size: 48px; color: #232323; margin-top: 85px;"><?php echo $ANUNCIO->TITULO?></h2>
                        <h4 style="text-align: center; font-size: 40px; color: #232323; margin-top: 45px;"><?php echo $ANUNCIO->SUBTITULO?></h4>
                        <p style="text-align: center; font-size: 23px; color: #232323; margin-top: 45px;"><?php echo $ANUNCIO->TEXTO?></p>
                        <p style="text-align: center;">
                            <?php if ($ANUNCIO->BOTON_TEXTO != ""): ?>
                                <button href="<?php echo $ANUNCIO->BOTON_LINK?>" class="btn btn-primary" style="position: relative;top: 15px;"><?php echo $ANUNCIO->BOTON_TEXTO?></button>    
                            <?php endif ?>
                        </p>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script type="text/javascript">
            <?php
                if ($ANUNCIO->ACTIVO) {
                    echo 'if (sessionStorage.getItem("popup") != "no-mostrar") {';
                    echo '    $("#exampleModal").modal("show");';
                    echo '    sessionStorage.setItem("popup", "no-mostrar");';
                    echo '}';
                }
            ?>
        </script>

        <?php
            include "./top-nav.php";
        
            $view = $_REQUEST["view"];
            if ($view == "") {
                include "./views/principal.php";
            }
            else{
                include "./views/" . $view . ".php";
            }

            include "./footer.php";
        ?>



        
        
        <script src="assets/js/jquery.inview.min.js"></script>
        <script src="assets/js/portfolio.js"></script>
        <script src="assets/js/wow.js"></script>
        <script src="assets/js/lightbox.js"></script>
        <script src="assets/owl-carrosel/owl.carousel.min.js"></script>
        <script src="assets/js/jquery-ui.js"></script>



         <!-- Revolution Slider -->
        <script src="assets/revolution/jquery.themepunch.revolution.min.js"></script>
        <script src="assets/revolution/jquery.themepunch.tools.min.js"></script>

        <!-- Revolution Extensions -->
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.actions.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.carousel.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.kenburn.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.layeranimation.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.migration.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.navigation.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.parallax.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.slideanims.min.js"></script>
        <script type="text/javascript" src="assets/revolution/extensions/revolution.extension.video.min.js"></script>

        <script src="assets/js/script.js"></script>

        <!-- AngularJS -->
        <script src="assets/js/angular.min.js"></script>
        <script src="assets/js/angular-sanitize.js"></script>
        <script src="assets/js/angular-app.js"></script>

        <!-- Common functions -->    
        <script src="common/functions.js"></script>

        <?php
        if ($_REQUEST["view"] == "") {
            echo '<script src="controllers/principal.js"></script>';
        }
        else{
            echo '<script src="controllers/'.$_REQUEST["view"].'.js"></script>';
        }
        ?>
        
    </body>

</html>