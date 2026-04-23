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

/* Ajustes específicos para iPhone */
@media (max-width: 767px) {
    .laptop-container {
        max-width: 100%;
        padding: 0 15px;
    }
    
    .laptop-screen {
        top: 5.5%;
        left: 10.5%;
        right: 10.5%;
        bottom: 11%;
    }
}

/* Ajustes extra para iPhones pequeños */
@media (max-width: 375px) {
    .laptop-screen {
        top: 5.2%;
        left: 10.2%;
        right: 10.2%;
        bottom: 10.8%;
    }
    
    #five-six-two {
        padding: 20px 0 !important;
    }
    
    .title {
        font-size: 1.8rem;
    }
    
    .description {
        padding: 0 15px;
        font-size: 0.95rem;
    }
}
</style>
<div class="rbt-lesson-rightsidebar overflow-hidden h-100" v-if="show_quizz">
    <div
        class="rbt-dashboard-table table-responsive mobile-table-750 mt--30 overflow-hidden d-flex align-content-center justify-content-center h-100 mb--80">
        <div class="rbt-single-quiz w-100">
            <div class="accordion" id="quiz-five-six">
                <div class="content">
                    <div class="inner" style=" max-height: 93vh; overflow-y: auto;">
                        <div id="five-six-one" class="collapse show quiz-question"
                            data-bs-parent="#quiz-five-six">
                            <div
                                class="card-body rbt-banner-5 d-flex flex-column justify-content-center align-content-center">
                                <div class="row">
                                    <p class="title h1 display-one text-center fst-italic text-uppercase letras-quizz">
                                        Módulo 5: Las caras de la tristeza
                                    </p>
                                </div>
                                <div class="row">
                                    <button class="text-center collapsed btn-quizz" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-two" aria-expanded="false"
                                        aria-controls="five-six-two">
                                        Comenzar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="five-six-two" class="collapse quiz-question" data-bs-parent="#quiz-five-six">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <p class="title h1 display-one text-center letras-quizz"><span class="fst-italic">Instrucciones</span></p>
                                <!-- Contenedor de laptop optimizado para responsive -->
                                <!-- <div class="laptop-container" style="max-width: 500px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png"
                                        class="w-100 h-auto"
                                        alt="Marco de laptop"
                                        style="display: block;">
                                    <div class="laptop-screen" 
                                        style="position: absolute; 
                                                top: 5.8%; 
                                                left: 10.8%; 
                                                right: 10.8%; 
                                                bottom: 11.5%; 
                                                overflow: hidden;
                                                background-color: #000;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/tristeza-dibujo.jpg" 
                                            style="width: 100%; 
                                                    height: 100%; 
                                                    object-fit: cover; 
                                                    object-position: center;" 
                                            alt="Dibujo de tristeza">
                                    </div>
                                </div> -->
                                <!-- Contenedor de la laptop con el mismo estilo que el ejemplo funcional -->
                                <div class="laptop-container" style="max-width: 500px; width: 100%; margin: 0 auto; position: relative;">
                                    <img src="<?= $ref_rel; ?>assets/images/images2/laptop-black-realistic-3.png" class="w-100 h-auto" alt="Marco de laptop" style="display: block;">
                                    <div class="laptop-screen" style="position: absolute; top: 5.8%; left: 10.8%; right: 10.8%; bottom: 11.5%; overflow: hidden;">
                                        <img src="<?= $ref_rel; ?>assets/images/quizzes/tristeza-dibujo.jpg" style="width: 100%; height: 100%; object-fit: cover; object-position: center 16%;" alt="Las caras de la tristeza">
                                    </div>
                                </div>

                                <p class="description mb--20 text-center">Identifica y escribe la emoción que creas que
                                    está sintiendo la persona de cada imagen. Recuerda que la tristeza tiene muchas
                                    caras, puedes usar el banco de palabras que te presentamos.
                                </p>
                                <button class="text-center collapsed btn-quizz" style="width: 160px;" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#five-six-seven" aria-expanded="false"
                                    aria-controls="five-six-seven">
                                    Continuar
                                </button>
                            </div>
                        </div>

                        <div id="five-six-seven" class="collapse " data-bs-parent="#quiz-five-six">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center"
                                style="padding: 0px 0px;">
                                <div>
                                    <div class="container4">
                                        <div class="drop-zones" id="drop-zones">
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="
                                        <?= $ref_rel; ?>assets/images/quizz/1.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop1" @drop="onDrop('A')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="
                                            <?= $ref_rel; ?>assets/images/quizz/2.1.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop2" @drop="onDrop('B')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="
                                            <?= $ref_rel; ?>assets/images/quizz/3.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop3" @drop="onDrop('C')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/4.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop4" @drop="onDrop('D')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/5.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop5" @drop="onDrop('E')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/6.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop6" @drop="onDrop('F')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/7.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop7" @drop="onDrop('G')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/8.1.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop8" @drop="onDrop('H')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/9.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop9" @drop="onDrop('I')" @dragover.prevent>
                                                </div>
                                            </div>
                                            <div id="drop-zone" class="drop-zone">
                                                <div>
                                                    <img src="<?= $ref_rel; ?>assets/images/quizz/10.png" alt="Imagen 1"
                                                        style="width: 100%; height: 100%;">
                                                </div>
                                                <div class="drop-area" id="drop10" @drop="onDrop('J')"
                                                    @dragover.prevent></div>
                                            </div>
                                        </div>
                                        <!-- Contenedor de palabras -->
                                        <div class="return-zone return-area word-bank" id="return-zone">
                                            <p id="textreturn" class="textreturn">Banco de </br>palabras</p>
                                            <div class="word" id="desesperacion" value="desesperacion" draggable="true"
                                                @dragstart="onDragStart('Desesperación')">Desesperación</div>
                                            <div class="word" id="desesperanza" draggable="true"
                                                @dragstart="onDragStart('Desesperanza')">Desesperanza</div>
                                            <div class="word" id="resignacion" draggable="true"
                                                @dragstart="onDragStart('Resignacion')">Resignación</div>
                                            <div class="word" id="preocupacion" draggable="true"
                                                @dragstart="onDragStart('Preocupación')">Preocupación</div>
                                            <div class="word" id="desolacion" draggable="true"
                                                @dragstart="onDragStart('Desolación')">Desolación</div>
                                            <div class="word" id="desanimo" draggable="true"
                                                @dragstart="onDragStart('Desánimo')">Desánimo</div>
                                            <div class="word" id="miseria" draggable="true"
                                                @dragstart="onDragStart('Miseria')">Miseria</div>
                                            <div class="word" id="impotencia" draggable="true"
                                                @dragstart="onDragStart('Impotencia')">Impotencia</div>
                                            <div class="word" id="duelo" draggable="true"
                                                @dragstart="onDragStart('Duelo')">Duelo</div>
                                            <div class="word" id="angustia" draggable="true"
                                                @dragstart="onDragStart('Angustia')">Angustia</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="progress-section " style="position: absolute; z-index: 1;">
                                <div class="progress">
                                    <div class="progress-bar bg-warning border-0" role="progressbar"
                                        aria-label="Warning example" style="width: 100%" aria-valuenow="3"
                                        aria-valuemin="0" aria-valuemax="3"></div>
                                </div>
                                <div class="d-flex justify-content-center align-content-center m-4">
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#five-six-two" aria-expanded="false"
                                        style="width: 40px; height:40px" aria-controls="five-six-two">
                                        <i class="feather-arrow-left fw-bold"></i>
                                    </button>
                                    <button class="text-center collapsed btn-quizz m-4" type="button"
                                        @click="enviarTarea()" style="width: 140px; height:40px;">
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
                <!-- <p v-if="comentarios.length != 0 && comentarios != false" class="text-center">
                    <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}</p> -->
                <div class="comentarios-container" v-if="comentarios.length != 0 && comentarios != false">
                    <p class="text-center">
                        <strong>Comentarios:</strong> {{comentarios.COMENTARIO}}
                    </p>
                </div>
                <button type="button" class="text-center collapsed btn-quizz" style="width: 360px; height:60px"
                    @click="export_respuestas()">Volver a realizar esta misión</button>
            </div>
        </div>
    </div>
</div>
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const words = document.querySelectorAll('.word');
        const dropAreas = document.querySelectorAll('.drop-area');
        const returnZone = document.getElementById('return-zone');
        // Hacer que cada palabra sea arrastrable
        words.forEach(word => {
            word.setAttribute('draggable', true);
            word.addEventListener('dragstart', dragStart);
            word.addEventListener('dragend', dragEnd);
        });
        // Función que se ejecuta al comenzar a arrastrar
        function dragStart(e) {
            e.dataTransfer.setData('text', e.target.id);
            e.target.classList.add('dragging');
        }
        // Función que se ejecuta al terminar el arrastre
        function dragEnd(e) {
            e.target.classList.remove('dragging');
        }
        // Permitir el arrastre sobre las zonas de drop
        dropAreas.forEach(area => {
            area.addEventListener('dragover', dragOver);
            area.addEventListener('drop', dropWord);
        });
        // Permitir que la palabra sea arrastrada de regreso a la zona de retorno
        returnZone.addEventListener('dragover', dragOver);
        returnZone.addEventListener('drop', returnWord);
        // Función que permite arrastrar sobre una zona de drop
        function dragOver(e) {
            e.preventDefault(); // Necesario para permitir el drop
        }
        // Función que maneja el soltar la palabra en una zona de drop
        function dropWord(e) {
            e.preventDefault();
            const wordId = e.dataTransfer.getData('text');
            const wordElement = document.getElementById(wordId);
            // Evitar que se añadan varias palabras en la misma zona de drop
            if (e.target.classList.contains('drop-area') && !e.target.hasChildNodes()) {
                e.target.appendChild(wordElement);
                wordElement.style.width = '100%'; // Ajustar el ancho al contenedor
            }
        }
        // Función para devolver la palabra al banco de palabras (returnZone)
        function returnWord(e) {
            e.preventDefault();
            const wordId = e.dataTransfer.getData('text');
            const wordElement = document.getElementById(wordId);
            // Devolver la palabra al banco de palabras si no está en otra zona de drop
            returnZone.appendChild(wordElement);
            wordElement.style.width = '150px'; // Restaurar el ancho original
        }
    });
</script> -->