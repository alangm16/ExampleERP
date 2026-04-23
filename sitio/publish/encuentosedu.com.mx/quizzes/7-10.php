<style>
.laptop-container {
    max-width: 600px;
    margin: 0 auto 20px;
}

.laptop-screen {
    position: absolute;
    top: 6.3%;
    left: 11.5%;
    right: 11.5%;
    bottom: 8.6%;
    overflow: hidden;
}

.laptop-screen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* Ajustes para móviles */
@media (max-width: 767px) {
    .laptop-container {
        max-width: 100%;
        padding: 0 15px;
    }
    
    .laptop-screen {
        top: 6%;
        left: 11.2%;
        right: 11.2%;
        bottom: 8.3%;
    }
    
    .title {
        font-size: 1.8rem;
        line-height: 1.3;
        margin-bottom: 0.5rem !important;
    }
    
    .description {
        font-size: 0.95rem;
    }
}

/* Ajustes para iPhones pequeños */
@media (max-width: 375px) {
    .laptop-screen {
        top: 5.8%;
        left: 11%;
        right: 11%;
        bottom: 8%;
    }
    
    #seven-ten-two {
        padding: 15px 0 !important;
    }
    
    .title {
        font-size: 1.6rem;
    }
    
    .description {
        font-size: 0.9rem;
        padding: 0 10px;
    }
    
    .btn-quizz {
        width: 140px !important;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
}

/* Ajuste para pantallas muy altas */
@media (min-height: 800px) {
    .laptop-container {
        max-height: 350px;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div class="accordion" id="quiz-seven-ten">
        <div class="content px-0">
            <div class="inner" style="padding: 50px 0">

                <div id="seven-ten-one" class="collapse show quiz-question" data-bs-parent="#quiz-seven-ten">
                    <div class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                        <div class="row">
                            <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 7:
                                LIDERAR</p>
                        </div>
                        <div class="row">
                            <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                data-bs-target="#seven-ten-two" aria-expanded="false" aria-controls="seven-ten-two">
                                Comienza
                            </button>
                        </div>
                    </div>
                </div>
                <div id="seven-ten-two" class="collapse quiz-question" data-bs-parent="#quiz-seven-ten">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <div class="w-100 text-center mb-3">
                            <p class="title h1 display-one letras-quizz">
                                <span class="fst-italic">Liderar</span>: Afecto
                            </p>
                        </div>
                        
                        <p class="description text-justify mb--20 w-100 px-3">El afecto no existe solo en nuestro interior, de
                            manera aislada y sin que se externe, debe sentirse y demostrarse con acciones realizadas con
                            la persona a la que se ama en mente. La mayoría da por hecho que sus seres queridos saben lo
                            que representan para ellos y no se lo dicen continuamente, ¿Tú lo haces?, ¿Hace cuánto que
                            no le dices lo valiosa que es esa persona especial para ti?</p>

                        <div class="laptop-container" style="max-width: 600px; width: 100%; margin: 0 auto 20px; position: relative;">
                            <img src="<?= $ref_rel; ?>assets/images/images2/laptop-white-draw-3.png"  class="w-100 h-auto"  alt="Marco de laptop"  style="display: block;">
                            
                            <div class="laptop-screen" style="position: absolute;  top: 6.3%;  left: 11.5%; right: 11.5%; bottom: 8.6%; overflow: hidden; background-color: #000;">
                                <img src="<?= $ref_rel; ?>assets/images/quizzes/liderar-afecto-1.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Afecto">
                            </div>
                        </div>

                        <button class="text-center collapsed btn-quizz mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#seven-ten-three" aria-expanded="false" aria-controls="seven-ten-three" style="width:160px">
                            Continuar
                        </button>
                    </div>
                </div>
                <div id="seven-ten-three" class="collapse quiz-question" data-bs-parent="#quiz-seven-ten">
                    <div class="card-body">
                        <p class="description mb--20 w-100" style="text-align:justify">Redacta una carta a esa persona
                            especial demostrándole todo tu afecto e invítala a hacer lo mismo por alguien más para
                            generar una cadena de vínculo afectivo.
                        </p>
                        <img src="<?= $ref_rel ?>assets/images/quizzes/liderar-afecto-2.jpg" class="img-fluid mb--10"
                            style="object-fit: cover;">
                    </div>
                    <div class="d-flex justify-content-center m-3 mt--30">
                        <button type="button" class="btn-green" data-bs-toggle="collapse"
                            data-bs-target="#seven-ten-four" aria-expanded="false" style="width: 180px; height:60px"
                            aria-controls="seven-ten-four">Continuar</button>
                    </div>
                    <div class="d-flex justify-content-center m-3">
                        <button type="button" class="btn-green" data-bs-toggle="collapse"
                            data-bs-target="#seven-ten-two" aria-expanded="false"
                            style="width: 180px; height:60px; background-color:white; color:#77bd43"
                            aria-controls="seven-ten-two">Regresar</button>
                    </div>
                </div>
                <div id="seven-ten-four" class="collapse quiz-question" data-bs-parent="#quiz-seven-ten">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                            *Evidencias</p>
                        <p class="description mb--20 text-start mt-0 w-100"><strong>¡Compártenos tu actividad!
                            </strong> Sube un archivo que contenga tu reflexión y la de tu persona especial, sobre la
                            actividad.</p>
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
                            <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse"
                                data-bs-target="#seven-ten-three" aria-expanded="false" style="width: 40px; height:40px"
                                aria-controls="seven-ten-three">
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
                <!-- <p v-if="comentarios.length != 0 && comentarios != false" class="text-center">
                    <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}
                </p> -->
                <div class="comentarios-container" v-if="comentarios.length != 0 && comentarios != false">
                    <p class="text-center">
                        <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}
                    </p>
                </div>
                <button type="button" class="text-center collapsed btn-quizz" style="width: 360px; height:60px"
                    @click="export_respuestas()">Volver a realizar esta misión</button>
            </div>
        </div>
    </div>
</div>