<main class="main">
	<!-- section start-->
	<section class="hero-block" style="height: 340px;">
		<picture>
			<source srcset="<?php echo $ref_rel; ?>assets/img/about_bg.jpg" media="(min-width: 992px)"/><img class="img--bg" src="<?php echo $ref_rel; ?>assets/img/about_bg.jpg" alt="img"/>
		</picture>
		<div class="hero-block__layout"></div>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="align-container">
						<div class="align-container__item" style="position: relative; top: -115px;">
							<h1 class="hero-block__title">Equipos</h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	
	<!-- section start-->
	<?php if ($SECCIONES["EQUIPOS"]["nombre-equipo"][0] != ""): ?>
	<section class="section">
		<div class="container">
			<div class="row flex-column-reverse flex-xl-row align-items-end">
				<div class="col-xl-6 top-50 top-xl-0">
					<div class="heading bottom-20"><span class="heading__pre-title">Equipos</span>
						<h3 class="heading__title"><?php echo $SECCIONES["EQUIPOS"]["nombre-equipo"][0]; ?></h3>
					</div>
					<p class="bottom-0"><?php echo $SECCIONES["EQUIPOS"]["desc-equipo"][0]; ?></p>
					<div class="row top-40">
						<div class="col-sm-6 col-lg-5 col-xl-6">
							<h6 class="bottom-20">Caractarísticas</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-1"][0]; ?>
						</div>
						<div class="col-sm-6 col-lg-5 col-xl-6 top-40 top-sm-0">
							<h6 class="bottom-20">&nbsp;</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-2"][0]; ?>
						</div>
					</div>
				</div>
				<div class="col-xl-6 text-center text-xl-left" style="padding-left: 40px;">
					<img class="truck-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPOS"]["imagen-equipo"][0]; ?>" alt="img"/>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<!-- section end-->

	<!-- section start-->
	<?php if ($SECCIONES["EQUIPOS"]["nombre-equipo"][1] != ""): ?>
	<section class="section bg--lgray">
		<div class="container">
			<div class="row align-items-end">
				<div class="col-xl-6 text-center text-xl-left" style="padding-right: 40px;">
					<img class="truck-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPOS"]["imagen-equipo"][1]; ?>" alt="img"/>
				</div>
				<div class="col-xl-6 top-50 top-xl-0">
					<div class="heading bottom-20"><span class="heading__pre-title">Equipos</span>
						<h3 class="heading__title"><?php echo $SECCIONES["EQUIPOS"]["nombre-equipo"][1]; ?></h3>
					</div>
					<p class="bottom-0"><?php echo $SECCIONES["EQUIPOS"]["desc-equipo"][1]; ?></p>
					<div class="row top-40">
						<div class="col-sm-6 col-lg-5 col-xl-6">
							<h6 class="bottom-20">Caractarísticas</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-1"][1]; ?>
						</div>
						<div class="col-sm-6 col-lg-5 col-xl-6 top-40 top-sm-0">
							<h6 class="bottom-20">&nbsp;</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-2"][1]; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<!-- section end-->

	<!-- section start-->
	<?php if ($SECCIONES["EQUIPOS"]["nombre-equipo"][2] != ""): ?>
	<section class="section">
		<div class="container">
			<div class="row flex-column-reverse flex-xl-row align-items-end">
				<div class="col-xl-6 top-50 top-xl-0">
					<div class="heading bottom-20"><span class="heading__pre-title">Equipos</span>
						<h3 class="heading__title"><?php echo $SECCIONES["EQUIPOS"]["nombre-equipo"][2]; ?></h3>
					</div>
					<p class="bottom-0"><?php echo $SECCIONES["EQUIPOS"]["desc-equipo"][2]; ?></p>
					<div class="row top-40">
						<div class="col-sm-6 col-lg-5 col-xl-6">
							<h6 class="bottom-20">Caractarísticas</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-1"][2]; ?>
						</div>
						<div class="col-sm-6 col-lg-5 col-xl-6 top-30 top-sm-0">
							<h6 class="bottom-20">&nbsp;</h6>
							<?php echo $SECCIONES["EQUIPOS"]["carac-equipo-2"][2]; ?>
						</div>
					</div>
				</div>
				<div class="col-xl-6 text-center text-xl-left" style="padding-left: 40px;">
					<img class="truck-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPOS"]["imagen-equipo"][2]; ?>" alt="img"/>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<!-- section end-->
</main>