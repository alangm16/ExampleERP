<?php if ($_REQUEST["view"] != "mis-consultas"): ?>
<!-- Start Subscribe Area -->
<div class="subscribe-area bg-top">
    <div class="container">
        <div class="subscribe-inner-box">
            <div class="subscribe-content">
                <h2>Suscríbete a Nuestro Boletín</h2>
                <p><?php echo $SECCIONES["FOOTER"]["f-texto"][0]; ?></p>

                <form class="newsletter-form" data-bs-toggle="validator">
                    <div class="row">
                        <div class="col-lg-8 col-md-6">
                            <input type="email" class="input-newsletter" placeholder="Ingresa tu email" name="EMAIL" required="" autocomplete="off">
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <button type="submit">Suscribete Ahora <i class="flaticon-paper-plane"></i></button>
                            <div id="validator-newsletter" class="form-result"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Subscribe Area -->
<?php endif ?>

<!-- Start Footer Area -->
<footer class="footer-area bg-top pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-6">
                <div class="single-footer-widget">
                    <div class="widget-logo footer-area__content-logo">
                        <!-- <a href="index.html"><img src="assets/images/logo-nutrifit.webp" alt="image"></a> -->
                        <a class="footer-area__logo" href="<?=$ref_rel;?>inicio">
                            <img src="assets/images/logo-nutrifit.webp" alt="image" class="foo-logo">
                            <p class="footer-area__text-logo">SOY . NUTRIFIT</p>
                        </a>
                    </div>
                    <p class="footer-area__paragraph"><?php echo $SECCIONES["FOOTER"]["f-seccion1-texto"][0]; ?></p>

                    <div class="widget-share footer-area__social-media">
                        <a href="<?php echo $SECCIONES["FOOTER"]["f-seccion1-redSocial1"][0]; ?>" target="_blank">
                            <i class='bx bxl-facebook'></i>
                        </a>
                        <a href="<?php echo $SECCIONES["FOOTER"]["f-seccion1-redSocial2"][0]; ?>" target="_blank">
                            <i class='bx bxl-twitter'></i>
                        </a>
                        <a href="<?php echo $SECCIONES["FOOTER"]["f-seccion1-redSocial3"][0]; ?>" target="_blank">
                            <i class='bx bxl-instagram'></i>
                        </a>
                        <!-- <a href="#" target="_blank">
                            <i class='bx bxl-linkedin'></i>
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-sm-6">
                <div class="single-footer-widget">
                    <h3 class="footer-area__title-quick-links">Enlaces Rápidos</h3>

                    <ul class="quick-links footer-area__quick-links">
                        <li>
                            <a href="<?=$ref_rel;?>inicio"><i class='bx bxs-right-arrow'></i> Inicio</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>courses"><i class='bx bxs-right-arrow'></i> Cursos</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>membership-levels"><i class='bx bxs-right-arrow'></i> Niveles de Membresía</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>services"><i class='bx bxs-right-arrow'></i> Servicios</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>about"><i class='bx bxs-right-arrow'></i> Acerca de</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>coaches"><i class='bx bxs-right-arrow'></i> Entrenadores</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- <div class="col-lg-3 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Explora</h3>

                    <ul class="quick-links">
                        <li>
                            <a href="<?=$ref_rel;?>about"><i class='bx bxs-right-arrow'></i> Acerca de</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>success-story"><i class='bx bxs-right-arrow'></i> Historia de éxito</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>membership-levels"><i class='bx bxs-right-arrow'></i> Niveles de membresía</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>purchase-guide"><i class='bx bxs-right-arrow'></i> Guía de compra</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>privacy-policy"><i class='bx bxs-right-arrow'></i> Política de privacidad</a>
                        </li>
                        <li>
                            <a href="<?=$ref_rel;?>terms-of-service"><i class='bx bxs-right-arrow'></i> Términos de servicio</a>
                        </li>
                    </ul>
                </div>
            </div> -->

            <!-- <div class="col-lg-3 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Contacta con nosotros</h3>

                    <ul class="footer-contact-info">
                        <li>
                            <i class='flaticon-phone-call'></i>
                            <span>Número de Teléfono:</span>
                            <a href="tel:9885394203">+988 5394 203</a>
                        </li>
                        <li>
                            <i class='flaticon-mail'></i>
                            <span>Dirección de Email:</span>
                            <a href="/cdn-cgi/l/email-protection#e393909a8f8ca3848e828a8fcd808c8e"><span class="__cf_email__" data-cfemail="b4c4c7cdd8dbf4d3d9d5ddd89ad7dbd9">[email&#160;protected]</span></a>
                        </li>
                        <li>
                            <i class='flaticon-placeholder'></i>
                            <span>Ubicación:</span>
                            3 Edgar Buildings, George Street, England, BA1 2FJ.
                        </li>
                    </ul>
                </div>
            </div> -->
        </div>
    </div>
</footer>
<!-- End Footer Area -->

<!-- Start Copy Right Area -->
<div class="copyright-area">
    <div class="container">
        <div class="copyright-area-content">
            <p>
                Copyright @<script>document.write(new Date().getFullYear())</script> Nutrifit. Todos los derechos reservados Por
                <!-- Copyright @<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>document.write(new Date().getFullYear())</script> Nutrifit. Todos los derechos reservados Por -->
                <a href="#" target="_blank">Alan Carballo</a>
            </p>
        </div>
    </div>
</div>
<!-- End Copy Right Area -->

<div class="float-whatsapp">
    <a href="<?php echo $SECCIONES["FOOTER"]["f-WhatsApp"][0]; ?>" target="_blank" class="float-whatsapp__link">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"></path>
        </svg>
    </a>
</div>

<!-- Start Go Top Area -->
<div class="go-top">
    <i class='flaticon-up-arrow'></i>
</div>
<!-- End Go Top Area -->
