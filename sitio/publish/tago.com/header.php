  <style>
  @media (min-width: 992px) {.container-mod {max-width: 93%;}}
  .logo_tago{
  height: 80px !important; 
  width:80px !important; 
  object-fit:cover !important;
}
@media screen and (max-width: 992px) {
  .total_movil{
    margin:0 20px !important;
  }
}
  </style>    
  <!-- preloader area start -->
    <div class="preloader" id="preloader">
        <div class="preloader-inner">
            <div id="wave1">
            </div>
            <div class="spinner">
                <div class="dot1"></div>
                <div class="dot2"></div>
            </div>
        </div>
    </div>
    <!-- preloader area end -->

    <!-- search popup area start -->
    <div class="body-overlay" id="body-overlay"></div>
    <div class="td-search-popup" id="td-search-popup">
        <form action="index.html" class="search-form">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Search.....">
            </div>
            <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
        </form>
    </div>
    <!-- //. search Popup -->
    <header class="navbar-area <?php echo ($inicio)? 'navbar-area-2' : '' ; ?>">
        <nav class="navbar navbar-expand-lg">
            <div class="container nav-container <?php echo (!$inicio)? 'container-mod' : '' ; ?>  ">
                <div class="responsive-mobile-menu">
                    <button class="menu toggle-btn d-block d-lg-none" data-target="#themefie_main_menu" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="icon-left"></span>
                        <span class="icon-right"></span>
                    </button>
                </div>
                <?php
                if($inicio){
                  ?><div class="logo">
                    <a class="main-logo" href="<?=$ref_rel?>inicio">
                    <img src="<?php echo $ref_rel; ?>assets/img/Tago.png" alt="img" class="logo_tago"></a>
                </div><?php
                }
                ?>
                <div class="collapse navbar-collapse" id="themefie_main_menu">
                    <ul class="navbar-nav menu-open">
                        <li>
                            <a href="<?=$ref_rel?>inicio">INICIO</a>      
                        </li>
                        <li>
                            <a href="<?=$ref_rel?>nosotros">NOSOTROS</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel?>recetas">RECETAS</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel?>faqs">FAQS</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel?>contacto">CONTACTO</a>
                        </li>
                    </ul>
                </div>
                <?php
                if(!$inicio){
                  ?><div class="logo">
                    <a class="main-logo" href="<?=$ref_rel?>inicio"><img src="<?php echo $ref_rel; ?>assets/img/Tago.png" alt="img" class="logo_tago"></a>
                </div><?php
                }
                ?>
                <div id='vue-content-header'>
                    <div class="nav-right-part nav-right-part-mobile">
                        <ul>
                            <li class="phone-contact d-md-block d-none"><i class="ri-phone-fill float-start"></i>
                                <?php echo $SECCIONES["INICIO"]["header-numero"][0]; ?>
                            </li>
                            <li class="menu-cart"><a href="<?=$ref_rel?>carrito">CARRITO <span>{{ this.numProductos }}</span></li>
                            <li class="total_movil">
                                $ {{ this.total }}
                        </li> 
                        </ul>
                    </div>
                    <div class="nav-right-part nav-right-part-desktop">                    
                        <ul class="d-flex <?php echo (!$inicio) ? 'flex-row-reverse' : '' ; ?>">
                        <li class="menu-cart">
                            <a href="<?=$ref_rel?>carrito"><?php echo ($inicio)? '<img src="'.$ref_rel.'assets/img/home-2/icon/shopping-cart.png" alt="icon">' : 'CARRITO' ; ?> 
                            <span>{{ this.numProductos }}</span>
                            </a>
                        </li>
                        <li style="margin-right:10px;">
                                $ {{ this.total }}
                        </li> 
                        <!--?php echo ($inicio)? '<li>49.50</li>' : '' ; ?-->
                        <li class="phone-contact"><?php echo ($inicio)? '<img class="me-2" src="'.$ref_rel.'assets/img/home-2/icon/phone.png" alt="icon">' : '' ; ?>+55 3080 3808</li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>