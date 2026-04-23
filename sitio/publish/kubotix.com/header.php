
    <header id="header" class="header-area header-3">
        <div class="main-navbar-area sticky-header">
            <div class="main-responsive-nav">
                <div class="container">
                    <div class="main-responsive-menu">
                        <div class="logo">
                            <a href="inicio">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["header-logo-white"][0]; ?>" alt="Logo" style="width:140px">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["header-logo-black"][0]; ?>" alt="Logo" style="width:140px">
                            </a>
                        </div>
                        <!-- <div class="switch-toggle">
                            <input type="checkbox" data-switch-theme="dark-light" onchange="toggleTheme()">
                            <span class="toggle-slider"></span>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="main-nav">
                <div class="container">
                    <nav class="navbar navbar-expand-md navbar-light">
                        <a class="navbar-brand" href="inicio">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["header-logo-white"][0]; ?>" alt="Logo" style="width:140px">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["Header"]["header-logo-black"][0]; ?>" alt="Logo" style="width:140px">
                        </a>
                        <div class="collapse navbar-collapse mean-menu">
                            <ul class="navbar-nav ms-auto" id="menu">
                                <ul class="navbar-nav ms-auto" id="menu">
                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>inicio" class="nav-link"><?php echo $SECCIONES["Header"]["header-primer-link"][0]; ?></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="inicio#apps" class="nav-link"><?php echo $SECCIONES["Header"]["header-segundo-link"][0]; ?></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>blog" class="nav-link"><?php echo $SECCIONES["Header"]["header-tercer-link"][0]; ?></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="inicio#contacto" class="nav-link"><?php echo $SECCIONES["Header"]["header-cuarto-link"][0]; ?></a>
                                    </li>
                                    <!-- <li class="switch-toggle">
                                        <input type="checkbox" data-switch-theme="dark-light" onchange="toggleTheme()">
                                        <span class="toggle-slider"></span>
                                    </li> -->
                                    <li class="cta-btn">
                                        <a  href="<?php echo json_decode($SECCIONES["Header"]["header-boton"][0], true)["link"]; ?>" class="btn secondary-btn"><?php echo json_decode($SECCIONES["Header"]["header-boton"][0], true)["texto"]; ?></a>
                                    </li>
                                </ul>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Start Go to Top -->
    <div class="go-top"><i class="fal fa-angle-up"></i></div>
    <!-- End Go to Top -->
    <!-- Start Go to Top -->
    <a href="<?php echo $SECCIONES["Header"]["whatsapp-link"][0]; ?>">
        <div class="go-whatsapp"><i class="fa-brands fa-whatsapp"></i></div>
    </a>
    
    <!-- End Go to Top -->