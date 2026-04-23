<?php
    $data = array(
        'b'=>$_REQUEST["b"],
        'c'=>$_REQUEST["c"],
        'p1'=>$_REQUEST["p1"],
        'p2'=>$_REQUEST["p2"]
    );
    $opts = [
        "http" => [
          "method" => "GET",
          "header" => 
          "token: ".$token." \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $reponse = file_get_contents($global_apiserver.'/public/ecommerce/buscar/?'.http_build_query($data), false, $context);
    $RESULTADOS = json_decode($reponse, true)["data"];


    $precio_min = $PRECIO_MAX_MIN["MIN"];
    $precio_max = $PRECIO_MAX_MIN["MAX"];


    if ($_REQUEST["p1"] != "" && $_REQUEST["p2"] != "") {
        
        if ($_REQUEST["p1"] != "") {
            $precio_min = $_REQUEST["p1"];
        }

        if ($_REQUEST["p2"] != "") {
            $precio_max = $_REQUEST["p2"];
        }
    }
    
?>


<div class="banner-wrapper has_background" style="margin-top: 90px; background-color: #fff;">
    <div class="kreen-heading style-01" style="padding-top: 20px; padding-bottom: 10px;">
        <div class="heading-inner">
             <h3 class="title text-center"> 
               Tienda
            </h3>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
            <ul class="trail-items breadcrumb">
                <li class="trail-item trail-begin"><a href="."><span>Inicio</span></a></li>
                <li class="trail-item trail-end active"><span>Tienda</span>
                </li>
            </ul>
        </div>
        </div>
    </div>
</div>
<div class="main-container shop-page left-sidebar" ng-controller="tienda_controller" ng-init="init();">
<div class="container-fluid" style="padding-left: 25px; padding-right: 25px;" ng-controller="carrito_controller" ng-init="draw_span_agregados();">
    <div class="row" >
        <div class="main-content col-xl-9 col-lg-8 col-md-8 col-sm-12 has-sidebar">
            <div class="shop-control shop-after-control" style="padding-top: 0px; padding-bottom: 30px;">
                <!-- <nav class="kreen-pagination">
                    <span class="page-numbers current">1</span>
                    <a class="page-numbers" href="#">2</a>
                    <a class="next page-numbers" href="#">Next</a>
                </nav> -->
                <p class="kreen-result-count">Mostrando <?php echo count($RESULTADOS); ?> resultados</p>
            </div>
            <div class=" auto-clear kreen-products style-04">
                <ul class="row products columns-3" id="ul-resultados-busqueda">

                    <?php
                        for ($i=0; $i < count($RESULTADOS); $i++) { 
                            echo '<li class="product-item wow fadeInUp product-item rows-space-30 col-bg-4 col-xl-4 col-lg-6 col-md-6 col-sm-12 col-ts-12 style-01 post-30 product type-product status-publish has-post-thumbnail product_cat-light product_cat-bed product_cat-specials product_tag-light product_tag-table product_tag-sock last instock featured downloadable shipping-taxable purchasable product-type-simple"';
                            echo 'data-wow-duration="1s" data-wow-delay="0ms" data-wow="fadeInUp">';
                            echo '    <div class="product-inner tooltip-left">';
                            echo '        <div class="product-thumb">';
                            echo '            <a class="thumb-link" href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'">';
                            echo '                <img class="img-responsive"';
                            echo '                     src="'.$global_public_repo . '/' . $RESULTADOS[$i]["IMAGEN"].'"';
                            echo '                     alt="'.$RESULTADOS[$i]["ALT_IMAGEN"].'" width="600" height="778">';
                            echo '            </a>';
                            echo '            <a href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'" class="button yith-wcqv-button" data-product_id="24">Quick View</a>';
                            echo '            <div class="group-button">';
                            echo '                <a href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'" class="button yith-wcqv-button">Quick View</a>';
                            echo '                <div class="add-to-cart">';
                            echo '                    <a ng-click="agregar_a_carrito('.$RESULTADOS[$i]["ID"].');" class="button product_type_simple add_to_cart_button">Add to';
                            echo '                        cart</a>';
                            echo '                </div>';
                            echo '            </div>';
                            echo '        </div>';
                            echo '        <div class="product-info equal-elem">';
                            echo '            <h3 class="product-name product_title">';
                            echo '                <a href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'">'.$RESULTADOS[$i]["NOMBRE"].'</a>';
                            echo '            </h3>';
                            echo '            <span class="price">';
                            if ($RESULTADOS[$i]["PRECIO_ORIGINAL"]) {
                                echo '<del><span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$RESULTADOS[$i]["PRECIO_ORIGINAL"].'</span></del> ';
                            }
                            echo '<span class="kreen-Price-amount amount"><span class="kreen-Price-currencySymbol">$</span>'.$RESULTADOS[$i]["PRECIO"].'</span></span>';
                            echo '                   <div class="rating-wapper nostar">';
                            echo                            $RESULTADOS[$i]["CATEGORIA"];
                            echo '                           <br>';
                            echo '                           <span id="span-bolsa-'.$RESULTADOS[$i]["ID"].'" class="span-agregado-a-bolsa" style="display: none;">Agregado a bolsa</span>';
                            echo '                       </div>';
                            echo '        </div>';
                            echo '        <div class="group-button">';
                            echo '            <div class="group-button-inner">';
                            echo '                <a href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'" class="button yith-wcqv-button">Quick View</a>';
                            echo '                <div class="add-to-cart">';
                            echo '                    <a href="'.$ref_rel . 'producto/' . $RESULTADOS[$i]["PERMALINK"] .'" class="button product_type_variable add_to_cart_button">Select';
                            echo '                        options</a>';
                            echo '                </div>';
                            echo '            </div>';
                            echo '        </div>';
                            echo '    </div>';
                            echo '</li>';
                        }

                    ?>
                    
                </ul>
            </div>
            <div class="shop-control shop-after-control">
                <!-- <nav class="kreen-pagination">
                    <span class="page-numbers current">1</span>
                    <a class="page-numbers" href="#">2</a>
                    <a class="next page-numbers" href="#">Next</a>
                </nav> -->
                <p class="kreen-result-count">Mostrando <?php echo count($RESULTADOS); ?> resultados</p>
            </div>
        </div>
        <div class="sidebar col-xl-3 col-lg-4 col-md-4 col-sm-12">
            <div id="widget-area" class="widget-area shop-sidebar" style="padding: 0px 20px;">
                <div id="kreen_product_search-2" class="widget kreen widget_product_search">
                    <form class="kreen-product-search">
                        <input id="txt-busqueda" class="search-field" placeholder="Buscar productos" value="<?php echo $_REQUEST["b"]; ?>" name="s" type="search">
                        <button type="submit" value="Search" ng-click="reelanzar_busqueda();">Search</button>
                    </form>
                </div>
                <div id="kreen_product_categories-3" class="widget kreen widget_product_categories"><h2
                        class="widgettitle">Filtro por categorías<span class="arrow"></span></h2>
                    <ul class="product-categories">
                        <?php
                            for ($i=0; $i < count($CATEGORIAS) ; $i++) {
                                $selected = "";
                                if ($_REQUEST["c"] == $CATEGORIAS[$i]["CATEGORIA"]) {
                                    $selected = "checked";
                                }
                                echo '<li class="cat-item cat-item-22">';
                                echo '    <label>';
                                echo '        <input ng-click="cambiar_categoria(\''.$CATEGORIAS[$i]["CATEGORIA"].'\');" type="checkbox" id="chk-categorias" value="'.$CATEGORIAS[$i]["CATEGORIA"].'" name="cate" '.$selected .'>';
                                echo '        <span>'.$CATEGORIAS[$i]["CATEGORIA"].'</span>';
                                echo '        <span class="count"></span>';
                                echo '    </label>';
                                echo '</li>';
                            }
                        ?>
                    </ul>
                </div>
                <div id="kreen_price_filter-2" class="widget kreen widget_price_filter"><h2
                        class="widgettitle">Filtrar por precio<span class="arrow"></span></h2>
                    <form>
                        <div class="price_slider_wrapper">
                            <div data-label-reasult="Range:" data-min="<?php echo $PRECIO_MAX_MIN["MIN"]; ?>" data-max="<?php echo $PRECIO_MAX_MIN["MAX"]; ?>" data-unit="$"
                                 class="price_slider" data-value-min="<?php echo $precio_min; ?>" data-value-max="<?php echo $precio_max; ?>">
                            </div>
                            <button type="button" class="button" ng-click="reelanzar_busqueda();" style="position: relative; top: 25px;">Filtrar</button>
                            <div class="price_slider_amount">
                                
                                <div class="price_label">
                                    Precio:<span id="pmin" class="from"> $ <?php echo $precio_min; ?></span> — <span id="pmax" class="to"> $ <?php echo$precio_max; ?></span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!-- .widget-area -->
        </div>
    </div>
</div>
</div>