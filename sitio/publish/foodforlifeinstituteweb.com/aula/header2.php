<?php
if ($_SESSION["logged_in"]) {
    $email = $_SESSION["usuario"]->EMAIL;
    ?>
    <style></style>
        .header-login .inicio {
            display: none;
        }

        #link-shopping {
            display: none;
        }
    </style>
<?php } else { ?>
    <style>
        .cerrar {
            display: none;
        }
    </style>
<?php } ?>
<header>
    <!-- Main Menu Start -->
    <div class="site-navigation main_menu menu-style-2" id="mainmenu-area">
        <nav class="navbar navbar-expand-xl">
            <div class="container-fluid">
                <a class="navbar-brand dimension" href="https://www.foodforlifeinstitute.com/">
                    <img src="<?= $ref_rel; ?>assets/images/foodforlife/logo.png" alt="Food for Life Institute"
                        class="img-fluid">
                </a>
                <div class="header-login cerrar hddn" style="margin-right: 50px">
                    <ul class="acorh">
                        <li><a href="#"><i class="far fa-user-circle icon-xl"
                                    style="font-size:50px; color:#5C7764"></i></a>
                            <ul style="position: absolute;background: white; width: 100px;">
                                <div class="dropdown-divider"></div>
                                <li> <a href='<?= $ref_rel; ?>bienvenida-inicio&email=<?php echo $email; ?>'>Mis
                                        cursos</a></li>
                                <div class="dropdown-divider"></div>
                                <li> <a
                                        href='<?= $ref_rel; ?>bienvenida-inicio&email=<?php echo $email; ?>&seccion=calendario'>Calendario</a>
                                </li>
                                <div class="dropdown-divider"></div>
                                <li> <a href='<?= $ref_rel; ?>editar-usuario'>Editar Usuario</a></li>
                                <div class="dropdown-divider"></div>
                                <li><a href="<?= $ref_rel; ?>login&logout=true">Cerrar sesión</a></li>
                                <div class="dropdown-divider regresar-sitio" style="display: none;"></div>
                                <li class="nav-item regresar-sitio" style="display: none;"><a
                                        href="<?= $ref_rel; ?>inicio" class="nav-link">Regresar al sitio</a></li>
                            </ul>
                        </li>

                    </ul>
                    <!-- <a href="#" class="btn btn-main btn-sm">Sign up</a> -->
                </div>
                <!-- Toggler -->
                <button class="navbar-toggler q" type="button" data-toggle="collapse" data-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="fa fa-bars"></span>
                </button>

                <!-- Collapse -->
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav mx-auto">
                        <!-- <li class="nav-item ">
                                <a href="<?= $ref_rel; ?>inicio" class="nav-link" id="navbar3">
                                    Home
                                </a>
                            </li> -->
                        <!-- <li class="nav-item">
                                <a href="<?= $ref_rel; ?>nosotros" class="nav-link">
                                   Nosotros
                                </a>
                            </li> -->
                        <!-- <li class="nav-item">
                                <a href="<?= $ref_rel; ?>diplomados" class="nav-link" id="navbar3">
                                    Diplomados
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $ref_rel; ?>talleres" class="nav-link" id="navbar3">
                                    Drop Ins
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $ref_rel; ?>congreso" class="nav-link" id="navbar3">
                                    Congreso
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $ref_rel; ?>mstrauss" class="nav-link" id="navbar3">
                                    Monica Strauss
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= $ref_rel; ?>contacto" class="nav-link">
                                    Contacto
                                </a>
                            </li> -->
                        <li class="nav-item">
                            <a href="https://www.foodforlifeinstitute.com/food-coach" class="nav-link">
                                Food Coach
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="https://www.foodforlifeinstitute.com/talleres" class="nav-link" id="navbar3">
                                Talleres
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="https://www.foodforlifeinstitute.com/nosotros-historia-food-for-life"
                                class="nav-link">
                                Food for Life
                            </a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center mx-lg-4">
                        <!-- <div class="header-socials social-links d-none d-lg-none d-xl-block header-shopping">
                            <a href="https://tiendamonicastrauss.com/" id="link-shopping" class="ml-0"
                                target="_blank"><i id="icon-cart" class="las la-shopping-cart"></i></a>
                        </div> -->
                    </div>
                    <div class="header-login">
                        <a href="<?= $ref_rel; ?>login" class="btn inicio btn-solid-border btn-sm ">Inicia sesión</a>
                        <!-- <a href="#" class="btn btn-main btn-sm">Sign up</a> -->
                    </div>
                    <div class="header-login cerrar oculto" style="margin-right: 50px">
                        <ul class="acorp">
                            <li><a href="#"><i class="far fa-user-circle icon-xl"
                                        style="font-size:50px; color:#5C7764"></i></a>
                                <ul style="position: absolute;background: white; width: 100px;">
                                    <div class="dropdown-divider"></div>
                                    <li> <a href='<?= $ref_rel; ?>bienvenida-inicio&email=<?php echo $email; ?>'>Mis
                                            cursos</a></li>
                                    <div class="dropdown-divider"></div>
                                    <li> <a
                                            href='<?= $ref_rel; ?>bienvenida-inicio&email=<?php echo $email; ?>&seccion=calendario'>Calendario</a>
                                    </li>
                                    <div class="dropdown-divider"></div>
                                    <li> <a href='<?= $ref_rel; ?>editar-usuario'>Editar Usuario</a></li>
                                    <div class="dropdown-divider"></div>
                                    <li><a href="<?= $ref_rel; ?>login&logout=true">Cerrar sesión</a></li>
                                    <div class="dropdown-divider regresar-sitio" style="display: none;"></div>
                                    <li class="nav-item regresar-sitio" style="display: none;"><a
                                            href="https://www.foodforlifeinstitute.com/" class="nav-link">Regresar al
                                            sitio</a></li>
                                </ul>
                            </li>

                        </ul>
                        <!-- <a href="#" class="btn btn-main btn-sm">Sign up</a> -->
                    </div>
                </div> <!-- / .navbar-collapse -->
            </div> <!-- / .container -->
        </nav>
    </div>
</header>
<style type="text/css">
    @media handheld,
    only screen and (max-width: 1024px) {
        .oculto {
            display: none;
        }

        .dimension {
            width: 40%;
            height: auto;
        }
    }

    @media only screen and (min-width: 1025px) {
        .hddn {
            display: none;
        }
    }
</style>