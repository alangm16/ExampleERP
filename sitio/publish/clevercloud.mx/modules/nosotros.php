<canvas id="gradient-canvas" class="gradient-blue-solid gradient-nosotros" data-transition-in>
</canvas>

<header class="header-white">
	<section>
		<a href="./inicio">
			<img src="assets/images/clever/clever-technology-blanco.svg">
		</a>
	</section>
	<?php include('header.php'); ?>
</header>

<section class="nosotros--head">
	<div class="no-480"><br><img src="assets/images/clever/nosotros/nosotros-h.png" class="no-480"></div>
	<div class="only-480"><br><br><img src="assets/images/clever/nosotros/nosotros-movil-h1.png"></div>
</section>

<section class="text-center pt-10">
	<br>
	<h2>
	<?php echo $SECCIONES["NOSOTROS"]["header-titulo"][0]; ?>
	</h2>
</section>

<section class="global--article column-768 invert-768 nosotros--article">
	<section class="flex align-items-center">
		<p class="black desc">
		<?php echo $SECCIONES["NOSOTROS"]["header-texto"][0]; ?>
		</p>
	</section>
	<section>
		<img src="assets/images/icons_apps/nosotros-solar3.gif">
	</section>
</section>

<section class="nosotros--numeros mt-5">
	<section>
		<section>
			<h3>+120</h3>
			<span>Marcas</span>
		</section>
		<section>
			<h3>+15</h3>
			<span>Desarrolladores</span>
		</section>
		<section>
			<h3>+20</h3>
			<span>Partners</span>
		</section>
		<section>
			<h3>+13</h3>
			<span>Industrias</span>
		</section>
	</section>
</section>

<section class="global--article column-768 invert-768 nosotros--article" style="padding-top: 15px">
	<section>
		<h2> <?php echo $SECCIONES["NOSOTROS"]["titulo-articulo-1"][0]; ?></h2>
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo1-1"][0]; ?></p>
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo1-2"][0]; ?></p>
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo1-3"][0]; ?></p>
	</section>
	<section class="grid align-self-center">
		<img src="assets/images/clever/nosotros/4.png">
	</section>
</section>

<section class="global--article column-768 nosotros--article" style="padding-top: 35px;">
	<section>
		<img src="assets/images/clever/nosotros/5.png">
	</section>
	<section>
		<h2> <?php echo $SECCIONES["NOSOTROS"]["titulo-articulo-2"][0]; ?></h2>
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo2-1"][0]; ?></p>
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo2-2"][0]; ?></p> 
		<br>
		<p><?php echo $SECCIONES["NOSOTROS"]["texto-articulo2-3"][0]; ?></p>
	</section>
</section>

<section class="bg-gray nosotros--fundadores-container">
	<section class="text-center">
		<h2 class="nosotros--fundadores-title"><?php echo $SECCIONES["NOSOTROS"]["titulo-fundadores"][0]; ?></h2>
	</section>
	<section class="global--article nosotros--fundadores">
		<section>
			<div style="width: 140px; height: 140px; background: #393939; border-radius: 50%; justify-self: center;">
				<img src="assets/images/clever/nosotros/daniel.png" style="border-radius: 50%;">
			</div>
			<div>
				<p><span class="bold"><?php echo $SECCIONES["NOSOTROS"]["nombre-fundadores"][0]; ?></span> <?php echo $SECCIONES["NOSOTROS"]["puesto-fundadores"][0]; ?></p>
				<br>
				<p>
				<?php echo $SECCIONES["NOSOTROS"]["descripcion-fundadores"][0]; ?>
				</p>
			</div>
		</section>
		<section>
			<div style="width: 140px; height: 140px; background: #393939; border-radius: 50%; justify-self: center;">
				<img src="assets/images/clever/nosotros/polo.jpg" style="border-radius: 50%;"></div>
			<div>
			<p><span class="bold"><?php echo $SECCIONES["NOSOTROS"]["nombre-fundadores"][1]; ?></span> <?php echo $SECCIONES["NOSOTROS"]["puesto-fundadores"][1]; ?></p>
				<br>
				<p>
				<?php echo $SECCIONES["NOSOTROS"]["descripcion-fundadores"][1]; ?>
				</p>
			</div>
		</section>
	</section>
</section>

<section class="text-center pt-5 pb-4">
	<h2 style="font-size: 35px">
	<?php echo $SECCIONES["NOSOTROS"]["titulo-ambicion"][0]; ?>
	</h2>
	<br><br>
	<p style="font-size: 16px">
	<?php echo $SECCIONES["NOSOTROS"]["texto-ambicion"][0]; ?>
	</p>
</section>

<section class="mb-5" style="width: 100% !important; display: grid;margin-left:-100px">
	<img src="assets/images/icons_apps/nosotros-empresa.gif" class="nosotros--ambicion">
</section>

<section class="bg-gray nosotros--callable">
	<section class="global--article">
		<div>
			<h2 class="pb-4">
			<?php echo $SECCIONES["NOSOTROS"]["texto-contacto"][0]; ?>
			</h2>
		</div>
		<section>
			<br class="no-480">
			<a href="./contacto" class="article--button green">Solicita un demo&nbsp;&nbsp; <i class="fas fa-chevron-right"></i></a>
			<br class="no-480">&nbsp;
		</section>
	</section>
</section>

<?php include('footer.php'); ?>