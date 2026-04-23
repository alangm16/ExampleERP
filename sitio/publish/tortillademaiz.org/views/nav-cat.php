<script type="text/javascript">
<?php
	$cat = $_REQUEST["cat"];
	$sub = $_REQUEST["sub"];
    echo "var cat = '". $cat ."'; ";
    echo "var sub = '". $sub ."'; ";
?>
</script>

<div class="kotha-default-content" id="position_r" ng-controller="nav-cat_controller" ng-init="init();">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="blogFilter text-center text-uppercase">
					<ul class="list-inline">
						<li><a href="#" ng-click="filtro_subcategoria();">Todas</a></li>
						<li ng-repeat="subcategoria in obj_subcategorias">
							<a href="#" ng-click="filtro_subcategoria(subcategoria.TITULO);">{{ subcategoria.TITULO }}</a>
						</li>
					</ul>
				</div>
				<div class="row">
					<div class="blogContainer">
						<div class="col-sm-4" ng-repeat="articulo in obj_articulos | filter:valor_subcategoria">
							<article class="portfolio portfolio-2 post-grid">
								<div class="post-thumb">
									<a href="single-page.html"><img ng-src="http://codeart.mx/dev/cleverblog/api/img/articulos/{{articulo.IMAGEN}}" alt=""></a>
									<div class="post-thumb-overlay text-center">
										<div class="text-uppercase text-center">
											<a href="single-portfolio.html"><i class="fa fa-link"></i></a>
											<a href="assets/images/gl-1.jpg" data-rel="prettyPhoto[gallery]" ><i class="fa fa-search"></i></a>
										</div>
									</div>
								</div>
								<div class="post-content">
									<div class="entry-header text-center text-uppercase">
										<h6><a href="#"> {{ articulo.SUBCATEGORIA | uppercase }}</a></h6>
										<h2 class="entry-title"><a href=" ">{{ articulo.TITULO | uppercase }}</a></h2>
									</div>
									<div class="entry-content">
										<p>{{ articulo.TEXTO | limitTo:150 }}</p>
									</div>
									<div class="post-meta">
										<ul class="pull-left list-inline author-meta">
											<li class="author">Por <a href="#">{{ articulo.AUTOR}} </a></li>
											<li class="date"> En {{articulo.FECHA}}</li>
										</ul>
										<ul class="pull-right list-inline social-share">
											<li><a href="#"><i class="fa fa-facebook"></i></a></li>
											<li><a href="#"><i class="fa fa-twitter"></i></a></li>
											<li><a href="#"><i class="fa fa-pinterest"></i></a></li>
											<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
											<li><a href="#"><i class="fa fa-instagram"></i></a></li>
										</ul>
									</div>
								</div>
							</article>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>