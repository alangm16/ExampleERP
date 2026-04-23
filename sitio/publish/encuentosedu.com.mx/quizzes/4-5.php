<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-four-five">
                <div class="content px-0">
                    <div class="inner" style="padding: 50px 0">
                        <div id="four-five-one" style="padding: 0px 140px;" class="collapse show"
                            data-bs-parent="#quiz-four-five">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 4: SER
                                    </p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-two" aria-expanded="false"
                                        aria-controls="four-five-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-five-two" class="collapse quiz-question" data-bs-parent="#quiz-four-five" style="padding: 50px 0">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz">Ser : La rueda de PERMA</p>
                                
                                <!-- Contenedor de tablet ajustado para responsive -->
                                <div class="tablet-container" style="max-width: 620px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-landscape-black-realistic-3.png" class="w-100 h-auto" alt="Marco de tablet" style="display: block;">
                                    
                                    <div class="tablet-screen" style="position: absolute; top: 5.5%; left: 6.5%; right: 6.5%; bottom: 11%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/rueda-perma.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Rueda PERMA">
                                    </div>
                                </div>

                                <p class="description mb--20 text-center">¿Hiciste tu rueda PERMA? Si no, es momento de
                                    darte el tiempo de hacerla. Una vez lista, analicemos el resultado a profundidad.
                                </p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#four-five-three" aria-expanded="false" aria-controls="four-five-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="four-five-three" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 text-start">¿Cuáles son las dos áreas en las que necesitas hacer modificaciones para lograr un equilibrio?
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.A"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 25%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="4"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="four-five-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="four-five-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-five-four" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Cómo es que llegaron a un nivel inferior a las demás? </p>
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
                                        data-bs-toggle="collapse" data-bs-target="#four-five-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="four-five-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="four-five-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-five-five" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué acciones emprenderás para modificar esos resultados?</p>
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
                                        data-bs-toggle="collapse" data-bs-target="#four-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="four-five-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="four-five-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="four-five-six" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la
                                    sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario
                                    emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo
                                    desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso.</p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-five-seven" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="four-five-seven">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#four-five-five" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="four-five-five">Regresar</button>
                            </div>
                        </div>
                        <div id="four-five-seven" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario emocional:
                                    Lo positivo de mi día
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel; ?>assets/images/quizzes/papeles-positivo.png" class="mb--20"
                                        style="background-size: cover; width:400px" alt="">
                                </div>

                                <p class="description mb--20 text-center">Ahora, haz un recuento de tu día buscando esos
                                    momentos que te hicieron sentir alegre el día de hoy. Para este reto trabaja las
                                    páginas 10 y 11.</p>
                                <div class="progress mb--60">
                                    <div class="progress-bar" role="progressbar"
                                        style="width: 100%; height: 20px; background-color:#ff4fd0;" aria-valuenow="100"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-center"> Una vez que hayas completado la Misión 4, da
                                    click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#four-five-eight" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="four-five-eight">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#four-five-six" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="four-five-six">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="four-five-eight" class="collapse quiz-question" data-bs-parent="#quiz-four-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0"><strong>¡Compártenos tu progreso!
                                    </strong> Sube en un archivo evidencia de tu rueda de PERMA trabajada y evidencias
                                    de tu actividad con el Diario Emocional. Puedes subir capturas de pantalla o
                                    fotografías de las páginas trabajadas.</p>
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
                                        style="width: 100%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="5"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#four-five-seven"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="four-five-seven">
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
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" style="margin-top: -80px;" v-else>
    <div class="container">
        <div class="mission-container">
            <div class="mission-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>¡Excelente! Has completado esta misión</h1>
            <div class="mission-details">
                <p><strong>Fecha:</strong> {{fecha_entrega}}</p>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center m-3 mt--30" v-if="!aprobada">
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
