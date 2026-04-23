<section class="about-us">
    <div class="page-wrapper">
        <!-- Start of Main -->
        <main class="main">
            <!-- Start of Page Header -->
            <div class="page-header">
                <div class="container">
                    <h1 class="page-title mb-0"><?php echo $SECCIONES["NOSOTROS"]["titulo-nos"][0]; ?></h1>
                </div>
            </div>
            <!-- End of Page Header -->
            <!-- Start of Breadcrumb -->
            <nav class="breadcrumb-nav mb-8 pb-7">
                <div class="container">
                    <ul class="breadcrumb">
                        <li><a onclick="history.back()"><?php echo $SECCIONES["NOSOTROS"]["etiqueta-1"][0]; ?></a></li>
                        <li><?php echo $SECCIONES["NOSOTROS"]["etiqueta-2"][0]; ?></li>
                    </ul>
                </div>
            </nav>
            <!-- End of Breadcrumb -->
            <!-- Start of Page Content -->
            <div class="page-content">
                <div class="container">
                    <section class="introduce mb-8 pb-8">
                        <h2 class="title title-center mb-8 pb-7">
                            <?php echo $SECCIONES["NOSOTROS"]["titulo-inf-1-1"][0]; ?> <br> <?php echo $SECCIONES["NOSOTROS"]["titulo-inf-1-2"][0]; ?>
                        </h2>
                        <p class=" mx-auto text-center"><?php echo $SECCIONES["NOSOTROS"]["desc-inf-1"][0]; ?>
                        </p>
                        <figure class="br-lg">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["img-inf-1"][0]; ?>" alt="Banner" width="1240" height="540" style="background-color: #D0C1AE;" />
                        </figure>
                    </section>
                    <section class="customer-service mb-7">
                        <div class="row align-items-center">
                            <div class="col-md-6 pr-lg-8 mb-8">
                                <h2 class="title text-left padding-aboutus"><?php echo $SECCIONES["NOSOTROS"]["titulo-serv"][0]; ?></h2>
                                <div class="accordion accordion-simple accordion-plus" id="accordionExample">
                                    <div class="card border-no">
                                        <div class="card-header">
                                            <a href="#collapse3-1" class="collapse"><?php echo $SECCIONES["NOSOTROS"]["titulo-serv-1"][0]; ?></a>
                                        </div>
                                        <div class="card-body expanded" id="collapse3-1">
                                            <p class="mb-0">
                                                <?php echo $SECCIONES["NOSOTROS"]["desc-serv-1"][0]; ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <a href="#collapse3-2" class="expand"><?php echo $SECCIONES["NOSOTROS"]["titulo-serv-2"][0]; ?></a>
                                        </div>
                                        <div class="card-body collapsed" id="collapse3-2">
                                            <p class="mb-0">
                                                <?php echo $SECCIONES["NOSOTROS"]["desc-serv-2"][0]; ?>
                                            </p>
                                        </div>
                                    </div>
                                   
                                </div>
                                <!-- <div class="card border-no accordion-header bg-transparent border-0">
                                    <a class="btn btn-primary text-start " style="background: #fff !important; color: var(--tertiary-color) !important;" data-bs-toggle="collapse" href="#collapse3-1" role="button" aria-expanded="true" aria-controls="collapse3-1">
                                        Servicio al Cliente
                                    </a>
                                </div>
                                <div class="collapse" id="collapse3-1">
                                    <div class="card card-body">
                                    Lorem ipsum dolor sit eiusamet, consectetur adipiscing elit,sed do eius mod tempor incididunt ut labore et dolore magna aliqua. Venenatis tell us in metus vulputate eu scelerisque felis. Vel pretium vulp.
                                    </div>
                                </div>
                                <div class="card border-no accordion-header bg-transparent border-0">
                                    <a class="btn btn-primary text-start " style="background: #fff !important; color: var(--tertiary-color) !important;" data-bs-toggle="collapse" href="#collapse3-2" role="button" aria-expanded="false" aria-controls="collapse3-2">
                                    Consulta en línea
                                    </a>
                                </div>
                                <div class="collapse" id="collapse3-2">
                                    <div class="card card-body">
                                    Lorem ipsum dolor sit eiusamet, consectetur adipiscing elit,sed do eius mod tempor incididunt ut labore et dolore magna aliqua. Venenatis tell us in metus vulputate eu scelerisque felis. Vel pretium vulp.
                                    </div>
                                </div>
                                <div class="card border-no accordion-header bg-transparent border-0">
                                    <a class="btn btn-primary text-start " style="background: #fff !important; color: var(--tertiary-color) !important;" data-bs-toggle="collapse" href="#collapse3-3" role="button" aria-expanded="false" aria-controls="collapse3-3">
                                    Gestión de ventas
                                    </a>
                                </div>
                                <div class="collapse" id="collapse3-3">
                                    <div class="card card-body">
                                    Lorem ipsum dolor sit eiusamet, consectetur adipiscing elit,sed do eius mod tempor incididunt ut labore et dolore magna aliqua. Venenatis tell us in metus vulputate eu scelerisque felis. Vel pretium vulp.
                                    </div>
                                </div> -->
                            </div>
                            <div class="col-md-6 mb-8">
                                <figure class="br-lg">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["img-serv"][0]; ?>" alt="Banner" width="610" height="500" style="background-color: #CECECC;" />
                                </figure>
                            </div>
                        </div>
                    </section>
                    <section class="count-section mb-10 pb-5">
                        <div class="swiper-container swiper-theme" data-swiper-options="{
                            'slidesPerView': 1,
                            'breakpoints': {
                            '768': {
                            'slidesPerView': 2
                            },
                            '992': {
                            'slidesPerView': 3
                            }
                            }
                            }">
                            <div class="swiper-wrapper row cols-lg-3 cols-md-2 cols-1">
                                <div class="swiper-slide counter-wrap">
                                    <div class="counter text-center">
                                        <span class="count-to" data-to=<?php echo $SECCIONES["NOSOTROS"]["cant-est-1"][0]; ?>><?php echo $SECCIONES["NOSOTROS"]["cant-est-1"][0]; ?></span>
                                        <span><?php echo $SECCIONES["NOSOTROS"]["letra-est-1"][0]; ?></span>
                                        <h4 class="title title-center"><?php echo $SECCIONES["NOSOTROS"]["titulo-est-1"][0]; ?></h4>
                                        <p><?php echo $SECCIONES["NOSOTROS"]["desc-est-1"][0]; ?><br><?php echo $SECCIONES["NOSOTROS"]["desc-est-1-2"][0]; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="swiper-slide counter-wrap">
                                    <div class="counter text-center">
                                        <!-- <span>$</span> -->
                                        <span class="count-to" data-to=<?php echo $SECCIONES["NOSOTROS"]["cant-est-2"][0]; ?>><?php echo $SECCIONES["NOSOTROS"]["cant-est-2"][0]; ?></span>
                                        <span><?php echo $SECCIONES["NOSOTROS"]["letra-est-2"][0]; ?></span>
                                        <h4 class="title title-center"><?php echo $SECCIONES["NOSOTROS"]["titulo-est-2"][0]; ?></h4>
                                        <p><?php echo $SECCIONES["NOSOTROS"]["desc-est-2"][0]; ?><br><?php echo $SECCIONES["NOSOTROS"]["desc-est-2-2"][0]; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="swiper-slide counter-wrap">
                                    <div class="counter text-center">
                                        <span class="count-to" data-to=<?php echo $SECCIONES["NOSOTROS"]["cant-est-3"][0]; ?>><?php echo $SECCIONES["NOSOTROS"]["cant-est-3"][0]; ?>
                                        </span>
                                        <span><!-- habia una M aqui--><?php echo $SECCIONES["NOSOTROS"]["letra-est-3"][0]; ?></span>
                                        <h4 class="title title-center"><?php echo $SECCIONES["NOSOTROS"]["titulo-est-3"][0]; ?></h4>
                                        <p><?php echo $SECCIONES["NOSOTROS"]["desc-est-3"][0]; ?><br><?php echo $SECCIONES["NOSOTROS"]["desc-est-3-2"][0]; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </section>
                </div>
                <section class="boost-section pt-10 pb-10">
                    <div class="container mt-10 mb-9">
                        <div class="row align-items-center mb-10">
                            <div class="col-md-6 mb-8">
                                <figure class="br-lg">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["img-banner-inf"][0]; ?>" alt="Banner" width="610" height="450" style="background-color: #9E9DA2;" />
                                </figure>
                            </div>
                            <div class="col-md-6 pl-lg-8 mb-8">
                                <h4 class="title text-left"><?php echo $SECCIONES["NOSOTROS"]["titulo-banner-inf"][0]; ?>
                                </h4>
                                <p class="mb-6"><?php echo $SECCIONES["NOSOTROS"]["desc-banner-inf"][0]; ?>
                                </p>
                                <a href="<?php echo $ref_rel;?>tienda" class="btn btn-dark btn-rounded"><?php echo $SECCIONES["NOSOTROS"]["btn-banner-inf"][0]; ?></a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        <!-- End of Main -->
    </div>
</section>

<!-- Plugin JS File -->
<script src="./assets/vendor/jquery/jquery.min.js"></script>
<script src="./assets/vendor/jquery.count-to/jquery.count-to.min.js"></script>
<script src="./assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="./assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="./assets/js/main.min.js"></script>