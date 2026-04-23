    <?php if ($_REQUEST["view"] != 'request-quote'): ?>
    <!-- cta section start -->
    <div class="cg__ctaSection">
        <div class="container cg__container">
            <div class="row">
                <div class="col-md-10 col-sm-10">
                    <div class="cg__cta-titleBlock cg__text--left">
                        <h2><?php echo $SECCIONES["GENERAL-INFO"]["title-call-action"][0]; ?></h2>
                        <p><?php echo $SECCIONES["GENERAL-INFO"]["desc-call-action"][0]; ?></p>
                    </div>
                </div>
                <!--/.col-md-10 col-sm-10-->
                <div class="col-md-2 col-sm-2">
                    <a href="<?php echo json_decode($SECCIONES["GENERAL-INFO"]["button-call-action"][0], true)["link"]; ?>" class="cg__btn cg__btn-block"><?php echo json_decode($SECCIONES["GENERAL-INFO"]["button-call-action"][0], true)["texto"]; ?></a>
                </div>
                <!--/.col-md-2 col-sm-2-->
            </div>
            <!--/.row-->
        </div>
        <!--/.container-->
    </div>
    <!--/.cg__ctaSection-->
    <!-- cta section end -->
    <?php endif; ?>
    <!-- Footer start-->
    <footer class="cg__scheme--light">
        <div class="container cg__container">
            <div class="row">
                <div class="col-md-4 col-sm-4 cg__paddingR--60">
                    <div class="cg__imageBox cg__paddingB--30">
                        <div class="cg__imageBox-wrapper">
                            <div class="cg__imageBox-imgWrapper">
                                <div style="margin: 0px auto">
                                    <img src="assets/img-assets/marina/logo.png" style="width: 40%; height: auto;">
                                </div>
                                <!-- <img src="assets/img-assets/logo-footer.png" class="cg__imgWidth--auto" alt=""> -->
                            </div>
                        </div>
                        <!--/.cg__imageBox-wrapper-->
                    </div>
                    <!--/.cg__imageBox-->
                    <p class="cg__footer-description">Conveniently administrate resource maximizing meta-services vis-a-vis alternative platforms. Phosfluorescently generate interoperable processes with principle-centered mindshare. Competently foster premier value and client-focused schemas. </p>
                </div>
                <!--/.col-md-4 col-sm-4-->
                <div class="col-md-4 col-sm-4">
                    <h4 class="cg__footer-title">CUSTOM MENU</h4>
                    <div class="cg__customMenu cg__customMenu--style1 cg__text--left">
                        <ul>
                            <li><a href="./home"><span>HOME</span></a></li>
                            <li><a href="./services"><span>SERVICES</span></a></li>
                            <li><a href="./about"><span>ABOUT US</span></a></li>
                            <li><a href="./contact"><span>CONTACT</span></a></li>
                            <li><a href="./request-quote"><span>REQUEST QUOTE</span></a></li>
                        </ul>
                    </div>
                    <!--/.cg__customMenu-->
                </div>
                <!--/.col-md-4 col-sm-4-->
                <div class="col-md-4 col-sm-4 cg__paddingL--60">
                    <h4 class="cg__footer-title cg__paddingB--20">COMPANY INFO</h4>
                    <div class="cg__iconBox cg__iconBox--style5">
                        <div class="cg__iconBox-inner clearfix cg__text--left">
                            <div class="cg__iconbox-iconWrapper cg__iconbox-iconLeft">
                                <span class="cg__iconbox-icon cg__icon-clock"></span>
                            </div>
                            <!--/.cg__iconbox-iconWrapper-->
                            <div class="cg__iconbox-contentWrapper">
                                <div class="cg__iconbox-titleWrapper">
                                    <h3 class="cg__iconbox-title">Monday - Friday 09.00 - 18.00</h3>
                                </div>
                                <!--/.cg__iconbox-titleWrapper-->
                            </div>
                            <!--/.cg__iconbox-contentWrappe-->
                        </div>
                        <!--/.cg__iconBox-inner-->
                    </div>
                    <!--/.cg__iconBox-->
                    <div class="cg__iconBox cg__iconBox--style5">
                        <div class="cg__iconBox-inner clearfix cg__text--left">
                            <div class="cg__iconbox-iconWrapper cg__iconbox-iconLeft">
                                <span class="cg__iconbox-icon cg__icon-phone"></span>
                            </div>
                            <!--/.cg__iconbox-iconWrapper-->
                            <div class="cg__iconbox-contentWrapper">
                                <div class="cg__iconbox-titleWrapper">
                                    <a href="tel:+1-999-434-7923"><h3 class="cg__iconbox-title">1-999-434-7923</h3></a>
                                </div>
                                <!--/.cg__iconbox-titleWrapper-->
                            </div>
                            <!--/.cg__iconbox-contentWrappe-->
                        </div>
                        <!--/.cg__iconBox-inner-->
                    </div>
                    <!--/.cg__iconBox-->
                    <div class="cg__iconBox cg__iconBox--style5">
                        <div class="cg__iconBox-inner clearfix cg__text--left">
                            <div class="cg__iconbox-iconWrapper cg__iconbox-iconLeft">
                                <span class="cg__iconbox-icon cg__icon-email"></span>
                            </div>
                            <!--/.cg__iconbox-iconWrapper-->
                            <div class="cg__iconbox-contentWrapper">
                                <div class="cg__iconbox-titleWrapper">
                                <a href="mailto:marina@marina-freight.com"><h3 class="cg__iconbox-title">marina@marina-freight.com</h3></a>
                                </div>
                                <!--/.cg__iconbox-titleWrapper-->
                            </div>
                            <!--/.cg__iconbox-contentWrappe-->
                        </div>
                        <!--/.cg__iconBox-inner-->
                    </div>
                    <!--/.cg__iconBox-->
                    <div class="cg__spacer--30"></div>
                    <h4 class="cg__footer-title">WE'RE SOCIAL</h4>
                    <div class="cg__socialIcons cg__text--left">
                        <ul>
                            <?php
                            if ($SECCIONES["GENERAL-INFO"]["facebook-link"][0]) {
                                echo ' <li><a href="'.$SECCIONES["GENERAL-INFO"]["facebook-link"][0].'" target="_blank"><span class="cg__icon-facebook2"></span></a></li>';
                            }
                            if ($SECCIONES["GENERAL-INFO"]["twitter-link"][0]) {
                                echo ' <li><a href="'.$SECCIONES["GENERAL-INFO"]["twitter-link"][0].'" target="_blank"><span class="cg__icon-twitter2"></span></a></li>';
                            }
                            if ($SECCIONES["GENERAL-INFO"]["instagram-link"][0]) {
                                echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["instagram-link"][0].'" target="_blank"><i class="fab fa-instagram" style="color: #fff; background-color: #fea30b; padding: 16px; display: inline-block;width: auto; height: auto; position: relative; text-align: center; transition: all 0.2s ease-out; font-size: 17px; font-weight: normal; opacity: 1; vertical-align: middle;"></i></a></li>';
                            }
                            if ($SECCIONES["GENERAL-INFO"]["facebook-link"][0]) {
                                echo '<li><a href="'.$SECCIONES["GENERAL-INFO"]["yelp-link"][0].'" target="_blank"><i class="fab fa-yelp" style="color: #fff; background-color: #fea30b; padding: 16px; display: inline-block;width: auto; height: auto; position: relative; text-align: center; transition: all 0.2s ease-out; font-size: 17px; font-weight: normal; opacity: 1; vertical-align: middle;"></i></a></li>';
                            }
                            if ($SECCIONES["GENERAL-INFO"]["linkedin-link"][0]) {
                                echo ' <li><a href="'.$SECCIONES["GENERAL-INFO"]["linkedin-link"][0].'" target="_blank"><span class="cg__icon-linkedin2"></span></a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                    <!--/.cg__socialIcons-->
                </div>
                <!--/.col-md-4 col-sm-4-->
            </div>
            <!--/.row-->
        </div>
        <!--/.container-->
    </footer>
    <!-- Footer end -->