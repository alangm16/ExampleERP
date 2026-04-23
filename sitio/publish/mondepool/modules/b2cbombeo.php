<!-- Page Title Start -->
<section class="page-title-section" id="bombeo-publico-titulo">
		<div class="container">
			<div class="row">
				<div class="col-xl-12 text-center">
					<h2 class="text-uppercase text-white mrb-10">Bombeo de agua</h2>
					<ul class="mb-0 justify-content-center">
						<li class="breadcrumb-item"><a href="./inicio" class="text-white">Inicio</a></li>
						<li class="breadcrumb-item">Público general</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- Page Title End -->

	<style>
        /* Estilos básicos para las pestañas */
        .tabs {
            overflow: hidden;
            background-color: #ffff;
            margin-bottom: 10px;
        }

        .tablinks {
            background-color: #ddd;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 14px 16px;
            transition: 0.3s;
            font-size: 17px;
            border-radius: 4px 4px 0 0; /* Hacer que las pestañas sean más cuadradas */
            margin-right: 5px;
        }

        .tablinks:hover {
            background-color: #ccc;
        }

        .tablinks.active {
            background-color: #0C2239;
            color: white;
        }

        .tabcontent {
            display: none;
            padding: 20px 0;
        }

        .tabcontent.active {
            display: block;
        }

        .tabcontent h3 {
            margin-top: 0;
        }
    </style>
</head>
<body>
	<script>
		function ajustar_vista_bombeo(){
			let device = document.body.getAttribute('data-device-mode');
			let carouselBombeo = document.querySelectorAll('.carousel-mobile');
			let deskBombeo = document.querySelectorAll('.content-desktop');
			let featuresItem = document.querySelectorAll('.features-item');
			let navButtons = document.querySelectorAll('.owl-prev, .owl-next');

			if(device === 'mobile'){
				carouselBombeo.forEach(carousel => {
					carousel.style.display = 'block';
				});
				deskBombeo.forEach(content => {
					content.style.display = 'none';
				});
				featuresItem.forEach(item => {
					item.style.height = "auto";
				});
				navButtons.forEach(button => {
					button.style.setProperty('top', '50%', 'important');
				})
			}
			else {
				carouselBombeo.forEach(carousel => {
					carousel.style.display = 'none';
				});
				deskBombeo.forEach(content => {
					content.style.display = 'block';
				});
			}
			//console.log('device: ', device);
		};

		
		window.addEventListener('DOMContentLoaded', function(){
			ajustar_vista_bombeo();
			window.addEventListener('resize', ajustar_vista_bombeo);
		});
	</script>
    <div class="tabs" style="margin-top:40px; margin-left: 100px;">
        <button class="tablinks" onclick="openTab(event, 'bombasb2b')">Bombas</button>
        <button class="tablinks" onclick="openTab(event, 'presurizadorb2b')">Presurizadores</button>
    </div>

    <section class="service-section pdt-110 pdt-lg-105 pdb-80 tabcontent" id="bombasb2b">
        <div class="section-content">
			<div class="container content-desktop" style="display: block;">
				<div class="row">
					<?php for ($i = 1; $i <= 16; $i++) {
						echo '
							<div class="col-md-6 col-lg-4 col-xl-4">
								<div class="features-item" style="height: 95vh">
									<img src="' . $global_public_repo . '/' . $SECCIONES["Bombeo_de_agua"]["bomba-".$i."-imagen"][0] . '" alt="">
									<h4 class="service-title" style="margin-bottom: 2vh;"><a href="#">' . $SECCIONES["Bombeo_de_agua"]["bomba-".$i][0] . '</a></h4>
									<p class="mrb-0">' . str_replace("\n", "<br>", $SECCIONES["Bombeo_de_agua"]["bomba-".$i."-descripcion"][0]) . '</p>
								</div>
							</div>
						';
					} ?>
				</div>
			</div>
			<div class="container carousel-mobile" style="display: none;">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel client-items">
							<?php for ($i = 1; $i <= 16; $i++) {
								echo '
									<div class="col-md-6 col-lg-4 col-xl-4">
										<div class="features-item" style="height: 95vh">
											<img src="' . $global_public_repo . '/' . $SECCIONES["Bombeo_de_agua"]["bomba-".$i."-imagen"][0] . '" alt="">
											<h4 class="service-title" style="margin-bottom: 2vh;"><a href="#">' . $SECCIONES["Bombeo_de_agua"]["bomba-".$i][0] . '</a></h4>
											<p class="mrb-0">' . str_replace("\n", "<br>", $SECCIONES["Bombeo_de_agua"]["bomba-".$i."-descripcion"][0]) . '</p>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>
		</div>
    </section>

    <section class="service-section pdt-110 pdt-lg-105 pdb-80 tabcontent" id="presurizadorb2b">
	<div class="section-content">
			<div class="container content-desktop" style="display: block;">
				<div class="row">
					<?php for ($i = 1; $i <= 5; $i++) {
						echo '
							<div class="col-md-6 col-lg-4 col-xl-4">
								<div class="features-item" style="height: 95vh">
									<img src="' . $global_public_repo . '/' . $SECCIONES["Bombeo_de_agua"]["presurizador-".$i."-imagen"][0] . '" alt="">
									<h4 class="service-title" style="margin-bottom: 2vh;"><a href="#">' . $SECCIONES["Bombeo_de_agua"]["presurizador-".$i][0] . '</a></h4>
									<p class="mrb-0">' . str_replace("\n", "<br>", $SECCIONES["Bombeo_de_agua"]["presurizador-".$i."-descripcion"][0]) . '</p>
								</div>
							</div>
						';
					} ?>
				</div>
			</div>
			<div class="container carousel-mobile" style="display: none;">
				<div class="row">
					<div class="col-lg-12">
						<div class="owl-carousel client-items">
							<?php for ($i = 1; $i <= 5; $i++) {
								echo '
									<div class="col-md-6 col-lg-4 col-xl-4">
										<div class="features-item" style="height: 95vh">
											<img src="' . $global_public_repo . '/' . $SECCIONES["Bombeo_de_agua"]["presurizador-".$i."-imagen"][0] . '" alt="">
											<h4 class="service-title" style="margin-bottom: 2vh;"><a href="#">' . $SECCIONES["Bombeo_de_agua"]["presurizador-".$i][0] . '</a></h4>
											<p class="mrb-0">' . str_replace("\n", "<br>", $SECCIONES["Bombeo_de_agua"]["presurizador-".$i."-descripcion"][0]) . '</p>
										</div>
									</div>
								';
							} ?>
						</div>
					</div>
				</div>
			</div>
		</div>
    </section>

    <script>
        function openTab(evt, sectionName) {
            var i, tabcontent, tablinks;

            // Ocultar todos los contenidos de las pestañas
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }

            // Quitar la clase "active" de todos los botones de las pestañas
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            // Mostrar la pestaña actual y añadir una clase "active" al botón que la abrió
            document.getElementById(sectionName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Mostrar la primera pestaña por defecto
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".tablinks").click();
        });
    </script>
