<style>
    .team-img{
        height:250px;
    }
    </style>
<body class="inner-pages hd-white about">
    <!-- Wrapper -->
    <div id="wrapper" >

        <section class="headings" style="background: -webkit-gradient(linear, left top, left bottom, from(rgba(18, 27, 34, 0.6)), to(rgba(18, 27, 34, 0.6))), url(<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["Imagen-inicial"][0]; ?>) no-repeat center center; background: linear-gradient(rgba(18, 27, 34, 0.6), rgba(18, 27, 34, 0.6)), url(<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["Imagen-inicial"][0]; ?>) no-repeat center center;">
            <div class="text-heading text-center">
                <div class="container">
                    <h1 style="text-transform: none; font-weight: 700; font-size: 40px; margin-bottom: 0;font-family: Silka Bold!important; line-height: 2.5;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["Titulo-principal"][0]; ?></h1>
                    <h2 style="margin-top: -10px;"><a href="<?=$ref_rel?>inicio"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["Palabra-1-ruta"][0]; ?> </a> &nbsp;/&nbsp; <?php echo $SECCIONES["SOBRE_NOSOTROS"]["Palabra-2-ruta"][0]; ?></h2>
                </div>
            </div>
        </section>
        <!-- END SECTION HEADINGS -->

        <!-- START SECTION ABOUT -->
        <section class="about-us fh">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12 who-1">
                        <div>
                            <h2 class="text-left mb-4" style="font-weight: 600; text-transform: none; font-family: Silka Bold!important;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["texto-titulo-1"][0]; ?></h2>
                        </div>
                        <div class="pftext">
                            <p style="font-size: 16px;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["texto-parrafo-1"][0]; ?></p>
                        </div>
                       <!-- <div class="box bg-2">
                            <a href="#" class="text-center button button--moema button--text-thick button--text-upper button--size-s">Leer más...</a>
                            <img src="assets/images/signature.png" class="ml-5" alt="">
                        </div> -->
                    </div>
                    <div class="col-lg-6 col-md-12 col-xs-12">
                        <div class="wprt-image-video w50">
                            <img alt="image" src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["imagen-1"][0]; ?>">
                            <!-- <a class="icon-wrap popup-video popup-youtube" href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["video-1"][0]; ?>">
                                <i class="fa fa-play"></i>
                            </a>
                            <div class="iq-waves">
                                <div class="waves wave-1"></div>
                                <div class="waves wave-2"></div>
                                <div class="waves wave-3"></div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION ABOUT -->

        <!-- START SECTION WHY CHOOSE US -->
      <section class="how-it-works bg-white-2">
            <div class="container">
                <div class="sec-title">
                    <h2><span style="font-weight: 600; text-transform: none; font-family: Silka Bold!important;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["titulo-1"][0]; ?></span><!--Elegirnos--></h2>
                    <p style="font-size: 16px;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["subtitulo-1"][0]; ?></p>
                </div>
                <div class="row service-1">
                    <article class="col-lg-4 col-md-6 col-xs-12 serv">
                        <div class="serv-flex">
                            <div class="art-1 img-13">
                                <img src="assets/images/icons/icon-4.svg" alt="" style="fill:#d6ae36;">
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-1-titulo"][0]; ?></h3>
                            </div>
                            <div class="service-text-p">
                                <p class="text-center"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-1-descripcion"][0]; ?></p>
                            </div>
                        </div>
                    </article>
                    <article class="col-lg-4 col-md-6 col-xs-12 serv">
                        <div class="serv-flex">
                            <div class="art-1 img-14">
                                <img src="assets/images/icons/icon-5.svg" alt="">
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-2-titulo"][0]; ?></h3>
                            </div>
                            <div class="service-text-p">
                                <p class="text-center"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-2-descripcion"][0]; ?></p>
                            </div>
                        </div>
                    </article>
                    <article class="col-lg-4 col-md-6 col-xs-12 serv mb-0 pt">
                        <div class="serv-flex arrow">
                            <div class="art-1 img-15">
                                <img src="assets/images/icons/icon-6.svg" alt="">
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-3-titulo"][0]; ?></h3>
                            </div>
                            <div class="service-text-p">
                                <p class="text-center"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["razon-3-descripcion"][0]; ?></p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section> 
        <!-- END SECTION WHY CHOOSE US -->

        <!-- START SECTION COUNTER UP -->
        <section class="counterup">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-xs-12">
                        <div class="countr">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <div class="count-me">
                                <p class="counter text-left"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["count-cv-1"][0]; ?></p><!--Contador Casas vendidas -->
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["title-cv-1"][0]; ?></h3><!-- Casas vendidas -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                        <div class="countr">
                            <i class="fa fa-list" aria-hidden="true"></i>
                            <div class="count-me">
                                <p class="counter text-left"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["count-ld-1"][0]; ?></p><!--Contador Listados diarios -->
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["title-ld-1"][0]; ?></h3><!-- Listados diarios -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                        <div class="countr mb-0">
                            <i class="fa fa-users" aria-hidden="true"></i>
                            <div class="count-me">
                                <p class="counter text-left"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["count-ae-1"][0]; ?></p><!-- Contador Agentes expertos -->
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["title-ae-1"][0]; ?></h3><!-- Agentes expertos -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                        <div class="countr mb-0 last">
                            <i class="fa fa-trophy" aria-hidden="true"></i>
                            <div class="count-me">
                                <p class="counter text-left"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["count-pg-1"][0]; ?></p><!-- Contador Premios ganados -->
                                <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["title-pg-1"][0]; ?></h3><!-- Premios ganados -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION COUNTER UP -->

        <!-- START SECTION AGENTS -->
        <section class="team">
            <div class="container">
                <div class="sec-title">
                    <h2 style="font-weight: 600 !important;text-transform: none !important; font-family: Silka Bold!important;"><span >Nuestro </span>Equipo</h2>
                    <p style="font-size: 16px;">Brindamos un servicio completo en cada paso.</p>
                </div>
                <div class="row team-all">
                    <div class="col-lg-3 col-md-6 team-pro">
                        <div class="team-wrap">
                            <div class="team-img">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-ag-1"][0]; ?>" alt="">
                            </div>
                            <div class="team-content">
                                <div class="team-info">
                                    <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-ag-1"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["puesto-ag-1"][0]; ?></p>
                                    <div class="team-socials">
                                        <ul>
                                            <li>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["fb-ag-1"][0]; ?>" title="facebook" target="_blank"><i class="fa fa-facebook" aria-hidden="true" ></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["twitter-ag-1"][0]; ?>" title="twitter" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["insta-ag-1"][0]; ?>" title="instagran" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <span><!-- <a href="team-details.html">View perfil</a> --></span> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 team-pro">
                        <div class="team-wrap">
                            <div class="team-img">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-ag-2"][0]; ?>" alt="">
                            </div>
                            <div class="team-content">
                                <div class="team-info">
                                    <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-ag-2"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["puesto-ag-2"][0]; ?></p>
                                    <div class="team-socials">
                                        <ul>
                                            <li>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["fb-ag-2"][0]; ?>" title="facebook" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["twitter-ag-2"][0]; ?>" title="twitter" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["insta-ag-2"][0]; ?>" title="instagran" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- <span><a href="team-details.html">View perfil</a></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 team-pro pb-none">
                        <div class="team-wrap">
                            <div class="team-img">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-ag-3"][0]; ?>" alt="">
                            </div>
                            <div class="team-content">
                                <div class="team-info">
                                    <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-ag-3"][0]; ?></h3>
                                    <p><!-- Fundador &amp; CEO --> <?php echo $SECCIONES["SOBRE_NOSOTROS"]["puesto-ag-3"][0]; ?></p>
                                    <div class="team-socials">
                                        <ul>
                                            <li>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["fb-ag-3"][0]; ?>" title="facebook" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["twitter-ag-3"][0]; ?>" title="twitter" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["insta-ag-3"][0]; ?>" title="instagran" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- <span><a href="team-details.html">View perfil</a></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 team-pro kat">
                        <div class="team-wrap">
                            <div class="team-img">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-ag-4"][0]; ?>" alt="">
                            </div>
                            <div class="team-content">
                                <div class="team-info">
                                    <h3><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-ag-4"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["puesto-ag-4"][0]; ?></p>
                                    <div class="team-socials">
                                        <ul>
                                            <li>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["fb-ag-4"][0]; ?>" title="facebook" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["twitter-ag-4"][0]; ?>" title="twitter" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                                                <a href="<?php echo $SECCIONES["SOBRE_NOSOTROS"]["insta-ag-4"][0]; ?>" title="instagran" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- <span><a href="team-details.html">View perfil</a></span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION AGENTS -->

        <!-- START SECTION TESTIMONIALS -->
        <section class="testimonials home18 bg-white">
            <div class="container">
               <div class="sec-title">
                    <h2><span style="text-transform: none; font-weight: 600; font-family: Silka Bold!important;"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["text-titluo-1"][0]; ?></span></h2>
                    <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["text-subtitulo-1"][0]; ?></p>
                </div>
                <div class="owl-carousel style1">
                    <div class="test-1 pb-0 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-1"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-1"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-1"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-1"][0]; ?></p>
                    </div>
                    <div class="test-1 pb-0 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-2"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-2"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-2"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star-o"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-2"][0]; ?></p>
                    </div>
                    <div class="test-1 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-3"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-3"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-3"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-3"][0]; ?></p>
                    </div>
                    <div class="test-1 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-4"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-4"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-4"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star-o"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-4"][0]; ?></p>
                    </div>
                    <div class="test-1 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-5"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-5"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-5"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-5"][0]; ?></p>
                    </div>
                    <div class="test-1 pt-0">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["SOBRE_NOSOTROS"]["img-cli-6"][0]; ?>" alt="">
                        <h3 class="mt-3 mb-0"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["nom-cli-6"][0]; ?></h3>
                        <h6 class="mt-1"><?php echo $SECCIONES["SOBRE_NOSOTROS"]["lug-cli-6"][0]; ?></h6>
                        <ul class="starts text-center mb-2">
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star"></i>
                            </li>
                            <li><i class="fa fa-star-o"></i>
                            </li>
                        </ul>
                        <p><?php echo $SECCIONES["SOBRE_NOSOTROS"]["com-cli-6"][0]; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <!-- END SECTION TESTIMONIALS -->

        <!-- STAR SECTION PARTNERS -->
        <!-- 
        <div class="partners bg-white-2">
            <div class="container">
                <div class="sec-title">
                    <h2><span>Nuestros </span>socios</h2>
                    <p>Las empresas que nos representan.</p>
                </div>
                <div class="owl-carousel style2">
                    <div class="owl-item"><img src="assets/images/partners/11.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/12.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/13.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/14.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/15.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/16.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/17.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/11.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/12.jpg" alt=""></div>
                    <div class="owl-item"><img src="assets/images/partners/13.jpg" alt=""></div>
                </div>
            </div>
        </div>
        -->
        <!-- END SECTION PARTNERS -->
         <!-- ARCHIVES JS -->
        <script src="<?=$ref_rel;?>assets/js/jquery-3.5.1.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/tether.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/popper.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/mmenu.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/mmenu.js"></script>
        <script src="<?=$ref_rel;?>assets/js/smooth-scroll.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/jquery.magnific-popup.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/popup.js"></script>
        <script src="<?=$ref_rel;?>assets/js/jquery.waypoints.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/jquery.counterup.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/counterup.js"></script>
        <script src="<?=$ref_rel;?>assets/js/owl.carousel.js"></script>
        <script src="<?=$ref_rel;?>assets/js/ajaxchimp.min.js"></script>
        <script src="<?=$ref_rel;?>assets/js/newsletter.js"></script>
        <script src="<?=$ref_rel;?>assets/js/color-switcher.js"></script>
        <script src="<?=$ref_rel;?>assets/js/inner.js"></script>

        <script>
            $('.style1').owlCarousel({
                loop: true,
                margin: 10,
                autoplay: false,
                autoplayTimeout: 5000,
                responsive: {
                    0: {
                        items: 1
                    },
                    400: {
                        items: 1,
                        margin: 20
                    },
                    500: {
                        items: 1,
                        margin: 20
                    },
                    768: {
                        items: 1,
                        margin: 20
                    },
                    991: {
                        items: 1,
                        margin: 20
                    },
                    1000: {
                        items: 1,
                        margin: 20
                    }
                }
            });

        </script>
        <script>
            $('.style2').owlCarousel({
                loop: true,
                margin: 0,
                dots: false,
                autoWidth: false,
                autoplay: true,
                autoplayTimeout: 5000,
                responsive: {
                    0: {
                        items: 2,
                        margin: 20
                    },
                    400: {
                        items: 2,
                        margin: 20
                    },
                    500: {
                        items: 3,
                        margin: 20
                    },
                    768: {
                        items: 4,
                        margin: 20
                    },
                    992: {
                        items: 5,
                        margin: 20
                    },
                    1000: {
                        items: 6,
                        margin: 20
                    }
                }
            });

        </script>

    </div>
    <!-- Wrapper / End -->
    <body>
