<?php
    if(isset($_GET['buscar']))
    {
        $search = htmlspecialchars($_GET['buscar']);
    }
?>

<script>
    <?php echo 'let search_text = "' . $search . '";'; ?>
    var ref_rel = '<?=$ref_rel?>';
</script>

<div class="headernadie">
  <header id="site-header" class="site-header__v1">
    <div class="topbar border-bottom d-none d-md-block">
      <div class="container-fluid px-2 px-md-5 px-xl-8d75">
        <div class="topbar__nav d-md-flex justify-content-between align-items-center">
          <ul class="topbar__nav--left nav ml-md-n3">
            <li class="nav-item">
              <a href="#" class="nav-link link-black-100">
                <i class="fa-regular fa-circle-question"></i> ¿Necesitas ayuda?</a>
            </li>
            <li class="nav-item">
              <a href="tel:+1246-345-0695" class="nav-link link-black-100">
                <i class="fa-solid fa-mobile-retro"></i> <?php echo $SECCIONES["LANDING"]["telefono"][0]; ?></a>
            </li>
          </ul>
          <ul class="topbar__nav--right nav mr-md-n3">
            <!-- <li class="nav-item">
              <a href="#" class="nav-link link-black-100">
                <i class="fa-solid fa-location-dot"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link link-black-100">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link link-black-100">
                <i class="fa-regular fa-heart"></i>
              </a>
            </li> -->
            <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
            <li class="nav-item">
                <a href="<?php echo $ref_rel;?>carrito" class="nav-link link-black-100" title="Carrito">
                <i class="fa-sharp fa-solid fa-cart-plus"></i> 
                <!-- Carrito -->
                </a>
            </li>
            <?php endif; ?>
            <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
              <li class="nav-item">
                <a href="<?php echo $ref_rel;?>perfil_cliente" class="nav-link link-black-100" title="Ver perfil">
                  <i class="fa-solid fa-user-circle"></i>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo $ref_rel;?>login?logout=true" class="nav-link link-black-100" title="Cerrar sesión">
                  <i class="fa-solid fa-lock"></i>
                </a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a href="<?php echo $ref_rel;?>login" class="nav-link link-black-100" title="Iniciar sesión">
                  <i class="fa-solid fa-user-circle"></i>
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="masthead border-bottom position-relative" style="margin-bottom: -1px;">
      <div class="container-fluid px-3 px-md-5 px-xl-8d75 py-2 py-md-0">
        <div class="d-flex align-items-center position-relative flex-wrap">
          <div class="offcanvas-toggler mr-4 mr-lg-8">
          <a id="sidebarNavToggler2" href="javascript:;" role="button" class="cat-menu target-of-invoker-has-unfolds" aria-controls="sidebarContent2" aria-haspopup="true" aria-expanded="false" data-unfold-event="click" data-unfold-hide-on-scroll="false" data-unfold-target="#sidebarContent2" data-unfold-type="css-animation" data-unfold-overlay="false" data-unfold-animation-in="fadeInLeft" data-unfold-animation-out="fadeOutLeft" data-unfold-duration="100">
              <svg width="20px" height="18px">
                <path fill-rule="evenodd" fill="rgb(25, 17, 11)" d="M-0.000,-0.000 L20.000,-0.000 L20.000,2.000 L-0.000,2.000 L-0.000,-0.000 Z"></path>
                <path fill-rule="evenodd" fill="rgb(25, 17, 11)" d="M-0.000,8.000 L15.000,8.000 L15.000,10.000 L-0.000,10.000 L-0.000,8.000 Z"></path>
                <path fill-rule="evenodd" fill="rgb(25, 17, 11)" d="M-0.000,16.000 L20.000,16.000 L20.000,18.000 L-0.000,18.000 L-0.000,16.000 Z"></path>
              </svg>
            </a>
          </div>
          <div class="site-branding pr-md-4">
            <a href="<?php echo $ref_rel; ?>inicio" class="d-block mb-1">
              <img src="<?php echo $ref_rel; ?>./assets/images/nadielogo2.png">
            </a>
          </div>
          <div class="site-navigation mr-auto d-none d-xl-block">
            <ul class="nav">
              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./inicio" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Inicio</a>
              </li>

              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./inicio#nosotros" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Nosotros</a>
              </li>
              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./libros" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Libros</a>
              </li>

              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./inicio#librerias" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Librerías</a>
              </li>

              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./inicio#editoriales" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Editoriales</a>
              </li>
              <li class="nav-item dropdown">
                <a id="homeDropdownInvoker" href="<?php echo $ref_rel; ?>./factura" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#homeDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut">Facturación</a>
              </li>

              <li class="nav-item dropdown">
                <a id="pagesDropdownInvoker" href="<?php echo $ref_rel; ?>./inicio#contacto" class="nav-link link-black-100 mx-4 px-0 py-5 font-weight-medium d-flex align-items-center" aria-haspopup="true" aria-expanded="false" data-unfold-event="hover" data-unfold-target="#pagesDropdownMenu" data-unfold-type="css-animation" data-unfold-duration="200" data-unfold-delay="50" data-unfold-hide-on-scroll="true" data-unfold-animation-in="slideInUp" data-unfold-animation-out="fadeOut"> Contacto </a>
              </li>
            </ul>
          </div>
          <ul class="d-md-none nav mr-md-n3 ml-auto">
            <li class="nav-item">
              <a id="sidebarNavToggler9" href="javascript:;" role="button" class="px-2 nav-link link-black-100 target-of-invoker-has-unfolds" aria-controls="sidebarContent9" aria-haspopup="true" aria-expanded="false" data-unfold-event="click" data-unfold-hide-on-scroll="false" data-unfold-target="#sidebarContent9" data-unfold-type="css-animation" data-unfold-overlay="{
                                    &quot;className&quot;: &quot;u-sidebar-bg-overlay&quot;,
                                    &quot;background&quot;: &quot;rgba(0, 0, 0, .7)&quot;,
                                    &quot;animationSpeed&quot;: 500
                                }" data-unfold-animation-in="fadeInRight" data-unfold-animation-out="fadeOutRight"
                                data-unfold-duration="500">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="site-search ml-xl-0 ml-md-auto w-r-100 my-2 my-xl-0">
                        <!--form class="form-inline" action="libros" method="get">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <i
                                        class="fa-solid fa-magnifying-glass input-group-text py-2d75 bg-white-100 border-white-100"></i>
                                </div>
                                <input value="<?php echo $search; ?>"
                                    class="form-control bg-white-100 min-width-380 py-2d75 height-4 border-white-100"
                                    name="buscar" type="text" placeholder="Buscar libros ..." aria-label="Search" @input="buscar_productos">
                            </div>
                            <button class="btn btn-outline-success my-2 my-sm-0 sr-only" type="submit">Search</button>
                        </form-->
                    </div>
                </div>
            </div>
        </div>
    </header>
    <aside id="sidebarContent9" class="u-sidebar u-sidebar__lg u-unfold--css-animation u-unfold--hidden fadeOutRight"
        aria-labelledby="sidebarNavToggler9" style="animation-duration: 500ms;">
        <div class="u-sidebar__scroller">
            <div class="u-sidebar__container">
                <div class="u-header-sidebar__footer-offset">
                    <div class="d-flex align-items-center position-absolute top-0 right-0 z-index-2 mt-5 mr-md-6 mr-4">
                        <button id="close-menu-button" type="button" class="close ml-auto target-of-invoker-has-unfolds"
                            aria-controls="sidebarContent9" aria-haspopup="true" aria-expanded="false"
                            data-unfold-event="click" data-unfold-hide-on-scroll="false"
                            data-unfold-target="#sidebarContent9" data-unfold-type="css-animation"
                            data-unfold-animation-in="fadeInRight" data-unfold-animation-out="fadeOutRight"
                            data-unfold-duration="500">
                            <span aria-hidden="true">Close <i class="fas fa-times ml-2"></i>
                            </span>
                        </button>
                    </div>
                    <div class="js-scrollbar u-sidebar__body mCustomScrollbar _mCS_1 mCS-autoHide mCS_no_scrollbar"
                        style="position: relative; overflow: visible;">
                        <div id="mCSB_1" class="mCustomScrollBox mCS-minimal-dark mCSB_vertical mCSB_outside"
                            style="max-height: none;" tabindex="0">
                            <div id="mCSB_1_container" class="mCSB_container mCS_y_hidden mCS_no_scrollbar_y"
                                style="position:relative; top:0; left:0;" dir="ltr">
                                <div class="u-sidebar__content u-header-sidebar__content">
                                    <form class="">
                                        <div id="login1" data-target-group="idForm1">
                                            <header class="border-bottom px-4 px-md-6 py-4">
                                                <h2 class="font-size-3 mb-0 d-flex align-items-center">
                                                    <i class="flaticon-user mr-3 font-size-5"></i>Cuenta
                                                </h2>
                                            </header>
                                            <div class="p-4 p-md-6">
                                                <div class="form-group mb-4">
                                                    <div class="js-form-message js-focus-state">
                                                        <label id="signinEmailLabel9" class="form-label"
                                                            for="signinEmail9">Usuario o contraseña *</label>
                                                        <input type="email" class="form-control rounded-0 height-4 px-4"
                                                            name="email" id="signinEmail9"
                                                            placeholder="creativelayers088@gmail.com"
                                                            aria-label="creativelayers088@gmail.com"
                                                            aria-describedby="signinEmailLabel9" required="">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-4">
                                                    <div class="js-form-message js-focus-state">
                                                        <label id="signinPasswordLabel9" class="form-label"
                                                            for="signinPassword9">Password *</label>
                                                        <input type="password"
                                                            class="form-control rounded-0 height-4 px-4" name="password"
                                                            id="signinPassword9" placeholder="" aria-label=""
                                                            aria-describedby="signinPasswordLabel9" required="">
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between mb-5 align-items-center">
                                                    <div class="js-form-message">
                                                        <div
                                                            class="custom-control custom-checkbox d-flex align-items-center text-muted">
                                                            <input type="checkbox" class="custom-control-input"
                                                                id="termsCheckbox1" name="termsCheckbox1" required="">
                                                            <label class="custom-control-label" for="termsCheckbox1">
                                                                <span class="font-size-2 text-secondary-gray-700">
                                                                    Recordarme </span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <a class="js-animation-link text-dark font-size-2 t-d-u link-muted font-weight-medium"
                                                        href="javascript:;" data-target="#forgotPassword1"
                                                        data-link-group="idForm1" data-animation-in="fadeIn">Olvidaste
                                                        tu contraseña?</a>
                                                </div>
                                                <div class="mb-4d75">
                                                    <button type="submit"
                                                        class="btn btn-block py-3 rounded-0 btn-dark">Iniciar
                                                        sesión</button>
                                                </div>
                                                <div class="mb-2">
                                                    <a href="javascript:;"
                                                        class="js-animation-link btn btn-block py-3 rounded-0 btn-outline-dark font-weight-medium"
                                                        data-target="#signup1" data-link-group="idForm1"
                                                        data-animation-in="fadeIn">Crear cuenta</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div id="mCSB_1_scrollbar_vertical"
                            class="mCSB_scrollTools mCSB_1_scrollbar mCS-minimal-dark mCSB_scrollTools_vertical"
                            style="display: none;">
                            <div class="mCSB_draggerContainer">
                                <div id="mCSB_1_dragger_vertical" class="mCSB_dragger"
                                    style="position: absolute; min-height: 50px; top: 0px;">
                                    <div class="mCSB_dragger_bar" style="line-height: 50px;"></div>
                                </div>
                                <div class="mCSB_draggerRail"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <aside id="sidebarContent1" class="u-sidebar u-sidebar__xl u-unfold--css-animation u-unfold--hidden fadeOutRight"
        aria-labelledby="sidebarNavToggler1" style="animation-duration: 500ms;">
        <div class="u-sidebar__scroller js-scrollbar mCustomScrollbar _mCS_2 mCS-autoHide mCS_no_scrollbar"
            style="position: relative; overflow: visible;">
            <div id="mCSB_2" class="mCustomScrollBox mCS-minimal-dark mCSB_vertical mCSB_outside"
                style="max-height: none;" tabindex="0">
                <div id="mCSB_2_container" class="mCSB_container mCS_y_hidden mCS_no_scrollbar_y"
                    style="position:relative; top:0; left:0;" dir="ltr">
                    <div class="u-sidebar__container">
                        <div class="u-header-sidebar__footer-offset">
                            <div
                                class="d-flex align-items-center position-absolute top-0 right-0 z-index-2 mt-5 mr-md-6 mr-4">
                                <button type="button" class="close ml-auto target-of-invoker-has-unfolds"
                                    aria-controls="sidebarContent1" aria-haspopup="true" aria-expanded="false"
                                    data-unfold-event="click" data-unfold-hide-on-scroll="false"
                                    data-unfold-target="#sidebarContent1" data-unfold-type="css-animation"
                                    data-unfold-animation-in="fadeInRight" data-unfold-animation-out="fadeOutRight"
                                    data-unfold-duration="500">
                                    <span aria-hidden="true">Close <i class="fas fa-times ml-2"></i>
                                    </span>
                                </button>
                            </div>
                            <div class="u-sidebar__body">
                                <div class="u-sidebar__content u-header-sidebar__content">
                                    <header class="border-bottom px-4 px-md-6 py-4">
                                        <h2 class="font-size-3 mb-0 d-flex align-items-center">
                                            <i class="flaticon-icon-126515 mr-3 font-size-5"></i>Your shopping bag (3)
                                        </h2>
                                    </header>
                                    <div class="px-4 py-5 px-md-6 border-bottom">
                                        <div class="media">
                                            <a href="#" class="d-block">
                                                <img src="./assets/images/120x180/img6.jpg"
                                                    class="img-fluid mCS_img_loaded" alt="image-description">
                                            </a>
                                            <div class="media-body ml-4d875">
                                                <div class="text-primary text-uppercase font-size-1 mb-1 text-truncate">
                                                    <a href="#">Hard Cover</a>
                                                </div>
                                                <h2
                                                    class="woocommerce-loop-product__title h6 text-lh-md mb-1 text-height-2 crop-text-2">
                                                    <a href="#" class="text-dark">The Ride of a Lifetime: Lessons
                                                        Learned from 15 Years as CEO.</a>
                                                </h2>
                                                <div class="font-size-2 mb-1 text-truncate">
                                                    <a href="#" class="text-gray-700">Robert Iger</a>
                                                </div>
                                                <div
                                                    class="price d-flex align-items-center font-weight-medium font-size-3">
                                                    <span class="woocommerce-Price-amount amount">1 x <span
                                                            class="woocommerce-Price-currencySymbol">$</span>125.30
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mt-3 ml-3">
                                                <a href="#" class="text-dark">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-5 px-md-6 border-bottom">
                                        <div class="media">
                                            <a href="#" class="d-block">
                                                <img src="./assets/images/120x180/img6.jpg"
                                                    class="img-fluid mCS_img_loaded" alt="image-description">
                                            </a>
                                            <div class="media-body ml-4d875">
                                                <div class="text-primary text-uppercase font-size-1 mb-1 text-truncate">
                                                    <a href="#">Hard Cover</a>
                                                </div>
                                                <h2
                                                    class="woocommerce-loop-product__title h6 text-lh-md mb-1 text-height-2 crop-text-2">
                                                    <a href="#" class="text-dark">The Rural Diaries: Love, Livestock,
                                                        and Big Life Lessons Down.</a>
                                                </h2>
                                                <div class="font-size-2 mb-1 text-truncate">
                                                    <a href="#" class="text-gray-700">Hillary Burton</a>
                                                </div>
                                                <div
                                                    class="price d-flex align-items-center font-weight-medium font-size-3">
                                                    <span class="woocommerce-Price-amount amount">2 x <span
                                                            class="woocommerce-Price-currencySymbol">$</span>200 </span>
                                                </div>
                                            </div>
                                            <div class="mt-3 ml-3">
                                                <a href="#" class="text-dark">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-5 px-md-6 border-bottom">
                                        <div class="media">
                                            <a href="#" class="d-block">
                                                <img src="./assets/images/120x180/img6.jpg"
                                                    class="img-fluid mCS_img_loaded" alt="image-description">
                                            </a>
                                            <div class="media-body ml-4d875">
                                                <div class="text-primary text-uppercase font-size-1 mb-1 text-truncate">
                                                    <a href="#">Paperback</a>
                                                </div>
                                                <h2
                                                    class="woocommerce-loop-product__title h6 text-lh-md mb-1 text-height-2 crop-text-2">
                                                    <a href="#" class="text-dark">Russians Among Us: Sleeper Cells,
                                                        Ghost Stories, and the Hunt.</a>
                                                </h2>
                                                <div class="font-size-2 mb-1 text-truncate">
                                                    <a href="#" class="text-gray-700">Gordon Corera</a>
                                                </div>
                                                <div
                                                    class="price d-flex align-items-center font-weight-medium font-size-3">
                                                    <span class="woocommerce-Price-amount amount">6 x <span
                                                            class="woocommerce-Price-currencySymbol">$</span>100 </span>
                                                </div>
                                            </div>
                                            <div class="mt-3 ml-3">
                                                <a href="#" class="text-dark">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="px-4 py-5 px-md-6 d-flex justify-content-between align-items-center font-size-3">
                                        <h4 class="mb-0 font-size-3">Subtotal:</h4>
                                        <div class="font-weight-medium">$750.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="mCSB_2_scrollbar_vertical"
                class="mCSB_scrollTools mCSB_2_scrollbar mCS-minimal-dark mCSB_scrollTools_vertical"
                style="display: none;">
                <div class="mCSB_draggerContainer">
                    <div id="mCSB_2_dragger_vertical" class="mCSB_dragger"
                        style="position: absolute; min-height: 50px; top: 0px;">
                        <div class="mCSB_dragger_bar" style="line-height: 50px;"></div>
                    </div>
                    <div class="mCSB_draggerRail"></div>
                </div>
            </div>
        </div>
    </aside>
    <aside id="sidebarContent2" class="u-sidebar u-sidebar__md u-sidebar--left u-unfold--css-animation u-unfold--hidden"
        aria-labelledby="sidebarNavToggler2" style="animation-duration: 500ms; left: 0px;">
        <div class="u-sidebar__scroller js-scrollbar mCustomScrollbar _mCS_3 mCS-autoHide mCS_no_scrollbar"
            style="position: relative; overflow: visible;">
            <div id="mCSB_3" class="mCustomScrollBox mCS-minimal-dark mCSB_vertical mCSB_outside"
                style="max-height: none;" tabindex="0">
                <div id="mCSB_3_container" class="mCSB_container mCS_y_hidden mCS_no_scrollbar_y"
                    style="position:relative; top:0; left:0;" dir="ltr">
                    <div class="u-sidebar__container">
                        <div class="u-header-sidebar__footer-offset">
                            <div class="u-sidebar__body">
                                <div class="u-sidebar__content u-header-sidebar__content">
                                    <header
                                        class="border-bottom px-4 px-md-5 py-4 d-flex align-items-center justify-content-between">
                                        <img src="./assets/images/nadielogo2.png" class="mCS_img_loaded">
                                        <div class="d-flex align-items-center">
                                            <button type="button" class="close ml-auto target-of-invoker-has-unfolds"
                                                aria-controls="sidebarContent2" aria-haspopup="true"
                                                aria-expanded="false" data-unfold-event="click"
                                                data-unfold-hide-on-scroll="false" data-unfold-target="#sidebarContent2"
                                                data-unfold-type="css-animation" data-unfold-animation-in="fadeInLeft"
                                                data-unfold-animation-out="fadeOutLeft" data-unfold-duration="500">
                                                <span aria-hidden="true">
                                                    <i class="fas fa-times ml-2"></i>
                                                </span>
                                            </button>
                                        </div>
                                    </header>
                                    <div class="border-bottom">
                                        <div class="zeynep pt-4" style="transform: translateX(-295px); width: 295px;">
                                            <ul>
                                                <li class="has-submenu">
                                                    <a href="#nosotros" data-submenu="art-photo">Nosotros</a>
                                                </li>
                                                <li class="has-submenu">
                                                    <a href="#libros" data-submenu="biography">Libros</a>
                                                </li>
                                                <li class="has-submenu">
                                                    <a href="#librerias" data-submenu="children">Librerías</a>
                                                </li>
                                                <li class="has-submenu">
                                                    <a href="#editoriales" data-submenu="computers">Editoriales</a>
                                                </li>
                                                <li class="has-submenu">
                                                    <a href="#contacto" data-submenu="cookbook">Contacto</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="mCSB_3_scrollbar_vertical"
                class="mCSB_scrollTools mCSB_3_scrollbar mCS-minimal-dark mCSB_scrollTools_vertical"
                style="display: none;">
                <div class="mCSB_draggerContainer">
                    <div id="mCSB_3_dragger_vertical" class="mCSB_dragger"
                        style="position: absolute; min-height: 50px; top: 0px; height: 0px; display: block; max-height: 346px;">
                        <div class="mCSB_dragger_bar" style="line-height: 50px;"></div>
                    </div>
                    <div class="mCSB_draggerRail"></div>
                </div>
            </div>
        </div>
    </aside>
</div>