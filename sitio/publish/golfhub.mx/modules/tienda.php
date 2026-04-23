<?php
$PRODUCTOS = file_get_contents($global_apiserver . '/public/ecommerce/buscar/', false, $context_post);
$PRODUCTOS = json_decode($PRODUCTOS, true)["data"];

echo "<script>
		let products = JSON.parse('" . json_encode($PRODUCTOS) . "');
	</script>";
?>
<style>
  .product{
    background: #152229 !important;
    padding: 0 10px !important;
    padding-top: 10px !important;
    transition: all .3s ease-in-out;
  }
  .product:hover{
    transition: all .3s ease-in-out;
    transform: translateY(-3%);
  }
	.product-categories li a {
		color: #fff !important;
	}
	.widget_area_inner a,
	.widget_area_inner ul li:before {
		color: #c21825 !important;
	}

	.products {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 2rem;
		justify-items: center !important;
	}

	.products::before {
		content: none !important;
	}

	.container-image img {
		width: 100% !important;
		height: 25vh !important;
		object-fit: cover !important;
	}

	[v-cloak] {
		display: none;
	}
  .producto-details{
    width: 100%;
    display: flex;
    justify-content: space-between;
    
  }
  .price_slider_amount{
    width: 90%;
    display: flex;
    flex-direction: column;
    gap: 10px
  }
  .price_slider_amount input{
    margin: 0 !important;
  }
  .truncar{
    height:53px; 
    max-height:53px; 
    min-height:53px; 
    margin-bottom: 0px;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
  }
  .truncar > p{
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
  }
  @media screen and (min-width: 1279px) {
    .truncar{
    height:58px; 
    max-height:58px; 
    min-height:58px; 
    -webkit-line-clamp: 3;
  }
  .truncar > p{
    -webkit-line-clamp: 3;
  }
  }
  @media screen and (max-width: 480px) {
    .truncar{
      height:35px; 
    max-height:35px; 
    min-height:35px; 
    -webkit-line-clamp: 2;
  }
  .truncar > p{
    display: -webkit-box;
    -webkit-line-clamp: 2;
  }
  }
</style>

<body class="scheme_dark page_wrap page archive woocommerce woocommerce-page body_style_wide body_filled article_style_stretch top_panel_show top_panel_above sidebar_show sidebar_left page_side_margins_on">
	<!-- Body Wrap -->
	<div class="body_wrap">
		<!-- Page Wrap -->
		<div class="page_wrap">
			<!-- Header -->
			<?php require "./header.php"; ?>
			<!-- /Header -->
			<!-- Site Overlay -->

			<!-- Breadcrumbs -->
			<div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original" style="background-color: #16232b !important; color:#fff !important;">
				<div class="top_panel_title_inner top_panel_inner_style_8" style="background-color: #16232b !important;">
					<div class="content_wrap">
						<h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Tienda</h1>
						<div class="breadcrumbs">
							<a class="breadcrumbs_item home" href="index.html">Inicio</a>
							<span class="breadcrumbs_delimiter"></span>
							<span class="breadcrumbs_item current">Tienda</span>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumbs -->
			<!-- Page Content Wrap -->
			<div class="page_content_wrap page_paddings_yes" id="vue-container">
				<div class="content_wrap" v-cloak>
					<!-- Content -->
					<div class="content">
						<div class="list_products shop_mode_thumbs">
							<!-- Mode buttons-->
							<div class="mode_buttons">
								<a class="woocommerce_thumbs icon-th" title="Show products as thumbs"></a>
								<a class="woocommerce_list icon-th-list" title="Show products as list"></a>
							</div>
							<!-- /Mode buttons-->
							<p class="woocommerce-result-count">
								Mostrando {{ products_filtered.length }} resultados
							</p>
							<form class="woocommerce-ordering" method="get">
								<select v-model="order_by" @change="filter" name="orderby" class="orderby">
									<option value="" selected>Selecciona una opción</option>
									<option value="asc">Ordenar por precio: bajo - alto</option>
									<option value="desc">Ordenar por precio: alto - bajo</option>
								</select>
							</form>
							<!-- Products list -->
							<ul class="products d-flex justify-content-center align-items-center">
								<!-- Product item -->
								<li class="product" v-for="(product, index) in products_filtered" :key="index">
									<div class="post_item_wrap">
										<div class="post_featured">
											<div class="post_thumb">
												<a class="hover_icon hover_icon_link container-image" :href="'producto/' + product.PERMALINK">
													<img :src="global_public_repo + '/' + product.IMAGEN" alt="product-3" title="product-3">
												</a>
											</div>
										</div>
										<div class="post_content">
											<h3 class="mt-5" style="margin-top: 5px; margin-bottom: 0px; font-weight: bold;">
												<a :href="'producto/' + product.PERMALINK">{{ product.NOMBRE }}</a>
											</h3>
											<h3 class="mt-2 truncar" v-html="product.DESCRIPCION"></h3>
											<span class="price">
												<span class="woocommerce-Price-amount amount producto-details">
													<span class="woocommerce-Price-currencySymbol"> $  {{ product.PRECIO }}</span>
												</span>
											</span>
											<!-- <a href="#" class="button add_to_cart_button">Agregar al carro</a> -->
										</div>
									</div>
								</li>
								<!-- /Product item -->
							</ul>
							<!-- /Products list -->
						</div>
					</div>
					<!-- /Content -->
					<!-- Sidebar -->
					<div class="sidebar widget_area scheme_original">
						<div class="sidebar_inner widget_area_inner" style="background-color: #16232b !important; color:#fff !important;">
							<!-- Widget: Product Categories -->
							<aside class="widget woocommerce widget_product_categories">
							<button v-if="products_filtered.length !== products.length" type="button" @click="clear" class="button" style="background: #16232b !important; margin-bottom: 1rem; width:100%">Limpiar</button>
								<h5 class="widget_title">Filtrar por categorías</h5>
								<ul class="product-categories">
									<li v-for="(category, index) in categories" :key="index">
										<a @click="filterByCategory(category)" style="cursor: pointer;">
											{{ category }}
										</a>
									</li>
								</ul>
							</aside>
							<!-- /Widget: Product Categories -->

							<!-- /Widget: Filter by Color -->
							<!-- Widget: Filter by Price -->
							<aside class="widget woocommerce widget_price_filter">
								<h5 class="widget_title">Filtrar por precio</h5>
								<form method="get" action="#">
									<div class="price_slider_wrapper">
										<div class="price_slider display_none"></div>
										<div class="price_slider_amount">
											<input type="number" id="min_price" name="min_price" v-model="min_price" value="" data-min="19" placeholder="Min" v-model="min_price" >
											<input type="number" id="max_price" name="max_price" v-model="max_price" value="" data-max="550" placeholder="Max" v-model="max_price">
											
											<div class="price_label">
                        <span>
                          Precio: <span class="from">{{min_price}}</span> &mdash;
                          <span class="to">{{max_price}}</span>
                        </span>
                        <button type="button" @click="filter" class="button" style="background: #c21825 !important;">Filtrar</button>
											</div>
											<div class="clear"></div>
										</div>
									</div>
								</form>
							</aside>
							<!-- /Widget: Filter by Price -->
							<!-- Widget: Product Tags -->
							<aside class="widget woocommerce widget_product_tag_cloud">
								<h5 class="widget_title">Filtrar por etiquetas</h5>
								<div class="tagcloud">
									<template v-for="tag in tags">
										<a @click="filterByTag(tag)" style="cursor: pointer;"> {{ tag }}</a>
									</template>
								</div>
							</aside>
							<!-- /Widget:Product Tags -->

							<!-- Widget: Search -->
							<aside class="widget woocommerce widget_product_search">
								<form role="search" method="get" class="search_form" action="#">
									<input type="text" class="search_field" placeholder="Buscar" value="" name="s" title="Search for products:" v-model="search" @keyup="filter">
									<button class="search_button icon-magnifying-glass-browser" type="submit"></button>
									<input type="hidden" name="post_type" value="product">
								</form>
							</aside>
							<!-- /Widget: Search -->
						</div>
					</div>
					<!-- /Sidebar -->
				</div>
			</div>
			<!-- /Page Content Wrap -->
			<!-- Footer -->
			<?php require "./footer.php"; ?>
			<!-- /Footer -->
			<!-- Copyright -->
		</div>
	</div>
	<!-- /Body Wrap -->
	<a href="#" class="scroll_to_top icon-up" title="Scroll to top"></a>
	<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/jquery/jquery.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/_packed.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/main.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/vendor/prettyPhoto/jquery.prettyPhoto.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/vendor/prettyPhoto/jquery.prettyPhoto.init.min.js"></script>
	<script type='text/javascript' src='<?php echo $ref_rel;?>assets/js/vendor/woocommerce/single-product.min.js'></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/vendor/woocommerce/woocommerce.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/vendor/woocommerce/cart-fragments.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/core.utils.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/core.init.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/template.init.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/shortcodes.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/core.messages.min.js"></script>
	<script type="text/javascript" src="<?php echo $ref_rel;?>assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>
	<script type='text/javascript' src='<?php echo $ref_rel;?>assets/js/core.reviews.min.js'></script>


</body>