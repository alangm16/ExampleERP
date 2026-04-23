<!-- ENTREGADOS AREA START -->
<div id="entregados" class="ltn__upcoming-project-area section-bg-1--- bg-image-top pt-115 pb-65" data-bs-bg="<?=$ref_rel;?>assets/img/bg/22.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2--- text-center---">
                        <h1 class="section-title  white-color"><?php echo $SECCIONES["DESARROLLOS"]["d-entregados-titulo"][0]; ?></h1>
                    </div>
                </div>
            </div>
            <div class="row ltn__upcoming-project-slider-1-active slick-arrow-3 contenedor-proyectos">

                <!-- entregado-item 1-->
                <div id="entregado-1" class="col-lg-12">
                    <div class="ltn__upcoming-project-item">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="ltn__upcoming-project-img ltn_upcoming-project-img__custom">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-entregado1-img"][0]; ?>" alt="#">
                                </div>
                            </div>
                            <div class="col-lg-5 section-bg-1">
                                <div class="ltn__upcoming-project-info ltn__menu-widget">
                                    <?php
                                        preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado1-detalles"][0], $caracteristicasProyecto);
                                        preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                    ?>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSolo[1][0] ?></h1>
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
                                                    <li ><?php echo $textoSolo[1][0]; ?><span class="text-secondary"></span></li>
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
                                    <div class="btn-wrapper animated">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end entregado-item 1 -->

                <!-- entregado-item 2-->
                <div id="entregado-2" class="col-lg-12">
                    <div class="ltn__upcoming-project-item">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="ltn__upcoming-project-img ltn_upcoming-project-img__custom">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-entregado2-img"][0]; ?>" alt="#">
                                </div>
                            </div>
                            <div class="col-lg-5 section-bg-1">
                                <div class="ltn__upcoming-project-info ltn__menu-widget">
                                    <?php
                                        preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-entregado2-detalles"][0], $caracteristicasProyecto);
                                        preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                    ?>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSolo[1][0] ?></h1>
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
                                                    <li ><?php echo $textoSolo[1][0]; ?><span class="text-secondary"></span></li>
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
                                    <div class="btn-wrapper animated">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end entregado-item 2 -->
            </div>
        </div>
    </div>
<!-- ENTREGADOS AREA END -->

<!-- PREVENTAS AREA START -->
<div id="preventas" class="ltn__upcoming-project-area section-bg-1--- bg-image-top pt-115 pb-65" data-bs-bg="<?=$ref_rel;?>assets/img/bg/23.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2--- text-center---">
                        <h1 class="section-title  white-color"><?php echo $SECCIONES["DESARROLLOS"]["d-preventas-titulo"][0]; ?></h1>
                    </div>
                </div>
            </div>
            <div class="row ltn__upcoming-project-slider-1-active slick-arrow-3 contenedor-proyectos">

                <!-- preventa-item 1-->
                <div id="preventa-1" class="col-lg-12">
                    <div class="ltn__upcoming-project-item">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="ltn__upcoming-project-img ltn_upcoming-project-img__custom">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-preventa1-img"][0]; ?>" alt="#">
                                </div>
                            </div>
                            <div class="col-lg-5 section-bg-1">
                                <div class="ltn__upcoming-project-info ltn__menu-widget">
                                    <?php
                                        preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-preventa1-detalles"][0], $caracteristicasProyecto);
                                        preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                    ?>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSolo[1][0] ?></h1>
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
                                                    <li ><?php echo $textoSolo[1][0]; ?><span class="text-secondary"></span></li>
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
                                    <div class="btn-wrapper animated">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end preventa-item 1 -->
            </div>
        </div>
    </div>
<!-- PREVENTAS AREA END -->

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
                            <div class="col-lg-7">
                                <div class="ltn__upcoming-project-img ltn_upcoming-project-img__custom">
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DESARROLLOS"]["d-inmediata1-img"][0]; ?>" alt="#">
                                </div>
                            </div>
                            <div class="col-lg-5 section-bg-1">
                                <div class="ltn__upcoming-project-info ltn__menu-widget">
                                    <?php
                                        preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["DESARROLLOS"]["d-inmediata1-detalles"][0], $caracteristicasProyecto);
                                        preg_match_all("/<strong>(.*?)<\/strong>/", $caracteristicasProyecto[0][0], $titulo);
                                    ?>

                                    <?php if (count($titulo[1]) > 0): ?>
                                        <?php preg_match_all("/<\/strong>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSegundo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSegundo[1][0] ?></h1>
                                    <?php else: ?>
                                        <?php preg_match_all("/<li>(.*?)<\/li>/", $caracteristicasProyecto[0][0], $tituloSolo); ?>
                                        <h1 class="mb-30"><?php echo $tituloSolo[1][0] ?></h1>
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
                                                    <li ><?php echo $textoSolo[1][0]; ?><span class="text-secondary"></span></li>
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
                                    <div class="btn-wrapper animated">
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