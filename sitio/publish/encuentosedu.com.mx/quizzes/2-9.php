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
/* Ajustes para móviles */
@media (max-width: 576px) {
  .laptop-screen {
    top: 5.5%;
    left: 10.5%;
    right: 10.5%;
    bottom: 11%;
  }
  .title {
    display: block;
    width: 100%;
    margin-bottom: 1rem;
  }
  .description {
    padding: 0 15px;
  }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-two-nine">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="two-nine-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-two-nine">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 2: ENSEÑAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#two-nine-two" aria-expanded="false"
                                        aria-controls="two-nine-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="two-nine-two" class="collapse quiz-question" data-bs-parent="#quiz-two-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <!-- Título ajustado para móviles -->
                                <div class="w-100 text-center mb-3">
                                <p class="title h1 display-one letras-quizz">
                                    <span class="fst-italic">Enseñar</span>: La importancia de tu nombre
                                </p>
                                </div>
                                
                                <p class="description text-center mb-0 w-100">Para estas misiones necesitarás:</p>
                                <div class="row w-100">
                                <ul class="description text-start">
                                    <li>Fichas de trabajo por niño</li>
                                    <li>Colores o crayolas</li>
                                    <li>Material de decoración</li>
                                    <li>Pinturas de diferentes colores</li>
                                    <li>Pinceles</li>
                                    <li>2 platos de cartón por niño</li>
                                    <li>1 chinche por niño</li>
                                    <li>Molde de camaleón</li>
                                    <li>Tijeras</li>
                                </ul>
                                </div>
                                <div class="laptop-container" style="max-width:500px;width:100%;margin:0 auto;position:relative;">
                                <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png" class="w-100 h-auto" alt="Marco laptop" style="display:block;">
                                <div class="laptop-screen" style="position:absolute;top:5.8%;left:10.8%;right:10.8%;bottom:11.5%;overflow:hidden;background:#000;">
                                    <img src="<?= $ref_rel; ?>assets/images/fundacion/mural.jpg" style="width:100%;height:100%;object-fit:cover;object-position:center;" alt="Mural">
                                </div>
                                </div>
                                <p class="description mb--20 text-start w-100">Para este reto tendrás que completar dos misiones.</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#two-nine-three" aria-expanded="false" aria-controls="two-nine-three">
                                Continuar
                                </button>
                            </div>
                            </div>

                        <div id="two-nine-three" class="collapse quiz-question" data-bs-parent="#quiz-two-nine">
                            <div class="card-body">
                                <p class="title h1 display-one text-center mb--10 letras-quizz">Misión 1</p>
                                <p class="description mb--20 w-100" style="text-align:justify">Comenzarás
                                    preguntando a tus alumnos ¿saben cuál fue el primer regalo que les dieron sus
                                    papás al nacer?, después de escuchar sus respuestas les presentarás el video:
                                    René Renombra. Al terminar el cuento les mostrarás tu nombre escrito y decorado
                                    en una cartulina para presentarte, diciendo tu nombre y explicando de dónde
                                    viene tu nombre, por qué te pusieron así y cómo te gusta que te digan.</p>
                                <img src="<?= $ref_rel ?>assets/images/fundacion/lectura.jpg" class="w-100 mb--10"
                                    style="height: 340px; object-fit: cover;">
                                <p class="description mb--20 w-100" style="text-align:justify">Como siguiente paso,
                                    cada alumno escribirá o remarcará su nombre dependiendo de la edad, para
                                    decorarlo con el material que tu consideres pertinente, con esto trabajarán la
                                    identificación de las letras, del género al que pertenecen y la pertenencia de
                                    objetos asumiendo la responsabilidad de cuidarlos. </p>
                                <p class="description mb--20 w-100" style="text-align:justify">Una vez decorado su
                                    nombre, lo llevarán como tarea a casa para propiciar un momento de reflexión
                                    familiar como el que tuvo René. Explícales cómo hacerlo y déjalo de tarea.</p>
                                <p class="description mb--20 w-100" style="text-align:justify">Al siguiente día,
                                    cada alumno presentará la tarea al grupo y cerrarás la actividad recapitulando
                                    sobre la importancia de lo que representa un nombre, los apodos y la importancia
                                    de hacer notar cuando nos disgusta cómo nos llaman. Al terminar lo colocarán en
                                    el rincón de las emociones.</p>

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-nine-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="two-nine-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-nine-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="two-nine-two">Regresar</button>
                            </div>
                        </div>
                        <div id="two-nine-four" class="collapse quiz-question" data-bs-parent="#quiz-two-nine">
                            <div class="card-body">
                                <p class="title h1 display-one text-center mb--10 letras-quizz">Misión 2</p>
                                <img src="<?= $ref_rel ?>assets/images/fundacion/camaleon.jpg" class="w-100 mb--10"
                                    style="height: 340px; object-fit: cover;">
                                <p class="description mb--20 w-100" style="text-align:justify">Es momento de
                                    trabajar el valor de la individualidad con tus niños, para ello preséntales el
                                    cuento El camaleón camaleónico, al terminar, analízalo con ellos enfatizando cómo
                                    el camaleón perdía cada vez más su personalidad y la importancia de ser auténtico,
                                    asegúrate de que comprendieron la idea.</p>
                                <p class="description mb--20 w-100" style="text-align:justify">Una vez terminado el
                                    análisis, calca y recorta la imagen del camaleón en uno de los platos y pide que
                                    ellos pinten a su gusto el plato restante, cuando estén listos ambos platos,
                                    únelos por el centro con la chinche y anímalos a que giren el plato superior y
                                    vean cómo van cambiando los colores de sus camaleones. No olvides tomar fotos
                                    como evidencia.</p>
                                <!-- <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p> -->
                            </div>
                            <!-- <div class="card-body d-flex flex-column align-items-center justify-content-center"
                               >
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0"> <strong>¡Compártenos tu actividad!
                                    </strong>Como evidencia sube en un archivo al menos 3 nombres trabajados con tus
                                    alumnos, sus historias y evidencia de cómo trabajaste el cuento "El camaleón".</p>
                                <div class="dropzone dropzone-default dropzone-primary dz-clickable" id="dropzone_entregas">
                                    <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">Arrastra tu documento aquí o da clic para cargarlo.</h3>
                                        <span class="dropzone-msg-desc">Todo tipo de documento</span>
                                    </div>
                                </div>                                
                            </div> -->
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-nine-five" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="two-nine-five">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#two-nine-three" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="two-nine-three">Regresar</button>
                            </div>
                        </div>
                        <div id="two-nine-five" class="collapse quiz-question" data-bs-parent="#quiz-two-nine">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0">Como evidencia sube en un archivo del desarrollo de la actividad que incluyan fotos de:
                                    <ul style="text-align: justify; width: 80%; list-style-position: inside;">
                                        <li>Cuando ven el cuento de René.</li>
                                        <li>Cómo trabajan los nombres.</li>
                                        <li>Al menos 3 nombres terminados.</li>
                                        <li>Al menos 3 historias de los nombres.</li>
                                        <li>Cuando ven el cuento del camaleón.</li>
                                        <li>Al menos 3 de la actividad del camaleón.</li>
                                        <li>Al menos 3 de los camaleones terminados.</li>
                                        <li>Tu rincón de las emociones con los nombres trabajados.</li>
                                        <li>Al menos 3 testimonios sobre lo aprendido y sobre cómo se sintieron con la actividad, pueden ser en dibujo, texto, audio o video, tú decides.</li>
                                </p>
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
                                        data-bs-toggle="collapse" data-bs-target="#two-nine-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="two-nine-four">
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