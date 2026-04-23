<style>
    .hero.is-fullheight {
        min-height: auto !important;
    }
</style>

<header class="hero product-hero is-fullheight is-relative is-night">
    <nav class="navbar navbar-wrapper navbar-fade navbar-light is-transparent">
        <div class="container">
            <!-- Brand -->
            <div class="navbar-brand">
                <a class="navbar-item" href="<?=$ref_rel;?>inicio">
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
                <div class="custom-burger only-desktop " data-targt="">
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
               <!--  <div class="only-mobile navbar-translate">
                    <a href="./inicio">
                        <img src="./assets/img/clever/mexico.png" alt="">
                    </a>
                    <a href="./en">
                        <img src="./assets/img/clever/united-states.png" alt="">
                    </a>
                </div> -->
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
                    
                   
                </div>
                <!-- Navbar end -->
                <div class="navbar-end">
                    <!-- Signup button -->
                    <div class="navbar-item" style="gap: 1rem;">
                        <!-- <a class="navbar-translate" href="./inicio">
                            <img src="./assets/img/clever/mexico.png" alt="">
                        </a>
                        <a class="navbar-translate" href="./en">
                            <img src="./assets/img/clever/united-states.png" alt="">
                        </a> -->
                        <a id="#signup-btn" href="<?php echo json_decode($SECCIONES["HEADER"]["menu-button"][0], true)["link"]; ?>" target="_blank" class="button button-signup btn-outlined is-bold btn-align light-btn rounded raised">
                            <?php echo translate(json_decode($SECCIONES["HEADER"]["menu-button"][0], true)["texto"]); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Side navigation -->
<?php include "leftnav.php"; ?>
<!-- /Side navigation -->