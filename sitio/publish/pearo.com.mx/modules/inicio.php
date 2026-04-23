<?php
    if($_SESSION!= NULL){
        if($_SESSION["permisos"] == 'empleado'){
            echo '<script> window.location = "./portafolio";</script>';
        }else if($_SESSION["permisos"] == 'cliente'){
            echo '<script> window.location = "./perfilEmpresa";</script>';
        }
    }else{
        echo '<script> window.location = "./login";</script>';
    }
?>
<div class="main">
            <!--Hero-->
            <section class="xl:bg-contain bg-top bg-no-repeat -mt-24 pt-24" style="background-image: url('assets/imgs/backgrounds/intersect.svg')">
                <div class="container px-4 mx-auto">
                    <div class="pt-12 text-center">
                        <div class="max-w-2xl mx-auto mb-8">
                            <h2 class="text-3xl lg:text-5xl lg:leading-normal mb-4 font-bold font-heading wow animate__animated animate__fadeIn"><span class="text-blue-500">PEARO.</span> Expertos en el crecimiento de tu empresa</h2>
                            <p class="text-blueGray-400 leading-relaxed wow animate__animated animate__fadeIn">Somos una empresa dedicada al <strong class="text-blue-500">outsourcing de recursos humanos. </strong><span class="typewrite d-inline text-blue-500" data-period="3000" data-type='["Adaptabilidad", "Rapidez", "Experiencia" ]'></span></p>
                        </div>
                        <div>
                            <a target="_blank" class="btn-primary py-4 px-8 mr-2 wow animate__animated animate__fadeInUp hover-up-2" href="#">Nuestros clientes</a>
                            <a target="_blank" class="btn-white wow animate__animated animate__fadeInUp hover-up-2" data-wow-delay=".3s" href="$">Conoce más</a>
                        </div>
                    </div>
                </div>
                <div class="relative max-w-6xl mt-16 md:mt-8 mb-8 mx-auto">
                    <img src="assets/imgs/elements/pattern.png" alt="">
                    <div class="absolute" style="top: 9%; left: 14%; width: 72%; height: 66%">
                        <img class="jump rounded wow animate__animated animate__fadeInUp" src="assets/imgs/macbook.png" alt="">
                    </div>
                </div>
                <div class="container px-4 mx-auto">
                    <div class="flex flex-wrap justify-between pt-8 pb-16">
                        <div class="hover-up-5 w-1/2 lg:w-1/4 py-4 px-2 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                            <img src="assets/imgs/icons/icon-clock.svg" alt="">
                            <span class="sm:text-2xl text-blue-500 font-bold font-heading mb-2 mt-4 block">Ahorro de tiempo y esfuerzo</span>
                            <p class="text-xs text-blueGray-400">Nosotros nos encargamos del trabajo pesado</p>
                        </div>

                        <div class="hover-up-5 w-1/2 lg:w-1/4 py-4 px-2 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            <img src="assets/imgs/icons/icon-validated.svg" alt="">
                            <span class="sm:text-2xl text-blue-500 font-bold font-heading mb-2 mt-4 block">Objetividad</span>
                            <p class="text-xs text-blueGray-400">Se garantiza la objetividad en la evaluación de todas las áreas de RRHH en la empresa</p>
                        </div>

                        <div class="hover-up-5 w-1/2 lg:w-1/4 py-4 px-2 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                            <img src="assets/imgs/icons/icon-creative.svg" alt="">
                            <span class="sm:text-2xl text-blue-500 font-bold font-heading mb-2 mt-4 block">Mayor perspectiva</span>
                            <p class="text-xs text-blueGray-400">Como empresa externa tenemos mejor perspectiva de las situaciones</p>
                        </div>

                        <div class="hover-up-5 w-1/2 lg:w-1/4 py-4 px-2 wow animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                            <img src="assets/imgs/icons/icon-responsive.svg" alt="">
                            <span class="sm:text-2xl text-blue-500 font-bold font-heading mb-2 mt-4 block">Profesionalidad</span>
                            <p class="text-xs text-blueGray-400">Nuestro personal es el más capacitado</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-20 bg-blueGray-50" id="how-we-work">
                <div class="container px-4 mx-auto">
                    <div class="flex flex-wrap items-center justify-between max-w-2xl lg:max-w-full mb-12">
                        <div class="w-full lg:w-1/2 mb-4 lg:mb-0">
                            <h2 class="font-heading wow animate__animated animate__fadeInDown">
                                <span class="text-blue-500 block font-bold text-3xl md:text-4xl">Acerca de Pearo</span>
                                <span class="text-sm font-normal">Estamos comprometidos con el crecimiento de tu empresa</span>
                            </h2>
                        </div>
                        <div class="w-full lg:w-1/2 lg:pl-16">
                            <p class="text-blueGray-400 leading-loose wow animate__animated animate__fadeInUp">Hagamos que tu personal crezca profesionalmente</p>
                        </div>
                    </div>
                    <h3 class="font-bold text-xl mb-8">Nosotros</h3>
                    <div class="flex flex-wrap -mx-3 -mb-6 text-center">
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".0s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/index.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/index.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Conocimiento del negocio</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/index.html" target="_blank">Conocimiento del negocio</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/index-2.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/index-2.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Capacidad de solución de problemas</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/index-2.html" target="_blank">Capacidad de solución de problemas</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/index-3.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/index-3.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Visión comprensiva de los problemas</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/index-3.html" target="_blank">Visión comprensiva de los problemas</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/index-4.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/index-4.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Recursos</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/index-4.html" target="_blank">Recursos</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".4s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/index-5.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/index-5.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Compromiso total</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/index-5.html" target="_blank">Compromiso total</a></p>
                            </div>
                        </div>
                    </div>

                    <h3 class="font-bold text-xl mb-8 mt-12">Servicios</h3>
                    <div class="flex flex-wrap -mx-3 -mb-6 text-center">
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".0s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/services.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/services.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Lista de empleados</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/services.html" target="_blank">Lista de empleados</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/about.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/about.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Reclutamiento</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/about.html" target="_blank">Reclutamiento</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/pricing.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/pricing.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Verificación de antecedentes</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/pricing.html" target="_blank">Verificación de antecedentes</a></p>
                            </div>
                        </div>
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/portfolio.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/portfolio.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Nuevos empleados</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/portfolio.html" target="_blank">Nuevos empleados</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/testimonials.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/testimonials.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Inducción</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/testimonials.html" target="_blank">Inducción</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/team.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/team.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Desvinculación</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/team.html" target="_blank">Desvinculación</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/faqs.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/faqs.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Nómina de sueldos</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/faqs.html" target="_blank">Nómina de sueldos</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/contact.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/contact.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Archivos</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/contact.html" target="_blank">Archivos</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/login.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/login.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Calendario</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/login.html" target="_blank">Calendario</a></p>
                            </div>
                        </div>
                    </div>
                    <!---========= Blog / pages (este contenido no debe verse)=========== -->
                    <h3 class="font-bold text-xl mb-8 mt-12" style="display: none;">Blog / News pages</h3>
                    <div class="flex flex-wrap -mx-3 -mb-6 text-center" style="display: none !important;">
                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/blog.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/blog.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Blog</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/blog.html" target="_blank">Live Demo</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/blog-2.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/blog-2.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Blog 2</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/blog-2.html" target="_blank">Live Demo</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/blog-single.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/blog-single.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Blog single</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/blog-single.html" target="_blank">Live Demo</a></p>
                            </div>
                        </div>

                        <div class="hover-up-5 w-full md:w-1/2 lg:w-1/3 px-3 mb-6 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <div class="px-2 pt-2 pb-12 bg-white shadow rounded-lg">
                                <a href="http://wp.alithemes.com/html/monst/blog-single-2.html" target="_blank"><img class="mx-auto mb-8" src="assets/imgs/demos/blog-single-2.png" alt=""></a>
                                <h3 class="mb-2 font-bold font-heading">Blog single 2</h3>
                                <p class="text-sm text-blueGray-400 leading-relaxed"><a href="http://wp.alithemes.com/html/monst/blog-single-2.html" target="_blank">Live Demo</a></p>
                            </div>
                        </div>
                    </div>
                    <!---========= END Blog / pages =========== -->
                </div>
            </section>

           
        </div>