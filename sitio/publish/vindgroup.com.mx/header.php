<style>
.page_header.theme_header {
    height: 90px;
}
</style>
<header class="page_header theme_header cs">
				<div class="container">
					<div class="row mainrow">
						<div class="col-md-9">
							<!-- main nav start -->
							<nav class="mainmenu_wrapper">
								<ul class="mainmenu nav sf-menu">									
									<li class="active">
										<a href="./inicio.php"><img src="./assets/images/logo.png" alt=""></a>
									</li>
								</ul>
							</nav>
							<!-- eof main nav -->
							<span class="toggle_menu">
								<span></span>
							</span>
						</div>
						<div class="col-md-3 text-right">
							<ul class="inline-dropdown inline-block">
								<li class="dropdown login-dropdown">

									<a class="header-button" id="login" data-target="#" href="index.html" data-toggle="dropdown" aria-haspopup="true" role="button" aria-expanded="false">
										<!-- <i class="flaticon-social"></i> -->
										<?php if($_SESSION["IMAGEN"] == NULL){?>
										<span class="avatar avatar-sm rounded-circle">
											<img alt="Image placeholder" src="assets/images/user.png" style="width: 50px; border-radius: 50px;">
										</span>
										<?php } else{?>
										<span class="avatar avatar-sm rounded-circle">
											<img alt="Image placeholder" src="<?=$global_public_repo.'/'.$_SESSION['IMAGEN']?>" style="width: 50px; border-radius: 50px;">
										</span>
										<?php } ?>
									</a>

									<div class="dropdown-menu " aria-labelledby="login" style="min-width: 180px; padding: 25px;" >
											 
												<label class="font-weight-light text-secondary" style="color: #464646; font-weight: 100; font-size: 12px;"> Usuario: 
												<?php
													// echo $_SESSION["usuario"]-> NOMBRE;
													echo $_SESSION["nombre"];
												?>
												</label>
												<br>
												<a href="<?php echo $ref_rel; ?>configuracion-perfil" type="button" class=" btn-primary btn-sm" style="padding:3.5px;">
													Configurar perfil
												</a><br>
												<a href="<?php echo $ref_rel; ?>?logout=true" type="button"   class=" btn-warning btn-sm" >
													    Cerrar sesión      
												</a>
										
									</div>

								</li>
							</ul>
						</div>
					</div>
					<div class="row searchrow">
						<div class="col-sm-12 text-right">
							<div class="widget_search">
								<form method="get" class="searchform form-inline" action="/">
									<div class="form-group">
										<label class="sr-only" for="headeer-widget-search">Search for:</label>
										<input id="headeer-widget-search" type="text" value="" name="search" class="form-control" placeholder="Type and Hit Enter">
									</div>
									<button type="submit" class="theme_button">Search</button>
								</form>
							</div>
							<div class="search_form_close">
								<i class="flaticon-cancel"></i>
							</div>
						</div>
					</div>
				</div>
</header>