<?php
$usuario=$_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<link rel="stylesheet" href="assets/css/estilos.css">
<main>
<div id="app-popup">
<div id="popup-informativo" v-show="mostrarPopup" :class="{ mostrar: mostrarPopup }">
    <div class="popup-content">
      <button class="popup-close" @click="cerrarPopup"></button>
      <div class="popup-text">
        <h2>COMPRA RÁPIDA ¡AQUÍ!</h2>
        <p>
          Si deseas realizar la compra de un producto que <strong>no sea restringido por COFEPRIS</strong>, puedes hacerlo <strong>sin necesidad de registrarte</strong> en la página.
        </p>
        <span class="small-note" style="display: block; margin-top: 10px;">
          <a href="https://youtu.be/xWfP00WSJrg" target="_blank" style="text-decoration: none; color: #3182CE;">
            <i class="fas fa-play-circle"></i> Tutorial de compra sin registro
          </a>
        </span>
      </div>
      <div class="popup-video">
      <iframe src="https://www.loom.com/embed/685dc7332c8646fcb7b18926068893bd?sid=46535d4b-51af-4156-8579-d6cf7f45299b" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen ></iframe>
      </div>
    </div>
  </div>
</div>

            <!-- hero-area start -->
<section class="hero-area">
    <div class="hero-slider">
        <div class="slider-active">
            <div class="single-slider slider-height d-flex align-items-center" data-background="assets/img/slider/backcom.png" style="background-position-y: 5px; background-size: cover;">
                <div class="container" style="position: relative; top: -25px;">
                    <div class="row">
                        <div class="col-xl-9 col-lg-6">
                            <div class="hero-text mt-60">
                                <div class="hero-slider-caption">
                                    <h2 data-animation="fadeInUp" data-delay=".4s">COMPRAREACTIVOS</h2>
                                    <p data-animation="fadeInUp" data-delay=".6s">Donde la ciencia se encuentra con la inspiración</p>
                                </div>
                                <div class="hero-slider-btn">
                                    <a data-animation="fadeInUp" data-delay=".8s" href="login" class="c-btn bg-primary-red-ultra">Haz tu pedido aquí</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
            <!-- hero-area end -->

            <!-- banner-area-start -->
            <div class="banner-area banner-pb pt-30 pb-70 pl-55 pr-55">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/1-1.jpg" alt=""></a>
                                    <div class="banner-text">
                                        <span> </span>
                                        <h2 style="color: #fff;">Reactivos</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="fa-solid fa-cart-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/2.jpg" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Materias</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=",">Ver <i class="fa-solid fa-cart-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/3-1.jpg" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Soluciones</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="fa-solid fa-cart-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- banner-area-end -->

 <!-- product-area-start -->
 <div class="product-area pb-50">

                </div>
</div>
            <!-- product-area-end -->


            <!-- product-area-start -->
           <div class="product-area pb-70">
                <div class="container" id="vue-productos">
                    <div class="row mb-30">
                        <div class="col-xl-7 col-lg-7 col-md-7">
                            <div class="section-title mb-30">
                                <h2>Algunos de nuestros productos</h2>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5">
                            <div class="b-button shop-btn s-btn text-md-right mb-30">
                                <a href="tienda">Ver todos los productos <i class="fal fa-long-arrow-right"></i></a>
                             </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-3 col-lg-4 col-md-6" v-for="(producto, index) in list_productos" :key="index">
                            <div class="product-02-wrapper pos-rel text-center mb-30">
                                <div class="product-02-img pos-rel">
                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                        <img :src="producto.IMAGEN ? ruta_a_imagen(producto.IMAGEN) : '<?php echo $ref_rel;?>assets/img/icon/no-image.png'" alt="Imagen del producto">
                                    </a>
                                    <div class="product-action pb-10">
                                        <a class="action-btn" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})"><i class="fa-solid fa-cart-plus text-white"></i></a>
                                    </div>
                              </div>
                                <div class="product-text">
                                    <a class="btn text-white bg-primary-blue-ultra" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" style="border-radius: 20px;">+ Agregar</a>    
                                        <h4><a href="product-details.html" class="text-hover-red-ultra" style="font-size: 20px;">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                    <div>
                                        <h4><a>${{producto.PRECIO_REFERENCIA}}</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- product-area-end -->

            <!-- brand-area-start -->
            <div class="container" style="border-top: 2px solid #f4f4f4; padding-top: 50px">
                <div class="col-xl-6 col-lg-6 offset-lg-3 offset-xl-3">
                    <div class="section-title text-center mb-65">
                        <h2>Somos proveedores de</h2>
                    </div>
                </div>
            </div>
            <div class="brand-area pb-40">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-10 col-lg-10 col-md-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-12 mb-4">
                                    <div class="institution-item">
                                        <h4 class="institution-name">
                                            Instituto Politécnico Nacional
                                        </h4>
                                        <div class="institution-line"></div>
                                        <p class="institution-acronym">IPN</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-12 mb-4">
                                    <div class="institution-item">
                                        <h4 class="institution-name">
                                            Universidad Nacional Autónoma de México
                                        </h4>
                                        <div class="institution-line"></div>
                                        <p class="institution-acronym">UNAM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- brand-area-end -->

            <!-- features-area-start -->
            <div class="features-area pt-60 pb-30 grey-2-bg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/1-1.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>Descubre</h3>
                                        <p></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/2-1.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>Pregunta</h3>
                                        <p></a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/3-1.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>Cotiza gratis</h3>
                                        <p></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- features-area-end -->
</main>

