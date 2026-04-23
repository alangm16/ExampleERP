    <!--====== FOOTER PART START ======-->
    
    <footer class="footer-area bg_cover" style="background-image: url(<?=$ref_rel;?>assets/images/footer-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-8">
                    <div class="footer-about mt-30">
                        <a href="<?php echo $ref_rel; ?>inicio"><img class="logo" src="<?=$ref_rel;?>assets/images/logo-2.png" alt=""></a>
                        <p class="poppins-light"><?php echo $SECCIONES["CONTACTO"]["desc-footer"][0]; ?></p>
                        <ul>
                            <?php 
                            

                            if (!empty($SECCIONES["CONTACTO"]["social-link-2"][0])) {
                                $link = $SECCIONES["CONTACTO"]["social-link-2"][0];
                                echo '
                                    <li><a href="'.$link.'"><i class="fa fa-facebook-official"></i></a></li>
                                ';
                            }

                            if (!empty($SECCIONES["CONTACTO"]["social-link-3"][0])) {
                                $link = $SECCIONES["CONTACTO"]["social-link-3"][0];
                                echo '
                                    <li><a href="'.$link.'"><i class="fa fa-instagram"></i></a></li>
                                ';
                            }
                            if (!empty($SECCIONES["CONTACTO"]["social-link-1"][0])) {
                                $link = $SECCIONES["CONTACTO"]["social-link-1"][0];
                                echo '
                                    <li><a href="'.$link.'"><i class="fa fa-whatsapp"></i></a></li>
                                ';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer-list mt-30">
                        <div class="footer-title" style="padding-left: 50px;">
                            <h4 class="title poppins-light">¿Quieres invertir?</h4>
                            <ul>
                                <li class="poppins-light"><a ><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-1"][0], true)["texto"]; ?></a></li>

                                <li class="poppins-light"><a ><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-2"][0], true)["texto"]; ?></a></li>

                                <li class="poppins-light"><a ><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-3"][0], true)["texto"]; ?></a></li>

                                <li class="poppins-light"><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-4"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-4"][0], true)["texto"]; ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <div class="footer-list mt-30">
                        <div class="footer-title">
                            <h4 class="title poppins-light">¿Quiénes somos?</h4>
                            <ul>
                                <li class="poppins-light"><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-5"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-5"][0], true)["texto"]; ?></a></li>
                                <li class="poppins-light"><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-6"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-6"][0], true)["texto"]; ?></a></li>
                                <li class="poppins-light"><a href="<?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-7"][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["CONTACTO"]["sec-opcion-7"][0], true)["texto"]; ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="footer-newsletter footer-list mt-30">
                        <div class="footer-title">
                            <h4 class="title poppins-light">Contacto</h4>
                            <ul>
                                <!--El email, telefono y direccion son tomados de la seccion editable Contacto -> Barra horizontal top -->
                                <li class="poppins-light"><i class="flaticon-contact"></i> <a ><?php echo $SECCIONES["CONTACTO"]["top-telefono"][0]; ?></a></li>
                                <li class="poppins-light"><i class="flaticon-email"></i> <a ><?php echo $SECCIONES["CONTACTO"]["top-email"][0]; ?></a></li>
                                <li class="poppins-light"><i class="flaticon-placeholder"></i> <a ><?php echo $SECCIONES["CONTACTO"]["top-direccion"][0]; ?></a></li>
                            </ul>
                        </div>
                        <form action="#">
                            <div class="input-box">
                                <input class="poppins-light" type="text" placeholder="Correo electrónico">
                                <button><i class="fa fa-envelope"></i></button>
                            </div>
                        </form>
                        <p class="poppins-light">Suscríbete para recibir nuestras últimas noticias.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer-copyright text-center">
                        <p class="poppins-light">© Derechos reservados 2021 por Trece Inmobiliaria</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-shape">
            <img src="<?=$ref_rel;?>assets/images/footer-shape.png" alt="">
        </div>
    </footer>
    
    <!--====== FOOTER PART ENDS ======-->