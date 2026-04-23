<!-- Contact Form Starts -->
<section class="contact-form-area common-form common-input2" ng-controller="contacto_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="contact-title section-padding-top2">
                    <h2>Contacto</h2>
                    <h3>Nuestro equipo se pondrá en contacto contigo</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-7">
                <div class="contact-bg">
                    <form>
                        <h5 style="font-size: revert;">* Campos requeridos</h5>
                        <br>
                        <h6>Nombre Completo *</h6>
                        <input id="txt-nombre" type="text" placeholder="">

                        <h6>Correo Electrónico *</h6>
                        <input id="txt-email" type="text" placeholder="">

                        <h6>Teléfono</h6>
                        <input id="txt-celular" type="text">

                        <h6>Mensaje *</h6>
                        <textarea id="txt-descripcion" cols="30" rows="10"></textarea>

                        <button id="send" type="submit" class="template-btn2 off1">Enviar <span>&rharu;</span></button>
                    </form>
                </div>
            </div>
           <!-- <div class="col-xl-4 offset-xl-1 col-lg-5">
                <div class="contact-bg">
                    <div class="contact-address">
                        <div class="single-part">
                            <h6>In The Bay Area?</h6>
                            <p>Los Angeles,<br> 23 Valencia Street<br> America</p>
                        </div>

                        <div class="single-part mt-70">
                            <h6>Store Hours</h6>
                            <p>Monday - Saturday<br> 11 am - 7 pm<br> Sunday<br> 12 pm - 6 pm</p>
                        </div>
                        
                        <div class="single-part mt-70">
                            <h6>Support?</h6>
                            <p>robertoferracni@support.com<br> +26 736 32849</p>
                        </div>
                        <div class="single-part-img mt-70">
                            <img src="assets/img/contact-us-page/contact-img.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>
<!-- Contact Form End -->
<!-- Newsletter Starts -->
<section class="newsletter-area section-padding-both" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["newsletter-img"][0]; ?>)">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-title">
                    <h2 class="principal"><?php echo $SECCIONES["PRINCIPAL"]["newsletter-titulo"][0]; ?></h2>
                </div>
                <p class="secundario"><?php echo $SECCIONES["PRINCIPAL"]["newsletter-desc"][0]; ?></p>
                <form>
                    <input id="txt-email" type="email" class="common-input principal" placeholder="Correo electrónico" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Your Email Address Here'" required="">
                    <button type="submit" id="suscribir"><span>&rharu;</span></button>
                </form>
            </div>
        </div>
    </div>
</section>