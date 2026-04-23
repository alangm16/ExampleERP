<?php
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true") {
    echo '<script> let logged = true;</script>';
    echo '<script> const email = "' . addslashes($_SESSION["usuario"]) . '";</script>';
    echo '<script> const id_alumno = "' . (isset($_SESSION["id_usuario"]) ? addslashes($_SESSION["id_usuario"]) : '') . '";</script>';
} else {
    echo '<script> let logged = false;</script>';
    echo '<script> const id_alumno = "";</script>';
}
?>
<div class="rbt-slider-main-wrapper position-relative" id="vue-course"> <!-- CONEXION APP VUE -->
    <!-- Start Banner Area  -->
    <div class="swiper rbt-banner-activation rbt-slider-animation rbt-arrow-between">
        <div class="swiper-wrapper">
            <!-- Start Single Banner  -->
            <div class="swiper-slide">
                <div style="margin-top:0;" class="rbt-banner-area rbt-banner-6 variation-03 bg_image bg_image--17"
                    data-gradient-overlay="5">
                    <div class="wrapper w-100">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <div class="inner text-center">
                                        <div class="section-title">
                                            <span style="background-color:transparent; color:#F89D35;" class="">PLATAFORMA <strong>EDUCATIVA</strong></span>
                                        </div>
                                        <h1 style="font-size: 4.8rem;" class="title w-700">Educación Emocional MATEA
                                            <br /> <strong class="color-white"
                                                style="font-size: 2.2rem;font-weight: normal;">Curso en línea</strong>
                                        </h1>
                                        <div class="button-group" v-cloak>
                                            <a v-if="tieneCurso == false" class="rbt-btn" href="./payment"
                                                style="background-color: #77BD43">
                                                <span>¡Inscríbete!</span>
                                            </a>
                                            <a class="rbt-btn" v-else :href="'./vista-curso?ID_CURSO=' + datos_curso.ID + '&ARTICULO=0-0'"
                                                style="background-color: #77BD43">
                                                <span>Continuar</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Single Banner  -->
        </div>
        <div class="rbt-swiper-arrow rbt-arrow-left">
            <div class="custom-overfolow">
                <i class="rbt-icon feather-arrow-left"></i>
                <i class="rbt-icon-top feather-arrow-left"></i>
            </div>
        </div>
        <div class="rbt-swiper-arrow rbt-arrow-right">
            <div class="custom-overfolow">
                <i class="rbt-icon feather-arrow-right"></i>
                <i class="rbt-icon-top feather-arrow-right"></i>
            </div>
        </div>
    </div>
    <div class="swiper rbt-swiper-thumb rbtmySwiperThumb">
    </div>
    <!-- End Banner Area  -->

    <!-- Start Button Area  -->
    <div style="background-color: #FEF9EF; justify-content:center;" class="rbt-video-area rbt-section-gapTop"
        id="about">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div style="margin-top:-30px;" class="text-center">
                    <p class="textodes1"><strong>Este curso fue creado minuciosamente utilizando estrategias y técnicas
                            de manejo de emociones,</strong> teniendo por objeto el despliegue completo de las
                        potencialidades de la persona, de sus valores, de sus principios como individuo miembro de una
                        familia y de una sociedad.</p>
                </div>
                <div class="contenedor1">
                    <div class="contenedorvideo" role="region" aria-label="Video promocional del curso">
                        <video class="video-responsive"
                            src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/202411041637152824551b062f8eb6bd2dad341bea3ff1.mp4"
                            muted autoplay loop playsinline controls
                            aria-label="Video promocional del curso Educación Emocional MATEA"
                            title="Video promocional del curso Educación Emocional MATEA">
                            <p>Tu navegador no soporta la reproducción de video. <a
                                    href="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/202411041637152824551b062f8eb6bd2dad341bea3ff1.mp4">Descarga
                                    el video aquí</a>.</p>
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Button Area  -->

<div class="wrapper" style="background-color: #F89D35;">
    <div class="container" style="color:white;">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4 col-sm-12 mt--80 mb--80 mt_sm--20 mb_sm--10 mt_md--20 mb_md--10">
                <div class="content">
                    <h2 class="title" style=" color: white;" data-sal="slide-up" data-sal-duration="700">¿Qué incluye el
                        curso?</h2>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12 mt--80 mb--80 mt_sm--0 mb_sm--0 mt_md--0 mb_md--0" data-sal="slide-up"
                data-sal-duration="700">

                <p class="mt_sm--10 mt_md--10"><i class="fa-solid fa-check"></i><strong> Producciones
                        audiovisuales</strong></p>
                <p class="textoc1 mb_sm--10">Podrás encontrar videos grabados con la mejor calidad, dinámicos y
                    llamativos.</p>

                <p class="mt_sm--10 mt_md--10"><i class="fa-solid fa-check"></i><strong> Diario Emocional</strong></p>
                <p class="textoc1">Los ejercicios de este diario están diseñados para que sean espacios de
                    introspección, reflexión, autoconocimiento y crecimiento.</p>
            </div>

            <div class="col-lg-4 col-sm-12 mt--80 mb--80 mt_sm--20 mt_md--20 mb_sm--20 mb_sm--10  mb_md--20"
                data-sal="slide-up" data-sal-duration="700">
                <p><i class="fa-solid fa-check"></i><strong> Herramientas académicas</strong></p>
                <p class="textoc1">Estas herramientas tienen información que refuerza los temas.</p>
            </div>
        </div>
    </div>
</div>

<!-- Start Potenciadores y Bonificaciones Area  -->
<div id="vue-potenciadores" class="wrapper potenciadores-bonificaciones-wrapper" v-cloak>
    <div class="container potenciadores-bonificaciones-container">
        <div class="row potenciadores-bonificaciones-row-title">
            <div class="col-lg-12">
                <div class="potenciadores-bonificaciones-section-title">
                    <h2 class="potenciadores-bonificaciones-title">Potenciadores y bonificaciones</h2>
                    <p class="potenciadores-bonificaciones-description">Completa retos especiales y obtén bonificaciones adicionales que te ayudarán a potenciar tu aprendizaje. ¡Cada esfuerzo cuenta y cada logro te acerca más a tus objetivos!</p>
                </div>
            </div>
        </div>
        <div class="row potenciadores-bonificaciones-row-content">
            <div class="col-lg-6 col-sm-12" data-sal="slide-up" data-sal-duration="700">
                <div class="potenciador-card">
                    <h3 class="potenciador-title">
                        <i class="fa-solid fa-rocket"></i>Potenciadores
                    </h3>
                    <p class="potenciador-description">
                        Los potenciadores son retos especiales que premian cuando entregas cierto número de evidencias del mismo tipo en un solo día. Por ejemplo: si entregas 3 evidencias de SER en un día, recibes un bonus especial. No dependen de fechas, sino de cumplir el reto.
                    </p>
                    <div v-if="potenciadores_activos && potenciadores_clases.length > 0" class="potenciadores-list">
                        <h4 class="potenciadores-subtitle">Potenciadores disponibles:</h4>
                        <div v-for="potenciador in potenciadores_clases" :key="potenciador.ID" class="potenciador-item">
                            <div class="potenciador-header">
                                <strong class="potenciador-clase">{{potenciador.CLASE}}</strong>
                                <span class="potenciador-badge">+{{potenciador.PUNTOS}} puntos</span>
                            </div>
                            <p class="potenciador-info">
                                <i class="fa-solid fa-tasks"></i>
                                Entrega <strong>{{potenciador.EVIDENCIAS_REQUERIDAS}}</strong> evidencias en un día
                            </p>
                            <p v-if="potenciador.DESCRIPCION" class="potenciador-descripcion">{{potenciador.DESCRIPCION}}</p>
                        </div>
                    </div>
                    <div v-else class="potenciador-empty">
                        <p>Los potenciadores estarán disponibles próximamente.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12" data-sal="slide-up" data-sal-duration="700">
                <div class="bonificacion-card">
                    <h3 class="bonificacion-title">
                        <i class="fa-solid fa-gift"></i>Bonificaciones
                    </h3>
                    <p class="bonificacion-description">
                        Las bonificaciones son oportunidades especiales para ganar puntos extra durante un tiempo limitado. Cuando una bonificación está activa, las actividades de cierta clase o módulo te dan puntos adicionales si las realizas dentro del período indicado.
                    </p>
                    <div class="bonificacion-info-box">
                        <p class="bonificacion-info-item">
                            <i class="fa-solid fa-calendar-days"></i>
                            <strong>Período limitado:</strong> Las bonificaciones tienen fechas de inicio y fin específicas.
                        </p>
                        <p class="bonificacion-info-item">
                            <i class="fa-solid fa-star"></i>
                            <strong>Puntos extra:</strong> Gana puntos adicionales por completar actividades durante el período activo.
                        </p>
                        <p class="bonificacion-info-item">
                            <i class="fa-solid fa-tag"></i>
                            <strong>Por clase:</strong> Cada bonificación está asociada a una clase específica de actividad.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Potenciadores y Bonificaciones Area  -->

<!-- Start Accordion Area  -->
<div class="rbt-accordion-area accordion-style-1 bg-color-white rbt-section-gapTop" style="align-items: center; ">
    <div class="container" style="margin-bottom:-80px;">
        <div class="row mb--60">
            <div class="col-lg-12">
                <div class="section-title text-center">
                    <h2 class="title" style="color: #726659;">Nuestro temario</h2>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Accordion Area  -->

<div class="wrapper">
    <div class="container">
        <div class="rowprincip" style="display: flex; justify-content: center">
            <div class="col2 mb--40 mb_sm--20" style="margin-top:70px; margin-bottom: 70px;">
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">00</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">EDUCACIÓN SOCIOEMOCIONAL PARA EL
                            BIENESTAR</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">00</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">EDUCACIÓN SOCIOEMOCIONAL PARA EL BIENESTAR</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">¡Bienvenid@ a Educación
                                    Emocional MATEA!
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a style="border-bottom: blue" href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i> <span class="text">Instrucciones del curso</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Diario emocional completo</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">01</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">PORQUE LAS EMOCIONES IMPORTAN, MATEA</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">01</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">PORQUE LAS EMOCIONES IMPORTAN, MATEA</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: Porque las
                                    emociones importan: MATEA
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">El ABC de las emociones </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">¿Qué es MATEA? </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Monstruo de colores </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">¿Qué es emoción?</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Inteligencia emocional</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">02</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">TU NOMBRE TE HACE ÚNICO</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">02</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">TU NOMBRE TE HACE ÚNICO</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: tu nombre te hace
                                    único
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">El nombre </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">René Renombra </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Diario Emocional Misión 2</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">El camaleón camaleónico</span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">03</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">MIEDO, USÁDOLO A NUESTRO FAVOR</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">03</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">MIEDO, USÁDOLO A NUESTRO FAVOR</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: miedo, usándolo a
                                    nuestro favor
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Miedo </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Ardilla miedosa </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Ramón el preocupón </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem;" class="fa-brands fa-youtube"></i><span class="text">ABC de
                                    Ellis</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Diario Emocional Misión 3</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem;" class="fa-brands fa-youtube"></i><span class="text">¿Cómo
                                    hacer un avión de papel?</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">04</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">ALEGRÍA, HAZLA TU ENERGÍA</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">04</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">ALEGRÍA, HAZLA TU ENERGÍA</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: alegría, hazla tu
                                    energía
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Alegría </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Diario Emocional Misión 4</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Rueda de PERMA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Psicología positiva</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">05</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">TRISTEZA, UNA INVITACIÓN A LA
                            REFLEXIÓN</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">05</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">TRISTEZA, UNA INVITACIÓN A LA REFLEXIÓN</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: tristeza, una
                                    invitación a la reflexión
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Tristeza </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Pequeña tristeza </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px;">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Diario Emocional Misión 5</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Las caras de la
                                    tristeza</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Depresión infantil</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">La importancia de las lágrimas</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">06</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">ENOJO, TÚ DECIDES HASTA DÓNDE LLEGA</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">06</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">ENOJO, TÚ DECIDES HASTA DÓNDE LLEGA</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: enojo, tú decides
                                    hasta dónde llega
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Enojo </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Rabietas de Simón </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Diario Emocional Misión 6
                                </span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Enojo infantil</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">07</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">AFECTO, LOS EFECTOS DE LA CONEXIÓN</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">07</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">AFECTO, LOS EFECTOS DE LA CONEXIÓN</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Introducción: afecto, los
                                    efectos de la conexión
                                </span>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Afecto </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-circle-play"></i><span
                                    class="text">Orejas de mariposa </span><i class="fa-solid fa-paperclip"></i>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="temasco" href="lesson.html">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i class="fa-solid fa-book-open"></i><span class="text">Diario Emocional Misión 7
                                </span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Ser</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Apego infantil</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-regular fa-file-pdf"></i><span
                                    class="text">Manual MATEA</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Enseñar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem;" class="fa-brands fa-youtube"></i><span class="text">¿Cómo
                                    hacer un papalote?</span>
                            </div>
                        </a>
                    </li>
                    <li style="margin-bottom: 50px">
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Liderar</span>
                            </div>
                        </a>
                    </li>
                    <li>
                </ul>
                <div class="d-flex align-items-center text-start">
                    <p>
                        <a class="numerotem">08</a>
                    <div style="align-text: left; margin-left: 5%; margin-bottom: 5%;">
                        <strong style="font-size: 1.7rem; color: #726659;">GRADUACIÓN</strong>
                    </div>
                    </p>
                </div>
                <!-- <p><a class="numerotem">08</a><strong style="margin-left: 20px; font-size: 1.7rem; color: #726659;">GRADUACIÓN</strong></p> -->
                <ul style="margin-left:100px; " class="rbt-course-main-content liststyle">

                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px"
                                    class="fa-regular fa-circle-question"></i><span class="text">Encuesta de
                                    salida</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400; margin-bottom: 5px">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-solid fa-award"></i><span
                                    class="text">¡Obtén tu certificado PROED!</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <div class="course-content-left"
                                style="font-size: 1.7rem; color: #726659; font-weight: 400;">
                                <i style="font-size: 1.9rem; width: 25px" class="fa-solid fa-award"></i><span
                                    class="text">¡Obtén tu certificado!</span>
                            </div>
                        </a>
                    </li>
                </ul>


            </div>

        </div>
    </div>
</div>


<div class="rbt-separator-mid">
    <div class="container">
        <hr class="rbt-separator m-0">
    </div>
</div>
</div>
<!-- End vue-course -->