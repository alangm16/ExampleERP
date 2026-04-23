<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-eight-one">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="eight-one-one" class="collapse show quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Encuesta de salida</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-two" aria-expanded="false" aria-controls="eight-one-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="eight-one-two" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span class="fst-italic">Completaste el curso, ¡felicidades!</p>
                                <img src="<?= $ref_rel; ?>assets/images/images2/smartphone-landscape-white-realistic-3.png" style="background-image: url('<?= $ref_rel; ?>assets/images/bg/quiz2bg.jpg');" class="mb--20 image-start" alt="">
                                <p class="description mb--20 text-center">Queremos asegurarnos de que tu experiencia haya sido lo más enriquecedora posible y saber 
                                qué áreas podemos mejorar. Te invitamos a responder esta breve encuesta de salida para 
                                ayudarnos a ofrecerte un mejor servicio en el futuro.
                                <br>

                                ¡Tu feedback es clave para seguir mejorando!</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-four" aria-expanded="false" aria-controls="eight-one-four">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="eight-one-four" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Cómo calificarías la estructura general del curso?</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacion" id="muyBuena" value="Muy buena" v-model="respuestas.A">
                                    <label class="form-check-label" for="muyBuena">
                                        Muy buena
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacion" id="buena" value="Buena" v-model="respuestas.A">
                                    <label class="form-check-label" for="buena">
                                        Buena
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacion" id="aceptable" value="Aceptable" v-model="respuestas.A">
                                    <label class="form-check-label" for="aceptable">
                                        Aceptable
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacion" id="regular" value="Regular" v-model="respuestas.A">
                                    <label class="form-check-label" for="regular">
                                        Regular
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacion" id="mala" value="Mala" v-model="respuestas.A">
                                    <label class="form-check-label" for="mala">
                                        Mala
                                    </label>
                                </div>
                            </div>

                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 16%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-two" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-five" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="eight-one-five" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Consideras que el contenido del curso fue relevante para tu práctica docente?</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="relevancia" id="totalmenteDeAcuerdo" value="Totalmente de acuerdo" v-model="respuestas.B">
                                    <label class="form-check-label" for="totalmenteDeAcuerdo">
                                        Totalmente de acuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="relevancia" id="deAcuerdo" value="De acuerdo" v-model="respuestas.B">
                                    <label class="form-check-label" for="deAcuerdo">
                                        De acuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="relevancia" id="niDeAcuerdoNiEnDesacuerdo" value="Ni de acuerdo ni en desacuerdo" v-model="respuestas.B">
                                    <label class="form-check-label" for="niDeAcuerdoNiEnDesacuerdo">
                                        Ni de acuerdo ni en desacuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="relevancia" id="enDesacuerdo" value="En desacuerdo" v-model="respuestas.B">
                                    <label class="form-check-label" for="enDesacuerdo">
                                        En desacuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="relevancia" id="totalmenteEnDesacuerdo" value="Totalmente en desacuerdo" v-model="respuestas.B">
                                    <label class="form-check-label" for="totalmenteEnDesacuerdo">
                                        Totalmente en desacuerdo
                                    </label>
                                </div>
                            </div>

                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 10%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-four" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-six" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="eight-one-six" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿El curso logró cubrir las expectativas que tenías sobre el desarrollo emocional como herramienta pedagógica?</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expectativas" id="totalmenteDeAcuerdo1" value="Totalmente de acuerdo" v-model="respuestas.C">
                                    <label class="form-check-label" for="totalmenteDeAcuerdo1">
                                        Totalmente de acuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expectativas" id="deAcuerdo1" value="De acuerdo" v-model="respuestas.C">
                                    <label class="form-check-label" for="deAcuerdo1">
                                        De acuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expectativas" id="niDeAcuerdoNiEnDesacuerdo1" value="Ni de acuerdo ni en desacuerdo" v-model="respuestas.C">
                                    <label class="form-check-label" for="niDeAcuerdoNiEnDesacuerdo1">
                                        Ni de acuerdo ni en desacuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expectativas" id="enDesacuerdo1" value="En desacuerdo" v-model="respuestas.C">
                                    <label class="form-check-label" for="enDesacuerdo1">
                                        En desacuerdo
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expectativas" id="totalmenteEnDesacuerdo1" value="Totalmente en desacuerdo" v-model="respuestas.C">
                                    <label class="form-check-label" for="totalmenteEnDesacuerdo1">
                                        Totalmente en desacuerdo
                                    </label>
                                </div>
                            </div>

                            <div class="progress-section">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 20%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-five" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-five">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-seven" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="eight-one-seven" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bolder">¿Se modificó tu capacidad de reconocer y regular tus emociones? Sí / No Ejemplifica</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.D"></textarea>
                                <div class="progress-section">
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 30%" aria-valuenow="4" aria-valuemin="0" aria-valuemax="6"></div>
                                    </div>
                                    <div class="d-flex justify-content-center align-content-center m-4">
                                        <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-six" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-six">
                                            <i class="feather-arrow-left fw-bold"></i>
                                        </button>
                                        <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-eight" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-eight">
                                            <i class="feather-arrow-right fw-bold"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-eight" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Se modificó la manera en la que expresas tus emociones? Sí / No Ejemplifica</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.E"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 40%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-seven" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-nine" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-nine" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Puedes compartir un ejemplo concreto de cómo la gestión emocional ha mejorado la 
                                interacción con tus estudiantes?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.F"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 50%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-eight" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-ten" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-ten" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué resultados has observado en tus alumnos desde que aplicaste las estrategias 
                                emocionales del curso?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.G"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 60%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-nine" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-eleven" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-eleven" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué aspectos del curso consideras que podrían mejorarse?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.H"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 70%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-ten" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-twelve" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-twelve" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Hay algún tema que te gustaría que se profundizara más en futuros cursos?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.I"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 80%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-eleven" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-thirteen" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="eight-one-thirteen" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">En una escala del 1 al 5, ¿cómo calificarías el curso en general?</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacionGeneral" id="uno" value="1 - Muy deficiente" v-model="respuestas.J">
                                    <label class="form-check-label" for="uno">
                                        1 - Muy deficiente
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacionGeneral" id="dos" value="2 - Deficiente" v-model="respuestas.J">
                                    <label class="form-check-label" for="dos">
                                        2 - Deficiente
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacionGeneral" id="tres" value="3 - Aceptable" v-model="respuestas.J">
                                    <label class="form-check-label" for="tres">
                                        3 - Aceptable
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacionGeneral" id="cuatro" value="4 - Bueno" v-model="respuestas.J">
                                    <label class="form-check-label" for="cuatro">
                                        4 - Bueno
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="calificacionGeneral" id="cinco" value="5 - Excelente" v-model="respuestas.J">
                                    <label class="form-check-label" for="cinco">
                                        5 - Excelente
                                    </label>
                                </div>
                            </div>

                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 90%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-twelve" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-fourteen" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
               
                        <div id="eight-one-fourteen" class="collapse quiz-question" data-bs-parent="#quiz-eight-one">
                            
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">¿Qué te entusiasma de este curso y por qué lo recomendarías a otros?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí" style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.K"></textarea>
                            </div>
                              

                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example" style="width: 100%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button" data-bs-toggle="collapse" data-bs-target="#eight-one-thirteen" aria-expanded="false" style="width: 40px; height:40px" aria-controls="eight-one-ten">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button" @click="enviarTarea()" style="width: 140px; height:40px">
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