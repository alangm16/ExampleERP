<div id="vue-challenges" class="challenges-container" v-cloak>

    <div class="layout-challenges">
        <!-- Menú lateral -->
        <aside class="menu-lateral-container">
            <?php include_once $ref_rel . "menu-lateral.php"; ?>
        </aside>

        <main class="contenido-challenges">

            <!-- Header Section -->
            <div class="challenges-header">
                <div class="header-content">
                    <div class="trophy-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="64" height="64">
                            <path fill="#F1928D"
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                    </div>
                    <h1 class="main-title">Blogui Challenge</h1>
                    <p class="main-subtitle">Participa en nuestros desafíos de escritura y demuestra tu talento. Cada
                        mes nuevos retos con premios increíbles.</p>

                    <!-- How to Participate Section -->
                    <div class="how-to-participate">
                        <button class="btn-how-to-participate" @click="abrirModalAyuda">
                            ¿Cómo participar?
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filtro principal: Tabs en carrusel -->
            <div class="challenges-categories-filter">
                <div class="filter-container">

                    <button class="filter-arrow filter-arrow-left" @click="scrollLeft">
                        ‹
                    </button>

                    <div class="filter-scroll-container" ref="filterScroll">
                        <ul class="menu-categories-challenges">

                            <li>
                                <a :class="{ 'active-category': tabActual === 'todos' }" @click="setTab('todos')">
                                    Todos
                                </a>
                            </li>

                            <li>
                                <a :class="{ 'active-category': tabActual === 'activos' }" @click="setTab('activos')">
                                    Activos
                                </a>
                            </li>

                            <li>
                                <a :class="{ 'active-category': tabActual === 'finalizados' }"
                                    @click="setTab('finalizados')">
                                    Finalizados
                                </a>
                            </li>

                        </ul>
                    </div>

                    <button class="filter-arrow filter-arrow-right" @click="scrollRight">
                        ›
                    </button>

                </div>
            </div>

            <!-- Filtro de categorías: en dropdown -->
            <div class="challenges-wrapper">
                <div class="section-header">
                    <div class="section-tabs">
                        <!-- 
                        <h2 class="section-challenge-title tab-title"
                            :class="{ active: tabActual === 'todos' }"
                            @click="tabActual = 'todos'">
                            Todos
                        </h2>

                        <h2 class="section-challenge-title tab-title"
                            :class="{ active: tabActual === 'activos' }"
                            @click="tabActual = 'activos'">
                            Activos
                        </h2>

                        
                        <h2 class="section-challenge-title tab-title"
                            :class="{ active: tabActual === 'finalizados' }"
                            @click="tabActual = 'finalizados'">
                            Finalizados
                        </h2>
                        

                        <span v-if="tabActual === 'todos'" class="active-badge">
                            {{ challenges_total }}
                        </span>

                        <span v-if="tabActual === 'activos'" class="active-badge">
                            {{ challenges_activos }}
                        </span>

                        <span v-if="tabActual === 'finalizados'" class="finished-badge">
                            {{ challenges_finalizados }}
                        </span>
                        -->
                    </div>

                    <div class="section-actions">
                        <button class="btn btn-primary" @click.prevent="abrirModalCrearChallenge">
                            <i class="fa fa-plus"></i> Crea tu propio Challenge
                        </button>

                        <!-- Dropdown de categorías -->
                        <div v-if="mostrarFiltroCategorias" class="categories-dropdown" ref="categoriesDropdown"
                            style="padding-left: 10px;">
                            <div class="categories-dropdown-wrapper">
                                <button class="categories-button" @click="toggleCategorias">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="3" y1="12" x2="21" y2="12" />
                                        <line x1="3" y1="6" x2="21" y2="6" />
                                        <line x1="3" y1="18" x2="21" y2="18" />
                                    </svg>
                                    Categorías
                                </button>

                                <div v-if="mostrarDropdownCategorias" class="categories-menu">
                                    <ul class="categories-list">

                                        <li @click="filtrarPorCategoria(null)">
                                            <span>Todos</span>
                                            <small>({{ totalChallengesActuales }})</small>
                                        </li>

                                        <li v-for="categoria in categoriasDelTabActual" :key="categoria"
                                            @click="filtrarPorCategoria(categoria)">
                                            <span>{{ categoria }}</span>
                                            <small>({{ contarPorCategoria(categoria) }})</small>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Challenges Activos Section -->
            <div v-show="tabActual === 'activos'" class="challenges-section">
                <div v-if="challengesActivos.length > 0" class="challenges-grid"
                    :class="{ 'single-challenge': challengesActivos.length === 1, 'two-challenges': challengesActivos.length === 2 }">
                    <div v-for="challenge in challengesActivos" :key="challenge.ID" class="challenge-card"
                        @click="verDetalles(challenge.ID)">
                        <!-- Image Section (60%) -->
                        <div class="challenge-image-section">
                            <!-- Status Badge -->
                            <div class="status-badge">
                                <span>{{challenge.ESTADO === 'activo' ? 'Activo' : 'Inactivo'}}</span>
                            </div>

                            <!-- Category Badge -->
                            <div class="category-badge">
                                <span>{{challenge.CATEGORIA_NOMBRE}}</span>
                            </div>

                            <!-- Share Button Corner -->
                            <button class="btn-share-corner" @click.stop="compartirChallenge(challenge)"
                                title="Compartir challenge">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17,8 12,3 7,8"></polyline>
                                    <line x1="12" x2="12" y1="3" y2="15"></line>
                                </svg>
                            </button>

                            <!-- Challenge Image -->
                            <div class="challenge-image-placeholder"
                                :style="challenge.IMAGEN ? { backgroundImage: 'url(' + challenge.IMAGEN + ')', backgroundSize: 'cover', backgroundPosition: 'center' } : {}">
                                <div class="image-content" v-if="!challenge.IMAGEN">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48">
                                        <path fill="#F1928D"
                                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Content Section (40%) -->
                        <div class="challenge-content-section">
                            <h3 class="challenge-title">{{challenge.TITULO}}</h3>
                            <p class="challenge-description">{{challenge.DESCRIPCION}}</p>

                            <!-- Stats Row -->
                            <div class="challenge-stats-row">
                                <div class="stat-item" @click.stop="openParticipantesModal(challenge.ID)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span class="stat-number">{{challenge.PARTICIPANTES}}</span>
                                    <span class="stat-text">participantes</span>
                                </div>
                                <div class="stat-item" @click.stop="buscarPorTag(challenge.TAG)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14,2 14,8 20,8"></polyline>
                                        <line x1="16" x2="8" y1="13" y2="13"></line>
                                        <line x1="16" x2="8" y1="17" y2="17"></line>
                                        <polyline points="10,9 9,9 8,9"></polyline>
                                    </svg>
                                    <span class="stat-number">{{challenge.PUBLICACIONES}}</span>
                                    <span class="stat-text">publicaciones</span>
                                </div>
                            </div>

                            <!-- Bottom Row -->
                            <div class="challenge-bottom-row">
                                <div class="challenge-info-left">
                                    <div class="challenge-tag" @click.stop="buscarPorTag(challenge.TAG)">
                                        {{challenge.TAG}}</div>
                                </div>
                                <button class="challenge-button-small"
                                    :class="{ 'btn-inscribed': is_user_inscribed(challenge.ID) }"
                                    @click.stop="verDetalles(challenge.ID)">
                                    {{ is_user_inscribed(challenge.ID) ? 'Inscrito' : 'Ver detalles' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mensaje cuando no hay challenges activos -->
                <div v-else class="no-challenges-message">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="64" height="64"
                        style="opacity: 0.3;">
                        <path fill="#F1928D"
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                    <p class="no-challenges-text">No hay challenges activos en este momento</p>
                    <p class="no-challenges-subtext">Vuelve pronto para nuevos desafíos o crea tu propio challenge</p>
                </div>
            </div>

            <!-- Challenges Finalizados Section -->
            <div v-show="tabActual === 'finalizados'" class="challenges-section">
                <div v-if="challengesFinalizados.length > 0" class="challenges-grid"
                    :class="{ 'single-challenge': challengesFinalizados.length === 1, 'two-challenges': challengesFinalizados.length === 2 }">
                    <div v-for="challenge in challengesFinalizados" :key="challenge.ID"
                        class="challenge-card challenge-card-finished" @click="verDetalles(challenge.ID)">
                        <!-- Image Section (60%) -->
                        <div class="challenge-image-section">
                            <!-- Status Badge -->
                            <div class="status-badge status-badge-finished">
                                <span>Finalizado</span>
                            </div>

                            <!-- Category Badge -->
                            <div class="category-badge">
                                <span>{{challenge.CATEGORIA_NOMBRE}}</span>
                            </div>

                            <!-- Share Button Corner -->
                            <button class="btn-share-corner" @click.stop="compartirChallenge(challenge)"
                                title="Compartir challenge">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17,8 12,3 7,8"></polyline>
                                    <line x1="12" x2="12" y1="3" y2="15"></line>
                                </svg>
                            </button>

                            <!-- Challenge Image -->
                            <div class="challenge-image-placeholder challenge-image-finished"
                                :style="challenge.IMAGEN ? { backgroundImage: 'url(' + challenge.IMAGEN + ')', backgroundSize: 'cover', backgroundPosition: 'center' } : {}">
                                <div class="image-content" v-if="!challenge.IMAGEN">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48">
                                        <path fill="#999"
                                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Content Section (40%) -->
                        <div class="challenge-content-section">
                            <h3 class="challenge-title">{{challenge.TITULO}}</h3>
                            <p class="challenge-description">{{challenge.DESCRIPCION}}</p>

                            <!-- Stats Row -->
                            <div class="challenge-stats-row">
                                <div class="stat-item" @click.stop="openParticipantesModal(challenge.ID)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span class="stat-number">{{challenge.PARTICIPANTES}}</span>
                                    <span class="stat-text">participantes</span>
                                </div>
                                <div class="stat-item" @click.stop="buscarPorTag(challenge.TAG)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14,2 14,8 20,8"></polyline>
                                        <line x1="16" x2="8" y1="13" y2="13"></line>
                                        <line x1="16" x2="8" y1="17" y2="17"></line>
                                        <polyline points="10,9 9,9 8,9"></polyline>
                                    </svg>
                                    <span class="stat-number">{{challenge.PUBLICACIONES}}</span>
                                    <span class="stat-text">publicaciones</span>
                                </div>
                            </div>

                            <!-- Bottom Row -->
                            <div class="challenge-bottom-row">
                                <div class="challenge-info-left">
                                    <div class="challenge-tag" @click.stop="buscarPorTag(challenge.TAG)">
                                        {{challenge.TAG}}</div>
                                </div>
                                <button class="challenge-button-small challenge-button-finished"
                                    @click.stop="verDetalles(challenge.ID)">
                                    {{ tieneGanadores(challenge.ID) ? 'Ver ganadores' : 'Ver detalles' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mensaje cuando no hay challenges finalizados -->
                <div v-else class="no-challenges-message">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="64" height="64"
                        style="opacity: 0.3;">
                        <path fill="#F1928D"
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                    <p class="no-challenges-text">No hay challenges finalizados aún</p>
                    <p class="no-challenges-subtext">Los challenges finalizados aparecerán aquí cuando se complete su
                        fecha límite</p>
                </div>
            </div>

            <!-- Challenges Todos Section -->
            <div v-show="tabActual === 'todos'" class="challenges-section">

                <div v-if="challengesTodos.length > 0" class="challenges-grid" :class="{
                        'single-challenge': challengesTodos.length === 1,
                        'two-challenges': challengesTodos.length === 2
                    }">

                    <div v-for="challenge in challengesTodos" :key="challenge.ID" class="challenge-card"
                        :class="{ 'challenge-card-finished': challenge.ESTADO === 'finalizado' }"
                        @click="verDetalles(challenge.ID)">

                        <!-- Image Section (60%) -->
                        <div class="challenge-image-section">

                            <!-- Status Badge -->
                            <div class="status-badge"
                                :class="{ 'status-badge-finished': challenge.ESTADO === 'finalizado' }">
                                <span>
                                    {{ challenge.ESTADO === 'activo' ? 'Activo' : 'Finalizado' }}
                                </span>
                            </div>

                            <!-- Category Badge -->
                            <div class="category-badge">
                                <span>{{ challenge.CATEGORIA_NOMBRE }}</span>
                            </div>

                            <!-- Share Button -->
                            <button class="btn-share-corner" @click.stop="compartirChallenge(challenge)"
                                title="Compartir challenge">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17,8 12,3 7,8" />
                                    <line x1="12" y1="3" x2="12" y2="15" />
                                </svg>
                            </button>

                            <!-- Image -->
                            <div class="challenge-image-placeholder"
                                :class="{ 'challenge-image-finished': challenge.ESTADO === 'finalizado' }" :style="challenge.IMAGEN
                                    ? { backgroundImage: 'url(' + challenge.IMAGEN + ')',
                                        backgroundSize: 'cover',
                                        backgroundPosition: 'center' }
                                    : {}">

                                <div class="image-content" v-if="!challenge.IMAGEN">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48">
                                        <path :fill="challenge.ESTADO === 'finalizado' ? '#999' : '#F1928D'" d="M12 2l3.09 6.26L22 9.27l-5 4.87
                                                1.18 6.88L12 17.77l-6.18 3.25
                                                L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Content Section (40%) -->
                        <div class="challenge-content-section">

                            <h3 class="challenge-title">{{ challenge.TITULO }}</h3>
                            <p class="challenge-description">{{ challenge.DESCRIPCION }}</p>

                            <!-- Stats -->
                            <div class="challenge-stats-row">
                                <div class="stat-item" @click.stop="openParticipantesModal(challenge.ID)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8
                                                a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <span class="stat-number">{{ challenge.PARTICIPANTES }}</span>
                                    <span class="stat-text">participantes</span>
                                </div>

                                <div class="stat-item" @click.stop="buscarPorTag(challenge.TAG)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16
                                                a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14,2 14,8 20,8" />
                                        <line x1="16" y1="13" x2="8" y2="13" />
                                        <line x1="16" y1="17" x2="8" y2="17" />
                                    </svg>
                                    <span class="stat-number">{{ challenge.PUBLICACIONES }}</span>
                                    <span class="stat-text">publicaciones</span>
                                </div>
                            </div>

                            <!-- Bottom -->
                            <div class="challenge-bottom-row">
                                <div class="challenge-info-left">
                                    <div class="challenge-tag" @click.stop="buscarPorTag(challenge.TAG)">
                                        {{ challenge.TAG }}
                                    </div>
                                </div>

                                <button class="challenge-button-small" :class="{
                                            'btn-inscribed': challenge.ESTADO === 'activo' && is_user_inscribed(challenge.ID),
                                            'challenge-button-finished': challenge.ESTADO === 'finalizado'
                                        }" @click.stop="verDetalles(challenge.ID)">

                                    <span v-if="challenge.ESTADO === 'activo'">
                                        {{ is_user_inscribed(challenge.ID) ? 'Inscrito' : 'Ver detalles' }}
                                    </span>

                                    <span v-else>
                                        {{ tieneGanadores(challenge.ID) ? 'Ver ganadores' : 'Ver detalles' }}
                                    </span>

                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty -->
                <div v-else class="no-challenges-message">
                    <p class="no-challenges-text">No hay challenges disponibles</p>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal completo para mostrar participantes -->
    <div :class="['likes-full-modal-overlay', { 'show': showFullLikesModal }]" @click="closeFullLikesModal">
    <div class="likes-full-modal" @click.stop>

        <div class="likes-full-modal-header">
        <h3 class="likes-full-modal-title">
            Participantes
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                <path fill="#F1928D"
                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
            </svg>
            <path fill="#f1928d"
                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            {{ participantes.length }}
        </h3>

        <button class="likes-full-modal-close" @click="closeFullLikesModal">&times;</button>
        </div>

        <div class="likes-full-modal-body">

        <div v-if="loadingParticipantes" class="likes-full-modal-loading">
            Cargando...
        </div>

        <div v-else-if="!participantes || participantes.length === 0" class="likes-full-modal-empty">
            No hay participantes aún
        </div>

        <div v-else>
            <div
            v-for="user in participantes"
            :key="user.ID_USUARIO"
            class="likes-full-user-item"
            @click="goToUserProfile(user.ID_USUARIO)"
            >

            <!-- Avatar genérico (mantiene layout) -->
            <img :src="user.FOTO_PERFIL" :alt="user.NOMBRE" class="likes-full-user-avatar" style="border-radius: 50%" @error="onAvatarError">
            <div class="likes-full-user-info">
                <div class="likes-full-user-name">
                {{ user.NOMBRE }}
                </div>
                <div class="likes-full-user-username">
                @{{ user.USERNAME }}
                </div>

                <!-- Publicaciones 
                <div class="likes-full-user-username"
                    v-if="user.PUBLICACIONES && user.PUBLICACIONES.length">
                <div
                    v-for="pub in user.PUBLICACIONES"
                    :key="pub.ID_BLOGUI"
                    class="participant-publication"
                    @click.stop="goToArticulo(pub.ID_BLOGUI)"
                >
                    • {{ pub.TITULO }}
                </div>
                </div>
                -->
            </div>

            </div>
        </div>

        </div>
    </div>
    </div>

    <!-- Modal de Detalles del Challenge -->
    <div v-if="showModal" class="modal-overlay" @click="closeModal">
        <div class="modal-content" @click.stop>
            <div class="modal-header">
                <h2 class="modal-title">{{selectedChallenge.TITULO}}</h2>
                <!-- Share Button Corner -->
                <button class="btn-share-modal" @click.stop="compartirChallenge(selectedChallenge)"
                    title="Compartir challenge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17,8 12,3 7,8"></polyline>
                        <line x1="12" x2="12" y1="3" y2="15"></line>
                    </svg>
                </button>
                <button class="modal-close" @click="closeModal">&times;</button>
            </div>

            <div class="modal-body">
                <!-- Estado y Fechas (solo si está activo - ARRIBA) -->
                <div class="challenge-info" v-if="selectedChallenge.ESTADO === 'activo'">
                    <h3>Información</h3>
                    <div class="info-row">
                        <span class="info-label">Estado:</span>
                        <span class="status-badge-modal" :class="selectedChallenge.ESTADO">
                            {{selectedChallenge.ESTADO === 'activo' ? 'Activo' : selectedChallenge.ESTADO ===
                            'finalizado' ? 'Finalizado' : 'Inactivo'}}
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha de inicio:</span>
                        <span>{{selectedChallenge.FECHA_INICIO}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha de finalización:</span>
                        <span>{{selectedChallenge.FECHA_FIN}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tag del Challenge:</span>
                        <div class="modal-tag" @click.stop="buscarPorTag(selectedChallenge.TAG)"
                            style="cursor: pointer;">{{selectedChallenge.TAG}}</div>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Organizador:</span>
                        <span>{{selectedChallenge.ORGANIZADOR}}</span>
                    </div>
                </div>

                <!-- Ganadores (solo si el challenge está finalizado - PRIMERO) -->
                <div class="challenge-winners" v-if="selectedChallenge.ESTADO === 'finalizado' && ganadores.length > 0">
                    <div class="winners-header">
                        <div class="winners-trophy">🏆</div>
                        <h3>{{ganadores.length === 1 ? 'Ganador' : 'Ganadores'}}</h3>
                        <p class="winners-congratulations">¡{{ganadores.length === 1 ? 'Felicidades al ganador' :
                            'Felicidades a los ganadores'}}!</p>
                    </div>
                    <ul class="winners-list">
                        <li v-for="ganador in ganadores" :key="ganador.ID" :data-lugar="ganador.LUGAR">
                            <div class="winner-content">
                                <div class="winner-icon-column">
                                    <div class="winner-icon"></div>
                                </div>
                                <div class="winner-info-column">
                                    <span class="winner-place">{{ganador.PUESTO_NOMBRE}}</span>
                                    <a :href="'./perfil?id=' + ganador.USUARIO_ID" class="winner-user"
                                        @click.stop>@{{ganador.USUARIO_USERNAME}}</a>
                                </div>
                                <div class="winner-button-column" v-if="ganador.BLOGUI_ID">
                                    <a :href="'./articulo?id=' + ganador.BLOGUI_ID" class="winner-article"
                                        @click.stop>Ver Blogui</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="challenge-winners"
                    v-if="selectedChallenge.ESTADO === 'finalizado' && ganadores.length === 0">
                    <div class="winners-header">
                        <div class="winners-trophy">🏆</div>
                        <h3>Ganadores</h3>
                    </div>
                    <div class="no-challenges-message" style="margin-top:10px;">
                        <p class="no-challenges-text" style="margin:0;">El ganador o ganadores aún están por decidirse
                        </p>
                    </div>
                </div>

                <!-- Botón Participar Centrado (solo si está activo) -->
                <div class="participate-button-section" v-if="selectedChallenge.ESTADO === 'activo'">
                    <div v-if="is_user_inscribed(selectedChallenge.ID)" class="inscribed-section">
                        <div class="inscribed-label">Ya estás inscrito a este desafío</div>
                        <div class="inscribed-actions">
                            <a v-if="parseInt(selectedChallenge.TIPO) === 1" @click.prevent="irAArticuloAleatorio" class="btn-write btn-read" title="Leer artículo aleatorio" style="cursor: pointer;">
                                <span class="write-button-text">Comienza a leer</span>
                            </a>
                            <a v-else href="./crear-articulo" class="btn-write" title="Crear nuevo artículo">
                                <span class="icon-button">
                                    <svg width="16" height="16" viewBox="0 0 50 50" style="fill: white;">
                                        <use href="#pencil"></use>
                                    </svg>
                                </span>
                                <span class="write-button-text">Comienza a escribir</span>
                            </a>
                            <button class="btn-unsubscribe" @click="desuscribirseChallenge">
                                Abandonar Challenge
                            </button>
                        </div>
                    </div>
                    <div v-else class="participate-card">
                        <div class="participate-card-header">
                            <i class="fas fa-star"></i>
                            <span>¿Listo para participar?</span>
                        </div>
                        <div class="participate-card-body">
                            <p v-if="parseInt(selectedChallenge.TIPO) === 1" class="participate-card-text">Lee, da like, comenta, guarda y comparte en tus redes tus bloguis favoritos con el hashtag {{selectedChallenge.TAG}}</p>
                            <p v-else class="participate-card-text">Al participar, serás redirigido al editor para escribir tu
                                historia. Recuerda incluir el hashtag {{selectedChallenge.TAG}}</p>
                            <button class="btn-participate-now" @click="participarChallenge">
                                <span v-if="parseInt(selectedChallenge.TIPO) === 1">Comienza a leer</span>
                                <span v-else>Participar ahora</span>
                            </button>
                            <p class="participate-card-deadline">Tienes hasta el {{selectedChallenge.FECHA_FIN}} para
                                <span v-if="parseInt(selectedChallenge.TIPO) === 1">participar</span>
                                <span v-else>enviar tu participación</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Descripción Completa -->
                <div class="challenge-description-full">
                    <h3>Descripción</h3>
                    <p>{{selectedChallenge.DESCRIPCION_COMPLETA}}</p>
                </div>

                <!-- Estadísticas -->
                <div class="challenge-stats-modal">
                    <h3>Estadísticas</h3>
                    <div class="stats-grid">
                        <div class="stat-item-modal" style="cursor:pointer;" @click.stop="openParticipantesModal(selectedChallenge.ID)">
                            <span class="stat-number">{{selectedChallenge.PARTICIPANTES}}</span>
                            <span class="stat-label">Participantes</span>
                        </div>
                        <div class="stat-item-modal" style="cursor:pointer;" @click.stop="buscarPorTag(selectedChallenge.TAG)">  
                            <span class="stat-number">{{selectedChallenge.PUBLICACIONES}}</span>
                            <span class="stat-label">Publicaciones</span>
                        </div>
                        <div class="stat-item-modal">
                            <span class="stat-number">{{selectedChallenge.LIKES_TOTALES}}</span>
                            <span class="stat-label">Likes totales</span>
                        </div>
                        <div class="stat-item-modal">
                            <span class="stat-number">{{selectedChallenge.VISUALIZACIONES}}</span>
                            <span class="stat-label">Visualizaciones</span>
                        </div>
                    </div>
                </div>

                <!-- Estado y Fechas (solo si está finalizado - DESPUÉS DE ESTADÍSTICAS) -->
                <div class="challenge-info" v-if="selectedChallenge.ESTADO === 'finalizado'">
                    <h3>Información</h3>
                    <div class="info-row">
                        <span class="info-label">Estado:</span>
                        <span class="status-badge-modal" :class="selectedChallenge.ESTADO">
                            {{selectedChallenge.ESTADO === 'activo' ? 'Activo' : selectedChallenge.ESTADO ===
                            'finalizado' ? 'Finalizado' : 'Inactivo'}}
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha de inicio:</span>
                        <span>{{selectedChallenge.FECHA_INICIO}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Fecha de finalización:</span>
                        <span>{{selectedChallenge.FECHA_FIN}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tag del Challenge:</span>
                        <div class="modal-tag" @click.stop="buscarPorTag(selectedChallenge.TAG)"
                            style="cursor: pointer;">{{selectedChallenge.TAG}}</div>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Organizador:</span>
                        <span>{{selectedChallenge.ORGANIZADOR}}</span>
                    </div>
                </div>

                <!-- Reglas -->
                <div class="challenge-rules" v-if="selectedChallenge.REGLAS">
                    <h3>Reglas</h3>
                    <div v-html="selectedChallenge.REGLAS"></div>
                </div>

                <!-- Criterios de Evaluación -->
                <div class="challenge-criteria" v-if="selectedChallenge.CRITERIOS_EVALUACION">
                    <h3>Criterios de Evaluación</h3>
                    <div v-html="selectedChallenge.CRITERIOS_EVALUACION"></div>
                </div>

                <!-- Premios -->
                <div class="challenge-prizes" v-if="selectedChallenge.PREMIOS">
                    <h3>Premios</h3>
                    <div class="premios-deep" v-html="selectedChallenge.PREMIOS"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-secondary" @click="closeModal">Cerrar</button>
                <div v-if="selectedChallenge.ESTADO === 'activo' && is_user_inscribed(selectedChallenge.ID)"
                    class="footer-inscribed-section">
                    <a v-if="parseInt(selectedChallenge.TIPO) === 1" @click.prevent="irAArticuloAleatorio" class="btn-write btn-read" title="Leer artículo aleatorio" style="cursor: pointer;">
                        <span class="write-button-text">Comienza a leer</span>
                    </a>
                    <a v-else href="./crear-articulo" class="btn-write" title="Crear nuevo artículo">
                        <span class="icon-button">
                            <svg width="16" height="16" viewBox="0 0 50 50" style="fill: white;">
                                <use href="#pencil"></use>
                            </svg>
                        </span>
                        <span class="write-button-text">Comienza a escribir</span>
                    </a>
                    <button class="btn-unsubscribe-footer" @click="desuscribirseChallenge">
                        Abandonar Challenge
                    </button>
                </div>
                <button v-else-if="selectedChallenge.ESTADO === 'activo'" class="btn-primary"
                    @click="participarChallenge">
                    Participar en el Challenge
                </button>
            </div>
        </div>
    </div>
    <!-- MODAL CREAR CHALLENGE -->
    <div class="modal-overlay" v-if="showCreateModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#F1928D" viewBox="0 0 24 24"
                        class="me-2">
                        <path fill="#F1928D"
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z">
                        </path>
                    </svg>
                    Crear nuevo Challenge
                </h2>
                <button type="button" class="modal-close" @click="closeCreateModal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <!-- Campos básicos -->
                <div class="form-group mb-3">
                    <div class="row">
                        <label><strong>Título</strong></label>
                        <label class="text-muted mt-1 d-block" style="margin-left:auto;"
                            :style="{ color: nuevoChallenge.TITULO.length >= 60 ? '#ff6b6b' : '#F1928D' }">
                            {{ nuevoChallenge.TITULO.length }}/60
                        </label>
                    </div>
                    <input v-model="nuevoChallenge.TITULO" class="form-control bg-secondary text-light"
                        placeholder="Título del challenge" maxlength="60" @input="validarTitulo">
                </div>

                <div class="form-group mb-3">
                    <div class="row">
                        <label><strong>Descripción</strong></label>
                        <label style="margin-left:auto;"
                            :style="{ color: nuevoChallenge.DESCRIPCION.length >= 1000 ? '#ff6b6b' : '#F1928D' }">
                            {{ nuevoChallenge.DESCRIPCION.length }}/1000
                        </label>
                    </div>
                    <textarea v-model="nuevoChallenge.DESCRIPCION" class="form-control bg-secondary text-light" rows="2"
                        placeholder="Descripción del challenge" maxlength="1000" @input="autoExpandDescripcion"
                        ref="descripcionTextarea"></textarea>
                </div>
                <div class="form-group mb-3">
                    <div class="row">
                        <label><strong>Imagen</strong></label>
                    </div>
                    <div class="bg-dark text-light d-flex align-items-center justify-content-between"
                        style="padding-top:10px;">
                        <div class="file-wrapper">
                            <label for="file-upload" class="btn-file">
                                {{ croppedPreviewSrc ? 'Elegir otro archivo' : 'Seleccionar un archivo' }}
                            </label>
                            <input id="file-upload" type="file" @change="onFileChange" />
                            <span class="file-name" v-show="archivoNombre">{{ archivoNombre }}</span>
                        </div>
                        <!-- Preview de la imagen recortada -->
                        <div v-if="croppedPreviewSrc" class="preview-wrapper"
                            style="display:flex; justify-content:center; margin-top:15px;">
                            <div
                                style="border: 2px solid #F1928D; border-radius:12px; padding:4px; display:inline-block;">
                                <img :src="croppedPreviewSrc" alt="Preview"
                                    style="max-width:500px; width:100%; height:auto; border-radius:10px; display:block;" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label><strong>Categoría</strong></label>
                    <div class="col-md-4">
                        <select v-model="nuevoChallenge.ID_CATEGORIA" class="form-control bg-secondary text-light">
                            <option value="">Selecciona una categoría</option>
                            <option v-for="cat in categoriasModal" :key="cat.ID" :value="cat.ID">
                                {{ cat.NOMBRE }}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <div class="row">
                        <label><strong>Organizador</strong></label>
                        <label style="margin-left:auto;"
                            :style="{ color: nuevoChallenge.ORGANIZADOR.length >= 80 ? '#ff6b6b' : '#F1928D' }">
                            {{ nuevoChallenge.ORGANIZADOR.length }}/80
                        </label>
                    </div>

                    <input v-model="nuevoChallenge.ORGANIZADOR" class="form-control bg-secondary text-light"
                        placeholder="Tu nombre o el de tu organización" maxlength="80" @input="validarOrganizador">
                </div>
                <div class="form-group mb-3">
                    <div class="row">
                        <label><strong>Tag</strong></label>
                        <label style="margin-left:auto;"
                            :style="{ color: (nuevoChallenge.TAG.length - 1) >= 30 ? '#ff6b6b' : '#F1928D' }">
                            {{ Math.max(0, nuevoChallenge.TAG.length - 1) }}/30
                        </label>
                    </div>

                    <input v-model="nuevoChallenge.TAG" class="form-control bg-secondary text-light"
                        placeholder="#nombreChallenge" maxlength="31" @input="normalizarTag">
                    <small class="form-text text-muted">Solo se permiten letras, números y puntos (.). No se permiten
                        espacios.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label><strong>Fecha de inicio</strong></label>
                        <input type="date" :min="hoy" v-model="nuevoChallenge.FECHA_INICIO"
                            class="form-control bg-secondary text-light" @change="validarFechas">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label><strong>Fecha de fin</strong></label>
                        <input type="date" :min="tomorrow" v-model="nuevoChallenge.FECHA_FIN"
                            class="form-control bg-secondary text-light" @change="validarFechas">
                    </div>
                </div>

                <hr>

                <!-- Reglas -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label><strong>Reglas:</strong></label>
                        <button class="btn btn-sm btn-outline-light" @click="agregarRegla">
                            Agregar regla
                        </button>
                    </div>

                    <ul>
                        <ol class="challenge-criteria">
                            <li class="list-group-item bg-dark text-light d-flex align-items-center justify-content-between"
                                v-for="(regla, index) in nuevoChallenge.REGLAS" :key="index">
                                <div class="item-content">
                                    <!-- campo de texto -->
                                    <input v-model="nuevoChallenge.REGLAS[index]" maxlength="100"
                                        class="form-control bg-secondary text-light me-2"
                                        placeholder="Escribe tu regla aquí" />

                                    <!-- botón eliminar -->
                                    <button class="btn btn-sm btn-danger" @click="eliminarRegla(index)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#fff"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M9 3V4H4V6H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V6H20V4H15V3H9M7 6H17V20H7V6Z" />
                                        </svg>
                                    </button>
                                </div>
                            </li>
                        </ol>
                    </ul>
                </div>


                <!-- Criterios -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label><strong>Criterios de evaluación</strong> (Total: {{ totalPorcentaje }}%)<strong>
                                :</strong></label>
                        <button class="btn btn-sm btn-outline-light" @click="agregarCriterio">
                            Agregar criterio
                        </button>
                    </div>
                    <ul>
                        <ol class="challenge-criteria">
                            <li v-for="(crit, i) in nuevoChallenge.CRITERIOS_EVALUACION" :key="i"
                                class="list-group-item bg-dark text-light mt-2">
                                <div class="item-content">
                                    <div class="d-flex align-items-center criterio-item">
                                        <input v-model="crit.texto" maxlength="100"
                                            class="form-control bg-secondary text-light"
                                            placeholder="Texto del criterio">
                                        <div class="porcentaje-wrapper">
                                            <input type="number" min="0" max="100" v-model.number="crit.porcentaje"
                                                @input="recalcularTotal" @blur="ajustarPorcentajes(i)"
                                                class="form-control bg-secondary text-light input-porcentaje"
                                                placeholder="%" />
                                            <span class="porcentaje-simbolo">%</span>
                                        </div>
                                        <button class="btn btn-sm btn-danger btn-del" @click="eliminarCriterio(i)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#fff"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M9 3V4H4V6H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V6H20V4H15V3H9M7 6H17V20H7V6Z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </li>
                        </ol>
                    </ul>
                </div>

                <!-- Premios -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label><strong>Premios:</strong></label>
                        <button class="btn btn-sm btn-outline-light" @click="agregarPremio">
                            Agregar premio
                        </button>
                    </div>
                    <ul>
                        <ol class="challenge-criteria">
                            <li v-for="(premio, i) in nuevoChallenge.PREMIOS" :key="i"
                                class="list-group-item bg-dark text-light mt-2">
                                <div class="item-content">
                                    <div class="row g-2 premios-row align-items-center">
                                        <div class="col-md"
                                            :class="{ 'col-4': premio.nombre === 'custom', 'col-12': premio.nombre !== 'custom' }">
                                            <select v-model="premio.nombre"
                                                class="form-control bg-secondary text-light w-100">
                                                <option value="">Seleccionar lugar</option>
                                                <option>Primer Lugar</option>
                                                <option>Segundo Lugar</option>
                                                <option>Tercer Lugar</option>
                                                <option value="custom">Otro (escribir)</option>
                                            </select>
                                        </div>

                                        <div v-show="premio.nombre==='custom'" class="col-md-4">
                                            <input v-model="premio.custom_nombre" maxlength="30"
                                                class="form-control bg-secondary text-light"
                                                placeholder="Nombre personalizado">
                                        </div>

                                        <div class="col-md-12">
                                            <input v-model="premio.descripcion" maxlength="50"
                                                class="form-control bg-secondary text-light"
                                                placeholder="Descripción / premio ($USD, etc.)">
                                        </div>
                                        <div class="col-md-4 col-btn" style="margin-left: auto;">
                                            <button class="btn btn-sm btn-danger" @click="eliminarPremio(i)"
                                                style="margin-left: auto;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    fill="#fff" viewBox="0 0 24 24">
                                                    <path
                                                        d="M9 3V4H4V6H5V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V6H20V4H15V3H9M7 6H17V20H7V6Z" />
                                                </svg>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </li>
                    </ul>

                </div>
            </div>

            <div class="modal-footer border-secondary">
                <button class="btn-secondary" @click="closeCreateModal">Cancelar</button>
                <button class="btn-primary" @click="guardarChallenge">
                    Guardar Challenge
                </button>
            </div>
        </div>
    </div>
    <!-- MODAL CROPPER -->
    <div class="modal-overlay" v-if="showCropperModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">
                    Recortar
                </h2>
                <button type="button" class="modal-close" @click="closeCropper"><span>&times;</span></button>
            </div>

            <div class="modal-body text-center"
                style="overflow:hidden; display:flex; flex-direction:column; align-items:center; justify-content:center; max-height:80vh;">

                <!-- Contenedor principal del cropper -->
                <div
                    style="position:relative; width:min-content; max-height:min-content; display:flex; justify-content:center; align-items:center;">
                    <img ref="cropperImage" id="cropperImage"
                        style="min-width:100%; max-width:600px; max-height:50vh; display:block; border-radius:6px; object-fit:contain;" />
                    <!-- Guía visual 3:2 -->
                    <div ref="aspectGuide" id="aspectGuide"
                        style="pointer-events:none; position:absolute; inset:0; display:none;"></div>
                </div>

                <!-- Mini preview -->
                <div v-if="croppedPreviewSrc" class="mt-3">
                    <div
                        style="display:inline-block; border:1px solid #2a2a2a; padding:4px; background:#111; border-radius:4px;">
                        <div style="font-size:12px; color:#ddd; margin-bottom:6px;">Previsualización</div>
                        <img :src="croppedPreviewSrc"
                            style="max-width:360px; width:100%; height:auto; display:block; border-radius:4px;" />
                    </div>
                </div>
            </div>



            <div class="modal-footer border-secondary">
                <button class="btn-secondary" @click="closeCropper">Cancelar</button>
                <div>
                    <button class="btn-secondary" @click="resetCropperView">Reset</button>
                    <button class="btn-primary" @click="confirmCrop">Confirmar recorte</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de compartir (FUERA de Vue) -->
    <div id="modal-compartir" class="modal" style="display: none;">
        <div class="modal-contenido">
            <h2>Compartir en Redes Sociales</h2>
            <div class="modal-contenido">
                <input type="text" id="input-link-challenge" readonly>
                <button class="copy-btn" onclick="appChallenges.copiarDesdeModal()">Copiar Enlace</button>
            </div>
        </div>

        <div class="redes-sociales">
            <button onclick="appChallenges.compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                <img src="./assets/images/icono-whatsapp.png" alt="WhatsApp">
            </button>
            <button onclick="appChallenges.compartirRed('facebook')" class="btn-red" id="btn-facebook">
                <img src="./assets/images/icono-facebook2.png" alt="Facebook">
            </button>
            <button onclick="appChallenges.compartirRed('instaStories')" class="btn-red" id="btn-instagram">
                <img src="./assets/images/icono-instagram.png" alt="InstaStories">
            </button>
            <button onclick="appChallenges.compartirRed('twitter')" class="btn-red" id="btn-twitter">
                <img src="./assets/images/icono-twitterx.png" alt="X (Twitter)">
            </button>
            <button onclick="appChallenges.compartirRed('telegram')" class="btn-red" id="btn-telegram">
                <img src="./assets/images/icono-telegram.png" alt="Telegram">
            </button>
        </div>
        <button class="close-btn" onclick="appChallenges.cerrarModal()">&times;</button>
    </div>

    <!-- Modal de Ayuda - ¿Cómo participar? -->
    <div v-if="showModalAyuda" class="modal-overlay" @click="cerrarModalAyuda">
        <div class="modal-content modal-ayuda" @click.stop>
            <div class="modal-header">
                <h2 class="modal-title">¿Cómo participar?</h2>
                <button class="modal-close" @click="cerrarModalAyuda">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Pestañas -->
                <div class="modal-tabs">
                    <button class="modal-tab" :class="{ 'active': tabAyuda === 'video' }" @click="tabAyuda = 'video'">
                        Video
                    </button>
                    <button class="modal-tab" :class="{ 'active': tabAyuda === 'indicaciones' }"
                        @click="tabAyuda = 'indicaciones'">
                        Indicaciones
                    </button>
                </div>

                <!-- Contenido Video -->
                <div v-show="tabAyuda === 'video'" class="tab-content">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video ref="videoTutorial" controls preload="metadata" width="100%"
                                class="video-placeholder-text">
                                <source src="./assets/video/tutorial_challenges.webm" type="video/webm">
                                Tu navegador no soporta video HTML5.
                            </video>
                        </div>
                    </div>
                </div>

                <!-- Contenido Indicaciones -->
                <div v-show="tabAyuda === 'indicaciones'" class="tab-content">
                    <div class="indicaciones-content">
                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Estando aquí en inicio, en la zona del menú lateral a la izquierda tenemos varias
                                opciones, entre ellas se encuentra la sección de <strong>BloguiChallenges</strong>, al
                                hacer click en ella nos redirigirá a la sección especial para los challenges.
                            </p>
                            <img class="indicacion-imagen" src='./assets/images/menu_lateral2.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Una vez adentro de esta sección de tenemos un minitutorial para enseñarnos a unirnos a
                                un challenge, también se nos da la opción para crear nuestro propio challenge.
                            </p>
                            <img class="indicacion-imagen" src='./assets/images/blogui_challenges.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Veremos qué tenemos las pestañas para visualizar los challenges activos y los ya
                                finalizados, podemos alternar entre ellas para explorar.
                            </p>
                            <img class="indicacion-imagen" src='./assets/images/activos_finalizados.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Más abajo. En las tarjetas de blogui challenge tenemos la opción de compartirlos o ver
                                detalles, al hacer click en cualquier parte de esta card, desplegará un modal para ver
                                la información del challenge, esto incluye el organizador, el hashtag participante, las
                                fechas, la descripción, además podremos leer los criterios a evaluar, las reglas y los
                                premios si los hay.
                            </p>
                            <img class="indicacion-imagen"
                                style="display: block; margin: 0 auto;max-height: 427px; max-width: 427px;"
                                src='./assets/images/card.jpg' />
                            <img class="indicacion-imagen" src='./assets/images/modal.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Al inscribirnos en un challenge se nos notificará de nuestra inscripción y nos llegará
                                también un recordatorio para escribir con el hashtag dado.
                            </p>
                            <img class="indicacion-imagen"
                                style="display: block; margin: 0 auto;max-height: 363px; max-width: 353px;"
                                src='./assets/images/noti.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                ¡Perfecto estamos participando dentro del challenge! Solo nos hace falta publicar
                                nuestro artículo para hacernos visibles como participantes, además al hacer click o
                                buscar el hashtag de el challenge, nos aparecerán las publicaciones ya participando,
                                ¡podremos interactuar con ellas para aumentar nuestras posibilidades de ganar!
                            </p>
                            <img class="indicacion-imagen" src='./assets/images/hashtag_search.jpg' />
                        </div>

                        <div class="indicacion-item">
                            <p class="indicacion-texto">
                                Una vez finalizado el BloguiChallenge nos llegará una notificación informándonos que
                                veamos los resultados, además si resultamos ganadores, se nos felicitará en una
                                notificación por separado informándonos que ¡Llegamos al podio!
                            </p>
                            <img class="indicacion-imagen"
                                style="display: block; margin: 0 auto;max-height: 382px; max-width: 352px;"
                                src='./assets/images/noti2.jpg' />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cropper js -->
<script src="./assets/js/cropper/cropper.js"></script>

<style>
    .layout-challenges {
        display: flex;
    }

    .menu-lateral-container {
        position: sticky;
        top: 130px;
        height: min-content;
        width: 0px;
        flex-shrink: 0;
        transform: translate(-20px, -115px) !important;
    }

    .menu-lateral {
        position: relative !important;
        transform: translateY(-70px) !important;
    }

    .challenges-container .texto-menuL .texto-largo,
    .challenges-container .texto-menuL {
        font-size: 10px !important;
    }

    .contenido-challenges {
        flex: 1;
        min-width: 0;
        max-width: 70% !important;
        margin: 0 auto;
    }

    div.option-icon svg {
        fill: #e9eae4 !important;
    }

    .menu-lateral ul li a .menu-icon * {
        fill: #e9eae4;
        stroke: #e9eae4;
    }

    .menu-lateral ul li #homeMenu .menu-icon path {
        fill: #e9eae4 !important;
        stroke: #e9eae4 !important;
    }

    .menu-lateral ul li #homeMenu .menu-icon polyline,
    .menu-lateral ul li #guardadosMenu .menu-icon polyline,
    .menu-lateral ul li #guardadosMenu .menu-icon path {
        fill: #e9eae4 !important;
        stroke: #202020 !important;
    }

    .menu-lateral::after {
        content: "";
        position: absolute;
        top: 0px;
        right: -80px;
        width: 1px;
        height: 100%;
        background-color: rgb(197, 197, 197);
    }

    @media screen and (max-width: 1023px) {
        .menu-lateral-container {
            position: fixed;
            bottom: 0;
            left: 0;
            top: 99%;
            width: 100%;
            height: 0;
            z-index: 1000;
            background-color: transparent;
            padding: 10px 0;
            transform: translateY(0) !important;
            pointer-events: none;
        }

        .menu-lateral {
            position: absolute!important;
            bottom: 0!important;
            left: 0!important;
            width: 100%;
            transform: translateY(0px) !important;
            display: flex;
            pointer-events: auto;
        }

        .contenido-challenges {
            max-width: 100% !important;
        }

        .challenges-container {
            padding-bottom: 90px !important;
        }

        .challenges-container .texto-menuL .texto-corto {
            font-size: 8px !important;
        }
    }

    .menu-lateral ul li #challengesMenu {
        position: relative;
        font-weight: 600;
        font-size: 16px;
        color: var(--text-primary);
    }

    .menu-lateral ul li a {
        position: relative;
    }

    .menu-lateral ul li #challengesMenu .option-icon {
        margin-left: -5px;
    }

    .menu-lateral ul li #challengesMenu .menu-icon use {
        fill: #f57d76;
    }

    .menu-lateral ul li #challengesMenu .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    
    .menu-lateral ul li #challengesMenu .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }

    .dark .menu-lateral ul li :hover .menu-icon path,
    .dark .menu-lateral ul li :hover .menu-icon polyline,
    .menu-lateral ul li :hover .menu-icon path,
    .menu-lateral ul li :hover .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .dark .menu-lateral ul li #challengesMenu .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .dark .menu-lateral ul li #challengesMenu .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--primary-bg) !important;
    }

    @media screen and (max-width: 1023px) {

        .menu-lateral ul li #challengesMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .menu-lateral ul li #challengesMenu:hover .menu-icon path {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .menu-lateral ul li #challengesMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }

        .menu-lateral ul li #challengesMenu:hover .menu-icon polyline {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .dark .menu-lateral ul li #challengesMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .dark .menu-lateral ul li #challengesMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }
    }

    .menu-lateral ul li #challengesMenu .menu-icon svg {
        fill: #f57d76;
        transform: scale(1.2);
    }

    @keyframes expandAfter {
        from {
            width: 0;
        }

        to {
            width: 55px;
        }
    }

    .menu-lateral ul li #challengesMenu {
        position: relative;
    }

    .menu-lateral ul li #challengesMenu::after {
        content: "";
        position: absolute;
        height: 3px;
        width: 100px;
        background-color: #f57d76;
        transform-origin: left;
        animation: expandAfter 0.4s ease forwards;
    }

    /* Guía visual */
    #aspectGuide {
        content: "";
        position: absolute;
        border: 2px solid rgba(255, 255, 255, 0.9);
        width: 60%;
        aspect-ratio: 3 / 2 !important;
        top: 50%;
        left: 50%;
        box-shadow: 0 0 12px rgba(255, 255, 255, 0.08);
    }

    /* Estilos idénticos al diseño de la imagen */
    .challenges-container {
        background-color: #242424;
        min-height: 100vh;
        padding: 60px 20px 40px 20px;
        color: white;
        font-family: 'Roboto', sans-serif;
    }

    /* Header Section */
    .challenges-header {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 40px;
        margin-top: 20px;
        padding-top: 6dvh;
    }

    .header-content {
        background-color: #2D2D2D;
        border-radius: 20px;
        padding: 40px;
        max-width: 1400px;
        margin: 0 auto;
        width: 100%;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        position: relative;
    }


    .trophy-icon {
        margin-bottom: 20px;
    }

    .main-title {
        font-size: 2.2rem;
        font-weight: bold;
        color: white;
        margin: 0 0 20px 0;
        font-family: 'Playfair Display', serif;
    }

    .main-subtitle {
        font-size: 1.1rem;
        color: #ccc;
        max-width: 600px;
        margin: 0 auto 30px auto;
        line-height: 1.6;
    }

    /* How to Participate Section */
    .how-to-participate {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 25px;
        margin-top: 20px;
    }

    .btn-how-to-participate {
        min-width: 180px;
        height: 50px;
        border-radius: 50px;
        background-color: rgba(241, 146, 141, 0.2);
        border: 2px solid #F1928D;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0 30px;
    }

    .btn-how-to-participate:hover {
        background-color: rgba(241, 146, 141, 0.4);
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
    }

    /* Challenges Section */
    .challenges-section {
        max-width: 1400px;
        margin: 0 auto;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .section-tabs {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .section-header {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
    }

    .section-actions {
        grid-column: 2;
        display: flex;
        gap: 16px;
    }


    .tab-title {
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
        opacity: 0.5;
        margin: 0;
    }

    .tab-title:hover {
        opacity: 0.8;
    }

    .tab-title.active {
        opacity: 1;
    }

    .tab-title.active::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        border-radius: 2px;
    }

    /* Mensaje cuando no hay challenges */
    .no-challenges-message {
        text-align: center;
        padding: 60px 20px;
        background-color: #2D2D2D;
        border-radius: 20px;
        margin-top: 30px;
        height: 100%;
    }

    .no-challenges-text {
        font-size: 1.2rem;
        color: #ccc;
        margin: 20px 0 10px 0;
        font-weight: 600;
    }

    .no-challenges-subtext {
        font-size: 0.9rem;
        color: #999;
        margin: 0;
    }

    .section-challenge-title {
        font-size: 1.4rem;
        font-weight: bold;
        color: white;
        margin: 0;
    }

    .active-badge {
        background-color: #8B4545;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 1rem;
        font-weight: 600;
    }

    .finished-badge {
        background-color: #666;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 1rem;
        font-weight: 600;
    }

    /* Filtro de Categorías */
    .challenges-categories-filter {
        margin: 0 auto 30px auto;
        display: flex;
        justify-content: center;
        max-width: 1400px;
    }

    .filter-container {
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 500px;
        width: 100%;
        position: relative;
    }

    .filter-scroll-container {
        flex: 1;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-behavior: smooth;
        scrollbar-width: none;
        -ms-overflow-style: none;
        background: #2D2D2D;
        border: 2px solid #2D2D2D;
        border-radius: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .filter-scroll-container::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari, Opera */
    }

    .menu-categories-challenges {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 16px;
        min-width: max-content;
        flex-wrap: nowrap;
        justify-content: center;
        width: 100%;
    }

    .menu-categories-challenges li {
        list-style: none;
        margin: 0;
        padding: 0;
        flex-shrink: 0;
    }

    .menu-categories-challenges a {
        display: block;
        padding: 12px 24px;
        border-radius: 20px;
        color: #ffffff;
        font-weight: 600;
        font-size: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        white-space: nowrap;
    }

    .menu-categories-challenges a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .menu-categories-challenges a.active-category {
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: white !important;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
    }

    .filter-arrow {
        background: rgba(241, 146, 141, 0.2);
        border: 1px solid #F1928D;
        color: #F1928D;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .filter-arrow:not(.arrow-disabled):hover {
        background: rgba(241, 146, 141, 0.4);
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
    }

    .filter-arrow.arrow-disabled {
        background: rgba(100, 100, 100, 0.2);
        border-color: #666;
        color: #666;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .filter-arrow svg {
        width: 18px;
        height: 18px;
    }

    .challenges-wrapper {
        max-width: 1425px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Filtro de Categorías dorpdown */

    /* ====== MÓVIL ====== */
    @media (max-width: 768px) {

        .categories-button,
        .btn.btn-primary {
            font-size: 16px !important;
            padding: 8px 12px;
            border-radius: 8px;
            gap: 6px;
        }

        .categories-button svg {
            width: 14px;
            height: 14px;
        }

        .btn.btn-primary i {
            font-size: 14px;
        }

        .categories-menu {
            top: calc(75% + 0px) !important;
        }
    }

    @media (max-width: 420px) {

        .categories-button,
        .btn.btn-primary {
            font-size: 12px !important;
            padding: 6px 10px;
            border-radius: 8px;
            gap: 6px;
        }

        .categories-button svg {
            width: 12px;
            height: 12px;
        }

        .btn.btn-primary i {
            font-size: 12px;
        }

        .categories-menu {
            top: calc(75% + 0px) !important;
        }
    }

    .categories-dropdown {
        display: flex;
        justify-content: center;
    }

    .categories-button {
        font-size: 18px;
        background: #2D2D2D;
        border: 2px solid #F1928D;
        color: #fff;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .categories-button:hover {
        background: #3A3A3A;
    }

    .categories-dropdown-wrapper {
        position: relative;
    }

    .categories-menu {
        position: absolute;
        top: 100%;
        margin-top: 12px;
        left: 50%;
        transform: translateX(-50%);
        background: #3A3A3A;
        border: 2px solid #F1928D;
        border-radius: 10px;
        min-width: 220px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .4);
        z-index: 50;
    }

    .categories-menu ul {
        list-style: none;
        padding: 8px 0;
        margin: 0;
    }

    .categories-menu li {
        padding: 10px 16px;
        display: flex;
        justify-content: space-between;
        color: #fff;
        cursor: pointer;
        transition: background .2s;
    }

    .categories-menu li:hover {
        background: rgba(241, 146, 141, .2);
    }

    .categories-menu small {
        opacity: .7;
    }

    .categories-list {
        max-height: 280px;
        /* ~7 items */
        overflow-y: auto;
    }

    /* scrollbar elegante */
    .categories-list::-webkit-scrollbar {
        width: 6px;
    }

    .categories-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .categories-list::-webkit-scrollbar-thumb {
        background: rgba(241, 146, 141, .6);
        border-radius: 10px;
    }

    /* Challenges Grid */
    .challenges-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }

    /* Single Challenge - Centered with 3-column width */
    .challenges-grid.single-challenge {
        display: flex;
        justify-content: center;
        grid-template-columns: none;
    }

    .challenges-grid.single-challenge .challenge-card {
        width: calc(33.333% - 20px);
        max-width: 500px;
        min-width: 400px;
    }

    /* Two Challenges - Centered with 3-column width each */
    .challenges-grid.two-challenges {
        display: flex;
        justify-content: center;
        grid-template-columns: none;
        gap: 30px;
    }

    .challenges-grid.two-challenges .challenge-card {
        width: calc(33.333% - 15px);
        max-width: 500px;
        min-width: 400px;
    }

    /* Challenge Cards - New Design */
    .challenge-card {
        background-color: #2D2D2D;
        border: 2px solid #2D2D2D;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 400px;
        display: flex;
        flex-direction: column;
    }

    .challenge-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(241, 146, 141, 0.1);
    }

    /* Image Section (60%) */
    .challenge-image-section {
        height: 60%;
        position: relative;
        background: linear-gradient(135deg, #3B82F6, #8B5CF6);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .challenge-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(139, 92, 246, 0.8));
    }

    .image-content {
        opacity: 0.7;
    }

    /* Status Badge - Smaller */
    .status-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #2d2d2d;
        border: 2px solid #F1928D;
        color: #F1928D;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        z-index: 2;
    }

    /* Category Badge */
    .category-badge {
        position: absolute;
        top: 12px;
        right: 50px;
        background-color: #F1928D;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        z-index: 2;
    }

    /* Share Button Corner */
    .btn-share-corner {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #F1928D;
        border: 1.5px solid #F1928D;
        padding: 6px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        backdrop-filter: blur(4px);
        z-index: 2;
    }

    .btn-share-corner:hover {
        background: rgba(241, 146, 141, 0.8);
        border-color: #F1928D;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.4);
    }

    .btn-share-corner svg {
        color: white;
        width: 18px;
        height: 18px;
    }

    .btn-share-corner:hover svg {
        color: white;
    }

    /* Share Button Modal */
    .btn-share-modal {
        position: relative;
        background: #F1928D;
        border: 1.5px solid #F1928D;
        padding: 6px;
        margin-left: auto;
        margin-right: 5px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        backdrop-filter: blur(4px);
        z-index: 2;
    }

    .btn-share-modal:hover {
        background: rgba(241, 146, 141, 0.8);
        border-color: #F1928D;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.4);
    }

    .btn-share-modal svg {
        color: white;
        width: 16px;
        height: 16px;
    }

    .btn-share-modal:hover svg {
        color: white;
    }

    .challenges-container .category-badge span,
    .challenges-container .status-badge span {
        font-size: 0.60rem !important;
    }



    /* Content Section (40%) */
    .challenge-content-section {
        height: 40%;
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .challenge-title {
        font-size: 1.1rem;
        font-weight: bold;
        color: white;
        margin: 0 0 0 0;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        max-height: 1.2em;
        min-height: 1.2em;
    }

    .challenge-description {
        font-size: 0.8rem;
        color: #ccc;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        word-break: break-word;
    }

    /* Stats Row */
    .challenge-stats-row {
        display: flex;
        gap: 15px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-item svg {
        flex-shrink: 0;
        color: #F1928D;
    }

    .stat-number {
        font-size: 0.75rem;
        color: white;
        font-weight: 600;
    }

    .stat-text {
        font-size: 0.75rem;
        color: #ccc;
    }

    /* Bottom Row */
    .challenge-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 10px;
    }

    .challenge-info-left {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }


    .challenge-date {
        font-size: 0.75rem;
        color: #ccc;
    }

    .challenge-tag {
        background-color: #F1928D;
        color: white;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
        width: fit-content;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .challenge-tag:hover {
        background-color: #e07a75;
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.4);
    }

    /* Small Button */
    .challenge-button-small {
        background: transparent;
        border: 2px solid #F1928D;
        color: #F1928D;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .challenge-button-small:hover {
        background: #F1928D;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
    }

    /* Botón Inscrito */
    .challenge-button-small.btn-inscribed {
        background: rgba(241, 146, 141, 0.2);
        border-color: #F1928D;
        color: #F1928D;
        cursor: pointer;
    }

    .challenge-button-small.btn-inscribed:hover {
        background: rgba(241, 146, 141, 0.2);
        border-color: #F1928D;
        color: #F1928D;
        transform: none;
        box-shadow: none;
    }



    .challenges-container span,
    .challenges-container p,
    .challenges-container strong,
    .challenges-container li,
    .challenges-container code,
    .challenges-container span.info-label {
        font-size: 18px !important;
    }

    .challenges-container h5 {
        font-size: 20px !important;
    }

    .challenges-container h3 {
        font-size: 24px !important;
    }

    /* Responsive Design */
    @media (min-width: 1200px) {
        .filter-container {
            max-width: 600px;
        }

        .menu-categories-challenges {
            gap: 16px;
            padding: 8px 20px;
        }
    }

    @media (max-width: 1200px) {
        .challenges-grid {
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        /* Single challenge responsive */
        .challenges-grid.single-challenge .challenge-card {
            width: calc(50% - 15px);
            min-width: 350px;
        }

        /* Two challenges responsive */
        .challenges-grid.two-challenges .challenge-card {
            width: calc(50% - 15px);
            min-width: 350px;
        }
    }

    @media only screen and (0px <=width <=885px) {
        #writeButton {
            bottom: 5px;
            right: 2px;
        }
    }

    @media (max-width: 768px) {
        .challenges-container {
            padding: 20px 15px;
        }

        .header-content {
            padding: 25px;
            margin: 0 10px;
        }

        .main-title {
            font-size: 1.8rem;
        }

        .main-subtitle {
            font-size: 1rem;
        }

        .btn-how-to-participate {
            font-size: 0.9rem;
            min-width: 160px;
            height: 45px;
        }

        .section-tabs {
            gap: 15px;
        }

        .tab-title {
            font-size: 1.2rem;
        }

        .challenges-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        /* Single and two challenges on mobile */
        .challenges-grid.single-challenge,
        .challenges-grid.two-challenges {
            display: grid;
            grid-template-columns: 1fr;
            justify-content: unset;
        }

        .challenges-grid.single-challenge .challenge-card,
        .challenges-grid.two-challenges .challenge-card {
            width: 100%;
            min-width: unset;
            max-width: unset;
        }

        .challenge-card {
            height: 400px;
        }

        .challenge-content-section {
            padding: 15px;
        }

        .challenge-title {
            font-size: 1rem;
        }

        .challenge-description {
            font-size: 0.75rem;
        }

        .stat-text {
            font-size: 0.7rem;
        }

        .challenge-date {
            font-size: 0.7rem;
        }

        .challenge-tag {
            font-size: 0.65rem;
            padding: 2px 6px;
        }

        .challenge-button-small {
            font-size: 0.7rem;
            padding: 5px 10px;
        }

        .active-badge,
        .finished-badge {
            padding: 4px 10px;
        }

        .section-header {
            align-items: flex-start;
            gap: 15px;
        }

        .section-challenge-title {
            font-size: 1.2rem;
        }

        /* Filtro de categorías responsive */
        .filter-container {
            max-width: 95%;
            gap: 8px;
        }

        .menu-categories-challenges {
            gap: 6px;
            padding: 6px;
        }

        .menu-categories-challenges a {
            padding: 8px 16px;
            font-size: 11px;
        }

        .filter-arrow {
            width: 38px;
            height: 38px;
        }

        .filter-arrow svg {
            width: 16px;
            height: 16px;
        }

        .category-badge {
            top: 8px;
            right: 40px;
            font-size: 0.6rem;
            padding: 3px 6px;
        }

        .btn-share-corner {
            top: 8px;
            right: 8px;
            width: 24px;
            height: 24px;
            padding: 4px;
        }

        .btn-share-corner svg {
            width: 10px;
            height: 10px;
        }

        .status-badge {
            font-size: 0.65rem;
            padding: 3px 6px;
            top: 8px;
            left: 8px;
        }

        .challenges-container .category-badge span,
        .challenges-container .status-badge span {
            font-size: 0.55rem !important;
        }
    }

    @media (max-width: 480px) {
        .btn-how-to-participate {
            font-size: 0.85rem;
            min-width: 140px;
            height: 42px;
            padding: 0 20px;
        }

        .challenge-stats-row {
            margin-bottom: 10px;
        }

        .challenge-card .challenge-title {
            margin-bottom: 2px;
        }

        /* Solo mostrar icono + número en móvil */
        .stat-item .stat-text {
            display: none;
        }

        .stat-item {
            gap: 4px;
        }

        .stat-item svg {
            width: 16px;
            height: 16px;
        }

        .challenges-container .stat-number {
            font-size: 0.75rem !important;
            font-weight: 700;
        }

        .main-title {
            font-size: 1.4rem;
        }

        .main-subtitle {
            font-size: 0.9rem;
        }

        .challenge-title {
            font-size: 1.1rem;
        }

        .challenge-description {
            font-size: 0.85rem;
        }

        .status-badge span {
            font-size: 0.75rem;
        }
    }

    /* Estilos del Modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        padding: 20px;
    }

    .modal-content {
        background-color: #2D2D2D;
        border: 2px solid #F1928D;
        border-radius: 20px;
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        /* clip scrolling content to rounded corners */
        display: flex;
        flex-direction: column;
        color: white;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px 30px;
        border-bottom: 1px solid #444;
    }

    .participate-button-section {
        display: flex;
        justify-content: center;
        margin: 30px 0;
    }

    .participate-card {
        text-align: center;
        background-color: rgba(241, 146, 141, 0.2);
        border-radius: 12px;
        padding: 25px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .participate-card-header {
        background-color: rgba(241, 146, 141, 0.2);
        border-radius: 20px;
        padding: 10px 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        color: #f1887e;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .participate-card-header i {
        font-size: 1rem;
    }

    .participate-card-body {
        color: white;
    }

    .participate-card-text {
        color: white;
        margin-bottom: 20px;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .btn-participate-now {
        background-color: #F1928D;
        color: white;
        padding: 15px 40px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 1.1rem;
        width: fit-content;
        margin-bottom: 15px;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }

    .btn-participate-now:hover {
        background-color: #e07a75;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(241, 146, 141, 0.4);
    }

    .participate-card-deadline {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.85rem;
        text-align: center;
        margin: 0;
    }

    .btn-participate-centered {
        background-color: #F1928D;
        color: white;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }

    .btn-participate-centered:hover {
        background-color: #e07a75;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(241, 146, 141, 0.4);
    }

    .btn-participate-centered.btn-disabled {
        background-color: rgba(241, 146, 141, 0.3);
        color: #F1928D;
        cursor: not-allowed;
        opacity: 0.7;
    }

    .btn-participate-centered.btn-disabled:hover {
        background-color: rgba(241, 146, 141, 0.3);
        transform: none;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }


    .modal-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0;
        color: white;
    }

    .modal-tag {
        background-color: #F1928D;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        width: fit-content;
        transition: all 0.3s ease;
    }

    .modal-tag:hover {
        background-color: #e07a75;
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.4);
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 5px;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }

    .modal-close:hover {
        background-color: #444;
    }

    .modal-body {
        padding: 30px;
        flex: 1 1 auto;
        /* take remaining height */
        overflow-y: auto;
        /* scroll only the body, stays clipped by parent */
        scrollbar-width: thin;
        /* Firefox */
        scrollbar-color: #F1928D transparent;
        /* Firefox */
        scrollbar-gutter: stable both-edges;
        /* modern browsers keep gutter inside */
    }

    /* WebKit scrollbars (Chrome, Edge, Safari) */
    .modal-body::-webkit-scrollbar {
        width: 10px;
    }

    .modal-body::-webkit-scrollbar-track {
        background: transparent;
        margin: 6px;
        /* keep away from rounded corners */
    }

    .modal-body::-webkit-scrollbar-thumb {
        background-color: #F1928D;
        border-radius: 8px;
        border: 3px solid #2D2D2D;
        /* match modal background to visually inset */
    }

    .modal-body::-webkit-scrollbar-thumb:hover {
        background-color: #e07a75;
    }

    .challenge-info {
        margin-bottom: 25px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #444;
    }

    .info-label {
        font-weight: 600;
        color: #ccc;
    }

    .info-label,
    p {
        font-size: 20px;
    }

    .status-badge-modal {
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 2px solid transparent;
    }

    .status-badge-modal.activo {
        background: #2d2d2d;
        border-color: #F1928D;
        color: #F1928D;
    }

    .status-badge-modal.inactivo {
        background-color: #666;
        border-color: #666;
        color: white;
    }

    .status-badge-modal.finalizado {
        background-color: #666;
        border-color: #666;
        color: white;
    }


    .challenge-description-full,
    .challenge-stats-modal,
    .challenge-rules,
    .challenge-criteria,
    .challenge-prizes {
        margin-bottom: 25px;
    }

    .challenge-description-full h3,
    .challenge-stats-modal h3,
    .challenge-rules h3,
    .challenge-criteria h3,
    .challenge-prizes h3,
    .challenge-info h3 {
        font-size: 1.2rem;
        font-weight: bold;
        margin: 0 0 15px 0;
        color: #F1928D;
    }

    .challenge-description-full p {
        line-height: 1.6;
        color: #ccc;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .stat-item-modal {
        text-align: center;
        padding: 15px;
        background-color: #333;
        border-radius: 10px;
        border: 1px solid #444;
    }

    .stat-item-modal .stat-number {
        display: block;
        font-size: 1.2rem !important;
        font-weight: bold;
        color: #F1928D;
        margin-bottom: 5px;
    }

    .stat-item-modal .stat-label {
        font-size: 0.9rem;
        color: #ccc;
    }

    .challenge-rules ul,
    .challenge-criteria ul,
    .challenge-prizes ul {
        list-style: none;
        padding: 0;
    }

    .challenge-rules li,
    .challenge-criteria li,
    .challenge-prizes li {
        padding: 8px 0;
        border-bottom: 1px solid #444;
        color: #ccc;
        position: relative;
        padding-left: 20px;
    }

    .challenge-rules li:before {
        content: "•";
        color: #F1928D;
        position: absolute;
        left: 0;
    }

    .challenge-criteria li:before {
        content: "✓";
        color: #F1928D;
        position: absolute;
        left: 0;
    }

    .challenge-prizes li:before {
        content: "🏆";
        position: absolute;
        left: 0;
    }

    /* Estilos para challenges finalizados */
    .challenge-card-finished {
        opacity: 0.85;
    }

    .challenge-card-finished:hover {
        opacity: 1;
    }

    .status-badge-finished {
        background-color: #666 !important;
        border: 2px solid #666;
        color: white;
    }

    .challenge-image-finished {
        filter: grayscale(0.3);
    }

    .challenge-button-finished {
        background: #666;
        border-color: #666;
        color: white;
    }

    .challenge-button-finished:hover {
        background: #777;
        border-color: #777;
    }

    /* Estilos para la sección de ganadores */
    .challenge-winners {
        margin-top: 20px;
        margin-bottom: 20px;
        background: linear-gradient(135deg, rgba(241, 146, 141, 0.1), rgba(230, 120, 122, 0.05));
        border-radius: 12px;
        padding: 18px;
        border: 1px solid rgba(241, 146, 141, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .winners-header {
        text-align: center;
        margin-bottom: 18px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(241, 146, 141, 0.3);
    }

    .winners-trophy {
        font-size: 2.5rem;
        margin-bottom: 8px;
        filter: drop-shadow(0 2px 8px rgba(241, 146, 141, 0.3));
        animation: trophy-bounce 2s ease-in-out infinite;
    }

    @keyframes trophy-bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    .challenge-winners h3 {
        font-size: 1.2rem;
        font-weight: bold;
        margin: 0 0 8px 0;
        color: #F1928D;
    }

    .winners-congratulations {
        font-size: 1rem;
        color: #fff;
        margin: 0;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .winners-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .winners-list li {
        padding: 12px 16px;
        margin-bottom: 10px;
        background: rgba(45, 45, 45, 0.6);
        border-radius: 8px;
        border: 1px solid rgba(241, 146, 141, 0.2);
        position: relative;
        transition: all 0.3s ease;
    }

    .winners-list li:hover {
        background: rgba(45, 45, 45, 0.8);
        border-color: rgba(241, 146, 141, 0.4);
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.2);
    }

    .winners-list li:last-child {
        margin-bottom: 0;
    }

    .winner-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .winner-icon-column {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 45px;
    }

    .winner-icon {
        font-size: 24px;
        line-height: 1;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .winners-list li[data-lugar="1"] .winner-icon::before {
        content: "🥇";
    }

    .winners-list li[data-lugar="2"] .winner-icon::before {
        content: "🥈";
    }

    .winners-list li[data-lugar="3"] .winner-icon::before {
        content: "🥉";
    }

    .winners-list li[data-lugar="custom"] .winner-icon::before {
        content: "🎁";
    }

    .winner-info-column {
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
    }

    .winner-place {
        font-weight: 700;
        color: #F1928D;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .winner-user {
        color: #fff;
        text-decoration: none;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(241, 146, 141, 0.1);
        width: fit-content;
        line-height: 1.4;
    }

    .winner-user:hover {
        color: #F1928D;
        background: rgba(241, 146, 141, 0.2);
        text-decoration: none;
    }

    .winner-premio {
        color: #F1928D;
        font-size: 0.95rem;
        font-weight: 600;
        padding: 6px 12px;
        background: rgba(241, 146, 141, 0.15);
        border-radius: 8px;
        border: 1px solid rgba(241, 146, 141, 0.3);
        width: fit-content;
    }

    .winner-button-column {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .winner-article {
        color: #fff;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 6px 14px;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        border-radius: 8px;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
        text-align: center;
        white-space: nowrap;
    }

    .winner-article:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.4);
        color: #fff;
        text-decoration: none;
    }

    .premios-container {
        display: flex;
        flex-direction: column;
    }

    /* Cuando premios se renderiza como lista UL/LI */
    .challenge-prizes .premios-container li {
        list-style: none;
        padding: 12px 0;
        border-bottom: 1px solid #444;
        position: relative;
        padding-left: 30px;
        color: #ccc;
    }

    .challenge-prizes .premios-container li:last-child {
        border-bottom: none;
    }

    .challenge-prizes .premios-container li .premio-lugar strong {
        color: #F1928D;
    }

    .challenge-prizes .premios-container li:before {
        position: absolute;
        left: 0;
        font-size: 20px;
        line-height: 1;
    }

    .challenge-prizes .premios-container li[data-lugar="1"]:before {
        content: "🥇";
    }

    .challenge-prizes .premios-container li[data-lugar="2"]:before {
        content: "🥈";
    }

    .challenge-prizes .premios-container li[data-lugar="3"]:before {
        content: "🥉";
    }

    .challenge-prizes .premios-container li[data-lugar="custom"]:before {
        content: "🎁";
    }

    .premio-item {
        padding: 12px 0;
        border-bottom: 1px solid #444;
        position: relative;
        padding-left: 45px;
    }

    .premio-item:last-child {
        border-bottom: none;
    }

    .premio-item h5 {
        margin: 0 0 8px 0;
        color: #F1928D;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .premio-item p {
        margin: 0;
        color: #ccc;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .premio-item:before {
        position: absolute;
        left: 0;
        font-size: 28px;
        line-height: 1;
    }

    .premio-item[data-lugar="1"]:before {
        content: "🥇";
    }

    .premio-item[data-lugar="2"]:before {
        content: "🥈";
    }

    .premio-item[data-lugar="3"]:before {
        content: "🥉";
    }

    .premio-item[data-lugar="custom"]:before {
        content: "🎁";
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        /* prevent buttons from stretching full height */
        gap: 15px;
        padding: 25px 30px;
        border-top: 1px solid #444;
    }

    .btn-secondary,
    .btn-primary {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-secondary {
        background-color: #666;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #777;
    }

    .btn-primary {
        background-color: #F1928D;
        color: white;
    }

    .btn-primary:hover {
        background-color: #e07a75;
        transform: translateY(-2px);
    }

    /* Responsive del Modal */
    @media (max-width: 768px) {
        .modal-content {
            margin-top: 0px;
            max-height: 95dvh;
        }

        .modal-header,
        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 10px 20px !important;
        }

        .participate-card {
            padding: 20px;
            max-width: 100%;
        }

        .participate-card-header {
            font-size: 0.85rem;
            padding: 8px 16px;
        }

        .participate-card-text {
            font-size: 0.9rem;
        }

        .btn-participate-now {
            font-size: 1rem;
            padding: 12px 30px;
        }

        .participate-card-deadline {
            font-size: 0.8rem;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .btn-participate-centered {
            font-size: 0.9rem;
            padding: 12px 24px;
        }

        .challenge-criteria {
            padding-left: 1dvh;
        }

        .stat-item-modal {
            padding: 5px;
        }

        .inscribed-actions,
        .footer-inscribed-section {
            flex-direction: column;
            gap: 10px;
        }

        .footer-inscribed-section .btn-write {
            width: 100%;
        }

        .footer-inscribed-section .btn-write .write-button-text {
            font-size: 14px !important;
        }

        .footer-inscribed-section .btn-unsubscribe-footer {
            width: 100%;
            font-size: 14px;
        }

        .btn-unsubscribe {
            width: 100%;
        }

        .challenge-winners {
            padding: 20px 15px;
        }

        .winners-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .challenge-winners h3 {
            font-size: 1.3rem;
        }

        .winners-congratulations {
            font-size: 0.95rem;
        }

        .winners-list li {
            padding: 15px;
            margin-bottom: 12px;
        }

        .winners-trophy {
            font-size: 2.5rem;
            margin-bottom: 8px;
        }

        .challenge-winners h3 {
            font-size: 1.3rem;
        }

        .winner-content {
            gap: 15px;
            flex-wrap: wrap;
        }

        .winner-icon-column {
            width: 50px;
        }

        .winner-icon {
            font-size: 28px;
        }

        .winner-info-column {
            gap: 6px;
            flex: 1;
            min-width: 150px;
        }

        .winner-place {
            font-size: 1rem;
        }

        .winner-user {
            font-size: 0.9rem;
            padding: 3px 8px;
        }

        .winner-premio {
            font-size: 0.85rem;
            padding: 5px 10px;
        }

        .winner-button-column {
            width: 100%;
            margin-top: 10px;
        }

        .winner-article {
            font-size: 0.85rem;
            padding: 6px 14px;
            width: 100%;
            text-align: center;
        }
    }

    /* Inscribed Section */
    .inscribed-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .inscribed-label {
        color: #F1928D;
        font-size: 0.9rem;
        font-weight: 600;
        text-align: center;
    }

    .inscribed-actions {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .footer-inscribed-section {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-write {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 0px 16px;
        height: 40px;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        border-radius: 20px;
        text-decoration: none;
        border: none;
        font-weight: 600;
        color: white;
        box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px;
        transition: 0.3s;
        cursor: pointer;
    }

    .btn-write:hover {
        transform: translateY(-2px);
        box-shadow: rgba(241, 146, 141, 0.4) 0px 6px 20px;
        text-decoration: none;
        color: white;
    }

    .icon-button {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .write-button-text {
        color: white;
        font-size: 15px;
    }

    .btn-read .write-button-text {
        display: inline-block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }

    @media screen and (max-width: 1023px) {
        .btn-read {
            min-width: auto !important;
        }
        .btn-read .write-button-text {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            white-space: nowrap !important;
        }
        .btn-write:has(.icon-button) .write-button-text {
            display: inline-block !important;
        }
    }

    .btn-unsubscribe,
    .btn-unsubscribe-footer {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0px 16px;
        height: 40px;
        background: transparent;
        border: 2px solid #F1928D;
        border-radius: 20px;
        font-weight: 600;
        color: #F1928D;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 18px;
    }

    .btn-unsubscribe:hover,
    .btn-unsubscribe-footer:hover {
        background: #F1928D;
        color: white;
        transform: translateY(-2px);
        box-shadow: rgba(241, 146, 141, 0.4) 0px 6px 20px;
    }

    /* Modal Footer Buttons */
    .modal-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* keep controls vertically centered */
        padding: 20px 30px;
        border-top: 1px solid #444;
        gap: 15px;
    }

    .modal-footer .btn-primary,
    .modal-footer .btn-secondary {
        height: auto;
        align-self: center;
    }

    .swal2-custom-title,
    .swal2-custom-content,
    .swal2-custom-text,
    .swal2-html-container p,
    .swal2-title,
    .swal2-content {
        color: #595959;
    }

    .swal2-icon.swal2-question {
        border-color: #f1928d;
        color: #f1928d;
    }

    .swal2-icon.swal2-warning {
        color: #f1928d !important;
        border-color: #f1928d !important;
    }

    .btn-secondary {
        background-color: transparent;
        color: #ccc;
        border: 2px solid #444;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-secondary:hover {
        background-color: #444;
        color: white;
    }

    .btn-primary {
        background-color: #F1928D;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-primary:hover {
        background-color: #e07a75;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }

    .btn-primary.btn-disabled {
        background-color: rgba(241, 146, 141, 0.3);
        color: #F1928D;
        cursor: not-allowed;
        opacity: 0.7;
    }

    .btn-primary.btn-disabled:hover {
        background-color: rgba(241, 146, 141, 0.3);
        transform: none;
        box-shadow: none;
    }

    /* === Estilo Moderno para los Formularios del Modal Crear Challenge === */

    /* Form Groups */
    .modal-body .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 1.2rem;
    }

    .modal-body .form-group label {
        color: #F1928D;
        font-size: 18px;
        margin-bottom: 6px;
        letter-spacing: 0.3px;
    }

    .modal-body .form-control {
        background-color: #1e1e1e !important;
        color: #fff !important;
        border: 1px solid #444;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.95rem;
        transition: all 0.25s ease;
        outline: none;
        box-shadow: inset 0 0 0 transparent;
    }

    .modal-body .form-control:focus {
        border-color: #F1928D;
        box-shadow: 0 0 6px rgba(241, 146, 141, 0.4);
    }

    /* Inputs Date */
    .modal-body input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1) opacity(0.8);
    }

    /* Filas y columnas */
    .modal-body .row {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .modal-body .col-md-6 {
        flex: 1 1 calc(50% - 0.5rem);
        min-width: 240px;
    }

    @media (max-width: 768px) {
        .modal-body .col-md-6 {
            flex: 1 1 100%;
        }
    }

    /* Botones pequeños (Agregar regla, criterio, premio) */
    .modal-body .btn-outline-light {
        border: 1px solid #F1928D;
        color: #F1928D;
        background-color: transparent;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 6px 12px;
    }

    .modal-body .btn-outline-light:hover {
        background-color: #F1928D;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 0 10px rgba(241, 146, 141, 0.3);
    }

    /* === Listas dinámicas === */
    .modal-body .list-group {
        margin-top: 0.5rem;
    }

    .modal-body .list-group-item {
        background-color: #1f1f1f;
        border: 1px solid #333;
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 10px;
        transition: border 0.2s ease, background-color 0.2s ease;
        list-style: decimal !important;
        list-style-position: outside !important;
        display: list-item !important;
    }

    .modal-body .list-group-item::before {
        visibility: hidden;
    }

    .item-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-body .list-group-item:hover {
        border-color: #F1928D;
        background-color: #292929;
    }

    /* Inputs dentro de las listas */
    .modal-body .list-group-item .form-control {
        background-color: #2d2d2d !important;
        border: 1px solid #444;
        color: #fff !important;
        flex: 1;
    }

    .modal-body .list-group-item .form-control:focus {
        border-color: #F1928D;
        box-shadow: 0 0 6px rgba(241, 146, 141, 0.4);
    }

    /* Botones eliminar */
    .modal-body .list-group-item .btn-danger {
        background-color: transparent;
        border: 1px solid #F1928D;
        color: #F1928D;
        border-radius: 8px;
        padding: 6px 10px;
        transition: all 0.3s ease;
    }

    .modal-body .list-group-item .btn-danger:hover {
        background-color: #F1928D;
        color: #fff;
        box-shadow: 0 0 10px rgba(241, 146, 141, 0.3);
    }

    /* Inputs de criterios (texto + porcentaje) */
    .modal-body .list-group-item input[type="number"] {
        text-align: center;
        width: 80px;
    }

    /* Etiqueta de total porcentaje */
    .modal-body label strong,
    .modal-body .d-flex label strong {
        color: #F1928D;
    }

    .modal-body label,
    .modal-body .d-flex label {
        font-size: 18px;
    }

    /* Selects personalizados */
    .modal-body select.form-control {
        appearance: none;
        background-image: linear-gradient(45deg, transparent 50%, #F1928D 50%),
            linear-gradient(135deg, #F1928D 50%, transparent 50%);
        background-position: calc(100% - 16px) calc(1em + 2px), calc(100% - 12px) calc(1em + 2px);
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        padding-right: 2rem;
    }

    .modal-body select.form-control:focus {
        background-position: calc(100% - 12px) calc(1em + 2px), calc(100% - 8px) calc(1em + 2px);
    }

    /* Mensajes tipo alert-info */
    .modal-body .alert-info {
        background-color: rgba(241, 146, 141, 0.1);
        border: 1px solid #F1928D;
        color: #F1928D;
        border-radius: 10px;
        padding: 15px;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* === Criterios de Evaluación (alineación precisa y ancho adaptativo) === */
    .criterio-item {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
    }

    /* Campo de texto del criterio: ocupa todo el espacio disponible */
    .criterio-item .form-control:first-child {
        flex: 1 1 auto;
        min-width: 180px;
    }

    /* Campo de porcentaje: ocupa solo el espacio mínimo necesario */
    .criterio-item .input-porcentaje {
        flex: 0 0 auto;
        width: min-content;
        text-align: center;
        padding: 8px 8px;
        min-width: 75px;
        /* ancho mínimo para mantener legibilidad */
        margin-left: auto;
        /* lo empuja hacia la derecha */
    }

    /* Botón eliminar: pegado al porcentaje */
    .criterio-item .btn-del {
        flex: 0 0 auto;
        margin-left: 8px;
        align-self: center;
    }

    /* Espaciado responsivo */
    @media (max-width: 768px) {
        .criterio-item {
            flex-wrap: wrap;
            gap: 8px;
        }

        .criterio-item .input-porcentaje {
            margin-left: 0;
            width: 60px;
        }

        .criterio-item .btn-del {
            margin-top: 5px;
        }
    }

    /* === Ajustes adicionales para separación y alineación === */

    /* Separación general entre secciones dinámicas */
    .modal-body>.mb-3 {
        margin-bottom: 2rem !important;
    }

    .modal-body hr {
        margin: 1.5rem 0;
        border-color: #333;
    }

    /* Reglas, Criterios y Premios */
    .modal-body .mb-3>.d-flex {
        margin-bottom: 0.8rem;
    }

    /* === Criterios de Evaluación === */
    .modal-body .list-group-item.bg-dark.text-light.mt-2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .modal-body .list-group-item.bg-dark.text-light.mt-2 .d-flex {
        width: 100%;
        align-items: center;
        gap: 10px;
    }

    .modal-body .list-group-item.bg-dark.text-light.mt-2 input[type="text"] {
        flex: 1;
    }

    .modal-body .list-group-item.bg-dark.text-light.mt-2 input[type="number"] {
        text-align: center;
        margin-left: auto;
    }

    /* === Premios === */
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .row.g-2 {
        display: flex;
        align-items: stretch;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-4,
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-3 {
        flex: 1;
        min-width: 200px;
    }

    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-4 input,
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-3 input,
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-4 select {
        width: 100%;
    }

    /* Hacer que la descripción del premio use todo el ancho restante */
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-4:nth-child(2) {
        flex: 2 1 100%;
    }

    /* Botón eliminar en premios alineado al final */
    .modal-body .list-group-item.bg-dark.text-light.mt-2 .col-md-1 {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* === Ajustes visuales de premios === */
    .premios-row {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* Columnas principales */
    .premios-row>div {
        display: flex;
        flex: 1 1 100%;
    }

    .premios-row select,
    .premios-row input {
        width: 100%;
    }

    /* Distribución condicional */
    .premios-row .col-md-4:first-child {
        flex: 1 1 250px;
    }

    .premios-row .custom-nombre {
        flex: 1 1 100%;
    }

    /* Descripción y badge ocupan renglones completos */
    .premios-row .col-desc,
    .premios-row .col-badge {
        flex: 1 1 100%;
    }

    /* Botón eliminar */
    .premios-row .col-btn {
        display: flex;
        justify-content: flex-end;
        flex: 1 1 100%;
    }

    /* Espaciado extra entre bloques */
    .premios-row>div+div {
        margin-top: 0.4rem;
    }

    /* Responsivo */
    @media (min-width: 768px) {

        .premios-row .col-desc,
        .premios-row .col-badge {
            flex: 1 1 48%;
        }

        .premios-row .col-btn {
            flex: 0 0 auto;
            align-items: center;
        }
    }

    /* === Campo con símbolo de porcentaje fijo === */
    .porcentaje-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        max-width: min-content;
    }

    .porcentaje-wrapper .input-porcentaje {
        text-align: center;
        -moz-appearance: textfield;
        /* elimina spinner Firefox */
    }

    .porcentaje-wrapper .input-porcentaje::-webkit-outer-spin-button,
    .porcentaje-wrapper .input-porcentaje::-webkit-inner-spin-button {
        appearance: none;
        margin: 0;
    }

    .porcentaje-wrapper .porcentaje-simbolo {
        position: relative;
        right: 25px;
        color: #F1928D;
        font-weight: bold;
        pointer-events: none;
        font-size: 0.9rem;
    }

    /* Mantener el estilo moderno del input */
    .porcentaje-wrapper .input-porcentaje:focus+.porcentaje-simbolo {
        color: #fff;
    }

    /* Ocultar el input real */
    .file-wrapper input[type="file"] {
        display: none;
    }

    /* Botón personalizado */
    .btn-file {
        display: inline-block;
        padding: 10px 18px;
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: #fff;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        font-size: 12px;
        transition: all 0.3s;
        text-align: center;
    }

    .btn-file:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(83, 42, 43, 1);
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    label.btn-file {
        color: white !important;
    }

    .dark .btn-file {
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    .dark .btn-file:hover {
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    /* Mostrar nombre del archivo seleccionado */
    .file-name {
        margin-left: 10px;
        font-style: italic;
        color: #555;
    }

    .dark .file-name {
        color: #ccc;
    }

    /* Estilos específicos del input y botón copiar del modal de compartir */
    .modal-contenido {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 12px;
        padding: 12px 0;
        flex-wrap: wrap;
    }

    #input-link-challenge {
        flex-grow: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        background-color: #f7f7f8;
        color: #333;
        outline: none;
        min-width: 60%;
    }

    button.copy-btn {
        padding: 8px 14px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        background-color: #e2988f;
        color: white;
        transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        white-space: nowrap;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    button.copy-btn:hover {
        background-color: #d17b74;
        transform: translateY(-2px);
    }

    /* Modal de Ayuda */
    .modal-ayuda {
        max-width: 1000px;
    }

    /* Pestañas del Modal */
    .modal-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
        border-bottom: 2px solid rgba(241, 146, 141, 0.2);
    }

    .modal-tab {
        background: transparent;
        border: none;
        color: #ccc;
        padding: 12px 24px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        position: relative;
    }

    .modal-tab:hover {
        color: #F1928D;
    }

    .modal-tab.active {
        color: #F1928D;
        border-bottom-color: #F1928D;
    }

    .tab-content {
        min-height: 400px;
    }

    .video-container {
        width: 100%;
        position: relative;
        padding-bottom: 56.25%;
        background-color: #1e1e1e;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid rgba(241, 146, 141, 0.3);
    }

    .video-placeholder {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(241, 146, 141, 0.1), rgba(230, 120, 122, 0.1));
    }

    .video-placeholder-text {
        color: #F1928D;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .video-placeholder svg {
        opacity: 0.6;
    }

    /* Contenido de Indicaciones */
    .indicaciones-content {
        display: flex;
        flex-direction: column;
        gap: 30px;
        padding: 10px 0;
    }

    .indicacion-item {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .indicacion-texto {
        color: #ccc;
        font-size: 1rem;
        line-height: 1.7;
        margin: 0;
    }

    .indicacion-texto strong {
        color: #F1928D;
        font-weight: 600;
    }

    .indicacion-imagen {
        width: 100%;
        object-fit: cover;
        background: linear-gradient(135deg, rgba(241, 146, 141, 0.1), rgba(230, 120, 122, 0.1));
        border: 2px dashed rgba(241, 146, 141, 0.3);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
    }

    .imagen-placeholder {
        color: #F1928D;
        font-size: 0.95rem;
        font-weight: 600;
        text-align: center;
        margin: 0;
        opacity: 0.8;
    }

    /* Responsive para el modal de ayuda */
    @media (max-width: 768px) {
        .modal-ayuda {
            max-width: 95%;
        }

        .modal-tabs {
            gap: 5px;
        }

        .modal-tab {
            padding: 10px 16px;
            font-size: 0.9rem;
        }

        .indicaciones-content {
            gap: 25px;
        }

        .indicacion-texto {
            font-size: 0.95rem;
        }

        .indicacion-imagen {
            min-height: 150px;
            padding: 20px;
        }

        .imagen-placeholder {
            font-size: 0.85rem;
        }
    }
    /* Añadir estilo para que el ícono de like tenga cursor pointer */
    .like-icon {
        cursor: pointer;
    }
    /* Modal para mostrar todos los usuarios que dieron like */
    .likes-full-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .likes-full-modal-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .likes-full-modal {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        max-height: 600px;
        overflow: hidden;
        position: relative;
        transform: scale(0.7);
        transition: transform 0.3s ease;
    }

    .iconos-responsive .lucide-upload *{
        color: #b9b9b9 !important;
        fill: none !important;
        stroke: #b9b9b9!important
    }

    .iconos-responsive:hover .lucide-upload *{
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    .pink-card .footer-article .iconos-responsive:hover .lucide-upload *{
        color: #ffffff !important;
        fill: none !important;
        stroke: #ffffff !important;
    }

    .likes-full-modal-overlay.show .likes-full-modal {
        transform: scale(1);
    }

    .likes-full-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        background: white;
        border-radius: 12px 12px 0 0;
    }

    .likes-full-modal-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 4px; 
    }

    .likes-full-modal-title svg {
        margin-left: 8px; 
}

    .likes-full-modal-close {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #666;
        padding: 4px;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .likes-full-modal-close:hover {
        background-color: #f0f0f0;
    }

    .likes-full-modal-body {
        max-height: 500px;
        overflow-y: auto;
        padding: 0;
    }

    .likes-full-user-item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        transition: background-color 0.2s;
        cursor: pointer;
        border-bottom: 1px solid #f5f5f5;
    }

    /* .likes-full-user-item:hover {
        background-color: #f8f9fa;
    } */

    /* .likes-full-user-item:last-child {
        border-bottom: none;
    } */

    .likes-full-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        margin-right: 12px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .likes-full-user-info {
        flex: 1;
        min-width: 0;
    }

    .likes-full-user-name {
        color: #333333;
        font-size: 18px;
        font-weight: bold;
        line-height: 1.2;
        margin: 0 0 2px 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .likes-full-user-username {
        color: #555555;
        font-size: 12px;
        line-height: 1.2;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .likes-full-modal-loading {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-size: 14px;
    }

    .likes-full-modal-empty {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-size: 14px;
    }

    .heart-icon {
        color: #f1928d;
        font-size: 18px;
    }

    .likes-modal.modal-below {
        top: 100%;
        bottom: auto;
        margin-top: 10px;
        margin-bottom: 0;
        z-index: 10000;
    }

    .likes-modal.modal-below::after {
        top: -8px;
        bottom: auto;
        border-top-color: transparent;
        border-bottom-color: white;
    }

    /* Modal de quienes le dieron lik este posicionado arriba*/
    .likes-modal.modal-above {
        bottom: 100%;
        top: auto;
        margin-bottom: 10px;
        margin-top: 0;
    }

    .likes-modal.modal-above::after {
        top: 100%;
        bottom: auto;
        border-top-color: white;
        border-bottom-color: transparent;
    }

    .likes-full-user-follow-btn {

        background: white;
        color: #ea806e;
        border: 1px solid #ea806e;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
        min-width: auto;
        height: auto;
    }

    /* Efecto hover para botón seguir */
    .likes-full-user-follow-btn:hover {
        background: #ea806e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.3);
    }

    /* Estilo para botón "Dejar de seguir" */
    .likes-full-user-follow-btn.following {
        background: #ea806e;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Efecto hover para botón "Dejar de seguir" */
    .likes-full-user-follow-btn.following:hover {
        background: #d6726b;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.4);
    }

    /* Estados activos */
    .likes-full-user-follow-btn:active {
        transform: translateY(0);
        box-shadow: 0 1px 4px rgba(234, 128, 110, 0.2);
    }

    /* Estados deshabilitados */
    .likes-full-user-follow-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Iconos SVG dentro de los botones */
    .likes-full-user-follow-btn svg {
        fill: #ea806e;
        transition: fill 0.3s ease;
        width: 10px !important;
        height: 10px !important;
    }

    .likes-full-user-follow-btn:hover svg {
        fill: white;
    }

    .likes-full-user-follow-btn.following svg {
        fill: white;
    }

    /* Responsive para móviles */
    @media (max-width: 480px) {
        .likes-full-user-follow-btn,
        .likes-full-user-follow-btn.following {
            padding: 5px 12px;
            font-size: 11px;
            gap: 3px;
        }
        
        .likes-full-user-follow-btn svg {
            width: 8px;
            height: 8px;
        }
    }

    .likes-full-user-follow-btn::selection {
        background: transparent;
    }

    .author-name .insignia-verificado {
        margin-left: 4px;
        min-width: 20px;
    }
    
    .etiqueta-no-verificado {
        background-color: white;
        color: #000000 !important;
        border: 1px solid #F1928D;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 10px !important;
        font-weight: 500;
        margin-left: 4px;
        vertical-align: middle;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
</style>