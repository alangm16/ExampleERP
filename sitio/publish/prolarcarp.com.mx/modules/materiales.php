<div class="kleanity-page-title-wrap  kleanity-style-medium kleanity-center-align">
                <div class="kleanity-header-transparent-substitute"></div>
                <div class="kleanity-page-title-overlay"></div>
                <div class="kleanity-page-title-container kleanity-container">
                    <div class="kleanity-page-title-content kleanity-item-pdlr">
                        <h1 class="kleanity-page-title"><?php echo $SECCIONES["Materiales"]["title-banner-principal"][0]; ?></h1>
                        <div class="kleanity-page-caption"><?php echo $SECCIONES["Materiales"]["subtitle-banner-principal"][0]; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="kleanity-page-wrapper" id="kleanity-page-wrapper">
                <div class="gdlr-core-page-builder-body">
                    <div class="gdlr-core-pbf-section">
                        <div class="gdlr-core-pbf-section-container gdlr-core-container clearfix">
                            <div class="gdlr-core-pbf-element">
                                <div class="gdlr-core-portfolio-item gdlr-core-item-pdb clearfix  gdlr-core-portfolio-item-style-medium" style="padding-bottom: 40px;">
                                    <div class="gdlr-core-portfolio-item-holder gdlr-core-js-2 clearfix" data-layout="fitrows">
                                        <?php
                                        for ($i=0; $i < 5; $i++) { 
                                            echo '<div class="gdlr-core-item-list gdlr-core-portfolio-medium  gdlr-core-size-large gdlr-core-style-right gdlr-core-item-pdlr">
                                                    <div class="gdlr-core-portfolio-content-wrap">
                                                        <h3 class="gdlr-core-portfolio-title gdlr-core-skin-title" style="font-size: 22px;font-weight: 700;letter-spacing: 0px;text-transform: none;"><a href="#">'.$SECCIONES["Materiales"]["nombre-material"][$i].'</a></h3><span class="gdlr-core-portfolio-info gdlr-core-portfolio-info-tag gdlr-core-info-font gdlr-core-skin-caption"><a href="#" rel="tag">Materiales</a></span>
                                                        <div class="gdlr-core-portfolio-content">'.$SECCIONES["Materiales"]["desc-material"][$i].'</div>
                                                    </div>
                                                    <div class="gdlr-core-portfolio-thumbnail-wrap">
                                                        <div class="gdlr-core-portfolio-thumbnail gdlr-core-media-image  gdlr-core-style-margin-icon">
                                                            <div class="gdlr-core-portfolio-thumbnail-image-wrap  gdlr-core-zoom-on-hover"><a class="gdlr-core-ilightbox gdlr-core-js " href="'.$global_public_repo . '/' . $SECCIONES["Materiales"]["img-material"][$i].'" data-caption="'.$SECCIONES["Materiales"]["nombre-material"][$i].'" data-ilightbox-group="gdlr-core-img-group-1"><img src="'.$global_public_repo . '/' . $SECCIONES["Materiales"]["img-material"][$i].'" width="1800" height="1080" alt=""><span class="gdlr-core-image-overlay  gdlr-core-portfolio-overlay gdlr-core-image-overlay-center-icon gdlr-core-js gdlr-core-with-margin"><span class="gdlr-core-image-overlay-content"><span class="gdlr-core-portfolio-icon-wrap"><i class="gdlr-core-portfolio-icon arrow_expand"></i></span></span></span></a></div>
                                                        </div>
                                                    </div>
                                                </div>';                                        
                                        }
                                        ?>
                                    </div>
                                    <!--<div class="gdlr-core-pagination  gdlr-core-style-circle gdlr-core-center-align gdlr-core-with-border gdlr-core-item-pdlr"><span aria-current='page' class='page-numbers current'>1</span> <a class='page-numbers' href='#'>2</a> <a class='page-numbers' href='#'>3</a> <span class="page-numbers dots">&hellip;</span> <a class='page-numbers' href='#'>5</a> <a class="next page-numbers" href="#"></a></div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>