<style>
/*==============cambios extra=====================*/
    .contact-area::after{
        content: "";
        display: block;
        clear: both;
    }
    .menu__slide li{
        color: #9f9e9e;
    }
    .icons-dpto img{
        width: 55px;
        height: 55px;
    }
    .ser_img{
        border-radius: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .banner-four__slider .swiper-slide{
        height: 100%;
    }
    .v1{
        background-color: #474747;
    }
    .v2{
        background-color: #ffffff;
    }
    .service__image img{
        width: 100%;
    }
    .sw-depas{
        height: 100%;
        align-items: center;
    }
    .cont-slideD{
        height: 100%;
    }
    .grid-depas{
        max-width: 100%;
        height: 100%;
        margin-right: 0;
        margin-left: 0;
    }
    .title-depa{
        text-align: center;
    }
    .service__item{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .service__item h4{
        color: #b8b8b8;
        font-weight: 600;
    }
    .alinea-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .col-nosotros{
        display: flex;
        align-items: center;
    }
    .nosotros-desc p{
        font-size: 20px;
        line-height: 25px;
    }
    /*descrpcion en imagenes */
    .c-img-cerca{
        position: relative;
    }
    .desc-img{
        position: absolute;
        bottom: 0;
        width: 100%;
        background-color: rgba(0,0,0,0.6);
        padding: 9px;
    }
    .desc-text{
        color: #b8b8b8;
        text-align:center;
        font-style: italic;
    }

    /* dispositivos grandes */
    @media (min-width: 1025px) {
        /* area "cerca" */
        .text-cerca{
            display: flex; 
            align-items: center;
        }
        .funfact-four__left{
            margin: 0 auto;
        }
        /* area contacto */
        .contact-image{
            height: 100%; 
            display: flex; 
            align-items: center;
        }
        /*area departamentos */
        .banner-dptos-mb{
            display: none;
        }
    }
    
    /* Dispositvos moviles */
    @media (max-width: 1024px) {
        /*area cerca*/
        .images-cerca .col-sm-6{
            width: 50%;
        }
        .funfact-four__left{
            margin-right: 0;
            padding-right: 30px;
            padding-left: 30px;
            max-width: 100%;
            float: none;
        }
        .funfact-four__left .section-header{
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 auto;
        }
        .funfact-four__left .section-header h4{
            width: 100%;
            text-align: center;
        } 
        .funfact-four__left .section-header h2{
            width: 100%;
            text-align: center;
        }
        .section-header .btn-one{
            padding-left: 6px;
        }
        .nosotros-desc{
            padding: 0 10px;
        }
        .nosotros-desc p{
            width: 100%;
            font-size: 16px;
        }
        .desc-img{
            padding: 7px;
        }
        .desc-text{
            font-size: 12px;
            line-height: 15px;
        }
        /*area departamentos */
        .banner-four__wrp{
            display: none;
        }
        .banner-four__slider-prev{
            display: none;
        }
        .banner-four__slider-next{
            display: none;
        }
        .banner-dptos-mb .col-1 {
            display: flex;
            align-items: center;
        }
        .row-dptos{
            max-width: 100%;
            margin-right: 0;
            margin-left: 0;
        }
        .bg-plano-mb{
            max-width: 100%;
            border-radius: 10px;
            padding: 10px;
        }
        .bg-plano-mb img{
            width: 100%;
        }
        .num-depa{
            font-size: 25px;
            color: #ffffff;
            margin-bottom: 20px;
            text-align: center;
        }
        .cont-caract{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .cont-caract div{
            margin-top: 20px;
        }
        .cont-caract h4{
            font-size: 12px;
            color: #b8b8b8;
            font-weight: 500;
            width: 100%;
            text-align: center;
        }
        .cont-caract img{
            width: 30px;
            height: 30px;
        }
        .row-desc-dptos .col-6{
            padding-right: 0;
            padding-left: 0;
        }
        /*area nosotros */
        .imageLeftToRight{
            clip-path: none; 
        }
    }   

</style>

<!-- Mouse cursor area start here -->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>
<!-- Mouse cursor area end here -->

<main>
    <!-- Banner area start here -->
    <section class="banner-area mb-100">
        <div class="container">
            <div class="banner__image">
                <div class="swiper banner__slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="parallax-bg">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["carrusel-inicio-1"][0]; ?>" alt="image" data-swiper-parallax="300">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="parallax-bg">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["carrusel-inicio-2"][0]; ?>" alt="image" data-swiper-parallax="300">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="parallax-bg">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["carrusel-inicio-3"][0]; ?>" alt="image" data-swiper-parallax="300">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="banner__content light-area animated-content">
                    <div class="shape">
                        <img src="assets/images/shape/banner-one-shape.png" alt="shape">
                    </div>
                    <h4 class="mb-2" data-animation="fadeInLeft" data-duration="1s" data-delay=".1s" style="color: #B8B8B8;">CONOCE TU NUEVO HOGAR</h4>
                    <h1 data-animation="fadeInLeft" data-duration="1.5s" data-delay=".15s">En Palenque 272</h1>
                    <a class="btn-one mt-30" data-animation="fadeInLeft" data-duration="2s" data-delay=".2s" onclick="desplazarSeccion('sContacto')">Agenda una visita</a>
                </div>
                <div class="banner__slider-arry">
                    <button class="banner__arry-prev"><i class="fa-light fa-arrow-left-long"></i></button>
                    <button class="banner__arry-next"><i class="fa-light fa-arrow-right-long"></i></button>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner area end here -->

    <!-- Nosotros area start here -->
    <section class="about-area mb-100" id="sNosotros">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="about__image">
                        <figure class="wow imageLeftToRight gsap__parallax">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["nostros-imagen"][0]; ?>" alt="image">
                        </figure>
                    </div>
                </div>
                <div class="col-lg-6 col-nosotros">
                    <div class="nosotros-desc section-header">
                        <h4 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">SOBRE NOSOTROS</h4>
                        <h2 class="wow splt-txt" data-splitting="">Palenque 272</h2>
                        <p class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms"><?php echo $SECCIONES["Inicio"]["nostros-descripcion-1"][0]; ?>
                        </p>
                        <p class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms"><?php echo $SECCIONES["Inicio"]["nostros-descripcion-2"][0]; ?>
                        </p>
                        <p class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms"><?php echo $SECCIONES["Inicio"]["nostros-descripcion-3"][0]; ?>
                        </p>
                    </div>
                        
                </div>
            </div>
        </div>
    </section>
    <!-- Nosotros area end here -->

    <!-- Departamentos area start here -->
    <section class="banner-four-area light-area mb-100" id="sDepartamentos">
        <button class="banner-four__slider-prev"><i class="fa-light fa-arrow-left-long"></i></button>
        <button class="banner-four__slider-next"><i class="fa-light fa-arrow-right-long"></i></button>
        <div class="container">
            <!-- swiper vista escritorio -->
            <div class="banner-four__wrp">
                <div class="swiper banner-four__slider">
                    <div class="swiper-wrapper sw-depas">
                        <div class="swiper-slide">
                            <div class="container-fluid p-0 cont-slideD">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v1">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-1-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-1-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-1-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-1-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-1-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-1-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-1-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="container-fluid p-0">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v2">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-2-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-2-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-2-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-2-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-2-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-2-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-2-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="swiper-slide">
                            <div class="container-fluid p-0">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v1">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-3-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-3-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-3-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-3-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-3-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-3-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-3-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="container-fluid p-0">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v2">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-4-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-4-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-4-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-4-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-4-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-4-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-4-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="container-fluid p-0">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v1">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-5-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-5-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-5-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-5-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-5-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-5-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-5-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="container-fluid p-0">
                                <div class="row align-items-center g-5 grid-depas">
                                    <div class="col-lg-6">
                                        <div class="service__image ser_img v2">
                                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-6-imagen"][0]; ?>" alt="image">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="section-header mb-50">
                                            <h2 class="wow splt-txt text-white title-depa" data-splitting=""> <?php echo $SECCIONES["Inicio"]["departamento-6-nombre"][0]; ?> </h2>
                                        </div>
                                        <div class="row g-5">
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-6-habitantes"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-6-baños"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-6-superficie"][0]; ?><sup>2</sup></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-6-ubicacion"][0]; ?></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                                <div class="service__item">
                                                    <div class="icon icons-dpto">
                                                        <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                    </div>
                                                    <h4><?php echo $SECCIONES["Inicio"]["departamento-6-amenidades"][0]; ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- swiper vista movil -->
            <div class="row banner-dptos-mb">
                <div class="col-1" style="padding-right: 0;">
                    <button class="swDptos-btn-prev" style="width: 100%;"><i class="fa-light fa-arrow-left-long" style="color: #ffffff; width: 100%;"></i></button>
                </div>
                <div class="col-10">
                <div class="swiper sw-banner-dptos-mb">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-1-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v1">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-1-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-1-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-1-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-1-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-1-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-1-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-2-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v2">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-2-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-2-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-2-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-2-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-2-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-2-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-3-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v1">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-3-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-3-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-3-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-3-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-3-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-3-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-4-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v2">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-4-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-4-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-4-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-4-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-4-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-4-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-5-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v1">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-5-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-5-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-5-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-5-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-5-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-5-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="contenedor-sw-dptos-mb">
                                    <h2 class="num-depa"><?php echo $SECCIONES["Inicio"]["departamento-6-nombre"][0]; ?></h2>
                                    <div class="cont-row-dptos">
                                        <div class="row row-dptos align-items-center">
                                            <div class="col-8">
                                                <div class="bg-plano-mb v2">
                                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["departamento-6-imagen"][0]; ?>" alt="image">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="row row-desc-dptos">
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bed.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-6-habitantes"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-bath.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-6-baños"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-mts.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-6-superficie"][0]; ?><sup>2</sup></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-planta.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-6-ubicacion"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="cont-caract">
                                                            <div>
                                                            <img src="<?=$ref_rel;?>assets/images/iconos/icon-terraza.svg" alt="icon">
                                                            </div>
                                                            <h4><?php echo $SECCIONES["Inicio"]["departamento-6-amenidades"][0]; ?></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-1" style="padding-left: 0;">
                    <button class="swDptos-btn-next" style="width: 100%;"><i class="fa-light fa-arrow-right-long" style="color: #ffffff; width: 100%;"></i></button>
                </div>
            </div>
        </div>
    </section>
    <!-- Nosotros area end here -->

    <!-- Cerca area start here -->
    <section class="funfact-four-area mb-100">
            <div class="funfact-four__shape">
                <img src="assets/images/shape/funfact-four-shape-dark.png" alt="shape">
            </div>
            <div class="funfact-four__wrp">
                <div class="row g-5">
                    <div class="text-cerca col-lg-5">
                        <div class="funfact-four__left">
                            <div class="section-header">
                                <h4 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Tu vida en Palenque 272 </h4>
                                <h2 class="wow splt-txt" data-splitting=""><?php echo $SECCIONES["Inicio"]["cerca-titulo"][0]; ?></h2>
                                
                                <a class="btn-one mt-30 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms" onclick="desplazarSeccion('sContacto')">Agendar visita <i class="fa-light fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-2 images-cerca">
                            <div class="col-sm-6">
                                <div class="image c-img-cerca" style="width: 100%; height: 100%;">
                                    <img class="alinea-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["cerca-imagen-1"][0]; ?>" alt="image">
                                    <div class="desc-img">
                                        <p class="desc-text"><?php echo $SECCIONES["Inicio"]["cerca-imagen-1-leyenda"][0]; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="image c-img-cerca" style="width: 100%; height: 100%;">
                                    <img class="alinea-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["cerca-imagen-2"][0]; ?>" alt="image">
                                    <div class="desc-img">
                                        <p class="desc-text"><?php echo $SECCIONES["Inicio"]["cerca-imagen-2-leyenda"][0]; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="image c-img-cerca" style="width: 100%; height: 100%;">
                                    <img class="alinea-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["cerca-imagen-3"][0]; ?>" alt="image">
                                    <div class="desc-img">
                                        <p class="desc-text"><?php echo $SECCIONES["Inicio"]["cerca-imagen-3-leyenda"][0]; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="image c-img-cerca" style="width: 100%; height: 100%;">
                                    <img class="alinea-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["Inicio"]["cerca-imagen-4"][0]; ?>" alt="image">
                                    <div class="desc-img">
                                        <p class="desc-text"><?php echo $SECCIONES["Inicio"]["cerca-imagen-4-leyenda"][0]; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Cerca area end here -->

        <!-- Contact area start here -->
        <div id="vue-content">
            <section class="contact-area mb-100" id="sContacto">
                <div class="contact-image col-lg-7">
                    <div class="contact__image">
                        <figure class="gsap__parallax">
                            <img src="<?=$ref_rel;?>assets/images/seccionContact/Recamara_principal_Dep_101.jpg" alt="image">
                        </figure>
                    </div>
                </div>
                <div class="contact__wrp">
                    <div class="contact__form dark-area">
                        <div class="section-header mb-30">
                            <h4 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">CONTACTO</h4>
                            <h2 class="wow splt-txt" data-splitting="">Agenda tu cita</h2>
                        </div>
                        <form @submit="enviar_mensaje">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <input id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre">
                                </div>
                                <div class="col-sm-6">
                                    <input id="contact-email" type="email" name="email" ref="contactEmail" placeholder="e.j. kyoudaiarquitectos@gmail.com">
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <input id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555">
                                </div>
                            </div>
                            <textarea id="contact-message" class="mb-3" name="message" ref="contactMessage"
                            placeholder="Tu mensaje"></textarea>
                            <button class="submit">ENVIAR</button>
                        </form>
                    </div>
                    <div class="contact__item" style="background-color: black; border: #cda665 solid;">
                        <div class="inner-box">
                            <div class="icon mb-20">
                                <img src="assets/images/iconos/whatsapp1.svg" alt="icon" style="width: 35px; height: 35px;">
                            </div>
                            <div class="icon-two">
                                <img src="assets/images/iconos/whatsapp2.svg" alt="icon" style="width: 65px; height: 65px;">
                            </div>
                            <div>
                                <h6 class="mb-1">O si lo prefieres, puedes agendar por WhatsApp</h6>
                                <h3>55 4520 7114</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- Contact area end here -->

        <!-- Map Section-->
        <section class="mb-100">
            <iframe class="map w-100" 
                src="https://maps.google.com/maps?width=100%25&height=600&hl=es&q=C.%20Palenque%20272%2C%20Narvarte%20Oriente%2C%20Benito%20Ju%C3%A1rez%2C%2003023%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX&z=14&ie=UTF8&iwloc=B&output=embed">
            </iframe>
        </section>
	<!--End Map Section-->
</main>

<script>
    
    //botones del carrusel movil
    document.addEventListener('DOMContentLoaded', function () {
        const swiperDptosMb = new Swiper('.sw-banner-dptos-mb', {
            loop: true,
            slidesPerView: 1,
			effect: "slide",
			speed: 1000,
			autoplay: false,
            navigation: {
                nextEl: '.swDptos-btn-next',
                prevEl: '.swDptos-btn-prev',
            },
        });
    });
</script>