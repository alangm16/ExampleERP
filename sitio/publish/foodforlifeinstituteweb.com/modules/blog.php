<!-- Banner removido por peticion del cliente
    Page banner Section Start
    <div class="section page-banner-section" style="background-image: url(assets/images/page-banner.jpg);">
        <div class="container">
            Page banner Section Start 
            <div class="page-banner-content">
                <h2 class="page-title">Blog post</h2>

                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?=$ref_rel?>inicio">Inicio</a></li>
                    <li class="breadcrumb-item active">Blog</li>
                </ul>
            </div>
            Page banner Section End 

        </div>
    </div>
    Page banner Section End 
-->

<div id="vue-app-blog" class="section section-padding-02 class-blog-articulo color-fondo-blog" v-if="loaded">
    <div class="container">
    <h2 class="page-title-blog">Blog post</h2>
        <div class="blog-search-wrapper" v-if="loaded">
            <div class="courses-search">
                <input v-model="busqueda" @input="buscar_articulos" type="text" placeholder="Buscar artículos por título, autor o etiquetas">
                <button type="button" aria-label="Buscar">
                    <i class="icofont-search"></i>
                </button>
            </div>
        </div>
        <!-- Blog Wrapper Start -->
        <div class="blog-wrapper-02" v-if="articulos.length > 0">
            <div class="row gx-xxl-5">
                <div class="col-lg-4 col-md-6" v-for="a in articulos" :key="a.ID" @mouseenter="hoverId = a.ID"
                    @mouseleave="hoverId = null">
                    <!-- Single Blog Start -->
                    <div class="single-blog">
                        <a :href="`articulos/${a.PERMALINK}`">
                                <img class="blog-thumb2" :src="'<?= $global_public_repo ?>/' + a.IMAGEN" :alt="Blog"
                                    :style="imgStyle(a.ID)">
                            </a>
                        <div class="blog">
                            <h4 class="title"><a :href="`articulos/${a.PERMALINK}`">{{ a.TITULO_ARTICULO }}</a></h4>
                            <p>{{ a.RESUMEN }}</p>
                             <div class="blog-date-meta">
                                <span><strong>{{ a.DIA }}</strong><br>{{ a.MES }}</span>
                                <div class="meta">
                                    <p class="author">Autor: <a href="#">{{ a.AUTOR_ARTICULO }}</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Single Blog End -->
                </div>
            </div>
        </div>

        <div v-if="articulos.length === 0 && busqueda && busqueda.trim() !== ''" class="blog-empty">
            <div class="blog-empty-card">
                <i class="fa fa-search"></i>
                <h4 class="pb-2">No encontramos resultados</h4>
                <p>No hay artículos que coincidan con tu búsqueda "{{ busqueda }}".</p>
                <button type="button" class="btn btn-primary btn-sm" @click="busqueda = ''; get_all_articulos(1);">Limpiar búsqueda</button>
            </div>
        </div>

        <!-- Blog Wrapper End -->
        <div class="page-pagination" v-if="totalPaginas > 1">
            <ul class="pagination justify-content-center">
                <li :class="{ 'disabled': pagina_actual === 1 }">
                    <a href="#" @click.prevent="pagina_actual > 1 && getPagina(pagina_actual - 1)">
                        <i class="icofont-rounded-left"></i>
                    </a>
                </li>
                <li v-for="n in totalPaginas" :key="n">
                    <a href="#" :class="{ 'active': n === pagina_actual }" @click.prevent="getPagina(n)">
                        {{ n }}
                    </a>
                </li>
                <li :class="{ 'disabled': pagina_actual === totalPaginas }">
                    <a href="#" @click.prevent="pagina_actual < totalPaginas && getPagina(pagina_actual + 1)">
                        <i class="icofont-rounded-right"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Blog Post Section End -->