<!-- Header Container
================================================== -->
<header id="header-container">

	<!-- Topbar -->
	<div id="top-bar">
		<div class="container">

			<!-- Left Side Content -->
			<div class="left-side">

				<!-- Top bar -->
				<ul class="top-bar-menu">
					<li><i class="fa fa-phone" ></i> <a href="tel:(442)4562510"><span style="font-weight: 500;">(442) 456 2510</span></a></li>   
					<li><i class="fa fa-envelope"></i> <a href="mailto:info@terrafirme.com.mx"><span class="__cf_email__"> info@terrafirme.com.mx</span></a></li>
				</ul>

			</div>
			<!-- Left Side Content / End -->


			<!-- Left Side Content -->
			<div class="right-side">

				<!-- Social Icons -->
				<ul class="social-icons">
					<li><a class="facebook" target="_blank" href="https://www.facebook.com/terrafirmegpo"><i class="icon-facebook"></i></a></li>
					<li><a class="instagram" target="_blank" href="https://www.instagram.com/terrafirmegpo/"><i class="icon-instagram"></i></a></li>
					<li><a class="youtube" target="_blank" href="https://www.youtube.com/channel/UC3u-55qBYC8GKWysM51sDtA"><i class="icon-youtube"></i></a></li>
				</ul>

			</div>
			<!-- Left Side Content / End -->

		</div>
	</div>
	<div class="clearfix"></div>
	<!-- Topbar / End -->


	<!-- Header -->
	<div id="header">
		<div class="container">
			
			<!-- Left Side Content -->
			<div class="left-side header-terrafirme" style="margin-bottom:5px;">
				
				<!-- Logo -->
				<div id="logo" >
					<a href="<?php echo $ref_rel; ?>"><img src="<?php echo $ref_rel; ?>assets/images/terrafirme/terrafirme.png" alt=""></a>
				</div>


				<!-- Mobile Navigation -->
				<div class="mmenu-trigger">
					<button class="hamburger hamburger--collapse" type="button" >
						<span class="hamburger-box">
							<span class="hamburger-inner"></span>
						</span>
					</button>
				</div>


				<!-- Main Navigation -->
				<nav id="navigation" class="style-1">
					<ul id="responsive">

						<li>
							<a <?php if ($_REQUEST["view"] == "home") { echo 'class="current"';} ?> href="<?php echo $ref_rel; ?>">Inicio</a>
						</li>

						<li>
							<a <?php if ($_REQUEST["view"] == "busqueda") { echo 'class="current"';} ?> href="<?php echo $ref_rel; ?>busqueda">Propiedades</a>
						</li>

						<li>
							<a>Servicios</a>
							<ul>
								<li><a href="<?php echo $ref_rel; ?>remodelacion">Remodelación</a></li>
								<li><a href="<?php echo $ref_rel; ?>administracion">Administración</a></li>
								<li><a href="<?php echo $ref_rel; ?>comercializacion">Comercialización</a></li>
								<li><a href="<?php echo $ref_rel; ?>consultoria">Consultoría</a></li>
							</ul>
						</li>

						<li>
							<a <?php if ($_REQUEST["view"] == "contacto") { echo 'class="current"';} ?>  href="<?php echo $ref_rel; ?>contacto">Contacto</a>
						</li>


					</ul>
				</nav>
				<div class="clearfix"></div>
				<!-- Main Navigation / End -->
				
			</div>
			<!-- Left Side Content / End -->

			<div class="right-side header-terrafirme">
				<!-- Header Widget -->
				<div class="header-widget">
					<a href="<?php echo $ref_rel; ?>comercializacion" class="button border" style="position: relative; top: 8px;">Vende con nosotros</a>
				</div>
				<!-- Header Widget / End -->
			</div>

		</div>
	</div>
	<!-- Header / End -->

</header>
<div class="clearfix"></div>
<!-- Header Container / End -->