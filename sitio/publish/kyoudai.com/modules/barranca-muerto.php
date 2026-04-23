<!-- ENTREGA INMEDIATA AREA START -->
<div id="inmediatas" class="ltn__upcoming-project-area section-bg-1--- bg-image-top pt-115 pb-65" data-bs-bg="<?=$ref_rel;?>assets/img/bg/24.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2--- text-center---">
                        <h1 class="section-title  white-color"><?php echo $SECCIONES["DESARROLLOS"]["d-inmediatas-titulo"][0]; ?></h1>
                    </div>
                </div>
            </div>
            <div class="row ltn__upcoming-project-slider-1-active slick-arrow-3 contenedor-proyectos">

                <!-- entrega-inmediata-item 1-->
                <div id="inmediata-1" class="col-lg-12">
                    <div class="ltn__upcoming-project-item">
                        <div class="row">
                            <!-- Haciendo el llamamiento a la api -->
                            <?php
                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-inmediata1-detalles"][0], $caracteristicasProyecto);
                                preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                            ?>
                            <div class="col-lg-7">
                                <div class="ltn__upcoming-project-img ltn_upcoming-project-img__custom ltn_upcoming-project-img__custom--column-direction">

                                    <!-- Título del projecto en móvil -->
                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="animated fadeIn"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="animated fadeIn"><?php echo $tituloSolo[1][0] ?></h1>
                                    <?php endif; ?>
                                    

                                    <div class="product-slide-desarrollos">
                                        <button class="product-slide-desarrollos__anterior">
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                        <div class="product-slide-desarrollos__slides">
                                            
                                            <img class="animated fadeIn" src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img-1"][0]; ?>" alt="#">
                                            <img class="animated fadeIn" src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img-2"][0]; ?>" alt="#">
                                            <img class="animated fadeIn" src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img-3"][0]; ?>" alt="#">
                                            <img class="animated fadeIn" src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img-4"][0]; ?>" alt="#">
                                            <img class="animated fadeIn" src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img-5"][0]; ?>" alt="#">
                                            
                                        </div>

                                        <button class="product-slide-desarrollos__siguiente">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>

                                        <div role="tablist" class="product-slide-desarrollos__indicadores"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 section-bg-1">
                                <div class="ltn__upcoming-project-info ltn__menu-widget ltn__menu-widget--fs-14">

                                    <!-- Título del projecto en escritorio -->
                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="animated fadeIn"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="animated fadeIn"><?php echo $tituloSolo[1][0] ?></h1>
                                    <?php endif; ?>
                                    
                                    <h3>Descripción</h3>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][1], $descripcion); ?>
                                        <p class="mb-30 animated fadeIn"><?php echo $descripcion[1][0] ?></p>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][1], $descripcionSolo); ?>
                                        <p class="mb-30 animated fadeIn"><?php echo $descripcionSolo[1][0] ?></p>    
                                    <?php endif; ?>

                                    <ul class="mt">
                                        <?php $contador = 0; ?>
                                        <?php foreach($caracteristicasProyecto[0] as $key => $caracteristica): ?>
                                            <?php preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristica, $texto); ?>
                                            <?php if (count($texto[1]) > 0): ?>
                                                <?php
                                                    preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristica, $textoSegundo);
                                                    $contador++; 
                                                ?>
                                                <!--<li ><?php echo $texto[1][0]; ?><span class="text-secondary"><?php echo $textoSegundo[1][0]; ?></span></li>-->
                                            <?php else: ?>
                                                <?php if ($key > 0): ?>
                                                    <?php
                                                        preg_match_all("/<li>(.*?)<\/li>/", $caracteristica, $textoSolo);
                                                        $contador++;
                                                    ?>
                                                    <li class="animated fadeIn"><?php echo $textoSolo[1][0]; ?><span class="text-secondary"></span></li>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                        <!-- <li >1. Nombre: <span class="text-secondary"><?php echo $SECCIONES["INICIO"]["nombre-proyecto"][0]; ?></span></li>
                                        <li >2. Precio: <span class="text-secondary">$<?php echo $SECCIONES["INICIO"]["precio-proyecto"][0]; ?></span></li>
                                        <li >3. Niveles: <span class="text-secondary"><?php echo $SECCIONES["INICIO"]["niveles-proyecto"][0]; ?></span></li>
                                        <li >4. Construcción: <span class="text-secondary"><?php echo $SECCIONES["INICIO"]["construccion-proyecto"][0]; ?></span></li>
                                        <li >5. Recamaras: <span class="text-secondary"><?php echo $SECCIONES["INICIO"]["recamaras-proyecto"][0]; ?></span></li>
                                        <li >5. Baños: <span class="text-secondary"><?php echo $SECCIONES["INICIO"]["banos-proyecto"][0]; ?></span></li> -->
                                    </ul>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][2], $descripcion); ?>
                                        <p class="mt-30 animated fadeIn"><?php echo $descripcion[1][0] ?></p>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][2], $descripcionSolo); ?>
                                        <p class="mt-30 animated fadeIn"><?php echo $descripcionSolo[1][0] ?></p>    
                                    <?php endif; ?>
                                    <!-- <div class="btn-wrapper animated"> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end entrega-inmediata-item 1 -->
            </div>
        </div>
    </div>
<!-- ENTREGA INMEDIATA AREA END -->