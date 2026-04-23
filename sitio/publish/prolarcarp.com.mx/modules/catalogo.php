<div class="kleanity-page-title-wrap  kleanity-style-medium kleanity-center-align">
                <div class="kleanity-header-transparent-substitute"></div>
                <div class="kleanity-page-title-overlay"></div>
                <div class="kleanity-page-title-container kleanity-container">
                    <div class="kleanity-page-title-content kleanity-item-pdlr">
                        <h1 class="kleanity-page-title">Catálogo</h1>
                        <div class="kleanity-page-caption">Servicios de carpintería</div>
                    </div>
                </div>
            </div>
            <div class="kleanity-page-wrapper" id="kleanity-page-wrapper">
                <div class="gdlr-core-page-builder-body">
                    <div class="gdlr-core-pbf-wrapper ">
                        <div class="gdlr-core-pbf-background-wrap" style="background-color: #f5f5f5 ;"></div>
                        <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                            <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-portfolio-item gdlr-core-item-pdb clearfix  gdlr-core-portfolio-item-style-grid" style="padding-bottom: 10px;">

                                        <!--<div class="filter gdlr-core-filterer-wrap gdlr-core-js  gdlr-core-item-pdlr gdlr-core-style-text gdlr-core-center-align clearfix">
                                            <ul>
                                                <li><a href="#" class="active" data-filter="*">Todo</a> <span class="kleanity-separater">/</span></li>
                                                <li><a href="#" data-filter=".class1">Cocinas</a> <span class="kleanity-separater">/</span></li>
                                                <li><a href="#" data-filter=".class2">Clósets</a> <span class="kleanity-separater">/</span></li>
                                                <li><a href="#" data-filter=".class3">Puertas</a> <span class="kleanity-separater">/</span></li>
                                                <li><a href="#" data-filter=".class4">Mesas</a></li>
                                            </ul>
                                        </div>-->


                                        <div class="filter-container gdlr-core-portfolio-item-holder gdlr-core-js-2 clearfix" data-layout="fitrows">

                                            <?php
                                            for ($i=0; $i < 9 ; $i++) {
                                                echo '<div class="gdlr-core-item-list class1 gdlr-core-item-pdlr gdlr-core-column-20">
                                                <div class="gdlr-core-portfolio-grid  gdlr-core-left-align gdlr-core-style-with-frame">
                                                    <div class="gdlr-core-portfolio-thumbnail gdlr-core-media-image  gdlr-core-style-margin-icon">
                                                        <div class="gdlr-core-portfolio-thumbnail-image-wrap  gdlr-core-zoom-on-hover"><a class="gdlr-core-ilightbox gdlr-core-js " href="'.$global_public_repo . '/' . $SECCIONES["Catálogo"]["img-catalogo"][$i].'" data-caption="'.$SECCIONES["Catálogo"]["desc-catalogo"][$i].'" data-ilightbox-group="gdlr-core-img-group-1"><img src="'.$global_public_repo . '/' . $SECCIONES["Catálogo"]["img-catalogo"][$i].'" width="700" height="450" alt=""><span class="gdlr-core-image-overlay  gdlr-core-portfolio-overlay gdlr-core-image-overlay-center-icon gdlr-core-js gdlr-core-with-margin"><span class="gdlr-core-image-overlay-content"><span class="gdlr-core-portfolio-icon-wrap"><i class="gdlr-core-portfolio-icon arrow_expand"></i></span></span></span></a></div>
                                                    </div>
                                                    <div class="gdlr-core-portfolio-content-wrap gdlr-core-skin-divider">
                                                        <div class="gdlr-core-portfolio-grid-frame gdlr-core-skin-e-background" style="opacity: 1;"></div>
                                                        <h3 class="gdlr-core-portfolio-title gdlr-core-skin-title" style="font-size: 17px;font-weight: 600;letter-spacing: 0px;text-transform: none;"><a href="#">'.$SECCIONES["Catálogo"]["titulo-catalogo"][$i].'</a></h3><span class="gdlr-core-portfolio-info gdlr-core-portfolio-info-tag gdlr-core-info-font gdlr-core-skin-caption"><a href="#" rel="tag">'.$SECCIONES["Catálogo"]["desc-catalogo"][$i].'</a></span>
                                                    </div>
                                                </div>
                                            </div>';
                                            }
                                            ?>
                                            
                                        </div>
                                        <!--<div class="gdlr-core-load-more-wrap gdlr-core-js gdlr-core-center-align gdlr-core-item-pdlr"><a href="#" class="gdlr-core-load-more gdlr-core-button-color">Cargar más</a></div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>