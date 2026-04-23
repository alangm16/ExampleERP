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

$has_header_imagen = isset($SECCIONES["TECNOLOGIA"]["imagen-encabezado-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["imagen-encabezado-tecnologia"][0]);
$has_header_insignia = isset($SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia"][0]);
$has_header_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-seccion-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-seccion-tecnologia"][0]);
$has_header_content = ($has_header_insignia || $has_header_titulo);
?>

<?php if($has_header_imagen): ?>
<section id="page-title" class="page-title-parallax page-title-center page-title-dark include-header" style="background-image: linear-gradient(to top, rgba(3 245 81 / 50%), #39384D), url('<?php echo $global_public_repo . '/' . $SECCIONES["TECNOLOGIA"]["imagen-encabezado-tecnologia"][0]; ?>'); background-size: cover; padding: 120px 0;" data-bottom-top="background-position:0px 300px;" data-top-bottom="background-position:0px -300px;">
	<div id="particles-line"></div>

	<?php if($has_header_content): ?>
	<div class="container clearfix mt-4">
		<?php if($has_header_insignia): ?>
		<div class="badge rounded-pill border border-light text-light" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-insignia-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia"][0]; ?></div>
		<?php endif; ?>
		<?php if($has_header_titulo): ?>
		<h1 <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-seccion-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-seccion-tecnologia"][0]; ?></h1>
		<?php endif; ?>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="./inicio">Inicio</a></li>
			<li class="breadcrumb-item active"><a href="./tecnologìa">Tecnologia</a></li>
		</ol>
	</div>
	<?php endif; ?>

</section>
<?php endif; ?>

<section id="content">

	<div class="content-wrap py-0 overflow-visible">

		<?php
		$has_desc_insignia = isset($SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia-desc"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia-desc"][0]);
		$has_desc_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-descripcion-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-descripcion-tecnologia"][0]);
		$has_desc_texto = isset($SECCIONES["TECNOLOGIA"]["texto-descripcion-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["texto-descripcion-tecnologia"][0]);
		$has_desc_boton = isset($SECCIONES["TECNOLOGIA"]["boton-descripcion-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["boton-descripcion-tecnologia"][0]);
		$desc_boton_data = $has_desc_boton ? json_decode($SECCIONES["TECNOLOGIA"]["boton-descripcion-tecnologia"][0], true) : null;
		$has_desc_boton_link = $desc_boton_data && isset($desc_boton_data["link"]) && !empty($desc_boton_data["link"]);
		$has_desc_boton_texto = $desc_boton_data && isset($desc_boton_data["texto"]) && !empty($desc_boton_data["texto"]);
		$show_desc = ($has_desc_titulo || $has_desc_texto || ($has_desc_boton_link && $has_desc_boton_texto));
		?>

		<?php if($show_desc): ?>
		<div class="card mx-auto mw-md border-0 shadow rounded-4 card-seo-about mb-5 mb-lg-0">
			<div class="card-body p-5">
				<div class="row align-items-center">
					<div class="col-12">
						<div class="heading-block border-bottom-0 mb-0">
							<?php if($has_desc_insignia): ?>
							<div class="badge rounded-pill badge-default" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-insignia-tecnologia-desc"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-insignia-tecnologia-desc"][0]; ?></div>
							<?php endif; ?>
							<?php if($has_desc_titulo): ?>
							<h3 class="nott ls0 mb-3" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-descripcion-tecnologia"); ?>>
								<?php echo $SECCIONES["TECNOLOGIA"]["titulo-descripcion-tecnologia"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($has_desc_texto): ?>
							<p <?php echo obtener_estilo_texto("TECNOLOGIA", "texto-descripcion-tecnologia", 0, true); ?>>
								<?php echo $SECCIONES["TECNOLOGIA"]["texto-descripcion-tecnologia"][0]; ?>
							</p>
							<?php endif; ?>
							<?php if($has_desc_boton_link && $has_desc_boton_texto): ?>
							<a href="<?php echo $desc_boton_data["link"]; ?>" class="button button-rounded text-capitalize m-0 ls0"><?php echo $desc_boton_data["texto"]; ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php endif; ?>

		<?php
		$has_ventajas_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-ventajas-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-ventajas-tecnologia"][0]);
		$has_ventaja_1_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-ventajas-1-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-ventajas-1-tecnologia"][0]);
		$has_ventaja_1_texto = isset($SECCIONES["TECNOLOGIA"]["texto-ventajas-1-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["texto-ventajas-1-tecnologia"][0]);
		$show_ventaja_1 = ($has_ventaja_1_titulo || $has_ventaja_1_texto);
		$has_ventaja_2_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-ventajas-2-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-ventajas-2-tecnologia"][0]);
		$has_ventaja_2_texto = isset($SECCIONES["TECNOLOGIA"]["texto-ventajas-2-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["texto-ventajas-2-tecnologia"][0]);
		$show_ventaja_2 = ($has_ventaja_2_titulo || $has_ventaja_2_texto);
		$has_ventaja_3_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-ventajas-3-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-ventajas-3-tecnologia"][0]);
		$has_ventaja_3_texto = isset($SECCIONES["TECNOLOGIA"]["texto-ventajas-3-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["texto-ventajas-3-tecnologia"][0]);
		$show_ventaja_3 = ($has_ventaja_3_titulo || $has_ventaja_3_texto);
		$has_ventaja_4_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-ventajas-4-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-ventajas-4-tecnologia"][0]);
		$has_ventaja_4_texto = isset($SECCIONES["TECNOLOGIA"]["texto-ventajas-4-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["texto-ventajas-4-tecnologia"][0]);
		$show_ventaja_4 = ($has_ventaja_4_titulo || $has_ventaja_4_texto);
		$show_ventajas = ($has_ventajas_titulo || $show_ventaja_1 || $show_ventaja_2 || $show_ventaja_3 || $show_ventaja_4);
		?>

		<?php if($show_ventajas): ?>
		<div class="container">

			<?php if($has_ventajas_titulo): ?>
			<div class="heading-block border-bottom-0 center">
				<h3 class="nott ls0" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-ventajas-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-ventajas-tecnologia"][0]; ?></h3>
			</div>
			<?php endif; ?>
			<div class="clear"></div>
			<?php if($show_ventaja_1 || $show_ventaja_2 || $show_ventaja_3 || $show_ventaja_4): ?>
			<div class="row mt-4 col-mb-50 mb-0">
				<?php if($show_ventaja_1): ?>
				<div class="col-sm-6 col-lg-3">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-time bg-dark border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if($has_ventaja_1_titulo): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-ventajas-1-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-ventajas-1-tecnologia"][0]; ?></h3>
							<?php endif; ?>
							<?php if($has_ventaja_1_texto): ?>
							<p <?php echo obtener_estilo_texto("TECNOLOGIA", "texto-ventajas-1-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["texto-ventajas-1-tecnologia"][0]; ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if($show_ventaja_2): ?>
				<div class="col-sm-6 col-lg-3">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-line-paper bg-dark border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if($has_ventaja_2_titulo): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-ventajas-2-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-ventajas-2-tecnologia"][0]; ?></h3>
							<?php endif; ?>
							<?php if($has_ventaja_2_texto): ?>
							<p <?php echo obtener_estilo_texto("TECNOLOGIA", "texto-ventajas-2-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["texto-ventajas-2-tecnologia"][0]; ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if($show_ventaja_3): ?>
				<div class="col-sm-6 col-lg-3">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-line2-docs bg-info border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if($has_ventaja_3_titulo): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-ventajas-3-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-ventajas-3-tecnologia"][0]; ?></h3>
							<?php endif; ?>
							<?php if($has_ventaja_3_texto): ?>
							<p <?php echo obtener_estilo_texto("TECNOLOGIA", "texto-ventajas-3-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["texto-ventajas-3-tecnologia"][0]; ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if($show_ventaja_4): ?>
				<div class="col-sm-6 col-lg-3">
					<div class="feature-box">
						<div class="fbox-icon mb-4">
							<a href="#"><i class="icon-dashboard bg-info border-0"></i></a>
						</div>
						<div class="fbox-content">
							<?php if($has_ventaja_4_titulo): ?>
							<h3 class="nott" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-ventajas-4-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-ventajas-4-tecnologia"][0]; ?></h3>
							<?php endif; ?>
							<?php if($has_ventaja_4_texto): ?>
							<p <?php echo obtener_estilo_texto("TECNOLOGIA", "texto-ventajas-4-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["texto-ventajas-4-tecnologia"][0]; ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<div class="clear"></div>

		<?php
		$has_specs_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-especificaciones-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-especificaciones-tecnologia"][0]);
		$has_specs_subtitulo = isset($SECCIONES["TECNOLOGIA"]["subtitulo-especificaciones-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["subtitulo-especificaciones-tecnologia"][0]);
		$show_specs = ($has_specs_titulo || $has_specs_subtitulo);
		?>

		<?php if($show_specs): ?>
		<div class="container clearfix mt-3 mt-md-6">

			<div id="section-specs" class="heading-block text-center page-section">
				<?php if($has_specs_titulo): ?>
				<h2 <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-especificaciones-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-especificaciones-tecnologia"][0]; ?></h2>
				<?php endif; ?>
				<?php if($has_specs_subtitulo): ?>
				<span <?php echo obtener_estilo_texto("TECNOLOGIA", "subtitulo-especificaciones-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["subtitulo-especificaciones-tecnologia"][0]; ?></span>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<?php
		$has_cta_titulo = isset($SECCIONES["TECNOLOGIA"]["titulo-cta-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-cta-tecnologia"][0]);
		$has_cta_titulo_2 = isset($SECCIONES["TECNOLOGIA"]["titulo-2-cta-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["titulo-2-cta-tecnologia"][0]);
		$has_cta_boton = isset($SECCIONES["TECNOLOGIA"]["boton-cta-tecnologia"][0]) && !empty($SECCIONES["TECNOLOGIA"]["boton-cta-tecnologia"][0]);
		$cta_boton_data = $has_cta_boton ? json_decode($SECCIONES["TECNOLOGIA"]["boton-cta-tecnologia"][0], true) : null;
		$has_cta_boton_link = $cta_boton_data && isset($cta_boton_data["link"]) && !empty($cta_boton_data["link"]);
		$has_cta_boton_texto = $cta_boton_data && isset($cta_boton_data["texto"]) && !empty($cta_boton_data["texto"]);
		$show_cta = ($has_cta_titulo || $has_cta_titulo_2 || ($has_cta_boton_link && $has_cta_boton_texto));
		?>

		<?php if($show_cta): ?>
		<div class="section mt-5" style="padding: 100px 0; overflow: visible; background: url('demos/seo/images/sections/3.jpg') no-repeat top center; background-size: cover;">
			<div class="container">
				<div class="heading-block border-bottom-0 center">
					<?php if($has_cta_titulo): ?>
					<h5 class="text-uppercase ls1 mb-1" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-cta-tecnologia"); ?>><?php echo $SECCIONES["TECNOLOGIA"]["titulo-cta-tecnologia"][0]; ?></h5>
					<?php endif; ?>
					<?php if($has_cta_titulo_2): ?>
					<h2 class="nott ls0" <?php echo obtener_estilo_texto("TECNOLOGIA", "titulo-2-cta-tecnologia"); ?>>
						<?php echo $SECCIONES["TECNOLOGIA"]["titulo-2-cta-tecnologia"][0]; ?>
					</h2>
					<?php endif; ?>
					<?php if($has_cta_boton_link && $has_cta_boton_texto): ?>
					<a href="<?php echo $cta_boton_data["link"]; ?>" class="button button-large button-rounded nott ms-0 ls0 mt-4">
						<?php echo $cta_boton_data["texto"]; ?>
					</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php endif; ?>

	</div>
</section>

<style>
	#top-social li .ts-icon i {
		color: #fff;
	}
</style>