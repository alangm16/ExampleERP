<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/animate.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/foundation.min.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/font-awesome.min.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/owl.carousel.css" media="all">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/style.css">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css2/lightbox.min.css">
<link rel="stylesheet" type="text/css" href="<?= $ref_rel; ?>assets/css/ffl.css">


<style>
    /* hurtados con fines gatunos */
    .newsletter {
        padding: 18vh 0;
        background-image: url('<?php echo $ref_rel; ?>assets/images/newsletter.jpg');
        background-size: cover;
        height: 60vh;
        background-position: 0 -307px;
    }

    @media only screen and (max-width: 600px) {
        .mueve-title {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 10vw;
            /* Ajusta este valor según tus preferencias */
        }
    }

    .newsletter .content {
        max-width: 650px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .newsletter .content h2 {
        margin-bottom: 40px;
    }

    .newsletter .content .form-control {
        height: 50px;
        border: none;
    }

    .newsletter .content.form-control:focus {
        box-shadow: none;
        border: 2px solid #5C7761;
    }

    .newsletter .content .btn {
        min-height: 50px;
        border-radius: 0;
        background: #5C7761;
        color: #fff;
        font-weight: 600;
    }

    .input-group {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        width: 100%;
    }

    .input-group input {
        font-size: 16px !important;
    }
</style>

<!-- INICIA VENTANA EMERGENTE -->

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<style>
    .equal {
        display: flex;
        display: -webkit-flex;
        flex-wrap: wrap;
        align-items: stretch;
    }

    .close:hover {
        background-color: rgba(186, 204, 165, 0.57);
    }

    .modal-content {
        overflow-x: hidden;
        /* Evita el desbordamiento horizontal */
    }

    .modal-dialog {
        max-width: 55%;
    }
</style>

<?php if ($POPUP["ACTIVO"] == 1): ?>
    <div class="modal fade" id="modal-popup" tabindex="-1" role="dialog"
        style="background-color: rgba(186, 204, 165, 0.57)">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body" style="padding: 0;">
                    <div class="container-fluid">
                        <div class="row equal">
                            <div class="col-md-6"
                                style="padding: 0; border-top-left-radius: 6px; border-bottom-left-radius: 6px; background-image: url(<?php echo $global_public_repo . '/' . $POPUP["IMAGEN"] ?>);background-size: cover;background-position: 50% 50%;background-repeat: no-repeat;">
                            </div>
                            <div class="col-md-6"
                                style=" max-width: 100%; overflow-x: hidden; padding: 0 15px; background-image:  linear-gradient(195deg, rgba(125,160,126,0.577468487394958) 35%, rgba(186,204,160,0.7315301120448179) 72%) ">
                                <button type="button" class="close" data-dismiss="modal"
                                    style="font-size: 30px; opacity: .7; top: 1%; left: 93%;color: #28340a;">&times;</button>
                                <h2
                                    style="text-align: center; font-size: 35px; color: #232323; line-height: 50px; font-weight: 600; margin-top: 50px;">
                                    <?php echo $POPUP["TITULO"] ?>
                                </h2>
                                <h4 class="subheading"
                                    style="text-align: center; font-size: 30px; color: #232323; line-height: 45px; margin-top: 30px;">
                                    <?php echo $POPUP["SUBTITULO"] ?>
                                </h4>
                                <p class="feature-text" style="text-align: center; margin-top: 30px;">
                                    <?php echo $POPUP["TEXTO"] ?>
                                </p>
                                <div style="text-align: center; margin: 30px 0;">
                                    <?php if ($POPUP["BOTON_TEXTO"] != ""): ?>
                                        <a href="<?php echo $POPUP["BOTON_LINK"] ?>"
                                            class="btn btn-main"><?php echo $POPUP["BOTON_TEXTO"] ?></a>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-1.12.3.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script type="text/javascript">
        var $jq = jQuery.noConflict();
        $jq(document).ready(function ()
        {
            // Mostrar el modal al cargar la página
            $jq("#modal-popup").modal("show");

            // Manejar el cierre del modal
            $jq("#modal-popup").on("hidden.bs.modal", function ()
            {
                // Opcional: Guardar el estado para no mostrar el modal nuevamente
                localStorage.setItem("popup", "no-mostrar");
            });
        });
    </script>
<?php endif; ?>

<!-- TERMINA VENTANA EMERGENTE -->



<!-- Agenda una llamada -->
<div class="agenda-container d-none d-md-block ">
    <a href="contacto" class="agenda-link">
        <p class="p-agenda">Agenda una llamada</p>
        <button class="b-agenda"><i class="far fa-calendar"></i></button>
    </a>
</div>


<!-- Carrusel inicia hoy una nueva vida con food for life -->
<!-- Vista desktop -->
<div class="orbit d-none d-md-block" role="carrousel1" aria-label="Food for life" data-orbit style="padding-top:2%;">
    <div class="orbit-wrapper">
        <ul class="orbit-container" style="height: 700px;">
            <li class="orbit-slide is-active">
                <div style="background: linear-gradient(to right, #90A692 50%, transparent 100%), 
                url('<?= $ref_rel; ?>assets/images/landing/carrousel1.jpg') 
                no-repeat right center / contain !important; padding-left: 5%; 
                display: flex; align-items: center; height: 100%;">
                    <div style="display: flex; flex-direction: column; justify-content: center;">
                        <h1 class="font-carrousel1">INICIA HOY UNA NUEVA <br> VIDA CON
                            FOOD
                            FOR LIFE</h1>
                        <button class="button hollow b-carrousel" style="width: 200px;">INSCRÍBETE</button>
                    </div>
                </div>
            </li>
            <li class="orbit-slide is-active">
                <div style="background: linear-gradient(to right, #9099A6 55%, transparent 100%), 
                url('<?= $ref_rel; ?>assets/images/foodforlife/ccarrousel.png') 
                no-repeat right center / contain !important; padding-left: 5%; 
                display: flex; align-items: center; height: 100%;">
                    <div style="display: flex; flex-direction: column; justify-content: center;">
                        <h1 class="font-carrousel2">Diplomado</h1>
                        <h1 class="font-carrousel1">COMIDA SANA + VIDA SANA</h1>
                        <!-- <h1 class="font-carrousel2">Inicia 12 de febrero</h1> -->
                        <button class="button hollow b-carrousel2" style="width: 200px;">INSCRÍBETE</button>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <nav class="orbit-bullets">
        <button class="is-active" data-slide="0"></button>
        <button data-slide="1"></button>
    </nav>
</div>

<!-- Vista movil -->
<div class="orbit d-md-none" role="carrousel2" aria-label="Food for life movil" data-orbit style="padding-top:2%;">
    <div class="orbit-wrapper">
        <ul class="orbit-container" style="height: 350px;">
            <li class="orbit-slide is-active">
                <div style="background: linear-gradient(to right, #90A692 20%, transparent 100%), 
                url('<?= $ref_rel; ?>assets/images/landing/carrousel1.jpg') 
                no-repeat right center / contain !important; padding-left: 5%; 
                display: flex; align-items: center; height: 100%;">
                    <div style="height: 100%; display: flex; flex-direction: column; justify-content: flex-end;">
                        <h1 class="font-carrousel1m">INICIA HOY UNA NUEVA <br> VIDA CON
                            FOOD
                            FOR LIFE</h1>
                        <button class="button hollow b-carrousel" style="width: 200px;">INSCRÍBETE</button>
                    </div>
                </div>
            </li>
            <li class="orbit-slide is-active">
                <div style="background: linear-gradient(to right, #9099A6 25%, transparent 100%), 
                url('<?= $ref_rel; ?>assets/images/foodforlife/ccarrousel.png') 
                no-repeat right center / contain !important; padding-left: 5%; 
                display: flex; align-items: center; height: 100%;">
                    <div style="height: 100%; display: flex; flex-direction: column; justify-content: flex-end;">
                        <h1 class="font-carrousel2m">Diplomado</h1>
                        <h1 class="font-carrousel1m">COMIDA SANA + VIDA SANA</h1>
                        <!-- <h1 class="font-carrousel2m">Inicia 12 de febrero</h1> -->
                        <button class="button hollow b-carrousel2" style="width: 200px;">INSCRÍBETE</button>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <nav class="orbit-bullets">
        <button class="is-active" data-slide="0"></button>
        <button data-slide="1"></button>
    </nav>
</div>

<!-- Lo que nos mueve -->
<div class="pt-5 pb-5" style="background-color: #ffffff; z-index: 1; display: flex;">
    <div class="row custom-row-width justify-content-center">
        <div class="col-lg-7">
            <img class="float-right" style="width: 100%; height: 480px; object-fit: cover;"
                src="<?= $ref_rel; ?>assets/images/landing/lo_que_nos_mueve.png">
        </div>
        <div class="col-lg-5">
            <p class="mueve-title">Lo que nos mueve</p>
            <hr style="width: 50%; border: 2px solid #A690A4; float: left;">
            <p class="mueve-text">Nos impulsa la pasión por un cambio positivo hacia la humanidad, cultivamos un
                futuro
                saludable y sostenible mediante la nutrición integral consciente. Respetamos a la Tierra y sus
                procesos
                así
                como los de nosotros reconocemos el impacto de cada acto que tenemos en nuestro planeta. <br><br>
                Practicamos una nutrición que refleja autoconsciencia y re-conexión con los ciclos naturales y
                nuestros
                propios ciclos. La responsabilidad guía nuestras decisiones respetando a la naturaleza y a las manos
                que
                las
                trabajan.<br><br>
                ¡Cada elección cuenta! En Food For Life Institute, creemos que la nutrición consciente es un acto de
                amor
                hacia uno mismo y hacia el mundo.</p>
            <!-- <a href="#" class="primary bordered-dark button">Meet Our Teachers!</a> -->
        </div>
    </div>
</div>

<!-- Con lo que te nutres, si importa -->
<div
    style="background: url('<?= $ref_rel; ?>assets/images/landing/monica1.png'); background-size: cover; background-position: center; width: 100%; height: 600px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.5);">
        <!-- Versión desktop -->
        <div class="d-none d-md-flex justify-content-center align-items-center" style="height: 100%;">
            <div class="row">
                <div class="col-md-10">
                    <h1 class="video-title">CON LO QUE TE NUTRES, SÍ IMPORTA</h1>
                    <p class="video-text">Por medio de nuestros talleres y diplomados transformaremos tu vida desde una
                        nutrición consciente.</p>
                    <button class="button hollow b-vide1" onclick="console.log('inscrito');">INSCRÍBETE</button>
                </div>
                <div class="col-md-2 d-flex align-items-center justify-content-center">
                    <button class="button hollow b-vide2">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Versión móvil -->
        <div class="d-md-none d-flex justify-content-center align-items-center" style="height: 100%;">
            <div class="row justify-content-center text-center">
                <div class="col-md-10">
                    <div>
                        <h1 class="video-titlem">CON LO QUE TE <br> NUTRES, SÍ IMPORTA</h1>
                        <p class="video-textm pl-2 pr-2">Por medio de nuestros talleres y diplomados transformaremos tu
                            vida desde una nutrición consciente.</p>
                        <button class="button hollow b-vide1m" onclick="console.log('inscrito');">INSCRÍBETE</button>
                    </div>
                </div>
                <div class="col-12 mt-5">
                    <button class="button hollow b-vide2m">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="reveal" id="exampleModal1" data-reveal style="height: 250px;">
    <h1>Modal para el video</h1>
    <p class="lead">Según el diseño.</p>
    <button class="close-button" data-close aria-label="Close modal" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<!-- Quién es Mónica Strauss -->
<div class="pt-5 pb-5" style="background-color: #ffffff; z-index: 1; display: flex;">
    <div class="row custom-row-width justify-content-center">
        <div class="col-md-4 d-none d-md-block">
            <img class="float-right " style="width: 80%; height:95%; object-fit: cover; margin-right: 10%;"
                src="<?= $ref_rel; ?>assets/images/landing/monica.jpg">
        </div>
        <div class="col-md-7 pr-5">
            <p class="monica-title d-none d-md-block">¿Quién es Monica Strauss?</p>
            <p class="monica-titlem d-md-none">¿Quién es Monica Strauss?</p>
            <p class="monica-comilla">“</p>
            <p class="monica-text  d-none d-md-block">La información y la educación son el medio para alcanzar la
                transformación personal.
                El autoconocimiento y la autoescucha son las herramientas con las cuales la vida nos invita a andar
                por el camino de la salud y el bienestar.</p>
            <p class="monica-textm d-md-none">La información y la educación son el medio para alcanzar la
                transformación
                personal.
                El autoconocimiento y la autoescucha son las herramientas con las técnicas de la vida nos invita a
                andar por el camino de la salud y el bienestar.</p>
            <p class="monica-comilla text-right">”</p>
            <div style="border-top: 1px solid #90A692; border-bottom: 1px solid #90A692 !important">
                <ul class="accordion" data-accordion data-allow-all-closed="true" style="width: 100%;">
                    <li class="accordion-item" data-accordion-item style="height: 100%;">
                        <!-- Accordion tab title -->
                        <a href="#" class="accordion-title" style="color: #90A692 !important;">
                            CONOCE A MONICA STRAUSS
                        </a>

                        <div class="accordion-content" data-tab-content
                            style="border-color: transparent; background-color: transparent;">
                            <p>Lo que empezó como un proyecto de transformación personal,después de estar muy cerca de
                                la enfermedad y mi trastorno de alimentación, hatransformado a más de 5,000 vidas.
                                <br>
                                Cada vida que cambia en Food for Life Institute se convierteen mi motor para brindar
                                información actualizada y veraz que te permitare-conectar con tu cuerpo, quererlo y
                                cuidarlo.
                                <br>
                                Mi formación como psicóloga, chef y más de 28 años comoinvestigadora y docente en el
                                campo de la nutrición funcional, me permitióentender el origen de las enfermedades desde
                                las esferas biológica,psicológica, emocional y social, integrándolas en un solo plan de
                                estudios teórico-práctico con el quepodrás cambiar tu vida desde el primer día.
                            </p>
                        </div>
                    </li>
                </ul>
                <!--div class="row pt-2 pb-2">
                    <p class="monica-text ml-3 mb-0" style="font-size: 20px; line-height: 1;">CONOCE A MÓNICA
                        STRAUSS
                    </p>
                    <a class="ml-auto mr-4" style="font-size: 20px; "><i class="fas fa-plus"></i></a>
                </div -->
            </div>
        </div>
    </div>
</div>

<!-- Inscripción newsletter -->
<div id="newsletter" class="pt-5" style="background-color: #E5E7EA; z-index: 1; align-items: center;">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <h1 class="nl-title mb-5">Inscríbete a nuestro newsletter y entérate de nuestros eventos así como de lo
                más
                destacado en nutrición y bienestar</h1>
        </div>
    </div>
    <div class="row pb-5 justify-content-center">
        <div class="col-12 col-md-4">
            <input type="text" placeholder="NOMBRE">
        </div>
        <div class="col-12 col-md-4">
            <input type="text" placeholder="CORREO ELECTRÓNICO">
        </div>
        <div class="col-12 col-md-4 align-self-center">
            <button class="button hollow b-carrousel2 btn-block" onclick="console.log('inscrito');">INSCRIBIRME</button>
        </div>
    </div>

</div>

<!-- Las voces de la comunidad FFL-->
<!-- Version desktop -->
<div id="testimonials desk " class="pt-5 pb-2 d-none d-md-block" style="background-color: #ffffff;">
    <h1 class="voces-title align-self-center">Las voces de la comunidad FFL</h1>
    <div class="row pt-5 pb-5">
        <div class="orbit" role="carrousel2" aria-label="Testimonials" data-orbit style=" width: 100%;">
            <div class="orbit-wrapper">
                <ul class="orbit-container" style="height: 250px;">
                    <li class="orbit-slide is-active">
                        <div class="row">
                            <div class="col-2 d-flex align-items-center">
                                <img src="<?= $ref_rel; ?>assets/images/testimonials/maru_tayabas.jpg"
                                    alt="Maru Tayabas" style="border-radius: 50%;">
                            </div>
                            <div class="col-10">
                                <h1 class="voces-subtitle">Maru Tayabas</h1>
                                <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos”
                                </p>
                                <p class="voces-text1">
                                    Food for Life Institute me
                                    ha dado todas las herramientas en cuanto a información y cambios en mi estilo de
                                    vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                    verme
                                    de una manera integral.
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <div class="row">
                            <div class="col-2 d-flex align-items-center">
                                <img src="<?= $ref_rel; ?>assets/images/testimonials/gaby_monroy.png" alt="Gaby Monroy"
                                    style="border-radius: 50%;">
                            </div>
                            <div class="col-10">
                                <h1 class="voces-subtitle">Gaby Monroy</h1>
                                <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos”
                                </p>
                                <p class="voces-text1">
                                    Food for Life Institute me
                                    ha dado todas las herramientas en cuanto a información y cambios en mi estilo de
                                    vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                    verme
                                    de una manera integral.
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <div class="row">
                            <div class="col-2 d-flex align-items-center">
                                <img src="<?= $ref_rel; ?>assets/images/testimonials/maria_boullosa.jpg"
                                    alt="Maria Boullosa" style="border-radius: 50%;">
                            </div>
                            <div class="col-10">
                                <h1 class="voces-subtitle">María Boullosa</h1>
                                <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos”
                                </p>
                                <p class="voces-text1">
                                    Food for Life Institute me
                                    ha dado todas las herramientas en cuanto a información y cambios en mi estilo de
                                    vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                    verme
                                    de una manera integral.
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <div class="row">
                            <div class="col-2 d-flex align-items-center">
                                <img src="<?= $ref_rel; ?>assets/images/testimonials/sara_corrales.png"
                                    alt="Sara Corrales" style="border-radius: 50%;">
                            </div>
                            <div class="col-10">
                                <h1 class="voces-subtitle">Sara Corrales</h1>
                                <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos”
                                </p>
                                <p class="voces-text1">
                                    Food for Life Institute me
                                    ha dado todas las herramientas en cuanto a información y cambios en mi estilo de
                                    vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                    verme
                                    de una manera integral.
                                </p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <nav class="orbit-bullets">
                <button class="is-active" data-slide="0"></button>
                <button data-slide="1"></button>
                <button data-slide="2"></button>
                <button data-slide="3"></button>
            </nav>
        </div>
    </div>
</div>
<!-- Version movil -->
<div id="testimonials movil" class="pt-5 pb-2 d-md-none" style="background-color: #ffffff;">
    <h1 class="voces-title align-self-center">Las voces de la comunidad FFL</h1>
    <div class="row pt-5 pb-5">
        <div class="orbit" role="carrousel2" aria-label="Testimonials" data-orbit style=" width: 98%; margin-left: auto;
    margin-right: auto;">
            <div class="orbit-wrapper">
                <ul class="orbit-container" style="height: 400px;">
                    <li class="orbit-slide is-active">
                        <img src="<?= $ref_rel; ?>assets/images/testimonials/maru_tayabas.jpg" alt="Maru Tayabas"
                            class="testimonial-img">
                        <div class="testimonial-content">
                            <h1 class="voces-subtitle">Maru Tayabas</h1>
                            <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos” </p>
                            <p class="voces-text1">
                                Food for Life Institute me ha dado todas las herramientas en cuanto a información y
                                cambios en mi estilo de
                                vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                verme de una manera integral.
                            </p>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <img src="<?= $ref_rel; ?>assets/images/testimonials/gaby_monroy.png" alt="Gaby Monroy"
                            class="testimonial-img">
                        <div class="testimonial-content">
                            <h1 class="voces-subtitle">Gaby Monroy</h1>
                            <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos” </p>
                            <p class="voces-text1">
                                Food for Life Institute me ha dado todas las herramientas en cuanto a información y
                                cambios en mi estilo de
                                vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                verme de una manera integral.
                            </p>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <img src="<?= $ref_rel; ?>assets/images/testimonials/maria_boullosa.jpg" alt="María Boullosa"
                            class="testimonial-img">
                        <div class="testimonial-content">
                            <h1 class="voces-subtitle">María Boullosa</h1>
                            <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos” </p>
                            <p class="voces-text1">
                                Food for Life Institute me ha dado todas las herramientas en cuanto a información y
                                cambios en mi estilo de
                                vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                verme de una manera integral.
                            </p>
                        </div>
                    </li>
                    <li class="orbit-slide">
                        <img src="<?= $ref_rel; ?>assets/images/testimonials/sara_corrales.png" alt="Sara Corrales"
                            class="testimonial-img">
                        <div class="testimonial-content">
                            <h1 class="voces-subtitle">Sara Corrales</h1>
                            <p class="voces-text2">"Food for Life cambió mi vida, sanando mis padecimientos” </p>
                            <p class="voces-text1">
                                Food for Life Institute me ha dado todas las herramientas en cuanto a información y
                                cambios en mi estilo de
                                vida para lograr la sanación de mis padecimientos, me ha enseñado a conocerme y
                                verme de una manera integral.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
            <nav class="orbit-bullets">
                <button class="is-active" data-slide="0"></button>
                <button data-slide="1"></button>
                <button data-slide="2"></button>
                <button data-slide="3"></button>
            </nav>
        </div>
    </div>
</div>

<!-- Únete a la conversación-->
<div id="feed" class="pt-5" style="background-color: #B3CEB6;">
    <div class="section-title">
        <h1 class="feed-title">Únete a la conversación</h1>
        <p class="feed-text">Siguenos en: @foodforlifeinstitute</p>
    </div>
    <div class="row pb-5">
        <iframe width="560" height="600" src="https://www.instagram.com/foodforlifeinstitute/embed"></iframe>
    </div>
</div>