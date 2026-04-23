<?php require('validar_sesion.php'); ?>
<?php
    $data = array(
        'filtro'=> $_REQUEST["filtro"]

    );
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
            "token: ".$token." \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $reponse = file_get_contents($global_apiserver.'/public/crowfounding/proyectos_activos_filter/?'. http_build_query($data), false, $context);
    $proyectos = json_decode($reponse, true)["data"];
    foreach($proyectos as $key => $val) {
        $proyectos[$key]['TASA'] = "";
        $proyectos[$key]['CANTIDAD_INVERTIR'] = "";
        $proyectos[$key]['CANTIDAD_INVERTIRD'] = "";
        $proyectos[$key]['GANANCIA'] = "";
        $proyectos[$key]['TOTALI'] = "";
        $proyectos[$key]['MOSTRAR'] = false;
    }
    $proyectosJ = json_encode($proyectos);
    echo "<script>let proyectos = $proyectosJ;</script>";
    echo $logged_inversionista["ID"] ? '<script>let inversionista = ' . json_encode($logged_inversionista) . '</script>' : '<script>let inversionista = null </script>';
?>
<?php echo "<script> var barra_panel_inversionista = 'pills_tab_barra_panel_inversionista'; </script>";?>
<!--====== PAGE TITLE PART START ======-->
<style>
    .page-title-area .page-title-content::before {
        display: none;
    }

    .zoomProyect {
        transition: transform .2s;
    }
 
    .zoomProyect:hover {
        transform: scale(1.005); 
    }

    button.btn:focus, a.btn:focus {
        outline: 0 none !important;
        outline-width: 0 !important;
        box-shadow: none;
        -moz-box-shadow: none;
        -webkit-box-shadow: none;
    }

    input.form-control:focus {
        outline: 0 none !important;
        outline-width: 0 !important;
        box-shadow: none;
        -moz-box-shadow: none;
        -webkit-box-shadow: none;
        border: 1px solid #ced4da;
    }
    .estFil {
    float: right !important;
    }
    @media only screen and (min-width: 990px) {
        aside{
        margin-left: 2vw;
        }
        .dflex-but-manual{
        display: flex;
        }
        .tasas-text{
            margin-top: 45%; 
        }
    }

    .image-inversiones-card{
        border-radius: 40px;
        aspect-ratio: 16/13; 
        object-fit: cover;
        box-shadow: 0 0 0px 11px #ffffff;
    }
    .text-title-card{
        color: #b69756;
    }
    .tasas-text{
        font-size: 18px;
        font-weight: 600;
        color: black;
    }
    .percent-tasa{
        margin: auto 0;
        color: #b19549;
        font-weight: 600;
    }
    .text-tasa{
        margin: auto 0;
        width: 45%;
        color: #000000;
    }
    .offset-radio-tasa{
        margin-top: -7px;
    }

    .boton-ver-detalle{
        background-color: white;
        font-size: 12px;
        color: rgb(0, 0, 0);
        border-radius: 10px;
        letter-spacing: inherit;
        font-family: Poppins;
    }
    

</style>
<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PROYECTOS"]["imagen-misproyectos-1"][0]; ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content">
                    <h3 class="title poppins-medium">Inversiones Disponibles</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb poppins-regular">
                            <li class="breadcrumb-item"><a href="#">Inversiones Disponibles</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== PAGE TITLE PART ENDS ======-->

<!--====== EXPLORE PART START ======-->    
    <section class="explore-area" id="container-panel">
        <aside id="aside">
            <section class="faq-design-area pb-8">
                <div class="container-lg">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="faq-tab-btn">
                                <ul class="nav nav-pills justify-content-between flex-row flex-lg-column" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects active-my-projects-top" href="./proyectos-user">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/briefing-white.png"/>
                                            <span>Proyectos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./tablero-inversiones">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/table-white.png"/>
                                            <span>Tablero de Inversiones</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./gestor-archivos">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/paper-white.png"/>
                                            <span>Gestor de Archivos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./noticias">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/newspaper-white.png"/>    
                                            <span>Noticias</span>
                                        </a>
                                    </li>
                                    <li class="nav-item nav-item-my-projects-last">
                                        <a class="nav-link nav-item-a nav-item-my-projects active-my-projects" href="./panel-inversionista-propiedades-disponibles">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/build-black.png"/>
                                            <span>Inversiones Disponibles</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </section>
        </aside>
        <div class="container content-panel" id="appVue">
            <div class="d-flex justify-content-between mb-10">
                <span class="span-regular-num" style="color: #000000;"><span style="color: #B79F5C;"><?= count($proyectos) ?></span> Proyecto(s) disponible(s)</span>
                <div class="col-md-4 mb-3 " style="float: right !important;"> 
                    <select class="custom-select poppins-regular" v-on:change="filtrar_proyectos() " v-model="filtro" style="text-align: center">
                        <option disabled value="">----Seleccione----</option> 
                        <option :value="'todos'">Todos los proyectos</option>
                        <option :value= "'disp'">Disponibles</option>
                        <option :value= "'nodisp'">No diponibles</option>
                    </select>
                    </div>
                    
            </div>
            <div class="row justify-content-center">
                <?php foreach ($proyectos as $key => $proyecto) : ?>
                <?php if($proyecto["CAPITAL_RECAUDADO"]==$proyecto["INVERSION_TOTAL"]){
                    $color = "color: #ffffff;";
                    $background = "background: #ffffff;";
                    $tasagato = "color: #ffffff;";
                    }
                    else{
                    $color = "color: #b19549;";
                    $background = "background: #343433;";
                    $tasagato = "color: #000000;";
                    } 
                    ?> 

                    <?php if($proyecto["CAPITAL_RECAUDADO"]==$proyecto["INVERSION_TOTAL"]) : ?>
                        <div class="col-lg-12 col-md-5 col-sm-7 mb-30 ml-15 mr-15" style=" border-radius: 40px; background-color: #d3bf8a; padding-top: 11px; padding-bottom: 11px;"><!-- zoomProyect -->
                    <?php else : ?>
                        <div class="col-lg-12 col-md-5 col-sm-7 mb-30 ml-15 mr-15" style=" border-radius: 40px; background-color: #F7F7F9; padding-top: 11px; padding-bottom: 11px;"><!-- zoomProyect -->
                    <?php endif; ?>
                        <div class="row align-items-center">
                            <div class="col-lg-3" style="padding-left: 0 !important; padding-right: 0 !important;">
                                <img class="image-inversiones-card border-box" src="<?= $global_public_repo . '/' . $proyecto["IMAGEN_PRINCIPAL"] ?>" alt="explore-projects">
                            </div>
                            <div class="col-lg-9 dflex-but-manual">
                                    <div class="col-lg-5">
                                        <div class="align-items-center mt-2 mb-2">
                                            <div class="pb-4 pt-1">
                                                <a target="_blank" href="./proyecto/<?= $proyecto["PERMALINK"] ?>"><h3 style="font-weight: 600; <?=$color?>" class="title text-title-card poppins-medium"><?= $proyecto["NOMBRE"] ?></h3></a>
                                            </div>
                                            <div class="">
                                                <span class="span-regular-num" style="color:#000000;">
                                                    Meta:
                                                    <span class="ml-1" style="<?=$color?> font-weight: 600; font-size: 18px; letter-spacing: .7px;">
                                                        $<?= number_format((float)$proyecto["INVERSION_TOTAL"],2, '.', ',') ?>
                                                    </span>
                                                </span>
                                            </div>
                                            <div class="d-flex">
                                                <?php
                                                    $porcentaje = $proyecto["CAPITAL_RECAUDADO"] * 100 / $proyecto["INVERSION_TOTAL"];
                                                    if ($porcentaje > 100) {
                                                        $porcentaje = 100;
                                                    }
                                                ?>
                                                <span class="col-9 pl-0" style="color:#000000">Monto Conseguido</span>  
                                                <span class="col-3 text-right" style="<?=$color?> font-weight:600"><?= round($porcentaje)?>%</span>
                                                
                                               
                                            </div> 
                                                <div class="progress my-2" style="background-color: #b69756; height: 4px;">
                                                        <div class="progress-bar" style="width: <?= round($porcentaje)?>%; <?=$background?>" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            <div> 
                                                    <div class="d-flex" style="<?=$color?> font-weight: 600; font-size:14px;">
                                                    <span class="span-regular-num">$<?= number_format($proyecto["CAPITAL_RECAUDADO"],2, '.', ',') ?></span>
                                                    </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="d-flex col-12">
                                            <span class="span-regular-num tasas-text" style="<?=$tasagato?>">Tasas</span>
                                        </div>
                                        <div class="d-flex col-12" style="height: 1em;">
                                            <input @change="calcularInversion(<?= $key ?>)" type="radio" value="capital" v-model="<?= "proyectos[" . $key . "].TASA" ?>" class="form-control mr-2 col-1 offset-radio-tasa"><!-- v-model="checkedMethod" -->
                                            <span class="span-regular-num text-tasa">Capital</span>
                                                <span class="span-regular-num percent-tasa" style="<?=$color?>"><?= round($proyecto["CAPITAL"]) ?>%</span>
                                        </div>
                                        <div class="d-flex col-12">
                                            <input @change="calcularInversion(<?= $key ?>)" type="radio" value="deuda" v-model="<?= "proyectos[" . $key . "].TASA" ?>"  class="form-control mr-2 col-1"><!-- v-model="checkedMethod" -->
                                            <span class="span-regular-num text-tasa">Deuda</span>
                                                <span class="span-regular-num percent-tasa" style="<?=$color?>"><?= round($proyecto["DEUDA"]) ?>%</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <?php if($proyecto["CAPITAL_RECAUDADO"]==$proyecto["INVERSION_TOTAL"]) : ?>
                                            <div class="text-center">
                                                <span class="col-lg-12" style="font-size: 80px; color: white; font-family: Poppins Medium; font-weight: bold;">100%</span>
                                                <span class="col-lg-12" style="font-size: 35px; color:#000000; font-family: Poppins Medium; font-weight: bold;margin-top: -20px">FONDEADO</span>
                                            </div>
                                            
                                        <?php else : ?>
                                        <div class="mt-3">
                                            <div class="d-flex pb-2">
                                                <input min=0 @keyup="calcularInversion(<?= $key ?>)" @change="calcularInversion(<?= $key ?>)" type="number" v-model="<?= "proyectos[" . $key . "].CANTIDAD_INVERTIR" ?>" class="form-control poppins-regular" placeholder="Monto a invertir" style="font-size: 14px; color:#000000; font-weight: 600" onkeypress="return ((event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46)">
                                            </div>
                                            <?php
                                                $ticketsDeuda = (int)$proyecto["TICKETS_DEUDA"];
                                                $ticketsCapital = (int)$proyecto["TICKETS_CAPITAL"];
                                                $ticketsDisponibles = $ticketsDeuda + $ticketsCapital;
                                            ?>
                                            
                                            <span class="d-flex align-items-end poppins-light mt-2" style="color:#000000; font-weight: 600;">
                                                <span class="mr-1" style="color: #b19549;">Tickets</span>disponibles:
                                                <span class="d-flex pl-1 poppins-medium align-items-end" style="font-size: 28px; color: #b19549; margin-bottom:-5px;"><?= $ticketsDisponibles ?></span>
                                            </span>
                                            
                                        </div>
                                        <div class="col-12 pl-0 d-flex mt-2 mb-1">
                                            <a class="btn d-flex align-items-center boton-ver-detalle" target="_blank" href="./proyecto/<?= $proyecto["PERMALINK"] ?>">Ver detalle</a>
                                        </div>
                                        <div class="row">
                                            <?php if($proyecto["CAPITAL_RECAUDADO"]!=$proyecto["INVERSION_TOTAL"]) : ?>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                <span class="span-regular-num" style="color: #000000; font-size: 12px;">Inversión inicial =</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                    <span class="span-regular-num" style="color: #000000; font-size: 12px;">{{<?= "proyectos[" . $key . "].CANTIDAD_INVERTIRD" ?>}}</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                    <span class="span-regular-num" style="color: #000000; font-size: 12px;">Ganancia ({{obtenerTasa(<?= $key ?>)}}) =</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                    <span class="span-regular-num" style="color: #000000; font-size: 12px;">{{<?= "proyectos[" . $key . "].GANANCIA" ?>}}</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                    <span class="span-regular-num" style="color: #000000; font-size: 12px;">Total =</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                    <span class="span-regular-num" style="color: #000000; font-size: 12px;">{{<?= "proyectos[" . $key . "].TOTALI" ?>}}</span>
                                                </div>
                                                <div v-if="<?= "proyectos[" . $key . "].MOSTRAR" ?>" class="col-lg-12 d-flex justify-content-center pt-2">
                                                    <button @click="notificarInversion(<?= $key ?>)" class="btn d-flex align-items-center justify-content-center poppins-medium" style="background-color: #B79F5C; font-size: 12px; color: white; width: 115px;">Invierte ahora</button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>                             
                            </div>
                            
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<!--====== EXPLORE PART ENDS ======-->