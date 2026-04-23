<!--Global token-->
<script>
  <?php echo 'var global_token = "' . $token . '";'; ?>
</script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Bangers&display=swap');


  html {
    /*scroll-behavior: smooth;*/
    overflow-x: hidden;
  }

  .home-three-area {
    padding-top: 15px;
  }

  .container-nosotros-text {
    display: grid;
    place-content: center;
    text-align: justify;
  }

  .container-nosotros-img {
    max-width: 100%;
    max-height: 100%;
    overflow: hidden;
  }

  .nosotros-img-item {
    width: 100%;
    height: auto;
    max-width: 100%;
    max-height: 100%;
    transform: scale(1.7);
  }

  .nosotros-img-item-2 {
    width: 100%;
    height: auto;
    max-width: 100%;
    max-height: 100%;
    transform: scale(2);
  }

  .gallery-block-one .inner-box {
    position: relative;
    display: block;
    overflow: hidden;
    margin-bottom: 30px;
  }

  .gallery-block-one .inner-box .image-box {
    position: relative;
    display: block;
    overflow: hidden;
    background-color: #001442;
  }

  .gallery-block-one .inner-box .image-box img {
    width: 100%;
    transition: all 500ms ease;
  }

  .gallery-block-one .inner-box:hover .image-box img {
    opacity: 0.4;
    transform: scale(1.05);
  }

  .gallery-block-one .inner-box .link {
    position: absolute;
    display: flex;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    text-align: center;
    left: 0px;
    top: 0px;
  }

  .gallery-block-one .inner-box .link a {
    position: relative;
    display: inline-block;
    font-size: 60px;
    line-height: 60px;
    color: #fff;
    font-weight: 400;
    transform: scale(0, 0);
  }

  .gallery-block-one .inner-box:hover .link a {
    transform: scale(1, 1);
  }

  .gallery-block-one .inner-box .link p {
    position: absolute;
    display: inline-block;
    color: #fff;
    text-shadow: 0 0 3px #000000;
    font-weight: bold;
    transform: scale(1, 1);
  }

  .gallery-block-one .inner-box:hover .link p {
    transform: scale(0, 0);
  }


  .important-list {
    font-size: 1rem !important;
    color: #ffffff !important;
    line-height: 2rem !important;
    padding-left: 30px !important;
    text-align: left !important;
  }

  .important-h {
    font-size: 2.1rem !important;
    color: #00d1f9 !important;
    margin-bottom: 0 !important;
    padding-bottom: 1.3rem !important;
  }

  .gallery-container {
    height: 30vh;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    object-position: center;
  }

  @media only screen and (max-height: 600px) {
    .gallery-container {
      height: 60vh;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      object-position: center;
    }

  }

  .dot>* {
    list-style-type: circle !important;
  }

  .mondepool-title {
    font-family: 'Bangers', cursive !important;
    text-align: center;
    font-size: 20px !important;
  }

  .nosotros-text-img-certified {
    position: relative;
    left: 60%;
    width: 60%;
    z-index: 1;
  }

  .container-nosotros-text-img-certified {
    display: block;
  }
</style>

<div class="home-three-area" id="inicio">
  <div class="home-three-slider owl-carousel owl-theme">
    <div class="home-three-item home-three-bg1" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-1"][0]; ?>);">
      <div class="container-fluid">
        <div class="container-max">
          <div class="home-three-content banner-content">
            <!-- <span>Pool Cleaning Services</span>
            <h1>Residential pool cleaning for your pool</h1>
            <div class="home-three-btn">
              <a href="#" class="default-btn default-bg-white">Get a Quote</a>
              <a href="#" class="default-btn active">Read More</a>
            </div> -->
          </div>
        </div>
      </div>
    </div>
    <div class="home-three-item home-three-bg2" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-2"][0]; ?>);">
      <div class="container-fluid">
        <div class="container-max">
          <div class="home-three-content banner-content">
          </div>
        </div>
      </div>
    </div>
    <div class="home-three-item home-three-bg3" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-3"][0]; ?>);">
      <div class="container-fluid">
        <div class="container-max-">
          <div class="home-three-content banner-content">
          </div>
        </div>
      </div>
    </div>
    <div class="home-three-item home-three-bg4" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-4"][0]; ?>);">
      <div class="container-fluid">
        <div class="container-max-">
          <div class="home-three-content banner-content">
          </div>
        </div>
      </div>
    </div>
    <div class="home-three-item home-three-bg5" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-5"][0]; ?>);">
      <div class="container-fluid">
        <div class="container-max-">
          <div class="home-three-content banner-content">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="customer-service-area pb-70" id="servicios">
  <div class="container">
    <div class="section-title text-center">
      <span><?php echo $SECCIONES["LANDING"]["servicio-titulo"][0]; ?></span>
      <h2><?php echo $SECCIONES["LANDING"]["servicio-subtitulo"][0]; ?></h2>
    </div>
    <div class="row">
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-1"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-1"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-2"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-2"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-3"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-3"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-4"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-4"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-5"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-5"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-6"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-6"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-7"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-7"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-8"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-8"][0]; ?></h3>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-sm-4 col-sm-6">
        <div class="customer-service-item">
          <img class="nosotros-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["servicio-imagen-9"][0]; ?>" alt="">
          <a href="#">
            <h3><?php echo $SECCIONES["LANDING"]["servicio-texto-9"][0]; ?></h3>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="customer-cotizar-area pb-70" id="cotizar">
  <!-- <div class="home-three-slider owl-carousel owl-theme"> -->
  <div class="home-three-item cotizar-bg cto" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["cotizar-imagen"][0]; ?>);">
    <div class=" container-fluid">
      <div class="container-max">
        <div class="home-three-content banner-content d-flex align-items-center justify-content-center">
          <a class="btn-cotizar" href="#" data-bs-toggle="modal" data-bs-target="#form-cotizar" style="color: #000;">
            <div class="boton-cotizar">
              <div class="borde-superior"></div>
              <span class="boton-cotizar-text">COTIZAR</span>
              <div class="borde-inferior"></div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- </div> -->
  <!-- Modal -->
  <div class="modal fade modal-custom" id="form-cotizar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel">Cotizar</h5>
        </div>
        <div class="modal-body modal-body-custom">
          <div class="custom-form">
            <form action="" class="formulario">
              <div class="row">
                <div class="col-12 custom-input">
                  <input type="text" id="txtEmail" placeholder="Email">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" id="txtNombre" placeholder="Nombre">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" id="txtApellidos" placeholder="Apellidos">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" id="txtNumero" placeholder="Teléfono">
                </div>
                <div class="col-12 custom-textarea">
                  <textarea name="" id="txtMensaje" placeholder="Mensaje"></textarea>
                </div>
                <div class="col-12 text-center custom-text">
                  <p class="info-basica">Información básica sobre Protección de Datos</p>
                  <p>Los datos proporcionados serán tratados por Monde Pool con la finalidad de gestionar, tramitar y dar respuesta a esta solicitud de información. Para ello necesitamos que marques la siguiente casilla para otorgar tu consentimiento.</p>
                </div>
                <div class="custom-input-checkbox">
                  <div class="row d-flex justify-content-center">
                    <div class="col-1 text-right"><input type="checkbox" name="" id="checkForm"></div>
                    <div class="col-9"><label for="" class="tc-label">Aceptar <span class="tc-text">Términos y Condiciones</span> de uso</label></div>
                  </div>
                </div>
                <div class="col-12 text-center custom-text">
                  <p>Recuerda que en cualquier momento puedes ejerces tus derechos de acceso, rectificación y eliminación de estos datos.</p>
                </div>
                <div class="col-12 custom-btn">
                  <button type="button" v-on:click="enviar_mensaje()">Enviar</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- <div class="about-area-two pb-70">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="about-content-two">
          <div class="section-title">
            <span>ABOUT pizi</span>
            <h2>Pool Service For The Entire Solution Regarding Pool</h2>
          </div>
          <div class="about-content-play">
            <div class="d-table">
              <div class="d-table-cell">
                <a href="https://www.youtube.com/watch?v=N-SBQaRsalE" class="play-on-btn">
                  <i class='bx bx-play'></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="about-right-content">
          <p>
          Pool Service provides exceptional pool maintenance pool cleaning and pool
          equipment repair for the Area! We are masters of the pool. We know that
          choosing a pool cleaning service
          </p>
          <img src="assets/img/about/2.jpg" alt="About Images">
          <div class="about-right-sedule">
            <ul>
              <li class="active">
                <i class="flaticon-diagonal-arrow"></i> We Are a Certified Technician Based Pool Service Company
              </li>
              <li>We Are Always Ready to Provide You Best Pool Services.
              </li>
              <li> We Have a Professional Technician Who Provides Service You.
              </li>
            </ul>
          </div>
          <div class="about-right-btn">
            <a href="" class="default-btn default-bg-black">CONTACT US</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="counter-area-two pb-100">
  <div class="container">
    <div class="counter-bg2 pt-100 pb-70">
      <div class="container">
        <div class="row">
          <div class="col-lg-3 col-sm-6">
            <div class="counter-single ml-60">
              <h2>20</h2>
              <div class="counter-conten">
                <span class="counter-text-color">Finished </span>
                <p class="counter-text-color">Project </p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="counter-single">
            <h2>98</h2>
              <div class="counter-conten">
                <span class="counter-text-color">Happy Client's</span>
                <p class="counter-text-color">Around world</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="counter-single">
              <h2>56</h2>
              <div class="counter-conten">
                <span class="counter-text-color">Poject Awards</span>
                <p class="counter-text-color">COMPLETED</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="counter-single">
              <h2>90</h2>
              <div class="counter-conten">
                <span class="counter-text-color">CUSTOMER</span>
                <p class="counter-text-color"> WORLDWIDE</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="counter-bg-img">
    <img src="assets/img/about/bg-img.png" alt="Images">
  </div>
</div> -->

<br id="nosotros">
<div class="customer-about-area pb-70 mt-5">
  <div class="container">
    <div class="section-title text-center mb-4">
      <!-- <span>NESTROS SERVICIOS</span> -->
      <h2>NOSOTROS</h2>
      <br>
    </div>
    <div class="row mb-3 mt-4">
      <div class="col-xl-6 col-lg-7 mt-2 container-nosotros-text">
        <p class="nosotros-text"><?php echo $SECCIONES["LANDING"]["nosotros-texto-1"][0]; ?></p>
      </div>
      <div class="col-xl-6 col-lg-5 container-nosotros-img">
        <img class="nosotros-img-item" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["nosotros-imagen-1"][0]; ?>" alt="">
      </div>
    </div>
    <div class="row nosotros-two">
      <div class="col-xl-6 col-lg-5 container-nosotros-img">
        <img class="nosotros-img-item-2" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["nosotros-imagen-2"][0]; ?>" alt="">
      </div>
      <div class="col-xl-6 col-lg-7 mt-2 container-nosotros-text">
        <p class="nosotros-text"><?php echo $SECCIONES["LANDING"]["nosotros-texto-2"][0]; ?></p>
        <div class="container-nosotros-text-img-certified">
          <img class="nosotros-text-img-certified" src="assets/img/EQUIPO-DE-BOMBEO-CERTIFIED.png" alt="">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="customer-cotizar-area pb-70" id="proyectos">
  <!-- <div class="home-three-slider owl-carousel owl-theme"> -->
  <div class="home-three-item cotizar-bg cto" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["proyectos-imagen-1"][0]; ?>);">
    <div class=" container-fluid">
      <div class="container-max">
        <div class="home-three-content banner-content d-flex align-items-center justify-content-center">
          <a class="btn-cotizar" href="#" style="color: #000;">
            <!-- AGREGAR (data-bs-toggle="modal" data-bs-target="#form-proyectos)" en la etiqueta a para mostrar modal-->
            <div class="boton-cotizar">
              <div class="borde-superior"></div>
              <span class="boton-cotizar-text">PROYECTOS</span>
              <div class="borde-inferior"></div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- </div> -->
  <!-- Modal -->
  <div class="modal fade modal-custom" id="form-proyectos" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel">Proyectos</h5>
        </div>
        <div class="modal-body modal-body-custom">
          <div class="custom-form">
            <form action="" class="formulario">
              <div class="row">
                <div class="col-12 custom-input">
                  <input type="text" placeholder="Email">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" placeholder="Nombre">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" placeholder="Apellidos">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" placeholder="Teléfono">
                </div>
                <div class="col-12 custom-input">
                  <input type="text" placeholder="Asunto">
                </div>
                <div class="col-12 custom-textarea">
                  <textarea name="" id="" placeholder="Mensaje"></textarea>
                </div>
                <div class="col-12 text-center custom-text">
                  <p class="info-basica">Información básica sobre Protección de Datos</p>
                  <p>Los datos proporcionados serán tratados por Monde Pool con la finalidad de gestionar, tramitar y dar respuesta a esta solicitud de información. Para ello necesitamos que marques la siguiente casilla para otorgar tu consentimiento.</p>
                </div>
                <div class="custom-input-checkbox">
                  <div class="row d-flex justify-content-center">
                    <div class="col-1 text-right"><input type="checkbox" name="" id=""></div>
                    <div class="col-9"><label for="" class="tc-label">Aceptar <span class="tc-text">Términos y Condiciones</span> de uso</label></div>
                  </div>
                </div>
                <div class="col-12 text-center custom-text">
                  <p>Recuerda que en cualquier momento puedes ejerces tus derechos de acceso, rectificación y eliminación de estos datos.</p>
                </div>
                <div class="col-12 custom-btn">
                  <button type="submit">Enviar</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal gallery -->
<section class="">
  <!-- Section: Images -->
  <section class="mx-4">
    <div class="row mb-4">
      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-1"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-1"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-1"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-2"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-2"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-2"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-3"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-3"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-3"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-4"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-4"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-4"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-5"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-5"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-5"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>


      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-6"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-6"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-6"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>


      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-7"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-7"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-7"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>


      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-8"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-8"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-8"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="row pb-70 d-flex justify-content-center align-items-center">
      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-9"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-9"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-9"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-12">
        <div class="gallery-block-one">
          <div class="inner-box">
            <figure class="image-box gallery-container"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["galeria-imagen-10"][0]; ?>" class="gallery-image" alt=""></figure>
            <div class="link">
              <p>Toca aquí <span class="fal fa-hand-point-up" style="position: absolute; left: 105px; top: -12px;"></span></p>
              <a>
                <h2 class="important-h mondepool-title"><?php echo $SECCIONES["LANDING"]["galeria-titulo-texto-10"][0]; ?></h2>
                <ul class="important-list dot">
                  <li><?php echo $SECCIONES["LANDING"]["galeria-texto-10"][0]; ?></li>
                </ul>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Section: Images -->

  <!-- Section: Modals -->
  <div class="modal fade modal-custom" id="img-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-1"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-2"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-3"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-4"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-5" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-5"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-6" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-6"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-7" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-7"][0]; ?> </h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-8" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-8"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-9" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-9"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-custom" id="img-10" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header modal-header-custom d-flex flex-column pt-3 pb-4">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          <h5 class="modal-title" id="staticBackdropLabel"><?php echo $SECCIONES["LANDING"]["galeria-texto-10"][0]; ?></h5>
        </div>
      </div>
    </div>
  </div>
  <!-- Section: Modals -->
</section>
<!-- Modal gallery -->

<!-- <section class="facility-area pt-100 pb-70">
  <div class="container">
    <div class="section-title text-center">
      <span>OUR SERVICES</span>
      <h2>Facilities & Services</h2>
      <p class="margin-auto">
      Get awesome provides exceptional pool maintenance pool
      cleaning and pool equipment repair for the Area!
      </p>
    </div>
    <div class="row pt-45">
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-swimming-pool"></i>
              </div>
              <div class="facility-content">
                <h3>Residential Pool Services</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                  <i class="flaticon-diagonal-arrow"></i>
                  READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-lounger"></i>
              </div>
              <div class="facility-content">
                <h3>COMMERCIAL POOL SERVICE</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                <i class="flaticon-diagonal-arrow"></i>
                READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-swimming-pool-1"></i>
              </div>
              <div class="facility-content">
                <h3>Weekly Pool Cleaning Service</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                <i class="flaticon-diagonal-arrow"></i>
                READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-woodland"></i>
              </div>
              <div class="facility-content">
                <h3>Seasonal Service Pool Service</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                <i class="flaticon-diagonal-arrow"></i>
                READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-south-america"></i>
              </div>
              <div class="facility-content">
                <h3>Pool Tile Cleaning Service</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                <i class="flaticon-diagonal-arrow"></i>
                READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="facility-item">
          <ul>
            <li>
              <div class="facility-icon">
                <i class="flaticon-bed"></i>
              </div>
              <div class="facility-content">
                <h3>Spa & Hot Tub Cleaning Service</h3>
                <p>Pool ipsum dolor sit ametcompounut labore et doloregnam auaerat </p>
                <a href="#" class="facility-more">
                <i class="flaticon-diagonal-arrow"></i>
                READ MORE
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- <div class="offer-area-two pt-100 pb-70">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="offer-item-two">
          <div class="section-title">
            <span>OUR OFFER</span>
            <h2>Start Pool Cleaning Services with reasonable price no hidden cost</h2>
          </div>
          <img src="assets/img/offer/2.jpg" alt="Images">
        </div>
      </div>
      <div class="col-lg-5">
        <div class="offer-item-right">
          <p>
          Swimmers race provides exceptional pool mainenance pool cleaning
          and poolent repair for the Area! We are masters of the pool.
          We know that choosing a pool
          </p>
          <div class="offer-rate-two">
            <h3>Starting at <span>$56.00</span>/Montly</h3>
            <a href="#" class="offer-claime">
            <i class="flaticon-diagonal-arrow"></i>
            Claim now
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <section class="maintenance-area pt-100 pb-70">
  <div class="container">
    <div class="maintenance-text">
      <div class="section-title text-center">
        <span>SUPPORT</span>
        <h2 class="margin-auto">POOL MAINTENANCE</h2>
        <p class="margin-auto">management provides exceptional pool maintenance pool cleaning and pool equipment repair for the Area!</p>
        <p class="margin-auto">Repairs <a href="#">Maintenance</a></p>
      </div>
    </div>
    <div class="row pt-45">
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            Premier Pool Service Can
            Change The Sand Your Sand Filter
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            Remove Unsightly Brown Stains
            From Your Pool With Our Acid
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            Need Your Pool Filter Repaired
            To Change With Professional
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            Premier Pool Service Can
            Inspect & Clean Your Pool Filter
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            We Install & Service Salt Cell
            Chlorine Systems
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="maintenance-item">
          <i class="flaticon-diagonal-arrow"></i>
          <div class="maintenance-content">
            <h3>
            Premier Pool Service Can Blow
            Out Your Plumbing Lines
            </h3>
          </div>
        </div>
      </div>
      <div class="col-lg-12 text-center">
        <div class="maintenance-more">
          <a href="#"><i class="flaticon-diagonal-arrow"></i> MORE MAINTENANCE</a>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- <div class="management-home-two pt-100">
  <div class="container">
    <div class="management-title">
      <div class="section-title text-center">
        <span>OTHER MANAGEMENT</span>
        <h2>TEST OF THE SERVICES WE WOULD LIKE TO OFFER YOU </h2>
        <p>Management provides exceptional pool maintenance pool cleaning and pool
        equipment repair for the Area! We are masters of the pool. We know that
        choosing a pool cleaning service
        </p>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="management-slider owl-carousel owl-theme pt-45">
      <div class="management-item">
        <div class="management-img">
          <img src="assets/img/management/1.jpg" alt="Images">
          <div class="management-content">
            <span>POOL</span>
            <h3>
            GET POOL AUTOMATION SERVICE
            YOU’ARE FORTUNATE ENOUGH
            </h3>
            <p>Plying dolor sit amet conseetur diisci velit sed quia non nuam eius modi tempora</p>
          </div>
        </div>
      </div>
      <div class="management-item">
        <div class="management-img">
          <img src="assets/img/management/2.jpg" alt="Images">
          <div class="management-content">
            <span>EQUIPMENT</span>
            <h3>
            Creating pool eqipment service
            easy to consuption
            </h3>
            <p>Plying dolor sit amet conseetur diisci velit sed quia non nuam eius modi tempora</p>
          </div>
        </div>
      </div>
      <div class="management-item">
        <div class="management-img">
          <img src="assets/img/management/3.jpg" alt="Images">
          <div class="management-content">
            <span>CLEANING</span>
            <h3>
            GET POOL AUTOMATION SERVICE
            YOU’ARE FORTUNATE ENOUGH
            </h3>
            <p>Plying dolor sit amet conseetur diisci velit sed quia non nuam eius modi tempora</p>
          </div>
        </div>
      </div>
      <div class="management-item">
        <div class="management-img">
          <img src="assets/img/management/4.jpg" alt="Images">
          <div class="management-content">
            <span>POOL</span>
            <h3>
            GET POOL AUTOMATION SERVICE
            YOU’ARE FORTUNATE ENOUGH
            </h3>
            <p>Plying dolor sit amet conseetur diisci velit sed quia non nuam eius modi tempora</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="technician-area pt-100">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="technician-img technician-relative">
          <img src="assets/img/2.jpg" alt="Images">
          <div class="technician-top">
            <h3>CARRER OPPORTUNITIES</h3>
            <a href="#" class="join-btn">Join now</a>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="technician-item">
          <span>BUY GUNSTUFF</span>
          <h2>OUR GOAL TO GIVE YOU THE SAME TECHNICIAN ON THE SAME DAY</h2>
          <ul>
            <li>
              <i class='bx bx-check'></i>
              Technicians are clean cut and always in uniform
            </li>
            <li>
              <i class='bx bx-check'></i>
              Trucks are clearly marked and all vehicles are commercially
            </li>
            <li>
              <i class='bx bx-check'></i>
              Reports on your pool If you suspect equipment suspect a problem
            </li>
            <li>
              <i class='bx bx-check'></i>
              We handle ALL hazardous chemicals for you
            </li>
            <li>
              <i class='bx bx-check'></i>
              We are safe water condition experts
            </li>
            <li>
              <i class='bx bx-check'></i>
              Technicians are CPO licensed with chemical knowledge
            </li>
          </ul>
          <div class="technician-btn">
            <a href="#" class="default-btn default-bg-black">JOIN NOW</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="service-payment service-payment-pb">
  <div class="container">
    <div class="service-paymen-bg">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6">
          <div class="service-payment-text">
            <h2>
            GET FREE ESTIMATE FOR YOUR POOL
            SERVICE PAYMENT CALCULATION
            </h2>
          </div>
        </div>
        <div class="col-lg-6 col-md-6">
          <div class="service-payment-btn">
            <a href="#" class="sr-get-btn">GET FREE ESTIMATE</a>
            <a href="#" class="sr-cal-btn">CALCULATOR</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <section class="project-area-two pb-70">
  <div class="container">
    <div class="section-title text-center">
      <span>PROJECTS</span>
      <h2 class="margin-auto">Latest Case Studies</h2>
      <p class="margin-auto">Project provides exceptional pool maintenance pool cleaning and pool equipment repair for the Area!</p>
    </div>
    <div class="row pt-45">
      <div class="col-lg-4 col-sm-6">
        <div class="project-card project-mb">
          <div class="project-card-img">
            <a href="projects.html">
              <img src="assets/img/project/1.jpg" alt="Project Images">
            </a>
            <div class="project-content project-content-toper">
              <span>CLEANING</span>
              <a href="projects.html"><h3>100% PURE POOL CLEANING</h3></a>
              <a href="projects.html" class="view-more-btn"><i class="flaticon-diagonal-arrow"></i>VIEW PROJECT</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6">
        <div class="project-card project-mb">
          <div class="project-card-img">
            <a href="projects.html">
              <img src="assets/img/project/2.jpg" alt="Project Images">
            </a>
            <div class="project-content active project-content-toper">
              <span>WASHING</span>
              <a href="projects.html"><h3>POOL WASHING SERVICES</h3></a>
              <a href="projects.html" class="view-more-btn"><i class="flaticon-diagonal-arrow"></i>VIEW PROJECT</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6 offset-lg-0 offset-sm-3">
        <div class="project-card project-mb">
          <div class="project-card-img">
            <a href="projects.html">
              <img src="assets/img/project/3.jpg" alt="Project Images">
            </a>
            <div class="project-content project-content-toper">
              <span>Pipe</span>
              <a href="projects.html"><h3>UNDEARABLE PIPE CLEANING</h3></a>
              <a href="projects.html" class="view-more-btn">
                <i class="flaticon-diagonal-arrow"></i>
                VIEW PROJECT
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- <div class="team-area pt-100 pb-70">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <a href="team.html"><img src="assets/img/team/1.jpg" alt="Team Images"></a>
          <div class="team-content">
            <a href="team.html"><h3>JEMS ANDERSON</h3></a>
            <span>Head of pizi</span>
            <div class="team-right">
              <img src="assets/img/team/logo-bg.png" class="team-logo1" alt="Images">
              <img src="assets/img/team/logo-bg2.png" class="team-logo2" alt="Images">
            </div>
          </div>
          <ul class="team-social">
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-facebook'></i>
              </a>
            </li>
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-twitter'></i>
              </a>
            </li>
            <li>
              <a class="color-red" href="#" target="_blank">
              <i class='bx bxl-pinterest-alt'></i>
              </a>
            </li>
            <li>
              <a class="color-dark-red" href="#" target="_blank">
              <i class='bx bxl-youtube'></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <a href="team.html"><img src="assets/img/team/2.jpg" alt="Team Images"></a>
          <div class="team-content">
            <a href="team.html">
              <h3>KILIN WARD</h3>
            </a>
            <span>Manager at pizi</span>
            <div class="team-right">
              <img src="assets/img/team/logo-bg.png" class="team-logo1" alt="Images">
              <img src="assets/img/team/logo-bg2.png" class="team-logo2" alt="Images">
            </div>
          </div>
          <ul class="team-social">
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-facebook'></i>
              </a>
            </li>
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-twitter'></i>
              </a>
            </li>
            <li>
              <a class="color-red" href="#" target="_blank">
              <i class='bx bxl-pinterest-alt'></i>
              </a>
            </li>
            <li>
              <a class="color-dark-red" href="#" target="_blank">
              <i class='bx bxl-youtube'></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <a href="team.html">
            <img src="assets/img/team/3.jpg" alt="Team Images">
          </a>
          <div class="team-content">
            <a href="team.html">
              <h3>ENDON JEMS</h3>
            </a>
            <span>Service Manager</span>
            <div class="team-right">
              <img src="assets/img/team/logo-bg.png" class="team-logo1" alt="Images">
              <img src="assets/img/team/logo-bg2.png" class="team-logo2" alt="Images">
            </div>
          </div>
          <ul class="team-social">
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-facebook'></i>
              </a>
            </li>
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-twitter'></i>
              </a>
            </li>
            <li>
              <a class="color-red" href="#" target="_blank">
              <i class='bx bxl-pinterest-alt'></i>
              </a>
            </li>
            <li>
              <a class="color-dark-red" href="#" target="_blank">
              <i class='bx bxl-youtube'></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <a href="team.html">
            <img src="assets/img/team/4.jpg" alt="Team Images">
          </a>
          <div class="team-content">
            <a href="team.html"><h3>WALID DON</h3></a>
            <span>Area Maintenance</span>
            <div class="team-right">
              <img src="assets/img/team/logo-bg.png" class="team-logo1" alt="Images">
              <img src="assets/img/team/logo-bg2.png" class="team-logo2" alt="Images">
            </div>
          </div>
          <ul class="team-social">
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-facebook'></i>
              </a>
            </li>
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-twitter'></i>
              </a>
            </li>
            <li>
              <a class="color-red" href="#" target="_blank">
              <i class='bx bxl-pinterest-alt'></i>
              </a>
            </li>
            <li>
              <a class="color-dark-red" href="#" target="_blank">
              <i class='bx bxl-youtube'></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <a href="team.html">
            <img src="assets/img/team/5.jpg" alt="Team Images">
          </a>
          <div class="team-content">
            <a href="team.html"><h3>LUIS PULIN</h3></a>
            <span>Special Support</span>
            <div class="team-right">
              <img src="assets/img/team/logo-bg.png" class="team-logo1" alt="Images">
              <img src="assets/img/team/logo-bg2.png" class="team-logo2" alt="Images">
            </div>
          </div>
          <ul class="team-social">
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-facebook'></i>
              </a>
            </li>
            <li>
              <a class="color-blue" href="#" target="_blank">
              <i class='bx bxl-twitter'></i>
              </a>
            </li>
            <li>
              <a class="color-red" href="#" target="_blank">
              <i class='bx bxl-pinterest-alt'></i>
              </a>
            </li>
            <li>
              <a class="color-dark-red" href="#" target="_blank">
              <i class='bx bxl-youtube'></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-title">
          <div class="section-title">
            <span>TEAM MEMBERS</span>
            <h2>OUR TEAM MEMBERS IF WANT PLEASE JOIN</h2>
          </div>
          <a href="team.html" class="default-btn default-bg-black">JOIN NOW</a>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="brand-area-two pb-100">
  <div class="container">
    <div class="brand-slider-two container-max owl-carousel owl-theme">
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b1.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand1.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b2.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand2.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b3.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand3.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b4.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand4.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b5.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand5.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
      <div class="brand-item-two">
        <a href="#">
        <img src="assets/img/brand/b1.png" class="brand-item-logo1" alt="Brand Images">
        <img src="assets/img/brand/brand1.png" class="brand-item-logo2" alt="Brand Images">
        </a>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="price-area-two bg-section ptb-100">
  <div class="container">
    <div class="section-title text-center">
      <span>PRICING</span>
      <h2 class="margin-auto color-title-blue">AFFORDABLE PRICING PLAN</h2>
    </div>
    <div class="row pt-45">
      <div class="col-lg-4 col-md-6">
        <div class="price-card ">
          <div class="price-card-title">
            <h3>SALT WATER SERVICE</h3>
            <h2><span>$</span>45</h2>
            <p>Month with camical</p>
          </div>
          <ul>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              PRESSURE TESTING LINES
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK DETECTION & SONIC
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              AUTOMATIC CLEANERS
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK LINES UNDERGROUND
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LANDSCAPE DESIGN
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              HEATER AND VENTING
              <i class="flaticon-info list-right"></i>
            </li>
          </ul>
          <div class="price-btn">
            <a href="#" class="default-btn default-bg-black">START PAKAGE</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="price-card active">
          <div class="price-card-title">
            <h3>FULL POOL SERVICES</h3>
            <h2><span>$</span>75</h2>
            <p>Month with camical</p>
          </div>
          <ul>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              PRESSURE TESTING LINES
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK DETECTION & SONIC
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              AUTOMATIC CLEANERS
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK LINES UNDERGROUND
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LANDSCAPE DESIGN
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              HEATER AND VENTING
              <i class="flaticon-info list-right"></i>
            </li>
          </ul>
          <div class="price-btn">
            <a href="#" class="default-btn default-bg-black">START PAKAGE</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
        <div class="price-card">
          <div class="price-card-title">
            <h3>CHEMICAL ONLY</h3>
            <h2><span>$</span>60</h2>
            <p>Month with camical</p>
          </div>
          <ul>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              PRESSURE TESTING LINES
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK DETECTION & SONIC
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              AUTOMATIC CLEANERS
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LEAK LINES UNDERGROUND
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              LANDSCAPE DESIGN
              <i class="flaticon-info list-right"></i>
            </li>
            <li>
              <i class="flaticon-curve-arrow list-left"></i>
              HEATER AND VENTING
              <i class="flaticon-info list-right"></i>
            </li>
          </ul>
          <div class="price-btn">
            <a href="#" class="default-btn default-bg-black">START PAKAGE</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <div class="client-area ptb-100">
  <div class="container">
    <div class="section-title text-center">
      <span>FEEDBACKS</span>
      <h2 class="margin-auto color-title-blue">WHAT’S CLIENTS SAYING</h2>
    </div>
    <div class="client-slider owl-carousel owl-theme">
      <div class="client-item">
        <div class="client-img">
          <img src="assets/img/testimonial/t-1.png" alt="Testimonial Images">
        </div>
        <div class="client-text">
          <h3>David McLean</h3>
          <span>CEO Manager At Fly</span>
        </div>
        <div class="content">
          <p>I chose pizi because of their value and incredible Superior customer service the really awesome An organization with 100% satisfaction that Really amazed me no doubt</p>
        </div>
      </div>
      <div class="client-item">
        <div class="client-img">
          <img src="assets/img/testimonial/t-2.png" alt="Testimonial Images">
        </div>
        <div class="client-text">
          <h3>Wonin Lowis</h3>
          <span>Manager At Toy Pool</span>
        </div>
        <div class="content">
          <p>I chose pizi because of their value and incredible Superior customer service the really awesome An organization with 100% satisfaction that Really amazed me no doubt</p>
        </div>
      </div>
      <div class="client-item">
        <div class="client-img">
          <img src="assets/img/testimonial/t-1.png" alt="Testimonial Images">
        </div>
        <div class="client-text">
          <h3>David McLean</h3>
          <span>CEO Manager At Fly</span>
        </div>
        <div class="content">
          <p>I chose pizi because of their value and incredible Superior customer service the really awesome An organization with 100% satisfaction that Really amazed me no doubt</p>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- <section class="blog-area bg-section pt-100 pb-70">
  <div class="container">
    <div class="section-title text-center">
      <span>NEWS AND BLOGS</span>
      <h2 class="margin-auto color-title-blue">Our Latest BLOGS</h2>
      <p class="margin-auto">Project provides exceptional pool maintenance pool cleaning and pool equipment repair for the Area! </p>
    </div>
    <div class="row pt-45">
      <div class="col-lg-4 col-md-6">
        <div class="blog-card">
          <a href="blog-details.html"><img src="assets/img/blog/1.jpg" alt="Blog Images"></a>
          <div class="blog-date">
            <ul>
              <li>
                <i class='bx bx-time-five'></i>
                16 Fubruary 2020
              </li>
            </ul>
          </div>
          <div class="blog-content blog-content-head">
            <a href="blog-details.html"><h3>Create Your Business Plan with pizi In Half The Time </h3></a>
            <a href="blog-details.html" class="more-blog"><i class="flaticon-diagonal-arrow"></i>Read more</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="blog-card">
          <a href="blog-details.html">
            <img src="assets/img/blog/2.jpg" alt="Blog Images">
          </a>
          <div class="blog-date">
            <ul>
              <li>
                <i class='bx bx-time-five'></i>
                13 January 2020
              </li>
            </ul>
          </div>
          <div class="blog-content blog-content-head">
            <a href="blog-details.html"><h3>Make Your Pool Energy Efficient And Eco-friendly</h3></a>
            <a href="blog-details.html" class="more-blog"><i class="flaticon-diagonal-arrow"></i>Read more</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
        <div class="blog-card">
          <a href="blog-details.html">
            <img src="assets/img/blog/3.jpg" alt="Blog Images">
          </a>
          <div class="blog-date">
            <ul>
              <li>
                <i class='bx bx-time-five'></i>
                15 March 2020
              </li>
            </ul>
          </div>
          <div class="blog-content blog-content-head">
            <a href="blog-details.html"><h3>How To Choose The Right Pool Cleaner For You</h3></a>
            <a href="blog-details.html" class="more-blog"><i class="flaticon-diagonal-arrow"></i>Read more</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<div class="map-area">
  <div class="container-fluid p-0">
    <iframe src="<?php echo $SECCIONES["LANDING"]["mapa-ubicacion"][0]; ?>"></iframe>
  </div>
</div>

<script src="inicio.js"></script>