
<!-- Start Preloader Area -->
<div class="preloader-area">
    <div class="spinner">
        <div class="inner">
            <div class="disc"></div>
            <div class="disc"></div>
            <div class="disc"></div>
        </div>
    </div>
</div>
<!-- End Preloader Area -->

<?php if ($_REQUEST["view"] === "inicio"): ?>
<!-- Start Main Header Area -->
<header class="main-header-area">
    <!-- Start Top Header Area -->
    <!-- <div class="header-information">Header Information</div> -->
    <!-- <div class="top-header-area bg-transparent">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-9 col-md-12">
                    <ul class="top-header-information">
                        <li>
                            <i class="flaticon-phone-call"></i>
                            <a href="tel:9885394203">+988 5394 203</a>
                        </li>

                        <li>
                            <i class="flaticon-mail"></i>
                            <a href="/cdn-cgi/l/email-protection#c5b5b6bca9aa85a2a8a4aca9eba6aaa8"><span class="__cf_email__" data-cfemail="6616151f0a0926010b070f0a4805090b">[email&#160;protected]</span></a>
                        </li>

                        <li>
                            <i class="flaticon-placeholder"></i>
                            3 Edgar Buildings, George Street, England, BA1 2FJ.
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-12">
                    <ul class="top-header-optional">
                        <li>
                            <a href="#" target="_blank">
                                <i class='bx bxl-facebook'></i>
                            </a>
                            <a href="#" target="_blank">
                                <i class='bx bxl-twitter'></i>
                            </a>
                            <a href="#" target="_blank">
                                <i class='bx bxl-pinterest-alt'></i>
                            </a>
                            <a href="#" target="_blank">
                                <i class='bx bxl-instagram'></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div> -->
    <!-- End Top Header Area -->

    <!-- Start Navbar Area -->
    <div class="navbar-area p-relative-color">
        <div class="main-responsive-nav">
            <div class="container">
                <div class="main-responsive-menu">
                    <div class="logo">
                        <a class="main-header-area__logo" href="<?=$ref_rel;?>inicio">
                            <!-- <img src="assets/images/logo.png" class="black-logo" alt="image">
                            <img src="assets/images/logo-2.png" class="white-logo" alt="image"> -->
                            <img src="assets/images/logo-nutrifit.webp" class="black-logo black-nutrifit h-logo-desk" alt="image">
                            <img src="assets/images/logo-nutrifit.webp" class="white-logo h-logo-desk" alt="image">
                            <p class="main-header-area__text-logo main-header-area__text-logo-mobile">SOY . NUTRIFIT</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-navbar">
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light">
                    <a class="navbar-brand main-header-area__logo" href="<?=$ref_rel;?>inicio">
                        <!-- <img src="assets/images/logo.png" class="black-logo" alt="image">
                        <img src="assets/images/logo-2.png" class="white-logo" alt="image"> -->
                        <img src="assets/images/logo-nutrifit.webp" class="black-logo black-nutrifit h-logo-desk" alt="image">
                        <img src="assets/images/logo-nutrifit.webp" class="white-logo h-logo-desk" alt="image">
                        <p class="main-header-area__text-logo">SOY . NUTRIFIT</p>
                    </a>

                    <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                        <ul class="navbar-nav m-auto">
                            <li class="nav-item">
                                <a href="<?=$ref_rel;?>inicio" class="nav-link active">
                                    Inicio
                                    <!-- <i class='bx bx-caret-down'></i> -->
                                </a>

                                <!-- <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="index.html" class="nav-link">Home Demo - 1</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="index-2.html" class="nav-link">Home Demo - 2</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="index-3.html" class="nav-link">Home Demo - 3</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="index-4.html" class="nav-link active">Home Demo - 4</a>
                                    </li>
                                </ul> -->
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    Cursos
                                    <i class='bx bx-caret-down'></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>courses" class="nav-link">Cursos</a>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a href="courses-1.html" class="nav-link">Courses (3 in Row)</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="courses-2.html" class="nav-link">Courses (Full Width)</a>
                                    </li> -->

                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>membership-levels" class="nav-link">Niveles de membresía</a>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>become-coaches" class="nav-link">Conviértete en entrenador</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="courses-details.html" class="nav-link">Courses Details</a>
                                    </li> -->
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a href="<?=$ref_rel;?>services" class="nav-link">
                                    Servicios
                                    <!-- <i class='bx bx-caret-down'></i> -->
                                </a>

                                <!-- <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>consultas" class="nav-link">Consultas</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>S32" class="nav-link">S32</a>
                                    </li>
                                </ul> -->
                            </li>

                            <li class="nav-item">
                                <a href="<?=$ref_rel;?>consultas" class="nav-link">
                                    Consultas
                                    <!-- <i class='bx bx-caret-down'></i> -->
                                </a>
                            </li>

                            <!-- <li class="nav-item">
                                <a href="<?=$ref_rel;?>products" class="nav-link">
                                    Productos 
                                    <i class='bx bx-caret-down'></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="products-grid.html" class="nav-link">Products Grid</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="cart.html" class="nav-link">Cart</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="wishlist.html" class="nav-link">Wishlist</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="checkout.html" class="nav-link">Checkout</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="my-account.html" class="nav-link">My Account</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="products-details.html" class="nav-link">Products Details</a>
                                    </li>
                                </ul>
                            </li> -->

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    Páginas 
                                    <i class='bx bx-caret-down'></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>about" class="nav-link">Acerca de</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>coaches" class="nav-link">Entrenadores</a>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>events" class="nav-link">Eventos</a>
                                    </li> -->

                                    <li class="nav-item">
                                        <a href="<?=$ref_rel;?>success-story" class="nav-link">Historia de éxito</a>
                                    </li>

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>purchase-guide" class="nav-link">Guía de compra</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>pricing" class="nav-link">Precios</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>gallery" class="nav-link">Galería</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>faq" class="nav-link">Preguntas frecuentes</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>online-booking" class="nav-link">Reserva en línea</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>book-appointment" class="nav-link">Reservar una cita</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>terms-of-service" class="nav-link">Términos de servicio</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="<?=$ref_rel;?>privacy-policy" class="nav-link">Política de privacidad</a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            Coaches 
                                            <i class='bx bx-caret-down'></i>
                                        </a>

                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a href="coaches.html" class="nav-link">Coaches</a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="coaches-details.html" class="nav-link">Coaches Details</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            Events 
                                            <i class='bx bx-caret-down'></i>
                                        </a>

                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a href="events.html" class="nav-link">Events</a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="events-details.html" class="nav-link">Events Details</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a href="success-story.html" class="nav-link">Success Story</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="purchase-guide.html" class="nav-link">Purchase Guide</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="pricing.html" class="nav-link">Pricing</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="gallery.html" class="nav-link">Gallery</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="faq.html" class="nav-link">FAQ</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            Users 
                                            <i class='bx bx-caret-down'></i>
                                        </a>

                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a href="login.html" class="nav-link">Login</a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="register.html" class="nav-link">Register</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link">
                                            Others 
                                            <i class='bx bx-caret-down'></i>
                                        </a>

                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a href="online-booking.html" class="nav-link">Online Booking</a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="book-appointment.html" class="nav-link">Book Appointment</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a href="error-404.html" class="nav-link">404 Error</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="terms-of-service.html" class="nav-link">Terms of Service</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="privacy-policy.html" class="nav-link">Privacy Policy</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="coming-soon.html" class="nav-link">Coming Soon</a>
                                    </li> -->
                                </ul>
                            </li>

                            <!-- <li class="nav-item">
                                <a href="<?=$ref_rel;?>blog" class="nav-link">
                                    Blog 
                                    <i class='bx bx-caret-down'></i>
                                </a>

                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="blog-1.html" class="nav-link">Blog (2 in Row)</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="blog-2.html" class="nav-link">Blog (3 in Row)</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="blog-3.html" class="nav-link">Blog (Full Width)</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="blog-details.html" class="nav-link">Blog Details</a>
                                    </li>
                                </ul>
                            </li> -->

                            <!-- <li class="nav-item">
                                <a href="<?=$ref_rel;?>acerca-de" class="nav-link">Conoce más</a>
                            </li> -->

                            <!-- <li class="nav-item">
                                <a href="<?=$ref_rel;?>contact" class="nav-link">Contacto</a>
                            </li> -->
                        </ul>

                        <div class="others-options d-flex align-items-center">
                            <!-- <div class="option-item">
                                <div class="cart-btn">
                                    <a href="#">
                                        <i class='flaticon-shopping-cart'></i>
                                        <span>2</span>
                                    </a>
                                </div>
                            </div>

                            <div class="option-item">
                                <div class="search-box">
                                    <i class='flaticon-search'></i>
                                </div>
                            </div> -->
                            
                            <div class="option-item">
                                <div class="navbar-btn">
                                    <?php if ($_SESSION["usuario"]): ?>
                                        <ul class="navbar-nav m-auto">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">
                                                    <i class="bx bxs-user" style="font-size: 20px;"></i> <?= $_SESSION["usuario"]->NOMBRE ?>
                                                </a>

                                                <ul class="dropdown-menu">
                                                    <li class="nav-item">
                                                        <a href="<?=$ref_rel;?>mis-consultas" class="nav-link">Mis Consultas</a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a href="<?=$ref_rel;?>login?logout=true" class="nav-link">Cerrar Sesión</a>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    <?php else: ?>
                                        <a href="<?=$ref_rel;?>login" class="default-btn navbar-area__btn">Inicia Sesión<!--  <i class="flaticon-pointer"></i> --></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <div class="others-option-for-responsive">
            <div class="container">
                <div class="dot-menu">
                    <div class="inner">
                        <div class="circle circle-one"></div>
                        <div class="circle circle-two"></div>
                        <div class="circle circle-three"></div>
                    </div>
                </div>
                
                <div class="container">
                    <div class="option-inner d-flex justify-content-center">
                        <div class="others-options d-flex align-items-center">
                            <!-- <div class="option-item">
                                <div class="cart-btn">
                                    <a href="#">
                                        <i class='flaticon-shopping-cart'></i>
                                        <span>2</span>
                                    </a>
                                </div>
                            </div>

                            <div class="option-item">
                                <div class="search-box">
                                    <i class='flaticon-search'></i>
                                </div>
                            </div> -->
                            
                            <div class="option-item">
                                <div class="navbar-btn">
                                    <?php if ($_SESSION["usuario"]): ?>
                                        <a href="#" class="nav-link nav-sesion-item nav-sesion-user">
                                            <i class="bx bxs-user" style="font-size: 20px;"></i> <?= $_SESSION["usuario"]->NOMBRE ?>
                                        </a>
                                        <a href="<?=$ref_rel;?>mis-consultas" class="nav-link nav-sesion-item">Mis Consultas</a>
                                        <a href="<?=$ref_rel;?>login?logout=true" class="nav-link nav-sesion-item">Cerrar Sesión</a>
                                    <?php else: ?>
                                        <a href="<?=$ref_rel;?>login" class="default-btn navbar-area__btn">Inicia Sesión<!--  <i class="flaticon-pointer"></i> --></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Navbar Area -->
</header>
<!-- End Main Header Area -->    
<?php else: ?>
<!-- Start Top Header Area -->
<!-- <div class="header-information">Header Information</div> -->
        
<!-- <div class="top-header-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9 col-md-12">
                <ul class="top-header-information">
                    <li>
                        <i class="flaticon-phone-call"></i>
                        <a href="tel:9885394203">+988 5394 203</a>
                    </li>

                    <li>
                        <i class="flaticon-mail"></i>
                        <a href="/cdn-cgi/l/email-protection#215152584d4e61464c40484d0f424e4c"><span class="__cf_email__" data-cfemail="700003091c1f30171d11191c5e131f1d">[email&#160;protected]</span></a>
                    </li>

                    <li>
                        <i class="flaticon-placeholder"></i>
                        3 Edgar Buildings, George Street, England, BA1 2FJ.
                    </li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-12">
                <ul class="top-header-optional">
                    <li>
                        <a href="#" target="_blank">
                            <i class='bx bxl-facebook'></i>
                        </a>
                        <a href="#" target="_blank">
                            <i class='bx bxl-twitter'></i>
                        </a>
                        <a href="#" target="_blank">
                            <i class='bx bxl-instagram'></i>
                        </a>
                        <a href="#" target="_blank">
                            <i class='bx bxl-linkedin'></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div> -->
<!-- End Top Header Area -->

<!-- Start Navbar Area -->
<div class="navbar-area">
    <div class="main-responsive-nav">
        <div class="container">
            <div class="main-responsive-menu">
                <div class="logo">
                    <a class="main-header-area__logo" href="<?=$ref_rel;?>inicio">
                        <!-- <img src="assets/images/logo.png" class="black-logo" alt="image">
                        <img src="assets/images/logo-2.png" class="white-logo" alt="image"> -->
                        <img src="assets/images/logo-nutrifit.webp" class="black-logo black-nutrifit h-logo-desk" alt="image">
                        <img src="assets/images/logo-nutrifit.webp" class="white-logo h-logo-desk" alt="image">
                        <p class="main-header-area__text-logo main-header-area__text-logo-mobile">SOY . NUTRIFIT</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-navbar">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand main-header-area__logo" href="<?=$ref_rel;?>inicio">
                    <!-- <img src="assets/images/logo.png" class="black-logo" alt="image">
                    <img src="assets/images/logo-2.png" class="white-logo" alt="image"> -->
                    <img src="assets/images/logo-nutrifit.webp" class="black-logo black-nutrifit h-logo-desk" alt="image">
                    <img src="assets/images/logo-nutrifit.webp" class="white-logo h-logo-desk" alt="image">
                    <p class="main-header-area__text-logo">SOY . NUTRIFIT</p>
                </a>

                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav m-auto">
                        <li class="nav-item">
                            <a href="<?=$ref_rel;?>inicio" class="nav-link <?php echo $_REQUEST["view"] === "inicio" ? 'active' : ''; ?>">
                                Inicio
                                <!-- <i class='bx bx-caret-down'></i> -->
                            </a>

                            <!-- <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="index.html" class="nav-link">Home Demo - 1</a>
                                </li>

                                <li class="nav-item">
                                    <a href="index-2.html" class="nav-link">Home Demo - 2</a>
                                </li>

                                <li class="nav-item">
                                    <a href="index-3.html" class="nav-link">Home Demo - 3</a>
                                </li>

                                <li class="nav-item">
                                    <a href="index-4.html" class="nav-link">Home Demo - 4</a>
                                </li>
                            </ul> -->
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link <?php echo $_REQUEST["view"] === "courses" || $_REQUEST["view"] === "membership-levels" || $_REQUEST["view"] === "become-coaches" ? 'active' : ''; ?>">
                                Cursos
                                <i class='bx bx-caret-down'></i>
                            </a>

                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>courses" class="nav-link <?php echo $_REQUEST["view"] === "courses" ? 'active' : ''; ?>">Cursos</a>
                                </li>

                                <!-- <li class="nav-item">
                                    <a href="courses-2.html" class="nav-link">Courses (Full Width)</a>
                                </li> -->

                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>membership-levels" class="nav-link <?php echo $_REQUEST["view"] === "membership-levels" ? 'active' : ''; ?>">Niveles de membresía</a>
                                </li>

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>become-coaches" class="nav-link <?php echo $_REQUEST["view"] === "become-coaches" ? 'active' : ''; ?>">Conviértete en entrenador</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="courses-details.html" class="nav-link">Courses Details</a>
                                </li> -->
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="<?=$ref_rel;?>services" class="nav-link <?php echo $_REQUEST["view"] === "services" ? 'active' : ''; ?>">
                                Servicios 
                                <!-- <i class='bx bx-caret-down'></i> -->
                            </a>

                            <!-- <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>consultas" class="nav-link <?php echo $_REQUEST["view"] === "consultas" ? 'active' : ''; ?>">Consultas</a>
                                </li>

                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>S32" class="nav-link <?php echo $_REQUEST["view"] === "S32" ? 'active' : ''; ?>">S32</a>
                                </li>
                            </ul> -->
                        </li>
                        
                        <li class="nav-item">
                            <a href="<?=$ref_rel;?>consultas" class="nav-link <?php echo $_REQUEST["view"] === "consultas" ? 'active' : ''; ?>">
                                Consultas
                                <!-- <i class='bx bx-caret-down'></i> -->
                            </a>
                        </li>

                        <!-- <li class="nav-item">
                            <a href="<?=$ref_rel;?>products" class="nav-link <?php echo $_REQUEST["view"] === "products" ? 'active' : ''; ?>">
                                Productos 
                                <i class='bx bx-caret-down'></i>
                            </a>

                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="products-grid.html" class="nav-link">Products Grid</a>
                                </li>

                                <li class="nav-item">
                                    <a href="cart.html" class="nav-link">Cart</a>
                                </li>

                                <li class="nav-item">
                                    <a href="wishlist.html" class="nav-link">Wishlist</a>
                                </li>

                                <li class="nav-item">
                                    <a href="checkout.html" class="nav-link">Checkout</a>
                                </li>

                                <li class="nav-item">
                                    <a href="my-account.html" class="nav-link">My Account</a>
                                </li>

                                <li class="nav-item">
                                    <a href="products-details.html" class="nav-link">Products Details</a>
                                </li>
                            </ul>
                        </li> -->

                        <li class="nav-item">
                            <a href="#" class="nav-link <?php echo $_REQUEST["view"] === "about" || $_REQUEST["view"] === "coaches" || $_REQUEST["view"] === "events" || $_REQUEST["view"] === "success-story" || $_REQUEST["view"] === "purchase-guide" || $_REQUEST["view"] === "pricing" || $_REQUEST["view"] === "gallery" || $_REQUEST["view"] === "faq" || $_REQUEST["view"] === "online-booking" || $_REQUEST["view"] === "book-appointment" || $_REQUEST["view"] === "terms-of-service" || $_REQUEST["view"] === "privacy-policy" ? 'active' : ''; ?>">
                                Páginas 
                                <i class='bx bx-caret-down'></i>
                            </a>

                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>about" class="nav-link <?php echo $_REQUEST["view"] === "about" ? 'active' : ''; ?>">Acerca de</a>
                                </li>

                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>coaches" class="nav-link <?php echo $_REQUEST["view"] === "coaches" ? 'active' : ''; ?>">Entrenadores</a>
                                </li>

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>events" class="nav-link <?php echo $_REQUEST["view"] === "events" ? 'active' : ''; ?>">Eventos</a>
                                </li> -->

                                <li class="nav-item">
                                    <a href="<?=$ref_rel;?>success-story" class="nav-link <?php echo $_REQUEST["view"] === "success-story" ? 'active' : ''; ?>">Historia de éxito</a>
                                </li>

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>purchase-guide" class="nav-link <?php echo $_REQUEST["view"] === "purchase-guide" ? 'active' : ''; ?>">Guía de compra</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>pricing" class="nav-link <?php echo $_REQUEST["view"] === "pricing" ? 'active' : ''; ?>">Precios</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>gallery" class="nav-link <?php echo $_REQUEST["view"] === "gallery" ? 'active' : ''; ?>">Galería</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>faq" class="nav-link <?php echo $_REQUEST["view"] === "faq" ? 'active' : ''; ?>">Preguntas frecuentes</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>online-booking" class="nav-link <?php echo $_REQUEST["view"] === "online-booking" ? 'active' : ''; ?>">Reserva en línea</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>book-appointment" class="nav-link <?php echo $_REQUEST["view"] === "book-appointment" ? 'active' : ''; ?>">Reservar una cita</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>terms-of-service" class="nav-link <?php echo $_REQUEST["view"] === "terms-of-service" ? 'active' : ''; ?>">Términos de servicio</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="<?=$ref_rel;?>privacy-policy" class="nav-link <?php echo $_REQUEST["view"] === "privacy-policy" ? 'active' : ''; ?>">Política de privacidad</a>
                                </li> -->

                                <!-- <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        Coaches 
                                        <i class='bx bx-caret-down'></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="coaches.html" class="nav-link">Coaches</a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="coaches-details.html" class="nav-link">Coaches Details</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        Events 
                                        <i class='bx bx-caret-down'></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="events.html" class="nav-link">Events</a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="events-details.html" class="nav-link">Events Details</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="success-story.html" class="nav-link">Success Story</a>
                                </li>

                                <li class="nav-item">
                                    <a href="purchase-guide.html" class="nav-link">Purchase Guide</a>
                                </li>

                                <li class="nav-item">
                                    <a href="pricing.html" class="nav-link">Pricing</a>
                                </li>

                                <li class="nav-item">
                                    <a href="gallery.html" class="nav-link">Gallery</a>
                                </li>

                                <li class="nav-item">
                                    <a href="faq.html" class="nav-link">FAQ</a>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        Users 
                                        <i class='bx bx-caret-down'></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="login.html" class="nav-link">Login</a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="register.html" class="nav-link">Register</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        Others 
                                        <i class='bx bx-caret-down'></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="online-booking.html" class="nav-link">Online Booking</a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="book-appointment.html" class="nav-link">Book Appointment</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="error-404.html" class="nav-link">404 Error</a>
                                </li>

                                <li class="nav-item">
                                    <a href="terms-of-service.html" class="nav-link">Terms of Service</a>
                                </li>

                                <li class="nav-item">
                                    <a href="privacy-policy.html" class="nav-link">Privacy Policy</a>
                                </li>

                                <li class="nav-item">
                                    <a href="coming-soon.html" class="nav-link">Coming Soon</a>
                                </li> -->
                            </ul>
                        </li>

                        <!-- <li class="nav-item">
                            <a href="<?=$ref_rel;?>blog" class="nav-link <?php echo $_REQUEST["view"] === "blog" ? 'active' : ''; ?>">
                                Blog 
                                <i class='bx bx-caret-down'></i>
                            </a>

                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="blog-1.html" class="nav-link">Blog (2 in Row)</a>
                                </li>

                                <li class="nav-item">
                                    <a href="blog-2.html" class="nav-link">Blog (3 in Row)</a>
                                </li>

                                <li class="nav-item">
                                    <a href="blog-3.html" class="nav-link">Blog (Full Width)</a>
                                </li>

                                <li class="nav-item">
                                    <a href="blog-details.html" class="nav-link">Blog Details</a>
                                </li>
                            </ul>
                        </li> -->

                        <!-- <li class="nav-item">
                            <a href="<?=$ref_rel;?>acerca-de" class="nav-link <?php echo $_REQUEST["view"] === "acerca-de" ? 'active' : ''; ?>">Conoce más</a>
                        </li> -->

                        <!-- <li class="nav-item">
                            <a href="<?=$ref_rel;?>contact" class="nav-link <?php echo $_REQUEST["view"] === "contact" ? 'active' : ''; ?>">Contacto</a>
                        </li> -->
                    </ul>

                    <div class="others-options d-flex align-items-center">
                        <!-- <div class="option-item">
                            <div class="cart-btn">
                                <a href="#">
                                    <i class='flaticon-shopping-cart'></i>
                                    <span>2</span>
                                </a>
                            </div>
                        </div>

                        <div class="option-item">
                            <div class="search-box">
                                <i class='flaticon-search'></i>
                            </div>
                        </div> -->
                        
                        <div class="option-item">
                            <div class="navbar-btn">
                                <?php if ($_SESSION["usuario"]): ?>
                                    <ul class="navbar-nav m-auto">
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                <i class="bx bxs-user" style="font-size: 20px;"></i> <?= $_SESSION["usuario"]->NOMBRE ?>
                                            </a>

                                            <ul class="dropdown-menu" style="max-width: 100% !important;">
                                                <li class="nav-item">
                                                    <a href="<?=$ref_rel;?>mis-consultas" class="nav-link">Mis Consultas</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="<?=$ref_rel;?>login?logout=true" class="nav-link">Cerrar Sesión</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <a href="<?=$ref_rel;?>login" class="default-btn navbar-area__btn">Inicia Sesión<!--  <i class="flaticon-pointer"></i> --></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <div class="others-option-for-responsive">
        <div class="container">
            <div class="dot-menu">
                <div class="inner">
                    <div class="circle circle-one"></div>
                    <div class="circle circle-two"></div>
                    <div class="circle circle-three"></div>
                </div>
            </div>
            
            <div class="container">
                <div class="option-inner d-flex justify-content-center">
                    <div class="others-options d-flex align-items-center">
                        <!-- <div class="option-item">
                            <div class="cart-btn">
                                <a href="#">
                                    <i class='flaticon-shopping-cart'></i>
                                    <span>2</span>
                                </a>
                            </div>
                        </div>

                        <div class="option-item">
                            <div class="search-box">
                                <i class='flaticon-search'></i>
                            </div>
                        </div> -->
                        
                        <div class="option-item">
                            <div class="navbar-btn">
                                <?php if ($_SESSION["usuario"]): ?>
                                    <a href="#" class="nav-link nav-sesion-item nav-sesion-user">
                                        <i class="bx bxs-user" style="font-size: 20px;"></i> 
                                        <?= $_SESSION["usuario"]->NOMBRE ?>
                                    </a>
                                    <a href="<?=$ref_rel;?>mis-consultas" class="nav-link nav-sesion-item">Mis Consultas</a>
                                    <a href="<?=$ref_rel;?>login?logout=true" class="nav-link nav-sesion-item">Cerrar Sesión</a>
                                <?php else: ?>
                                    <a href="<?=$ref_rel;?>login" class="default-btn navbar-area__btn">Inicia Sesión<!--  <i class="flaticon-pointer"></i> --></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Navbar Area -->
<?php endif; ?>


<!-- Start Search Layout -->
<div class="search-overlay">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="search-overlay-layer"></div>
            <div class="search-overlay-layer"></div>
            <div class="search-overlay-layer"></div>
            
            <div class="search-overlay-close">
                <span class="search-overlay-close-line"></span>
                <span class="search-overlay-close-line"></span>
            </div>

            <div class="search-overlay-form">
                <form>
                    <input type="text" class="input-search" placeholder="Search here...">
                    <button type="submit"><i class='flaticon-search'></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Search Layout -->
