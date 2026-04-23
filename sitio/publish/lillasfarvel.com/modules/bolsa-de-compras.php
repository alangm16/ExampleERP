<script type="text/javascript">
  fbq('track', 'Carrito LillasFarvel');
</script>

<div class="banner-wrapper no_background" style="margin-top: 140px;">
    <div class="banner-wrapper-inner">
        <nav class="kreen-breadcrumb"><a href="<?php echo $ref_rel; ?>">Inicio</a><i class="fa fa-angle-right"></i><a>Bolsa de compras</a>
        </nav>
    </div>
</div>
<main class="site-main main-container no-sidebar" ng-controller="carrito_controller" ng-init="draw_carrito();">
    <div class="container">
        <div class="row">
            <div class="main-content col-md-12">
                <div class="page-main-content">
                    <div class="kreen">
                        <div class="kreen-notices-wrapper"></div>
                        <form class="kreen-cart-form">
                            <table class="shop_table shop_table_responsive cart kreen-cart-form__contents"
                                   cellspacing="0">
                                <thead>
                                <tr>
                                    <th class="product-remove">&nbsp;</th>
                                    <th class="product-thumbnail">&nbsp;</th>
                                    <th class="product-name">Producto</th>
                                    <th class="product-price">Precio</th>
                                    <th class="product-quantity">Cantidad</th>
                                    <th class="product-subtotal">Total</th>
                                </tr>
                                </thead>
                                <tbody id="tbody-carrito">
                                
                                </tbody>
                            </table>
                        </form>
                        <div class="cart-collaterals">
                            <div class="cart_totals ">
                                <h2>Total de compra</h2>
                                <table class="shop_table shop_table_responsive" cellspacing="0">
                                    <tbody>
                                    <tr class="cart-subtotal">
                                        <th>Subtotal</th>
                                        <td data-title="Subtotal"><span class="kreen-Price-amount amount">{{subtotal | currency}}</span></td>
                                    </tr>
                                     <tr class="cart-subtotal">
                                        <th>Descuento</th>
                                        <td data-title="Subtotal"><span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span>0.00</span></td>
                                    </tr>
                                    <tr class="order-total">
                                        <th>Total</th>
                                        <td data-title="Total"><strong><span
                                                class="kreen-Price-amount amount">{{subtotal | currency}}</span></strong>
                                        </td>
                                    </tr>
                                    </tbody>

                                </table>
                                
                            
                                <div class="kreen-proceed-to-checkout "  >
                                    <div class="kreen-proceed-to-Tienda">
                                    
                                    <a href="./checkout"
                                       class="checkout-button button alt kreen-forward">
                                        Terminar órden de compra</a>
                                       
                                       <a href="./tienda"
                                       class="tienda-button button alt kreen-forward">
                                        Seguir comprando</a>
                                        </div>
                                </div>
                                 </div>

                        </div>
                        <!-- Productos principales -->
                        <div class="section-011" style="margin-top: 80px;">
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
                                         data-responsive="[{&quot;breakpoint&quot;:480,&quot;settings&quot;:{&quot;slidesToShow&quot;:2,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:768,&quot;settings&quot;:{&quot;slidesToShow&quot;:2,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:992,&quot;settings&quot;:{&quot;slidesToShow&quot;:3,&quot;slidesMargin&quot;:&quot;20&quot;}},{&quot;breakpoint&quot;:1200,&quot;settings&quot;:{&quot;slidesToShow&quot;:3,&quot;slidesMargin&quot;:&quot;20&quot;}},{&quot;breakpoint&quot;:1500,&quot;settings&quot;:{&quot;slidesToShow&quot;:4,&quot;slidesMargin&quot;:&quot;30&quot;}}]">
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
                                                    <span class="price"><span class="kreen-Price-amount amount"><span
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
                                                    <span class="price"><span class="kreen-Price-amount amount"><span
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
                                                    <span class="price"><span class="kreen-Price-amount amount"><span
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
                                                    <span class="price"><span class="kreen-Price-amount amount"><span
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>