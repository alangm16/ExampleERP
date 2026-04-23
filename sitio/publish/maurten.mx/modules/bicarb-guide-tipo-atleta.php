<body class="main-content-bicarb-selection">
    <main >

        <div class="bicarb-select-athlete-type" id="bicarb-guide-tipo-atleta">
            <h1>¿Estás comprando el Sistema Bicarb para un atleta individual o para varios atletas (por ejemplo, un equipo)?</h1>
            <div class="bicarb-select-athlete-type-options">
                <ul>
                    <li>
                        <label class="radio" data-turbo-navigate-target="input">
                            <span class="radio_label">Atleta Individual</span>
                            <span>
                                <input type="radio" name="athlete-type" value="individual" v-model="tipo_atleta" />
                            </span>
                        </label>
                    </li>
                    <li>
                        <label class="radio" data-turbo-navigate-target="input">
                            <span class="radio_label">Varios atletas</span>
                            <span >
                                <input type="radio" name="athlete-type" value="team" v-model="tipo_atleta" />
                            </span>
                        </label>
                    </li>
                </ul>
                <button type="button" @click="seleccion_tipo_atleta">Continuar</button>
            </div>
        </div>

    </main>
</body>