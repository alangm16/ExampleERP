
<!-- Start Main Slides Area -->
<div class="main-slides-area">
    <div class="home-slides owl-carousel owl-theme">
        <div class="main-slides-item" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cp-imagen1"][0]; ?>);">
            <div class="container">
                <div class="main-slides-content">
                    <h1><?php echo $SECCIONES["INICIO"]["i-cp-titulo1"][0]; ?></h1>
                    <p><?php echo $SECCIONES["INICIO"]["i-cp-texto1"][0]; ?></p>

                    <div class="slides-btn">
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton1"][0], true)["link"]; ?>" class="default-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton1"][0], true)["texto"]; ?> <i class="flaticon-pointer"></i></a>
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton1"][0], true)["link"]; ?>" class="optional-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton1"][0], true)["texto"]; ?> <i class="flaticon-repairing-service"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-slides-item item-two" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cp-imagen2"][0]; ?>);">
            <div class="container">
                <div class="main-slides-content">
                    <h1><?php echo $SECCIONES["INICIO"]["i-cp-titulo2"][0]; ?></h1>
                    <p><?php echo $SECCIONES["INICIO"]["i-cp-texto2"][0]; ?></p>

                    <div class="slides-btn">
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton2"][0], true)["link"]; ?>" class="default-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton2"][0], true)["texto"]; ?> <i class="flaticon-pointer"></i></a>
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton2"][0], true)["link"]; ?>" class="optional-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton2"][0], true)["texto"]; ?> <i class="flaticon-repairing-service"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-slides-item item-three" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cp-imagen3"][0]; ?>);">
            <div class="container">
                <div class="main-slides-content">
                    <h1><?php echo $SECCIONES["INICIO"]["i-cp-titulo3"][0]; ?></h1>
                    <p><?php echo $SECCIONES["INICIO"]["i-cp-texto3"][0]; ?></p>

                    <div class="slides-btn">
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton3"][0], true)["link"]; ?>" class="default-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-primerBoton3"][0], true)["texto"]; ?> <i class="flaticon-pointer"></i></a>
                        <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton3"][0], true)["link"]; ?>" class="optional-btn"><?php echo json_decode($SECCIONES["INICIO"]["i-cp-segundoBoton3"][0], true)["texto"]; ?> <i class="flaticon-repairing-service"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Main Slides Area -->

<!-- Start About Area -->
<section class="about-area bg-ffffff ptb-100">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-main-content">
                    <h3><?php echo $SECCIONES["INICIO"]["i-sa-titulo"][0]; ?></h3>

                    <div class="about-content-image">
                        <!-- <img src="assets/images/about/about-2.jpg" alt="image"> -->

                        <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-sa-subtitulo"][0]; ?></h4>

                        <a href="<?php echo $SECCIONES["INICIO"]["i-sa-linkVideo"][0]; ?>" class="video-btn popup-youtube">
                            <i class="flaticon-play"></i>
                        </a>
                    </div>
                    <p><?php echo $SECCIONES["INICIO"]["i-sa-parrafo1"][0]; ?></p>
                    <p><?php echo $SECCIONES["INICIO"]["i-sa-parrafo2"][0]; ?></p>

                    <div class="row">
                        <div class="col-lg-6 col-sm-6">
                            <div class="about-information">
                                <i class="flaticon-trophy"></i>
                                <h5><?php echo $SECCIONES["INICIO"]["i-sa-tituloFlotante1"][0]; ?></h5>
                                <span><?php echo $SECCIONES["INICIO"]["i-sa-textoFlotante1"][0]; ?></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-6">
                            <div class="about-information">
                                <i class="flaticon-customer"></i>
                                <h5><?php echo $SECCIONES["INICIO"]["i-sa-tituloFlotante2"][0]; ?></h5>
                                <span><?php echo $SECCIONES["INICIO"]["i-sa-textoFlotante2"][0]; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="about-btn">
                        <a href="<?=$ref_rel;?>about" class="default-btn">Conoce más <i class="flaticon-user"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-main-image">
                    <img src="assets/images/about/about-1.jpg" alt="image">

                    <div class="about-shape about-wrap">
                        <!-- <div class="shape-1">
                            <img src="assets/images/about/shape-1.png" alt="image">
                        </div> -->

                        <div class="shape-2">
                            <img src="assets/images/about/shape-2.png" alt="image">
                        </div>

                        <!-- <div class="shape-3">
                            <img src="assets/images/about/shape-3.png" alt="image">
                        </div> -->

                        <!-- <div class="shape-4">
                            <img src="assets/images/about/shape-4.png" alt="image">
                        </div> -->

                        <div class="shape-5">
                            <img src="assets/images/about/shape-5.png" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End About Area -->

<!-- Start Services Area -->
<div class="services-area ptb-100">
    <div class="container">
        <div class="section-title">
            <h2><?php echo $SECCIONES["INICIO"]["i-servicio-titulo"][0]; ?></h2>
            <p><?php echo $SECCIONES["INICIO"]["i-servicio-texto"][0]; ?></p>
        </div>

        <div class="tab services-list-tab">
            <ul class="tabs">
                <li>
                    <a href="#">
                        <i class="flaticon-imagination"></i>
                        <span><?php echo $SECCIONES["INICIO"]["i-servicio-textoTab1"][0]; ?></span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="flaticon-extrovert"></i>
                        <span><?php echo $SECCIONES["INICIO"]["i-servicio-textoTab2"][0]; ?></span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="flaticon-anger"></i>
                        <span><?php echo $SECCIONES["INICIO"]["i-servicio-textoTab3"][0]; ?></span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="flaticon-bipolar"></i>
                        <span><?php echo $SECCIONES["INICIO"]["i-servicio-textoTab4"][0]; ?></span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="flaticon-bipolar"></i>
                        <span><?php echo $SECCIONES["INICIO"]["i-servicio-textoTab5"][0]; ?></span>
                    </a>
                </li>
            </ul>

            <div class="tab_content">
                <div class="tabs_item">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="services-tab-image">
                                <img src="assets/images/services/services-1.jpg" alt="image">

                                <div class="services-tab-shape">
                                    <!-- <div class="shape-1">
                                        <img src="assets/images/services/shape-1.png" alt="image">
                                    </div> -->
    
                                    <div class="shape-2">
                                        <img src="assets/images/services/shape-2.png" alt="image">
                                    </div>
    
                                    <!-- <div class="shape-3">
                                        <img src="assets/images/services/shape-3.png" alt="image">
                                    </div> -->
    
                                    <!-- <div class="shape-4">
                                        <img src="assets/images/services/shape-4.png" alt="image">
                                    </div> -->

                                    <div class="circle-shape">
                                        <img src="assets/images/services/circle-shape.png" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="services-tab-content">
                                <div class="services-content-image">
                                    <!-- <img src="assets/images/services/flower.jpg" alt="image"> -->
    
                                    <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-servicio-tituloTab1"][0]; ?></h4>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo1Tab1"][0]; ?></p>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo2Tab1"][0]; ?></p>

                                <div class="services-quote">
                                    <i class="flaticon-close"></i>
                                    <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafoFloatTab1"][0]; ?></p>
                                </div>

                                <div class="services-btn">
                                    <a href="#" class="default-btn">Agenda <i class="flaticon-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="services-tab-image">
                                <img src="assets/images/services/services-2.jpg" alt="image">

                                <div class="services-tab-shape">
                                    <!-- <div class="shape-1">
                                        <img src="assets/images/services/shape-1.png" alt="image">
                                    </div> -->
    
                                    <div class="shape-2">
                                        <img src="assets/images/services/shape-2.png" alt="image">
                                    </div>
    
                                    <!-- <div class="shape-3">
                                        <img src="assets/images/services/shape-3.png" alt="image">
                                    </div> -->
    
                                    <!-- <div class="shape-4">
                                        <img src="assets/images/services/shape-4.png" alt="image">
                                    </div> -->

                                    <div class="circle-shape">
                                        <img src="assets/images/services/circle-shape.png" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="services-tab-content">
                                <div class="services-content-image">
                                    <!-- <img src="assets/images/services/flower.jpg" alt="image"> -->
    
                                    <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-servicio-tituloTab2"][0]; ?></h4>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo1Tab2"][0]; ?></p>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo2Tab2"][0]; ?></p>

                                <div class="services-quote">
                                    <i class="flaticon-close"></i>
                                    <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafoFloatTab2"][0]; ?></p>
                                </div>

                                <div class="services-btn">
                                    <a href="#" class="default-btn">Agenda <i class="flaticon-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="services-tab-image">
                                <img src="assets/images/services/services-3.jpg" alt="image">

                                <div class="services-tab-shape">
                                    <!-- <div class="shape-1">
                                        <img src="assets/images/services/shape-1.png" alt="image">
                                    </div> -->
    
                                    <div class="shape-2">
                                        <img src="assets/images/services/shape-2.png" alt="image">
                                    </div>
    
                                    <!-- <div class="shape-3">
                                        <img src="assets/images/services/shape-3.png" alt="image">
                                    </div> -->
    
                                    <!-- <div class="shape-4">
                                        <img src="assets/images/services/shape-4.png" alt="image">
                                    </div> -->

                                    <div class="circle-shape">
                                        <img src="assets/images/services/circle-shape.png" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="services-tab-content">
                                <div class="services-content-image">
                                    <!-- <img src="assets/images/services/flower.jpg" alt="image"> -->
    
                                    <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-servicio-tituloTab3"][0]; ?></h4>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo1Tab3"][0]; ?></p>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo2Tab3"][0]; ?></p>

                                <div class="services-quote">
                                    <i class="flaticon-close"></i>
                                    <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafoFloatTab3"][0]; ?></p>
                                </div>

                                <div class="services-btn">
                                    <a href="#" class="default-btn">Agenda <i class="flaticon-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="services-tab-image">
                                <img src="assets/images/services/services-4.jpg" alt="image">

                                <div class="services-tab-shape">
                                    <!-- <div class="shape-1">
                                        <img src="assets/images/services/shape-1.png" alt="image">
                                    </div> -->
    
                                    <div class="shape-2">
                                        <img src="assets/images/services/shape-2.png" alt="image">
                                    </div>
    
                                    <!-- <div class="shape-3">
                                        <img src="assets/images/services/shape-3.png" alt="image">
                                    </div> -->
    
                                    <!-- <div class="shape-4">
                                        <img src="assets/images/services/shape-4.png" alt="image">
                                    </div> -->

                                    <div class="circle-shape">
                                        <img src="assets/images/services/circle-shape.png" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="services-tab-content">
                                <div class="services-content-image">
                                    <!-- <img src="assets/images/services/flower.jpg" alt="image"> -->
    
                                    <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-servicio-tituloTab4"][0]; ?></h4>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo1Tab4"][0]; ?></p>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo2Tab4"][0]; ?></p>

                                <div class="services-quote">
                                    <i class="flaticon-close"></i>
                                    <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafoFloatTab4"][0]; ?></p>
                                </div>

                                <div class="services-btn">
                                    <a href="#" class="default-btn">Agenda <i class="flaticon-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="services-tab-image">
                                <img src="assets/images/services/services-4.jpg" alt="image">

                                <div class="services-tab-shape">
                                    <!-- <div class="shape-1">
                                        <img src="assets/images/services/shape-1.png" alt="image">
                                    </div> -->
    
                                    <div class="shape-2">
                                        <img src="assets/images/services/shape-2.png" alt="image">
                                    </div>
    
                                    <!-- <div class="shape-3">
                                        <img src="assets/images/services/shape-3.png" alt="image">
                                    </div> -->
    
                                    <!-- <div class="shape-4">
                                        <img src="assets/images/services/shape-4.png" alt="image">
                                    </div> -->

                                    <div class="circle-shape">
                                        <img src="assets/images/services/circle-shape.png" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="services-tab-content">
                                <div class="services-content-image">
                                    <!-- <img src="assets/images/services/flower.jpg" alt="image"> -->
    
                                    <h4 class="sub-title"><?php echo $SECCIONES["INICIO"]["i-servicio-tituloTab5"][0]; ?></h4>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo1Tab5"][0]; ?></p>
                                <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafo2Tab5"][0]; ?></p>

                                <div class="services-quote">
                                    <i class="flaticon-close"></i>
                                    <p><?php echo $SECCIONES["INICIO"]["i-servicio-parrafoFloatTab5"][0]; ?></p>
                                </div>

                                <div class="services-btn">
                                    <a href="#" class="default-btn">Agenda <i class="flaticon-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Services Area -->

<!-- Start Partner Area -->
<div class="partner-area ptb-100 bg-color">
    <div class="container">
        <div class="partner-slides owl-carousel owl-theme">
            <div class="single-partner">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador1"][0]; ?>" alt="image"></a>
            </div>

            <div class="single-partner style-two">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador2"][0]; ?>" alt="image"></a>
            </div>

            <div class="single-partner">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador3"][0]; ?>" alt="image"></a>
            </div>

            <div class="single-partner style-two">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador4"][0]; ?>" alt="image"></a>
            </div>

            <div class="single-partner">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador5"][0]; ?>" alt="image"></a>
            </div>

            <div class="single-partner style-two">
                <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-patrocinios-patrocinador6"][0]; ?>" alt="image"></a>
            </div>
        </div>
    </div>
</div>
<!-- End Partner Area -->

<!-- Start Philosophy Area -->
<section class="philosophy-area ptb-100">
    <div class="container">
        <div class="philosophy-slides owl-carousel owl-theme">
            <div class="philosophy-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="philosophy-content">
                            <h3><?php echo $SECCIONES["INICIO"]["i-cFilosofia-tituloSlide1"][0]; ?></h3>
                            <h4><?php echo $SECCIONES["INICIO"]["i-cFilosofia-subtituloSlide1"][0]; ?></h4>
                            <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoSlide1"][0]; ?></p>

                            <div class="philosophy-quote">
                                <i class="flaticon-close"></i>
                                <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoFloatSlide1"][0]; ?></p>
                            </div>
                            <div class="philosophy-btn">
                                <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide1"][0], true)["link"]; ?>" class="default-btn popup-youtube"><?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide1"][0], true)["texto"]; ?> <i class="flaticon-play"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="philosophy-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cFilosofia-imagenSlide1"][0]; ?>" alt="image">
                        </div>
                    </div>
                </div>
            </div>

            <div class="philosophy-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="philosophy-content">
                            <h3><?php echo $SECCIONES["INICIO"]["i-cFilosofia-tituloSlide2"][0]; ?></h3>
                            <h4><?php echo $SECCIONES["INICIO"]["i-cFilosofia-subtituloSlide2"][0]; ?></h4>
                            <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoSlide2"][0]; ?></p>

                            <div class="philosophy-quote">
                                <i class="flaticon-close"></i>
                                <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoFloatSlide2"][0]; ?></p>
                            </div>
                            <div class="philosophy-btn">
                                <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide2"][0], true)["link"]; ?>" class="default-btn popup-youtube"><?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide2"][0], true)["texto"]; ?> <i class="flaticon-play"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="philosophy-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cFilosofia-imagenSlide2"][0]; ?>" alt="image">
                        </div>
                    </div>
                </div>
            </div>

            <div class="philosophy-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="philosophy-content">
                            <h3><?php echo $SECCIONES["INICIO"]["i-cFilosofia-tituloSlide3"][0]; ?></h3>
                            <h4><?php echo $SECCIONES["INICIO"]["i-cFilosofia-subtituloSlide3"][0]; ?></h4>
                            <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoSlide3"][0]; ?></p>

                            <div class="philosophy-quote">
                                <i class="flaticon-close"></i>
                                <p><?php echo $SECCIONES["INICIO"]["i-cFilosofia-parrafoFloatSlide3"][0]; ?></p>
                            </div>
                            <div class="philosophy-btn">
                                <a href="<?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide3"][0], true)["link"]; ?>" class="default-btn popup-youtube"><?php echo json_decode($SECCIONES["INICIO"]["i-cFilosofia-videoSlide3"][0], true)["texto"]; ?> <i class="flaticon-play"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="philosophy-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cFilosofia-imagenSlide3"][0]; ?>" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="philosophy-main-shape">
        <img src="assets/images/philosophy/line-shape.png" alt="image">
    </div>
</section>
<!-- End Philosophy Area -->

<!-- Start Pricing Area -->
<section class="pricing-area pt-100 pb-70">
    <div class="container">
        <div class="section-title">
            <h2><?php echo $SECCIONES["INICIO"]["i-sPrecio-titulo"][0]; ?></h2>
            <p><?php echo $SECCIONES["INICIO"]["i-sPrecio-texto"][0]; ?></p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="single-pricing-table">
                    <div class="pricing-header">
                        <i class="flaticon-user-1"></i>
                        <h3><?php echo $SECCIONES["INICIO"]["i-sPrecio-tituloTarjeta1"][0]; ?></h3>
                        <span><?php echo $SECCIONES["INICIO"]["i-sPrecio-subtituloTarjeta1"][0]; ?></span>

                        <div class="price"><?php echo $SECCIONES["INICIO"]["i-sPrecio-precioTarjeta1"][0]; ?></div>
                    </div>
                    <?php
                        preg_match_all("/<li>(.*?)<\/li>/", $SECCIONES["INICIO"]["i-sPrecio-listaTarjeta1"][0], $list); 
                    ?>
                    <ul class="pricing-features">
                        <?php foreach($list[1] as $key => $element): ?>
                            <li><i class="flaticon-check"></i><?php echo $element; ?></li>
                        <?php endforeach; ?>
                        <!-- <li><i class="flaticon-check"></i>Pay Per Session</li>

                        <li><i class="flaticon-check"></i>Expandable Up To Two Hours</li>

                        <li><i class="flaticon-check"></i>Online Sessions Available</li>

                        <li class="color-gray"><del><i class="flaticon-check"></i>Customer Management</del></li>

                        <li class="color-gray"><del><i class="flaticon-check"></i>Finance Analysing</del></li> -->
                    </ul>

                    <!-- <div class="pricing-btn">
                        <a href="#" class="default-btn">Empezar <i class="flaticon-pointer"></i></a>
                    </div> -->
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-pricing-table">
                    <div class="pricing-header">
                        <i class="flaticon-couple"></i>
                        <h3><?php echo $SECCIONES["INICIO"]["i-sPrecio-tituloTarjeta2"][0]; ?></h3>
                        <span><?php echo $SECCIONES["INICIO"]["i-sPrecio-subtituloTarjeta2"][0]; ?></span>

                        <div class="price"><?php echo $SECCIONES["INICIO"]["i-sPrecio-precioTarjeta2"][0]; ?></div>
                    </div>
                    <?php
                        preg_match_all("/<li>(.*?)<\/li>/", $SECCIONES["INICIO"]["i-sPrecio-listaTarjeta2"][0], $list); 
                    ?>
                    <ul class="pricing-features">
                        <?php foreach($list[1] as $key => $element): ?>
                            <li><i class="flaticon-check"></i><?php echo $element; ?></li>
                        <?php endforeach; ?>
                        <!-- <li><i class="flaticon-check"></i>Pay Per Session</li>

                        <li><i class="flaticon-check"></i>Expandable Up To Two Hours</li>

                        <li><i class="flaticon-check"></i>Online Sessions Available</li>

                        <li><i class="flaticon-check"></i>Finance Analysing</li>

                        <li class="color-gray"><del><i class="flaticon-check"></i>Customer Management</del></li> -->
                    </ul>

                    <!-- <div class="pricing-btn">
                        <a href="#" class="default-btn">Empezar <i class="flaticon-pointer"></i></a>
                    </div> -->
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-pricing-table">
                    <div class="pricing-header">
                        <i class="flaticon-user-group"></i>
                        <h3><?php echo $SECCIONES["INICIO"]["i-sPrecio-tituloTarjeta3"][0]; ?></h3>
                        <span><?php echo $SECCIONES["INICIO"]["i-sPrecio-subtituloTarjeta3"][0]; ?></span>

                        <div class="price"><?php echo $SECCIONES["INICIO"]["i-sPrecio-precioTarjeta3"][0]; ?></div>
                    </div>
                    <?php
                        preg_match_all("/<li>(.*?)<\/li>/", $SECCIONES["INICIO"]["i-sPrecio-listaTarjeta3"][0], $list); 
                    ?>
                    <ul class="pricing-features">
                        <?php foreach($list[1] as $key => $element): ?>
                            <li><i class="flaticon-check"></i><?php echo $element; ?></li>
                        <?php endforeach; ?>
                        <!-- <li><i class="flaticon-check"></i>Pay Per Session</li>

                        <li><i class="flaticon-check"></i>Expandable Up To Two Hours</li>

                        <li><i class="flaticon-check"></i>Online Sessions Available</li>

                        <li><i class="flaticon-check"></i>Customer Management</li>

                        <li><i class="flaticon-check"></i>Finance Analysing</li> -->
                    </ul>

                    <!-- <div class="pricing-btn">
                        <a href="#" class="default-btn">Empezar <i class="flaticon-pointer"></i></a>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <div class="pricing-main-shape">
        <img src="assets/images/pricing-shape.png" alt="image">
    </div>
</section>
<!-- End Pricing Area -->

<!-- End Download Area -->
<!-- <div class="download-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="download-main-content">
                    <h3>Download Our Free <span>ebooks</span></h3>
                    <h4>Book Psychology - Best Seller In 2022</h4>
                    <p>We have found that when people take the time to slow down for a moment to discover their strengths and develop their self-awareness they are then able to speed up the job search with more accuracy and success.</p>

                    <div class="download-btn">
                        <a href="#" class="default-btn">Download Now <i class="flaticon-cloud-storage-download"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="download-main-image">
                    <img src="assets/images/download/download-1.png" alt="image">
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- End Download Area -->

<!-- Start Reviews Area -->
<section class="reviews-area ptb-100">
    <div class="container">
        <div class="clients-slides owl-carousel owl-theme">
            <div class="clients-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="reviews-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cTestimonial-imagenSlide1"][0]; ?>" alt="image">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="item">
                            <div class="title">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-tituloSlide1"][0]; ?></h3>
                            </div>

                            <div class="single-feedback">
                                <div class="icon">
                                    <i class="flaticon-close"></i>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-cTestimonial-parrafoSlide1"][0]; ?></p>
                            </div>

                            <div class="title-info">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-nombreSlide1"][0]; ?></h3>
                                <span><?php echo $SECCIONES["INICIO"]["i-cTestimonial-puestoSlide1"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clients-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="reviews-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cTestimonial-imagenSlide2"][0]; ?>" alt="image">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="item">
                            <div class="title">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-tituloSlide2"][0]; ?></h3>
                            </div>

                            <div class="single-feedback">
                                <div class="icon">
                                    <i class="flaticon-close"></i>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-cTestimonial-parrafoSlide2"][0]; ?></p>
                            </div>

                            <div class="title-info">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-nombreSlide2"][0]; ?></h3>
                                <span><?php echo $SECCIONES["INICIO"]["i-cTestimonial-puestoSlide2"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clients-item">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="reviews-image">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-cTestimonial-imagenSlide3"][0]; ?>" alt="image">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="item">
                            <div class="title">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-tituloSlide3"][0]; ?></h3>
                            </div>

                            <div class="single-feedback">
                                <div class="icon">
                                    <i class="flaticon-close"></i>
                                </div>
                                <p><?php echo $SECCIONES["INICIO"]["i-cTestimonial-parrafoSlide3"][0]; ?></p>
                            </div>

                            <div class="title-info">
                                <h3><?php echo $SECCIONES["INICIO"]["i-cTestimonial-nombreSlide3"][0]; ?></h3>
                                <span><?php echo $SECCIONES["INICIO"]["i-cTestimonial-puestoSlide3"][0]; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="reviews-main-shape">
        <img src="assets/images/reviews/shape-1.png" alt="image">
    </div>
</section>
<!-- End Reviews Area -->

<!-- Start Fun Facts Area -->
<section class="fun-facts-area bg-top pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="single-fun-fact">
                    <div class="icon">
                        <i class="flaticon-trophy"></i>
                    </div>
                    <h3>
                        <span class="odometer" data-count="<?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartNumFlotante1"][0]; ?>">00</span>
                        <!-- <span class="sign-icon"><b>+</b> Years</span> -->
                        <span class="sign-icon"><?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartTextFlotante1"][0]; ?></span>
                    </h3>
                    <p><?php echo $SECCIONES["INICIO"]["i-sDatos-subtituloFlotante1"][0]; ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-fun-fact">
                    <div class="icon">
                        <i class="flaticon-customer"></i>
                    </div>
                    <h3>
                        <span class="odometer" data-count="<?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartNumFlotante2"][0]; ?>">00</span>
                        <!-- <span class="sign-icon"><b>+</b> Happy</span> -->
                        <span class="sign-icon"><?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartTextFlotante2"][0]; ?></span>
                    </h3>
                    <p><?php echo $SECCIONES["INICIO"]["i-sDatos-subtituloFlotante2"][0]; ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-fun-fact">
                    <div class="icon">
                        <i class="flaticon-user"></i>
                    </div>
                    <h3>
                        <span class="odometer" data-count="<?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartNumFlotante3"][0]; ?>">00</span>
                        <!-- <span class="sign-icon"><b>+</b> Best</span> -->
                        <span class="sign-icon"><?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartTextFlotante3"][0]; ?></span>
                    </h3>
                    <p><?php echo $SECCIONES["INICIO"]["i-sDatos-subtituloFlotante3"][0]; ?></p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-fun-fact">
                    <div class="icon">
                        <i class="flaticon-medal"></i>
                    </div>
                    <h3>
                        <span class="odometer" data-count="<?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartNumFlotante4"][0]; ?>">00</span>
                        <!-- <span class="sign-icon"><b>+</b> Winning</span> -->
                        <span class="sign-icon"><?php echo $SECCIONES["INICIO"]["i-sDatos-tituloPartTextFlotante4"][0]; ?></span>
                    </h3>
                    <p><?php echo $SECCIONES["INICIO"]["i-sDatos-subtituloFlotante4"][0]; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Fun Facts Area -->

<!-- Start Blog Area -->
<section class="blog-area pt-100 pb-70">
    <div class="container">
        <div class="section-title">
            <h2><?php echo $SECCIONES["INICIO"]["i-sInformativa-titulo"][0]; ?></h2>
            <p><?php echo $SECCIONES["INICIO"]["i-sInformativa-parrafo"][0]; ?></p>
        </div>

        <div class="blog-slides owl-carousel owl-theme">
            <div class="single-blog-item">
                <div class="blog-image">
                    <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-sInformativa-imagenSlide1"][0]; ?>" alt="image"></a>

                    <!-- <div class="tag">13th <span>Jan</span></div> -->
                </div>

                <div class="blog-content">
                    <div class="meta">
                        <p>
                            <i class="flaticon-user"></i>
                            <?php echo $SECCIONES["INICIO"]["i-sInformativa-leyendaSlide1"][0]; ?>
                        </p>
                    </div>

                    <h3>
                        <a href="#"><?php echo $SECCIONES["INICIO"]["i-sInformativa-tituloSlide1"][0]; ?></a>
                    </h3>
                    <!-- <div class="blog-btn">
                        <a href="<?=$ref_rel;?>curso-detalle" class="default-btn">Saber más <i class="flaticon-plus"></i></a>
                    </div> -->
                </div>
            </div>
            
            <div class="single-blog-item">
                <div class="blog-image">
                    <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["i-sInformativa-imagenSlide2"][0]; ?>" alt="image"></a>

                    <!-- <div class="tag">14th <span>Jan</span></div> -->
                </div>

                <div class="blog-content">
                    <div class="meta">
                        <p>
                            <i class="flaticon-user"></i>
                            <?php echo $SECCIONES["INICIO"]["i-sInformativa-leyendaSlide2"][0]; ?>
                        </p>
                    </div>

                    <h3>
                        <a href="#"><?php echo $SECCIONES["INICIO"]["i-sInformativa-tituloSlide2"][0]; ?></a>
                    </h3>
                    <!-- <div class="blog-btn">
                        <a href="<?=$ref_rel;?>consultas" class="default-btn">Saber más <i class="flaticon-plus"></i></a>
                    </div> -->
                </div>
            </div>

            <!-- <div class="single-blog-item">
                <div class="blog-image">
                    <a href="blog-details.html"><img src="assets/images/blog/blog-1.jpg" alt="image"></a>

                    <div class="tag">13th <span>Jan</span></div>
                </div>

                <div class="blog-content">
                    <div class="meta">
                        <p>
                            <i class="flaticon-user"></i>
                            By <a href="#">Andrew Smith</a>
                        </p>
                    </div>

                    <h3>
                        <a href="blog-details.html">How To Take A Short Break From The Social Media For A Healthy Life?</a>
                    </h3>
                    <div class="blog-btn">
                        <a href="blog-details.html" class="default-btn">Read More <i class="flaticon-plus"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="single-blog-item">
                <div class="blog-image">
                    <a href="blog-details.html"><img src="assets/images/blog/blog-3.jpg" alt="image"></a>

                    <div class="tag">14th <span>Jan</span></div>
                </div>

                <div class="blog-content">
                    <div class="meta">
                        <p>
                            <i class="flaticon-user"></i>
                            By <a href="#">Andrew Smith</a>
                        </p>
                    </div>

                    <h3>
                        <a href="blog-details.html">How Does A Psychologist Help To Maintain A Good Mental Health</a>
                    </h3>
                    <div class="blog-btn">
                        <a href="blog-details.html" class="default-btn">Read More <i class="flaticon-plus"></i></a>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>
<!-- End Blog Area -->

<!-- Start Products Area -->
<!-- <section class="products-area pb-100">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Buy Your Books Online</h2>
            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
        </div>

        <div class="products-slides owl-carousel owl-theme">
            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-1.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Become Confident Everyday</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-2.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Psychology Is The Best Power</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-3.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Be The Owner Of Happiness</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-4.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">How To Become Happier</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-5.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Get Solution Of Every Problem</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-6.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">How To Deal Crisis</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-1.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Become Confident Everyday</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-2.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Psychology Is The Best Power</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-3.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Be The Owner Of Happiness</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-4.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">How To Become Happier</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-5.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">Get Solution Of Every Problem</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>

            <div class="products-item">
                <div class="products-image">
                    <a href="products-details.html"><img src="assets/images/products/products-6.jpg" alt="image"></a>

                    <div class="action-btn">
                        <a href="cart.html" class="default-btn">Add To Cart<i class="flaticon-shopping-cart"></i></a>
                    </div>
                </div>

                <div class="products-content">
                    <h3>
                        <a href="products-details.html">How To Deal Crisis</a>
                    </h3>
                    <span>$140 - $150</span>
                </div>
            </div>
        </div>

        <div class="book-store-btn">
            <a href="products-grid.html" class="default-btn">Visit Book Store <i class="flaticon-shopping-cart"></i></a>
        </div>
    </div>

    <div class="products-main-shape">
        <img src="assets/images/products/shape-1.png" alt="image">
    </div>
</section> -->
<!-- End Products Area -->
