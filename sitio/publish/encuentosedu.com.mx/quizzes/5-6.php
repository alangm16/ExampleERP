<style>
.laptop-container {
    max-width: 500px;
    margin: 0 auto;
}

.laptop-screen {
    position: absolute;
    top: 5.8%;
    left: 10.8%;
    right: 10.8%;
    bottom: 11.5%;
    overflow: hidden;
}

.laptop-screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

@media (max-width: 576px) {
    .laptop-screen {
        top: 5.5%;
        left: 10.5%;
        right: 10.5%;
        bottom: 11%;
    }
}
</style>

<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-five-six">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="five-six-one" class="collapse show quiz-question" data-bs-parent="#quiz-five-six">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 5: SER
                                    </p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-two" aria-expanded="false"
                                        aria-controls="five-six-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-six-two" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span class="fst-italic">Ser</span> : Las caras de la tristeza</p>
                                
                                <!-- Contenedor de la laptop con el mismo estilo que el ejemplo funcional -->
                                <div class="laptop-container" style="max-width: 500px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png" class="w-100 h-auto" alt="Marco de laptop" style="display: block;">
                                    
                                    <div class="laptop-screen" style="position: absolute; top: 5.8%; left: 10.8%; right: 10.8%; bottom: 11.5%; overflow: hidden;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/tristeza-dibujo1.png" style="width: 100%; height: 100%; object-fit: cover; object-position: center 16%;" alt="Las caras de la tristeza">
                                    </div>
                                </div>

                                <p class="description mb--20 text-center">Como acabamos de aprender, la dificultad para
                                    llorar no es sinónimo de frialdad, es más bien un bloqueo con un complejo trasfondo
                                    emocional.
                                </p>
                                <button class="text-center collapsed btn-quizz" style="width: 160px;" type="button" data-bs-toggle="collapse" data-bs-target="#five-six-three" aria-expanded="false" aria-controls="five-six-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="five-six-three" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 text-start">¿Tu sufres de un bloqueo o eres capaz de reconocer tu tristeza y de dejarte sentirla? Compártenos una situación que ejemplifique tu respuesta.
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
                                        data-bs-toggle="collapse" data-bs-target="#five-six-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="five-six-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="five-six-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-six-four" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Puedes reconocer la tristeza de los que te rodean? ¿Cómo?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 66%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="3"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="five-six-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="five-six-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-six-five" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la
                                    sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario
                                    emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo
                                    desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso.</p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-six-six" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="five-six-six">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-six-four" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="five-six-four">Regresar</button>
                            </div>
                        </div>
                        <div id="five-six-six" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario emocional: ¿qué evento
                                    provocó tristeza profunda en ti?
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel; ?>assets/images/quizzes/papeles-tristeza.png" class="mb--20"
                                        style="background-size: cover; width:400px" alt="">
                                </div>

                                <p class="description mb--20 text-center">Así como has tenido momentos de alegría
                                    seguramente has vivido momentos de profunda tristeza y hoy, le dedicaremos un
                                    momento a esta emoción. Para este reto trabaja las páginas 12 y 13.</p>
                                <p class="description mb--20 text-center">En ésta parte de tu Diario emocional deberás
                                    explicar si tú mismo eres capaz de reconocer esta emoción en ti, ¿cuándo fue la
                                    última vez que lloraste?, ¿hace cuánto tiempo?, ¿qué te hizo llorar? y ¿cómo
                                    manejaste la situación?.</p>
                                <div class="progress mb--60">
                                    <div class="progress-bar bg-warning border-0" role="progressbar"
                                        style="width: 100%; height: 20px;" aria-valuenow="100" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-center"> Una vez que hayas completado la Misión 5, da
                                    click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#five-six-seven" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="five-six-seven">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#five-six-five" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="five-six-five">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="five-six-seven" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center"
                               >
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
                                    <div class="progress-bar bg-warning border-0" role="progressbar" aria-label="Warning example"
                                        style="width: 100%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="3"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-six"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="five-six-six">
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