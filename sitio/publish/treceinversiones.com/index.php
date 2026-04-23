<?php
require "../../../version.php";
require '../../functions/apicalls.php';
$token = '71f624bbe763821187d0fa24694efe25cf7';
$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);

$SECCIONES = get_secciones($token);
session_start();
$dos_niveles = array("proyecto");
$ref_rel = "./";
if (in_array($_REQUEST["view"], $dos_niveles)) {
    $ref_rel = "../";
}
if ($_SESSION["logged_in"]) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/inver_by_user/?user=' . $_SESSION["usuario"]->ID_USUARIO, false, $context);
    $logged_inversionista = json_decode($response, true)["data"][0];
    if ($_REQUEST['new_proyecto']) {
        if ($_REQUEST['new_proyecto'] != 'todos') {
            $opts = [
                "http" => [
                    "method" => "GET",
                    "header" =>
                    "token: " . $_SESSION["token"] . " \r\n"
                ]
            ];
            $context = stream_context_create($opts);
            $reponse_get_proyecto = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $_REQUEST["new_proyecto"], false, $context);
            $_SESSION["proyecto_sesion"] = json_decode($reponse_get_proyecto)->data[0];
        } else {
            $data = new stdClass();
            $data->ID = 'todos';
            $data->NOMBRE = 'Todos los proyectos';
            $_SESSION["proyecto_sesion"] = $data;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--====== Title ======-->
    <title>Trece Inversiones</title>

    <!--====== Favicon Icon ======-->
    <link rel="icon" href="<?= $ref_rel; ?>assets/images/cropped-png-logo-32x32.png" sizes="32x32" />
    <link rel="icon" href="<?= $ref_rel; ?>assets/images/cropped-png-logo-192x192.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?= $ref_rel; ?>assets/images/cropped-png-logo-180x180.png" />

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/bootstrap.min.css">

    <!-- main youtube -->
    <!--<link rel='stylesheet' href="<?= $ref_rel; ?>assets/css/main.css"> -->

    <!--====== flaticon css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/flaticon.css">

    <!--====== odometer css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/odometer.min.css">

    <!--====== magnific popup css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/magnific-popup.css">

    <!--====== Font Family PopIns ======-->
    <link rel='stylesheet' id='krowd-fonts-css' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,900&#038;subset' type='text/css' media='all' />
    <!--====== Font Family Montserrat ======-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;1,100&display=swap" rel="stylesheet">

    <!--====== Fontawesome css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/font-awesome.min.css">

    <!--====== animate css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/animate.min.css">

    <!--====== Slick css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/slick.css">

    <!--====== Default css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/default.css">

    <!--====== DataTable css ======-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.11.4/r-2.2.9/datatables.min.css" />

    <!--====== Style css ======-->
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/style.css">


    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/treceinversiones.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/responsive-trece.css?version=<?= VERSION ?>">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/inicio.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/noticias.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/gestor-archivos.css">
    <link rel="stylesheet" href="<?= $ref_rel; ?>assets/css/tablero-inversiones.css">

    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>

    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>

    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

    <script>
        <?php echo 'var global_token = "' . $token . '";'; ?>
    </script>
    <?php
        $domain_to_track = 'treceinversiones.com';
        $owa_site_id = '';
        $matomo_site_id = '17';
        include "../../functions/clever-analytics-tags.php";
    ?>

</head>

<body>

    <!--====== OFFCANVAS MENU PART START ======-->

    <div class="off_canvars_overlay">

    </div>
    <div class="offcanvas_menu">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="offcanvas_menu_wrapper">
                        <div class="canvas_close">
                            <a href="javascript:void(0)"><i class="fa fa-times"></i></a>
                        </div>
                        <div class="offcanvas-social">
                            <ul class="text-center">
                                <li><a href="$"><i class="fa fa-facebook-square"></i></a></li>
                                <li><a href="$"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="$"><i class="fa fa-instagram"></i></a></li>
                                <li><a href="$"><i class="fa fa-dribbble"></i></a></li>
                            </ul>
                        </div>
                        <div id="menu" class="text-left ">
                            <ul class="offcanvas_main_menu">
                                <li class="menu-item-has-children active">
                                    <a href="<?= $ref_rel; ?>inicio">Inicio</a>
                                </li>
                                <li class="menu-item-has-children active">
                                    <a href="#">Conoce más</a>
                                    <ul class="sub-menu">
                                        <li><a>Nuestro equipo</a></li>
                                        <li><a href="<?= $ref_rel; ?>como-seleccionamos">Cómo seleccionamos</a></li>
                                        <li><a>Seguridad y confianza</a></li>
                                        <li><a>Cómo invertir</a></li>
                                        <li><a href="<?= $ref_rel; ?>glosario-de-terminos">Glosario de términos</a></li>
                                        <li><a href="<?= $ref_rel; ?>oportunidades">Oportunidades</a></li>
                                    </ul>
                                </li>
                                <li class="menu-item-has-children active">
                                    <a href="<?= $ref_rel; ?>calcula-tu-retorno">Calcula tu retorno</a>
                                </li>
                                <li class="menu-item-has-children active">
                                    <a>Quiero invertir</a>
                                </li>
                                <li class="menu-item-has-children active">
                                    <a href="<?= $ref_rel; ?>login">Inicia Sesión</a>
                                </li>
                                <li class="menu-item-has-children active">
                                    <a href="<?= $ref_rel; ?>formulario">Regístrate</a>
                                </li>
                                <?php
                                $opts = [
                                    "http" => [
                                        "method" => "GET",
                                        "header" =>
                                        "token: " . $token . " \r\n"
                                    ]
                                ];
                                $context = stream_context_create($opts);
                                $reponse = file_get_contents($global_apiserver . '/public/crowfounding/proyectos_by_user/?user=' . $logged_inversionista["ID"], false, $context);
                                $proyectos_navbar = json_decode($reponse, true)["data"];
                                ?>
                                <?php if (count($proyectos_navbar) > 0) : ?>
                                    <li class="menu-item-has-children active sesion">
                                        <a href="#"><?= $_SESSION["proyecto_sesion"]->NOMBRE ?></a>
                                        <ul class="sub-menu">
                                            <?php if (count($proyectos_navbar) > 0) : ?>
                                                <?php
                                                $params = http_build_query(array_merge($_GET, array('new_proyecto' => 'todos')));
                                                ?>
                                                <li><a class="text-center" href="./?<?= $params ?>" <?= $_SESSION["proyecto_sesion"]->ID == 'todos' ? 'style="background-color: #1b1f2e; color: #fff;"' : '' ?>>Todos los proyectos</a></li>
                                            <?php endif; ?>
                                            <?php foreach ($proyectos_navbar as $key => $p) : ?>
                                                <?php
                                                $params = http_build_query(array_merge($_GET, array('new_proyecto' => $p['ID_PROYECTO'])));
                                                ?>
                                                <li><a class="text-center" href="./?<?= $params ?>" <?= $_SESSION["proyecto_sesion"]->ID == $p['ID_PROYECTO'] ? 'style="background-color: #1b1f2e; color: #fff;"' : '' ?>><?= $p['NOMBRE'] ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="offcanvas_footer">
                            <span><a href="mailto:contacto@treceinversiones.com"><i class="fa fa-envelope-o"></i> contacto@treceinversiones.com</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== OFFCANVAS MENU PART ENDS ======-->
    <?php
    require "header.php";
    ?>

    <?php
    if ($_REQUEST["view"] == "") {
    ?>
        <script type="text/javascript">
            window.location.replace("<?= $ref_rel; ?>inicio");
        </script>
    <?php
    } else if (file_exists("modules/" . $_REQUEST["view"] . ".php")) {
        require "modules/" . $_REQUEST["view"] . ".php";
    } else {
    ?>
        <script type="text/javascript">
            window.location.replace("<?= $ref_rel; ?>inicio");
        </script>
    <?php
    }
    ?>

    <?php
    require "footer.php";
    ?>

    <!--====== jquery js ======-->
    <script src="<?= $ref_rel; ?>assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/vendor/jquery-3.5.1.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="<?= $ref_rel; ?>assets/js/bootstrap.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/popper.min.js"></script>

    <!--====== ajax contact js ======-->
    <script src="<?= $ref_rel; ?>assets/js/ajax-contact.js"></script>

    <!--====== odometer js ======-->
    <script src="<?= $ref_rel; ?>assets/js/odometer.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.appear.min.js"></script>

    <!--====== magnific popup js ======-->
    <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
    <!--====== magnific popup js 1======-->
    <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.js"></script>

    <!--====== Slick js ======-->
    <script src="<?= $ref_rel; ?>assets/js/slick.min.js"></script>

    <!--====== Chart js ======-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js" integrity="sha512-TW5s0IT/IppJtu76UbysrBH9Hy/5X41OTAbQuffZFU6lQ1rdcLHzpU5BzVvr/YFykoiMYZVWlr/PX1mDcfM9Qg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!--====== DataTable js ======-->
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.11.4/r-2.2.9/datatables.min.js"></script>

    <!--====== Moment js ======-->
    <script src="<?= $ref_rel; ?>assets/js/moment.min.js"></script>

    <!--====== Main js ======-->
    <script src="<?= $ref_rel; ?>assets/js/main.js"></script>


    <?php
    if ($_REQUEST["view"] == "") {
    ?>
        <script type="text/javascript" src="<?= $ref_rel; ?>modules/inicio.js?version=<?= VERSION ?>"></script>
    <?php
    } else if (file_exists("modules/" . $_REQUEST["view"] . ".js")) {
    ?>
        <script type="text/javascript" src="<?= $ref_rel; ?>modules/<?= $_REQUEST["view"] ?>.js?version=<?= VERSION ?>"></script>
    <?php
    } else {
    ?>
        <script type="text/javascript" src="<?= $ref_rel; ?>modules/inicio.js?version=<?= VERSION ?>"></script>
    <?php
    }
    ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
                disableOn: 700,
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,

                fixedContentPos: false
            });
            $(".button").magnificPopup({
                items: {
                    src: "https://www.youtube.com/watch?v=<?php echo $SECCIONES["COMO_INVERTIR"]["link-banner-video"][0]; ?>",
                },
                type: "iframe",
                iframe: {
                    markup: '<div class="mfp-iframe-scaler">' + '<div class="mfp-close"></div>' + '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>' + "</div>",
                    patterns: {
                        youtube: {
                            index: "youtube.com/",
                            id: "v=",
                            src: "//www.youtube.com/embed/%id%?autoplay=1",
                        },
                    },
                    srcAction: "iframe_src",
                },
            });
            $(".button-youtube-landing").magnificPopup({
                items: {
                    src: "https://www.youtube.com/watch?v=<?php echo $SECCIONES["PRINCIPAL"]["id-video-together-2"][0]; ?>",
                },
                type: "iframe",
                iframe: {
                    markup: '<div class="mfp-iframe-scaler">' + '<div class="mfp-close"></div>' + '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>' + "</div>",
                    patterns: {
                        youtube: {
                            index: "youtube.com/",
                            id: "v=",
                            src: "//www.youtube.com/embed/%id%?autoplay=1",
                        },
                    },
                    srcAction: "iframe_src",
                },
            });

        });

        $(document).ready(function() {
            $('.carousel').slick({
                infinite: true,
                slidesToShow: 5,
                slidesToScroll: 1,
                variableWidth: true,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 2000
            });
            $('.carousel-seguridad-confianza').slick({
                dots: true,
                infinite: true,
                speed: 300,
                slidesToShow: 1,
                variableHeight: true
            });
            $('.carousel-landing').slick({
                infinite: true,
                slidesToShow: 4,
                slidesToScroll: 1,
                variableWidth: true,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 2000
            });
            $('.carousel-equipo').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                slidesToShow: 2,
                slidesToScroll: 1,
                adaptiveHeight: true,
                variableWidth: true
            });
            $('.carousel-news').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                slidesToShow: 3,
                slidesToScroll: 1
            });            
        });

        // Slick version 1.5.8
    </script>    

    <script src="//code.tidio.co/ts0wbdikguttuxnexz6s8woyoieokaof.js" async></script>

<!-- Formating input number toLocaleString -->   
<script>
    $("input.mask").each((i,ele)=>{
            let clone=$(ele).clone(false)
            clone.attr("type","text")
            let ele1=$(ele)
            clone.val(Number(ele1.val()).toLocaleString("en"))
            $(ele).after(clone)
            $(ele).hide()
            clone.mouseenter(()=>{

                ele1.show()
                clone.hide()
            })
            setInterval(()=>{
                let newv=Number(ele1.val()).toLocaleString("en")
                if(clone.val()!=newv){
                    clone.val(newv)
                }
            },10)

            $(ele).mouseleave(()=>{
                $(clone).show()
                $(ele1).hide()
            })
            

        })
</script>
</body>

</html>