<!-- Header-->
<header class="section page-header">
	<!--RD Navbar-->
	<div class="rd-navbar-wrap">
		<nav class="rd-navbar rd-navbar-classic" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-xl-stick-up-offset="12px" data-xxl-stick-up-offset="12px" data-xl-stick-up="true" data-xxl-stick-up="true">
			<!--.rd-navbar-collapse-toggle.rd-navbar-fixed-element-1( data-rd-navbar-toggle='.rd-navbar-collapse' ): span-->
			<div class="rd-navbar-main-outer">
				<div class="rd-navbar-main">
					<!--RD Navbar Panel-->
					<div class="rd-navbar-panel">
						<!--RD Navbar Toggle-->
						<button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
						<!--RD Navbar Brand-->
						<div class="rd-navbar-brand">
							<!--Brand-->
							<a class="brand" href="<?php echo $ref_rel;?>inicio">
								<img class="brand-logo-dark" src="<?php echo $ref_rel;?>images/logo.svg" alt="" width="114" height="58" loading="lazy">
								<img class="brand-logo-light" src="<?php echo $ref_rel;?>images/logo_white.svg" alt="" width="114" height="58" loading="lazy">
							</a>
						</div>
					</div>
					<div class="rd-navbar-main-element">
						<div class="rd-navbar-nav-wrap">
							<ul class="rd-navbar-nav">
								<li class="rd-nav-item <?php echo $_REQUEST["view"] == 'inicio' ? 'active' : ''; ?>">
									<a class="rd-nav-link" href="<?php echo $ref_rel;?>inicio">Inicio</a>
								</li>
								<li class="rd-nav-item <?php echo $_REQUEST["view"] == 'nosotros' ? 'active' : ''; ?>">
									<a class="rd-nav-link" href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
								</li>
								<li class="rd-nav-item <?php echo $_REQUEST["view"] == 'servicios' ? 'active' : ''; ?>">
									<a class="rd-nav-link" href="<?php echo $ref_rel;?>servicios">Servicios</a>
								</li>
								<li class="rd-nav-item <?php echo $_REQUEST["view"] == 'catalogo' ? 'active' : ''; ?>">
									<a class="rd-nav-link" href="<?php echo $ref_rel;?>catalogo">Catálogo</a>
								</li>
								<li class="rd-nav-item <?php echo $_REQUEST["view"] == 'contacto' ? 'active' : ''; ?>">
									<a class="rd-nav-link" href="<?php echo $ref_rel;?>contacto">Contacto</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</nav>
	</div>
</header>
<!--Vide-->