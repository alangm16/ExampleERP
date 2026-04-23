<style>
.tablet-container {
    max-width: 620px;
    margin: 0 auto;
}

.tablet-screen {
    position: absolute;
    top: 5.5%;
    left: 6.5%;
    right: 6.5%;
    bottom: 11%;
    overflow: hidden;
}

.tablet-screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* Ajustes específicos para iPhone y móviles */
@media (max-width: 767px) {
    .tablet-container {
        max-width: 100%;
        padding: 0 15px;
    }
    
    .tablet-screen {
        top: 5.2%;
        left: 6.2%;
        right: 6.2%;
        bottom: 10.8%;
    }
}

/* Ajustes extra para iPhones pequeños */
@media (max-width: 375px) {
    .tablet-screen {
        top: 5%;
        left: 6%;
        right: 6%;
        bottom: 10.5%;
    }
    
    #four-seven-two {
        padding: 20px 0 !important;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-four-seven">
                <div class="content px-0">
                    <div class="inner" style="padding: 50px 0">
                        <div id="four-seven-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-four-seven">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center text-uppercase letras-quizz fst-italic">Módulo 4: ENSEÑAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-seven-two" aria-expanded="false"
                                        aria-controls="four-seven-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-seven-two" class="collapse quiz-question" data-bs-parent="#quiz-four-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span class="fst-italic">Enseñar</span> : ¡Hagamos de hoy un día de fiesta!</p>
                                
                                <!-- Contenedor de tablet ajustado para responsive -->
                                <div class="tablet-container" style="max-width: 620px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-landscape-black-realistic-3.png" 
                                        class="w-100 h-auto" 
                                        alt="Marco de tablet" 
                                        style="display: block;">
                                    
                                    <div class="tablet-screen" style="position: absolute; top: 5.5%; left: 6.5%; right: 6.5%; bottom: 11%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/fiesta.jpg" 
                                            style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Día de fiesta">
                                    </div>
                                </div>

                                <p class="description mb--20 text-center w-100">Hoy es el día perfecto para ser feliz,
                                    no necesitas celebrar una fecha especial, simplemente debes enseñar a tus alumnos
                                    que aprovecharlo o que pase como cualquier otro día, depende en gran parte de ellos.
                                </p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#four-seven-three" aria-expanded="false" aria-controls="four-seven-three">
                                    Continuar
                                </button>
                            </div>
                        </div>

                        <div id="four-seven-three" class="collapse quiz-question" data-bs-parent="#quiz-four-seven">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">Planea un día especial,
                                    puede ser una fiesta, un picnic a la hora del recreo, una ronda de baile, una hora
                                    de juegos y chistes o lo que mayor alegría les provoque, lo importante es que
                                    aprendan que tienen el poder de aplicar las pautas en su día a día para ser felices
                                    y agrega algunas lecturas o cositas a tu rincón de las emociones que los ayuden a disfrutar.
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/baile.jpg" class="h-auto mb--10"
                                        style="width: 500px; object-fit: cover;">
                                </div>

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-seven-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="four-seven-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-seven-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="four-seven-two">Regresar</button>
                            </div>
                        </div>
                        <div id="four-seven-four" class="collapse quiz-question" data-bs-parent="#quiz-four-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100" style="text-align:justify"> <strong>¡Compártenos tu actividad! </strong> Sube un archivo que contenga:</p>
                                <ul style="text-align: justify; width: 80%; list-style-position: inside;">
                                    <li>Al menos 3 fotos de cómo rompieron la rutina</li>
                                    <li>Al menos 3 testimonios de tus alumnos sobre lo aprendido y cómo se sintieron con las actividades, pueden ser dibujos, textos, audio o video, lo que tu decidas</li>
                                    <li>Foto de lo que agregaste a tu rincón de las emociones que los ayude a sentirse mejor cuando lo necesiten</li>
                                </ul>
                                    <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                        <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">Arrastra tu video aquí o da clic para cargarlo.</h3>
                                        <span class="dropzone-msg-desc">Todo tipo de documento</span>
                                        </div>
                                    </div>  
                            </div>
                            <div class="progress-section " style="position: relative; z-index: 1;">>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 100%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="1"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-seven-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="four-seven-three">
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