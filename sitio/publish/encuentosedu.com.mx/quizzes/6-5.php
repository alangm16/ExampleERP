<style>
@media (max-width: 767px) {
    #six-five-two {
        padding: 20px 15px !important;
    }
    
    .image-container {
        padding: 0 10px;
    }
    
    .title {
        font-size: 1.8rem;
        line-height: 1.3;
    }
    
    .description {
        font-size: 0.95rem;
        padding: 0 15px;
    }
    
    .btn-quizz {
        width: 140px !important;
        padding: 8px 12px;
    }
}

/* Ajustes para iPhones pequeños */
@media (max-width: 375px) {
    .title {
        font-size: 1.6rem;
    }
    
    .description {
        font-size: 0.9rem;
    }
    
    .image-container img {
        max-height: 50vh;
    }
}

/* Ajuste para pantallas muy altas */
@media (min-height: 800px) {
    .image-container img {
        max-height: 400px;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-six-five">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="six-five-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-six-five">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 6: SER
                                    </p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-two" aria-expanded="false"
                                        aria-controls="six-five-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="six-five-two" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz">
                                    <span class="fst-italic">Ser</span> : La glorieta de la frustración
                                </p>
                                
                                <p class="description mb--20 text-center">Evoca una situación que te haya provocado
                                    frustración y con ella en mente, transita la glorieta de la frustración.
                                </p>
                                
                                <!-- Contenedor responsive para la imagen -->
                                <div class="image-container" style="width: 100%; max-width: 500px; margin: 0 auto 20px;">
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/glorieta-frustracion.png" class="img-fluid" style="width: 100%; height: auto; max-height: 60vh; object-fit: contain; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);" alt="Glorieta de la frustración">
                                </div>
                                
                                <button class="text-center collapsed btn-quizz" style="width: 160px;" type="button" data-bs-toggle="collapse" data-bs-target="#six-five-three" aria-expanded="false" aria-controls="six-five-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="six-five-three" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 text-start">¿Cuál es la salida de la glorieta de la frustración que tomas a menudo, cambio, adaptación o atacar?
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.A"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 33%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="3"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="six-five-four" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué emoción te hace tomar esa salida?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 50%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="4"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="six-five-five" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué salida tomarías la siguiente vez que se te presente esta emoción o una situación similar? Detalla cómo lo manejarías.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.C"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 75%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="4"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="six-five-six" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso.</p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-five-seven" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="six-five-seven">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-five-five" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="six-five-five">Regresar</button>
                            </div>
                        </div>
                        <div id="six-five-seven" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario emocional: ¿cuál es tu
                                    enojo y cuál es la causa?
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel; ?>assets/images/quizzes/papeles-enojo.png" class="mb--20"
                                        style="background-size: cover; width:400px" alt="">
                                </div>

                                <p class="description mb--20 text-center">No está mal sentir enojo, de hecho, un enojo
                                    bien enfocado nos da la habilidad de comunicar necesidades tanto personales como
                                    sociales, hace un llamado a la acción para dejar de ser solo espectadores de temas
                                    como la violencia, la inseguridad, la inequidad, etc. invitándonos a promover un
                                    cambio, ahora piensa, a tí qué te enoja, cuál es la causa que deseas defender y por
                                    qué.</p>
                                <p class="description mb--20 text-center">Para este reto trabajarás las páginas 14 y 15.
                                </p>
                                <div class="progress mb--60">
                                    <div class="progress-bar bg-success border-0" role="progressbar"
                                        style="width: 100%; height: 20px;" aria-valuenow="100" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-center">Una vez que hayas completado la Misión 6, da
                                    click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#six-five-eight" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="six-five-eight">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#six-five-six" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="six-five-six">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="six-five-eight" class="collapse quiz-question" data-bs-parent="#quiz-six-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0"><strong>¡Compártenos tu progreso!
                                    </strong> Sube en un archivo evidencia de tu actividad con el Diario Emocional. Puedes subir capturas de pantalla o fotografías de las páginas trabajadas.</p>
                                <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                    <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">Arrastra tu video aquí o da clic para cargarlo.</h3>
                                    <span class="dropzone-msg-desc">Todo tipo de documento</span>
                                    </div>
                                </div> 
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning border-0" role="progressbar"
                                        aria-label="Warning example" style="width: 100%" aria-valuenow="3"
                                        aria-valuemin="0" aria-valuemax="3"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-five-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-five-seven">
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