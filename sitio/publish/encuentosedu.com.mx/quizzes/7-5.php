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
        font-size: 1.8rem;
        line-height: 1.3;
        margin-bottom: 0.5rem !important;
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
    
    #seven-five-two {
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
    .tablet-portrait-container {
        max-height: 500px;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-seven-five">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="seven-five-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-seven-five">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 7: SER
                                    </p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-two" aria-expanded="false"
                                        aria-controls="seven-five-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-two" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <div class="w-100 text-center mb-3">
                                    <p class="title h1 display-one letras-quizz">
                                        <span class="fst-italic">Ser</span> : ¿A qué nivel me vinculo?
                                    </p>
                                </div>
                                <div class="tablet-portrait-container" style="max-width: 400px; width: 100%; margin: 0 auto 20px; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-portrait-white-draw-3.png" class="w-100 h-auto" alt="Marco de tablet portrait" style="display: block;">
                                    <div class="tablet-screen" style="position: absolute; top: 8.7%; left: 10.3%; right: 10.3%; bottom: 9.8%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/ser-afecto-1.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Niveles de vinculación">
                                    </div>
                                </div>

                                <p class="description mb--20 text-justify w-100 px-3">En ésta misión analizaremos la manera en la
                                    que nos vinculamos en nuestras diferentes relaciones. Para ello escribe en cada uno
                                    de los 6 niveles que te presentamos a continuación, con quién o quiénes te vinculas
                                    en cada nivel y cómo es que lo haces.
                                </p>
                                <button class="text-center collapsed btn-quizz mt-3" style="width: 160px;" type="button" data-bs-toggle="collapse" data-bs-target="#seven-five-three" aria-expanded="false" aria-controls="seven-five-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="seven-five-three" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">A&#41; Sentidos</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Este es el nivel más básico, son aquellas personas que necesitas ver para relacionarte con ellas y cuando no las ves, es como si no existiera la relación porque la relación es superficial y no hay vínculo si no están presentes.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.A"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 14%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-four"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-four" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">B&#41; Semejanzas</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Son esas personas con las que te vinculas porque encuentras semejanzas entre ustedes, el parecerse y tener cosas en común hace que exista un vínculo.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 28%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-five"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-five" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">C&#41; Pertenencia</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Tiene que ver con el sentido de pertenencia, muy claro en los niños cuando hablan de su mamá, "Ella es mi mamá", es un nivel más profundo porque los hace pertenecer y no solo encontrar semejanzas entre ustedes.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.C"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 42%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-six"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-six" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">D&#41; Ser significativo</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Son personas significativas en tu vida y procuras hacer todo para que estén bien.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.D"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 57%" aria-valuenow="4" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-five">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-seven"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-seven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-seven" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">E&#41; Amor</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Son personas a quienes les entregas tu amor incondicional, con quienes te muestras vulnerable sin temor.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.E"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 71%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-six">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-eight"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-eight">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-eight" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold w-100 mb-0 text-start">F&#41; Ser conocido</p>
                                <p class="description letras-quizz fw-light w-100 mb-0 text-start">Son las personas con las que te muestras tal como eres y te acepten con defectos y virtudes.
                                </p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.F"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 85%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-nine"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="seven-five-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-nine" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">A continuación entraremos a la
                                    sección de Diario Emocional.</p>
                                <p class="description letras-quizz fw-light text-center">Descarga el PDF "Diario
                                    emocional" e imprímelo para trabajarlo y tenerlo siempre a la mano, o bien, edítalo
                                    desde tu ordenador. Este recurso nos acompañará a lo largo de todo el curso.</p>
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#seven-five-ten" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="seven-five-ten">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#seven-five-eight" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="seven-five-eight">Regresar</button>
                            </div>
                        </div>
                        <div id="seven-five-ten" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body">
                                <p class="title h1 display-one text-center letras-quizz">Diario emocional: ¿cómo te sientes con los vínculos que tienes?
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel; ?>assets/images/quizzes/papeles-afecto.png" class="mb--20"
                                        style="background-size: cover; width:400px" alt="">
                                </div>

                                <p class="description mb--20 text-justify">Retoma el resultado de la actividad anterior "¿A qué nivel me vinculo?" y tómate un momento para reflexionar sobre el nivel de vinculación con el que te relacionas con la mayoría de los roles analizados, ¿te satisface el resultado?, de ser así compártenos ¿cómo es que lograste llegar a éste nivel? y ¿qué beneficios tiene?, de lo contrario, explica ¿a qué nivel te gustaría vincularte con los que te rodean? y ¿qué acciones emprenderás para llegar a ese nivel?</p>
                                <div class="progress mb--60">
                                    <div class="progress-bar border-0" role="progressbar"
                                        style="width: 100%; height: 20px; background-color: #ff44b2" aria-valuenow="100" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <p class="description mb--20 text-justify">En éste momento de introspección te enfocarás en el afecto. Para este reto trabajarás la página 16.</p>

                                <p class="description mb--20 text-start">Una vez que hayas completado la Misión 7, da
                                    click en continuar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#seven-five-eleven" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="seven-five-eleven">Continuar</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#seven-five-nine" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="seven-five-nine">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-five-eleven" class="collapse quiz-question" data-bs-parent="#quiz-seven-five">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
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
                                    <div class="progress-bar bg-warning border-0" role="progressbar"
                                        aria-label="Warning example" style="width: 100%" aria-valuenow="7"
                                        aria-valuemin="0" aria-valuemax="7"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-five-ten" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-five-ten">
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