<?php
// Array de tarjetas con diferentes categorías
 

$cards = [
    [
        'id' => 1,
        'subtitle' => 'Ciclismo',
        'seccion' => 'Ciclismo de ruta: 2-6 horas',
        'title' => 'Ruta',
        'category' => 'Ciclismo',
        'image' => 'assets/images/maurten/comoabastecerse/ciclismo-ruta.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-ciclismo-ruta2.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Busca ingerir 60-90 gramos de carbohidratos por hora. También usa el Gel 160 para obtener 40 gramos de carbohidratos.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo combino los productos Maurten para obtener la cantidad adecuada de carbohidratos por hora en mi deporte?</a><br>
        ',
    ],
    [
        'id' => 2,
        'subtitle' => 'Ciclismo',
        'seccion' => 'Ciclismo ultra > 6 horas',
        'title' => 'Ultra',
        'category' => 'Ciclismo',
        'image' => 'assets/images/maurten/comoabastecerse/ciclismo-ultra.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-ciclismo-ultra.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Busca ingerir 30-60 gramos de carbohidratos por hora. En condiciones de calor y humedad, recuerda aumentar la ingesta de agua. Reactiva las papilas gustativas cada 3 horas con la barra Solid de Maurten. También usa el Gel 160 para obtener 40 gramos de carbohidratos.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo pueden afectar mi plan de nutrición las condiciones de calor?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo combino los productos Maurten para obtener la cantidad adecuada de carbohidratos por hora en mi deporte?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
        ',
    ],
    [
        'id' => 3,
        'subtitle' => 'Correr',
        'seccion' => 'Maratón',
        'title' => 'Maratón',
        'category' => 'Correr',
        'image' => 'assets/images/maurten/comoabastecerse/correr-maraton.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-maraton.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Calentamiento: Gel 100 Caf 100, Gel 160 o Gel 100.</p>
            <p>Durante la actividad: ya sea 1 Gel 100 cada 6 km o 4 x Gel 160.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
        ',
    ],
    [
        'id' => 4,
        'subtitle' => 'Correr',
        'seccion' => '5-10 Km',
        'title' => '5-10 Km',
        'category' => 'Correr',
        'image' => 'assets/images/maurten/comoabastecerse/correr-5-10km.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-5-10km.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Calentamiento: Gel 100 Caf 100, Gel 160 o Gel 100.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
        ',
    ],
    [
        'id' => 5,
        'subtitle' => 'Correr',
        'seccion' => 'Medio maratón',
        'title' => 'Medio maratón',
        'category' => 'Correr',
        'image' => 'assets/images/maurten/comoabastecerse/correr-mediomaraton.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-medio-maraton.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Calentamiento: Gel 100 Caf 100, Gel 100 o Gel 160.</p>
            <p>Carrera: Ya sea el Gel 100 a los 6 y a los 12 km o 1 x Gel 160.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
        ',
    ],
    [
        'id' => 6,
        'subtitle' => 'Correr',
        'seccion' => 'Distancia ultra: 50-100 km/millas',
        'title' => 'Distancia ultra',
        'category' => 'Correr',
        'image' => 'assets/images/maurten/comoabastecerse/correr-distanciaultra.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Distancia-ultra.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Busca ingerir 30-60 gramos de carbohidratos por hora. En condiciones de calor y humedad, recuerda aumentar la ingesta de agua. Reactiva las papilas gustativas cada 3 horas con la barra Solid de Maurten. Usa el Gel 160 para obtener 40 gramos de carbohidratos por sobre.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo combino los productos Maurten para obtener la cantidad adecuada de carbohidratos por hora en mi deporte?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo pueden afectar mi plan de nutrición las condiciones de calor?</a><br>
        ',
    ],
    [
        'id' => 7,
        'subtitle' => 'Correr',
        'seccion' => 'Carrera larga',
        'title' => 'Carrera larga',
        'category' => 'Correr',
        'image' => 'assets/images/maurten/comoabastecerse/correr-carreralarga.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Carrera-larga.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Antes del ejercicio: Solid 225. Busca ingerir 25-40 gramos de carbohidratos.</p>
            <p>Calentamiento: Gel 100 Caf 100, Gel 160 o Gel 100.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
        ',
    ],
    [
        'id' => 8,
        'subtitle' => 'Triatlón',
        'seccion' => 'Triatlón de larga distancia',
        'title' => 'Larga distancia',
        'category' => 'Triatlón',
        'image' => 'assets/images/maurten/comoabastecerse/triatlon-distancialarga.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Triatlon-de-Larga-distancia.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Antes del nado: Gel 100 Caf 100, Gel 160 o Gel 100.</p>
            <p>Durante recorrido en bicicleta: busca ingerir 30-60 gramos de carbohidratos por hora. Ya sea 1 x Gel 100 cada 6 km o 4 x Gel 160. Usa el Gel 160 para obtener 40 gramos de carbohidratos por sobre.</p>
            <p>En condiciones de calor y humedad, recuerda aumentar la ingesta de agua.</p>
            <p>Durante carrera: ya sea 1 x Gel 100 cada 6 km o 4 x Gel 160</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo combino los productos Maurten para obtener la cantidad adecuada de carbohidratos por hora en mi deporte?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo pueden afectar mi plan de nutrición las condiciones de calor?</a><br>
        ',
    ],
    [
        'id' => 9,
        'subtitle' => 'Triatlón',
        'seccion' => 'Distancia sprint',
        'title' => 'Distancia sprint',
        'category' => 'Triatlón',
        'image' => 'assets/images/maurten/comoabastecerse/triatlon-distanciasprint.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Distancia-sprint.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Antes del nado: Gel 100, Gel 100 Caf 100 o Gel 160.</p>
            <p>Bicicleta: Ya sea el Gel 100 o el Gel 100 Caf 100.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
        ',
    ],
    [
        'id' => 10,
        'subtitle' => 'Triatlón',
        'seccion' => 'Distancia olímpica',
        'title' => 'Distancia olímpica',
        'category' => 'Triatlón',
        'image' => 'assets/images/maurten/comoabastecerse/triatlon-distanciaolimpica.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Distancia-olimpica.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Antes del nado: Gel 100 Caf 100, Gel 160 o Gel 100.</p>
            <p>Correr: Gel 100 o Gel 100 Caf 100.</p>
            <p>Bicicleta: Drink Mix 320 Caf 100 y Gel 100.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína? </a><br>
        ',
    ],
    [
        'id' => 11,
        'subtitle' => 'Triatlón',
        'seccion' => 'Distancia media',
        'title' => 'Distancia media',
        'category' => 'Triatlón',
        'image' => 'assets/images/maurten/comoabastecerse/triatlon-distanciamedia.png',
        'guiaurl' => 'assets/images/maurten/comoabastecerse/guias/Muarten-abastecimiento-Distancia-media.pdf',
        'modalContent' => '
            <h1 style="color:white !important;">Maurten recomienda:</h1><br>
            <p>Antes del nado: Gel 100 Caf 100, Gel 160 o Gel 100.</p>
            <p>Bicicleta: Busca ingerir 60-90 gramos de carbohidratos por hora. En condiciones de calor y humedad, recuerda aumentar la ingesta de agua. Usa el Gel 160 para obtener 40 gramos de carbohidratos por sobre.</p><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cuál es la diferencia entre el Gel 100 y el Gel 160 de Maurten?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Por qué debería usar alimentación deportiva con cafeína?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo combino los productos Maurten para obtener la cantidad adecuada de carbohidratos por hora en mi deporte?</a><br>
            <a href="' . $ref_rel . 'como-abastecerse#preguntas-y-respuestas">¿Cómo pueden afectar mi plan de nutrición las condiciones de calor?</a><br>
        ',
    ],
];


?>

<body class="guiaabastecimiento">
    <div class="page-wrapper">
        <main class="main">
            <h1 class="title text-center mt-10">Guía de abastecimiento de energía</h1>
            <div class="row justify-content-center align-content-center mt-2 principalguia">
                <div class="col-md-8">
                    <article class="entry entry-grid text-center p-3    ">
                        <figure class="entry-media">
                            <a href="#">
                                <img src="assets/images/maurten/comoabastecerse/Maurten_TOM_EVANS_4203-Edit.webp"
                                    alt="image desc" style="height:auto; width:500px;" />
                            </a>
                        </figure>
                        <div class="entry-body">
                            <h2 class="entry-title"><a href="single.html">Cómo abastecerse</a></h2>
                            <div class="entry-content">
                                <p>Estas guías de abastecimiento están escritas para sesiones específicas, con el fin de
                                    maximizar las adaptaciones derivadas de un entrenamiento cuidadosamente
                                    estructurado. Las sesiones individuales a menudo fungen como escalones que conducen
                                    a un progreso incremental en un camino más largo hacia una meta.</p>
                                <a href="como-abastecerse" class="read-more mb-5">Leer más →</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <div class="container">
                <div class=" text-start  d-flex flex-wrap textosga">
                    <p>Los siguientes lineamientos describen estrategias de alimentación para entrenamientos
                        y planes de carrera comunes. Una guía de alimentación es algo muy personal. Usa esta
                        información solo como referencia para abastecerte mejor en tus entrenamientos y
                        carreras.</p>
                    <p>La alimentación deportiva está respaldada por la ciencia y funciona como un
                        complemento a la comida real, no como reemplazo. Algunos lineamientos de
                        abastecimiento —para sesiones más largas o intensas— dependen en gran medida de la
                        composición específica del alimento deportivo; otras menos.</p>
                </div>
            </div>

            <!-- Contenedor Vue -->
            <div id="filtroApp">
                <!-- Botones de filtro -->
                <div class="container filtrado">
                    <div class="row mb-3">
                        <div class="col">
                            <h1 class="filtroguia">Filtrar</h1>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col d-flex justify-content-between align-items-center flex-wrap ">
                            <h3 class="me-3">Deporte:</h3>
                            <div class="d-flex flex-wrap" style="gap:1rem;">
                                <button v-for="filter in filters" :key="filter" class="btn btn-primary"
                                    :class="{ active: selectedFilter === filter }" @click="selectFilter(filter); $event.target.blur();" >
                                    {{ filter }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grid de cards filtradas -->
                <div class="container mt-5 tarjetasfiltro">
                    <div class="row flex-wrap">
                        <template v-for="card in filteredCards">
                            <!-- Tarjeta -->
                            <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-xl-2 " :key="`card-${card.id}`">
                                <div class="card" @click="expandir(card.id)" style="cursor: pointer;">
                                    <div class="card-body mt-1">
                                        <h6 class="card-subtitle mb-3">{{ card.subtitle }}</h6>
                                        <h5 class="card-title">{{ card.title }}</h5>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-12" v-if="tarjetaId === card.id">
                                <h1 class="mt-2">{{ card.seccion }}</h1>
                                <img :src="card.image" class="img-fluid w-100 p-2" :alt="`Imagen de ${card.title}`">
                                <!-- Botón y Modal -->
                                <div class="col-12 mt-2" v-if="tarjetaId === card.id">
                                    
                                    <div class="d-flex align-items-center justify-content-center masinfo"
                                        style="gap: 1rem;">
                                       
                                        <input type="image" src="assets/images/maurten/comoabastecerse/i.svg" alt=""
                                            data-toggle="modal" :data-target="'#modal' + card.id">
                                        <!-- Botón de descarga -->
                                        <a :href="card.guiaurl" class="read-more" download
                                            style="color:white;">Descargar guía</a>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" :id="'modal' + card.id" tabindex="-1" role="dialog"
                                        :aria-labelledby="'modalLabel' + card.id" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content text-white p-3" style="background-color: black;">
                                                <div class="modal-header border-0">
                                                    <button type="button" class="close text-white" data-dismiss="modal"
                                                        aria-label="Cerrar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body" v-html="card.modalContent"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        window.cardData = <?php echo json_encode($cards); ?>;
    </script>
</body>