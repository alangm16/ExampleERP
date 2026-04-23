<div class="menu-dropdown menu-dropdown">
	<div class="menu-dropdown__inner" data-value="start">
		<div class="screen screen--start">
			<div class="menu-dropdown__close">
				X
			</div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>">Inicio</a></div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>seguridad">Seguridad</a></div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>equipos">Equipos</a></div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>destinos">Destinos</a></div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>servicios">Servicios</a></div>
			<div class="screen__item"><a class="screen__link" href="<?php echo $ref_rel; ?>contacto">Contacto</a></div>
			<div class="menu-dropdown__block top-50">
				<a class="button button--filled" href="<?php echo $ref_rel; ?>cotizador">Cotiza ahora</a>
			</div>
		</div>
	</div>
</div>

<!-- header start-->
<header class="page-header">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-8 col-md-6 col-lg-3 d-flex align-items-center">
				<div class=""><a href="<?php echo $ref_rel; ?>"><img src="<?php echo $ref_rel; ?>assets/img/ardenes/ardenes-logo.png" alt="logo"/></a></div>
			</div>
			<div class="col-lg-6 d-none d-lg-flex justify-content-center">
				<!-- main menu start-->
				<ul class="main-menu">
					<li class="main-menu__item <?php if ($_REQUEST["view"] == "inicio") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>">
							<span>Inicio</span>
						</a>
					</li>
					<!-- <li class="main-menu__item <?php if ($_REQUEST["view"] == "nosotros") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>nosotros">
							<span>Nosotros</span>
						</a>
					</li>
 -->					<li class="main-menu__item <?php if ($_REQUEST["view"] == "seguridad") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>seguridad">
							<span>Seguridad</span>
						</a>
					</li>
					<li class="main-menu__item <?php if ($_REQUEST["view"] == "equipos") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>equipos">
							<span>Equipos</span>
						</a>
					</li>
					<li class="main-menu__item <?php if ($_REQUEST["view"] == "destinos") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>destinos">
							<span>Destinos</span>
						</a>
					</li>
					<li class="main-menu__item <?php if ($_REQUEST["view"] == "servicios") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>servicios">
							<span>Servicios</span>
						</a>
					</li>
					<li class="main-menu__item <?php if ($_REQUEST["view"] == "contacto") { echo 'main-menu__item--active';} ?>">
						<a class="main-menu__link" href="<?php echo $ref_rel; ?>contacto">
							<span>Contacto</span>
						</a>
					</li>						
				</ul>
				<!-- main menu end-->
			</div>
			<div class="col-4 col-md-3 col-lg-3 d-flex justify-content-end align-items-center">
				<a class="button button--filled" href="<?php echo $ref_rel; ?>cotizador">Cotiza ahora</a>
				<!-- menu-trigger start-->
				<div class="hamburger d-inline-block d-md-none">
					<div class="hamburger-inner"></div>
				</div>
				<!-- menu-trigger end-->
			</div>
		</div>
	</div>
</header>
<!-- header end-->