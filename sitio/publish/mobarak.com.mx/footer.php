            <!-- Footer Section Start -->
            <div class="section footer-section footer-section-2" style="background-image: url(<?php echo $ref_rel;?>assets/images/bg/footer-bg-2.jpg);">

                <div class="container">
                    <!-- Footer Widget Wrap Start -->
                    <div class="footer-widget-wrap footer-widget-wrap-2">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <!-- Footer Widget Start -->
                                <div class="footer-widget-about">
                                    <a class="footer-logo" href="<?php echo $ref_rel;?>"><img src="<?php echo $ref_rel;?>assets/images/mbk-2.png" alt="Logo"></a>
                                    <div class="widget-info widget-info-2">
                                        <ul>
                                            <li>
                                                <div class="info-icon">
                                                    <i class="flaticon-phone-call"></i>
                                                </div>
                                                <div class="info-text">
                                                    <span>
                                                        <a href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]); ?>" target="_blank">
                                                            +<?php echo $SECCIONES["CONTACTO"]["numero-telefono"][0]; ?>
                                                        </a>
                                                    </span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="info-icon">
                                                    <i class="far fa-envelope-open"></i>
                                                </div>
                                                <div class="info-text">
                                                    <span>
                                                        <a href="mailto:<?php echo $SECCIONES["CONTACTO"]["direccion-correo"][0]; ?>">
                                                            <?php echo $SECCIONES["CONTACTO"]["direccion-correo"][0]; ?>
                                                        </a>
                                                    </span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="info-icon">
                                                    <i class="flaticon-pin"></i>
                                                </div>
                                                <div class="info-text">
                                                    <span>
                                                        <?php echo $SECCIONES["CONTACTO"]["larga-ubicacion"][0]; ?>
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Footer Widget End -->
                            </div>
                            <div class="col-lg-1 col-sm-6">
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <!-- Footer Widget Start -->
                                <div class="footer-widget footer-widget-2">
                                    <h4 class="footer-widget-title">
                                        <?php echo $SECCIONES["INICIO"]["enlaces-inicio"][0]; ?>
                                    </h4>

                                    <div class="widget-link">
                                        <ul class="link">
                                            <li>
                                                <a href="<?php echo json_decode($SECCIONES["INICIO"]["enlace-1-inicio"][0], true)["link"]; ?>">
                                                    <?php echo json_decode($SECCIONES["INICIO"]["enlace-1-inicio"][0], true)["texto"]; ?>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?php echo $ref_rel;?>aviso-privacidad">
                                                <?php echo json_decode($SECCIONES["INICIO"]["enlace-2-inicio"][0], true)["texto"]; ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Footer Widget End -->
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <!-- Footer Widget Start -->
                                <div class="footer-widget footer-widget-2">
                                    <h4 class="footer-widget-title">
                                        <?php echo $SECCIONES["INICIO"]["titulo-soporte-inicio"][0]; ?>
                                    </h4>

                                    <div class="widget-link">
                                        <ul class="link">
                                            <p>
                                                <?php echo $SECCIONES["INICIO"]["contenido-soporte-inicio"][0]; ?>
                                            </p>
                                            <li>
                                                <a href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]); ?>" target="_blank">
                                                    +<?php echo $SECCIONES["CONTACTO"]["numero-telefono"][0]; ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Footer Widget End -->
                            </div>
                        </div>
                    </div>
                    <!-- Footer Widget Wrap End --> 
                </div>

                <!-- Footer Copyright Start -->
                <div class="footer-copyright-area footer-copyright-2">
                    <div class="container">
                        <div class="footer-copyright-wrap">
                            <div class="row align-items-center">
                                <div class="col-lg-6 col-md-6">
                                    <!-- Footer Copyright Text Start -->
                                    <div class="copyright-text">
                                        <p>
                                            © <?php echo $SECCIONES["INICIO"]["copyright-inicio"][0]; ?>
                                        </p>
                                    </div>
                                    <!-- Footer Copyright Text End -->
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <!-- Footer Copyright Social Start -->
                                    <div class="copyright-social">
                                        <ul class="social">
                                            <li><a href="<?php echo $SECCIONES["INICIO"]["facebook-inicio"][0]; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="<?php echo $SECCIONES["INICIO"]["twitter-inicio"][0]; ?>" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="<?php echo $SECCIONES["INICIO"]["linkedin-inicio"][0]; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                        </ul>
                                    </div>
                                    <!-- Footer Copyright Social End -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Footer Copyright End -->
            </div>
            <!-- Footer Section End -->

            <!-- back to top start -->
            <a class="btn-whatsapp-fixed" href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]) . '?text=Hola,%20estoy%20interesado%20en%20más%20información'; ?>" target="_blank">
                <div class="info-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
            </a>
            <div class="progress-wrap">
                <svg
                    class="progress-circle svg-content"
                    width="100%"
                    height="100%"
                    viewbox="-1 -1 102 102"
                >
                    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
                </svg>
            </div>
            <!-- back to top end -->