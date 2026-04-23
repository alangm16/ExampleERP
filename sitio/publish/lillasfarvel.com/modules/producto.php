
<div class="banner-wrapper no_background" style="margin-top: 140px;">
    <div class="banner-wrapper-inner">
        <nav class="kreen-breadcrumb"><a href="<?php echo $ref_rel; ?>">Inicio</a><i class="fa fa-angle-right"></i><a href="#">Tienda</a>
            <i class="fa fa-angle-right"></i>Vista de producto
        </nav>
    </div>
</div>
<?php //var_dump($ECOMMERCE_PRODUCTO ); ?>
<div class="single-thumb-vertical main-container main-container shop-page no-sidebar" ng-controller="carrito_controller">
    <div class="container">
        <div class="row">
            <!-- Datos de productos -->
            <div class="main-content col-md-12">
                <div class="kreen-notices-wrapper"></div>
                <div id="product-27"
                     class="post-27 product type-product status-publish has-post-thumbnail product_cat-table product_cat-new-arrivals product_cat-lamp product_tag-table product_tag-sock first instock shipping-taxable purchasable product-type-variable has-default-attributes">
                    <div class="main-contain-summary">
                        <div class="contain-left has-gallery">
                            <div class="single-left">
                                <div class="kreen-product-gallery kreen-product-gallery--with-images kreen-product-gallery--columns-4 images">
                                    <div class="flex-viewport">
                                        <figure class="kreen-product-gallery__wrapper">
                                            <div class="kreen-product-gallery__image">
                                                <img alt="img"
                                                   class="img-producto"  src="<?php echo $global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] ?>">
                                            </div>
                                            <?php
                                            for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) {
                                                echo '<div class="kreen-product-gallery__image">';
                                                echo '    <img src="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] .'"';
                                                echo '    class="img-producto"     alt="img">';
                                                echo '</div> ';
                                            }
                                            ?>
                                        </figure>
                                    </div>
                                    <ol class="flex-control-nav flex-control-thumbs">
                                        <li><img
                                                src="<?php echo $global_public_repo .'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] ?>"  alt="img">
                                        </li>
                                        <?php
                                            for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) {
                                                echo '<li>';
                                                echo '    <img src="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"] .'" alt="img">';
                                                echo '</li>';
                                            }
                                        ?>
                                    </ol>
                                </div>
                            </div>
                            <div class="summary entry-summary">
                                <div class="flash">
                                    <span class="onnew"><span class="text">New</span></span></div>
                                <h1 class="product_title entry-title"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h1>
                                <p class="price">
                                    <?php
                                        if ($ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
                                            echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span></del> '; 
                                        }
                                     ?>
                                    <span class="kreen-Price-amount amount">
                                        <span class="kreen-Price-currencySymbol">$</span><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?>
                                    </span>
                                </p>
                                <?php
                                    $disable = "disable";
                                    if ($ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"] == 0) {
                                        echo '
                                            <p class="stock in-stock">
                                                Producto agotado
                                            </p>
                                        ';
                                        $disable = "disabled";
                                    }
                                ?>
                                <div class="kreen-product-details__short-description">
                                    <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?>
                                </div>
                                <form class="variations_form cart">
                                    <div class="single_variation_wrap" ng-init="validar_producto_en_carrito(<?= $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>)">
                                        <div class="kreen-variation single_variation"></div>
                                        <div class="kreen-variation-add-to-cart variations_button">
                                            <!-- <div class="quantity">
                                                <span class="qty-label">Cantidad:</span>
                                                <div class="control">
                                                    <a class="btn-number qtyminus quantity-minus" href="#">-</a>
                                                    <input type="text" data-step="1" min="0" max="" name="quantity[25]" value="0" title="Qty" class="input-qty input-text qty text" size="4" pattern="[0-9]*" inputmode="numeric">
                                                    <a class="btn-number qtyplus quantity-plus" href="#">+</a>
                                                </div>
                                            </div> -->
                                         <SCRIPT LANGUAGE="JavaScript">

                                              function todos(){
                                                    mi_alerta();
                                                    cambio_b();
                                                        }      

                                            function mi_alerta () {
                                            alert ("Producto agregado al carrito!");
                                            }

                                           
                                            function cambio_b() {
                                            var uno = document.getElementById('botonOn');
                                            if (uno.innerText == 'Ver carrito') 
                                            uno.innerText = 'on';
                                            else uno.innerText = 'Ver carrito'; 
                                            }

                                            </SCRIPT>
                                            <button ng-if="!producto_en_carrito" <?php echo $disable; ?> id="botonOn" type="button"
                                                    class="single_add_to_cart_button button alt kreen-variation-selection-needed" onClick="todos();"
                                                    ng-click="agregar_a_carrito(<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);">
                                                Agregar producto
                                            </button>
                                            <button ng-if="producto_en_carrito" id="botonOn-ver-bolsa" onClick="location.href='<?php echo $ref_rel; ?>bolsa-de-compras'"
                                                    class="single_ver_bolsa button alt kreen-variation-selection-needed">
                                                Ver canasta
                                            </button>
                                            <p ng-if="producto_en_carrito" class="text-producto-en-carrito">Este producto ya está en el carrito</p>
                                            <input name="add-to-cart" value="27" type="hidden">
                                            <input name="product_id" value="27" type="hidden">
                                            <input name="variation_id" class="variation_id" value="0" type="hidden">
                                        </div>
                                    </div>
                                </form>
                                <div class="product_meta">
                                    <span class="sku_wrapper">SKU: <span class="sku"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["SKU"]; ?></span></span>
                                    <span class="posted_in">Categoría: <a
                                            href="<?php echo $ref_rel . '/tienda?c=' . $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"];?>"
                                            rel="tag"><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></a>
                                    </span>
                                    <?php 
                                        $etiquetas = explode(", ", $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ETIQUETAS"]);
                                    ?>
                                    <span class="tagged_as">Etiquetas: 
                                        <?php
                                            for ($i=0; $i < count($etiquetas) ; $i++) { 
                                                if ($i+1 == count($etiquetas)) {
                                                    echo '<a href="' . $ref_rel . '/tienda?b=' . $etiquetas[$i] . '" rel="tag">'.$etiquetas[$i].'</a> ';
                                                }
                                                else
                                                {
                                                    echo '<a href="' . $ref_rel . '/tienda?b=' . $etiquetas[$i] . '" rel="tag">'.$etiquetas[$i].'</a>, ';   
                                                }
                                            }
                                        ?>
                                    </span>
                                </div>
                                <!-- <div class="kreen-share-socials">
                                    <h5 class="social-heading">Share: </h5>
                                    <a target="_blank" class="facebook" href="#">
                                        <i class="fa fa-facebook-f"></i>
                                    </a>
                                    <a target="_blank" class="twitter"
                                       href="#"><i class="fa fa-twitter"></i>
                                    </a>
                                    <a target="_blank" class="pinterest"
                                       href="#"> <i class="fa fa-pinterest"></i>
                                    </a>
                                    <a target="_blank" class="googleplus"
                                       href="#"><i class="fa fa-google-plus"></i>
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Productos principales -->
            
            <!-- Ventajas -->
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
    </div>
</div>