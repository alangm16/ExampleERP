<?php
        // print_r($data->NOSOTROS);
        foreach($data->CONTACTO as $element) {
            if ("contacto-direccion" == $element->KEY) {
                $direccion = $element->VALOR;
            }
            else if ("contacto-telefono" == $element->KEY) {
                $telefono = $element->VALOR;
            }
            else if ("contacto-email" == $element->KEY) {
                $correo = $element->VALOR;
            }
            else if ("contacto-mapa" == $element->KEY) {
                $mapa = $element->VALOR;
            }
               
        }
?>


<div>
    <section class="header-title header-title-bg section-padding">
        <div class="container text-center">
            <h2 class="title">Contacto</h2>
        </div>
    </section> <!-- header-title -->


    <section class="contact-section section-padding" style="padding-top: 40px; " id="vue-content">
        <div class="container">
            <div class="contact-wrapper">
                <div class="section-title text-center">
                    <h2>Envíanos un mensaje </h2>
                </div> <!-- section-title -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-section">
                            <form class="contact-form">
                                <div class="form-group">
                                    <input id="txtNombre" name="name" type="text" class="form-control"  required="" placeholder="Nombre">
                                </div>

                                <div class="form-group">
                                    <input id="txtApellidos" name="lastname" type="text" class="form-control"  required="" placeholder="Apellido">
                                </div>

                                <div class="form-group">
                                    <input  class="domainSearchBar form-control" id="txtEmail" name="email" type="email" required="" placeholder="Correo">
                                </div>

                                <div class="form-group">
                                    <input class="form-control" id="txtNumero" name="tel" type="tel" required="" placeholder="Teléfono">
                                </div>

                                <div class="form-group">
                                    <textarea  id="txtMensaje" name="message" class="form-control form-message" rows="8" required="" placeholder="Mensaje"></textarea>
                                </div>

                                <div class="form-group">
                                    <button v-on:click="btn_contacto();" class="btn btn-primary" type="button">Enviar</button>
                                </div>
                            </form>
                        </div> <!-- mail-section -->
                    </div>

                    <div class="col-md-6">
                        <ul class="location" style="margin: -5px 0 0 20px;">
                            <li>
                                <i class="fa fa-road" aria-hidden="true"></i>

                                <div class="text"><?php echo $direccion; ?></div>
                            </li>

                            <li>
                                <i class="fa fa-volume-control-phone" aria-hidden="true"></i>

                                <div class="text"> <?php echo $telefono; ?></div>
                            </li>

                            <li>
                                <i class="fa fa-envelope-o" aria-hidden="true"></i>

                                <div class="text"><?php echo $correo; ?></div>
                            </li>
                            <li>
                                <?php echo str_replace('width="600" height="450"', 'width="450" height="300"', $mapa); ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- contact-section -->

    <section class="signup-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-7">
                    <div class="contact-wrapper">
                        <h3>Suscribete a nuestro <span>newsletter</span> y <span>consejos de negocios</span></h3>

                        <form class="signupForm">
                            <div class="form-wrapper">
                                <input class="searchBar" required="" placeholder="email...">

                                <button type="submit" class="subscribeBtn btn-primary">Suscribir</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-6 col-sm-5 hidden-xs">
                    <div class="caption text-right wow slideInRight">
                        <img src="assets/images/office-man.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

