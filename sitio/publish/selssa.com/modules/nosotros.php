<?php
function formatear_telefono_whatsapp($telefono)
{
    $solo_numeros = preg_replace('/[^0-9]/', '', $telefono);
    if(substr($solo_numeros, 0, 1) == '1' && strlen($solo_numeros) == 11)
    {
        return $solo_numeros;
    }
    if(substr($solo_numeros, 0, 2) == '52' && strlen($solo_numeros) >= 12)
    {
        return $solo_numeros;
    }
    if(strlen($solo_numeros) == 10)
    {
        return '52' . $solo_numeros;
    }
    if(strlen($solo_numeros) > 10 && substr($solo_numeros, 0, 2) != '52')
    {
        return '52' . substr($solo_numeros, -10);
    }
    return $solo_numeros;
}

$telefono_whatsapp = formatear_telefono_whatsapp($SECCIONES["CONTACTO"]["telefono-1"][0]);
?>

<section class="section section-md bg-image context-dark" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["encabezado-imagen"][0]; ?>)">
	<div class="container">
		<div class="row">
			<div class="col-xl-9">
				<h1>
					<?php echo $SECCIONES["NOSOTROS"]["encabezado-titulo"][0]; ?>
				</h1>
				<p class="small text-gray font-weight-medium">
					<?php echo $SECCIONES["NOSOTROS"]["encabezado-insignia"][0]; ?>
				</p>
				<h4 class="text-primary">
					“<?php echo $SECCIONES["NOSOTROS"]["encabezado-mensaje"][0]; ?>”
				</h4>
			</div>
		</div>
	</div>
</section>

<section class="section section-lg bg-light">
	<div class="container">
		<div class="row justify-content-center text-center">
			<div class="col-xl-8 col-md-10">
				<h2>
					<?php echo $SECCIONES["NOSOTROS"]["acerca-titulo"][0]; ?>
					<br class="d-none d-xl-block">
					<?php echo $SECCIONES["NOSOTROS"]["acerca-subtitulo"][0]; ?>
				</h2>
				<p>
					<?php echo $SECCIONES["NOSOTROS"]["acerca-mensaje"][0]; ?>
				</p>
			</div>
		</div>
		<div class="row row-30 offset-md">
			<div class="col-lg-4 col-sm-6">
				<article class="post-classic">
					<figure class="post-classic-figure">
						<a class="link-img" href="single-post.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["acerca-mision-imagen"][0]; ?>" alt="" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="post-classic-body">
						<h4 class="post-classic-title"><a href="single-post.html">Misión</a></h4>
						<p class="post-classic-text">
							<?php echo $SECCIONES["NOSOTROS"]["acerca-mision-texto"][0]; ?>
						</p>
					</div>
				</article>
			</div>
			<div class="col-lg-4 col-sm-6">
				<article class="post-classic">
					<figure class="post-classic-figure">
						<a class="link-img" href="single-post.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["acerca-vision-imagen"][0]; ?>" alt="" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="post-classic-body">
						<h4 class="post-classic-title"><a href="single-post.html">Visión</a></h4>
						<p class="post-classic-text">
							<?php echo $SECCIONES["NOSOTROS"]["acerca-vision-texto"][0]; ?>
						</p>
					</div>
				</article>
			</div>
			<div class="col-lg-4 col-sm-6">
				<article class="post-classic">
					<figure class="post-classic-figure">
						<a class="link-img" href="single-post.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["acerca-valores-imagen"][0]; ?>" alt="" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="post-classic-body">
						<h4 class="post-classic-title"><a href="single-post.html">Valores</a></h4>
						<p class="post-classic-text">
							<?php echo $SECCIONES["NOSOTROS"]["acerca-valores-texto"][0]; ?>
						</p>
					</div>
				</article>
			</div>
		</div>
	</div>
</section>

<section class="section section-lg bg-light text-center pb-0">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-8 col-md-10">
				<h3>
					<?php echo $SECCIONES["NOSOTROS"]["acerca-titulo-2"][0]; ?>
				</h3>
				<p>
					<?php echo $SECCIONES["NOSOTROS"]["acerca-mensaje-2"][0]; ?>
				</p>
				<a class="btn btn-white" href="./servicios">
					<?php echo $SECCIONES["NOSOTROS"]["acerca-boton-mensaje"][0]; ?>
				</a>
			</div>
		</div>
	</div>
	<div class="img-about-wrap">
		<img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["acerca-imagen"][0]; ?>" alt="" width="1433" height="512" loading="lazy">
	</div>
</section>
<!-- Solar Plans that Fit Your Needs-->
<section class="section section-md bg-image" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["soluciones-imagen"][0]; ?>)">
	<div class="container ">
		<div class="row row-30">
			<div class="col-md-7 wow fadeInLeft">
				<h3>
					<?php echo $SECCIONES["NOSOTROS"]["contacto-titulo"][0]; ?>
				</h3>
			</div>
			<div class="col-md-5 wow fadeInRight">
				<p>
					<?php echo $SECCIONES["NOSOTROS"]["contacto-mensaje"][0]; ?>
				</p>
				<div class="offset-40">
					<a class="btn btn-white" href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
						<?php echo $SECCIONES["NOSOTROS"]["contacto-mensaje-boton"][0]; ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section-lg bg-white text-center">
	<div class="container">
		<h5>
			<?php echo $SECCIONES["INICIO"]["clientes-insignia"][0]; ?>
		</h5>
		<h2>
			<?php echo $SECCIONES["INICIO"]["clientes-titulo"][0]; ?>
		</h2>
		<!-- Owl Carousel-->
		<div class="owl-carousel offset-lg" data-items="2" data-sm-items="3" data-md-items="4" data-lg-items="5" data-xl-items="6" data-owl="{&quot;autoplayTimeout&quot;:3500}">
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-1"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-2"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-3"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-4"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-5"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-6"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
            <div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-7"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-8"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-9"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-10"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-11"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
			<div class="partner"><a href="#"><img class="object-fit" src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-12"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
		</div>
	</div>
</section>