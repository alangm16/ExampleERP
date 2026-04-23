<?php
//$propiedades = file_get_contents($global_apiserver . '/public/bienes-raices/buscar/', false, $context_post);
$propiedades = file_get_contents($global_apiserver . '/public/bienes-raices/buscar/propiedades/recientes/', false, $context_post);
$propiedades = json_decode($propiedades, true)["data"];

$categoriasPropiedades = file_get_contents($global_apiserver . '/public/bienes-raices/categorias/', false, $context_post);
$categoriasPropiedades = json_decode($categoriasPropiedades, true)["data"];

$caracteristicasPropiedades = file_get_contents($global_apiserver . '/public/bienes-raices/caracteristicas/', false, $context_post);
$caracteristicasPropiedades = json_decode($caracteristicasPropiedades, true)["data"];

$tiposPropiedad = array();
$espaciosPropiedad = array();
$espaciosPropiedad1 = array();
$espaciosPropiedad2 = array();
$municipiosPropiedad = array();

foreach ($caracteristicasPropiedades as $key => $caracteristicaPropiedad){
    if($caracteristicaPropiedad["CARACTERISTICA"] == "Tipo de inmueble" && $caracteristicaPropiedad["OPCIONES"] != ""){
        $tiposPropiedad = $caracteristicaPropiedad["OPCIONES"];
        $tiposPropiedad = json_decode($tiposPropiedad, true);
    }
    if($caracteristicaPropiedad["CARACTERISTICA"] == "Espacios" && $caracteristicaPropiedad["OPCIONES"] != ""){
        $espaciosPropiedad = $caracteristicaPropiedad["OPCIONES"];
        $espaciosPropiedad = json_decode($espaciosPropiedad, true);
    }
    if($caracteristicaPropiedad["CARACTERISTICA"] == "Municipio" && $caracteristicaPropiedad["OPCIONES"] != ""){
        $municipiosPropiedad = $caracteristicaPropiedad["OPCIONES"];
        $municipiosPropiedad = json_decode($municipiosPropiedad, true);
    }
}
//array_pop($espaciosPropiedad);
//var_dump(count($espaciosPropiedad));
if((count($espaciosPropiedad)/2) == 0) {
    $contador = 1;
    foreach ($espaciosPropiedad as $key => $espacioPropiedad){
        if($contador <= (count($espaciosPropiedad)/2)){
            array_push($espaciosPropiedad1, $espacioPropiedad);
            $contador++;
        }else{
            array_push($espaciosPropiedad2, $espacioPropiedad);
        }
    }
}else{
    $contador = 1;
    foreach ($espaciosPropiedad as $key => $espacioPropiedad){
        if($contador <= ((count($espaciosPropiedad)+1)/2)){
            array_push($espaciosPropiedad1, $espacioPropiedad);
            $contador++;
        }else{
            array_push($espaciosPropiedad2, $espacioPropiedad);
        }
    }
}
/*var_dump($espaciosPropiedad);
echo '<br><br>';
var_dump($espaciosPropiedad1);
echo '<br><br>';
var_dump($espaciosPropiedad2);*/
/*foreach ($espaciosPropiedad1 as $key => $espacioPropiedad){
    echo '<br><div>' . $espacioPropiedad["TIPO"] . '</div><br>';
}*/

$carPropiedades = array();

foreach ($propiedades as $key => $propiedad) {
    array_push($carPropiedades, get_bienes_propiedad($token, $propiedad["PERMALINK"]));
}

function isMobileDevice() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo
|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i"
, $_SERVER["HTTP_USER_AGENT"]);
}
?>    
    
<!-- Estilos del range slider de precio y area -->
<style>
    .dual-range-slider {
    position: relative;
    width: 100%;
    max-width: 100%;
    margin-top: 10px;
    display: inline-block;
    }

    .slider {
    position: relative;
    z-index: 1;
    height: 3px;
    margin: 0 15px;
    }

    .slider>.track {
    position: absolute;
    z-index: 1;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    border-radius: 5px;
    background-color: #e8e8e8 !important;
    }

    .slider>.range {
    position: absolute;
    z-index: 2;
    left: 25%;
    right: 25%;
    top: 0;
    bottom: 0;
    border-radius: 5px;
    background-color: #B79F5B;
    }

    .slider>.thumb {
    position: absolute;
    z-index: 3;
    width: 18px;
    height: 18px;
    border: 2px solid #B79F5B;
    background-color: #fff;
    border-radius: 50%;
    }

    .slider>.thumb.left {
    left: 25%;
    transform: translate(-8px, -8px);
    }

    .slider>.thumb.right {
    right: 25%;
    transform: translate(10px, -8px);
    }

    .range2 {
    position: absolute;
    pointer-events: none;
    -webkit-appearance: none;
    z-index: 2;
    height: 3px;
    width: 100%;
    opacity: 0;
    left: 0px;
    }

    .range2::-webkit-slider-thumb {
    pointer-events: all;
    width: 26px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid blue;
    background-color: red;
    cursor: pointer;
    -webkit-appearance: none;
    }

    .content_input_sliders {
    display: flex;
    justify-content: space-between;
    padding-top: 20px;
    }

    .first_content_input_slider {
    font-family: Arial,Helvetica,sans-serif;
    font-size: 1em;
    border: 0;
    width: 30%;
    padding-left: 9px;
    }

    .second_content_input_slider {
    font-family: Arial,Helvetica,sans-serif;
    font-size: 1em;
    text-align: right;
    border: 0;
    width: 30%;
    }

    .parallax-searchs.thome-1 {
      background: -webkit-gradient(linear, left top, left bottom, from(rgba(0, 0, 0, 0.3)), to(rgba(0, 0, 0, 0.3))), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-primera-seccion-1"][0]; ?>) no-repeat scroll center center !important;
      background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-primera-seccion-1"][0]; ?>) no-repeat scroll center center !important;
      background-size: cover !important;
      position: relative;
      z-index: 99;
    }

    .hp1 .bgc {
      background: -webkit-gradient(linear, left top, left bottom, from(rgba(43, 43, 43, 0.8)), to(rgba(43, 43, 43, 0.8))), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-fondo"][0]; ?>) no-repeat center center;
      background: linear-gradient(rgba(43, 43, 43, 0.8), rgba(43, 43, 43, 0.8)), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-fondo"][0]; ?>) no-repeat center center;
      padding: 2rem;
      background-size: cover;
    }

    .hp1 section.request {
    padding: 6rem 0;
    background: -webkit-gradient(linear, left top, left bottom, from(rgba(255, 255, 255, 0.3)), to(rgba(255, 255, 255, 0.3))), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-relleno-contactanos-inicio"][0]; ?>) no-repeat scroll center center;
    background: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3)), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-relleno-contactanos-inicio"][0]; ?>) no-repeat scroll center center;    
    background-size: cover !important;
    position: relative;  
    }

    .cell {
        margin-bottom:  -25%!important;
    }

    .tipo-propiedad{
        width: 195px!important;
    }

    input[type=range]::-moz-range-thumb {
    -webkit-appearance: none;
    pointer-events: all;
    width: 26px;
    height: 22px;
    cursor: pointer;  
    }

    @media only screen and (max-width: 767px){
        .search-complete{
            max-height: 350px;
            overflow-y: auto;
        }
    }

    .recent-details {
    background: linear-gradient(to top, rgba(0, 0, 0, 0.25) 50%, rgba(0, 0, 0, 0) 100%);
    }

</style>
    
<div id="wrapper" class="hp1 homepage-1 homepage-6 hp-6">
        <!-- STAR HEADER SEARCH -->
        <section id="hero-area" class="parallax-searchs home15 overlay thome-1" data-stellar-background-ratio="0.5">
            
                <div class="container" data-aos="zoom-in">
                    <div class="row">
                        <div class="col-12">
                            <div class="hero-inner" style="padding: 228px 0;">
                                <!-- Welcome Text -->
                                <div class="welcome-text">
                                    <h1 class="h1" style="font-size: 70px; font-weight: 700; font-family: Silka Bold!important; text-transform: initial;"><!-- Encuentra --> 
                                    <br class="d-md-none">
                                    <span class="typed border-bottom"></span>
                                    <!-- de tus sueños -->
                                </h1>
                                    <p class="mt-4" style="font-size: 40px; font-weight: 500; max-width: 100%; text-transform: initial;"><?php echo $SECCIONES["INICIO"]["subtitulo-imagen-primera-seccion"][0];?></p>
                                </div>
                                <!--/ End Welcome Text -->
                                <!-- Search Form -->
                                <div class="col-12">
                                    <div class="banner-search-wrap" id="vue-content-filtro">
                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="tabs_1" style="margin-top: 40px;">
                                                <div class="rld-main-search">
                                                    <div class="row">
                                                        <div class="rld-single-input">
                                                            <input type="text" placeholder="Ingresa una palabra..." v-model="searchText"><!-- style="font-size: 16px;" -->
                                                        </div>
                                                        <div class="rld-single-select ml-22">
                                                            <select class="select single-select tipo-propiedad" id="idPropertyType">
                                                                <option disabled selected value="">Tipo de propiedad</option>
                                                                <?php 
                                                                foreach ($tiposPropiedad as $key => $tipoPropiedad){
                                                                    echo '<option value="' . $tipoPropiedad["TIPO"] . '">' . $tipoPropiedad["TIPO"] . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="rld-single-select">
                                                            <select class="select single-select mr-0" id="idMunicipio">
                                                                <option disabled selected value="">Ubicación</option>
                                                                <?php 
                                                                foreach ($municipiosPropiedad as $key => $municipioPropiedad){
                                                                    echo '<option value="' . $municipioPropiedad["TIPO"] . '">' . $municipioPropiedad["TIPO"] . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="dropdown-filter" @click="filtroAvanzado()"><span>Avanzada</span></div>
                                                        <div class="col-xl-2 col-lg-2 col-md-4 pl-0">
                                                            <a class="btn btn-yellow" @click="buscar()">Buscar</a>
                                                        </div>
                                                        <div class="explore__form-checkbox-list full-filter search-complete">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-md-6 py-1 pr-30 pl-0">
                                                                    <!-- Form Property Status -->
                                                                    <div class="form-group categories">
                                                                        <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-home"></i>Estado de la propiedad</span>
                                                                            <ul class="list status">
                                                                                <?php
                                                                                foreach ($categoriasPropiedades as $key => $categoriaPropiedad){
                                                                                    echo '<li data-value="' . $categoriaPropiedad["CATEGORIA"] . '" class="option">' . $categoriaPropiedad["CATEGORIA"] . '</li>';
                                                                                }
                                                                                ?>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <!--/ End Form Property Status -->
                                                                </div>
                                                                <div class="col-lg-4 col-md-6 py-1 pr-30 pl-0 ">
                                                                    <!-- Form Habitaciones -->
                                                                    <div class="form-group beds">
                                                                        <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bed" aria-hidden="true"></i> Habitaciones</span>
                                                                            <ul class="list hab">
                                                                                <li v-for="(numero,index) in no_Habitaciones_Banios" :data-value="index + 1" class="option">
                                                                                    {{numero}}
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <!--/ End Form Habitaciones -->
                                                                </div>
                                                                <div class="col-lg-4 col-md-6 py-1 pl-0 pr-0">
                                                                    <!-- Form Baños -->
                                                                    <div class="form-group bath">
                                                                        <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bath" aria-hidden="true"></i> Baños</span>
                                                                            <ul class="list banio">
                                                                                <li v-for="(numero,index) in no_Habitaciones_Banios" :data-value="index + 1" class="option">
                                                                                    {{numero}}
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <!--/ End Form Baños -->
                                                                </div>
                                                                <div class="col-lg-5 col-md-12 col-sm-12 py-1 pr-30 mr-5 sld">
                                                                    <!-- Price Fields -->
                                                                    <div class="main-search-field-2" style="padding-top: 20px;">
                                                                        <!-- Area Range -->
                                                                        <div class="widget widget-collapsible">
                                                                            <h3 class="widget-title"><label>Terreno</label></h3>
                                                                            <!--<div class="widget-body">
                                                                                <form class="price-range">
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline;">
                                                                                        <input type="number" id="min_size" name="min_size" class="min_size text-center" placeholder="m² min" v-model="min_size" style="width: 130px; border: 1px solid #ddd; border-radius: 5px; height: 50px; padding-left: 20px;">
                                                                                    </div>
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline;">
                                                                                        <input type="number" class="min_size text-center" placeholder="-" style="width : 20px; border: 0;" disabled>
                                                                                    </div>
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline;">
                                                                                        <input type="number" id="max_size" name="max_size" class="max_size text-center" placeholder="m² max" v-model="max_size" style="width: 130px; border: 1px solid #ddd; border-radius: 5px; height: 50px; padding-left: 20px;">
                                                                                    </div>
                                                                                </form>
                                                                            </div>-->
                                                                        </div>
                                                                        <div class="dual-range-slider">
                                                                            <div class="multi-range-slider">
                                                                                <input type="range" id="input-left" class="range2" min="0" max="2500" v-on:input="setLeftValue()" v-model="min_size">
                                                                                <input type="range" id="input-right" class="range2" min="0" max="2500" v-on:input="setRightValue()" v-model="max_size">

                                                                                <div class="slider">
                                                                                <div class="track"></div>
                                                                                <div class="range"></div>
                                                                                <div class="thumb left"></div>
                                                                                <div class="thumb right"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="content_input_sliders">
                                                                                <input type="text" class="first_content_input_slider" disabled v-model="t_min_size"/>
                                                                                <input type="text" class="second_content_input_slider" disabled v-model="t_max_size"/>
                                                                            </div>
                                                                        </div>
                                                                        <br>
                                                                        <br>
                                                                        <br>
                                                                        <!-- Total Construido -->
                                                                        <div class="widget widget-collapsible">
                                                                            <h3 class="widget-title"><label>Construcción</label></h3>
                                                                        </div>
                                                                        <div class="dual-range-slider">
                                                                            <div class="multi-range-slider">
                                                                                <input type="range" id="input-left-s" class="range2" min="0" max="1000" v-on:input="setLeftValueS()" v-model="min_size_cons">
                                                                                <input type="range" id="input-right-s" class="range2" min="0" max="1000" v-on:input="setRightValueS()" v-model="max_size_cons">

                                                                                <div class="slider">
                                                                                <div class="track"></div>
                                                                                <div class="range cons"></div>
                                                                                <div class="thumb left cons"></div>
                                                                                <div class="thumb right cons"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="content_input_sliders">
                                                                                <input type="text" class="first_content_input_slider" disabled v-model="t_min_size_cons"/>
                                                                                <input type="text" class="second_content_input_slider" disabled v-model="t_max_size_cons"/>
                                                                            </div>
                                                                        </div>
                                                                        <br>
                                                                        <br>
                                                                        <br>
                                                                        <!-- Price Range -->
                                                                        <div class="widget widget-collapsible">
                                                                            <h3 class="widget-title"><label>Precio</label></h3>
                                                                            <!--<div class="widget-body">
                                                                                <form class="price-range">
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline;">
                                                                                        <input type="number" id="min_price" name="min_price" class="min_price text-center" placeholder="$ min" v-model="min_price" style="width: 130px; border: 1px solid #ddd; border-radius: 5px; height: 50px; padding-left: 20px;">
                                                                                    </div>
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline; border: 0;">
                                                                                        <input type="number" class="min_price text-center" placeholder="-" style="width : 20px; border: 0;" disabled>
                                                                                    </div>
                                                                                    <div class="form-group looking" style="margin-top: 0px; display: inline;">
                                                                                        <input type="number" id="max_price" name="max_price" class="max_price text-center" placeholder="$ max" v-model="max_price" style="width: 130px; border: 1px solid #ddd; border-radius: 5px; height: 50px; padding-left: 20px;">
                                                                                    </div>
                                                                                </form>
                                                                            </div>-->
                                                                        </div>
                                                                        <div class="dual-range-slider">
                                                                            <div class="multi-range-slider">
                                                                                <input type="range" id="input-left-p" class="range2" min="0" max="30000000" step="1000" v-on:input="setLeftValueP()" v-model="min_price">
                                                                                <input type="range" id="input-right-p" class="range2" min="0" max="30000000" step="1000" v-on:input="setRightValueP()" v-model="max_price">

                                                                                <div class="slider">
                                                                                <div class="track"></div>
                                                                                <div class="range price"></div>
                                                                                <div class="thumb left price"></div>
                                                                                <div class="thumb right price"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="content_input_sliders">
                                                                                <input type="text" class="first_content_input_slider" disabled v-model="t_min_price"/>
                                                                                <input type="text" class="second_content_input_slider" disabled v-model="t_max_price"/>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 col-md-6 col-sm-12 py-1 pr-30">
                                                                    <!-- Checkboxes -->
                                                                    <div class="checkboxes one-in-row margin-bottom-10 ch-1">
                                                                        <?php
                                                                        $contador = 1;
                                                                        foreach ($espaciosPropiedad1 as $key => $espacioPropiedad){
                                                                            echo '
                                                                            <input type="checkbox" id="check-' . $contador .'" value="' . $espacioPropiedad["TIPO"] . '" v-model="arrayEspacios">
                                                                            <label for="check-' . $contador .'">' . $espacioPropiedad["TIPO"] . '</label>
                                                                            ';
                                                                            $contador++;
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-3 col-md-6 col-sm-12 py-1 pr-30">
                                                                    <!-- Checkboxes -->
                                                                    <div class="checkboxes one-in-row margin-bottom-10 ch-2">
                                                                        <?php
                                                                        foreach ($espaciosPropiedad2 as $key => $espacioPropiedad){
                                                                            echo '
                                                                            <input type="checkbox" id="check-' . $contador .'" value="' . $espacioPropiedad["TIPO"] . '" v-model="arrayEspacios">
                                                                            <label for="check-' . $contador .'">' . $espacioPropiedad["TIPO"] . '</label>
                                                                            ';
                                                                            $contador++;
                                                                        }
                                                                        ?>

                                                                    </div>
                                                                </div>
                                                                <!--/ End Form Baños -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--/ End Search Form -->
                        </div>
                    </div>
                    <div class="col-12" style="margin-bottom: 50px;">
                        <div>
                        </div>
                    </div>
                </div>
    </section>
    <!-- END HEADER SEARCH -->

    <!-- START SECTION POPULAR PLACES -->
    <section class="popular-places home18 bg-white-1">
        <div class="container">
            <div class="sec-title">
                <h2 style="text-transform: capitalize; font-weight: bold; font-family: Silka Bold!important;"><span style="text-transform: capitalize; font-weight: bold;">Municipios</span></h2>
                <p>Propiedades en los lugares más populares.</p>
            </div>
            <div class="row">
                <div class="col-md-12">
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-right">
                    <!-- Image Box -->
                    <a href=<?php echo '"listado-list?pagina=1&b=&c=&s=&h=&w=&p1=&p2=&t1=&t2=&m='.$SECCIONES["INICIO"]["texto-imagen-1"][0].'&e=&order="'; ?> class="img-box hover-effect">
                        <img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-1"][0]; ?> class="img-responsive" alt="">
                        <!-- Badge -->
                        <div class="listing-badges">
                            <!-- <span class="featured">Destacados</span> -->
                        </div>
                        <div class="img-box-content visible">
                            <h4 style="text-transform: capitalize;"><?php echo $SECCIONES["INICIO"]["texto-imagen-1"][0]; ?></h4>
                            <!-- <span>203 propiedades</span> -->
                        </div>
                    </a>
                </div>
                <div class="col-lg-8 col-md-6" data-aos="fade-left">
                    <!-- Image Box -->
                    <a href=<?php echo '"listado-list?pagina=1&b=&c=&s=&h=&w=&p1=&p2=&t1=&t2=&m='.$SECCIONES["INICIO"]["texto-imagen-2"][0].'&e=&order="'; ?> class="img-box hover-effect">
                        <img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-2"][0]; ?> class="img-responsive" alt="">
                        <div class="img-box-content visible">
                            <h4 style="text-transform: capitalize;"><?php echo $SECCIONES["INICIO"]["texto-imagen-2"][0]; ?></h4>
                            <!-- <span>307 propiedades</span> -->
                        </div>
                    </a>
                </div>
                <div class="col-lg-8 col-md-6" data-aos="fade-right">
                    <!-- Image Box -->
                    <?php $municipio3 = $SECCIONES["INICIO"]["texto-imagen-3"][0] === "Riviera Veracruzana" ? "Alvarado" : $SECCIONES["INICIO"]["texto-imagen-3"][0];?>
                    <a href=<?php echo '"listado-list?pagina=1&b=&c=&s=&h=&w=&p1=&p2=&t1=&t2=&m='.$municipio3.'&e=&order="'; ?> class="img-box hover-effect no-mb">
                        <img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-3"][0]; ?> class="img-responsive" alt="">
                        <div class="img-box-content visible">
                            <h4 style="text-transform: capitalize;"><?php echo $SECCIONES["INICIO"]["texto-imagen-3"][0]; ?></h4>
                            <!-- <span>409 propiedades</span> -->
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-left">
                    <!-- Image Box -->
                    <a href=<?php echo '"listado-list?pagina=1&b=&c=&s=&h=&w=&p1=&p2=&t1=&t2=&m='.$SECCIONES["INICIO"]["texto-imagen-4"][0].'&e=&order="'; ?> class="img-box hover-effect no-mb x3">
                        <img src=<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-4"][0]; ?> class="img-responsive" alt="">
                        <!-- Badge -->
                        <div class="listing-badges">
                            <!-- <span class="featured">Destacados</span> -->
                        </div>
                        <div class="img-box-content visible">
                            <h4 style="text-transform: capitalize;"><?php echo $SECCIONES["INICIO"]["texto-imagen-4"][0]; ?></h4>
                            <!-- <span>507 propiedades</span> -->
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION POPULAR PLACES -->

    <!-- START SECTION RECENTLY PROPERTIES -->

    <section class="recently portfolio bg-white-3 homepage-5">
        <div class="container-fluid recently-slider">
            <div class="section-title">
                <h3 style="text-transform: capitalize; font-family: Silka Bold!important;"></h3>
                <h2 style="font-weight: bold; text-transform: capitalize; font-family: Silka Bold!important;">Lo último</h2>
            </div>
            <div class="portfolio right-slider">
                <div class="owl-carousel home5-right-slider">
                    <!-- <div class="recent-img16 img-fluid img-center" style="background-image: url('.$global_public_repo . '/' . $propiedad["DATOS_GENERALES_PRODUCTO"]["IMAGEN"].');" ></div> -->
                    <?php foreach ($carPropiedades as $propiedad) {
                        echo '
                            <div class="inner-box">
                                <a href="propiedades/' . $propiedad["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] . '" class="recent-16" data-aos="fade-up" data-aos-delay="150">
                                    <div class="recent-img16 img-fluid img-center" style="background-image: url(' . $global_public_repo . '/' . $propiedad["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] . ');" ></div>
                                    <div class="recent-content"></div>
                                    <div class="recent-details">
                                    <div class="recent-title">' . $propiedad["DATOS_GENERALES_PRODUCTO"]["NOMBRE"] . '</div>
                                        <div class="recent-price">' . $propiedad["DATOS_GENERALES_PRODUCTO"]["PRECIO"] . '</div>
                                        <div class="house-details">' . $propiedad["DATOS_ADICIONALES_PRODUCTO"]["dormitorios"]["VALOR"] . ' <i class="flaticon-bed mr-2" aria-hidden="true"></i><span>|</span> ' . $propiedad["DATOS_ADICIONALES_PRODUCTO"]["baños"]["VALOR"] . ' <i class="flaticon-bathtub mr-2" aria-hidden="true"></i><span>|</span>' . $propiedad["DATOS_ADICIONALES_PRODUCTO"]["total-construido"]["VALOR"] . ' m<sup>2</sup></div>
                                    </div>
                                    <div class="view-proper">Ver detalles</div>
                                </a>
                            </div>
                            ';
                    } ?>
                </div>
    </section>
    <!-- END SECTION RECENTLY PROPERTIES -->

    <!-- START SECTION TESTIMONIALS -->
    <section class="th-18 h18 testimonials" style="background: linear-gradient(rgba(120, 120, 120, 0.88), rgba(120, 120, 120, 0.88)),url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["fondo-opiniones"][0]; ?>) no-repeat scroll center center; background-size: cover;">
        <div class="container">
            <div class="sec-title">
                <h2 style="text-transform: none; font-weight: bold;"><?php echo $SECCIONES["INICIO"]["titulo-opiniones"][0]; ?></h2>
                <p><?php echo $SECCIONES["INICIO"]["sub-titulo-opiniones"][0]; ?></p>
            </div>
            <div class="owl-carousel style1">
                <div class="single-testimonial" data-aos="zoom-in" data-aos-delay="150">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-1"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-1"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-1"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-1"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-testimonial" data-aos="zoom-in" data-aos-delay="250">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-2"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-2"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-2"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-2"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-empty"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-testimonial" data-aos="zoom-in" data-aos-delay="350">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-3"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-3"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-3"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-3"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-testimonial" data-aos="zoom-in" data-aos-delay="450">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-4"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-4"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-4"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-4"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-empty"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-testimonial" data-aos="zoom-in">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-5"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-5"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-5"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-5"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-testimonial" data-aos="zoom-in">
                    <div class="client-comment">
                        <p><?php echo $SECCIONES["INICIO"]["texto-opinion-6"][0]; ?></p>
                    </div>
                    <div class="clinet-inner">
                        <div class="client-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["imagen-opinion-6"][0]; ?>" alt="">
                        </div>
                        <div class="client-info">
                            <h2><?php echo $SECCIONES["INICIO"]["nombre-opinion-6"][0]; ?></h2>
                            <span><?php echo $SECCIONES["INICIO"]["loc-opinion-6"][0]; ?></span>
                            <div class="client-reviews">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-empty"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TESTIMONIALS -->

    <!-- START SECTION WHY CHOOSE US -->
    <section class="how-it-works bg-white rec-pro">
        <div class="container-fluid">
            <div class="sec-title" style="text-align: center;">
                <h2 style="text-transform: none; font-weight: bold; font-family: Silka Bold!important;"><?php echo $SECCIONES["INICIO"]["titulo-elegirnos"][0]; ?></h2>
                <p><?php echo $SECCIONES["INICIO"]["sub-titulo-elegirnos"][0]; ?></p>
            </div>
            <div class="row service-1">
                <article class="col-lg-3 col-md-6 col-xs-12 serv" data-aos="fade-up" data-aos-delay="150">
                    <div class="serv-flex">
                        <div class="art-1 img-13">
                            <img src="assets/images/icons/icon-4.svg" alt="">
                            <h3><?php echo $SECCIONES["INICIO"]["elegir-titulo-1"][0]; ?></h3>
                        </div>
                        <div class="service-text-p">
                            <p class="text-center"><?php echo $SECCIONES["INICIO"]["elegir-subtitulo-1"][0]; ?></p>
                        </div>
                    </div>
                </article>
                <article class="col-lg-3 col-md-6 col-xs-12 serv" data-aos="fade-up" data-aos-delay="250">
                    <div class="serv-flex">
                        <div class="art-1 img-14">
                            <img src="assets/images/icons/icon-5.svg" alt="">
                            <h3><?php echo $SECCIONES["INICIO"]["elegir-titulo-2"][0]; ?></h3>
                        </div>
                        <div class="service-text-p">
                            <p class="text-center"><?php echo $SECCIONES["INICIO"]["elegir-subtitulo-2"][0]; ?></p>
                        </div>
                    </div>
                </article>
                <article class="col-lg-3 col-md-6 col-xs-12 serv mb-0 pt" data-aos="fade-up" data-aos-delay="350">
                    <div class="serv-flex arrow">
                        <div class="art-1 img-15">
                            <img src="assets/images/icons/tecnologia.svg" alt="">
                            <h3><?php echo $SECCIONES["INICIO"]["elegir-titulo-3"][0]; ?></h3>
                        </div>
                        <div class="service-text-p">
                            <p class="text-center"><?php echo $SECCIONES["INICIO"]["elegir-subtitulo-3"][0]; ?></p>
                        </div>
                    </div>
                </article>
                <article class="col-lg-3 col-md-6 col-xs-12 serv mb-0 pt its-2" data-aos="fade-up" data-aos-delay="450">
                    <div class="serv-flex">
                        <div class="art-1 img-14">
                            <img src="assets/images/icons/asesoria.svg" alt="" style="fill:#b79f5b;">
                            <h3><?php echo $SECCIONES["INICIO"]["elegir-titulo-4"][0]; ?></h3>
                        </div>
                        <div class="service-text-p">
                            <p class="text-center"><?php echo $SECCIONES["INICIO"]["elegir-subtitulo-4"][0]; ?></p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <!-- END SECTION WHY CHOOSE US -->

    <!-- START SECTION FEATURED PROPERTIES -->
    <section class="featured portfolio bg-white-2 rec-pro full-l">
        <div class="container-fluid">
            <div class="sec-title" style="text-align: center;">
                <h2 style="font-weight: bold; text-transform: none; font-family: Silka Bold!important;"><span>Propiedades en </span>preventa</h2>
                <p>Estas son nuestras propiedades en preventa</p>
            </div>
            <div class="row portfolio-items">
                <!-- For para imprimir 6 veces las propiedades destacadas-->
                <?php
                /* var_dump (count($PRODUCTOS_DESTACADOS_DICT)); */
                if(count($PRODUCTOS_DESTACADOS_DICT) === 0){
                    echo'<div style="width: 100% !important; position: relative !important;">
                        <h1 style="text-transform: none; font-weight: 700; font-size: 30px; font-family: Silka Bold!important; text-align: center; padding-bottom: 30px;">
                            No hay propiedades en preventa disponibles.
                        </h1>
                    </div>';
                }
                else{
                    for ($i = 0; $i < 6; $i++) {
                        $categoria = $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"];
                        if(!is_null($PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"])){
                            echo '                    
                            <div class="item col-xl-6 col-lg-12 col-md-12 col-xs-12 landscapes sale">
                            <div class="project-single" data-aos="fade-right" style="max-height: 270px;">
                                <div class="project-inner project-head">
                                    <div class="homes">
                                        <!-- homes img -->
                                        <a href="propiedades/' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] . '" class="homes-img">';
                            if ($categoria == "Venta") {
                                echo '<div class="homes-tag button alt sale">' . $categoria . '</div>';
                            } else {
                                echo '<div class="homes-tag button alt sale" style="background-color: #B79F5B!important;">' . $categoria . '</div>';
                            }
                            echo '
                                            <img src="' . $global_public_repo . '/' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"] . '" alt="home-1" class="img-responsive" style="height: 270px;">
                                        </a>
                                    </div>
                                </div>
                                <!-- homes content -->
                                <div class="homes-content">
                                    <!-- homes address -->
                                    <h3><a href="propiedades/' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"] . '" style="font-weight: normal;font-size: 20px;">' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"] . '</a></h3>
                                    <p class="homes-address mb-3">
                                        <a href="single-property-1.html">
                                            <i class="fa fa-map-marker"></i><span>' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_ADICIONALES_PRODUCTO"]['direccion-vivienda']['VALOR'] . '</span>
                                        </a>
                                        
                                    </p>
                                    <!-- homes List -->
                                    <ul class="homes-list clearfix pb-3 row">
                                        <li class="the-icons col-6">
                                            <i class="flaticon-bed mr-2" aria-hidden="true"></i>
                                            <span>' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_ADICIONALES_PRODUCTO"]["dormitorios"]["VALOR"] . ' Habitaciones</span>
                                        </li>
                                        <li class="the-icons col-6">
                                            <i class="flaticon-bathtub mr-2" aria-hidden="true"></i>
                                            <span>' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_ADICIONALES_PRODUCTO"]["baños"]["VALOR"] . ' Baños</span>
                                        </li>
                                        <li class="the-icons col-6">
                                            <i class="flaticon-square mr-2" aria-hidden="true"></i>
                                            <span>' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_ADICIONALES_PRODUCTO"]["total-construido"]["VALOR"] . ' m²</span>
                                        </li>
                                        <li class="the-icons col-6">
                                            <i class="flaticon-car mr-2" aria-hidden="true"></i>
                                            <span>' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_ADICIONALES_PRODUCTO"]["estacionamientos"]["VALOR"] . ' Garages</span>
                                        </li>
                                    </ul>
                                    <div class="price-properties footer pt-3 pb-0">
                                        <h3 class="title mt-3">
                                         <a href="single-property-1.html">$ ' . $PRODUCTOS_DESTACADOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"]["PRECIO"] . ' </a>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>';
                        }
                    }
                }
                
                ?>
            </div>
            <div class="bg-all">
                <a href="<?=$ref_rel?>listado-list" class="btn btn-outline-light">Ver más</a>
            </div>
        </div>
    </section>
    <!-- END SECTION FEATURED PROPERTIES -->

    <!-- START SECTION CONTACT US -->
    <section class="request info-help" id="quote">
        <div class="container">
            <div class="row">
                <div id="vue-content" class="col-lg-7 col-md-12" data-aos="fade-right">
                    <h3 class="new-h3" style="text-transform: none;">¿Listo para empezar?</h3>
                    <form id="contactform" class="contact-form" name="contactform" method="post" novalidate="">
                        <div id="success" class="successform">
                            <p class="alert alert-success font-weight-bold" role="alert">¡Su mensaje fue enviado exitosamente!</p>
                        </div>
                        <div id="error" class="errorform">
                            <p>Algo salió mal, intente actualizar y enviar el formulario nuevamente.</p>
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtNombre" required="" class="form-control input-custom input-full contact-form " name="firstname" placeholder="Nombre">
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtApellido" required="" class="form-control input-custom input-full contact-form " name="lastName" placeholder="Apellidos">
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtNumero" required="" class="form-control input-custom input-full contact-form" name="phonenumber" placeholder="Número telefónico">
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtEmail" class="form-control input-custom input-full contact-form" name="email" placeholder="Email">
                        </div>
                        <div class="form-group mb-1">
                            <textarea class="form-control textarea-custom input-full" id="ccomment" name="message" required="" rows="8" placeholder="Mensaje"></textarea>
                        </div>
                        <button type="submit" id="submit-contact" v-on:click="enviar_mensaje()" class="btn btn-primary btn-lg">Enviar mensaje</button>
                    </form>
                </div>
                <div class="col-lg-5 col-md-12 bgc <?php if(isMobileDevice()){echo 'cell';}?>" data-aos="fade-left">
                    <div class="call-info">
                        <h3 class="new-h3" style="text-transform: none;"><?php echo $SECCIONES["CONTACTO"]["Titulo-contacto"][0];?></h3>
                        <p class="mb-5"><?php echo $SECCIONES["CONTACTO"]["contenido-subtitulo"][0];?></p>
                        <ul>
                            <li>
                                <div class="info">
                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                    <p class="in-p"><?php echo $SECCIONES["CONTACTO"]["contenido-direccion"][0];?></p>
                                </div>
                            </li>
                            <li>
                                <div class="info">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                    <p class="in-p"><?php echo $SECCIONES["CONTACTO"]["contenido-telefono"][0];?></p>
                                </div>
                            </li>
                            <li>
                                <div class="info">
                                    <i class="fa fa-envelope" aria-hidden="true"></i>
                                    <p class="in-p ti"><?php echo $SECCIONES["CONTACTO"]["Contenido-correo"][0];?></p>
                                </div>
                            </li>
                            <li>
                                <div class="info cll">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    <p class="in-p ti"><?php echo $SECCIONES["CONTACTO"]["Contenido-horas"][0];?></p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION CONTACT US -->

    <!-- ARCHIVES JS -->
    <script src="<?= $ref_rel; ?>assets/js/jquery-3.5.1.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/rangeSlider.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/animate.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery-ui.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/tether.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/moment.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/bootstrap.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/mmenu.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/mmenu.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/aos.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/aos2.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/nice-select.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/slick.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/fitvids.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.waypoints.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/typed.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/search.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.counterup.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/isotope.pkgd.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/smooth-scroll.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/lightcase.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/owl.carousel.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/ajaxchimp.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/newsletter.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.form.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/jquery.validate.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/forms-2.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/color-switcher.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/searched.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/map-style2.js"></script>
    <script src="<?= $ref_rel; ?>assets/js/range.js"></script>
    <script>
        $(window).on('scroll load', function() {
            $("#header.cloned #logo img").attr("src", $('#header #logo img').attr('data-sticky-logo'));
        });
    </script>
    <script>
        var typed = new Typed('.typed', {
            strings: ["<?php echo $SECCIONES["INICIO"]["texto-imagen-primera-seccion-1"][0];?> ^2000", "<?php echo $SECCIONES["INICIO"]["texto-imagen-primera-seccion-2"][0];?> ^2000", "<?php echo $SECCIONES["INICIO"]["texto-imagen-primera-seccion-3"][0];?> ^4000"],
            smartBackspace: false,
            loop: true,
            showCursor: true,
            cursorChar: "|",
            typeSpeed: 50,
            backSpeed: 30,
            startDelay: 800
        });
    </script>

    <script>
        $('.slick-lancers').slick({
            infinite: false,
            slidesToShow: 3,
            slidesToScroll: 1,
            dots: true,
            arrows: true,
            adaptiveHeight: true,
            responsive: [{
                breakpoint: 1292,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    dots: true,
                    arrows: false
                }
            }, {
                breakpoint: 993,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    dots: true,
                    arrows: false
                }
            }, {
                breakpoint: 769,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });
    </script>
    <script>
        $('.job_clientSlide').owlCarousel({
            items: 2,
            loop: true,
            margin: 30,
            autoplay: false,
            nav: true,
            smartSpeed: 1000,
            slideSpeed: 1000,
            navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                991: {
                    items: 3
                }
            }
        });
    </script>
    <script>
        $('.style2').owlCarousel({
            loop: true,
            margin: 0,
            dots: false,
            autoWidth: false,
            autoplay: true,
            autoplayTimeout: 5000,
            responsive: {
                0: {
                    items: 2,
                    margin: 20
                },
                400: {
                    items: 2,
                    margin: 20
                },
                500: {
                    items: 3,
                    margin: 20
                },
                768: {
                    items: 4,
                    margin: 20
                },
                992: {
                    items: 5,
                    margin: 20
                },
                1000: {
                    items: 7,
                    margin: 20
                }
            }
        });
    </script>

    <script>
        $(".dropdown-filter").on('click', function() {

            $(".explore__form-checkbox-list").toggleClass("filter-block");

        });
    </script>
    <script>
        $('.home5-right-slider').owlCarousel({
            loop: true,
            margin: 30,
            dots: false,
            nav: true,
            rtl: false,
            autoplayHoverPause: false,
            autoplay: false,
            singleItem: true,
            smartSpeed: 1200,
            navText: ["<i class='fas fa-long-arrow-alt-left'></i>", "<i class='fas fa-long-arrow-alt-right'></i>"],
            responsive: {
                0: {
                    items: 1,
                    center: false
                },
                480: {
                    items: 1,
                    center: false
                },
                520: {
                    items: 2,
                    center: false
                },
                600: {
                    items: 2,
                    center: false
                },
                768: {
                    items: 2
                },
                992: {
                    items: 3
                },
                1200: {
                    items: 5
                },
                1366: {
                    items: 5
                },
                1400: {
                    items: 5
                }
            }
        });
    </script>
    <script>
        $('.slick-lancers').slick({
            infinite: false,
            slidesToShow: 4,
            slidesToScroll: 1,
            dots: true,
            arrows: false,
            adaptiveHeight: true,
            responsive: [{
                breakpoint: 1292,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    dots: true,
                    arrows: false
                }
            }, {
                breakpoint: 993,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    dots: true,
                    arrows: false
                }
            }, {
                breakpoint: 769,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });
    </script>

    <!-- Slider Revolution scripts -->
    <script src="<?= $ref_rel; ?>assets/revolution/js/jquery.themepunch.tools.min.js"></script>
    <script src="<?= $ref_rel; ?>assets/revolution/js/jquery.themepunch.revolution.min.js"></script>
    <!-- MAIN JS -->
    <script src="<?=$ref_rel;?>assets/js/script.js"></script>
    </div>


</div>