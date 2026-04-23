<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="ht__bradcaump__area bg-image--5" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["LIBRERIA"]["principal-imagen"][0]; ?>);">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="bradcaump__inner text-center">
						<h2 class="bradcaump-title"> <?php echo $SECCIONES["LIBRERIA"]["principal-titulo"][0]; ?></h2>
					</div>
				</div>
			</div>
		</div>
</div>
<footer id="wn__footer" class="footer__area brown--color txt-color">
			<div class="text-center">
				<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="footer__widget footer__menu">
								<div class="ft__logo">
									<a href="#" class="p-0 m-0">
										<img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][2]; ?>" alt="logo" width="400" height="300">
									</a>
									<?php echo $SECCIONES["PRINCIPAL"]["banner-parrafo"][2]; ?>
								</p>
								</div>
								<div class="footer__content">
									<ul class="social__net social__net--2 d-flex justify-content-center">
										<li><a href="https://www.facebook.com/ElDesastreCafeYLibros"><i class="fab fa-facebook-square"></i></a></li>
										<li><a href="https://twitter.com/desastrelibros?lang=es"><i class="fab fa-twitter"></i></a></li>
										<li><a href="https://instagram.com/eldesastre_cafeylibros?utm_medium=copy_link"><i class="fab fa-instagram"></i></a></li>
									</ul>
									<p><?php echo $SECCIONES["CONTACTO"]["direccion"][0]; ?></p>
									<p>Teléfono: <?php echo $SECCIONES["CONTACTO"]["telefono"][0]; ?> | WhatsApp: <?php echo $SECCIONES["CONTACTO"]["whatsapp"][0]; ?></p>
									<p><?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?></p>				
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="copyrights">©2021 EL-DESASTRE </div>
				</div>
			</div>
		</footer>
</body>
</html>