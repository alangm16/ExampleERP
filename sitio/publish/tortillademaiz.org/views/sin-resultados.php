<script type="text/javascript">
	<?php
	$busqueda = $_REQUEST["b"];
	echo "var global_busqueda = '" . $busqueda . "'; ";
	$categoria = $_REQUEST["cat"];
	echo "var global_categoria = '" . $categoria . "'; ";
	$ubicacion = $_REQUEST["ubi"];
	echo "var global_ubicacion = '" . $ubicacion . "'; ";
	?>
</script>

<div class="kotha-default-content" id="articulo" ng-controller="sin-resultados_controller" ng-init="init();">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9 height_div">
				<div style="text-align: center;" class="single-blog" ng-cloak>
					<p style="font-family: 'Lato'; font-weight: bolder; font-size: 15pt; color: black;">No encontramos resultados para tu búsqueda: "{{busqueda}}"</p>
					<p style="margin-top:2em; font-family: Fuente1; font-size: 15pt; color: #000"> Categoría: {{categoria}} </p>
					<p style="margin-top:1em; font-family: Fuente1; font-size: 15pt; color: #000"> Ubicación: {{ubicacion}}</p>
					<p style="margin-top:2.5em; font-family: Fuente2; font-weight: bolder; font-size: 15pt; color: black;"> Sugerencias: </p>
					<ul class="list-sugerencias">
						<li>Prueba con otra palabra de búsqueda</li>
						<li>Prueba utilizando palabras más generales</li>
						<li>Amplía la region geográfica de tu búsqueda</li>
					</ul>
					<button style="margin-bottom: 30px;" class="rosa" onclick="location.href='<?php ?>directoriodelmaiz';"> Regresar al buscador</button> <!-- echo $ref_rel; -->
					<!--
						Para la location
						location.href='<?php //echo $ref_rel; 
										?>dona';
					-->
					<div style="width: 98%;">
						<center>
							<p style="font-family: Fuente1; font-weight: bold; font-size: 18pt;" class="e">Otras categorías:</p>
						</center>
						<div class="row blogContainer">
							<div class="col-sm-6 col-md-4 col-lg-3">
								<div class="card-categoria">
									<div class="card-header">
										<p class="b card-title">Alimentos de maíz</p>
									</div>
									<a href="./?view=directorio-resultados&b=&cat=Alimentos+y+bebidas+de+ma%C3%ADz"><img src="./assets/images/maiz/Asset_Alimentos de maíz.png"></a>
								</div>
							</div>
							<div class="col-sm-6 col-md-4 col-lg-3">
								<div class="card-categoria">
									<div class="card-header">
										<p class="b card-title">Bebidas de maíz</p>
									</div>
									<a href="./?view=directorio-resultados&b=&cat=10"><img src="./assets/images/maiz/Asset_Bebidas de maíz.png"></a>
								</div>
							</div>
							<div class="col-sm-6 col-md-4 col-lg-3">
								<div class="card-categoria">
									<div class="card-header">
										<p class="b card-title">Cocina tradicional</p>
									</div>
									<a href="./?view=directorio-resultados&b=&cat=Cocina+tradicional+y+contemporánea"><img src="./assets/images/maiz/Asset_Cocina tradicional.png"></a>
								</div>
							</div>
							<div class="col-sm-6 col-md-4 col-lg-3">
								<div class="card-categoria">
									<div class="card-header">
										<p class="b card-title">Tortillerías</p>
									</div>
									<a href="../?view=directorio-resultados&b=&cat=Tortillerías"><img src="./assets/images/maiz/AssetTortillerías.png"></a>
								</div>
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="blogContainer" ng-cloak>
						<div class="col-md-3 design tarjeta-principal" ng-repeat="articulo in obj_articulos" style="padding-right: 5px; padding-left: 10px;">

							<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
								<div class="post-thumb">
									<a href="<?php echo $ref_rel; ?>articulo/{{articulo.PERMALINK}}">
										<img ng-src="<?php echo $global_public_repo ?>/{{articulo.IMAGEN}}" alt="" id="img_single_post">
									</a>
								</div>
								<div class="post-content" style="padding:25px;">
									<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
										<a href="<?php echo $ref_rel; ?>articulo/{{articulo.PERMALINK}}" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">{{ articulo.TITULO_ARTICULO | uppercase }}</a>
									</div>
									<div class="entry-content" style="margin-top: 20px;">
										<p class="interlineado_ch" style="font-size:14px;">
											{{ articulo.RESUMEN }}
										</p>
									</div>
									<div class="post-meta text-center">
										<ul class="list-inline author-meta">
											<li class="author">Por <a href="#"> {{ articulo.AUTOR_ARTICULO}} </a></li>
											<li class="date"> el {{articulo.FECHA_CREACION | parseDate | date : "dd-MM-yyyy"}} </li>
										</ul>
									</div>
								</div>
							</article>


						</div>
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
		$("#sidebar_special").css("margin-bottom", $("body").height() - $(".height_div").height() - 100);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>