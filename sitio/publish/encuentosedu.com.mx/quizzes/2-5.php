<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-two-five">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="two-five-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-two-five">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 2: SER</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-two" aria-expanded="false"
                                        aria-controls="two-five-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-two" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span class="fst-italic">Ser</span> : ¿Cuál es tu nombre?</p>
                                <img src="<?= $ref_rel; ?>assets/images/images2/smartphone-landscape-white-realistic-3.png"
                                    style=" background-image: url('<?= $ref_rel; ?>assets/images/bg/quiz2bg.jpg');"
                                    class="mb--20 image-start" alt="">
                                <p class="description mb--20 text-center">¡Qué importante es nuestro nombre! Tal vez no
                                    habías reparado en ello, pero ahora que lo hiciste, vamos a profundizar, para ello
                                    haremos la tarea que le dejaron a René en la lectura. </p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#two-five-four" aria-expanded="false"
                                    aria-controls="two-five-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <!-- <div id="two-five-three" class="collapse" data-bs-parent="#quiz-two-five">
                            <div class="card-body" style="padding: 0px 140px;">
                        <div id="two-five-three" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold">¿Qué puede representar el nombre propio?.
                                </p>
                                <p class="description mb--20 text-center">¡Te compartimos un pequeño video que lo
                                    explica!</p>
                                <div class="d-flex align-items-center justify-content-center w-100"
                                    style="height: 696px;">
                                    <div class="text-center h-100"
                                        style="background-image: url('<?= $ref_rel; ?>assets/images/images2/tablet-portrait-black-realistic-3.png'); background-repeat:no-repeat; background-size:contain; width: 500px; ">
                                        <iframe src="" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-five-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="two-five-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-five-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="two-five-two">Regresar</button>
                            </div>
                        </div> -->
                        <div id="two-five-four" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Cuál es tu nombre?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.A"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 16%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-five" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Sabes por qué te nombraron así?. Explícanos.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 32%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-six" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué significa tu nombre?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.C"></textarea>
                            </div>
                            <div class="progress-section">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 50%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-five">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-seven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-seven" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bolder">¿Te gusta tu nombre? Platícanos por qué.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.D"></textarea>
                                <div class="progress-section">
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            aria-label="Warning example" style="width: 66%" aria-valuenow="4"
                                            aria-valuemin="0" aria-valuemax="6"></div>
                                    </div>
                                    <div class="d-flex justify-content-center align-content-center m-4">
                                        <button class="text-center collapsed btn-quizz m-4" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#two-five-six"
                                            aria-expanded="false" style="width: 40px; height:40px"
                                            aria-controls="two-five-six">
                                            <i class="feather-arrow-left fw-bold"></i>
                                        </button>
                                        <button class="text-center collapsed btn-quizz m-4" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#two-five-eight"
                                            aria-expanded="false" style="width: 40px; height:40px"
                                            aria-controls="two-five-eight">
                                            <i class="feather-arrow-right fw-bold"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-eight" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Cómo te gusta que te digan?. ¿Por qué?.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.E"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 83%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-nine" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-nine" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la
                                    sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario
                                    emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo
                                    desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso. </p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-five-ten" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="two-five-ten">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-five-eight" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="two-five-eight">Regresar</button>
                            </div>
                        </div>
                        <div id="two-five-ten" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario emocional: Preséntate
                                </p>
                                <img src="<?= $ref_rel; ?>assets/images/images2/presentate.png" class="mb--20"
                                    style="background-size: cover;" alt="">
                                <p class="description mb--20 text-center"><strong>¡Es momento de hacer introspección!
                                        Para ello, te apoyarás en lo que llamamos nuestro Diario emocional.</strong>
                                    Prepara un espacio y tiempo especial para hacerlo, elige un lugar cómodo en el que
                                    puedas tomarte unos minutos para reflexionar sin interrupciones, incluso puedes
                                    preparar tu bebida favorita.</p>
                                <div class="progress mb--60">
                                    <div class="progress-bar bg-warning" role="progressbar"
                                        style="width: 100%; height: 20px;" aria-valuenow="100" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-center">Para este reto trabaja de la página 5 a la 7.
                                    Una vez que hayas completado la Misión 2, da click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#two-five-eleven" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="two-five-eleven">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#two-five-nine" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="two-five-nine">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="two-five-eleven" class="collapse quiz-question" data-bs-parent="#quiz-two-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center"
                               >
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">*Evidencias</p>
                                <p class="description mb--20 text-start mt-0"><strong>¡Compártenos tu progreso!
                                    </strong>Sube en un archivo evidencia de tus actividades con el Diario Emocional. Puedes subir capturas de pantalla o fotografías de las páginas trabajadas.</p>
                                    <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                        <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">Arrastra tu video aquí o da clic para cargarlo.</h3>
                                        <span class="dropzone-msg-desc">Todo tipo de documento</span>
                                        </div>
                                    </div>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 100%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-five-ten" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-five-ten">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" @click="enviarTarea()" style="width: 140px; height:40px">
                                        Enviar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-else>
    <div class="container">
        <div class="mission-container">            
            <div class="mission-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>¡Excelente! Haz completado esta misión</h1>
            <div class="mission-details">            
                <p><strong>Fecha:</strong> {{fecha_entrega}}</p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center m-3 mt--30" v-if="!aprobada">         
                <!-- <p v-if="comentarios.length != 0 && comentarios != false" class="text-center"><strong>Comentarios:</strong> {{comentarios.COMENTARIO}}</p> -->
                <div class="comentarios-container" v-if="comentarios.length != 0 && comentarios != false">
                    <p class="text-center">
                        <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}
                    </p>
                </div>
                <button type="button" class="text-center collapsed btn-quizz" style="width: 360px; height:60px" @click="export_respuestas()">Volver a realizar esta misión</button>
            </div>  
        </div>
    </div>
</div>