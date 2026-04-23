<?php
	//var_dump($ECOMMERCE_PRODUCTO);
?>

<section class="product-details-area" style="margin-top: 30px;">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 col-md-12">
					<div class="product-details-image">
						<img class="img-product" src="<?php echo $global_public_repo.'/'.$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] ?>" alt="image">
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="product-details-desc">
						<h3><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h3>
						<h3><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></h3>
						<hr>
						<div class="price">
							<span class="new-price">$<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
							<?php 
								if ($ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]) {
									echo '<span class="old-price">$'.$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"].'</span>';
								}
							?>
						</div>
						<div>
							<span class="price" style="font-weight: 600;">Existencias: <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]; ?> piezas.</span>
						</div>
						<p><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?></p>
						<div class="btn d-flex justify-content-center">
							<div class="item">
								<a href="https://wa.me/+525534836109?text=Me interesa el producto <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?> con SKU <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["SKU"]; ?>" target="_blank" class="default-btn"><i class="fa fa-whatsapp"></i> Preguntar vía whatsapp</a>
								
							</div>
						</div>
						
						<!-- <button <?= $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]==0 ? "" :  "style =' display: none' " ?> > Mi boton</button> -->

						<div class="btn d-flex justify-content-center">
							<div class="item" <?= $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]>0 ? "" :  "style =' display: none' " ?> >
								<?php echo'
								<p class="search-submit default-btn" onclick=addProducto(' . $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"] . ')>Agregar al carrito</p>'
								?>
							</div>
							<div class="item" <?= $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["EXISTENCIAS"]==0 ? "" :  "style =' display: none' " ?> >
								<?php echo'
								<p class="search-submit default-btn" style="background-color: gray !important" disabled>Agotado</p>'
								?>
							</div>
						</div>
					</div>
				</div>
				<!--
				<div class="col-lg-12 col-md-12">
					<div class="tab products-details-tab">
						<div class="row">
							<div class="col-lg-12 col-md-12">
								<ul class="tabs">
									<li><a href="#">
										<div class="dot"></div> Descripción
									</a></li>
									<li><a href="#">
										<div class="dot"></div> Información Adicional
									</a></li>
								</ul>
							</div>
							<div class="col-lg-12 col-md-12">
								<div class="tab_content">
									<div class="tabs_item">
										<div class="products-details-tab-content">
											<p><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?></p>
										</div>
									</div>
									<div class="tabs_item">
										<div class="products-details-tab-content">
											<ul class="additional-information">
												<li><span>Brand:</span> ThemeForest</li>
												<li><span>Color:</span> Brown</li>
												<li><span>Size:</span> Large, Medium</li>
												<li><span>Weight:</span> 27 kg</li>
												<li><span>Dimensions:</span> 16 x 22 x 123 cm</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				-->
			</div>
		</div>
	</section>