<!--Main Footer-->
<footer ng-controller="inicio_controller" class="main-footer style-two">
	
	<!-- Upper Box -->
	<div class="upper-box">
		<div class="auto-container">
			<h2>Suscríbete a nuestro boletín</h2>
			
			<!-- Subscribe Form -->
			<div class="subscribe-form">
				<form method="post" action=".">
					<div class="form-group clearfix">
						<span class="icon flaticon-mail"></span>
						<input type="email" name="email" ng-model="obj_suscriptor.EMAIL" value="" placeholder="Escribe tu email" required>
						<button type="button" ng-click="btn_suscribir();" class="theme-btn btn-style-four"><span class="txt">Suscríbete ahora</span></button>
					</div>
				</form>
			</div>
			
		</div>
	</div>
	
	<!-- Pattern Layer Three -->
	<div class="pattern-layer-three" style="background-image: url(assets/images/main-slider/1.png);"></div>
	<div class="auto-container">
	
    	<!-- Widgets Section -->
        <div class="widgets-section">
        	<div class="row clearfix">
            	
                <!-- Big Column -->
                <div class="big-column col-lg-4 col-md-12 col-sm-12">
                    <div class="row clearfix">
						
						<!--Footer Column-->
                        <div class="footer-column col-lg-10 col-md-6 col-sm-12">
                            <div class="footer-widget logo-widget">
								<div class="logo">
                                	<a href="."><img src="assets/images/edtech/edtech-logo-blanco.png" alt="" /></a>
                                </div>
							</div>
						</div>
						
						<!--Footer Column-->
                        <div class="footer-column col-lg-2 col-md-6 col-sm-12">
                            <!-- <div class="footer-widget links-widget">
								<h4>About Us</h4>
								<ul class="links-widget">
									<li><a href="#">Afficiates</a></li>
									<li><a href="#">Partners</a></li>
									<li><a href="#">Reviews</a></li>
									<li><a href="#">Blogs</a></li>
									<li><a href="#">Newsletter</a></li>
								</ul>
							</div> -->
						</div>
						
					</div>
				</div>
				
				<!-- Big Column -->
                <div class="big-column col-lg-8 col-md-12 col-sm-12">
                    <div class="row clearfix">
						<div class="footer-column col-lg-2 col-md-6 col-sm-12">
						</div>
						<!--Footer Column-->
                        <div class="footer-column col-lg-5 col-md-6 col-sm-12">
                            <div class="footer-widget links-widget">
								<h4>Mapa del sitio</h4>
								<ul class="links-widget">
									<li><a href="#">Inicio</a></li>
									<li><a href="#">Servicios</a></li>
									<li><a href="#">Membresías</a></li>
									<li><a href="#">Nuestra red</a></li>
									<li><a href="#">Contacto</a></li>
								</ul>
							</div>
						</div>
						
						<!--Footer Column-->
                        <div class="footer-column col-lg-5 col-md-6 col-sm-12">
                            <div class="footer-widget links-widget">
								<h4>Contacto</h4>
								<ul class="links-widget">
									<li><a href="#">valeria@edtechsociety.com.mx</a></li>
									<li><a href="#">+5256-1205-4723</a></li>
									<li><a href="./aviso-de-privacidad.pdf" target="_blank">Aviso de privacidad</a></li>
								</ul>
							</div>
							<div class="social-box">
								<a href="https://www.facebook.com/EdTech-Society-Latin-America-124858796041898" target="_blank" class="fa fa-facebook"></a>
								<a href="https://www.instagram.com/edtechsociety/?hl=es-la" target="_blank" class="fa fa-instagram"></a>
								<a href="https://twitter.com/EdtechSociety" target="_blank" class="fa fa-twitter"></a>
								<a href="https://www.linkedin.com/company/edtech-society/?viewAsMember=true" target="_blank" class="fa fa-linkedin"></a>
							</div>
						</div>
					
					</div>
				</div>
				
			</div>
		</div>
		
		<!-- Footer Bottom -->
		<div class="footer-bottom text-center">
			<div class="copyright">Copyright &copy; 2020 Edtech Society</div>
		</div>
		
	</div>
</footer>