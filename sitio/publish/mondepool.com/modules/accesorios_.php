<?php
	$producto = get_ecommerce_producto($token, $_REQUEST['view']);
	$producto = $producto['DATOS_GENERALES_PRODUCTO'];
?>
		<!-- shop-details -->
        <section class="shop-details">
            <div class="auto-container">
                <div class="product-details-content">
                    <div class="shape" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-39.png);"></div>
                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                            <div class="image-box">
                                <figure class="image"><img src="<?php echo $global_public_repo . '/' . $producto['IMAGEN']; ?>" alt="<?php echo $producto['ALT_IMAGEN']; ?>"></figure>
                                <div class="preview-link"><a href="<?php echo $global_public_repo . '/' . $producto['IMAGEN']; ?>" class="lightbox-image" data-fancybox="gallery"><i class="far fa-search-plus"></i></a></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                            <div class="product-details">
                                <h3><?php echo $producto['NOMBRE']; ?></h3>
                                <h5>$<?php echo $producto['PRECIO']; ?></h5>
                                <div class="text">
                                    <p><?php echo $producto['DESCRIPCION']; ?></p>
                                </div>
                                <div class="add-to-cart-box">
                                    <ul class="clearfix">
										<li>
											<a target="_blank" class="theme-btn btn-one mb-3" href="https://api.whatsapp.com/send/?phone=5215571600348&text=%C2%A1Hola%21+Vi+tu+sitio+ADN%2C+%C2%BFme+podr%C3%ADas+brindar+m%C3%A1s+informaci%C3%B3n%3F&app_absent=0">
												<span class="fab fa-whatsapp"></span> Contáctanos via whatsapp
											</a>
										</li>
                                    </ul>
                                </div>
								<br>
                                <div class="other-option">
                                    <ul class="list">
                                        <li>SKU:</li>
                                        <li><?php echo $producto['SKU']; ?></li>
                                    </ul>
                                    <ul class="category list">
                                        <li>Categoría:</li>
                                        <li><?php echo $producto['CATEGORIA']; ?></li>
                                    </ul>
                                    <ul class="tags list">
                                        <li>Etiquetas:</li>
                                        <li><?php echo $producto['ETIQUETAS']; ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="product-discription">
                    <div class="shape" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-39.png);"></div>
                    <div class="tabs-box">
                        <div class="tab-btn-box">
                            <ul class="tab-btns tab-buttons clearfix">
                                <li class="tab-btn active-btn" data-tab="#tab-1">Descripción</li>
                            </ul>
                        </div>
                        <div class="tabs-content">
                            <div class="tab active-tab" id="tab-1">
                                <div class="content-box">
                                    <p><?php echo $producto['DESCRIPCION']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- shop-details end -->