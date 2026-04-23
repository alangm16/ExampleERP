<body class="main-content-bicarb-selection">
    <main>

        <div class="bicarb-seleccion-peso" id="bicarb-guide-seleccion-peso">
            <h1>¿Cuál es tu peso y experiencia?</h1>
            <p>El sistema Bicarb viene en diferentes dosis, según tu peso y experiencia previa con bicarbonato. Por favor, elige si eres un usuario principiante o experimentado y escribe tu peso.</p>
            <div class="bicarb-select-experiencia mt-1">
                <div class="radio-group">
                    <label class="radio">
                        <input type="radio" name="athlete-type" value="Principiante" v-model="tipo_atleta" />
                        <span class="radio_label">Principiante</span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="athlete-type" value="Experimentado" v-model="tipo_atleta" />
                        <span class="radio_label">Experimentado</span>
                    </label>
                </div>
            </div>
            <div class="bicarb-input-peso mt-2" id="bicarb-guide-atleta-peso">
                <div class="peso-display">
                    <div class="peso-label">
                        <span id="lbs"> {{peso_lbs}} lbs </span>
                        <span id="kg"> {{peso_kg}} kg</span>

                    </div>

                    <div class="btn-inc-dec">
                        <div class="botones">
                            <div class="btn_dec"
                                @click="disminuir_peso"
                                @mousedown="disminuir_presionando"
                                @mouseup="detener_incremento"
                                @mouseleave="detener_incremento">
                            </div>
                            <div class="btn_inc"
                                @click="aumentar_peso"
                                @mousedown="aumentar_presionando"
                                @mouseup="detener_incremento"
                                @mouseleave="detener_incremento">
                            </div>
                        </div>

                        <div class="texto">
                            <span>Manten <br> presionado para<br> ajustar</span>
                        </div>


                    </div>
                </div>

            </div>
            <button class="mt-3" @click="bicarb_recomendado">Continuar</button>
        </div>
    </main>
</body>