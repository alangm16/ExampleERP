<style type="text/css">
	h1{
		font-size: 10px;
	}
	a:hover{
		color: blue;
		cursor: pointer;
	}
	
	body{
	/*background-color: <?php echo $SECCIONES["LIBRERIA"]["fondo-color"][0]; ?>;*/
	background-color: #fff;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["LIBRERIA"]["color-txt"][0]; ?>!important;
	}
	.btn-producto span:first-letter {
    text-transform: uppercase;
	}

	.caracteristicas-container {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
		gap: 20px;
		padding: 0;
		list-style-type: none; 
	}

	.caracteristicas-item {
		box-sizing: border-box;
		display: flex;
		text-align: center;
		flex-direction: column;
		align-items: center;
		height: 100px; 
	}

	.caracteristicas-item p{
		font-size: x-small !important;
	}

	.caracteristicas-item h2{
		margin-top: 5px;
	}

</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div id="vue-producto" v-cloak>
<!-- Main wrapper -->
	<div class="wrapper" id="wrapper">
		<!-- Start Bradcaump area -->
		<div class="ht__bradcaump__area bg-image--4 txt-color">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="bradcaump__inner text-center">
							<h2 class="bradcaump-title" style="color: white !important;">Libros</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Bradcaump area -->
		<!-- Start main Content -->
		<div>
			<div class="maincontent pt--80 pb--55">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-12">

						
							<div class="">
								<div class="row">

									<div class="col-lg-6 col-12 txt-color ">
										<div class="d-flex justify-content-center">
											<div class=" col-7">
												<div class="" data-nav="thumbs">
														<a>
															<img v-if="detalles_producto.IMAGEN" :src="'<?php echo str_replace('/public', '/nodum/inventario-productos/', $global_public_repo); ?>' + this.detalles_producto.IMAGEN" style="max-width: 100%;!important; box-shadow: 10px 0px 10px rgba(0, 0, 0, 0.5);" alt="" />
															<img v-else src="<?php echo $ref_rel; ?>assets/images/no-image-available.png" style="max-width: 100%;!important; box-shadow: 10px 0px 10px rgba(0, 0, 0, 0.5);" alt="" />
														</a>
												</div>
											</div>
										</div>
									</div>
									

									<div class="col-lg-6 col-12" >

										<div class="product__info__main">

											<h1>{{this.detalles_producto.NOMBRE_PRODUCTO}}</h1>

											<div class="price-box txt-color d-flex justify-content-between align-items-center w-100">
												<span v-if="this.cantidad == 1" class="align-self-center">
													${{this.detalles_producto.PRECIO_REFERENCIA}}
												</span>

												<div v-else class="align-self-center">
													<span>${{this.detalles_producto.PRECIO_REFERENCIA * this.cantidad}}</span>
													${{this.detalles_producto.PRECIO_REFERENCIA}} x {{this.cantidad}}
												</div>

												<div class="d-flex flex-column align-items-stretch w-80" style="max-width: 200px;">
													<div class="product-qty-form">
														<div class="input-group w-80" style="position: relative; z-index: 1;">
															<input class="form-control" v-model="this.cantidad" type="number" min="1" max="10000000">
															<button class="quantity-plus btn btn-outline-secondary" @click="cambiar_cantidad(1)">+</button>
															<button class="quantity-minus btn btn-outline-secondary" @click="cambiar_cantidad(-1)">-</button>
														</div>
													</div>

													<button class="btn btn-primary btn-producto w-80 mt-1 text-white" @click.prevent="agregar_productos_carrito({ID_PRODUCTO: id_producto, CANTIDAD: cantidad})">
														Añadir al carrito
													</button>
												</div>
											</div>


											<div class="product__info__detailed txt-color">
												<div class="pro_details_nav nav justify-content-start" role="tablist">
													<a :class="'nav-item nav-link ' + this.nav_details[0]" @click="cambiar_nav('nav-details')">DETALLES</a>
													<a :class="'nav-item nav-link ' + this.nav_descripcion[0]" @click="cambiar_nav('nav-descripcion')">MÁS DE ESTE LIBRO</a>
												</div>
												<div class="tab__container">
													
													<div :class="'pro__tab_label tab-pane fade show active ' + this.nav_details[1]" id="nav-details" role="tabpanel">
														<div class="description__attribute">
															<ul class="caracteristicas-container">
																<li class="caracteristicas-item">
																	SKU
																	<h2 class="bi bi-upc"></h2>
																	<p><strong>{{this.detalles_producto.SKU}}</strong></p>
																</li>
																<li class="caracteristicas-item">
																	Categoria
																	<h2 class="bi bi-tag"></h2>
																	<p><strong>{{this.detalles_producto.CATEGORIA}}</strong></p>
																</li>
																<li v-for="c in caracteristicas" class="caracteristicas-item">
																	{{c.CARACTERISTICA}}
																	<h2 :class="c.ICON"></h2>
																	<p><strong>{{c.DETALLE}}</strong></p>
																</li>
															</ul><br>
														</div>
													</div>
											
													<div :class="'pro__tab_label tab-pane fade show active '  + this.nav_descripcion[1]" id="nav-descripcion" role="tabpanel">
														<div class="description__attribute">
															<p>{{this.detalles_producto.DESCRIPCION}}</p>
														</div>
													</div>
													
												</div>
											</div>

										</div>
									</div>						
								</div>
							</div>
							
							
							<div class="col-lg-3 col-12 txt-color d-none">
								<div class="shop__sidebar">
									<aside class="wedget__categories poroduct--cat">
										<h3 class="wedget__title">Categorias</h3>
										<ul>
												<?php	
													sort($resultado);								
													foreach($resultado as $key => $categoria): 
															if($key===10){
																break;
															}
															echo "<li>";
															$cadena = $categoria['CATEGORIA'];
															$subcadena = substr($cadena,0,30);
															$link = $ref_rel.'libreria/'.urlencode($subcadena);
															echo '<a href="'.$link .'">'.$subcadena.'<br>'.'</a>';
															echo "</li>";
													endforeach;
												?>
										</ul>
									</aside>
									<aside class="wedget__categories poroduct--cat">
										<h3 class="wedget__title">Editoriales</h3>
										<ul>
												<?php	
													sort($resultado2);								
													foreach($resultado2 as $key => $editorial): 
															if($key===4){
																break;
															}
															echo "<li>";
															$cadena = $editorial['VALOR'];
															$subcadena = substr($cadena,0,30);
															$link = $ref_rel.'libreria/'.urlencode($subcadena);
															echo '<a href="'.$link.'">'.$subcadena.'<br>'.'</a>';
															echo "</li>";
													endforeach;
													if(count($resultado2)>4){
														echo '<br><span style="cursor: pointer !important;font-weight: bold !important;"><a data-toggle="modal" data-target="#modal-editar-usuario" class="text-danger text-uppercase">ver mas...</a></span';
													}
												?>
										</ul>
									</aside>
									
									<!-- etiquetas del producto -->
									<aside class="wedget__categories poroduct--cat">
										<h3 class="wedget__title">etiquetas</h3>
										<ul>
												<?php	
												$etiquetas = $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ETIQUETAS"];
												$Sep = explode(",", $etiquetas);
													sort($Sep);								
													foreach($Sep as $key => $etiqueta): 
															if($key===4){
																break;
															}
															echo "<li>";
															$cadena = $etiqueta['VALOR'];
															$subcadena = substr($cadena,0,30);
															$link = $ref_rel.'libreria/'.urlencode($etiqueta);
															echo '<a href="'.$link.'">'.$etiqueta.'<br>'.'</a>';
															echo "</li>";
													endforeach;
													if(count($Sep)>4){
														echo '<br><span style="cursor: pointer !important; font-weight: bold !important;"><a data-toggle="modal" data-target="#modal-etiquetas" class="text-danger text-uppercase">ver mas...</a></span';
													}
												?>
										</ul>
									</aside>
									
								</div>
							</div>	

						
							<div class="wn__related__product pt--80 pb--50  d-none">
								<div class="section__title text-center txt-color">
									<h2 class="title__be--2">Productos Relacionados</h2>
								</div>
								<div class="tab__container" >						
									<div class="shop-grid tab-pane fade show active" id="nav-grid" role="tabpanel">
										<div class="row">
											<?php	
																
												foreach($libros as $key => $libro): 
													$permalink = $libro['PERMALINK'];
													$titulo = $libro['NOMBRE'];
													$precio_venta = $libro['PRECIO'];
													$precio_original = $libro['PRECIO_ORIGINAL'];
													$autor = $libro['VALOR'];
													$portada = $libro["URL_IMAGEN_META"];
													$cubierta = $libro["IMAGEN"];
													if($cubierta == "" || $cubierta == " "){
														$cover = $ref_rel."assets/images/no-cover.jpg";
													}
													else if ($libro["IMAGEN"] != " " || $libro["IMAGEN"] != ""){
														$cover = $global_public_repo.'/'.$libro["IMAGEN"];
													} else if ($portada != "" || $portada != " "){
														$cover = $portada.'?access_token='.$accesstoken;
													}
														if($precio_original == 0 || $precio_original == ""){												
															echo '
															<div class="product product__style--4 col-lg-4 col-md-4 col-sm-6 col-12" >
																<div class="div_books_display product__thumb txt-color">											
																<a href="'.$ref_rel.'producto/'.$permalink.'"><img src="'.$cover.'" alt="product image" class="image_books_display"></a>
																<div class="hot__box color--2">
															<span class="hot-label">NUEVO</span>
														</div>
																</div>
																<div class="data_books_display txt-color">
																	<a href="'.$ref_rel.'producto/'.$permalink.'" style="font-weight: 700;font-size: 18px;line-height: 1.35;">'.$titulo.'</a>
																	<p class="text-muted">'.$autor.'</p>
																</div>
																<div class="container">
																	<ul class="prize d-flex justify-content-center">
																		<li class="lods-of-emone">$'.$precio_venta.'</li>														
																	</ul>
																</div>
															</div>
															';
														}
														else{												
															echo '
															<div class="product product__style--3 col-lg-4 col-md-4 col-sm-6 col-12" >
																<div class="div_books_display txt-color">											
																<a href="'.$ref_rel.'producto/'.$permalink.'"><img src="'.$cover.'" alt="product image" class="image_books_display"></a>
																</div>
																<div class="data_books_display txt-color">
																	<a class="txt-color" href="'.$ref_rel.'producto/'.$permalink.'" style="font-weight: 700;font-size: 18px;line-height: 1.35;">'.$titulo.'</a>
																	<p class="text-muted txt-color">'.$autor.'</p>
																</div>
																<div class="container ">
																	<ul class="prize d-flex justify-content-center">
																		<li class="lods-of-emone">$'.$precio_venta.'</li>
																		<li class="pl-2 old-precio text-danger">$'.$precio_original.'</li>
																	</ul>
																</div>													
															</div>
															';
														}

													
												endforeach;
											?>
										</div>	
									</div>
								</div>
							</div>


						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
	

<?php
	require_once ("footer.php");
?>
