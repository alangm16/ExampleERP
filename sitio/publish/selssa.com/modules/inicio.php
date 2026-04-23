<?php
function formatear_telefono_whatsapp($telefono)
{
    $solo_numeros = preg_replace('/[^0-9]/', '', $telefono);
    if(substr($solo_numeros, 0, 1) == '1' && strlen($solo_numeros) == 11)
    {
        return $solo_numeros;
    }
    if(substr($solo_numeros, 0, 2) == '52' && strlen($solo_numeros) >= 12)
    {
        return $solo_numeros;
    }
    if(strlen($solo_numeros) == 10)
    {
        return '52' . $solo_numeros;
    }
    if(strlen($solo_numeros) > 10 && substr($solo_numeros, 0, 2) != '52')
    {
        return '52' . substr($solo_numeros, -10);
    }
    return $solo_numeros;
}

function formatear_telefono_display($telefono)
{
    $solo_numeros = preg_replace('/[^0-9]/', '', $telefono);
    if(strlen($solo_numeros) >= 12 && substr($solo_numeros, 0, 2) == '52')
    {
        $codigo_pais = '52';
        $codigo_area = substr($solo_numeros, 2, 2);
        $numero_1 = substr($solo_numeros, 4, 4);
        $numero_2 = substr($solo_numeros, 8);
        return '+' . $codigo_pais . ' (' . $codigo_area . ') ' . $numero_1 . ' ' . $numero_2;
    }
    if(strlen($solo_numeros) == 10)
    {
        $codigo_area = substr($solo_numeros, 0, 2);
        $numero_1 = substr($solo_numeros, 2, 4);
        $numero_2 = substr($solo_numeros, 6);
        return '+52 (' . $codigo_area . ') ' . $numero_1 . ' ' . $numero_2;
    }
    return $telefono;
}

$telefono_whatsapp = formatear_telefono_whatsapp($SECCIONES["CONTACTO"]["telefono-1"][0]);
$telefono_display = formatear_telefono_display($SECCIONES["CONTACTO"]["telefono-1"][0]);
?>

<div id="vue-content">
    <!--Vide-->
    <section class="vide section section-md context-dark vide-overlay" data-vide-bg="video/video-01" data-vide-options="posterType: jpg">
        <div class="vide-inner">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-sm-10">
                        <h1 class="wow fadeInUp" data-wow-delay=".1s">
                            <?php echo $SECCIONES["INICIO"]["encabezado-titulo"][0]; ?>
                        </h1>
                        <a class="btn btn-white wow fadeInUp" href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank" data-wow-delay=".3s">
                            <?php echo $SECCIONES["INICIO"]["mensaje-boton"][0]; ?>
                        </a>
                    </div>
                </div>
                <div class="row row-30 wow fadeInUp" data-wow-delay=".5s">
                    <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6">
                        <dl class="desc-list">
                            <dt class="desc-title">Tel. Móvil:</dt>
                            <dd class="desc-text h4">
                                <a href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
                                    <?php echo $SECCIONES["INICIO"]["mensaje-boton"][0]; ?>
                                </a>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6">
                        <dl class="desc-list">
                            <dt class="desc-title">Correo electrónico:</dt>
                            <dd class="desc-text h4">
                                <a href="mailto:<?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?>">
                                    <?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?>
                                </a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About-->
    <section class="section section-md">
        <div class="container">
            <div class="row row-30 justify-content-between">
                <div class="col-md-6 wow fadeInLeft">
                    <div class="h2">
                        <?php echo $SECCIONES["INICIO"]["acerca-titulo"][0]; ?>
                    </div>
                    <p>
                        <?php echo $SECCIONES["INICIO"]["acerca-mensaje"][0]; ?>
                    </p>
                    <a class="btn btn-dark" href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
                        <?php echo $SECCIONES["INICIO"]["mensaje-boton"][0]; ?>
                    </a>
                </div>
                <div class="col-lg-5 col-md-6 wow fadeInRight">
                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["acerca-imagen"][0]; ?>" alt="" width="460" height="560" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Services-->
    <section class="section section-md bg-primary">
        <div class="container wow fadeInUp">
            <div class="row row-30">
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="service">
                        <div class="service-icon">
                            <img src="<?php echo $ref_rel;?>images/ventajas/Logo_Proveedor_Calificado_2.png" alt="" width="35" height="35">
                        </div>
                        <p class="service-text">
                            <?php echo $SECCIONES["INICIO"]["destacado-titulo-1"][0]; ?>
                        </p>
                        <div class="service-link h4">
                            <a href="single-service.html">
                                <?php echo $SECCIONES["INICIO"]["destacado-mensaje-1"][0]; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="service">
                        <div class="service-icon">
                            <img src="<?php echo $ref_rel;?>images/ventajas/Logo_Normas_y_códigos.png" alt="" width="35" height="35">
                        </div>
                        <p class="service-text">
                            <?php echo $SECCIONES["INICIO"]["destacado-titulo-2"][0]; ?>
                        </p>
                        <div class="service-link h4">
                            <a href="single-service.html">
                                <?php echo $SECCIONES["INICIO"]["destacado-mensaje-2"][0]; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="service">
                        <div class="service-icon">
                            <img src="<?php echo $ref_rel;?>images/ventajas/Logo_Oferta_de_Valor.png" alt="" width="35" height="35">
                        </div>
                        <p class="service-text">
                            <?php echo $SECCIONES["INICIO"]["destacado-titulo-3"][0]; ?>
                        </p>
                        <div class="service-link h4">
                            <a href="single-service.html">
                                <?php echo $SECCIONES["INICIO"]["destacado-mensaje-3"][0]; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="service">
                        <div class="service-icon">
                            <img src="<?php echo $ref_rel;?>images/ventajas/Logo_Nuestro_enfoque.png" alt="" width="35" height="35">

                        </div>
                        <p class="service-text">
                            <?php echo $SECCIONES["INICIO"]["destacado-titulo-4"][0]; ?>
                        </p>
                        <div class="service-link h4">
                            <a href="single-service.html">
                                <?php echo $SECCIONES["INICIO"]["destacado-mensaje-4"][0]; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Advantages-->
    <section class="section section-md bg-white">
        <div class="container">
            <div class="row row-40 row-xl-60 justify-content-center">
                <div class="col-xl-8 col-md-10 wow fadeInUp">
                    <h3 class="text-center">
                        <?php echo $SECCIONES["INICIO"]["servicios-titulo"][0]; ?>
                    </h3>
                    <p>
                        <?php echo $SECCIONES["INICIO"]["servicios-mensaje"][0]; ?>
                    </p>
                </div>
                <div class="col-xl-10 wow fadeInUp">
                    <div class="row row-30">
                        <div class="col-md-3">
                            <div class="advantage">
                                <div class="advantage-icon">
                                    <img src="<?php echo $ref_rel;?>images/servicios/Logo_Iluminacion.png" alt="" width="48" height="48">
                                </div>
                                <p class="advantage-text">
                                    <?php echo $SECCIONES["INICIO"]["servicio-1"][0]; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="advantage">
                                <div class="advantage-icon">
                                    <img src="<?php echo $ref_rel;?>images/servicios/Logo_Instalaciones_Eléctricas_2.png" alt="" width="48" height="48">
                                </div>
                                <p class="advantage-text">
                                    <?php echo $SECCIONES["INICIO"]["servicio-2"][0]; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="advantage">
                                <div class="advantage-icon">
                                    <img src="<?php echo $ref_rel;?>images/servicios/Logo_Calidad_de_la_Energía.png" alt="" width="48" height="48">
                                </div>
                                <p class="advantage-text">
                                    <?php echo $SECCIONES["INICIO"]["servicio-3"][0]; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="advantage">
                                <div class="advantage-icon">
                                    <img src="<?php echo $ref_rel;?>images/servicios/Logo_Mantenimiento_Eléctrico.png" alt="" width="48" height="48">
                                </div>
                                <p class="advantage-text">
                                    <?php echo $SECCIONES["INICIO"]["servicio-4"][0]; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="advantage">
                                <div class="advantage-icon">
                                    <img src="<?php echo $ref_rel;?>images/servicios/Logo_Suministro_de_Material_Eléctrico.png" alt="" width="48" height="48">
                                </div>
                                <p class="advantage-text">
                                    <?php echo $SECCIONES["INICIO"]["servicio-5"][0]; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Solar Plans that Fit Your Needs-->
    <section class="section section-md bg-image" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["soluciones-imagen"][0]; ?>)">
        <div class="container">
            <div class="row row-30">
                <div class="col-md-7 wow fadeInLeft">
                    <h3>
                        <?php echo $SECCIONES["INICIO"]["soluciones-titulo"][0]; ?>
                    </h3>
                </div>
                <div class="col-md-5 wow fadeInRight">
                    <p>
                        <?php echo $SECCIONES["INICIO"]["soluciones-mensaje"][0]; ?>
                    </p>
                    <div class="offset-40">
                        <a href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank" class="btn btn-white">
                            <?php echo $SECCIONES["INICIO"]["mensaje-boton"][0]; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-lg bg-white text-center">
        <div class="container">
            <h5>
                <?php echo $SECCIONES["INICIO"]["clientes-insignia"][0]; ?>
            </h5>
            <h2>
                <?php echo $SECCIONES["INICIO"]["clientes-titulo"][0]; ?>
            </h2>
            <!-- Owl Carousel-->
            <div class="owl-carousel offset-lg" data-items="2" data-sm-items="3" data-md-items="4" data-lg-items="5" data-xl-items="6" data-owl="{&quot;autoplayTimeout&quot;:3500}">
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-1"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-2"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-3"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-4"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-5"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-6"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-7"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-8"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-9"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-10"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-11"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
                <div class="partner"><a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["cliente-12"][0]; ?>" alt="" width="160" height="80" loading="lazy"></a></div>
            </div>
        </div>
    </section>

    <!-- Get in touch-->
    <section class="section section-md section-get-in-touch bg-light">
        <div class="container">
            <div class="row row-30 justify-content-between">
                <div class="col-xl-5 col-md-6 wow fadeInLeft">
                    <h2>
                        <?php echo $SECCIONES["INICIO"]["contacto-titulo"][0]; ?>
                    </h2>
                    <p>
                        <?php echo $SECCIONES["INICIO"]["contacto-mensaje"][0]; ?>
                    </p>
                    <div class="unit offset-md">
                        <div class="unit-left">
                            <div class="icon-circle bg-white">
                                <svg width="64" height="64" viewbox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="64" height="64" rx="32" fill="white"></rect>
                                    <path d="M34.6268 25.2049C35.6555 25.4052 36.601 25.9074 37.3421 26.6471C38.0832 27.3868 38.5864 28.3304 38.7871 29.3572M34.6268 21C36.7641 21.237 38.7572 22.1923 40.2787 23.709C41.8003 25.2257 42.7599 27.2138 43 29.3467M41.9468 37.7354V40.889C41.948 41.1818 41.8879 41.4716 41.7704 41.7398C41.6529 42.0081 41.4805 42.2489 41.2644 42.4468C41.0482 42.6447 40.793 42.7954 40.5152 42.8892C40.2373 42.983 39.9429 43.0178 39.6507 42.9915C36.4098 42.64 33.2966 41.5346 30.5613 39.7642C28.0166 38.1503 25.859 35.9968 24.242 33.4569C22.462 30.7145 21.3543 27.5922 21.0085 24.3429C20.9822 24.0522 21.0168 23.7592 21.1102 23.4826C21.2035 23.206 21.3536 22.9518 21.5507 22.7362C21.7479 22.5206 21.9878 22.3484 22.2554 22.2305C22.5229 22.1125 22.812 22.0515 23.1045 22.0512H26.2642C26.7753 22.0462 27.2708 22.2269 27.6584 22.5595C28.046 22.8922 28.2991 23.3541 28.3706 23.8593C28.504 24.8685 28.7513 25.8595 29.1079 26.8132C29.2496 27.1895 29.2803 27.5984 29.1963 27.9915C29.1123 28.3846 28.9171 28.7455 28.6339 29.0313L27.2963 30.3663C28.7957 32.9981 30.9789 35.1772 33.6157 36.6737L34.9533 35.3386C35.2397 35.056 35.6012 34.8612 35.9951 34.7774C36.389 34.6935 36.7987 34.7241 37.1756 34.8656C38.1312 35.2214 39.124 35.4683 40.1352 35.6014C40.6468 35.6734 41.1141 35.9307 41.4481 36.3241C41.7821 36.7176 41.9596 37.2198 41.9468 37.7354Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="unit-body">
                            <dl class="desc-list">
                                <dt class="desc-title">Tel. Móvil</dt>
                                <dd class="desc-text h4">
                                    <a href="https://wa.me/<?php echo $telefono_whatsapp; ?>" target="_blank">
                                        <?php echo $telefono_display; ?>
                                    </a>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 wow fadeInRight">
                    <form class="form-box form-box-lg" @submit="enviar_mensaje">
                        <div class="form-wrap">
                            <label class="form-label form-label-outside" for="contact-name">Tu nombre</label>
                            <input class="form-input" id="contact-name" type="text" name="name" ref="contactName" placeholder="Nombre">
                        </div>
                        <div class="form-wrap">
                            <label class="form-label form-label-outside" for="contact-phone">Teléfono de contacto</label>
                            <input class="form-input" id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555">
                        </div>
                        <div class="form-wrap">
                            <label class="form-label form-label-outside" for="contact-email">Correo electrónico</label>
                            <input class="form-input" id="contact-email" type="email" name="email" ref="contactEmail" placeholder="e.j. ventas@selssa.com">
                        </div>
                        <div class="form-wrap">
                            <label class="form-label form-label-outside" for="contact-message">Comentarios</label>
                            <textarea class="form-input" id="contact-message" name="message" ref="contactMessage" placeholder="Tu mensaje"></textarea>
                        </div>
                        <div class="form-wrap">
                            <button class="btn btn-block btn-dark" type="submit">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>