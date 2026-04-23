<!-- Page Title
		============================================= -->

<?php
function obtener_estilo_texto($pagina, $clave, $indice = 0) {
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
	
	if(!empty($tamano) || !empty($color)) {
		$estilo = 'style="';
		if(!empty($tamano)) {
			$estilo .= 'font-size: '.$tamano.'px; ';
		}
		if(!empty($color)) {
			$estilo .= 'color: '.$color.'; ';
		}
		$estilo .= '"';
	}
	
	return $estilo;
}

$has_header_imagen = isset($SECCIONES["CONTACTO"]["imagen-contacto-encabezado"][0]) && !empty($SECCIONES["CONTACTO"]["imagen-contacto-encabezado"][0]);
$has_header_insignia = isset($SECCIONES["CONTACTO"]["titulo-insignia-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-insignia-contacto"][0]);
$has_header_titulo = isset($SECCIONES["CONTACTO"]["titulo-contacto-encabezado"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-contacto-encabezado"][0]);
$has_header_content = ($has_header_insignia || $has_header_titulo);
?>

<?php if($has_header_imagen): ?>
<section id="page-title" class="page-title-parallax page-title-center page-title-dark include-header" style="background-image: linear-gradient(to top, rgba(3 245 81 / 50%), #39384D), url('<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-contacto-encabezado"][0]; ?>'); background-size: cover; padding: 120px 0;" data-bottom-top="background-position:0px 300px;" data-top-bottom="background-position:0px -300px;">
	<div id="particles-line"></div>

	<?php if($has_header_content): ?>
	<div class="container clearfix mt-4">
		<?php if($has_header_insignia): ?>
		<div class="badge rounded-pill border border-light text-light" <?php echo obtener_estilo_texto("CONTACTO", "titulo-insignia-contacto"); ?>><?php echo $SECCIONES["CONTACTO"]["titulo-insignia-contacto"][0]; ?></div>
		<?php endif; ?>
		<?php if($has_header_titulo): ?>
		<h1 <?php echo obtener_estilo_texto("CONTACTO", "titulo-contacto-encabezado"); ?>><?php echo $SECCIONES["CONTACTO"]["titulo-contacto-encabezado"][0]; ?></h1>
		<?php endif; ?>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#">Inicio</a></li>
			<li class="breadcrumb-item active" aria-current="page">Contacto</li>
		</ol>
	</div>
	<?php endif; ?>

</section><!-- #page-title end -->
<?php endif; ?>

<!-- Content
		============================================= -->
<section id="content" class="contacto">

	<div class="content-wrap pb-0">

		<?php
		$has_icono_1_titulo = isset($SECCIONES["CONTACTO"]["titulo-icono-1-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-icono-1-datos-contacto"][0]);
		$has_icono_1_contenido = isset($SECCIONES["CONTACTO"]["contenido-icono-1-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["contenido-icono-1-datos-contacto"][0]);
		$icono_1_data = $has_icono_1_contenido ? json_decode($SECCIONES["CONTACTO"]["contenido-icono-1-datos-contacto"][0], true) : null;
		$has_icono_1_link = $icono_1_data && isset($icono_1_data["link"]) && !empty($icono_1_data["link"]);
		$has_icono_1_texto = $icono_1_data && isset($icono_1_data["texto"]) && !empty($icono_1_data["texto"]);
		$has_icono_1_contenido_valido = ($has_icono_1_link && $has_icono_1_texto);
		$is_icono_1_json = $has_icono_1_contenido && $icono_1_data !== null && is_array($icono_1_data);
		$show_icono_1 = ($has_icono_1_titulo || $has_icono_1_contenido);

		$has_icono_2_titulo = isset($SECCIONES["CONTACTO"]["titulo-icono-2-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-icono-2-datos-contacto"][0]);
		$has_icono_2_contenido = isset($SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]);
		$show_icono_2 = $has_icono_2_contenido;

		$has_icono_3_titulo = isset($SECCIONES["CONTACTO"]["titulo-icono-3-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-icono-3-datos-contacto"][0]);
		$has_icono_3_contenido_1 = isset($SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]);
		$has_icono_3_contenido_2 = isset($SECCIONES["CONTACTO"]["contenido-2-icono-3-datos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["contenido-2-icono-3-datos-contacto"][0]);
		$show_icono_3 = ($has_icono_3_contenido_1 || $has_icono_3_contenido_2);

		$show_datos_contacto = ($show_icono_1 || $show_icono_2 || $show_icono_3);
		?>

		<?php if($show_datos_contacto): ?>
		<div class="container mb-3">
			<div class="row justify-content-between">
				<?php if($show_icono_1): ?>
				<div class="col-lg-3 col-md-6">
					<div class="feature-box flex-column text-center">
						<div class="fbox-image text-center mb-3">
							<i class="icon-location text-dark" style="font-size: 80px;"></i>
						</div>
						<div class="fbox-content">
							<?php if($has_icono_1_titulo): ?>
							<h3 class="nott ls0 mb-4" <?php echo obtener_estilo_texto("CONTACTO", "titulo-icono-1-datos-contacto"); ?>>
								<?php echo $SECCIONES["CONTACTO"]["titulo-icono-1-datos-contacto"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($has_icono_1_contenido): ?>
								<?php if($has_icono_1_contenido_valido): ?>
								<address <?php echo obtener_estilo_texto("CONTACTO", "contenido-icono-1-datos-contacto"); ?>>
									<a href="<?php echo $icono_1_data["link"]; ?>">
										<u>
											<?php echo $icono_1_data["texto"]; ?>
										</u>
									</a>
								</address>
								<?php else: ?>
								<address <?php echo obtener_estilo_texto("CONTACTO", "contenido-icono-1-datos-contacto"); ?>>
									<?php echo $SECCIONES["CONTACTO"]["contenido-icono-1-datos-contacto"][0]; ?>
								</address>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if($show_icono_2): ?>
				<div class="col-lg-3 col-md-6">
					<div class="feature-box flex-column text-center">
						<?php if($has_icono_2_contenido): ?>
						<div class="fbox-image text-center mb-3">
							<i class="icon-envelope text-dark" style="font-size: 80px;"></i>
						</div>
						<?php endif; ?>
						<div class="fbox-content">
							<?php if($has_icono_2_titulo): ?>
							<h3 class="nott ls0 mb-4" <?php echo obtener_estilo_texto("CONTACTO", "titulo-icono-2-datos-contacto"); ?>>
								<?php echo $SECCIONES["CONTACTO"]["titulo-icono-2-datos-contacto"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($has_icono_2_contenido): ?>
							<a class="btn btn-link" href="mailto:<?php echo $SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]; ?>" <?php echo obtener_estilo_texto("CONTACTO", "contenido-icono-2-datos-contacto"); ?>>
								<u><?php echo $SECCIONES["CONTACTO"]["contenido-icono-2-datos-contacto"][0]; ?></u>
							</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<?php if($show_icono_3): ?>
				<div class="col-lg-3 col-md-6">
					<div class="feature-box flex-column text-center">
						<?php if($has_icono_3_contenido_1 || $has_icono_3_contenido_2): ?>
						<div class="fbox-image text-center mb-3">
							<i class="icon-phone3 text-dark" style="font-size: 80px;"></i>
						</div>
						<?php endif; ?>
						<div class="fbox-content">
							<?php if($has_icono_3_titulo): ?>
							<h3 class="nott ls0 mb-4" <?php echo obtener_estilo_texto("CONTACTO", "titulo-icono-3-datos-contacto"); ?>>
								<?php echo $SECCIONES["CONTACTO"]["titulo-icono-3-datos-contacto"][0]; ?>
							</h3>
							<?php endif; ?>
							<?php if($has_icono_3_contenido_1): ?>
							<a class="btn btn-link" href="tel:<?php echo $SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]; ?>" <?php echo obtener_estilo_texto("CONTACTO", "contenido-1-icono-3-datos-contacto"); ?>>
								<?php echo $SECCIONES["CONTACTO"]["contenido-1-icono-3-datos-contacto"][0]; ?>
							</a>
							<?php endif; ?>
							<?php if($has_icono_3_contenido_2): ?>
							<a class="btn btn-link" href="tel:<?php echo $SECCIONES["CONTACTO"]["contenido-2-icono-3-datos-contacto"][0]; ?>" <?php echo obtener_estilo_texto("CONTACTO", "contenido-2-icono-3-datos-contacto"); ?>>
								<?php echo $SECCIONES["CONTACTO"]["contenido-2-icono-3-datos-contacto"][0]; ?>
							</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<div class="clear"></div>
		<!-- Form Section
				============================================= -->
		<?php
		$has_contactanos_imagen = isset($SECCIONES["CONTACTO"]["imagen-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["imagen-contactanos-contacto"][0]);
		$has_contactanos_titulo = isset($SECCIONES["CONTACTO"]["titulo-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["titulo-contactanos-contacto"][0]);
		$has_contactanos_contenido = isset($SECCIONES["CONTACTO"]["contenido-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["contenido-contactanos-contacto"][0]);
		
		$has_social_1 = isset($SECCIONES["CONTACTO"]["enlace-social-1-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["enlace-social-1-contactanos-contacto"][0]);
		$social_1_data = $has_social_1 ? json_decode($SECCIONES["CONTACTO"]["enlace-social-1-contactanos-contacto"][0], true) : null;
		$has_social_1_link = $social_1_data && isset($social_1_data["link"]) && !empty($social_1_data["link"]);
		$has_social_1_texto = $social_1_data && isset($social_1_data["texto"]) && !empty($social_1_data["texto"]);
		$show_social_1 = ($has_social_1_link && $has_social_1_texto);

		$has_social_2 = isset($SECCIONES["CONTACTO"]["enlace-social-2-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["enlace-social-2-contactanos-contacto"][0]);
		$social_2_data = $has_social_2 ? json_decode($SECCIONES["CONTACTO"]["enlace-social-2-contactanos-contacto"][0], true) : null;
		$has_social_2_link = $social_2_data && isset($social_2_data["link"]) && !empty($social_2_data["link"]);
		$has_social_2_texto = $social_2_data && isset($social_2_data["texto"]) && !empty($social_2_data["texto"]);
		$show_social_2 = ($has_social_2_link && $has_social_2_texto);

		$has_social_3 = isset($SECCIONES["CONTACTO"]["enlace-social-3-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["enlace-social-3-contactanos-contacto"][0]);
		$social_3_data = $has_social_3 ? json_decode($SECCIONES["CONTACTO"]["enlace-social-3-contactanos-contacto"][0], true) : null;
		$has_social_3_link = $social_3_data && isset($social_3_data["link"]) && !empty($social_3_data["link"]);
		$has_social_3_texto = $social_3_data && isset($social_3_data["texto"]) && !empty($social_3_data["texto"]);
		$show_social_3 = ($has_social_3_link && $has_social_3_texto);

		$has_social_4 = isset($SECCIONES["CONTACTO"]["enlace-social-4-contactanos-contacto"][0]) && !empty($SECCIONES["CONTACTO"]["enlace-social-4-contactanos-contacto"][0]);
		$social_4_data = $has_social_4 ? json_decode($SECCIONES["CONTACTO"]["enlace-social-4-contactanos-contacto"][0], true) : null;
		$has_social_4_link = $social_4_data && isset($social_4_data["link"]) && !empty($social_4_data["link"]);
		$has_social_4_texto = $social_4_data && isset($social_4_data["texto"]) && !empty($social_4_data["texto"]);
		$show_social_4 = ($has_social_4_link && $has_social_4_texto);

		$has_contactanos_content = ($has_contactanos_titulo || $has_contactanos_contenido || $show_social_1 || $show_social_2 || $show_social_3 || $show_social_4);
		$show_contactanos = ($has_contactanos_imagen || $has_contactanos_content);
		?>

		<?php if($show_contactanos): ?>
		<div class="section mt-3 mb-3" style="background: url('<?php echo $has_contactanos_imagen ? $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-contactanos-contacto"][0] : ''; ?>') no-repeat center center; background-size: cover; padding: 100px 0;">
			<div class="container">
				<div class="row justify-content-between align-items-center">

					<?php if($has_contactanos_content): ?>
					<div class="col-md-4">
						<?php if($has_contactanos_titulo): ?>
						<div class="heading-block border-bottom-0 bottommargin-sm">
							<h3 class="nott ls0" <?php echo obtener_estilo_texto("CONTACTO", "titulo-contactanos-contacto"); ?>><?php echo $SECCIONES["CONTACTO"]["titulo-contactanos-contacto"][0]; ?></h3>
						</div>
						<?php endif; ?>
						<?php if($has_contactanos_contenido): ?>
						<p <?php echo obtener_estilo_texto("CONTACTO", "contenido-contactanos-contacto"); ?>>
							<?php echo $SECCIONES["CONTACTO"]["contenido-contactanos-contacto"][0]; ?>
						</p>
						<?php endif; ?>
						<?php if($show_social_1 || $show_social_2 || $show_social_3 || $show_social_4): ?>
						<p style="font-size: 20px;">
							<?php if($show_social_1): ?>
							<i class="fab fa-facebook"></i> <a href="<?php echo $social_1_data["link"]; ?>"><?php echo $social_1_data["texto"]; ?></a>
							<br>
							<?php endif; ?>
							<?php if($show_social_2): ?>
							<i class="fab fa-twitter"></i> <a href="<?php echo $social_2_data["link"]; ?>"><?php echo $social_2_data["texto"]; ?></a>
							<br>
							<?php endif; ?>
							<?php if($show_social_3): ?>
							<i class="fab fa-instagram"></i> <a href="<?php echo $social_3_data["link"]; ?>"><?php echo $social_3_data["texto"]; ?></a>
							<br>
							<?php endif; ?>
							<?php if($show_social_4): ?>
							<i class="fab fa-youtube"></i> <a href="<?php echo $social_4_data["link"]; ?>"><?php echo $social_4_data["texto"]; ?></a>
							<?php endif; ?>
						</p>
						<?php endif; ?>
					</div>
					<?php endif; ?>

					<div class="col-lg-3 col-md-4">
						<div class="card shadow-sm">
							<div class="card-body">
								<div id="vue-content" class="form-widget">
									<div class="form-result"></div>
									<form class="row mb-0" id="template-contactform" name="template-contactform">
										<div class="col-12 form-group mb-3">
											<label for="template-contactform-name">NOMBRE:*</label>
											<input type="text" id="template-contactform-name" name="template-contactform-name" class="form-control input-sm required" value="">
										</div>
										<div class="col-12 form-group mb-3">
											<label for="template-contactform-lastname">APELLIDOS:*</label>
											<input type="text" id="template-contactform-lastname" name="template-contactform-lastname" class="form-control input-sm required" value="">
										</div>
										<div class="col-12 form-group mb-3">
											<label for="template-contactform-email">CORREO ELECTRÓNICO:*</label>
											<input type="email" id="template-contactform-email" name="template-contactform-email" class="form-control input-sm required" value="">
										</div>
										<div class="col-12 form-group mb-4">
											<label for="template-contactform-phone">TELÉFONO:*</label>
											<input type="text" id="template-contactform-phone" name="template-contactform-phone" class="form-control input-sm required" value="">
										</div>
										<div class="col-12 form-group mb-4">
											<label for="template-contactform-text">Escribe un comentario:*</label>
											<textarea id="template-contactform-text" name="template-contactform-text" class="form-control input-sm required" value="" rows="4" style="resize: none;"></textarea>
										</div>
										<div class="col-12 form-group mb-0">
											<button class="button button-rounded w-100 nott ls0 m-0" v-on:click="enviarEmail()" id="template-contactform-submit" name="template-contactform-submit">Enviar</button>
										</div>

										<input type="hidden" name="prefix" value="template-contactform-">
									</form>
								</div>
							</div>
						</div>
					</div>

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

<script src="contacto.js"></script>