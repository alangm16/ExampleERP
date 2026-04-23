<style>
    .page-title:before {
        background-color: rgba(0, 0, 0, 0.4);
    }

    .page-title {
        background-image: url('<?php echo $global_public_repo . '/' . $SECCIONES["Avisos"]["Introduccion-1-fondo"][0]; ?>');
        /* background-image: url('assets/images/background/reglas-casa.jpg'); */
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

    .yellow2 {
        color: #dfc552;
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

    .reglas-casa li {
        margin: 2rem 0;
        padding: 0 1.5rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .reglas-casa em {
        display: block;
        width: 80%;
    }

    .info-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .info-container p {
        margin: 0.1rem;
    }

    @media (max-width: 768px) {
        .reglas-casa {
            margin: 0 3rem;
        }
    }
</style>
<section id="avisos">
    <section class="page-title">
        <div class="auto-container">
            <div class="content">
                <h3 class="title"><?php echo $SECCIONES["Avisos"]["Introduccion-1-titulo"][0]; ?></h3>
                <!-- <h3 class="title">Avisos de privacidad</h3> -->
                <ul class="page-breadcrumb">
                    <li><span class="yellow">Inicio</span></li>
                    <li><?php echo $SECCIONES["Avisos"]["Introduccion-1-ruta"][0]; ?></li>
                    <!-- <li>Avisos de privacidad</li> -->
                </ul>
            </div>
        </div>
    </section>
    <br><br>

    <div class="reglas-casa">
        <div class="text" style="text-transform: uppercase; font-weight: bold; color: black; text-align:center;">
            <span class="yellow2">
                <?php echo $SECCIONES["Avisos"]["Avisos-1-titulo"][0]; ?>
            </span>
            </br>
            <?php echo $SECCIONES["Avisos"]["Avisos-1-subtitulo"][0]; ?>
        </div>

        <!-- <div class="text" style="text-transform: uppercase; font-weight: bold; color: black; text-align:center;"><span class="yellow2">En KROW, ubicado en C. Héroe de Nacozari 25B, Centro, 76000 Santiago de Querétaro, Qro., somos conscientes de la importancia de proteger los datos personales de nuestros usuarios y clientes.</span>  </br> Este aviso de privacidad tiene como objetivo informarte sobre cómo recopilamos, utilizamos, almacenamos y protegemos la información personal que nos proporcionas.</div> -->
        <br>
        <ul class="accordion-box">
            <li class="accordion block active-block">
                <div class="acc-btn active">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-1-titulo"][0]; ?></em>
                    <!-- <em>Información recopilada</em> -->
                </div>
                <div class="acc-content" style="display: block;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-1-descripcion"][0]; ?></div>
                        <!-- <div class="text">Podemos recopilar datos personales, como tu nombre, dirección de correo electrónico, número de teléfono, dirección, información de facturación y cualquier otra información relevante que nos proporciones al utilizar nuestros servicios o al suscribirte a ellos.</div> -->
                    </div>
                </div>
            </li>
            <li class="accordion block">
                <div class="acc-btn">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-2-titulo"][0]; ?></em>
                    <!-- <em>Uso de la información</em> -->
                </div>
                <div class="acc-content" style="display: none;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-2-descripcion"][0]; ?></div>
                        <!-- <div class="text">Utilizaremos la información recopilada con el fin de proporcionar y mejorar nuestros servicios, gestionar el acceso a nuestras instalaciones, realizar actividades de facturación, responder a consultas y brindar asistencia técnica, enviar comunicaciones relacionadas con nuestros servicios y cumplir con las obligaciones legales aplicables.</div> -->
                    </div>
                </div>
            </li>
            <li class="accordion block">
                <div class="acc-btn">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-3-titulo"][0]; ?></em>
                    <!-- <em>Compartir información</em> -->
                </div>
                <div class="acc-content" style="display: none;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-3-descripcion"][0]; ?></div>
                        <!-- <div class="text">Podemos compartir tus datos personales con terceros proveedores de servicios que nos asisten en la operación y el mantenimiento de nuestros servicios. Estos proveedores están sujetos a obligaciones de confidencialidad y solo utilizarán tus datos personales de acuerdo con nuestras instrucciones.</div> -->
                    </div>
                </div>
            </li>
            <li class="accordion block">
                <div class="acc-btn">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-4-titulo"][0]; ?></em>
                    <!-- <em>Seguridad de datos</em> -->
                </div>
                <div class="acc-content" style="display: none;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-4-descripcion"][0]; ?></div>
                        <!-- <div class="text">Hemos implementado medidas de seguridad técnicas, administrativas y físicas para proteger tus datos personales contra pérdida, robo, acceso no autorizado, divulgación, alteración o destrucción.</div> -->
                    </div>
                </div>
            </li>
            <li class="accordion block">
                <div class="acc-btn">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-5-titulo"][0]; ?></em>
                    <!-- <em>Derechos del titular de los datos</em> -->
                </div>
                <div class="acc-content" style="display: none;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-5-descripcion"][0]; ?></div>
                        <!-- <div class="text">Como titular de los datos personales, tienes derechos para acceder, rectificar, cancelar y oponerte al tratamiento de tus datos. Puedes ejercer estos derechos enviándonos una solicitud por escrito a través de los datos de contacto que se proporcionan a continuación.</div> -->
                    </div>
                </div>
            </li>
            <li class="accordion block">
                <div class="acc-btn">
                    <div class="icon-outer">
                        <span class="icon icon-pluss flaticon-plus-symbol"></span>
                        <span class="icon icon-minuss flaticon-substract"></span>
                    </div>
                    <em><?php echo $SECCIONES["Avisos"]["Informacion-6-titulo"][0]; ?></em>
                    <!-- <em>Cambios al aviso de privacidad</em> -->
                </div>
                <div class="acc-content" style="display: none;">
                    <div class="content">
                        <div class="text"><?php echo $SECCIONES["Avisos"]["Informacion-6-descripcion"][0]; ?></div>
                        <!-- <div class="text">Nos reservamos el derecho de realizar cambios o actualizaciones a este aviso de privacidad en cualquier momento. Te recomendamos revisar periódicamente esta información para estar informado sobre cualquier cambio.</div> -->
                    </div>
                </div>
            </li>
        </ul>
        <br>
        <div class="text info-container">
            <?php echo $SECCIONES["Avisos"]["Informacion-1"][0]; ?>

            <!-- <p>Si tienes alguna pregunta o inquietud sobre nuestro aviso de privacidad o sobre cómo tratamos tus datos personales, por favor contáctanos a través de los siguientes datos de contacto:</p>
        <p>KROW</p>
        <p>C. Héroe de Nacozari 25B, Centro, 76000 Santiago de Querétaro, Qro.</p>
        <p>442 224 3559</p>
        <p>hi@krow-wrok.com</p>    
        <p>Fecha de entrada en vigor: 01 de Julio 2023</p> -->
        </div>
    </div>
    <br><br>
</section>