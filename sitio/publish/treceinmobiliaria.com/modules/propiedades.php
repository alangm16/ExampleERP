<!-- Esta propidad -->
<?php
if (!isset($_GET["permalink"]) || $_GET["permalink"] == "") {
    echo '<script type="text/javascript">window.history.back();</script>';
}
$data = array(
    "permalink" => $_GET['permalink'],
);
$PROPIEDAD = get_bienes_propiedad($token, $data['permalink']);
$PROPIEDAD_GEN = $PROPIEDAD["DATOS_GENERALES_PRODUCTO"];
$PROPIEDAD_AD = $PROPIEDAD["DATOS_ADICIONALES_PRODUCTO"];
$PROPIEDAD_IMG = $PROPIEDAD["FOTOS_PRODUCTO"];
$IMG_COUNT = count($PROPIEDAD_IMG);

$PROPIEDADES_I = file_get_contents($global_apiserver . '/public/bienes-raices/propiedades/recientes/', false, $context_post);
$PROPIEDADES_I = json_decode($PROPIEDADES_I, true)["data"];
// var_dump($PROPIEDADES_I);
$TOTAL_ARTICULOS = array();
foreach ($PROPIEDADES_I as $key => $value) {
    array_push($TOTAL_ARTICULOS, get_bienes_propiedad($token, $value["PERMALINK"]));
}
?>
<?php

$videoURL = $PROPIEDAD_AD["video-vivienda"]["VALOR"];
$convertedURL = str_replace("watch?v=", "embed/", $videoURL);

?>


<!-- Wrapper -->
<style>
    #myImg {
        cursor: pointer;
        transition: 0.3s;
    }

    #myImg:hover {
        opacity: 0.7;
    }

    #exampleModalCenter {
        padding-top: 100px;

    }

    #exampleModalCenter2 {
        padding-top: 100px;

    }

    #exampleModalCenter3 {
        padding-top: 100px;

    }

    #exampleModalCenter4 {
        padding-top: 100px;

    }

    #exampleModalCenter5 {
        padding-top: 100px;

    }

    /* The Close Button */
    .close {
        position: absolute;
        right: 35px;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
    }

    .close:hover,
    .close:focus {
        color: #bbb;
        text-decoration: none;
        cursor: pointer;
    }

    /* 100% Image Width on Smaller Screens */
    @media only screen and (max-width: 600px) {
        .modal-content {
            width: 75%;
        }
    }

    .price {
        display: flex;
        align-items: center;
    }

    .property>iframe {
        width: 100%;
    }

    .contact-map>iframe {
        width: 100%;
    }

    .section-mobile {
        max-height: 500px !important;
    }

    .photo-mobile {
        max-height: 250px !important;
    }

    .photo-fix {
        height: 250px !important;
    }

    @media only screen and (max-width: 600px) {
        .section-mobile {
            max-width: 50% !important;
            max-height: 150px !important;
        }

        .photo-mobile {
            max-width: 50% !important;
            max-height: 75px !important;
        }

        .photo-fix {
            height: 75px !important;
        }
    }

    @media only screen and (max-width: 1600px) {
        img.img-tamano {


            max-height: 400px !important;
        }

        div.modal-content {
            max-width: 750px !important;
        }

    }

    @media only screen and (min-width: 1601px) {
        img.img-tamano {
            max-width: 1100px !important;
            max-height: 710px !important;
        }

        div.modal-content {
            max-width: 1140px !important;
        }
    }

    .imagenes-individuales {
        object-fit: cover !important;
    }

    .carousel-item{
        transition: all .5s !important;
        transition-duration: .5s !important;
    }

    .carousel-movil{
        margin:  120px 10px 10px 10px;                
    }

    .rounded{
        border-radius: 10px !important;
    }
    /* increase image size by clicking in carrusel */
    .modal-dialog-click{
      margin-top: -190px;
      padding-top: 0px;
      width: 100vw !important;
      min-width: 100vw !important;
      min-height: 100vw !important;
      height: 100vw !important;
      margin-left: 0;
    }
    .modal-img-click{
      width: 99%;
      height: 40%;
    }
    .modal-img-click img{
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
      @media screen and (min-width: 1100px) {
        .modal-dialog-click{
        margin-top: -200px;
      }
      .modal-img-click{
        width: 85%;
        height: 70vh;
      }
    }
      @media screen and (max-width: 1000px) {
        .modal-dialog-click{
        margin-top: -100px;
      }
      .modal-img-click{
        width: 98%;
        height: 70vh;
      }
    }
      @media screen and (max-width: 870px) {
        .modal-dialog-click{
        margin-top: -100px;
      }
      .modal-img-click{
        width: 98%;
        height: 50%;
      }
    }
      @media screen and (max-width: 800px) {
        .modal-dialog-click{
        margin-top: 0px;
      }
      .modal-img-click{
        width: 98%;
        height: 50%;
      }
    }
      @media screen and (max-width: 630px) {
        .modal-dialog-click{
        margin-top: 10px;
      }
      .modal-img-click{
        width: 98%;
        height: 60%;
      }
    }
      @media screen and (max-width: 500px) {
      .modal-dialog-click{
        margin-top: 120px;
      }
      .modal-img-click{
      width: 98%;
      height: 75%;
    }
    }
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 3.5rem);
    }

    .modal-content {
        width: 100%;
        padding: 1rem;
        margin: 0 auto;
    }
</style>
<?php if ($_REQUEST["view"] == "propiedades") : ?>
    <title><?php echo 'Trece Inmobiliaria - ' . $PROPIEDAD_GEN["NOMBRE"]; ?></title>
    <meta name="description" content="<?php echo $PROPIEDAD_GEN["DESCRIPCION"]; ?>">
    <meta name="keywords" content="casas en venta en veracruz, inmobiliaria veracruz, inmobiliarias en veracruz, casas venta, casas renta, casas en boca del río, casas en riviera veracruzana">
    <meta name="author" content="" />
    <meta name="date" content="" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="<?php echo $PROPIEDAD_GEN["NOMBRE"]; ?>" />
    <meta property="og:description" content="<?php echo $PROPIEDAD_GEN["DESCRIPCION"]; ?>" />
    <meta property="og:image" content="<?php echo $global_public_repo . '/' . $PROPIEDAD_GEN["IMAGEN"]; ?>" />
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER[HTTP_HOST] . $_SERVER[REQUEST_URI]; ?>" />
    <meta property="og:site_name" content="Trece Inmobiliaria" />
<?php endif; ?>
<div id="wrapper" class="inner-pages sin-1 homepage-4 hd-white">

    <!-- Modal -->
    <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-content" style=" background-color: #EFF2FB !important">
                    <div class="modal-header" style="justify-content:center;">
                        <h5 class="modal-title" id="exampleModalLongTitle">Galeria de Imagenes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style=" weight: 75% !important; display:flex; align-content: center; justify-content:center; ">

                        <div id="carouselExampleControls" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <center> <img class="img-tamano" style="object-fit:contain;" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[0]["IMAGEN"]; ?>" alt="First slide"></center>
                                </div>
                                <?php
                                for ($i = 1; $i < $IMG_COUNT; $i++) {
                                    echo '
                        <div class="carousel-item">
                        <center> <img class="img-tamano" style="object-fit:contain;" src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" alt="Second slide" ></center> 
                        </div>                  
                        ';
                                }
                                ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal2 -->
    <!-- <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-content" style=" background-color: #EFF2FB !important">
                    <div class="modal-header" style="justify-content:center;">
                        <h5 class="modal-title" id="exampleModalLongTitle">Galeria de Imagenes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style=" weight: 75% !important; display:flex; align-content: center; justify-content:center; ">

                        <div id="carouselExampleControls2" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <center> <img class="img-tamano" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[1]["IMAGEN"]; ?>" alt="First slide"></center>
                                </div>
                                <?php
                                for ($i = 0; $i < $IMG_COUNT; $i++) {
                                  if($i != 1) echo '
                                  <div class="carousel-item">
                                    <center> <img class="img-tamano" src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" alt="Second slide" ></center> 
                        </div>';
                                }
                                ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls2" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls2" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal3 -->
    <!-- <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade" id="exampleModalCenter3" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-content" style=" background-color: #EFF2FB !important">
                    <div class="modal-header" style="justify-content:center;">
                        <h5 class="modal-title" id="exampleModalLongTitle">Galeria de Imagenes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style=" weight: 75% !important; display:flex; align-content: center; justify-content:center; ">

                        <div id="carouselExampleControls3" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <center> <img class="img-tamano" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[2]["IMAGEN"]; ?>" alt="First slide"></center>
                                </div>
                                <?php
                                for ($i = 0; $i < $IMG_COUNT; $i++) {
                                  if($i != 2) echo '
                        <div class="carousel-item">
                        <center> <img class="img-tamano" src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" alt="Second slide" ></center> 
                        </div>                  
                        ';
                                }
                                ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls3" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls3" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal4 -->
    <!-- <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade" id="exampleModalCenter4" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-content" style=" background-color: #EFF2FB !important">
                    <div class="modal-header" style="justify-content:center;">
                        <h5 class="modal-title" id="exampleModalLongTitle">Galeria de Imagenes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style=" weight: 75% !important; display:flex; align-content: center; justify-content:center; ">

                        <div id="carouselExampleControls4" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <center> <img class="img-tamano" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[3]["IMAGEN"]; ?>" alt="First slide"></center>
                                </div>
                                <?php
                                for ($i = 0; $i < $IMG_COUNT; $i++) {
                                  if($i != 3) echo '
                        <div class="carousel-item">
                        <center> <img class="img-tamano" src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" alt="Second slide" ></center> 
                        </div>                  
                        ';
                                }
                                ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls4" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls4" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal5 -->
    <!-- <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade" id="exampleModalCenter5" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-content" style=" background-color: #EFF2FB !important">
                    <div class="modal-header" style="justify-content:center;">
                        <h5 class="modal-title" id="exampleModalLongTitle">Galeria de Imagenes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style=" weight: 75% !important; display:flex; align-content: center; justify-content:center; ">

                        <div id="carouselExampleControls5" class="carousel slide" data-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <center> <img class="img-tamano" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[4]["IMAGEN"]; ?>" alt="First slide"></center>
                                </div>
                                <?php
                                for ($i = 0; $i < $IMG_COUNT; $i++) {
                                  if($i != 4) echo '
                        <div class="carousel-item">
                        <center> <img class="img-tamano" src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" alt="Second slide" ></center> 
                        </div>                  
                        ';
                                }
                                ?>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleControls5" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleControls5" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal Mostrar imágen más grande - Carrusel móvil -->
    <!--?php
    for ($i = 0; $i < $IMG_COUNT; $i++) {
      ?>
      <div style=" display:flex; align-content: center; justify-content:center">
        <div class="modal fade modal-click" id="modalCarruselMovil<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="false" style="overflow-x:scroll; overflow-y:hidden; diplay:flex">
            <div class="modal-dialog modal-dialog-click modal-xl" role="document" style="display:flex; justify-content:center; align-items:center;">
                <div class="modal-img-click" style=" background-color: #EFF2FB !important">
                <img class="d-block w-100 img-fluid imagenes-individuales rounded" src="<?php echo $global_public_repo; ?>/foto_producto/<?php echo$PROPIEDAD_IMG[$i]["IMAGEN"]?>" alt="..." oncontextmenu="return true;">
                </div>
            </div>
        </div>
    </div-->

    <!--?php
    }
    ? -->

    <?php
        for ($i = 0; $i < $IMG_COUNT; $i++)
        {
    ?>

            <div class="modal fade" id="modalCarruselMovil<?php echo $i; ?>" tabindex="-1" aria-labelledby="modalCarruselLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background:none;">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img class="d-block w-100" src="<?php echo $global_public_repo; ?>/foto_producto/<?php echo$PROPIEDAD_IMG[$i]["IMAGEN"]?>" alt="..." oncontextmenu="return true;">
                        </div>
                    </div>
                </div>
                </div>
            </div>
            </div>

    <?php
        }
    ?>
    <!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>


    <div class="single-property-4">

        <div class="container-fluid p1 d-none d-xl-block">
            <div class="row" style="max-height: 600px!important;">
                <div class="col-sm-6 col-lg-6 p0 section-mobile" style="margin-top:104px;">
                    <div class="row m0" style="height: 100%;">
                        <div class="col-lg-12 p0" style="height: 100%;">
                            <div class="popup-images" style="height: 100%;">
                                <img id="myImg" class="img-fluid w100 imagenes-individuales" data-toggle="modal" data-target="#exampleModalCenter" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[0]["IMAGEN"]; ?>" style="height: 100% !important">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-sm-6 col-lg-6 p1 section-mobile" style="margin-top:104px;">
                    <div class="row">

                        <div class="col-sm-6 col-lg-6 p0 photo-mobile">
                            <div class="row m0">
                                <div class="col-lg-12 p0">
                                    <div class="popup-images">
                                        <img id="myImg" class="img-fluid w100 photo-fix imagenes-individuales" data-toggle="modal" data-target="#exampleModalCenter" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[1]["IMAGEN"]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-6 p0 photo-mobile">
                            <div class="row m0">
                                <div class="col-lg-12 p0">
                                    <div class="popup-images">
                                        <img id="myImg" class="img-fluid w100 photo-fix imagenes-individuales" data-toggle="modal" data-target="#exampleModalCenter" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[2]["IMAGEN"]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-6 p0 photo-mobile">
                            <div class="row m0">
                                <div class="col-lg-12 p0">
                                    <div class="popup-images">
                                        <img id="myImg" class="img-fluid w100 photo-fix imagenes-individuales" data-toggle="modal" data-target="#exampleModalCenter" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[3]["IMAGEN"]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-6 p0 photo-mobile">
                            <div class="row m0">
                                <div class="col-lg-12 p0">
                                    <div class="popup-images">
                                        <img id="myImg" class="img-fluid w100 photo-fix imagenes-individuales" data-toggle="modal" data-target="#exampleModalCenter" src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[4]["IMAGEN"]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!-- DISPOSITIVOS-PEQUEÑOS -->
        <div class="d-lg-block d-xl-none carousel-movil">

            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                  <?php
                    for ($i = 0; $i < $IMG_COUNT; $i++) {
                      if($i == 0) echo '
                        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>';
                      if($i>0) echo '
                        <li data-target="#carouselExampleIndicators" data-slide-to="'.$i.'"></li>';
                    }
                  ?>
                  <!-- <li data-target="#carouselExampleIndicators" data-slide-to="4"></li> -->
                </ol>
                <div class="carousel-inner">
                  <?php
                    for ($i = 0; $i < $IMG_COUNT; $i++) {
                      if($i == 0) echo '
                        <div class="carousel-item active">
                        <img src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" class="d-block w-100 img-fluid imagenes-individuales rounded" alt="..." data-toggle="modal" data-target="#modalCarruselMovil'.$i.'">
                        </div>';
                      if($i>0) echo '
                        <div class="carousel-item">
                        <img src="' . $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[$i]["IMAGEN"] . '" class="d-block w-100 img-fluid imagenes-individuales rounded" alt="..." data-toggle="modal" data-target="#modalCarruselMovil'.$i.'">
                        </div>';
                    }
                  ?>
                    <!-- <div class="carousel-item active">
                        <img src="<?= $global_public_repo . '/foto_producto' . '/' . $PROPIEDAD_IMG[0]["IMAGEN"]; ?>" class="d-block w-100 img-fluid imagenes-individuales rounded" alt="...">
                    </div>  -->
                </div>
                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
            
        </div>

    </div>
    <!-- END SECTION HEADINGS -->


    <!-- START SECTION PROPERTIES LISTING -->
    <section class="single-proper blog details">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 blog-pots">
                    <div class="row">
                        <div class="col-md-12">
                            <section class="headings-2 pt-0">
                                <div class="pro-wrapper">
                                    <div class="detail-wrapper-body">
                                        <div class="listing-title-bar">
                                            <h3 style="text-transform: none!important;"><?php echo $PROPIEDAD_GEN["NOMBRE"]; ?><!-- <span class="mrg-l-5 category-tag"><?php echo $PROPIEDAD_GEN["CATEGORIA"]; ?></span> -->
                                                <!-- <?php if ($PROPIEDAD_GEN["CATEGORIA_2"] != NULL) : ?>
                                            <span class="mrg-l-5 category-tag"><?php echo $PROPIEDAD_GEN["CATEGORIA_2"]; ?></span>
                                            <?php endif; ?> -->
                                            </h3>
                                            <div class="mt-0">
                                                <a href="#listing-location" class="listing-address">
                                                    <p style="margin-bottom: .5rem;"><?php echo $PROPIEDAD_AD["terreno"]["VALOR"]; ?> / m2</p>
                                                </a>
                                            </div>
                                            <div class="mt-0">
                                                <a href="#listing-location" class="listing-address">
                                                    <i class="fa fa-map-marker pr-2 ti-location-pin mrg-r-5"></i><?php echo $PROPIEDAD_AD["direccion-vivienda"]["VALOR"]; ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single detail-wrapper mr-2">
                                        <div class="detail-wrapper-body">
                                            <div class="listing-title-bar">
                                                <!-- <h4>$<?php echo $PROPIEDAD_GEN["PRECIO"]; ?></h4> -->
                                                <!-- <div class="mt-0">
                                                    <a href="#listing-location" class="listing-address">
                                                        <p><?php echo $PROPIEDAD_AD["terreno"]["VALOR"]; ?> / m2</p>
                                                    </a>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between" style="padding-top: 10px;">
                                    <span class="mrg-l-5 category-tag" style="margin-left: 0px; font-weight: 600;"><?php echo $PROPIEDAD_GEN["CATEGORIA"]; ?></span>
                                    <h4 style="color: #B79F5B;">$<?php echo $PROPIEDAD_GEN["PRECIO"]; ?></h4>
                                </div>
                                <?php if ($PROPIEDAD_GEN["CATEGORIA_2"] != NULL) : ?>
                                    <div class="d-flex justify-content-between" style="padding-top: 10px;">
                                        <span class="mrg-l-5 category-tag" style="margin-left: 0px; font-weight: 600;"><?php echo $PROPIEDAD_GEN["CATEGORIA_2"]; ?></span>
                                        <h4 style="color: #B79F5B;">$<?php echo $PROPIEDAD_GEN["PRECIO_2"]; ?></h4>
                                    </div>
                                <?php endif; ?>
                            </section>
                            <!-- Star Description -->
                            <div class="blog-info details mb-30">
                                <h5 class="mb-4" style="text-transform: none!important;">Descripción</h5>
                                <p class="mb-3"><?php echo $PROPIEDAD_GEN["DESCRIPCION"]; ?></p>

                            </div>
                            <!-- End Description -->
                        </div>
                    </div>
                    <!-- Star Property Details -->
                    <div class="single homes-content details mb-30">
                        <!-- title -->
                        <h5 class="mb-4" style="text-transform: none!important;">Detalles de la propiedad</h5>
                        <ul class="homes-list clearfix">
                            <li>
                                <span class="font-weight-bold mr-1">ID de la propiedad:</span>
                                <span class="det"><?php echo $PROPIEDAD_GEN["ID"]; ?></span>
                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Tipo de propiedad:</span>
                                <span class="det"><?php echo $PROPIEDAD_AD["tipo-inmueble"]["VALOR"]; ?></span>
                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Estatus de la propiedad:</span>
                                <span class="det"><?php echo $PROPIEDAD_GEN["CATEGORIA"]; ?></span>
                                <?php if ($PROPIEDAD_GEN["CATEGORIA_2"] != NULL) : ?>
                                    <span class="det">,</span>
                                    <span class="det"><?php echo $PROPIEDAD_GEN["CATEGORIA_2"]; ?></span>
                                <?php endif; ?>



                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Precio:</span>
                                <span class="det">$<?php echo $PROPIEDAD_GEN["PRECIO"]; ?></span>
                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Cuartos:</span>
                                <span class="det"><?php echo $PROPIEDAD_AD["dormitorios"]["VALOR"]; ?></span>
                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Baños:</span>
                                <span class="det"><?php echo $PROPIEDAD_AD["baños"]["VALOR"]; ?></span>
                            </li>
                            <li>
                                <span class="font-weight-bold mr-1">Garages:</span>
                                <span class="det"><?php echo $PROPIEDAD_AD["estacionamientos"]["VALOR"]; ?></span>
                            </li>
                        </ul>

                        <!-- Espacios -->

                        <h5 class="mb-4 mt-4" style="text-transform: none!important;">Espacios</h5>
                        <ul class="homes-list clearfix">
                            <?php foreach (json_decode($PROPIEDAD_AD["espacios"]["VALOR"], true) as $propiedad_LIST) : ?>
                                <li>
                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                    <span><?= $propiedad_LIST["VALOR"] ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <!-- Servicios -->

                        <h5 class="mt-5" style="text-transform: none!important;">Servicios</h5>
                        <ul class="homes-list clearfix">
                            <?php foreach (json_decode($PROPIEDAD_AD["servicios"]["VALOR"], true) as $propiedad_LIST) : ?>
                                <li>
                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                    <span><?= $propiedad_LIST["VALOR"] ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <!-- Adicionales -->

                        <h5 class="mb-4 mt-4" style="text-transform: none!important;">Adicionales</h5>
                        <ul class="homes-list clearfix">
                            <?php foreach (json_decode($PROPIEDAD_AD["adicionales"]["VALOR"], true) as $propiedad_LIST) : ?>
                                <li>
                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                    <span><?= $propiedad_LIST["VALOR"] ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="floor-plan property wprt-image-video w50 pro">
                        <h5 style="text-transform: none!important;">Planos de planta</h5>
                        <img src="<?= $global_public_repo . '/' . $PROPIEDAD_AD["imagen"]["VALOR"] ?>" alt="">
                    </div>

                    <div class="property wprt-image-video w50 pro vid-si2" style="text-align:center">

                        <h5 style="text-align:left;text-transform: none!important;">Video de la propiedad</h5>
                        <script async defer src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2"></script>
                        <?php
                        if (strpos($PROPIEDAD_AD["video-vivienda"]["VALOR"], 'facebook') !== false) {
                            echo '<div class="fb-video" data-href="' . $PROPIEDAD_AD["video-vivienda"]["VALOR"] . '" data-width="300" data-show-captions="false">';
                            echo '</div>';
                        } else {
                            echo $PROPIEDAD_AD["video-vivienda"]["VALOR"];
                        }
                        ?>
                    </div>
                    <div class="property-location map">
                        <h5 style="text-transform: none!important;">Locación</h5>
                        <div class="divider-fade"></div>
                        <div class="contact-map" style="height: auto;">
                            <?php echo $PROPIEDAD_AD["mapa"]["VALOR"] ?>
                        </div>
                    </div>

                </div>
                <aside class="col-lg-4 col-md-12 car">
                    <div class="single widget">

                        <!-- end author-verified-badge -->
                        <div class="sidebar">
                            <div class="widget-boxed mt-33 mt-5">
                                <div class="widget-boxed-header">
                                    <h4>Información del agente</h4>
                                </div>
                                <div class="widget-boxed-body">
                                    <div class="sidebar-widget author-widget2">
                                        <div class="author-box clearfix">
                                            <img src=<?php echo $global_public_repo . '/' . $SECCIONES["PROPIEDADES"]["imagen-agente"][0]; ?> alt="author-image" class="author__img">
                                            <h4 class="author__title"><?php echo $SECCIONES["PROPIEDADES"]["nombre-agente"][0]; ?></h4>
                                            <p class="author__meta"><?php echo $SECCIONES["PROPIEDADES"]["texto-agente"][0]; ?></p>
                                        </div>
                                        <ul class="author__contact">
                                            <li><span class="la la-map-marker"><i class="fa fa-map-marker"></i></span><?php echo $SECCIONES["PROPIEDADES"]["direccion-agente"][0]; ?></li>
                                            <li><span class="la la-phone"><i class="fa fa-phone" aria-hidden="true"></i></span><a href="#"><?php echo $SECCIONES["PROPIEDADES"]["telefono-agente"][0]; ?></a></li>
                                            <li><span class="la la-envelope-o"><i class="fa fa-envelope" aria-hidden="true"></i></span><a href="#"><?php echo $SECCIONES["PROPIEDADES"]["correo-agente"][0]; ?></a></li>
                                        </ul>
                                        <div id="vue-content" class="agent-contact-form-sidebar">
                                            <h4>Solicitud de consulta</h4>
                                            <form name="contact_form" method="post" action="functions.php">
                                                <input type="text" id="fname" name="full_name" placeholder="Nombre" required="">
                                                <input type="text" id="Lname" name="Apellido" placeholder="Apellido" required="">
                                                <input type="number" id="pnumber" name="phone_number" placeholder="Número telefonico" required="">
                                                <input type="email" id="emailid" name="email_address" placeholder="Email" required="">
                                                <textarea id="ccomment" placeholder="Message" name="message" required=""></textarea>
                                                <input type="submit" name="sendmessage" v-on:click="enviar_mensaje()" class="multiple-send-message" value="Enviar solicitud" style="font-size: 16px;">
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="main-search-field-2" id="vue-propiedades">
                                <div class="widget-boxed mt-5">
                                    <div class="widget-boxed-header">
                                        <h4>Propiedades recientes</h4>
                                    </div>
                                    <div class="widget-boxed-body" v-for="propiedad in propiedades" :key="propiedad.id">
                                        <div class="recent-post">
                                            <div class="recent-main">
                                                <div class="recent-img">
                                                    <a :href="`${propiedad.PERMALINK}`">
                                                        <img :src="`${repo}${propiedad.IMAGEN}`" alt="img-propiedad">
                                                    </a>
                                                </div>
                                                <div class="info-img">
                                                    <a :href="`${propiedad.PERMALINK}`">
                                                        <h6>{{propiedad.NOMBRE}}</h6>
                                                    </a>
                                                    <p>${{propiedad.PRECIO}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
            <!-- START SIMILAR PROPERTIES -->
            <section class="similar-property featured portfolio p-0 bg-white-inner height">
                <div class="container">
                    <h5 style="text-transform: none!important;">Propiedades que te pueden interesar</h5>
                    <div class="row portfolio-items">
                        <?php foreach ($TOTAL_ARTICULOS as $propiedad_LIST) : ?>
                            <div class="item col-lg-4 col-md-6 col-xs-12 landscapes">
                                <div class="project-single">
                                    <div class="project-inner project-head">
                                        <div class="homes">
                                            <!-- homes img -->
                                            <a href="<?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>" class="homes-img">
                                                <div class="homes-tag button alt featured">Destacado</div>
                                                <?php if ($propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["CATEGORIA_2"] != NULL) : ?>
                                                    <div class="homes-tag button alt sale" style=" padding-bottom: 45px;">
                                                        <?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"] ?> ,
                                                        <?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["CATEGORIA_2"] ?></div>
                                                <?php else : ?>
                                                    <div class="homes-tag button alt sale"><?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"] ?></div>
                                                <?php endif; ?>
                                                <div class="homes-price">$<?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["PRECIO"] ?></div>
                                                <img src="<?= $global_public_repo . '/' . $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] ?>" alt="home-1" class="img-responsive" style="height: 200px;">
                                            </a>
                                        </div>
                                        <!-- <div class="button-effect">
                                            <a href="<?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>" class="btn"><i class="fa fa-link"></i></a>
                                            <a href="https://www.youtube.com/watch?v=14semTlwyUY" class="btn popup-video popup-youtube"><i class="fas fa-video"></i></a>
                                            <a href="single-property-2.html" class="img-poppu btn"><i class="fa fa-photo"></i></a>
                                        </div> -->
                                    </div>
                                    <!-- homes content -->
                                    <div class="homes-content">
                                        <!-- homes address -->
                                        <h3><a href="<?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>" style="font-weight: normal;font-size: 20px;"><?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["NOMBRE"] ?></a></h3>
                                        <p class="homes-address mb-3">
                                            <a href="<?= $propiedad_LIST["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] ?>">
                                                <i class="fa fa-map-marker"></i><span><?= $propiedad_LIST["DATOS_ADICIONALES_PRODUCTO"]["direccion-vivienda"]["VALOR"] ?></span>
                                            </a>
                                        </p>
                                        <!-- homes List -->
                                        <ul class="homes-list clearfix pb-3">
                                            <li class="the-icons">
                                                <i class="flaticon-bed mr-2" aria-hidden="true"></i>
                                                <span><?= $propiedad_LIST["DATOS_ADICIONALES_PRODUCTO"]["dormitorios"]["VALOR"] ?> Habitaciones</span>
                                            </li>
                                            <li class="the-icons">
                                                <i class="flaticon-bathtub mr-2" aria-hidden="true"></i>
                                                <span><?= $propiedad_LIST["DATOS_ADICIONALES_PRODUCTO"]["baños"]["VALOR"] ?> Baños</span>
                                            </li>
                                            <li class="the-icons">
                                                <i class="flaticon-square mr-2" aria-hidden="true"></i>
                                                <span><?= $propiedad_LIST["DATOS_ADICIONALES_PRODUCTO"]["total-construido"]["VALOR"] ?> m2</span>
                                            </li>
                                            <li class="the-icons">
                                                <i class="flaticon-car mr-2" aria-hidden="true"></i>
                                                <span><?= $propiedad_LIST["DATOS_ADICIONALES_PRODUCTO"]["estacionamientos"]["VALOR"] ?> Garages</span>
                                            </li>
                                        </ul>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <!-- END SIMILAR PROPERTIES -->
        </div>
    </section>
    <!-- END SECTION PROPERTIES LISTING -->

    <!-- ARCHIVES JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery-3.5.1.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery-ui.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/range-slider.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/tether.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/popper.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/bootstrap.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/mmenu.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/mmenu.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/slick.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/slick4.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/fitvids.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/smooth-scroll.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/popup.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/ajaxchimp.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/newsletter.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/timedropper.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/datedropper.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/leaflet.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/leaflet-gesture-handling.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/leaflet-providers.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/leaflet.markercluster.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/map-single.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/color-switcher.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/swiper.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/inner.js"></script>
    <script src="propiedades.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 3,
            slidesPerGroup: 1,
            loop: true,
            loopFillGroupWithBlank: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 1,
                    spaceBetween: 40,
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 50,
                },
            }
        });
    </script>

    <!-- Date Dropper Script-->
    <script>
        $('#reservation-date').dateDropper();
    </script>
    <!-- Time Dropper Script-->
    <script>
        this.$('#reservation-time').timeDropper({
            setCurrentTime: false,
            meridians: true,
            primaryColor: "#B79F5B",
            borderColor: "#B79F5B",
            minutesInterval: '15'
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
                disableOn: 700,
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false
            });
        });
    </script>

    <script>
        $('.carouselExampleControls').carousel({
            pause: true,
            interval: false
        }).carousel(0);
    </script>

    <script>
        $('.slick-carousel').each(function() {
            var slider = $(this);
            $(this).slick({
                infinite: true,
                dots: false,
                arrows: false,
                centerMode: true,
                centerPadding: '0'
            });

            $(this).closest('.slick-slider-area').find('.slick-prev').on("click", function() {
                slider.slick('slickPrev');
            });
            $(this).closest('.slick-slider-area').find('.slick-next').on("click", function() {
                slider.slick('slickNext');
            });
        });
    </script>

</div>
<!-- Wrapper / End -->
</body>

</html>