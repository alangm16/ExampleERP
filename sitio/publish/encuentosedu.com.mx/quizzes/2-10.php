<style>
.tablet-container {
  max-width: 600px;
  margin: 20px auto;
}
.tablet-screen {
  position: absolute;
  top: 6.5%;
  left: 7.2%;
  right: 7.2%;
  bottom: 10.5%;
  overflow: hidden;
}
.tablet-screen img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}
@media (max-width: 767px) {
  .tablet-container {
    max-width: 100%;
    padding: 0 15px;
  }
  .tablet-screen {
    top: 6.2%;
    left: 7%;
    right: 7%;
    bottom: 10.2%;
  }
  .title {
    font-size: 1.8rem;
    margin-bottom: 1rem !important;
  }
  .description {
    font-size: 0.95rem;
  }
}
@media (max-width: 375px) {
  .tablet-screen {
    top: 6%;
    left: 6.8%;
    right: 6.8%;
    bottom: 10%;
  }
  .title {
    font-size: 1.6rem;
  }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-two-ten">
                <div class="content px-0">
                    <div class="inner" style="padding: 50px 0">
                        <div id="two-ten-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-two-ten">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 2: LIDERAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-ten-two" aria-expanded="false"
                                        aria-controls="two-ten-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-ten-two" class="collapse quiz-question" data-bs-parent="#quiz-two-ten">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <div class="w-100 text-center mb-3">
                                <p class="title h1 display-one letras-quizz">
                                    <span class="fst-italic">Liderar</span>: La historia de tu nombre
                                </p>
                                </div>
                                <p class="description text-center mb-0 w-100 px-3">
                                En este momento tú ya sabes cuán importante es conocer el significado de tu nombre, su historia y toda la carga emocional que conlleva, además, ahora eres consciente del impacto que ésta información tiene en ti.
                                </p>
                                <div class="tablet-container" style="max-width:600px;width:100%;margin:20px auto;position:relative;">
                                <img src="<?= $ref_rel; ?>assets/images/images2/tablet-landscape-white-realistic-3.png" class="w-100 h-auto" alt="Tablet landscape" style="display:block;">
                                <div class="tablet-screen" style="position:absolute;top:6.5%;left:7.2%;right:7.2%;bottom:10.5%;overflow:hidden;background:#000;">
                                    <img src="<?= $ref_rel; ?>assets/images/fundacion/documentos.jpg" style="width:100%;height:100%;object-fit:cover;object-position:center;" alt="Documentos">
                                </div>
                                </div>
                                <button class="text-center collapsed btn-quizz mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#two-ten-three" aria-expanded="false" aria-controls="two-ten-three" style="width:120px">
                                Continuar
                                </button>
                            </div>
                            </div>
                        <div id="two-ten-three" class="collapse quiz-question" data-bs-parent="#quiz-two-ten">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">Tu misión será
                                    concientizar a 2 personas sobre el peso del nombre, recuerda que éste eje lo debes
                                    trabajar con tu comunidad, ya sean compañeros, hijos, pareja, amigos, etc, no puedes
                                    hacerlo con tus alumnos, el trabajo con ellos pertenece al eje ENSEÑAR, una vez que
                                    hayas elegido a esas 2 personas <strong>entrevístalas y ayúdalas a llegar al fondo
                                        de lo que implica su nombre.</strong></p>
                                <p class="description mb--20 w-100" style="text-align:justify">Graba tu entrevista preguntándoles cómo se llaman, si les gusta su nombre, por qué, qué significa su nombre, por qué se llaman así, cuál es la historia de su nombre y qué les hace sentir el llamarse así e invítalos a hacer este ejercicio con alguien más. Recuerda que debes de incluir las preguntas que indicamos, pero si con la plática vez oportunidad de hacer más, estará increíble que las agregues. </p>
                                <img src="<?= $ref_rel ?>assets/images/fundacion/salon.jpg" class="w-100 mb--10"
                                    style="height: 340px; object-fit: cover;">
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-ten-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="two-ten-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-ten-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="two-ten-two">Regresar</button>
                            </div>
                        </div>
                        <div id="two-ten-four" class="collapse quiz-question" data-bs-parent="#quiz-two-ten">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100">¡Envía tus videos!. Revisa que respondan:</p>
                                <ul>
                                    <li>Cómo se llaman.</li>
                                    <li>Si les gusta su nombre.</li>
                                    <li>Por qué.</li>
                                    <li>Qué significa su nombre.</li>
                                    <li>Por qué se llaman así.</li>
                                    <li>Cuál es la historia de su nombre.</li>
                                    <li>Qué les hace sentir llamarse así.</li>
                                    <li>Cualquier pregunta que pienses que sea pertinente al tema.</li>
                                </ul>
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
                                        data-bs-toggle="collapse" data-bs-target="#two-ten-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-ten-three">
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