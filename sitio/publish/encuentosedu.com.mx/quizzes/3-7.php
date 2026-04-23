<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-three-seven">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="three-seven-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-three-seven">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 3: SER</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-two"
                                        aria-expanded="false" aria-controls="three-seven-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-two" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span class="fst-italic">Ser</span> : El ABC de Ellis</p>
                                <p class="description mb--20 text-center">Para esta misión elige una situación que haya
                                    causado tanto miedo en ti, que por un momento te haya paralizado. Recuerda cómo lo
                                    viviste y con esta situación en mente responde las preguntas de acurdo al ABC de
                                    Ellis.</p>
                                <img src="<?= $ref_rel; ?>assets/images/fundacion/abc-elis.png"
                                    class="mb--20 image-start" alt="">
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#three-seven-three" aria-expanded="false"
                                    aria-controls="three-seven-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="three-seven-three" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 text-start">¿Qué situaciones activaron esas experiencias de miedo?
                                </p>
                                <p class="description letras-quizz fw-bold" >Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.A"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 20%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-two"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-four"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-four" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué pensamientos surgieron sobre esas situaciones?</p>
                                <p class="description letras-quizz fw-bold" >Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 40%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-five"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-five" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué consecuencias físicas, emocionales y conductuales surgieron como resultado de tus pensamientos?</p>
                                <p class="description letras-quizz fw-bold" >Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.C"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 60%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-four"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-six"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-six" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué modificarías ahora que cuentas con mayor información sobre cómo manejar ésta emoción y cuál sería el resultado de hacer esas modificaciones?</p>
                                <p class="description letras-quizz fw-bold">Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.D"></textarea>
                            </div>
                            <div class="progress-section">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 80%" aria-valuenow="4" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-five"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-five">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-seven"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-seven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-seven" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la
                                    sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario
                                    emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo
                                    desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso.</p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#three-seven-eight" aria-expanded="false"
                                    style="width: 180px; height:60px"
                                    aria-controls="three-seven-eight">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#three-seven-six" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="three-seven-six">Regresar</button>
                            </div>
                        </div>
                        <div id="three-seven-eight" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario Emocional: ¿A qué le
                                    tienes miedo?
                                </p>
                                <img src="<?= $ref_rel; ?>assets/images/fundacion/miedo.png" class="mb--20"
                                    style="background-size: cover;" alt="">
                                <p class="description mb--20 text-center">En éste momento de introspección te enfocarás
                                    en el miedo. Para este reto trabaja las páginas 8 y 9.</p>
                                <div class="progress mb--60">
                                    <div class="progress-bar bg-success" role="progressbar"
                                        style="width: 100%; height: 20px;" aria-valuenow="100" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-center"> Una vez que hayas completado la Misión 3, da
                                    click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#three-seven-nine" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="three-seven-nine">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#three-seven-seven" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="three-seven-seven">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="three-seven-nine" class="collapse quiz-question" data-bs-parent="#quiz-three-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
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
                                        style="width: 100%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-seven-eight"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-seven-eight">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" @click="enviarTarea()"
                                        style="width: 140px; height:40px">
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