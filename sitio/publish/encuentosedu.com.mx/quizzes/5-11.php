<style>
.tablet-portrait-container {
    max-width: 400px;
    margin: 0 auto;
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
}

/* Ajustes para iPhones pequeños */
@media (max-width: 375px) {
    .tablet-screen {
        top: 8.2%;
        left: 9.8%;
        right: 9.8%;
        bottom: 9.2%;
    }
    
    #five-eleven-two {
        padding: 15px 0 !important;
    }
    
    .title {
        font-size: 1.7rem;
        margin-bottom: 0.5rem !important;
    }
    
    .description {
        padding: 0 10px;
        font-size: 0.9rem;
    }
}

/* Ajuste de altura para pantallas muy pequeñas */
@media (max-height: 700px) {
    .tablet-portrait-container {
        max-width: 350px;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-five-eleven">
                <div class="content">
                    <div class="inner" style="padding: 50px 0">
                        <div id="five-eleven-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-five-eleven">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">Módulo 5:
                                        LIDERAR</p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-eleven-two"
                                        aria-expanded="false" aria-controls="five-eleven-two">
                                        Comienza
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-eleven-two" class="collapse quiz-question" data-bs-parent="#quiz-five-eleven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center mb--10 letras-quizz"><span class="fst-italic">Liderar</span> : La importancia de las lágrimas</p>
                                
                                <!-- Contenedor de tablet portrait optimizado -->
                                <div class="tablet-portrait-container" style="max-width: 400px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/tablet-portrait-white-draw-3.png" class="w-100 h-auto" alt="Marco de tablet portrait" style="display: block;">
                                    
                                    <div class="tablet-screen" 
                                        style="position: absolute; top: 8.7%; left: 10.3%; right: 10.3%; bottom: 9.8%; overflow: hidden; background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/salon-manualidad.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" alt="Salón de manualidades">
                                    </div>
                                </div>

                                <p class="description text-center mb--20">Cuántas veces has escuchado a alguien decir
                                    ¡No llores!, o peor aún, ¿cuántas veces lo has dicho tú mism@?. Se nos ha enseñado
                                    que llorar no está bien, que debe evitarse, sin embargo, el llanto nos ayuda en la
                                    regulación emocional, nos sirve para descargar el estrés o la angustia dándonos un
                                    respiro para continuar, te puedes imaginar cuántas personas han sido afectadas por
                                    éste tipo de actitudes. ¡Vamos a averiguarlo!</p>
                                <button class="text-center collapsed btn-quizz" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#five-eleven-three" aria-expanded="false"
                                    aria-controls="five-eleven-three" style="width:160px">
                                    Continuar
                                </button>
                            </div>
                        </div>
                        <div id="five-eleven-three" class="collapse quiz-question" data-bs-parent="#quiz-five-eleven">
                            <div class="card-body">
                                <p class="description mb--20 w-100" style="text-align:justify">Crea un cartel con la
                                    frase "Se vale llorar", después investiga al menos 10 beneficios sobre el llanto en
                                    nuestro organismo y escríbelos en notas adhesivas, pégalas alredededor de tu frase
                                    principal y cuando esté listo pégalo en un lugar transitado y pregunta a quien lo
                                    observe cuándo fue la última vez que lloró e invítalo a que tome un nota. Si lo
                                    deseas, puedes hacer tu cartel digital y compartirlo en línea.</p>
                                <!-- <div class="d-flex justify-content-center"> -->
                                    <img src="<?= $ref_rel ?>assets/images/quizzes/cartel-nube.jpg"
                                        class="img-fluid mb--10" style="object-fit: cover;">
                                <!-- </div> -->
                            </div>
                            <div class="d-flex justify-content-center m-3 mt--30">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-eleven-four" aria-expanded="false"
                                    style="width: 180px; height:60px"
                                    aria-controls="five-eleven-four">Continuar</button>
                            </div>
                            <div class="d-flex justify-content-center m-3">
                                <button type="button" class="btn-green" data-bs-toggle="collapse"
                                    data-bs-target="#five-eleven-two" aria-expanded="false"
                                    style="width: 180px; height:60px; background-color:white; color:#77bd43"
                                    aria-controls="five-eleven-two">Regresar</button>
                            </div>
                        </div>
                        <div id="five-eleven-four" class="collapse quiz-question" data-bs-parent="#quiz-five-eleven">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="description text-start fst-italic mb-0 w-100 fw-bold" style="color:#f89d35">
                                    *Evidencias</p>
                                <p class="description mb--20 text-start mt-0 w-100"><strong>¡Compártenos tu actividad!
                                    </strong>Sube fotografías de tu cartel con las 10 frases redactadas y cómo lo compartiste, ya sea física o digitalmente.</p>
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
                                        style="width: 100%" aria-valuenow="6" aria-valuemin="0" aria-valuemax="6"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-eleven-three"
                                        aria-expanded="false" style="width: 40px; height:40px"
                                        aria-controls="five-eleven-three">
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