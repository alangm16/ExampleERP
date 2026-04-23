<head>
	<script>
		var bus = new Vue();
		var ref_rel = '<?=$ref_rel?>';
	</script>
</head>
<header id="wn__header" class="header__area header__absolute sticky__header header_padding">
			<div class="container-fluid" >
				<div class="row">
					<div class="col-md-6 col-sm-6 col-6 col-lg-2">
						<div class="logo">
							<a href="<?php echo $ref_rel; ?>inicio">
								<img src="<?php echo $ref_rel; ?>assets/images/logos_ed/LOGO-BLANCO-02.png" alt="logo images">
							</a>
						</div>
					</div>
					<div class="col-lg-7 d-none d-lg-block">
						<nav class="mainmenu__nav">
							<ul class="meninmenu d-flex justify-content-start">
								<li class="drop with--one--item">
									<a href="<?php echo $ref_rel; ?>inicio">Inicio</a>
								</li>
								<!-- <li class="drop"><a href="<?php echo $ref_rel; ?>nosotros">Nosotros</a>
								</li>-->
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>libreria/">Librería</a>
								</li>
								<!-- <li class="drop"><a href="<?php echo $ref_rel; ?>menu">Menú</a>
								</li>-->
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>blog/">Blog</a>
								</li>
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>factura">Facturación</a>
								</li>
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>contacto">Contacto</a>
								</li>
							</ul>
						</nav>
					</div>
					<div class="col-md-6 col-sm-6 col-6 col-lg-3">
						<ul class="header__sidebar__right d-flex justify-content-end align-items-center">
							<!-- <li class="shop_search"><a class="search__active" href="#"></a></li> -->
							<?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
								<div class="_sesion" style="width:100%; display: flex; justify-content: flex-end;">
									<li style="list-style-type: none;">
										<a style="color: white; font-size: 1.1em; display: flex; align-items: center;" data-toggle="tooltip" data-placement="top" title="Mi cuenta" href="<?php echo $ref_rel;?>perfil_cliente?logout=true">
											<i class="fa fa-user-circle" style="margin-right:8px; font-size: 1.5em;"></i>
										</a>
									</li>
									<li style="list-style-type: none;" >
										<a href="<?php echo $ref_rel;?>carrito" style="color: white; font-size: 1.1em; display: flex; align-items: center;" data-toggle="tooltip" data-placement="top" title="Carrito">
											<i class="fas fa-shopping-cart mr-2" style="font-size: 1.5em;"></i>
										</a>
									</li>
									<li style="list-style-type: none;">
										<a style="color: white; font-size: 1.1em; display: flex; align-items: center; white-space: nowrap;" data-toggle="tooltip" data-placement="top" title="Cerrar sesion" href="<?php echo $ref_rel;?>login?logout=true">
											<i class="fa fa-lock" style="margin-right: 5px; font-size: 1.5em;"></i>
										</a>
									</li>
								</div>
								<?php else: ?>
									<div class="_sesion" style="width:100%; display: flex; justify-content: flex-end;">
										<li style="list-style-type: none;" >
											<a href="<?php echo $ref_rel;?>carrito" style="color: white; font-size: 1.1em; display: flex; align-items: center;" data-toggle="tooltip" data-placement="top" title="Carrito">
												<i class="fas fa-shopping-cart mr-2" style="font-size: 1.5em;"></i>
											</a>
										</li>
										<li style="list-style-type: none;">
											<a style="color: white; font-size: 1.1em; display: flex; align-items: center;" data-toggle="tooltip" data-placement="top" title="Login" href="<?php echo $ref_rel;?>login?logout=true">
												<i class="fa fa-user-circle" style="margin-right:8px; font-size: 1.5em;"></i>
											</a>
										</li>
									</div>
								<?php endif; ?>
							<!-- <div style="width:100%">
								<li class="shop_search">
									<a style="color: white; width:100%; font-size: 1.1em;" href="<?php echo $ref_rel;?>perfil_cliente">
										<i class="fa fa-user-circle" style="margin-right:2%; font-size: 1.5em;"></i> Iniciar Sesión
									</a>
								</li>
							</div> -->
							<!-- <div style="width:100%">
								<li class="shop_search">
									<a style="color: white; width:100%; font-size: 1.1em;" href="<?php echo $ref_rel;?>perfil_cliente">
										<i class="fa fa-lock" style="margin-right:2%; font-size: 1.5em;"></i> Cerrar Sesión
									</a>
								</li>
							</div> -->
							<!-- <div class="cart-position">
								<?php if($_REQUEST["view"] != "productos-carritos"): ?>
									<?php if($_REQUEST["view"] != "checkout"): ?>
								<div id="vue-carrito">
								 <div class="shopcart"><a class="cartbox_active" href="#">
								<div>
								 <img src = "<?php echo $ref_rel; ?>/images/icons/cart_white.png" class="cart-img">
								 <span v-if="carrito.length >= 0" class="product_qun">{{carrito.length}}</span></a>
								</div>
								<div class="block-minicart minicart__active">
									<div class="minicart-content-wrapper">
										<div class="micart__close">
										</div>
										<div class="items-total d-flex justify-content-between">
											<span>{{carrito.length}} Artículos</span>
											<span>Carrito Subtotal</span>
										</div>
										<div class="total_amount text-right">
											<span>{{carritoTotal() | divisa}}</span>
										</div>
										<div class="mini_action checkout">
											<a class="checkout__btn" href="<?php echo $ref_rel; ?>checkout">Ir al pago</a>
										</div>
										<div class="products overflow-hidden" style="max-height: 500px;">
										<div class="single__items" v-for="producto in carrito" :key="producto.ID">
											<div class="miniproduct">
												<div  class="item01 d-flex">
													<div class="thumb">
														<a href="<?php echo $ref_rel; ?>productos-carritos"><img :src="getRutaImagen(producto)" alt="product images"></a>
													</div>
													<div class="content">
														<h6><a href="<?php echo $ref_rel; ?>productos-carritos">{{producto.NOMBRE}}</a></h6>
														<span class="prize">${{producto.PRECIO}}</span>
														<div class="product_prize d-flex justify-content-between">
															<span class="qun">Cantidad {{producto.CANTIDAD}}</span>
															<ul class="d-flex justify-content-end">
																<li><a href="<?php echo $ref_rel; ?>productos-carritos"><i class="zmdi zmdi-settings"></i></a>
																</li>
																<li><button class="b" @click="removeFromCarrito(producto)">
                                                    				<i class="zmdi zmdi-delete"></i>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</div>
									</div>
									</div>
									<div class="mini_action">
											<a class="checkout__btn" href="<?php echo $ref_rel; ?>productos-carritos">Ver carrito completo</a>
									</div>
									<div class="mini_action cart">
											<a class="cart__btn" href="<?php echo $ref_rel; ?>libreria/" style="color: black">Seguir viendo libros</a>
										</div>
							</div> -->
                        <!-- End carrito -->
						<?php endif; ?>
                        <?php endif; ?>
						</div>
						</ul>
				</div>
				<!-- Start Mobile Menu -->
				<div class="row d-none">
					<div class="col-lg-12 d-none">
						<nav class="mobilemenu__nav">
							<ul class="meninmenu">
								<li class="drop with--one--item">
									<a href="<?php echo $ref_rel; ?>inicio">Inicio</a>
								</li>
								<!-- <li class="drop"><a href="<?php echo $ref_rel; ?>nosotros">Nosotros</a>
								</li>-->
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>libreria/">Librería</a>
								</li>
								<!-- <li class="drop"><a href="<?php echo $ref_rel; ?>menu">Menú</a>
								</li> -->
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>blog/">Blog</a>
								</li>
								<li class="drop">
									<a href="<?php echo $ref_rel; ?>contacto">Contacto</a>
								</li>
								<?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
								<div style="width:100%">
									<li>
										<a style="color: black; width:100%; font-size: 1.1em;" href="<?php echo $ref_rel;?>login?logout=true">
											<i class="fa fa-lock" style="margin-right:2%; font-size: 1.5em;"></i> Cerrar Sesión
										</a>
									</li>
								</div>
                            <?php else: ?>
								<div style="width:100%; display: flex">

									<li>
										<a style="color: black; width:100%; font-size: 1.1em;" href="<?php echo $ref_rel;?>login?logout=true">
											<i class="fa fa-user-circle" style="margin-right:2%; font-size: 1.5em;"></i> Iniciar Sesión
										</a>
									</li>
								</div>
                            <?php endif; ?>
							</ul>
						</nav>
					</div>
				</div>
				<!-- End Mobile Menu -->
				<div class="mobile-menu d-block d-lg-none">
				</div>
				<!-- Mobile Menu -->
			</div>
</header>
<style>
	@media screen and (max-width: 1000px)
	{
		._sesion
		{
			display: none;
		}
	}
</style>
<script src="<?=$ref_rel?>modules/carrito-lateral.js"></script>