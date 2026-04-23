<section class="space-bottom-0">
    <div class="bg-gray-200 space-2 space-lg-0 bg-img-hero" style="background-image: url(<?php echo $ref_rel ?>assets/images/1920x588/img1.jpg);">
      <div class="container">
        <div class="js-slick-carousel u-slick" data-pagi-classes="text-center u-slick__pagination position-absolute right-0 left-0 mb-n8 mb-lg-4 bottom-0">
          <div class="js-slide">
            <div class="hero row min-height-588 align-items-center">
              <div class="col-lg-5 col-wd-4 mb-4 mb-lg-0">
                <div class="media-body mr-wd-4 align-self-center mb-4 mb-md-0">
                  <p class="hero__pretitle text-uppercase font-weight-bold text-gray-400 mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200">Nadie distribuye</p>
                  <h2 class="hero__title font-size-14 mb-4" data-scs-animation-in="fadeInUp" data-scs-animation-delay="300">
                    <span class="hero__title-line-1 font-weight-regular d-block">Libros del mes de</span>
                    <span class="hero__title-line-2 font-weight-bold d-block"><?php echo $SECCIONES["LANDING"]["mes"][0]; ?></span>
                  </h2>
                  <a href="#libros" class="btn btn-dark btn-wide rounded-0 hero__btn" data-scs-animation-in="fadeInLeft" data-scs-animation-delay="400">Ver más</a>
                </div>
              </div>
              <div class="col-lg-7 col-wd-8" data-scs-animation-in="fadeInRight" data-scs-animation-delay="500">
                <img class="img-fluid" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["img_principal"][0]; ?>" alt="image-description">
              </div>
            </div>
          </div>       
        </div>
      </div>
    </div>
  </section>
 
<section id="nosotros">
  <main id="content">
    <div class="mb-5 space-bottom-lg-3">
      <img class="img-fluid" src="<?php echo $ref_rel ?>assets/images/portadas/img5.jpg" alt="Image-Description">
      <div class="container">
        <div class="mb-lg-8">
          <div class="col-lg-9 mx-auto">
            <div class="bg-white mt-n10 mt-md-n13 pt-5 pt-lg-7 px-3 px-md-5 pl-xl-10 pr-xl-4">
              <div class="py-3 py-lg-7">
                <h6 class="font-weight-medium font-size-12 text-center my-1">¿Quiénes somos?</h6>
              </div>
              <div class="mb-4 pb-xl-1 ml-xl-4">
                <p class="font-size-2"><?php echo $SECCIONES["LANDING"]["nosotros"][0]; ?></p>
              </div>
              <div class="ml-xl-4">
                <div class="row">
                  <div class="col-md-6">
                    <h6 class="font-weight-medium font-size-4">Nuestra misión</h6>
                    <p class="font-size-2"><?php echo $SECCIONES["LANDING"]["mision"][0]; ?></p>
                  </div>
                  <div class="col-md-6">
                    <h6 class="font-weight-medium font-size-4">Nuestra visión</h6>
                    <p class="font-size-2"><?php echo $SECCIONES["LANDING"]["vision"][0]; ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="mb-5 mb-lg-10">
          <h6 class="font-weight-medium font-size-7 text-center mb-5 mb-lg-6">¿Por qué elegirnos?</h6>
          <ul class="list-unstyled my-0 list-features row d-md-flex justify-content-center">
            <li class="list-feature  mb-5 mb-lg-0 col-md-4 col-lg-3">
              <div class="media flex-column align-items-center align-items-md-center pr-xl-3">
                <div class="feature__icon font-size-14 text-primary text-lh-xs mb-3">
                  <i class="glyph-icon flaticon-credit"></i>
                </div>
                <div class="media-body text-center text-md-center">
                  <h4 class="feature__title font-size-3 text-dark"><?php echo $SECCIONES["LANDING"]["titulo-seccion-izquierda"][0]; ?></h4>
                  <p class="feature__subtitle m-0 text-dark"><?php echo $SECCIONES["LANDING"]["seccion-izquierda"][0]; ?></p>
                </div>
              </div>
            </li>
            <li class="list-feature  mb-5 mb-md-0 col-md-6 col-lg-3">
              <div class="media flex-column align-items-center align-items-md-center pr-xl-3">
                <div class="feature__icon font-size-14 text-primary text-lh-xs mb-3">
                  <i class="glyph-icon flaticon-warranty"></i>
                </div>
                <div class="media-body text-center text-md-center">
                  <h4 class="feature__title font-size-3 text-dark"><?php echo $SECCIONES["LANDING"]["titulo-seccion-central"][0]; ?></h4>
                  <p class="feature__subtitle m-0 text-dark"><?php echo $SECCIONES["LANDING"]["seccion-central"][0]; ?></p>
                </div>
              </div>
            </li>
            <li class="list-feature  mb-5 mb-md-0 col-md-6 col-lg-3">
              <div class="media flex-column align-items-center align-items-md-center pr-xl-3">
                <div class="feature__icon font-size-14 text-primary text-lh-xs mb-3">
                  <i class="glyph-icon flaticon-help"></i>
                </div>
                <div class="media-body text-center text-md-center">
                  <h4 class="feature__title font-size-3 text-dark"><?php echo $SECCIONES["LANDING"]["titulo-seccion-derecha"][0]; ?></h4>
                  <p class="feature__subtitle m-0 text-dark"><?php echo $SECCIONES["LANDING"]["seccion-derecha"][0]; ?></p>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </main>
</section>

<style>
/* Estilos personalizados para la sección de libros */
#libros .product-card {
  transition: all 0.3s ease;
  border: 1px solid #e8e8e8;
  border-radius: 8px;
  overflow: hidden;
  background: #fff;
  height: 100%;
  display: flex;
  flex-direction: column;
  /* Altura fija para todas las tarjetas */
  min-height: 580px;
  max-height: 580px;
}

#libros .product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
  border-color: #333;
}

#libros .product-image-wrapper {
  position: relative;
  overflow: hidden;
  background: #f8f8f8;
  padding: 20px;
  /* Altura fija para el contenedor de imagen */
  height: 320px;
  min-height: 320px;
  max-height: 320px;
  display: flex;
  align-items: center;
  justify-content: center;
}

#libros .product-image-wrapper::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.05) 100%);
  z-index: 1;
}

#libros .product-card:hover .product-image-wrapper img {
  transform: scale(1.08);
}

#libros .product-image-wrapper img {
  transition: transform 0.4s ease;
  position: relative;
  z-index: 2;
  /* Tamaño fijo para todas las imágenes */
  width: 100%;
  height: 100%;
  max-height: 280px;
  max-width: 200px;
  object-fit: contain;
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
}

#libros .badge-nuevo {
  position: absolute;
  top: 15px;
  right: 15px;
  background: #dc3545;
  color: white;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.5px;
  z-index: 3;
  text-transform: uppercase;
  box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
}

#libros .badge-sku {
  display: inline-block;
  background: #f8f9fa;
  color: #6c757d;
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.3px;
  text-transform: uppercase;
  border: 1px solid #e9ecef;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}

#libros .product-body {
  padding: 20px;
  background: white;
  display: flex;
  flex-direction: column;
  flex: 1;
}

#libros .product-title {
  font-size: 14px;
  font-weight: 600;
  line-height: 1.4;
  margin-bottom: 12px;
  /* Altura fija para el título - máximo 2 líneas */
  height: 40px;
  min-height: 40px;
  max-height: 40px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: color 0.3s ease;
}

#libros .product-card:hover .product-title a {
  color: #dc3545 !important;
}

#libros .product-price {
  font-size: 22px;
  font-weight: 700;
  color: #2d2d2d;
  margin-bottom: 16px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f0f0f0;
  /* Altura fija para el precio */
  height: 60px;
  min-height: 60px;
  display: flex;
  align-items: center;
}

#libros .btn-add-cart,
#libros .btn-login {
  transition: all 0.3s ease;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-size: 12px;
  padding: 12px 16px;
  border-radius: 4px;
  margin-top: auto;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

#libros .btn-add-cart:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

#libros .btn-login {
  border: 2px solid #333;
}

#libros .btn-login:hover {
  background: #333;
  color: white !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* Loader mejorado */
#libros .loading-container {
  padding: 80px 20px;
  text-align: center;
}

#libros .loading-spinner {
  width: 60px;
  height: 60px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #333;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 20px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

#libros .loading-text {
  font-size: 16px;
  color: #666;
  font-weight: 500;
}

/* Estado vacío mejorado */
#libros .empty-state {
  padding: 80px 20px;
  text-align: center;
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border-radius: 12px;
  border: 2px dashed #dee2e6;
}

#libros .empty-state i {
  color: #adb5bd;
  margin-bottom: 20px;
}

#libros .empty-state h4 {
  color: #495057;
  font-weight: 600;
  margin-bottom: 12px;
}

#libros .empty-state p {
  color: #6c757d;
  font-size: 15px;
}

/* Header de sección mejorado */
#libros header h2 {
  position: relative;
  display: inline-block;
}

#libros header h2::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 60px;
  height: 3px;
  background: #dc3545;
  border-radius: 2px;
}

#libros .btn-ver-todos {
  transition: all 0.3s ease;
  font-weight: 600;
  letter-spacing: 0.5px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

#libros .btn-ver-todos:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}

/* Flechas del carrusel */
#libros .slick-prev,
#libros .slick-next {
  z-index: 10;
  width: 45px;
  height: 45px;
}

#libros .slick-prev {
  left: -60px;
}

#libros .slick-next {
  right: -60px;
}

#libros .slick-prev:before,
#libros .slick-next:before {
  display: none;
}

#libros .u-slick__arrow-inner {
  width: 45px;
  height: 45px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: all 0.3s ease;
  border: 2px solid #f0f0f0;
  font-size: 16px;
  color: #333;
}

#libros .slick-prev:hover .u-slick__arrow-inner,
#libros .slick-next:hover .u-slick__arrow-inner {
  background: #333;
  color: white;
  transform: scale(1.1);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
}

/* Dots del carrusel para mobile */
#libros .slick-dots {
  bottom: -45px;
}

#libros .slick-dots li {
  margin: 0 5px;
}

#libros .slick-dots li button:before {
  font-size: 10px;
  color: #dee2e6;
  opacity: 1;
}

#libros .slick-dots li.slick-active button:before {
  color: #333;
  opacity: 1;
}

/* Fix para el contenedor del carrusel */
#libros .products.slick-initialized .slick-slide {
  display: flex;
  height: auto;
  align-items: stretch;
}

#libros .products.slick-initialized .slick-slide > div {
  display: flex;
  width: 100%;
}

#libros .product {
  display: flex;
  height: 100%;
}

/* Responsive - ocultar flechas en mobile */
@media (max-width: 1199px) {
  #libros .slick-prev,
  #libros .slick-next {
    display: none !important;
  }
}
</style>

<section class="space-bottom-3" id="libros">
    <div class="container" id="vue-inicio-productos" v-cloak>
      <header class="mb-5 d-md-flex justify-content-between align-items-center">
        <h2 class="font-size-10 mb-3 mb-md-0">Los últimos libros que llegaron</h2>
        <a :href="'<?php echo $ref_rel;?>libros'" class="btn btn-dark btn-ver-todos px-5 py-3 rounded-0">Ver todos los libros <i class="fas fa-arrow-right ml-2"></i></a>
      </header>

      <div v-if="cargando" class="loading-container">
        <div class="loading-spinner"></div>
        <p class="loading-text">Cargando los últimos libros...</p>
      </div>

      <div v-else>
        <div v-if="productos_nuevos.length === 0" class="empty-state">
          <i class="fas fa-book-open fa-4x mb-3"></i>
          <h4>No hay productos nuevos disponibles</h4>
          <p class="mb-0">Pronto agregaremos nuevos libros a nuestro catálogo</p>
        </div>

        <div v-else class="products">
          <div class="product px-2" v-for="producto in productos_nuevos" :key="producto.ID">
            <div class="product-card">
              <div class="product-image-wrapper">
                <span class="badge-nuevo">Nuevo</span>
                <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID" class="d-block">
                  <img :src="ruta_a_imagen(producto.IMAGEN)" class="img-fluid" :alt="producto.NOMBRE_PRODUCTO">
                </a>
              </div>

              <div class="product-body">
                <span v-if="producto.SKU" class="badge-sku mb-2 d-inline-block">{{ producto.SKU }}</span>

                <h2 class="product-title">
                  <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID" class="text-dark">{{ producto.NOMBRE_PRODUCTO }}</a>
                </h2>

                <div class="product-price">
                  ${{ formato_precio(producto.PRECIO_FINAL) }}
                </div>

                <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                <button @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" class="btn btn-dark btn-add-cart btn-block rounded-0">
                  <i class="fas fa-shopping-cart mr-2"></i> Agregar al carrito
                </button>
                <?php else: ?>
                <a href="<?php echo $ref_rel;?>login" class="btn btn-outline-dark btn-login btn-block rounded-0">
                  <i class="fas fa-user mr-2"></i> Inicia sesión para comprar
                </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>

<section class="space-bottom-3" id="librerias">
  <div class="container">
    <header class="d-md-flex justify-content-between align-items-center mb-8">
      <h2 class="font-size-10 mb-3 mb-md-0">Nuestras librerías</h2>
    </header>
    <ul class="row rows-cols-5 no-gutters authors list-unstyled js-slick-carousel u-slick" data-slides-show="5" data-arrows-classes="u-slick__arrow u-slick__arrow-centered--y" data-arrow-left-classes="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left ml-lg-n10" data-arrow-right-classes="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right mr-lg-n10" data-responsive="[{
                    &quot;breakpoint&quot;: 1025,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 3
                    }
                }, {
                    &quot;breakpoint&quot;: 992,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 2
                    }
                }, {
                    &quot;breakpoint&quot;: 768,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }, {
                    &quot;breakpoint&quot;: 554,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }]">
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/1.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-1"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-1"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-1"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/2.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-2"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-2"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-2"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/3.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-3"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-3"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-3"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/4.jpg" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-4"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-4"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-4"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/5.jpg" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-5"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-5"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-5"][0]; ?></h2>
          </div>
        </a>
      </li>
    </ul>
  </div>
  
</section>

<section class="space-bottom-3" id="libreriass">
  <div class="container">
    <ul class="row rows-cols-5 no-gutters authors list-unstyled js-slick-carousel u-slick" data-slides-show="5" data-arrows-classes="u-slick__arrow u-slick__arrow-centered--y" data-arrow-left-classes="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left ml-lg-n10" data-arrow-right-classes="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right mr-lg-n10" data-responsive="[{
                    &quot;breakpoint&quot;: 1025,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 3
                    }
                }, {
                    &quot;breakpoint&quot;: 992,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 2
                    }
                }, {
                    &quot;breakpoint&quot;: 768,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }, {
                    &quot;breakpoint&quot;: 554,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }]">
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/6.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-6"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-6"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-6"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/7.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-7"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-7"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-7"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/8.jpg" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-8"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-8"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-8"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/9.jpg" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-9"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-9"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-9"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/librerias/10.jpg" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-10"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-libreria-10"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
          <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-libreria-10"][0]; ?></h2>
          </div>
        </a>
      </li>
    </ul>
  </div>
  
</section>



<section class="space-bottom-3" id="editoriales">
  <div class="container">
    <header class="d-md-flex justify-content-between align-items-center mb-8">
      <h2 class="font-size-10 mb-3 mb-md-0">Nuestras editoriales</h2>
    </header>
    <ul class="row rows-cols-5 no-gutters authors list-unstyled js-slick-carousel u-slick" data-slides-show="5" data-arrows-classes="u-slick__arrow u-slick__arrow-centered--y" data-arrow-left-classes="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left ml-lg-n10" data-arrow-right-classes="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right mr-lg-n10" data-responsive="[{
                    &quot;breakpoint&quot;: 1025,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 3
                    }
                }, {
                    &quot;breakpoint&quot;: 992,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 2
                    }
                }, {
                    &quot;breakpoint&quot;: 768,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }, {
                    &quot;breakpoint&quot;: 554,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }]">
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/1.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-1"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-1"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-1"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/2.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-2"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-2"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-2"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/3.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-3"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-3"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-3"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/4.png" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-4"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-4"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">

          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-4"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/5.png" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-5"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-5"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-5"][0]; ?>
</h2>
          </div>
        </a>
      </li>
    </ul>
  </div>
  
</section>

<section class="space-bottom-3" id="editoriales2">
  <div class="container">
    <ul class="row rows-cols-5 no-gutters authors list-unstyled js-slick-carousel u-slick" data-slides-show="5" data-arrows-classes="u-slick__arrow u-slick__arrow-centered--y" data-arrow-left-classes="fas fa-chevron-left u-slick__arrow-inner u-slick__arrow-inner--left ml-lg-n10" data-arrow-right-classes="fas fa-chevron-right u-slick__arrow-inner u-slick__arrow-inner--right mr-lg-n10" data-responsive="[{
                    &quot;breakpoint&quot;: 1025,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 3
                    }
                }, {
                    &quot;breakpoint&quot;: 992,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 2
                    }
                }, {
                    &quot;breakpoint&quot;: 768,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }, {
                    &quot;breakpoint&quot;: 554,
                    &quot;settings&quot;: {
                        &quot;slidesToShow&quot;: 1
                    }
                }]">
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/6.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-6"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-6"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-6"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/7.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-7"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-7"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-7"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/8.png" class="mx-auto mb-5 d-block " alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-8"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-8"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-8"][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/9.png" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-9"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-9"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-9 "][0]; ?></h2>
          </div>
        </a>
      </li>
      <li class="author col">
        <a href="../others/authors-single.html" class="text-reset">
          <!-- <img src="<?php echo $ref_rel ?>assets/images/140x140/10.png" class="mx-auto mb-5 d-block" alt="image-description"> -->
          <img src="<?php echo !@file_get_contents($global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-10"][0]) ? 'https://upload.wikimedia.org/wikipedia/commons/a/a3/Image-not-found.png' : $global_public_repo . '/' . $SECCIONES["LANDING"]["portada-editorial-10"][0]; ?>" class="d-block mx-auto mb-5" alt="image-description">
          <div class="author__body text-center">
            <h2 class="author__name h6 mb-0"><?php echo $SECCIONES["LANDING"]["nombre-editorial-10"][0]; ?>
</h2>
          </div>
        </a>
      </li>
    </ul>
  </div>
</section>


<section id="contacto">
  <main id="content">
    <div class="py-3 py-lg-7">
      <h6 class="font-weight-medium font-size-15 text-center my-1">Contacto</h6>
    </div>
    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835253576489!2d144.95372995111143!3d-37.817327679652266!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sin!4v1581584770980!5m2!1sen!2sin" height="500" style="border:0; width:100%;" allowfullscreen></iframe> -->
    <div class="container">
      <div class="space-bottom-1 space-bottom-lg-2">
        <div class="pb-4">
          <div class="col-lg-8 mx-auto">
            <div class="bg-white mt-n10 mt-md-n13 pt-5 pt-lg-7 px-3 px-md-5 pl-xl-10 pr-xl-3">
              <div class="ml-xl-4">
                <div class="mb-4 mb-lg-7">
                  <h6 class="font-weight medium font-size-10 mb-4 mb-lg-7 text-center">Contáctanos</h6>
                </div>
                <div class="mb-5 mb-xl-9 pb-xl-1">
                  <h6 class="font-size-4 font-weight-medium">Redes sociales</h6>
                  <ul class="list-unstyled mb-0 d-flex">
                    <li class="btn pl-0">
                      <a class="link-black-100" href="#">
                        <span class="fab fa-instagram"></span>
                      </a>
                    </li>
                    <li class="btn">
                      <a class="link-black-100" href="#">
                        <span class="fab fa-facebook-f"></span>
                      </a>
                    </li>
                    <li class="btn">
                      <a class="link-black-100" href="#">
                        <span class="fab fa-youtube"></span>
                      </a>
                    </li>
                    <li class="btn">
                      <a class="link-black-100" href="#">
                        <span class="fab fa-twitter"></span>
                      </a>
                    </li>
                    <li class="btn">
                      <a class="link-black-100" href="#">
                        <span class="fab fa-pinterest"></span>
                      </a>
                    </li>
                  </ul>
                </div>
                <div>
                  <form class="js-validate" novalidate="novalidate">
                    <div class="row">
                      <div class="col-sm-6 mb-5">
                        <div class="js-form-message">
                          <label for="exampleFormControlInput1">Nombre</label>
                          <input id="exampleFormControlInput1" type="text" class="form-control rounded-0" name="name" aria-label="Jack Wayley" required data-error-class="u-has-error" data-msg="Please enter your name." data-success-class="u-has-success">
                        </div>
                      </div>
                      <div class="col-sm-6 mb-5">
                        <div class="js-form-message">
                          <label for="exampleFormControlInput2">Email</label>
                          <input id="exampleFormControlInput2" type="email" class="form-control rounded-0" name="email" aria-label="jackwayley@gmail.com" required data-msg="Please enter a valid email address." data-error-class="u-has-error" data-success-class="u-has-success">
                        </div>
                      </div>
                      <div class="col-sm-12 mb-5">
                        <div class="js-form-message">
                          <label for="exampleFormControlInput3">Asunto</label>
                          <input id="exampleFormControlInput3" type="email" class="form-control rounded-0" name="email" aria-label="jackwayley@gmail.com" required data-msg="Please enter a valid email address." data-error-class="u-has-error" data-success-class="u-has-success">
                        </div>
                      </div>
                      <div class="col-sm-12 mb-5">
                        <div class="js-form-message">
                          <div class="input-group ">
                            <label for="exampleFormControlInput4">Mensaje:</label>
                          </div>
                          <div>
                            <textarea id="exampleFormControlInput4" class="form-control rounded-0 pl-10 font-size-2 placeholder-color-3" cols="70" rows="7" style="resize: both;" name="text" placeholder="Escribe tu mensaje" aria-label="Hi there, I would like to ..." required data-msg="Please enter a reason." data-error-class="u-has-error" data-success-class="u-has-success"></textarea>
                          </div>
                        </div>
                      </div>
                      <div class="col d-flex justify-content-lg-center  align-items-center">
                        <button type="submit" class="btn btn-wide btn-dark text-white rounded-0 transition-3d-hover height-60">Enviar</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</section>