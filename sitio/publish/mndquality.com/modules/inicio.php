<?php
function obtener_estilo_texto($pagina, $clave, $indice = 0, $justificar = false) {
	global $SECCIONES;
	$estilo = '';
	$tamano = '';
	$color = '';
	
	$clave_tamano = $clave."_TAMANO";
	$clave_color = $clave."_COLOR";
	
	if(isset($SECCIONES[$pagina][$clave_tamano]) && isset($SECCIONES[$pagina][$clave_tamano][$indice]) && !empty(trim($SECCIONES[$pagina][$clave_tamano][$indice]))) {
		$tamano = trim($SECCIONES[$pagina][$clave_tamano][$indice]);
	}
	
	if(isset($SECCIONES[$pagina][$clave_color]) && isset($SECCIONES[$pagina][$clave_color][$indice]) && !empty(trim($SECCIONES[$pagina][$clave_color][$indice]))) {
		$color = trim($SECCIONES[$pagina][$clave_color][$indice]);
	}
	
	if(!empty($tamano) || !empty($color) || $justificar) {
		$estilo = 'style="';
		if(!empty($tamano)) {
			$estilo .= 'font-size: '.$tamano.'px; ';
		}
		if(!empty($color)) {
			$estilo .= 'color: '.$color.'; ';
		}
		if($justificar) {
			$estilo .= 'text-align: justify; ';
		}
		$estilo .= '"';
	}
	
	return $estilo;
}

$INICIO = $SECCIONES["INICIO"];
$articulos_principales = $INICIO["articulo-blog-inicio"];
//var_dump($articulos_principales);
//setlocale(LC_TIME, 'es_MX.UTF-8');
//date_default_timezone_set('America/Mexico_City');
?>
<?php
$mostrar_carrusel_1 = false;
if(isset($SECCIONES["INICIO"]["imagen-carrusel-1"]) && isset($SECCIONES["INICIO"]["imagen-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-carrusel-1"][0])))
{
	$mostrar_carrusel_1 = true;
}

$mostrar_carrusel_2 = false;
if(isset($SECCIONES["INICIO"]["imagen-carrusel-2"]) && isset($SECCIONES["INICIO"]["imagen-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-carrusel-2"][0])))
{
	$mostrar_carrusel_2 = true;
}

if($mostrar_carrusel_1 || $mostrar_carrusel_2):
?>
<ul class="owl-carousel owl-carousel-landing mb-0">
	<?php if($mostrar_carrusel_1): ?>
	<li style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-carrusel-1"][0]; ?>);">
		<div class="text-center">
			<?php if(isset($SECCIONES["INICIO"]["titulo-insignia-carrusel-1"]) && isset($SECCIONES["INICIO"]["titulo-insignia-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-insignia-carrusel-1"][0]))): ?>
			<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("INICIO", "titulo-insignia-carrusel-1"); ?>><?php echo $SECCIONES["INICIO"]["titulo-insignia-carrusel-1"][0]; ?></div>
			<?php endif; ?>
			<?php if(isset($SECCIONES["INICIO"]["titulo-carrusel-1"]) && isset($SECCIONES["INICIO"]["titulo-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-carrusel-1"][0]))): ?>
			<h2 <?php echo obtener_estilo_texto("INICIO", "titulo-carrusel-1"); ?>><?php echo $SECCIONES["INICIO"]["titulo-carrusel-1"][0]; ?></h2>
			<?php endif; ?>
		</div>
		<?php if(isset($SECCIONES["INICIO"]["contenido-carrusel-1"]) && isset($SECCIONES["INICIO"]["contenido-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-carrusel-1"][0]))): ?>
		<p <?php echo obtener_estilo_texto("INICIO", "contenido-carrusel-1"); ?>><?php echo $SECCIONES["INICIO"]["contenido-carrusel-1"][0]; ?></p>
		<?php endif; ?>
		<div>
			<?php if(isset($SECCIONES["INICIO"]["boton-1-imagen-carrusel-1"]) && isset($SECCIONES["INICIO"]["boton-1-imagen-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-1-imagen-carrusel-1"][0]))): ?>
			<a href="./contacto" class="button button-rounded button-large nott ls0">
				<?php echo $SECCIONES["INICIO"]["boton-1-imagen-carrusel-1"][0]; ?>
			</a>
			<?php endif; ?>
			<?php if(isset($SECCIONES["INICIO"]["boton-2-imagen-carrusel-1"]) && isset($SECCIONES["INICIO"]["boton-2-imagen-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-2-imagen-carrusel-1"][0]))): ?>
			<a href="https://repse.stps.gob.mx/app/resultado/QlVmZWhWNW9FK0xDaGdKTkVpV2svVk51czVSQXpxRXdPNys3VlFLd1pQdzd3T1dUOG1RU2lFaDN4RHhtMzZYaA==_JvnBtgmkMV" class="button button-rounded button-large button-light text-dark bg-white border nott ls0" target="_blank">
				<?php echo $SECCIONES["INICIO"]["boton-2-imagen-carrusel-1"][0]; ?>
			</a>
			<?php endif; ?>
		</div>
		<?php if(isset($SECCIONES["INICIO"]["contacto-imagen-carrusel-1"]) && isset($SECCIONES["INICIO"]["contacto-imagen-carrusel-1"][0]) && !empty(trim($SECCIONES["INICIO"]["contacto-imagen-carrusel-1"][0]))): ?>
		<div class="text-center">
			<h4 style="color:#fff" <?php echo obtener_estilo_texto("INICIO", "contacto-imagen-carrusel-1"); ?>><?php echo $SECCIONES["INICIO"]["contacto-imagen-carrusel-1"][0]; ?></h4>
		</div>
		<?php endif; ?>
	</li>
	<?php endif; ?>
	<?php if($mostrar_carrusel_2): ?>
	<li style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-carrusel-2"][0]; ?>);">
		<div class="text-center">
			<?php if(isset($SECCIONES["INICIO"]["titulo-insignia-carrusel-2"]) && isset($SECCIONES["INICIO"]["titulo-insignia-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-insignia-carrusel-2"][0]))): ?>
			<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("INICIO", "titulo-insignia-carrusel-2"); ?>><?php echo $SECCIONES["INICIO"]["titulo-insignia-carrusel-2"][0]; ?></div>
			<?php endif; ?>
			<?php if(isset($SECCIONES["INICIO"]["titulo-carrusel-2"]) && isset($SECCIONES["INICIO"]["titulo-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-carrusel-2"][0]))): ?>
			<h2 <?php echo obtener_estilo_texto("INICIO", "titulo-carrusel-2"); ?>><?php echo $SECCIONES["INICIO"]["titulo-carrusel-2"][0]; ?></h2>
			<?php endif; ?>
		</div>
		<?php if(isset($SECCIONES["INICIO"]["contenido-carrusel-2"]) && isset($SECCIONES["INICIO"]["contenido-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-carrusel-2"][0]))): ?>
		<p <?php echo obtener_estilo_texto("INICIO", "contenido-carrusel-2"); ?>><?php echo $SECCIONES["INICIO"]["contenido-carrusel-2"][0]; ?></p>
		<?php endif; ?>
		<div>
			<?php if(isset($SECCIONES["INICIO"]["boton-1-imagen-carrusel-2"]) && isset($SECCIONES["INICIO"]["boton-1-imagen-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-1-imagen-carrusel-2"][0]))): ?>
			<a href="./contacto" class="button button-rounded button-large nott ls0">
				<?php echo $SECCIONES["INICIO"]["boton-1-imagen-carrusel-2"][0]; ?>
			</a>
			<?php endif; ?>
			<?php if(isset($SECCIONES["INICIO"]["boton-2-imagen-carrusel-2"]) && isset($SECCIONES["INICIO"]["boton-2-imagen-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-2-imagen-carrusel-2"][0]))): ?>
			<a href="https://repse.stps.gob.mx/app/resultado/QlVmZWhWNW9FK0xDaGdKTkVpV2svVk51czVSQXpxRXdPNys3VlFLd1pQdzd3T1dUOG1RU2lFaDN4RHhtMzZYaA==_JvnBtgmkMV" class="button button-rounded button-large button-light text-dark bg-white border nott ls0" target="_blank">
				<?php echo $SECCIONES["INICIO"]["boton-2-imagen-carrusel-2"][0]; ?>
			</a>
			<?php endif; ?>
		</div>
		<?php if(isset($SECCIONES["INICIO"]["contacto-imagen-carrusel-2"]) && isset($SECCIONES["INICIO"]["contacto-imagen-carrusel-2"][0]) && !empty(trim($SECCIONES["INICIO"]["contacto-imagen-carrusel-2"][0]))): ?>
		<div class="text-center">
			<h4 style="color:#fff" <?php echo obtener_estilo_texto("INICIO", "contacto-imagen-carrusel-2"); ?>><?php echo $SECCIONES["INICIO"]["contacto-imagen-carrusel-2"][0]; ?> </h4>
		</div>
		<?php endif; ?>
	</li>
	<?php endif; ?>
</ul>
<?php endif; ?>

<?php
$mostrar_promocion = false;
if((isset($SECCIONES["INICIO"]["titulo-seccion-promocion"]) && isset($SECCIONES["INICIO"]["titulo-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-seccion-promocion"][0]))) ||
   (isset($SECCIONES["INICIO"]["contenido-seccion-promocion"]) && isset($SECCIONES["INICIO"]["contenido-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-seccion-promocion"][0]))) ||
   (isset($SECCIONES["INICIO"]["boton-seccion-promocion"]) && isset($SECCIONES["INICIO"]["boton-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-seccion-promocion"][0]))))
{
	$mostrar_promocion = true;
}

if($mostrar_promocion):
?>
<div class="promo-light promo-full promo-border p-5 mb-5">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-12 col-lg">
				<?php if(isset($SECCIONES["INICIO"]["titulo-seccion-promocion"]) && isset($SECCIONES["INICIO"]["titulo-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-seccion-promocion"][0]))): ?>
				<h3 <?php echo obtener_estilo_texto("INICIO", "titulo-seccion-promocion"); ?>><?php echo $SECCIONES["INICIO"]["titulo-seccion-promocion"][0]; ?></h3>
				<?php endif; ?>
				<?php if(isset($SECCIONES["INICIO"]["contenido-seccion-promocion"]) && isset($SECCIONES["INICIO"]["contenido-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-seccion-promocion"][0]))): ?>
				<span <?php echo obtener_estilo_texto("INICIO", "contenido-seccion-promocion"); ?>><?php echo $SECCIONES["INICIO"]["contenido-seccion-promocion"][0]; ?></span>
				<?php endif; ?>
			</div>
			<?php if(isset($SECCIONES["INICIO"]["boton-seccion-promocion"]) && isset($SECCIONES["INICIO"]["boton-seccion-promocion"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-seccion-promocion"][0]))): ?>
			<div class="col-12 col-lg-auto mt-4 mt-lg-0">
				<a href="./contacto" class="button button-reveal button-large button-circle text-end m-0"><i class="icon-angle-right"></i><span><?php echo $SECCIONES["INICIO"]["boton-seccion-promocion"][0]; ?></span></a>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php endif; ?>

<?php
$mostrar_nosotros = false;
if((isset($SECCIONES["INICIO"]["titulo-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["titulo-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-seccion-nosotros"][0]))) ||
   (isset($SECCIONES["INICIO"]["contenido-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["contenido-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-seccion-nosotros"][0]))) ||
   (isset($SECCIONES["INICIO"]["imagen-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["imagen-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-seccion-nosotros"][0]))))
{
	$mostrar_nosotros = true;
}

if($mostrar_nosotros):
?>
<section>
	<div class="content-wrap px-0 pb-0">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<?php if(isset($SECCIONES["INICIO"]["titulo-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["titulo-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-seccion-nosotros"][0]))): ?>
					<h2 class="display-6 fw-bold" <?php echo obtener_estilo_texto("INICIO", "titulo-seccion-nosotros"); ?>><?php echo $SECCIONES["INICIO"]["titulo-seccion-nosotros"][0]; ?></h2>
					<?php endif; ?>
					<?php if(isset($SECCIONES["INICIO"]["contenido-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["contenido-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["contenido-seccion-nosotros"][0]))): ?>
					<p <?php echo obtener_estilo_texto("INICIO", "contenido-seccion-nosotros", 0, true); ?>>
						<?php echo $SECCIONES["INICIO"]["contenido-seccion-nosotros"][0]; ?>
					</p>
					<?php endif; ?>
					<?php if(isset($SECCIONES["INICIO"]["mensaje-boton-1-nosotros"]) && isset($SECCIONES["INICIO"]["mensaje-boton-1-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["mensaje-boton-1-nosotros"][0]))): ?>
					<a href="./brochure_Sorteadora_MND_Quality_Services.pdf" target="_blank" class="button button-rounded button-large nott ls0">
						<?php echo $SECCIONES["INICIO"]["mensaje-boton-1-nosotros"][0]; ?>
						<i class="icon-download border-0"></i>
					</a>
					<?php endif; ?>
					<?php if(isset($SECCIONES["INICIO"]["mensaje-boton-2-nosotros"]) && isset($SECCIONES["INICIO"]["mensaje-boton-2-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["mensaje-boton-2-nosotros"][0]))): ?>
					<a href="./contacto" class="button button-rounded button-large button-light text-dark bg-white border nott ls0">
						<?php echo $SECCIONES["INICIO"]["mensaje-boton-2-nosotros"][0]; ?>
					</a>
					<?php endif; ?>
				</div>
				<?php if(isset($SECCIONES["INICIO"]["imagen-seccion-nosotros"]) && isset($SECCIONES["INICIO"]["imagen-seccion-nosotros"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-seccion-nosotros"][0]))): ?>
				<div class="col-lg-6 mt-4 mt-lg-0">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-seccion-nosotros"][0]; ?>" alt="Image">
				</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<section id="content">
	<div class="content-wrap py-0">
		<div class="section my-0 py-0">
			<div class="container">

				<?php
				$mostrar_servicios = false;
				if(isset($SECCIONES["INICIO"]["titulo-seccion-servicios"]) && isset($SECCIONES["INICIO"]["titulo-seccion-servicios"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-seccion-servicios"][0])))
				{
					$mostrar_servicios = true;
				}

				$servicios_validos = [];
				for($i = 1; $i <= 8; $i++)
				{
					$tiene_imagen = isset($SECCIONES["INICIO"]["imagen-servicios-".$i]) && isset($SECCIONES["INICIO"]["imagen-servicios-".$i][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-".$i][0]));
					$tiene_titulo = isset($SECCIONES["INICIO"]["titulo-servicios-".$i]) && isset($SECCIONES["INICIO"]["titulo-servicios-".$i][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-".$i][0]));
					if($tiene_imagen || $tiene_titulo)
					{
						$servicios_validos[] = $i;
					}
				}

				if($mostrar_servicios && count($servicios_validos) > 0):
				?>
				<div class="section topmargin mb-0 border-bottom-0">
					<div class="container clearfix">
						<div class="heading-block center m-0">
							<h3 <?php echo obtener_estilo_texto("INICIO", "titulo-seccion-servicios"); ?>><?php echo $SECCIONES["INICIO"]["titulo-seccion-servicios"][0]; ?></h3>
						</div>
					</div>
				</div>

				<!-- Portfolio Items
						============================================= -->
				<div id="portfolio" class="portfolio row grid-container g-0" data-layout="fitRows">

					<?php if(in_array(1, $servicios_validos)): ?>
					<!-- Portfolio Item: Start -->
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-media pf-icons">
						<!-- Grid Inner: Start -->
						<div class="grid-inner">
							<!-- Image: Start -->
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-1"]) && isset($SECCIONES["INICIO"]["imagen-servicios-1"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-1"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-1"][0]; ?>" alt="Open Imagination">
								</a>
								<!-- Overlay: Start -->
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="images/portfolio/full/1.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="image" title="Image"><i class="icon-line-plus"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
								<!-- Overlay: End -->
							</div>
							<!-- Image: End -->
							<?php endif; ?>
							<!-- Decription: Start -->
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-1"]) && isset($SECCIONES["INICIO"]["titulo-servicios-1"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-1"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-1"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-1"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-1"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-1"]) && isset($SECCIONES["INICIO"]["titulo-servicios-1"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-1"][0]))): ?>
								<h3><a href="portfolio-single.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-1"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-1"][0]; ?>
									</a></h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-1"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-1"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-1"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-1"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-1"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
							<!-- Description: Start -->
						</div>
						<!-- Grid Inner: End -->
					</article>
					<!-- Portfolio Item: End -->
					<?php endif; ?>

					<?php if(in_array(2, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-illustrations">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-2"]) && isset($SECCIONES["INICIO"]["imagen-servicios-2"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-2"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-2"][0]; ?>" alt="Locked Steel Gate">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="images/portfolio/full/2.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="image" title="Image"><i class="icon-line-plus"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-2"]) && isset($SECCIONES["INICIO"]["titulo-servicios-2"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-2"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-2"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-2"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-2"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-2"]) && isset($SECCIONES["INICIO"]["titulo-servicios-2"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-2"][0]))): ?>
								<h3>
									<a href="portfolio-single.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-2"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-2"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-2"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-2"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-2"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-2"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-2"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(3, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-graphics pf-uielements">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-3"]) && isset($SECCIONES["INICIO"]["imagen-servicios-3"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-3"][0]))): ?>
							<div class="portfolio-image">
								<a href="#">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-3"][0]; ?>" alt="Mac Sunglasses">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="../../89396394.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="iframe"><i class="icon-line-play"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-3"]) && isset($SECCIONES["INICIO"]["titulo-servicios-3"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-3"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-3"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-3"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-3"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-3"]) && isset($SECCIONES["INICIO"]["titulo-servicios-3"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-3"][0]))): ?>
								<h3>
									<a href="portfolio-single-video.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-3"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-3"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-3"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-3"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-3"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-3"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-3"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(4, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-uielements pf-media">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-4"]) && isset($SECCIONES["INICIO"]["imagen-servicios-4"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-4"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-4"][0]; ?>" alt="Console Activity">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="images/portfolio/full/5.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="image" title="Image"><i class="icon-line-plus"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-4"]) && isset($SECCIONES["INICIO"]["titulo-servicios-4"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-4"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-4"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-4"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-4"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-4"]) && isset($SECCIONES["INICIO"]["titulo-servicios-4"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-4"][0]))): ?>
								<h3>
									<a href="portfolio-single.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-4"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-4"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-4"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-4"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-4"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-4"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-4"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(5, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-uielements pf-icons">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-5"]) && isset($SECCIONES["INICIO"]["imagen-servicios-5"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-5"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single-video.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-5"][0]; ?>" alt="Backpack Contents">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="../../watch-1.html?v=kuceVNBTJio" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="iframe"><i class="icon-line-play"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-5"]) && isset($SECCIONES["INICIO"]["titulo-servicios-5"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-5"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-5"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-5"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-5"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-5"]) && isset($SECCIONES["INICIO"]["titulo-servicios-5"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-5"][0]))): ?>
								<h3>
									<a href="portfolio-single-video.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-5"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-5"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-5"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-5"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-5"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-5"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-5"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(6, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-graphics">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-6"]) && isset($SECCIONES["INICIO"]["imagen-servicios-6"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-6"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-6"][0]; ?>" alt="Sunset Bulb Glow">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="images/portfolio/full/8.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="image" title="Image"><i class="icon-line-plus"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-6"]) && isset($SECCIONES["INICIO"]["titulo-servicios-6"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-6"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-6"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-6"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-6"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-6"]) && isset($SECCIONES["INICIO"]["titulo-servicios-6"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-6"][0]))): ?>
								<h3>
									<a href="portfolio-single.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-6"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-6"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-6"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-6"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-6"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-6"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-6"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(7, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-graphics pf-media pf-uielements">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-7"]) && isset($SECCIONES["INICIO"]["imagen-servicios-7"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-7"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single-video.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-7"][0]; ?>" alt="Study Table">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="../../91973305.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="iframe"><i class="icon-line-play"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-7"]) && isset($SECCIONES["INICIO"]["titulo-servicios-7"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-7"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-7"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-7"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-7"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-7"]) && isset($SECCIONES["INICIO"]["titulo-servicios-7"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-7"][0]))): ?>
								<h3>
									<a href="portfolio-single-video.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-7"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-7"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-7"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-7"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-7"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-7"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-7"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

					<?php if(in_array(8, $servicios_validos)): ?>
					<article class="portfolio-item col-lg-3 col-md-4 col-sm-6 col-12 pf-media pf-icons">
						<div class="grid-inner">
							<?php if(isset($SECCIONES["INICIO"]["imagen-servicios-8"]) && isset($SECCIONES["INICIO"]["imagen-servicios-8"][0]) && !empty(trim($SECCIONES["INICIO"]["imagen-servicios-8"][0]))): ?>
							<div class="portfolio-image">
								<a href="portfolio-single.html">
									<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-servicios-8"][0]; ?>" alt="Workspace Stuff">
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a href="images/portfolio/full/11.jpg" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-lightbox="image" title="Image"><i class="icon-line-plus"></i></a>
										<a href="portfolio-single.html" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-line-ellipsis"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<?php endif; ?>
							<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-8"]) && isset($SECCIONES["INICIO"]["titulo-servicios-8"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-8"][0])) || 
									(isset($SECCIONES["INICIO"]["descripcion-servicios-8"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-8"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-8"][0])))): ?>
							<div class="portfolio-desc">
								<?php if(isset($SECCIONES["INICIO"]["titulo-servicios-8"]) && isset($SECCIONES["INICIO"]["titulo-servicios-8"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-servicios-8"][0]))): ?>
								<h3>
									<a href="portfolio-single.html" <?php echo obtener_estilo_texto("INICIO", "titulo-servicios-8"); ?>>
										<?php echo $SECCIONES["INICIO"]["titulo-servicios-8"][0]; ?>
									</a>
								</h3>
								<?php endif; ?>
								<?php if(isset($SECCIONES["INICIO"]["descripcion-servicios-8"]) && isset($SECCIONES["INICIO"]["descripcion-servicios-8"][0]) && !empty(trim($SECCIONES["INICIO"]["descripcion-servicios-8"][0]))): ?>
								<span>
									<a href="#" <?php echo obtener_estilo_texto("INICIO", "descripcion-servicios-8"); ?>>
										<?php echo $SECCIONES["INICIO"]["descripcion-servicios-8"][0]; ?>
									</a>
								</span>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</article>
					<?php endif; ?>

				</div><!-- #portfolio end -->
			</div>
		</div>
		<?php endif; ?>

		<?php
		$mostrar_clientes = false;
		$logos_clientes_validos = [];
		if(isset($SECCIONES["INICIO"]["titulo-clientes-inicio"]) && isset($SECCIONES["INICIO"]["titulo-clientes-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-clientes-inicio"][0])))
		{
			$mostrar_clientes = true;
		}
		for($i = 1; $i <= 24; $i++)
		{
			if(isset($SECCIONES["INICIO"]["logo-carrusel-clientes-".$i]) && isset($SECCIONES["INICIO"]["logo-carrusel-clientes-".$i][0]) && !empty(trim($SECCIONES["INICIO"]["logo-carrusel-clientes-".$i][0])))
			{
				$logos_clientes_validos[] = $i;
			}
		}
		if($mostrar_clientes && count($logos_clientes_validos) > 0):
		?>
		<div class="section bg-transparent mt-6 border-bottom">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<h3 class="nott ls0" <?php echo obtener_estilo_texto("INICIO", "titulo-clientes-inicio"); ?>>
						<?php echo $SECCIONES["INICIO"]["titulo-clientes-inicio"][0]; ?>
					</h3>
				</div>
				<div id="oc-clients" class="owl-carousel owl-carousel-clients image-carousel carousel-widget" data-margin="100" data-loop="true" data-autoplay="5000" data-nav="false" data-pagi="false" data-items-xs="2" data-items-sm="3" data-items-md="4" data-items-lg="5" data-items-xl="6">
					<?php for($i = 1; $i <= 24; $i++): ?>
						<?php if(in_array($i, $logos_clientes_validos)): ?>
						<div class="oc-item"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["logo-carrusel-clientes-".$i][0]; ?>" alt="Brands"></a></div>
						<?php endif; ?>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<?php endif; ?>

		<div class="container clearfix">
			<div class="row align-items-center col-mb-50">
				<div class="col-md-4 center">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-repse"][0]; ?>" alt="">
				</div>

				<div class="col-md-8 text-center text-md-start">
					<div class="heading-block border-bottom-0">
						<h3 <?php echo obtener_estilo_texto("INICIO", "titulo-seccion-repse"); ?>>
							<?php echo $SECCIONES["INICIO"]["titulo-seccion-repse"][0]; ?>
						</h3>
					</div>
					<p <?php echo obtener_estilo_texto("INICIO", "contenido-seccion-repse"); ?>>
						<?php echo $SECCIONES["INICIO"]["contenido-seccion-repse"][0]; ?>
					</p>
				</div>
			</div>
		</div>

		<?php
		$articulo1 = null;
		$articulo2 = null;
		$articulo3 = null;

		if(isset($articulos_principales) && is_array($articulos_principales) && count($articulos_principales) > 0)
		{
			if(isset($articulos_principales[0]) && isset($ARTICULOS->{$articulos_principales[0]}) && $ARTICULOS->{$articulos_principales[0]} != null)
			{
				$articulo1 = $ARTICULOS->{$articulos_principales[0]};
			}
			if(isset($articulos_principales[1]) && isset($ARTICULOS->{$articulos_principales[1]}) && $ARTICULOS->{$articulos_principales[1]} != null)
			{
				$articulo2 = $ARTICULOS->{$articulos_principales[1]};
			}
			if(isset($articulos_principales[2]) && isset($ARTICULOS->{$articulos_principales[2]}) && $ARTICULOS->{$articulos_principales[2]} != null)
			{
				$articulo3 = $ARTICULOS->{$articulos_principales[2]};
			}
		}

		$mostrar_encabezado_blog = false;
		if(isset($SECCIONES["INICIO"]["titulo-seccion-blog-inicio"]) && isset($SECCIONES["INICIO"]["titulo-seccion-blog-inicio"][0]) && !empty($SECCIONES["INICIO"]["titulo-seccion-blog-inicio"][0]))
		{
			$mostrar_encabezado_blog = true;
		}

		if($mostrar_encabezado_blog):
		?>
		<div class="container py-4 pt-5 mt-5 content" style="background: #FFF; z-index: 10;">
			<div class="heading-block border-bottom-0 center">
				<?php if(isset($SECCIONES["INICIO"]["titulo-insignia-blog-inicio"]) && isset($SECCIONES["INICIO"]["titulo-insignia-blog-inicio"][0]) && !empty($SECCIONES["INICIO"]["titulo-insignia-blog-inicio"][0])): ?>
				<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("INICIO", "titulo-insignia-blog-inicio"); ?>>
					<?php echo $SECCIONES["INICIO"]["titulo-insignia-blog-inicio"][0]; ?>
				</div>
				<?php endif; ?>
				<h3 class="nott ls0" <?php echo obtener_estilo_texto("INICIO", "titulo-seccion-blog-inicio"); ?>>
					<?php echo $SECCIONES["INICIO"]["titulo-seccion-blog-inicio"][0]; ?>
				</h3>
			</div>

			<?php if($articulo1 != null || $articulo2 != null || $articulo3 != null): ?>
			<div class="row mt-5 clearfix">
				<?php if($articulo1 != null): ?>
				<div class="col-md-4">
					<article class="entry">
						<div class="entry-image mb-3">
							<a href="<?php echo $ref_rel . 'articulo/' . $articulo1->PERMALINK; ?>"><img src='<?php echo "$global_public_repo/$articulo1->IMAGEN"; ?>' alt="Image 3"></a>
						</div>
						<div class="entry-title">
							<h3><a href="<?php echo $ref_rel . 'articulo/' . $articulo1->PERMALINK; ?>"><?php echo $articulo1->TITULO_ARTICULO; ?></a></h3>
						</div>
						<div class="entry-meta">
							<ul>
								<li><i class="icon-line2-user"></i><a href=""><?php echo $articulo1->AUTOR_ARTICULO; ?></a></li>
								<li><i class="icon-calendar-times1"></i><a href="#"><?php echo date("d/m/Y", strtotime($articulo1->FECHA_CREACION)); ?></a></li>
							</ul>
						</div>
						<div class="entry-content clearfix">
							<p><?php echo $articulo1->RESUMEN; ?></p>
						</div>
					</article>
				</div>
				<?php endif; ?>
				<?php if($articulo2 != null): ?>
				<div class="col-md-4">
					<article class="entry">
						<div class="entry-image mb-3">
							<a href="<?php echo $ref_rel . 'articulo/' . $articulo2->PERMALINK; ?>"><img src='<?php echo "$global_public_repo/$articulo2->IMAGEN"; ?>' alt="Image 3"></a>
						</div>
						<div class="entry-title">
							<h3><a href="<?php echo $ref_rel . 'articulo/' . $articulo2->PERMALINK; ?>"><?php echo $articulo2->TITULO_ARTICULO; ?></a></h3>
						</div>
						<div class="entry-meta">
							<ul>
								<li><i class="icon-line2-user"></i><a href="#"><?php echo $articulo2->AUTOR_ARTICULO; ?></a></li>
								<li><i class="icon-calendar-times1"></i><a href="#"><?php echo date("d/m/Y", strtotime($articulo2->FECHA_CREACION)); ?></a></li>
							</ul>
						</div>
						<div class="entry-content clearfix">
							<p><?php echo $articulo2->RESUMEN; ?></p>
						</div>
					</article>
				</div>
				<?php endif; ?>
				<?php if($articulo3 != null): ?>
				<div class="col-md-4">
					<article class="entry">
						<div class="entry-image mb-3">
							<a href="<?php echo $ref_rel . 'articulo/' . $articulo3->PERMALINK; ?>"><img src='<?php echo "$global_public_repo/$articulo3->IMAGEN"; ?>' alt="Image 3"></a>
						</div>
						<div class="entry-title">
							<h3><a href="<?php echo $ref_rel . 'articulo/' . $articulo3->PERMALINK; ?>"><?php echo $articulo3->TITULO_ARTICULO; ?></a></h3>
						</div>
						<div class="entry-meta">
							<ul>
								<li><i class="icon-line2-user"></i><a href="#"><?php echo $articulo3->AUTOR_ARTICULO; ?></a></li>
								<li><i class="icon-calendar-times1"></i><a href="#"><?php echo date("d/m/Y", strtotime($articulo3->FECHA_CREACION)); ?></a></li>
							</ul>
						</div>
						<div class="entry-content clearfix">
							<p><?php echo $articulo3->RESUMEN; ?></p>
						</div>
					</article>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<div class="section mt-5" style="padding: 100px 0; overflow: visible; background: url('demos/seo/images/sections/3.jpg') no-repeat top center; background-size: cover;">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<h5 class="text-uppercase ls1 mb-1" <?php echo obtener_estilo_texto("INICIO", "titulo-1-footer-inicio"); ?>>
						<?php echo $SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]; ?>
					</h5>
					<h2 class="nott ls0" <?php echo obtener_estilo_texto("INICIO", "titulo-2-footer-inicio"); ?>>
						<?php echo $SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]; ?>
					</h2>
					<?php
						$SECCIONES["INICIO"]["boton-footer-inicio"][0] = json_decode($SECCIONES["INICIO"]["boton-footer-inicio"][0], true);
					?>
					<a href="<?php echo $SECCIONES["INICIO"]["boton-footer-inicio"][0]['link']; ?>" class="button button-large button-rounded nott ms-0 ls0 mt-4">
						<?php echo $SECCIONES["INICIO"]["boton-footer-inicio"][0]['texto']; ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>