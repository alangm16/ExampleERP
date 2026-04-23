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
if((isset($SECCIONES["SERVICIOS"]["imagen-encabezado"]) && isset($SECCIONES["SERVICIOS"]["imagen-encabezado"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["imagen-encabezado"][0]))) ||
   (isset($SECCIONES["SERVICIOS"]["titulo-encabezado"]) && isset($SECCIONES["SERVICIOS"]["titulo-encabezado"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-encabezado"][0]))))
{
	$mostrar_encabezado = true;
}

if($mostrar_encabezado):
?>
<section id="page-title" class="page-title-parallax page-title-center page-title-dark include-header" style="background-image: linear-gradient(to top, rgba(3 245 81 / 50%), #39384D), url('<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["imagen-encabezado"][0]; ?>'); background-size: cover; padding: 120px 0;" data-bottom-top="background-position:0px 300px;" data-top-bottom="background-position:0px -300px;">
	<div id="particles-line"></div>
	<div class="container clearfix mt-4">
		<?php if(isset($SECCIONES["SERVICIOS"]["titulo-insignia-encabezado"]) && isset($SECCIONES["SERVICIOS"]["titulo-insignia-encabezado"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-insignia-encabezado"][0]))): ?>
		<div class="badge rounded-pill border border-light text-light" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-insignia-encabezado"); ?>>
			<?php echo $SECCIONES["SERVICIOS"]["titulo-insignia-encabezado"][0]; ?>
		</div>
		<?php endif; ?>
		<?php if(isset($SECCIONES["SERVICIOS"]["titulo-encabezado"]) && isset($SECCIONES["SERVICIOS"]["titulo-encabezado"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-encabezado"][0]))): ?>
		<h1 <?php echo obtener_estilo_texto("SERVICIOS", "titulo-encabezado"); ?>>
			<?php echo $SECCIONES["SERVICIOS"]["titulo-encabezado"][0]; ?>
		</h1>
		<?php endif; ?>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="./inicio">Inicio</a></li>
			<li class="breadcrumb-item active" aria-current="page"><a href="./servicios">Servicios</a></li>
		</ol>
	</div>
</section>
<?php endif; ?>

<section id="content">

	<div class="content-wrap py-0">

		<?php
		$mostrar_eleccion = false;
		if((isset($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"][0]))))
		{
			$mostrar_eleccion = true;
		}

		if($mostrar_eleccion):
		?>
		<div class="container mt-3 mt-md-6">

			<div class="row align-items-center col-mb-50">
				<?php if(isset($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"][0]))): ?>
				<div class="col-md-5">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["imagen-seccion-eleccion"][0]; ?>" alt="">
				</div>
				<?php endif; ?>

				<div class="col-md-7 text-center text-md-start">
					<div class="heading-block border-bottom-0">
						<?php if(isset($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"][0]))): ?>
						<h4 <?php echo obtener_estilo_texto("SERVICIOS", "titulo-seccion-eleccion"); ?>>
							<?php echo $SECCIONES["SERVICIOS"]["titulo-seccion-eleccion"][0]; ?>
						</h4>
						<?php endif; ?>
						<?php if(isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"][0]))): ?>
						<span <?php echo obtener_estilo_texto("SERVICIOS", "subtitulo-seccion-eleccion"); ?>>
							<?php echo $SECCIONES["SERVICIOS"]["subtitulo-seccion-eleccion"][0]; ?>
						</span>
						<?php endif; ?>
					</div>

					<?php if(isset($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"][0]))): ?>
					<p <?php echo obtener_estilo_texto("SERVICIOS", "contenido-1-seccion-eleccion", 0, true); ?>>
						<?php echo $SECCIONES["SERVICIOS"]["contenido-1-seccion-eleccion"][0]; ?>
					</p>
					<?php endif; ?>

					<?php if(isset($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"][0]))): ?>
					<p <?php echo obtener_estilo_texto("SERVICIOS", "contenido-2-seccion-eleccion", 0, true); ?>>
						<?php echo $SECCIONES["SERVICIOS"]["contenido-2-seccion-eleccion"][0]; ?>
					</p>
					<?php endif; ?>

					<?php if(isset($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"]) && isset($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["boton-seccion-eleccion"][0]))): ?>
					<a href="#" class="btn btn-outline-secondary">
						<?php echo $SECCIONES["SERVICIOS"]["boton-seccion-eleccion"][0]; ?>
					</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="line"></div>

		</div>
		<?php endif; ?>

		<?php
		$ofertas_validas = [];
		for($i = 1; $i <= 6; $i++)
		{
			$tiene_titulo = isset($SECCIONES["SERVICIOS"]["titulo-oferta-".$i]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-".$i][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-".$i][0]));
			$tiene_contenido = isset($SECCIONES["SERVICIOS"]["contenido-oferta-".$i]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-".$i][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-".$i][0]));
			if($tiene_titulo || $tiene_contenido)
			{
				$ofertas_validas[] = $i;
			}
		}

		if(count($ofertas_validas) > 0):
		?>
		<div class="section my-0">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<h3 class="nott ls0">LO QUE OFRECEMOS</h3>
				</div>
				<div class="row col-mb-30 align-content-stretch">

					<?php if(in_array(1, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-chalkboard-teacher"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-1"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-1"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-1"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-1"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-1"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-1"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-1"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-1"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-1"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-1"][0]; ?>
										</p>
										<?php endif; ?>
									</div>

								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(2, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-line2-doc"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-2"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-2"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-2"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-2"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-2"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-2"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-2"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-2"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-2"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-2"][0]; ?>
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(3, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-medal"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-3"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-3"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-3"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-3"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-3"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-3"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-3"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-3"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-3"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-3"][0]; ?>
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(4, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-box"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-4"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-4"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-4"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-4"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-4"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-4"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-4"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-4"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-4"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-4"][0]; ?>
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(5, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-car-alt"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-5"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-5"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-5"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-5"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-5"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-5"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-5"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-5"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-5"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-5"][0]; ?>
										</p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<?php if(in_array(6, $ofertas_validas)): ?>
					<div class="col-lg-4 col-md-6 d-flex">
						<div class="card">
							<div class="card-body p-5">
								<div class="feature-box flex-column">
									<div class="fbox-icon mb-3">
										<i class="icon-plus"></i>
									</div>
									<div class="fbox-content">
										<?php if(isset($SECCIONES["SERVICIOS"]["titulo-oferta-6"]) && isset($SECCIONES["SERVICIOS"]["titulo-oferta-6"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-oferta-6"][0]))): ?>
										<h3 class="nott ls0 text-larger" <?php echo obtener_estilo_texto("SERVICIOS", "titulo-oferta-6"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["titulo-oferta-6"][0]; ?>
										</h3>
										<?php endif; ?>
										<?php if(isset($SECCIONES["SERVICIOS"]["contenido-oferta-6"]) && isset($SECCIONES["SERVICIOS"]["contenido-oferta-6"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-oferta-6"][0]))): ?>
										<p class="text-smaller" <?php echo obtener_estilo_texto("SERVICIOS", "contenido-oferta-6"); ?>>
											<?php echo $SECCIONES["SERVICIOS"]["contenido-oferta-6"][0]; ?>
										</p>
										<?php endif; ?>
									</div>

								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

				</div>
			</div>
		</div>
		<?php endif; ?>

		<div class="clear"></div>

		<?php
		$mostrar_logistica = false;
		if((isset($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"]) && isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"][0]))) ||
		   (isset($SECCIONES["SERVICIOS"]["boton-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["boton-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["boton-seccion-logistica"][0]))))
		{
			$mostrar_logistica = true;
		}

		if($mostrar_logistica):
		?>
		<div class="content-wrap container">
			<div class="row align-items-center col-mb-50">
				<?php if(isset($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["imagen-seccion-logistica"][0]))): ?>
				<div class="col-md-5 order-md-last">
					<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["imagen-seccion-logistica"][0]; ?>" alt="">
				</div>
				<?php endif; ?>

				<div class="col-md-7 text-center text-md-start">
					<div class="heading-block border-bottom-0">
						<?php if(isset($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["titulo-seccion-logistica"][0]))): ?>
						<h4 <?php echo obtener_estilo_texto("SERVICIOS", "titulo-seccion-logistica"); ?>>
							<?php echo $SECCIONES["SERVICIOS"]["titulo-seccion-logistica"][0]; ?>
						</h4>
						<?php endif; ?>
						<?php if(isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"][0]))): ?>
						<span <?php echo obtener_estilo_texto("SERVICIOS", "subtitulo-seccion-logistica"); ?>>
							<?php echo $SECCIONES["SERVICIOS"]["subtitulo-seccion-logistica"][0]; ?>
						</span>
						<?php endif; ?>
					</div>

					<?php if(isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-seccion-logistica"][0]))): ?>
					<p <?php echo obtener_estilo_texto("SERVICIOS", "contenido-seccion-logistica", 0, true); ?>>
						<?php echo $SECCIONES["SERVICIOS"]["contenido-seccion-logistica"][0]; ?>
					</p>
					<?php endif; ?>

					<?php if(isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"]) && isset($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"][0]))): ?>
					<p <?php echo obtener_estilo_texto("SERVICIOS", "contenido-seccion-logistica-2", 0, true); ?>>
						<?php echo $SECCIONES["SERVICIOS"]["contenido-seccion-logistica-2"][0]; ?>
					</p>
					<?php endif; ?>

					<?php if(isset($SECCIONES["SERVICIOS"]["boton-seccion-logistica"]) && isset($SECCIONES["SERVICIOS"]["boton-seccion-logistica"][0]) && !empty(trim($SECCIONES["SERVICIOS"]["boton-seccion-logistica"][0]))): ?>
					<a href="./contacto" class="btn btn-outline-secondary">
						<?php echo $SECCIONES["SERVICIOS"]["boton-seccion-logistica"][0] ?>
					</a>
					<?php endif; ?>
				</div>
			</div>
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
		<div class="section mt-0" style="padding: 100px 0; overflow: visible; background: url('demos/seo/images/sections/3.jpg') no-repeat top center; background-size: cover;">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<?php if(isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]))): ?>
					<h5 class="text-uppercase ls1 mb-1" <?php echo obtener_estilo_texto("INICIO", "titulo-1-footer-inicio"); ?>><?php echo $SECCIONES["INICIO"]["titulo-1-footer-inicio"][0]; ?></h5>
					<?php endif; ?>
					<?php if(isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"]) && isset($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]) && !empty(trim($SECCIONES["INICIO"]["titulo-2-footer-inicio"][0]))): ?>
					<h2 class="nott ls0" <?php echo obtener_estilo_texto("INICIO", "titulo-2-footer-inicio"); ?>>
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

<!-- Charts JS
	============================================= -->
<script src="js/chart.js"></script>
<script src="js/chart-utils.js"></script>

<script>
	var randomScalingFactor = function() {
		return Math.round(Math.random() * 100);
	};

	var config = {
		type: 'doughnut',
		data: {
			datasets: [{
				data: [
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
				],
				backgroundColor: [
					window.chartColors.red,
					window.chartColors.orange,
					window.chartColors.yellow,
					window.chartColors.green,
					window.chartColors.blue,
				],
				label: 'Dataset 1'
			}],
			labels: [
				"Red",
				"Orange",
				"Yellow",
				"Green",
				"Blue"
			]
		},
		options: {
			responsive: true,
			legend: {
				display: false,
				position: 'top',
			},
			title: {
				display: false,
				text: 'Doughnut Chart'
			},
			animation: {
				animateScale: true,
				animateRotate: true
			}
		}
	};


	// Radar Chart

	var color = Chart.helpers.color;
	var configRadar = {
		type: 'radar',
		data: {
			labels: [
				["Eating", "Dinner"],
				["Drinking", "Water"], "Sleeping", ["Designing", "Graphics"], "Coding", "Cycling", "Running"
			],
			datasets: [{
				label: "My First dataset",
				backgroundColor: color(window.chartColors.red).alpha(0.2).rgbString(),
				borderColor: window.chartColors.red,
				pointBackgroundColor: window.chartColors.red,
				data: [
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor()
				]
			}, {
				label: "My Second dataset",
				backgroundColor: color(window.chartColors.blue).alpha(0.2).rgbString(),
				borderColor: window.chartColors.blue,
				pointBackgroundColor: window.chartColors.blue,
				data: [
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor(),
					randomScalingFactor()
				]
			}, ]
		},
		options: {
			legend: {
				display: false
			},
			title: {
				display: false
			},
			scale: {
				ticks: {
					beginAtZero: true
				}
			}
		}
	};

	window.onload = function() {
		var ctx = document.getElementById("chart-doughnut").getContext("2d");
		window.myDoughnut = new Chart(ctx, config);
		window.myRadar = new Chart(document.getElementById("chart-radar"), configRadar);
	};
</script>