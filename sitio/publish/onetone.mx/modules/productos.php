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
    $num_productos = count($RESULTADOS);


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
    //var_dump($RESULTADOS);
?>
<!-- Shop Content Starts -->
<section class="shop-content" ng-controller="buscador_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="shop-sidebar">
                    <form action="#">
                        <input id="txt-busqueda" type="text" class="search-input principal" placeholder="Buscar" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Buscar'" value="<?php echo $_REQUEST["b"]; ?>">
                        <a type="submit" class="search-button" ng-click="reelanzar_busqueda();"><i class="fa fa-search"></i></a>
                    </form>

                    <div class="categories">
                        <div class="title">
                            <h4 class="principal">Categorías</h4>
                        </div>
                        <ul>
                            <?php
                            for ($i=0; $i < count($CATEGORIAS) ; $i++) {
                                $selected = "";
                                if ($_REQUEST["c"] == $CATEGORIAS[$i]["CATEGORIA"]) {
                                    $selected = "checked";
                                }
                                echo '<li class="cat-item cat-item-22">';
                                echo '    <label>';
                                echo '        <input ng-click="cambiar_categoria(\''.$CATEGORIAS[$i]["CATEGORIA"].'\', \''.$_REQUEST["c"].'\');" type="checkbox" id="chk-categorias" value="'.$CATEGORIAS[$i]["CATEGORIA"].'" name="cate" '.$selected .'>';
                                echo '        <span class="secundario">'.$CATEGORIAS[$i]["CATEGORIA"].'</span>';
                                echo '        <span class="count"></span>';
                                echo '    </label>';
                                echo '</li>';
                            }
                        ?>
                        </ul>
                    </div>
                    
                <!--    
                    <div class="colors">
                        <div class="title">
                            <h4>COLORS</h4>
                        </div>
                        <ul>
                            <li><span class="circle black"></span> Black</li>
                            <li><span class="circle blue"></span> Blue</li>
                            <li><span class="circle grey"></span> Grey</li>
                            <li><span class="circle green"></span> Green</li>
                            <li><span class="circle yellow"></span> Yellow</li>
                            <li><span class="circle red"></span> Red</li>
                        </ul>
                    </div>
                    <div class="size">
                        <div class="title">
                            <h4>SIZE</h4>
                        </div>
                        <ul>
                            <li>L</li>
                            <li>M</li>
                            <li>S</li>
                            <li>XL</li>
                            <li>XXL</li>
                        </ul>
                    </div>
                -->    
                    <div class="price">
                        <div class="title">
                            <h4 class="principal">Precio</h4>
                        </div>
                        <!--
                        <ul>
                            <li>All</li>
                            <li>$0 - $20</li>
                            <li>$20 - $60</li>
                            <li>$60 - $100</li>
                            <li>$100 - $150</li>
                            <li>$150 - $200</li>
                        </ul>
                        -->
                        <div>
                            <input class="secundario" type="text" name="price-min" id="pmin" size="5" value="$ <?php echo $precio_min; ?>">
                            <i class="ti-minus"></i>
                            <input class="secundario" type="text" name="price-max" id="pmax" size="5" value="$ <?php echo $precio_max; ?>">  
                            <br>
                            <br>
                            <a href="#" class="template-btn2 principal" ng-click="reelanzar_busqueda();">Buscar<span>⇀</span></a>   
                        </div> 
                    </div>
                <!--
                    <div class="reset">
                        <div class="title">
                            <h4>RESET</h4>
                        </div>
                    </div>
                -->
                </div>
            </div>

            <div class="col-lg-9" ng-controller="carrito_controller" ng-init="draw_span_agregados();">
                <div class="shop-items-top d-flex justify-content-between">
                    <div class="left"><span class="secundario"><?php echo $num_productos; ?> Ítems</span></div>
                    <!-- <div class="dropdown">
                        <button class="drop-btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Ordenar
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Nombre</a>
                            <a class="dropdown-item" href="#">Precio</a>
                            <a class="dropdown-item" href="#">Lo más vendido</a>
                        </div>
                    </div> -->
                </div>

                <div class="shop-items">
                    <div class="row">
                        <?php
                        foreach ($RESULTADOS as $key => $value) {
                            $reponse = file_get_contents($global_apiserver.'/public/ecommerce/variantes_producto/?id='.$value["ID"], false, $context);
                            $tallas = json_decode($reponse, true)["data"];
                            $sizes = ["xs","s","m","l","xl"];
                            echo '<div class="col-lg-4 col-md-6">
                            <div class="single-cart-item active">
                                <div class="single-cart-image">
                                    <a href="'.$ref_rel . 'producto/' . $value["PERMALINK"] .'">
                                        <img class="image-item-01 item-active" src="'.$global_public_repo . '/' . $value["IMAGEN"].'" alt="'.$value["ALT_IMAGEN"].'">
                                    </a>
                                </div>
    
                                <div class="single-cart-content">
                                    <div class="cart-content-left">
                                        <h5>
                                            <a class="principal" href="'.$ref_rel . 'producto/' . $value["PERMALINK"] .'">'.$value["NOMBRE"].'</a>
                                        </h5>
                                        <ul class="cart-size">';
                                $principal = true;
                                $disponibilidad = 0;
                                $talla_principal = 0;
                                foreach ($sizes as $key2 => $value2) {
                                   if ($principal && $tallas[$key2]["EXISTENCIAS"] > 0) {
                                        echo '  <li variant="'.$tallas[$key2]["ID"].'" key="'.$tallas[$key2]["ID_PRODUCTO"].'" class="sizes_'.$tallas[$key2]["ID_PRODUCTO"].' active"><span class="principal">'.$value2.'</span></li>';
                                        $principal = false;
                                        $talla_principal = $tallas[$key2]["ID"];
                                    } 
                                    elseif ($tallas[$key2]["EXISTENCIAS"] == 0) {
                                        echo '  <li><span class="principal no-stock">'.$value2.'</span></li>';
                                        $disponibilidad++;
                                    }
                                    else {
                                        echo   '<li variant="'.$tallas[$key2]["ID"].'" key="'.$tallas[$key2]["ID_PRODUCTO"].'" class="sizes_'.$tallas[$key2]["ID_PRODUCTO"].'"><span class="principal">'.$value2.'</span></li>';

                                    }
                                }
                                echo '  </ul>
                                        <span id="span-carrito-'.$value["ID"].'" class="span-agregado-a-carrito" style="display: none;">Added to you Cart</span> 
                                    </div>
    
                                    <div class="cart-content-right">
                                        <span class="current-price principal">$'.$value["PRECIO"].'</span>';
                                if ($value["PRECIO_ORIGINAL"]) {
                                    echo        '<span class="old-price principal">$'.$value["PRECIO_ORIGINAL"].'</span>';
                                }        
                                echo    '</div>
                                </div>
                                &nbsp;
                                <div class="single-cart-button">';
                                if ($disponibilidad == 5) {
                                    echo '<span class="secundario">Producto no disponible</span>';
                                } else {
                                    echo '<a id="add-carrito-'.$value["ID"].'" variant="'.$talla_principal.'" class="cart-button floating-icon-1 secundario add-carrito">Añadir a carrito <span>&rharu;</span></a>';
                                }
                                echo '</div>
                            </div>
                        </div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shop Content End -->
