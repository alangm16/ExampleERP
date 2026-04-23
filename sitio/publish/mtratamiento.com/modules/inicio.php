<!--Global token-->
<script>
  <?php echo 'var global_token = "' . $token . '";'; ?>
</script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Bangers&display=swap');


  html {
    overflow-x: hidden;
    scroll-behavior: smooth;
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

  .nosotros-titulo{
    font-size: 2.5rem;
    color: blue;
    font-weight: 700;
  }

  .servicios-titulo{
    font-weight: 600;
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
  </div>
</div>


<!-------------------------------NOSOTROS --------------------------------------->
<br id="nosotros">
<div class="customer-about-area pb-70 mt-5">
  <div class="container">
    <div class="text-center mb-4">
      <!-- <span>NESTROS SERVICIOS</span> -->
      <h2 class="nosotros-titulo">NOSOTROS</h2>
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
        <div class="nosotros-text"><?php echo $SECCIONES["LANDING"]["nosotros-texto-2"][0]; ?></div>
        <div class="container-nosotros-text-img-certified">
          <img class="nosotros-text-img-certified" src="assets/img/EQUIPO-DE-BOMBEO-CERTIFIED.png" alt="">
        </div>
      </div>
    </div>
  </div>
</div>


<!-------------------------------- COTIZAR ------------------------------------------>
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


<!------------------------- SERVICIOS ------------------------- -->
<div class="customer-service-area pb-70" id="servicios">
  <div class="container">
    <div class="text-center">
      <span><?php echo $SECCIONES["LANDING"]["servicio-titulo"][0]; ?></span>
      <h2><?php echo $SECCIONES["LANDING"]["servicio-subtitulo"][0]; ?></h2>
    </div>
    <div class="row">
      <!-- First row -->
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
    </div>
    <div class="row justify-content-center">
      <!-- Second row -->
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
    </div>
  </div>
</div>




<div class="customer-proyectos-area pb-70" id="proyectos">
  <!-- <div class="home-three-slider owl-carousel owl-theme"> -->
  <div class="home-three-item proyectos-bg cto" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["proyectos-imagen-1"][0]; ?>);">
      <div class=" container-fluid">
    <div class="container-max">
      <div class="home-three-content banner-content d-flex align-items-center justify-content-center">
        <a class="btn-cotizar" href="javascript:void(0)" style="color: #000;">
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
                <button  type="button" v-on:click="enviar_mensaje()">Enviar</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<!--<div class="container-nav">
  <div class="container-fluid">
    <div class="customer-cotizar-area pb-70" id="proyectos">
      <!-- <div class="home-three-slider owl-carousel owl-theme">
      <div class="home-three-item cotizar-bg cto" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES['LANDING']['proyectos-imagen-1'][0]; ?>);">
        <div class="container-fluid">
          <div class="container-max">
            <div class="home-three-content banner-content d-flex align-items-center justify-content-center">
              <div class="boton-cotizar">
                <div class="borde-superior"></div>
                <span>
                  <a class="boton-cotizar-text" href="#galeria" class="nav-link desplazar">PROYECTOS</a>
                </span>
                <div class="borde-inferior"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>-->

<!-- Modal gallery -->
<style>
  .gallery-image {
    width: max-content;
    height: max-content;
    max-width: 100%;
    max-height: 100%;
  }
</style>

<section class="">
  <!-- Section: Images -->
  <section class="mx-4">
    <div class="row mb-4" id="galeria">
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
<div class="map-area">
  <div class="container-fluid p-0">
    <iframe src="<?php echo $SECCIONES["LANDING"]["mapa-ubicacion"][0]; ?>"></iframe>
  </div>
</div>

<script src="inicio.js"></script>