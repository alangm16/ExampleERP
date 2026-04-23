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

$has_header_imagen = isset($SECCIONES["BLOG"]["imagen-encabezado-blog"][0]) && !empty($SECCIONES["BLOG"]["imagen-encabezado-blog"][0]);
$has_header_insignia = isset($SECCIONES["BLOG"]["titulo-insignia-encabezado-blog"][0]) && !empty($SECCIONES["BLOG"]["titulo-insignia-encabezado-blog"][0]);
$has_header_titulo = isset($SECCIONES["BLOG"]["titulo-encabezado-blog"][0]) && !empty($SECCIONES["BLOG"]["titulo-encabezado-blog"][0]);
$has_header_content = ($has_header_insignia || $has_header_titulo);
?>

<?php if($has_header_imagen): ?>
<section id="page-title" class="page-title-parallax page-title-center page-title-dark include-header" style="background-image: linear-gradient(to top, rgba(3 245 81 / 50%), #39384D), url('<?php echo $global_public_repo . '/' . $SECCIONES["BLOG"]["imagen-encabezado-blog"][0]; ?>'); background-size: cover; padding: 120px 0;" data-bottom-top="background-position:0px 300px;" data-top-bottom="background-position:0px -300px;">
	<div id="particles-line"></div>

	<?php if($has_header_content): ?>
	<div class="container clearfix mt-4">
		<?php if($has_header_insignia): ?>
		<div class="badge rounded-pill border border-light text-light" <?php echo obtener_estilo_texto("BLOG", "titulo-insignia-encabezado-blog"); ?>> <?php echo $SECCIONES["BLOG"]["titulo-insignia-encabezado-blog"][0]; ?> </div>
		<?php endif; ?>
		<?php if($has_header_titulo): ?>
		<h1 <?php echo obtener_estilo_texto("BLOG", "titulo-encabezado-blog"); ?>><?php echo $SECCIONES["BLOG"]["titulo-encabezado-blog"][0]; ?></h1>
		<?php endif; ?>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="demo-seo.html">Home</a></li>
			<li class="breadcrumb-item active" aria-current="page">Blog</li>
		</ol>
	</div>
	<?php endif; ?>

</section>
<?php endif; ?>
<?php
$has_articulos_titulo = isset($SECCIONES["BLOG"]["articulo-blog-titulo"][0]) && !empty($SECCIONES["BLOG"]["articulo-blog-titulo"][0]);
$has_articulos_titulo_2 = isset($SECCIONES["BLOG"]["articulo-blog-titulo-2"][0]) && !empty($SECCIONES["BLOG"]["articulo-blog-titulo-2"][0]);
$show_articulos_header = ($has_articulos_titulo || $has_articulos_titulo_2);
?>

<div id="vue-content" class="section m-0" style="background: url('demos/seo/images/sections/5.jpg') no-repeat center center; background-size: cover;padding: 80px 0;">
	<div class="col-6 form-group mx-auto mb-6">
		<input type="text" class="form-control required" value="" placeholder="Buscar...">
	</div>
	<?php if($show_articulos_header): ?>
	<div class="heading-block center">
		<?php if($has_articulos_titulo): ?>
		<h1 <?php echo obtener_estilo_texto("BLOG", "articulo-blog-titulo"); ?>><?php echo $SECCIONES["BLOG"]["articulo-blog-titulo"][0]; ?></h1>
		<?php endif; ?>
		<?php if($has_articulos_titulo_2): ?>
		<span <?php echo obtener_estilo_texto("BLOG", "articulo-blog-titulo-2"); ?>><?php echo $SECCIONES["BLOG"]["articulo-blog-titulo-2"][0]; ?></span>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<div class="container mb-6">
		<div id="portfolio" class="portfolio row grid-container gutter-20">
			<article v-for="articulo in articulos_destacados" class="portfolio-item col-12 col-sm-6 col-md-4 pf-media pf-icons">
				<div class="grid-inner">
					<div class="portfolio-image">
						<img :src="'<?= $global_public_repo ?>/' + articulo.IMAGEN" alt="articulo.TITULO_ARTICULO'">
						<div class="bg-overlay">
							<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="500">
								<a href="#" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeIn" data-hover-speed="500"><i class="icon-line-ellipsis"></i></a>
							</div>
							<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="500">
							</div>
						</div>
					</div>
					<div class="portfolio-desc">
						<h3><a :href="'<?= $ref_rel ?>articulo/' + articulo.PERMALINK">{{articulo.TITULO_ARTICULO}}</a></h3>
						<span>{{articulo.CATEGORIA}}</span>
					</div>
				</div>
			</article>
		</div>
	</div>

	<!-- Artículos no destacados -->

	<article class="row grid-container gutter-40 container m-auto" v-for="articulo in articulos">
		<div class="col-12">
			<div class="grid-inner row g-0">
				<div class="col-md-4">
					<a class="entry-image" data-lightbox="image"><img :src="'<?= $global_public_repo ?>/' + articulo.IMAGEN" alt="articulo.TITULO_ARTICULO"></a>
				</div>
				<div class="col-md-8 ps-md-4">
					<div class="entry-title title-sm">
						<h2><a :href="'<?= $ref_rel ?>articulo/' + articulo.PERMALINK">{{articulo.TITULO_ARTICULO}}</a></h2>
					</div>
					<div class="entry-meta">
						<ul>
							<li><i class="icon-calendar3"></i> {{articulo.FECHA_CREACION}}</li>
							<li><i class="icon-user"></i> {{articulo.AUTOR_ARTICULO}}</li>
							<li><i class="icon-folder-open"></i> {{articulo.CATEGORIA}} </li>
						</ul>
					</div>
					<div class="entry-content">
						<p>{{articulo.RESUMEN}}</p>
						<a class="more-link" :href="'<?= $ref_rel ?>articulo/' + articulo.PERMALINK">Leer más</a>
					</div>
				</div>
			</div>
		</div>
	</article>
</div>
<style>
	#top-social li .ts-icon i {
		color: #fff;
	}
</style>