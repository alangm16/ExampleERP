<body>
    <div class="main-wrapper">
        <div class="overlay"></div>

        <div class="custom-banner-section">
            <div class="custom-banner-container">
            </div>
        </div>

        <div class="section section-padding-02" style="background: white;">
            <div class="container" id="vue-app-tienda" v-cloak>

                <!-- Loading indicator -->
                <div v-if="loading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3">Cargando cursos...</p>
                </div>

                <!-- Tabs Navigation (Selector) -->
                <div v-if="!loading" class="tabs-container mb-4">
                    <nav class="tabs-nav">
                        <ul class="tabs-list">
                            <li class="tab" :class="{ 'active': activeTab === 'Teoricos' }">
                                <a href="#" class="tab-button" @click.prevent="switchTab($event, 'Teoricos')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-book-open-icon lucide-book-open"><path d="M12 7v14"/>
                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                                    </svg>
                                    <span class="tab-text">Teóricos</span>
                                </a>
                            </li>
                            <li class="tab" :class="{ 'active': activeTab === 'Practicos' }">
                                <a href="#" class="tab-button" @click.prevent="switchTab($event, 'Practicos')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-utensils-icon lucide-utensils"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
                                    <path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                                    <span class="tab-text">Prácticos</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!--Textos segun la activeTab del curso que comprara-->
                <section class="section-padding-unique course tabcontent" v-show="activeTab === 'Teoricos' && !loading" style="padding: 0px 0;" id="Teoricos">
                    <div class="custom-banner-content-unique">
                        <h1 class="custom-main-title">Cursos</h1>
                    </div>
                </section>
                <section class="section-padding-unique course tabcontent" v-show="activeTab === 'Practicos' && !loading" style="padding: 0px 0;" id="Practicos">
                            <div class="custom-banner-content-unique">
                                <h1 class="custom-main-title">Talleres</h1>
                            </div>
                </section>

                <div class="section section-padding-02" style="background: white;">
                    <div class="container" id="vue-app-tienda">

                        <div class="tienda-search" v-if="!loading">
                            <div class="courses-search">
                                <input v-model="search_query" type="text" placeholder="Buscar cursos por nombre, autor o categoría">
                                <button type="button" aria-label="Buscar">
                                    <i class="icofont-search"></i>
                                </button>
                            </div>
                        </div>


                        <!-- Teoricos Tab Content -->
                        <section class="section-padding course tabcontent" v-show="activeTab === 'Teoricos' && !loading" style="padding: 20px 0;" id="Teoricos">
                            <div class="container">
                                <div class="row gx-4 gy-4">
                                    <div class="col-lg-4 col-md-6" v-for="curso in cursosFiltrados" :key="curso.ID">
                                        <div class="card-curso">
                                            <div class="card-curso-img">
                                                <a :href="get_link_curso(curso)">
                                                    <img :src="curso.IMAGEN ? ('<?= $global_public_repo ?>/' + curso.IMAGEN) : 'assets/images/courses/courses-1.jpg'" @error="manejar_error_imagen($event)" alt="Cursos y Talleres">
                                                </a>
                                                <span class="card-curso-badge" :class="obtener_clase_badge(curso) + ' !important'" v-if="obtener_etiqueta_curso(curso)">{{ obtener_etiqueta_curso(curso) }}</span>
                                            </div>
                                            <div class="card-curso-body card-curso-layout">
                                                <h5 class="card-curso-title">
                                                    <a :href="get_link_curso(curso)">{{ curso.NOMBRE }}</a>
                                                </h5>
                                                <ul class="card-curso-info">
                                                <template v-if="esFechaPasada(curso.PROXIMA_FECHA)">

                                                    <li v-if="curso.DURACION">
                                                        <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                    </li>

                                                    <li v-if="curso.PROXIMA_FECHA" class="texto-tachado">
                                                        <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                    </li>

                                                     <li class="info-vencida">
                                                        <i class="fa fa-exclamation-triangle"></i> La fecha del curso ya pasó
                                                    </li>

                                                </template>

                                                <template v-else>
                                                    <li v-if="curso.DURACION">
                                                        <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                    </li>
                                                    <li v-if="curso.PROXIMA_FECHA">
                                                        <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                    </li>
                                                </template>

                                            </ul>


                                                
                                                <div class="card-curso-prices" v-if="mostrar_descuento(curso)">
                                                    <span class="card-curso-descuento">{{ format_discount(curso.PORCENTAJE_DESCUENTO) }} dto.</span>
                                                    <span class="card-curso-price-old">{{ format_currency(curso.PRECIO_ORIGINAL) }}</span>
                                                </div>
                                                <button type="button" class="card-curso-btn" @click="ir_a_curso(curso)">
                                                    <i :class="es_curso_gratuito(curso) ? 'fa fa-gift' : 'icofont-cart'"></i>
                                                    {{ texto_boton_curso(curso) }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="cursosFiltrados.length === 0">
                                        <div class="tienda-empty">
                                            <div class="tienda-empty-card">
                                                <i class="fa fa-search"></i>
                                                <h4 class="pb-2">No encontramos resultados</h4>
                                                <p>Intenta con otro término o limpia tu búsqueda.</p>
                                                <button type="button" class="btn" @click="search_query = ''">Limpiar búsqueda</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Practicos Tab Content -->
                        <section class="section-padding course tabcontent" v-show="activeTab === 'Practicos' && !loading" style="padding: 20px 0;" id="Practicos">
                            <div class="container">
                                <div class="row gx-4 gy-4">
                                    <div class="col-lg-4 col-md-6" v-for="curso in cursosFiltrados" :key="curso.ID">
                                        <div class="card-curso">
                                            <div class="card-curso-img">
                                                <a :href="get_link_curso(curso)">
                                                    <img :src="curso.IMAGEN ? ('<?= $global_public_repo ?>/' + curso.IMAGEN) : 'assets/images/courses/courses-1.jpg'" @error="manejar_error_imagen($event)" alt="courses">
                                                </a>
                                                <span class="card-curso-badge" :class="obtener_clase_badge(curso)" v-if="obtener_etiqueta_curso(curso)">{{ obtener_etiqueta_curso(curso) }}</span>
                                            </div>
                                            <div class="card-curso-body card-curso-layout">
                                                <h5 class="card-curso-title">
                                                    <a :href="get_link_curso(curso)">{{ curso.NOMBRE }}</a>
                                                </h5>
                                                <ul class="card-curso-info">
    
                                                <template v-if="esFechaPasada(curso.PROXIMA_FECHA)">
                                                    
                                                    <li v-if="curso.DURACION">
                                                        <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                    </li>

                                                    <li v-if="curso.PROXIMA_FECHA" class="texto-tachado">
                                                        <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                    </li>

                                                    <li class="info-vencida">
                                                        <i class="fa fa-exclamation-triangle"></i> La fecha del curso ya pasó
                                                    </li>
                                                </template>

                                                <template v-else>
                                                    <li v-if="curso.DURACION">
                                                        <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                    </li>
                                                    <li v-if="curso.PROXIMA_FECHA">
                                                        <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                    </li>
                                                </template>

                                            </ul>

                                                <div class="card-curso-prices" v-if="mostrar_descuento(curso)">
                                                    <span class="card-curso-descuento">{{ format_discount(curso.PORCENTAJE_DESCUENTO) }} dto.</span>
                                                    <span class="card-curso-price-old">{{ format_currency(curso.PRECIO_ORIGINAL) }}</span>
                                                </div>
                                                <button type="button" class="card-curso-btn" @click="ir_a_curso(curso)">
                                                    <i :class="es_curso_gratuito(curso) ? 'fa fa-gift' : 'icofont-cart'"></i>
                                                    {{ texto_boton_curso(curso) }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="cursosFiltrados.length === 0">
                                        <div class="tienda-empty">
                                            <div class="tienda-empty-card">
                                                <i class="fa fa-search"></i>
                                                <h4 class="pb-2">No encontramos resultados</h4>
                                                <p>Intenta con otro término o limpia tu búsqueda.</p>
                                                <button type="button" class="btn" @click="search_query = ''">Limpiar búsqueda</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Masterclass Tab Content -->
                        <section class="section-padding course tabcontent" v-show="activeTab === 'Masterclass' && !loading" style="padding: 20px 0;" id="Masterclass">
                            <div class="container">
                                <div class="row gx-4 gy-4">
                                    <div class="col-lg-4 col-md-6" v-for="curso in cursosFiltrados" :key="curso.ID">
                                        <div class="card-curso">
                                            <div class="card-curso-img">
                                                <a :href="get_link_curso(curso)">
                                                    <img :src="curso.IMAGEN ? ('<?= $global_public_repo ?>/' + curso.IMAGEN) : 'assets/images/courses/courses-1.jpg'" @error="manejar_error_imagen($event)" alt="courses">
                                                </a>
                                                <span class="card-curso-badge" :class="obtener_clase_badge(curso)" v-if="obtener_etiqueta_curso(curso)">{{ obtener_etiqueta_curso(curso) }}</span>
                                            </div>
                                            <div class="card-curso-body card-curso-layout">
                                                <h5 class="card-curso-title">
                                                    <a :href="get_link_curso(curso)">{{ curso.NOMBRE }}</a>
                                                </h5>
                                                <ul class="card-curso-info">
    
                                                    <template v-if="esFechaPasada(curso.PROXIMA_FECHA)">
                                                        
                                                        <li v-if="curso.DURACION">
                                                            <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                        </li>

                                                        <li v-if="curso.PROXIMA_FECHA" class="texto-tachado">
                                                            <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                        </li>

                                                         <li class="info-vencida">
                                                            <i class="fa fa-exclamation-triangle"></i> La fecha del curso ya pasó
                                                        </li>
                                                        
                                                    </template>

                                                    <template v-else>
                                                        <li v-if="curso.DURACION">
                                                            <i class="fa fa-clock"></i> {{ curso.DURACION }}
                                                        </li>
                                                        <li v-if="curso.PROXIMA_FECHA">
                                                            <i class="fa fa-calendar"></i> {{ formatearFechaLarga(curso.PROXIMA_FECHA) }}
                                                        </li>
                                                    </template>

                                                </ul>
                                                <div class="card-curso-prices" v-if="mostrar_descuento(curso)">
                                                    <span class="card-curso-descuento">{{ format_discount(curso.PORCENTAJE_DESCUENTO) }} dto.</span>
                                                    <span class="card-curso-price-old">{{ format_currency(curso.PRECIO_ORIGINAL) }}</span>
                                                </div>
                                                <button type="button" class="card-curso-btn" @click="ir_a_curso(curso)">
                                                    <i :class="es_curso_gratuito(curso) ? 'fa fa-gift' : 'icofont-cart'"></i>
                                                    {{ texto_boton_curso(curso) }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="cursosFiltrados.length === 0">
                                        <div class="tienda-empty">
                                            <div class="tienda-empty-card">
                                                <i class="fa fa-search"></i>
                                                <h4 class="pb-2">No encontramos resultados</h4>
                                                <p>Intenta con otro término o limpia tu búsqueda.</p>
                                                <button type="button" class="btn" @click="search_query = ''">Limpiar búsqueda</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .badge-success {
            background-color: #28a745;
            color: #ffffff;
        }
        .text-success {
            color: #28a745 !important;
        }
    </style>

<script>
    (function () {
    function getTargetTab() {
        const params = new URLSearchParams(window.location.search);
        const tab = params.get('tab') || (location.hash ? location.hash.slice(1) : null);
        const valid = ['Teoricos', 'Practicos'];
        return (tab && valid.includes(tab)) ? tab : null;
    }

    function tryActivateTab() {
        const target = getTargetTab();
        if (!target) return true;
        const root = document.getElementById('vue-app-tienda') || document;
        const spans = root.querySelectorAll('.tabs-list .tab .tab-text');
        for (const span of spans) {
        if (span.textContent.trim().toLowerCase() === target.toLowerCase()) {
            const a = span.closest('a.tab-button');
            if (a) {
            a.click()
            return true;
            }
        }
        }
        return false;
    }

    function init() {
        if (!tryActivateTab()) {
        let tries = 0, maxTries = 20;
        const iv = setInterval(() => {
            tries++;
            if (tryActivateTab() || tries >= maxTries) clearInterval(iv);
        }, 150);
        }
    }

    if (document.readyState !== 'loading') init();
    else document.addEventListener('DOMContentLoaded', init);

    window.addEventListener('hashchange', tryActivateTab);
    })();
</script>
</body>
