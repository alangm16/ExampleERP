<?php require('validar_sesion.php'); ?>
<?php
$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
        "token: ".$token." \r\n"
    ]
];  
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/crowfounding/proyectos_by_user/?user='.$logged_inversionista["ID"], false, $context);
$proyectos = json_decode($reponse, true)["data"];

//var_dump($proyectos[0]["NOMBRE"]);
?>
<?php echo "<script> var barra_panel_inversionista = 'pills_tab_barra_panel_inversionista'; </script>";?>
<!--====== PAGE TITLE PART START ======-->
<style>
    .page-title-area .page-title-content::before {
        display: none;
    }

    .slick-track{
        width: 100%;
    }
    .explore-projects-item .explore-projects-content {
        border-top: 0px !important;
    }
    .explore-projects-3-area::before {
        background: none;
    }
   /*  @media only screen and (min-width: 1374px) {
        .explore-projects-3-area.explore-projects-3-area-ajuste .explore-project-2-active-alt {
            max-width: 1100px !important;
        }
    } */
    @media only screen and (min-width: 990px) {
        aside{
        margin-left: 2vw;
        }
    }
    .faq-design-area .faq-tab-btn .nav li a.active::before{
        background: none;
    }
    
    

</style>

<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PROYECTOS"]["imagen-misproyectos-1"][0]; ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content">
                    
                    <span class="title title-my-projects"><span class="alt-title-my-projects">Mis</span>Proyectos</span>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"></a></li>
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
                                    <a class="nav-link nav-item-a active active-my-projects active-my-projects-top" href="./proyectos-user">
                                        <img class="" src="<?=$ref_rel;?>assets/images/user-icons/briefing-black.png"/>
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
                                        <span><span>Gestor de Archivos</span></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./noticias">
                                        <img class="" src="<?=$ref_rel;?>assets/images/user-icons/newspaper-white.png"/>    
                                        <span>Noticias</span>
                                    </a>
                                </li>
                                <li class="nav-item nav-item-my-projects-last">
                                    <a class="nav-link nav-item-a nav-item-my-projects" href="./panel-inversionista-propiedades-disponibles">
                                        <img class="" src="<?=$ref_rel;?>assets/images/user-icons/build-white.png"/>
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
    <!--====== EXPLORE PROJECTS PART START ======-->


<!--====== EXPLORE PROJECTS PART ENDS ======-->
<section class="explore-projects-3-area explore-projects-3-area-ajuste" style="width:100%;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section-title text-center seccion-tittle-desarrollos">
                        <h2 class="title explore-tittle poppins-bold"><b>Oportunidades de Inversión</b></h2>
                        <span class="poppins-light">Conoce los desarrollos que puedes financiar</span>
                    </div>
                </div>
            </div>
                <?php
                    if(sizeof($proyectos) == 0){
                        echo '
                        <div class="col-md-4 mb-3" style="margin: auto;">
                            <div class="alert alert-secondary" role="alert" style="text-align: center; width: 350px;">
                                No hay proyectos para mostrar
                            </div>
                        </div>
                            ';
                    }
                    ?>
            <div class="d-flex justify-content-center">
                <div class="row explore-project-2-active-alt">

                <?php
                foreach ($proyectos as $key => $value) {
                    $datetime1 = strtotime($value["PLAZO_ESTIMADO_FIN"]);
                    $datetime2 = strtotime(date("Y/m/d"));
                    $secs = $datetime1 - $datetime2;// == <seconds between the two times>
                    $days = $secs / 86400;
                    $days = number_format($days,0);
                    $texto = "";
                    if($days<=0){
                        $texto = "La fecha ha terminado";
                    }else if($days>0){
                        $texto = "Termina en ".$days." días";
                    }
                    $a_recaudar = $value["INVERSION_TOTAL"];
                    $a_rec = number_format($a_recaudar);
                    $recaudado = str_replace(',','',$value["CAPITAL_RECAUDADO"]);
                    if ($a_recaudar) {
                        $porcentaje = $recaudado * 100 / $a_recaudar;
                        if ($porcentaje > 100) {
                            $porcentaje = 100;
                        }
                    }
                    // validacion de plazo de inversion
                    $datetime3 = strtotime($value["CAMPANIA_ESTIMADO_FIN"]);
                    $datetime4 = strtotime(date("Y/m/d"));
                    $datetime5 = date($value["FECHA_INVERSION"]);
                    //formateando la fecha texto
                    $fecha= $datetime5;
                    $date = new DateTime($fecha);
                    $date_form = $date->format('w-d-n-Y');
                    $diassemana = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
                    $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                    $datetime5_wri= $diassemana[$date->format('w')]." ".date($date->format('d'))." de ".$meses[$date->format('n')-1]. " del ".date($date->format('Y')) ;

                    $datetime7 = $value["FECHA_INVERSION_FIN"];
                    $fecha1= $datetime7;
                    $date1 = new DateTime($fecha1);
                    $date_form = $date1->format('w-d-n-Y');
                    $diassemana1 = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
                    $meses1 = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                    $datetime7_wri= $diassemana1[$date1->format('w')]." ".date($date1->format('d'))." de ".$meses1[$date1->format('n')-1]. " del ".date($date1->format('Y')) ;

                    $datetime6 = strtotime($value["FECHA_INVERSION_FIN"]);
                    $secs2 = $datetime6 - $datetime4;// == <seconds between the two times>
                    $days2 = $secs2 / 86400;
                    $days2 = number_format($days2,0);
                    $texto1 = "";
                    if($days2<=0){
                        $texto1 = "Tu periodo de inversion ha terminado";
                        
                    }else if($days2>0){
                        //$texto1 = "Tu inversion termina en ".$days2." días";
                        $texto1 = date("d/m/Y",strtotime($fecha))." - ".date("d/m/Y",strtotime($fecha1));  
                        $texto1 = $fecha. " - ".$fecha1." Faltan <b>".$days2. "</b>días para finalizar tu inversión.";                   
                    }                    
                    echo '  <div class="col-lg-4">
                                <div class="explore-projects-item explore-projects-item-custom" style="margin-bottom: 0px;">
                                    <div style="width: 100%; height: 48vh; background-image: url('.$global_public_repo . '/' . $value["IMAGEN_PRINCIPAL"].'); background-size: 150% 100%;" alt="explore-projects">
                                        
                                    </div>
                                    <!-- <div class="icon">
                                        <a ><i class="fa fa-heart"></i></a>
                                    </div> -->
                                    <div class="explore-projects-content explore-projects-content-custom">
                                        <div class="nombre-p">
                                            <a href="./proyecto/'.$value["PERMALINK"].'"><h3 class="tittle-p poppins-medium">'.$value["NOMBRE"].'</h3></a>
                                        </div>
                                        <div class="fecha-p d-flex ">
                                            <i class="icon-custom fa fa-clock-o"></i>
                                            <p class="poppins-light">
                                            '.$texto1.'
                                            </p>
                                        </div>
                                        <div class="inv-total">
                                            <span class="span-regular-num">$ '.$a_rec.'</span>
                                        </div>
                                        <div class="inv-total-t">
                                            <span class="poppins-light">Meta</span>
                                        </div>
                                        <div class="projects-range">
                                            <div class="projects-range-content projects-range-content-custom">
                                                <ul>
                                                    <li class="poppins-light">Monto conseguido</li>
                                                    <li class="poppins-medium">'.round($porcentaje).'%</li>
                                                </ul>
                                                <div class="progress my-2" style="background-color: #fff; height: 9px; border-radius: 0">
                                                    <div class="progress-bar" style="width: '.round($porcentaje).'%; background: #343433"  role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                }
                if(sizeof($proyectos) == 2){
                    echo '
                    <div class="col-lg-4">
                        <a href="#" class="d-flex justify-content-center"  style="margin-top: 100px;">
                            <div class="section-title-box text-center">
                                <span href="#" class="span-semi-bold">Ver Todos</span>
                            </div> 
                        </a>
                    </div>
                        ';
                }
                if(sizeof($proyectos) == 1){
                    echo '
                    <div class="col-lg-4">
                        <a href="#" class="d-flex justify-content-center"  style="margin-top: 100px;">
                            <div class="section-title-box text-center">
                                <span href="./panel-inversionista-propiedades-disponibles" class="span-semi-bold">Ver Todos</span>
                            </div> 
                        </a>
                    </div>
                    <div class="col-lg-4">
                    </div>
                        ';
                }
                ?>

            </div>
        </div>
                <a href="#" class="d-flex justify-content-center"  style="margin-top: 100px;">
                    <div class="section-title-box text-center">
                        <span href="./panel-inversionista-propiedades-disponibles" class="span-semi-bold">Ver Todos</span>
                    </div> 
                </a>
    </div>
</section>




</section>

<!--====== EXPLORE PART ENDS ======-->