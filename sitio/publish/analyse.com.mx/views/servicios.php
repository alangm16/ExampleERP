<?php
    
    $servicio = $_REQUEST["s"];

    if (!isset($_REQUEST["s"])) {
        $servicio = "2";
    }

    print_r($servicio);
    foreach($data->SERVICIOS as $element) {
        if ("servicio".$servicio == $element->KEY) {
            $txt_servicio = $element->VALOR;
        }
        if ("imgservicio".$servicio == $element->KEY) {
            $img_servicio = $element->VALOR;
        }
           
    }
?>


<div>    
    <section class="header-title header-title-bg section-padding">
        <div class="container text-center">
            <h2 class="title">Servicios</h2>
        </div>
    </section> <!-- header-title -->



    <section class="service-page-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="side-bar">
                        <ul class="page-list text-left">
                            <li class="<?php if ($servicio === "2"){echo 'active';}?>">
                                <a href="./servicios&s=2">Modelos Estad&iacute;sticos de Pron&oacute;sticos<i class="fa fa-angle-right" aria-hidden="true"></i></a>
                            </li>
                            <li class="<?php if ($servicio === "1"){echo 'active';}?>">
                                <a href="./servicios&s=1">Procesamiento de Decisiones basadas en Riesgo <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                            </li>
                            <li class="<?php if ($servicio === "3"){echo 'active';}?>">
                                <a href="./servicios&s=3">Servicio de an&aacute;lisis de Informaci&oacute;n del Mercado de Financiamiento <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                            </li>
                        </ul>

                        <ul class="location">
                            <li class="heading">Contacto</li>

                            <li>
                                <i class="fa fa-road" aria-hidden="true"></i>

                                <div class="text">
                                Real de Mayorazgo #130 piso 12 oficina 139 <br>
                                WeWork Mítikah Torre M <br>
                                Col. Xoco, CDMX, Alcaldía Benito Juárez C.P. 03330 <br>
                                (Entrada por Av. Río Churubusco #601) <br>
                                </div>
                            </li>

                            <li>
                                <i class="fa fa-volume-control-phone" aria-hidden="true"></i>

                                <div class="text">55 39 39 34 79</div>
                            </li>

                            <li>
                                <i class="fa fa-envelope-o" aria-hidden="true"></i>

                                <div class="text">contacto@analyse.com.mx</div>
                            </li>
                        </ul>

                        <div class="brochure text-left">
                            <h4>Demo</h4>
                            <p>Revisa un adelanto</p>

                            <span><a href="#"><i class="fa fa-download" aria-hidden="true"></i> Descargar demo </a></span>

                            <span><a href="#"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Servicios </a></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="single-service-wrapper">
                        <?php
                            echo $txt_servicio;
                        ?>

                        <br>
                        <br>

                        <div id="service-carousel" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                <li data-target="#service-carousel" data-slide-to="0" class="active"></li>
<!--                                 <li data-target="#service-carousel" data-slide-to="1"></li>
                                <li data-target="#service-carousel" data-slide-to="2"></li> -->
                            </ol>

                            <div class="carousel-inner" role="listbox">
                                <div class="item active">
                                    <?php $src = $global_public_repo . "/" . $img_servicio; ?>
                                    <img src="<?php echo $src; ?>" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- service-page-section -->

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