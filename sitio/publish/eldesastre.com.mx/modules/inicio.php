<?php
$opts = [
        "http" => [
			"method" => "GET",
			"header" =>
			"token: ".$token." \r\n"
        ]
    ];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/blog/articulos/', false, $context);
$resultado = json_decode($reponse)->data;
//var_dump($resultado);
$blog_articulo = $SECCIONES["PRINCIPAL"];
$articulo = file_get_contents($global_apiserver.'/public/blog/articulos/principales/', false, $context);
$blog_articulo_principales = json_decode($articulo, true)["data"];
//var_dump($blog_articulo_principales);

$response = file_get_contents($global_apiserver.'/public/webinars/cursos_by_categoria/?cat=3', false, $context);
$talleres = json_decode($response, true)["data"];
//var_dump($talleres);
$response2 = file_get_contents($global_apiserver.'/public/webinars/cursos_by_categoria/?cat=4', false, $context);
$exposiciones = json_decode($response2, true)["data"];
//var_dump($exposiciones);
?>
<div class="brown--color box-search-content search_active block-bg close__top">
	<form id="search_mini_form" class="minisearch" action="#">
		<div class="field__search">
			<input type="text" placeholder="Busca el libro,autor, saga que desees...">
			<div class="action">
				<a href="#"><i class="zmdi zmdi-search"></i></a>
			</div>
		</div>
	</form>
	<div class="close__wrap">
		<span>Cerrar</span>
	</div>
</div>
<!-- End Search Popup -->
<!-- Start Slider area -->
	<!-- Start Single Slide -->
	<div class="slide animation__style10 bg-image--8 fullscreen align__center--left" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][0]; ?>); background-position-y: -50px;">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="slider__content">
						<div class="contentbox">
							<?php if ($SECCIONES["PRINCIPAL"]["banner-encabezado"][0] != ""): ?>
								<h2><?php echo $SECCIONES["PRINCIPAL"]["banner-encabezado"][0]; ?></h2>
								
								<div class="container">
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12 d-flex justify-content-center">
											<a  class="btn btn-warning rounded-circle"  href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][0])->link; ?>">
												<?php echo json_decode($SECCIONES["PRINCIPAL"]["banner-link"][0])->texto; ?>
											</a>
										</div>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Single Slide -->
<!-- Start BEst Seller Area -->
<!-- mover estos estilos a un archivo css-->
<style type="text/css">
    
    .content-product span{
        color: #811616;
        font-size: 16px;
    }
    .producto-individual{
            width: calc(100% / 7);
        }
    @media only screen and (max-width: 992px) {
        .producto-individual{
            width: calc(100% / 4);
        }
    }
    @media only screen and (max-width: 768px) {
        .producto-individual{
            width: calc(100% / 3);
        }
    }
    @media only screen and (max-width: 576px) {
        .producto-individual{
            width: calc(100% / 2);
        }
    }
    @media only screen and (max-width: 400px) {
        .producto-individual{
            width: 100%;
        }
    }
	body{
	background-color: <?php echo $SECCIONES["PRINCIPAL"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["PRINCIPAL"]["text-color"][0]; ?>!important;
	}
	::placeholder{
		color: <?php echo $SECCIONES["PRINCIPAL"]["text-color"][0]; ?>;
	}
	.galeria__img{
		width: 400px;
		height: 200px;
		
		object-fit:cover;
	}
	.module {
  width: 100%;
  margin: 0 0 1em 0;
  overflow: hidden;
}

.module p {
  margin: 0;
}

.line-clamp {
  display: -webkit-box;
  -webkit-line-clamp: 6;
  -webkit-box-orient: vertical;
}

</style>



