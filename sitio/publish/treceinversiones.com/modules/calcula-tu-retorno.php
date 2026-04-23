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

$PROYEC_2 = $SECCIONES['CALCULA_TU_RETORNO']['proyectos'];
$PROYEC_3 = $SECCIONES['CALCULA_TU_RETORNO']['portafolio'];

$PROYECTOS_2 = [];
$PROYECTOS_3 = [];

foreach ($PROYEC_2 as $key => $proyec) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $proyec, false, $context);
    array_push($PROYECTOS_2, json_decode($response, true)["data"][0]);
}
foreach ($PROYEC_3 as $key => $proyec) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $proyec, false, $context);
    array_push($PROYECTOS_3, json_decode($response, true)["data"][0]);
}

?>
<style type="text/css">
    .page-title-area {
        max-height: 330px !important;
        background-size: cover;
        background-repeat: none;
        background-position: center;
        -webkit-box-shadow: inset -21px 26px 165px 200px rgba(0, 0, 0, 0.57);
        -moz-box-shadow: inset -21px 26px 165px 200px rgba(0, 0, 0, 0.57);
        box-shadow: inset -21px 26px 165px 200px rgba(0, 0, 0, 0.57);
    }

    .page-title-area .page-title-content::before {
        display: none;
    }

    .page-title-area .page-title-content .title {
        color: #B1964D;
        font-size: 45px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    [type="range"]:disabled {
        background-color: #B1964D;
        border-radius: 10px;
    }

    input[type='range'] {
        /*overflow: hidden;*/
        width: 90%;
        height: 3px;
        -webkit-appearance: none;
        background-color: #9a905d;
        margin: 20px;
    }

    .col-retorno {
        align-self: auto;
        background-color: rgb(239, 244, 244);
        /* background: pink !important; */
        padding: 50px;
        margin: 10px;
        border-radius: 10px;
    }

    .col-retorno h4 {
        padding-bottom: 20px
    }

    .col-retorno p {
        color: black;
    }

    input[type="number"] {
        margin-bottom: 5px;
        margin-top: 20px;
        padding: 17px 15px;
        width: 100%;
    }
    input[type="text"] {
        width: 100% !important;
    }

    .p-cantidad {
        padding-bottom: 20px;
        color: #838694 !important;
        font-size: 12px;
    }

    .col-retorno>div>span {
        color: black;
        padding-bottom: 20px;
        padding-top: 20px;
    }

    .title-custom p {
        color: black;
        font-size: 15px;
        font-weight: 300;
        letter-spacing: 3px;
    }

    .title-custom-2 {
        font-size: 44px;
        color: #1b1f2e;
        font-weight: 700;
        line-height: 1.32;
    }

    .text-content-custom {
        font-size: 14px;
        font-weight: 700;
    }

    .explore-projects-area.explore-projects-page-area::before {
        background: white;
    }

    .explore-projects-3-area .explore-projects-item img {
        height: 350px;
        background: white;
    }

    .explore-projects-3-area::before {
        background: white;
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
        background-color: green !important;
    }

    .custom-checkbox .custom-control-input:checked:focus~.custom-control-label::before {
        box-shadow: 0 0 0 1px #fff, 0 0 0 0.2rem rgba(0, 255, 0, 0.25)
    }

    .custom-checkbox .custom-control-input:focus~.custom-control-label::before {
        box-shadow: 0 0 0 1px #fff, 0 0 0 0.2rem rgba(0, 0, 0, 0.25)
    }

    .custom-checkbox .custom-control-input:active~.custom-control-label::before {
        background-color: #C8FFC8;
    }

    [v-cloak] {
        display: none;
    }
        
    .together-area{
        -webkit-box-shadow: inset -21px 26px 300px 200px rgba(0,0,0,0.74);
        -moz-box-shadow: inset -21px 26px 300px 200px rgba(0,0,0,0.74);
        box-shadow: inset -21px 26px 300px 200px rgba(0,0,0,0.74);
    }

    .together-area::before {
        background-color: rgb(0 0 0 / 0%);
    }

    .zoom {
        transition: transform .3s;
    }

    .zoom:hover {
        transform: scale(1.1);
    }
    .container2{
      /* background: purple; */
      /* margin: 0 150px; */
    }
    .row2 {
      width: 100%;
      /* background: aqua; */
        display: flex;
        flex-wrap: wrap;
    }

    .column1 {
        width: 45%;
    }

    .column2 {
        width: 45%;
    }

    /* -------------------- ADAPTAR CALCULADORA A DIFERENTES PANTALLAS ------------------ */
    @media all and (min-width: 1500px) {
      .container2{
      padding: 0 5vw 0 5vw;
      }
    }
    @media all and (min-width: 1600px) {
      .container2{
      padding: 0 10vw 0 10vw;
      }
    }
    @media all and (min-width: 1800px) {
      .container2{
      padding: 0 15vw 0 15vw;
      }
    }
    @media all and (min-width: 2100px) {
      .container2{
      padding: 0 20vw 0 20vw;
      }
    }
    @media all and (min-width: 2400px) {
      .container2{
      padding: 0 25vw 0 25vw;
      }
    }
    @media all and (max-width: 1499px) {
      .container2{
      padding-top: 20px;
      margin: 0 100px !important;
      }
      .col-retorno{
        margin-left: 0px !important;
        margin-right: 0px !important;
        margin-bottom: 50px;
      }
    }
    @media all and (max-width: 1150px) {
      .container2{
      margin: 0 50px !important;
      }
    }
    @media screen and (max-width: 750px) {
      .container2{
      margin: 0 15px !important;
      }
      .row2{
        flex-direction: column;
      }
      .col-retorno{
        width: 100% !important;
      }
    }
     /* -------------------- ADAPTAR CALCULADORA A DIFERENTES PANTALLAS ------------------ */

    .tittle-principal {
        font-size: 45px !important;

    }

    .tittle-principal-2 {
        font-size: 40px !important;        
    }

    .explore-tittle{
        font-size: 40px !important;
    }

    .page-title-area{
        max-height: 400px !important; 
        margin-top: 25vh !important;
    }
     

    @media (min-width: 1920px ){   
        .main-header{
            max-height: 144px !important; 
        }                 
        .page-title-area{
            max-height: 800px !important; 
            margin-top: 10vh !important;
        }
    } 
    
    @media (max-width: 1920px ){   
        .main-header{
            max-height: 144px !important; 
        }                 
        .page-title-area{
            max-height: 800px !important; 
            margin-top: 10vh !important;
        }
    } 
    


    
</style>

<!--====== PAGE TITLE PART START ======-->

<section class="page-title-area bg-cover pb-4 mt-4 pt-4" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CALCULA_TU_RETORNO"]["imagen-banner-principal"][0]; ?>);">

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content d-flex justify-content-top" style="height:380px">
                    <div class="col-lg-9">
                        <div class="section-title title-custom" style="padding-bottom:0px">
                            <h5 class="title tittle-principal poppins-medium text-light">
                                <?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner1-bold"][0]; ?>
                                <br><span class="tittle-principal-2 gold-title"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner2-bold"][0]; ?></span>
                            </h5>
                            <p class="poppins-medium"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner1-simple"][0]; ?>
                                <span class="gold-title"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner2-simple"][0]; ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<!--====== PAGE TITLE PART ENDS ======-->
<!-- ======PAGE CALTULA TU RETORNO PART START====== -->
<!-- <div class="container" style="margin-top: 30px" id="vue-content">
    <div v-cloak>
    <div class="row2 justify-content-around">
        <div class=" col-retorno column1">
            <h4><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo1-calcula-bold"][0]; ?></b></h4>
            <p class="text-content-custom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo1-calcula-bold-small"][0]; ?></p>
            <input type="number" v-model="monto_invertir" v-on:blur="calcular_inversion()" id="tentacles" name="tentacles" min="0" value="100000" style="">
            <p class="p-cantidad"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-calcula-grey-small"][0]; ?></p>
            <div class="row">
                <span class="col text-content-custom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-rendimiento-bold"][0]; ?></span>
            </div>
            <div>
            <input id="radio_rendimiento_deuda" type="radio" name="rendimiento" class="inversion" value="15" v-model="inversion" v-on:blur="cambiar_inversion()"><label class="col-7" id="label_rendimiento_deuda" style="color: black;">&nbsp;Deuda (15%)</label>
            <br/>
            <input id="radio_rendimiento_capital" type="radio" name="rendimiento" class="inversion"  value="18" v-model="inversion" v-on:blur="cambiar_inversion()"><label class="col-7" id="label_checkbox_rendimiento_capital" style="color: black;">&nbsp;Capital (18%)</label>
            </div>
            <div class="row">
                <span class="col text-content-custom">Meses</span>
                <span class="col d-flex justify-content-end align-items-center text-content-custom">12</span>
            </div>
            <input type="range" min="-10" max="10" value="10" disabled>
        </div>
        <div class=" col-retorno column2">
            <h4><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-inversiones-bold"][0]; ?></b></h4>
            <div class="row">
                <span class="col-7"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-monto"][0]; ?></span>
                <span class="col d-flex justify-content-end align-items-center">{{ monto_invertir2 }}</span>
            </div>
            <div class="row">
                <span class="col-7"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-rendimiento"][0]; ?></span>
                <span class="col d-flex justify-content-end align-items-center">{{ inversion }}</span>
            </div>
            <div class="row">
                <span class="col-7"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-meses"][0]; ?></span>
                <span class="col d-flex justify-content-end align-items-center">{{ meses }}</span>
            </div>
            <hr>
            <div class="row">
                <span class="col"><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-total"][0]; ?></b></span>
                <span class="col d-flex justify-content-end align-items-center"><b>{{ total }}</b></span>
            </div>
        </div>
    </div>
</div>
</div> -->
<div class="container2" style="margin-top: 30px" id="vue-content">
    <div v-cloak>
        <div class="row2 justify-content-around">
            <div class=" col-retorno column1 tarjeta-circu-custom">
                <h4 class="poppins-medium customh4 padding-custom-col1"><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo1-calcula-bold"][0]; ?></b></h4>
                <div class="d-flex justify-content-center padding-custom-col1-sub1">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo1-calcula-bold-small"][0]; ?></span>
                </div>
                <div class="d-flex padding-custom-col1-in">
                    <span class="poppins-bold spanCustom paddingDolar">$</span>
                    <input class="poppins-medium customInput mask" type="number" step=".001" v-model="monto_invertir" v-on:blur="calcular_inversion()" id="tentacles" name="tentacles" min="0">                    
                </div>
                <!-- <p class="p-cantidad"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-calcula-grey-small"][0]; ?></p> -->
                <div class="padding-custom-col1-sub2">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-rendimiento-bold"][0]; ?></span>
                </div>
                <div class="padding-custom-col1-inr">
                    <div class="d-flex align-items-center padding-radio">
                        <input id="radio_rendimiento_deuda" type="radio" name="rendimiento" class="inversion" value="15" v-model="inversion" v-on:blur="cambiar_inversion()">
                        <label class="poppins-light labelCustom mr-label" id="label_rendimiento_deuda" style="color: black;">&nbsp;Deuda (15%)</label>
                    </div>
                    <div class="d-flex align-items-center">
                        <input id="radio_rendimiento_capital" type="radio" name="rendimiento" class="inversion" value="18" v-model="inversion" v-on:blur="cambiar_inversion()">
                        <label class="poppins-light labelCustom mr-label" id="label_checkbox_rendimiento_capital" style="color: black;">&nbsp;Capital (18%)</label>
                    </div>
                </div>
                <div class="row">
                    <span class="col poppins-medium spanCustom">Meses</span>
                    <span class="col d-flex justify-content-end align-items-center poppins-medium spanCustom">12</span>
                </div>
                <input type="range" min="-10" max="10" value="10" disabled>
            </div>
            <div class=" col-retorno column2 tarjeta-circu-custom">
                <h4 class="poppins-medium customh4 padding-custom-col2"><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-inversiones-bold"][0]; ?></b></h4>
                <div class="d-flex justify-content-center">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-monto"][0]; ?></span>
                </div>
                <div class="d-flex justify-content-center padding-custom-col2-sub">
                    <span class="poppins-bold spanCustom">$ {{ monto_invertir2 }}</span>
                </div>
                <div class="d-flex justify-content-center">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-rendimiento"][0]; ?></span>
                </div>
                <div class="d-flex justify-content-center padding-custom-col2-sub">
                    <span class="poppins-bold spanCustom">{{ inversion }}%</span>
                </div>
                <div class="d-flex justify-content-center">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-meses"][0]; ?></span>
                </div>
                <div class="d-flex justify-content-center padding-custom-col2-sub">
                    <span class="poppins-bold spanCustom">{{ meses }}</span>
                </div>
                <div class="d-flex justify-content-center">
                    <span class="poppins-medium spanCustom"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-total"][0]; ?></span>
                </div>
                <div class="d-flex justify-content-center">
                    <span class="poppins-bold spanCustom">$ {{ total }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======PAGE CALTULA TU RETORNO PART END====== -->
<!--====== EXPLORE PROJECTS 3 PART START ======-->

<!-- <section class="explore-projects-3-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-title text-center">
                    <span><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-oportunidades-gold"][0]; ?></span>
                    <h2 class="title-custom-2"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-oportunidades-bold"][0]; ?></h2>
                </div>
            </div>
        </div>
        <div class="row explore-project-2-active">
            <?php foreach ($PROYECTOS_2 as $key => $proyecto) : ?>
            <div class="col-lg-4">
                <div class="explore-projects-item mt-30">
                    <img src="<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>" alt="">
                    <div class="icon">
                        <a href="#"><i class="fa fa-heart"></i></a>
                    </div>
                    <div class="explore-projects-content">
                        <div class="item d-flex flex-column align-items-start">
                            <span>INVERSIÓN INMOBILIARIA</span>
                            <p><i class="fa fa-clock-o mt-3"></i>
                            <?php
                            $d1 = new DateTime($proyecto['PLAZO_ESTIMADO']);
                            $d2 = new DateTime($proyecto['PLAZO_ESTIMADO_FIN']);
                            $interval = $d2->diff($d1);
                            ?>
                            <?= $interval->format('%d días'); ?>
                            plazo estimado
                            </p>
                        </div>
                        <a href="single-project.html"><h3 class="title"><?= $proyecto['NOMBRE'] ?></h3></a>
                        <div class="projects-range">
                            <div class="projects-range-content">
                                <ul>
                                    <?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                     <?php $capita_rec = $proyecto['CAPITAL_RECAUDADO'] ?>
                                    <li>$<?= number_format($capita_rec, 2, '.', ',') ?></li>
                                    <li>%<?= number_format($porcentaje_monto, 2) ?></li>
                                </ul>
                                <div class="progress my-2" style="background-color: #fff; height: 9px; border-radius: 0">
                                    <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433"  role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="item d-flex flex-column align-items-start mt-2" style="border-top: 1px dashed">
                            <p class="align-self-center">Tir anual estimado</p>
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
                            <div class="mt-1 w-100" style="border-top: 1px dashed">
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
                    <h2 class="title explore-tittle poppins-bold"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-oportunidades-gold"][0]; ?></h2>
                    <span class="poppins-light"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-oportunidades-bold"][0]; ?></span>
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
                            <a href="#"><i class="fa fa-heart"></i></a>
                        </div> -->
                            <div class="explore-projects-content explore-projects-content-custom">
                                <div class="nombre-p">
                                    <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>">
                                        <h3 class="tittle-p poppins-medium"><?= $proyecto['NOMBRE'] ?></h3>
                                    </a>
                                </div>
                                <div class="fecha-p d-flex">
                                    <!-- <span>INVERSIÓN INMOBILIARIA</span> -->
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
            <a class="btn-round-p poppins-btn-large" href="<?php echo $ref_rel; ?>panel-inversionista-propiedades-disponibles">Ver todos</a>
        </div>
    </div>
</section>


<!--====== EXPLORE PROJECTS 3 PART ENDS ======-->
<!--====== TOGETHER PART START ======-->

<section class="together-area together-2-area bg_cover pt-4" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CALCULA_TU_RETORNO"]["imagen1-banner2"][0]; ?>); max-height: 550px !important;">
    <div class="container pt-4">
        <div class="row justify-content-center pt-4">
            <div class="col-lg-8">
                <div class="together-content text-center">
                    <!-- <span style="color: #A88F3C;"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner2-gold"][0]; ?></span> -->
                    <!--<h3 class="title poppins-medium"><b><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner-bold"][0]; ?></b></h3>-->

                    <h3 class="title explore-tittle poppins-bold"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner-bold"][0]; ?> <b class="gold-title"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner-gold"][0]; ?></b>
                    <?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner2-bold-2"][0]; ?> <br><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["titulo-banner3-bold"][0]; ?>
                    <br><a class="main-btn poppins-medium" h style="color:#ffffff"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["button-banner2"][0]; ?></a>
                    </h3>
                    

                </div>
            </div>
        </div>
    </div>
</section>


<!--====== TOGETHER PART ENDS ======-->
<!--====== EXPLORE PROJECTS PART START ======-->

<!-- <section class="explore-projects-area explore-projects-page-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center">
                    <span><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-portafolio-gold"][0]; ?></span>
                    <h2 class="title-custom-2"><?php echo $SECCIONES["CALCULA_TU_RETORNO"]["texto-portafolio-bold"][0]; ?></h2>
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
                                <span>INVERSIÓN INMOBILIARIA</span><?php $porcentaje_monto = $proyecto['MONTO_CONSEGUIDO_PORCETAJE'] ?> <span style="background-color: #8c3918;"><?= number_format($porcentaje_monto, 2) == 100 ? "PROYECTO FONDEADO" : "" ?></span>
                                <p>
                                    <i class="fa fa-clock-o mt-3"></i> 
                                    <?php
                                    $d1 = new DateTime($proyecto['PLAZO_ESTIMADO']);
                                    $d2 = new DateTime($proyecto['PLAZO_ESTIMADO_FIN']);
                                    $interval = $d2->diff($d1);
                                    ?>
                                    <?= $interval->format('%d días'); ?>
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
</section> -->

<section style="height: 60px; background-color: #ffffff;">
</section>

<!--====== EXPLORE PROJECTS PART ENDS ======-->