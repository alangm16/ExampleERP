<!-- Header -->
<?php

$is_inicio = false;
if (isset($_SERVER['REQUEST_URI'])) {
    // Ajusta 'inicio' según el nombre real de tu página de inicio
    $is_inicio = strpos($_SERVER['REQUEST_URI'], 'inicio') !== false || $_SERVER['REQUEST_URI'] === '/';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['logout'] == "true") {
    session_unset();
    session_destroy();
}

if (isset($_SESSION['login_golfhub'])) {
    echo '<script type="text/javascript"> 
                            console.log("Ya tiene sesión");
                            window.login_golfhub = "with session";
                            window.email_golfhub = ' . json_encode($_SESSION['email_golfhub']) . ';
                            window.id_golfhub = ' . json_encode($_SESSION['id_golfhub']) . ';
                            window.user_golfhub = ' . json_encode($_SESSION['user_golfhub']) . ';
                            </script>';
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" type="text/css" href="assets/css/golfhub.css">
<div class="top_panel_fixed_wrap"></div>
<div id="app-header">
<header class="top_panel_wrap top_panel_style_3 scheme_original">
    <div class="top_panel_wrap_inner top_panel_inner_style_3 top_panel_position_over">
        <div class="top_panel_middle">
            <div class="content_wrap_1" style="background-color: #01302D; ">
                <!-- Logo area -->
                <div class="contact_logo" style="margin-top: -8px;">
                    <div class="logo">
                        <a href="inicio">
                            <img src="assets/images/LogoHeader.png" class="logo_main" alt="" style="width: 220px">
                            <img src="assets/images/LogoHeader.png" class="logo_fixed" alt="" style="width: 220px; padding-top: 11px">
                            <?php if ($is_inicio): ?>
                                <img src="assets/images/LogoTopTracer.png" class="logo_main" alt="" style="height: 59px; width: 240px; transform: scaleX(0.2); transform: scaleY(0.5); margin-left: 12px;">
                                <img src="assets/images/LogoTopTracer.png" class="logo_fixed" alt="" style="height: 52px; width: 240px; transform: scaleX(0.2); transform: scaleY(0.5); margin-left: 12px; padding-top: 11px">
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
                <!-- /Logo area -->
                <!-- Menu main wrap -->
                <div class="menu_main_wrap">
                    <nav class="menu_main_nav_area">
                        <ul id="menu_main" class="menu_main_nav">
                            <!-- Menu Item: Home -->
                            <li class="menu-item">
                                <a href="inicio">Inicio</a>
                            </li>
                            <!-- <li class="menu-item">
                                                <a href="nuevo-cliente">Registrarse</a>
                                            </li> -->
                            <!-- /Menu Item: Home -->
                            <!-- Menu Item: About -->
                            <!-- <li class="menu-item menu-item-has-children">
                                                <a href="#">Conócenos</a>
                                                <ul class="sub-menu">
                                                    <li class="menu-item">
                                                        <a href="sobre-nosotros">Sobre nosotros</a>
                                                    </li>
                                                    <li class="menu-item" style="display:none;">
                                                        <a href="nuestro-equipo">Nuestro equipo</a>
                                                    </li>
                                                    <li class="menu-item" style="display: none;">
                                                        <a href="membresias">Membresías</a>
                                                    </li>
                                                </ul>
                                            </li> -->
                            <!-- /Menu Item: About -->
                            <!-- Menu Item: Events -->
                            <li class="menu-item">
                                <a href="eventos">Eventos</a>
                            </li>
                            <!-- /Menu Item: Events -->
                            <!-- Menu Item: News -->
                            <!-- <li class="menu-item">
                                                <a href="galeria">Galería</a>
                                            </li>  -->
                            <!-- /Menu Item: News -->
                            <!-- Menu Item: Pro Shop -->
                            <!-- <li class="menu-item">
                                                <a href="<?php echo $ref_rel; ?>tienda">Tienda</a> -->
                            <!-- <ul class="sub-menu">
                                                    <li class="menu-item">
                                                        <a href="#">Detalles</a>
                                                    </li>
                                                    <li class="menu-item menu-item-has-children">
                                                        <a href="#">Articulos</a>
                                                        <ul class="sub-menu">
                                                            <li class="menu-item">
                                                                <a href="#">Branding</a>
                                                            </li>
                                                            <li class="menu-item">
                                                                <a href="#">Equipo golf</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul> -->
                            <!-- </li> -->
                            <!-- /Menu Item: Pro Shop -->
                            <!-- Menu Item: Contacts -->
                            <li class="menu-item">
                                <a href="contactanos">Contáctanos</a>
                            </li>
                            <!-- /Menu Item: Contacts -->

                            <!-- <li class="menu-item">
                                                <a href="tienda">Restaurante</a>
                                            </li> -->
                            <!-- /Menu Item: Contacts -->
                            <li class="menu-item">
                                <a href="reglamento">Reglamento</a>
                            </li>
                        </ul>
                        <!-- Booking -->
                        <div class="booking_link">
                            <a href="./reservaciones" target="_blank">
                                Reservar
                            </a>
                        </div>
                        <!-- /Booking -->

                        <!-- Login -->

                        <div class="booking_link" v-show="showLogin" v-cloak>

                            <button class="modal-button" v-on:click="toggleModalOptions()">

                                <i class="fa-solid fa-user" style="color: #D8BE88; "></i>

                            </button>

                        </div>

                        <!-- Login -->

                    </nav>
                </div>
                <!-- /Menu main wrap -->
            </div>
        </div>

    </div>

    <!-- Options -->
    <div class="modal-options" v-show="showModalOptions" v-cloak>
        <button class="option"  @click="toMyPrifile(email)">
            <span>Perfil</span>
        </button>
        <form method="POST" style="width: 100%;">
            <input type="text" hidden value="true" name="logout">
            <button class="option" type="submit">
                <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                <span>Cerrar sesión</span>
            </button>
        </form>
    </div>
    <!-- End Options -->

</header>
<!-- /Header -->
<!-- Header mobile -->
<div class="header_mobile" style="background-color: #01302D;">
    <div class="content_wrap">
        <div class="menu_button icon-menu"></div>
        <!-- Logo area -->
        <div class="logo">
            <div class="logo-row-mobile">
                <img src="assets/images/LogoHeader.png" class="logo_main" alt="">
                <?php if ($is_inicio): ?>
                    <img src="assets/images/LogoTopTracer.png" class="logo_main" alt="" style="width: 100px; transform: scaleX(0.1); transform: scaleY(0.5);" >
                <?php endif; ?>
            </div>
            
        </div>
        <!-- /Logo area -->
            <div class="fa-solid fa-user slide-button" v-show="showLogin" v-on:click="toggleModalOptions()" v-cloak>
            <!-- <button class="slide-button">
                <i class="fa-solid fa-user" style="color: #D8BE88; "></i>
            </button> -->
           </div>
        

            <!-- Options -->
            <div class="modal-options-mobile" v-show="showModalOptions" v-cloak>
                <button class="option"  @click="toMyPrifile(email)">
                    <span>Perfil</span>
                </button>
                <form method="POST" style="width: 100%;">
                    <input type="text" hidden value="true" name="logout">
                    <button class="option" type="submit">
                        <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
            <!-- End Options -->


    </div>
    <!-- Side Wrap -->
    <div class="side_wrap" style="z-index: 0;">
        <div class="close">Close</div>
        <div class="panel_top">
            <nav class="menu_main_nav_area">
                <ul id="menu_main_mobile" class="menu_main_nav">
                    <!-- Menu Item: Home -->
                    <li class="menu-item">
                        <a href="<?php echo $ref_rel; ?>inicio">INICIO</a>
                    </li>
                    <!-- <li class="menu-item">
                                                <a href="nuevo-cliente">Registrarse</a>
                                    </li> -->
                    <!-- /Menu Item: Home -->
                    <!-- Menu Item: Features -->
                    <!-- <li class="menu-item menu-item-has-children">
                                        <a href="#">CONÓCENOS</a>
                                        <ul class="sub-menu">
                                            <li class="menu-item">
                                                <a href="<?php echo $ref_rel; ?>sobre-nosotros">Sobre nosotros</a>
                                            </li>
                                            <li class="menu-item" style="display:none;">
                                                <a href="<?php echo $ref_rel; ?>nuestro-equipo">Nuestro equipo</a>
                                            </li>
                                            <li class="menu-item" style="display:none;">
                                                <a href="<?php echo $ref_rel; ?>membresias">Membresías</a>
                                            </li>
                                        </ul>
                                    </li> -->
                    <!-- /Menu Item: Features -->
                    <!-- Menu Item: About -->
                    <li class="menu-item">
                        <a href="<?php echo $ref_rel; ?>eventos">Eventos</a>

                    </li>
                    <!-- /Menu Item: About -->
                    <!-- Menu Item: Events -->
                    <!-- <li class="menu-item">
                                        <a href="<?php echo $ref_rel; ?>galeria">Galería</a>
                                    </li> -->
                    <!-- /Menu Item: Events -->
                    <!-- Menu Item: News -->
                    <!-- <li class="menu-item">
                                        <a href="<?php echo $ref_rel; ?>tienda">Tienda</a>
                                        
                                    </li> -->
                    <!-- /Menu Item: News -->
                    <!-- Menu Item: Pro Shop -->
                    <li class="menu-item">
                        <a href="<?php echo $ref_rel; ?>contactanos">Contáctanos</a>
                    </li>
                    <!-- /Menu Item: Pro Shop -->
                    <!-- Menu Item: Restaurante -->
                    <!-- <li class="menu-item">

                                        <a href="<?php echo $ref_rel; ?>tienda">Restaurante</a>
                                    </li> -->
                    <!-- /Menu Item: Restaurante -->
                </ul>
            </nav>

            <!-- Contact info -->
            <!-- <div class="panel_middle">
                                <div class="contact_field contact_address">
                                    <span class="contact_icon icon-home"></span>
                                    <span class="contact_label contact_address_1"><?php echo $SECCIONES["CONTACTO"]["direccion"][0]; ?></span>
                                    <span class="contact_address_2"></span>
                                </div>
                                <div class="contact_field contact_phone">
                                    <span class="contact_icon icon-phone"></span>
                                    <span class="contact_label contact_phone"><?php echo $SECCIONES["CONTACTO"]["telefono-1"][0]; ?></span>
                                    
                                </div>
                            </div> -->
            <!-- /Contact info -->
            <!-- Booking -->
            <!-- <div class="modal-options" v-show="showModalOptions">
                <button class="option">
                    <i class=" fa-xl"></i>
                    <span>{{ user !== "" ?  ` ${user}` : "Iniciar sesión" }}</span>
                </button>
                <form method="POST" style="width: 100%;">
                    <input type="text" hidden value="true" name="logout">
                    <button class="option" type="submit">
                        <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div> -->

            <div class="booking_link">
                <a href="<?php echo $ref_rel; ?>reservaciones">
                    Reservar
                </a>
            </div>
            <!-- /Booking -->
            <!-- Socials -->
            <!-- <div class="panel_bottom" style="background-color: #020f17;">
                                <div class="contact_socials">
                                    <div class="sc_socials sc_socials_type_icons sc_socials_shape_square sc_socials_size_tiny">
                                        <div class="sc_socials_item">
                                            <a href="#" target="_blank" class="social_icons social_twitter">
                                                <span class="icon-twitter"></span>
                                            </a>
                                        </div>
                                        <div class="sc_socials_item">
                                            <a href="#" target="_blank" class="social_icons social_facebook">
                                                <span class="icon-facebook"></span>
                                            </a>
                                        </div>
                                        <div class="sc_socials_item">
                                            <a href="#" target="_blank" class="social_icons social_gplus">
                                                <span class="icon-gplus"></span>
                                            </a>
                                        </div>
                                        <div class="sc_socials_item">
                                            <a href="#" target="_blank" class="social_icons social_linkedin">
                                                <span class="icon-linkedin"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
            <!-- /Socials -->
        </div>
    </div>
    <!-- /Side Wrap -->
    <div class="mask"></div>
</div>
</div>
<!-- /Header mobile -->

<style>

[v-cloak] {
  display: none;
}

.slide-button {
    position: absolute;
    top: 1.5em; 
    right: 2.5em; 
    color: #D8BE88;
    cursor: pointer;
    z-index: 9999;
}


.home-page .slide-button {
    right: -3em;
}
@media screen and (max-width: 820px) and (min-width: 769px) {
    .home-page .slide-button {
        right: 80px;
    }
}
@media screen and (max-width: 768px) and (min-width: 490px) {
    .home-page .slide-button {
        right: 80px;
    }
}
@media screen and (max-width: 489px) and (min-width: 391px) {
    .home-page .slide-button {
        right: -5em;
    }
}
@media screen and (max-width: 390px) and (min-width: 360px) {
    .home-page .slide-button {
        right: -1.5em;
    }
}
@media screen and (max-width: 389px) and (min-width: 344px) {
    .home-page .slide-button {
        right: 0;
    }
}


    .modal-options-mobile {
        width: 80%;
        height: 80%;
        z-index: 10004;
        position: absolute;
        right: -6.5em;
        top: 5em;
    }

    .modal-button {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        width: 4em !important;
        height: 4em;
        background-color: black;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #C55751;
        margin: 0 1em 0 0;
    }

    .modal-button:hover {
        background-color: #812108;
    }

    .modal-options {
        width: 20%;
        height: 80%;
        z-index: 1000;
        position: absolute;
        right: -4em;
        top: 6em;
    }

    .option {
        background-color: #C55751;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 75%;
        height: 40px;
        color: #D8BE88;
        font-size: 1em;
        margin-bottom: 1px;
        padding: 1.5em 1.5em;
    }

    .option:hover {
        border: 0.5px white solid;
        background-color: #812108;
        color: #D8BE88;
    }

    .option > span {
        white-space: nowrap;  
        overflow: hidden;       
        text-overflow: clip;
    }

    .option > i {
        margin: 0.4em;
    }

    .logo-row-mobile {
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        padding: 0.5em 0;
        gap: 0.5em;
    }

    .logo-row-mobile img {
        max-width: 120px;
        height: auto;
    }

    .logo-row-mobile img:first-child {
        margin-left: 0;
        padding-left: 30px;
    }

    @media screen and (max-width: 480px) {
        .logo-row-mobile {
            flex-direction: column;
        }

        .logo-row-mobile img {
            max-width: 160px;
        }
    }
</style>