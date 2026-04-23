
<!-- Start Page Banner Area -->
<div class="page-banner-area">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="page-banner-image">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ACERCA_DE"]["a-acercaBannPrin-imagen"][0]; ?>" alt="image">

                    <!-- <div class="image-shape">
                        <img src="assets/images/page-banner/shape.png" alt="image">
                    </div> -->
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="page-banner-content">
                    <h2><?php echo $SECCIONES["ACERCA_DE"]["a-acercaBannPrin-titulo"][0]; ?></h2>
                    <ul>
                        <li>
                            <a href="<?=$ref_rel;?>inicio"><?php echo $SECCIONES["ACERCA_DE"]["a-acercaBannPrin-texto1"][0]; ?></a>
                        </li>
                        <li><?php echo $SECCIONES["ACERCA_DE"]["a-acercaBannPrin-texto2"][0]; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="page-banner-shape">
        <img src="assets/images/page-banner/banner-shape-1.png" alt="image">
    </div>
</div>
<!-- End Page Banner Area -->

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

                    <!-- <div class="about-btn">
                        <a href="<?=$ref_rel;?>about" class="default-btn">Conoce más <i class="flaticon-user"></i></a>
                    </div> -->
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

<!-- Start Features Area -->
<section class="features-area bg-ffffff pt-100 pb-70">
    <div class="container">
        <div class="section-title">
            <!-- <h2>Some <span>Reasons</span> To Choose Us</h2> -->
            <h2><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-titulo"][0]; ?></h2>
            <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-texto"][0]; ?></p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="single-features">
                    <div class="features-title">
                        <i class="flaticon-balance"></i>
                        <h3><a href="#"><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-tituloFloat1"][0]; ?></a></h3>
                        <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-subtituloFloat1"][0]; ?></span>
                    </div>

                    <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-textoFloat1"][0]; ?></p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-features">
                    <div class="features-title">
                        <i class="flaticon-exhausted"></i>
                        <h3><a href="#"><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-tituloFloat2"][0]; ?></a></h3>
                        <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-subtituloFloat2"][0]; ?></span>
                    </div>

                    <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-textoFloat2"][0]; ?></p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-features">
                    <div class="features-title">
                        <i class="flaticon-triumph"></i>
                        <h3><a href="#"><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-tituloFloat3"][0]; ?></a></h3>
                        <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-subtituloFloat3"][0]; ?></span>
                    </div>

                    <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccCarac-textoFloat3"][0]; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Features Area -->

<!-- Start Offer Area -->
<section class="offer-area">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="offer-item">
                    <div class="content">
                        <h2><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-titulo"][0]; ?></h2>
                    </div>

                    <div class="accordion">
                        <div class="accordion-item">
                            <div class="accordion-title active">
                                <i class="flaticon-imagination"></i>
                                <h3><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-tituloAcordeon1"][0]; ?></h3>
                                <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-subtituloAcordeon1"][0]; ?></span>
                            </div>

                            <div class="accordion-content show">
                                <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-textoAcordeon1"][0]; ?></p>
                                <!-- <a href="services-details.html" class="offer-btn">Read More</a> -->
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-title">
                                <i class="flaticon-introvert"></i>
                                <h3><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-tituloAcordeon2"][0]; ?></h3>
                                <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-subtituloAcordeon2"][0]; ?></span>
                            </div>

                            <div class="accordion-content">
                                <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-textoAcordeon2"][0]; ?></p>
                                <!-- <a href="services-details.html" class="offer-btn">Read More</a> -->
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-title">
                                <i class="flaticon-anger"></i>
                                <h3><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-tituloAcordeon3"][0]; ?></h3>
                                <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-subtituloAcordeon3"][0]; ?></span>
                            </div>

                            <div class="accordion-content">
                                <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-textoAcordeon3"][0]; ?></p>
                                <!-- <a href="services-details.html" class="offer-btn">Read More</a> -->
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-title">
                                <i class="flaticon-bipolar"></i>
                                <h3><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-tituloAcordeon4"][0]; ?></h3>
                                <span><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-subtituloAcordeon4"][0]; ?></span>
                            </div>

                            <div class="accordion-content">
                                <p><?php echo $SECCIONES["ACERCA_DE"]["a-seccOfer-textoAcordeon4"][0]; ?></p>
                                <!-- <a href="services-details.html" class="offer-btn">Read More</a> -->
                            </div>
                        </div>
                    </div>

                    <!-- <div class="all-offer-btn">
                        <a href="services.html" class="default-btn">
                            Discover All Services 
                            <i class="flaticon-repairing-service"></i>
                        </a>
                    </div> -->
                </div>
            </div>

            <div class="col-lg-6">
                <div class="offer-image">
                    <img src="assets/images/offer/offer-1.png" alt="image">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Offer Area -->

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
