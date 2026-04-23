<style>
    img.tamano {
        width: 90px;
        height: 90px;
    }
    
    /* ************************************************** */
    /* ************ Sobre escribiendo estilos *********** */
    /* ************************************************** */

    .ltn__main-menu .mega-menu {
        left: 32rem;
        right: auto;
        overflow: hidden;
        width: 40%;
    }
    
    .ltn__main-menu li ul li, .ltn__main-menu .sub-menu li {
        padding: 0;
    }
    
    .megamenu-img a img {
        margin-left: 0;
        border-bottom: 1px dashed #ddd;
        width: 20%
        display: block;
        padding: 10px;
        background-color: var(--section-bg-1);
    }
    
    /* ************************************************** */
    /* ********* Estilos creados para el header ********* */
    /* ************************************************** */
    
    /* Estilo creada para crear el megamenu de Desarrollos, 
    utilizado para crear dos secciones dentro del menú: 
    megamenu-titles y megamenu-contents */
    .flex-menu {
        display: flex;
    }

    /* Creando un nuevo estilo para sobreescribir la posición de los  
    <span class="menu-expand"></span> dentro de la clase .inner-menu*/
    .inner-menu > ul > li .menu-expand {
        position: absolute;
        z-index: 2;
        top: 0;
        right: 0;
        width: 24px;
        height: 25px;
        cursor: pointer;
        background-color: transparent;
    }

    /* Contenido de las secciones de Desarrollos */
    .megamenu-titles {
        margin: 0;
        padding: 0;
        background-color: #fcfcfc;
        width: 40%;
    }

    .megamenu-titles > li {
        margin: 0;
        padding: 0;
        line-height: 2;
    }

    .megamenu-titles li > a {
        margin-left: 0;
        border-bottom: 1px dashed #ddd;
        display: block;
        font-weight: 600;
        padding: 10px;
        background-color: var(--section-bg-1);
    }
    
    /* Estilo creado para marcar la sección seleccionada
    dentro del megamenu. Ver la función showContent de JavaScript! */
    .megamenu-titles li.selected a {
        font-weight: bold;
        color: var(--ltn__secondary-color);
    }

    /* Contenido de las secciones editables dentro de
    cada sección de Desarrollos */
    .megamenu-contents {
        padding: 10px 10px;
    }

    .megamenu-contents li > a {
        line-height: 2;
    }


</style>

<?php
$idioma = $_COOKIE['idioma'];
$token = 'f9ec5dc8caae7d792930a99b59f20136923';
$SECCIONES = get_secciones_by_idioma($token, $idioma);
?>

<script>
    function setLanguage(idioma) {
        document.cookie = "idioma=" + idioma;
        location.reload();
    }

    function showContent(contentId, element) {

        // Se añade un estilo al momento de hacer hover sobre el title
        var menuOptions = document.querySelectorAll('.megamenu-titles li a');
        for (var i = 0; i < menuOptions.length; i++) {
            menuOptions[i].parentNode.classList.remove('selected');
        }

        element.parentNode.classList.add('selected');

        // Ocultar todos los contenidos
        var contents = document.getElementsByClassName('megamenu-contents')[0].children;
        for (var i = 0; i < contents.length; i++) {
            contents[i].style.display = 'none';
        }

        // Mostrar el contenido correspondiente al hacer hover
        var selectedContent = document.getElementById(contentId);
        if (selectedContent) {
            selectedContent.style.display = 'block';
        }
    }
</script>


<!-- HEADER AREA START (header-5) -->
<header class="ltn__header-area ltn__header-5 ltn__header-logo-and-mobile-menu-in-mobile ltn__header-logo-and-mobile-menu ltn__header-transparent--- gradient-color-4---">
        <!-- ltn__header-top-area start -->
        <div class="ltn__header-top-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <div class="ltn__top-bar-menu">
                            <!-- <ul>
                                <li><a href="mailto:info@webmail.com?Subject=Flower%20greetings%20to%20you"><i class="icon-mail"></i> info@webmail.com</a></li>
                                <li><a href="locations.html"><i class="icon-placeholder"></i> 15/A, Nest Tower, NYC</a></li>
                            </ul> -->
                        </div>
                    </div>
                    <div class="col-md-5" >
                        <div class="top-bar-right text-end">
                            <div class="ltn__top-bar-menu">
                                <ul>
                                    <li>
                                        <!-- ltn__language-menu -->
                                        <div class="ltn__drop-menu ltn__currency-menu ltn__language-menu">
                                            <ul>
                                                <li><a href="#" class="dropdown-toggle"><span class="active-currency text-brown">Idioma</span></a>
                                                    <ul>
                                                        <li><a href="#" data-lang="ESP" onclick="setLanguage('ESP')">Español</a></li>
                                                        <li><a href="#" data-lang="ENG" onclick="setLanguage('ENG')">Inglés</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <!-- ltn__social-media -->
                                        <div class="ltn__social-media">
                                            <ul class="icon-color">
                                                <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-facebook"][0]; ?>" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-instagram"][0]; ?>" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                                                <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-twitter"][0]; ?>" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                                <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-whats"][0]; ?>" title="Instagram"><i class="fab fa-whatsapp"></i></a></li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ltn__header-top-area end -->
        
        <!-- ltn__header-middle-area start -->
        <div class="ltn__header-middle-area ltn__header-sticky bg-footer">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="site-logo-wrap">
                            <div class="site-logo img-logo">
                                <a href="<?=$rel_rel?>inicio"><img src="./assets/img/LOGO RGB PNG-04.png" alt="Logo" class="tamano"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col header-menu-column">
                        <div class="header-menu d-none d-xl-block">
                            <nav>
                                <div class="ltn__main-menu">
                                    <ul>
                                        <li class="menu-icon"><a class="text-footer" href="<?=$rel_rel?>inicio"><?php echo $SECCIONES["HEADER"]["header-titulos-inicio"][0]; ?></a></li>
                                        <li class="menu-icon mega-menu-parent">
                                            <a class="text-footer" href="<?=$rel_rel?>desarrollos"><?php echo $SECCIONES["HEADER"]["header-titulos-desarrollos"][0]; ?></a>
                                            <ul class="mega-menu">
                                                <div class="flex-menu">
                                                    <div class="megamenu-titles">
                                                        <ul>
                                                            <li class="selected"><a href="<?=$rel_rel?>tinum" onmouseover="showContent('content-entregados', this)">Entregados</a></li>
                                                            <li><a href="<?=$rel_rel?>palenque272" onmouseover="showContent('content-preventas', this)">Preventas</a></li>
                                                            <li><a href="<?=$rel_rel?>barranca-muerto" onmouseover="showContent('content-entregas-inmediatas', this)">Entregas Inmediatas</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="megamenu-contents">
                                                        <ul id="content-entregados">
                                                            <li><a href="<?=$rel_rel?>tinum">
                                                                <?php
                                                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado1-detalles"][0], $caracteristicasProyecto);
                                                                    preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                                                ?>

                                                                <?php if (count($titulo[1]) > 0): ?>
                                                                    <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                                    <?php echo $tituloSegundo[1][0] ?>
                                                                <?php else: ?>
                                                                    <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                                    <?php echo $tituloSolo[1][0] ?>
                                                                <?php endif; ?>
                                                            </a></li>
                                                            <li><a href="<?=$rel_rel?>5-de-febrero">
                                                                <?php
                                                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado2-detalles"][0], $caracteristicasProyecto);
                                                                    preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                                                ?>

                                                                <?php if (count($titulo[1]) > 0): ?>
                                                                    <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                                    <?php echo $tituloSegundo[1][0] ?>
                                                                <?php else: ?>
                                                                    <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                                    <?php echo $tituloSolo[1][0] ?>
                                                                <?php endif; ?>
                                                            </a></li>
                                                        </ul>
                                                        <ul id="content-preventas" style="display: none;">
                                                            <li><a href="<?=$rel_rel?>palenque272">
                                                                <?php
                                                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-preventa1-detalles"][0], $caracteristicasProyecto);
                                                                    preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                                                ?>

                                                                <?php if (count($titulo[1]) > 0): ?>
                                                                    <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                                    <?php echo $tituloSegundo[1][0] ?>
                                                                <?php else: ?>
                                                                    <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                                    <?php echo $tituloSolo[1][0] ?>
                                                                <?php endif; ?>
                                                            </a></li>
                                                        </ul>
                                                        <ul id="content-entregas-inmediatas" style="display: none;">
                                                            <li><a href="<?=$rel_rel?>barranca-muerto">
                                                                <?php
                                                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-inmediata1-detalles"][0], $caracteristicasProyecto);
                                                                    preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                                                ?>

                                                                <?php if (count($titulo[1]) > 0): ?>
                                                                    <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                                    <?php echo $tituloSegundo[1][0] ?>
                                                                <?php else: ?>
                                                                    <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                                    <?php echo $tituloSolo[1][0] ?>
                                                                <?php endif; ?>
                                                            </a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </ul>
                                        </li>
                                        <li class="menu-icon"><a class="text-footer" href="<?=$rel_rel?>about"><?php echo $SECCIONES["HEADER"]["header-titulos-about"][0]; ?></a></li>
                                        <li class="menu-icon"><a class="text-footer" href="<?=$rel_rel?>contact"><?php echo $SECCIONES["HEADER"]["header-titulos-contact"][0]; ?></a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="col--- ltn__header-options ltn__header-options-2 ">
                        <!-- Mobile Menu Button -->
                        <div class="mobile-menu-toggle d-xl-none">
                            <a href="#ltn__utilize-mobile-menu" class="ltn__utilize-toggle">
                                <svg viewBox="0 0 800 600">
                                    <path d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200" id="top"></path>
                                    <path d="M300,320 L540,320" id="middle"></path>
                                    <path d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190" id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318) "></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- ltn__header-middle-area end -->
    </header>
    <!-- HEADER AREA END -->
<!-- Utilize Cart Menu Start -->
    <div id="ltn__utilize-cart-menu" class="ltn__utilize ltn__utilize-cart-menu">
        <div class="ltn__utilize-menu-inner ltn__scrollbar">
            <div class="ltn__utilize-menu-head">
                <span class="ltn__utilize-menu-title">Cart</span>
                <button class="ltn__utilize-close">×</button>
            </div>
        </div>
    </div>
<!-- Utilize Cart Menu End -->

<!-- Utilize Mobile Menu Start -->
    <div id="ltn__utilize-mobile-menu" class="ltn__utilize ltn__utilize-mobile-menu">
        <div class="ltn__utilize-menu-inner ltn__scrollbar">
            <div class="ltn__utilize-menu-head">
                <div class="site-logo">
                    <a href="<?=$rel_rel?>inicio"><img src="./assets/img/LOGO RGB PNG-04.png" alt="Logo"></a>
                </div>
                <button class="ltn__utilize-close">×</button>
            </div>
            <div class="ltn__utilize-menu">
                <ul>
                    <li class="text-secondary"><a href="<?=$rel_rel?>inicio">Inicio</a></li>
                    <li class="text-secondary">
                        <a hrhref="<?=$rel_rel?>barranca-muerto">Desarrollos</a>
                        <div class="inner-menu">
                            <ul class="sub-menu" style="display: block;">
                                <li>
                                    <a><?php echo $SECCIONES["DESARROLLOS"]["d-entregados-titulo"][0]; ?></a>
                                    <ul class="sub-menu" style="display: none;"> 
                                        <li><a href="<?=$rel_rel?>tinum">
                                            <?php
                                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado1-detalles"][0], $caracteristicasProyecto);
                                                preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                            ?>

                                            <?php if (count($titulo[1]) > 0): ?>
                                                <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                <?php echo $tituloSegundo[1][0] ?>
                                            <?php else: ?>
                                                <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                <?php echo $tituloSolo[1][0] ?>
                                            <?php endif; ?>
                                        </a></li>
                                        <li><a href="<?=$rel_rel?>5-de-febrero">
                                            <?php
                                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado2-detalles"][0], $caracteristicasProyecto);
                                                preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                            ?>

                                            <?php if (count($titulo[1]) > 0): ?>
                                                <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                <?php echo $tituloSegundo[1][0] ?>
                                            <?php else: ?>
                                                <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                <?php echo $tituloSolo[1][0] ?>
                                            <?php endif; ?>
                                        </a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a><?php echo $SECCIONES["DESARROLLOS"]["d-preventas-titulo"][0]; ?></a>
                                    <ul class="sub-menu" style="display: none;"> 
                                        <li><a href="<?=$rel_rel?>Inicio">
                                            <?php
                                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-preventa1-detalles"][0], $caracteristicasProyecto);
                                                preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                            ?>

                                            <?php if (count($titulo[1]) > 0): ?>
                                                <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                <?php echo $tituloSegundo[1][0] ?>
                                            <?php else: ?>
                                                <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                <?php echo $tituloSolo[1][0] ?>
                                            <?php endif; ?>
                                        </a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a><?php echo $SECCIONES["DESARROLLOS"]["d-inmediatas-titulo"][0]; ?></a>
                                    <ul class="sub-menu" style="display: none;"> 
                                        <li><a href="<?=$rel_rel?>barranca-muerto">
                                            <?php
                                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-inmediata1-detalles"][0], $caracteristicasProyecto);
                                                preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                            ?>
                                            <?php if (count($titulo[1]) > 0): ?>
                                                <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                                <?php echo $tituloSegundo[1][0] ?>
                                            <?php else: ?>
                                                <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                                <?php echo $tituloSolo[1][0] ?>
                                            <?php endif; ?>
                                        </a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="text-secondary"><a href="<?=$rel_rel?>about">Sobre Nosotros</a></li>
                    <li class="text-secondary"><a href="<?=$rel_rel?>contact">Contacto</a></li>
                </ul>
            </div>
            <div class="ltn__social-media-2">
                <ul>
                    <li><a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="#" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Utilize Mobile Menu End -->
    <div class="ltn__utilize-overlay"></div>