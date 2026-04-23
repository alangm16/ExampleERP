<!-- Preloader -->
<div class="preloader"></div>
	
<!-- Main Header-->
<header class="main-header header-style-two">
	
	<!-- Header Upper -->
    <div class="header-upper">
    	<div class="auto-container">
        	<div class="clearfix">
            	
            	<div class="pull-left logo-box">
                	<div class="logo">
                		<a href="index.html">
                			<img id="main-logo" src="assets/images/edtech/edtech-logo-web-3.png" alt="" title="Edtech Society">
                		</a>
                	</div>
                </div>
               	
               	<div class="nav-outer clearfix">
					<!--Mobile Navigation Toggler-->
					<?php
					if ($_REQUEST["view"] != "beyond-hybrid") {
					?>
                    <div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
                    <?php
					}
					?>
					<!-- Main Menu -->
					<nav class="main-menu show navbar-expand-md">
						<div class="navbar-header">
							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>

						<div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
							<ul class="navigation clearfix">
								<?php
								if ($_REQUEST["view"] != "beyond-hybrid") {
									echo '<script>var fixed_header = true </script>';
								?>
								<li class="">
									<a href="#inicio">Inicio</a>
								</li>
								<!-- <li class="">
									<a href="#">Nosotros</a>
								</li> -->
								<li class="">
									<a href="#servicios">Servicios</a>
								</li>
								<!-- <li class="">
									<a href="#">Ventajas</a>
								</li> -->
								<li class="">
									<a href="#membresias">Membresías</a>
								</li>
								<li class="">
									<a href="#nuestrared">Nuestra red</a>
								</li>
								<li class="">
									<a href="#contacto">Contacto</a>
								</li>
								<li class="">
									<a href="./beyond-hybrid" class="font-weight-bold">BEYOND-HYBRID</a>
								</li>
								<?php
								}else{
									echo '<script>var fixed_header = false </script>';
								}
								?>

							</ul>
						</div>
						
					</nav>
					<?php
					if ($_REQUEST["view"] != "beyond-hybrid") {
					?>
					<div class="outer-box">
						<ul class="login-nav">
							<li style="visibility: hidden;"><a href="#">Inicia sesión</a></li>
							<li><a target="_blank" href="https://learning.edtechsociety.com.mx/">Learning Center</a></li>
						</ul>
					</div>
					<?php
					}
					?>
				</div>

            </div>
        </div>
    </div>
    <!-- End Header Upper -->
    
	<!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <div class="close-btn"><span class="icon flaticon-multiply"></span></div>
        
        <nav class="menu-box">
            <div class="nav-logo">
            	<a href="index.html">
            		<img id="main-logo" src="assets/images/edtech/edtech-logo-web-3.png" alt="" title="Edtech Society">
            	</a>
        	</div>
            <div class="menu-outer">
				<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
			</div>
        </nav>
    </div>
	<!-- End Mobile Menu -->
	
</header>
<!-- End Main Header -->