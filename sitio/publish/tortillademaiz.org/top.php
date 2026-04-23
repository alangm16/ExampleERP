<?php
$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<header class="kotha-menu marketing-menu main-content">
	<!--Franja rosa-->
	<nav class="navbar navbar-default bg-inverse navbar-inverse fixed-top fixed-top-2" id="menu_cat" style="height: 31px;">
		<div class="container-fluid">
			<div class="menu-content" id="container_subcat" style="display: flex;">
				<?php
				$categoria_seleccionada = $_REQUEST["cat"];

				$data = file_get_contents('https://prod.clevertechnology.com.mx/demo/tortillamaiz/api/categorias/get_cate_subcate/');
				$categorias = json_decode($data);
				echo '<ul class="nav navbar-nav text-uppercase ul-subcat">';
				for ($i = 0; $i < count($CATEGORIAS_ORDENADAS); $i++) {
					$li_class = "dropdown";
					if ($categoria_seleccionada == $CATEGORIAS_ORDENADAS[$i]->CATEGORIA) {
						$li_class = "dropdown seleccionada";
					}
					echo '<li class="' . $li_class . '" style="height: 30px; top: -3px;">';
					echo '<a href="' . $ref_rel . 'categorias/' . $CATEGORIAS_ORDENADAS[$i]->CATEGORIA . '" role="button"
					aria-haspopup="true" aria-expanded="false" style="color:white;padding-top:7px;">' . $CATEGORIAS_ORDENADAS[$i]->CATEGORIA . '</a>';

					echo '</li>';
				}
				echo '</ul>';
				?>
				<?php
				if (!stripos($actual_link, '/proyecto') && !stripos($actual_link, 'directorio')) {
					echo '<div class="container-1" style="height: 100%">
					<form action="' . $ref_rel . '" method="GET">
					<input type="hidden" name="view" value="resultados">
					<input class="dead_responsive" type="search" id="mySearch" name="b" size="22.5" style="border-radius: 7px; border: white 3px solid; height: 80%; margin-top: 3px;">
					<span class="icon"><button  class="fa fa-search" style="color: #ca115e; background: transparent; border: transparent;">
					</span></button>
					
					</form>
					</div>';
				}
				?>
			</div>
		</div>
	</nav>
	<!--opciones de menu de anvorguesa-->
	<div class="navbar-collapse collapse prueba" id="navbar-mobile" aria-expanded="false">
		<?php
		$data_hamburguesa = file_get_contents('https://prod.clevertechnology.com.mx/demo/tortillamaiz/api/categorias/get_all/');
		$categorias_hamburguesa = json_decode($data_hamburguesa);
		?>
		<ul class="nav navbar-nav text-uppercase pull-left" id="hambur">
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>" id="lista_pag">Blog</a></li>
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>nosotros" id="lista_pag">Nosotros</a></li>
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>articulo/curso_virtual_para_aprender_sobre_el_maiz" id="lista_pag">Cursos</a></li>
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>directoriodelmaiz" id="lista_pag">Directorio</a></li>
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>contacto" id="lista_pag">Contacto</a></li>
			<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>unete" id="lista_pag">Únete</a></li>
			<li style="margin-right: 5px;"><a class="nav-li btn-dona-rosa" href="<?php echo $ref_rel; ?>dona?ref=dona" id="lista_pag_titulo">Dona</a></li>
			<li>
				<hr style="border: solid #bcbcbc 1px;" />
			</li>
			<li style="margin-right: 5px;"><a class="nav-li subtittle-menu">CATEGORÍAS</a></li>
			<?php
			for ($j = 0; $j < count($CATEGORIAS_ORDENADAS); $j++) {
				echo '<li style="margin-right: 5px;"><a class="nav-li" href="' . $ref_rel . 'categorias/' . $CATEGORIAS_ORDENADAS[$j]->CATEGORIA . '" id="lista_pag">' . $CATEGORIAS_ORDENADAS[$j]->CATEGORIA . '</a></li>';
			}
			?>

		</ul>
	</div>
	<!--Franja gris-->
	<nav class="navbar  navbar-default fixed-top" style="position: fixed;top:0px;" id="movil">
		<div class="container-fluid" style="padding: 0px;height: 80px;">
			<!--menu de anvorgsa-->
			<div class="navbar-header col-xs-4 col-sm-3 col-md-8 pull-right" id="visible">
				<!-- 				<div class="col-xs-3 search-mobile" style="padding: 0px; margin-top: 20px;">
						<button type="button" class="navbar-toggle collapsed" role="button"  data-toggle="collapse" data-target="#search-form-mobile" aria-expanded="false" aria-controls="search-form-mobile">
								<span class="icon" style="margin-top: 15px; margin-left: 5px;"><i class="fa fa-search" style="font-size: 18px;"></i></span>
						</button>
					</div> -->
				<div class="row" style="padding-right: 0px;">
					<div class="col-xs-6">
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#search-form-mobile" style="position: relative; left: 35px; top: 3px;" onclick="location.href='#'">
							<span class="icon">
								<i class="fa fa-search" style="font-size: 18px;"></i>
							</span>
						</button>
					</div>
					<div class="col-xs-6" style="padding-right: 5px;">
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-mobile" style="margin-top: 15px; margin-left: 0px;" onclick="location.href='#'">
							<span class="sr-only">Toggle navigation</span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-3 col-sm-3 col-lg-3" style="padding-right:  0px; display:flex !important; align-items:center !important">
					<img src="<?php echo $ref_rel; ?>assets/images/logo-completo-blanco-fdorosa(nuevo).jpg" class="logo-top" style="margin-top: -10px;">
					<a id="fundacion_tortilla" class="navbar-brand" href="<?php echo $ref_rel; ?> " style="margin-top: 20px !important;">
						<img src="<?php echo $ref_rel; ?>assets/images/fundacion-tortilla-logo.svg" style="width: 100% !important;">
					</a>
				</div>
				<!--NOSOTROS , BLOG ...-->
				<div class="collapse navbar-collapse col-md-3" style="margin-top: 8px;">
					<!--NOSOTROS , BLOG ...-->
					<ul class="nav navbar-nav text-uppercase pull-left" style="color: white; text-align: left; margin-top: 10px;">
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>" id="lista_pag">Blog</a></li>
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>nosotros" id="lista_pag">Nosotros</a></li>
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>articulo/curso_virtual_para_aprender_sobre_el_maiz" id="lista_pag">Cursos</a></li>
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>directoriodelmaiz" id="lista_pag">Directorio</a></li>
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>contacto" id="lista_pag">Contacto</a></li>
						<li style="margin-right: 5px;"><a class="nav-li" href="<?php echo $ref_rel; ?>unete" id="lista_pag">Únete</a></li>
						<li style="margin-right: 5px;">
							<button id="button_dona" class="rosa" onclick="location.href='<?php echo $ref_rel; ?>dona?ref=dona';" id="button_dona" style=" font-family: 'Lato', sans-serif; font-size: 13px; ">DONA</button>
						</li>


					</ul>
				</div>
				<!--Redes y busqueda-->
				<div class="col-md-2 col-lg-2" id="redes_principal">
					<div class="row" style="padding: 0px;">
						<ul class="top-social-icons list-inline" id="div_redes">
							<li>
								<a href="https://www.facebook.com/tortillademaizmexicana/" target="_blank"><i class="fa fa-facebook" style="font-size: 24px;"></i>
								</a>
							</li>
							<li>
								<a href="https://www.instagram.com/fundaciontortilla/?hl=en" target="_blank" style="padding: 0px;"><i class="fa fa-instagram" style="font-size: 24px;"></i>
								</a>
							</li>
							<li>
								<a href="https://www.youtube.com/channel/UC1vPiYKUuijxZOijNDPfDAA" target="_blank"><i class="fa fa-youtube-play" style="font-size: 24px;"></i>
								</a>
							</li>
							<li>
								<a href="https://twitter.com/fundaciontorti" target="_blank"><i class="fa fa-twitter" style="font-size: 24px;"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--LOGO-->
				<div class="logo col-md-1" id="logo_principal">
					<img src="<?php echo $ref_rel; ?>assets/images/logo-completo-blanco-fdorosa(nuevo).jpg">
				</div>
			</div>
		</div>
	</nav>
	<div class="search-form-mobile collapse" id="search-form-mobile" style="height: 100%;">
		<form action="<?php echo $ref_rel; ?>" method="GET">
			<input type="hidden" name="view" value="resultados">
			<?php
			if (!stripos($actual_link, '/proyecto') && !stripos($actual_link, 'directorio')) {
				echo '<div class="row">
							<div class="col-xs-10 col-xs-offset-1 col-sm-6 col-sm-offset-3">
								<div class="input-group search-group">
								<input type="search" name="b" class="form-control" id="mySearch" style="height: 36px">
								<div class="input-group-addon">
								<span class="icon"><button  class="fa fa-search" style="color: #ca115e; background: transparent; border: transparent;">
								</span></button>
								</div>
								</div>
							</div>
						</div>';
			}
			?>
			<!-- <input class="search-input-mobile" type="search" id="mySearch" name="b" size="22.5"> 
				<span class="icon"><i class="fa fa-search" style="color: #ca115e;  position: relative; left: 25%;"></i></span> -->
		</form>
	</div>
</header>
<div class="scroll-up">
	<a href="#"><i class="fa fa-angle-up"></i></a>
</div>