<header class="hero product-hero is-fullheight is-relative is-night">
    <nav class="navbar navbar-wrapper navbar-fade navbar-light is-transparent">
        <div class="container">
            <!-- Brand -->
            <div class="navbar-brand">
                <a class="navbar-item" href="#">
                    <img class="light-logo header-logo" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["large-white-logo"][0]; ?>" alt="">
                    <img class="dark-logo header-logo" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["large-color-logo"][0]; ?>" alt="">
                </a>
                <!-- Sidebar Trigger -->
                <a id="navigation-trigger" class="navbar-item hamburger-btn" href="javascript:void(0);">
                    <span class="menu-toggle">
                        <span class="icon-box-toggle">
                            <span class="rotate">
                                <i class="icon-line-top"></i>
                                <i class="icon-line-center"></i>
                                <i class="icon-line-bottom"></i>
                            </span>
                        </span>
                    </span>
                </a>
                <!-- Responsive toggle -->
                <div class="custom-burger only-desktop" data-target="">
                    <a id="" class="responsive-btn" href="javascript:void(0);">
                        <span class="menu-toggle">
                            <span class="icon-box-toggle">
                                <span class="rotate">
                                    <i class="icon-line-top"></i>
                                    <i class="icon-line-center"></i>
                                    <i class="icon-line-bottom"></i>
                                </span>
                            </span>
                        </span>
                    </a>
                </div>
                <!-- /Responsive toggle -->
                <div class="only-mobile navbar-translate">
                    <a href="./inicio">
                        <img src="./assets/img/clever/mexico.png" alt="">
                    </a>
                    <a href="./en">
                        <img src="./assets/img/clever/united-states.png" alt="">
                    </a>
                </div>
            </div>
            <!-- Navbar menu -->
            <div class="navbar-menu">
                <!-- Navbar Start -->
                <div class="navbar-start">
                    <!-- Navbar item -->
                    <a class="navbar-item is-slide" href="<?=$ref_rel;?>">
                        Inicio
                    </a>
                    <!-- Navbar item -->
                    <?php include "servicios-navbar-item.php"; ?>                                       
                    <!-- Navbar item -->
                    <a class="navbar-item is-slide" href="<?=$ref_rel;?>blog">
                        Blog
                    </a>
                    <!-- Navbar item -->
                    <a class="navbar-item is-slide" href="<?php echo json_decode($SECCIONES["HEADER"]["menu-item-1"][0], true)["link"]; ?>">
                        <?php echo translate(json_decode($SECCIONES["HEADER"]["menu-item-1"][0], true)["texto"]); ?>
                    </a> 
                    <!-- Navbar item -->
                    <a class="navbar-item is-slide" href="<?php echo json_decode($SECCIONES["HEADER"]["menu-item-2"][0], true)["link"]; ?>">
                        <?php echo translate(json_decode($SECCIONES["HEADER"]["menu-item-2"][0], true)["texto"]); ?>
                    </a>
                    
                </div>
                <!-- Navbar end -->
                <div class="navbar-end">
                    <!-- Signup button -->
                    <div class="navbar-item" style="gap: 1rem;">
                        <a class="navbar-translate" href="./inicio">
                            <img src="./assets/img/clever/mexico.png" alt="">
                        </a>
                        <a class="navbar-translate" href="./en">
                            <img src="./assets/img/clever/united-states.png" alt="">
                        </a>
                        <a id="#signup-btn" href="<?php echo json_decode($SECCIONES["HEADER"]["menu-button"][0], true)["link"]; ?>" target="_blank" class="button button-signup btn-outlined is-bold btn-align light-btn rounded raised">
                            <?php echo translate(json_decode($SECCIONES["HEADER"]["menu-button"][0], true)["texto"]); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!--Star Fall-->
    <div class='starfall'>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
        <div class='falling-star'></div>
    </div>
    <!-- Hero image -->
    <div id="main-hero" class="hero-body">
        <div class="container has-text-centered">
            <div class="columns is-vcentered">
                <div class="column is-5 signup-column has-text-left">
                    <h1 class="title main-title text-bold is-2">
                        <?php echo translate($SECCIONES["HEADER"]["hero-title"][0]); ?>
                    </h1>
                    <h2 class="subtitle is-5 no-margin-bottom body-color">
                        <?php echo translate($SECCIONES["HEADER"]["hero-subtitle"][0]); ?>
                    </h2>
                    <br>
                    <!-- Signup form -->
                    <div class="signup-block is-rounded">
                        <div class="buttons">
                            <a href="<?php echo json_decode($SECCIONES["HEADER"]["hero-button-1"][0], true)["link"]; ?>" class="button button-cta is-bold btn-align white-btn is-rounded">
                                <?php echo translate(json_decode($SECCIONES["HEADER"]["hero-button-1"][0], true)["texto"]); ?>
                            </a>
                            <a href="<?php echo json_decode($SECCIONES["HEADER"]["hero-button-2"][0], true)["link"]; ?>" target="_blank" class="button button-cta is-bold btn-align primary-btn is-rounded raised">
                                <?php echo translate(json_decode($SECCIONES["HEADER"]["hero-button-2"][0], true)["texto"]); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="column is-7">
                    <!-- Hero mockup -->
                    <figure class="image">
                        <img class="animated preFadeInUp fadeInUp" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["hero-image"][0]; ?>" alt="">
                    </figure>
                </div>
            </div>
        </div>
    </div>
    <!--Hero Foot marquee-->
    <div class="hero-foot">
        <div class="marquee-container is-night">
            <div class="marquee crypto-marquee">
                <div class="marquee-inner">
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-1p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-1"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-2p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-2"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-3p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-3"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-4p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-4"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-5p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-5"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-6p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-6"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-7p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-7"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-8p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-8"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-9p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate( $SECCIONES["HEADER"]["carousel-item-9"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-10p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-10"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-11p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-11"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-12p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-12"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-13p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-13"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-14p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-14"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-15p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-15"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-16p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-16"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-17p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-17"][0]); ?></span>
                        </div>
                    </div>
                    <div class="marquee-item">
                        <img class="currency-icon" src="<?php echo $global_public_repo . '/' . $SECCIONES["HEADER"]["carousel-item-18p"][0]; ?>" alt="">
                        <div>
                            <span><?php echo translate($SECCIONES["HEADER"]["carousel-item-18"][0]); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>


<!-- Side navigation -->
<?php include "leftnav.php"; ?>
<!-- /Side navigation -->