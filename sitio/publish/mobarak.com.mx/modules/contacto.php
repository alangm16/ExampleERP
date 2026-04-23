<!-- Page Banner Start -->
<div class="section page-banner-section" style="background-image:url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["encabezado-contacto"][0]; ?>);">
    <div class="shape-2"></div>
        <div class="container">
            <div class="page-banner-wrap">
                <div class="row">
                    <div class="col-lg-12">
                    <!-- Page Banner Content Start -->
                        <div class="page-banner text-center">
                            <h2 class="title">Contacto</h2>
                            <ul class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contacto</li>
                            </ul>
                        </div>
                                <!-- Page Banner Content End -->
                    </div>
                </div>
            </div>
        </div>
</div>
<div class="section contact-info-section section-padding-02">
	<div class="container">
		<!-- Contact Info Wrap Start -->
		<div class="contact-info-wrap">
			<div class="row">
				<div class="col-lg-4 col-sm-6">
					<!--Single Contact Info Start -->
					<div class="single-contact-info text-center">
						<div class="info-icon">
							<i class="flaticon-phone-call"></i>
						</div>
						<div class="info-content">
							<h5 class="title">
                                <?php echo $SECCIONES["CONTACTO"]["texto-telefono"][0]; ?>
                            </h5>
							<p>
                                <a href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]); ?>" target="_blank">
                                    +<?php echo $SECCIONES["CONTACTO"]["numero-telefono"][0]; ?>
                                </a>
                            </p>
						</div>
					</div>
					<!--Single Contact Info End -->
				</div>
				<div class="col-lg-4 col-sm-6">
					<!--Single Contact Info Start -->
					<div class="single-contact-info text-center">
						<div class="info-icon">
							<i class="flaticon-email"></i>
						</div>
						<div class="info-content">
							<h5 class="title">
                                <?php echo $SECCIONES["CONTACTO"]["texto-correo"][0]; ?>
                            </h5>
							<p>
                                <a href="mailto:<?php echo $SECCIONES["CONTACTO"]["direccion-correo"][0]; ?>">
                                    <?php echo $SECCIONES["CONTACTO"]["direccion-correo"][0]; ?>
                                </a>
                            </p>
						</div>
					</div>
					<!--Single Contact Info End -->
				</div>
				<div class="col-lg-4 col-sm-6">
					<!--Single Contact Info Start -->
					<div class="single-contact-info text-center">
						<div class="info-icon">
							<i class="flaticon-pin"></i>
						</div>
						<div class="info-content">
							<h5 class="title">
                                <?php echo $SECCIONES["CONTACTO"]["texto-ubicacion"][0]; ?>
                            </h5>
							<p>
                                <?php echo $SECCIONES["CONTACTO"]["corta-ubicacion"][0]; ?>
                            </p>
						</div>
					</div>
					<!--Single Contact Info End -->
				</div>
			</div>
		</div>
		<!-- Contact Info Wrap End -->
	</div>
</div>
<div class="section contact-form-section section-padding">
            <div class="container">
                <!-- Contact Wrap Start -->
                <div class="contact-wrap">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="form-title text-center">
                                <h2 class="title">Nuestros especialistas se pondrán en contacto </h2>
                            </div>
                            <!-- Contact Form Wrap Start -->
                            <div class="contact-form-wrap"  id="vue-content">
                                <form id="contactForm"  data-dashlane-rid="4410c57d9fdd9e40" data-form-type="contact">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <!-- Single Form Start -->
                                            <div class="single-form">
                                                <input class="form-control" type="text" id="txtNombre" placeholder="Nombre" data-dashlane-rid="b05ddd8f3f6d6a61" data-kwimpalastatus="alive" data-kwimpalaid="1643320211592-0" data-form-type="name">
                                            </div>
                                            <!-- Single Form End -->
                                        </div>
                                        <div class="col-md-6">
                                            <!-- Single Form Start -->
                                            <div class="single-form">
                                                <input class="form-control" type="email" id="txtEmail" placeholder="Correo" data-dashlane-rid="1093623d59da9ef9" data-kwimpalastatus="alive" data-kwimpalaid="1643320211592-1" data-form-type="email">
                                            </div>
                                            <!-- Single Form End -->
                                        </div>
                                        <div class="col-md-6">
                                            <!-- Single Form Start -->
                                            <div class="single-form">
                                                <input class="form-control" type="text" id="txtNumero" placeholder="Numero" data-dashlane-rid="d56c5c18d0cf153d" data-form-type="other">
                                            </div>
                                            <!-- Single Form End -->
                                        </div>
                                        <div class="col-md-6">
                                            <!-- Single Form Start -->
                                            <div class="single-form">
                                                <input class="form-control" type="text" id="txtApellidos" placeholder="Asunto" data-dashlane-rid="d9967fa5aa7739b7" data-form-type="other">
                                            </div>
                                            <!-- Single Form End -->
                                        </div>
                                        <div class="col-md-12">
                                            <!-- Single Form Start -->
                                            <div class="single-form">
                                                <textarea class="form-control" id="txtMensaje" placeholder="Escribe tu mensaje" data-dashlane-rid="72d0459d48ff1f3d" data-form-type="other"></textarea>
                                            </div>
                                            <!-- Single Form End -->
                                        </div>
                                        <div class="col-md-12">
                                            <!--  Single Form Start -->
                                            <div class="form-btn text-center">
                                                <button class="btn"  v-on:click="enviar_mensaje()" data-dashlane-rid="3b3e5d1180ffa9e8" data-dashlane-label="true" data-form-type="action">Enviar Mensaje</button>
                                            </div>
                                            <!--  Single Form End -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Contact Form Wrap End -->
                        </div>
                    </div>
                </div>
                <!-- Contact Wrap End -->
            </div>
        </div>
<!-- Mapa -->
<iframe
	src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.594802498593!2d-99.16728308509401!3d19.3866899869104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff0af64b680d%3A0x998e65d7536618f3!2sEugenia+813%2C+Col+del+Valle+Centro%2C+03100+Ciudad+de+M%C3%A9xico%2C+CDMX!5e0!3m2!1ses!2smx!4v1503688041682"
	width="100%"
	height="400"
	></iframe>
<!-- End Mapa -->

<script src="./modules/contacto.js"></script>
