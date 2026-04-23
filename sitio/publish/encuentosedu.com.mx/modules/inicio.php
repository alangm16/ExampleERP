<style>
    @media (max-width: 1024px) {
        .pcvista {
            display: none;
        }
    }

    @media (min-width: 1025px) {
        .vistamobile {
            display: none;
        }
    }

    .bg-presentacion {
        background: linear-gradient(rgba(171, 108, 39, 0.4),
                rgba(171, 108, 39, 0.4)),
            url("<?= $ref_rel; ?>assets/images/bg/landing-bg.jpg");
        background-size: cover;
        background-position: center;
    }

    .nuestra-mision {
        background: linear-gradient(rgba(0, 183, 235, 0.9),
                rgba(0, 183, 235, 0.9)),
            url("<?= $ref_rel; ?>assets/images/bg/nuestra-mision.jpg");
        background-size: cover;
        background-position: center;

    }

    @media only screen and (min-width: 768px) and (max-width: 991px) {
        .nuestra-mision {
            padding: 40px 0;
        }
    }

    @media only screen and (max-width: 767px) {
        .nuestra-mision {
            padding: 40px 0;
        }
    }

    .nuestros-valores-main {
        background: linear-gradient(rgba(240, 119, 198, 0.9),
                rgba(240, 119, 198, 0.9)),
            url("<?= $ref_rel; ?>assets/images/bg/nuestros-valores.jpg");
        background-size: cover;
        background-position: center;
    }

    .nuestros-valores {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: 1fr;
        grid-column-gap: 0px;
        grid-row-gap: 0px;
    }

    .nv-1 {
        grid-area: 1 / 1 / 2 / 2;
    }

    .nv-2 {
        grid-area: 1 / 2 / 2 / 3;
    }

    .nv-3 {
        grid-area: 1 / 3 / 2 / 4;
    }

    .star {
        height: 50px;
        width: 50px;
        background-color: #77bd43;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .nuestros-valores-title {
        font-size: 24px;
        font-weight: 600;
        color: white;
    }

    .circular_image {
        float: left;
        margin-top: 20px;
        width: 450px;
        height: 450px;
        border-radius: 100%;
        overflow: hidden;
        object-fit: cover;
    }

    @media (max-width: 768px) {
        .circular_image {
            width: 250px;
            height: 250px;
            margin: 20px auto;
            float: none;
        }
    }

    #modal3, #modal4 {
        max-width: 95vw;
        width: 100%;
        padding: 20px 15px;
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    #modal3::backdrop, #modal4::backdrop {
        background-color: rgba(255, 255, 255, 0.85);
    }

    body:has(#modal3[open]), body:has(#modal4[open]) {
        overflow-x: hidden !important;
    }

    @supports not selector(:has(*)) {
        body.modal-open-mobile {
            overflow-x: hidden !important;
        }
    }

    #btncerrar3, #btncerrar4 {
        position: absolute;
        top: 10px;
        right: 10px;
        margin: 0;
        padding: 8px 12px;
        font-size: 20px;
        background-color: transparent;
        border: none;
        color: #726659;
        cursor: pointer;
        z-index: 10;
    }

    #modal3 .tittleform, #modal4 .tittleform {
        font-size: 1.8rem;
        max-width: 100%;
        margin: 10px 0 20px 0;
        padding: 0 10px;
        box-sizing: border-box;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    #modal3 .formQues, #modal4 .formQues {
        font-size: 14px;
        max-width: 100%;
        margin: 15px 0 8px 0;
        padding: 0 10px;
    }

    #modal3 .formInput, #modal4 .formInput {
        font-size: 16px;
        max-width: 100%;
        width: calc(100% - 20px);
        margin: 0 10px 15px 10px;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #FEF9EF;
        background-color: #FEF9EF;
        box-sizing: border-box;
        overflow-x: hidden;
    }

    #modal3 .password-wrapper-mobile, #modal4 .password-wrapper-mobile {
        position: relative;
        width: calc(100% - 20px);
        margin: 0 10px 15px 10px;
        box-sizing: border-box;
    }

    #modal3 .password-wrapper-mobile .formInput, #modal4 .password-wrapper-mobile .formInput {
        width: 100%;
        margin: 0;
        padding-right: 45px;
    }

    #modal3 .password-wrapper-mobile #togglePassword_mobile, #modal4 .password-wrapper-mobile #togglePassword_mobile {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #726659;
        font-size: 18px;
        z-index: 5;
        pointer-events: auto;
        user-select: none;
    }

    #togglePassword {
        cursor: pointer;
        z-index: 5;
        pointer-events: auto;
        user-select: none;
    }

    #modal3 .boton, #modal4 .boton {
        width: 100%;
        padding: 0 10px;
        margin: 20px 0;
        box-sizing: border-box;
    }

    #modal3 .bottom4, #modal4 .bottom4 {
        width: 100%;
        max-width: 100%;
        padding: 14px 20px;
        font-size: 16px;
        border-radius: 8px;
    }

    #modal3 .textform, #modal3 .textform1, #modal3 .textform2,
    #modal4 .textform, #modal4 .textform1, #modal4 .textform2 {
        font-size: 14px;
        margin: 10px 0;
        padding: 0 10px;
        display: block;
        text-align: center;
        line-height: 1.6;
        box-sizing: border-box;
        word-wrap: break-word;
        overflow-wrap: break-word;
        max-width: 100%;
    }

    #modal3 form, #modal4 form {
        padding: 10px 0;
        max-height: 85vh;
        overflow-y: auto;
        overflow-x: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    #modal4 .row {
        margin: 15px 0;
        padding: 0 10px;
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
    }

    #modal4 .row .col-4, #modal4 .row .col-8 {
        padding: 5px;
        box-sizing: border-box;
        max-width: 100%;
    }

    @media (max-width: 480px) {
        #modal3, #modal4 {
            max-width: 100vw;
            width: 100vw;
            padding: 15px 10px;
            margin: 0;
            border-radius: 0;
            height: 100vh;
            max-height: 100vh;
            overflow-x: hidden;
        }

        #modal3::backdrop, #modal4::backdrop {
            background-color: rgba(255, 255, 255, 0.95);
        }

        #modal3 .tittleform, #modal4 .tittleform {
            font-size: 1.5rem;
            margin: 5px 0 15px 0;
        }

        #modal3 .formQues, #modal4 .formQues {
            font-size: 13px;
            margin: 12px 0 6px 0;
        }

        #modal3 .formInput, #modal4 .formInput {
            font-size: 16px;
            padding: 14px 12px;
            margin: 0 10px 12px 10px;
            width: calc(100% - 20px);
            max-width: calc(100% - 20px);
        }

        #modal3 .bottom4, #modal4 .bottom4 {
            padding: 16px 20px;
            font-size: 16px;
        }
    }

    @media (max-width: 768px) {
        .slider-area.height-830 {
            height: auto !important;
            min-height: auto !important;
            max-height: none !important;
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .container {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .row {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .inner {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .contenedor1 {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .contenedorvideo {
            width: 100%;
            max-width: 100%;
            padding: 0 10px;
            overflow-y: visible !important;
            overflow-x: hidden;
            height: auto !important;
            padding-bottom: 0 !important;
            margin-bottom: 20px;
        }

        .contenedorvideo video {
            width: 100%;
            height: auto;
            max-height: 300px;
            position: relative !important;
            top: auto !important;
            left: auto !important;
            transform: none !important;
            margin-top: 0;
        }

        .nuestros-valores {
            display: block;
        }

        .nv-1, .nv-2, .nv-3 {
            margin-bottom: 30px;
        }

        .height-830 {
            min-height: auto;
            height: auto;
        }

        .display-one {
            font-size: 28px !important;
            line-height: 1.3;
        }

        section {
            padding: 40px 0;
        }

        .rbt-section-gap {
            padding-top: 40px;
            padding-bottom: 40px;
        }
    }

    @media (max-width: 480px) {
        .slider-area.height-830 {
            height: auto !important;
            min-height: auto !important;
            max-height: none !important;
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .container {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .row {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .slider-area.height-830 .inner {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .contenedor1 {
            overflow-y: visible !important;
            overflow-x: hidden;
        }

        .contenedorvideo {
            overflow-y: visible !important;
            overflow-x: hidden;
            height: auto !important;
            padding-bottom: 0 !important;
        }

        .contenedorvideo video {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            transform: none !important;
            max-height: 250px;
        }

        .height-830 {
            min-height: auto;
            height: auto;
        }

        .display-one {
            font-size: 24px !important;
        }

        section {
            padding: 30px 0;
        }

        .rbt-section-gap {
            padding-top: 30px;
            padding-bottom: 30px;
        }
    }
</style>

<body class="rbt-header-sticky">

    <div class="pcvista">
        <section class="slider-area rbt-banner-5 height-830 bg_image bg-presentacion">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner text-center mt--40">
                            <p class="description mb-0" style="color: #f89d35; font-weight:600; font-size:18px;">CURSO
                                EN
                                LÍNEA</p>
                            <h1 class="title display-one">Educación emocional MATEA</h1>
                            <p class="description">¿Quieres mejorar el vínculo con tu familia, amigos, con tus alumnos
                                o
                                contigo?
                                <strong> En este curso aprenderás a trabajar con tus cinco emociones básicas que son
                                    miedo, alegría, tristeza, enojo y amor.</strong>
                            </p>

                            <!-- <div class="rbt-button-group mb--80 mb_sm--20"> -->
                            <div class="contenedor1">
                                <div class="contenedorvideo">
                                    <video autoplay muted loop controls>
                                        <source src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/202411041637152824551b062f8eb6bd2dad341bea3ff1.mp4" type="video/mp4">
                                    </video>
                                </div>
                            </div>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rbt-about-area about-style-1 bg-color-white rbt-section-gap mb-2">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <!-- <div class="col-lg-6">
                    <div class="content">
                        <h2 class="title mb--0" data-sal="slide-up" data-sal-duration="700">About the University we are creative preapre you for your career supportive.</h2>
                    </div>
                </div> -->
                    <div class="col-lg-12" data-sal="slide-up" data-sal-duration="700">
                        <p class="mb--40 mb_sm--20 text-center" style="font-size:24px;"><strong>Somos una plataforma
                                educativa 100% en línea</strong> que ofrece a nuestros alumnos un curso digital de alta
                            calidad y disponible a cualquier hora y en cualquier lugar en el que se encuentren.</p>
                        <!-- <div class="readmore-btn">
                        <a class="rbt-moderbt-btn" href="#">
                            <span class="moderbt-btn-text">University Overview</span>
                            <i class="feather-arrow-right"></i>
                        </a>
                    </div> -->
                    </div>
                </div>
            </div>
        </section>
        <section class="rbt-about-area about-style-1 nuestra-mision" style="padding:60px 10px">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-6 my-auto">
                        <div class="content mr-2 mb-4">
                            <h2 class="title mb--0 text-center color-white" data-sal="slide-up" data-sal-duration="700">
                                NUESTRA MISIÓN</h2>
                        </div>
                    </div>
                    <div class="col-lg-6" data-sal="slide-up" data-sal-duration="700">
                        <p class="text-start color-white" style="font-size:18px;">
                            Favorecer las condiciones que permitan <strong>una salud emocional estable a niñas y
                                niños</strong> mediante el uso de la comprensión lectora como herramienta para potenciar
                            la
                            salud emocional, el aprendizaje y la vinculación en los entornos académicos, sociales y
                            personales.</p>
                        <!-- <div class="readmore-btn">
                        <a class="rbt-moderbt-btn" href="#">
                            <span class="moderbt-btn-text">University Overview</span>
                            <i class="feather-arrow-right"></i>
                        </a>
                    </div> -->
                    </div>
                </div>
            </div>
        </section>
        <section class="rbt-about-area about-style-1 bg-color-white" style="padding:80px 10px">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-6 my-auto">
                        <div class="content mr-2 mb-4">
                            <h2 class="title mb--0 text-center" data-sal="slide-up" data-sal-duration="700"
                                style="color: #726659">NUESTRA VISIÓN</h2>
                        </div>
                    </div>
                    <div class="col-lg-6" data-sal="slide-up" data-sal-duration="700">
                        <p class="text-start" style="font-size:18px; color: #726659">
                            Ser una institución de referencia <strong>por la calidad e innovación de los programas y
                                proyectos implementados,</strong> generando un impacto social en el ámbito de la salud
                            emocional.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="slider-area rbt-banner-5 nuestros-valores-main">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mt-4">
                        <div class="inner text-center row">
                            <p class="mt--20 mb--40 color-white" style="font-size:40px; font-weight:600;">Nuestros
                                valores
                            </p>
                        </div>
                    </div>
                    <div class="nuestros-valores mb--60">
                        <div class="nv-1 text-center" data-sal="slide-up" data-sal-duration="700">
                            <div class="row d-flex justify-content-center">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                            </div>
                            <p class="nuestros-valores-title mt-4 mb--0">OTREDAD</p>
                            <p style="padding-left: 50px; padding-right:50px;" class="color-white mt--0">Entendemos que
                                la
                                construcción de los individuos es un constante intercambio, el cual realizamos desde el
                                respeto, la tolerancia, aceptación, entendimiento y amor.</p>
                        </div>
                        <div class="nv-2 text-center" data-sal="slide-up" data-sal-duration="700">
                            <div class="row d-flex justify-content-center">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                            </div>
                            <p class="nuestros-valores-title mt-4 mb--0">RESPONSABILIDAD</p>
                            <p style="padding-left: 50px; padding-right:50px;" class="color-white mt--0">Nuestras
                                acciones
                                se implementan con calidad y atención, potenciando los efectos positivos y atendiendo
                                puntualmente las colateralidades de estos.</p>

                        </div>
                        <div class="nv-3 text-center" data-sal="slide-up" data-sal-duration="700">
                            <div class="row d-flex justify-content-center">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                            </div>
                            <p class="nuestros-valores-title mt-4 mb--0">TRANSPARENCIA</p>
                            <p style="padding-left: 50px; padding-right:50px;" class="color-white mt--0">La información
                                generada de nuestras acciones está al alcance y disposición
                                de nuestros grupos de interés en tiempo y forma.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rbt-advance-tab-area bg-gradient-2 rbt-section-gapTop">
            <div class="container">
                <div class="row mb--40">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <h2 class="title" style="color:#77bd43">Alineación a los objetivos de desarrollo sostenible
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row g-5">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="tab-content advance-tab-content-style-2">
                            <div>
                                <div class="content" data-sal="slide-up" data-sal-duration="700">
                                    <p>En Cuentos te Encuentro A.C. Se alinea al Objetivo 4 “Garantizar una educación
                                        inclusiva, equitativa y de calidad y promover oportunidades de aprendizaje
                                        durante
                                        toda la vida para todos”, en específico a la meta 4.2 contribuyendo a que las
                                        niñas
                                        y niños tengan acceso a servicios de atención y desarrollo en la primera
                                        infancia,
                                        educación preescolar y primaria de calidad y la meta 4.7c participando
                                        activamente
                                        en la contribución para aumentar considerablemente la oferta de docentes
                                        calificados.</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <svg class="learnworlds-divider" style="fill:rgb(119, 189, 67)" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1330 93" preserveAspectRatio="none">
                <path class="learnworlds-divider-fill js-learnworlds-divider-fill"
                    d="M173.794 53.024C105.91 107.1 19.5121 55.7468 0 41.2301L3.46199e-06 93H1330V83.121C1297.36 78.2205 1257.55 79.2975 1215.65 74.7993C1148.04 67.5409 1133.52 48.4874 1081.79 41.2289C1030.06 33.9705 989.219 40.7753 942.48 63.458C895.742 86.1407 868.516 58.0132 795.913 41.2289C719.331 23.5251 694.268 21.7219 562.221 53.024C430.174 84.3262 432.443 68.9015 385.705 31.2486C331.237 -12.6314 258.649 -14.5704 173.794 53.024Z">
                </path>
            </svg>

        </section>
        <section class="rbt-advance-tab-area bg-gradient-2 rbt-section-gapTop">
            <div class="container">
                <div class="row mb--40">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <h2 class="title" style="color:#726659">Nuestros tres ejes transversales</h2>
                        </div>
                    </div>
                </div>
                <div class="row g-5 height-250" style="height: 360px;" data-sal="slide-up" data-sal-duration="700">
                    <div class="col-lg-12">
                        <div class="row h-100" style="padding:0 100px">
                            <div class="col p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/ser-bg.jpg" alt="">
                            </div>
                            <div class="col p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #f89d35;">
                                <div class="text-center">
                                    <p class="color-white" style="font-weight: 600; font-size:20px">SER</p>
                                    <p class="color-white">Es la forma en la adquirimos el conocimiento y lo aplicamos
                                        en
                                        nosotros mismos. <strong>Trabajamos en el YO.</strong></p>
                                </div>
                            </div>
                            <div class="col p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/enseñar-bg.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-5 height-250" style="height: 360px;" data-sal="slide-up" data-sal-duration="700">
                    <div class="col-lg-12">
                        <div class="row h-100" style="padding:0 100px">
                            <div class="col p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #cf4a9b;">
                                <div class="text-center">
                                    <p class="color-white" style="font-weight: 600; font-size:20px">ENSEÑAR</p>
                                    <p class="color-white">De qué forma puedo aplicar este conocimiento con mis alumnos
                                        y
                                        ejercitar los conceptos revisados. <strong>También lo podemos ver como el
                                            NOSOTROS.</strong></p>
                                </div>
                            </div>
                            <div class="col p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/liderar-bg.jpg" alt="">
                            </div>
                            <div class="col p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #00adbb;">
                                <div class="text-center">
                                    <p class="color-white" style="font-weight: 600; font-size:20px">LIDERAR</p>
                                    <p class="color-white">De qué manera me puedo convertir en un líder en el tema, un
                                        embajador que comparte conocimiento útil para las personas que me rodean.
                                        <strong>Este eje se refiere a USTEDES.</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="slider-area rbt-banner-5 mt--160" style="background-color: #f89d35;" data-sal="slide-up"
            data-sal-duration="700">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mt-4">
                        <div class="inner text-center row">
                            <p class="mt--20 mb--0 color-white" style="font-size:30px; font-weight:600">EL EQUIPO</p>
                            <p class="mt--10 color-white" style="font-size:50px; font-weight:600; padding:0 200px">
                                Conoce a
                                las creadoras del curso</p>
                        </div>
                    </div>
                    <div class="mb--60 col-4 text-center">
                        <div class="info-fundadora">
                            <p class="description mt--20 mb--0 color-white" style="font-size: 40px; font-weight:600;">
                                ADELA
                                NAJMIAS</p>
                            <p class="description mt--10  mb--0 color-white" style="font-size: 20px;">Lic. en
                                Psicología
                                con Maestría en Psicopedagogía</p>
                        </div>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c1.jpg"
                                class="circular_image"
                                style="width: 350px; height: 350px;">
                        </div>

                    </div>
                    <div class="mb--60 col-4 text-center">
                        <div class="info-fundadora">
                            <p class="description mt--20 mb--0 color-white" style="font-size: 40px; font-weight:600;">
                                MARGIE
                                AMKIE</p>
                            <p class="description mt--10 color-white" style="font-size: 20px;">Lic. en Comunicación
                                Humana
                                con Maestría en Ciencias de la Familia</p>
                        </div>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c2.jpg"
                                class="circular_image"
                                style="width: 350px; height: 350px;">
                        </div>
                    </div>
                    <div class="mb--60 col-4 text-center">
                        <div class="info-fundadora">
                            <p class="description mt--20 mb--0 color-white" style="font-size: 40px; font-weight:600;">
                                KAORI
                                SARABIA</p>
                            <p class="description mt--10  mb--0 color-white" style="font-size: 20px;">Lic. en 
                                Educación 
                                con Maestría en Educación basada en Competencias</p>
                        </div>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c3.png"
                                class="circular_image"
                                style="width: 350px; height: 350px;">
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="vistamobile">
        <section class="slider-area rbt-banner-5 height-830 bg_image bg-presentacion">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="inner text-center mt--0">
                            <p class="description mb-0" style="color: #f89d35; font-weight:600; font-size:28px;">CURSO
                                EN
                                LÍNEA</p>
                            <h1 class="title display-one" style="font-size: 36px;">Educación emocional MATEA</h1>
                            <p class="description" style="font-size: 24px;">¿Quieres mejorar el vínculo con tu familia,
                                amigos, con tus alumnos
                                o
                                contigo?
                                <strong> En este curso aprenderás a trabajar con tus cinco emociones básicas que son
                                    miedo, alegría, tristeza, enojo y amor.</strong>
                            </p>
                            <div class="contenedor1">
                                <div class="contenedorvideo">
                                    <video autoplay muted loop controls>
                                        <source src="https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/202411041637152824551b062f8eb6bd2dad341bea3ff1.mp4" type="video/mp4">
                                    </video>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rbt-about-area about-style-1 bg-color-white rbt-section-gap mb-2">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-12" data-sal="slide-up" data-sal-duration="700">
                        <p class="mb--40 mb_sm--20 text-center" style="font-size:24px;"><strong>Somos una plataforma
                                educativa 100% en línea</strong> que ofrece a nuestros alumnos un curso digital de alta
                            calidad y disponible a cualquier hora y en cualquier lugar en el que se encuentren.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="rbt-about-area about-style-1 nuestra-mision" style="padding:60px 10px">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-6 my-auto">
                        <div class="content mr-2 mb-4">
                            <h2 class="title mb--0 text-center color-white" style="font-size: 28px;" data-sal="slide-up"
                                data-sal-duration="700">
                                NUESTRA MISIÓN</h2>
                        </div>
                    </div>
                    <div class="col-lg-6" data-sal="slide-up" data-sal-duration="700">
                        <p class="color-white text-center" style="font-size:24px;">
                            Favorecer las condiciones que permitan <strong>una salud emocional estable a niñas y
                                niños</strong> mediante el uso de la comprensión lectora como herramienta para potenciar
                            la
                            salud emocional, el aprendizaje y la vinculación en los entornos académicos, sociales y
                            personales.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="rbt-about-area about-style-1 bg-color-white" style="padding:80px 10px">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-6 my-auto">
                        <div class="content mr-2 mb-4">
                            <h2 class="title mb--0 text-center" data-sal="slide-up" data-sal-duration="700"
                                style="color: #726659; font-size:28px">NUESTRA VISIÓN</h2>
                        </div>
                    </div>
                    <div class="col-lg-6" data-sal="slide-up" data-sal-duration="700">
                        <p class="text-start" style="font-size:24px; color: #726659">
                            Ser una institución de referencia <strong>por la calidad e innovación de los programas y
                                proyectos implementados,</strong> generando un impacto social en el ámbito de la salud
                            emocional.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="slider-area rbt-banner-5 nuestros-valores-main">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mt-4">
                        <div class="inner text-center row">
                            <p class="mt--20 mb--40 color-white" style="font-size:40px; font-weight:600;">Nuestros
                                valores
                            </p>
                        </div>
                    </div>
                    <div class="mb--60">
                        <div class="text-center">
                            <div class="row d-flex justify-content-center" data-sal="slide-up" data-sal-duration="700">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                                <p class="nuestros-valores-title mt-4 mb--10" style="font-size: 32px;">OTREDAD</p>
                                <p style="padding-left: 10px; padding-right:10px; font-size:24px"
                                    class="color-white mt--0">Entendemos
                                    que
                                    la
                                    construcción de los individuos es un constante intercambio, el cual realizamos desde
                                    el
                                    respeto, la tolerancia, aceptación, entendimiento y amor.</p>
                            </div>

                        </div>
                        <div class="text-center mt--20">
                            <div class="row d-flex justify-content-center" data-sal="slide-up" data-sal-duration="700">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                                <p class="nuestros-valores-title mt-4 mb--10" style="font-size: 32px;">RESPONSABILIDAD
                                </p>
                                <p style="padding-left: 10px; padding-right:10px; font-size:24px"
                                    class="color-white mt--0">Nuestras
                                    acciones
                                    se implementan con calidad y atención, potenciando los efectos positivos y
                                    atendiendo
                                    puntualmente las colateralidades de estos.</p>
                            </div>


                        </div>
                        <div class="text-center mt--20">
                            <div class="row d-flex justify-content-center" data-sal="slide-up" data-sal-duration="700">
                                <div class="star"><i class="fas fa-star fa-xl" style="color:white"></i></div>
                                <p class="nuestros-valores-title mt-4 mb--10" style="font-size: 32px;">TRANSPARENCIA</p>
                                <p style="padding-left: 10px; padding-right:10px; font-size:24px"
                                    class="color-white mt--0">La
                                    información
                                    generada de nuestras acciones está al alcance y disposición
                                    de nuestros grupos de interés en tiempo y forma.</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rbt-advance-tab-area bg-gradient-2 rbt-section-gapTop">
            <div class="container">
                <div class="row mb--40">
                    <div class="col-lg-12">
                        <div class="section-title text-center" data-sal="slide-up" data-sal-duration="700">
                            <h2 class="title" style="color:#77bd43">Alineación a los objetivos de desarrollo sostenible
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row g-5" data-sal="slide-up" data-sal-duration="700">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="tab-content advance-tab-content-style-2">
                            <div>
                                <div class="content">
                                    <p>En Cuentos te Encuentro A.C. Se alinea al Objetivo 4 “Garantizar una educación
                                        inclusiva, equitativa y de calidad y promover oportunidades de aprendizaje
                                        durante
                                        toda la vida para todos”, en específico a la meta 4.2 contribuyendo a que las
                                        niñas
                                        y niños tengan acceso a servicios de atención y desarrollo en la primera
                                        infancia,
                                        educación preescolar y primaria de calidad y la meta 4.7c participando
                                        activamente
                                        en la contribución para aumentar considerablemente la oferta de docentes
                                        calificados.</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <svg class="learnworlds-divider mt--20" style="fill:rgb(119, 189, 67)" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1330 93" preserveAspectRatio="none">
                <path class="learnworlds-divider-fill js-learnworlds-divider-fill"
                    d="M173.794 53.024C105.91 107.1 19.5121 55.7468 0 41.2301L3.46199e-06 93H1330V83.121C1297.36 78.2205 1257.55 79.2975 1215.65 74.7993C1148.04 67.5409 1133.52 48.4874 1081.79 41.2289C1030.06 33.9705 989.219 40.7753 942.48 63.458C895.742 86.1407 868.516 58.0132 795.913 41.2289C719.331 23.5251 694.268 21.7219 562.221 53.024C430.174 84.3262 432.443 68.9015 385.705 31.2486C331.237 -12.6314 258.649 -14.5704 173.794 53.024Z">
                </path>
            </svg>

        </section>
        <section class="rbt-advance-tab-area bg-gradient-2 rbt-section-gapTop">
            <div class="container">
                <div class="row mb--40">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <h2 class="title" style="color:#726659; font-size:32px">Nuestros tres ejes transversales
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row g-5">
                    <div class="col-lg-12">
                        <div class="row h-100" style="padding:0 20px" data-sal="slide-up" data-sal-duration="700">
                            <div class="col-12 p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/ser-bg.jpg" alt="">
                            </div>
                            <div class="col-12 p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #f89d35;">
                                <div class="text-center mb--20">
                                    <p class="color-white mt--30 mb--10 d-flex justify-content-center align-items-center" style="font-weight: 600; font-size:24px; height: 200px;">SER
                                    </p>
                                    <p class="color-white p-4" style="font-size:22px">Es la forma en la adquirimos el
                                        conocimiento y lo aplicamos
                                        en
                                        nosotros mismos. <strong>Trabajamos en el YO.</strong></p>
                                </div>
                            </div>
                            <div class="col-12 p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/enseñar-bg.jpg" alt="">
                            </div>
                            <div class="col-12 p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #cf4a9b;">
                                <div class="text-center mb--20">
                                    <p class="color-white mt--30 mb--10 d-flex justify-content-center align-items-center" style="font-weight: 600; font-size:24px; height: 200px;">
                                        ENSEÑAR</p>
                                    <p class="color-white p-4" style="font-size:22px">De qué forma puedo aplicar este
                                        conocimiento con mis alumnos
                                        y
                                        ejercitar los conceptos revisados. <strong>También lo podemos ver como el
                                            NOSOTROS.</strong></p>
                                </div>
                            </div>
                            <div class="col-12 p-0">
                                <img class="img-fluid h-100" style="object-fit: cover;"
                                    src="<?= $ref_rel; ?>assets/images/bg/liderar-bg.jpg" alt="">
                            </div>
                            <div class="col-12 p-0 d-flex justify-content-center align-items-center"
                                style="background-color: #00adbb;">
                                <div class="text-center mb--20">
                                    <p class="color-white mt--30 mb--10 d-flex justify-content-center align-items-center" style="font-weight: 600; font-size:24px; height: 200px;">
                                        LIDERAR</p>
                                    <p class="color-white p-4" style="font-size:22px">De qué manera me puedo convertir
                                        en un líder en el tema, un
                                        embajador que comparte conocimiento útil para las personas que me rodean.
                                        <strong>Este eje se refiere a USTEDES.</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="slider-area rbt-banner-5 mt--160" style="background-color: #f89d35;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mt-4">
                        <div class="inner text-center row">
                            <p class="mt--0 mb--0 color-white" style="font-size:24px; font-weight:600">EL EQUIPO</p>
                            <p class="mt--10 mb--60 color-white"
                                style="font-size:36px; font-weight:600; padding:0 50px">
                                Conoce a
                                las creadoras del curso</p>
                        </div>
                    </div>
                    <div class="mb--60 col-12 text-center" data-sal="slide-up" data-sal-duration="700">
                        <p class="description mt--20 mb--0 color-white" style="font-size: 36px; font-weight:600;">
                            ADELA
                            NAJMIAS</p>
                        <p class="description mt--10 color-white" style="font-size: 22px;">Lic. en
                            Psicología
                            con Maestría en Psicopedagogía</p>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c1.jpg"
                                class="circular_image mt-10" style="width: 250px; height:250px">
                        </div>
                    </div>
                    <div class="mb--60 col-12 text-center" data-sal="slide-up" data-sal-duration="700">
                        <p class="description mt--20 mb--0 color-white" style="font-size: 36px; font-weight:600;">
                            MARGIE
                            AMKIE</p>
                        <p class="description mt--10 color-white" style="font-size: 22px;">Lic. en Comunicación
                            Humana
                            con Maestría en Ciencias de la Familia</p>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c2.jpg" class="circular_image"
                                style="width: 250px; height:250px">
                        </div>
                    </div>
                    <div class="mb--60 col-12 text-center" data-sal="slide-up" data-sal-duration="700">
                            <p class="description mt--20 mb--0 color-white" style="font-size: 36px; font-weight:600;">
                                KAORI
                                SARABIA</p>
                            <p class="description mt--10 color-white" style="font-size: 22px;">Lic. en
                                Sociología
                                con Maestría en Sociología de la Salud</p>
                        <div class="row rbt-button-group">
                            <img src="<?= $ref_rel; ?>assets/images/author/images/default/c3.png" class="circular_image"
                                style="width: 250px; height: 250px;">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>