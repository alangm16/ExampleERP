<div class="rbt-lesson-rightsidebar  h-100" style="overflow-y: auto;" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz d-flex align-items-center">
            <div class="accordion" id="quiz-one-four">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="one-four-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-one-four">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">
                                        Módulo 1: SER</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-two" aria-expanded="false"
                                        aria-controls="one-four-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-two" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body rbt-banner-5 d-flex flex-column justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span
                                        class="fst-italic">Ser</span> : ¿Cuál es la emoción que más utilizas?</p>

                                <div class="d-flex justify-content-center w-100">
                                    <div class="mb--10"
                                        style="width: 500px; height: 251px; padding: 16px 54px 23px 55px; background-image: url('<?= $ref_rel; ?>assets/images/quizzes/laptop-caras.png'); background-size:contain;">
                                    <!--    <div id="w-100" class="w-100 h-100"
                                            style="background-image: url('<?= $ref_rel; ?>assets/images/quizzes/caras.png'); background-size:cover">
                                        </div> -->
                                    </div>

                                </div>
                                <p class="description mb--20 text-center">¿Ya decidiste con qué quieres empezar
                                    a trabajar? Después de observar el video "¿Qué es MATEA?" ¿Estás list@ para
                                    poner manos a la obra?. ¡Comencemos!</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#one-four-three" aria-expanded="false"
                                    aria-controls="one-four-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="one-four-three" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold">Analiza detenidamente el listado de
                                    emociones que te presentamos y reordénalas según la intensidad y facilidad
                                    con la que te permites sentirlas, iniciando por la más frecuente y dejando
                                    la menos frecuente al final. Para esto sólo tienes que arrastrarlas con tu
                                    mouse.
                                </p>
                                <div class="sortable-list">
                                    <ul id="sortable">
                                        <li class="sort-list-items text-muted" data-value="1"><i class="fa-solid fa-grip"></i>
                                            Miedo</li>
                                        <li class="sort-list-items text-muted" data-value="2"><i class="fa-solid fa-grip"></i>
                                            Tristeza</li>
                                        <li class="sort-list-items text-muted" data-value="3"><i class="fa-solid fa-grip"></i>
                                            Alegría</li>
                                        <li class="sort-list-items text-muted" data-value="4"><i class="fa-solid fa-grip"></i>
                                            Afecto</li>
                                        <li class="sort-list-items text-muted" data-value="5"><i class="fa-solid fa-grip"></i>
                                            Enojo</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 11%" aria-valuenow="1" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-four">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-four" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold">¿Qué significa que hayas puesto esa emoción al final de la lista?</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.B"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 22%" aria-valuenow="2" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-three">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-five">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-five" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold"> ¿Qué situación por la que has pasado pone en evidencia ésta emoción?.</p>
                                <p class="description letras-quizz fw-bold" style="color: ">Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.C"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 33%" aria-valuenow="3" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-four" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-four">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-six">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-six" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bold"> Con lo que ahora ya sabes sobre las emociones y su origen ¿Habrías actuado de la misma manera ante aquella situación? De no ser así, ¿Qué hubieras hecho diferente?.</p>
                                <p class="description letras-quizz fw-bold" >Profundiza en tu respuesta.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.D"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 44%" aria-valuenow="4" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-five" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-five">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-seven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-seven" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz fw-bolder" style="font-size: 3rem;">Como siguiente paso vamos a identificar qué sucede cuando pasas por situaciones que implican esa emoción que menos trabajas según los 5 pasos para la salud mental: expresar, nombrar, sentir, mezclar y reflexionar.</p>
                                <div class="d-flex justify-content-center m-3 mt--30">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#one-four-eight" aria-expanded="false"
                                        style="width: 180px; height:60px"
                                        aria-controls="one-four-eight">Siguiente</button>
                                </div>
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn-green" data-bs-toggle="collapse"
                                        data-bs-target="#one-four-six" aria-expanded="false"
                                        style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                        aria-controls="one-four-six">Regresar</button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-eight" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">Expresar: ¿Tienes un espacio seguro para expresar tus emociones?</p>
                                <p class="description letras-quizz fw-bold text-start">Explica si lo tienes o no y detalla qué espacio es y por qué lo consideras seguro.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.E"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 55%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-seven" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-seven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-nine" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-nine">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-nine" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">Nombrar: ¿Conoces las diferentes caras de tus emociones?</p>
                                <p class="description letras-quizz fw-bold text-start">Explica cuáles son.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.F"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 66%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-eight" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-eight">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-ten" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-ten">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-ten" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">Sentir: ¿Te das permiso de sentir tus emociones?</p>
                                <p class="description letras-quizz fw-bold text-start">Explica si lo haces o no, por qué y compártenos un ejemplo de ello.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.G"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 77%" aria-valuenow="7" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-nine" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-nine">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-eleven"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="one-four-eleven">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-eleven" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">Mezclar: ¿Logras mezclar las
                                    emociones para llegar a un equilibrio?</p>
                                <p class="description letras-quizz fw-bold text-start">Explica si lo logras o no, por
                                    qué y compártenos un ejemplo de ello.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.H"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 88%" aria-valuenow="8" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-ten" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="one-four-ten">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-twelve"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="one-four-twelve">
                                        <i class="feather-arrow-right fw-bold"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="one-four-twelve" class="collapse quiz-question" data-bs-parent="#quiz-one-four">
                            <div class="card-body">
                                <p class="description letras-quizz text-start fw-bold">Reflexionar: ¿Te das el tiempo de analizar tus
                                    reacciones para hacer las modificaciones necesarias?</p>
                                <p class="description letras-quizz fw-bold text-start">Explica si lo haces o no, por qué
                                    y compártenos un ejemplo de ello.</p>
                                <textarea class="form-control" aria-label="With textarea" placeholder="Responde aquí"
                                    style="height: 200px; border: 1px solid black; font-size: 1.5rem;" v-model="respuestas.I"></textarea>
                            </div>
                            <div class="progress-section ">
                                <div class="progress">
                                    <div class="progress-bar bg-warning" role="progressbar" aria-label="Warning example"
                                        style="width: 99%" aria-valuenow="9" aria-valuemin="0" aria-valuemax="9"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#one-four-eleven"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="one-four-eleven">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button type="button" style="width: 140px; height:40px" @click="enviarTarea()"
                                        class="text-center collapsed btn-quizz m-4">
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
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () 
    {
        new Sortable(document.getElementById('sortable'), 
        {
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            forceFallback: false,
            onEnd: function (evt) 
            {
                const orden = Array.from(document.querySelectorAll('#sortable li'))
                    .map((item) => item.getAttribute('data-value'));
                localStorage.setItem('orden_respuestas', JSON.stringify(orden)); 
            }
        });
    });
</script>