<main class="main">
	<!-- section start-->
	<section class="hero-block" style="height: 340px;">
		<picture>
			<img class="img--bg" src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["banner-imagen"][0]; ?>" alt="img"/>
		</picture>
		<div class="hero-block__layout"></div>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="align-container">
						<div class="align-container__item" style="position: relative; top: -115px;">
							<h1 class="hero-block__title"><?php echo $SECCIONES["SERVICIOS"]["banner-titulo"][0]; ?></h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section">
		<div class="container">
			<div class="row align-items-end bottom-70">
				<div class="col-xl-12">
					<div class="heading text-center"><span class="heading__pre-title text">Servicios</span>
						<h3 class="heading__title text-center"><?php echo $SECCIONES["SERVICIOS"]["desc-titulo"][0]; ?></h3>
					</div>
				</div>
				<div class="col-xl-12 top-20 top-xl-15">
					<p class="bottom-0 text-center"><?php echo $SECCIONES["SERVICIOS"]["desc-texto"][0]; ?></p>
				</div>
			</div>
			<div class="row offset-50">
				<div class="col-md-6 col-xl-6">
					<div class="icon-item">
						<div class="icon-item__img icon-item__img--small">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["imagen-servicio"][0]; ?>" style="margin-left: auto; margin-right: auto;"/>
						</div>
						<h6 class="icon-item__title text-center"><?php echo $SECCIONES["SERVICIOS"]["titulo-servicio"][0]; ?></h6>
						<p class="icon-item__text text-center"><?php echo $SECCIONES["SERVICIOS"]["texto-servicio"][0]; ?></p>
					</div>
				</div>
				<div class="col-md-6 col-xl-6">
					<div class="icon-item">
						<div class="icon-item__img icon-item__img--small">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["imagen-servicio"][1]; ?>" style="margin-left: auto; margin-right: auto;"/>
						</div>
						<h6 class="icon-item__title text-center"><?php echo $SECCIONES["SERVICIOS"]["titulo-servicio"][1]; ?></h6>
						<p class="icon-item__text text-center"><?php echo $SECCIONES["SERVICIOS"]["texto-servicio"][1]; ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->

	<!-- section start-->
	<section class="section bg--dgray"><img class="section--bg t50 r0" src="<?php echo $ref_rel; ?>assets/img/ardenes/mapa-mexico.png" alt="img" style="width: 50%; filter: brightness(40%);"/>
		<div class="container">
			<div class="row bottom-70">
				<div class="col-12">
					<div class="heading heading--white"><span class="heading__pre-title">¿Cómo trabajamos?</span>
						<h3 class="heading__title">Nuestro proceso</h3>
					</div>
				</div>
			</div>
			<div class="row offset-50 text-center">
				<div class="col-md-4 col-xl-4">
					<div class="icon-item icon-item--white">
						<div class="icon-item__count"><span>1</span></div>
						<h6 class="icon-item__title">SOLICITUD</h6>
						<p class="icon-item__text">Se acuerda la fecha y hora compromiso para colocar la unidad</p>
					</div>
				</div>
				<div class="col-md-4 col-xl-4">
					<div class="icon-item icon-item--white">
						<div class="icon-item__count"><span>2</span></div>
						<h6 class="icon-item__title">CARGA</h6>
						<p class="icon-item__text">Colocamos la unidad para su proceso de carga, aseguramiento y protección de materiales</p>
					</div>
				</div>
				<div class="col-md-4 col-xl-4">
					<div class="icon-item icon-item--white">
						<div class="icon-item__count"><span>3</span></div>
						<h6 class="icon-item__title">DESCARGA</h6>
						<p class="icon-item__text">Entregamos la carga en el destino, enviando evidencias de entrega en tiempo real al cliente</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section testimonials testimonials--style-2">
		<div class="container">
			<div class="row">
				<div class="col-lg-5">
					<div class="heading"><span class="heading__pre-title">Testimonios</span>
						<h3 class="heading__title"><?php echo $SECCIONES["SERVICIOS"]["testimonios-titulo"][0]; ?></h3>
					</div>
					<div class="testimonials__nav"></div>
				</div>
				<div class="col-lg-7"><img class="quote-icon" src="<?php echo $ref_rel; ?>assets/img/quotes.png" alt="img"/>
					<div class="testimonials-slider">
						<div class="testimonials-slider__item">
							<?php echo $SECCIONES["SERVICIOS"]["testimonios-texto"][0]; ?>
						</div>
						<div class="testimonials-slider__item">
							<?php echo $SECCIONES["SERVICIOS"]["testimonios-texto"][1]; ?>
						</div>
						<div class="testimonials-slider__item">
							<?php echo $SECCIONES["SERVICIOS"]["testimonios-texto"][2]; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
	<!-- section start-->
	<section class="section bg--lgray">
		<div class="container">
			<div class="row bottom-70">
				<div class="col-12">
					<div class="heading heading--center"><span class="heading__pre-title">Partners</span>
						<h3 class="heading__title"><?php echo $SECCIONES["SERVICIOS"]["partners-titulo"][0]; ?></h3>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!-- logos slider start-->
					<div class="logos-slider">
						<div class="logos-slider__item">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["partners-imagen"][0]; ?>" alt="logo"/>
						</div>
						<div class="logos-slider__item">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["partners-imagen"][1]; ?>" alt="logo"/>
						</div>
						<div class="logos-slider__item">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["partners-imagen"][2]; ?>" alt="logo"/>
						</div>
						<div class="logos-slider__item">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["partners-imagen"][3]; ?>" alt="logo"/>
						</div>
					</div>
					<div class="logos-slider__dots"></div>
					<!-- logos slider end-->
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
</main>