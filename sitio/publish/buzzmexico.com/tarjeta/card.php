<?php


require "../../../functions/apiserver.php";

$token= '98c29c20f90a9cf47f6717b31de9f05e';
// $MOVIL_PC = getClientType();

$id = $_REQUEST["id"];
$opts = [
  "http" => [
    "method" => "GET",
    "header" => 
    "token: ".$token." \r\n"
  ]
];
$context = stream_context_create($opts);


$response_custom = file_get_contents($global_apiserver.'/public/buzzmexico/custom/', false, $context);
$CUSTOM= json_decode($response_custom)->data;

$response_custom = file_get_contents($global_apiserver.'/public/buzzmexico/viewsIndividuales/?ID='.$id, false, $context);

$params = array('usuario'=> $id,
              'vista'=>"card",
              'from_cp'=> true);
$response = file_get_contents($global_apiserver.'/public/buzzmexico/usuario/?'.http_build_query($params), false, $context);
$USUARIO = json_decode($response)->data;

if (is_null(!$USUARIO) || $USUARIO == "") {
  header("Location: https://my.hola.buzz/404");
}
   
$USUARIO->backgroundStyle = (!is_null($USUARIO->FONDO)&&$USUARIO->FONDO!="")
                            ?'background-image:url('.$global_public_repo.'/'.$USUARIO->FONDO.')'
                            :'background:var(--color-'.$USUARIO->COLOR.')';

$contactame = $USUARIO->CONTACTAME;
$boton_custom = $USUARIO->BOTON_CUSTOM;

$USUARIO->CONTACTAME = "";
$USUARIO->BOTON_CUSTOM = "";

$response_rs = file_get_contents($global_apiserver.'/public/buzzmexico/redessociales/from/usuario/?usuario='.$id, false, $context);
$REDES_SOCIALES = json_decode($response_rs)->data;  
?>
<script >
  const user_data = JSON.parse('<?=addslashes( json_encode($USUARIO) );?>');
  
  user_data.CONTACTAME = JSON.parse(<?=json_encode($contactame);?>);
  user_data.BOTON_CUSTOM = JSON.parse(<?=json_encode($boton_custom);?>);
  if(user_data.BOTON_CUSTOM)
    user_data.BOTON_CUSTOM.url = user_data.BOTON_CUSTOM.link;

  if(!user_data.CONTACTAME) {
    user_data.CONTACTAME = {tipo:"none",texto:"Contáctame",link:"#",saludo_contacto:""};
  }
</script>

<!DOCTYPE html>
<html lang="en" class="no-js" class="body-position">
<head>
  <script src="../tarjeta/assets/js/qrcode.min.js"></script>
  <meta charset="UTF-8">
  <link rel="icon" href="../tarjeta/assets/img/favicon.ico">
  <title><?= $USUARIO->NOMBRE . ' | hola.buzz'?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <meta name="description" content="<?= $USUARIO->PUESTO ?>">
  <meta name="keywords" content="Tarjetas de presentación">
  <meta name="author" content="<?= $USUARIO->PERMALINK; ?>">
  <meta property="og:type" content="article" />
  <meta property="og:title" content="<?= $USUARIO->PERMALINK; ?>" />
  <meta property="og:description" content="<?= $USUARIO->PUESTO ?>"/>
  <meta property="og:image" content="<?= $global_public_repo . $USUARIO->FOTO; ?>" />
  <meta property="og:url" content="hola.buzz" />
  <meta property="og:site_name" content="BUZZ M&#233;xico" />
  <meta name="facebook-domain-verification" content="296k1fttgoy3zxdqphqkjikapp7xra" />

  <link rel="stylesheet" href="../tarjeta/assets/css/reset.css" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/bootstrap-grid.min.css" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/animations.css" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/perfect-scrollbar.css" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/owl.carousel.css" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/magnific-popup.css" type="text/css">
  <link href="../tarjeta/assets-panel/css/icons.min.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="../tarjeta/assets/css/micromodal.css" type="text/css"> <!-- LIBRERIA -->
  <script type="application/javascript">
   <?php echo 'var color = "'.$USUARIO->COLOR.'";'; ?>
  if (color.startsWith('#')) {
    document.head.innerHTML = document.head.innerHTML + `<style>:root{--color-custom: ${color};}</style>`;     
  }
  if(color=='Rojo'){
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/rojo.css" type="text/css">';
  }else if(color=='Amarillo') {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/amarillo.css" type="text/css">';
  }else if(color=='Rosa') {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/rosa.css" type="text/css">';
  }else  if(color=='Verde') {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/verde.css" type="text/css">';
  }else if(color=='Morado') {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/morado.css" type="text/css">';
  }else if(color=='Negro') {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/negro.css" type="text/css">';
  }else if(color=='Azul'){
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/azul.css" type="text/css">';
  }
  else {
    document.head.innerHTML = document.head.innerHTML + '<link rel="stylesheet" href="../tarjeta/assets/css/custom.css" type="text/css">';
  }
</script>
<link rel="stylesheet" href="../tarjeta/assets/css/fonts.css" type="text/css">
<link rel="stylesheet" href="../tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">

<!-- CSS media queries -->
<link rel="stylesheet" href="../tarjeta/assets/css/medias.css" />
  
<script src="../tarjeta/assets/js/jquery-2.1.3.min.js"></script>
<script src="../tarjeta/assets/js/modernizr.custom.js"></script>
<script src="../tarjeta/assets/js/micromodal.min.js"></script> <!-- LIBRERIA -->

  
<?php include $ref_rel."common/apiserver.php"; ?>

<script>
  <?php echo 'var global_token = "'.$token.'";'; ?>
</script>

<script type="text/javascript">
$(window).load(function() {
  if(user_data.URL_REDIRECCION !== "" && user_data.URL_REDIRECCION !== 'http://' && user_data.URL_REDIRECCION !== 'https://')
    window.location.href = user_data.URL_REDIRECCION;
  else
    $(".loader").fadeOut("slow");
});
  </script>
  <!-- Facebook Pixel Code -->
  <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1240924813088103');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1240924813088103&ev=PageView&noscript=1"
  /></noscript>
  <!-- End Facebook Pixel Code -->
  <!-- Google tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-VWQJ5JWDDF">
  </script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-VWQJ5JWDDF');
  </script>

</head>

<body style="overflow-y: hidden; overflow-x: hidden;<?=$USUARIO->backgroundStyle;?>;" class="body-position">
  <div class="loader"
    style="background: url('<?php echo $global_public_repo . '/' . $CUSTOM->GIF; ?>') center no-repeat rgb(241,241,238) ; background-size: auto 100%;">
  </div>
  <!-- Animated Background -->
<!--   <div class="lm-animated-bg" style="background-image: url(./assets/img/main_bg.png);"></div> -->
  <!-- /Animated Background -->
  <div class="page" style="overflow-y: auto; scroll-behavior: auto; scroll-behavior: smooth;">
  <!-- <div class="page-content" style=" background-color:   white ;" > -->
  <!-- Loading animation -->
  <!-- /Loading animation -->
  
  <div class="page" id="vue-content" style="height:auto;min-height:auto;">
    <div class="page-content page-content-custom" style="margin-top:65px; min-height:auto;">

      <a v-if="<?php echo $USUARIO->HABILITAR_PERFIL_PUBLICO; ?> == 1" href="../<?php echo $USUARIO->PERMALINK_PROFILE; ?>" class="nav-anim">
      <!-- SVG arrow -->
        <div class="menu-toggle-2" style="padding: 0.3rem 0.3rem 0.3rem 0.4rem; display:flex; align-items:center; justify-content:center;" v-if="<?php echo $USUARIO->HABILITAR_PERFIL_PUBLICO; ?> == 1">
          <svg width="20" height="100%" viewBox="0 0 59 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect y="12" width="31" height="16" rx="2" :fill="user_data.COLOR.startsWith('#') ? user_data.COLOR : `var(--color-${user_data.COLOR || 'Azul'})`"/>
          <path d="M56.0938 18.2791C57.4017 19.0536 57.4017 20.9464 56.0938 21.7209L32.769 35.5328C31.4358 36.3222 29.75 35.3613 29.75 33.8119L29.75 6.18815C29.75 4.63872 31.4358 3.67776 32.769 4.46723L56.0938 18.2791Z" :fill="user_data.COLOR.startsWith('#') ? user_data.COLOR : `var(--color-${user_data.COLOR || 'Azul'})`"/>
          </svg>
        </div>
      </a>

     <!-- Mobile Navigation -->
    

      <div class="fondo fondo-shadow card-custom-container" style="background-color: #FFF;height:auto;">
              <!-- <div class='vertical-bar'>
                  <a href='#'><i class="mdi mdi-home-outline"></i></a>
                  <a href='#'><i class="mdi mdi-tablet-ipad"></i></a>
                  <a href='#'><i class="mdi mdi-export"></i></a>            
              </div> -->
              <img>
        <!-- Home Subpage -->
        <section class="card-content" id="mobilealtsection">
        
          <div class="header-content" style="text-align: center;">
              
               <div class="header-profile"  style="text-align: center;"> 
                    <img class="image-profile" id="image-profile" src="<?= $USUARIO->FOTO ? $global_public_repo . '/' . $USUARIO->FOTO : '../tarjeta/assets/img/user_buzz.png'; ?>" alt="<?= $USUARIO->NOMBRE ?>"> 
             <!--     <i id="icon-check-card" :class="user_data.COLOR.startsWith('#') ? 'custom' : user_data.COLOR" class="color">
             <svg width="50" height="50" viewBox="0 0 87 87" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="43.5" cy="43.5" r="43.5" :fill="user_data.COLOR.startsWith('#') ? 'var(--color-custom)' : `var(--color-${user_data.COLOR })`"/>
                  <rect x="64.9166" y="20" width="9.84966" height="54.0665" transform="rotate(45 64.9166 20)" fill="white"/>
                  <rect x="16" y="47.6241" width="9.84966" height="24.9759" transform="rotate(-45 16 47.6241)" fill="white"/>
                </svg>
              </i>-->
            </div>
            <div class="header-presentation">
              
              <!-- <h2>Omar Mobarak</h2>
                <h4>Emprendedor</h4> -->
                <h1> <?php echo $USUARIO->NOMBRE; ?> 
                <?php if ($USUARIO->VERIFICADO == 1): ?>
                    <img src="./../tarjeta/assets/img/checkmark.png"width="25" height="25" style="display: inline-flex; vertical-align: middle;" class="color" >
                <?php endif; ?>
                </h1>
                <span> <?php echo $USUARIO->PUESTO; ?> </span> 
                
            </div>
          </div>
          <div id="q3" class="header-buttons mt40" style="text-align: center;">
            <?php 
              if($USUARIO->LOGO_EMPRESA) {
              $tamano_logo = isset($USUARIO->TAMANO_LOGO) & $USUARIO->TAMANO_LOGO > 0 ? $USUARIO->TAMANO_LOGO : 60;
              ?>
            <div class="">
              <img src="<?= $global_public_repo . '/' . $USUARIO->LOGO_EMPRESA ?>" id="logo_empresa" style="width: <?php echo $tamano_logo;?>px;" >
            </div>
            <?php } ?>
            <div class="d-inline-flex flex-column">
              <a @click="guardar_contacto"  target="_blank" class="btn btn-primary card-button mt-0 mr-0 ml-0 background" :class="user_data.COLOR.startsWith('#') ? 'custom' : user_data.COLOR" id="boton_guardar_contacto" :style="`background-color: var(--color-${user_data.COLOR || 'Azul'});`"> <strong>{{(textCustom) ? textCustom : text.AddContactText}} </strong></a>
              <a v-if="!user_data.CONTACTAME.mail" @click="abrirLinkContactame" :target="(user_data.CONTACTAME.tipo === 'none')?'_self' : '_blank'" class="btn btn-secondary card-button mt-0 mr-0 ml-0 border" :class="user_data.COLOR.startsWith('#') ? 'custom' : user_data.COLOR" style="margin-bottom: 1.5em; margin-right: 0;" :style="`border: 2px solid var(--color-${user_data.COLOR || 'Azul'}) ; border-radius: 13px;`">{{user_data.CONTACTAME.texto}}</a>
              <a v-if="user_data.BOTON_CUSTOM && user_data.BOTON_CUSTOM.texto && user_data.BOTON_CUSTOM.url" target="_blank" :href="user_data.BOTON_CUSTOM.link" class="btn btn-secondary card-button mt-0 mr-0 ml-0 border" :class="user_data.COLOR.startsWith('#') ? 'custom' : user_data.COLOR">{{user_data.BOTON_CUSTOM.texto}}</a>
              <a v-if="user_data.CONTACTAME.mail" target="_blank" :href="'mailto:'+user_data.CONTACTAME.mail" class="btn btn-secondary card-button mt-0 mr-0 ml-0 border" :class="user_data.COLOR.startsWith('#') ? 'custom' : user_data.COLOR">{{user_data.CONTACTAME.texto}}</a>
            </div>
          </div>

          <!-- <div class="social-links" style="display: flex;justify-content: space-between;">
            <span style="width:30px;"></span>
            <ul style="text-align: center;margin: auto;/* left: 50%; */">
              <li><a href="#" target="_blank" class="fs-15"><i class="fab fa-facebook-f"></i></a></li>
              <li><a href="#" target="_blank" class="fs-15"><i class="fab fa-instagram"></i></a></li>
            </ul> <img width="30px" height="30px" src="../tarjeta/assets/img/qr.jpg" alt="QR" style="/* position: relative; *//* left: 50%; */">
          </div> -->

          <div class="social-links d-flex justify-content-around">
            <span style="width:30px;"></span>
            <ul style="text-align: center;margin: auto;/* left: 50%; */">
              <?php foreach ($REDES_SOCIALES as $key => $rs): ?>
              <?php if($rs->LINK !== ''):?>
              <li > 
                <a href="<?= $rs->LINK; ?>" target="_blank" class="fs-15">
                  <img width="100%" src="../tarjeta/assets/img/social_networks/<?=$rs->ICONO?>" alt="" style="width: 45px;height: 48px; margin-top: -15px" >
                </a>
              </li>
              <?php endif;?>
              <?php endforeach; ?> 
            </ul>
           
          <div class="d-flex">
            <a class="image-popup-vertical-fit" @click="abrir_qr"><div id="qr-buzz-user"></div></a>
            <!-- <div id="qr-buzz-modal" class="d-flex justify-content-center" style="display: none !important"></div> -->
          </div>
          

          <div style="width:0px;height:20px;background:rgb(255 255 255);"></div>
        </section>
        <!-- End of Contact Subpage -->
      </div>
      <div class="page-footer page-footer-custom d-flex justify-content-center align-content-center" style="width:100%; background: #F5F5F5;">
        <div class="logo d-flex justify-content-center align-items-center">
          <p class="buzz-sm" style="font-size:20px;margin: 0px 8px;">Powered by</p>
          <a href="https://my.hola.buzz/"><img src="../tarjeta/assets/img/logo-buzz-sm.png" width="120px" alt="Logo Buzz"></a>
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal micromodal-slide" id="modal__qr" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1" data-micromodal-close>
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
        <div id="qr-buzz-modal"></div>
      </div>
    </div>
  </div>
  


      <script>
        function changeMobile(){
          var width=$(window).width();

          if(width<1025){
      //Quitar los mobilealtlabel
      document.getElementById("mobilealtlabelcontact").remove();
      document.getElementById("mobilealtlabelabout").remove();
      document.getElementById("mobilealtlabelhomemob").remove();
      document.getElementById("q1").remove();
      document.getElementById("q2").remove();
      document.getElementById("q3").remove();

      document.getElementById("pcaltbutton").remove();
      document.getElementById("pcaltsection").remove();
    }
    else{
      //Quitar los iconos nuevos
      document.getElementById("mobilealticoncontact").remove();
      document.getElementById("mobilealticonabout").remove();
      document.getElementById("mobilealticonhomemob").remove();
      

      document.getElementById("mobilealtbutton").remove();
      document.getElementById("mobilealtsection").remove();
    }
    
  }
</script>
<!-- <script data-cfasync="false" src="../../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery-2.1.3.min.js"></script> -->
<script src="../tarjeta/assets/js/jquery-2.1.3.min.js"></script>
<script src="../tarjeta/assets/js/modernizr.custom.js"></script>
<script src="../tarjeta/assets/js/animating.js"></script>

<script src="../tarjeta/assets/js/imagesloaded.pkgd.min.js"></script>
<!-- <script src='../../../../recaptcha/api.js'></script> -->

<script src='../tarjeta/assets/js/perfect-scrollbar.min.js'></script>
<script src='../tarjeta/assets/js/jquery.shuffle.min.js'></script>
<script src='../tarjeta/assets/js/masonry.pkgd.min.js'></script>
<script src='../tarjeta/assets/js/owl.carousel.min.js'></script>
<script src="../tarjeta/assets/js/jquery.magnific-popup.min.js"></script>

<!--  <script src="../../../../maps/api/js?key=AIzaSyCrDf32aQTCVENBhFJbMBKOUTiUAABtC2o"></script> -->
<!-- <script src="./assets/js/jquery.googlemap.js"></script> -->
<script src="../tarjeta/assets/js/validator.js"></script>
<script src="../tarjeta/assets/js/main.js"></script>
<script src="../tarjeta/assets/js/download.min.js"></script>
<script src="../tarjeta/assets/js/vcard-creator.min.js"></script>

<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
<script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
<link rel="stylesheet" href="./tarjeta/assets/css/bootstrap.min.css" type="text/css">

<?= $_REQUEST['id'] ? '<script>var usuario = "'.$_REQUEST['id'].'"</script>' : '<script>var usuario = null </script>'?>
<script src="../tarjeta/card.js?version=<?= VERSION ?>"></script>
<script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
</body>
</html>

