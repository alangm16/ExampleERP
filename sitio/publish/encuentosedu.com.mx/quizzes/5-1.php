<div class="inner">
    <div class="content">
        <div class="section-title">
            <div id="pagina1" class="pagina activo">
                <div>
                    <p class="ensetit1">Las caras de la tristeza</p>
                </div>
            </div>
            <div id="pagina2" class="pagina">
                <div>
                    <p class="ensetext1">Identifica y escribe la emoción que creas que está sintiendo la persona de cada imagen. Recuerda que la tristeza tiene muchas caras, puedes usar el banco de palabras que te presentamos.</p>
                </div>
            </div>
            <div id="pagina3" class="pagina">
                <div>
                    <div class="container4">
                        <div class="drop-zones">
                            <div class="drop-zone">
                                <div>
                                    <img src="
										<?= $ref_rel; ?>assets/images/quizz/1.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop1"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="
											<?= $ref_rel; ?>assets/images/quizz/2.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop2"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="
												<?= $ref_rel; ?>assets/images/quizz/3.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop3"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/4.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop4"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/5.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop5"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/6.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop6"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/7.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop7"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/8.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop8"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/9.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop9"></div>
                            </div>
                            <div class="drop-zone">
                                <div>
                                    <img src="<?= $ref_rel; ?>assets/images/quizz/10.png" alt="Imagen 1" style="width: 100%; height: 100%;">
                                </div>
                                <div class="drop-area" id="drop10"></div>
                            </div>
                        </div>
                        <!-- Contenedor de palabras -->
                        <div class="return-zone return-area word-bank" id="return-zone">
                            <p class="textreturn">Banco de </br>palabras</p>
                            <div class="word" id="desesperacion" draggable="true">Desesperación</div>
                            <div class="word" id="desesperanza" draggable="true">Desesperanza</div>
                            <div class="word" id="resignacion" draggable="true">Resignación</div>
                            <div class="word" id="preocupacion" draggable="true">Preocupación</div>
                            <div class="word" id="desolacion" draggable="true">Desolación</div>
                            <div class="word" id="desanimo" draggable="true">Desánimo</div>
                            <div class="word" id="miseria" draggable="true">Miseria</div>
                            <div class="word" id="impotencia" draggable="true">Impotencia</div>
                            <div class="word" id="duelo" draggable="true">Duelo</div>
                            <div class="word" id="angustia" draggable="true">Angustia</div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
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
            </script>
        </div>
        <div class="bottomshomework">
            <button id="anterior" onclick="cambiarPagina(-1)">Regresar</button>
            <button id="siguiente" onclick="cambiarPagina(1)">Continuar</button>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let paginaActual = 0;
                const paginas = document.querySelectorAll('.pagina');
                const anteriorBtn = document.getElementById('anterior');
                const siguienteBtn = document.getElementById('siguiente');

                function mostrarPagina() {
                    paginas.forEach((pagina, index) => {
                        pagina.classList.toggle('activo', index === paginaActual);
                    });
                }

                function cambiarPagina(direccion) {
                    paginaActual += direccion;
                    // Limitar el rango de la página actual
                    if (paginaActual < 0) paginaActual = 0;
                    if (paginaActual >= paginas.length) paginaActual = paginas.length - 1;
                    mostrarPagina();
                }
                anteriorBtn.onclick = function() {
                    cambiarPagina(-1);
                };
                siguienteBtn.onclick = function() {
                    cambiarPagina(1);
                };
                mostrarPagina(); // Mostrar la primera página al cargar
            });
        </script>
    </div>
</div>
</div>