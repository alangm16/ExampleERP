<!-- section start-->
<?php if($_REQUEST["view"] != "contacto" && $_REQUEST["view"] != "cotizador"  && $_REQUEST["view"] != "gracias-por-tu-mensaje" ): ?>
<section class="section"  style="padding-bottom: 0px; background-color: #31373f;" ng-controller="footer_controller" ng-init="init();">
	<img class="img--bg" src="<?php echo $ref_rel; ?>assets/img/action-bg.jpg" alt="bg"/>
	<div class="container">
		<div class="row">
			<div class="col-lg-8 col-xl-6">
				<div class="form-wrapper">
					<!-- contact form start-->
					<form class="form contact-form" id="ajax-form" action="javascript:void(0);" method="post" autocomplete="off">
						<div class="row">
							<div class="col-12">
								<h3 class="contact-form__title">Contáctanos</h3>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="text" name="name" id="txt-nombre" placeholder="Nombre"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="text" name="name" id="txt-apellidos" placeholder="Apellidos"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="email" name="email" id="txt-email" placeholder="E-mail"/>
							</div>
							<div class="col-md-6">
								<input class="form__field" type="tel" name="phone" id="txt-celular" placeholder="Teléfono (opcional)"/>
							</div>
							<div class="col-12">
								<textarea class="form__field form__message" name="message" id="txt-mensaje" placeholder="Escríbenos"></textarea>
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
					<!-- contact form end-->
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
<!-- section end-->

<!-- footer start-->
<footer class="page-footer">
	<img class="section--bg b0 r0" src="<?php echo $ref_rel; ?>assets/img/ardenes/mapa-mexico.png" alt="bg" style="width: 30%; filter: brightness(90%);"/>
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-lg-4">
				<h6 class="page-footer__title title--white">Mapa de sitio</h6>
				<ul class="page-footer__menu list--reset">
					<li><a href="<?php echo $ref_rel; ?>">Inicio</a></li>
					<li><a href="<?php echo $ref_rel; ?>seguridad">Seguridad</a></li>
					<li><a href="<?php echo $ref_rel; ?>equipos">Equipo</a></li>
					<li><a href="<?php echo $ref_rel; ?>destinos">Destinos</a></li>
					<li><a href="<?php echo $ref_rel; ?>servicios">Servicio</a></li>
					<li><a href="<?php echo $ref_rel; ?>contacto">Contacto</a></li>
					<li><a href="<?php echo $ref_rel; ?>cotizador">Cotizador</a></li>
				</ul>
			</div>
			<div class="col-md-6 col-lg-5 col-xl-4 offset-xl-1 top-40 top-md-0">
				<h6 class="page-footer__title title--white">Contacto</h6>
				<div class="page-footer__details">
					<p><strong>Ubicación:</strong> <span>Av. Revolución no.81, interior E.  Col. San Cristóbal Centro, Ecatepec de Morelos Estado de México</span></p>
					<p><strong>Teléfono:</strong> <a href="tel:+525525696180">55-25-69-61-80</a></p>
					<p><strong>Email:</strong> <a href="mailto:info@Ardenes.com">direccion@ardenes.mx</a></p>
					<p><strong>Horario:</strong> <span>9:00 AM - 8:00 PM</span></p>
				</div>
			</div>
			<div class="col-lg-3 d-flex flex-column justify-content-between align-items-sm-center align-items-lg-end top-40 top-lg-0">
				<div class="">
					<a href=".">
						<img  id="logo-footer" src="<?php echo $ref_rel; ?>assets/img/ardenes/ardenes-logo-no-bg.png" alt="logo"/>
					</a>
				</div>
				<ul class="socials list--reset">
					<li class="socials__item"><a class="socials__link" href="#">
						<svg class="icon">
							<use xlink:href="#youtube"></use>
						</svg></a></li>
					<li class="socials__item"><a class="socials__link" href="#">
						<svg class="icon">
							<use xlink:href="#facebook"></use>
						</svg></a></li>
					<li class="socials__item"><a class="socials__link" href="#">
						<svg class="icon">
							<use xlink:href="#twitter"></use>
						</svg></a></li>
					<li class="socials__item"><a class="socials__link" href="#">
						<svg class="icon">
							<use xlink:href="#linkedin"></use>
						</svg></a></li>
					<li class="socials__item"><a class="socials__link" href="#">
						<svg class="icon">
							<use xlink:href="#inst"></use>
						</svg></a></li>
				</ul>
			</div>
		</div>
		<div class="row top-50">
			<div class="col-lg-6 text-sm-center text-lg-left">
				<div class="page-footer__privacy"><a>Términos y condiciones</a><a>Política de privacidad</a><a>© 2020 Ardenés.</a></div>
			</div>
			<div class="col-lg-6 text-sm-center text-lg-right">
				<!-- <div class="page-footer__copyright">© 2020 Ardenés.</div> -->
			</div>
		</div>
	</div>
</footer>
<!-- footer end-->