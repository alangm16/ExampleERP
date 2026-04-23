 <!-- Start of Footer -->
 <footer class="footer">
            <div class="footer-newsletter bg-primary pt-6 pb-6">
                <!-- <div class="container">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-xl-5 col-lg-6">
                            <div class="icon-box icon-box-side text-white">
                                <div class="icon-box-icon d-inline-flex">
                                    <i class="w-icon-envelop3"></i>
                                </div>
                                <div class="icon-box-content">
                                    <h4 class="icon-box-title text-white text-uppercase mb-0">Suscríbete a nuestro boletín</h4>
                                    <p class="text-white">Obten toda la información más reciente sobre eventos, ventas y ofertas.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-6 col-md-9 mt-4 mt-lg-0 ">
                            <form action="#" method="get" class="input-wrapper input-wrapper-inline input-wrapper-rounded">
                                <input type="email" class="form-control mr-2 bg-white" name="email" id="email" placeholder="Tu correo electrónico">
                            <button class="btn btn-dark btn-rounded" type="submit">Suscribir<i class="w-icon-long-arrow-right"></i></button>
                            </form>
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="container">
                <div class="footer-top">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6">
                            <div class="widget widget-about">
                                <a href="demo1.html" class="logo-footer log">
                                    <img src="<?php echo $ref_rel;?>assets/images/marinos.svg" alt="logo-footer" width="144" height="45">
                                </a>
                                <div class="widget-body">
                                    <p class="widget-about-title"><?php echo $SECCIONES["INICIO"]["footer-texto-llamanos"][0]; ?></p>
                                    <a href="tel:<?php echo $SECCIONES["INICIO"]["num-tel"][0]; ?>" class="widget-about-call"><?php echo $SECCIONES["INICIO"]["num-tel"][0]; ?></a>
                                    <a href="<?php echo json_decode($SECCIONES["INICIO"]["Dirección "][0], true)["link"]; ?>"><?php echo json_decode($SECCIONES["INICIO"]["Dirección "][0], true)["texto"]; ?></a>
                                   <!--  <p class="widget-about-desc">Regístrese ahora para recibir actualizaciones sobre los íconos y cupones de ascenso ahora mismo. -->
                                    </p>

                                    <div class="social-icons social-icons-colored">
                                        <a href="https://www.facebook.com/Náuticos-Cancún-469979473384593/" class="social-icon social-facebook w-icon-facebook"></a>
<!--                                    <a href="#" class="social-icon social-twitter w-icon-twitter"></a>
                                        <a href="#" class="social-icon social-instagram w-icon-instagram"></a>
                                        <a href="#" class="social-icon social-youtube w-icon-youtube"></a> -->
                                        <a href="https://www.instagram.com/marinosmex/?igshid=YmMyMTA2M2Y%3D" class="social-icon social-instagram w-icon-instagram"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h3 class="widget-title">Compañía</h3>
                                <ul class="widget-body">
                                    <li><a href="<?php echo $ref_rel;?>nosotros">Nosotros</a></li>
                                    <!-- <li><a href="#">Miembros del equipo</a></li>
                                    <li><a href="#">Carrera profesional</a></li> -->
                                    <li><a href="<?php echo $ref_rel;?>contacto">Contacta con nosotros</a></li>
                                    <!-- <li><a href="#">Afiliado</a></li>
                                    <li><a href="#">Historial de pedidos</a></li> -->
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Mi cuenta</h4>
                                <ul class="widget-body">
                                    <!-- <li><a href="#">Seguimiento de mi pedido</a></li> -->
                                    <li><a href="<?php echo $ref_rel;?>carrito">Ver carrito</a></li>
                                    <!-- <li><a href="login.html">Registrarse</a></li>
                                    <li><a href="#">Ayuda</a></li> -->
                                    <!-- <li><a href="wishlist.html">Mi lista de deseos</a></li> -->
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Servicio al Cliente</h4>
                                <ul class="widget-body">
                                    <!-- <li><a href="#">Métodos de pago</a></li>
                                    <li><a href="#">¡Garantía de reembolso!</a></li>
                                    <li><a href="#">Devoluciones de productos</a></li>
                                    <li><a href="#">Centro de Apoyo</a></li>
                                    <li><a href="#">Transporte</a></li> -->
                                    <li><a href="assets/files/AVISO DE PRIVACIDAD NAUTICOS CANCUN.pdf">Aviso de Privacidad</a></li> 
                                    <li><a href="assets/files/TERMINOS Y CONDICIONES NAUTICOS CANCUN.pdf">Términos y Condiciones</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </footer>
        <!-- End of Footer -->