<?php
        // print_r($data->NOSOTROS);
        foreach($data->PRINCIPAL as $element) {
            if ("titulo-principal1" == $element->KEY) {
                $titulo1 = $element->VALOR;
            }
            else if ("titulo-principal2" == $element->KEY) {
                $titulo2 = $element->VALOR;
            }
            else if ("img-principal" == $element->KEY) {
                $img_principal = $element->VALOR;
            }
            else if ("subtitulo-principal" == $element->KEY) {
                $subtitulo = $element->VALOR;
            }
            else if ("resumen-servicios" == $element->KEY) {
                $resumen_servicios = $element->VALOR;
            }
               
        }
?>

<div ng-controller="controller_principal">
    <section class="slider-section">
        <h2 class="hidden">Titulo</h2>
        
        <div class="rev_slider_wrapper">
            <div id="rev_slider_4" class="rev_slider" style="display:none">
                <ul>
                    <li data-transition="random" data-title="Slide Title" data-param1="Additional Text">
                        <!-- SLIDE'S MAIN BACKGROUND IMAGE -->
                        <?php $src = $global_public_repo . "/" . $img_principal; ?>
                        <img src="<?php echo $src; ?>" alt="Sky" class="rev-slidebg">
                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption sfr font-extra-bold tp-resizeme letter-space-4" 
                            data-x="center" data-hoffset="0" 
                            data-y="top" data-voffset="180" 
                            data-frames='[{"delay":0,"speed":3000,"frame":"0","from":"x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:1;","mask":"x:[-100%];y:0;s:inherit;e:inherit;","to":"o:1;","ease":"Power3.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'>
                            <span>
                            <?php echo $titulo1; ?>
                            </span>
                        </div>
                        
                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption sfr font-extra-bold tp-resizeme letter-space-4" 
                            data-x="center" data-hoffset="0" 
                            data-y="top" data-voffset="240" 
                            data-frames='[{"delay":1000,"speed":3000,"frame":"0","from":"x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:1;","mask":"x:[-100%];y:0;s:inherit;e:inherit;","to":"o:1;","ease":"Power3.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'>
                            <span>
                                <?php echo $titulo2; ?>
                            </span>
                        </div>
                        
                        <!-- LAYER NR. 3 -->
                        <div class="tp-caption font-medium text-center sfb tp-resizeme letter-space-5" 
                            data-x="center" data-hoffset="0" 
                            data-y="center" data-voffset="100" 
                            data-frames='[{"delay":1000,"speed":1500,"frame":"0","from":"y:bottom;","to":"o:1;","ease":"Power3.easeInOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'>
                            <span>
                                <?php echo $subtitulo; ?>
                            </span>
                        </div>
                        
                        <!-- LAYER NR. 4 -->
                        <div class="tp-caption sfr tp-resizeme letter-space-4" 
                            data-x="center" data-hoffset="0" 
                            data-y="center" data-voffset="190" 
                            data-frames='[{"delay":2200,"speed":2000,"frame":"0","from":"x:[175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:1;","mask":"x:[-100%];y:0;s:inherit;e:inherit;","to":"o:1;","ease":"Power3.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'><a href="./nosotros" class="el-btn-regular slider-btn-left btn btn-primary">Nosotros</a> <a href="./servicios" class="el-btn-regular btn btn-primary color-bg">Servicios</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="finance-section section-padding">
        <div class="container text-center">
            <div class="section-title">
                <h2>Servicios</h2>
                <div class="border"></div>
                <div style="margin-left: 15%;margin-right: 15%;">
                    <span>
                        <?php echo $resumen_servicios   ; ?>
                    </span>
                </div>
            </div> <!-- section-title -->

            <div class="row">
                <div class="col-md-4">
                    <div class="finance-wrapper wrapper-one">
                        <div class="caption">
                            <img src="assets/images/icon/f4.png" alt="image">
                            <span class="hover-icon"><img src="assets/images/icon/f1.png" alt="image"></span>
                        </div>

                        <h3 style="margin-bottom: 50px;">Modelos Estadísticos de Pronósticos</h3>
                        <a href="servicios&s=2" class="link">Saber más</a>
                    </div> <!-- finance-wrapper -->
                </div>

                <div class="col-md-4">
                    <div class="finance-wrapper wrapper-two">
                        <div class="caption">
                            <img src="assets/images/icon/f5.png" alt="image">
                            <span class="hover-icon"><img src="assets/images/icon/f2.png" alt="image"></span>
                        </div>

                        <h3 style="margin-bottom: 50px;">Procesamiento de Decisiones basadas en Riesgo.</h3>
                        <a href="servicios&s=1" class="link">Saber más</a>
                    </div> <!-- finance-wrapper -->
                </div>

                <div class="col-md-4">
                    <div class="finance-wrapper wrapper-three">
                        <div class="caption">
                            <img src="assets/images/icon/f6.png" alt="image">
                            <span class="hover-icon"><img src="assets/images/icon/f3.png" alt="image"></span>
                        </div>

                        <h3 style="margin-bottom: 50px;">Mercado de Financiamiento a Personas en México.</h3>
                        <a href="servicios&s=3" class="link">Saber más</a>
                    </div> <!-- finance-wrapper -->
                </div>
            </div>
        </div>
    </section>

    <section class="counting-section section-padding">
        <div class="container">
            <h2 class="hidden">counting-title</h2>

            <div class="counting-pusher">
                <div class="counting-wrapper" style="padding: 20px;">
                    <span class="icon pull-left"><img src="assets/images/counter/1.png" alt=""></span>

                    <div class="content">
                        <div class="count-description">
                            <span class="timer">2001</span>
                        </div>
                        <p>Año de Fundación</p>
                    </div>
                </div>  

                <div class="counting-wrapper" style="padding: 20px;">
                    <span class="icon pull-left"><img src="assets/images/counter/2.png" alt=""></span>

                    <div class="content">
                        <div class="count-description">
                            <span class="timer">35</span>
                        </div>
                        <p>Clientes satisfechos y más</p>
                    </div>
                </div>  

                <div class="counting-wrapper" style="padding: 20px;">
                    <span class="icon pull-left"><img src="assets/images/counter/3.png" alt=""></span>

                    <div class="content">
                        <div class="count-description">
                            <span class="timer">2006</span>
                        </div>
                        <p>Inicio Servicio MFPM®</p>
                    </div>
                </div> 

                <div class="counting-wrapper" style="padding: 20px;">
                    <span class="icon pull-left"><img src="assets/images/counter/4.png" alt=""></span>

                    <div class="content">
                        <div class="count-description">
                            <span class="timer">2011</span>
                        </div>
                        <p>Inicio Servicio Procesamiento de Datos</p>
                    </div>
                </div>  
            </div> 
        </div>
    </section> <!-- counting-section -->

    <div class="homePageTwo">
        <section class="finance-service-section section-padding">
            <div class="container text-center">
                <div class="section-title">
                    <h2>Optimización del  Proceso de Crédito en todas sus etapas</h2>
                    <div class="border-3"></div>
                    <div style="margin-left: 15%;margin-right: 15%;">
                        <p>Analyse® atiende y provee los elementos para disminuir las pérdidas de crédito que impactan la rentabilidad en los portafolios de crédito de las instituciones financieras en cada una de las fases del proceso de crédito</p>
                    </div>
                </div> <!-- section-title -->

                <div class="finance-carousel owl-carousel owl-theme">
                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/box.png" alt="">
                            <span class="hover-icon">
                                <img src="assets/images/icon/box-1.png">
                            </span>
                        </div>

                        <div class="wrapper-content">
                            <h4><a href="#">1) Diseño y Comercialización</a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px;"></h4>
                            <p></p>
                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>

                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/exam.png" alt="">
                             <span class="hover-icon">
                                <img src="assets/images/icon/exam-1.png">
                            </span>
                        </div>

                        <div class="wrapper-content">
                            <h4><a href="#">2) Evaluación y Otorgamiento</a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px;"></h4>
                            <p></p>

                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>

                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/money.png" alt="">
                             <span class="hover-icon">
                                <img src="assets/images/icon/money-1.png">
                            </span>
                    </div>

                        <div class="wrapper-content">
                            <h4><a href="#">3) Administración <span style="visibility: hidden;">Empresarial</span> </a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px;"></h4>
                            <p></p>
                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>

                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/coins.png" alt="">
                             <span class="hover-icon">
                                <img src="assets/images/icon/coins-1.png">
                            </span>
                    </div>

                        <div class="wrapper-content">
                            <h4><a href="#">4) Cobranza Administrativa</a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px;"></h4>
                            <p></p>
                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>

                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/stats.png" alt="">
                             <span class="hover-icon">
                                <img src="assets/images/icon/stats-1.png">
                            </span>
                    </div>

                        <div class="wrapper-content">
                            <h4><a href="#">5) Recuperación Administrativa</a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px; visibility: hidden;"></h4>
                            <p></p>
                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>

                    <div class="finance-wrapper item">
                        <div class="icon">
                            <img src="assets/images/icon/exam.png" alt="">
                             <span class="hover-icon">
                                <img src="assets/images/icon/exam-1.png">
                            </span>
                    </div>

                        <div class="wrapper-content">
                            <h4><a href="#">6) Recuperación Judicial</a> <img src="assets/images/right-arrow.png" style="width: 30px; position: relative; left: 260px; top: -55px; visibility: hidden;"></h4>
                            <p></p>
                        </div>

                        <div class="hover">
                            <span class="hover-one"></span>
                            <span class="hover-two"></span>
                            <span class="hover-three"></span>
                            <span class="hover-four"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section> <!-- finance-service-section -->
    </div>

    <section class="secure-section">
        <div class="container">
            <h2>Nuestro compromiso siempre es contigo</h2>
            <a href="./contacto" class="btn btn-contact pull-right">Contáctanos</a>
        </div>
    </section> <!-- secure-section -->

    <div>
        <section class="right-choice-section section-padding">
            <div class="container text-center">
                <div class="section-title">
                    <h2>Analyse® tu proveedor de inteligencia</h2>
                    <div class="border-3"></div>
                    <div style="margin-left: 10%;margin-right: 10%;">
                        <p>Analyse® actúa como un proveedor de inteligencia de negocio proporcionando lineamientos y diseñando políticas, procesos y prácticas para el logro de los siguientes objetivos de la entidad financiera</p>
                    </div>
                </div> <!-- section-title -->

                <div class="row">
                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/1.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/base.png" alt="">
                                <h4>Establecimiento</h4>
                                <p>Diseño de estrategia de establecimiento y entrada en el mercado de crédito en México a través del conocimiento de la competencia, productos y prácticas prevalecientes. </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/2.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/growth.png" alt="">
                                <h4>Crecimiento</h4>
                                <p>Incrementar ingresos  a través del diseño de estrategias de marketing diferenciadas con base en rentabilidad, nuevos productos, venta cruzada y buenas alianzas.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/3.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/gdpr.png" alt="">
                                <h4>Control</h4>
                                <p>Nos dedicamos a reducir los costos en varios ambitos como son marketing, venta y operación, a través de segmentación basada en rentabilidad y/o Valor Económico Añadido. </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/1.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/arrows.png" alt="">
                                <h4>Riesgo</h4>
                                <p>Optimizar pérdidas de crédito y reservas a través de la correcta estimación de las mismas y la conexión con los procesos de operación que inciden en ellas.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/2.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/ruler.png" alt="">
                                <h4>Regulación</h4>
                                <p>Asegurar el cumplimiento de los requerimientos de autoridades y organismos. Generación de informe a la Comisión Nacional Bancaria y de Valores.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="section-wrapper">
                            <div class="caption">
                                <!-- <img src="assets/images/choice/3.jpg" alt=""> -->

                                <div class="hover">
                                    <span class="hover-one"></span>
                                    <span class="hover-two"></span>
                                    <span class="hover-three"></span>
                                    <span class="hover-four"></span>
                                </div>
                            </div>

                            <div class="content">
                                <img class="func-analyse" src="assets/images/icon/flex.png" alt="">
                                <h4>Flexibilidad</h4>
                                <p>Proveer niveles y estándares de medición de clase mundial para acceso a los mercados de deuda y capitales internacionales.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> <!-- right-choice-section -->

    </div>

<!--     <section class="homePageTwo" style="position: relative; top: -25px;">
        <div class="multi-section ">
        <div class="container text-center">
            <div class="client-section">
                <ul class="logo client-carousel owl-carousel owl-theme">
                    <li class="wow fadeIn item"><img src="assets/images/client/1.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.2s"><img src="assets/images/client/2.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.3s"><img src="assets/images/client/3.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.4s"><img src="assets/images/client/4.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.5s"><img src="assets/images/client/5.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.6s"><img src="assets/images/client/6.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.7s"><img src="assets/images/client/7.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.8s"><img src="assets/images/client/8.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="0.9s"><img src="assets/images/client/9.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.0s"><img src="assets/images/client/10.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.1s"><img src="assets/images/client/11.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.2s"><img src="assets/images/client/12.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.3s"><img src="assets/images/client/13.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.4s"><img src="assets/images/client/14.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.5s"><img src="assets/images/client/15.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.6s"><img src="assets/images/client/16.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.7s"><img src="assets/images/client/17.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.8s"><img src="assets/images/client/18.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="1.9s"><img src="assets/images/client/19.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="2.0s"><img src="assets/images/client/20.png" alt=""></li>

                    <li class="wow fadeIn item" data-wow-delay="2.1s"><img src="assets/images/client/21.png" alt=""></li>
                </ul>
            </div>
        </div>
        </div>
    </section> -->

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