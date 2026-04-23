<!-- Page Title
		============================================= -->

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

$mostrar_encabezado = false;
$ruta_imagen_encabezado = '';
if((isset($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"]) && isset($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"][0]))) ||
   (isset($SECCIONES["NOSOTROS"]["titulo-nosotros"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros"][0]))))
{
	$mostrar_encabezado = true;
}

if($mostrar_encabezado && isset($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"]) && isset($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"][0])))
{
	$imagen_valor = $SECCIONES["NOSOTROS"]["imagen-nosotros-encabezado"][0];
	$imagen_data = json_decode($imagen_valor, true);
	if($imagen_data && isset($imagen_data['imagen']))
	{
		$ruta_imagen_encabezado = $global_public_repo . '/' . $imagen_data['imagen'];
	}
	else
	{
		$ruta_imagen_encabezado = $global_public_repo . '/' . $imagen_valor;
	}
}

if($mostrar_encabezado):
?>
<section id="page-title" class="page-title-parallax page-title-center page-title-dark include-header" style="background-image: linear-gradient(to top, rgba(3 245 81 / 50%), #39384D), url('<?php echo $ruta_imagen_encabezado; ?>'); background-size: cover; padding: 120px 0;" data-bottom-top="background-position:0px 300px;" data-top-bottom="background-position:0px -300px;">
	<div id="particles-line"></div>
	<div class="container clearfix mt-4">
		<?php if(isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros"][0]))): ?>
		<div class="badge rounded-pill border border-light text-light" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-insignia-nosotros"); ?>>
			<?php echo $SECCIONES["NOSOTROS"]["titulo-insignia-nosotros"][0]; ?>
		</div>
		<?php endif; ?>
		<?php if(isset($SECCIONES["NOSOTROS"]["titulo-nosotros"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros"][0]))): ?>
		<h1 <?php echo obtener_estilo_texto("NOSOTROS", "titulo-nosotros"); ?>>
			<?php echo $SECCIONES["NOSOTROS"]["titulo-nosotros"][0]; ?>
		</h1>
		<?php endif; ?>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#">Inicio</a></li>
			<li class="breadcrumb-item active" aria-current="page">Nosotros</li>
		</ol>
	</div>

</section><!-- #page-title end -->
<?php endif; ?>

<section id="content">

	<div class="content-wrap px-0 pb-0">

		<?php
		$mostrar_quienes_somos = false;
		if((isset($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"][0]))))
		{
			$mostrar_quienes_somos = true;
		}

		if($mostrar_quienes_somos):
		?>
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<?php if(isset($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"][0]))): ?>
					<h2 class="display-4 fw-bold" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-nosotros-quienes-somos"); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-nosotros-quienes-somos"][0]; ?>
					</h2>
					<?php endif; ?>
					<?php if(isset($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"][0]))): ?>
					<p <?php echo obtener_estilo_texto("NOSOTROS", "contenido-nosotros-quienes-somos", 0, true); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["contenido-nosotros-quienes-somos"][0]; ?>
					</p>
					<?php endif; ?>
					<?php if(isset($SECCIONES["NOSOTROS"]["boton-1-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["boton-1-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["boton-1-nosotros-quienes-somos"][0]))): ?>
					<a href="./brochure_Sorteadora_MND_Quality_Services.pdf" target="_blank" class="button button-rounded button-large nott ls0">
						<?php echo $SECCIONES["NOSOTROS"]["boton-1-nosotros-quienes-somos"][0]; ?>
						<i class="icon-download border-0"></i>
					</a>
					<?php endif; ?>
					<?php if(isset($SECCIONES["NOSOTROS"]["boton-2-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["boton-2-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["boton-2-nosotros-quienes-somos"][0]))): ?>
					<a href="./contacto" class="button button-rounded button-large button-light text-dark bg-white border nott ls0">
						<?php echo $SECCIONES["NOSOTROS"]["boton-2-nosotros-quienes-somos"][0]; ?>
					</a>
					<?php endif; ?>
				</div>
				<?php if(isset($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"]) && isset($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"][0]))): ?>
				<div class="col-lg-6 mt-4 mt-lg-0">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["imagen-nosotros-quienes-somos"][0]; ?>" alt="Image">
				</div>
				<?php endif; ?>
			</div>

			<div class="clear line my-6"></div>
		<?php endif; ?>

		<?php
		$mostrar_identidad = false;
		$iconos_identidad_validos = [];
		if((isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"][0]))))
		{
			$mostrar_identidad = true;
		}
		for($i = 1; $i <= 3; $i++)
		{
			$tiene_titulo = isset($SECCIONES["NOSOTROS"]["titulo-icono-".$i."-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-icono-".$i."-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-icono-".$i."-nosotros-identidad"][0]));
			$tiene_contenido = isset($SECCIONES["NOSOTROS"]["contenido-icono-".$i."-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["contenido-icono-".$i."-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-icono-".$i."-nosotros-identidad"][0]));
			if($tiene_titulo || $tiene_contenido)
			{
				$iconos_identidad_validos[] = $i;
			}
		}
		if($mostrar_identidad && count($iconos_identidad_validos) > 0):
		?>
		<div class="container">
			<div class="heading-block border-bottom-0 center">
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"][0]))): ?>
				<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-insignia-nosotros-identidad"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-identidad"][0]; ?>
				</div>
				<?php endif; ?>
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"][0]))): ?>
				<h3 class="nott ls0" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-nosotros-identidad"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["titulo-nosotros-identidad"][0]; ?>
				</h3>
				<?php endif; ?>
			</div>
			<div class="clear"></div>
			<div class="row mt-4 col-mb-50 mb-0">
				<?php if(in_array(1, $iconos_identidad_validos)): ?>
				<div class="col-sm-6 col-lg-4">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-line-check bg-info border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if(isset($SECCIONES["NOSOTROS"]["titulo-icono-1-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-icono-1-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-icono-1-nosotros-identidad"][0]))): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-icono-1-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["titulo-icono-1-nosotros-identidad"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if(isset($SECCIONES["NOSOTROS"]["contenido-icono-1-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["contenido-icono-1-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-icono-1-nosotros-identidad"][0]))): ?>
							<p <?php echo obtener_estilo_texto("NOSOTROS", "contenido-icono-1-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["contenido-icono-1-nosotros-identidad"][0]; ?>
							</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if(in_array(2, $iconos_identidad_validos)): ?>
				<div class="col-sm-6 col-lg-4">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-book-reader bg-primary border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if(isset($SECCIONES["NOSOTROS"]["titulo-icono-2-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-icono-2-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-icono-2-nosotros-identidad"][0]))): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-icono-2-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["titulo-icono-2-nosotros-identidad"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if(isset($SECCIONES["NOSOTROS"]["contenido-icono-2-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["contenido-icono-2-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-icono-2-nosotros-identidad"][0]))): ?>
							<p <?php echo obtener_estilo_texto("NOSOTROS", "contenido-icono-2-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["contenido-icono-2-nosotros-identidad"][0]; ?>
							</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if(in_array(3, $iconos_identidad_validos)): ?>
				<div class="col-sm-6 col-lg-4">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-heart1 bg-danger border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if(isset($SECCIONES["NOSOTROS"]["titulo-icono-3-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["titulo-icono-3-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-icono-3-nosotros-identidad"][0]))): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-icono-3-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["titulo-icono-3-nosotros-identidad"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if(isset($SECCIONES["NOSOTROS"]["contenido-icono-3-nosotros-identidad"]) && isset($SECCIONES["NOSOTROS"]["contenido-icono-3-nosotros-identidad"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-icono-3-nosotros-identidad"][0]))): ?>
							<p <?php echo obtener_estilo_texto("NOSOTROS", "contenido-icono-3-nosotros-identidad"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["contenido-icono-3-nosotros-identidad"][0]; ?>
							</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<div class="clear"></div>

		<!-- Features
				============================================= -->
		<?php
		$mostrar_historia = false;
		$lineas_historia_validas = [];
		if((isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]))) ||
		   (isset($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"][0]))))
		{
			$mostrar_historia = true;
		}
		for($i = 1; $i <= 4; $i++)
		{
			$tiene_fecha = isset($SECCIONES["NOSOTROS"]["fecha-".$i."-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["fecha-".$i."-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["fecha-".$i."-linea-nosotros-historia"][0]));
			$tiene_titulo = isset($SECCIONES["NOSOTROS"]["titulo-".$i."-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-".$i."-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-".$i."-linea-nosotros-historia"][0]));
			$tiene_contenido = isset($SECCIONES["NOSOTROS"]["contenido-".$i."-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-".$i."-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-".$i."-linea-nosotros-historia"][0]));
			if($tiene_fecha || $tiene_titulo || $tiene_contenido)
			{
				$lineas_historia_validas[] = $i;
			}
		}
		if($mostrar_historia || count($lineas_historia_validas) > 0):
		?>
		<div class="section bg-transparent m-0 pt-3 pb-0">
			<div class="container mw-md">

				<?php if((isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]))) ||
						(isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]))) ||
						(isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0])))): ?>
				<div class="heading-block border-bottom-0 center mx-auto" style="max-width: 550px">
					<?php if(isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]))): ?>
					<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-insignia-nosotros-historia"); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-insignia-nosotros-historia"][0]; ?>
					</div>
					<?php endif; ?>
					<?php if(isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]))): ?>
					<h3 class="nott ls0 mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-nosotros-historia"); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-nosotros-historia"][0]; ?>
					</h3>
					<?php endif; ?>
					<?php if(isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]))): ?>
					<p <?php echo obtener_estilo_texto("NOSOTROS", "contenido-nosotros-historia"); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["contenido-nosotros-historia"][0]; ?>
					</p>
					<?php endif; ?>
				</div>
				<?php endif; ?>

				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"][0]))): ?>
				<div class="text-md-center">
					<h3 class="bg-color d-inline-block px-4 py-2 text-white mb-0 rounded-1" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-linea-nosotros-historia"); ?>>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-linea-nosotros-historia"][0]; ?>
					</h3>
				</div>
				<?php endif; ?>
				<?php if(count($lineas_historia_validas) > 0): ?>
				<div class="story-timeline">

					<div class="clear mt-4"></div>
					<?php if(count($lineas_historia_validas) > 1): ?>
					<div class="story-timeline-line"></div>
					<?php endif; ?>
					<?php if(in_array(1, $lineas_historia_validas)): ?>
					<?php
					$tiene_fecha_1 = isset($SECCIONES["NOSOTROS"]["fecha-1-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["fecha-1-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["fecha-1-linea-nosotros-historia"][0]));
					$tiene_titulo_1 = isset($SECCIONES["NOSOTROS"]["titulo-1-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-1-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-1-linea-nosotros-historia"][0]));
					$tiene_contenido_1 = isset($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia"][0]));
					$tipo_1 = isset($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia_TIPO"]) && isset($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia_TIPO"][0]) ? $SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia_TIPO"][0] : "texto";
					$solo_imagen_1 = !$tiene_fecha_1 && !$tiene_titulo_1 && $tiene_contenido_1 && $tipo_1 == "imagen";
					?>
					<div class="row justify-content-md-center">
						<?php if(!$solo_imagen_1): ?>
						<div class="col-md-5 text-md-end">
							<?php if($tiene_fecha_1): ?>
							<h4 class="bg-secondary d-inline-block px-3 py-1 text-white mb-0 rounded-1 mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "fecha-1-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["fecha-1-linea-nosotros-historia"][0]; ?>
							</h4>
							<?php endif; ?>
						</div>
						<?php if(count($lineas_historia_validas) > 1): ?>
						<div class="story-timeline-dots"></div>
						<?php endif; ?>
						<div class="col-md-5">
						<?php else: ?>
						<div class="col-12">
						<?php endif; ?>
							<?php if($tiene_titulo_1): ?>
							<h3 class="mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-1-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["titulo-1-linea-nosotros-historia"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($tiene_contenido_1): ?>
							<?php 
							$contenido_1 = trim($SECCIONES["NOSOTROS"]["contenido-1-linea-nosotros-historia"][0]);
							if($tipo_1 == "imagen") {
								$imagen_data_1 = json_decode($contenido_1, true);
								if(json_last_error() === JSON_ERROR_NONE && $imagen_data_1 && isset($imagen_data_1['imagen']) && !empty($imagen_data_1['imagen'])) {
									echo '<div class="text-center">';
									if(isset($imagen_data_1['link']) && $imagen_data_1['link'] != "") {
										echo '<a href="'.$imagen_data_1['link'].'" target="_blank">';
									}
									echo '<figure>';
									echo '<img alt="'.(isset($imagen_data_1['alt']) ? htmlspecialchars($imagen_data_1['alt']) : '').'" src="'.$global_public_repo.'/'.$imagen_data_1['imagen'].'" class="img-fluid">';
									if(isset($imagen_data_1['texto']) && $imagen_data_1['texto'] != "") {
										echo '<figcaption>'.htmlspecialchars($imagen_data_1['texto']).'</figcaption>';
									}
									echo '</figure>';
									if(isset($imagen_data_1['link']) && $imagen_data_1['link'] != "") {
										echo '</a>';
									}
									echo '</div>';
								} else {
									echo '<div class="text-center">';
									echo '<figure>';
									echo '<img alt="" src="'.$global_public_repo.'/'.$contenido_1.'" class="img-fluid">';
									echo '</figure>';
									echo '</div>';
								}
							} else {
								echo $contenido_1;
							}
							?>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(2, $lineas_historia_validas)): ?>
					<div class="clear my-5"></div>

					<?php
					$tiene_fecha_2 = isset($SECCIONES["NOSOTROS"]["fecha-2-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["fecha-2-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["fecha-2-linea-nosotros-historia"][0]));
					$tiene_titulo_2 = isset($SECCIONES["NOSOTROS"]["titulo-2-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-2-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-2-linea-nosotros-historia"][0]));
					$tiene_contenido_2 = isset($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia"][0]));
					$tipo_2 = isset($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia_TIPO"]) && isset($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia_TIPO"][0]) ? $SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia_TIPO"][0] : "texto";
					$solo_imagen_2 = !$tiene_fecha_2 && !$tiene_titulo_2 && $tiene_contenido_2 && $tipo_2 == "imagen";
					?>
					<div class="row justify-content-md-center">
						<?php if(!$solo_imagen_2): ?>
						<div class="col-md-5 order-md-2">
							<?php if($tiene_fecha_2): ?>
							<h4 class="bg-secondary d-inline-block px-3 py-1 text-white mb-0 rounded-1 mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "fecha-2-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["fecha-2-linea-nosotros-historia"][0]; ?>
							</h4>
							<?php endif; ?>
						</div>
						<?php if(count($lineas_historia_validas) > 1): ?>
						<div class="story-timeline-dots"></div>
						<?php endif; ?>
						<div class="col-md-5 text-md-end">
						<?php else: ?>
						<div class="col-12">
						<?php endif; ?>
							<?php if($tiene_titulo_2): ?>
							<h3 class="mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-2-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["titulo-2-linea-nosotros-historia"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($tiene_contenido_2): ?>
							<?php 
							$contenido_2 = trim($SECCIONES["NOSOTROS"]["contenido-2-linea-nosotros-historia"][0]);
							if($tipo_2 == "imagen") {
								$imagen_data_2 = json_decode($contenido_2, true);
								if(json_last_error() === JSON_ERROR_NONE && $imagen_data_2 && isset($imagen_data_2['imagen']) && !empty($imagen_data_2['imagen'])) {
									echo '<div class="text-center">';
									if(isset($imagen_data_2['link']) && $imagen_data_2['link'] != "") {
										echo '<a href="'.$imagen_data_2['link'].'" target="_blank">';
									}
									echo '<figure>';
									echo '<img alt="'.(isset($imagen_data_2['alt']) ? htmlspecialchars($imagen_data_2['alt']) : '').'" src="'.$global_public_repo.'/'.$imagen_data_2['imagen'].'" class="img-fluid">';
									if(isset($imagen_data_2['texto']) && $imagen_data_2['texto'] != "") {
										echo '<figcaption>'.htmlspecialchars($imagen_data_2['texto']).'</figcaption>';
									}
									echo '</figure>';
									if(isset($imagen_data_2['link']) && $imagen_data_2['link'] != "") {
										echo '</a>';
									}
									echo '</div>';
								} else {
									echo '<div class="text-center">';
									echo '<figure>';
									echo '<img alt="" src="'.$global_public_repo.'/'.$contenido_2.'" class="img-fluid">';
									echo '</figure>';
									echo '</div>';
								}
							} else {
								echo $contenido_2;
							}
							?>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(3, $lineas_historia_validas)): ?>
					<div class="clear my-5"></div>

					<?php
					$tiene_fecha_3 = isset($SECCIONES["NOSOTROS"]["fecha-3-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["fecha-3-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["fecha-3-linea-nosotros-historia"][0]));
					$tiene_titulo_3 = isset($SECCIONES["NOSOTROS"]["titulo-3-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-3-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-3-linea-nosotros-historia"][0]));
					$tiene_contenido_3 = isset($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia"][0]));
					$tipo_3 = isset($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia_TIPO"]) && isset($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia_TIPO"][0]) ? $SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia_TIPO"][0] : "texto";
					$solo_imagen_3 = !$tiene_fecha_3 && !$tiene_titulo_3 && $tiene_contenido_3 && $tipo_3 == "imagen";
					?>
					<div class="row justify-content-md-center">
						<?php if(!$solo_imagen_3): ?>
						<div class="col-md-5 text-md-end">
							<?php if($tiene_fecha_3): ?>
							<h4 class="bg-secondary d-inline-block px-3 py-1 text-white mb-0 rounded-1 mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "fecha-3-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["fecha-3-linea-nosotros-historia"][0]; ?>
							</h4>
							<?php endif; ?>
						</div>
						<?php if(count($lineas_historia_validas) > 1): ?>
						<div class="story-timeline-dots"></div>
						<?php endif; ?>
						<div class="col-md-5">
						<?php else: ?>
						<div class="col-12">
						<?php endif; ?>
							<?php if($tiene_titulo_3): ?>
							<h3 class="mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-3-linea-nosotros-historia"); ?>><span class="counter counter-inherit text-dark"><span data-from="2" data-to="57" data-refresh-interval="10" data-speed="2000">
										<?php echo $SECCIONES["NOSOTROS"]["titulo-3-linea-nosotros-historia"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($tiene_contenido_3): ?>
							<?php 
							$contenido_3 = trim($SECCIONES["NOSOTROS"]["contenido-3-linea-nosotros-historia"][0]);
							if($tipo_3 == "imagen") {
								$imagen_data_3 = json_decode($contenido_3, true);
								if(json_last_error() === JSON_ERROR_NONE && $imagen_data_3 && isset($imagen_data_3['imagen']) && !empty($imagen_data_3['imagen'])) {
									echo '<div class="text-center">';
									if(isset($imagen_data_3['link']) && $imagen_data_3['link'] != "") {
										echo '<a href="'.$imagen_data_3['link'].'" target="_blank">';
									}
									echo '<figure>';
									echo '<img alt="'.(isset($imagen_data_3['alt']) ? htmlspecialchars($imagen_data_3['alt']) : '').'" src="'.$global_public_repo.'/'.$imagen_data_3['imagen'].'" class="img-fluid">';
									if(isset($imagen_data_3['texto']) && $imagen_data_3['texto'] != "") {
										echo '<figcaption>'.htmlspecialchars($imagen_data_3['texto']).'</figcaption>';
									}
									echo '</figure>';
									if(isset($imagen_data_3['link']) && $imagen_data_3['link'] != "") {
										echo '</a>';
									}
									echo '</div>';
								} else {
									echo '<div class="text-center">';
									echo '<figure>';
									echo '<img alt="" src="'.$global_public_repo.'/'.$contenido_3.'" class="img-fluid">';
									echo '</figure>';
									echo '</div>';
								}
							} else {
								echo $contenido_3;
							}
							?>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(4, $lineas_historia_validas)): ?>
					<div class="clear my-5"></div>

					<?php
					$tiene_fecha_4 = isset($SECCIONES["NOSOTROS"]["fecha-4-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["fecha-4-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["fecha-4-linea-nosotros-historia"][0]));
					$tiene_titulo_4 = isset($SECCIONES["NOSOTROS"]["titulo-4-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["titulo-4-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-4-linea-nosotros-historia"][0]));
					$tiene_contenido_4 = isset($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia"]) && isset($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia"][0]));
					$tipo_4 = isset($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia_TIPO"]) && isset($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia_TIPO"][0]) ? $SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia_TIPO"][0] : "texto";
					$solo_imagen_4 = !$tiene_fecha_4 && !$tiene_titulo_4 && $tiene_contenido_4 && $tipo_4 == "imagen";
					?>
					<div class="row justify-content-md-center">
						<?php if(!$solo_imagen_4): ?>
						<div class="col-md-5 order-md-2">
							<?php if($tiene_fecha_4): ?>
							<h4 class="bg-secondary d-inline-block px-3 py-1 text-white mb-0 rounded-1 mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "fecha-4-linea-nosotros-historia"); ?>>
								<?php echo $SECCIONES["NOSOTROS"]["fecha-4-linea-nosotros-historia"][0]; ?>
							</h4>
							<?php endif; ?>
						</div>
						<?php if(count($lineas_historia_validas) > 1): ?>
						<div class="story-timeline-dots"></div>
						<?php endif; ?>
						<div class="col-md-5 text-md-end">
						<?php else: ?>
						<div class="col-12">
						<?php endif; ?>
							<?php if($tiene_titulo_4): ?>
							<h3 class="mb-3" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-4-linea-nosotros-historia"); ?>><span class="counter counter-inherit text-dark"><span data-from="20" data-to="410" data-refresh-interval="10" data-speed="2000">
										<?php echo $SECCIONES["NOSOTROS"]["titulo-4-linea-nosotros-historia"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($tiene_contenido_4): ?>
							<?php 
							$contenido_4 = trim($SECCIONES["NOSOTROS"]["contenido-4-linea-nosotros-historia"][0]);
							if($tipo_4 == "imagen") {
								$imagen_data_4 = json_decode($contenido_4, true);
								if(json_last_error() === JSON_ERROR_NONE && $imagen_data_4 && isset($imagen_data_4['imagen']) && !empty($imagen_data_4['imagen'])) {
									echo '<div class="text-center">';
									if(isset($imagen_data_4['link']) && $imagen_data_4['link'] != "") {
										echo '<a href="'.$imagen_data_4['link'].'" target="_blank">';
									}
									echo '<figure>';
									echo '<img alt="'.(isset($imagen_data_4['alt']) ? htmlspecialchars($imagen_data_4['alt']) : '').'" src="'.$global_public_repo.'/'.$imagen_data_4['imagen'].'" class="img-fluid">';
									if(isset($imagen_data_4['texto']) && $imagen_data_4['texto'] != "") {
										echo '<figcaption>'.htmlspecialchars($imagen_data_4['texto']).'</figcaption>';
									}
									echo '</figure>';
									if(isset($imagen_data_4['link']) && $imagen_data_4['link'] != "") {
										echo '</a>';
									}
									echo '</div>';
								} else {
									echo '<div class="text-center">';
									echo '<figure>';
									echo '<img alt="" src="'.$global_public_repo.'/'.$contenido_4.'" class="img-fluid">';
									echo '</figure>';
									echo '</div>';
								}
							} else {
								echo $contenido_4;
							}
							?>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>

					<div class="clear mt-5"></div>

				</div>
				<?php endif; ?>

			</div>
		</div>
		<?php endif; ?>

		<?php
		$datos_validos = [];
		for($i = 1; $i <= 4; $i++)
		{
			$tiene_titulo = isset($SECCIONES["NOSOTROS"]["titulo-".$i."-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["titulo-".$i."-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-".$i."-nosotros-datos"][0]));
			$tiene_contenido = isset($SECCIONES["NOSOTROS"]["contenido-".$i."-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["contenido-".$i."-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-".$i."-nosotros-datos"][0]));
			if($tiene_titulo || $tiene_contenido)
			{
				$datos_validos[] = $i;
			}
		}

		if(count($datos_validos) > 0):
		?>
		<div class="row col-mb-50 mt-6 pt-6 mx-6 px-6">
			<?php if(in_array(1, $datos_validos)): ?>
			<div class="col-sm-6 col-lg-3 text-center">
				<i class="i-plain i-xlarge mx-auto mb-0 icon-handshake1"></i>
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-1-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["titulo-1-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-1-nosotros-datos"][0]))): ?>
				<div class="counter counter-large" style="color: #1abc9c;" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-1-nosotros-datos"); ?>><span>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-1-nosotros-datos"][0]; ?>
					</span></div>
				<?php endif; ?>
				<?php if(isset($SECCIONES["NOSOTROS"]["contenido-1-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["contenido-1-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-1-nosotros-datos"][0]))): ?>
				<h5 <?php echo obtener_estilo_texto("NOSOTROS", "contenido-1-nosotros-datos"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["contenido-1-nosotros-datos"][0]; ?>
				</h5>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if(in_array(2, $datos_validos)): ?>
			<div class="col-sm-6 col-lg-3 text-center">
				<i class="i-plain i-xlarge mx-auto mb-0 icon-line-cog"></i>
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-2-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["titulo-2-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-2-nosotros-datos"][0]))): ?>
				<div class="counter counter-large" style="color: #e74c3c;" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-2-nosotros-datos"); ?>><span>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-2-nosotros-datos"][0]; ?>
					</span></div>
				<?php endif; ?>
				<?php if(isset($SECCIONES["NOSOTROS"]["contenido-2-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["contenido-2-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-2-nosotros-datos"][0]))): ?>
				<h5 <?php echo obtener_estilo_texto("NOSOTROS", "contenido-2-nosotros-datos"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["contenido-2-nosotros-datos"][0]; ?>
				</h5>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if(in_array(3, $datos_validos)): ?>
			<div class="col-sm-6 col-lg-3 text-center">
				<i class="i-plain i-xlarge mx-auto mb-0 icon-location"></i>
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-3-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["titulo-3-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-3-nosotros-datos"][0]))): ?>
				<div class="counter counter-large" style="color: #3498db;" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-3-nosotros-datos"); ?>><span>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-3-nosotros-datos"][0]; ?>
					</span></div>
				<?php endif; ?>
				<?php if(isset($SECCIONES["NOSOTROS"]["contenido-3-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["contenido-3-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-3-nosotros-datos"][0]))): ?>
				<h5 <?php echo obtener_estilo_texto("NOSOTROS", "contenido-3-nosotros-datos"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["contenido-3-nosotros-datos"][0]; ?>
				</h5>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if(in_array(4, $datos_validos)): ?>
			<div class="col-sm-6 col-lg-3 text-center">
				<i class="i-plain i-xlarge mx-auto mb-0 icon-line2-magnifier"></i>
				<?php if(isset($SECCIONES["NOSOTROS"]["titulo-4-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["titulo-4-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["titulo-4-nosotros-datos"][0]))): ?>
				<div class="counter counter-large" style="color: #9b59b6;" <?php echo obtener_estilo_texto("NOSOTROS", "titulo-4-nosotros-datos"); ?>><span>
						<?php echo $SECCIONES["NOSOTROS"]["titulo-4-nosotros-datos"][0]; ?>
					</span></div>
				<?php endif; ?>
				<?php if(isset($SECCIONES["NOSOTROS"]["contenido-4-nosotros-datos"]) && isset($SECCIONES["NOSOTROS"]["contenido-4-nosotros-datos"][0]) && !empty(trim($SECCIONES["NOSOTROS"]["contenido-4-nosotros-datos"][0]))): ?>
				<h5 <?php echo obtener_estilo_texto("NOSOTROS", "contenido-4-nosotros-datos"); ?>>
					<?php echo $SECCIONES["NOSOTROS"]["contenido-4-nosotros-datos"][0]; ?>
				</h5>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php
		$mostrar_footer = false;
		if((isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]))) ||
		   (isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]))) ||
		   (isset($SECCIONES["INICIO"]["boton-footer-inicio"]) && isset($SECCIONES["INICIO"]["boton-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-footer-inicio"][0]))))
		{
			$mostrar_footer = true;
		}

		if($mostrar_footer):
		?>
		<div class="section mt-5" style="padding: 100px 0; overflow: visible; background: url('demos/seo/images/sections/3.jpg') no-repeat top center; background-size: cover;">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<?php if(isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]))): ?>
					<h5 class="text-uppercase ls1 mb-1">
						<?php echo $SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]; ?>
					</h5>
					<?php endif; ?>
					<?php if(isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]))): ?>
					<h2 class="nott ls0">
						<?php echo $SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]; ?>
					</h2>
					<?php endif; ?>
					<?php
					if(isset($SECCIONES["INICIO"]["boton-footer-inicio"]) && isset($SECCIONES["INICIO"]["boton-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["boton-footer-inicio"][0])))
					{
						$SECCIONES["INICIO"]["boton-footer-inicio"][0] = json_decode($SECCIONES["INICIO"]["boton-footer-inicio"][0], true);
						if(isset($SECCIONES["INICIO"]["boton-footer-inicio"][0]['link']) && isset($SECCIONES["INICIO"]["boton-footer-inicio"][0]['texto']) && !empty(trim($SECCIONES["INICIO"]["boton-footer-inicio"][0]['texto']))):
					?>
					<a href="<?php echo $SECCIONES["INICIO"]["boton-footer-inicio"][0]['link']; ?>" class="button button-large button-rounded nott ms-0 ls0 mt-4">
						<?php echo $SECCIONES["INICIO"]["boton-footer-inicio"][0]['texto']; ?>
					</a>
					<?php
						endif;
					}
					?>
				</div>
			</div>
		</div>
		<?php endif; ?>

	</div>
</section><!-- #content end -->

<style>
	#top-social li .ts-icon i {
		color: #fff;
	}
</style>