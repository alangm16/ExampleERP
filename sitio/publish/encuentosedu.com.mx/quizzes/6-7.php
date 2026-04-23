<style>
.tablet-landscape-container {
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

/* Ajustes para móviles */
@media (max-width: 767px) {
    .tablet-landscape-container {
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
        font-size: 1.7rem;
        margin-bottom: 0.5rem !important;
    }
    
    .description, .description li {
        font-size: 0.95rem;
    }
}

/* Ajustes para iPhones pequeños */
@media (max-width: 375px) {
    .tablet-screen {
        top: 6%;
        left: 6.8%;
        right: 6.8%;
        bottom: 10%;
    }
    
    #six-seven-two {
        padding: 15px 10px !important;
    }
    
    .title {
        font-size: 1.5rem;
    }
    
    .description, .description li {
        font-size: 0.9rem;
        padding-left: 15px;
    }
    
    .btn-quizz {
        padding: 8px 16px;
        font-size: 0.9rem;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-six-seven">
                <div class="content px-0">
                    <div class="inner" style="padding: 50px 0">
                        <div id="six-seven-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-six-seven">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 6: ENSEÑAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#six-seven-two" aria-expanded="false"
                                        aria-controls="six-seven-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="six-seven-two" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz">
                                    <span class="fst-italic">Enseñar</span>: Convirtiendo el enojo en arte
                                </p>

                                <p class="description mb-0 text-start w-100">Material:</p>
                                <div class="row w-100 mt-0">
                                    <ul class="description fw-light text-start">
                                        <li>Almohadas y cojines de diferentes formas y tamaños</li>
                                        <li>Revistas y periódicos</li>
                                        <li>Cartulina negra (una por equipo)</li>
                                        <li>Gises de colores</li>
                                    </ul>
                                </div>
                                <div class="tablet-landscape-container" style="max-width: 600px; width: 100%; margin: 20px auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-landscape-white-realistic-3.png" 
                                        class="w-100 h-auto" 
                                        alt="Marco de tablet landscape" 
                                        style="display: block;">
                                    
                                    <div class="tablet-screen" 
                                        style="position: absolute; 
                                                top: 6.5%; 
                                                left: 7.2%; 
                                                right: 7.2%; 
                                                bottom: 10.5%; 
                                                overflow: hidden;
                                                background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/enojo-arte-1.jpg" 
                                            style="width: 100%; 
                                                    height: 100%; 
                                                    object-fit: cover; 
                                                    object-position: center;" 
                                            alt="Convirtiendo el enojo en arte">
                                    </div>
                                </div>
                                <p class="description mb--20 w-100" style="text-align: justify;">Las rabietas son un
                                    comportamiento natural en el desarrollo y suceden porque el niño está en proceso de
                                    madurez emocional, si les enseñamos a canalizar esa emoción, aprenderán a tolerar la
                                    frustración transformando su energía negativa en positiva.</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#six-seven-three" aria-expanded="false"
                                    aria-controls="six-seven-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="six-seven-three" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">En esta misión buscamos
                                    que les brindes a tus alumnos estrategias para manejar su enojo de forma
                                    constructiva, permitiendo sentir la emoción y dejarla fluir sin lastimarse ni
                                    lastimar a nadie más.
                                </p>
                                <p class="description mb--20 w-100" style="text-align:justify">Cuéntales la historia de
                                    Simón, háblales del enojo, cuestiónalos sobre qué les hace sentir y qué hacen cuando
                                    se sienten así, enfatiza la manera en la que sacan su enojo y cómo hacen sentir a
                                    quienes los rodean para dar pie a las 3 estrategias que les enseñarás. </p>
                                <p class="description mb--20 w-100" style="text-align:justify:">Antes de iniciar cada estrategia, haz que tus alumnos evoquen aquello que los hace enojar, una vez que lo tengan en mente, pon manos a la obra.</p>

                                <img src="<?= $ref_rel ?>assets/images/quizzes/enojo-arte-2.jpg"
                                    class="img-fluid mb--10" style="object-fit: cover;">

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-seven-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="six-seven-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#six-seven-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="six-seven-two">Regresar</button>
                            </div>
                        </div>
                        <div id="six-seven-four" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                                        class="fst-italic">Estrategia no. 1: Golpeando cojines. </p>

                                <p style="font-size: 2.5rem;" class="description mb-0 text-center w-100">Reparte cojines
                                    o almohadas para que los niños los golpeen para liberarse de su enojo.
                                </p>
                                <button class="text-center collapsed btn-quizz m-4" type="button"
                                    data-bs-toggle="collapse" style="width: 140px;" data-bs-target="#six-seven-five"
                                    aria-expanded="false" aria-controls="six-seven-five">
                                    Continuar
                                </button>
                                <button class="text-center collapsed btn-quizz m-4" type="button"
                                    style="background-color: white; color:#f89d35; border: 2px solid #f89d35; width: 140px;"
                                    data-bs-toggle="collapse" data-bs-target="#six-seven-three" aria-expanded="false"
                                    aria-controls="six-seven-three">
                                    Regresar
                                </button>
                            </div>
                        </div>
                        <div id="six-seven-five" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                                        class="fst-italic">Estrategia no. 2: Estrujando y rompiendo.</p>

                                <p style="font-size: 2.5rem;" class="description mb-0 text-center w-100">Dales papel de
                                    periódico o revistas que ya no usen e invítalos a estrujarlo y romperlo tantas veces
                                    como les sea posible hasta que su enojo haya disminuido.
                                </p>
                                <button class="text-center collapsed btn-quizz m-4" type="button" style="width: 140px;"
                                    data-bs-toggle="collapse" data-bs-target="#six-seven-six" aria-expanded="false"
                                    aria-controls="six-seven-six">
                                    Continuar
                                </button>
                                <button class="text-center collapsed btn-quizz m-4" type="button"
                                    style="background-color: white; color:#f89d35; border: 2px solid #f89d35; width: 140px"
                                    data-bs-toggle="collapse" data-bs-target="#six-seven-four" aria-expanded="false"
                                    aria-controls="six-seven-four">
                                    Regresar
                                </button>
                            </div>
                        </div>
                        <div id="six-seven-six" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span
                                        class="fst-italic">Estrategia no. 3: Descargando el enojo en papel.</p>

                                <p class="description mb--20 w-100" style="text-align:justify">Dales una cartulina negra
                                    y gises por equipos, y dales un momento para que hagan tantos rayones como puedan
                                    usando todas sus fuerzas en los trazos. Cuando hayan terminado, deja las cartulinas
                                    en el Rincón de las emociones junto con cartulinas nuevas, hojas de periódico y todo
                                    el material para que los niños sepan que cada vez que el enojo se apodere de ellos,
                                    pueden recurrir a éstas estrategias.
                                </p>
                                <p class="description mb--20 w-100" style="text-align:justify">Recuerda después de
                                    realizar cada estrategia, la importancia de respirar, porque no se puede respirar
                                    con calma y estar enojado a la vez.
                                </p>
                                <button class="text-center collapsed btn-quizz m-4" type="button"
                                    data-bs-toggle="collapse" style="width: 140px;" data-bs-target="#six-seven-seven"
                                    aria-expanded="false" aria-controls="six-seven-seven">
                                    Continuar
                                </button>
                                <button class="text-center collapsed btn-quizz m-4" type="button"
                                    style="background-color: white; color:#f89d35; border: 2px solid #f89d35; width: 140px"
                                    data-bs-toggle="collapse" data-bs-target="#six-seven-five" aria-expanded="false"
                                    aria-controls="six-seven-five">
                                    Regresar
                                </button>
                            </div>
                        </div>
                        <div id="six-seven-seven" class="collapse quiz-question" data-bs-parent="#quiz-six-seven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100" style="text-align:justify">Como evidencia envía en un solo archivo:</p>
                                <ul style="text-align: justify; width: 80%; list-style-position: inside;">
                                    <li>Cuando ven el cuento</li>
                                    <li>Al menos 3 fotografías del desarrollo de cada estrategia</li>
                                    <li>Al menos 3 testimonios de tus alumnos sobre lo aprendido y cómo se sintieron con las actividades, pueden ser dibujos, textos, audio o video, lo que tu decidas</li>
                                    <li>Foto de cómo quedó tu rincón de las emociones con el material que agregaste</li>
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
                                        data-bs-toggle="collapse" data-bs-target="#six-seven-six" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="six-seven-six">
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