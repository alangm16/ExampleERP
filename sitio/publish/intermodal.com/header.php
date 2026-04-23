<?php
$idiomas_disponibles = file_get_contents($global_apiserver.'/public/intermodal/idiomas/',false,$context_post);
$idiomas_disponibles =json_decode($idiomas_disponibles,true)["idiomas"];
// echo '<pre>';
// print_r($idiomas_disponibles);
// echo '</pre>'
?>
<nav class="navbar navbar-expand-lg">
  <div class="container" id="app">
    <a class="navbar-brand" href="<?=$ref_rel?>inicio">
      <img src="<?=$ref_rel?>assets/images/logo/logo-jpc.jpg" class="logo-dark" alt="logo" style="max-width: 12.5%;max-height: 12.5%;">
      <!--<img src="assets/images/logo/logo-dark.png" class="logo-dark" alt="logo">-->
    </a>
    <!--<button class="navbar-toggler" type="button">
      <span class="menu-lines"><span></span></span>
    </button>-->
    <div class="header__top-right d-none d-lg-block"><!-- 
      <ul class="list-unstyled d-flex justify-content-end align-items-center">
        <li><i class="icon-phone" style="color: black;"></i><span style="color: black;">+55 654 541 17</span></li> -->
        <!-- <li>
          <div class="dropdown">
            <button class="btn dropdown-toggle width-auto" id="langDrobdown" data-toggle="dropdown">
              <i class="icon-map" style="color: black;"></i><span style="color: black;">En</span>
            </button>
            <div class="dropdown-menu" aria-labelledby="langDrobdown">
              <a class="dropdown-item" href="#">Spain</a>
              <a class="dropdown-item" href="#">France</a>
            </div>
          </div>
        </li>
      </ul> -->
    </div><!-- /.header-top-right -->
    <div class="collapse navbar-collapse" id="mainNavigation" style="max-height:90px;">
      <ul class="navbar-nav ml-auto">
        <li class="nav__item with-dropdown">
          <a class="dropdown-toggle nav__item-link active" v-on:click="cambioVista('inicio')" value="inicio"><?php echo $SECCIONES["NAV_BAR"]["txt-home"][0]; ?></a>
        </li><!-- /.nav-item -->
        <li class="nav__item">
          <a class="nav__item-link" v-on:click="cambioVista('about-us')" value="about-us"><?php echo $SECCIONES["NAV_BAR"]["txt-about-us"][0]; ?></a>
        </li><!-- /.nav-item -->
        <li class="nav__item">
          <a class="nav__item-link" v-on:click="cambioVista('quote')"><?php echo $SECCIONES["NAV_BAR"]["txt-quote"][0]; ?></a>
        </li><!-- /.nav-item -->
        <li class="nav__item">
          <a class="nav__item-link" v-on:click="cambioVista('contact-us')"><?php echo $SECCIONES["NAV_BAR"]["txt-contact-us"][0]; ?></a>
        </li><!-- /.nav-item -->
        <li class="nav__item" style="padding-top:27px;">
          <div class="dropdown">
            <button  id="langDrobdown" data-toggle="dropdown">
              </i><span style="color: black; font-weight:bold;"><?php if($_REQUEST["idiomasec"]){echo $_REQUEST["idiomasec"];}else{ echo 'ESP';} ?></span>
            </button>
            <div class="dropdown-menu" aria-labelledby="langDrobdown" v-model="idioma"> <!--si vienes por error que marca en la consola sobre que v-model no es soportado no se a que se deba, pero no lo quites XD, no cierto, osea si no se pero no lo quietes :C creo es porque esta dentro de una lista y cuando tratamos de usar un v-model en una lista ahi si no funciona, pero como aqui metiomos un div, pues si funciona pero lanza esa alerta, creo no estoy seguro  :C -->
              <a class="dropdown-item" v-for="idiom in idiomas" :value="idiom.IDIOMA" v-on:click="cambiar_idioma(idiom.IDIOMA)">{{idiom.IDIOMA}}</a>
            </div>
          </div>
        </li><!-- /.nav-item -->
      </ul><!-- /.navbar-nav -->
    </div><!-- /.navbar-collapse -->
    <div class="navbar-modules">
      <div class="modules__wrapper d-flex align-items-center">
        <!-- <a href="#" class="module__btn module__btn-search"><i class="fa fa-search"></i></a> -->
      </div><!-- /.modules-wrapper -->
    </div><!-- /.navbar-modules -->
  </div><!-- /.container -->
</nav><!-- /.navabr -->