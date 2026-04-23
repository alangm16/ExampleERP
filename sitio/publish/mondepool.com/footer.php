</main>
<footer class="main-footer">
	<div class="pattern-layer">
		<div class="pattern-1" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-12.png);"></div>
		<div class="pattern-2" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-13.png);"></div>
		<div class="pattern-3" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-14.png);"></div>
	</div>
	<div class="auto-container">
		<div class="footer-top clearfix">
			<div class="line-shape" style="background-image: url(<?php echo $ref_rel;?>assets/images/shape/shape-11.png);"></div>
			<div class="text pull-left">
				<h2>Contáctanos vía whatsapp</h2>
			</div>
			<div class="support-box pull-right">
				<a href="https://wa.me/525571600348" target="_blank"><i class="fas fa-phone"></i>55-7160-0348</a>
			</div>
		</div>
		<div class="widget-section">
			<div class="row clearfix">
				<div class="col-lg-3 col-md-6 col-sm-12 footer-column">
					<div class="footer-widget logo-widget">
						<figure class="footer-logo"><a href="<?php echo $ref_rel;?>inicio">
							<img src="<?php echo $ref_rel;?>assets/images/logo.png" alt=""></a>
						</figure>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 footer-column">
					<div class="footer-widget contact-widget ml-70">
						<div class="widget-title">
							<h4>Dirección</h4>
						</div>
						<div class="widget-content">
							<ul class="info-list clearfix">
								<li><i class="fa fa-map-marker-alt"></i><?php echo $SECCIONES["CONTACTO"]["Direccion"][0]; ?></li>
								<li><i class="fa fa-phone"></i><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Telefono1"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Telefono1"][0], true)["texto"]; ?></a></li>
								<li><i class="fa fa-phone"></i><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Telefono2"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Telefono2"][0], true)["texto"]; ?></a></li>
								<li><i class="fa fa-envelope-open-text"></i><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["Email"][0], true)["link"]; ?> "> <?php echo json_decode($SECCIONES["CONTACTO"]["Email"][0], true)["texto"]; ?></a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-12 footer-column">
					<div class="footer-widget links-widget ml-70">
						<div class="widget-title">
							<h4>Links de interés</h4>
						</div>
						<div class="widget-content">
							<ul class="links-list clearfix">
								<li><a href="<?php echo $ref_rel;?>albercas">Modelos albercas</a></li>
								<li><a href="<?php echo $ref_rel;?>clientes">Nuestros clientes</a></li>
								<li><a href="<?php echo $ref_rel;?>accesorios">Accesorios para piscinas</a></li>
								<li><a href="<?php echo $ref_rel;?>nosotros">Nosotros</a></li>
								<li><a href="<?php echo $ref_rel;?>contacto">Contacto</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="auto-container">
			<div class="bottom-inner">
				<div class="copyright">
					<p>&copy; 2021 por MONDE POOL</p>
				</div>
				<ul class="social-links clearfix">
					<li><a target="_blank" href="https://api.whatsapp.com/send/?phone=5215571600348&text=%C2%A1Hola%21+Vi+tu+sitio+ADN%2C+%C2%BFme+podr%C3%ADas+brindar+m%C3%A1s+informaci%C3%B3n%3F&app_absent=0"><span class="fab fa-whatsapp"></span></a></li>
				<li><a target="_blank" href="https://www.facebook.com/MONDE-POOL-346461122717688/"><span class="fab fa-facebook-square"></span></a></li>
				<li><a target="_blank" href="https://www.tiktok.com/@mondepooloficial1"><span class="fab fa-tiktok"></span></a></li>
				<li><a target="_blank" href="https://www.instagram.com/monde_pool/"><span class="fab fa-instagram"></span></a></li>
				<li><a target="_blank" href="https://www.youtube.com/watch?v=5yQUATiFPtI&feature=youtu.be&ab_channel=MONDEPOOL"><span class="fab fa-youtube"></span></a></li>
				</ul>
			</div>
		</div>
	</div>
</footer>
<button class="scroll-top scroll-to-target" data-target="html">
<span class="fa fa-angle-up"></span>
</button>
</div>