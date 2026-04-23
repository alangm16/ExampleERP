    <style> 
        iframe { 
         height: 300px;
         width: 1060px;
         max-width: 100%
          }
    </style>
<!-- Wrapper -->
<div id="wrapper" class="inner-pages hd-white">

    <section class="headings" style="background: -webkit-gradient(linear, left top, left bottom, from(rgba(18, 27, 34, 0.6)), to(rgba(18, 27, 34, 0.6))), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["Imagen-inicial"][0]; ?>) no-repeat center center; background: linear-gradient(rgba(18, 27, 34, 0.6), rgba(18, 27, 34, 0.6)), url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["Imagen-inicial"][0]; ?>) no-repeat center center; width: 100%; height: 250px;">
        <div class="text-heading text-center">
            <div class="container">
                <h1 style="text-transform: none; font-weight: 700; font-size: 40px; margin-bottom: 0;font-family: Silka Bold!important; line-height: 2.5;"><?php echo $SECCIONES["CONTACTO"]["Titulo-principal"][0]; ?></h1>
                <h2 style="margin-top: -10px;"><a href="<?=$ref_rel?>inicio"><?php echo $SECCIONES["CONTACTO"]["Palabra-1-ruta"][0]; ?> </a> &nbsp;/&nbsp; <?php echo $SECCIONES["CONTACTO"]["Palabra-2-ruta"][0]; ?></h2>
            </div>
        </div>
    </section>
    <!-- END SECTION HEADINGS -->

    <!-- START SECTION CONTACT US -->

    <section class="contact-us">
        <div class="container">
            <div class="property-location mb-5">
                <h3 style="text-transform: none; font-weight: 600; font-family: Silka Bold!important;">Nuestra ubicación</h3>
                <div class="divider-fade"></div>
                <div> <?php echo $SECCIONES["CONTACTO"]["ubicacion-mapa"][0]; ?> </div> 
            </div>
            <div class="row">
                <div id="vue-content" class="col-lg-8 col-md-12">
                    <h3 class="mb-4" style="text-transform: none; font-weight: 600; font-family: Silka Bold!important;">Contáctanos</h3>
                    <form id="contactform" class="contact-form" name="contactform" method="post" novalidate="">
                        <div id="success" class="successform">
                            <p class="alert alert-success font-weight-bold" role="alert">¡Su mensaje fue enviado exitosamente!</p>
                        </div>
                        <div id="error" class="errorform">
                            <p>Algo salió mal, intente actualizar y enviar el formulario nuevamente.</p>
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtNombre" required="" class="form-control input-custom input-full" name="Nombre" placeholder="Nombre">
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtApellidos" required="" class="form-control input-custom input-full" name="Apellidos" placeholder="Apellidos">
                        </div>
                        <div class="form-group">
                            <input type="text" id="txtNumero" required="" class="form-control input-custom input-full" name="telefono" placeholder="Telefono">
                        </div>
                        <div class="form-group">
                            <input type="text"  id="txtEmail" class="form-control input-custom input-full" name="email" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control textarea-custom input-full" id="ccomment" name="message" required="" rows="8" placeholder="Mensaje"></textarea>
                        </div>
                        <button type="submit"name="submit-form" id="submit-contact" v-on:click="enviar_mensaje()" class="btn btn-primary btn-lg">Enviar</button>
                    </form>
                </div>
                <div class="col-lg-4 col-md-12 bgc" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CONTACTO"]["imagen-fondo"][0]; ?>); "> 
                        <div class="call-info">
                            <h3 style="text-transform: none; font-weight: 600; "><?php echo $SECCIONES["CONTACTO"]["Titulo-contacto"][0]; ?></h3>
                            <p class="mb-5"><?php echo $SECCIONES["CONTACTO"]["contenido-subtitulo"][0]; ?></p>
                            <ul>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                                        <p class="in-p"><?php echo $SECCIONES["CONTACTO"]["contenido-direccion"][0]; ?> </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-phone" aria-hidden="true"></i>
                                        <p class="in-p"><?php echo $SECCIONES["CONTACTO"]["contenido-telefono"][0]; ?></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-envelope" aria-hidden="true"></i>
                                        <p class="in-p ti"><?php echo $SECCIONES["CONTACTO"]["Contenido-correo"][0]; ?></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="info cll">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        <p class="in-p ti"><?php echo $SECCIONES["CONTACTO"]["Contenido-horas"][0]; ?></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
            </div>
        </div>
    </section>
    <!-- END SECTION CONTACT US -->

    <!-- ARCHIVES JS -->
    <script src="<?=$ref_rel;?>assets/js/jquery-3.5.1.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/tether.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/popper.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/bootstrap.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/mmenu.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/mmenu.js"></script>
    <script src="<?=$ref_rel;?>assets/js/jquery.form.js"></script>
    <script src="<?=$ref_rel;?>assets/js/jquery.validate.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/smooth-scroll.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/forms.js"></script>
    <script src="<?=$ref_rel;?>assets/js/ajaxchimp.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/newsletter.js"></script>
    <script src="<?=$ref_rel;?>assets/js/leaflet.js"></script>
    <script src="<?=$ref_rel;?>assets/js/leaflet-gesture-handling.min.js"></script>
    <script src="<?=$ref_rel;?>assets/js/leaflet-providers.js"></script>
    <script src="<?=$ref_rel;?>assets/js/leaflet.markercluster.js"></script>
    <script src="<?=$ref_rel;?>assets/js/map-single.js"></script>
    <script src="<?=$ref_rel;?>assets/js/color-switcher.js"></script>
    <script src="<?=$ref_rel;?>assets/js/inner.js"></script>

</div>
<script src="contacto.js"></script> 

<!-- Wrapper / End -->