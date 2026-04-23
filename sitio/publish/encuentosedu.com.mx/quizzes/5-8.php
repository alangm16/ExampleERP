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
            <div class="accordion" id="quiz-five-eight">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="five-eight-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-five-eight">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 5: ENSEÑAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-eight-two" aria-expanded="false"
                                        aria-controls="five-eight-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-eight-two" class="collapse quiz-question" data-bs-parent="#quiz-five-eight">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                                        class="fst-italic"><span class="fst-italic">Enseñar</span>: ¿Cómo se siente la
                                        tristeza?</p>

                                <p class="description mb-0 text-start w-100">Para este reto necesitarás el siguiente
                                    material:
                                </p>
                                <div class="row w-100 mt-0">
                                    <ul class="description fw-light text-start">
                                        <li>Esponjas pequeñas para pintar</li>
                                        <li>Algodón, pegamento, goteros</li>
                                        <li>Pintura azul</li>
                                        <li>Una hoja de papel con la figura de una nube dibujada al centro por niño</li>
                                        <li>Un recipiente para pintura por niño</li>
                                    </ul>
                                </div>
                                <div class="laptop-container" style="max-width: 500px; width: 100%; margin: 0 auto; position: relative;">
                                        <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png" class="w-100 h-auto" alt="Marco de laptop" style="display: block;">
                                        
                                        <div class="laptop-screen" style="position: absolute; top: 5.8%; left: 10.8%; right: 10.8%; bottom: 11.5%; overflow: hidden;">
                                            <img src="<?= $ref_rel; ?>assets/images/quizzes/la-pequeña-tristeza.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="La pequeña tristeza">
                                        </div>
                                    </div>
                                <p class="description mb--20 w-100" style="text-align: justify;">El malestar que conlleva la tristeza es algo de lo que intentamos proteger a nuestros niños, pero su existencia es una realidad, es por eso que debemos permitir que nuestros niños sientan sus emociones y enseñándoles a afrontarlas con calma entenderán que no durarán para siempre.
                                </p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#five-eight-three" aria-expanded="false" aria-controls="five-eight-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="five-eight-three" class="collapse quiz-question" data-bs-parent="#quiz-five-eight">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">El objetivo de esta misión es hacer que tus alumnos reconozcan la tristeza y que les enseñes cómo esta emoción se siente. Proyéctales el cuento "La pequeña tristeza", después dialoga con ellos sobre la tristeza y cómo nos hace sentir, pregúntales si se han sentido alguna vez como Archivaldo, qué los hizo sentir así y qué los ayudó a dejar de sentir esa tristeza.
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/tristeza-maqueta.jpg" class="h-auto mb--10"
                                        style="width: 300px; object-fit: cover;">
                                </div>
                                <p class="description mb--20 w-100" style="text-align:justify">Cuando todos hayan identificado esa situación que los hizo sentir tristes, explícales que cada uno de ellos dibujará en una nube lo que les hace sentir tristeza y cuando lo hayan hecho, cubrirán esas tristezas con algodón para después, con un gotero con pintura azul que representará sus lágrimas sanadoras, lo pintarán.</p>

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-eight-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="five-eight-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-eight-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="five-eight-two">Regresar</button>
                            </div>
                        </div>
                        <div id="five-eight-four" class="collapse quiz-question" data-bs-parent="#quiz-five-eight">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100" style="text-align:justify" ><strong>¡Compartenos tu actividad! </strong>Sube un archivo que contenga:</p>
                                <ul style="text-align: justify; width: 80%; list-style-position: inside;">
                                    <li>Cuando ven el cuento</li>
                                    <li>Al menos 3 fotografías del desarrollo de tu actividad </li>
                                    <li>El testimonio de al menos 3 de tus alumnos sobre lo aprendido y cómo se sintieron con la actividad, pueden ser en dibujo texto, audio o video</li>
                                    <li>Foto de cómo queda tu rincon de las emociones con el material que agregaste</li>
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
                                        style="width: 100%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="1"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-eight-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="five-eight-three">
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