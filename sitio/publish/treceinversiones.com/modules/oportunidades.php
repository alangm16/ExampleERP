<?php
$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/crowfounding/proyectos/', false, $context);
$PROYECTOS = json_decode($response, true)["data"];

$PROYEC_1 = $SECCIONES['OPORTUNIDADES']['proyecto'];
$PROYEC_2 = $SECCIONES['OPORTUNIDADES']['portafolio'];

$PROYECTOS_2 = [];
$PROYECTOS_3 = [];

foreach ($PROYEC_1 as $key => $proyec) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $proyec, false, $context);
    array_push($PROYECTOS_2, json_decode($response, true)["data"][0]);
}

foreach ($PROYEC_2 as $key => $proyec) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $proyec, false, $context);
    array_push($PROYECTOS_3, json_decode($response, true)["data"][0]);
}
echo "<script> var view = 'oportunidades'; </script>";
?>
    <style type="text/css">
        .fun-facts-area{
            padding-top: 120px;
            padding-left: 100px;
        }
        .fun-facts-area .fun-facts-item::before{
            bottom: 25%;
            height: 85%;
        }
        .together-area .together-content span{
            color: #B79F5B;
        }
        .page-title-area .page-title-content::before{
            display: none;
        }
        .page-title-area{
        max-height: 93vh !important;
    }

    .slick-slide {
        margin: 1px;
    }

    .slick-slide .item-content-carousel {
        width: 222.4px;
        background-color: #ffffff;
    }

    .item-content-carousel i {
        font-size: 60px !important;
        color: #B1964D;
        ;
    }

    .item-content-carousel h3 {
        color: #1b1f2e;
        font-size: 18px;
        font-weight: 500;
        line-height: 1.4;
    }

    .item-content-carousel {
        padding: 40px 25px;
        text-align: center;
    }

    .carousel {
        width: 95%;
    }

    .wrapper button {
        display: none !important;
    }

    .wrapper {
        padding-bottom: 120px;
    }

    .explore-projects-item .explore-projects-content .projects-range .projects-range-content .range::before {
        position: absolute;
        content: '';
        left: 0;
        top: 0;
        height: 100%;
        width: 0%;
        background: #343433;
    }

    .explore-projects-item .explore-projects-content {
        padding: 35px;
    }

    .zoom {
        transition: transform .3s;
    }

    .zoom:hover {
        transform: scale(1.1);
    }

    #slide-text {
        font-family: Poppins Regular;
    }
    .capital-title{
     font-size: 50px;            
    }

    .together-content .explore-tittle{
        font-size: 45px !important;
    }    
   
    #slide-text{
        display: inline-block;
    }

    @media (max-width: 980px ){
        .main-header{
            padding: 0;
        }
    }    
    .banner-area #slide-text{
        display: none;
    }
    .slick-dots-pos ul{
        bottom: 10px !important;
    }
    .poppins-regular {
    font-family: Poppins Regular;
    }
       
    

</style>

<!--====== PAGE TITLE PART START ======-->
<section class="slick-dots-pos">
    <div class="banner-slider" style='background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["encabezado-imagen"][0]; ?>);'>
        <div class="banner-area bg_cover d-flex align-items-end">
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="banner-content text-center">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-1"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold text-center"><label class="gold-title"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo"][0]; ?></label> <br> <?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo2"][0]; ?></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn fw-bold text-decoration-none mb-4 mt-2"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-1-carrusel-1"][0], true)["texto"]; ?></a>
                            <div data-animation="fadeInRightBig" data-delay="0.9s" class="text-if-mobile"> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-area bg_cover d-flex align-items-end" >
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="banner-content text-center">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-1"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold text-center"><label class="gold-title"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo"][0]; ?></label> <br> <?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo2"][0]; ?></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn fw-bold text-decoration-none mb-4"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-1-carrusel-1"][0], true)["texto"]; ?></a>
                            <div data-animation="fadeInRightBig" data-delay="0.9s" class="text-if-mobile"> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-area bg_cover d-flex align-items-end" >
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="banner-content text-center">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-1"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold text-center"><label class="gold-title"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo"][0]; ?></label> <br> <?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo2"][0]; ?></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn fw-bold text-decoration-none mb-4"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-1-carrusel-1"][0], true)["texto"]; ?></a>
                            <div data-animation="fadeInRightBig" data-delay="0.9s" class="text-if-mobile"> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-area bg_cover d-flex align-items-end" >
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="banner-content text-center">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-1"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold text-center"><label class="gold-title"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo"][0]; ?></label> <br> <?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo2"][0]; ?></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn fw-bold text-decoration-none mb-4"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-1-carrusel-1"][0], true)["texto"]; ?></a>
                            <div data-animation="fadeInRightBig" data-delay="0.9s" class="text-if-mobile"> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</section>

<!--section class="page-title-area bg_cover " style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["encabezado-imagen"][0]; ?>); margin-top: 17vh !important;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content d-flex align-items-end justify-content-center" style="height:43vh">
                    <div class="col-lg-9">
                        <div class="section-title text-center ">
                            <span class="poppins-light" style="color: black; background-color: #b1964d;"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-titulo"][0]; ?></span>
                            <h3 class="title poppins-semi-bold"><b><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-subtitulo"][0]; ?></b></h3>
                            <p class="poppins-light" style="color: white;"><?php echo $SECCIONES["OPORTUNIDADES"]["encabezado-texto"][0]; ?></p>
                        </div>
                    </div>
                </div>
                <div class="wrapper d-flex justify-content-center">
                      <div class="carousel">
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][0]; ?> " alt="img" class="mx-auto" >
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][0]; ?>
                                </h3>
                            </div>
                        </div>
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][1]; ?>" alt="img" class="mx-auto">
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][1]; ?>
                                </h3>
                            </div>
                        </div>
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][2]; ?>" alt="img" class="mx-auto">
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][2]; ?>
                                </h3>
                            </div>
                        </div>
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][3]; ?>" alt="img" class="mx-auto">
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][3]; ?>
                                </h3>
                            </div>
                        </div>
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][4]; ?>" alt="img" class="mx-auto">
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][4]; ?>
                                </h3>
                            </div>
                        </div>
                        <div>
                            <div class="item-content-carousel" style="height: 193px;">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["carrusel-img"][5]; ?>" alt="img" class="mx-auto">
                                <h3 class="poppins-regular">
                                <?php echo $SECCIONES["OPORTUNIDADES"]["carrusel-texto"][5]; ?>
                                </h3>
                            </div>
                        </div>
                      </div>
                </div>
            </div>
        </div>
    </div>
</section-->
<!--====== PAGE TITLE PART ENDS ======-->
<!--====== EXPLORE PROJECTS PART START ======-->

<!-- <section class="explore-projects-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-title text-center">
                    <span><?php echo $SECCIONES["OPORTUNIDADES"]["oportunidades-titulo"][0]; ?></span>
                    <h3 class="title"><b><?php echo $SECCIONES["OPORTUNIDADES"]["oportunidades-subtitulo"][0]; ?></b></h3>
                </div>
            </div>
        </div>
        <div class="row explore-project-active">
            
            <?php foreach ($PROYECTOS_2 as $key => $proyecto) : ?>
            <div class="col-lg-4">
                <div class="explore-projects-item mt-30">
                    <div class="explore-projects-thumb">
                        <div class="zoom" style="width: 100%; height: 40vh; background-image: url(<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>); background-size: 120% 110%;">
                            
                        </div>
                        <a href="#"><i class="fa fa-heart"></i></a>
                    </div>
                    <div class="explore-projects-content">
                        <div class="item d-flex flex-column align-items-start">
                            <span>INVERSIÓN INMOBILIARIA</span> <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?> <span style="background-color: #8c3918;"><?= number_format($porcentaje_monto, 2) == 100 ? "PROYECTO FONDEADO" : "" ?></span>
                            <p>
                                <i class="fa fa-clock-o mt-3"></i> 
                                <?php
                                $d1 = new DateTime($proyecto['CAMPANIA_ESTIMADO_FIN']);
                                $d2 = new DateTime(date('Y-m-d'));
                                $interval = $d2->diff($d1);
                                if ($proyecto['CAMPANIA_ESTIMADO_FIN'] > date('Y-m-d')) {
                                ?>
                                El fondeo termina en <?= $interval->days; ?> días
                                <?php } else { ?>
                                    El plazo ha terminado
                                <?php } ?>
                            </p>
                        </div>
                        <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>">
                            <h3 class="title">
                            <?= $proyecto['NOMBRE'] ?></h3>
                        </a>
                        <div class="projects-range">
                            <div class="projects-range-content">
                                <ul>
                                    <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                    <?php $capita_rec = $proyecto['CAPITAL_RECAUDADO'] ?>
                                    <li>Monto conseguido:<span>$<?= number_format($capita_rec, 2) ?></span></li>
                                    <li>%<?= number_format($porcentaje_monto, 2) ?></li>
                                </ul>
                                <div class="progress my-2" style="height: 9px; border-radius: 0">
                                    <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433"  role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="projects-goal">
                            <span>Monto meta: <span>$<?= number_format($proyecto['INVERSION_TOTAL'], 2) ?></span></span>
                        </div>
                        <div class="item d-flex flex-column align-items-start mt-2" style="border-top: 1px dashed">
                            <p class="align-self-center pt-2">Tir anual estimado</p>
                            <div class="d-flex flex-row flex-wrap justify-content-between w-100">
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir"><?= $proyecto['PESIMISTA'] ?>%</p>
                                    <p class="text-tir">Pesimista</p>
                                </div>
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir"><?= $proyecto['BASE'] ?>%</p>
                                    <p class="text-tir">Base</p>
                                </div>
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir"><?= $proyecto['OPTIMISTA'] ?>%</p>
                                    <p class="text-tir">Optimista</p>
                                </div>
                            </div>
                            <div class="mt-1 w-100 pt-2" style="border-top: 1px dashed">
                                <p class=""><?= $proyecto['TICKETS_DEUDA'] ?><span>- Tickets Deuda</span></p>
                                <p class=""><?= $proyecto['TICKETS_CAPITAL'] ?> <span>- Tickets Capital</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section> -->
<section class="explore-projects-3-area explore-projects-3-area-ajuste">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-title text-center seccion-tittle-desarrollos">
                    <h2 class="title explore-tittle poppins-bold"><?php echo $SECCIONES["OPORTUNIDADES"]["oportunidades-titulo"][0]; ?></h2>
                    <span class="poppins-regular"><?php echo $SECCIONES["OPORTUNIDADES"]["oportunidades-subtitulo"][0]; ?></span>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center padding-custom-carrusel">
            <div class="row explore-project-2-active-alt">
                <?php foreach ($PROYECTOS_2 as $key => $proyecto) : ?>
                    <div class="col-lg-4">
                        <div class="explore-projects-item explore-projects-item-custom" style="margin-bottom: 0px;">
                            <div style="width: 100%; height: 48vh; background-image: url(<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>); background-size: 150% 100%;">

                            </div>
                            <!-- <div class="icon">
                                <a ><i class="fa fa-heart"></i></a>
                            </div> -->
                            <div class="explore-projects-content explore-projects-content-custom">
                                <div class="nombre-p">
                                    <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>" class="text-decoration-none">
                                        <h3 class="tittle-p poppins-medium"><?= $proyecto['NOMBRE'] ?></h3>
                                    </a>
                                </div>
                                <div class="fecha-p d-flex ">
                                    <!-- <span>INVERSIÓN INMOBILIARIA</span> <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?> <span style="background-color: #8c3918;"><?= number_format($porcentaje_monto, 2) == 100 ? "PROYECTO FONDEADO" : "" ?></span> -->
                                    <i class="icon-custom fa fa-clock-o"></i>
                                    <p class="poppins-light">
                                        <?php
                                        $d1 = new DateTime($proyecto['CAMPANIA_ESTIMADO_FIN']);
                                        $d2 = new DateTime(date('Y-m-d'));
                                        $interval = $d2->diff($d1);
                                        if ($proyecto['CAMPANIA_ESTIMADO_FIN'] > date('Y-m-d')) {
                                        ?>
                                            Fondeo termina en <a style="font-weight:bold"><?= $interval->days;?></a> días
                                        <?php } else { ?>
                                            El plazo estimado ha terminado
                                        <?php } ?>
                                    </p>
                                </div>
                                <div class="inv-total">
                                    <span class="span-regular-num">$<?= number_format($proyecto['INVERSION_TOTAL']) ?></span>
                                </div>
                                <div class="inv-total-t">
                                    <span class="poppins-light">Meta</span>
                                </div>
                                <div class="projects-range">
                                    <div class="projects-range-content projects-range-content-custom">
                                        <ul>
                                            <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                            <!-- <li>$<?= trim(trim($proyecto['CAPITAL_RECAUDADO'], 1), '.') ?></li> -->
                                            <li class="poppins-light">Monto conseguido</li>
                                            <li class="poppins-medium"><?= number_format($porcentaje_monto, 2) ?>%</li>
                                        </ul>
                                        <div class="progress my-2" style="background-color: #fff; height: 9px; border-radius: 0">
                                            <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <a class="btn-round-p poppins-btn-large text-decoration-none" href="#"><?php echo json_decode($SECCIONES["OPORTUNIDADES"]["oportunidades-boton"][0], true)["texto"]; ?></a>
        </div>
    </div>
</section>

<!--====== EXPLORE PROJECTS PART ENDS ======-->
<!--====== FUN FACTS PART START ======-->
<section class="fun-facts-area fun-facts-area-custom">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="fun-facts-item fun-custom">
                    <div class="d-flex img-custom">
                        <img height="auto" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fun-facts-1"][0]; ?>">
                    </div>
                    <div class="d-flex justify-content-end text-custom">
                        <span><?php echo $SECCIONES["PRINCIPAL"]["contenido-fun-facts-1"][0]; ?></span>
                    </div>
                    <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["PRINCIPAL"]["cantidad-fun-facts-1"][0]; ?>">00</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="fun-facts-item fun-custom">
                    <div class="d-flex img-custom">
                        <img height="auto" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fun-facts-2"][0]; ?>">
                    </div>
                    <div class="d-flex justify-content-end text-custom">
                        <span><?php echo $SECCIONES["PRINCIPAL"]["contenido-fun-facts-2"][0]; ?></span>
                    </div>
                    <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["PRINCIPAL"]["cantidad-fun-facts-2"][0]; ?>">00</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="fun-facts-item fun-custom">
                    <div class="d-flex img-custom">
                        <img height="auto" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fun-facts-3"][0]; ?>">
                    </div>
                    <div class="d-flex justify-content-end text-custom">
                        <span><?php echo $SECCIONES["PRINCIPAL"]["contenido-fun-facts-3"][0]; ?></span>
                    </div>
                    <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["PRINCIPAL"]["cantidad-fun-facts-3"][0]; ?>">00</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="fun-facts-item fun-custom">
                    <div class="d-flex img-custom">
                        <img height="auto" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fun-facts-4"][0]; ?>">
                    </div>
                    <div class="d-flex justify-content-end text-custom">
                        <span><?php echo $SECCIONES["PRINCIPAL"]["contenido-fun-facts-4"][0]; ?></span>
                    </div>
                    <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["PRINCIPAL"]["cantidad-fun-facts-4"][0]; ?>">00</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== FUN FACTS PART START ======-->
<!--section class="fun-facts-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="fun-facts-item text-center">
                        <div>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["desarrollo-img"][0]; ?>" alt="imagen" style="height: 100px;">
                        </div><br>
                        <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-contador"][0]; ?>">00</h4><br>
                        <span class="span-regular-num" style="color: #1b1f2e;"><?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-texto"][0]; ?></span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fun-facts-item text-center">
                        <div>
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["desarrollo-img"][1]; ?>" alt="imagen" style="height: 100px;">
                        </div><br>
                        <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-contador"][1]; ?>">00</h4><br>
                        <span class="span-regular-num" style="color: #1b1f2e;"><?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-texto"][1]; ?></span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fun-facts-item text-center">
                        <div >
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["desarrollo-img"][2]; ?>" alt="imagen" style="height: 100px;">
                        </div><br>
                        <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-contador"][2]; ?>">00</h4><br>
                        <span class="span-regular-num" style="color: #1b1f2e;"><?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-texto"][2]; ?></span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="fun-facts-item text-center last-item">
                        <div>
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["desarrollo-img"][3]; ?>" alt="imagen" style="height: 100px;">
                        </div><br>
                        <h4 class="title odometer tittle-4-custom poppins-extra-bold" data-count="<?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-contador"][3]; ?>">00</h4><br>
                        <span class="span-regular-num" style="color: #1b1f2e;"><?php echo $SECCIONES["OPORTUNIDADES"]["desarrollo-texto"][3]; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="fun-facts-shape-1">
            <img src="assets/images/fun-facts-shape-1.png" alt="">
        </div>
        <div class="fun-facts-shape-2">
            <img src="assets/images/fun-facts-shape-2.png" alt="">
        </div>
    </section-->

<!--====== FUN FACTS PART ENDS ======-->
<!--====== EXPLORE PROJECTS PART START ======-->
<!--
    <section class="explore-projects-area explore-projects-page-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center">
                        <span><?php echo $SECCIONES["OPORTUNIDADES"]["portafolio-subtitulo"][0]; ?></span>
                        <h3 class="title"><b><?php echo $SECCIONES["OPORTUNIDADES"]["portafolio-titulo"][0]; ?></b></h3>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($PROYECTOS_3 as $key => $proyecto) : ?>
                    <div class="col-lg-4">
                        <div class="explore-projects-item mt-30">
                            <div class="explore-projects-thumb">
                                <div class="zoom" style="width: 100%; height: 40vh; background-image: url(<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>); background-size: 120% 110%;">
                                </div>
                                <a href="#"><i class="fa fa-heart"></i></a>
                            </div>
                            <div class="explore-projects-content">
                                <div class="item d-flex flex-column align-items-start">
                                    <span>INVERSIÓN INMOBILIARIA</span>
                                    <p>
                                        <i class="fa fa-clock-o mt-3"></i> 
                                        <?php
                                        $d1 = new DateTime($proyecto['PLAZO_ESTIMADO_FIN']);
                                        $d2 = new DateTime(date('Y-m-d'));
                                        $interval = $d2->diff($d1);
                                        if ($proyecto['PLAZO_ESTIMADO_FIN'] > date('Y-m-d')) {
                                        ?>
                                        <?= $interval->days; ?> días
                                    <?php } else { ?>
                                    El plazo ha terminado
                                    <?php } ?>
                                    </p>
                                </div>
                                <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>">
                                    <h3 class="title">
                                    <?= $proyecto['NOMBRE'] ?></h3>
                                </a>
                                <div class="projects-range">
                                    <div class="projects-range-content">
                                        <ul>
                                            <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                            <li>Monto conseguido: $<?= number_format($proyecto['MONTO_CONSEGUIDO'], 2) ?></li>
                                            <li>%<?= number_format($porcentaje_monto, 2) ?></li>
                                        </ul>
                                        <div class="progress my-2" style="height: 9px; border-radius: 0">
                                            <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433"  role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="projects-goal">
                                    <span>Monto meta: <span>$<?= number_format($proyecto['INVERSION_TOTAL'], 2) ?></span></span>
                                </div>
                                <div class="item d-flex flex-column align-items-start mt-2" style="border-top: 1px dashed">
                                    <p class="align-self-center pt-2">Tir anual estimado</p>
                                    <div class="d-flex flex-row flex-wrap justify-content-between w-100">
                                        <div class="tir-anual-estimado mb-4 mb-lg-0">
                                            <p class="percentage-tir"><?= $proyecto['PESIMISTA'] ?>%</p>
                                            <p class="text-tir">Pesimista</p>
                                        </div>
                                        <div class="tir-anual-estimado mb-4 mb-lg-0">
                                            <p class="percentage-tir"><?= $proyecto['BASE'] ?>%</p>
                                            <p class="text-tir">Base</p>
                                        </div>
                                        <div class="tir-anual-estimado mb-4 mb-lg-0">
                                            <p class="percentage-tir"><?= $proyecto['OPTIMISTA'] ?>%</p>
                                            <p class="text-tir">Optimista</p>
                                        </div>
                                    </div>
                                    <div class="mt-1 w-100 pt-2" style="border-top: 1px dashed">
                                        <p class=""><?= $proyecto['TICKETS_DEUDA'] ?></p>
                                        <p class=""><?= $proyecto['TICKETS_CAPITAL'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if ($key == 2) break; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
                                    -->
<!--====== EXPLORE PROJECTS PART ENDS ======-->
<!--====== TOGETHER PART START ======-->

<section class="together-area together-2-area bg_cover pt-4 " style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["OPORTUNIDADES"]["capital-img"][0]; ?>);">
    <div class="container d-flex justify-content-center align-items-center pt-4">
        <div class="row justify-content-center w-100 pt-4">
            <div class="col-lg-8 ">
                <div class="together-content text-center">                                                         
                    <h3 class="title explore-tittle poppins-bold"><?php echo $SECCIONES["OPORTUNIDADES"]["capital-titulo"][0];?> <b class="gold-title"><?php echo $SECCIONES["OPORTUNIDADES"]["capital-titulo2"][0]; ?></b>
                    <?php echo $SECCIONES["OPORTUNIDADES"]["capital-titulo3"][0];?> <br><?php echo $SECCIONES["OPORTUNIDADES"]["capital-subtitulo"][0];?>                 
                    <br><a class="btn-round-p btn-round-p-alt poppins-btn mt-2" style="color:#ffffff"><?php echo json_decode($SECCIONES["OPORTUNIDADES"]["capital-btn-texto"][0], true)["texto"]; ?></a>
                    </h3>                    
                    
                </div>
            </div>
        </div>
    </div>
</section>


<!--====== TOGETHER PART ENDS ======-->