<?php
 $data = array(
   'b' => $_REQUEST["b"],
   'c' => $_REQUEST["c"],
   's' => $_REQUEST["s"],
   'h' => $_REQUEST["h"],
   'w' => $_REQUEST["w"],
   'p1' =>  $_REQUEST["p1"],
   'p2' =>  $_REQUEST["p2"],
   't1' =>  $_REQUEST["t1"],
   't2' =>  $_REQUEST["t2"],
   's1' =>  $_REQUEST["s1"],
   's2' =>  $_REQUEST["s2"],
   'm' => $_REQUEST["m"],
   'e' => $_REQUEST["e"],
   'order' => $_REQUEST["order"]
 );
 
 if(!is_null($_REQUEST["b"])){
  echo '<script>let searchText ="' . $_REQUEST["b"] . '";</script>';
 }else{
  echo '<script>let searchText = "";</script>';
 }
 if(!is_null($_REQUEST["c"])){
  echo '<script>let selectedStatus ="' . $_REQUEST["c"] . '";</script>';
 }else{
  echo '<script>let selectedStatus = "";</script>';
 }
 if(!is_null($_REQUEST["s"])){
  echo '<script>let selectedPropertyType ="' . $_REQUEST["s"] . '";</script>';
 }else{
  echo '<script>let selectedPropertyType = "";</script>';
 }
 if(!is_null($_REQUEST["h"])){
  echo '<script>let selectedHabitaciones ="' . $_REQUEST["h"] . '";</script>';
 }else{
  echo '<script>let selectedHabitaciones = "";</script>';
 }
 if(!is_null($_REQUEST["w"])){
  echo '<script>let selectedBaniosNumber ="' . $_REQUEST["w"] . '";</script>';
 }else{
  echo '<script>let selectedBaniosNumber = "";</script>';
 }
 if(!is_null($_REQUEST["p1"])){
  echo '<script>let min_price ="' . $_REQUEST["p1"] . '";</script>';
 }else{
  echo '<script>let min_price = "";</script>';
 }
 if(!is_null($_REQUEST["p2"])){
  echo '<script>let max_price ="' . $_REQUEST["p2"] . '";</script>';
 }else{
  echo '<script>let max_price = "";</script>';
 }
 if(!is_null($_REQUEST["t1"])){
  echo '<script>let min_size ="' . $_REQUEST["t1"] . '";</script>';
 }else{
  echo '<script>let min_size = "";</script>';
 }
 if(!is_null($_REQUEST["t2"])){
  echo '<script>let max_size ="' . $_REQUEST["t2"] . '";</script>';
 }else{
  echo '<script>let max_size = "";</script>';
 }
 if(!is_null($_REQUEST["s1"])){
  echo '<script>let min_size_cons ="' . $_REQUEST["s1"] . '";</script>';
 }else{
  echo '<script>let min_size_cons = "";</script>';
 }
 if(!is_null($_REQUEST["s2"])){
  echo '<script>let max_size_cons ="' . $_REQUEST["s2"] . '";</script>';
 }else{
  echo '<script>let max_size_cons = "";</script>';
 }

$SESION = '36ade5ac90c628af82a9387a67990a5a';
$PROPIEDADES = file_get_contents($global_apiserver . '/public/bienes-raices/filtrar-propiedades/?' . http_build_query($data), false, $context_post);
$PROPIEDADES = json_decode($PROPIEDADES, true)["data"];
$PROPIEDADES_COMPLETAS = array();
$PROPIEDADES_POR_PAGINA = 7;
$iniciar = ($_GET['pagina'] - 1) * $PROPIEDADES_POR_PAGINA;

for ($i = $iniciar; $i < $iniciar + 7; $i++) {  
	$PROPIEDAD = $PROPIEDADES[$i];
	if(!is_null($PROPIEDAD)){
		$PROPIEDAD_COMPLETA = get_bienes_propiedad($token, $PROPIEDAD["PERMALINK"]);
		array_push($PROPIEDADES_COMPLETAS, $PROPIEDAD_COMPLETA);
	}	
}
$PAGINAS = ceil(count($PROPIEDADES) / 7);
if (isset($_GET['pagina'])) {
  // echo 'NO HAY GET!';
} else {
  echo "<script>window.location.href='listado-list?pagina=1';</script>";
  exit;
}
?>

<style>
  .price {
    display: flex;
    align-items: center;
  }
  .input-personalizado {
    width: 130px;
    height: 50px;
    text-align: center;
    border-radius: 5px;
    border: 1px solid #ddd;
    margin-bottom: 20px;
  }
</style>


<div id="wrapper" class="inner-pages listing homepage-4 agents hd-white">
  <section class="headings" style="background: -webkit-gradient(linear, left top, left bottom, from(rgba(18, 27, 34, 0.6)), to(rgba(18, 27, 34, 0.6))), url(<?php echo $global_public_repo . '/' . $SECCIONES["PROPIEDADES"]["Imagen-inicial"][0]; ?>) no-repeat center center; background: linear-gradient(rgba(18, 27, 34, 0.6), rgba(18, 27, 34, 0.6)), url(<?php echo $global_public_repo . '/' . $SECCIONES["PROPIEDADES"]["Imagen-inicial"][0]; ?>) no-repeat center center; width: 100%; height: 250px;">
    <div class="text-heading text-center">
      <div class="container">
        <h1 style="text-transform: none; font-weight: 700; font-size: 40px; margin-bottom: 0;font-family: Silka Bold!important; line-height: 2.5;"><?php echo $SECCIONES["PROPIEDADES"]["Titulo-principal"][0]; ?></h1>
        <h2 style="margin-top: -10px;"><a href="<?= $ref_rel ?>inicio"><?php echo $SECCIONES["PROPIEDADES"]["Palabra-1-ruta"][0]; ?> </a> &nbsp;/&nbsp; <?php echo $SECCIONES["PROPIEDADES"]["Palabra-2-ruta"][0]; ?></h2>
      </div>
    </div>
  </section>

  <!-- START SECTION PROPERTIES LISTING -->
  <section class="properties-right list featured portfolio blog pt-5">
    <div class="container">
      <!--<section class="headings-2 pt-0 pb-55">
                    <div class="pro-wrapper">
                        <div class="detail-wrapper-body">
                            <div class="listing-title-bar">
                                <div class="text-heading text-left">
                                    <p class="pb-2"><a href="<?= $ref_rel ?>inicio">Inicio </a> &nbsp;/&nbsp; <span>Listado</span></p>
                                </div>
                                <h3>Vista de la lista</h3>
                            </div>
                        </div>
                    </div>
                </section>-->
      	<div class="row">
    	<div class="col-lg-8 col-md-12 blog-pots">
			<section class="headings-2 pt-0">
				<div class="pro-wrapper">
				<div class="detail-wrapper-body">
					<div class="listing-title-bar">
					<div class="text-heading text-left">
						<p class="font-weight-bold mb-0 mt-3" style="font-weight: normal!important;font-size: 16px;"><?= count($PROPIEDADES) ?> resultados encontrados</p>
					</div>
					</div>
				</div>
				<div id="vue-content-order" class="cod-pad  detail-wrapper mr-2 mt-0 d-flex justify-content-md-end align-items-center grid" >
					<div class="nice-select input-group border rounded input-group-lg w-auto mr-4" tabindex="0" sty><span class="current" ><i class="fas fa-align-left fs-16 pr-2"></i>Ordenar por:</span>
						<ul class="list" >
							<li @click="ordenar('asc')" class="option">Precios(de menor a mayor)</li>
							<li @click="ordenar('desc')" class="option">Precios(de mayor a menor)</li>
						</ul>
					</div>
				</div> 
				</div>
			</section>

			<?php if ( count($PROPIEDADES) > 0 ): ?>
				<div class="row featured portfolio-items">

				<!-- CARDS -->
				<?php foreach ($PROPIEDADES_COMPLETAS as $key => $PROPIEDAD) : ?>
					<div class="item col-lg-5 col-md-12 col-xs-12 landscapes sale pr-0 pb-0 mb-4">
						<a href="propiedades/<?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>" class="homes-img">
						<div class="project-single mb-0 bb-0" data-aos="fade-up">
							<div class="project-inner project-head">
								<div class="homes">
									<!-- homes img -->
									<?php  if($PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["CATEGORIA_2"]!=NULL) : ?>
											<div class="homes-tag button alt sale" style=" padding-bottom: 45px;">
											<?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"] ?> , 
											<?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["CATEGORIA_2"] ?></div>
										<?php else : ?>
											<div class="homes-tag button alt sale"><?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"] ?></div>
										<?php endif; ?>
										<img src="<?= $global_public_repo . '/' . $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] ?>" alt="home-1" class="img-fluid" style="height: 250px ">     
								</div>
								<!-- <div class="button-effect">
									<a href="single-property-1.html" class="btn"><i class="fa fa-link"></i></a>
									<a href="single-property-2.html" class="img-poppu btn"><i class="fa fa-photo"></i></a>
								</div> -->
							</div>
						</div>
						</a>
					</div>

					<!-- homes content -->
					<div class="col-lg-7 col-md-12 homes-content pb-0 mb-44 mb-4" data-aos="fade-up" style="height: 250px ">
						<!-- homes address -->
						<h3><a href="propiedades/<?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>" style="font-weight: normal;font-size: 20px;"><?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["NOMBRE"] ?></a></h3>
						<p class="homes-address mb-3">
						<p class="listing-address">
							<i class="fa fa-map-marker pr-2 ti-location-pin mrg-r-5"></i><?php echo $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"]["direccion-vivienda"]["VALOR"]; ?>
						</p>
						<!-- <a>
									<i class="fa fa-map-marker"></i>
								</a> -->
						</p>
						<!-- homes List -->
						<ul class="homes-list clearfix pb-3" >
							<li class="the-icons">
								<i class="flaticon-bed mr-2" aria-hidden="true"></i>
								<span><?= $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"]["dormitorios"]["VALOR"] ?> Habitaciones</span>
							</li>
							<li class="the-icons">
								<i class="flaticon-bathtub mr-2" aria-hidden="true"></i>
								<span><?= $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"]["baños"]["VALOR"] ?> Baños</span>
							</li>
							<li class="the-icons">
								<i class="flaticon-square mr-2" aria-hidden="true"></i>
								<span><?= $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"]["terreno"]["VALOR"] ?> m2</span>
							</li>
							<li class="the-icons">
								<i class="flaticon-car mr-2" aria-hidden="true"></i>
								<span><?= $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"]["estacionamientos"]["VALOR"] ?> Garages</span>
							</li>
						</ul>
						<div class="footer price">
							<h3 class="mr-4"><a href="">$<?= $PROPIEDAD["DATOS_GENERALES_PRODUCTO"]["PRECIO"] ?></a></h3>
						</div>
					</div>
				<?php endforeach; ?>
				</div>
			<?php else: ?>
				<div>
				<h1 style="text-transform: none; font-weight: 700; font-size: 30px; margin-bottom: 0; font-family: Silka Bold!important; text-align: center; padding-bottom: 30px;">
					No se han encontrado resultados en la búsqueda
				</h1>
				</div>
			<?php endif; ?>
        </div>
        <aside class="col-lg-4 col-md-12 car">
          <div class="widget">
            <!-- Search Fields -->
            <div class="widget-boxed main-search-field" id="vue-content">
              <div class="widget-boxed-header">
                <h4 style="font-weight: normal;font-size: 20px;">Encuentra tu casa</h4>
              </div>
              <!-- Search Form -->
              <div class="trip-search">
                <form class="form">
                  <!-- Form Lookin for -->
                  <div class="form-group looking">
                    <div class="first-select wide">
                      <div class="main-search-input-item">
                        <input type="input" placeholder="Buscar..." v-model="searchText" v-on:keyup.enter="buscar">
                      </div>
                    </div>
                  </div>
                  <!--/ End Form Lookin for -->
                  <!-- Form Categories -->
                  <div class="form-group categories">
                    <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-home" aria-hidden="true"></i><?php if($_REQUEST["s"]){echo $_REQUEST["s"];}else{echo 'Tipo de propiedad';} ?></span>
                      <ul class="list type">
                        <li v-for="(property,index) in propertyType" :id="'propi-' + property.id" :data-value="index + 1" class="option">
                          {{property.name}}
                        </li>
                      </ul>
                    </div>
                  </div>
                  <!--/ End Form Categories -->
                  <!-- Form Property Status -->
                  <div class="form-group categories">
                    <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-home"></i><?php if($_REQUEST["c"]){echo $_REQUEST["c"];}else{ echo 'Estatus de la propiedad';} ?> </span>
                      <ul class="list status">
                        <li v-for="(stat,index) in propertyStatus" :id="'status-' + stat.status" :data-value="index + 1" class="option">
                          {{stat.status}}
                        </li>
                        <!-- <li data-value="1" class="option selected ">Venta</li>
                        <li data-value="2" class="option">Renta</li> -->
                      </ul>
                    </div>
                  </div>
                  <!--/ End Form Property Status -->
                  <!-- Form Habitaciones -->
                  <div class="form-group camas">
                    <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bed" aria-hidden="true"></i> <?php if($_REQUEST["h"]){echo $_REQUEST["h"];}else{ 
                              echo 'Habitaciones';} ?></span>
                      <ul class="list hab">
                        <li v-for="(numero,index) in habitaciones" :id="'cuartos-' + numero" :data-value="index + 1" class="option">
                          {{numero}}
                        </li>

                      </ul>
                    </div>
                  </div>
                  <!--/ End Form Habitaciones -->
                  <!-- Form Baños -->
                  <div class="form-group bath">
                    <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bath" aria-hidden="true"></i> <?php if($_REQUEST["w"]){echo $_REQUEST["w"];}else{ echo 'Baños';} ?></span>
                      <ul class="list banio">
                        <li v-for="(numero,index) in habitaciones" :id="'banio-' + numero" :data-value="index + 1" class="option">
                          {{numero}}
                        </li>
                      </ul>
                    </div>
                  </div>
                  <!--/ End Form Baños -->
                </form>
              </div>
              <!--/ End Search Form -->
              <!-- Price Fields -->
              <div class="main-search-field-2">
                <!-- Area Range -->
                <div class="widget widget-collapsible">
                 	<h3 class="widget-title"><label>Tamaño de área</label></h3>
                 	<!-- <div class="widget-body">
                 		<form class="price-range">
                      <div class="form-group looking" style="margin-top: 0px; display: inline;">
                 			<input type="number" id="min_price" name="min_price" class="min_size text-center" placeholder="<?php if($_REQUEST["t1"]){echo $_REQUEST["t1"]." m²" ;}else{echo 'm² min';} ?>" v-model="min_size" style="width : 130px; heigth : 1px">
                      </div>
                      <div class="form-group looking" style="margin-top: 0px; display: inline;">
                      <input type="number" style="width : 20px; border: 0;" disabled>
                      </div>
                      <div class="form-group looking" style="margin-top: 0px; display: inline;">
                 			<input type="number" id="max_price" name="max_price" class="max_size text-center" placeholder="<?php if($_REQUEST["t2"]){echo $_REQUEST["t2"]." m²";}else{echo 'm² max';} ?>" v-model="max_size" style="width : 130px; heigth : 1px" >
                 			</div>
                 		</form>
                 	</div> -->
                   <div>
                    <input type="number" id="min_size" name="min_size" class="input-personalizado" placeholder="<?php if($_REQUEST["t1"]){echo $_REQUEST["t1"]." m²" ;}else{echo 'm² min';} ?>" v-model="min_size" style="margin-right: 18px;" v-on:keyup.enter="buscar">
                    <input type="number" id="max_size" name="max_size" class="input-personalizado" placeholder="<?php if($_REQUEST["t2"]){echo $_REQUEST["t2"]." m²";}else{echo 'm² max';} ?>" v-model="max_size" v-on:keyup.enter="buscar">
                  </div>
                </div>
                   <br>
                   <br>
                <!-- Total Construido -->
                <div class="widget widget-collapsible">
                 	<h3 class="widget-title"><label>Total construido</label></h3>
                  <div>
                    <input type="number" id="min_size_cons" name="min_size_cons" class="input-personalizado" placeholder="<?php if($_REQUEST["s1"]){echo $_REQUEST["s1"]." m²" ;}else{echo 'm² min';} ?>" v-model="min_size_cons" style="margin-right: 18px;" v-on:keyup.enter="buscar">
                    <input type="number" id="max_size_cons" name="max_size_cons" class="input-personalizado" placeholder="<?php if($_REQUEST["s2"]){echo $_REQUEST["s2"]." m²";}else{echo 'm² max';} ?>" v-model="max_size_cons" v-on:keyup.enter="buscar">
                  </div>
                </div>
                <br>
                <br>
                <!-- Price Range -->
                <div class="widget widget-collapsible">
                 	<h3 class="widget-title"><label>Rango de precios</label></h3>
                 	<!-- <div class="widget-body">
                 		<form class="price-range">
                      <div class="form-group looking" style="margin-top: 0px; display: inline;">
                      <input type="number" id="min_price" name="min_price" class="min_price text-center" placeholder="<?php if($_REQUEST["p1"]){echo "$ ".$_REQUEST["p1"];}else{echo '$ min';} ?>" v-model="min_price" style="width : 130px; heigth : 1px">
                      </div>
                      <div class="form-group looking" style="margin-top: 0px; display: inline; border: 0;">
                      <input type="number" id="min_price" name="min_price" class="min_price text-center" placeholder="-" style="width : 20px; border: 0;" disabled>
                      </div>
                      <div class="form-group looking" style="margin-top: 0px; display: inline;">
                      <input type="text" id="max_price" name="max_price" class="max_price text-center" placeholder="<?php if($_REQUEST["p2"]){echo "$ ".$_REQUEST["p2"];}else{echo '$ min';} ?>" v-model="max_price" style="width : 130px; heigth : 1px" >
                      </div>
                 			
                 		</form>
                 	</div> -->
                  <div>
                    <input type="number" id="min_price" name="min_price" class="input-personalizado" placeholder="<?php if($_REQUEST["p1"]){echo "$ ".$_REQUEST["p1"];}else{echo '$ min';} ?>" v-model="min_price" style="margin-right: 18px;" v-on:keyup.enter="buscar">
                    <input type="number" id="max_price" name="max_price" class="input-personalizado" placeholder="<?php if($_REQUEST["p2"]){echo "$ ".$_REQUEST["p2"];}else{echo '$ max';} ?>" v-model="max_price" v-on:keyup.enter="buscar">
                  </div>
                </div>
              </div>
              <div class="col-lg-12 no-pds">
                <div class="at-col-default-mar">
                  <button class="btn btn-default hvr-bounce-to-right" type="submit" id="submit" v-on:click="buscar" style="text-transform: none; font-size: 16px;">Buscar</button>
                </div>
              </div>
            </div>
          </div>
        </aside>
      </div>
      <?php $ini = ($_GET['pagina']);?>
      <!-- <?php echo $ini;?> -->

      <?php if ( count($PROPIEDADES) > 0 ): ?>
        <nav aria-label="..." class="agents pt-55">
          <ul class="pagination flex-wrap" style="padding-top: 12px;">
            <li class="page-item <?php echo $_GET['pagina'] == 1 ? 'disabled' : '' ?>">
              <a class="page-link " href="listado-list?pagina=<?php echo $_GET['pagina'] - 1 ?>&b=<?php echo $_REQUEST["b"]?>&c=<?php echo $_REQUEST["c"]?>&s=<?php echo $_REQUEST["s"]?>&h=<?php echo $_REQUEST["h"]?>&w=<?php echo $_REQUEST["w"]?>&p1=<?php echo $_REQUEST["p1"]?>&p2=<?php echo $_REQUEST["p2"]?>&t1=<?php echo $_REQUEST["t1"]?>&t2=<?php echo $_REQUEST["t2"]?>&m=<?php echo $_REQUEST["m"]?>&e=<?php echo $_REQUEST["e"]?>&order=<?php echo $_REQUEST["order"]?>" tabindex="-1">Previo</a>
            </li>
            <?php if ($PAGINAS<10): ?>
              <?php for ($i = 0; $i < $PAGINAS; $i++) : ?>
                <li class="page-item <?php echo $_GET['pagina'] == $i + 1 ? 'active' : '' ?>"><a class="page-link" href="listado-list?pagina=<?php echo $i + 1 ?>&b=<?php echo $_REQUEST["b"]?>&c=<?php echo $_REQUEST["c"]?>&s=<?php echo $_REQUEST["s"]?>&h=<?php echo $_REQUEST["h"]?>&w=<?php echo $_REQUEST["w"]?>&p1=<?php echo $_REQUEST["p1"]?>&p2=<?php echo $_REQUEST["p2"]?>&t1=<?php echo $_REQUEST["t1"]?>&t2=<?php echo $_REQUEST["t2"]?>&m=<?php echo $_REQUEST["m"]?>&e=<?php echo $_REQUEST["e"]?>&order=<?php echo $_REQUEST["order"]?>"><?php echo $i + 1 ?></a></li>
              <?php endfor ?>
              <?php else: ?>

              <?php for($i=max(1, min($ini-3,$PAGINAS-7)); $i < max(8, min($ini+4,$PAGINAS+1)); $i++) : ?>
                <?php if ($ini == $i): ?>
                  <li class="page-item active <?php echo $_GET['pagina'] == $i  ? 'active' : '' ?>"><a class="page-link" href="listado-list?pagina=<?php echo $i ?>&b=<?php echo $_REQUEST["b"]?>&c=<?php echo $_REQUEST["c"]?>&s=<?php echo $_REQUEST["s"]?>&h=<?php echo $_REQUEST["h"]?>&w=<?php echo $_REQUEST["w"]?>&p1=<?php echo $_REQUEST["p1"]?>&p2=<?php echo $_REQUEST["p2"]?>&t1=<?php echo $_REQUEST["t1"]?>&t2=<?php echo $_REQUEST["t2"]?>&m=<?php echo $_REQUEST["m"]?>&e=<?php echo $_REQUEST["e"]?>&order=<?php echo $_REQUEST["order"]?>"><?php echo $i ?></a></li>
                  <?php else: ?>
                    <li class="page-item<?php echo $_GET['pagina'] == $i ? 'disabled' : '' ?>"><a class="page-link" href="listado-list?pagina=<?php echo $i ?>&b=<?php echo $_REQUEST["b"]?>&c=<?php echo $_REQUEST["c"]?>&s=<?php echo $_REQUEST["s"]?>&h=<?php echo $_REQUEST["h"]?>&w=<?php echo $_REQUEST["w"]?>&p1=<?php echo $_REQUEST["p1"]?>&p2=<?php echo $_REQUEST["p2"]?>&t1=<?php echo $_REQUEST["t1"]?>&t2=<?php echo $_REQUEST["t2"]?>&m=<?php echo $_REQUEST["m"]?>&e=<?php echo $_REQUEST["e"]?>&order=<?php echo $_REQUEST["order"]?>"><?php echo $i ?></a></li>
                <?php endif ?>
              <?php endfor ?>
            <?php endif ?>


            <li class="page-item <?php echo $_GET['pagina'] == $PAGINAS ? 'disabled' : '' ?>">
              <a class="page-link" href="listado-list?pagina=<?php echo $_GET['pagina'] + 1 ?>&b=<?php echo $_REQUEST["b"]?>&c=<?php echo $_REQUEST["c"]?>&s=<?php echo $_REQUEST["s"]?>&h=<?php echo $_REQUEST["h"]?>&w=<?php echo $_REQUEST["w"]?>&p1=<?php echo $_REQUEST["p1"]?>&p2=<?php echo $_REQUEST["p2"]?>&t1=<?php echo $_REQUEST["t1"]?>&t2=<?php echo $_REQUEST["t2"]?>&m=<?php echo $_REQUEST["m"]?>&e=<?php echo $_REQUEST["e"]?>&order=<?php echo $_REQUEST["order"]?>">Siguiente</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>


    </div>
  </section>
  <!-- END SECTION PROPERTIES LISTING -->

  <!-- START FOOTER -->

  <a data-scroll="" href="#wrapper" class="go-up"><i class="fa fa-angle-double-up" aria-hidden="true"></i></a>
  <!-- END FOOTER -->

  <!-- ARCHIVES JS -->
  <script src="<?= $ref_rel; ?>assets/js/jquery-3.5.1.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/rangeSlider.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/tether.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/popper.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/bootstrap.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/mmenu.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/mmenu.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/aos.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/aos2.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/slick.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/slick4.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/smooth-scroll.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/lightcase.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/search.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/light.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/popup.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/searched.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/ajaxchimp.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/newsletter.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/inner.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/color-switcher.js"></script>
  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="<?= $ref_rel; ?>assets/js/jquery.twbsPagination.js" ></script>

</div>