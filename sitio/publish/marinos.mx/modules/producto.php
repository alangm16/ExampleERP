<?php
    if (!isset($_GET["p"]) || $_GET["p"] == "") {
        echo '<script type="text/javascript">window.history.back();</script>';
    }

    $data = array(
        "p" => $_GET['p'],
    );

    $PRODUCTO = get_ecommerce_producto($token, $data['p']);
    $PRODUCTO_DATOS_G = $PRODUCTO["DATOS_GENERALES_PRODUCTO"];
	$PRODUCTO_FOTOS = $PRODUCTO["FOTOS_PRODUCTO"];
	
	$etiquetas = strtolower($PRODUCTO_DATOS_G["ETIQUETAS"]);
	$esProductoLiquido = (
		stripos($etiquetas, 'liquido') !== false ||
		stripos($etiquetas, 'líquido') !== false ||
		stripos($etiquetas, 'liquidos') !== false ||
		stripos($etiquetas, 'líquidos') !== false
	);
    
?> 

<div class="page-wrapper">
	<!-- Start of Main -->
	<main class="main mb-10 pb-1">
		<!-- Start of Breadcrumb -->
		<nav class="breadcrumb-nav container">
			<ul class="breadcrumb bb-no">
				<li><a onclick="history.back()">Inicio</a></li>
				<li>Productos</li>
			</ul>
			
		</nav>
		<!-- End of Breadcrumb -->
		<!-- Start of Page Content -->
		<div class="page-content">
			<div class="container" id="vue-container">
				<div class="row gutter-lg">
					<div class="main-content">
						<div class="product product-single row">
							<div class="col-md-6 mb-6">
								<div class="product-gallery product-gallery-sticky">
									<div class="swiper-container product-single-swiper swiper-theme nav-inner" data-swiper-options="{
										'navigation': {
										'nextEl': '.swiper-button-next',
										'prevEl': '.swiper-button-prev'
										}
										}">
										<div class="swiper-wrapper row cols-1 gutter-no">
											<div class="swiper-slide">
												<figure class="product-image">
													<img src="<?php echo $global_public_repo . '/' . $PRODUCTO_DATOS_G ["IMAGEN"]; ?>"
														data-zoom-image="<?php echo $global_public_repo . '/' . $PRODUCTO_DATOS_G ["IMAGEN"]; ?>"
														alt="Electronics Black Wrist Watch" max-width="800" max-height="900" style="max-height:60vh !important; object-fit:contain !important" >
												</figure>
											</div>

											
												<?php
													foreach ($PRODUCTO_FOTOS as $key => $value) {
														echo '<div class="swiper-slide"><figure class="product-image">
																<img src="' . $global_public_repo . '/foto_producto/' . $value["IMAGEN"] . '" alt="" width="488" height="549" loading="lazy">
														</figure></div>';
													}
												?>
										</div>
										<button class="swiper-button-next"></button>
										<button class="swiper-button-prev"></button>
										
									</div>
									<div class="product-thumbs-wrap swiper-container" data-swiper-options="{
										'navigation': {
										'nextEl': '.swiper-button-next',
										'prevEl': '.swiper-button-prev'
										}
										}">
										<div class="product-thumbs swiper-wrapper row cols-4 gutter-sm">
											<div class="product-thumb swiper-slide" style="max-height: 15vh !important">
												<img src="<?php echo $global_public_repo . '/' . $PRODUCTO_DATOS_G ["IMAGEN"]; ?>"
													alt="Product Thumb" width="800" height="900">
											</div>
											<?php
												foreach ($PRODUCTO_FOTOS as $key => $value) {
													echo '<div class="product-thumb swiper-slide">
															<img src="' . $global_public_repo . '/foto_producto/' . $value["IMAGEN"] . '" alt="" width="800" height="900" loading="lazy">
													</div>';
													}
												?>
											<!-- <div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/1-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div>
											<div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/2-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div>
											<div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/3-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div>
											<div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/4-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div>
											<div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/5-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div>
											<div class="product-thumb swiper-slide">
												<img src="../assets/images/products/default/6-800x900.jpg"
													alt="Product Thumb" width="800" height="900">
											</div> -->
										</div>
										<button class="swiper-button-next"></button>
										<button class="swiper-button-prev"></button>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-4 mb-md-6">
								<div class="product-details" data-sticky-options="{'minWidth': 767}">
									<h1 class="product-title"><?php echo $PRODUCTO_DATOS_G["NOMBRE"]; ?></h1>
									<div class="product-bm-wrapper">
										
										<div class="product-meta">
											<div class="product-categories">
												Categoría:
												<span class="product-category"><a href="#"><?php echo $PRODUCTO_DATOS_G["CATEGORIA"]; ?></a></span>
											</div>
											<div class="product-sku">
												SKU: <span><?php echo $PRODUCTO_DATOS_G["SKU"]; ?></span>
											</div>
										</div>
									</div>
									<hr class="product-divider">
									<div class="product-price"><ins class="new-price">$ <?php echo $PRODUCTO_DATOS_G["PRECIO"]; ?></ins></div>
									
									<div class="product-short-desc">
										<ul class=" list-style-none">
										<?php
                                            $texto = $PRODUCTO_DATOS_G["DESCRIPCION"];
                                            $texto = substr($texto, strpos($texto, "<ul>"), strpos($texto, "</ul>"));
                                            $search  = array('<ul>', '</ul>');
                                            $replace = "";
                                            $texto = str_replace($search, $replace, $texto);
                                            $lista = explode("</li><li>", $texto);
                                            foreach ($lista as $item) {
                                                $search  = array('<li>', '</li>');
                                                $replace = "";
                                                $item = str_replace($search, $replace, $item);
                                                echo '<li>
													<span class="about-icon"><i class="fas fa-check"></i></span>
                                                    <span class="about-text">' . $item . '</span>
                                                </li>';
                                            }
                                        ?>
										</ul>
									</div>
									<hr class="product-divider">
									<!-- <div class="product-form product-variation-form product-size-swatch">
										<label class="mb-1">Size:</label>
										<div class="flex-wrap d-flex align-items-center product-variations">
											<a href="#" class="size">Small</a>
											<a href="#" class="size">Medium</a>
											<a href="#" class="size">Large</a>
											<a href="#" class="size">Extra Large</a>
										</div>
										<a href="#" class="product-variation-clean">Clean All</a>
									</div> -->
									
									<div class="fix-bottom product-sticky-content sticky-content">
										<div class="product-form container">
											<div class="product-qty-form">
												<div class="input-group">
													<input class="form-control" v-model="cantidad" type="number" min="1"
														max="10000000">
													<button class="quantity-plus w-icon-plus" @click="incrementarCantidad()" ></button>
													<button class="quantity-minus w-icon-minus" @click="decrementarCantidad()"></button>
												</div>
											</div>
											<a href="#" :ref="'btn_cart_'+<?php echo $PRODUCTO_DATOS_G["ID"]; ?>" @click.prevent="addToCarrito(<?php echo $PRODUCTO_DATOS_G["ID"]; ?>)" title="Add to cart">
												<button class="btn btn-primary btn-producto">
												<svg xmlns="http://www.w3.org/2000/svg" style="width:auto; height:1em;" viewBox="0 0 32.402 32"><path d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z"/></svg>
												<span>Añadir al carrito</span>
												</button>
											</a>
											<div class="product-warning-container" style="margin-top: 10px;" v-if="<?php echo $esProductoLiquido ? 'true' : 'false'; ?>">
												<p class="product-warning-message">Este producto solo puede retirarse en tienda física.</p>
											</div>
										</div>
									</div>
									
								</div>
							</div>
						</div>
						<div class="tab tab-nav-boxed tab-nav-underline product-tabs">
							<ul class="nav nav-tabs" role="tablist">
								<li class="nav-item">
									<a href="#product-tab-description" class="nav-link active">Descripción</a>
								</li>
								
							</ul>
							<div class="tab-content">
								<div class="tab-pane active" id="product-tab-description">
									<div class="row mb-4">
										<div class="col-md-6 mb-5">
											<h4 class="title tab-pane-title font-weight-bold mb-2">Detalles</h4>
											<p class="mb-4">
												<?php
													$texto = $PRODUCTO_DATOS_G["DESCRIPCION"];
													$texto = substr($texto, strpos($texto, "<p>"), strpos($texto, "</p>"));
													$search  = array('<p>', '</p>');
													$replace = "";
													echo str_replace($search, $replace, $texto);
												?>
											</p>
											<!-- <ul class="list-type-check">
												<li>Nunc nec porttitor turpis. In eu risus enim. In vitae mollis
													elit.
												</li>
												<li>Vivamus finibus vel mauris ut vehicula.</li>
												<li>Nullam a magna porttitor, dictum risus nec, faucibus sapien.
												</li>
											</ul> -->
										</div>
										
									</div>
									
								</div>
							
							</div>
						</div>
						
					</div>
					<!-- End of Main Content -->
					<aside class="sidebar product-sidebar sidebar-fixed right-sidebar sticky-sidebar-wrapper">
						<div class="sidebar-overlay"></div>
						<a class="sidebar-close" href="#"><i class="close-icon"></i></a>
						<a href="#" class="sidebar-toggle d-flex d-lg-none"><i class="fas fa-chevron-left"></i></a>
						<div class="sidebar-content scrollable">
							<div class="sticky-sidebar">
								<div class="widget widget-icon-box mb-6">
									<div class="icon-box icon-box-side">
										<span class="icon-box-icon text-dark">
										<i class="w-icon-truck"></i>
										</span>
										<div class="icon-box-content">
											<h4 class="icon-box-title"><?php echo $SECCIONES["INICIO"]["titulo-inf-1"][0]; ?></h4>
											<p><?php echo $SECCIONES["INICIO"]["desc-inf-1"][0]; ?></p>
										</div>
									</div>
									<div class="icon-box icon-box-side">
										<span class="icon-box-icon text-dark">
										<i class="w-icon-bag"></i>
										</span>
										<div class="icon-box-content">
											<h4 class="icon-box-title"><?php echo $SECCIONES["INICIO"]["titulo-inf-2"][0]; ?></h4>
											<p><?php echo $SECCIONES["INICIO"]["desc-inf-2"][0]; ?></p>
										</div>
									</div>
									<div class="icon-box icon-box-side">
										<span class="icon-box-icon text-dark">
										<i class="w-icon-money"></i>
										</span>
										<div class="icon-box-content">
											<h4 class="icon-box-title"><?php echo $SECCIONES["INICIO"]["titulo-inf-3"][0]; ?></h4>
											<p><?php echo $SECCIONES["INICIO"]["desc-inf-3"][0]; ?></p>
										</div>
									</div>
									<div class="icon-box icon-box-side">
										<span class="icon-box-icon text-dark">
										<i class="w-icon-chat" style="font-size: 2.2em"></i>
										</span>
										<div class="icon-box-content">
											<h4 class="icon-box-title"><?php echo $SECCIONES["INICIO"]["titulo-inf-4"][0]; ?></h4>
											<p><?php echo $SECCIONES["INICIO"]["desc-inf-4"][0]; ?></p>
										</div>
									</div>
								</div>
								<!-- End of Widget Icon Box -->
								<!-- <div class="widget widget-banner mb-9">
									<div class="banner banner-fixed br-sm">
										<figure>
											<img src="../assets/images/shop/banner3.jpg" alt="Banner" width="266"
												height="220" style="background-color: #1D2D44;" />
										</figure>
										<div class="banner-content">
											<div class="banner-price-info font-weight-bolder text-white lh-1 ls-25">
												40<sup class="font-weight-bold">%</sup><sub
													class="font-weight-bold text-uppercase ls-25">Off</sub>
											</div>
											<h4
												class="banner-subtitle text-white font-weight-bolder text-uppercase mb-0">
												Ultimate Sale
											</h4>
										</div>
									</div>
								</div> -->
								<!-- End of Widget Banner -->

							</div>
						</div>
					</aside>
					<!-- End of Sidebar -->
				</div>
			</div>
		</div>
		<!-- End of Page Content -->
	</main>
	<!-- End of Main -->
</div>