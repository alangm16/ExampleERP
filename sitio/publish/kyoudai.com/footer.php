<!-- START AREA -->
    <div class="ltn__call-to-action-area call-to-action-6 before-bg-bottom" data-bs-bg="img/1.jpg--">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="call-to-action-inner call-to-action-inner-6 ltn__secondary-bg position-relative text-center---">
                            <div class="coll-to-info text-color-white">
                                <h1><?php echo $SECCIONES["FOOTER"]["f-titulo-1"][0]; ?></h1>
                                <p><?php echo $SECCIONES["FOOTER"]["f-subtitulo-1"][0]; ?></p>
                            </div>
                            <div class="btn-wrapper">
                                <a class="btn btn-effect-3 btn-white" href="<?=$rel_rel?>contact"><?php echo $SECCIONES["FOOTER"]["f-txt-boton"][0]; ?><i class="icon-next"></i></a>
                            </div>  
                        </div>
                    </div>
                </div>
            </div>
    </div>
<!-- END AREA -->

<!-- FOOTER AREA START -->
    <footer class="ltn__footer-area  ">
        <div class="pt-40  section-bg-2 plr--5">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-widget footer-about-widget">
                            <div class="footer-logo">
                                <div class="site-logo">
                                    <img class="logo-footer" src="./assets/img/LOGO RGB PNG-04.png" alt="Logo">
                                </div>
                            </div>
                            <p><?php echo $SECCIONES["FOOTER"]["s2-descripcion"][0]; ?></p>
                            <div class="footer-address">
                                <ul>
                                    <li>
                                        <div class="footer-address-icon">
                                            <i class="icon-placeholder"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p><?php echo $SECCIONES["FOOTER"]["s2-direccion"][0]; ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="footer-address-icon">
                                            <i class="icon-call"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p><a href="#"><?php echo $SECCIONES["FOOTER"]["s2-telefono"][0]; ?></a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="footer-address-icon">
                                            <i class="icon-mail"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p><a href="#"><?php echo $SECCIONES["FOOTER"]["s2-correo"][0]; ?></a></p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-widget footer-menu-widget clearfix">
                            <h4 class="footer-title">Kyoudai</h4>
                            <div class="footer-menu">
                                <ul>
                                    <li><a href="<?=$rel_rel?>inicio"><?php echo $SECCIONES["HEADER"]["header-titulos-inicio"][0]; ?></a></li>
                                    <li><a href="<?=$rel_rel?>about"><?php echo $SECCIONES["HEADER"]["header-titulos-about"][0]; ?></a></li>
                                    <li><a href="<?=$rel_rel?>contact"><?php echo $SECCIONES["HEADER"]["header-titulos-contact"][0]; ?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-widget footer-menu-widget clearfix">
                            <h4 class="footer-title"><?php echo $SECCIONES["FOOTER"]["s3-titulo"][0]; ?></h4>
                            <div class="footer-menu">
                                <ul>
                                    <li><a href="#"><?php echo $SECCIONES["FOOTER"]["s3-txt-1"][0]; ?></a></li>
                                    <li><a href="aviso-de-privacidad"><?php echo $SECCIONES["FOOTER"]["s3-txt-2"][0]; ?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12 col-12">
                        <div class="footer-widget footer-newsletter-widget">
                            <h4 class="footer-title"><?php echo $SECCIONES["FOOTER"]["s4-titulo-1"][0]; ?></h4>
                            <p><?php echo $SECCIONES["FOOTER"]["s4-descrip"][0]; ?></p>
                            <div class="footer-newsletter">
                                <div class="ltn__social-media mt-20">
                                <ul>
                                    <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-facebook"][0]; ?>"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-instagram"][0]; ?>" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                                    <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-twitter"][0]; ?>" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                    <li><a target="_blank" href="<?php echo $SECCIONES["FOOTER"]["s4-whats"][0]; ?>" title="WhatsApp"><i class="fab fa-whatsapp"></i></a></li>
                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ltn__copyright-area ltn__copyright-2   plr--5">
            <div class="container-fluid ltn__border-top-2">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="ltn__copyright-design clearfix">
                            <p class="text-secondary"><?php echo $SECCIONES["FOOTER"]["s4-txt-derecho"][0]; ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 col-12 align-self-center">
                        <div class="ltn__copyright-menu text-end">
                            <ul>
                                <li class="text-secondary"><a href="#"><?php echo $SECCIONES["FOOTER"]["s3-txt-1"][0]; ?></a></li>
                                <li class="text-secondary"><a href="aviso-de-privacidad"><?php echo $SECCIONES["FOOTER"]["s3-txt-2"][0]; ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
<!-- FOOTER AREA END -->

<a href="<?php echo json_decode($SECCIONES["FOOTER"]["s5-whatsapp"][0], true)["link"]; ?>" target="_blank" rel="noopener noreferrer" id="burbuja-whatsapp" style="position:fixed; z-index: 528555;">
  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-whatsapp whats-icon" viewBox="0 0 16 16">
    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
  </svg>
</a>