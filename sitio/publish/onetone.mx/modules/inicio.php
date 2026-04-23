<?php
    //var_dump($SECCIONES["PRINCIPAL"]);
?>
<!-- Banner Starts --> 
<section class="home-2-banner" ng-controller="home_controller" ng-init="init();">
    <video id="video" style="height: auto;width: 1265px;" src="./assets/videos/siihil.mp4" id="xdivisionBgVideo" autoplay loop playsinline muted>
      </video>      
</section>
<!-- Banner End -->

<!-- Collection Starts -->
<section class="collection-area section-padding-both2">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 align-self-center">
                <div class="collection-content">
                    <div class="section-title">
                        <h2 class="collection-h2 principal"><?php echo $SECCIONES["PRINCIPAL"]["primera-seccion-titulo"][0]; ?></h2>
                    </div>
                    <p class="secundario"><?php echo $SECCIONES["PRINCIPAL"]["primera-seccion-desc"][0]; ?></p>
                    <div class="btn-margin-top">
                        <a href="" class="template-btn2 principal"><?php echo $SECCIONES["PRINCIPAL"]["primera-seccion-boton"][0]; ?> <span>&rharu;</span></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 offset-lg-1 fadeInRight">
                <div class="collection-image">
                    <div class="collection-bg"></div>
                </div>                
            </div>
        </div>
    </div>
</section>
<!-- Collection End -->

<!-- Picks Starts -->
<section class="picks-area section-padding-both">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <h2 class="principal"><?php echo $SECCIONES["PRINCIPAL"]["productos-titulo"][0]; ?></h2>
                        <p class="secundario"><?php echo $SECCIONES["PRINCIPAL"]["productos-texto"][0]; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="tab-accordion picks-tab text-center">
                        <div class="tab">
                            <ul>
                            </ul>
                        </div>
                    </div>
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
    
            <!-- <div class="text-center">
                <a href="#" class="template-btn2">Ver más...<span>&rharu;</span></a>
            </div> -->
        </div>
</section>
<!-- Picks End -->

<!-- Newsletter Starts -->
<section class="newsletter-area section-padding-both" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["newsletter-img"][0]; ?>)">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title">
                    <h2 class="principal"><?php echo $SECCIONES["PRINCIPAL"]["newsletter-titulo"][0]; ?></h2>
                </div>
                <p class="secundario"><?php echo $SECCIONES["PRINCIPAL"]["newsletter-desc"][0]; ?></p>
                <form>
                    <input id="txt-email" type="email" class="common-input principal" placeholder="Correo electrónico" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Your Email Address Here'" required="">
                    <button type="submit" id="suscribir"><span>&rharu;</span></button>
                </form>
            </div>
        </div>
    </div>
</section>