<style>
.contact-us .icon-box-content p {
	white-space: initial !important;
}
</style>

<div class="page-wrapper">
	<!-- Start of Main -->
	<main class="main">
		<!-- Start of Page Header -->
		<div class="page-header">
			<div class="container">
				<h1 class="page-title mb-0"><?php echo $SECCIONES["CONTACTO"]["titulo-pagina"][0]; ?></h1>
			</div>
		</div>
		<!-- End of Page Header -->
		<!-- Start of Breadcrumb -->
		<nav class="breadcrumb-nav mb-10 pb-1">
			<div class="container">
				<ul class="breadcrumb">
					<li><a onclick="history.back()"><?php echo $SECCIONES["CONTACTO"]["etiqueta-1"][0]; ?></a></li>
					<li><?php echo $SECCIONES["CONTACTO"]["etiqueta-2"][0]; ?></li>
				</ul>
			</div>
		</nav>
		<!-- End of Breadcrumb -->
		<!-- Start of PageContent -->
		<div class="page-content contact-us">
			<div class="container">
				<section class="content-title-section mb-10">
					<h3 class="title title-center mb-3"><?php echo $SECCIONES["CONTACTO"]["titulo-con"][0]; ?>
					</h3>
					<p class="text-center"><?php echo $SECCIONES["CONTACTO"]["desc-con"][0]; ?>
					</p>
				</section>
				<!-- End of Contact Title Section -->
				<section class="contact-information-section mb-10">
					<div class=" swiper-container swiper-theme " data-swiper-options="{
						'spaceBetween': 20,
						'slidesPerView': 1,
						'breakpoints': {
						'480': {
						'slidesPerView': 2
						},
						'768': {
						'slidesPerView': 3
						},
						'992': {
						'slidesPerView': 4
						}
						}
						}">
						<div class="swiper-wrapper row cols-xl-4 cols-md-3 cols-sm-2 cols-1" style="padding-left: 180px;">
							<div class="swiper-slide icon-box text-center icon-box-primary">
								<span class="icon-box-icon icon-email">
								<i class="w-icon-envelop-closed"></i>
								</span>
								<div class="icon-box-content">
									<h4 class="icon-box-title"><?php echo $SECCIONES["CONTACTO"]["forma-1"][0]; ?></h4>
									<p><?php echo $SECCIONES["CONTACTO"]["desc-forma-1"][0]; ?></p>
								</div>
							</div>
							<div class="swiper-slide icon-box text-center icon-box-primary">
								<span class="icon-box-icon icon-headphone">
								<i class="w-icon-call" style="font-size: 4em;"></i>
								</span>
								<div class="icon-box-content">
									<h4 class="icon-box-title"><?php echo $SECCIONES["CONTACTO"]["forma-2"][0]; ?></h4>
									<p><?php echo $SECCIONES["CONTACTO"]["desc-forma-2"][0]; ?></p>
								</div>
							</div>
							<div class="swiper-slide icon-box text-center icon-box-primary">
								<span class="icon-box-icon icon-map-marker">
								<i class="w-icon-map-marker"></i>
								</span>
								<div class="icon-box-content">
									<h4 class="icon-box-title"><?php echo $SECCIONES["CONTACTO"]["forma-3"][0]; ?></h4>
									<p><?php echo $SECCIONES["CONTACTO"]["desc-forma-3"][0]; ?></p>
								</div>
							</div>
						</div>
					</div>
				</section>
				<!-- End of Contact Information section -->
				<hr class="divider mb-10 pb-1">
				<section class="contact-section">
					<div class="row gutter-lg pb-3">
						<div class="col-lg-6 mb-8" id="vue-contacto" style="margin: auto;">
							<h4 class="title mb-3"><?php echo $SECCIONES["CONTACTO"]["titulo-form"][0]; ?></h4>
							<form class="form contact-us-form" @submit.prevent="enviarEmail" action="#" method="post">
								<div class="form-group">
									<label for="username"><?php echo $SECCIONES["CONTACTO"]["campo-form-1"][0]; ?></label>
									<input type="text" id="contactform-name" name="username" class="form-control">
								</div>
								<div class="form-group">
									<label for="email_1"><?php echo $SECCIONES["CONTACTO"]["campo-form-2"][0]; ?></label>
									<input type="email" id="contactform-email" name="email_1" class="form-control">
								</div>
								<div class="form-group">
									<label for="message"><?php echo $SECCIONES["CONTACTO"]["campo-form-3"][0]; ?></label>
									<textarea id="contactform-text" name="message" cols="30" rows="5" class="form-control"></textarea>
								</div>
								<button type="submit" class="btn btn-dark btn-rounded"><?php echo $SECCIONES["CONTACTO"]["btn-form"][0]; ?></button>
							</form>
						</div>
					</div>
				</section>
				<!-- End of Contact Section -->
			</div>
		</div>
		<!-- End of PageContent -->
	</main>
	<!-- End of Main -->
</div>
<!-- Plugin JS File -->
<script src="./assets/vendor/jquery/jquery.min.js"></script>
<script src="./assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="./assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="./assets/js/main.min.js"></script>