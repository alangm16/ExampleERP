<!-- Slider Section -->
    <section ng-controller="inicio_controller" ng-init="init();" class="slider-section" id="beyond-hybrid-section" style="background-image: url(https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public//ff34f8036de1efd15ae48806659ccd31.png)">
        <div class="main-slider-carousel owl-carousel owl-theme">
            
            <div class="slide">
                <div class="auto-container">
                    <div class="row clearfix">
                                
                        <!-- Content Column -->
                        <div class="content-column col-lg-6 col-md-12 col-sm-12">
                            <div class="inner-colum d-flex flex-column ml-lg-5" style="padding-top: width: 65% !important;">
                                <img src="assets/images/edtech/Logo Beyond Hybrid 2.png" style="width: 65%;">
                                <div class="text text-justify">
                                    <strong>BEYOND HYBRID: Reimaginando el diseño de la estrategia educativa</strong> es como lo indica su nombre un informe que aborda una transformación en la educación desde lo pedagógico más allá de lo híbrido.
                                </div>
                                <div class="btns-box align-self-end">
                                    <a href="course.html" class="theme-btn btn-style-five"  data-toggle="modal" data-target="#beyond-hybrid-summary"><span class="txt">Leer más <!-- <i class="fa fa-angle-right"> --></i></span></a>
                                    <a href="#quienes-somos" class="theme-btn btn-style-four mr-0" data-toggle="modal" data-target="#beyond-hybrid"><span class="txt">Descargar informe</span></a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image Column -->
                        <div class="image-column col-lg-6 col-md-12 col-sm-12 by">
                            <div class="inner-column">
                                <div class="image">
                                    <img src="assets/images/edtech/beyond-hybrid-image.png" alt="" style="width: 55%;margin: 0px auto;" />
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

        </div>
        <!-- Modal -->
        <div class="modal fade" id="beyond-hybrid" tabindex="-1" role="dialog" aria-labelledby="beyond-hybrid-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-bottom-0 p-0">
                        <!-- <h5 class="modal-title" id="beyond-hybridTitle">Modal title</h5> -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: relative;right: 21px;top: 25px;z-index: 4">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body pt-0">
                        <div class="styled-form">
                            <div class="container clearfix text-custom-blue">
                                <div class="h4 mb-3 text-center title-bh-modal" style="line-height: 30px;">
                                    BEYOND HYBRID: <br>
                                    Reimaginando el diseño de la estrategia educativa.
                                </div>
                                <div class="mb-3 text-justify">
                                    <p>
                                        ¡Muchas gracias por tu interés en <strong>Beyond Hybrid: Reimaginando el diseño de la estrategia educativa!</strong> en EdTech Society nos apasiona trabajar continuamente para transformar la manera en la que el mundo aprende.                                        
                                    </p>
                                    <p>
                                        Esperamos que este informe, las hojas de trabajo y los otros materiales que incluye la liga de descarga te sean de utilidad para transformar tu comunidad e institución.
                                    </p>
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Nombre</label>
                                    <input class="col-12 col-sm-8 border border-custom" type="text" id="txtNombre" value="" required="">
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Apellidos</label>
                                    <input class="col-12 col-sm-8 border border-custom" type="text" id="txtApellido" value="" required="">
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Correo</label>
                                    <input class="col-12 col-sm-8 border border-custom" type="email" id="txtEmail" value="" required="">
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Teléfono</label>
                                    <input class="col-12 col-sm-8 border border-custom" type="text" id="txtTelefono" value="" required="">
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Institución</label>
                                    <input class="col-12 col-sm-8 border border-custom" type="text" id="txtInstitucion" value="" required="">
                                </div>
                                <!-- Form Group -->
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0  text-custom-blue">Rol</label>
                                    <select class="col-12 col-sm-8 form-control border border-custom" id="selectRol" style="position: relative; height: 50px; padding: 6px 30px; width: 100%;border-radius: 0px;box-shadow: 0px 0px 18px rgb(0 0 0 / 10%);">
                                        <option selected value="directivo">Directivo</option>
                                        <option value="docente">Docente</option>
                                        <option value="padre de familia">Padre de familia</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                </div>
                                <div class="form-group row align-items-center">
                                    <label class="col-12 col-sm-3 mb-sm-0"></label>
                                    <div class="check-box col-12 col-sm-8 p-0">
                                        <input type="checkbox" id="contacto"> 
                                        <label for="contacto" class=" text-custom-blue">¿Te interesa continuar la conversación con nosotros?</label>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" ng-click="btn_contacto();">Enviar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="beyond-hybrid-summary" tabindex="-1" role="dialog" aria-labelledby="beyond-hybrid-summary-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content text-custom-blue">
                    <div class="modal-header">
                        <h5 class="modal-title" id="beyond-hybridTitle">Beyond Hybrid</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <div class="container text-justify">
                           <!--  <p>
                                <strong>BEYOND HYBRID: Reimaginando el diseño de la estrategia educativa</strong> es como lo indica su nombre un informe que aborda una transformación en la educación desde lo pedagógico más allá de lo híbrido.                        
                            </p> -->
                            <p>
                               Sabemos que durante los próximos años o al menos el próximo ciclo escolar, oscilaremos entre varias y diversas modalidades de aprendizaje: híbrido, remoto, presencial y todo lo que se pueda componer entre esas tres.
                            </p>
                            <p>
                                Como educadores y expertos en la educación debemos de estar preparados para redefinir la visión de la educación en cada centro escolar; tomando en cuenta sus características, su infraestructura, su población y sus necesidades primordiales.
                            </p>
                            <p>
                                <strong>BEYOND HYBRID: Reimaginando el diseño de la estrategia educativa</strong> es una ventana a cinco grandes temas que se identificaron a raíz de las conversaciones, encuestas, entrevistas y una gran investigación con los usuarios de la educación: directivos, padres y madres de familia pero especialmente docentes y estudiantes:
                            </p>
                            <p>
                                Estos cinco grandes hallazgos son: 
                            </p>
                            <ol class="">
                                <li class="mb-3">
                                    <strong>1.&nbsp;Coherencia pedagógica</strong> como el gran soporte o paraguas que deberá abrazar a las otras 4 categorías. Sin coherencia pedagógica la educación no es más que un cúmulo de contenidos sin ilación, sin estrategia, sin significado para la vida de los estudiantes y por tanto se convierte en una experiencia inmemorable.
                                </li>
                                <li class="mb-3">
                                    <strong>2.&nbsp;Humanizar el proceso</strong> es un componente indispensable dentro del relacionamiento educativo. Con la proliferación de las pruebas estandarizadas, de la presión ejercida en los resultados y algunos otros factores, se nos ha olvidado que la educación es un proceso que sucede entre las personas. Si bien el apoyo en la tecnología puede simplificar algunos procesos o hacer algunas cosas posibles, las relaciones humanas son las que dan sustento y son las emociones las que pueden proporcionar significado, motivación y remembranza al proceso educativo. Hemos dejado de lado la importancia que el desarrollo socio emocional tiene en el aprendizaje y en la construcción del intelecto. Negarlo hoy sería tan improductivo como negar la relación cerebro - cuerpo.
                                </li>
                                <li class="mb-3">
                                    <strong>3.&nbsp;Domar la incertidumbre</strong> es el apartado que describe la importancia de gestionar el cambio, visto este como parte de cualquier proceso. El cambio es la única constante, y aún cuando ha sido constante en cualquier proceso de la humanidad, en cualquier rincón del mundo hemos sido resistentes a él. Ahora es momento de tomar control de los procesos de cambio para poder sentirnos cómodos en la incomodidad intrínseca del mismo y entonces tomar las decisiones que hacen falta y sobre todo: Movernos hacia la acción.
                                </li>
                                <li class="mb-3">
                                    <strong>4.&nbsp;Hacer el aprendizaje visible</strong> se refiere a las diferentes formas y manifestaciones del aprendizaje, todas válidas y flexibles, siempre y cuando el estudiante sea capaz de demostrar alguna aproximación a los objetivos planteados. Tener mente abierta hacia los enfoques y productos del aprendizaje puede tener consecuencias magníficas en el desarrollo de los propios talentos de cada estudiante y en el pensamiento creativo que detona ponerse retos de esta naturaleza
                                </li>
                                <li>
                                    <strong>5.&nbsp;Aprendizaje Permanente</strong> cierra el grupo de los 5 grandes temas que se han preparado para este reporte, sin embargo dista mucho de ser el menos importante o relevante. Así como la coherencia pedagógica es el hilo conductor a través del cual se soportan los demás temas, el aprendizaje permanente se convertirá en la línea divisoria entre las estrategias que perdurarán y las que con el tiempo se disolverán. El aprendizaje permanente se ha vuelto tema predominante en todas las industrias y la educación menos que nunca debe quedarse atrás.
                                </li>
                            </ol>
                            <p>
                                ¿Te interesa conocer más sobre Beyond Hybrid: Reimaginando el diseño de la estrategia educativa? <br>Descarga el informe completo aquí:
                            </p>
                            <p>
                                <strong>Quieres continuar la conversación con EdTech Society? Escríbenos un correo a <br><a href="mailto: contacto@edtechsociety.com.mx" class="">contacto@edtechsociety.com.mx</a></strong>
                            </p>
                            <div class="social-box text-right">
                                <p class="">Síguenos en redes sociales</p>
                                <a href="https://www.linkedin.com/company/edtech-society/?viewAsMember=true" target="_blank" class="text-primary fa fa-linkedin"></a>
                                <a href="https://www.facebook.com/EdTech-Society-Latin-America-124858796041898" target="_blank" class="text-primary fa fa-facebook"></a>
                                <a href="https://www.instagram.com/edtechsociety/?hl=es-la" target="_blank" class="text-primary fa fa-instagram"></a>
                                <a href="https://twitter.com/EdtechSociety" target="_blank" class="text-primary fa fa-twitter"></a>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="beyond-hybrid-success" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="beyond-hybrid-sucess-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header border-bottom-0 p-0">
                        <!-- <h5 class="modal-title" id="beyond-hybridTitle">Modal title</h5> -->
                        <a href="./inicio" class="close" style="position: relative;right: 21px;top: 25px;z-index: 4">
                            <span aria-hidden="true">&times;</span>
                        </a>
                    </div> 
                    <div class="modal-body pt-0">
                        <div class="container clearfix">
                            <div class="d-flex flex-column text-center text-custom-blue">
                                <p>¡Muchas gracias por tu interés en el reporte!</p>
                                <p class=""><strong>BEYOND HYBRID: Reimaginando el diseño de la estrategia educativa.</strong> </p>
                                <p class="">Recibirás el reporte directo en tu correo electrónico.<br>
                                Si en un periodo de 1 hr no lo has recibido por favor revisa la bandeja de correo no deseado o SPAM. </p>
                                <p class="">¿Por cierto, ya conoces el Learning Center de Edtech Society? </p>
                                <p class="">EdTech Society, transforming the way the world learns </p>
                                <p class="">No olvides seguirnos en nuestras redes socialesIconos</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="./inicio" class="btn btn-secondary">Cerrar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner Section -->

