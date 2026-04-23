<?php
$idiomas_disponibles = file_get_contents($global_apiserver.'/public/website/idiomas/',false,$context_post);
$idiomas_disponibles =json_decode($idiomas_disponibles,true)["idiomas"];
  echo '<script type="text/javascript" src="idioma.js"></script>' ;


?>
<head>

</head>
<div class="financity-mobile-header-wrap">
    <div class="financity-mobile-header financity-header-background financity-style-slide" id="financity-mobile-header">
        <div class="financity-mobile-header-container financity-container">
            <div class="financity-logo  financity-item-pdlr">
                <div class="financity-logo-inner">
                    <a href="index.html"><img src="<?=$ref_rel?>assets/images/logolight.png" alt="" width="211" height="48"></a>
                </div>
            </div>
            <div class="financity-mobile-menu-right">
                <div class="financity-mobile-menu"><a class="financity-mm-menu-button financity-mobile-menu-button financity-mobile-button-hamburger" href="#financity-mobile-menu"><span></span></a>
                    <div class="financity-mm-menu-wrap financity-navigation-font" id="financity-mobile-menu" data-slide="right">
                        <ul id="menu-main-navigation" class="m-menu">

                            <li class="menu-item menu-item-home current-menu-item page_item page-item-2039 current_page_item"><a href="index.html<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-inicio"][0]; ?></a></li>
                            <li class="menu-item menu-item-has-children"><a href="<?=$ref_rel?>quienes-somos<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-quienes somos"][0]; ?></a>
                            </li>
                            <li class="menu-item menu-item-has-children"><a href="<?=$ref_rel?>servicios<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-servicios"][0]; ?></a>
                            </li>
                            <li class="menu-item menu-item-has-children"><a href="portfolio-3-columns.html<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-contacto"][0]; ?></a>
                            </li>
                            <li class="menu-item menu-item-has-children"><a href="<?=$ref_rel?>boletin<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-boletin"][0]; ?></a>
                            </li>
                            <li class="menu-item menu-item-has-children"><a href="<?=$ref_rel?>responsabilidad-social<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-responsabilidad social"][0]; ?></a>
                            </li>
                            <li class="menu-item menu-item-has-children"><a href="<?=$ref_rel?>contacto<?=$idiom?>"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-contacto"][0]; ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="financity-body-outer-wrapper ">
    <div class="financity-body-wrapper clearfix  financity-with-transparent-header financity-with-frame">
        <div class="financity-header-background-transparent">
            <div class="financity-top-bar">
                <div class="financity-top-bar-background"></div>
                <div class="financity-top-bar-container clearfix financity-container ">
                    <div class="financity-top-bar-left financity-item-pdlr"><span class="financity-top-bar-divider financity-right-margin"></span><span class="gdlr-core-dropdown-tab-content-wrap"><span class="gdlr-core-dropdown-tab-content gdlr-core-active" data-index="0"> <i class="fa fa-clock-o" style="font-size: 17px;color: #a5bfff;margin-right: 10px;"></i> <strong style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-horario"][0];?>
                    </strong> <i class="fa fa-phone" style="font-size: 17px;color: #a5bfff;margin-left: 20px;margin-right: 10px;"></i><strong style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-numero"][0]; ?>
                </strong> </span></span>
            </div>
            <div class="financity-top-bar-right financity-item-pdlr">
                <div class="financity-top-bar-right-text" style="font-family: Myriad Pro Bold;"><strong>Aviso de Privacidad</strong></div><span class="financity-top-bar-divider financity-left-margin"></span>  <div class="financity-top-bar-right-social">
                
                <a href=<?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["face-link"][0];?> target="_blank" class="financity-top-bar-social-icon" title="facebook"><i class="fa fa-facebook"></i></a>
                <a href=<?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["twit-link"][0]; ?>
                target="_blank" class="financity-top-bar-social-icon" title="twitter"><i class="fa fa-twitter"></i></a>
                <a href=<?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["inst-link"][0]; ?>
                target="_blank" class="financity-top-bar-social-icon" title="instagram"><i class="fa fa-instagram"></i></a>
                <a href=<?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["linked-link"][0]; ?>
                target="_blank" class="financity-top-bar-social-icon" title="linkedin"><i class="fa fa-linkedin"></i></a>
                <a href=<?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["telegram-link"][0]; ?>
                target="_blank" class="financity-top-bar-social-icon" title="telegram"><i class="fa fa-telegram"></i></a>
                </div>



               <div class="financity-top-bar-left financity-item-pdlr">
                <span class="gdlr-core-dropdown-tab gdlr-core-js clearfix">
                    <span class="gdlr-core-dropdown-tab-title" onchange="window.location=this.value">
                        <span class="gdlr-core-head" style="font-family: Myriad Pro Bold;">Lenguaje</span>
                        <span class="gdlr-core-dropdown-tab-head-wrap">
                            <span class="gdlr-core-dropdown-tab-head" data-index="0"><a href="<?=$ref_rel?>./inicio.php&idiomasec=ESP" style="font-family: Myriad Pro Bold; color: gray;">ESP</a></span>
                            <span class="gdlr-core-dropdown-tab-head" data-index="1"><a href="<?=$ref_rel?>./inicio.php&idiomasec=ENG" style="font-family: Myriad Pro Bold; color: gray;">ENG</a></span>
                        </span>
                        </span>
                    </div>
           </div>
       </div>
   </div>
   <header class="financity-header-wrap financity-header-style-plain  financity-style-menu-right financity-sticky-navigation financity-style-slide" data-navigation-offset="75px">
    <div class="financity-header-background"></div>
    <div class="financity-header-container  financity-container">
        <div class="financity-header-container-inner clearfix">
            <div class="financity-logo  financity-item-pdlr">
                <div class="financity-logo-inner">
                    <a href="index.html"><img src="assets/images/logolight.png" alt=""></a>
                </div>
            </div>
            <div class="financity-navigation financity-item-pdlr clearfix ">
                <div class="financity-main-menu" id="financity-main-menu">
                    <ul id="menu-main-navigation-1" class="sf-menu">
                        <li class="menu-item menu-item-home current-menu-item page_item page-item-2039 current_page_item financity-normal-menu"><a href="index.html<?=$idiom?>" style="font-family: Myriad Pro Bold;"><i class="fa fa-home"></i><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-inicio"][0]; ?></a>
                        </li>

                        <li class="menu-item menu-item-has-children financity-normal-menu"><a href="<?=$ref_rel?>quienes-somos<?=$idiom?>" class="sf-with-ul-pre" style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-quienes somos"][0]; ?></a>
                        </li>

                        <li class="menu-item menu-item-has-children financity-normal-menu"><a href="<?=$ref_rel?>servicios<?=$idiom?>" class="sf-with-ul-pre" style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-servicios"][0]; ?></a>
                        </li>

                        <li class="menu-item menu-item-has-children financity-mega-menu"><a href="<?=$ref_rel?>boletin<?=$idiom?>" class="sf-with-ul-pre" style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-boletin"][0]; ?></a>
                        </li>

                        <li class="menu-item menu-item-has-children financity-mega-menu"><a href="<?=$ref_rel?>responsabilidad-social<?=$idiom?>" class="sf-with-ul-pre" style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-responsabilidad social"][0]; ?></a> 
                        </li>
                        <li class="menu-item menu-item-has-children financity-normal-menu"><a href="<?=$ref_rel?>contacto<?=$idiom?>" class="sf-with-ul-pre" style="font-family: Myriad Pro Bold;"><?php echo $SECCIONES["BARRA_DE_NAVEGACION"]["texto-contacto"][0]; ?></a>
                        </li>
<!--                                         <li class="menu-item menu-item-has-children financity-normal-menu"><a href="shop.html" class="sf-with-ul-pre">Aviso de Privacidad</a>
                                            <ul class="sub-menu">
                                                <li class="menu-item" data-size="60"><a href="shop.html">Shop</a></li>
                                            </ul>
                                        </li> -->
                                    </ul>
                                    <div class="financity-navigation-slide-bar" id="financity-navigation-slide-bar"></div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </header>
            </div>
