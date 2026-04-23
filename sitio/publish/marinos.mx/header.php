<style>
    .carrito-imagen-div {
        height: 80px;
        width: 80px;
    }

    .carrito-imagen-div img {
        object-fit: contain!important;
        width: 100%;
        height: 100%;
    }

    .carrito-producto-nombre {
        max-width: 17rem;
    }

    .carrito-lista-productos {
        overflow-y: auto;
        overflow-x: hidden;
    }

    .product.product-cart .btn-close {
        right: 0.5rem;
    }

    .boton-cantidad-carrito {
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 50%;
        background-color: #eee;
        color: #666;
        font-size: 1.4rem;
        border: none;
    }

    .carrito-vacio-separador {
        border-top: 1px solid #eee;
    }

    .product-warning-container {
    background-color: rgba(255, 255, 0, 0.2);
    padding: 10px;
    border-radius: 5px;
    }

    .product-warning-message {
    color: #FFA500;
    margin: 0;
    font-size: 12px;
    }

</style>

<div class="page-wrapper">
        <h1 class="d-none">Marinos.mx</h1>
        <header class="header has-center">

            <div class="header-middle">
                <div class="container">
                <div class="header-left mr-md-4">
                        <a href="#" class="mobile-menu-toggle  w-icon-hamburger" aria-label="menu-toggle">
                        </a>
                        <div method="get" action="#" class="header-search hs-rounded d-none d-md-flex ml-4 ml-lg-0 input-wrapper">
                            <input type="text" class="form-control" name="search" id="search"
                                placeholder="Buscar..." required />
                            <button id="searchbutton" class="btn btn-search" onclick="redirecionar('search')" ><i class="w-icon-search"></i>
                            </button>
                        </div>
                    </div>
                    <!-- End of Header Left -->

                    <div class="header-center">
                        <a href="<?php echo $ref_rel;?>inicio" class="logo ml-lg-0 log">
                            <img src="<?php echo $ref_rel;?>assets/images/marinos.svg" alt="logo" width="230" height="auto" />
                        </a>
                    </div>
                    <!-- End of Header Center -->

                    <div class="header-right">
                        <div class="header-call d-xs-show d-lg-flex align-items-center">
                            <a href="tel:#" class="w-icon-call"></a>
                            <div class="call-info d-lg-show">
                                <h4 class="chat font-weight-normal font-size-md text-normal ls-normal text-light mb-0">
                                    <a href="<?php echo $ref_rel;?>contacto" class="text-capitalize">Contactanos</a></h4>
                                <a href="<?php echo $ref_rel;?>contacto" class="phone-number font-weight-bolder ls-50"><?php echo $SECCIONES["INICIO"]["num-tel"][0]; ?></a>
                            </div>
                        </div>
                        <!-- <a class="wishlist label-down link d-none d-md-flex" href="wishlist.html">
                            <i class="w-icon-heart"></i>
                            <span class="wishlist-label d-lg-show">Wishlist</span>
                        </a> -->
                        <?php if($_REQUEST["view"] != "checkout"): ?>
                        <!-- Start carrito -->
                        <div id="vue-carrito">
                            <div class="dropdown cart-dropdown cart-offcanvas mr-0 mr-lg-2">
                                <div class="cart-overlay"></div>
                                <a href="#" class="cart-toggle label-down link">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32.402" height="32" viewBox="0 0 32.402 32"><path d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z"/></svg>
                                        <span v-if="carrito.length > 0" class="cart-count">{{carrito.length}}</span>
                                    <span class="cart-label">Carrito</span>
                                </a>
                                <div class="dropdown-box">
                                    <div class="cart-header">
                                        <span>Carrito</span>
                                        <a href="#" class="btn-close">Cerrar<i class="w-icon-long-arrow-right"></i></a>
                                    </div>

                                    <div v-if="carrito.length > 0">
                                        <div class="products carrito-lista-productos">
                                            <div v-for="producto in carrito" :key="producto.ID" class="product product-cart">
                                                <div class="product-detail carrito-producto-nombre">
                                                    <a :href="'<?php echo $ref_rel;?>producto/'+producto.PERMALINK" class="product-name">{{producto.NOMBRE}}</a>
                                                    <div class="price-box">
                                                        <span class="product-quantity">{{producto.CANTIDAD}}</span>
                                                        <span class="product-price">${{producto.PRECIO}}</span>
                                                    </div>
                                                    <div class="product-warning-container" style="margin: 5px 5px 0px 0px" v-if="producto.ETIQUETAS.toLowerCase().includes('liquido') || producto.ETIQUETAS.toLowerCase().includes('liquidos') || producto.ETIQUETAS.toLowerCase().includes('líquido') || producto.ETIQUETAS.toLowerCase().includes('líquidos')">
                                                        <p class="product-warning-message">Este producto solo puede retirarse en tienda física.</p>
                                                    </div>
                                                </div>
                                                <figure class="product-media">
                                                    <a :href="'<?php echo $ref_rel;?>producto/'+producto.PERMALINK" class="carrito-imagen-div">
                                                        <img :src="getRutaImagen(producto)" alt="product" />
                                                    </a>
                                                </figure>
                                                <button class="btn btn-link btn-close" @click="removeFromCarrito(producto)" aria-label="button">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>

                                        </div>

                                        <div class="cart-total">
                                            <label>Subtotal:</label>
                                            <span class="price">{{carritoTotal() | divisa}}</span>
                                        </div>

                                        <div class="cart-action">
                                            <a href="<?php echo $ref_rel;?>carrito" class="btn btn-dark btn-outline btn-rounded">Ver carrito</a>
                                            <!--
                                                <a href="<?php echo $ref_rel;?>pagar" class="btn btn-primary  btn-rounded">Pagar</a>
                                            -->
                                        </div>
                                    </div>

                                    <div v-else>
                                        <div class="cart-total carrito-vacio-separador">
                                            <label>Tu carrito se encuentra actualmente vacío</label>
                                        </div>
                                        
                                    </div>

                                    
                                </div>
                                <!-- End of Dropdown Box -->
                            </div>
                        </div>
                        <script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>
                        <!-- End carrito -->
                        <?php endif; ?>
                    </div>
                    <!-- End of Header Right -->
                </div>
            </div>
            <!-- End of Header Middle -->
            <!-- Start of Scroll Top -->
    <a id="scroll-top" class="scroll-top" href="#top" title="Top" role="button"> <i class="w-icon-angle-up"></i> <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 70 70"> <circle id="progress-indicator" fill="transparent" stroke="#000000" stroke-miterlimit="10" cx="35" cy="35" r="34" style="stroke-dasharray: 16.4198, 400;"></circle> </svg> </a>
    <!-- End of Scroll Top -->

            <div class="header-bottom sticky-content fix-top sticky-header has-dropdown">
                <div class="container">
                    <div class="inner-wrap">
                        <div class="header-left">
                            <div class="dropdown category-dropdown" data-visible="true">
                                <a href="#" class="category-toggle text-white" role="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="true" data-display="static"
                                    title="Browse Categories">
                                    <i class="w-icon-category"></i>
                                    <span>Categorías</span>
                                </a>

                                <div class="dropdown-box text-default">
                                    <ul class="menu vertical-menu category-menu">
                                        <li>
                                            <a href="<?=$ref_rel?>tienda?c=1">
                                            <i class="fa-solid fa-anchor"></i>Anclas y Muelles
                                            </a>
                                            <ul class="megamenu menu-categorias ">
                                                <li>
                                                    <h4 class="menu-title">Anclas y Muelles</h4>
                                                    <hr class="divider">
                                                    <ul>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Anclas+y+porta+anclas">Anclas y porta anclas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Boyas+y+defensas">Boyas y defensas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cabos+o+cuerdas">Cabos o cuerdas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cadenas+y+grilletes">Cadenas y grilletes</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Electrico">Eléctrico</a></li>                                             
                                                    </ul>
                                                </li>
                                                <!-- <li>
                                                    <div class="banner-fixed menu-banner menu-banner2">
                                                        <figure>
                                                            <img src="<?php echo $ref_rel;?>assets/images/menu/banner-2.jpg" alt="Menu Banner"
                                                                width="235" height="347" />
                                                        </figure>
                                                        <div class="banner-content">
                                                            <div class="banner-price-info mb-1 ls-normal">Get up to
                                                                <strong
                                                                    class="text-primary text-uppercase">20%Off</strong>
                                                            </div>
                                                            <h3 class="banner-title ls-normal">Hot Sales</h3>
                                                            <a href="shop-banner-sidebar.html"
                                                                class="btn btn-dark btn-sm btn-link btn-slide-right btn-icon-right">
                                                                Shop Now<i class="w-icon-long-arrow-right"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li>        
                                            <a href="<?=$ref_rel?>tienda?c=2">
                                            <i class="fa-solid fa-ship"></i>Barcos y motores
                                            </a>
                                            <ul class="megamenu menu-categorias">
                                                <li>
                                                    <h4 class="menu-title">Barcos y motores</h4>
                                                    <hr class="divider">
                                                    <ul>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Banderas">Banderas </a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Bisagras">Bisagras</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Bombas+de+achique">Bombas de achique</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cables">Cables</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Chalecos+salvavidas">Chalecos salvavidas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Corneta+de+aire">Corneta de aire</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Ganchos+y+mosquetes">Ganchos y mosquetes</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Generadores+y+plantas+de+luz">Generadores y plantas de luz</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Hilo+para+velas">Hilo para velas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Metales+de+sacrificio">Metales de sacrificio </a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Poleas">Poleas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Refacciones+de+motor">Refacciones de motor</a></li>
                                                    </ul>
                                                </li>
                                                <!-- <li>
                                                    <div class="menu-banner banner-fixed menu-banner3">
                                                        <figure>
                                                            <img src="<?php echo $ref_rel;?>assets/images/menu/banner-3.jpg" alt="Menu Banner"
                                                                width="235" height="461" />
                                                        </figure>
                                                        <div class="banner-content">
                                                            <h4
                                                                class="banner-subtitle font-weight-normal text-white mb-1">
                                                                Restroom</h4>
                                                            <h3
                                                                class="banner-title font-weight-bolder text-white ls-normal">
                                                                Furniture Sale</h3>
                                                            <div
                                                                class="banner-price-info text-white font-weight-normal ls-25">
                                                                Up to <span
                                                                    class="text-secondary text-uppercase font-weight-bold">25%
                                                                    Off</span></div>
                                                            <a href="shop-banner-sidebar.html"
                                                                class="btn btn-white btn-link btn-sm btn-slide-right btn-icon-right">
                                                                Shop Now<i class="w-icon-long-arrow-right"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?=$ref_rel?>tienda?c=3">
                                            <i class="fa-solid fa-spray-can-sparkles"></i>Productos de limpieza
                                            </a>
                                            <ul class="megamenu menu-categorias">
                                                <li>
                                                    <h4 class="menu-title">Productos de limpieza</h4>
                                                    <hr class="divider">
                                                    <ul>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cepillos">Cepillos</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Ceras">Ceras</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Fibras">Fibras</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Jabones">Jabones</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Removedor+de+oxidos">Removedor de óxidos</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Trapos">Trapos</a></li>
                                                    </ul>
                                                </li>
                                                <!-- <li>
                                                    <div class="menu-banner banner-fixed menu-banner4">
                                                        <figure>
                                                            <img src="<?php echo $ref_rel;?>assets/images/menu/banner-4.jpg" alt="Menu Banner"
                                                                width="235" height="433" />
                                                        </figure>
                                                        <div class="banner-content">
                                                            <h4 class="banner-subtitle font-weight-normal">Deals Of The
                                                                Week</h4>
                                                            <h3 class="banner-title text-white">Save On Smart EarPhone
                                                            </h3>
                                                            <div
                                                                class="banner-price-info text-secondary font-weight-bolder text-uppercase text-secondary">
                                                                20% Off</div>
                                                            <a href="shop-banner-sidebar.html"
                                                                class="btn btn-white btn-outline btn-sm btn-rounded">Shop
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="<?=$ref_rel?>tienda?c=4">
                                            <i class="fa-solid fa-bolt"></i>Eléctrico
                                            </a>
                                            <ul class="megamenu menu-categorias">
                                                <li>
                                                    <h4 class="menu-title">Eléctrico</h4>
                                                    <hr class="divider">
                                                    <ul>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Baterias">Baterías</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cables">Cables</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Porta+fusibles">Porta fusibles</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Selector+baterias">Selector baterías</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Switches">Switches</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Terminales+electricos">Terminales eléctricos</a></li>
                                                    </ul>
                                                </li>
                                                <!-- <li>
                                                    <div class="menu-banner banner-fixed menu-banner4">
                                                        <figure>
                                                            <img src="<?php echo $ref_rel;?>assets/images/menu/banner-4.jpg" alt="Menu Banner"
                                                                width="235" height="433" />
                                                        </figure>
                                                        <div class="banner-content">
                                                            <h4 class="banner-subtitle font-weight-normal">Deals Of The
                                                                Week</h4>
                                                            <h3 class="banner-title text-white">Save On Smart EarPhone
                                                            </h3>
                                                            <div
                                                                class="banner-price-info text-secondary font-weight-bolder text-uppercase text-secondary">
                                                                20% Off</div>
                                                            <a href="shop-banner-sidebar.html"
                                                                class="btn btn-white btn-outline btn-sm btn-rounded">Shop
                                                                Now</a>
                                                        </div>
                                                    </div>
                                                </li> -->
                                            </ul>
                                        </li>
                                        <!-- <li>
                                            <a href="<?=$ref_rel?>tienda?c=5">
                                            <i class="fa-solid fa-fish"></i>Pesca
                                            </a>
                                            <ul class="megamenu menu-categorias">
                                                <li class="menu-categorias">
                                                    <h4 class="menu-title">Pesca</h4>
                                                    <hr class="divider">
                                                    <ul>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Anzuelos">Anzuelos</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Cañas">Cañas</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Carretes">Carretes</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Estuche+de+pesca">Estuche de pesca</a></li>
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Fish+finders">Fish finders</a></li>   
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Lineas+de+pesca+y+lideres">Líneas de pesca y líderes</a></li>     
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Porta+cañas">Porta cañas</a></li>     
                                                        <li><a href="<?php echo $ref_rel;?>./tienda?c=Señuelos">Señuelos</a></li>                                               
                                                    </ul>
                                                </li>

                                            </ul>
                                        </li> -->
                                        <li>
                                            <a href="./tienda-nuevos-productos?c=NUEVOS+PRODUCTOS">
                                                <i class="fa-solid fa-cart-plus"></i></i>Nuevos Productos
                                            </a>
                                        </li>
                                        <li>
                                            <a href="<?php echo $ref_rel;?>tienda"
                                                class="font-weight-bold text-uppercase ls-15">
                                                Ver todos los productos<i class="w-icon-angle-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <nav class="main-nav ml-4">
                                <ul class="menu active-underline">
                                    <li class="active">
                                        <a href="<?php echo $ref_rel;?>">Inicio</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $ref_rel;?>tienda">Tienda</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $ref_rel;?>tienda-nuevos-productos?c=NUEVOS+PRODUCTOS">Nuevos productos</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="header-right">
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- End of Header -->

    </div>
    <!-- Start of Mobile Menu -->
    <div class="mobile-menu-wrapper">
        <div class="mobile-menu-overlay"></div>
        <!-- End of .mobile-menu-overlay -->

        <a href="#" class="mobile-menu-close"><i class="close-icon"></i></a>
        <!-- End of .mobile-menu-close -->

        <div class="mobile-menu-container scrollable"> 
            <div method="get" action="#" class="search-mobile header-search hs-rounded flex-row d-flex ml-2 input-wrapper">
                <input type="text" class="search-input-mobile" name="search" id="search2"
                    placeholder="Buscar..." required />
                <button id="searchbutton2" class="btn btn-search search-input-mobile" onclick="redirecionar('search2')" ><i class="w-icon-search"></i>
                </button>
            </div>
            <!-- End of Search Form -->
            <div class="tab">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a href="#main-menu" id="menu" class="nav-link ">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a href="#categories" id="categorias" class="nav-link">Categorias</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane active" id="menuMovil">
                    <ul class="mobile-menu">
                        <li>
                        <a href="<?php echo $ref_rel;?>">Inicio</a>
                        </li>
                        <li>
                        <a href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
                        </li>                        
                        <li>
                        <a href="<?php echo $ref_rel;?>tienda">Tienda</a>
                        </li>
                        <li>
                        <a href="<?php echo $ref_rel;?>tienda-nuevos-productos?c=NUEVOS+PRODUCTOS">Nuevos productos</a>
                        </li>
                        <li>
                        <a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content">
                <div class="tab-pane active" id="menuMovil1" style="display: none;">
                    <ul class="mobile-menu">
                        <li>
                        <a href="<?=$ref_rel?>tienda?c=1">Anclas y muelles</a>
                        </li>
                        <li>
                        <a href="<?=$ref_rel?>tienda?c=2">Barcos y Motores</a>
                        </li>                        
                        <li>
                        <a href="<?=$ref_rel?>tienda?c=3">Productos de Limpieza</a>
                        </li>
                        <li>
                        <a href="<?=$ref_rel?>tienda?c=4">Electrico</a>
                        </li>
                        <li>
                        <a href="<?=$ref_rel?>tienda?c=5">Pesca</a>
                        </li>
                        <li>
                        <a href="<?php echo $ref_rel;?>tienda-nuevos-productos?c=NUEVOS+PRODUCTOS">Nuevos productos</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="phone-icon-mobile d-xs-show d-lg-flex align-items-center">
                <a href="tel:9982010290" class="w-icon-call"></a>
                <div class="call-info d-lg-show">
                    <h4 class="chat font-weight-normal font-size-md text-normal ls-normal text-light mb-0">
                        <a href="<?php echo $ref_rel;?>contacto" class="text-capitalize">Contactanos</a></h4>
                    <a href="<?php echo $ref_rel;?>contacto" class="phone-number font-weight-bolder ls-50"><?php echo $SECCIONES["INICIO"]["num-tel"][0]; ?></a>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Mobile Menu -->
    <script>
    function redirecionar(id_el) {
        //alert
        //obetner texto input search
        var texto = document.getElementById(id_el).value;
        //redireccionar a pagina de busqueda
        window.location.href = "<?php echo $ref_rel;?>tienda?b=" + texto;
    }
    </script>
    <script>
        document.getElementById('categorias').addEventListener('click',function(e){
        e.preventDefault();
        document.getElementById('menuMovil').style.display = 'none'; 
        document.getElementById('menuMovil1').style.display = ''; 
        });
                        document.getElementById('menu').addEventListener('click',function(e){
        e.preventDefault();
        document.getElementById('menuMovil1').style.display = 'none'; 
        document.getElementById('menuMovil').style.display = ''; 
        });
    </script>
    <script>
        var input = document.getElementById("search");
        
        input.addEventListener("keypress", function(event) {
        if (event.key === "Enter") {
        event.preventDefault();
        document.getElementById("searchbutton").click();
        }
    });
        var input2 = document.getElementById("search2");
        
        input2.addEventListener("keypress", function(event) {
        if (event.key === "Enter") {
        event.preventDefault();
        document.getElementById("searchbutton2").click();
        }
    });
    </script>
    <!-- Plugin JS File -->
    <script src="./<?php echo $ref_rel;?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/floating-parallax/parallax.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/jquery.plugin/jquery.plugin.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/isotope/isotope.pkgd.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/jquery.countdown/jquery.countdown.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="./<?php echo $ref_rel;?>assets/vendor/zoom/jquery.zoom.js"></script>

    <!-- Main JS -->
    <script src="./<?php echo $ref_rel;?>assets/js/main.min.js"></script>
    <!--Font Awesome -->
    <script src="https://kit.fontawesome.com/af6f81d8c7.js" crossorigin="anonymous"></script>