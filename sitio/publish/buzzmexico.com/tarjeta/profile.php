<?php
require "../../../functions/apiserver.php";

$token= '98c29c20f90a9cf47f6717b31de9f05e';
// $MOVIL_PC = getClientType();

$id = $_REQUEST["id"];
if($id == "" || $id == null){
  header("Location: https://my.hola.buzz/");
  die();
}
$opts = [
  "http" => [
    "method" => "GET",
    "header" => 
    "token: ".$token." \r\n"
  ]
];
$context = stream_context_create($opts);
$params = array('usuario'=> $id,
              'vista'=>"profile",
              'from_cp'=> true);

$response_custom = file_get_contents($global_apiserver.'/public/buzzmexico/custom/', false, $context);
$CUSTOM= json_decode($response_custom)->data;
$response = file_get_contents($global_apiserver.'/public/buzzmexico/usuario/?'.http_build_query($params), false, $context);
$USUARIO = json_decode($response)->data;
if (is_null(!$USUARIO) || $USUARIO == "") {
  header("Location: https://my.hola.buzz/404");
  die();
}
$response_custom = file_get_contents($global_apiserver.'/public/buzzmexico/views/?ID='.$id, false, $context);
$response_custom = file_get_contents($global_apiserver.'/public/buzzmexico/viewsIndividuales/?ID='.$id, false, $context);

$usu = $USUARIO->ID;

 $response_mosaico = file_get_contents($global_apiserver.'/public/buzzmexico/mosaicos/?id='.$usu, false, $context);
$MOSAICO = json_decode($response_mosaico)->data; 

$contactame = str_replace("'", '\u0027', $USUARIO->CONTACTAME);

$USUARIO->CONTACTAME = "";
$USUARIO->BOTON_CUSTOM = "";

?>



<!DOCTYPE html>
<html lang="en" class="no-js" class="body-position">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"> 
	<link rel="icon" href="./tarjeta/assets/img/favicon.ico">
	<title>@<?= $USUARIO->PERMALINK_PROFILE . ' | hola.buzz'?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta name="keywords" content="Tarjetas de presentación">
	<meta name="author" content="BUZZ México">
	<meta name="description" content="@<?= $USUARIO->PERMALINK_PROFILE . '| hola.buzz'; ?>">
	<meta property="og:type" content="article" />
	<meta property="og:title" content="@<?= $USUARIO->PERMALINK_PROFILE . ' | hola.buzz'; ?>" />
	<meta property="og:description" content="¡Conoce más sobre mí!" />
	<meta property="og:image" content="<?= $global_public_repo . $USUARIO->FOTO_PROFILE; ?>" />
	<meta property="og:url" content="hola.buzz" />
	<meta property="og:site_name" content="BUZZ México" />
	<meta name="facebook-domain-verification" content="296k1fttgoy3zxdqphqkjikapp7xra" />
	<link rel="shortcut icon" href="./tarjeta/assets/img/favicon.ico">

	<link rel="stylesheet" href="./tarjeta/assets/css/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/reset.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/bootstrap-grid.min.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/animations.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/perfect-scrollbar.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/owl.carousel.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/owl.theme.default.min.css" type="text/css">
	<link rel="stylesheet" href="./tarjeta/assets/css/magnific-popup.css" type="text/css">


	<link rel="stylesheet" href="./tarjeta/assets-panel/css/icons.min.css" type="text/css">
	<?php if(strpos($USUARIO->COLOR , '#' ) === 0):?>
    <style>
		.checkbox input[type=checkbox] {
			-webkit-appearance: none;
			-moz-appearance:    none;
			appearance:         none;
		}
		:root{--color-custom: <?=strtolower($USUARIO->COLOR)?>;}
		
	</style>
	<link rel="stylesheet" href="./tarjeta/assets/css/custom.css" type="text/css">

    <?php else:?>
      	<link rel="stylesheet" href="./tarjeta/assets/css/<?=strtolower($USUARIO->COLOR)?>.css" type="text/css">
    <?php endif;?>
    <link rel="stylesheet" href="./tarjeta/assets/css/fonts.css" type="text/css">
    <link rel="stylesheet" href="./tarjeta/assets/css/buzz.css?version=<?= VERSION ?>" type="text/css">
    <link rel="stylesheet" href="./tarjeta/assets/css/collapse.css?version=<?= VERSION ?>" type="text/css">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;800;900&display=swap" rel="stylesheet">

    <script src="./tarjeta/assets/js/modernizr.custom.js"></script>
    <script src="./tarjeta/assets/js/jquery-2.1.3.min.js"></script>
    <?php include $ref_rel."common/apiserver.php"; ?>
    <script type="text/javascript">
      $(window).load(function() {
        $(".loader").fadeOut("fast");
      });
    </script>
    <script>
      <?php echo 'var global_token = "'.$token.'";'; ?>
      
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
    <script async src="//www.instagram.com/embed.js"></script>
    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    <!-- <script async src="https://www.tiktok.com/embed.js"></script> -->
    <script>
        if(navigator.userAgent.match(/iPhone/i)) {
            document.write(`
                <style>
                .body-position {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    min-height: 100%;
                    overflow: auto;
                }
                </style>
            `);
        }

        function mostrarFormulario(){
            const formContacto = document.getElementById("formContacto");

            formContacto.style.height = "430px";
        }
        function cerrarFormulario(){
            const formContacto = document.getElementById("formContacto");

            formContacto.style.height = 0;
        }  
    </script>

  </head>

  <body style="scroll-behavior: auto; scroll-behavior: smooth;" class="body-position">
  <div class="loader" style="background: url('<?php echo $global_public_repo . '/' . $CUSTOM->GIF; ?>') center no-repeat rgb(241,241,238) ; background-size: auto 100%;"></div>

    <!-- Animated Background --> 
    <!-- <div class="lm-animated-bg" style="background-image: url(./assets/img/main_bg.png);"></div> -->
    <!-- /Animated Background -->

    <!-- Loading animation -->
    
    <!-- /Loading animation -->
    <div class="page" style="scroll-behavior: auto; scroll-behavior: smooth; overflow: scroll;">
      <div class="page-content" style=" background-color:   white ;" >
        <!-- End Mobile Navigation -->
        <!-- End Arrows Nav -->
        <div  id="vue-content" class="bg-light">
          <div >
            
           <!-- Home Subpage -->
           <section   style="width: 100%; height: 100%; margin:0;">
              <div class="encabezado" style="text-align:center;" :style="user.backgroundStyle">
              </div>
              <div class="profile-photo">
                <img src="<?= $USUARIO->FOTO_PROFILE ? $global_public_repo . '/' . $USUARIO->FOTO_PROFILE : './tarjeta/assets/img/user_buzz.png'; ?>" alt="<?= $USUARIO->NOMBRE ?>" class=" imagen">
                
              </div>               

              
              <!-- Para no mostrar imagen en Freemium o Premium --->
              <?php if($USUARIO->TIPO != "freemium" && $USUARIO->TIPO != "premium"){ ?>
                <img class="qr_2" src="./tarjeta/assets/img/WHITE.PNG" alt="logoblanco">
              <?php } ?>


              <div class="section-content" style="scroll-behavior: auto; scroll-behavior: smooth;">
                <!-- End of Contact Info -->
                <!-- Contact Form -->
                <!-- <div id="map" class="map"></div>-->
                <div class="container">
                  <div class="mosaico">  
                    <p id="user-name">@<?= $USUARIO->PERMALINK_PROFILE ?>
                    <?php if ($USUARIO->VERIFICADO == 1): ?>
                      <img src="./tarjeta/assets/img/checkmark.png" width="25" height="25" style="display: inline-flex;" class="color">
                    <?php endif; ?>
                    </p>
                  </div> <br>                
                  <?php if ($USUARIO->BOTON_CONTACTAME == 1) {?>
                    <button class="btn border start-50 translate-middle" :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR" style="margin-bottom: 0px; font-family: Montserrat; font-weight: 600;" onclick="mostrarFormulario()">Contáctame <i class="fa fa-paper-plane ml-1"></i></button>
                  <?php } ?>

                  <template v-for="mosaic in mosaics">
                    <type-carousel v-if="mosaic.TIPO === 'carrusel'" :data="mosaic"></type-carousel>
                    <type-embed v-if="mosaic.TIPO === 'embeded'" :data="mosaic"></type-embed>
                    <type-image v-if="mosaic.TIPO === 'imagen'" :data="mosaic"></type-image>
                    <type-link v-if="mosaic.TIPO === 'link'" :data="mosaic"></type-link>
                    <type-social v-if="mosaic.TIPO === 'redes'" :data="mosaic"></type-social>
                    <type-text v-if="mosaic.TIPO === 'texto'" :data="mosaic" style="word-wrap: break-word;"></type-text>
                    <type-title v-if="mosaic.TIPO === 'titulo'" :data="mosaic"></type-title>
                    <type-video v-if="mosaic.TIPO === 'video'" :data="mosaic"></type-video>
                    <type-pdf v-if="mosaic.TIPO === 'pdf'" :data="mosaic"></type-pdf>
                    <type-whats v-if="mosaic.TIPO === 'whats'" :data="mosaic"></type-whats>
                    <type-email v-if="mosaic.TIPO === 'email'" :data="mosaic"></type-email>
                    <type-reservacion v-if="mosaic.TIPO === 'reservacion'" :data="mosaic"></type-reservacion>
                  </template>

             </div>
             <div class="controls two-columns" style="margin-top:10px; background: #F5F5F5;">
              <div align="center">        
                <div class="logo d-flex justify-content-center">
                 <p class="buzz-sm">Powered by</p>
                 <a href="https://my.hola.buzz/"><img class="buzz-sm" src="./tarjeta/assets/img/Logo_Buzz.png" width="auto" height="100px" alt="Logo Buzz"></a>
               </div>
             </div>
           </div>
         </section>

         <!-- -------------------------- -->
         <div class="w-100 d-flex justify-content-center position-sticky bottom-0" style="z-index: 1;">
            <div class="card d-flex align-items-center w-auto" id="formContacto" style="border-top-left-radius: 25px; border-top-right-radius: 25px;">
                <button class="mb-0 btn btn-default btn-circle text-white fw-bolder position-absolute top-0 end-0" 
                style="background: transparent; margin-right: 7px; height: 36px; border:none;" onclick="cerrarFormulario()">
                    <svg style="z-index: 2;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--! Font Awesome Pro 6.2.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. --><path d="M256 512c141.4 0 256-114.6 256-256S397.4 0 256 0S0 114.6 0 256S114.6 512 256 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                </button>
                <p class="mt-5 mb-3" style="font-family: Montserrat; font-weight: bold; font-size: 21px;">¡Compárteme tu contacto!</p>

                <input type="text" class="form-control w-75 my-1 form-text-area" id="formNombre" placeholder="Nombre*" v-model="nombre" >
                <input type="email" class="form-control w-75 my-1 form-text-area" id="formCorreo" placeholder="Correo*" v-model="mail" >
                <input type="text" class="form-control w-75 my-1 form-text-area" id="formTelefono" placeholder="Teléfono" v-model="tel" >
                <textarea v-model="msg" class="form-control w-75 my-1 form-text-area" id="formMensaje" placeholder="Mensaje" rows="2" ></textarea>
                <div class="d-flex flex-row w-75 ">
                  <input  type="checkbox" v-model="terms" style="height: 30px;"> &nbsp; &nbsp;
                  <p class="" style="font-family: Montserrat; font-size: 10px; font-weight: 600; line-height: 150%;"> He leído y acepto los <a href="https://my.hola.buzz/terminos-y-condiciones" target="_blank" class="link-dark text-decoration-underline" style="font-family: Montserrat;">Términos y Condiciones</a> y el <a href="https://my.hola.buzz/aviso-de-privacidad" target="_blank" class="link-dark text-decoration-underline" style="font-family: Montserrat;">Aviso de Privacidad</a>.</p>
                </div>
                <button class="btn btn-light px-5 fw-bold text-white mb-0" style="background-color: #75AAFF; border-radius: 11px;   " @click="sendMail()">Enviar</button>
            </div>
          </div>
          <!-- -------------------------- -->

         <!-- Contact Subpage -->
			<?php if($USUARIO->PASSWORD_PERFIL != "" && $USUARIO->PASSWORD_PERFIL != NULL){ ?>
			<div class="modal" tabindex="-1" id="password-modal">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Contraseña</h5>
						</div>
						<div class="modal-body">
							<p>El perfil al que deseas acceder está protegido. Por favor, ingresa la contraseña para continuar.</p>
							<input type="password" class="form-control" id="password">
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-primary" onclick="validarPassword()">Aceptar</button>
						</div>
					</div>
				</div>
			</div>
			<?php } ?>

         <!-- End of Contact Subpage -->
       </div>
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
<!-- <script data-cfasync="false" src="../../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></><script src="assets/js/jquery-2.1.3.min.js"></script> -->
<script src="./tarjeta/assets/js/animating.js"></script>

<script src="./tarjeta/assets/js/imagesloaded.pkgd.min.js"></script>
<!-- <script src='../../../../recaptcha/api.js'></script> -->

<script src="./tarjeta/assets/js/bootstrap.bundle.min.js"></script>
<script src='./tarjeta/assets/js/perfect-scrollbar.min.js'></script>
<script src='./tarjeta/assets/js/jquery.shuffle.min.js'></script>
<script src='./tarjeta/assets/js/masonry.pkgd.min.js'></script>
<script src='./tarjeta/assets/js/owl.carousel.min.js'></script>
<script src="./tarjeta/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

<!--  <script src="../../../../maps/api/js?key=AIzaSyCrDf32aQTCVENBhFJbMBKOUTiUAABtC2o"></script> -->
<!-- <script src="./assets/js/jquery.googlemap.js"></script> -->
<script src="./tarjeta/assets/js/validator.js"></script>
<script src="./tarjeta/assets/js/main.js"></script>

<script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
<script src="<?php echo $global_sitio_server; ?>/functions/vue.min.js"></script>
<script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

<style>
	.tile-leading {
		width: 90px;
		height: 90px;
	}
	.tile-leading img#image-complete,
	.tile-leading .container-custom {
		width: 100%;
		height: 100%;
	}
	.modal {
		font-family: var(--bs-body-font-family);
	}
	.modal h5 {
		font-family: var(--bs-headline-font-family);
	}
	.modal .btn-primary {
		font-family: var(--bs-headline-font-family);
		color: #fff;
		background-color: #0d6efd;
		border-color: #0d6efd;
		border-width: 1px;
	}
	.modal #password {
		width: 100%;
	}
	#password-modal {
		background-image: linear-gradient(115deg, #94d6c6 0, #8fd6cc 5%, #8cd6d2 10%, #8ad6d8 15%, #89d5de 20%, #8ad5e4 25%, #8cd4e9 30%, #90d3ed 35%, #95d1f0 40%, #9bd0f3 45%, #a2cef5 50%, #aaccf6 55%, #b2caf6 60%, #bac8f5 65%, #c3c6f4 70%, #cbc4f1 75%, #d3c2ee 80%, #dac0ea 85%, #e1bee5 90%, #e7bce0 95%, #ecbbda 100%);
		background-color: #94d6c6;
	}
	.btn-circle {
		font-family: var(--bs-body-font-family);
		opacity: .5;
		width: 30px;
		height: 30px;
		padding: 6px 0px;
		border-radius: 15px;
		text-align: center;
		font-size: 12px;
		line-height: 1.42857;
		background-color: rgb(166,166,166);
	}
	#formContacto{
		height: 0;
		overflow: hidden;
		transition: height 1s;
	}
	#formContacto *{
		font-family: var(--bs-body-font-family);
	}
	.form-text-area{
		background: #f7f7f7 !important;
		border: none !important;
		box-shadow: none !important;
		font-weight: 700 !important;
		font-family: Montserrat !important;
	}
	.page {
	overflow-x: hidden !important   ; /* Hide vertical scrollbar */
	}

	.swal2-title{
		font-family: Karla,sans-serif;
    font-size: 24px;
	}
	.swal2-content{
		font-family: Roboto,sans-serif;
    font-size: 16px;
	}
	.swal2-confirm{
		font-family: Roboto,sans-serif;
    font-size: 14.4px;
    background-color: #71B6F9 !important; 
    padding: 0.625em 2em !important;
	}
</style>

<script>

  const user = JSON.parse('<?=addslashes( json_encode($USUARIO) );?>');
  if('<?=$contactame?>') {
    user.CONTACTAME = JSON.parse('<?=$contactame;?>')
  } else {
    user.CONTACTAME = {tipo:"none",texto:"Contáctame",link:"#",saludo_contacto:""};
  }
  const globalPublicRepo = `<?=$global_public_repo;?>/`;

  if (user.FONDO_PROFILE) {
    user.backgroundStyle = `background-image: url('${globalPublicRepo}${user.FONDO_PROFILE}')`;
  } else {
    user.backgroundStyle = {backgroundColor: user.COLOR.startsWith('#') ? 'var(--color-custom)' : `var(--color-${user.COLOR })`};
  }

  let mosaics = <?= json_encode($MOSAICO); ?>;

  const current_date = new Date();
  let last_title = -1;
  let mostrar = 1;
  mosaics.map((mosaic, index) => {
    const start_date = new Date(mosaic.FECHA_INICIO)
    const end_date = new Date(mosaic.FECHA_FIN)
    if (mosaic.TIPO === 'titulo') {
      last_title = index;
      mostrar = mosaic.MOSTRAR;
    }
    mosaic.collapse = last_title;
    mosaic.MOSTRAR = mostrar;
    mosaic.is_visible = (
      mosaic.OCULTO === '0' &&
      current_date >= start_date &&
      (
        mosaic.FECHA_FIN === null ||
        current_date <= end_date
      )
    );
    return mosaic;
  });
  mosaics = mosaics.filter(mosaic => mosaic.is_visible);

	const password_modal = new bootstrap.Modal(document.getElementById('password-modal'));
	password_modal.show();

	function validarPassword(){
		let inputValue = document.getElementById("password").value;
		if(user.PASSWORD_PERFIL == inputValue ){
			password_modal.hide();
			document.getElementById("password-modal").style.display = "none";
		}else{
			Swal.fire({ icon: 'error', title: '¡Algo está mal!', text: 'Contraseña incorrecta' });
		}
	}
</script>

<script type="module" src="./tarjeta/profile.js?version=<?= VERSION ?>"></script>
<script src="../tarjeta/top-start.js?version=<?= VERSION ?>" type="application/javascript"></script>
</body>
</html>

