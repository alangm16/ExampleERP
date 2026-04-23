<?php

require "../../functions/apicalls.php";
$token = 'e8148136bbae9e7348c380236ab8b7a5';

insert_visita($token);
$POPUP = get_popup($token);
$SECCIONES = get_secciones($token);
$INSTAGRAM = get_instagram($token);

?>


<!DOCTYPE html>

<html class="no-js" lang="es">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>xdivision</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/xdivision/favicon.png">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/styles/vendor/bootstrap.min.css">
    <!-- Fonts -->
    <link rel="stylesheet" href="assets/fonts/et-lineicons/css/style.css">
    <link rel="stylesheet" href="assets/fonts/linea-font/css/linea-font.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/xdivision.css">
    <!-- Slider -->
    <link rel="stylesheet" href="assets/styles/vendor/slick.css">
    <!-- Lightbox -->
    <link rel="stylesheet" href="assets/styles/vendor/magnific-popup.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="assets/styles/vendor/animate.css">
    <!-- BG Video -->
    <link rel="stylesheet" href="assets/styles/vendor/jquery.mb.YTPlayer.min.css">


    <!-- Definity CSS -->
    <link rel="stylesheet" href="assets/styles/main.css">
    <link rel="stylesheet" href="assets/styles/responsive.css">
    <link rel="stylesheet" href="assets/styles/customizeXdivision.css">
    <!-- JS -->
    <script src="assets/js/vendor/modernizr-2.8.3.min.js"></script>


    <script>
      <?php echo 'var global_token = "'.$token.'";'; ?>
    </script>

    <?php include "../../functions/clever-analytics-tags.php"; ?>

  </head>

  <body id="page-top" data-spy="scroll" data-target=".navbar">

    <?php include "hover-css.php"; ?>  

    <!-- ========== Preloader ========== -->

    <div class="preloader">
      <img src="assets/images/loader.svg" alt="Loading...">
    </div>

    <!-- ========== Navigation ========== -->
    <header id="cabecera">
      <nav class="navbar navbar-default navbar-fixed-top mega navbar-inverse  navbar-trans navbar-fw">
        <div class="navbar-header page-scroll">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
            aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <!-- Logo -->
          <a class="navbar-brand" href=".">
            <img class="navbar-logo" src="./assets/images/xdivision/iconos/01_X_EsquinaSuperior.png" alt="Definity - Logo">
          </a>
        </div>

        <!-- Navbar Links -->
        <div id="navbar" class="navbar-collapse collapse page-scroll navbar-right">
          <ul class="nav navbar-nav">
            <li><a href="#home">Inicio<span class="sr-only"></span></a></li>
            <li><a href="#about">¿Qué Hacemos?<span class="sr-only"></span></a></li>
            <li><a href="#services">Servicios<span class="sr-only"></span></a></li>
            <li><a href="#portfolio">Portafolio<span class="sr-only"></span></a></li>
            <li><a href="#customers">Clientes<span class="sr-only"></span></a></li>
            <li><a href="#contact">Contacto<span class="sr-only"></span></a></li>
          </ul><!-- / .nav .navbar-nav -->
        </div>
        <!--/.navbar-collapse -->
      </nav><!-- / .navbar -->
    </header>

    <!-- ========== Hero Cover ========== -->
    <main id="home">
      <video src="./assets/videos/xdivisionTextureLoop.mp4" id="xdivisionBgVideo" autoplay loop playsinline muted>
      </video>  
    </main>
    <!-- / .fs-video-hero -->
   

    <!-- ========== Services - Frame Icons ========== -->

    <section class="container section ft-centered"  id="about"  ng-controller="inicio_controller" ng-init="init();" >
      <?php if ($SECCIONES["PRINCIPAL"]["section-title"][0] != ""): ?>
      <header class="sec-heading">
        <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-title"][0];?> </h2>
        <span class="subheading subtitle-light"> <?php echo $SECCIONES["PRINCIPAL"]["section-descp"][0];?></span>
      </header>
         <?php endif; ?>
      <div class="row cards">

        <!-- Item 1-->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-vr wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-1"][0] != ""): ?>
          <span class="et-vr">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-1-b"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-1"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-1"][0];?> </p>
            <?php endif; ?>
        </article>

        <!-- Item 2 -->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-ar wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-2"][0] != ""): ?>
          <span class="et-ar">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-2"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-2"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-2"][0];?> </p>
            <?php endif; ?>
        </article>

        <!-- Item 3 -->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-rh wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-3"][0] != ""): ?>
          <span class="et-rh">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-3"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-3"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-3"][0];?> </p>
            <?php endif; ?>
        </article>

        <!-- Item 4 -->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-vid wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-4"][0] != ""): ?>
          <span class="et-vid">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-4"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-4"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-4"][0];?> </p>
            <?php endif; ?>
        </article>
        
        <!-- Item 5 -->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-r360 wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-5"][0] != ""): ?>
          <span class="et-r360">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-5"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-5"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-5"][0];?> </p>
            <?php endif; ?>
        </article>
       
        <!-- Item 6 -->
        <article class="col-md-4 col-sm-6 mb-50 ft-item ft-dark-spin-fv wow zoomIn" data-wow-duration=".6s">
          <?php if ($SECCIONES["PRINCIPAL"]["products-text-6"][0] != ""): ?>
          <span class="et-fv">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-icon-6"][0]; ?>" alt="image">
          </span>
          <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["products-text-6"][0];?>  </h5>
          <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["products-descp-6"][0];?> </p>
            <?php endif; ?>
        </article>

      </div><!-- / .row -->
    </section><!-- / .ft-frames -->


    <!-- ========== Number Counters - Parallax ========== -->

   <section class="number-counters" >
      <div class="container" v>
       
        <div id="counters" class="row count-wrapper">
           <!-- Item 1 -->
          <?php if ($SECCIONES["PRINCIPAL"]["section-conters-title-i"][0] != ""): ?>
          <div class="col-md-3 mb-sm-100 count-item wow fadeIn" data-wow-duration="1s">
            <span id="count-2" class="count-nbr subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-title-i"][0];?></span>
            <span class="count-text subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["section-conters-desc-i"][0];?></span>
          </div>
          <?php endif; ?>  

          <!-- Item 2 -->
           <?php if ($SECCIONES["PRINCIPAL"]["section-conters-title-ii"][0] != ""): ?>
          <div class="col-md-3 mb-sm-100 count-item wow fadeIn" data-wow-duration="1s">
            <span id="count-2" class="count-nbr subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-title-ii"][0];?></span>
            <span class="count-text subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["section-conters-desc-ii"][0];?></span>
          </div>
          <?php endif; ?> 
         
          <!-- Item 3 -->
          <?php if ($SECCIONES["PRINCIPAL"]["section-conters-title-iii"][0] != ""): ?>
          <div class="col-md-3 mb-sm-100 count-item wow fadeIn" data-wow-duration="1s"> 
            <span id="count-3" class="count-nbr subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-title-iii"][0];?></span>
            <span class="count-text subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-desc-iii"][0];?></span>
          </div>
          <?php endif; ?>
         
        
          <!-- Item 4 -->
          <?php if ($SECCIONES["PRINCIPAL"]["section-conters-title-iv"][0] != ""): ?>
          <div class="col-md-3 mb-sm-100 count-item wow fadeIn" data-wow-duration="1s" data-wow-delay=".3s"> 
            <span id="count-4" class="count-nbr subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-title-iv"][0];?></span>
            <span class="count-text subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-conters-desc-iv"][0];?></span>
          </div>
          <?php endif; ?>
         
          
        </div><!-- / .row -->
      </div><!-- / .container -->
    </section><!-- / .number-counters -->


    <!-- ========== Slider - Servicios ========== -->
    <section class="servicios-slide container" id="services">

      <!-- REALIDAD AUMENTADA -->
     <section class="container section ft-x" >
       
        <div class="row" ng-controller="inicio_controller" ng-init="init();">
          <header class="sec-heading">
             <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
          <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title"][0];?></h2>
          <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp"][0];?></span>
         <?php endif; ?>
          </header>
        </div>
          <!-- Feature 1 -->
          <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
            <!-- white space -->
            <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-i"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-i"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-i"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
            <div class="col-md-12 no-gap ws-s  ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
              <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
                <div class="ft-content">
                  <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-i"][1];?> </h5>
                  <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-i"][1];?></p>
                </div>
                <div class="ft-icon">
                  <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-i"][1]; ?>" width="75px"  height="75px" alt="image"></i>
                </div>
                <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->

           
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-1"][0]; ?>">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-i"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-i"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-i"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-i"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-i"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-i"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-i"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>
<!-- --------------------------------------------------------------------------------------------------------------------------------------------- -->
            <!-- RENDERIZADO -->

            <section class="container section ft-x" >
       
        <div class="row" ng-controller="inicio_controller" ng-init="init();">
          <header class="sec-heading">
             <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
          <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0];?></h2>
          <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp-ii"][0];?></span>
         <?php endif; ?>
          </header>
        </div>
          <!-- Feature 1 -->
          <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
            <!-- white space -->
            <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-ii"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-ii"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-ii"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
             <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-ii"][1];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-ii"][1];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-ii"][1]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->

           
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-2"][0]; ?>">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-ii"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-ii"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-ii"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-ii"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-ii"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-ii"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-ii"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-ii"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>

            <!-- --------------------------------------------------------------------------------------------------------------------------------------------- -->
            <!-- CAMARA 360 -->
<section class="container section ft-x" >
       
        <div class="row" ng-controller="inicio_controller" ng-init="init();">
          <header class="sec-heading">
             <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
          <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0];?></h2>
          <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp-iii"][0];?></span>
         <?php endif; ?>
          </header>
        </div>
          <!-- Feature 1 -->
          <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
            <!-- white space -->
            <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iii"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iii"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iii"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
             <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iii"][1];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iii"][1];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iii"][1]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->

           
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
              <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-3"][0]; ?>">
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iii"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iii"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iii"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iii"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iii"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iii"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iii"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iii"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>

            <!-- --------------------------------------------------------------------------------------------------------------------------------------------- -->
            
            <!-- DRON-->
<section class="container section ft-x" >
       
        <div class="row" ng-controller="inicio_controller" ng-init="init();">
          <header class="sec-heading">
             <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
          <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0];?></h2>
          <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp-iv"][0];?></span>
         <?php endif; ?>
          </header>
        </div>
          <!-- Feature 1 -->
          <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
            <!-- white space -->
            <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iv"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iv"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iv"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
             <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iv"][1];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iv"][1];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iv"][1]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->

           
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
              <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-4"][0]; ?>">
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iv"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iv"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iv"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iv"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-iv"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-iv"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-iv"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-iv"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>

            <!-- --------------------------------------------------------------------------------------------------------------------------------------------- -->

 <!-- RENDER HIPEREALISTA-->
      <section class="container section ft-x" >
             
              <div class="row" ng-controller="inicio_controller" ng-init="init();">
                <header class="sec-heading">
                   <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
                <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title-v"][0];?></h2>
                <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp-v"][0];?></span>
               <?php endif; ?>
                </header>
              </div>
                <!-- Feature 1 -->
                <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
                  <!-- white space -->
                  <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-v"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-v"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-v"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
             <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-v"][1];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-v"][1];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-v"][1]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
              <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-5"][0]; ?>">
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-v"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-v"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-v"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-v"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-v"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-v"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-v"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-v"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>


            <!-- --------------------------------------------------------------------------------------------------------------------------------------------- -->

 <!-- VIDEO FOTOGRAFIA-->

      <section class="container section ft-x" >
             
              <div class="row" ng-controller="inicio_controller" ng-init="init();">
                <header class="sec-heading">
                   <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
                <h2 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["section-slider-title-6"][0];?></h2>
                <span class="subheading"><?php echo $SECCIONES["PRINCIPAL"]["section-slider-descp-6"][0];?></span>
               <?php endif; ?>
                </header>
              </div>
                <!-- Feature 1 -->
                <div class="col-lg-4 wow fadeInLeft" data-wow-duration=".8s">
                  <!-- white space -->
                  <div class="ws-s"></div>

            <!-- ITEM 1 -->
            <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-6"][0];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-6"][0];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-6"][0]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
              
              <!-- / .ft-item -->
              <div class="ws-s"></div>

              <!--ITEM 2-->
             <div class="col-md-12 no-gap ws-s ft-material right-align" ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
                  <div class="ft-content">
                    <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-6"][1];?> </h5>
                    <p class="subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["slider-descp-6"][1];?></p>
                  </div>
                <div class="ft-icon">
                    <i><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-6"][1]; ?>" alt="image" width="75px"  height="75px"></i>
                </div>
              <?php endif; ?>
            </div>
            <!-- / .ft-item -->

          </div><!-- / .col-lg-4 -->

           
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
          <!-- Center Image -->
          <div class="col-lg-4" ng-controller="inicio_controller" ng-init="init();">
            <div class="ws-s"></div>
            <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
              <a class="services-popup-youtube" href="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-video-6"][0]; ?>">
            <!-- <a class="services-popup-youtube" href="http://www.youtube.com/watch?v=0O2aH4XLbto"> -->
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-6"][4]; ?>" alt="image" width="350px"  height="350px">
            </a>
             <?php endif; ?>
          </div>
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

          <!-- Features Right -->
          <div class="col-lg-4 wow fadeInRight" data-wow-duration=".8s" >

            <!-- white space -->
            <div class="ws-s"></div>

            <!-- Item 3 -->
             <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-6"][2]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-6"][2];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-6"][2];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            <!-- Item 4 -->
            <div class="col-md-4 no-gap ws-s ft-material left-align"  ng-controller="inicio_controller" ng-init="init();">
               <?php if ($SECCIONES["PRINCIPAL"]["section-slider-title-6"][0] != ""): ?>
                  <div class="ft-icon" >
                  <span ><img width="75px"  height="75px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["slider-imagen-6"][3]; ?>" alt="image"></span>
                  </div>
                  </div>
                  <div class="col-md-8 no-gap ws-s ft-material left-align">
                  <div class="ft-content">
                      <h5 class="title"> <?php echo $SECCIONES["PRINCIPAL"]["slider-title-6"][3];?></h5>
                      <p class="subtitle-regular"> <?php echo $SECCIONES["PRINCIPAL"]["slider-descp-6"][3];?></p>
                      <?php endif; ?>
                   </div>
                   </div>
                   <!-- / .ft-item -->

            </div><!-- / .col-lg-4 -->
            </div><!-- / .row -->
            </section>
      

    </section>


  <!-- ========== Columns - Portafolio ========== -->

    <section class="container-fluid portfolio-layout portfolio-columns-fw" id="portfolio" class="row" ng-controller="inicio_controller" ng-init="init();" >
      <div >
        <header class="sec-heading">
           <?php if ($SECCIONES["PRINCIPAL"]["section-proyect-title"][0] != ""): ?>
          <h2 class="title"><?php echo $SECCIONES["PRINCIPAL"]["section-proyect-title"][0];?></h2>
          <span class="subheading subtitle-regular"><?php echo $SECCIONES["PRINCIPAL"]["section-proyect-descp"][0];?></span>
           <?php endif; ?>
        </header>
      </div><!-- / .row -->

      <!-- Filters -->
      <div class="row">
        <ul id="pfolio-filters" class="portfolio-filters" ng-controller="inicio_controller" ng-init="init();">
           <?php if ($SECCIONES["PRINCIPAL"]["section-filter"][0] != ""): ?>
          <li class="active"><a href="#" data-filter="*"><?php echo $SECCIONES["PRINCIPAL"]["section-filter"][0];?></a></li>
          <li><a href="#" class="subtitle-regular" data-filter=".virtualReality"> <?php echo $SECCIONES["PRINCIPAL"]["section-filter"][1];?> </a></li>
          <li><a href="#" class="subtitle-regular" data-filter=".tours360"> <?php echo $SECCIONES["PRINCIPAL"]["section-filter"][2];?></a></li>
          <li><a href="#" class="subtitle-regular" data-filter=".videotracking"><?php echo $SECCIONES["PRINCIPAL"]["section-filter"][3];?></a></li>
          <li><a href="#" class="subtitle-regular" data-filter=".augmentedReality"><?php echo $SECCIONES["PRINCIPAL"]["section-filter"][4];?></a></li>
           <?php endif; ?>
        </ul>
      </div>

      <div class="row">
        <div id="pfolio" ng-controller="inicio_controller" ng-init="init();">

          <!-- Item 1 -->
          <article class="col-md-4 portfolio-item virtualReality augmentedReality" ng-controller="inicio_controller" ng-init="init();">
            <div class="p-wrapper hover-default">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][0]; ?>" alt="image" width="75px"  height="75px">
            <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][0];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][0];?></h6>
                </div>
                 <?php endif; ?>
              </div>
              <div id="vr-sahai-popup" class="white-popup mfp-hide">
                <?php if ($SECCIONES["PRINCIPAL"]["proyect-p"][0] != ""): ?>
                <div class="row d-flex">
                  <div class="col-md-8">
                    <?php echo $SECCIONES["PRINCIPAL"]["proyect-p"][3];?> 
                    <div class="descVideoProyectos">
                      <span class="mr-30"><?php echo $SECCIONES["PRINCIPAL"]["proyect-p"][0];?></span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-50">
                      <?php echo $SECCIONES["PRINCIPAL"]["proyect-p"][2];?> <br>
                    </div>
                  </div>
                </div>
                <!-- / .row -->
                <?php endif; ?>
              </div>
              <a data-mfp-src="#vr-sahai-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 2 -->
          <article class="col-md-4 portfolio-item tours360" ng-controller="inicio_controller" ng-init="init();">
            <div class="p-wrapper hover-default">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][1]; ?>" alt="image" width="75px"  height="75px">
             <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][1];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][1];?></h6>
                </div>
                 <?php endif; ?>
              </div>
              <div id="r360-adamant-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                    <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-2"][3];?> 
                    <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-2"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-2"][1];?> <br>
                      </span>

                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-2"][2];?> <br>
                    </div>
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#r360-adamant-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 3 -->
          <article class="col-md-4 portfolio-item virtualReality" ng-controller="inicio_controller" ng-init="init();">
            <div class="p-wrapper hover-default">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][2]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/SantaMaria_Edit.png" alt="SantaMaria" ng-controller="inicio_controller" ng-init="init();"> -->
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][2];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][2];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="vr-santam-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-3"][3];?> 
                    <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-3"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-3"][1];?> <br>
                      </span>

                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-3"][2];?> <br>
                    </div>

                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#vr-santam-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 4 -->
          <article class="col-md-4 portfolio-item virtualReality" ng-controller="inicio_controller" ng-init="init();">
            <div class="p-wrapper hover-default">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][3]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/TerraParkCentenario_Edit.png" alt="Terra Park"> -->
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][3];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][3];?></h6>
                  </div>
                 <?php endif; ?>
              </div>

              <div id="vr-terrapc-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-4"][3];?> 
                    <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-4"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-4"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-4"][2];?> <br>
                    </div>
                   
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#vr-terrapc-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 5 -->
          <article class="col-md-4 portfolio-item tours360">
            <div class="p-wrapper hover-default">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][4]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/ParqueTecnologico_Edit.png" alt="Tecnológico de Monterrey"> -->
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][4];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][4];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="r360-parquet-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-5"][3];?> 
                   <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-5"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-5"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-5"][2];?> <br>
                    </div>
                    
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#r360-parquet-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 6 -->
          <article class="col-md-4 portfolio-item virtualReality">
            <div class="p-wrapper hover-default">
             <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][5]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/ParqueTecnologico_Edit.png" alt="Tecnológico de Monterrey"> -->
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][5];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][5];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="vr-capitals-popup" class="container white-popup mfp-hide">
               <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-6"][3];?> 
                   <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-6"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-6"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-6"][2];?> <br>
                    </div>
                    
                  </div>
                </div>
              </div>
              <a data-mfp-src="#vr-capitals-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 7 -->
          <article class="col-md-4 portfolio-item virtualReality augmentedReality">
            <div class="p-wrapper hover-default">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][6]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/ParqueTecnologico_Edit.png" alt="Tecnológico de Monterrey"> -->
              <div class="p-hover">
               <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][6];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][6];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="rav-serra24-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-7"][3];?> 
                   <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-7"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-7"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-7"][2];?> <br>
                    </div>
                    
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#rav-serra24-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 8 -->
          <article class="col-md-4 portfolio-item videotracking">
            <div class="p-wrapper hover-default">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][7]; ?>" alt="image" width="75px"  height="75px">
              <!-- <img src="assets/images/xdivision/proyectos/ParqueTecnologico_Edit.png" alt="Tecnológico de Monterrey"> -->
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][7];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][7];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="vid-atta-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-8"][3];?> 
                   <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-8"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-8"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-8"][2];?> <br>
                    </div>
                    
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#vid-atta-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

          <!-- Item 9 -->
          <article class="col-md-4 portfolio-item videotracking">
            <div class="p-wrapper hover-default">
             <!-- <img src="assets/images/xdivision/proyectos/Videotracking_Edit.png" alt="Video Tracking"> -->
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["proyect-image"][8]; ?>" alt="image" width="75px"  height="75px">
              <div class="p-hover">
                <?php if ($SECCIONES["PRINCIPAL"]["filter-proyect-title"][0] != ""): ?>
                <div class="p-content">
                  <h4> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-title"][8];?></h4>
                  <h6 class="subheading"> <?php echo $SECCIONES["PRINCIPAL"]["filter-proyect-descp"][8];?></h6>
                  </div>
                 <?php endif; ?>
              </div>
              <div id="vid-demo-popup" class="container white-popup mfp-hide">
                <div class="row d-flex">
                  <div class="col-md-8">
                     <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-9"][3];?> 
                   <div class="descVideoProyectos">
                      <span class="mr-30">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-9"][0];?> <br>
                      </span>
                      <span>
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-9"][1];?> <br>
                      </span>
                    </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-50">
                        <?php echo $SECCIONES["PRINCIPAL"]["proyect-p-9"][2];?> <br>
                    </div>
                   
                  </div>
                </div><!-- / .row -->
              </div>
              <a data-mfp-src="#vid-demo-popup" class="open-btn open-popup-link"><i class="fa fa-expand"></i></a>
            </div>
          </article><!-- / .portfolio-item -->

        </div><!-- / #pfolio -->
      </div><!-- / .row -->
    </section><!-- / .portfolio-columns-fw -->

    <!-- ========== CTA - Contact Link ========== -->

    <section class="cta-link cta-dark">
      <div class="bg-overlay">
        <div class="cta-wrapper">
          <h3 class="h-alt wow fadeIn subtitle-thin" data-wow-delay=".1s" data-wow-duration="1s">Hagamos algo Increíble</h3>
          <a href="#contact" class="btn btn-light btn-large wow fadeIn title" data-wow-delay=".3s"
            data-wow-duration="1s">Contactanos</a>
        </div>
      </div>
    </section><!-- / .dark-bg .cta-link contact-->


    <!-- ========== Customers ========== -->

    <section class="testimonials-parallax" id="customers" ng-controller="inicio_controller" ng-init="init();" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images-backgroud"][0]; ?>);">
      <div class="bg-overlay">
        <div class="container">
          <div class="row">
            <?php if ($SECCIONES["PRINCIPAL"]["client-images"][0] != ""): ?>
            <div class="col-12 col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/Tec_B.png" alt="Tecnologico de Monterrey" -->
               <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][0]; ?>" alt="image" class="img-customers"  width="175" height="75">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/TerraParkCentenario_B.png" alt="Team Member" -->
               <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][1]; ?>" alt="image" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/tierrayarmonia_B.png" alt="Team Member"
                class="img-customers"> -->
                 <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][2]; ?>" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/SantaMaria_B.png" alt="Team Member"
                class="img-customers"> -->
                 <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][3]; ?>" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/Terrafirme.png" alt="Team Member"
                class="img-customers"> -->
                 <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][4]; ?>" alt="image" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
             <!--  <img src="assets/images/xdivision/fotos/logosClientes/ReMax.png" alt="Team Member" class="img-customers"> -->
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][5]; ?>" alt="image" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/ATTA.png" alt="Team Member" class="img-customers"> -->
               <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][6]; ?>" alt="image" class="img-customers"
               width="175" height="100">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-3">
              <!-- <img src="assets/images/xdivision/fotos/logosClientes/OrangeInvestments.png" alt="Team Member" -->
               <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["client-images"][7]; ?>" alt="image" class="img-customers"
               width="175" height="100">
            </div>
             <?php endif; ?>
          </div>
        </div>
      </div><!-- / .bg-overlay -->
    </section><!-- / .testimonials-parallax customers -->



    <!-- ========== CTA - Newsletter Signup ========== -->

    <section class="cta-newsletter cta-dark">
      <div class="bg-overlay">
        <div class="cta-wrapper">
        </div><!-- / .cta-wrapper -->
      </div><!-- / .bg-overlay -->
    </section><!-- / .cta-newsletter -->



    <!-- ========== Footer Contact ========== -->

    <footer id="contact" class="footer-contact">
      <div class="container-fluid">
        <div class="row">

          <!-- Map and address -->
          <div class="col-lg-6 no-gap contact-info">

            <!-- Show Info Button -->
            <a href="#" class="show-info-link"><i class="fa fa-info"></i>Ver</a>

            <div id="map-canvas" class="footer-map">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3734.461406511089!2d-100.41059610272681!3d20.610041394251432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x7722ac2274d3aec0!2sParque%20Tecnol%C3%B3gico!5e0!3m2!1ses!2smx!4v1615250723650!5m2!1ses!2smx" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <address class="contact-info-wrapper">
              <ul>
                <!-- Address -->
                <li class="contact-group">
                  <span class="adr-heading">Dirección</span>
                  <span class="adr-info">Prol. Tecnológico Nte. 801, Qro. Mex. Parque Tecnológico, Piso 5.</span>
                </li>
                <!-- Email -->
                <li class="contact-group">
                  <span class="adr-heading">Teléfono</span>
                  <span class="adr-info">(442) 456 5188</span>
                </li>
              </ul>
              <ul>
                <!-- Phone -->
                <li class="contact-group">
                  <span class="adr-heading">Email</span>
                  <span class="adr-info">info@xdivision.mx</span>
                </li>
                <!-- Mobile -->
                <li class="contact-group" style="position: relative; top: 35px;">
                  <span class="adr-heading">Whatsapp</span>
                  <span class="adr-info"><a  href="https://wa.me/524424565188" target="_blank" style="color: #949491;"> (442) 456 5188 </a> </span>
                </li>
              </ul>

              <a href="#" class="show-map"><span class="linea-basic-geolocalize-05"></span>
                Mostar en el Mapa
              </a>
            </address>

          </div><!-- / .col-lg-6 -->


          <!-- Contact Form -->
          <div id="vue-content" class="col-lg-6 no-gap section contact-form" style="padding-top: 96px;">
            <header class="sec-heading">
              <h2>Contacto</h2>
              <span class="subheading">Escríbenos y nuestro equipo te contactará a la brevedad</span>
            </header>

            <div>

              <!-- Name -->
              <div class="form-group">
                <input type="text" name="name" id="txtNombre" class="form-control validate-locally"
                  placeholder="Ingresa tu nombre">
                <label for="name-contact-1">Nombre</label>
                <span class="pull-right alert-error"></span>
              </div>

              <!-- Email -->
              <div class="form-group">
                <input type="email" name="email" id="txtEmail" class="form-control validate-locally"
                  placeholder="Ingresa tu correo electrónico">
                <label for="email-contact-1">Email</label>
                <span class="pull-right alert-error"></span>
              </div>

              <!-- Message -->
              <div class="form-group">
                <textarea class="form-control" name="message" id="txtMensaje" rows="5"
                  placeholder="¿En qué consiste tu proyecto? Cuéntanos que tipo de servicio buscas, objetivos y alcances."></textarea>
                <label for="message-contact-1">Mensaje</label>
              </div>
              <input v-on:click="enviar_mensaje()" type="button" class="btn pull-right" value="Enviar">

              <!-- Ajax Message -->
              <div class="ajax-message col-md-12 no-gap"></div>

            </div>
          </div><!-- / .col-lg-6 -->

        </div><!-- / .row -->
      </div><!-- / .container-fluid -->


      <!-- Social Links -->
      <div class="dark-bg">
        <div class="container footer-social-links">
          <div class="row">

            <ul>
              <li><a href="https://www.facebook.com/xdivision.mx" target="_blank">Facebook</a></li>
              <li><a href="https://instagram.com/xdivision.mx?igshid=1q7pje4omt2eg" target="_blank">Instagram</a></li>
              <li><a href="https://www.youtube.com/channel/UCcaPAMS-hqrn0CaHbcJ7Ggg" target="_blank">Youtube</a></li>
            </ul>

          </div>
        </div><!-- / .container -->
      </div><!-- / .dark-bg -->


      <!-- Copyright -->
      <div class="copyright">
        <div class="container">
          <div class="row">

            <div class="col-md-6">
              <small>&copy; 2021 Xdivision </small>
            </div>

            <div class="col-md-6">
              <small><a href="#page-top" class="pull-right to-the-top">Subir<i class="fa fa-angle-up"></i></a></small>
            </div>

          </div><!-- / .row -->
        </div><!-- / .container -->
      </div><!-- / .copyright -->
    </footer><!-- / .footer-contact -->

    <div class="whatsapp-fixed">
      <a class="whatsapp-fixed-a" href="https://wa.me/524424565188" target="_blank"><i class="fa fa-whatsapp"></i> </a>
    </div>

    <!-- ========== Scripts ========== -->

    <script src="assets/js/vendor/jquery-2.1.4.min.js"></script>
    <script src="assets/js/vendor/google-fonts.js"></script>
    <script src="assets/js/vendor/jquery.easing.js"></script>
    <script src="assets/js/vendor/jquery.waypoints.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>
    <script src="assets/js/vendor/bootstrap-hover-dropdown.min.js"></script>
    <script src="assets/js/vendor/smoothscroll.js"></script>
    <script src="assets/js/vendor/jquery.localScroll.min.js"></script>
    <script src="assets/js/vendor/jquery.scrollTo.min.js"></script>
    <script src="assets/js/vendor/jquery.stellar.min.js"></script>
    <script src="assets/js/vendor/jquery.parallax.js"></script>
    <script src="assets/js/vendor/slick.min.js"></script>
    <script src="assets/js/vendor/jquery.easypiechart.min.js"></script>
    <script src="assets/js/vendor/countup.min.js"></script>
    <script src="assets/js/vendor/isotope.min.js"></script>
    <script src="assets/js/vendor/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/vendor/wow.min.js"></script>
    <script src="assets/js/vendor/jquery.mb.YTPlayer.min.js"></script>
    <script src="assets/js/vendor/jquery.ajaxchimp.js"></script>

    <!-- Google Maps -->
    <!--<script src="assets/js/gmap.js"></script>-->
    <!-- <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDOcd7o0W0r846FC_GoHSK56xeAvP8fV4s"></script> -->

    <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
    <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
    <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 

    <script src="main.js"></script>

    <!-- Definity JS -->
    <script src="assets/js/main.js"></script>
  </body>

</html>