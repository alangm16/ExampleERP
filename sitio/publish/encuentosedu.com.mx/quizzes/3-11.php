<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-three-eleven">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="three-eleven-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-three-eleven">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 3: LIDERAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#three-eleven-two"
                                        aria-expanded="false" aria-controls="three-eleven-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="three-eleven-two" class="collapse quiz-question" data-bs-parent="#quiz-three-eleven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                                        class="fst-italic">Liderar</span> : El poder de la resiliencia</p>
                                <div class="mb--10"
                                    style="width: 350px; height: 176px; padding: 12px 37px 15px; background-image: url('<?= $ref_rel; ?>assets/images/images2/laptop-white-draw-3.png'); background-size:cover;">
                                    <div class="w-100 h-100"
                                        style="background-image: url('<?= $ref_rel; ?>assets/images/quizzes/flor.jpg'); background-size:cover">
                                    </div>
                                </div>
                                <p class="description text-center mb--20"><strong>La resiliencia</strong> es la
                                    capacidad que tenemos los seres humanos para superar la adversidad, una situación
                                    dramática e incluso nuestros miedos, pero esto tú ya lo sabes, lo que necesitamos
                                    hacer, es que guíes a los demás para que lo sepan y lo apliquen en sí mismos.</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#three-eleven-three" aria-expanded="false"
                                    aria-controls="three-eleven-three" style="width:160px">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="three-eleven-three" class="collapse quiz-question" data-bs-parent="#quiz-three-eleven">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">
                                    Haz un resumen en el que expliques, de forma muy sencilla, qué es el miedo, cuáles son sus diferentes caras 
                                    y cómo influyen la resiliencia y la preocupación en este tema. Además, menciona cómo los 8 atributos de la 
                                    resiliencia pueden ayudarte a enfrentar el miedo. Graba un audio con esta información. ¡No te preocupes! 
                                    Puedes leer tu resumen si lo necesitas.
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/microfono.png" class="w-auto mb--10"
                                        style="object-fit: cover; height:300px">
                                </div>
                                <p class="description mb--20 w-100" style="text-align:justify">
                                    Cuando esté listo, compártelo al menos con 5 personas a través de la red que tú prefieras.
                                </p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#three-eleven-four" aria-expanded="false"
                                    style="width: 180px; height:60px"
                                    aria-controls="three-eleven-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#three-eleven-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="three-eleven-two">Regresar</button>
                            </div>
                        </div>
                        <div id="three-eleven-four" class="collapse quiz-question" data-bs-parent="#quiz-three-eleven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias
                                </p>
                                <p class="description mb--20 text-start mt-0 w-100">
                                    <strong>¡Compártenos tu actividad!</strong> Agrega tu audio a un documento de Word junto con capturas de pantalla que demuestren que lo compartiste con al menos 5 personas. <br>
                                    Revisa que tu audio incluya:
                                </p>
                                <ul class="description fw-light" style="text-align: justify; width: 80%; list-style-position: inside; margin: 0 auto;">
                                    <li>Qué es el miedo</li>
                                    <li>Cuáles son sus diferentes caras</li>
                                    <li>El papel que juega la resiliencia y la preocupación en este tema.</li>
                                    <li>Cómo sus 8 atributos pueden ser de utilidad para enfrentar un miedo.</li><br>
                                </ul>
                                <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                    <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">Arrastra tu audio aquí o da clic para cargarlo.</h3>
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
                                        data-bs-toggle="collapse" data-bs-target="#three-eleven-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="three-eleven-three">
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