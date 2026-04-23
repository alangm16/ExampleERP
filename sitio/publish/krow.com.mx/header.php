<div class="page-wrapper">
	<div class="preloader"></div>
	<!-- Main Header-->
	<header class="main-header">
		<!--Header-Upper-->
		<div class="header-upper">
			<div class="outer-container">
				<div class="clearfix">

					<div class="pull-left logo-box">
						<div class="logo"><a href="index.html"><img src="<?= $ref_rel; ?>assets/images/logo3.png" alt=""
									title=""></a></div>
					</div>

					<div class="nav-outer clearfix">

						<!--Mobile Navigation Toggler For Mobile-->
						<div class="mobile-nav-toggler"><span class="icon flaticon-menu-4"></span></div>

						<!-- Main Menu -->
						<nav class="main-menu navbar-expand-md">
							<div class="navbar-header">
								<button class="navbar-toggler" type="button" data-toggle="collapse"
									data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
									aria-expanded="false" aria-label="Toggle navigation">
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
									<span class="icon-bar"></span>
								</button>
							</div>

							<div class="navbar-collapse collapse scroll-nav clearfix" id="navbarSupportedContent">
								<ul class="navigation clearfix">
									<li class="current"><a href="<?php echo $ref_rel; ?>inicio">Inicio</a>
									</li>
									<li><a href="<?php echo $ref_rel; ?>about">Nuestra Historia</a></li>
									<li><a href="<?php echo $ref_rel; ?>coworking">¿Qué es un Coworking?</a></li>

									<li class="dropdown"><a href="<?php echo $ref_rel; ?>services">Servicios</a>
										<ul>
											<li><a href="<?php echo $ref_rel; ?>services#amenidades">Amenidades</a></li>
											<li><a href="<?php echo $ref_rel; ?>services#service">Servicios</a></li>
											<li><a href="<?php echo $ref_rel; ?>membership">Membresías</a></li>
										</ul>
									</li>
									<li><a href="<?php echo $ref_rel; ?>galeria">Galería</a></li>
									<li><a href="<?php echo $ref_rel; ?>contact">Contacto</a></li>
									<li class="dropdown"><a href="<?php echo $ref_rel; ?>reglas-casa">Reglas</a>
										<ul>
											<li><a href="<?php echo $ref_rel ?>condiciones" >Términos y Condiciones</a></li>
											<li><a href="<?php echo $ref_rel ?>reglas-casa" >Reglas de la casa</a></li>
											<li><a href="<?php echo $ref_rel ?>avisos-privacidad" >Avisos de privacidad</a></li>
											<li><a href="<?php echo $ref_rel ?>invitados" >Invitados</a></li>
										</ul>
									</li>
								</ul>
							</div>

						</nav>
						<!-- Main Menu End-->

					</div>

					<!-- Outer Box 
					<div class="social-outer-box">
						<ul class="social-links">
							<li><a href="#"><span class="fab fas-twitter"></span></a></li>
							<li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
							<li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
							<li><a href="#"><span class="fab fa-instagram"></span></a></li>
							<li><a href="#"><span class="fab fa-linkedin"></span></a></li>
						</ul>
					</div> -->

				</div>
			</div>
		</div>
		<!--End Header Upper-->

		<!--Sticky Header-->
		<div class="sticky-header">
			<div class="auto-container clearfix">
				<!--Logo-->
				<div class="logo pull-left">
					<div class="logo"><a href="<?php echo $ref_rel; ?>inicio"><img
								src="<?= $ref_rel; ?>assets/images/logo3.png" alt="" title=""></a></div>
				</div>

				<!--Right Col-->
				<div class="right-col pull-right">
					<!-- Main Menu -->
					<nav class="main-menu navbar-expand-md">
						<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent1">
							<ul class="navigation clearfix"><!--Keep This Empty / Menu will come through Javascript-->
							</ul>
						</div>
					</nav><!-- Main Menu End-->
				</div>

			</div>
		</div>
		<!--End Sticky Header-->

		<!-- Mobile Menu  -->
		<div class="mobile-menu">
			<div class="menu-backdrop"></div>
			<div class="close-btn"><span class="icon flaticon-cancel-1"></span></div>

			<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
			<nav class="menu-box">
				<div class="nav-logo"><a href="<?php echo $ref_rel; ?>inicio"><img
							src="<?= $ref_rel; ?>assets/images/logo-mobile2.png" alt="" title=""></a></div>

				<ul class="navigation clearfix"><!--Keep This Empty / Menu will come through Javascript--></ul>
			</nav>
		</div><!-- End Mobile Menu -->

	</header>
	<!-- End Main Header -->

	<script>
document.addEventListener('DOMContentLoaded', function () {
    // Verifica si hay un hash en la URL
    if (window.location.hash) {
        var targetElement = document.querySelector(window.location.hash);
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth'
            });
        }
    }
});
</script>
