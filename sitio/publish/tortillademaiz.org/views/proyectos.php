<?php
$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
$poster = json_decode($get_publicidad_poster)->data;
?>


<script type="text/javascript">
	<?php
	$id_proyecto = $_REQUEST["art"];

	echo "var id_proyecto = '" . $id_proyecto . "'; ";
	$categoria = $_REQUEST["cat"];
	echo "var global_categoria = '" . $categoria . "'; ";
	$ubicacion = $_REQUEST["ubi"];
	echo "var global_ubicacion = '" . $ubicacion . "'; ";
	?>
</script>

<style>
	.datos-contacto p {
		display: grid;
		grid-template-columns: 20px 1fr;
	}
</style>


<div class="container-fluid" id='articulo' ng-controller="ver_proyecto" ng-init="init();" ng-cloak>
	<div class="row">
		<div class="col-lg-9 col-sm-9 col-md-9 height_div" style="padding: 0">
			<article class="single-blog" id="HTMLtoPDF" style="margin-right: 0px">
				<?php if ($id_proyecto != null) : ?>
					<div class="post-thumb" style=" margin-left: 0px;">
						<div style="width: fit-content;background-color: #f0f0f0;">
							<h2 class="links-proyecto" style="position: relative;padding: 14px; font-size: 18px; font-weight: bold; font-family: Fuente1 ;">
								<a>
									<a href="../?view=directorio-resultados&cat={{articuloCatUbi.NOMBRE_CATEGORIA_N1}}">
										{{ articuloCatUbi.NOMBRE_CATEGORIA_N1 }}
									</a>
									>
									<a href="../?view=directorio-resultados&ubi={{ articuloCatUbi.NOMBRE_UBICACION_N2 ? articuloCatUbi.NOMBRE_UBICACION_N2 : articuloCatUbi.NOMBRE_UBICACION_N1 }}">
										{{ articuloCatUbi.NOMBRE_UBICACION_N2 ? articuloCatUbi.NOMBRE_UBICACION_N2 : articuloCatUbi.NOMBRE_UBICACION_N1 }}
									</a>
									>
									<text id="id-proyecto" key="<?php echo $PROYECTO->ID ?>" style="color: #6e6c6c;" style="font-family: Fuente2"><?php echo $PROYECTO->NOMBRE_PROYECTO; ?></text>
							</h2>
						</div>
						<br>
						<!-- INICIO DE CARRUSEL -->
						<div class="row">
							<div id="imagen" class="col-xs-11 col-sm-9 col-lg-4 proyectos-carrusel" style="height: 240px;margin-left: 20px;">
								<div>
									<img id="img-proyecto" src="<?= $global_public_repo . '/' . $PROYECTO->IMAGEN_PRINCIPAL; ?>" class="img-articulo" style="height: 200px;margin-top: 6px">
								</div>
								<div ng-repeat="imagen in imagenes">
									<img id="img-proyecto" ng-src="<?= $global_public_repo . '/foto_proyecto/' ?>{{imagen.IMAGEN}}" class="img-articulo" style="height: 200px;margin-top: 6px">
								</div>
							</div>
							<!-- FIN DE CARRUSEL -->
							<!-- INICIO DE DESCRIPCION DE PROYECTO -->
							<div id="descripcion" class="col-xs-11 col-lg-7" style="background-color: #f0f0f0; margin-left: 20px;">
								<br><br>
								<h1 style="margin-top: 10px; font-family: Fuente1; line-height: 16px; font-weight: bold; font-size: 20px;"><?php echo $PROYECTO->NOMBRE_PROYECTO ?></h1>
								<br>

								<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="b"><b>Descripción:</b></p>
								<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><?php echo $PROYECTO->DESCRIPCION_PROYECTO ?></p>
								<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="b" style="margin-top: 15px; "><b>Productos y Servicios:</b></p>
								<h2 style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><?php echo $PROYECTO->PRODUCTOS_SERVICIOS ?></h2>
								<?php if ($PROYECTO->HORARIOS != "") : ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="b"><b>Horario:</b></p>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><?php echo $PROYECTO->HORARIOS ?></p>
								<?php endif; ?>
							</div>
							<!-- FIN DE DESCRIPCION PROYECTO -->
						</div>
						<br>
					</div>
					<!-- FIN DE THUMB -->

					<!-- inicio de tarjeta info y mapa -->
					<div class="row">
						<!-- INICIO MAPA -->
						<div id="google_map" class="col-xs-12 col-sm-12 col-lg-4 directorio-google" style=" min-height:380px; background-color: #f0f0f0;margin-left: 20px;">
							<center>
								<p><?php echo $PROYECTO->MAPA_GOOGLE; ?></p>
								<?php if ($PROYECTO->DIRECCION_COMPLETA != "") : ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="c"><i style="color: #ca115e;" class="fa fa-map-marker"></i>&nbsp;&nbsp;<?php echo $PROYECTO->DIRECCION_COMPLETA; ?></p>
								<?php endif; ?>
							</center>
						</div>
						<!-- FIN MAPA -->
						<!-- INICIO DE TARJETA DE INFO -->

						<div class="col-xs-9 col-lg-7" id="ubicacion">
							<br><br>
							<div class="col-lg-6 datos-contacto" style="padding-right: 0px;">
								<?php if ($PROYECTO->DIRECCION_COMPLETA != "") : ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="c" id="proyecto-direccion"><i style="color: #ca115e;" class="fa fa-map-marker"></i>&nbsp;&nbsp;<?php echo $PROYECTO->DIRECCION_COMPLETA; ?></p>
								<?php endif; ?>
								<?php if ($PROYECTO->TELEFONO != "") : ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><i style="color: #ca115e;" class="fa fa-phone"></i><a href="tel:<?php echo $PROYECTO->TELEFONO; ?>">&nbsp;&nbsp;<?php echo substr($PROYECTO->TELEFONO, 0, 3) . " " . substr($PROYECTO->TELEFONO, 3, 3) . " " . substr($PROYECTO->TELEFONO, 6); ?></a></p>
								<?php endif; ?>
								<?php if ($PROYECTO->FACEBOOK != "") : ?>
									<?php $facebook = $PROYECTO->FACEBOOK_TEXTO ? $PROYECTO->FACEBOOK_TEXTO : explode("/", $PROYECTO->FACEBOOK)[3] ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a">
										<i style="color: #ca115e;" class="fa fa-facebook-official"></i>
										<a href="<?php echo $PROYECTO->FACEBOOK; ?>" target="_blank">
											&nbsp;&nbsp;<?php echo $facebook; ?>
										</a>
									</p>
								<?php endif; ?>
								<?php if ($PROYECTO->INSTAGRAM != "") : ?>
									<?php $instagram = $PROYECTO->INSTAGRAM_TEXTO ? $PROYECTO->INSTAGRAM_TEXTO : explode("/", $PROYECTO->INSTAGRAM)[3] ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a">
										<i style="color: #ca115e;" class="fa fa-instagram"></i>
										<a href="<?php echo $PROYECTO->INSTAGRAM; ?>" target="_blank">
											&nbsp;&nbsp;<?php echo $instagram; ?>
										</a>
									</p>
								<?php endif; ?>
								<?php if ($PROYECTO->EMAIL != "") : ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><i style="color: #ca115e;" class="fa fa-envelope-o"></i><a href="mailto:<?php echo $PROYECTO->EMAIL; ?>">&nbsp;&nbsp;<?php echo $PROYECTO->EMAIL; ?></a></p>
								<?php endif; ?>
								<?php if ($PROYECTO->WEBSITE != "") : ?>
									<?php $webpage = $PROYECTO->WEBSITE;
									$pos = strpos($PROYECTO->WEBSITE, 'http'); ?>
									<p style="font-family: Fuente1; font-weight: normal; font-size: 16px;" class="a"><i style="color: #ca115e;" class="fa fa-globe"></i>
										<a href="<?php if ($pos !== 0) {
														echo "https://" . $PROYECTO->WEBSITE;
													} else {
														echo $PROYECTO->WEBSITE;
													} ?>" target="_blank" style="text-decoration: none;">
											&nbsp;&nbsp;<?php echo $PROYECTO->WEBSITE; ?>
										</a>
									</p>
								<?php endif; ?>

							</div>
							<div class="col-lg-6 tbl-proyecto">


								<?php
								if ($PROYECTO->TIPO_MAIZ) {
								?>
									<figure>
										<img src="../assets/images/directorio/Mazorca.png" class="gmail-i" style="width: auto;height: 30px;margin-left: 6px;margin-right: 6px;">
										<label style="font-family: Fuente1; font-weight: bold; font-size: 15px;" class="d">Maíz criollo o nativo</label>
									</figure>
								<?php
								}
								if ($PROYECTO->ENTREGAS_DOMICILIO) {
								?>
									<figure>
										<img src="../assets/images/directorio/Moto.png" class="gmail-i" style="width: auto;height: 30px;margin-left: 6px;margin-right: 6px;">
										<label style="font-family: Fuente1;  font-weight: bold; font-size: 15px;" class="d">Servicio a domicilio</label>
									</figure>
								<?php
								}
								if ($PROYECTO->ENVIOS) {
								?>
									<figure>
										<img src="../assets/images/directorio/camion.png" class="gmail-i" style="width: auto;height: 30px;margin-left: 6px;margin-right: 6px; ">
										<label style="font-family: Fuente1;  font-weight: bold; font-size: 15px;" class="d">Envíos nacionales</label>
									</figure>
								<?php
								}
								?>

							</div>
						</div>

						<br>
						<br>
					</div>
					<!-- INICIO TARJETA REDES SOCIALES Y BOTONES DONA -->
					<div class="post-content">
						<div class="row">
							<!-- INICIO MAPA -->
							<div id="google_map" class="col-xs-12 col-sm-12 col-lg-4 directorio-google-2" style="background-color: #f0f0f0;margin-left: 20px; margin-top: -100px;">
								<center>
									<p><?php echo $PROYECTO->MAPA_GOOGLE; ?></p>
								</center>
							</div>
							<!-- FIN MAPA -->
						</div>
						<div class="post-meta col-md-12 col-sm-12" style="padding: 0px; border-top: solid 0px; display: flex; margin-bottom: 10px;">
							<div class="col-md-11 col-sm-11" style="padding: 0px;margin-left: auto; margin-right: auto;" id="seccion-comparte">
								<div class="col-md-2 col-xs-4">
									<h3 id="text">Comparte</h3>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4">
									<a class="btn" href="https://www.facebook.com/sharer.php?u=<?php echo urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>" target="_blank"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/facebook-gris.png" class="gmail-i" style="margin-top: 10px; width: 30px;"></a>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4">
									<a href='mailto:?subject=Artículo: <?php echo $ARTICULO->TITULO_ARTICULO; ?>&body=<?php echo $ARTICULO->RESUMEN . '<br><br>' . urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/gmail-gris.png" class="gmail-i" style="margin-top: 10px; width: 30px;"></a>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4">
									<a class="btn" href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]); ?>" target="_blank"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/twitter-gris.png" class="gmail-i" style="margin-top: 10px; width: 30px;"></a>
								</div>
								<?php
								$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
								$whatsapp_link = urlencode($actual_link);
								?>
								<div class="col-lg-1 col-md-2 col-xs-4">
									<a href="whatsapp://send?text=<?php echo $whatsapp_link; ?>" data-action='share/whatsapp/share' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/whatsapp-gris.png" class="gmail-i" style="margin-top: 10px; width: 30px;"></a>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4">
									<a href="fb-messenger://share?link=<?php echo $whatsapp_link; ?>" data-action='share/whatsapp/share' class="btn"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/messenger-gris.png" class="gmail-i" style="margin-top: 10px; width: 30px;"></a>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4 boton_escritorio" style="margin-top: 12px;">
									<form>
										<input type="button" class="rosa-full rosa-full-regresar" value="Regresar" onclick="history.back()">
									</form>
								</div>
								<div class="col-lg-1 col-md-2 col-xs-4 boton_escritorio" style="margin-top: 12px; width: 30px; padding-left: 35px;">
									<!-- <button id="button_dona" class="rosa" onclick="location.href='../directoriodelmaiz';" style="display: inline-block;margin-right: 25px;width: 175px; height: 30px;"> Directorio del maíz -->
									<button class="rosa-full rosa-full-directorio" onclick="location.href='../directoriodelmaiz';">Directorio del maíz</button>
								</div>
							</div>
						</div>
						<center>
							<div style="grid-auto-columns: auto;">
								<div class="deslinde" class="x" style="font-family: Fuente1; font-weight: normal; font-size: 16px;">
									<p style="margin: 0;">Cada anunciante es responsable de ofrecer sus productos de forma ética y honesta. <a href="../contacto" style="font-weight: bold;">Reporta aquí</a> cualquier anomalía</p>
								</div>
							</div>
							<div class="boton_movil" style="margin-top: 35px;">
								<form>
									<input type="button" class="rosa-regresar-busqueda" value="Regresar a la búsqueda" onclick="history.back()">
								</form>
							</div>

							<div class="boton_movil" style="text-align: center; margin-top: 12px; width: 250px; height: 30px; margin-bottom: 30px; border-radius: 20px; font-size: 17px;padding-bottom: 30px; align-items: center;">
								<!-- <button id="button_dona" class="rosa" onclick="location.href='../directoriodelmaiz';" style="width: 250px; height: 30px; margin-bottom: 30px; border-radius: 20px; font-size: 17px;padding-bottom: 30px;color: white;"> Directorio del maíz </button>-->
								<button class="rosa-directorio-busqueda" onclick="location.href='../directoriodelmaiz';">Directorio del maíz</button>
							</div>
						</center>
						<div class="post-meta col-md-12 col-sm-12" style="padding: 0px; border-top: solid 0px; display: flex; margin-bottom: 30px;">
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
											<a href="../?view=directorio-resultados&b=&cat=Alimentos+y+bebidas+de+ma%C3%ADz"><img src="../assets/images/maiz/Asset_Alimentos de maíz.png"></a>
										</div>
									</div>
									<div class="col-sm-6 col-md-4 col-lg-3">
										<div class="card-categoria">
											<div class="card-header">
												<p class="b card-title">Bebidas de maíz</p>
											</div>
											<a href="../?view=directorio-resultados&b=&cat=Bebidas+tradicionales"><img src="../assets/images/maiz/Asset_Bebidas de maíz.png"></a>
										</div>
									</div>
									<div class="col-sm-6 col-md-4 col-lg-3">
										<div class="card-categoria">
											<div class="card-header">
												<p class="b card-title">Cocina tradicional</p>
											</div>
											<a href="../?view=directorio-resultados&b=&cat=Cocina+tradicional+y+contemporánea"><img src="../assets/images/maiz/Asset_Cocina tradicional.png"></a>
										</div>
									</div>
									<div class="col-sm-6 col-md-4 col-lg-3">
										<div class="card-categoria">
											<div class="card-header">
												<p class="b card-title">Tortillerías</p>
											</div>
											<a href="../?view=directorio-resultados&b=&cat=Tortillerías"><img src="../assets/images/maiz/AssetTortillerías.png"></a>
										</div>
									</div>
								</div>


								<aside class="widget add-widget text-center dead-300" id="publicidad-banner pt-3">
									<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">
										<a href="" ng-click="redireccionar('<?php echo $poster->LINK; ?>', '<?php echo $poster->ID; ?>');">
											<img src="<?php echo $global_public_repo . "/" . $poster->IMAGEN; ?>" alt="" class="publicidad-movil" style="height: auto; width: 85%;">
										</a>
									</div>
								</aside>
								<br>
								<div class="row text-center" style="background: white; margin-top: 5px;">
									<h3 style="font-size: 19px; padding-top: 20px">FORMA PARTE DEL DIRECTORIO DEL MAÍZ</h3>
									<div class="row" style="text-align: center; padding-left: 0px;">
										<a class="btn boton-semblanza" id="btn-informes" href="../articulo/directorio-del-maiz" target="_blank" style="width: auto; padding: 0.5rem 1.5rem; margin: 10px auto 20px auto ; border-radius: 20px; font-size: 15px; color: white;">Informes aquí</a>
										<br>
										<div class="single-instagram" style="display: inline;">
											<a href="#">
												<img src="../assets/images/directorio/rostros-maiz.png" style="width: 50%;" alt="">
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
			</article>
		</div>
	</div>
</div>

<?php endif; ?>





<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", 10);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>