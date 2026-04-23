<script type="text/javascript">
<?php
	$busqueda = $_REQUEST["b"];
    echo "var global_busqueda = '". $busqueda ."'; ";
?>
</script>

<div class="kotha-default-content" id="position_r" ng-controller="resultados_controller" ng-init="init();" >
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12 height_div">
				<h2 class="titulo" id="titulo_resultados" ng-cloak>Resultados de busqueda: "{{busqueda}}" </h2>
				<div class="row">
					<div class="blogContainer" ng-cloak>
						<div class="col-md-3 design tarjeta-principal" ng-repeat="articulo in obj_articulos" style="padding-right: 5px; padding-left: 10px;">

							<article class="single-blog-mainpage post-grid" id="tarjeta_principal">
								<div class="post-thumb">
									<a href="<?php echo $ref_rel; ?>articulo/{{articulo.PERMALINK}}">
										<img ng-src="<?php echo $global_public_repo ?>/{{articulo.IMAGEN}}" alt="" id="img_single_post">
									</a>
								</div>
								<div class="post-content" style="padding:25px;">
									<div class="entry-header text-uppercase" style="margin-bottom:0px;height:45px;">
										<a href="<?php echo $ref_rel; ?>articulo/{{articulo.PERMALINK}}" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">{{ articulo.TITULO_ARTICULO | uppercase }}</a>
									</div>
									<div class="entry-content" style="margin-top: 20px;">
										<p class="interlineado_ch" style="font-size:14px;">
											{{ articulo.RESUMEN }}
										</p>
									</div>
									<div class="post-meta text-center">
										<ul class="list-inline author-meta">
											<li class="author">Por <a href="#"> {{ articulo.AUTOR_ARTICULO}} </a></li>
											<li class="date">  el {{articulo.FECHA_CREACION | parseDate | date : "dd-MM-yyyy"}} </li>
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