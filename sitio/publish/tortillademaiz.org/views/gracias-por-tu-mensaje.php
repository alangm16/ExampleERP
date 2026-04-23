<div class="container-fluid" id='articulo' ng-controller="ver_articulo" ng-init="init();" ng-cloak>
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
			<article class="single-blog" id="HTMLtoPDF" style="margin-right: 0px">
				<div class="post-thumb text-center" style=" margin-left: 0px;">
					<h1 class="text-uppercase titulo p-titulo" style="margin-top: 8px;margin-bottom: 15px; text-align: center; color: #ca115e;">
						¡GRACIAS POR TU MENSAJE!
					</h1>
					<p style="font-weight: 500; font-size: 18px;">
						Tan pronto nos sea posible nos pondremos en contacto contigo.
					</p>
					<a href="." style="color: #fff; background-color: #ca115e; border: none; border-radius: 30px; padding: 0.3rem 2.5rem; font-size: 15px; font-weight: bold; text-transform: uppercase;">Regresar al inicio</a>
					<figure>
						<img src="./assets/images/maiz/gracias.jpg" alt="gracias-por-suscribirte" style="margin-top: 15px; margin-bottom: 15px; width: 70%;">
					</figure>
				</div>
			</article>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() + 10);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>