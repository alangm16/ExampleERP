<style>
	.addtocartbutton{
		width: 30% !important;
	}
</style>

<?php
	$data = [
		'b' => $_REQUEST["b"],
		'c' => $_REQUEST["c"],
		'p1' => $_REQUEST["p1"],
		'p2' => $_REQUEST["p2"],
	];

	$opts = [
		"http" => [
		"method" => "GET",
		"header" =>
		"token: ".$token." \r\n"
		]
	];
    //Obtener categoría
	$context = stream_context_create($opts);
	$reponse = file_get_contents($global_apiserver.'/public/ecommerce/categorias/', false, $context);
	$categorias = json_decode($reponse, true)["data"];

	//Obtener productos
	/* $response = file_get_contents($global_apiserver.'/public/ecommerce/buscar/?'.http_build_query($data), false, $context);
	$productos = json_decode($response, true)["data"]; */

	//Obtener productos por categorías
	$response_r = file_get_contents($global_apiserver.'/public/ecommerce/buscar/marinos/?'.http_build_query($data), false, $context);
	//var_dump(json_decode($response_r, true)["last"]);
	$productos = json_decode($response_r, true)["data"];
	/* var_dump($productos); */
	/* $PRODUCTOS = file_get_contents($global_apiserver . '/public/ecommerce/buscar/', false, $context_post);
	$PRODUCTOS = json_decode($PRODUCTOS, true)["data"]; */
		
	?>
	<script>
		let products = JSON.parse('<?php echo addslashes(json_encode($productos, JSON_HEX_APOS)); ?>');
		console.log(products);
	</script>

<div class="page-wrapper" id="vue-content">
	<!-- Start of Main -->
	<main class="main">
		<!-- Start of Breadcrumb -->
		<nav class="breadcrumb-nav">
			<div class="container">
				<ul class="breadcrumb bb-no">
					<li><a onclick="history.back()">Inicio</a></li>
					<li>Tienda</li>
				</ul>
			</div>
		</nav>
		<!-- End of Breadcrumb -->
		<!-- Start of Page Content -->
		<div class="page-content">
			<div class="container">
				<!-- Start of Shop Banner -->
<!-- 				<div class="shop-default-banner banner d-flex align-items-center mb-5 br-xs" style="background-image: url(assets/images/shop/banner1.jpg); background-color: #FFC74E;">
					<div class="banner-content">
						<h4 class="banner-subtitle font-weight-bold">Colección de accesorios</h4>
						<h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">Smart Wrist
							Watches
						</h3>
						<a href="shop-banner-sidebar.html" class="btn btn-dark btn-rounded btn-icon-right">Descubre ahora
							<i class="w-icon-long-arrow-right"></i></a>
					</div>
				</div> -->
				<!-- End of Shop Banner -->
				
				<!-- End of Shop Brands-->
				<!-- Start of Shop Category -->
				<div class="swiper-container swiper-theme shadow-swiper category-wrapper appear-animate" style="margin: auto;" data-swiper-options="{
					'spaceBetween': 20,
					'slidesPerView': 2,
					'breakpoints': {
					'576': {
					'slidesPerView': 3
					},
					'768': {
					'slidesPerView': 3
					},
					'992': {
					'slidesPerView': 4
					},
					'1200': {
					'slidesPerView': 4
					}
					}
					}">
					<div class="swiper-wrapper row cols-xl-6 cols-lg-5 cols-md-4 cols-sm-3 cols-2">
						<div class="swiper-slide category category-ellipse">
							<figure class="category-media">
								<a href="<?=$ref_rel?>tienda?c=1">
									<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-1"][0]; ?> alt="Categroy" style="background-color: #5C92C0;" />
								</a>
							</figure>
							<div class="category-content">
								<h4 class="category-name">
									<a href="<?=$ref_rel?>tienda?c=1"><?php echo $SECCIONES["INICIO"]["titulo-cat-1"][0]; ?></a>
								</h4>
							</div>
						</div>
						<div class="swiper-slide category category-ellipse">
							<figure class="category-media">
								<a href="<?=$ref_rel?>tienda?c=2">
									<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-2"][0]; ?> alt="Categroy" style="background-color: #B8BDC1;" />
								</a>
							</figure>
							<div class="category-content">
								<h4 class="category-name">
									<a href="<?=$ref_rel?>tienda?c=2"><?php echo $SECCIONES["INICIO"]["titulo-cat-2"][0]; ?></a>
								</h4>
							</div>
						</div>
						<div class="swiper-slide category category-ellipse">
							<figure class="category-media">
								<a href="<?=$ref_rel?>tienda?c=3">
									<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-3"][0]; ?> alt="Categroy" style="background-color: #99C4CA;" />
								</a>
							</figure>
							<div class="category-content">
								<h4 class="category-name">
									<a href="<?=$ref_rel?>tienda?c=3"><?php echo $SECCIONES["INICIO"]["titulo-cat-3"][0]; ?></a>
								</h4>
							</div>
						</div>
						<div class="swiper-slide category category-ellipse">
							<figure class="category-media">
								<a href="<?=$ref_rel?>tienda?c=4">
									<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-4"][0]; ?> alt="Categroy" style="background-color: #4E5B63;" />
								</a>
							</figure>
							<div class="category-content">
								<h4 class="category-name">
									<a href="<?=$ref_rel?>tienda?c=4"><?php echo $SECCIONES["INICIO"]["titulo-cat-4"][0]; ?></a>
								</h4>
							</div>
						</div>
						<!-- <div class="swiper-slide category category-ellipse">
							<figure class="category-media">
								<a href="<?=$ref_rel?>tienda?c=5">
									<img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["img-cat-5"][0]; ?> alt="Categroy" style="background-color: #D3E5EF;" />
								</a>
							</figure>
							<div class="category-content">
								<h4 class="category-name">
									<a href="<?=$ref_rel?>tienda?c=5"><?php echo $SECCIONES["INICIO"]["titulo-cat-5"][0]; ?></a>
								</h4>
							</div>
						</div> -->
					</div>
					<div class="swiper-pagination"></div>
				</div>
				<!-- End Of Shadow Swiper -->
				
				<!-- End of Shop Category -->
				<!-- Start of Shop Content -->
				<div class="shop-content row gutter-lg mb-10" id="vue-container">
					<!-- Start of Sidebar, Shop Sidebar -->
					<aside class="sidebar shop-sidebar sticky-sidebar-wrapper sidebar-fixed">
						<!-- Start of Sidebar Overlay -->
						<div class="sidebar-overlay"></div>
						<a class="sidebar-close" href="#"><i class="close-icon"></i></a>
						<!-- Start of Sidebar Content -->
						<div class="sidebar-content scrollable">
							<!-- Start of Sticky Sidebar -->
							<div class="sticky-sidebar">
								<div class="filter-actions">
									<label>Filtro :</label>
									<a type="button" href="<?php echo $ref_rel;?>tienda"  class="btn btn-dark btn-link" style ="background: #fff !important;">Limpiar</a>
								</div>
								<!-- Start of Collapsible widget -->
								<div class="widget widget-collapsible">
									<h3 class="widget-title"><label>Todas las categorías</label></h3>
									<ul class="widget-body filter-items search-ul">
										<?php
										foreach($categorias as $key => $categoria):
											$cadena = $categoria['CATEGORIA'];
											$subcadena = substr($cadena, 0, 30);
											$link = $ref_rel.'./tienda?c='.urlencode($cadena);		
											echo'<li><a href="'.$link.'">'.$cadena.'</a></li>';
										endforeach;
										?>
									</ul>
								</div>
								<!-- End of Collapsible Widget -->
								<!-- Start of Collapsible Widget -->
								<div class="widget widget-collapsible">
									<h3 class="widget-title"><label>Precio</label></h3>
									<div class="widget-body">
										<form class="price-range">
											<input type="number" id="min_price"  name="min_price" class="min_price text-center" placeholder="$min" v-model="min_price">
											<span class="delimiter">-</span>
											<input type="number" id="max_price" name="max_price" class="max_price text-center" placeholder="$max" v-model="max_price">
											<button type="button" @click="filter"  class="btn btn-primary btn-rounded">Ir</button>
										</form>
									</div>
								</div>
								<!-- End of Collapsible Widget -->
							</div>
							<!-- End of Sidebar Content -->
						</div>
						<!-- End of Sidebar Content -->
					</aside>
					<!-- End of Shop Sidebar -->
					<!-- Start of Shop Main Content -->
					<div class="main-content">
						<nav class="toolbox sticky-toolbox sticky-content fix-top">
							<div class="toolbox-left">
								<!-- <a href="#" class="btn btn-primary btn-outline btn-rounded left-sidebar-toggle 
									btn-icon-left d-block d-lg-none"><i class="w-icon-category"></i><span>Filtros</span></a>
								<div class="toolbox-item toolbox-sort select-box text-dark">
									<label>Ordenar por:</label>
									<select name="orderby" class="form-control">
										<option value="default" selected="selected">Default</option>
										<option value="popularity">Ordenar porpopularidad</option>
										<option value="rating">Ordenar calificación promedio</option>
										<option value="date">Ordenar por último</option>
										<option value="price-low">Ordenar por precio: menor a mayor</option>
										<option value="price-high">Ordenar por precio: mayor a menor</option>
									</select>
								</div> -->
							</div>
							<div class="toolbox-right">
								<!-- <div class="toolbox-item toolbox-show select-box">
									<select name="count" class="form-control">
										<option value="9">Mostrar 9</option>
										<option value="12" selected="selected">Mostrar 12</option>
										<option value="24">Mostrar 24</option>
										<option value="36">Mostrar 36</option>
									</select>
								</div> -->
								<!-- <div class="toolbox-item toolbox-layout">
									<a href="shop-banner-sidebar.html" class="icon-mode-grid btn-layout active">
									<i class="w-icon-grid"></i>
									</a>
									<a href="shop-list.html" class="icon-mode-list btn-layout">
									<i class="w-icon-list"></i>
									</a>
								</div> -->
							</div>
						</nav>
						<div class="product-wrapper row cols-md-3 cols-sm-2 cols-2" v-cloak>

							<div class="product-wrap" v-for="(product, index) in products_filtered" :key="product.ID">
								<div class="product text-center">
									<figure class="product-media">
										<a :href="'producto/' + product.PERMALINK"> 
											<img :src="global_public_repo + '/' + product.IMAGEN" alt="Product" style= "width: 300px; height: 338px;">
										</a>
										<div class="product-action-horizontal addtocartbutton">
											<a href="#" :ref="'btn_cart_'+product.ID" @click.prevent="addToCarrito(product.ID)" class="" title="Añadir al carrito">
											<svg xmlns="http://www.w3.org/2000/svg" style="{width:auto; height:2em; padding-left:3px;}{:hover {background: yellow}" viewBox="0 0 32.402 32"><path d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z"/></svg>
											</a>
<!-- 											<a href="#" class="btn-product-icon btn-wishlist w-icon-heart" title="Wishlist"></a>
											<a href="#" class="btn-product-icon btn-compare w-icon-compare" title="Compare"></a>-->
											<a :href="'producto/' + product.PERMALINK" class="btn-product-icon btn-quickview w-icon-search" title="Ver producto"></a> 
										</div>
									</figure>
									<div class="product-details">
								   		<!--<div class="product-cat">
												<a href="shop-banner-sidebar.html">'.$cadena.'</a>
										</div> -->
										<h3 class="product-name">
											<a :href="'producto/' + product.PERMALINK">{{ product.NOMBRE }}</a>
										</h3>
										<!-- <div class="ratings-container">
											<div class="ratings-full">
												<span class="ratings" style="width: 100%;"></span>
												<span class="tooltiptext tooltip-top"></span>
											</div>
											<a :href="'producto/' + product.PERMALINK" class="rating-reviews">(3 reviews)</a>
										</div> -->
										<div class="product-pa-wrapper">
											<div class="product-price">
											{{ product.PRECIO }}
											</div>
										</div>
									</div>
									<a href="#" title="Add to cart">
										<button class="btn btn-primary btn-producto" :ref="'btn_cart_'+product.ID" @click.prevent="addToCarrito(product.ID)">
										<svg xmlns="http://www.w3.org/2000/svg" style="width:auto; height:1em;" viewBox="0 0 32.402 32"><path d="M6 30a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zm18 0a2 2 1080 1 0 4 0 2 2 1080 1 0-4 0zM-.058 5a1 1 0 0 0 1 1H3.02l1.242 5.312L6 20c0 .072.034.134.042.204l-1.018 4.58A.997.997 0 0 0 6 26h22.688a1 1 0 0 0 0-2H7.248l.458-2.06c.1.016.19.06.294.06h18.23c1.104 0 1.77-.218 2.302-1.5l3.248-9.964C32.344 8.75 31.106 8 30 8H6c-.156 0-.292.054-.438.088l-.776-3.316A1 1 0 0 0 3.812 4H.942a1 1 0 0 0-1 1zm6.098 5h23.81l-3.192 9.798c-.038.086-.07.148-.094.19-.066.006-.17.012-.334.012H8v-.198l-.038-.194L6.04 10z"/></svg>
										<span>Añadir al carrito</span>
										</button>
									</a>
								</div>
								
							</div>
						</div>
					<!-- End of Shop Main Content -->
					</div>
				<!-- End of Shop Content -->
				</div>
			</div>
		<!-- End of Page Content -->
	</main>
	<!-- End of Main -->
</div>
<!-- Plugin JS File -->
<script src="./assets/vendor/jquery/jquery.min.js"></script>
<script src="./assets/vendor/sticky/sticky.js"></script>
<script src="./assets/vendor/jquery.plugin/jquery.plugin.min.js"></script>
<script src="./assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="./assets/vendor/nouislider/nouislider.min.js"></script>
<script src="./assets/vendor/jquery.countdown/jquery.countdown.min.js"></script>
<script src="./assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="./assets/vendor/zoom/jquery.zoom.js"></script>
<script src="./assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>

<!-- Main JS -->
<script src="./assets/js/main.min.js"></script>