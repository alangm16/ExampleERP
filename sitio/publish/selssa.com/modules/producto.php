<?php
    if (!isset($_GET["p"]) || $_GET["p"] == "") {
        echo '<script type="text/javascript">window.history.back();</script>';
    }

    $data = array(
        "p" => $_GET['p'],
    );

    $PRODUCTO = get_ecommerce_producto($token, $data['p']);
    $PRODUCTO_DATOS_G = $PRODUCTO["DATOS_GENERALES_PRODUCTO"];
    $PRODUCTO_DATOS_A = $PRODUCTO["DATOS_ADICIONALES_PRODUCTO"];
    $PRODUCTO_FOTOS = $PRODUCTO["FOTOS_PRODUCTO"];
?>
<style>
.tab-content .tab-pane .row .col-md-7 ul {
    margin-left: 3rem;
    margin-top: 40px;
}
.tab-content .tab-pane .row .col-md-7 ul li {
    padding-left: 30px;
    position: relative;
}
.tab-content .tab-pane .row .col-md-7 ul li::before {
    content: '';
    position: absolute;
    display: inline-block;
    left: 0;
    top: .5em;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #15171A;
}
* + .single-product-qty {
    margin-top: 10px;
}
</style>
<section class="section section-lg bg-white">
    <div class="container">
        <div class="row row-40">
            <div class="col-md-6">
                <div class="slick-gallery">
                    <!-- Slick Carousel-->
                    <div class="slick-slider carousel-parent" data-items="1" data-child="#child-carousel" data-for="#child-carousel" data-lightgallery="group">
                        <?php
                            foreach ($PRODUCTO_FOTOS as $key => $value) {
                                echo '<div class="item">
                                    <a class="link-img" href="' . $global_public_repo . '/foto_producto/' . $value["IMAGEN"] . '" data-lightgallery="item">
                                        <img src="' . $global_public_repo . '/foto_producto/' . $value["IMAGEN"] . '" alt="" width="500" height="500" loading="lazy">
                                    </a>
                                </div>';
                            }
                        ?>
                    </div>
                    <div class="slick-slider carousel-child" id="child-carousel" data-for=".carousel-parent" data-arrows="true" data-loop="false" data-dots="false" data-swipe="true" data-items="4" data-xs-items="4" data-sm-items="5" data-md-items="5" data-lg-items="6" data-xl-items="7" data-slide-to-scroll="1">
                        <?php
                            foreach ($PRODUCTO_FOTOS as $key => $value) {
                                echo '<div class="item">
                                    <img src="' . $global_public_repo . '/foto_producto/' . $value["IMAGEN"] . '" alt="" width="500" height="500" loading="lazy">
                                </div>';
                            }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="single-product">
                    <h4 class="single-product-title"><?php echo $PRODUCTO_DATOS_G["NOMBRE"]; ?></h4>
                    <p class="single-product-text"><?php echo $PRODUCTO_DATOS_G["CATEGORIA"]; ?></p>
                    <div class="single-product-options">
                        <div class="single-product-qty">
                            <a class="btn btn-dark btn-block" href="https://wa.me/525577855262">
                                <span class="btn-icon">
                                    <svg class="icon-svg-stroke" width="24" height="24" fill="none">
                                        <g opacity="0.6">
                                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                                            width="24" height="24"
                                            viewBox="0 0 172 172"
                                            style=" fill:#000000;"><g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><path d="M0,172v-172h172v172z" fill="none"></path><g fill="#ffffff"><path d="M86.08399,14.33333c-39.45967,0 -71.58235,32.09502 -71.59668,71.55469c-0.00717,12.61333 3.29655,24.92701 9.56022,35.77734l-9.71419,36.00131l37.49902,-8.86035c10.45617,5.70467 22.22697,8.69922 34.20963,8.70638h0.028c39.4525,0 71.56118,-32.10219 71.58268,-71.55469c0.01433,-19.12784 -7.42377,-37.11191 -20.9401,-50.64258c-13.51633,-13.5235 -31.47925,-20.97493 -50.62858,-20.9821zM86.06999,28.66667c15.308,0.00717 29.69396,5.97554 40.50846,16.78288c10.8145,10.82167 16.75522,25.2008 16.74089,40.49447c-0.01433,31.56199 -25.68702,57.23535 -57.26335,57.23535c-9.55317,-0.00717 -19.01607,-2.40588 -27.35091,-6.95671l-4.8291,-2.63151l-5.33301,1.25976l-14.10937,3.33138l3.44336,-12.79362l1.55371,-5.73894l-2.96745,-5.15104c-5.00233,-8.65733 -7.64974,-18.55584 -7.64258,-28.61067c0.01433,-31.54767 25.69452,-57.22135 57.24935,-57.22135zM60.7487,52.85417c-1.19683,0 -3.13195,0.44792 -4.77311,2.23958c-1.64117,1.7845 -6.27083,6.10656 -6.27083,14.90723c0,8.80067 6.41081,17.30772 7.30664,18.50455c0.88867,1.18967 12.37448,19.82031 30.55632,26.98698c15.10733,5.9555 18.17568,4.78017 21.45801,4.47917c3.28233,-0.29383 10.58909,-4.31825 12.07975,-8.49641c1.49066,-4.17817 1.49414,-7.77226 1.0498,-8.51042c-0.44433,-0.74533 -1.6377,-1.18978 -3.42936,-2.08561c-1.7845,-0.89583 -10.57856,-5.21409 -12.21973,-5.80892c-1.64117,-0.59483 -2.84158,-0.89583 -4.03125,0.89583c-1.18967,1.79167 -4.60861,5.80903 -5.65494,6.9987c-1.04633,1.19683 -2.08561,1.35775 -3.87728,0.46191c-1.79167,-0.903 -7.55232,-2.79668 -14.38932,-8.88835c-5.31767,-4.73717 -8.90582,-10.58203 -9.95215,-12.37369c-1.03917,-1.7845 -0.09798,-2.76466 0.79785,-3.65332c0.80267,-0.80267 1.77767,-2.08908 2.6735,-3.13542c0.88867,-1.04633 1.19683,-1.79178 1.79167,-2.98145c0.59483,-1.18966 0.29036,-2.23958 -0.15398,-3.13541c-0.44433,-0.89583 -3.92397,-9.7292 -5.51497,-13.26953c-1.34017,-2.97417 -2.75558,-3.04326 -4.03125,-3.09342c-1.03917,-0.043 -2.2257,-0.04199 -3.41536,-0.04199z"></path></g></g></svg>
                                                                                    </g>
                                    </svg>
                                </span>
                                <span>Contáctanos por WhatsApp</span>
                            </a>
                        </div>
                        <div class="single-product-qty">
                            <a class="btn btn-dark btn-block" href="mailto:ventas@selssa.com">
                                <span class="btn-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="24" height="24" fill="#ffffff">
                                        <path d="M0 128C0 92.65 28.65 64 64 64H448C483.3 64 512 92.65 512 128V384C512 419.3 483.3 448 448 448H64C28.65 448 0 419.3 0 384V128zM48 128V150.1L220.5 291.7C241.1 308.7 270.9 308.7 291.5 291.7L464 150.1V127.1C464 119.2 456.8 111.1 448 111.1H64C55.16 111.1 48 119.2 48 127.1L48 128zM48 212.2V384C48 392.8 55.16 400 64 400H448C456.8 400 464 392.8 464 384V212.2L322 328.8C283.6 360.3 228.4 360.3 189.1 328.8L48 212.2z"/>
                                    </svg>
                                </span>&nbsp;
                                <span>Contáctanos por Email</span>
                            </a>
                        </div>
                        <?php
                            if ($PRODUCTO_DATOS_A["ficha-tecnica"]["VALOR"]) {
                                echo '<div class="single-product-qty">
                                    <a class="btn btn-dark btn-block" target="_blank" href="' . $PRODUCTO_DATOS_A["ficha-tecnica"]["VALOR"] .'">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="24" height="24" fill="#ffffff">
                                            <path d="M365.3 93.38l-74.63-74.64C278.6 6.742 262.3 0 245.4 0L64-.0001c-35.35 0-64 28.65-64 64l.0065 384c0 35.34 28.65 64 64 64H320c35.2 0 64-28.8 64-64V138.6C384 121.7 377.3 105.4 365.3 93.38zM336 448c0 8.836-7.164 16-16 16H64.02c-8.838 0-16-7.164-16-16L48 64.13c0-8.836 7.164-16 16-16h160L224 128c0 17.67 14.33 32 32 32h79.1V448zM96 280C96 293.3 106.8 304 120 304h144C277.3 304 288 293.3 288 280S277.3 256 264 256h-144C106.8 256 96 266.8 96 280zM264 352h-144C106.8 352 96 362.8 96 376s10.75 24 24 24h144c13.25 0 24-10.75 24-24S277.3 352 264 352z"/>
                                        </svg>&nbsp;&nbsp;
                                        <span>Ficha técnica</span>
                                    </a>
                                </div>';
                            }
                            if ($PRODUCTO_DATOS_A["marca"]["VALOR"]) {
                                echo '<ul class="single-product-details">
                                    <li>Marca: <a href="#">' . $PRODUCTO_DATOS_A["marca"]["VALOR"] . '</a></li>
                                </ul>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <!--Bootstrap tabs-->
        <div class="tabs-custom tabs-horizontal tabs-classic" id="tabs-1">
            <!--Nav tabs-->
            <ul class="nav nav-tabs">
                <li class="nav-item" role="presentation"><a class="nav-link" href="#tabs-1-1" data-toggle="tab">Descripción</a></li>
            </ul>
            <!--Tab panes-->
            <div class="tab-content">
                <div class="tab-pane fade" id="tabs-1-1">
                    <h3>Descripción</h3>
                    <div class="row row-30 flex-md-row-reverse offset-sm justify-content-between">
                        <div class="col-md-4"><img class="rounded" src="<?php echo $global_public_repo . "/" . $PRODUCTO_DATOS_G["IMAGEN"]; ?>" alt="" width="360" height="260" loading="lazy">
                        </div>
                        <div class="col-md-7">
                            <?php echo $PRODUCTO_DATOS_G["DESCRIPCION"]; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>