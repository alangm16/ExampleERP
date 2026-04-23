<div class="kotha-default-content" id="articulo" ng-controller="controller_dona" ng-init="init();">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9 col-md-9 height_div">
				<div class="single-blog">
					<div class="row">
						<article class="single-blog contact-us" style="box-shadow: none; background: transparent;">
							<div class="post-content" style="padding-top: 3px; padding-left: 0px;padding-right: 0px;">
								<div class="entry-header text-center text-uppercase">
									<p class="titulo p-titulo">DONA</p>
								</div>
								<div class="entry-content">
									<p class="parrafo">
										¡Tú puedes contribuir para preservar el maíz y la tortilla mexicanos!
									</p>
									<p class="parrafo" style="padding-bottom: 25px;">
										Haz una aportación monetaria para nuestra causa o contribuye con nuestras labores donando tus servicios profesionales y conocimientos pro bono.
									</p>
									<div class="col-md-12 text-center" style="margin-bottom: 40px;">
										<img class="img-articulo" style="height: unset;" src="assets/images/maiz/Manos-palomero.JPG">
									</div>
									<div class="col-md-12 tablet-don" style="background: #ececec; margin-bottom: 40px; text-align:center">

										<div class="col-md-12" style="margin-bottom: 30px;">
											<!-- <img src="assets/images/MercadoPago.png" style="width: 220px; margin-top: 20px;"> -->
											<img src="assets/images/MercadoPago.png" style="width: 220px; margin-top: 20px;">
										</div>
										<div class="col-md-12 col-lg-12">
											<div class="col-md-3 col-lg-3">
												<button class="rosa" onclick="window.open('https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=480198880-f6850e52-fdea-4b19-b55b-242fc4c56d40', '_blank')" style="width: 165px; margin-bottom: 12px;">
													$100
												</button>
											</div>
											<div class="col-sm-12 col-md-3 col-lg-3">
												<button class="rosa" onclick="window.open('https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=480198880-75ea9668-7a1e-4a41-bcbe-1130291c46c6','_blank')" style="width: 165px;margin-bottom: 12px;">
													$200
												</button>
											</div>
											<div class="col-sm-12 col-md-3 col-lg-3">
												<button class="rosa" onclick="window.open('https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=480198880-ef9bc028-1636-4412-a237-0c63be0fd46d','_blank')" style="width: 165px;margin-bottom: 12px;">
													$500
												</button>
											</div>
											<div class="col-sm-12 col-md-3 col-lg-3" style="padding-bottom: 1rem;">
												<button class="rosa" onclick="window.open('https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=480198880-891598af-215a-4365-9835-d2a40bfcc567','_blank')" style="width: 165px;margin-bottom: 12px;">
													$1000
												</button>
											</div>
										</div>
									</div>


									<div class="col-md-12" style="background: #ececec; margin-bottom: 40px;">

										<div class="col-md-12" style="margin-bottom: 30px; display: flex; padding-top: 20px;">
											<div class="col-md-5" style=" margin-right: auto; margin-left: auto;padding-bottom: 20px;">
												<form action="https://www.paypal.com/donate" method="post" target="_top" style="text-align: center;">
													<input type="hidden" name="hosted_button_id" value="G5GN5QUU53Y8J" />
													<input type="image" src="assets/images/Paypal.png" border="0" name="submit" title="PayPal - The safer, easier way to pay online!" alt="Donar con el botón PayPal" />
													<img alt="" border="0" src="https://www.paypal.com/es_MX/i/scr/pixel.gif" width="1" height="1" />
													<button class="rosa" style="margin-top: 1rem;width: 165px;margin-bottom: 12px;">
														DONAR
													</button>
												</form>
											</div>
										</div>
									</div>
									<div class="col-md-12" style="background: #ececec; margin-bottom: 40px;">
										<figure style="text-align: center; padding: 1.5rem 0">
											<img src="assets/images/TransferenciasBancarias.png">
										</figure>


										<div class="col-md-12">
											<ul style="padding-bottom: 20px; padding-left: 0px;">
												<li type="none" style="list-style-type: none !important;">
													Tortilla de Maiz Mexicana AC
												</li>
												<li type="none" style="list-style-type: none !important;">
													Banco: Banamex
												</li>
												<li type="none" style="list-style-type: none !important;">
													Cuenta: 6367408
												</li>
												<li type="none" style="list-style-type: none !important;">
													Sucursal: 7010
												</li>
												<li type="none" style="list-style-type: none !important;">
													Clabe: 002180701063674085
												</li>
											</ul>
										</div>
									</div>
									<p class="parrafo">Si quieres hacer una donación por un monto diferente, una donación pro bono, en especie o aclaraciones respecto a tus donaciones puedes ponerte en contacto con nosotros a <span style="font-weight: 700;"> info@tortillademaiz.org</span></p>
								</div>

							</div>
							<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
							<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
							<?php if ($poster_mobile_1 != null) : ?>
								<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px;">
									<div class="add-image" style="margin-top: 0px; margin-bottom: 1em">
										<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
									</div>
								</aside>
							<?php endif; ?>
						</article>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>

<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() - 200);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
		$("#principal_dona").hide();
		$("#principal_videos").hide();
		$("#tarjeta_contacto").hide();
		$("#aside_publicidad_2").hide();
		// $("#aside_articulo_5").hide();
	});
</script>