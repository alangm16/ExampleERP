<?php
$permalink = @$_REQUEST["permalink"];
$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $permalink, false, $context);
$PROYECTO = json_decode($response, true)["data"];
$proyectoJ = json_encode($PROYECTO[0]);
echo "<script>let proyectoJ = $proyectoJ;</script>";
$datetime1 = strtotime($PROYECTO[0]['PLAZO_ESTIMADO']);
$datetime2 = strtotime(date("Y/m/d"));
$secs = $datetime1 - $datetime2; // == <seconds between the two times>
$days = $secs / 86400;

$imagenes2 = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/fotos/id/?id=' . $PROYECTO[0]["ID"], false, $context);
$imagenes2 = json_decode($imagenes2, true)["data"];
$nImagenes = count($imagenes2);

$id_proyecto = $PROYECTO[0]['ID'];
$get_data = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/secciones/?id_proyecto=' . $id_proyecto, false, $context);
$SECCIONES_PROYECTO = json_decode($get_data);

$get_archivos = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/all/archivos/?proyecto=' . $id_proyecto, false, $context);
$PROYECTO_ARCHIVOS = json_decode($get_archivos, true)["data"];

if ($logged_inversionista) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto_inversionista/?user=' . $logged_inversionista["ID"] . '&proyecto=' . $PROYECTO[0]['ID'], false, $context);
    $proye_inver = json_decode($response, true)["data"];
    //var_dump($proye_inver);
}
//PROYECTOS SIMILARES
$PROYECTOS_desarrollos = $SECCIONES["PRINCIPAL"]["desarrollos-proyectados"];
$PROYECTOS_content = [];
foreach ($PROYECTOS_desarrollos as $key => $proyec) {
    $response = file_get_contents($global_apiserver . '/public/crowfounding/proyecto/?permalink=' . $proyec, false, $context);
    array_push($PROYECTOS_content, json_decode($response, true)["data"][0]);
}
$imagenes =  json_decode(file_get_contents($global_apiserver . '/public/bienes-raices/producto/fotos/?producto=' . $PROPIEDAD_GEN["ID"], false, $context_post), true)["data"];

echo '<script>let capital ="' . $PROYECTO[0]['CAPITAL'] . '";</script>';
echo '<script>let deuda ="' . $PROYECTO[0]['DEUDA'] . '";</script>';
echo $logged_inversionista["ID"] ? '<script>let inversionista = ' . json_encode($logged_inversionista) . '</script>' : '<script>let inversionista = null </script>';
?>
<script src="<?= $ref_rel; ?>assets/js/vendor/modernizr-3.6.0.min.js"></script>
<script src="<?= $ref_rel; ?>assets/js/vendor/jquery-3.5.1.min.js"></script>
<script src="<?= $ref_rel; ?>assets/js/bootstrap.min.js"></script>
<script src="<?= $ref_rel; ?>assets/js/popper.min.js"></script>
<script>
    $(document).ready(function() {
        let heightImgMosaicoPrincipal = parseFloat($("#img-mosaico-principal").css("height"));
        let heightForMosaicos = parseFloat(heightImgMosaicoPrincipal / 2 - heightImgMosaicoPrincipal * 0.035);
        $(".div-img-mosaic").css("min-height", heightForMosaicos);
        $(".div-img-mosaic").css("max-height", heightForMosaicos);
        let imagesCounted = <?php echo count($imagenes2); ?>;
        imagesCounted -= 4;
        if (imagesCounted > 0) {
            $("#numImagenes").text("+ " + imagesCounted);
        }
        $('[tool-tip-toggle="tooltip-C"]').tooltip({
            placement: 'top'
        });
        $('[tool-tip-toggle="tooltip-D"]').tooltip({
            placement: 'bottom'
        });
        $(".popup-img").click(function() {
            $('#carouselExampleControls55').carousel(parseInt($(this).attr("data-key")));
            $('#exampleModal').modal("show");
        });

        $(window).resize(function() {
            let heightImgMosaicoPrincipal = parseFloat($("#img-mosaico-principal").css("height"));
            let heightForMosaicos = parseFloat(heightImgMosaicoPrincipal / 2 - heightImgMosaicoPrincipal * 0.035);
            $(".div-img-mosaic").css("min-height", heightForMosaicos);
            $(".div-img-mosaic").css("max-height", heightForMosaicos);
        });

        $('.img-mosaic img').each(function() {
            var currentElement = $(this);
            //alert(currentElement.attr("src"));
            if (currentElement.attr("src") == "error") {
                currentElement.parent().remove();
                currentElement.remove();
            }
        });

        var riesgo = 0;
        $(".indicador").eq(3 - riesgo).addClass("indicador-seleccionado");
    });
</script>
<?= $PROYECTO[0]['ID'] ? '<script>var id = "' . $PROYECTO[0]['ID'] . '";</script>' : '<script>var id= null </script>' ?>
<!--====== PROJECT DETAILS PART START ======-->

<style type="text/css">
    .zoom {
        transition: transform .3s;
    }

    .zoom:hover {
        transform: scale(1.1);
    }

    .popup-images {
        border-radius: 0em !important;
        -webkit-transition: all 0.6s ease;
        transition: all 0.6s ease;
    }

    .popup-images:hover {
        -webkit-filter: brightness(50%);
        filter: brightness(50%);
    }

    .modal-dialog .slick-track {
        width: 100% !important;
        height: 100% !important;
        /*max-width: 768px !important;*/
        max-height: 500px !important;
    }

    .button-carousel {
        background-color: rgba(0, 0, 0, 0.1);
    }

    .button-carousel:hover {
        background-color: rgba(0, 0, 0, 0.5);
    }

    #exampleModal {
        width: 100vw;
        height: 100vh;
    }

    .popup-img#lastImg {
        position: relative;
    }

    .popup-img#lastImg .text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        opacity: 0;
        transition: all 0.6s ease;
    }

    .popup-img#lastImg .text h1 {
        margin: 0;
        color: white;
    }

    .popup-img#lastImg:hover .text {
        opacity: 1;
    }

    .popup-img#lastImg:hover img {
        -webkit-filter: brightness(50%);
        filter: brightness(50%);
    }

    .fa-icons-proyecto {
        color: rgb(70);
        font-size: 100% !important;
        /*color: rgb(183,159,91);font-size: 100%!important;*/
    }

    .word-wrapper {
        word-wrap: break-word;
    }

    .newtittle {
        color: #B79F5B !important;
    }

    button.btn:focus,
    a.btn:focus {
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

    .iframe-rwd {
        position: relative;
        padding-bottom: 75%;
        height: 0;
        overflow: hidden;
    }

    .iframe-rwd iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100% !important;
        height: 100% !important;
    }

    .lista-blog-proyecto ul {
        list-style-type: disc;
    }

    .img-mosaic {
        object-fit: cover !important;
    }

    .project-details-content-min{
            display: none;
        }    

    @media(max-width: 575px) {
        .project-details-content-min{
            display: block;
        }
        .project-details-content-max{
            display: none;
        }
    }

    @media(max-width: 960px) {        
       .project-details-content-area .container .row .tab-btns ul li a{
        font-size: smaller !important;
        padding-left: 5px;
        padding-right: 5px;
        margin: 2px;
       }

       #btn-calc-retorno{
        font-size: small !important;
       }
    }


</style>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div id="carouselExampleControls55" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <center>
                        <div class="carousel-item active">
                            <img class="w-100" src="<?= $global_public_repo . '/' . $PROYECTO[0]["IMAGEN_PRINCIPAL"] ?>" alt="" style="object-fit: content; max-height: 500px !important;">
                        </div>
                        <?php
                        for ($c = 0; $c < count($imagenes2); $c++) {
                            // if($c-1)
                            echo '<div class="carousel-item" >'
                                . '<img class="w-100" src="' . $global_public_repo . '/' . 'foto_proyecto' . '/' . $imagenes2[$c]["IMAGEN"] . '" alt="" style="object-fit: content; max-height: 500px !important;">'
                                . '</div>';
                        }
                        ?>
                    </center>
                </div>
                <a class="carousel-control-prev button-carousel" href="#carouselExampleControls55" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="margin-top: 30vh !important;"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next button-carousel" href="#carouselExampleControls55" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="margin-top: 30vh !important;"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </div>
</div>




<section class="project-details-area pt-120" style="padding-bottom: 20px !important;">
    <div class="container" id="informacion-proyecto">
        <div id="r1" class="row">
            <div class="col-sm-12 col-lg-12">
                <div class="single-property-4">
                    <div class="container-fluid p1">
                        <div class="row">
                            <div class="col-sm-6 col-lg-6 p0">
                                <div class="row m0">
                                    <div class="col-lg-12 p0">
                                        <div class="popup-images" id="img-mosaico-principal">
                                            <a class="popup-img" data-key="0"><img style="aspect-ratio: 16/11; object-fit: cover;" class="img-rounded-mosaic" src="<?= $global_public_repo . '/' . $PROYECTO[0]["IMAGEN_PRINCIPAL"] ?>" alt=""></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="col-mosaico" class="col-sm-6 col-lg-6 p1 d-none d-lg-block">
                                <div class="row" style="height: 50%;">
                                    <div class="col-sm-6 col-lg-6 p0">
                                        <div class="popup-images h-100 div-img-mosaic" style="width: 100%;">
                                            <a class="popup-img  w-100  h-100 d-inline-block img-mosaic" data-key="1"><img class="h-100 w-100  d-inline-block img-mosaic" src="<?= $imagenes2[0]["IMAGEN"] != null && $imagenes2[0]["IMAGEN"] != '' ? $global_public_repo . '/foto_proyecto/' . $imagenes2[0]["IMAGEN"] : "error" ?>" alt=""></a>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-6 p0">
                                        <div class="popup-images h-100 div-img-mosaic" style="width: 100%;">
                                            <a class="popup-img  w-100  h-100 d-inline-block img-mosaic" data-key="2"><img class="h-100 w-100  d-inline-block img-mosaic" src="<?= $imagenes2[1]["IMAGEN"] != null && $imagenes2[1]["IMAGEN"] != '' ? $global_public_repo . '/foto_proyecto/' . $imagenes2[1]["IMAGEN"] : "error" ?>" alt=""></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="height: 50%;">
                                    <div class="col-sm-6 col-lg-6 p0 d-flex align-items-end">
                                        <div class="popup-images h-100 div-img-mosaic" style="width: 100%;">
                                            <a class="popup-img  w-100  h-100 d-inline-block img-mosaic" data-key="3"><img class="h-100 w-100  d-inline-block img-mosaic" src="<?= $imagenes2[2]["IMAGEN"] != null && $imagenes2[2]["IMAGEN"] != '' ? $global_public_repo . '/foto_proyecto/' . $imagenes2[2]["IMAGEN"] : "error" ?>" alt=""></a>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-6 p0 d-flex align-items-end">
                                        <div class="popup-images h-100 div-img-mosaic" style="width: 100%;">
                                            <a class="popup-img  w-100 h-100 d-inline-block img-mosaic" data-key="4" id="lastImg"><span class="text">
                                                    <h1 id="numImagenes"></h1>
                                                </span><img class="h-100 w-100  d-inline-block img-mosaic" src="<?= $imagenes2[3]["IMAGEN"] != null && $imagenes2[3]["IMAGEN"] != '' ? $global_public_repo . '/foto_proyecto/' . $imagenes2[3]["IMAGEN"] : "error" ?>" alt=""></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex">
            <div class="col-sm-7 col-lg-7">
                <div class="row">
                    <div class="mt-4">
                        <div itemprop="description" class=" text-justify">
                            <p class="poppins-light par-black"><?= $PROYECTO[0]['DESCRIPCION'] ?></p>
                            <p class="mt-3 poppins-light par-black"><?= $PROYECTO[0]['COMENTARIOS'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="project-details-content-min">

                    <div class="project-details-content">
                        <div class="details-btn item text-center" style="padding-bottom: 10px;">
                            <div class="center-element-within-div">
                                <span class="poppins-light" style="font-size: 1em; border-radius: 8px;">Inversión inmobiliaria</span>
                            </div>
                        </div>
                        <h2 class="center-element-within-div text-center poppins-bold-black" style="padding-bottom: 10px;"><?= $PROYECTO[0]['NOMBRE'] ?></h2>

                        <div class="project-details-item">
                            <div class="item text-center object-rounded">
                                <p class="newtittle poppins-light par-ne">$<?= number_format(trim(trim($PROYECTO[0]['CAPITAL_RECAUDADO'], 0), '.')) ?></p>
                                <span class="poppins-light spa-ne-black">Capital recaudado</span>
                            </div>
                            <div class="item text-center object-rounded">
                                <?php
                                $d1 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO']);
                                $d2 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO_FIN']);
                                $interval = $d2->diff($d1);
                                $numMeses = ($interval->y * 12) + $interval->m;
                                ?>
                                <p class="newtittle poppins-light par-ne"><?= $numMeses ?> meses</p>
                                <span class="poppins-light spa-ne-black" style="padding-right: 10px; padding-left: 10px;">Plazo estimado</span>
                            </div>
                            <div class="item text-center py-3 px-2 d-flex flex-column justify-content-center object-rounded">
                                <div class="d-flex justify-content-between">
                                    <p class="newtittle poppins-light par-ne">
                                        Capital:
                                        <!--i class="fa fa-info-circle" tool-tip-toggle="tooltip-C" data-original-title="Tasa bruta de retorno anual promedio estimado sobre el monto aportado. Es exclusiva para cada proyecto."></i-->
                                    </p>
                                    <span class="pt-0 poppins-light spa-ne-black"><?= $PROYECTO[0]['CAPITAL'] ?>%</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <p class="newtittle poppins-light par-ne">
                                        Deuda:
                                        <!--i class="fa fa-info-circle" tool-tip-toggle="tooltip-D" data-original-title="Tasa bruta anual de contraprestación sobre el saldo insoluto aplicada al monto aportado. Es exclusiva para cada proyecto."></i-->
                                    </p>
                                    <span class="pt-0 poppins-light spa-ne-black"><?= $PROYECTO[0]['DEUDA'] ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div class="my-3 object-rounded bg-white">
                            <div class="projects-range mx-2 px-3">
                                <div class="projects-range-content mx-2 px-3">
                                    <ul>
                                        <?php $porcentaje_monto = $PROYECTO[0]['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                        <li class="poppins-medium" style="color:#000!important;">Monto conseguido:</li>
                                        <li class="newtittle poppins-bold"><?= number_format($porcentaje_monto, 2) ?>%</li>
                                    </ul>
                                    <div class="progress" style="height: 9px; border-radius: 0; background-color: #B79F5B!important;">
                                        <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="projects-goal mb-5 pb-5 mx-2 px-3">
                                <span class="pull-right mr-4 poppins-light">Meta: <span class="pull-right newtittle poppins-bold">$<?= number_format($PROYECTO[0]['INVERSION_TOTAL'], 0, '.', ',') ?></span></span>
                            </div>
                        </div>
                        <div class="my-3 object-rounded bg-white">
                            <div class="project-details-item  flex-column align-items-center mt-4 py-4 px-3">
                                <h4 class="poppins-medium" style="font-weight: bolder; font-size: 18px; letter-spacing: 1px;">TIR Anual estimada:</h4>
                                <div class="d-flex flex-column flex-lg-row justify-content-between w-100 mt-3">
                                    <div class="tir-anual-estimado mb-4 mb-lg-0">
                                        <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['PESIMISTA'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                        <p class="text-tir poppins-light par-black par-ne">Conservador</p>
                                    </div>
                                    <div class="tir-anual-estimado mb-4 mb-lg-0">
                                        <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['BASE'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                        <p class="text-tir poppins-light par-black par-ne">Base</p>
                                    </div>
                                    <div class="tir-anual-estimado mb-4 mb-lg-0">
                                        <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['OPTIMISTA'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                        <p class="text-tir poppins-light par-black par-ne">Optimista</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        if ($PROYECTO[0]["PLAZO_ESTIMADO_FIN"] > date('Y-m-d')) {
                        ?>
                            <div class="project-btn mt-25">
                                <!--a class="main-btn" <?= $proye_inver ? 'href="../tablero-inversiones"' : '' ?> href="#"><?php if ($proye_inver) {
                                                                                                                                echo 'Ir a panel de inversión';
                                                                                                                            } else {
                                                                                                                                echo '¡Quiero fondear!';
                                                                                                                            } ?></a!-->
                                <a class="main-btn-rounded object-rounded center-element-within-div poppins-btn" style="color: #FFF!important; font-size: 1.2em!important; letter-spacing: 1px;" <?= $_SESSION["logged_in"] ? 'href="../panel-inversionista-propiedades-disponibles"' : 'href="../formulario"' ?>><?php echo $_SESSION["logged_in"] ? 'Ir a panel de inversión' : '¡Quiero fondear!'; ?></a>
                            </div>
                        <?php
                        }
                        ?>
                    </div>

                </div>

                <div class="center-element-within-div my-4">
                    <div class="col-sm-12 col-md-12 col-lg-12 text-center w-100 " style="word-wrap: break-word; font-size:2em!important;">
                        <!--i class="fa fa-line-chart fa-icons-proyecto" aria-hidden="true"></i--><span class="newtittle poppins-light spa-ne">&nbsp; TIR Anual Estimada &nbsp;</span><span class="text-dark poppins-light spa-ne"><?= $PROYECTO[0]['BASE'] ?>&nbsp;%</span>
                    </div>
                </div>
                <div class="container align-middle mt-4 ">
                    <div class="object-rounded col-12 bg-white px-3 py-2">
                        <div class="row">
                            <div class="mt-4">
                                <div itemprop="description" class=" text-justify">
                                    <p class="poppins-light par-ne-gold"><?= $PROYECTO[0]['DESCRIPCION'] ?></p>
                                    <p class="mt-3 poppins-light par-black"><?= $PROYECTO[0]['COMENTARIOS'] ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="center-element-within-div my-4">
                            <div class="col-sm-12 col-md-12 col-lg-12 text-center w-100" style="word-wrap: break-word; font-size:2em!important;">
                                <!--i class="fa fa-line-chart fa-icons-proyecto" aria-hidden="true"></i--><span class="newtittle poppins-light spa-ne" style="color: black !important;">&nbsp; TIR Anual Estimada &nbsp;</span><span class="text-dark poppins-light spa-ne"><?= $PROYECTO[0]['BASE'] ?>&nbsp;%</span>
                            </div>
                        </div>
                        <div class="container align-middle mt-4 w-100 d-none d-lg-none d-xl-block">
                            <div class="object-rounded center-element-within-div col-12 bg-white py-2">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12  pt-1 pb-2">
                                        <div class="row justify-content-center align-self-center w-100 pl-xl-4 pr-xl-4">
                                            <div class="col-sm-12 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="align-middle fa fa-file-text-o fa-icons-proyecto" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Instrumentos </span>
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-6 justify-content-center align-self-center w-50 word-wrapper">
                                                <div class="col-12 align-middle text-right word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px;">Co-inversión &nbsp;<!--i class="fa fa-info-circle fa-icons-proyecto" aria-hidden="true" tool-tip-toggle="tooltip-D" data-original-title="Tasa bruta anual de contraprestación sobre el saldo insoluto aplicada al monto aportado. Es exclusiva para cada proyecto."></i--></div>
                                                <div class="col-12 align-middle text-right word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px;"> Contrato de préstamo. &nbsp;<!--i class="fa fa-info-circle fa-icons-proyecto" aria-hidden="true" tool-tip-toggle="tooltip-C" data-original-title="Tasa bruta de retorno anual promedio estimado sobre el monto aportado. Es exclusiva para cada proyecto."></i--></div>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4">
                                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-clock-o fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Plazo estimado </span>
                                            </div>
                                            <div class="col-sm-6 col-md-6 col-lg-6 justify-content-center align-self-center text-right w-50 word-wrapper poppins-light div-ne-black">
                                                <?php
                                                $d1 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO']);
                                                $d2 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO_FIN']);
                                                $interval = $d2->diff($d1);
                                                $numMeses = ($interval->y * 12) + $interval->m;
                                                ?>
                                                <?= $numMeses ?> meses
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4">
                                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-handshake-o fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Pago de rendimientos </span>
                                            </div>
                                            <div class="col-sm-6 col-md-6 col-lg-6 justify-content-center align-self-center text-right w-50 word-wrapper poppins-light div-ne-black">
                                                Mensual o anual
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="object-rounded center-element-within-div col-12 bg-white px-3 py-2 mt-3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12  pt-1 pb-2">
                                        <div class="row justify-content-center align-self-center w-100 pl-4 pr-4">
                                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="align-middle fa fa-money fa-icons-proyecto" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Mínimo de inversión </span>
                                            </div>
                                            <div class="col-sm-6 col-md-6 col-lg-6 justify-content-center align-self-center w-50 word-wrapper">
                                                <div class="col-12 align-middle text-right word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px; padding-bottom: 10px;"> $50,000 </div>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4">
                                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-shield fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Respaldo de inversión </span>
                                            </div>
                                            <div class="col-sm-6 col-md-6 col-lg-6 justify-content-center align-self-center text-right w-50 word-wrapper poppins-light div-ne-black">
                                                Título accionario
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4">
                                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex align-self-center w-50 word-wrapper">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-search-plus fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Evaluación de riesgo</span>
                                            </div>
                                            <div class="col-sm-6 col-md-6 col-lg-6 justify-content-right align-self-center text-right w-50 word-wrapper">
                                                <span class="ml-1 indicador" style="background-color:#FF6E6E; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#FFF8A1; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#BDFF7B; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#169430; opacity: 0.4;"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--Inicia tir anual estimada movil-->
                        <div class="container align-middle mt-4 con-12 d-lg-block d-xl-none w-100 text-center">
                            <div class="object-rounded center-element-within-div col-12 bg-white py-2">
                                <div class="row">
                                    <div class="text-center w-100 pt-1 pb-2">
                                        <div class="row justify-content-center align-self-center w-100 pl-xl-4 pr-xl-4">
                                            <div class="align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="align-middle fa fa-file-text-o fa-icons-proyecto" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa text-center"> Instrumentos </span>                                                
                                            </div>
                                            <div class="justify-content-center align-self-center word-wrapper">
                                                <div class="col-12 align-middle text-center word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px;">Co-inversión &nbsp;<!--i class="fa fa-info-circle fa-icons-proyecto" aria-hidden="true" tool-tip-toggle="tooltip-D" data-original-title="Tasa bruta anual de contraprestación sobre el saldo insoluto aplicada al monto aportado. Es exclusiva para cada proyecto."></i--></div>
                                                <div class="col-12 align-middle text-center word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px;"> Contrato de préstamo. &nbsp;<!--i class="fa fa-info-circle fa-icons-proyecto" aria-hidden="true" tool-tip-toggle="tooltip-C" data-original-title="Tasa bruta de retorno anual promedio estimado sobre el monto aportado. Es exclusiva para cada proyecto."></i--></div>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4 d-block">
                                            <div class="d-flex align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-clock-o fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Plazo estimado </span>
                                            </div>
                                            <div class="justify-content-center align-self-center text-center w-100 word-wrapper poppins-light div-ne-black">
                                                <?php
                                                $d1 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO']);
                                                $d2 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO_FIN']);
                                                $interval = $d2->diff($d1);
                                                $numMeses = ($interval->y * 12) + $interval->m;
                                                ?>
                                                <?= $numMeses ?> meses
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4 d-block">
                                            <div class="d-flex align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-handshake-o fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Pago de rendimientos </span>
                                            </div>
                                            <div class="justify-content-center align-self-center text-center w-100 word-wrapper poppins-light div-ne-black">
                                                Mensual o anual
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="object-rounded center-element-within-div col-12 bg-white px-3 py-2 mt-3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12  pt-1 pb-2">
                                        <div class="row justify-content-center align-self-center w-100 pl-4 pr-4 d-block">
                                            <div class="d-flex align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="align-middle fa fa-money fa-icons-proyecto" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa text-center"> Mínimo de inversión </span>
                                            </div>
                                            <div class="justify-content-center align-self-center w-100 word-wrapper">
                                                <div class="col-12 align-middle text-center word-wrapper poppins-light div-ne-black" style="padding-right: 0px; padding-left: 0px; padding-bottom: 10px;"> $50,000 </div>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4 d-block">
                                            <div class=" d-flex align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-shield fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Respaldo de inversión </span>
                                            </div>
                                            <div class=" justify-content-center align-self-center text-center w-100 word-wrapper poppins-light div-ne-black">
                                                Título accionario
                                            </div>
                                        </div>
                                        <div class="row justify-content-center align-self-center  w-100 pl-4 pr-4 d-block">
                                            <div class=" d-flex align-self-center w-100 word-wrapper d-flex align-items-center justify-content-center text-center">
                                                <div style="width: 30px; align-items:center;display:flex;">
                                                    <i class="fa fa-search-plus fa-icons-proyecto" aria-hidden="true" style="margin:auto;"></i>
                                                </div>
                                                <span class="newtittle poppins-light spa-ne-espa"> Evaluación de riesgo</span>
                                            </div>
                                            <div class="justify-content-right align-self-center text-center w-100 word-wrapper">
                                                <span class="ml-1 indicador" style="background-color:#FF6E6E; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#FFF8A1; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#BDFF7B; opacity: 0.4;"></span>
                                                <span class="ml-1 indicador" style="background-color:#169430; opacity: 0.4;"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Termina tir anual estimada movil-->


                        <div class="container d-flex justify-content-center pb-110" style="margin-top: 100px;">
                            <button class="btn d-flex align-items-center justify-content-center object-rounded poppins-medium" style="background-color: #B79F5B;border: 1px solid rgb(183, 159, 92);font-size: 24px;border-radius: .125rem;color: #FFF;width: 90%;height: 56px;" @click="llamar_calculadora()" id="btn-calc-retorno">
                                <!--i class="fa fa-calculator"></i--> &nbsp;
                                Calcula tu retorno
                            </button>
                        </div>
                    </div>
                </div>
                <div class="project-details-content-area"> 
                    <div style="position: absolute;background-color: white;height: 100%;width: 102%;left: -15px;"></div>
                    <div class="container" id="noticias-proyecto" style="position: relative; z-index: 1;">
                        <div class="row justify-content-center">
                            <div class="">
                                <div class="tab-btns">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li role="presentation" class="nav-item">
                                            <a id="pills-6-tab" data-toggle="pill" href="#pills-6" role="tab" aria-controls="pills-6" aria-selected="false" class="rounded-tab nav-link poppins-btn active">Análisis</a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="pills-7-tab" data-toggle="pill" href="#pills-7" role="tab" aria-controls="pills-7" aria-selected="false" class="rounded-tab nav-link poppins-btn">Detalles</a>
                                        </li>
                                        <?php
                                        if ($PROYECTO[0]["PLAZO_ESTIMADO_FIN"] > date('Y-m-d')) {
                                        ?>
                                            <li class="nav-item" role="presentation">
                                                <a class="rounded-tab nav-link poppins-btn" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Avance de obra</a>
                                            </li>
                                        <?php
                                        }
                                        ?>
                                        <li role="presentation" class="nav-item">
                                            <a id="pills-5-tab" data-toggle="pill" href="#pills-5" role="tab" aria-controls="pills-5" aria-selected="false" class="rounded-tab nav-link poppins-btn">Calculadora</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                        <div class="project-details-content-top">
                                            <!-- <p><?= $PROYECTO[0]['DESCRIPCION'] ?></p> -->
                                            <div id="carouselExampleFade" class="project-details-thumb slide carousel-fade" data-ride="carousel">
                                                <div class="carousel-inner ">
                                                    <div class="carousel-item " v-for="foto in fotos">
                                                        <img :src="foto.IMAGEN ? '<?= $global_public_repo ?>/foto_proyecto/' + foto.IMAGEN : 'assets/images/sin-imagen.jpg'" class="d-block w-100" alt="...">
                                                    </div>
                                                    <div class="carousel-item active">
                                                        <img src="<?= $global_public_repo . '/' . $PROYECTO[0]["IMAGEN_PRINCIPAL"] ?>" alt="">
                                                    </div>
                                                </div>
                                                <p><?= $PROYECTO[0]['COMENTARIOS'] ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                        <div class="faq-accordion mt-70">
                                            <div class="accrodion-grp" data-wow-duration="1500ms" data-wow-delay="0ms" data-grp-name="faq-accrodion">
                                                <div class="accrodion active ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title">
                                                            <h4><span>1.</span> Is my campaign allowed on krowd?</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <p>There are many variations of passages the majority have The project team has begun turning their prototype into the final product suffered alteration in some fo injected humour, or randomised words believable.</p>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion  ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title">
                                                            <h4><span>2.</span> How to soft launch your campaign</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <p>There are many variations of passages the majority have The project team has begun turning their prototype into the final product suffered alteration in some fo injected humour, or randomised words believable.</p>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title">
                                                            <h4><span>3.</span> How to turn visitors into contributors</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <p>There are many variations of passages the majority have The project team has begun turning their prototype into the final product suffered alteration in some fo injected humour, or randomised words believable.</p>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title">
                                                            <h4><span>4.</span> How can i find my campaign?</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <p>There are many variations of passages the majority have The project team has begun turning their prototype into the final product suffered alteration in some fo injected humour, or randomised words believable.</p>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                        <div class="project-details-updates">
                                            <h3 class="title poppins-semi-bold" style="margin-top:1.5em;">Actualizaciones</h3>
                                            <div v-for="noticia in notigen">
                                                <div class="project-details-updates-top">
                                                    <div class="info-updates d-block d-sm-flex justify-content-between align-items-center">
                                                        <div class="info">
                                                            <h4 class="poppins-medium">{{noticia.TITULO}}<span class="ml-1 text-muted">@trece inversiones</span></h4>
                                                        </div>
                                                        <div class="update">
                                                            <span class="text-muted poppins-light">{{formatear_fecha(noticia.FECHA_CREACION)}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="project-details-updates-content">
                                                        <p class="poppins-light">{{noticia.DESCRIPCION}}</p>
                                                        <div class="project-updates-thumb mt-50">
                                                            <a class="test-popup-link" :href="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia"> <img :src="noticia.IMAGEN ? '<?= $global_public_repo ?>/' + noticia.IMAGEN : 'assets/images/sin-imagen.jpg'" alt="Imagen noticia" class="d-block mx-auto"></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab" class="tab-pane fade">
                                        <h3 class="comment-one__block-title poppins-semi-bold">Calcula tu retorno</h3>
                                        <div class="row" style="margin-top: 20px;">
                                            <div class="col-lg-6 d-flex align-items-center justify-content-center" style="border-width: 1px; border-style: solid none none; border-color: rgb(204, 204, 204); border-image: initial;">
                                                <div class="row" style="margin-bottom: 10px;">
                                                    <div class="col-lg-12 d-flex justify-content-center" style="margin-bottom: 10px; margin-top: 10px;">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0);">Tasas</span>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <span class="poppins-light" style="color: rgb(198, 36, 36);"><?= $PROYECTO[0]['CAPITAL'] ?>%</span>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <span class="poppins-light" style="color: rgb(198, 36, 36);"><?= $PROYECTO[0]['DEUDA'] ?>%</span>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <span class="poppins-light" style="font-size: 12px; color: rgb(0, 0, 0);">Capital</span>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <span class="poppins-light" style="font-size: 12px; color: rgb(0, 0, 0);">Deuda</span>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <input @change="calcularInversion()" type="radio" value="capital" v-model="tasa" class="form-control form-control-sm mt-2 mb-2">
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-6 d-flex justify-content-center">
                                                        <input @change="calcularInversion()" type="radio" value="deuda" v-model="tasa" class="form-control form-control-sm mt-2 mb-2">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 d-flex align-items-center" style="border-width: 1px; border-style: solid none none; border-color: rgb(204, 204, 204); border-image: initial;">
                                                <div class="row">
                                                    <div class="col-lg-12 d-flex justify-content-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0);margin-bottom: 10px;margin-top: 10px;">Monto a invertir</span>
                                                    </div>
                                                    <div class="col-lg-12 d-flex justify-content-center" style="margin-bottom: 10px;">
                                                        <input @change="calcularInversion()" type="number" v-model="cantidad_invertir" class="form-control" placeholder="Cantidad..." style="font-size: 12px;" onkeypress="return ((event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46)">
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">Inversión inicial =</span>
                                                    </div>
                                                    <div class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">{{cantidad_invertird}}</span>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">Ganancia ({{obtenerTasa()}}) =</span>
                                                    </div>
                                                    <div class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">{{ganancia}}</span>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-5 pr-0 d-flex align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">Total =</span>
                                                    </div>
                                                    <div class="col-lg-7 col-md-7 col-7 pl-0 d-flex justify-content-end align-items-center">
                                                        <span class="poppins-light" style="color: rgb(0, 0, 0); font-size: 12px;">{{totali}}</span>
                                                    </div>
                                                    <div v-if="mostrar" class="col-lg-12 d-flex justify-content-center" style="margin-top: 10px;">
                                                        <?php if ($logged_inversionista) { ?>
                                                            <button @click="notificarInversion()" class="btn d-flex align-items-center justify-content-center poppins-medium" style="background-color: rgb(183, 159, 92); font-size: 12px; color: white; width: 118px;">Invierte ahora</button>
                                                        <?php } else { ?>
                                                            <button @click="invierteAhora()" class="btn d-flex align-items-center justify-content-center poppins-medium" style="background-color: rgb(183, 159, 92); font-size: 12px; color: white; width: 118px;">Invierte ahora</button>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab" class="tab-pane fade active show" style="padding-top: 2rem;">
                                        <div class="d-flex align-items-top" style="padding-top: 1.5rem; padding-bottom: 1.5rem;">
                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                            <h3 class="poppins-semi-bold" style="font-size: 22px;">Indicadores Principales</h3>
                                        </div>
                                        <?php if ($SECCIONES_PROYECTO->indicadores_principales) { ?>
                                            <?php foreach ($SECCIONES_PROYECTO->indicadores_principales as $key => $seccion) : ?>
                                                <?php if ($seccion->TIPO == "texto") { ?>
                                                    <?php if ($key == 0) { ?>
                                                        <div class="lista-blog-proyecto">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } ?>
                                                <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                    <div>
                                                        <figure class="d-flex justify-content-center">
                                                            <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                        </figure>
                                                    </div>
                                                <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                    <div class="iframe-rwd">
                                                        <?php echo $seccion->VALUE; ?>
                                                    </div>
                                                <?php } ?>
                                            <?php endforeach; ?>
                                        <?php } ?>
                                        <div class="d-flex align-items-top" style="padding-top: 1.5rem; padding-bottom: 1.5rem;">
                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                            <h3 class="poppins-semi-bold" style="font-size: 22px;">Puntos atractivos</h3>
                                        </div>
                                        <?php if ($SECCIONES_PROYECTO->puntos_atractivos) { ?>
                                            <?php foreach ($SECCIONES_PROYECTO->puntos_atractivos as $key => $seccion) : ?>
                                                <?php if ($seccion->TIPO == "texto") { ?>
                                                    <?php if ($key == 0) { ?>
                                                        <div class="lista-blog-proyecto">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } ?>
                                                <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                    <div>
                                                        <figure class="d-flex justify-content-center">
                                                            <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                        </figure>
                                                    </div>
                                                <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                    <div class="iframe-rwd">
                                                        <?php echo $seccion->VALUE; ?>
                                                    </div>
                                                <?php } ?>
                                            <?php endforeach; ?>
                                        <?php } ?>
                                        <div class="d-flex align-items-top" style="padding-top: 1.5rem; padding-bottom: 1.5rem;">
                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                            <h3 class="poppins-semi-bold" style="font-size: 22px;">Resumen</h3>
                                        </div>
                                        <?php if ($SECCIONES_PROYECTO->resumen) { ?>
                                            <?php foreach ($SECCIONES_PROYECTO->resumen as $key => $seccion) : ?>
                                                <?php if ($seccion->TIPO == "texto") { ?>
                                                    <?php if ($key == 0) { ?>
                                                        <div class="lista-blog-proyecto">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                            <?php echo $seccion->VALUE; ?>
                                                        </div>
                                                    <?php } ?>
                                                <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                    <div>
                                                        <figure class="d-flex justify-content-center">
                                                            <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                        </figure>
                                                    </div>
                                                <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                    <div class="iframe-rwd">
                                                        <?php echo $seccion->VALUE; ?>
                                                    </div>
                                                <?php } ?>
                                            <?php endforeach; ?>
                                        <?php } ?>
                                    </div>
                                    <div id="pills-7" role="tabpanel" aria-labelledby="pills-7-tab" class="tab-pane fade">
                                        <div class="faq-accordion mt-70">
                                            <div class="accrodion-grp" data-wow-duration="1500ms" data-wow-delay="0ms" data-grp-name="faq-accrodion">
                                                <div class="accrodion">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title d-flex align-items-center">
                                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                                            <h4 class="poppins-medium sizeh4">Estructura de capital</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <?php if ($SECCIONES_PROYECTO->estructura_capital) { ?>
                                                                    <?php foreach ($SECCIONES_PROYECTO->estructura_capital as $key => $seccion) : ?>
                                                                        <?php if ($seccion->TIPO == "texto") { ?>
                                                                            <?php if ($key == 0) { ?>
                                                                                <div class="lista-blog-proyecto">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } else { ?>
                                                                                <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } ?>
                                                                        <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                                            <div>
                                                                                <figure class="d-flex justify-content-center">
                                                                                    <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                                                </figure>
                                                                            </div>
                                                                        <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                                            <div class="iframe-rwd">
                                                                                <?php echo $seccion->VALUE; ?>
                                                                            </div>
                                                                        <?php } ?>
                                                                    <?php endforeach; ?>
                                                                <?php } ?>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title d-flex align-items-center">
                                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                                            <h4 class="poppins-medium sizeh4">Ubicación</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <?php if ($SECCIONES_PROYECTO->ubicacion) { ?>
                                                                    <?php foreach ($SECCIONES_PROYECTO->ubicacion as $key => $seccion) : ?>
                                                                        <?php if ($seccion->TIPO == "texto") { ?>
                                                                            <?php if ($key == 0) { ?>
                                                                                <div class="lista-blog-proyecto">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } else { ?>
                                                                                <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } ?>
                                                                        <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                                            <div>
                                                                                <figure class="d-flex justify-content-center">
                                                                                    <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                                                </figure>
                                                                            </div>
                                                                        <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                                            <div class="iframe-rwd">
                                                                                <?php echo $seccion->VALUE; ?>
                                                                            </div>
                                                                        <?php } ?>
                                                                    <?php endforeach; ?>
                                                                <?php } ?>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title d-flex align-items-center">
                                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                                            <h4 class="poppins-medium sizeh4">Documentos del proyecto</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <?php if ($logged_inversionista) { ?>
                                                                    <?php if ($PROYECTO_ARCHIVOS) { ?>
                                                                        <table class="table table-borderless">
                                                                            <thead style="background-color: #B79F5B;">
                                                                                <tr>
                                                                                    <th colspan="2" style="text-align: center; color: #ffffff; font-size: 17px;">
                                                                                        Descarga los archivos del proyecto
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody style="background-color: #ffffff;">
                                                                                <?php foreach ($PROYECTO_ARCHIVOS as $key => $seccion) : ?>
                                                                                    <tr>
                                                                                        <td style="text-align: center;">
                                                                                            <?php echo $seccion["TITULO"]; ?>
                                                                                        </td>
                                                                                        <td style="text-align: center;">
                                                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" href="<?= $global_public_repo ?>/<?= $seccion["ARCHIVO"] ?>" download="<?= $seccion["TITULO"] ?>">
                                                                                                <i class="fa fa-download" aria-hidden="true" style="color: #B79F5B;"></i>
                                                                                            </a>
                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endforeach; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    <?php } ?>
                                                                <?php } else { ?>
                                                                    <div>
                                                                        <div class="d-flex justify-content-center" style="margin-bottom: 25px;">
                                                                            <img style="width: 4rem" src="<?= $ref_rel; ?>assets/images/iconLock.svg">
                                                                        </div>
                                                                        <div class="poppins-light div-ne-black" style="font-size: 20px; color: #000000; text-align: center; margin-bottom: 25px;">
                                                                            Contenido bloqueado
                                                                        </div>
                                                                        <?php if ($PROYECTO_ARCHIVOS) { ?>
                                                                            <?php foreach ($PROYECTO_ARCHIVOS as $key => $seccion) : ?>
                                                                                <div class="poppins-light" style="text-align: center;">
                                                                                    <?php echo $seccion["TITULO"]; ?>
                                                                                </div>
                                                                            <?php endforeach; ?>
                                                                        <?php } ?>
                                                                        <div class="poppins-light" style="text-align: center; margin-top: 10px; color: black;">
                                                                            Para visualizar esta información <a href="<?= $ref_rel; ?>login">Inicia sesión</a> o
                                                                        </div>
                                                                        <div class="d-flex justify-content-center" style="margin-top: 25px;">
                                                                            <a class="btn btn-lg poppins-btn" href="<?= $ref_rel; ?>formulario" style="background-color: #B79F5B; color: #ffffff;">
                                                                                Regístrate
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                <?php } ?>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                                <div class="accrodion ">
                                                    <div class="accrodion-inner">
                                                        <div class="accrodion-title d-flex align-items-center">
                                                            <i class="flaticon-checkmark" style="font-size: 24px; color: #b79f5b; margin-right: 5px;"></i>
                                                            <h4 class="poppins-medium sizeh4">Sobre el desarrollador</h4>
                                                        </div>
                                                        <div class="accrodion-content">
                                                            <div class="inner">
                                                                <?php if ($SECCIONES_PROYECTO->sobre_desarrollador) { ?>
                                                                    <?php foreach ($SECCIONES_PROYECTO->sobre_desarrollador as $key => $seccion) : ?>
                                                                        <?php if ($seccion->TIPO == "texto") { ?>
                                                                            <?php if ($key == 0) { ?>
                                                                                <div class="lista-blog-proyecto">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } else { ?>
                                                                                <div class="lista-blog-proyecto" style="margin-top:25px;">
                                                                                    <?php echo $seccion->VALUE; ?>
                                                                                </div>
                                                                            <?php } ?>
                                                                        <?php } else if ($seccion->TIPO == "imagen") { ?>
                                                                            <div>
                                                                                <figure class="d-flex justify-content-center">
                                                                                    <img src="<?= $global_public_repo ?>/<?= json_decode($seccion->VALUE)->imagen ?>">
                                                                                </figure>
                                                                            </div>
                                                                        <?php } else if ($seccion->TIPO == "mapa") { ?>
                                                                            <div class="iframe-rwd">
                                                                                <?php echo $seccion->VALUE; ?>
                                                                            </div>
                                                                        <?php } ?>
                                                                    <?php endforeach; ?>
                                                                <?php } ?>
                                                            </div><!-- /.inner -->
                                                        </div>
                                                    </div><!-- /.accrodion-inner -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-5 col-lg-5 project-details-content-max" style="position: sticky; top:20px; height: 680px;">
                <div class="project-details-content">
                    <div class="details-btn item text-center" style="padding-bottom: 10px;">
                        <div class="center-element-within-div">
                            <span class="poppins-light" style="font-size: 1em; border-radius: 8px;">Inversión inmobiliaria</span>
                        </div>
                    </div>
                    <h2 class="center-element-within-div text-center poppins-bold-black" style="padding-bottom: 10px;"><?= $PROYECTO[0]['NOMBRE'] ?></h2>

                    <div class="project-details-item">
                        <div class="item text-center object-rounded">
                            <p class="newtittle poppins-light par-ne">$<?= number_format(trim(trim($PROYECTO[0]['CAPITAL_RECAUDADO'], 0), '.')) ?></p>
                            <span class="poppins-light spa-ne-black">Capital recaudado</span>
                        </div>
                        <div class="item text-center object-rounded">
                            <?php
                            $d1 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO']);
                            $d2 = new DateTime($PROYECTO[0]['PLAZO_ESTIMADO_FIN']);
                            $interval = $d2->diff($d1);
                            $numMeses = ($interval->y * 12) + $interval->m;
                            ?>
                            <p class="newtittle poppins-light par-ne"><?= $numMeses ?> meses</p>
                            <span class="poppins-light spa-ne-black" style="padding-right: 10px; padding-left: 10px;">Plazo estimado</span>
                        </div>
                        <div class="item text-center py-3 px-2 d-flex flex-column justify-content-center object-rounded">
                            <div class="d-flex justify-content-between">
                                <p class="newtittle poppins-light par-ne">
                                    Capital:
                                    <!--i class="fa fa-info-circle" tool-tip-toggle="tooltip-C" data-original-title="Tasa bruta de retorno anual promedio estimado sobre el monto aportado. Es exclusiva para cada proyecto."></i-->
                                </p>
                                <span class="pt-0 poppins-light spa-ne-black"><?= $PROYECTO[0]['CAPITAL'] ?>%</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <p class="newtittle poppins-light par-ne">
                                    Deuda:
                                    <!--i class="fa fa-info-circle" tool-tip-toggle="tooltip-D" data-original-title="Tasa bruta anual de contraprestación sobre el saldo insoluto aplicada al monto aportado. Es exclusiva para cada proyecto."></i-->
                                </p>
                                <span class="pt-0 poppins-light spa-ne-black"><?= $PROYECTO[0]['DEUDA'] ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 object-rounded bg-white">
                        <div class="projects-range mx-2 px-3">
                            <div class="projects-range-content mx-2 px-3">
                                <ul>
                                    <?php $porcentaje_monto = $PROYECTO[0]['MONTO_CONSEGUIDO_PORCETAJE'] ?>
                                    <li class="poppins-medium" style="color:#000!important;">Monto conseguido:</li>
                                    <li class="newtittle poppins-bold"><?= number_format($porcentaje_monto, 2) ?>%</li>
                                </ul>
                                <div class="progress" style="height: 9px; border-radius: 0; background-color: #B79F5B!important;">
                                    <div class="progress-bar" style="width: <?= $porcentaje_monto ?>%; background: #343433" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="projects-goal mb-5 pb-5 mx-2 px-3">
                            <span class="pull-right mr-4 poppins-light">Meta: <span class="pull-right newtittle poppins-bold">$<?= number_format($PROYECTO[0]['INVERSION_TOTAL'], 0, '.', ',') ?></span></span>
                        </div>
                    </div>
                    <div class="my-3 object-rounded bg-white">
                        <div class="project-details-item  flex-column align-items-center mt-4 py-4 px-3">
                            <h4 class="poppins-medium" style="font-weight: bolder; font-size: 18px; letter-spacing: 1px;">TIR Anual estimada:</h4>
                            <div class="d-flex flex-column flex-lg-row justify-content-between w-100 mt-3">
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['PESIMISTA'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                    <p class="text-tir poppins-light par-black par-ne">Conservador</p>
                                </div>
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['BASE'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                    <p class="text-tir poppins-light par-black par-ne">Base</p>
                                </div>
                                <div class="tir-anual-estimado mb-4 mb-lg-0">
                                    <p class="percentage-tir poppins-medium"><?= $PROYECTO[0]['OPTIMISTA'] ?><span style="font-size: 18px; font-weight: lighter; margin-left: 2px;">%</span></p>
                                    <p class="text-tir poppins-light par-black par-ne">Optimista</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if ($PROYECTO[0]["PLAZO_ESTIMADO_FIN"] > date('Y-m-d')) {
                    ?>
                        <div class="project-btn mt-25">
                            <!--a class="main-btn" <?= $proye_inver ? 'href="../tablero-inversiones"' : '' ?> href="#"><?php if ($proye_inver) {
                                                                                                                            echo 'Ir a panel de inversión';
                                                                                                                        } else {
                                                                                                                            echo '¡Quiero fondear!';
                                                                                                                        } ?></a!-->
                            <a class="main-btn-rounded object-rounded center-element-within-div poppins-btn" style="color: #FFF!important; font-size: 1.2em!important; letter-spacing: 1px;" <?= $_SESSION["logged_in"] ? 'href="../panel-inversionista-propiedades-disponibles"' : 'href="../formulario"' ?>><?php echo $_SESSION["logged_in"] ? 'Ir a panel de inversión' : '¡Quiero fondear!'; ?></a>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="explore-projects-3-area explore-projects-3-area-ajuste" style="background-color: #f7f7f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-title text-center seccion-tittle-desarrollos">
                    <h2 class="title explore-tittle poppins-bold">Proyectos similares</h2>
                    <span class="poppins-light">Negocios que puedes financiar</span>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center padding-custom-carrusel">
            <div class="row explore-project-2-active-alt">
                <?php foreach ($PROYECTOS_content as $key => $proyecto) : ?>
                    <div class="col-lg-4">
                        <div class="explore-projects-item explore-projects-item-custom" style="margin-bottom: 0px;">
                            <div style="width: 100%; height: 48vh;  background-image: url(<?= $global_public_repo . '/' . $proyecto['IMAGEN_PRINCIPAL'] ?>); background-size: 150% 100%;">

                            </div>
                            <!-- <div class="icon">
                                <a ><i class="fa fa-heart"></i></a>
                            </div> -->
                            <div class="explore-projects-content explore-projects-content-custom">
                                <div class="nombre-p">
                                    <a href="./proyecto/<?= $proyecto['PERMALINK'] ?>">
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
                                            Fondeo termina en <a style="font-weight:bold"><?= $interval->days; ?></a> días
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
        <div class="d-flex justify-content-center pt-4">
            <a class="btn-round-p poppins-btn-large" href="./panel-inversionista-propiedades-disponibles">Ver todos</a>
        </div>
    </div>
</section>

<!--====== EXPLORE PROJECTS PART ENDS ======-->