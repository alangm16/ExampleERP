<style>
.main-title{
    line-height: 1.4em;
    font-size: 40px !important;
}
.icons-3-columns{
    height: 2em;
}
.justified{
    text-align: justify !important;
}
.icons-imagenes{
    height: 1.6em !important;
}
.prince-font{
    font-size: 50px !important;
}
.play-button-hover {
    display: none;
}
.features-area.features-3 {
z-index: 2;
margin-top: 0px;
}
.features-area {
    position: block;
}
.features-area.features-3 .section-title {
text-align: center; 
max-width: none; 
margin-right: auto;
margin-bottom: 50px;
}
.aplicaciones-section{
    background-color: #1f2549;
}
.black-card{
    background-color: #3D478E !important;
    height: 340px;
    width: 135px;
    border-radius: 0 20px 20px 0 !important;
}
.black-card-right{
    background-color: #3D478E !important;
    height: 340px;
    width: 135px;
    border-radius: 20px 0 0 20px !important;
}
@media screen and (max-width: 1700px) {
    .apps-container{
        display: none;
    }
}
.icons-apps{
    height: 1.2em;
    vertical-align: top;
}
.not-icon{
    margin-bottom: 0 !important;
} 
.home-banner-area .banner-image {
    position: relative;
    -webkit-animation: none;
    animation: none;
}
</style>

<!-- Sección Video ---------------------------------------------------------------->
<div id="video-section" class="home-banner-area banner-bg banner-3 pb-90">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="banner-content mb-30">
                    <h1 class="title main-title montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-video"][0]; ?></h1>
                    <p class="text text-white nunito-font"><?php echo $SECCIONES["Landing"]["texto-video"][0]; ?></p>
                    <a href="<?php echo json_decode($SECCIONES["Landing"]["boton-video"][0], true)["link"]; ?>" class="btn primary-btn primary-btn-3 nunito-font"><?php echo json_decode($SECCIONES["Landing"]["boton-video"][0], true)["texto"]; ?></a>
                </div>
            </div>  
            <div class="col-lg-6">
                <div class="banner-image image-right mb-30">
                    <div style="height: <?php echo $SECCIONES["Landing"]["video-player-height"][0]; ?>; width: 100%;">
                        <iframe class="lazy-container"style="height: 100%; width: 100%;" sandbox allow-scripts src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["video-reproductor"][0]; ?>">
                        </iframe>
                    </div>
                    <!-- <div class="lazy-container aspect-ratio">
                    </div>  -->  
                    <a class="youtube-popup video-btn" id="button-hover">
                        <i class="fas fa-play"></i>
                    <div class="embed-responsive embed-responsive-16by9">
                    </div>  
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Sección Video ---------------------------------------------------------------->

<!-- Sección 3 Cards -------------------------------------------------------------->
<section id="features" class="features-area features-2 pt-120 pb-90">
    <div class="container">
        <div class="section-title">
            <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico"][0]; ?></span>
            <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande"][0]; ?></h2>
            <p class="nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-general"][0]; ?></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6">
                <div class="item-single bg-blue mb-30">
                    <div class="icon blue">
                        <img class="icons-3-columns" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-card-uno"][0]; ?>" alt="">
                    </div>
                    <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["titulo-card-uno"][0]; ?></h3>
                    <p class="nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-card-uno"][0]; ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="item-single bg-red mb-30">
                    <div class="icon yellow">
                        <img class="icons-3-columns" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-card-dos"][0]; ?>" alt="">
                    </div>
                    <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["titulo-card-dos"][0]; ?></h3>
                    <p class="nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-card-dos"][0]; ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="item-single bg-green mb-30">
                    <div class="icon red">
                        <img class="icons-3-columns" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-card-tres"][0]; ?>" alt="">
                    </div>
                    <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["titulo-card-tres"][0]; ?></h3>
                    <p class="nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-card-tres"][0]; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Sección 3 Cards -------------------------------------------------------------->

<!-- Seccion Imagenes ------------------------------------------------------------->
<section id="overview" class="overview-area overview-2 mt-0 pb-90">
    <div class="container-fluid p-lg-0">
        <div class="row align-items-center gx-xl-5">
            <div class="col-lg-5 col-xxl-4">
                <div class="content mb-30">
                    <div class="section-title">
                        <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico-uno"][0]; ?></span>
                        <h2 style="font-size: 38px" class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande-uno"][0]; ?></h2>
                        <p class="text-white justified nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-uno"][0]; ?>
                        </p>
                        <a href="<?php echo json_decode($SECCIONES["Landing"]["boton-uno"][0], true)["link"]; ?>"  class="btn primary-btn primary-btn-3 nunito-font"><?php echo json_decode($SECCIONES["Landing"]["boton-uno"][0], true)["texto"]; ?></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-first">
                <div class="image mb-30">
                    <div class="aspect-ratio aspect-ratio-16-11">
                        <img class="" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["imagen-lateral-uno"][0]; ?>" data-src="assets/images/overview.png" alt="Overview Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Seccion Imagenes ------------------------------------------------------------->

<!-- Seccion Imagenes 2 ----------------------------------------------------------->
<section id="choose" class="choose-area choose-3 pb-90">
    <div class="container">
        <div class="row align-items-center gx-xl-5">
            <div class="col-lg-5">
                <div class="section-title">
                    <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico-dos"][0]; ?></span>
                    <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande-dos"][0]; ?></h2>
                    <p class="nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-dos"][0]; ?></p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-12 col-sm-6">
                        <div class="item-single mb-30">
                            <div class="icon blue bg-blue">
                               <img class="icons-imagenes" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-uno"][0]; ?>" alt="">
                            </div>
                            <div class="content">
                                <h3 class="text-white nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-uno"][0]; ?></h3>
                                <p class="nunito-font"><?php echo $SECCIONES["Landing"]["texto-uno"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-6">
                        <div class="item-single mb-30">
                            <div class="icon green bg-green">
                                <img class="icons-imagenes" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-dos"][0]; ?>" alt="">
                            </div>
                            <div class="content">
                                <h3 class="text-white nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-dos"][0]; ?></h3>
                                <p class="nunito-font"><?php echo $SECCIONES["Landing"]["texto-dos"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-sm-6">
                        <div class="item-single mb-30">
                            <div class="icon red bg-red">
                                <img class="icons-imagenes" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-tres"][0]; ?>" alt="">
                            </div>
                            <div class="content">
                                <h3 class="text-white nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-tres"][0]; ?></h3>
                                <p class="nunito-font"><?php echo $SECCIONES["Landing"]["texto-tres"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="image image-right mb-30">
                    <div class="aspect-ratio aspect-ratio-4-3">
                        <img class="" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["imagen-lateral-dos"][0]; ?>" data-src="assets/images/choose.png" alt="Choose Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Seccion Imagenes 2 ----------------------------------------------------------->

<!-- Seccion Aplicaciones --------------------------------------------------------->
<section id="apps" class="features-area features-3 pb-40 aplicaciones-section">
        <div>
            <div class="section-title">
                <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico-aplicaciones"][0]; ?></span>
                <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande-aplicaciones"][0]; ?></h2>
            </div>
            <div class="row">
                <div class="col-1">
                    <div class="col-lg-6 col-sm-6 apps-container">
                        <div class="item-single black-card">
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 apps-container">
                        <div class="item-single mt-30 mb-sm-30 black-card">
                        </div>
                    </div>
                </div>
                <div class="row align-items-center col-10">
                    <div class="col-lg-4 order-lg-first">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-blue mt-30 mb-sm-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-uno-apps"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-uno-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-uno-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-orange">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-dos-apps"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-dos-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-dos-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-purple mt-30 mb-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-tres-apps"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-tres-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-tres-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-red">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-cuatro"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-cuatro-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-cuatro-apps"][0]; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 order-lg-first">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-blue mt-30 mb-sm-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-cinco"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-cinco-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-cinco-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-orange">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-seis"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-seis-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-seis-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-purple mt-30 mb-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-siete"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-siete-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-siete-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-red">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-ocho"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-ocho-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-ocho-apps"][0]; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 order-lg-first">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-blue mt-30 mb-sm-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-nueve"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-nueve-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-nueve-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-orange">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-diez"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-diez-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-diez-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-purple mt-30 mb-30">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-once"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-once-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-once-apps"][0]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="item-single bg-red">
                                    <div class="icon not-icon"><img class="icons-apps" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["icono-doce"][0]; ?>" alt=""></div>
                                    <h3><?php echo $SECCIONES["Landing"]["titulo-doce-apps"][0]; ?></h3>
                                    <p><?php echo $SECCIONES["Landing"]["texto-doce-apps"][0]; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-1">
                    <div class="col-lg-6 col-sm-6 apps-container">
                        <div class="item-single mt-30 mb-sm-30 black-card-right"> 
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 apps-container">
                        <div class="item-single mt-30 mb-sm-30 black-card-right">       
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Seccion Aplicaciones --------------------------------------------------------->

<!-- Seccion Historias de Exito --------------------------------------------------->
<section id="feedback" class="feedback-area pt-120" style="background-color: #1f2549 !important;">
        <div class="container">
            <div class="section-title">
                <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico-testimoniales"][0]; ?></span>
                <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande-testimoniales"][0]; ?></h2>
            </div>
            <div class="feedback-slider owl-carousel">
                <div class="slider-item">
                    <div class="slider-item-inner">
                        <span class="quote"><i class="fas fa-quote-right"></i></span>
                        <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-testimonio-uno"][0]; ?></h3>
                        <p class="text nunito-font">
                            <?php echo $SECCIONES["Landing"]["texto-testimonio-uno"][0]; ?>
                        </p>
                        <div class="client">
                            <div class="image">
                                <div class="lazy-container aspect-ratio aspect-ratio-1-1">
                                    <img class="lazyload lazy-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["foto-testimonio-uno"][0]; ?>" alt="Person Image">
                                </div>
                            </div>
                            <div class="content">
                                <h5 class="name nunito-font"><?php echo $SECCIONES["Landing"]["nombre-testimonio-uno"][0]; ?></h5>
                                <span class="designation nunito-font"><?php echo $SECCIONES["Landing"]["puesto-testimonio-uno"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div> <!-- Slider Item-->
                <div class="slider-item">
                    <div class="slider-item-inner">
                        <span class="quote"><i class="fas fa-quote-right"></i></span>
                        <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-testimonio-dos"][0]; ?></h3>
                        <p class="text nunito-font">
                            <?php echo $SECCIONES["Landing"]["texto-testimonio-dos"][0]; ?>
                        </p>
                        <div class="client">
                            <div class="image">
                                <div class="lazy-container aspect-ratio aspect-ratio-1-1">
                                    <img class="lazyload lazy-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["foto-testimonio-dos"][0]; ?>" alt="Person Image">
                                </div>
                            </div>
                            <div class="content">
                                <h5 class="name nunito-font"><?php echo $SECCIONES["Landing"]["nombre-testimonio-dos"][0]; ?></h5>
                                <span class="designation nunito-font"><?php echo $SECCIONES["Landing"]["puesto-testimonio-dos"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div> <!-- Slider Item-->
                <div class="slider-item">
                    <div class="slider-item-inner">
                        <span class="quote"><i class="fas fa-quote-right"></i></span>
                        <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-testimonio-tres"][0]; ?></h3>
                        <p class="text nunito-font">
                            <?php echo $SECCIONES["Landing"]["texto-testimonio-tres"][0]; ?>
                        </p>
                        <div class="client">
                            <div class="image">
                                <div class="lazy-container aspect-ratio aspect-ratio-1-1">
                                    <img class="lazyload lazy-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["foto-testimonio-tres"][0]; ?>" alt="Person Image">
                                </div>
                            </div>
                            <div class="content">
                                <h5 class="name nunito-font"><?php echo $SECCIONES["Landing"]["nombre-testimonio-tres"][0]; ?></h5>
                                <span class="designation nunito-font"><?php echo $SECCIONES["Landing"]["puesto-testimonio-tres"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div> <!-- Slider Item-->
                <div class="slider-item">
                    <div class="slider-item-inner">
                        <span class="quote"><i class="fas fa-quote-right"></i></span>
                        <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-testimonio-cuatro"][0]; ?></h3>
                        <p class="text nunito-font">
                            <?php echo $SECCIONES["Landing"]["texto-testimonio-cuatro"][0]; ?>
                        </p>
                        <div class="client">
                            <div class="image">
                                <div class="lazy-container aspect-ratio aspect-ratio-1-1">
                                    <img class="lazyload lazy-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["foto-testimonio-cuatro"][0]; ?>" alt="Person Image">
                                </div>
                            </div>
                            <div class="content">
                                <h5 class="name nunito-font"><?php echo $SECCIONES["Landing"]["nombre-testimonio-cuatro"][0]; ?></h5>
                                <span class="designation nunito-font"><?php echo $SECCIONES["Landing"]["puesto-testimonio-cuatro"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="slider-item">
                    <div class="slider-item-inner">
                        <span class="quote"><i class="fas fa-quote-right"></i></span>
                        <h3 class="nunito-font"><?php echo $SECCIONES["Landing"]["subtitulo-testimonio-cinco"][0]; ?></h3>
                        <p class="text nunito-font">
                            <?php echo $SECCIONES["Landing"]["texto-testimonio-cinco"][0]; ?>
                        </p>
                        <div class="client">
                            <div class="image">
                                <div class="lazy-container aspect-ratio aspect-ratio-1-1">
                                    <img class="lazyload lazy-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["foto-testimonio-cinco"][0]; ?>" alt="Person Image">
                                </div>
                            </div>
                            <div class="content">
                                <h5 class="name nunito-font"><?php echo $SECCIONES["Landing"]["nombre-testimonio-cinco"][0]; ?></h5>
                                <span class="designation nunito-font"><?php echo $SECCIONES["Landing"]["puesto-testimonio-cinco"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Seccion Historias de Exito --------------------------------------------------->

<!-- Seccion Precios -------------------------------------------------------------->
<section id="pricing" class="pricing-area pricing-3 pt-120">
    <div class="container">
        <div class="section-title">
            <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-uno"][0]; ?></h2>
            <p class="nunito-font"><?php echo $SECCIONES["Landing"]["texto-uno-precios"][0]; ?></p>
            <p class="nunito-font mt-0"><?php echo $SECCIONES["Landing"]["texto-dos-precios"][0]; ?></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-sm-6 col-lg-4">
                <div class="item-single mb-30">
                    <div class="content">
                        <h3 class="label nunito-font"><?php echo $SECCIONES["Landing"]["titulo-plan-uno"][0]; ?></h3>
                        <span class="nunito-font">
                            <span class="price prince-font"><?php echo $SECCIONES["Landing"]["precio-plan-uno"][0]; ?></span>
                            <span class="slash">/</span> 
                            al mes
                        </span>
                    </div>
                    <ul class="item-list list-unstyled p-0 nunito-font">
                        <?php echo $SECCIONES["Landing"]["beneficios-plan-uno"][0]; ?>
                    </ul>
                    <a href="<?php echo json_decode($SECCIONES["Landing"]["boton-plan-uno"][0], true)["link"]; ?>" class="btn primary-btn primary-btn-3 nunito-font"><?php echo json_decode($SECCIONES["Landing"]["boton-plan-uno"][0], true)["texto"]; ?></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="item-single mb-30">
                    <div class="content">
                        <h3 class="label"><?php echo $SECCIONES["Landing"]["titulo-plan-dos"][0]; ?></h3>
                        <span class="nunito-font">
                            <span class="price prince-font"><?php echo $SECCIONES["Landing"]["precio-plan-dos"][0]; ?></span>
                            <span class="slash">/</span> 
                            al mes
                        </span>
                    </div>
                    <ul class="item-list list-unstyled p-0 nunito-font">
                        <?php echo $SECCIONES["Landing"]["beneficios-plan-dos"][0]; ?>
                    </ul>
                    <a href="<?php echo json_decode($SECCIONES["Landing"]["boton-plan-dos"][0], true)["link"]; ?>" class="btn primary-btn primary-btn-3 nunito-font"><?php echo json_decode($SECCIONES["Landing"]["boton-plan-dos"][0], true)["texto"]; ?></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="item-single mb-30">
                    <div class="content">
                        <h3 class="label"><?php echo $SECCIONES["Landing"]["titulo-plan-tres"][0]; ?></h3>
                        <span class="nunito-font">
                            <span class="price prince-font"><?php echo $SECCIONES["Landing"]["precio-plan-tres"][0]; ?></span>
                            <span class="slash">/</span> 
                            al mes
                        </span>
                    </div>
                    <ul class="item-list list-unstyled p-0 nunito-font">
                        <?php echo $SECCIONES["Landing"]["beneficios-plan-tres"][0]; ?>
                    </ul>
                    <a href="<?php echo json_decode($SECCIONES["Landing"]["boton-plan-tres"][0], true)["link"]; ?>" class="btn primary-btn primary-btn-3 nunito-font"><?php echo json_decode($SECCIONES["Landing"]["boton-plan-dos"][0], true)["texto"]; ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Seccion Precios -------------------------------------------------------------->

<!-- Seccion Preguntas frecuentes ------------------------------------------------->
<section id="faq" class="faq-area faq-2 ptb-90">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-6">
                <div class="section-title">
                    <span class="tag text-white nunito-font"><?php echo $SECCIONES["Landing"]["titulo-chico-preguntas"][0]; ?></span>
                    <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-grande-preguntas"][0]; ?></h2>
                </div>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingOne">
                            <button class="accordion-button nunito-font" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <?php echo $SECCIONES["Landing"]["pregunta-uno"][0]; ?>
                            </button>
                        </h3>
                        <div id="collapseOne" class="accordion-collapse collapse show nunito-font" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p><?php echo $SECCIONES["Landing"]["respuesta-uno"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed nunito-font" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <?php echo $SECCIONES["Landing"]["pregunta-dos"][0]; ?>
                            </button>
                        </h3>
                        <div id="collapseTwo" class="accordion-collapse collapse nunito-font" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p><?php echo $SECCIONES["Landing"]["respuesta-dos"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed nunito-font" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <?php echo $SECCIONES["Landing"]["pregunta-tres"][0]; ?>
                            </button>
                        </h3>
                        <div id="collapseThree" class="accordion-collapse collapse nunito-font" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p><?php echo $SECCIONES["Landing"]["respuesta-tres"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed nunito-font" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <?php echo $SECCIONES["Landing"]["pregunta-cuatro"][0]; ?>
                            </button>
                        </h3>
                        <div id="collapseFour" class="accordion-collapse collapse nunito-font" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p><?php echo $SECCIONES["Landing"]["respuesta-cuatro"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="image mb-30">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Landing"]["imagen-preguntas"][0]; ?>" alt="Faq">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Seccion Preguntas frecuentes ------------------------------------------------->

<!-- Seccion Formulario de Contacto ----------------------------------------------->
<section class="contact-area contact-3 ptb-120" id="vue-content">
    <div class="container" id="contacto">
        <div class="section-title">
            <h2 class="title text-white montserrat-font"><?php echo $SECCIONES["Landing"]["titulo-contactanos"][0]; ?></h2>
            <p class="text-white nunito-font"><?php echo $SECCIONES["Landing"]["descripcion-contactanos"][0]; ?></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <form id="contactForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-30">
                                <input type="text" name="name" id="txtNombre" class="form-control nunito-font" required data-error="Nombre Completo*" placeholder="Nombre*" />
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-30">
                                <input class="form-control nunito-font" id="txtNumero" required data-error="Introduce tu teléfono" placeholder="Teléfono*" />
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-30">
                                <input type="email" name="email" id="txtEmail" class="form-control nunito-font" required data-error="Introduce tu correo" placeholder="Correo*" />
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-30">
                                <textarea name="message" id="txtMensaje" class="form-control nunito-font" cols="30" rows="8" required data-error="Introduce tu mensaje" placeholder="Mensaje*"></textarea>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-md-12 text-center">
                            <button v-on:click="enviar_mensaje()" class="btn secondary-btn nunito-font" title="Send message"><?php echo $SECCIONES["Landing"]["boton-contactanos"][0]; ?></button>
                            <!-- <div id="msgSubmit" class="h3 text-center hidden"></div>
						    <div class="clearfix"></div> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Seccion Formulario de Contacto ----------------------------------------------->

<script>
    $("#button-hover").one("mouseover", function() {
        $("#button-hover").addClass('play-button-hover');
    });
</script>