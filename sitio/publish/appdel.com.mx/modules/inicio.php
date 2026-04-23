<style>
    .txt-blue{
        color: #3c72fc;
        display: inline;
    }
    .whatsapp-fixed{
        position: fixed;
        bottom: 94px;
        right: 23px;
        z-index: 999;
        opacity: 1;
        visibility: visible;
    }
    .whatsapp-fixed-a {
        display: block;
        height: 60px;
        width: 60px;
        line-height: 60px;
        text-align: center;
        border-radius: 30px;
        -webkit-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
        -moz-box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
        box-shadow: 0 0 15px 6px rgba(0,0,0,0.1);
        -webkit-transition: all 0.3s ease-in-out;
        transition: all 0.3s ease-in-out;
        font-size: 46px;
        color: #ffffff;
        background: #3c72fc;
    }
    .about-three__left-item{
        max-width: 90%;
    }
    .about-three__info{
        max-width: 100%;
    }
    .testimonial-area{
        position: relative;
    }
    .testimonial-area .container{
        z-index: 1;
        position: relative;
    }
    

    /* Ajustes en movil */
    @media only screen and (max-width: 767px){
        .about__info{
            justify-content: center;
        }
        .about-three__left-item{
            max-width: 100%;
        }
        .talk-us__item{
            padding: 30px;
        }
        #img-pc{
            display: none;
        }
        #img-mv{
            justify-content: center;
            text-align: center;
        }
        #text-mv{
            text-align: center;
            justify-content: center;
        }
    }
    @media only screen and (min-width: 768px){
        #img-mv{
            display: none;
        }

    }
</style>
<div id="vue-content"> 
<!-- Mouse cursor area start here -->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>    
<!-- Mouse cursor area end here -->

<main>
    <!-- About area start here -->
    <section id="about-section" class="about-area sub-bg pt-120">
        <div class="about-two__shape">
            <img src="assets/images/shape/about-two-shape.png" alt="shape">
        </div>
        <div class="container">
                <div class="row g-4">
                    <div id="img-pc" class="col-xl-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="about-two__left-item">
                            <div class="dots">
                                <img class="sway_Y__animation" src="assets/images/shape/about-two-dot.png" alt="shape">
                            </div>
                            <div class="shape-halper">
                                <img class="sway__animation" src="assets/images/shape/about-circle-helper.png" alt="shape">
                            </div>
                            <div class="image big-image">
                                <img src="assets/images/inuvika-images/pexels-photo-5950081.jpeg" alt="image">
                            </div>
                            <div class="circle-shape">
                                <img class="animation__rotate" src="assets/images/shape/about-two-circle.png" alt="shape">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="section-header mb-40">
                            <div class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <img class="me-1" src="assets/images/inuvika-logo/logo-color.png" alt="icon" style="max-width: 30%;">
                            </div>
                            <h2 id="text-mv" class="wow fadeInUp mt-20" data-wow-delay="200ms" data-wow-duration="1500ms">La alternativa 
                                a Citrix
                            </h2>
                            <p id="text-mv" class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">El software "<strong>OVD Enterprise</strong>" de INUVIKA es la alternativa rentable
                                a <i>Citrix y VMware</i> para entregar sus <span style="color: #3c72fc;">escritorios y aplicaciones virtuales</span> <i>Windows y Linux vía internet.</i>
                            </p>
                            <p id="text-mv" class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">Con <strong>OVD Enterprise</strong> sus empleados podrán trabajar
                                de forma segura en cualquier lugar y con cualquier dispositivo, al tiempo que su Empresa reduce costos en -50%, amplia el alcance y mejora la 
                                eficiencia operativa.
                            </p>
                        </div>
                        <div id="text-mv" class="about-two__right-item wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <ul>
                                <li><i class="fa-solid fa-phone"></i>+52 55-5669-2998</li>
                            </ul>
                            <ul>
                                <li><i class="fa-regular fa-envelope"></i>contacto@appdel.com.mx</li>
                            </ul>
                        </div>
                        <div class="about__info mt-50 wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <a href="#0" class="btn-one" onclick="desplazarSeccion('sContacto')">Solicite un demo sin costo <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div id="img-mv" class="col-xl-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="about-two__left-item">
                            <div class="dots">
                                <img class="sway_Y__animation" src="assets/images/shape/about-two-dot.png" alt="shape">
                            </div>
                            <div class="shape-halper">
                                <img class="sway__animation" src="assets/images/shape/about-circle-helper.png" alt="shape">
                            </div>
                            <div class="image big-image">
                                <img src="assets/images/inuvika-images/pexels-photo-5950081.jpeg" alt="image">
                            </div>
                            <div class="circle-shape">
                                <img class="animation__rotate" src="assets/images/shape/about-two-circle.png" alt="shape">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About area end here -->

        <!-- Offer area start here -->
        <section class="offer-area secondary-bg pt-120 pb-120">
            <div class="offer__shadow wow fadeIn" data-wow-delay="200ms" data-wow-duration="1500ms">
                <img src="assets/images/shape/offer-shadow-shape.png" alt="shadow">
            </div>
            <div class="offer__shape-left">
                <img class="wow fadeInUpBig" data-wow-delay="400ms" data-wow-duration="1500ms" src="assets/images/shape/offer-bg-shape-left.png" alt="shape">
            </div>
            <div class="offer__shape-right">
                <img class="wow fadeInDownBig" data-wow-delay="400ms" data-wow-duration="1500ms" src="assets/images/shape/offer-bg-shape-right.png" alt="shape">
            </div>
            <div class="container">
                <div class="banner-two__content text-center" style="padding: 0;">
                    <h2 class="text-white wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                        Entregue a sus usuarios un <br> espacio de trabajo virtual seguro
                    </h2>
                    <p class="wow fadeInUp mt-30" data-wow-delay="400ms" data-wow-duration="1500ms">
                        Con OVD Enterprise, su empresa puede entregar 
                        recursos virtualizados a cualquier dispositivo, en cualquier lugar, mientras protege los datos corporativos confidenciales. OVD trabaja 
                        con los estándares actuales de su departamento de TI, haciéndolo rápido y fácil de implementar en su centro de datos o 
                        Nube privada. La administración también es increíblemente fácil y optimizada con una única consola basada en web que le permite administrar todos 
                        los aspectos de su entorno desde una sola ubicación.
                    </p>
                </div>
            </div>
        </section>
        <!-- Offer area end here -->

        <!-- About area start here -->
        <section class="about-area about-three-area pt-120">
            <div class="about-three__box-up wow slideInRight" data-wow-delay="00ms" data-wow-duration="1500ms">
                <img class="sway_Y__animationY" src="assets/images/shape/about-three-box-up.png" alt="shape">
            </div>
            <div class="about-three__box-down wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <img class="sway_Y__animation" src="assets/images/shape/about-three-box-down.png" alt="shape">
            </div>
            <div class="choose__shape-left sway__animation">
                <img src="assets/images/shape/choose-shape-left.png" alt="shape">
            </div>
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8 order-1 order-lg-1">
                        <div class="about-three__left-item">
                            <div class="section-header mb-40">
                                <h2 class="wow fadeInUp text-center" data-wow-delay="200ms" data-wow-duration="1500ms">Sustituya la solución
                                     actual <br>de su empresa
                                </h2>
                            </div>
                            <div class="about-three__info bor-bottom pb-30">
                                <div class="row g-4 wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1500ms" style="max-width: 100%;">
                                    <div class="col-md-6">
                                        <div class="about__right-item">
                                            <div class="icon">
                                                <img src="assets/images/iconos/servidor.svg" alt="icon">
                                            </div>
                                            <div class="content">
                                                <p class="mb-1">Asegure la información centralizando aplicaciones y datos.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="about__right-item">
                                            <div class="icon">
                                                <img src="assets/images/iconos/world.svg" alt="icon">
                                            </div>
                                            <div class="content">
                                                <p class="mb-1">Permita que los usuarios finales trabajen en cualquier lugar y con cualquier dispositivo.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="about__right-item">
                                            <div class="icon">
                                                <img src="assets/images/iconos/wifi.svg" alt="icon">
                                            </div>
                                            <div class="content">
                                                <p class="mb-1">Logre una verdadera movilidad laboral con acceso remoto seguro.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="about__right-item">
                                            <div class="icon">
                                                <img src="assets/images/iconos/grafico.svg" alt="icon">
                                            </div>
                                            <div class="content">
                                                <p class="mb-1">Reduzca los costos de TI y simplifique la administración de sus aplicaciones.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 order-2 order-lg-2">
                        <div class="faq__image about-three__image image wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="about-three-dot">
                                <img class="sway__animationX" src="assets/images/shape/about-three-dot.png" alt="shape">
                            </div>
                            <div class="faq__line sway__animation">
                                <img src="assets/images/shape/faq-line.png" alt="image">
                            </div>
                            <img src="assets/images/inuvika-images/screen.jpg" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About area end here -->

    <!-- Contacto area start here -->
       
        <section class="testimonial-area bg-image pt-120 pb-120" id="sContacto" style="background-color: #f3f7fb;">
            <div class="about__shape wow slideInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                <img src="assets/images/shape/about-line.png" alt="shape">
            </div>
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="talk-us__item">
                            <div class="section-header mb-30">
                                <h5 class="text-white">
                                    <svg width="28" height="12" viewbox="0 0 28 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.75" y="0.75" width="18.5" height="10.5" rx="5.25" stroke="white" stroke-width="1.5"></rect>
                                        <rect x="8" width="20" height="12" rx="6" fill="white"></rect>
                                    </svg>
                                    Registro
                                </h5>
                                <h2 class="text-white">Ingresa tus datos</h2>
                            </div>
                            <form id="contact-form" @submit="enviar_mensaje">
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <label id="name" for="contact-name">Nombre*</label>
                                        <input id="contact-name" type="text" name="name" ref="contactName" placeholder="Tu nombre">
                                    </div>
                                    <div class="col-sm-6">
                                        <label id="email" for="contact-email">Correo*</label>
                                        <input id="contact-email" type="email" name="email" ref="contactEmail" placeholder="correo@ejemplo.com">
                                    </div>
                                <!--
                                    <div class="col-sm-6">
                                        <label id="subject">Asunto*</label>
                                        <input type="text" name="subject" placeholder="Información">
                                    </div>
                                -->
                                    <div class="col-sm-6">
                                        <label id="number" for="contact-phone">Teléfono*</label>
                                        <input id="contact-phone" type="text" name="phone" ref="contactPhone" placeholder="(555) 555-5555">
                                    </div>
                                    <div class="col-12">
                                        <label id="message" for="contact-message">Comentarios*</label>
                                        <textarea id="contact-message" name="message" ref="contactMessage" placeholder="Escribe un mensaje"></textarea>
                                    </div>
                                </div>
                                <button type="submit">ENVIAR</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 ps-2 ps-lg-5">
                        <div class="section-header mb-40">
                            <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <img class="me-1" src="assets/images/icon/section-title.png" alt="icon">
                                CONTACTO
                            </h5>
                            <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">El cambio comienza con una 
                                llamada
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">¡Estamos listos para asesorarte
                                 en el proceso de migración desde tu Citrix! <br> 
                                 Solicite más información y una demostración en linea:
                            </p>
                            <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <i class="fa-solid fa-phone" style="font-size:18px;"></i>
                                <strong> +52 55-5669-2998</strong> <br>
                            </p>
                            <p class="wow fadeInUp mt-0" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <i class="fa-solid fa-envelope" style="font-size:18px;"></i>
                                <strong> contacto@appdel.com.mx</strong>
                            </p>
                        </div>
                        <div style="max-width: 100%">
                            <img src="assets/images/inuvika-images/OVD-3_0-Blog_600.png" alt="image" style="width: 100%;">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
    <!-- Contacto area end here -->
</main>

<!--boton de whatsapp flotante -->
<div class="whatsapp-fixed">
    <a class="whatsapp-fixed-a" href="https://wa.me/525591969771" target="_blank">
        <i class="fa-brands fa-whatsapp"></i> 
    </a>
</div>

</div>