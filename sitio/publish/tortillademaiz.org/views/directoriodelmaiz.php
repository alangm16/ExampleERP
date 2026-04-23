<?php
$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
		"token: " . $token . " \r\n"
	]
];
$context = stream_context_create($opts);

$reponse = file_get_contents($global_apiserver . '/public/directorio-maiz/categorias_subcategorias/' . http_build_query($data), false, $context);
$subcategorias = json_decode($reponse, true)["data"];
$reponse = file_get_contents($global_apiserver . '/public/directorio-maiz/ubicaciones_n1_n2/' . http_build_query($data), false, $context);
$estados = json_decode($reponse, true)["data"];
$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
$poster_directorio = json_decode($get_publicidad_poster)->data;
//var_dump($subcategorias);
?>

<script type="text/javascript">
	<?php
	$busqueda = $_REQUEST["b"];
	echo "var global_busqueda = '" . $busqueda . "'; ";
	?>
</script>

<div class="container-fluid main-content" id='articulo' ng-controller="directorio_buscar">
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
			<div class="single-blog">
				<div class="row">
					<div class="post-content" style="padding-top: 3px; padding-left: 15px;padding-right: 15px; padding-bottom:5px;">
						<div class="col-md-12 text-center contenedor-block">
							<img class="img-articulo" style="height: unset; width: 220px; line-height: 10;" src="assets/images/directorio/directorio3.png" />
							<!-- <h3 style=" font-weight: bold; color: #575757; margin-top: 10px; padding: 5px; text-align: center;">ENCUENTRA PRODUCTOS Y SERVICIOS EN NUESTRO DIRECTORIO DEL MAÍZ</h3> -->
							<h3 class="titulo__logo" style="font-size: 16px; font-weight: bold; color: #575757; margin: 10px auto; text-align: center; line-height: 1.2; width: 275px;">ENCUENTRA PRODUCTOS Y SERVICIOS DE MAÍZ CERCA DE TI EN ESTE DIRECTORIO DEL MAÍZ</h3>
							<!-- <p style="font-size: 17px; font-weight: bold; color: #ca115e; padding: 5px 15px; text-align: center; padding-bottom: 10px; line-height: 1;">Selecciona la categoría o ubicación de tu interés para contactar a proyectos del sector maíz</p> -->
							<p class="titulo__logo titulo__logo-parrafo" style="font-size: 13pt; font-weight: 700; color: #ca115e; text-align: center; line-height: 1; margin: 0 auto;">Selecciona la categoría o ubicación de tu interés para contactar a proyectos del sector maíz</p>
						</div>
					</div>
				</div>
				<?php $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad); ?>
				<?php $poster_mobile_1 = json_decode($get_publicidad_mobile)->data; ?>
				<div class="post-content directorio">
					<div class="form-group col-md-12 col-lg-12 contact_div">
						<form action="<?php echo $ref_rel; ?>" method="GET" id="form-directorio-busqueda">
							<div class="col-xs-12 col-sm-6 col-md-3">
								<input type="hidden" name="view" value="directorio-resultados">
								<input class="form-control" placeholder="Búsqueda" name="b" value="">
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3" id="container-select-categoria">
								<select id="selectCategoria" class="form-control selectpicker" data-dropup-auto="false" title="Categoría" data-size="10" name="cat" style="padding-left: 15px;border-radius: 2px;">
									<!-- <option selected disabled>Categoría</option> -->
									<?php
									foreach ($subcategorias as $key => $value) {
										echo '<option style="font-weight: bold;color: #ca115e;">' . $value["NOMBRE_CATEGORIA_N1"] . '</option>';
										foreach ($value["SUBCATEGORIAS"] as $key2 => $value2) {
											echo '<option style="font-weight: bold;color: #000 !important;" value="' . $value2["NOMBRE_CATEGORIA_N2"] . '">&nbsp;&nbsp;&nbsp;&nbsp;' . $value2["NOMBRE_CATEGORIA_N2"] . '</option>';
										}
									}
									?>
								</select>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3">
								<select id="selectPais" class="form-control selectpicker" data-dropup-auto="false" title="Ubicación" data-size="10" name="ubi" style="padding-left: 8px;border-radius: 2px">
									<!-- <option selected disabled>Ubicación</option> -->
									<?php
									foreach ($estados as $key => $value) {
										echo '<option style="font-weight: bold;color: #ca115e;">' . $value["NOMBRE_UBICACION_N1"] . '</option>';
										foreach ($value["ESTADOS"] as $key2 => $value2) {
											echo '<option style="font-weight: bold;color: #000 !important;" value="' . $value2["NOMBRE_UBICACION_N2"] . '">&nbsp;&nbsp;&nbsp;&nbsp;' . $value2["NOMBRE_UBICACION_N2"] . '</option>';
										}
									}
									?>
								</select>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3">
								<button type="submit" class="rosa rosa-directorio-buscar">Buscar</button> <!-- id="boton_anviar_contacto"  -->
							</div>
						</form>
						<br>
						<?php if ($poster_mobile_1 != null) : ?>
							<aside class="widget add-widget text-center publicidad-mobile" style="padding: 5px; margin-left: 5px;">
								<div class="add-image " style="margin-top: 0px; margin-bottom: 1em">
									<a href="" ng-click="redireccionar('<?php echo $poster_mobile_1->LINK; ?>', '<?php echo $poster_mobile_1->ID; ?>');"><img src="<?php echo $global_public_repo . "/" . $poster_mobile_1->IMAGEN; ?>" alt=""></a>
								</div>
							</aside>
						<?php endif; ?>
						<aside class="widget add-widget text-center dead-300" id="publicidad-banner">
							<div class="directorio add-image">
								<a href="" ng-click="redireccionar('<?php echo $poster_directorio->LINK; ?>', '<?php echo $poster_directorio->ID; ?>');">
									<img src="<?php echo $global_public_repo . "/" . $poster_directorio->IMAGEN; ?>" alt="" class="publicidad-movil" style="height: auto; width: 85%;">
								</a>
							</div>
						</aside>


						<div class="row text-center" style="background: white; margin-top: 5px;">
							<h3 style="padding-top: 20px; margin-bottom: 35px;">FORMA PARTE DEL DIRECTORIO DEL MAÍZ</h3>
							<div class="row" style="text-align: center; padding-left: 0px;">
								<a class="btn boton-semblanza" id="btn-informes" href="./directorio-unete" target="_blank">Informes aquí</a>
								<br>
								<div class="single-instagram" style="display: inline;">
									<a href="#">
										<img src="assets/images/directorio/rostros-maiz.png" alt="" style="width: 50%;">
									</a>
								</div>
							</div>
						</div>
						<div class="entry-content" style="margin-top: 50px;text-align: center;color: black;">
							<p>
								Este directorio es posible gracias a la participación de emprendedores y promotores del maiz, y el apoyo de las siguientes empresas e intituciones:
							</p>

						</div>
						<div class="row text-center">
							<a href="http://www.frd.org.mx/" target="_blank">
								<img class="img-articulo" style="height: auto;margin-top: 10px;width: 240px ;display: inline;" src="./assets/images/nosotros/logo-donde.png">
								<img src='<?php echo $ref_rel; ?>assets/images/logo-completo-blanco-fdorosa(nuevo).jpg' id="img_central" style="height: auto;margin-top: 10px;width: 140px;display: inline;">
							</a>

						</div>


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
			</div>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(window).load(function() {
		$("#sidebar_special").css("margin-bottom", 10);
		if ($(window).width() > 768) {
			$("#sidebar_special").show();
		}
	});
</script>