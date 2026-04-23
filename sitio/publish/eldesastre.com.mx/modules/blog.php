<?php
		$opts_get_info = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n" 
        ]
    ];

    $b_autor = $_REQUEST["autor"];
		$opts_get_info = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$token." \r\n",                         
        ]
    ];    
    $context_info = stream_context_create($opts_get_info);
    $get_data = file_get_contents($global_apiserver.'/public/blog/articulos/search/?b='.urlencode($b_autor), false, $context_info);
    $articulos_buscados = json_decode($get_data,true)["data"];
?>
<style>
	body{
	background-color: <?php echo $SECCIONES["BLOG"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["BLOG"]["color-txt"][0]; ?>!important;
	}
	::placeholder{
		color: <?php echo $SECCIONES["BLOG"]["color-txt"][0]; ?>;
	}
</style>

	<div class="ht__bradcaump__area bg-image--6">
			<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="bradcaump__inner text-center">
								<h2 class="bradcaump-title">Blog</h2>
							</div>
						</div>
					</div>
			</div>
	</div>
	<!-- End Slider area -->
			<!-- Start Blog Area -->
			<div class="txt-color">
				<div class="page-blog section-padding--lg blog-sidebar right-sidebar">
					<div class="container">
						<div class="row">
							<div class="col-lg-9 col-12" >
								<div class="blog-page">
									<div class="page__header">
										<h2>ARTÍCULOS</h2>
									</div>
									<!-- Start Single Post -->								
									<?php
											foreach ($articulos_buscados as $key => $value) {					
									echo '<article class="blog__post d-flex flex-wrap">';
										echo '<div class="thumb col-3">';
											echo '<a>';
												echo '<img src="'.$global_public_repo.'/'.$value["IMAGEN"].'" alt="Imagen articulo">';
											echo '</a>';
										echo '</div>';
										echo '<div class="content">';
											echo '<h4><a href="'.$ref_rel.'articulo/'.$value["PERMALINK"].'">'.$value["TITULO_ARTICULO"].'</a></h4>';
											echo '<ul class="post__meta">';
												echo '<li>Publicado por : <a>'.$value["AUTOR_ARTICULO"].'</a></li>';
												echo '<li class="post_separator">/</li>';
												echo '<li>'.$value["FECHA_PUBLICACION"].'</li>';
											echo '</ul>';
											echo '<p>'.$value["RESUMEN"].'</p>';
											echo '<div class="blog__btn">';
												echo '<a href="'.$ref_rel.'articulo/'.$value["PERMALINK"].'">Leer más</a>';
											echo '</div>';
										echo '</div>';
									echo '</article>';
									}
											?>							
									<!-- End Single Post -->
								</div>
								<!-- <ul class="wn__pagination">
									<li class="active"><a href="#">1</a></li>
									<li><a href="#">2</a></li>
									<li><a href="#">3</a></li>
									<li><a href="#">4</a></li>
									<li><a href="#"><i class="zmdi zmdi-chevron-right"></i></a></li>
								</ul>-->
							</div>
							<div class="col-lg-3 col-12 md-mt-40 sm-mt-40">
								<div class="wn__sidebar">
									<!-- Start Single Widget -->
									<aside class="widget search_widget">
										<h3 class="widget-title">BUSCAR</h3>	
										<form>
											<div class="form-input">
												<input type="text" placeholder="Buscando..." id="busqueda">
												<button type="button" onclick="redireccionar()">
														<i class="fa fa-search"></i>		
												</button>
											</div>
										</form>
										<script>
											const redireccionar = () => {
												let busqueda = document.getElementById('busqueda').value;
												window.location.assign("<?php echo $ref_rel.'resultados&b='?>"+busqueda); 
											}
											document.getElementById('busqueda').addEventListener("keyup", function(event) {
												if (event.key === "Enter") {
													redireccionar();
												}
												});
										</script>
									</aside>
									<!-- End Single Widget -->
									<!-- Start Single Widget -->
									<aside class="widget recent_widget">
										<h3 class="widget-title">Últimos artículos</h3>
										<div class="recent-posts">
											<ul>
												<?php
													foreach ($articulos_destacados as $key => $value) {
														?>
												<li>
													<div class="post-wrapper d-flex">
														<div class="thumb">
															<a href="<?php echo $ref_rel.'articulo/'.$value["PERMALINK"]; ?>"> <?php echo '<img src="'.$global_public_repo.'/'.$value["IMAGEN"].'" alt="Imagen articulo">'; ?> </a>
														</div>
														<div class="content">
															<h4><a href="<?php echo $ref_rel.'articulo/'.$value["PERMALINK"]; ?>"> <?php echo $value["TITULO_ARTICULO"] ?></a></h4>
															<p> <?php echo $value["FECHA_PUBLICACION"] ?> </p>
														</div>
													</div>
												</li>
											<?php }	?>
											</ul>
										</div>
									</aside>
									<!-- End Single Widget -->
									<!-- Start Single Widget -->
									<!-- <aside class="widget comment_widget">
										<h3 class="widget-title">COMENTARIOS</h3>
										<ul>
											<li>
												<div class="post-wrapper">
													<div class="thumb">
														<img src="images/blog/comment/1.jpeg" alt="Comment images">
													</div>
													<div class="content">
														<p>demo says:</p>
														<a href="#">Quisque semper nunc vitae...</a>
													</div>
												</div>
											</li>
											<li>
												<div class="post-wrapper">
													<div class="thumb">
														<img src="images/blog/comment/1.jpeg" alt="Comment images">
													</div>
													<div class="content">
														<p>Admin says:</p>
														<a href="#">Curabitur aliquet pulvinar...</a>
													</div>
												</div>
											</li>
											<li>
												<div class="post-wrapper">
													<div class="thumb">
														<img src="images/blog/comment/1.jpeg" alt="Comment images">
													</div>
													<div class="content">
														<p>Irin says:</p>
														<a href="#">Quisque semper nunc vitae...</a>
													</div>
												</div>
											</li>
											<li>
												<div class="post-wrapper">
													<div class="thumb">
														<img src="images/blog/comment/1.jpeg" alt="Comment images">
													</div>
													<div class="content">
														<p>Boighor says:</p>
														<a href="#">Quisque semper nunc vitae...</a>
													</div>
												</div>
											</li>
											<li>
												<div class="post-wrapper">
													<div class="thumb">
														<img src="images/blog/comment/1.jpeg" alt="Comment images">
													</div>
													<div class="content">
														<p>demo says:</p>
														<a href="#">Quisque semper nunc vitae...</a>
													</div>
												</div>
											</li>
										</ul>
									</aside>-->
									<!-- End Single Widget -->
									<!-- Start Single Widget -->							
									<aside class="widget category_widget">
										<h3 class="widget-title">Secciones</h3>
										<ul>
											<?php
													$opts_get_info = [
													"http" => [
														"method" => "GET",
														"header" => 
															"token: ".$token." \r\n"
													]
												];
												$context_info = stream_context_create($opts_get_info);
												$get_data = file_get_contents($global_apiserver.'/public/blog/articulos/categorias/', false, $context_info);
												$articulos = json_decode($get_data,true)["data"]; 	
												foreach ($articulos as $keycat => $valuecat) {	
												echo '<li><a href="'.$ref_rel.'resultados&b='.$valuecat["CATEGORIA"].'">'.$valuecat["CATEGORIA"].'</a></li>';
												}
											?>
									</aside>							
									<!-- End Single Widget -->
									<!-- Start Single Widget -->
									<!--<aside class="widget archives_widget">
										<h3 class="widget-title">ARCHIVOS</h3>
										<ul>
											<li><a href="#">March 2015</a></li>
											<li><a href="#">December 2014</a></li>
											<li><a href="#">November 2014</a></li>
											<li><a href="#">September 2014</a></li>
											<li><a href="#">August 2014</a></li>
										</ul>
									</aside>-->
									<!-- End Single Widget -->
								</div>
							</div>
						</div>
					</div>
				</div>
			<!-- End Blog Area -->
		</div>