<?php
$opts = [
        "http" => [
			"method" => "GET",
			"header" =>
			"token: ".$token." \r\n"
        ]
    ];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/website/menu/', false, $context);
$menu = json_decode($reponse, true)["data"];
$categorias = json_decode($reponse, true)["categorias"];

echo "<script>
	var global_public_repo = '".$global_public_repo."';
	var menu = ".json_encode($menu).";
	var categorias = ".json_encode($categorias).";
</script>";

?>
<style>
	.nav-pills .nav-link.active {
		background-color: #BC961F;
		color: #fff;
	}
	.nav-pills .nav-link.active:hover {
		background-color: #a3821c;
		color: #fff;
	}
	header {
		display: none !important;
	}
	body{
	background-color:  <?php echo $SECCIONES["MENU"]["fondo-color"][0]; ?>;
	background-size: 100%;
	margin:0;
	padding:0;
	}
	.txt-color *{
		color: <?php echo $SECCIONES["MENU"]["color-txt"][0]; ?>!important;
	}
	
</style>

<div class="txt-color">
	<section class="wn__recent__post style-two ptb--80">
		<div class="container" id="vue-content">
			<div class="row">
				<div class="col-lg-12">
					<div class="section__title text-center">
						<h1 class="title__be--2"><span class="color--theme">Menú</span></h1>
						<p style="font-size: 25px;">Los sabores que te harán sentir bien. <br> Relájate, llegaste a casa. </p>
					</div>
				</div>
			</div>
			<nav class="nav nav-pills mt-5 mb-3 justify-content-center" id="nav-categorias">
				<a
					class="nav-item nav-link"
					v-for="categoria in categorias"
					:id="`categoria-${categoria.ID}`"
					@click="filter(categoria.ID)">
						<b>{{categoria.NOMBRE}}</b>
				</a>
			</nav>
			<div class="row mt--50" style="margin-top: -10px;">
				<div class="col-md-6 col-lg-6 col-sm-12 card-producto" style="margin-top: 40px;" v-for="item in visible_menu">
					<div class="post__itam">
						<div class="content_menu ">
							<div class="list__view">
								<div class="thumb">
									<img class="image_menu border-0" :src="`${global_public_repo}/${item.IMAGEN}`" alt="product images" style="margin-top: 40px;" v-if="item.IMAGEN">
									<img class="image_menu" src="assets/images/no-image.png" alt="product images" style="margin-top: 40px;" v-else>
								</div>
								<div class="desc-menu" style="padding-top: 0; ">
									<h2>{{item.NOMBRE}}</h2>
									<ul class="prize__box">
										<li>$ {{item.PRECIO}} </li>
									</ul>
									<p class="menu_p" style="text-align:justify"> {{item.DESCRIPCION}} </p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>