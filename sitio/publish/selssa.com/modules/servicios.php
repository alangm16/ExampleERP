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

function formatear_telefono_display($telefono)
{
    $solo_numeros = preg_replace('/[^0-9]/', '', $telefono);
    if(strlen($solo_numeros) >= 12 && substr($solo_numeros, 0, 2) == '52')
    {
        $codigo_pais = '52';
        $codigo_area = substr($solo_numeros, 2, 2);
        $numero_1 = substr($solo_numeros, 4, 4);
        $numero_2 = substr($solo_numeros, 8);
        return '+' . $codigo_pais . ' (' . $codigo_area . ') ' . $numero_1 . ' ' . $numero_2;
    }
    if(strlen($solo_numeros) == 10)
    {
        $codigo_area = substr($solo_numeros, 0, 2);
        $numero_1 = substr($solo_numeros, 2, 4);
        $numero_2 = substr($solo_numeros, 6);
        return '+52 (' . $codigo_area . ') ' . $numero_1 . ' ' . $numero_2;
    }
    return $telefono;
}

$telefono_whatsapp = formatear_telefono_whatsapp($SECCIONES["CONTACTO"]["telefono-1"][0]);
$telefono_display = formatear_telefono_display($SECCIONES["CONTACTO"]["telefono-1"][0]);
?>

<div id="vue-content">

<section 
	class="section section-md bg-image context-dark"
	style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["encabezado-imagen"][0]; ?>);">
	<div class="container">
		<div class="row">
			<div class="col-xl-9">
				<h1 class="text-white">
					<?php echo $SECCIONES["SERVICIOS"]["encabezado-titulo"][0]; ?>
				</h1>
				<p class="small font-weight-medium">
					<?php echo $SECCIONES["SERVICIOS"]["encabezado-insignia"][0]; ?>
				</p>
				<h4 class="text-white">
					“<?php echo $SECCIONES["SERVICIOS"]["encabezado-mensaje"][0]; ?>”
				</h4>
			</div>
		</div>
	</div>
</section>

<section class="section section-lg bg-white">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-5">
				<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["servicio-imagen-1"][0]; ?>" alt="" width="460" height="280" loading="lazy" class="selssa-img-2">
			</div>
			<div class="col-lg-6">
				<div class="tooltip_ Arrow selssa-li"><h3>1) Iluminación</h3><span class="tooltiptext">Somos expertos en el diseño, venta e instalación de productos de iluminación de las mejores marcas,  con altos estándares de calidad a precios competitivos.</span></div>
				<ul class="selssa-ul">
					<div class="tooltip_ Arrow selssa-li" >
					<li class="selssa-li">Proyectos de Iluminación y control.</li>
					<span class="tooltiptext">Desarrollamos el proyecto de iluminación adecuado a tus necesidades. Iluminamos espacios, dándoles vida y lo más importante: nos apegamos a las normas y a las regulaciones del país.</span></div>
					<div class="tooltip_ Arrow selssa-li" style="margin-top: 10px;">
					<li class="selssa-li">Suministro e Instalación de luminarias.</li>
					<span class="tooltiptext">Suministramos e instalamos tus luminarias solares, industriales, a prueba de explosión, etc. Con personal técnico altamente experimentado y capacitado.</span></div>
					<div class="tooltip_ Arrow selssa-li " style="margin-top: 10px;">
					<li class="selssa-li">Distribución de las mejores marcas de iluminación del mercado.</li>
					<span class="tooltiptext">Somos representantes de las marcas más reconocidas del mercado de la iluminación en México. Esto nos permite ofrecerle una oferta técnico-comercial adecuada a tus necesidades y presupuesto.</span></div>					
					<div class="tooltip_ Arrow selssa-li " style="margin-top: 10px;">
					<li class="selssa-li">Retrofits de luminarias de tecnología obsoleta por luminarias LED</li>
					<span class="tooltiptext">Contamos con todo el expertise necesario para presentarle una propuesta para la renovación de su iluminación. Al tener alianzas con las marcas de iluminación reconocidas en el mercado, podemos ofrecer la solución más adecuada y a un precio sumamente competitivo. </span></div>					
					<div class="tooltip_ Arrow selssa-li " style="margin-top: 10px;">
					<li class="selssa-li">Diseño y fabricación a medida de luminarias LED (customized)</li>
					<span class="tooltiptext">Contamos con todo el conocimiento técnico comercial para ofrecer productos “customized”, trajes a la medida. Nosotros te podemos ayudar a desarrollar cualquier tipo de luminario para tus necesidades, a un precio muy atractivo.</span></div>						
					<div class="tooltip_ Arrow selssa-li " style="margin-top: 10px;">
					<li class="selssa-li">Proyectos industriales y residenciales con paneles fotovoltáicos./li>
					<span class="tooltiptext">Ofrecemos la mejor solución técnico-comercial a tus necesidades para la generación de energía fotovoltaica.</span></div>
					<div class="tooltip_ Arrow selssa-li " style="margin-top: 10px;">
					<li class="selssa-li">Mantenimiento de sistemas de iluminación. </li>
					<span class="tooltiptext">Contamos con la mejor propuesta para el mantenimiento de tu sistema de iluminación.</span></div>					
				</ul>
			</div>
		</div>
	</div>
</section>

<div class="section-divider">
    <div class="container">
    	<hr>
    </div>
</div>
<section class="section section-lg bg-white">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-5">
				<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["servicio-imagen-2"][0]; ?>" alt="" width="460" height="280" loading="lazy" class="selssa-img-2">
			</div>
			<div class="col-lg-6">
			<div class="tooltip_ Arrow selssa-li "><h3>2) Instalaciones Eléctricas </h3>
			<span class="tooltiptext">Te ofrecemos la mejor oferta del mercado para su instalación eléctrica industrial, comercial, residencial, a prueba de explosión, alumbrado público, etc.
Instalaciones de: sistemas solares, luminarias comerciales, residenciales, alumbrado público, solares, equipos de baja, media y alta tensión, sistemas de puesta a tierra, plantas de emergencia, UPS´s, HVAC (sistemas de aire acondicionado de precisión y control, chillers, confort, mini splits), balanceo de cargas, etc.
</span></div>	
				<ul class="selssa-ul">
					<li class="selssa-li">Baja y media tension.</li>
					<li class="selssa-li">Áreas clasificadas.</li>
					<li class="selssa-li">Instalación de luminarias convencionales, LED & áreas clasificadas.</li>
					<li class="selssa-li">Instalación y monitoreo de Plantas de emergencia, subestaciones eléctricas, HVAC. Aires acondicionados de precision, confort, minisplit, chillers.
					</li>
					<li class="selssa-li">Red de tierras.</li>
					<li class="selssa-li">Cambio de activos mercado mayorista.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<div class="section-divider">
    <div class="container">
    	<hr>
    </div>
</div>

<section class="section section-lg bg-white">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-5">
				<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["servicio-imagen-3"][0]; ?>" alt="" width="460" height="280" loading="lazy" class="selssa-img-2">
			</div>
			<div class="col-lg-6">
			<div class="tooltip_ Arrow selssa-li "><h3>3) Material Eléctrico </h3>
			<span class="tooltiptext">Somos representantes de las principales marcas de material eléctrico del medio eléctrico. Somos la mejor opción para el suministro del material eléctrico para tus obras y proyectos.</span></div>	
							<ul class="selssa-ul">
					<li class="selssa-li"> Venta de material eléctrico de las marcas más reconocidas en el mercado.</li>
					<li class="selssa-li"> Venta de tableros eléctricos y de control.</li>
					<li class="selssa-li"> Venta de transformadores.</li>
					<li class="selssa-li"> Venta de subestaciones.</li>
					<li class="selssa-li">Venta de plantas de emergencia</li>
					<li class="selssa-li">Venta de UPS's</li>
					<li class="selssa-li">Venta de equipos de aire acondicionado.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<div class="section-divider">
    <div class="container">
    	<hr>
    </div>
</div>

<section class="section section-lg bg-white">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-5">
				<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["servicio-imagen-4"][0]; ?>" alt="" width="460" height="280" loading="lazy" class="selssa-img-2">
			</div>
			<div class="col-lg-6">
			<div class="tooltip_ Arrow selssa-li "><h3>4) Calidad de la Energía</h3>
			<span class="tooltiptext">Contamos con personal técnico certificado y con suficientes equipos de medición de alto desempeño trifásicos para el análisis de parámetros eléctricos, disturbios de línea, transitorios, desbalanceo de cargas, sobretensiones, sobrecorrientes, etc.
Contamos con cámaras termográficas FLUKE para el análisis de temperatura en cualquier equipo de tu instalación.
Llevamos a cabo estudios de coordinación de protecciones, arc flash, calidad de energía, etc.
Presentamos un reporte profesional con todas las sugerencias para corregir cualquier problema con su calidad de energía en su instalación eléctrica.
</span></div>	
				<ul class="selssa-ul">
					<li class="selssa-li">Monitoreo de parámetros eléctricos con analizadores de redes trifásicos de alto desempeño.</li>
					<li class="selssa-li">Monitoreo de parámetros eléctricos con analizadores de redes trifásicos de alto desempeño.</li>
					<li class="selssa-li">Balanceo de cargas.</li>
					<li class="selssa-li">Proyectos para cumplimiento de Código de Red.</li>
					<li class="selssa-li">Estudios de corto circuito.</li>
					<li class="selssa-li">Estudios de coordinación de protecciones.</li>
					<li class="selssa-li">Estudios de Arc Flash.</li>
					<li class="selssa-li"> Estudios de termografía.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<div class="section-divider">
    <div class="container">
    	<hr>
    </div>
</div>

<section class="section section-lg bg-white">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-5">
				<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["servicio-imagen-5"][0]; ?>" alt="" width="460" height="280" loading="lazy" class="selssa-img-2">
			</div>
			<div class="col-lg-6">
			<div class="tooltip_ Arrow selssa-li"><h3>5) Mantenimiento Eléctrico</h3>
			<span class="tooltiptext">
Nuestro personal técnico altamente calificado, le ayudará a mantener todos los componentes de su instalación eléctrica en óptimas condiciones de uso.
Nuestra solución es una propuesta técnico-comercial bastante competitiva, que le permitirá considerarnos como su única y primera opción siempre que necesite alguno de sus equipos requiera de mantenerse óptimo.
Nuestro departamento de contratos, se encargará de proporcionarle la mejor oferta para el mantenimiento preventivo y/o correctivo de sus equipos eléctrico-electrónicos.
</span></div>	
				<ul class="selssa-ul">
					<li class="selssa-li">Subestaciones eléctricas, transformadores, plantas de emergencia, UPS ́s, aires acondicionados de precisión y confort, chillers, tableros de distribución, control e iluminación, CCM ́s, etc.</li>
					<li class="selssa-li">Pruebas eléctricas a subestaciones: megger, TTR, factor de potencia, etc.</li>
					<li class="selssa-li">Venta de contratos de mantenimiento.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section section-lg bg-white">
	<div class="container">
		<h1>
			<?php echo $SECCIONES["SERVICIOS"]["proyectos-titulo"][0]; ?>
		</h1>
		<p class="offset-sm">
			<?php echo $SECCIONES["SERVICIOS"]["proyectos-mensaje"][0]; ?>
		</p>
		<div class="row row-30 offset-md">
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-1"][0]; ?>" alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-1"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-1"][0]; ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-2"][0]; ?>" alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-2"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-2"][0]; ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-3"][0]; ?>" alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-3"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-3"][0]; ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-4"][0]; ?>"  alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-4"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-4"][0]; ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-5"][0]; ?>"  alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-5"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-5"][0]; ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-xs-6">
				<div class="solution">
					<figure class="solution-figure">
						<a class="link-img" href="grid-shop.html">
							<img src="<?php echo $global_public_repo . '/' . $SECCIONES["SERVICIOS"]["proyectos-imagen-6"][0]; ?>" alt="" class="selssa-img" width="360" height="240" loading="lazy">
						</a>
					</figure>
					<div class="solution-body bg-light">
						<h4 class="solution-title">
							<a href="grid-shop.html">
								<?php echo $SECCIONES["SERVICIOS"]["proyectos-nombre-6"][0]; ?>
							</a>
						</h4>
						<p class="solution-text">
							<?php echo $SECCIONES["SERVICIOS"]["proyectos-descripcion-6"][0]; ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Get in touch-->
<section class="section section-md section-get-in-touch bg-light mb-5 pb-5">
	<div class="container">
		<div class="row row-30 justify-content-between">
			<div class="col-xl-5 col-md-6 wow fadeInLeft">
				<h2>
					<?php echo $SECCIONES["INICIO"]["contacto-titulo"][0]; ?>
				</h2>
				<p>
					<?php echo $SECCIONES["INICIO"]["contacto-mensaje"][0]; ?>
				</p>
				<div class="unit offset-md">
					<div class="unit-left">
						<div class="icon-circle bg-white">
							<svg width="64" height="64" viewbox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="64" height="64" rx="32" fill="white"></rect>
								<path d="M34.6268 25.2049C35.6555 25.4052 36.601 25.9074 37.3421 26.6471C38.0832 27.3868 38.5864 28.3304 38.7871 29.3572M34.6268 21C36.7641 21.237 38.7572 22.1923 40.2787 23.709C41.8003 25.2257 42.7599 27.2138 43 29.3467M41.9468 37.7354V40.889C41.948 41.1818 41.8879 41.4716 41.7704 41.7398C41.6529 42.0081 41.4805 42.2489 41.2644 42.4468C41.0482 42.6447 40.793 42.7954 40.5152 42.8892C40.2373 42.983 39.9429 43.0178 39.6507 42.9915C36.4098 42.64 33.2966 41.5346 30.5613 39.7642C28.0166 38.1503 25.859 35.9968 24.242 33.4569C22.462 30.7145 21.3543 27.5922 21.0085 24.3429C20.9822 24.0522 21.0168 23.7592 21.1102 23.4826C21.2035 23.206 21.3536 22.9518 21.5507 22.7362C21.7479 22.5206 21.9878 22.3484 22.2554 22.2305C22.5229 22.1125 22.812 22.0515 23.1045 22.0512H26.2642C26.7753 22.0462 27.2708 22.2269 27.6584 22.5595C28.046 22.8922 28.2991 23.3541 28.3706 23.8593C28.504 24.8685 28.7513 25.8595 29.1079 26.8132C29.2496 27.1895 29.2803 27.5984 29.1963 27.9915C29.1123 28.3846 28.9171 28.7455 28.6339 29.0313L27.2963 30.3663C28.7957 32.9981 30.9789 35.1772 33.6157 36.6737L34.9533 35.3386C35.2397 35.056 35.6012 34.8612 35.9951 34.7774C36.389 34.6935 36.7987 34.7241 37.1756 34.8656C38.1312 35.2214 39.124 35.4683 40.1352 35.6014C40.6468 35.6734 41.1141 35.9307 41.4481 36.3241C41.7821 36.7176 41.9596 37.2198 41.9468 37.7354Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
							</svg>
						</div>
					</div>
					<div class="unit-body">
						<dl class="desc-list">
							<dt class="desc-title">Tel. Móvil</dt>
							<dd class="desc-text h4">
								<a href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
									<?php echo $telefono_display; ?>
								</a>
							</dd>
						</dl>
					</div>
				</div>
			</div>
			<div class="col-md-6 wow fadeInRight">
				<form class="form-box form-box-lg" @submit="enviar_mensaje">
					<div class="form-wrap">
						<label class="form-label form-label-outside" for="contact-name">Tu nombre</label>
						<input class="form-input" id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre">
					</div>
					<div class="form-wrap">
						<label class="form-label form-label-outside" for="contact-phone">Teléfono de contacto</label>
						<input class="form-input" id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555">
					</div>
					<div class="form-wrap">
						<label class="form-label form-label-outside" for="contact-email">Correo electrónico</label>
						<input class="form-input" id="contact-email" type="email" name="email" ref="contactEmail" placeholder="e.j. ventas@selssa.com">
					</div>
					<div class="form-wrap">
						<label class="form-label form-label-outside" for="contact-message">Comentarios</label>
						<textarea class="form-input" id="contact-message" name="message" ref="contactMessage" placeholder="Tu mensaje"></textarea>
					</div>
					<div class="form-wrap">
						<button class="btn btn-block btn-dark" type="submit">Enviar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<script>
	$(document).ready(function (){
		repositionTooltips();
		$(window).resize(function () {
			repositionTooltips();
		});	
	});

	function repositionTooltips(){
		$(".tooltiptext").each(function() {
			let offset = $(this).offset();
			console.log(offset);
			//let offsetRight = window.innerWidth - ($(this).offset().left + $(this).outerWidth());
			if(offset.left < 0) offset.left = 1;
			$(this).offset(offset);
		})
	}
</script>

</div>