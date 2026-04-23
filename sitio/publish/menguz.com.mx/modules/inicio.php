	<?php 	
		echo "<script>localStorage.setItem('tempItems', JSON.stringify(".json_encode($PRODUCTO_PRINCIPAL_DICT)."))</script>";
	?>
  <script type="text/javascript">
    var slide1 = "<?php echo json_decode($SECCIONES["LANDING"]["boton-imagen-carrusel-1"][0], true)["link"]; ?>";
    var slide2 = "<?php echo json_decode($SECCIONES["LANDING"]["boton-imagen-carrusel-2"][0], true)["link"]; ?>";
    var slide3 = "<?php echo json_decode($SECCIONES["LANDING"]["boton-imagen-carrusel-3"][0], true)["link"]; ?>";
    var slide4 = "<?php echo json_decode($SECCIONES["LANDING"]["boton-imagen-carrusel-3"][0], true)["link"]; ?>";
    console.log([slide1, slide2, slide3, slide4]);
  </script>

<style>
	.owl-nav{ justify-content: space-between !important; }

	@media only screen and (max-width: 991px){
		.slide-desktop{
			display: none !important;
		}
	}
	@media only screen and (min-width: 991px){
		.slide-mobile{
			display: none !important;
		}
	}
</style>

  <section class="main-carousel slide-desktop" >
    <div class="owl-carousel owl-theme owl-loaded">
      <div class="owl-stage-outer">
		<div class="owl-stage">
			<div class="owl-item slide-1"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-1"][0]; ?>" style="cursor: pointer;" alt="Owl Image 1">
			</div>
			
			<div class="owl-item slide-2"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-2"][0]; ?>" style="cursor: pointer;" alt="Owl Image 2">
				
			</div>
			
			<div class="owl-item slide-3"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-3"][0]; ?>" style="cursor: pointer;" alt="Owl Image 3">
				
			</div>
			
			<div class="owl-item slide-4"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-4"][0]; ?>" style="cursor: pointer;" alt="Owl Image 4">
				
			</div>
			
		</div>

      </div>
    </div>
  </section>
  <section class="main-carousel slide-mobile">
    <div class="owl-carousel owl-theme owl-loaded">
      <div class="owl-stage-outer">
		<div class="owl-stage">
			
			<div class="owl-item slide-1"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-1-mobile"][0]; ?>" style="cursor: pointer;" alt="Owl Image 1">
			</div>
			
			<div class="owl-item slide-2"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-2-mobile"][0]; ?>" style="cursor: pointer;" alt="Owl Image 2">
			</div>
			
			<div class="owl-item slide-3"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-3-mobile"][0]; ?>" style="cursor: pointer;" alt="Owl Image 3">
			</div>
			
			<div class="owl-item slide-4"  >
				<img  src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-4-mobile"][0]; ?>" style="cursor: pointer;" alt="Owl Image 4">
			</div>
		</div>
      </div>
    </div>
  </section>
<!--   <section class="main-carousel">
    <div class="owl-carousel owl-theme owl-loaded">
      <div class="owl-stage-outer">
		<div class="owl-stage">
			<div class="owl-item slide-1">
			<img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-1"][0]; ?>" style="cursor: pointer; margin: auto; width: 80%;" alt="Owl Image 1">
			</div>
			<div class="owl-item slide-2">
			<img id="slide-2" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-2"][0]; ?>" style="cursor: pointer; margin: auto; width: 80%;" alt="Owl Image 2">
			</div>
			<div class="owl-item slide-3">
				<img id="slide-3" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-3"][0]; ?>" style="cursor: pointer; margin: auto; width: 80%;" alt="Owl Image 3">
			</div>
			<div class="owl-item slide-4">
				<img id="slide-4" src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-carrusel-4"][0]; ?>" style="cursor: pointer; margin: auto; width: 80%;" alt="Owl Image 4">
			</div>
		</div>
      </div>
    </div>
  </section> -->
	<section class="our-product-area ptb-100">
		<div class="container-fluid">
			<div class="row">
				<div class="section-title">
					<span><?php echo $SECCIONES["LANDING"]["productos-encabezado"][0]; ?></span>
					<h2><?php echo $SECCIONES["LANDING"]["productos-titulo"][0]; ?></h2>
					<p><?php echo $SECCIONES["LANDING"]["productos-contenido"][0]; ?></p>
				</div>
			</div>
			<div class="product-wrap product-wraps owl-carousel owl-theme">
				<?php 
				$display = "";
				$nodisplay = "";
				for ($i=0; $i < 6; $i++){ 
					$display = $PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]>0 ? "" :  "style =' display: none' ";
					$nodisplay = $PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]==0 ? "" :  "style =' display: none' ";;
					
					echo '<div class="single-product" style="position:relative;">
						<div class="shadow-product">
						</div>
						<div class="product-img c-vino">
							<a href="'. $ref_rel . 'producto/' .$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"].'">
								<img class="img-objf-cover" style="height: 250px;" src="'. $global_public_repo . '/' . $PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] .'" alt="Product">
							</a>
						</div>
						<div class="product-details">
							<a target="_blank" href="https://wa.me/+525534836109?text=Me interesa el producto '.$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"].' con PRECIO '.$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PRECIO"].'">
							<i class="fa fa-whatsapp"></i>	
							Preguntar vía whatsapp
							</a>
							<h>'.$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"].'</h>
							<h3>'.$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"].'</h3>
							<span>$'.$PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PRECIO"].'</span>
							<div class="ajuste" style="padding-top: 10px;">
								<p class="search-submit default-btn" '	. $display . 'onclick=addProducto(' . $PRODUCTO_PRINCIPAL_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["ID"] . ')>Añadir al carrito</p>
								<p class="search-submit default-btn" '	. $nodisplay . ' style="background-color: gray">Agotado</p>
							</div>
						</div>
					</div>';
				}
				
				 ?>
				 
			</div>
		</div>
	</section>

<section class="our-products-area ptb-100">
	<div class="container-me">
        	<div class="card-body">
				<div class="section-title"> 
					<span class="text-class"><?php echo $SECCIONES["LANDING"]["header-oferta"][0]; ?></span>
                	<h2 class="text-class"><?php echo $SECCIONES["LANDING"]["titulo-seccion-oferta"][0]; ?></h2>
                	<p class="limit-p text-class" id="ver-mas"><?php echo $SECCIONES["LANDING"]["texto-seccion-oferta"][0]; ?></p>
					<div class="button-center-mobile">
						<a onclick="changeIcon(this) ">
							<i class="fa fa-chevron-down icon-p" id="faChevronDown" style="display: none;" onclick="verMas()"></i>
						</a>
					</div>
				</div>
        	</div>
            
        	<div class="row g-0">
            	<div class="col-md-4">
			  		<div class="products-img">
						<?php 
							$producto_oferta = get_ecommerce_producto($token, $SECCIONES["LANDING"]["producto-oferta"][0]);
						?>
						<img class="img-promotion" src="<?php echo $global_public_repo . '/' . $producto_oferta["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="Products" style="width: 80%;">
<!-- =======
				<div class="row">
					<div class="col-lg-5">
						<div class="products-img">
							<?php 
								$producto_oferta = get_ecommerce_producto($token, $SECCIONES["LANDING"]["producto-oferta"][0]);
							?>
							<img class="img-promotion" src="<?php echo $global_public_repo . '/' . $producto_oferta["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="Products" style="width: 60%;">
						</div>
						
					
						
>>>>>>> origin/alexis/menguz/cambiar-textos -->
					</div>
            	</div>

				<div class="col-md-8">
                	<div class="p-3 flex-1">
							<div class="products-details">
								<h3 class="text-class" style="text-align: left;"><?php echo $SECCIONES["LANDING"]["titulo-oferta"][0]; ?></h3>
								<p class="text-class" style="text-align: left;"><?php echo $SECCIONES["LANDING"]["texto-oferta"][0]; ?></p>
								<span style="text-align: center; padding: 2%;">$<?php echo $SECCIONES["LANDING"]["precio-oferta"][0]; ?></span>
								<a class="default-btn"  href="<?php echo json_decode($SECCIONES["LANDING"]["boton-oferta"][0], true)["link"]; ?>">
									Añadir al carrito
								</a>
							</div>

						<div class="card-body" style="height: 200px;">
							<?php if($SECCIONES["LANDING"]["fecha-oferta"][0] != ""): ?>
							<div id="timer" date="<?php echo $SECCIONES["LANDING"]["fecha-oferta"][0]; ?>" style="padding: 10%;"> <!-- class="timer-class-des" -->
								<div class="timer">
									<img src="assets/img/shape/service-shape-2.png" alt="">
									<div class="timer-shape">
										<div class="time-cap" id="days" style="font-size: 22.5px; margin: 2%;"></div>
									</div>
								</div>
								<div class="timer">
									<img src="assets/img/shape/service-shape-2.png" alt="">
									<div class="timer-shape">
										<div class="time-cap" id="hours" style="font-size: 22.5px; margin: 2%;"></div>
									</div>
								</div>
								<div class="timer">
									<img src="assets/img/shape/service-shape-2.png" alt="">
									<div class="timer-shape">
										<div class="time-cap" id="minutes" style="font-size: 22.5px; margin: 2%;"></div>
									</div>
								</div>
								<div class="timer">
									<img src="assets/img/shape/service-shape-2.png" alt="">
									<div class="timer-shape">
										<div class="time-cap" id="seconds" style="font-size: 22.5px; margin: 2%;"></div>
									</div>
								</div>
							</div>
							<div style="padding-top: 40px;">
								<h4>Tiempo restante de la oferta.</h4>
							</div>
							<?php endif;?>
						</div>
					</div>
            	</div>	
        	</div>
	</div>
</section>

		<section class="since-area ptb-100">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="since-img">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["intro-image"][0]; ?>" alt="Welcome">
						</div>
					</div>
					<div class="col-lg-6">
						<div class="since-text">
							<span class="text-class"><?php echo $SECCIONES["LANDING"]["intro-head"][0]; ?></span>
							<h2 class="text-class"><?php echo $SECCIONES["LANDING"]["intro-title"][0]; ?></h2>
							<p class="text-class"><?php echo $SECCIONES["LANDING"]["intro-content-1"][0]; ?></p>
							<?php echo $SECCIONES["LANDING"]["intro-content-2"][0]; ?>
							<div class="button-center-mobile">
								<a class="default-btn " href="<?php echo json_decode($SECCIONES["LANDING"]["intro-buttom"][0], true)["link"]; ?>">
									<?php echo json_decode($SECCIONES["LANDING"]["intro-buttom"][0], true)["texto"]; ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="the-events-area ptb-100-70">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="row galery-mobile">
							<?php
							for ($i=0; $i < 4; $i++) { 
								echo '<div class="col-lg-6 col-sm-6">
										  <div class="single-events">
											  <img src="'. $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-eventos"][$i] .'" alt="">
										  </div>
									  </div>';
							}
							?>
						</div>
					</div>
					<div class="col-lg-6 ">
						<div class="section-title text-service-for-events" >
							<span class="text-class "><?php echo $SECCIONES["LANDING"]["header-eventos"][0]; ?></span>
							<h2 class="text-class"><?php echo $SECCIONES["LANDING"]["titulo-eventos"][0]; ?></h2>
							<p class="text-class"><?php echo $SECCIONES["LANDING"]["contenido-eventos"][0]; ?></p>
							<p class="text-class"><?php echo $SECCIONES["LANDING"]["contenido-eventos"][1]; ?></p>
							<div class="button-center-mobile">
								<a class="default-btn" href="<?php echo json_decode($SECCIONES["LANDING"]["boton-eventos"][0], true)["link"]; ?>">
									<?php echo json_decode($SECCIONES["LANDING"]["boton-eventos"][0], true)["texto"]; ?>
								</a>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</section>



		<div class="subscribe-area" id="seccion-boletin">
			<div class="container">
				<div class="row">
					<div class="section-title">
						<h2><?php echo $SECCIONES["LANDING"]["titulo-newsletter"][0]; ?></h2>
						<p><?php echo $SECCIONES["LANDING"]["texto-newsletter"][0]; ?></p>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 offset-md-3">
						<div class="widget subscribe">
							<form class="newsletter-form search-form" data-toggle="validator">
								<input class="input-newsletter search-field" placeholder="<?php echo $SECCIONES["LANDING"]["campo-newsletter"][0]; ?>" id='newsletter-input'>
								<button type="submit" class="search-submit default-btn" onclick="suscribirse()" id="newsletter-btn"><?php echo $SECCIONES["LANDING"]["boton-newsletter"][0]; ?></button>
								<div id="validator-newsletter" class="form-result"></div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="partner-area ptb-100">
			<div class="container">
				<div class="partner-weap owl-carousel owl-theme">
					<?php
					for ($i=0; $i < 5; $i++) { 
						echo '<div class="single-logo">
								  <img src="'. $global_public_repo . '/' . $SECCIONES["LANDING"]["marcas"][$i] .'" alt="Logo">
							  </div>';
					}
					?>
				</div>
			</div>
		</div>

<!--servicios principales -->
		<div class="container">
			<div class="row">
				
				<div class="col-sm">
					<div class="support-tipo">
						<div class="support-tipotext">					
							<i class="flaticon-customer-service"></i>
							<h3><?php echo $SECCIONES["LANDING"]["titulo-tarjeta"][0]; ?></h3>
							<p><?php echo $SECCIONES["LANDING"]["contenido-tarjeta"][0]; ?></p>
						</div>
					</div>
				</div>
				<div class="col-sm">
					<div class="support-tipo">
						<div class="support-tipotext">
							<i class="flaticon-guarantee"></i>
							<h3><?php echo $SECCIONES["LANDING"]["titulo-tarjeta"][1]; ?></h3>
							<p><?php echo $SECCIONES["LANDING"]["contenido-tarjeta"][1]; ?></p>
						</div>
					</div>
				</div>
				<div class="col-sm">
					<div class="support-tipo">
						<div class="support-tipotext">
							<i class="flaticon-time-left"></i>
							<h3><?php echo $SECCIONES["LANDING"]["titulo-tarjeta"][2]; ?></h3>
							<p><?php echo $SECCIONES["LANDING"]["contenido-tarjeta"][2]; ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>