<link rel="stylesheet" href="assets/css/blog-tarjetas-style.css">

<main>
    <div id="main-content" class="main-content">
        <!-- Heart Icon -->
        <div class="heart-icon">
            <i class="fas fa-heart"></i>
        </div>

        <!-- Main Title -->
        <h1 class="main-title">
            Nuestra <span class="highlight-red">Labor</span> <span class="highlight-blue">Social</span>
        </h1>

        <!-- Description -->
        <p class="main-description">
            En Medicinas Ultra creemos que el acceso a la salud es un derecho fundamental. Con más de 26 
            años de experiencia, trabajamos día a día para hacer los medicamentos más accesibles y llevar 
            bienestar a las comunidades que más lo necesitan.
        </p>

        <!-- Stats Section -->
        <div class="stats-section">
            <!-- ...existing code... -->
        </div>

        <!-- Categories -->
        <div class="categories-section" v-if="categoriasUnicas.length > 0">
            <div class="categories-nav">
                <a href="#" class="category-btn" :class="{ active: categoriaSeleccionada === '' }" @click.prevent="filtrarPorCategoria('')">
                    Todas las categorías
                </a>
                <a href="#" class="category-btn" v-for="categoria in categoriasUnicas" :key="categoria" :class="{ active: categoriaSeleccionada === categoria }" @click.prevent="filtrarPorCategoria(categoria)">
                    {{ categoria }}
                </a>
            </div>
        </div>

        <!-- Grid separado por categorías para "Todas las categorías" -->
        <div v-if="categoriaSeleccionada === ''" class="blog-categories-container" v-cloak>
            <template v-if="categoriasUnicas.length > 0">
                <div v-for="categoria in categoriasUnicas" :key="categoria" class="category-section">
                    <div class="category-header">
                        <h2 class="category-title">{{ categoria }}</h2>
                    </div>
                    <div class="category-cards">
                        <div v-for="(blog, idx) in getBlogsByCategory(categoria)" :key="blog.id" class="service-card animated fadeInUp wow" :data-wow-delay="(0.1 + idx * 0.1) + 's'" @click="verDetallesArticulo(blog.id)">
                            <div class="card-image">
                                <div class="image-container">
                                    <img v-if="hasValidImage(blog)" :src="blog.imagen" :alt="blog.titulo" class="blog-card-img" @error="handleImageError($event)" @load="handleImageLoad($event)">
                                    <div v-if="!hasValidImage(blog)" class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                        <span>Sin imagen</span>
                                    </div>
                                </div>
                                
                                <span class="badge badge-pill badge-danger text-white font-weight-bold">{{ blog.categoria }}</span>
                            </div>
                            <div class="card-content">
                                <div class="card-date">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ formatDate(blog.fecha) }}
                                </div>
                                <h3 class="card-title">{{ blog.titulo }}</h3>
                                <p class="card-description">
                                    {{ blog.autor }}
                                </p>
                                <p class="card-resumen">
                                    {{ recortarTexto(blog.resumen, 120) }}
                                </p>
                                <a class="card-link" :href="'<?php echo $ref_rel;?>blog_detalles/' + blog.id">
                                    Ver más <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div v-else class="loading-state no-content-message">
                <i class="fas fa-folder-open" style="font-size: 3rem; color: #e2321a; margin-bottom: 10px;"></i>
                <p style="font-size: 1.2rem; color: #444; font-weight: 500; margin-bottom: 0;">No hay contenido disponible</p>
                <span style="color: #888; font-size: 0.95rem;">Pronto agregaremos nuevas publicaciones.</span>
            </div>
        </div>

        <!-- Grid normal para categorías específicas -->
        <div v-else id="cards-section-blog" class="cards-section" :class="{ 'single-card': blogFiltrado.length === 1, 'few-cards': blogFiltrado.length <= 2 }" v-cloak>
            <template v-if="blogFiltrado.length > 0">
                <div v-for="(blog, idx) in blogFiltrado" :key="blog.id" class="service-card animated fadeInUp wow" :data-wow-delay="(0.1 + idx * 0.1) + 's'" @click="verDetallesArticulo(blog.id)">
                    <div class="card-image">
                        <div class="image-container">
                            <img v-if="hasValidImage(blog)" :src="blog.imagen" :alt="blog.titulo" class="blog-card-img" @error="handleImageError($event)" @load="handleImageLoad($event)">                    
                            <div v-if="!hasValidImage(blog)" class="image-placeholder">
                                <i class="fas fa-image"></i>
                                <span>Sin imagen</span>
                            </div>
                        </div>
                        <span class="badge badge-pill badge-danger text-white font-weight-bold" style="font-size: 14px; padding: 10px 18px; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">{{ blog.categoria }}</span>
                    </div>
                    <div class="card-content">
                        <div class="card-date">
                            <i class="far fa-calendar-alt"></i>
                            {{ formatDate(blog.fecha) }}
                        </div>
                        <h3 class="card-title">{{ blog.titulo }}</h3>
                        <p class="card-description">
                            {{ blog.autor }}
                        </p>
                        <p class="card-resumen">
                            {{ recortarTexto(blog.resumen, 120) }}
                        </p>
                        <a class="card-link" :href="'<?php echo $ref_rel;?>blog_detalles/' + blog.id">
                            Ver más <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </template>
            <div v-else class="loading-state no-content-message">
                <i class="fas fa-folder-open" style="font-size: 3rem; color: #e2321a; margin-bottom: 10px;"></i>
                <p style="font-size: 1.2rem; color: #444; font-weight: 500; margin-bottom: 0;">No hay contenido disponible</p>
                <span style="color: #888; font-size: 0.95rem;">Pronto agregaremos nuevas publicaciones.</span>
            </div>
        </div>
    </div>
</main>