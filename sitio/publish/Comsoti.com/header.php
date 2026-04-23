<?php
if (isset($_GET['buscar'])) {
    $search = htmlspecialchars($_GET['buscar']);
}
?>

<?php
    $current_page = basename($_SERVER['REQUEST_URI'], ".php");
?>
<script>
		var bus = new Vue();
		var ref_rel = '<?=$ref_rel?>';
</script>
<script><?php echo 'let search_text = "'.$search.'";'; ?></script>
<body>
<header>    
    <div class="header-top-area pl-165 pr-165">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-8 col-lg-6 col-md-6">
                    <div class="header-top-wrapper">
                        <div class="header-top-info d-none d-xl-block f-left">
                            <span style="font-size: 18px;"><i class="fas fa-heart"></i> Bienvenidos a <a href="#"> <label class="text-primary-blue-ultra" style="font-size: 20px;">Comprareactivos.mx</label> <label class="text-primary-red-ultra" style="font-size: 20px;"></label> </a>tu proveedor de confianza</span>
                        </div>
                        <div class="header-link f-left">
                            <span><a href="#" class="bg-primary-blue-ultra"><i class="fa-solid fa-phone"></i> 56-1002-1431</a></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="header-top-right text-md-right">
                        <div class="shop-menu">
                            <ul>
                                <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                                    <li><a href="<?php echo $ref_rel;?>perfil_cliente"><i class="fa-user-circle fa-solid"></i> Mi cuenta</a></li>
                                    <li><a href="<?php echo $ref_rel;?>carrito"><i class="fa-sharp fa-solid fa-cart-plus"></i> Carrito</a></li>
                                    <!--li><a href="wishlist.html"><i class="far fa-heart"></i> Wishlist</a></li-->
                                    <li><a href="<?php echo $ref_rel;?>login?logout=true"><i class="fa-lock fa-solid"></i> Cerrar sesión</a></li>
                                <?php else: ?>
                                    <li><a href="<?php echo $ref_rel;?>login"><i class="fa-sharp fa-solid fa-user-circle"></i> Iniciar sesión</a></li>
                                    <li><a href="<?php echo $ref_rel;?>carrito"><i class="fa-sharp fa-solid fa-cart-plus"></i> Carrito</a></li>
                                    <!--li><a href="wishlist.html"><i class="far fa-heart"></i> Wishlist</a></li-->
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="sticky-header" class="main-menu-area menu-01 pl-165 pr-165">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-3">
                    <div class="logo">
                        <a href="<?php echo $ref_rel;?>inicio"><img src="<?php echo $ref_rel ?>assets/img/logo/reactlogo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-9 d-none d-lg-block">
                    <div class="header-right f-right">
                        <!--div class="menu-bar info-bar f-right d-none d-md-none d-lg-block">
                            <a href="#"><i class="fal fa-bars"></i></a>
                        </div-->
                        <div class="header-search f-right d-none d-xl-block">
                            <form class="header-search-form" action="tienda" method="get">
                                <input value="<?php echo $search;?>" placeholder="Buscar" name="buscar" type="text">
                                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="<?php echo $current_page == 'inicio'? 'active':'';?>" style="margin-right:10%;"><a href="<?php echo $ref_rel;?>inicio">Inicio</a>
                                </li>
                                <li style="margin-right:10%;" class="<?php echo $current_page == 'tienda'? 'active':'';?>"><a href="<?php echo $ref_rel;?>tienda">Tienda</a>
                                </li>
                                <!--li><a href="<?php echo $ref_rel;?>blog">Blog </a></li-->
                                <li style="margin-right:10%;" class="<?php echo $current_page == 'nosotros'? 'active':'';?>"><a href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
                                </li>
                                <li class="<?php echo $current_page == 'contacto'? 'active':'';?>"><a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-12">
                    <div class="mobile-menu"></div>
                </div>
                <div class="header-search f-right buscador-movil">
                    <form class="header-search-form" action="tienda" method="get">
                        <input value="<?php echo $search;?>" placeholder="Buscar" name="buscar" type="text">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="extra-info">
        <div class="close-icon">
            <button>
                <i class="far fa-window-close"></i>
            </button>
        </div>
        <div class="logo-side mb-30">
            <a href="index.html">
                <img src="<?php echo $ref_rel ?>assets/img/logo/logo1.png" alt="">
            </a>
        </div>
        <div class="side-info mb-30">
            <div class="contact-list mb-30">
                <h4>Office Address</h4>
                <p>123/A, Miranda City Likaoli
                    Prikano, Dope</p>
            </div>
            <div class="contact-list mb-30">
                <h4>Phone Number</h4>
                <p>+0989 7876 9865 9</p>
                <p>+(090) 8765 86543 85</p>
            </div>
            <div class="contact-list mb-30">
                <h4>Email Address</h4>
                <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9bf2f5fdf4dbfee3faf6ebf7feb5f8f4f6">[email&#160;protected]</a></p>
                <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="d8bda0b9b5a8b4bdf6b5b9b1b498b0adb5f6bbb7b5">[email&#160;protected]</a></p>
            </div>
        </div>
        <div class="instagram">
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p1.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p2.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p3.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p4.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p5.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p6.jpg" alt="">
            </a>
        </div>
        <div class="social-icon-right mt-20">
            <a href="#">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#">
                <i class="fab fa-google-plus-g"></i>
            </a>
            <a href="#">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    </div>
</header>

</body>