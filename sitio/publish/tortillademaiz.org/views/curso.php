<script type="text/javascript">
<?php
    $id = $_REQUEST["id"];

    echo "var global_id_curso = '" . $id . "'; ";
?>
</script>
<div class="container-fluid" id='articulo' ng-controller="curso_controller" ng-init="init();">
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">
				<div class="post-thumb" style=" margin-left: 0px;">
					<div class="col-md-12">	
						<div class="col-md-6">
							<p class="subtitulo text-uppercase" ng-cloak>{{curso[0].NOMBRE}}</p>
						</div>
						<div class="col-md-6">
							<p class="subtitulo">DESCRIPCIÓN:</h3>
						</div>
					</div>
				</div>
				<div class="post-content" style="padding-left: 0px;">
					<div class="entry-header text-center" style="margin-bottom: 30px;">
						<div class="col-md-6">
							<img class="img-responsive" <?php echo "ng-src='".$global_apiserver."/img/cursos/principal/{{curso[0].IMAGEN}}'" ?> alt="curso">
						</div>
						<div class="col-md-6">
							
							<p class="parrafo" ng-cloak>
									{{curso[0].DESCRIPCION}}
							</p>
						</div>
					</div>
					<div class="entry-content">
						<!--Contenido e Indicaciones-->
						<div class="col-md-12" style="margin-top: 20px; padding: 0px;">
							<div class="col-md-7">
								<span class="titulo p-titulo" style="margin-bottom: 10px;">CONTENIDO:</span>
								<div class="col-md-12 curso_contenido">
									
								</div>
							</div>
						</div>
						<!--Fechas y políticas de cancelacionm-->
						<div class="col-md-12" style="margin-top: 20px; padding: 0px;">
							<div class="col-md-7">
								<span class="titulo p-titulo" style="margin-bottom: 10px;">INFORMACIÓN GENERAL:</span>
								<div class="col-md-12 col-xs-12" style="padding-left: 0px;">
									<div class="col-md-1 col-xs-2" style="padding-left: 5px;">
										<p class="parrafo">
											<i class="fa fa-dollar" style="font-size: 30px">
											</i>
										</p>
									</div>
									<div class="col-md-9 col-xs-9" style="padding-left: 0px;">
										<p class="parrafo" style="margin-top: 6px; margin-bottom: 0px;">
											<span ng-cloak>{{curso[0].PRECIO}}</span>
										</p>
									</div>
								</div>
								<div class="col-md-12 col-xs-12" style="padding-left: 0px;">
									<div class="col-md-1 col-xs-2" style="padding-left: 5px;">
										<p class="parrafo">
											<i class="fa fa-calendar" style="font-size: 30px"></i>
										</p>
									</div>
									<div class="col-md-9 col-xs-9" style="padding-left: 0px;">
										<p class="parrafo" style="margin-top: 6px; margin-bottom: 0px;">
											<span ng-cloak>{{curso[0].FECHA_INICIO}}</span>
										</p>
									</div>
								</div>
								<div class="col-md-12 col-xs-12" style="padding-left: 0px;">
									<div class="col-md-1 col-xs-2" style="padding-left: 5px;">
										<p class="parrafo">
											<i class="fa fa-clock-o" style="font-size: 30px">
											</i>
										</p>
									</div>
									<div class="col-md-9 col-xs-9" style="padding-left: 0px;">
										<p class="parrafo" style="margin-top: 6px; margin-bottom: 0px;">
											<span ng-cloak>{{curso[0].HORA_INICIO}}</span>
										</p>
									</div>
								</div>
								<div class="col-md-12 col-xs-12" style="padding-left: 0px;">
									<div class="col-md-1 col-xs-2" style="padding-left: 5px;">
										<p class="parrafo">
											<i class="fa fa-map-marker" style="font-size: 30px">
											</i>
										</p>
									</div>
									<div class="col-md-9 col-xs-9" style="padding-left: 0px;">
										<p class="parrafo" style="margin-top: 6px; margin-bottom: 0px;">
											<span ng-cloak>{{curso[0].LUGAR}}</span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-12" style="margin-top: 20px; padding: 0px;">
							<div class="col-md-6 dead-300">
								<span class="titulo p-titulo " style="margin-bottom: 10px;">IMPARTIDO POR:</span>
								<div class="col-md-12 col-xs-12" style="padding: 0px;">
									<div class="col-md-4 col-xs-4" style="padding: 0px;" ng-repeat="i in curso[1]">
										<img class="img-responsive" <?php echo "ng-src='".$global_apiserver."/img/cursos/instructores/{{i.FOTO}}'" ?> alt="curso">
										<p class="parrafo-black" style="line-height: 13px;" ng-cloak>
											{{i.NOMBRE_COMPLETO}}
										</p>
									</div>
								
								</div>
							</div>
						</div>
						<div class="col-md-12" style="margin-top: 20px; padding: 0px;">
							<div class="col-md-12 dead-300">
								<span class="titulo p-titulo" style="margin-bottom: 10px;">RECOMENDACIONES:</span>
								<div class="col-md-12 curso_recom">
									
								</div>
							</div>
						</div>
						<div class="col-md-12 life-300"  style="margin-top: 15px; padding: 0px;">
							<div class="col-md-5">
								<span class="titulo p-titulo" style="margin-bottom: 10px;">RECOMENDACIONES:</span>
								<div class="col-md-12 curso_recom">
									
								</div>
							</div>
						</div>
						<div class="col-xs-12 life-300" style="margin-top: 15px; padding: 0px;">
							<div class="col-md-5">
								<span class="titulo p-titulo" style="margin-bottom: 10px;">IMPARTIDO POR:</span>
								<div class="col-md-12 col-xs-12" style="padding: 0px;">
									<div class="col-md-4 col-xs-4" style="padding: 0px;" ng-repeat="i in curso[1]">
										<img class="img-responsive" <?php echo "ng-src='".$global_apiserver."/img/cursos/instructores/{{i.FOTO}}'" ?> alt="curso">
										<p class="parrafo-black" style="line-height: 13px;" ng-cloak>
											{{i.NOMBRE_COMPLETO}}
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>	
		</div>		
	</div>
</div>
