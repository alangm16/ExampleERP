<?php
    if (!isset($_GET["p"]) || $_GET["p"] == "") {
        echo '<script type="text/javascript">window.history.back();</script>';
    }

    $data = array(
        "p" => $_GET['p'],
    );

    $PRODUCTO = get_ecommerce_producto($token, $data['p']);
    $PRODUCTO = $PRODUCTO["DATOS_GENERALES_PRODUCTO"];
?> 

<style>
    .top_panel_title_inner .breadcrumbs a.breadcrumbs_item, .top_panel_title_inner .page_title, .top_panel_title_inner .post_navi .post_navi_item a {
    color: #fff !important;
    }

	.description_tab .active a ::after{
		background-color: #fff !important;
	}
</style>
<link rel="stylesheet" href="<?php echo $ref_rel; ?>assets/css/prettyPhoto.css">
<body class="scheme_dark  page_wrap single single-product woocommerce woocommerce-page body_style_wide body_filled article_style_stretch top_panel_show top_panel_above sidebar_hide page_side_margins_on">
	<!-- Body Wrap -->
	<div class="body_wrap">
		<!-- Page Wrap -->
		<div class="page_wrap">
        
			<!-- Header -->
            <?php require "./header.php"; ?>
			<!-- /Header -->
			<!-- Pushy menu -->
			<nav class="menu_pushy_nav_area pushy pushy-left">
				<div class="pushy_inner">
					<a href="#" class="close-pushy"></a>
					<ul id="menu_pushy" class="menu_pushy_nav">
						<!-- Menu Item: Home -->
						<li class="menu-item menu-item-has-children">
							<a href="#">Home</a>
							<ul class="sub-menu">
								<li class="menu-item">
									<a href="index.html">Home Page</a>
								</li>
								<li class="menu-item">
									<a href="homepage-boxed.html">Home Page Boxed</a>
								</li>
								<li class="menu-item">
									<a href="homepage-short.html">Home Page Short</a>
								</li>
								<li class="menu-item">
									<a href="homepage-dark.html">Home Page Dark</a>
								</li>
								<li class="menu-item">
									<a href="homepage-short-dark.html">Home Page Short Dark</a>
								</li>
							</ul>
						</li>
						<!-- /Menu Item: Home -->
						<!-- Menu Item: Features -->
						<li class="menu-item menu-item-has-children">
							<a href="#">Features</a>
							<ul class="sub-menu">
								<li class="menu-item">
									<a href="typography.html">Typography</a>
								</li>
								<li class="menu-item">
									<a href="shortcodes.html">Shortcodes</a>
								</li>
							</ul>
						</li>
						<!-- /Menu Item: Features -->
						<!-- Menu Item: About -->
						<li class="menu-item menu-item-has-children">
							<a href="#">About</a>
							<ul class="sub-menu">
								<li class="menu-item">
									<a href="about-us.html">About Us</a>
								</li>
								<li class="menu-item">
									<a href="our-team.html">Our Team</a>
								</li>
								<li class="menu-item">
									<a href="membership.html">Membership</a>
								</li>
								<li class="menu-item menu-item-has-children">
									<a href="#">Lessons</a>
									<ul class="sub-menu">
										<li class="menu-item">
											<a href="lessons-grid.html">Grid</a>
										</li>
										<li class="menu-item">
											<a href="lessons-masonry.html">Masonry</a>
										</li>
										<li class="menu-item">
											<a href="lessons-cobbles.html">Cobbles</a>
										</li>
									</ul>
								</li>
							</ul>
						</li>
						<!-- /Menu Item: About -->
						<!-- Menu Item: Events -->
						<li class="menu-item">
							<a href="events-calendar.html">Events</a>
						</li>
						<!-- /Menu Item: Events -->
						<!-- Menu Item: News -->
						<li class="menu-item menu-item-has-children">
							<a href="#">News</a>
							<ul class="sub-menu">
								<li class="menu-item menu-item-has-children">
									<a href="#">Masonry</a>
									<ul class="sub-menu">
										<li class="menu-item">
											<a href="blog-masonry-2-columns.html">Masonry (2 columns)</a>
										</li>
										<li class="menu-item">
											<a href="blog-masonry-3-columns.html">Masonry (3 columns)</a>
										</li>
									</ul>
								</li>
								<li class="menu-item menu-item-has-children">
									<a href="#">Portfolio</a>
									<ul class="sub-menu">
										<li class="menu-item">
											<a href="blog-portfolio-2-columns.html">Portfolio (2 columns)</a>
										</li>
										<li class="menu-item">
											<a href="blog-portfolio-3-columns.html">Portfolio (3 columns)</a>
										</li>
									</ul>
								</li>
								<li class="menu-item">
									<a href="blog-classic.html">Classic</a>
								</li>
								<li class="menu-item">
									<a href="post-formats.html">Post Formats</a>
								</li>
							</ul>
						</li>
						<!-- /Menu Item: News -->
						<!-- Menu Item: Pro Shop -->
						<li class="menu-item current-menu-item">
							<a href="shop.html">Pro Shop</a>
						</li>
						<!-- /Menu Item: Pro Shop -->
						<!-- Menu Item: Contacts -->
						<li class="menu-item">
							<a href="contacts.html">Contacts</a>
						</li>
						<!-- /Menu Item: Contacts -->
					</ul>
					<!-- Booking -->
					<div class="booking_link">
						<a href="booking.html">
						Book tee times
						</a>
					</div>
					<!-- /Booking -->
					<!-- Contact Info -->
					<div class="contact_info">
						<address class="contact_address">
							<span>Adress:</span>
							8500 Lorem Street, Chicago, IL, 55030,
						</address>
						<address class="contact_phones">
							<span>Call:</span>
							(123) 456-78-90,
						</address>
						<address class="contact_email">
							<span>E-mail:</span>
							<a href="cdn-cgi/l/email-protection.html" class="__cf_email__" data-cfemail="5724363b3224172e382225243e23327934383a">[email&#160;protected]</a>
						</address>
					</div>
					<!-- /Contact Info -->
					<!-- Socials -->
					<div class="contact_socials">
						<div class="sc_socials sc_socials_type_icons sc_socials_shape_square sc_socials_size_tiny">
							<div class="sc_socials_item">
								<a href="#" target="_blank" class="social_icons social_twitter">
								<span class="icon-twitter"></span>
								</a>
							</div>
							<div class="sc_socials_item">
								<a href="#" target="_blank" class="social_icons social_facebook">
								<span class="icon-facebook"></span>
								</a>
							</div>
							<div class="sc_socials_item">
								<a href="#" target="_blank" class="social_icons social_gplus">
								<span class="icon-gplus"></span>
								</a>
							</div>
							<div class="sc_socials_item">
								<a href="#" target="_blank" class="social_icons social_linkedin">
								<span class="icon-linkedin"></span>
								</a>
							</div>
						</div>
					</div>
					<!-- /Socials -->
				</div>
			</nav>
			<!-- /Pushy menu -->
			<!-- Site Overlay -->
			<!-- /Header mobile -->
			<!-- Breadcrumbs -->
			<div class="top_panel_title top_panel_style_8 title_present navi_present breadcrumbs_present scheme_original" style="background-color: #16232b !important;">
				<div class="top_panel_title_inner top_panel_inner_style_8"></div>
					<div class="content_wrap" style="background-color: #16232b !important;">
						<div class="post_navi">
							<span class="post_navi_item post_navi_prev">
							
							</span>
						</div>
						<div class="breadcrumbs">
							<a class="breadcrumbs_item home" href="index.html">Home</a>
							<span class="breadcrumbs_delimiter"></span>
							<a class="breadcrumbs_item all" href="shop.html">Shop</a>
							<span class="breadcrumbs_delimiter"></span>
							<a class="breadcrumbs_item cat_post" href="#">Golf Balls</a>
							<span class="breadcrumbs_delimiter"></span>
							<span class="breadcrumbs_item current"><?php echo $PRODUCTO["NOMBRE"]; ?></span>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumbs -->
			<!-- Page Content Wrap -->
			<div class="page_content_wrap page_paddings_yes" style="background-color: #020f17 !important;">
				<div class="content_wrap">
					<!-- Content -->
					<div class="content">
						<article class="post_item post_item_single post_item_product">
							<div class="product first">
								<div class="images">
									<a href="<?php echo $global_public_repo . '/' . $PRODUCTO["IMAGEN"]; ?>" class="woocommerce-main-image zoom" title="" data-rel="prettyPhoto" rel="magnific">
									    <img src="<?php echo $global_public_repo . '/' . $PRODUCTO["IMAGEN"]; ?>" alt="image-10" title="image-10">
									</a>
								</div>
								<!-- Product summary -->
								<div class="summary">
									<h1 class="product_title"><?php echo $PRODUCTO["NOMBRE"]; ?></h1>
									
									<div>
										<p class="price">
											<span class="woocommerce-Price-amount amount">
											<span class="woocommerce-Price-currencySymbol"> $ </span><?php echo $PRODUCTO["PRECIO"]; ?>
											</span>
										</p>
									</div>
									
									<form class="cart" method="post">
										<div class="quantity">
											<input type="number" step="1" min="1" max="999" name="quantity" value="1" title="Qty" class="input-text qty text" size="4">
										</div>
										<button type="submit" class="single_add_to_cart_button button alt">Agregar al carro</button>
									</form>
									<div class="product_meta">
										<span class="posted_in">
                                            Categoria: <a href="#"><?php echo $PRODUCTO["CATEGORIA"]; ?></a>
										</span>
										<span class="tagged_as">Etiquetas:
                                            <?php echo $PRODUCTO["ETIQUETAS"]; ?>
										</span>
										<span class="product_id">SKU:
										<span><?php echo $PRODUCTO["SKU"]; ?></span>
										</span>
									</div>
								</div>
								<!-- /Product summary -->
								<!-- Info tabs -->
								<div class="woocommerce-tabs wc-tabs-wrapper" style="background-color: #16232b !important;">
									<ul class="tabs wc-tabs">
										<li class="description_tab" >
											<a href="#tab-description" style="color: #c21825;">Descripción</a>
										</li>
									</ul>
									<!-- Description tab -->
									<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel wc-tab" id="tab-description">
										<h2>Descripción del producto</h2>
										<?php echo $PRODUCTO["DESCRIPCION"]; ?>
									</div>
									<!-- /Description tab -->
									
								</div>
								<!-- /Info tabs -->
								<!-- Related Products -->
							</div>
						</article>
					</div>
					<!-- /Content -->
				</div>
			</div>
			<!-- /Page Content Wrap -->
			<!-- Footer -->
			<?php require "./footer.php"; ?>
			<!-- /Footer -->

		</div>
		<!-- /Page Wrap -->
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