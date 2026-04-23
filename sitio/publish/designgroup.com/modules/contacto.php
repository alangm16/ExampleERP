<main>
    <div id="vue-content">
            <!-- Breadcum Start -->
            <section class="breadcum bg-cover-center v1 py-50 py-sm-80 py-md-120 py-xl-150 py-xxl-200" data-background="assets/img/breadcum/1.jpg">
                <div class="container">
                    <div class="breadcum-list">
                        <h2 class="text-2 text-capital text-bold text-upper">Contacto</h2>

                    </div>
                </div>
            </section>
            <!-- Breadcum End -->
            <!-- Contact Us Start -->
            <div class="contact-us v2 py-50 py-md-80 py-xl-100 py-xxl-120">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="sidebar__wrapper">
                                <div class="sidebar__widget">
                                    <div class="sidebar__widget-head">
                                        <h6 class="sidebar__widget-title">Contacto</h6>
                                    </div>
                                    <div class="sidebar__widget-content">
                                        <div class="info-list-widget">
                                            <ul class="info-list">
                                                <li><i class="my-icon icon-phone"></i>
                                                    <div class="info-text">
                                                        <h4 class="text-para-3 text-upper text-bold">WhatsApp</h4>
                                                        <p class="text-para-3"><a href="tel:+524931101551">(+52) 493 110 1551</a></p>
                                                        <h4 class="text-para-3 text-upper text-bold">Teléfono</h4>
                                                        <p class="text-para-3"><a href="tel:+524936881371">(+52) 493 688 1371</a></p>
                                                    </div>
                                                </li>
                                                <li><i class="my-icon icon-envelope"></i>
                                                    <div class="info-text">
                                                        <h4 class="text-para-3 text-upper text-bold">e-mail</h4>
                                                        <p class="text-para-3"><a href="mailto:MK@cloudmk.net">MK@cloudmk.net</a>
                                                        </p>
                                                    </div>
                                                </li>
                                                <li><i class="my-icon icon-location-dot"></i>
                                                    <div class="info-text">
                                                        <h4 class="text-para-3 text-upper text-bold">Dirección</h4>
                                                        <p class="text-para-3">Callejon 20 de Noviembre No 10 Col. Centro C.P. 99000 Fresnillo Zacatecas Mexico</p>
                                                    </div>
                                                </li>
                                            </ul>
                                            <h6 class="sidebar__widget-title">Síguenos</h6>
                                            <ul class="social-links">
                                                <li><a href="https://www.facebook.com/MK-Desing-Group-102169818978480/" target="_blank"><i class="my-icon icon-facebook"></i></a>
                                                </li>
                                                <li><a href="https://www.instagram.com/mkdesinggroup/" target="_blank"><i class="my-icon icon-instagram"></i></a>
                                                </li>
                                                <li><a href="http://www.linkedin.com/in/MKDG" target="_blank"><i class="my-icon icon-linkedin-in"></i></a>
                                                </li>
                                                <li><a href="https://www.youtube.com/channel/UC1ul-21XXG6FonJToAoD4mQ" target="_blank"><i class="fab fa-youtube"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 mt-50 mt-lg-0">
                            <div class="section-title v1">
                                <h6 class="text-para-3 text-upper text-semibold color-deepTealGreen">Contacto</h6>
                                <h2 class="text-2 mt-10 font-family-3 text-bold">¡Escríbenos cualquier duda o comentario!</h2>
                            </div>
                            <form class="main-form contact-form mt-30 mt-xl-50 mt-xxl-60" @submit="enviar_mensaje">
                                <div class="group-form-box">
                                    <div class="form-box">
                                        <input class="form-input" id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre completo">
                                    </div>
                                    <div class="form-box">
                                        <input class="form-input" id="contact-email" type="email" name="email" ref="contactEmail" placeholder="Correo electrónico">
                                    </div>
                                </div>
                                <div class="group-form-box">
                                    <div class="form-box">
                                        <input class="form-input" id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="Teléfono de contacto">
                                    </div>
                                    <!-- menú desplegable Start -->
                                    <!--<div class="form-box">
                                        <select name="subject">
                                            <option selected="selected">Choose Service</option>
                                            <option>Service 1</option>
                                            <option>Service 2</option>
                                            <option>Service 3</option>
                                        </select>
                                    </div> -->
                                    <!-- menú desplegable End -->
                                </div>
                                <div class="form-box">
                                    <textarea class="form-input" id="contact-message" name="message" ref="contactMessage" placeholder="Tu mensaje..."></textarea>
                                </div>
                                <button class="btn-anime v1 round-border-full text-capital">Enviar mensaje <i class="my-icon icon-arrow-top-right"></i>
                                </button>
                                <div class="response"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Contact Us End -->
        <iframe class="contact-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1877885.4972232608!2d-105.30773162841794!3d23.179501155308134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x86830ba6cadca8b3%3A0xce70f57d29c5750e!2sCjon.%2020%20de%20Noviembre%2010%2C%20Centro%2C%2099000%20Fresnillo%2C%20Zac.!5e0!3m2!1ses-419!2smx!4v1739218507036!5m2!1ses-419!2smx"></iframe>
    </div>
</main>
        <!-- Footer Section Start -->