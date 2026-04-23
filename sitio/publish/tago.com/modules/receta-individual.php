<!-- Este articulo -->
<?php

if (!isset($_GET["permalink"]) || $_GET["permalink"] == "") {
    echo '<script type="text/javascript">window.history.back();</script>';    
}


$data = array(
    "permalink" => $_GET['permalink'],
);
$permalink = $data['permalink'];

$articulo = get_sigle_articulo($token, $permalink);

$secciones = get_secciones_articulo($token, $articulo["ID"]);
$secciones_json = $secciones[1]["VALUE"]; //String seccion imagen
$secciones_decode_json = json_decode($secciones_json, true); //convertir de string a array

?>



<section id="vue-content1">

    <!-- bredcrumb Area Start-->
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
        <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>Recetas
                        </h3>
                        <h1 class="mb-4" style="font-size: 110px !important;"><?php echo $articulo['TITULO_ARTICULO'] ?></h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="home.html">Inicio</a></li>
                                <li class="breadcrumb-item"><a href="blog.html">Recetas</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End -->

    <!-- blog single start -->
    <div class="blog-single-area pd-top-120 pd-bottom-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-details-inner">
                        <?php if ($articulo): ?>
                            <div class="thumb pb-4">
                                <img :src="`<?= $global_public_repo ?>/<?php echo $articulo["IMAGEN"] ?>`" alt="img" class="img__blog-title">
                            </div>
                            <span class="cat">
                                <span class="date">
                                    <i class="ri-calendar-todo-fill"></i>
                                    <?php
                                        $date = date_create($articulo["FECHA_CREACION"]);
                                        echo date_format($date, "M d y")
                                    ?>
                                </span>
                                <a href="#" class="tag me-0">
                                    <i class="ri-price-tag-3-fill"></i><?php echo $articulo["ETIQUETAS"] ?>
                                </a>
                            </span>
                            <h3><?php echo $articulo["TITULO_ARTICULO"] ?></h3>
                        <?php endif; ?>
                        
                        <?php
                            if ($secciones) {
                                for($i=0; $i < count($secciones); $i++){
                                    if($secciones[$i]["TIPO"] == "texto"){	
                                        if ($i==0) {
                                            echo'<div class="row"> ';
                                                echo'<div class="col-md-12"> ';
                                                    echo'' . $secciones[$i]["VALUE"] . '';
                                                echo'</div> ';
                                            echo'</div>';	
                                        } else {
                                            echo'<div class="row"> ';
                                                echo'<div class="col-md-12" style="margin-top:25px;"> ';
                                                    echo'' . $secciones[$i]["VALUE"] . '';
                                                echo'</div> ';
                                            echo'</div>';
                                        }
                                    } else if ($secciones[$i]["TIPO"] == "imagen") {
                                        echo'<div style="margin-top:25px; align-content: center;"> ';
                                            echo'<div>';
                                            if (json_decode($secciones[$i]["VALUE"])->link != ""){ 
                                            echo '<a href="' . json_decode($secciones[$i]["VALUE"])->link . '" target="_blank">'; 
                                            }
                                                echo '<figure>';
                                                    echo '<picture>';
                                                        if (json_decode($secciones[$i]["VALUE"])->imagen_small) {
                                                        echo '<source srcset="' . $global_public_repo . '/' . json_decode($secciones[$i]["VALUE"])->imagen_small . '" media="(max-width: 300px)">';
                                                        }
                                                        if (json_decode($secciones[$i]["VALUE"])->imagen_medium) {
                                                        echo '<source srcset="' . $global_public_repo . '/' . json_decode($secciones[$i]["VALUE"])->imagen_medium . '" media="(max-width: 1000px)">';
                                                        }
                                                        if (json_decode($secciones[$i]["VALUE"])->imagen) {
                                                            $imagen_prin = $global_public_repo . '/' . json_decode($secciones[$i]["VALUE"])->imagen;
                                                        } else {
                                                            $imagen_prin = $ref_rel . 'assets/img/sin-imagen.jpg';
                                                        }
                                                        echo '<img style="aspect-ratio: 16 / 9; object-fit: contain; display: block; margin: 0 auto 0 auto;" src="' . $imagen_prin . '" alt="' . json_decode($secciones[$i]["VALUE"])->alt . '">';
                                                    echo '</picture>';
                                                    echo '<figcaption style="text-align: center;">' . json_decode($secciones[$i]["VALUE"])->texto . '</figcaption>';
                                                echo '</figure>';
                                            if (json_decode($secciones[$i]["VALUE"])->link != ""){ 
                                            echo '</a>'; 
                                            }
                                            echo '</div>';
                                        echo '</div>';
                                    } else if ($secciones[$i]["TIPO"] == "youtube") {
                                        echo'<div style="margin-top:25px;">';
                                            echo'<div style="display: flex; justify-content: center;">';
                                                if (getClientType() == "DESKTOP") {
                                                echo'<iframe width="95%" height="400" src="' . str_replace("/watch?v=","/embed/", $secciones[$i]["VALUE"]) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                                                }
                                                else {
                                                echo'<iframe width="100%" height="auto" src="' . str_replace("/watch?v=","/embed/", $secciones[$i]["VALUE"]) . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                                                }
                                            echo'</div>';
                                        echo'</div>';
                                    } /* else if ($secciones[$i]->TIPO == "anuncio") {
                                        $get_publicidad_poster = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=horizontal', false, $context_publicidad);
                                        $poster_articulo = json_decode($get_publicidad_poster)->data;
                                        $get_publicidad_mobile = file_get_contents($global_apiserver . '/public/publicidad/anuncio/aleatorio/?tipo=mobile', false, $context_publicidad);
                                        $poster_mobile_articulo = json_decode($get_publicidad_mobile)->data;

                                        if($poster_articulo != null){
                                            echo '<aside class="widget add-widget text-center dead-300" id="publicidad-banner">';
                                                echo '<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
                                                    echo '<a href="" ng-click="redireccionar(\''. $poster_articulo->LINK .'\', \'' . $poster_articulo->ID . '\');">';
                                                        echo '<img src="'.$global_public_repo . '/' . $poster_articulo->IMAGEN .'" alt="" class="publicidad-movil" style="width: 104%;">';
                                                    echo '</a>';
                                                echo '</div>';
                                            echo '</aside>';


                                            echo '<aside class="widget add-widget text-center publicidad-mobile">';
                                                echo '<div class="add-image" style="margin-top: 3em;margin-bottom: 1em">';
                                                    echo '<a href="" ng-click="redireccionar(\''. $poster_mobile_articulo->LINK .'\', \'' . $poster_mobile_articulo->ID . '\');">';
                                                        echo '<img src="'.$global_public_repo . '/' . $poster_mobile_articulo->IMAGEN .'" alt="">';
                                                    echo '</a>';
                                                echo '</div>';
                                            echo '</aside>';
                                        } else {
                                            echo
                                            '<aside class="widget add-widget text-center" id="publicidad-banner">	
                                                <div class="add-image" style="margin-top: 3em; margin-bottom: 3em">
                                                    <a href="#">
                                                        <img src="assets/images/add-image.jpg" alt="" style="width: 100%; max-height: 14em; max-width: 250em; height: 130px;">
                                                    </a>
                                                </div>
                                            </aside>';	
                                        }
                                    } */
                                }
                            }
                        ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="sidebar-area">
                        <div class="widget widget-recent-post">
                            <h4 class="widget-title">Post Recientes</h4>
                            <ul>
                                <li>
                                    <div class="media mt-4" v-for="post in recentPost">
                                        <div class="media-left">
                                            <!--img src="assets/img/widget/1.png" alt="widget"-->
                                            <img :src="`<?= $global_public_repo ?>/${post.IMAGEN}`" alt="img" style="width: 50px;">
                                        </div>
                                        <div class="media-body">
                                            <!--h6 class="title"><a :href="'./receta-individual/' + post.PERMALINK">{{post.TITULO_ARTICULO}}</a></h6-->
                                            <h6 class="title"><a :href="post.PERMALINK">{{post.TITULO_ARTICULO}}</a></h6>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="widget widget_categories">
                            <h4 class="widget-title">Categorias</h4>
                            <ul>
                                <li v-for="cat in categorias">
                                  <a :href="'../vista-blog/' + cat.CATEGORIA">{{cat.CATEGORIA}} <span>({{cat.CANTIDAD_ARTICULOS}})</span></a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- blog single end -->

</section>