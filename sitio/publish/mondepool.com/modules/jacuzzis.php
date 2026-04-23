<!-- Fav Icon -->
<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

<!-- Stylesheets -->
<link href="assets/css/font-awesome-all.css" rel="stylesheet">
<link href="assets/css/flaticon.css" rel="stylesheet">
<link href="assets/css/owl.css" rel="stylesheet">
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/jquery-ui.css" rel="stylesheet">
<link href="assets/css/color.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<!-- <link href="assets/css/mondepool.css" rel="stylesheet"> -->
<!--Global token-->
<script>
	<?php echo 'var global_token = "'.$token.'";'; ?>
</script>
<!-- swiper-carousel-cube -->

<!-- page wrapper -->
<body>
        <!-- Page Title -->
        <section class="page-title centred" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["Imagen-principal-1"][0]; ?>);">
            <div class="shape" style="background-image: url(assets/images/shape/banner-shap.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["texto-principal-1"][0]; ?></h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="<?php echo json_decode($SECCIONES["JACUZZIS"]["link-principal-1"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["JACUZZIS"]["link-principal-1"][0], true)["texto"]; ?></a></li>
                        <li><?php echo $SECCIONES["JACUZZIS"]["texto-principal-2"][0]; ?></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- about-section -->
        <section class="about-section">
            <div class="auto-container">
                <div class="row align-items-center clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <figure class="image-box clearfix wow fadeInLeft animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-info-1"][0]; ?>" alt="" style="width: 100%"></figure>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_1">
                            <div class="content-box wow fadeInRight animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="sec-title">
                                    <h2 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["titulo-info"][0]; ?></h2>
                                </div>
                                <div class="text">
                                    <p><?php echo $SECCIONES["JACUZZIS"]["texto-info"][0]; ?></p>
                                </div>
                                <div class="btn-box">
                                    <a href="<?php echo json_decode($SECCIONES["JACUZZIS"]["texto-boton-info"][0], true)["link"]; ?>" class="theme-btn btn-one"><?php echo json_decode($SECCIONES["JACUZZIS"]["texto-boton-info"][0], true)["texto"]; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-section end -->


       


        <!-- chooseus-section -->
        <section class="chooseus-section">
            <div class="bg-layer" style="background-image: url(assets/images/shape/shape-5.png);"></div>
            <div class="shape-layer">
                <div class="shape-1" style="background-image: url(assets/images/shape/shape-6.png);"></div>
                <div class="shape-2"></div>
                <div class="shape-3"></div>
                <div class="shape-4" style="background-image: url(assets/images/shape/shape-37.png);"></div>
            </div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_2">
                            <div class="content-box">
                                <div class="sec-title light">
                                    <h2 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["titulo-caracteristicas"][0]; ?></h2>
                                    <h5 class="characteristics-text mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["subtitulo-caracteristicas"][0]; ?></h5>
                                </div>
                                <div class="inner-box bot-padding">
                                    <div class="single-item">
                                        <div class="icon-box"><i class="flaticon-draw-check-mark"></i></div>
                                        <div class="text">
                                            <h4 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["caracteristica1-nombre"][0]; ?></h4>
                                            <p><?php echo $SECCIONES["JACUZZIS"]["caracteristica1-texto"][0]; ?></p>
                                        </div>
                                    </div>
                                    <div class="single-item">
                                        <div class="icon-box"><i class="flaticon-draw-check-mark"></i></div>
                                        <div class="text">
                                            <h4 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["caracteristica2-nombre"][0]; ?></h4>
                                            <p><?php echo $SECCIONES["JACUZZIS"]["caracteristica2-texto"][0]; ?></p>
                                        </div>
                                    </div>
                                    <div class="single-item">
                                        <div class="icon-box"><i class="flaticon-draw-check-mark"></i></div>
                                        <div class="text">
                                            <h4 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["caracteristica3-nombre"][0]; ?></h4>
                                            <p><?php echo $SECCIONES["JACUZZIS"]["caracteristica3-texto"][0]; ?></p>
                                        </div>
                                    </div>
                                    <div class="single-item">
                                        <div class="icon-box"><i class="flaticon-draw-check-mark"></i></div>
                                        <div class="text">
                                            <h4 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["caracteristica4-nombre"][0]; ?></h4>
                                            <p><?php echo $SECCIONES["JACUZZIS"]["caracteristica4-texto"][0]; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box wow fadeInRight animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <figure class="image remove-img-padding"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-caracteristicas"][0]; ?>" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- chooseus-section end -->

        <!-- testimonial-style-three -->
        <section class="testimonial-style-three centred">
            <div class="auto-container">
                <div class="sec-title">
                    <h2 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["titulo-opiniones1"][0]; ?><br><?php echo $SECCIONES["JACUZZIS"]["titulo-opiniones2"][0]; ?></h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 testimonial-block">
                        <div class="testimonial-block-three">
                            <div class="inner-box">
                                <figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["foto-cliente-1"][0]; ?>" alt=""></figure>
                                <div class="inner">
                                    <ul class="rating clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <p><?php echo $SECCIONES["JACUZZIS"]["opinion-cliente-1"][0]; ?></p>
                                    <h5 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-cliente-1"][0]; ?></h5>
                                    <span class="designation"><?php echo $SECCIONES["JACUZZIS"]["titulo-persona-1"][0]; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 testimonial-block">
                        <div class="testimonial-block-three">
                            <div class="inner-box">
                                <figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["foto-cliente-2"][0]; ?>" alt=""></figure>
                                <div class="inner">
                                    <ul class="rating clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <p><?php echo $SECCIONES["JACUZZIS"]["opinion-cliente-2"][0]; ?></p>
                                    <h5 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-cliente-2"][0]; ?></h5>
                                    <span class="designation"><?php echo $SECCIONES["JACUZZIS"]["titulo-persona-2"][0]; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 testimonial-block">
                        <div class="testimonial-block-three">
                            <div class="inner-box">
                                <figure class="author-thumb"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["foto-cliente-2"][0]; ?>" alt=""></figure>
                                <div class="inner">
                                    <ul class="rating clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <p><?php echo $SECCIONES["JACUZZIS"]["opinion-cliente-3"][0]; ?></p>
                                    <h5 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-cliente-3"][0]; ?></h5>
                                    <span class="designation"><?php echo $SECCIONES["JACUZZIS"]["titulo-persona-3"][0]; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- testimonial-style-three end -->
        <!-- gallery-section -->
        <section class="gallery-section centred">
            <div class="auto-container">
                <div class="sec-title centred">
                    <h2 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["titulo-nosotros-1"][0]; ?> <br><?php echo $SECCIONES["JACUZZIS"]["titulo-nosotros-2"][0]; ?></h2>
                </div>
                <div class="">
                    <div class="items-container row clearfix">
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-1"][0]; ?>" class="gallery-image center" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-1"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-1"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-1"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-1"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-1"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-2"][0]; ?>" class="gallery-image center" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-2"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-2"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-2"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-3"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-3"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-3"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-3"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-3"][0]; ?></li>
                                                <li ><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-3"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-4"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-4"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-4"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-4"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-4"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-4"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-5"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-5"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-5"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-5"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-5"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-5"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-6"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-6"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-6"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-6"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-6"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-6"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-7"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-7"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-7"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-7"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-7"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-7"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-8"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-8"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-8"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-8"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-8"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-8"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-9"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-9"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-9"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-9"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-9"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-9"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-10"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-10"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-10"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-10"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-10"][0]; ?>.</li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-10"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-11"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-11"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-11"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-11"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-11"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-11"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["img-jacuzzi-12"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["nombre-jacuzzi-12"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-12"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-12"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-12"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-12"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </section>
        <!-- gallery-section end -->
 <!-- gallery-section -->
 <section class="gallery-section centred">
            <div class="auto-container">
                <div class="sec-title centred">
                    <h2 class="mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["titulo-jacuzzis-1"][0]; ?><br><?php echo $SECCIONES["JACUZZIS"]["titulo-jacuzzis-2"][0]; ?></h2>
                </div>
                <div class="">
                    <div class="items-container row clearfix">
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-1"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <p ></p>
                                            <h2 class="important-h mondepool-title"> <?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-1-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-1-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-1-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-1-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-1-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-2"][0]; ?>" class="gallery-image"  alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-2-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-2-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-2-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-2-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-2-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-3"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-3-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-3-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-3-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-3-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-3-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-4"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-4-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-4-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-4-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-4-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-4-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-5"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-5-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-5-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-5-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-5-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-5-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-6"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-6-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-6-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-6-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-6-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-6-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-7"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-7-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-7-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-7-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-7-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-7-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all product health">
                            <div class="gallery-block-one">
                                <div class="inner-box">
                                    <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["JACUZZIS"]["jacuzzi-foto-8"][0]; ?>" class="gallery-image" alt=""></figure>
                                    <div class="link">
                                        <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
                                        <a>
                                            <h2 class="important-h mondepool-title"><?php echo $SECCIONES["JACUZZIS"]["Nombre-Jacuzzi-8-2"][0]; ?></h2>
                                            <ul class="important-list dot">
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-personas-jacuzzi-8-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["cap-litros-jacuzzi-8-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["medidas-jacuzzi-8-2"][0]; ?></li>
                                                <li><?php echo $SECCIONES["JACUZZIS"]["profundidad-jacuzzi-8-2"][0]; ?></li>
                                            </ul>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


<!-- catalogos-section -->
<section class="gallery-section centred" id="vue-content">
	<div class="container">
		<div class="row d-flex justify-content-center">
			<div>
				<h2 class="mondepool-title text-center col-3 "> ¡Descarga nuestros catálogos! </h2> &nbsp;&nbsp;
			</div>
			<div>
				<i class="fa fa-plus fa-2x btn btn-light" aria-hidden="true" id="open-close-catalogos"></i>
			</div>
		</div>
		<div class="auto-container" id="catalogos-container">
			<div class="row justify-content-center">
				<table class="table table-borderless col-4" id="tabla-catalogos">
					<thead class="table-info">
						<th colspan=2> ¡Descarga nuestros catálogos! </th>
					</thead>
					<tbody id="catalogosBody">
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>
<!-- catalogos-section -->
</body>


<script src="jacuzzis.js"></script>