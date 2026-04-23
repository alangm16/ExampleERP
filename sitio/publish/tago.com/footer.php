    <footer class="footer-area-2 pd-top-100">
        <div class="footer-inner padding-top-100 padding-bottom-65">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget widget">
                            <div class="logo">
                                <img src="<?=$ref_rel?>assets/img/Tago.png" alt="img" class="logo_tago">
                            </div>
                            <ul class="contact_info_list">
                                <li class="single-info-item">
                                    <img src="<?=$ref_rel?>assets/img/icon/envelope.png" alt="icon">
                                    <div class="details">
                                        <?php echo $SECCIONES["INICIO"]["footer-correo"][0]; ?>
                                    </div>
                                </li>
                                <li class="single-info-item">
                                    <img src="<?=$ref_rel?>assets/img/icon/phone.png" alt="icon">
                                    <div class="details">
                                        <?php echo $SECCIONES["INICIO"]["footer-numero"][0]; ?>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget widget widget_link">
                            <h4 class="widget-title">Menú</h4>
                            <ul>
                                <li><a href="producto/pollo-con-mole">Pollo con Mole</a></li>
                                <li><a href="producto/carnitas-de-cerdo">Carnitas de Cerdo</a></li>
                                <li><a href="producto/pollo-pibil">Pollo Pibil</a></li>
                                <li><a href="producto/cochinita-pibil">Cochinita Pibil</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget widget widget_link">
                            <h4 class="widget-title">Links Rápidos</h4>
                            <ul>
                                <li><a href="<?=$ref_rel?>contacto">Contacto</a></li>
                                <li>Aviso de Privacidad</li>
                                <li><a href="<?=$ref_rel?>faqs">FAQS</a></li>
                                <li><a href="<?=$ref_rel?>vista-blog">Recetas</a></li>
                                <li><a href="<?=$ref_rel?>nosotros">Nosotros</a></li>
                                <li><a href="<?=$ref_rel?>vista-blog">Blog</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-md-start text-center">
                        <div class="copyright-area">
                            <p>© 2023 Tago. Todos los Derechos Reservados</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <ul class="social-area text-md-end text-center mt-md-0 mt-2">
                            <li><a href="<?php echo $SECCIONES["INICIO"]["footer-tiktok"][0]; ?>"><i class="fab fa-tiktok"></i></a></li>
                            <li><a href="<?php echo $SECCIONES["INICIO"]["footer-instagram"][0]; ?>"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>