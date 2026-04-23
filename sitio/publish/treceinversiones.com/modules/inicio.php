<?php
$opts = [
      "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
      ]
    ];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/crowfounding/proyectos/', false, $context);
$PROYECTOS = json_decode($response, true)["data"];

$response2 = file_get_contents($global_apiserver.'/public/crowfounding/proyectos/terminados/plazo_fin/', false, $context);
$PROYECTOS_TERMINADOS = json_decode($response2, true)["data"];

$PROYECTOS_desarrollos = $SECCIONES["PRINCIPAL"]["desarrollos-proyectados"];

$PROYECTOS_content = [];
foreach($PROYECTOS_desarrollos as $key => $proyec){
    $response = file_get_contents($global_apiserver.'/public/crowfounding/proyecto/?permalink='.$proyec, false, $context);
    array_push($PROYECTOS_content, json_decode($response, true)["data"][0]);
}
?>
<style>
    .explore-projects-3-area::before {
        background: white;
    }
    .explore-projects-3-area .explore-projects-item img {
        min-height: 350px;
        object-fit: fill;
    }
</style>
<!--====== BANNER PART START ======-->
    <?php 
        if($logged_inversionista){
            $link_boton = $ref_rel . "proyectos-user&email=" . $logged_inversionista["NOMBRE"];
        }else{
            $link_boton = $ref_rel . "formulario";
        }
    ?>
    <section class="banner-slider">
        <div class="banner-area bg_cover d-flex align-items-end" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["carrusel-imagenes"][0]; ?>);">
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-end">
                    <div class="col-lg-8">
                        <div class="banner-content text-right">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-1"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold"><a><?php echo $SECCIONES["PRINCIPAL"]["titulo-carrusel-1"][0]; ?></a><br>
                            <a style="color:#B79F5B!important"><?php echo $SECCIONES["PRINCIPAL"]["titulo-carrusel-1-p-2"][0]; ?></a></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn" ><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-1-carrusel-1"][0], true)["texto"]; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner-area bg_cover d-flex align-items-end" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["carrusel-imagenes-2"][0]; ?>);">
            <div class="container" style="padding-bottom: 120px;">
                <div class="row justify-content-end">
                    <div class="col-lg-8">
                        <div class="banner-content text-right">
                            <!-- <div class="box" data-animation="fadeInDown" data-delay="0.5s" ></div><br>
                            <span data-animation="fadeInLeft" data-delay="0.6s"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-carrusel-2"][0]; ?></span> -->
                            <h3 data-animation="fadeInRightBig" data-delay="0.7s" class="title tittle-alt poppins-bold"><a><?php echo $SECCIONES["PRINCIPAL"]["titulo-carrusel-2"][0]; ?></a><br>
                            <a style="color:#B79F5B!important;"><?php echo $SECCIONES["PRINCIPAL"]["titulo-carrusel-2-p-2"][0]; ?></a></h3>
                            <a data-animation="zoomIn" data-delay="0.8s" href="./formulario" class="btn-round-p poppins-btn" ><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-2-carrusel-2"][0], true)["texto"]; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== BANNER PART ENDS ======-->

    <!--====== NEXT BIG THING PART START ======-->
    <section class="next-big-thing-area" style="padding-top: 40px; padding-bottom: 85px;">
        <div class="container">
            <div class="section-title-box text-center">
                <span class="span-semi-bold">Crecer tu dinero nunca ha sido tan sencillo</span>
            </div>
            <div class="row align-items-start justify-content-center padding-left-add-80px">
                <div class="col-lg-12">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="next-big-thing-content-2 next-big-thing-content-2-style mt-4">
                                <span class="span-custom span-semi-bold margin-left-12">
                                    <?php echo $SECCIONES["PRINCIPAL"]["encabezado-financia"][0]; ?>
                                    <b class="gold-title"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-financia-2"][0]; ?></b>
                                    <?php echo $SECCIONES["PRINCIPAL"]["encabezado-financia-3"][0]; ?>
                                </span>
                                <h3 class="title tittle-style poppins-light title-movil margin-left-12"><?php echo $SECCIONES["PRINCIPAL"]["titulo-financia"][0];?></h3>
                                <h3 class="title poppins-bold title-movil margin-left-12" style="color:#B79F5B!important; margin-top:-5%;"><?php echo $SECCIONES["PRINCIPAL"]["titulo-financia-2"][0];?></h3>
                                <p class="center-div-inpage poppins-light" style="font-weight: bold;">
                                    <?php echo $SECCIONES["PRINCIPAL"]["contenido-financia"][0]; ?>
                                </p>
                                <div class="projects-range projects-range-custom center-div-inpage padding-left-add-40px">
                                    <div class="projects-range-content projects-range-content-style">
                                        <ul>
                                            <li class="poppins-light"><?php echo $SECCIONES["PRINCIPAL"]["titulo-barra-1"][0]; ?>:</li>
                                            <li class="poppins-medium"><?php echo $SECCIONES["PRINCIPAL"]["Porcentaje-barra-1"][0]; ?>%</li>
                                        </ul>
                                        <div class="progress">
                                            <div class="progress-bar bg-orange" style="width: <?php echo $SECCIONES["PRINCIPAL"]["Porcentaje-barra-1"][0]; ?>%" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            <div class="progress-bar" style="width: 1px; background-color: #F7F7F9;" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="projects-range-content projects-range-content-style" style="margin-top: 30px;">
                                        <ul>
                                            <li class="poppins-light"><?php echo $SECCIONES["PRINCIPAL"]["titulo-barra-2"][0]; ?>:</li>
                                            <li class="poppins-medium"><?php echo $SECCIONES["PRINCIPAL"]["Porcentaje-barra-2"][0]; ?>%</li>
                                        </ul>
                                        <div class="range"></div>
                                        <div class="progress">
                                            <div class="progress-bar bg-orange" style="width: <?php echo $SECCIONES["PRINCIPAL"]["Porcentaje-barra-2"][0]; ?>%" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            <div class="progress-bar" style="width: 1px; background-color: #F7F7F9;" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="next-big-thing-content" style="padding-top: 30px;">
                                <ul class="nav nav-pills tab-style" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active poppins-medium" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><?php echo $SECCIONES["PRINCIPAL"]["titulo-boton-1"][0]; ?></a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link poppins-medium" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false"><?php echo $SECCIONES["PRINCIPAL"]["titulo-boton-2"][0]; ?></a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link poppins-medium" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false"><?php echo $SECCIONES["PRINCIPAL"]["titulo-boton-3"][0]; ?></a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane tab-custom fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                        <p class="pr-1 mb-4 poppins-light">
                                            <b style="font-weight:normal"><?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-1"][0]; ?></b>
                                            <?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-1-2"][0]; ?>
                                        </p>
                                    </div>
                                    <div class="tab-pane tab-custom fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                        <p class="pr-1 mb-4 poppins-light">
                                            <b style="font-weight:normal"><?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-2"][0]; ?></b>
                                            <?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-2-2"][0]; ?>
                                        </p>
                                    </div>
                                    <div class="tab-pane tab-custom fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                        <p class="pr-1 mb-4 poppins-light">
                                        <b style="font-weight:normal"><?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-3"][0]; ?></b>
                                            <?php echo $SECCIONES["PRINCIPAL"]["contenido-boton-3-2"][0]; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="next-big-thing-tittle" style="justify-content: center;">
                                    <h3 class="text-center poppins-bold-txt">¿Qué ofrecemos?</h3>
                                </div>
                                <div class="next-big-thing-list">
                                    <div style="margin-right: 0px;">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-list"][0]; ?>" style="border-radius: 50%; max-width: 180px; height:180px;" alt="">
                                    </div>
                                    <div class="list" style="font-weight: bolder; margin-left: 50px">
                                        <ul>
                                            <?php
                                                foreach ($SECCIONES["PRINCIPAL"]["contenido-list"] as $contenido_list){
                                                    echo '<li class="poppins-light"><i class="flaticon-checkmark"></i>'.$contenido_list.'</li>';
                                                }
                                            ?>
                                        </ul>
                                    </div>                            
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== CATEGORIES PART ENDS ======-->

    <!--====== CTA PART START ======-->
    <section class="cta-area" style="background-color: #B1964D;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-item bg_cover" >
                        <div class="cta-content d-block d-lg-flex justify-content-center align-items-center">
                            <h3 class="title cta-tittle poppins-regular-txt"><b><?php echo $SECCIONES["PRINCIPAL"]["contenido-cta"][0]; ?></b></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== CTA PART ENDS ======-->

    <!--====== EXPLORE PROJECTS PART START ======-->
    <section class="explore-projects-3-area explore-projects-3-area-ajuste">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section-title text-center seccion-tittle-desarrollos">
                        <h2 class="title explore-tittle poppins-bold"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-desarrollos"][0]; ?></b></h2>
                        <span class="poppins-light"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-desarrollos"][0]; ?></span>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <div class="row explore-project-2-active-alt">
                    <?php foreach($PROYECTOS_content as $key => $proyecto): ?>
                    <div class="col-lg-4">
                        <div class="explore-projects-item explore-projects-item-custom" style="margin-bottom: 0px;">
                            <div style="width: 100%; height: 48vh; background-image: url(<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>); background-size: 150% 100%;">
                                
                            </div>
                            <!-- <div class="icon">
                                <a ><i class="fa fa-heart"></i></a>
                            </div> -->
                            <div class="explore-projects-content explore-projects-content-custom">
                                <div class="nombre-p">
                                    <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>"><h3 class="tittle-p poppins-medium"><?= $proyecto['NOMBRE'] ?></h3></a>
                                </div>
                                <div class="fecha-p d-flex ">
                                    <!-- <span>INVERSIÓN INMOBILIARIA</span> <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?> <span style="background-color: #8c3918;"><?= number_format($porcentaje_monto, 2)==100? "PROYECTO FONDEADO":"" ?></span> -->
                                    <i class="icon-custom fa fa-clock-o"></i>
                                    <p class="poppins-light">
                                    <?php
                                        $d1 = new DateTime($proyecto['CAMPANIA_ESTIMADO_FIN']);
                                        $d2 = new DateTime(date('Y-m-d'));
                                        $interval = $d2->diff($d1);
                                        if($proyecto['CAMPANIA_ESTIMADO_FIN'] > date('Y-m-d')){
                                    ?>
                                    Fondeo termina en <a style="font-weight:bold"><?= $interval->days;?></a> días
                                    <?php }else{ ?>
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
                                            <!-- <li>$<?=trim(trim($proyecto['CAPITAL_RECAUDADO'],1), '.')?></li> -->
                                            <li class="poppins-light">Monto conseguido</li>
                                            <li class="poppins-medium"><?= number_format($porcentaje_monto) ?>%</li>
                                        </ul>
                                        <div class="progress my-2" style="background-color: #fff; height: 9px; border-radius: 0">
                                            <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433"  role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== EXPLORE PROJECTS PART ENDS ======-->

    <!--====== WHY CHOOSE PART START ======-->
    
 
    <section class="why-choose-area why-choose-area-custom">
        <div class="container">
            <div class="section-title-box text-center">
                <span class="span-semi-bold">Oportunidades de inversión</span>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="why-choose-thumb d-block d-sm-flex">
                        <div class="item-2">
                            <div class="thumb">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-porque-invertir-1"][0]; ?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="why-choose-content">
                        <!-- <span><?php echo $SECCIONES["PRINCIPAL"]["encabezado-porque-invertir"][0]; ?></span> -->
                        <h3 class="poppins-light title-movil" style="font-weight:bolder;"><?php echo $SECCIONES["PRINCIPAL"]["titulo-porque-invertir"][0]; ?></h3>
                        <h3 class="poppins-light title-movil" style="color: #B1964D; font-weight:bolder; font-size:55px"><?php echo $SECCIONES["PRINCIPAL"]["titulo-porque-invertir-2"][0]; ?></h3>
                        <?php
                            foreach ($SECCIONES["PRINCIPAL"]["lista-titulos"] as $key_titulos => $contenido_list_titulos){
                                echo '
                                <div class="features">
                                    <div class="tittle-f d-flex">
                                        <i class="flaticon-checkmark"></i>
                                        <h4 class="poppins-light"">'.$contenido_list_titulos.'</h4>
                                    </div>
                                    <p class="poppins-light" style="font-weight:bold">'.$SECCIONES["PRINCIPAL"]["lista-contenido"][$key_titulos].'</p>
                                </div>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== WHY CHOOSE PART ENDS ======-->
    <style type="text/css">
        .icon{
            transition: 0.3s;
        }
        .icon:hover{
            transform: scale(0.9);
        }
    </style>

    <!--====== FUN FACTS PART START ======-->
    <section class="fun-facts-area fun-facts-area-custom" style="padding-left: 100px">
        <div class="container" style="justify-content:center;">
            <div class="row" style="justify-content:center;">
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
                <!--<div class="col-lg-3 col-md-6">
                    <div class="fun-facts-item fun-custom">
                        <div class="d-flex img-custom">
                            <img height="auto" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fun-facts-5"][0]; ?>">
                        </div>
                        <div class="d-flex justify-content-end text-custom">
                            <span><?php echo $SECCIONES["PRINCIPAL"]["contenido-fun-facts-5"][0]; ?></span>
                        </div>
                        <h4 class="title odometer tittle-4-custom poppins-extra-bold" style="" data-count="<?php echo $SECCIONES["PRINCIPAL"]["cantidad-fun-facts-5"][0]; ?>">00</h4>
                    </div>
                </div>-->
            </div>
        </div>
    </section>
    
    <!--====== FUN FACTS PART ENDS ======-->
    <!--====== DESARROLLOS REALISADOS START ======-->
    <style type="text/css">
        .desarrollos-item-content{
            padding: 30px 10px 35px 10px;
            margin-left: 20px;
            margin-right: 20px;
            margin-top: -20px;
            z-index: 99;
            background-color: white;
        }
        .desarrollos-item-content>a{
            color: #B79F5B;
            font-size: 16px;
            font-weight: 500;
        }
         .desarrollos-item-content>a:hover{
            background-color: #B79F5B;
            color: #000000;
        }
        .desarrollos-item-content>h3>a{
            font-size: 22px;
            line-height: 28px;
            font-weight: bold;
            color: #000000;
            transition: 0.5s;
        }
        .desarrollos-item-content>h3>a:hover{
            background-color: #B79F5B;
        }
        .desarrollos-item{
            margin-bottom: 30px;
        }
        .desarrollos-item-border{
            border: #00000029 1px solid;
            border-top:0px;
            position: relative;
            z-index: 20;
        }
        .desarrollos-item-imagelink{
            height: 100%;
            width: 100%;
            transition: 0.3s;
        }
        .desarrollos-item-imagelink:hover{
            background-color: #384056c7;
        }
        .title-custom{
            font-size: 56px !important;
            letter-spacing: -0.8px;
            font-weight: 700 !important;
            color: #1b1f2e;
            line-height: 1.32;
            margin-bottom: 50px;
        }
        .section-title > a > span{
            font-weight: 500;
            color: #1b1f2e;
            font-size: 18px;
            transition: all 0.35s;
            padding: 0 5px;
            margin-bottom: 20px;
        }
        .section-title > a > span:hover{
            border-radius: 5px;
            background-color: #B79F5B;
        }
        .section-title > a > span::before{
            display: none;
        }
        .desarrollos-item-link img{
            padding: 20%;
        }
        .desarrollos-item-link{
            width: 32px;
            height: 32px;
            background-color: #ffffff;
            transform: translateY(50px);
            position: relative;
            visibility: hidden;
            top: 10px;
            left: calc(100% - 40px);
            transition: 0.3s;
        }
        .desarrollos-item-link:hover{
            background-color: #B79F5B;
        }
    </style>
    <!--====== TOGETHER PART START ======-->
    <section class="together-area bg_cover together-custom" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-together"][0]; ?>);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="together-content text-center together-content-custom">
                        <!-- <span style="color: #A88F3C;"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-together"][0]; ?></span> -->
                        <!--<h3 class="title together-tittle poppins-regular-txt"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-together"][0]; ?></b></h3>-->
                        <h3 class="title poppins-regular-txt" style="font-weight:bold">
                            <?php echo $SECCIONES["PRINCIPAL"]["titulo-together"][0]; ?>
                            <b style="color:#B1964D"><?php echo $SECCIONES["PRINCIPAL"]["titulo-together-1-2"][0]; ?></b>
                            <?php echo $SECCIONES["PRINCIPAL"]["titulo-together-1-3"][0]; ?></h3>
                        <a class="btn-round-p btn-round-p-alt poppins-btn" href="./formulario"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-together"][0], true)["texto"];  ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== TOGETHER PART ENDS ======-->
    <style type="text/css">
        .about-area .about-content .list ul li{
            line-height: 16px;
            font-size: 16px;
        }
        .about-area .about-thumb .thumb{
            margin-left: -130px;
            margin-top: -125px;
        }
        .about-area .about-thumb{
            margin-right: 25px;
            margin-left: 100px;
        }
    </style>
    <!--====== ABOUT PART START ======-->
    <section class="about-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-thumb">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-about-1"][0]; ?>" alt="about">
                        <div class="thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-about-2"][0]; ?>" alt="">
                        </div>
                        <!--<div class="thumb-third-image">
                           <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-about-3"][0]; ?>" alt="">
                        </div>-->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <!-- <span><?php echo $SECCIONES["PRINCIPAL"]["encabezado-about"][0]; ?></span> -->
                        <h3 class="title tittle-about-content poppins-light title-movil"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-about"][0]; ?></b></h3>
                        <h3 class="poppins-light title-movil" style="color: #B1964D; font-size:45px; white-space: nowrap; font-weight: bold"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-about-2"][0]; ?></b></h3>
                        <p class="paragraph-about-content poppins-light" style="font-weight: 550 !important"><?php echo $SECCIONES["PRINCIPAL"]["contenido-about"][0]; ?></p>
                        <div class="list list-about-content">
                            <ul>
                                <?php
                                    foreach ($SECCIONES["PRINCIPAL"]["lista-about"] as $contenido_list2){
                                        echo '
                                        <li class="d-flex element-about-content poppins-light">
                                        <div><img height="auto" src="'.$global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-lista-about"][0].'">
                                        </div>
                                        <div class="text-content" style="font-weight: 550 !important">
                                            '.$contenido_list2.'
                                        </div></li>';
                                    }
                                ?>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a class="btn-round-p poppins-btn" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-about"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["PRINCIPAL"]["boton-about"][0], true)["texto"]; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== ABOUT PART ENDS ======-->
    
    <style type="text/css">
        .red-social-img{
            width: 20px !important;
            height: auto;
        }
        .slick-slide{
            margin: 0px;
        }
        .slick-slide img{
            display: inline;
        }
        .team-content{
            height:122px;
            background-color: #F7F7F9;
        }
        .team-content-custom{
            height:470px;
            width: 380px;
        }
        .team-main-area .team-item .team-thumb .share ul li a:hover{
            background: #B79F5B;
        }
        .carousel-equipo{
            width: 96%;
        }
        .team-main-area .team-item .team-thumb img{
            height: auto !important;
        }
    </style>

    <!--====== TEAM PART START ======-->
    
    <!--<section class="team-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fondo-equipo-trabajo"][0]; ?>);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title section-title-2 text-center">
                        <span><?php echo $SECCIONES["PRINCIPAL"]["encabezado-equipo-trabajo"][0]; ?></span>
                        <h3 class="title"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-equipo-trabajo"][0]; ?></b></h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="team-main-area">
        <div class="container d-flex justify-content-center">
            <div class="row justify-content-center carousel-equipo">
                <div class="col-lg-4 col-md-7 team-content-custom">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img height="300px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["foto-persona-1"][0]; ?>" alt="team">
                            <div class="share">
                                <i class="fa fa-share-alt"></i>
                                <ul>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-1-persona-1"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-1"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-2-persona-1"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-2"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-3-persona-1"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-3"][0]; ?>"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["nombre-persona-1"][0]; ?></h5>
                            <span><?php echo $SECCIONES["PRINCIPAL"]["puesto-persona-1"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 team-content-custom">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img height="300px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["foto-persona-2"][0]; ?>" alt="team">
                            <div class="share">
                                <i class="fa fa-share-alt"></i>
                                <ul>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-1-persona-2"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-1"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-2-persona-2"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-2"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-3-persona-2"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-3"][0]; ?>"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["nombre-persona-2"][0]; ?></h5>
                            <span><?php echo $SECCIONES["PRINCIPAL"]["puesto-persona-2"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 team-content-custom">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img height="300px" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["foto-persona-3"][0]; ?>" alt="team">
                            <div class="share">
                                <i class="fa fa-share-alt"></i>
                                <ul>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-1-persona-3"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-1"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-2-persona-3"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-2"][0]; ?>"></a></li>
                                    <li><a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["link-red-social-3-persona-3"][0], true)["link"]; ?>"><img class="red-social-img" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["icono-red-social-3"][0]; ?>"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["PRINCIPAL"]["nombre-persona-3"][0]; ?></h5>
                            <span><?php echo $SECCIONES["PRINCIPAL"]["puesto-persona-3"][0]; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->
    
    <!--====== TEAM PART ENDS ======-->
    <style type="text/css">
        .together-area::before{
            display: none;
        }
        .together-area-custom{
            margin-top: 120px;
            padding-bottom: 0px;
        }
        .together-area-custom .together-content{
            padding-top: 0px;
        }
        .together-area-custom .together-content .title{
            font-size: 64px;
            letter-spacing: -0.8px;
            font-weight: 700;
            line-height: 1.32;
            padding-bottom: 0px;
        }
        .button-youtube-landing i{
            z-index: 99;
            font-size:50px;
            color: #ffffff;
        }
        .button-youtube-landing{
            background-color: #B79F5B;
            width: 122px;
            height: 122px;
            transition: 0.5s;
        }
        .button-youtube-landing:hover{
            /*background-color: #ffffff;*/
            transform: scale(0.8);
        }
        .button-youtube-landing::before{
            content: '';
            width: 0%;
            height: 100%;
            background-color: #ffffff;
            position: absolute;
            top: 0;
            left: 0;
            transition: all 0.35s;
            z-index: 10;
        }
        .button-youtube-landing:hover::before{
            width: 100%;
        }
    </style>
    <!--====== TOGETHER PART START ======-->
    
  <!--  <section class="together-area together-area-custom bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-together-2"][0]; ?>); padding: 105px 0px 115px 0px;">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-6">
                    <div class="together-content text-center">
                        <h2 class="title text-left" style="font-size:45px;"><?php echo $SECCIONES["PRINCIPAL"]["titulo-together-2"][0]; ?></h2>
                    </div>
                </div>
                div class="col-lg-4 d-flex justify-content-center">
                    <a class="button-youtube-landing d-flex justify-content-center align-items-center" href="#"><i class="fa fa-play fa-2x button"></i></a>
                </div>
            </div>
        </div>-->

        <!-- <center>  <iframe width="900" height="400" 
src="https://www.youtube.com/embed/XmLxiRRw9G0">
</iframe> <br><br><br><br><br>  -->


    </section>
    
    
    <script type="text/javascript">
        var a_play = document.querySelector('.button-youtube-landing');
        a_play.addEventListener("mouseenter", function( event ) {
            event.srcElement.firstElementChild.style.color="#000000";
        });
        a_play.addEventListener("mouseleave", function( event ) {
            event.srcElement.firstElementChild.style.color="#ffffff";
        });
        console.log(a_play);
    </script>
    <!--====== TOGETHER PART ENDS ======-->

    <!--====== NEWS PART START ======-->
    
    <section class="news-area news-2-area news-3-area" style="display:none;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center">
                        <span>All From the Blog</span>
                        <h3 class="title"><b>News & Articles</b></h3>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center carousel-news">
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="news-item mt-30">
                        <div class="news-thumb">
                            <img src="assets/images/news-item-1.jpg" alt="news">
                        </div>
                        <div class="news-content">
                            <span>3 April, 2020</span>
                            <ul>
                                <li><i class="fa fa-user-circle"></i> Admin </li>
                                <li><i class="fa fa-comments-o"></i> 2 Comments</li>
                            </ul>
                            <h3 class="title">A day in the life of entrepreneur & co-founders</h3>
                            <a href="single-news.html"><i class="flaticon-next"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="news-item mt-30">
                        <div class="news-thumb">
                            <img src="assets/images/news-item-2.jpg" alt="news">
                        </div>
                        <div class="news-content">
                            <span>3 April, 2020</span>
                            <ul>
                                <li><i class="fa fa-user-circle"></i> Admin </li>
                                <li><i class="fa fa-comments-o"></i> 2 Comments</li>
                            </ul>
                            <h3 class="title">A day in the life of entrepreneur & co-founders</h3>
                            <a href="single-news.html"><i class="flaticon-next"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="news-item mt-30">
                        <div class="news-thumb">
                            <img src="assets/images/news-item-3.jpg" alt="news">
                        </div>
                        <div class="news-content">
                            <span>3 April, 2020</span>
                            <ul>
                                <li><i class="fa fa-user-circle"></i> Admin </li>
                                <li><i class="fa fa-comments-o"></i> 2 Comments</li>
                            </ul>
                            <h3 class="title">A day in the life of entrepreneur & co-founders</h3>
                            <a href="single-news.html"><i class="flaticon-next"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="news-item mt-30">
                        <div class="news-thumb">
                            <img src="assets/images/news-item-3.jpg" alt="news">
                        </div>
                        <div class="news-content">
                            <span>3 April, 2020</span>
                            <ul>
                                <li><i class="fa fa-user-circle"></i> Admin </li>
                                <li><i class="fa fa-comments-o"></i> 2 Comments</li>
                            </ul>
                            <h3 class="title">A day in the life of entrepreneur & co-founders</h3>
                            <a href="single-news.html"><i class="flaticon-next"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== NEWS PART ENDS ======-->
    <style type="text/css">
        .news-container-gradient{
            background-color: transparent;
            background-image: linear-gradient(180deg, #ffefa0b5 0%, #443b1ce8 100%);
            width: 100%;
            height: 100%;
        }
        .news-content-pd{
            margin-bottom: 120px;
            margin-top: 112px;
        }
    </style>

    <!--====== TOGETHER PART 2 START ======-->
    
    <section class="together-area bg_cover together-custom" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-together"][0]; ?>);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="together-content text-center together-content-custom">
                        <h3 class="title poppins-regular-txt" style="font-weight:bold;">
                            <?php echo $SECCIONES["PRINCIPAL"]["titulo-together-2"][0]; ?>
                            <b style="color:#B1964D"><?php echo $SECCIONES["PRINCIPAL"]["titulo-together-2-2"][0]; ?></b>
                            <?php echo $SECCIONES["PRINCIPAL"]["titulo-together-2-3"][0]; ?></h3>
                        <p class="together-subtittle poppins-light">¡Empieza hoy!</p>
                        <a class="btn-round-p btn-round-p-alt poppins-btn" href="./formulario">Regístrate</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="ctn-video" class="together-area bg_cover together-custom" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fondo-equipo-trabajo"][0]; ?>);">
       <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="together-content text-center together-content-custom">
                        <div class="row">
                            <div class="col-md-9 col-sm-6">
                                <h3 class="title poppins-regular" style="text-align: left !important;">Conoce <br><a class="gold-title poppins-medium"> Trece Inversiones </a></h3>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <center>
                                    <div class="btn-gold mt-3" id="btn-play-video" data-toggle="modal" data-target="#yt-video-modal"><i class="fa-solid fa-play text-white"></i></div>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Modal -->
<div class="modal fade" id="yt-video-modal" tabindex="-1" role="dialog" aria-labelledby="yt-video-modal-Label" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" >
    <div class="modal-content" id="modal-container" style="background-color:transparent !important; border: none !important;">
        <div class="modal-body" id="modalBody">
            <div id="yt-player-obj"></div>
        </div>
    </div>
  </div>
</div>
<script>
      var tag = document.createElement('script');
      tag.src = "https://www.youtube.com/iframe_api";
      var firstScriptTag = document.getElementsByTagName('script')[0];
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
</script>

    <!--====== TOGETHER PART 2 ENDS ======-->

    <!--====== GUIDE PART START ======-->
    
    <!-- <section class="guide-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["imagen-fondo-newsletter"][0]; ?>); padding: 0px; background-attachment: fixed;">
        <div class="news-container-gradient">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-title text-center news-content-pd">
                            <span><?php echo $SECCIONES["PRINCIPAL"]["encabezado-newsletter"][0]; ?></span>
                            <h3 class="title" style="color: #ffffff"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-newsletter"][0]; ?></b></h3>
                            <form action="#">
                                <div class="input-box">
                                    <input type="text" placeholder="Correo electrónico">
                                    <button class="main-btn main-btn-2"><?php echo $SECCIONES["PRINCIPAL"]["boton-newsletter"][0]; ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!--<section class="guide-area bg_cover" style="padding: 0px;">
        <div class="news-container-gradient">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-title text-center news-content-pd">
                            <span class="poppins-light"><?php echo $SECCIONES["PRINCIPAL"]["encabezado-newsletter"][0]; ?></span>
                            <h3 class="title poppins-light" style="color: #ffffff"><b><?php echo $SECCIONES["PRINCIPAL"]["titulo-newsletter"][0]; ?></b></h3>
                            <form action="#">
                                <div class="input-box">
                                    <input class="poppins-light" type="text" placeholder="Correo electrónico">
                                    <button class="main-btn main-btn-2 poppins-medium"><?php echo $SECCIONES["PRINCIPAL"]["boton-newsletter"][0]; ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>-->
    
    <!--====== GUIDE PART ENDS ======-->
    
    <!--====== GO TO TOP PART START ======-->
    
    <div class="go-top-area">
        <div class="go-top-wrap">
            <div class="go-top-btn-wrap">
                <div class="go-top go-top-btn">
                    <i class="fa fa-angle-double-up"></i>
                    <i class="fa fa-angle-double-up"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!--====== GO TO TOP PART ENDS ======-->  
