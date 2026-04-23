<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '36ccb15e53dab717908508d5a727371805e';
    
    $SECCIONES = get_secciones($token);
    session_start();
    $dos_niveles = array("articulo");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }
    
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $dos_niveles = array("articulo", "producto", "blog_detalles");
    $ref_rel = "./";
    if (in_array($_REQUEST["view"], $dos_niveles)) {
        $ref_rel = "../";
    }

    $context_post = stream_context_create($opts_post);

?>
<!DOCTYPE html>
<html lang="en">
    <head>


        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
        <meta name="facebook-domain-verification" content="dtpzbqxbvbd8wrpl6xlqax79nmb7gp" />
        
        <!-- Bootstrap CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
        <!-- Animate CSS --> 
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/themify-icons.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/main.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
        <!-- Cargar estilos específicos solo para Labor Social -->
        <?php if ($_REQUEST["view"] == "blog"): ?>
            <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/styles.css">
        <?php endif; ?>   
        
		<meta name="CleverCloud" content="Medicinas Ultra">
        <meta name="description" content="Medicinas Ultra | Líder en medicamentos Similares">
        <meta name="keywords" content="....">
        
        <!-- Title -->
        <title>Medicinas Ultra</title>
        <link rel="shortcut icon" href="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["favicon-kubotix"][0]; ?>" type="image/x-icon">

        <!-- Iconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <!-- Icono pestaña (favicon: usar imagen cuadrada 32x32 o .ico con 16x16 y 32x32) -->
        <link rel="icon" type="image/x-icon" href="./assets/img/logo/Icono.png">

  
        <!-- Generar ZIP -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        
        <!-- Variables Clever -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/day.min.js"></script> -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script><?php echo 'let global_token = "'.$token.'";'; ?></script>
        <!-- ---------------- DATE PICKER ------------------   -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
        <?php 
            $domain_to_track = 'medicinasultra.com'; 
            $owa_site_id = ''; 
            $matomo_site_id = '21'; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/4.5.0/fabric.min.js"></script>
        <script type="text/javascript">
	        const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
            const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
            const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
            <?php echo 'var global_public_repo = "'.$global_public_repo.'";'; ?>
	    </script>
        
        <script src="<?php echo $global_sitio_server; ?>/functions/nodum.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/vendor/jquery-1.12.4.min.js"></script>
        <!-- vue-blockui desde el archivo -->
        <script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/jquery.blockUI.js"></script>
    </head>

    <body>

    <!-- <script src="assets/js/vue.js"></script> -->
    
        <?php
            require_once ( "header.php" );

            if ($_REQUEST["view"] == "")
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            else if (file_exists("modules/".$_REQUEST["view"].".php"))
                include_once "modules/".$_REQUEST["view"].".php";
            else
                echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
            if (file_exists("modules/".$_REQUEST["view"].".js"))
                    echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
                    echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';

            require_once ("footer.php");
        ?>

        <!--SCRIPTS DEL TEMA-->

        <script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>

        <script src="<?php echo $ref_rel;?>assets/js/popper.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/bootstrap.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/owl.carousel.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/isotope.pkgd.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/slick.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.meanmenu.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/ajax-form.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/waypoints.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.appear.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.countdown.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.knob.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.counterup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.scrollUp.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/imagesloaded.pkgd.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/plugins.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/print.js"></script>

        <!-- Jquery Appear JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <!---------------WHATSAPP------------>
        <style>
            .whatsapp-fixed {
            position: fixed;
            bottom: 80px;
            right: 45px;
            z-index: 999;
            opacity: 1;
            visibility: visible;
            display: none !important;
            }

            .whatsapp-fixed-a{
                display: block;
                height: 60px;
                width: 60px;
                line-height: 60px;
                text-align: center;
                border-radius: 30px;
                background-image: url("assets/img/about/wa_icon_2.png");
                background-size: contain; 
                background-repeat: no-repeat; 
                background-position: center;
            } 

            .btn_whatsapp {
                height: 36px;
                margin-top: auto;
                margin-bottom: auto;
                font-size: 1.2rem; 
                margin-right: 10px; 
                align-items: center; 
                display: flex; 
                padding: 10px 10px 10px 10px; 
                font-size: 1.4vh;
            }
        </style>    
       <div class="whatsapp-fixed" style="display: flex;">
            <a  href="<?php echo($_SESSION["id_usuario"]?'tienda':'contacto')?>" class="c-btn up-card-producto btn_whatsapp bg-primary-red-ultra">Haz tu pedido aquí </a>
            <a class="whatsapp-fixed-a up-card-producto" href="https://wa.me/523328340338" target="_blank" style=""> 
                <svg style="margin-bottom: 9px;" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="40" height="40" viewBox="0,0,256,256">
                    <g fill-opacity="1" fill="#FFF" fill-rule="nonzero" stroke="none" stroke-width="5" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(5.12,5.12)"><path d="M25,2c-12.69047,0 -23,10.30953 -23,23c0,4.0791 1.11869,7.88588 2.98438,11.20898l-2.94727,10.52148c-0.09582,0.34262 -0.00241,0.71035 0.24531,0.96571c0.24772,0.25536 0.61244,0.35989 0.95781,0.27452l10.9707,-2.71875c3.22369,1.72098 6.88165,2.74805 10.78906,2.74805c12.69047,0 23,-10.30953 23,-23c0,-12.69047 -10.30953,-23 -23,-23zM25,4c11.60953,0 21,9.39047 21,21c0,11.60953 -9.39047,21 -21,21c-3.72198,0 -7.20788,-0.97037 -10.23828,-2.66602c-0.22164,-0.12385 -0.48208,-0.15876 -0.72852,-0.09766l-9.60742,2.38086l2.57617,-9.19141c0.07449,-0.26248 0.03851,-0.54399 -0.09961,-0.7793c-1.84166,-3.12289 -2.90234,-6.75638 -2.90234,-10.64648c0,-11.60953 9.39047,-21 21,-21zM16.64258,13c-0.64104,0 -1.55653,0.23849 -2.30859,1.04883c-0.45172,0.48672 -2.33398,2.32068 -2.33398,5.54492c0,3.36152 2.33139,6.2621 2.61328,6.63477h0.00195v0.00195c-0.02674,-0.03514 0.3578,0.52172 0.87109,1.18945c0.5133,0.66773 1.23108,1.54472 2.13281,2.49414c1.80347,1.89885 4.33914,4.09336 7.48633,5.43555c1.44932,0.61717 2.59271,0.98981 3.45898,1.26172c1.60539,0.5041 3.06762,0.42747 4.16602,0.26563c0.82216,-0.12108 1.72641,-0.51584 2.62109,-1.08203c0.89469,-0.56619 1.77153,-1.2702 2.1582,-2.33984c0.27701,-0.76683 0.41783,-1.47548 0.46875,-2.05859c0.02546,-0.29156 0.02869,-0.54888 0.00977,-0.78711c-0.01897,-0.23823 0.0013,-0.42071 -0.2207,-0.78516c-0.46557,-0.76441 -0.99283,-0.78437 -1.54297,-1.05664c-0.30567,-0.15128 -1.17595,-0.57625 -2.04883,-0.99219c-0.8719,-0.41547 -1.62686,-0.78344 -2.0918,-0.94922c-0.29375,-0.10568 -0.65243,-0.25782 -1.16992,-0.19922c-0.51749,0.0586 -1.0286,0.43198 -1.32617,0.87305c-0.28205,0.41807 -1.4175,1.75835 -1.76367,2.15234c-0.0046,-0.0028 0.02544,0.01104 -0.11133,-0.05664c-0.42813,-0.21189 -0.95173,-0.39205 -1.72656,-0.80078c-0.77483,-0.40873 -1.74407,-1.01229 -2.80469,-1.94727v-0.00195c-1.57861,-1.38975 -2.68437,-3.1346 -3.0332,-3.7207c0.0235,-0.02796 -0.00279,0.0059 0.04687,-0.04297l0.00195,-0.00195c0.35652,-0.35115 0.67247,-0.77056 0.93945,-1.07812c0.37854,-0.43609 0.54559,-0.82052 0.72656,-1.17969c0.36067,-0.71583 0.15985,-1.50352 -0.04883,-1.91797v-0.00195c0.01441,0.02867 -0.11288,-0.25219 -0.25,-0.57617c-0.13751,-0.32491 -0.31279,-0.74613 -0.5,-1.19531c-0.37442,-0.89836 -0.79243,-1.90595 -1.04102,-2.49609v-0.00195c-0.29285,-0.69513 -0.68904,-1.1959 -1.20703,-1.4375c-0.51799,-0.2416 -0.97563,-0.17291 -0.99414,-0.17383h-0.00195c-0.36964,-0.01705 -0.77527,-0.02148 -1.17773,-0.02148zM16.64258,15c0.38554,0 0.76564,0.0047 1.08398,0.01953c0.32749,0.01632 0.30712,0.01766 0.24414,-0.01172c-0.06399,-0.02984 0.02283,-0.03953 0.20898,0.40234c0.24341,0.57785 0.66348,1.58909 1.03906,2.49023c0.18779,0.45057 0.36354,0.87343 0.50391,1.20508c0.14036,0.33165 0.21642,0.51683 0.30469,0.69336v0.00195l0.00195,0.00195c0.08654,0.17075 0.07889,0.06143 0.04883,0.12109c-0.21103,0.41883 -0.23966,0.52166 -0.45312,0.76758c-0.32502,0.37443 -0.65655,0.792 -0.83203,0.96484c-0.15353,0.15082 -0.43055,0.38578 -0.60352,0.8457c-0.17323,0.46063 -0.09238,1.09262 0.18555,1.56445c0.37003,0.62819 1.58941,2.6129 3.48438,4.28125c1.19338,1.05202 2.30519,1.74828 3.19336,2.2168c0.88817,0.46852 1.61157,0.74215 1.77344,0.82227c0.38438,0.19023 0.80448,0.33795 1.29297,0.2793c0.48849,-0.05865 0.90964,-0.35504 1.17773,-0.6582l0.00195,-0.00195c0.3568,-0.40451 1.41702,-1.61513 1.92578,-2.36133c0.02156,0.0076 0.0145,0.0017 0.18359,0.0625v0.00195h0.00195c0.0772,0.02749 1.04413,0.46028 1.90625,0.87109c0.86212,0.41081 1.73716,0.8378 2.02148,0.97852c0.41033,0.20308 0.60422,0.33529 0.6543,0.33594c0.00338,0.08798 0.0068,0.18333 -0.00586,0.32813c-0.03507,0.40164 -0.14243,0.95757 -0.35742,1.55273c-0.10532,0.29136 -0.65389,0.89227 -1.3457,1.33008c-0.69181,0.43781 -1.53386,0.74705 -1.8457,0.79297c-0.9376,0.13815 -2.05083,0.18859 -3.27344,-0.19531c-0.84773,-0.26609 -1.90476,-0.61053 -3.27344,-1.19336c-2.77581,-1.18381 -5.13503,-3.19825 -6.82031,-4.97266c-0.84264,-0.8872 -1.51775,-1.71309 -1.99805,-2.33789c-0.4794,-0.62364 -0.68874,-0.94816 -0.86328,-1.17773l-0.00195,-0.00195c-0.30983,-0.40973 -2.20703,-3.04868 -2.20703,-5.42578c0,-2.51576 1.1685,-3.50231 1.80078,-4.18359c0.33194,-0.35766 0.69484,-0.41016 0.8418,-0.41016z"></path></g></g>
                </svg>
                <img src="assets/img/about/wa_icon.png" alt="" width="30" height="30">
             </a>
        </div>  
    </body>
    <!-- 1. Componente Carrusel -->
    <!-- script src="components/carrusel-banners.js"></script -->
    <!-- 2. Controlador principal 
    <script src="inicio.js"></script> -->
    <!-- 3. Montar Vue -->
    <!-- script>
        new Vue({ el: '#app' });
    </script --> 

    <!-- Cargar componente carrusel solo para inicio -->
    <?php if ($_REQUEST["view"] == "inicio"): ?>
        <script src="<?php echo $ref_rel;?>components/carrusel-banners.js"></script>
        <script src="<?php echo $ref_rel;?>components/carrusel-productos-recientes.js"></script>
        <script>
            new Vue({ el: '#app' });
        </script>
    <?php endif; ?>
</html>