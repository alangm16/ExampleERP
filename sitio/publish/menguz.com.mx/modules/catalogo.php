<?php
$data = array(
	'b' => $_REQUEST["b"],
	'c' => $_REQUEST["c"],
	'p1' => $_REQUEST["p1"],
	'p2' => $_REQUEST["p2"]
);

$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
		"token: " . $token . " \r\n"
	]
];

$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/ecommerce/buscar/?' . http_build_query($data), false, $context);
$RESULTADOS = json_decode($reponse, true)["data"];
$num_productos = count($RESULTADOS);

$precio_min = $PRECIO_MAX_MIN["MIN"];
$precio_max = $PRECIO_MAX_MIN["MAX"];

if ($_REQUEST["p1"] != "" && $_REQUEST["p2"] != "") {

	if ($_REQUEST["p1"] != "") {
		$precio_min = $_REQUEST["p1"];
	}

	if ($_REQUEST["p2"] != "") {
		$precio_max = $_REQUEST["p2"];
	}
}
// var_dump($RESULTADOS);

$response_r_min = file_get_contents($global_apiserver . '/public/ecommerce/buscar/?c='.implode('+',explode(' ',$_GET["c"])), false, $context);
$response_r_min = json_decode($response_r_min, true)["data"];
// echo var_dump($_GET["c"]);
$lengthPage = 15; 
$numPages = ceil($num_productos / $lengthPage);
$productosPagina = array_chunk($RESULTADOS, 15);
if(isset($_REQUEST["pag"])){
	$indice = $_REQUEST["pag"];
}else if($_REQUEST["pag"] == "" || count($_REQUEST["pag"]) == 0){
	$indice = 0;
}else{
	$indice = 0;
}
?>

<script type="text/javascript">
	<?php
	$cat = $_REQUEST["c"];
	echo "var categoria_select = '" . $cat . "'; ";
	?>
	response_data = <?php echo json_encode($response_r_min); ?>
</script>
<style>
	@media only screen and (max-width: 991px){
		.slide-desktop{
			display: none !important;
		}
		.button-mobile{
			padding: 23px 14px !important;
		}
		.card-mobile{
			padding-top: 4px;
		}
		.product-mobile{
			height: 6em;
		}
	}
	@media only screen and (min-width: 991px){
		.slide-mobile{
			display: none !important;
		}
		.card-mobile{
			padding-top: 4px;
		}
	}
</style>

<!--Start Diseño móviles -->

<!-- End Diseño móviles -->

<div class="page-title-area item-bg-3">
	<div class="container">
		<div class="page-title-content">
			<h2>Catálogo de productos</h2>
			<ul>
				<li>
					<a href="inicio.php">
						Inicio
						<i class="fa fa-chevron-right"></i>
					</a>
				</li>
				<li>Catálogo</li>
			</ul>
		</div>
	</div>
</div>


<section class="our-products-area ptb-100" ng-controller="busqueda_controller" ng-init="init();">
	<div class="container-fluid">

		<!-- <section class="shop-content" ng-controller="buscador_controller" ng-init="init();">-->
			<div class="container">
				<div class="row">
					<div class="col-lg-2 pb-5">
						<div class="shop-sidebar">
		                   
		                    <div class="categorias accordion accordion-item">
								<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#vinos" style="border: 0" aria-expanded="true">
									Vinos
								</button>
								<div id="vinos" class="accordion-collapse collapse accordion-body" style="border: 0;">
									<?php foreach($vinos_menu as $key => $value){ ?>
									<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>&p=1'>
										<?= $value; ?>
									</a>
								<?php } ?>
							</div>

							<div class="categorias accordion accordion-item">
								<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#licores" style="border: 0" aria-expanded="true">
									Licores
								</button>
								<div id="licores" class="accordion-collapse collapse accordion-body" style="border: 0;">
									<?php foreach($licores_menu as $key => $value){ ?>
									<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>&p=1'>
										<?= $value; ?>
									</a>
								<?php } ?>
								</div>
							</div>

							<div class="categorias accordion accordion-item">
								<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mezcladores" style="border: 0" aria-expanded="true">
									Mezcladores
								</button>
								<div id="mezcladores" class="accordion-collapse collapse accordion-body" style="border: 0;">
									<?php foreach($mezcladores_menu as $key => $value){ ?>
									<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>&p=1'>
										<?= $value; ?>
									</a>
								<?php } ?>
								</div>
							</div>

							<div class="categorias accordion accordion-item">
								<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#abarrotes" style="border: 0" aria-expanded="true">
									Abarrotes
								</button>
								<div id="abarrotes" class="accordion-collapse collapse accordion-body" style="border: 0;">
									<?php foreach($abarrotes_menu as $key => $value){ ?>
									<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>&p=1'>
										<?= $value; ?>
									</a>
								<?php } ?>
								</div>
							</div>

		                    <div class="price accordion accordion-item">
								<button class="accordion-header accordion-button" data-bs-toggle="collapse" data-bs-target="#price" style="border: 0">
									Precio
								</button>
								<div id="price" class="accordion-collapse collapse show accordion-body" style="border: 0;">
									<section class="range-slider">
										<input class="form-range" value="<?php echo $precio_min; ?>" min="0" max="<?php echo $precio_max; ?>" step="100" type="range" id='min'>
										<input class="form-range" value="<?php echo $precio_max; ?>" min="0" max="<?php echo $precio_max; ?>" step="100" type="range" id='max'>
									</section>
									<br>
									<section class="d-flex justify-content-between" style="max-width: 250px;">
										<label id='pmin'></label>
										<label id='pmax'></label>
									</section><br>
									<button class="btn btn-outline-primary" onclick="reelanzar_busqueda('<?php if($_REQUEST["c"]){echo $_REQUEST["c"];} else {echo '';} ?>')">Filtrar</button>
								</div>
							</div>
                		</div>
           			</div>
					<button class="btn btn-outline-dark burgar-menu" id="btn-filtros" data-bs-toggle="modal" data-bs-target="#ModalFiltros">Filtros</button>
           		</div>
            <div class="col-lg-10">
            	<div class="shop-items-top d-flex justify-content-between">
            		<div class="left"><span class="secundario">Mostrando <?php echo $num_productos; ?> productos</span></div>
            	</div>
            	<div class="row">
							
            		<?php
					$display = "";
					$nodisplay = "";
            		for ($i=0; $i < count($productosPagina[$indice]); $i++){
						$display = $productosPagina[$indice][$i]["EXISTENCIAS"]>0 ? "" :  "style =' display: none' ";
						$nodisplay = $productosPagina[$indice][$i]["EXISTENCIAS"]==0 ? "" :  "style =' display: none' ";;
						
            			// echo ' <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 producto-single">
            			echo ' <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 producto-single">
            			<div class="single-product single-products ">
            			<div class="product-img c-vino">
            			<a href="' . $ref_rel . 'producto/' . $productosPagina[$indice][$i]["PERMALINK"] . '/' . $_GET['W'] . '"><img class="img-objf-cover" style="height: 250px;" src="' . $global_public_repo . '/' . $productosPagina[$indice][$i]["IMAGEN"] . '"  ></a>
            			</div>
            			<br>
            			<div class="product-details">
            			<a target="_blank" href="https://wa.me/+525534836109?text=Me interesa el producto ' . $productosPagina[$indice][$i]["NOMBRE"] . ' con SKU ' . $productosPagina[$indice][$i]["SKU"] . '">
							<i class="fa fa-whatsapp"></i>
							Preguntar vía whatsapp
						</a>

            			<div class="ajuste product-mobile">
            			<h3>' . $productosPagina[$indice][$i]["NOMBRE"] . '</h3>
						</div>
            			<br>
            			<span>$' . $productosPagina[$indice][$i]["PRECIO"] . '</span>
            			<br><br>
            			<span>' . $productosPagina[$indice][$i]["CATEGORIA"] . '</span>
            			<br>
            			<small>SKU: ' . $productosPagina[$indice][$i]["SKU"] . '</small>
						<div class="card-mobile">
							<p class="search-submit default-btn button-mobile" '	. $display . 'onclick=addProducto(' . $productosPagina[$indice][$i]["ID"] . ')>Añadir al carrito</p>
							<p class="search-submit default-btn button-mobile" '	. $nodisplay . ' style="background-color: gray !important">Agotado</p>
						</div>
						
            			</div>
						
            			</div>
            			</div> ';
						}
						?>

						<!-- --------------------------------------------------------------------------------------------------------------------------------------- -->

						<!--</div>-->
					</div>
				</div>
			</div>
			<!--</section> -->

		</div>
		
	</div>
	</div>
	<!-- Modal filtros start -->
	<div class="sidebar-modal">
					<div class="modal right fade" id="ModalFiltros" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">
											<i class="fa fa-times"></i>
										</span>
									</button>
									<h2 class="modal-title" id="myModalLabel2">
										Filtros de búsqueda
									</h2>
								</div>
								<div class="modal-body">
									<div class="sidebar-modal-widget">
										<ul>
											<li>
												<div class="categorias accordion accordion-item">
													<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#vinos" style="border: 0" aria-expanded="true">
														Vinos
													</button>
													<div id="vinos" class="accordion-collapse collapse accordion-body" style="border: 0;">
														<?php foreach($vinos_menu as $key => $value){ ?>
														<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>'>
															<?= $value; ?>
														</a>
													<?php } ?>
												</div>
											</li>
											<li>
												<div class="categorias accordion accordion-item">
													<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#licores" style="border: 0" aria-expanded="true">
														Licores
													</button>
													<div id="licores" class="accordion-collapse collapse accordion-body" style="border: 0;">
														<?php foreach($licores_menu as $key => $value){ ?>
														<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>'>
															<?= $value; ?>
														</a>
													<?php } ?>
													</div>
												</div>
											</li>
											<li>
												<div class="categorias accordion accordion-item">
													<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mezcladores" style="border: 0" aria-expanded="true">
														Mezcladores
													</button>
													<div id="mezcladores" class="accordion-collapse collapse accordion-body" style="border: 0;">
														<?php foreach($mezcladores_menu as $key => $value){ ?>
														<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>'>
															<?= $value; ?>
														</a>
													<?php } ?>
													</div>
												</div>
											</li>
											<li>
												<div class="categorias accordion accordion-item">
													<button class="accordion-header accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#abarrotes" style="border: 0">
														Abarrotes
													</button>
													<div id="abarrotes" class="accordion-collapse collapse accordion-body" style="border: 0;">
														<?php foreach($abarrotes_menu as $key => $value){ ?>
														<a href='./catalogo?c=<?= implode('+', explode(' ', $value)); ?>'>
															<?= $value; ?>
														</a>
													<?php } ?>
													</div>
												</div>
											</li>
											<li>
												<div class="price accordion accordion-item">
													<button class="accordion-header accordion-button" data-bs-toggle="collapse" data-bs-target="#price" style="border: 0">
														Precio
													</button>
													<div id="price" class="accordion-collapse collapse show accordion-body" style="border: 0;">
														<section class="range-slider">
															<input class="form-range" value="<?php echo $precio_min; ?>" min="0" max="<?php echo $precio_max; ?>" step="100" type="range" id='min'>
															<input class="form-range" value="<?php echo $precio_max; ?>" min="0" max="<?php echo $precio_max; ?>" step="100" type="range" id='max'>
														</section>
														<br>
														<section class="d-flex justify-content-between" style="max-width: 250px;">
															<label id='pmin'></label>
															<label id='pmax'></label>
														</section><br>
														<button class="btn btn-outline-primary" onclick="reelanzar_busqueda('<?php if($_REQUEST["c"]){echo $_REQUEST["c"];} else {echo '';} ?>')">Filtrar</button>
													</div>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Modal filtros end -->
				<!-- Pagination Start -->
				<div class="col-lg-12">
					<div class="pagenavigation-area">
						<nav aria-label="Page navigation example text-center">
							<script>let pagina = 1;</script>
							<ul class="pagination">
								<?php $paginas = []; 
								//Traer paramétros de la URL
								if($_REQUEST["c"]){$cat = $_REQUEST["c"];} else {$cat = '111111';}
								for($i = 1; $i <= $numPages; $i++){
									//Llenado de array de páginas
									array_push($paginas, $i);
									$j = $i - 1;
								}?>
							</ul>
							<ul class="pagination">
								<?php 
									$paginaActualS = $_REQUEST["pag"];
									//Si hay muchas páginas (muchos productos) mostrar solo algunos
									if(count($paginas) > 6){
										//Condición para marcar página actual
										if($_REQUEST["pag"] == ($paginas[0] - 1)){
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[0] - 1).');">'.$paginas[0].'</a>
											</li>';
										}else{
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[0] - 1).');">'.$paginas[0].'</a>
											</li>';
										}
										if($_REQUEST["pag"] == 0){
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[1] - 1).');">'.$paginas[1].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[2] - 1).');">'.$paginas[2].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}
										else if($_REQUEST["pag"] == 1){
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[1] - 1).');">'.$paginas[1].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[2] - 1).');">'.$paginas[2].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}else if($_REQUEST["pag"] == 2){
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[1] - 1).');">'.$paginas[1].'</a>
											</li>';
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[2] - 1).');">'.$paginas[2].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[3] - 1).');">'.$paginas[3].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}else if($_REQUEST["pag"] == 3){
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[2] - 1).');">'.$paginas[2].'</a>
											</li>';
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[3] - 1).');">'.$paginas[3].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginas[4] - 1).');">'.$paginas[4].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}else if($_REQUEST["pag"] == (count($paginas) - 1)){
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 3).');">'.$paginas[count($paginas) - 3].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 2).');">'.$paginas[count($paginas) - 2].'</a>
											</li>';
										}else if($_REQUEST["pag"] == (count($paginas) - 2)){
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 4).');">'.$paginas[count($paginas) - 4].'</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 3).');">'.$paginas[count($paginas) - 3].'</a>
											</li>';
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 2).');">'.$paginas[count($paginas) - 2].'</a>
											</li>';
										}else if($_REQUEST["pag"] == (count($paginas) - 3)){
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 4).');">'.$paginas[count($paginas) - 4].'</a>
											</li>';
											echo '
											<li class="page-item active">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 3).');">'.$paginas[count($paginas) - 3].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 2).');">'.$paginas[count($paginas) - 2].'</a>
											</li>';
										}else if($_REQUEST["pag"] == (count($paginas) - 4)){
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 5).');">'.$paginas[count($paginas) - 5].'</a>
											</li>';
											echo '
											<li class="page-item active">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 4).');">'.$paginas[count($paginas) - 4].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 3).');">'.$paginas[count($paginas) - 3].'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}else{
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
											echo '
											<li class="page-item">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginaActualS - 1).');">'.$paginaActualS.'</a>
											</li>';
											echo '
											<li class="page-item active">
											<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.$paginaActualS.');">'.($paginaActualS + 1).'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.($paginaActualS + 1).');">'.($paginaActualS + 2).'</a>
											</li>';
											echo '
											<li class="page-item">
												<a class="page-link">...</a>
											</li>';
										}
										if($_REQUEST["pag"] == (count($paginas) - 1)){
											echo '
											<li class="page-item active">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 1).');">'.$paginas[count($paginas) - 1].'</a>
											</li>';
										}else{
											echo '
											<li class="page-item">
												<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.(count($paginas) - 1).');">'.$paginas[count($paginas) - 1].'</a>
											</li>';
										}
									}else{
										for($k = 1; $k <= count($paginas); $k++){
											$l = $k - 1;
											if($l == $_REQUEST["pag"]){
												echo '
												<li class="page-item active">
													<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.$l.');">'.$k.'</a>
												</li>';
											}else{
												echo '
												<li class="page-item">
													<a class="page-link" onclick="paginationCh(`'.$cat.'`,'.$l.');">'.$k.'</a>
												</li>';
											}
										}
									}
								?>
							</ul>
						</nav>
					</div>
				</div>
				<!-- Pagination End -->
</section>