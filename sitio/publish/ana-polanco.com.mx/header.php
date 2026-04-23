<style>
    a.color-text{
        color: #000000!important;
    }
    img.tamano{
        width: 150px;
        height: 70px;
    }
    .padding{
       padding-top: 20px;
       padding-bottom: 20px;
    }
    .header_content{
       position: fixed;
       top: 0;
    }
</style>
<header id="header" class="header-v3 clearfix">
<!-- HEADER LOGO & MENU -->
<div class="header_content bg-nav padding" id="header_content">
    <div class="container container_header">
        <!-- HEADER MENU -->
        <div class="logo-nav-mobile">
            <a href="<?=$ref_rel?>inicio" class="color-text">
                <img class="tamano" src="assets/images/anapolanco/Logo_Ana_CASA_Polanco_.png" alt="logo">
            </a>
        </div>
        <nav class="header_menu">
            <div class="header-left">
              <div class="social">
                <a class="social-btn social-facebook" href="https://www.facebook.com/AnaPolancoMX/" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook"></i></a>
                <a class="social-btn social-instagram" href="https://www.instagram.com/anapolancomx/" target="_blank" rel="noopener noreferrer"><i class="fa fa-instagram"></i></a>
                <a class="social-btn social-whatsapp" href="https://api.whatsapp.com/send/?phone=5551575752" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp"></i></a>
              </div>
              <div class="direccion">                
                <span><i class="lotus-icon-location"></i> <?php echo $SECCIONES["PRINCIPAL"]["texto-header"][0]; ?></span>
                <!-- <span><i class="lotus-icon-phone"></i> 5551575752</span> -->
              </div>
            </div>
            <ul class="menu text-menu">
                <li>
                    <a data-scroll href="#room" class="color-text">Rooms</a>
                </li>
                <li>
                    <a data-scroll href="#amenitie" class="color-text">Amenities</a>
                </li>
                <li class="logo-nav">
                    <a href="<?=$ref_rel?>inicio" class="color-text"><img class="tamano" src="assets/images/anapolanco/Logo_Ana_CASA_Polanco_.png" alt="logo"></a>
                </li>
                <li>
                    <a data-scroll href="#blog" class="color-text">Blog</a>
                </li>
                <li>
                    <a data-scroll href="#contact" class="color-text">Contact</a>
                </li>
            </ul>
            <div class="header-right">
              <!--<a href=""><button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-link">Cloud Beds</button></a>-->
              <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["header-boton"][0], true)["link"]; ?>" class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-link"><?php echo json_decode($SECCIONES["PRINCIPAL"]["header-boton"][0], true)["texto"]; ?></a>
            </div>
        </nav>
        <!-- END / HEADER MENU -->
        <!-- MENU BAR -->
        <span class="menu-bars">
          <span></span>
        </span>
        <!-- END / MENU BAR -->

    </div>
</div>
<!-- END / HEADER LOGO & MENU -->
</header>