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
    
    .description, .description li {
        font-size: 0.95rem;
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
    
    #seven-eight-two {
        padding: 15px 0 !important;
    }
    
    .title {
        font-size: 1.6rem;
    }
    
    .description, .description li {
        font-size: 0.9rem;
    }
    
    .btn-quizz {
        padding: 8px 16px;
        font-size: 0.9rem;
    }
}

/* Ajuste de padding para la lista */
.row.w-100.mt-0.px-3 {
    padding-left: 1.5rem;
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-seven-eight">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="seven-eight-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-seven-eight">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center text-uppercase fst-italic letras-quizz">Módulo 7: ENSEÑAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#seven-eight-two" aria-expanded="false"
                                        aria-controls="seven-eight-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="seven-eight-two" class="collapse quiz-question" data-bs-parent="#quiz-seven-eight">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <!-- Título mejor estructurado -->
                                <div class="w-100 text-center mb-3">
                                    <p class="title h1 display-one letras-quizz">
                                        <span class="fst-italic">Enseñar</span>: Soy único y especial
                                    </p>
                                </div>
                                
                                <!-- Contenedor de tablet portrait optimizado -->
                                <div class="tablet-portrait-container" style="max-width: 400px; width: 100%; margin: 0 auto 20px; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-portrait-white-draw-3.png" class="w-100 h-auto" alt="Marco de tablet portrait" style="display: block;">
                                    
                                    <div class="tablet-screen" style="position: absolute; top: 8.7%; left: 10.3%; right: 10.3%; bottom: 9.8%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/enseñar-afecto-1.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Soy único y especial">
                                    </div>
                                </div>

                                <p class="description mb-0 text-start w-100 px-3"><strong>Material:</strong></p>
                                <div class="row w-100 mt-0 px-3">
                                    <ul class="description fw-light text-start">
                                        <li>Mariposas de papel periódico</li>
                                        <li>Colores</li>
                                        <li>Papalotes</li>
                                    </ul>
                                </div>
                                
                                <button class="text-center collapsed btn-quizz mt-3" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#seven-eight-three" aria-expanded="false"
                                    aria-controls="seven-eight-three">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="seven-eight-three" class="collapse quiz-question" data-bs-parent="#quiz-seven-eight">
                            <div class="card-body">
                                <p class="description mb--20 w-100 text-justify">Reproduce el cuento "Orejas de mariposa" para tus alumnos, al terminar, guíalos a identificar esas características que los hacen únicos y especiales, si reconoces en ellos timidez por algo que ellos mismos consideran un defecto, dale un twist y muéstrales que es una virtud.
                                </p>
                                <div class="d-flex justify-content-center">
                                    <img src="<?= $ref_rel; ?>assets/images/quizzes/enseñar-afecto-2.jpg" class="mb--20"
                                        style="background-size: cover; width:400px" alt="">
                                </div>
                                <p class="description mb--20 w-100 text-justify">Cuando todos se sepan especiales, entrega una mariposa a cada uno y pide que dibuje o escriban lo que les gusta de ellos y qué los hace ser especiales y diferentes a los demás; después recoléctalas todas y lee en voz alta cada una de ellas para reforzar en ellos su sentimiento de identidad; para concluir, pega esas mariposas en un papalote que volará tan alto como ellos con una buena autoestima.</p>
                                <p class="description mb--20 w-100 text-justify">Al terminar la actividad agrega el papalote con las mariposas a tu Rincón de las emociones para que cuando lo vean, tus alumnos recuerden lo especiales que son.</p>

                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#seven-eight-four" aria-expanded="false"
                                    style="width: 180px; height:60px" aria-controls="seven-eight-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#seven-eight-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="seven-eight-two">Regresar</button>
                            </div>
                        </div>
                        <div id="seven-eight-four" class="collapse quiz-question" data-bs-parent="#quiz-seven-eight">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100" style="text-align:justify"><strong>¡Compártenos tu actividad! </strong>Envía un archivo con:</p>
                                <ul style="text-align: justify; width: 80%; list-style-position: inside;">
                                    <li>Cuando ven el cuento</li>
                                    <li>Al menos 5 fotografías del desarrollo de tu actividad: cuando hacen sus mariposas, cuando das lectura a sus características, cuando hacen el papalote, cuando pegan sus mariposas y cuando vuelan su papalote</li>
                                    <li>Al menos 3 testimonios de tus alumnos sobre lo aprendido y cómo se sintieron con las actividades, pueden ser dibujos, textos, audio o video, lo que tu decidas</li>
                                    <li>Foto de tu rincón de las emociones con el papalote y las mariposas</li>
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
                                        data-bs-toggle="collapse" data-bs-target="#seven-eight-three" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="seven-eight-three">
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