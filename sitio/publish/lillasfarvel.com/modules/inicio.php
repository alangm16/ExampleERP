<div class="fullwidth-template" ng-controller="inicio_controller" ng-init="init();">
    <div class="slide-home-02">
        <div class="response-product product-list-owl owl-slick equal-container better-height"
             data-slick="{&quot;arrows&quot;:false,&quot;slidesMargin&quot;:0,&quot;dots&quot;:true,&quot;infinite&quot;:false,&quot;speed&quot;:300,&quot;slidesToShow&quot;:1,&quot;rows&quot;:1}"
             data-responsive="[{&quot;breakpoint&quot;:480,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;0&quot;}},{&quot;breakpoint&quot;:768,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;0&quot;}},{&quot;breakpoint&quot;:992,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;0&quot;}},{&quot;breakpoint&quot;:1200,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;0&quot;}},{&quot;breakpoint&quot;:1500,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;0&quot;}}]">
            <?php if ($SECCIONES["PRINCIPAL"]["banner-titulo"][0] != ""): ?>
            <div class="slide-wrap">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][0]; ?>" alt="image">
                <div class="slide-info">
                    <div class="container-fluid container-banner">
                        <div class="slide-inner" style="width: 45%;">
                            <h5><?php echo $SECCIONES["PRINCIPAL"]["banner-encabezado"][0]; ?></h5>
                            <h1><?php echo $SECCIONES["PRINCIPAL"]["banner-titulo"][0]; ?></h1>
                            <h2><?php echo $SECCIONES["PRINCIPAL"]["banner-texto"][0]; ?></h2>
                            <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][0])->link; ?>">
                                <?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][0])->texto; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($SECCIONES["PRINCIPAL"]["banner-titulo"][1] != ""): ?>
            <div class="slide-wrap">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][1]; ?>" alt="image">
                <div class="slide-info">
                    <div class="container-fluid container-banner">
                        <div class="slide-inner" style="width: 45%;">
                            <h5><?php echo $SECCIONES["PRINCIPAL"]["banner-encabezado"][1]; ?></h5>
                            <h1><?php echo $SECCIONES["PRINCIPAL"]["banner-titulo"][1]; ?></h1>
                            <h2><?php echo $SECCIONES["PRINCIPAL"]["banner-texto"][1]; ?></h2>
                            <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][1])->link; ?>">
                                <?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][1])->texto; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?><?php if ($SECCIONES["PRINCIPAL"]["banner-titulo"][2] != ""): ?>
            <div class="slide-wrap">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][2]; ?>" alt="image">
                <div class="slide-info">
                    <div class="container-fluid container-banner">
                        <div class="slide-inner" style="width: 45%;">
                            <h5><?php echo $SECCIONES["PRINCIPAL"]["banner-encabezado"][2]; ?></h5>
                            <h1><?php echo $SECCIONES["PRINCIPAL"]["banner-titulo"][2]; ?></h1>
                            <h2><?php echo $SECCIONES["PRINCIPAL"]["banner-texto"][2]; ?></h2>
                            <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][2])->link; ?>">
                                <?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][2])->texto; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($SECCIONES["PRINCIPAL"]["banner-titulo"][3] != ""): ?>
            <div class="slide-wrap">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][3]; ?>" alt="image">
                <div class="slide-info">
                    <div class="container-fluid container-banner">
                        <div class="slide-inner" style="width: 45%;">
                            <h5><?php echo $SECCIONES["PRINCIPAL"]["banner-encabezado"][3]; ?></h5>
                            <h1><?php echo $SECCIONES["PRINCIPAL"]["banner-titulo"][3]; ?></h1>
                            <h2><?php echo $SECCIONES["PRINCIPAL"]["banner-texto"][3]; ?></h2>
                            <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][3])->link; ?>">
                                <?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][3])->texto; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>


        </div>
    </div>
    <div class="section-001 section-004">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-3">
                    <div class="kreen-banner style-04 left-center">
                        <div class="banner-inner">
                            <figure class="banner-thumb">
                                <a href="<?php echo $ref_rel; ?>tienda?c=Mejorando+mi+entorno">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["categorias-imagen"][1]; ?>"
                                     class="attachment-full size-full" alt="img">
                                </a>
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-3">
                    <div class="kreen-banner style-04 left-center">
                        <div class="banner-inner">
                            <figure class="banner-thumb">
                                <a href="<?php echo $ref_rel; ?>tienda?c=Cuidándome">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["categorias-imagen"][0]; ?>"
                                     class="attachment-full size-full" alt="img">
                                </a>
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-3">
                    <div class="kreen-banner style-04 left-center">
                        <div class="banner-inner">
                            <figure class="banner-thumb">
                                <a href="<?php echo $ref_rel; ?>tienda?c=Alimentando+el+alma">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["categorias-imagen"][2]; ?>"
                                     class="attachment-full size-full" alt="img">
                                </a>
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-3">
                    <div class="kreen-banner style-04 left-center">
                        <div class="banner-inner">
                            <figure class="banner-thumb">
                                <a href="<?php echo $ref_rel; ?>tienda?c=Alimentación+saludable">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["categorias-imagen"][3]; ?>"
                                     class="attachment-full size-full" alt="img">
                                </a>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section-011" style="margin-bottom: 40px;">
        <div class="container">
            <div class="kreen-heading style-01">
                <div class="heading-inner">
                    <h3 class="title">
                        <?php echo $SECCIONES["PRINCIPAL"]["productos-titulo"][0]; ?>
                    </h3>
                    <div class="subtitle">
                        <?php echo $SECCIONES["PRINCIPAL"]["productos-texto"][0]; ?>
                    </div>
                </div>
            </div>
            <div class="kreen-products style-04" ng-controller="carrito_controller" ng-init="draw_span_agregados();">
                <div class="response-product product-list-owl owl-slick equal-container better-height"
                     data-slick="{&quot;arrows&quot;:true,&quot;slidesMargin&quot;:30,&quot;dots&quot;:false,&quot;infinite&quot;:false,&quot;speed&quot;:300,&quot;slidesToShow&quot;:4,&quot;rows&quot;:1}"
                     data-responsive="[{&quot;breakpoint&quot;:480,&quot;settings&quot;:{&quot;slidesToShow&quot;:1,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:768,&quot;settings&quot;:{&quot;slidesToShow&quot;:2,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:992,&quot;settings&quot;:{&quot;slidesToShow&quot;:3,&quot;slidesMargin&quot;:&quot;20&quot;}},{&quot;breakpoint&quot;:1200,&quot;settings&quot;:{&quot;slidesToShow&quot;:3,&quot;slidesMargin&quot;:&quot;20&quot;}},{&quot;breakpoint&quot;:1500,&quot;settings&quot;:{&quot;slidesToShow&quot;:4,&quot;slidesMargin&quot;:&quot;30&quot;}}]">
                    <div class="product-item recent-product style-04 rows-space-0 post-93 product type-product status-publish has-post-thumbnail product_cat-light product_cat-table product_cat-new-arrivals product_tag-table product_tag-sock first instock shipping-taxable purchasable product-type-simple  ">
                        <div class="product-inner tooltip-top tooltip-all-top">
                            <div class="product-thumb">
                                <a class="thumb-link"
                                   href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" tabindex="0">
                                    <img class="img-responsive"
                                         src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>"
                                         alt="" width="270" height="350">
                                </a>
                                <div class="group-button">
                                    <div class="add-to-cart">
                                        <a class="button product_type_simple add_to_cart_button ajax_add_to_cart" ng-click="agregar_a_carrito(<?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);">Agregar</a></div>
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="button yith-wcqv-button">Vista de producto</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name product_title">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>"
                                       tabindex="0"><?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></a>
                                </h3>
                                <span class="price">
                                    <?php
                                                if ($PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
                                                    echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span></del> '; 
                                        }
                                     ?>
                                    <span class="kreen-Price-amount amount"><span
                                        class="kreen-Price-currencySymbol">$</span><?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span></span>
                                <div class="rating-wapper nostar">
                                    <?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
                                    <br>
                                    <span id="span-bolsa-<?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="span-agregado-a-bolsa" style="display: none;">Agregado a bolsa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-item recent-product style-04 rows-space-0 post-93 product type-product status-publish has-post-thumbnail product_cat-light product_cat-table product_cat-new-arrivals product_tag-table product_tag-sock first instock shipping-taxable purchasable product-type-simple  ">
                        <div class="product-inner tooltip-top tooltip-all-top">
                            <div class="product-thumb">
                                <a class="thumb-link"
                                   href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" tabindex="0">
                                    <img class="img-responsive"
                                         src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>"
                                         alt="" width="270" height="350">
                                </a>
                                <div class="flash">
                                    <span class="onnew"><span class="text">Nuevo</span></span></div>
                                <div class="group-button">
                                    <div class="add-to-cart">
                                        <a class="button product_type_simple add_to_cart_button ajax_add_to_cart" ng-click="agregar_a_carrito(<?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);">Agregar</a></div>
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="button yith-wcqv-button">Vista de producto</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name product_title">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>"
                                       tabindex="0"><?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></a>
                                </h3>
                                <span class="price">
                                    <?php
                                        if ($PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
                                            echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span></del> '; 
                                        }
                                     ?>
                                    <span class="kreen-Price-amount amount"><span
                                        class="kreen-Price-currencySymbol">$</span><?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span></span>
                                <div class="rating-wapper nostar">
                                    <?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
                                    <br>
                                    <span id="span-bolsa-<?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="span-agregado-a-bolsa" style="display: none;">Agregado a bolsa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-item recent-product style-04 rows-space-0 post-93 product type-product status-publish has-post-thumbnail product_cat-light product_cat-table product_cat-new-arrivals product_tag-table product_tag-sock first instock shipping-taxable purchasable product-type-simple  ">
                        <div class="product-inner tooltip-top tooltip-all-top">
                            <div class="product-thumb">
                                <a class="thumb-link"
                                   href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" tabindex="0">
                                    <img class="img-responsive"
                                         src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>"
                                         alt="" width="270" height="350">
                                </a>
                                <div class="flash">
                                    <span class="onnew"><span class="text">Nuevo</span></span></div>
                                <div class="group-button">
                                    <div class="add-to-cart">
                                        <a class="button product_type_simple add_to_cart_button ajax_add_to_cart" ng-click="agregar_a_carrito(<?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);">Agregar</a></div>
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="button yith-wcqv-button">Vista de producto</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name product_title">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>"
                                       tabindex="0"><?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></a>
                                </h3>
                                <span class="price">
                                    <?php
                                        if ($PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
                                            echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span></del> '; 
                                        }
                                     ?>
                                    <span class="kreen-Price-amount amount"><span
                                        class="kreen-Price-currencySymbol">$</span><?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span></span>
                                <div class="rating-wapper nostar">
                                    <?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
                                    <br>
                                    <span id="span-bolsa-<?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="span-agregado-a-bolsa" style="display: none;">Agregado a bolsa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-item recent-product style-04 rows-space-0 post-93 product type-product status-publish has-post-thumbnail product_cat-light product_cat-table product_cat-new-arrivals product_tag-table product_tag-sock first instock shipping-taxable purchasable product-type-simple  ">
                        <div class="product-inner tooltip-top tooltip-all-top">
                            <div class="product-thumb">
                                <a class="thumb-link"
                                   href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" tabindex="0">
                                    <img class="img-responsive"
                                         src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>"
                                         alt="" width="270" height="350">
                                </a>
                                <div class="flash">
                                    <span class="onnew"><span class="text">Nuevo</span></span></div>
                                <div class="group-button">
                                    <div class="add-to-cart">
                                        <a class="button product_type_simple add_to_cart_button ajax_add_to_cart" ng-click="agregar_a_carrito(<?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);">Agregar</a></div>
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="button yith-wcqv-button">Vista de producto</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name product_title">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>"
                                       tabindex="0"><?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></a>
                                </h3>
                                <span class="price">
                                    <?php
                                        if ($PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
                                            echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span></del> '; 
                                        }
                                     ?>
                                    <span class="kreen-Price-amount amount"><span
                                        class="kreen-Price-currencySymbol">$</span><?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span></span>
                                <div class="rating-wapper nostar">
                                    <?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
                                    <br>
                                    <span id="span-bolsa-<?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="span-agregado-a-bolsa" style="display: none;">Agregado a bolsa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="section-014">
        <div class="container">
            <div class="kreen-heading style-01">
                <div class="heading-inner">
                     <h3 class="title text-center"> 
                        <?php echo $SECCIONES["PRINCIPAL"]["ventajas-titulo"][0]; ?> 
                    </h3>
                </div>
            </div>
           
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="kreen-iconbox style-02">
                        <div class="iconbox-inner">
                            <div class="icon">
                                <img style="width: 80px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["ventaja-imagen"][0]; ?>">
                            </div>
                            <div class="content">
                                <h4 class="title"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-titulo"][0]; ?></h4>
                                <div class="desc"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-texto"][0]; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kreen-iconbox style-02">
                        <div class="iconbox-inner">
                            <div class="icon">
                                <img style="width: 80px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["ventaja-imagen"][1]; ?>">
                            </div>
                            <div class="content">
                                <h4 class="title"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-titulo"][1]; ?></h4>
                                <div class="desc"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-texto"][1]; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kreen-iconbox style-02">
                        <div class="iconbox-inner">
                            <div class="icon">
                                <img style="width: 80px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["ventaja-imagen"][2]; ?>">
                            </div>
                            <div class="content">
                                <h4 class="title"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-titulo"][2]; ?></h4>
                                <div class="desc"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-texto"][2]; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="kreen-iconbox style-02">
                        <div class="iconbox-inner">
                            <div class="icon">
                                <img style="width: 80px;" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["ventaja-imagen"][3]; ?>">
                            </div>
                            <div class="content">
                                <h4 class="title"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-titulo"][3]; ?></h4>
                                <div class="desc"><?php echo $SECCIONES["PRINCIPAL"]["ventaja-titulo"][3]; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>