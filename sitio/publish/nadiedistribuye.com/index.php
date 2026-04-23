<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    $token = '288e39353d7539c42361f66d5154ad15e8d';
    $SECCIONES = get_secciones($token);
    session_start();

    if(isset($_REQUEST["view"]) && in_array($_REQUEST["view"], ["carrito", "mi_perfil", "pago", "pago-exitoso", "pago-fallido", "pago-pendiente"]) && (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != "true"))
    {
        header("Location: ./login");
        exit();
    }

    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $dos_niveles = array("articulo","producto");
    $ref_rel = "./";

    if(in_array($_REQUEST["view"], $dos_niveles))
    {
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

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/bootstrap.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/animate.min.css">
    <!-- Meanmenu CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/meanmenu.min.css">
    <!-- Boxicons CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/boxicons.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/flaticon.css">
    <!-- Odometer CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/odometer.min.css">
    <!-- Slick Min CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/slick.min.css">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/nice-select.min.css">
    <!-- Carousel CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.carousel.min.css">
    <!-- Carousel Default CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/owl.theme.default.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/magnific-popup.min.css">
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/fancybox.min.css">
    <!-- Style CSS2 -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/css2.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/main.css">
    <!-- Dark Theme CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/dark-theme.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/responsive.css">
    <!-- Toastr -->
    <link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" />
    <!-- Fontawesome Icon CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/fonts/fontawesome/css/all.min.css">

    <!--LINKS AGREGADOS DEL TEMA-->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/theme.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/font-awesome/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/animate.css/animate.css">
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/vendor/slick-carousel/slick/slick.css">

    <!--FIN DE LOS LINKS AGREGADOS -->

    <meta name="CleverCloud" content="Nadie Distribuye">
    <meta name="description" content="Nadie Distribuye, libros a tu alcance">
    <meta name="keywords" content="RP, Software en la nube, CRM, Sistemas empresariales, Nube empresarial, Aplicaciones empresariales, Automatización de procesos, Software, Plataforma para tu negocio">

    <!-- Title -->
    <title>Nadie Distribuye</title>
    <link rel="shortcut icon" href="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["favicon-kubotix"][0]; ?>" type="image/x-icon">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Variables Clever -->
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
    <script> <?php echo 'let global_token = "'.$token.'";'; ?></script>

    <!-- ---------------- DATE PICKER ------------------   -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <?php
        $domain_to_track = 'NadieDistribuye.com';
        $owa_site_id = '91a553ec5e652ce0677807a713451f0c';
        $matomo_site_id = '13';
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

    <script src="https://cdn.jsdelivr.net/npm/@linways/table-to-excel@1.0.4/dist/tableToExcel.min.js"></script>

</head>

<body>

    <?php
        require_once("header.php");

        if($_REQUEST["view"] == "")
        {
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        }
        else if(file_exists("modules/" . $_REQUEST["view"] . ".php"))
        {
            include_once "modules/" . $_REQUEST["view"] . ".php";
        }
        else
        {
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        }

        if(file_exists("modules/" . $_REQUEST["view"] . ".js"))
        {
            echo '<script type="text/javascript" src="./assets/js/credentials.js"></script>';
            echo '<script type="text/javascript" src="' . $ref_rel . 'modules/' . $_REQUEST["view"] . '.js"></script>';
        }

        require_once("footer.php");
    ?>

    <!-- Jquery Slim JS -->
    <script src="<?php echo $ref_rel;?>assets/js/jquery.min.js"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="<?php echo $ref_rel;?>assets/js/bootstrap.bundle.min.js"></script>
    <!-- Meanmenu JS -->
    <script src="<?php echo $ref_rel;?>assets/js/jquery.meanmenu.js"></script>
    <!-- Owl Carousel JS -->
    <script src="<?php echo $ref_rel;?>assets/js/owl.carousel.min.js"></script>
    <!-- Jquery Appear JS -->
    <script src="<?php echo $ref_rel;?>assets/js/jquery.appear.js"></script>
    <!-- Odometer JS -->
    <script src="<?php echo $ref_rel;?>assets/js/odometer.min.js"></script>
    <!-- Slick Min JS -->
    <script src="<?php echo $ref_rel;?>assets/js/slick.min.js"></script>
    <!-- Nice Select JS -->
    <script src="<?php echo $ref_rel;?>assets/js/nice-select.min.js"></script>
    <!-- Magnific Popup JS -->
    <script src="<?php echo $ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Fancybox JS -->
    <script src="<?php echo $ref_rel;?>assets/js/fancybox.min.js"></script>
    <!-- Ajaxchimp JS -->
    <script src="<?php echo $ref_rel;?>assets/js/jquery.ajaxchimp.min.js"></script>
    <!-- Form Validator JS -->
    <script src="<?php echo $ref_rel;?>assets/js/form-validator.min.js"></script>
    <!-- Contact JS -->
    <script src="<?php echo $ref_rel;?>assets/js/contact-form-script.js"></script>
    <!-- Wow JS -->
    <script src="<?php echo $ref_rel;?>assets/js/wow.min.js"></script>
    <!-- Jquery JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="<?=$ref_rel;?>assets/js/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
    <!-- Waypoint JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery.waypoints.js"></script>
    <!-- Magnific Popup JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
    <!-- CounterUp JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery.counterup.min.js"></script>
    <!-- Meanmenu JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery.meanmenu.min.js"></script>
    <!-- Owl-Carousel JS -->
    <script src="<?=$ref_rel;?>assets/js/owl.carousel.min.js"></script>
    <!-- Lazysizes -->
    <script src="<?=$ref_rel;?>assets/js/lazysizes.min.js"></script>
    <!-- Main script JS -->
    <script src="<?=$ref_rel;?>assets/js/script.js"></script>
    <!-- Print script JS -->
    <script src="<?=$ref_rel;?>assets/js/owl.carousel.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo $ref_rel;?>assets/js/main.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!--SCRIPTS AGREGADOS DEL TEMA-->
    <script src="<?php echo $ref_rel;?>assets/vendor/docstema/jquery.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/docstema/jquery-migrate.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/docstema/popper.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/bootstrap/bootstrap.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/docstema/bootstrap-select.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/slick-carousel/slick/slick.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/docstema/jquery.zeynep.js"></script>
    <script src="<?php echo $ref_rel;?>assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/hs.core.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.unfold.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.malihu-scrollbar.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.header.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.slick-carousel.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.selectpicker.js"></script>
    <script src="<?php echo $ref_rel;?>assets/js/components/hs.show-animation.js"></script>
    <script src="<?=$ref_rel;?>assets/js/print.js"></script>
    <script src="<?=$ref_rel;?>assets/js/qrcode.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/easy.qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script data-cfasync="false" src="<?php echo $ref_rel;?>cdn-cgi/scripts/jquery.blockUI.js"></script>

    <script>
    $(document).on('ready', function()
    {
        // initialization of unfold component
        $.HSCore.components.HSUnfold.init($('[data-unfold-target]'));

        // initialization of slick carousel
        $.HSCore.components.HSSlickCarousel.init('.js-slick-carousel');

        // initialization of header
        $.HSCore.components.HSHeader.init($('#header'));

        // initialization of malihu scrollbar
        $.HSCore.components.HSMalihuScrollBar.init($('.js-scrollbar'));

        // initialization of show animations
        $.HSCore.components.HSShowAnimation.init('.js-animation-link');

        // init zeynepjs
        var zeynep = $('.zeynep').zeynep(
        {
            onClosed: function()
            {
                $("body main").attr("style", "");
                console.log('the side menu is closed.');
            },
            onOpened: function()
            {
                $("body main").attr("style", "pointer-events: none;");
                console.log('the side menu is opened.');
            }
        });

        // Manejar clic en el overlay de Zeynep para cerrar el menú
        $(".zeynep-overlay").click(function()
        {
            zeynep.close();
        });

        // Abrir o cerrar el menú lateral al hacer clic en el botón correspondiente
        $(".cat-menu").click(function()
        {
            if($("html").hasClass("zeynep-opened"))
            {
                zeynep.close();
            }
            else
            {
                zeynep.open();
            }
        });

        $(".d-flex.align-items-center .close").click(function(event)
        {
            event.preventDefault();
            zeynep.close();
        });

        $("#close-menu-button").click(function(event)
        {
            event.preventDefault();
            console.log('Close button clicked.');
            zeynep.close();
        });

        // Manejar clic en el botón de cerrar del menú lateral
        $("#close-menu-button").click(function(event)
        {
            event.preventDefault();
            zeynep.close();
        });

        // Cerrar el menú al hacer clic fuera de él
        $(document).click(function(event)
        {
            if(!$(event.target).closest('.zeynep, .cat-menu, #close-menu-button').length && $("html").hasClass("zeynep-opened"))
            {
                zeynep.close();
            }
        });
    });
    </script>
    <!--FIN DE SCRIPTS AGREGADOS DEL TEMA-->
</body>
</html>