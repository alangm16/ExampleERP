<?php
$PRODUCTOS = file_get_contents($global_apiserver . '/public/ecommerce/buscar/', false, $context_post);
$PRODUCTOS = json_decode($PRODUCTOS, true)["data"];
echo "<script>
		let products = JSON.parse('" . json_encode($PRODUCTOS) . "');
	</script>";
?>

<style>
  /* ACOMODAR IMÁGENES DE PRODUCTOS CUANDO SEAN GRANDES */
    .thumb-img-product{
      height: 224px;
      object-fit: cover;
    }
    
    @media screen and (min-width: 1400px) {
        .thumb-img-product{
        height: 203px;
        object-fit: cover;
        }
    }
    @media screen and (min-width: 1200px) {
        .thumb-img-product{
        height: 166px;
        object-fit: cover;
        }
    }
    @media screen and (min-width: 992px) {
        .thumb-img-product{
        height: 195px;
        object-fit: cover;
        }
    }
    @media screen and (max-width: 767) {
        .swal-small {
            width: 50% !important;
            height: 15% !important;
        }
    }
    @media screen and (min-width: 768) {
        .swal-small {
            width: 32% !important;
            height: 30% !important;
        }
    }
    .reset-item-3{
      padding-left: 0px !important; 
      padding-right: 0 !important
    }
</style>

<!-- Banner Area Start-->
<section class="banner-area-2 d-flex justify-content-around" style="background-color: #faf7f2;">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-6 col-md-8 align-self-center">
                <div class="banner-inner">
                    <h3><?php echo $SECCIONES["INICIO"]["banner-texto-rojo"][0]; ?></h3>
                    <h1 class=""><?php echo $SECCIONES["INICIO"]["banner-titulo"][0]; ?></h1>
                    <p class="text-muted w-100">    
                        <?php echo $SECCIONES["INICIO"]["banner-texto"][0]; ?>
                    </p>
                    <a class="btn btn-secondary" href="shop.html"><?php echo $SECCIONES["INICIO"]["banner-boton"][0]; ?></a>
                </div>
            </div>
        </div>
    </div>
    <div class="banner-thumb">
        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["banner-imagen"][0]; ?>" alt="img" style="transform: translateX(-100px) scale(1.5);">
    </div>
</section>
<!-- Banner Area End -->

<!-- intro-contact Area Start-->
<section class="intro-contact-area pd-bottom-30">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="single-intro-contact-wrap">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["intro-contacto-imagen-1"][0]; ?>" alt="icon">
                    <h5><?php echo $SECCIONES["INICIO"]["intro-contacto-titulo-1"][0]; ?></h5>
                    <p><?php echo $SECCIONES["INICIO"]["intro-contacto-texto-1"][0]; ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single-intro-contact-wrap single-intro-contact-wrap-active">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["intro-contacto-imagen-2"][0]; ?>" alt="icon">
                    <h5><?php echo $SECCIONES["INICIO"]["intro-contacto-titulo-2"][0]; ?></h5>
                    <p><?php echo $SECCIONES["INICIO"]["intro-contacto-texto-2"][0]; ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single-intro-contact-wrap">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["intro-contacto-imagen-3"][0]; ?>" alt="icon">
                    <h5><?php echo $SECCIONES["INICIO"]["intro-contacto-titulo-3"][0]; ?></h5>
                    <p><?php echo $SECCIONES["INICIO"]["intro-contacto-texto-3"][0]; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- intro-contact Area End -->

<!-- about Area Start-->
<section class="about-area bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8" style="margin-bottom: -150px !important;">
                <div class="thumb mb-lg-0">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-1-imagen"][0]; ?>" alt="img" style="transform: translateY(-200px);">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-title text-lg-start text-center">
                    <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-texto-rojo"][0]; ?></h3>
                    <h2 class="title"><?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-titulo"][0]; ?></h2>
                    <p>
                        <?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-texto"][0]; ?>
                    </p>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="single-about-wrap style-2 fw-bold">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-imagen 1"][0]; ?>" alt="img">
                            <?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-texto 1"][0]; ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap style-2 fw-bold">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-imagen 2"][0]; ?>" alt="img">
                            <?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-texto 2"][0]; ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap style-2 fw-bold reset-item-3">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-imagen 3"][0]; ?>" alt="img">
                              <?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-texto 3"][0]; ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="single-about-wrap style-2 fw-bold">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-imagen 4"][0]; ?>" alt="img">
                            <?php echo $SECCIONES["INICIO"]["sobre-nosotros-1-mini-apartado-texto 4"][0]; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about Area End -->

<!-- product Area Start-->
<section class="product-area" id="vue-container" style="margin-top: 30px !important; padding-top: 30px !important;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="section-title text-center">
                    <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["productos-texto-rojo"][0]; ?></h3>
                    <h2 class="title"><?php echo $SECCIONES["INICIO"]["productos-titulo"][0]; ?></h2>
                </div>
            </div>
        </div>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-ramen" role="tabpanel" aria-labelledby="pills-ramen-tab">
                <div class="row justify-content-center">
                    <div class="col-xl-3 col-lg-4 col-md-6" v-for="(product, index) in products_filtered" :key="index">
                        <div class="single-item-wrap style-2">
                            <div class="thumb">
                                <img class="thumb-img-product" :src="global_public_repo + '/' + product.IMAGEN" alt="img">
                                <!-- <a class="fav-btn" href="#"><i class="ri-heart-fill"></i></a> -->
                            </div>
                            <div class="wrap-details">
                                <h5><a :href="'producto/' + product.PERMALINK">{{ product.NOMBRE }}</a></h5>
                                <!-- <h5>Categorias: {{ product.CATEGORIA }}</h5> -->
                                <!--div class="wrap-footer">
                                    <div class="rating">
                                        4.9
                                        <span class="rating-inner">
                                            <i class="ri-star-fill ps-0"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-half-line pe-0"></i>
                                        </span>
                                        (200)
                                    </div>
                                </div-->
                                <div class="btn-area">
                                    <h6 class="price">$ {{ product.PRECIO }}</h6>
                                    <a class="btn btn-secondary d-flex align-items-center justify-content-center" style="height: 50px; line-height: 25px;"  @click="addProductoCarrito(product)">Agregar al carrito <i class="ri-add-line"></i></a>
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
</section>
<!-- product Area End -->

<!-- about Area Start-->
<section class="about-area pd-top-30 pd-bottom-60" style="background-image: url(assets/img/home-2/about/bg.png); background-color: #FAF7F2;">
    <div class="container">
        <div class="row justify-content-around">
            <div class="col-xl-6 col-lg-6">
                <div class="about-default-thumb">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["sobre-nosotros-2-imagen"][0]; ?>" alt="img" style="transform: scaleX(-1);">
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-10 order-lg-first align-self-center">
                <div class="section-title text-lg-start text-center">
                    <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["sobre-nosotros-2-texto-rojo"][0]; ?></h3>
                    <h2 class="title col-xl-9"><?php echo $SECCIONES["INICIO"]["sobre-nosotros-2-titulo"][0]; ?></h2>
                    <p><?php echo $SECCIONES["INICIO"]["sobre-nosotros-2-texto"][0]; ?></p>
                    <a class="btn btn-secondary" href="menu-list.html"><?php echo $SECCIONES["INICIO"]["sobre-nosotros-2-boton"][0]; ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about Area End -->

<!-- testimonial Area Start-->
<section class="testimonial-area-2 pd-top-60 pd-bottom-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="testimonial-slider owl-carousel">
                    <div class="item">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="thumb">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["opiniones-imagen-1"][0]; ?>" alt="img">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12 align-self-center">
                                <div class="testimonial-wrap">
                                    <div class="section-title">
                                        <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["opiniones-texto-rojo-1"][0]; ?></h3>
                                        <h2 class="title"><?php echo $SECCIONES["INICIO"]["opiniones-titulo-1"][0]; ?></h2>
                                    </div>
                                    <p>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-texto-1"][0]; ?>
                                    </p>
                                    <h3>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-persona-1"][0]; ?>
                                    </h3>
                                    <h6><?php echo $SECCIONES["INICIO"]["opiniones-persona-rol-1"][0]; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="thumb">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["opiniones-imagen-2"][0]; ?>" alt="img">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12 align-self-center">
                                <div class="testimonial-wrap">
                                    <div class="section-title">
                                        <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["opiniones-texto-rojo-2"][0]; ?></h3>
                                        <h2 class="title"><?php echo $SECCIONES["INICIO"]["opiniones-titulo-1"][0]; ?></h2>
                                    </div>
                                    <p>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-texto-2"][0]; ?>
                                    </p>
                                    <h3>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-persona-2"][0]; ?>
                                    </h3>
                                    <h6><?php echo $SECCIONES["INICIO"]["opiniones-persona-rol-2"][0]; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="thumb">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["opiniones-imagen-3"][0]; ?>" alt="img">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-12 align-self-center">
                                <div class="testimonial-wrap">
                                    <div class="section-title">
                                        <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["opiniones-texto-rojo-3"][0]; ?></h3>
                                        <h2 class="title"><?php echo $SECCIONES["INICIO"]["opiniones-titulo-3"][0]; ?></h2>
                                    </div>
                                    <p>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-texto-3"][0]; ?>
                                    </p>
                                    <h3>
                                        <?php echo $SECCIONES["INICIO"]["opiniones-persona-3"][0]; ?>
                                    </h3>
                                    <h6><?php echo $SECCIONES["INICIO"]["opiniones-persona-rol-3"][0]; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial Area End -->

<!-- instagram Area Start-->
<section class="instagram-area pd-bottom-115">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-title text-center">
                    <h3 class="sub-title"><?php echo $SECCIONES["INICIO"]["galeria-texto-rojo"][0]; ?></h3>
                    <h2 class="title"><?php echo $SECCIONES["INICIO"]["galeria-titulo"][0]; ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="thumb">
                    <img class="" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["galeria-imagen-1"][0]; ?>" alt="img">
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="thumb">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["galeria-imagen-2"][0]; ?>" alt="img">
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 order-lg-first">
                <div class="thumb">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["galeria-imagen-3"][0]; ?>" alt="img">
                </div>
                <div class="thumb mb-lg-0">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["galeria-imagen-4"][0]; ?>" alt="img">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- instagram Area End -->