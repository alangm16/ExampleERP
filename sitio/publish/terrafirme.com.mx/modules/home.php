
<?php 	
echo "<script>localStorage.setItem('tempItems', JSON.stringify(".json_encode($PRODUCTO_NUEVO_DICT)."))</script>";
 ?>

<div ng-controller="home_controller" ng-init="init();">

	<!-- Banner
	================================================== -->
	<div class="parallax" data-background="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["imagen-principal"][0]; ?>" data-color="#36383e" data-color-opacity="0.4" data-img-width="2500" data-img-height="1600" data-diff="300">
		<div class="parallax-content">

			<div class="container">
				<div class="row">
					<div class="col-md-12">

						<!-- Main Search Container -->
						<div class="main-search-container">
							<h2><?php echo $SECCIONES["LANDING"]["encabezado-principal"][0]; ?></h2>
							
							<!-- Main Search -->
							<div class="main-search-form">
								
								<!-- Type -->
								<div class="search-type">
									<label class="active"><input class="first-tab" name="tab" checked="checked" type="radio" value="">Todos</label>
									<label><input name="tab" type="radio" value="Venta">Venta</label>
									<label><input name="tab" type="radio" value="Renta">Renta</label>
									<div class="search-type-arrow"></div>
								</div>

								
								<!-- Box -->
								<div class="main-search-box">
									
									<!-- Main Search Input -->
									<div class="main-search-input larger-input">
										<input  type="text" ng-keyup="$event.keyCode == 13 ? btn_buscar() : null" class="ico-01" id="autocomplete-input" placeholder="Escribe la Colonia (Ej: Juriquilla, Zibatá, Altozano...)" value=""/>
										<button ng-click="btn_buscar()" class="button">Buscar</button>
									</div>

									<!-- Row -->
									<div class="row with-forms">

										<!-- Property Type -->
										<div class="col-md-4">
											<select data-placeholder="Any Type" class="chosen-select-no-single" >
												<option value="">Todos</option>	
												<option>Departamento</option>
												<option>Casa</option>
												<option>Local</option>
												<option>Oficina</option>
												<option>Terreno</option>
												<option>Bodega</option>
												<option>Preventa</option>
											</select>
										</div>


										<!-- Min Precio -->
										<div class="col-md-4">
											
											<!-- Select Input -->
											<div class="select-input">
												<input type="text" id="minPrecio" placeholder="Min Precio" data-unit="MXN">
											</div>
											<!-- Select Input / End -->

										</div>


										<!-- Max Precio -->
										<div class="col-md-4">
											
											<!-- Select Input -->
											<div class="select-input">
												<input type="text" id="maxPrecio" placeholder="Max Precio" data-unit="MXN">
											</div>
											<!-- Select Input / End -->

										</div>

									</div>
									<!-- Row / End -->


								</div>
								<!-- Box / End -->

							</div>
							<!-- Main Search -->

						</div>
						<!-- Main Search Container / End -->

					</div>
				</div>
			</div>

		</div>
	</div>


	<!-- Content
	================================================== -->
	<div class="container" style="margin-top: 50px;">
		<div class="row">
		
			<div class="col-md-12">
				<h3 class="headline centered margin-bottom-35 margin-top-10">Nuevas propiedades 
					<span> Revisa las nuevas propiedades que tenemos disponibles para ti. </span>
				</h3>
			</div>
			<!-- Carousel -->
			<div class="col-md-12">
				<div class="carousel">
					
					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[0]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[0]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[0]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[0]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->


					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[1]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[1]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[1]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[1]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->

					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[2]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[2]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[2]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[2]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->



				</div>
			</div>
			<!-- Carousel / End -->

			<!-- Carousel -->
			<div class="col-md-12">
				<div class="carousel">
					
					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[3]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[3]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[3]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[3]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->

					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[4]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[4]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[4]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[4]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[4]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->

					<!-- Listing Item -->
					<div class="carousel-item">
						<div class="listing-item">

							<a href="<?php echo $ref_rel . 'propiedad/' . $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>" class="listing-img-container">

								<div class="listing-badges">
									<!-- <span class="featured">Featured</span> -->
									<span class="categoria">
										<?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?>
									</span>
									<span class="like-icon with-tip" ng-click="btn_add_favoritos(<?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>);" id="liked_<?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" data-tip-content="Agregar a favoritos"></span>
								</div>

								<div class="listing-img-content">
									<span class="listing-price">$<?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
									<br><br>
									<span class="listing-price property-name">
										<?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?>
									</span>
								</div>

								<div class="listing-img-content-2 row text-center">
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_ADICIONALES_PRODUCTO"]["m2-construido"]["VALOR"]; ?> m<sup>2</sup> </div>
									<div class="col-md-4" style="border-right: 1px solid white;"><?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_ADICIONALES_PRODUCTO"]["num-dormitorios"]["VALOR"]; ?> dorm. </div>
									<div class="col-md-4"><?php echo $PRODUCTO_NUEVO_DICT[5]["DATOS_ADICIONALES_PRODUCTO"]["num-banhios"]["VALOR"]; ?> baño(s) </div>
								</div>

								<div class="listing-carousel">
									<div>
										<img src="<?php echo $global_public_repo .'/'. $PRODUCTO_NUEVO_DICT[5]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="">
									</div>

									<?php 
										$max_files = 4;
										if (count($PRODUCTO_NUEVO_DICT[5]["FOTOS_PRODUCTO"]) < $max_files) {
											$max_files = count($PRODUCTO_NUEVO_DICT[5]["FOTOS_PRODUCTO"]);
										}
										for ($i=0; $i < $max_files; $i++) { 
											echo '<div>';
											echo '	<img src="'.$global_public_repo .'/foto_producto/'. $PRODUCTO_NUEVO_DICT[5]["FOTOS_PRODUCTO"][$i]["IMAGEN"] . '" alt="">';
											echo '</div>';
										}
									?>
								</div>

							</a>

						</div>

					</div>
					<!-- Listing Item / End -->
					
				</div>
			</div>
			<!-- Carousel / End -->
			<div class="col-md-12">
			<a href="<?php echo $ref_rel; ?>busqueda" class="button margin-top-25">Ver más propiedades</a>
			</div>
		</div>
	</div>


<section class="fullwidth margin-top-105">
	
	<h3 class="headline-box"><?php echo $SECCIONES["LANDING"]["servicios"][0]; ?></h3>

	<div class="container" style="margin-top: 50px;">
		<div class="row">

			<div class="col-md-6">
				<?php echo $SECCIONES["LANDING"]["remodelacion"][0]; ?>
			</div>
			<div class="col-md-6">

				<!-- Blog Post -->
				<div class="blog-post main-page">
					
					<!-- Content -->
					<div class="post-content" style="height: 290px;">
						<h3><a><?php echo $SECCIONES["LANDING"]["remodelacion"][1]; ?></a></h3>

						<p style="text-align: justify;"><?php echo $SECCIONES["LANDING"]["remodelacion"][2]; ?></p>

						<a href="<?php echo $ref_rel; ?>remodelacion" class="read-more">Ver más<i class="fa fa-angle-right"></i></a>
					</div>

				</div>
				<!-- Blog Post / End -->

			</div>
		</div>		
	</div>
			
	<!-- Content -->
	<div class="container">
		<div class="row">

			<div class="col-md-4 col-sm-4">
				<!-- Icon Box -->
				<div class="icon-box-custom">
					<h3><?php echo $SECCIONES["LANDING"]["comercializacion"][0]; ?></h3>
					<p><?php echo $SECCIONES["LANDING"]["comercializacion"][1]; ?></p>
					<a href="<?php echo $ref_rel; ?>comercializacion" class="read-more">Ver más<i class="fa fa-angle-right"></i></a>
				</div>
			</div>

			<div class="col-md-4 col-sm-4">
				<!-- Icon Box -->
				<div class="icon-box-custom">
					<h3><?php echo $SECCIONES["LANDING"]["administracion"][0]; ?></h3>
					<p><?php echo $SECCIONES["LANDING"]["administracion"][1]; ?></p>
					<a href="<?php echo $ref_rel; ?>administracion" class="read-more">Ver más<i class="fa fa-angle-right"></i></a>
				</div>
			</div>

			<div class="col-md-4 col-sm-4">
				<!-- Icon Box -->
				<div class="icon-box-custom">
					<h3><?php echo $SECCIONES["LANDING"]["consultoria"][0]; ?></h3>
					<p><?php echo $SECCIONES["LANDING"]["consultoria"][1]; ?></p>
					<a href="<?php echo $ref_rel; ?>consultoria" class="read-more">Ver más<i class="fa fa-angle-right"></i></a>
				</div>
			</div>

		</div>
	</div>
</section>



<!-- Container -->
<div class="container" style="margin-bottom: 50px;">
	<div class="row">

		<div class="col-md-12">
			<h3 class="headline centered margin-bottom-35 margin-top-10"><?php echo $SECCIONES["LANDING"]["municipios"][0]; ?> 
				<span><?php echo $SECCIONES["LANDING"]["municipios"][1]; ?> </span>
			</h3>
		</div>
		
		<div class="col-md-4">

			<!-- Image Box -->

			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][3]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][2]; ?>">

				<!-- Badge -->
				<div class="listing-badges">
					<span class="featured">Capital</span>
				</div>

				<div class="img-box-content h-fixed visible"> 
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>14 Properties</span> -->
				</div>
			</a>

		</div>	
			
		<div class="col-md-4">

			<!-- Image Box -->
			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][5]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][4]; ?>">
				<div class="img-box-content h-fixed visible">
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>24 Properties</span> -->
				</div>
			</a>

		</div>	

		<div class="col-md-4">

			<!-- Image Box -->
			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][7]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][6]; ?>">
				<div class="img-box-content h-fixed visible">
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>24 Properties</span> -->
				</div>
			</a>


		</div>	
			
		<div class="col-md-4">

			<!-- Image Box -->
			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][9]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][8]; ?>">
				<div class="img-box-content h-fixed visible">
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>24 Properties</span> -->
				</div>
			</a>


		</div>

		<div class="col-md-4">

			<!-- Image Box -->
			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][11]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][10]; ?>">
				<div class="img-box-content h-fixed visible">
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>24 Properties</span> -->
				</div>
			</a>


		</div>

		<div class="col-md-4">

			<!-- Image Box -->
			<?php $json=json_decode($SECCIONES["LANDING"]["municipios"][13]);?>
			<a href="<?php echo $json->link;?>" class="img-box h-fixed" data-background-image="<?php echo $global_public_repo . '/' . $SECCIONES["LANDING"]["municipios"][12]; ?>">
				<div class="img-box-content h-fixed visible">
					<h5><?php echo $json->texto;?> </h5>
					<!-- <span>24 Properties</span> -->
				</div>
			</a>


		</div>

	</div>
</div>
<!-- Container / End -->
