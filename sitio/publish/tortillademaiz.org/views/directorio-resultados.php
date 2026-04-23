<?php
$get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
$poster = json_decode($get_publicidad_poster)->data;
$get_publicidad_poster2 = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
$poster2 = json_decode($get_publicidad_poster2)->data;
?>

<script type="text/javascript">
	<?php
	$busqueda = $_REQUEST["b"];
	echo "var global_busqueda = '". $busqueda ."'; ";
	$categoria = $_REQUEST["cat"];
	echo "var global_categoria = '". $categoria ."'; ";
	$ubicacion = $_REQUEST["ubi"];
	echo "var global_ubicacion = '". $ubicacion ."'; ";
	?>
</script>

<div class="kotha-default-content main-content" id="position_r" ng-controller="directorio_resultados_controller" ng-init="init();" >
	<div class="container-fluid main-content">
		<div class="row">
			<!--<div class="col-md-12 height_div">-->
				<div class="col-md-12 height_div" style="padding: 22px;">
					<h2 class="titulo" id="titulo_resultados" ng-cloak>Busqueda: "{{busqueda}}" &nbsp;&nbsp; Categoría: "{{categoria}}" &nbsp;&nbsp; Ubicación: "{{ubicacion}}"</h2>
					<h2 class="titulo" id="titulo_no_resultados" hidden style="text-align: center;">NO HAY RESULTADOS</h2>
					<div class="resultados_controllerow" ng-repeat="(key,articulo) in obj_articulos">
						<div id="proyectos" class="blogContainer" >
							<div class="col-md-3 design tarjeta-principal tarjeta"  style="padding-right: 5px; padding-left: 10px;">
								<article class="single-blog-mainpage post-grid" id="tarjeta" >
									<div class="post-thumb">
										<a href="" ng-click="ver_proyecto('<?php echo $ref_rel; ?>directoriodelmaiz/', key, articulo.PERMALINK,'', '' )">
											<img ng-src="<?php echo $global_public_repo ?>/{{articulo.IMAGEN_PRINCIPAL}}" alt="" id="img_single_post" style="width: 347px;height: 245px;">
										</a>
									</div>
									<div class="post-content" style="padding:25px;">
										<div class="entry-header text-uppercase" style="margin-bottom:0px;">
											<a href="" ng-click="ver_proyecto('<?php echo $ref_rel; ?>directoriodelmaiz/', key, articulo.PERMALINK,'', '' )" class="post-cat titulo_ARTICULO" style="font-size: 15px;font-weight: 900; line-height:20px; text-align:center; display: block;">{{ articulo.NOMBRE_PROYECTO | uppercase }}</a>
										</div>

										<div class="entry-content" style="margin-top: 10px;">
											<p class="interlineado_ch" style="font-size:14px; ">
												{{ articulo.DESCRIPCION_PROYECTO }}
											</p>
										</div>

										<div class="entry-content" style="margin-top: 20px;">
											<p class="interlineado_ch" style="font-size:14px;">
												<i ng-if="articulo.DIRECCION_COMPLETA" style="color: #ca115e;" class="fa fa-map-marker"></i>
												{{ articulo.DIRECCION_COMPLETA }}
											</p>
										</div>
										<div class="entry-content" style="margin-top: 20px;">
											<p class="interlineado_ch" style="font-size:14px;">
												<i ng-if="articulo.TELEFONO" style="color: #ca115e;" class="fa fa-phone"></i>
												{{ articulo.TELEFONO }}

											</p>
										</div>

										<!-- <div class="post-meta text-center" style="margin-bottom: -10%; margin-left: 50%;">
											<ul class="list-inline author-meta">
												<li class="author"> </a></li>
												<li class="date">{{articulo.FECHA_CREACION | parseDate | date : "dd/MM/yyyy"}} </li>
											</ul>
										</div> -->
									</div>
								</article>
							</div>
							<aside ng-if="(key+1)%resultados==0 || obj_articulos.length<7 && (key+1)%4==0 " class="widget add-widget text-center dead-300 publicidad-mobile display" id="publicidad-banner">
								<div ng-if="(key+1)%16!==0"class="add-image" style="margin-top: 1em;margin-bottom: 1.5em">
									<a href=""  ng-click="redireccionar('<?php echo $poster->LINK; ?>', '<?php echo $poster->ID; ?>');">
										<img src="<?php echo $global_public_repo ."/". $poster->IMAGEN; ?>" alt="" class="publicidad-movil" style="height: auto; width: 85%; margin: 15px;">		
									</a>	
								</div>
								<div ng-if="(key+1)%16==0" class="add-image" style="margin-top: 1em;margin-bottom: 1.5em">	
									<a href="" ng-click="redireccionar('<?php echo $poster2->LINK; ?>', '<?php echo $poster2->ID; ?>');">			
										<img src="<?php echo $global_public_repo ."/". $poster2->IMAGEN; ?>" alt="" class="publicidad-movil" style="height: auto; width: 85%; margin: 15px;">		
									</a>	
								</div>
							</aside>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row forma-parte-del-directorio">
		<div class="text-center" style="background: white; margin-top: 10px;">
			<h3 style="padding-top: 20px; margin-bottom: 35px;">FORMA PARTE DEL DIRECTORIO DEL MAÍZ</h3>
			<div class="row" style="text-align: center; padding-left: 0px;">
				<a class="btn boton-semblanza" id="btn-informes" href="./directorio-unete" target="_blank" style="
				width: 250px; height: 30px; margin-bottom: 30px; border-radius: 20px; 	font-size: 17px;padding-bottom: 30px;">Informes aquí</a>
				<br>
				<div class="size-box" style="margin: 0px 400px;">
					<div class="single-instagram" style="display: inline;">
						<a href="">
							<img src="assets/images/directorio/rostros-maiz.png" alt="" style="width: 50%; margin-bottom: 15px;">
						</a>
					</div>	
				</div>
				
			</div>
		</div>
	</div>
	<div class="scroll-up">
		<a href=""><i class="fa fa-angle-up"></i></a>
	</div>