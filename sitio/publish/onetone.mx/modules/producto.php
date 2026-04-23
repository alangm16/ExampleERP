<!-- Banner Starts -->
<?php
$opts = [
        "http" => [
          "method" => "GET",
          "header" => 
          "token: ".$token." \r\n"
        ]
    ];  
    $context = stream_context_create($opts);
    $reponse = file_get_contents($global_apiserver.'/public/ecommerce/variantes_producto/?id='.$ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"], false, $context);
    $tallas = json_decode($reponse, true)["data"];
    //var_dump($ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]);
?>
<section class="cart-banner" ng-controller="producto_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="col-lg-3" style="top: 50px;">
                <div class="cart-banner-left">
                    <div class="left-title mb-5">
                        <h3><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h3>
                        <h4><?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["CATEGORIA"]; ?></h4>
                    </div>
                    <div class="price mb-5">
                        <h2>$<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></h2>
                    </div>
                    <!-- <div class="color mb-5">
                        <h4>Color</h4>
                        <ul class="mt-3">
                            <li class="active"><span class="color1"></span></li>
                            <li><span class="color2"></span></li>
                            <li><span class="color3"></span></li>
                            <li><span class="color4"></span></li>
                        </ul>
                    </div> -->
                    <!-- <div class="size mb-5">
                        <h4>Select your size</h4>
                        <ul>
                            <li><span>xs</span></li>
                            <li><span>s</span></li>
                            <li><span>m</span></li>
                            <li><span>L</span></li>
                        </ul>
                    </div> -->
                    <div class="left-image d-flex small-slider">
                        <?php
                        for ($i=0; $i < count($ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"]) ; $i++) {
                            echo '<div class="image" style="background-image: url('.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"].');">';
                                echo '<div class="hover-state">';
                                    echo '<a href="'.$global_public_repo.'/foto_producto/'. $ECOMMERCE_PRODUCTO["FOTOS_PRODUCTO"][$i]["IMAGEN"].'"><i class="fa fa-search"></i></a>';
                                echo '</div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 order-1 order-lg-2">
                <div class="banner-image big-slider">
                    <div class="cart-page-banner-bg" style="background-image: url(<?php echo $global_public_repo.'/'. $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>);"></div>
                </div>
            </div>
            <div class="col-lg-5 align-self-center order-3">
                <div class="banner-right mb-5">
                    <div class="quantity mb-5">
                        <h4>Piezas</h4>
                        <ul>
                            <li><span><i key="<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="ti-minus" ng-click="menos()"></i></span></li>
                            <li><span id="quantity">1</span></li>
                            <li><span><i key="<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" class="ti-plus" ng-click="mas()"></i></span></li>
                        </ul>
                         <div class="single-cart-item" style="margin-top: 20px;">
                            <div class="single-cart-content">
                                <div class="cart-content-left">
                                <ul class="cart-size">
                                    <?php
                                        $sizes = ["xs","s","m","l","xl"];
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
                                    ?>
                                </ul>
                                <?php
                                    if ($disponibilidad==5) {
                                        echo '<br>
                                              <p>Producto actualmente no disponible</p>';
                                    }
                                ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="right-button mt-40">
                        <a id="" class="template-btn2 on2<?php if($disponibilidad==5){echo ' no-stock" style="color: grey;';} ?>">Comprar ahora <span>&rharu;</span></a>
                        <br>
                        <a id="add_cart" variant="<?php echo $talla_principal ?>" class="add-carrito template-btn2 on2<?php if($disponibilidad==5){echo ' no-stock" style="color: grey;';} ?>">Añadir a carrito <span>&rharu;</span></a>
                        <br>
                        <br>
                        <input id="span-carrito-<?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" type="text" class="span-agregado-a-carrito" style="text-align: center; display: none;" disabled value="Added to you Cart">
                    </div>

    

                    <div class="tab-content">
                        <!-- <div class="tab-one-content lost">
                            <div class="review-top d-flex justify-content-between mb-5">
                                <div class="name"><h6>Cloth Materials</h6></div>
                                <div class="ratings">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star diff-star"></i>
                                    <i class="fa fa-star diff-star"></i>
                                </div>
                                <div class="time"><span>7 minutes ago</span></div>
                            </div>
                            <div class="review-bottom d-flex justify-content-between">
                                <div class="paragraph">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In rhoncus augue nibh, at ullamcorper orci ullamcorper ut.</p>
                                </div>
                                <div class="by"><span>By Nicole</span></div>
                            </div>
                        </div> -->
                        <div class="tab-second-content lost active">
                            <?php echo $ECOMMERCE_PRODUCTO["DATOS_GENERALES_PRODUCTO"]["DESCRIPCION"]; ?>
                                <!-- <li>V-neck</li>
                                <li>Zip fastening</li>
                                <li>Sleeveless style</li>
                                <li>Functional pockets</li>
                                <li>Regular fit</li>
                                <li>Just select your usual size</li> -->

                        </div>

                        <!-- <div class="tab-three-content lost">
                            <table>
                                <tr>
                                    <th>Size</th>
                                    <th colspan="2">Small</th>
                                    <th>Medium</th>
                                    <th>Large</th>
                                </tr>
                                <tr>
                                    <td>To fit burst</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                </tr>
                                <tr>
                                    <td>To fit waist</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                </tr>
                                <tr>
                                    <td>To fit hips</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                    <td>33 / 84 cm</td>
                                </tr>
                            </table>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Banner End -->

<!-- Related Section Starts -->
<section class="related-section section-padding-top3">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2>Related</h2>
            </div>
        </div>
        <div class="tab-content">
                <div class="tab-one-content lost active">
                    <div class="row" ng-controller="carrito_controller" ng-init="draw_span_agregados();">
                        <div class="col-lg-3 col-md-6">
                            <div class="single-cart-item  active">
                                <div class="single-cart-image">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">
                                        <img class="image-item-01 item-active" src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="<?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">
                                    </a>    
                                </div>
                                <!-- <span class="love-icon"><i class="fa fa-heart"></i></span> -->
    
                                <div class="single-cart-content">
                                    <div class="cart-content-left">
                                        <h5 class="principal"><?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h5>
                                    </div>
    
                                    <div class="cart-content-right">
                                        <span class="current-price principal">$<?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
                                        <span class="old-price principal"><?php if($PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]){ echo '$' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"];} ?></span>
                                    </div>
                                </div>

                                <div class="single-cart-button">
                                    <a class="cart-button secundario" href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">Ver</a>
                                    <input id="span-carrito-<?php echo $PRINCIPAL_PRODUCTO_DICT[0]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" type="text" class="span-agregado-a-carrito" style="width: 150px; display: none;" disabled value="Added to you Cart">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-lg-3 col-md-6">
                            <div class="single-cart-item  active">
                                <div class="single-cart-image">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">
                                        <img class="image-item-01 item-active" src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="<?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">>
                                    </a> 
                                </div>
                                <!-- <span class="love-icon"><i class="fa fa-heart"></i></span> -->
    
                                <div class="single-cart-content">
                                    <div class="cart-content-left">
                                        <h5 class="principal"><?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h5>
                                    </div>
    
                                    <div class="cart-content-right">
                                        <span class="current-price principal">$<?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
                                        <span class="old-price principal"><?php if($PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]){ echo '$' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"];} ?></span>
                                    </div>
                                </div>
    
                                <div class="single-cart-button">
                                        <a class="cart-button secundario" href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">Ver</a>
                                        <input id="span-carrito-<?php echo $PRINCIPAL_PRODUCTO_DICT[1]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" type="text" class="span-agregado-a-carrito" style="width: 150px; display: none;" disabled value="Added to you Cart">
                                    </div>
                            </div>
                        </div>
    
                        <div class="col-lg-3 col-md-6">
                            <div class="single-cart-item active">
                                <div class="single-cart-image">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">
                                        <img class="image-item-01 item-active" src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="<?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">>
                                    </a> 
                                </div>
                                <!-- <span class="love-icon"><i class="fa fa-heart"></i></span> -->
    
                                <div class="single-cart-content">
                                    <div class="cart-content-left">
                                        <h5 class="principal"><?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h5>
                                    </div>
    
                                    <div class="cart-content-right">
                                        <span class="current-price principal">$<?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
                                        <span class="old-price principal"><?php if($PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]){ echo '$' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"];} ?></span>
                                    </div>
                                </div>
    
                                <div class="single-cart-button">
                                        <a class="cart-button secundario" href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">Ver</a>
                                       <input id="span-carrito-<?php echo $PRINCIPAL_PRODUCTO_DICT[2]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" type="text" class="span-agregado-a-carrito" style="width: 150px; display: none;" disabled value="Added to you Cart">
                                    </div>
                            </div>
                        </div>
    
                        <div class="col-lg-3 col-md-6">
                            <div class="single-cart-item active">
                                <div class="single-cart-image">
                                    <a href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">
                                        <img class="image-item-01 item-active" src="<?php echo $global_public_repo . '/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["IMAGEN"]; ?>" alt="<?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">>
                                    </a> 
                                </div>
                                <!-- <span class="love-icon"><i class="fa fa-heart"></i></span> -->
    
                                <div class="single-cart-content">
                                    <div class="cart-content-left">
                                        <h5 class="principal"><?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["NOMBRE"]; ?></h5>
                                    </div>
    
                                    <div class="cart-content-right">
                                        <span class="current-price principal">$<?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO"]; ?></span>
                                        <span class="old-price principal"><?php if($PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"]){ echo '$' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PRECIO_ORIGINAL"];} ?></span>
                                    </div>
                                </div>
    
                                <div class="single-cart-button">
                                        <a class="cart-button secundario" href="<?php echo $ref_rel . 'producto/' . $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["PERMALINK"]; ?>">Ver</a>
                                        <input id="span-carrito-<?php echo $PRINCIPAL_PRODUCTO_DICT[3]["DATOS_GENERALES_PRODUCTO"]["ID"]; ?>" type="text" class="span-agregado-a-carrito" style="width: 150px; display: none;" disabled value="Added to you Cart">
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</section>
<!-- Related Section End -->