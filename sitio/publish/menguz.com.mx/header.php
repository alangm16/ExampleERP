<?php 

$vistas_excluidas = ["cart","checkout","resumen"];
$carrito_lateral = !in_array($_REQUEST["view"], $vistas_excluidas);
session_start();

if($_REQUEST["view"] != "resumen" && $_REQUEST["view"] != "pago-exitoso" && $_REQUEST["view"] != "pago-pendiente" && $_REQUEST["view"] != "pago-fallido" && $_REQUEST["view"] != "pago-cupon" && $_REQUEST["view"] != "producto"){
    $parametros = '';
    $parametros .= isset($_REQUEST["b"]) ? '&b=' . $_REQUEST["b"] : '';
    $parametros .= isset($_REQUEST["c"]) ? '&c=' . $_REQUEST["c"] : '';
    $parametros .= isset($_REQUEST["p1"]) ? '&p1=' . $_REQUEST["p1"] : '';
    $parametros .= isset($_REQUEST["p2"]) ? '&p2=' . $_REQUEST["p2"] : '';
    $parametros .= isset($_REQUEST["pag"]) ? '&pag=' . $_REQUEST["pag"] : '';
    if(!isset($_GET['W'])){
        echo "<script language=\"JavaScript\">
        document.location=\"$PHP_SELF?W=\"+screen.width+\"$parametros\";
        </script>";
    }else{
        echo "<script language=\"JavaScript\">
        if(".$_GET['W']."!= screen.width){
            document.location=\"$PHP_SELF?W=\"+screen.width+\"$parametros\";
        }
        </script>";
    }
}else if($_REQUEST["view"] === "producto"){
    echo "<script language=\"JavaScript\">
    if(".$_GET['W']."!= screen.width){
        document.location=\"./\"+screen.width;
    }
    </script>";
}
?>
<style>


@media only screen and (max-width: 991px){
    .element-desktop{
        display: none !important;
    }
    .cart-desktop{
        display: none;
    }
    
    .search-mobile{
        width: 90%;
        margin: auto;
    }
    .dropdown-box{
        height: calc(100% - 93px);
    }
}
@media only screen and (min-width: 991px){
    .element-mobile{
        display: none !important;
    }
    .nav-item {
    padding: 15px 0 !important;
    }
    .cart-desktop{
        padding-left: 40px;
    }
    .cart-mobile{
        display: none;
    }
    .search-mobile{
        width: 1000px;
    }
/*     .cart-dropdown{
        width: 0% !important;
        max-width: 34rem;
    }
    .cart-offcanvas {
        width: 0% !important;
        max-width: 34rem;
    }
    .dropdown-box{
        width: 0% !important;
        max-width: 34rem;
    } */
}

</style>
<div class="navbar-area header-height-mobile" ng-controller="busqueda_controller">
    <div class="mobile-nav">
        <a href="<?php echo $ref_rel; ?>" class="logo">
            <img src="<?php echo $ref_rel; ?>assets/img/menguz/colorwslogan.svg" alt="Giano Logo" style="width:100px">
        </a>
    </div>

    <div class="main-nav giano-nav-two">
        <nav class="navbar navbar-expand-md navbar-light">
            <div class="container-fluid" style="margin-bottom: 0% !important;">
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent" style="margin: auto; align-items: center; justify-content: center;">
                    <div class="p-4 element-desktop" style="width: 220px;">
                        <div class="" style="margin-top: 4%;">
                            <a class="navbar-brand" href="<?php echo $ref_rel; ?>">
                                <img src="<?php echo $ref_rel; ?>assets/img/menguz/colorwslogan.svg"
                                    alt="Giano Logo"
                                    style="max-width: none; width: 150px; position: relative;">
                            </a>
                        </div>
                    </div>
                    <?php if($_GET['W'] < 991): ?>
                        <script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>
                    <?php endif; ?>
                    <a href="#" class="cart-toggle label-down link cart-mobile" id="btn-abrir-carrito-2" style="position: absolute; margin-top: -45px; margin-left: 73vw;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32.402" height="32" viewBox="0 0 32.402 32">
                            <path d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z" />
                        </svg>
                        <!-- <span v-if="carrito.length > 0" style="color: black;" class="cart-count">{{carrito.length}}</span> -->
                    </a>                   
                    <div class="search-mobile" style="">
                        <div class="row d-flex">
                            <div class="col d-flex align-items-start">
                                <form class="form-inline pt-4 busqueda-head" style="width: 100%;">
                                    <div class="input-group search-field" style="padding:2px 0px;">
                                        <input ng-keyup.enter="reelanzar_busqueda()" id="txt-busqueda" type="search"
                                            class="form-control" placeholder="Buscar" style="height:44px; padding:4px;">
                                        <div class="input-group-append">
                                            <button class="btn btn-vino" type="submit"
                                                style="width:44px;height:44px; padding:4px;"
                                                ng-click="reelanzar_busqueda()"><i class="fa fa-search"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="row d-flex justify-content-center  " style="margin-left: 0%;">
                            <ul class="navbar-nav" style="align-items: center; justify-content: center;">
                                <li class="nav-item">
                                    <a href="<?php echo $ref_rel; ?>inicio" class="nav-link">INICIO</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link">VINOS</a>
                                    <ul class="dropdown-menu">
                                        <?php foreach($vinos_menu as $key => $value): ?>
                                        <li class="nav-item">
                                            <a
                                                href='<?php echo $ref_rel; ?>catalogo?c=<?= implode('+', explode(' ', $value)) ?>'>
                                                <?= $value; ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link">LICORES</a>
                                    <ul class="dropdown-menu mega-menu-custom">
                                        <?php foreach($licores_menu as $key => $value): ?>
                                        <li class="nav-item">
                                            <a
                                                href='<?php echo $ref_rel; ?>catalogo?c=<?= implode('+', explode(' ', $value)) ?>'>
                                                <?= $value; ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link">MEZCLADORES</a>
                                    <ul class="dropdown-menu">
                                        <?php foreach($mezcladores_menu as $key => $value): ?>
                                        <li class="nav-item">
                                            <a
                                                href='<?php echo $ref_rel; ?>catalogo?c=<?= implode('+', explode(' ', $value)) ?>'>
                                                <?= $value; ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <!-- catalogo?c=abarrotes" -->
                                    <a disabled class="nav-link">ABARROTES</a>
                                    <ul class="dropdown-menu">
                                        <?php foreach($abarrotes_menu as $key => $value): ?>
                                        <li class="nav-item">
                                            <a
                                                href='<?php echo $ref_rel; ?>catalogo?c=<?= implode('+', explode(' ', $value)) ?>'>
                                                <?= $value; ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="<?php echo $ref_rel; ?>contacto" class="nav-link">CONTACTO</a>
                                </li>
                                

                                <li class="nav-item">
                                    <?php 
						$vistas_usu = ["login", "signup"];
						if( !in_array($_REQUEST["view"], $vistas_usu) ): 
						?>
                                    <?php if($_SESSION["logged_in"] == "true"): ?>
                                    <a class="nav-link"><?php echo $_SESSION["nombre"]; ?></a>
                                    <ul class="dropdown-menu">
                                        <?php if($_REQUEST["view"] != "usuario"):?>
                                        <li class="nav-item">
                                            <a href="<?=$ref_rel?>usuario" class="nav-link">Mi Cuenta</a>
                                        </li>
                                        <?php endif; ?>
                                        <li class="nav-item">
                                            <a href="<?=$ref_rel?>login?logout=true" class="nav-link">Cerrar Sesión</a>
                                        </li>
                                    </ul>
                                    <?php else: ?>
                                    <a href="<?=$ref_rel?>login" class="nav-link text-center">INGRESAR</a>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <!-- Start carrito -->
                    <?php if($carrito_lateral): ?>
                    <div id="vue-carrito" class="" style="">
                        <div class="dropdown cart-dropdown cart-offcanvas mr-0 mr-lg-2">
                            <div class="cart-overlay" id="cart-overlay"></div>
                                <a href="#" class="cart-toggle label-down link cart-desktop" id="btn-abrir-carrito">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32.402" height="32"
                                        viewBox="0 0 32.402 32">
                                        <path
                                            d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z" />
                                    </svg>
                                    <span v-if="carrito.length > 0" style="color: black;"
                                        class="cart-count">{{carrito.length}}</span>
                                    <span class="cart-label" style="color: black;">Carrito</span>
                                </a>
                            
                            <div class="dropdown-box" style="overflow: scroll;">
                                <div class="cart-header">
                                    <span>Carrito</span>
                                    <a href="#" id="btn-cerrar-carrito" style="color:#4d0322;"> Cerrar
                                        <!--<i class="w-icon-long-arrow-right"></i> -->
                                    </a>
                                </div>

                                <div v-if="carrito.length > 0">
                                    <div class="products carrito-lista-productos">
                                        <div v-for="producto in carrito" :key="producto.ID"
                                            class="product product-cart">
                                            <div class="product-detail carrito-producto-nombre">
                                                <a href="product-default.html" class="product-name"
                                                    style="color:#4d0322;">{{producto.NOMBRE}}</a>
                                                <div class="price-box">

                                                    <!-- <button class="boton-cantidad-carrito w-icon-minus mr-1" @click="decrementarCantidad(producto)"></button>
													<button class="boton-cantidad-carrito w-icon-plus mr-2" @click="incrementarCantidad(producto)"></button> -->
                                                    <span class="product-quantity">{{producto.CANTIDAD}}</span>

                                                    <span class="product-price">${{producto.PRECIO}}</span>
                                                    <span lass="product-price">
                                                        <div class="">
                                                            <span class="minus-btn"
                                                                @click="decrementarCantidad(producto, false)">
                                                                <i class="fa fa-minus"></i>
                                                            </span>
                                                            <input type="number" v-model="producto.CANTIDAD"
                                                                style="border-radius: 5px; width: 100px">
                                                            <span class="plus-btn"
                                                                @click="incrementarCantidad(producto, false)">
                                                                <i class="fa fa-plus"></i>
                                                            </span>
                                                        </div>
                                                    </span>
                                                    <hr>

                                                </div>
                                            </div>
                                            <figure class="product-media">
                                                <a href="product-default.html" class="carrito-imagen-div">
                                                    <img :src="getRutaImagen(producto)" alt="product" />
                                                </a>
                                            </figure>
                                            <button class="btn btn-link btn-close" @click="removeFromCarrito(producto)"
                                                aria-label="button">
                                                <!-- <i class="fas fa-times"></i> -->
                                            </button>
                                        </div>
                                    </div>

                                    <div class="cart-total">
                                        <label>Subtotal:</label>
                                        <span class="price">{{carritoTotal() | divisa}}</span>
                                    </div>

                                    <div class="cart-action">
                                        <a @click="guardarYRedireccionar('cart')"
                                            class="btn btn-dark btn-outline btn-rounded">Ver carrito</a>
                                        <a style="display: none;" @click="guardarYRedireccionar('checkout')"
                                            class="btn btn-primary  btn-rounded"
                                            style="background-color:#4d0322; border-color:#4d0322;">Pagar</a>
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
                        <?php if($_GET['W'] >= 991): ?>
                            <script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- End carrito -->
                </div>
            </div>
        </nav>
    </div>
</div>


<div class="sidebar-modal">
    <div class="modal right fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <i class="fa fa-times"></i>
                        </span>
                    </button>
                    <h2 class="modal-title" id="myModalLabel2">
                        <a href="index-2.html">
                            <img src="assets/img/logo.png" alt="Logo">
                        </a>
                    </h2>
                </div>
                <div class="modal-body">
                    <div class="sidebar-modal-widget">
                        <h3 class="title">Mi Cuenta</h3>
                        <ul>
                            <li>
                                <a href="log-in.html">Entrar</a>
                            </li>
                            <li>
                                <a href="sign-up.html">Registrarse</a>
                            </li>
                            <li>
                                <a href="faq.html">Preguntas Frecuentes</a>
                            </li>
                            <li>
                                <a href="#">Salir</a>
                            </li>
                        </ul>
                    </div>
                    <div class="sidebar-modal-widget">
                        <h3 class="title">Contacto</h3>
                        <ul class="contact-info">
                            <li>
                                <i class="fa fa-map-marker"></i>
                                Dirección
                                <span>Tacuba 25, Centro, CDMX</span>
                            </li>
                            <li>
                                <i class="fa fa-phone"></i>
                                Correo
                                <span><a href="https://templates.envytheme.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="d5b2bcb4bbba95b2b8b4bcb9fbb6bab8">[email&#160;protected]</a></span>
                            </li>
                            <li>
                                <i class="fa fa-envelope"></i>
                                Télefono
                                <span>(55)7098-3876 · (55)7098-3913</span>
                            </li>
                        </ul>
                    </div>
                    <div class="sidebar-modal-widget">
                        <h3 class="title">Síguenos</h3>
                        <ul class="social-list">
                            <li>
                                <a href="#">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-linkedin"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type=number] {
    -moz-appearance: textfield;
}
</style>