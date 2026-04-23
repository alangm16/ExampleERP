<!-- START CONTACT AREA -->
<?php
    require_once 'contact-requiere.php';
?>
<!-- END CONTACT AREA -->

<!-- CONTACT MESSAGE AREA START -->
<div class="ltn__contact-message-area mb-120 mb--100" id="vue-app">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="ltn__form-box contact-form-box box-shadow white-bg">
                    <h4 class="title-2"><?php echo $SECCIONES["HEADER"]["header-titulos-contact"][0]; ?></h4>
                    <form id="contact-form" method="post"  v-on:submit.prevent="enviarCorreo">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-item input-item-name ltn__custom-icon">
                                    <input type="text" name="name" placeholder="<?php echo $SECCIONES["CONTACTO"]["place-name"][0]; ?>" v-model="formData.nombre">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item input-item-name ltn__custom-icon">
                                    <input type="text" name="name" placeholder="<?php echo $SECCIONES["CONTACTO"]["place-apellidos"][0]; ?>" v-model="formData.apellido">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item input-item-email ltn__custom-icon">
                                    <input type="email" name="email" placeholder="<?php echo $SECCIONES["CONTACTO"]["place-email"][0]; ?>" v-model="formData.email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-item input-item-phone ltn__custom-icon">
                                    <input type="text" name="phone" placeholder="<?php echo $SECCIONES["CONTACTO"]["place-telefono"][0]; ?>" v-model="formData.celular">
                                </div>
                            </div>
                        </div>
                        <div class="input-item input-item-textarea ltn__custom-icon">
                            <textarea name="message" placeholder="<?php echo $SECCIONES["CONTACTO"]["place-mensaje"][0]; ?>" v-model="formData.mensaje"></textarea>
                        </div>
                        <div class="btn-wrapper mt-0">
                            <button class="btn theme-btn-1 btn-effect-1 text-uppercase" type="submit" @click="enviarCorreo"><?php echo $SECCIONES["CONTACTO"]["place-boton"][0]; ?></button>
                        </div>
                        <p class="form-messege mb-0 mt-20"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- CONTACT MESSAGE AREA END -->

<!-- GOOGLE MAP AREA START -->
<div class="google-map mt-120 " >
    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9334.271551495209!2d-73.97198251485975!3d40.668170674982946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25b0456b5a2e7%3A0x68bdf865dda0b669!2sBrooklyn%20Botanic%20Garden%20Shop!5e0!3m2!1sen!2sbd!4v1590597267201!5m2!1sen!2sbd" width="100%" height="95%" frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe> -->
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.562288814329!2d-99.15447378565787!3d19.3880965471275!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff0720e0434d%3A0x6a477b761f98a28b!2sC.%20Palenque%20272%2C%20Narvarte%20Oriente%2C%20Benito%20Ju%C3%A1rez%2C%2003020%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses!2smx!4v1673997160979!5m2!1ses!2smx" width="100%" height="95%" frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
</div>

<P>

</P>
<!-- GOOGLE MAP AREA END -->