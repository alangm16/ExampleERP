<?php
        // print_r($data->NOSOTROS);
        foreach($data->NOSOTROS as $element) {
            if ("mision-nosotros" == $element->KEY) {
                $mision = $element->VALOR;
            }
            else if ("vision-nosotros" == $element->KEY) {
                $vision = $element->VALOR;
            }
            else if ("equipo-analyse" == $element->KEY) {
                $equipo_analyse = $element->VALOR;
            }
        }
?>

<div>
    <section class="header-title header-title-bg section-padding">
        <div class="container text-center">
            <h2 class="title">Nosotros</h2>
        </div>
    </section> <!-- header-title -->

    <section class="company-section section-padding" style="padding-top:50px;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="section-leftbar">
                        <h4>Misión</h4>

                        <p>
                            <?php echo $mision; ?>
                        </p>

                        <div class="progressContent">
                            <div class="progressSection">
                                <span class="title">Negocios</span>
                                <div class="progress progressOne">
                                    <div class="progress-bar progress-bar-dealy progress-bar-striped" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100" >
                                        <span class="progress-percent"> 90%</span>
                                    </div>
                                </div>

                                <span class="title">Finanzas</span>
                                <div class="progress progressTwo">
                                    
                                    <div class="progress-bar progress-bar-dealy progress-bar-striped" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" >
                                        <span class="progress-percent"> 85%</span>
                                    </div>
                                </div>

                                <span class="title">Consultoría</span>
                                <div class="progress progressThree">
                                    <div class="progress-bar progress-bar-dealy progress-bar-striped" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100" >
                                        <span class="progress-percent"> 95%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="section-rightbar wow fadeInRight">
                        <h4>Visión</h4>
                        <p><?php echo $vision; ?></p>
                        <img src="assets/images/chart.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- company-section -->


    <section class="testimonial-section section-padding">
        <div class="container-fluid text-center">
	        <div class="section-title text-center">
                <h2 style="color: #FFFFFF;">Nuestro Enfoque</h2>
                <div class="border-2"></div>
            </div> <!-- section-title -->

            <div id="testimonial-carousel" class="carousel slide" data-ride="carousel" data-interval="10000">
                <div class="carousel-inner" role="listbox">
                    <div class="item active">
                        <div class="carousel-wrapper">
                            <p>La mejora de indicadores financieros o conceptos del estado de resultados de la entidad<br>para derivar de allí las estrategias en cada uno de los aspectos del<br> negocio que los impacten.</p>
		                    <div>
			                    <h5 style="color:#FFFFFF">1</h5>
		                    </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="carousel-wrapper">
                            <p>El análisis de la información que permita detectar oportunidades y problemas<br> identificando las variables generadoras (“drivers”) de la rentabilidad,<br> costos o pérdidas de crédito.</p>
            			    <div>
            				    <h5 style="color:#FFFFFF">2</h5>
            			    </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="carousel-wrapper">
                            <p>La construcción o mejora de las herramientas de<br> decisión cuantitativas o expertas.</p>
            			    <div>
            				    <h5 style="color:#FFFFFF">3</h5>
            			    </div>
                        </div>
                    </div>

	                <div class="item">
                        <div class="carousel-wrapper">
                            <p>El diseño e implantación o mejora en los procesos operativos <br>(otorgamiento, autorizaciones, cobranza, recuperación).</p>
            			    <div>
            				    <h5 style="color:#FFFFFF">4</h5>
            			    </div>
                        </div>
                    </div>

	                <div class="item">
                        <div class="carousel-wrapper">
                            <p>El diseño o mejora en los procesos de Venta y Promoción.</p>
            			    <div>
            				    <h5 style="color:#FFFFFF">5</h5>
            			    </div>
                        </div>
                    </div>

	                <div class="item">
                        <div class="carousel-wrapper">
                            <p>Los servicios se realizan haciendo uso u optimizando los recursos propios de la entidad:<br> información, metodologías, procesos, recursos humanos especializados, etc.</p>
            			    <div>
            				    <h5 style="color:#FFFFFF">6</h5>
            			    </div>
                        </div>
                    </div>
                </div>
                
                <a class="left carousel-control" href="#testimonial-carousel" role="button" data-slide="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>

                <a class="right carousel-control" href="#testimonial-carousel" role="button" data-slide="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section> <!-- testimonial-section -->

    <section class="header-title section-padding"  style="padding: 75px 0 0px 0;">
        <div class="container text-center">
            <h2 class="title">Nuestro equipo</h2>
            <!-- <span class="sub-title">Inicio > Nosotros</span> -->
        </div>
    </section> <!-- header-title -->

    <section class="multi-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="faq-content">
                        <!-- <h2>Nuestro equipo</h2> -->
                        <h3>Ing. Alejandra Martínez</h3>
                        <h4>Socio Fundador</h4>
                        <div id="accordion" class="accordion-content">
                            <h3>Empresaria</h3>
                            <div>
                                <p>Fundó Analyse® en el año 2001 como consultora especializada en estrategia para portafolios de crédito masivo del sector financiero en México, asesorando a los tomadores de decisiones y equipos especializados dentro de las organizaciones para la adopción de prácticas orientadas a optimizar la rentabilidad ajustada por riesgo.
                                Ella desarrolló e implantó una ventaja competitiva para Bancomer (ahora BBVA) en las áreas de Riesgo de Crédito y Decisión Management para trato diferenciado a nivel cuenta alcanzando estándares norteamericanos para pérdidas de crédito y fraude en el período 1993-2000. Trabajó ampliamente en las Bancas Corporativas de Bancomer (ahora BBVA) y Banamex (ahora Citibank), la Banca Comercial de Bancomer y la Agencia de Banamex en Nueva York de 1982-1992.</p>
                            </div>

                            <h3>Logros</h3>
                            <div>
                                <p>Alejandra ha sido a la fecha Consejero Independiente en BanCoppel, E-Global, Transunion de México, S.A. S.I.C., y Dun & Bradstreet de México, S.A. S.I.C., y fue Presidente del Consejo de estos últimos en 1998 -1999. Es Presidente del Comité de Riesgos y miembro de los Comités de Auditoría y Prácticas Societarias de dichas entidades. También ha sido miembro del Consejo Consultivo de Nacional Financiera para la Ciudad de México y de la Región de Norteamérica de Fair Isaac & Co. (FICO)</p>
                            </div>

                            <h3>Estudios</h3>
                            <div>
                                <p>Alejandra tiene una Maestría en Administración (MBA) por parte de la Universidad de Stanford en Palo Alto, California y una Licenciatura en Ingeniería Industrial de la Universidad Iberoamericana en México.</p>
                            </div>
                        </div>
                    </div> <!-- research-content -->
                </div>

                <div class="col-md-6">
                    <div class="faq-content">
                        <h3>Act. Raquel Voorduin</h3>
                        <h4>PhD</h4>

                        <div id="accordion1" class="accordion-content">
                            <h3>Expertise</h3>
                            <div>
                                <p>Raquel Voorduin se unió a Analyse® en el 2001 como Experto en Modelos Estadísticos en el desarrollo de los proyectos cuantitativos de la compañía. Posee conocimientos avanzados en estadística y matemáticas aplicadas y ha participado en el desarrollo, implantación y calibración de modelos y metodologías para portafolios de consumo en México así como  segmentación. Ha impartido cursos de formación para supervisores de la CNBV y ejecutivos en el sector financiero.</p>
                            </div>

                            <h3>Carrera Laboral</h3>
                            <div>
                                <p>Antes de que se uniera a Analyse®, fue Subdirector del Área de Modelos Estadísticos de la Banca de Consumo en Bancomer. Raquel es miembro de la Asociación Nacional de Actuarios, Asociación Mexicana de Estadística (AME) y de la American Statistical  Society (ASA).</p>
                            </div>

                            <h3>Estudios</h3>
                            <div>
                                <p>Ha sido catedrático en el Instituto Tecnológico Autónomo de México (ITAM) y Profesor Asistente de la Universidad de Warwick en el Reino Unido.<br>
                                Tiene una Licenciatura en Actuaría por parte del ITAM. Cuenta con una Maestría y un Doctorado en Estadística, por parte de la Universidad de Warwick en el Reino Unido. Reside en la ciudad de Chicago, USA.</p>
                            </div>
                        </div>
                    </div> <!-- research-content -->
                </div>

            </div>
        </div>
    </section> <!-- multi-section -->

    <section class="multi-section section-padding" style="margin-top: -115px;">
        <div class="container text-center">
                <div class="section-title">
                <h2>Equipo Analyse®</h2>
                <div class="border"></div>
                <div style="margin-left: 15%;margin-right: 15%;">
                    <span style="font-size: 20px">
                        
                        <?php echo $equipo_analyse   ; ?>
                    </span>
                </div>
            </div> <!-- section-title -->
        </div>
    </section>

    <section class="signup-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-7">
                    <div class="contact-wrapper">
                        <h3>Suscribete a nuestro <span>newsletter</span> y <span>consejos de negocios</span></h3>

                        <form class="signupForm">
                            <div class="form-wrapper">
                                <input class="searchBar" required="" placeholder="email...">

                                <button type="submit" class="subscribeBtn btn-primary">Suscribir</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-6 col-sm-5 hidden-xs">
                    <div class="caption text-right wow slideInRight">
                        <img src="assets/images/office-man.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>