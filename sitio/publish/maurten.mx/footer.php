<?php $esDev = strpos($_SERVER['HTTP_HOST'], 'dev.clevertechnology.com.mx') !== false; ?>

<script>
    var ref_rel = '<?= $ref_rel ?>';
</script>
<footer class="footer footer-2">
    <div class="footer-middle border-0">
        <div class="" style="padding-top:0%; padding-right: 5%; padding-left: 5%;">
            <div class="row">
                <div class="col-sm-12 col-lg-4">
                    <div class="widget widget-about footer-about-m">
                        <h2>Manten el ritmo</h2>
                        <p class="footer-about-text">Suscribete a nuestro bolentín para <br>conocer las últimas noticias
                            relacionadas con Maurten</p>
                        <div class="col-12 p-0">
                            <form action="#">
                                <div class="input-group">
                                    <input type="email" class="form-control" placeholder="Email"
                                        aria-label="Email Adress" required>
                                </div><!-- .End .input-group -->
                            </form>
                        </div><!-- End .col-xl-7 -->
                        <div class="social-icons social-icons-color">
                            <div class="">
                                <div class="widget-about-disclaimer mt-1">
                                    <p class="footer-about-text">
                                        <span class="widget-about-title">Al registrarte aceptas nuestros términos y
                                            condiciones y políticas de privacidad. No enviamos muchos boletines, y no
                                            recibirás spam. Puedes optar por eliminar tu suscripción en cualquier
                                            momento. </span>
                                    </p>
                                </div><!-- End .col-sm-6 -->
                                <div class="input-group-append">
                                    <button class="btn btn-primary btn-rounded f-btn-registro"
                                        type="submit"><span>Registro</span></button>
                                </div><!-- .End .input-group-append -->
                                <div class="widget-about-info">
                                    <div class="row">
                                        <div class="social-icons social-icons-color">
                                            <a href="https://www.facebook.com/MaurtenMexicoOfficial"
                                                class="social-icon social-facebook" title="Facebook" target="_blank"><i
                                                    class="icon-facebook-f"></i></a>
                                            <a href="https://www.instagram.com/maurten_official/"
                                                class="social-icon social-instagram" title="Instagram"
                                                target="_blank"><i class="icon-instagram"></i></a>
                                            <a href="https://x.com/maurtenofficial" class="social-icon social-twitter"
                                                title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                            <a href="https://www.youtube.com/c/MaurtenOfficial"
                                                class="social-icon social-youtube" title="Youtube" target="_blank"><i
                                                    class="icon-youtube"></i></a>
                                        </div><!-- End .soial-icons -->
                                    </div><!-- End .row -->
                                </div><!-- End .widget-about-info -->
                            </div><!-- End .row -->
                        </div><!-- End .widget-about-info -->
                    </div><!-- End .widget about-widget -->
                </div><!-- End .col-sm-12 col-lg-3 -->

                <div class="col-6 col-md-3 col-lg-2">
                    <div class="widget widget-footer-m">
                        <h4 class="widget-title">Productos</h4><!-- End .widget-title -->
                        <ul class="widget-list">
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38253 : 13925 ?>">Gel 100</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38255 : 13927 ?>">Gel 160</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38270 : 13926 ?>">Gel 100 Caf 100</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38273 : 13923 ?>">Drink Mix 160</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38275 : 13928 ?>">Drink Mix 320</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38276 : 13929 ?>">Drink Mix 320 Caf 100</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38280 : 13930 ?>">Solid 160</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38281 : 13931 ?>">Solid C 160</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38282 : 13018 ?>">Bicarb System</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38277 : 13933 ?>">Botella 500 ml</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38278 : 13932 ?>">Botella 750 ml</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38269 : 13934 ?>">Gelflask 150 ml</a></li>
                            <li><a href="<?= $ref_rel ?>producto/<?= $esDev ? 38279 : 13935 ?>">Drinkflask 550ml</a></li>



                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-4 col-lg-3 -->

                <div class="col-6 col-md-3 col-lg-2">
                    <div class="widget widget-footer-m">
                        <h4 class="widget-title">Páginas</h4><!-- End .widget-title -->
                        <ul class="widget-list">
                            <li><a href="<?= $ref_rel ?>tienda">Tienda</a></li>
                            <li><a href="<?= $ref_rel ?>facturacion">Facturacion</a></li>
                            <li><a href="<?= $ref_rel ?>innovacion">Innovación</a></li>
                            <li><a href="<?= $ref_rel ?>guia-de-abastecimiento">Guia abastecimiento <br>de energía</a></li>
                            <li><a href="<?= $ref_rel ?>preguntas-frecuentes">Preguntas frecuentes</a></li>
                            <li><a href="<?= $ref_rel ?>distribuidores">Distribuidores</a></li>
                            <li><a href="<?= $ref_rel ?>maurten-lab">Maurten Lab</a></li>
                            <li><a href="<?= $ref_rel ?>contacto">Contacto</a></li>
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-4 col-lg-3 -->

                <div class="col-6 d-md-none">
                    <div class="widget widget-footer-m">
                        <h4 class="widget-title">Soporte</h4><!-- End .widget-title -->
                        <ul class="widget-list">
                            <li><a href="<?= $ref_rel ?>preguntas-frecuentes">Preguntas frecuentes</a></li>
                            <li><a href="<?= $ref_rel ?>preguntas-frecuentes#tab-31">Envío</a></li>
                            <li><a href="<?= $ref_rel ?>cookies">Cookies</a></li>
                            <li><a href="<?= $ref_rel ?>terminos-condiciones">Términos y condiciones</a></li>
                            <li><a href="<?= $ref_rel ?>aviso-privacidad">Aviso de privacidad</a></li>
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-4 col-lg-3 -->

                <div class="col-6 col-md-3 col-lg-2">
                    <div class="widget widget-footer-m">
                        <h4 class="widget-title">Maurten México</h4><!-- End .widget-title -->
                        <p>Paseo de las palmas #1 int. <br>Lomas de Cocoyoc,<br>Atlatlahuacan, Morelos,<br> C.P. 62840
                        </p>
                        <br>
                        <p id="alimentate">"Aliméntate sanamente"</p>
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-64 col-lg-3 -->



                <div class="col-12 col-md-2 d-flex align-items-end">
                    <div class="widget widget-footer-m logo-footer">
                        <div class="logo-footer-m">
                            <a href="<?= $ref_rel ?>inicio">
                                <img src="<?= $ref_rel ?>assets/images/maurten/logos/logo-white.png" alt="logo-maurten">
                            </a>
                        </div>
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-64 col-lg-3 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .footer-middle -->

    <div class="footer-bottom">
        <div class="container-info-footer">
            <p class="footer-copyright">
                <span>Copyright © 2025 Maurten México.</span>
                <span>Todos los derechos reservados.</span>
            </p><!-- End .footer-copyright -->
            <div class="social-icons footer-info social-icons-color d-none d-md-flex" style="width: fit-content;">
                <a class="footmen" href="<?= $ref_rel ?>preguntas-frecuentes">Preguntas frecuentes</a>
                <a class="footmen" href="<?= $ref_rel ?>preguntas-frecuentes#tab-31">Envío</a>
                <a class="footmen" href="<?= $ref_rel ?>cookies">Cookies</a>
                <a class="footmen" href="<?= $ref_rel ?>terminos-condiciones">Términos y condiciones</a>
                <a class="footmen" href="<?= $ref_rel ?>aviso-privacidad">Aviso de privacidad</a>
            </div>
        </div><!-- End .container -->
    </div><!-- End .footer-bottom -->
</footer><!-- End .footer -->

<?php
global $popup_data;
global $global_public_repo;
global $current_view;

if (!empty($popup_data)) {
    $titulo = htmlspecialchars($popup_data['TITULO'] ?? '');
    $subtitulo = htmlspecialchars($popup_data['SUBTITULO'] ?? '');
    $texto = nl2br(htmlspecialchars($popup_data['TEXTO'] ?? ''));
    $btn_link = htmlspecialchars($popup_data['BOTON_LINK'] ?? '#');
    $btn_texto = htmlspecialchars($popup_data['BOTON_TEXTO'] ?? 'Más información');
    $imagen_url = $popup_data['IMAGEN'] ? "{$global_public_repo}/{$popup_data['IMAGEN']}" : null;
?>
<div class="popup-overlay-maurten" id="popupOverlay" style="display: none;"></div>

<div class="popup-container-maurten" id="popupContainer" style="display: none;">
    <div class="popup-content-maurten">
        <span class="close-popup-maurten" id="closePopup">&times;</span>
        
        <?php if ($titulo): ?>
            <p class="popup-titulo-maurten"><?= $titulo ?></p>
        <?php endif; ?>

        <?php if ($subtitulo): ?>
            <p class="popup-subtitle-maurten"><?= $subtitulo ?></p>
        <?php endif; ?>

        <?php if ($imagen_url): ?>
            <img src="<?= $imagen_url ?>" alt="<?= $titulo ?>" class="popup-image-maurten" />
        <?php endif; ?>
        
        <?php if ($texto): ?>
            <p class="popup-text-maurten"><?= $texto ?></p>
        <?php endif; ?>
        
        <?php if ($btn_texto): ?>
            <a href="<?= $btn_link ?>" class="btn-popup-maurten"><?= $btn_texto ?></a>
        <?php endif; ?>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const popupContainer = document.getElementById('popupContainer');
        const popupOverlay = document.getElementById('popupOverlay');
        const closePopupBtn = document.getElementById('closePopup');
        
        const hidePopup = () => {
            popupOverlay.style.display = 'none';
            popupContainer.style.display = 'none';
        };

        popupOverlay.style.display = 'block';
        popupContainer.style.display = 'block';

        if (closePopupBtn) {
            closePopupBtn.addEventListener('click', hidePopup);
        }
        if (popupOverlay) {
            popupOverlay.addEventListener('click', hidePopup);
        }
    });
</script>
<?php } ?>