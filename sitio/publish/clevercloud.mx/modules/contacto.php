<section id="gradient-canvas" class="gradient-contacto" data-transition-in>
</section>

<header class="header-white">
	<section>
		<a href="./inicio">
			<img src="assets/images/clever/clever-technology-blanco.svg">
		</a>
	</section>
	<?php include('header.php'); ?>
</header>

<article class="global--article contacto--article">
	<section class="pt-3">
		<section class="contacto--head">
			<h1 class="white"><?php echo $SECCIONES["CONTACTO"]["contacto-titulo-1"][0]; ?></h1>
			<br class="no-768"><br>
			<h2 class="white pb-8 no-480"><?php echo $SECCIONES["CONTACTO"]["contacto-subtitulo-1"][0]; ?></h2>
		</section>
		<h2><?php echo $SECCIONES["CONTACTO"]["contacto-titulo-2"][0]; ?></h2>
		<br class="no-768">
		<h6 class="gray">
		<?php echo $SECCIONES["CONTACTO"]["contacto-texto-2"][0]; ?>
		</h6>
		<br class="no-768"><br>
		<section style="display: block">
			<a href="./contacto" class="article--button orange">Chatea con nosotros&nbsp;&nbsp; <i class="fas fa-chevron-right"></i></a>
		</section>
		<br>
		<section class="contacto--social">
			<h5>Encuéntranos</h5>
			<a href="https://www.instagram.com/clevercloudapp/"><i class="fab fa-instagram"></i></a>
			<a href="https://www.facebook.com/Clever-Cloud-113593673686692"><i class="fab fa-facebook-f"></i></a>
			<a href="mailto:daniel.corona@clevertechnology.com.mx"><i class="fas fa-envelope"></i></a>
		</section>
	</section>
	<section>
		<form class="contacto--form">
			<label>App de interés</label>
			<div class="select--wrapper">
				<select class="mb-4">
					<option selected disabled>Elige una opción</option>
					<option>Website</option>
					<option>Ecommerce</option>
					<option>Blog</option>
					<option>Ingresos/Egresos</option>
					<option>Administración de Alojamientos</option>
					<option>Punto de Venta</option>
					<option>E-learning</option>
					<option>Inventario </option>
					<option>Clínica Dental</option>
					<option>Administrador de Rentas</option>
					<option>Encuestas de Satisfacción</option>
					<option>Eventos</option>
					<option>CRM</option>
					<option>Chatbot</option>
					<option>Finanzas</option>
					<option>ERP</option>
					<option>Empleados</option>
					<option>Control de Proyectos</option>
					<option>Autolavado</option>
				</select>
			</div>
			<label>Tipo de empresa</label>
			<div class="select--wrapper">
				<select class="mb-4">
					<option selected disabled>Elige una opción</option>
					<option>Emprendedor</option>
					<option>Micro 0 a 10 empleados</option>
					<option>Pequeña 10 a 50 empleados</option>
					<option>Mediana  50 a 100 empleados</option>
					<option>Grande +100 empleados</option>
				</select>
			</div>
			<label>Nombre completo</label>
			<input type="text" class="mb-4">
			<label>Telefono</label>
			<input type="tel" class="mb-4">
			<label>Correo electrónico</label>
			<input type="email" class="mb-5" placeholder="ejemplo@mail.com">
			<section class="text-center">
				<button class="article--button green">
					Enviar&nbsp;&nbsp; <i class="fas fa-chevron-right"></i>
				</button>
			</section>
		</form>
	</section>
</article>

<?php include('footer.php'); ?>