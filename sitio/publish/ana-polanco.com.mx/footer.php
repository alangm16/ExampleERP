<?php
    $ruta_imagen = $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["fondo-footer"][0];
?>
<style>
    footer .bgr-footer {
        background: url('<?php echo $ruta_imagen; ?>') no-repeat !important;
        background-size: cover !important;
        position: relative; 
        }
</style>
<!-- START NEWSLETTER -->
    <footer id="footer" class="footer-style-3 text-center mt60">
        <div class="bgr-footer" style="" id="contact">
            <div class="container">
                <div class="footer_top">
                    <div class="ot-heading row-20 mb40 text-center">
                        <img class="img-responsive img-center mb20" src="assets/images/home-3/footer/mail-footer-1.png" alt="Mail Footer 1">
                        <h2><?php echo $SECCIONES["PRINCIPAL"]["contacto-titulo"][0]; ?></h2>
                        <p class="sub"><?php echo $SECCIONES["PRINCIPAL"]["contacto-subtitulo"][0]; ?></p>
                    </div>
                    <div class="mailchimp mb30">
                        <div class="mailchimp-form">
                            <form action="#" method="POST">
                                <input type="text" name="email" placeholder="Enter your email address" class="input-text">
                                <button class="awe-btn">SEND</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- FOOTER CENTER -->
        <div class="footer_center">
            <div class="container">
                <div class="row">

                    <div class="col-xs-12 col-lg-5">
                        <div class="widget widget_logo">
                            <div class="widget-logo">
                                <div class="img">
                                    <a href="#"><img src="assets/images/anapolanco/logo-white.png" alt="Logo White"></a>
                                </div>
                                <div class="text">
                                    <!--<p><i class="lotus-icon-location"></i> 225 Beach Street, Australian</p>-->
                                    <p><i class="lotus-icon-location"></i> <?php echo $SECCIONES["PRINCIPAL"]["footer-address"][0]; ?> </p>

                                    <!--<p><i class="lotus-icon-phone"></i> 1-548-854-8898</p>-->
                                    <p><i class="lotus-icon-phone"></i> <?php echo $SECCIONES["PRINCIPAL"]["footer-phone"][0]; ?> </p>

                                    <!--<p><i class="fa fa-envelope-o"></i> <a href="#"><span>correo@corre.com</span></a></p>-->
                                    <p><i class="fa fa-envelope-o"></i> <a href="#"><span><?php echo $SECCIONES["PRINCIPAL"]["footer-email"][0]; ?></span></a></p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-4 col-lg-2">
                        <div class="widget">
                            <h4 class="widget-title">Page site</h4>
                            <ul>
                                <!-- <li><a href="#">Guest Book</a></li> -->
                                <li><a href="#">Gallery</a></li>
                                <!-- <li><a href="#">Restaurant</a></li> -->
                                <!-- <li><a href="#">Event</a></li> -->
                            </ul>
                        </div>
                    </div>

                    <div class="col-xs-4 col-lg-2">
                        <div class="widget">
                            <h4 class="widget-title">ABOUT</h4>
                            <ul>
                                <li><a href="#">About</a></li>
                                <li><a href="#blog">Blog</a></li>
                                <li><a href="#contact">Contact Us</a></li>
                                <li><a href="#">Comming Soon</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xs-4 col-lg-3">
                        <div class="widget widget_tripadvisor">
                            <h4 class="widget-title">Tripadvisor</h4>
                            <div class="tripadvisor">
                                <p>Now with hotel reviews by</p>
                                <!-- <img src="assets/images/tripadvisor.png" alt=""> -->
                                <span class="tripadvisor-circle">
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                    <i class="part"></i>
                                </span>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
<!-- END / FOOTER CENTER -->
            <div class="footer_bottom">
                <div class="container">
                    <p>&copy; 2023 Ana Polanco All rights reserved.</p>
                </div>
            </div>
    </footer>
<!-- END NEWSLETTER -->

