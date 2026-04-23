<div id="congreso-app" v-cloak>
    <template v-for="(bloque, index) in bloques" :key="bloque.ID">
        <!-- Texto + Imagen Derecha -->
        <template v-if="bloque.KEY_TIPO === 'text_image_right'">
            <!-- Variante 1: Fundadora -->
            <div v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'variante_1'" class="section section-padding pb-10 bg-grey overflow-hidden fundadora-section" :style="generar_variables_css(bloque)">
                <div class="container">
                    <div class="about-wrapper">
                        <div class="row align-items-end gx-xxl-5">
                            <div class="col-lg-7">
                                <div class="about-content">
                                    <img class="shape" src="assets/images/shape/trigo-small.png" alt="shape">
                                    <div class="content-wrapper">
                                        <h6 class="sub-title font-gill-sans" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo">
                                            {{ bloque.CONFIGURACION.subtitulo }}
                                        </h6>
                                        <h2 class="main-title color-letras-active font-gill-sans fw-normal" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                            {{ bloque.CONFIGURACION.titulo }}
                                        </h2>
                                        <div class="fundadora-text" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto">
                                            <p class="font-gill-sans color-letras" v-html="bloque.CONFIGURACION.texto"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo">
                                <div class="about-images">
                                    <div class="images">
                                        <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" :alt="(bloque.CONFIGURACION && bloque.CONFIGURACION.titulo) || 'Imagen'">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variante 2: Consultas -->
            <div v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'variante_2'" class="section section-padding overflow-hidden" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="container">
                    <div class="about-wrapper">
                        <div class="row align-items-center gx-0">
                            <div class="col-lg-7 no-padding">
                                <div class="about-content variante-2-about-content" :style="generar_variables_css(bloque)">
                                    <img class="shape variante-2-shape" src="assets/images/rama.png" alt="shape">
                                    <div class="content-wrapper">
                                        <h2 class="main-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                            {{ bloque.CONFIGURACION.titulo }}
                                        </h2>
                                        <p v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto" v-html="bloque.CONFIGURACION.texto"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 no-padding" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo">
                                <div class="about-images">
                                    <div class="images">
                                        <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" :alt="(bloque.CONFIGURACION && bloque.CONFIGURACION.titulo) || 'Imagen'">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variante Default: Aire como energía -->
            <div v-else class="aire-energia-section section section-padding bg-light-brown" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#102E16' })">
                <div class="container">
                    <div class="aire-energia-wrapper" style="margin-top: 0; padding-top: 0;">
                        <div class="row justify-content-center align-items-center gx-xxl-4">
                            <div class="col-12 col-lg-7 order-1 order-log-1">
                                <h3 class="title-energia text-left" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                    {{ bloque.CONFIGURACION.titulo }}
                                </h3><br v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                <div class="aire-energia-content" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto">
                                    <p class="aire-energia-text" v-html="bloque.CONFIGURACION.texto"></p>
                                </div>
                                <div class="aire-energia-boton-container" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link">
                                    <a :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                                       @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                                       :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                                       class="congreso1-btn">{{ bloque.CONFIGURACION.boton_texto }}</a>
                                </div>
                            </div>
                            <div class="col-12 col-lg-5 p-4 text-center order-2 order-lg-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo">
                                <div class="aire-energia-img-wrapper">
                                    <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" 
                                         :alt="(bloque.CONFIGURACION && bloque.CONFIGURACION.titulo) || 'Imagen'"
                                         class="mx-auto d-block">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Texto + Imagen Izquierda -->
        <template v-else-if="bloque.KEY_TIPO === 'text_image_left'">
            <!-- Texto + Imagen Izquierda: Reconecta -->
            <div class="aire-energia-section section section-padding bg-light-brown" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#102E16'  })">
                <div class="container">
                    <div class="aire-energia-wrapper" style="margin-top: 0; padding-top: 0;">
                        <div class="row justify-content-center align-items-center gx-xxl-4">
                            <div class="col-12 col-lg-5 p-4 text-center order-1 order-lg-1" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo">
                                <div class="aire-energia-img-wrapper">
                                    <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" 
                                         :alt="(bloque.CONFIGURACION && bloque.CONFIGURACION.titulo) || 'Imagen'"
                                         class="rec-img mx-auto d-block">
                                </div>
                            </div>
                            <div class="col-12 col-lg-7 order-2 order-log-2">
                                <h3 class="title-energia text-left" :style="{ color: (bloque.CONFIGURACION && bloque.CONFIGURACION.titulo_color) || '#102E16' }" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                    {{ bloque.CONFIGURACION.titulo }}
                                </h3><br v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                                <div class="aire-energia-content" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto">
                                    <p class="aire-energia-text" :style="{ color: (bloque.CONFIGURACION && bloque.CONFIGURACION.texto_color) || '#102E16' }" v-html="bloque.CONFIGURACION.texto"></p>
                                </div>
                                <div class="aire-energia-boton-container" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link">
                                    <a :href="bloque.CONFIGURACION.boton_link" class="congreso1-btn congreso1-btn-dark">{{ bloque.CONFIGURACION.boton_texto }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Texto + Imagen (Banner) -->
        <template v-else-if="bloque.KEY_TIPO === 'text_image'">
            <div class="section page-banner-section" :style="generar_estilos_completos(bloque, { backgroundImage: (bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo) ? 'url(' + ('<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo) + ')' : 'none' })">
                <div class="container">
                    <div class="tamanio-section page-banner-content" style="text-align:center;">
                        <h2 class="page-title color-letras-active font-gfs-didot" style="text-align:center;" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                            {{ bloque.CONFIGURACION.titulo }}
                        </h2>
                        <p class="parr-about color-letras font-gill-sans" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto">
                            {{ bloque.CONFIGURACION.texto }}
                        </p>
                    </div>
                </div>
            </div>
        </template>
        <!-- Grid Cards -->
        <template v-else-if="bloque.KEY_TIPO === 'grid_cards'">
            <div class="section overflow-hidden" v-if="bloque.CONFIGURACION && (bloque.CONFIGURACION.variante === 'imagenes' || bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto')" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#FFFFFF' })">
                <div class="modulos-programa-section text-center">
                    <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <p class="section-subtitle" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto_titulo" v-html="bloque.CONFIGURACION.texto_titulo"></p>

                    <div class="modules-programa">
                        <div class="module-programa" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.tarjeta_1_imagen">
                            <div class="module-image-container">
                                <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.tarjeta_1_imagen" :alt="bloque.CONFIGURACION.tarjeta_1_titulo || 'Tarjeta 1'">
                                <div class="module-overlay" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_1_texto_superpuesto"></div>
                                <div class="module-text-container" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_1_texto_superpuesto">
                                    <h3 class="module-title-overlay">{{ bloque.CONFIGURACION.tarjeta_1_texto_superpuesto }}</h3>
                                </div>
                            </div>
                            <div class="modules-info-programa" v-if="bloque.CONFIGURACION.tarjeta_1_titulo || bloque.CONFIGURACION.tarjeta_1_texto">
                                <h3 class="modulos-programa-title" v-if="bloque.CONFIGURACION.tarjeta_1_titulo">{{ bloque.CONFIGURACION.tarjeta_1_titulo }}</h3><br v-if="bloque.CONFIGURACION.tarjeta_1_titulo && bloque.CONFIGURACION.tarjeta_1_texto"><br v-if="bloque.CONFIGURACION.tarjeta_1_titulo && bloque.CONFIGURACION.tarjeta_1_texto">
                                <p class="modulos-programa-duration" v-if="bloque.CONFIGURACION.tarjeta_1_texto" v-html="bloque.CONFIGURACION.tarjeta_1_texto"></p>
                            </div>
                        </div>
                        <div class="module-programa" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.tarjeta_2_imagen">
                            <div class="module-image-container">
                                <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.tarjeta_2_imagen" :alt="bloque.CONFIGURACION.tarjeta_2_titulo || 'Tarjeta 2'">
                                <div class="module-overlay" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_2_texto_superpuesto"></div>
                                <div class="module-text-container" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_2_texto_superpuesto">
                                    <h3 class="module-title-overlay">{{ bloque.CONFIGURACION.tarjeta_2_texto_superpuesto }}</h3>
                                </div>
                            </div>
                            <div class="modules-info-programa" v-if="bloque.CONFIGURACION.tarjeta_2_titulo || bloque.CONFIGURACION.tarjeta_2_texto">
                                <h3 class="modulos-programa-title" v-if="bloque.CONFIGURACION.tarjeta_2_titulo">{{ bloque.CONFIGURACION.tarjeta_2_titulo }}</h3><br v-if="bloque.CONFIGURACION.tarjeta_2_titulo && bloque.CONFIGURACION.tarjeta_2_texto"><br v-if="bloque.CONFIGURACION.tarjeta_2_titulo && bloque.CONFIGURACION.tarjeta_2_texto">
                                <p class="modulos-programa-duration" v-if="bloque.CONFIGURACION.tarjeta_2_texto" v-html="bloque.CONFIGURACION.tarjeta_2_texto"></p>
                            </div>
                        </div>
                        <div class="module-programa" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.tarjeta_3_imagen">
                            <div class="module-image-container">
                                <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.tarjeta_3_imagen" :alt="bloque.CONFIGURACION.tarjeta_3_titulo || 'Tarjeta 3'">
                                <div class="module-overlay" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_3_texto_superpuesto"></div>
                                <div class="module-text-container" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_3_texto_superpuesto">
                                    <h3 class="module-title-overlay">{{ bloque.CONFIGURACION.tarjeta_3_texto_superpuesto }}</h3>
                                </div>
                            </div>
                            <div class="modules-info-programa" v-if="bloque.CONFIGURACION.tarjeta_3_titulo || bloque.CONFIGURACION.tarjeta_3_texto">
                                <h3 class="modulos-programa-title" v-if="bloque.CONFIGURACION.tarjeta_3_titulo">{{ bloque.CONFIGURACION.tarjeta_3_titulo }}</h3><br v-if="bloque.CONFIGURACION.tarjeta_3_titulo && bloque.CONFIGURACION.tarjeta_3_texto"><br v-if="bloque.CONFIGURACION.tarjeta_3_titulo && bloque.CONFIGURACION.tarjeta_3_texto">
                                <p class="modulos-programa-duration" v-if="bloque.CONFIGURACION.tarjeta_3_texto" v-html="bloque.CONFIGURACION.tarjeta_3_texto"></p>
                            </div>
                        </div>
                        <div class="module-programa" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.tarjeta_4_imagen">
                            <div class="module-image-container">
                                <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.tarjeta_4_imagen" :alt="bloque.CONFIGURACION.tarjeta_4_titulo || 'Tarjeta 4'">
                                <div class="module-overlay" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_4_texto_superpuesto"></div>
                                <div class="module-text-container" v-if="bloque.CONFIGURACION.variante === 'imagenes_texto_superpuesto' && bloque.CONFIGURACION.tarjeta_4_texto_superpuesto">
                                    <h3 class="module-title-overlay">{{ bloque.CONFIGURACION.tarjeta_4_texto_superpuesto }}</h3>
                                </div>
                            </div>
                            <div class="modules-info-programa" v-if="bloque.CONFIGURACION.tarjeta_4_titulo || bloque.CONFIGURACION.tarjeta_4_texto">
                                <h3 class="modulos-programa-title" v-if="bloque.CONFIGURACION.tarjeta_4_titulo">{{ bloque.CONFIGURACION.tarjeta_4_titulo }}</h3><br v-if="bloque.CONFIGURACION.tarjeta_4_titulo && bloque.CONFIGURACION.tarjeta_4_texto"><br v-if="bloque.CONFIGURACION.tarjeta_4_titulo && bloque.CONFIGURACION.tarjeta_4_texto">
                                <p class="modulos-programa-duration" v-if="bloque.CONFIGURACION.tarjeta_4_texto" v-html="bloque.CONFIGURACION.tarjeta_4_texto"></p>
                            </div>
                        </div>
                    </div>
                    <a v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link" 
                       :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                       @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                       :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                       class="cert-btn">
                        {{ bloque.CONFIGURACION.boton_texto }}
                    </a>
                </div>
            </div>
            <!-- Variante: Iconos -->
            <div class="incluye-section overflow-hidden" v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'iconos'" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#DAE2CB' })">
                <div class="text-center">
                    <h3 class="title-congreso m-0 pb-2" style="color: #102E16;" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <p class="congreso-subtitle" style="color: #102E16;" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto_titulo" v-html="bloque.CONFIGURACION.texto_titulo"></p>

                    <div class="incluye-modules">
                        <div class="incluye-module p-0" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.icono_1_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_1_imagen" 
                                 :alt="bloque.CONFIGURACION.tarjeta_1_titulo || 'Icono 1'"
                                 class="incluye-icon">
                            <div class="incluye-info">
                                <h3 class="incluye-module-title" v-if="bloque.CONFIGURACION.tarjeta_1_titulo">{{ bloque.CONFIGURACION.tarjeta_1_titulo }}</h3>
                                <p class="incluye-text" v-if="bloque.CONFIGURACION.tarjeta_1_texto" v-html="bloque.CONFIGURACION.tarjeta_1_texto"></p>
                            </div>
                        </div>
                        <div class="incluye-module p-0" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.icono_2_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_2_imagen" 
                                 :alt="bloque.CONFIGURACION.tarjeta_2_titulo || 'Icono 2'"
                                 class="incluye-icon">
                            <div class="incluye-info">
                                <h3 class="incluye-module-title" v-if="bloque.CONFIGURACION.tarjeta_2_titulo">{{ bloque.CONFIGURACION.tarjeta_2_titulo }}</h3>
                                <p class="incluye-text" v-if="bloque.CONFIGURACION.tarjeta_2_texto" v-html="bloque.CONFIGURACION.tarjeta_2_texto"></p>
                            </div>
                        </div>
                        <div class="incluye-module p-0" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.icono_3_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_3_imagen" 
                                 :alt="bloque.CONFIGURACION.tarjeta_3_titulo || 'Icono 3'"
                                 class="incluye-icon">
                            <div class="incluye-info">
                                <h3 class="incluye-module-title" v-if="bloque.CONFIGURACION.tarjeta_3_titulo">{{ bloque.CONFIGURACION.tarjeta_3_titulo }}</h3>
                                <p class="incluye-text" v-if="bloque.CONFIGURACION.tarjeta_3_texto" v-html="bloque.CONFIGURACION.tarjeta_3_texto"></p>
                            </div>
                        </div>
                        <div class="incluye-module p-0" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.icono_4_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_4_imagen" 
                                 :alt="bloque.CONFIGURACION.tarjeta_4_titulo || 'Icono 4'"
                                 class="incluye-icon">
                            <div class="incluye-info">
                                <h3 class="incluye-module-title" v-if="bloque.CONFIGURACION.tarjeta_4_titulo">{{ bloque.CONFIGURACION.tarjeta_4_titulo }}</h3>
                                <p class="incluye-text" v-if="bloque.CONFIGURACION.tarjeta_4_texto" v-html="bloque.CONFIGURACION.tarjeta_4_texto"></p>
                            </div>
                        </div>
                    </div>
                    <a v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link" 
                       :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                       @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                       :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                       class="congreso-btn">
                        {{ bloque.CONFIGURACION.boton_texto }}
                    </a>
                </div>
            </div>
            <!-- Variante: Testimonios -->
            <div class="dicen-alumnos-section bg-grey overflow-hidden" v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'testimonios'" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#FFFFFF' })">
                <div class="dicen-alumnos text-center">
                    <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <div class="cards-container">
                        <div class="column" v-for="testIndex in 4" :key="'test-' + testIndex" v-if="debe_renderizar_testimonio(bloque.CONFIGURACION, testIndex)">
                            <div class="card" v-if="obtener_testimonio_instagram(bloque.CONFIGURACION, testIndex)">
                                <div class="instagram-frame">
                                    <blockquote class="instagram-media" :data-instgrm-permalink="obtener_testimonio_instagram(bloque.CONFIGURACION, testIndex)" data-instgrm-version="14" style="background:#FFF; border:0; border-radius:3px; margin: 0; padding: 0; width: 100%; height: 100%;">
                                        <div style="padding:16px;">
                                            <a :href="obtener_testimonio_instagram(bloque.CONFIGURACION, testIndex)" style="background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;" target="_blank">
                                            </a>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="dicen-module" v-else-if="obtener_testimonio_texto(bloque.CONFIGURACION, testIndex)">
                                <div class="dicen-alumnos-card">""</div>
                                <div class="alumnos-modules-info">
                                    <p class="dicen-alumnos-text" v-html="obtener_testimonio_texto(bloque.CONFIGURACION, testIndex)"></p>
                                </div>
                                <h3 class="modulos-alumnos-title" v-if="obtener_testimonio_nombre(bloque.CONFIGURACION, testIndex)">
                                    {{ obtener_testimonio_nombre(bloque.CONFIGURACION, testIndex) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                    <a v-if="validar_boton(bloque.CONFIGURACION)" 
                       :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : construir_url_boton(bloque.CONFIGURACION))" 
                       @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                       :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')" 
                       class="cert-btn-programa">
                        {{ bloque.CONFIGURACION.boton_texto }}
                    </a>
                </div>
            </div>
            <!-- Variante: Patrocinadores -->
            <div class="section patrocinadores-section" v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'patrocinadores'" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#DAE2CB' })">
                <div class="container">
                    <h3 class="title-congreso m-0 pb-4" style="font-size: 40px; color: #102E16;" v-if="bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h3>
                    <div class="patrocinadores-grid">
                        <div class="patrocinador-item" v-if="bloque.CONFIGURACION.patrocinador_1_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.patrocinador_1_imagen" alt="Patrocinador 1" class="patrocinador-logo" @load="detectar_aspect_ratio_patrocinador($event, bloque.ID, 1)" />
                        </div>
                        <div class="patrocinador-item" v-if="bloque.CONFIGURACION.patrocinador_2_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.patrocinador_2_imagen" alt="Patrocinador 2" class="patrocinador-logo" @load="detectar_aspect_ratio_patrocinador($event, bloque.ID, 2)" />
                        </div>
                        <div class="patrocinador-item" v-if="bloque.CONFIGURACION.patrocinador_3_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.patrocinador_3_imagen" alt="Patrocinador 3" class="patrocinador-logo" @load="detectar_aspect_ratio_patrocinador($event, bloque.ID, 3)" />
                        </div>
                        <div class="patrocinador-item" v-if="bloque.CONFIGURACION.patrocinador_4_imagen">
                            <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.patrocinador_4_imagen" alt="Patrocinador 4" class="patrocinador-logo" @load="detectar_aspect_ratio_patrocinador($event, bloque.ID, 4)" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- Variante: Proceso -->
            <div class="section tu-transformacion-section" v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'proceso'" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#f5e8dc' })">
                <div class="tu-transformacion-container">
                    <h3 class="section-title-landing" v-if="bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h3>
                    <div class="tu-transformacion-grid">
                        <template v-for="(pasoIndex, index) in obtener_pasos_proceso_completos(bloque.CONFIGURACION)" :key="'proceso-' + pasoIndex">
                            <div class="tu-transformacion-item-wrapper">
                                <div class="tu-transformacion-item">
                                    <div class="tu-transformacion-cuadro">
                                        <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION['proceso_' + pasoIndex + '_imagen']" :alt="bloque.CONFIGURACION['proceso_' + pasoIndex + '_titulo'] || 'Paso ' + pasoIndex">
                                    </div>
                                    <p class="tu-transformacion-info">
                                        {{ bloque.CONFIGURACION['proceso_' + pasoIndex + '_titulo'] }}
                                    </p>
                                    <p class="ofrecemos-text">
                                        {{ bloque.CONFIGURACION['proceso_' + pasoIndex + '_texto'] }}
                                    </p>
                                </div>
                                <div class="desktop-arrow-between" v-if="index < obtener_pasos_proceso_completos(bloque.CONFIGURACION).length - 1">
                                    <img src="assets/images/comida-sana/arrow-web.png" alt="Flecha" width="78" height="40">
                                </div>
                            </div>
                            <div class="mobile-arrow mobile-arrow-centered" v-if="index < obtener_pasos_proceso_completos(bloque.CONFIGURACION).length - 1">
                                <img src="assets/images/comida-sana/arrow-movil.png" alt="Flecha" width="30" height="65">
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
        <!-- Columns 2 -->
        <template v-else-if="bloque.KEY_TIPO === 'columns_2'">
            <div class="section modalidades-section" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#f5e8dc' })">
                <div class="modalidades-container">
                    <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <p class="section-subtitle text-center mb-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo" v-html="bloque.CONFIGURACION.subtitulo"></p>
                    <div class="modalidades-grid">
                        <div class="modalidades-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono))">
                            <div class="modalidad-icono">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-2-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_icono" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-2-icon">
                            </div>
                            <p class="section-subtitle-modalidades" v-if="bloque.CONFIGURACION.columna_1_titulo">{{ bloque.CONFIGURACION.columna_1_titulo }}</p>
                            <p class="modalidades-info" v-if="bloque.CONFIGURACION.columna_1_texto" v-html="bloque.CONFIGURACION.columna_1_texto"></p>
                        </div>
                        <div class="modalidades-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono))">
                            <div class="modalidad-icono">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-2-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_icono" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-2-icon">
                            </div>
                            <p class="section-subtitle-modalidades" v-if="bloque.CONFIGURACION.columna_2_titulo">{{ bloque.CONFIGURACION.columna_2_titulo }}</p>
                            <p class="modalidades-info" v-if="bloque.CONFIGURACION.columna_2_texto" v-html="bloque.CONFIGURACION.columna_2_texto"></p>
                        </div>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto_adicional">
                        <p class="columns-texto-adicional" v-html="bloque.CONFIGURACION.texto_adicional"></p>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link">
                        <a :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                           @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                           :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                           class="congreso-btn">
                            {{ bloque.CONFIGURACION.boton_texto }}
                        </a>
                    </div>
                </div>
            </div>
        </template>
        <!-- Columns 3 -->
        <template v-else-if="bloque.KEY_TIPO === 'columns_3'">
            <div class="section ofrecemos-section" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#f5e8dc' })">
                <div class="ofrecemos-container">
                    <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <p class="section-subtitle text-center mb-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo" v-html="bloque.CONFIGURACION.subtitulo"></p>
                    <div class="ofrecemos-grid">
                        <div class="ofrecemos-row">
                            <div class="ofrecemos-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-3-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_icono" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-3-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_1_titulo">{{ bloque.CONFIGURACION.columna_1_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_1_texto" v-html="bloque.CONFIGURACION.columna_1_texto"></p>
                            </div>
                            <div class="ofrecemos-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-3-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_icono" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-3-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_2_titulo">{{ bloque.CONFIGURACION.columna_2_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_2_texto" v-html="bloque.CONFIGURACION.columna_2_texto"></p>
                            </div>
                            <div class="ofrecemos-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_3_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_3_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_3_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_3_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_3_titulo || 'Columna 3'" 
                                     class="columns-3-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_3_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_3_icono" 
                                     :alt="bloque.CONFIGURACION.columna_3_titulo || 'Columna 3'" 
                                     class="columns-3-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_3_titulo">{{ bloque.CONFIGURACION.columna_3_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_3_texto" v-html="bloque.CONFIGURACION.columna_3_texto"></p>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto_adicional">
                        <p class="columns-texto-adicional" v-html="bloque.CONFIGURACION.texto_adicional"></p>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link">
                        <a :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                           @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                           :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                           class="congreso-btn">
                            {{ bloque.CONFIGURACION.boton_texto }}
                        </a>
                    </div>
                </div>
            </div>
        </template>
        <!-- Columns 4 -->
        <template v-else-if="bloque.KEY_TIPO === 'columns_4'">
            <div class="section ofrecemos-section" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#f5e8dc' })">
                <div class="ofrecemos-container">
                    <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        {{ bloque.CONFIGURACION.titulo }}
                    </h3>
                    <p class="section-subtitle text-center mb-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo" v-html="bloque.CONFIGURACION.subtitulo"></p>
                    <div class="ofrecemos-grid">
                        <div class="columns-4-row">
                            <div class="columns-4-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_1_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-4-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_1_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_1_icono" 
                                     :alt="bloque.CONFIGURACION.columna_1_titulo || 'Columna 1'" 
                                     class="columns-4-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_1_titulo">{{ bloque.CONFIGURACION.columna_1_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_1_texto" v-html="bloque.CONFIGURACION.columna_1_texto"></p>
                            </div>
                            <div class="columns-4-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_2_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-4-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_2_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_2_icono" 
                                     :alt="bloque.CONFIGURACION.columna_2_titulo || 'Columna 2'" 
                                     class="columns-4-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_2_titulo">{{ bloque.CONFIGURACION.columna_2_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_2_texto" v-html="bloque.CONFIGURACION.columna_2_texto"></p>
                            </div>
                            <div class="columns-4-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_3_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_3_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_3_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_3_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_3_titulo || 'Columna 3'" 
                                     class="columns-4-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_3_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_3_icono" 
                                     :alt="bloque.CONFIGURACION.columna_3_titulo || 'Columna 3'" 
                                     class="columns-4-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_3_titulo">{{ bloque.CONFIGURACION.columna_3_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_3_texto" v-html="bloque.CONFIGURACION.columna_3_texto"></p>
                            </div>
                            <div class="columns-4-item" v-if="bloque.CONFIGURACION && ((bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_4_imagen) || (bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_4_icono))">
                                <img v-if="bloque.CONFIGURACION.variante === 'imagenes' && bloque.CONFIGURACION.columna_4_imagen" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_4_imagen" 
                                     :alt="bloque.CONFIGURACION.columna_4_titulo || 'Columna 4'" 
                                     class="columns-4-image">
                                <img v-else-if="bloque.CONFIGURACION.variante === 'iconos' && bloque.CONFIGURACION.columna_4_icono" 
                                     :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.columna_4_icono" 
                                     :alt="bloque.CONFIGURACION.columna_4_titulo || 'Columna 4'" 
                                     class="columns-4-icon">
                                <h3 class="ofrecemos-title" v-if="bloque.CONFIGURACION.columna_4_titulo">{{ bloque.CONFIGURACION.columna_4_titulo }}</h3>
                                <p class="ofrecemos-text" v-if="bloque.CONFIGURACION.columna_4_texto" v-html="bloque.CONFIGURACION.columna_4_texto"></p>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto_adicional">
                        <p class="columns-texto-adicional" v-html="bloque.CONFIGURACION.texto_adicional"></p>
                    </div>
                    <div class="text-center mt-4" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_texto && bloque.CONFIGURACION.boton_link">
                        <a :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                           @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                           :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                           class="congreso-btn">
                            {{ bloque.CONFIGURACION.boton_texto }}
                        </a>
                    </div>
                </div>
            </div>
        </template>
        <!-- Video YouTube -->
        <template v-else-if="bloque.KEY_TIPO === 'video_youtube'">
            <div class="video-section">
                <div class="video-container">
                    <iframe
                        :src="obtener_url_embed(bloque.CONFIGURACION.video_url)"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </template>
        <!-- Tarjeta Centrada / Texto Centrado -->
        <template v-else-if="bloque.KEY_TIPO === 'texto_centrado'">
            <!-- Variante Tarjeta -->
            <div v-if="!bloque.CONFIGURACION || !bloque.CONFIGURACION.variante || bloque.CONFIGURACION.variante === 'tarjeta'" class="section texto-centrado-section overflow-hidden" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="container">
                    <div class="texto-centrado-wrapper" :style="generar_variables_css(bloque)">
                        <div class="brand-wrapper">
                            <img class="shape" src="assets/images/4-removebg-preview.png" alt="Shape">
                            <div class="section-title shape-none">
                                <h6 class="sub-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo">{{ bloque.CONFIGURACION.subtitulo }}</h6>
                                <h2 class="main-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h2>
                                <p v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.texto" v-html="bloque.CONFIGURACION.texto"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Variante Imagen -->
            <div v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'imagen'" class="section texto-centrado-section overflow-hidden" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="container">
                    <div class="texto-centrado-wrapper" :style="generar_variables_css(bloque)">
                        <div class="section-title shape-none">
                            <h2 class="main-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h2>
                            <div class="texto-centrado-imagen" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo">
                                <a v-if="bloque.CONFIGURACION.url_elemento && bloque.CONFIGURACION.url_elemento.trim() !== ''" :href="bloque.CONFIGURACION.url_elemento" target="_blank" style="display: inline-block; transition: transform 0.3s ease;" @mouseenter="$event.currentTarget.style.transform = 'scale(1.05)'" @mouseleave="$event.currentTarget.style.transform = 'scale(1)'">
                                    <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" :alt="bloque.CONFIGURACION.titulo || 'Imagen'" style="transition: transform 0.3s ease;" />
                                </a>
                                <img v-else :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo" :alt="bloque.CONFIGURACION.titulo || 'Imagen'" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Variante Icono -->
            <div v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'icono'" class="section texto-centrado-section overflow-hidden" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="container">
                    <div class="texto-centrado-wrapper" :style="generar_variables_css(bloque)">
                        <div class="section-title shape-none">
                            <h2 class="main-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h2>
                            <div class="texto-centrado-icono" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.icono_archivo">
                                <a v-if="bloque.CONFIGURACION.url_elemento && bloque.CONFIGURACION.url_elemento.trim() !== ''" :href="bloque.CONFIGURACION.url_elemento" target="_blank" style="display: inline-block; transition: transform 0.3s ease;" @mouseenter="$event.currentTarget.style.transform = 'scale(1.05)'" @mouseleave="$event.currentTarget.style.transform = 'scale(1)'">
                                    <img :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_archivo" :alt="bloque.CONFIGURACION.titulo || 'Icono'" style="transition: transform 0.3s ease;" />
                                </a>
                                <img v-else :src="'<?=$global_public_repo ?>/' + bloque.CONFIGURACION.icono_archivo" :alt="bloque.CONFIGURACION.titulo || 'Icono'" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Variante Botón -->
            <div v-else-if="bloque.CONFIGURACION && bloque.CONFIGURACION.variante === 'boton'" class="section acreditado-section b" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || '#102E16' })">
                <div class="acreditado-container">
                    <p class="title-energia" style="font-size: 43px;" v-if="bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</p>
                    <a v-if="validar_boton(bloque.CONFIGURACION)" 
                       :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : construir_url_boton(bloque.CONFIGURACION))" 
                       @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                       :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')" 
                       class="congreso-btn" style="margin-top: 0px;">{{ bloque.CONFIGURACION.boton_texto }}</a>
                </div>
            </div>
        </template>
        <!-- Hero -->
        <template v-else-if="bloque.KEY_TIPO === 'hero'">
            <div class="slider-section slider-active section" :style="generar_variables_css(bloque)">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide animation-style-01 single-slider d-flex align-items-center" :style="{'background-image': (bloque.CONFIGURACION && bloque.CONFIGURACION.imagen_archivo) ? 'url(' + ('<?=$global_public_repo ?>/' + bloque.CONFIGURACION.imagen_archivo) + ')' : 'none'}">
                            <div class="congreso-overlay"></div>
                            <div class="congreso-content-container">
                                <h1 class="hero-titulo-texto" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h1>
                                <p class="congreso-subtitulo" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo" v-html="bloque.CONFIGURACION.subtitulo"></p>
                                <a v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_link && bloque.CONFIGURACION.boton_texto" 
                                   :href="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '#' : bloque.CONFIGURACION.boton_link)" 
                                   @click="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? ($event.preventDefault(), abrir_modal_contacto_pdf(bloque.ID)) : null)"
                                   :target="(bloque.CONFIGURACION.boton_tipo === 'pdf' ? '' : '_blank')"
                                   class="congreso-inscribete-btn">{{ bloque.CONFIGURACION.boton_texto }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <!-- Grid Imagen Overlay -->
        <template v-else-if="bloque.KEY_TIPO === 'grid_imagen_overlay'">
            <div class="section section-padding" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="container">
                    <div class="section-title" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">
                        <h2 class="main-title">{{ bloque.CONFIGURACION.titulo }}</h2>
                    </div>
                    <div class="courses-wrapper">
                        <div class="integralffl row d-flex justify-content-around gx-xxl-5 courses-section">
                            <div class="col-lg-4 col-sm-6" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.overlay_1_imagen">
                                <div class="single-courses">
                                    <a href="#" class="courses-images diplomados-card enfoque-integral-card d-flex justify-content-center align-items-center p-4 position-relative" :style="'background-image: url(' + ('<?=$global_public_repo ?>/' + bloque.CONFIGURACION.overlay_1_imagen) + '); background-size: cover; background-position: center;'">
                                        <div class="position-absolute" :style="'top: 0; left: 0; right: 0; bottom: 0; background-color: ' + obtener_color_overlay(bloque.CONFIGURACION.overlay_fondo_color) + ';'"></div>
                                        <p class="position-relative" style="z-index: 1;" v-if="bloque.CONFIGURACION.overlay_1_texto">{{ bloque.CONFIGURACION.overlay_1_texto }}</p>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.overlay_2_imagen">
                                <div class="single-courses">
                                    <a href="#" class="courses-images diplomados-card enfoque-integral-card d-flex justify-content-center align-items-center p-4 position-relative" :style="'background-image: url(' + ('<?=$global_public_repo ?>/' + bloque.CONFIGURACION.overlay_2_imagen) + '); background-size: cover; background-position: center;'">
                                        <div class="position-absolute" :style="'top: 0; left: 0; right: 0; bottom: 0; background-color: ' + obtener_color_overlay(bloque.CONFIGURACION.overlay_fondo_color) + ';'"></div>
                                        <p class="position-relative" style="z-index: 1;" v-if="bloque.CONFIGURACION.overlay_2_texto">{{ bloque.CONFIGURACION.overlay_2_texto }}</p>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.overlay_3_imagen">
                                <div class="single-courses">
                                    <a href="#" class="courses-images diplomados-card enfoque-integral-card d-flex justify-content-center align-items-center p-4 position-relative" :style="'background-image: url(' + ('<?=$global_public_repo ?>/' + bloque.CONFIGURACION.overlay_3_imagen) + '); background-size: cover; background-position: center;'">
                                        <div class="position-absolute" :style="'top: 0; left: 0; right: 0; bottom: 0; background-color: ' + obtener_color_overlay(bloque.CONFIGURACION.overlay_fondo_color) + ';'"></div>
                                        <p class="position-relative" style="z-index: 1;" v-if="bloque.CONFIGURACION.overlay_3_texto">{{ bloque.CONFIGURACION.overlay_3_texto }}</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <!-- Carrusel -->
        <template v-else-if="bloque.KEY_TIPO === 'carousel'">
            <div class="section carousel-container-wrapper" :style="generar_estilos_completos(bloque, { backgroundColor: (bloque.CONFIGURACION && bloque.CONFIGURACION.fondo_color) || 'transparent' })">
                <div class="carousel-container">
                    <div :id="'carousel-' + bloque.ID + '-' + index" class="swiper carousel-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" v-for="(imagen, imgIndex) in obtener_imagenes_carousel(bloque.CONFIGURACION)" :key="'carousel-img-' + bloque.ID + '-' + imgIndex">
                                <img :src="'<?=$global_public_repo ?>/' + imagen" :alt="'Imagen ' + (imgIndex + 1)" />
                            </div>
                        </div>
                        <div v-if="obtener_imagenes_carousel(bloque.CONFIGURACION).length > 1" class="swiper-button-next" :class="'carousel-next-' + bloque.ID + '-' + index"></div>
                        <div v-if="obtener_imagenes_carousel(bloque.CONFIGURACION).length > 1" class="swiper-button-prev" :class="'carousel-prev-' + bloque.ID + '-' + index"></div>
                        <div v-if="obtener_imagenes_carousel(bloque.CONFIGURACION).length > 1" class="swiper-pagination" :class="'carousel-pagination-' + bloque.ID + '-' + index"></div>
                    </div>
                </div>
            </div>
        </template>
        <!-- Selector Modalidad -->
        <template v-else-if="bloque.KEY_TIPO === 'selector_modalidad'">
            <div class="section fechas-section" :style="generar_variables_css(bloque)">
                <div class="fechas-container">
                    <div class="fecha-selector-container">
                        <h3 class="section-title-landing m-0 pb-2" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.titulo">{{ bloque.CONFIGURACION.titulo }}</h3>
                        <p class="section-subtitle" v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.subtitulo">{{ bloque.CONFIGURACION.subtitulo }}</p>
                        <div class="fecha-checkbox-group">
                            <label class="fecha-checkbox" v-for="(opcion, index) in obtener_opciones_fechas(bloque.CONFIGURACION)" :key="'fecha-radio-' + index">
                                <input type="radio" :name="'modalidad-' + bloque.ID" :value="'fecha_' + opcion.index" v-model="fecha_seleccionada" class="fecha-input">
                                <span class="fecha-label">
                                    {{ opcion.fecha }}<br>({{ opcion.hora }})
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="fechas-grid">
                        <div class="fechas-item" v-for="(opcion, index) in obtener_opciones_fechas(bloque.CONFIGURACION)" :key="'fecha-bloque-' + index" v-show="fecha_seleccionada === 'fecha_' + opcion.index">
                            <div class="fecha-icono">
                                <img :src="obtener_imagen_modalidad(opcion.tipo)" :alt="opcion.tipo === 'presencial' ? 'Presencial' : 'En línea'" class="icono-fecha">
                            </div>
                            <p class="section-subtitle-fechas">{{ opcion.tipo === 'presencial' ? 'Presencial' : 'En línea' }}</p>
                            <p class="fechas-info">
                                {{ opcion.respuesta_lugar }}<br>
                                <b>Horario:</b> {{ opcion.respuesta_horario }}<br>
                                <b>Número de clases =</b> {{ opcion.respuesta_numero_clases }}
                            </p>
                        </div>
                        <div class="fechas-item" v-for="(opcion, index) in obtener_opciones_vista_previa(bloque.CONFIGURACION)" :key="'fecha-preview-' + index" v-show="!fecha_seleccionada">
                            <div class="fecha-icono">
                                <img :src="obtener_imagen_modalidad(opcion.tipo)" :alt="opcion.tipo === 'presencial' ? 'Presencial' : 'En línea'" class="icono-fecha">
                            </div>
                            <p class="section-subtitle-fechas">{{ opcion.tipo === 'presencial' ? 'Presencial' : 'En línea' }}</p>
                            <p class="fechas-info">
                                {{ opcion.respuesta_lugar }}<br>
                                <b>Horario:</b> {{ opcion.respuesta_horario }}<br>
                                <b>Número de clases =</b> {{ opcion.respuesta_numero_clases }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </template>
    <template v-for="bloque in bloques">
        <div v-if="bloque.CONFIGURACION && bloque.CONFIGURACION.boton_tipo === 'pdf'" 
             :key="'modal-' + bloque.ID"
             class="modal fade" 
             :id="'ModalContactoPDF-' + bloque.ID" 
             tabindex="-1" 
             :aria-labelledby="'ModalContactoPDFLabel-' + bloque.ID" 
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-ffl-clean">
                    <div class="modal-ffl-header-clean">
                        <div class="form-logo-header-clean" style="text-align:center;">
                            <img src="assets/images/logo-claro.png" alt="logo-ffl">
                        </div>
                        <h2 class="titulo-form-clean">Programa de Salud y Nutrición Integral</h2>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    </div>
                    <div class="modal-ffl-body-clean" :id="'vue-content-modal-pdf-' + bloque.ID">
                        <form @submit.prevent="enviar_mensaje_modal_pdf(bloque.ID)" class="form-c-cuerpo" v-if="formularios_modales_pdf[bloque.ID]">
                            <div class="apartado-info-clean">
                                <label class="txt-title-clean" :for="'contact-name-' + bloque.ID">Nombre Completo</label>
                                <input :id="'contact-name-' + bloque.ID" type="text" name="name" v-model="formularios_modales_pdf[bloque.ID].name" class="input-form-modal-clean" required>
                            </div>
                            <div class="apartado-info-clean">
                                <label class="txt-title-clean" :for="'contact-email-' + bloque.ID">Correo Electrónico</label>
                                <input :id="'contact-email-' + bloque.ID" type="email" name="email" v-model="formularios_modales_pdf[bloque.ID].email" class="input-form-modal-clean" required>
                            </div>
                            <div class="apartado-info-clean">
                                <label class="txt-title-clean" :for="'contact-phone-' + bloque.ID">Teléfono</label>
                                <div class="flex-tel-clean" style="display: flex; gap: 0.5rem; align-items: center;">
                                    <div class="dp-lada-clean" style="position: relative; min-width: 120px;">
                                        <div class="btn-des-lada-clean" @click="toggle_menu_ladas_modal_pdf(bloque.ID)">
                                            <div class="op-selec-clean">
                                                <div v-if="pais_seleccionado_modal_pdf && pais_seleccionado_modal_pdf[bloque.ID]" class="lada-selec-clean">
                                                    <img class="flag-pais-clean" v-if="pais_seleccionado_modal_pdf[bloque.ID]" :src="'https://flagcdn.com/h40/' + pais_seleccionado_modal_pdf[bloque.ID].codigo.toLowerCase() + '.png'" alt="Bandera">
                                                    <span class="lada-pais-clean" v-if="pais_seleccionado_modal_pdf[bloque.ID]">{{ pais_seleccionado_modal_pdf[bloque.ID].pais_lada }}</span>
                                                </div>
                                                <span v-else>---</span>
                                            </div>
                                            <div class="icon-dp-clean">
                                                <i :class="(menu_ladas_visible_modal_pdf && menu_ladas_visible_modal_pdf[bloque.ID]) ? 'fa-solid fa-angle-up' : 'fa-solid fa-angle-down'"></i>
                                            </div>
                                        </div>
                                        <div class="menu-list-ladas-clean" v-show="menu_ladas_visible_modal_pdf && menu_ladas_visible_modal_pdf[bloque.ID]" style="position: absolute; bottom: 100%; left: 0; z-index: 9999; background: #fff; width: 260px; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); padding: 0; margin-bottom: 5px;">
                                            <div class="search-container" style="padding: 0.5rem; border-bottom: 1px solid #eee;">
                                                <input type="text" :value="busqueda_pais_modal_pdf[bloque.ID] || ''" @input="busqueda_pais_modal_pdf[bloque.ID] = $event.target.value" placeholder="Buscar país..." class="search-input" style="width: 100%; border-radius: 8px; border: 1px solid #eee; padding: 0.4rem;">
                                            </div>
                                            <div v-if="is_loading_paises_modal_pdf && is_loading_paises_modal_pdf[bloque.ID]" class="loading-text" style="padding: 0.5rem;">Cargando países...</div>
                                            <div v-else-if="error_paises_modal_pdf && error_paises_modal_pdf[bloque.ID]" class="error-text" style="padding: 0.5rem;">{{ error_paises_modal_pdf[bloque.ID] }}</div>
                                            <ul class="custom-list-clean" v-else>
                                                <li class="op-lada-clean"
                                                    v-for="(paisInfo, index) in (paises_filtrados_modal_pdf(bloque.ID) || [])"
                                                    :key="paisInfo.id"
                                                    @click="select_pais_modal_pdf(bloque.ID, paisInfo)"
                                                    :class="{ 'selected-pais-lada-clean': pais_seleccionado_modal_pdf && pais_seleccionado_modal_pdf[bloque.ID] && pais_seleccionado_modal_pdf[bloque.ID].id === paisInfo.id }">
                                                    <img class="flag-pais-clean" :src="'https://flagcdn.com/h40/' + paisInfo.codigo.toLowerCase() + '.png'" :alt="'Bandera de ' + paisInfo.pais_nombre">
                                                    <span class="lada-pais-clean">({{ paisInfo.pais_lada }})</span>
                                                    <span class="nombre-pais-clean" style="margin-left: 0.5rem;">{{ paisInfo.pais_nombre }}</span>
                                                </li>
                                                <li v-if="(!paises_filtrados_modal_pdf(bloque.ID) || paises_filtrados_modal_pdf(bloque.ID).length === 0) && (!is_loading_paises_modal_pdf || !is_loading_paises_modal_pdf[bloque.ID])" class="no-results" style="padding: 0.5rem; color: #888;">
                                                    No se encontraron países
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <input class="input-tel-form-clean" :id="'contact-phone-' + bloque.ID" type="text" name="phone" v-model="formularios_modales_pdf[bloque.ID].phone" maxlength="10" required
                                        @keypress="validar_telefono_modal_pdf" @input="limpiar_telefono_modal_pdf"
                                        @paste.prevent="$event.clipboardData.getData('Text').replace(/\D/g, '') && ($event.target.value = $event.clipboardData.getData('Text').replace(/\D/g, ''))"
                                        inputmode="numeric" pattern="[0-9]*">
                                </div>
                            </div>
                            <button type="submit" class="btn-enviar-form-clean">Descargar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
