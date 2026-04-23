<style>
  @media only screen and (max-width: 767px){
    .mobile-nav .logo img {
        max-width: 170px !important;
        height: 90px !important;
        margin-top: 0px !important;
    }
    .contactos{
        margin-top: 50px !important;
    }
    .home-three-area {
        padding-top: 125px !important;
    }    
  }

  .container-nav {
    background-color: white;
  }

  .mean-bar {
    background-color: white !important;
  }

  .meanmenu-reveal {
    color: #216aa9;
  }

  .mean-bar a span {
    background-color: #216aa9 !important;
  }

  .mean-bar a span.values-data {
    background-color: #fff !important;
  }

  @media (max-width: 750px) {
    .container-nav {
      margin-bottom: 20%;
      background-color: white;
    }

    a.align-items-center {
      width: 200px;
    }

    .contactos i.bx {
      font-size: 2rem;
    }
  }

  .contactos {
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    height: 100px;
    margin-left: 20px;
  }

  .logo-image {
    width: 200px;
    height: 200px;
    object-fit: cover;
  }
</style>

<div class="preloader">
  <div class="d-table">
    <div class="d-table-cell">
      <div class="spinner">
        <div class="circle1"></div>
        <div class="circle2"></div>
        <div class="circle3"></div>
      </div>
    </div>
  </div>
</div>
<div class="navbar-area bg-light">
  <div class="mobile-nav">
    <a href="<?php echo $ref_rel;?>inicio" class="logo">
      <img class="logo-image" src="assets/img/LOGO_EDBM.png" alt="Logo">
    </a>
  </div>

  <div class="container-nav">
    <div class="container-fluid">
      <nav class="container-max navbar navbar-expand-md navbar-light">
        <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
          <a class="navbar-brand desplazar" href="<?$ref_rel;?>inicio">
            <img style="max-width:45%" src="assets/img/LOGO_EDBM.png" alt="Logo">
          </a>
          <ul class="navbar-nav m-auto">
            <li class="nav-item">
              <a href="#nosotros" class="nav-link active desplazar">NOSOTROS</a>
            </li>
            <li class="nav-item">
              <a href="#servicios" class="nav-link desplazar">SERVICIOS</a>
            </li>
            <li class="nav-item">
              <a href="#cotizar" class="nav-link desplazar">COTIZAR</a>
            </li>
            <li class="nav-item">
              <a href="#proyectos" class="nav-link desplazar">PROYECTOS</a>
            </li>
            <li class="nav-item">
              <a href="#contacto" class="nav-link desplazar">CONTACTO</a>
            </li>
            <li class="nav-item">
              <a href="https://www.mondepool.com/inicio" class="nav-link active">ALBERCAS</a>
            </li>
            <li class="nav-item">
              <a href="https://tratamientodeaguas.mondepool.com/" class="nav-link active">TRATAMIENTO</a>
            </li>
            <li class="nav-item">
              <a href="https://www.mondepool.com" target="_blank" class="nav-link ">PISCINAS</a>
            </li>
          </ul>
          <div class="datos contactos">
            <div class="dato-phone dato"><a class="d-flex align-items-center" href="tel:<?php echo $SECCIONES["LANDING"]["telefono"][0]; ?>"><i class='bx bxs-phone'></i> <span class="values-data">&nbsp; <?php echo $SECCIONES["LANDING"]["telefono"][0]; ?></span></a></div>
            <div class="dato-web dato"><a class="d-flex align-items-center" target="_blank" href="<?php echo json_decode($SECCIONES["LANDING"]["pagina"][0], true)["link"]; ?>"><i class='bx bx-world'></i> <span class="values-data"><?php echo json_decode($SECCIONES["LANDING"]["pagina"][0], true)["texto"]; ?></span></a></div>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>