<style>
.tablet-portrait-container {
    max-width: 400px;
    margin: 0 auto 20px;
}

.tablet-screen {
    position: absolute;
    top: 8.7%;
    left: 10.3%;
    right: 10.3%;
    bottom: 9.8%;
    overflow: hidden;
}

.tablet-screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* Ajustes para móviles */
@media (max-width: 767px) {
    .tablet-portrait-container {
        max-width: 100%;
        padding: 0 15px;
    }
    
    .tablet-screen {
        top: 8.5%;
        left: 10%;
        right: 10%;
        bottom: 9.5%;
    }
    
    .title {
        display: block;
        width: 100%;
        font-size: 1.8rem;
        margin-bottom: 1rem !important;
    }
    
    .description {
        font-size: 0.95rem;
        padding: 0 15px;
    }
}

/* Ajustes para iPhones pequeños */
@media (max-width: 375px) {
    .tablet-screen {
        top: 8.2%;
        left: 9.8%;
        right: 9.8%;
        bottom: 9.2%;
    }
    
    #six-nine-two {
        padding: 15px 0 !important;
    }
    
    .title {
        font-size: 1.6rem;
        line-height: 1.3;
    }
    
    .description {
        font-size: 0.9rem;
        padding: 0 10px;
    }
    
    .btn-quizz {
        width: 140px !important;
        padding: 8px 12px;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-six-nine">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="six-nine-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-six-nine">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 6:
                                        LIDERAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-nine-two" aria-expanded="false"
                                        aria-controls="six-nine-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="six-nine-two" class="collapse quiz-question" data-bs-parent="#quiz-six-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <div class="w-100 text-center mb-3">
                                    <p class="title h1 display-one letras-quizz">
                                        <span class="fst-italic">Liderar</span>: Sintiendo mis emociones
                                    </p>
                                </div>
                                
                                <p class="description text-justify mb--20 w-100 px-3">Si bien es cierto que las emociones son para
                                    sentirlas, el darles rienda suelta tampoco es la solución y en el caso del enojo
                                    menos, lo mejor es descubrir qué desencadena esa emoción y desarrollar estrategias
                                    para evitar perder el control.</p>

                                <div class="tablet-portrait-container" style="max-width: 400px; width: 100%; margin: 0 auto 20px; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-portrait-white-draw-3.png" class="w-100 h-auto" alt="Marco de tablet portrait" style="display: block;">
                                    
                                    <div class="tablet-screen" style="position: absolute; top: 8.7%; left: 10.3%; right: 10.3%; bottom: 9.8%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/liderar-enojo-1.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Sintiendo mis emociones">
                                    </div>
                                </div>

                                <button class="text-center collapsed btn-quizz mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#six-nine-three" aria-expanded="false" aria-controls="six-nine-three" style="width:160px">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="six-nine-three" class="collapse quiz-question" data-bs-parent="#quiz-six-nine">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">Elige a 1 persona para
                                    ésta misión, recuerda que no puede ser tu alumno. Explícale en qué consiste la
                                    técnica <strong>Lazy 8</strong> y pídele que evoque una situación que lo haga
                                    enojar mucho, cuando logre sentir el enojo y no solo recordarlo, hará el ejercicio
                                    con los ojos cerrados y después de un par de minutos, pregúntale cómo se siente y
                                    si cree que ésta técnica le puede ser de utilidad para controlar sus emociones.
                                </p>
                                <img src="<?= $ref_rel ?>assets/images/quizzes/lazy-8.png" class="img-fluid mb--10"
                                    style="object-fit: cover;">
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-nine-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="six-nine-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-nine-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="six-nine-two">Regresar</button>
                            </div>
                        </div>
                        <div id="six-nine-four" class="collapse quiz-question" data-bs-parent="#quiz-six-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100"><strong>¡Compártenos tu actividad!
                                    </strong> Como evidencia graba todo el proceso, desde que les explicas en qué consiste la técnica hasta que la aplican y sus reflexiones. Sube tu video a continuación.</p>
                                <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                    <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">Arrastra tu video aquí o da clic para cargarlo.</h3>
                                    <span class="dropzone-msg-desc">Todo tipo de documento</span>
                                    </div>
                                </div> 
                            </div>
                            <div class="progress-section " style="position: relative; z-index: 1;">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 100%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-nine-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-nine-three">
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