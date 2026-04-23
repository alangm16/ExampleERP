<main class="main" ng-controller="contacto_controller" ng-init="init();">
	<!-- section start-->
	<section class="hero-block"  style="height: 340px;">
		<picture>
			<source srcset="<?php echo $ref_rel; ?>assets/img/service-details.jpg" media="(min-width: 992px)"/><img class="img--bg" src="<?php echo $ref_rel; ?>assets/img/service-details.jpg" alt="img"/>
		</picture>
		<div class="hero-block__layout"></div>
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="align-container">
						<div class="align-container__item" style="position: relative; top: -115px;">
							<h1 class="hero-block__title">Contáctanos</h1>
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
			<div class="row flex-column-reverse flex-lg-row">
				<div class="col-lg-6">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d35477.65605325208!2d-99.06326663725748!3d19.606971020958937!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1f1be7dea6e6d%3A0xdf46d39dc22850ab!2sinterior%20E%2C%20Av.%20Revoluci%C3%B3n%2081%2C%20San%20Crist%C3%B3bal%20Centro%2C%2055000%20Ecatepec%20de%20Morelos%2C%20M%C3%A9x.!5e0!3m2!1ses!2smx!4v1603194891645!5m2!1ses!2smx" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>		
				</div>
				<div class="col-lg-6">
					<form class="form contact-form" id="ajax-form" action="javascript:void(0);" method="post" autocomplete="off">
						<div class="row">
							<div class="col-12">
								<h5 class="contact-form__subtitle">Escríbenos tus dudas o comentarios y nos pondrémos en contacto contigo.</h5>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="text" name="name" id="txt-nombre" placeholder="Nombre"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="text" name="name" id="txt-apellidos" placeholder="Apellidos"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="email" name="email" id="txt-email" placeholder="Email"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="tel" name="phone" id="txt-celular" placeholder="Teléfono"/>
							</div>
							<div class="col-12">
								<textarea class="form__field form__message message--large" name="message" id="txt-mensaje" placeholder="Tu mensaje"></textarea>
							</div>
							<div class="col-12">
								<button class="button button--green" type="button" ng-click="btn_contacto();" style="float: right;"><span>Enviar</span> 
									<svg class="icon">
										<use xlink:href="#arrow"></use>
									</svg>
								</button>
							</div>
							<div class="col-12">
								<div class="alert alert--success alert--filled">
									<div class="alert__icon">
										<svg class="icon">
											<use xlink:href="#check"></use>
										</svg>
									</div>
									<p class="alert__text"><strong>Well done!</strong> Your form has been sent</p><span class="alert__close">
										<svg class="icon">
											<use xlink:href="#close"></use>
										</svg></span>
								</div>
								<div class="alert alert--error alert--filled">
									<div class="alert__icon">
										<svg class="icon">
											<use xlink:href="#close"></use>
										</svg>
									</div>
									<p class="alert__text"><strong>Oh snap!</strong> Your form has not been sent</p><span class="alert__close">
										<svg class="icon">
											<use xlink:href="#close"></use>
										</svg></span>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
	<!-- section end-->
</main>