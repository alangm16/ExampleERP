            <?php
                $PRODUCTOS_DESTACADOS = $SECCIONES["PRODUCTOS"]["producto"];

                for($i=0; $i < count($PRODUCTOS_DESTACADOS); $i++){
                    $PRODUCTOS_DICT[$i] = get_ecommerce_producto($token, $PRODUCTOS_DESTACADOS[$i]);
                }
            ?>
            <!-- Products start -->

             <!-- Page Banner Start -->
             <div class="section ">
                <div class="">
                    <div class="testimonial-2-wrap">
                        <div class="testimonial-slider-wrap">
                            <div class="swiper-container testimonial-2-active slider-bullet">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <!-- Single Testimonial Start -->
                                        <div class="section page-banner-section" style="justify-content:center; background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos-1"][0]; ?>);">
                                            <div class="testimonial-content">
                                                <!-- Page Banner Content Start -->
                                                <div class="page-banner text-center">
                                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["encabezado-productos-titulo-1"][0]; ?></h2>
                                                    <ul class="breadcrumb justify-content-center">
                                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                                    </ul>
                                                </div>
                                                <!-- Page Banner Content End -->
                                            </div>
                                        </div>
                                        <!-- Single Testimonial End -->
                                    </div>
                                    <div class="swiper-slide">
                                        <!-- Single Testimonial Start -->
                                        <div class="section page-banner-section" style="justify-content:center; background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos-2"][0]; ?>);">
                                            <div class="testimonial-content">
                                                <!-- Page Banner Content Start -->
                                                <div class="page-banner text-center">
                                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["encabezado-productos-titulo-2"][0]; ?></h2>
                                                    <ul class="breadcrumb justify-content-center">
                                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                                    </ul>
                                                </div>
                                                <!-- Page Banner Content End -->
                                            </div>
                                        </div>
                                        <!-- Single Testimonial End -->
                                    </div>
                                    <div class="swiper-slide">
                                        <!-- Single Testimonial Start -->
                                        <div class="section page-banner-section" style="justify-content:center; background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos-3"][0]; ?>);">
                                            <div class="testimonial-content">
                                                <!-- Page Banner Content Start -->
                                                <div class="page-banner text-center">
                                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["encabezado-productos-titulo-3"][0]; ?></h2>
                                                    <ul class="breadcrumb justify-content-center">
                                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                                    </ul>
                                                </div>
                                                <!-- Page Banner Content End -->
                                            </div>
                                        </div>
                                        <!-- Single Testimonial End -->
                                    </div>
                                    <div class="swiper-slide">
                                        <!-- Single Testimonial Start -->
                                        <div class="section page-banner-section" style="justify-content:center; background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos-4"][0]; ?>);">
                                            <div class="testimonial-content">
                                                <!-- Page Banner Content Start -->
                                                <div class="page-banner text-center">
                                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["encabezado-productos-titulo-4"][0]; ?></h2>
                                                    <ul class="breadcrumb justify-content-center">
                                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                                    </ul>
                                                </div>
                                                <!-- Page Banner Content End -->
                                            </div>
                                        </div>
                                        <!-- Single Testimonial End -->
                                    </div>
                                    <div class="swiper-slide">
                                        <!-- Single Testimonial Start -->
                                        <div class="section page-banner-section" style="justify-content:center; background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos-5"][0]; ?>);">
                                            <div class="testimonial-content">
                                                <!-- Page Banner Content Start -->
                                                <div class="page-banner text-center">
                                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["encabezado-productos-titulo-5"][0]; ?></h2>
                                                    <ul class="breadcrumb justify-content-center">
                                                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                                                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                                    </ul>
                                                </div>
                                                <!-- Page Banner Content End -->
                                            </div>
                                        </div>
                                        <!-- Single Testimonial End -->
                                    </div>
                                </div>

                                <!-- Add Pagination -->
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page Banner Start End -->

            <!-- Service-2 Start -->
            <div class="section service-section-2 section-padding-03" style="background-image: url(assets/images/bg/ser-2-bg.png);">
                <div class="container">
                    <!-- Service-2 Wrap Start -->
                    <div class="service-wrap-2">
                        <div class="section-title2 text-center">
                            <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["titulo-categorias"][0]; ?></h2>
                            <p>
                                <?php echo $SECCIONES["PRODUCTOS"]["subtitulo-1-categorias"][0]; ?>
                                <br>
                                <?php echo $SECCIONES["PRODUCTOS"]["subtitulo-2-categorias"][0]; ?>
                            </p>
                        </div>
                        <!-- Service-2 Content Wrap Start -->
                        <div class="service-content-wrap-2">
                                <div class="swiper-container service-2-active">
                                    <div
                                        class="swiper-wrapper"
                                        style="
                                            display: flex;
                                            align-items: center;
                                            justify-content: space-evenly;
                                        "
                                    >
                                        <div class="">
                                            <!-- Service Item Start -->
                                            <div class="service-item">
                                                <div class="service-img">
                                                    <div class="shape-1"></div>
                                                    <div class="shape-2"></div>
                                                    <a class="image" href="./categoria/Impresoras"
                                                        ><img
                                                            src="assets/images/mobarak/impresoras.png"
                                                            alt=""
                                                    /></a>
                                                    <div
                                                        class="service-img-text text-center"
                                                    >
                                                        <p>
                                                            Existencia de
                                                            productos a color y
                                                            monocromo
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="service-content">
                                                    <h3 class="title">
                                                        <a href="./categoria/Impresoras"
                                                            >Impresoras</a
                                                        >
                                                    </h3>
                                                    <a
                                                        class="read-more"
                                                        href="./categoria/Impresoras"
                                                        ><i
                                                            class="fas fa-long-arrow-alt-right"
                                                        ></i
                                                    ></a>
                                                </div>
                                            </div>
                                            <!-- Service Item End -->
                                        </div>
                                        <div class="">
                                            <!-- Service Item Start -->
                                            <div class="service-item">
                                                <div class="service-img">
                                                    <div class="shape-1"></div>
                                                    <div class="shape-2"></div>
                                                    <a class="image" href="./categoria/Multifuncionales"
                                                        ><img
                                                            src="assets/images/mobarak/multifuncionales.png"
                                                            alt=""
                                                    /></a>
                                                    <div
                                                        class="service-img-text text-center"
                                                    >
                                                        <p>
                                                            Existencia de
                                                            productos a color y
                                                            monocromo
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="service-content">
                                                    <h3 class="title">
                                                        <a href="./categoria/Multifuncionales"
                                                            >Multifuncionales</a
                                                        >
                                                    </h3>
                                                    <a
                                                        class="read-more"
                                                        href="./categoria/Multifuncionales"
                                                        ><i
                                                            class="fas fa-long-arrow-alt-right"
                                                        ></i
                                                    ></a>
                                                </div>
                                            </div>
                                            <!-- Service Item End -->
                                        </div>
                                        <div class="">
                                            <!-- Service Item Start -->
                                            <div class="service-item">
                                                <div class="service-img">
                                                    <div class="shape-1"></div>
                                                    <div class="shape-2"></div>
                                                    <a class="image" href="./categoria/Consumibles"
                                                        ><img
                                                            src="assets/images/mobarak/multifuncionales.png"
                                                            alt=""
                                                    /></a>
                                                    <div
                                                        class="service-img-text text-center"
                                                    >
                                                        <p>
                                                            Existencia de
                                                            productos a color y
                                                            monocromo
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="service-content">
                                                    <h3 class="title">
                                                        <a href="./categoria/Consumibles"
                                                            >Consumibles</a
                                                        >
                                                    </h3>
                                                    <a
                                                        class="read-more"
                                                        href="./categoria/Consumibles"
                                                        ><i
                                                            class="fas fa-long-arrow-alt-right"
                                                        ></i
                                                    ></a>
                                                </div>
                                            </div>
                                            <!-- Service Item End -->
                                        </div>
                                    </div>

                                    <!-- Add Pagination -->
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                            <!-- Service-2 Content Wrap End -->
                    </div>
                    <!-- Service-2 Wrap End -->
                </div>
            </div>
            <!-- Service-2 End -->
            <!-- Team Start -->
            <div class="section team-section our-tem-section section-padding">
                <div class="container">
                    <!-- Team Wrap Start -->
                    <div class="team-wrap our-team-wrap">
                        <div class="section-title2 text-center">
                            <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["titulo-destacados"][0]; ?></h2>
                        </div>
                        <!-- Team Content Wrap Start -->
                        <div class="team-content-wrap">
                            <div class="row">
                                <?php
                                    for($i = 0; $i < count($PRODUCTOS_DICT); $i++) {
                                        $PRODUCTO = $PRODUCTOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"];
                                        echo '<div class="col-xl-3 col-lg-4 col-md-6">
                                                <div class="single-team">
                                                    <div class="team-img">
                                                        <a href="./producto/' . $PRODUCTO["PERMALINK"] . '"><img src="' . $global_public_repo . '/' . $PRODUCTO["IMAGEN"] . '" alt="' . $PRODUCTO["NOMBRE"] . '"></a>
                                                    </div>
                                                    <div class="team-content">
                                                        <h3 class="name">
                                                            <a href="./producto/' . $PRODUCTO["PERMALINK"] . '">
                                                                ' . $PRODUCTO["NOMBRE"] . '
                                                            </a>
                                                        </h3>
                                                        <span class="designation">' . $PRODUCTO["CATEGORIA"] . ' ' . strtolower($PRODUCTO["ETIQUETAS"]) . '</span>
                                                    </div>
                                                </div>
                                            </div>';
                                    }
                                ?>
                            </div>
                        </div>
                        <!-- Team Content Wrap End -->
                    </div>
                    <!-- Team Wrap End -->
                </div>
            </div>
            <!-- Team End -->
            <!-- Cta Start -->
            <div class="section cta-section mb-0">
                <div class="container">
                    <div class="cta-wrap" style="background-image: url(assets/images/mobarak/cta-bg.png);">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <!-- Cta Left Start -->
                                <div class="cta-left">
                                    <h2 class="title"><?php echo $SECCIONES["PRODUCTOS"]["titulo-comunicate"][0]; ?></h2>
                                </div>
                                <!-- Cta Left End -->
                            </div>
                            <div class="col-lg-6">
                                <!-- Cta Right Start -->
                                <div class="cta-right">
                                    <span class="number">+<?php echo $SECCIONES["CONTACTO"]["numero-telefono"][0]; ?></span>
                                    <a class="btn"  href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]); ?>" target="_blank">
                                        <?php echo $SECCIONES["PRODUCTOS"]["texto-boton"][0]; ?>
                                    </a>
                                </div>
                                <!-- Cta Right End -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Cta End -->
            