<body class="bicarb-recomendacion">
    <div class="page-wrapper" id="bicarb-guide-recomendacion">
        <main>
            <div class="container-fluid banner-image d-flex align-items-center justify-content-center">
                <div class="row">
                    <div class="container-fluid">
                        <div class="banner banner-big">
                            <img src="<?= $ref_rel ?>assets/images/maurten/bicarb/bicarb-variant-choice-image.jpg" alt="Banner">
                        </div><!-- End .banner -->
                    </div><!-- End .col-12 -->
                </div><!-- End .row -->
            </div>

            <div class="container-fluid d-flex align-items-center justify-content-center flex-column">

                <div v-if="recomendaciones.length < 2"
                    class="d-flex align-items-center justify-content-center gap-3 flex-column flex-md-row">

                    <!-- Container de tabs -->
                    <div class="tab-container">
                        <button
                            v-for="recomendacion in recomendaciones"
                            :key="recomendacion.id"
                            :style="{ width: '230px !important' }"
                            @click="seleccionarBicarb(recomendacion.id)"
                            :class="{ 'active-tab': recomendacion.id === bicarb_seleccionado, }">
                            <span v-html="`<span style='font-size: 11px; ${!tieneExistencias(recomendacion.id) ? 'text-decoration: line-through;' : ''}'>${obtener_etiqueta_dosis(recomendacion.dosis)}</span><br><span style='font-size: 28px; ${!tieneExistencias(recomendacion.id) ? 'text-decoration: line-through;' : ''}'>${obtener_bicarb_numero(recomendacion.nombre)}</span>`"></span>
                        </button>
                    </div>

                    <div class="recommended-notification d-flex order-1 order-md-2" v-if="mostrar_notificacion" >
                        <p v-html="texto_notificacion"></p>
                    </div>
                </div>
                <div v-else class="tab-container order-2 order-md-1">
                    <div class="recommended-notification d-flex"
                        v-if="mostrar_notificacion">
                        <p v-html="texto_notificacion"></p>
                    </div>
                    <button
                        v-for="recomendacion in recomendaciones"
                        :key="recomendacion.id"
                        @click="seleccionarBicarb(recomendacion.id)"
                        :class="{ 'active-tab': recomendacion.id === bicarb_seleccionado }">
                        <span v-html="`<span style='font-size: 11px; ${!tieneExistencias(recomendacion.id) ? 'text-decoration: line-through;' : ''}'>${obtener_etiqueta_dosis(recomendacion.dosis)}</span><br><span style='font-size: 28px; ${!tieneExistencias(recomendacion.id) ? 'text-decoration: line-through;' : ''}'>${obtener_bicarb_numero(recomendacion.nombre)}</span>`"></span>
                    </button>
                </div>

            </div>

            <span v-if="recomendaciones.length > 1" class="segun">Según tu peso y experiencia, estos son los productos más adecuados para ti.</span>

            <div class="contenido-tab mt-5 mb-5 d-flex flex-column">
                <div class="detalles-producto">
                    <div class="detalles-titulo-producto">
                        <h3 class="product-title detalles-titulo">{{ producto.NOMBRE_PRODUCTO }}</h3>
                    </div>
                </div>

                <div class="detalles-producto">
                    <div class=" detalles-des mt-2  ">
                        <p><strong>Caja con 4 porciones</strong></p>
                    </div>
                    <div class="detalles-des mt-2 mb-2">
                        <p>El Sistema Bicarb de Maurten es un combustible deportivo avanzado diseñado para ayudar a los atletas a superar los límites del esfuerzo y la potencia durante el ejercicio de alta intensidad.</p>
                    </div>
                </div>

                <div class="detalles-producto">
                    <div class="product-content detalles-des mb-3 d-flex flex-column">
                        <div class="form-check">
                            <label class="checkbox-custom">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    v-model="mayor_de_edad"
                                    :checked="mayor_de_edad"
                                    id="checkMayorEdad">
                                <span class="checkmark">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="white">
                                        <path d="m6 10 3 3 6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                                    </svg>
                                </span>
                                Soy mayor de 18 años
                            </label>
                        </div>

                        <div v-if="!mayor_de_edad" class="alertacheck">
                            <span>
                                Maurten desaconseja el consumo de Bicarb a los menores de 18 años.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="detalles-producto  mb-5">

                    <div class="d-flex flex-md-nowrap flex-wrap align-items-center w-100 gap-md-2">
                        <div class="detalles-precio">
                            ${{ formatear_precio(producto.PRECIO_REFERENCIA) }}
                        </div>

                        <div class="cantidad-control d-flex align-items-center">
                            <button
                                class="btn-cantidad btn-decremento"
                                @click="decrementarCantidad"
                                :disabled="cantidad <= 1">
                                -
                            </button>
                            <span class="cantidad-display">{{ cantidad }}</span>
                            <button
                                class="btn-cantidad btn-incremento"
                                @click="incrementarCantidad"
                                :disabled="cantidad >= 99">
                                +
                            </button>
                        </div>

                        <div class="btn-add-carrito">
                            <button @click="agregar_productos_carrito">Añadir al carrito</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>