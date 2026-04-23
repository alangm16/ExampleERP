<header id="header" class="header style-02 header-dark header-sticky header-transparent"  ng-controller="carrito_controller" ng-init="init(); draw_header_carrito();">
    <div class="header-wrap-stick">
        <div class="header-position">
            <div class="header-middle">
                <div class="kreen-menu-wapper"></div>
                <div class="header-middle-inner">
                    <div class="header-search-menu">
                        <div class="block-menu-bar">
                            <a class="menu-bar menu-toggle" href="#">
                                <span></span>
                                <span></span>
                                <span></span>
                            </a>
                        </div>
                    </div>
                    <div class="header-logo-nav">
                        <div class="header-logo">
                            <a href="<?php echo $ref_rel; ?>">
                                <img alt="Lillas Farvel" src="<?php echo $ref_rel; ?>assets/images/lillas/lillas-logo-web-3.png" class="logo" id="img-navbar">
                            </a>
                        </div>
                        <div class="box-header-nav menu-nocenter">
                            <ul id="menu-primary-menu"
                                class="clone-main-menu kreen-clone-mobile-menu kreen-nav main-menu">
                                <!-- <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu menu-item-has-children">
                                    <a class="kreen-menu-item-title" title="Inicio" href="<?php echo $ref_rel; ?>">Inicio</a>
                                </li> -->
                                <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu">
                                    <a class="kreen-menu-item-title" title="Mejorando mi entorno" href="<?php echo $ref_rel; ?>tienda?c=Mejorando+mi+entorno">Mejorando mi entorno</a>
                                </li>
                                <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu">
                                    <a class="kreen-menu-item-title" title="Cuidándome" href="<?php echo $ref_rel; ?>tienda?c=Cuidándome">Cuidándome</a>
                                </li>
                                <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu">
                                    <a class="kreen-menu-item-title" title="Alimentando el alma" href="<?php echo $ref_rel; ?>tienda?c=Alimentando+el+alma">Alimentando el alma</a>
                                </li>
                                <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu">
                                    <a class="kreen-menu-item-title" title="Alimentación saludable" href="<?php echo $ref_rel; ?>tienda?c=Alimentación+saludable">Alimentación saludable</a>
                                </li>
                                <li id="menu-item-230"
                                    class="menu-item menu-item-type-post_type menu-item-object-megamenu menu-item-230 parent parent-megamenu item-megamenu">
                                    <a class="kreen-menu-item-title" title="Tienda" href="<?php echo $ref_rel; ?>tienda">Tienda</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="header-control">
                        <div class="header-control-inner">
                            <div class="meta-dreaming">
                                <div class="header-search kreen-dropdown">
                                    <div class="header-search-inner" data-kreen="kreen-dropdown">
                                        <a href="#" class="link-dropdown block-link">
                                            <span class="pe-7s-search"></span>
                                        </a>
                                    </div>
                                    <div class="block-search">
                                        <form role="search" method="get"
                                              class="form-search block-search-form kreen-live-search-form" action="<?php echo $ref_rel; ?>tienda">
                                            <div class="form-content search-box results-search">
                                                <div class="inner">
                                                    <input autocomplete="off" class="searchfield txt-livesearch input"
                                                           name="b" value="" placeholder="Buscar" type="text">
                                                </div>
                                            </div>
                                            <div class="category">
                                                <select title="product_cat" name="c" id="64788262"
                                                        class="category-search-option"
                                                        tabindex="-1" style="display: none;">
                                                    <option value="">Todas las categorías</option>
                                                    <option class="level-0" value="Mejorando mi entorno">Mejorando mi entorno</option>
                                                    <option class="level-0" value="Cuidándome">Cuidándome</option>
                                                    <option class="level-0" value="Alimentando el alma">Alimentando el alma</option>
                                                    <option class="level-0" value="Alimentación saludable">Alimentación saludable</option>
                                                    <option class="level-0" value="Tienda">Tienda</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn-submit">
                                                <span class="pe-7s-search"></span>
                                            </button>
                                        </form><!-- block search -->
                                    </div>
                                </div>
                                <div class="kreen-dropdown-close">x</div>
                                <div class="block-minicart block-dreaming kreen-mini-cart kreen-dropdown">
                                    <div class="shopcart-dropdown block-cart-link" data-kreen="kreen-dropdown">
                                        <a class="block-link link-dropdown" href="<?php echo $ref_rel; ?>bolsa-de-compras">
                                            <span class="pe-7s-shopbag"></span>
                                            <span class="count">{{cantidad_en_bolsa}}</span>
                                        </a>
                                    </div>
                                    <div class="widget kreen widget_shopping_cart">
                                        <div class="widget_shopping_cart_content">
                                            <h3 class="minicart-title">Tu bolsa de compras<span class="minicart-number-items">{{cantidad_en_bolsa}}</span></h3>
                                            <ul class="kreen-mini-cart cart_list product_list_widget" id="ul-carrito-header">
                                                
                                            </ul>
                                            <p class="kreen-mini-cart__total total"><strong>Subtotal:</strong>
                                                <span class="kreen-Price-amount amount">{{subtotal | currency}}</span>
                                            </p>
                                            <p class="kreen-mini-cart__buttons buttons">
                                                <a href="<?php echo $ref_rel; ?>bolsa-de-compras" class="button kreen-forward w-33">Ver bolsa</a>
                                                <a href="<?php echo $ref_rel; ?>checkout" class="button checkout kreen-forward w-33">Comprar</a>
                                                <a href="<?php echo $ref_rel; ?>tienda" class="button continuar-comprando kreen-forward w-33">Continuar comprando</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-mobile">
        <div class="header-mobile-left">
            <div class="block-menu-bar">
                <a class="menu-bar menu-toggle" href="#">
                    <span></span>
                    <span></span>
                    <span></span>
                </a>
            </div>
            <div class="header-search kreen-dropdown">
                <div class="header-search-inner" data-kreen="kreen-dropdown">
                    <a href="#" class="link-dropdown block-link">
                        <span class="pe-7s-search"></span>
                    </a>
                </div>
                <div class="block-search">
                    <form role="search" method="get"
                          class="form-search block-search-form kreen-live-search-form" action="<?php echo $ref_rel; ?>tienda">
                        <div class="form-content search-box results-search">
                            <div class="inner">
                                <input autocomplete="off" class="searchfield txt-livesearch input" name="b" value=""
                                       placeholder="Buscar" type="text">
                            </div>
                        </div>
                        <div class="category">
                            <select title="product_cat" name="c"
                                    class="category-search-option" tabindex="-1">
                                <option value="">Todas las categorías</option>
                                <option class="level-0" value="Mejorando mi entorno">Mejorando mi entorno</option>
                                <option class="level-0" value="Cuidándome">Cuidándome</option>
                                <option class="level-0" value="Alimentando el alma">Alimentando el alma</option>
                                <option class="level-0" value="Alimentación saludable">Alimentación saludable</option>
                                <option class="level-0" value="Tienda">Tienda</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-submit">
                            <span class="pe-7s-search"></span>
                        </button>
                    </form><!-- block search -->
                </div>
            </div>
        </div>
        <div class="header-mobile-mid">
            <div class="header-logo">
                <a href="<?php echo $ref_rel; ?>">
                    <img alt="Lillas Farvel" src="<?php echo $ref_rel; ?>assets/images/lillas/lillas-logo-web-3.png" class="logo" id="img-navbar-movil">
                </a>
            </div>
        </div>
        <div class="header-mobile-right">
            <div class="header-control-inner">
                <div class="meta-dreaming">
                    <div class="block-minicart block-dreaming kreen-mini-cart kreen-dropdown">
                        <div class="shopcart-dropdown block-cart-link" data-kreen="kreen-dropdown">
                            <a class="block-link link-dropdown" href="<?php echo $ref_rel; ?>bolsa-de-compras">
                                <span class="pe-7s-shopbag"></span>
                                <span class="count">{{cantidad_en_bolsa}}</span>
                            </a>
                        </div>
                        <div class="widget kreen widget_shopping_cart">
                            <div class="widget_shopping_cart_content">
                                <h3 class="minicart-title">Tu bolsa de compras<span class="minicart-number-items">{{cantidad_en_bolsa}}</span></h3>
                                <ul class="kreen-mini-cart cart_list product_list_widget" id="ul-carrito-mobile-header">
                                    
                                </ul>
                                <p class="kreen-mini-cart__total total"><strong>Subtotal:</strong>
                                    <span class="kreen-Price-amount amount">{{subtotal | currency}}</span>
                                </p>
                                <p class="kreen-mini-cart__buttons buttons">
                                    <a href="<?php echo $ref_rel; ?>bolsa-de-compras" class="button kreen-forward w-33">Ver bolsa</a>
                                    <a href="<?php echo $ref_rel; ?>checkout" class="button checkout kreen-forward w-33">Comprar</a>
                                    <a href="<?php echo $ref_rel; ?>tienda" class="button continuar-comprando kreen-forward w-33" >Continuar comprando</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
