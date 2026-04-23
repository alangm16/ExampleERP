<?php

$CATEGORIAS = get_categorias_ecommerce($token);

?>

<!-- shop-page-section -->
<section class="shop-page-section">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                <div class="shop-sidebar default-sidebar">
                    <div class="sidebar-widget sidebar-search">
                        <div class="widget-title">
                            <h3 class="mondepool-title">Buscar</h3>
                        </div>
                        <div class="search-inner">
                            <form action="./accesorios?c=<?php echo $_GET['c'] ?>" method="get">
                                <div class="form-group">
                                    <input type="search" placeholder="Buscar" autocomplete="no" name="b" value="<?php echo $_GET['b'] ?>">
                                    <button type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="sidebar-widget sidebar-category">
                        <div class="widget-title">
                            <h3 class="mondepool-title">Categorías</h3>
                        </div>
                        <div class="widget-content">
                            <ul class="category-list clearfix">
                                <?php foreach ($CATEGORIAS as $key => $value) { ?>
                                <li>
                                    <a href="./accesorios?c=<?php echo $value["CATEGORIA"]; ?>&b=<?php echo $_GET['b']; ?>">
                                        <i class="far fa-long-arrow-right"></i> <?php echo $value["CATEGORIA"]; ?>
                                    </a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                <div class="our-shop">
                    <div class="item-shorting clearfix"></div>
                    </div>
                    <div class="row clearfix">
                        <?php foreach ($PRODUCTOS as $producto) { ?>
                        <div class="col-lg-6 col-md-6 col-sm-12 shop-block">
                            <div class="shop-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500m">
                                <div class="inner-box">
                                    <figure class="image-box"><img src="<?php echo $global_public_repo . '/' . $producto['IMAGEN']; ?>" alt="<?php echo $producto['ALT_IMAGEN']; ?>"></figure>
                                    <div class="lower-content">
                                        <div class="shape" style="background-image: url(assets/images/shape/shape-7.png);"></div>
                                        <h4 class="mondepool-title"><a href="./accesorios/<?php echo $producto['PERMALINK']; ?>"><?php echo $producto['NOMBRE'] ?></a></h4>
                                        <p class="pt-2 mb-2"><?php echo $producto['DESCRIPCION']; ?></p>
                                        <div class="btn-box mt-2">
                                            <a href="./accesorios/<?php echo $producto['PERMALINK']; ?>" class="theme-btn btn-two">Ver producto</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- shop-page-section end -->
