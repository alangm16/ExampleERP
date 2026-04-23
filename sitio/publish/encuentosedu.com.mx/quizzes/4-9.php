<style>
.title {
    display: block;
    width: 100%;
    text-align: center;
    margin-bottom: 1rem;
}

/* Asegurar que el texto no se divida en móviles */
.fst-italic {
    white-space: nowrap;
}

/* Ajustes para pantallas pequeñas */
@media (max-width: 576px) {
    .title {
        font-size: 1.8rem;
        line-height: 1.2;
    }
    
    .description {
        font-size: 0.95rem;
        padding: 0 10px;
    }
}

/* Estilos existentes para el contenedor de laptop */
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
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-four-nine">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="four-nine-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-four-nine">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center text-uppercase fst-italic letras-quizz">Módulo 4:
                                        LIDERAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-nine-two" aria-expanded="false"
                                        aria-controls="four-nine-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-nine-two" class="collapse quiz-question" data-bs-parent="#quiz-four-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <!-- Título ajustado para móviles -->
                                <div class="w-100 text-center mb-3">
                                    <p class="title h1 display-one letras-quizz">
                                        <span class="fst-italic">Liderar</span>: De negativos a positivos
                                    </p>
                                </div>
                                
                                <p class="description text-center mb--20 w-100">La alegría, por su energía positiva, tiene
                                    muchos beneficios, nos ayuda a disminuir el estrés, eleva nuestra autoestima, nos da
                                    fortaleza, mejora nuestro rendimiento, nuestro sistema inmune, la calidad del sueño,
                                    entre muchas otras cosas más, por eso la valoramos y la conocemos muy bien, no hace
                                    falta explicarla, solo sentirla.</p>
                                
                                <!-- Contenedor de laptop -->
                                <div class="laptop-container" style="max-width: 500px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png" class="w-100 h-auto" alt="Marco de laptop" style="display: block;">
                                    
                                    <div class="laptop-screen" style="position: absolute; top: 5.8%; left: 10.8%; right: 10.8%; bottom: 11.5%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/piensa-positivo.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Piensa positivo">
                                    </div>
                                </div>

                                <button class="text-center collapsed btn-quizz mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#four-nine-three" aria-expanded="false" aria-controls="four-nine-three" style="width:160px">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="four-nine-three" class="collapse quiz-question" data-bs-parent="#quiz-four-nine">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">Para aprobar esta misión
                                    te invitamos a retar a una persona a jugar contigo, recuerda que no puede ser
                                    ninguno de tus alumnos, no olvides grabarse durante el juego para poder enviar la
                                    evidencia al finalizar, elige a la persona que conozcas que más trabajo le cueste
                                    enfocarse en lo positivo.</p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/juego-aula.jpg" class="h-auto mb--10"
                                        style="object-fit: cover; width:300px">
                                </div>
                                <p class="description mb--20 w-100" style="text-align:justify"><strong>El juego consiste
                                        en lo siguiente:</strong></p>
                                <p class="description mb--20 w-100" style="text-align:justify">Cada uno preparará por
                                    separado 5 situaciones negativas o adversas que les vengan a la mente o que hayan
                                    vivido recientemente. Tomarán turnos para decir la situación que hayan preparado y
                                    el compañero de juego deberá encontrar un ángulo positivo o una manera positiva de
                                    encuadrar dicha situación; por ejemplo: si tu le dices "chocaste tu auto", tu
                                    compañero deberá contestar algo como "Y ahora puedo hacer ejercicio yéndome en bici
                                    al trabajo" o "aprovecharé para que lo pinten por completo y se verá como nuevo",
                                    etc.</p>
                                <p class="description mb--20 w-100" style="text-align:justify">Al finalizar, cada uno
                                    deberá haber revertido sus 5 situaciones adversas en oportunidades de crecimiento y
                                    pregúntale qué aprendizaje le quedó después de la actividad. </p>

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-nine-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="four-nine-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-nine-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="four-nine-two">Regresar</button>
                            </div>
                        </div>
                        <div id="four-nine-four" class="collapse quiz-question" data-bs-parent="#quiz-four-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100"><strong>¡Compártenos tu actividad!
                                    </strong>Recuerda que ambos deben aparecer cambiando las cosas negativas a positivas.</p>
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
                                        data-bs-toggle="collapse" data-bs-target="#four-nine-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="four-nine-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"  @click="enviarTarea()"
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