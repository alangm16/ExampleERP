<div class="container-fluid" id='articulo' ng-controller="ver_articulo" ng-init="init();" ng-cloak>
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
			<article class="single-blog" id="HTMLtoPDF" style="margin-right: 0px;" >  
				<div class="post-thumb text-center" style=" margin-left: 0px;">
					<h1 class="text-uppercase titulo p-titulo" style="margin-top: 30px;margin-bottom: 60px; text-align: center; color:#3c3c3b; font-size:21px !important; line-height:normal;">
						¡GRACIAS POR REGISTRARTE!
					</h1>
					<p style="font-weight: 100; font-size: 21px;  margin:auto;" class="gracias-por-regis">
						En breve nos pondremos en contacto contigo para completar tu participación
					</p>
					
					<figure style="margin-top: 40px;">
						<img src="./assets/images/directorio/directorio.png" alt="gracias-por-suscribirte" style="margin-top: 18px; margin-bottom: 15px; width: 40%;">
					</figure>
				</div>
			</article>
		</div>
	</div>
</div>


<script type="text/javascript">
	
	$( window ).load(function() {
	  $("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() + 10);
	  if ($(window).width() > 768) {
	  	$("#sidebar_special").show();
	  }
	});


</script>