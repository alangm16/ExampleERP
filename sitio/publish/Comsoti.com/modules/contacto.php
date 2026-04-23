  <main>
  <div id="vue-content">
<!-- breadcrumb-area-start -->
<div class="breadcrumb-area pt-60 pb-60" style="background-image:url(assets/img/bg/contacto.jpg)">
    <div class="container">
        <div class="js-slick-carousel u-slick">
            <div class="js-slide">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                        <div class="breadcrumb-text">
                            <h2 style="font-size: 3rem;">Contacto</h2>
                        </div>
                        <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
                            <li><a href="index.html">Inicio</a></li>
                            <li><span>contacto</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area-end -->

<!-- contact-area-start -->
<div class="contact-area pos-rel pt-100 pb-160">
    <div class="shape d-none d-xl-block">
        <div class="shape-item con-01"><img src="<?php echo $ref_rel ?>assets/img/icon/sdsd.png" alt=""></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-4 px-0">
                <div class="contact-address-wrapper mt-20 mb-30">
                    <div class="section-title mb-30">
                        <h2>Contáctanos</h2>
                        <p>Si deseas información más específica</p>
                    </div>
                    <ul class="contact-address-link">
                        <li>
                            <div class="contact-address-icon f-left mr-25">
                                <i class="fa fa-map-marked-alt"></i>
                            </div>
                            <div class="contact-address-text">
                                <span>Dirección</span>
                                <h4>Calle Bahía 90, Amp. Las Águilas Ciudad de México, México. C.P. 01759</h4>
                            </div>
                        </li>
                        <li>
                            <div class="contact-address-icon f-left mr-25">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="contact-address-text">
                                <span>Teléfono</span>
                                <h4>(+52) 56-1002-1431</h4>
                            </div>
                        </li>
                        <li>
                            <div class="contact-address-icon f-left mr-25">
                                <i class="far fa-envelope-open"></i>
                            </div>
                            <div class="contact-address-text">
                                <span>Correo</span>
                                <h4>ventas@comprareactivos.mx</h4>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-8 col-lg-8">
                <!-- <div class="contact-img mb-30">
                    <img src="<?php echo $ref_rel ?>assets/img/bg/contact.jpg" alt="">
                </div> -->                
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 offset-lg-3 offset-xl-3">
                            <div class="section-title text-center mb-65">
                                <h2>Envíanos un mensaje</h2>
                                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <form id="contacts-form" class="contacts-form" @submit="enviar_mensaje">
                                <div class="row">
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-name">
                                            <input id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre completo">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-email">
                                            <input id="contact-email" type="email" name="email" ref="contactEmail" placeholder="Correo electrónico">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-website">
                                            <input id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="Teléfono contacto">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contacts-icon contactss-message">
                                            <textarea id="contact-message" name="message" ref="contactMessage"cols="30" rows="10" style="height:425px;" placeholder="Tus comentarios...."></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contacts-form-button text-center">
                                            <button class="c-btn" type="submit">
                                                Enviar mensaje <i class="far fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>                
            </div>
        </div>
    </div>
</div>
<!-- contact-area-end -->

<!-- map-area-start -->
<div class="map-area">
    <div class="map-wrapper">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7528.862269361484!2d-99.22437441363448!3d19.350476000446925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d2006f062c8a19%3A0x15ea18923acccf1e!2sParque%20las%20%C3%81guilas%2C%2001759%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses!2smx!4v1738273199303!5m2!1ses!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>
<!-- map-area-end -->

<!-- contact-area-start -->
<!-- <div class="contact-area pt-100 pb-100">

</div> -->
<!-- contact-area-end -->

<!-- instagram-area-start -->
<!-- <div class="instagram-area pl-130 pr-130">
    <div class="container-fluid">
        <div class="row instagram-active">
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/01.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/02.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/03.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/04.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/05.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/06.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/01.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- instagram-area-end -->

    </div>
</main>