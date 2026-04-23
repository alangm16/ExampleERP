<body class="main-content-bicarb-selection">
    <main>

        <div class="bicarb-seleccion-deportes" id="bicarb-guide-seleccion-deportes">
            <h1>Disciplinas deportivas </h1>
            <p>¿En qué deportes piensas usar Bicarb System? Puedes seleccionar más de uno.</p>
            <h3>Deportes</h3>

            <div class="bicarb-input-peso mt-1" >
                <div class="row">
                    <div class="col-md-6 col-6">
                        <div>
                            <p class="mb-1">Deportes individuales:</p>
                            <ul>
                                <li v-for="deporte in deportes_individuales" @click="agregar_deporte(deporte)" :class="{ 'selected': deportes_seleccionados.includes(deporte) }">
                                    <label>{{ deporte }}</label>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0" />
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-6">
                        <div>
                            <p class="mb-2">Deportes de equipo:</p>
                            <ul>
                                <li v-for="deporte in deportes_de_equipo" @click="agregar_deporte(deporte) " :class="{ 'selected': deportes_seleccionados.includes(deporte) }">
                                    <label>{{ deporte }}</label>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0" />
                                    </svg>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <button class="mt-2" type="button" @click="vista_how_to">Continuar</button>
        </div>
        

        </div>
    </main>
</body>