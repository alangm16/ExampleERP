<style>
    .page-title:before {
        background-color: rgba(0, 0, 0, 0.4);
    }

    .page-title {
        background-image: url('<?php echo $global_public_repo . '/' . $SECCIONES["Condiciones"]["Condiciones-1-fondo"][0]; ?>');
        /* background-image: url('assets/images/background/50.jpg'); */
        background-position: center center;
        background-size: cover;
    }

    .reglas-casa {
        margin: 0 10rem;
       

    }

    .reglas-casa div.text {
        font-size: 17px;
    }

    .page-title li {
        font-size: 24px !important;
    }

    .yellow {
        color: #f7dc67;
    }

    .title {
        color: white;
        font-size: 50px;
    }

    p.main-text {
        text-align: center;
        font-weight: bold;
        font-size: 1.5rem;
    }

    .image-container {
        display: flex;
        justify-content: center;
    }

    .reglas-image {
        width: 20rem;
    }

    .reglas-casa li {
        margin: 2rem 0;
        padding: 0 1.5rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .reglas-casa em {
        display: block;
        width: 80%;
    }

    @media (max-width: 768px) {
        .reglas-casa {
            margin: 0 3rem;
        }
    }
</style>
<section id="condicion">
    <section id="condiciones">

        <section class="page-title">
            <div class="auto-container">
                <div class="content">
                    <h2 class="title"><?php echo $SECCIONES["Condiciones"]["Introduccion-1-titulo"][0]; ?></h2>
                    <!-- <h2 class="title">Términos y Condiciones</h2> -->
                    <div class="text">
                        <p><?php echo $SECCIONES["Condiciones"]["Introduccion-1-descripcion"][0]; ?></p>
                        <!-- <p>Conoce las pautas que rigen tu experiencia en KROW.</p> -->
                    </div>
                    <ul class="page-breadcrumb">
                        <li><span class="yellow">Inicio</span></li>
                        <li><?php echo $SECCIONES["Condiciones"]["Introduccion-1-ruta"][0]; ?></li>
                        <!-- <li>Términos y Condiciones</li> -->
                    </ul>
                </div>
            </div>
        </section>


        <div class="reglas-casa">
            <div class="content">
                <p class="main-text"><?php echo $SECCIONES["Condiciones"]["Terminos-1-titulo"][0]; ?></p>
                <!-- <p class="main-text">Términos y Condiciones .</p> -->
                <ul class="accordion-box">

                    <li class="accordion block active-block">
                        <div class="acc-btn active">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condiciones-1"][0]; ?></em>
                            <!-- <em>Bienvenido</em> -->
                        </div>
                        <div class="acc-content" style="display: block;">
                            <div class="content">
                                <div class="text"><?php echo $SECCIONES["Condiciones"]["Condiciones-1-descripcion"][0]; ?></div>
                                <!-- <div class="text">Bienvenido/a a KROW Estos términos y condiciones ("Términos") establecen los derechos y obligaciones 
                                legales entre KROW y los usuarios de nuestros servicios. Al acceder o utilizar nuestros servicios, aceptas cumplir con 
                                estos Términos. Si no estás de acuerdo con alguna parte de estos Términos, te pedimos que no utilices nuestros 
                                servicios.</div> -->
                            </div>
                        </div>
                    </li>

                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-1-titulo"][0]; ?></em>
                            <!-- <em>1. Uso de las Instalaciones y Acceso a Términos y Condiciones </em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-1-descripcion"][0]; ?>
                                </div>
                                <!-- <div class="text"><b>1.1.</b> Al ingresar y utilizar las instalaciones de KROW en Querétaro, los usuarios aceptan comprometerse
                                con los términos y condiciones aquí establecidos y cualquier regla interna de KROW. Se informa a todas las personas dentro
                                de KROW que se dan por enteradas del reglamento vigente, el cual puede cambiar sin previo aviso. El reglamento completo está
                                disponible y visible para revisión en la página web: <a href="https://www.krow.com.mx/reglamento">www.krow.com.mx/reglamento</a>. <br> <b>1.2.</b> Se espera que los miembros revisen 
                                regularmente el reglamento en la página web mencionada para mantenerse actualizados sobre cualquier cambio.</div> -->
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-2-titulo"][0]; ?></em>
                            <!-- <em>2. Autorización para Uso de Imágenes</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-2-descripcion"][0]; ?>
                                <!-- <b>2.1.</b> Al ingresar a KROW, los miembros otorgan a KROW y sus asociados una autorización irrevocable para utilizar su imagen,
                                fotografías y material visual relacionado con su presencia en KROW con fines comerciales, promocionales, de ventas, marketing
                                y en las redes sociales. Esta autorización es concedida de manera gratuita y sin necesidad de previo aviso. <br> <b>2.2.</b> Se 
                                reconoce que KROW será propietario exclusivo de todos los derechos de propiedad intelectual asociados con las imágenes 
                                mencionadas en el <b>"punto 2.1".</b>  -->
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-3-titulo"][0]; ?></em>
                            <!-- <em>3. Privacidad</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-3-descripcion"][0]; ?>
                                </div>
                                <!-- <div class="text"><b>3.1.</b> KROW valora y respeta la privacidad de sus miembros. Se alienta a revisar el Aviso de Privacidad
                                 disponible en la página web <a href="https://www.krow.com.mx/reglamento">www.krow.com.mx/reglamento</a> para obtener información detallada sobre cómo se recopilan, 
                                 almacenan y utilizan los datos personales.</div> -->
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-4-titulo"][0]; ?></em>
                            <!-- <em>4. Reservas y Uso de Espacios Comunes</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-4-descripcion"][0]; ?>

                                <!-- <b>4.1.</b> La reserva de espacios comunes y salas de reuniones está sujeta a disponibilidad y debe seguir las siguientes
                                pautas: <br> <b>4.1.1.</b> Las reservas deben realizarse con anticipación a través de la aplicación de usuarios y están 
                                sujetas a confirmación por parte del equipo de KROW. <br> <b>4.1.2.</b> El uso de espacios comunes y salas de reuniones 
                                está destinado exclusivamente para actividades profesionales y de trabajo en equipo. <br> <b>4.1.3.</b> Se espera que los 
                                usuarios respeten el tiempo asignado en sus reservas y desalojen los espacios al concluir su período. <br> <b>4.1.4.</b> 
                                Cualquier cambio en la reserva debe notificarse con anticipación a través de la aplicación, y las modificaciones están 
                                sujetas a la aprobación del equipo de KROW. <br> <b>4.1.5.</b> KROW se reserva el derecho de cancelar o ajustar reservas
                                en caso de necesidades operativas o eventos especiales. <br> <b>4.1.6.</b> Las políticas específicas de reserva y uso de
                                salas de reuniones se detallan en el contrato de membresía individual. -->

                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-5-titulo"][0]; ?></em>
                            <!-- <em>5. Cancelación y Reembolsos</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-5-descripcion"][0]; ?>

                                    <!-- <b>5.1.</b> Las condiciones de cancelación y reembolso son detalladas en el contrato de membresía individual. Se 
                                    aconseja encarecidamente revisar estas políticas con detenimiento antes de proceder con la formalización de la 
                                    membresía. <br> <b>5.2.</b> En caso de ser necesario realizar una cancelación, los usuarios deben seguir el 
                                    procedimiento establecido en el contrato y notificar al equipo de KROW con la mayor antelación posible. -->
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-6-titulo"][0]; ?></em>
                            <!-- <em>6. Exención de Responsabilidad</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-6-descripcion"][0]; ?>
                                    <!-- <b>6.1.</b> Al utilizar los servicios de KROW, los miembros aceptan que KROW no será responsable de cualquier
                                    daño, pérdida o lesión resultante de su uso de los servicios, instalaciones o actividades dentro de las instalaciones de KROW.
                                    <br> <b>6.2.</b> KROW no se hace responsable de cualquier pérdida, daño o robo de objetos personales dejados en nuestras 
                                    instalaciones. <br> <b>6.3.</b> Exención de Responsabilidad por Acciones de Otros Usuarios, KROW no asume responsabilidad
                                    por las acciones o comportamientos de otros usuarios dentro de las instalaciones. Cada persona es responsable de su propia 
                                    conducta, y KROW no se hace responsable de disputas, malentendidos o cualquier situación que pueda surgir entre usuarios. 
                                    Cualquier problema con otro usuario debe ser manejado directamente entre las partes involucradas, y KROW no se responsabiliza
                                    por eventos resultantes de interacciones entre usuarios. -->
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-7-titulo"][0]; ?></em>
                            <!-- <em>7. Cambios en los Términos y Condiciones</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-7-descripcion"][0]; ?>
                                    <!-- <b>7.1.</b> KROW se reserva el derecho de realizar modificaciones en estos términos y condiciones en cualquier momento.
                                    Dichos cambios tendrán efecto a partir de la fecha de la actualización. La responsabilidad de estar al tanto de 
                                    modificaciones recae en los miembros, ya que no es obligación de KROW notificar de manera individual sobre cada cambio.
                                    <br> <b>7.2.</b> Se alienta a los miembros a revisar regularmente los términos y condiciones en la página web de KROW para 
                                    mantenerse informados sobre cualquier ajuste. La continuación del uso de los servicios después de cambios en los 
                                    términos y condiciones constituirá la aceptación de las nuevas disposiciones. -->
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="accordion block">
                        <div class="acc-btn">
                            <div class="icon-outer">
                                <span class="icon icon-pluss flaticon-plus-symbol"></span>
                                <span class="icon icon-minuss flaticon-substract"></span>
                            </div>
                            <em><?php echo $SECCIONES["Condiciones"]["Condicion-8-titulo"][0]; ?></em>
                            <!-- <em>8. Fotografías y Grabaciones en KROW</em> -->
                        </div>
                        <div class="acc-content" style="display: none;">
                            <div class="content">
                                <div class="text">
                                    <?php echo $SECCIONES["Condiciones"]["Condicion-8-descripcion"][0]; ?>
                                    <!-- <b>8.1.</b> Al ingresar y utilizar las instalaciones de KROW, los miembros y visitantes aceptan y otorgan a KROW el 
                                    derecho no exclusivo de tomar fotografías y grabar videos durante su estancia en las instalaciones. Estas imágenes 
                                    podrán ser utilizadas con fines comerciales, promocionales y de ventas, sin previo aviso y sin requerir el consentimiento
                                    adicional de los individuos capturados en dichas imágenes. <br> <b>8.2.</b> KROW se compromete a utilizar estas imágenes de manera 
                                    respetuosa y coherente con la privacidad de sus miembros y visitantes. Sin embargo, al aceptar estos términos, los usuarios
                                    comprenden que las fotografías y grabaciones pueden ser utilizadas en diversos materiales promocionales, publicaciones en 
                                    redes sociales, campañas de marketing y otros medios destinados a la promoción de KROW y sus servicios. <br> <b>8.3.</b> 
                                    Cualquier objeción específica a la inclusión de una imagen en material promocional debe ser comunicada por escrito a 
                                    KROW en un plazo de siete (7) días después de la publicación de la imagen. KROW hará esfuerzos razonables para abordar
                                    y resolver dichas objeciones, siempre que sea posible -->
                                </div>
                            </div>
                        </div>
                    </li>
                    
                </ul>


                <div class="text">
                    <p class="main-text"><?php echo $SECCIONES["Condiciones"]["Aviso-1"][0]; ?>
                    </p>
                    <!-- <p class="main-text">Al ingresar a KROW, los miembros reconocen haber leído, entendido y aceptado estos términos y condiciones. Para preguntas o inquietudes, se insta a comunicarse con el equipo de KROW antes de formalizar la membresía.</p> -->
                </div>
                <br>

                <p class="main-text"><?php echo $SECCIONES["Condiciones"]["Aviso-2"][0]; ?></p>
                <!-- <p class="main-text">Estos términos y condiciones constituyen un acuerdo vinculante entre KROW y sus miembros e invitados.</p> -->
                
            </div>
            <br>
        </div>

    </section>
</section>